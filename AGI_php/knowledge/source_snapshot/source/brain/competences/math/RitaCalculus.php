<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaEquation.php';

/**
 * Анализ (Rita/docs/38-EQUATIONS.md, раздел «Анализ»; D-239l): производная, первообразная и определённый интеграл,
 * предел, исследование функции — на тех же сущностях, что уравнения (дерево выражения, точное число, многочлен).
 * Каждый ответ проверяется независимо, иначе — честное «не умею»:
 *   производная   — правила (сумма, произведение, частное, степень, сложная функция, таблица) → упрощение →
 *                   сверка с разностным отношением в нескольких точках;
 *   первообразная — линейность, многочлен, таблица от линейного аргумента u = a·x + b → проверка: производная
 *                   первообразной равна подынтегральной; интеграл от a до b — Ньютон — Лейбниц, сверка с Симпсоном;
 *   предел        — подстановка (с проверкой непрерывности), 0/0 и ∞/∞ — правило Лопиталя, многочлены на
 *                   бесконечности — по степеням; бесконечный — по знаку слева и справа; сверка значениями рядом;
 *   исследование  — знак производной: возрастание, убывание, экстремумы; наибольшее и наименьшее на отрезке.
 */
final class RitaCalculus
{
    private RitaEquation $E;
    /** @var list<string> */
    private array $steps = [];
    private string $var = 'x';

    public function __construct(private RitaMemory $mem, private ?RitaTrace $trace = null)
    {
        $this->E = new RitaEquation($mem, $trace);
    }

    // ── Вход: что спросили ──────────────────────────────────────────────────────────────────────────────────────

    /** Задача анализа в тексте → {ok, kind, answer, steps} или null (не анализ). */
    public function solve(string $text): ?array
    {
        $t = str_replace(['→', '−', '–', '∞'], ['->', '-', '-', 'inf'], $text);
        $low = mb_strtolower($t);
        $this->steps = [];
        try {
            // Слова — с начала слова: «распределили» — не «предел».
            if (preg_match('/(?<!\p{L})производн|\)\s*\'|^\s*\(.+\)\'/u', $low)) return $this->askDerivative($t);
            if (preg_match('/(?<!\p{L})(интеграл|первообразн)|∫/u', $low)) return $this->askIntegral($t);
            if (preg_match('/(?<!\p{L})предел|(?<![a-z])lim(?![a-z])/u', $low)) return $this->askLimit($t);
            if (preg_match('/(?<!\p{L})(возраста|убыва|экстремум|наибольш|наименьш|исследу|монотон)/u', $low) && preg_match('/[a-z]/', $low)) return $this->askStudy($t);
        } catch (Throwable $e) {
            return ['ok' => false, 'kind' => 'calculus', 'answer' => 'Такую задачу анализа я пока не умею решать: ' . RitaEquation::why($e->getMessage()) . '.', 'steps' => $this->steps];
        }
        return null;
    }

    /** Формула из текста: самый длинный отрезок латиницы, чисел и знаков. */
    private function formula(string $t, string $cut = ''): ?string
    {
        if ($cut !== '') $t = preg_replace($cut, ' ', $t) ?? $t;
        $t = preg_replace('/(?<!\p{L})[хХ](?=[^\p{L}]|$)/u', 'x', $t);
        $t = str_replace(['²', '³', '√', 'π', '·', '×'], ['^2', '^3', 'sqrt', 'pi', '*', '*'], $t);
        preg_match_all('/[0-9a-zA-Z|()+\-*\/^.,\s]+/u', $t, $m);
        $best = null;
        foreach ($m[0] as $run) {
            $run = trim($run, " \t\n,.");
            if (!preg_match('/[a-zA-Z]/', $run) || preg_match('/^(dx|d[a-z])$/', $run)) continue;
            if ($best === null || strlen($run) > strlen($best)) $best = $run;
        }
        if ($best === null) return null;
        $best = preg_replace('/\s*d[a-z]\s*$/', '', $best);       // «x^2 dx»
        $best = preg_replace('/^\s*(f\s*\(\s*x\s*\)|y)\s*=\s*/', '', $best);
        return preg_replace('/(\d),(\d)/', '$1.$2', $best);
    }

    // ── Производная ─────────────────────────────────────────────────────────────────────────────────────────────

    private function askDerivative(string $t): array
    {
        $src = $this->formula(preg_replace('/\)\s*\'/u', ')', $t), '/производн\p{L}*|функци\p{L}*|найди|вычисли|y\s*=|f\s*\(\s*x\s*\)\s*=/u');
        if ($src === null) throw new RuntimeException('не нашла функции');
        $f = $this->E->parseExpr($src, $this->var);
        $d = $this->derivative($f);
        $txt = $this->tx($d);
        return ['ok' => true, 'kind' => 'derivative', 'answer' => "Ответ: ({$this->tx($f)})' = {$txt}.", 'steps' => $this->steps, 'value' => $d];
    }

    /** Производная с упрощением и сверкой; не сошлось — исключение. */
    public function derivative(array $f): array
    {
        $d = $this->simp($this->D($f));
        if (!$this->checkDerivative($f, $d)) throw new RuntimeException('производная не прошла сверку с разностным отношением');
        $this->steps[] = 'сверка с разностным отношением в нескольких точках — сходится';
        return $d;
    }

