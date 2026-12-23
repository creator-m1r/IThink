<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaEquation.php';

/**
 * Комбинаторика, прогрессии, статистика, вероятность (Rita/docs/38-EQUATIONS.md, раздел «Дискретная математика»;
 * D-240l). Числа — точные (дроби RitaArith, большие целые — строкой); ответ проверяется независимо:
 *   n!, P, A, C       — формула; при n ≤ 9 — перебором всех расстановок и выборок;
 *   прогрессии        — формула n-го члена и суммы; сверка — членами подряд;
 *   статистика        — медиана, мода, размах, дисперсия, отклонение; среднее — общей рамкой математики;
 *   вероятность       — кубики, монеты, урна: благоприятные / все — формулой и перебором исходов.
 * Не узнала — null (решают другие); узнала, но не по силам — честный отказ.
 */
final class RitaDiscrete
{
    /** @var list<string> */
    private array $steps = [];

    public function solve(string $text): ?array
    {
        $t = mb_strtolower(str_replace(['ё', '−', '–'], ['е', '-', '-'], $text));
        $this->steps = [];
        try {
            return $this->factorial($t) ?? $this->combinatorics($t) ?? $this->progression($t) ?? $this->statistics($t) ?? $this->probability($t);
        } catch (Throwable $e) {
            return ['ok' => false, 'kind' => 'calculus', 'answer' => 'Такую задачу я пока не умею решать: ' . $e->getMessage() . '.', 'steps' => $this->steps];
        }
    }

    private function done(string $kind, string $answer): array { return ['ok' => true, 'kind' => $kind, 'answer' => 'Ответ: ' . $answer . '.', 'steps' => $this->steps]; }

    // ── Большие целые (строкой) ─────────────────────────────────────────────────────────────────────────────────

    private static function mulSmall(string $a, int $m): string
    {
        $carry = 0; $out = '';
        for ($i = strlen($a) - 1; $i >= 0; $i--) { $v = (int)$a[$i] * $m + $carry; $out = ($v % 10) . $out; $carry = intdiv($v, 10); }
        while ($carry > 0) { $out = ($carry % 10) . $out; $carry = intdiv($carry, 10); }
        return ltrim($out, '0') ?: '0';
    }
    private static function divSmall(string $a, int $d): string
    {
        $out = ''; $r = 0;
        for ($i = 0; $i < strlen($a); $i++) { $r = $r * 10 + (int)$a[$i]; $out .= intdiv($r, $d); $r %= $d; }
        if ($r !== 0) throw new LogicException('деление не нацело');
        return ltrim($out, '0') ?: '0';
    }
    private static function fact(int $n): string { $r = '1'; for ($i = 2; $i <= $n; $i++) $r = self::mulSmall($r, $i); return $r; }
    /** A(n, k) = n·(n−1)·…·(n−k+1). */
    private static function arr(int $n, int $k): string { $r = '1'; for ($i = 0; $i < $k; $i++) $r = self::mulSmall($r, $n - $i); return $r; }
    /** C(n, k): по шагам r·(n−i)/(i+1) — каждый шаг нацело. */
    private static function comb(int $n, int $k): string { $k = min($k, $n - $k); $r = '1'; for ($i = 0; $i < $k; $i++) $r = self::divSmall(self::mulSmall($r, $n - $i), $i + 1); return $r; }
    private static function big(string $s): string { return strlen($s) <= 4 ? $s : preg_replace('/\B(?=(\d{3})+(?!\d))/', ' ', $s); }

    /** Перебор: сколько упорядоченных (A) или неупорядоченных (C) выборок k из n — для сверки. */
    private static function count(int $n, int $k, bool $ordered): int
    {
        $c = 0;
        $rec = function (array $used, int $start, int $left) use (&$rec, &$c, $n, $ordered) {
            if ($left === 0) { $c++; return; }
            for ($i = $ordered ? 0 : $start; $i < $n; $i++) { if (isset($used[$i])) continue; $used[$i] = true; $rec($used, $i + 1, $left - 1); unset($used[$i]); }
        };
        $rec([], 0, $k);
        return $c;
    }

