<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Passive validator for an explicit tree-shaped data contract.
 *
 * Supported shapes: object {fields, optional?}, list {items}, string, int,
 * number, bool, any, yesno, fraction, enum {values}; nullable is supported on
 * any type. The validator returns explicit path violations and never mutates
 * the value or coerces types.
 */
final class ContractShapeValidator
{
    public const FORMAT = 'ithink-contract-check/1';
    private const TYPES = ['object', 'list', 'string', 'int', 'number', 'bool', 'any', 'yesno', 'fraction', 'enum'];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function validate(array $input): array
    {
        $shape = $input['shape'] ?? null;
        if (!is_array($shape)) {
            throw new InvalidArgumentException('shape must be an array.');
        }
        $this->validateShape($shape, 'shape');
        $root = $input['name'] ?? 'value';
        if (!is_string($root) || trim($root) === '') {
            throw new InvalidArgumentException('name must be a non-empty string.');
        }
        if (!array_key_exists('value', $input)) {
            throw new InvalidArgumentException('value is required.');
        }
        $violations = [];
        $this->walk($shape, $input['value'], $root, $violations);
        return [
            'format' => self::FORMAT,
            'name' => $root,
            'valid' => $violations === [],
            'violations' => $violations,
            'violation_count' => count($violations),
            'coercion_performed' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * @param array<string,mixed> $shape
     * @return list<string>
     */
    public static function check(array $shape, mixed $value, string $root = 'value'): array
    {
        $violations = [];
        (new self())->walk($shape, $value, $root, $violations);
        return $violations;
    }

    /**
     * @param array<string,mixed> $shape
     * @param list<string> $out
     */
    private function walk(array $shape, mixed $value, string $path, array &$out): void
    {
        $type = (string) ($shape['type'] ?? 'any');
        if ($value === null) {
            if (empty($shape['nullable']) && $type !== 'any') {
                $out[] = $path . ': null, expected ' . $type;
            }
            return;
        }
        $ok = match ($type) {
            'any' => true,
            'string' => is_string($value),
            'int' => is_int($value),
            'number' => is_int($value) || is_float($value),
            'bool' => is_bool($value),
            'yesno' => $value === 'yes' || $value === 'no',
            'fraction' => is_array($value) && count($value) === 2 && is_int($value[0] ?? null) && is_int($value[1] ?? null),
            'enum' => in_array($value, (array) ($shape['values'] ?? []), true),
            'list' => is_array($value) && array_is_list($value),
            'object' => is_array($value) && ($value === [] || !array_is_list($value) || (($shape['fields'] ?? []) === [])),
            default => false,
        };
        if (!$ok) {
            $out[] = $path . ': ' . get_debug_type($value) . ', expected ' . $type;
            return;
        }
        if ($type === 'list' && isset($shape['items'])) {
            foreach ($value as $index => $item) {
                $this->walk($shape['items'], $item, $path . '[' . $index . ']', $out);
                if (count($out) > 20) {
                    return;
                }
            }
        }
        if ($type === 'object') {
            $optional = array_flip((array) ($shape['optional'] ?? []));
            foreach ((array) ($shape['fields'] ?? []) as $key => $subShape) {
                if (!array_key_exists($key, $value)) {
                    if (!isset($optional[$key])) {
                        $out[] = $path . '.' . $key . ': missing field';
                    }
                    continue;
                }
                $this->walk($subShape, $value[$key], $path . '.' . $key, $out);
            }
        }
    }

    /** @param array<string,mixed> $shape */
    private function validateShape(array $shape, string $path): void
    {
        $type = $shape['type'] ?? 'any';
        if (!is_string($type) || !in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException($path . '.type must be one of: ' . implode(', ', self::TYPES));
        }
        if (array_key_exists('nullable', $shape) && !is_bool($shape['nullable'])) {
            throw new InvalidArgumentException($path . '.nullable must be boolean.');
        }
        if ($type === 'enum') {
            $values = $shape['values'] ?? null;
            if (!is_array($values) || !array_is_list($values)) {
                throw new InvalidArgumentException($path . '.values must be a list for enum.');
            }
        }
        if ($type === 'list') {
            if (!array_key_exists('items', $shape) || !is_array($shape['items'])) {
                throw new InvalidArgumentException($path . '.items must be a shape array for list.');
            }
            $this->validateShape($shape['items'], $path . '.items');
        }
        if ($type === 'object') {
            $fields = $shape['fields'] ?? [];
            if (!is_array($fields)) {
                throw new InvalidArgumentException($path . '.fields must be a map.');
            }
            foreach ($fields as $key => $subShape) {
                if (!is_string($key) || !is_array($subShape)) {
                    throw new InvalidArgumentException($path . '.fields must map strings to shapes.');
                }
                $this->validateShape($subShape, $path . '.fields.' . $key);
            }
            $optional = $shape['optional'] ?? [];
            if (!is_array($optional) || !array_is_list($optional)) {
                throw new InvalidArgumentException($path . '.optional must be a list.');
            }
            foreach ($optional as $key) {
                if (!is_string($key) || !array_key_exists($key, $fields)) {
                    throw new InvalidArgumentException($path . '.optional lists an unknown field.');
                }
            }
        }
    }
}