    private function D(array $n): array
    {
        $c = fn(array $x) => !$this->E->hasVar($x);
        switch ($n[0]) {
            case 'n': case 'pi': case 'e': case 'p': return ['n', [0, 1]];
            case 'v': return ['n', [1, 1]];
            case 'neg': return ['neg', $this->D($n[1])];
            case '+': case '-': $this->rule('производная суммы — сумма производных'); return [$n[0], $this->D($n[1]), $this->D($n[2])];
            case '*':
                if ($c($n[1])) return ['*', $n[1], $this->D($n[2])];
                if ($c($n[2])) return ['*', $this->D($n[1]), $n[2]];
                $this->rule("(u·v)' = u'·v + u·v'");
                return ['+', ['*', $this->D($n[1]), $n[2]], ['*', $n[1], $this->D($n[2])]];
            case '/':
                if ($c($n[2])) return ['/', $this->D($n[1]), $n[2]];
                if ($c($n[1])) { $this->rule("(c/v)' = −c·v'/v²"); return ['neg', ['/', ['*', $n[1], $this->D($n[2])], ['^', $n[2], 2]]]; }
                $this->rule("(u/v)' = (u'·v − u·v')/v²");
                return ['/', ['-', ['*', $this->D($n[1]), $n[2]], ['*', $n[1], $this->D($n[2])]], ['^', $n[2], 2]];
            case '^':
                $this->rule("(uⁿ)' = n·uⁿ⁻¹·u'");
                return $this->chain(['*', ['n', [$n[2], 1]], ['^', $n[1], $n[2] - 1]], $n[1]);
            case 'sqrt': $this->rule("(√u)' = u'/(2√u)"); return ['/', $this->D($n[1]), ['*', ['n', [2, 1]], ['sqrt', $n[1]]]];
            case 'abs': $this->rule("|u|' = u·u'/|u|"); return ['/', ['*', $n[1], $this->D($n[1])], ['abs', $n[1]]];
            case 'exp':
                if ($n[1][0] === 'e') { $this->rule("(eᵘ)' = eᵘ·u'"); return $this->chain($n, $n[2]); }
                $this->rule("(aᵘ)' = aᵘ·ln a·u'");
                return $this->chain(['*', $n, ['log', ['e'], $n[1]]], $n[2]);
            case 'log':
                if ($n[1][0] === 'e') { $this->rule("(ln u)' = u'/u"); return ['/', $this->D($n[2]), $n[2]]; }
                $this->rule("(log_a u)' = u'/(u·ln a)");
                return ['/', $this->D($n[2]), ['*', $n[2], ['log', ['e'], $n[1]]]];
            case 'atrig':
                $u = $n[2]; $one_u2 = ['-', ['n', [1, 1]], ['^', $u, 2]]; $u2_1 = ['+', ['n', [1, 1]], ['^', $u, 2]];
                $this->rule(['arcsin' => "(arcsin u)' = u'/√(1 − u²)", 'arccos' => "(arccos u)' = −u'/√(1 − u²)", 'arctg' => "(arctg u)' = u'/(1 + u²)", 'arcctg' => "(arcctg u)' = −u'/(1 + u²)"][$n[1]]);
                return match ($n[1]) {
                    'arcsin' => ['/', $this->D($u), ['sqrt', $one_u2]],
                    'arccos' => ['neg', ['/', $this->D($u), ['sqrt', $one_u2]]],
                    'arctg' => ['/', $this->D($u), $u2_1],
                    'arcctg' => ['neg', ['/', $this->D($u), $u2_1]],
                };
            case 'trig':
                [$fn, $u] = [$n[1], $n[2]];
                $this->rule(['sin' => "(sin u)' = cos u·u'", 'cos' => "(cos u)' = −sin u·u'", 'tg' => "(tg u)' = u'/cos² u", 'ctg' => "(ctg u)' = −u'/sin² u"][$fn]);
                return match ($fn) {
                    'sin' => $this->chain(['trig', 'cos', $u], $u),
                    'cos' => ['neg', $this->chain(['trig', 'sin', $u], $u)],
                    'tg' => ['/', $this->D($u), ['^', ['trig', 'cos', $u], 2]],
                    'ctg' => ['neg', ['/', $this->D($u), ['^', ['trig', 'sin', $u], 2]]],
                };
        }
        throw new RuntimeException('производная такого выражения пока не по силам');
    }
    /** Сложная функция: внешняя производная · u'. */
    private function chain(array $outer, array $u): array
    {
        $du = $this->D($u);
        if ($du === ['n', [1, 1]]) return $outer;
        $this->rule("производная сложной функции: f(u)' = f'(u)·u'");
        return ['*', $outer, $du];
    }
    private function rule(string $r): void { if (!in_array($r, $this->steps, true)) $this->steps[] = $r; }

    /** Сверка f' с (f(x + h) − f(x − h))/2h в точках, где f определена. */
    private function checkDerivative(array $f, array $d): bool
    {
        $n = 0;
        foreach ([-2.3, -0.7, 0.4, 1.3, 2.9, 4.1, 0.15] as $x) {
            $h = 1e-5 * max(1, abs($x));
            $v = $this->at($f, $x + $h); $w = $this->at($f, $x - $h); $dv = $this->at($d, $x);
            if ($v === null || $w === null || $dv === null) continue;
            $num = ($v - $w) / (2 * $h);
            if (abs($num - $dv) > 1e-4 * max(1, abs($dv), abs($num))) return false;
            $n++;
        }
        return $n >= 2;
    }
    /** Число в точке или null (вне области определения). */
    private function at(array $n, float $x): ?float
    {
        try { $v = $this->E->valueAt($n, RitaEquation::numF($x, ''))['approx']; } catch (Throwable) { return null; }
        return is_finite($v) ? $v : null;
    }
    private function atExact(array $n, array $x): ?array
    {
        try { return $this->E->valueAt($n, $x); } catch (Throwable) { return null; }
    }

    // ── Упрощение ───────────────────────────────────────────────────────────────────────────────────────────────

