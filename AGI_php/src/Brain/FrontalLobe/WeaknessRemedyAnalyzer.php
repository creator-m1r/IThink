<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use InvalidArgumentException;

/**
 * Weakness, remedy and stronger-material analysis over explicit relations.
 *
 * Weak spots are collected from the topic itself, its nearest genera, its
 * parts and materials in a deterministic order. Each weak spot receives
 * matching remedies and, when a rational measurement parameter is declared, a
 * stronger material alternative. Unknown or unmeasured values stay absent.
 */
final class WeaknessRemedyAnalyzer
{
    public const FORMAT = 'ithink-weakness-remedy/1';

    /** @var array<string,list<array<string,mixed>>> */
    private array $relationsByConcept = [];
    /** @var array<string,list<string>> */
    private array $isa = [];
    /** @var array<string,list<array<string,mixed>>> */
    private array $remediesByFailure = [];
    /** @var list<array<string,mixed>> */
    private array $measures = [];
    /** @var array<string,string> */
    private array $weaknessParams = [];
    private ?string $materialClass = null;

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $topic = $input['topic'] ?? null;
        if (!is_string($topic) || trim($topic) === '') {
            throw new InvalidArgumentException('topic must be a non-empty string.');
        }
        $this->relationsByConcept = $this->validateRelations($input['relations'] ?? []);
        $this->isa = $this->validateIsa($input['isa'] ?? []);
        $weaknesses = $this->validateWeaknesses($input['weaknesses'] ?? []);
        $this->remediesByFailure = $this->validateRemedies($input['remedies'] ?? []);
        $this->weaknessParams = $this->validateStringMap($input['weakness_params'] ?? [], 'weakness_params');
        $this->measures = $this->validateMeasures($input['measures'] ?? []);
        $materialClass = $input['material_class'] ?? null;
        if ($materialClass !== null && (!is_string($materialClass) || trim($materialClass) === '')) {
            throw new InvalidArgumentException('material_class must be a non-empty string or null.');
        }
        $this->materialClass = $materialClass;

