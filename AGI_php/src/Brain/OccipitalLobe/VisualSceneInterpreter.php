<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\OccipitalLobe;

use InvalidArgumentException;

/**
 * Candidate interpretation of an explicit visual scene: shape, colour and size
 * words are chosen by ordered caller-supplied rule tables over integer-scaled
 * features. When the object size is in millimetres, its dimensions are matched
 * against explicit typical sizes using log error with a 2/3..1.5 side ratio.
 *
 * No image decoding, model inference or identity proof is performed here.
 */
final class VisualSceneInterpreter
{
    public const FORMAT = 'ithink-visual-scene/1';

    private const FEATURES = [
        'aspect', 'extent', 'circularity', 'convexity', 'elongation', 'corners',
        'holes', 'symmetry', 'share', 'h', 's', 'v',
    ];
    private const OPERATORS = ['==', '!=', '>', '>=', '<', '<=', 'in', 'not_in'];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $scene = $input['scene'] ?? null;
        if (!is_array($scene)) {
            throw new InvalidArgumentException('scene must be an array.');
        }
        $shapeRules = $this->validateRules($input['shape_rules'] ?? [], 'shape_rules');
        $colorRules = $this->validateRules($input['color_rules'] ?? [], 'color_rules');
        $sizeRules = $this->validateRules($input['size_rules'] ?? [], 'size_rules');
        $defaults = $this->validateDefaults($input['defaults'] ?? []);
        $typicalSizes = $this->validateTypicalSizes($input['typical_sizes'] ?? []);
        $knownConcepts = $input['known_concepts'] ?? null;
        if ($knownConcepts !== null) {
            if (!is_array($knownConcepts) || !array_is_list($knownConcepts)) {
                throw new InvalidArgumentException('known_concepts must be a list or null.');
            }
            foreach ($knownConcepts as $known) {
                if (!is_string($known) || trim($known) === '') {
                    throw new InvalidArgumentException('known_concepts items must be non-empty strings.');
                }
            }
        }
        $excludedConcepts = $input['excluded_size_concepts'] ?? [];
        if (!is_array($excludedConcepts) || !array_is_list($excludedConcepts)) {
            throw new InvalidArgumentException('excluded_size_concepts must be a list.');
        }
        foreach ($excludedConcepts as $excluded) {
            if (!is_string($excluded)) {
                throw new InvalidArgumentException('excluded_size_concepts items must be strings.');
            }
        }

        $rawObjects = $scene['objects'] ?? [];
        if (!is_array($rawObjects) || !array_is_list($rawObjects)) {
            throw new InvalidArgumentException('scene.objects must be a list.');
        }
        $objects = [];
        foreach (array_slice($rawObjects, 0, 40) as $index => $object) {
            if (!is_array($object) || !isset($object['id'])) {
                continue;
            }
            $features = $this->features($object, $index);
            $shape = $this->firstMatch($shapeRules, $features, $defaults['shape']);
            $color = $this->firstMatch($colorRules, $features, $defaults['color']);
            $sizeWord = $this->firstMatch($sizeRules, $features, $defaults['size']);
            $size = is_array($object['size'] ?? null) ? $object['size'] : [];
            $unit = $size['unit'] ?? 'px';
            if (!is_string($unit)) {
                throw new InvalidArgumentException('Object size unit must be a string at index ' . $index . '.');
            }
            $w = $this->intValue($size['w'] ?? 0, 'size.w', $index);
            $h = $this->intValue($size['h'] ?? 0, 'size.h', $index);
            $objects[] = [
                'id' => (string) $object['id'],
                'shape' => $shape,
                'color' => $color === 'none' ? null : $color,
                'size_word' => $sizeWord === 'none' ? null : $sizeWord,
                'w' => $w,
                'h' => $h,
                'unit' => $unit,
                'share' => $features['share'],
                'like' => $unit === 'mm' ? $this->like($w, $h, $typicalSizes, $knownConcepts, $excludedConcepts) : null,
            ];
        }

        $ids = array_column($objects, 'id');
        $rawRelations = $scene['relations'] ?? [];
        if (!is_array($rawRelations) || !array_is_list($rawRelations)) {
            throw new InvalidArgumentException('scene.relations must be a list.');
        }
        $relations = [];
        foreach ($rawRelations as $relation) {
            if (!is_array($relation)) {
                continue;
            }
            if (in_array($relation['a'] ?? null, $ids, true) && in_array($relation['b'] ?? null, $ids, true)) {
                $relations[] = $relation;
            }
        }
        $scale = false;
        if (array_key_exists('scale', $scene) && $scene['scale'] !== null) {
            if (!is_array($scene['scale'])) {
                throw new InvalidArgumentException('scene.scale must be an array or null.');
            }
            $scale = ($scene['scale']['mmPerPx'] ?? null) !== null;
        }

