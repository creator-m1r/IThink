<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.10 — evaluates preregistered acceptance criteria against measurements
 * extracted from digest-verified output artifacts.
 *
 * The evaluator never accepts caller-supplied metric values. Each measurement
 * is resolved from artifact bytes and a JSON Pointer sealed into the replay
 * plan. It reports uncertainty intervals and fails closed on missing,
 * ambiguous, unsupported, or inconsistent evidence.
 */
final class AcceptanceCriteriaEvaluator
{
    public const VERSION = 'AL-186-PHP-0.1.0';

    private const UNCERTAINTY_MODELS = [
        'NONE',
        'INDEPENDENT_STANDARD_UNCERTAINTY',
        'CORRELATED_STANDARD_UNCERTAINTY',
    ];

    /** @param array<string,mixed> $plan
     *  @param array<string,mixed> $original
     *  @param array<string,mixed> $replay
     *  @param array<string,string> $artifactBytes
     *  @return array<string,mixed>
     */
    public function evaluate(array $plan, array $original, array $replay, array $artifactBytes): array
    {
        if (!$this->planDigestValid($plan)) {
            return $this->report('NOT_EVALUATED', [], [[
                'code' => 'REPLAY_PLAN_DIGEST_INVALID_OR_MISSING',
                'path' => 'plan_sha256',
            ]]);
        }
        $criteria = $plan['acceptance_criteria'] ?? null;
        if (!is_array($criteria) || !array_is_list($criteria) || $criteria === []) {
            return $this->report('NOT_EVALUATED', [], [[
                'code' => 'ACCEPTANCE_CRITERIA_MISSING_OR_INVALID',
                'path' => 'acceptance_criteria',
            ]]);
        }

        $profileList = $plan['comparator_profiles'] ?? [];
        if (!is_array($profileList) || !array_is_list($profileList)) {
            return $this->report('NOT_EVALUATED', [], [[
                'code' => 'COMPARATOR_PROFILE_LIST_INVALID',
                'path' => 'comparator_profiles',
            ]]);
        }
        $profiles = [];
        foreach ($profileList as $profile) {
            if (is_array($profile) && is_string($profile['comparator_id'] ?? null)) {
                if (isset($profiles[$profile['comparator_id']])) {
                    return $this->report('NOT_EVALUATED', [], [[
                        'code' => 'COMPARATOR_PROFILE_ID_AMBIGUOUS',
                        'path' => 'comparator_profiles',
                    ]]);
                }
                $profiles[$profile['comparator_id']] = $profile;
            }
        }

        $results = [];
        foreach ($criteria as $index => $criterion) {
            if (!is_array($criterion)) {
                $results[] = $this->criterionResult(
                    'criterion-' . $index,
                    'NOT_EVALUATED',
                    [['code' => 'ACCEPTANCE_CRITERION_INVALID']]
                );
                continue;
            }
            $results[] = $this->evaluateCriterion($criterion, $original, $replay, $artifactBytes, $profiles);
        }

        $passed = count(array_filter($results, static fn(array $item): bool => $item['status'] === 'PASS'));
        $failed = count(array_filter($results, static fn(array $item): bool => $item['status'] === 'FAIL'));
        $indeterminate = count(array_filter($results, static fn(array $item): bool => $item['status'] === 'INDETERMINATE'));
        $notEvaluated = count($results) - $passed - $failed - $indeterminate;

        $status = $notEvaluated > 0
            ? 'NOT_EVALUATED'
            : ($indeterminate > 0
                ? 'INDETERMINATE'
                : ($failed > 0 ? 'HAS_FAILURES' : 'ALL_PASSED'));

        return [
            'schema_id' => 'ithink.acceptance-criteria-evaluation',
            'schema_version' => '1.0.0',
            'evaluator_version' => self::VERSION,
            'status' => $status,
            'criterion_count' => count($results),
            'passed_count' => $passed,
            'failed_count' => $failed,
            'indeterminate_count' => $indeterminate,
            'not_evaluated_count' => $notEvaluated,
            'results' => $results,
            'claims' => [
                'measurements_extracted_from_verified_output_bytes' => $notEvaluated === 0,
                'all_declared_criteria_passed' => $status === 'ALL_PASSED',
                'scientific_validity_verified' => false,
                'measurement_origin_authenticated' => false,
            ],
            'limitations' => [
                'The evaluator verifies bytes against execution-record digests but does not authenticate the capture process or physical measurement instrument.',
                'JSON decoding follows PHP runtime semantics; duplicate JSON object keys are not separately detected.',
                'The uncertainty interval is only as defensible as the preregistered model, input uncertainty values, correlation coefficient and coverage factor.',
                'Passing acceptance criteria does not establish scientific validity, calibration validity or universal reproducibility.',
            ],
        ];
    }

