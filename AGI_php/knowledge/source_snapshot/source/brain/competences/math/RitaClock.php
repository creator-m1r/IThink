<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once dirname(__DIR__, 2) . '/knowledge/lexicon/RitaWord.php';

/**
 * Время суток как величина задачи (L-309m, R-7 аудита 85): «Поезд выехал в 9:40 и ехал 2 часа 35 минут. Когда он
 * приехал?» → 12:15. Разговор умел говорить о годах и эпохах (RitaTime), но не складывал время суток и длительность:
 * числа были, а хода не было.
 *
 * Порядок счёта — как у человека:
 *   1. Найти начало: время суток «в 9:40», «в 9 часов 40 минут» (с предлогом «в»);
 *   2. Найти длительность: «2 часа 35 минут», «45 минут» (без предлога «в»);
 *   3. Сложить минуты от полуночи, перейти через полночь, если нужно;
 *   4. Проверить обратным счётом: конец минус длительность — снова начало.
 *
 * Все слова, единицы, обороты вопроса и шаблоны речи — строки rita_order (kind = clock.unit, clock.ask, clock.at,
 * clock.arrive) и rita_mind_say (key_name = clock.*) в Rita/kb/99-mind-clock.sql; в коде только порядок счёта.
 */
final class RitaClock
{
    private ?array $units = null;
    private ?array $asks = null;
    private ?array $arrive = null;
    private ?array $say = null;
    /** @var array<string,list<array<string,mixed>>> кэш строк rita_order по виду */
    private array $rows = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Решить задачу о времени. → { ok, kind: clock, value: null, approx: null, answer, steps, missing, title }
     * или null, если это не задача о времени суток.
     * @return array<string,mixed>|null
     */
    public function solve(string $text): ?array
    {
        if (!$this->asksTime($text)) return null;
        $t = $this->norm($text);
        if (mb_strlen($t) > 600) return null;
        [$hourAlt, $minAlt, $atAlt] = $this->alternations();
        if ($hourAlt === '') return null;

        $rest = $t;
        $start = null;
        // Время суток: «9:40» или «в 9 часов 40 минут».
        if (preg_match('/(?<![\p{L}\d])(\d{1,2})[:.](\d{2})(?!\d)/u', $rest, $m, PREG_OFFSET_CAPTURE)) {
            $h = (int)$m[1][0]; $mi = (int)$m[2][0];
            if ($h < 24 && $mi < 60) {
                $start = $h * 60 + $mi;
                $rest = substr_replace($rest, ' ', $m[0][1], mb_strlen($m[0][0]));
            }
        }
        if ($start === null && $atAlt !== '' && preg_match('/(?<![\p{L}])(?:' . $atAlt . ')\s+(\d{1,2})\s*(?:' . $hourAlt . ')(?![\p{L}])(?:\s+(\d{1,2})\s*(?:' . $minAlt . ')(?![\p{L}]))?/u', $rest, $m, PREG_OFFSET_CAPTURE)) {
            $h = (int)$m[1][0]; $mi = isset($m[2]) && $m[2][0] !== '' ? (int)$m[2][0] : 0;
            if ($h < 24 && $mi < 60) {
                $start = $h * 60 + $mi;
                $rest = substr_replace($rest, ' ', $m[0][1], mb_strlen($m[0][0]));
            }
        }
        if ($start === null) return null;

        // Длительность: часы и минуты, только минуты.
        $dh = 0; $dm = 0; $found = false;
        if (preg_match('/(?<![\p{L}\d])(\d{1,3})\s*(?:' . $hourAlt . ')(?![\p{L}])(?:\s+(\d{1,3})\s*(?:' . $minAlt . ')(?![\p{L}]))?/u', $rest, $m)) {
            $dh = (int)$m[1]; $dm = isset($m[2]) && $m[2] !== '' ? (int)$m[2] : 0; $found = true;
        } elseif (preg_match('/(?<![\p{L}\d])(\d{1,3})\s*(?:' . $minAlt . ')(?![\p{L}])/u', $rest, $m)) {
            $dm = (int)$m[1]; $found = true;
        }
        $dur = $dh * 60 + $dm;
        if (!$found || $dur <= 0) return null;

        $total = $start + $dur;
        $nextDay = $total >= 1440;
        $end = $total % 1440;
        // Проверка обратным счётом: без неё ответ не отдаётся.
        if ((($end - $dur) % 1440 + 1440) % 1440 !== $start) return null;

        $startText = $this->clockText($start);
        $durText = $this->durationText($dh, $dm);
        $endText = $this->clockText($end);
        // О приезде говорят «прибытие», об окончании — «конец»: слова прибытия — данные clock.arrive.
        $arrive = $this->arrives($t);
        $answer = $this->say(($arrive ? 'answer_arrive' : 'answer_end') . ($nextDay ? '_next' : ''), ['end' => $endText]);
        if ($answer === '') return null;
        $steps = array_values(array_filter([
            $this->say('step_start', ['start' => $startText]),
            $this->say('step_duration', ['duration' => $durText]),
            $this->say('step_sum', ['start' => $startText, 'duration' => $durText, 'end' => $endText]),
            $this->say('step_check', ['start' => $startText, 'duration' => $durText, 'end' => $endText]),
        ], static fn(string $s): bool => $s !== ''));

        return ['ok' => true, 'kind' => 'clock', 'value' => null, 'approx' => null, 'answer' => $answer,
            'steps' => $steps, 'missing' => [], 'title' => $this->say('title', [])];
    }

