<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/RitaHeart.php';
require_once __DIR__ . '/RitaCalculus.php';
require_once __DIR__ . '/RitaDiscrete.php';
require_once __DIR__ . '/RitaGeometry.php';
require_once __DIR__ . '/../physics/RitaPhysics.php';
require_once __DIR__ . '/../../language/speech/RitaSolutionPhrases.php';

/**
 * Математика Риты (Rita/docs/25-MIND.md, раздел 4.15; D-222a): арифметика словами, уравнения и текстовые задачи с
 * опорой на картину мира. Решение — тем же порядком, что у человека: понять условие → ситуация (кто, сколько, чего) →
 * действие → точный счёт дробями (RitaArith) → ответ с согласованием и ход решения по шагам.
 *
 *   1. Числа словами — в цифры: «семь умножить на восемь», «двести пятьдесят три», «полтора».
 *   2. Действия словами: плюс, минус, умножить, разделить, в квадрате, корень из, процент от, сумма/разность/
 *      произведение/частное, «из 10 вычесть 3», «к 5 прибавить 2».
 *   3. Уравнение с одним неизвестным первой степени: «2x + 3 = 11» — линейная форма k·x + c, обе части — точными дробями.
 *   4. Текстовая задача — ситуация: у кого сколько чего (владелец, понятие картины мира, число); события — «было»,
 *      прибавление («купила», «ещё»), убыль («отдала», «съела»), передача («отдала Пете»), сравнение («на 3 больше»,
 *      «в 2 раза меньше»), группы («в 3 коробках по 6»), поровну («разделили поровну между 4»), цена и скорость
 *      («одна тетрадь стоит 12 рублей»).
 *   5. Картина мира: «сколько фруктов» — только то, что по родам фрукт (огурец — нет); «сколько лап у трёх кошек» —
 *      число частей из строения (has_part с числом); не знает числа частей — честно говорит, чего не хватает: этому
 *      её учит Алиса (Rita/tools/alice-math.mjs).
 *
 * Не поняла условие — null (мышление идёт дальше обычным путём); поняла, но не хватает знания — ok = false и missing.
 */
final class RitaMathMind
{
    private const UNITS = ['ноль' => 0, 'нуль' => 0, 'один' => 1, 'одна' => 1, 'одно' => 1, 'одного' => 1, 'одному' => 1, 'одним' => 1, 'одной' => 1, 'одну' => 1, 'одном' => 1,
        'два' => 2, 'две' => 2, 'двух' => 2, 'двум' => 2, 'двумя' => 2, 'три' => 3, 'трех' => 3, 'трем' => 3, 'тремя' => 3,
        'четыре' => 4, 'четырех' => 4, 'четырем' => 4, 'четырьмя' => 4];
    private const STEMS = ['пят' => 5, 'шест' => 6, 'сем' => 7, 'восем' => 8, 'восьм' => 8, 'девят' => 9, 'десят' => 10];
    private const TEENS = ['одиннадцат' => 11, 'двенадцат' => 12, 'тринадцат' => 13, 'четырнадцат' => 14, 'пятнадцат' => 15, 'шестнадцат' => 16,
        'семнадцат' => 17, 'восемнадцат' => 18, 'девятнадцат' => 19, 'двадцат' => 20, 'тридцат' => 30];
    private const TENS = ['сорок' => 40, 'сорока' => 40, 'девяносто' => 90, 'девяноста' => 90, 'сто' => 100, 'ста' => 100];
    private const OPWORDS = ['плюс' => '+', 'минус' => '-', 'умножить' => '*', 'умноженное' => '*', 'помножить' => '*', 'разделить' => '/', 'поделить' => '/',
        'деленное' => '/', 'разделенное' => '/', 'прибавить' => '+'];
    // Глаголы событий задачи — по основам лемм.
    private const GAIN = '/^(купи|наш[её]л|найти|принес|принести|добав|положи|получи|собра|набра|прилет|приплы|пришл|прийти|прибеж|подари|дали|дать|выросл|вырасти|сорва|поймa|пойма|испек|испечь|нарисова|сдела|привез|привезти|подкупи|докупи|купить|прибав|пришить|посади|налить|насыпа|сшить|связа)/u';
    private const LOSS = '/^(отда|съе|съест|потеря|прода|убра|улет|уплы|ушл|уйти|убеж|сломa|слома|израсход|истрат|потрати|подари|раздa|разда|выпи|выпить|отнес|отвез|увез|забра|отрез|сорва|упа|упасть|сгоре|вычесть|отня|взя|взять|вылить|растая|лопну|погас)/u';
    private const HAVE = '/^(быть|есть|име|лежа|стоя|расти|рос|жить|жил|сидеть|сиде|висе|плава|хранить|храни|находить|находи|остать|оста|было)/u';

    private array $toks = [];
    /** @var array<string, true> упомянутые в задаче леммы */
    private array $seen = [];
    /** @var array<string, true> имена собственные (с большой буквы) */
    private array $proper = [];

    public function __construct(private RitaMemory $mem, private RitaWord $word, private RitaWorld $world, private RitaTrace $trace) {}

    private ?RitaSolutionPhrases $ph = null;

    /** Служебные слова ответов текстовых задач из Rita/kb/99-lang-solution.sql: код — порядок, слова — SQL. */
    private function ph(): RitaSolutionPhrases { return $this->ph ??= new RitaSolutionPhrases($this->mem); }

    /** Похоже ли на задачу по математике (дёшево, до разбора): число цифрой или словом и вопрос или действие. */
    public static function looks(string $text): bool
    {
        $t = str_replace('ё', 'е', mb_strtolower($text));
        $num = (bool)preg_match('/\d/u', $t);
        if (!$num) foreach (preg_split('/[^\p{L}]+/u', $t, -1, PREG_SPLIT_NO_EMPTY) as $w) if (self::wordValue($w) !== null || self::multiplier($w) !== null || preg_match('/^полтор[аы]$/u', $w)) { $num = true; break; }
        $ask = self::asks($t);
        // Формула с буквой и отношением без единой цифры («|x| > x», «x = y^2, …»).
        return (bool)(($num || self::formulaLike($text)) && $ask);
    }
    /** Есть ли в тексте вопрос о величине или действие счёта (форма «какую», «каким» — тоже, E-208m). */
    public static function asks(string $text): bool
    {
        $t = str_replace('ё', 'е', mb_strtolower($text));
        return (bool)preg_match('/(сколько|чему рав|вычисли|посчитай|найди|реши|какова|каков|как(?:ой|ое|ая|ую|ие|им|ими|ого|их)(?!\p{L})|=|плюс|минус|умнож|раздел|корень|квадрат|процент|производн|интеграл|первообразн|предел|возраста|убыва|экстремум|сколькими|вероятност|медиан|(?<!\p{L})мод[ауы](?!\p{L})|размах|дисперси|отклонени|прогресси|факториал|\d\s*!|сочетани|размещени|перестанов|вектор|расстояни|середин|уравнени\w*\s+прям|гипотенуз|катет|треугольник|коллинеар|перпендикуляр|угол)/u', $t);
    }

    private static function formulaLike(string $text): bool
    {
        if (preg_match('/[a-zA-Z|)]\s*(=|<|>|≤|≥)|(=|<|>|≤|≥)\s*[a-zA-Z|(]/u', $text)) return true;
        // Анализ без цифр: «производная arcsin(x)», «интеграл sin(x) dx».
        return (bool)preg_match('/(?<!\p{L})(производн|интеграл|первообразн|предел|lim|возраста|убыва|экстремум)/iu', $text) && (bool)preg_match('/[a-zA-Z]\s*\(|\b[a-zA-Z]\b/u', $text);
    }

    /**
     * Решить. → null (не задача) или { ok, kind, value: дробь|null, approx, answer, steps: list<string>, missing: list<string> }
     */
    public function solve(string $text): ?array
    {
        if (!self::looks($text)) return null;
        $this->toks = $this->tokens($text);
        $this->seen = []; $this->proper = [];
        $nums = array_filter($this->toks, fn($x) => $x['t'] === 'num');
        if ($nums === [] && !self::formulaLike($text)) return null;
        try {
            // Анализ: производная, интеграл, предел, исследование функции (RitaCalculus, D-239l).
            if (($r = $this->calculus($text)) !== null) return $r;
            // Комбинаторика, прогрессии, статистика, вероятность (RitaDiscrete, D-240l).
            if (($r = $this->discrete($text)) !== null) return $r;
            // Векторы, координаты, треугольник по сторонам (RitaGeometry, D-242l).
            if (($r = $this->geometry($text)) !== null) return $r;
            // Физика — отдельным кандидатом понимания (RitaComprehend, D-244l); здесь — только её отказ, если других нет.
            // Неравенство и система — ядром сознания (RitaCore/RitaHeart, 37-SOLUTION): проверка и развёрнутое решение.
            if (($r = $this->kinds($text)) !== null) return $r;
            // Уравнение — сначала табличный решатель (RitaEquation, D-233l): вид → алгоритм → проверка подстановкой.
            if (str_contains($text, '=') && ($r = $this->tableEquation($text)) !== null) return $r;
            if (($r = $this->equation()) !== null) return $r;
            if (($r = $this->percent()) !== null) return $r;
            if (($r = $this->expression()) !== null) return $r;
            if (($r = $this->problem()) !== null) return $r;
        } catch (DivisionByZeroError) {
            return $this->out(false, 'expr', null, 'На ноль делить нельзя', [], ['деление на ноль']);
        } catch (RangeException | OverflowException) {
            return $this->out(false, 'expr', null, 'Число получается слишком большим для точного счёта', [], ['слишком большое число']);
        }
        return null;
    }

    // ── 1. Слова и числа ───────────────────────────────────────────────────────────────────────────────────────────

