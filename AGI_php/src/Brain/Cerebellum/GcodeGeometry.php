<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * G-code to geometry: sketch contours, lathe profile envelopes, milling
 * height maps and extrusion layers.
 *
 * Two tasks share one parser:
 *   1) A sketch encoded as CNC-like moves (G0 starts a contour, G1 is a
 *      segment, G2/G3 are clockwise/counterclockwise arcs via R or I/J);
 *      contours feed extrusion or revolution.
 *   2) Reverse mapping of a machine program: passes, tool and feed data give
 *      the machining strategy; the part is the residual stock geometry.
 *      Turning: for each axial section the deepest pass forms an envelope
 *      profile. Milling: stock is a height grid, the tool of radius R removes
 *      material along working moves, and the residual is the part.
 *
 * Units are millimetres (G20 switches to inches, multiplied by 25.4);
 * G90/G91 select absolute/incremental coordinates. Comments in parentheses
 * and after semicolons are skipped. All inputs are explicit; no SQL, PDO,
 * file access or external tool is invoked.
 */
final class GcodeGeometry
{
    public const FORMAT = 'ithink-gcode-geometry/1';

    /**
     * Stock hint words in comments: intrinsic Latin defaults plus any words
     * supplied by memory data through the opt/table contract.
     *
     * @var list<string>
     */
    public static array $stockWords = ['STOCK', 'BAR', 'ROHTEIL', 'ROH', 'BLANK'];

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public static function analyze(array $input): array
    {
        $allowed = [
            'operation', 'src', 'name', 'opt', 'm', 'a', 'b', 'step', 'tool',
            'top', 'cell', 'table', 'map', 'tol', 'text', 'p',
        ];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown gcode geometry field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'moves';
        if (!is_string($operation) || !in_array($operation, [
            'moves', 'tool_table', 'stock', 'points', 'sketch', 'lathe',
            'mill', 'layers', 'area', 'is_lathe',
        ], true)) {
            throw new InvalidArgumentException(
                'operation must be moves, tool_table, stock, points, sketch, lathe, mill, layers, area or is_lathe.'
            );
        }

        $result = match ($operation) {
            'moves' => self::moves(
                self::requireString($input, 'src'),
                self::optionalArray($input, 'opt')
            ),
            'tool_table' => self::toolTable(self::requireString($input, 'text')),
            'stock' => self::stock(self::requireString($input, 'src')),
            'points' => self::points(
                self::requireArray($input, 'm'),
                self::optionalString($input, 'a', 'x'),
                self::optionalString($input, 'b', 'y')
            ),
            'sketch' => self::sketch(self::requireString($input, 'src')),
            'lathe' => self::lathe(
                self::requireString($input, 'src'),
                self::optionalPositiveNumber($input, 'step', 0.25)
            ),
            'mill' => self::mill(
                self::requireString($input, 'src'),
                self::optionalPositiveNumber($input, 'tool', 3.0),
                self::optionalNullableNumber($input, 'top'),
                self::optionalNullablePositiveNumber($input, 'cell'),
                self::optionalArray($input, 'table')
            ),
            'layers' => self::layers(
                self::requireArray($input, 'map'),
                self::optionalNonNegativeNumber($input, 'tol', 0.0)
            ),
            'area' => self::area(self::requirePolygon($input, 'p')),
            'is_lathe' => self::isLathe(
                self::requireString($input, 'src'),
                self::optionalString($input, 'name', '')
            ),
        };

        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * Program moves: [{g, x, y, z, i, j, k, r, feed:bool}] in absolute mm;
     * comments are returned separately. Tool diameters may come from
     * postprocessor comments "(T1 D=6...)" or from the explicit machine
     * table in program units.
     *
     * @param array<string,mixed> $opt
     * @return array<string,mixed>
     */
    public static function moves(string $src, array $opt = []): array
    {
        $abs = true;
        $scale = 1.0;
        $g = 0;
        $pos = ['x' => 0.0, 'y' => 0.0, 'z' => (float) ($opt['z0'] ?? 0)];
        $diam = (bool) ($opt['diameter'] ?? false);
        $out = [];
        $notes = [];
        $tool = 0;
        $tools = [];
        $used = [];
        $inch = null;
        foreach (preg_split('/\R/u', strtoupper($src)) ?: [] as $line) {
            $machine = false;
            // Tool diameter from a postprocessor comment: "(T1 D=6 ...)".
            if (preg_match_all('/\(\s*T(\d+)\s+D\s*=?\s*([\d.]+)/u', $line, $td, PREG_SET_ORDER)) {
                foreach ($td as $x) {
                    $tools[(int) $x[1]] = (float) $x[2];
                }
            }
            if (preg_match_all('/\(([^)]*)\)/u', $line, $c)) {
                $notes = array_merge($notes, $c[1]);
            }
            $line = preg_replace(['/\([^)]*\)/u', '/;.*$/u'], '', $line);
            if (!preg_match_all('/([A-Z])\s*([-+]?\d*\.?\d+)/u', $line, $w, PREG_SET_ORDER)) {
                continue;
            }
            $word = [];
            foreach ($w as $t) {
                $v = (float) $t[2];
                if ($t[1] === 'G') {
                    // Exact match: G91.1 (arc centre mode) is not G91 (incremental); G53 is machine coordinates.
                    $is = static fn(float $n): bool => abs($v - $n) < 1e-9;
                    if ($is(0) || $is(1) || $is(2) || $is(3)) {
                        $g = (int) $v;
                    } elseif ($is(90)) {
                        $abs = true;
                    } elseif ($is(91)) {
                        $abs = false;
                    } elseif ($is(20)) {
                        $scale = 25.4;
                        $inch ??= true;
                    } elseif ($is(21)) {
                        $scale = 1.0;
                        $inch ??= false;
                    } elseif ($is(7)) {
                        $diam = true;
                    } elseif ($is(8)) {
                        $diam = false;
                    } elseif ($is(53)) {
                        $machine = true;
                    }
                } elseif ($t[1] === 'T') {
                    $tool = (int) $v;
                    $used[$tool] = true;
                } else {
                    $word[$t[1]] = $v;
                }
            }
            if ($machine || (!isset($word['X']) && !isset($word['Y']) && !isset($word['Z']))) {
                continue;
            }
            $nxt = $pos;
            foreach (['X' => 'x', 'Y' => 'y', 'Z' => 'z'] as $L => $k) {
                if (isset($word[$L])) {
                    $v = $word[$L] * $scale * ($k === 'x' && $diam ? 0.5 : 1.0);
                    $nxt[$k] = $abs ? $v : $pos[$k] + $v;
                }
            }
            $out[] = [
                'g' => $g,
                'from' => $pos,
                'to' => $nxt,
                'i' => ($word['I'] ?? 0) * $scale * ($diam ? 1 : 1),
                'j' => ($word['J'] ?? 0) * $scale,
                'k' => ($word['K'] ?? 0) * $scale,
                'r' => isset($word['R']) ? $word['R'] * $scale : null,
                'feed' => $g !== 0,
                'tool' => $tool,
            ];
            $pos = $nxt;
        }
        // A comment wins over the machine table; the table is in program units
        // (inches for G20, millimetres otherwise).
        $tab = $opt['table'][$inch ? 'in' : 'mm'] ?? [];
        $src2 = [];
        foreach ($tools as $t => $d) {
            $tools[$t] = $d * ($inch ? 25.4 : 1.0);
            $src2[$t] = 'comment';
        }
        foreach (array_keys($used) as $t) {
            if (!isset($tools[$t]) && isset($tab[$t])) {
                $tools[$t] = $tab[$t] * ($inch ? 25.4 : 1.0);
                $src2[$t] = 'table';
            }
        }
        $unknown = array_values(array_filter(array_keys($used), static fn($t): bool => !isset($tools[$t])));
        return [
            'moves' => $out,
            'notes' => $notes,
            'tools' => $tools,
            'toolSource' => $src2,
            'toolUnknown' => $unknown,
        ];
    }

    /**
     * Machine tool table (LinuxCNC *.tbl: "T1 P1 D0.125 Z+0.511 ;1/8 end
     * mill") returns [number => diameter] in table units. Tool diameter is
     * required for the milling reverse pass: the residual is the centre path
     * plus/minus radius.
     *
     * @return array<int,float>
     */
    public static function toolTable(string $text): array
    {
        $t = [];
        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            $line = preg_replace('/;.*$/u', '', strtoupper($line));
            if (preg_match('/\bT(\d+)\b/u', $line, $a) && preg_match('/\bD\s*([-+]?\d*\.?\d+)/u', $line, $b)) {
                $t[(int) $a[1]] = (float) $b[1];
            }
        }
        return $t;
    }

