<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaCandidateValidator.php';
require_once __DIR__ . '/RitaAlgorithmCatalog.php';

final class RitaExamples
{
    public function __construct(private PDO $pdo) {}

    public function run(string $id, string $version, array $in, string $actor): array
    {
        $encoded = json_encode($in);
        if ($encoded === false || strlen($encoded) > 12000) throw new MirProblem(413, 'PAYLOAD_TOO_LARGE', 'Примеры превышают 12000 байт.');
        if (count($in) !== 2 || !is_string($in['hash'] ?? null) || !preg_match('/^[a-f0-9]{64}$/D', $in['hash'])
            || !is_array($in['examples'] ?? null) || !array_is_list($in['examples']) || count($in['examples']) < 1 || count($in['examples']) > 20) {
            throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите хеш и от одного до двадцати примеров.');
        }
        $q = $this->pdo->prepare('SELECT content, content_hash FROM rita_algorithm_draft WHERE algorithm_id = :id AND version = :version');
        $q->execute(['id' => $id, 'version' => $version]);
        $row = $q->fetch(PDO::FETCH_ASSOC);
        if (!$row) throw new MirProblem(404, 'NOT_FOUND', 'Черновик не найден.');
        if (!hash_equals($row['content_hash'], hash('sha256', $row['content'])) || !hash_equals($row['content_hash'], $in['hash'])) throw new MirProblem(409, 'CONFLICT', 'Черновик изменился.');
        $draft = json_decode($row['content'], true, 512, JSON_THROW_ON_ERROR);
        $handler = RitaAlgorithmCatalog::get($id);
        if (($draft['algorithmId'] ?? null) !== $id || ($draft['version'] ?? null) !== $version || ($draft['sourceVersion'] ?? null) !== $handler['version'] || ($draft['sourceHash'] ?? null) !== $handler['sourceHash']) throw new MirProblem(409, 'CONFLICT', 'Версия или хеш обработчика изменились.');
        if (RitaCandidateValidator::validate($draft)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Некорректный или неподдерживаемый кандидат.');
        if ($draft['type'] === 'calculation' && $id === 'rita.engineer.beam') {
            $results = $this->beamExamples($draft, $in['examples']);
        } else {
            $formulas = $draft['config']['expressions'];
            $results = [];
            foreach ($in['examples'] as $example) {
                if (!is_array($example) || count($example) !== 2 || !is_array($example['input'] ?? null) || !is_array($example['expected'] ?? null)
                    || array_diff(array_keys($example['input']), $draft['inputs']) || array_diff($draft['inputs'], array_keys($example['input']))
                    || array_diff(array_keys($example['expected']), array_keys($formulas)) || array_diff(array_keys($formulas), array_keys($example['expected']))) throw new MirProblem(422, 'VALIDATION_ERROR', 'Входы и эталоны должны содержать все объявленные имена.');
                foreach ([$example['input'], $example['expected']] as $values) foreach ($values as $value) {
                    if ((!is_int($value) && !is_float($value)) || !is_finite((float)$value)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Значения примера должны быть конечными числами.');
                }
                $values = $example['input'];
                $eval = static function (string $name) use (&$eval, &$values, $formulas, $id): float {
                    if (array_key_exists($name, $values)) return (float)$values[$name];
                    foreach (RitaExpression::names($formulas[$name]) as $dep) if (array_key_exists($dep, $formulas)) $eval($dep);
                    return $values[$name] = RitaAlgorithmCatalog::invoke($id, ['src' => $formulas[$name], 'vars' => $values]);
                };
                $actual = []; $error = null;
                try { foreach (array_keys($formulas) as $name) $actual[$name] = $eval($name); }
                catch (InvalidArgumentException $e) { $error = $e->getMessage(); }
                $passed = $error === null;
                if ($passed) foreach ($example['expected'] as $name => $expected) if (abs($actual[$name] - $expected) > 1e-9 * max(1, abs($expected))) $passed = false;
                $results[] = ['input' => $example['input'], 'expected' => $example['expected'], 'actual' => $actual, 'passed' => $passed, 'error' => $error];
            }
        }
        $result = ['id' => bin2hex(random_bytes(16)), 'algorithmId' => $id, 'version' => $version, 'hash' => $in['hash'], 'handlerVersion' => $handler['version'], 'handlerHash' => $handler['sourceHash'], 'actor' => $actor, 'createdAt' => gmdate('c'), 'passed' => !in_array(false, array_column($results, 'passed'), true), 'examples' => $results];
        $json = json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        if (strlen($json) > 60000) throw new MirProblem(413, 'PAYLOAD_TOO_LARGE', 'Результат проверки превышает 60000 байт.');
        $insert = $this->pdo->prepare('INSERT INTO rita_algorithm_example_run (id, algorithm_id, version, draft_hash, handler_version, handler_hash, result_json) SELECT :run, algorithm_id, version, content_hash, :handler_version, :handler_hash, :result FROM rita_algorithm_draft WHERE algorithm_id = :id AND version = :version AND content_hash = :hash AND content = :content');
        $insert->execute(['run' => $result['id'], 'handler_version' => $handler['version'], 'handler_hash' => $handler['sourceHash'], 'result' => $json, 'id' => $id, 'version' => $version, 'hash' => $in['hash'], 'content' => $row['content']]);
        if ($insert->rowCount() !== 1) throw new MirProblem(409, 'CONFLICT', 'Черновик изменился во время проверки.');
        return $result;
    }

    /**
     * Примеры расчёта балки: входы передаются доверенному RitaEngineer::beam вместе с пределами версии,
     * эталон сравнивается по числовым полям результата. Неверный вход остаётся видимым провалом, не 500.
     */
    private function beamExamples(array $draft, array $examples): array
    {
        $limits = $draft['config']['limits'];
        $results = [];
        foreach ($examples as $example) {
            if (!is_array($example) || count($example) !== 2 || !is_array($example['input'] ?? null) || !is_array($example['expected'] ?? null)
                || array_diff(array_keys($example['input']), $draft['inputs']) || array_diff($draft['inputs'], array_keys($example['input']))
                || !$example['expected'] || array_is_list($example['expected'])) {
                throw new MirProblem(422, 'VALIDATION_ERROR', 'Входы и эталоны должны содержать все объявленные имена.');
            }
            foreach ($example['expected'] as $value) {
                if ((!is_int($value) && !is_float($value)) || !is_finite((float)$value)) throw new MirProblem(422, 'VALIDATION_ERROR', 'Эталоны должны быть конечными числами.');
            }
            $actual = []; $error = null;
            try { $actual = RitaAlgorithmCatalog::invoke('rita.engineer.beam', ['input' => array_merge($example['input'], $limits)]); }
            catch (Throwable $e) { $error = $e->getMessage(); }
            $passed = $error === null;
            if ($passed) foreach ($example['expected'] as $name => $expected) {
                if (!array_key_exists($name, $actual) || !is_numeric($actual[$name])
                    || abs((float)$actual[$name] - $expected) > 1e-9 * max(1, abs($expected))) { $passed = false; break; }
            }
            $results[] = ['input' => $example['input'], 'expected' => $example['expected'], 'actual' => $actual, 'passed' => $passed, 'error' => $error];
        }
        return $results;
    }
}
