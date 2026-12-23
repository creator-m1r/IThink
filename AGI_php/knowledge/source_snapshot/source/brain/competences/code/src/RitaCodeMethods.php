<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/knowledge/rules/RitaExpression.php';
require_once dirname(__DIR__, 3) . '/knowledge/units/RitaQuantity.php';

/**
 * Мост «библиотека методов → программирование» (D-492m). Каждый расчётный метод Риты (rita_method: входы, единицы,
 * допущения, формула) становится алгоритмом компетенции (rc_code_algo, status = method) в языке сущностей — и тогда
 * Рита пишет по нему функцию на любом своём языке тем же путём, что и факториал: план, перевод, проверка тестом.
 * Зачем: знание метода одно, а код из него — сколько угодно языков, без ручного программирования.
 * Имена параметров — по смыслу величины (rita_code_word: «подач» → flow_rate), допущения — локальные постоянные,
 * тест — пример, ответ которого посчитан самой Ритой (RitaExpression) и сверен с функцией.
 */
final class RitaCodeMethods
{
    private const FUNCS = ['sqrt', 'sin', 'cos', 'abs', 'min', 'max', 'floor', 'round'];

    /** Перенести методы в алгоритмы компетенции; уже перенесённые с тем же телом не трогаются. → сколько записано. */
    public static function sync(RitaMemory $mem): int
    {
        try {
            $methods = $mem->rows("SELECT * FROM rita_method WHERE status <> 'retired'");
            $words = $mem->rows('SELECT stem, en, note_ru FROM rita_code_word ORDER BY LENGTH(stem) DESC');
            $doc = [];
            foreach ($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.code' AND version = 1") as $r) $doc[(string)$r['key_name']] = (string)$r['dir'];
        }
        catch (Throwable) { return 0; }
        $have = [];
        foreach ($mem->rows("SELECT id, body, words, about_ru, tests FROM rc_code_algo WHERE status = 'method'") as $r) $have[(string)$r['id']] = $r['body'] . $r['words'] . $r['about_ru'] . $r['tests'];
        $n = 0;
        foreach ($methods as $m) {
            $a = self::algo($m, $words, $doc, new RitaQuantity($mem));
            if ($a === null || ($have[$a['id']] ?? null) === $a['body'] . $a['words'] . $a['about'] . $a['tests']) continue;
            if ($mem->value("SELECT id FROM rc_code_algo WHERE id = ? AND status <> 'method'", [$a['id']]) !== null) continue;
            $mem->exec('REPLACE INTO rc_code_algo (id, kind, entity, title_ru, words, complexity, needs, body, tests, about_ru, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$a['id'], 'math', 'c:math_algo', $a['title'], $a['words'], 'O(1)', '', $a['body'], $a['tests'], $a['about'], 'method']);
            $n++;
        }
        return $n;
    }

    /** Метод → алгоритм в языке сущностей; null — в формуле то, чего язык не умеет (таблицы, условия). */
    public static function algo(array $m, array $words, array $doc = [], ?RitaQuantity $q = null): ?array
    {
        $names = []; $args = []; $locals = []; $vars = []; $docIn = []; $docParam = [];
        foreach (array_filter(explode('|', (string)$m['inputs'])) as $in) {
            [$sym, $unit, $hint] = array_pad(explode('=', $in, 3), 3, '');
            [$en, $say] = self::name($hint, $sym, $words);
            $name = self::unique($en, $names); $names[$sym] = $name;
            $args[] = $name . ': float'; $vars[$sym] = 2.0; $docIn[] = ($say !== '' ? $say : $sym) . ($unit !== '' ? ', ' . $unit : '');
        }
        foreach (array_filter(explode('|', (string)$m['params'])) as $p) {
            [$sym, $val, $unit, $what] = array_pad(explode('=', $p, 4), 4, '');
            $name = self::unique(self::name($what, $sym, $words)[0], $names); $names[$sym] = $name;
            $locals[] = '  ' . $name . ' = ' . self::num((float)$val); $vars[$sym] = (float)$val;
            // Значение в данных — в СИ, подпись — единица показа: перевести, как в разговоре.
            $u = ($q !== null && $unit !== '') ? $q->unitOf($unit) : null;
            $shown = (float)$val / (is_array($u) && $u['f'] > 0 ? (float)$u['f'] : 1.0);
            $docParam[] = $what . ' ' . (str_contains($g = sprintf('%.6g', $shown), '.') ? rtrim(rtrim($g, '0'), '.') : $g) . ($unit !== '' ? ' ' . $unit : '');
        }
        try { $expr = self::translate((string)$m['formula'], $names); } catch (Throwable) { return null; }
        $factor = (float)$m['out_factor'];
        if (abs($factor - 1.0) > 1e-12) $expr = '(' . $expr . ') * ' . self::num($factor);
        try { $expected = RitaExpression::evaluate((string)$m['formula'], $vars) * $factor; } catch (Throwable) { return null; }
        if (!is_finite($expected)) return null;
        $id = (string)$m['id'];
        $body = 'fn ' . $id . '(' . implode(', ', $args) . ') -> float {' . "\n" . implode("\n", $locals) . ($locals ? "\n" : '') . '  return ' . $expr . "\n}";
        $call = $id . '(' . implode(', ', array_fill(0, count($args), '2.0')) . ')';
        $tol = max(1e-9, abs($expected) * 1e-9);
        $tests = 'test "' . mb_strtolower((string)$m['title_ru']) . '" { assert_true(abs(' . $call . ' - ' . self::num($expected, 17) . ') < ' . self::num($tol, 3) . ') }';
        $w = static fn(string $k) => (string)($doc[$k] ?? $k);
        $about = (string)$m['formula_ru'] . ($m['out_unit'] !== '' ? ', ' . $w('doc.result') . ' ' . $m['out_unit'] : '') . '. ' . $w('doc.inputs') . ': ' . implode('; ', $docIn) . '.'
            . ($docParam ? ' ' . $w('doc.assume') . ': ' . implode('; ', $docParam) . '.' : '') . ($m['source_ru'] !== '' ? ' ' . $w('doc.source') . ': ' . $m['source_ru'] . '.' : '');
        $stems = [];
        $stop = array_filter(explode('|', (string)($doc['stop'] ?? '')));
        foreach (preg_split('/[^\p{L}]+/u', mb_strtolower((string)$m['title_ru'] . ' ' . str_replace(['+', '|'], ' ', (string)$m['goal']))) ?: [] as $w)
            if (mb_strlen($w) >= 4 && !array_filter($stop, static fn($st) => str_starts_with($w, $st))) $stems[mb_substr($w, 0, 5)] = true;
        return ['id' => $id, 'title' => (string)$m['title_ru'], 'words' => implode(' ', array_keys($stems)), 'body' => $body, 'tests' => $tests, 'about' => $about];
    }

    /** Имя величины по смыслу и как её назвать человеку: основа из подсказок, известная rita_code_word; иначе — символ. → [имя, слово] */
    private static function name(string $hint, string $sym, array $words): array
    {
        $low = mb_strtolower($hint);
        foreach ($words as $w) if ($w['stem'] !== '' && mb_strpos($low, mb_strtolower((string)$w['stem'])) !== false)
            return [strtolower((string)preg_replace('/(?<!^)[A-Z]/', '_$0', (string)$w['en'])), (string)($w['note_ru'] ?? '')];
        $s = strtolower((string)preg_replace('/[^A-Za-z0-9]/', '', $sym));
        return [$s === '' ? 'x' : (ctype_digit($s[0]) ? 'v' . $s : $s), ''];
    }

    private static function unique(string $name, array $taken): string
    {
        $base = $name; $i = 2;
        while (in_array($name, $taken, true)) $name = $base . '_' . $i++;
        return $name;
    }

    /** Число для кода: всегда с точкой (целочисленное деление в C/C++ не должно сработать). */
    public static function num(float $x, int $digits = 12): string
    {
        $s = sprintf('%.' . $digits . 'g', $x);
        if (str_contains($s, 'e')) { [$mant, $exp] = explode('e', $s); if (!str_contains($mant, '.')) $mant .= '.0'; return '(' . $mant . ' * pow(10.0, ' . (int)$exp . '.0))'; }
        return str_contains($s, '.') ? $s : $s . '.0';
    }

    /** Формула RitaExpression → выражение языка сущностей: символы → имена, «^» → pow(a, b), pi → pi(). */
    public static function translate(string $src, array $names, array $fns = []): string
    {
        preg_match_all('/\s*(\d+(?:\.\d+)?(?:[eE][-+]?\d+)?|[A-Za-z_][A-Za-z_0-9]*|\*\*|[-+*\/^(),])/', $src, $mm);
        $tokens = $mm[1]; $pos = 0;
        if (implode('', $tokens) !== preg_replace('/\s+/', '', $src)) throw new RuntimeException('tokens');
        $peek = function () use (&$tokens, &$pos) { return $tokens[$pos] ?? null; };
        $next = function () use (&$tokens, &$pos) { return $tokens[$pos++] ?? null; };
        $expr = null;
        $prim = function () use (&$prim, &$expr, $peek, $next, $names, $fns): string {
            $t = $next();
            if ($t === null) throw new RuntimeException('end');
            if ($t === '(') { $e = $expr(0); if ($next() !== ')') throw new RuntimeException(')'); return '(' . $e . ')'; }
            if ($t === '-') return '(-' . $prim() . ')';
            if (preg_match('/^\d/', $t)) return self::num((float)$t);
            if ($t === 'pi') return 'pi()';
            if ($peek() === '(') {
                if (!in_array($t, self::FUNCS, true) && !isset($fns[$t])) throw new RuntimeException('fn ' . $t);
                $t = $fns[$t] ?? $t;
                $next(); $a = [$expr(0)];
                while ($peek() === ',') { $next(); $a[] = $expr(0); }
                if ($next() !== ')') throw new RuntimeException(')');
                return $t . '(' . implode(', ', $a) . ')';
            }
            if (!isset($names[$t])) throw new RuntimeException('var ' . $t);
            return $names[$t];
        };
        $prec = ['+' => 1, '-' => 1, '*' => 2, '/' => 2, '^' => 3, '**' => 3];
        $expr = function (int $min) use (&$expr, $prim, $peek, $next, $prec): string {
            $left = $prim();
            while (($op = $peek()) !== null && isset($prec[$op]) && $prec[$op] >= $min) {
                $next();
                $pow = $op === '^' || $op === '**';
                $right = $expr($pow ? $prec[$op] : $prec[$op] + 1);
                $left = $pow ? 'pow(' . $left . ', ' . $right . ')' : $left . ' ' . $op . ' ' . $right;
            }
            return $left;
        };
        $out = $expr(0);
        if ($pos !== count($tokens)) throw new RuntimeException('tail');
        return $out;
    }
}
