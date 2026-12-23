<?php
declare(strict_types=1);

/**
 * Часть решателя уравнений RitaEquation: Разбор и запись: текст → дерево выражения, многочлен, признаки для узнавания.
 * Методы класса RitaEquation, вынесенные по смыслу целиком; свойства, константы и вход — в RitaEquation.php.
 */
trait RitaEquationParse
{
    /** Уравнение из текста: «Реши 2x² − 5x + 2 = 0» → [L, R] (деревья) или null. */
    private function extract(string $text): ?array
    {
        $t = str_replace(['−', '–', '×', '·', '÷', '²', '³', '⁴', '√', 'х', 'Х', 'π'], ['-', '-', '*', '*', '/', '^2', '^3', '^4', 'sqrt', 'x', 'x', 'pi'], $text);
        $t = preg_replace('/корень\s+из/u', 'sqrt', $t);
        if (substr_count($t, '=') !== 1) return null;
        // Переменная — одна латинская буква (x, y, z, t, a…); часть уравнения — от первого числа или буквы до конца.
        if (!preg_match('/[0-9a-zA-Z|(]/', $t)) return null;
        $t = preg_replace('/\blog_(\d)/', 'log$1', $t);
        preg_match_all('/(?<![a-zA-Z])([a-zA-Z])(?![a-zA-Z])/', preg_replace('/sqrt|log\d*(?:\.\d+)?|lg|ln|exp|arcsin|arccos|arctg|arcctg|arctan|sin|cos|tan|ctg|cot|tg|pi/', ' ', $t), $vm);
        $vars = array_values(array_unique($vm[1]));
        if (count($vars) > 1) $vars = array_values(array_diff($vars, ['e']));   // e — число
        $this->param = null;
        // Параметр (D-237l): в равенстве две латинские буквы — неизвестное (x или «относительно y») и параметр (a, p, k…).
        $run = ''; preg_match_all('/[0-9a-zA-Z|()+\-*\/^=.,\s]+/u', $t, $rm);
        foreach ($rm[0] as $x) if (str_contains($x, '=') && strlen(trim($x)) > strlen($run)) $run = trim($x, " \t\n,.");
        $letters = array_values(array_unique(str_split(preg_replace('/[^a-zA-Z]/', '', preg_replace('/sqrt|log\d*(?:\.\d+)?|lg|ln|exp|sin|cos|tan|ctg|cot|tg|pi/', ' ', $run)) ?: '')));
        if (count($letters) > 2 || (count($letters) === 2 && in_array('e', $letters, true))) $letters = array_values(array_diff($letters, ['e']));
        if (count($letters) === 2) {
            $want = preg_match('/относительно\s+([a-zA-Z])\b/u', $t, $om) ? $om[1] : (in_array('x', $letters, true) ? 'x' : null);
            if ($want === null || !in_array($want, $letters, true)) return null;
            $this->var = $want; $this->param = $letters[0] === $want ? $letters[1] : $letters[0];
            if (substr_count($run, '=') !== 1) return null;
            [$l, $r] = explode('=', $run, 2);
            if (trim($l) === '' || trim($r) === '') return null;
            return [$this->parse($l), $this->parse($r)];
        }
        if (count($vars) !== 1) return null;
        $this->var = $vars[0];
        $eq = preg_replace('/^[^0-9a-zA-Z|(\-]*/u', '', $t);
        $eq = preg_replace('/[^0-9a-zA-Z|()+\-*\/^=.,\s]+.*$/u', '', $eq);      // хвост словами — прочь
        [$l, $r] = explode('=', $eq, 2);
        if (trim($l) === '' || trim($r) === '') return null;
        return [$this->parse($l), $this->parse($r)];
    }

    private function parse(string $s): array
    {
        preg_match_all('/log\d+(?:[.,]\d+)?|\d+(?:[.,]\d+)?|sqrt|log|lg|ln|exp|arcsin|arccos|arctg|arcctg|arctan|sin|cos|tan|ctg|cot|tg|pi|[a-zA-Z]|[-+*\/^()|]/', $s, $m);
        $this->tk = $m[0]; $this->i = 0;
        $n = $this->sum(false);
        if ($this->i !== count($this->tk)) throw new RuntimeException('лишнее в выражении: ' . ($this->tk[$this->i] ?? ''));
        return $n;
    }

