<?php
declare(strict_types=1);

/**
 * Замер скорости арбитра прочтений (f2-1-4): прогретая реплика чата укладывается в бюджет ≤ 55 мс, а фаза проб
 * (SAVEPOINT-откат шлюзов) не удваивает разбор. Печатает JSON с числами; утверждает их тест
 * Rita/tests/rita-arbitrator.test.mjs.
 *
 * Мерило — полный цикл RitaThink::think (разбор → арбитр со всеми пробами → речь), время берётся вокруг одного вызова
 * на прогретой памяти: развёртывание картины мира и первая реплика не считаются (бюджет реплики — отклик на уже
 * открытом разговоре). Отдельно меряется только соревнование арбитра (decide) с подставными шлюзами — чистая цена
 * фазы проб без речи.
 */

putenv('RITA_AUTOSYNC=off');
$memDir = getenv('RITA_MEMORY_DIR') ?: sys_get_temp_dir() . '/rita-arb-speed-mem-' . getmypid();
putenv('RITA_MEMORY_DIR=' . $memDir);

require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';
require_once dirname(__DIR__) . '/brain/core/think/mind/RitaArbitrator.php';
require_once dirname(__DIR__) . '/brain/language/understanding/RitaReadingCandidate.php';

$arb = 'on';
foreach (array_slice($argv, 1) as $a) if (str_starts_with($a, '--arb=')) $arb = substr($a, 6);

$db = sys_get_temp_dir() . '/rita-arb-speed-' . getmypid() . '.sqlite';
foreach ([$db, $db . '-wal', $db . '-shm'] as $x) @unlink($x);
$mem = RitaMemory::open($db);
$mem->deploy(null, $memDir);
// Сравнение с выключенным соревнованием (arbitrator = off): та же память, но шлюзы идут прежним путём — разница
// медиан и есть чистая цена арбитра на реплику.
if ($arb !== 'on') $mem->exec("UPDATE rita_order SET dir = 'off' WHERE version = 1 AND tbl = 'guard' AND key_name = 'arbitrator'");
$rita = new RitaThink($mem, null);

// Реплики обычного разговора: чтение текста, вопрос по картине мира, утверждение-обучение, причина, продолжение сцены.
$texts = [
    'Разбери текст: Медведь ест мёд.',
    'Что такое стол?',
    'Медведь ест мёд.',
    'Лёд растаял, потому что стало тепло.',
    'Спасибо, пока!',
];

// Прогрев: наполняет кэш таблиц (RitaMemory::tableGen) и построения фигур, как после первой реплики.
foreach ($texts as $i => $t) { try { $rita->think('warm-' . $i, $t, ['now' => '12:00']); } catch (Throwable) { } }

// Замер: несколько кругов по репликам в своих сеансах (порядок и накопление памяти — как в живом разговоре).
$measure = static function (RitaThink $rita, array $texts, int $rounds): array {
    $times = [];
    $reads = [];
    $probed = [];
    $gates = 0;
    for ($k = 0; $k < $rounds; $k++) {
        foreach ($texts as $i => $t) {
            $t0 = hrtime(true);
            $r = $rita->think('meas-' . $k . '-' . $i, $t, ['now' => '12:00']);
            $times[] = (hrtime(true) - $t0) / 1e6;
            $reads[] = $r['reading']['gate'] ?? null;
            if (isset($r['reading'])) {
                $probed[] = (int)($r['reading']['probed'] ?? 0);
                $gates = max($gates, (int)($r['reading']['count'] ?? 0));
            }
        }
    }
    sort($times);
    return ['times' => $times, 'gates' => $reads, 'probed' => $probed, 'total' => $gates];
};
$run = $measure($rita, $texts, 6);
$n = count($run['times']);
$median = $run['times'][intdiv($n, 2)];
$p90 = $run['times'][(int)floor(0.9 * ($n - 1))];
$max = max($run['times']);
$arbitrated = count(array_filter($run['gates'], static fn($g) => $g !== null));
$probedMin = $run['probed'] === [] ? 0 : min($run['probed']);
$probedMax = $run['probed'] === [] ? 0 : max($run['probed']);
$gatesTotal = $run['total'];

