<?php
declare(strict_types=1);

/** Арифметика инженерных знаний Риты. Только данные: без eval, вызовов PHP и молчаливых NaN/INF. */
final class RitaExpression
{
    private int $i = 0;
    private int $depth = 0;
    private const FUNCTIONS = ['min', 'max', 'round', 'floor', 'ceil', 'abs', 'sqrt', 'sin', 'cos', 'ifz', 'step', 'tab'];

    private function __construct(private string $src, private array $vars, private bool $validate = false) {}

    public static function evaluate(string $src, array $vars = []): float
    {
        if (strlen($src) > 4096) throw new InvalidArgumentException('Слишком длинная формула.');
        $eq = strpos($src, '=');
        if ($eq !== false) {
            $lhs = trim(substr($src, 0, $eq));
            $rhs = trim(substr($src, $eq + 1));
            if (!preg_match('/^[A-Za-z_]\w*$/', $lhs)) throw new InvalidArgumentException('Слева от «=» должна быть переменная.');
            if ($rhs === '' || strpos($rhs, '=') !== false) throw new InvalidArgumentException('Неверное равенство: ' . $src);
            return self::evaluate($rhs, $vars);
        }
        $p = new self($src, $vars);
        $v = $p->sum();
        $p->ws();
        if ($p->i !== strlen($src)) throw new InvalidArgumentException('Лишнее в формуле: ' . $src);
        return self::finite($v);
    }

    public static function names(string $src): array
    {
        preg_match_all('/[a-zA-Z_]\w*/', $src, $m);
        return array_values(array_unique(array_diff($m[0], [...self::FUNCTIONS, 'pi'])));
    }

    public static function validate(string $src, array $names): void
    {
        if (strlen($src) > 4096) throw new InvalidArgumentException('Слишком длинная формула.');
        $p = new self($src, array_fill_keys($names, 1), true);
        $p->sum();
        $p->ws();
        if ($p->i !== strlen($src)) throw new InvalidArgumentException('Лишнее в формуле: ' . $src);
    }

    private static function finite(float $v): float
    {
        if (!is_finite($v)) throw new InvalidArgumentException('Формула дала бесконечное или неопределённое значение.');
        return $v;
    }

    private function ws(): void { while (isset($this->src[$this->i]) && ctype_space($this->src[$this->i])) $this->i++; }
    private function char(): string { $this->ws(); return $this->src[$this->i] ?? ''; }

    private function sum(): float
    {
        $v = $this->product();
        while (in_array($c = $this->char(), ['+', '-'], true)) {
            $this->i++; $b = $this->product(); $v = $this->validate ? 1.0 : self::finite($c === '+' ? $v + $b : $v - $b);
        }
        return $v;
    }

    private function product(): float
    {
        $v = $this->power();
        while (in_array($c = $this->char(), ['*', '/'], true)) {
            $this->i++; $b = $this->power();
            if (!$this->validate && $c === '/' && $b == 0) throw new InvalidArgumentException('Деление на ноль в формуле.');
            $v = $this->validate ? 1.0 : self::finite($c === '*' ? $v * $b : $v / $b);
        }
        return $v;
    }

    private function power(): float
    {
        $v = $this->atom();
        if ($this->char() === '^') {
            $this->i++;
            $b = $this->power();
            return $this->validate ? 1.0 : self::finite($v ** $b);
        }
        return $v;
    }

    private function atom(): float
    {
        if (++$this->depth > 64) throw new InvalidArgumentException('Слишком глубокая формула.');
        try {
            $c = $this->char();
            if ($c === '-') { $this->i++; return -$this->atom(); }
            if ($c === '(') {
                $this->i++; $v = $this->sum();
                if ($this->char() !== ')') throw new InvalidArgumentException('Нет закрывающей скобки.');
                $this->i++; return $v;
            }
            if (preg_match('/^\d+(?:\.\d+)?/', substr($this->src, $this->i), $m)) {
                $this->i += strlen($m[0]); return self::finite((float)$m[0]);
            }
            if (!preg_match('/^[a-zA-Z_]\w*/', substr($this->src, $this->i), $m)) throw new InvalidArgumentException('Не разобрана формула: ' . $this->src);
            $name = $m[0]; $this->i += strlen($name);
            if ($this->char() === '(') {
                if (!in_array($name, self::FUNCTIONS, true)) throw new InvalidArgumentException('Неизвестная функция: ' . $name);
                $this->i++; $args = [$this->sum()];
                while ($this->char() === ',') { $this->i++; $args[] = $this->sum(); }
                if ($this->char() !== ')') throw new InvalidArgumentException('Нет закрывающей скобки.');
                $this->i++;
                if ($this->validate) { self::checkArity($name, count($args)); return 1.0; }
                return self::finite(self::call($name, $args));
            }
            if ($name === 'pi') return M_PI;
            if (!array_key_exists($name, $this->vars)) throw new InvalidArgumentException('Нет параметра: ' . $name);
            return self::finite((float)$this->vars[$name]);
        } finally { $this->depth--; }
    }

    private static function call(string $name, array $a): float
    {
        self::checkArity($name, count($a));
        return match ($name) {
            'min' => min($a), 'max' => max($a),
            // Как Math.round в общем ядре, в том числе для отрицательной половины.
            'round' => floor($a[0] + 0.5), 'floor' => floor($a[0]), 'ceil' => ceil($a[0]), 'abs' => abs($a[0]),
            'sqrt' => sqrt($a[0]), 'sin' => sin(deg2rad($a[0])), 'cos' => cos(deg2rad($a[0])),
            'step' => $a[0] > 0 ? 1.0 : 0.0, 'ifz' => $a[0] > 0 ? $a[0] : $a[1], 'tab' => self::tab($a),
        };
    }

    private static function checkArity(string $name, int $n): void
    {
        if (($name === 'ifz' && $n !== 2) || ($name === 'tab' && ($n < 3 || $n % 2 !== 1))
            || (!in_array($name, ['min', 'max', 'ifz', 'tab'], true) && $n !== 1)) throw new InvalidArgumentException('Неверное число аргументов: ' . $name);
    }

    private static function tab(array $a): float
    {
        for ($i = 3; $i < count($a); $i += 2) if ($a[$i] <= $a[$i - 2]) throw new InvalidArgumentException('Узлы таблицы должны возрастать.');
        if ($a[0] <= $a[1]) return $a[2];
        for ($i = 3; $i < count($a); $i += 2) if ($a[0] <= $a[$i]) return $a[$i - 1] + ($a[$i + 1] - $a[$i - 1]) * ($a[0] - $a[$i - 2]) / ($a[$i] - $a[$i - 2]);
        return $a[count($a) - 1];
    }
}
