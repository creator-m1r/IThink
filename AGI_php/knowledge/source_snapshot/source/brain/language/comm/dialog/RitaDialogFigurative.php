<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/** Conservative dictionary interpretation, not unrestricted metaphor inference. */
final class RitaDialogFigurative
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Recognize recorded images and expose a non-grammatical semantic gloss.
     * Condition: reading is unknown, literal, or explicitly resolved figurative
     * by the caller; literal exception evidence always overrides that hint.
     * Source: Shansky, Lexicology of Modern Russian, section Phraseology;
     * Rozental, Practical Stylistics, section Figurative Language.
     * Example: understand($utterance, 'figurative').
     * No proposition, speaker belief, or truth is inferred from a match.
     */
    public function understand(string $text, string $reading = 'unknown'): array
    {
        if (!in_array($reading, ['unknown', 'literal', 'figurative'], true)) {
            throw new InvalidArgumentException('Invalid reading');
        }
        $matches = $this->recognize($text);
        $replacements = [];
        $unresolved = false;
        foreach ($matches as &$match) {
            $exceptions = $this->literalExceptions($text, $match);
            if ($reading === 'literal' || $exceptions !== []) {
                $match['status'] = 'literal';
                $match['exceptions'] = $exceptions;
            } elseif ($reading !== 'figurative' || count($match['alternatives']) !== 1) {
                $match['status'] = 'unknown';
                $unresolved = true;
            } else {
                $match['status'] = 'known';
                $replacements[] = ['byte_offset' => $match['byte_offset'],
                    'byte_length' => $match['byte_length'],
                    'meaning' => $match['alternatives'][0]['meaning']];
            }
        }
        unset($match);
        $resolved = count(array_filter($matches, static fn(array $m): bool => $m['status'] !== 'unknown'));
        // Work backwards so every offset continues to refer to the original text.
        $gloss = $text;
        foreach (array_reverse($replacements) as $replacement) {
            $gloss = substr_replace($gloss, '[' . $replacement['meaning'] . ']',
                $replacement['byte_offset'], $replacement['byte_length']);
        }
        return ['original' => $text, 'semantic_gloss' => $gloss,
            'status' => $resolved === 0 ? 'unknown' : ($unresolved ? 'partial' : 'known'),
            'matches' => $matches, 'replacement_count' => count($replacements),
            'coverage' => 'recorded.contiguous.forms.only'];
    }

    /**
     * Match complete contiguous word sequences, keeping the longest overlap.
     * Condition: recorded forms only; punctuation inside a form is significant,
     * whitespace and letter case are not. No stemming or guessed variants.
     * Source: Shansky, Lexicology, Phraseological Units and Their Boundaries.
     * Example: recognize($utterance).
     */
    public function recognize(string $text): array
    {
        $candidates = [];
        foreach ($this->data('rita_dialog_figurative_entry') as $entry) {
            foreach ($this->occurrences($entry['form'], $text) as $span) {
                $key = $span['byte_offset'] . ':' . $span['byte_length'];
                if (!isset($candidates[$key])) {
                    $candidates[$key] = $span + ['status' => 'unknown', 'alternatives' => []];
                }
                $candidates[$key]['alternatives'][] = $entry;
            }
        }
        $candidates = array_values($candidates);
        usort($candidates, static fn(array $a, array $b): int =>
            ($b['byte_length'] <=> $a['byte_length']) ?: ($a['byte_offset'] <=> $b['byte_offset']));
        $selected = [];
        foreach ($candidates as $candidate) {
            $overlap = false;
            foreach ($selected as $other) {
                if ($candidate['byte_offset'] < $other['byte_offset'] + $other['byte_length']
                    && $other['byte_offset'] < $candidate['byte_offset'] + $candidate['byte_length']) {
                    $overlap = true;
                    break;
                }
            }
            if (!$overlap) $selected[] = $candidate;
        }
        usort($selected, static fn(array $a, array $b): int => $a['byte_offset'] <=> $b['byte_offset']);
        return $selected;
    }

    /**
     * Preserve literal homonyms by consulting separately recorded constructions.
     * Condition: the exception contains the current matched span, not a distant
     * cue elsewhere in the turn. Returns evidence, never a guessed replacement.
     * Source: Shansky, Lexicology, Phraseological Homonymy; SQL entry sources.
     * Example: literalExceptions($utterance, $recognizedSpan).
     */
    private function literalExceptions(string $text, array $match): array
    {
        $ids = array_column($match['alternatives'], 'id');
        $found = [];
        foreach ($this->data('rita_dialog_figurative_exception') as $row) {
            if (!in_array($row['entry_id'], $ids, true)) continue;
            foreach ($this->occurrences($row['form'], $text) as $span) {
                if ($span['byte_offset'] <= $match['byte_offset']
                    && $span['byte_offset'] + $span['byte_length'] >=
                        $match['byte_offset'] + $match['byte_length']) {
                    $found[] = ['id' => $row['id'], 'source' => $row['source']] + $span;
                }
            }
        }
        return $found;
    }

    /**
     * Offer, but never automatically append, a stylistically matching image.
     * Condition: caller supplies a resolved semantic intent, explicit permission,
     * desired style and ordinary conversation purpose; used entry IDs are omitted.
     * Technical/safety/distress contexts get no ornament, even if enabled.
     * Source: Rozental, Practical Stylistics, Lexical Stylistics and Phraseology.
     * Example: suggest('diligence', 'colloquial', true, 'conversation', ['fig003']).
     * Candidates are examples, not verified claims or inflected sentence inserts.
     */
    public function suggest(string $intent, string $style = 'neutral', bool $allow = false,
        string $purpose = 'technical', array $used = []): array
    {
        $result = ['status' => 'unknown', 'candidates' => []];
        if (!$allow || $purpose !== 'conversation') return $result + ['reason' => 'context.blocked'];
        foreach ($this->data('rita_dialog_figurative_entry') as $entry) {
            if ($entry['intent'] !== $intent || $entry['style'] !== $style
                || in_array($entry['id'], $used, true)) continue;
            $result['candidates'][] = $entry + ['requires_context_review' => true];
        }
        $result['status'] = $result['candidates'] === [] ? 'unknown' : 'proposal';
        return $result;
    }

    /**
     * Find UTF-8 byte spans with lexical boundaries without regex stored in SQL.
     * Condition: an exact dictionary form; malformed UTF-8 is rejected.
     * Source: Russian Grammar I, section Word; PHP PCRE UTF-8 contract.
     * Example: occurrences($entry['form'], $utterance), used internally.
     */
    private function occurrences(string $form, string $text): array
    {
        $parts = preg_split('/\s+/u', trim($form));
        if ($parts === false || $parts === [] || $parts === ['']) {
            throw new InvalidArgumentException('Invalid dictionary form');
        }
        $pattern = '/(?<![\p{L}\p{N}_])' . implode('\s+', array_map(
            static fn(string $part): string => preg_quote($part, '/'), $parts))
            . '(?![\p{L}\p{N}_])/iu';
        if (preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE) === false) {
            throw new InvalidArgumentException('Invalid UTF-8 input');
        }
        return array_map(static fn(array $m): array => ['surface' => $m[0],
            'byte_offset' => $m[1], 'byte_length' => strlen($m[0])], $matches[0]);
    }

    /**
     * Read semantic entities, invalidating cache after knowledge mutations.
     * Condition: internal fixed table name. Source: RitaMemory::tableGen contract.
     * Example: data('rita_dialog_figurative_entry'), used internally.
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