    /** Единицы: {t: num|word|op|lp|rp|var|eq|q|dot, v, low, src}. Числа словами собраны в одно число. */
    public static function tokens(string $text): array
    {
        $text = str_replace(['×', '·', '÷', '−', '–', '—', '√', '²', '³'], ['*', '*', '/', '-', '-', '—', ' корень ', ' в квадрате ', ' в кубе '], $text);
        preg_match_all('/\d+(?:[.,]\d+)?|\p{L}+|[-+*\/:^()=?%.!,;—]/u', $text, $m);
        $raw = $m[0];
        $out = [];
        for ($i = 0; $i < count($raw); $i++) {
            $s = $raw[$i];
            $low = str_replace('ё', 'е', mb_strtolower($s));
            if (preg_match('/^\d/', $s)) {
                $v = RitaPerceive::fraction(str_replace(',', '.', $s));
                // «2 тысячи», «3 миллиона».
                if (isset($raw[$i + 1]) && ($mul = self::multiplier(str_replace('ё', 'е', mb_strtolower($raw[$i + 1])))) !== null) { $v = RitaArith::op('*', $v, [$mul, 1]); $i++; }
                $out[] = ['t' => 'num', 'v' => $v, 'low' => $low, 'src' => $s];
                continue;
            }
            // Число словами: сотни, десятки, единицы, множители.
            if (self::wordValue($low) !== null || $low === 'полтора' || $low === 'полторы') {
                if ($low === 'полтора' || $low === 'полторы') { $out[] = ['t' => 'num', 'v' => [3, 2], 'low' => $low, 'src' => $s]; continue; }
                $total = 0; $cur = 0; $j = $i;
                while (isset($raw[$j])) {
                    $w = str_replace('ё', 'е', mb_strtolower($raw[$j]));
                    $wv = self::wordValue($w); $mul = self::multiplier($w);
                    if ($wv !== null && $mul === null) { $cur += $wv; $j++; continue; }
                    // Множитель и в начале числа — само число: «тысяча» = 1000 («тысяча двести» = 1200). Без этого указатель не
                    // двигался, и разбор слова «тысяча» уходил в бесконечный цикл.
                    if ($mul !== null) { $total += max(1, $cur) * $mul; $cur = 0; $j++; continue; }
                    break;
                }
                // «одна» без счёта дальше — может быть местоимением («одна девочка») — всё равно число 1: так и в задаче.
                $out[] = ['t' => 'num', 'v' => [$total + $cur, 1], 'low' => $low, 'src' => implode(' ', array_slice($raw, $i, $j - $i))];
                $i = $j - 1;
                continue;
            }
            // Двоеточие после слова («Реши: …», «Найди: …») — знак препинания, после числа или скобки — деление.
            if ($s === ':' && !in_array(end($out)['t'] ?? null, ['num', 'rp', 'var'], true)) { $out[] = ['t' => 'comma', 'v' => ',', 'low' => ',', 'src' => $s]; continue; }
            if (in_array($s, ['+', '-', '*', '/', ':', '^'], true)) { $out[] = ['t' => 'op', 'v' => $s === ':' ? '/' : $s, 'low' => $s, 'src' => $s]; continue; }
            if ($s === '—') { $out[] = ['t' => 'dash', 'v' => '—', 'low' => $s, 'src' => $s]; continue; }
            if ($s === '(') { $out[] = ['t' => 'lp', 'v' => '(', 'low' => $s, 'src' => $s]; continue; }
            if ($s === ')') { $out[] = ['t' => 'rp', 'v' => ')', 'low' => $s, 'src' => $s]; continue; }
            if ($s === '=') { $out[] = ['t' => 'eq', 'v' => '=', 'low' => $s, 'src' => $s]; continue; }
            if ($s === '%') { $out[] = ['t' => 'pct', 'v' => '%', 'low' => $s, 'src' => $s]; continue; }
            if (in_array($s, ['?', '.', '!', ';'], true)) { $out[] = ['t' => 'dot', 'v' => $s, 'low' => $s, 'src' => $s]; continue; }
            if ($s === ',') { $out[] = ['t' => 'comma', 'v' => ',', 'low' => $s, 'src' => $s]; continue; }
            // Неизвестное уравнения: x, y латиницей и «х» кириллицей; кириллическая «у» — только рядом с числом или знаком
            // («3у − 4 = 11»), иначе это предлог («у Маши»).
            $prevT = end($out)['t'] ?? null; $next = $raw[$i + 1] ?? '';
            if (preg_match('/^[xyzх]$/ui', $s) || ($low === 'у' && (in_array($prevT, ['num', 'op', 'lp', 'eq'], true) || preg_match('/^[-+*\/:^=)]$/u', $next)))) { $out[] = ['t' => 'var', 'v' => 'x', 'low' => $low, 'src' => $s]; continue; }
            // «2х» слитно — число и неизвестное.
            $out[] = ['t' => 'word', 'v' => $low, 'low' => $low, 'src' => $s];
        }
        return $out;
    }

    /** Значение одного слова-числа (без множителей) или null. */
    private static function wordValue(string $w): ?int
    {
        if (isset(self::UNITS[$w])) return self::UNITS[$w];
        if (isset(self::TENS[$w])) return self::TENS[$w];
        foreach (self::TEENS as $st => $v) if (preg_match('/^' . $st . '(ь|и|ью)$/u', $w)) return $v;
        // Десятки: пятьдесят, шестидесяти, восемьюдесятью…
        if (preg_match('/^(пят|шест|сем|восем)(ь|и|ью)дес(ят|яти|ятью)$/u', $w, $m)) return self::STEMS[$m[1]] * 10;
        // Сотни: двести, двухсот, триста, четырехсот, пятьсот, шестисот…
        if (preg_match('/^(двести|двухсот|двумстам|двумястами|двухстах)$/u', $w)) return 200;
        if (preg_match('/^(триста|трехсот|тремстам|тремястами|трехстах)$/u', $w)) return 300;
        if (preg_match('/^(четыреста|четырехсот|четыремстам|четырьмястами|четырехстах)$/u', $w)) return 400;
        if (preg_match('/^(пят|шест|сем|восем|девят)(ь|и|ью)(сот|стам|стами|стах)$/u', $w, $m)) return self::STEMS[$m[1]] * 100;
        if (preg_match('/^(пят|шест|сем|восем|восьм|девят|десят)(ь|и|ью)$/u', $w, $m)) return self::STEMS[$m[1]];
        if ($w === 'тысяча' || $w === 'тысячу') return 1000;
        return null;
    }

    private static function multiplier(string $w): ?int
    {
        if (preg_match('/^тысяч(а|и|у|ей|ам|ами|ах)?$/u', $w)) return 1000;
        if (preg_match('/^миллион(а|у|ом|е|ы|ов|ам|ами|ах)?$/u', $w)) return 1000000;
        return null;
    }

    // ── 2. Выражение ───────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Арифметика словами и знаками: в выражении — только числа, действия и служебные слова вопроса. → результат или null.
     */
    private function expression(): ?array
    {
        $noise = '/^(сколько|будет|чему|равно|равен|равна|равны|вычисли|вычислите|посчитай|посчитайте|сосчитай|найди|найдите|найти|значение|выражения|выражение|результат|ответ|а|ну|пожалуйста|скажи|мне|получится|получается|это|итого)$/u';
        $e = [];   // токены выражения: дробь | '+','-','*','/','^','(',')','sqrt','pct'
        $explain = [];
        $t = $this->toks; $n = count($t);
        $pending = [];   // «из 10 вычесть 3», «к 5 прибавить 2», «сумма 3 и 4» — переставить
        for ($i = 0; $i < $n; $i++) {
            $x = $t[$i]; $w = $x['low'];
            if ($x['t'] === 'num') { $e[] = $x['v']; continue; }
            if (in_array($x['t'], ['op', 'lp', 'rp'], true)) { $e[] = $x['v']; continue; }
            if ($x['t'] === 'pct') { $e[] = 'pct'; continue; }
            if (in_array($x['t'], ['dot', 'comma', 'dash'], true)) continue;
            if ($x['t'] === 'eq') { if ($i === $n - 1 || ($t[$i + 1]['t'] ?? '') === 'dot' || ($t[$i + 1]['low'] ?? '') === '?') continue; return null; }
            if ($x['t'] === 'var') return null;
            if (isset(self::OPWORDS[$w])) {
                $e[] = self::OPWORDS[$w];
                // «умножить на», «разделить на» — предлог пропустить.
                if (($t[$i + 1]['low'] ?? '') === 'на') $i++;
                continue;
            }
            if ($w === 'на' && in_array(end($e), ['*', '/'], true)) continue;
            if (in_array($w, ['в', 'во'], true) && in_array($t[$i + 1]['low'] ?? '', ['квадрате', 'кубе', 'степени'], true)) {
                $k = $t[$i + 1]['low'];
                $i++;
                if ($k === 'квадрате') { $e[] = '^'; $e[] = [2, 1]; }
                elseif ($k === 'кубе') { $e[] = '^'; $e[] = [3, 1]; }
                else { $e[] = '^'; }   // показатель — следующим числом
                continue;
            }
            // «квадрат числа 7», «куб числа 3» — степень следующего числа.
            if (preg_match('/^(квадрат|куб)(а|у|ом|е)?$/u', $w, $qm) && ($t[$i + 1]['t'] ?? '') === 'num' || (preg_match('/^(квадрат|куб)/u', $w, $qm) && preg_match('/^числ/u', $t[$i + 1]['low'] ?? '') && ($t[$i + 2]['t'] ?? '') === 'num')) {
                $j = ($t[$i + 1]['t'] ?? '') === 'num' ? $i + 1 : $i + 2;
                $e[] = '('; $e[] = $t[$j]['v']; $e[] = ')'; $e[] = '^'; $e[] = [$qm[1] === 'квадрат' ? 2 : 3, 1];
                $i = $j;
                continue;
            }
            if (in_array($w, ['корень', 'корня', 'корню', 'квадратный', 'квадратного', 'из'], true)) {
                if (in_array($w, ['корень', 'корня', 'корню'], true)) { $e[] = 'sqrt'; continue; }
                if ($w === 'из' && end($e) === 'sqrt') continue;
                if ($w === 'квадратный' || $w === 'квадратного') continue;
                // «из 10 вычесть 3»
                if ($w === 'из' && ($t[$i + 1]['t'] ?? '') === 'num' && preg_match('/^(вычесть|отнять|вычти|отними)$/u', $t[$i + 2]['low'] ?? '') && ($t[$i + 3]['t'] ?? '') === 'num') {
                    $e[] = $t[$i + 1]['v']; $e[] = '-'; $e[] = $t[$i + 3]['v']; $i += 3; continue;
                }
                return null;
            }
            // «к 5 прибавить 2»
            if ($w === 'к' && ($t[$i + 1]['t'] ?? '') === 'num' && preg_match('/^(прибавить|прибавь|добавить|добавь)$/u', $t[$i + 2]['low'] ?? '') && ($t[$i + 3]['t'] ?? '') === 'num') {
                $e[] = $t[$i + 1]['v']; $e[] = '+'; $e[] = $t[$i + 3]['v']; $i += 3; continue;
            }
            // «сумма 3 и 4», «разность 10 и 3», «произведение 6 и 7», «частное 20 и 4»
            if (preg_match('/^(сумм|разност|произведени|частн)/u', $w, $sm) && ($t[$i + 1]['t'] ?? '') === 'num' && ($t[$i + 2]['low'] ?? '') === 'и' && ($t[$i + 3]['t'] ?? '') === 'num') {
                $op = ['сумм' => '+', 'разност' => '-', 'произведени' => '*', 'частн' => '/'][$sm[1]];
                $e[] = '('; $e[] = $t[$i + 1]['v']; $e[] = $op; $e[] = $t[$i + 3]['v']; $e[] = ')'; $i += 3; continue;
            }
            // «20 процентов от 150», «20 % от 150»
            if (preg_match('/^процент/u', $w)) { $e[] = 'pct'; continue; }
            if ($w === 'от' && end($e) === 'pct') { $e[] = 'of'; continue; }
            if ($w === 'степени' && end($e) === '^') continue;
            if (preg_match($noise, $w)) continue;
            return null;   // посторонее слово — это не голое выражение
        }
        if (count(array_filter($e, 'is_array')) < 1 || count($e) < 2) return null;
        // Одно число без действия — не выражение.
        if (!array_filter($e, fn($x) => is_string($x))) return null;
        $p = new RitaMathExpr($e);
        $v = $p->parse();
        $text = $p->text();
        $steps = [];
        if ($v['exact'] !== null) {
            $res = RitaArith::text($v['exact']);
            return $this->out(true, 'expr', $v['exact'], "{$text} = {$res}", $steps, [], $v['approx']);
        }
        return $this->out(true, 'expr', null, "{$text} ≈ " . self::approxText($v['approx']), $steps, [], $v['approx']);
    }

