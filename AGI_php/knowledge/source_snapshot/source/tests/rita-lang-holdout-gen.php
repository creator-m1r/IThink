<?php
/**
 * Построитель отложенного мерила слова (Ф9-L1, f9-1-4): разворачивает базу из Rita/kb и записывает
 * Rita/exam/lang-word-holdout.json — 300 словоформ, 100 неизвестных слов и 150 опечаток с верными ответами.
 *
 * Данные берутся из знания (большой словарь rita_lex и его парадигмы rita_lex_ending, а также rita_typo_map), а не из
 * разборов: словоформа строится как основа + окончание парадигмы, ответ — (лемма, граммема) этой парадигмы;
 * незнакомое слово — основа словаря с продуктивным суффиксом и окончанием, ответ — построенная лемма; опечатка —
 * правка пары rita_typo_map или раскладки над словарным словом, ответ — исходное слово. Набор замораживается, поэтому
 * мерило можно прогнать один раз и оно не подстраивается под текущий разбор.
 *
 * Запуск (пересборка набора): php Rita/tests/rita-lang-holdout-gen.php
 */
putenv('RITA_AUTOSYNC=off');
require __DIR__ . '/../brain/core/think/RitaThink.php';

$mem = RitaMemory::open(':memory:');
$mem->deploy(null, sys_get_temp_dir() . '/rita-lang-holdout-gen');
$word = new RitaWord($mem);

mt_srand(20261114);
$norm = static fn(string $s): string => RitaWord::norm($s);

// ---------- 300 словоформ: основа + окончание парадигмы большого словаря ----------
$skipGram = ['nom_sg', 'nom_sg_m', 'nom_pl', 'acc_sg'];
$rows = $mem->rows("SELECT lemma, pos, paradigm FROM rita_lex WHERE pos IN ('NOUN','ADJ','VERB') AND kind = 'common' ORDER BY lemma");
shuffle($rows);
$wordforms = [];
$seenForm = [];
$gramIndex = 0;
foreach ($rows as $r) {
    if (count($wordforms) >= 300) break;
    $lemma = (string)$r['lemma'];
    $p = (string)$r['paradigm'];
    $grams = array_values(array_filter(
        array_column($mem->rows('SELECT gram FROM rita_lex_ending WHERE paradigm = ?', [$p]), 'gram'),
        static fn($g) => !in_array((string)$g, $skipGram, true)
    ));
    if ($grams === []) continue;
    $gram = (string)$grams[$gramIndex++ % count($grams)];
    $form = $word->inflect($lemma, $gram);
    if ($form === null || $form === '' || $form === $lemma) continue;
    if (isset($seenForm[$form])) continue;
    $seenForm[$form] = true;
    $wordforms[] = ['word' => $form, 'lemma' => $lemma, 'pos' => (string)$r['pos'], 'gram' => $gram];
}

// ---------- 100 неизвестных слов: словарная основа + продуктивный суффикс, форма во мн. твор. ----------
$sufs = ['щик', 'ник', 'чик'];
$stems = $mem->rows("SELECT stem FROM rita_lex WHERE pos = 'NOUN' AND gender = 'm' ORDER BY lemma");
shuffle($stems);
$unknown = [];
foreach ($stems as $r) {
    if (count($unknown) >= 100) break;
    $s = (string)$r['stem'];
    if (mb_strlen($s) < 2 || mb_strlen($s) > 12 || preg_match('/[ьй]$/u', $s) === 1) continue;
    $lemma = $s . $sufs[count($unknown) % count($sufs)];
    $form = $lemma . 'ами';
    if ($form === $lemma || $word->analyze($form) !== []) continue;
    $unknown[] = ['word' => $form, 'lemma' => $lemma, 'pos' => 'NOUN'];
}

// ---------- 150 опечаток: раскладка, разговорные формы, промах клавиши, слух ----------
$typos = [];
$countChar = static fn(string $hay, string $needle): int => substr_count($norm($hay), $norm($needle));

$latin = [];
foreach ($mem->rows("SELECT wrong, right FROM rita_typo_map WHERE kind = 'latin'") as $r) $latin[(string)$r['right']] = (string)$r['wrong'];
$words = $mem->rows("SELECT lemma FROM rita_lex WHERE pos IN ('NOUN','ADJ','VERB') AND kind = 'common' ORDER BY lemma");

// разговорные формы — прямо из пар
foreach ($mem->rows("SELECT wrong, right FROM rita_typo_map WHERE kind = 'colloquial' ORDER BY id") as $r) {
    $typos[] = ['word' => (string)$r['wrong'], 'fixed' => (string)$r['right'], 'kind' => 'colloquial'];
}

// раскладка: словарное слово в латинице (без букв, которых нет в карте)
$latNeed = 50;
foreach ($words as $r) {
    if ($latNeed <= 0) break;
    $lemma = (string)$r['lemma'];
    if (preg_match('/[бжхэюёъ]/u', $norm($lemma)) === 1 || mb_strlen($lemma) < 5) continue;
    $lat = '';
    $ok = true;
    foreach (mb_str_split($norm($lemma)) as $ch) { if (!isset($latin[$ch])) { $ok = false; break; } $lat .= $latin[$ch]; }
    if (!$ok || $word->analyze($lat) !== []) continue;
    $typos[] = ['word' => $lat, 'fixed' => $lemma, 'kind' => 'latin'];
    $latNeed--;
}

// промах клавиши и слух: одна буква заменена, замена и цель встречаются в слове ровно по разу
foreach (['keyboard' => 41, 'sound' => 41] as $kind => $need) {
    $rules = $mem->rows('SELECT wrong, right FROM rita_typo_map WHERE kind = ?', [$kind]);
    foreach ($rules as $rule) {
        if ($need <= 0) break;
        $wrong = (string)$rule['wrong'];
        $right = (string)$rule['right'];
        foreach ($words as $r) {
            if ($need <= 0) break;
            $lemma = (string)$r['lemma'];
            if ($countChar($lemma, $right) !== 1 || $countChar($lemma, $wrong) !== 0) continue;
            $p = mb_strpos($norm($lemma), $norm($right));
            $typo = mb_substr($lemma, 0, $p) . $wrong . mb_substr($lemma, $p + mb_strlen($right));
            if ($typo === $lemma || $word->analyze($typo) !== []) continue;
            $typos[] = ['word' => $typo, 'fixed' => $lemma, 'kind' => $kind];
            $need--;
        }
    }
}

$out = [
    'schema' => 'rita-lang-holdout/1',
    'about' => 'Отложенное мерило слова Ф9-L1 (f9-1-4): 300 словоформ, 100 неизвестных слов, 150 опечаток. '
        . 'Словоформы построены как основа + окончание парадигмы большого словаря (ответ — лемма и граммема), '
        . 'незнакомые слова — словарная основа с продуктивным суффиксом (ответ — построенная лемма), опечатки — '
        . 'пара rita_typo_map или раскладка над словарным словом (ответ — исходное слово). Набор заморожен; '
        . 'пересобирается php Rita/tests/rita-lang-holdout-gen.php.',
    'sizes' => ['wordforms' => count($wordforms), 'unknown' => count($unknown), 'typos' => count($typos)],
    'threshold' => 0.97,
    'wordforms' => $wordforms,
    'unknown' => $unknown,
    'typos' => $typos,
];
file_put_contents(__DIR__ . '/../exam/lang-word-holdout.json', json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo "wordforms=" . count($wordforms) . " unknown=" . count($unknown) . " typos=" . count($typos) . "\n";
