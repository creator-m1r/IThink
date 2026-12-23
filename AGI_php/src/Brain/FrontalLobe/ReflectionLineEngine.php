<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\FrontalLobe;

use IThink\AgiPhp\Brain\ParietalLobe\KnowledgeGraphRingTraversal;
use InvalidArgumentException;

/**
 * Deterministic reflection lines over an explicit knowledge snapshot.
 *
 * Implements essence/needs/gives/opposite/cause/structure/weak/law/example/
 * cycle/place/analogy/value/thought. Every claim keeps source provenance,
 * honors already-told line kinds, and reports explicit done/ask claims when
 * no new line remains. It never mutates the snapshot or performs world lookup.
 */
final class ReflectionLineEngine
{
    public const FORMAT = 'ithink-reflection-lines/1';

    private array $concepts = [];
    private array $relations = [];
    private array $essence = [];
    private array $generaMap = [];
    private array $events = [];
    private array $causal = [];
    private array $decompositionSteps = [];
    private array $weaknesses = [];
    private array $laws = [];
    private array $constants = [];
    private array $measures = [];
    private array $places = [];
    private array $relationOrder = [];
    private string $selfConcept = 'self:agent';

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? 'reflect';
        if (!is_string($operation) || !in_array($operation, ['reflect', 'line'], true)) {
            throw new InvalidArgumentException('operation must be reflect or line.');
        }
        $topic = $input['topic'] ?? null;
        if (!is_string($topic) || trim($topic) === '') {
            throw new InvalidArgumentException('topic must be a non-empty string.');
        }
        $ring = $input['ring'] ?? 2;
        $times = $input['times'] ?? 0;
        if (!is_int($ring) || $ring < 0) {
            throw new InvalidArgumentException('ring must be a non-negative integer.');
        }
        if (!is_int($times) || $times < 0) {
            throw new InvalidArgumentException('times must be a non-negative integer.');
        }
        $this->loadSnapshot($input);

        if ($operation === 'line') {
            $line = $input['line'] ?? null;
            if (!is_string($line) || trim($line) === '') {
                throw new InvalidArgumentException('line must be a non-empty string for line operation.');
            }
            $claim = $this->line($line, $topic, $ring, $times);
            return [
                'format' => self::FORMAT,
                'operation' => 'line',
                'result' => ['claim' => $claim],
                'world_lookup_performed' => false,
                'truth_verified' => false,
                'input_mutated' => false,
            ];
        }

        $order = $input['order'] ?? null;
        if (!is_array($order) || !array_is_list($order)) {
            throw new InvalidArgumentException('order must be a list of line names.');
        }
        foreach ($order as $index => $line) {
            if (!is_string($line) || trim($line) === '') {
                throw new InvalidArgumentException('order[' . $index . '] must be a non-empty string.');
            }
        }
        $told = $input['told'] ?? [];
        if (!is_array($told) || !array_is_list($told)) {
            throw new InvalidArgumentException('told must be a list.');
        }
        foreach ($told as $index => $item) {
            if (!is_string($item)) {
                throw new InvalidArgumentException('told[' . $index . '] must be a string.');
            }
        }
        $lines = $input['lines'] ?? 1;
        if (!is_int($lines) || $lines < 0) {
            throw new InvalidArgumentException('lines must be a non-negative integer.');
        }

