<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186 — deterministic, profile-pinned comparison of already available
 * values/bytes. It does not retrieve artifacts, authenticate their origin,
 * select tolerances after seeing results, or establish scientific validity.
 */
final class ReproductionComparator
{
    public const VERSION = 'AL-186-PHP-0.1.0';

    private const ALGORITHMS = [
        'EXACT_BYTES',
        'SHA256',
        'CANONICAL_JSON',
        'NUMERIC_TOLERANCE',
    ];

    private const UNCERTAINTY_MODELS = [
        'NONE',
        'INDEPENDENT_STANDARD_UNCERTAINTY',
        'CORRELATED_STANDARD_UNCERTAINTY',
    ];

    /** @param array<string,mixed> $profile */
    public static function sealProfile(array $profile): array
    {
        unset($profile['sha256']);
        $profile['sha256'] = hash('sha256', self::canonicalJson($profile));
        return $profile;
    }

    /**
     * @param array<string,mixed> $profile
     * @return array<string,mixed>
     */
    public function compare(array $profile, mixed $left, mixed $right): array
    {
        $issues = [];
        $profileDigestVerified = $this->validateProfile($profile, $issues);
        if (!$profileDigestVerified || $issues !== []) {
            return $this->result('INVALID_PROFILE', $profile, $issues, $profileDigestVerified);
        }

        $algorithm = $profile['algorithm'];
        try {
            $comparison = match ($algorithm) {
                'EXACT_BYTES' => $this->compareExactBytes($left, $right),
                'SHA256' => $this->compareSha256($left, $right),
                'CANONICAL_JSON' => $this->compareCanonicalJson($left, $right),
                'NUMERIC_TOLERANCE' => $this->compareNumeric($profile, $left, $right),
                default => ['status' => 'INVALID_PROFILE', 'issues' => [['code' => 'ALGORITHM_UNSUPPORTED']]],
            };
        } catch (\Throwable $error) {
            $comparison = [
                'status' => 'INVALID_INPUT',
                'issues' => [[
                    'code' => 'COMPARISON_EXCEPTION',
                    'exception_type' => get_class($error),
                ]],
            ];
        }

        return $this->result(
            $comparison['status'],
            $profile,
            $comparison['issues'] ?? [],
            true,
            $comparison
        );
    }

    private function validateProfile(array $profile, array &$issues): bool
    {
        foreach (['comparator_id', 'version', 'algorithm', 'sha256'] as $field) {
            if (!$this->nonEmpty($profile[$field] ?? null)) {
                $issues[] = ['code' => 'PROFILE_FIELD_REQUIRED', 'field' => $field];
            }
        }
        if (!in_array($profile['algorithm'] ?? null, self::ALGORITHMS, true)) {
            $issues[] = ['code' => 'ALGORITHM_UNSUPPORTED'];
        }
        $claimed = $profile['sha256'] ?? null;
        if (!$this->isSha256($claimed)) {
            $issues[] = ['code' => 'PROFILE_DIGEST_INVALID'];
            return false;
        }
        $copy = $profile;
        unset($copy['sha256']);
        try {
            $actual = hash('sha256', self::canonicalJson($copy));
        } catch (\Throwable) {
            $issues[] = ['code' => 'PROFILE_CANONICALIZATION_FAILED'];
            return false;
        }
        if (!hash_equals($claimed, $actual)) {
            $issues[] = ['code' => 'PROFILE_DIGEST_MISMATCH'];
            return false;
        }
        return $issues === [];
    }

    private function compareExactBytes(mixed $left, mixed $right): array
    {
        if (!is_string($left) || !is_string($right)) {
            return ['status' => 'INVALID_INPUT', 'issues' => [['code' => 'BYTE_STRINGS_REQUIRED']]];
        }
        $same = hash_equals($left, $right);
        return [
            'status' => $same ? 'MATCH' : 'MISMATCH',
            'issues' => [],
            'left_sha256' => hash('sha256', $left),
            'right_sha256' => hash('sha256', $right),
            'left_byte_length' => strlen($left),
            'right_byte_length' => strlen($right),
            'comparison_basis' => 'SHA256_AND_BYTE_LENGTH',
        ];
    }

