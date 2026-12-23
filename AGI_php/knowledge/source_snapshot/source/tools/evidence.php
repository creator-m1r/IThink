<?php
declare(strict_types=1);
/**
 * Вес-доказательство (RitaEvidence, Rita/docs/51-ENTITY-MODEL.md, этапы 1–3 и 7): свидетельства в память.
 *   php Rita/tools/evidence.php --probes [--limit=N] [--only=science/physics]   — вопросы ветвей: верный ответ — подтверждение
 *                                                    ячейкам следа, неверный — вина (доля 1 / число ячеек)
 *   php Rita/tools/evidence.php --cross             — вердикты перекрёстных связей → события по членам групп
 *   php Rita/tools/evidence.php --trust             — доверие к источникам по опыту и пересчёт весов
 *   php Rita/tools/evidence.php --report            — сводка, сомнительные и отвергнутые строки
 *   php Rita/tools/evidence.php --explain=<адрес>   — почему у строки такой вес
 * База — --db (по умолчанию Rita/var/evidence/brain.sqlite; разворачивается из Rita/kb, если новая).
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '3072M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$db = (string)($opt['db'] ?? $root . '/var/evidence/brain.sqlite');
@mkdir(dirname($db), 0777, true);
$mem = RitaMemory::open($db);
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-evidence-empty', $root . '/lex');
$ev = new RitaEvidence($mem);

if (isset($opt['probes'])) {
    $think = new RitaThink($mem);
    $base = $root . '/kb/world';
    $files = [];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base . (isset($opt['only']) ? '/' . $opt['only'] : ''), FilesystemIterator::SKIP_DOTS)) as $f)
        if (preg_match('/^probes(-\d+)?\.json$/', $f->getFilename())) $files[] = $f->getPathname();
    sort($files);
    $n = 0; $ok = 0; $cells = 0; $limit = (int)($opt['limit'] ?? 0);
    foreach ($files as $file) {
        // Источник — дорожка ветви вопроса: свои строки ветви вопрос не подтверждает (своё не подтверждает себя).
        $lane = 'probe:world:' . basename(dirname($file));
        foreach ((array)json_decode((string)file_get_contents($file), true) as $i => $pr) {
            if (!isset($pr['q'], $pr['a']) || isset($pr['todo'])) continue;
            if ($limit > 0 && $n >= $limit) break 2;
            $r = $think->think('evidence' . $n, (string)$pr['q'], ['now' => '14:00']);
            $good = (bool)@preg_match('/' . str_replace('/', '\/', (string)$pr['a']) . '/iu', (string)$r['reply']);
            $ref = substr($file, strlen($base) + 1) . '#' . $i;
            if ($good) $cells += $ev->blame((array)($r['trace'] ?? []), true, $lane, 'probe', $ref);
            else { $ev->error('probe', $lane, $ref, (string)$pr['q'], (string)$pr['a'], (string)$r['reply'], (array)($r['trace'] ?? [])); }
            $n++; $ok += (int)$good;
        }
    }
    printf("Вопросов %d, верно %d; ячеек следа отмечено %d\n", $n, $ok, $cells);
}
if (isset($opt['cross'])) (new RitaCross($mem, new RitaWorld($mem, new RitaTrace())))->ensure();
if (isset($opt['cross'])) printf("Вердиктов перекрёстных связей записано: %d\n", $ev->importCross());
if (isset($opt['trust'])) foreach ($ev->learnTrust() as $s => $t) printf("  доверие %s: %.2f\n", $s, $t);
if (isset($opt['explain'])) { echo json_encode($ev->explain((string)$opt['explain']), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
if (isset($opt['report']) || count($opt) === 0 || (count($opt) === 1 && isset($opt['db']))) {
    $s = $ev->summary();
    printf("Строк с весом %d, событий %d; по статусам: %s\n", $s['rows'], $s['events'], implode(', ', array_map(fn($k, $v) => "$k $v", array_keys($s['status']), $s['status'])));
    foreach ($mem->rows("SELECT addr, support, refute, weight, status FROM rita_evidence WHERE status IN ('doubtful', 'rejected') ORDER BY weight, addr LIMIT 25") as $r)
        printf("  %-9s вес %.2f (за %.2f, против %.2f) %s\n", $r['status'], $r['weight'], $r['support'], $r['refute'], $r['addr']);
    $open = (int)$mem->value("SELECT COUNT(*) FROM rita_error WHERE status = 'open'");
    if ($open > 0) { echo "Открытых ошибок {$open}; строки-кандидаты по вине:\n"; foreach ($ev->suspects(10) as $x) printf("  вина %.3f, ошибок %d: %s\n", $x['blame'], $x['errors'], $x['addr']); }
}