    /** Свёртка чисел, нули и единицы, многочлен — в обычной записи. */
    public function simp(array $n): array
    {
        if ($n[0] === 'trig' || $n[0] === 'atrig') return [$n[0], $n[1], $this->simp($n[2])];
        foreach ($n as $k => $c) if ($k > 0 && is_array($c) && isset($c[0]) && is_string($c[0]) && !in_array($n[0], ['exp', 'log'], true) || ($k > 0 && in_array($n[0], ['exp', 'log'], true) && $k === 2)) $n[$k] = $this->simp($c);
        if (!$this->E->hasVar($n) && ($v = RitaEquation::constValue($n)) !== null) return ['n', $v];
        if ($this->E->hasVar($n) && ($p = $this->E->polyOf($n)) !== null) return $this->polyTree($p);
        $z = fn(array $x) => $x === ['n', [0, 1]]; $one = fn(array $x) => $x === ['n', [1, 1]];
        switch ($n[0]) {
            case 'neg': if ($n[1][0] === 'neg') return $n[1][1]; if ($n[1][0] === 'n') return ['n', [-$n[1][1][0], $n[1][1][1]]]; break;
            case '+': if ($z($n[1])) return $n[2]; if ($z($n[2])) return $n[1]; if ($n[2][0] === 'neg') return ['-', $n[1], $n[2][1]]; break;
            case '-': if ($z($n[2])) return $n[1]; if ($z($n[1])) return $this->simp(['neg', $n[2]]); if ($n[2][0] === 'neg') return ['+', $n[1], $n[2][1]]; break;
            case '*':
                if ($z($n[1]) || $z($n[2])) return ['n', [0, 1]];
                if ($one($n[1])) return $n[2]; if ($one($n[2])) return $n[1];
                if ($n[2][0] === 'n' && $n[1][0] !== 'n') return $this->simp(['*', $n[2], $n[1]]);   // число вперёд
                if ($n[1][0] === 'n' && $n[2][0] === '*' && $n[2][1][0] === 'n') return $this->simp(['*', ['n', RitaArith::op('*', $n[1][1], $n[2][1][1])], $n[2][2]]);
                if ($n[1][0] === 'n' && $n[1][1][0] < 0) return ['neg', $this->simp(['*', ['n', [-$n[1][1][0], $n[1][1][1]]], $n[2]])];
                if ($n[1][0] === 'neg') return ['neg', $this->simp(['*', $n[1][1], $n[2]])];
                if ($n[2][0] === '/' && $n[2][1] === ['n', [1, 1]]) return $this->simp(['/', $n[1], $n[2][2]]);   // a·(1/b) = a/b
                if ($n[1][0] === '/' && $n[1][1] === ['n', [1, 1]]) return $this->simp(['/', $n[2], $n[1][2]]);
                if ($n[2][0] === 'neg') return ['neg', $this->simp(['*', $n[1], $n[2][1]])];
                break;
            case '/':
                if ($z($n[1])) return ['n', [0, 1]]; if ($one($n[2])) return $n[1];
                if ($n[1][0] === 'neg') return ['neg', $this->simp(['/', $n[1][1], $n[2]])];
                if ($n[2][0] === 'n' && $n[1][0] === '*' && $n[1][1][0] === 'n') return $this->simp(['*', ['n', RitaArith::op('/', $n[1][1][1], $n[2][1])], $n[1][2]]);
                // (c₁·u)/(c₂·v) → (c₁/c₂)·u/v; числитель-многочлен с общим числовым множителем — так же.
                if ($n[2][0] === '*' && $n[2][1][0] === 'n') {
                    $k = $n[2][1][1]; $num = $this->E->polyOf($n[1]);
                    if ($num !== null) { $sc = array_map(fn($c) => RitaArith::op('/', $c, $k), $num); return $this->simp(['/', $this->polyTree($sc), $n[2][2]]); }
                    return $this->simp(['/', ['/', $n[1], ['n', $k]], $n[2][2]]);
                }
                break;
            case '^': if ($n[2] === 1) return $n[1]; if ($n[2] === 0) return ['n', [1, 1]]; break;
        }
        return $n;
    }
    /** Многочлен → дерево по убыванию степеней: 3x^2 − 2x + 1. */
    private function polyTree(array $p): array
    {
        $out = null;
        $order = range(count($p) - 1, 0);
        // «1 − x^2», а не «−x^2 + 1»: старший член отрицательный, свободный — положительный.
        if (count($p) > 1 && end($p)[0] < 0 && $p[0][0] > 0) $order = array_merge([0], range(count($p) - 1, 1));
        foreach ($order as $k) {
            [$a, $b] = $p[$k]; if ($a === 0) continue;
            $xk = $k === 0 ? null : ($k === 1 ? ['v'] : ['^', ['v'], $k]);
            $abs = [abs($a), $b];
            // Дробный коэффициент — «x^3/3», «2x^3/3», а не «1/3x^3».
            $mon = $xk === null ? ['n', $abs] : ($abs === [1, 1] ? $xk : ($b !== 1 ? ['/', $abs[0] === 1 ? $xk : ['*', ['n', [$abs[0], 1]], $xk], ['n', [$b, 1]]] : ['*', ['n', $abs], $xk]));
            $out = $out === null ? ($a < 0 ? ['neg', $mon] : $mon) : [$a < 0 ? '-' : '+', $out, $mon];
        }
        return $out ?? ['n', [0, 1]];
    }
    /** Запись для человека: «3x^2», «2cos(2x)». */
    private function tx(array $n): string
    {
        $s = $this->E->textOf($n);
        // «2·x» → «2x»: только у числа-множителя, не у показателя («x^2·sin(x)» остаётся).
        $s = preg_replace('/(?<![\^\d.,])(\d+)·(?=[a-zA-Zπ(√|])/u', '$1', $s) ?? $s;
        $s = preg_replace('/(?<![\^\w])(\d+\/\d+)·?(?=[a-zA-Z(√])/u', '($1)', $s) ?? $s;   // «(2/3)x·√x»
        $s = preg_replace('/\b(ln|lg)\((\|[^()|]*\|)\)/u', '$1$2', $s) ?? $s;               // «ln|x|»
        return str_replace('-', '−', $s);
    }

    // ── Первообразная и интеграл ────────────────────────────────────────────────────────────────────────────────

