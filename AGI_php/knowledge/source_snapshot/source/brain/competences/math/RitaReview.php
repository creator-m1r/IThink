<?php
declare(strict_types=1);

require_once __DIR__ . '/../../reasoning/RitaProblem.php';
require_once __DIR__ . '/RitaAlgebra.php';
require_once __DIR__ . '/RitaKinds.php';

/**
 * Рита проверяет человека (Rita/docs/37-SOLUTION.md, разделы 12–13): «реши сам» — проверка шага, разбор чужого
 * решения — поиск первой ошибки. Ошибка не угадывается: перебираются типичные промахи (перевёрнутая формула, перевод
 * единиц, не та величина, процент вместо нового значения, знак неравенства, забытые 2a и корень), и называется тот,
 * чьё число совпало с числом человека. Ничего не совпало — честно: «ошибка в вычислении, проверь арифметику».
 */
final class RitaReview
{
    private const TOL = 0.005;
    private const UNIT_SLIPS = [[1000, 'в 1000 раз (километры и метры, килограммы и граммы)'], [100, 'в 100 раз (метры и сантиметры, проценты)'], [60, 'в 60 раз (часы и минуты, минуты и секунды)'],
        [3600, 'в 3600 раз (часы и секунды)'], [3.6, 'в 3,6 раза (км/ч и м/с)'], [10, 'в 10 раз']];

    public function __construct(private RitaProblem $r) {}

    private static function close(float $a, float $b): bool { return abs($a - $b) <= self::TOL * max(abs($b), 1e-9); }

    /** Числа строки: «v = 120 / 2 = 60 км/ч» → последнее число с единицей, если есть; «x = 2; x = 3» → все числа после «=». */
    public static function numbers(string $line): array
    {
        preg_match_all('/[−-]?\d+(?:[.,]\d+)?/u', str_replace(' ', '', preg_replace('/(\d)\s+(?=\d{3}\b)/u', '$1', $line) ?? $line), $m);
        return array_map(static fn($x) => (float)str_replace([',', '−'], ['.', '-'], $x), $m[0]);
    }

    /** Значение человека в СИ: с единицей — по ней; без — в единице, в которой Рита показала бы этот шаг. */
    private function userValue(array $p, string $id, string $text): ?array
    {
        $m = $this->r->measure($text);
        if ($m !== null) return ['si' => $m[0], 'dimv' => $m[1], 'unit' => true];
        $n = self::numbers($text); if ($n === []) return null;
        $concept = explode('@', $id)[0];
        $u = $this->r->unitFor($p, $concept);
        return ['si' => end($n) * (float)$u['factor'], 'dimv' => $this->r->quantity($concept)['dimv'], 'unit' => false];
    }

    // ── Задача о величинах ──────────────────────────────────────────────────────────────────────────────────────

