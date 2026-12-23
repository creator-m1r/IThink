<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaShapeComposer.php';
require_once __DIR__ . '/RitaShapeCheck.php';
require_once __DIR__ . '/RitaGcode.php';

/**
 * Шифр сцены (D-496m): короткая запись сцены, как G-код, → сцена из предметов картины мира Риты.
 *   @ двор.3d                       сцена (исходник — её шифр, Rita/var/lab/scenes/<имя>.cipher)
 *   O1 дом x=0 z=0 ry=90 w=10       объект: предмет по слову (сборщик форм), место x/z/y, поворот ry, свои размеры
 *   P1 box 2 1 3 x=5 color=#888 ; ящик   простое тело: вид и полные размеры
 *   S1  + строки G0/G1/G2/G3        эскиз, как на ЧПУ (мм): G0 — начать контур, G1 — отрезок, G2/G3 — дуга (R или I/J)
 *   E1 S1 Z20 x= y= z= rx= ry= rz=  выдавить эскиз на 20 по Z;  V1 S1 — тело вращения (X — радиус, Y — ось);
 *                                   поворот в градусах вокруг начала эскиза; y — низ тела; fit=1 — сопряжение (посадка)
 *   L1 ucp:UCP206 x= y= z= ry=      стандартное изделие из библиотеки САПР (rita_lib_item): у Риты — огибающая, в САПР —
 *                                   настоящая модель; y — точка вставки (низ основания), ry — поворот вокруг вертикали
 *   N1 деталь.ngc mill|lathe        обратный ход по программе станка (Rita/var/lab/gcode/…): остаток заготовки — деталь
 *   -O2                             убрать объект;  ? двор.3d — структура сцены коротко
 * Рита собирает каждый предмет из своих знаний форм, ставит на место, проверяет предмет мерилом и сцену на
 * пересечения предметов, пишет сцену (JSON) и страницу просмотра (three.js). Ответ — обратный шифр.
 */
final class RitaSceneCipher
{
    private array $w = [];

