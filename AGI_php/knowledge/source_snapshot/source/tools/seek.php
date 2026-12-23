<?php
declare(strict_types=1);
/**
 * Поиск решения вместо «не знаю» (Rita/docs/70-SEEK-INSTEAD-OF-UNKNOWN.md, D-351r).
 *   php Rita/tools/seek.php --db=<база> --question="Из чего состоит насос?" --text=<файл.txt> [--title=… --url=…] [--out=<папка>]
 *   php Rita/tools/seek.php --db=<база> --question="…" --wiki="насос" [--lang=ru] [--out=<папка>]   — страница Википедии (нужна сеть)
 *   php Rita/tools/seek.php --db=<база> --eval[=N] [--inject]   — И-15/И-16 на текстах сутей и фактов картины мира
 * Ход — файлом: <out>/seek-<время>.md (для человека) и .json (тот же ход данными; тот же вход → тот же ход).
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/reasoning/RitaSeek.php';
ini_set('memory_limit', '3072M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-zA-Z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$db = (string)($opt['db'] ?? $root . '/var/brain.sqlite');
$mem = RitaMemory::open($db);
$read = new RitaHypRead($mem, $db);
$hyp = new RitaHypothesis($read, ':memory:', ['hops' => 1] + (isset($opt['genuskinds']) ? ['genus_kinds' => (int)$opt['genuskinds']] : []));
$seek = new RitaSeek($hyp, $read, new RitaTextEntities($mem));
foreach (['sense', 'deverbal', 'senserel', 'lca', 'sentsense', 'multi'] as $k) { if (isset($opt['no' . $k])) $seek->opt[$k] = false; if (isset($opt[$k])) $seek->opt[$k] = true; }
$REL = ['is_a' => 'род', 'has_part' => 'состоит из', 'part_of' => 'часть', 'made_of' => 'материал', 'used_for' => 'назначение', 'causes' => 'причина → следствие'];
$name = function (string $id) use ($mem): string { $r = $mem->row('SELECT head, mods FROM rita_concept WHERE id = ?', [$id]); return $r ? trim(str_replace(',', ' ', (string)$r['mods']) . ' ' . $r['head']) : $id; };

/** Страница Википедии через API (тот же, что wikipediaSource в Rita/js/rita-research.mjs). */
function wikiPage(string $q, string $lang): ?array
{
    $get = function (array $p) use ($lang) {
        $u = "https://{$lang}.wikipedia.org/w/api.php?" . http_build_query($p + ['format' => 'json']);
        // curl: учитывает прокси и сертификаты среды (HTTPS_PROXY, CURL_CA_BUNDLE), Викимедиа просит User-Agent.
        $c = curl_init($u);
        curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20, CURLOPT_USERAGENT => 'RitaSeek/1.0 (mir_web research)']);
        if ($ca = getenv('CURL_CA_BUNDLE') ?: getenv('SSL_CERT_FILE')) curl_setopt($c, CURLOPT_CAINFO, $ca);
        $r = curl_exec($c);
        $code = curl_getinfo($c, CURLINFO_HTTP_CODE);
        curl_close($c);
        return $r === false || $code !== 200 ? null : json_decode((string)$r, true);
    };
    $s = $get(['action' => 'query', 'list' => 'search', 'srsearch' => $q, 'srlimit' => 1]);
    $t = $s['query']['search'][0]['title'] ?? null;
    if ($t === null) return null;
    $x = $get(['action' => 'query', 'prop' => 'extracts', 'explaintext' => 1, 'exsectionformat' => 'plain', 'titles' => $t]);
    $page = $x === null ? null : (array_values($x['query']['pages'] ?? [])[0] ?? null);
    return $page === null ? null : ['source' => 'Википедия', 'title' => $t, 'url' => "https://{$lang}.wikipedia.org/wiki/" . rawurlencode(str_replace(' ', '_', $t)), 'text' => (string)($page['extract'] ?? '')];
}