        if (!isset($this->concepts[$topic])) {
            return [
                'format' => self::FORMAT,
                'operation' => 'reflect',
                'result' => ['claims' => [], 'used_lines' => [], 'topic_known' => false],
                'world_lookup_performed' => false,
                'truth_verified' => false,
                'input_mutated' => false,
            ];
        }
        $claims = [];
        $used = [];
        foreach ($order as $line) {
            if (count($claims) >= $lines) {
                break;
            }
            if (in_array('reflect_' . $line, $told, true)) {
                continue;
            }
            $claim = $this->line($line, $topic, $ring, $times);
            if ($claim === null) {
                continue;
            }
            $claim['values']['line'] = 'reflect_' . $line;
            $claims[] = $claim;
            $used[] = $line;
        }
        if ($claims === []) {
            $claims[] = self::claim('reflect_done', ['theme' => $topic], [], 'known');
        } else {
            $claims[] = self::claim('reflect_ask', ['theme' => $topic], [], 'known');
        }
        return [
            'format' => self::FORMAT,
            'operation' => 'reflect',
            'result' => [
                'claims' => $claims,
                'used_lines' => $used,
                'topic_known' => true,
                'trace' => $used === [] ? 'новых линий мысли нет' : 'линии: ' . implode(', ', $used),
            ],
            'world_lookup_performed' => false,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $input
     */
    private function loadSnapshot(array $input): void
    {
        $concepts = $input['concepts'] ?? null;
        if (!is_array($concepts)) {
            throw new InvalidArgumentException('concepts must be a map.');
        }
        $this->concepts = [];
        foreach ($concepts as $id => $concept) {
            if (!is_string($id) || trim($id) === '' || !is_array($concept)) {
                throw new InvalidArgumentException('concepts must map ids to arrays.');
            }
            $head = $concept['head'] ?? '';
            $mods = $concept['mods'] ?? '';
            if (!is_string($head) || !is_string($mods)) {
                throw new InvalidArgumentException('concept head and mods must be strings.');
            }
            $this->concepts[$id] = ['head' => $head, 'mods' => $mods];
        }

        $relations = $input['relations'] ?? [];
        if (!is_array($relations) || !array_is_list($relations)) {
            throw new InvalidArgumentException('relations must be a list.');
        }
        $this->relations = [];
        foreach ($relations as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('relations[' . $index . '] must be an array.');
            }
            $subj = $row['subj'] ?? null;
            $rel = $row['rel'] ?? null;
            $obj = $row['obj'] ?? null;
            if (!is_string($subj) || trim($subj) === '' || !is_string($rel) || trim($rel) === ''
                || !is_string($obj) || trim($obj) === '') {
                throw new InvalidArgumentException('relations[' . $index . '] requires non-empty subj, rel and obj.');
            }
            $n = $row['n'] ?? $index;
            if (!is_int($n)) {
                throw new InvalidArgumentException('relations[' . $index . '].n must be an integer.');
            }
            $qty = $row['qty'] ?? null;
            if ($qty !== null && !is_int($qty) && !is_float($qty) && !is_string($qty)) {
                throw new InvalidArgumentException('relations[' . $index . '].qty must be scalar or null.');
            }
            $this->relations[] = ['subj' => $subj, 'rel' => $rel, 'obj' => $obj, 'n' => $n, 'qty' => $qty, '_i' => $index];
        }

        $essence = $input['essence'] ?? [];
        if (!is_array($essence) || !array_is_list($essence)) {
            throw new InvalidArgumentException('essence must be a list.');
        }
        $this->essence = [];
        foreach ($essence as $index => $row) {
            if (!is_array($row) || !is_string($row['concept'] ?? null) || trim($row['concept']) === ''
                || !is_string($row['kind'] ?? null) || trim($row['kind']) === ''
                || !is_string($row['note'] ?? null) || !is_int($row['n'] ?? null)) {
                throw new InvalidArgumentException('essence[' . $index . '] requires concept, kind, note and integer n.');
            }
            $this->essence[] = [
                'concept' => $row['concept'],
                'kind' => $row['kind'],
                'note' => $row['note'],
                'n' => $row['n'],
                '_i' => $index,
            ];
        }
        usort($this->essence, static fn (array $a, array $b): int => $a['n'] <=> $b['n'] ?: $a['_i'] <=> $b['_i']);

        $this->generaMap = [];
        $genera = $input['genera'] ?? [];
        if (!is_array($genera)) {
            throw new InvalidArgumentException('genera must be a map.');
        }
        foreach ($genera as $concept => $parents) {
            if (!is_string($concept) || trim($concept) === '' || !is_array($parents) || !array_is_list($parents)) {
                throw new InvalidArgumentException('genera must map concepts to parent lists.');
            }
            $this->generaMap[$concept] = [];
            foreach ($parents as $parent) {
                if (!is_string($parent) || trim($parent) === '') {
                    throw new InvalidArgumentException('genera parents must be non-empty strings.');
                }
                $this->generaMap[$concept][] = $parent;
            }
        }

        $this->events = [];
        $events = $input['events'] ?? [];
        if (!is_array($events) || !array_is_list($events)) {
            throw new InvalidArgumentException('events must be a list.');
        }
        foreach ($events as $index => $row) {
            if (!is_array($row) || !is_string($row['id'] ?? null) || trim($row['id']) === ''
                || !is_string($row['subj'] ?? null)) {
                throw new InvalidArgumentException('events[' . $index . '] requires id and subj strings.');
            }
            $this->events[] = ['id' => $row['id'], 'subj' => $row['subj']];
        }

        $this->causal = [];
        $causal = $input['causal'] ?? [];
        if (!is_array($causal) || !array_is_list($causal)) {
            throw new InvalidArgumentException('causal must be a list.');
        }
        foreach ($causal as $index => $row) {
            if (!is_array($row) || !is_string($row['cause'] ?? null) || trim($row['cause']) === ''
                || !is_string($row['effect'] ?? null) || trim($row['effect']) === '') {
                throw new InvalidArgumentException('causal[' . $index . '] requires cause and effect strings.');
            }
            $this->causal[] = ['cause' => $row['cause'], 'effect' => $row['effect']];
        }

        $this->decompositionSteps = [];
        $steps = $input['decomposition_steps'] ?? [];
        if (!is_array($steps) || !array_is_list($steps)) {
            throw new InvalidArgumentException('decomposition_steps must be a list.');
        }
        foreach ($steps as $index => $step) {
            if (!is_array($step) || !is_string($step['rel'] ?? null)
                || !is_array($step['items'] ?? null) || !array_is_list($step['items'])) {
                throw new InvalidArgumentException('decomposition_steps[' . $index . '] requires rel and items list.');
            }
            $items = [];
            foreach ($step['items'] as $item) {
                if (!is_string($item) || trim($item) === '') {
                    throw new InvalidArgumentException('decomposition step items must be non-empty strings.');
                }
                $items[] = $item;
            }
            $qty = $step['qty'] ?? [];
            if (!is_array($qty)) {
                throw new InvalidArgumentException('decomposition step qty must be an array.');
            }
            $this->decompositionSteps[] = ['rel' => $step['rel'], 'items' => $items, 'qty' => $qty];
        }

        $this->weaknesses = [];
        $weaknesses = $input['weaknesses'] ?? [];
        if (!is_array($weaknesses) || !array_is_list($weaknesses)) {
            throw new InvalidArgumentException('weaknesses must be a list.');
        }
        foreach ($weaknesses as $index => $row) {
            if (!is_array($row) || !is_string($row['where'] ?? null) || !is_string($row['owner'] ?? null)
                || !is_bool($row['genus'] ?? null) || !is_string($row['part'] ?? null)
                || !is_string($row['failure'] ?? null) || !is_string($row['note'] ?? null)
                || !is_string($row['addr'] ?? null)) {
                throw new InvalidArgumentException('weaknesses[' . $index . '] requires where, owner, genus, part, failure, note and addr.');
            }
            $this->weaknesses[] = [
                'where' => $row['where'], 'owner' => $row['owner'], 'genus' => $row['genus'],
                'part' => $row['part'], 'failure' => $row['failure'], 'note' => $row['note'], 'addr' => $row['addr'],
            ];
        }

        $this->laws = [];
        $laws = $input['laws'] ?? [];
        if (!is_array($laws) || !array_is_list($laws)) {
            throw new InvalidArgumentException('laws must be a list.');
        }
        foreach ($laws as $index => $law) {
            if (!is_array($law) || !is_string($law['id'] ?? null) || trim($law['id']) === ''
                || !is_string($law['name'] ?? null) || !is_string($law['note'] ?? null)
                || !is_array($law['terms'] ?? null) || !array_is_list($law['terms'])) {
                throw new InvalidArgumentException('laws[' . $index . '] requires id, name, note and terms list.');
            }
            $terms = [];
            foreach ($law['terms'] as $term) {
                if (!is_string($term) || trim($term) === '') {
                    throw new InvalidArgumentException('law terms must be non-empty strings.');
                }
                $terms[] = $term;
            }
            $this->laws[] = ['id' => $law['id'], 'name' => $law['name'], 'note' => $law['note'], 'terms' => $terms];
        }
        $this->constants = $this->stringList($input['constants'] ?? [], 'constants');

        $this->measures = [];
        $measures = $input['measures'] ?? [];
        if (!is_array($measures) || !array_is_list($measures)) {
            throw new InvalidArgumentException('measures must be a list.');
        }
        foreach ($measures as $index => $row) {
            if (!is_array($row) || !is_string($row['concept'] ?? null) || trim($row['concept']) === ''
                || !is_string($row['param'] ?? null) || trim($row['param']) === ''
                || !is_string($row['title'] ?? null) || !is_string($row['unit'] ?? null)
                || !is_int($row['num'] ?? null) || !is_int($row['den'] ?? null) || $row['den'] === 0) {
                throw new InvalidArgumentException('measures[' . $index . '] requires concept, param, title, unit and non-zero integer num/den.');
            }
            $this->measures[] = [
                'concept' => $row['concept'], 'param' => $row['param'], 'title' => $row['title'],
                'unit' => $row['unit'], 'num' => $row['num'], 'den' => $row['den'], '_i' => $index,
            ];
        }
        usort($this->measures, static fn (array $a, array $b): int => strcmp($a['concept'], $b['concept'])
            ?: strcmp($a['param'], $b['param']) ?: $a['_i'] <=> $b['_i']);

        $this->places = [];
        $places = $input['place'] ?? [];
        if (!is_array($places)) {
            throw new InvalidArgumentException('place must be a map.');
        }
        foreach ($places as $concept => $place) {
            if (!is_string($concept) || trim($concept) === '' || !is_array($place)) {
                throw new InvalidArgumentException('place must map concepts to arrays.');
            }
            $this->places[$concept] = $place;
        }

        $this->relationOrder = [];
        $order = $input['relation_order'] ?? null;
        if ($order !== null) {
            if (!is_array($order)) {
                throw new InvalidArgumentException('relation_order must be a map.');
            }
            foreach ($order as $rel => $rank) {
                if (!is_string($rel) || trim($rel) === '' || !is_int($rank)) {
                    throw new InvalidArgumentException('relation_order must map relations to integers.');
                }
                $this->relationOrder[$rel] = $rank;
            }
        } else {
            $next = 0;
            foreach ($this->relations as $row) {
                if (!isset($this->relationOrder[$row['rel']])) {
                    $this->relationOrder[$row['rel']] = $next++;
                }
            }
        }

        $self = $input['self_concept'] ?? 'self:agent';
        if (!is_string($self) || trim($self) === '') {
            throw new InvalidArgumentException('self_concept must be a non-empty string.');
        }
        $this->selfConcept = $self;
    }