    // ── Факториал и комбинаторика ───────────────────────────────────────────────────────────────────────────────

    private function factorial(string $t): ?array
    {
        if (!preg_match('/(\d+)\s*!|факториал\w*\s+(?:числа\s+)?(\d+)/u', $t, $m)) return null;
        $n = (int)($m[1] !== '' ? $m[1] : $m[2]);
        if ($n > 1000) throw new RuntimeException('факториал больше 1000! не считаю — число слишком длинное');
        $this->steps[] = "{$n}! = 1·2·…·{$n}";
        return $this->done('combinatorics', "{$n}! = " . self::big(self::fact($n)));
    }

    private function combinatorics(string $t): ?array
    {
        $n = $k = null; $kind = null;
        // «A(1; 2)» у точки, «C(0; 3)» у центра — координаты, не размещения и сочетания.
        if (preg_match('/точк|вектор|отрез|треугольн|координат|прям\w+\s|окружност|центр/u', $t)) $t = preg_replace('/\b[ac]\s*\(\s*-?\d[^)]*\)/u', ' ', $t);
        if (preg_match('/сочетани\w*\s+из\s+(\d+)\s+(?:элемент\w*\s+)?по\s+(\d+)|\bc\s*\(\s*(\d+)\s*[,;]\s*(\d+)\s*\)/u', $t, $m)) { $kind = 'C'; [$n, $k] = $m[1] !== '' ? [$m[1], $m[2]] : [$m[3], $m[4]]; }
        elseif (preg_match('/размещени\w*\s+из\s+(\d+)\s+(?:элемент\w*\s+)?по\s+(\d+)|\ba\s*\(\s*(\d+)\s*[,;]\s*(\d+)\s*\)/u', $t, $m)) { $kind = 'A'; [$n, $k] = $m[1] !== '' ? [$m[1], $m[2]] : [$m[3], $m[4]]; }
        elseif (preg_match('/перестанов\w*\s+из\s+(\d+)/u', $t, $m)) { $kind = 'P'; $n = $m[1]; $k = $m[1]; }
        elseif (preg_match('/сколькими\s+способами/u', $t)) {
            preg_match_all('/\d+/', $t, $nm); $nums = array_map('intval', $nm[0]);
            if (preg_match('/(расстав|рассад|постро|выстро|упорядоч|разлож\w*\s+по\s+порядку|переставит)/u', $t) && count($nums) === 1) { $kind = 'P'; $n = $k = $nums[0]; }
            // «выбрать старосту и заместителя из 25» — разные должности: размещение по числу должностей.
            elseif (count($nums) === 1 && preg_match('/выбрат\w*\s+((?:\p{L}+(?:\s+\p{L}+)?\s*(?:,|\s+и\s+)\s*)+\p{L}+(?:\s+\p{L}+)?)\s+из\s+\d+/u', $t, $rm)) {
                $kind = 'A'; $n = $nums[0]; $k = count(preg_split('/\s*,\s*|\s+и\s+/u', $rm[1]));
            }
            elseif (preg_match('/(выбрат|составит|отобрат|взять)/u', $t) && count($nums) === 2) {
                $ordered = (bool)preg_match('/(порядок\s+важен|по\s+порядку|на\s+разные\s+должност|первое|второе|места|призов\w*\s+мест|председател|капитан\w*\s+и)/u', $t) && !preg_match('/порядок\s+не\s+важен/u', $t);
                $kind = $ordered ? 'A' : 'C'; $n = max($nums); $k = min($nums);
            }
        }
        if ($kind === null) return null;
        $n = (int)$n; $k = (int)$k;
        if ($k > $n) throw new RuntimeException("выбрать {$k} из {$n} нельзя: {$k} больше {$n}");
        if ($n > 500) throw new RuntimeException('слишком большое n для точного счёта');
        [$val, $formula, $name] = match ($kind) {
            'C' => [self::comb($n, $k), "C({$n}, {$k}) = {$n}!/({$k}!·" . ($n - $k) . "!)", 'сочетания — порядок не важен'],
            'A' => [self::arr($n, $k), "A({$n}, {$k}) = {$n}!/" . ($n - $k) . "!", 'размещения — порядок важен'],
            'P' => [self::fact($n), "P({$n}) = {$n}!", 'перестановки — все элементы по порядку'],
        };
        $this->steps[] = $name; $this->steps[] = $formula . ' = ' . self::big($val);
        if ($n <= 9) {
            $bf = self::count($n, $k, $kind !== 'C');
            if ((string)$bf !== $val) throw new LogicException('формула не сошлась с перебором');
            $this->steps[] = 'сверка перебором всех ' . ($kind === 'C' ? 'выборок' : 'расстановок') . ': ' . $bf;
        }
        return $this->done('combinatorics', self::big($val));
    }