    private function compareSha256(mixed $left, mixed $right): array
    {
        if (!is_string($left) || !is_string($right)) {
            return ['status' => 'INVALID_INPUT', 'issues' => [['code' => 'BYTE_STRINGS_REQUIRED']]];
        }
        $leftDigest = hash('sha256', $left);
        $rightDigest = hash('sha256', $right);
        return [
            'status' => hash_equals($leftDigest, $rightDigest) ? 'MATCH' : 'MISMATCH',
            'issues' => [],
            'left_sha256' => $leftDigest,
            'right_sha256' => $rightDigest,
            'comparison_basis' => 'SHA256_OF_SUPPLIED_BYTES',
        ];
    }

    private function compareCanonicalJson(mixed $left, mixed $right): array
    {
        if (!is_string($left) || !is_string($right)) {
            return ['status' => 'INVALID_INPUT', 'issues' => [['code' => 'JSON_STRINGS_REQUIRED']]];
        }
        try {
            $leftValue = json_decode($left, false, 512, JSON_THROW_ON_ERROR);
            $rightValue = json_decode($right, false, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return ['status' => 'INVALID_INPUT', 'issues' => [['code' => 'JSON_PARSE_FAILED']]];
        }
        $leftCanonical = self::canonicalJson($leftValue);
        $rightCanonical = self::canonicalJson($rightValue);
        return [
            'status' => hash_equals(hash('sha256', $leftCanonical), hash('sha256', $rightCanonical))
                ? 'MATCH'
                : 'MISMATCH',
            'issues' => [],
            'left_canonical_sha256' => hash('sha256', $leftCanonical),
            'right_canonical_sha256' => hash('sha256', $rightCanonical),
            'comparison_basis' => 'SORTED_OBJECT_KEYS_PRESERVED_ARRAY_ORDER',
        ];
    }

    private function compareNumeric(array $profile, mixed $left, mixed $right): array
    {
        foreach (['value', 'unit'] as $field) {
            if (!array_key_exists($field, is_array($left) ? $left : [])
                || !array_key_exists($field, is_array($right) ? $right : [])) {
                return ['status' => 'INVALID_INPUT', 'issues' => [['code' => 'NUMERIC_MEASUREMENT_FIELD_MISSING', 'field' => $field]]];
            }
        }
        if ((!is_int($left['value']) && !is_float($left['value']))
            || (!is_int($right['value']) && !is_float($right['value']))
            || !is_finite((float) $left['value'])
            || !is_finite((float) $right['value'])) {
            return ['status' => 'INVALID_INPUT', 'issues' => [['code' => 'FINITE_NUMERIC_VALUES_REQUIRED']]];
        }
        if (!$this->nonEmpty($left['unit']) || $left['unit'] !== $right['unit']
            || ($profile['unit'] ?? null) !== $left['unit']) {
            return ['status' => 'INVALID_INPUT', 'issues' => [['code' => 'UNIT_MISMATCH_OR_PROFILE_UNIT_MISSING']]];
        }
        $tolerance = $profile['tolerance'] ?? null;
        if ((!is_int($tolerance) && !is_float($tolerance))
            || !is_finite((float) $tolerance) || $tolerance < 0) {
            return ['status' => 'INVALID_PROFILE', 'issues' => [['code' => 'NON_NEGATIVE_FINITE_TOLERANCE_REQUIRED']]];
        }

        $model = $profile['uncertainty_model'] ?? null;
        if (!in_array($model, self::UNCERTAINTY_MODELS, true)) {
            return ['status' => 'INVALID_PROFILE', 'issues' => [['code' => 'UNCERTAINTY_MODEL_UNSUPPORTED']]];
        }
        $combinedUncertainty = 0.0;
        $coverageFactor = 0.0;
        if ($model === 'NONE'
            && (array_key_exists('standard_uncertainty', $left) || array_key_exists('standard_uncertainty', $right))) {
            return ['status' => 'INVALID_INPUT', 'issues' => [['code' => 'UNCERTAINTY_SUPPLIED_WITH_NONE_MODEL']]];
        }
        if ($model !== 'NONE') {
            $uLeft = $left['standard_uncertainty'] ?? null;
            $uRight = $right['standard_uncertainty'] ?? null;
            if ((!is_int($uLeft) && !is_float($uLeft))
                || (!is_int($uRight) && !is_float($uRight))
                || !is_finite((float) $uLeft) || !is_finite((float) $uRight)
                || $uLeft < 0 || $uRight < 0) {
                return ['status' => 'INVALID_INPUT', 'issues' => [['code' => 'STANDARD_UNCERTAINTY_REQUIRED']]];
            }
            $rho = 0.0;
            if ($model === 'CORRELATED_STANDARD_UNCERTAINTY') {
                $rho = $profile['correlation_coefficient'] ?? null;
                if ((!is_int($rho) && !is_float($rho))
                    || !is_finite((float) $rho) || $rho < -1 || $rho > 1) {
                    return ['status' => 'INVALID_PROFILE', 'issues' => [['code' => 'CORRELATION_COEFFICIENT_INVALID']]];
                }
            }
            $variance = ($uLeft ** 2) + ($uRight ** 2) - (2 * $rho * $uLeft * $uRight);
            $combinedUncertainty = sqrt(max(0.0, $variance));
            $coverageFactor = $profile['coverage_factor'] ?? null;
            if ((!is_int($coverageFactor) && !is_float($coverageFactor))
                || !is_finite((float) $coverageFactor) || $coverageFactor < 0) {
                return ['status' => 'INVALID_PROFILE', 'issues' => [['code' => 'COVERAGE_FACTOR_INVALID']]];
            }
        }

        $absoluteDelta = abs((float) $left['value'] - (float) $right['value']);
        $uncertaintyAllowance = $coverageFactor * $combinedUncertainty;
        $lowerBound = max(0.0, $absoluteDelta - $uncertaintyAllowance);
        $upperBound = $absoluteDelta + $uncertaintyAllowance;
        $status = $upperBound <= $tolerance
            ? 'MATCH'
            : ($lowerBound > $tolerance ? 'MISMATCH' : 'INDETERMINATE');

        return [
            'status' => $status,
            'issues' => [],
            'unit' => $left['unit'],
            'left_value' => $left['value'],
            'right_value' => $right['value'],
            'absolute_delta' => $absoluteDelta,
            'tolerance' => $tolerance,
            'uncertainty_model' => $model,
            'combined_standard_uncertainty' => $combinedUncertainty,
            'coverage_factor' => $coverageFactor,
            'lower_delta_bound' => $lowerBound,
            'upper_delta_bound' => $upperBound,
            'decision_rule' => 'MATCH_IF_UPPER_BOUND_WITHIN_TOLERANCE; MISMATCH_IF_LOWER_BOUND_EXCEEDS_TOLERANCE; OTHERWISE_INDETERMINATE',
        ];
    }

    private function result(
        string $status,
        array $profile,
        array $issues,
        bool $profileDigestVerified,
        array $comparison = []
    ): array {
        return [
            'schema_id' => 'ithink.reproduction-comparison',
            'schema_version' => '1.0.0',
            'comparator_engine_version' => self::VERSION,
            'comparator_id' => $profile['comparator_id'] ?? null,
            'comparator_version' => $profile['version'] ?? null,
            'algorithm' => $profile['algorithm'] ?? null,
            'status' => $status,
            'issues' => $issues,
            'comparison' => $comparison,
            'limitations' => [
                'The comparator only compares values or byte strings supplied by its caller; it does not retrieve or authenticate artifacts.',
                'CANONICAL_JSON follows PHP JSON parser semantics; duplicate object keys are not separately detected.',
                'Large JSON integer precision is not guaranteed beyond the active PHP runtime numeric range; use EXACT_BYTES or SHA256 when exact numeric token preservation is required.',
                'Numeric uncertainty calculations implement only the declared model and do not validate its scientific or metrological suitability.',
            ],
            'claims' => [
                'comparator_profile_digest_verified' => $profileDigestVerified,
                'artifact_origin_authenticated' => false,
                'artifact_bytes_verified_against_external_manifest' => false,
                'scientific_validity_verified' => false,
                'reproduction_established' => false,
            ],
        ];
    }

    private static function canonicalJson(mixed $value): string
    {
        $normalized = self::normalize($value);
        return json_encode(
            $normalized,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR
        );
    }

    private static function normalize(mixed $value): mixed
    {
        if ($value instanceof \stdClass) {
            $properties = get_object_vars($value);
            ksort($properties, SORT_STRING);
            $normalized = new \stdClass();
            foreach ($properties as $key => $entry) {
                $normalized->{$key} = self::normalize($entry);
            }
            return $normalized;
        }
        if (is_array($value)) {
            if (!array_is_list($value)) {
                ksort($value, SORT_STRING);
            }
            foreach ($value as $key => $entry) {
                $value[$key] = self::normalize($entry);
            }
        }
        return $value;
    }

    private function isSha256(mixed $value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{64}$/i', $value) === 1;
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }
}
