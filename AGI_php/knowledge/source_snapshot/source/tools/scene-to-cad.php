<?php
declare(strict_types=1);
// Сцена Риты (шифр «@ имя.3d») → документ САПР МИР 4D (.cad.json) настоящими операциями ядра (D-500m):
// эскиз-выдавливание → createExtrude (профиль с отверстиями), тело вращения → createRevolve, поворот и место → createMove,
// простое тело → createBox; имена деталей и материалы (отделки Риты) → defineScene. Оси: у Риты Y вверх, в САПР Z вверх
// (поворот всей сборки на 90° вокруг X). Запуск: php Rita/tools/scene-to-cad.php <имя сцены> [файл.cad.json]
$root = dirname(__DIR__);
$name = (string)($argv[1] ?? '');
$scene = json_decode((string)@file_get_contents($root . '/var/lab/scenes/' . $name . '.json'), true);
if (!is_array($scene)) { fwrite(STDERR, "нет сцены $name\n"); exit(2); }
$out = $argv[2] ?? ($root . '/var/lab/scenes/' . $name . '.cad.json');
$mat = ['stainless' => 'stainless', 'stainlessDark' => 'stainless', 'aluminium' => 'aluminum', 'aluminiumDark' => 'aluminum-anod', 'steel' => 'steel',
    'steelPolished' => 'steel', 'castIron' => 'cast-iron', 'gasket' => 'rubber', 'black' => 'abs-black', 'glass' => 'glass', 'wood' => 'wood', 'safetyYellow' => 'paint-yellow'];