    /** Спрашивают ли о времени суток: обороты вопроса — данные clock.ask. */
    public function asksTime(string $text): bool
    {
        if ($this->asks === null) $this->asks = array_column($this->orderRows('clock.ask'), 'key_name');
        $t = $this->norm($text);
        foreach ($this->asks as $ask) if ($ask !== '' && mb_strpos($t, $this->norm((string)$ask)) !== false) return true;
        return false;
    }

    /** Слово прибытия есть в реплике (rita_order, kind = clock.arrive). */
    private function arrives(string $text): bool
    {
        if ($this->arrive === null) $this->arrive = array_column($this->orderRows('clock.arrive'), 'key_name');
        foreach ($this->arrive as $w) if ($w !== '' && preg_match('/(?<![\p{L}])' . preg_quote($this->norm((string)$w), '/') . '(?![\p{L}])/u', $text) === 1) return true;
        return false;
    }

    /**
     * Чередования для разбора: слова часов, слова минут и предлоги времени суток (clock.at: «в 9:40»).
     * @return array{0:string,1:string,2:string}
     */
    private function alternations(): array
    {
        $h = []; $m = [];
        foreach ($this->unitWords() as $word => $minutes) {
            if ($minutes === 60) $h[] = $word; elseif ($minutes === 1) $m[] = $word;
        }
        $alt = static function (array $words): string {
            usort($words, static fn(string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));
            return implode('|', array_map(static fn(string $w): string => preg_quote($w, '/'), $words));
        };
        return [$alt($h), $alt($m), $alt($this->atWords())];
    }

    /** @return list<string> предлоги времени суток (rita_order, kind = clock.at) */
    private function atWords(): array
    {
        return array_values(array_filter(array_map(
            fn($w): string => $this->norm((string)$w),
            array_column($this->orderRows('clock.at'), 'key_name')
        ), static fn(string $w): bool => $w !== ''));
    }

    /** @return list<array<string,mixed>> строки rita_order одного вида (кэш на объект) */
    private function orderRows(string $kind): array
    {
        if (!isset($this->rows[$kind])) {
            try { $this->rows[$kind] = $this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$kind]); }
            catch (Throwable) { $this->rows[$kind] = []; }
        }
        return $this->rows[$kind];
    }

    /** @return array<string,int> слово единицы → минут в ней (rita_order, kind = clock.unit) */
    private function unitWords(): array
    {
        if ($this->units === null) {
            $this->units = [];
            foreach ($this->orderRows('clock.unit') as $r) $this->units[$this->norm((string)$r['key_name'])] = (int)$r['dir'];
        }
        return $this->units;
    }

    /** Время суток словами и цифрами: «12:15». */
    private function clockText(int $minutes): string
    {
        $minutes = (($minutes % 1440) + 1440) % 1440;
        return intdiv($minutes, 60) . ':' . str_pad((string)($minutes % 60), 2, '0', STR_PAD_LEFT);
    }

    /** Длительность словами: «2 ч 35 мин», «2 ч», «45 мин». */
    private function durationText(int $hours, int $minutes): string
    {
        if ($hours > 0 && $minutes > 0) return $this->say('dur_hm', ['h' => (string)$hours, 'm' => (string)$minutes]);
        if ($hours > 0) return $this->say('dur_h', ['h' => (string)$hours]);
        return $this->say('dur_m', ['m' => (string)$minutes]);
    }

    /** Шаблон речи rita_mind_say (key_name = clock.*). */
    private function say(string $key, array $vars): string
    {
        if ($this->say === null) {
            $this->say = [];
            try { foreach ($this->mem->rows("SELECT key_name, say FROM rita_mind_say WHERE key_name LIKE 'clock.%'") as $r) $this->say[(string)$r['key_name']] = (string)$r['say']; }
            catch (Throwable) { $this->say = []; }
        }
        $t = $this->say['clock.' . $key] ?? '';
        if ($t === '' || $vars === []) return $t;
        return strtr($t, array_combine(array_map(static fn($k) => '{' . $k . '}', array_keys($vars)), array_values($vars)) ?: []);
    }

    private function norm(string $text): string
    {
        return RitaWord::norm(str_replace("\u{00A0}", ' ', $text));
    }
}
