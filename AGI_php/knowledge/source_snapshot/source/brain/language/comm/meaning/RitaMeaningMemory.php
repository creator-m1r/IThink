<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMeaningExtraction.php';

/** Temporary semantic memory. No writes to world memory and no approval API (P-246). */
final class RitaMeaningMemory
{
    private RitaMemory $temporary;
    private RitaMeaningExtraction $reader;

    /**
     * Open an isolated staging database; an optional file must be inside the OS temporary directory.
     * Condition: world KB deployed. Source: P-246; Tulving (1972), Semantic Memory.
     * Example: new RitaMeaningMemory($world); new RitaMeaningMemory($world, $temporaryFile).
     */
    public function __construct(private RitaMemory $world, ?string $temporaryFile = null)
    {
        if ($temporaryFile !== null) {
            $parent = realpath(dirname($temporaryFile));
            $root = realpath(sys_get_temp_dir());
            $target = realpath($temporaryFile);
            if ($parent === false || $root === false ||
                ($parent !== $root && !str_starts_with($parent, $root . DIRECTORY_SEPARATOR)) ||
                ($target !== false && !str_starts_with($target, $root . DIRECTORY_SEPARATOR)) ||
                ($target !== false && $target === realpath($world->file()))) {
                throw new InvalidArgumentException('temporary_memory_required');
            }
        }
        $this->temporary = RitaMemory::open($temporaryFile ?? ':memory:');
        $sql = file_get_contents(__DIR__ . '/../../../../kb/99-meaning-memory.sql');
        if ($sql === false) throw new RuntimeException('meaning_schema_unavailable');
        foreach (RitaMemory::statements($sql) as $statement) $this->temporary->exec($statement);
        $this->reader = new RitaMeaningExtraction($world);
    }

    /**
     * Reuse the real sentence port for utterances or individual book/KB sentences.
     * Condition: sourceRef identifies an occurrence, not merely a document.
     * Source: Fillmore (1968), section 3. Example: $memory->rememberText($text, 'book', $position).
     */
    public function rememberText(string $text, string $origin, string $sourceRef): array
    {
        return $this->rememberModel($this->reader->extract($text), $origin, $sourceRef);
    }

