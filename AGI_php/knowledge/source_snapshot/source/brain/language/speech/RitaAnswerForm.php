<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaAnswerBlocks.php';

/**
 * Правила выбора формы ответа rita-answer/1 (Rita/ai-engineer/36 §4; подорожка Ф9-L4, задача f9-4-2).
 *
 * Какая форма ответа уместна — данные rita_answer_form_rule (Rita/kb/99-lang-answer.sql): цепочка (из чего берётся),
 * вид блока, пороги и вес. Здесь только порядок применения правила: выведенный блок вида проходит, если в результате
 * набралось достаточно материала (сравнение — не меньше двух строк и двух столбцов; ряд — не меньше двух точек; шаги —
 * не меньше двух), иначе форма вырождена и её заменяет связный текст. Готовый блок из результата (путь инженерных
 * решателей Ф5–Ф7) берётся как есть — к нему пороги не применяются.
 *
 * Текстовые правила того же свода правят связный текст и подсказку отрисовки: ответ на «да/нет» начинается со слова
 * согласия или отказа; числовой ответ — с числа и единицы; больше трёх чисел в абзаце просит таблицу; больше одного
 * экрана текста — заголовки разделов. Слова берутся из словаря lang.answer (RitaAnswerBlocks), в PHP только порядок.
 *
 * Числа (сколько чисел в тексте, длина текста, размер порогов) — из данных; сравнение чисел и строк — код-порядок.
 */
final class RitaAnswerForm
{
    /** Цепочка правила, отвечающая за выведенный блок вида: вид → цепочка. */
    private const DERIVED = ['text' => 'text', 'list' => 'plan', 'table' => 'table', 'chart' => 'series',
        'formula' => 'formula', 'model3d' => 'rcl', 'code' => 'code', 'sources' => 'proof', 'thought' => 'trace'];

    /** Запасной свод правил (ASCII), если данные ещё не загружены: цепочка → вид, пороги, вес. */
    private const FALLBACK = [
        'text' => ['kind' => 'text', 'need' => 1, 'need2' => 0, 'want' => 10],
        'yesno' => ['kind' => 'text', 'need' => 1, 'need2' => 0, 'want' => 11],
        'number' => ['kind' => 'text', 'need' => 1, 'need2' => 0, 'want' => 12],
        'formula' => ['kind' => 'formula', 'need' => 1, 'need2' => 0, 'want' => 20],
        'table' => ['kind' => 'table', 'need' => 2, 'need2' => 2, 'want' => 30],
        'compare' => ['kind' => 'table', 'need' => 3, 'need2' => 2, 'want' => 31],
        'numbers' => ['kind' => 'table', 'need' => 3, 'need2' => 0, 'want' => 32],
        'series' => ['kind' => 'chart', 'need' => 2, 'need2' => 0, 'want' => 40],
        'plan' => ['kind' => 'list', 'need' => 2, 'need2' => 0, 'want' => 50],
        'rcl' => ['kind' => 'model3d', 'need' => 1, 'need2' => 0, 'want' => 60],
        'code' => ['kind' => 'code', 'need' => 1, 'need2' => 0, 'want' => 70],
        'proof' => ['kind' => 'sources', 'need' => 1, 'need2' => 0, 'want' => 80],
        'trace' => ['kind' => 'thought', 'need' => 1, 'need2' => 0, 'want' => 90],
        'length' => ['kind' => 'headings', 'need' => 1, 'need2' => 1, 'want' => 5],
    ];

    /** @var array<string, array{kind:string, need:int, need2:int, want:int}>|null */
    private ?array $rules = null;
    private string $gen = '';

    public function __construct(private RitaMemory $mem, private RitaAnswerBlocks $blocks) {}

    /** Свод правил: цепочка → вид, пороги, вес. Кэш привязан к поколению таблицы (пересмотр знания). */
    public function rules(): array
    {
        $gen = $this->mem->tableGen('rita_answer_form_rule');
        if ($this->rules !== null && $this->gen === $gen) return $this->rules;
        $out = [];
        try {
            foreach ($this->mem->rows('SELECT rule_trigger, kind, need, need2, want FROM rita_answer_form_rule') as $r) {
                $trig = (string)$r['rule_trigger'];
                if ($trig === '') continue;
                $out[$trig] = ['kind' => (string)$r['kind'], 'need' => (int)$r['need'],
                    'need2' => (int)$r['need2'], 'want' => (int)$r['want']];
            }
        } catch (Throwable) {
            $out = [];
        }
        if ($out === []) $out = self::FALLBACK;
        $this->gen = $gen;
        return $this->rules = $out;
    }

    /** Пороги и вес правила цепочки, либо null. */
    public function threshold(string $trigger): ?array { return $this->rules()[$trigger] ?? null; }

    /**
     * Отбор форм: каждый выведенный вид проходит, если выполняет пороги своего правила; явный блок берётся как есть.
     * @param array<string, array> $candidates вид → блок
     * @param array<string, bool> $explicit виды, пришедшие готовыми полями результата
     * @return array<string, array>
     */
    public function keep(array $candidates, array $explicit): array
    {
        $out = [];
        foreach ($candidates as $kind => $block) {
            if (!is_array($block)) continue;
            if (isset($explicit[$kind])) { $out[$kind] = $block; continue; }
            $trig = self::DERIVED[$kind] ?? null;
            if ($trig === null) { $out[$kind] = $block; continue; }
            $rule = $this->threshold($trig);
            if ($rule !== null && $this->meets($trig, $rule, $block)) $out[$kind] = $block;
        }
        return $out;
    }

