<?php
declare(strict_types=1);
/**
 * Распознавание поступающего текста (Rita/docs/57-ENTITY-TRANSFORMER.md, Т6, D-291r): какая доля текста становится
 * сущностями картины мира с признаками и действиями. Корпус — лекции Академии (data/academy, живой связный текст),
 * вопросы проб картины мира и эталоны понимания. Уровни:
 *   слово      — словоформа разобрана словарём (своим или большим Rita/lex), не догадкой;
 *   сущность   — именная группа → понятие: точно (имя с признаками), через род (главное слово — понятие, признаки — свойства),
 *                только слово (значения нет — «лексема без сущности»), не знаю;
 *   признак    — прилагательное группы: часть имени понятия, свойство (prop:) или значение слова;
 *   действие   — глагол → действие картины мира (act:).
 * Итог — доли и самые частые нераспознанные леммы по видам: это очередь на пополнение (данные — Luna, правила — код).
 *   php Rita/tools/text-coverage.php [--src=academy,probes,fixtures] [--limit=N] [--top=30] [--json=файл]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '4096M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__); $repo = dirname($root);
$m = RitaMemory::open((string)($opt['db'] ?? sys_get_temp_dir() . '/rita-text-coverage.sqlite'));
$m->deploy(null, sys_get_temp_dir() . '/rita-text-coverage-memory');
$tr = new RitaTrace(); $w = new RitaWord($m); $W = new RitaWorld($m, $tr);
$p = new RitaSentence($w, $m, $tr, fn($l) => $w->senses($l) !== [] || $W->findByName($l, []) !== null || $W->hasHead($l));

// Корпус: предложения по источникам.
$src = explode(',', (string)($opt['src'] ?? 'academy,probes,fixtures'));
$texts = [];
$split = fn(string $s) => array_filter(array_map('trim', preg_split('/(?<=[.!?…])\s+/u', $s)), fn($x) => mb_strlen($x) > 2);
if (in_array('academy', $src, true)) foreach (glob($repo . '/data/academy/*/*.txt') as $f) {
    $t = preg_replace('/\+(?=[аеёиоуыэюяАЕЁИОУЫЭЮЯ])/u', '', str_replace("\u{0301}", '', (string)file_get_contents($f)));   // ударения: U+0301 и «+»
    foreach ($split($t) as $s) $texts[] = ['academy', $s];
}
if (in_array('probes', $src, true)) {
    $files = []; $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/kb/world'));
    foreach ($it as $f) if (preg_match('/probes-[^\/]*\.json$/', (string)$f)) $files[] = (string)$f;
    sort($files);
    foreach ($files as $f) foreach ((array)json_decode((string)file_get_contents($f), true) as $pr) if (is_string($pr['q'] ?? null)) $texts[] = ['probes', $pr['q']];
}
if (in_array('fixtures', $src, true)) {
    foreach (['understand-eval', 'understand-holdout', 'comprehend-bench'] as $fx) {
        $j = json_decode((string)@file_get_contents($root . "/tests/fixtures/{$fx}.json"), true);
        foreach ((array)($j['items'] ?? []) as $it) foreach ($split((string)($it['text'] ?? '')) as $s) $texts[] = ['fixtures', $s];
    }
}
// Равномерная выборка при --limit (шаг по корпусу, без случайности).
if (isset($opt['limit']) && count($texts) > (int)$opt['limit']) { $k = count($texts) / (int)$opt['limit']; $texts = array_map(fn($i) => $texts[(int)floor($i * $k)], range(0, (int)$opt['limit'] - 1)); }

