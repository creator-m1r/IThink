<?php
declare(strict_types=1);

/** Консервативный адаптер результата RitaReplySense к контракту документа 88. */
final class RitaDialogueSemantics
{
    /** Адаптер ничего не записывает в память и не разрешает неизвестные области смысла. */
    public function adapt(string $text, array $parsed): array
    {
        $utterances = [];
        $cursor = 0;
        foreach ((array)($parsed['acts'] ?? []) as $act) {
            if (!is_array($act)) continue;
            $fragment = (string)($act['text'] ?? '');
            $start = $fragment === '' ? false : mb_strpos($text, $fragment, $cursor);
            $span = $start === false ? null : [$start, $start + mb_strlen($fragment)];
            if ($span !== null) $cursor = $span[1];
            $kind = (string)($act['kind'] ?? '');
            $intent = match ($kind) {
                'ask' => 'question', 'tell' => 'statement', 'request' => 'request',
                'react' => 'reaction', 'meta' => 'meta', default => 'unknown',
            };
            $unresolved = ['polarity_scope', 'tense', 'aspect', 'modality', 'speaker', 'addressee', 'arguments', 'lexical_ambiguity', 'rule_versions'];
            if ($span === null) $unresolved[] = 'span';
            if (!empty($act['cond'])) $unresolved[] = 'condition_scope';
            if (!empty($act['ref'])) $unresolved[] = 'reference';
            foreach ((array)($act['open'] ?? []) as $word) $unresolved[] = ['unknown_word' => $word];
            $utterances[] = [
                'span' => $span, 'intent' => $intent, 'alternatives' => [],
                'predicate' => isset($act['verb']) ? ['lemma' => $act['verb']] : null,
                'arguments' => [], 'polarity' => 'unknown', 'scope' => null,
                'tense' => 'unknown', 'aspect' => 'unknown', 'modality' => 'unknown',
                'speaker' => null, 'addressee' => null,
                'question' => $intent === 'question' ? ['form' => $act['form'] ?? null, 'options' => []] : null,
                'condition' => null,
                'evidence' => [['source' => 'RitaReplySense', 'kind' => $kind, 'topic' => $act['topic'] ?? null,
                    'concept_candidate' => $act['concept'] ?? null, 'neg_detected' => $act['neg'] ?? null,
                    'condition_detected' => $act['cond'] ?? null, 'reference_detected' => $act['ref'] ?? null]],
                'unresolved' => $unresolved, 'confidence' => null,
            ];
        }
        $main = $parsed['main'] ?? null;
        return [
            'format' => 'rita-dialogue-semantics/1', 'utterances' => $utterances,
            'primary' => is_int($main) && isset($utterances[$main]) ? $main : null,
            'unresolved' => ['lexicon_version', 'rule_versions'], 'rule_trace' => [],
        ];
    }
}