        return [
            'format' => self::FORMAT,
            'status' => 'VISUAL_INTERPRETATION_CANDIDATE_ONLY',
            'objects' => $objects,
            'relations' => $relations,
            'scale' => $scale,
            'rule_counts' => [
                'shape' => count($shapeRules),
                'color' => count($colorRules),
                'size' => count($sizeRules),
            ],
            'defaults' => $defaults,
            'truth_verified' => false,
            'identity_claimed' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $object
     * @return array<string,int>
     */
    private function features(array $object, int $index): array
    {
        $num = function (string $key, float $default) use ($object, $index): float {
            $value = $object[$key] ?? $default;
            if (!is_int($value) && !is_float($value)) {
                throw new InvalidArgumentException('Object ' . $key . ' must be numeric at index ' . $index . '.');
            }
            return (float) $value;
        };
        $color = is_array($object['color'] ?? null) ? $object['color'] : [];
        return [
            'aspect' => (int) round(100 * $num('aspect', 1.0)),
            'extent' => (int) round(100 * $num('extent', 0.0)),
            'circularity' => (int) round(100 * $num('circularity', 0.0)),
            'convexity' => (int) round(100 * $num('convexity', 0.0)),
            'elongation' => (int) round(100 * $num('elongation', 1.0)),
            'corners' => $this->intValue($object['corners'] ?? 0, 'corners', $index),
            'holes' => $this->intValue($object['holes'] ?? 0, 'holes', $index),
            'symmetry' => (int) round(100 * $num('symmetry', 0.0)),
            'share' => (int) round($num('share', 0.0)),
            'h' => $this->intValue($color['h'] ?? 0, 'color.h', $index),
            's' => $this->intValue($color['s'] ?? 0, 'color.s', $index),
            'v' => $this->intValue($color['v'] ?? 0, 'color.v', $index),
        ];
    }

    private function intValue(mixed $value, string $field, int $index): int
    {
        if (!is_int($value) && !is_float($value)) {
            throw new InvalidArgumentException('Object ' . $field . ' must be numeric at index ' . $index . '.');
        }
        return (int) $value;
    }

    /**
     * @param list<array{value:string,when:array<string,mixed>}> $rules
     * @param array<string,int> $features
     */
    private function firstMatch(array $rules, array $features, string $default): string
    {
        foreach ($rules as $rule) {
            $matched = true;
            foreach ($rule['when'] as $feature => $condition) {
                if (!$this->conditionHolds($features[$feature], $condition)) {
                    $matched = false;
                    break;
                }
            }
            if ($matched) {
                return $rule['value'];
            }
        }
        return $default;
    }

    private function conditionHolds(int $actual, mixed $condition): bool
    {
        if (is_array($condition)) {
            $op = $condition['op'];
            $expected = $condition['value'];
            if ($op === 'in' || $op === 'not_in') {
                $found = false;
                foreach ($expected as $item) {
                    if ($this->equals($actual, $item)) {
                        $found = true;
                        break;
                    }
                }
                return $op === 'in' ? $found : !$found;
            }
            if (!is_int($expected) && !is_float($expected)) {
                return false;
            }
            $right = (float) $expected;
            return match ($op) {
                '==' => abs($actual - $right) < 1e-9,
                '!=' => abs($actual - $right) >= 1e-9,
                '>' => $actual > $right,
                '>=' => $actual >= $right,
                '<' => $actual < $right,
                '<=' => $actual <= $right,
                default => false,
            };
        }
        return $this->equals($actual, $condition);
    }

    private function equals(int $actual, mixed $expected): bool
    {
        if (is_int($expected) || is_float($expected)) {
            return abs($actual - (float) $expected) < 1e-9;
        }
        return (string) $actual === (string) $expected;
    }

    /**
     * @param list<array{concept:string,length:int,width:int,height:int}> $typicalSizes
     * @param list<string>|null $knownConcepts
     * @param list<string> $excludedConcepts
     */
    private function like(int $w, int $h, array $typicalSizes, ?array $knownConcepts, array $excludedConcepts): ?string
    {
        if ($w <= 0 || $h <= 0) {
            return null;
        }
        $a = max($w, $h);
        $b = min($w, $h);
        $best = null;
        $bestError = null;
        foreach ($typicalSizes as $typical) {
            if (in_array($typical['concept'], $excludedConcepts, true)) {
                continue;
            }
            if ($knownConcepts !== null && !in_array($typical['concept'], $knownConcepts, true)) {
                continue;
            }
            $dims = [$typical['length'], $typical['width'], $typical['height']];
            rsort($dims);
            if ($dims[1] <= 0) {
                continue;
            }
            $ratioA = $a / $dims[0];
            $ratioB = $b / $dims[1];
            if ($ratioA < 2 / 3 || $ratioA > 1.5 || $ratioB < 2 / 3 || $ratioB > 1.5) {
                continue;
            }
            $error = abs(log($ratioA)) + abs(log($ratioB));
            if ($bestError === null || $error < $bestError) {
                $best = $typical['concept'];
                $bestError = $error;
            }
        }
        return $best;
    }

    /**
     * @param mixed $value
     * @return list<array{value:string,when:array<string,mixed>}>
     */
    private function validateRules(mixed $value, string $field): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list.');
        }
        $out = [];
        foreach ($value as $index => $rule) {
            if (!is_array($rule)) {
                throw new InvalidArgumentException($field . ' rule at index ' . $index . ' must be an array.');
            }
            $result = $rule['value'] ?? null;
            if (!is_scalar($result)) {
                throw new InvalidArgumentException($field . ' rule value must be scalar at index ' . $index . '.');
            }
            $when = $rule['when'] ?? null;
            if (!is_array($when)) {
                throw new InvalidArgumentException($field . ' rule when must be a map at index ' . $index . '.');
            }
            $normalizedWhen = [];
            foreach ($when as $feature => $condition) {
                if (!is_string($feature) || !in_array($feature, self::FEATURES, true)) {
                    throw new InvalidArgumentException($field . ' references unknown feature at index ' . $index . ': ' . (string) $feature);
                }
                if (is_array($condition)) {
                    $op = $condition['op'] ?? null;
                    if (!is_string($op) || !in_array($op, self::OPERATORS, true)) {
                        throw new InvalidArgumentException($field . ' condition has unsupported operator at index ' . $index . '.');
                    }
                    if (!array_key_exists('value', $condition)) {
                        throw new InvalidArgumentException($field . ' condition requires value at index ' . $index . '.');
                    }
                    $expected = $condition['value'];
                    if ($op === 'in' || $op === 'not_in') {
                        if (!is_array($expected) || !array_is_list($expected)) {
                            throw new InvalidArgumentException($field . ' in/not_in condition requires a list at index ' . $index . '.');
                        }
                        foreach ($expected as $item) {
                            if (!is_scalar($item)) {
                                throw new InvalidArgumentException($field . ' condition list items must be scalar at index ' . $index . '.');
                            }
                        }
                    } elseif (!is_scalar($expected)) {
                        throw new InvalidArgumentException($field . ' condition value must be scalar at index ' . $index . '.');
                    }
                    $normalizedWhen[$feature] = ['op' => $op, 'value' => $expected];
                } elseif (is_scalar($condition)) {
                    $normalizedWhen[$feature] = $condition;
                } else {
                    throw new InvalidArgumentException($field . ' condition must be scalar or array at index ' . $index . '.');
                }
            }
            $out[] = ['value' => (string) $result, 'when' => $normalizedWhen];
        }
        return $out;
    }

    /**
     * @param mixed $value
     * @return array{shape:string,color:string,size:string}
     */
    private function validateDefaults(mixed $value): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('defaults must be an array.');
        }
        $defaults = ['shape' => 'unknown', 'color' => 'none', 'size' => 'none'];
        foreach ($value as $key => $item) {
            if (!is_string($key) || !array_key_exists($key, $defaults)) {
                throw new InvalidArgumentException('Unknown default key: ' . (string) $key);
            }
            if (!is_scalar($item)) {
                throw new InvalidArgumentException('Default value must be scalar: ' . $key);
            }
            $defaults[$key] = (string) $item;
        }
        return $defaults;
    }

    /**
     * @param mixed $value
     * @return list<array{concept:string,length:int,width:int,height:int}>
     */
    private function validateTypicalSizes(mixed $value): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException('typical_sizes must be a list.');
        }
        $out = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidArgumentException('Typical size at index ' . $index . ' must be an array.');
            }
            $concept = $row['concept'] ?? null;
            if (!is_string($concept) || trim($concept) === '') {
                throw new InvalidArgumentException('Typical size requires non-empty concept at index ' . $index . '.');
            }
            $normalized = [];
            foreach (['length', 'width', 'height'] as $field) {
                $dim = $row[$field] ?? null;
                if (!is_int($dim) || $dim < 0) {
                    throw new InvalidArgumentException('Typical size ' . $field . ' must be a non-negative integer at index ' . $index . '.');
                }
                $normalized[$field] = $dim;
            }
            $out[] = [
                'concept' => $concept,
                'length' => $normalized['length'],
                'width' => $normalized['width'],
                'height' => $normalized['height'],
            ];
        }
        return $out;
    }
}
