<?php
declare(strict_types=1);

/**
 * Таксономии в картину мира (Rita/docs/24-WORLD-DOMAINS.md, раздел 13): таблица понятий → SQL ветвей.
 *
 *   php Rita/tools/world-taxonomy.php            записать SQL
 *   php Rita/tools/world-taxonomy.php --check    только проверить: SQL совпадает с таблицей, ошибок нет
 *
 * Источник — Rita/kb/taxonomy/*.tsv (строка — понятие), классы сетей — coco-80.tsv и imagenet-1k.tsv там же. Таблица
 * понятий:
 *
 *   @ <папка в kb/world> <область> <NN>      раздел: строки ниже пишутся в <папка>/<NN>-<имя таблицы>.sql
 *   id  имя  род[,роль…]  суть  классы
 *
 * - id — `obj:латиница`; `=obj:x` — понятие уже есть в картине мира: строка добавляет ему роли и классы сетей.
 * - имя — согласуемые прилагательные (начальная форма), главное слово, зависимые слова с формой: `белый акула`,
 *   `часть здание:gen_sg`. Главного слова нет в словаре — образец склонения после `<`: `бигль<стол` (слово
 *   записывается в словарь с парадигмой образца).
 * - род — ближайший род (первый is_a), дальше через запятую — роли (is_a n = 2, 3…).
 * - суть — продолжение после «имя — »; пусто — «имя — род».
 * - классы — `c:<класс COCO>`, `i:<номер ImageNet>` или `i:281-285`, `d:<класс DeepLab>`: учитель образов для понятия.
 *
 * Проверки: понятие не заведено другим файлом (одно понятие — один владелец), имя не совпадает с существующим понятием
 * (тогда — `=`), род и роли есть, главное слово склоняется, каждый класс COCO и ImageNet отнесён к понятию ровно раз.
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '1024M');

$root = dirname(__DIR__);
$check = in_array('--check', $argv, true);
$taxDir = $root . '/kb/taxonomy';
$err = [];

// Классы сетей.
$coco = []; $imagenet = [];
foreach (file($taxDir . '/coco-80.tsv', FILE_IGNORE_NEW_LINES) as $l) {
    if ($l === '' || $l[0] === '#') continue;
    [$label, $super] = explode("\t", $l);
    $coco[$label] = $super;
}
foreach (file($taxDir . '/imagenet-1k.tsv', FILE_IGNORE_NEW_LINES) as $l) {
    if ($l === '' || $l[0] === '#') continue;
    [$i, $wnid, $label, $simple, $hyper] = explode("\t", $l);
    $imagenet[(int)$i] = ['wnid' => $wnid, 'label' => $label, 'simple' => $simple, 'hyper' => $hyper];
}
$labelCount = array_count_values(array_column($imagenet, 'label'));

// Таблицы понятий.
$sections = [];
foreach (glob($taxDir . '/*.tsv') as $f) {
    $name = basename($f, '.tsv');
    if (in_array($name, ['coco-80', 'imagenet-1k'], true)) continue;
    $sec = null;
    foreach (file($f, FILE_IGNORE_NEW_LINES) as $k => $l) {
        $at = "{$name}.tsv:" . ($k + 1);
        if (trim($l) === '' || $l[0] === '#') continue;
        if ($l[0] === '@') {
            [, $dir, $dom, $nn] = preg_split('/\s+/', trim($l));
            $key = "{$dir}/{$nn}-{$name}";
            $sections[$key] ??= ['dir' => $dir, 'domain' => $dom, 'label' => 'world:' . basename($dir) . "/{$nn}", 'file' => "{$nn}-{$name}.sql", 'rows' => [], 'from' => $name];
            $sec = $key;
            continue;
        }
        if ($sec === null) { $err[] = "{$at}: строка до раздела @"; continue; }
        $c = array_pad(explode("\t", $l), 5, '');
        $sections[$sec]['rows'][] = ['at' => $at, 'id' => trim($c[0]), 'name' => trim($c[1]), 'genus' => trim($c[2]), 'essence' => trim($c[3]), 'classes' => trim($c[4])];
    }
}

$m = RitaMemory::open(':memory:');
$m->deploy($root . '/kb', sys_get_temp_dir() . '/rita-taxonomy-empty-' . getmypid(), $root . '/lex');
$ours = array_column($sections, 'label');
// Слова, записанные прошлой сборкой по образцу, — заново: иначе они казались бы словами словаря.
$lexFile = $root . '/lex/70-lex-taxonomy.sql';
$prev = is_file($lexFile) ? (string)file_get_contents($lexFile) : '';
if (preg_match('/REPLACE INTO rita_lex .*?;/su', $prev, $pm) && preg_match_all("/\\(\\s*'[^']*', '([^']+)'/u", $pm[0], $pl)) {
    foreach ($pl[1] as $lemma) $m->exec('DELETE FROM rita_lex WHERE lemma = ?', [$lemma]);
}
$formNote = 'таксономия: формы, которых нет у слова в словаре';
$m->exec('DELETE FROM rita_wordform_exception WHERE note_ru = ?', [$formNote]);
$t = new RitaTrace(); $b = new RitaBranch($m, $t); $w = new RitaWorld($m, $t);
$q = fn(?string $s) => $s === null ? 'NULL' : "'" . str_replace("'", "''", $s) . "'";

// Понятия, имена, слова.
$names = [];
foreach ($m->rows("SELECT id, head, mods, tail, source FROM rita_concept WHERE class = 'object'") as $c) {
    if (in_array($c['source'], $ours, true)) continue;
    $names[trim($c['mods'] . ' ' . $c['head'] . ' ' . $c['tail'])][] = $c['id'];
}
$lexRows = []; $forms = [];
$wd = new RitaWord($m);
$defined = [];
foreach ($sections as $s) foreach ($s['rows'] as $r) if (!str_starts_with($r['id'], '=')) $defined[$r['id']] = true;
foreach ($sections as $key => &$s) {
    foreach ($s['rows'] as &$r) {
        $reuse = str_starts_with($r['id'], '=');
        $id = ltrim($r['id'], '=');
        $r['reuse'] = $reuse; $r['cid'] = $id;
        if (!preg_match($reuse ? '/^[a-z]+:[a-z][a-z0-9_]*$/' : '/^obj:[a-z][a-z0-9_]*$/', $id)) { $err[] = "{$r['at']}: адрес {$id} — obj:латиница"; continue; }
        $have = $m->row('SELECT source FROM rita_concept WHERE id = ?', [$id]);
        if ($reuse) { if ($have === null && !isset($defined[$id])) $err[] = "{$r['at']}: {$id} отмечено = , но такого понятия нет"; continue; }
        if ($have !== null && !in_array($have['source'], $ours, true)) { $err[] = "{$r['at']}: {$id} уже есть ({$have['source']}) — пометь =obj:… или выбери другой адрес"; continue; }
        $words = preg_split('/\s+/', $r['name']);
        $tail = array_values(array_filter($words, fn($x) => str_contains($x, ':')));
        $rest = array_values(array_filter($words, fn($x) => !str_contains($x, ':')));
        $head = array_pop($rest);
        if ($head === null) { $err[] = "{$r['at']}: нет имени"; continue; }
        if (str_contains($head, '<')) {
            [$head, $model] = explode('<', $head, 2);
            if ($wd->lemma($head) === null) {
                $ml = $wd->lemma($model);
                $end = $ml === null ? null : $m->value("SELECT ending FROM rita_lex_ending WHERE paradigm = ? AND gram = 'nom_sg'", [$ml['paradigm']]);
                if ($ml === null || ($ml['status'] ?? '') !== 'lex' || $end === null || !str_ends_with($head, (string)$end)) { $err[] = "{$r['at']}: образец «{$model}» не подходит к «{$head}»"; continue; }
                $stem = mb_substr($head, 0, mb_strlen($head) - mb_strlen((string)$end));
                $lexRows[$head] = [RitaWord::norm($stem), $head, $ml['paradigm'], $stem, 'NOUN', $ml['gender'], (int)$ml['anim']];
                $m->exec('REPLACE INTO rita_lex (stem_n, lemma, paradigm, stem, pos, gender, anim, aspect, trans, kind) VALUES (?,?,?,?,?,?,?,NULL,NULL,?)', [...$lexRows[$head], 'common']);
            }
        }
        $r['head'] = $head; $r['mods'] = implode(' ', $rest); $r['tail'] = implode(' ', $tail);
        $full = trim($r['mods'] . ' ' . $head . ' ' . $r['tail']);
        if (isset($names[$full])) $err[] = "{$r['at']}: «{$full}» уже есть — " . implode(', ', $names[$full]) . ' (пометь =)';
        $names[$full][] = $id;
    }
    unset($r);
}
unset($s);
$wd = new RitaWord($m);   // словарь заново — с новыми словами
foreach ($sections as &$s) foreach ($s['rows'] as &$r) {
    if ($r['reuse'] || !isset($r['head'])) continue;
    $l = $wd->lemma($r['head']);
    if ($l === null) { $err[] = "{$r['at']}: «{$r['head']}» нет в словаре — образец склонения после <"; continue; }
    if ($wd->inflect($r['head'], 'gen_sg') === null) {
        // Только множественное число («часы», «сани») или несклоняемое («брокколи»): падежи единственного — формами
        // множественного или самим словом, иначе речь не поставит «у часов».
        if ($wd->inflect($r['head'], 'gen_pl') === null && $wd->inflect($r['head'], 'nom_pl') === null && $l['pos'] !== 'NOUN') $err[] = "{$r['at']}: «{$r['head']}» не склоняется";
        foreach (['nom', 'gen', 'dat', 'acc', 'ins', 'prep'] as $cs) {
            if ($wd->inflect($r['head'], "{$cs}_sg") !== null) continue;
            $forms[$r['head']][$cs . '_sg'] = $wd->inflect($r['head'], "{$cs}_pl") ?? $r['head'];
        }
    }
    foreach (array_filter(explode(' ', $r['mods'])) as $mod) {
        $g = in_array($l['gender'], ['m', 'f', 'n'], true) ? $l['gender'] : null;
        if (($g === null ? $wd->inflect($mod, 'nom_pl') : $wd->inflect($mod, "nom_sg_{$g}")) !== null) continue;
        // Словарь находит одноимённое существительное («военный», «певчий»): формы прилагательного — из его парадигмы.
        $adj = $m->row("SELECT stem, paradigm FROM rita_lex WHERE lemma = ? AND pos = 'ADJ' ORDER BY paradigm LIMIT 1", [$mod]);
        if ($adj === null) { $err[] = "{$r['at']}: прилагательное «{$mod}» не согласуется (нет в словаре прилагательным)"; continue; }
        foreach ($m->rows("SELECT gram, ending FROM rita_lex_ending WHERE paradigm = ? AND (gram LIKE '%\\_sg\\_%' ESCAPE '\\' OR gram LIKE '%\\_pl' ESCAPE '\\')", [$adj['paradigm']]) as $e)
            if ($e['gram'] !== 'acc_pl') $forms[$mod][$e['gram']] ??= $adj['stem'] . $e['ending'];   // acc_pl у одушевлённого существительного своё («военных»)
    }
    $r['gender'] = in_array($l['gender'], ['m', 'f', 'n'], true) ? $l['gender'] : null;
    $m->exec("REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES (?, 'object', ?, ?, ?, ?, 'kb', ?, 'kb', NULL)", [$r['cid'], $r['head'], $r['mods'], $r['tail'], $r['gender'], $s['label']]);
}
unset($s, $r);
foreach ($forms as $lemma => $fs) foreach ($fs as $g => $f) $m->exec('REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES (?,?,?,?)', [$lemma, $g, $f, $formNote]);
$wd = new RitaWord($m);
$w = new RitaWorld($m, $t);
$sp = new RitaSpeak($wd, $w, $b, $m, $t);

// Роды, классы сетей.
$eye = []; $seenI = []; $seenC = [];
foreach ($sections as $s) foreach ($s['rows'] as $r) {
    foreach (array_filter(explode(',', $r['genus'])) as $g) if ($w->concept(trim($g)) === null) $err[] = "{$r['at']}: нет рода {$g}";
    if (!$r['reuse'] && $r['genus'] === '') $err[] = "{$r['at']}: у нового понятия нет рода";
    foreach (preg_split('/\s+/', $r['classes'], -1, PREG_SPLIT_NO_EMPTY) as $cl) {
        [$kind, $v] = explode(':', $cl, 2) + [1 => ''];
        if ($kind === 'c') {
            $v = str_replace('_', ' ', $v);
            if (!isset($coco[$v])) { $err[] = "{$r['at']}: нет класса COCO «{$v}»"; continue; }
            if (isset($seenC[$v])) $err[] = "{$r['at']}: класс COCO «{$v}» уже у {$seenC[$v]}";
            $seenC[$v] = $r['cid'];
            $eye[] = ['coco', $v, $r['cid'], null];
        } elseif ($kind === 'i') {
            [$a, $z] = str_contains($v, '-') ? array_map('intval', explode('-', $v)) : [(int)$v, (int)$v];
            for ($i = $a; $i <= $z; $i++) {
                if (!isset($imagenet[$i])) { $err[] = "{$r['at']}: нет класса ImageNet {$i}"; continue; }
                if (isset($seenI[$i])) $err[] = "{$r['at']}: класс ImageNet {$i} ({$imagenet[$i]['label']}) уже у {$seenI[$i]}";
                $seenI[$i] = $r['cid'];
                $im = $imagenet[$i];
                $eye[] = ['imagenet', $labelCount[$im['label']] > 1 ? $im['simple'] : $im['label'], $r['cid'], "{$im['wnid']} — {$im['simple']}"];
            }
        } elseif ($kind === 'd') {
            // DeepLab — строки 99-brain-eye.sql; здесь только отметка, что класс сверен.
        } else $err[] = "{$r['at']}: класс {$cl} — c:, i: или d:";
    }
}
foreach ($coco as $label => $_) if (!isset($seenC[$label])) $err[] = "класс COCO «{$label}» не отнесён к понятию";
foreach ($imagenet as $i => $im) if (!isset($seenI[$i])) $err[] = "класс ImageNet {$i} «{$im['label']}» ({$im['hyper']}) не отнесён к понятию";
foreach ($eye as $e) if (mb_strlen($e[1]) > 40) $err[] = "класс {$e[0]} «{$e[1]}» длиннее 40 знаков";

if ($err !== []) { fwrite(STDERR, implode("\n", array_unique($err)) . "\nОшибок: " . count(array_unique($err)) . "\n"); exit(1); }

// SQL.
$out = [];
foreach ($sections as $s) {
    $L = $s['label'];
    $src = "{$L} — таксономии машинного зрения COCO и ImageNet (WordNet), перевод и место в картине мира";
    $con = []; $rel = []; $ess = []; $mem = [];
    foreach ($s['rows'] as $r) {
        $id = $r['cid'];
        $gs = array_values(array_filter(array_map('trim', explode(',', $r['genus']))));
        if (!$r['reuse']) {
            $con[] = "  ({$q($id)}, 'object', {$q($r['head'])}, {$q($r['mods'])}, {$q($r['tail'])}, {$q($r['gender'])}, 'kb', {$q($L)}, 'kb', NULL)";
            $name = $sp->phrase($id, 'nom');
            $note = $name . ' — ' . ($r['essence'] !== '' ? $r['essence'] : $sp->phrase($gs[0], 'nom'));
            $ess[] = "  ({$q($id)}, 1, 'essential', 'is_a', {$q($gs[0])}, {$q(rtrim($note, '.'))}, {$q($src)})";
            $mem[] = "  ({$q($s['domain'])}, {$q($id)}, {$q($L)})";
            $n = 1;
        } else {
            $n = 1 + (int)$m->value("SELECT MAX(n) FROM rita_relation WHERE subj = ? AND rel = 'is_a' AND source NOT IN ('" . implode("','", $ours) . "')", [$id]);
            $have = array_column($m->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'is_a' AND source NOT IN ('" . implode("','", $ours) . "')", [$id]), 'obj');
            $gs = array_values(array_diff($gs, $have));
            if ($gs !== [] && isset($defined[$id])) $err[] = "{$r['at']}: роли понятия таблицы {$id} — в его строке, а не в строке =";
        }
        foreach ($gs as $g) $rel[] = "  ({$q($id)}, 'is_a', {$q($g)}, NULL, " . $n++ . ", 'kb', {$q($L)}, 'kb')";
    }
    $sql = "-- Таксономии машинного зрения (COCO, ImageNet-1k по WordNet) в картине мира: раздел {$s['dir']}.\n"
        . "-- Не править вручную: источник — Rita/kb/taxonomy/{$s['from']}.tsv, сборка — php Rita/tools/world-taxonomy.php.\n"
        . "-- Метка строк — {$L}. Правила — Rita/docs/24-WORLD-DOMAINS.md, раздел 13.\n\n";
    foreach (['rita_concept', 'rita_relation', 'rita_essence', 'rita_domain_member'] as $tb) $sql .= "DELETE FROM {$tb} WHERE source = '{$L}';\n";
    $put = fn(string $head, array $rows) => $rows === [] ? '' : "\n{$head} VALUES\n" . implode(",\n", $rows) . ";\n";
    $sql .= $put('REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru)', $con);
    $sql .= $put('REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev)', $rel);
    $sql .= $put('REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source)', $ess);
    $sql .= $put('REPLACE INTO rita_domain_member (domain, concept, source)', $mem);
    $out["{$root}/kb/world/{$s['dir']}/{$s['file']}"] = $sql;
}
usort($eye, fn($a, $b) => [$a[0], $a[1]] <=> [$b[0], $b[1]]);
$sql = "-- Учитель образов для классов сетей машинного зрения (Rita/docs/30-IMAGINATION.md, раздел 10): класс COCO\n"
    . "-- (детектор объектов) и ImageNet-1k (классификатор) → понятие картины мира. Не править вручную: источник —\n"
    . "-- Rita/kb/taxonomy/*.tsv, сборка — php Rita/tools/world-taxonomy.php. Модель сети называет свою таксономию.\n"
    . "-- Слова по образцу — Rita/lex/70-lex-taxonomy.sql; здесь — формы, которых у слова нет в словаре.\n\n"
    . "DELETE FROM rita_eye_class WHERE model IN ('coco', 'imagenet');\n"
    . "REPLACE INTO rita_eye_class (model, label, concept, note_ru) VALUES\n"
    . implode(",\n", array_map(fn($e) => "  ({$q($e[0])}, {$q($e[1])}, {$q($e[2])}, {$q($e[3])})", $eye)) . ";\n";
if ($lexRows !== []) {
    ksort($lexRows);
    $out[$lexFile] = "-- Слова таксономий машинного зрения, которых нет в OpenCorpora: парадигма — образца склонения знакомого слова.\n"
        . "-- Не править вручную: источник — Rita/kb/taxonomy/*.tsv (`слово<образец`), сборка — php Rita/tools/world-taxonomy.php.\n"
        . "\nREPLACE INTO rita_lex (stem_n, lemma, paradigm, stem, pos, gender, anim, aspect, trans, kind) VALUES\n"
        . implode(",\n", array_map(fn($x) => "  ({$q($x[0])}, {$q($x[1])}, {$q($x[2])}, {$q($x[3])}, 'NOUN', {$q($x[5])}, {$x[6]}, NULL, NULL, 'common')", $lexRows)) . ";\n";
}
if ($forms !== []) {
    ksort($forms);
    $rows = [];
    foreach ($forms as $lemma => $fs) foreach ($fs as $g => $f) $rows[] = "  ({$q($lemma)}, {$q($g)}, {$q($f)}, {$q($formNote)})";
    $sql .= "\nDELETE FROM rita_wordform_exception WHERE note_ru = {$q($formNote)};\n"
        . "REPLACE INTO rita_wordform_exception (lemma, gram, form, note_ru) VALUES\n" . implode(",\n", $rows) . ";\n";
}
$out["{$root}/kb/99-eye-taxonomy.sql"] = $sql;

$stale = [];
foreach ($out as $f => $sql) {
    if ($check) { if (!is_file($f) || file_get_contents($f) !== $sql) $stale[] = substr($f, strlen($root) - 4); }
    else file_put_contents($f, $sql);
}
if ($stale !== []) { fwrite(STDERR, "SQL отстал от таблицы: " . implode(', ', $stale) . " — php Rita/tools/world-taxonomy.php\n"); exit(1); }
$nNew = 0; foreach ($sections as $s) foreach ($s['rows'] as $r) $nNew += $r['reuse'] ? 0 : 1;
echo ($check ? 'Сверено' : 'Записано') . ': разделов ' . count($sections) . ", новых понятий {$nNew}, классов COCO " . count($seenC) . ', ImageNet ' . count($seenI) . ', новых слов ' . count($lexRows) . "\n";
