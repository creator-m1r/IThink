<?php
declare(strict_types=1);

/**
 * Поля понятий в картину мира (D-192m): таблицы Rita/kb/fields/*.txt → SQL ветвей Rita/kb/world.
 *
 *   php Rita/tools/world-fields.php            записать SQL
 *   php Rita/tools/world-fields.php --check    только проверить: что привяжется, что нет, без записи
 *   php Rita/tools/world-fields.php --lab-only всё — в память лаборатории (утверждённым, метка claude:fields:<таблица>),
 *                                              без SQL ветвей: пока данные не согласованы с тестами базовых знаний
 *
 * Таблица — строки «понятие|поле|значение,значение»; первая строка — «# @ <папка в kb/world> <NN> <область> — описание»:
 * SQL пишется в <папка>/<NN>-fields.sql с меткой world:<ветвь>/<NN>. Недостающее простое понятие (часть тела, место,
 * пища, действие) — строкой «+id|имя|род|суть»: понятие, род, определение «имя — суть», область таблицы; род слова — из
 * словаря. Животных и растений таблица не заводит — это таксономия (Rita/tools/world-taxonomy.php). Поля — как в псевдокоде (RitaParse::FIELDS): место,
 * ест, часть, материал, состав, назначение, работает_в, умеет, использует, входит_в, свойство.
 *
 * Привязка: понятие — по точному имени (с признаками); значение — сначала по роду, который нужен полю (часть — деталь,
 * материал — материал), затем по имени; назначение и умение — действием. Каждая связь проверяется правилами Риты
 * (RitaVerify::sanity: место — не род и не живое, не по кругу, не пустой род; общий род — пропускается: связи общего
 * рода наследуют все виды, их решает человек отдельно). Уже записанная связь не повторяется. Не привязанное — в отчёт,
 * не выдумывается: такие значения сначала заводятся понятиями (таксономия, курс), потом таблица проходит заново.
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '2048M');

$root = dirname(__DIR__);
$check = in_array('--check', $argv, true);
// Базовые связи привязываются по чистым базовым знаниям (база из одних Rita/lex и Rita/kb, без выученного): так
// на чистой машине найдутся те же понятия. Связи для лаборатории — по её базе (--lab).
// База — из последнего коммита (git archive HEAD), а не из рабочей папки: незакоммиченные файлы других исполнителей
// могут не дойти до main, и связь к их понятиям повисла бы. Свои прежние *-fields.sql в неё не берутся.
$tmp = sys_get_temp_dir() . '/rita-world-fields-head';
exec('rm -rf ' . escapeshellarg($tmp) . ' && mkdir -p ' . escapeshellarg($tmp) . ' && git -C ' . escapeshellarg(dirname($root)) . ' archive HEAD Rita/kb | tar -x -C ' . escapeshellarg($tmp), $o, $rc);
if ($rc !== 0) { fwrite(STDERR, "не вышло взять Rita/kb из HEAD\n"); exit(1); }
foreach (glob($tmp . '/Rita/kb/world/*/*-fields.sql') ?: [] as $f) unlink($f);
foreach (glob($tmp . '/Rita/kb/world/*/*/*-fields.sql') ?: [] as $f) unlink($f);
foreach (glob($tmp . '/Rita/kb/world/*/*/*/*-fields.sql') ?: [] as $f) unlink($f);
$kbDb = $tmp . '/kb.sqlite';
$m = RitaMemory::open($kbDb);
$m->deploy($tmp . '/Rita/kb', $tmp . '/empty-memory');
$tr = new RitaTrace(); $w = new RitaWorld($m, $tr); $word = new RitaWord($m);
$parser = new RitaSentence($word, $m, $tr, fn(string $l): bool => true);
$name = fn(string $id) => (string)(trim(($w->concept($id)['mods'] ?? '') . ' ' . ($w->concept($id)['head'] ?? $id)));
$P = new RitaParse($m, $w, $word, $parser, Closure::fromCallable($name));
$V = new RitaVerify($m, $w);
$lab = RitaMemory::open($root . '/var/lab/brain.sqlite');
$lab->deploy(null, $root . '/var/lab/memory');
$lw = new RitaWorld($lab, new RitaTrace()); $lword = new RitaWord($lab);
$LP = new RitaParse($lab, $lw, $lword, new RitaSentence($lword, $lab, new RitaTrace(), fn(string $l): bool => true), Closure::fromCallable(fn(string $id) => (string)($lw->concept($id)['head'] ?? $id)));
$LV = new RitaVerify($lab, $lw);
$q = fn(string $x) => "'" . str_replace("'", "''", $x) . "'";