// Отделки без пары в материалах САПР уходят цветом палитры Риты (поле color части) — синий ремень, оранжевый ролик, батон.
$ops = []; $names = []; $app = []; $comp = []; $n = 0; $libs = []; $bodyInst = [];
$ccw = function (array $pts): array { $a = 0.0; $k = count($pts); for ($i = 0; $i < $k; $i++) { [$x1, $y1] = $pts[$i]; [$x2, $y2] = $pts[($i + 1) % $k]; $a += $x1 * $y2 - $x2 * $y1; } return $a < 0 ? array_reverse($pts) : $pts; };
$clean = function (array $pts): array { $o = []; foreach ($pts as $p) { $p = [round((float)$p[0], 3), round((float)$p[1], 3)]; if (!$o || $o[count($o) - 1] !== $p) $o[] = $p; } if (count($o) > 1 && $o[0] === $o[count($o) - 1]) array_pop($o); return $o; };
/** Тело эскиза в «пространстве просмотра»: выдавливание/вращение, поворот тела и место; $up — повернуть Y вверх → Z вверх. */
function cadBody(string $id, array $p, callable $ccw, callable $clean, bool $up): array
{
    $ops = [];
    if ($p['prim'] === 'extrude') {
        // Полная окружность эскиза (G2/G3 с I/J) — точной окружностью ядра, не многоугольником: булевы с ней точны.
        $circle = function (array $pts): ?array { if (count($pts) > 1 && $pts[0] == $pts[count($pts) - 1]) array_pop($pts); if (count($pts) < 24) return null; $cx = array_sum(array_column($pts, 0)) / count($pts); $cy = array_sum(array_column($pts, 1)) / count($pts);
            $rs = array_map(fn($q) => hypot($q[0] - $cx, $q[1] - $cy), $pts); $r = array_sum($rs) / count($rs);
            return (max($rs) - min($rs) < max(1e-3, $r * 1e-3)) ? ['center' => [round($cx, 4), round($cy, 4)], 'radius' => round($r, 4)] : null; };
        $c0 = $circle($p['profile'][0]);
        $holes = array_map(fn($h) => ($c = $circle($h)) ? ['circle' => $c] : ['points' => $clean($h)], array_slice($p['profile'], 1));
        $prof = $c0 ? ['kind' => 'circle'] + $c0 : ['kind' => 'polygon', 'points' => $ccw($clean($p['profile'][0]))];
        if ($holes && !$c0) $prof['holes'] = $holes;
        // Как инженер в САПР: рабочая плоскость → эскиз на ней (контур G-кода отрезками, окружности — окружностями) →
        // выдавливание эскиза; внутренние контуры эскиза — отверстия. Так деталь правится по эскизу и операции.
        $loop = function (array $pts): array { $e = []; $k = count($pts); for ($i = 0; $i < $k; $i++) { [$a, $b] = [$pts[$i], $pts[($i + 1) % $k]]; $e[] = ['kind' => 'line', 'u1' => $a[0], 'v1' => $a[1], 'u2' => $b[0], 'v2' => $b[1]]; } return $e; };
        $ent = $c0 ? [['kind' => 'circle', 'uc' => $c0['center'][0], 'vc' => $c0['center'][1], 'r' => $c0['radius']]] : $loop($prof['points']);
        if (!$c0) foreach ($holes as $h) $ent = array_merge($ent, isset($h['circle']) ? [['kind' => 'circle', 'uc' => $h['circle']['center'][0], 'vc' => $h['circle']['center'][1], 'r' => $h['circle']['radius']]] : $loop($h['points']));
        $ops[] = ['id' => $id . '_pl', 'operation' => 'createPlane', 'parameters' => ['base' => 'XY', 'offset' => 0]];
        $ops[] = ['id' => $id . '_sk', 'operation' => 'createSketch', 'parameters' => ['planeRef' => $id . '_pl', 'entities' => $ent]];
        $ops[] = ['id' => $id, 'operation' => 'createExtrude', 'parameters' => ['sketch' => $id . '_sk', 'profileIndex' => 0, 'depth' => (float)$p['depth']]];
    } elseif ($p['prim'] === 'loft') {
        // По сечениям → createLoft: точки сечения — в осях его плоскости так, как их строит ядро (placementFrame).
        $secs = [];
        foreach ($p['sections'] as $sc) {
            $n = $sc['n']; $ref = abs($n[2]) < 0.9 ? [0, 0, 1] : [0, 1, 0];
            $cr = fn(array $a, array $b) => [$a[1] * $b[2] - $a[2] * $b[1], $a[2] * $b[0] - $a[0] * $b[2], $a[0] * $b[1] - $a[1] * $b[0]];
            $nm = function (array $a) { $l = sqrt($a[0] ** 2 + $a[1] ** 2 + $a[2] ** 2); return [$a[0] / $l, $a[1] / $l, $a[2] / $l]; };
            $u = $nm($cr($ref, $n)); $v = $nm($cr($n, $u)); $o = $sc['o'];
            $secs[] = ['points' => array_map(fn($q) => [round(($q[0] - $o[0]) * $u[0] + ($q[1] - $o[1]) * $u[1] + ($q[2] - $o[2]) * $u[2], 3), round(($q[0] - $o[0]) * $v[0] + ($q[1] - $o[1]) * $v[1] + ($q[2] - $o[2]) * $v[2], 3)], $sc['pts']),
                'origin' => array_map('floatval', $o), 'normal' => array_map('floatval', $n), 'closed' => true];
        }
        $ops[] = ['id' => $id, 'operation' => 'createLoft', 'parameters' => ['sections' => $secs, 'solid' => true, 'smooth' => true]];
    } else {
        $z0 = min(array_map(fn($q) => (float)$q[1], $p['profile']));
        $prof = array_map(fn($q) => [round(max(0.0, (float)$q[0]), 3), round((float)$q[1] - $z0, 3)], $p['profile']);
        if ($prof[0] !== $prof[count($prof) - 1]) $prof[] = $prof[0];
        // Тело вращения: плоскость → эскиз полусечения (u — радиус, v — вдоль оси) → вращение вокруг оси v эскиза.
        $ent = []; for ($i = 0; $i + 1 < count($prof); $i++) $ent[] = ['kind' => 'line', 'u1' => $prof[$i][0], 'v1' => $prof[$i][1], 'u2' => $prof[$i + 1][0], 'v2' => $prof[$i + 1][1]];
        $ops[] = ['id' => $id . '_pl', 'operation' => 'createPlane', 'parameters' => ['base' => 'XY', 'offset' => 0]];
        $ops[] = ['id' => $id . '_sk', 'operation' => 'createSketch', 'parameters' => ['planeRef' => $id . '_pl', 'entities' => $ent]];
        $ops[] = ['id' => $id, 'operation' => 'createRevolve', 'parameters' => ['sketch' => $id . '_sk', 'profileIndex' => 0, 'angleDeg' => 360]];
    }
    $last = $id; $r = $p['rot'] ?? [0, 0, 0];
    foreach ([[2, [0, 0, 1]], [1, [0, 1, 0]], [0, [1, 0, 0]]] as [$k, $ax]) if (abs((float)$r[$k]) > 1e-9) { $ops[] = ['id' => $id . '_r' . $k, 'operation' => 'createMove', 'parameters' => ['solid' => ['$from' => $last, 'field' => 'entities', 'index' => 0], 'translate' => [0, 0, 0], 'rotateDeg' => (float)$r[$k], 'axis' => $ax, 'center' => [0, 0, 0]]]; $last = $id . '_r' . $k; }
    $o = $p['origin'] ?? [0, 0, 0];
    if (abs($o[0]) + abs($o[1]) + abs($o[2]) > 1e-9) { $ops[] = ['id' => $id . '_t', 'operation' => 'createMove', 'parameters' => ['solid' => ['$from' => $last, 'field' => 'entities', 'index' => 0], 'translate' => array_map('floatval', $o)]]; $last = $id . '_t'; }
    // Вырезы и булевы тела: инструмент строится тем же путём, затем createCombine (subtract | union | intersect).
    // Открытое ограничение ядра (food-conveyors.md): булева с телом по сечениям не замыкается — вырезы лофта в САПР
    // пока не идут (в просмотре Риты они есть); считаем пропуски и пишем их в итог.
    if ($p['prim'] === 'loft' && !empty($p['ops'])) { $GLOBALS['loftSkipped'] = ($GLOBALS['loftSkipped'] ?? 0) + count($p['ops']); $p['ops'] = []; }
    foreach ($p['ops'] ?? [] as $i => $op) {
        $tid = $id . '_t' . $i;
        $ops = array_merge($ops, cadBody($tid, $op['tool'], $ccw, $clean, false));
        $tlast = $GLOBALS['lastOp'];
        // Поле результата: у булевой — solids, у выдавливания, вращения и переноса — entities.
        $ops[] = ['id' => $id . '_b' . $i, 'operation' => 'createCombine', 'parameters' => ['solid' => ['$from' => $last, 'field' => $i > 0 ? 'solids' : 'entities', 'index' => 0], 'tool' => ['$from' => $tlast, 'field' => 'entities', 'index' => 0], 'operation' => $op['op']]];
        $last = $id . '_b' . $i;
    }
    if ($up) { $ops[] = ['id' => $id . '_up', 'operation' => 'createMove', 'parameters' => ['solid' => ['$from' => $last, 'field' => 'entities', 'index' => 0], 'translate' => [0, 0, 0], 'rotateDeg' => 90, 'axis' => [1, 0, 0], 'center' => [0, 0, 0]]]; $last = $id . '_up'; }
    $GLOBALS['lastOp'] = $last;
    return $ops;
}
$bases = [];   // деталь: тело-образец строится один раз, экземпляры — копии (createMove copy)
foreach ($scene['parts'] as $p) {
    $id = 'p' . (++$n) . '_' . preg_replace('/[^A-Za-z0-9]/', '_', (string)$p['part']);
    if (isset($p['detail'], $p['local']) && in_array($p['prim'], ['extrude', 'revolve', 'loft'], true)) {
        $bkey = $p['detail'] . '_' . preg_replace('/^[^.]+\./', '', (string)$p['part']);
        $bid = 'det_' . preg_replace('/[^A-Za-z0-9]/', '_', $bkey);
        if (!isset($bases[$bkey])) {
            // Образец детали — в её осях (место и поворот тела внутри детали), скрыт в компоненте «Детали».
            $lp = $p['localPart'] ?? array_merge($p, ['origin' => $p['local']['origin'] ?? [0, 0, 0], 'rot' => $p['local']['rot'] ?? [0, 0, 0]]);
            $ops = array_merge($ops, cadBody($bid, $lp, $ccw, $clean, false));
            $bases[$bkey] = $GLOBALS['lastOp'];
            $names[$bid] = 'образец: ' . trim(explode(';', (string)$p['note'])[count(explode(';', (string)$p['note'])) - 1]);
            $app[$bid] = $mat[(string)($p['finish'] ?? '')] ?? (string)($p['color'] ?? '#aab2b9');
            $comp['детали (образцы)'][] = $bid;
        }
        // Экземпляр: копия образца, поворот экземпляра (Z, Y, X) вокруг начала, перенос на место, Y вверх → Z вверх.
        $from = $bases[$bkey]; $r = $p['instT']['rot']; $first = true; $cur = $from;
        $chain = [];
        foreach ([[2, [0, 0, 1]], [1, [0, 1, 0]], [0, [1, 0, 0]]] as [$k, $ax]) if (abs((float)$r[$k]) > 1e-9) $chain[] = ['rotateDeg' => (float)$r[$k], 'axis' => $ax, 'center' => [0, 0, 0], 'translate' => [0, 0, 0]];
        $chain[] = ['translate' => array_map('floatval', $p['instT']['at'])];
        $chain[] = ['translate' => [0, 0, 0], 'rotateDeg' => 90, 'axis' => [1, 0, 0], 'center' => [0, 0, 0]];
        foreach ($chain as $i => $prm) {
            $oid = $id . ($i === 0 ? '' : '_m' . $i);
            $ops[] = ['id' => $oid, 'operation' => 'createMove', 'parameters' => ['solid' => ['$from' => $cur, 'field' => 'entities', 'index' => 0]] + $prm + ($i === 0 ? ['copy' => true] : [])];
            $cur = $oid;
        }
        $bodyInst[$id] = (string)$p['inst'];
        $names[$id] = trim(explode(';', (string)$p['note'])[0]) . ' — ' . trim(explode(';', (string)$p['note'])[count(explode(';', (string)$p['note'])) - 1]);
        $app[$id] = $mat[(string)($p['finish'] ?? '')] ?? (string)($p['color'] ?? '#aab2b9');
        $comp[preg_replace('/[\s,].*$/u', '', mb_strtolower(trim(explode(';', (string)$p['note'])[0])))][] = $id;
        continue;
    }
    if ((!empty($p['ops']) && in_array($p['prim'], ['extrude', 'revolve'], true)) || $p['prim'] === 'loft') {
        $ops = array_merge($ops, cadBody($id, $p, $ccw, $clean, true));
        $names[$id] = trim(explode(';', (string)($p['note'] ?? $p['part']))[0]);
        $app[$id] = $mat[(string)($p['finish'] ?? '')] ?? (string)($p['color'] ?? '#aab2b9');
        $comp[preg_replace('/[\s,].*$/u', '', mb_strtolower($names[$id]))][] = $id;
        continue;
    }
    if ($p['prim'] === 'extrude') {
        $outer = $ccw($clean($p['profile'][0]));
        $holes = array_map(fn($h) => ['points' => $clean($h)], array_slice($p['profile'], 1));
        $prof = ['kind' => 'polygon', 'points' => $outer] + ($holes ? ['holes' => $holes] : []);
        $ops[] = ['id' => $id, 'operation' => 'createExtrude', 'parameters' => ['profile' => $prof, 'origin' => [0, 0, 0], 'normal' => [0, 0, 1], 'depth' => (float)$p['depth']]];
    } elseif ($p['prim'] === 'revolve') {
        $z0 = min(array_map(fn($q) => (float)$q[1], $p['profile']));
        $prof = array_map(fn($q) => [round(max(0.0, (float)$q[0]), 3), round((float)$q[1] - $z0, 3)], $p['profile']);
        if ($prof[0] !== $prof[count($prof) - 1]) $prof[] = $prof[0];
        // В просмотре тело вращения — вокруг Y; в «пространстве просмотра» внутри САПР — та же ось.
        $ops[] = ['id' => $id, 'operation' => 'createRevolve', 'parameters' => ['profile' => $prof, 'origin' => [0, 0, 0], 'axis' => [0, 1, 0]]];
    } elseif (isset($p['lib'])) {
        // Стандартное изделие — модель библиотеки САПР: точка вставки и поворот в осях САПР (x, −z, y).
        $libs[] = ['id' => 'L' . $n, 'key' => $p['lib']['id'], 'at' => [(float)$p['lib']['at'][0], -(float)$p['lib']['at'][2], (float)$p['lib']['at'][1]],
            'rotateDeg' => (float)$p['lib']['ry'], 'title' => trim(explode(';', (string)$p['note'])[0])];
        continue;
    } elseif ($p['prim'] === 'box') {
        [$x, $y, $z] = $p['pos']; [$sx, $sy, $sz] = $p['size'];
        $ops[] = ['id' => $id, 'operation' => 'createBox', 'parameters' => ['x0' => $x - $sx / 2, 'y0' => $y - $sy / 2, 'z0' => $z - $sz / 2, 'x1' => $x + $sx / 2, 'y1' => $y + $sy / 2, 'z1' => $z + $sz / 2]];
    } else continue;
    $last = $id;
    $ref = function () use (&$last) { return ['$from' => $last, 'field' => 'entities', 'index' => 0]; };
    if (in_array($p['prim'], ['extrude', 'revolve'], true)) {
        // Поворот как Euler XYZ просмотра (сначала Z, потом Y, потом X) вокруг начала эскиза, затем перенос в origin.
        $r = $p['rot'] ?? [0, 0, 0];
        foreach ([[2, [0, 0, 1]], [1, [0, 1, 0]], [0, [1, 0, 0]]] as [$k, $ax]) if (abs((float)$r[$k]) > 1e-9)
            { $ops[] = ['id' => $id . '_r' . $k, 'operation' => 'createMove', 'parameters' => ['solid' => $ref(), 'translate' => [0, 0, 0], 'rotateDeg' => (float)$r[$k], 'axis' => $ax, 'center' => [0, 0, 0]]]; $last = $id . '_r' . $k; }
        $o = $p['origin'] ?? [0, 0, 0];
        if (abs($o[0]) + abs($o[1]) + abs($o[2]) > 1e-9) { $ops[] = ['id' => $id . '_t', 'operation' => 'createMove', 'parameters' => ['solid' => $ref(), 'translate' => [(float)$o[0], (float)$o[1], (float)$o[2]]]]; $last = $id . '_t'; }
    }
    // Y вверх (Рита) → Z вверх (САПР): поворот на 90° вокруг X.
    $ops[] = ['id' => $id . '_up', 'operation' => 'createMove', 'parameters' => ['solid' => $ref(), 'translate' => [0, 0, 0], 'rotateDeg' => 90, 'axis' => [1, 0, 0], 'center' => [0, 0, 0]]];
    $label = trim(explode(';', (string)($p['note'] ?? $p['part']))[0]);
    $names[$id] = $label !== '' ? $label : (string)$p['part'];
    $app[$id] = $mat[(string)($p['finish'] ?? '')] ?? (string)($p['color'] ?? '#aab2b9');
    $group = preg_replace('/[\s,].*$/u', '', mb_strtolower($names[$id]));
    $comp[$group][] = $id;
}
// Образцы деталей отслужили — копии стоят на местах; образец уходит из модели шагом истории («Убрать тело»).
foreach ($bases as $bkey => $last) {
    $ops[] = ['id' => 'rm_' . preg_replace('/[^A-Za-z0-9]/', '_', $bkey), 'operation' => 'createRemoveBody', 'parameters' => ['solid' => ['$from' => $last, 'field' => 'entities', 'index' => 0]]];
    unset($names['det_' . preg_replace('/[^A-Za-z0-9]/', '_', $bkey)], $app['det_' . preg_replace('/[^A-Za-z0-9]/', '_', $bkey)]);
}
unset($comp['детали (образцы)']);
// Стандартные изделия: операции строит библиотека САПР (node Rita/tools/lib-items.mjs ops).
if ($libs) {
    $tmp = tempnam(sys_get_temp_dir(), 'lib'); file_put_contents($tmp, json_encode($libs, JSON_UNESCAPED_UNICODE));
    $res = json_decode((string)shell_exec('node ' . escapeshellarg($root . '/tools/lib-items.mjs') . ' ops ' . escapeshellarg($tmp)), true); @unlink($tmp);
    $libMat = ['castiron' => 'cast-iron', 'steel' => 'steel', 'stainless' => 'stainless', 'aluminum' => 'aluminum', 'plastic' => 'abs-black', 'mixed' => '#4f5c66', 'brass' => 'brass'];
    foreach ((array)($res['ops'] ?? []) as $o) $ops[] = $o;
    foreach ((array)($res['bodies'] ?? []) as $b) { $names[$b['body']] = $b['title']; $app[$b['body']] = $libMat[$b['material']] ?? 'steel'; $comp['стандартные изделия'][] = $b['body']; }
}
// Шарниры (строки J шифра): экземпляры шарнира — свой компонент (едут вместе), подвижное тело — первое тело
// компонента; ось и начало — из осей сцены (Y вверх) в оси САПР (Z вверх): (x, y, z) → (x, −z, y).
$jdoc = []; $jlinks = []; $instBodies = [];
foreach ($bodyInst as $bid => $inst) $instBodies[$inst][] = $bid;
$cadv = fn(array $v) => [(float)$v[0], -(float)$v[2], (float)$v[1]];
$moving = [];
foreach ((array)($scene['joints'] ?? []) as $j) {
    $bs = []; foreach ($j['inst'] as $in) foreach ($instBodies[$in] ?? [] as $b) $bs[] = $b;
    if (!$bs) continue;
    foreach ($comp as $g => $ids) $comp[$g] = array_values(array_diff($ids, $bs));
    $comp[$j['name'] . (count($j['inst']) === 1 && isset($j['group']) ? ' ' . $j['inst'][0] : '')] = $bs;
    $moving[$j['key']] = $bs[0];
    $jd = ['id' => $j['key'], 'name' => $j['name'] . (isset($j['group']) && $j['group'] !== $j['key'] ? ' ' . $j['inst'][0] : ''), 'type' => $j['type'], 'moving' => $bs[0],
        'origin' => $cadv($j['origin']), 'axis' => $cadv($j['axis']), 'value' => (float)$j['value']];
    if ($j['min'] !== null) $jd['min'] = (float)$j['min']; if ($j['max'] !== null) $jd['max'] = (float)$j['max'];
    if ($j['on'] !== null) $jd['parentKey'] = $j['on'];
    $jdoc[] = $jd;
    if ($j['link'] !== null) $jlinks[] = ['a' => $j['link'][0], 'b' => $j['key'], 'ratio' => $j['link'][1]];
}
foreach ($jdoc as $q => $jd) if (isset($jd['parentKey'])) { if (isset($moving[$jd['parentKey']])) $jdoc[$q]['parent'] = $moving[$jd['parentKey']]; unset($jdoc[$q]['parentKey']); }
$comp = array_filter($comp);
$components = []; $i = 0;
foreach ($comp as $g => $ids) $components[] = ['id' => 'c' . (++$i), 'name' => mb_strtoupper(mb_substr($g, 0, 1)) . mb_substr($g, 1), 'bodies' => $ids] + ($g === 'детали (образцы)' ? ['hidden' => true] : []);
$ops[] = (['id' => 'scene', 'operation' => 'defineScene', 'parameters' => ['components' => $components, 'names' => $names, 'appearance' => $app] + ($jdoc ? ['joints' => $jdoc] : []) + ($jlinks ? ['links' => $jlinks] : [])]);   // описание сборки — после деталей, на которые ссылается
$doc = ['title' => 'Рита: ' . $name, 'summary' => 'Сборка из шифра Риты «@ ' . $name . '.3d»: ' . count($names) . ' деталей, плоскость → эскиз G-кода → выдавливание и вращение.', 'operations' => $ops];
file_put_contents($out, json_encode($doc, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo 'образцов ' . count($bases) . ', тел ' . count($names) . ', операций ' . count($ops) . ', групп ' . count($components) . ' → ' . $out . (!empty($GLOBALS['loftSkipped']) ? ' | вырезов лофта пропущено (ядро): ' . $GLOBALS['loftSkipped'] : '') . "\n";