    private function askIntegral(string $t): array
    {
        $lim = null;
        // «от 0 до 1», «на отрезке [0; 1]», «∫_0^1».
        if (preg_match('/от\s*(-?[\d.,]+|pi|π)\s*до\s*(-?[\d.,]+|pi|π)/u', $t, $m) || preg_match('/\[\s*(-?[\d.,]+)\s*;\s*(-?[\d.,]+)\s*\]/u', $t, $m)) $lim = [$m[1], $m[2]];
        $clean = preg_replace('/от\s*(-?[\d.,]+|pi|π)\s*до\s*(-?[\d.,]+|pi|π)|\[[^\]]*\]/u', ' ', $t);
        $src = $this->formula($clean, '/интеграл\p{L}*|первообразн\p{L}*|найди|вычисли|определённ\p{L}*|определенн\p{L}*|функци\p{L}*|∫/u');
        if ($src === null) throw new RuntimeException('не нашла подынтегральной функции');
        $f = $this->E->parseExpr($src, $this->var);
        $F = $this->antiderivative($f);
        $ft = $this->tx($f); $Ft = $this->tx($F);
        if ($lim === null) return ['ok' => true, 'kind' => 'integral', 'answer' => "Ответ: ∫ {$ft} dx = {$Ft} + C.", 'steps' => $this->steps, 'value' => $F];
        [$a, $b] = array_map(fn($x) => $this->E->parseExpr(str_replace(['π', ','], ['pi', '.'], $x)), $lim);
        $va = RitaEquation::numQ([0, 1]); $vb = $va;
        $va = $this->E->valueAt($a, $va); $vb = $this->E->valueAt($b, $vb);
        // Подынтегральная на отрезке определена и ограничена — иначе интеграл несобственный.
        for ($i = 0; $i <= 200; $i++) { $x = $va['approx'] + ($vb['approx'] - $va['approx']) * $i / 200; $y = $this->at($f, $x); if ($y === null || abs($y) > 1e12) throw new RuntimeException('на отрезке подынтегральная функция не определена или не ограничена — интеграл несобственный'); }
        $Fb = $this->atExact($F, $vb); $Fa = $this->atExact($F, $va);
        if ($Fb === null || $Fa === null) throw new RuntimeException('первообразная не определена на концах отрезка');
        $Fa = self::snap($Fa); $Fb = self::snap($Fb);
        $I = $Fa['exact'] === [0, 1] ? $Fb : RitaEquation::numOp($Fb, '-', $Fa);
        $simpson = $this->simpson($f, $va['approx'], $vb['approx']);
        if (abs($simpson - $I['approx']) > 1e-6 * max(1, abs($I['approx']))) throw new RuntimeException('формула Ньютона — Лейбница не сошлась с численным интегралом');
        $this->steps[] = "формула Ньютона — Лейбница: F({$vb['text']}) − F({$va['text']}) = " . $this->num($Fb) . ' − ' . $this->num($Fa);
        $this->steps[] = 'сверка с численным интегралом (метод Симпсона) — сходится';
        $val = $this->num($I);
        return ['ok' => true, 'kind' => 'integral', 'answer' => "Ответ: ∫ от {$va['text']} до {$vb['text']} {$ft} dx = {$val}.", 'steps' => $this->steps, 'value' => $I];
    }
    /** Значение, которое на деле простая дробь (cos π − cos 0 = −2), — точно. */
    private static function snap(array $v): array
    {
        if ($v['exact'] !== null || !is_finite($v['approx'])) return $v;
        for ($d = 1; $d <= 12; $d++) { $r = round($v['approx'] * $d); if (abs($v['approx'] * $d - $r) < 1e-10 * max(1, abs($r))) return RitaEquation::numQ(RitaArith::reduce((int)$r, $d)); }
        return $v;
    }
    private function num(array $v): string
    {
        $v = self::snap($v);
        $t = str_replace('-', '−', $v['text']);
        if ($v['exact'] !== null) return $t;
        $a = RitaEquation::approx($v['approx']);
        return $t === $a ? '≈ ' . $a : $t . ' ≈ ' . $a;
    }
    private function simpson(array $f, float $a, float $b): float
    {
        $n = 2000; $h = ($b - $a) / $n; $s = 0.0;
        for ($i = 0; $i <= $n; $i++) { $y = $this->at($f, $a + $i * $h) ?? 0.0; $s += $y * ($i === 0 || $i === $n ? 1 : ($i % 2 ? 4 : 2)); }
        return $s * $h / 3;
    }

