<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';
require_once __DIR__ . '/../../../ports/RitaPorts.php';

/** Concept-grounded projection of the existing sentence port; no tokenization or parsing here. */
final class RitaMeaningExtraction
{
    private ?RitaPorts $ports;
    private array $cache = [];

    public function __construct(private RitaMemory $mem, ?RitaPorts $ports = null)
    {
        $this->ports = $ports;
    }

    /**
     * Read an utterance through the real sentence port, then project its roles.
     * Condition: deployed language/world KB. Source: Fillmore (1968), The Case for Case, section 3.
     * Example: $reader->extract($text).
     */
    public function extract(string $text): array
    {
        $this->ports ??= new RitaPorts($this->mem);
        return $this->fromSentence($this->ports->port('sentence')->call(['text' => $text]));
    }

    /**
     * Preserve all mentions; absent roles differ from mentions with unknown concepts.
     * Condition: sentence.situation/1 output. Source: Fillmore (1982), Frame Semantics, section 2.
     * Example: $reader->fromSentence($situation).
     */
    public function fromSentence(array $sit): array
    {
        $roles = [];
        foreach ($this->data('rita_meaning_role') as $row) $roles[$row['id']] = [];
        $out = ['format' => 'rita-meaning/1', 'roles' => $roles, 'unresolved' => [],
            'question' => $sit['qmark'] ?? 'unknown', 'negation' => $sit['neg'] ?? 'unknown',
            'scope' => 'sentence', 'status' => 'known'];
        foreach ($sit['verbs'] ?? [] as $i => $verb) {
            $value = $this->resolveConcept($verb, $sit);
            $this->append($out, 'action', $value, 'verbs:' . $i, ['predicate']);
        }
        foreach ($sit['nps'] ?? [] as $i => $np) {
            $value = $this->resolveConcept($np, $sit);
            $selection = $this->selectRole($np, $value['concept']);
            if (($sit['verbs'] ?? []) === [] && in_array($selection['role'], ['agent', 'object', 'instrument'], true)) {
                $selection = ['role' => 'unknown', 'evidence' => ['missing_predicate_frame']];
            }
            $this->append($out, $selection['role'], $value, 'nps:' . $i, $selection['evidence']);
        }
        foreach ($sit['unknown'] ?? [] as $word) $out['unresolved'][] = ['reason' => 'unknown_word', 'word' => $word];
        if (($sit['verbs'] ?? []) === []) $out['unresolved'][] = ['reason' => 'missing_action'];
        // The flat sentence contract cannot safely bind multiple predicates to their participants.
        if (count($sit['verbs'] ?? []) > 1) $out['unresolved'][] = ['reason' => 'multiple_predicates'];
        if ($out['unresolved'] !== []) $out['status'] = 'partial';
        return $out;
    }

    /**
     * Ground a reading in existing concepts, never in a generated lex:* address.
     * Condition: exact name or unambiguous lexical sense; corrections are not accepted as identity.
     * Source: Jurafsky & Martin, Speech and Language Processing, chapter Word Senses and WordNet.
     * Example: $reader->resolveConcept($nounPhrase, $situation).
     */
    public function resolveConcept(array $mention, array $sit = []): array
    {
        $lemma = (string)($mention['head'] ?? $mention['lemma'] ?? '');
        $unknown = ['concept' => null, 'status' => 'unknown', 'candidates' => [], 'reason' => 'missing_concept'];
        if (($mention['kind'] ?? '') === 'unknown' || $lemma === '') return $unknown;
        foreach ($sit['corrections'] ?? [] as $correction) {
            foreach ($sit['readings'] ?? [] as $reading) {
                if (($reading['lemma'] ?? '') === $lemma && ($reading['word'] ?? '') === ($correction['from'] ?? null)) {
                    return array_replace($unknown, ['reason' => 'corrected_reading']);
                }
            }
        }
        $mods = implode(' ', array_column($mention['mods'] ?? [], 'lemma'));
        $names = $this->mem->rows('SELECT id FROM rita_concept WHERE head = ? AND mods = ? AND tail = ?', [$lemma, $mods, '']);
        $ids = array_column($names, 'id');
        if ($mods === '') {
            foreach ($this->mem->rows('SELECT concept FROM rita_sense WHERE lemma = ? ORDER BY n', [$lemma]) as $sense) {
                if ($this->mem->value('SELECT id FROM rita_concept WHERE id = ?', [$sense['concept']]) !== null) $ids[] = $sense['concept'];
            }
            $id = $mention['concept'] ?? null;
            if (is_string($id) && !str_starts_with($id, 'lex:') && $this->mem->value('SELECT id FROM rita_concept WHERE id = ?', [$id]) !== null) $ids[] = $id;
        }
        $ids = array_values(array_unique($ids));
        sort($ids);
        if (count($ids) !== 1) return array_replace($unknown, ['candidates' => $ids,
            'reason' => $ids === [] ? 'missing_concept' : 'ambiguous_concept']);
        return ['concept' => $ids[0], 'status' => 'known', 'candidates' => $ids, 'reason' => null];
    }

