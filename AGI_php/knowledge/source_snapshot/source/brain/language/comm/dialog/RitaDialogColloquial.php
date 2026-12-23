<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/** Curated spoken forms and conservative, explicitly hypothetical ellipsis. */
final class RitaDialogColloquial
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Normalize recorded forms, annotate tone, and propose a contextual completion.
     * Condition: previous is the immediately preceding utterance, not arbitrary history.
     * Source: Zemskaya, Russian Colloquial Speech (1987), sections Lexicon and Syntax.
     * Example: analyze($reply, $previousQuestion).
     */
    public function analyze(string $text, ?string $previous = null): array
    {
        $normal = $this->normalizeForms($text);
        return $normal + [
            'shades' => $this->annotateParticles($normal['normalized']),
            'ellipsis' => $this->restoreEllipsis($normal['normalized'], $previous),
            'coverage' => 'curated.forms.and.context.anchors',
        ];
    }

    /**
     * Replace exact attested tokens only, preserving whitespace and punctuation.
     * Condition: one distinct norm; ambiguous exceptions remain unchanged with alternatives.
     * Source: Zemskaya (1987), Lexicon; Lopatin, Russian Orthographic Dictionary,
     * dictionary entries recorded by source in SQL. Example: normalizeForms($utterance).
     */
    public function normalizeForms(string $text): array
    {
        $index = [];
        foreach ($this->data('rita_dialog_colloquial_form') as $row) {
            $index[mb_strtolower($row['form'], 'UTF-8')][] = $row;
        }
        $changes = [];
        $unresolved = [];
        $normalized = preg_replace_callback('/[\p{L}\p{N}]+/u',
            function (array $match) use ($index, &$changes, &$unresolved): string {
                [$original, $offset] = $match[0];
                $rows = $index[mb_strtolower($original, 'UTF-8')] ?? [];
                if ($rows === []) return $original;
                $norms = array_values(array_unique(array_column($rows, 'norm')));
                $exceptions = array_filter($rows, fn(array $r): bool => $r['kind'] === 'ambiguous');
                $evidence = ['original' => $original, 'byte_offset' => $offset,
                    'entries' => array_column($rows, 'id'), 'alternatives' => $norms,
                    'sources' => array_values(array_unique(array_column($rows, 'source')))];
                if ($exceptions !== [] || count($norms) !== 1) {
                    $unresolved[] = $evidence + ['status' => 'unknown'];
                    return $original;
                }
                $changes[] = $evidence + ['norm' => $norms[0], 'kind' => $rows[0]['kind']];
                return $norms[0];
            }, $text, -1, $count, PREG_OFFSET_CAPTURE);
        if ($normalized === null) throw new InvalidArgumentException('Invalid UTF-8 input');
        return ['original' => $text, 'normalized' => $normalized,
            'status' => $unresolved !== [] ? 'partial' : ($changes === [] ? 'unknown' : 'known'),
            'changes' => $changes, 'unresolved' => $unresolved];
    }

    /**
     * Keep particles in the text; separate tone evidence from propositional content.
     * Condition: exact tokens; polyfunctional deixis is explicitly unresolved.
     * Source: Russian Grammar (1980), vol. I, sections Particles and Interjections.
     * Example: annotateParticles($normalizedText).
     */
    public function annotateParticles(string $text): array
    {
        $found = [];
        foreach ($this->tokens($text) as $position => $token) {
            foreach ($this->data('rita_dialog_particle') as $row) {
                if ($token !== $row['form']) continue;
                $found[] = ['entry' => $row['id'], 'token' => $position,
                    'form' => $token, 'kind' => $row['kind'], 'features' => $row['features'],
                    'status' => $row['kind'] === 'polyfunctional' ? 'unknown' : 'known',
                    'source' => $row['source']];
            }
        }
        return $found;
    }

    /**
     * Recover an omitted predicate from a question or contrastive imperative.
     * Condition: a recorded previous anchor, one simple reply, no ambiguous spelling,
     * no negation or expressive/deictic token in the supplied object phrase.
     * Source: Russian Grammar (1980), vol. II, section Incomplete Sentences;
     * Zemskaya (1987), Syntax, contextual incompleteness.
     * Example: restoreEllipsis($reply, $previousUtterance).
     * Output is a hypothesis, never a replacement for the user's utterance.
     */
    public function restoreEllipsis(string $text, ?string $previous): array
    {
        $unknown = ['status' => 'unknown', 'candidates' => []];
        if ($previous === null || trim($previous) === '' || trim($text) === '') return $unknown;
        $normal = $this->normalizeForms($text);
        $prior = $this->normalizeForms($previous);
        if ($normal['unresolved'] !== [] || $prior['unresolved'] !== []) return $unknown;
        // Do not merge clauses or interpret quotations and scalar follow-ups as noun replies.
        if (preg_match('/[.!?;,\r\n].*[\p{L}\p{N}]|["\x{00AB}\x{00BB}]/u',
            trim($normal['normalized'])) || preg_match('/[.!?;,\r\n].*[\p{L}\p{N}]/u',
            trim($prior['normalized']))) return $unknown;
        $reply = $this->tokens($normal['normalized']);
        $before = $this->tokens($prior['normalized']);
        $anchors = $this->data('rita_dialog_ellipsis_anchor');
        $links = array_filter($anchors, fn(array $r): bool => $r['kind'] === 'continuation');
        $contrast = false;
        foreach ($links as $link) {
            if (($reply[0] ?? null) === $link['form']) {
                array_shift($reply);
                $contrast = true;
                break;
            }
        }
        if ($reply === []) return $unknown;
        foreach ($this->data('rita_dialog_particle') as $particle) {
            if (in_array($particle['form'], $reply, true)) return $unknown;
        }
        foreach ($anchors as $anchor) {
            if ($anchor['kind'] !== 'imperative' && $anchor['kind'] !== 'question') continue;
            $prefix = $this->tokens($anchor['form']);
            if (array_slice($before, 0, count($prefix)) !== $prefix) continue;
            if ($anchor['kind'] === 'question') {
                if ($before !== $prefix || !str_ends_with(trim($previous), '?')) continue;
            } else {
                if (!$contrast || count($before) <= count($prefix)
                    || str_contains($previous, '?')) continue;
            }
            // A recognized predicate or clause operator is not a nominal slot filler.
            foreach ($anchors as $other) {
                if (in_array($other['kind'], ['imperative', 'blocker'], true)
                    && array_intersect($reply, $this->tokens($other['form'])) !== []) return $unknown;
            }
            return ['status' => 'hypothesis', 'requires_confirmation' => true,
                'candidates' => [['predicate' => $anchor['predicate'], 'slot' => $anchor['slot'],
                    'value' => implode(' ', $reply),
                    'text' => $anchor['predicate'] . ' ' . implode(' ', $reply),
                    'anchor' => $anchor['id'], 'source_utterance' => $previous,
                    'source' => $anchor['source']]]];
        }
        return $unknown;
    }

    /**
     * Tokenize without stemming or guessing unfamiliar morphology.
     * Condition: UTF-8 input. Source: Russian Grammar I, Word and Word Form.
     * Example: tokens($utterance), used internally.
     */
    private function tokens(string $text): array
    {
        if (preg_match_all('/[\p{L}\p{N}]+/u', mb_strtolower($text, 'UTF-8'), $matches) === false) {
            throw new InvalidArgumentException('Invalid UTF-8 input');
        }
        return $matches[0];
    }

    /**
     * Read SQL entities with invalidation after knowledge changes.
     * Condition: internal fixed table name. Source: RitaMemory::tableGen contract.
     * Example: data('rita_dialog_particle'), used internally.
     */
    private function data(string $table): array
    {
        $generation = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $generation) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table . ' ORDER BY id');
            $this->generation[$table] = $generation;
        }
        return $this->cache[$table];
    }
}