    /**
     * Подсказка отрисовки по тексту и готовым блокам: сравнение это (таблица из трёх строк и двух столбцов), нужно ли
     * добавить таблицу (много чисел в абзаце), нужны ли заголовки разделов (текст длиннее экрана), сколько чисел.
     * @param array<string, array> $candidates
     * @return array{compare: bool, table: bool, headings: bool, numbers: int}
     */
    public function advice(string $text, array $candidates): array
    {
        $rules = $this->rules();
        $numbers = $this->numbers($text);
        $hasTable = isset($candidates['table']);
        $compare = false;
        if ($hasTable) {
            $rows = count((array)($candidates['table']['rows'] ?? []));
            $cols = count((array)($candidates['table']['columns'] ?? []));
            $cr = $rules['compare'] ?? null;
            if ($cr !== null && $rows >= max(1, $cr['need']) && $cols >= max(1, $cr['need2'])) $compare = true;
        }
        $nr = $rules['numbers'] ?? null;
        $table = $compare || ($nr !== null && $numbers > max(0, $nr['need']) && !$hasTable);
        $screen = max(1, (int)$this->blocks->number('voice_screen_chars', 600.0));
        $lr = $rules['length'] ?? null;
        $headings = $lr !== null && mb_strlen($text) > max(1, $lr['need']) * $screen;
        return ['compare' => $compare, 'table' => $table, 'headings' => $headings, 'numbers' => $numbers];
    }

    /**
     * Правило начала ответа: ответ на «да/нет» начинается со слова согласия или отказа; числовой ответ — с числа и
     * единицы. Порядок слов правит связный текст; уже правильное начало не трогается.
     */
    public function lead(string $text, array $thinking): string
    {
        $t = trim($text);
        if ($t === '') return $t;
        $t = $this->leadYesNo($t, $thinking);
        $t = $this->leadNumber($t, $thinking);
        return $t;
    }

    /** Сколько чисел в тексте. */
    public function numbers(string $text): int
    {
        return preg_match_all('/\d+(?:[.,]\d+)?/u', $text) ?: 0;
    }

    /** Ответ на «да/нет»: слово согласия или отказа переносится в начало. */
    private function leadYesNo(string $t, array $thinking): string
    {
        $act = (string)($thinking['act'] ?? ($thinking['form'] ?? ''));
        if (!in_array($act, ['question_yesno', 'yesno'], true)) return $t;
        foreach (['yes_word', 'no_word'] as $key) {
            $word = $this->blocks->word($key, '');
            if ($word === '') continue;
            $pos = $this->wordPos($t, $word);
            if ($pos === null) continue;
            return $pos === 0 ? $t : $this->moveFront($t, $word, $pos, true);
        }
        return $t;
    }

    /** Числовой ответ: число с единицей переносится в начало связного текста. */
    private function leadNumber(string $t, array $thinking): string
    {
        $ans = trim((string)($thinking['solution']['answer'] ?? ''));
        if ($ans === '' || preg_match('/^-?\d+(?:[.,]\d+)?(?:\s+\S+)?$/u', $ans) !== 1) return $t;
        if (preg_match('/^\s*-?\d/u', $t) === 1) return $t;
        $pos = strpos($t, $ans);
        if ($pos === false || $pos === 0) return $t;
        return $this->moveFront($t, $ans, $pos, false);
    }

    /** Выполняет ли выведенный блок пороги правила своей цепочки. */
    private function meets(string $trigger, array $rule, array $block): bool
    {
        $need = max(1, $rule['need']);
        $need2 = max(1, $rule['need2']);
        return match ($trigger) {
            'text' => trim((string)($block['md'] ?? '')) !== '',
            'plan' => count(array_filter((array)($block['items'] ?? []), static fn($x): bool => trim((string)$x) !== '')) >= $need,
            'table' => count((array)($block['rows'] ?? [])) >= $need && count((array)($block['columns'] ?? [])) >= $need2,
            'series' => $this->points($block) >= $need,
            'formula' => trim((string)($block['tex'] ?? '')) !== '',
            'rcl' => trim((string)($block['rcl'] ?? '')) !== '',
            'code' => trim((string)($block['text'] ?? '')) !== '',
            'proof' => count((array)($block['items'] ?? [])) >= $need,
            'trace' => count(array_filter((array)($block['steps'] ?? []), static fn($x): bool => trim((string)$x) !== '')) >= $need,
            default => true,
        };
    }

    /** Сколько точек в рядах графика. */
    private function points(array $block): int
    {
        $n = 0;
        foreach ((array)($block['series'] ?? []) as $s) {
            if (is_array($s)) $n += count((array)($s['points'] ?? $s));
            else $n++;
        }
        return $n;
    }

    /** Смещение слова в тексте (как отдельного слова) либо null. */
    private function wordPos(string $t, string $word): ?int
    {
        $re = '/(?<![\p{L}\p{N}])' . preg_quote($word, '/') . '(?![\p{L}\p{N}])/u';
        return preg_match($re, $t, $m, PREG_OFFSET_CAPTURE) === 1 ? (int)$m[0][1] : null;
    }

    /** Перенести слово или значение в начало: «… , да.» → «Да. …». */
    private function moveFront(string $t, string $value, int $pos, bool $cap): string
    {
        $sep = " \t,;:.";
        $before = rtrim(substr($t, 0, $pos), $sep);
        $after = ltrim(substr($t, $pos + strlen($value)), $sep);
        $parts = array_filter([$after, $before], static fn(string $x): bool => $x !== '');
        $tail = implode(' ', $parts);
        $head = $cap ? mb_strtoupper(mb_substr($value, 0, 1)) . mb_substr($value, 1) : $value;
        return $tail === '' ? $head . '.' : $head . '. ' . $tail;
    }
}
