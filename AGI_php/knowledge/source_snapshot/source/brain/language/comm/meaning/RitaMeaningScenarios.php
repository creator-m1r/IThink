<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMeaningMemory.php';

/** Evidence-based contiguous scripts in isolated staging memory; no world-memory approval. */
final class RitaMeaningScenarios
{
    private RitaMemory $staging;

    /**
     * Load data containers into a private in-memory connection, never into the world connection.
     * Condition: grounded world and meaning KB. Source: project P-246; Tulving (1972).
     * Example: new RitaMeaningScenarios($world).
     */
    public function __construct(private RitaMemory $world)
    {
        $this->staging = RitaMemory::open(':memory:');
        $sql = file_get_contents(__DIR__ . '/../../../../kb/99-meaning-scenarios.sql');
        if ($sql === false) throw new RuntimeException('scenario_schema_unavailable');
        foreach (RitaMemory::statements($sql) as $statement) $this->staging->exec($statement);
    }

    /**
     * Reuse sentence parsing; bindings identify participants across sentences explicitly.
     * Condition: ordered sentences, episode reference and bindings[step][role][mention] = entity ID.
     * Source: Fillmore (1968), section 3; Chambers & Jurafsky (2008), section 3.
     * Ending is source metadata, not inferred from punctuation or the last supplied sentence.
     * Example: $scripts->observeTexts($texts, $bindings, 'book', 'book:chapter:episode', 'right_censored').
     */
    public function observeTexts(array $texts, array $bindings, string $origin, string $reference, string $ending = 'unknown'): array
    {
        $reader = new RitaMeaningExtraction($this->world);
        $models = [];
        foreach ($texts as $text) {
            if (!is_string($text)) return ['status' => 'unknown', 'reason' => 'invalid_text'];
            $models[] = $reader->extract($text);
        }
        return $this->observeModels($models, $bindings, $origin, $reference, $ending);
    }

    /**
     * Retrieve existing semantic models without reparsing or discarding their origin references.
     * Condition: ordered IDs from the supplied semantic memory; ending supplied separately.
     * Source: Tulving (1972), Semantic Memory; Schank & Abelson (1977), chapter 3.
     * Example: $scripts->observeMemory($memory, $ids, $bindings, 'knowledge', $episode).
     */
    public function observeMemory(RitaMeaningMemory $memory, array $ids, array $bindings, string $origin, string $reference, string $ending = 'unknown'): array
    {
        $models = [];
        foreach ($ids as $id) {
            if (!is_string($id) || ($stored = $memory->get($id)) === null) {
                return ['status' => 'unknown', 'reason' => 'missing_model'];
            }
            $model = $stored['model'];
            $model['scenario_evidence'] = $stored['observations'];
            $models[] = $model;
        }
        return $this->observeModels($models, $bindings, $origin, $reference, $ending);
    }