    /**
     * Apply explicit exceptions before general case/frame correspondences; competing roles stay unknown.
     * Condition: sentence noun phrase with government role and cases.
     * Source: Fillmore (1968), section 3; FrameNet Book (2016), chapter Frame Elements.
     * Example: $reader->selectRole($nounPhrase, $conceptId).
     */
    public function selectRole(array $np, ?string $concept): array
    {
        $prep = (string)($np['prep'] ?? '');
        $cases = (array)($np['cases'] ?? []);
        $input = preg_replace('/_\d+$/', '', (string)($np['role'] ?? ''));
        $matches = [];
        foreach ($this->data('rita_meaning_binding') as $b) {
            if ($b['prep'] !== '*' && $b['prep'] !== $prep) continue;
            if ($b['gram'] !== '*' && !in_array($b['gram'], $cases, true)) continue;
            if ($b['input_role'] !== '*' && $b['input_role'] !== $input) continue;
            if ($b['root'] !== '' && ($concept === null || !$this->isA($concept, $b['root']))) continue;
            $matches[] = $b;
        }
        $exceptions = array_values(array_filter($matches, fn($b) => $b['kind'] === 'exception'));
        if ($exceptions !== []) $matches = $exceptions;
        if ($matches !== []) {
            $roles = array_values(array_unique(array_column($matches, 'role_id')));
            return ['role' => count($roles) === 1 ? $roles[0] : 'unknown', 'evidence' => array_column($matches, 'id')];
        }
        // Reuse existing preposition/case containers; n is ordering, not an observed frequency.
        $frames = [];
        foreach ($this->data('rita_frame_role') as $frame) {
            if ($frame['prep'] !== $prep || !in_array($frame['gram'], $cases, true)) continue;
            foreach ($this->data('rita_meaning_role') as $role) {
                if ($role['frame_role'] === $frame['role']) $frames[$role['id']] = true;
            }
        }
        return ['role' => count($frames) === 1 ? (string)array_key_first($frames) : 'unknown',
            'evidence' => $frames === [] ? [] : ['rita_frame_role']];
    }

    /**
     * Match a role question without inventing its answer; return ambiguity explicitly.
     * Condition: exact question data. Source: Russian Grammar (1980), volume II, section Case Forms.
     * Example: $reader->roleForQuestion($question).
     */
    public function roleForQuestion(string $question): array
    {
        $roles = [];
        foreach ($this->data('rita_meaning_question') as $row) if ($row['question'] === $question) $roles[] = $row['role_id'];
        $roles = array_values(array_unique($roles));
        return ['role' => count($roles) === 1 ? $roles[0] : 'unknown', 'candidates' => $roles];
    }

    /**
     * Follow positive, unconditional, non-hypothetical is_a edges with cycle protection.
     * Condition: existing concept IDs. Source: Brachman & Levesque (2004), chapter 9, Inheritance.
     * Example: $reader->isA($concept, $root).
     */
    public function isA(string $concept, string $root): bool
    {
        $pending = [$concept];
        $seen = [];
        while ($pending !== []) {
            $id = array_pop($pending);
            if (isset($seen[$id])) continue;
            $seen[$id] = true;
            if ($id === $root) return true;
            foreach ($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'is_a' AND polarity = '+' AND cond = '' AND status IN ('kb', 'confirmed', 'given')", [$id]) as $row) {
                $pending[] = (string)$row['obj'];
            }
        }
        return false;
    }

    /**
     * Store evidence, not fabricated probabilities; condition: projected mention.
     * Source: Fillmore (1982), section 2. Example: append($out, $role, $value, $ref, $evidence).
     */
    private function append(array &$out, string $role, array $value, string $ref, array $evidence): void
    {
        $entry = $value + ['ref' => $ref, 'evidence' => $evidence];
        if ($role === 'unknown') $entry['status'] = 'unknown';
        $out['roles'][$role][] = $entry;
        if ($entry['status'] === 'unknown') $out['unresolved'][] = ['ref' => $ref,
            'reason' => $role === 'unknown' ? 'unknown_role' : $value['reason']];
    }

    /**
     * Invalidate data on revision; condition: fixed internal table name.
     * Source: RitaMemory::tableGen contract. Example: data('rita_frame_role').
     */
    private function data(string $table): array
    {
        $gen = $this->mem->tableGen($table);
        if (!isset($this->cache[$table]) || $this->cache[$table]['gen'] !== $gen) {
            $this->cache[$table] = ['gen' => $gen, 'rows' => $this->mem->rows('SELECT * FROM ' . $table)];
        }
        return $this->cache[$table]['rows'];
    }
}