    /**
     * Проценты словами: «число, 12 процентов которого составляют 18» → 150; «на сколько процентов 40 больше 16» → 150;
     * «сколько процентов составляет 30 от 120» / «какой процент 30 от 120» → 25. Процент от числа («20 % от 150») —
     * в выражении.
     */
    private function percent(): ?array
    {
        $w = array_values(array_filter($this->toks, fn($x) => !in_array($x['t'], ['dot', 'comma'], true)));
        $low = array_map(fn($x) => $x['t'] === 'num' ? '#' : ($x['t'] === 'pct' ? 'процент' : $x['low']), $w);
        $nums = array_values(array_map(fn($x) => $x['v'], array_filter($w, fn($x) => $x['t'] === 'num')));
        $line = implode(' ', $low);
        if (count($nums) !== 2) return null;
        [$a, $b] = $nums;
        $hundred = [100, 1];
        if (preg_match('/число,? # процент\S* которого (составля\S*|равн\S*|будет|будут) #/u', $line) || preg_match('/# процент\S* (от )?(какого )?числа (составля\S*|равн\S*) #/u', $line)) {
            if ($a[0] === 0) throw new DivisionByZeroError('E_DIV0');
            $v = RitaArith::op('/', RitaArith::op('*', $b, $hundred), $a);
            return $this->out(true, 'percent', $v, 'Это число ' . $this->num($v), ["{$this->num($b)} : {$this->num($a)} · 100 = {$this->num($v)}"]);
        }
        if (preg_match('/на сколько процент\S* # (больше|меньше) #/u', $line, $m)) {
            if ($b[0] === 0) throw new DivisionByZeroError('E_DIV0');
            $d = RitaArith::op('-', $a, $b); $d = [abs($d[0]), $d[1]];
            $v = RitaArith::op('/', RitaArith::op('*', $d, $hundred), $b);
            return $this->out(true, 'percent', $v, "На {$this->num($v)} %", ["({$this->num(self::maxF($a, $b))} − {$this->num(self::minF($a, $b))}) : {$this->num($b)} · 100 = {$this->num($v)}"]);
        }
        if (preg_match('/(сколько процент\S* (составля\S* )?|как\S* процент\S* (составля\S* )?)# от #/u', $line)) {
            if ($b[0] === 0) throw new DivisionByZeroError('E_DIV0');
            $v = RitaArith::op('/', RitaArith::op('*', $a, $hundred), $b);
            return $this->out(true, 'percent', $v, "{$this->num($v)} %", ["{$this->num($a)} : {$this->num($b)} · 100 = {$this->num($v)}"]);
        }
        return null;
    }

    private function physics(string $text): ?array
    {
        $r = (new RitaPhysics($this->mem))->solve($text);
        return $r === null ? null : $this->out($r['ok'], $r['ok'] ? $r['kind'] : 'calculus', null, $r['answer'], $r['steps']);
    }

    private function geometry(string $text): ?array
    {
        $r = (new RitaGeometry())->solve($text);
        return $r === null ? null : $this->out($r['ok'], $r['ok'] ? $r['kind'] : 'calculus', null, $r['answer'], $r['steps']);
    }

    private function discrete(string $text): ?array
    {
        $r = (new RitaDiscrete())->solve($text);
        return $r === null ? null : $this->out($r['ok'], $r['ok'] ? $r['kind'] : 'calculus', null, $r['answer'], $r['steps']);
    }

    private function calculus(string $text): ?array
    {
        $r = (new RitaCalculus($this->mem, $this->trace))->solve($text);
        return $r === null ? null : $this->out($r['ok'], $r['ok'] ? $r['kind'] : 'calculus', null, $r['answer'], $r['steps']);
    }

    /** Неравенство или система линейных уравнений — тем же ядром, что задачи сознания; иначе null. */
    private function kinds(string $text): ?array
    {
        $isIneq = (bool)preg_match('/[<>≤≥]/u', $text);
        $linSys = RitaKinds::parseSystem($text);
        // Многочленное неравенство и линейная система — ядром сознания с развёрнутым решением (37-SOLUTION).
        if (($isIneq && RitaKinds::parseInequality($text) !== null) || $linSys !== null) {
            $r = $this->core($text);
            if ($r !== null) return $r;
        }
        // Неравенство любого вида и нелинейная система — решателем уравнений (38-EQUATIONS, D-238l).
        $E = new RitaEquation($this->mem, $this->trace);
        $r = $isIneq ? $E->inequality($text) : (substr_count($text, '=') >= 2 ? $E->system($text) : null);
        if ($r === null) return null;
        $a = (string)$r['answer'];
        $a = $r['ok'] ? 'Ответ: ' . $a . '.' : mb_strtoupper(mb_substr($a, 0, 1)) . mb_substr($a, 1) . '.';
        return $this->out($r['ok'], $isIneq ? 'inequality' : 'system', null, $a, $r['steps']);
    }

    /** Ядро сознания: план и прогон; не его вид или отказ — null (решит решатель уравнений). */
    private function core(string $text): ?array
    {
        $heart = new RitaHeart($this->mem);
        try { $plan = $heart->core->plan($text); } catch (InvalidArgumentException) { return null; }
        $op = (string)($plan['steps'][0]['op'] ?? '');
        if (!in_array($op, ['system', 'inequality'], true)) return null;
        try { $run = $heart->run($plan['steps']); } catch (InvalidArgumentException) { return null; }
        $answer = trim((string)$run['answer']);
        if ($answer === '' || $run['state'] !== 'done') return null;
        if (!preg_match('/^(Ответ|Система|У системы)/u', $answer)) $answer = 'Ответ: ' . $answer;   // «x ∈ …» не с заглавной
        $steps = [];
        foreach ((array)($run['solution']['methods'][0]['steps'] ?? []) as $st) $steps[] = trim(($st['title'] ?? '') . (isset($st['formula']) && $st['formula'] !== '' ? ': ' . $st['formula'] : ''));
        return $this->out(true, $op, null, $answer, $steps);
    }

    /** Уравнение по таблице алгоритмов (rita_eq_algo); не уравнение или нет алгоритма — null, решает прежний разбор. */
    private function tableEquation(string $text): ?array
    {
        $E = new RitaEquation($this->mem, $this->trace);
        $r = $E->solve($text);
        if ($r === null) return null;
        // Уравнение узнано, но не решено — честный отказ с причиной, а не чужой разбор (иначе «2^x = 8» читалось как 2^8).
        if (!$r['ok']) { $a = $E->answer($r); return $this->out(false, 'equation', null, mb_strtoupper(mb_substr($a, 0, 1)) . mb_substr($a, 1) . '.', $r['steps']); }
        $value = count($r['roots']) === 1 && $r['roots'][0]['exact'] !== null ? $r['roots'][0]['exact'] : null;
        $ans = $r['any'] ? "{$r['var']} — любое число" : ($r['none'] ? 'Действительных корней нет' : 'Ответ: ' . $E->answer($r));
        return $this->out(true, 'equation', $value, $ans, $r['steps']);
    }

    // ── 3. Уравнение ───────────────────────────────────────────────────────────────────────────────────────────────