    private function evaluateCriterion(
        array $criterion,
        array $original,
        array $replay,
        array $artifactBytes,
        array $profiles
    ): array {
        $id = is_string($criterion['criterion_id'] ?? null) ? $criterion['criterion_id'] : 'UNKNOWN';
        $issues = [];
        $profileId = $criterion['comparator_id'] ?? null;
        $profile = is_string($profileId) ? ($profiles[$profileId] ?? null) : null;
        if (!is_array($profile)
            || ($profile['version'] ?? null) !== ($criterion['comparator_version'] ?? null)
            || ($profile['sha256'] ?? null) !== ($criterion['comparator_sha256'] ?? null)
            || !$this->profileDigestValid($profile)) {
            return $this->criterionResult($id, 'NOT_EVALUATED', [[
                'code' => 'PINNED_COMPARATOR_PROFILE_NOT_FOUND_OR_MISMATCHED',
                'comparator_id' => $profileId,
            ]]);
        }
        $operator = $criterion['operator'] ?? null;
        $threshold = $criterion['threshold'] ?? null;
        $profileTolerance = $profile['tolerance'] ?? null;
        $toleranceValid = (is_int($profileTolerance) || is_float($profileTolerance))
            && is_finite((float) $profileTolerance) && $profileTolerance >= 0;
        $thresholdPinned = in_array($operator, ['ABS_DIFF_LTE', 'REL_DIFF_LTE'], true)
            ? ((is_int($threshold) || is_float($threshold)) && (float) $threshold === (float) $profileTolerance)
            : ((float) $profileTolerance === 0.0);
        if (($profile['algorithm'] ?? null) !== 'NUMERIC_TOLERANCE'
            || !in_array($profile['uncertainty_model'] ?? null, self::UNCERTAINTY_MODELS, true)
            || ($criterion['uncertainty_model'] ?? null) !== ($profile['uncertainty_model'] ?? null)
            || ($profile['unit'] ?? null) !== ($criterion['unit'] ?? null)
            || !$toleranceValid
            || !$thresholdPinned) {
            return $this->criterionResult($id, 'NOT_EVALUATED', [[
                'code' => 'ACCEPTANCE_COMPARATOR_PROFILE_UNSUPPORTED_OR_INCONSISTENT',
            ]]);
        }

        $binding = $criterion['measurement_binding'] ?? null;
        if (!is_array($binding) || !is_array($binding['original'] ?? null) || !is_array($binding['replay'] ?? null)) {
            return $this->criterionResult($id, 'NOT_EVALUATED', [[
                'code' => 'MEASUREMENT_BINDING_INVALID',
            ]]);
        }
        if (($binding['original']['artifact_id'] ?? null) === ($binding['replay']['artifact_id'] ?? null)) {
            return $this->criterionResult($id, 'NOT_EVALUATED', [[
                'code' => 'ORIGINAL_AND_REPLAY_MEASUREMENTS_MUST_REFERENCE_DISTINCT_ARTIFACTS',
            ]]);
        }

        $left = $this->extractMeasurement($binding['original'], $original, $artifactBytes);
        $right = $this->extractMeasurement($binding['replay'], $replay, $artifactBytes);
        if ($left['status'] !== 'OK' || $right['status'] !== 'OK') {
            return $this->criterionResult($id, 'NOT_EVALUATED', array_merge($left['issues'], $right['issues']), [
                'original_source' => $left['source'] ?? null,
                'replay_source' => $right['source'] ?? null,
            ]);
        }

        if ($left['measurement']['unit'] !== $criterion['unit']
            || $right['measurement']['unit'] !== $criterion['unit']) {
            return $this->criterionResult($id, 'NOT_EVALUATED', [[
                'code' => 'ACCEPTANCE_MEASUREMENT_UNIT_MISMATCH',
                'expected_unit' => $criterion['unit'] ?? null,
                'original_unit' => $left['measurement']['unit'],
                'replay_unit' => $right['measurement']['unit'],
            ]]);
        }

        $model = $profile['uncertainty_model'];
        $uncertainty = $this->uncertaintyBounds($profile, $left['measurement'], $right['measurement']);
        if ($uncertainty['status'] !== 'OK') {
            return $this->criterionResult($id, 'NOT_EVALUATED', $uncertainty['issues']);
        }

        $decision = $this->decide(
            (string) ($criterion['operator'] ?? ''),
            $criterion['threshold'] ?? null,
            $left['measurement'],
            $right['measurement'],
            $uncertainty
        );
        if ($decision['status'] === 'UNSUPPORTED') {
            return $this->criterionResult($id, 'NOT_EVALUATED', [[
                'code' => 'ACCEPTANCE_OPERATOR_NOT_SUPPORTED_FOR_MEASUREMENT_MODEL',
                'operator' => $criterion['operator'] ?? null,
            ]]);
        }

        return $this->criterionResult(
            $id,
            $decision['status'],
            [],
            [
                'metric' => $criterion['metric'] ?? null,
                'operator' => $criterion['operator'] ?? null,
                'threshold' => $criterion['threshold'] ?? null,
                'unit' => $criterion['unit'] ?? null,
                'comparator_id' => $profile['comparator_id'],
                'comparator_version' => $profile['version'],
                'comparator_sha256' => $profile['sha256'],
                'uncertainty_model' => $model,
                'original' => $this->measurementEvidence($left['measurement'], $left['source']),
                'replay' => $this->measurementEvidence($right['measurement'], $right['source']),
                'uncertainty' => $uncertainty['details'],
                'decision' => $decision['details'],
            ]
        );
    }

