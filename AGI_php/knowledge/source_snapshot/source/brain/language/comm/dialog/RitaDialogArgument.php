<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/** Argument planning over caller-resolved relevance and recorded knowledge. */
final class RitaDialogArgument
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Extract one explicit claim/reason construction without asserting truth.
     * Condition: a whole turn matches one recorded connector, with no quotation,
     * question, or nested connector. Exceptions precede ordinary constructions.
     * Source: Ivin, Logic, section Argumentation; Rozental, Practical Stylistics,
     * section Causal Constructions (section titles, edition not fixed).
     * Example: recognizeArgument($utterance).
     */
    public function recognizeArgument(string $text): array
    {
        $unknown = ['status' => 'unknown', 'claim' => null, 'reason' => null];
        if (preg_match('/[?\x{FF1F}"\x{00AB}\x{00BB}\x{201C}\x{201D}]/u', $text)) {
            return $unknown + ['cause' => 'nonassertive.or.quoted'];
        }
        $rows = $this->data('rita_dialog_argument_cue');
        foreach ($rows as $row) {
            if ($row['kind'] !== 'exception') continue;
            if ($this->cueMatches($row['form'], $text) !== []) {
                return $unknown + ['cause' => 'exception', 'source' => $row['source']];
            }
        }
        $matches = [];
        foreach ($rows as $row) {
            if ($row['kind'] !== 'reason' && $row['kind'] !== 'conclusion') continue;
            foreach ($this->cueMatches($row['form'], $text) as $span) {
                $matches[] = $span + ['cue' => $row];
            }
        }
        if (count($matches) !== 1) return $unknown + ['cause' => 'ambiguous.or.absent'];
        $match = $matches[0];
        $before = trim(substr($text, 0, $match['offset']), " \t\n\r,;:");
        $after = ltrim(trim(substr($text, $match['offset'] + $match['length'])), ",;: \t\r\n");
        // Multiple sentences require discourse parsing, not a connector guess.
        if ($before === '' || $after === '' || preg_match('/[.!;:\n]/u', $before)
            || preg_match('/[.!;:\n].*\p{L}/us', $after)) {
            return $unknown + ['cause' => 'clause.boundary'];
        }
        $causal = $match['cue']['kind'] === 'reason';
        return ['status' => 'candidate', 'claim' => $causal ? $before : $after,
            'reason' => $causal ? $after : $before, 'cue' => $match['cue']['id'],
            'source' => $match['cue']['source'], 'truth' => 'unknown'];
    }

    /**
     * Compose thesis, sourced grounds, reservations, and a qualified conclusion.
     * Condition: thesis is resolved text; each link has fact_id, type_id,
     * relation=support|oppose, and scope_confirmed=true from a semantic caller.
     * Links are relevance evidence, not inference rules or proof of entailment.
     * Unknown/missing grounds never yield a categorical conclusion.
     * Source: Ivin, Logic, section Thesis, Arguments and Demonstration;
     * Toulmin, The Uses of Argument, chapter III, Data and Claim.
     * Example: reason($thesis, $resolvedLinks).
     */
    public function reason(string $thesis, array $links): array
    {
        $support = [];
        $oppose = [];
        $unresolved = [];
        $seen = [];
        foreach ($links as $link) {
            if (!is_array($link) || ($link['scope_confirmed'] ?? false) !== true
                || !in_array($link['relation'] ?? null, ['support', 'oppose'], true)
                || !is_string($link['fact_id'] ?? null)
                || !is_string($link['type_id'] ?? null)
                || $this->entity('rita_dialog_argument_type', $link['type_id']) === null) {
                $unresolved[] = ['cause' => 'unresolved.relevance.or.type'];
                continue;
            }
            $key = $link['relation'] . ':' . $link['fact_id'];
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            $ground = $this->readGround($link['fact_id']);
            if ($ground['status'] !== 'known') {
                $unresolved[] = $ground;
                continue;
            }
            $ground['type_id'] = $link['type_id'];
            $ground['relevance_source'] = 'caller.resolved';
            if ($link['relation'] === 'support') $support[] = $ground;
            else $oppose[] = $ground;
        }
        $status = trim($thesis) === '' || $support === [] ? 'unknown'
            : ($oppose !== [] || $unresolved !== [] ? 'qualified' : 'supported');
        $parts = [];
        if (trim($thesis) !== '') $parts[] = $this->frame('thesis', $thesis);
        foreach ($support as $ground) $parts[] = $this->frame('ground', $ground['text']);
        foreach ($oppose as $ground) $parts[] = $this->frame('reservation', $ground['text']);
        $parts[] = $this->frame('conclusion.' . $status);
        return ['status' => $status, 'text' => implode("\n", $parts),
            'thesis' => $thesis, 'support' => $support, 'opposition' => $oppose,
            'unresolved' => $unresolved, 'entailment' => 'not.proved'];
    }

    /**
     * Respond to a resolved proposition, not to the mere presence of a cue.
     * Condition: caller supplies subject/predicate/object strings, bool negated,
     * and scope_confirmed=true for this utterance. An exact positive KB fact
     * permits agreement; only its explicit negation permits a counterargument.
     * Different objects, incomplete scope and missing facts require clarification.
     * Agreement concerns the premise only, not the interlocutor's whole thesis.
     * Source: Ivin, Logic, sections Contradiction and Dispute; Toulmin, chapter III.
     * Example: respond($utterance, $resolvedProposition).
     */
    public function respond(string $text, ?array $argument = null): array
    {
        $recognized = $this->recognizeArgument($text);
        $result = ['status' => 'unknown', 'move' => 'clarify',
            'recognized' => $recognized, 'ground' => null,
            'text' => $this->frame('clarify'), 'agreement_scope' => 'premise.only'];
        if ($argument === null || ($argument['scope_confirmed'] ?? false) !== true
            || !is_bool($argument['negated'] ?? null)) return $result;
        foreach (['subject', 'predicate', 'object'] as $key) {
            if (!is_string($argument[$key] ?? null) || trim($argument[$key]) === '') return $result;
        }
        $facts = $this->mem->rows('SELECT id FROM rita_fact WHERE subject = ? AND predicate = ? AND object = ? ORDER BY id',
            [$argument['subject'], $argument['predicate'], $argument['object']]);
        if ($facts === []) return $result;
        // A matching row must also be expressible with recorded lexical data.
        $ground = $this->readGround((string)$facts[0]['id']);
        if ($ground['status'] !== 'known') return $result;
        $move = $argument['negated'] ? 'counter' : 'agree';
        return ['status' => 'known', 'move' => $move, 'recognized' => $recognized,
            'ground' => $ground, 'text' => $this->frame($move, $ground['text']),
            'agreement_scope' => 'premise.only', 'truth_basis' => 'recorded.kb'];
    }

    /**
     * Read and verbalize a fact by ID, preserving its actual provenance.
     * Condition: a nonempty source, subject label and predicate frame exist;
     * unsupported predicates remain unknown. No default trust score is invented.
     * Source: Rita fact/entity schema; Toulmin, chapter III, Data and Warrant.
     * Example: readGround('airplane_type').
     */
    public function readGround(string $factId): array
    {
        $fact = $this->mem->row('SELECT * FROM rita_fact WHERE id = ?', [$factId]);
        $unknown = ['status' => 'unknown', 'fact_id' => $factId];
        if ($fact === null || trim((string)$fact['src']) === '') return $unknown;
        $subject = $this->mem->row('SELECT title_ru FROM rita_entity WHERE id = ?', [$fact['subject']]);
        $frame = $this->entity('rita_dialog_argument_frame', 'predicate.' . $fact['predicate']);
        if ($subject === null || $frame === null || trim((string)$subject['title_ru']) === '') return $unknown;
        $object = $this->mem->row('SELECT title_ru FROM rita_entity WHERE id = ?', [$fact['object']]);
        $label = $object['title_ru'] ?? $fact['object'];
        if (trim((string)$label) === '') return $unknown;
        $rendered = strtr($frame['text'], ['{subject}' => $subject['title_ru'], '{object}' => $label]);
        return ['status' => 'known', 'fact_id' => $factId, 'text' => $rendered,
            'proposition' => ['subject' => $fact['subject'], 'predicate' => $fact['predicate'],
                'object' => $fact['object'], 'negated' => false],
            'source' => $fact['src'], 'wording_source' => $frame['source']];
    }

    /**
     * Locate lexical connectors without treating stored words as executable SQL.
     * Condition: exact contiguous forms, case/whitespace insensitive.
     * Source: Russian Grammar II, section Causal and Consecutive Conjunctions.
     * Example: cueMatches($form, $text), internal.
     */
    private function cueMatches(string $form, string $text): array
    {
        $parts = preg_split('/\s+/u', trim($form));
        if ($parts === false || $parts === [] || $parts === ['']) {
            throw new UnexpectedValueException('Invalid cue');
        }
        $pattern = '/(?<![\p{L}\p{N}_])' . implode('\s+', array_map(
            static fn(string $part): string => preg_quote($part, '/'), $parts)) . '(?![\p{L}\p{N}_])/iu';
        if (preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE) === false) {
            throw new InvalidArgumentException('Invalid UTF-8');
        }
        return array_map(static fn(array $m): array => ['offset' => $m[1], 'length' => strlen($m[0])], $matches[0]);
    }

    /**
     * Select wording, never a processing rule, from memory.
     * Condition: uniquely keyed SQL frame. Source: local argument data contract.
     * Example: frame('agree', $groundText), internal.
     */
    private function frame(string $id, string $content = ''): string
    {
        $row = $this->entity('rita_dialog_argument_frame', $id);
        if ($row === null) throw new UnexpectedValueException('Missing argument frame: ' . $id);
        return strtr($row['text'], ['{content}' => $content]);
    }

    /**
     * Resolve a semantic entity by its primary key.
     * Condition: internal fixed table name. Source: local SQL schema.
     * Example: entity('rita_dialog_argument_type', 'fact'), internal.
     */
    private function entity(string $table, string $id): ?array
    {
        foreach ($this->data($table) as $row) if ($row['id'] === $id) return $row;
        return null;
    }

    /**
     * Cache linguistic data only until the next recorded table mutation.
     * Condition: internal fixed table name. Source: RitaMemory::tableGen contract.
     * Example: data('rita_dialog_argument_cue'), internal.
     */
    private function data(string $table): array
    {
        $gen = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $gen) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table . ' ORDER BY id');
            $this->generation[$table] = $gen;
        }
        return $this->cache[$table];
    }
}
