<?php
declare(strict_types=1);
// Библиотека G-кодов → 3D (D-497m): php Rita/tools/gcode-to-3d.php <папка в Rita/var/lab/gcode> [имя галереи]
// Каждая программа (.ngc .nc .gcode .tap .cnc) — обратный ход: токарная (G18/G7 или «lathe» в имени) — тело вращения
// по огибающей проходов, иначе фрезерная — остаток заготовки картой высот. Галерея — шифр сцены (N-строки, сетка).
putenv('RITA_AUTOSYNC=off');
$root = dirname(__DIR__);
require_once $root . '/brain/infra/RitaMemory.php';
require_once $root . '/brain/competences/modeling/RitaSceneCipher.php';
$dir = trim((string)($argv[1] ?? ''), '/');
$name = (string)($argv[2] ?? basename($dir));
$base = $root . '/var/lab/gcode/';
$files = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base . $dir, FilesystemIterator::SKIP_DOTS)) as $f)
    if (preg_match('/\.(ngc|nc|gcode|tap|cnc)$/i', $f->getFilename())) $files[] = substr($f->getPathname(), strlen($base));
sort($files);
$ok = 0; $bad = []; $lines = ['@ ' . $name . '.3d']; $n = 0; $cx = 0.0; $cz = 0.0; $rowDepth = 0.0; $rowMax = 1200.0; $gap = 20.0;
foreach ($files as $rel) {
    $src = (string)file_get_contents($base . $rel);
    $lathe = RitaGcode::isLathe($src, $rel);
    $mv = RitaGcode::moves($src, ['diameter' => $lathe]);
    $feed = count(array_filter($mv['moves'], fn($m) => $m['feed']));
    if ($feed < 3) { $bad[] = basename($rel) . ' (рабочих ходов ' . $feed . ')'; continue; }
    $geo = $lathe ? RitaGcode::lathe($src) : RitaGcode::mill($src);
    if ($geo === []) { $bad[] = basename($rel); continue; }
    $n++; $ok++;
    // Раскладка по настоящим габаритам: ряды по ширине, отступ между деталями.
    if ($lathe) { $r = max(array_map(fn($q) => abs($q[0]), $geo['profile'])); $wx = 2 * $r; $wz = 2 * $r; $ox = $r; $oz = $r; }
    else { $wx = $geo['nx'] * $geo['cell']; $wz = $geo['ny'] * $geo['cell']; $ox = -$geo['x0']; $oz = $geo['y0'] + $wz; }
    if ($cx > 0 && $cx + $wx > $rowMax) { $cx = 0.0; $cz += $rowDepth + $gap; $rowDepth = 0.0; }
    $lines[] = 'N' . $n . ' ' . str_replace(' ', '%20', $rel) . ' ' . ($lathe ? 'lathe' : 'mill') . ' x=' . round($cx + $ox, 2) . ' z=' . round($cz + $oz, 2);
    $cx += $wx + $gap; $rowDepth = max($rowDepth, $wz);
}
$mem = RitaMemory::open(getenv('RITA_DB') ?: null);
$r = (new RitaSceneCipher($mem))->run(implode("\n", $lines));
echo 'программ ' . count($files) . ', в 3D ' . $ok . ', пропущено ' . count($bad) . "\n";
if ($bad) echo '  пропущены: ' . implode(', ', array_slice($bad, 0, 15)) . (count($bad) > 15 ? ' …' : '') . "\n";
echo '  ' . mb_substr((string)$r['brief'], -160) . "\n  галерея: " . ($r['html'] ?? '') . "\n";
