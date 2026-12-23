<?php
declare(strict_types=1);

/**
 * Регистр и стиль ответа (f9-3-3, Rita/ai-engineer/36, раздел 3.4): обращение на «ты» (правило владельца),
 * разговорный или технический тон по теме, термины с пояснением при первом упоминании, единицы СИ и числа по правилам
 * (до порога — словом в разговоре, в расчёте — цифрами). Работает над уже собранным текстом ответа после абзацев и
 * связок (RitaComposeText) и строку мыслей не меняет.
 *
 * Код — только порядок применения и меры; слова, соответствия и нормы — строки Rita/kb/99-lang-compose.sql
 * (таблица rita_style_rule, порог чисел — rita_order style.number). Русских слов в коде нет.
 */
final class RitaComposeStyle
{
    private ?string $ruleGen = null;
    private array $address = [];
    private array $tones = [];
    private array $terms = [];
    private array $units = [];
    private array $words = [];
    private ?string $orderGen = null;
    private array $cfg = [];

    public function __construct(private RitaMemory $mem) {}

    /** Обращение на «ты»: слова-обращения и формы второго лица множественного числа заменяются на «ты»-формы. */
    public function address(string $text): string
    {
        $this->loadRules();
        if ($this->address === [] || $text === '') return $text;
        return (string)preg_replace_callback('/[\p{Cyrillic}]+/u', function (array $m): string {
            $low = mb_strtolower($m[0]);
            if (!isset($this->address[$low])) return $m[0];
            return $this->sameCase($m[0], $this->address[$low]);
        }, $text);
    }

    /** Тон по теме: технический или разговорный (коды technical/talk). Незнакомая тема — общее правило (*). */
    public function tone(string $topic = '', string $text = ''): string
    {
        $this->loadRules();
        if ($topic !== '' && isset($this->tones[$topic])) return $this->tones[$topic];
        return $this->tones['*'] ?? 'talk';
    }

    /**
     * Термины с пояснением при первом упоминании: первое вхождение термина получает пояснение в скобках, повторные —
     * нет. → array{text: string, explained: array<string,string>}
     */
    public function explainTerms(string $text): array
    {
        $this->loadRules();
        if ($this->terms === [] || $text === '') return ['text' => $text, 'explained' => []];
        $explained = [];
        foreach ($this->terms as $lemma => $note) {
            if ($lemma === '' || $note === '') continue;
            $pattern = '/(?<![\p{Cyrillic}])' . preg_quote($lemma, '/') . '[\p{Cyrillic}]{0,3}(?![\p{Cyrillic}])/iu';
            if (preg_match($pattern, $text, $m, PREG_OFFSET_CAPTURE) !== 1) continue;
            $word = (string)$m[0][0];
            $pos = (int)$m[0][1];
            $after = substr($text, $pos + strlen($word), 12);
            if (preg_match('/^\s*\(/u', $after) === 1) { $explained[$lemma] = $note; continue; }
            $text = substr($text, 0, $pos) . $word . ' (' . $note . ')' . substr($text, $pos + strlen($word));
            $explained[$lemma] = $note;
        }
        return ['text' => $text, 'explained' => $explained];
    }

    /** Единицы СИ: записанные латиницей приводятся к русскому канону, пробел между числом и единицей — по правилу. */
    public function units(string $text): string
    {
        $this->loadRules();
        if ($this->units === [] || $text === '') return $text;
        $forms = array_keys($this->units);
        usort($forms, static fn(string $a, string $b): int => strlen($b) <=> strlen($a));
        $alt = implode('|', array_map(static fn(string $f): string => preg_quote($f, '/'), $forms));
        return (string)preg_replace_callback('/(?<![\p{L}\d])(\d+(?:[.,]\d+)?)\s*(' . $alt . ')(?![\p{L}])/u',
            function (array $m): string {
                $u = $this->units[$m[2]] ?? null;
                if ($u === null) return $m[0];
                return $m[1] . ($u['space'] ? ' ' : '') . $u['canon'];
            }, $text);
    }

