<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/lexicon/RitaWordMatch.php';

/**
 * Параметры понятий (rita_measure) — значение точной дробью, единица, условие, источник (Rita/docs/20-PHP-BRAIN.md,
 * раздел 6.10).
 *
 *   «Какая температура кипения воды?» — параметр, чьё название целиком есть среди лемм вопроса, у понятия вопроса;
 *   «Что прочнее — сталь или алюминий?» — слово сравнения (rita_measure_word) → параметр → два понятия, у которых он
 *   есть, → кто выигрывает по направлению (больше или меньше).
 *
 * Названия параметров разбираются в леммы словарём один раз на реплику. Числа не округляются: дробь num/den
 * говорится десятичной записью, если она конечна, иначе — дробью.
 */
final class RitaMeasure
{
    private static array $titles = [];

    public function __construct(private RitaMemory $mem, private RitaWord $word, private RitaTrace $trace) {}

    /**
     * Параметр, о котором спрашивают: понятие из реплики, у которого есть параметр с названием из лемм вопроса.
     * Из нескольких — с самым длинным названием («температура кипения» точнее, чем «температура»).
     * @param list<string> $concepts
     * @param list<string> $lemmas
     */
    public function find(array $concepts, array $lemmas): ?array
    {
        $best = null; $bestLen = 0;
        foreach (array_unique($concepts) as $c) {
            foreach ($this->mem->rows('SELECT * FROM rita_measure WHERE concept = ? ORDER BY param', [$c]) as $m) {
                $title = $this->titleLemmas((string)$m['title_ru']);
                if ($title === [] || array_filter($title, fn($alts) => array_intersect($alts, $lemmas) === []) !== []) continue;
                if (count($title) > $bestLen) { $best = $m; $bestLen = count($title); }
            }
        }
        if ($best !== null) $this->trace->read("rita_measure:{$best['concept']}|{$best['param']}");
        return $best;
    }

    private ?array $unitForms = null;
    private ?array $unitSilent = null;

    /**
     * Единица словами по числу (E-103, П-271): «28 метров», «2,24 метра», «1 метр»; формы — rita_unit_say (один,
     * несколько, много), однословная единица без строки («статей») — морфологией; не произносятся — rita_order
     * measure.unit_silent («шт.», «—»). Неизвестная единица — как записана.
     */
    public function unitSay(string $unit, string $value): string
    {
        $unit = trim($unit);
        $this->unitSilent ??= array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'measure.unit_silent' AND version = 1"), 'key_name');
        if ($unit === '' || in_array($unit, $this->unitSilent, true)) return '';
        if ($this->unitForms === null) {
            $this->unitForms = [];
            foreach ($this->mem->rows('SELECT form, say FROM rita_unit_say') as $r) $this->unitForms[(string)$r['form']] = array_map('trim', explode(',', (string)$r['say']));
        }
        $f = $this->unitForms[$unit] ?? null;
        if ($f === null && preg_match('/^\p{L}+$/u', $unit)) {
            foreach ($this->word->analyze(mb_strtolower($unit)) as $a) {
                if ($a['pos'] !== 'NOUN') continue;
                $l = (string)$a['lemma'];
                $f = [$this->word->inflect($l, 'nom_sg') ?? $l, $this->word->inflect($l, 'gen_sg') ?? $unit, $this->word->inflect($l, 'gen_pl') ?? $unit];
                break;
            }
        }
        if ($f === null || count($f) < 3) return $unit;
        return $f[self::countForm($value)];
    }

    /** Форма счёта: 0 — один (1, 21), 1 — несколько (2–4, дробь), 2 — много (5–20, 11–14). */
    public static function countForm(string $value): int
    {
        $t = str_replace([' ', "\u{00A0}", "\u{202F}"], '', $value);
        if (!preg_match('/^-?\d+$/', $t)) return 1;
        $n = abs((int)$t); $n100 = $n % 100; $n10 = $n % 10;
        if ($n100 >= 11 && $n100 <= 14) return 2;
        if ($n10 === 1) return 0;
        return $n10 >= 2 && $n10 <= 4 ? 1 : 2;
    }

