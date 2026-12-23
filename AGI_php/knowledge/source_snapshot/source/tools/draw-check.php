<?php
declare(strict_types=1);

/**
 * Проверка строк rita_draw_rule одной задачи (D-322r, docs/product/DRAWING_RULES.md): договор, ссылка на стандарт, числа,
 * порядок шагов. Верность значений здесь не доказывается: её подтверждает человек по тексту стандарта (verified).
 *   php Rita/tools/draw-check.php dg1-1 [--min=60]
 */
require __DIR__ . '/../brain/knowledge/rules/RitaDrawRules.php';

$task = (string)($argv[1] ?? '');
if (!preg_match('/^d[glrs]\d+-\d+$/', $task)) { echo "нужна задача вида dg1-1, ds1-1, dl1-1 или dr1-1\n"; exit(2); }
// Слепая перепроверка: ответ на каждый вопрос, и только ответ.
if (str_starts_with($task, 'dr')) {
    $root = dirname(__DIR__); $k = substr($task, -1);
    $q = json_decode((string)@file_get_contents("$root/tests/draw-recheck/dg$k.json"), true);
    $a = json_decode((string)@file_get_contents("$root/tests/draw-answers/$task.json"), true);
    if (!is_array($q) || !is_array($a)) { echo "нет вопросов или ответов $task\n"; exit(1); }
    $left = array_diff(array_column($q, 'id'), array_keys($a));
    if ($left) { echo 'без ответа: ', implode(' ', array_slice($left, 0, 20)), "\nИтог: ошибок ", count($left), "\n"; exit(1); }
    echo "Итог: ошибок нет. $task: ответов ", count($a), "\n"; exit(0);
}
$links = str_starts_with($task, 'dl');
$file = dirname(__DIR__) . ($links ? "/kb/99-draw-links-$task.sql" : "/kb/99-draw-$task.sql");
if (!is_file($file)) { echo "нет файла $file\n"; exit(1); }
// Только схема и файлы правил: проверка работает и в песочнице исполнителя, где остального проекта нет.
$pdo = new PDO('sqlite::memory:'); $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$mem = new class($pdo) { public function __construct(private PDO $p) {} public function rows(string $q, array $a = []): array { $s = $this->p->prepare($q); $s->execute($a); return $s->fetchAll(PDO::FETCH_ASSOC); } };
try { foreach ([...glob(dirname(__DIR__) . '/kb/99-design-00-schema.sql') ?: [], ...glob(dirname(__DIR__) . '/kb/99-draw-*.sql') ?: []] as $f) $pdo->exec((string)file_get_contents($f)); }
catch (Throwable $e) { echo 'файл правил не читается: ', $e->getMessage(), "\n"; exit(1); }

if ($links) {
    $err = [];
    $rows = $mem->rows('SELECT * FROM rita_rule_link WHERE id LIKE ? ORDER BY id', [$task . '-%']);
    if (count($rows) < 40) $err[] = 'связей меньше 40: ' . count($rows);
    $known = array_flip(array_column($mem->rows("SELECT DISTINCT code FROM rita_draw_rule WHERE code <> ''"), 'code'));
    $keys = array_column($mem->rows('SELECT key_name FROM rita_draw_key'), 'key_name');
    $req = [];
    foreach ($rows as $r) {
        $tag = "{$r['id']} {$r['from_code']} → {$r['to_code']}";
        if (!in_array($r['relation'], ['requires', 'overrides', 'conflicts'], true)) $err[] = "$tag: связь только requires, overrides, conflicts";
        foreach (['from_code', 'to_code'] as $f) if (!isset($known[$r[$f]])) $err[] = "$tag: нет правила {$r[$f]}";
        if ((int)$r['verified'] !== 0) $err[] = "$tag: verified ставит только человек";
        if (mb_strlen((string)$r['why']) < 5) $err[] = "$tag: нужна причина";
        $cond = RitaDrawRules::parse((string)$r['cond']);
        if ($cond === null) $err[] = "$tag: условие не машинное";
        else foreach ($cond as [$k]) if (!in_array($k, $keys, true)) $err[] = "$tag: нет ключа условия $k";
        if ($r['relation'] === 'requires') $req[$r['from_code']][] = $r['to_code'];
    }
    // Круг в requires: правило не может требовать само себя через других.
    $walk = function (string $c, array $path) use (&$walk, &$err, $req) {
        if (isset($path[$c])) { $err[] = "круг связей через $c"; return; }
        foreach ($req[$c] ?? [] as $n) $walk($n, $path + [$c => true]);
    };
    foreach (array_keys($req) as $c) $walk((string)$c, []);
    if ($err) { echo implode("\n", array_slice(array_unique($err), 0, 40)), "\nИтог: ошибок ", count($err), "\n"; exit(1); }
    echo "Итог: ошибок нет. $task: связей ", count($rows), "\n"; exit(0);
}