    /**
     * Диагноз шага: почему число человека не равно верному. → { verdict: correct|wrong, note, cause } ($link — звено пути,
     * $values — верные значения цепочки, $user — значение человека в СИ).
     */
    public function diagnoseLink(array $p, array $link, array $values, array $user): array
    {
        $r = $this->r; $out = $link['out']; $expect = $values[$out]; $concept = explode('@', $out)[0];
        $title = $r->title($p, $out); $sym = $r->symbol($p, $out);
        $right = $r->say($p, $concept, $expect);
        if ($user['dimv'] !== $r->quantity($concept)['dimv']) return ['verdict' => 'wrong', 'cause' => 'dims', 'note' => "Единица не та: {$title} измеряется в единицах вида «" . $r->siUnit($concept) . '», а в ответе — величина другой размерности.'];
        if (self::close($user['si'], $expect)) return ['verdict' => 'correct', 'cause' => null, 'note' => "Верно: {$sym} = {$right}."];
        foreach (self::UNIT_SLIPS as [$k, $why]) foreach ([$k, 1 / $k] as $f) if (self::close($user['si'], $expect * $f)) {
            return ['verdict' => 'wrong', 'cause' => 'units', 'note' => "Ошибка в единицах: число отличается от верного {$why}. Переведи величины в одинаковые единицы до вычисления."];
        }
        if ($link['how'] === 'law') {
            $d = $r->derive($link['law'], $link['symbol']);
            // Искажённую формулу человек считает в единицах задачи (120 км · 2 ч = 240), а не в СИ — так и сверяем.
            $disp = fn(string $id, float $v) => $v / (float)$r->unitFor($p, explode('@', $id)[0])['factor'];
            $vars = []; foreach ($link['map'] as $s => $id) $vars[$s] = $disp($id, $values[$id]);
            $mine = $disp($out, $user['si']);
            if ($d['tree'] !== null) foreach (self::variants($d['tree']) as [$tree, $what]) {
                try { $v = RitaAlgebra::value($tree, $vars); } catch (InvalidArgumentException) { continue; }
                if (self::close($mine, $v)) return ['verdict' => 'wrong', 'cause' => 'formula', 'note' => "Неверно выражено неизвестное: {$what}. По закону «" . $r->law($link['law'])['name_ru'] . "» ({$d['law']}) верно {$d['formula']}."];
            }
            // Не та величина: вместо одного из данных взято другое той же размерности (s₁ вместо s₂).
            foreach ($link['map'] as $s => $id) foreach ($values as $other => $ov) {
                if ($other === $id || explode('@', $other)[0] !== explode('@', $id)[0] && $r->quantity(explode('@', $other)[0])['dimv'] !== $r->quantity(explode('@', $id)[0])['dimv']) continue;
                $v2 = $vars; $v2[$s] = $disp($other, $ov);
                try { $v = $d['tree'] !== null ? RitaAlgebra::value($d['tree'], $v2) : null; } catch (InvalidArgumentException) { continue; }
                if ($v !== null && self::close($mine, $v)) return ['verdict' => 'wrong', 'cause' => 'input', 'note' => 'Взята не та величина: ' . $r->title($p, $other) . ' ' . $r->symbol($p, $other) . ' вместо ' . $r->title($p, $id) . ' ' . $r->symbol($p, $id) . '.'];
            }
        }
        if ($link['how'] === 'change') {
            $c = $p['changes'][$link['change']]; $base = $values[$link['inputs'][0]];
            if ($c['op'] === 'mul') {
                if (self::close($user['si'], $base * abs($c['by'] - 1))) return ['verdict' => 'wrong', 'cause' => 'percent', 'note' => 'Найдено только изменение, а нужно новое значение: к исходному надо ' . ($c['by'] > 1 ? 'прибавить' : 'вычесть из исходного') . ' это изменение — то есть умножить на ' . RitaCore::fmt($c['by']) . '.'];
                if (self::close($user['si'], $base * (2 - $c['by']))) return ['verdict' => 'wrong', 'cause' => 'sign', 'note' => 'Перепутаны увеличение и уменьшение: «' . $c['src'] . '».'];
                if (self::close($user['si'], $base / $c['by'])) return ['verdict' => 'wrong', 'cause' => 'formula', 'note' => 'Разделено на ' . RitaCore::fmt($c['by']) . ', а нужно умножить: «' . $c['src'] . '».'];
                // «60 + 20 = 80»: проценты прибавлены как число в единицах величины.
                $f = (float)$r->unitFor($p, $concept)['factor']; $pct = abs($c['by'] - 1) * 100;
                if (self::close($user['si'] / $f, $base / $f + ($c['by'] > 1 ? $pct : -$pct))) return ['verdict' => 'wrong', 'cause' => 'percent', 'note' => RitaCore::fmt($pct) . ' % прибавлены как ' . RitaCore::fmt($pct) . ' единиц, а процент — сотая часть величины: ' . RitaCore::fmt($pct) . ' % от ' . $r->say($p, $concept, $base) . ' — это ' . $r->say($p, $concept, $base * abs($c['by'] - 1)) . '.'];
            }
        }
        return ['verdict' => 'wrong', 'cause' => 'arithmetic', 'note' => "Число не совпало ни с верным, ни с типичной ошибкой — проверь вычисление. Подсказка: {$title} находится по формуле " . ($link['how'] === 'law' ? $r->derive($link['law'], $link['symbol'])['formula'] : 'из условия') . '.'];
    }

