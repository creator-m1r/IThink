<?php
declare(strict_types=1);

/**
 * Приёмка слоя детерминирования логики.
 *
 * Проверяет не «похожесть ответа», а воспроизводимость хода:
 * тот же вход и та же SQL-база дают тот же logic_sha256, каждый шаг
 * записан в dl_step, у шага есть правило и свидетельство, пробелы
 * не выдаются за доказанное знание. Нейросеть не вызывается.
 */

$root = dirname(__DIR__, 2);
$dir = sys_get_temp_dir() . '/logic-luna-' . getmypid() . '-' . bin2hex(random_bytes(4));
if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
    fwrite(STDERR, "не создать временный каталог\n");
    exit(1);
}

$results = [];
$failures = [];
$check = static function (bool $ok, string $name, mixed $detail = null) use (&$results, &$failures): void {
    $results[] = ['name' => $name, 'ok' => $ok, 'detail' => $detail];
    if (!$ok) {
        $failures[] = $name . ($detail === null ? '' : ': '
            . (is_scalar($detail) ? (string)$detail : json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)));
    }
};

require_once __DIR__ . '/graph-review-fixture.php';
require_once $root . '/Rita/tools/graph/morph-luna-product.php';
require_once $root . '/Rita/tools/graph/logic-luna.php';

try {
    $fixture = graphReviewFixture($dir . '/fixture');
    $product = $dir . '/product.sqlite';
    mlpImport($fixture['model'], null, $fixture['rules'], null, $product);
    $db = dllOpen($product);

    $text = 'Привет, мир!';
    $first = dllAnalyze($db, $text);
    $second = dllAnalyze($db, $text);
    $check(($first['schema'] ?? '') === DLL_SCHEMA, 'схема хода');
    $check(($first['status'] ?? '') !== 'failed', 'разбор не провален');
    $check(count($first['steps']) >= 15, 'шагов достаточно', count($first['steps']));
    $check($first['logic_sha256'] === $second['logic_sha256'], 'два прогона дают один хеш');
    $check($first['token_ids'] !== [], 'токены получены');
    $check(count($first['steps']) === count($second['steps']), 'число шагов стабильно');

    $ruleCodes = [];
    foreach ($db->query('SELECT code FROM rl_rule') as $row) $ruleCodes[(string)$row['code']] = true;
    $missing = [];
    $noEvidence = [];
    $ordered = true;
    $expected = 1;
    foreach ($first['steps'] as $step) {
        if (!isset($ruleCodes[$step['code']])) $missing[] = $step['code'];
        if (trim((string)$step['evidence']) === '') $noEvidence[] = $step['code'];
        // ord появляется только при записи; в памяти порядок задан массивом.
    }
    $check($missing === [], 'у каждого шага есть правило в SQL', $missing);
    $check($noEvidence === [], 'у каждого правила есть свидетельство', $noEvidence);

    $runId = dllStore($db, $first);
    $check($runId > 0, 'ход записан', $runId);
    $stored = dllLoadRun($db, $runId);
    $check($stored['logic_sha256'] === $first['logic_sha256'], 'хеш сохранён без изменений');
    $check(dllHash($stored) === $stored['logic_sha256'], 'хеш пересчитывается из SQL');
    $check(count($stored['steps']) === count($first['steps']), 'шаги сохранены все');
    $check(count($stored['results']) === count($first['results']), 'результаты сохранены все');
    foreach ($stored['steps'] as $step) {
        if ((int)$step['ord'] !== $expected++) { $ordered = false; }
    }
    $check($ordered, 'порядок шагов сохранён');
    $check(in_array('morphology_unavailable', array_column($stored['gaps'], 'code'), true),
        'отсутствие морфологии записано как пробел');

    $other = dllAnalyze($db, '2 + 2 =');
    $check($other['logic_sha256'] !== $first['logic_sha256'], 'другой вход — другой хеш');
    dllStore($db, $other);

    $report = dllCheck($db, [$text, '2 + 2 =', 'Что такое вода?']);
    $check(($report['ok'] ?? false) === true, 'проверка детерминизма пройдена');
    $check(($report['stored_hash_ok'] ?? false) === true, 'записанный хеш проверен');
    $check(($report['stored_runs'] ?? 0) >= 2, 'записи видны в SQL', $report['stored_runs'] ?? null);

    $stats = dllStats($db);
    $check(($stats['runs'] ?? 0) >= 2, 'статистика читает ходы');
    $check(($stats['steps'] ?? 0) === array_sum($stats['step_codes']), 'статистика шагов согласована');

    $catalog = dllCatalog($db);
    $categories = array_keys($catalog['categories']);
    foreach (['codec', 'rules', 'product', 'logic'] as $category) {
        $check(in_array($category, $categories, true), 'каталог SQL: ' . $category);
    }
    $catalogRows = (int)$db->query('SELECT COUNT(*) FROM dl_catalog')->fetchColumn();
    $check($catalogRows === $catalog['tables'], 'каталог записан в SQL', $catalogRows);

    $freshProduct = $dir . '/fresh.sqlite';
    mlpImport($fixture['model'], null, $fixture['rules'], null, $freshProduct);
    $fresh = dllCheck(dllOpen($freshProduct), [$text]);
    $check(array_key_exists('stored_hash_ok', $fresh) && $fresh['stored_hash_ok'] === null,
        'без записей хеш не объявлен проверенным');
    $check(($fresh['ok'] ?? false) === true, 'проверка без записей проходит');

    $trace = dllTrace($stored);
    $check(str_contains($trace, 'logic_sha256') || str_contains($trace, $first['logic_sha256']), 'след читается человеком');

    $rows = (int)$db->query('SELECT COUNT(*) FROM dl_gap')->fetchColumn();
    $check($rows > 0, 'пробелы лежат отдельной таблицей', $rows);
} catch (Throwable $e) {
    $check(false, 'исключение', $e->getMessage());
}

foreach ($results as $result) {
    if (!$result['ok']) fwrite(STDERR, 'FAIL: ' . $result['name'] . "\n");
}
if ($failures !== []) {
    fwrite(STDERR, 'logic-luna: ' . count($failures) . ' ошибок: ' . implode('; ', $failures) . "\n");
    exit(1);
}
fwrite(STDOUT, 'logic-luna: ok (' . count($results) . " проверок)\n");
