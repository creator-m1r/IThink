<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once dirname(__DIR__, 2) . '/knowledge/units/RitaQuantity.php';
require_once dirname(__DIR__, 2) . '/knowledge/rules/RitaExpression.php';

/**
 * Детерминирование (Rita/ai-engineer/38 §0.5, f11-1-2, D-485m): внешнее знание о методе (ответ модели, текст источника)
 * → проверяемый расчёт.
 *
 *   1. Формула: из текста берутся равенства (обычная запись, LaTeX \frac \sqrt \cdot, ∛ √ ·, греческие буквы, [τ]),
 *      левая часть — одно обозначение, правая — выражение; переводится в RitaExpression (без eval), неявное умножение
 *      («16M», «π[τ]») расставляется явно.
 *   2. Обозначения: пояснения модели («где M — крутящий момент») и обычные символы (rita_symbol_hint) → ожидаемая
 *      величина (rita_quantity_word) → величина текста той же размерности (RitaQuantity) или проверенная константа
 *      (rita_method_const, допущение называется). Чего нет — вопрос человеку.
 *   3. Размерность — численно: каждая основная величина СИ (kg, m, s, A, K) по очереди масштабируется в 10 раз, по
 *      изменению результата видна его размерность; она сравнивается с искомой (по пояснению левой части или словам
 *      задачи). Не сошлась, а формула — корень/степень выражения: показатель подбирается по размерности (√ → ∛) и
 *      исправление называется; иначе формула отклоняется.
 * Слова, размерности, константы — данные Rita/kb/99-think-determinize.sql; в PHP только порядок.
 */
final class RitaMethodDeterminize
{
    private const BASES = ['kg', 'm', 's', 'A', 'K'];
    private const FUNCS = ['sqrt', 'cbrt', 'sin', 'cos', 'min', 'max', 'abs', 'pi'];
    private RitaQuantity $q;
    private ?array $cfg = null;

    public function __construct(private RitaMemory $mem)
    {
        $this->q = new RitaQuantity($mem);
    }

    /**
     * Детерминировать метод из текста модели для задачи. → {ok, reason?, lhs, expr, formula_src, inputs, params, need,
     * value_si, value, unit, dims_ok, repaired}.
     */
    public function run(string $modelText, string $taskText): array
    {
        $eqs = $this->equations($modelText);
        if ($eqs === []) return ['ok' => false, 'reason' => 'no_formula'];
        $meanings = $this->meanings($modelText);
        $qs = $this->q->extract($taskText);
        $last = ['ok' => false, 'reason' => 'no_binding'];
        // Сначала равенства, чья левая часть — искомая величина задачи («время разгона» → t), затем остальные.
        $want = $this->expect('', '', $taskText);
        usort($eqs, function (array $a, array $b) use ($meanings, $want): int {
            $da = $this->expect($meanings[$a['lhs']] ?? '', $a['lhs'], ''); $db = $this->expect($meanings[$b['lhs']] ?? '', $b['lhs'], '');
            $ma = $want !== null && $da !== null && $da['dims'] == $want['dims']; $mb = $want !== null && $db !== null && $db['dims'] == $want['dims'];
            return (int)$mb <=> (int)$ma;
        });
        $map = [];
        foreach ($eqs as $e) if (!isset($map[$e['lhs']])) $map[$e['lhs']] = $e['rhs'];
        foreach ($eqs as $eq) {
            $eq['rhs'] = $this->chain($eq, $map, $meanings, $qs);
            $r = $this->tryEquation($eq, $meanings, $qs, $taskText);
            if (!empty($r['ok'])) return $r;
            if (($r['reason'] ?? '') !== 'no_binding' || ($last['reason'] ?? '') === 'no_binding') $last = $r;
        }
        return $last;
    }