    /**
     * Stock from the program (postprocessor and human comments):
     * "STOCK BAR D50", "STOCK D50", "BAR DIA 50", "STOCK 100X80X20" and
     * data words return ['d' => diameter] or ['x','y','z'] in mm, or [] if
     * absent.
     *
     * @return array<string,float>
     */
    public static function stock(string $src): array
    {
        $c = '';
        if (preg_match_all('/\(([^)]*)\)|;(.*)$/mu', $src, $m)) {
            $c = mb_strtoupper(implode(' ', array_merge($m[1], $m[2])));
        }
        $scale = preg_match('/\bG20\b/i', $src) ? 25.4 : 1.0;
        $wd = implode('|', array_map(static fn($x): string => preg_quote(mb_strtoupper($x), '/'), self::$stockWords));
        if (preg_match('/(?:' . $wd . ')\D{0,12}?(?:D|DIA|Ø|⌀|DIAMETER)\s*=?\s*([\d.]+)/u', $c, $d)) {
            return ['d' => (float) $d[1] * $scale];
        }
        if (preg_match('/(?:' . $wd . ')\D{0,12}?([\d.]+)\s*[X×*]\s*([\d.]+)\s*[X×*]\s*([\d.]+)/u', $c, $b)) {
            return [
                'x' => (float) $b[1] * $scale,
                'y' => (float) $b[2] * $scale,
                'z' => (float) $b[3] * $scale,
            ];
        }
        return [];
    }