    private function peek(): ?string { return $this->tk[$this->i] ?? null; }

    private function sum(bool $inAbs): array
    {
        $a = $this->prod($inAbs);
        while (in_array($this->peek(), ['+', '-'], true)) { $op = $this->tk[$this->i++]; $a = [$op, $a, $this->prod($inAbs)]; }
        return $a;
    }

    private function prod(bool $inAbs): array
    {
        $a = $this->unary($inAbs);
        for (;;) {
            $p = $this->peek();
            if ($p === '*' || $p === '/') { $this->i++; $a = [$p, $a, $this->unary($inAbs)]; continue; }
            // Слитное умножение: 2x, 2(x+1), x(x-1), 3sqrt(x); «|» — только начало модуля, если мы не внутри него.
            if ($p !== null && ($p === '(' || $p === 'sqrt' || preg_match('/^(log\d*(?:[.,]\d+)?|lg|ln|exp|arcsin|arccos|arctg|arcctg|arctan|sin|cos|tan|ctg|cot|tg|pi)$/', $p) || preg_match('/^[a-zA-Z]$/', $p) || preg_match('/^\d/', $p) || ($p === '|' && !$inAbs))) { $a = ['*', $a, $this->unary($inAbs)]; continue; }
            return $a;
        }
    }

    private function unary(bool $inAbs): array
    {
        if ($this->peek() === '-') { $this->i++; return ['neg', $this->unary($inAbs)]; }
        if ($this->peek() === '+') { $this->i++; return $this->unary($inAbs); }
        return $this->power($inAbs);
    }

    private function power(bool $inAbs): array
    {
        $a = $this->atom($inAbs);
        if ($this->peek() === '^') {
            $this->i++;
            $neg = false; if ($this->peek() === '-') { $neg = true; $this->i++; }
            $e = $this->peek() ?? '';
            if (preg_match('/^\d+$/', $e) && ($this->tk[$this->i + 1] ?? '') !== '^') { $this->i++; return ['^', $a, $neg ? -(int)$e : (int)$e]; }
            // Показатель — выражение: «2^x», «4^(x+1)», «3^(2x)». С переменной — показательная функция; основание — число.
            $ex = $this->atom($inAbs);
            if ($neg) $ex = ['neg', $ex];
            if (!$this->dependsOnVar($ex)) {
                $k = self::constOf($ex);
                if ($k === null || $k[1] !== 1) throw new RuntimeException('дробная степень пока не поддерживается');
                return ['^', $a, $k[0]];
            }
            if ($this->dependsOnVar($a)) throw new RuntimeException('переменная и в основании, и в показателе');
            if ($a === ['e']) return ['exp', ['e'], $ex];
            $b = self::constOf($a);
            if ($b === null || $b[0] <= 0 || $b === [1, 1]) throw new RuntimeException('основание степени — положительное число, не 1');
            $a = ['exp', ['n', $b], $ex];
        }
        return $a;
    }

