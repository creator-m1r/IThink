<?php
declare(strict_types=1);

/**
 * Разговор с Ритой в терминале: мозг на PHP, память — SQLite (Rita/var/brain.sqlite) или MySQL (RITA_DB_DSN).
 *
 *   php Rita/tools/rita-chat.php                     — разговор; пустая строка или «выход» — конец
 *   php Rita/tools/rita-chat.php "Что такое стол?"   — одна реплика
 *   php Rita/tools/rita-chat.php --trace "…"         — с ходом мысли
 *   php Rita/tools/rita-chat.php --json "…"          — ответ целиком (план, утверждения, след)
 *   php Rita/tools/rita-chat.php --sync              — выгрузить выученное и опыт в Rita/memory
 *   --session=<id>  --db=<путь к SQLite>; --time=ЧЧ:ММ — местное время собеседника (по умолчанию — часы устройства);
 *   --event=open|idle — событие страницы без сообщения в чат;
 *   --depth=fast|normal|deep|max — глубина размышлений (бюджеты — rita_order mind.depth);
 *   --vision=сцена.json — сцена кадра от зрения (node Rita/tools/rita-see.mjs снимок.png > сцена.json), к первой реплике;
 *   --live — живая связная речь, как в чате с человеком (спецификация 71);
 *   --onboard — первое знакомство: предупреждение о памяти и выбор уровня (как в чате сайта и приложения);
 *   RITA_MEMORY_DIR — другая папка выгрузки (проверки)
 */

require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';

$args = array_slice($argv, 1);
$opt = ['trace' => false, 'json' => false, 'sync' => false, 'session' => 'cli', 'db' => null, 'time' => null];
$text = [];
foreach ($args as $a) {
    if ($a === '--trace') $opt['trace'] = true;
    elseif ($a === '--json') $opt['json'] = true;
    elseif ($a === '--sync') $opt['sync'] = true;
    elseif ($a === '--onboard') $opt['onboard'] = true;
    elseif ($a === '--live') $opt['live'] = true;
    elseif (str_starts_with($a, '--session=')) $opt['session'] = substr($a, 10);
    elseif (str_starts_with($a, '--db=')) $opt['db'] = substr($a, 5);
    elseif (str_starts_with($a, '--time=')) $opt['time'] = substr($a, 7);
    elseif (str_starts_with($a, '--event=')) $opt['event'] = substr($a, 8);
    elseif (str_starts_with($a, '--depth=')) $opt['depth'] = substr($a, 8);
    elseif (str_starts_with($a, '--vision=')) $opt['vision'] = json_decode((string)file_get_contents(substr($a, 9)), true);
    else $text[] = $a;
}

$memDir = getenv('RITA_MEMORY_DIR') ?: null;   // папка SQL-ветки выученного; по умолчанию Rita/memory
$mem = RitaMemory::open($opt['db']);
$deploy = $mem->deploy(null, $memDir);
$sync = new RitaSync($mem, $memDir);
if ($opt['sync']) { echo json_encode($sync->export(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
$rita = new RitaThink($mem, $sync);

$say = function (string $line) use ($rita, &$opt): void {
    $t0 = hrtime(true);
    // Местное время собеседника — явный вход мышления; часовой пояс — устройства (date_default_timezone_get).
    try {
        $r = $rita->think($opt['session'], $line, ['now' => $opt['time'] ?? date('H:i')] + (isset($opt['event']) ? ['event' => $opt['event']] : [])
            + (isset($opt['depth']) ? ['depth' => $opt['depth']] : []) + (!empty($opt['onboard']) ? ['onboard' => true] : []) + (!empty($opt['live']) ? ['live_speech' => true] : []) + (is_array($opt['vision'] ?? null) ? ['vision' => $opt['vision']] : []));
    } catch (InvalidArgumentException $e) {
        if ($opt['json']) echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE), "\n";
        else echo "Рита: {$e->getMessage()}\n";
        return;
    }
    unset($opt['vision']);
    $ms = intdiv(hrtime(true) - $t0, 1_000_000);
    if ($opt['json']) { echo json_encode($r, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; return; }
    echo "Рита: {$r['reply']}\n";
    if ($opt['trace']) {
        echo "      [{$r['act']} → {$r['competence']} → {$r['query']} → {$r['move']}; глубина " . ($r['depth'] ?? 'normal') . "; {$ms} мс; {$r['revision']}]\n";
        echo preg_replace('/^/m', '      ', $r['trace_text']), "\n";
    }
};

if ($text !== [] || isset($opt['event'])) { $say(implode(' ', $text)); exit(0); }

if ($deploy['loaded']) fwrite(STDERR, "Память развёрнута: {$deploy['statements']} операторов, ревизия {$mem->revision()}\n");
while (true) {
    $line = readline('Ты: ');
    if ($line === false || trim($line) === '' || mb_strtolower(trim($line)) === 'выход') break;
    readline_add_history($line);
    $say($line);
}