    private function extractMeasurement(array $binding, array $record, array $artifactBytes): array
    {
        $artifactId = $binding['artifact_id'] ?? null;
        $pointer = $binding['json_pointer'] ?? null;
        if (!is_string($artifactId) || $artifactId === '' || !is_string($pointer) || !$this->validPointer($pointer)) {
            return ['status' => 'ERROR', 'issues' => [['code' => 'MEASUREMENT_ARTIFACT_REFERENCE_INVALID']]];
        }

        $outputs = $record['outputs'] ?? [];
        if (!is_array($outputs) || !array_is_list($outputs)) {
            return ['status' => 'ERROR', 'issues' => [['code' => 'MEASUREMENT_OUTPUT_LIST_INVALID']]];
        }
        $reference = null;
        foreach ($outputs as $output) {
            if (is_array($output) && ($output['artifact_id'] ?? null) === $artifactId) {
                if ($reference !== null) {
                    return ['status' => 'ERROR', 'issues' => [['code' => 'MEASUREMENT_ARTIFACT_REFERENCE_AMBIGUOUS']]];
                }
                $reference = $output;
            }
        }
        if (!is_array($reference) || !array_key_exists($artifactId, $artifactBytes) || !is_string($artifactBytes[$artifactId])) {
            return ['status' => 'ERROR', 'issues' => [['code' => 'MEASUREMENT_OUTPUT_ARTIFACT_NOT_FOUND', 'artifact_id' => $artifactId]]];
        }
        $bytes = $artifactBytes[$artifactId];
        $digest = hash('sha256', $bytes);
        if (!is_string($reference['sha256'] ?? null)
            || !hash_equals($reference['sha256'], $digest)
            || !is_int($reference['byte_length'] ?? null)
            || $reference['byte_length'] !== strlen($bytes)) {
            return ['status' => 'ERROR', 'issues' => [['code' => 'MEASUREMENT_ARTIFACT_INTEGRITY_MISMATCH', 'artifact_id' => $artifactId]]];
        }

        try {
            $document = json_decode($bytes, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return ['status' => 'ERROR', 'issues' => [['code' => 'MEASUREMENT_ARTIFACT_JSON_INVALID', 'artifact_id' => $artifactId]]];
        }
        $resolved = $this->resolvePointer($document, $pointer);
        if (!$resolved['found'] || !is_array($resolved['value'])) {
            return ['status' => 'ERROR', 'issues' => [['code' => 'MEASUREMENT_JSON_POINTER_NOT_FOUND_OR_NOT_OBJECT', 'artifact_id' => $artifactId, 'json_pointer' => $pointer]]];
        }
        $value = $resolved['value'];
        $number = $value['value'] ?? null;
        $unit = $value['unit'] ?? null;
        if ((!is_int($number) && !is_float($number)) || !is_finite((float) $number)
            || !is_string($unit) || $unit === '') {
            return ['status' => 'ERROR', 'issues' => [['code' => 'MEASUREMENT_VALUE_OR_UNIT_INVALID', 'artifact_id' => $artifactId, 'json_pointer' => $pointer]]];
        }
        $measurement = ['value' => (float) $number, 'unit' => $unit];
        if (array_key_exists('standard_uncertainty', $value)) {
            $u = $value['standard_uncertainty'];
            if ((!is_int($u) && !is_float($u)) || !is_finite((float) $u) || $u < 0) {
                return ['status' => 'ERROR', 'issues' => [['code' => 'MEASUREMENT_STANDARD_UNCERTAINTY_INVALID']]];
            }
            $measurement['standard_uncertainty'] = (float) $u;
        }
        return [
            'status' => 'OK',
            'issues' => [],
            'measurement' => $measurement,
            'source' => [
                'artifact_id' => $artifactId,
                'sha256' => $digest,
                'byte_length' => strlen($bytes),
                'json_pointer' => $pointer,
            ],
        ];
    }

    private function uncertaintyBounds(array $profile, array $left, array $right): array
    {
        $model = $profile['uncertainty_model'];
        if ($model === 'NONE') {
            if (array_key_exists('standard_uncertainty', $left) || array_key_exists('standard_uncertainty', $right)) {
                return ['status' => 'ERROR', 'issues' => [['code' => 'UNCERTAINTY_SUPPLIED_WITH_NONE_MODEL']]];
            }
            $uLeft = 0.0;
            $uRight = 0.0;
            $rho = 0.0;
        } else {
            $uLeft = $left['standard_uncertainty'] ?? null;
            $uRight = $right['standard_uncertainty'] ?? null;
            if ((!is_int($uLeft) && !is_float($uLeft)) || (!is_int($uRight) && !is_float($uRight))) {
                return ['status' => 'ERROR', 'issues' => [['code' => 'STANDARD_UNCERTAINTY_REQUIRED']]];
            }
            $rho = 0.0;
            if ($model === 'CORRELATED_STANDARD_UNCERTAINTY') {
                $rho = $profile['correlation_coefficient'] ?? null;
                if ((!is_int($rho) && !is_float($rho)) || !is_finite((float) $rho) || $rho < -1 || $rho > 1) {
                    return ['status' => 'ERROR', 'issues' => [['code' => 'CORRELATION_COEFFICIENT_INVALID']]];
                }
            }
        }
        $coverage = $model === 'NONE' ? 0.0 : ($profile['coverage_factor'] ?? null);
        if ((!is_int($coverage) && !is_float($coverage)) || !is_finite((float) $coverage) || $coverage < 0) {
            return ['status' => 'ERROR', 'issues' => [['code' => 'COVERAGE_FACTOR_INVALID']]];
        }
        $uLeft = (float) $uLeft;
        $uRight = (float) $uRight;
        $variance = ($uLeft ** 2) + ($uRight ** 2) - (2 * (float) $rho * $uLeft * $uRight);
        $combined = sqrt(max(0.0, $variance));
        $leftCoverage = (float) $coverage * $uLeft;
        $rightCoverage = (float) $coverage * $uRight;
        return [
            'status' => 'OK',
            'issues' => [],
            'left_interval' => [$left['value'] - $leftCoverage, $left['value'] + $leftCoverage],
            'right_interval' => [$right['value'] - $rightCoverage, $right['value'] + $rightCoverage],
            'difference_uncertainty' => (float) $coverage * $combined,
            'details' => [
                'uncertainty_model' => $model,
                'coverage_factor' => (float) $coverage,
                'correlation_coefficient' => (float) $rho,
                'combined_standard_uncertainty' => $combined,
                'left_interval' => [$left['value'] - $leftCoverage, $left['value'] + $leftCoverage],
                'right_interval' => [$right['value'] - $rightCoverage, $right['value'] + $rightCoverage],
            ],
        ];
    }

    private function decide(string $operator, mixed $threshold, array $left, array $right, array $uncertainty): array
    {
        $leftValue = $left['value'];
        $rightValue = $right['value'];
        [$leftLow, $leftHigh] = $uncertainty['left_interval'];
        [$rightLow, $rightHigh] = $uncertainty['right_interval'];

        if (in_array($operator, ['LTE', 'GTE'], true)) {
            if ((!is_int($threshold) && !is_float($threshold)) || !is_finite((float) $threshold)) {
                return ['status' => 'UNSUPPORTED', 'details' => []];
            }
            if ($operator === 'LTE') {
                $status = $rightHigh <= $threshold ? 'PASS' : ($rightLow > $threshold ? 'FAIL' : 'INDETERMINATE');
            } else {
                $status = $rightLow >= $threshold ? 'PASS' : ($rightHigh < $threshold ? 'FAIL' : 'INDETERMINATE');
            }
            return ['status' => $status, 'details' => ['observed_interval' => [$rightLow, $rightHigh]]];
        }

        if ($operator === 'ABS_DIFF_LTE') {
            if ((!is_int($threshold) && !is_float($threshold))
                || !is_finite((float) $threshold) || $threshold < 0) {
                return ['status' => 'UNSUPPORTED', 'details' => []];
            }
            $nominal = abs($rightValue - $leftValue);
            $allowance = $uncertainty['difference_uncertainty'];
            $minimum = max(0.0, $nominal - $allowance);
            $maximum = $nominal + $allowance;
            $status = $maximum <= $threshold ? 'PASS' : ($minimum > $threshold ? 'FAIL' : 'INDETERMINATE');
            return ['status' => $status, 'details' => [
                'absolute_difference_interval' => [$minimum, $maximum],
                'interval_method' => 'COVERAGE_INTERVAL_WITH_DECLARED_COVARIANCE',
            ]];
        }

        if ($operator === 'REL_DIFF_LTE') {
            if ((!is_int($threshold) && !is_float($threshold))
                || !is_finite((float) $threshold) || $threshold < 0) {
                return ['status' => 'UNSUPPORTED', 'details' => []];
            }
            if ($leftLow <= 0.0 && $leftHigh >= 0.0) {
                return ['status' => 'INDETERMINATE', 'details' => ['reason' => 'ORIGINAL_DENOMINATOR_INTERVAL_CONTAINS_ZERO']];
            }
            $corners = [];
            foreach ([$leftLow, $leftHigh] as $base) {
                foreach ([$rightLow, $rightHigh] as $candidate) {
                    $corners[] = abs($candidate - $base) / abs($base);
                }
            }
            $minimum = ($leftHigh >= $rightLow && $rightHigh >= $leftLow)
                ? 0.0
                : min($corners);
            $maximum = max($corners);
            $status = $maximum <= $threshold ? 'PASS' : ($minimum > $threshold ? 'FAIL' : 'INDETERMINATE');
            return ['status' => $status, 'details' => [
                'relative_difference_interval' => [$minimum, $maximum],
                'interval_method' => 'CONSERVATIVE_RECTANGULAR_INTERVAL',
            ]];
        }

        if (in_array($operator, ['EQ', 'NEQ'], true)) {
            if ($uncertainty['details']['uncertainty_model'] !== 'NONE') {
                return ['status' => 'UNSUPPORTED', 'details' => []];
            }
            if ((!is_int($threshold) && !is_float($threshold)) || !is_finite((float) $threshold)) {
                return ['status' => 'UNSUPPORTED', 'details' => []];
            }
            $equal = $rightValue === (float) $threshold;
            $pass = $operator === 'EQ' ? $equal : !$equal;
            return ['status' => $pass ? 'PASS' : 'FAIL', 'details' => ['observed_value' => $rightValue]];
        }

        if ($operator === 'IN_SET') {
            if (!is_array($threshold) || !array_is_list($threshold)
                || $uncertainty['details']['uncertainty_model'] !== 'NONE') {
                return ['status' => 'UNSUPPORTED', 'details' => []];
            }
            foreach ($threshold as $allowed) {
                if ((is_int($allowed) || is_float($allowed)) && is_finite((float) $allowed)) {
                    if ($rightValue === (float) $allowed) {
                        return ['status' => 'PASS', 'details' => ['observed_value' => $rightValue]];
                    }
                }
            }
            return ['status' => 'FAIL', 'details' => ['observed_value' => $rightValue]];
        }

        return ['status' => 'UNSUPPORTED', 'details' => []];
    }

    private function planDigestValid(array $plan): bool
    {
        $claimed = $plan['plan_sha256'] ?? null;
        if (!is_string($claimed) || preg_match('/^[a-f0-9]{64}$/', $claimed) !== 1) {
            return false;
        }
        $copy = $plan;
        unset($copy['plan_sha256']);
        try {
            return hash_equals($claimed, hash('sha256', ReplayPlanValidator::canonicalJson($copy)));
        } catch (\\Throwable) {
            return false;
        }
    }

    private function profileDigestValid(array $profile): bool
    {
        $claimed = $profile['sha256'] ?? null;
        if (!is_string($claimed) || preg_match('/^[a-f0-9]{64}$/', $claimed) !== 1) {
            return false;
        }
        $copy = $profile;
        unset($copy['sha256']);
        try {
            return hash_equals($claimed, hash('sha256', ReplayPlanValidator::canonicalJson($copy)));
        } catch (\\Throwable) {
            return false;
        }
    }

    private function measurementEvidence(array $measurement, array $source): array
    {
        return [
            'value' => $measurement['value'],
            'unit' => $measurement['unit'],
            'standard_uncertainty' => $measurement['standard_uncertainty'] ?? null,
            'source' => $source,
        ];
    }

    private function criterionResult(string $id, string $status, array $issues, array $details = []): array
    {
        return [
            'criterion_id' => $id,
            'status' => $status,
            'issues' => $issues,
            'details' => $details,
        ];
    }

    private function report(string $status, array $results, array $issues): array
    {
        return [
            'schema_id' => 'ithink.acceptance-criteria-evaluation',
            'schema_version' => '1.0.0',
            'evaluator_version' => self::VERSION,
            'status' => $status,
            'criterion_count' => count($results),
            'passed_count' => 0,
            'failed_count' => 0,
            'indeterminate_count' => 0,
            'not_evaluated_count' => count($results),
            'results' => $results,
            'issues' => $issues,
            'claims' => [
                'measurements_extracted_from_verified_output_bytes' => false,
                'all_declared_criteria_passed' => false,
                'scientific_validity_verified' => false,
                'measurement_origin_authenticated' => false,
            ],
        ];
    }

    private function resolvePointer(mixed $document, string $pointer): array
    {
        if ($pointer === '') {
            return ['found' => true, 'value' => $document];
        }
        $current = $document;
        foreach (explode('/', substr($pointer, 1)) as $rawToken) {
            $token = str_replace(['~1', '~0'], ['/', '~'], $rawToken);
            if (is_array($current)) {
                if (array_is_list($current)) {
                    if (!preg_match('/^(0|[1-9][0-9]*)$/', $token)) {
                        return ['found' => false, 'value' => null];
                    }
                    $index = (int) $token;
                    if (!array_key_exists($index, $current)) {
                        return ['found' => false, 'value' => null];
                    }
                    $current = $current[$index];
                } else {
                    if (!array_key_exists($token, $current)) {
                        return ['found' => false, 'value' => null];
                    }
                    $current = $current[$token];
                }
                continue;
            }
            return ['found' => false, 'value' => null];
        }
        return ['found' => true, 'value' => $current];
    }

    private function validPointer(string $pointer): bool
    {
        if ($pointer === '') {
            return true;
        }
        if ($pointer[0] !== '/') {
            return false;
        }
        return preg_match('/^(?:[^~]|~[01])*(?:\/(?:[^~]|~[01])*)*$/', $pointer) === 1;
    }
}