$rows = $mem->rows('SELECT * FROM rita_draw_rule WHERE id LIKE ? ORDER BY id', [$task . '-%']);
$err = [];
if (count($rows) < 60) $err[] = 'строк меньше 60: ' . count($rows);
$units = ['', 'mm', 'deg', 's', 'ratio', 'h', 'pct', 'count', 'mpa', 'hb', 'hrc', 'kw', 'rpm', 'nm', 'kg', 'um', 'degc', 'mps', 'n', 'kn', 'bar', 'hz', 'db', 'm', 'm3h', 'th', 'kgm3', 'h_life'];
$procs = [];
$keys = array_column($mem->rows('SELECT key_name FROM rita_draw_key'), 'key_name');
foreach ($rows as $r) {
    $tag = "{$r['id']} «{$r['subject']}»";
    if (!preg_match('/^' . $task . '-\d{3}$/', $r['id'])) $err[] = "$tag: адрес не вида $task-001";
    if (!in_array($r['kind'], ['value', 'rule', 'step'], true)) $err[] = "$tag: вид только value, rule, step";
    if (preg_match('/от\.\.до|^\.\.|\.\.$/u', (string)$r['value'])) $err[] = "$tag: вместо значения заполнитель: подставь числа, например 10..40, или sure = 0 и пустое значение с причиной в note";
    if (!in_array($r['system'], ['ESKD', 'ISO', 'BOTH'], true)) $err[] = "$tag: система только ESKD, ISO, BOTH";
    if (!in_array($r['unit'], $units, true)) $err[] = "$tag: единица не из списка";
    // Нормы: ГОСТ, ISO и своды правил и отраслевые нормы (D-334r: «всё, что есть в ГОСТ, ЕСКД, ISO, СП, ВСН»).
    if (!preg_match('/^((ГОСТ( Р)? (ЕН )?(ИСО |IEC |МЭК )?[\d.]+(-\d+)*(-\d{2,4})?)|ISO( \/ ?IEC)? \d+(-\d+)*(:\d{4})?|IEC \d+(-\d+)*(:\d{4})?|(СП|СНиП|ВСН|РД|ОСТ|ТР ТС|ТР ЕАЭС|ПБ|СанПиН|ПУЭ|DIN|EN|ASME|ГОСТ ISO) [\w.\-\/ ]+)( ?\/ ?(ГОСТ|ISO|СП) .+)?$/u', $r['standard'])) $err[] = "$tag: ссылка на стандарт не распознана: {$r['standard']}";
    if ($r['kind'] === 'value' && ($r['value'] === '' || $r['param'] === '')) $err[] = "$tag: значению нужны param и value";
    if ($r['kind'] === 'value' && preg_match('/\d/', $r['value']) && $r['unit'] === '' && !preg_match('/^\d+:\d+(;\s*\d+:\d+)*$/', $r['value'])) $err[] = "$tag: у числа нет единицы";
    if ($r['kind'] !== 'value' && mb_strlen($r['action']) < 10) $err[] = "$tag: правилу и шагу нужно действие";
    if ($r['kind'] !== 'step' && !preg_match('/^[a-z]+(\.[a-z0-9_]+)+$/', $r['code'])) $err[] = "$tag: код вида dimension.first_line_offset: {$r['code']}";
    $cond = RitaDrawRules::parse((string)$r['cond']);
    if ($cond === null) $err[] = "$tag: условие не машинное: {$r['cond']}";
    else foreach ($cond as [$k]) if (!in_array($k, $keys, true)) $err[] = "$tag: нет ключа условия $k";
    foreach (array_filter(explode(' ', (string)$r['needs'])) as $n) if (!preg_match('/^[a-z]+(\.[a-z0-9_]+)+$/', $n)) $err[] = "$tag: в needs не код: $n";
    if ($r['kind'] === 'step') { if ($r['proc'] === '' || (int)$r['step'] < 1) $err[] = "$tag: шагу нужны proc и step"; else $procs[$r['proc']][] = (int)$r['step']; }
    if ((int)$r['verified'] !== 0) $err[] = "$tag: verified ставит только человек";
}
// Контрольный набор: значения, известные точно. Мимо — задача не принимается; значение не подсказываем.
$golden = json_decode((string)file_get_contents(dirname(__DIR__) . '/tests/draw-golden.json'), true)[$task] ?? [];
foreach ($golden as $g) {
    $found = array_values(array_filter($rows, fn($r) => $r['code'] === $g['code'] && trim((string)$r['cond']) === $g['cond']));
    if (!$found) { $err[] = "контроль: нет строки {$g['code']}" . ($g['cond'] ? " при {$g['cond']}" : ''); continue; }
    preg_match_all('/\d+(?:[.,]\d+)?(?::\d+(?:[.,]\d+)?)?/', str_replace(',', '.', (string)$found[0]['value']), $m);
    foreach ($g['has'] as $want) if (!in_array((string)$want, $m[0], true)) { $err[] = "контроль: значение {$g['code']} неверно или неполно"; break; }
}
foreach ($procs as $name => $steps) { sort($steps); if ($steps !== range(1, count($steps))) $err[] = "алгоритм $name: шаги идут с разрывами"; }
$dup = $mem->rows('SELECT code, cond, system, COUNT(*) AS c FROM rita_draw_rule WHERE id LIKE ? AND code <> \'\' GROUP BY code, cond, system HAVING c > 1', [$task . '-%']);
foreach ($dup as $d) $err[] = "повтор: {$d['code']} при «{$d['cond']}» ({$d['system']})";
if ($err) { echo implode("\n", array_slice($err, 0, 40)), "\nИтог: ошибок ", count($err), "\n"; exit(1); }
$sure = count(array_filter($rows, fn($r) => (int)$r['sure'] === 1));
echo "Итог: ошибок нет. $task: строк ", count($rows), ", уверенных $sure\n";
