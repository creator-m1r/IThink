<?php
declare(strict_types=1);

/**
 * Общие средства сравнения текста с обучающими данными (D-591n): деконтаминация стенда и отбор синтетических задач.
 * Не инструмент, а деталь: вызывается из contamination.php и synth.php, ничего не печатает и не решает сам.
 */

const RITA_GRAM_N = 4;      // длина цепочки слов
const RITA_BOILER = 20;     // в скольких файлах цепочка считается общим языком, а не знанием

/** Слова текста в одном виде: строчные, ё→е, всё кроме букв и цифр — разделитель. */
function rita_words(string $text): array
{
    $text = mb_strtolower($text, 'UTF-8');
    $text = str_replace('ё', 'е', $text);
    $text = preg_replace('~[^\p{L}\p{Nd}]+~u', ' ', $text) ?? '';
    return array_values(array_filter(explode(' ', trim($text)), static fn($w) => $w !== ''));
}

/** Цепочки из N слов; короткий текст — одной цепочкой целиком (иначе смысл теряется). */
function rita_shingles(array $words): array
{
    $n = count($words);
    if ($n === 0) return [];
    if ($n <= RITA_GRAM_N) return [implode(' ', $words)];
    $out = [];
    for ($i = 0; $i + RITA_GRAM_N <= $n; $i++) $out[] = implode(' ', array_slice($words, $i, RITA_GRAM_N));
    return $out;
}

/** Обучающие SQL-файлы: база и выученное. Стенд (99-bench.sql) — экзамен, а не обучение. */
function rita_corpus_files(array $dirs = ['Rita/kb', 'Rita/memory']): array
{
    $files = [];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) continue;
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) {
            if (!$f->isFile() || $f->getExtension() !== 'sql') continue;
            $path = str_replace('\\', '/', $f->getPathname());
            if (str_ends_with($path, '/99-bench.sql')) continue;
            $files[] = $path;
        }
    }
    sort($files);
    return $files;
}

/**
 * Один проход по корпусу: для каждой искомой цепочки — в скольких файлах она встречается и в каком первом.
 * → ['count' => [цепочка => число файлов], 'where' => [цепочка => файл], 'files' => число файлов]
 */
function rita_gram_index(array $files, array $taskGrams): array
{
    $count = [];
    $where = [];
    foreach ($files as $path) {
        $seen = [];
        foreach (rita_shingles(rita_words((string)file_get_contents($path))) as $g) if (isset($taskGrams[$g])) $seen[$g] = true;
        foreach ($seen as $g => $_) {
            $count[$g] = ($count[$g] ?? 0) + 1;
            if (!isset($where[$g])) $where[$g] = $path;
        }
    }
    return ['count' => $count, 'where' => $where, 'files' => count($files)];
}