    // ── Прогрессии ──────────────────────────────────────────────────────────────────────────────────────────────

    private function progression(string $t): ?array
    {
        if (!preg_match('/(?<!\p{L})прогресси/u', $t)) return null;
        $geo = (bool)preg_match('/геометрическ/u', $t);
        $num = '(-?\d+(?:[.,]\d+)?(?:\/\d+)?)';
        $q = fn(string $s) => RitaPerceive::fraction(str_replace(',', '.', $s));
        // Первый член и разность (знаменатель) — явно или по первым членам «2, 5, 8, …».
        $first = preg_match("/(?:a|b)\s*_?1\s*=\s*{$num}|перв\w*\s+член\w*\s+(?:равен\s+)?{$num}/u", $t, $m) ? $q($m[1] !== '' ? $m[1] : $m[2]) : null;
        $step = preg_match("/\b" . ($geo ? 'q' : 'd') . "\s*=\s*{$num}|" . ($geo ? 'знаменател' : 'разност') . "\w*\s+(?:равн\w+\s+)?{$num}/u", $t, $m) ? $q($m[1] !== '' ? $m[1] : $m[2]) : null;
        if (($first === null || $step === null) && preg_match("/{$num}\s*[,;]\s*{$num}\s*[,;]\s*{$num}/u", $t, $m)) {
            [$x1, $x2, $x3] = [$q($m[1]), $q($m[2]), $q($m[3])];
            $first = $x1;
            $step = $geo ? ($x1[0] === 0 ? null : RitaArith::op('/', $x2, $x1)) : RitaArith::op('-', $x2, $x1);
            $chk = $geo ? RitaArith::op('*', $x2, $step ?? [0, 1]) : RitaArith::op('+', $x2, $step);
            if ($step === null || $chk !== $x3) throw new RuntimeException('первые члены не образуют ' . ($geo ? 'геометрическую' : 'арифметическую') . ' прогрессию');
            $this->steps[] = 'по первым членам: ' . ($geo ? 'q = ' : 'd = ') . RitaArith::text($step);
        }
        if ($first === null || $step === null) throw new RuntimeException('нужны первый член и ' . ($geo ? 'знаменатель q' : 'разность d'));
        if (!preg_match('/(сумм\w*\s+(?:перв\w*\s+)?(\d+)|s\s*_?(\d+)|(\d+)\s*-?\s*(?:й|ый|ой|ий)?\s+член|(?:a|b)\s*_?(\d+)\b(?!\s*=))/u', $t, $m)) throw new RuntimeException('не поняла, что найти: член с каким номером или сумму скольких членов');
        $sum = $m[2] !== '' || ($m[3] ?? '') !== '';
        $n = (int)($m[2] !== '' ? $m[2] : (($m[3] ?? '') !== '' ? $m[3] : (($m[4] ?? '') !== '' ? $m[4] : $m[5])));
        if ($n < 1 || $n > 10000) throw new RuntimeException('номер члена — от 1 до 10000');
        $pow = function (array $b, int $e): array { $r = [1, 1]; for ($i = 0; $i < $e; $i++) $r = RitaArith::op('*', $r, $b); return $r; };
        if ($geo) {
            $an = RitaArith::op('*', $first, $pow($step, $n - 1));
            $Sn = $step === [1, 1] ? RitaArith::op('*', $first, [$n, 1]) : RitaArith::op('/', RitaArith::op('*', $first, RitaArith::op('-', $pow($step, $n), [1, 1])), RitaArith::op('-', $step, [1, 1]));
            $this->steps[] = $sum ? "S_n = b_1·(qⁿ − 1)/(q − 1), n = {$n}" : "b_n = b_1·qⁿ⁻¹, n = {$n}";
        } else {
            $an = RitaArith::op('+', $first, RitaArith::op('*', $step, [$n - 1, 1]));
            $Sn = RitaArith::op('/', RitaArith::op('*', RitaArith::op('+', $first, $an), [$n, 1]), [2, 1]);
            $this->steps[] = $sum ? "S_n = (a_1 + a_n)·n/2, a_n = a_1 + (n − 1)·d, n = {$n}" : "a_n = a_1 + (n − 1)·d, n = {$n}";
        }
        // Сверка — членами подряд.
        $x = $first; $s = [0, 1];
        for ($i = 1; $i <= $n; $i++) { $s = RitaArith::op('+', $s, $x); if ($i < $n) $x = $geo ? RitaArith::op('*', $x, $step) : RitaArith::op('+', $x, $step); }
        if ($x !== $an || $s !== $Sn) throw new LogicException('формула прогрессии не сошлась со счётом подряд');
        $this->steps[] = 'сверка: члены подряд дают то же';
        $L = $geo ? 'b' : 'a';
        return $this->done('progression', $sum ? "S_{$n} = " . RitaArith::text($Sn) : "{$L}_{$n} = " . RitaArith::text($an));
    }