    /**
     * Record a source-positioned episode, refusing unresolved, interrogative or negated events.
     * Condition: one grounded action per model, explicit entity identity for participant mentions.
     * A changed reading of the same source position is refused, not silently replaced or counted twice.
     * Missing ending is unknown; completion must be explicitly annotated, not guessed.
     * Source: Chambers & Jurafsky (2008), section 3; Fillmore (1982), section 2;
     * Klein & Moeschberger (2003), section 3.2 (right censoring; no survival estimator here).
     * Example: $scripts->observeModels($models, $bindings, 'world', $episodeId, 'complete').
     */
    public function observeModels(array $models, array $bindings, string $origin, string $reference, string $ending = 'unknown'): array
    {
        $profile = $this->profile();
        if (!in_array($ending, ['complete', 'right_censored', 'unknown'], true) ||
            $this->staging->row('SELECT id FROM rita_meaning_episode_ending WHERE id=?', [$ending]) === null) {
            return ['status' => 'unknown', 'reason' => 'invalid_episode_ending'];
        }
        if (!array_is_list($models) || count($models) < 2 || trim($reference) === '' ||
            $this->world->row('SELECT id FROM rita_meaning_origin WHERE id = ?', [$origin]) === null) {
            return ['status' => 'unknown', 'reason' => 'invalid_episode_or_source'];
        }
        $participantRoles = json_decode($profile['participant_roles'], true, 512, JSON_THROW_ON_ERROR);
        $knownRoles = array_column($this->world->rows('SELECT id FROM rita_meaning_role'), 'id');
        $events = [];
        foreach ($models as $i => $model) {
            if (!is_array($model) || ($model['format'] ?? null) !== 'rita-meaning/1' ||
                ($model['status'] ?? null) !== 'known' || ($model['unresolved'] ?? null) !== [] ||
                ($model['negation'] ?? null) !== 'no' || ($model['question'] ?? null) !== 'no' ||
                !is_array($model['roles'] ?? null) || !is_array($model['roles']['action'] ?? null) ||
                count($model['roles']['action']) !== 1 ||
                ($model['roles']['unknown'] ?? []) !== []) {
                return ['status' => 'unknown', 'reason' => 'resolved_asserted_single_event_required', 'step' => $i];
            }
            $participants = [];
            foreach ($model['roles'] as $role => $mentions) {
                if (!in_array($role, $knownRoles, true) || !is_array($mentions) || !array_is_list($mentions)) {
                    return ['status' => 'unknown', 'reason' => 'invalid_roles', 'step' => $i];
                }
                foreach ($mentions as $j => $mention) {
                    if (!is_array($mention) || ($mention['status'] ?? null) !== 'known' ||
                        !is_string($mention['concept'] ?? null) ||
                        $this->world->value('SELECT id FROM rita_concept WHERE id = ?', [$mention['concept']]) === null) {
                        return ['status' => 'unknown', 'reason' => 'ungrounded_mention', 'step' => $i];
                    }
                    if (!in_array($role, $participantRoles, true)) continue;
                    $entity = $bindings[$i][$role][$j] ?? null;
                    if (!is_string($entity) || trim($entity) === '') {
                        return ['status' => 'unknown', 'reason' => 'explicit_entity_binding_required', 'step' => $i];
                    }
                    $participants[] = ['role' => $role, 'entity' => $entity, 'concept' => $mention['concept']];
                }
            }
            usort($participants, fn($a, $b) => strcmp($a['role'], $b['role']) ?: strcmp($a['entity'], $b['entity']));
            $events[] = ['action' => $model['roles']['action'][0]['concept'], 'participants' => $participants];
        }
        $id = hash('sha256', $this->json([$origin, $reference]));
        $payload = $this->json(['events' => $events, 'models' => $models, 'ending' => $ending]);
        $old = $this->staging->row('SELECT payload FROM rita_meaning_scenario_episode WHERE id = ?', [$id]);
        if ($old !== null) return ['status' => $old['payload'] === $payload ? 'duplicate' : 'unknown',
            'reason' => $old['payload'] === $payload ? null : 'source_reading_conflict', 'id' => $id];
        $this->staging->exec('REPLACE INTO rita_meaning_scenario_episode (id,kind,features,examples,counterexamples,source,payload) VALUES (?,?,?,?,?,?,?)',
            [$id, $origin, $profile['features'], $profile['examples'], $profile['counterexamples'], $reference, $payload]);
        return ['status' => 'stored', 'id' => $id, 'steps' => count($events), 'memory' => 'temporary'];
    }

