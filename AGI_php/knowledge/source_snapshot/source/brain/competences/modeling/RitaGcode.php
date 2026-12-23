<?php
declare(strict_types=1);

/**
 * G-код → геометрия (D-497m). Две задачи одним разборщиком:
 *   1) эскиз шифром, как на ЧПУ: G0 — начать контур, G1 — отрезок, G2/G3 — дуга по/против часовой (R или I/J);
 *      из контуров — выдавливание (extrude) или тело вращения (revolve);
 *   2) обратный ход по программе станка: проходы, инструмент и режимы — способ обработки, деталь — остаточная
 *      геометрия заготовки. Токарная: для каждого сечения по оси — самый глубокий проход (огибающая) → профиль
 *      → тело вращения. Фрезерная: заготовка — сетка высот, инструмент радиусом R снимает материал везде, где прошёл
 *      рабочим ходом (G1/G2/G3); остаток — деталь.
 * Единицы — мм (G20 — дюймы ×25,4); G90/G91 — абсолютные/приращения. Комментарии ( … ) и ; — пропускаются.
 */
final class RitaGcode
{
    /** Слова-признаки заготовки в комментариях: свои (латиница) + из данных plan.gcode (stock_words) — задаёт владелец памяти. */
    public static array $stockWords = ['STOCK', 'BAR', 'ROHTEIL', 'ROH', 'BLANK'];

    /** Ходы программы: [{g, x, y, z, i, j, k, r, feed:bool}] в абсолютных мм; комментарии отдельно. */
    public static function moves(string $src, array $opt = []): array
    {
        $abs = true; $scale = 1.0; $g = 0; $pos = ['x' => 0.0, 'y' => 0.0, 'z' => (float)($opt['z0'] ?? 0)];
        $diam = (bool)($opt['diameter'] ?? false); $out = []; $notes = []; $tool = 0; $tools = []; $used = []; $inch = null;
        foreach (preg_split('/\R/u', strtoupper($src)) ?: [] as $line) {
            $machine = false;
            // Диаметр инструмента из комментария постпроцессора: «(T1 D=6. …)».
            if (preg_match_all('/\(\s*T(\d+)\s+D\s*=?\s*([\d.]+)/u', $line, $td, PREG_SET_ORDER)) foreach ($td as $x) $tools[(int)$x[1]] = (float)$x[2];
            if (preg_match_all('/\(([^)]*)\)/u', $line, $c)) $notes = array_merge($notes, $c[1]);
            $line = preg_replace(['/\([^)]*\)/u', '/;.*$/u'], '', $line);
            if (!preg_match_all('/([A-Z])\s*([-+]?\d*\.?\d+)/u', $line, $w, PREG_SET_ORDER)) continue;
            $word = [];
            foreach ($w as $t) {
                $v = (float)$t[2];
                if ($t[1] === 'G') {
                    // Точное совпадение: G91.1 (режим центров дуг) — не G91 (приращения); G53 — машинные координаты.
                    $is = fn(float $n) => abs($v - $n) < 1e-9;
                    if ($is(0) || $is(1) || $is(2) || $is(3)) $g = (int)$v;
                    elseif ($is(90)) $abs = true; elseif ($is(91)) $abs = false;
                    elseif ($is(20)) { $scale = 25.4; $inch ??= true; } elseif ($is(21)) { $scale = 1.0; $inch ??= false; }
                    elseif ($is(7)) $diam = true; elseif ($is(8)) $diam = false;
                    elseif ($is(53)) $machine = true;
                } elseif ($t[1] === 'T') { $tool = (int)$v; $used[$tool] = true; }
                else $word[$t[1]] = $v;
            }
            if ($machine || (!isset($word['X']) && !isset($word['Y']) && !isset($word['Z']))) continue;
            $nxt = $pos;
            foreach (['X' => 'x', 'Y' => 'y', 'Z' => 'z'] as $L => $k) if (isset($word[$L])) {
                $v = $word[$L] * $scale * ($k === 'x' && $diam ? 0.5 : 1.0);
                $nxt[$k] = $abs ? $v : $pos[$k] + $v;
            }
            $out[] = ['g' => $g, 'from' => $pos, 'to' => $nxt, 'i' => ($word['I'] ?? 0) * $scale * ($diam ? 1 : 1), 'j' => ($word['J'] ?? 0) * $scale,
                'k' => ($word['K'] ?? 0) * $scale, 'r' => isset($word['R']) ? $word['R'] * $scale : null, 'feed' => $g !== 0, 'tool' => $tool];
            $pos = $nxt;
        }
        // Комментарий важнее таблицы станка; таблица — в единицах программы (дюймовая для G20, метрическая иначе).
        $tab = $opt['table'][$inch ? 'in' : 'mm'] ?? [];
        $src2 = [];
        foreach ($tools as $t => $d) { $tools[$t] = $d * ($inch ? 25.4 : 1.0); $src2[$t] = 'comment'; }
        foreach (array_keys($used) as $t) if (!isset($tools[$t]) && isset($tab[$t])) { $tools[$t] = $tab[$t] * ($inch ? 25.4 : 1.0); $src2[$t] = 'table'; }
        $unknown = array_values(array_filter(array_keys($used), fn($t) => !isset($tools[$t])));
        return ['moves' => $out, 'notes' => $notes, 'tools' => $tools, 'toolSource' => $src2, 'toolUnknown' => $unknown];
    }

