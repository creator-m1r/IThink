<?php
declare(strict_types=1);
// Галерея G-кодов (D-502m): каждая программа станка → деталь МИР 4D из настоящих операций ядра и разбор операций.
//   php Rita/tools/gcode-gallery.php <папка в Rita/var/lab/gcode> [имя] [предел программ]
// Токарная (G18/G7 или «lathe» в имени) — профиль по огибающей проходов → createRevolve. Фрезерная — остаток заготовки →
// уровни → контуры (наружные и карманы) → слои createExtrude. Раскладка — сеткой по габаритам. Выход: <имя>.cad.json и
// <имя>.md (что за деталь: размеры, уровни, карманы, отверстия, какие операции нужны для похожих).
$root = dirname(__DIR__);
require_once $root . '/brain/competences/modeling/RitaGcode.php';
$dir = trim((string)($argv[1] ?? ''), '/'); $name = (string)($argv[2] ?? basename($dir)); $limit = (int)($argv[3] ?? 0);
$base = $root . '/var/lab/gcode/';
$files = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base . $dir, FilesystemIterator::SKIP_DOTS)) as $f)
    if (preg_match('/\.(ngc|nc|gcode|tap|cnc)$/i', $f->getFilename())) $files[] = substr($f->getPathname(), strlen($base));
natsort($files); $files = array_values($files); if ($limit > 0) $files = array_slice($files, 0, $limit);
$ops = []; $names = []; $comp = []; $md = []; $cx = 0.0; $cy = 0.0; $rowD = 0.0; $gap = 40.0; $rowMax = 1400.0; $n = 0; $skip = [];
// Таблицы инструментов станка рядом с программами (tools/*.tbl): «…_mm.tbl» — метрическая, прочие — дюймовая (обычай LinuxCNC).
$table = ['mm' => [], 'in' => []];
foreach (glob($base . $dir . '/tools/*.tbl') ?: [] as $tf) if (!str_contains(basename($tf), 'lathe') && !str_contains(basename($tf), 'test'))
    $table[str_contains(basename($tf), '_mm') ? 'mm' : 'in'] += RitaGcode::toolTable((string)file_get_contents($tf));
