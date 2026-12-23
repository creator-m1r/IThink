<?php
declare(strict_types=1);

/**
 * Часть решателя уравнений RitaEquation: Неравенства: знаки на прямой, область определения, промежутки.
 * Методы класса RitaEquation, вынесенные по смыслу целиком; свойства, константы и вход — в RitaEquation.php.
 */
trait RitaEquationInequality
{
    /**
     * Неравенство с одной переменной любого вида, который решатель умеет как уравнение (многочлен, дробь, модуль,
     * корень, показательное, логарифмическое): нули f = L − R (точно и полно) и границы области определения (нули
     * знаменателей, подкоренных выражений, аргументов логарифмов) делят прямую; знак — в середине каждого промежутка,
     * в точках — точно; вне области определения — не решение. → {ok, answer, steps, var} или null (не неравенство).
     */
    public function inequality(string $text): ?array
    {
        $t0 = microtime(true);
        $t = str_replace(['≤', '≥', '=<', '=>'], ['<=', '>=', '<=', '>='], $text);
        if (preg_match_all('/<=|>=|<|>/', $t, $om) !== 1) return null;
        $op = ['<=' => '≤', '>=' => '≥', '<' => '<', '>' => '>'][$om[0][0]];
        $eqText = preg_replace('/<=|>=|<|>/', '=', $t, 1);
        $fail = fn(string $why) => ['ok' => false, 'answer' => 'такое неравенство я пока не умею решать: ' . $why, 'steps' => $this->steps, 'var' => $this->var, 'error' => $why, 'ms' => $this->ms($t0)];
        try { $src = $this->extract($eqText); } catch (Throwable $e) { return $fail(self::why($e->getMessage())); }
        if ($src === null) return null;
        if ($this->param !== null) return $fail('неравенства с параметром пока не решаю');
        [$L, $R] = $src;
        $f = $this->features($L, $R);
        if ($f['form'] === 'trig') return $fail('тригонометрические неравенства пока не решаю');
        // Нули — тем же решателем уравнений, с его проверкой и сверкой полноты.
        $E = new self($this->mem, $this->trace);
        $eq = $E->solve($eqText);
        // Без полного набора нулей знак на промежутках не определить — честный отказ (|x| > x: нули — целый луч).
        if ($eq === null || !$eq['ok']) return $fail(self::why((string)($eq['error'] ?? 'нули левой части не найдены')));
        $this->steps = [$R === ['n', [0, 1]] ? 'неравенство: ' . $this->show($L) . ' ' . $op . ' 0' : 'переношу всё влево: ' . $this->show($L) . ' − (' . $this->show($R) . ') ' . $op . ' 0'];
        $zeros = $eq['ok'] && !$eq['any'] ? $eq['roots'] : [];
        if ($eq['ok'] && $eq['any']) $this->steps[] = 'равенство верно при любом ' . $this->var . ' из области определения';
        elseif ($zeros !== []) $this->steps[] = 'нули левой части: ' . implode(', ', array_map(fn($r) => $this->var . ' = ' . $r['text'], $zeros));
        else $this->steps[] = 'нулей у левой части нет';
        // Границы области определения.
        $edges = [];
        foreach ([$L, $R] as $side) foreach ($this->domainNodes($side) as $dn) foreach ($this->treeRoots($dn) as $r) $edges[] = $r;
        if ($edges !== []) $this->steps[] = 'границы области определения: ' . implode(', ', array_map(fn($r) => $this->var . ' = ' . $r['text'], $this->uniq($edges)));
        $pts = $this->uniq(array_merge($zeros, $edges));
        usort($pts, fn($x, $y) => $x['approx'] <=> $y['approx']);
        $diff = function (array $x) use ($L, $R): ?float {
            try { $l = $this->evalAt($L, $x); $r = $this->evalAt($R, $x); } catch (Throwable) { return null; }
            $d = $l['approx'] - $r['approx'];
            return abs($d) <= 1e-9 * max(1.0, abs($l['approx']), abs($r['approx'])) ? 0.0 : $d;
        };
        $holds = fn(?float $d) => $d !== null && match ($op) { '<' => $d < 0, '>' => $d > 0, '≤' => $d <= 0, '≥' => $d >= 0 };
        $parts = []; $signs = []; $prev = null;
        foreach (array_merge($pts, [null]) as $p) {
            $lo = $prev['approx'] ?? null; $hi = $p['approx'] ?? null;
            $mid = $lo === null && $hi === null ? 0.0 : ($lo === null ? $hi - max(1.0, abs($hi)) : ($hi === null ? $lo + max(1.0, abs($lo)) : ($lo + $hi) / 2));
            $d = $diff(self::f($mid, ''));
            $parts[] = ['kind' => 'interval', 'from' => $prev, 'to' => $p, 'ok' => $holds($d)];
            $signs[] = '(' . ($lo === null ? '−∞' : $prev['text']) . '; ' . ($hi === null ? '+∞' : $p['text']) . '): ' . ($d === null ? 'не определено' : ($d > 0 ? '+' : ($d < 0 ? '−' : '0')));
            if ($p !== null) { $dp = $diff($p); $parts[] = ['kind' => 'point', 'at' => $p, 'ok' => $holds($dp)]; }
            $prev = $p;
        }
        $this->steps[] = 'знак на промежутках: ' . str_replace('-', '−', implode('; ', $signs));
        $this->steps = array_map(fn($x) => str_replace('-', '−', $x), $this->steps);
        $sets = self::unionSets($parts, fn($x) => $x['ok']);
        $answer = $sets === [] ? 'решений нет' : ($sets === ['(−∞; +∞)'] ? $this->var . ' — любое число' : $this->var . ' ∈ ' . implode(' ∪ ', $sets));
        return ['ok' => true, 'answer' => $answer, 'steps' => $this->steps, 'var' => $this->var, 'op' => $op, 'parts' => $parts, 'ms' => $this->ms($t0)];
    }