    /** @return array<string,mixed>|null */
    private function line(string $line, string $topic, int $ring, int $times): ?array
    {
        return match ($line) {
            'essence' => $this->essenceLine($topic),
            'needs' => $this->relationLine('needs', $topic),
            'gives' => $this->givesLine($topic),
            'opposite' => $this->relationLine('opposite', $topic),
            'cause' => $this->causeLine($topic),
            'structure' => $this->structureLine($topic),
            'weak' => $this->weakLine($topic),
            'law' => $this->lawLine($topic),
            'example' => $this->exampleLine($topic),
            'cycle' => $this->cycleLine($topic),
            'place' => $this->placeLine($topic),
            'analogy' => $this->analogyLine($topic, $ring),
            'value' => $this->valueLine($topic, $ring),
            'thought' => $this->thoughtLine($topic, $times),
            default => null,
        };
    }

    /** @return array<string,mixed>|null */
    private function essenceLine(string $topic): ?array
    {
        $rows = [];
        foreach ($this->essence as $row) {
            if ($row['concept'] === $topic) {
                $rows[] = $row;
            }
        }
        foreach (array_slice($this->genera($topic), 0, 2) as $genus) {
            foreach ($this->essence as $row) {
                if ($row['concept'] === $genus && $row['kind'] === 'essential') {
                    $rows[] = $row;
                }
            }
        }
        foreach ($rows as $row) {
            if ($row['kind'] !== 'essential') {
                continue;
            }
            if ($row['concept'] === $topic) {
                return self::claim('reflect_essence', ['theme' => $topic], ['note' => $row['note']], 'known', ["source_essence:{$topic}#{$row['n']}"]);
            }
            return self::claim(
                'reflect_essence_genus',
                ['theme' => $topic, 'genus' => $row['concept']],
                ['note' => $row['note']],
                'derived',
                ["source_relation:{$topic}|is_a|{$row['concept']}", "source_essence:{$row['concept']}#{$row['n']}"]
            );
        }
        return null;
    }

