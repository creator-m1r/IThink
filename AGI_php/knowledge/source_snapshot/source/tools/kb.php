<?php
declare(strict_types=1);
/**
 * Быстрая база для разбора и опытов (навык rita, раздел 5): развернуть один раз в файл и спрашивать её SQL, не пересобирая.
 *   php Rita/tools/kb.php deploy <база.sqlite>          — развернуть kb/, картину мира и память машин (6–8 с)
 *   php Rita/tools/kb.php q <база.sqlite> "SELECT …"     — строки через « | »
 * Запускать с RITA_AUTOSYNC=off (иначе выученное пишется в Rita/memory этой машины).
 */
require __DIR__ . '/../brain/infra/RitaMemory.php';
[$cmd, $db, $sql] = [$argv[1] ?? '', $argv[2] ?? '', $argv[3] ?? ''];
if ($cmd === 'deploy' && $db !== '') {
    @unlink($db); $t = microtime(true);
    RitaMemory::open($db)->deploy();
    echo 'база готова: ', $db, ', ', round(microtime(true) - $t, 1), " с\n"; exit(0);
}
if ($cmd === 'q' && $db !== '' && $sql !== '') {
    $p = new PDO('sqlite:' . $db); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    foreach ($p->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $r) echo implode(' | ', array_map(fn($v) => (string)$v, $r)), "\n";
    exit(0);
}
fwrite(STDERR, "php Rita/tools/kb.php deploy <база.sqlite> | q <база.sqlite> \"SELECT …\"\n"); exit(2);
