<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../perception/RitaPerceive.php';
require_once __DIR__ . '/../../infra/RitaTrace.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/RitaMathMind.php';
require_once __DIR__ . '/RitaMathSeq.php';

/**
 * Математическое мышление через цепочку алгоритмов (Rita/docs/33-MATH-ALGO.md, D-237p). Каждая задача проходит одни и
 * те же этапы, и каждый виден в следе мышления (trace):
 *
 *   1. распознавание   текст → числа (цифрами, словами, дробью «4/5»), действия, единицы измерения у каждого числа,
 *                      «в час» — скорость, слова-признаки;
 *   2. классификация   какая это задача: рамка (rita_math_frame) выбирается по словам-признакам и по тому, что в условии
 *                      найдены нужные числа с нужными единицами;
 *   3. алгоритм        у рамки — формула или примитив (перевод единиц, НОД, НОК, среднее): вычисление точными дробями
 *                      (RitaArith), без округлений;
 *   4. объяснение      ход решения словами из данных рамки: что за задача, какое правило, какие числа взяты, подстановка;
 *                      по просьбе «почему» — причина правила и следствие из него.
 *
 * Математический мир — данные: рамки (задача, правило, причина, следствие), единицы измерения и слова речи лежат в SQL
 * (Rita/kb/99-brain-mathalgo.sql); в PHP — порядок этапов и примитивы. Новый вид задачи — строка рамки, не код.
 *
 * Не распознала вид — null: решает прежний RitaMathMind (арифметика, уравнения, текстовые задачи о предметах).
 */
final class RitaMathAlgo
{
    /** @var list<array<string, mixed>> */
    private array $frames = [];
    /** @var list<array{key: string, prefix: bool, dim: string, factor: int, forms: list<string>}> */
    private array $units = [];
    /** @var array<string, string> */
    private array $say = [];
    /** @var list<string> */
    private array $explain = [];
    /** @var list<string> */
    private array $unitQuestion = [];