    /**
     * Цепочка формул ответа: обозначение, которого нет ни среди величин задачи, ни среди констант, но которое само задано
     * другим равенством того же ответа («a = F / m», затем «t = v / a»), подставляется выражением; круг (F = m·a в
     * формуле для a) не подставляется.
     */
    private function chain(array $eq, array $map, array $meanings, array $qs): string
    {
        $rhs = $eq['rhs'];
        for ($round = 0; $round < 4; $round++) {
            $changed = false;
            foreach (RitaExpression::names($rhs) as $sym) {
                if ($sym === $eq['lhs'] || !isset($map[$sym]) || $this->bindable($sym, $meanings, $qs)) continue;
                if (in_array($eq['lhs'], RitaExpression::names($map[$sym]), true)) continue;
                $rhs = (string)preg_replace('/(?<![A-Za-z0-9_])' . preg_quote($sym, '/') . '(?![A-Za-z0-9_])/', '(' . $map[$sym] . ')', $rhs);
                $changed = true;
            }
            if (!$changed) break;
        }
        return $rhs;
    }

    /** Обозначение можно связать с величиной задачи той же размерности или с константой. */
    private function bindable(string $sym, array $meanings, array $qs): bool
    {
        $want = $this->expect($meanings[$sym] ?? '', $sym, '');
        if ($want !== null) foreach ($qs as $x) { $xd = $this->siDims($x['dim']); if ($xd !== null && $xd == $want['dims']) return true; }
        return $this->constant($sym, $meanings[$sym] ?? '') !== null;
    }

    /** Формула для человека: «·», «π», греческие буквы, «∛(…)» и «√(…)» вместо степеней 1/3 и 1/2. */
    public function pretty(string $lhs, string $expr): string
    {
        $e = $expr;
        for ($i = 0; $i < 4 && preg_match('/^\((.*)\)$/s', $e, $m) && self::balanced($m[1]); $i++) $e = $m[1];
        // Вся правая часть — корень: «(X)^(1/3)» → «∛(X)», «(X)^(1/2)» → «√(X)»; лишние скобки внутри снимаются.
        if (preg_match('/^\((.*)\)\^\(1\/([23])\)$/s', $e, $m) && self::balanced($m[1])) {
            $in = $m[1];
            for ($i = 0; $i < 4 && preg_match('/^\((.*)\)$/s', $in, $mm) && self::balanced($mm[1]); $i++) $in = $mm[1];
            $e = ($m[2] === '3' ? '∛' : '√') . '(' . $in . ')';
        }
        $back = array_flip($this->greek());
        $e = (string)preg_replace_callback('/(?<![A-Za-z])([A-Za-z]+)(?![A-Za-z])/', static fn($m) => $m[1] === 'pi' ? 'π' : ($back[$m[1]] ?? $m[1]), $e);
        $l = $back[$lhs] ?? $lhs;
        return $l . ' = ' . str_replace(['*', '/'], ['·', ' / '], $e);
    }

    /** Равенства текста: [{lhs, rhs, src}] — левая часть одно обозначение, правая — выражение с обозначениями. */
    public function equations(string $text): array
    {
        $segs = [];
        if (preg_match_all('/\$\$?(.+?)\$\$?|\\\\\((.+?)\\\\\)|\\\\\[(.+?)\\\\\]/su', $text, $m, PREG_SET_ORDER))
            foreach ($m as $x) $segs[] = trim((string)($x[1] ?: ($x[2] ?? '') ?: ($x[3] ?? '')));
        // Формула посреди фразы: «Толщина стенки: s = p·D / (2·[σ]), где …» — обозначение перед «=» и правая часть до
        // первого русского слова (пояснения и связки в выражение не попадают).
        foreach (preg_split('/\n+/u', preg_replace('/\$[^$]*\$/u', ' ', $text)) ?: [] as $line) {
            if (!preg_match_all('/([A-Za-zΑ-Ωα-ω\[\]_{}]{1,8})\s*(=|≥|≤|≈)\s*([^\p{Cyrillic}]+)/u', $line, $mm, PREG_SET_ORDER)) continue;
            foreach ($mm as $x) $segs[] = trim($x[1] . ' = ' . rtrim(trim($x[3]), ' ,;.:'));
        }
        $out = [];
        foreach ($segs as $src) {
            $norm = $this->normalize($src);
            if (!preg_match('/^\s*([A-Za-z]\w*)\s*(?:=|>=|<=)\s*(.+)$/u', $norm, $mm)) continue;
            $rhs = trim(preg_replace('/\s*(?:=|>=|<=).*$/u', '', $mm[2]));
            $rhs = trim($rhs, " .,;");
            if ($rhs === '' || !preg_match('/[A-Za-z]/', $rhs)) continue;
            try { RitaExpression::validate($rhs, RitaExpression::names($rhs)); } catch (Throwable) { continue; }
            $out[] = ['lhs' => $mm[1], 'rhs' => $rhs, 'src' => trim(preg_replace('/\s+/u', ' ', $src))];
        }
        return $out;
    }

