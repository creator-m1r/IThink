<?php
declare(strict_types=1);

/**
 * Сравнение результатов одного и того же эталона (35-CONSCIOUSNESS, раздел 2).
 * Сравниваются случаи по отдельности: успех на одних не скрывает регрессию на других.
 * Полученные извне отчёты не считаются подтверждением происхождения и не активируют изменения.
 */
final class RitaQuality
{
    public const FORMAT = 'rita-quality-run/1';
    private const MAX_CASES = 500;

    /** Проверить и оставить только данные, нужные для сравнения; тексты и ответы не сохраняются. */
    public static function normalize(array $run): array
    {
        $suite = $run['suite'] ?? null; $env = $run['environment'] ?? null; $rows = $run['cases'] ?? null;
        if (($run['format'] ?? null) !== self::FORMAT || !is_array($suite) || !is_array($env) || !is_array($rows)
            || !array_is_list($rows) || count($rows) > self::MAX_CASES || !is_bool($run['complete'] ?? null)) {
            throw new InvalidArgumentException('Неверный формат отчёта проверки.');
        }
        $id = $suite['id'] ?? null;
        if (!is_string($id) || !preg_match('/^[A-Za-z0-9_.:-]{1,80}$/D', $id)) throw new InvalidArgumentException('Неверный идентификатор набора.');
        foreach (['hash', 'evaluator_hash'] as $field) if (!is_string($suite[$field] ?? null) || !preg_match('/^[a-f0-9]{64}$/D', $suite[$field])) {
            throw new InvalidArgumentException('Неверный отпечаток набора или проверяющего.');
        }
        if (!is_int($suite['total'] ?? null) || $suite['total'] < 1 || $suite['total'] > self::MAX_CASES) throw new InvalidArgumentException('Неверное число случаев набора.');
        if (!is_string($run['artifact_hash'] ?? null) || !preg_match('/^[a-f0-9]{64}$/D', $run['artifact_hash'])) throw new InvalidArgumentException('Неверный отпечаток проверяемой версии.');
        foreach (['runtime', 'platform', 'storage'] as $field) if (!is_string($env[$field] ?? null) || $env[$field] === '' || strlen($env[$field]) > 80) {
            throw new InvalidArgumentException('Не указана среда проверки.');
        }
        if (!is_int($env['budget'] ?? null) || $env['budget'] < 1 || $env['budget'] > 10000000) throw new InvalidArgumentException('Неверный бюджет проверки.');
        $cases = [];
        foreach ($rows as $row) {
            if (!is_array($row) || !is_string($row['id'] ?? null) || !preg_match('/^[A-Za-z][A-Za-z0-9_.:-]{0,79}$/D', $row['id'])
                || !in_array($row['status'] ?? null, ['pass', 'fail', 'error', 'skipped'], true) || isset($cases[$row['id']])) {
                throw new InvalidArgumentException('Неверный или повторный случай проверки.');
            }
            $cases[$row['id']] = $row['status'];
        }
        if (count($cases) > $suite['total'] || ($run['complete'] && count($cases) !== $suite['total'])) throw new InvalidArgumentException('Число случаев не совпадает с набором.');
        ksort($cases, SORT_STRING);
        return ['format' => self::FORMAT, 'suite' => ['id' => $id, 'hash' => $suite['hash'], 'evaluator_hash' => $suite['evaluator_hash'], 'total' => $suite['total']],
            'environment' => ['runtime' => $env['runtime'], 'platform' => $env['platform'], 'storage' => $env['storage'], 'budget' => $env['budget']],
            'artifact_hash' => $run['artifact_hash'], 'complete' => $run['complete'], 'cases' => $cases];
    }

    /** @param array $base нормализованный отчёт @param array $candidate нормализованный отчёт */
    public static function compare(array $base, array $candidate): array
    {
        $base = self::fromStored($base); $candidate = self::fromStored($candidate);
        $result = ['format' => 'rita-quality-comparison/1', 'verdict' => 'insufficient_evidence', 'reason' => '',
            'suite' => $base['suite'], 'baseline_artifact' => $base['artifact_hash'], 'candidate_artifact' => $candidate['artifact_hash'],
            'improved' => [], 'regressed' => [], 'incomplete' => [], 'baseline_passed' => null, 'candidate_passed' => null,
            'total' => $base['suite']['total'], 'source' => 'submitted_reports', 'verified' => false, 'activation_allowed' => false];
        if ($base['suite'] !== $candidate['suite'] || $base['environment'] !== $candidate['environment']) {
            $result['verdict'] = 'not_comparable'; $result['reason'] = 'different_suite_or_environment'; return $result;
        }
        if (array_keys($base['cases']) !== array_keys($candidate['cases'])) {
            $result['verdict'] = 'not_comparable'; $result['reason'] = 'different_cases'; return $result;
        }
        $result['baseline_passed'] = 0; $result['candidate_passed'] = 0;
        foreach ($base['cases'] as $id => $a) {
            $b = $candidate['cases'][$id];
            if ($a === 'pass') $result['baseline_passed']++;
            if ($b === 'pass') $result['candidate_passed']++;
            if (!in_array($a, ['pass', 'fail'], true) || !in_array($b, ['pass', 'fail'], true)) $result['incomplete'][] = $id;
            elseif ($a === 'pass' && $b === 'fail') $result['regressed'][] = $id;
            elseif ($a === 'fail' && $b === 'pass') $result['improved'][] = $id;
        }
        if ($base['artifact_hash'] === $candidate['artifact_hash'] && $base['cases'] !== $candidate['cases']) {
            $result['verdict'] = 'inconsistent'; $result['reason'] = 'same_artifact_different_results';
        } elseif ($result['regressed'] !== []) {
            $result['verdict'] = 'regressed'; $result['reason'] = 'case_regression';
        } elseif (!$base['complete'] || !$candidate['complete'] || $result['incomplete'] !== []) {
            $result['reason'] = 'incomplete_run';
        } elseif ($result['improved'] !== []) {
            $result['verdict'] = 'improved'; $result['reason'] = 'no_regressions_on_reported_cases';
        } else {
            $result['verdict'] = 'equal'; $result['reason'] = 'no_case_improved';
        }
        return $result;
    }

    /** Повторно проверить отчёт, восстановленный из памяти: повреждение не становится успешной проверкой. */
    private static function fromStored(array $run): array
    {
        if (!is_array($run['cases'] ?? null)) throw new InvalidArgumentException('Повреждён список случаев.');
        $cases = [];
        foreach ($run['cases'] as $id => $status) $cases[] = ['id' => (string)$id, 'status' => $status];
        $run['cases'] = $cases;
        return self::normalize($run);
    }
}