    private function equation(): ?array
    {
        $t = array_values(array_filter($this->toks, fn($x) => !in_array($x['t'], ['dot', 'comma'], true) && !preg_match('/^(реши|решите|решить|уравнение|найди|найдите|чему|равен|равно|икс|неизвестное|корень|корни)$/u', $x['low'])));
        $eq = array_keys(array_filter($t, fn($x) => $x['t'] === 'eq'));
        if (count($eq) !== 1 || !array_filter($t, fn($x) => $x['t'] === 'var')) return null;
        $L = array_slice($t, 0, $eq[0]); $R = array_slice($t, $eq[0] + 1);
        foreach ([...$L, ...$R] as $x) if ($x['t'] === 'word') return null;
        $l = (new RitaMathLinear($L))->parse(); $r = (new RitaMathLinear($R))->parse();
        if ($l === null || $r === null) return $this->out(false, 'equation', null, 'Это уравнение не первой степени — такие я пока решать не умею', [], ['уравнение не первой степени']);
        // k1·x + c1 = k2·x + c2 → (k1 − k2)·x = c2 − c1
        $k = RitaArith::op('-', $l[0], $r[0]); $c = RitaArith::op('-', $r[1], $l[1]);
        $src = trim(implode(' ', array_map(fn($x) => $x['src'], $t)));
        if ($k[0] === 0) return $this->out(false, 'equation', null, $c[0] === 0 ? 'Подходит любое число: обе части равны всегда' : 'Решений нет: равенство неверно при любом x', ["{$src}"], ['нет единственного решения']);
        $x = RitaArith::op('/', $c, $k);
        $name = mb_strtolower((string)(array_values(array_filter($t, fn($y) => $y['t'] === 'var'))[0]['src'] ?? 'x'));
        // Проверка подстановкой: обе части при найденном значении.
        $lv = RitaArith::op('+', RitaArith::op('*', $l[0], $x), $l[1]); $rv = RitaArith::op('+', RitaArith::op('*', $r[0], $x), $r[1]);
        $X = RitaArith::text($x);
        $steps = [RitaArith::text($k) . " · {$name} = " . RitaArith::text($c), "{$name} = " . RitaArith::text($c) . ' : ' . RitaArith::text($k) . " = {$X}",
            "проверка: при {$name} = {$X} левая часть " . RitaArith::text($lv) . ', правая ' . RitaArith::text($rv) . ($lv === $rv ? ' — верно' : ' — не сходится')];
        return $this->out($lv === $rv, 'equation', $x, "Ответ: {$name} = {$X}", $steps);
    }