    public function __construct(private RitaMemory $mem, private RitaTrace $trace)
    {
        // База, развёрнутая до появления таблицы рамок, работает как раньше: рамок нет — решает RitaMathMind.
        try { $this->frames = $mem->rows('SELECT * FROM rita_math_frame ORDER BY n'); } catch (Throwable) { $this->frames = []; }
        foreach ($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'mathalgo.unit' AND version = 1 ORDER BY n") as $r) {
            [$dim, $factor, $forms] = array_pad(explode('|', (string)$r['dir']), 3, '');
            $key = (string)$r['key_name'];
            $this->units[] = ['key' => rtrim($key, '*'), 'prefix' => str_ends_with($key, '*'), 'dim' => $dim, 'factor' => (int)$factor, 'forms' => explode(',', $forms)];
        }
        // Длинная основа раньше короткой: «километр» раньше «метр».
        usort($this->units, fn($a, $b) => mb_strlen($b['key']) <=> mb_strlen($a['key']));
        foreach ($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'mathalgo.say' AND version = 1") as $r) $this->say[(string)$r['key_name']] = (string)$r['dir'];
        foreach ($mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'mathalgo.explain' AND version = 1") as $r) $this->explain[] = (string)$r['key_name'];
        foreach ($mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'mathalgo.ask_unit' AND version = 1") as $r) $this->unitQuestion[] = self::fold((string)$r['key_name']);
    }

    /** Просит ли человек объяснение («почему», «объясни»): тогда к ответу добавляются причина и следствие. */
    /** Условие-рассказ шаг за шагом (RitaMathSeq): вход для верхних слоёв. */
    public static function steps(RitaMemory $mem, string $text, ?float $last = null): ?array
    {
        $r = (new RitaMathSeq($mem))->solve($text, $last);
        return $r === null ? null : $r + ['text' => trim(RitaMathSeq::format($r['value']) . ' ' . $r['unit'])];
    }

    public static function numberText(float $v): string { return RitaMathSeq::format($v); }

    public function wantsWhy(string $text): bool
    {
        $t = self::fold($text);
        foreach ($this->explain as $w) if (str_contains($t, $w)) return true;
        return false;
    }

    /**
     * @return null|array{ok: bool, kind: string, value: array, approx: null, answer: string, steps: list<string>, missing: list<string>, algo: string, cause: string, effect: string}
     */
    public function solve(string $text): ?array
    {
        if ($this->frames === []) return null;
        // 1. Распознавание.
        $read = $this->recognize($text);
        if ($read['nums'] === []) return null;
        $this->trace->step('think', 'mathalgo.recognize@1', count($read['nums']) . ' чисел, ' . count($read['words']) . ' слов');
        // 2. Классификация: подходящие рамки от самой определённой (больше слов-признаков и привязанных чисел). Рамка, чей
        // алгоритм не смог выполниться на этих числах (перевод единиц без пары единиц), уступает следующей.
        $cands = [];
        foreach ($this->frames as $f) if (($bound = $this->match($f, $read)) !== null) $cands[] = ['frame' => $f, 'bound' => $bound];
        usort($cands, fn($x, $y) => $y['bound']['score'] <=> $x['bound']['score']);
        $f = null; $res = null;
        foreach ($cands as $c) {
            $this->trace->step('think', 'mathalgo.classify@1', (string)$c['frame']['id']);
            // 3. Алгоритм.
            try { $try = $this->run($c['frame'], $c['bound'], $read); }
            catch (InvalidArgumentException) { continue; }
            catch (DivisionByZeroError) { return ['ok' => false, 'kind' => 'algo.' . $c['frame']['id'], 'value' => [0, 1], 'approx' => null, 'answer' => 'На ноль делить нельзя', 'steps' => [], 'missing' => ['деление на ноль'], 'error' => 'division_by_zero', 'algo' => (string)$c['frame']['id'], 'cause' => '', 'effect' => '']; }
            if ($try === null) continue;
            $f = $c['frame']; $res = $try;
            break;
        }
        if ($f === null || $res === null) return null;
        $this->trace->step('think', 'mathalgo.run@1', RitaArith::text($res['value']));
        // 4. Объяснение.
        $unit = $res['unit'];
        $r = RitaArith::text($res['value']);
        $answer = str_replace(['{r}', '{unit}'], [$r, $unit === null ? '' : self::agree($res['value'], $unit)], (string)$f['answer']);
        $answer = trim((string)preg_replace('/\s+/u', ' ', $answer));
        $steps = [
            ($this->say['kind'] ?? '') . ' ' . $f['title'],
            ($this->say['rule'] ?? '') . ' ' . $f['rule'],
            ($this->say['nums'] ?? '') . ' ' . implode(', ', array_map(fn($x) => RitaArith::text($x), $res['used'])),
            $res['calc'],
        ];
        return ['ok' => true, 'kind' => 'algo.' . $f['id'], 'value' => $res['value'], 'approx' => null, 'answer' => $answer, 'steps' => array_values(array_filter(array_map('trim', $steps))),
            'missing' => [], 'algo' => (string)$f['id'], 'cause' => (string)$f['cause'], 'effect' => (string)$f['effect']];
    }

    // ---------------------------------------------------------------------------------------------------------
    // 1. Распознавание

    private static function fold(string $s): string { return str_replace('ё', 'е', mb_strtolower($s)); }

    /**
     * @return array{nums: list<array{v: array, unit: ?array, rate: bool, frac: bool}>, words: list<string>, frac: bool, toks: list<array>}
     */
    private function recognize(string $text): array
    {
        // Дробь «4/5» (без пробелов) — одно число: до разбора заменяем её словом-меткой, после — возвращаем числом.
        $fracs = [];
        // «м²» разбор превращает в «м в квадрате»: слово «квадрат» из единицы площади не признак задачи про квадрат.
        $text = str_replace(['²', '³'], ' ', $text);
        // «на 8%» — то же, что «на 8 процентов»: знак процента становится словом, по которому рамка узнаёт задачу.
        $text = str_replace('%', ' процентов ', $text);
        // Слова о самой задаче («задача в три шага») — не условие: их числа не считаются.
        foreach ($this->mem->rows("SELECT dir FROM rita_order WHERE tbl = 'mathalgo.strip' AND version = 1") as $r) $text = (string)preg_replace('~' . $r['dir'] . '~iu', ' ', $text);
        // Доля словом («отдал треть»): строки mathalgo.fracword заменяют слово дробью, дальше она читается как «1/3».
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'mathalgo.fracword' AND version = 1") as $r)
            $text = (string)preg_replace('/(?<!\p{L})' . preg_quote((string)$r['key_name'], '/') . '(?!\p{L})/iu', (string)$r['dir'], $text);
        $text = (string)preg_replace_callback('/(\d+)\/(\d+)/u', function ($m) use (&$fracs) {
            $fracs[] = RitaArith::reduce((int)$m[1], (int)$m[2]);
            return ' ддр' . chr(96 + count($fracs)) . ' ';
        }, $text);
        $toks = RitaMathMind::tokens($text);
        foreach ($toks as $i => $t) {
            if ($t['t'] === 'word' && preg_match('/^ддр([a-z])$/u', (string)$t['low'], $m)) $toks[$i] = ['t' => 'num', 'v' => $fracs[ord($m[1]) - 97], 'low' => $t['low'], 'src' => $t['src'], 'frac' => true];
        }
        $toks = array_values($toks);
        $nums = []; $words = [];
        foreach ($toks as $i => $t) {
            if ($t['t'] === 'word') $words[] = self::fold((string)$t['low']);
            if ($t['t'] !== 'num') continue;
            $unit = null; $rate = false; $rateTime = null;
            $next = $toks[$i + 1] ?? null;
            if ($next !== null && $next['t'] === 'word') {
                $unit = $this->unitOf((string)$next['low']);
                // «километров в час»: единица, «в», единица времени — скорость.
                // «км/ч», «м/с» — то же через дробную черту (D-622m: без этого две скорости встречного движения не видны).
                if ($unit !== null && in_array(($toks[$i + 2]['low'] ?? ($toks[$i + 2]['src'] ?? '')), ['в', 'за', '/'], true) && ($tu = $this->unitOf((string)($toks[$i + 3]['low'] ?? ''))) !== null && $tu['dim'] === 'time') { $rate = true; $rateTime = $tu; }
            }
            $nums[] = ['v' => $t['v'], 'unit' => $unit, 'rate' => $rate, 'rateTime' => $rateTime, 'frac' => (bool)($t['frac'] ?? false)];
        }
        return ['nums' => $nums, 'words' => $words, 'frac' => in_array(true, array_column($nums, 'frac'), true), 'toks' => $toks];
    }

    /** Единица по слову: точная форма или основа (метка «*» в данных). */
    private function unitOf(string $w): ?array
    {
        $w = self::fold($w);
        if ($w === '') return null;
        foreach ($this->units as $u) if ($u['prefix'] ? str_starts_with($w, $u['key']) : $w === $u['key']) return $u;
        // Форма, которой нет в списке («в часе», «за полчаса» …), — по лемме морфологического ядра: первая форма единицы —
        // её лемма («час», «минута»).
        if (mb_strlen($w) < 2 || !preg_match('/^\p{L}+$/u', $w)) return null;
        $this->word ??= new RitaWord($this->mem);
        foreach ($this->word->analyze($w) as $a) {
            if (($a['pos'] ?? '') !== 'NOUN') continue;
            foreach ($this->units as $u) if (self::fold((string)($u['forms'][0] ?? '')) === self::fold((string)$a['lemma'])) return $u;
        }
        return null;
    }

    private ?RitaWord $word = null;

    /** Общее морфологическое ядро: словарь грузится один раз на мышление, а не на каждую рамку. */
    public function useWord(RitaWord $word): self { $this->word = $word; return $this; }

    // ---------------------------------------------------------------------------------------------------------
    // 2. Классификация

    /** Подходит ли рамка условию: слова-признаки найдены, числа привязаны к ролям. → {score, slots} или null. */
    private function match(array $f, array $read): ?array
    {
        if (count($read['nums']) < (int)$f['nums']) return null;
        $score = 0;
        foreach (array_filter(explode(';', (string)$f['needs']), 'strlen') as $group) {
            $hit = false;
            foreach (explode('|', $group) as $stem) {
                if ($stem === '@frac') { $hit = $read['frac']; }
                else foreach ($read['words'] as $w) if (str_starts_with($w, $stem)) { $hit = true; break; }
                if ($hit) break;
            }
            if (!$hit) return null;
            $score += 10;
        }
        $slots = [];
        $used = [];
        foreach (array_filter(explode(',', (string)$f['slots']), 'strlen') as $spec) {
            [$name, $src] = array_pad(explode('=', trim($spec), 2), 2, '');
            $k = null;
            if (preg_match('/^n(\d+)$/', $src, $m)) $k = (int)$m[1] - 1 < count($read['nums']) ? (int)$m[1] - 1 : null;
            else foreach ($read['nums'] as $i => $n) {
                if (isset($used[$i])) continue;
                if ($src === 'rate' ? $n['rate'] : (!$n['rate'] && ($n['unit']['dim'] ?? '') === $src)) { $k = $i; break; }
            }
            if ($k === null) return null;
            $used[$k] = true;
            $slots[$name] = $k;
            $score++;
        }
        return ['score' => $score, 'slots' => $slots];
    }

    // ---------------------------------------------------------------------------------------------------------
    // 3. Алгоритм

    /** @return null|array{value: array, unit: ?array, used: list<array>, calc: string} */
    private function run(array $f, array $bound, array $read): ?array
    {
        $formula = (string)$f['formula'];
        if ($formula === '@convert') return $this->convert($read);
        $vars = []; $used = [];
        foreach ($bound['slots'] as $name => $i) { $vars[$name] = $read['nums'][$i]['v']; $used[] = $read['nums'][$i]['v']; }
        $conversion = '';
        if ($formula === 'v*t' && isset($bound['slots']['v'], $bound['slots']['t'])) {
            $rate = $read['nums'][$bound['slots']['v']]; $time = $read['nums'][$bound['slots']['t']];
            if ($rate['rate'] && $rate['rateTime'] !== null && ($time['unit']['dim'] ?? '') === 'time') {
                $from = $time['unit']; $to = $rate['rateTime'];
                if ($from['factor'] !== $to['factor']) {
                    $vars['t'] = RitaArith::op('*', $vars['t'], RitaArith::reduce($from['factor'], $to['factor']));
                    $conversion = RitaArith::text($time['v']) . ' ' . self::agree($time['v'], $from['forms']) . ' = ' . RitaArith::text($vars['t']) . ' ' . self::agree($vars['t'], $to['forms']) . '; ';
                }
            }
        }
        if ($f['id'] === 'speed_time' && isset($bound['slots']['d'], $bound['slots']['v'])) {
            $distance = $read['nums'][$bound['slots']['d']]; $rate = $read['nums'][$bound['slots']['v']];
            $from = $distance['unit']; $to = $rate['unit'];
            if ($from !== null && $to !== null && $from['dim'] === $to['dim'] && $from['factor'] !== $to['factor']) {
                $vars['d'] = RitaArith::op('*', $vars['d'], RitaArith::reduce($from['factor'], $to['factor']));
                $conversion = RitaArith::text($distance['v']) . ' ' . self::agree($distance['v'], $from['forms']) . ' = ' . RitaArith::text($vars['d']) . ' ' . self::agree($vars['d'], $to['forms']) . '; ';
            }
        }
        $all = array_column($read['nums'], 'v');
        $value = (new MathAlgoFormula($formula, $vars, $all))->value();
        // Ответ по единице: «@имя» — единица числа в этой роли, иначе — единица из данных рамки.
        $unit = null;
        $uo = (string)$f['unit_out'];
        if ($uo !== '') {
            if ($uo[0] === '@') { $i = $bound['slots'][substr($uo, 1)] ?? null; $unit = $i === null ? null : ($read['nums'][$i]['unit']['forms'] ?? null); }
            else foreach ($this->units as $u) if ($u['key'] === $uo) { $unit = $u['forms']; break; }
        }
        if ($f['id'] === 'speed_time' && isset($bound['slots']['v'])) {
            $rateTime = $read['nums'][$bound['slots']['v']]['rateTime'];
            if ($rateTime !== null) $unit = $rateTime['forms'];
        }
        // Скорость — единица пути на единицу времени (D-622m): «километров в час».
        if ($f['id'] === 'speed_value' && $unit === null && isset($bound['slots']['d'], $bound['slots']['t'])) {
            $du = $read['nums'][$bound['slots']['d']]['unit']; $tu = $read['nums'][$bound['slots']['t']]['unit'];
            if ($du !== null && $tu !== null) {
                $unit = array_map(fn($x) => $x . ' в ' . (string)($tu['forms'][0] ?? ''), (array)$du['forms']);
            }
        }
        $resultConversion = '';
        if ($f['id'] === 'speed_dist') {
            $source = $read['nums'][$bound['slots']['v']]['unit'];
            $target = null;
            foreach ($read['toks'] as $i => $t) {
                if ($t['t'] === 'word' && in_array(self::fold((string)$t['low']), $this->unitQuestion, true))
                    $target = $this->unitOf((string)($read['toks'][$i + 1]['low'] ?? ''));
            }
            if ($source !== null && $target !== null && $target['dim'] === $source['dim'] && $target['factor'] !== $source['factor']) {
                $before = $value;
                $value = RitaArith::op('*', $value, RitaArith::reduce($source['factor'], $target['factor']));
                $resultConversion = '; ' . RitaArith::text($before) . ' ' . self::agree($before, $source['forms']) . ' = ' . RitaArith::text($value) . ' ' . self::agree($value, $target['forms']);
                $unit = $target['forms'];
            }
        }
        $shown = (string)preg_replace_callback('/[a-z]+/u', fn($m) => isset($vars[$m[0]]) ? RitaArith::text($vars[$m[0]]) : $m[0], $formula);
        $shown = str_replace(['*', ' / '], [' · ', ' / '], (string)preg_replace('/\s*([+\-\/])\s*/u', ' $1 ', $shown));
        if ($formula === 'avg(*)') $shown = '(' . implode(' + ', array_map(fn($x) => RitaArith::text($x), $all)) . ') / ' . count($all);
        return ['value' => $value, 'unit' => $unit, 'used' => $formula === 'avg(*)' ? $all : $used, 'calc' => trim($conversion . $shown . ' = ' . RitaArith::text($before ?? $value) . $resultConversion)];
    }

    /** Перевод единиц: «сколько сантиметров в 10 метрах». */
    private function convert(array $read): ?array
    {
        $toks = $read['toks'];
        $target = null;
        foreach ($toks as $i => $t) if ($t['t'] === 'word' && self::fold((string)$t['low']) === 'сколько') { $target = $this->unitOf((string)($toks[$i + 1]['low'] ?? '')); break; }
        if ($target === null) return null;
        $src = null; $n = null;
        foreach ($read['nums'] as $x) if ($x['unit'] !== null && !$x['rate'] && $x['unit']['dim'] === $target['dim']) { $src = $x['unit']; $n = $x['v']; break; }
        if ($src === null || $src['key'] === $target['key']) return null;
        $k = RitaArith::reduce($src['factor'], $target['factor']);
        $value = RitaArith::op('*', $n, $k);
        $one = $src['forms'][0];
        $calc = '1 ' . $one . ' = ' . RitaArith::text($k) . ' ' . self::agree($k, $target['forms']) . '; ' . RitaArith::text($n) . ' · ' . RitaArith::text($k) . ' = ' . RitaArith::text($value);
        return ['value' => $value, 'unit' => $target['forms'], 'used' => [$n, $k], 'calc' => $calc];
    }

    /** Форма единицы при числе: 1 метр, 2 метра, 5 метров; нецелое — родительный единственного. */
    private static function agree(array $v, array $forms): string
    {
        if ($v[1] !== 1) return $forms[1] ?? $forms[0];
        $n = abs($v[0]); $k = $n % 100; $d = $n % 10;
        return ($k >= 11 && $k <= 14) ? ($forms[2] ?? $forms[0]) : ($d === 1 ? $forms[0] : (($d >= 2 && $d <= 4) ? ($forms[1] ?? $forms[0]) : ($forms[2] ?? $forms[0])));
    }
}

/**
 * Формула рамки над точными дробями: + − * / скобки, переменные-роли, функции gcd, lcm, avg; avg(*) — среднее всех чисел
 * условия. Только то, что есть в данных: ни eval, ни произвольных вызовов.
 */
final class MathAlgoFormula
{
    private array $t;
    private int $i = 0;

    public function __construct(string $formula, private array $vars, private array $all)
    {
        preg_match_all('/[a-z]+|\d+|\*|[-+\/(),]/u', $formula, $m);
        $this->t = $m[0];
    }

    public function value(): array
    {
        $v = $this->sum();
        if ($this->i !== count($this->t)) throw new InvalidArgumentException('формула');
        return $v;
    }

    private function sum(): array
    {
        $v = $this->prod();
        while (in_array($this->t[$this->i] ?? '', ['+', '-'], true)) { $op = $this->t[$this->i++]; $v = RitaArith::op($op, $v, $this->prod()); }
        return $v;
    }

    private function prod(): array
    {
        $v = $this->atom();
        while (in_array($this->t[$this->i] ?? '', ['*', '/'], true)) { $op = $this->t[$this->i++]; $v = RitaArith::op($op, $v, $this->atom()); }
        return $v;
    }

    private function atom(): array
    {
        $x = $this->t[$this->i++] ?? throw new InvalidArgumentException('формула');
        if ($x === '(') { $v = $this->sum(); $this->i++; return $v; }
        if (ctype_digit($x)) return [(int)$x, 1];
        if (in_array($x, ['gcd', 'lcm', 'avg', 'floor', 'mod', 'abs'], true) && ($this->t[$this->i] ?? '') === '(') {
            $this->i++; $args = [];
            if (($this->t[$this->i] ?? '') === '*') { $this->i++; $args = $this->all; }
            else { $args[] = $this->sum(); while (($this->t[$this->i] ?? '') === ',') { $this->i++; $args[] = $this->sum(); } }
            $this->i++; // «)»
            return self::call($x, $args);
        }
        return $this->vars[$x] ?? throw new InvalidArgumentException("переменная {$x}");
    }

    private static function call(string $fn, array $a): array
    {
        if ($a === []) throw new InvalidArgumentException('аргументы');
        if ($fn === 'avg') { $s = [0, 1]; foreach ($a as $x) $s = RitaArith::op('+', $s, $x); return RitaArith::op('/', $s, [count($a), 1]); }
        // Целая часть и остаток точных дробей: «на 10 рублей при цене 3 — 3 булочки, остаток 1».
        // Модуль: скорость сближения вдогонку не зависит от того, в каком порядке названы скорости (D-622m).
        if ($fn === 'abs') return [abs($a[0][0]), abs($a[0][1])];
        if ($fn === 'floor') { [$n, $d] = $a[0]; return [intdiv($n - (($n % $d + $d) % $d), $d), 1]; }
        if ($fn === 'mod') { $q = RitaArith::op('/', $a[0], $a[1] ?? [1, 1]); $f = [intdiv($q[0] - (($q[0] % $q[1] + $q[1]) % $q[1]), $q[1]), 1]; return RitaArith::op('-', $a[0], RitaArith::op('*', $f, $a[1])); }
        foreach ($a as $x) if ($x[1] !== 1) throw new InvalidArgumentException('нужны целые');
        $r = (int)$a[0][0];
        foreach (array_slice($a, 1) as $x) {
            $y = (int)$x[0];
            $r = $fn === 'gcd' ? RitaArith::gcd($r, $y) : intdiv(abs($r * $y), RitaArith::gcd($r, $y));
        }
        return [abs($r), 1];
    }
}