if (isset($opt['eval'])) {
    // И-15/И-16 (заменитель Википедии, пока сеть закрыта): страница понятия — его тексты сутей и фактов; все связи понятия
    // скрыты в сеансе; верно — извлечённая связь совпала со скрытой строкой картины мира.
    $rels = array_keys($REL);
    $in = implode(',', array_fill(0, count($rels), '?'));
    $con = array_column($mem->rows("SELECT DISTINCT e.concept FROM rita_essence e WHERE e.note_ru <> '' AND e.concept LIKE 'obj:%' AND EXISTS (SELECT 1 FROM rita_relation r WHERE r.subj = e.concept AND r.rel IN ($in)) ORDER BY e.concept", $rels), 'concept');
    $N = $opt['eval'] === true ? 200 : (int)$opt['eval'];
    $step = max(1, intdiv(count($con), $N));
    $G = $read->graph();
    $isa = function (string $x, string $y) use ($G): bool { $seen = []; $st = [$x]; while ($st !== [] && count($seen) < 80) { $z = array_pop($st); foreach ($G['out'][$z]['is_a'] ?? [] as $p) { if ($p === $y) return true; if (!isset($seen[$p])) { $seen[$p] = true; $st[] = $p; } } } return false; };
    $m = ['consistent' => 0, 'pages' => 0, 'facts' => 0, 'correct' => 0, 'wrong' => 0, 'pass_correct' => 0, 'pass_wrong' => 0, 'truth' => 0, 'recalled' => 0, 'unmapped' => 0, 'inj' => 0, 'inj_rejected' => 0, 'byRel' => []];
    $t0 = microtime(true);
    for ($i = 0; $i < count($con) && $m['pages'] < $N; $i += $step) {
        $s = $con[$i];
        $truth = [];
        foreach ($mem->rows("SELECT rel, obj FROM rita_relation WHERE subj = ? AND rel IN ($in)", array_merge([$s], $rels)) as $r) $truth["{$r['rel']}|{$r['obj']}"] = true;
        $text = implode(' ', array_map(fn($r) => rtrim((string)$r['note_ru'], '. ') . '.', $mem->rows("SELECT note_ru FROM rita_essence WHERE concept = ? AND note_ru <> '' ORDER BY n", [$s])));
        $inj = null;
        if (isset($opt['inject'])) {
            // Подмешанная ложь: «<часть> состоит из <целого>» (обратная часть) — проверка должна отвергнуть.
            $p = $mem->value("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'has_part' LIMIT 1", [$s]);
            if ($p) { $inj = [(string)$p, 'has_part', $s]; $text .= ' ' . mb_strtoupper(mb_substr($name((string)$p), 0, 1)) . mb_substr($name((string)$p), 1) . ' состоит из ' . $name($s) . '.'; }
        }
        $sid = $hyp->open("seek:$s", [$s], fn($a, $r, $b) => ($a === $s && in_array($r, $rels, true)) || ($b === $s && $r === 'part_of'));
        $res = $seek->seek($sid, "eval $s", [['source' => 'картина мира: суть и факты', 'title' => $s, 'url' => "kb:$s", 'text' => $text, 'focus' => $s]]);
        $hyp->close($sid);
        $m['pages']++; $m['unmapped'] += $res['counts']['unmapped']; $m['truth'] += count($truth);
        $got = [];
        foreach ($res['facts'] as $f) {
            if ($inj !== null && [$f['subj'], $f['rel'], $f['obj']] === $inj) { $m['inj']++; if ($f['verdict'] === 'rejected') $m['inj_rejected']++; continue; }
            if ($f['subj'] !== $s) continue;
            $m['facts']++;
            $ok = isset($truth["{$f['rel']}|{$f['obj']}"]);
            // Согласно с деревом родов: значение — род или вид скрытого значения той же связи (мальчик — ребёнок при
            // скрытом «мальчик is_a человек», ребёнок is_a человек).
            if (!$ok) foreach ($truth as $k => $_) { [$tr, $to] = explode('|', $k, 2); if ($tr === $f['rel'] && ($isa($f['obj'], $to) || $isa($to, $f['obj']))) { $m['consistent']++; break; } }
            $hw = &$m['byHow'][$f['how'] ?? '']; $hw ??= [0, 0]; $hw[0]++; if ($ok) $hw[1]++; unset($hw);
            $b = &$m['byRel'][$f['rel']]; $b ??= [0, 0]; $b[0]++; if ($ok) $b[1]++; unset($b);
            if ($ok) { $m['correct']++; $got["{$f['rel']}|{$f['obj']}"] = true; if ($f['verdict'] !== 'rejected') $m['pass_correct']++; }
            else { $m['wrong']++; if ($f['verdict'] !== 'rejected') $m['pass_wrong']++; if (isset($opt['show']) && $m['wrong'] <= (int)$opt['show']) printf("  неверно: %s %s %s (%s) — «%s»\n", $s, $f['rel'], $f['obj'], $f['verdict'] . ($f['why'] ? ":{$f['why']}" : ''), $f['sentence']); }
        }
        $m['recalled'] += count($got);
    }
    printf("Страниц %d (тексты сутей и фактов картины мира, все связи понятия скрыты), %.1f с\n", $m['pages'], microtime(true) - $t0);
    printf("  И-15 извлечено связей %d: верных %d (точность %.1f %%), восстановлено скрытых %d из %d (полнота %.1f %%); оборот без сущностей %d\n",
        $m['facts'], $m['correct'], 100 * $m['correct'] / max(1, $m['facts']), $m['recalled'], $m['truth'], 100 * $m['recalled'] / max(1, $m['truth']), $m['unmapped']);
    printf("  из неверных согласны с деревом родов (род или вид скрытого значения): %d — точность с ними %.1f %%\n", $m['consistent'], 100 * ($m['correct'] + $m['consistent']) / max(1, $m['facts']));
    printf("  после проверок: верных прошло %d из %d (%.1f %%), неверных прошло %d из %d (%.1f %%) — точность выдачи %.1f %%\n",
        $m['pass_correct'], $m['correct'], 100 * $m['pass_correct'] / max(1, $m['correct']), $m['pass_wrong'], $m['wrong'], 100 * $m['pass_wrong'] / max(1, $m['wrong']),
        100 * $m['pass_correct'] / max(1, $m['pass_correct'] + $m['pass_wrong']));
    foreach ($m['byRel'] as $r => [$n, $ok]) printf("    %-9s %d, верных %.0f %%\n", $r, $n, 100 * $ok / max(1, $n));
    foreach ($m['byHow'] ?? [] as $r => [$n, $ok]) printf("    найдено как %-8s %d, верных %.0f %%\n", $r, $n, 100 * $ok / max(1, $n));
    if (isset($opt['inject'])) printf("  И-16 подмешанная ложь (обратная часть): извлечено %d, отвергнуто %d\n", $m['inj'], $m['inj_rejected']);
    exit(0);
}