    /** Первообразная с проверкой: производная её равна подынтегральной. */
    public function antiderivative(array $f): array
    {
        $F = $this->I($f);
        if ($F === null) throw new RuntimeException('первообразная такой функции пока не по силам');
        $F = $this->simp($F);
        $keep = $this->steps;
        $dF = $this->simp($this->D($F));
        $this->steps = $keep;
        $n = 0;
        foreach ([-2.3, -0.7, 0.4, 1.3, 2.9, 4.1, 0.15] as $x) {
            $a = $this->at($dF, $x); $b = $this->at($f, $x);
            if ($a === null || $b === null) continue;
            if (abs($a - $b) > 1e-9 * max(1, abs($b))) throw new RuntimeException('проверка первообразной не сошлась');
            $n++;
        }
        if ($n < 2) throw new RuntimeException('проверить первообразную не на чем');
        $this->steps[] = 'проверка: производная первообразной равна подынтегральной функции';
        return $F;
    }
    private function I(array $n): ?array
    {
        $c = fn(array $x) => !$this->E->hasVar($x);
        if ($c($n)) { $this->rule('∫ c dx = c·x'); return ['*', $n, ['v']]; }
        if (($p = $this->E->polyOf($n)) !== null) {
            $this->rule('∫ xⁿ dx = xⁿ⁺¹/(n + 1)');
            $q = [[0, 1]]; foreach ($p as $k => $a) $q[$k + 1] = RitaArith::op('/', $a, [$k + 1, 1]);
            return $this->polyTree($q);
        }
        switch ($n[0]) {
            case 'neg': $a = $this->I($n[1]); return $a === null ? null : ['neg', $a];
            case '+': case '-': $this->rule('интеграл суммы — сумма интегралов'); $a = $this->I($n[1]); $b = $this->I($n[2]); return $a === null || $b === null ? null : [$n[0], $a, $b];
            case '*':
                if ($c($n[1])) { $a = $this->I($n[2]); return $a === null ? null : ['*', $n[1], $a]; }
                if ($c($n[2])) { $a = $this->I($n[1]); return $a === null ? null : ['*', $n[2], $a]; }
                return null;
            case '/':
                if ($c($n[2])) { $a = $this->I($n[1]); return $a === null ? null : ['/', $a, $n[2]]; }
                if ($c($n[1])) {
                    $u = $n[2];
                    if (($ab = $this->lin($u)) !== null) { $this->rule('∫ du/u = ln|u|'); return $this->over(['*', $n[1], ['log', ['e'], ['abs', $u]]], $ab); }
                    if ($u[0] === '^' && ($ab = $this->lin($u[1])) !== null) return $this->powLin($u[1], -$u[2], $ab, $n[1]);
                    if ($u[0] === 'sqrt' && ($ab = $this->lin($u[1])) !== null) { $this->rule('∫ du/√u = 2√u'); return $this->over(['*', ['*', ['n', [2, 1]], $n[1]], ['sqrt', $u[1]]], $ab); }
                    if ($u[0] === '^' && $u[2] === 2 && $u[1][0] === 'trig' && ($ab = $this->lin($u[1][2])) !== null) {
                        if ($u[1][1] === 'cos') { $this->rule('∫ du/cos² u = tg u'); return $this->over(['*', $n[1], ['trig', 'tg', $u[1][2]]], $ab); }
                        if ($u[1][1] === 'sin') { $this->rule('∫ du/sin² u = −ctg u'); return $this->over(['neg', ['*', $n[1], ['trig', 'ctg', $u[1][2]]]], $ab); }
                    }
                }
                return null;
            case '^': return ($ab = $this->lin($n[1])) !== null ? $this->powLin($n[1], $n[2], $ab, ['n', [1, 1]]) : null;
            case 'sqrt':
                if (($ab = $this->lin($n[1])) === null) return null;
                $this->rule('∫ √u du = (2/3)·u·√u');
                return $this->over(['*', ['n', [2, 3]], ['*', $n[1], ['sqrt', $n[1]]]], $ab);
            case 'exp':
                if (($ab = $this->lin($n[2])) === null) return null;
                if ($n[1][0] === 'e') { $this->rule('∫ eᵘ du = eᵘ'); return $this->over($n, $ab); }
                $this->rule('∫ aᵘ du = aᵘ/ln a');
                return $this->over(['/', $n, ['log', ['e'], $n[1]]], $ab);
            case 'trig':
                if (($ab = $this->lin($n[2])) === null) return null;
                $u = $n[2];
                return match ($n[1]) {
                    'sin' => (function () use ($u, $ab) { $this->rule('∫ sin u du = −cos u'); return $this->over(['neg', ['trig', 'cos', $u]], $ab); })(),
                    'cos' => (function () use ($u, $ab) { $this->rule('∫ cos u du = sin u'); return $this->over(['trig', 'sin', $u], $ab); })(),
                    default => null,
                };
            case 'log':
                // ∫ ln x dx = x·ln x − x (только от x).
                if ($n[2] === ['v']) { $this->rule('∫ ln x dx = x·ln x − x (по частям)'); $l = ['*', ['v'], $n]; $r = ['-', $l, ['v']]; return $n[1][0] === 'e' ? $r : ['/', ['-', ['*', ['v'], ['log', ['e'], ['v']]], ['v']], ['log', ['e'], $n[1]]]; }
                return null;
        }
        return null;
    }
    /** u = a·x + b → [a, b] (a ≠ 0) или null. */
    private function lin(array $u): ?array
    {
        $p = $this->E->polyOf($u);
        if ($p === null || count($p) !== 2 || $p[1][0] === 0) return null;
        return [$p[1], $p[0]];
    }
    /** Делить на a — множитель от линейной замены. */
    private function over(array $F, array $ab): array
    {
        if ($ab[0] !== [1, 1]) $this->rule('линейная замена u = a·x + b: делю на a');
        return $ab[0] === [1, 1] ? $F : ['/', $F, ['n', $ab[0]]];
    }
    private function powLin(array $u, int $k, array $ab, array $c): array
    {
        if ($k === -1) { $this->rule('∫ du/u = ln|u|'); return $this->over(['*', $c, ['log', ['e'], ['abs', $u]]], $ab); }
        $this->rule('∫ uⁿ du = uⁿ⁺¹/(n + 1)');
        return $this->over(['*', ['*', $c, ['n', [1, $k + 1]]], ['^', $u, $k + 1]], $ab);
    }

    // ── Предел ──────────────────────────────────────────────────────────────────────────────────────────────────

    private function askLimit(string $t): array
    {
        // «при x -> 1», «x стремится к 0», «lim x->inf».
        if (!preg_match('/([a-z])\s*(?:->|стремится\s+к|→)\s*(-?\s*inf|\+?\s*inf|-?[\d.,]+|pi|бесконечност\p{L}*|минус\s+бесконечност\p{L}*)/u', $t, $m)) throw new RuntimeException('не нашла, к чему стремится переменная');
        $this->var = $m[1];
        $to = str_replace(' ', '', $m[2]);
        $inf = str_contains($to, 'inf') || str_contains($to, 'бесконечн') ? (str_starts_with($to, '-') || str_starts_with($to, 'минус') ? -1 : 1) : 0;
        $rest = str_replace($m[0], ' ', $t);
        $src = $this->formula($rest, '/предел\p{L}*|lim|найди|вычисли|функци\p{L}*|при/u');
        if ($src === null) throw new RuntimeException('не нашла функции под пределом');
        $f = $this->E->parseExpr($src, $this->var);
        $L = $inf !== 0 ? $this->limitInf($f, $inf) : $this->limitAt($f, $this->E->valueAt($this->E->parseExpr(str_replace(',', '.', $to)), RitaEquation::numQ([0, 1])));
        $toText = $inf === 0 ? str_replace('-', '−', $to) : ($inf > 0 ? '+∞' : '−∞');
        return ['ok' => true, 'kind' => 'limit', 'answer' => "Ответ: lim при {$this->var} → {$toText} ({$this->tx($f)}) = {$L}.", 'steps' => $this->steps];
    }