    /**
     * Mine bounded contiguous chains with a shared protagonist; count distinct supporting episodes.
     * Condition: at least the SQL minimum of distinct episode observations per structural pattern.
     * Slots preserve participant/role continuity, not merely an unordered bag of actions.
     * Source: Schank & Abelson (1977), chapter 3; Chambers & Jurafsky (2008), section 3.
     * Local variant: bounded exact-action chains, explicit coreference, no induced causal claims.
     * Example: $scripts->mine().
     */
    public function mine(): array
    {
        $p = $this->profile();
        $groups = $transitions = [];
        foreach ($this->staging->rows('SELECT id,payload,source,kind FROM rita_meaning_scenario_episode ORDER BY id') as $row) {
            $events = json_decode($row['payload'], true, 512, JSON_THROW_ON_ERROR)['events'];
            $n = count($events);
            for ($start = 0; $start < $n - 1; $start++) {
                // Each observed adjacency counts once, independently of overlapping script windows.
                if ($this->pattern(array_slice($events, $start, 2)) !== null) {
                    $a = $events[$start]['action'];
                    $b = $events[$start + 1]['action'];
                    $transitions[$a][$b] = ($transitions[$a][$b] ?? 0) + 1;
                }
                for ($length = 2; $length <= min((int)$p['max_steps'], $n - $start); $length++) {
                    $pattern = $this->pattern(array_slice($events, $start, $length));
                    if ($pattern === null) continue;
                    $id = hash('sha256', $this->json($pattern['structure']));
                    $groups[$id]['structure'] = $pattern['structure'];
                    $groups[$id]['episodes'][$row['id']] = true;
                    $groups[$id]['occurrences'][] = ['episode' => $row['id'], 'origin' => $row['kind'],
                        'source' => $row['source'], 'start' => $start, 'concepts' => $pattern['concepts']];
                }
            }
        }
        $scripts = [];
        $db = $this->staging;
        $db->pdo->beginTransaction();
        try {
            foreach (['role', 'step', 'transition', 'data'] as $suffix) $db->exec('DELETE FROM rita_meaning_scenario_' . $suffix);
            foreach ($transitions as $from => $targets) foreach ($targets as $to => $count) {
                $this->write('transition', hash('sha256', $this->json([$from, $to])),
                    ['from' => $from, 'to' => $to, 'count' => $count, 'total' => array_sum($targets),
                        'alternatives' => count($targets)], $p);
            }
            foreach ($groups as $id => $group) {
                if (count($group['episodes']) < (int)$p['min_episodes']) continue;
                $slots = [];
                foreach ($group['occurrences'] as $occurrence) foreach ($occurrence['concepts'] as $slot => $concepts) {
                    foreach ($concepts as $concept) $slots[$slot][$concept] = true;
                }
                $roles = [];
                foreach ($slots as $slot => $concepts) {
                    $roles[$slot] = $this->generalize(array_keys($concepts), (int)$p['max_depth']);
                    $this->write('role', $id . ':' . $slot, ['scenario' => $id, 'slot' => $slot] + $roles[$slot], $p);
                }
                foreach ($group['structure'] as $index => $step) {
                    $this->write('step', $id . ':' . $index, ['scenario' => $id, 'index' => $index] + $step, $p);
                }
                $script = ['id' => $id, 'status' => in_array(null, array_column($roles, 'genus'), true) ? 'partial' : 'known',
                    'support' => count($group['episodes']), 'frequency' => count($group['occurrences']),
                    'steps' => $group['structure'], 'roles' => $roles, 'evidence' => $group['occurrences']];
                $this->write('data', $id, $script, $p);
                $scripts[] = $script;
            }
            $db->pdo->commit();
        } catch (Throwable $error) {
            $db->pdo->rollBack();
            throw $error;
        }
        return ['status' => $scripts === [] ? 'unknown' : 'known', 'scenarios' => $scripts, 'memory' => 'temporary'];
    }

    /**
     * Return Laplace posterior predictive frequencies over observed next-action alternatives only.
     * Condition: mine refreshes current observations; unknown antecedents have no distribution.
     * Source: Manning, Raghavan & Schuetze (2008), section 13.3 (add-one smoothing).
     * Example: $scripts->transitions($actionId). Frequency is not truth, causality or inevitability.
     */
    public function transitions(string $action): array
    {
        $this->mine();
        $alpha = (float)$this->profile()['alpha'];
        $items = [];
        foreach ($this->staging->rows('SELECT payload FROM rita_meaning_scenario_transition ORDER BY id') as $row) {
            $edge = json_decode($row['payload'], true, 512, JSON_THROW_ON_ERROR);
            if ($edge['from'] !== $action) continue;
            $edge['probability'] = ($edge['count'] + $alpha) / ($edge['total'] + $alpha * $edge['alternatives']);
            $items[] = $edge;
        }
        return ['status' => $items === [] ? 'unknown' : 'known', 'distribution' => $items,
            'scope' => 'observed_successors_given_linked_adjacency', 'alpha' => $alpha];
    }

