<?php
declare(strict_types=1);

/**
 * Пресортировка опыта Риты: разложить временную память rita_learn по полкам (полезное, на проверку, мусор,
 * противоречие) и выгрузить полезное кандидатами для долговременной памяти.
 *   php Rita/tools/learn-sort.php [--db=Rita/var/lab/brain.sqlite] [--export=файл.md] [--json]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';

$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$m = RitaMemory::open($opt['db'] ?? dirname(__DIR__) . '/var/lab/brain.sqlite');
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: dirname(__DIR__) . '/var/lab/memory');
$t = new RitaTrace(); $b = new RitaBranch($m, $t); $w = new RitaWorld($m, $t);
$b->setIsa(fn($x, $y) => $w->isa($x, $y));
$count = (new RitaSort($m, new RitaWord($m), $w, $b))->run();
if (isset($opt['export'])) {
    $md = ["# Кандидаты в долговременную память Риты — " . gmdate('Y-m-d H:i'), '',
        'Полка «полезное» после пресортировки (Rita/brain/learning/RitaSort.php, таблица learn.sort). Перенос — людьми или руководителем.', ''];
    $names = ['concept' => 'Понятия', 'told' => 'Факты со слов собеседников', 'claim' => 'Роды и роли', 'word' => 'Слова', 'construction' => 'Обороты'];
    foreach ($names as $k => $title) {
        $rows = $m->rows("SELECT * FROM rita_learn WHERE status = 'useful' AND kind = ? ORDER BY seen DESC, last_at DESC", [$k]);
        if ($rows === []) continue;
        $md[] = "## {$title}"; $md[] = '';
        foreach ($rows as $r) $md[] = "- {$r['text']} — встретилось {$r['seen']} раз; {$r['suggest']}";
        $md[] = '';
    }
    file_put_contents((string)$opt['export'], implode("\n", $md));
}
echo isset($opt['json']) ? json_encode($count, JSON_UNESCAPED_UNICODE) : 'Полезное ' . $count['useful'] . ', на проверку ' . $count['review'] . ', мусор ' . $count['junk'] . ', противоречия ' . $count['conflict'] . "\n";
