<?php
declare(strict_types=1);
/**
 * Перепись слотов для генеративного прототипирования (Rita/docs/79-GENERATIVE-PROTOTYPING.md, раздел 10; П-333, П-337).
 * Показывает, на чём может стоять суперпозиция: какие виды слотов есть у понятий — свои и унаследованные по роду.
 *   php Rita/tools/proto-census.php <база.sqlite>                         — все понятия-предметы: покрытие по видам слотов
 *   php Rita/tools/proto-census.php <база.sqlite> --set=Rita/exam/proto-hybrids.json  — набор экзамена: гибриды и родители
 *   php Rita/tools/proto-census.php <база.sqlite> --concept=obj:car,obj:boat [--questions] — вопросник по пустым слотам
 * База — php Rita/tools/kb.php deploy <база.sqlite>, с RITA_AUTOSYNC=off. Инструмент только читает.
 */
[$db] = [$argv[1] ?? ''];
$opt = [];
foreach (array_slice($argv, 2) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? '1';
if ($db === '' || !is_file($db)) { fwrite(STDERR, "php Rita/tools/proto-census.php <база.sqlite> [--set=файл.json] [--concept=id,id] [--questions]\n"); exit(2); }
$p = new PDO('sqlite:' . $db); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Виды слотов: связь или таблица. Перечень — будущие строки rita_proto_rule (ступень «развёртка»).
$KINDS = [
    'part'     => ['части',        ['has_part'], null],
    'purpose'  => ['назначение',   ['used_for'], null],
    'material' => ['материал',     ['made_of', 'made_from'], null],
    'ability'  => ['умения',       ['can'], null],
    'quality'  => ['свойства',     ['has_quality', 'has_prop'], null],
    'needs'    => ['что нужно',    ['needs'], null],
    'measure'  => ['величины',     [], 'rita_measure'],
    'weakness' => ['слабые места', [], 'rita_weakness'],
    'role'     => ['роли назначения', [], 'rita_purpose'],
];
$own = []; $parents = [];
foreach ($p->query("SELECT subj, rel, COUNT(*) c FROM rita_relation WHERE polarity <> '-' GROUP BY subj, rel") as $r) {
    foreach ($KINDS as $k => [, $rels]) if (in_array($r['rel'], $rels, true)) $own[$r['subj']][$k] = ($own[$r['subj']][$k] ?? 0) + (int)$r['c'];
}
foreach ($p->query("SELECT subj, obj FROM rita_relation WHERE rel = 'is_a' AND polarity <> '-'") as $r) $parents[$r['subj']][] = $r['obj'];
foreach ($KINDS as $k => [, , $table]) if ($table !== null) {
    foreach ($p->query("SELECT concept, COUNT(*) c FROM $table GROUP BY concept") as $r) $own[$r['concept']][$k] = (int)$r['c'];
}
$name = [];
foreach ($p->query("SELECT id, head, mods, tail, class FROM rita_concept") as $r) $name[$r['id']] = $r;
$title = function (string $id) use ($name): string {
    if (!isset($name[$id])) return $id;
    $r = $name[$id]; $tail = preg_replace('/:[a-z_]+/', '', $r['tail']);
    return trim(($r['mods'] !== '' ? $r['mods'] . ' ' : '') . $r['head'] . ($tail !== '' ? ' ' . $tail : ''));
};
// Унаследованные виды слотов: вверх по роду, не глубже восьми шагов; число — у ближайшего предка, где слот есть.
$full = function (string $id) use (&$own, &$parents, $KINDS): array {
    $res = []; $seen = [$id => 1]; $level = [$id];
    for ($d = 0; $d <= 8 && $level; $d++) {
        $next = [];
        foreach ($level as $c) {
            foreach ($own[$c] ?? [] as $k => $n) if (!isset($res[$k])) $res[$k] = ['n' => $n, 'from' => $c, 'depth' => $d];
            foreach ($parents[$c] ?? [] as $g) if (!isset($seen[$g])) { $seen[$g] = 1; $next[] = $g; }
        }
        $level = $next;
    }
    return $res;
};
$row = function (string $id) use ($full, $KINDS, $own, $title, $name): string {
    if (!isset($name[$id])) return sprintf("  %-34s НЕТ В БАЗЕ", $id);
    $f = $full($id); $cells = [];
    foreach ($KINDS as $k => $_) {
        $o = $own[$id][$k] ?? 0;
        $cells[] = $o > 0 ? sprintf('%3d', $o) : (isset($f[$k]) ? '  ^' : '  ·');
    }
    return sprintf("  %-34s %s  %s", $id, implode(' ', $cells), $title($id));
};
$head = function () use ($KINDS): string {
    $h = sprintf("  %-34s", 'понятие');
    foreach ($KINDS as $k => $_) $h .= ' ' . sprintf('%3s', substr($k, 0, 3));
    return $h . "\n  (число — свои слоты, ^ — только от рода, · — нет нигде; виды: " . implode(', ', array_map(fn($k, $v) => substr($k, 0, 3) . ' — ' . $v[0], array_keys($KINDS), $KINDS)) . ")";
};
$missing = function (string $id) use ($full, $KINDS, $own): array {
    $f = $full($id); $none = []; $inh = [];
    foreach ($KINDS as $k => [$t]) { if (!isset($f[$k])) $none[] = $t; elseif (($own[$id][$k] ?? 0) === 0) $inh[] = $t; }
    return [$none, $inh];
};

if (isset($opt['set'])) {
    $set = json_decode((string)file_get_contents($opt['set']), true);
    echo $head(), "\n"; $stat = ['items' => 0, 'ready' => 0, 'kinds' => 0, 'parents' => 0, 'absent' => 0];
    $core = ['part', 'purpose', 'ability'];
    foreach ($set['items'] as $it) {
        echo "\n", $it['n'], '. ', $title($it['hybrid']), ' = ', implode(' + ', array_map($title, $it['parents'])), "\n";
        echo $row($it['hybrid']), "   ← гибрид\n"; $ok = isset($name[$it['hybrid']]);
        foreach ($it['parents'] as $par) {
            echo $row($par), "\n"; $stat['parents']++;
            if (!isset($name[$par])) { $ok = false; $stat['absent']++; continue; }
            $f = $full($par); $stat['kinds'] += count($f);
            foreach ($core as $k) if (!isset($f[$k])) $ok = false;
        }
        $stat['items']++; if ($ok) $stat['ready']++;
    }
    printf("\nИтог: гибридов %d; родителей %d, нет в базе %d; видов слотов на родителя в среднем %.1f из %d;\n", $stat['items'], $stat['parents'], $stat['absent'], $stat['kinds'] / max(1, $stat['parents'] - $stat['absent']), count($KINDS));
    printf("у обоих родителей есть части, назначение и умения (свои или от рода): %d из %d.\n", $stat['ready'], $stat['items']);
    exit(0);
}
if (isset($opt['concept'])) {
    echo $head(), "\n";
    foreach (explode(',', $opt['concept']) as $id) {
        echo $row($id), "\n";
        if (isset($opt['questions']) && isset($name[$id])) {
            [$none, $inh] = $missing($id);
            if ($none) echo "      спросить у источников (нет нигде): ", implode('; ', $none), "\n";
            if ($inh)  echo "      уточнить (только от рода): ", implode('; ', $inh), "\n";
        }
    }
    exit(0);
}
// Общая перепись: понятия-предметы.
$ids = array_keys(array_filter($name, fn($r) => $r['class'] === 'object'));
$total = count($ids); $ownCnt = array_fill_keys(array_keys($KINDS), 0); $fullCnt = $ownCnt; $distOwn = []; $distFull = [];
foreach ($ids as $id) {
    $o = array_filter($own[$id] ?? []); $f = $full($id);
    foreach ($o as $k => $_) $ownCnt[$k]++;
    foreach ($f as $k => $_) $fullCnt[$k]++;
    $distOwn[count($o)] = ($distOwn[count($o)] ?? 0) + 1; $distFull[count($f)] = ($distFull[count($f)] ?? 0) + 1;
}
echo "Понятий-предметов: $total\n\nВид слота            свои      с родом\n";
foreach ($KINDS as $k => [$t]) printf("%-18s %5d %3d%%  %5d %3d%%\n", mb_str_pad_r($t, 18), $ownCnt[$k], round(100 * $ownCnt[$k] / $total), $fullCnt[$k], round(100 * $fullCnt[$k] / $total));
echo "\nСколько видов слотов у понятия (свои | с родом):\n"; ksort($distOwn); ksort($distFull);
for ($i = 0; $i <= count($KINDS); $i++) if (isset($distOwn[$i]) || isset($distFull[$i])) printf("  %d видов: %5d %3d%% | %5d %3d%%\n", $i, $distOwn[$i] ?? 0, round(100 * ($distOwn[$i] ?? 0) / $total), $distFull[$i] ?? 0, round(100 * ($distFull[$i] ?? 0) / $total));
function mb_str_pad_r(string $s, int $n): string { return $s . str_repeat(' ', max(0, $n - mb_strlen($s))); }
