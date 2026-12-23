<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/perception/RitaPerceive.php';
require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';

require_once __DIR__ . '/equation/RitaEquationParse.php';
require_once __DIR__ . '/equation/RitaEquationNumbers.php';
require_once __DIR__ . '/equation/RitaEquationAlgo.php';
require_once __DIR__ . '/equation/RitaEquationParam.php';
require_once __DIR__ . '/equation/RitaEquationInequality.php';
require_once __DIR__ . '/equation/RitaEquationSystem.php';
require_once __DIR__ . '/equation/RitaEquationTrig.php';

/**
 * Универсальный решатель уравнений (Rita/docs/38-EQUATIONS.md; D-233l): уравнение → распознавание вида → алгоритм из
 * таблицы rita_eq_algo → выполнение действий → проверка подстановкой → ответ с ходом решения. Без модели, за миллисекунды.
 *
 * Сущности (здесь, в коде): выражение с одной переменной (дерево), многочлен — точные дроби c0…cN (индекс — степень),
 * уравнение «L = R» и его вид: poly (обе части — многочлены), abs (модуль), sqrt (корень), rational (переменная в
 * знаменателе), exp (переменная в показателе: 2^x, 4^(x+1)), log (логарифм: log2(x), log_3(x), lg, ln), trig (sin, cos,
 * tg, ctg от линейного аргумента; углы в радианах, π). Корень тригонометрического — серия: x = α + T·n, n ∈ ℤ. Действия (здесь, в коде) — шаги языка алгоритмов:
 *   let NAME = EXPR          — величина по коэффициентам c0…c4 и прежним величинам; sqrt(), abs(); точные дроби;
 *   if A <op> B -> ШАГ       — ветвление (<, <=, =, !=, >=, >);
 *   root EXPR                — корень;  none ТЕКСТ — действительных корней нет;  any ТЕКСТ — подходит любое число;
 *   say ТЕКСТ                — объяснение; {NAME} — значение величины, {eq} — уравнение;
 *   transform ИМЯ            — преобразовать и решить полученное по той же таблице: square (обе части в квадрат),
 *                              abs_split (два случая модуля), clear_denominators (умножить на знаменатели),
 *                              exp_substitute (показательное: t = rˣ — многочлен от t, затем x = log_r t),
 *                              log_unfold (логарифмы одного основания: потенцирование — без логарифмов),
 *                              trig (тригонометрическое: многочлен от одной функции — замена t; sin² ↔ 1 − cos²;
 *                              однородное — деление на cosᵈ, tg; простейшее — серии по таблице углов), factor_x
 *                              (вынести x: корень 0 и уравнение степенью ниже), substitute_square (t = x², затем x = ±√t),
 *                              rational_root (корень среди ±p/q и деление многочлена — степенью ниже; рациональных
 *                              нет — численно), numeric (все действительные корни многочлена любой степени: отрезки
 *                              между корнями производной, деление пополам и уточнение Ньютоном — приближённо);
 *   stop                     — конец алгоритма.
 * Правила (таблица rita_eq_algo, её заполняют исполнители): условие узнавания (`form = poly and deg = 2 and c2 != 0`),
 * шаги, пример, тесты. После любого алгоритма корни проверяются подстановкой в ИСХОДНОЕ уравнение: не сходится —
 * отбрасывается (посторонний корень) — ответ верен, даже если строка таблицы ошиблась; такой случай виден в следе.
 */
final class RitaEquation
{
    use RitaEquationParse;  // Разбор и запись: текст → дерево выражения, многочлен, признаки для узнавания
    use RitaEquationNumbers;  // Точные числа: дроби, p + q·√m, корни, степени, логарифмы, подстановка и невязка
    use RitaEquationAlgo;  // Ход решения по таблице алгоритмов: узнавание, шаги, преобразования, замены, корни многочлена
    use RitaEquationParam;  // Уравнения с параметром: куски прямой параметра и ответ «при каких a»
    use RitaEquationInequality;  // Неравенства: знаки на прямой, область определения, промежутки
    use RitaEquationSystem;  // Системы двух уравнений: подстановка, произведение, исключение степеней
    use RitaEquationTrig;  // Тригонометрические уравнения: многочлен от функции, однородные, серии корней
    private const MAX_DEPTH = 4;
    private string $var = 'x';
    /** Буква параметра (a, p, k…) или null. */
    private ?string $param = null;
    /** Значение второй переменной при проверке системы. */
    private ?array $pval = null;
    private array $algos = [];
    /** @var list<string> ход решения */
    private array $steps = [];
    /** @var list<string> */
    public array $warnings = [];

