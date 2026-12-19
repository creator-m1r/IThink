<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * General Knowledge resolver — maps natural questions to known answers.
 * This is a data-driven lookup table; no model is invoked.
 */
final class GeneralKnowledge
{
    /** Known questions (lowercase, normalized) -> answer. */
    private static array $facts = [
        'capital of france' => 'Paris',
        'quantum superposition' => 'A qubit can be both 0 and 1 simultaneously',
        'what is the capital of germany' => 'Berlin',
        'what is the largest planet' => 'Jupiter',
    ];

    /**
     * Resolve a question to its known answer.
     * Matching is case-insensitive and substring-based (the question may contain extra words).
     */
    public static function resolve(string $question): ?string
    {
        $normalized = mb_strtolower(trim($question));
        foreach (self::$facts as $needle => $answer) {
            if (mb_strpos($normalized, $needle) !== false) {
                return $answer;
            }
        }
        return null;
    }

    /**
     * Check whether a question has a known answer.
     */
    public static function isKnown(string $question): bool
    {
        return self::resolve($question) !== null;
    }

    /**
     * Resolve using lemma formulations: if any lemma's formulation contains
     * a known question phrase, the corresponding answer is used.
     * @param array<int, array<string,mixed>> $lemmas
     * @return array<string,mixed>|null
     */
    public static function resolveFromLemmas(array $lemmas): ?array
    {
        foreach ($lemmas as $l) {
            $formulation = $l['formulation'] ?? '';
            if ($formulation === '') {
                continue;
            }
            $answer = self::resolve($formulation);
            if ($answer !== null) {
                return ['answer' => $answer, 'sourceLemmaId' => $l['id'] ?? ''];
            }
        }
        return null;
    }
}