/** Понятие по точному имени: «бурый медведь» — признаки и главное слово; заготовки new:… — не понятия. */
$subjectIn = function (RitaWorld $w, string $text) use ($word): ?string {
    $ws = preg_split('/\s+/u', mb_strtolower(trim($text))) ?: [];
    $head = array_pop($ws);
    $mods = array_map(fn($a) => (string)(array_values(array_filter($word->analyze($a), fn($r) => $r['pos'] === 'ADJ'))[0]['lemma'] ?? $a), $ws);
    foreach ($w->findAllByName((string)$head, $mods) as $id) if (!str_starts_with($id, 'new:')) return $id;
    $id = $w->findByName((string)$head, $mods);
    return $id !== null && !str_starts_with($id, 'new:') ? $id : null;
};
$subject = fn(string $text) => $subjectIn($w, $text);

$total = ['ok' => 0, 'dup' => 0, 'rule' => 0, 'nosubj' => 0, 'noval' => 0, 'nokb' => 0];
$labRows = []; $labConcepts = [];
$m->pdo->beginTransaction();   // новые понятия заводятся для привязки на время прогона; в базу лаборатории — через SQL ветви
foreach (glob($root . '/kb/fields/*.txt') ?: [] as $file) {
    $lines = file($file, FILE_IGNORE_NEW_LINES);
    if (!preg_match('/^#\s*@\s*(\S+)\s+(\d+)\s+(dom:\S+)/u', (string)($lines[0] ?? ''), $hd)) { fwrite(STDERR, basename($file) . ": нет строки «# @ папка NN область»\n"); exit(1); }
    [$dir, $nn, $dom] = [$hd[1], $hd[2], $hd[3]];
    $label = 'world:' . basename($dir) . '/' . $nn;
    $rows = []; $miss = []; $order = []; $concepts = [];
    // Новые простые понятия — сначала: строки полей ниже на них опираются (в проверке — тоже, через временную запись).
    foreach (array_slice($lines, 1) as $l) {
        if (!str_starts_with(trim($l), '+')) continue;
        [$id, $nm, $genus, $ess] = array_map('trim', explode('|', substr(trim($l), 1), 4)) + ['', '', '', ''];
        $ws = preg_split('/\s+/u', mb_strtolower($nm)) ?: []; $head = (string)array_pop($ws);
        // Признаки — начальной формой, как в картине мира («конструкторское бюро» → признак «конструкторский»).
        $ws = array_map(fn($a) => (string)(array_values(array_filter($word->analyze($a), fn($r) => $r['pos'] === 'ADJ'))[0]['lemma'] ?? $a), $ws);
        $class = str_starts_with($id, 'act:') ? 'action' : 'object';
        if (($w->concept($genus)['status'] ?? '') !== 'kb') { $miss[] = "+{$id}: род {$genus} — не из базовых знаний"; continue; }
        $existing = $w->concept($id);
        if ($existing !== null && ($existing['source'] ?? '') !== $label) { $miss[] = "+{$id}: понятие уже есть ({$existing['source']})"; continue; }
        $g = $class === 'object' ? ($word->lemma($head)['gender'] ?? null) : null;
        $concepts[$id] = [$class, $head, implode(' ', $ws), $g, $genus, $ess !== '' ? "{$nm} — {$ess}" : "{$nm} — " . $name($genus)];
        if ($existing === null) { $w->newConcept($id, $class, $head, implode(' ', $ws), $g, 'kb', $label); $w->learn($id, 'is_a', $genus, 'kb', $label); }
    }
    foreach (array_slice($lines, 1) as $k => $l) {
        if (trim($l) === '' || str_starts_with(trim($l), '#') || str_starts_with(trim($l), '+')) continue;
        [$s, $f, $vals] = array_map('trim', explode('|', $l, 3)) + [null, null, ''];
        $rel = RitaParse::FIELDS[str_replace(' ', '_', mb_strtolower((string)$f))] ?? null;
        if ($rel === null) { $miss[] = "строка " . ($k + 2) . ": поле «{$f}» не из списка"; continue; }
        $sid = $subject((string)$s);
        // Предмета нет в базовых знаниях — строка целиком для лаборатории (--lab), по её базе.
        if ($sid === null) {
            $lsid = $subjectIn($lw, (string)$s);
            if ($lsid === null) { $total['nosubj']++; $miss[] = "нет понятия «{$s}»"; continue; }
            $LP->context($lsid, (string)$s);
            foreach (preg_split('/\s*,\s*/u', (string)$vals) ?: [] as $v) {
                if ($v === '') continue;
                $act = in_array($rel, ['used_for', 'can'], true);
                $loid = $LP->bySense($v, $rel) ?? ($act ? ($LP->bind($v, true) ?? ($lw->actionsByHead(mb_strtolower($v))[0] ?? null)) : $subjectIn($lw, $v) ?? $LP->bind($v));
                if ($loid === null || $LV->sanity($lsid, $rel, $loid) !== null) { $total['noval']++; continue; }
                $total['nokb']++; $labRows["{$lsid}|{$rel}|{$loid}"] = [$lsid, $rel, $loid, 'claude:fields:' . basename($file, '.txt')];
            }
            continue;
        }
        $P->context($sid, (string)$s);
        foreach (preg_split('/\s*,\s*/u', (string)$vals) ?: [] as $v) {
            if ($v === '') continue;
            $act = in_array($rel, ['used_for', 'can'], true);
            $oid = $P->bySense($v, $rel) ?? ($act ? ($P->bind($v, true) ?? ($w->actionsByHead(mb_strtolower($v))[0] ?? null) ?? $P->bind($v)) : $subject($v) ?? $P->bind($v));
            if ($oid === null) {
                // Значения нет в базовых знаниях, но есть в лаборатории — связь для лаборатории.
                $loid = $LP->bySense($v, $rel) ?? ($act ? ($LP->bind($v, true) ?? ($lw->actionsByHead(mb_strtolower($v))[0] ?? null)) : $subjectIn($lw, $v) ?? $LP->bind($v));
                if ($loid !== null && $lw->concept($sid) !== null && $LV->sanity($sid, $rel, $loid) === null) { $total['nokb']++; $labRows["{$sid}|{$rel}|{$loid}"] = [$sid, $rel, $loid, 'claude:fields:' . basename($file, '.txt')]; continue; }
                $total['noval']++; $miss[] = "{$s}.{$f} = {$v}: нет понятия «{$v}»"; continue;
            }
            if (($bad = $V->sanity($sid, $rel, $oid)) !== null) { $total['rule']++; $miss[] = "{$s}.{$f} = {$v}: {$bad}"; continue; }
            // Базовые знания самодостаточны: оба конца — из базовых знаний (kb) или заведены этой таблицей; понятие,
            // которое есть только в памяти лаборатории (выучено от Алисы), на чистой машине не найдётся.
            // Такие связи — в память лаборатории утверждённым знанием (--lab), с меткой claude:fields:<таблица>.
            foreach ([$sid, $oid] as $end) if (($w->concept($end)['status'] ?? '') !== 'kb' && !isset($concepts[$end])) {
                $total['nokb']++; $miss[] = "{$s}.{$f} = {$v}: «" . $name($end) . "» — не из базовых знаний";
                if (!str_starts_with($sid, 'new:') && !str_starts_with($oid, 'new:') && $m->value('SELECT COUNT(*) FROM rita_concept WHERE id IN (?, ?)', [$sid, $oid]) == 2) $labRows["{$sid}|{$rel}|{$oid}"] = [$sid, $rel, $oid, 'claude:fields:' . basename($file, '.txt')];
                continue 2;
            }
            if ($m->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ? AND source <> ?', [$sid, $rel, $oid, $label])) { $total['dup']++; continue; }
            $key = "{$sid}|{$rel}";
            $order[$key] ??= (int)$m->value('SELECT COUNT(*) FROM rita_relation WHERE subj = ? AND rel = ? AND source <> ?', [$sid, $rel, $label]);
            $rows["{$key}|{$oid}"] = "  ({$q($sid)}, {$q($rel)}, {$q($oid)}, NULL, " . (++$order[$key]) . ", 'kb', {$q($label)}, 'kb')";
            $labRows["{$sid}|{$rel}|{$oid}"] = [$sid, $rel, $oid, 'claude:fields:' . basename($file, '.txt')];
            $total['ok']++;
        }
    }
    $out = $root . "/kb/world/{$dir}/{$nn}-fields.sql";
    echo basename($file), ' → ', substr($out, strlen($root) + 1), ': связей ', count($rows), ', не привязано ', count($miss), "\n";
    foreach (array_slice($miss, 0, (int)(getenv('SHOW') ?: 15)) as $x) echo "   · {$x}\n";
    if ($check) continue;
    if (in_array('--lab-only', $argv, true)) { $labConcepts[$label] = [$concepts, $dom, basename($file, '.txt')]; continue; }
    $sql = "-- Поля понятий (D-192m): из Rita/kb/fields/" . basename($file) . " инструментом Rita/tools/world-fields.php — не править\n"
        . "-- руками, править таблицу и запускать снова. Метка строк — source = '{$label}'.\n\n"
        . "DELETE FROM rita_concept WHERE source = '{$label}';\nDELETE FROM rita_relation WHERE source = '{$label}';\n"
        . "DELETE FROM rita_essence WHERE source = '{$label}';\nDELETE FROM rita_domain_member WHERE source = '{$label}';\n";
    if ($concepts !== []) {
        $sql .= "REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES\n" . implode(",\n", array_map(fn($id, $c) => "  ({$q($id)}, {$q($c[0])}, {$q($c[1])}, {$q($c[2])}, '', " . ($c[3] !== null ? $q($c[3]) : 'NULL') . ", 'kb', {$q($label)}, 'kb', NULL)", array_keys($concepts), $concepts)) . ";\n";
        $sql .= "REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES\n" . implode(",\n", array_map(fn($id, $c) => "  ({$q($id)}, 'is_a', {$q($c[4])}, NULL, 1, 'kb', {$q($label)}, 'kb')", array_keys($concepts), $concepts)) . ";\n";
        $sql .= "REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES\n" . implode(",\n", array_map(fn($id, $c) => "  ({$q($id)}, 1, 'essential', 'is_a', {$q($c[4])}, {$q($c[5])}, {$q($label)})", array_keys($concepts), $concepts)) . ";\n";
        $sql .= "REPLACE INTO rita_domain_member (domain, concept, source) VALUES\n" . implode(",\n", array_map(fn($id) => "  ({$q($dom)}, {$q($id)}, {$q($label)})", array_keys($concepts))) . ";\n";
    }
    if ($rows !== []) $sql .= "REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES\n" . implode(",\n", array_values($rows)) . ";\n";
    @mkdir(dirname($out), 0777, true);
    file_put_contents($out, $sql);
}
echo "итого: записано {$total['ok']}, уже было {$total['dup']}, отклонено правилами {$total['rule']}, нет понятия-предмета {$total['nosubj']}, нет понятия-значения {$total['noval']}, не из базовых знаний {$total['nokb']}\n";
$m->pdo->rollBack();
// Связи с понятиями из памяти лаборатории — туда же, утверждёнными (--lab): базовые файлы остаются самодостаточными.
if (!$check && (in_array('--lab', $argv, true) || in_array('--lab-only', $argv, true))) {
    $n = 0; $nc = 0;
    // Новые простые понятия таблиц — в лабораторию утверждёнными (если их там ещё нет).
    foreach ($labConcepts as [$cs, $dom, $tab]) foreach ($cs as $id => $c) {
        if ($lab->value('SELECT 1 FROM rita_concept WHERE id = ?', [$id])) continue;
        $src = 'claude:fields:' . $tab;
        $lab->exec("INSERT INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev) VALUES (?, ?, ?, ?, '', ?, 'confirmed', ?, ?)", [$id, $c[0], $c[1], $c[2], $c[3], $src, $lab->revision()]);
        $lab->exec("INSERT INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES (?, 'is_a', ?, NULL, 1, 'confirmed', ?, ?)", [$id, $c[4], $src, $lab->revision()]);
        $lab->exec("INSERT INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES (?, 1, 'essential', 'is_a', ?, ?, ?)", [$id, $c[4], $c[5], $src]);
        $lab->exec('INSERT INTO rita_domain_member (domain, concept, source) VALUES (?, ?, ?)', [$dom, $id, $src]);
        $nc++;
    }
    foreach ($labRows as [$a, $rel, $b, $src]) {
        if ($lab->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$a, $rel, $b])) continue;
        if ($lab->value('SELECT COUNT(*) FROM rita_concept WHERE id IN (?, ?)', [$a, $b]) != 2) continue;
        $k = (int)$lab->value('SELECT COUNT(*) FROM rita_relation WHERE subj = ? AND rel = ?', [$a, $rel]) + 1;
        $lab->exec("INSERT INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES (?, ?, ?, NULL, ?, 'confirmed', ?, ?)", [$a, $rel, $b, $k, $src, $lab->revision()]);
        $n++;
    }
    $lab->touch();
    echo "в память лаборатории: понятий {$nc}, связей {$n} (утверждено, метка claude:fields:…)\n";
}
