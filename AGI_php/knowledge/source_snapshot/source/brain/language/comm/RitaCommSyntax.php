<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/** Syntax over explicitly supplied morphological and structural evidence, not a text parser. */
final class RitaCommSyntax
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Check shared categories; plural attributives do not require gender.
     * Condition: head/dependent POS and case/number; singular also needs gender.
     * Source: Russian Grammar (1980), vol. II, section Agreement in Word Combinations.
     * Example: agreement(['pos'=>'NOUN','number'=>'pl','case'=>'dat'], $adjective).
     */
    public function agreement(array $head, array $dependent): array
    {
        $rule = $this->relation('agreement', $head, $dependent);
        if ($rule === null) return $this->unknown('relation.unattested');
        $domains = json_decode($rule['head_features'], true, 512, JSON_THROW_ON_ERROR);
        $required = [];
        foreach (explode(',', $rule['required_form']) as $feature) {
            if ($feature === 'gender' && ($head['number'] ?? null) === 'pl') continue;
            if (!isset($head[$feature])) return $this->unknown('head.features.missing', $rule);
            if (!isset($domains[$feature]) || !in_array($head[$feature], $domains[$feature], true)) {
                return $this->unknown('head.features.unattested', $rule);
            }
            $required[$feature] = $head[$feature];
        }
        return $this->compare($required, $dependent, $rule);
    }

    /**
     * Select an attested lexical frame, never infer case from a suffix or verb ending.
     * Condition: exact lemma/POS, optional preposition and semantic role selectors.
     * Source: Rozental, Practical Stylistics, section Government; Russian Grammar II,
     * section Strong and Weak Government. Examples: government($lemma, 'VERB', '', 'patient').
     * Multiple cases/roles remain alternatives; one attested frame is not exhaustive valency.
     * Local frames take priority per evidence key; shared government is read-only fallback.
     */
    public function government(string $lemma, string $pos, ?string $prep = null, ?string $role = null): array
    {
        $frames = [];
        foreach ($this->data('rita_comm_syntax_evidence') as $evidence) {
            if ($evidence['head'] !== $lemma || $evidence['head_pos'] !== $pos) continue;
            if ($prep !== null && $evidence['prep'] !== $prep) continue;
            if ($role !== null && $evidence['role'] !== $role) continue;
            foreach (['rita_comm_govern', 'rita_govern'] as $table) {
                if ($table === 'rita_govern' && $this->mem->value('SELECT 1 FROM rita_govern LIMIT 1') === null) continue;
                $matched = false;
                foreach ($this->data($table) as $frame) {
                    if ($frame['head'] !== $lemma || $frame['prep'] !== $evidence['prep']
                        || $frame['gram'] !== $evidence['gram'] || $frame['role'] !== $evidence['role']) continue;
                    $frames[] = ['required' => ['case' => $frame['gram'], 'prep' => $frame['prep']],
                        'role' => $frame['role'], 'sense' => $evidence['sense'],
                        'example' => $evidence['example'], 'counterexample' => $evidence['counterexample'],
                        'source' => $evidence['source'], 'exception' => $evidence['kind'] === 'exception'];
                    $matched = true;
                }
                if ($matched) break;
            }
        }
        if ($frames === []) return $this->unknown('frame.unattested');
        return ['status' => count($frames) === 1 ? 'known' : 'unknown',
            'reason' => count($frames) === 1 ? 'frame.attested' : 'frame.ambiguous',
            'coverage' => 'attested.frames.only', 'frames' => $frames];
    }

    /**
     * Validate one selected government frame; lexical exceptions stay separate evidence.
     * Condition: dependent case and prep explicitly supplied, including empty prep.
     * Source: Rozental, Practical Stylistics, section Errors in Government.
     * Example: checkGovernment($lemma, 'VERB', ['case'=>'dat','prep'=>''], 'recipient').
     */
    public function checkGovernment(string $lemma, string $pos, array $dependent, ?string $role = null): array
    {
        if (!isset($dependent['prep']) || !is_string($dependent['prep'])) return $this->unknown('prep.missing');
        $result = $this->government($lemma, $pos, $dependent['prep'], $role);
        if ($result['status'] !== 'known') return $result;
        $frame = $result['frames'][0];
        // Exceptional lexical requirements are authoritative, not generalized to synonyms.
        if ($frame['exception']) {
            return $this->compare($frame['required'], $dependent, $frame) + ['branch' => 'lexical.exception'];
        }
        return $this->compare($frame['required'], $dependent, $frame) + ['branch' => 'attested.government'];
    }

    /**
     * Check an invariable dependent rather than inventing a case agreement.
     * Condition: licensed POS pair and explicit invariability evidence.
     * Source: Russian Grammar II, section Adjunction. Example: adjunction($verb, $adverb).
     */
    public function adjunction(array $head, array $dependent): array
    {
        $rule = $this->relation('adjunction', $head, $dependent);
        if ($rule === null) return $this->unknown('relation.unattested');
        return $this->compare(['invariable' => true], $dependent, $rule);
    }

    /**
     * Classify a supplied clause graph; do not count finite verbs in raw text.
     * Condition: nonempty clauses with subject/predicate booleans and a connected tree
     * of typed links. Missing structural evidence is unknown, never a guessed sentence.
     * Source: Russian Grammar II, sections Simple Sentence and Complex Sentence.
     * Example: sentence([['subject'=>true,'predicate'=>true]], []).
     */
    public function sentence(array $clauses, array $links): array
    {
        $clauses = array_values($clauses);
        $n = count($clauses);
        if ($n === 0) return $this->unknown('clauses.missing');
        $parts = [];
        foreach ($clauses as $clause) {
            if (!is_array($clause) || !is_bool($clause['subject'] ?? null)
                || !is_bool($clause['predicate'] ?? null)) return $this->unknown('clause.features.missing');
            $key = $clause['subject'] && $clause['predicate'] ? 'simple.two_member'
                : (!$clause['subject'] && !$clause['predicate'] ? null : 'simple.one_member');
            if ($key === null) return $this->unknown('clause.incomplete');
            $part = $this->byId($key);
            if ($key === 'simple.one_member') {
                $subtype = $clause['one_member'] ?? null;
                $part = is_string($subtype) ? $this->byId('one_member.' . $subtype) : null;
                if ($part === null || $part['kind'] !== 'sentence') return $this->unknown('one_member.unresolved');
                $result = $this->compare(json_decode($part['head_features'], true, 512, JSON_THROW_ON_ERROR), $clause, $part);
                if ($result['status'] !== 'compatible') return $result;
            }
            $parts[] = $part;
        }
        if ($n === 1) {
            if ($links !== []) return $this->unknown('links.invalid');
            return $parts[0] === null ? $this->unknown('type.unattested') : ['status' => 'known', 'type' => $parts[0]];
        }
        if (count($links) !== $n - 1) return $this->unknown('links.not_tree');
        $parent = range(0, $n - 1);
        $types = [];
        $relations = [];
        foreach ($links as $link) {
            if (!is_array($link)) return $this->unknown('link.invalid');
            $a = $link['from'] ?? null;
            $b = $link['to'] ?? null;
            $type = $link['type'] ?? null;
            if (!is_int($a) || !is_int($b) || $a < 0 || $b < 0 || $a >= $n || $b >= $n || $a === $b
                || !in_array($type, ['coordinate', 'subordinate', 'asyndetic'], true)) return $this->unknown('link.invalid');
            $rule = $this->byId('link.' . $type);
            if ($rule === null) return $this->unknown('link.unattested');
            while ($parent[$a] !== $a) $a = $parent[$a];
            while ($parent[$b] !== $b) $b = $parent[$b];
            if ($a === $b) return $this->unknown('links.cyclic');
            $parent[$a] = $b;
            if ($type === 'subordinate') {
                $subtype = $link['subtype'] ?? null;
                $sub = is_string($subtype) ? $this->byId('subordinate.' . $subtype) : null;
                if ($sub === null) return $this->unknown('subtype.unattested');
                $relations[] = $sub;
            } else $relations[] = $rule;
            $types[] = $type;
        }
        $key = count(array_unique($types)) > 1 ? 'complex.mixed' : 'complex.' . $types[0];
        $rule = $this->byId($key);
        if ($rule === null || in_array(null, $parts, true)) return $this->unknown('type.unattested');
        return ['status' => 'known', 'type' => $rule, 'clauses' => $parts, 'relations' => $relations];
    }

    /**
     * Recognize homogeneous members only with a shared head, role and question.
     * Condition: at least two explicitly annotated members; surface POS may differ.
     * Source: Rozental, Punctuation, section Homogeneous Members. Example: homogeneous($members).
     */
    public function homogeneous(array $members): array
    {
        if (count($members) < 2) return $this->unknown('members.insufficient');
        $first = array_values($members)[0];
        if (!is_array($first)) return $this->unknown('member.invalid');
        $required = [];
        foreach (['head_id', 'role', 'question'] as $key) {
            if (!isset($first[$key]) || $first[$key] === '') return $this->unknown('member.features.missing');
            $required[$key] = $first[$key];
        }
        $rule = $this->byId('homogeneous');
        if ($rule === null) return $this->unknown('rule.unattested');
        foreach ($members as $member) {
            if (!is_array($member)) return $this->unknown('member.invalid');
            $result = $this->compare($required, $member, $rule);
            if ($result['status'] !== 'compatible') return $result;
        }
        return ['status' => 'compatible', 'evidence' => $rule, 'punctuation' => 'context.required'];
    }

    /**
     * Apply isolation conditions and lexical exceptions, not commas around any modifier.
     * Condition: annotated construction; exception evidence is checked before defaults.
     * Source: Rozental, Punctuation, sections Detached Attributes and Adverbials.
     * Example: isolation('participial', ['expanded'=>true,'position'=>'after','predicative_link'=>false]).
     */
    public function isolation(string $kind, array $features): array
    {
        foreach (['exception', 'isolation'] as $branch) {
            foreach ($this->data('rita_comm_syntax_rule') as $rule) {
                if ($rule['kind'] !== $branch || $rule['head_pos'] !== $kind) continue;
                $required = json_decode($rule['head_features'], true, 512, JSON_THROW_ON_ERROR);
                $result = $this->compare($required, $features, $rule);
                if ($result['status'] === 'unknown') return $result;
                if ($result['status'] === 'compatible') return ['status' => 'known',
                    'isolate' => $rule['required_form'] === 'isolate', 'evidence' => $rule];
            }
        }
        return $this->unknown('isolation.context.required');
    }

    /**
     * Explain order relative to a declared neutral order, without changing dependencies.
     * Condition: unique token IDs, same permutation, explicit focused constituent.
     * Source: Russian Grammar II, section Actual Division and Word Order.
     * Example: wordOrder(['s','v','o'], ['o','v','s'], 'o').
     */
    public function wordOrder(array $neutral, array $actual, ?string $focus = null): array
    {
        if ($neutral === [] || count(array_filter($neutral, 'is_string')) !== count($neutral)
            || count(array_filter($actual, 'is_string')) !== count($actual)) return $this->unknown('order.invalid');
        if (count(array_unique($neutral)) !== count($neutral) || count(array_unique($actual)) !== count($actual)) {
            return $this->unknown('order.ids.ambiguous');
        }
        $a = $neutral;
        $b = $actual;
        sort($a);
        sort($b);
        if ($a !== $b) return $this->unknown('order.members.changed');
        $direct = array_values($neutral) === array_values($actual);
        if ($focus !== null && !in_array($focus, $actual, true)) return $this->unknown('focus.invalid');
        if (!$direct && ($focus === null || !in_array($focus, $actual, true))) return $this->unknown('focus.missing');
        $rule = $this->byId($direct ? 'order.direct' : 'order.inverse');
        return $rule === null ? $this->unknown('order.unattested') : ['status' => 'known',
            'order' => $direct ? 'direct' : 'inverse', 'focus' => $focus,
            'evidence' => $rule, 'meaning_preservation' => 'dependencies.required'];
    }

    /** Select a POS pattern. Source: Russian Grammar II, Word Combinations. Example: relation('agreement', $h, $d). */
    private function relation(string $kind, array $head, array $dependent): ?array
    {
        foreach ($this->data('rita_comm_syntax_rule') as $rule) {
            if ($rule['kind'] === $kind && $rule['head_pos'] === ($head['pos'] ?? null)
                && $rule['dependent_pos'] === ($dependent['pos'] ?? null)) return $rule;
        }
        return null;
    }

    /** Compare known features, distinguishing conflict from absence. Source: Rita evidence contract. Example: compare($need,$got,$row). */
    private function compare(array $required, array $actual, array $evidence): array
    {
        $missing = [];
        $conflicts = [];
        foreach ($required as $key => $value) {
            if (!array_key_exists($key, $actual) || $actual[$key] === null) $missing[] = $key;
            elseif ($actual[$key] !== $value) $conflicts[$key] = ['required' => $value, 'actual' => $actual[$key]];
        }
        return ['status' => $conflicts !== [] ? 'incompatible' : ($missing !== [] ? 'unknown' : 'compatible'),
            'required' => $required, 'missing' => $missing, 'conflicts' => $conflicts, 'evidence' => $evidence];
    }

    /** Read a descriptive entity, never execute it. Source: comm syntax data schema. Example: byId('order.direct'). */
    private function byId(string $id): ?array
    {
        foreach ($this->data('rita_comm_syntax_rule') as $row) if ($row['id'] === $id) return $row;
        return null;
    }

    /** Preserve uncertainty. Source: Rita evidence contract. Example: unknown('frame.unattested'). */
    private function unknown(string $reason, ?array $evidence = null): array
    {
        return ['status' => 'unknown', 'reason' => $reason, 'evidence' => $evidence];
    }

    /** Generation-aware reads. Source: RitaMemory::tableGen. Example: data('rita_govern'). */
    private function data(string $table): array
    {
        if (!in_array($table, ['rita_comm_syntax_rule', 'rita_comm_syntax_evidence', 'rita_comm_govern', 'rita_govern'], true)) return [];
        $gen = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $gen) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table);
            $this->generation[$table] = $gen;
        }
        return $this->cache[$table];
    }
}