    /** @return array<string,mixed>|null */
    private function relationLine(string $line, string $topic): ?array
    {
        $rel = $line === 'needs' ? 'needs' : 'opposite_of';
        $items = $this->objects($topic, $rel);
        if ($items === []) {
            return null;
        }
        $top = array_slice($items, 0, 3);
        return self::claim(
            'reflect_' . $line,
            ['theme' => $topic, 'items' => $top],
            [],
            'known',
            array_map(static fn (string $o): string => "source_relation:{$topic}|{$rel}|{$o}", $top)
        );
    }

    /** @return array<string,mixed>|null */
    private function givesLine(string $topic): ?array
    {
        $items = $this->objects($topic, 'gives');
        if ($items === []) {
            $acts = $this->objects($topic, 'used_for');
            return $acts === [] ? null : self::claim('reflect_use', ['theme' => $topic, 'items' => array_slice($acts, 0, 3)], [], 'known');
        }
        $top = array_slice($items, 0, 3);
        return self::claim(
            'reflect_gives',
            ['theme' => $topic, 'items' => $top],
            [],
            'known',
            array_map(static fn (string $o): string => "source_relation:{$topic}|gives|{$o}", $top)
        );
    }

    /** @return array<string,mixed>|null */
    private function causeLine(string $topic): ?array
    {
        foreach ($this->events as $event) {
            if ($event['subj'] !== $topic) {
                continue;
            }
            $causes = [];
            foreach ($this->causal as $row) {
                if ($row['effect'] === $event['id']) {
                    $causes[] = $row['cause'];
                }
            }
            if ($causes !== []) {
                return self::claim(
                    'whence',
                    ['theme' => $topic],
                    [
                        'effect' => ['ev' => $event['id'], 'theme' => $topic, 'tense' => 'pres'],
                        'causes' => array_map(static fn (string $c): array => ['ev' => $c, 'theme' => null, 'tense' => 'pres'], array_slice($causes, 0, 2)),
                    ],
                    'known',
                    array_map(static fn (string $c): string => "source_causal:{$c}|{$event['id']}", $causes)
                );
            }
            $effects = [];
            foreach ($this->causal as $row) {
                if ($row['cause'] === $event['id']) {
                    $effects[] = $row['effect'];
                }
            }
            if ($effects !== []) {
                return self::claim(
                    'effects',
                    ['theme' => $topic],
                    [
                        'cause' => ['ev' => $event['id'], 'theme' => $topic, 'tense' => 'pres'],
                        'effects' => array_map(static fn (string $x): array => ['ev' => $x, 'theme' => null, 'tense' => 'pres', 'inv' => true], array_slice($effects, 0, 2)),
                    ],
                    'known'
                );
            }
        }
        return null;
    }