    /** Предел в точке: подстановка, 0/0 — Лопиталь, c/0 — бесконечность по знаку. → текст значения. */
    private function limitAt(array $f, array $a, int $depth = 0): string
    {
        if ($depth > 5) throw new RuntimeException('правило Лопиталя не помогло за пять шагов');
        $v = $this->atExact($f, $a);
        if ($v !== null && is_finite($v['approx'])) {
            // Непрерывность: значения рядом сходятся к значению в точке.
            $l = $this->at($f, $a['approx'] - 1e-7); $r = $this->at($f, $a['approx'] + 1e-7);
            if ($l !== null && $r !== null && abs($l - $v['approx']) < 1e-4 * max(1, abs($v['approx'])) && abs($r - $v['approx']) < 1e-4 * max(1, abs($v['approx']))) {
                $this->steps[] = 'функция непрерывна в точке — подставляю: ' . $this->num($v);
                return $this->num($v);
            }
        }
        // 0·∞ — дробью: u·v = u / (1/v) (x·ln x → ln x / (1/x)).
        if ($f[0] === '*') {
            $this->steps[] = 'неопределённость вида 0·∞ — записываю дробью';
            foreach ([[$f[2], $f[1]], [$f[1], $f[2]]] as [$u, $v]) {
                try { return $this->limitAt(['/', $u, $this->simp(['/', ['n', [1, 1]], $v])], $a, $depth + 1); } catch (Throwable) {}
            }
        }
        if ($f[0] !== '/') throw new RuntimeException('неопределённость не вида дроби — пока не умею');
        $N = $this->atExact($f[1], $a); $Dn = $this->atExact($f[2], $a);
        // ∞/∞ у точки (ln x / (1/x) при x → 0): оба растут по модулю — тоже правило Лопиталя.
        $big = function (array $n) use ($a) { $y1 = $this->at($n, $a['approx'] + 1e-6); $y2 = $this->at($n, $a['approx'] + 1e-9); $z1 = $this->at($n, $a['approx'] - 1e-6); $z2 = $this->at($n, $a['approx'] - 1e-9);
            return ($y1 !== null && $y2 !== null && abs($y2) > abs($y1) && abs($y2) > 10) || ($z1 !== null && $z2 !== null && abs($z2) > abs($z1) && abs($z2) > 10); };
        if (($N === null || $Dn === null || !is_finite($N['approx']) || !is_finite($Dn['approx'])) && $big($f[1]) && $big($f[2])) {
            $this->steps[] = 'неопределённость ∞/∞ — правило Лопиталя';
            $keep = $this->steps; $g = $this->simpRatio(['/', $this->simp($this->D($f[1])), $this->simp($this->D($f[2]))]); $this->steps = $keep;
            $this->steps[] = 'отношение производных: ' . $this->tx($g);
            return $this->verifyLimit($f, $a['approx'] + 1e-7, $this->limitAt($g, $a, $depth + 1));
        }
        if ($N === null || $Dn === null) throw new RuntimeException('числитель или знаменатель не определены в точке');
        $z = fn(array $x) => abs($x['approx']) < 1e-12;
        if ($z($N) && $z($Dn)) {
            $this->steps[] = 'неопределённость 0/0 — правило Лопиталя: предел отношения производных';
            $keep = $this->steps;
            $g = $this->simpRatio(['/', $this->simp($this->D($f[1])), $this->simp($this->D($f[2]))]);
            $this->steps = $keep;
            $this->steps[] = 'отношение производных: ' . $this->tx($g);
            return $this->verifyLimit($f, $a['approx'], $this->limitAt($g, $a, $depth + 1));
        }
        if ($z($Dn)) {
            $l = $this->at($f, $a['approx'] - 1e-6); $r = $this->at($f, $a['approx'] + 1e-6);
            if ($l === null || $r === null) throw new RuntimeException('функция не определена рядом с точкой');
            $sl = $l > 0 ? '+∞' : '−∞'; $sr = $r > 0 ? '+∞' : '−∞';
            $this->steps[] = 'знаменатель → 0, числитель → ' . $this->num($N) . ': слева ' . $sl . ', справа ' . $sr;
            return $sl === $sr ? $sl : "не существует (слева {$sl}, справа {$sr})";
        }
        throw new RuntimeException('не удалось найти предел');
    }
    /** Предел на бесконечности: многочлены — по старшим степеням; ∞/∞ — Лопиталь. */
    private function limitInf(array $f, int $s, int $depth = 0): string
    {
        if ($depth > 5) throw new RuntimeException('правило Лопиталя не помогло за пять шагов');
        $X = $s * 1e7;
        if (($p = $this->E->polyOf($f)) !== null) {
            $p = array_values($p); while (count($p) > 1 && end($p)[0] === 0) array_pop($p);
            if (count($p) === 1) return $this->num(RitaEquation::numQ($p[0]));
            $deg = count($p) - 1; $lead = end($p);
            $sign = ($lead[0] > 0 ? 1 : -1) * ($deg % 2 === 1 ? $s : 1);
            $this->steps[] = 'многочлен: знак определяет старший член';
            return $sign > 0 ? '+∞' : '−∞';
        }
        if ($f[0] === '/' && ($pn = $this->E->polyOf($f[1])) !== null && ($pd = $this->E->polyOf($f[2])) !== null) {
            $trim = function (array $p) { $p = array_values($p); while (count($p) > 1 && end($p)[0] === 0) array_pop($p); return $p; };
            $pn = $trim($pn); $pd = $trim($pd); $dn = count($pn) - 1; $dd = count($pd) - 1;
            $this->steps[] = "дробь многочленов: степень числителя {$dn}, знаменателя {$dd}";
            if ($dn < $dd) return $this->verifyLimit($f, $X, '0');
            if ($dn === $dd) { $v = RitaEquation::numQ(RitaArith::op('/', end($pn), end($pd))); $this->steps[] = 'равные степени — отношение старших коэффициентов'; return $this->verifyLimit($f, $X, $this->num($v)); }
            $sign = (end($pn)[0] * end($pd)[0] > 0 ? 1 : -1) * (($dn - $dd) % 2 === 1 ? $s : 1);
            return $sign > 0 ? '+∞' : '−∞';
        }
        if ($f[0] === '/') {
            // Число над растущим — 0.
            if (!$this->E->hasVar($f[1]) && $this->grows($f[2], $s)) { $this->steps[] = 'число делится на бесконечно растущее — предел 0'; return $this->verifyLimit($f, $X, '0'); }
            if ($this->grows($f[1], $s) && $this->grows($f[2], $s)) {
                $this->steps[] = 'неопределённость ∞/∞ — правило Лопиталя';
                $keep = $this->steps;
                $g = ['/', $this->simp($this->D($f[1])), $this->simp($this->D($f[2]))];
                $this->steps = $keep;
                $g = $this->simpRatio($g);
                $this->steps[] = 'отношение производных: ' . $this->tx($g);
                return $this->verifyLimit($f, $X, $this->limitInf($g, $s, $depth + 1));
            }
        }
        throw new RuntimeException('такой предел на бесконечности пока не умею');
    }
    /** Отношение после Лопиталя: рациональное выражение — одной дробью с сокращением ((1/x)/(−1/x²) = −x). */
    private function simpRatio(array $g): array
    {
        $r = $this->rat($g);
        if ($r === null) return $this->simp($g);
        [$P, $Q] = $r;
        $G = self::pgcd($P, $Q);
        if (count($G) > 1) { $P = self::pdiv($P, $G); $Q = self::pdiv($Q, $G); }
        // Знаменатель — число: многочлен.
        $Q = self::ptrim($Q);
        if (count($Q) === 1) return $this->simp(['/', $this->polyTree(self::ptrim($P)), ['n', $Q[0]]]);
        return ['/', $this->polyTree(self::ptrim($P)), $this->polyTree($Q)];
    }
    /** Рациональное выражение → [числитель, знаменатель] многочленами или null. */
    private function rat(array $n): ?array
    {
        if (($p = $this->E->polyOf($n)) !== null) return [$p, [[1, 1]]];
        switch ($n[0]) {
            case 'neg': $a = $this->rat($n[1]); return $a === null ? null : [array_map(fn($c) => [-$c[0], $c[1]], $a[0]), $a[1]];
            case '+': case '-':
                $a = $this->rat($n[1]); $b = $this->rat($n[2]); if ($a === null || $b === null) return null;
                $l = self::pmul($a[0], $b[1]); $r = self::pmul($b[0], $a[1]);
                if ($n[0] === '-') $r = array_map(fn($c) => [-$c[0], $c[1]], $r);
                return [self::padd($l, $r), self::pmul($a[1], $b[1])];
            case '*': $a = $this->rat($n[1]); $b = $this->rat($n[2]); return $a === null || $b === null ? null : [self::pmul($a[0], $b[0]), self::pmul($a[1], $b[1])];
            case '/': $a = $this->rat($n[1]); $b = $this->rat($n[2]); return $a === null || $b === null ? null : [self::pmul($a[0], $b[1]), self::pmul($a[1], $b[0])];
            case '^':
                $a = $this->rat($n[1]); if ($a === null || abs($n[2]) > 8) return null;
                $P = [[1, 1]]; $Q = [[1, 1]]; for ($i = 0; $i < abs($n[2]); $i++) { $P = self::pmul($P, $a[0]); $Q = self::pmul($Q, $a[1]); }
                return $n[2] < 0 ? [$Q, $P] : [$P, $Q];
        }
        return null;
    }
    private static function ptrim(array $p): array { $p = array_values($p); while (count($p) > 1 && end($p)[0] === 0) array_pop($p); return $p; }
    private static function padd(array $a, array $b): array { $o = []; for ($k = 0; $k < max(count($a), count($b)); $k++) $o[$k] = RitaArith::op('+', $a[$k] ?? [0, 1], $b[$k] ?? [0, 1]); return self::ptrim($o); }
    private static function pmul(array $a, array $b): array { $o = array_fill(0, count($a) + count($b) - 1, [0, 1]); foreach ($a as $i => $x) foreach ($b as $j => $y) $o[$i + $j] = RitaArith::op('+', $o[$i + $j], RitaArith::op('*', $x, $y)); return self::ptrim($o); }
    private static function pdivmod(array $a, array $b): array
    {
        $a = self::ptrim($a); $b = self::ptrim($b); $q = array_fill(0, max(1, count($a) - count($b) + 1), [0, 1]);
        while (count($a) >= count($b) && !(count($a) === 1 && $a[0][0] === 0)) {
            $k = count($a) - count($b); $c = RitaArith::op('/', end($a), end($b)); $q[$k] = $c;
            foreach ($b as $i => $bi) $a[$i + $k] = RitaArith::op('-', $a[$i + $k], RitaArith::op('*', $c, $bi));
            array_pop($a); if ($a === []) { $a = [[0, 1]]; break; } $a = self::ptrim($a);
            if (count($a) < count($b)) break;
        }
        return [self::ptrim($q), self::ptrim($a)];
    }
    private static function pdiv(array $a, array $b): array { return self::pdivmod($a, $b)[0]; }
    private static function pgcd(array $a, array $b): array
    {
        $a = self::ptrim($a); $b = self::ptrim($b);
        for ($i = 0; $i < 20 && !(count($b) === 1 && $b[0][0] === 0); $i++) { $r = self::pdivmod($a, $b)[1]; $a = $b; $b = $r; }
        return self::ptrim($a);
    }
    /** Растёт ли выражение по модулю к бесконечности при x → s·∞ (по точкам, где оно ещё конечно). */
    private function grows(array $n, int $s): bool
    {
        $ys = [];
        foreach ([10, 30, 100, 1e3, 1e4, 1e6] as $x) { $y = $this->at($n, $s * $x); if ($y !== null) $ys[] = abs($y); }
        if (count($ys) < 3) return false;
        for ($i = 1; $i < count($ys); $i++) if ($ys[$i] <= $ys[$i - 1]) return false;
        return end($ys) > 10;
    }