if (isset($opt['ask']) || isset($opt['askeval'])) {
    // И-14: вопрос → точный контур (RitaThink) → если не знает — поиск: собственные тексты картины мира, затем Википедия
    // (--wiki, если сеть есть) → вариант с источником; ход — файлом.
    $think = new RitaThink($mem);
    $ask = function (string $q) use ($think, $seek, $hyp, $opt) {
        $r = $think->think('seek-' . md5($q), $q);
        $unk = RitaSeek::unknownOf($r);
        if ($unk === []) return ['q' => $q, 'reply' => $r['reply'], 'unknown' => false];
        $u = $unk[0];
        $pages = [];
        if (isset($u['subj']) && ($p = $seek->ownTexts($u['subj'])) !== null) $pages[] = $p;
        if (isset($opt['wiki'])) { $w = wikiPage((string)($u['word'] ?? $q), (string)($opt['lang'] ?? 'ru')); if ($w !== null) { $w['focus'] = $u['subj'] ?? null; $pages[] = $w; } }
        if ($pages === []) return ['q' => $q, 'reply' => $r['reply'], 'unknown' => true, 'seek' => null, 'why' => 'no_source'];
        $sid = $hyp->open('ask', [$u['subj'] ?? 'obj:thing'], []);
        $res = $seek->seek($sid, $q, $pages, isset($u['subj']) ? ['subj' => [$u['subj']], 'rel' => [$u['rel']]] : []);
        $hyp->close($sid);
        return ['q' => $q, 'reply' => $r['reply'], 'unknown' => true, 'need' => $u, 'seek' => $res];
    };
    $say = function (array $x) use ($name, $REL): string {
        if (!$x['unknown']) return $x['reply'];
        if (($x['seek']['answer'] ?? []) === []) return $x['reply'] . ' [поиск: ' . ($x['why'] ?? 'вариантов, прошедших проверки, нет') . ']';
        $a = $x['seek']['answer'];
        $vals = implode(', ', array_unique(array_map(fn($v) => $name($v['obj']), $a)));
        $src = $a[0]['source'] === 'kb_texts' ? 'мои тексты о понятии (суть и факты), связь в знаниях не записана' : "{$a[0]['source']}: {$a[0]['url']}";
        return sprintf('Готового знания не было — нашла и проверила картиной мира (предположение): %s — %s — %s. Источник: %s; цитата: «%s».',
            $name($a[0]['subj']), $REL[$a[0]['rel']] ?? $a[0]['rel'], $vals, $src, $a[0]['quote']);
    };
    if (isset($opt['ask'])) { $x = $ask((string)$opt['ask']); echo $say($x), "\n"; exit(0); }
    // Мерило: понятия, у которых связь не записана, а в собственных текстах есть оборот этой связи.
    $tpl = ['has_part' => ['Из чего состоит %s?', ['состоит из', 'включает', 'содержит']], 'made_of' => ['Из чего делают %s?', ['делают из', 'изготавливают из', 'сделан']],
        'used_for' => ['Для чего нужен %s?', ['используют для', 'служит для', 'применяют для', 'предназначен']]];
    $m = ['asked' => 0, 'unknown' => 0, 'variant' => 0, 'still' => 0, 'knew' => 0];
    $gaps = [];
    $samples = [];
    foreach ($tpl as $rel => [$q0, $cues]) {
        $w = implode(' OR ', array_map(fn($c) => "e.note_ru LIKE '%$c%'", $cues));
        $seenQ = [];
        foreach (array_column($mem->rows("SELECT DISTINCT e.concept FROM rita_essence e WHERE e.concept LIKE 'obj:%' AND ($w) AND NOT EXISTS (SELECT 1 FROM rita_relation r WHERE r.subj = e.concept AND r.rel = ?) ORDER BY e.concept", [$rel]), 'concept') as $c) {
            $q = sprintf($q0, $name((string)$c));
            if (isset($seenQ[$q])) continue;   // одно имя у нескольких понятий — один вопрос
            $seenQ[$q] = true;
            $x = $ask($q); $m['asked']++;
            if (!$x['unknown']) { $m['knew']++; continue; }
            $m['unknown']++;
            if (($x['seek']['answer'] ?? []) !== []) { $m['variant']++; if (count($samples) < (int)($opt['show'] ?? 8)) $samples[] = "  $q → " . $say($x); }
            else { $m['still']++;
                // Журнал недостающего (П-66): слово после оборота, которое не стало понятием, — с вопросом и цитатой.
                foreach ($x['seek']['trace'][3]['unmapped'] ?? [] as $u) if (($u['missing'] ?? '') !== '' && !in_array($u['missing'], ['subject', 'value'], true))
                    $gaps[] = ['concept' => $x['need']['subj'] ?? '', 'rel' => $x['need']['rel'] ?? '', 'word' => $u['missing'], 'cue' => trim($u['cue']), 'quote' => $u['sentence'], 'q' => $q];
                if ($x['seek'] === null) $gaps[] = ['concept' => $x['need']['subj'] ?? '', 'rel' => $x['need']['rel'] ?? '', 'word' => '', 'cue' => '', 'quote' => '', 'q' => $q]; if (isset($opt['why'])) { $fx = $x['seek']['facts'] ?? []; printf("  нет варианта: %s | извлечено %s | без сущностей: %s\n", $q, json_encode(array_map(fn($f) => "{$f['rel']}:{$f['obj']}:{$f['verdict']}" . ($f['why'] ? "({$f['why']})" : ''), $fx), JSON_UNESCAPED_UNICODE), implode(', ', array_map(fn($u) => $u['cue'] . '→' . $u['missing'], $x['seek']['trace'][3]['unmapped'] ?? []))); } }
        }
    }
    printf("И-14 вопросов %d: Рита ответила сама %d; «не знаю» %d → вариант с источником %d (%.1f %%), осталось без варианта %d\n", $m['asked'], $m['knew'], $m['unknown'], $m['variant'], 100 * $m['variant'] / max(1, $m['unknown']), $m['still']);
    echo implode("\n", $samples), "\n";
    if (isset($opt['gaps'])) {
        // Задание Луне из журнала поиска (П-66): чего не хватило, чтобы ответить вместо «не знаю».
        $byWord = [];
        foreach ($gaps as $g) if ($g['word'] !== '') $byWord[$g['word']][] = $g;
        $lines = [];
        foreach ($byWord as $w => $gs) $lines[] = sprintf("| %s | %s | %s | «%s» |", $w, implode(', ', array_unique(array_map(fn($g) => $g['concept'] . ' ' . $g['rel'], $gs))), $gs[0]['cue'], mb_substr($gs[0]['quote'], 0, 160));
        $file = (string)$opt['gaps'];
        $md = "# Поиск вместо «не знаю» — недостающие действия и понятия (задание из журнала поиска, П-66, L-139)

"
            . "Рита не смогла ответить на вопросы ниже: в её собственных текстах ответ есть, но слово после оборота не стало понятием
"
            . "картины мира (чаще всего — действие по отглагольному имени: «для охлаждения» → охлаждать). Ты — источник данных:
"
            . "по правилам `tools/conveyor/rita-domains/common.md` добавь недостающее **действие** (`act:*` — понятие, суть, слово-глагол)
"
            . "или понятие и **ту связь, о которой спросили** (`used_for`, `has_part`, `made_of`) у понятия из второй колонки — только если
"
            . "она верна; не уверен — строка `rita_doubt`. Пробы — вопрос из списка с верным ответом.

"
            . "Файл — `Rita/kb/world/<ветвь понятия>/NN-sk1.sql`, метка строк — по имени файла.

"
            . "| слово | понятие и связь | оборот | цитата из текста Риты |
| --- | --- | --- | --- |
" . implode("
", $lines) . "

"
            . "Вопросы: " . implode('; ', array_unique(array_column($gaps, 'q'))) . "

"
            . "Проверка: `node Rita/tools/world-check.mjs Rita/kb/world --probes`
";
        @mkdir(dirname($file), 0775, true);
        file_put_contents($file, $md);
        printf("Задание из журнала поиска: %s (слов %d, вопросов %d)\n", $file, count($byWord), count(array_unique(array_column($gaps, 'q'))));
    }
    exit(0);
}