    private function atom(bool $inAbs): array
    {
        $x = $this->tk[$this->i++] ?? null;
        if ($x === null) throw new RuntimeException('выражение оборвано');
        if ($x === '(') { $v = $this->sum(false); if (($this->tk[$this->i++] ?? '') !== ')') throw new RuntimeException('нет скобки'); return $v; }
        if ($x === '|') { $v = $this->sum(true); if (($this->tk[$this->i++] ?? '') !== '|') throw new RuntimeException('нет второй черты модуля'); return ['abs', $v]; }
        if ($x === 'sqrt') { $v = $this->atom($inAbs); return ['sqrt', $v]; }
        if (preg_match('/^log(\d+(?:[.,]\d+)?)?$|^lg$|^ln$/', $x, $lm)) {
            $base = $x === 'ln' ? ['e'] : ['n', RitaPerceive::fraction(str_replace(',', '.', $lm[1] ?? '' ?: '10'))];
            if ($base[0] === 'n' && ($base[1][0] <= 0 || $base[1] === [1, 1])) throw new RuntimeException('основание логарифма — положительное число, не 1');
            return ['log', $base, $this->atom($inAbs)];
        }
        if ($x === 'exp') return ['exp', ['e'], $this->atom($inAbs)];
        if ($x === 'pi') return ['pi'];
        if (in_array($x, ['arcsin', 'arccos', 'arctg', 'arcctg', 'arctan'], true)) return ['atrig', $x === 'arctan' ? 'arctg' : $x, $this->atom($inAbs)];
        if (in_array($x, ['sin', 'cos', 'tg', 'tan', 'ctg', 'cot'], true)) {
            $fn = ['tan' => 'tg', 'cot' => 'ctg'][$x] ?? $x;
            // «sin^2(x)», «sin²x»: степень перед аргументом.
            $k = 1; if ($this->peek() === '^' && preg_match('/^\d+$/', $this->tk[$this->i + 1] ?? '')) { $k = (int)$this->tk[$this->i + 1]; $this->i += 2; }
            // Аргумент: «(…)», «x», «2x» (число и буква слитно).
            $arg = $this->atom($inAbs);
            if ($arg[0] === 'n' && preg_match('/^[a-zA-Z]$/', $this->peek() ?? '') && $this->peek() === $this->var) $arg = ['*', $arg, $this->atom($inAbs)];
            $node = ['trig', $fn, $arg];
            return $k === 1 ? $node : ['^', $node, $k];
        }
        if (preg_match('/^\d/', $x)) return ['n', RitaPerceive::fraction(str_replace(',', '.', $x))];
        if ($x === $this->var) return ['v'];
        if ($this->param !== null && $x === $this->param) return ['p'];
        if ($x === 'e') return ['e'];   // число e, если не неизвестное
        throw new RuntimeException("непонятно: {$x}");
    }

    /** Текст выражения для хода решения. */
    private function show(array $n): string
    {
        return match ($n[0]) {
            'n' => RitaArith::text($n[1]), 'v' => $this->var, 'neg' => '−' . $this->wrap($n[1]),
            '+', '-' => $this->show($n[1]) . ($n[0] === '+' ? ' + ' : ' − ') . $this->wrap($n[2], $n[0] === '-'),
            '*' => $this->wrap($n[1]) . '·' . $this->wrap($n[2]), '/' => $this->wrap($n[1]) . '/' . (in_array($n[2][0], ['*', '/'], true) ? '(' . $this->show($n[2]) . ')' : $this->wrap($n[2])),
            '^' => $this->wrap($n[1]) . '^' . $n[2], 'sqrt' => '√(' . $this->show($n[1]) . ')', 'abs' => '|' . $this->show($n[1]) . '|',
            'p' => (string)$this->param, 'pi' => 'π', 'atrig' => $n[1] . '(' . $this->show($n[2]) . ')', 'trig' => $n[1] . '(' . $this->show($n[2]) . ')',
            'e' => 'e', 'exp' => $this->show($n[1]) . '^' . (in_array($n[2][0], ['v', 'n'], true) ? $this->show($n[2]) : '(' . $this->show($n[2]) . ')'),
            'log' => ($n[1][0] === 'e' ? 'ln' : ($n[1][1] === [10, 1] ? 'lg' : 'log_' . RitaArith::text($n[1][1]))) . '(' . $this->show($n[2]) . ')',
        };
    }

    private function wrap(array $n, bool $minus = false): string { return in_array($n[0], ['+', '-'], true) || ($minus && $n[0] === 'neg') ? '(' . $this->show($n) . ')' : $this->show($n); }