    /** Конечный предел сверяется значением функции рядом (или далеко). */
    private function verifyLimit(array $f, float $near, string $L): string
    {
        if (str_contains($L, '∞') || str_contains($L, 'не существует')) return $L;
        $target = (float)str_replace(['−', ','], ['-', '.'], preg_replace('/^.*≈\s*/u', '', $L));
        if (!is_numeric(str_replace(['−', ','], ['-', '.'], preg_replace('/^.*≈\s*/u', '', $L)))) {
            // Точная запись (√2, π/4): значение — через разбор.
            try { $target = $this->E->valueAt($this->E->parseExpr(str_replace(['−', ','], ['-', '.'], preg_replace('/\s*≈.*$/u', '', $L))), RitaEquation::numQ([0, 1]))['approx']; } catch (Throwable) { return $L; }
        }
        // Значения при приближении (с каждой стороны) сходятся к ответу: ошибка убывает и в конце мала.
        $tol = max(1, abs($target));
        $series = abs($near) >= 1e6 ? [array_map(fn($k) => ($near > 0 ? 1 : -1) * 10 ** $k, [2, 4, 6, 8])]
            : [array_map(fn($k) => $near + 10 ** -$k, [2, 3, 4, 5, 6]), array_map(fn($k) => $near - 10 ** -$k, [2, 3, 4, 5, 6])];
        $checked = 0;
        foreach ($series as $xs) {
            $errs = []; foreach ($xs as $x) { $y = $this->at($f, $x); if ($y !== null) $errs[] = abs($y - $target); }
            if (count($errs) < 2) continue;
            // У самой точки вычитание близких чисел даёт шум — берётся наименьшая ошибка; сходимость — по первым шагам.
            // Неверный ответ так не проходит: ошибка стремится к |верный − названный| > 0.
            $min = min($errs);
            $down = true; for ($k = 1; $k < min(3, count($errs)); $k++) if ($errs[$k] > $errs[$k - 1] + 1e-12 * $tol) $down = false;
            if (!($min < 1e-6 * $tol || ($down && $min < 1e-3 * $tol))) throw new RuntimeException('предел не подтвердился значениями рядом');
            $checked++;
        }
        if ($checked === 0) throw new RuntimeException('предел нечем проверить: функция не определена рядом');
        $this->steps[] = 'сверка значениями функции рядом — сходится';
        return $L;
    }