// --engine=entities — мера готового результата чтения (RitaTextEntities: смысл в контексте всего документа, Т5 + Т6):
// документ — файл лекции целиком, вопрос пробы — сам по себе.
if (($opt['engine'] ?? '') === 'entities') {
    $te = new RitaTextEntities($m, $W, $w);
    $docs = [];
    if (in_array('academy', $src, true)) foreach (glob($repo . '/data/academy/*/*.txt') as $f) $docs[] = ['academy', (string)file_get_contents($f)];
    foreach ($texts as [$s, $x]) if ($s !== 'academy') $docs[] = [$s, $x];
    if (isset($opt['limit'])) $docs = array_slice($docs, 0, (int)$opt['limit']);
    $S = []; $how = []; $miss = []; $t0 = microtime(true);
    foreach ($docs as [$s, $x]) {
        $r = $te->read($x);
        foreach (['всё', $s] as $k) foreach ($r['stats'] as $kk => $v) $S[$k][$kk] = ($S[$k][$kk] ?? 0) + $v;
        foreach ($r['sentences'] as $sn) {
            foreach ($sn['entities'] ?? [] as $e) { $how[$s][$e['how']] = ($how[$s][$e['how']] ?? 0) + 1; $how['всё'][$e['how']] = ($how['всё'][$e['how']] ?? 0) + 1; if ($e['how'] === 'unknown') $miss['сущность'][$e['head']] = ($miss['сущность'][$e['head']] ?? 0) + 1; foreach ($e['props'] as $pp) if ($pp['kind'] === 'unknown') $miss['признак'][$pp['word']] = ($miss['признак'][$pp['word']] ?? 0) + 1; }
            foreach ($sn['actions'] ?? [] as $a) if ($a['kind'] === 'unknown') $miss['действие'][$a['lemma']] = ($miss['действие'][$a['lemma']] ?? 0) + 1;
        }
    }
    $pc = fn($a, $b) => $b ? sprintf('%.1f %%', 100 * $a / $b) : '—';
    printf("документов %d, %.1f с (готовый результат чтения, смысл в контексте документа)\n", count($docs), microtime(true) - $t0);
    foreach ($S as $k => $v) {
        $h = $how[$k] ?? []; $n = max(1, array_sum($h));
        printf("%-9s сущности %s (%d: %s) | признаки %s (%d) | действия %s (%d)\n", $k, $pc($v['known'], $v['entities']), $v['entities'],
            implode(', ', array_map(fn($x) => $x . ' ' . round(100 * ($h[$x] ?? 0) / $n, 1), ['exact', 'context', 'genus', 'kinds', 'name', 'pointer', 'number', 'idiom', 'word', 'unknown'])),
            $pc($v['props_known'], $v['props']), $v['props'], $pc($v['actions_known'], $v['actions']), $v['actions']);
        if (!empty($v['pointers'])) printf("          указания связаны с сущностью: %s (%d)\n", $pc($v['pointers_ref'] ?? 0, $v['pointers']), $v['pointers']);
    }
    foreach ($miss as $k => $v) { arsort($v); echo "\nнет — {$k} (" . count($v) . "): " . implode(', ', array_map(fn($l, $n) => "{$l} {$n}", array_keys(array_slice($v, 0, (int)($opt['top'] ?? 30), true)), array_slice($v, 0, (int)($opt['top'] ?? 30), true))) . "\n"; }
    exit;
}
$C = []; $gap = []; $t0 = microtime(true);
$inc = function (string $s, string $k, int $n = 1) use (&$C) { $C[$s][$k] = ($C[$s][$k] ?? 0) + $n; $C['всё'][$k] = ($C['всё'][$k] ?? 0) + $n; };
$adj = new RitaAdjective($m, $W, $w);
$propOf = function (string $lemma) use ($m): bool {
    static $c = [];
    return $c[$lemma] ??= (bool)$m->value("SELECT 1 FROM rita_concept WHERE head = ? AND id LIKE 'prop:%' LIMIT 1", [$lemma]);
};
foreach ($texts as [$s, $text]) {
    try { $u = $p->understand((new RitaPerceive())->units($text)); } catch (Throwable $e) { $inc($s, 'ошибка разбора'); continue; }
    $words = $u['tree']['words'] ?? [];
    foreach ($words as $x) {
        if (($x['pos'] ?? '') === 'PUNCT' || ($x['pos'] ?? '') === 'NUM' || !preg_match('/\p{L}/u', (string)$x['word'])) continue;
        $inc($s, 'слов');
        $known = ($x['pos'] ?? '') !== '' && ($x['pos'] ?? '') !== 'X' && ($x['class'] ?? '') !== 'unknown' && $w->lemma((string)$x['lemma']) !== null;
        // Имя собственное («Евклид», «Мусейон») — узнано как имя (сущность-имя без рода): отдельный счёт, не словарь.
        if (!$known && ($x['pos'] ?? '') === 'PROPN') { $inc($s, 'слово разобрано'); $inc($s, 'имён собственных'); continue; }
        if ($known) $inc($s, 'слово разобрано'); else $gap['слово'][(string)($x['lemma'] ?: $x['word'])] = ($gap['слово'][(string)($x['lemma'] ?: $x['word'])] ?? 0) + 1;
        if (($x['pos'] ?? '') === 'VERB') {
            $inc($s, 'глаголов');
            if (($vm = $W->verbMeaning((string)$x['lemma'])) !== null || $w->senses((string)$x['lemma']) !== []) { $inc($s, 'действие'); $inc($s, 'глагол: ' . ($vm['kind'] ?? 'слово')); }
            else $gap['действие'][(string)$x['lemma']] = ($gap['действие'][(string)$x['lemma']] ?? 0) + 1;
        }
    }
    foreach ($u['nps'] ?? [] as $np) {
        if (($np['kind'] ?? '') !== 'word' || ($np['pos'] ?? 'NOUN') !== 'NOUN') continue;
        $head = (string)$np['head'];
        $mods = array_values(array_filter(array_map(fn($x) => $x['lemma'] ?? null, (array)$np['mods'])));
        $inc($s, 'групп');
        $exact = $W->findByName($head, $mods);
        $headC = $exact ?? $W->findByName($head, []) ?? ($W->byHead($head)[0] ?? null);
        $sense = $w->senses($head) !== [];
        if ($exact !== null) $inc($s, 'сущность точно');
        elseif ($headC !== null) $inc($s, 'сущность через род');
        elseif ($W->kindsByHead($head) !== []) $inc($s, 'сущность видами');
        elseif ($sense) $inc($s, 'сущность словом');
        else { $inc($s, 'сущность не знаю'); $gap['сущность'][$head] = ($gap['сущность'][$head] ?? 0) + 1; }
        if ($exact === null && $mods !== [] && $headC !== null) $gap['имя с признаками'][implode(' ', $mods) . ' ' . $head] = ($gap['имя с признаками'][implode(' ', $mods) . ' ' . $head] ?? 0) + 1;
        foreach ((array)($np['det'] ?? []) as $d) $inc($s, 'определителей');
        foreach ($mods as $md) {
            $inc($s, 'признаков');
            // Порядковое и количественное числительное («первый», «тысяча») — число, понято как порядок или количество.
            $am = $exact !== null ? ['kind' => 'имя'] : $adj->meaning($md);
            if ($am !== null || $w->senses($md) !== []) { $inc($s, 'признак понят'); $inc($s, 'признак: ' . ($am['kind'] ?? 'слово')); }
            else $gap['признак'][$md] = ($gap['признак'][$md] ?? 0) + 1;
        }
    }
}
$pc = fn($a, $b) => $b ? sprintf('%.1f %%', 100 * $a / $b) : '—';
printf("предложений %d, %.1f с\n", count($texts), microtime(true) - $t0);
foreach ($C as $s => $c) {
    $g = $c['групп'] ?? 0;
    printf("%-9s слова %s (%d) | сущности: точно %s, через род %s, видами %s, словом %s, не знаю %s (%d групп) | признаки %s (%d) | действия %s (%d)\n", $s,
        $pc($c['слово разобрано'] ?? 0, $c['слов'] ?? 0), $c['слов'] ?? 0,
        $pc($c['сущность точно'] ?? 0, $g), $pc($c['сущность через род'] ?? 0, $g), $pc($c['сущность видами'] ?? 0, $g), $pc($c['сущность словом'] ?? 0, $g), $pc($c['сущность не знаю'] ?? 0, $g), $g,
        $pc($c['признак понят'] ?? 0, $c['признаков'] ?? 0), $c['признаков'] ?? 0, $pc($c['действие'] ?? 0, $c['глаголов'] ?? 0), $c['глаголов'] ?? 0);
}
foreach (['признак', 'глагол'] as $pre) { $x = array_filter($C['всё'] ?? [], fn($k) => str_starts_with((string)$k, $pre . ': '), ARRAY_FILTER_USE_KEY); arsort($x); echo $pre . ' по видам: ' . implode(', ', array_map(fn($k, $v) => mb_substr($k, mb_strlen($pre) + 2) . ' ' . $v, array_keys($x), $x)) . "\n"; }
$top = (int)($opt['top'] ?? 30);
foreach ($gap as $k => $v) { arsort($v); echo "\nнет — {$k} (" . count($v) . "): " . implode(', ', array_map(fn($l, $n) => "{$l} {$n}", array_keys(array_slice($v, 0, $top, true)), array_slice($v, 0, $top, true))) . "\n"; }
if (isset($opt['json'])) file_put_contents((string)$opt['json'], json_encode(['counts' => $C, 'gaps' => $gap], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