    /** @return array<string,mixed>|null */
    private function structureLine(string $topic): ?array
    {
        $step = $this->decompositionSteps[0] ?? null;
        if ($step === null || $step['rel'] === 'made_of_any') {
            return null;
        }
        $qty = [];
        if (array_is_list($step['qty'])) {
            foreach ($step['items'] as $index => $item) {
                $value = $step['qty'][$index] ?? null;
                $qty[$item] = $value ?? 1;
            }
        } else {
            foreach ($step['items'] as $item) {
                $qty[$item] = $step['qty'][$item] ?? 1;
            }
        }
        return self::claim(
            'decomp_step',
            ['theme' => $topic, 'wholes' => [$topic], 'items' => $step['items']],
            ['qty' => $qty],
            'known',
            array_map(static fn (string $item): string => "source_relation:{$topic}|{$step['rel']}|{$item}", $step['items'])
        );
    }

    /** @return array<string,mixed>|null */
    private function weakLine(string $topic): ?array
    {
        $w = $this->weaknesses[0] ?? null;
        if ($w === null) {
            return null;
        }
        $qty = null;
        foreach ($this->relations as $row) {
            if ($row['subj'] === $w['owner'] && $row['rel'] === 'has_part' && $row['obj'] === $w['part']) {
                $qty = $row['qty'];
            }
        }
        $count = (($qty ?? 1) > 1 ? 2 : 1);
        return self::claim(
            $w['genus'] && $w['part'] === '' ? 'weak_genus' : 'weak_main',
            ['theme' => $topic, 'where' => $w['where'], 'failure' => $w['failure']],
            ['note' => $w['note'], 'count' => [$count, 1]],
            'known',
            [$w['addr']]
        );
    }