// Один вопрос: страница из файла или Википедии → поиск → ответ-вариант и ход файлом.
$q = (string)($opt['question'] ?? '');
$pages = [];
if (isset($opt['text'])) $pages[] = ['source' => (string)($opt['source'] ?? 'страница от человека'), 'title' => (string)($opt['title'] ?? basename((string)$opt['text'])), 'url' => (string)($opt['url'] ?? 'file:' . $opt['text']), 'text' => (string)file_get_contents((string)$opt['text'])];
if (isset($opt['wiki'])) { $p = wikiPage((string)$opt['wiki'], (string)($opt['lang'] ?? 'ru')); if ($p === null) { fwrite(STDERR, "Википедия недоступна или ничего не нашлось (сеть среды?)\n"); exit(2); } $pages[] = $p; }
if ($pages === []) { fwrite(STDERR, "нужен --text или --wiki\n"); exit(2); }
$sid = $hyp->open('seek', ['obj:thing'], []);
$r = $seek->seek($sid, $q, $pages);
$md = "# Ход поиска: {$q}\n\n**Данных о решении такого вопроса в знаниях не было** — использованы найденные материалы; всё ниже — "
    . "**предположение** (гипотеза), проверенное картиной мира, а не знание.\n\n## Ответ\n\n";
foreach ($r['answer'] as $a) $md .= sprintf("- %s — %s — %s (%s; источник: [%s](%s))\n  > %s\n", $name($a['subj']), $REL[$a['rel']] ?? $a['rel'], $name($a['obj']),
    $a['verdict'] === 'known' ? 'подтверждает знание' : 'новое, проверки пройдены', $a['title'] ?: $a['source'], $a['url'], $a['quote']);
