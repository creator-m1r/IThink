<?php
declare(strict_types=1);

/**
 * Точный математический аппарат (Rita/docs/73-MATH-FORMAL.md): дроби на GMP, многочлены от многих переменных,
 * разбор формулы, дробно-рациональная нормальная форма. Здесь нет приближений: равенство двух форм — доказательство.
 * Функции (sin x, ln x) — атомы; основное тригонометрическое тождество применяется как правило приведения.
 */
final class RitaQ
{
    /** @return array{0:\GMP,1:\GMP} */
    public static function of(int|string|\GMP $n, int|string|\GMP $d = 1): array
    {
        // Основание 10 указано явно: без него gmp_init читает ведущий ноль как восьмеричную запись («017» = 15).
        $n = gmp_init(is_string($n) ? $n : gmp_strval($n), 10); $d = gmp_init(is_string($d) ? $d : gmp_strval($d), 10);
        if (gmp_sign($d) === 0) throw new DivisionByZeroError();
        if (gmp_sign($d) < 0) { $n = gmp_neg($n); $d = gmp_neg($d); }
        $g = gmp_gcd($n, $d);
        return gmp_cmp($g, 1) > 0 ? [gmp_div_q($n, $g), gmp_div_q($d, $g)] : [$n, $d];
    }
    /** Десятичная запись «0,25» или «2.5» — точная дробь. */
    public static function dec(string $s): array
    {
        $s = str_replace(',', '.', $s);
        if (!str_contains($s, '.')) return self::of($s);
        [$a, $b] = explode('.', $s, 2);
        return self::of(($a === '' ? '0' : $a) . $b, gmp_pow(10, strlen($b)));
    }
    public static function add(array $a, array $b): array { return self::of($a[0] * $b[1] + $b[0] * $a[1], $a[1] * $b[1]); }
    public static function sub(array $a, array $b): array { return self::of($a[0] * $b[1] - $b[0] * $a[1], $a[1] * $b[1]); }
    public static function mul(array $a, array $b): array { return self::of($a[0] * $b[0], $a[1] * $b[1]); }
    public static function div(array $a, array $b): array { return self::of($a[0] * $b[1], $a[1] * $b[0]); }
    public static function neg(array $a): array { return [gmp_neg($a[0]), $a[1]]; }
    public static function zero(array $a): bool { return gmp_sign($a[0]) === 0; }
    public static function int(array $a): bool { return gmp_cmp($a[1], 1) === 0; }
    public static function cmp(array $a, array $b): int { return gmp_cmp($a[0] * $b[1], $b[0] * $a[1]); }
    public static function pow(array $a, int $k): array
    {
        if ($k < 0) return self::pow(self::div(self::of(1), $a), -$k);
        return [gmp_pow($a[0], $k), gmp_pow($a[1], $k)];
    }
    public static function float(array $a): float { return gmp_cmp(gmp_abs($a[0]), gmp_pow(10, 300)) > 0 ? INF : (float)gmp_strval($a[0]) / (float)gmp_strval($a[1]); }
    public static function text(array $a): string { return self::int($a) ? gmp_strval($a[0]) : gmp_strval($a[0]) . '/' . gmp_strval($a[1]); }
}

/** Многочлен: одночлен → коэффициент. Одночлен — переменные и атомы со степенями, ключ упорядочен. */
final class RitaPoly
{
    /** @var array<string,array{c:array,m:array<string,int>}> */
    public array $t = [];