    /** @return array<string,mixed>|null */
    private function lawLine(string $topic): ?array
    {
        $candidates = [];
        foreach ($this->laws as $law) {
            foreach ($law['terms'] as $position => $term) {
                if ($term === $topic) {
                    $candidates[] = ['term_n' => $position, 'law_id' => $law['id'], 'law' => $law];
                    break;
                }
            }
        }
        if ($candidates === []) {
            return null;
        }
        usort($candidates, static fn (array $a, array $b): int => $a['term_n'] <=> $b['term_n'] ?: strcmp($a['law_id'], $b['law_id']));
        $law = null;
        foreach ($candidates as $candidate) {
            $hasConstant = false;
            foreach ($candidate['law']['terms'] as $term) {
                if (in_array($term, $this->constants, true)) {
                    $hasConstant = true;
                    break;
                }
            }
            if (!$hasConstant) {
                $law = $candidate['law'];
                break;
            }
        }
        $law ??= $candidates[0]['law'];
        $others = array_values(array_filter($law['terms'], static fn (string $t): bool => $t !== $topic));
        return self::claim(
            'reflect_law',
            ['theme' => $topic, 'items' => $others],
            ['note' => $law['note'], 'name' => $law['name']],
            'known',
            ["source_law:{$law['id']}"]
        );
    }

