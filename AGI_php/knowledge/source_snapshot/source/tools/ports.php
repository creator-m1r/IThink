<?php
declare(strict_types=1);

// Векторы всей картины мира (самопроверка порта vector) растут с базой: 128 МБ по умолчанию мало (L-113).
ini_set('memory_limit', '1G');

/**
 * Карта портов Риты (Rita/docs/40-MODULES.md): навигация по системе для человека и ИИ и проверка стыков.
 *
 *   php Rita/tools/ports.php                 — карта: области → порты (вход, выход, соседи)
 *   php Rita/tools/ports.php --port=solve    — что загрузить, чтобы работать только над этим модулем: порт, файлы модуля,
 *                                              контракты его входа, выхода и соседей
 *   php Rita/tools/ports.php --check         — каждый порт на своём примере: выход по контракту; файлы и контракты на месте;
 *                                              форма контракта не менялась без новой версии (замок contracts.lock.json)
 *   php Rita/tools/ports.php --lock          — записать замок версий контрактов (после того как поднял version)
 *   --json — то же данными; --db=путь.sqlite
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/ports/RitaPorts.php';

$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__, 2);
$pass = RitaPorts::passports();

// Замок версий контрактов (D-297r): отпечаток контракта без поля version. Изменил форму — подними version и запиши
// замок (--lock); изменил без новой версии — ошибка проверки: потребители контракта узнают о правке только по версии.
$contractPrints = function () use ($root): array {
    $out = [];
    foreach (glob($root . '/Rita/contracts/*.json') ?: [] as $f) {
        $c = json_decode((string)file_get_contents($f), true);
        if (!is_array($c) || !isset($c['name'], $c['version'])) continue;
        $v = $c['version']; unset($c['version']);
        $out[$c['name']] = ['version' => $v, 'print' => substr(hash('sha256', json_encode($c, JSON_UNESCAPED_UNICODE)), 0, 16)];
    }
    ksort($out);
    return $out;
};
$lockPath = $root . '/Rita/contracts/contracts.lock.json';
if (isset($opt['lock'])) {
    file_put_contents($lockPath, json_encode($contractPrints(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
    echo "Замок контрактов записан: " . count($contractPrints()) . "\n";
    exit;
}

if (isset($opt['check'])) {
    $lock = is_file($lockPath) ? json_decode((string)file_get_contents($lockPath), true) : [];
    $drift = [];
    foreach ($contractPrints() as $name => $c) {
        $was = $lock[$name] ?? null;
        if ($was === null) $drift[] = "контракт {$name}: нет в замке (php Rita/tools/ports.php --lock)";
        elseif ($was['print'] !== $c['print'] && $was['version'] === $c['version']) $drift[] = "контракт {$name}: форма изменилась, а версия та же ({$c['version']}) — подними version и --lock";
    }
    $m = RitaMemory::open($opt['db'] ?? sys_get_temp_dir() . '/rita-ports.sqlite');
    $m->deploy(null, getenv('RITA_MEMORY_DIR') ?: sys_get_temp_dir() . '/rita-ports-memory');
    $ctx = new RitaPorts($m);
    $res = [];
    foreach ($pass as $name => $p) {
        $bad = [];
        if (!is_file($root . '/' . $p['file'])) $bad[] = "нет файла порта {$p['file']}";
        if ($p['contract'] !== null && !is_file($root . '/' . $p['contract'])) $bad[] = "нет контракта {$p['contract']}";
        foreach ($p['files'] as $f) { $f = explode('#', $f)[0]; if (!file_exists($root . '/' . $f)) $bad[] = "нет файла модуля {$f}"; }
        foreach ($p['uses'] as $u) if (!isset($pass[$u])) $bad[] = "сосед {$u} — нет такого порта";
        if ($bad === []) { try { $bad = $ctx->port($name)->selfCheck(); } catch (Throwable $e) { $bad[] = get_class($e) . ': ' . $e->getMessage(); } }
        $res[$name] = $bad;
    }
    if ($drift !== []) $res['контракты'] = $drift;
    if (isset($opt['json'])) { echo json_encode($res, JSON_UNESCAPED_UNICODE), "\n"; exit(array_filter($res) === [] ? 0 : 1); }
    foreach ($res as $n => $b) printf("%-12s %s\n", $n, $b === [] ? 'стык держит контракт' : implode('; ', $b));
    exit(array_filter($res) === [] ? 0 : 1);
}

if (isset($opt['port'])) {
    $p = $pass[$opt['port']] ?? null;
    if ($p === null) { fwrite(STDERR, "Нет порта {$opt['port']}. Порты: " . implode(', ', array_keys($pass)) . "\n"); exit(1); }
    $load = ['порт' => [$p['file']], 'контракт выхода' => array_filter([$p['contract']]), 'файлы модуля' => $p['files'],
        'контракты соседей' => array_values(array_filter(array_map(fn($u) => $pass[$u]['contract'] ?? null, $p['uses']))),
        'кто зовёт этот порт' => array_keys(array_filter($pass, fn($q) => in_array($opt['port'], $q['uses'], true)))];
    if (isset($opt['json'])) { echo json_encode($p + ['load' => $load], JSON_UNESCAPED_UNICODE), "\n"; exit; }
    echo "Порт {$p['name']} — область «{$p['area']}»: {$p['about']}\nВход: " . json_encode($p['in'], JSON_UNESCAPED_UNICODE) . "\nВыход: {$p['out']}\n\nЧтобы работать только над этим модулем, загрузить:\n";
    foreach ($load as $k => $list) echo "  {$k}: " . (implode(', ', $list) ?: '—') . "\n";
    exit;
}

$byArea = [];
foreach ($pass as $name => $p) $byArea[$p['area']][$name] = $p;
if (isset($opt['json'])) { echo json_encode($byArea, JSON_UNESCAPED_UNICODE), "\n"; exit; }
foreach ($byArea as $area => $ps) {
    echo "■ {$area}\n";
    foreach ($ps as $n => $p) printf("  %-12s %s\n               вход %s → выход %s%s\n", $n, $p['about'], implode(', ', array_keys($p['in'])), $p['out'], $p['uses'] ? '; соседи: ' . implode(', ', $p['uses']) : '');
}
