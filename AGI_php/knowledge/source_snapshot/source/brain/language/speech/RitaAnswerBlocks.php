<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';

/**
 * Блоки богатого ответа rita-answer/1 (Rita/ai-engineer/36 §4, задача f9-4-1).
 *
 * Реестр видов блока, их порядок, заголовки по умолчанию и обязательные поля — данные rita_answer_block (Rita/kb/
 * 99-lang-answer.sql); слова сборки — словарь rita_order lang.answer. Здесь только порядок: собрать блок нужного
 * вида, проверить его полноту по реестру и упорядочить блоки документа. Вид блока — один из девяти контракта:
 * text, list, table, chart, formula, model3d, code, sources, thought.
 *
 * Русских слов в PHP нет: заголовки и подписи берутся из данных. Если база ещё не развёрнута, реестр берётся из
 * запасного списка (ASCII), чтобы проверка формы не падала.
 */
final class RitaAnswerBlocks
{
    /** Запасной реестр, если данные ещё не загружены: вид → [порядок, обязательные поля]. */
    private const FALLBACK = [
        'text' => [10, ['md']], 'list' => [20, ['items']], 'table' => [30, ['columns', 'rows']],
        'chart' => [40, ['type', 'series']], 'formula' => [50, ['tex']], 'model3d' => [60, ['rcl']],
        'code' => [70, ['text']], 'sources' => [80, ['items']], 'thought' => [90, ['steps']],
    ];

    /** @var array<string, array{n:int, title:string, required:list<string>}>|null */
    private ?array $reg = null;
    /** @var array<string, string>|null словарь lang.answer, прочитанный один раз */
    private ?array $words = null;

    public function __construct(private RitaMemory $mem) {}

    /** Реестр видов блока: вид → порядок, заголовок, обязательные поля. */
    public function registry(): array
    {
        if ($this->reg !== null) return $this->reg;
        $out = [];
        try {
            foreach ($this->mem->rows('SELECT kind, n, title, required FROM rita_answer_block ORDER BY n') as $r) {
                $kind = (string)$r['kind'];
                if ($kind === '') continue;
                $out[$kind] = ['n' => (int)$r['n'], 'title' => (string)($r['title'] ?? ''),
                    'required' => $this->split((string)($r['required'] ?? ''))];
            }
        } catch (Throwable) {
            $out = [];
        }
        if ($out === []) {
            $out = [];
            foreach (self::FALLBACK as $kind => [$n, $req]) $out[$kind] = ['n' => $n, 'title' => '', 'required' => $req];
        }
        return $this->reg = $out;
    }

    /** Виды блока в порядке контракта. → list<string> */
    public function kinds(): array
    {
        $reg = $this->registry();
        uasort($reg, static fn(array $a, array $b): int => $a['n'] <=> $b['n']);
        return array_keys($reg);
    }

    public function known(string $kind): bool { return isset($this->registry()[$kind]); }

    public function title(string $kind): string { return (string)($this->registry()[$kind]['title'] ?? ''); }

    /** Обязательные поля вида блока. → list<string> */
    public function required(string $kind): array { return (array)($this->registry()[$kind]['required'] ?? []); }

    /**
     * Собрать блок: вид плюс поля. Заголовок по умолчанию из реестра добавляется, если своего нет. Неизвестный вид
     * или пустое обязательное поле — исключение (блок с дырой в документ не попадает).
     */
    public function make(string $kind, array $fields): array
    {
        if (!$this->known($kind)) throw new InvalidArgumentException('answer: unknown block kind ' . $kind);
        $block = ['kind' => $kind];
        foreach ($fields as $k => $v) $block[$k] = $v;
        if (!array_key_exists('title', $block) && ($t = $this->title($kind)) !== '') $block['title'] = $t;
        $bad = $this->missing($block);
        if ($bad !== []) throw new InvalidArgumentException('answer: block ' . $kind . ' lacks ' . implode(',', $bad));
        return $block;
    }

    /** Отсутствующие или пустые обязательные поля блока. → list<string> */
    public function missing(array $block): array
    {
        $kind = (string)($block['kind'] ?? '');
        $bad = [];
        foreach ($this->required($kind) as $f) {
            $v = $block[$f] ?? null;
            if ($v === null || $v === '' || (is_array($v) && $v === [])) $bad[] = $f;
        }
        return $bad;
    }

    /** Упорядочить блоки по реестру; неизвестный вид — в конец. */
    public function sort(array $blocks): array
    {
        $reg = $this->registry();
        $pos = [];
        foreach ($reg as $kind => $r) $pos[$kind] = $r['n'];
        usort($blocks, static fn(array $a, array $b): int => ($pos[(string)($a['kind'] ?? '')] ?? 999) <=> ($pos[(string)($b['kind'] ?? '')] ?? 999));
        return $blocks;
    }

    /** Число блока по реестру (для проверок и отладки). */
    public function order(string $kind): int { return (int)($this->registry()[$kind]['n'] ?? 999); }

    /** Слово словаря lang.answer или запасное ASCII-значение. */
    public function word(string $key, string $fallback = ''): string
    {
        if ($this->words === null) {
            $this->words = [];
            try {
                foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'lang.answer' AND version = 1 ORDER BY n") as $r)
                    $this->words[(string)$r['key_name']] = (string)$r['dir'];
            } catch (Throwable) {
                $this->words = [];
            }
        }
        return $this->words[$key] ?? $fallback;
    }

    /** Словарь lang.answer целиком (для сборщика). */
    public function words(): array
    {
        $this->word('', '');
        return $this->words ?? [];
    }

    /**
     * Значение слова как список, разделённое чертой. Нужно для столбцов таблиц, которые в данных хранятся одной
     * строкой «Способ|Итог|Чисел|Ответ». → list<string>
     */
    public function pipe(string $key): array
    {
        return array_values(array_filter(array_map('trim', explode('|', $this->word($key, ''))), static fn(string $x): bool => $x !== ''));
    }

    /** Дробное число слова словаря (порог уверенности) с запасным значением. */
    public function number(string $key, float $fallback): float
    {
        $s = $this->word($key, '');
        return $s === '' || !is_numeric($s) ? $fallback : (float)$s;
    }

    /** @return list<string> */
    private function split(string $s): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $s)), static fn(string $x): bool => $x !== ''));
    }
}