    /** Запись формулы → выражение RitaExpression: LaTeX и знаки → функции и операции, греческие → имена, неявное умножение. */
    public function normalize(string $s): string
    {
        $s = str_replace(['\\left', '\\right', '\\,', '\\;', '\\!', '\\displaystyle'], '', $s);
        $s = str_replace(['≥', '≤', '≈'], ['>=', '<=', '='], $s);
        foreach ($this->greek() as $g => $name) { $s = str_replace([$g, '\\' . $name], ' ' . $name . ' ', $s); }
        $s = str_replace(['\\pi', 'π'], ' pi ', $s);
        $s = str_replace(['\\cdot', '\\times', '·', '×', '∙', '⋅'], '*', $s);
        // \frac{a}{b} и \sqrt[n]{x}, \sqrt{x} — изнутри наружу.
        for ($i = 0; $i < 12; $i++) {
            $prev = $s;
            $s = preg_replace('/\\\\d?frac\s*\{([^{}]*)\}\s*\{([^{}]*)\}/u', '(($1)/($2))', $s);
            $s = preg_replace('/\\\\sqrt\s*\[\s*(\d+)\s*\]\s*\{([^{}]*)\}/u', '(($2)^(1/$1))', $s);
            $s = preg_replace('/\\\\sqrt\s*\{([^{}]*)\}/u', '(($1)^(1/2))', $s);
            if ($s === $prev) break;
        }
        $s = preg_replace('/∛\s*\(/u', 'cbrt(', $s);
        $s = preg_replace('/√\s*\(/u', 'sqrt(', $s);
        $s = preg_replace('/∛\s*([A-Za-z0-9]+)/u', 'cbrt($1)', $s);
        $s = preg_replace('/√\s*([A-Za-z0-9]+)/u', 'sqrt($1)', $s);
        // Индексы и скобки допускаемого значения: M_{кр} → M, [τ] → tau; кириллица в обозначениях не нужна выражению.
        $s = preg_replace('/_\{[^{}]*\}|_[\p{L}\d]+/u', '', $s);
        $s = str_replace(['[', ']', '{', '}'], ['', '', '(', ')'], $s);
        $s = str_replace(['²', '³', '**', ','], ['^2', '^3', '^', '.'], $s);
        $s = preg_replace('/[\p{Cyrillic}]+/u', ' ', $s);
        $s = preg_replace('/[^A-Za-z0-9.+\-*\/^()=<>\s]/u', ' ', $s);
        return $this->implicit($s);
    }

