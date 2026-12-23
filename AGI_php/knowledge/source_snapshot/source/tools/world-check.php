<?php
declare(strict_types=1);

/**
 * Проверка данных дерева областей (Rita/docs/24-WORLD-DOMAINS.md, раздел 7):
 *
 *   php Rita/tools/world-check.php [Rita/kb/world/science/physics] [--probes] [--json]
 *
 * Вся память разворачивается в оперативной базе; проверяются строки файлов указанной папки (по умолчанию — всего
 * дерева): место каждого понятия в мире, принадлежность области, формы имени (обратный разбор), суть, повторы
 * понятий между файлами, события (участник, связи, формы), история (порядок, источник), параметры, члены области.
 * С --probes — вопросы probes.json и probes-NN.json папки задаются Рите (вопрос с полем todo — то, чего Рита пока
 * не умеет: не проходит — заметка с причиной, а не ошибка), ответ сверяется с образцом (регулярное выражение).
 * Код выхода 1 — есть ошибки.
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '1024M');

$args = array_values(array_filter(array_slice($argv, 1), fn($a) => !str_starts_with($a, '--')));
$probes = in_array('--probes', $argv, true);
$asJson = in_array('--json', $argv, true);
$root = dirname(__DIR__);
$dir = realpath($args[0] ?? $root . '/kb/world');
if ($dir === false || !str_starts_with($dir, realpath($root . '/kb/world'))) { fwrite(STDERR, "Папка вне Rita/kb/world\n"); exit(2); }

$err = []; $warn = [];
$m = RitaMemory::open(':memory:');
try { $m->deploy($root . '/kb', sys_get_temp_dir() . '/rita-world-check-empty-' . getmypid(), $root . '/lex'); }
catch (Throwable $e) { echo "ОШИБКА SQL: {$e->getMessage()}\n"; exit(1); }

$t = new RitaTrace(); $b = new RitaBranch($m, $t); $w = new RitaWorld($m, $t); $wd = new RitaWord($m);
$b->setIsa(fn($x, $y) => $w->isa($x, $y));
$sp = new RitaSpeak($wd, $w, $b, $m, $t);

// Метки source строк из файлов папки: в каждом файле — DELETE … WHERE source = '…' или LIKE '…%'.
$files = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)) as $f) if ($f->getExtension() === 'sql') $files[] = $f->getPathname();
sort($files);
$labels = [];
foreach ($files as $f) {
    $sql = (string)file_get_contents($f);
    if (!preg_match_all("/source\\s*=\\s*'([^']+)'/u", $sql, $mm)) { $err[] = basename($f) . ': нет метки source'; continue; }
    foreach (array_unique($mm[1]) as $l) $labels[$l] = $f;
}
// Суть (понятие, номер) из двух файлов: грузится поздний и молча затирает ранний (П-153, E-80) — новый номер или сомнение.
$essKey = [];
foreach ($files as $f) if (preg_match_all('/REPLACE INTO rita_essence \([^)]*\) VALUES(.*?);\s*$/smu', (string)file_get_contents($f), $blocks))
    foreach ($blocks[1] as $blk) if (preg_match_all("/\(\s*'([a-z]+:[^']+)',\s*(\d+),\s*'([a-z_]+)'/u", $blk, $km, PREG_SET_ORDER))
        foreach ($km as $k) $essKey["{$k[1]}#{$k[2]}"][basename(dirname($f)) . '/' . basename($f)] = true;
foreach ($essKey as $k => $fs) if (count($fs) > 1) $warn[] = "суть {$k} записана в " . implode(' и ', array_keys($fs)) . ': поздний файл затирает ранний';
$in = fn(string $src): bool => isset($labels[$src]) || array_filter(array_keys($labels), fn($l) => str_starts_with($src, $l)) !== [];
$rel = fn(string $f) => substr($f, strlen($root) - 4);

// Область папки: ближайшая rita_domain с этим путём или выше.
$path = trim(substr($dir, strlen(realpath($root . '/kb/world'))), '/');
$domain = null;
for ($p = $path; $domain === null; $p = dirname($p)) {
    $domain = $m->value('SELECT id FROM rita_domain WHERE path = ?', [$p === '.' ? '' : $p]);
    if ($p === '.' || $p === '') break;
}
$dom = $domain === null ? null : RitaDomain::load((string)$domain, $m, $w, $b, $t);

$stat = ['concepts' => 0, 'events' => 0, 'history' => 0, 'params' => 0, 'members' => 0, 'probes' => 0, 'probes_ok' => 0];

// Понятия.
$sources = [];
foreach ($m->rows('SELECT * FROM rita_concept') as $c) $sources[$c['id']][] = $c['source'];
foreach ($m->rows('SELECT * FROM rita_concept ORDER BY id') as $c) {
    if (!$in((string)$c['source'])) continue;
    $stat['concepts']++;
    $id = (string)$c['id'];
    if (!preg_match('/^(obj|act|prop):[a-z][a-z0-9_]*$/', $id)) $err[] = "{$id}: адрес — obj:|act:|prop: и латиница_с_подчёркиванием";
    // Место в мире: по is_a и part_of до obj:world.
    $cur = $id; $seen = [];
    while ($cur !== 'obj:world' && !isset($seen[$cur])) {
        $seen[$cur] = 1;
        $n = $m->row("SELECT obj FROM rita_relation WHERE subj = ? AND rel IN ('is_a', 'part_of') ORDER BY CASE rel WHEN 'is_a' THEN 0 ELSE 1 END, n, obj", [$cur]);
        if (!$n) break;
        $cur = (string)$n['obj'];
    }
    if ($cur !== 'obj:world') $err[] = "{$id}: нет пути до мира (застряло на {$cur}) — нужен is_a к понятию картины мира";
    if ($dom !== null && $domain !== 'dom:world' && !$dom->owns((string)$domain, $id)) $err[] = "{$id}: не принадлежит области {$domain} — добавь в rita_domain_member его или его род";
    if (!$m->value("SELECT 1 FROM rita_essence WHERE concept = ? AND kind = 'essential'", [$id])) $err[] = "{$id}: нет сути (rita_essence, kind = 'essential')";
    else {
        $note = (string)$m->value("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'essential' ORDER BY n", [$id]);
        $name = $sp->phrase($id, 'nom');
        if (!str_starts_with(mb_strtolower($note), mb_strtolower($name))) $warn[] = "{$id}: суть начинается не с имени «{$name}»: «" . mb_substr($note, 0, 40) . '…»';
    }
    if (count(array_unique($sources[$id])) > 1) $err[] = "{$id}: определено в нескольких местах (" . implode(', ', array_unique($sources[$id])) . ') — одно понятие, один владелец';
    if ($c['class'] === 'object') foreach ([['nom', 'sg'], ['gen', 'sg'], ['nom', 'pl'], ['prep', 'sg']] as [$cs, $nm]) $sp->phrase($id, $cs, $nm);
}
foreach ($sp->reverseCheck($sp->takeMade()) as $d) $err[] = "форма имени не узнаётся обратным разбором: {$d} — нужна строка rita_wordform_exception";
// Формы, которые словарь не умеет поставить: слово осталось леммой.
foreach ($m->rows('SELECT * FROM rita_concept ORDER BY id') as $c) {
    if (!$in((string)$c['source']) || $c['class'] !== 'object') continue;
    if ($wd->lemma((string)$c['head']) === null) $err[] = "{$c['id']}: главное слово «{$c['head']}» не найдено в словаре";
    elseif ($wd->inflect((string)$c['head'], 'gen_sg') === null) $err[] = "{$c['id']}: у «{$c['head']}» нет родительного падежа в словаре — нужна строка rita_wordform_exception";
}

// Одно понятие — один владелец: адрес, созданный строками rita_concept в двух файлах дерева (база оставила бы одну
// строку молча — поэтому сверка по самим файлам). Сверяются все файлы Rita/kb, а не только папка проверки.
$defined = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/kb', FilesystemIterator::SKIP_DOTS)) as $f) {
    if ($f->getExtension() !== 'sql') continue;
    foreach (RitaMemory::statements((string)file_get_contents($f->getPathname())) as $st) {
        if (!preg_match('/^REPLACE INTO rita_concept\b/i', $st)) continue;
        preg_match_all("/\(\s*'((?:obj|act|prop):[a-z0-9_]+)'\s*,\s*'(?:object|action|property|abstract|agent)'/u", $st, $mm);
        foreach ($mm[1] as $id) $defined[$id][$rel($f->getPathname())] = true;
    }
}
foreach ($defined as $id => $where) {
    if (count($where) < 2) continue;
    $mine = array_filter(array_keys($where), fn($p) => str_starts_with($root . '/' . substr($p, 5), $dir) || str_contains($p, substr($dir, strlen($root) + 1)));
    if ($mine !== [] || $path === '') $err[] = "{$id}: создано в нескольких файлах (" . implode(', ', array_keys($where)) . ') — одно понятие, один владелец';
}

// Связи: объект связи существует.
foreach ($m->rows('SELECT * FROM rita_relation ORDER BY subj, rel, obj') as $r) {
    if (!$in((string)$r['source'])) continue;
    foreach (['subj', 'obj'] as $k) if ($w->concept((string)$r[$k]) === null) $err[] = "связь {$r['subj']} {$r['rel']} {$r['obj']}: нет понятия {$r[$k]}";
    // has_prop — свойство-прилагательное (prop:*): Рита ставит его перед родом («деревянный стол»); величина-существительное
    // («площадь», «прочность») — связь has_quality, иначе выйдет «треугольник — это площадь периметр понятие».
    if ($r['rel'] === 'has_prop' && !str_starts_with((string)$r['obj'], 'prop:')) $err[] = "связь {$r['subj']} has_prop {$r['obj']}: has_prop — только к свойствам prop:*; величину или характеристику пиши связью has_quality";
    if ($m->value('SELECT 1 FROM rita_rel_type WHERE id = ?', [$r['rel']]) === null) $err[] = "связь {$r['subj']} {$r['rel']} {$r['obj']}: неизвестный тип связи {$r['rel']}";
    // Вид ↔ часть (D-293r, сомнение d:r:kind-as-part): вид не часть своего рода («альбатрос — часть птицы»); неверна либо
    // связь, либо род. Заметка, не ошибка: разбирается группой, вывод такой посылкой не пользуется (RitaWorld::linkTypeOk).
    if (in_array($r['rel'], ['has_part', 'part_of', 'made_of', 'made_from'], true) && ($w->isa((string)$r['subj'], (string)$r['obj']) || $w->isa((string)$r['obj'], (string)$r['subj'])))
        $warn[] = "связь {$r['subj']} {$r['rel']} {$r['obj']}: одно — вид другого; неверна связь (вид — не часть) или род";
}

// Смыслы слов: понятие смысла существует (слово «явление» вело к несуществующему obj:phenomenon — LIMITS.md, L-26).
foreach ($m->rows("SELECT lemma, n, concept, source FROM rita_sense WHERE concept LIKE 'obj:%' OR concept LIKE 'act:%' ORDER BY lemma, n") as $s)
    if ($in((string)$s['source']) && $w->concept((string)$s['concept']) === null) $err[] = "смысл «{$s['lemma']}» №{$s['n']}: нет понятия {$s['concept']}";

// Намерения в контексте (rita_intent, Rita/docs/53-ASPECTS.md, раздел 6): понятие, действие, намерение из словаря, пример.
$intentErr = (new RitaIntent($m))->check($w);
foreach ($m->rows('SELECT subj, act, where_ru, source FROM rita_intent') as $r) if (!$in((string)$r['source'])) $intentErr = array_filter($intentErr, fn($e) => !str_starts_with($e, "{$r['subj']} {$r['act']} ({$r['where_ru']})"));
foreach ($intentErr as $e) $err[] = "намерение {$e}";

// События.
foreach ($m->rows('SELECT * FROM rita_event ORDER BY id') as $e) {
    if (!$in((string)$e['source'])) continue;
    $stat['events']++;
    $s = (string)$e['subj'];
    if (!str_starts_with($s, 'word:') && $w->concept($s) === null) $err[] = "{$e['id']}: нет участника {$s}";
    if (!$m->value('SELECT 1 FROM rita_causal WHERE cause = ? OR effect = ?', [$e['id'], $e['id']])) $err[] = "{$e['id']}: событие без причины и следствия (rita_causal)";
    if (!in_array($e['num'], ['sg', 'pl'], true)) $err[] = "{$e['id']}: num — sg или pl";
    foreach (['pres', 'past'] as $tn) $sp->clause(['ev' => $e['id'], 'tense' => $tn]);
    // Глагол и зависимые слова — из словаря: иначе речь молча оставит начальную форму («организм потреблять»).
    foreach (explode('/', (string)$e['verb']) as $k => $v) {
        if ($wd->lemma($v) === null) $err[] = "{$e['id']}: глагола «{$v}» нет в словаре — выбери другой глагол того же смысла";
        elseif ($wd->inflect($v, $k === 0 ? '3s' : 'past_m') === null) $err[] = "{$e['id']}: у «{$v}» нет нужной формы в словаре — нужна строка rita_wordform_exception";
    }
    foreach (array_filter(explode(' ', (string)$e['tail'])) as $tw) {
        [$tl, $tg] = array_pad(explode(':', $tw, 2), 2, null);
        if ($tg !== null && $wd->inflect($tl, $tg) === null) $err[] = "{$e['id']}: «{$tl}:{$tg}» — слова или формы нет в словаре";
    }
}
foreach ($sp->reverseCheck($sp->takeMade()) as $d) $err[] = "форма в событии не узнаётся: {$d} — нужна строка rita_wordform_exception";
foreach ($m->rows('SELECT * FROM rita_causal') as $c) {
    if (!$in((string)$c['source'])) continue;
    foreach (['cause', 'effect'] as $k) if ($w->event((string)$c[$k]) === null) $err[] = "причина {$c['cause']} → {$c['effect']}: нет события {$c[$k]}";
}

// История.
foreach ($m->rows('SELECT DISTINCT domain FROM rita_history') as $dr) {
    $prev = null; $k = 0;
    foreach ($m->rows('SELECT * FROM rita_history WHERE domain = ? ORDER BY n', [$dr['domain']]) as $h) {
        if (!$in((string)$h['source']) && !$in(explode(' ', (string)$h['source'])[0])) continue;
        $stat['history']++;
        if ($m->value('SELECT 1 FROM rita_domain WHERE id = ?', [$h['domain']]) === null) $err[] = "история {$h['domain']}#{$h['n']}: нет области";
        if ($prev !== null && $h['year'] !== null && (int)$h['year'] < $prev) $err[] = "история {$h['domain']}#{$h['n']}: год {$h['year']} раньше предыдущего — порядок n по времени";
        if ($h['year'] !== null) $prev = (int)$h['year'];
        if (!preg_match('/[.!]$/u', (string)$h['note_ru'])) $err[] = "история {$h['domain']}#{$h['n']}: предложение без точки в конце";
        if (!str_contains((string)$h['source'], '—')) $warn[] = "история {$h['domain']}#{$h['n']}: источник без описания («метка — откуда сведения»)";
        if ($h['concept'] !== null && $w->concept((string)$h['concept']) === null) $err[] = "история {$h['domain']}#{$h['n']}: нет понятия {$h['concept']}";
    }
}

// Параметры и члены области.
foreach ($m->rows('SELECT * FROM rita_measure') as $p) {
    if (!$in(explode(' ', (string)$p['source'])[0])) continue;
    $stat['params']++;
    if ($w->concept((string)$p['concept']) === null) $err[] = "параметр {$p['concept']}.{$p['param']}: нет понятия";
    if ((int)$p['den'] <= 0) $err[] = "параметр {$p['concept']}.{$p['param']}: знаменатель > 0";
    if (!str_contains((string)$p['source'], '—')) $warn[] = "параметр {$p['concept']}.{$p['param']}: источник без описания";
}
foreach ($m->rows('SELECT * FROM rita_domain_member') as $mb) {
    if (!$in((string)$mb['source'])) continue;
    $stat['members']++;
    if ($w->concept((string)$mb['concept']) === null) $err[] = "член области {$mb['domain']}: нет понятия {$mb['concept']}";
    if ($m->value('SELECT 1 FROM rita_domain WHERE id = ?', [$mb['domain']]) === null) $err[] = "член области: нет области {$mb['domain']}";
}

// Вопросы Рите: probes.json — [{ "q": "вопрос", "a": "регулярное выражение ответа" }], каждый — в новом разговоре.
$fails = [];
$slow = [];
$slowMs = (int)($m->value("SELECT dir FROM rita_order WHERE tbl = 'check.method' AND key_name = 'probe_max_ms' AND version = 1") ?? 3000);
$think = null;
if ($probes) {
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)) as $f) {
        if (!preg_match('/^probes(-\d+)?\.json$/', $f->getFilename())) continue;   // probes.json и probes-NN.json (вопросы задачи NN)
        $list = json_decode((string)file_get_contents($f->getPathname()), true);
        if (!is_array($list)) { $err[] = $rel($f->getPathname()) . ': не JSON-массив'; continue; }
        foreach ($list as $i => $pr) {
            $stat['probes']++;
            $think ??= new RitaThink($m);   // одна Рита на все вопросы: словарь грузится один раз (сотни вопросов — сотни МБ)
            $t0 = microtime(true);
            $r = $think->think('probe' . $i . '_' . substr(sha1((string)$f), 0, 6), (string)$pr['q'], ['now' => '14:00']);
            // Тормозящее — тоже нестыковка (D-282r): вопрос дольше порога — в список медленных, карантин уберёт его из работы.
            $ms = (int)round(1000 * (microtime(true) - $t0));
            if ($ms > $slowMs && !isset($pr['todo'])) $slow[] = ['q' => (string)$pr['q'], 'ms' => $ms, 'file' => $rel($f->getPathname())];
            if (@preg_match('/' . str_replace('/', '\/', (string)$pr['a']) . '/iu', $r['reply'])) $stat['probes_ok']++;   // без учёта регистра
            elseif (isset($pr['todo'])) $warn[] = "вопрос-todo «{$pr['q']}» → «{$r['reply']}» ({$pr['todo']})";
            else $fails[] = "«{$pr['q']}» → «{$r['reply']}» (ждали /{$pr['a']}/)";
        }
    }
}

if ($asJson) { echo json_encode(['errors' => $err, 'warnings' => $warn, 'probe_fails' => $fails, 'probe_slow' => $slow, 'stat' => $stat], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit($err === [] && $fails === [] ? 0 : 1); }
echo "Проверка " . ($path === '' ? 'Rita/kb/world' : "Rita/kb/world/{$path}") . " (область " . ($domain ?? '—') . "): понятий {$stat['concepts']}, событий {$stat['events']}, шагов истории {$stat['history']}, параметров {$stat['params']}, членов области {$stat['members']}" . ($probes ? ", вопросов {$stat['probes_ok']}/{$stat['probes']}" : '') . "\n";
foreach ($err as $e) echo "  ОШИБКА  {$e}\n";
foreach ($fails as $e) echo "  ВОПРОС  {$e}\n";
foreach ($slow as $s) echo "  МЕДЛЕННО  «{$s['q']}» — {$s['ms']} мс (порог {$slowMs}; карантин: php Rita/tools/quarantine.php --auto --probes)\n";
foreach ($warn as $e) echo "  заметка {$e}\n";
echo $err === [] && $fails === [] ? "Итог: ошибок нет\n" : 'Итог: ошибок ' . count($err) . ', не прошло вопросов ' . count($fails) . "\n";
exit($err === [] && $fails === [] ? 0 : 1);
