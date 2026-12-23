<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

use InvalidArgumentException;

/**
 * Deterministic JSON encoding for unified runtime records and hashes.
 */
final class UnifiedCanonical
{
    public static function encode(mixed $value): string
    {
        return json_encode(
            self::normalize($value),
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION
        );
    }

    public static function sha256(mixed $value): string
    {
        return hash('sha256', self::encode($value));
    }

    private static function normalize(mixed $value): mixed
    {
        if (!is_array($value)) {
            if (is_object($value) || is_resource($value)) {
                throw new InvalidArgumentException('Unified runtime values must be JSON-compatible.');
            }
            return $value;
        }
        if (array_is_list($value)) {
            return array_map([self::class, 'normalize'], $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $child) {
            $value[$key] = self::normalize($child);
        }
        return $value;
    }
}
