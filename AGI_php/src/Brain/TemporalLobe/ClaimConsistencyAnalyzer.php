<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\TemporalLobe;

use InvalidArgumentException;

/**
 * Pure reconciliation of explicit property/statement claims and temporal
 * co-existence checks.
 *
 * Reconcile reports single-valued property contradictions, statement
 * agreements and statement negation conflicts without deleting either side.
 * Together resolves whether two entities could coexist in time using explicit
 * birth/death years, disputed attributes and invalid ranges. No database is
 * queried or modified and no conflict is resolved silently.
 */
final class ClaimConsistencyAnalyzer
{
    public const FORMAT = 'ithink-claim-consistency/1';

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? 'reconcile';
        if (!is_string($operation)) {
            throw new InvalidArgumentException('operation must be a string.');
        }
        return match ($operation) {
            'reconcile' => $this->reconcile($input),
            'together' => $this->together($input),
            'century' => $this->centuryReport($input, false),
            'century_span' => $this->centuryReport($input, true),
            default => throw new InvalidArgumentException('Unsupported consistency operation: ' . $operation),
        };
    }

    public static function century(int $year): int
    {
        return $year > 0 ? intdiv($year - 1, 100) + 1 : -(intdiv(-$year - 1, 100) + 1);
    }

    /** @return array{0:int,1:int} */
    public static function centurySpan(int $year): array
    {
        $century = self::century($year);
        return $century > 0
            ? [($century - 1) * 100 + 1, $century * 100]
            : [$century * 100, ($century + 1) * 100 - 1];
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function centuryReport(array $input, bool $spanOnly): array
    {
        $year = $input['year'] ?? null;
        if (!is_int($year)) {
            throw new InvalidArgumentException('year must be an integer.');
        }
        $century = self::century($year);
        $span = self::centurySpan($year);
        return [
            'format' => self::FORMAT,
            'operation' => $spanOnly ? 'century_span' : 'century',
            'year' => $year,
            'century' => $century,
            'span' => $span,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function reconcile(array $input): array
    {
        $singleAttributes = $this->validateStringList($input['single_attributes'] ?? [], 'single_attributes');
        $excludeSources = $this->validateStringList($input['exclude_sources'] ?? [], 'exclude_sources');
        $rawProps = $input['props'] ?? [];
        if (!is_array($rawProps) || !array_is_list($rawProps)) {
            throw new InvalidArgumentException('props must be a list.');
        }
        $props = [];
        foreach ($rawProps as $index => $prop) {
            if (!is_array($prop)) {
                throw new InvalidArgumentException('Property at index ' . $index . ' must be an array.');
            }
            $entity = $prop['entity'] ?? null;
            $attr = $prop['attr'] ?? null;
            $source = $prop['source'] ?? null;
            $value = $prop['value'] ?? null;
            if (!is_string($entity) || trim($entity) === '' || !is_string($attr) || trim($attr) === '' || !is_string($source) || trim($source) === '') {
                throw new InvalidArgumentException('Property at index ' . $index . ' requires non-empty string entity, attr and source.');
            }
            if (!is_scalar($value)) {
                throw new InvalidArgumentException('Property value must be scalar at index ' . $index . '.');
            }
            $props[] = [
                'entity' => $entity,
                'attr' => $attr,
                'value' => (string) $value,
                'source' => $source,
                'index' => $index,
            ];
        }

        $singleSet = array_fill_keys($singleAttributes, true);
        $filtered = [];
        foreach ($props as $prop) {
            if (in_array($prop['source'], $excludeSources, true)) {
                continue;
            }
            if (!isset($singleSet[$prop['attr']])) {
                continue;
            }
            $filtered[] = $prop;
        }
        usort($filtered, static function (array $a, array $b): int {
            foreach (['entity', 'attr', 'source', 'value'] as $key) {
                $compare = strcmp($a[$key], $b[$key]);
                if ($compare !== 0) {
                    return $compare;
                }
            }
            return $a['index'] <=> $b['index'];
        });

        $conflicts = [];
        $byKey = [];
        foreach ($filtered as $prop) {
            $key = $prop['entity'] . '|' . $prop['attr'];
            if (!isset($byKey[$key][$prop['value']])) {
                $byKey[$key][$prop['value']] = $prop['source'];
            }
        }
        foreach ($byKey as $key => $valuesBySource) {
            if (count($valuesBySource) < 2) {
                continue;
            }
            [$entity, $attr] = explode('|', $key, 2);
            $values = array_keys($valuesBySource);
            for ($i = 1; $i < count($values); $i++) {
                $valueA = (string) $values[0];
                $valueB = (string) $values[$i];
                $conflicts[] = [
                    'id' => 'kx:' . $entity . ':' . $attr . ':' . $i,
                    'kind' => 'prop',
                    'subject' => $entity,
                    'attr' => $attr,
                    'a_value' => $valueA,
                    'a_source' => $valuesBySource[$valueA],
                    'b_value' => $valueB,
                    'b_source' => $valuesBySource[$valueB],
                    'rule' => 'conflict.single',
                ];
            }
        }

        $rawStatements = $input['statements'] ?? [];
        if (!is_array($rawStatements) || !array_is_list($rawStatements)) {
            throw new InvalidArgumentException('statements must be a list.');
        }
        $statements = [];
        foreach ($rawStatements as $index => $statement) {
            if (!is_array($statement)) {
                throw new InvalidArgumentException('Statement at index ' . $index . ' must be an array.');
            }
            $id = $statement['id'] ?? null;
            $source = $statement['source'] ?? null;
            $subj = $statement['subj'] ?? '';
            $act = $statement['act'] ?? '';
            $obj = $statement['obj'] ?? '';
            $neg = $statement['neg'] ?? 0;
            if (!is_string($id) || trim($id) === '' || !is_string($source) || trim($source) === '') {
                throw new InvalidArgumentException('Statement at index ' . $index . ' requires non-empty string id and source.');
            }
            if (!is_string($subj) || !is_string($act) || !is_string($obj)) {
                throw new InvalidArgumentException('Statement subj, act and obj must be strings at index ' . $index . '.');
            }
            if (!is_int($neg) && !is_bool($neg)) {
                throw new InvalidArgumentException('Statement neg must be integer or boolean at index ' . $index . '.');
            }
            if ($subj === '') {
                continue;
            }
            $statements[] = [
                'id' => $id,
                'source' => $source,
                'subj' => $subj,
                'act' => $act,
                'obj' => $obj,
                'neg' => (int) $neg,
                'index' => $index,
            ];
        }
        usort($statements, static function (array $a, array $b): int {
            $bySource = strcmp($a['source'], $b['source']);
            return $bySource !== 0 ? $bySource : $a['index'] <=> $b['index'];
        });

        $agrees = [];
        $statementCount = count($statements);
        for ($i = 0; $i < $statementCount; $i++) {
            for ($j = $i + 1; $j < $statementCount; $j++) {
                $a = $statements[$i];
                $b = $statements[$j];
                if ($a['source'] === $b['source']) {
                    continue;
                }
                if ([$a['subj'], $a['act'], $a['obj']] !== [$b['subj'], $b['act'], $b['obj']]) {
                    continue;
                }
                if ($a['neg'] === $b['neg']) {
                    $agrees[] = [
                        'a' => $a['id'],
                        'b' => $b['id'],
                        'rel' => 'agrees',
                        'rule' => 'agree.statement',
                    ];
                } else {
                    $conflicts[] = [
                        'id' => 'kx:' . $a['id'] . ':' . $b['id'],
                        'kind' => 'statement',
                        'subject' => $a['id'],
                        'attr' => 'neg',
                        'a_value' => (string) $a['neg'],
                        'a_source' => $a['source'],
                        'b_value' => (string) $b['neg'],
                        'b_source' => $b['source'],
                        'rule' => 'conflict.neg',
                    ];
                }
            }
        }

        return [
            'format' => self::FORMAT,
            'operation' => 'reconcile',
            'conflicts' => $conflicts,
            'agrees' => $agrees,
            'conflict_count' => count($conflicts),
            'agree_count' => count($agrees),
            'props_considered' => count($filtered),
            'statements_considered' => count($statements),
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function together(array $input): array
    {
        $a = $input['a'] ?? null;
        $b = $input['b'] ?? null;
        if (!is_string($a) || trim($a) === '' || !is_string($b) || trim($b) === '') {
            throw new InvalidArgumentException('a and b must be non-empty strings.');
        }
        $excludeSources = $this->validateStringList($input['exclude_sources'] ?? [], 'exclude_sources');
        $rawProps = $input['props'] ?? [];
        if (!is_array($rawProps) || !array_is_list($rawProps)) {
            throw new InvalidArgumentException('props must be a list.');
        }
        $props = [];
        foreach ($rawProps as $index => $prop) {
            if (!is_array($prop)) {
                throw new InvalidArgumentException('Property at index ' . $index . ' must be an array.');
            }
            $entity = $prop['entity'] ?? null;
            $attr = $prop['attr'] ?? null;
            $source = $prop['source'] ?? null;
            $year = $prop['y_from'] ?? null;
            if (!is_string($entity) || trim($entity) === '' || !is_string($attr) || trim($attr) === '' || !is_string($source) || trim($source) === '') {
                throw new InvalidArgumentException('Property at index ' . $index . ' requires non-empty string entity, attr and source.');
            }
            if ($year !== null && !is_int($year)) {
                throw new InvalidArgumentException('Property y_from must be integer or null at index ' . $index . '.');
            }
            if ($year === null || !in_array($attr, ['born', 'died'], true) || in_array($source, $excludeSources, true)) {
                continue;
            }
            $props[] = [
                'entity' => $entity,
                'attr' => $attr,
                'source' => $source,
                'y_from' => $year,
                'index' => $index,
            ];
        }
        usort($props, static function (array $x, array $y): int {
            $bySource = strcmp($x['source'], $y['source']);
            return $bySource !== 0 ? $bySource : $x['index'] <=> $y['index'];
        });

        $rawConflicts = $input['conflicts'] ?? [];
        if (!is_array($rawConflicts) || !array_is_list($rawConflicts)) {
            throw new InvalidArgumentException('conflicts must be a list.');
        }
        $conflicts = [];
        foreach ($rawConflicts as $index => $conflict) {
            if (!is_array($conflict)) {
                throw new InvalidArgumentException('Conflict at index ' . $index . ' must be an array.');
            }
            $kind = $conflict['kind'] ?? null;
            $subject = $conflict['subject'] ?? null;
            $attr = $conflict['attr'] ?? null;
            if (!is_string($kind) || !is_string($subject) || !is_string($attr)) {
                throw new InvalidArgumentException('Conflict at index ' . $index . ' requires string kind, subject and attr.');
            }
            $conflicts[] = ['kind' => $kind, 'subject' => $subject, 'attr' => $attr];
        }

        $disputed = [];
        $life = function (string $id) use ($props, $conflicts, &$disputed): array {
            $found = [];
            foreach ($props as $prop) {
                if ($prop['entity'] === $id) {
                    $found[$prop['attr']] = $prop['y_from'];
                }
            }
            foreach ($conflicts as $conflict) {
                if ($conflict['kind'] === 'prop' && $conflict['subject'] === $id && in_array($conflict['attr'], ['born', 'died'], true)) {
                    unset($found[$conflict['attr']]);
                    $disputed[] = [$id, $conflict['attr']];
                }
            }
            return [isset($found['born']) ? (int) $found['born'] : null, isset($found['died']) ? (int) $found['died'] : null];
        };
        $lifeA = $life($a);
        $lifeB = $life($b);

        $invalid = [];
        foreach ([[$a, $lifeA], [$b, $lifeB]] as [$id, $range]) {
            if ($range[0] !== null && $range[1] !== null && $range[0] > $range[1]) {
                $invalid[] = $id;
            }
        }
        $missing = [];
        foreach ([[$a, $lifeA], [$b, $lifeB]] as [$id, $range]) {
            foreach (['born', 'died'] as $k => $attr) {
                if ($range[$k] === null) {
                    $missing[] = [$id, $attr];
                }
            }
        }
        $answer = 'unknown';
        if ($invalid !== []) {
            $answer = 'unknown';
        } elseif (($lifeA[1] !== null && $lifeB[0] !== null && $lifeB[0] > $lifeA[1])
            || ($lifeB[1] !== null && $lifeA[0] !== null && $lifeA[0] > $lifeB[1])
        ) {
            $answer = 'no';
        } elseif ($missing === []) {
            $answer = 'yes';
        } elseif (($lifeA[0] !== null && $lifeA[1] !== null && $lifeB[0] !== null && $lifeB[0] >= $lifeA[0] && $lifeB[0] <= $lifeA[1])
            || ($lifeB[0] !== null && $lifeB[1] !== null && $lifeA[0] !== null && $lifeA[0] >= $lifeB[0] && $lifeA[0] <= $lifeB[1])
        ) {
            $answer = 'yes';
        }

        return [
            'format' => self::FORMAT,
            'operation' => 'together',
            'answer' => $answer,
            'a' => $lifeA,
            'b' => $lifeB,
            'missing' => $missing,
            'disputed' => $disputed,
            'invalid' => $invalid,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param mixed $value
     * @param string $field
     * @return list<string>
     */
    private function validateStringList(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        $out = [];
        foreach ($value as $item) {
            if (!is_string($item) || trim($item) === '') {
                throw new InvalidArgumentException($field . ' items must be non-empty strings.');
            }
            if (!in_array($item, $out, true)) {
                $out[] = $item;
            }
        }
        return $out;
    }
}