    public static function num(array $q): self { $p = new self(); if (!RitaQ::zero($q)) $p->t['1'] = ['c' => $q, 'm' => []]; return $p; }
    public static function atom(string $v): self { $p = new self(); $p->t[$v . '^1'] = ['c' => RitaQ::of(1), 'm' => [$v => 1]]; return $p; }
    private static function key(array $m): string
    {
        ksort($m);
        $k = []; foreach ($m as $v => $e) $k[] = $v . '^' . $e;
        return $k === [] ? '1' : implode('*', $k);
    }
    private function put(array $c, array $m): void
    {
        $k = self::key($m);
        if (isset($this->t[$k])) {
            $s = RitaQ::add($this->t[$k]['c'], $c);
            if (RitaQ::zero($s)) unset($this->t[$k]); else $this->t[$k]['c'] = $s;
        } elseif (!RitaQ::zero($c)) { ksort($m); $this->t[$k] = ['c' => $c, 'm' => $m]; }
    }
    public function add(self $o, int $sign = 1): self
    {
        $r = clone $this;
        foreach ($o->t as $x) $r->put($sign < 0 ? RitaQ::neg($x['c']) : $x['c'], $x['m']);
        return $r;
    }
    public function sub(self $o): self { return $this->add($o, -1); }
    public function mul(self $o): self
    {
        $r = new self();
        foreach ($this->t as $a) foreach ($o->t as $b) {
            $m = $a['m'];
            foreach ($b['m'] as $v => $e) $m[$v] = ($m[$v] ?? 0) + $e;
            $r->put(RitaQ::mul($a['c'], $b['c']), $m);
        }
        return $r;
    }
    public function pow(int $k): self { $r = self::num(RitaQ::of(1)); for ($i = 0; $i < $k; $i++) $r = $r->mul($this); return $r; }
    public function isZero(): bool { return $this->t === []; }
    /** Значение, если многочлен — число. */
    public function constant(): ?array
    {
        if ($this->t === []) return RitaQ::of(0);
        return count($this->t) === 1 && isset($this->t['1']) ? $this->t['1']['c'] : null;
    }
    /** @return list<string> */
    public function vars(): array { $v = []; foreach ($this->t as $x) foreach ($x['m'] as $n => $_) $v[$n] = true; $v = array_keys($v); sort($v); return $v; }
    public function degree(string $v): int { $d = 0; foreach ($this->t as $x) $d = max($d, $x['m'][$v] ?? 0); return $d; }
    /** Подстановка: var → многочлен. */
    public function subst(string $v, self $by): self
    {
        $r = new self();
        foreach ($this->t as $x) {
            $e = $x['m'][$v] ?? 0; $m = $x['m']; unset($m[$v]);
            $one = new self(); $one->put($x['c'], $m);
            $r = $r->add($e === 0 ? $one : $one->mul($by->pow($e)));
        }
        return $r;
    }
    /** Значение при точных значениях всех переменных; null — остались атомы. */
    public function at(array $vals): ?array
    {
        $s = RitaQ::of(0);
        foreach ($this->t as $x) {
            $c = $x['c'];
            foreach ($x['m'] as $v => $e) { if (!isset($vals[$v])) return null; $c = RitaQ::mul($c, RitaQ::pow($vals[$v], $e)); }
            $s = RitaQ::add($s, $c);
        }
        return $s;
    }
    /** Правило приведения: sin(u)^2 → 1 − cos(u)^2 (основное тригонометрическое тождество), до неподвижной точки. */
    public function trigReduced(): self
    {
        $p = $this;
        for ($guard = 0; $guard < 64; $guard++) {
            $hit = null;
            foreach ($p->t as $x) foreach ($x['m'] as $v => $e) if ($e >= 2 && str_starts_with($v, 'sin(')) { $hit = [$x, $v, $e]; break 2; }
            if ($hit === null) return $p;
            [$x, $v, $e] = $hit;
            $rest = $x['m']; unset($rest[$v]);
            if ($e > 2) $rest[$v] = $e - 2;
            $one = new self(); $one->put($x['c'], $rest);
            $old = new self(); $old->put($x['c'], $x['m']);
            $cos = 'cos(' . substr($v, 4);
            $p = $p->sub($old)->add($one->mul(self::num(RitaQ::of(1))->sub(self::atom($cos)->pow(2))));
        }
        return $p;
    }
    /** Запись: x^2 + 2x + 1. */
    public function text(): string
    {
        if ($this->t === []) return '0';
        $terms = $this->t;
        uasort($terms, fn($a, $b) => array_sum($b['m']) <=> array_sum($a['m']) ?: self::key($a['m']) <=> self::key($b['m']));
        $s = '';
        foreach ($terms as $x) {
            $neg = gmp_sign($x['c'][0]) < 0; $c = $neg ? RitaQ::neg($x['c']) : $x['c'];
            $vars = [];
            foreach ($x['m'] as $v => $e) $vars[] = $e === 1 ? $v : $v . '^' . $e;
            $body = implode('·', $vars);
            $one = RitaQ::cmp($c, RitaQ::of(1)) === 0;
            $lit = RitaQ::text($c);
            $mono = $body === '' ? $lit : ($one ? $body : $lit . $body);
            $s .= $s === '' ? ($neg ? '−' : '') . $mono : ($neg ? ' − ' : ' + ') . $mono;
        }
        return $s;
    }
}

