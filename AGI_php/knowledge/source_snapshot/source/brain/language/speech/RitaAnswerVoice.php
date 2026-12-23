<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaAnswerBlocks.php';

/**
 * Деградация богатого ответа rita-answer/1 в связный текст (Rita/ai-engineer/36 §4; подорожка Ф9-L4, задача f9-4-2).
 *
 * Для голоса и простого текста нет таблиц, графиков и окон: документ из блоков разворачивается в один связный текст.
 * Каждый блок — один кусок текста по своему началу из словаря lang.answer: перечень — с номерами, таблица — строками
 * «столбец: значение», график — рядом чисел, формула — выражением и пояснением, 3D-модель — программой RCL-2 и
 * приглашением открыть редактор, код — текстом программы, источники — названиями. Свёрнутый ход мысли в голос не
 * читается (его раскрывают по желанию). Все числа блока остаются в тексте как есть — это главное требование деградации.
 *
 * Русских слов в PHP нет: начала и разделители — строки словаря lang.answer. Здесь только порядок склейки.
 */
final class RitaAnswerVoice
{
    public function __construct(private RitaAnswerBlocks $blocks) {}

    /**
     * Связный текст ответа для голоса. options: thought — читать и свёрнутый ход мысли.
     * @param array $answer документ rita-answer/1
     */
    public function speak(array $answer, array $opts = []): string
    {
        $withThought = !empty($opts['thought']);
        $parts = [];
        foreach ((array)($answer['blocks'] ?? []) as $b) {
            if (!is_array($b)) continue;
            $kind = (string)($b['kind'] ?? '');
            if ($kind === 'thought' && !$withThought) continue;
            $text = $this->block($kind, $b);
            if ($text !== '') $parts[] = $text;
        }
        return trim(implode(' ', $parts));
    }

    /** Текст одного блока документа. → строка (пусто, если блок нечего сказать). */
    public function block(string $kind, array $b): string
    {
        return match ($kind) {
            'text' => trim((string)($b['md'] ?? '')),
            'list' => $this->list($b),
            'table' => $this->table($b),
            'chart' => $this->chart($b),
            'formula' => $this->formula($b),
            'model3d' => $this->model($b),
            'code' => $this->code($b),
            'sources' => $this->sources($b),
            'thought' => $this->thought($b),
            default => '',
        };
    }

    /** Перечень: с номерами, если он упорядочен. */
    private function list(array $b): string
    {
        $items = $this->strings((array)($b['items'] ?? []));
        if ($items === []) return '';
        $ordered = !empty($b['ordered']);
        $sep = $this->w('voice_item_sep', '; ');
        $ordSep = $this->w('voice_ord_sep', '. ');
        if (!$ordered) return $this->intro('voice_list_intro', implode($sep, $items));
        $out = [];
        foreach ($items as $i => $item) $out[] = ($i + 1) . $ordSep . $item;
        return $this->intro('voice_list_intro', implode($sep, $out));
    }

    /** Таблица: «столбец: значение» по строке; числа значений сохранены. */
    private function table(array $b): string
    {
        $cols = $this->strings((array)($b['columns'] ?? []));
        $rows = (array)($b['rows'] ?? []);
        if ($cols === [] || $rows === []) return '';
        $colSep = $this->w('voice_col_sep', ': ');
        $valueSep = $this->w('voice_value_sep', ', ');
        $rowSep = $this->w('voice_row_sep', '; ');
        $lines = [];
        foreach ($rows as $row) {
            $cells = [];
            foreach (array_values((array)$row) as $i => $value) {
                $v = trim((string)$value);
                if ($v === '') continue;
                $name = $cols[$i] ?? '';
                $cells[] = $name === '' ? $v : $name . $colSep . $v;
            }
            if ($cells !== []) $lines[] = implode($valueSep, $cells);
        }
        if ($lines === []) return '';
        $caption = trim((string)($b['caption'] ?? ''));
        return $this->intro('voice_table_intro', ($caption !== '' ? $caption . '. ' : '') . implode($rowSep, $lines));
    }