    /**
     * Встречный поиск (E-97): все слова-имена вопроса есть в названии параметра — у любого понятия («Сколько строк в
     * сонете?» → «число строк в сонете» у понятия «литературный жанр»). Совпадение по пояснению не считается: название
     * само должно называть спрошенное. Выбор — больше совпавших действий, меньше лишних слов названия, без уточнения вида.
     * → ['row' => строка rita_measure, 'extra' => совпавших действий, 'spare' => лишних слов названия, 'tie' => равных] или null
     */
    public function byWords(array $keys, array $extra, RitaWordMatch $wm): ?array
    {
        if ($keys === []) return null;
        $best = null; $bestScore = null; $tie = 0;
        // Названия в нижнем регистре — один раз на поколение таблицы (без нового чтения на каждую реплику, E-80).
        $gen = $this->mem->tableGen('rita_measure');
        if ((self::$titles['gen'] ?? null) !== $gen || (self::$titles['mem'] ?? null) !== spl_object_id($this->mem)) {
            $rows = $this->mem->rows('SELECT * FROM rita_measure WHERE den > 0 ORDER BY concept, param');
            self::$titles = ['gen' => $gen, 'mem' => spl_object_id($this->mem), 'rows' => $rows, 'low' => array_map(fn($m) => mb_strtolower((string)$m['title_ru']), $rows)];
        }
        foreach (self::$titles['rows'] as $mi => $m) {
            $low = self::$titles['low'][$mi];
            if (!$wm->maybe($keys, $low)) continue;
            $tokens = RitaWordMatch::tokens($low);
            if (($at = $wm->cover($keys, $tokens)) === null) continue;
            $score = [-$wm->narrow($at, $tokens), $wm->count($extra, $tokens), -(count($tokens) - count($at))];
            if ($bestScore === null || $score > $bestScore) { $best = $m; $bestScore = $score; $tie = 0; }
            elseif ($score === $bestScore && ($m['num'] / max(1, $m['den'])) != ($best['num'] / max(1, $best['den']))) $tie++;
        }
        if ($best === null) return null;
        $this->trace->read("rita_measure:{$best['concept']}|{$best['param']}");
        return ['row' => $best, 'extra' => $bestScore[1], 'spare' => -$bestScore[2], 'narrow' => -$bestScore[0], 'tie' => $tie];
    }

    /**
     * Сравнение: слово сравнения есть в тексте и у двух понятий есть его параметр.
     * → { word, dir, a, b, ma, mb, win } или null
     * @param list<string> $concepts
     * @param list<string> $words слова реплики в нижнем регистре, как написаны
     */
    public function compare(array $concepts, array $words): ?array
    {
        $concepts = array_values(array_unique($concepts));
        foreach ($this->mem->rows('SELECT * FROM rita_measure_word ORDER BY word, param') as $w) {
            if (!in_array($w['word'], $words, true)) continue;
            $have = [];
            foreach ($concepts as $c) {
                $m = $this->mem->row('SELECT * FROM rita_measure WHERE concept = ? AND (param = ? OR param LIKE ?) ORDER BY param', [$c, $w['param'], $w['param'] . '_%']);
                if ($m !== null) $have[] = $m;
                if (count($have) === 2) break;
            }
            if (count($have) < 2) continue;
            [$ma, $mb] = $have;
            $this->trace->read("rita_measure_word:{$w['word']}|{$w['param']}");
            $this->trace->read("rita_measure:{$ma['concept']}|{$ma['param']}");
            $this->trace->read("rita_measure:{$mb['concept']}|{$mb['param']}");
            // Единицы должны совпасть; сравнение без произведений, которые могут переполнить целое.
            if ($ma['unit'] !== $mb['unit'] || (int)$ma['den'] <= 0 || (int)$mb['den'] <= 0) continue;
            $cmp = self::compareFractions((int)$ma['num'], (int)$ma['den'], (int)$mb['num'], (int)$mb['den']);
            $win = $cmp === 0 ? null : (($cmp > 0) === ($w['dir'] === 'more') ? 'a' : 'b');
            return ['word' => (string)$w['word'], 'dir' => (string)$w['dir'], 'a' => (string)$ma['concept'], 'b' => (string)$mb['concept'], 'ma' => $ma, 'mb' => $mb, 'win' => $win];
        }
        return null;
    }