    /** @return array<string,mixed>|null */
    private function exampleLine(string $topic): ?array
    {
        $head = $this->concepts[$topic]['head'] ?? '';
        $examples = [];
        foreach ($this->measures as $measure) {
            $words = preg_split('/\s+/u', mb_strtolower(trim($measure['title']))) ?: [];
            $owner = $this->concepts[$measure['concept']]['head'] ?? '';
            $ownStem = mb_substr(mb_strtolower($owner), 0, max(3, mb_strlen($owner) - 1));
            $ownerInTitle = array_filter($words, static fn (string $w): bool => $owner !== '' && str_starts_with($w, $ownStem));
            if (($words[0] ?? '') !== $head || count($words) > 2 || $owner === '' || $ownerInTitle !== []) {
                continue;
            }
            $mods = trim($this->concepts[$measure['concept']]['mods'] ?? '');
            $measure['_plain'] = $mods === '' ? 0 : 1;
            $examples[] = $measure;
        }
        usort($examples, static fn (array $a, array $b): int => $a['_plain'] <=> $b['_plain']);
        $byOwner = [];
        foreach ($examples as $measure) {
            if (!isset($byOwner[$measure['concept']])) {
                $byOwner[$measure['concept']] = $measure;
            }
        }
        $examples = array_slice(array_values($byOwner), 0, 2);
        if (count($examples) < 2) {
            return null;
        }
        return self::claim(
            'reflect_example',
            ['a' => $examples[0]['concept'], 'b' => $examples[1]['concept']],
            [
                'title_a' => $examples[0]['title'],
                'va' => self::measureText($examples[0]['num'], $examples[0]['den']),
                'ua' => $examples[0]['unit'],
                'title_b' => $examples[1]['title'],
                'vb' => self::measureText($examples[1]['num'], $examples[1]['den']),
                'ub' => $examples[1]['unit'],
            ],
            'known',
            [
                "source_measure:{$examples[0]['concept']}|{$examples[0]['param']}",
                "source_measure:{$examples[1]['concept']}|{$examples[1]['param']}",
            ]
        );
    }

    /** @return array<string,mixed>|null */
    private function cycleLine(string $topic): ?array
    {
        $next = null;
        foreach ($this->relations as $row) {
            if ($row['subj'] === $topic && $row['rel'] === 'next') {
                $next = $row['obj'];
                break;
            }
        }
        $previousRows = [];
        foreach ($this->relations as $row) {
            if ($row['rel'] === 'next' && $row['obj'] === $topic) {
                $previousRows[] = $row;
            }
        }
        usort($previousRows, static fn (array $a, array $b): int => $a['n'] <=> $b['n'] ?: strcmp($a['subj'], $b['subj']));
        $prev = $previousRows[0]['subj'] ?? null;
        if ($next === null && $prev === null) {
            return null;
        }
        return self::claim(
            $next !== null ? 'reflect_cycle' : 'reflect_cycle_prev',
            ['theme' => $topic, 'next' => $next, 'prev' => $prev],
            [],
            'known'
        );
    }

    /** @return array<string,mixed>|null */
    private function placeLine(string $topic): ?array
    {
        $place = $this->places[$topic] ?? null;
        if ($place === null) {
            return null;
        }
        $sphere = null;
        if (isset($place['spheres']) && is_array($place['spheres'])) {
            $sphere = $place['spheres'][0] ?? null;
        } elseif (isset($place['sphere'])) {
            $sphere = $place['sphere'];
        }
        if (!is_string($sphere) || $sphere === '' || $sphere === 'obj:world') {
            return null;
        }
        return self::claim('world_place_pn', ['theme' => $topic, 'sphere' => $sphere, 'root' => 'obj:world'], [], 'known');
    }

    /** @return array<string,mixed>|null */
    private function analogyLine(string $topic, int $ring): ?array
    {
        $rings = $this->rings();
        $skip = array_merge($this->objects($topic, 'opposite_of'), $this->genera($topic));
        $analogy = $rings->analogy($topic, ['needs', 'gives'], $skip, $ring);
        if ($analogy === null) {
            return null;
        }
        return self::claim(
            'reflect_analogy',
            ['theme' => $topic, 'other' => $analogy[0], 'items' => array_slice($analogy[1], 0, 2)],
            [],
            'derived'
        );
    }