    /** Разбор на лексемы и явное умножение между соседними операндами («16 M», «pi tau», «2 pi n»). */
    private function implicit(string $s): string
    {
        $names = array_merge(self::FUNCS, array_values($this->greek()));
        usort($names, static fn($a, $b) => strlen($b) <=> strlen($a));
        $tok = []; $i = 0; $n = strlen($s);
        while ($i < $n) {
            $c = $s[$i];
            if (ctype_space($c)) { $i++; continue; }
            if (ctype_digit($c) || ($c === '.' && $i + 1 < $n && ctype_digit($s[$i + 1]))) {
                preg_match('/\d*\.?\d+(?:[eE][+-]?\d+)?/A', $s, $m, 0, $i); $tok[] = ['num', $m[0]]; $i += strlen($m[0]); continue;
            }
            if (ctype_alpha($c)) {
                $hit = null;
                foreach ($names as $nm) if (substr_compare($s, $nm, $i, strlen($nm)) === 0) { $hit = $nm; break; }
                if ($hit === null) { preg_match('/[A-Za-z]\d*/A', $s, $m, 0, $i); $hit = $m[0]; }
                $tok[] = [in_array($hit, self::FUNCS, true) && $hit !== 'pi' ? 'fn' : 'id', $hit]; $i += strlen($hit); continue;
            }
            if (in_array($c, ['>', '<'], true) && ($s[$i + 1] ?? '') === '=') { $tok[] = ['op', $c . '=']; $i += 2; continue; }
            $tok[] = [$c === '(' ? 'lp' : ($c === ')' ? 'rp' : 'op'), $c]; $i++;
        }
        $out = ''; $prev = null;
        foreach ($tok as [$t, $v]) {
            if ($prev !== null && in_array($prev, ['num', 'id', 'rp'], true) && in_array($t, ['num', 'id', 'lp', 'fn'], true)) $out .= '*';
            $out .= $v; $prev = $t;
        }
        $out = preg_replace('/cbrt\(/', 'cbrt(', $out);
        // cbrt(x) → (x)^(1/3): RitaExpression знает sqrt, кубический корень — степенью.
        while (($p = strpos($out, 'cbrt(')) !== false) {
            $depth = 0; $j = $p + 4;
            for (; $j < strlen($out); $j++) { if ($out[$j] === '(') $depth++; elseif ($out[$j] === ')') { $depth--; if ($depth === 0) break; } }
            $inner = substr($out, $p + 5, $j - $p - 5);
            $out = substr($out, 0, $p) . '((' . $inner . ')^(1/3))' . substr($out, $j + 1);
        }
        return $out;
    }

    /** Пояснения обозначений: «где d — диаметр вала, M — крутящий момент, [τ] — допускаемое напряжение». */
    public function meanings(string $text): array
    {
        $out = [];
        $where = $this->word('where', 'where');
        $pos = mb_stripos($text, $where);
        $tail = $pos === false ? $text : mb_substr($text, $pos + mb_strlen($where));
        foreach (preg_split('/[,;]\s*|\.\s+|\n+/u', $tail) ?: [] as $part) {
            if (!preg_match('/^\s*\$?\s*([^\s—–-][^—–=]{0,14}?)\s*\$?\s*[—–-]\s*(.{3,120})$/u', $part, $m)) continue;
            $sym = trim($this->normalize($m[1]));
            if (!preg_match('/^[A-Za-z]\w*$/', $sym)) continue;
            $out[$sym] = mb_strtolower(trim($m[2]));
        }
        return $out;
    }

    private function tryEquation(array $eq, array $meanings, array $qs, string $taskText): array
    {
        $lhs = $eq['lhs']; $rhs = $eq['rhs'];
        $target = $this->expect($meanings[$lhs] ?? '', $lhs, $taskText);
        $vars = []; $dims = []; $inputs = []; $params = []; $need = []; $used = [];
        foreach (RitaExpression::names($rhs) as $sym) {
            $desc = $meanings[$sym] ?? '';
            $want = $this->expect($desc, $sym, '');
            $hit = null; $best = -1;
            foreach ($qs as $i => $x) {
                if (isset($used[$i]) || $want === null) continue;
                $xd = $this->siDims($x['dim']);
                if ($xd === null || $xd != $want['dims']) continue;
                $score = $want['stem'] !== '' && str_contains((string)$x['before'], $want['stem']) ? 10 : 0;
                if ($score > $best) { $best = $score; $hit = $i; }
            }
            if ($hit !== null) {
                $used[$hit] = true; $vars[$sym] = (float)$qs[$hit]['si']; $dims[$sym] = $want['dims'];
                $inputs[] = ['sym' => $sym, 'value' => $qs[$hit]['value'], 'unit' => $qs[$hit]['unit'], 'si' => $qs[$hit]['si']];
                continue;
            }
            $c = $this->constant($sym, $desc);
            if ($c !== null) {
                $vars[$sym] = (float)$c['value']; $dims[$sym] = $this->unitDims((string)$c['unit']) ?? [];
                $params[] = ['sym' => $sym, 'value' => (float)$c['value'], 'unit' => (string)$c['unit'], 'note' => (string)$c['note_ru']];
                continue;
            }
            $need[] = ['sym' => $sym, 'unit' => $want['unit'] ?? '', 'words' => $want['stem'] ?? $desc];
        }
        if ($need !== []) return ['ok' => false, 'reason' => 'no_binding', 'lhs' => $lhs, 'need' => $need, 'formula_src' => $eq['src']];
        try { $v0 = RitaExpression::evaluate($rhs, $vars); } catch (Throwable $e) { return ['ok' => false, 'reason' => 'eval', 'formula_src' => $eq['src']]; }
        $repaired = false;
        $got = $this->resultDims($rhs, $vars, $dims);
        $ok = $target === null || $got === null || $got == $target['dims'];
        if (!$ok && $target !== null && ($fix = $this->repair($rhs, $vars, $dims, $target['dims'])) !== null) {
            $rhs = $fix; $repaired = true; $ok = true;
            $v0 = RitaExpression::evaluate($rhs, $vars);
        }
        if (!$ok) return ['ok' => false, 'reason' => 'dims', 'lhs' => $lhs, 'formula_src' => $eq['src'], 'got' => $got, 'want' => $target['dims'] ?? null];
        $shown = $target['shown'] ?? ''; $factor = (float)($target['factor'] ?? 1);
        return ['ok' => true, 'lhs' => $lhs, 'expr' => $rhs, 'formula_src' => $eq['src'], 'formula_ru' => $this->pretty($lhs, $rhs), 'inputs' => $inputs, 'params' => $params, 'need' => [],
            'value_si' => $v0, 'value' => self::round($v0 * $factor), 'unit' => $shown, 'dims_ok' => $target !== null && $got !== null, 'repaired' => $repaired];
    }