    // ── 4. Текстовая задача ────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Слово: лемма существительного, глагола, падежи. Форма многозначна («орехов» — орех и фамилия, «Коле» — Коля, кол и
     * кола, «марки» — марка и Марк): выбирается по смыслу — уже упомянутое в задаче, понятие картины мира, нужная форма
     * ($want: падеж или точная форма — после числа «2 марки» только родительный единственного), у имени с большой буквы —
     * лемма на -а/-я, долговременный словарь.
     */
    private function an(string $w, array $want = [], bool $cap = false): array
    {
        $a = $this->word->analyze($w);
        $best = null; $bestScore = -INF; $verb = null; $gram = [];
        foreach ($a as $x) {
            $pos = (string)($x['pos'] ?? '');
            if ($pos === 'VERB' && $verb === null) $verb = (string)$x['lemma'];
            if ($pos !== 'NOUN') continue;
            $l = (string)$x['lemma']; $g = (string)($x['gram'] ?? '');
            $gram[] = $g;
            $score = (isset($this->seen[$l]) ? 8 : 0) + ($this->world->findByName($l, []) !== null ? 4 : 0) + (($x['status'] ?? '') === 'kb' ? 1 : 0)
                + ($want !== [] && $g === $want[0] ? 5 : ($want !== [] && in_array($g, $want, true) ? 4 : 0)) + ($want !== [] && in_array(explode('_', $g)[0], $want, true) ? 3 : 0) + ($cap && preg_match('/[ая]$/u', $l) ? 5 : 0);
            if ($score > $bestScore) { $bestScore = $score; $best = $l; }
        }
        if ($best !== null && $cap && $this->world->findByName($best, []) === null) $this->proper[$best] = true;
        return ['noun' => $best, 'verb' => $verb, 'gram' => $gram, 'adj' => (bool)array_filter($a, fn($x) => in_array($x['pos'] ?? '', ['ADJ', 'PRTF'], true))];
    }

    /**
     * Формы существительного после числа: 1 — именительный и винительный единственного («1 марка»), 2–4 — родительный
     * единственного («2 марки»), 5 и больше — родительный множественного («5 марок»); после дроби — родительный
     * единственного. В косвенных падежах («у трёх кошек», «между 7 детьми») — любые формы множественного.
     */
    private static function afterNum(array $v): array
    {
        $any = ['gen_pl', 'dat_pl', 'ins_pl', 'prep_pl', 'gen', 'dat', 'ins', 'prep'];
        if ($v[1] !== 1) return ['gen_sg', ...$any];
        $k = abs($v[0]) % 100; $d = $k % 10;
        if ($k >= 11 && $k <= 14) return ['gen_pl', 'acc_pl', ...$any];
        if ($d === 1) return ['nom_sg', 'acc_sg', ...$any];
        if ($d >= 2 && $d <= 4) return ['gen_sg', 'acc_pl', ...$any];
        return ['gen_pl', 'acc_pl', ...$any];
    }

    /** Существительное после числа на позиции $i — в дательном множественного («по 4 пакетам»)? */
    private function isDatPl(array $p, int $i): bool
    {
        for ($j = $i + 1; $j <= $i + 3 && isset($p[$j]) && $p[$j]['t'] === 'word'; $j++) {
            $a = $this->an($p[$j]['low']);
            if ($a['noun'] !== null) return (bool)array_filter($a['gram'], fn($g) => $g === 'dat_pl') && !array_filter($a['gram'], fn($g) => str_starts_with($g, 'gen'));
        }
        return false;
    }

    /** Слово с большой буквы — возможно, имя. */
    private function cap(array $tok): bool { return (bool)preg_match('/^\p{Lu}/u', (string)$tok['src']); }

    /** Запомнить упомянутое понятие задачи — следующие формы выбираются в его пользу. */
    private function saw(?string $lemma): ?string { if ($lemma !== null) $this->seen[$lemma] = true; return $lemma; }

    private function problem(): ?array
    {
        // Предложения.
        $sents = []; $cur = [];
        foreach ($this->toks as $x) { if ($x['t'] === 'dot') { if ($cur) $sents[] = ['toks' => $cur, 'q' => $x['v'] === '?']; $cur = []; } else $cur[] = $x; }
        if ($cur) $sents[] = ['toks' => $cur, 'q' => (bool)array_filter($cur, fn($x) => in_array($x['low'], ['сколько'], true))];
        if (count($sents) < 1) return null;
        $qi = null;
        foreach ($sents as $k => $s) if ($s['q'] || array_filter($s['toks'], fn($x) => preg_match('/^(сколько|какова|каков|какой|какую|какое|чему)$/u', $x['low']))) $qi = $k;
        if ($qi === null) return null;
        // Вопрос в одном предложении с условием: «У Маши 5 яблок, она отдала 2 — сколько осталось?» — отделить по «сколько».
        $q = $sents[$qi]['toks'];
        $at = null; foreach ($q as $k => $x) if (in_array($x['low'], ['сколько', 'какова', 'каков', 'какой', 'какую', 'какое'], true)) { $at = $k; break; }
        $cond = array_map(fn($s) => $s['toks'], array_slice($sents, 0, $qi));
        if ($at !== null && $at > 0) {
            $before = array_slice($q, 0, $at);
            // «на сколько», «во сколько» — предлог принадлежит вопросу.
            while ($before && in_array(end($before)['low'], ['на', 'во', 'в'], true)) { array_pop($before); $at--; }
            if ($before && array_filter($before, fn($x) => $x['t'] === 'num')) { $cond[] = $before; $q = array_slice($q, $at); }
        }
        $S = new RitaMathSituation();
        foreach ($cond as $c) $this->read($c, $S);
        if ($S->facts === [] && $S->shareOf === null && $S->rate === null && !array_filter($q, fn($x) => $x['t'] === 'num')) return null;
        return $this->ask($q, $S);
    }

    /** Прочесть предложение условия в ситуацию. */
    private function read(array $toks, RitaMathSituation $S): void
    {
        // Части через запятую с новым глаголом — отдельные события: «Маша купила 3, а потом съела 2».
        $parts = [[]];
        foreach ($toks as $x) {
            if ($x['t'] === 'comma' || in_array($x['low'], ['а', 'потом', 'затем', 'после', 'но'], true)) { if (end($parts) !== []) $parts[] = []; continue; }
            $parts[count($parts) - 1][] = $x;
        }
        foreach ($parts as $p) if ($p) $this->event($p, $S);
    }

    /** Одно событие: кто, что сделал, сколько чего. */
    private function event(array $p, RitaMathSituation $S): void
    {
        $owner = null; $to = null; $verb = null; $kind = null; $per = null; $times = null; $diff = null; $ref = null; $each = false; $share = null;
        $place = null; $into = null;   // «в магазине было» — где лежит; «положил в коробку» — куда
        $qty = [];   // [{v, noun}]
        $cont = [];  // «в 27 ящиках», «в одном пакете» — вместилища с числом
        $n = count($p);
        for ($i = 0; $i < $n; $i++) {
            $x = $p[$i]; $w = $x['low'];
            if ($x['t'] === 'num') {
                // Число и существительное за ним (через 0–2 прилагательных).
                $noun = null;
                for ($j = $i + 1; $j <= $i + 3 && isset($p[$j]) && $p[$j]['t'] === 'word'; $j++) {
                    $a = $this->an($p[$j]['low'], self::afterNum($x['v']));
                    if ($a['noun'] !== null && !preg_match('/^(раз|раза|больше|меньше)$/u', $p[$j]['low'])) { $noun = $this->saw($a['noun']); break; }
                    if (!$a['adj']) break;
                }
                // «в 3 раза больше», «на 2 больше»
                $prev = $p[$i - 1]['low'] ?? '';
                $after = $p[$i + 1]['low'] ?? '';
                if (in_array($prev, ['в', 'во'], true) && preg_match('/^раз/u', $after)) { $times = $x['v']; continue; }
                if ($prev === 'на' && ($noun === null || preg_match('/^(больше|меньше)$/u', $p[$i + 2]['low'] ?? '') || preg_match('/^(больше|меньше)$/u', $after))) { $diff = ['v' => $x['v'], 'noun' => $noun]; continue; }
                // «по 4 пакетам» (дательный множественного) — разложили в столько вместилищ; «по 6 конфет» — в каждом.
                if ($prev === 'по' && $noun !== null && $this->isDatPl($p, $i)) { $kind = $kind ?? 'share'; $share = $x['v']; $S->containers = ['v' => $x['v'], 'noun' => $noun]; continue; }
                if ($prev === 'по') { $per = ['v' => $x['v'], 'noun' => $noun]; continue; }
                // «в 27 ящиках», «в одном пакете», «на 3 полках» — вместилища, а не сосчитанное.
                if (in_array($prev, ['в', 'во', 'на'], true) && $noun !== null && !preg_match('/^раз/u', $after)) { $cont[] = ['v' => $x['v'], 'noun' => $noun]; continue; }
                if (in_array($prev, ['между', 'на'], true) && $noun !== null && $this->world->findByName($noun, []) !== null && $kind === 'share') { $share = $x['v']; continue; }
                $qty[] = ['v' => $x['v'], 'noun' => $noun, 'prev' => $prev];
                continue;
            }
            if ($x['t'] !== 'word') continue;
            if ($w === 'у' && isset($p[$i + 1]) && $p[$i + 1]['t'] === 'word') { $o = $this->an($p[$i + 1]['low'], ['gen'], $this->cap($p[$i + 1])); if ($o['noun'] !== null) { $o['noun'] = $this->saw($o['noun']); if (($p[$i - 1]['low'] ?? '') === 'чем') $ref = $o['noun']; else $owner = $o['noun']; $i++; } continue; }
            if ($w === 'чем' && ($p[$i + 1]['low'] ?? '') !== 'у' && isset($p[$i + 1]) && $p[$i + 1]['t'] === 'word') { $o = $this->an($p[$i + 1]['low'], ['nom'], $this->cap($p[$i + 1])); if ($o['noun'] !== null) { $ref = $this->saw($o['noun']); $i++; } continue; }
            // «в магазине», «в коробке», «на полке» — место (предложный); «в коробку», «на полку» — куда (винительный).
            if (in_array($w, ['в', 'во', 'на'], true) && isset($p[$i + 1]) && $p[$i + 1]['t'] === 'word' && !$this->cap($p[$i + 1])) {
                $pa = $this->an($p[$i + 1]['low'], ['prep_sg', 'prep_pl', 'prep']);
                if ($pa['noun'] !== null && array_filter($pa['gram'], fn($g) => str_starts_with($g, 'prep'))) { $place = $this->saw($pa['noun']); $i++; continue; }
                if ($pa['noun'] !== null && array_filter($pa['gram'], fn($g) => str_starts_with($g, 'acc'))) { $into = $this->saw($pa['noun']); $i++; continue; }
            }
            if (in_array($w, ['больше', 'меньше'], true)) { $kind = $w === 'больше' ? 'more' : 'less'; continue; }
            if (in_array($w, ['каждый', 'каждой', 'каждом', 'каждая', 'каждое', 'каждому', 'каждую'], true)) { $each = true; continue; }
            if (in_array($w, ['поровну', 'разделили', 'разделил', 'разделила', 'поделили', 'поделил', 'поделила', 'раздали', 'разложили', 'разложил', 'разложила', 'рассадили'], true)) { $kind = 'share'; continue; }
            if (in_array($w, ['еще', 'ещё'], true)) { $verb = $verb ?? 'gain'; continue; }
            $a = $this->an($w, [], $this->cap($x));
            // С большой буквы — обычно имя («Маша»), но первое слово предложения («Продали …») или слово без прочтения
            // существительным — глагол.
            if ($a['verb'] !== null && $verb === null && (!$this->cap($x) || $i === 0 || $a['noun'] === null)) {
                $l = $a['verb'];
                if (preg_match(self::LOSS, $l) || preg_match(self::LOSS, $w)) $verb = 'loss';
                elseif (preg_match(self::GAIN, $l) || preg_match(self::GAIN, $w)) $verb = 'gain';
                elseif (preg_match(self::HAVE, $l) || preg_match(self::HAVE, $w)) $verb = 'have';
                elseif (preg_match('/^(стоить|стоит|весить|весит|проход|проезжа|пролета|проплыва|дела|делает|печ|шь|чита|выпуска)/u', $l)) $verb = 'rate';
                continue;
            }
            // Имя (с большой буквы) — владелец или получатель.
            // Имя (с большой буквы, не первое слово или не известное понятие): в дательном — получатель («отдала Коле»),
            // иначе — кто действует.
            if ($a['noun'] !== null && $this->cap($x) && ($i > 0 || $this->world->findByName($a['noun'], []) === null) && !in_array($w, ['в', 'на', 'у', 'за', 'из', 'к'], true)) {
                $d = $this->an($w, ['dat'], true);
                if ($owner !== null && $d['noun'] !== null && array_filter($d['gram'], fn($g) => str_starts_with($g, 'dat'))) $to = $this->saw($d['noun']);
                elseif ($owner === null) $owner = $this->saw($this->an($w, ['nom'], true)['noun']);
                continue;
            }
        }
        // Действует человек, а лежит в месте: «Петя съел 14 конфет» после «в коробке было 20» — убыль из коробки (ниже).
        $owner = $owner ?? $place ?? $S->lastOwner;
        $to = $to ?? $into;
        // Число без существительного — то же, о чём шла речь.
        foreach ($qty as &$q) $q['noun'] = $q['noun'] ?? $S->lastNoun;
        unset($q);
        // Вместилища: «в одном пакете 12 конфет» — сколько в одном (как цена за штуку); «в 27 ящиках 27 деталей» — всего
        // в стольких ящиках (дальше «сколько в каждом» — деление).
        if ($cont !== [] && $qty !== [] && $per === null) {
            $c = $cont[0]; $q0 = $qty[0];
            if ($c['v'] === [1, 1]) { $S->rate = ['per' => $c['noun'], 'unit' => $q0['noun'], 'v' => $q0['v'], 'src' => [$c, $q0]]; $S->lastNoun = $q0['noun']; return; }
            $S->containers = $c;
            $S->set($owner === $S->lastOwner && $place === null ? $owner : $owner, $q0['noun'], $q0['v'], null);
            return;
        }
        if ($cont !== [] && $kind === 'share' && $share === null) { $share = $cont[0]['v']; $S->containers = $cont[0]; }

        // Группы: «в 3 коробках по 6 конфет», «3 коробки по 6», «в каждой из 3 коробок 6 конфет».
        if ($per !== null && ($qty || $cont)) {
            $g = $cont[0] ?? $qty[0];
            $tot = RitaArith::op('*', $g['v'], $per['v']);
            $noun = $per['noun'] ?? $S->lastNoun;
            $S->set($owner, $noun, $tot, "{$this->num($g['v'])} · {$this->num($per['v'])} = {$this->num($tot)} ({$this->countText($per['v'], $noun)} в каждой из {$this->num($g['v'])})");
            $S->group = ['n' => $g['v'], 'of' => $g['noun'], 'per' => $per['v'], 'noun' => $noun];
            return;
        }
        if ($each && count($qty) >= 2) {
            [$a, $b] = $qty;
            $tot = RitaArith::op('*', $a['v'], $b['v']);
            $S->set($owner, $b['noun'], $tot, "{$this->num($a['v'])} · {$this->num($b['v'])} = {$this->num($tot)}");
            $S->group = ['n' => $a['v'], 'of' => $a['noun'], 'per' => $b['v'], 'noun' => $b['noun']];
            return;
        }
        // Поровну: «12 конфет разделили поровну между 4 детьми».
        if ($kind === 'share' && !$qty && $share !== null && ($tv = $S->valuesOf($S->lastNoun)) !== [] && ($tot = end($tv)) !== null) {
            $S->shareOf = ['total' => $tot, 'noun' => $S->lastNoun, 'by' => $share, 'among' => $S->containers['noun'] ?? null, 'into' => $S->containers !== null];
            return;
        }
        if ($kind === 'share' && $qty) {
            $whole = $qty[0];
            $m = $share ?? ($qty[1]['v'] ?? null);
            if ($m === null) return;
            $S->shareOf = ['total' => $whole['v'], 'noun' => $whole['noun'] ?? $S->lastNoun, 'by' => $m, 'among' => $qty[1]['noun'] ?? null];
            $S->lastNoun = $whole['noun'] ?? $S->lastNoun;
            return;
        }
        // Сравнение: «у Пети на 3 больше, чем у Маши», «в 2 раза меньше».
        if (($diff !== null || $times !== null) && in_array($kind, ['more', 'less'], true)) {
            $noun = $diff['noun'] ?? ($qty[0]['noun'] ?? $S->lastNoun);
            $base = $ref !== null ? $S->get($ref, $noun) : $S->lastValue($noun, $owner);
            $refName = $ref ?? $S->lastOwnerOf($noun, $owner);
            if ($base === null) { $S->pending[] = compact('owner', 'noun', 'diff', 'times', 'kind', 'refName'); return; }
            $v = $diff !== null ? RitaArith::op($kind === 'more' ? '+' : '-', $base, $diff['v']) : RitaArith::op($kind === 'more' ? '*' : '/', $base, $times);
            $sign = $diff !== null ? ($kind === 'more' ? '+' : '−') : ($kind === 'more' ? '·' : ':');
            $S->set($owner, $noun, $v, "{$this->num($base)} {$sign} {$this->num($diff['v'] ?? $times)} = {$this->num($v)}");
            return;
        }
        // Цена и скорость: «1 тетрадь стоит 12 рублей», «за 2 часа проходит 10 км», «5 тетрадей стоят 60 рублей».
        if ($verb === 'rate' && count($qty) >= 1) {
            $count = null; $measure = null;
            foreach ($qty as $q) { if (in_array($q['prev'], ['за'], true) || $count === null && $measure === null && count($qty) > 1) { $count = $count ?? $q; continue; } $measure = $measure ?? $q; }
            if ($count === null && count($qty) === 1) $count = ['v' => [1, 1], 'noun' => $S->lastNoun ?? $owner];
            if ($measure === null) return;
            $S->rate = ['per' => $count['noun'], 'unit' => $measure['noun'], 'v' => RitaArith::op('/', $measure['v'], $count['v']), 'src' => [$count, $measure]];
            return;
        }
        if (!$qty) return;
        // Передача: «Маша отдала Пете 2 яблока».
        foreach ($qty as $q) {
            $noun = $q['noun'];
            if ($verb === 'loss') {
                // У действующего этого нет, а есть у одного другого (коробка, магазин) — убыль оттуда.
                if ($S->get($owner, $noun) === null && count($holders = $S->holdersOf($noun)) === 1) $owner = $holders[0];
                $S->changes[] = ['owner' => $owner, 'noun' => $noun, 'delta' => [-$q['v'][0], $q['v'][1]]];
                $before = $S->get($owner, $noun);
                if ($before === null) { $S->set($owner, $noun, RitaArith::op('-', [0, 1], $q['v']), null); $S->unknownStart[] = [$owner, $noun]; }
                else $S->set($owner, $noun, RitaArith::op('-', $before, $q['v']), "{$this->num($before)} − {$this->num($q['v'])} = {$this->num(RitaArith::op('-', $before, $q['v']))}");
                if ($to !== null) { $b2 = $S->get($to, $noun) ?? [0, 1]; $S->set($to, $noun, RitaArith::op('+', $b2, $q['v']), $S->get($to, $noun) !== null ? "{$this->num($b2)} + {$this->num($q['v'])} = {$this->num(RitaArith::op('+', $b2, $q['v']))}" : null); }
            } elseif ($verb === 'gain') {
                $tgt = $to ?? $owner;
                $S->changes[] = ['owner' => $tgt, 'noun' => $noun, 'delta' => $q['v']];
                $before = $S->get($tgt, $noun);
                $after = RitaArith::op('+', $before ?? [0, 1], $q['v']);
                $S->set($tgt, $noun, $after, $before !== null ? "{$this->num($before)} + {$this->num($q['v'])} = {$this->num($after)}" : null);
            } else {
                // «Было», «есть», «у Маши 5 яблок» и перечисление «3 яблока и 2 груши» — состояние.
                $S->set($owner, $noun, $q['v'], null);
            }
        }
        $S->resolvePending(fn($x) => $this->num($x));
    }

    /** Вопрос по ситуации. */
    private function ask(array $q, RitaMathSituation $S): ?array
    {
        $ph = $this->ph();
        $low = array_map(fn($x) => $x['low'], $q);
        $has = fn(string $re) => (bool)array_filter($low, fn($w) => preg_match($re, $w));
        // Чего сколько: существительное после «сколько» (родительный); у кого: «у X».
        // Предмет вопроса — первое существительное после «сколько», кроме владельца («у неё», «у Маши») и сосчитанного
        // числом («у трёх кошек»).
        $target = null; $targets = []; $owner = null; $qnums = []; $skip = [];
        $after = false;
        foreach ($q as $k => $x) {
            if ($x['t'] === 'num') {
                $noun = null;
                for ($j = $k + 1; $j <= $k + 3 && isset($q[$j]) && $q[$j]['t'] === 'word'; $j++) { $a = $this->an($q[$j]['low'], self::afterNum($x['v'])); if ($a['noun'] !== null) { $noun = $a['noun']; $skip[$j] = true; break; } if (!$a['adj']) break; }
                $qnums[] = ['v' => $x['v'], 'noun' => $noun, 'prev' => $q[$k - 1]['low'] ?? ''];
                continue;
            }
            if ($x['t'] !== 'word') continue;
            if ($x['low'] === 'сколько') { $after = true; continue; }
            if ($x['low'] === 'у' && isset($q[$k + 1]) && $q[$k + 1]['t'] === 'word') {
                $o = $q[$k + 1]['low'];
                // «у неё», «у него» — тот, о ком речь; «у них» — у всех вместе.
                if (preg_match('/^(нее|него|ней)$/u', $o)) $owner = $S->lastOwner;
                elseif ($o === 'них') $owner = null;
                elseif (($a = $this->an($o, ['gen'], $this->cap($q[$k + 1])))['noun'] !== null) $owner = $a['noun'];
                $skip[$k + 1] = true;
                continue;
            }
            if ($after && !isset($skip[$k]) && !preg_match('/^(раз|раза|всего|вместе|было|стало|осталось)$/u', $x['low'])) {
                $a = $this->an($x['low'], ['gen']);
                // «сколько яблок и груш» — несколько предметов через «и».
                if ($a['noun'] !== null && $a['verb'] === null && ($target === null || ($low[$k - 1] ?? '') === 'и')) { $target = $target ?? $a['noun']; $targets[] = $a['noun']; }
            }
        }
        if (count($targets) > 1) {
            $vals = []; foreach ($targets as $tg) foreach ($S->valuesOf($tg, $owner) as $kk => $v) if ($S->hasNoun($tg)) $vals[$kk] = $v;
            if ($vals === [] || count(array_filter($targets, fn($tg) => $S->hasNoun($tg))) < count($targets)) {
                $miss = array_values(array_filter($targets, fn($tg) => !$S->hasNoun($tg)));
                return $this->out(false, 'total', null, $ph->say('mind.unknown', ['items' => implode(' и ', array_map(fn($tg) => $this->inflect($tg, 'gen_pl'), $miss))]), $S->steps, $miss);
            }
            $sum = array_reduce($vals, fn($a, $v) => RitaArith::op('+', $a, $v), [0, 1]);
            $steps = $S->steps; $steps[] = implode(' + ', array_map(fn($v) => $this->num($v), $vals)) . ' = ' . RitaArith::text($sum);
            return $this->out(true, 'total', $sum, $ph->say('mind.total', ['n' => RitaArith::text($sum)]), $steps);
        }
        // «у детей», «у ребят» — не один из владельцев задачи, значит у всех вместе.
        if ($owner !== null && !in_array($owner, $S->owners(), true)) $owner = null;
        $steps = $S->steps;
        $why = [];
        // «Сколько деталей в каждом ящике?» — всего, делённое на число вместилищ.
        if ($S->shareOf === null && $S->containers !== null && $has('/^кажд/u') && ($tv = $S->valuesOf($target ?? $S->lastNoun)) !== [] && ($tot = end($tv)) !== null) {
            $S->shareOf = ['total' => $tot, 'noun' => $target ?? $S->lastNoun, 'by' => $S->containers['v'], 'among' => $S->containers['noun'], 'into' => true];
        }

        // Поровну: «сколько получил каждый?», «сколько осталось?» (остаток).
        if ($S->shareOf !== null) {
            $sh = $S->shareOf;
            $each = RitaArith::op('/', $sh['total'], $sh['by']);
            if ($has('/^(остал|лишн|остаток)/u') && $sh['total'][1] === 1 && $sh['by'][1] === 1) {
                $r = $sh['total'][0] % $sh['by'][0];
                $steps[] = "{$this->num($sh['total'])} : {$this->num($sh['by'])} = " . intdiv($sh['total'][0], $sh['by'][0]) . " (остаток {$r})";
                return $this->out(true, 'share', [$r, 1], 'Останется ' . $this->countText([$r, 1], $sh['noun']), $steps);
            }
            $steps[] = "{$this->num($sh['total'])} : {$this->num($sh['by'])} = {$this->num($each)}";
            // Разложили по вместилищам — «в каждом пакете …»; поделили между людьми — «каждому достанется …».
            $lead = !empty($sh['into']) && $sh['among'] !== null ? 'В каждом ' . $this->inflect($sh['among'], 'prep_sg') : 'Каждому достанется';
            if (!empty($sh['into']) && $sh['among'] !== null && $each[1] === 1) return $this->out(true, 'share', $each, "{$lead} " . $this->countText($each, $sh['noun']), $steps);
            if ($each[1] !== 1 && $this->countable($sh['noun'])) {
                $whole = intdiv($sh['total'][0], $sh['by'][0]); $r = $sh['total'][0] % $sh['by'][0];
                return $this->out(true, 'share', [$whole, 1], 'Каждому достанется ' . $this->countText([$whole, 1], $sh['noun']) . ", и {$r} останется", $steps);
            }
            return $this->out(true, 'share', $each, 'Каждому достанется ' . $this->countText($each, $sh['noun']), $steps);
        }
        // Цена/скорость: «сколько стоят 5 тетрадей?», «сколько тетрадей можно купить на 60 рублей?».
        if ($S->rate !== null) {
            $r = $S->rate;
            foreach ($qnums as $qn) {
                if ($qn['noun'] === $r['unit'] || (($target !== null && $target === $r['per']) && $qn['noun'] !== $r['per'])) {
                    $v = RitaArith::op('/', $qn['v'], $r['v']);
                    $whole = [intdiv($v[0], $v[1]), 1];
                    $steps[] = "{$this->num($qn['v'])} : {$this->num($r['v'])} = {$this->num($v)}";
                    return $this->out(true, 'rate', $whole, self::cap1($this->countText($whole, $r['per'])), $steps);
                }
                $v = RitaArith::op('*', $qn['v'], $r['v']);
                $steps[] = "{$this->num($qn['v'])} · {$this->num($r['v'])} = {$this->num($v)}";
                return $this->out(true, 'rate', $v, self::cap1($this->countText($v, $r['unit'])), $steps);
            }
            return null;
        }
        // Разница и отношение: «на сколько больше», «во сколько раз».
        if ($has('/^сколько$/u') && in_array('на', $low, true) && $has('/^(больше|меньше)$/u')) {
            $vals = $S->valuesOf($target);
            // Одно количество, которое изменилось: «на сколько меньше стало?» — на размер изменения.
            if (count($vals) < 2 && $S->changes !== []) {
                $ch = end($S->changes); $d = [abs($ch['delta'][0]), $ch['delta'][1]];
                $steps[] = 'изменение: ' . ($ch['delta'][0] < 0 ? '−' : '+') . $this->num($d);
                return $this->out(true, 'compare', $d, 'На ' . $this->countText($d, $target ?? $ch['noun']), $steps);
            }
            if (count($vals) >= 2) {
                [$a, $b] = array_values($vals);
                $d = RitaArith::op('-', $a, $b); if ($d[0] < 0) $d = [-$d[0], $d[1]];
                $steps[] = "{$this->num(self::maxF($a, $b))} − {$this->num(self::minF($a, $b))} = {$this->num($d)}";
                return $this->out(true, 'compare', $d, 'На ' . $this->countText($d, $target ?? $S->lastNoun), $steps);
            }
        }
        if (in_array('во', $low, true) && $has('/^раз/u')) {
            $vals = $S->valuesOf($target);
            if (count($vals) >= 2) {
                [$a, $b] = array_values($vals);
                $big = self::maxF($a, $b); $small = self::minF($a, $b);
                $d = RitaArith::op('/', $big, $small);
                $steps[] = "{$this->num($big)} : {$this->num($small)} = {$this->num($d)}";
                return $this->out(true, 'compare', $d, 'В ' . $this->num($d) . ' ' . $this->timesWord($d), $steps);
            }
        }
        // Части по картине мира: «сколько лап у трёх кошек?», «у Маши 2 кошки и курица — сколько всего ног?».
        $partOf = $target !== null && !$S->hasNoun($target) ? $this->partConcepts($target) : [];
        if ($partOf !== []) {
            $items = [];
            foreach ($qnums as $qn) if ($qn['noun'] !== null && $qn['noun'] !== $target) $items[] = [$qn['noun'], $qn['v']];
            if ($items === []) foreach ($S->all() as [$o, $noun, $v]) if ($noun !== null && $noun !== $target) $items[] = [$noun, $v];
            // Без числа: «сколько ног у паука?» — один.
            if ($items === [] && $owner !== null && $this->world->findByName($owner, []) !== null) $items[] = [$owner, [1, 1]];
            if ($items !== []) {
                $sum = [0, 1]; $miss = [];
                foreach ($items as [$noun, $v]) {
                    $k = $this->partCount($noun, $partOf);
                    if ($k === null) { $miss[] = "сколько {$this->inflect($target, 'gen_pl')} у {$this->inflect($noun, 'gen_sg')}"; continue; }
                    $sub = RitaArith::op('*', $v, [$k, 1]);
                    $steps[] = "у {$this->inflect($noun, 'gen_sg')} {$this->countText([$k, 1], $target)}: {$this->num($v)} · {$k} = {$this->num($sub)}";
                    $sum = RitaArith::op('+', $sum, $sub);
                }
                if ($miss !== []) return $this->out(false, 'parts', null, 'Мне не хватает знания: ' . implode('; ', $miss), $steps, $miss);
                if (count($items) > 1) $steps[] = 'всего: ' . RitaArith::text($sum);
                return $this->out(true, 'parts', $sum, 'Всего ' . $this->countText($sum, $target), $steps);
            }
        }
        // Род по картине мира: «сколько всего фруктов?» — только то, что по родам фрукт.
        if ($target !== null && !$S->hasNoun($target) && ($cat = $this->category($target)) !== []) {
            $sum = [0, 1]; $in = []; $out = [];
            foreach ($S->all() as [$o, $noun, $v]) {
                if ($owner !== null && $o !== $owner) continue;
                if ($noun !== null && $this->isa($noun, $cat)) { $sum = RitaArith::op('+', $sum, $v); $in[] = $this->num($v); }
                elseif ($noun !== null) $out[] = "{$this->inflect($noun, 'nom_sg')} — не {$this->inflect($target, 'nom_sg')}";
            }
            if ($in !== []) {
                if (count($in) > 1) $steps[] = implode(' + ', $in) . ' = ' . RitaArith::text($sum);
                foreach ($out as $o) $steps[] = $o;
                return $this->out(true, 'category', $sum, 'Всего ' . $this->countText($sum, $target), $steps);
            }
        }
        // Спросили о том, чего в условии нет и что по картине мира ни с чем не связано, — честно, а не сумма всего подряд.
        if ($target !== null && !$S->hasNoun($target) && $S->facts !== [] && $partOf === []) {
            $names = array_values(array_unique(array_filter(array_map(fn($f) => $f[1], $S->all()))));
            $miss = ["какие из них — {$this->inflect($target, 'nom_pl')}: " . implode(', ', $names)];
            return $this->out(false, 'category', null, 'Мне не хватает знания: ' . $miss[0], $steps, $miss);
        }
        // Всего / осталось / стало.
        $vals = $S->valuesOf($target, $owner);
        if ($S->unknownStart !== [] && $has('/^(было|сначала|первоначально)$/u')) {
            // «Сколько было сначала?» — обратная задача: начальное = нынешнее + убыль.
            return null;
        }
        if ($has('/^(всего|вместе|сумм)/u') || ($owner === null && count($vals) > 1 && !$has('/^(остал|стал)/u'))) {
            if ($vals === []) return null;
            $sum = array_reduce($vals, fn($a, $v) => RitaArith::op('+', $a, $v), [0, 1]);
            if (count($vals) > 1) $steps[] = implode(' + ', array_map(fn($v) => $this->num($v), $vals)) . ' = ' . RitaArith::text($sum);
            return $this->out(true, 'total', $sum, 'Всего ' . $this->countText($sum, $target ?? $S->lastNoun), $steps);
        }
        if ($vals !== []) {
            $v = end($vals);
            if ($v[0] < 0) return $this->out(false, 'state', null, 'По условию получается меньше нуля — проверь числа', $steps, ['отрицательное количество']);
            $verb = $has('/^остал/u') ? 'Осталось' : ($has('/^стал/u') ? 'Стало' : null);
            $who = $owner !== null ? ' у ' . $this->inflect($owner, 'gen_sg') : '';
            $ans = $verb !== null ? "{$verb}{$who} " . $this->countText($v, $target ?? $S->lastNoun) : self::cap1(trim(($who !== '' ? ltrim($who) . ' ' : '') . $this->countText($v, $target ?? $S->lastNoun)));
            return $this->out(true, 'state', $v, $ans, $steps);
        }
        return null;
    }

    // ── Картина мира ───────────────────────────────────────────────────────────────────────────────────────────────

    /** Понятия-части с таким именем: «лапа», «нога» (нога → и лапа, и ножка — синонимы из rita_order math.part_alias). */
    private function partConcepts(string $lemma): array
    {
        $ids = $this->world->findAllByName($lemma, []);
        foreach ($this->mem->rows("SELECT dir FROM rita_order WHERE tbl = 'math.part_alias' AND version = 1 AND key_name = ?", [$lemma]) as $r) $ids[] = (string)$r['dir'];
        $ids = array_values(array_unique(array_filter($ids, fn($id) => (int)$this->mem->value("SELECT COUNT(*) FROM rita_relation WHERE rel = 'has_part' AND obj = ?", [$id]) > 0)));
        return $ids;
    }

    /** Сколько частей у понятия (с наследованием от рода) или null. */
    private function partCount(string $lemma, array $parts): ?int
    {
        $id = $this->world->findByName($lemma, []);
        if ($id === null) return null;
        foreach ($this->world->relations($id, 'has_part', true) as $r) if (in_array($r['obj'], $parts, true) && $r['qty'] !== null) return (int)$r['qty'];
        return null;
    }

    /** Понятия рода по имени (все значения): «фрукт» → фрукт-еда и фрукт. */
    private function category(string $lemma): array
    {
        $ids = $this->world->findAllByName($lemma, []);
        // Род — если у него есть виды.
        return array_values(array_filter($ids, fn($id) => (int)$this->mem->value("SELECT COUNT(*) FROM rita_relation WHERE rel = 'is_a' AND obj = ?", [$id]) > 0));
    }

    private function isa(string $lemma, array $cats): bool
    {
        foreach ($this->world->findAllByName($lemma, []) as $id) foreach ($cats as $c) if ($this->world->isa($id, $c)) return true;
        return false;
    }

    private function countable(?string $lemma): bool { return $lemma === null || !$this->word->isMass($lemma); }

    // ── Речь ───────────────────────────────────────────────────────────────────────────────────────────────────────

    private function num(array $f): string { return RitaArith::text($f); }

    private function inflect(?string $lemma, string $gram): string
    {
        if ($lemma === null) return '';
        $f = $this->word->inflect($lemma, $gram) ?? $lemma;
        return isset($this->proper[$lemma]) ? self::cap1($f) : $f;
    }

    /** «3 яблока», «5 яблок», «1 яблоко», «2,5 килограмма». */
    private function countText(array $v, ?string $lemma): string
    {
        $n = $this->num($v);
        if ($lemma === null) return $n;
        if ($v[1] !== 1) return $n . ' ' . $this->inflect($lemma, 'gen_sg');
        $k = abs($v[0]) % 100; $d = $k % 10;
        $gram = ($k >= 11 && $k <= 14) ? 'gen_pl' : ($d === 1 ? 'nom_sg' : (($d >= 2 && $d <= 4) ? 'gen_sg' : 'gen_pl'));
        // «1 яблоко», но винительный у одушевлённых и женского рода — «1 кошку» — здесь не нужен: ответ — именительный.
        return $n . ' ' . $this->inflect($lemma, $gram);
    }

    private function timesWord(array $v): string
    {
        if ($v[1] !== 1) return 'раза';
        $k = abs($v[0]) % 100; $d = $k % 10;
        return ($k >= 11 && $k <= 14) ? 'раз' : (($d >= 2 && $d <= 4) ? 'раза' : 'раз');
    }

    private static function cap1(string $s): string { return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1); }
    private static function maxF(array $a, array $b): array { return $a[0] * $b[1] >= $b[0] * $a[1] ? $a : $b; }
    private static function minF(array $a, array $b): array { return $a[0] * $b[1] >= $b[0] * $a[1] ? $b : $a; }

    public static function approxText(float $x): string { return str_replace('.', ',', rtrim(rtrim(number_format($x, 4, '.', ''), '0'), '.')); }

    private function out(bool $ok, string $kind, ?array $value, string $answer, array $steps = [], array $missing = [], ?float $approx = null): array
    {
        $this->trace->step('think', 'math.' . $kind . '@1', $answer);
        // Деление в речи — «/», как в остальных ответах Риты: перед «:» речь убирает пробел («91: 7»).
        $steps = array_map(fn($x) => str_replace(' : ', ' / ', (string)$x), array_values(array_filter($steps)));
        return ['ok' => $ok, 'kind' => $kind, 'value' => $value, 'approx' => $approx, 'answer' => str_replace(' : ', ' / ', $answer), 'steps' => $steps, 'missing' => $missing];
    }
}