    /**
     * Move points (arcs are split into segments <= 5 degrees) in axes $a/$b
     * ('x','y' for milling; 'z','x' for turning).
     *
     * @param array<string,mixed> $m
     * @return list<array{0:float,1:float}>
     */
    public static function points(array $m, string $a = 'x', string $b = 'y'): array
    {
        $p0 = [$m['from'][$a], $m['from'][$b]];
        $p1 = [$m['to'][$a], $m['to'][$b]];
        if ($m['g'] < 2) {
            return [$p0, $p1];
        }
        $cw = $m['g'] === 2;
        if ($m['r'] !== null) {
            $dx = $p1[0] - $p0[0];
            $dy = $p1[1] - $p0[1];
            $d = hypot($dx, $dy);
            $r = abs($m['r']);
            if ($d < 1e-9 || $d > 2 * $r + 1e-6) {
                return [$p0, $p1];
            }
            $h = sqrt(max(0.0, $r * $r - $d * $d / 4));
            $mx = ($p0[0] + $p1[0]) / 2;
            $my = ($p0[1] + $p1[1]) / 2;
            // Two possible centres; R > 0 selects the short arc (<= 180
            // degrees), R < 0 the long one: choose the centre for which the
            // arc in the required direction has the requested length.
            $c = null;
            foreach ([1, -1] as $sg) {
                $cc = [$mx - $sg * $h * $dy / $d, $my + $sg * $h * $dx / $d];
                $sw = atan2($p1[1] - $cc[1], $p1[0] - $cc[0]) - atan2($p0[1] - $cc[1], $p0[0] - $cc[0]);
                if ($cw && $sw > 0) {
                    $sw -= 2 * M_PI;
                }
                if (!$cw && $sw < 0) {
                    $sw += 2 * M_PI;
                }
                if (($m['r'] > 0) === (abs($sw) <= M_PI + 1e-9)) {
                    $c = $cc;
                    break;
                }
            }
            $c ??= [$mx, $my];
        } else {
            $off = ['x' => $m['i'], 'y' => $m['j'], 'z' => $m['k']];
            $c = [$p0[0] + $off[$a], $p0[1] + $off[$b]];
        }
        $r = hypot($p0[0] - $c[0], $p0[1] - $c[1]);
        $t0 = atan2($p0[1] - $c[1], $p0[0] - $c[0]);
        $t1 = atan2($p1[1] - $c[1], $p1[0] - $c[0]);
        $sweep = $t1 - $t0;
        if ($cw && $sweep >= 0) {
            $sweep -= 2 * M_PI;
        }
        if (!$cw && $sweep <= 0) {
            $sweep += 2 * M_PI;
        }
        if (hypot($p1[0] - $p0[0], $p1[1] - $p0[1]) < 1e-9) {
            $sweep = $cw ? -2 * M_PI : 2 * M_PI;
        }
        $n = max(2, (int) ceil(abs($sweep) / deg2rad(5)));
        $pts = [];
        for ($s = 0; $s <= $n; $s++) {
            $t = $t0 + $sweep * $s / $n;
            $pts[] = [$c[0] + $r * cos($t), $c[1] + $r * sin($t)];
        }
        return $pts;
    }

    /**
     * Sketch: contours (each G0 starts a new one); the first is the outer
     * boundary, subsequent contours inside it are holes.
     *
     * @return list<list<array{0:float,1:float}>>
     */
    public static function sketch(string $src): array
    {
        $contours = [];
        $cur = [];
        foreach (self::moves($src)['moves'] as $m) {
            if ($m['g'] === 0) {
                if (count($cur) > 2) {
                    $contours[] = $cur;
                }
                $cur = [[$m['to']['x'], $m['to']['y']]];
                continue;
            }
            if ($cur === []) {
                $cur = [[$m['from']['x'], $m['from']['y']]];
            }
            foreach (array_slice(self::points($m), 1) as $p) {
                $cur[] = $p;
            }
        }
        if (count($cur) > 2) {
            $contours[] = $cur;
        }
        return array_map(
            static fn($c): array => array_map(static fn($p): array => [round($p[0], 4), round($p[1], 4)], $c),
            $contours
        );
    }

    /**
     * Turning program -> part profile r(z): envelope of working passes (the
     * deepest pass in each section).
     *
     * @return array<string,mixed>|list<never>
     */
    public static function lathe(string $src, float $step = 0.25): array
    {
        $mv = self::moves($src, ['diameter' => true])['moves'];
        $R0 = 0.0;
        $zmin = INF;
        $zmax = -INF;
        $segs = [];
        // Geometry comes only from working passes, and only where they end:
        // the start of the first working pass after a rapid approach
        // (G0 X42 -> G1 X36) is air, not stock.
        foreach ($mv as $m) {
            if (!$m['feed']) {
                continue;
            }
            $R0 = max($R0, $m['to']['x']);
            $sp = self::points($m, 'z', 'x');
            $segs[] = $sp;
            foreach ($sp as $p) {
                $zmin = min($zmin, $p[0]);
                $zmax = max($zmax, $p[0]);
            }
        }
        $pts = $segs === [] ? [] : $segs[0];
        if ($pts === [] || !is_finite($zmin)) {
            return [];
        }
        // Stock radius comes from the program; otherwise the farthest working
        // pass is used (rapid retract X is air, not bar stock).
        $st = self::stock($src);
        if (isset($st['d'])) {
            $R0 = min($R0, $st['d'] / 2) > 0 ? $st['d'] / 2 : $R0;
        }
        // Z0 is the part face (turning convention): moves before the face
        // (Z > 0) are approach, not part geometry.
        $face = ($zmax > 0 && $zmin < 0) ? 0.0 : INF;
        if ($face === 0.0) {
            $zmax = 0.0;
        }
        $n = max(1, (int) ceil(($zmax - $zmin) / $step));
        $r = array_fill(0, $n + 1, $R0);
        // Each pass densely along the axis (segments within its own move, not
        // between moves): a section keeps the deepest radius.
        foreach ($segs as $sp) {
            for ($i = 1; $i < count($sp); $i++) {
                [$z0, $x0] = $sp[$i - 1];
                [$z1, $x1] = $sp[$i];
                $k = max(1, (int) ceil(abs($z1 - $z0) / ($step / 2)));
                for ($s = 0; $s <= $k; $s++) {
                    $z = $z0 + ($z1 - $z0) * $s / $k;
                    if ($z > $face + 1e-9) {
                        continue;
                    }
                    $x = $x0 + ($x1 - $x0) * $s / $k;
                    $b = (int) round(($z - $zmin) / $step);
                    if ($b >= 0 && $b <= $n && $x >= 0) {
                        $r[$b] = min($r[$b], $x);
                    }
                }
            }
        }
        $prof = [[0.0, round($zmin, 3)]];
        foreach ($r as $b => $rr) {
            $prof[] = [round($rr, 3), round($zmin + $b * $step, 3)];
        }
        $prof[] = [0.0, round($zmin + $n * $step, 3)];
        return [
            'profile' => self::simplify($prof),
            'stock_r' => $R0,
            'length' => $zmax - $zmin,
            'stock' => $st,
        ];
    }

