<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Deterministic parsing of a task text into an ordered candidate plan.
 *
 * Parses goals, explicit ordering markers, condition chains, repeated loops
 * and while loops using a caller-supplied vocabulary. It is a pure function of
 * text and vocabulary: no memory is read or written, and unresolved steps stay
 * unknown with an explicit question.
 */
final class TaskPlanParser
{
    public const FORMAT = 'ithink-task-plan/1';
    public const MAX_STEPS = 20;

    /**
     * @param array<string,mixed> $vocab
     * @return array{word:array<string,list<string>>,label:array<string,string>,kernel:array<string,string>}
     */
    private static function validateVocab(array $vocab): array
    {
        $words = $vocab['word'] ?? [];
        $labels = $vocab['label'] ?? [];
        $kernels = $vocab['kernel'] ?? [];
        if (!is_array($words) || !is_array($labels) || !is_array($kernels)) {
            throw new InvalidArgumentException('vocab must contain array word, label and kernel.');
        }
        $normalizedWords = [];
        foreach ($words as $role => $list) {
            if (!is_string($role) || $role === '' || !is_array($list) || !array_is_list($list)) {
                throw new InvalidArgumentException('vocab word role must map to a string list.');
            }
            $items = [];
            foreach ($list as $word) {
                if (!is_string($word) || $word === '') {
                    throw new InvalidArgumentException('vocab word items must be non-empty strings for role: ' . $role);
                }
                $items[] = $word;
            }
            $normalizedWords[$role] = $items;
        }
        $normalizedLabels = [];
        foreach ($labels as $key => $label) {
            if (!is_string($key) || $key === '' || !is_string($label)) {
                throw new InvalidArgumentException('vocab label must map non-empty strings to strings.');
            }
            $normalizedLabels[$key] = $label;
        }
        $normalizedKernels = [];
        foreach ($kernels as $stem => $command) {
            if (!is_string($stem) || $stem === '' || !is_string($command) || $command === '') {
                throw new InvalidArgumentException('vocab kernel must map non-empty stems to non-empty commands.');
            }
            $normalizedKernels[$stem] = $command;
        }
        return ['word' => $normalizedWords, 'label' => $normalizedLabels, 'kernel' => $normalizedKernels];
    }

