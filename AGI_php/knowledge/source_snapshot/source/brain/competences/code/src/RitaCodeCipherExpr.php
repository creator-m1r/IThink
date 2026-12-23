<?php
declare(strict_types=1);

/**
 * Формула шифра → тело на языке сущностей (L-312m): кроме арифметики — сравнения, «and/or/not», условие
 * `if(усл, да, нет)` и свёртки списка `sum(xs) count(xs) mean(xs) max(xs) min(xs)`. Свёртки выносятся перед `return`
 * циклами, условие на вершине (или в ветке другого условия) становится `if … { return … } else { return … }`.
 *
 *   F1 keep e t = if(e >= t, 1, 0)                 →  if e >= t { return 1.0 } else { return 0.0 }
 *   F2 avg xs[] = sum(xs) / count(xs)              →  acc1 = 0.0  for v1 in xs { acc1 += v1 }  return acc1 / xs.len
 *
 * Разбор — дерево {k: num|var|call|bin|un|if|agg}; ошибки — исключения с латинскими словами (разбор шифра их показывает).
 */
final class RitaCodeCipherExpr
{
    public const FUNCS = ['sqrt', 'sin', 'cos', 'abs', 'min', 'max', 'floor', 'round'];
    public const AGG = ['sum', 'count', 'mean', 'max', 'min'];
    private const PREC = ['or' => 1, 'and' => 2, '==' => 3, '!=' => 3, '<' => 3, '<=' => 3, '>' => 3, '>=' => 3,
        '+' => 4, '-' => 4, '*' => 5, '/' => 5, '^' => 6, '**' => 6];

    private array $t = [];
    private int $p = 0;
    private int $tmp = 0;
    /** @var array<string,string> символ → имя; списки — отдельно */
    private array $names;
    private array $lists;
    private array $fns;

    /**
     * @param array<string,string> $names символ шифра → имя в коде
     * @param array<string,bool>   $lists символы, которые являются списками
     * @param array<string,string> $fns   F1 → имя функции
     */
    public function __construct(array $names, array $lists, array $fns)
    {
        $this->names = $names; $this->lists = $lists; $this->fns = $fns;
    }

    /** Формула → строки тела функции (с отступом в два пробела) и признак цикла (для оценки сложности). */
    public function body(string $src): array
    {
        $this->t = self::tokens($src); $this->p = 0; $this->tmp = 0;
        $tree = $this->expr(0);
        if ($this->p !== count($this->t)) throw new RuntimeException('tail');
        $loops = false;
        $lines = $this->stmts($tree, '  ', $loops);
        return [$lines, $loops];
    }

    /** Есть ли в формуле что-то сверх арифметики (тогда старый переводчик не нужен). */
    public static function rich(string $src): bool
    {
        return (bool)preg_match('/(<|>|==|!=|\b(and|or|not|if|sum|count|mean)\s*\(?)/', $src) || (bool)preg_match('/\b(max|min)\s*\(\s*[A-Za-z_]\w*\s*\)/', $src);
    }

    public static function tokens(string $src): array
    {
        preg_match_all('/\s*(\d+(?:\.\d+)?(?:[eE][-+]?\d+)?|[A-Za-z_][A-Za-z_0-9]*|\*\*|<=|>=|==|!=|[-+*\/^(),<>])/', $src, $mm);
        if (implode('', $mm[1]) !== preg_replace('/\s+/', '', $src)) throw new RuntimeException('tokens');
        return $mm[1];
    }

    // ── разбор ───────────────────────────────────────────────────────────────────────────

    private function peek(): ?string { return $this->t[$this->p] ?? null; }
    private function next(): ?string { return $this->t[$this->p++] ?? null; }
    private function want(string $s): void { if ($this->next() !== $s) throw new RuntimeException($s); }

    private function expr(int $min): array
    {
        $a = $this->unary();
        while (($op = $this->peek()) !== null && isset(self::PREC[$op]) && self::PREC[$op] >= $min) {
            $this->p++;
            $pow = $op === '^' || $op === '**';
            $b = $this->expr($pow ? self::PREC[$op] : self::PREC[$op] + 1);
            $a = ['k' => 'bin', 'op' => $pow ? '^' : $op, 'a' => $a, 'b' => $b];
        }
        return $a;
    }

    private function unary(): array
    {
        if ($this->peek() === '-') { $this->p++; return ['k' => 'un', 'op' => '-', 'a' => $this->unary()]; }
        if ($this->peek() === 'not') { $this->p++; return ['k' => 'un', 'op' => '!', 'a' => $this->unary()]; }
        return $this->prim();
    }