    /**
     * Milling program -> residual stock height map: a tool of radius $tool
     * removes material down to the pass depth.
     *
     * @param array<string,mixed> $table
     * @return array<string,mixed>|list<never>
     */
    public static function mill(
        string $src,
        float $tool = 3.0,
        ?float $top = null,
        ?float $cell = null,
        array $table = []
    ): array {
        $all = self::moves($src, ['table' => $table]);
        $mv = $all['moves'];
        $tools = $all['tools'];
        $feed = array_values(array_filter($mv, static fn($m): bool => $m['feed']));
        $rad = static fn(array $m): float => isset($tools[$m['tool']]) ? $tools[$m['tool']] / 2 : $tool;
        $tool = $tools ? max(array_map(static fn($d): float => $d / 2, $tools)) : $tool;
        if ($feed === []) {
            return [];
        }
        $zs = array_merge(array_column(array_column($feed, 'to'), 'z'), array_column(array_column($feed, 'from'), 'z'));
        // Z0 is the top of stock (milling convention); above is approach.
        // Otherwise the highest working pass is the top.
        $top ??= min($zs) < 0 ? 0.0 : max($zs);
        $bottom = min($zs);
        $xs = [];
        $ys = [];
        foreach ($feed as $m) {
            foreach ([$m['from'], $m['to']] as $p) {
                $xs[] = $p['x'];
                $ys[] = $p['y'];
            }
        }
        $cell ??= max(0.25, ($tools ? min($tools) / 2 : $tool) / 6); // grid step: one sixth of tool radius
        $x0 = min($xs) - $tool - 2 * $cell;
        $y0 = min($ys) - $tool - 2 * $cell;
        $nx = (int) ceil((max($xs) + $tool + 2 * $cell - $x0) / $cell);
        $ny = (int) ceil((max($ys) + $tool + 2 * $cell - $y0) / $cell);
        if ($nx * $ny > 250000) {
            $cell *= sqrt($nx * $ny / 250000);
            $nx = (int) ceil((max($xs) + $tool - $x0) / $cell) + 2;
            $ny = (int) ceil((max($ys) + $tool - $y0) / $cell) + 2;
        }
        $h = array_fill(0, $nx * $ny, $top);
        $rc = (int) ceil($tool / $cell);
        foreach ($feed as $m) {
            if (min($m['from']['z'], $m['to']['z']) >= $top) {
                continue;
            }
            $pts = self::points($m);
            $tr = $rad($m);
            $trc = (int) ceil($tr / $cell);
            for ($i = 1; $i < count($pts); $i++) {
                [$ax, $ay] = $pts[$i - 1];
                [$bx, $by] = $pts[$i];
                $k = max(1, (int) ceil(hypot($bx - $ax, $by - $ay) / ($cell / 2)));
                for ($s = 0; $s <= $k; $s++) {
                    $t = $s / $k;
                    $px = $ax + ($bx - $ax) * $t;
                    $py = $ay + ($by - $ay) * $t;
                    $pz = $m['from']['z'] + ($m['to']['z'] - $m['from']['z']) * (($i - 1 + $t) / max(1, count($pts) - 1));
                    $cx = (int) round(($px - $x0) / $cell);
                    $cy = (int) round(($py - $y0) / $cell);
                    for ($u = -$trc; $u <= $trc; $u++) {
                        for ($v = -$trc; $v <= $trc; $v++) {
                            if ($u * $u + $v * $v > ($tr / $cell) ** 2) {
                                continue;
                            }
                            $gx = $cx + $u;
                            $gy = $cy + $v;
                            if ($gx < 0 || $gy < 0 || $gx >= $nx || $gy >= $ny) {
                                continue;
                            }
                            $q = $gy * $nx + $gx;
                            if ($pz < $h[$q]) {
                                $h[$q] = $pz;
                            }
                        }
                    }
                }
            }
        }
        // Scrap removal: untouched cells connected to the grid edge without
        // crossing cuts lie outside the outer contour and fall away.
        // Thickness comes from the program; otherwise the deepest outer pass
        // is through (floor = 0).
        $st = self::stock($src);
        $out = array_fill(0, $nx * $ny, false);
        $queue = [];
        for ($gx = 0; $gx < $nx; $gx++) {
            foreach ([0, $ny - 1] as $gy) {
                $queue[] = $gy * $nx + $gx;
            }
        }
        for ($gy = 0; $gy < $ny; $gy++) {
            foreach ([0, $nx - 1] as $gx) {
                $queue[] = $gy * $nx + $gx;
            }
        }
        while ($queue) {
            $q = array_pop($queue);
            if ($out[$q] || $h[$q] < $top - 1e-9) {
                continue;
            }
            $out[$q] = true;
            $gx = $q % $nx;
            $gy = intdiv($q, $nx);
            if ($gx > 0) {
                $queue[] = $q - 1;
            }
            if ($gx < $nx - 1) {
                $queue[] = $q + 1;
            }
            if ($gy > 0) {
                $queue[] = $q - $nx;
            }
            if ($gy < $ny - 1) {
                $queue[] = $q + $nx;
            }
        }
        $scrap = array_sum(array_map('intval', $out)) > 0;
        $base = isset($st['z']) ? $top - $st['z'] : ($scrap ? $bottom : $bottom - max(2.0, $tool));
        foreach ($out as $q => $o) {
            if ($o) {
                $h[$q] = $base;
            }
        }
        // Cuts outside the part (contour passes) adjacent to scrap are also
        // scrap: their floor is the outer-pass level.
        if ($scrap) {
            $edge = [];
            foreach ($out as $q => $o) {
                if ($o) {
                    $edge[] = $q;
                }
            }
            $seen = $out;
            while ($edge) {
                $q = array_pop($edge);
                $gx = $q % $nx;
                $gy = intdiv($q, $nx);
                foreach ([[$gx - 1, $gy], [$gx + 1, $gy], [$gx, $gy - 1], [$gx, $gy + 1]] as [$ax, $ay]) {
                    if ($ax < 0 || $ay < 0 || $ax >= $nx || $ay >= $ny) {
                        continue;
                    }
                    $a = $ay * $nx + $ax;
                    if ($seen[$a]) {
                        continue;
                    }
                    if ($h[$a] <= $bottom + 1e-9) {
                        $seen[$a] = true;
                        $h[$a] = $base;
                        $edge[] = $a;
                    }
                }
            }
        }
        // Stock edge from facing (first operation: working passes near the
        // top): along pass direction, extreme centre minus radius and 1 mm
        // runout; across step, extreme passes plus radius; dimensions rounded
        // to 5 mm. Outside is air.
        $hz = array_values(array_filter(
            $feed,
            static fn($m): bool => $m['g'] === 1
                && abs($m['from']['z'] - $m['to']['z']) < 1e-6
                && $m['to']['z'] < $top - 1e-6
        ));
        $zf = $hz ? max(array_map(static fn($m): float => $m['to']['z'], $hz)) : null; // facing = horizontal lines at highest working level
        $face = $zf === null || $zf < $top - 3.0
            ? []
            : array_values(array_filter($hz, static fn($m): bool => abs($m['to']['z'] - $zf) < 1e-6));
        $box = null;
        if (isset($st['x'], $st['y'])) {
            $box = [0.0, 0.0, $st['x'], $st['y']];
        } elseif (count($face) >= 4) {
            $lx = 0.0;
            $ly = 0.0;
            $fx = [];
            $fy = [];
            foreach ($face as $m) {
                $lx += abs($m['to']['x'] - $m['from']['x']);
                $ly += abs($m['to']['y'] - $m['from']['y']);
                $fx[] = $m['to']['x'];
                $fx[] = $m['from']['x'];
                $fy[] = $m['to']['y'];
                $fy[] = $m['from']['y'];
            }
            $fr = $rad($face[0]);
            $r5 = static fn(float $v): float => round($v / 5) * 5;
            // Along pass direction: extreme centre minus/plus (radius + 1 mm
            // runout); across step: extreme passes; rounded to 5 mm.
            if ($lx >= $ly) {
                $box = [$r5(min($fx) + $fr + 1), $r5(min($fy)), $r5(max($fx) - $fr - 1), $r5(max($fy))];
            } else {
                $box = [$r5(min($fx)), $r5(min($fy) + $fr + 1), $r5(max($fx)), $r5(max($fy) - $fr - 1)];
            }
        }
        // Stock is known and completely covered by facing: untouched outside
        // was grid field, not scrap. The contour is not cut through; material
        // remains under the deepest floor (conditional plate = tool radius,
        // at least 2 mm).
        $inBox = static fn(int $q): bool => ($x = $x0 + ($q % $nx) * $cell) >= $box[0]
            && $x <= $box[2]
            && ($y = $y0 + intdiv($q, $nx) * $cell) >= $box[1]
            && $y <= $box[3];
        if ($box !== null && !isset($st['z']) && $scrap && !array_filter(array_keys(array_filter($out)), $inBox)) {
            $base = $bottom - max(2.0, $tool);
        }
        if ($box !== null) {
            for ($gy = 0; $gy < $ny; $gy++) {
                for ($gx = 0; $gx < $nx; $gx++) {
                    $x = $x0 + $gx * $cell;
                    $y = $y0 + $gy * $cell;
                    if ($x < $box[0] || $x > $box[2] || $y < $box[1] || $y > $box[3]) {
                        $h[$gy * $nx + $gx] = $base;
                    }
                }
            }
        }
        return [
            'x0' => round($x0, 3),
            'y0' => round($y0, 3),
            'cell' => round($cell, 4),
            'nx' => $nx,
            'ny' => $ny,
            'top' => $top,
            'base' => round($base, 3),
            'h' => array_map(static fn($v): float => round(max(0.0, $v - $base), 3), $h),
            'stock' => $st,
            'stockBox' => $box,
            'faceH' => $zf !== null && $face ? round($zf - $base, 3) : null,
            'toolR' => $tools ? min($tools) / 2 : $tool,
            'tools' => $tools,
            'toolSource' => $all['toolSource'],
            'toolUnknown' => $all['toolUnknown'],
        ];
    }