    // ── Исследование функции ────────────────────────────────────────────────────────────────────────────────────

    private function askStudy(string $t): array
    {
        $seg = null;
        if (preg_match('/\[\s*(-?[\d.,]+|-?pi)\s*;\s*(-?[\d.,]+|-?pi)\s*\]/u', $t, $m) || preg_match('/отрезк\p{L}*\s+от\s*(-?[\d.,]+)\s*до\s*(-?[\d.,]+)/u', $t, $m)) $seg = [$m[1], $m[2]];
        $clean = preg_replace('/\[[^\]]*\]|отрезк\p{L}*\s+от\s*-?[\d.,]+\s*до\s*-?[\d.,]+/u', ' ', $t);
        $src = $this->formula($clean, '/возраста\p{L}*|убыва\p{L}*|экстремум\p{L}*|наибольш\p{L}*|наименьш\p{L}*|исследу\p{L}*|монотон\p{L}*|промежутк\p{L}*|функци\p{L}*|значени\p{L}*|найди|на\s+отрезке/u');
        if ($src === null) throw new RuntimeException('не нашла функции');
        $f = $this->E->parseExpr($src, $this->var);
        $keep = $this->steps; $d = $this->derivative($f); $this->steps = $keep;
        $this->steps[] = "производная: f'({$this->var}) = " . $this->tx($d);
        if ($seg !== null) return $this->extremaOnSegment($f, $d, $seg);
        $chart = $this->E->signChart($d, $this->var);
        if ($chart === null) throw new RuntimeException("не нашла всех нулей производной");
        $up = RitaEquation::unionOf($chart['parts'], fn($p) => $p['kind'] === 'interval' && $p['sign'] === '+');
        $down = RitaEquation::unionOf($chart['parts'], fn($p) => $p['kind'] === 'interval' && $p['sign'] === '−');
        $this->steps[] = "нули и разрывы производной: " . (implode(', ', array_map(fn($p) => $this->var . ' = ' . str_replace('-', '−', $p['text']), $chart['points'])) ?: 'нет');
        // Экстремум: f определена в точке, знак f' меняется.
        $ext = [];
        $parts = $chart['parts'];
        foreach ($parts as $i => $p) {
            if ($p['kind'] !== 'point') continue;
            $l = $parts[$i - 1]['sign'] ?? null; $r = $parts[$i + 1]['sign'] ?? null;
            $fv = $this->atExact($f, $p['at']);
            if ($fv === null || $l === null || $r === null || $l === $r) continue;
            $ext[] = ($l === '+' ? 'максимум' : 'минимум') . ' в ' . $this->var . ' = ' . str_replace('-', '−', $p['at']['text']) . ', f = ' . $this->num($fv);
        }
        $parts2 = [];
        if ($up !== []) $parts2[] = 'возрастает на ' . implode(', ', $up);
        if ($down !== []) $parts2[] = 'убывает на ' . implode(', ', $down);
        $parts2[] = $ext === [] ? 'экстремумов нет' : implode('; ', $ext);
        return ['ok' => true, 'kind' => 'study', 'answer' => 'Ответ: ' . implode('; ', $parts2) . '.', 'steps' => $this->steps];
    }
    private function extremaOnSegment(array $f, array $d, array $seg): array
    {
        [$a, $b] = array_map(fn($x) => $this->E->valueAt($this->E->parseExpr(str_replace(',', '.', $x)), RitaEquation::numQ([0, 1])), $seg);
        if ($a['approx'] >= $b['approx']) throw new RuntimeException('начало отрезка должно быть меньше конца');
        for ($i = 0; $i <= 400; $i++) { $x = $a['approx'] + ($b['approx'] - $a['approx']) * $i / 400; if ($this->at($f, $x) === null) throw new RuntimeException('функция не определена на всём отрезке'); }
        $chart = $this->E->signChart($d, $this->var);
        if ($chart === null) throw new RuntimeException('не нашла всех нулей производной');
        $cands = [$a, $b];
        foreach ($chart['points'] as $p) if ($p['approx'] > $a['approx'] + 1e-12 && $p['approx'] < $b['approx'] - 1e-12) $cands[] = $p;
        $vals = [];
        foreach ($cands as $c) { $v = $this->atExact($f, $c); if ($v !== null) $vals[] = [$c, $v]; }
        usort($vals, fn($x, $y) => $x[1]['approx'] <=> $y[1]['approx']);
        $this->steps[] = 'значения на концах и в критических точках внутри отрезка: ' . implode('; ', array_map(fn($x) => 'f(' . str_replace('-', '−', $x[0]['text']) . ') = ' . $this->num($x[1]), $vals));
        $min = $vals[0]; $max = end($vals);
        return ['ok' => true, 'kind' => 'study', 'answer' => 'Ответ: наибольшее значение ' . $this->num($max[1]) . ' при ' . $this->var . ' = ' . str_replace('-', '−', $max[0]['text'])
            . '; наименьшее ' . $this->num($min[1]) . ' при ' . $this->var . ' = ' . str_replace('-', '−', $min[0]['text']) . '.', 'steps' => $this->steps];
    }
}
