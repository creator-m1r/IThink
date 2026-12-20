<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Integration\MirWeb;

use InvalidArgumentException;

/**
 * Deterministic port of Rita's essential / typical / accidental entity traits.
 *
 * It evaluates only explicitly represented observations and simple typed
 * predicates. Missing observations remain UNKNOWN; typical and accidental
 * traits never veto an entity identity. It returns candidates, not a global
 * identity merge or an admission decision.
 */
final class EntityEssenceClassifier
{
    private const KINDS = ['essential', 'typical', 'accidental'];
    private const OPERATORS = ['exists', 'equals', 'in', 'min', 'max', 'range'];

    /**
     * @param array{concept_id?:string,traits:list<array<string,mixed>>} $definition
     * @param array<string,array<string,mixed>> $observations
     * @return array<string,mixed>
     */
    public function classify(array $definition, array $observations): array
    {
        $conceptId = $definition['concept_id'] ?? '';
        if (!is_string($conceptId) || trim($conceptId) === '') {
            throw new InvalidArgumentException('concept_id is required.');
        }
        if (!is_array($definition['traits'] ?? null) || !array_is_list($definition['traits'])) {
            throw new InvalidArgumentException('traits must be a list.');
        }

        $essential = [];
        $typical = [];
        $accidental = [];
        $hasMismatch = false;
        $hasUnknown = false;

        foreach ($definition['traits'] as $index => $trait) {
            if (!is_array($trait)) {
                throw new InvalidArgumentException('Trait at index ' . $index . ' must be an object-like array.');
            }
            $kind = $trait['kind'] ?? null;
            $property = $trait['property'] ?? null;
            $operator = $trait['operator'] ?? null;
            if (!is_string($kind) || !in_array($kind, self::KINDS, true)) {
                throw new InvalidArgumentException('Unknown trait kind at index ' . $index . '.');
            }
            if (!is_string($property) || trim($property) === '') {
                throw new InvalidArgumentException('Trait property is required at index ' . $index . '.');
            }
            if ($kind === 'accidental') {
                $accidental[] = ['property' => $property, 'effect' => 'IGNORED_FOR_IDENTITY'];
                continue;
            }
            if (!is_string($operator) || !in_array($operator, self::OPERATORS, true)) {
                throw new InvalidArgumentException('Unsupported trait operator at index ' . $index . '.');
            }
            $expected = $trait['expected'] ?? null;
            if ($operator === 'exists' && $expected !== null && !is_bool($expected)) {
                throw new InvalidArgumentException('exists expected value must be boolean.');
            }
            if ($operator === 'in' && !is_array($expected)) {
                throw new InvalidArgumentException('in expected value must be a list.');
            }
            if (in_array($operator, ['min', 'max'], true) && !is_numeric($expected)) {
                throw new InvalidArgumentException($operator . ' expected value must be numeric.');
            }
            if ($operator === 'range' && (!is_array($expected)
                || !is_numeric($expected['min'] ?? null)
                || !is_numeric($expected['max'] ?? null)
                || (float) $expected['min'] > (float) $expected['max'])) {
                throw new InvalidArgumentException('range expected value must contain ordered numeric min/max bounds.');
            }

            $result = $this->evaluate($property, $operator, $expected, $observations);
            $result['kind'] = $kind;
            $result['trait_index'] = $index;

            if ($kind === 'essential') {
                $essential[] = $result;
                if ($result['status'] === 'MISMATCH') {
                    $hasMismatch = true;
                } elseif ($result['status'] === 'UNKNOWN') {
                    $hasUnknown = true;
                }
            } else {
                $typical[] = $result;
            }
        }

        if ($essential === []) {
            throw new InvalidArgumentException('At least one essential trait is required for identity classification.');
        }

        $status = $hasMismatch ? 'REJECT' : ($hasUnknown ? 'INDETERMINATE' : 'MATCH');
        return [
            'concept_id' => $conceptId,
            'status' => $status,
            'identity_decision' => 'CANDIDATE_CLASSIFICATION_ONLY',
            'essential' => $essential,
            'typical' => $typical,
            'accidental' => $accidental,
            'essential_match_count' => count(array_filter($essential, static fn(array $r): bool => $r['status'] === 'MATCH')),
            'essential_mismatch_count' => count(array_filter($essential, static fn(array $r): bool => $r['status'] === 'MISMATCH')),
            'essential_unknown_count' => count(array_filter($essential, static fn(array $r): bool => $r['status'] === 'UNKNOWN')),
            'typical_match_count' => count(array_filter($typical, static fn(array $r): bool => $r['status'] === 'MATCH')),
            'typical_mismatch_count' => count(array_filter($typical, static fn(array $r): bool => $r['status'] === 'MISMATCH')),
            'typical_unknown_count' => count(array_filter($typical, static fn(array $r): bool => $r['status'] === 'UNKNOWN')),
        ];
    }

