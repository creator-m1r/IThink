<?php
declare(strict_types=1);

/**
 * Игры Риты (Rita/docs/47-GAMES.md, D-266t): Рита сама строит алгоритм игры из блоков и проверяет его на опыте.
 *
 *   php Rita/tools/games.php serve [--env=tennis] [--port=8737]   — окно http://127.0.0.1:8737/: Рита играет на глазах,
 *                                                                   обучение идёт в том же процессе между кадрами
 *   php Rita/tools/games.php train [--epochs=10]                  — обучение без окна, журнал в вывод
 *   php Rita/tools/games.php report [--json]                      — мера по эпохам, алгоритм, правила, журнал
 *   php Rita/tools/games.php algorithm                            — алгоритм данными (rita-algo/1) для переноса
 *   php Rita/tools/games.php reset                                — забыть выученное этой игрой
 *   php Rita/tools/games.php bench [--epochs=8] [--blind=7] [--quick]  — обучение с нуля без памяти: мера по эпохам (JSON)
 *   --env=chess — правила ходов: Рита пробует ходы, судья Sjeng (приложение Chess в macOS) отвечает «можно» / «нельзя»
 *   --env=tennis | lander | thermo | dodge | seek | balance, и каждая с -blind (величины и действия под случайными именами)
 *   --db=путь.sqlite (по умолчанию — память лаборатории Rita/var/lab/brain.sqlite)
 */
require_once __DIR__ . '/../brain/learning/RitaAlgoLearn.php';
require_once __DIR__ . '/../brain/competences/games/RitaTennis.php';
require_once __DIR__ . '/../brain/competences/games/RitaLander.php';
require_once __DIR__ . '/../brain/competences/games/RitaChess.php';
require_once __DIR__ . '/../brain/competences/games/RitaWorlds.php';

$opt = ['env' => 'tennis', 'port' => '8737', 'epochs' => '10', 'db' => dirname(__DIR__) . '/var/lab/brain.sqlite'];
$args = [];
foreach (array_slice($argv, 1) as $a) {
    if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? '1'; else $args[] = $a;
}
$cmd = $args[0] ?? 'report';
$envs = ['tennis' => fn() => new RitaTennis(), 'tennis-blind' => fn() => new RitaBlindEnv(new RitaTennis()),
    'lander' => fn() => new RitaLander(), 'lander-blind' => fn() => new RitaBlindEnv(new RitaLander()),
    'thermo' => fn() => new RitaThermo(), 'dodge' => fn() => new RitaDodge(), 'seek' => fn() => new RitaSeek(), 'balance' => fn() => new RitaBalance(),
    'thermo-blind' => fn() => new RitaBlindEnv(new RitaThermo()), 'dodge-blind' => fn() => new RitaBlindEnv(new RitaDodge()),
    'seek-blind' => fn() => new RitaBlindEnv(new RitaSeek()), 'balance-blind' => fn() => new RitaBlindEnv(new RitaBalance()),
    'chess' => fn() => new RitaChess()];
$env = ($envs[$opt['env']] ?? throw new InvalidArgumentException("Нет игры {$opt['env']}"))();
/** Ученик по виду среды: действия и исход — RitaAlgoLearn, суждения судьи — RitaJudgeLearn. */
function learner(object $env, ?RitaMemory $mem, array $method = [], bool $live = false): object
{
    return $env instanceof RitaJudgeEnv ? new RitaJudgeLearn($env, $mem, $method, $live) : new RitaAlgoLearn($env, $mem, $method, $live);
}

if ($cmd === 'bench') {
    if (isset($opt['blind']) && !$env instanceof RitaJudgeEnv) $env = new RitaBlindEnv($env, (int)$opt['blind']);
    $quick = isset($opt['quick']) ? ($env instanceof RitaJudgeEnv ? ['calibrate_trials' => 300, 'explore_trials' => 400, 'test_trials' => 300, 'eval_trials' => 300] : RitaAlgoLearn::LIVE) : [];
    $L = learner($env, null, $quick);
    $rates = []; $balls = []; $t0 = microtime(true); $to90 = null;
    for ($i = 0; $i < (int)$opt['epochs']; $i++) {
        $rates[] = round($L->epoch()['rate'], 3); $balls[] = $L->balls;
        // Быстрота: сколько попыток сыграно до первой эпохи с мерой ≥ 90 %.
        if ($to90 === null && end($rates) >= 0.9) $to90 = $L->balls;
    }
    $self = count(array_filter($L->rules, static fn($r) => $r['origin'] === 'self'));
    echo json_encode(['env' => $env->name(), 'rates' => $rates, 'balls' => $balls, 'balls_to_90' => $to90, 'seconds' => round(microtime(true) - $t0, 1), 'rules' => count($L->rules), 'self' => $self, 'hand' => count($L->rules) - $self,
        'blocks' => count($L->blocks->features), 'algorithm' => $L->algorithmText()], JSON_UNESCAPED_UNICODE), "\n";
    exit(0);
}

$mem = RitaMemory::open($opt['db']);
RitaAlgoLearn::ensure($mem);