/** Разбор формулы и нормальная форма. Дерево: ['n',q] ['v',имя] ['+',a,b] ['-',a,b] ['*',a,b] ['/',a,b] ['^',a,b] ['neg',a] ['f',имя,a]. */
final class RitaExpr
{
    private const FUNCS = ['sin', 'cos', 'tan', 'tg', 'cot', 'ctg', 'sec', 'csc', 'ln', 'log', 'exp', 'sqrt', 'abs'];
    private array $tk = [];
    private int $i = 0;

    public static function normal(string $s): string
    {
        $s = strtr($s, ['²' => '^2', '³' => '^3', '−' => '-', '–' => '-', '·' => '*', '×' => '*', '÷' => '/', '∙' => '*']);
        $s = (string)preg_replace(['/(?<!\p{Cyrillic})[\x{0445}\x{0425}](?!\p{Cyrillic})/u', '/(?<!\p{Cyrillic})[\x{0443}\x{0423}](?!\p{Cyrillic})/u'], ['x', 'y'], $s);
        return trim($s);
    }
    public static function parse(string $s): array
    {
        $p = new self(); $p->tk = self::tokens(self::normal($s));
        if ($p->tk === []) throw new InvalidArgumentException('empty');
        $e = $p->sum();
        if ($p->i < count($p->tk)) throw new InvalidArgumentException('tail');
        return $e;
    }
    private static function tokens(string $s): array
    {
        if (!preg_match_all('/\s*(\d+(?:[.,]\d+)?|[A-Za-z][A-Za-z_]*\d*|[-+*\/^()])/u', $s, $m, PREG_OFFSET_CAPTURE)) return [];
        $len = 0; foreach ($m[0] as $x) $len += strlen($x[0]);
        if ($len !== strlen(rtrim($s))) throw new InvalidArgumentException('alphabet');
        $out = [];
        $all = $m[1];
        foreach ($all as $i => [$t, $at]) {
            // Слитные буквы — произведение переменных: 2ab = 2·a·b; имена функций целиком. Незнакомое имя перед скобкой
            // или длинное слово — не произведение букв, а непонятое: разбор отказывается, а не считает «sum» как s·u·m.
            if (ctype_alpha($t) && strlen($t) > 1 && !in_array(strtolower($t), self::FUNCS, true)) {
                $next = $all[$i + 1][0] ?? '';
                if (strlen($t) > 3 || count(array_unique(str_split($t))) !== strlen($t) || $next === '(') throw new InvalidArgumentException('word');
                foreach (str_split($t) as $c) $out[] = $c;
                continue;
            }
            $out[] = $t;
        }
        return $out;
    }
    private function peek(): ?string { return $this->tk[$this->i] ?? null; }
    private function sum(): array
    {
        $a = $this->prod();
        while (($t = $this->peek()) === '+' || $t === '-') { $this->i++; $a = [$t, $a, $this->prod()]; }
        return $a;
    }
    private function prod(): array
    {
        $a = $this->unary();
        while (true) {
            $t = $this->peek();
            if ($t === '*' || $t === '/') { $this->i++; $a = [$t, $a, $this->unary()]; continue; }
            // Неявное умножение: 2x, n(n+1), (a+b)(a-b).
            if ($t !== null && ($t === '(' || preg_match('/^[\dA-Za-z]/', $t))) { $a = ['*', $a, $this->power()]; continue; }
            return $a;
        }
    }
    private function unary(): array
    {
        if ($this->peek() === '-') { $this->i++; return ['neg', $this->unary()]; }
        if ($this->peek() === '+') { $this->i++; return $this->unary(); }
        return $this->power();
    }
    private function power(): array
    {
        $a = $this->atom();
        if ($this->peek() === '^') { $this->i++; return ['^', $a, $this->unary()]; }
        return $a;
    }
    private function atom(): array
    {
        $t = $this->peek();
        if ($t === null) throw new InvalidArgumentException('end');
        $this->i++;
        if ($t === '(') { $e = $this->sum(); if ($this->peek() !== ')') throw new InvalidArgumentException('paren'); $this->i++; return $e; }
        if (preg_match('/^\d/', $t)) return ['n', RitaQ::dec($t)];
        if (ctype_alpha($t[0])) {
            $low = strtolower($t);
            if (in_array($low, self::FUNCS, true)) {
                // sin^2(x) — степень функции.
                $pw = null;
                if ($this->peek() === '^') { $this->i++; $pw = $this->atom(); }
                $arg = $this->peek() === '(' ? $this->atom() : $this->power();
                $f = ['f', ['tg' => 'tan', 'ctg' => 'cot'][$low] ?? $low, $arg];
                return $pw === null ? $f : ['^', $f, $pw];
            }
            if (preg_match('/^[A-Za-z]\d*$/', $t)) return ['v', $t];
        }
        throw new InvalidArgumentException('token');
    }