    /**
     * Исправить показатель корня по размерности: правая часть — (X)^(1/k) или X; размерность X = target·n → (X)^(1/n).
     */
    private function repair(string $rhs, array $vars, array $dims, array $target): ?string
    {
        $inner = $rhs;
        if (preg_match('/^\((.*)\)$/s', $inner, $m) && self::balanced($m[1])) $inner = $m[1];
        if (preg_match('/^\((.*)\)\^\(1\/\d+\)$/s', $inner, $m) && self::balanced($m[1])) $inner = $m[1];
        $d = $this->resultDims($inner, $vars, $dims);
        if ($d === null) return null;
        foreach ([1, 2, 3, 4] as $n) {
            $scaled = [];
            foreach (self::BASES as $b) $scaled[$b] = ($target[$b] ?? 0) * $n;
            if (self::eqDims($scaled, $d)) return $n === 1 ? '(' . $inner . ')' : '((' . $inner . ')^(1/' . $n . '))';
        }
        return null;
    }

    /** Размерность результата численно: масштаб каждой основной величины в 10 раз → показатель по логарифму. */
    private function resultDims(string $expr, array $vars, array $dims): ?array
    {
        try { $v0 = RitaExpression::evaluate($expr, $vars); } catch (Throwable) { return null; }
        if ($v0 == 0.0) return null;
        $out = [];
        foreach (self::BASES as $b) {
            $vv = $vars;
            foreach ($vars as $k => $x) $vv[$k] = $x * (10 ** ($dims[$k][$b] ?? 0));
            try { $v1 = RitaExpression::evaluate($expr, $vv); } catch (Throwable) { return null; }
            if ($v1 == 0.0 || ($v1 > 0) !== ($v0 > 0)) return null;
            $e = log10(abs($v1 / $v0));
            $out[$b] = round($e * 6) / 6;
        }
        return array_filter($out, static fn($e) => abs($e) > 1e-9);
    }

    /** Ожидаемая величина обозначения: по словам пояснения (или задачи), иначе по обычному символу. */
    private function expect(string $desc, string $sym, string $taskText): ?array
    {
        $words = $this->quantityWords();
        foreach ([$desc, mb_strtolower($taskText)] as $txt) {
            if ($txt === '') continue;
            $bestPos = PHP_INT_MAX; $best = null;
            foreach ($words as $w) { $p = mb_strpos($txt, (string)$w['stem']); if ($p !== false && $p < $bestPos) { $bestPos = $p; $best = $w; } }
            if ($best !== null && ($d = $this->unitDims((string)$best['unit'])) !== null)
                return ['dims' => $d, 'unit' => (string)$best['unit'], 'stem' => (string)$best['stem'], 'shown' => (string)$best['shown'], 'factor' => (float)$best['factor']];
        }
        $hint = $this->mem->value('SELECT unit FROM rita_symbol_hint WHERE sym = ?', [$sym]);
        if ($hint !== null && ($d = $this->unitDims((string)$hint)) !== null) return ['dims' => $d, 'unit' => (string)$hint, 'stem' => '', 'shown' => (string)$hint, 'factor' => 1.0];
        return null;
    }