    public function __construct(private RitaMemory $mem, private ?RitaTrace $trace = null)
    {
        try { $this->algos = $mem->rows("SELECT id, title, recognize, steps FROM rita_eq_algo WHERE status <> 'off' ORDER BY n, id"); } catch (Throwable) { $this->algos = []; }
    }

    /**
     * Решить уравнение из текста. → null (не уравнение) или
     * {ok, roots: list<{exact: ?дробь, approx: float, text}>, none, any, algo, steps: list<string>, ms}
     */
    public function solve(string $text): ?array
    {
        $t0 = microtime(true);
        // Уравнение, которое не разобралось (параметр, незнакомая функция), — не «не уравнение»: честное «не умею» с причиной.
        try { $src = $this->extract($text); }
        catch (Throwable $e) { return ['ok' => false, 'roots' => [], 'none' => false, 'any' => false, 'algo' => null, 'steps' => [], 'error' => $e->getMessage(), 'form' => 'other', 'var' => $this->var, 'ms' => $this->ms($t0)]; }
        if ($src !== null && $this->param !== null) {
            try { return $this->solveParam($src, $text) + ['ms' => $this->ms($t0)]; }
            catch (Throwable $e) { return ['ok' => false, 'roots' => [], 'none' => false, 'any' => false, 'algo' => null, 'steps' => $this->steps, 'error' => $e->getMessage(), 'form' => 'param', 'var' => $this->var, 'ms' => $this->ms($t0)]; }
        }
        if ($src === null) return null;
        return $this->solveSrc($src, $t0);
    }

    /** Решить уравнение L = R по готовым деревьям (анализ: f'(x) = 0 и др.). Тот же ход и та же проверка, что у solve. */
    public function solveTree(array $L, array $R, string $var = 'x'): array
    {
        $this->var = $var; $this->param = null;
        return $this->solveSrc([$L, $R], microtime(true));
    }