    /**
     * Expose source-positioned observations for downstream prediction, without granting write access.
     * Condition: this object's temporary episodes only. Source: Chambers & Jurafsky (2008), section 3.
     * Example: $scripts->observations().
     */
    public function observations(): array
    {
        $items = [];
        foreach ($this->staging->rows('SELECT id,kind,source,payload FROM rita_meaning_scenario_episode ORDER BY id') as $row) {
            $payload = json_decode($row['payload'], true, 512, JSON_THROW_ON_ERROR);
            $items[$row['id']] = ['origin' => $row['kind'], 'source' => $row['source']] + $payload;
        }
        return $items;
    }

    /**
     * Canonicalize episode-local entities into slots; require an entity in every chain step.
     * Condition: grounded events and explicit bindings; slots keep role changes visible.
     * Source: Chambers & Jurafsky (2008), section 3, protagonist chains.
     * Example: pattern($events).
     */
    private function pattern(array $events): ?array
    {
        $slots = $concepts = $presence = $structure = [];
        foreach ($events as $i => $event) {
            $links = [];
            foreach ($event['participants'] as $participant) {
                $entity = $participant['entity'];
                if (!isset($slots[$entity])) $slots[$entity] = count($slots);
                $slot = $slots[$entity];
                $presence[$slot][$i] = true;
                $concepts[$slot][] = $participant['concept'];
                $links[] = ['role' => $participant['role'], 'slot' => $slot];
            }
            $structure[] = ['action' => $event['action'], 'participants' => $links];
        }
        foreach ($presence as $steps) if (count($steps) === count($events)) {
            return ['structure' => $structure, 'concepts' => $concepts];
        }
        return null;
    }

    /**
     * Find the nearest shared proper genus through current established positive is_a relations.
     * Condition: all slot concepts must reach the candidate; bounded BFS protects against cycles.
     * Source: Brachman & Levesque (2004), chapter 9. Example: generalize($ids, $depth).
     */
    private function generalize(array $concepts, int $depth): array
    {
        $common = null;
        foreach ($concepts as $concept) {
            $seen = [$concept => 0];
            $queue = [$concept];
            for ($i = 0; $i < count($queue); $i++) {
                $id = $queue[$i];
                if ($seen[$id] >= $depth) continue;
                foreach ($this->world->rows("SELECT r.obj FROM rita_relation r JOIN rita_concept c ON c.id=r.obj WHERE r.subj=? AND r.rel='is_a' AND r.polarity='+' AND r.cond='' AND r.status IN ('kb','confirmed','given')", [$id]) as $row) {
                    if (isset($seen[$row['obj']])) continue;
                    $seen[$row['obj']] = $seen[$id] + 1;
                    $queue[] = $row['obj'];
                }
            }
            if ($common === null) $common = $seen;
            else {
                $common = array_intersect_key($common, $seen);
                foreach ($common as $id => &$distance) $distance += $seen[$id];
                unset($distance);
            }
        }
        // Identical observed leaves are evidence, not an induced genus.
        if (count($concepts) === 1) unset($common[$concepts[0]]);
        uksort($common, fn($a, $b) => ($common[$a] <=> $common[$b]) ?: strcmp($a, $b));
        return ['genus' => array_key_first($common), 'observed_concepts' => $concepts,
            'status' => $common === [] ? 'unknown' : 'known'];
    }

    /** Read the current data profile. Source: local bounded mining configuration; example: profile(). */
    private function profile(): array
    {
        return $this->staging->row("SELECT * FROM rita_meaning_scenario_profile WHERE id='contiguous'")
            ?? throw new RuntimeException('scenario_profile_unavailable');
    }

    /** Persist derived data only in staging. Source: P-246; example: write('step', $id, $data, $p). */
    private function write(string $table, string $id, array $data, array $profile): void
    {
        $this->staging->exec('REPLACE INTO rita_meaning_scenario_' . $table . ' (id,kind,features,examples,counterexamples,source,payload) VALUES (?,?,?,?,?,?,?)',
            [$id, $table, $profile['features'], $profile['examples'], $profile['counterexamples'], $profile['source'], $this->json($data)]);
    }

    /** Serialize evidence without losing IDs. Source: meaning/1 contract; example: json($data). */
    private function json(array $data): string
    {
        return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }
}