    // ── Статистика ──────────────────────────────────────────────────────────────────────────────────────────────

    private function statistics(string $t): ?array
    {
        if (!preg_match('/(?<!\p{L})(медиан|мод[ауы](?!\p{L})|размах|дисперси|стандартн\w*\s+отклонени|среднеквадратич)/u', $t, $what)) return null;
        // Числа набора — после двоеточия или «чисел»; дроби с запятой — через «;».
        $part = preg_match('/(?:чисел|ряда|набора|выборки|данных|:)\s*(.+)$/u', $t, $m) ? $m[1] : $t;
        preg_match_all('/-?\d+(?:[.,]\d+)?/', str_contains($part, ';') ? str_replace(',', '.', $part) : $part, $nm);
        $xs = array_map(fn($s) => RitaPerceive::fraction(str_replace(',', '.', $s)), $nm[0]);
        if (count($xs) < 2) throw new RuntimeException('нужен набор хотя бы из двух чисел');
        $n = count($xs);
        $sorted = $xs; usort($sorted, fn($a, $b) => $a[0] * $b[1] <=> $b[0] * $a[1]);
        $this->steps[] = 'упорядочиваю: ' . implode(', ', array_map(fn($x) => RitaArith::text($x), $sorted));
        $mean = [0, 1]; foreach ($xs as $x) $mean = RitaArith::op('+', $mean, $x); $mean = RitaArith::op('/', $mean, [$n, 1]);
        $w = $what[1];
        if (str_starts_with($w, 'медиан')) {
            $med = $n % 2 ? $sorted[intdiv($n, 2)] : RitaArith::op('/', RitaArith::op('+', $sorted[$n / 2 - 1], $sorted[$n / 2]), [2, 1]);
            $this->steps[] = $n % 2 ? 'нечётное число значений — середина ряда' : 'чётное число значений — среднее двух средних';
            return $this->done('statistics', 'медиана ' . RitaArith::text($med));
        }
        if (str_starts_with($w, 'мод')) {
            $cnt = []; foreach ($xs as $x) $cnt[RitaArith::text($x)] = ($cnt[RitaArith::text($x)] ?? 0) + 1;
            $mx = max($cnt);
            if ($mx === 1) return $this->done('statistics', 'моды нет: все значения встречаются по одному разу');
            $modes = array_keys(array_filter($cnt, fn($c) => $c === $mx));
            $this->steps[] = "чаще всего — {$mx} раза";
            return $this->done('statistics', (count($modes) > 1 ? 'моды ' : 'мода ') . implode(', ', $modes));
        }
        if (str_starts_with($w, 'размах')) return $this->done('statistics', 'размах ' . RitaArith::text(RitaArith::op('-', end($sorted), $sorted[0])));
        // Дисперсия — среднее квадратов отклонений; сверка — среднее квадратов минус квадрат среднего.
        $var = [0, 1]; $sq = [0, 1];
        foreach ($xs as $x) { $d = RitaArith::op('-', $x, $mean); $var = RitaArith::op('+', $var, RitaArith::op('*', $d, $d)); $sq = RitaArith::op('+', $sq, RitaArith::op('*', $x, $x)); }
        $var = RitaArith::op('/', $var, [$n, 1]);
        if (RitaArith::op('-', RitaArith::op('/', $sq, [$n, 1]), RitaArith::op('*', $mean, $mean)) !== $var) throw new LogicException('дисперсия не сошлась двумя способами');
        $this->steps[] = 'среднее ' . RitaArith::text($mean) . '; дисперсия — среднее квадратов отклонений (сверка: среднее квадратов минус квадрат среднего)';
        if (str_starts_with($w, 'дисперси')) return $this->done('statistics', 'дисперсия ' . RitaArith::text($var));
        $sd = RitaEquation::numOp(RitaEquation::numQ([0, 1]), '+', (new ReflectionMethod(RitaEquation::class, 'sqrtN'))->invoke(null, RitaEquation::numQ($var)));
        return $this->done('statistics', 'стандартное отклонение ' . str_replace('-', '−', $sd['text']) . ($sd['exact'] === null ? ' ≈ ' . RitaEquation::approx($sd['approx']) : ''));
    }