    private function poly(array $n): ?array
    {
        switch ($n[0]) {
            case 'n': return [$n[1]];
            case 'v': return [[0, 1], [1, 1]];
            case 'neg': $a = $this->poly($n[1]); return $a === null ? null : array_map(fn($c) => [-$c[0], $c[1]], $a);
            case '+': case '-':
                $a = $this->poly($n[1]); $b = $this->poly($n[2]); if ($a === null || $b === null) return null;
                $out = [];
                for ($k = 0; $k < max(count($a), count($b)); $k++) $out[$k] = RitaArith::op($n[0], $a[$k] ?? [0, 1], $b[$k] ?? [0, 1]);
                return self::trim($out);
            case '*':
                $a = $this->poly($n[1]); $b = $this->poly($n[2]); if ($a === null || $b === null) return null;
                $out = array_fill(0, count($a) + count($b) - 1, [0, 1]);
                foreach ($a as $i => $x) foreach ($b as $j => $y) $out[$i + $j] = RitaArith::op('+', $out[$i + $j], RitaArith::op('*', $x, $y));
                return self::trim($out);
            case '/':
                $a = $this->poly($n[1]); $b = $this->poly($n[2]);
                if ($a === null || $b === null || count($b) !== 1 || $b[0][0] === 0) return null;   // делить — только на число
                return array_map(fn($c) => RitaArith::op('/', $c, $b[0]), $a);
            case '^':
                if ($n[2] < 0 || $n[2] > 8) return null;
                $a = $this->poly($n[1]); if ($a === null) return null;
                $out = [[1, 1]];
                for ($k = 0; $k < $n[2]; $k++) $out = $this->poly(['*', ['c', $out], ['c', $a]]) ?? null;
                return $out;
            case 'c': return $n[1];   // уже многочлен (внутреннее)
        }
        return null;   // sqrt, abs — не многочлен
    }

    private static function trim(array $p): array { while (count($p) > 1 && end($p)[0] === 0) array_pop($p); return array_values($p); }

    /** Дерево из многочлена (для преобразований). */
    private static function fromPoly(array $p): array
    {
        $n = ['n', $p[0]];
        for ($k = 1; $k < count($p); $k++) if ($p[$k][0] !== 0) $n = ['+', $n, ['*', ['n', $p[$k]], $k === 1 ? ['v'] : ['^', ['v'], $k]]];
        return $n;
    }

    private function polyText(array $p): string
    {
        $parts = [];
        for ($k = count($p) - 1; $k >= 0; $k--) {
            [$a, $b] = $p[$k]; if ($a === 0) continue;
            $abs = RitaArith::text([abs($a), $b]);
            $mon = $k === 0 ? $abs : (($abs === '1' ? '' : $abs) . $this->var . ($k > 1 ? "^{$k}" : ''));
            $parts[] = ($parts === [] ? ($a < 0 ? '−' : '') : ($a < 0 ? ' − ' : ' + ')) . $mon;
        }
        return ($parts === [] ? '0' : implode('', $parts)) . ' = 0';
    }

    private function has(array $n, string $kind): bool
    {
        if ($n[0] === $kind) return true;
        if ($kind === 'rational' && $n[0] === '/' && $this->dependsOnVar($n[2])) return true;
        if ($kind === 'rational' && $n[0] === '^' && $n[2] < 0 && $this->dependsOnVar($n[1])) return true;
        foreach (array_slice($n, 1) as $c) if (is_array($c) && $this->has($c, $kind)) return true;
        return false;
    }

    private function dependsOnVar(array $n): bool { if ($n[0] === 'v') return true; foreach (array_slice($n, 1) as $c) if (is_array($c) && $this->dependsOnVar($c)) return true; return false; }

    /** Признаки для условия узнавания: form, deg, c0…c4. */
    private function features(array $L, array $R): array
    {
        $f = ['form' => 'other', 'deg' => -1];
        $p = $this->poly(['-', $L, $R]);
        if ($p !== null) { $f['form'] = 'poly'; $f['deg'] = count($p) - 1; foreach ($p as $k => $c) $f["c{$k}"] = self::q($c); $f['p'] = $p; }
        elseif ($this->has($L, 'trig') || $this->has($R, 'trig')) $f['form'] = 'trig';
        elseif ($this->has($L, 'log') || $this->has($R, 'log')) $f['form'] = 'log';
        elseif ($this->has($L, 'exp') || $this->has($R, 'exp')) $f['form'] = 'exp';
        elseif ($this->has($L, 'rational') || $this->has($R, 'rational')) $f['form'] = 'rational';
        elseif ($this->has($L, 'abs') || $this->has($R, 'abs')) $f['form'] = 'abs';
        elseif ($this->has($L, 'sqrt') || $this->has($R, 'sqrt')) $f['form'] = 'sqrt';
        for ($k = 0; $k <= 4; $k++) $f["c{$k}"] ??= self::q([0, 1]);
        $f['deg'] = self::q([$f['deg'], 1]);   // в условиях — величина, как коэффициенты
        return $f;
    }
}