    /** Дробно-рациональная форма. @return array{n:RitaPoly,d:RitaPoly} */
    public static function rat(array $e): array
    {
        $one = RitaPoly::num(RitaQ::of(1));
        switch ($e[0]) {
            case 'n': return ['n' => RitaPoly::num($e[1]), 'd' => $one];
            case 'v': return ['n' => RitaPoly::atom($e[1]), 'd' => $one];
            case 'neg': $a = self::rat($e[1]); return ['n' => RitaPoly::num(RitaQ::of(0))->sub($a['n']), 'd' => $a['d']];
            case '+': case '-':
                $a = self::rat($e[1]); $b = self::rat($e[2]);
                $l = $a['n']->mul($b['d']); $r = $b['n']->mul($a['d']);
                return self::slim(['n' => $e[0] === '+' ? $l->add($r) : $l->sub($r), 'd' => $a['d']->mul($b['d'])]);
            case '*': $a = self::rat($e[1]); $b = self::rat($e[2]); return self::slim(['n' => $a['n']->mul($b['n']), 'd' => $a['d']->mul($b['d'])]);
            case '/':
                $a = self::rat($e[1]); $b = self::rat($e[2]);
                if ($b['n']->isZero()) throw new DivisionByZeroError();
                return self::slim(['n' => $a['n']->mul($b['d']), 'd' => $a['d']->mul($b['n'])]);
            case '^':
                $k = self::rat($e[2]);
                $c = $k['d']->constant() !== null ? $k['n']->constant() : null;
                if ($c === null || !RitaQ::int($c) || gmp_cmp(gmp_abs($c[0]), 4096) > 0) return ['n' => RitaPoly::atom('pow(' . self::show(self::rat($e[1])) . ',' . self::show($k) . ')'), 'd' => $one];
                $a = self::rat($e[1]); $p = (int)gmp_strval($c[0]);
                if ($p >= 0) return ['n' => self::fastPow($a['n'], $p), 'd' => self::fastPow($a['d'], $p)];
                if ($a['n']->isZero()) throw new DivisionByZeroError();
                return ['n' => self::fastPow($a['d'], -$p), 'd' => self::fastPow($a['n'], -$p)];
            case 'f':
                if (($x = self::angle($e[1], $e[2])) !== null) return self::rat($x);
                $arg = self::show(self::rat($e[2]));
                $s = RitaPoly::atom('sin(' . $arg . ')'); $c = RitaPoly::atom('cos(' . $arg . ')');
                if ($e[1] === 'tan') return ['n' => $s, 'd' => $c];
                if ($e[1] === 'cot') return ['n' => $c, 'd' => $s];
                if ($e[1] === 'sec') return ['n' => $one, 'd' => $c];
                if ($e[1] === 'csc') return ['n' => $one, 'd' => $s];
                return ['n' => RitaPoly::atom($e[1] . '(' . $arg . ')'), 'd' => $one];
        }
        throw new InvalidArgumentException('node');
    }
    /** Формулы суммы и кратного угла: sin(a+b), cos(a+b), sin(−a), sin(2u) раскрываются до атомов одного аргумента. */
    private static function angle(string $f, array $u): ?array
    {
        if ($f !== 'sin' && $f !== 'cos') return null;
        $sin = fn($x) => ['f', 'sin', $x]; $cos = fn($x) => ['f', 'cos', $x];
        if ($u[0] === 'neg') return $f === 'sin' ? ['neg', $sin($u[1])] : $cos($u[1]);
        if ($u[0] === '-') $u = ['+', $u[1], ['neg', $u[2]]];
        if ($u[0] === '*' && $u[1][0] === 'n' && RitaQ::int($u[1][1]) && gmp_cmp($u[1][1][0], 2) >= 0 && gmp_cmp($u[1][1][0], 12) <= 0)
            $u = ['+', ['*', ['n', RitaQ::sub($u[1][1], RitaQ::of(1))], $u[2]], $u[2]];
        if ($u[0] !== '+') return null;
        [$a, $b] = [$u[1], $u[2]];
        return $f === 'sin' ? ['+', ['*', $sin($a), $cos($b)], ['*', $cos($a), $sin($b)]] : ['-', ['*', $cos($a), $cos($b)], ['*', $sin($a), $sin($b)]];
    }
    private static function fastPow(RitaPoly $p, int $k): RitaPoly
    {
        $c = $p->constant();
        if ($c !== null) return RitaPoly::num(RitaQ::pow($c, $k));
        return $p->pow($k);
    }
    /** Числовой знаменатель вносится в коэффициенты. */
    private static function slim(array $r): array
    {
        $c = $r['d']->constant();
        if ($c !== null && !RitaQ::zero($c)) return ['n' => $r['n']->mul(RitaPoly::num(RitaQ::div(RitaQ::of(1), $c))), 'd' => RitaPoly::num(RitaQ::of(1))];
        return $r;
    }
    public static function show(array $r): string
    {
        $c = $r['d']->constant();
        if ($c !== null && RitaQ::cmp($c, RitaQ::of(1)) === 0) return str_replace(' ', '', $r['n']->text());
        return '(' . str_replace(' ', '', $r['n']->text()) . ')/(' . str_replace(' ', '', $r['d']->text()) . ')';
    }
    /** Равны ли две формы тождественно: перекрёстное произведение с приведением тригонометрии. */
    public static function same(array $a, array $b): bool
    {
        return $a['n']->mul($b['d'])->sub($b['n']->mul($a['d']))->trigReduced()->isZero();
    }
    /** Точное значение дерева при точных значениях переменных, степень — целая; иначе null. */
    public static function exact(array $e, array $v): ?array
    {
        switch ($e[0]) {
            case 'n': return $e[1];
            case 'v': return $v[$e[1]] ?? null;
            case 'neg': $a = self::exact($e[1], $v); return $a === null ? null : RitaQ::neg($a);
            case '+': case '-': case '*': case '/':
                $a = self::exact($e[1], $v); $b = self::exact($e[2], $v);
                if ($a === null || $b === null || ($e[0] === '/' && RitaQ::zero($b))) return null;
                return match ($e[0]) { '+' => RitaQ::add($a, $b), '-' => RitaQ::sub($a, $b), '*' => RitaQ::mul($a, $b), '/' => RitaQ::div($a, $b) };
            case '^':
                $a = self::exact($e[1], $v); $b = self::exact($e[2], $v);
                if ($a === null || $b === null || !RitaQ::int($b) || gmp_cmp(gmp_abs($b[0]), 100000) > 0) return null;
                $k = (int)gmp_strval($b[0]);
                if ($k < 0 && RitaQ::zero($a)) return null;
                return RitaQ::pow($a, $k);
        }
        return null;
    }
    /** Число по дереву — только для поиска контрпримера; доказательством не служит. */
    public static function float(array $e, array $v): float
    {
        switch ($e[0]) {
            case 'n': return RitaQ::float($e[1]);
            case 'v': return $v[$e[1]] ?? throw new InvalidArgumentException($e[1]);
            case 'neg': return -self::float($e[1], $v);
            case '+': return self::float($e[1], $v) + self::float($e[2], $v);
            case '-': return self::float($e[1], $v) - self::float($e[2], $v);
            case '*': return self::float($e[1], $v) * self::float($e[2], $v);
            case '/': return self::float($e[1], $v) / self::float($e[2], $v);
            case '^': return self::float($e[1], $v) ** self::float($e[2], $v);
            case 'f':
                $x = self::float($e[2], $v);
                return match ($e[1]) { 'sin' => sin($x), 'cos' => cos($x), 'tan' => tan($x), 'cot' => 1 / tan($x), 'sec' => 1 / cos($x), 'csc' => 1 / sin($x), 'ln', 'log' => log($x), 'exp' => exp($x), 'sqrt' => sqrt($x), 'abs' => abs($x), default => NAN };
        }
        return NAN;
    }
    /** @return list<string> переменные дерева. */
    public static function vars(array $e): array
    {
        if ($e[0] === 'v') return [$e[1]];
        $o = [];
        foreach (array_slice($e, 1) as $x) if (is_array($x) && isset($x[0]) && is_string($x[0])) $o = [...$o, ...self::vars($x)];
        $o = array_values(array_unique($o)); sort($o);
        return $o;
    }
}