    /** Типичные искажения формулы: смена деления на умножение и обратно, переворот дроби, смена знака сложения. */
    private static function variants(array $t): array
    {
        $out = [];
        $walk = function (array $node, callable $rebuild) use (&$walk, &$out) {
            if ($node[0] === 'o') {
                [, $o, $l, $r] = $node;
                if ($o === '/') { $out[] = [$rebuild(['o', '*', $l, $r]), 'умножено вместо деления']; $out[] = [$rebuild(['o', '/', $r, $l]), 'дробь перевёрнута — делимое и делитель поменяны местами']; }
                if ($o === '*') $out[] = [$rebuild(['o', '/', $l, $r]), 'разделено вместо умножения'];
                if ($o === '+') $out[] = [$rebuild(['o', '-', $l, $r]), 'вычтено вместо сложения'];
                if ($o === '-') $out[] = [$rebuild(['o', '+', $l, $r]), 'сложено вместо вычитания'];
                if ($o === '^') $out[] = [$rebuild($l), 'забыта степень'];
                $walk($l, fn($x) => $rebuild(['o', $o, $x, $r]));
                $walk($r, fn($x) => $rebuild(['o', $o, $l, $x]));
            } elseif ($node[0] === 'f' && $node[1] === 'sqrt') { $out[] = [$rebuild($node[2]), 'забыт корень']; $walk($node[2], fn($x) => $rebuild(['f', 'sqrt', $x])); }
        };
        $walk($t, static fn($x) => $x);
        return $out;
    }

    // ── Проверка шага («реши сам») ──────────────────────────────────────────────────────────────────────────────

    /**
     * Шаг человека. Задача о величинах — по звену способа; уравнение, система, неравенство, проценты — по ответу.
     * → { verdict: correct|wrong|unparsed, note, step, of, final }
     */
    public function check(array $plan, array $results, array $solution, int $method, int $step, string $answer): array
    {
        $answer = trim($answer);
        if ($answer === '') return ['verdict' => 'unparsed', 'note' => 'Введи число (можно с единицей), например «60 км/ч».'];
        if (($plan[0]['op'] ?? '') === 'model') {
            $p = $plan[0]['problem']; $verify = null; foreach ($plan as $s) if ($s['op'] === 'verify') $verify = $s;
            $main = array_values(array_map(static fn($s) => $s['link'], array_filter($plan, static fn($s) => $s['op'] === 'law')));
            $chains = [$main, ...($verify['variants'] ?? [])];
            $chain = $chains[$method] ?? $main;
            if (!isset($chain[$step])) return ['verdict' => 'unparsed', 'note' => 'Такого шага нет.'];
            $values = $this->r->evaluate($p, $chain); $link = $chain[$step];
            $user = $this->userValue($p, $link['out'], $answer);
            if ($user === null) return ['verdict' => 'unparsed', 'note' => 'Не нашла в ответе числа.'];
            return $this->diagnoseLink($p, $link, $values, $user) + ['step' => $step, 'of' => count($chain), 'final' => $step === count($chain) - 1];
        }
        return $this->checkFinal($plan, $results, $answer) + ['step' => 0, 'of' => 1, 'final' => true];
    }