/** Ситуация задачи: у кого сколько чего, ход вычислений и отложенные сравнения. */
final class RitaMathSituation
{
    /** @var array<string, array{owner: ?string, noun: ?string, v: array}> */
    public array $facts = [];
    public array $steps = [];
    public ?string $lastOwner = null;
    public ?string $lastNoun = null;
    public array $pending = [];
    public array $unknownStart = [];
    public ?array $group = null;
    public ?array $shareOf = null;
    public ?array $rate = null;
    /** «в 27 ящиках» — число вместилищ {v, noun} */
    public ?array $containers = null;
    /** изменения количества по порядку: {owner, noun, delta} */
    public array $changes = [];

    /** @return list<string> владельцы задачи */
    public function owners(): array { return array_values(array_unique(array_filter(array_map(fn($f) => $f['owner'], $this->facts)))); }

    /** У кого есть это понятие. @return list<?string> */
    public function holdersOf(?string $noun): array { return array_values(array_map(fn($f) => $f['owner'], array_filter($this->facts, fn($f) => $f['noun'] === $noun))); }

    private static function key(?string $o, ?string $n): string { return ($o ?? '—') . '|' . ($n ?? '—'); }

    public function set(?string $owner, ?string $noun, array $v, ?string $step): void
    {
        $this->facts[self::key($owner, $noun)] = ['owner' => $owner, 'noun' => $noun, 'v' => $v];
        if ($step !== null) $this->steps[] = $step;
        $this->lastOwner = $owner ?? $this->lastOwner; $this->lastNoun = $noun ?? $this->lastNoun;
    }

