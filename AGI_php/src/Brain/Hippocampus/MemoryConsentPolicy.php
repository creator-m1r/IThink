<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Hippocampus;

use InvalidArgumentException;

/**
 * Pure memory-consent policy: which memory level allows which records, how a
 * record body is minimized for the minimal level, and how an explicit phrase
 * lexicon maps user text to a consent action.
 *
 * The policy never deletes or rewrites stored data; destructive operations
 * remain explicit caller responsibilities.
 */
final class MemoryConsentPolicy
{
    public const FORMAT = 'ithink-memory-consent/1';
    public const LEVELS = ['full', 'medium', 'minimal', 'none'];

    private const MEDIUM_KINDS = [
        'block:intent', 'block:segments', 'block:solve', 'block:construct',
        'block:cause', 'block:person', 'block:scale', 'block:quiz',
    ];
    private const MINIMAL_KINDS = ['block:intent', 'block:segments', 'block:solve'];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function evaluate(array $input): array
    {
        $operation = $input['operation'] ?? 'allows';
        if (!is_string($operation) || !in_array($operation, ['allows', 'reduce', 'parse'], true)) {
            throw new InvalidArgumentException('operation must be allows, reduce or parse.');
        }
        $result = match ($operation) {
            'allows' => $this->allows(
                is_string($input['level'] ?? null) ? $input['level'] : throw new InvalidArgumentException('allows requires string level.'),
                is_string($input['kind'] ?? null) ? $input['kind'] : throw new InvalidArgumentException('allows requires string kind.')
            ),
            'reduce' => $this->reduce(
                is_string($input['level'] ?? null) ? $input['level'] : throw new InvalidArgumentException('reduce requires string level.'),
                is_string($input['kind'] ?? null) ? $input['kind'] : throw new InvalidArgumentException('reduce requires string kind.'),
                $input['body'] ?? null
            ),
            'parse' => $this->parse(
                is_string($input['text'] ?? null) ? $input['text'] : throw new InvalidArgumentException('parse requires string text.'),
                ($input['pending'] ?? false) === true,
                is_array($input['lexicon'] ?? null) ? $input['lexicon'] : throw new InvalidArgumentException('parse requires lexicon list.'),
                is_array($input['answers'] ?? null) ? $input['answers'] : []
            ),
        };
        return ['format' => self::FORMAT, 'operation' => $operation, 'result' => $result, 'input_mutated' => false];
    }

    /**
     * @return array{allowed:bool,text_allowed:bool}
     */
    public function allows(string $level, string $kind): array
    {
        if (!in_array($level, self::LEVELS, true)) {
            throw new InvalidArgumentException('unknown memory consent level: ' . $level);
        }
        if (trim($kind) === '') {
            throw new InvalidArgumentException('memory record kind must be non-empty.');
        }
        if ($level === 'none') {
            return ['allowed' => false, 'text_allowed' => false];
        }
        if ($level === 'full') {
            return ['allowed' => true, 'text_allowed' => true];
        }
        $allowed = $level === 'medium'
            ? in_array($kind, self::MEDIUM_KINDS, true)
            : in_array($kind, self::MINIMAL_KINDS, true);
        return ['allowed' => $allowed, 'text_allowed' => false];
    }

    public function reduce(string $level, string $kind, mixed $body): mixed
    {
        if (!in_array($level, self::LEVELS, true)) {
            throw new InvalidArgumentException('unknown memory consent level: ' . $level);
        }
        if ($level !== 'minimal' || !is_array($body)) {
            return $body;
        }
        return match ($kind) {
            'block:intent' => ['kind' => $body['kind'] ?? null, 'verb' => $body['verb'] ?? null],
            'block:segments' => array_map(
                static fn (mixed $segment): array => ['kind' => is_array($segment) ? ($segment['kind'] ?? null) : null],
                $body
            ),
            'block:solve' => ['solver' => $body['solver'] ?? null, 'ok' => $body['ok'] ?? null],
            default => [],
        };
    }

    /**
     * @param list<array<string,mixed>> $lexicon
     * @param list<array<string,mixed>> $answers
     * @return array<string,mixed>|null
     */
    public function parse(string $text, bool $pending, array $lexicon, array $answers = []): ?array
    {
        $low = str_replace('ё', 'е', mb_strtolower(trim($text, " \t\n.!?")));
        if ($low === '' || mb_strlen($low) > 80) {
            return null;
        }
        if ($pending && preg_match('/^[1-4]$/u', $low) === 1) {
            return ['do' => 'set', 'level' => self::LEVELS[(int) $low - 1]];
        }
        $rows = [];
        foreach (array_merge($lexicon, $pending ? $answers : []) as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Lexicon row at index ' . $index . ' must be an array.');
            }
            $phrase = $row['phrase'] ?? null;
            $action = $row['action'] ?? null;
            if (!is_string($phrase) || trim($phrase) === '' || !is_string($action) || $action === '') {
                throw new InvalidArgumentException('Lexicon row at index ' . $index . ' requires non-empty phrase and action.');
            }
            $rows[] = ['phrase' => str_replace('ё', 'е', $phrase), 'action' => $action, 'index' => $index];
        }
        usort($rows, static function (array $a, array $b): int {
            $lengthCompare = mb_strlen($b['phrase']) <=> mb_strlen($a['phrase']);
            return $lengthCompare !== 0 ? $lengthCompare : $a['index'] <=> $b['index'];
        });
        foreach ($rows as $row) {
            $pattern = '/(?<!\p{L})' . preg_quote($row['phrase'], '/') . '(?!\p{L})/u';
            if (preg_match($pattern, $low) !== 1) {
                continue;
            }
            $action = $row['action'];
            if ($action === 'forget' || $action === 'ask') {
                return ['do' => $action];
            }
            if (in_array($action, self::LEVELS, true)) {
                return ['do' => 'set', 'level' => $action];
            }
        }
        return null;
    }
}