    /** Числа по правилам: в разговорном тоне число не больше порога пишется словом, в расчёте — цифрами. */
    public function numbers(string $text, string $mode = 'talk'): string
    {
        $this->loadRules();
        $this->loadCfg();
        $max = $mode === 'talk' ? (int)($this->cfg['talk_max'] ?? 10) : (int)($this->cfg['calc_max'] ?? 0);
        if ($this->words === [] || $max <= 0 || $text === '') return $text;
        // Номер пункта списка («1. », «2) ») — не количество: остаётся цифрой (D-483m, лестница этапов плана). Часть
        // десятичного числа («34,4») и число перед знаком формулы («2(», «2·») — тоже: без отката к первой цифре (D-485m).
        return (string)preg_replace_callback('/(?<![\p{L}\d.,\-])(\d+)(?![.,]?\d)(?![.)]\s)(?![(·*\/^×])(\s*)([\p{L}%°]{0,16})/u',
            function (array $m) use ($max): string {
                $next = $m[3];
                if ($next !== '' && (isset($this->units[$next]) || isset($this->units[mb_strtolower($next)]))) return $m[0];
                // Число вплотную к латинской букве — часть формулы («4F», «2πn»): не словами.
                if ($m[2] === '' && preg_match('/^[A-Za-z]/', $next)) return $m[0];
                $n = (int)$m[1];
                if ($n < 1 || $n > $max || !isset($this->words[(string)$n])) return $m[0];
                return $this->words[(string)$n] . $m[2] . $m[3];
            }, $text);
    }

    /**
     * Полный стиль: обращение, единицы, термины и числа. Тон читается по теме (topic), режим чисел — из тона
     * (технический — цифры, разговорный — слова до порога), его можно задать явно (mode).
     * @param list<array<string,mixed>> $claims утверждения ответа (для связи с темой)
     * @param array{topic?: string, mode?: string} $opts
     * @return array{text: string, tone: string, mode: string, applied: list<string>, explained: array<string,string>, changed: bool}
     */
    public function style(array $claims, string $text, array $opts = []): array
    {
        $tone = $this->tone((string)($opts['topic'] ?? ''), $text);
        $mode = (string)($opts['mode'] ?? ($tone === 'technical' ? 'calc' : 'talk'));
        $applied = [];
        $out = $text;
        $step = $this->address($out);
        if ($step !== $out) { $applied[] = 'address'; $out = $step; }
        $step = $this->units($out);
        if ($step !== $out) { $applied[] = 'unit'; $out = $step; }
        $terms = $this->explainTerms($out);
        if ($terms['explained'] !== []) { $applied[] = 'term'; $out = $terms['text']; }
        $step = $this->numbers($out, $mode);
        if ($step !== $out) { $applied[] = 'number'; $out = $step; }
        return [
            'text' => $out,
            'tone' => $tone,
            'mode' => $mode,
            'applied' => $applied,
            'explained' => $terms['explained'],
            'changed' => $applied !== [],
        ];
    }

    private function sameCase(string $from, string $to): string
    {
        if (preg_match('/^\p{Lu}/u', $from) !== 1) return $to;
        return mb_strtoupper(mb_substr($to, 0, 1)) . mb_substr($to, 1);
    }

    private function loadRules(): void
    {
        $gen = $this->mem->tableGen('rita_style_rule');
        if ($this->ruleGen === $gen) return;
        $this->address = [];
        $this->tones = [];
        $this->terms = [];
        $this->units = [];
        $this->words = [];
        try {
            foreach ($this->mem->rows('SELECT kind, key_name, val, extra FROM rita_style_rule WHERE enabled = 1 ORDER BY n') as $row) {
                $kind = (string)$row['kind'];
                $key = (string)$row['key_name'];
                $value = (string)$row['val'];
                if ($kind === 'address') $this->address[mb_strtolower($key)] = $value;
                elseif ($kind === 'tone') $this->tones[$key] = $value;
                elseif ($kind === 'term') $this->terms[$key] = $value;
                elseif ($kind === 'unit') $this->units[$key] = ['canon' => $value, 'space' => (string)$row['extra'] !== '0'];
                elseif ($kind === 'number') $this->words[$key] = $value;
            }
        } catch (Throwable) {
            // нет таблицы — стиль не меняет текст
        }
        $this->ruleGen = $gen;
    }

    private function loadCfg(): void
    {
        $gen = $this->mem->tableGen('rita_order');
        if ($this->orderGen === $gen) return;
        $this->cfg = [];
        try {
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE version = 1 AND tbl = 'style.number'") as $row) {
                $this->cfg[(string)$row['key_name']] = (string)$row['dir'];
            }
        } catch (Throwable) {
            // нет строк — значения по умолчанию
        }
        $this->orderGen = $gen;
    }
}
