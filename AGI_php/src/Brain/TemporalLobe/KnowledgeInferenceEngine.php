<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\TemporalLobe;

use InvalidArgumentException;

/**
 * Pure rule-based inference over explicit properties/links and law matching
 * for ideas. Derived properties preserve rule and source provenance; disputed
 * attributes never produce inference. Idea matching reports known/new status
 * and same_as links without modifying long-term memory.
 */
final class KnowledgeInferenceEngine
{
    public const FORMAT = 'ithink-knowledge-inference/1';

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $operation = $input['operation'] ?? 'infer';
        if (!is_string($operation) || !in_array($operation, ['infer', 'match_laws'], true)) {
            throw new InvalidArgumentException('operation must be infer or match_laws.');
        }
        $result = $operation === 'infer' ? $this->infer($input) : $this->matchLaws($input);
        return ['operation' => $operation, 'result' => $result, 'input_mutated' => false];
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function infer(array $input): array
    {
        $derivedSource = $input['derived_source'] ?? 'infer';
        if (!is_string($derivedSource) || trim($derivedSource) === '') {
            throw new InvalidArgumentException('derived_source must be a non-empty string.');
        }
        $rules = $this->validateRules($input['rules'] ?? []);
        $props = $this->validateProps($input['props'] ?? []);
        $links = $this->validateLinks($input['links'] ?? []);
        $sorts = $this->validateSorts($input['sorts'] ?? []);
        $disputed = [];
        $conflicts = $input['conflicts'] ?? [];
        if (!is_array($conflicts) || !array_is_list($conflicts)) {
            throw new InvalidArgumentException('conflicts must be a list.');
        }
        foreach ($conflicts as $index => $conflict) {
            if (!is_array($conflict)) {
                throw new InvalidArgumentException('Conflict at index ' . $index . ' must be an array.');
            }
            if (($conflict['kind'] ?? null) === 'prop' && is_string($conflict['subject'] ?? null) && is_string($conflict['attr'] ?? null)) {
                $disputed[$conflict['subject']][$conflict['attr']] = true;
            }
        }

        $derived = [];
        $rulesApplied = 0;
        foreach ($rules as $rule) {
            $cond = $this->pairs($rule['cond']);
            $make = $this->pairs($rule['make']);
            if (!isset($make['attr']) || $make['attr'] === '') {
                throw new InvalidArgumentException('Inference rule ' . $rule['id'] . ' requires make attr.');
            }
            $need = array_values(array_filter(explode(',', (string) ($cond['has'] ?? ''))));
            if (isset($cond['link'])) {
                $rels = explode('|', (string) $cond['link']);
                $entities = [];
                foreach ($links as $link) {
                    if (in_array($link['rel'], $rels, true) && !in_array($link['a'], $entities, true)) {
                        $entities[] = $link['a'];
                    }
                }
                sort($entities, SORT_STRING);
            } else {
                $targetAttr = $need[0] ?? '';
                $entities = [];
                foreach ($props as $prop) {
                    if ($prop['attr'] === $targetAttr && $prop['source'] !== $derivedSource && !in_array($prop['entity'], $entities, true)) {
                        $entities[] = $prop['entity'];
                    }
                }
                sort($entities, SORT_STRING);
            }
            foreach ($entities as $entity) {
                $have = [];
                foreach ($props as $prop) {
                    if ($prop['entity'] === $entity && $prop['y_from'] !== null && $prop['source'] !== $derivedSource) {
                        $have[$prop['attr']] = (int) $prop['y_from'];
                    }
                }
                $skip = false;
                foreach ($need as $attr) {
                    if (!isset($have[$attr]) || isset($disputed[$entity][$attr])) {
                        $skip = true;
                        break;
                    }
                }
                if ($skip) {
                    continue;
                }
                $calc = (string) ($make['calc'] ?? '');
                foreach ($this->calc($calc, $entity, $have, $cond, $links, $sorts) as [$value, $ref, $from, $to]) {
                    $derived[] = [
                        'entity' => $entity,
                        'attr' => $make['attr'],
                        'value' => $value,
                        'ref' => $ref,
                        'y_from' => $from,
                        'y_to' => $to,
                        'fact' => -1,
                        'rule' => $rule['id'],
                        'source' => $derivedSource,
                    ];
                }
            }
            $rulesApplied++;
        }
        return [
            'format' => self::FORMAT,
            'derived' => $derived,
            'derived_count' => count($derived),
            'rules_applied' => $rulesApplied,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,int> $have
     * @param array<string,string> $cond
     * @param list<array{a:string,rel:string,b:string}> $links
     * @param list<array{item:string,axis:string,value:string}> $sorts
     * @return list<array{0:string,1:string,2:?int,3:?int}>
     */
    private function calc(string $calc, string $entity, array $have, array $cond, array $links, array $sorts): array
    {
        if ($calc === 'span') {
            [$born, $died] = [$have['born'], $have['died']];
            if ($died < $born) {
                return [];
            }
            return [[(string) ($died - $born - ($born < 0 && $died > 0 ? 1 : 0)), '', $born, $died]];
        }
        if ($calc === 'century') {
            [$from, $to] = ClaimConsistencyAnalyzer::centurySpan($have['born']);
            return [[(string) ClaimConsistencyAnalyzer::century($have['born']), '', $from, $to]];
        }
        if ($calc === 'domain') {
            $rels = explode('|', (string) ($cond['link'] ?? ''));
            $matched = [];
            foreach ($links as $link) {
                if ($link['a'] !== $entity || !in_array($link['rel'], $rels, true)) {
                    continue;
                }
                foreach ($sorts as $sort) {
                    if ($sort['item'] === $link['b'] && $sort['axis'] === 'domain') {
                        $matched[] = ['value' => $sort['value'], 'b' => $link['b']];
                    }
                }
            }
            usort($matched, static function (array $a, array $b): int {
                $byValue = strcmp($a['value'], $b['value']);
                return $byValue !== 0 ? $byValue : strcmp($a['b'], $b['b']);
            });
            $out = [];
            foreach ($matched as $row) {
                if (!isset($out[$row['value']])) {
                    $out[$row['value']] = [$row['value'], $row['b'], null, null];
                }
            }
            return array_values($out);
        }
        return [];
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private function matchLaws(array $input): array
    {
        $derivedSource = $input['derived_source'] ?? 'infer';
        if (!is_string($derivedSource) || trim($derivedSource) === '') {
            throw new InvalidArgumentException('derived_source must be a non-empty string.');
        }
        $rules = $input['rules'] ?? [];
        if (!is_array($rules)) {
            throw new InvalidArgumentException('rules must be a map of make key to rule id.');
        }
        foreach ($rules as $key => $value) {
            if (!is_string($key) || !is_string($value) || trim($value) === '') {
                throw new InvalidArgumentException('rules must map non-empty strings to rule ids.');
            }
        }
        $rawLaws = $input['laws'] ?? [];
        if (!is_array($rawLaws) || !array_is_list($rawLaws)) {
            throw new InvalidArgumentException('laws must be a list.');
        }
        $laws = [];
        foreach ($rawLaws as $index => $law) {
            if (!is_array($law)) {
                throw new InvalidArgumentException('Law at index ' . $index . ' must be an array.');
            }
            $id = $law['id'] ?? null;
            $name = $law['name'] ?? null;
            $note = $law['note'] ?? '';
            if (!is_string($id) || trim($id) === '' || !is_string($name) || !is_string($note)) {
                throw new InvalidArgumentException('Law at index ' . $index . ' requires string id, name and note.');
            }
            $nameKey = implode(' ', self::wordsOf($name));
            if (!isset($laws[$nameKey])) {
                $laws[$nameKey] = ['id' => $id, 'name' => $nameKey, 'stems' => []];
            }
            foreach (self::wordsOf($name . ' ' . $note) as $word) {
                $laws[$nameKey]['stems'][self::stem($word)] = true;
            }
        }
        $rawIdeas = $input['ideas'] ?? [];
        if (!is_array($rawIdeas) || !array_is_list($rawIdeas)) {
            throw new InvalidArgumentException('ideas must be a list.');
        }
        $links = [];
        $sorts = [];
        $known = 0;
        foreach ($rawIdeas as $index => $idea) {
            if (!is_array($idea)) {
                throw new InvalidArgumentException('Idea at index ' . $index . ' must be an array.');
            }
            $id = $idea['id'] ?? null;
            $label = $idea['label'] ?? null;
            if (!is_string($id) || trim($id) === '' || !is_string($label)) {
                throw new InvalidArgumentException('Idea at index ' . $index . ' requires string id and label.');
            }
            $scope = $idea['scope'] ?? null;
            if ($scope !== null && !is_string($scope)) {
                throw new InvalidArgumentException('Idea scope must be a string or null at index ' . $index . '.');
            }
            $genusLabels = $idea['genus_labels'] ?? [];
            $authorLabels = $idea['authors'] ?? [];
            if (!is_array($genusLabels) || !array_is_list($genusLabels) || !is_array($authorLabels) || !array_is_list($authorLabels)) {
                throw new InvalidArgumentException('Idea genus_labels and authors must be lists at index ' . $index . '.');
            }
            foreach (array_merge($genusLabels, $authorLabels) as $labelItem) {
                if (!is_string($labelItem) || trim($labelItem) === '') {
                    throw new InvalidArgumentException('Idea labels must be non-empty strings at index ' . $index . '.');
                }
            }
            if ($scope === 'concept') {
                $sorts[] = [
                    'item' => $id,
                    'axis' => 'world',
                    'value' => 'known',
                    'basis' => $id,
                    'rule' => 'world.concept',
                    'source' => $derivedSource,
                ];
                continue;
            }
            $words = self::wordsOf($label);
            $genusStems = [];
            foreach ($genusLabels as $genusLabel) {
                foreach (self::wordsOf($genusLabel) as $word) {
                    $genusStems[self::stem($word)] = true;
                }
            }
            $terms = [];
            foreach ($words as $word) {
                $stem = self::stem($word);
                if (!isset($genusStems[$stem])) {
                    $terms[] = $stem;
                }
            }
            $authors = [];
            foreach ($authorLabels as $authorLabel) {
                $authorWords = self::wordsOf($authorLabel);
                if ($authorWords !== []) {
                    $authors[] = self::stem((string) end($authorWords));
                }
            }
            $nameKey = implode(' ', $words);
            $hit = null;
            $rule = '';
            if (isset($rules['by=name']) && isset($laws[$nameKey])) {
                $hit = $laws[$nameKey];
                $rule = $rules['by=name'];
            } elseif ($terms !== [] && isset($rules['by=terms'])) {
                $termFlip = array_flip($terms);
                $candidates = array_values(array_filter($laws, static fn (array $law): bool => array_diff_key($termFlip, $law['stems']) === []));
                if (count($candidates) > 1 && isset($rules['by=author'])) {
                    $authorFlip = array_flip($authors);
                    $candidates = array_values(array_filter($candidates, static fn (array $law): bool => array_intersect_key($authorFlip, $law['stems']) !== []));
                    $rule = $rules['by=author'];
                } else {
                    $rule = $rules['by=terms'];
                }
                if (count($candidates) === 1) {
                    $hit = $candidates[0];
                }
            }
            if ($hit !== null) {
                $links[] = [
                    'a' => $id,
                    'rel' => 'same_as',
                    'b' => $hit['id'],
                    'rule' => $rule,
                    'source' => $derivedSource,
                ];
                $known++;
            }
            $sorts[] = [
                'item' => $id,
                'axis' => 'world',
                'value' => $hit !== null ? 'known' : 'new',
                'basis' => $hit !== null ? $hit['id'] : '',
                'rule' => $hit !== null ? $rule : 'law.none',
                'source' => $derivedSource,
            ];
        }
        return [
            'format' => self::FORMAT,
            'links' => $links,
            'sorts' => $sorts,
            'known_count' => $known,
            'truth_verified' => false,
            'input_mutated' => false,
        ];
    }

    /** @return array<string,string> */
    private function pairs(string $text): array
    {
        $out = [];
        foreach (array_filter(array_map('trim', explode(';', $text)), static fn (string $part): bool => $part !== '') as $part) {
            [$key, $value] = array_pad(explode('=', $part, 2), 2, '');
            $out[trim($key)] = trim($value);
        }
        return $out;
    }

    private static function stem(string $word): string
    {
        return mb_substr($word, 0, max(3, mb_strlen($word) - 2));
    }

    /** @return list<string> */
    private static function wordsOf(string $text): array
    {
        $normalized = str_replace(mb_chr(0x451), mb_chr(0x435), mb_strtolower($text));
        return preg_split('/[^\p{L}\p{N}]+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }

    /**
     * @param mixed $value
     * @return list<array{id:string,cond:string,make:string}>
     */
    private function validateRules(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('rules must be a list.');
        }
        $out = [];
        foreach ($value as $index => $rule) {
            if (!is_array($rule)) {
                throw new InvalidArgumentException('Inference rule at index ' . $index . ' must be an array.');
            }
            $id = $rule['id'] ?? null;
            $cond = $rule['cond'] ?? null;
            $make = $rule['make'] ?? null;
            if (!is_string($id) || trim($id) === '' || !is_string($cond) || !is_string($make)) {
                throw new InvalidArgumentException('Inference rule at index ' . $index . ' requires string id, cond and make.');
            }
            $out[] = ['id' => $id, 'cond' => $cond, 'make' => $make];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{entity:string,attr:string,source:string,y_from:?int}>
     */
    private function validateProps(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('props must be a list.');
        }
        $out = [];
        foreach ($value as $index => $prop) {
            if (!is_array($prop)) {
                throw new InvalidArgumentException('Property at index ' . $index . ' must be an array.');
            }
            $entity = $prop['entity'] ?? null;
            $attr = $prop['attr'] ?? null;
            $source = $prop['source'] ?? '';
            $year = $prop['y_from'] ?? null;
            if (!is_string($entity) || trim($entity) === '' || !is_string($attr) || trim($attr) === '' || !is_string($source)) {
                throw new InvalidArgumentException('Property at index ' . $index . ' requires string entity, attr and source.');
            }
            if ($year !== null && !is_int($year)) {
                throw new InvalidArgumentException('Property y_from must be an integer or null at index ' . $index . '.');
            }
            $out[] = ['entity' => $entity, 'attr' => $attr, 'source' => $source, 'y_from' => $year];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{a:string,rel:string,b:string}>
     */
    private function validateLinks(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('links must be a list.');
        }
        $out = [];
        foreach ($value as $index => $link) {
            if (!is_array($link)) {
                throw new InvalidArgumentException('Link at index ' . $index . ' must be an array.');
            }
            $a = $link['a'] ?? null;
            $rel = $link['rel'] ?? null;
            $b = $link['b'] ?? null;
            if (!is_string($a) || trim($a) === '' || !is_string($rel) || trim($rel) === '' || !is_string($b) || trim($b) === '') {
                throw new InvalidArgumentException('Link at index ' . $index . ' requires non-empty string a, rel and b.');
            }
            $out[] = ['a' => $a, 'rel' => $rel, 'b' => $b];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return list<array{item:string,axis:string,value:string}>
     */
    private function validateSorts(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('sorts must be a list.');
        }
        $out = [];
        foreach ($value as $index => $sort) {
            if (!is_array($sort)) {
                throw new InvalidArgumentException('Sort at index ' . $index . ' must be an array.');
            }
            $item = $sort['item'] ?? null;
            $axis = $sort['axis'] ?? null;
            $sortValue = $sort['value'] ?? null;
            if (!is_string($item) || trim($item) === '' || !is_string($axis) || trim($axis) === '' || !is_string($sortValue) || trim($sortValue) === '') {
                throw new InvalidArgumentException('Sort at index ' . $index . ' requires non-empty string item, axis and value.');
            }
            $out[] = ['item' => $item, 'axis' => $axis, 'value' => $sortValue];
        }
        return $out;
    }
}