    /** Константа по обозначению или словам пояснения. */
    private function constant(string $sym, string $desc): ?array
    {
        foreach ($this->mem->rows('SELECT * FROM rita_method_const ORDER BY id') as $c) {
            if (in_array($sym, array_map('trim', explode('|', (string)$c['syms'])), true)) return $c;
        }
        if ($desc === '') return null;
        foreach ($this->mem->rows('SELECT * FROM rita_method_const ORDER BY id') as $c) {
            foreach (array_filter(array_map('trim', explode('|', (string)$c['words']))) as $w) {
                $all = true;
                foreach (explode('+', $w) as $p) if (mb_strpos($desc, trim($p)) === false) { $all = false; break; }
                if ($all) return $c;
            }
        }
        return null;
    }

    /** Размерность записи единицы в основных величинах СИ (через rita_unit_dim по основам RitaQuantity). */
    private function unitDims(string $unit): ?array
    {
        if ($unit === '') return [];
        $direct = $this->mem->value('SELECT dims FROM rita_unit_dim WHERE base = ?', [$unit]);
        if ($direct !== null) return self::parseDims((string)$direct);
        $u = $this->q->unitOf($unit);
        return $u === null ? null : $this->siDims($u['dim']);
    }

    private function siDims(array $baseDims): ?array
    {
        $out = [];
        foreach ($baseDims as $base => $e) {
            $d = $this->mem->value('SELECT dims FROM rita_unit_dim WHERE base = ?', [(string)$base]);
            if ($d === null) return null;
            foreach (self::parseDims((string)$d) as $b => $x) $out[$b] = ($out[$b] ?? 0) + $x * $e;
        }
        return array_filter($out, static fn($e) => abs($e) > 1e-9);
    }

    private static function parseDims(string $s): array
    {
        $out = [];
        foreach (array_filter(array_map('trim', explode(',', $s))) as $p) { [$b, $e] = array_pad(explode('=', $p, 2), 2, '0'); $out[trim($b)] = (float)$e; }
        return array_filter($out, static fn($e) => abs($e) > 1e-9);
    }

    private static function eqDims(array $a, array $b): bool
    {
        foreach (self::BASES as $k) if (abs(($a[$k] ?? 0) - ($b[$k] ?? 0)) > 1e-6) return false;
        return true;
    }

    private static function balanced(string $s): bool
    {
        $d = 0;
        for ($i = 0, $n = strlen($s); $i < $n; $i++) { if ($s[$i] === '(') $d++; elseif ($s[$i] === ')' && --$d < 0) return false; }
        return $d === 0;
    }

    public static function round(float $v, int $digits = 3): float
    {
        if ($v == 0.0) return 0.0;
        return round($v, max(0, $digits - (int)floor(log10(abs($v))) - 1));
    }

    private function quantityWords(): array
    {
        try { return $this->mem->rows('SELECT stem, unit, shown, factor FROM rita_quantity_word'); } catch (Throwable) { return []; }
    }

    private function greek(): array
    {
        $out = [];
        foreach (array_filter(array_map('trim', explode('|', $this->word('greek', '')))) as $pair) {
            [$g, $n] = array_pad(explode('=', $pair, 2), 2, '');
            if ($g !== '' && $n !== '') $out[$g] = $n;
        }
        return $out;
    }

    public function word(string $key, string $fallback): string
    {
        if ($this->cfg === null) {
            $this->cfg = [];
            try { foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.determinize' AND version = 1") as $r) $this->cfg[(string)$r['key_name']] = (string)$r['dir']; }
            catch (Throwable) {}
        }
        return $this->cfg[$key] ?? $fallback;
    }
}
