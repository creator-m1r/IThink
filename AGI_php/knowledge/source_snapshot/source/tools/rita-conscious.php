<?php
declare(strict_types=1);

/**
 * Постоянный исполнитель сознания Риты (35-CONSCIOUSNESS).
 * php Rita/tools/rita-conscious.php start --session=chat1 --owner=user:1
 * php Rita/tools/rita-conscious.php goal --session=chat1 --owner=user:1 --text="реши x^2-5x+6=0, построй график и найди минимум"
 * php Rita/tools/rita-conscious.php cancel --session=chat1 --owner=user:1 --goal=3
 * php Rita/tools/rita-conscious.php compare --session=chat1 --owner=user:1 --baseline=before.json --candidate=after.json
 * php Rita/tools/rita-conscious.php work [--interval=2] [--once]
 * Исполнитель — пульс сердца Риты (RitaHeart): пока у задач есть работа, удары идут без паузы; работы нет —
 * самообучение и покой между ударами. Что делать на каждом ударе, решает ядро (RitaCore).
 * php Rita/tools/rita-conscious.php status|pause|resume|stop --session=chat1 --owner=user:1
 * --db=/путь/brain.sqlite выбирает локальную память; иначе RITA_DB_DSN или стандартная SQLite.
 */
require_once dirname(__DIR__) . '/brain/core/RitaConsciousness.php';

$args = array_slice($argv, 1);
$command = array_shift($args) ?? '';
$opts = ['session' => '', 'owner' => '', 'db' => null, 'interval' => 2, 'once' => false, 'text' => '', 'goal' => 0, 'baseline' => '', 'candidate' => '', 'decision' => ''];
foreach ($args as $a) {
    if ($a === '--once') $opts['once'] = true;
    elseif (str_starts_with($a, '--session=')) $opts['session'] = substr($a, 10);
    elseif (str_starts_with($a, '--owner=')) $opts['owner'] = substr($a, 8);
    elseif (str_starts_with($a, '--db=')) $opts['db'] = substr($a, 5);
    elseif (str_starts_with($a, '--interval=')) $opts['interval'] = (int)substr($a, 11);
    elseif (str_starts_with($a, '--text=')) $opts['text'] = substr($a, 7);
    elseif (str_starts_with($a, '--goal=')) $opts['goal'] = (int)substr($a, 7);
    elseif (str_starts_with($a, '--baseline=')) $opts['baseline'] = substr($a, 11);
    elseif (str_starts_with($a, '--candidate=')) $opts['candidate'] = substr($a, 12);
    elseif (str_starts_with($a, '--decision=')) $opts['decision'] = substr($a, 11);
    else { fwrite(STDERR, "Неизвестный аргумент: {$a}\n"); exit(2); }
}

try {
    if (!in_array($command, ['start', 'status', 'pause', 'resume', 'stop', 'goal', 'cancel', 'compare', 'work', 'weigh', 'spec'], true)) throw new InvalidArgumentException('Команда: start, status, pause, resume, stop, goal, cancel, compare, weigh, spec или work.');
    if ($opts['interval'] < 1 || $opts['interval'] > 10) throw new InvalidArgumentException('Интервал: от 1 до 10 секунд.');
    $mem = RitaMemory::open($opts['db']);
    $mem->deploy();
    // Шаг «мышление» задачи — обычная цепочка RitaThink; мозг загружается при первом таком шаге.
    $brain = null;
    $think = static function (string $text, string $session) use ($mem, &$brain): array {
        require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';
        $brain ??= new RitaThink($mem, new RitaSync($mem));
        return $brain->think($session, $text, ['person' => 'person:' . $session]);
    };
    $consciousness = new RitaConsciousness($mem, null, $think);
    if ($command !== 'work') {
        $report = static function (string $file): array {
            if ($file === '' || !is_file($file) || filesize($file) > 120000) throw new InvalidArgumentException('Нужен JSON-отчёт размером до 120000 байт.');
            $r = json_decode((string)file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($r)) throw new InvalidArgumentException('Неверный JSON-отчёт.');
            return $r;
        };
        $out = match ($command) {
            'start' => $consciousness->start($opts['session'], $opts['owner']),
            'status' => $consciousness->status($opts['session'], $opts['owner']),
            'goal' => $consciousness->addGoal($opts['session'], $opts['owner'], $opts['text']),
            'cancel' => $consciousness->cancelGoal($opts['session'], $opts['owner'], $opts['goal']),
            'compare' => $consciousness->submitComparison($opts['session'], $opts['owner'], $report($opts['baseline']), $report($opts['candidate'])),
            'weigh' => $consciousness->weighDecision($opts['session'], $opts['owner'], json_decode($opts['decision'], true, 64, JSON_THROW_ON_ERROR) ?: []),
            'spec' => $consciousness->understandSpec($opts['text']),
            default => $consciousness->command($opts['session'], $opts['owner'], $command),
        };
        echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), "\n";
        exit(0);
    }
    $heart = $consciousness->heart;
    $worker = 'worker-' . getmypid() . '-' . bin2hex(random_bytes(6));
    register_shutdown_function(static function () use ($heart, $worker): void {
        try { $heart->retireWorker($worker); } catch (Throwable) { /* истечёт по времени */ }
    });
    $running = true;
    if (function_exists('pcntl_async_signals')) {
        pcntl_async_signals(true);
        pcntl_signal(SIGTERM, static function () use (&$running): void { $running = false; });
        pcntl_signal(SIGINT, static function () use (&$running): void { $running = false; });
    }
    $beat = 0;
    do {
        $done = 0;
        try {
            if (time() !== $beat) { $heart->heartbeat($worker); $beat = time(); }
            $done = $heart->runReady();
            if ($opts['once']) echo json_encode(['cycles' => $done], JSON_THROW_ON_ERROR), "\n";
        } catch (Throwable $e) {
            fwrite(STDERR, 'Круг не сохранён: ' . $e->getMessage() . "\n");
            if ($opts['once']) exit(1);
        }
        // Частый пульс — была работа: следующий удар сразу (короткая уступка процессору); иначе покой без опроса.
        if ($running && !$opts['once']) $done > 0 ? usleep(5000) : sleep($opts['interval']);
    } while ($running && !$opts['once']);
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
