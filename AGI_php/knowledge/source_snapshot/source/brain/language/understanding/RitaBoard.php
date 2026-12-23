<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../infra/RitaConsent.php';

/**
 * Лист разбора реплики (Rita/docs/39-COMPREHEND.md, раздел 10): общая рабочая память одной реплики. Текст разбирается
 * один раз — единицы, разбор предложения (RitaSentence::understand: чтения, группы, роли, дерево связей), числа и
 * действия (RitaMathMind::tokens), модель задачи (RitaProblem::model), признаки частей, намерения, конструкция, решение —
 * и все модули читают из листа, а не разбирают заново. Каждая запись — по виду и ключу (тексту части или её единицам).
 *
 * Лист живёт одну реплику (RitaThink::think). В конце реплики разобранное сохраняется в базу — rita_board (собеседник,
 * номер реплики, вид, текст части, разбор): отдельное место для работы с каждым собеседником, откуда разбор читают и
 * другие блоки (след, проверка, учитель, контекст разговора). Рядом с разбором — упрощённые выводы каждого блока
 * (conclude): намерения, конструкция, цели и задачи, решение, ответ. Ничего не удаляется: вся переписка с её разбором
 * и выводами остаётся основой контекста.
 */
final class RitaBoard
{
    /** Виды записей, которые сохраняются в базу (остальное — только в оперативной памяти реплики). */
    private const SAVED = ['sit', 'intent', 'segments', 'construct', 'solution'];

    /** @var array<string, array<string, mixed>> вид → ключ → значение */
    private array $memo = [];
    /** @var array<string, string> вид|ключ → текст части (для сохранения) */
    private array $texts = [];
    public int $hits = 0;
    public int $misses = 0;

    public function __construct(private RitaMemory $mem, private string $session = '', private int $turn = 0) {}

    /** Значение по виду и ключу: из листа или вычисленное один раз. */
    public function get(string $kind, string $key, callable $make, ?string $text = null): mixed
    {
        if (array_key_exists($key, $this->memo[$kind] ?? [])) { $this->hits++; return $this->memo[$kind][$key]; }
        $this->misses++;
        $v = $make();
        $this->memo[$kind][$key] = $v;
        if ($text !== null) $this->texts[$kind . '|' . $key] = mb_substr($text, 0, 2000);
        return $v;
    }

    /**
     * Вывод блока о реплике в упрощённом виде: «intent» — намерения, «construct» — сущности и связи, «goal» — цель и
     * задачи, «solve» — алгоритм и ответ, «answer» — что сказано. Хранится рядом с разбором всё время переписки.
     */
    public function conclude(string $block, array|string $summary, ?string $text = null): void
    {
        $k = 'block:' . $block;
        $this->memo[$k][(string)count($this->memo[$k] ?? [])] = $summary;
        if ($text !== null) $this->texts[$k . '|' . (count($this->memo[$k]) - 1)] = mb_substr($text, 0, 2000);
    }

    /** Выводы блоков прошлых реплик сеанса — для контекста: последние $limit записей вида $block (или всех блоков). */
    public static function history(RitaMemory $mem, string $session, ?string $block = null, int $limit = 50): array
    {
        try {
            $rows = $block === null
                ? $mem->rows("SELECT turn, kind, text, body FROM rita_board WHERE session = ? AND kind LIKE 'block:%' ORDER BY turn DESC, n DESC LIMIT " . max(1, $limit), [$session])
                : $mem->rows('SELECT turn, kind, text, body FROM rita_board WHERE session = ? AND kind = ? ORDER BY turn DESC, n DESC LIMIT ' . max(1, $limit), [$session, 'block:' . $block]);
            return array_map(fn($r) => ['turn' => (int)$r['turn'], 'block' => substr((string)$r['kind'], 6), 'text' => $r['text'], 'body' => json_decode((string)$r['body'], true)], $rows);
        } catch (Throwable) { return []; }
    }

    public function has(string $kind, string $key): bool { return array_key_exists($key, $this->memo[$kind] ?? []); }

    /** Номер листа (реплики) собеседника — для связи с контекстом и следа. */
    public function turn(): int { return $this->turn; }

    /**
     * Снимок листа для пробы чтения (RitaArbitrator): побочные выводы проигравшего шлюза откатываются вместе с записями
     * базы — лист реплики после пробы такой же, каким был до неё.
     * @return array{0:array<string, array<string, mixed>>, 1:array<string, string>}
     */
    public function snapshot(): array { return [$this->memo, $this->texts]; }

    /** Вернуть лист к снимку, сделанному до пробы чтения. */
    public function restore(array $snapshot): void { [$this->memo, $this->texts] = $snapshot; }