    /** @return array<string,mixed>|null */
    private function valueLine(string $topic, int $ring): ?array
    {
        $mine = $this->objects($this->selfConcept, 'values');
        $rings = $this->rings();
        $hit = $rings->nearest($topic, static fn (string $c): bool => in_array($c, $mine, true), $ring);
        if ($hit === null) {
            return null;
        }
        return self::claim(
            'reflect_value',
            ['theme' => $topic, 'value' => $hit[0]],
            ['path' => $hit[1]],
            'derived',
            ['rings:' . implode('>', $hit[1])]
        );
    }

    /** @return array<string,mixed>|null */
    private function thoughtLine(string $topic, int $times): ?array
    {
        $thoughts = array_values(array_filter(
            $this->essence,
            static fn (array $row): bool => $row['kind'] === 'thought' && $row['concept'] === $topic
        ));
        if ($thoughts === []) {
            return null;
        }
        $row = $thoughts[$times % count($thoughts)];
        return self::claim(
            'reflect_thought',
            ['theme' => $topic],
            ['note' => $row['note']],
            'known',
            ["source_essence:{$topic}#{$row['n']}"]
        );
    }

    private function rings(): KnowledgeGraphRingTraversal
    {
        $edges = [];
        foreach ($this->relations as $index => $row) {
            $edges[] = ['from' => $row['subj'], 'to' => $row['obj'], 'relation' => $row['rel'], 'order' => $index];
        }
        return new KnowledgeGraphRingTraversal($edges, $this->relationOrder);
    }

    /** @return list<string> */
    private function objects(string $subj, string $rel): array
    {
        $out = [];
        foreach ($this->relations as $row) {
            if ($row['subj'] === $subj && $row['rel'] === $rel) {
                $out[] = $row['obj'];
            }
        }
        return $out;
    }

    /** @return list<string> */
    private function genera(string $topic): array
    {
        if (isset($this->generaMap[$topic])) {
            return $this->generaMap[$topic];
        }
        return $this->objects($topic, 'is_a');
    }

    /** @return list<string> */
    private function stringList(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        $out = [];
        foreach ($value as $index => $item) {
            if (!is_string($item) || trim($item) === '') {
                throw new InvalidArgumentException($field . '[' . $index . '] must be a non-empty string.');
            }
            $out[] = $item;
        }
        return $out;
    }

    /** @return array{kind:string,roles:array<string,mixed>,values:array<string,mixed>,status:string,proof:list<string>} */
    private static function claim(string $kind, array $roles, array $values, string $status, array $proof = []): array
    {
        return ['kind' => $kind, 'roles' => $roles, 'values' => $values, 'status' => $status, 'proof' => $proof];
    }

    public static function measureText(int $num, int $den): string
    {
        if ($den === 0) {
            throw new InvalidArgumentException('measure denominator cannot be zero.');
        }
        if ($den === 1) {
            return (string) $num;
        }
        if ($num === PHP_INT_MIN || $den === PHP_INT_MIN) {
            return $num . '/' . $den;
        }
        $neg = ($num < 0) !== ($den < 0);
        $num = abs($num);
        $den = abs($den);
        $int = intdiv($num, $den);
        $rest = $num % $den;
        $d = $den;
        foreach ([2, 5] as $p) {
            while ($d % $p === 0) {
                $d = intdiv($d, $p);
            }
        }
        if ($d !== 1) {
            return ($neg ? '−' : '') . $num . '/' . $den;
        }
        $digits = '';
        for ($i = 0; $rest !== 0 && $i < 30; $i++) {
            if ($rest > intdiv(PHP_INT_MAX, 10)) {
                return ($neg ? '−' : '') . $num . '/' . $den;
            }
            $rest *= 10;
            $digits .= intdiv($rest, $den);
            $rest %= $den;
        }
        if ($rest !== 0) {
            return ($neg ? '−' : '') . $num . '/' . $den;
        }
        return ($neg ? '−' : '') . $int . ($digits !== '' ? ',' . $digits : '');
    }
}