    /** Точное сравнение дробей через цепные дроби; промежуточных произведений и float нет. */
    public static function compareFractions(int $a, int $b, int $c, int $d): int
    {
        if ($b <= 0 || $d <= 0) throw new InvalidArgumentException('Знаменатель должен быть положительным');
        if (($a < 0) !== ($c < 0)) return $a < 0 ? -1 : 1;
        // Держим числители неположительными: PHP_INT_MIN нельзя безопасно обратить в положительное число.
        $sign = $a < 0 ? 1 : -1;
        $a = $a > 0 ? -$a : $a; $c = $c > 0 ? -$c : $c;
        $flip = 1;
        while (true) {
            $q1 = intdiv($a, $b); $q2 = intdiv($c, $d);
            if ($q1 !== $q2) return ($q1 <=> $q2) * $flip * $sign;
            $r1 = $a % $b; $r2 = $c % $d;
            if ($r1 === 0 || $r2 === 0) return ($r1 <=> $r2) * $flip * $sign;
            [$a, $b, $c, $d] = [-$b, -$r1, -$d, -$r2];
            $flip = -$flip;
        }
    }

    /** Точная запись дроби: 5/2 → «2,5»; 1/3 → «1/3». */
    public static function text(int $num, int $den): string
    {
        if ($den === 0) throw new InvalidArgumentException('Нулевой знаменатель');
        if ($den === 1) return (string)$num;
        if ($num === PHP_INT_MIN || $den === PHP_INT_MIN) return $num . '/' . $den;
        $neg = ($num < 0) !== ($den < 0);
        $num = abs($num); $den = abs($den);
        $int = intdiv($num, $den); $rest = $num % $den;
        $d = $den;
        foreach ([2, 5] as $p) while ($d % $p === 0) $d = intdiv($d, $p);
        if ($d !== 1) return ($neg ? '−' : '') . $num . '/' . $den;
        $digits = '';
        for ($i = 0; $rest !== 0 && $i < 30; $i++) {
            // Если точная десятичная запись не помещается в бюджет или грозит переполнение, сохраняем дробь.
            if ($rest > intdiv(PHP_INT_MAX, 10)) return ($neg ? '−' : '') . $num . '/' . $den;
            $rest *= 10; $digits .= intdiv($rest, $den); $rest %= $den;
        }
        if ($rest !== 0) return ($neg ? '−' : '') . $num . '/' . $den;
        return ($neg ? '−' : '') . $int . ($digits !== '' ? ',' . $digits : '');
    }

    /**
     * Запись для чтения человеку: конечная десятичная дробь округляется до заданного числа знаков (правило
     * компетенции), а бесконечная или слишком длинная остаётся точной дробью. Округление — целыми, без float.
     */
    public static function textRounded(int $num, int $den, int $digits = 6): string
    {
        if ($den === 0) throw new InvalidArgumentException('Нулевой знаменатель');
        if ($den < 0) { $num = -$num; $den = -$den; }
        $g = RitaArith::gcd($num, $den);
        if ($g > 1) { $num = intdiv($num, $g); $den = intdiv($den, $g); }
        $d = $den;
        foreach ([2, 5] as $p) while ($d % $p === 0) $d = intdiv($d, $p);
        if ($d !== 1) return self::text($num, $den);
        $digits = max(0, min($digits, 9));
        $neg = $num < 0; $abs = abs($num);
        $scale = 10 ** $digits;
        if ($abs > intdiv(PHP_INT_MAX, max(1, $scale))) return self::text($num, $den);
        $scaled = intdiv($abs * $scale, $den);
        $rest = ($abs * $scale) % $den;
        // Округление половины вверх без умножения остатка.
        if ($rest >= intdiv($den + 1, 2)) $scaled++;
        // Меньше половины последнего знака: честнее показать дробь, а не ноль.
        if ($scaled === 0 && $abs !== 0) return self::text($num, $den);
        if ($digits === 0) return ($neg ? '−' : '') . $scaled;
        $s = str_pad((string)$scaled, $digits + 1, '0', STR_PAD_LEFT);
        $frac = rtrim(substr($s, -$digits), '0');
        return ($neg ? '−' : '') . substr($s, 0, -$digits) . ($frac !== '' ? ',' . $frac : '');
    }

    /**
     * Слова названия — каждое списком возможных лемм: слово совпадает, если любая его лемма есть в вопросе.
     * Предлоги и союзы названия не требуются; слово вне словаря — само слово.
     * @return list<list<string>>
     */
    private function titleLemmas(string $title): array
    {
        $out = [];
        foreach (preg_split('/\s+/u', mb_strtolower(trim($title))) ?: [] as $w) {
            $a = $this->word->analyze($w);
            if ($a === []) { $out[] = [$w]; continue; }
            if (array_filter($a, fn($x) => in_array($x['pos'] ?? '', ['PREP', 'CONJ'], true)) !== []) continue;
            $out[] = array_values(array_unique(array_map(fn($x) => (string)$x['lemma'], $a)));
        }
        return $out;
    }
}