    private function evaluate(string $property, string $operator, mixed $expected, array $observations): array
    {
        if (!array_key_exists($property, $observations)) {
            return ['property' => $property, 'operator' => $operator, 'status' => 'UNKNOWN', 'reason' => 'OBSERVATION_NOT_PROVIDED'];
        }

        $observation = $observations[$property];
        if (!is_array($observation) || !is_string($observation['status'] ?? null)) {
            throw new InvalidArgumentException('Observation must contain an explicit status: ' . $property);
        }
        $observationStatus = $observation['status'];
        if ($observationStatus === 'UNKNOWN') {
            return ['property' => $property, 'operator' => $operator, 'status' => 'UNKNOWN', 'reason' => 'OBSERVATION_EXPLICITLY_UNKNOWN'];
        }
        if ($observationStatus === 'ABSENT') {
            $matches = $operator === 'exists' && ($expected ?? true) === false;
            return ['property' => $property, 'operator' => $operator, 'status' => $matches ? 'MATCH' : 'MISMATCH', 'reason' => 'PROPERTY_EXPLICITLY_ABSENT'];
        }
        if ($observationStatus !== 'OBSERVED' || !array_key_exists('value', $observation)) {
            throw new InvalidArgumentException('Observation status must be OBSERVED, ABSENT or UNKNOWN: ' . $property);
        }

        $actual = $observation['value'];
        $matches = match ($operator) {
            'exists' => ($expected ?? true) === true,
            'equals' => $actual === $expected,
            'in' => is_array($expected) && in_array($actual, $expected, true),
            'min' => is_numeric($actual) && is_numeric($expected) && (float) $actual >= (float) $expected,
            'max' => is_numeric($actual) && is_numeric($expected) && (float) $actual <= (float) $expected,
            'range' => is_numeric($actual)
                && is_array($expected)
                && is_numeric($expected['min'] ?? null)
                && is_numeric($expected['max'] ?? null)
                && (float) $actual >= (float) $expected['min']
                && (float) $actual <= (float) $expected['max'],
            default => false,
        };

        $invalidNumeric = in_array($operator, ['min', 'max', 'range'], true)
            && !($operator === 'range'
                ? is_numeric($actual) && is_array($expected) && is_numeric($expected['min'] ?? null) && is_numeric($expected['max'] ?? null)
                : is_numeric($actual) && is_numeric($expected));
        if ($invalidNumeric) {
            return ['property' => $property, 'operator' => $operator, 'status' => 'UNKNOWN', 'reason' => 'INCOMPATIBLE_OR_MISSING_TYPED_VALUE'];
        }

        return [
            'property' => $property,
            'operator' => $operator,
            'status' => $matches ? 'MATCH' : 'MISMATCH',
            'reason' => $matches ? 'OBSERVATION_SATISFIES_TRAIT' : 'OBSERVATION_CONTRADICTS_TRAIT',
        ];
    }
}