    /**
     * Remove collinear points (shorter profile with the same shape).
     *
     * @param list<array{0:float,1:float}> $p
     * @return list<array{0:float,1:float}>
     */
    private static function simplify(array $p): array
    {
        $out = [$p[0]];
        for ($i = 1; $i < count($p) - 1; $i++) {
            [$a, $b, $c] = [end($out), $p[$i], $p[$i + 1]];
            if (abs(($b[0] - $a[0]) * ($c[1] - $a[1]) - ($b[1] - $a[1]) * ($c[0] - $a[0])) > 1e-6) {
                $out[] = $b;
            }
        }
        $out[] = end($p);
        return $out;
    }

    /**
     * Milling residual -> extrusion layers: height levels of the residual;
     * for each level, contours of the area "material not below the level"
     * (outer boundaries counterclockwise, pockets and holes inside them);
     * layer k is these contours extruded from level k-1 to level k. These are
     * the part operations: stock, contour, pockets at depths, holes.
     * Returns [{z0, z1, regions: [{outer: [[x,y]...], holes: [[...]...]}]}] in mm.
     *
     * @param array<string,mixed> $map
     * @return list<array<string,mixed>>
     */
    public static function layers(array $map, float $tol = 0.0): array
    {
        $nx = $map['nx'];
        $ny = $map['ny'];
        $c = $map['cell'];
        $x0 = $map['x0'];
        $y0 = $map['y0'];
        $h = $map['h'];
        $tol = $tol > 0 ? $tol : $c * 0.6;
        $raw = array_values(array_unique(array_map(static fn($v): float => round($v, 1), array_filter($h, static fn($v): bool => $v > 0.05))));
        sort($raw);
        // Cusps from the tool step: levels closer than 0.6 mm form one level
        // (top of the group; bottom is its low).
        $groups = [];
        foreach ($raw as $lv) {
            if ($groups && $lv - end($groups)['lo'] <= 0.6) {
                $groups[count($groups) - 1]['hi'] = $lv;
            } else {
                $groups[] = ['lo' => $lv, 'hi' => $lv];
            } // group span <= 0.6 mm, without chaining along a slope
        }
        // The top is the facing level (from the program): higher levels are
        // cusps between passes removed by facing itself. A floor adding less
        // area than the thinnest tool cross-section is a step trace, not a
        // real floor (per tool).
        $cnt = static fn(float $lo): int => count(array_filter($h, static fn($v): bool => $v >= $lo - 0.05));
        if (isset($map['faceH'])) {
            $fh = round($map['faceH'], 1);
            $groups = array_values(array_filter($groups, static fn($g): bool => $g['lo'] < $fh - 0.05));
            foreach ($groups as $gi => $g) {
                $groups[$gi]['hi'] = min($g['hi'], $fh);
            }
            $groups[] = ['lo' => $fh, 'hi' => $fh];
            foreach ($h as $q => $v) {
                if ($v > $fh) {
                    $h[$q] = $fh;
                }
            }
        } else {
            $baseArea = $groups ? $cnt($groups[0]['lo']) : 0;
            while (count($groups) > 1 && $cnt(end($groups)['lo']) < 0.3 * $baseArea) {
                array_pop($groups);
            }
        }
        $minCells = M_PI * ($map['toolR'] ?? 0.0) ** 2 / ($c * $c);
        for ($gi = count($groups) - 2; $gi >= 0 && $minCells > 0; $gi--) {
            if ($cnt($groups[$gi]['lo']) - $cnt($groups[$gi + 1]['lo']) < $minCells && $gi + 1 < count($groups)) {
                array_splice($groups, $gi, 1);
            }
        }
        // Stock is what facing covered: cells above the faced top (grid field
        // untouched by the tool) connected to the edge are air outside the
        // stock, not the part.
        if ($groups) {
            $topFace = end($groups)['hi'] + 0.05;
            $air = [];
            $queue = [];
            for ($i = 0; $i < $nx; $i++) {
                $queue[] = $i;
                $queue[] = ($ny - 1) * $nx + $i;
            }
            for ($j = 0; $j < $ny; $j++) {
                $queue[] = $j * $nx;
                $queue[] = $j * $nx + $nx - 1;
            }
            while ($queue) {
                $q = array_pop($queue);
                if (isset($air[$q]) || $h[$q] <= $topFace) {
                    continue;
                }
                $air[$q] = true;
                $i = $q % $nx;
                $j = intdiv($q, $nx);
                if ($i > 0) {
                    $queue[] = $q - 1;
                }
                if ($i < $nx - 1) {
                    $queue[] = $q + 1;
                }
                if ($j > 0) {
                    $queue[] = $q - $nx;
                }
                if ($j < $ny - 1) {
                    $queue[] = $q + $nx;
                }
            }
            foreach ($air as $q => $_) {
                $h[$q] = 0.0;
            }
        }
        $out = [];
        $prev = 0.0;
        foreach ($groups as $gi => $g) {
            // Floor height is the most frequent level in the group (step cusps
            // are rare); faced top is the low of the upper group.
            $hist = [];
            foreach ($h as $v) {
                $r = round($v, 1);
                if ($r >= $g['lo'] - 0.05 && $r <= $g['hi'] + 0.05) {
                    $hist[(string) $r] = ($hist[(string) $r] ?? 0) + 1;
                }
            }
            arsort($hist);
            $lv = $hist ? (float) array_key_first($hist) : $g['hi'];
            if ($gi === count($groups) - 1) {
                $lv = $g['lo'];
            }
            $mask = [];
            foreach ($h as $q => $v) {
                if ($v >= $g['lo'] - 0.05) {
                    $mask[$q] = true;
                }
            }
            $loops = self::loops($mask, $nx, $ny, $x0, $y0, $c, $tol);
            $outers = [];
            $holes = [];
            foreach ($loops as $L) {
                if (self::area($L) > 0) {
                    $outers[] = $L;
                } else {
                    $holes[] = $L;
                }
            }
            $regions = [];
            foreach ($outers as $o) {
                $regions[] = ['outer' => $o, 'holes' => []];
            }
            foreach ($holes as $hl) {
                foreach ($regions as $ri => $r) {
                    if (self::inside($hl[0], $r['outer'])) {
                        $regions[$ri]['holes'][] = array_reverse($hl);
                        break;
                    }
                }
            }
            if ($regions) {
                $out[] = ['z0' => $prev, 'z1' => $lv, 'regions' => $regions];
            }
            $prev = $lv;
        }
        return $out;
    }