    public function get(?string $owner, ?string $noun): ?array { return $this->facts[self::key($owner, $noun)]['v'] ?? null; }

    public function hasNoun(string $noun): bool { foreach ($this->facts as $f) if ($f['noun'] === $noun) return true; return false; }

    /** @return list<array{0: ?string, 1: ?string, 2: array}> */
    public function all(): array { return array_values(array_map(fn($f) => [$f['owner'], $f['noun'], $f['v']], $this->facts)); }

    /** Значения по понятию (и владельцу); понятие не названо — всё. */
    public function valuesOf(?string $noun, ?string $owner = null): array
    {
        $out = [];
        foreach ($this->facts as $k => $f) {
            if ($noun !== null && $f['noun'] !== null && $f['noun'] !== $noun) continue;
            if ($owner !== null && $f['owner'] !== $owner) continue;
            $out[$k] = $f['v'];
        }
        return $out;
    }

    public function lastValue(?string $noun, ?string $notOwner): ?array
    {
        foreach (array_reverse($this->facts) as $f) if (($noun === null || $f['noun'] === $noun) && $f['owner'] !== $notOwner) return $f['v'];
        return null;
    }

    public function lastOwnerOf(?string $noun, ?string $notOwner): ?string
    {
        foreach (array_reverse($this->facts) as $f) if (($noun === null || $f['noun'] === $noun) && $f['owner'] !== $notOwner) return $f['owner'];
        return null;
    }