    /**
     * Знаки выражения на прямой (анализ: возрастание по знаку производной): нули (решателем, полно) и границы области
     * определения делят прямую. → {points, parts: [{kind, from, to | at, sign: + | − | 0 | null}]} или null.
     */
    public function signChart(array $n, string $var = 'x'): ?array
    {
        $this->var = $var; $this->param = null;
        $E = new self($this->mem, $this->trace);
        $eq = $E->solveTree($n, ['n', [0, 1]], $var);
        if (!$eq['ok']) return null;
        $zeros = $eq['any'] ? [] : $eq['roots'];
        if (array_filter($zeros, fn($r) => isset($r['fam']))) return null;
        $edges = []; foreach ($this->domainNodes($n) as $dn) foreach ($this->treeRoots($dn) as $r) $edges[] = $r;
        $pts = $this->uniq(array_merge($zeros, $edges));
        usort($pts, fn($x, $y) => $x['approx'] <=> $y['approx']);
        $sign = function (array $x) use ($n): ?string {
            try { $v = $this->evalAt($n, $x)['approx']; } catch (Throwable) { return null; }
            if (!is_finite($v)) return null;
            return abs($v) < 1e-12 ? '0' : ($v > 0 ? '+' : '−');
        };
        $parts = []; $prev = null;
        foreach (array_merge($pts, [null]) as $p) {
            $lo = $prev['approx'] ?? null; $hi = $p['approx'] ?? null;
            $mid = $lo === null && $hi === null ? 0.0 : ($lo === null ? $hi - max(1.0, abs($hi)) : ($hi === null ? $lo + max(1.0, abs($lo)) : ($lo + $hi) / 2));
            $parts[] = ['kind' => 'interval', 'from' => $prev, 'to' => $p, 'sign' => $sign(self::f($mid, ''))];
            if ($p !== null) $parts[] = ['kind' => 'point', 'at' => $p, 'sign' => $sign($p)];
            $prev = $p;
        }
        return ['points' => $pts, 'parts' => $parts, 'zeros' => $zeros, 'edges' => $this->uniq($edges)];
    }

    /** Промежутки и точки, где $ok(часть) — «(−∞; 1) ∪ [2; 5]». */
    public static function unionOf(array $parts, callable $ok): array { return self::unionSets($parts, $ok); }

    /** Подвыражения, где кончается область определения: знаменатели, подкоренные, аргументы логарифмов. */
    private function domainNodes(array $n): array
    {
        $out = [];
        if ($n[0] === '/' && $this->dependsOnVar($n[2])) $out[] = $n[2];
        if ($n[0] === '^' && is_int($n[2]) && $n[2] < 0 && $this->dependsOnVar($n[1])) $out[] = $n[1];
        if ($n[0] === 'sqrt' && $this->dependsOnVar($n[1])) $out[] = $n[1];
        if ($n[0] === 'log' && $this->dependsOnVar($n[2])) $out[] = $n[2];
        foreach (array_slice($n, 1) as $c) if (is_array($c) && isset($c[0]) && is_string($c[0])) array_push($out, ...$this->domainNodes($c));
        return $out;
    }

    /** Все корни выражения = 0 (проверенные подстановкой; у многочлена — сверка с численным поиском). */
    private function treeRoots(array $n): array
    {
        $keep = $this->steps;
        try { $res = $this->solveEq($n, ['n', [0, 1]], 1); } catch (Throwable) { $res = null; } finally { $this->steps = $keep; }
        if ($res === null) throw new RuntimeException('не нашла границ области определения');
        $roots = array_values(array_filter($this->uniq($res['roots']), function ($r) use ($n) { $e = $this->residual($n, ['n', [0, 1]], $r); return $e !== null && $e <= 1e-7; }));
        if (($p = $this->poly($n)) !== null && count($p) > 1) {
            $xs = self::realRoots(array_map(fn($c) => $c[0] / $c[1], $p));
            if (count($xs) !== count($roots)) $roots = array_map(fn($x) => self::f($x, self::approxText($x)), $xs);
        }
        return $roots;
    }
}