// Чистая цена соревнования арбитра: 16 подставных шлюзов, каждый читает rita_wm на пробе (SAVEPOINT) и откатывается.
final class RSpeedGuest implements RitaReadingCandidate
{
    public function __construct(private int $i, private RitaMemory $mem) {}
    public function propose(RitaBoard $b): ?array
    {
        $this->mem->value('SELECT COUNT(*) FROM rita_wm');
        return ['gate' => 'g' . $this->i, 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
            'specificity' => 1.0, 'spec' => 'world', 'payload' => []];
    }
    public function execute(RitaBoard $b, mixed $p): array { return ['reply' => 'x']; }
}
$arbt = new RitaArbitrator($mem);
for ($i = 0; $i < 16; $i++) $arbt->add(new RSpeedGuest($i, $mem));
$board = new RitaBoard($mem, 'speed', 1);
$content = [['i' => 0, 'lemma' => 'stol', 'serious' => true, 'concept' => 'obj:table']];
$arbt->decide($board, $content, false); // прогрев кэша весов
$dt = [];
for ($k = 0; $k < 20; $k++) {
    $t0 = hrtime(true);
    $arbt->decide($board, $content, false);
    $dt[] = (hrtime(true) - $t0) / 1e6;
}
sort($dt);
$probeMedian = $dt[intdiv(count($dt), 2)];

// Пробы под повторением: шлюз-писатель на каждой пробе вставляет строку в rita_wm; после сотни соревнований в базе
// не должно остаться ни следа, а время последней сотни не должно вырасти против первой — проба не копит мусор и не
// деградирует.
final class RSpeedWriter implements RitaReadingCandidate
{
    public function __construct(private RitaMemory $mem) {}
    public function propose(RitaBoard $b): ?array
    {
        $this->mem->exec("INSERT INTO rita_wm (session,id,kind,turn,body,ring,expires) VALUES ('speed','probe','turn',1,'x',NULL,'')");
        return ['gate' => 'writer', 'act' => 'tell', 'explained_tokens' => [], 'unexplained_serious' => [],
            'specificity' => 1.0, 'spec' => 'world', 'payload' => []];
    }
    public function execute(RitaBoard $b, mixed $p): array { return ['reply' => 'x']; }
}
$arbw = new RitaArbitrator($mem);
$arbw->add(new RSpeedWriter($mem));
$arbw->add(new RSpeedGuest(99, $mem));
$batch = static function (RitaArbitrator $a, RitaBoard $b, array $c): float {
    $t0 = hrtime(true);
    for ($k = 0; $k < 100; $k++) $a->decide($b, $c, false);
    return (hrtime(true) - $t0) / 1e6;
};
$firstBatch = $batch($arbw, $board, $content);
$lastBatch = $batch($arbw, $board, $content);
$probeLeak = (int)$mem->value("SELECT COUNT(*) FROM rita_wm WHERE session = 'speed'");

foreach ([$db, $db . '-wal', $db . '-shm'] as $x) @unlink($x);

$mode = ($arb === 'on') ? 'arb' : 'plain';
echo json_encode([
    'mode' => $mode,
    'samples' => $n,
    'reply_median_ms' => round($median, 2),
    'reply_p90_ms' => round($p90, 2),
    'reply_max_ms' => round($max, 2),
    'arbitrated' => $arbitrated,
    'probed_min' => $probedMin,
    'probed_max' => $probedMax,
    'gates_total' => $gatesTotal,
    'probe_median_ms' => round($probeMedian, 2),
    'probe_leak' => $probeLeak,
    'probe_batch_first_ms' => round($firstBatch, 2),
    'probe_batch_last_ms' => round($lastBatch, 2),
], JSON_UNESCAPED_UNICODE), "\n";
