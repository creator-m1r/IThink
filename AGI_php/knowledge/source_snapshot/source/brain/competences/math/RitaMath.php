<?php
declare(strict_types=1);

require_once __DIR__ . '/../../knowledge/rules/RitaExpression.php';

final class RitaMath
{
    public static function truth(string $expr, array $vars): array
    {
        if (count($vars) > 10) throw new InvalidArgumentException('Допускается не более десяти переменных.');
        foreach ($vars as $name => $value) {
            if (!is_string($name) || !preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/D', $name) || in_array($name, ['and', 'or', 'not', 'xor', 'implies'], true) || !is_bool($value)) throw new InvalidArgumentException('Требуются имена переменных и логические значения.');
        }
        preg_match_all('/\s+|[a-zA-Z_][a-zA-Z0-9_]*|[()]|./s', $expr, $matches);
        $tokens = array_values(array_filter($matches[0], fn($t) => trim($t) !== ''));
        $pos = 0;
        $parse = function (int $min) use (&$parse, &$pos, $tokens, $vars) {
            $token = $tokens[$pos++] ?? null;
            if ($token === 'not') $left = ['not', $parse(5)];
            elseif ($token === '(') {
                $left = $parse(1);
                if (($tokens[$pos++] ?? null) !== ')') throw new InvalidArgumentException('Ожидалась закрывающая скобка.');
            } elseif ($token !== null && array_key_exists($token, $vars)) $left = ['var', $token];
            else throw new InvalidArgumentException('Неизвестная переменная или ошибка выражения.');
            $priority = ['implies' => 1, 'or' => 2, 'xor' => 3, 'and' => 4];
            while (isset($priority[$tokens[$pos] ?? '']) && $priority[$tokens[$pos]] >= $min) {
                $op = $tokens[$pos++];
                $left = [$op, $left, $parse($priority[$op] + ($op === 'implies' ? 0 : 1))];
            }
            return $left;
        };
        $tree = $parse(1);
        if ($pos !== count($tokens)) throw new InvalidArgumentException('Лишние символы в выражении.');
        $evaluate = function ($node, $values) use (&$evaluate): bool {
            if ($node[0] === 'var') return $values[$node[1]];
            $a = $evaluate($node[1], $values);
            if ($node[0] === 'not') return !$a;
            $b = $evaluate($node[2], $values);
            return match ($node[0]) { 'and' => $a && $b, 'or' => $a || $b, 'xor' => $a !== $b, 'implies' => !$a || $b };
        };
        $table = [];
        $names = array_keys($vars);
        for ($i = 0; $i < (1 << count($names)); $i++) {
            $values = [];
            foreach ($names as $j => $name) $values[$name] = (bool)($i & (1 << (count($names) - $j - 1)));
            $table[] = ['vars' => (object)$values, 'result' => $evaluate($tree, $values)];
        }
        return ['result' => $evaluate($tree, $vars), 'table' => $table];
    }

    public static function syllogism(array $in): array
    {
        $allowed = ['all_a_b', 'some_a_b', 'no_a_b', 'all_b_c', 'some_b_c', 'no_b_c'];
        foreach ($in as $key => $value) if (!in_array($key, $allowed, true) || !is_bool($value)) throw new InvalidArgumentException('Неизвестная посылка или не логическое значение.');
        $conclusions = ['all_a_c' => true, 'some_a_c' => true, 'no_a_c' => true];
        $valid = 0;
        for ($model = 0; $model < 256; $model++) {
            $relations = ['all_a_b' => true, 'some_a_b' => false, 'no_a_b' => true, 'all_b_c' => true, 'some_b_c' => false, 'no_b_c' => true, 'all_a_c' => true, 'some_a_c' => false, 'no_a_c' => true];
            for ($type = 0; $type < 8; $type++) {
                if (!($model & (1 << $type))) continue;
                $a = (bool)($type & 4); $b = (bool)($type & 2); $c = (bool)($type & 1);
                foreach (['a_b' => [$a, $b], 'b_c' => [$b, $c], 'a_c' => [$a, $c]] as $pair => [$x, $y]) {
                    if ($x && !$y) $relations['all_' . $pair] = false;
                    if ($x && $y) { $relations['some_' . $pair] = true; $relations['no_' . $pair] = false; }
                }
            }
            foreach ($in as $key => $value) if ($value && !$relations[$key]) continue 2;
            $valid++;
            foreach ($conclusions as $key => $value) $conclusions[$key] = $value && $relations[$key];
        }
        if (!$valid) throw new InvalidArgumentException('Посылки противоречат друг другу.');
        return $conclusions;
    }

    public static function sets(array $a, array $b, string $op): array
    {
        if (!array_is_list($a) || !array_is_list($b) || !in_array($op, ['union', 'intersection', 'difference'], true)) throw new InvalidArgumentException('Требуются два списка и допустимая операция.');
        $out = [];
        foreach ($op === 'union' ? array_merge($a, $b) : $a as $value) {
            $inB = in_array($value, $b, true);
            if (($op === 'union' || ($op === 'intersection' && $inB) || ($op === 'difference' && !$inB)) && !in_array($value, $out, true)) $out[] = $value;
        }
        return $out;
    }

    private static function numbers(array $in, array $keys): array
    {
        $out = [];
        foreach ($keys as $key) {
            $v = $in[$key] ?? null;
            if ((!is_int($v) && !is_float($v)) || !is_finite((float)$v)) throw new InvalidArgumentException('Требуется конечное число: ' . $key);
            $out[$key] = $v;
        }
        return $out;
    }

    public static function percent(array $in): array
    {
        if (array_key_exists('n', $in) || array_key_exists('p', $in)) {
            return ['result' => RitaExpression::evaluate('n*p/100', self::numbers($in, ['n', 'p']))];
        }
        return ['result' => RitaExpression::evaluate('part/whole*100', self::numbers($in, ['part', 'whole']))];
    }

    public static function proportion(array $in): array
    {
        return ['x' => RitaExpression::evaluate('b*c/a', self::numbers($in, ['a', 'b', 'c']))];
    }

    public static function stats(array $values): array
    {
        if (!$values || !array_is_list($values)) throw new InvalidArgumentException('Требуется непустой список чисел.');
        $values = array_values(self::numbers($values, array_keys($values)));
        sort($values, SORT_NUMERIC);
        $sum = 0.0;
        foreach ($values as $value) $sum = RitaExpression::evaluate('sum+value', ['sum' => $sum, 'value' => $value]);
        $count = count($values);
        $middle = intdiv($count, 2);
        $median = $count % 2 ? $values[$middle] : RitaExpression::evaluate('a/2+b/2', ['a' => $values[$middle - 1], 'b' => $values[$middle]]);
        return ['sum' => $sum, 'count' => $count, 'mean' => RitaExpression::evaluate('sum/count', ['sum' => $sum, 'count' => $count]),
            'median' => $median, 'range' => RitaExpression::evaluate('max-min', ['max' => $values[$count - 1], 'min' => $values[0]])];
    }

    public static function probability(array $in): array
    {
        $v = self::numbers($in, ['favorable', 'total']);
        if ($v['total'] <= 0 || $v['favorable'] < 0 || $v['favorable'] > $v['total'] || floor($v['total']) != $v['total'] || floor($v['favorable']) != $v['favorable']) {
            throw new InvalidArgumentException('Числа исходов должны быть целыми: от нуля до общего положительного числа.');
        }
        $fraction = RitaExpression::evaluate('favorable/total', $v);
        return ['fraction' => $fraction, 'percent' => RitaExpression::evaluate('fraction*100', ['fraction' => $fraction])];
    }
}
