<?php
declare(strict_types=1);

/**
 * Отбор знаний с проверкой (D-591n): rejection sampling, но детерминированный и своими средствами.
 *
 *   php Rita/tools/candidates.php --in=<партия.json>            — проверить партию кандидатов
 *   php Rita/tools/candidates.php --in=<партия.json> --json
 *
 * Кандидат — утверждение «подлежащее — связь — дополнение» (текст пишет учитель: модель, лекция, Викиданные):
 *   {"id":"c1","subject":"клён","relation":"is_a","object":"дерево","source":"wd:Q123"}
 *
 * Проверки (только свои данные, без сети и моделей):
 *  1. связь — из списка разрешённых (иначе отказ: неизвестная связь);
 *  2. подлежащее и дополнение — понятия картины мира (по адресу или по имени);
 *  3. петля «X — X» — отказ;
 *  4. связь уже записана — отказ (нет повторов);
 *  5. источник с лицензией forbidden/CC-BY-SA — отказ (правило владельца).
 * Прошедшие пишутся SQL-файлом для СУПЕРВИЗОРА (владелец или Claude), а не в постоянную память: П-246.
 * Итог — Rita/var/bench/candidates/<партия>.verdict.json.
 */

putenv('RITA_AUTOSYNC=off');
putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
require 'Rita/brain/infra/RitaMemory.php';

$opt = ['in' => null, 'json' => false, 'out' => 'Rita/var/bench/candidates'];
foreach (array_slice($argv, 1) as $a) {
    if ($a === '--json') $opt['json'] = true;
    elseif (str_starts_with($a, '--in=')) $opt['in'] = substr($a, 5);
    elseif (str_starts_with($a, '--out=')) $opt['out'] = substr($a, 6);
}
if ($opt['in'] === null) { fwrite(STDERR, "нужна партия: --in=<файл.json>\n"); exit(2); }

const RELS = ['is_a', 'has_part', 'made_of', 'used_for', 'has_property', 'lives_in', 'needs', 'produces', 'causes'];

$src = 'Rita/var/brain.sqlite';
$tmp = sys_get_temp_dir() . '/rita-cand-' . getmypid() . '.sqlite';
copy($src, $tmp);
$mem = RitaMemory::open($tmp);
$mem->pdo->exec((string)file_get_contents('Rita/kb/99-bench.sql'));
$rules = $mem->rows('SELECT prefix, license FROM rita_batch_license ORDER BY length(prefix) DESC');

$find = static function (string $name) use ($mem): ?string {
    $name = trim($name);
    if (str_contains($name, ':')) {
        $id = (string)$mem->value('SELECT id FROM rita_concept WHERE id = ?', [$name]);
        return $id !== '' ? $id : null;
    }
    $id = (string)$mem->value('SELECT id FROM rita_concept WHERE head = ? COLLATE NOCASE ORDER BY id LIMIT 1', [$name]);
    return $id !== '' ? $id : null;
};
$lic = static function (string $source) use ($rules): string {
    foreach ($rules as $r) if ($r['prefix'] !== '' && str_starts_with($source, (string)$r['prefix'])) return (string)$r['license'];
    return 'unknown';
};

$party = (array)json_decode((string)file_get_contents($opt['in']), true);
$accepted = [];
$rejected = [];
foreach ($party as $c) {
    $id = (string)($c['id'] ?? '');
    $rel = (string)($c['relation'] ?? '');
    $why = null;
    if (!in_array($rel, RELS, true)) $why = 'неизвестная связь: ' . $rel;
    $subj = $why === null ? $find((string)($c['subject'] ?? '')) : null;
    $obj = $why === null ? $find((string)($c['object'] ?? '')) : null;
    if ($why === null && $subj === null) $why = 'нет понятия: ' . ($c['subject'] ?? '—');
    if ($why === null && $obj === null) $why = 'нет понятия: ' . ($c['object'] ?? '—');
    if ($why === null && $subj === $obj) $why = 'петля: подлежащее совпадает с дополнением';
    if ($why === null) {
        $have = (int)$mem->value('SELECT COUNT(*) FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$subj, $rel, $obj]);
        if ($have > 0) $why = 'связь уже есть';
    }
    $l = $lic((string)($c['source'] ?? ''));
    if ($why === null && in_array($l, ['forbidden', 'CC-BY-SA'], true)) $why = 'лицензия источника: ' . $l;
    if ($why !== null) { $rejected[] = ['id' => $id, 'why' => $why, 'claim' => $c]; continue; }
    $accepted[] = ['id' => $id, 'subj' => $subj, 'rel' => $rel, 'obj' => $obj, 'source' => (string)$c['source'], 'text' => (string)($c['text'] ?? '')];
}
@unlink($tmp);

$name = preg_replace('~[^a-zA-Z0-9_.-]+~', '-', basename($opt['in'], '.json'));
if (!is_dir($opt['out'])) mkdir($opt['out'], 0775, true);
$sql = "-- Отобрано стендом (D-591n) из {$opt['in']}; перенос в постоянную память — супервизором (П-246).\n";
foreach ($accepted as $a) {
    $q = static fn(string $s): string => "'" . str_replace("'", "''", $s) . "'";
    $sql .= sprintf("REPLACE INTO rita_relation (subj, rel, obj, status, source, rev, trust_level, trust_src) VALUES (%s, %s, %s, 'kb', %s, 'cand', 0, 'rita-verify');\n",
        $q($a['subj']), $q($a['rel']), $q($a['obj']), $q('cand:' . $a['source']));
}
$verdict = ['at' => gmdate('c'), 'party' => $opt['in'], 'total' => count($party),
    'accepted' => count($accepted), 'rejected' => count($rejected), 'passed' => $accepted, 'failed' => $rejected];
file_put_contents($opt['out'] . '/' . $name . '.proposed.sql', $sql);
file_put_contents($opt['out'] . '/' . $name . '.verdict.json', json_encode($verdict, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");

if ($opt['json']) {
    echo json_encode($verdict, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
} else {
    printf("кандидатов: %d, прошло проверку: %d, отказ: %d\n", count($party), count($accepted), count($rejected));
    printf("предложение для супервизора: %s/%s.proposed.sql\n", $opt['out'], $name);
    foreach ($rejected as $r) printf("  ✗ %s — %s\n", $r['id'], $r['why']);
}
exit(0);
