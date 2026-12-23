<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Strict normalization and case-by-case comparison of submitted evaluation
 * run reports. Improvements on some cases never hide a regression on another;
 * external reports are never treated as provenance proof and activation is
 * never allowed by comparison.
 */
final class EvaluationRunComparator
{
    public const FORMAT = 'ithink-quality-run/1';
    public const COMPARISON_FORMAT = 'ithink-quality-comparison/1';
    public const MAX_CASES = 500;

    /**
     * @param array<string,mixed> $run
     * @return array<string,mixed>
     */
    public static function normalize(array $run): array
    {
        $suite = $run['suite'] ?? null;
        $environment = $run['environment'] ?? null;
        $rows = $run['cases'] ?? null;
        if (($run['format'] ?? null) !== self::FORMAT
            || !is_array($suite)
            || !is_array($environment)
            || !is_array($rows)
            || !array_is_list($rows)
            || count($rows) > self::MAX_CASES
            || !is_bool($run['complete'] ?? null)
        ) {
            throw new InvalidArgumentException('Invalid evaluation report format: ' . 'format, complete, suite, environment and cases list are required.');
        }
        $id = $suite['id'] ?? null;
        if (!is_string($id) || preg_match('/^[A-Za-z0-9_.:-]{1,80}$/D', $id) !== 1) {
            throw new InvalidArgumentException('Invalid suite identifier.');
        }
        foreach (['hash', 'evaluator_hash'] as $field) {
            $hash = $suite[$field] ?? null;
            if (!is_string($hash) || preg_match('/^[a-f0-9]{64}$/D', $hash) !== 1) {
                throw new InvalidArgumentException('Invalid suite hash or evaluator hash.');
            }
        }
        $total = $suite['total'] ?? null;
        if (!is_int($total) || $total < 1 || $total > self::MAX_CASES) {
            throw new InvalidArgumentException('Invalid suite total case count.');
        }
        $artifactHash = $run['artifact_hash'] ?? null;
        if (!is_string($artifactHash) || preg_match('/^[a-f0-9]{64}$/D', $artifactHash) !== 1) {
            throw new InvalidArgumentException('Invalid artifact hash.');
        }
        foreach (['runtime', 'platform', 'storage'] as $field) {
            $envValue = $environment[$field] ?? null;
            if (!is_string($envValue) || $envValue === '' || strlen($envValue) > 80) {
                throw new InvalidArgumentException('Invalid environment field: ' . $field);
            }
        }
        $budget = $environment['budget'] ?? null;
        if (!is_int($budget) || $budget < 1 || $budget > 10000000) {
            throw new InvalidArgumentException('Invalid environment budget.');
        }
        $cases = [];
        foreach ($rows as $row) {
            if (!is_array($row)
                || !is_string($row['id'] ?? null)
                || preg_match('/^[A-Za-z][A-Za-z0-9_.:-]{0,79}$/D', $row['id']) !== 1
                || !in_array($row['status'] ?? null, ['pass', 'fail', 'error', 'skipped'], true)
                || isset($cases[$row['id']])
            ) {
                throw new InvalidArgumentException('Invalid or duplicate evaluation case.');
            }
            $cases[$row['id']] = $row['status'];
        }
        if (count($cases) > $total || (($run['complete'] === true) && count($cases) !== $total)) {
            throw new InvalidArgumentException('Case count does not match suite total.');
        }
        ksort($cases, SORT_STRING);
        return [
            'format' => self::FORMAT,
            'suite' => [
                'id' => $id,
                'hash' => $suite['hash'],
                'evaluator_hash' => $suite['evaluator_hash'],
                'total' => $total,
            ],
            'environment' => [
                'runtime' => $environment['runtime'],
                'platform' => $environment['platform'],
                'storage' => $environment['storage'],
                'budget' => $budget,
            ],
            'artifact_hash' => $artifactHash,
            'complete' => $run['complete'],
            'cases' => $cases,
        ];
    }