    /**
     * Таблица инструментов станка LinuxCNC (*.tbl: «T1 P1 D0.125 Z+0.511 ;1/8 end mill») → [номер => диаметр]
     * в единицах таблицы. Диаметр фрезы обязателен для фрезерного обратного хода: остаток = путь центра ± радиус.
     */
    public static function toolTable(string $text): array
    {
        $t = [];
        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            $line = preg_replace('/;.*$/u', '', strtoupper($line));
            if (preg_match('/\bT(\d+)\b/u', $line, $a) && preg_match('/\bD\s*([-+]?\d*\.?\d+)/u', $line, $b)) $t[(int)$a[1]] = (float)$b[1];
        }
        return $t;
    }

    /**
     * Заготовка из программы (комментарии постпроцессоров и людей): «STOCK BAR D50», «STOCK D50», «BAR DIA 50»,
     * «STOCK 100X80X20» и слова данных (по-русски) → ['d' => диаметр] или ['x', 'y', 'z'] (мм). Нет — пусто.
     */
    public static function stock(string $src): array
    {
        $c = '';
        if (preg_match_all('/\(([^)]*)\)|;(.*)$/mu', $src, $m)) $c = mb_strtoupper(implode(' ', array_merge($m[1], $m[2])));
        $scale = preg_match('/\bG20\b/i', $src) ? 25.4 : 1.0;
        $wd = implode('|', array_map(fn($x) => preg_quote(mb_strtoupper($x), '/'), self::$stockWords));
        if (preg_match('/(?:' . $wd . ')\D{0,12}?(?:D|DIA|Ø|⌀|DIAMETER)\s*=?\s*([\d.]+)/u', $c, $d)) return ['d' => (float)$d[1] * $scale];
        if (preg_match('/(?:' . $wd . ')\D{0,12}?([\d.]+)\s*[X×*]\s*([\d.]+)\s*[X×*]\s*([\d.]+)/u', $c, $b))
            return ['x' => (float)$b[1] * $scale, 'y' => (float)$b[2] * $scale, 'z' => (float)$b[3] * $scale];
        return [];
    }

    /** Точки хода (дуги — отрезками ≤ 5°) в плоскости осей $a/$b ('x','y' — фреза; 'z','x' — токарная). */
    public static function points(array $m, string $a = 'x', string $b = 'y'): array
    {
        $p0 = [$m['from'][$a], $m['from'][$b]]; $p1 = [$m['to'][$a], $m['to'][$b]];
        if ($m['g'] < 2) return [$p0, $p1];
        $cw = $m['g'] === 2;
        if ($m['r'] !== null) {
            $dx = $p1[0] - $p0[0]; $dy = $p1[1] - $p0[1]; $d = hypot($dx, $dy); $r = abs($m['r']);
            if ($d < 1e-9 || $d > 2 * $r + 1e-6) return [$p0, $p1];
            $h = sqrt(max(0.0, $r * $r - $d * $d / 4)); $mx = ($p0[0] + $p1[0]) / 2; $my = ($p0[1] + $p1[1]) / 2;
            // Два возможных центра; R > 0 — короткая дуга (≤ 180°), R < 0 — длинная: берётся центр, при котором
            // дуга нужного направления имеет такую длину.
            $c = null;
            foreach ([1, -1] as $sg) {
                $cc = [$mx - $sg * $h * $dy / $d, $my + $sg * $h * $dx / $d];
                $sw = atan2($p1[1] - $cc[1], $p1[0] - $cc[0]) - atan2($p0[1] - $cc[1], $p0[0] - $cc[0]);
                if ($cw && $sw > 0) $sw -= 2 * M_PI; if (!$cw && $sw < 0) $sw += 2 * M_PI;
                if (($m['r'] > 0) === (abs($sw) <= M_PI + 1e-9)) { $c = $cc; break; }
            }
            $c ??= [$mx, $my];
        } else {
            $off = ['x' => $m['i'], 'y' => $m['j'], 'z' => $m['k']];
            $c = [$p0[0] + $off[$a], $p0[1] + $off[$b]];
        }
        $r = hypot($p0[0] - $c[0], $p0[1] - $c[1]);
        $t0 = atan2($p0[1] - $c[1], $p0[0] - $c[0]); $t1 = atan2($p1[1] - $c[1], $p1[0] - $c[0]);
        $sweep = $t1 - $t0;
        if ($cw && $sweep >= 0) $sweep -= 2 * M_PI; if (!$cw && $sweep <= 0) $sweep += 2 * M_PI;
        if (hypot($p1[0] - $p0[0], $p1[1] - $p0[1]) < 1e-9) $sweep = $cw ? -2 * M_PI : 2 * M_PI;
        $n = max(2, (int)ceil(abs($sweep) / deg2rad(5)));
        $pts = [];
        for ($s = 0; $s <= $n; $s++) { $t = $t0 + $sweep * $s / $n; $pts[] = [$c[0] + $r * cos($t), $c[1] + $r * sin($t)]; }
        return $pts;
    }

    /** Эскиз: контуры (каждый G0 начинает новый); первый — наружный, остальные внутри него — отверстия. */
    public static function sketch(string $src): array
    {
        $contours = []; $cur = [];
        foreach (self::moves($src)['moves'] as $m) {
            if ($m['g'] === 0) { if (count($cur) > 2) $contours[] = $cur; $cur = [[$m['to']['x'], $m['to']['y']]]; continue; }
            if ($cur === []) $cur = [[$m['from']['x'], $m['from']['y']]];
            foreach (array_slice(self::points($m), 1) as $p) $cur[] = $p;
        }
        if (count($cur) > 2) $contours[] = $cur;
        return array_map(fn($c) => array_map(fn($p) => [round($p[0], 4), round($p[1], 4)], $c), $contours);
    }

    /** Токарная программа → профиль детали r(z): огибающая рабочих ходов (самый глубокий проход в каждом сечении). */
    public static function lathe(string $src, float $step = 0.25): array
    {
        $mv = self::moves($src, ['diameter' => true])['moves'];
        $R0 = 0.0; $zmin = INF; $zmax = -INF; $segs = [];
        // Геометрию дают только рабочие ходы, и только куда они приходят: начало первого рабочего хода после холостого
        // подвода (G0 X42 → G1 X36) — воздух, а не заготовка.
        foreach ($mv as $m) { if (!$m['feed']) continue; $R0 = max($R0, $m['to']['x']);
            $sp = self::points($m, 'z', 'x'); $segs[] = $sp;
            foreach ($sp as $p) { $zmin = min($zmin, $p[0]); $zmax = max($zmax, $p[0]); } }
        $pts = $segs === [] ? [] : $segs[0];
        if ($pts === [] || !is_finite($zmin)) return [];
        // Радиус заготовки — из программы; иначе — самый дальний рабочий ход (быстрый отвод X — воздух, не пруток).
        $st = self::stock($src);
        if (isset($st['d'])) $R0 = min($R0, $st['d'] / 2) > 0 ? $st['d'] / 2 : $R0;
        // Z0 — торец детали (соглашение токарных программ): ходы перед торцом (Z > 0) — подвод, не деталь.
        $face = ($zmax > 0 && $zmin < 0) ? 0.0 : INF;
        if ($face === 0.0) $zmax = 0.0;
        $n = max(1, (int)ceil(($zmax - $zmin) / $step)); $r = array_fill(0, $n + 1, $R0);
        // Каждый проход — плотно по оси (отрезки внутри своего хода, не между ходами): сечение получает самый глубокий радиус.
        foreach ($segs as $sp) for ($i = 1; $i < count($sp); $i++) {
            [$z0, $x0] = $sp[$i - 1]; [$z1, $x1] = $sp[$i];
            $k = max(1, (int)ceil(abs($z1 - $z0) / ($step / 2)));
            for ($s = 0; $s <= $k; $s++) { $z = $z0 + ($z1 - $z0) * $s / $k; if ($z > $face + 1e-9) continue; $x = $x0 + ($x1 - $x0) * $s / $k; $b = (int)round(($z - $zmin) / $step); if ($b >= 0 && $b <= $n && $x >= 0) $r[$b] = min($r[$b], $x); }
        }
        $prof = [[0.0, round($zmin, 3)]];
        foreach ($r as $b => $rr) $prof[] = [round($rr, 3), round($zmin + $b * $step, 3)];
        $prof[] = [0.0, round($zmin + $n * $step, 3)];
        return ['profile' => self::simplify($prof), 'stock_r' => $R0, 'length' => $zmax - $zmin, 'stock' => $st];
    }

    /** Фрезерная программа → сетка высот остатка заготовки: инструмент радиусом $tool снимает до глубины хода. */
    public static function mill(string $src, float $tool = 3.0, ?float $top = null, ?float $cell = null, array $table = []): array
    {
        $all = self::moves($src, ['table' => $table]); $mv = $all['moves']; $tools = $all['tools'];
        $feed = array_values(array_filter($mv, fn($m) => $m['feed']));
        $rad = fn(array $m) => isset($tools[$m['tool']]) ? $tools[$m['tool']] / 2 : $tool;
        $tool = $tools ? max(array_map(fn($d) => $d / 2, $tools)) : $tool;
        if ($feed === []) return [];
        $zs = array_merge(array_column(array_column($feed, 'to'), 'z'), array_column(array_column($feed, 'from'), 'z'));
        // Z0 — верх заготовки (соглашение фрезерных программ), выше — подвод; иначе — самый высокий рабочий ход.
        $top ??= min($zs) < 0 ? 0.0 : max($zs); $bottom = min($zs);
        $xs = []; $ys = [];
        foreach ($feed as $m) foreach ([$m['from'], $m['to']] as $p) { $xs[] = $p['x']; $ys[] = $p['y']; }
        $cell ??= max(0.25, ($tools ? min($tools) / 2 : $tool) / 6);   // шаг сетки — шестая часть радиуса фрезы
        $x0 = min($xs) - $tool - 2 * $cell; $y0 = min($ys) - $tool - 2 * $cell;
        $nx = (int)ceil((max($xs) + $tool + 2 * $cell - $x0) / $cell); $ny = (int)ceil((max($ys) + $tool + 2 * $cell - $y0) / $cell);
        if ($nx * $ny > 250000) { $cell *= sqrt($nx * $ny / 250000); $nx = (int)ceil((max($xs) + $tool - $x0) / $cell) + 2; $ny = (int)ceil((max($ys) + $tool - $y0) / $cell) + 2; }
        $h = array_fill(0, $nx * $ny, $top); $rc = (int)ceil($tool / $cell);
        foreach ($feed as $m) {
            if (min($m['from']['z'], $m['to']['z']) >= $top) continue;
            $pts = self::points($m); $tr = $rad($m); $trc = (int)ceil($tr / $cell);
            for ($i = 1; $i < count($pts); $i++) {
                [$ax, $ay] = $pts[$i - 1]; [$bx, $by] = $pts[$i];
                $k = max(1, (int)ceil(hypot($bx - $ax, $by - $ay) / ($cell / 2)));
                for ($s = 0; $s <= $k; $s++) {
                    $t = $s / $k; $px = $ax + ($bx - $ax) * $t; $py = $ay + ($by - $ay) * $t;
                    $pz = $m['from']['z'] + ($m['to']['z'] - $m['from']['z']) * (($i - 1 + $t) / max(1, count($pts) - 1));
                    $cx = (int)round(($px - $x0) / $cell); $cy = (int)round(($py - $y0) / $cell);
                    for ($u = -$trc; $u <= $trc; $u++) for ($v = -$trc; $v <= $trc; $v++) {
                        if ($u * $u + $v * $v > ($tr / $cell) ** 2) continue;
                        $gx = $cx + $u; $gy = $cy + $v; if ($gx < 0 || $gy < 0 || $gx >= $nx || $gy >= $ny) continue;
                        $q = $gy * $nx + $gx; if ($pz < $h[$q]) $h[$q] = $pz;
                    }
                }
            }
        }
        // Отход: необработанные клетки, связанные с краем сетки, не пересекая резов, — снаружи наружного контура;
        // они отпадают. Толщина — из программы; иначе самый глубокий наружный обход — сквозной (дно = 0).
        $st = self::stock($src);
        $out = array_fill(0, $nx * $ny, false); $queue = [];
        for ($gx = 0; $gx < $nx; $gx++) foreach ([0, $ny - 1] as $gy) $queue[] = $gy * $nx + $gx;
        for ($gy = 0; $gy < $ny; $gy++) foreach ([0, $nx - 1] as $gx) $queue[] = $gy * $nx + $gx;
        while ($queue) {
            $q = array_pop($queue);
            if ($out[$q] || $h[$q] < $top - 1e-9) continue;
            $out[$q] = true; $gx = $q % $nx; $gy = intdiv($q, $nx);
            if ($gx > 0) $queue[] = $q - 1; if ($gx < $nx - 1) $queue[] = $q + 1; if ($gy > 0) $queue[] = $q - $nx; if ($gy < $ny - 1) $queue[] = $q + $nx;
        }
        $scrap = array_sum(array_map('intval', $out)) > 0;
        $base = isset($st['z']) ? $top - $st['z'] : ($scrap ? $bottom : $bottom - max(2.0, $tool));
        foreach ($out as $q => $o) if ($o) $h[$q] = $base;
        // Резы снаружи детали (обход контура), смежные с отходом, — тоже отход: их дно — уровень наружного обхода.
        if ($scrap) {
            $edge = []; foreach ($out as $q => $o) if ($o) $edge[] = $q;
            $seen = $out;
            while ($edge) {
                $q = array_pop($edge); $gx = $q % $nx; $gy = intdiv($q, $nx);
                foreach ([[$gx - 1, $gy], [$gx + 1, $gy], [$gx, $gy - 1], [$gx, $gy + 1]] as [$ax, $ay]) {
                    if ($ax < 0 || $ay < 0 || $ax >= $nx || $ay >= $ny) continue;
                    $a = $ay * $nx + $ax; if ($seen[$a]) continue;
                    if ($h[$a] <= $bottom + 1e-9) { $seen[$a] = true; $h[$a] = $base; $edge[] = $a; }
                }
            }
        }
        // Край заготовки по торцовке (первая операция: рабочие ходы у верха): по направлению проходов — крайний центр
        // минус радиус и 1 мм выхода, по шагу — крайний проход плюс радиус; размеры — до 5 мм. Снаружи — воздух.
        $hz = array_values(array_filter($feed, fn($m) => $m['g'] === 1 && abs($m['from']['z'] - $m['to']['z']) < 1e-6 && $m['to']['z'] < $top - 1e-6));
        $zf = $hz ? max(array_map(fn($m) => $m['to']['z'], $hz)) : null;   // торцовка — горизонтальные прямые на самом верхнем рабочем уровне
        $face = $zf === null || $zf < $top - 3.0 ? [] : array_values(array_filter($hz, fn($m) => abs($m['to']['z'] - $zf) < 1e-6));
        $box = null;
        if (isset($st['x'], $st['y'])) $box = [0.0, 0.0, $st['x'], $st['y']];
        elseif (count($face) >= 4) {
            $lx = 0.0; $ly = 0.0; $fx = []; $fy = [];
            foreach ($face as $m) { $lx += abs($m['to']['x'] - $m['from']['x']); $ly += abs($m['to']['y'] - $m['from']['y']); $fx[] = $m['to']['x']; $fx[] = $m['from']['x']; $fy[] = $m['to']['y']; $fy[] = $m['from']['y']; }
            $fr = $rad($face[0]); $r5 = fn(float $v) => round($v / 5) * 5;
            // По направлению проходов: крайний центр ∓ (радиус + 1 мм выхода); по шагу — крайние проходы; до 5 мм.
            if ($lx >= $ly) $box = [$r5(min($fx) + $fr + 1), $r5(min($fy)), $r5(max($fx) - $fr - 1), $r5(max($fy))];
            else $box = [$r5(min($fx)), $r5(min($fy) + $fr + 1), $r5(max($fx)), $r5(max($fy) - $fr - 1)];
        }
        // Заготовка известна и вся накрыта торцовкой — нетронутое снаружи было полем сетки, а не отходом:
        // контур не вырезан насквозь, под самым глубоким полом остаётся материал (условная плита — радиус фрезы, не менее 2 мм).
        $inBox = fn(int $q) => ($x = $x0 + ($q % $nx) * $cell) >= $box[0] && $x <= $box[2] && ($y = $y0 + intdiv($q, $nx) * $cell) >= $box[1] && $y <= $box[3];
        if ($box !== null && !isset($st['z']) && $scrap && !array_filter(array_keys(array_filter($out)), $inBox)) $base = $bottom - max(2.0, $tool);
        if ($box !== null) for ($gy = 0; $gy < $ny; $gy++) for ($gx = 0; $gx < $nx; $gx++) {
            $x = $x0 + $gx * $cell; $y = $y0 + $gy * $cell;
            if ($x < $box[0] || $x > $box[2] || $y < $box[1] || $y > $box[3]) $h[$gy * $nx + $gx] = $base;
        }
        return ['x0' => round($x0, 3), 'y0' => round($y0, 3), 'cell' => round($cell, 4), 'nx' => $nx, 'ny' => $ny, 'top' => $top, 'base' => round($base, 3),
            'h' => array_map(fn($v) => round(max(0.0, $v - $base), 3), $h), 'stock' => $st, 'stockBox' => $box, 'faceH' => $zf !== null && $face ? round($zf - $base, 3) : null, 'toolR' => $tools ? min($tools) / 2 : $tool, 'tools' => $tools, 'toolSource' => $all['toolSource'], 'toolUnknown' => $all['toolUnknown']];
    }

    /** Убрать точки на одной прямой (короче профиль, та же форма). */
    private static function simplify(array $p): array
    {
        $out = [$p[0]];
        for ($i = 1; $i < count($p) - 1; $i++) {
            [$a, $b, $c] = [end($out), $p[$i], $p[$i + 1]];
            if (abs(($b[0] - $a[0]) * ($c[1] - $a[1]) - ($b[1] - $a[1]) * ($c[0] - $a[0])) > 1e-6) $out[] = $b;
        }
        $out[] = end($p);
        return $out;
    }

    /**
     * Остаток фрезерной программы → слои-выдавливания (оцифровка, D-502m): уровни высот остатка; для каждого уровня —
     * контуры области «материал не ниже уровня» (наружные — против часовой, карманы и отверстия — внутри них);
     * слой k — эти контуры, выдавленные от уровня k−1 до уровня k. Это и есть операции детали: заготовка, обвод,
     * карманы на глубинах, отверстия. Возвращает [{z0, z1, regions: [{outer: [[x,y]…], holes: [[…]…]}]}] (мм).
     */
    public static function layers(array $map, float $tol = 0.0): array
    {
        $nx = $map['nx']; $ny = $map['ny']; $c = $map['cell']; $x0 = $map['x0']; $y0 = $map['y0']; $h = $map['h'];
        $tol = $tol > 0 ? $tol : $c * 0.6;
        $raw = array_values(array_unique(array_map(fn($v) => round($v, 1), array_filter($h, fn($v) => $v > 0.05))));
        sort($raw);
        // Гребешки от шага инструмента: уровни ближе 0,6 мм — один уровень (верх группы; снизу — её низ).
        $groups = [];
        foreach ($raw as $lv) { if ($groups && $lv - end($groups)['lo'] <= 0.6) $groups[count($groups) - 1]['hi'] = $lv; else $groups[] = ['lo' => $lv, 'hi' => $lv]; }   // размах группы ≤ 0,6 мм — без цепочки по наклону
        // Верх — уровень торцовки (из программы): выше — гребешки между проходами, их снимает сама торцовка.
        // Пол, добавляющий площадь меньше сечения самой тонкой фрезы, — не настоящий пол, а след шага (по инструменту).
        $cnt = fn(float $lo) => count(array_filter($h, fn($v) => $v >= $lo - 0.05));
        if (isset($map['faceH'])) {
            $fh = round($map['faceH'], 1);
            $groups = array_values(array_filter($groups, fn($g) => $g['lo'] < $fh - 0.05));
            foreach ($groups as $gi => $g) $groups[$gi]['hi'] = min($g['hi'], $fh);
            $groups[] = ['lo' => $fh, 'hi' => $fh];
            foreach ($h as $q => $v) if ($v > $fh) $h[$q] = $fh;
        } else {
            $baseArea = $groups ? $cnt($groups[0]['lo']) : 0;
            while (count($groups) > 1 && $cnt(end($groups)['lo']) < 0.3 * $baseArea) array_pop($groups);
        }
        $minCells = M_PI * ($map['toolR'] ?? 0.0) ** 2 / ($c * $c);
        for ($gi = count($groups) - 2; $gi >= 0 && $minCells > 0; $gi--)
            if ($cnt($groups[$gi]['lo']) - $cnt($groups[$gi + 1]['lo']) < $minCells && $gi + 1 < count($groups)) array_splice($groups, $gi, 1);
        // Заготовка — то, что накрыла торцовка: клетки выше торцованного верха (не тронутые инструментом поля сетки),
        // связанные с краем, — воздух вне заготовки, а не деталь.
        if ($groups) {
            $topFace = end($groups)['hi'] + 0.05; $air = []; $queue = [];
            for ($i = 0; $i < $nx; $i++) { $queue[] = $i; $queue[] = ($ny - 1) * $nx + $i; }
            for ($j = 0; $j < $ny; $j++) { $queue[] = $j * $nx; $queue[] = $j * $nx + $nx - 1; }
            while ($queue) { $q = array_pop($queue); if (isset($air[$q]) || $h[$q] <= $topFace) continue; $air[$q] = true; $i = $q % $nx; $j = intdiv($q, $nx);
                if ($i > 0) $queue[] = $q - 1; if ($i < $nx - 1) $queue[] = $q + 1; if ($j > 0) $queue[] = $q - $nx; if ($j < $ny - 1) $queue[] = $q + $nx; }
            foreach ($air as $q => $_) $h[$q] = 0.0;
        }
        $out = []; $prev = 0.0;
        foreach ($groups as $gi => $g) {
            // Высота пола — самый частый уровень группы (гребешки от шага редки); торцованный верх — низ верхней группы.
            $hist = []; foreach ($h as $v) { $r = round($v, 1); if ($r >= $g['lo'] - 0.05 && $r <= $g['hi'] + 0.05) $hist[(string)$r] = ($hist[(string)$r] ?? 0) + 1; }
            arsort($hist); $lv = $hist ? (float)array_key_first($hist) : $g['hi'];
            if ($gi === count($groups) - 1) $lv = $g['lo'];
            $mask = []; foreach ($h as $q => $v) if ($v >= $g['lo'] - 0.05) $mask[$q] = true;
            $loops = self::loops($mask, $nx, $ny, $x0, $y0, $c, $tol);
            $outers = []; $holes = [];
            foreach ($loops as $L) { if (self::area($L) > 0) $outers[] = $L; else $holes[] = $L; }
            $regions = [];
            foreach ($outers as $o) $regions[] = ['outer' => $o, 'holes' => []];
            foreach ($holes as $hl) foreach ($regions as $ri => $r) if (self::inside($hl[0], $r['outer'])) { $regions[$ri]['holes'][] = array_reverse($hl); break; }
            if ($regions) $out[] = ['z0' => $prev, 'z1' => $lv, 'regions' => $regions];
            $prev = $lv;
        }
        return $out;
    }

    /** Контуры маски: рёбра клеток с материалом слева, сцепленные в петли; лесенка сглажена (Дуглас — Пекер). */
    private static function loops(array $mask, int $nx, int $ny, float $x0, float $y0, float $c, float $tol): array
    {
        $next = [];
        $key = fn(int $i, int $j) => $i . ',' . $j;
        foreach ($mask as $q => $_) {
            $i = $q % $nx; $j = intdiv($q, $nx);
            $f = fn(int $a, int $b) => $a >= 0 && $b >= 0 && $a < $nx && $b < $ny && isset($mask[$b * $nx + $a]);
            if (!$f($i, $j - 1)) $next[$key($i, $j)][] = [$i + 1, $j];
            if (!$f($i + 1, $j)) $next[$key($i + 1, $j)][] = [$i + 1, $j + 1];
            if (!$f($i, $j + 1)) $next[$key($i + 1, $j + 1)][] = [$i, $j + 1];
            if (!$f($i - 1, $j)) $next[$key($i, $j + 1)][] = [$i, $j];
        }
        $loops = [];
        foreach (array_keys($next) as $start) {
            while (!empty($next[$start])) {
                $pts = []; $cur = $start;
                while (!empty($next[$cur])) {
                    [$a, $b] = array_map('intval', explode(',', $cur)); $pts[] = [$a, $b];
                    $nb = array_shift($next[$cur]); $cur = $key($nb[0], $nb[1]);
                    if ($cur === $start) break;
                }
                if (count($pts) >= 4) {
                    $w = array_map(fn($p) => [round($x0 + ($p[0] - 0.5) * $c, 3), round($y0 + ($p[1] - 0.5) * $c, 3)], $pts);
                    $w = self::dp($w, $tol);
                    if (count($w) >= 3 && abs(self::area($w)) > $c * $c * 2) $loops[] = $w;
                }
            }
        }
        return $loops;
    }

    /** Упрощение замкнутой ломаной (Дуглас — Пекер на двух половинах). */
    private static function dp(array $p, float $tol): array
    {
        $n = count($p); if ($n < 5) return $p;
        $far = 0; $d = -1; for ($i = 1; $i < $n; $i++) { $dd = hypot($p[$i][0] - $p[0][0], $p[$i][1] - $p[0][1]); if ($dd > $d) { $d = $dd; $far = $i; } }
        $a = self::dpo(array_slice($p, 0, $far + 1), $tol); $b = self::dpo(array_merge(array_slice($p, $far), [$p[0]]), $tol);
        return array_merge(array_slice($a, 0, -1), array_slice($b, 0, -1));
    }

    private static function dpo(array $p, float $tol): array
    {
        $n = count($p); if ($n < 3) return $p;
        [$ax, $ay] = $p[0]; [$bx, $by] = $p[$n - 1]; $L = hypot($bx - $ax, $by - $ay) ?: 1e-9; $idx = 0; $dm = 0.0;
        for ($i = 1; $i < $n - 1; $i++) { $d = abs(($bx - $ax) * ($ay - $p[$i][1]) - ($ax - $p[$i][0]) * ($by - $ay)) / $L; if ($d > $dm) { $dm = $d; $idx = $i; } }
        if ($dm <= $tol) return [$p[0], $p[$n - 1]];
        return array_merge(array_slice(self::dpo(array_slice($p, 0, $idx + 1), $tol), 0, -1), self::dpo(array_slice($p, $idx), $tol));
    }

    public static function area(array $p): float { $a = 0.0; $n = count($p); for ($i = 0; $i < $n; $i++) { $j = ($i + 1) % $n; $a += $p[$i][0] * $p[$j][1] - $p[$j][0] * $p[$i][1]; } return $a / 2; }

    private static function inside(array $pt, array $poly): bool
    {
        $in = false; $n = count($poly);
        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            [$xi, $yi] = $poly[$i]; [$xj, $yj] = $poly[$j];
            if ((($yi > $pt[1]) !== ($yj > $pt[1])) && ($pt[0] < ($xj - $xi) * ($pt[1] - $yi) / (($yj - $yi) ?: 1e-12) + $xi)) $in = !$in;
        }
        return $in;
    }

    /**
     * Токарная ли программа: токарные коды G7 (диаметр), G96/G95 (постоянная скорость, подача на оборот) или первый выбор
     * плоскости — G18 без G17. Фрезерные постпроцессоры тоже пишут G18 — для дуг в боковой плоскости, поэтому сам G18 не признак.
     */
    public static function isLathe(string $src, string $name = ''): bool
    {
        if (stripos($name, 'lathe') !== false || stripos($name, 'turn') !== false) return true;
        $code = (string)preg_replace(['/\([^)]*\)/u', '/;.*$/mu'], '', strtoupper($src));
        if (preg_match('/\bG0?7\b(?!\.)|\bG9[56]\b/u', $code)) return true;
        if (preg_match('/\bG1([789])\b/u', $code, $m)) return $m[1] === '8' && !preg_match('/\bG17\b/u', $code);
        return false;
    }
}
