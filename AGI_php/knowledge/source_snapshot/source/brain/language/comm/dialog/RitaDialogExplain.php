<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/** Audience adaptation of recorded meanings, not arbitrary text summarization. */
final class RitaDialogExplain
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Recognize a whole-turn explanation request and invoke meaning adaptation.
     * Condition: one recorded request template; a slotless follow-up requires
     * a caller-resolved current term. Negative exceptions precede requests.
     * Source: Rosenthal, Practical Stylistics, section Clarity of Speech;
     * Rita ai-engineer task t-08 (local template contract, not textbook quotes).
     * Example: respond($request, $currentTerm, 'physics').
     */
    public function respond(string $text, ?string $currentTerm = null, ?string $domain = null): array
    {
        $rows = $this->data('rita_dialog_explain_request');
        foreach ($rows as $row) {
            if ($row['kind'] === 'exception' && $this->matchRequest($row['form'], $text) !== null) {
                return $this->unknown('request.exception');
            }
        }
        $matches = [];
        foreach ($rows as $row) {
            if ($row['kind'] !== 'request') continue;
            $slot = $this->matchRequest($row['form'], $text);
            if ($slot === null) continue;
            $term = $slot === '' ? $currentTerm : $slot;
            $key = json_encode([$term, $row['level'], $row['mode']], JSON_THROW_ON_ERROR);
            $matches[$key] = ['term' => $term, 'row' => $row];
        }
        if (count($matches) !== 1) return $this->unknown('request.absent.or.ambiguous');
        $match = reset($matches);
        if ($match['term'] === null || trim($match['term']) === '') {
            return $this->unknown('context.missing');
        }
        return $this->explain($match['term'], $match['row']['level'], $match['row']['mode'], $domain)
            + ['request_id' => $match['row']['id'], 'request_source' => $match['row']['source']];
    }

    /**
     * Replace a resolved term or its exact technical definition with short units.
     * Condition: unique recorded meaning and complete requested material.
     * No clause deletion, guessed synonyms, or silent audience/mode fallback.
     * Source: Rosenthal, Practical Stylistics, section Clarity of Speech;
     * Feynman, Six Easy Pieces, chapter 1 (concrete explanatory examples).
     * Example: explain($term, 'child', 'example', 'physics').
     */
    public function explain(string $term, string $level = 'simple', string $mode = 'short', ?string $domain = null): array
    {
        if (!in_array($level, ['simple', 'child'], true)
            || !in_array($mode, ['short', 'example', 'analogy', 'steps'], true)) {
            return $this->unknown('unsupported.presentation');
        }
        $meanings = $this->resolveMeaning($term, $domain);
        if (count($meanings) !== 1) {
            return $this->unknown($meanings === [] ? 'meaning.absent' : 'meaning.ambiguous')
                + ['candidates' => array_map(static fn(array $r): array =>
                    ['id' => $r['id'], 'domain' => $r['domain'], 'source' => $r['source']], $meanings)];
        }
        $meaning = $meanings[0];
        $base = $this->selectParts($meaning['id'], $level, 'definition');
        if (count($base) !== 1) return $this->unknown('definition.missing.or.ambiguous');
        $parts = $base;
        if ($mode !== 'short') {
            $kind = $mode === 'steps' ? 'step' : $mode;
            $extra = $this->selectParts($meaning['id'], $level, $kind);
            if ($extra === [] || ($mode !== 'steps' && count($extra) !== 1)) {
                return $this->unknown('material.missing.or.ambiguous');
            }
            $parts = array_merge($parts, $extra);
            if ($mode === 'analogy') {
                $limit = $this->selectParts($meaning['id'], $level, 'limit');
                if (count($limit) !== 1) return $this->unknown('analogy.limit.missing.or.ambiguous');
                $parts = array_merge($parts, $limit);
            }
        }
        $texts = [];
        $step = 0;
        foreach ($parts as $part) {
            if (trim($part['text']) === '' || trim($part['source']) === '') {
                return $this->unknown('material.unsourced.or.empty');
            }
            $texts[] = ($part['kind'] === 'step' ? (++$step) . '. ' : '') . $part['text'];
        }
        return ['status' => 'known', 'text' => implode("\n", $texts), 'term_id' => $meaning['id'],
            'domain' => $meaning['domain'], 'level' => $level, 'mode' => $mode,
            'parts' => $parts, 'source' => $meaning['source'], 'basis' => 'recorded.explanation'];
    }

    /**
     * Resolve homonymous meanings separately, optionally constrained by domain.
     * Condition: whole lexical form or exact technical definition, not substring.
     * Source: Rosenthal, Practical Stylistics, section Polysemy and Homonymy.
     * Example: resolveMeaning($term, null), internal.
     */
    private function resolveMeaning(string $term, ?string $domain): array
    {
        $found = [];
        foreach ($this->data('rita_dialog_explain_term') as $row) {
            if ($domain !== null && $row['domain'] !== $domain) continue;
            if ($this->normalize($row['form']) !== $this->normalize($term)
                && $this->normalize($row['technical']) !== $this->normalize($term)) continue;
            if (trim($row['source']) !== '') $found[] = $row;
        }
        return $found;
    }

    /**
     * Select ordered semantic units for the audience, preserving whole sentences.
     * Condition: exact term/level/kind; duplicate sequence positions are rejected.
     * Source: local t-08 semantic-unit contract; Rosenthal, section Text Composition.
     * Example: selectParts('inertia', 'child', 'step'), internal.
     */
    private function selectParts(string $termId, string $level, string $kind): array
    {
        $parts = [];
        foreach ($this->data('rita_dialog_explain_part') as $row) {
            if ($row['term_id'] !== $termId || $row['kind'] !== $kind
                || !in_array($row['level'], [$level, 'all'], true)) continue;
            $position = (int)$row['position'];
            if (isset($parts[$position])) return [];
            $parts[$position] = $row;
        }
        ksort($parts, SORT_NUMERIC);
        return array_values($parts);
    }

    /**
     * Match a literal template with at most one term slot, never executable SQL.
     * Condition: whole turn, folded whitespace and optional final punctuation.
     * Source: local t-08 request contract; Rosenthal, section Direct Speech.
     * Example: matchRequest($form, $utterance), internal.
     */
    private function matchRequest(string $form, string $text): ?string
    {
        $chunks = explode('{term}', $this->normalize($form));
        if (count($chunks) > 2) throw new UnexpectedValueException('Invalid explanation template');
        $pattern = '/^' . implode('(.+?)', array_map(static fn(string $s): string => preg_quote($s, '/'), $chunks)) . '$/uD';
        if (preg_match($pattern, $this->normalize($text), $match) !== 1) return null;
        return isset($match[1]) ? trim($match[1]) : '';
    }

    /**
     * Fold case and whitespace only; do not guess morphology or spelling.
     * Condition: valid UTF-8. Source: local lexical matching contract.
     * Example: normalize($text), internal.
     */
    private function normalize(string $text): string
    {
        $text = preg_replace('/\s+/u', ' ', trim($text));
        if ($text === null) throw new InvalidArgumentException('Invalid UTF-8');
        return mb_strtolower(rtrim($text, " .!?\t\n\r"), 'UTF-8');
    }

    /**
     * Preserve unknown knowledge with recorded clarification wording.
     * Condition: adaptation cannot be justified. Source: t-08 abstention contract.
     * Example: unknown('meaning.absent'), internal.
     */
    private function unknown(string $cause): array
    {
        $rows = $this->data('rita_dialog_explain_frame');
        foreach ($rows as $row) {
            if ($row['id'] === 'unknown') return ['status' => 'unknown', 'cause' => $cause, 'text' => $row['text']];
        }
        throw new UnexpectedValueException('Missing explanation clarification');
    }

    /**
     * Refresh cached data when RitaMemory records a table mutation.
     * Condition: internal fixed table names. Source: RitaMemory::tableGen.
     * Example: data('rita_dialog_explain_term'), internal.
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