    /**
     * @param array<string,mixed> $input {base, candidate}
     * @return array<string,mixed>
     */
    public function compare(array $input): array
    {
        $baseInput = $input['base'] ?? null;
        $candidateInput = $input['candidate'] ?? null;
        if (!is_array($baseInput) || !is_array($candidateInput)) {
            throw new InvalidArgumentException('base and candidate must be arrays.');
        }
        $base = self::fromStored($baseInput);
        $candidate = self::fromStored($candidateInput);
        $result = [
            'format' => self::COMPARISON_FORMAT,
            'verdict' => 'insufficient_evidence',
            'reason' => '',
            'suite' => $base['suite'],
            'baseline_artifact' => $base['artifact_hash'],
            'candidate_artifact' => $candidate['artifact_hash'],
            'improved' => [],
            'regressed' => [],
            'incomplete' => [],
            'baseline_passed' => null,
            'candidate_passed' => null,
            'total' => $base['suite']['total'],
            'source' => 'submitted_reports',
            'verified' => false,
            'activation_allowed' => false,
        ];
        if ($base['suite'] !== $candidate['suite'] || $base['environment'] !== $candidate['environment']) {
            $result['verdict'] = 'not_comparable';
            $result['reason'] = 'different_suite_or_environment';
            return $result;
        }
        if (array_keys($base['cases']) !== array_keys($candidate['cases'])) {
            $result['verdict'] = 'not_comparable';
            $result['reason'] = 'different_cases';
            return $result;
        }
        $result['baseline_passed'] = 0;
        $result['candidate_passed'] = 0;
        foreach ($base['cases'] as $caseId => $baseStatus) {
            $candidateStatus = $candidate['cases'][$caseId];
            if ($baseStatus === 'pass') {
                $result['baseline_passed']++;
            }
            if ($candidateStatus === 'pass') {
                $result['candidate_passed']++;
            }
            if (!in_array($baseStatus, ['pass', 'fail'], true) || !in_array($candidateStatus, ['pass', 'fail'], true)) {
                $result['incomplete'][] = $caseId;
            } elseif ($baseStatus === 'pass' && $candidateStatus === 'fail') {
                $result['regressed'][] = $caseId;
            } elseif ($baseStatus === 'fail' && $candidateStatus === 'pass') {
                $result['improved'][] = $caseId;
            }
        }
        if ($base['artifact_hash'] === $candidate['artifact_hash'] && $base['cases'] !== $candidate['cases']) {
            $result['verdict'] = 'inconsistent';
            $result['reason'] = 'same_artifact_different_results';
        } elseif ($result['regressed'] !== []) {
            $result['verdict'] = 'regressed';
            $result['reason'] = 'case_regression';
        } elseif (!$base['complete'] || !$candidate['complete'] || $result['incomplete'] !== []) {
            $result['reason'] = 'incomplete_run';
        } elseif ($result['improved'] !== []) {
            $result['verdict'] = 'improved';
            $result['reason'] = 'no_regressions_on_reported_cases';
        } else {
            $result['verdict'] = 'equal';
            $result['reason'] = 'no_case_improved';
        }
        return $result;
    }

    /**
     * Re-validate a stored report; corruption never becomes a successful check.
     *
     * @param array<string,mixed> $run
     * @return array<string,mixed>
     */
    private static function fromStored(array $run): array
    {
        if (!is_array($run['cases'] ?? null)) {
            throw new InvalidArgumentException('Corrupted cases map.');
        }
        $cases = $run['cases'];
        $rows = [];
        if (array_is_list($cases) && $cases !== [] && is_array($cases[0] ?? null) && array_key_exists('id', $cases[0])) {
            $rows = $cases;
        } else {
            foreach ($cases as $id => $status) {
                $rows[] = ['id' => (string) $id, 'status' => $status];
            }
        }
        $run['cases'] = $rows;
        return self::normalize($run);
    }
}