    /** Сравнение, записанное раньше числа, на которое оно опирается («у Пети на 2 больше, чем у Маши. У Маши 5»). */
    public function resolvePending(callable $num): void
    {
        foreach ($this->pending as $k => $p) {
            $base = $p['refName'] !== null ? $this->get($p['refName'], $p['noun']) : $this->lastValue($p['noun'], $p['owner']);
            if ($base === null) continue;
            $by = $p['diff']['v'] ?? $p['times'];
            $op = $p['diff'] !== null ? ($p['kind'] === 'more' ? '+' : '-') : ($p['kind'] === 'more' ? '*' : '/');
            $v = RitaArith::op($op, $base, $by);
            $this->set($p['owner'], $p['noun'], $v, $num($base) . ' ' . ['+' => '+', '-' => '−', '*' => '·', '/' => ':'][$op] . ' ' . $num($by) . ' = ' . $num($v));
            unset($this->pending[$k]);
        }
    }
}

/** Разбор выражения: дроби, + − · : ^, скобки, корень, процент («20 % от 150»). Точный результат или приближённый. */
final class RitaMathExpr
{
    private int $i = 0;
    private bool $exact = true;
    private array $shown = [];

    public function __construct(private array $t) {}

    /** → {exact: ?дробь, approx: float} */
    public function parse(): array
    {
        $v = $this->sum();
        if ($this->i !== count($this->t)) throw new RangeException('лишнее');
        return ['exact' => $this->exact ? $v[0] : null, 'approx' => $v[1]];
    }

    /** Запись выражения для ответа: «7 · 8», «√144», «20 % от 150». */
    public function text(): string
    {
        $s = '';
        foreach ($this->t as $k => $x) {
            if (is_array($x)) { $s .= RitaArith::text($x); continue; }
            $s .= match ($x) { '+' => ' + ', '-' => ' − ', '*' => ' · ', '/' => ' : ', '^' => '^', '(' => '(', ')' => ')', 'sqrt' => '√', 'pct' => ' %', 'of' => ' от ', default => $x };
        }
        $s = trim(preg_replace('/\s+/u', ' ', $s));
        // «(12)^2» → «12²», «3^3» → «3³».
        $s = preg_replace(['/\((-?[\d,\/]+)\)\^2\b/u', '/\((-?[\d,\/]+)\)\^3\b/u', '/(?<![\d,])(\d+)\^2\b/u', '/(?<![\d,])(\d+)\^3\b/u'], ['$1²', '$1³', '$1²', '$1³'], $s);
        // Внешние скобки вокруг всего выражения («сумма 33 и 66» → «(33 + 66)») не нужны.
        if (str_starts_with($s, '(') && str_ends_with($s, ')')) {
            $depth = 0; $outer = true;
            for ($i = 0, $n = mb_strlen($s); $i < $n - 1; $i++) { $c = mb_substr($s, $i, 1); $depth += $c === '(' ? 1 : ($c === ')' ? -1 : 0); if ($depth === 0) { $outer = false; break; } }
            if ($outer) $s = mb_substr($s, 1, -1);
        }
        return $s;
    }

    private function sum(): array
    {
        $a = $this->prod();
        while (in_array($this->t[$this->i] ?? null, ['+', '-'], true)) { $op = $this->t[$this->i++]; $a = $this->op($op, $a, $this->prod()); }
        return $a;
    }

    private function prod(): array
    {
        $a = $this->power();
        while (in_array($this->t[$this->i] ?? null, ['*', '/'], true)) { $op = $this->t[$this->i++]; $a = $this->op($op, $a, $this->power()); }
        return $a;
    }

    private function power(): array
    {
        $a = $this->postfix();
        if (($this->t[$this->i] ?? null) === '^') { $this->i++; $a = $this->op('^', $a, $this->postfix()); }
        return $a;
    }

    /** Процент: «20 %» = 1/5; «20 % от 150» = 30. */
    private function postfix(): array
    {
        $a = $this->atom();
        if (($this->t[$this->i] ?? null) === 'pct') {
            $this->i++;
            $a = $this->op('/', $a, [[100, 1], 100.0]);
            if (($this->t[$this->i] ?? null) === 'of') { $this->i++; $a = $this->op('*', $a, $this->atom()); }
        }
        return $a;
    }

    private function atom(): array
    {
        $x = $this->t[$this->i++] ?? null;
        if ($x === '(') { $v = $this->sum(); if (($this->t[$this->i++] ?? null) !== ')') throw new RangeException('скобка'); return $v; }
        if ($x === '-') { $v = $this->atom(); return [[-$v[0][0], $v[0][1]], -$v[1]]; }
        if ($x === 'sqrt') {
            $v = $this->atom();
            if ($v[0][0] < 0) throw new RangeException('корень из отрицательного');
            $r = [self::isqrt($v[0][0]), self::isqrt($v[0][1])];
            if ($r[0] * $r[0] === $v[0][0] && $r[1] * $r[1] === $v[0][1]) return [RitaArith::reduce($r[0], $r[1]), sqrt($v[1])];
            $this->exact = false;
            return [[0, 1], sqrt($v[1])];
        }
        if (is_array($x)) return [$x, $x[0] / $x[1]];
        throw new RangeException('число');
    }

    private function op(string $op, array $a, array $b): array
    {
        $approx = match ($op) { '+' => $a[1] + $b[1], '-' => $a[1] - $b[1], '*' => $a[1] * $b[1], '/' => $b[1] == 0.0 ? throw new DivisionByZeroError('E_DIV0') : $a[1] / $b[1], '^' => $a[1] ** $b[1] };
        if (!$this->exact) return [[0, 1], $approx];
        if (abs($approx) > 1e15) throw new OverflowException('E_RANGE');
        return [RitaArith::op($op, $a[0], $b[0]), $approx];
    }

    private static function isqrt(int $n): int { $r = (int)floor(sqrt((float)$n)); while ($r * $r > $n) $r--; while (($r + 1) * ($r + 1) <= $n) $r++; return $r; }
}

/** Линейная форма k·x + c из части уравнения; степень выше первой — null. */
final class RitaMathLinear
{
    private int $i = 0;
    public function __construct(private array $t) {}

    /** → [k, c] (дроби) или null */
    public function parse(): ?array
    {
        try { $v = $this->sum(); return $this->i === count($this->t) ? $v : null; } catch (Throwable) { return null; }
    }

    private function sum(): array
    {
        $a = $this->prod();
        while (in_array($this->t[$this->i]['v'] ?? null, ['+', '-'], true) && $this->t[$this->i]['t'] === 'op') {
            $op = $this->t[$this->i++]['v']; $b = $this->prod();
            $a = [RitaArith::op($op, $a[0], $b[0]), RitaArith::op($op, $a[1], $b[1])];
        }
        return $a;
    }

    private function prod(): array
    {
        $a = $this->atom();
        for (;;) {
            $x = $this->t[$this->i] ?? null;
            // Слитное умножение: «2x», «3(x + 1)».
            $implicit = $x !== null && in_array($x['t'], ['var', 'lp'], true);
            if (!$implicit && !($x !== null && $x['t'] === 'op' && in_array($x['v'], ['*', '/'], true))) return $a;
            $op = $implicit ? '*' : $this->t[$this->i++]['v'];
            $b = $this->atom();
            if ($op === '*') {
                if ($a[0][0] !== 0 && $b[0][0] !== 0) throw new RangeException('степень');
                $a = [RitaArith::op('+', RitaArith::op('*', $a[0], $b[1]), RitaArith::op('*', $a[1], $b[0])), RitaArith::op('*', $a[1], $b[1])];
            } else {
                if ($b[0][0] !== 0) throw new RangeException('деление на неизвестное');
                $a = [RitaArith::op('/', $a[0], $b[1]), RitaArith::op('/', $a[1], $b[1])];
            }
        }
    }

    private function atom(): array
    {
        $x = $this->t[$this->i++] ?? null;
        if ($x === null) throw new RangeException('оборвано');
        if ($x['t'] === 'num') return [[0, 1], $x['v']];
        if ($x['t'] === 'var') return [[1, 1], [0, 1]];
        if ($x['t'] === 'op' && $x['v'] === '-') { $v = $this->atom(); return [[-$v[0][0], $v[0][1]], [-$v[1][0], $v[1][1]]]; }
        if ($x['t'] === 'lp') { $v = $this->sum(); if (($this->t[$this->i++]['t'] ?? null) !== 'rp') throw new RangeException('скобка'); return $v; }
        throw new RangeException('не число');
    }
}