    private function solveSrc(array $src, float $t0): array
    {
        try {
            [$L, $R] = $src;
            $this->steps = [];
            $res = $this->solveEq($L, $R, 0);
        } catch (Throwable $e) {
            return ['ok' => false, 'roots' => [], 'none' => false, 'any' => false, 'algo' => null, 'steps' => [], 'error' => $e->getMessage(), 'ms' => $this->ms($t0)];
        }
        if ($res === null) return ['ok' => false, 'roots' => [], 'none' => false, 'any' => false, 'algo' => null, 'steps' => $this->steps, 'error' => 'нет алгоритма для такого уравнения', 'ms' => $this->ms($t0)];
        // Проверка подстановкой в исходное уравнение — для всех корней, каким бы алгоритмом их ни нашли.
        // Невязка: точно ноль или ≤ 1e-9 (приближённый корень — ≤ 1e-7) — корень; > 1e-4 — посторонний; между — сомнение:
        // ответ «корней нет» тогда не даётся (ok = false), чтобы не ошибиться.
        $good = []; $doubt = false;
        foreach ($this->uniq($res['roots']) as $r) {
            $e = $this->residual($src[0], $src[1], $r);
            // Серия: проверка в двух её точках (n = 0 и n = 1).
            if (isset($r['fam']) && $e !== null) { $T = $r['fam']['T'][0] / $r['fam']['T'][1] * M_PI; $e2 = $this->residual($src[0], $src[1], self::f($r['approx'] + $T, '')); $e = $e2 === null ? null : max($e, $e2); }
            if ($e !== null && $e <= ($r['exact'] === null ? 1e-7 : 1e-9)) $good[] = $r;
            elseif ($e !== null && $e <= 1e-4) { $doubt = true; $this->steps[] = 'проверка: ' . $this->var . ' = ' . $r['text'] . ' — точность недостаточна'; $this->warnings[] = "сомнительный корень {$r['text']} ({$res['algo']})"; }
            else { $this->steps[] = 'проверка: ' . $this->var . ' = ' . $r['text'] . ' — не подходит (посторонний корень)'; $this->warnings[] = "посторонний корень {$r['text']} ({$res['algo']})"; }
        }
        // Многочлен: набор корней сверяется с полным численным поиском — строка таблицы не может потерять корень или
        // сказать «корней нет», когда они есть. Расхождение — ответ численным поиском, предупреждение для приёмки.
        $f0 = $this->features($src[0], $src[1]);
        if (isset($f0['p']) && count($f0['p']) > 1 && !$res['any']) {
            $xs = self::realRoots(array_map(fn($c) => $c[0] / $c[1], $f0['p']));
            usort($good, fn($a, $b) => $a['approx'] <=> $b['approx']);
            $same = count($xs) === count($good);
            foreach ($good as $k => $g) $same = $same && abs($g['approx'] - $xs[$k]) <= 1e-6 * max(1, abs($xs[$k]));
            if (!$same) {
                $this->warnings[] = "неполный ответ алгоритма {$res['algo']}: корни " . (implode(', ', array_map(fn($g) => $g['text'], $good)) ?: 'нет') . ', на деле ' . (implode(', ', array_map(fn($x) => self::approxText($x), $xs)) ?: 'нет');
                $this->steps[] = 'сверка: у многочлена корни ' . (implode(', ', array_map(fn($x) => self::approxText($x), $xs)) ?: 'отсутствуют') . ' — ответ по ним';
                $good = array_map(fn($e) => $e[2], $this->transform('numeric', $src[0], $src[1], $f0));
                $res['none'] = $good === [];
                $doubt = false;
            }
        }
        if ($doubt && $good === []) return ['ok' => false, 'roots' => [], 'none' => false, 'any' => false, 'algo' => $res['algo'], 'steps' => $this->steps, 'error' => 'точность проверки недостаточна', 'ms' => $this->ms($t0)];
        usort($good, fn($a, $b) => $a['approx'] <=> $b['approx']);
        $ok = $res['any'] || $res['none'] || $good !== [] || $res['roots'] !== [];
        if ($good === [] && $res['roots'] !== []) $res['none'] = true;
        $this->trace?->step('think', 'equation.solve@1', ($res['algo'] ?? '—') . ': ' . implode(', ', array_map(fn($r) => $r['text'], $good)));
        return ['ok' => $ok, 'roots' => $good, 'none' => $res['none'] && $good === [], 'any' => $res['any'], 'algo' => $res['algo'], 'steps' => $this->steps, 'var' => $this->var, 'form' => $f0['form'], 'ms' => $this->ms($t0)];
    }

    // ── Для анализа (RitaCalculus, D-239l): те же сущности — дерево выражения, число, многочлен ─────────────────────

    /** Выражение от одной переменной → дерево (тот же разбор, что у уравнений). */
    public function parseExpr(string $s, string $var = 'x'): array
    {
        $t = preg_replace('/(?<!\p{L})[хХ](?=[^\p{L}]|$)/u', 'x', $s);
        $t = str_replace(['−', '–', '×', '·', '÷', '²', '³', '⁴', '√', 'π'], ['-', '-', '*', '*', '/', '^2', '^3', '^4', 'sqrt', 'pi'], $t);
        $t = preg_replace('/корень\s+из/u', 'sqrt', $t);
        $t = preg_replace('/\blog_(\d)/', 'log$1', $t);
        $this->var = $var; $this->param = null;
        return $this->parse($t);
    }
    public function textOf(array $n): string { return $this->show($n); }
    /** Значение в точке: {exact, approx, text}; вне области определения — исключение. */
    public function valueAt(array $n, array $x): array { return $this->evalAt($n, $x); }
    public function polyOf(array $n): ?array { return $this->poly($n); }
    public function hasVar(array $n): bool { return $this->dependsOnVar($n); }
    public static function polyNode(array $p): array { return self::fromPoly(self::trim($p)); }
    public static function numQ(array $f): array { return self::q($f); }
    public static function numF(float $x, string $text): array { return self::f($x, $text); }
    public static function numOp(array $a, string $op, array $b): array { return self::num($a, $op, $b); }
    public static function numSqrt(array $a): array { return self::sqrtN($a); }
    public static function constValue(array $n): ?array { return self::constOf($n); }
    public static function approx(float $x): string { return self::approxText($x); }

