<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaMathMind.php';

/**
 * Пошаговый счёт текста (E-53): условие читается как рассказ, по частям, и число меняется шаг за шагом:
 * «было 120, раздал треть, получил ещё 25». Слова действий и разделители — rita_order mathseq.*, здесь только порядок.
 * Неясная часть — отказ (null): задачу решит прежний путь. Один простой шаг тоже отдаётся прежнему пути.
 */
final class RitaMathSeq
{
    private const SIGN = ['plus' => '+', 'minus' => '−', 'mul' => '·', 'div' => '/'];

    public function __construct(private RitaMemory $mem) {}

    private function order(string $tbl): array
    {
        return $this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]);
    }

    private static function fold(string $s): string { return str_replace("\u{0451}", "\u{0435}", mb_strtolower($s)); }

    public static function format(float $v): string
    {
        if (abs($v - round($v)) < 1e-9) return (string)(int)round($v);
        return str_replace('.', ',', rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.'));
    }

    /** Форма после «сколько» (родительный множественного) подходит к 0, 5–20 и таким окончаниям; дробь — нет. */
    private static function fits(float $v): bool
    {
        if (abs($v - round($v)) > 1e-9) return false;
        $n = (int)abs($v) % 100;
        return ($n >= 5 && $n <= 20) || in_array($n % 10, [0, 5, 6, 7, 8, 9], true);
    }

    /** @return array{value: float, steps: list<string>, say: string, unit: string}|null */
    public function solve(string $text, ?float $last = null): ?array
    {
        $low = self::fold($text);
        foreach ($this->order('mathseq.refuse') as $r) if (str_contains($low, (string)$r['key_name'])) return null;
        $chain = false;
        foreach ($this->order('mathseq.chain') as $r) if (preg_match('~' . $r['dir'] . '~iu', $low)) $chain = true;
        // «Вычти 81 и раздели результат» внутри условия — не ссылка на прошлый ответ: стартовое число есть в самой реплике.
        if ($chain && (preg_match('/^[^\d]*\d/u', $low) && ($last === null || !preg_match('~' . ($this->order('mathseq.chain')[0]['dir'] ?? '$^') . '~iu', mb_substr($low, 0, 24))))) $chain = false;
        if ($chain && $last === null) return null;
        // Доля словом — метка из букв (цифры разбор отделил бы), значение — в таблице меток.
        $fracs = [];
        foreach ($this->order('mathalgo.fracword') as $i => $r) {
            $mark = 'frac' . chr(97 + $i);
            [$p, $q] = explode('/', (string)$r['dir']);
            $fracs[$mark] = (int)$p / (int)$q;
            $low = (string)preg_replace('/(?<!\p{L})' . preg_quote(self::fold((string)$r['key_name']), '/') . '(?!\p{L})/u', ' ' . $mark . ' ', $low);
        }
        foreach ($this->order('mathalgo.strip') as $r) $low = (string)preg_replace('~' . $r['dir'] . '~iu', ' ', $low);
        $ops = array_column($this->order('mathseq.op'), 'dir', 'key_name');
        $split = (string)($this->order('mathseq.split')[0]['dir'] ?? '[.;!?,]');
        $cur = $chain ? $last : null; $unit = ''; $steps = []; $moves = 0; $complex = $chain; $asked = false; $say = '';
        foreach (preg_split('~' . $split . '~u', $low) ?: [] as $clause) {
            $toks = RitaMathMind::tokens($clause);
            $words = array_map(fn($t) => self::fold((string)$t['low']), array_filter($toks, fn($t) => $t['t'] === 'word'));
            $nums = []; $by = false; $frac = null;
            foreach ($toks as $i => $t) {
                if ($t['t'] === 'num') { $nums[] = $t['v'][0] / $t['v'][1]; if (in_array(self::fold((string)($toks[$i - 1]['low'] ?? '')), array_column($this->order('mathseq.by'), 'key_name'), true)) $by = true; }
                elseif (isset($fracs[(string)($t['low'] ?? '')])) $frac = $fracs[(string)$t['low']];
            }
            $op = null;
            foreach ($words as $w) foreach ($ops as $stem => $kind) if (str_starts_with($w, (string)$stem)) { $op = $kind; break 2; }
            if ($op === 'ask') {
                foreach ($this->order('mathseq.say') as $r) foreach ($words as $w) if ($say === '' && str_starts_with($w, (string)$r['key_name'])) $say = (string)$r['dir'];
                if ($nums !== []) return null;
                $asked = true;
                // Слово после вопросительного: «сколько конфет» — единица ответа, если форма подходит к числу.
                foreach ($this->order('mathseq.op') as $r) if ($r['dir'] === 'ask') { $at = array_search((string)$r['key_name'], array_values($words), true); if ($at !== false && $unit === '') $unit = (string)(array_values($words)[$at + 1] ?? ''); }
                continue;
            }
            if ($nums === [] && $frac === null) continue;
            if (count($nums) > 2 || (count($nums) === 2 && !$by)) return null;
            if ($cur === null) {
                if ($op !== null && $op !== 'start') return null;
                if ($frac !== null || $nums === []) return null;
                $cur = count($nums) === 2 ? $nums[0] * $nums[1] : $nums[0];
                if (count($nums) === 2) { $steps[] = self::format($nums[0]) . ' · ' . self::format($nums[1]) . ' = ' . self::format($cur); $complex = true; }
                continue;
            }
            if ($op === 'each') {
                if (count($nums) !== 1) return null;
                $new = $cur * $nums[0];
                $steps[] = self::format($cur) . ' · ' . self::format($nums[0]) . ' = ' . self::format($new);
                $cur = $new; $complex = true;
                continue;
            }
            if (!in_array($op, ['plus', 'minus', 'mul', 'div'], true)) return null;
            if ($frac !== null) { $val = $cur * $frac; $complex = true; $steps[] = self::format($cur) . ' · ' . self::format($frac) . ' = ' . self::format($val); }
            elseif (count($nums) === 2) { $val = $nums[0] * $nums[1]; $complex = true; $steps[] = self::format($nums[0]) . ' · ' . self::format($nums[1]) . ' = ' . self::format($val); }
            else $val = $nums[0];
            if ($op === 'div' && abs($val) < 1e-12) return null;
            $new = match ($op) { 'plus' => $cur + $val, 'minus' => $cur - $val, 'mul' => $cur * $val, 'div' => $cur / $val };
            $steps[] = self::format($cur) . ' ' . self::SIGN[$op] . ' ' . self::format($val) . ' = ' . self::format($new);
            $cur = $new; $moves++;
        }
        if ($cur === null || $steps === [] || (!$asked && !$chain) || ($moves < 2 && !$complex)) return null;
        return ['value' => $cur, 'steps' => $steps, 'say' => $say, 'unit' => self::fits($cur) ? $unit : ''];
    }
}