$ccw = fn(array $p) => RitaGcode::area($p) < 0 ? array_reverse($p) : $p;
foreach ($files as $rel) {
    $src = (string)file_get_contents($base . $rel);
    $lathe = RitaGcode::isLathe($src, $rel);
    $part = 'g' . (++$n); $title = basename($rel); $bodies = []; $info = [];
    if ($lathe) {
        $l = RitaGcode::lathe($src);
        if ($l === [] || count($l['profile']) < 4) { $skip[] = $title; $n--; continue; }
        $z0 = min(array_column($l['profile'], 1)); $R = max(array_column($l['profile'], 0)); $w = 2 * $R; $d = 2 * $R;
        $prof = array_map(fn($q) => [round((float)$q[0], 3), round((float)$q[1] - $z0, 3)], $l['profile']); if ($prof[0] !== end($prof)) $prof[] = $prof[0];
        $bx = $cx + $R; $by = $cy + $R;
        $ops[] = ['id' => $part, 'operation' => 'createRevolve', 'parameters' => ['profile' => $prof, 'origin' => [$bx, $by, 0], 'axis' => [0, 0, 1]]];
        $bodies[] = $part; $names[$part] = $title . ' — тело вращения';
        $steps = count(array_unique(array_map(fn($q) => round($q[0], 1), $l['profile']))) - 1;
        $info = ['вид' => 'токарная', 'размер' => sprintf('Ø%.1f × %.1f мм', 2 * $R, $l['length']), 'операции' => "вращение профиля ($steps ступеней/радиусов)"];
    } else {
        $m = RitaGcode::mill($src, 3.0, null, null, $table);
        if ($m === []) { $skip[] = $title; $n--; continue; }
        $L = RitaGcode::layers($m);
        if ($L === []) { $skip[] = $title; $n--; continue; }
        $w = $m['nx'] * $m['cell']; $d = $m['ny'] * $m['cell'];
        $dx = $cx - $m['x0']; $dy = $cy - $m['y0'];
        $k = 0; $pockets = 0; $holes = 0; $through = false;
        foreach ($L as $li => $layer) foreach ($layer['regions'] as $ri => $r) {
            $id = $part . '_l' . $li . '_' . $ri;
            $mv = fn(array $pts) => array_map(fn($q) => [round($q[0] + $dx, 3), round($q[1] + $dy, 3)], $pts);
            $hs = array_map(fn($hh) => ['points' => $mv($hh)], $r['holes']);
            foreach ($r['holes'] as $hh) { $a = abs(RitaGcode::area($hh)); $p = 0.0; $c = count($hh); for ($i = 0; $i < $c; $i++) $p += hypot($hh[($i + 1) % $c][0] - $hh[$i][0], $hh[($i + 1) % $c][1] - $hh[$i][1]);
                // Округлость 4πS/P² ≈ 1 и малый размер — отверстие (сверление, винтовое фрезерование); иначе — карман.
                if ($p > 0 && 4 * M_PI * $a / ($p * $p) > 0.8 && $a < 2000) $holes++; else $pockets++; }
            $ops[] = ['id' => $id, 'operation' => 'createExtrude', 'parameters' => ['profile' => ['kind' => 'polygon', 'points' => $ccw($mv($r['outer']))] + ($hs ? ['holes' => $hs] : []),
                'origin' => [0, 0, round($layer['z0'], 3)], 'normal' => [0, 0, 1], 'depth' => round($layer['z1'] - $layer['z0'], 3)]];
            $bodies[] = $id; $names[$id] = $title . ' — слой ' . round($layer['z0'], 1) . '…' . round($layer['z1'], 1) . ' мм'; $k++;
        }
        $hmax = max($m['h']); $levels = count($L);
        $sb = $m['stockBox']; $sw = $sb ? $sb[2] - $sb[0] : $w; $sd = $sb ? $sb[3] - $sb[1] : $d;
        // Инструмент: диаметр из комментария программы или из таблицы станка; неизвестный — помечен, остаток приблизителен.
        $tl = [];
        foreach ($m['tools'] as $t => $dd) $tl[] = 'T' . $t . ' Ø' . round($dd, 2) . ($m['toolSource'][$t] === 'table' ? ' (таблица станка)' : '');
        foreach ($m['toolUnknown'] as $t) $tl[] = 'T' . $t . ' Ø? (нет данных — радиус 3 мм)';
        $info = ['вид' => 'фрезерная', 'инструмент' => $tl ? implode(', ', $tl) : 'не указан (радиус 3 мм)', 'размер' => sprintf('%.0f × %.0f × %.1f мм', $sw, $sd, $hmax), 'уровней' => $levels, 'карманов' => $pockets, 'отверстий' => $holes,
            'операции' => "заготовка + $levels уровней выдавливания ($k контуров)" . ($pockets ? ", карманы $pockets" : '') . ($holes ? ", отверстия $holes" : '')];
    }
    $comp[] = ['id' => 'c' . $n, 'name' => $title, 'bodies' => $bodies];
    $md[] = '| ' . $n . ' | ' . $title . ' | ' . $info['вид'] . ' | ' . ($info['инструмент'] ?? 'резец') . ' | ' . $info['размер'] . ' | ' . $info['операции'] . ' |';
    if ($cx > 0 && $cx + $w > $rowMax) { $cx = 0.0; $cy += $rowD + $gap; $rowD = 0.0; }
    // следующая клетка (текущая деталь уже поставлена в cx, cy)
    $cx += $w + $gap; $rowD = max($rowD, $d);
}
$ops[] = ['id' => 'scene', 'operation' => 'defineScene', 'parameters' => ['components' => $comp, 'names' => $names, 'appearance' => array_fill_keys(array_keys($names), 'aluminum')]];
$out = $root . '/var/lab/scenes/' . $name;
file_put_contents($out . '.cad.json', json_encode(['title' => 'Галерея G-кодов: ' . $name, 'summary' => count($comp) . ' деталей из программ станков (остаток заготовки)', 'operations' => $ops], JSON_UNESCAPED_UNICODE));
file_put_contents($out . '.md', "# Галерея G-кодов: $name\n\n| № | программа | станок | инструмент | размер | операции детали |\n| --- | --- | --- | --- | --- | --- |\n" . implode("\n", $md) . "\n" . ($skip ? "\nНе вошли (нет рабочих ходов или параметрические): " . implode(', ', $skip) . "\n" : ''));
echo 'деталей ' . count($comp) . ', операций ' . count($ops) . ', пропущено ' . count($skip) . ' → ' . $out . ".cad.json\n";