        $out = [];
        $seen = [];
        foreach ($this->sources($topic) as $concept) {
            foreach ($weaknesses[$concept] ?? [] as $weakness) {
                $key = $weakness['part'] . '|' . $weakness['failure'] . '|' . $concept;
                if (isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;
                $where = $weakness['part'] !== '' ? $weakness['part'] : $concept;
                $out[] = [
                    'where' => $where,
                    'owner' => $concept,
                    'genus' => $concept !== $topic && $this->isA($topic, $concept),
                    'part' => $weakness['part'],
                    'failure' => $weakness['failure'],
                    'cause' => $weakness['cause'],
                    'note' => $weakness['note'],
                    'remedies' => $this->remedies($weakness['failure'], $where),
                    'alt' => $this->stronger($weakness['failure'], $where),
                    'addr' => $weakness['addr'],
                ];
            }
        }

        return [
            'format' => self::FORMAT,
            'status' => 'WEAKNESS_CANDIDATE_ONLY',
            'topic' => $topic,
            'count' => count($out),
            'weaknesses' => $out,
            'material_class' => $this->materialClass,
            'world_lookup_performed' => false,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @return list<string>
     */
    private function sources(string $topic): array
    {
        $genera = $this->genera($topic);
        $list = array_merge([$topic], array_slice($genera, 0, 2));
        foreach (['has_part', 'made_of', 'made_from'] as $relation) {
            foreach ($this->relationsByConcept[$topic] ?? [] as $row) {
                if ($row['rel'] !== $relation) {
                    continue;
                }
                if ($row['from'] !== $topic && $relation !== 'has_part') {
                    continue;
                }
                $list[] = $row['object'];
                if ($relation === 'has_part') {
                    foreach (array_slice($this->relationsOf($row['object'], 'made_of'), 0, 1) as $material) {
                        if ($material['from'] === $row['object']) {
                            $list[] = $material['object'];
                        }
                    }
                }
            }
        }
        return array_values(array_unique(array_merge($list, array_slice($genera, 2))));
    }

    /**
     * @return list<string>
     */
    private function genera(string $concept): array
    {
        $out = [];
        $seen = [$concept => true];
        $level = [$concept];
        while ($level !== []) {
            $next = [];
            foreach ($level as $current) {
                foreach ($this->isa[$current] ?? [] as $parent) {
                    if (!isset($seen[$parent])) {
                        $seen[$parent] = true;
                        $out[] = $parent;
                        $next[] = $parent;
                    }
                }
            }
            $level = $next;
        }
        return $out;
    }

    /** @return list<array<string,mixed>> */
    private function remedies(string $failure, string $where): array
    {
        $out = [];
        $madeFrom = array_map(static fn (array $row): string => $row['object'], $this->relationsOf($where, 'made_from'));
        foreach ($this->remediesByFailure[$failure] ?? [] as $remedy) {
            $target = $remedy['target'];
            $fits = $target === '*'
                || $target === $where
                || $this->isA($where, $target)
                || in_array($target, $madeFrom, true);
            if ($fits) {
                $out[] = $remedy;
            }
        }
        return $out;
    }

    /**
     * @return array<string,mixed>|null
     */
    private function stronger(string $failure, string $where): ?array
    {
        $param = $this->weaknessParams[$failure] ?? null;
        if ($param === null) {
            return null;
        }
        $material = null;
        foreach ($this->relationsOf($where, 'made_of') as $row) {
            $material = $row['object'];
            break;
        }
        if ($material === null && $this->materialClass !== null && $this->isA($where, $this->materialClass)) {
            $material = $where;
        }
        if ($material === null) {
            return null;
        }
        $mine = null;
        $candidates = [];
        foreach ($this->measures as $measure) {
            if ($measure['concept'] === $material
                && ($measure['param'] === $param || str_starts_with($measure['param'], $param . '_'))
            ) {
                $candidates[] = $measure;
            }
        }
        usort($candidates, static fn (array $a, array $b): int => strcmp($a['param'], $b['param']));
        $mine = $candidates[0] ?? null;
        if ($mine === null) {
            return null;
        }

        $pool = [];
        foreach ($this->measures as $measure) {
            if ($measure['concept'] === $material || $measure['unit'] !== $mine['unit']) {
                continue;
            }
            if ($measure['param'] !== $param && !str_starts_with($measure['param'], $param . '_')) {
                continue;
            }
            $pool[] = $measure;
        }
        usort($pool, static function (array $a, array $b): int {
            $byConcept = strcmp($a['concept'], $b['concept']);
            return $byConcept !== 0 ? $byConcept : strcmp($a['param'], $b['param']);
        });

        $best = null;
        foreach ($pool as $measure) {
            if ($this->materialClass === null || !$this->isA($measure['concept'], $this->materialClass)) {
                continue;
            }
            $greaterThanMine = $measure['num'] * $mine['den'] > $mine['num'] * $measure['den'];
            $greaterThanBest = $best === null || $measure['num'] * $best['den'] > $best['num'] * $measure['den'];
            if ($greaterThanMine && $greaterThanBest) {
                $best = $measure;
            }
        }
        if ($best === null) {
            return null;
        }
        return [
            'mat' => $material,
            'alt' => $best['concept'],
            'title' => $mine['title'],
            'unit' => $mine['unit'],
            'v_mat' => [$mine['num'], $mine['den']],
            'v_alt' => [$best['num'], $best['den']],
        ];
    }

    /** @return list<array<string,mixed>> */
    private function relationsOf(string $concept, string $relation): array
    {
        $out = [];
        foreach ($this->relationsByConcept[$concept] ?? [] as $row) {
            if ($row['rel'] === $relation) {
                $out[] = $row;
            }
        }
        return $out;
    }

    private function isA(string $concept, string $target): bool
    {
        if ($concept === $target) {
            return true;
        }
        $visited = [$concept => true];
        $queue = [$concept];
        $head = 0;
        while ($head < count($queue)) {
            $current = $queue[$head++];
            foreach ($this->isa[$current] ?? [] as $parent) {
                if ($parent === $target) {
                    return true;
                }
                if (!isset($visited[$parent])) {
                    $visited[$parent] = true;
                    $queue[] = $parent;
                }
            }
        }
        return false;
    }

    /**
     * @param mixed $value
     * @return array<string,list<array<string,mixed>>>
     */
    private function validateRelations(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('relations must be a list.');
        }
        $out = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Relation at index ' . $index . ' must be an array.');
            }
            $concept = $row['concept'] ?? null;
            $rel = $row['rel'] ?? null;
            $object = $row['object'] ?? null;
            $from = $row['from'] ?? $concept;
            if (!is_string($concept) || trim($concept) === '' || !is_string($rel) || trim($rel) === '' || !is_string($object) || trim($object) === '') {
                throw new InvalidArgumentException('Relation at index ' . $index . ' requires non-empty concept, rel and object.');
            }
            if (!is_string($from) || trim($from) === '') {
                throw new InvalidArgumentException('Relation from must be non-empty string at index ' . $index . '.');
            }
            $out[$concept][] = ['concept' => $concept, 'rel' => $rel, 'object' => $object, 'from' => $from];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,list<string>>
     */
    private function validateIsa(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('isa must be a map of concept to parent list.');
        }
        $out = [];
        foreach ($value as $concept => $parents) {
            if (!is_string($concept) || trim($concept) === '') {
                throw new InvalidArgumentException('isa concept must be a non-empty string.');
            }
            if (!is_array($parents) || !array_is_list($parents)) {
                throw new InvalidArgumentException('isa parents must be a list for: ' . $concept);
            }
            $list = [];
            foreach ($parents as $parent) {
                if (!is_string($parent) || trim($parent) === '') {
                    throw new InvalidArgumentException('isa parent must be a non-empty string for: ' . $concept);
                }
                if (!in_array($parent, $list, true)) {
                    $list[] = $parent;
                }
            }
            $out[$concept] = $list;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,list<array{part:string,failure:string,cause:string,note:string,addr:string}>>
     */
    private function validateWeaknesses(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('weaknesses must be a list.');
        }
        $out = [];
        $counters = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Weakness at index ' . $index . ' must be an array.');
            }
            $concept = $row['concept'] ?? null;
            $failure = $row['failure'] ?? null;
            $part = $row['part'] ?? '';
            $cause = $row['cause'] ?? '';
            $note = $row['note'] ?? '';
            if (!is_string($concept) || trim($concept) === '' || !is_string($failure) || trim($failure) === '') {
                throw new InvalidArgumentException('Weakness at index ' . $index . ' requires non-empty concept and failure.');
            }
            if (!is_string($part) || !is_string($cause) || !is_string($note)) {
                throw new InvalidArgumentException('Weakness part, cause and note must be strings at index ' . $index . '.');
            }
            $addr = $row['addr'] ?? null;
            if ($addr !== null && !is_string($addr)) {
                throw new InvalidArgumentException('Weakness addr must be a string at index ' . $index . '.');
            }
            $counters[$concept] = ($counters[$concept] ?? 0) + 1;
            $out[$concept][] = [
                'part' => $part,
                'failure' => $failure,
                'cause' => $cause,
                'note' => $note,
                'addr' => $addr !== null && $addr !== '' ? $addr : 'weakness:' . $concept . '#' . $counters[$concept],
            ];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,list<array<string,mixed>>>
     */
    private function validateRemedies(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('remedies must be a list.');
        }
        $out = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Remedy at index ' . $index . ' must be an array.');
            }
            $failure = $row['failure'] ?? null;
            $target = $row['target'] ?? null;
            if (!is_string($failure) || trim($failure) === '' || !is_string($target) || trim($target) === '') {
                throw new InvalidArgumentException('Remedy at index ' . $index . ' requires non-empty failure and target.');
            }
            $out[$failure][] = $row;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array<string,string>
     */
    private function validateStringMap(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be a map of string to string.');
        }
        $out = [];
        foreach ($value as $key => $item) {
            if (!is_string($key) || trim($key) === '' || !is_string($item) || trim($item) === '') {
                throw new InvalidArgumentException($field . ' must map non-empty strings to non-empty strings.');
            }
            $out[$key] = $item;
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{concept:string,param:string,num:int,den:int,unit:string,title:string}>
     */
    private function validateMeasures(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('measures must be a list.');
        }
        $out = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Measure at index ' . $index . ' must be an array.');
            }
            $concept = $row['concept'] ?? null;
            $param = $row['param'] ?? null;
            $unit = $row['unit'] ?? null;
            $title = $row['title'] ?? '';
            $num = $row['num'] ?? null;
            $den = $row['den'] ?? 1;
            if (!is_string($concept) || trim($concept) === '' || !is_string($param) || trim($param) === '' || !is_string($unit) || !is_string($title)) {
                throw new InvalidArgumentException('Measure at index ' . $index . ' requires string concept, param, unit and title.');
            }
            if (!is_int($num) || !is_int($den) || $den <= 0) {
                throw new InvalidArgumentException('Measure num and den must be integers with positive den at index ' . $index . '.');
            }
            $out[] = [
                'concept' => $concept,
                'param' => $param,
                'num' => $num,
                'den' => $den,
                'unit' => $unit,
                'title' => $title,
            ];
        }
        return $out;
    }
}