    /** График: имя ряда и его точки по порядку. */
    private function chart(array $b): string
    {
        $series = (array)($b['series'] ?? []);
        if ($series === []) return '';
        $pointSep = $this->w('voice_point_sep', ', ');
        $valueSep = $this->w('voice_value_sep', ', ');
        $seriesSep = $this->w('voice_series_sep', '; ');
        $chunks = [];
        foreach ($series as $s) {
            if (is_array($s)) { $name = trim((string)($s['name'] ?? '')); $pts = (array)($s['points'] ?? []); }
            else { $name = ''; $pts = [$s]; }
            $vals = [];
            foreach ($pts as $p) {
                foreach (is_array($p) ? array_values($p) : [$p] as $x) {
                    $v = $this->value($x);
                    if ($v !== '') $vals[] = $v;
                }
            }
            if ($vals === []) continue;
            $chunks[] = ($name !== '' ? $name . ': ' : '') . implode($pointSep, $vals);
        }
        if ($chunks === []) return '';
        return $this->intro('voice_chart_intro', implode($seriesSep, $chunks));
    }

    /** Формула: выражение и пояснение. */
    private function formula(array $b): string
    {
        $tex = trim((string)($b['tex'] ?? ''));
        if ($tex === '') return '';
        $explain = trim((string)($b['explain'] ?? ''));
        return $this->intro('voice_formula_intro', $tex . ($explain !== '' ? '. ' . $explain : ''));
    }

    /** 3D-модель: подпись и программа RCL-2 (в ней — размеры), затем приглашение открыть МИР 4D. */
    private function model(array $b): string
    {
        $rcl = trim((string)($b['rcl'] ?? ''));
        $caption = trim((string)($b['caption'] ?? ''));
        if ($rcl === '' && $caption === '') return '';
        $body = $caption;
        if ($rcl !== '') $body = $caption === '' ? $rcl : $caption . '. ' . $rcl;
        $hint = $this->w('voice_model_hint', '');
        return $this->intro('voice_model_intro', $body . ($hint !== '' ? '. ' . $hint : ''));
    }

    /** Код: текст программы. */
    private function code(array $b): string
    {
        $text = trim((string)($b['text'] ?? ''));
        return $text === '' ? '' : $this->intro('voice_code_intro', $text);
    }

    /** Источники: названия подряд. */
    private function sources(array $b): string
    {
        $titles = [];
        foreach ((array)($b['items'] ?? []) as $item) {
            $t = is_array($item) ? trim((string)($item['title'] ?? $item['url'] ?? '')) : trim((string)$item);
            if ($t !== '') $titles[] = $t;
        }
        if ($titles === []) return '';
        return $this->intro('voice_sources_intro', implode($this->w('voice_item_sep', '; '), $titles));
    }

    /** Свёрнутый ход мысли: шаги подряд (читается только по желанию). */
    private function thought(array $b): string
    {
        $steps = $this->strings((array)($b['steps'] ?? []));
        if ($steps === []) return '';
        return $this->intro('thought_title', implode($this->w('voice_item_sep', '; '), $steps));
    }

    /** @return list<string> непустые строки списка */
    private function strings(array $items): array
    {
        $out = [];
        foreach ($items as $x) { $s = trim((string)$x); if ($s !== '') $out[] = $s; }
        return array_values($out);
    }

    /** Значение точки графика как строка числа (числа сохраняются как есть). */
    private function value(mixed $x): string
    {
        if (is_bool($x) || $x === null) return '';
        return trim((string)$x);
    }

    /** Начало блока из словаря плюс его тело. */
    private function intro(string $key, string $body): string
    {
        $word = $this->w($key, '');
        return $word === '' ? $body : $word . ' ' . $body;
    }

    private function w(string $key, string $fallback): string { return $this->blocks->word($key, $fallback); }
}