    /** Ответ уравнения, системы, неравенства, процентов — с типичными ошибками своего вида. */
    private function checkFinal(array $plan, array $results, string $answer): array
    {
        $s = $plan[0]; $res = $results[0] ?? []; $nums = self::numbers($answer);
        $set = static function (array $a, array $b): bool { if (count($a) !== count($b)) return false; sort($a); sort($b); foreach ($a as $k => $v) if (!self::close($v, $b[$k])) return false; return true; };
        switch ($s['op']) {
            case 'solve':
                $roots = $res['roots'] ?? [];
                if ($set($nums, $roots)) return ['verdict' => 'correct', 'note' => 'Верно: ' . ($res['summary'] ?? '')];
                $poly = RitaAlgebra::polynomial((string)$s['expr'], $s['vars'][0] ?? 'x', $s['fixed'] ?? []);
                if ($poly !== null && $poly[0] != 0.0) {
                    [$a, $b, $c] = $poly; $D = $b * $b - 4 * $a * $c;
                    $wrong = [['знак перед b: корни считаются по (−b ± √D) / 2a', $D >= 0 ? [($b + sqrt($D)) / (2 * $a), ($b - sqrt($D)) / (2 * $a)] : []],
                        ['забыто 2 в знаменателе: (−b ± √D) / 2a', $D >= 0 ? [(-$b + sqrt($D)) / $a, (-$b - sqrt($D)) / $a] : []],
                        ['забыт корень из D: (−b ± √D) / 2a', [(-$b + $D) / (2 * $a), (-$b - $D) / (2 * $a)]],
                        ['дискриминант со знаком «+»: D = b² − 4ac', ($b * $b + 4 * $a * $c) >= 0 ? [(-$b + sqrt($b * $b + 4 * $a * $c)) / (2 * $a), (-$b - sqrt($b * $b + 4 * $a * $c)) / (2 * $a)] : []]];
                    foreach ($wrong as [$why, $cand]) if ($cand !== [] && $set($nums, $cand)) return ['verdict' => 'wrong', 'note' => "Ошибка: {$why}."];
                    if (count($nums) === 1 && count($roots) === 2 && (self::close($nums[0], $roots[0]) || self::close($nums[0], $roots[1]))) return ['verdict' => 'wrong', 'note' => 'Найден только один корень, а их два: D > 0.'];
                }
                return ['verdict' => 'wrong', 'note' => 'Корни не совпали — проверь подстановкой: верный корень обращает уравнение в верное равенство.'];
            case 'system':
                // Значения сравниваются по именам («x = 3, y = 2»); без имён — по порядку неизвестных.
                $x = $res['x'] ?? []; $vars = $s['data']['vars']; $given = [];
                if (preg_match_all('/([A-Za-z]\w*)\s*=\s*([−-]?\d+(?:[.,]\d+)?)/u', $answer, $mm, PREG_SET_ORDER)) foreach ($mm as $g) $given[$g[1]] = (float)str_replace([',', '−'], ['.', '-'], $g[2]);
                else foreach ($nums as $k => $v) if (isset($vars[$k])) $given[$vars[$k]] = $v;
                $ok = count($given) === count($vars) && $x !== [];
                foreach ($vars as $k => $v) if (!isset($given[$v]) || !self::close($given[$v], $x[$k] ?? NAN)) $ok = false;
                if ($ok) return ['verdict' => 'correct', 'note' => 'Верно: ' . $res['summary']];
                if ($x !== [] && $set(array_values($given), $x)) return ['verdict' => 'wrong', 'note' => 'Числа верные, но перепутаны неизвестные: ' . implode(', ', array_map(fn($v, $k) => "{$v} = " . RitaCore::fmt($x[$k]), $vars, array_keys($vars))) . '.'];
                return ['verdict' => 'wrong', 'note' => 'Значения не совпали. Подставь их в каждое уравнение: где равенство не выполняется — там ошибка.'];
            case 'percent':
                $v = $res['value'] ?? null; $q = $s['data'];
                if ($v !== null && $nums !== [] && self::close(end($nums), $v)) return ['verdict' => 'correct', 'note' => 'Верно: ' . $res['summary']];
                $u = $nums === [] ? null : end($nums);
                if ($u !== null && $q['kind'] === 'change' && self::close($u, $q['a'] * (1 + ($q['up'] ? -1 : 1) * $q['p'] / 100))) return ['verdict' => 'wrong', 'note' => 'Проценты посчитаны от полученного значения, а они считались от исходного. Раздели полученное на ' . RitaCore::fmt(1 + ($q['up'] ? 1 : -1) * $q['p'] / 100) . '.'];
                if ($u !== null && $v !== null && (self::close($u, $v * 100) || self::close($u, $v / 100))) return ['verdict' => 'wrong', 'note' => 'Ошибка в 100 раз: процент — сотая часть, p % = p / 100.'];
                return ['verdict' => 'wrong', 'note' => 'Не совпало. Определи, что принято за 100 %, и составь пропорцию.'];
            case 'inequality':
                $norm = static fn(string $x) => str_replace([' ', 'x∈', 'inf', '-'], ['', '', '∞', '−'], mb_strtolower($x));
                $right = $res['intervals']['text'] ?? '';
                if ($norm($answer) !== '' && str_contains($norm($right), $norm(preg_replace('/^.*?(?=[\(\[∅{])/u', '', $answer) ?? $answer))) return ['verdict' => 'correct', 'note' => 'Верно: ' . $res['summary']];
                $flip = ['<' => '>', '>' => '<', '≤' => '≥', '≥' => '≤']; $d = $s['data'];
                $wrong = RitaCore::intervals(['op' => $flip[$d['op']]] + $d, RitaKinds::polyRoots($d['poly']))['text'];
                if ($norm($wrong) !== '' && str_contains($norm($wrong), $norm(preg_replace('/^.*?(?=[\(\[∅{])/u', '', $answer) ?? $answer))) return ['verdict' => 'wrong', 'note' => 'Знак неравенства перепутан: ' . ($d['poly'][0] == 0.0 && $d['poly'][1] < 0 ? 'при делении на отрицательное число знак меняется на противоположный.' : 'выбраны промежутки с противоположным знаком.')];
                return ['verdict' => 'wrong', 'note' => 'Промежуток не совпал. Отметь корни на прямой и проверь знак в точке каждого промежутка. Запись: (2; 3), [2; 3], (−∞; 2) ∪ (3; +∞).'];
        }
        return ['verdict' => 'unparsed', 'note' => 'Для этого вида задачи проверка ответа пока не умеет.'];
    }