    private function prim(): array
    {
        $t = $this->next();
        if ($t === null) throw new RuntimeException('end');
        if ($t === '(') { $e = $this->expr(0); $this->want(')'); return $e; }
        if (preg_match('/^\d/', $t)) return ['k' => 'num', 'v' => $t];
        if ($t === 'pi' && $this->peek() !== '(') return ['k' => 'call', 'f' => 'pi', 'args' => []];
        if ($this->peek() === '(') {
            $this->p++;
            $args = [];
            if ($this->peek() !== ')') { $args[] = $this->expr(0); while ($this->peek() === ',') { $this->p++; $args[] = $this->expr(0); } }
            $this->want(')');
            if ($t === 'if') {
                if (count($args) !== 3) throw new RuntimeException('if needs 3');
                return ['k' => 'if', 'c' => $args[0], 'a' => $args[1], 'b' => $args[2]];
            }
            // Свёртка — если единственный аргумент — список; max(a, b) остаётся функцией двух чисел.
            if (in_array($t, self::AGG, true) && count($args) === 1 && $args[0]['k'] === 'var' && isset($this->lists[$args[0]['v']]))
                return ['k' => 'agg', 'f' => $t, 'xs' => $this->names[$args[0]['v']]];
            if (in_array($t, self::AGG, true) && count($args) === 1 && !in_array($t, ['max', 'min'], true)) throw new RuntimeException('list ' . $t);
            if (isset($this->fns[$t])) return ['k' => 'call', 'f' => $this->fns[$t], 'args' => $args];
            if (!in_array($t, self::FUNCS, true)) throw new RuntimeException('fn ' . $t);
            return ['k' => 'call', 'f' => $t, 'args' => $args];
        }
        if (!isset($this->names[$t])) throw new RuntimeException('var ' . $t);
        return ['k' => 'var', 'v' => $t];
    }

    // ── вывод ────────────────────────────────────────────────────────────────────────────

    /** Дерево → операторы: условие на вершине ветвится, свёртки выносятся перед использованием. */
    private function stmts(array $e, string $ind, bool &$loops): array
    {
        if ($e['k'] === 'if') {
            $pre = []; $c = $this->emit($e['c'], $pre, $ind, $loops);
            $out = $pre;
            $out[] = $ind . 'if ' . $c . ' {';
            array_push($out, ...$this->stmts($e['a'], $ind . '  ', $loops));
            $out[] = $ind . '} else {';
            array_push($out, ...$this->stmts($e['b'], $ind . '  ', $loops));
            $out[] = $ind . '}';
            return $out;
        }
        $pre = []; $v = $this->emit($e, $pre, $ind, $loops);
        return [...$pre, $ind . 'return ' . $v];
    }

    private function emit(array $e, array &$pre, string $ind, bool &$loops): string
    {
        switch ($e['k']) {
            case 'num': return str_contains($e['v'], '.') || preg_match('/[eE]/', $e['v']) ? $e['v'] : $e['v'] . '.0';
            case 'var': return $this->names[$e['v']];
            case 'un': return '(' . $e['op'] . $this->emit($e['a'], $pre, $ind, $loops) . ')';
            case 'call':
                $a = array_map(fn($x) => $this->emit($x, $pre, $ind, $loops), $e['args']);
                return $e['f'] . '(' . implode(', ', $a) . ')';
            case 'bin':
                $a = $this->emit($e['a'], $pre, $ind, $loops); $b = $this->emit($e['b'], $pre, $ind, $loops);
                if ($e['op'] === '^') return 'pow(' . $a . ', ' . $b . ')';
                return '(' . $a . ' ' . $e['op'] . ' ' . $b . ')';
            case 'if':
                // Условие внутри выражения — во временную переменную.
                $n = 'val' . (++$this->tmp);
                $c = $this->emit($e['c'], $pre, $ind, $loops);
                $p1 = []; $va = $this->emit($e['a'], $p1, $ind . '  ', $loops);
                $p2 = []; $vb = $this->emit($e['b'], $p2, $ind . '  ', $loops);
                $pre[] = $ind . $n . ' = 0.0';
                $pre[] = $ind . 'if ' . $c . ' {';
                array_push($pre, ...$p1); $pre[] = $ind . '  ' . $n . ' = ' . $va;
                $pre[] = $ind . '} else {';
                array_push($pre, ...$p2); $pre[] = $ind . '  ' . $n . ' = ' . $vb;
                $pre[] = $ind . '}';
                return $n;
            case 'agg':
                $loops = true;
                $xs = $e['xs'];
                if ($e['f'] === 'count') return $xs . '.len';
                $n = 'acc' . (++$this->tmp); $v = 'v' . $this->tmp;
                if ($e['f'] === 'sum' || $e['f'] === 'mean') {
                    array_push($pre, $ind . $n . ' = 0.0', $ind . 'for ' . $v . ' in ' . $xs . ' {', $ind . '  ' . $n . ' += ' . $v, $ind . '}');
                    return $e['f'] === 'sum' ? $n : '(' . $n . ' / ' . $xs . '.len)';
                }
                $cmp = $e['f'] === 'max' ? '>' : '<';
                array_push($pre, $ind . $n . ' = ' . $xs . '[0]', $ind . 'for ' . $v . ' in ' . $xs . ' {',
                    $ind . '  if ' . $v . ' ' . $cmp . ' ' . $n . ' { ' . $n . ' = ' . $v . ' }', $ind . '}');
                return $n;
        }
        throw new RuntimeException('node');
    }
}