switch ($cmd) {
    case 'reset':
        RitaAlgoLearn::forget($mem, $env->name());
        echo "Выученное игрой «{$env->title()}» забыто.\n";
        break;

    case 'train':
        $L = learner($env, $mem);
        for ($i = 0; $i < (int)$opt['epochs']; $i++) {
            $sum = $L->epoch();
            if (!isset($opt['quiet'])) echo implode("\n", $L->lastLog()), "\n\n";
        }
        echo $L->algorithmText(), "\n";
        break;

    case 'algorithm':
        echo json_encode(learner($env, $mem)->algorithm(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
        break;

    case 'report':
        $r = RitaAlgoLearn::report($mem, $env->name(), 30);
        if (isset($opt['json'])) { echo json_encode($r, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; break; }
        echo "Мера по эпохам (доля отбитых на новых мячах):\n";
        foreach ($r['epochs'] as $e) printf("  эпоха %3d: %3d %%  правил %d (выведено %d, руками %d)  испытано %d, принято %d, отвергнуто %d\n",
            $e['epoch'], round($e['rate'] * 100), $e['rules'], $e['self_rules'], $e['hand_rules'], $e['tested'], $e['accepted'], $e['rejected']);
        echo "\n", learner($env, $mem)->algorithmText(), "\n\nПравила по статусам: ";
        echo implode(', ', array_map(fn($k, $v) => "{$k} {$v}", array_keys($r['count']), $r['count'])), "\n\nЖурнал:\n";
        foreach (array_slice($r['log'], -12) as $l) echo "  [{$l['epoch']}] {$l['text']}\n";
        break;

    case 'serve':
        serve($env, $mem, (int)$opt['port']);
        break;

    default:
        fwrite(STDERR, "Команды: serve, train, report, algorithm, reset\n");
        exit(1);
}

/**
 * Окно и обучение — одно и то же: каждый шаг каждого мяча, на котором Рита учится (взгляд, опыт, проверка гипотезы
 * с правилом и без, мера), — кадр в окне. Скорость показа: /speed?x=1…64 (обучение не меняется, только темп).
 */
function serve(object $env, RitaMemory $mem, int $port): void
{
    $srv = @stream_socket_server("tcp://127.0.0.1:{$port}", $errno, $err) ?: throw new RuntimeException("Порт {$port}: {$err}");
    stream_set_blocking($srv, false);
    $L = learner($env, $mem, [], true);
    $view = __DIR__ . '/games-view.html';
    $clients = [];
    $gen = null; $rest = 0.0; $speed = 1; $frame = null; $hits = $misses = 0; $playSeed = 1;
    echo "Окно: http://127.0.0.1:{$port}/  (игра «{$env->title()}», эпоха {$L->epoch}, сыграно мячей {$L->balls})\n";
    while (true) {
        $t0 = microtime(true);
        while ($c = @stream_socket_accept($srv, 0)) {
            stream_set_timeout($c, 1);
            $req = (string)fread($c, 4096);
            $url = preg_match('#^GET (\S+)#', $req, $m) ? $m[1] : '/';
            $path = parse_url($url, PHP_URL_PATH);
            if ($path === '/events') {
                fwrite($c, "HTTP/1.1 200 OK\r\nContent-Type: text/event-stream\r\nCache-Control: no-cache\r\nConnection: keep-alive\r\n\r\n");
                stream_set_blocking($c, false);
                $clients[] = $c;
                continue;
            }
            if ($path === '/speed') { parse_str((string)parse_url($url, PHP_URL_QUERY), $q); $speed = max(1, min(64, (int)($q['x'] ?? 1))); }
            if ($path === '/state' || $path === '/speed') {
                $r = RitaAlgoLearn::report($mem, $env->name(), 25);
                unset($r['rules']);
                $r['text'] = $L->algorithmText();
                $r['blocks'] = ['kept' => array_column($L->blocks->features, 'name'), 'dropped' => $L->blocks->dropped];
                $r['speed'] = $speed;
                $body = json_encode($r, JSON_UNESCAPED_UNICODE); $type = 'application/json; charset=utf-8';
            } else {
                $body = (string)file_get_contents($view); $type = 'text/html; charset=utf-8';
            }
            fwrite($c, "HTTP/1.1 200 OK\r\nContent-Type: {$type}\r\nContent-Length: " . strlen($body) . "\r\nConnection: close\r\n\r\n" . $body);
            fclose($c);
        }

        // Шаги: эпоха учёбы, а когда проверять нечего — игра по алгоритму и новая эпоха через 5 минут.
        for ($k = 0; $k < $speed; $k++) {
            if ($gen === null) $gen = microtime(true) >= $rest ? $L->epochSteps() : $L->play($playSeed++);
            if ($gen->valid()) { $frame = $gen->current(); $gen->next(); }
            if ($frame && $frame['event'] === 'success') $hits++; elseif ($frame && $frame['event'] === 'fail') $misses++;
            if (!$gen->valid()) {
                $sum = $gen->getReturn(); $gen = null;
                if (is_array($sum) && isset($sum['epoch'])) {
                    echo date('H:i:s'), ' ', implode("\n  ", $L->lastLog()), "\n";
                    $rest = $sum['idle'] ? microtime(true) + 300 : 0.0;
                }
            }
        }
        if ($frame) {
            $out = $L->view($frame) + ['action' => $frame['action'], 'rule' => $frame['rule'], 'event' => $frame['event'], 'phase' => $frame['phase'],
                'epoch' => $L->epoch, 'version' => $L->version, 'rules' => count($L->rules), 'balls' => $L->balls, 'hits' => $hits, 'misses' => $misses, 'speed' => $speed];
            $data = 'data: ' . json_encode($out, JSON_UNESCAPED_UNICODE) . "\n\n";
            foreach ($clients as $i => $c) if (@fwrite($c, $data) === false || feof($c)) { @fclose($c); unset($clients[$i]); }
        }
        $dt = microtime(true) - $t0;
        if ($dt < 1 / 30) usleep((int)((1 / 30 - $dt) * 1e6));
    }
}
