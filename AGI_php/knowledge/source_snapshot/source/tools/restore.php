<?php
declare(strict_types=1);

/**
 * Восстановление смысла предложения (RitaRestore, Rita/docs/46-RESTORE.md): пропуск «_» (одно слово), «…», «___», «*»,
 * «[?]» (одно–три слова), неразборчивое слово, нет начала или конца.
 *
 *   php Rita/tools/restore.php "Кошка любит пить тёплое _."     — ответ: восстановленное предложение и варианты
 *   php Rita/tools/restore.php --json "… живёт в лесу."          — всё: места, кандидаты с причинами, уверенность
 *   --noworld — без опоры на картину мира; --build — пересобрать корпус; --db=…; --corpus=…
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/language/understanding/RitaRestore.php';
ini_set('memory_limit', '2048M');

$opt = []; $text = []; $db = null; $corpus = null; $json = false; $build = false;
foreach (array_slice($argv, 1) as $a) {
    if ($a === '--json') $json = true; elseif ($a === '--noworld') $opt['world'] = false; elseif ($a === '--build') $build = true;
    elseif (str_starts_with($a, '--db=')) $db = substr($a, 5); elseif (str_starts_with($a, '--corpus=')) $corpus = substr($a, 9);
    elseif (str_starts_with($a, '--k=')) $opt['k'] = (int)substr($a, 4); else $text[] = $a;
}
$root = dirname(__DIR__);
$m = RitaMemory::open($db ?? $root . '/var/lab/brain.sqlite');
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$corpus ??= $root . '/var/restore/corpus.sqlite';
if ($build) { echo json_encode(RitaRestoreCorpus::build(dirname($root), $m, $corpus), JSON_UNESCAPED_UNICODE), "\n"; if ($text === []) exit(0); }
$word = new RitaWord($m); $tr = new RitaTrace(); $w = new RitaWorld($m, $tr);
$r = (new RitaRestore($m, $word, $w, new RitaSentence($word, $m, $tr, fn(string $l): bool => true), $corpus))->restore(implode(' ', $text), $opt);
if ($json) { echo json_encode($r, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
echo $r['restored'], "   (уверенность ", $r['confidence'], ")\n";
foreach ($r['slots'] as $s) echo '  ', ['gap' => 'пропуск', 'garbled' => 'неразборчиво «' . $s['given'] . '»', 'start' => 'нет начала', 'end' => 'нет конца'][$s['kind']], ': ',
    implode(' · ', array_map(fn($c) => $c['text'] . ($c['why'] ? ' (' . implode('; ', array_slice($c['why'], 0, 2)) . ')' : ''), $s['candidates'])), "\n";