    public function put(string $kind, string $key, mixed $value, ?string $text = null): void
    {
        $this->memo[$kind][$key] = $value;
        if ($text !== null) $this->texts[$kind . '|' . $key] = mb_substr($text, 0, 2000);
    }

    /** Ключ по единицам восприятия: тип и текст каждой. */
    public static function unitsKey(array $units): string
    {
        return sha1(implode("\x1f", array_map(fn($u) => ($u['t'] ?? '') . ':' . ($u['text'] ?? '') . (isset($u['cap']) && $u['cap'] ? '^' : ''), $units)));
    }

    public static function textKey(string $text): string { return sha1(trim($text)); }

    /** Сколько записей и попаданий: мера того, сколько повторных разборов сэкономлено. */
    public function stats(): array
    {
        $n = 0; foreach ($this->memo as $k) $n += count($k);
        return ['entries' => $n, 'hits' => $this->hits, 'misses' => $this->misses];
    }

    /**
     * Сохранить разобранное в базу: разбор предложения — компактно (чтения, группы, роли, дерево), намерения,
     * конструкция, решение. Личное собеседника остаётся в живой базе (в SQL-ветку rita_board не выгружается).
     */
    public function save(string $level = 'full'): void
    {
        // Уровень памяти человека (RitaConsent): none — ничего не сохраняется; medium — выводы блоков без текстов и
        // разбора слов; minimal — только виды намерений и задач.
        if ($this->session === '' || $level === 'none') return;
        try {
            $now = gmdate('Y-m-d H:i:s');
            // Только добавление: лист реплики пишется один раз, прошлые листы не трогаются.
            $n = (int)$this->mem->value('SELECT COALESCE(MAX(n), 0) FROM rita_board WHERE session = ? AND turn = ?', [$this->session, $this->turn]);
            $kinds = [...self::SAVED, ...array_values(array_filter(array_keys($this->memo), fn($k) => str_starts_with($k, 'block:')))];
            foreach ($kinds as $kind) foreach ($this->memo[$kind] ?? [] as $key => $v) {
                if ($v === null) continue;
                [$allowed, $withText] = RitaConsent::allows($level, $kind);
                if (!$allowed) continue;
                $body = RitaConsent::reduce($level, $kind, $kind === 'sit' ? self::compactSit((array)$v) : $v);
                $this->mem->exec('INSERT INTO rita_board (session, turn, n, kind, text, body, at) VALUES (?,?,?,?,?,?,?)',
                    [$this->session, $this->turn, ++$n, $kind, $withText ? ($this->texts[$kind . '|' . $key] ?? '') : '', json_encode($body, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR), $now]);
            }
        } catch (Throwable) { /* таблицы ещё нет */ }
    }

    /** Разбор предложения без служебного: слова с леммой, частью речи, понятием; группы с ролями; дерево связей. */
    public static function compactSit(array $sit): array
    {
        return [
            'words' => array_map(fn($r) => [$r['word'] ?? null, $r['lemma'] ?? null, $r['pos'] ?? null, $r['concept'] ?? null], (array)($sit['readings'] ?? [])),
            'groups' => array_map(fn($n) => ['head' => $n['head'] ?? null, 'concept' => $n['concept'] ?? null, 'role' => $n['role'] ?? null, 'prep' => $n['prep'] ?? null,
                'mods' => array_map(fn($m) => $m['lemma'] ?? null, (array)($n['mods'] ?? [])), 'num' => $n['num'] ?? null], (array)($sit['nps'] ?? [])),
            'verb' => $sit['verb'] ?? null, 'qword' => $sit['qword'] ?? null, 'neg' => $sit['neg'] ?? null, 'copula' => $sit['copula'] ?? null,
            'tree' => array_map(fn($w) => [$w['word'], $w['pos'], $w['head'], $w['link']], (array)($sit['tree']['words'] ?? [])),
            'corrections' => $sit['corrections'] ?? [],
        ];
    }

    /** Номер последнего листа собеседника в базе (0 — листов нет). */
    public static function lastTurn(RitaMemory $mem, string $session): int
    {
        try { return (int)$mem->value('SELECT COALESCE(MAX(turn), 0) FROM rita_board WHERE session = ?', [$session]); } catch (Throwable) { return 0; }
    }

    /** Прочитать сохранённый лист реплики (для следа, проверки, другого блока). */
    public static function load(RitaMemory $mem, string $session, int $turn): array
    {
        try { return array_map(fn($r) => ['kind' => $r['kind'], 'text' => $r['text'], 'body' => json_decode((string)$r['body'], true)], $mem->rows('SELECT kind, text, body FROM rita_board WHERE session = ? AND turn = ? ORDER BY n', [$session, $turn])); }
        catch (Throwable) { return []; }
    }
}