    /**
     * Mask contours: cell edges with material on the left, chained into
     * loops; staircases are smoothed with Douglas-Peucker.
     *
     * @param array<int,bool> $mask
     * @return list<list<array{0:float,1:float}>>
     */
    private static function loops(array $mask, int $nx, int $ny, float $x0, float $y0, float $c, float $tol): array
    {
        $next = [];
        $key = static fn(int $i, int $j): string => $i . ',' . $j;
        foreach ($mask as $q => $_) {
            $i = $q % $nx;
            $j = intdiv($q, $nx);
            $f = static fn(int $a, int $b): bool => $a >= 0 && $b >= 0 && $a < $nx && $b < $ny && isset($mask[$b * $nx + $a]);
            if (!$f($i, $j - 1)) {
                $next[$key($i, $j)][] = [$i + 1, $j];
            }
            if (!$f($i + 1, $j)) {
                $next[$key($i + 1, $j)][] = [$i + 1, $j + 1];
            }
            if (!$f($i, $j + 1)) {
                $next[$key($i + 1, $j + 1)][] = [$i, $j + 1];
            }
            if (!$f($i - 1, $j)) {
                $next[$key($i, $j + 1)][] = [$i, $j];
            }
        }
        $loops = [];
        foreach (array_keys($next) as $start) {
            while (!empty($next[$start])) {
                $pts = [];
                $cur = $start;
                while (!empty($next[$cur])) {
                    [$a, $b] = array_map('intval', explode(',', $cur));
                    $pts[] = [$a, $b];
                    $nb = array_shift($next[$cur]);
                    $cur = $key($nb[0], $nb[1]);
                    if ($cur === $start) {
                        break;
                    }
                }
                if (count($pts) >= 4) {
                    $w = array_map(static fn($p): array => [round($x0 + ($p[0] - 0.5) * $c, 3), round($y0 + ($p[1] - 0.5) * $c, 3)], $pts);
                    $w = self::dp($w, $tol);
                    if (count($w) >= 3 && abs(self::area($w)) > $c * $c * 2) {
                        $loops[] = $w;
                    }
                }
            }
        }
        return $loops;
    }