    /** Ответ одной строкой: «x = 2, x = 3», «корней нет», «x — любое число». */
    public function answer(array $r): string
    {
        if (isset($r['param']) && $r['ok']) return $r['param']['answer'];
        if (!$r['ok']) return 'такое уравнение я пока не умею решать' . (($why = self::why((string)($r['error'] ?? ''))) !== '' ? ': ' . $why : '');
        if ($r['any']) return "{$r['var']} — любое число";
        if ($r['none'] || $r['roots'] === []) return 'действительных корней нет';
        // Серии: «x = π/6 + 2πn; x = 5π/6 + 2πn, n ∈ ℤ»; пара ±α с одним периодом — «x = ±π/3 + 2πn».
        if (array_filter($r['roots'], fn($x) => isset($x['fam']))) {
            $texts = array_map(fn($x) => $x['text'], $r['roots']); $out = [];
            for ($i = 0; $i < count($texts); $i++) {
                $t = $texts[$i]; $n = $texts[$i + 1] ?? null;
                if ($n !== null && str_starts_with($t, '−') && mb_substr($t, 1) === $n && !str_contains(explode(' + ', $n)[0], 'n')) { $out[] = "{$r['var']} = ±{$n}"; $i++; continue; }
                $out[] = "{$r['var']} = {$t}";
            }
            return implode('; ', $out) . ', n ∈ ℤ';
        }
        // Корни через «;» — в записи дроби запятая («x = 0,5; x = 2»); иррациональный — точно и приближённо.
        return implode('; ', array_map(fn($x) => $x['exact'] !== null ? "{$r['var']} = {$x['text']}"
            : ($x['text'] === self::approxText($x['approx']) ? "{$r['var']} ≈ {$x['text']}" : "{$r['var']} = {$x['text']} ≈ " . self::approxText($x['approx'])), $r['roots']));
    }

    /** Причина отказа словами человека. */
    public static function why(string $e): string
    {
        if (preg_match('/^непонятно: ([a-zA-Z])$/', $e, $m)) return "кроме неизвестного в нём есть буква «{$m[1]}» — уравнения с параметром пока не решаю";
        if (preg_match('/^непонятно: (.+)$/u', $e, $m)) return "не знаю обозначения «{$m[1]}»";
        if (str_starts_with($e, 'нет алгоритма') || str_starts_with($e, 'после преобразования')) return 'для такого вида у меня ещё нет алгоритма';
        if (str_contains($e, ': ')) return preg_replace('/^\w+: /u', '', $e) ?? $e;   // «exp_substitute: разные основания…»
        return $e;
    }

    // ── Числа: точная дробь или иррациональное с приближением ─────────────────────────────────────────────────────

    // ── Разбор выражения ─────────────────────────────────────────────────────────────────────────────────────────

    private array $tk = []; private int $i = 0;

    // ── Многочлен: дерево → коэффициенты (точные дроби) или null ─────────────────────────────────────────────────

    // ── Вид уравнения ───────────────────────────────────────────────────────────────────────────────────────────

    // ── Выполнение алгоритма ────────────────────────────────────────────────────────────────────────────────────

    // ── Уравнения с параметром (D-237l) ─────────────────────────────────────────────────────────────────────────

    // ── Неравенства любого вида и нелинейные системы (D-238l) ───────────────────────────────────────────────────

    // ── Тригонометрия: серии корней ─────────────────────────────────────────────────────────────────────────────

    /** Углы таблицы (в долях π): arcsin и arctg для точных значений. */
    private const ASIN = [[0.0, [0, 1]], [0.5, [1, 6]], [M_SQRT1_2, [1, 4]], [0.8660254037844386, [1, 3]], [1.0, [1, 2]]];
    private const ATAN = [[0.0, [0, 1]], [0.5773502691896258, [1, 6]], [1.0, [1, 4]], [1.7320508075688772, [1, 3]]];

    // ── Проверка подстановкой ───────────────────────────────────────────────────────────────────────────────────

    // ── Выражения и условия языка алгоритмов ────────────────────────────────────────────────────────────────────

    /** Выражение языка алгоритмов над величинами: числа, имена, + − * / ^, скобки, sqrt(), abs(). */
    private array $et = []; private int $ei = 0; private array $ev = [];

}