    // ── Вероятность ─────────────────────────────────────────────────────────────────────────────────────────────

    private function probability(string $t): ?array
    {
        if (!preg_match('/(?<!\p{L})вероятност/u', $t)) return null;
        $words = ['один' => 1, 'одну' => 1, 'два' => 2, 'две' => 2, 'двух' => 2, 'трех' => 3, 'трёх' => 3, 'три' => 3, 'четыре' => 4, 'пять' => 5, 'шесть' => 6];
        $t2 = preg_replace_callback('/\b(' . implode('|', array_keys($words)) . ')\b/u', fn($m) => (string)$words[$m[1]], $t);
        // Кубики: «два игральных кубика, сумма очков равна 8», «кубик бросают, выпадет 6 / чётное / больше 4».
        if (preg_match('/кубик|кост[ьи]/u', $t2)) {
            $k = preg_match('/(\d+)\s+(?:игральн\w*\s+)?(?:кубик|кост)/u', $t2, $m) ? (int)$m[1] : (preg_match('/(\d+)\s+раз/u', $t2, $m) ? (int)$m[1] : 1);
            if ($k < 1 || $k > 4) throw new RuntimeException('считаю от одного до четырёх кубиков');
            $pred = null; $desc = '';
            if (preg_match('/сумм\w*\s+(?:выпавших\s+)?(?:очков\s+)?(?:будет\s+)?(?:равна\s+|равно\s+)?(больше|меньше|не\s+меньше|не\s+больше)?\s*(\d+)/u', $t2, $m)) {
                $v = (int)$m[2]; $op = trim(preg_replace('/\s+/', ' ', $m[1] ?? ''));
                $pred = fn(array $o) => match ($op) { 'больше' => array_sum($o) > $v, 'меньше' => array_sum($o) < $v, 'не меньше' => array_sum($o) >= $v, 'не больше' => array_sum($o) <= $v, default => array_sum($o) === $v };
                $desc = 'сумма очков ' . ($op === '' ? 'равна' : $op) . " {$v}";
            } elseif ($k === 1 && preg_match('/(чётн|четн|нечётн|нечетн)/u', $t2, $m)) {
                $even = !str_starts_with($m[1], 'не'); $pred = fn(array $o) => ($o[0] % 2 === 0) === $even; $desc = $even ? 'чётное число' : 'нечётное число';
            } elseif ($k === 1 && preg_match('/(больше|меньше)\s+(\d+)/u', $t2, $m)) {
                $v = (int)$m[2]; $gt = $m[1] === 'больше'; $pred = fn(array $o) => $gt ? $o[0] > $v : $o[0] < $v; $desc = "{$m[1]} {$v}";
            } elseif ($k === 1 && preg_match('/выпад\w*\s+(\d)|(\d)\s+очк/u', $t2, $m)) {
                $v = (int)($m[1] !== '' ? $m[1] : $m[2]); $pred = fn(array $o) => $o[0] === $v; $desc = "выпадет {$v}";
            }
            if ($pred === null) throw new RuntimeException('не поняла, какое событие у кубиков');
            $all = [[]]; for ($i = 0; $i < $k; $i++) { $nx = []; foreach ($all as $o) for ($f = 1; $f <= 6; $f++) $nx[] = [...$o, $f]; $all = $nx; }
            $fav = count(array_filter($all, $pred));
            $this->steps[] = "все исходы: 6^{$k} = " . count($all) . "; благоприятные ({$desc}) — перебором: {$fav}";
            return $this->prob($fav, count($all));
        }
        // Монеты: «монету бросают 3 раза, орёл выпадет ровно 2 раза / хотя бы один раз».
        if (preg_match('/монет/u', $t2)) {
            $n = preg_match('/(\d+)\s+(?:раз|брос)/u', $t2, $m) ? (int)$m[1] : (preg_match('/(\d+)\s+монет/u', $t2, $m) ? (int)$m[1] : 1);
            if ($n < 1 || $n > 20) throw new RuntimeException('считаю от одной до двадцати монет');
            $side = preg_match('/решк/u', $t2) ? 'решка' : 'орёл';
            if (preg_match('/ровно\s+(\d+)|(\d+)\s+(?:орл|орел|реш)/u', $t2, $m)) { $k = (int)($m[1] !== '' ? $m[1] : $m[2]); $pred = fn(int $c) => $c === $k; $desc = "ровно {$k}"; }
            elseif (preg_match('/хотя\s+бы\s+(?:\d+|один)/u', $t2)) { $pred = fn(int $c) => $c >= 1; $desc = 'хотя бы один раз'; }
            elseif (preg_match('/ни\s+разу|ни\s+одного/u', $t2)) { $pred = fn(int $c) => $c === 0; $desc = 'ни разу'; }
            elseif (preg_match('/(?:все|каждый)\s+раз|все\s+монет/u', $t2) || $n === 1) { $pred = fn(int $c) => $c === $n; $desc = $n === 1 ? 'выпадет' : 'все разы'; }
            else throw new RuntimeException('не поняла, сколько раз должна выпасть сторона монеты');
            $fav = 0; for ($mask = 0; $mask < 1 << $n; $mask++) if ($pred(substr_count(decbin($mask), '1'))) $fav++;
            $this->steps[] = "все исходы: 2^{$n} = " . (1 << $n) . "; благоприятные ({$side} {$desc}) — перебором: {$fav}";
            return $this->prob($fav, 1 << $n);
        }
        // Урна: «в урне 3 белых и 5 чёрных шаров, наугад вынимают 2 шара; оба белые / один белый».
        if (preg_match('/(\d+)\s+(\p{L}+)\s+и\s+(\d+)\s+(\p{L}+)\s+(?:шар|карандаш|конфет|билет|мяч)/u', $t2, $m)) {
            [$a, $ca, $b, $cb] = [(int)$m[1], $m[2], (int)$m[3], $m[4]];
            $k = preg_match('/(?:выним|берут|достают|вытаскив|извлек)\w*\s+(?:наугад\s+)?(\d+)/u', $t2, $mm) ? (int)$mm[1] : 1;
            $stem = fn(string $w) => mb_substr($w, 0, 4);
            $want = preg_match('/(оба|все|обе)\s+(\p{L}+)/u', $t2, $mw) ? [$k, $mw[2]] : (preg_match('/(\d+)\s+(\p{L}+)\s*$/u', trim($t2, ' ?.!'), $mw) ? [(int)$mw[1], $mw[2]] : (preg_match('/(?:будет|окажется|вынут|достанут)\s+(\p{L}+)/u', $t2, $mw) ? [$k === 1 ? 1 : null, $mw[1]] : null));
            if ($want === null || $want[0] === null) throw new RuntimeException('не поняла, какие шары должны оказаться');
            $col = $stem($want[1]) === $stem($ca) ? 'a' : ($stem($want[1]) === $stem($cb) ? 'b' : null);
            if ($col === null) throw new RuntimeException("не поняла цвет «{$want[1]}»");
            $j = $want[0]; $na = $col === 'a' ? $a : $b; $nb = $col === 'a' ? $b : $a;
            if ($k > $a + $b || $j > $k || $j > $na || $k - $j > $nb) return $this->prob(0, 1);
            $fav = self::mulBig(self::comb($na, $j), self::comb($nb, $k - $j)); $all = self::comb($a + $b, $k);
            $this->steps[] = "все выборки: C(" . ($a + $b) . ", {$k}) = {$all}; благоприятные: C({$na}, {$j})·C({$nb}, " . ($k - $j) . ") = {$fav}";
            if ($a + $b <= 12) {
                $bf = 0; $tot = 0;
                for ($mask = 0; $mask < 1 << ($a + $b); $mask++) { if (substr_count(decbin($mask), '1') !== $k) continue; $tot++; $pick = 0; for ($i = 0; $i < $na; $i++) if ($mask >> $i & 1) $pick++; if ($pick === $j) $bf++; }
                if ((string)$bf !== $fav || (string)$tot !== $all) throw new LogicException('формула не сошлась с перебором');
                $this->steps[] = 'сверка перебором всех выборок';
            }
            return $this->prob((int)$fav, (int)$all);
        }
        // Явно: «из 25 билетов 5 выигрышных», «в коробке 20 деталей, 3 бракованные».
        if (preg_match('/из\s+(\d+)\s+\p{L}+\s+(\d+)|(\d+)\s+\p{L}+[^.,]*?,\s*(?:из\s+них\s+)?(\d+)/u', $t2, $m)) {
            [$all, $fav] = $m[1] !== '' ? [(int)$m[1], (int)$m[2]] : [(int)$m[3], (int)$m[4]];
            if ($fav > $all || $all === 0) throw new RuntimeException('благоприятных больше, чем всех исходов');
            $this->steps[] = "классическая вероятность: благоприятные / все = {$fav}/{$all}";
            return $this->prob($fav, $all);
        }
        return null;
    }
    private static function mulBig(string $a, string $b): string { $r = '0'; $p = $a; for ($i = strlen($b) - 1; $i >= 0; $i--) { $r = self::addBig($r, self::mulSmall($p, (int)$b[$i])); $p .= '0'; } return ltrim($r, '0') ?: '0'; }
    private static function addBig(string $a, string $b): string
    {
        $out = ''; $c = 0; $i = strlen($a) - 1; $j = strlen($b) - 1;
        while ($i >= 0 || $j >= 0 || $c) { $v = ($i >= 0 ? (int)$a[$i--] : 0) + ($j >= 0 ? (int)$b[$j--] : 0) + $c; $out = ($v % 10) . $out; $c = intdiv($v, 10); }
        return $out;
    }
    private function prob(int $fav, int $all): array
    {
        $p = RitaArith::reduce($fav, $all);
        $txt = $p[1] === 1 ? (string)$p[0] : "{$p[0]}/{$p[1]}";
        $dec = $p[1] === 1 ? '' : ' ≈ ' . RitaEquation::approx($p[0] / $p[1]);
        return $this->done('probability', 'вероятность ' . $txt . $dec);
    }
}