    public function __construct(private RitaMemory $mem)
    {
        foreach ($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.scene' AND version = 1") as $r) $this->w[(string)$r['key_name']] = (string)$r['dir'];
        // Слова-признаки заготовки в комментариях программ — данные (по-русски и на других языках).
        try { $sw = (string)($mem->value("SELECT dir FROM rita_order WHERE tbl = 'plan.gcode' AND key_name = 'stock_words'") ?? '');
            if ($sw !== '') RitaGcode::$stockWords = array_values(array_unique(array_merge(RitaGcode::$stockWords, array_filter(explode('|', $sw))))); } catch (Throwable) {}
    }

    public static function looks(string $text): bool { return (bool)preg_match('/^\s*[@?]\s*[\p{L}\w.\-]+\.3d\b/u', $text); }

    /** Шифр сцены (новая или правка) → {ok, brief, path, html}. */
    public function run(string $text, ?string $root = null): array
    {
        $lines = preg_split('/\R/u', trim($text)) ?: [];
        $head = (string)array_shift($lines);
        if (!preg_match('/^\s*([@?])\s*([\p{L}\w.\-]+)\.3d\b/u', $head, $h)) return ['ok' => false, 'brief' => (string)($this->w['bad'] ?? '')];
        $name = $h[2];
        $root ??= dirname(__DIR__, 3) . '/var/lab/scenes';
        @mkdir($root, 0777, true);
        $store = $root . '/' . $name . '.cipher';
        $state = is_file($store) ? $this->state((string)file_get_contents($store)) : [];
        if ($h[1] === '@') {
            foreach ($this->state(implode("\n", $lines)) as $k => $v) {
                if (str_starts_with($k, '-')) { $kk = substr($k, 1); unset($state[$kk]); foreach (array_keys($state) as $x) if (str_starts_with($x, $kk . ':')) unset($state[$x]); }
                else $state[$k] = $v;
            }
            // Исходник: детали со своими эскизами и операциями, затем «A» (сборка) и её строки — порядок важен для чтения.
            $dl = []; $rest = [];
            foreach ($state as $k => $v) { if ($k[0] === 'D') $dl[] = $v; else $rest[] = $v; }
            file_put_contents($store, '@ ' . $name . ".3d\n" . implode("\n", $dl) . ($dl ? "\nA\n" : '') . implode("\n", $rest) . "\n");
        }
        $comp = new RitaShapeComposer($this->mem); $chk = new RitaShapeCheck($this->mem);
        $parts = []; $objs = []; $say = []; $ok = true;
        $top = array_filter($state, fn($k) => $k[0] !== 'D' && $k[0] !== 'J' && !str_contains($k, ':'), ARRAY_FILTER_USE_KEY);
        foreach ($this->bodies($top, $comp, $chk, $state) as $key => $o) {
            if ($o['error'] !== '') { $say[] = $key . ' ' . $o['error']; $ok = false; continue; }
            $objs[] = $o; $parts = array_merge($parts, $o['parts']);
            $say[] = $key . ' ' . $o['word'] . ($o['score'] >= 1 ? ' ✓' : ' ✗' . $o['score']);
            if ($o['score'] < 1) $ok = false;
        }
        // Пересечения предметов сцены: коробки границ, доля объёма меньшего; плоские (газон, дорога) — опоры, не помеха.
        $clash = [];
        for ($i = 0; $i < count($objs); $i++) for ($j = $i + 1; $j < count($objs); $j++) {
            if (!empty($objs[$i]['fit']) || !empty($objs[$j]['fit'])) continue;   // сопряжение (посадка) — не ошибка
            [$a, $b] = [$objs[$i]['box'], $objs[$j]['box']];
            if ($a['hi'][1] - $a['lo'][1] < 0.05 || $b['hi'][1] - $b['lo'][1] < 0.05) continue;
            $v = 1.0; for ($k = 0; $k < 3; $k++) $v *= max(0.0, min($a['hi'][$k], $b['hi'][$k]) - max($a['lo'][$k], $b['lo'][$k]));
            $small = min($this->vol($a), $this->vol($b));
            if (!($small > 0 && $v / $small > 0.02)) continue;
            // Коробки предметов задеты — уточнить по телам: портал над рамой охватывает её коробкой, но не касается.
            if ($this->partsClash($objs[$i]['parts'], $objs[$j]['parts'])) $clash[] = $objs[$i]['key'] . '×' . $objs[$j]['key'];
        }
        if ($clash) $ok = false;
        // Единицы сцены: тела из G-кода и эскизов — в мм; предметы картины мира — в м.
        $mm = array_filter(array_keys($state), fn($k) => in_array($k[0], ['E', 'V', 'N', 'S', 'L', 'D', 'I'], true)) !== [];
        $joints = $this->joints($state, $objs);
        $model = ['object' => 'scene:' . $name, 'word' => $name, 'units' => $mm ? 'mm' : 'm', 'parts' => $parts, 'joints' => $joints,
            'check' => ['score' => $ok ? 1 : 0, 'axes' => ['objects' => $objs !== [], 'clash' => $clash === []], 'dims' => $this->dims($objs), 'problems' => array_map(fn($c) => ($this->w['clash'] ?? '') . ': ' . $c, $clash)]];
        file_put_contents($root . '/' . $name . '.json', json_encode($model, JSON_UNESCAPED_UNICODE));
        $html = $this->page($model, $root . '/' . $name . '.html');
        $brief = $name . '.3d: ' . implode('; ', $say) . ' | ' . ($this->w['objects'] ?? '') . ' ' . count($objs) . ', ' . ($this->w['clash'] ?? '') . ' ' . count($clash)
            . ($clash ? ' (' . implode(', ', $clash) . ')' : '') . ($joints ? ', ' . ($this->w['joints'] ?? 'J') . ' ' . count($joints) : '') . ' | ' . ($ok ? 'ok' : 'fail');
        return ['ok' => $ok, 'brief' => $brief, 'path' => $root . '/' . $name . '.json', 'html' => $html];
    }

    /** Строки шифра по ключам O1, P1; «-O2» — удаление. */
    private function state(string $text): array
    {
        $out = []; $cur = null; $det = null;
        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '@' || $line[0] === '?') continue;
            // Деталь: «D1 ролик» — дальше её эскизы и операции в её осях (ключи D1:S1, D1:V1); «A» — сборка (конец деталей).
            if (preg_match('/^(D\d+)\b/u', $line, $m)) { $det = $m[1]; $out[$det] = $line; $cur = null; continue; }
            if (preg_match('/^A\b/u', $line)) { $det = null; $cur = null; continue; }
            if ($det !== null) {
                if (preg_match('/^(S\d+)\b/u', $line, $m)) { $cur = $det . ':' . $m[1]; $out[$cur] = $line; continue; }
                if ($cur !== null && preg_match('/^[GXYIJRgxyijr]/u', $line)) { $out[$cur] .= "\n" . $line; continue; }
                if (preg_match('/^(PL\d+|LF\d+|[EVPCBM]\d+)\b/u', $line, $m)) { $out[$det . ':' . $m[1]] = $line; $cur = null; }
                continue;
            }
            if (preg_match('/^-\s*(PL\d+|[OPSEVNLIDCBMJ]\d+)/u', $line, $m)) { $out['-' . $m[1]] = $line; $cur = null; continue; }
            if (preg_match('/^(S\d+)\b/u', $line, $m)) { $out[$m[1]] = $line; $cur = $m[1]; continue; }
            if ($cur !== null && preg_match('/^[GXYIJRgxyijr]/u', $line)) { $out[$cur] .= "\n" . $line; continue; }
            if (preg_match('/^(PL\d+|LF\d+|[OPEVNLICBMJ]\d+)\b/u', $line, $m)) { $out[$m[1]] = $line; $cur = null; }
        }
        return $out;
    }

    /** Объект шифра → части в мировых координатах, оценка мерила, коробка границ. */
    private function object(string $key, string $line, RitaShapeComposer $comp, RitaShapeCheck $chk, array $state = []): array
    {
        if (in_array($key[0], ['E', 'V', 'N'], true)) return $this->gcodeObject($key, $line, $chk, $state);
        if (str_starts_with($key, 'LF')) return $this->loftObject($key, $line, $state);
        if ($key[0] === 'L') return $this->libObject($key, $line);
        $rawLine = $line; $line = trim(explode(';', $line, 2)[0]);
        $tok = preg_split('/\s+/u', $line) ?: [];
        array_shift($tok);
        $kv = []; $pos = [];
        foreach ($tok as $t) { if (preg_match('/^([\w]+)=(\S+)$/u', $t, $m)) $kv[$m[1]] = $m[2]; else $pos[] = $t; }
        $place = ['x' => (float)($kv['x'] ?? 0), 'y' => (float)($kv['y'] ?? 0), 'z' => (float)($kv['z'] ?? 0), 'ry' => (float)($kv['ry'] ?? 0)];
        $err = fn(string $k, string $w) => ['key' => $key, 'error' => (string)($this->w[$k] ?? $k) . ' ' . $w, 'parts' => []];
        if ($key[0] === 'P') {
            $pnote = trim(explode(';', $rawLine . ';', 2)[1] ?? '');
            $prim = (string)($pos[0] ?? 'box');
            $model = ['object' => $key, 'params' => [], 'parts' => [['part' => $key, 'prim' => $prim, 'pos' => [0, (float)($pos[2] ?? 1) / 2, 0],
                'size' => [(float)($pos[1] ?? 1), (float)($pos[2] ?? 1), (float)($pos[3] ?? 1)], 'rot' => [0, 0, 0], 'note' => $pnote] + $this->finish($kv, $pnote)]];
            $word = $prim;
        } else {
            $word = (string)($pos[0] ?? '');
            $cid = $comp->resolve($word);
            if ($cid === null) return $err('notfound', $word);
            $params = array_map('floatval', array_diff_key($kv, array_flip(['x', 'y', 'z', 'ry', 'color'])));
            $model = $comp->compose($cid, $params);
            if ($model === null) return $err('unknown', $word);
        }
        $score = (float)$chk->check($model)['score'];
        $c = cos(deg2rad($place['ry'])); $s = sin(deg2rad($place['ry']));
        $parts = []; $lo = [INF, INF, INF]; $hi = [-INF, -INF, -INF];
        foreach ($model['parts'] as $p) {
            [$x, $y, $z] = $p['pos'];
            $p['pos'] = [round($x * $c + $z * $s + $place['x'], 4), round($y + $place['y'], 4), round(-$x * $s + $z * $c + $place['z'], 4)];
            $p['rot'] = [(float)$p['rot'][0], (float)$p['rot'][1] + $place['ry'], (float)$p['rot'][2]];
            $p['part'] = $key . '.' . $p['part'];
            $parts[] = $p;
            $e = [abs($p['size'][0] * $c) / 2 + abs($p['size'][2] * $s) / 2, $p['size'][1] / 2, abs($p['size'][0] * $s) / 2 + abs($p['size'][2] * $c) / 2];
            for ($k = 0; $k < 3; $k++) { $lo[$k] = min($lo[$k], $p['pos'][$k] - $e[$k]); $hi[$k] = max($hi[$k], $p['pos'][$k] + $e[$k]); }
        }
        return ['key' => $key, 'word' => $word, 'error' => '', 'parts' => $parts, 'score' => $score, 'box' => ['lo' => $lo, 'hi' => $hi]];
    }

    /**
     * Движение сборки (D-504m): «J1 I58 I60-I62 slide axis=y max=8 ; подъём роликов» — сдвиг группы экземпляров
     * (едут вместе); «J2 I69-I77 rot axis=x on=J1 link=J3:2.865» — вращение каждого экземпляра вокруг своей оси через
     * свой центр, на подвижном основании J1, ведомое от J3 (значение = k × значение J3). Ось — в осях сцены (Y вверх).
     */
    private function joints(array $state, array $objs): array
    {
        $box = []; foreach ($objs as $o) if (isset($o['box'])) $box[$o['key']] = $o['box'];
        $out = [];
        foreach ($state as $k => $line) {
            if ($k[0] !== 'J' || str_contains($k, ':')) continue;
            [$head, $name] = array_pad(array_map('trim', explode(';', $line, 2)), 2, '');
            $kv = []; $inst = []; $type = null;
            foreach (array_slice(preg_split('/\s+/u', $head) ?: [], 1) as $t) {
                if (preg_match('/^([a-z]\w*)=(\S+)$/u', $t, $m)) $kv[$m[1]] = $m[2];
                elseif (preg_match('/^I(\d+)-I?(\d+)$/u', $t, $m)) for ($i = (int)$m[1]; $i <= (int)$m[2]; $i++) $inst[] = 'I' . $i;
                elseif (preg_match('/^I\d+$/u', $t)) $inst[] = $t;
                elseif (in_array($t, ['slide', 'rot'], true)) $type = $t;
            }
            $inst = array_values(array_filter($inst, fn($i) => isset($box[$i])));
            if ($type === null || $inst === []) continue;
            $ax = ['x' => [1, 0, 0], 'y' => [0, 1, 0], 'z' => [0, 0, 1], '-x' => [-1, 0, 0], '-y' => [0, -1, 0], '-z' => [0, 0, -1]][strtolower((string)($kv['axis'] ?? 'y'))] ?? [0, 1, 0];
            $num = fn(string $f) => isset($kv[$f]) ? (float)$kv[$f] : null;
            $link = isset($kv['link']) && preg_match('/^(J\d+):(-?[\d.]+)$/u', $kv['link'], $lm) ? [$lm[1], (float)$lm[2]] : null;
            $mid = fn(string $i) => array_map(fn($a, $b) => round(($a + $b) / 2, 3), $box[$i]['lo'], $box[$i]['hi']);
            $base = ['name' => $name, 'axis' => $ax, 'min' => $num('min'), 'max' => $num('max'), 'value' => $num('value') ?? 0.0, 'on' => $kv['on'] ?? null, 'link' => $link];
            if ($type === 'slide') $out[] = ['key' => $k, 'type' => 'slider', 'inst' => $inst, 'origin' => $mid($inst[0])] + $base;
            else foreach ($inst as $n => $i) $out[] = ['key' => count($inst) > 1 ? $k . '.' . ($n + 1) : $k, 'group' => $k, 'type' => 'revolute', 'inst' => [$i], 'origin' => $mid($i)] + $base;
        }
        return $out;
    }

    /**
     * Тело по сечениям (КОМПАС «Элемент по сечениям», D-504m): «LF1 S1 S2 S3 … x= y= z= ; батон» — каждое сечение — эскиз
     * на своей плоскости (S2 PL2 …), по порядку; поверхность натягивается через все сечения. Сечения — в 3D точках детали.
     */
    private function loftObject(string $key, string $line, array $state): array
    {
        $head = trim(explode(';', $line, 2)[0]); $note = trim(explode(';', $line . ';', 2)[1] ?? '');
        $kv = []; $secs = [];
        foreach (array_slice(preg_split('/\s+/u', $head) ?: [], 1) as $t) {
            if (preg_match('/^([a-z]\w*)=(\S+)$/u', $t, $m)) { $kv[$m[1]] = $m[2]; continue; }
            if (!isset($state[$t]) || !preg_match('/^S\d+\s+(PL\d+)\b/u', (string)$state[$t], $pm)) return ['key' => $key, 'error' => (string)($this->w['bad'] ?? '') . ' ' . $t, 'parts' => []];
            $fr = $this->plane($pm[1], $state);
            $c = RitaGcode::sketch((string)preg_replace('/^S\d+[^\n]*\n?/u', '', $state[$t]))[0] ?? [];
            if ($fr === null || count($c) < 3) return ['key' => $key, 'error' => (string)($this->w['bad'] ?? '') . ' ' . $t, 'parts' => []];
            if ($c[0] == $c[count($c) - 1]) array_pop($c);
            $secs[] = ['o' => $fr['o'], 'n' => $fr['n'], 'pts' => array_map(fn($q) => array_map(fn($i) => round($fr['o'][$i] + $fr['u'][$i] * $q[0] + $fr['v'][$i] * $q[1], 4), [0, 1, 2]), $c)];
        }
        if (count($secs) < 2) return ['key' => $key, 'error' => (string)($this->w['bad'] ?? '') . ' ' . $key, 'parts' => []];
        $origin = [(float)($kv['x'] ?? 0), (float)($kv['y'] ?? 0), (float)($kv['z'] ?? 0)];
        $rot = [(float)($kv['rx'] ?? 0), (float)($kv['ry'] ?? 0), (float)($kv['rz'] ?? 0)];
        return $this->placed($key, ['prim' => 'loft', 'sections' => $secs], $rot, $origin, $kv, $note, new RitaShapeCheck($this->mem));
    }

    /** Есть ли пара тел двух предметов с заметным общим объёмом (коробки тел в мире: pos ± size/2). */
    private function partsClash(array $pa, array $pb): bool
    {
        $box = fn(array $p) => isset($p['pos'], $p['size']) ? ['lo' => array_map(fn($c, $d) => $c - $d / 2, $p['pos'], $p['size']), 'hi' => array_map(fn($c, $d) => $c + $d / 2, $p['pos'], $p['size'])] : null;
        $ba = array_filter(array_map($box, $pa)); $bb = array_filter(array_map($box, $pb));
        if (!$ba || !$bb) return true;   // тела без коробок — решает коробка предмета
        foreach ($ba as $a) foreach ($bb as $b) {
            $v = 1.0; for ($k = 0; $k < 3; $k++) $v *= max(0.0, min($a['hi'][$k], $b['hi'][$k]) - max($a['lo'][$k], $b['lo'][$k]));
            $small = min($this->vol($a), $this->vol($b));
            if ($small > 0 && $v / $small > 0.02) return true;
        }
        return false;
    }

    private function vol(array $b): float { return max(0.0, $b['hi'][0] - $b['lo'][0]) * max(0.0, $b['hi'][1] - $b['lo'][1]) * max(0.0, $b['hi'][2] - $b['lo'][2]); }

    private function dims(array $objs): array
    {
        if (!$objs) return ['height' => 0, 'width' => 0, 'depth' => 0];
        $lo = [INF, INF, INF]; $hi = [-INF, -INF, -INF];
        foreach ($objs as $o) for ($k = 0; $k < 3; $k++) { $lo[$k] = min($lo[$k], $o['box']['lo'][$k]); $hi[$k] = max($hi[$k], $o['box']['hi'][$k]); }
        return ['height' => round($hi[1] - $lo[1], 2), 'width' => round($hi[0] - $lo[0], 2), 'depth' => round($hi[2] - $lo[2], 2)];
    }

    /** Страница просмотра сцены: просмотрщик Риты (Rita/tools/model-viewer.html) со встроенной сценой. */
    private function page(array $model, string $path): string
    {
        $tpl = (string)@file_get_contents(dirname(__DIR__, 3) . '/tools/model-viewer.html');
        if ($tpl === '' || !str_contains($tpl, 'const src = new URLSearchParams')) return '';
        file_put_contents($path, str_replace('const src = new URLSearchParams', 'show([' . json_encode($model, JSON_UNESCAPED_UNICODE) . "]);\nconst src = new URLSearchParams", $tpl));
        return $path;
    }

    /** Тело из G-кода: выдавленный или повёрнутый эскиз шифра, остаток заготовки по программе станка (мм). */
    private function gcodeObject(string $key, string $line, RitaShapeCheck $chk, array $state): array
    {
        $full = $line; $line = trim(explode(';', $line, 2)[0]);
        $tok = preg_split('/\s+/u', $line) ?: []; array_shift($tok);
        $kv = []; $pos = [];
        foreach ($tok as $t) { if (preg_match('/^([A-Za-z]\w*)=(\S+)$/u', $t, $m)) $kv[strtolower($m[1])] = $m[2]; elseif (preg_match('/^([XYZA])(-?[\d.]+)$/u', $t, $m)) $kv['_' . $m[1]] = (float)$m[2]; else $pos[] = $t; }
        $err = fn(string $w) => ['key' => $key, 'error' => (string)($this->w['bad'] ?? '') . ' ' . $w, 'parts' => []];
        $at = [(float)($kv['x'] ?? 0), (float)($kv['y'] ?? 0), (float)($kv['z'] ?? 0)];
        $note = trim(explode(';', $full . ';', 2)[1] ?? '');
        if ($key[0] === 'N') {
            $rel = rawurldecode((string)($pos[0] ?? ''));   // пробелы в пути — %20 (шифр делит строку по пробелам)
            $file = basename($rel);
            $path = dirname(__DIR__, 3) . '/var/lab/gcode/' . ltrim($rel, '/');
            $pos[0] = $rel;
            if (str_contains((string)($pos[0] ?? ''), '..') || !is_file($path)) return $err($file);
            $src = (string)file_get_contents($path);
            if (($pos[1] ?? 'mill') === 'lathe') {
                $l = RitaGcode::lathe($src);
                if ($l === []) return $err($file);
                $part = ['prim' => 'revolve', 'profile' => $l['profile']];
            } else {
                $mp = RitaGcode::mill($src, (float)($kv['tool'] ?? 3));
                if ($mp === []) return $err($file);
                $part = ['prim' => 'heightmap', 'map' => $mp];
            }
            $word = $file;
        } else {
            $sk = (string)($pos[0] ?? '');
            if (!isset($state[$sk])) return $err($sk);
            $contours = RitaGcode::sketch((string)preg_replace('/^S\d+[^\n]*\n?/u', '', $state[$sk]));
            if ($contours === []) return $err($sk);
            // Глубина: отрицательная — в другую сторону от плоскости; through — насквозь в обе стороны.
            $depth = isset($kv['_Z']) ? (float)$kv['_Z'] : 10.0; $shift = 0.0;
            if (in_array('through', $pos, true)) { $depth = 2000.0; $shift = -1000.0; }   // насквозь: ±1 м — соразмерно оборудованию (20 м ломали булеву ядра)
            elseif ($depth < 0) { $shift = $depth; $depth = -$depth; }
            $part = $key[0] === 'V' ? ['prim' => 'revolve', 'profile' => $contours[0]] : ['prim' => 'extrude', 'profile' => $contours, 'depth' => $depth];
            // Эскиз на плоскости (S4 PL2 …): тело ставится точно в её осях — без подъёма на землю.
            if (preg_match('/^S\d+\s+(PL\d+)\b/u', (string)$state[$sk], $pm)) {
                $fr = $this->plane($pm[1], $state);
                if ($fr === null) return $err($pm[1]);
                $Rp = [[$fr['u'][0], $fr['v'][0], $fr['n'][0]], [$fr['u'][1], $fr['v'][1], $fr['n'][1]], [$fr['u'][2], $fr['v'][2], $fr['n'][2]]];
                $rot = $this->euler($Rp);
                $origin = [$fr['o'][0] + $at[0] + $fr['n'][0] * $shift, $fr['o'][1] + $at[1] + $fr['n'][1] * $shift, $fr['o'][2] + $at[2] + $fr['n'][2] * $shift];
                return $this->placed($key, $part, $rot, $origin, $kv, $note . ' ' . $sk, $chk);
            }
            if ($shift !== 0.0) $at[2] += $shift;
            $word = $sk;
            $note .= ' ' . trim((string)preg_replace('/^S\d+\s*/u', '', strtok((string)$state[$sk], "\n")));   // название эскиза
        }
        // Поворот тела вокруг начала эскиза (как Euler XYZ в просмотре), затем коробка границ: низ тела — на высоте y.
        $rot = [(float)($kv['rx'] ?? 0), (float)($kv['ry'] ?? 0), (float)($kv['rz'] ?? 0)];
        [$lo, $hi] = $this->rotBox($this->bounds($part), $rot);
        $lift = -$lo[1];
        $origin = [$at[0], $at[1] + $lift, $at[2]];
        $fx = $this->finish($kv, $note . ' ' . $word);
        $part += ['part' => $key . '.' . $part['prim'], 'color' => $fx['color'], 'metal' => $fx['metal'], 'rough' => $fx['rough'], 'opacity' => $fx['opacity'],
            'finish' => $fx['finish'], 'note' => trim($note) !== '' ? trim($note) : $word, 'origin' => $origin, 'rot' => $rot];
        $box = ['lo' => [$origin[0] + $lo[0], $at[1], $origin[2] + $lo[2]], 'hi' => [$origin[0] + $hi[0], $at[1] + $hi[1] - $lo[1], $origin[2] + $hi[2]]];
        // Для мерила — коробка без поворота (тело уже ориентировано); на земле ли деталь — забота сборки, не детали.
        $part['size'] = [$hi[0] - $lo[0], $hi[1] - $lo[1], $hi[2] - $lo[2]];
        $part['pos'] = [($box['lo'][0] + $box['hi'][0]) / 2, ($box['lo'][1] + $box['hi'][1]) / 2, ($box['lo'][2] + $box['hi'][2]) / 2];
        $probe = $part; $probe['pos'][1] = $part['size'][1] / 2; $probe['rot'] = [0, 0, 0];
        $score = (float)$chk->check(['object' => $key, 'params' => [], 'parts' => [$probe]])['score'];
        return ['key' => $key, 'word' => $word, 'error' => '', 'parts' => [$part], 'score' => $score, 'box' => $box, 'fit' => !empty($kv['fit'])];
    }

    /** Коробка после поворота XYZ (градусы): восемь углов → новые границы. */
    private function rotBox(array $b, array $deg): array
    {
        [$a, $bb, $c] = array_map('deg2rad', $deg);
        [$ca, $sa, $cb, $sb, $cc, $sc] = [cos($a), sin($a), cos($bb), sin($bb), cos($c), sin($c)];
        $R = [[$cb * $cc, -$cb * $sc, $sb], [$ca * $sc + $sa * $sb * $cc, $ca * $cc - $sa * $sb * $sc, -$sa * $cb], [$sa * $sc - $ca * $sb * $cc, $sa * $cc + $ca * $sb * $sc, $ca * $cb]];
        $lo = [INF, INF, INF]; $hi = [-INF, -INF, -INF];
        foreach ([$b[0][0], $b[1][0]] as $x) foreach ([$b[0][1], $b[1][1]] as $y) foreach ([$b[0][2], $b[1][2]] as $z)
            for ($k = 0; $k < 3; $k++) { $v = $R[$k][0] * $x + $R[$k][1] * $y + $R[$k][2] * $z; $lo[$k] = min($lo[$k], $v); $hi[$k] = max($hi[$k], $v); }
        return [$lo, $hi];
    }

    /** Границы тела из G-кода в координатах просмотра (Y вверх). */
    private function bounds(array $p): array
    {
        if ($p['prim'] === 'extrude') {
            $xs = []; $ys = []; foreach ($p['profile'][0] as [$x, $y]) { $xs[] = $x; $ys[] = $y; }
            return [[min($xs), min($ys), 0], [max($xs), max($ys), $p['depth']]];
        }
        if ($p['prim'] === 'revolve') {
            $r = max(array_map(fn($q) => abs($q[0]), $p['profile'])); $zs = array_map(fn($q) => $q[1], $p['profile']);
            return [[-$r, 0, -$r], [$r, max($zs) - min($zs), $r]];
        }
        if ($p['prim'] === 'loft') {
            $lo = [INF, INF, INF]; $hi = [-INF, -INF, -INF];
            foreach ($p['sections'] as $sc) foreach ($sc['pts'] as $q) for ($i = 0; $i < 3; $i++) { $lo[$i] = min($lo[$i], $q[$i]); $hi[$i] = max($hi[$i], $q[$i]); }
            return [$lo, $hi];
        }
        $m = $p['map'];
        return [[$m['x0'], 0, -($m['y0'] + $m['ny'] * $m['cell'])], [$m['x0'] + $m['nx'] * $m['cell'], max($m['h']), -$m['y0']]];
    }

    /**
     * Отделка детали: явная (f=…), иначе по смыслу — слова подписи и эскиза → rita_finish_word (сумма весов);
     * иначе цвет шифра; иначе сталь. → [color, metal, rough, opacity, finish]
     */
    private function finish(array $kv, string $words): array
    {
        static $fin = null, $fw = null;
        if ($fin === null) {
            $fin = []; $fw = [];
            try { foreach ($this->mem->rows('SELECT * FROM rita_finish') as $r) $fin[(string)$r['id']] = $r;
                  $fw = $this->mem->rows('SELECT stem, finish, w FROM rita_finish_word ORDER BY LENGTH(stem) DESC'); } catch (Throwable) {}
        }
        $id = (string)($kv['f'] ?? '');
        if ($id === '' && !isset($kv['color'])) {
            // Главное слово подписи стоит первым («лента, огибание барабана» — это лента): первому совпадению — прибавка.
            $low = mb_strtolower($words); $score = []; $first = null; $firstAt = PHP_INT_MAX;
            foreach ($fw as $r) if (($at = mb_strpos($low, (string)$r['stem'])) !== false) {
                $score[$r['finish']] = ($score[$r['finish']] ?? 0) + (int)$r['w'];
                if ($at < $firstAt) { $firstAt = $at; $first = (string)$r['finish']; }
            }
            if ($first !== null) $score[$first] += 2;
            arsort($score); $id = (string)(array_key_first($score) ?? 'steel');
        }
        if (isset($fin[$id])) { $f = $fin[$id]; return ['color' => (string)$f['color'], 'metal' => (float)$f['metal'], 'rough' => (float)$f['rough'], 'opacity' => (float)$f['opacity'], 'finish' => $id]; }
        return ['color' => (string)($kv['color'] ?? '#aab2b9'), 'metal' => 0.3, 'rough' => 0.5, 'opacity' => 1.0, 'finish' => ''];
    }

    /**
     * Стандартное изделие (L1 ucp:UCP206 x= y= z= ry=): огибающая из каталога rita_lib_item (оси изделия: Z вверх) →
     * в осях Риты (Y вверх); материал каталога → отделка. В САПР его строит библиотека (Rita/tools/lib-items.mjs).
     */
    private function libObject(string $key, string $line): array
    {
        $note = trim(explode(';', $line . ';', 2)[1] ?? '');
        $tok = preg_split('/\s+/u', trim(explode(';', $line, 2)[0])) ?: []; array_shift($tok);
        $kv = []; $pos = [];
        foreach ($tok as $t) { if (preg_match('/^([a-z]\w*)=(\S+)$/u', $t, $m)) $kv[$m[1]] = $m[2]; else $pos[] = $t; }
        $id = str_replace('%20', ' ', (string)($pos[0] ?? ''));
        $it = $this->mem->row('SELECT * FROM rita_lib_item WHERE id = ?', [$id]);
        if ($it === null) return ['key' => $key, 'error' => (string)($this->w['notfound'] ?? '') . ' ' . $id, 'parts' => []];
        // Изделие: X, Y — в плане, Z — вверх; у Риты: x = X, y = Z, z = −Y; поворот ry вокруг вертикали.
        $ry = deg2rad((float)($kv['ry'] ?? 0)); $c = cos($ry); $s = sin($ry);
        $lo = [INF, INF, INF]; $hi = [-INF, -INF, -INF];
        foreach ([(float)$it['x0'], (float)$it['x1']] as $X) foreach ([(float)$it['y0'], (float)$it['y1']] as $Y) foreach ([(float)$it['z0'], (float)$it['z1']] as $Z) {
            $vx = $X; $vz = -$Y;
            $p = [$vx * $c + $vz * $s, $Z, -$vx * $s + $vz * $c];
            for ($k = 0; $k < 3; $k++) { $lo[$k] = min($lo[$k], $p[$k]); $hi[$k] = max($hi[$k], $p[$k]); }
        }
        $at = [(float)($kv['x'] ?? 0), (float)($kv['y'] ?? 0), (float)($kv['z'] ?? 0)];
        $matF = ['castiron' => 'castIron', 'steel' => 'steel', 'stainless' => 'stainless', 'aluminum' => 'aluminium', 'plastic' => 'black', 'mixed' => 'motor', 'brass' => 'steel'];
        $fx = $this->finish(['f' => $matF[(string)$it['material']] ?? 'steel'], '');
        $size = [$hi[0] - $lo[0], $hi[1] - $lo[1], $hi[2] - $lo[2]];
        $pos3 = [$at[0] + ($lo[0] + $hi[0]) / 2, $at[1] + ($lo[1] + $hi[1]) / 2, $at[2] + ($lo[2] + $hi[2]) / 2];
        $part = ['part' => $key . '.lib', 'prim' => 'box', 'pos' => $pos3, 'size' => $size, 'rot' => [0, 0, 0], 'note' => ($note !== '' ? $note . '; ' : '') . $it['title'] . ' ' . $it['size'],
            'lib' => ['id' => $id, 'at' => $at, 'ry' => (float)($kv['ry'] ?? 0)], 'finish' => $fx['finish'], 'color' => $fx['color'], 'metal' => $fx['metal'], 'rough' => $fx['rough'], 'opacity' => 0.85];
        $box = ['lo' => [$pos3[0] - $size[0] / 2, $pos3[1] - $size[1] / 2, $pos3[2] - $size[2] / 2], 'hi' => [$pos3[0] + $size[0] / 2, $pos3[1] + $size[1] / 2, $pos3[2] + $size[2] / 2]];
        // Покупное изделие сопрягается с деталями (вал в подшипнике, болт в отверстии) — пересечения с ним не ошибка.
        return ['key' => $key, 'word' => $id, 'error' => '', 'parts' => [$part], 'score' => 1.0, 'box' => $box, 'fit' => true];
    }

    /**
     * Экземпляр детали (I3 D1 x= y= z= rx= ry= rz=): деталь описана один раз (D1: эскизы и операции в её осях) и ставится
     * в сборку сколько угодно раз. Каждое тело детали: место и поворот в её осях, затем поворот и место экземпляра.
     */
    private function instance(string $key, string $line, RitaShapeComposer $comp, RitaShapeCheck $chk, array $state): array
    {
        $note = trim(explode(';', $line . ';', 2)[1] ?? '');
        $tok = preg_split('/\s+/u', trim(explode(';', $line, 2)[0])) ?: []; array_shift($tok);
        $kv = []; $pos = [];
        foreach ($tok as $t) { if (preg_match('/^([a-z]\w*)=(\S+)$/u', $t, $m)) $kv[$m[1]] = $m[2]; else $pos[] = $t; }
        $det = (string)($pos[0] ?? '');
        if (!isset($state[$det])) return ['key' => $key, 'error' => (string)($this->w['bad'] ?? '') . ' ' . $det, 'parts' => []];
        $dname = trim((string)preg_replace('/^D\d+\s*/u', '', explode(';', $state[$det])[0]));
        // Эскизы детали — под своими именами (S1…) для её операций.
        $sub = [];
        foreach ($state as $k => $v) if (str_starts_with($k, $det . ':')) $sub[substr($k, strlen($det) + 1)] = $v;
        $R = $this->matrix([(float)($kv['rx'] ?? 0), (float)($kv['ry'] ?? 0), (float)($kv['rz'] ?? 0)]);
        $T = [(float)($kv['x'] ?? 0), (float)($kv['y'] ?? 0), (float)($kv['z'] ?? 0)];
        $parts = []; $lo = [INF, INF, INF]; $hi = [-INF, -INF, -INF]; $score = 1.0;
        foreach ($this->bodies($sub, $comp, $chk, $sub) as $k => $o) {
            if ($o['error'] !== '') return ['key' => $key, 'error' => $det . '.' . $k . ' ' . $o['error'], 'parts' => []];
            $score = min($score, (float)$o['score']);
            $moved = $this->xform($o, $R, $T, $key . '.' . $k);
            foreach ($o['parts'] as $pi => $p) {
                $q = $moved['parts'][$pi];
                // Тело в осях детали (с его вырезами) — образец для САПР; экземпляр — поворот и место.
                $q['detail'] = $det; $q['inst'] = $key; $q['localPart'] = $p;
                $q['local'] = ['origin' => $p['origin'] ?? null, 'rot' => $p['rot'] ?? [0, 0, 0], 'pos' => $p['pos']];
                $q['instT'] = ['rot' => [(float)($kv['rx'] ?? 0), (float)($kv['ry'] ?? 0), (float)($kv['rz'] ?? 0)], 'at' => $T];
                $q['part'] = $key . '.' . $p['part'];
                $seg = array_values(array_unique(array_filter(array_map('trim', array_merge([$note !== '' ? $note : $dname], explode(';', (string)($p['note'] ?? '')))))));
                $q['note'] = implode('; ', $seg);
                $parts[] = $q;
            }
            // Коробка экземпляра — по коробкам тел детали, повёрнутым и перенесённым.
            $b = $o['box'];
            foreach ([$b['lo'][0], $b['hi'][0]] as $x) foreach ([$b['lo'][1], $b['hi'][1]] as $y) foreach ([$b['lo'][2], $b['hi'][2]] as $z) {
                $q = $this->apply($R, [$x, $y, $z], $T);
                for ($i = 0; $i < 3; $i++) { $lo[$i] = min($lo[$i], $q[$i]); $hi[$i] = max($hi[$i], $q[$i]); }
            }
        }
        // В обратном шифре — номер детали и первые слова её имени (коротко, без описания).
        return ['key' => $key, 'word' => $det . ' ' . implode(' ', array_slice(preg_split('/\s+/u', trim((string)preg_replace('/[:(].*$/u', '', $dname))) ?: [], 0, 2)), 'error' => '', 'parts' => $parts, 'score' => $score, 'box' => ['lo' => $lo, 'hi' => $hi], 'fit' => !empty($kv['fit'])];
    }

    /** Матрица поворота Euler XYZ (как three.js: R = Rx·Ry·Rz), углы в градусах. */
    private function matrix(array $deg): array
    {
        [$a, $b, $c] = array_map('deg2rad', array_map('floatval', $deg));
        [$ca, $sa, $cb, $sb, $cc, $sc] = [cos($a), sin($a), cos($b), sin($b), cos($c), sin($c)];
        return [[$cb * $cc, -$cb * $sc, $sb], [$ca * $sc + $sa * $sb * $cc, $ca * $cc - $sa * $sb * $sc, -$sa * $cb], [$sa * $sc - $ca * $sb * $cc, $sa * $cc + $ca * $sb * $sc, $ca * $cb]];
    }

    private function mul(array $A, array $B): array
    {
        $C = [];
        for ($i = 0; $i < 3; $i++) for ($j = 0; $j < 3; $j++) $C[$i][$j] = $A[$i][0] * $B[0][$j] + $A[$i][1] * $B[1][$j] + $A[$i][2] * $B[2][$j];
        return $C;
    }

    private function apply(array $R, array $v, array $T): array
    {
        $o = [];
        for ($i = 0; $i < 3; $i++) $o[$i] = round($R[$i][0] * $v[0] + $R[$i][1] * $v[1] + $R[$i][2] * $v[2] + $T[$i], 4);
        return $o;
    }

    /** Углы Euler XYZ (градусы) из матрицы — как THREE.Euler.setFromRotationMatrix. */
    private function euler(array $m): array
    {
        $b = asin(max(-1.0, min(1.0, $m[0][2])));
        if (abs($m[0][2]) < 0.9999999) { $a = atan2(-$m[1][2], $m[2][2]); $c = atan2(-$m[0][1], $m[0][0]); }
        else { $a = atan2($m[2][1], $m[1][1]); $c = 0.0; }
        return array_map(fn($r) => round(rad2deg($r), 6), [$a, $b, $c]);
    }

    /** Рабочая плоскость (PL1 XY 120 | PL2 PL1 50 a=30 axis=u): начало o и оси u, v, нормаль n — в осях детали (Y вверх). */
    private function plane(string $id, array $state, int $depth = 0): ?array
    {
        if ($depth > 8 || !isset($state[$id])) return null;
        $tok = preg_split('/\s+/u', trim(explode(';', (string)$state[$id])[0])) ?: []; array_shift($tok);
        $kv = []; $pos = [];
        foreach ($tok as $t) { if (preg_match('/^([a-z]\w*)=(\S+)$/u', $t, $m)) $kv[$m[1]] = $m[2]; else $pos[] = $t; }
        // Основные плоскости КОМПАС: XY — фронтальная, ZX — горизонтальная (вид сверху), ZY — профильная.
        $base = ['XY' => ['o' => [0, 0, 0], 'u' => [1, 0, 0], 'v' => [0, 1, 0], 'n' => [0, 0, 1]],
                 'ZX' => ['o' => [0, 0, 0], 'u' => [1, 0, 0], 'v' => [0, 0, -1], 'n' => [0, 1, 0]],
                 'ZY' => ['o' => [0, 0, 0], 'u' => [0, 0, -1], 'v' => [0, 1, 0], 'n' => [1, 0, 0]]];
        $b = (string)($pos[0] ?? 'XY');
        $f = $base[strtoupper($b)] ?? (str_starts_with($b, 'PL') ? $this->plane($b, $state, $depth + 1) : null);
        if ($f === null) return null;
        $d = (float)($pos[1] ?? 0);
        $f['o'] = [$f['o'][0] + $f['n'][0] * $d, $f['o'][1] + $f['n'][1] * $d, $f['o'][2] + $f['n'][2] * $d];
        if (isset($kv['a'])) {   // поворот плоскости на угол вокруг её оси u или v (через её начало)
            $ax = ($kv['axis'] ?? 'u') === 'v' ? $f['v'] : $f['u']; $a = deg2rad((float)$kv['a']);
            $rot = fn(array $w) => $this->rodrigues($w, $ax, $a);
            $f['u'] = $rot($f['u']); $f['v'] = $rot($f['v']); $f['n'] = $rot($f['n']);
        }
        return $f;
    }

    private function rodrigues(array $w, array $k, float $a): array
    {
        $c = cos($a); $s = sin($a); $dot = $k[0] * $w[0] + $k[1] * $w[1] + $k[2] * $w[2];
        $cr = [$k[1] * $w[2] - $k[2] * $w[1], $k[2] * $w[0] - $k[0] * $w[2], $k[0] * $w[1] - $k[1] * $w[0]];
        return [$w[0] * $c + $cr[0] * $s + $k[0] * $dot * (1 - $c), $w[1] * $c + $cr[1] * $s + $k[1] * $dot * (1 - $c), $w[2] * $c + $cr[2] * $s + $k[2] * $dot * (1 - $c)];
    }

    /** Тело с готовыми поворотом и началом (эскиз на плоскости): отделка, коробка, мерило. */
    private function placed(string $key, array $part, array $rot, array $origin, array $kv, string $words, RitaShapeCheck $chk): array
    {
        [$lo, $hi] = $this->rotBox($this->bounds($part), $rot);
        $fx = $this->finish($kv, $words);
        $note = trim(explode(';', $words . ';', 2)[0]);
        $part += ['part' => $key . '.' . $part['prim'], 'color' => $fx['color'], 'metal' => $fx['metal'], 'rough' => $fx['rough'], 'opacity' => $fx['opacity'],
            'finish' => $fx['finish'], 'note' => $note, 'origin' => array_map(fn($x) => round($x, 4), $origin), 'rot' => $rot];
        $box = ['lo' => [$origin[0] + $lo[0], $origin[1] + $lo[1], $origin[2] + $lo[2]], 'hi' => [$origin[0] + $hi[0], $origin[1] + $hi[1], $origin[2] + $hi[2]]];
        $part['size'] = [$hi[0] - $lo[0], $hi[1] - $lo[1], $hi[2] - $lo[2]];
        $part['pos'] = [($box['lo'][0] + $box['hi'][0]) / 2, ($box['lo'][1] + $box['hi'][1]) / 2, ($box['lo'][2] + $box['hi'][2]) / 2];
        return ['key' => $key, 'word' => $key, 'error' => '', 'parts' => [$part], 'score' => 1.0, 'box' => $box, 'fit' => !empty($kv['fit'])];
    }

    /**
     * Тела по строкам (деталь или сцена): E/V/P/O/N/L/I — тела; C — вырез (тело-инструмент вычитается из цели, по умолчанию —
     * из последнего тела); B1 E1 -|+|* E2 — булева между телами; M1 E2 grid nx= nz= dx= dz= | circ n= axis=x|y|z cx= cy= cz= — массив.
     * Инструменты вырезов и булевых — операции цели (ops), отдельными телами сцены не считаются.
     */
    private function bodies(array $st, RitaShapeComposer $comp, RitaShapeCheck $chk, array $state): array
    {
        $out = []; $last = null; $cuts = [];
        foreach ($st as $k => $line) {
            if ($k[0] === 'S' || str_starts_with($k, 'PL')) continue;
            $kv = []; $pos = [];
            foreach (array_slice(preg_split('/\s+/u', trim(explode(';', $line, 2)[0])) ?: [], 1) as $t) { if (preg_match('/^([a-z]\w*)=(\S+)$/u', $t, $m)) $kv[$m[1]] = $m[2]; else $pos[] = $t; }
            if ($k[0] === 'C') {
                $tool = $this->gcodeObject('E' . substr($k, 1), $line, $chk, $state);
                $tgt = (string)(array_values(array_filter($pos, fn($x) => isset($out[$x])))[0] ?? $last);
                if ($tool['error'] !== '' || !isset($out[$tgt])) { $out[$k] = ['key' => $k, 'error' => $tool['error'] ?: (string)($this->w['bad'] ?? ''), 'parts' => []]; continue; }
                // Эскиз выреза без плоскости — в осях тела-цели (его поворот и подъём), а не сам по себе на землю:
                // иначе отверстие на высоте 86 эскиза боковины уезжает вниз вместе с собственной коробкой инструмента.
                $sk = (string)($pos[0] ?? '');
                if (!preg_match('/^S\d+\s+PL\d+\b/u', (string)($state[$sk] ?? ''))) {
                    $g = $out[$tgt]['parts'][0]; $tp = $tool['parts'][0];
                    $own = isset($kv['rx']) || isset($kv['ry']) || isset($kv['rz']);
                    $rot = $own ? $tp['rot'] : $g['rot'];
                    $sh = in_array('through', $pos, true) ? -1000.0 : (preg_match('/\bZ(-[\d.]+)/u', $line, $zm) ? (float)$zm[1] : 0.0);
                    $loc = [(float)($kv['x'] ?? 0), (float)($kv['y'] ?? 0), (float)($kv['z'] ?? 0) + $sh];
                    $tp['origin'] = $this->apply($this->matrix($g['rot']), $loc, $g['origin']); $tp['rot'] = $rot;
                    [$lo, $hi] = $this->rotBox($this->bounds($tp), $rot);
                    $tp['size'] = [$hi[0] - $lo[0], $hi[1] - $lo[1], $hi[2] - $lo[2]];
                    $tp['pos'] = [$tp['origin'][0] + ($lo[0] + $hi[0]) / 2, $tp['origin'][1] + ($lo[1] + $hi[1]) / 2, $tp['origin'][2] + ($lo[2] + $hi[2]) / 2];
                    $tool['parts'][0] = $tp;
                }
                $out[$tgt]['parts'][0]['ops'][] = ['op' => 'subtract', 'tool' => $tool['parts'][0], 'key' => $k];
                $cuts[$k] = [$tgt, $tool];
                continue;
            }
            if ($k[0] === 'B') {
                [$a, $op, $b] = [$pos[0] ?? '', $pos[1] ?? '', $pos[2] ?? ''];
                $map = ['-' => 'subtract', '+' => 'union', '*' => 'intersect'];
                if (!isset($out[$a], $out[$b], $map[$op])) { $out[$k] = ['key' => $k, 'error' => (string)($this->w['bad'] ?? '') . ' ' . $line, 'parts' => []]; continue; }
                $out[$a]['parts'][0]['ops'][] = ['op' => $map[$op], 'tool' => $out[$b]['parts'][0], 'key' => $k];
                if ($op === '+') foreach ([0, 1, 2] as $i) { $out[$a]['box']['lo'][$i] = min($out[$a]['box']['lo'][$i], $out[$b]['box']['lo'][$i]); $out[$a]['box']['hi'][$i] = max($out[$a]['box']['hi'][$i], $out[$b]['box']['hi'][$i]); }
                unset($out[$b]);
                continue;
            }
            if ($k[0] === 'M') {
                $src = (string)($pos[0] ?? ''); $kind = (string)($pos[1] ?? 'grid');
                if (!isset($out[$src]) && !isset($cuts[$src])) { $out[$k] = ['key' => $k, 'error' => (string)($this->w['bad'] ?? '') . ' ' . $src, 'parts' => []]; continue; }
                $copies = [];
                if ($kind === 'circ') {
                    $n = max(2, (int)($kv['n'] ?? 4)); $axis = ['x' => 0, 'y' => 1, 'z' => 2][$kv['axis'] ?? 'y'] ?? 1;
                    $c = [(float)($kv['cx'] ?? 0), (float)($kv['cy'] ?? 0), (float)($kv['cz'] ?? 0)];
                    for ($i = 1; $i < $n; $i++) { $deg = [0, 0, 0]; $deg[$axis] = 360.0 * $i / $n; $R = $this->matrix($deg);
                        $T = [$c[0] - ($R[0][0] * $c[0] + $R[0][1] * $c[1] + $R[0][2] * $c[2]), $c[1] - ($R[1][0] * $c[0] + $R[1][1] * $c[1] + $R[1][2] * $c[2]), $c[2] - ($R[2][0] * $c[0] + $R[2][1] * $c[1] + $R[2][2] * $c[2])];
                        $copies[] = [$R, $T]; }
                } else {
                    $I = [[1, 0, 0], [0, 1, 0], [0, 0, 1]];
                    for ($i = 0; $i < max(1, (int)($kv['nx'] ?? 1)); $i++) for ($j = 0; $j < max(1, (int)($kv['nz'] ?? 1)); $j++) for ($q = 0; $q < max(1, (int)($kv['ny'] ?? 1)); $q++)
                        if ($i + $j + $q > 0) $copies[] = [$I, [$i * (float)($kv['dx'] ?? 0), $q * (float)($kv['dy'] ?? 0), $j * (float)($kv['dz'] ?? 0)]];
                }
                // Массив выреза (ряд отверстий) — копии инструмента у той же цели; массив тела — новые тела.
                foreach ($copies as $ci => [$R, $T]) {
                    if (isset($cuts[$src])) { [$tgt, $tool] = $cuts[$src];
                        if (isset($out[$tgt])) $out[$tgt]['parts'][0]['ops'][] = ['op' => 'subtract', 'tool' => $this->xform($tool, $R, $T, $k . '#' . ($ci + 1))['parts'][0], 'key' => $k . '#' . ($ci + 1)]; }
                    else $out[$k . '#' . ($ci + 1)] = $this->xform($out[$src], $R, $T, $k . '#' . ($ci + 1));
                }
                continue;
            }
            $o = $k[0] === 'I' ? $this->instance($k, $line, $comp, $chk, $state)
                : (in_array($k[0], ['E', 'V', 'N', 'L'], true) ? $this->object($k, $line, $comp, $chk, $state) : $this->object($k, $line, $comp, $chk, $state));
            $out[$k] = $o; $last = $k;
        }
        return $out;
    }

    /** Копия тела (массив): поворот R и перенос T для каждого тела и его инструментов, коробка — по углам. */
    private function xform(array $o, array $R, array $T, string $key): array
    {
        $tp = function (array $p) use (&$tp, $R, $T, $key): array {
            if (isset($p['origin'])) $p['origin'] = $this->apply($R, $p['origin'], $T);
            $p['rot'] = $this->euler($this->mul($R, $this->matrix($p['rot'] ?? [0, 0, 0])));
            $p['pos'] = $this->apply($R, $p['pos'], $T);
            $p['part'] = $key . '.' . preg_replace('/^[^.]+\./', '', (string)$p['part']);
            foreach ($p['ops'] ?? [] as $i => $op) $p['ops'][$i]['tool'] = $tp($op['tool']);
            return $p;
        };
        $o['parts'] = array_map($tp, $o['parts']); $o['key'] = $key;
        $lo = [INF, INF, INF]; $hi = [-INF, -INF, -INF]; $b = $o['box'];
        foreach ([$b['lo'][0], $b['hi'][0]] as $x) foreach ([$b['lo'][1], $b['hi'][1]] as $y) foreach ([$b['lo'][2], $b['hi'][2]] as $z) {
            $q = $this->apply($R, [$x, $y, $z], $T); for ($i = 0; $i < 3; $i++) { $lo[$i] = min($lo[$i], $q[$i]); $hi[$i] = max($hi[$i], $q[$i]); }
        }
        $o['box'] = ['lo' => $lo, 'hi' => $hi];
        return $o;
    }
}