    /**
     * Store a grounded model from text, world events or KB; count distinct source occurrences.
     * Condition: rita-meaning/1, known origin, nonempty occurrence reference. Unknowns stay unknown.
     * Source: Tulving (1972); Chambers & Jurafsky (2008), section 3 (event observations).
     * Example: $memory->rememberModel($eventModel, 'world', $eventId).
     */
    public function rememberModel(array $model, string $origin, string $sourceRef): array
    {
        $originRow = $this->temporary->row('SELECT * FROM rita_meaning_origin WHERE id = ?', [$origin]);
        if ($originRow === null || trim($sourceRef) === '') return ['status' => 'unknown', 'reason' => 'missing_source'];
        $normalized = $this->normalizeModel($model);
        if ($normalized === null) return ['status' => 'unknown', 'reason' => 'invalid_or_ungrounded_model'];
        $canonical = json_encode($normalized, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $id = hash('sha256', $canonical);
        $observation = hash('sha256', json_encode([$origin, $sourceRef, $id], JSON_THROW_ON_ERROR));
        $db = $this->temporary;
        // A staging connection belongs to this object; rollback never affects the world connection.
        $db->pdo->beginTransaction();
        try {
            $seen = $db->row('SELECT id FROM rita_meaning_observation WHERE id = ?', [$observation]) !== null;
            $existing = $db->row('SELECT encounters FROM rita_meaning_model WHERE id = ?', [$id]);
            $count = (int)($existing['encounters'] ?? 0) + ($seen ? 0 : 1);
            if (!$seen) {
                $db->exec('REPLACE INTO rita_meaning_model (id, kind, features, model_json, encounters, examples, counterexamples, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [$id, 'temporary', $normalized['status'], $canonical, $count, $originRow['examples'], $originRow['counterexamples'], $originRow['source']]);
                foreach ($normalized['roles'] as $role => $mentions) {
                    $concepts = [];
                    foreach ($mentions as $mention) {
                        if ($role !== 'unknown' && $mention['status'] === 'known' && $mention['concept'] !== null) {
                            $concepts[$mention['concept']] = ($concepts[$mention['concept']] ?? 0) + 1;
                        }
                    }
                    foreach ($concepts as $concept => $number) {
                        $db->exec('REPLACE INTO rita_meaning_model_role (concept_id, role_id, model_id, kind, mentions, features, examples, counterexamples, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                            [$concept, $role, $id, 'mention', $number, $normalized['status'], $originRow['examples'], $originRow['counterexamples'], $originRow['source']]);
                    }
                }
                $db->exec('REPLACE INTO rita_meaning_observation (id, model_id, kind, source_ref, features, examples, counterexamples, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [$observation, $id, $origin, $sourceRef, $normalized['status'], $originRow['examples'], $originRow['counterexamples'], $originRow['source']]);
            }
            $db->pdo->commit();
            return ['status' => 'stored', 'id' => $id, 'encounters' => $count, 'duplicate' => $seen, 'memory' => 'temporary'];
        } catch (Throwable $error) {
            $db->pdo->rollBack();
            throw $error;
        }
    }

    /**
     * Find exact indexed concepts; an optional role restricts the same mention, not the whole model.
     * Condition: established concept ID. Source: Fillmore (1982), section 2.
     * Example: $memory->findByConcept($conceptId, 'agent').
     */
    public function findByConcept(string $concept, ?string $role = null): array
    {
        return $this->find([$concept], $role);
    }

    /**
     * Query the action role, rather than any occurrence of an action concept.
     * Condition: grounded action ID. Source: Chambers & Jurafsky (2008), section 3.
     * Example: $memory->findByAction($actionId).
     */
    public function findByAction(string $action): array
    {
        return $this->findByConcept($action, 'action');
    }

    /**
     * Traverse current positive unconditional is_a edges, with cycle protection and no stale cache.
     * Condition: grounded genus; includes the genus itself. Hypotheses are excluded.
     * Source: Brachman & Levesque (2004), chapter 9. Example: $memory->findByGenus($genusId).
     */
    public function findByGenus(string $genus, ?string $role = null): array
    {
        if ($this->world->row('SELECT id FROM rita_concept WHERE id = ?', [$genus]) === null) {
            return ['status' => 'unknown', 'reason' => 'unknown_concept', 'models' => [], 'encounters' => 0];
        }
        $pending = [$genus];
        $seen = [];
        while ($pending !== []) {
            $concept = array_pop($pending);
            if (isset($seen[$concept])) continue;
            $seen[$concept] = true;
            foreach ($this->world->rows("SELECT subj FROM rita_relation WHERE obj = ? AND rel = 'is_a' AND polarity = '+' AND cond = '' AND status IN ('kb', 'confirmed', 'given')", [$concept]) as $row) {
                $pending[] = (string)$row['subj'];
            }
        }
        return $this->find(array_keys($seen), $role);
    }

    /**
     * Retrieve provenance and a model's measured encounters; no frequency is a truth probability.
     * Condition: local model ID. Source: Tulving (1972). Example: $memory->get($id).
     */
    public function get(string $id): ?array
    {
        $row = $this->temporary->row('SELECT * FROM rita_meaning_model WHERE id = ?', [$id]);
        if ($row === null) return null;
        return ['id' => $id, 'model' => json_decode($row['model_json'], true, 512, JSON_THROW_ON_ERROR),
            'encounters' => (int)$row['encounters'], 'memory' => 'temporary',
            'observations' => $this->temporary->rows('SELECT kind, source_ref FROM rita_meaning_observation WHERE model_id = ? ORDER BY kind, source_ref', [$id])];
    }

    /**
     * Read temporary model candidates with provenance, without exposing a writable connection.
     * Condition: this staging memory only. Source: Tulving (1972), Semantic Memory.
     * Example: $memory->models().
     */
    public function models(): array
    {
        return array_map(fn($row) => $this->get($row['id']),
            $this->temporary->rows('SELECT id FROM rita_meaning_model ORDER BY id'));
    }

    /**
     * Deduplicate model hits across concepts/roles before summing encounter counts.
     * Condition: concept IDs and optional role. Source: relational projection; Fillmore (1982), section 2.
     * Example: find([$conceptId], null).
     */
    private function find(array $concepts, ?string $role): array
    {
        if ($role !== null && $this->world->row('SELECT id FROM rita_meaning_role WHERE id = ?', [$role]) === null) {
            return ['status' => 'unknown', 'reason' => 'unknown_role', 'models' => [], 'encounters' => 0];
        }
        $ids = [];
        $known = false;
        foreach ($concepts as $concept) {
            if ($this->world->row('SELECT id FROM rita_concept WHERE id = ?', [$concept]) === null) continue;
            $known = true;
            $sql = 'SELECT model_id FROM rita_meaning_model_role WHERE concept_id = ?';
            $args = [$concept];
            if ($role !== null) { $sql .= ' AND role_id = ?'; $args[] = $role; }
            foreach ($this->temporary->rows($sql, $args) as $row) $ids[$row['model_id']] = true;
        }
        $models = [];
        foreach (array_keys($ids) as $id) $models[] = $this->get($id);
        usort($models, fn($a, $b) => ($b['encounters'] <=> $a['encounters']) ?: strcmp($a['id'], $b['id']));
        return ['status' => $known ? 'known' : 'unknown', 'models' => $models,
            'encounters' => array_sum(array_column($models, 'encounters'))];
    }

    /**
     * Canonicalize role multisets without parse positions; retain polarity, questions and unknown evidence.
     * Condition: extraction contract; invalid or non-grounded known mentions are refused, not guessed.
     * Source: Fillmore (1982), section 2. Example: normalizeModel($model).
     */
    private function normalizeModel(array $model): ?array
    {
        if (($model['format'] ?? null) !== 'rita-meaning/1' || !is_array($model['roles'] ?? null) ||
            !is_array($model['unresolved'] ?? null) || !in_array($model['status'] ?? null, ['known', 'partial'], true) ||
            !array_key_exists('negation', $model) || !array_key_exists('question', $model)) return null;
        $roles = array_column($this->world->rows('SELECT id FROM rita_meaning_role'), 'id');
        if ($roles === []) return null;
        foreach ($model['roles'] as $role => $mentions) {
            if (!in_array($role, $roles, true) || !is_array($mentions) || !array_is_list($mentions)) return null;
            foreach ($mentions as &$mention) {
                if (!is_array($mention) || !array_key_exists('concept', $mention) ||
                    !in_array($mention['status'] ?? null, ['known', 'unknown'], true)) return null;
                if ($mention['status'] === 'known' && (!is_string($mention['concept']) ||
                    $this->world->row('SELECT id FROM rita_concept WHERE id = ?', [$mention['concept']]) === null)) return null;
                if ($mention['status'] === 'unknown' && $mention['concept'] !== null && $role !== 'unknown') return null;
                unset($mention['ref'], $mention['evidence']);
                ksort($mention);
                if ($mention['status'] === 'unknown' || $role === 'unknown') $model['status'] = 'partial';
            }
            unset($mention);
            usort($mentions, fn($a, $b) => strcmp(json_encode($a, JSON_THROW_ON_ERROR), json_encode($b, JSON_THROW_ON_ERROR)));
            $model['roles'][$role] = $mentions;
        }
        foreach ($roles as $role) $model['roles'][$role] ??= [];
        ksort($model['roles']);
        if ($model['unresolved'] !== []) $model['status'] = 'partial';
        ksort($model);
        return $model;
    }
}
