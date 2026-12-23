<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/** Surface affect evidence, not a diagnosis or a claim about private feelings. */
final class RitaDialogEmotion
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Recognize expressed affect and choose a non-human-impersonating response.
     * Condition: direct interlocutor utterance; content is an optional explanation
     * already established by the caller, never inferred from affect.
     * Source: Rogers, On Becoming a Person (1961), ch. 3, understanding;
     * Scherer, What Are Emotions? (2005), section Components of Emotion.
     * Example: respond($utterance, $verifiedExplanation).
     */
    public function respond(string $text, string $content = ''): array
    {
        $affect = $this->recognize($text);
        return ['affect' => $affect, 'reaction' => $this->chooseReaction($affect, $content)];
    }

    /**
     * Match SQL self-report constructions, exceptions before ordinary cues.
     * Condition: exact forms, with local modifiers before the final cue token;
     * quoted text and question clauses do not assert interlocutor affect.
     * Negation suppresses a cue and never implies its emotional opposite.
     * Source: Russian Grammar (1980), vol. II, sections Negation and Simple
     * Sentence; Scherer (2005), Components of Emotion. Weights are authored
     * qualitative strengths, not calibrated probabilities.
     * Example: recognize($utterance) returns known, mixed or unknown evidence.
     */
    public function recognize(string $text): array
    {
        $unquoted = preg_replace('/"[^"]*"|\x{00AB}[^\x{00BB}]*\x{00BB}|\x{201C}[^\x{201D}]*\x{201D}/u', ' ', $text);
        if ($unquoted === null) throw new InvalidArgumentException('Invalid UTF-8 input');
        // Unclosed quotation cannot be safely attributed to the interlocutor.
        if (preg_match('/["\x{00AB}\x{00BB}\x{201C}\x{201D}]/u', $unquoted)) {
            return ['status' => 'unknown', 'emotions' => [], 'evidence' => [], 'basis' => 'open.quote'];
        }
        $clauses = preg_split('/[.!;:\n\x{2026}]+|(?<=[?\x{FF1F}])/u', $unquoted, -1, PREG_SPLIT_NO_EMPTY);
        $rows = $this->data('rita_dialog_emotion_cue');
        $modifiers = [];
        foreach ($this->data('rita_dialog_emotion_modifier') as $row) {
            $modifiers[$row['form']] = $row;
        }
        $evidence = [];
        $emotions = [];
        foreach ($clauses as $clauseId => $clause) {
            if (preg_match('/[?\x{FF1F}]/u', $clause)) continue;
            $tokens = $this->tokens($clause);
            $reserved = [];
            foreach (['exception', 'cue'] as $kind) {
                foreach ($rows as $row) {
                    if ($row['kind'] !== $kind) continue;
                    $form = $this->tokens($row['form']);
                    if ($form === []) continue;
                    foreach ($tokens as $start => $_) {
                        $match = $this->matchCue($tokens, $start, $form,
                            $kind === 'cue' ? $modifiers : []);
                        if ($match === null) continue;
                        [$end, $negated, $factor] = $match;
                        $positions = range($start, $end);
                        if (array_intersect($positions, $reserved) !== []) continue;
                        // Prefix negation also covers whole constructions and exceptions.
                        if ($start > 0 && ($modifiers[$tokens[$start - 1]]['kind'] ?? '') === 'negator') {
                            $negated = true;
                        }
                        if ($kind === 'exception') $reserved = array_merge($reserved, $positions);
                        $strength = min(1.0, max(0.0, (float) $row['strength'] * $factor));
                        $active = !$negated && $row['emotion_code'] !== 'unknown';
                        $evidence[] = ['entry' => $row['id'], 'kind' => $kind,
                            'clause' => $clauseId, 'token_start' => $start, 'token_end' => $end,
                            'emotion' => $row['emotion_code'], 'negated' => $negated,
                            'active' => $active, 'strength' => $active ? $strength : null,
                            'source' => $row['source']];
                        if ($active) {
                            $code = $row['emotion_code'];
                            // Repetition does not manufacture increasing certainty or intensity.
                            $emotions[$code] = max($emotions[$code] ?? 0.0, $strength);
                        }
                    }
                }
            }
        }
        ksort($emotions);
        $result = [];
        foreach ($emotions as $code => $strength) {
            $result[] = ['emotion' => $code, 'strength' => $strength];
        }
        return ['status' => count($result) > 1 ? 'mixed' : ($result === [] ? 'unknown' : 'known'),
            'emotions' => $result, 'evidence' => $evidence,
            'basis' => $result === [] ? 'no.asserted.cue' : 'surface.self.report'];
    }

    /**
     * Select support, shared-positive acknowledgement or calm explanation.
     * Condition: affect is produced by recognize; mixed affect gets clarification,
     * unknown affect gets no emotional response. No medical advice or guarantees.
     * Source: Rogers (1961), ch. 3; Gable et al., What Do You Do When Things
     * Go Right? (2004), section Responses to Capitalization Attempts.
     * Example: chooseReaction($recognizedAffect, $verifiedExplanation).
     */
    public function chooseReaction(array $affect, string $content = ''): array
    {
        $unknown = ['status' => 'unknown', 'strategy' => null, 'text' => null, 'entry' => null];
        if (($affect['status'] ?? null) === 'mixed') {
            $strategy = 'clarify';
        } elseif (($affect['status'] ?? null) === 'known' && count($affect['emotions'] ?? []) === 1) {
            $strategy = match ($affect['emotions'][0]['emotion'] ?? null) {
                'joy' => 'share.joy',
                'sadness', 'fear', 'distress' => 'support',
                'anger', 'confusion' => 'calm.explanation',
                default => null,
            };
            if ($strategy === null) return $unknown;
        } else {
            return $unknown;
        }
        $found = array_values(array_filter($this->data('rita_dialog_emotion_response'),
            static fn(array $row): bool => $row['kind'] === $strategy));
        if (count($found) !== 1) return $unknown;
        $row = $found[0];
        // Verified task content is appended unchanged; affect cannot modify facts.
        $content = trim($content);
        return ['status' => 'known', 'strategy' => $strategy,
            'text' => $row['template'] . ($content === '' ? '' : ' ' . $content),
            'entry' => $row['id'], 'source' => $row['source']];
    }

    /**
     * Match a construction allowing SQL modifiers immediately before its head.
     * Condition: modifier-free prefix is exact; exceptions are matched literally.
     * Source: Russian Grammar II (1980), Negation, degree constructions.
     * Example: matchCue($tokens, 0, $form, $modifiers), internal only.
     */
    private function matchCue(array $tokens, int $start, array $form, array $modifiers): ?array
    {
        $position = $start;
        $last = count($form) - 1;
        $negated = false;
        $factor = 1.0;
        foreach ($form as $index => $word) {
            if ($index === $last) {
                while (isset($tokens[$position], $modifiers[$tokens[$position]])) {
                    $modifier = $modifiers[$tokens[$position]];
                    $negated = $negated || $modifier['kind'] === 'negator';
                    $factor *= (float) $modifier['factor'];
                    ++$position;
                }
            }
            if (($tokens[$position] ?? null) !== $word) return null;
            ++$position;
        }
        return [$position - 1, $negated, $factor];
    }

    /**
     * Tokenize without inferring unrecorded inflections or correcting spelling.
     * Condition: valid UTF-8 input. Source: Russian Grammar I, Word Form.
     * Example: tokens($clause), internal only.
     */
    private function tokens(string $text): array
    {
        $parts = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text, 'UTF-8'), -1, PREG_SPLIT_NO_EMPTY);
        if ($parts === false) throw new InvalidArgumentException('Invalid UTF-8 input');
        return $parts;
    }

    /**
     * Cache SQL entities with generation-aware invalidation.
     * Condition: internal fixed table names. Source: RitaMemory::tableGen contract.
     * Example: data('rita_dialog_emotion_cue'), internal only.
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