    // ── Разбор чужого решения ───────────────────────────────────────────────────────────────────────────────────

    /**
     * Решение человека построчно: у каждой строки — что в ней найдено и верно ли; первая ошибка — с диагнозом.
     * → { lines: [{n, text, verdict: ok|error|after|note, note}], first_error, final, summary }
     */
    public function review(array $plan, array $results, string $work): array
    {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $work) ?: []), static fn($l) => $l !== ''));
        if ($lines === []) return ['lines' => [], 'first_error' => null, 'final' => null, 'summary' => 'Решение пустое.'];
        $out = []; $first = null;
        if (($plan[0]['op'] ?? '') === 'model') {
            $p = $plan[0]['problem']; $verify = null; foreach ($plan as $s) if ($s['op'] === 'verify') $verify = $s;
            $main = array_values(array_map(static fn($s) => $s['link'], array_filter($plan, static fn($s) => $s['op'] === 'law')));
            $chains = [$main, ...($verify['variants'] ?? [])];
            $known = []; foreach ($chains as $c) foreach ($this->r->evaluate($p, $c) as $id => $v) $known[$id] = $v;
            $done = []; foreach ($p['given'] as $g) $done[$g['id']] = true;
            foreach ($lines as $k => $line) {
                if (self::numbers($line) === []) { $out[] = ['n' => $k + 1, 'text' => $line, 'verdict' => 'note', 'note' => 'без чисел — пояснение']; continue; }
                $m = $this->r->measure($line); $hit = null;
                foreach ($known as $id => $v) {
                    $dims = $this->r->quantity(explode('@', $id)[0])['dimv'];
                    $u = $m !== null ? $m : [end(self::numbers($line)) * (float)$this->r->unitFor($p, explode('@', $id)[0])['factor'], $dims];
                    if ($u[1] === $dims && self::close($u[0], $v)) { $hit = $id; break; }
                }
                if ($hit !== null) { $done[$hit] = true; $out[] = ['n' => $k + 1, 'text' => $line, 'verdict' => $first === null ? 'ok' : 'after', 'note' => 'верно: ' . $this->r->title($p, $hit) . ' ' . $this->r->symbol($p, $hit) . ' = ' . $this->r->say($p, explode('@', $hit)[0], $known[$hit])]; continue; }
                if ($first === null) {
                    // Первая ошибка: сверяется со звеном, которое по ходу решения должно идти следующим.
                    $next = null; foreach ($main as $l) if (!isset($done[$l['out']])) { $next = $l; break; }
                    $next ??= end($main);
                    $values = $this->r->evaluate($p, $main);
                    $user = $this->userValue($p, $next['out'], $line);
                    $diag = $user !== null ? $this->diagnoseLink($p, $next, $values, $user) : ['note' => 'не нашла числа'];
                    $first = $k + 1;
                    $out[] = ['n' => $k + 1, 'text' => $line, 'verdict' => 'error', 'note' => 'Здесь ошибка — ожидалось ' . $this->r->title($p, $next['out']) . ' ' . $this->r->symbol($p, $next['out']) . ' = ' . $this->r->say($p, explode('@', $next['out'])[0], $values[$next['out']]) . '. ' . $diag['note']];
                } else $out[] = ['n' => $k + 1, 'text' => $line, 'verdict' => 'after', 'note' => 'после ошибки — значение из неё следует'];
            }
            $final = isset($done[$p['target']['id']]);
        } else {
            $check = $this->checkFinal($plan, $results, (string)end($lines));
            foreach ($lines as $k => $line) $out[] = ['n' => $k + 1, 'text' => $line, 'verdict' => $k === count($lines) - 1 ? ($check['verdict'] === 'correct' ? 'ok' : 'error') : 'note', 'note' => $k === count($lines) - 1 ? $check['note'] : ''];
            if ($check['verdict'] !== 'correct') $first = count($lines);
            $final = $check['verdict'] === 'correct';
        }
        return ['lines' => $out, 'first_error' => $first, 'final' => $final,
            'summary' => $first === null ? ($final ? 'Решение верное: все шаги сходятся, ответ правильный.' : 'Ошибок в строках нет, но до искомого решение не дошло.') : "Первая ошибка — в строке {$first}; дальше значения следуют из неё."];
    }
}