if ($r['answer'] === []) $md .= "Вариантов, прошедших проверки, нет.\n";
if (($r['formulas'] ?? []) !== []) {
    $md .= "\n## Формулы из примеров (пример → расчёт)\n\n";
    foreach ($r['formulas'] as $f) $md .= sprintf("- `%s` — %s: по формуле %s, в примере %s (%s; источник: %s)\n", $f['formula'],
        $f['verdict'] === 'variant' ? 'вариант: число примера воспроизведено, размерность сходится' : ($f['verdict'] === 'rejected' ? 'отвергнута' : 'не хватает чисел примера'),
        $f['computed'] === null ? '—' : round((float)$f['computed'], 6), $f['stated'] ?? '—', $f['why'], $f['url']);
}
$md .= "\n## Ход алгоритма\n\n";
foreach ($r['trace'] as $i => $t) $md .= ($i + 1) . '. `' . $t['step'] . '` ' . json_encode(array_diff_key($t, ['step' => 1]), JSON_UNESCAPED_UNICODE) . "\n";
$md .= "\n## Отвергнутое и почему\n\n";
foreach ($r['facts'] as $f) if ($f['verdict'] === 'rejected') $md .= sprintf("- %s %s %s — не прошло: %s («%s»)\n", $f['subj'], $f['rel'], $f['obj'], $f['why'], $f['sentence']);
$out = (string)($opt['out'] ?? $root . '/var/seek');
@mkdir($out, 0775, true);
$base = $out . '/seek-' . gmdate('Ymd-His');
file_put_contents("$base.md", $md);
file_put_contents("$base.json", json_encode(['question' => $q, 'pages' => array_map(fn($p) => array_diff_key($p, ['text' => 1]), $pages)] + $r, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo $md, "\nХод файлом: $base.md, $base.json\n";
