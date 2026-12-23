<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/** Morpheme inventory and structural compatibility; not a lexical word recognizer. */
final class RitaCommMorpheme
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Read homonymous senses without guessing a sense from spelling alone.
     * Condition: exact spelling and optional kind; missing data stays unknown.
     * Source: Russian Grammar (1980), vol. I, section "Morphemics".
     * Example: $engine->lookup($surface, 'suffix');
     */
    public function lookup(string $surface, ?string $kind = null): array
    {
        $found = [];
        foreach ($this->data('rita_comm_morpheme') as $row) {
            if ($row['morpheme'] === $surface && ($kind === null || $row['kind'] === $kind)) $found[] = $row;
        }
        return ['status' => $found === [] ? 'unknown' : 'known', 'senses' => $found];
    }

    /**
     * Check a supplied segmented chain, never infer a word from substring matches.
     * Condition: sense IDs, base POS and output POS must be supplied explicitly.
     * Source: Russian Grammar (1980), vol. I, "Morphemics", "Word Formation".
     * Example: $engine->validateChain(['p-pere', 'r-lag', 's-a-v', 's-t-inf'], 'VERB', 'VERB');
     */
    public function validateChain(array $ids, string $basePos, string $outputPos): array
    {
        if ($ids === [] || !array_is_list($ids)) return ['status' => 'unknown', 'reason' => 'chain.missing'];
        $inventory = array_column($this->data('rita_comm_morpheme'), null, 'id');
        $parts = [];
        foreach ($ids as $id) {
            if (!is_string($id) || !isset($inventory[$id])) return ['status' => 'unknown', 'reason' => 'morpheme.missing'];
            $parts[] = $inventory[$id];
        }
        $order = $this->checkOrder($parts);
        if ($order['status'] !== 'compatible') return $order;
        $pos = $basePos;
        foreach ($parts as $part) {
            if (!$this->contains($part['pos_from'], $pos)) return ['status' => 'incompatible', 'reason' => 'pos.input', 'id' => $part['id']];
            if ($part['pos_to'] !== '=') $pos = $part['pos_to'];
        }
        if ($pos !== $outputPos) return ['status' => 'incompatible', 'reason' => 'pos.output'];
        foreach ($this->data('rita_comm_morpheme_rule') as $rule) {
            if ($rule['kind'] !== 'ban') continue;
            foreach ($parts as $i => $part) {
                if ($part['id'] === $rule['left_key'] && ($parts[$i + 1]['id'] ?? null) === $rule['right_key']) {
                    return ['status' => 'incompatible', 'reason' => 'pair.forbidden', 'evidence' => $rule];
                }
            }
        }
        return ['status' => 'compatible', 'scope' => 'structure_only', 'lexical_status' => 'unknown', 'parts' => $parts];
    }

    /**
     * Enforce ordered slots with a repeatable compound root/interfix cycle.
     * Condition: one or more roots, no orphan interfix, no prefix after a root.
     * Source: Russian Grammar (1980), vol. I, section "Morphemics".
     * Example: $engine->checkOrder($parts);
     */
    public function checkOrder(array $parts): array
    {
        $slots = [];
        foreach ($this->data('rita_comm_morpheme_rule') as $rule) {
            if ($rule['kind'] === 'slot') $slots[$rule['left_key']] = (int)$rule['value'];
        }
        $previous = null;
        $rank = -1;
        $roots = 0;
        foreach ($parts as $part) {
            $kind = $part['kind'] ?? '';
            if (!isset($slots[$kind])) return ['status' => 'unknown', 'reason' => 'slot.missing'];
            if ($kind === 'root') {
                if ($roots > 0 && $previous !== 'interfix') return ['status' => 'incompatible', 'reason' => 'root.boundary'];
                $roots++;
            }
            if ($kind === 'interfix' && $previous !== 'root') return ['status' => 'incompatible', 'reason' => 'interfix.left'];
            if ($previous === 'interfix' && $kind !== 'root') return ['status' => 'incompatible', 'reason' => 'interfix.right'];
            $compound = $previous === 'interfix' && $kind === 'root';
            if (!$compound && $slots[$kind] < $rank) return ['status' => 'incompatible', 'reason' => 'slot.order'];
            if ($previous === $kind && in_array($kind, ['ending', 'postfix'], true)) return ['status' => 'incompatible', 'reason' => 'slot.repeated'];
            $rank = $slots[$kind];
            $previous = $kind;
        }
        if ($roots === 0 || $previous === 'interfix') return ['status' => 'incompatible', 'reason' => 'root.missing'];
        return ['status' => 'compatible'];
    }

    /**
     * Select a root allomorph from explicit context, processing exceptions first.
     * Condition: a known family, with stress/next/suffix/meaning as required.
     * next is the consonant cluster following the alternating vowel, not the root.
     * Source: Lopatin (ed.), Rules of Russian Spelling (2006), section 1,
     * subsection "Vowels in roots with alternation"; reference stored per row.
     * Example: $engine->selectRoot('lag', ['word' => $word, 'next' => $letter]);
     */
    public function selectRoot(string $family, array $context): array
    {
        $rules = array_values(array_filter($this->data('rita_comm_morpheme_rule'),
            static fn(array $r): bool => $r['left_key'] === $family && in_array($r['kind'], ['alternation', 'exception', 'constraint'], true)));
        if ($rules === []) return ['status' => 'unknown', 'reason' => 'family.missing'];
        $exceptions = array_filter($rules, static fn(array $r): bool => $r['kind'] === 'exception');
        // An unchecked lexical exception cannot be silently generalized.
        if ($exceptions !== [] && (!isset($context['word']) || !is_string($context['word']) || $context['word'] === '')) {
            return ['status' => 'unknown', 'reason' => 'exception.context'];
        }
        foreach ($exceptions as $rule) {
            if ($context['word'] === $rule['value']) return $this->rootResult($rule, true);
        }
        foreach ($rules as $rule) {
            if ($rule['kind'] === 'constraint' && !$this->matchesContext($rule, $context)) {
                return ['status' => 'unknown', 'reason' => 'context.insufficient'];
            }
        }
        $matches = [];
        foreach ($rules as $rule) {
            if ($rule['kind'] === 'alternation' && $this->matchesContext($rule, $context)) $matches[] = $rule;
        }
        if (count($matches) !== 1) return ['status' => 'unknown', 'reason' => $matches === [] ? 'context.insufficient' : 'context.ambiguous'];
        return $this->rootResult($matches[0], false);
    }

    /**
     * Match phonological/semantic observations; no executable expressions in SQL.
     * Condition: strict context types; absent stress is not unstressed.
     * Source: Lopatin (2006), section 1, "Vowels in roots with alternation".
     * Example: called by selectRoot($family, $context).
     */
    private function matchesContext(array $rule, array $context): bool
    {
        switch ($rule['feature']) {
            case 'stress':
                return isset($context['stress']) && is_bool($context['stress'])
                    && ($context['stress'] ? 'stressed' : 'unstressed') === $rule['value'];
            case 'next':
            case 'suffix':
            case 'meaning':
                $key = $rule['feature'];
                return isset($context[$key]) && is_string($context[$key]) && $this->contains($rule['value'], $context[$key]);
            case 'suffix_other':
                return array_key_exists('suffix', $context) && is_string($context['suffix'])
                    && !$this->contains($rule['value'], $context['suffix']);
            default:
                return false;
        }
    }

    /**
     * Resolve the selected sense from memory; a dangling reference stays unknown.
     * Condition: rule right_key refers to a root row.
     * Source: Russian Grammar (1980), vol. I, "Morphemics".
     * Example: internal result of selectRoot().
     */
    private function rootResult(array $rule, bool $exception): array
    {
        foreach ($this->data('rita_comm_morpheme') as $row) {
            if ($row['id'] === $rule['right_key'] && $row['kind'] === 'root') {
                return ['status' => 'known', 'morpheme' => $row, 'exception' => $exception, 'evidence' => $rule];
            }
        }
        return ['status' => 'unknown', 'reason' => 'root.missing'];
    }

    /** Exact membership in a stored feature list. Source: SQL field contract. Example: contains($list, $pos). */
    private function contains(string $list, string $value): bool
    {
        return in_array($value, explode('|', $list), true);
    }

    /** Generation-aware reads. Source: RitaMemory::tableGen contract. Example: data('rita_comm_morpheme'). */
    private function data(string $table): array
    {
        if (!in_array($table, ['rita_comm_morpheme', 'rita_comm_morpheme_rule'], true)) return [];
        $generation = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $generation) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table . ' ORDER BY id');
            $this->generation[$table] = $generation;
        }
        return $this->cache[$table];
    }
}
