<?php
declare(strict_types=1);

/**
 * Слепая перепроверка правил (D-324r): вопросы без значений и сравнение с ответами, данными независимо.
 *   php Rita/tools/draw-recheck.php export <папка с 99-draw-dg*.sql> <куда>   вопросы по дорожкам: dg1.json…
 *   php Rita/tools/draw-recheck.php compare <папка правил> <папка ответов>   совпало, разошлось, «?»; разошлось — в разбор
 * Разбирает файлы правил загрузкой в память, сравнивает числа значения. Совпадение — не доказательство: сверку делает человек.
 */
require __DIR__ . '/../brain/knowledge/rules/RitaDrawRules.php';

[$cmd, $rules, $out] = [$argv[1] ?? '', $argv[2] ?? '', $argv[3] ?? ''];
$p = new PDO('sqlite::memory:'); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$schema = (string)file_get_contents(__DIR__ . '/../kb/99-draw-00-schema.sql');
$p->exec($schema);
foreach (glob("$rules/99-draw-dg*.sql") ?: [] as $f) $p->exec((string)file_get_contents($f));
$rows = $p->query("SELECT * FROM rita_draw_rule WHERE kind = 'value' ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$lane = fn(array $r) => substr((string)$r['id'], 0, 3);

if ($cmd === 'export') {
    @mkdir($out, 0777, true);
    $by = [];
    foreach ($rows as $r) $by[$lane($r)][] = ['id' => $r['id'], 'subject' => $r['subject'], 'param' => $r['param'], 'unit' => $r['unit'], 'cond' => $r['cond'], 'standard' => $r['standard']];
    foreach ($by as $k => $q) file_put_contents("$out/$k.json", json_encode($q, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    echo 'вопросов: ', count($rows), "\n";
    exit(0);
}
$nums = function (string $v) { preg_match_all('/\d+(?:\.\d+)?(?::\d+(?:\.\d+)?)?/', str_replace(',', '.', $v), $m); sort($m[0]); return $m[0]; };
$ans = [];
foreach (glob("$out/dr1-*.json") ?: [] as $f) $ans += (array)json_decode((string)file_get_contents($f), true);
$same = 0; $unknown = 0; $bad = [];
foreach ($rows as $r) {
    $a = (string)($ans[$r['id']] ?? '?');
    if ($a === '?') { $unknown++; continue; }
    if ($nums($a) === $nums((string)$r['value']) && $nums($a) !== []) $same++;
    elseif (mb_strtolower(trim($a)) === mb_strtolower(trim((string)$r['value']))) $same++;
    else $bad[] = "{$r['id']} {$r['code']}: было «{$r['value']}», ответ «{$a}»";
}
echo "совпало $same, «?» $unknown, разошлось " . count($bad) . " из " . count($rows) . "\n", implode("\n", $bad), "\n";
