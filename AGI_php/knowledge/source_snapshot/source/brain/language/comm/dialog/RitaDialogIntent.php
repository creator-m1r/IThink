<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/** Surface speech-act evidence, not a claim to recover unexpressed intentions. */
final class RitaDialogIntent
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Collect all attested acts, preserving clause-local evidence and uncertainty.
     * Condition: raw text; optional questionTone uses an explicitly selected scope.
     * Default last_clause never carries tone backwards over an excluded fragment;
     * last_visible_clause requires the caller to assign tone to visible speech.
     * The caller declares plain (default) or markdown; never infer a format from text.
     * Quotation pairs remain active in both formats; only markdown isolates markup.
     * markerStart explicitly selects physical or first visible clause-token onset;
     * it never joins marker words across excluded material or changes whole cues.
     * Explicit clause-initial reporting frames exclude their unquoted content;
     * frames without a complement connector keep attribution unresolved.
     * Source: Searle, Expression and Meaning (1979), ch. 1 and 2; Russian Grammar
     * (1980), vol. II, section Communicative Types of Sentences.
     * Format source: CommonMark 0.31.2, sections 1.2 and 2.1; default is our policy.
     * Example: recognize($utterance); recognize($transcript, true, 'markdown').
     * Confidence is a marker strength, not an empirically calibrated probability.
     */
    public function recognize(string $text, ?bool $questionTone = null, string $format = 'plain',
        string $questionScope = 'last_clause', string $markerStart = 'physical_token'): array
    {
        $rows = array_values(array_filter($this->data('rita_dialog_input_format'),
            static fn(array $row): bool => $row['id'] === $format && $row['kind'] === 'input_format'));
        if (!in_array($format, ['plain', 'markdown'], true) || count($rows) !== 1) {
            return ['status' => 'unknown', 'intents' => [], 'unresolved_clauses' => [],
                'coverage' => 'surface.markers.only', 'input_format' => [
                    'status' => 'unknown', 'id' => $format, 'reason' => 'input_format.unavailable']];
        }
        $onset = $this->resolveMarkerStart($markerStart);
        if ($onset['status'] === 'unknown') {
            return ['status' => 'unknown', 'intents' => [], 'unresolved_clauses' => [],
                'coverage' => 'surface.markers.only', 'marker_start' => $onset,
                'input_format' => ['status' => 'known', 'id' => $format, 'source' => $rows[0]['source']]];
        }
        $result = $this->recognizeSurface($text, $questionTone, $format === 'markdown', $questionScope,
            $markerStart === 'first_visible_token');
        $result['marker_start'] = $onset;
        $result['input_format'] = ['status' => 'known', 'id' => $format, 'source' => $rows[0]['source']];
        return $result;
    }

    /**
     * Validate the caller's clause-onset contract against provenance cards.
     * Condition: physical_token preserves original indices; first_visible_token
     * may skip only a fully excluded lexical prefix, never visible preceding words.
     * Unknown policy or missing data abstains, with no inferred replacement.
     * Source: Searle (1979), ch. 2 for cue attribution; CommonMark 0.31.2
     * sections 4.5, 5.1, 6.3 for markup only. Onset selection is our API policy,
     * not a claim that quoted prefixes are syntactic sentence boundaries.
     * Example: recognize($text, null, 'markdown', 'last_clause', 'first_visible_token').
     */
    private function resolveMarkerStart(string $policy): array
    {
        $result = ['status' => 'unknown', 'id' => $policy];
        if (!in_array($policy, ['physical_token', 'first_visible_token'], true)) {
            return $result + ['reason' => 'marker_start.unsupported'];
        }
        $rows = array_values(array_filter($this->data('rita_dialog_marker_start'),
            static fn(array $row): bool => $row['id'] === $policy && $row['kind'] === 'marker_onset'));
        if (count($rows) !== 1) return $result + ['reason' => 'marker_start.unavailable'];
        return ['status' => 'known', 'id' => $policy, 'source' => $rows[0]['source']];
    }

    /**
     * Collect surface evidence with markup isolation only under a declared format.
     * Condition: recognize validated the format against SQL; plain does not read
     * Markdown delimiter tables, and skipped stages are explicitly reported.
     * Source: CommonMark 0.31.2, sections 4.5, 5.1, 6.3; attribution is our policy.
     * Example: recognizeSurface($text, null, false, 'last_clause', false), internal only.
     */
    private function recognizeSurface(string $text, ?bool $questionTone, bool $markdown,
        string $questionScope, bool $visibleStart): array
    {
        $skipped = ['status' => 'not_applicable', 'spans' => [], 'reason' => 'input_format.plain'];
        $code = $markdown ? $this->isolateCodeBlocks($text) : $skipped;
        if ($code['status'] === 'unknown') {
            return ['status' => 'unknown', 'intents' => [], 'unresolved_clauses' => [],
                'coverage' => 'surface.markers.only', 'code' => $code];
        }
        $blockquote = $markdown ? $this->isolateBlockQuotes($text, $code['spans']) : $skipped;
        if ($blockquote['status'] === 'unknown') {
            return ['status' => 'unknown', 'intents' => [], 'unresolved_clauses' => [],
                'coverage' => 'surface.markers.only', 'code' => $code, 'blockquote' => $blockquote];
        }
        $blocks = array_merge($code['spans'], $blockquote['spans']);
        usort($blocks, fn(array $a, array $b): int => $a['start'] <=> $b['start']);
        $inline = $markdown ? $this->isolateInlineCode($text, $blocks) : $skipped;
        if ($inline['status'] === 'unknown') {
            return ['status' => 'unknown', 'intents' => [], 'unresolved_clauses' => [],
                'coverage' => 'surface.markers.only', 'code' => $code, 'inline_code' => $inline,
                'blockquote' => $blockquote];
        }
        $codeSpans = array_merge($blocks, $inline['spans']);
        $visible = $text;
        foreach ($codeSpans as $span) {
            // Keep line boundaries and byte offsets, but hide code from quote parsing.
            $hidden = preg_replace('/[^\r\n]/', ' ', substr($text, $span['start'], $span['length']));
            $visible = substr_replace($visible, $hidden, $span['start'], $span['length']);
        }
        $quotation = $this->isolateQuotedSpans($visible);
        if ($quotation['status'] === 'unknown') {
            return ['status' => 'unknown', 'intents' => [], 'unresolved_clauses' => [],
                'coverage' => 'surface.markers.only', 'quotation' => $quotation, 'code' => $code,
                'inline_code' => $inline, 'blockquote' => $blockquote];
        }
        $excluded = array_merge($codeSpans, $quotation['spans']);
        foreach ($quotation['spans'] as $span) {
            // Equal byte length preserves offsets while hiding quoted punctuation.
            $visible = substr_replace($visible, str_repeat(' ', $span['length']),
                $span['start'], $span['length']);
        }
        $reportedSpeech = $this->isolateReportedSpeech($visible);
        if ($reportedSpeech['status'] === 'unknown') {
            return ['status' => 'unknown', 'intents' => [], 'unresolved_clauses' => [],
                'coverage' => 'surface.markers.only', 'quotation' => $quotation, 'code' => $code,
                'inline_code' => $inline, 'blockquote' => $blockquote,
                'reported_speech' => $reportedSpeech];
        }
        $excluded = array_merge($excluded, $reportedSpeech['spans']);
        foreach ($reportedSpeech['spans'] as $span) {
            $segment = substr($visible, $span['start'], $span['length']);
            // Preserve sentence boundaries, but never inherit reported question force.
            $hidden = preg_replace('/[^\r\n.;?!]/', ' ', $segment);
            $hidden = strtr($hidden, ['?' => ';', '!' => ';']);
            $visible = substr_replace($visible, $hidden, $span['start'], $span['length']);
        }
        $clauses = $this->clauses($visible);
        $tone = $this->resolveQuestionTone($clauses, $questionTone, $questionScope);
        $acts = [];
        $unresolved = [];
        $intents = array_column($this->data('rita_dialog_intent'), null, 'id');
        foreach ($clauses as $index => [$surface, $offset]) {
            $clause = substr($text, $offset, strlen($surface));
            $tokens = $this->tokens($clause);
            if ($tokens === []) continue;
            preg_match_all('/[\p{L}\p{N}]+/u', $clause, $positions, PREG_OFFSET_CAPTURE);
            $blocked = [];
            $barriers = [];
            foreach ($positions[0] as $tokenIndex => [$token, $localOffset]) {
                foreach ($excluded as $span) {
                    if ($tokenIndex > 0) {
                        [$previous, $previousOffset] = $positions[0][$tokenIndex - 1];
                        if ($offset + $previousOffset + strlen($previous) <= $span['start']
                            && $offset + $localOffset >= $span['start'] + $span['length']) {
                            $barriers[] = $tokenIndex;
                        }
                    }
                    if ($offset + $localOffset < $span['start'] + $span['length']
                        && $offset + $localOffset + strlen($token) > $span['start']) {
                        $blocked[] = $tokenIndex;
                        break;
                    }
                }
            }
            $writtenQuestion = str_contains($surface, '?');
            $question = $writtenQuestion || ($tone['status'] === 'known' && $index === $tone['clause']);
            $first = 0;
            if ($visibleStart) {
                while ($first < count($tokens) && in_array($first, $blocked, true)) $first++;
            }
            $evidence = $this->matchMarkers($tokens, $question, $blocked, $barriers, $first);
            // Indirect directives have interrogative form, but request force.
            $directive = array_filter($evidence, fn(array $e): bool => $e['intent'] === 'request');
            if ($question && $directive === [] && count($blocked) < count($tokens)) {
                $evidence[] = ['intent' => 'question', 'marker' => 'question.tone',
                    'weight' => 0.65, 'start' => 0, 'length' => count($tokens),
                    'exception' => false, 'excluded_tokens' => $blocked,
                    'origin' => $writtenQuestion ? 'punctuation' : 'intonation'];
            }
            if ($evidence === []) $unresolved[] = $index;
            foreach ($evidence as $item) {
                $id = $item['intent'];
                if (!isset($intents[$id])) continue;
                if (!isset($acts[$id])) {
                    $acts[$id] = ['intent' => $id, 'label' => $intents[$id]['label'],
                        'confidence' => 0.0, 'evidence' => []];
                }
                // Repetition of the same cue never manufactures certainty.
                $acts[$id]['confidence'] = max($acts[$id]['confidence'], $item['weight']);
                $acts[$id]['evidence'][] = $item + ['clause' => $index];
            }
        }
        $acts = array_values($acts);
        usort($acts, fn(array $a, array $b): int => $b['confidence'] <=> $a['confidence']);
        return ['status' => $acts === [] ? 'unknown'
                : ($unresolved === [] && $tone['status'] !== 'unknown'
                    && $reportedSpeech['status'] !== 'partial' ? 'known' : 'partial'),
            'intents' => $acts, 'unresolved_clauses' => $unresolved,
            'coverage' => 'surface.markers.only', 'quotation' => $quotation, 'code' => $code,
            'inline_code' => $inline, 'blockquote' => $blockquote,
            'reported_speech' => $reportedSpeech, 'question_tone' => $tone];
    }

    /**
     * Exclude content introduced by an explicit clause-initial reporting frame.
     * Condition: an exact SQL lead at physical clause onset, followed by lexical
     * content. A recorded complement connector proves embedding; without one the
     * addressee remains unresolved, so nested cues are suppressed conservatively.
     * Longer lead-plus-connector cards take precedence. Quoted/code content has
     * already been hidden and cannot manufacture a frame or its lexical payload.
     * Source: Russian Grammar (1980), vol. II, section Complex Sentences with
     * Explanatory Subordinate Clauses; Searle (1979), ch. 2, Indirect Speech Acts.
     * Example: recognize($reportedRequest), internally via isolateReportedSpeech().
     */
    private function isolateReportedSpeech(string $text): array
    {
        $frames = $this->data('rita_dialog_reported_speech');
        foreach ($frames as &$frame) {
            $frame['lead_tokens'] = $this->tokens($frame['lead_phrase']);
            $frame['connector_tokens'] = $this->tokens($frame['connector_phrase']);
            if ($frame['kind'] !== 'reporting_frame' || $frame['lead_tokens'] === []
                || !in_array($frame['attribution'], ['reported', 'unresolved'], true)
                || ($frame['attribution'] === 'reported' && $frame['connector_tokens'] === [])) {
                return ['status' => 'unknown', 'reason' => 'reported_speech.data', 'spans' => []];
            }
        }
        unset($frame);
        if ($frames === []) {
            return ['status' => 'unknown', 'reason' => 'reported_speech.missing', 'spans' => []];
        }
        usort($frames, static fn(array $a, array $b): int =>
            (count($b['lead_tokens']) + count($b['connector_tokens']))
            <=> (count($a['lead_tokens']) + count($a['connector_tokens'])));
        $spans = [];
        $ambiguous = false;
        preg_match_all('/[^.!?;\r\n]+[.!?;]*/u', $text, $segments, PREG_OFFSET_CAPTURE);
        foreach ($segments[0] as $segmentIndex => [$surface, $offset]) {
            preg_match_all('/[\p{L}\p{N}]+/u', mb_strtolower($surface, 'UTF-8'),
                $matches, PREG_OFFSET_CAPTURE);
            $tokens = array_column($matches[0], 0);
            foreach ($frames as $frame) {
                $leadLength = count($frame['lead_tokens']);
                $connectorLength = count($frame['connector_tokens']);
                $prefix = array_merge($frame['lead_tokens'], $frame['connector_tokens']);
                if (count($tokens) <= count($prefix)
                    || array_slice($tokens, 0, count($prefix)) !== $prefix) continue;
                $contentToken = $frame['attribution'] === 'reported' ? $leadLength : count($prefix);
                $start = $offset + $matches[0][$contentToken][1];
                $length = $offset + strlen($surface) - $start;
                $spans[] = ['start' => $start, 'length' => $length, 'frame_id' => $frame['id'],
                    'segment' => $segmentIndex, 'attribution' => $frame['attribution'],
                    'reason' => $frame['attribution'] === 'reported' ? null : 'address_unresolved',
                    'source' => $frame['source']];
                $ambiguous = $ambiguous || $frame['attribution'] === 'unresolved';
                break;
            }
        }
        return ['status' => $ambiguous ? 'partial' : 'known', 'reason' => null, 'spans' => $spans];
    }

    /**
     * Resolve caller-supplied tone without deriving prosody from code or quotations.
     * Condition: true tone only; false/null do not veto a written question mark.
     * last_clause requires visible lexical material in the final surface fragment;
     * last_visible_clause searches backwards for such material after isolation.
     * Unknown scope/data or no eligible fragment abstains from tone attribution;
     * independent written cues remain available and uncertainty is reported.
     * Source: Russian Grammar (1980), vol. II, Communicative Types of Sentences;
     * CommonMark 0.31.2 sections 4.5, 5.1, 6.3 for excluded markup only.
     * Scope selection is an author-defined input contract, not a linguistic fact.
     * Example: recognize($text, true, 'markdown', 'last_visible_clause').
     */
    private function resolveQuestionTone(array $clauses, ?bool $questionTone, string $scope): array
    {
        $result = ['status' => 'not_applicable', 'scope' => $scope, 'clause' => null];
        if ($questionTone !== true) return $result;
        $result['status'] = 'unknown';
        if (!in_array($scope, ['last_clause', 'last_visible_clause'], true)) {
            return $result + ['reason' => 'question_scope.unsupported'];
        }
        $rows = array_values(array_filter($this->data('rita_dialog_question_scope'),
            static fn(array $row): bool => $row['id'] === $scope && $row['kind'] === 'prosody_scope'));
        if (count($rows) !== 1) return $result + ['reason' => 'question_scope.unavailable'];
        $result['source'] = $rows[0]['source'];
        foreach (array_reverse(array_keys($clauses)) as $index) {
            if (preg_match('/[\p{L}\p{N}]+/u', $clauses[$index][0])) {
                $result['status'] = 'known';
                $result['clause'] = $index;
                return $result;
            }
            if ($scope === 'last_clause') break;
        }
        return $result + ['reason' => 'question_scope.no_visible_target'];
    }

    /**
     * Match exceptional constructions before ordinary cues, blocking overlapping cues.
     * Condition: exact token sequence, recorded position and question restrictions;
     * quoted tokens are blocked without joining words across the quotation.
     * startToken is resolved before exception matching, so suppressing an exception
     * cannot shift the onset and expose a later ordinary start marker.
     * Source: Searle (1979), ch. 2, Indirect Speech Acts.
     * Example: matchMarkers($tokens, true), internally from recognize().
     */
    private function matchMarkers(array $tokens, bool $question, array $blocked = [], array $barriers = [],
        int $startToken = 0): array
    {
        $markers = $this->data('rita_dialog_marker');
        usort($markers, fn(array $a, array $b): int =>
            ((int)$b['exceptional'] <=> (int)$a['exceptional'])
            ?: (count($this->tokens($b['phrase'])) <=> count($this->tokens($a['phrase']))));
        $found = [];
        foreach ($markers as $marker) {
            $phrase = $this->tokens($marker['phrase']);
            $length = count($phrase);
            if ($length === 0) continue;
            if ($marker['question_mode'] === 'required' && !$question) continue;
            if ($marker['question_mode'] === 'forbidden' && $question) continue;
            for ($start = 0; $start + $length <= count($tokens); $start++) {
                if ($marker['position'] === 'start' && $start !== $startToken) continue;
                if ($marker['position'] === 'whole' && ($start !== 0 || $length !== count($tokens))) continue;
                if (array_slice($tokens, $start, $length) !== $phrase) continue;
                $range = range($start, $start + $length - 1);
                if (array_intersect($range, $blocked) !== []) continue;
                if (array_intersect(array_slice($range, 1), $barriers) !== []) continue;
                if (!$marker['exceptional'] && !in_array($start - 1, $blocked, true)
                    && !in_array($start, $barriers, true)
                    && $this->isNegated($tokens, $start)) continue;
                if ($marker['exceptional']) $blocked = array_merge($blocked, $range);
                // A recorded exception may only suppress, without assigning a new act.
                if ($marker['intent_id'] === '') continue;
                $found[] = ['intent' => $marker['intent_id'], 'marker' => $marker['id'],
                    'weight' => (float)$marker['weight'], 'start' => $start,
                    'length' => $length, 'exception' => (bool)$marker['exceptional']];
            }
        }
        return $found;
    }

    /**
     * Suppress ordinary cues under an immediately preceding negative particle.
     * Condition: local adjacency only; idiomatic negatives have their own SQL evidence.
     * Source: Russian Grammar II, section Negation. Example: isNegated($tokens, 1).
     */
    private function isNegated(array $tokens, int $start): bool
    {
        if ($start === 0) return false;
        foreach ($this->data('rita_dialog_particle') as $particle) {
            if ($particle['kind'] === 'negation' && $tokens[$start - 1] === $particle['form']) return true;
        }
        return false;
    }

    /**
     * Separate local acts at punctuation; retain question signs for the owning clause.
     * Condition: written punctuation only, no inferred dependency graph.
     * Source: Russian Grammar II, section Sentence Boundaries.
     * Example: clauses($utterance), internally from recognize().
     */
    private function clauses(string $text): array
    {
        preg_match_all('/[^.!?;,\r\n]+[.!?;,]*/u', $text, $matches, PREG_OFFSET_CAPTURE);
        return $matches[0];
    }

    /**
     * Isolate top-level fenced code before attributing speech acts or quotations.
     * Condition: a SQL fence character repeated at least three times after zero
     * to three spaces; closing run has the same character, no shorter length,
     * and only trailing spaces/tabs. Backtick info strings cannot contain backticks.
     * An unclosed fence extends to EOF; other fence kinds inside it are literal.
     * Source: CommonMark 0.31.2, section 4.5, Fenced code blocks. Attribution
     * exclusion is our policy; nested list/blockquote containers are not parsed.
     * Example: isolateCodeBlocks($utterance), internally from recognize().
     * Returned spans include fence lines and use original UTF-8 byte offsets.
     */
    private function isolateCodeBlocks(string $text): array
    {
        $fences = [];
        foreach ($this->data('rita_dialog_code_fence') as $fence) {
            $character = $fence['fence_char'];
            if (strlen($character) !== 1 || ctype_space($character)
                || ctype_alnum($character) || isset($fences[$character])
                || !in_array($fence['info_policy'], ['any', 'exclude_fence'], true)) {
                return ['status' => 'unknown', 'reason' => 'fence.data', 'spans' => []];
            }
            $fences[$character] = $fence;
        }
        if ($fences === []) {
            return ['status' => 'unknown', 'reason' => 'fence.missing', 'spans' => []];
        }
        $active = null;
        $spans = [];
        preg_match_all('/[^\r\n]*(?:\r\n|\r|\n|$)/', $text, $lines, PREG_OFFSET_CAPTURE);
        foreach ($lines[0] as [$line, $offset]) {
            if ($line === '') continue;
            $body = rtrim($line, "\r\n");
            $indent = strspn($body, ' ');
            if ($indent > 3 || $indent === strlen($body)) continue;
            $character = $body[$indent];
            if ($active !== null && $character !== $active['fence_char']) continue;
            if (!isset($fences[$character])) continue;
            $run = strspn($body, $character, $indent);
            $tail = substr($body, $indent + $run);
            if ($active !== null) {
                if ($run < $active['run'] || trim($tail, " \t") !== '') continue;
                $spans[] = ['start' => $active['start'],
                    'length' => $offset + strlen($line) - $active['start'],
                    'fence_id' => $active['id'], 'source' => $active['source'], 'closed' => true];
                $active = null;
            } else {
                $fence = $fences[$character];
                if ($run < 3 || ($fence['info_policy'] === 'exclude_fence'
                    && str_contains($tail, $character))) continue;
                $active = $fence + ['run' => $run, 'start' => $offset];
            }
        }
        if ($active !== null) {
            $spans[] = ['start' => $active['start'], 'length' => strlen($text) - $active['start'],
                'fence_id' => $active['id'], 'source' => $active['source'], 'closed' => false];
        }
        return ['status' => 'known', 'reason' => null, 'spans' => $spans];
    }

    /**
     * Exclude explicitly marked blockquote lines before inline code and quote parsing.
     * Condition: a SQL marker after zero to three spaces outside fenced code;
     * nested explicit markers are counted, while unmarked lazy continuations are
     * deliberately not inferred. Each span includes the original line ending.
     * Source: CommonMark 0.31.2, section 5.1, Block quotes (explicit marker form).
     * Attribution exclusion and omission of lazy continuation are our policy.
     * Example: isolateBlockQuotes($utterance, $fencedSpans), from recognize().
     * Returned spans are disjoint from fenced blocks and use UTF-8 byte offsets.
     */
    private function isolateBlockQuotes(string $text, array $blocks): array
    {
        $cards = $this->data('rita_dialog_blockquote');
        if (count($cards) !== 1) {
            return ['status' => 'unknown', 'reason' => 'blockquote.data', 'spans' => []];
        }
        $card = $cards[0];
        $marker = $card['marker_char'];
        if (strlen($marker) !== 1 || ctype_space($marker) || ctype_alnum($marker)) {
            return ['status' => 'unknown', 'reason' => 'blockquote.data', 'spans' => []];
        }
        $pattern = '/^(?: {0,3}' . preg_quote($marker, '/') . '[ \t]?)+/';
        $spans = [];
        $blockIndex = 0;
        preg_match_all('/[^\r\n]*(?:\r\n|\r|\n|$)/', $text, $lines, PREG_OFFSET_CAPTURE);
        foreach ($lines[0] as [$line, $offset]) {
            if ($line === '') continue;
            while (isset($blocks[$blockIndex])
                && $blocks[$blockIndex]['start'] + $blocks[$blockIndex]['length'] <= $offset) {
                $blockIndex++;
            }
            if (isset($blocks[$blockIndex])
                && $blocks[$blockIndex]['start'] < $offset + strlen($line)) continue;
            if (preg_match($pattern, $line, $match) !== 1) continue;
            $spans[] = ['start' => $offset, 'length' => strlen($line),
                'marker_id' => $card['id'], 'source' => $card['source'],
                'depth' => substr_count($match[0], $marker)];
        }
        return ['status' => 'known', 'reason' => null, 'spans' => $spans];
    }

    /**
     * Exclude code spans with matching maximal delimiter runs before quote parsing.
     * Condition: SQL delimiter data; equal run lengths within one blank-line-delimited
     * paragraph outside fenced blocks and explicit blockquote lines.
     * An odd backslash prefix escapes the first delimiter,
     * but backslashes inside code do not escape a closer. Unmatched runs are literal.
     * Source: CommonMark 0.31.2, sections 6.1 (Backslash escapes) and 6.3 (Code spans).
     * Speech-act exclusion is our policy, not a full CommonMark block parser.
     * Example: isolateInlineCode($utterance, $blockSpans), from recognize().
     * Spans retain original UTF-8 byte offsets including both delimiter runs.
     */
    private function isolateInlineCode(string $text, array $blocks): array
    {
        $cards = $this->data('rita_dialog_code_span');
        if (count($cards) !== 1) {
            return ['status' => 'unknown', 'reason' => 'inline.data', 'spans' => []];
        }
        $card = $cards[0];
        $character = $card['delimiter_char'];
        if (strlen($character) !== 1 || ctype_space($character) || ctype_alnum($character)) {
            return ['status' => 'unknown', 'reason' => 'inline.data', 'spans' => []];
        }
        $spans = [];
        $cursor = 0;
        // Fenced blocks are hard boundaries, not whitespace joining two code runs.
        $boundaries = array_merge($blocks, [['start' => strlen($text), 'length' => 0]]);
        foreach ($boundaries as $block) {
            $segment = substr($text, $cursor, $block['start'] - $cursor);
            $paragraphs = preg_split('/(?>\r\n|\r|\n)[ \t]*(?>\r\n|\r|\n)/',
                $segment, -1, PREG_SPLIT_OFFSET_CAPTURE);
            foreach ($paragraphs as [$paragraph, $paragraphOffset]) {
                preg_match_all('/' . preg_quote($character, '/') . '+/',
                    $paragraph, $matches, PREG_OFFSET_CAPTURE);
                $runs = $matches[0];
                $next = [];
                $last = [];
                $escaped = [];
                // Index the next same-length run to avoid rescanning unmatched runs.
                for ($i = count($runs) - 1; $i >= 0; $i--) {
                    $length = strlen($runs[$i][0]);
                    $slashes = 0;
                    for ($j = $runs[$i][1] - 1; $j >= 0 && $paragraph[$j] === '\\'; $j--) $slashes++;
                    $escaped[$i] = $slashes % 2;
                    $next[$i] = $last[$length - $escaped[$i]] ?? null;
                    $last[$length] = $i;
                }
                for ($i = 0; $i < count($runs); $i++) {
                    [$run, $start] = $runs[$i];
                    $start += $escaped[$i];
                    $length = strlen($run) - $escaped[$i];
                    if ($length === 0 || $next[$i] === null) continue;
                    $end = $next[$i];
                    $spans[] = ['start' => $cursor + $paragraphOffset + $start,
                        'length' => $runs[$end][1] + strlen($runs[$end][0]) - $start,
                        'delimiter_id' => $card['id'], 'source' => $card['source'],
                        'run_length' => $length, 'closed' => true];
                    $i = $end;
                }
            }
            $cursor = $block['start'] + $block['length'];
        }
        return ['status' => 'known', 'reason' => null, 'spans' => $spans];
    }

    /**
     * Isolate explicit quotations before interpreting their punctuation or words.
     * Condition: SQL delimiter pairs, properly nested; malformed input abstains for
     * the entire turn. Symmetric delimiters close the current matching frame first.
     * Source: Rosenthal, Handbook of Punctuation, section Quotation Marks in Quotes;
     * Searle (1979), ch. 3, The Logical Status of Fictional Discourse. This conservative
     * attribution policy is an implementation choice, not a general speech parser.
     * Example: isolateQuotedSpans($utterance), internally from recognize().
     * Spans use UTF-8 byte offsets in the original input, including delimiters.
     */
    private function isolateQuotedSpans(string $text): array
    {
        $openers = [];
        $closers = [];
        foreach ($this->data('rita_dialog_quote') as $pair) {
            if (mb_strlen($pair['opening'], 'UTF-8') !== 1
                || mb_strlen($pair['closing'], 'UTF-8') !== 1
                || isset($openers[$pair['opening']])) {
                return ['status' => 'unknown', 'reason' => 'delimiter.data', 'spans' => []];
            }
            $openers[$pair['opening']] = $pair;
            $closers[$pair['closing']] = true;
        }
        if ($openers === []) {
            return ['status' => 'unknown', 'reason' => 'delimiter.missing', 'spans' => []];
        }
        $stack = [];
        $spans = [];
        preg_match_all('/./us', $text, $characters, PREG_OFFSET_CAPTURE);
        foreach ($characters[0] as [$character, $offset]) {
            $top = $stack === [] ? null : $stack[array_key_last($stack)];
            if ($top !== null && $character === $top['closing']) {
                array_pop($stack);
                if ($stack === []) {
                    $spans[] = ['start' => $top['start'],
                        'length' => $offset + strlen($character) - $top['start'],
                        'pair_id' => $top['id'], 'source' => $top['source']];
                }
            } elseif (isset($openers[$character])) {
                $stack[] = $openers[$character] + ['start' => $offset];
            } elseif (isset($closers[$character])) {
                return ['status' => 'unknown', 'reason' => 'delimiter.unexpected', 'spans' => []];
            }
        }
        if ($stack !== []) {
            return ['status' => 'unknown', 'reason' => 'delimiter.unclosed', 'spans' => []];
        }
        return ['status' => 'known', 'reason' => null, 'spans' => $spans];
    }

    /**
     * Normalize case and whitespace without stemming or inventing lexical forms.
     * Condition: Unicode letter/number tokens; punctuation is not a lexical cue.
     * Source: Russian Grammar I, section Word and Word Form. Example: tokens($text).
     */
    private function tokens(string $text): array
    {
        preg_match_all('/[\p{L}\p{N}]+/u', mb_strtolower($text, 'UTF-8'), $matches);
        return $matches[0];
    }

    /**
     * Read attested data with generation-aware invalidation, never hide storage errors.
     * Condition: a private fixed table name. Source: RitaMemory::tableGen contract.
     * Example: data('rita_dialog_marker'), internally from recognize().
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