    /**
     * Simplify a closed polyline (Douglas-Peucker on both halves).
     *
     * @param list<array{0:float,1:float}> $p
     * @return list<array{0:float,1:float}>
     */
    private static function dp(array $p, float $tol): array
    {
        $n = count($p);
        if ($n < 5) {
            return $p;
        }
        $far = 0;
        $d = -1;
        for ($i = 1; $i < $n; $i++) {
            $dd = hypot($p[$i][0] - $p[0][0], $p[$i][1] - $p[0][1]);
            if ($dd > $d) {
                $d = $dd;
                $far = $i;
            }
        }
        $a = self::dpo(array_slice($p, 0, $far + 1), $tol);
        $b = self::dpo(array_merge(array_slice($p, $far), [$p[0]]), $tol);
        return array_merge(array_slice($a, 0, -1), array_slice($b, 0, -1));
    }

    /**
     * @param list<array{0:float,1:float}> $p
     * @return list<array{0:float,1:float}>
     */
    private static function dpo(array $p, float $tol): array
    {
        $n = count($p);
        if ($n < 3) {
            return $p;
        }
        [$ax, $ay] = $p[0];
        [$bx, $by] = $p[$n - 1];
        $L = hypot($bx - $ax, $by - $ay) ?: 1e-9;
        $idx = 0;
        $dm = 0.0;
        for ($i = 1; $i < $n - 1; $i++) {
            $d = abs(($bx - $ax) * ($ay - $p[$i][1]) - ($ax - $p[$i][0]) * ($by - $ay)) / $L;
            if ($d > $dm) {
                $dm = $d;
                $idx = $i;
            }
        }
        if ($dm <= $tol) {
            return [$p[0], $p[$n - 1]];
        }
        return array_merge(array_slice(self::dpo(array_slice($p, 0, $idx + 1), $tol), 0, -1), self::dpo(array_slice($p, $idx), $tol));
    }