    /**
     * @param array<string,mixed> $vocab
     * @return array<string,mixed>
     */
    public static function plan(string $task, array $vocab): array
    {
        $vocab = self::validateVocab($vocab);
        $text = trim((string) preg_replace('/[ \t]+/u', ' ', $task));
        if ($text === '') {
            return self::result('empty', [], [self::label($vocab, 'empty')], 0);
        }
        $purposeWords = $vocab['word']['purpose'] ?? [];
        $purpose = implode('|', array_map(static fn (string $w): string => preg_quote($w, '/'), $purposeWords)) ?: '(?!)';
        if (preg_match('/^(?:' . $purpose . ')(?=[\s,:]|$)/iu', $text)) {
            return self::result('purpose', [], [], 0);
        }

        $steps = [];
        $questions = [];
        $signals = 0;
        $prev = [];
        $add = static function (string $t, string $kind, array $after, ?array $branch, ?string $logic = null, ?array $loop = null) use (&$steps): int {
            $id = count($steps) + 1;
            $steps[] = [
                'id' => $id,
                'text' => $t,
                'kind' => $kind,
                'after' => $after,
                'branch' => $branch,
                'logic' => $logic,
                'loop' => $loop,
                'act' => null,
                'kernel' => null,
                'status' => null,
            ];
            return $id;
        };

        $order = self::alt($vocab, ['first', 'next', 'last']);
        $orderRe = '/(?:^|,\s+|\s+)(?=(?:' . $order . ')(?=[\s,:]|$))/iu';
        $sepRe = '/\s*(?:;|\n|(?<=[.!?])(?<!\d\.)\s+(?=\p{Lu})|\s+(?=\d+[.)]\s))\s*/u';

        $clauses = [];
        foreach (preg_split($sepRe, $text, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $clause) {
            if ($clauses !== [] && preg_match('/^(?:' . self::alt($vocab, ['else']) . ')(?=[\s,:]|$)/iu', trim($clause))) {
                $clauses[count($clauses) - 1] .= ', ' . trim($clause);
            } else {
                $clauses[] = $clause;
            }
        }
        foreach ($clauses as $clause) {
            $clause = trim((string) preg_replace('/^\s*(?:\d+[.)]|[-—•])\s+/u', '', $clause));
            if ($clause === '') {
                continue;
            }
            if (preg_match('/^([^:]{2,80}):\s*(.+)$/u', $clause, $goalMatch)
                && !preg_match('/^(?:' . $order . '|' . self::alt($vocab, ['if', 'while', 'repeat']) . ')/iu', $goalMatch[1])
            ) {
                $steps[] = [
                    'id' => count($steps) + 1,
                    'text' => self::sentence($goalMatch[1]),
                    'kind' => 'goal',
                    'after' => [],
                    'branch' => null,
                    'logic' => null,
                    'loop' => null,
                    'act' => null,
                    'kernel' => null,
                    'status' => null,
                ];
                $signals++;
                $prev = [];
                $clause = $goalMatch[2];
            }
            foreach (preg_split($orderRe, $clause, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $part) {
                $part = trim($part);
                $first = false;
                if (preg_match('/^(' . $order . ')(?=[\s,:]|$)\s*(.*)$/iu', $part, $marker)) {
                    $role = self::roleOf($vocab, $marker[1]);
                    $first = $role === 'first';
                    $signals++;
                    $part = $marker[2];
                }
                $part = self::strip($part, $vocab);
                if ($part === '') {
                    continue;
                }
                $after = $first ? [] : $prev;

                if (preg_match('/^(?:' . self::alt($vocab, ['repeat']) . ')\S*\s+(.+?)\s+(\d+)\s*(?:' . self::alt($vocab, ['times']) . ')\S*$/iu', $part, $loopMatch)) {
                    $prev = [$add(self::sentence($loopMatch[1]), 'loop', $after, null, null, ['times' => (int) $loopMatch[2]])];
                    $signals++;
                    continue;
                }
                if (preg_match('/^(?:' . self::alt($vocab, ['while']) . ')\s+(.+?)\s*,\s*(?:(?:' . self::alt($vocab, ['repeat']) . ')\S*\s+)?(.+)$/iu', $part, $whileMatch)) {
                    $prev = [$add(self::sentence($whileMatch[2]), 'loop', $after, null, null, ['while' => self::sentence($whileMatch[1])])];
                    $signals++;
                    continue;
                }

                if (preg_match('/^(?:' . self::alt($vocab, ['if']) . ')\s+/iu', $part)) {
                    $pieces = preg_split('/,?\s+(?:' . self::alt($vocab, ['else']) . ')\s+/iu', $part, -1, PREG_SPLIT_NO_EMPTY) ?: [$part];
                    $ends = [];
                    $falseFrom = null;
                    $open = false;
                    $lastCond = null;
                    foreach ($pieces as $pieceIndex => $piece) {
                        $piece = trim($piece);
                        if (preg_match('/^(?:' . self::alt($vocab, ['if']) . ')\s+(.+?),?\s+(?:' . self::alt($vocab, ['then']) . ')\s+(.+)$/iu', $piece, $branchMatch)) {
                            $condText = self::sentence($branchMatch[1]);
                            [$logic, $condParts] = self::logic($condText, $vocab);
                            $condAfter = $pieceIndex === 0 ? $after : ($falseFrom !== null ? [$falseFrom] : []);
                            $condBranch = $pieceIndex === 0 || $falseFrom === null ? null : ['if' => $falseFrom, 'on' => false];
                            $condId = $add($condText, 'condition', $condAfter, $condBranch, $logic);
                            $steps[$condId - 1]['parts'] = $condParts;
                            $yes = $add(self::sentence($branchMatch[2]), 'action', [$condId], ['if' => $condId, 'on' => true]);
                            $ends[] = $yes;
                            $falseFrom = $condId;
                            $open = true;
                            $lastCond = $condId;
                        } else {
                            $ends[] = $add(
                                self::sentence($piece),
                                'action',
                                $falseFrom !== null ? [$falseFrom] : [],
                                $falseFrom !== null ? ['if' => $falseFrom, 'on' => false] : null
                            );
                            $open = false;
                        }
                    }
                    if ($open && $lastCond !== null) {
                        $questions[] = self::label($vocab, 'q_else', ['c' => $steps[$lastCond - 1]['text']]);
                    }
                    $prev = $ends;
                    continue;
                }

                $prev = [$add(self::sentence($part), 'action', $after, null)];
            }
        }

        if ($steps === []) {
            return self::result('empty', [], [self::label($vocab, 'empty')], 0);
        }
        foreach ($steps as $step) {
            if ($step['kind'] === 'action' && !str_contains($step['text'], ' ') && mb_strlen($step['text']) < 4) {
                $questions[] = self::label($vocab, 'q_short', ['s' => $step['text']]);
            }
        }
        if (count($steps) > self::MAX_STEPS) {
            return self::result(
                'too_large',
                array_slice($steps, 0, self::MAX_STEPS),
                [self::label($vocab, 'q_long', ['max' => (string) self::MAX_STEPS])],
                $signals
            );
        }
        $hasLoop = array_filter($steps, static fn (array $s): bool => $s['kind'] === 'loop') !== [];
        $hasBranch = array_filter($steps, static fn (array $s): bool => $s['branch'] !== null || $s['kind'] === 'condition') !== [];
        $shape = $hasLoop ? 'looping' : ($hasBranch ? 'branching' : (count($steps) === 1 ? 'single' : 'linear'));
        return self::result($shape, $steps, array_values(array_unique($questions)), $signals);
    }

    /**
     * @param array<string,mixed> $plan
     * @param array<string,mixed> $vocab
     * @param callable(string):array{act:?string} $resolve
     * @return array<string,mixed>
     */
    public static function bind(array $plan, array $vocab, callable $resolve): array
    {
        $vocab = self::validateVocab($vocab);
        self::validatePlan($plan);
        foreach ($plan['steps'] as &$step) {
            if ($step['kind'] === 'condition') {
                continue;
            }
            $resolved = $resolve((string) $step['text']);
            $step['act'] = is_array($resolved) && array_key_exists('act', $resolved) ? $resolved['act'] : null;
            $step['kernel'] = self::kernelOf((string) $step['text'], $vocab);
            $step['status'] = $step['act'] !== null ? 'act' : ($step['kernel'] !== null ? 'kernel' : 'unknown');
            if ($step['status'] === 'unknown' && $step['kind'] !== 'goal') {
                $plan['questions'][] = self::label($vocab, 'q_unknown', ['s' => $step['text']]);
            }
        }
        unset($step);
        $plan['questions'] = array_values(array_unique($plan['questions']));
        return $plan;
    }

    /**
     * @param array<string,mixed> $vocab
     */
    public static function kernelOf(string $text, array $vocab): ?string
    {
        $vocab = self::validateVocab($vocab);
        foreach (preg_split('/[^\p{L}]+/u', mb_strtolower($text)) ?: [] as $word) {
            if ($word === '') {
                continue;
            }
            foreach ($vocab['kernel'] as $stem => $command) {
                if (str_starts_with($word, $stem)) {
                    return $command;
                }
            }
        }
        return null;
    }

    /**
     * @param array<string,mixed> $plan
     */
    public static function signalled(array $plan): bool
    {
        self::validatePlan($plan);
        if ($plan['signals'] === 0) {
            return false;
        }
        return count($plan['steps']) >= 2 || in_array('loop', array_column($plan['steps'], 'kind'), true);
    }

    /**
     * @param array<string,mixed> $plan
     * @param array<string,mixed> $vocab
     */
    public static function render(array $plan, array $vocab): string
    {
        $vocab = self::validateVocab($vocab);
        self::validatePlan($plan);
        if ($plan['steps'] === []) {
            return implode("\n", $plan['questions']);
        }
        $lines = [];
        foreach ($plan['steps'] as $step) {
            $tag = match (true) {
                $step['kind'] === 'goal' => self::label($vocab, 'goal') . ': ',
                $step['kind'] === 'condition' && $step['branch'] !== null => self::label($vocab, 'check') . ' (' . self::label($vocab, 'no') . ' ' . $step['branch']['if'] . '): ',
                $step['kind'] === 'condition' => self::label($vocab, 'check') . ': ',
                $step['kind'] === 'loop' && isset($step['loop']['times']) => self::label($vocab, 'loop_times', ['n' => (string) $step['loop']['times']]) . ': ',
                $step['kind'] === 'loop' => self::label($vocab, 'loop_while', ['c' => (string) ($step['loop']['while'] ?? '')]) . ': ',
                $step['branch'] !== null && $step['branch']['on'] => self::label($vocab, 'yes') . ' (' . $step['branch']['if'] . '): ',
                $step['branch'] !== null => self::label($vocab, 'no') . ' (' . $step['branch']['if'] . '): ',
                default => '',
            };
            $by = match ($step['status']) {
                'act' => ' [' . self::label($vocab, 'by_act') . ']',
                'kernel' => ' [' . self::label($vocab, 'by_kernel', ['k' => (string) $step['kernel']]) . ']',
                default => '',
            };
            $lines[] = $step['id'] . '. ' . $tag . $step['text'] . $by;
        }
        foreach ($plan['questions'] as $question) {
            $lines[] = '? ' . $question;
        }
        return implode("\n", $lines);
    }

    /**
     * @param list<array<string,mixed>> $steps
     * @param list<string> $questions
     * @return array<string,mixed>
     */
    private static function result(string $shape, array $steps, array $questions, int $signals): array
    {
        return [
            'format' => self::FORMAT,
            'shape' => $shape,
            'steps' => $steps,
            'questions' => $questions,
            'signals' => $signals,
        ];
    }

    /**
     * @param array<string,mixed> $vocab
     * @param array<string,string> $vars
     */
    private static function label(array $vocab, string $key, array $vars = []): string
    {
        $text = $vocab['label'][$key] ?? $key;
        foreach ($vars as $name => $value) {
            $text = str_replace('{' . $name . '}', $value, $text);
        }
        return $text;
    }

    /**
     * @param array<string,mixed> $vocab
     * @param list<string> $roles
     */
    private static function alt(array $vocab, array $roles): string
    {
        $words = [];
        foreach ($roles as $role) {
            foreach ($vocab['word'][$role] ?? [] as $word) {
                $words[] = $word;
            }
        }
        usort($words, static fn (string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));
        return implode('|', array_map(static fn (string $w): string => preg_quote($w, '/'), $words)) ?: '(?!)';
    }

    /**
     * @param array<string,mixed> $vocab
     */
    private static function roleOf(array $vocab, string $word): ?string
    {
        foreach ($vocab['word'] as $role => $words) {
            if (in_array(mb_strtolower($word), $words, true)) {
                return (string) $role;
            }
        }
        return null;
    }

    /**
     * @param array<string,mixed> $vocab
     */
    private static function strip(string $part, array $vocab): string
    {
        $text = trim($part, " \t,.;:");
        foreach ($vocab['word']['conj'] ?? [] as $conjunction) {
            if (preg_match('/^(.*)\s+' . preg_quote($conjunction, '/') . '$/iu', $text, $matches)) {
                $text = trim($matches[1], " \t,.;:");
            }
        }
        return $text;
    }

    /**
     * @param array<string,mixed> $vocab
     * @return array{0:?string,1:list<string>}
     */
    private static function logic(string $condition, array $vocab): array
    {
        $or = self::alt($vocab, ['or']);
        if ($or !== '(?!)' && preg_match('/\s(?:' . $or . ')\s/iu', $condition)) {
            return ['or', array_map('trim', preg_split('/\s+(?:' . $or . ')\s+/iu', $condition) ?: [$condition])];
        }
        $conjunctions = $vocab['word']['conj'] ?? [];
        if ($conjunctions !== []) {
            $pattern = implode('|', array_map(static fn (string $c): string => preg_quote($c, '/'), $conjunctions));
            if (preg_match('/\s(?:' . $pattern . ')\s/iu', $condition)) {
                return ['and', array_map('trim', preg_split('/\s+(?:' . $pattern . ')\s+/iu', $condition) ?: [$condition])];
            }
        }
        return [null, [$condition]];
    }

    private static function sentence(string $text): string
    {
        $text = trim($text, " \t,.;");
        return $text === '' ? '' : mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1);
    }

    /**
     * @param array<string,mixed> $plan
     */
    private static function validatePlan(array $plan): void
    {
        if (!is_array($plan) || !isset($plan['steps']) || !is_array($plan['steps']) || !array_is_list($plan['steps'])) {
            throw new InvalidArgumentException('plan must contain a steps list.');
        }
        if (!isset($plan['questions']) || !is_array($plan['questions']) || !array_is_list($plan['questions'])) {
            throw new InvalidArgumentException('plan must contain a questions list.');
        }
        if (!isset($plan['signals']) || !is_int($plan['signals'])) {
            throw new InvalidArgumentException('plan must contain integer signals.');
        }
        foreach ($plan['steps'] as $index => $step) {
            if (!is_array($step)) {
                throw new InvalidArgumentException('Plan step at index ' . $index . ' must be an array.');
            }
            foreach (['id', 'kind', 'text', 'after', 'branch', 'logic', 'loop', 'act', 'kernel', 'status'] as $key) {
                if (!array_key_exists($key, $step)) {
                    throw new InvalidArgumentException('Plan step at index ' . $index . ' requires ' . $key . '.');
                }
            }
        }
    }
}