    /**
     * Signed shoelace area of a closed polygon.
     *
     * @param list<array{0:float,1:float}> $p
     */
    public static function area(array $p): float
    {
        $a = 0.0;
        $n = count($p);
        for ($i = 0; $i < $n; $i++) {
            $j = ($i + 1) % $n;
            $a += $p[$i][0] * $p[$j][1] - $p[$j][0] * $p[$i][1];
        }
        return $a / 2;
    }

    /**
     * @param array{0:float,1:float} $pt
     * @param list<array{0:float,1:float}> $poly
     */
    private static function inside(array $pt, array $poly): bool
    {
        $in = false;
        $n = count($poly);
        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            [$xi, $yi] = $poly[$i];
            [$xj, $yj] = $poly[$j];
            if ((($yi > $pt[1]) !== ($yj > $pt[1]))
                && ($pt[0] < ($xj - $xi) * ($pt[1] - $yi) / (($yj - $yi) ?: 1e-12) + $xi)) {
                $in = !$in;
            }
        }
        return $in;
    }

    /**
     * Whether the program is a turning job: turning codes G7 (diameter),
     * G96/G95 (constant speed, feed per revolution) or the first selected
     * plane G18 without G17. Milling postprocessors also emit G18 for arcs in
     * the side plane, so G18 alone is not a sign.
     */
    public static function isLathe(string $src, string $name = ''): bool
    {
        if (stripos($name, 'lathe') !== false || stripos($name, 'turn') !== false) {
            return true;
        }
        $code = (string) preg_replace(['/\([^)]*\)/u', '/;.*$/mu'], '', strtoupper($src));
        if (preg_match('/\bG0?7\b(?!\.)|\bG9[56]\b/u', $code)) {
            return true;
        }
        if (preg_match('/\bG1([789])\b/u', $code, $m)) {
            return $m[1] === '8' && !preg_match('/\bG17\b/u', $code);
        }
        return false;
    }

    /**
     * @param array<string,mixed> $input
     */
    private static function requireString(array $input, string $field): string
    {
        $value = $input[$field] ?? null;
        if (!is_string($value)) {
            throw new InvalidArgumentException($field . ' must be a string.');
        }
        return $value;
    }

    /**
     * @param array<string,mixed> $input
     */
    private static function optionalString(array $input, string $field, string $default): string
    {
        if (!array_key_exists($field, $input)) {
            return $default;
        }
        return self::requireString($input, $field);
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private static function requireArray(array $input, string $field): array
    {
        $value = $input[$field] ?? null;
        if (!is_array($value)) {
            throw new InvalidArgumentException($field . ' must be an array.');
        }
        return $value;
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    private static function optionalArray(array $input, string $field): array
    {
        if (!array_key_exists($field, $input)) {
            return [];
        }
        return self::requireArray($input, $field);
    }

    /**
     * @param array<string,mixed> $input
     */
    private static function optionalFiniteNumber(array $input, string $field, float $default): float
    {
        if (!array_key_exists($field, $input)) {
            return $default;
        }
        $value = $input[$field];
        if ((!is_int($value) && !is_float($value)) || !is_finite((float) $value)) {
            throw new InvalidArgumentException($field . ' must be a finite number.');
        }
        return (float) $value;
    }

    /**
     * @param array<string,mixed> $input
     */
    private static function optionalPositiveNumber(array $input, string $field, float $default): float
    {
        $value = self::optionalFiniteNumber($input, $field, $default);
        if ($value <= 0.0) {
            throw new InvalidArgumentException($field . ' must be a positive finite number.');
        }
        return $value;
    }

    /**
     * @param array<string,mixed> $input
     */
    private static function optionalNullableNumber(array $input, string $field): ?float
    {
        if (!array_key_exists($field, $input) || $input[$field] === null) {
            return null;
        }
        return self::optionalFiniteNumber($input, $field, 0.0);
    }

    /**
     * @param array<string,mixed> $input
     */
    private static function optionalNullablePositiveNumber(array $input, string $field): ?float
    {
        if (!array_key_exists($field, $input) || $input[$field] === null) {
            return null;
        }
        return self::optionalPositiveNumber($input, $field, 1.0);
    }

    /**
     * @param array<string,mixed> $input
     */
    private static function optionalNonNegativeNumber(array $input, string $field, float $default): float
    {
        $value = self::optionalFiniteNumber($input, $field, $default);
        if ($value < 0.0) {
            throw new InvalidArgumentException($field . ' must be a non-negative finite number.');
        }
        return $value;
    }

    /**
     * @param array<string,mixed> $input
     * @return list<array{0:float,1:float}>
     */
    private static function requirePolygon(array $input, string $field): array
    {
        $value = self::requireArray($input, $field);
        if (!array_is_list($value)) {
            throw new InvalidArgumentException($field . ' must be a list of [x, y] points.');
        }
        $points = [];
        foreach ($value as $point) {
            if (!is_array($point) || !array_is_list($point) || count($point) !== 2) {
                throw new InvalidArgumentException($field . ' points must be [x, y] pairs.');
            }
            foreach ($point as $coordinate) {
                if ((!is_int($coordinate) && !is_float($coordinate)) || !is_finite((float) $coordinate)) {
                    throw new InvalidArgumentException($field . ' coordinates must be finite numbers.');
                }
            }
            $points[] = [(float) $point[0], (float) $point[1]];
        }
        return $points;
    }
}
