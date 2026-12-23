<?php
declare(strict_types=1);

/**
 * Нормализация ввода (Ф9-L1, f9-1-3): привести написанное человеком к словарной записи, но честно помнить, что было
 * напечатано. Модуль чинит опечатки (промах по клавиатуре, ошибку на слух), раскладку (латиница вместо кириллицы),
 * разговорные и сленговые формы (в т.ч. инженерный/САПР-сленг), слитно-раздельное написание; каждая правка
 * записывается в разбор полем fixed_from — ответ не делает вид, что человек написал правильно, если правка
 * меняет смысл.
 *
 * Код — только порядок правок; сами пары «как набрано → как правильно» — строки rita_typo_map
 * (Rita/kb/99-typo-map.sql), а словарь для проверки — уже загруженный RitaWord. Разбор идёт по возрастанию
 * риска правки:
 *   1) точная разговорная форма слова меняется всегда (её узнают по записи, словарь не нужен);
 *   2) слово целиком из латинских букв — попытка раскладки; принимается, только если выходит словарное слово, чтобы
 *      не портить латинские обозначения (САПР, CAD, ГОСТ-коды, STEP, STL…);
 *   3) промах клавиши и ошибка на слух — только для незнакомого слова и только если правка даёт словарное слово:
 *      так уже верное слово не меняется на другое верное (иначе поехал бы смысл);
 *   4) разговорные обороты и слитно-раздельно — правка целого словосочетания по границам слов
 *      (в т.ч. многословный сленг: «снять фаску», «скинуть в 0»).
 *
 * Знать о находках — обязанность разбора: fixed_from хранит вид правки, что было, что стало, уверенность и запись
 * правила. Нет записи для написанного — слово возвращается как есть: честное «не знаю» лучше выдуманной правки.
 */
final class RitaNormalize
{
    /** @var array<string, array<string, mixed>> латинский знак → запись раскладки */
    private array $latin = [];
    /** @var array<string, array<string, mixed>> разговорная форма (нормализованная) → запись */
    private array $colloquial = [];
    /** @var list<array<string, mixed>> промахи клавиатуры */
    private array $keyboard = [];
    /** @var list<array<string, mixed>> ошибки на слух */
    private array $sound = [];
    /** @var list<array<string, mixed>> обороты слитно-раздельно и многословный сленг (длинные первыми) */
    private array $phrases = [];
    /** @var array<string, bool> кэш словарной проверки: слово → знакомо */
    private array $knownCache = [];
    /** @var array<string, bool> латинские обозначения, которые не трогаем раскладкой */
    private array $latinKeep = [];

    public function __construct(private RitaMemory $mem, private RitaWord $lex)
    {
        // Таблица может отсутствовать в старой развёрнутой базе — тогда нормализация честно без правил.
        try {
            $rows = $this->mem->rows('SELECT id, kind, wrong, right, confidence FROM rita_typo_map');
        } catch (Throwable) {
            return;
        }
        foreach ($rows as $r) {
            $row = ['id' => (string)$r['id'], 'kind' => (string)$r['kind'], 'wrong' => (string)$r['wrong'],
                'right' => (string)$r['right'], 'conf' => (float)$r['confidence']];
            $wrong = $row['wrong'];
            switch ($row['kind']) {
                case 'latin':
                    $this->latin[mb_strtolower($wrong)] = $row;
                    break;
                case 'colloquial':
                    // Многословный сленг («снять фаску») — в phrases, однословный — в colloquial.
                    if (str_contains($wrong, ' ') || str_contains($wrong, '-')) {
                        $this->phrases[] = $row;
                    } else {
                        $this->colloquial[RitaWord::norm($wrong)] = $row;
                    }
                    break;
                case 'keyboard':
                    $this->keyboard[] = $row;
                    break;
                case 'sound':
                    $this->sound[] = $row;
                    break;
                case 'join':
                case 'split':
                    $this->phrases[] = $row;
                    break;
            }
        }
        // Длинные обороты раньше коротких — иначе «как бы» съест «как будто».
        usort($this->phrases, static fn(array $a, array $b): int =>
            mb_strlen($b['wrong']) <=> mb_strlen($a['wrong']));

        // Латинские/кириллические обозначения САПР и стандартов — не транслитерировать.
        foreach (['cad', 'cam', 'cae', 'cax', 'step', 'iges', 'stl', 'dxf', 'dwg', 'brep', 'csg',
                  'nurbs', 'gdt', 'gd&t', 'nx', 'catia', 'freecad', 'solidworks', 'kompas',
                  'iso', 'din', 'ansi', 'gost', 'eskd', 'pdf', 'png', 'jpg', 'svg',
                  'cnc', 'plc', 'pcb', 'bom', 'dfm', 'dfe', 'fea', 'cfd'] as $k) {
            $this->latinKeep[$k] = true;
        }
        // Также «правые» стороны правил colloquial, которые сами латиница/аббревиатура.
        foreach ($this->colloquial as $rule) {
            $right = mb_strtolower((string)$rule['right']);
            if (preg_match('/^[a-z0-9&.\-]{2,}$/i', $right) === 1) {
                $this->latinKeep[$right] = true;
            }
        }
    }

    /**
     * Правка одного слова → { schema, word, fixed, changed, fixed_from }. Повторяет шаги до четырёх раз (слово может
     * набрать две ошибки кряду), пока находится правка с опорой.
     */
    public function word(string $word): array
    {
        $raw = trim($word);
        $cur = $raw;
        $fixes = [];
        for ($round = 0; $round < 4; $round++) {
            $step = $this->step($cur);
            if ($step === null) break;
            $fixes[] = $step['fix'];
            $cur = $step['word'];
        }
        return $this->result('word', $raw, $cur, $fixes);
    }

    /**
     * Правка текста: сперва обороты и слитно-раздельно (и многословный сленг), затем каждое слово.
     * → { schema, text, fixed, changed, fixed_from }.
     */
    public function text(string $text): array
    {
        $raw = $text;
        if (!$this->tempting($raw)) return $this->result('text', $raw, $raw, []);

        $cur = $raw;
        $fixes = [];
        foreach ($this->phrases as $rule) {
            $cur = $this->applyPhrase($cur, $rule, $fixes);
        }
        $cur = (string)preg_replace_callback('/\p{L}+/u', function (array $m) use (&$fixes): string {
            $n = $this->word($m[0]);
            if ($n['changed']) foreach ($n['fixed_from'] as $f) $fixes[] = $f;
            return $n['fixed'];
        }, $cur);
        return $this->result('text', $raw, $cur, $fixes);
    }

    /**
     * Есть ли в тексте за что взяться: латиница, оборот или разговорное слово.
     */
    private function tempting(string $text): bool
    {
        if (preg_match('/[A-Za-z]/', $text) === 1) return true;
        $low = mb_strtolower($text);
        foreach ($this->phrases as $p) {
            if ($p['wrong'] !== '' && mb_strpos($low, mb_strtolower($p['wrong'])) !== false) return true;
        }
        if (preg_match_all('/\p{L}+/u', $low, $mm) !== false) {
            foreach ($mm[0] as $t) if (isset($this->colloquial[RitaWord::norm($t)])) return true;
        }
        return false;
    }

    /**
     * Один шаг правки слова или null, когда опоры нет.
     * @return ?array{word: string, fix: array<string, mixed>}
     */
    private function step(string $cur): ?array
    {
        if ($cur === '') return null;

        // 1. Разговорная / сленговая форма целого слова — правится по записи, словарь не нужен.
        $norm = RitaWord::norm($cur);
        if (isset($this->colloquial[$norm])) {
            $rule = $this->colloquial[$norm];
            $to = $this->keepCase($cur, $rule['right']);
            return ['word' => $to, 'fix' => $this->fix($rule, $cur, $to)];
        }

        // 2. Слово целиком латиницей — пробуем раскладку, принимаем только словарный выход.
        //    Одиночная буква и известные обозначения САПР/стандартов не трогаем.
        if (preg_match('/^[A-Za-z]{2,}$/', $cur) === 1) {
            $low = mb_strtolower($cur);
            if (isset($this->latinKeep[$low])) {
                return null;
            }
            $mapped = $this->translit($cur);
            if ($mapped !== null && $mapped !== $cur && $this->known($mapped)) {
                $rule = ['id' => 'latin.set', 'kind' => 'latin', 'conf' => 0.75];
                return ['word' => $mapped, 'fix' => $this->fix($rule, $cur, $mapped)];
            }
        }

        // 3. Промах клавиши и ошибка на слух — только для незнакомого слова и только со словарным выходом.
        if ($this->known($cur)) return null;
        $best = null;
        foreach ($this->keyboard as $rule) $best = $this->consider($cur, $rule, $best);
        foreach ($this->sound as $rule) $best = $this->consider($cur, $rule, $best);
        if ($best === null) return null;
        return ['word' => $best['word'], 'fix' => $this->fix($best['rule'], $cur, $best['word'])];
    }

    /**
     * Правка-кандидат для незнакомого слова.
     * @param array<string, mixed> $rule
     * @param ?array{word: string, rule: array<string, mixed>} $best
     * @return ?array{word: string, rule: array<string, mixed>}
     */
    private function consider(string $cur, array $rule, ?array $best): ?array
    {
        $cand = $this->replaceFirst($cur, $rule['wrong'], $rule['right']);
        if ($cand === null || $cand === $cur || !$this->known($cand)) return $best;
        if ($best === null || $rule['conf'] > $best['rule']['conf']) return ['word' => $cand, 'rule' => $rule];
        return $best;
    }

    /** Правка оборота по границам слов; запись только при настоящей замене. Регистр сохраняем на первой букве. */
    private function applyPhrase(string $text, array $rule, array &$fixes): string
    {
        if ($rule['wrong'] === '') return $text;
        $pattern = '/(?<![\p{L}\p{N}])' . preg_quote($rule['wrong'], '/') . '(?![\p{L}\p{N}])/ui';
        $count = 0;
        $right = $rule['right'];
        $out = preg_replace_callback($pattern, function (array $m) use ($right): string {
            return $this->keepCase($m[0], $right);
        }, $text, -1, $count);
        if ($out !== null && $count > 0) {
            $fixes[] = $this->fix($rule, $rule['wrong'], $right);
            return $out;
        }
        return $text;
    }

    /** Раскладка слова: каждый латинский знак по записи → русский; незаписанный знак — вся попытка отменяется. */
    private function translit(string $word): ?string
    {
        $out = '';
        foreach (mb_str_split($word) as $ch) {
            $key = mb_strtolower($ch);
            if (!isset($this->latin[$key])) return null;
            $rep = (string)$this->latin[$key]['right'];
            $out .= $ch !== $key ? mb_strtoupper(mb_substr($rep, 0, 1)) . mb_substr($rep, 1) : $rep;
        }
        return $out;
    }

    /** Замена первого вхождения «как набрано» без учёта регистра; null, если вхождения нет. */
    private function replaceFirst(string $text, string $wrong, string $right): ?string
    {
        if ($wrong === '') return null;
        $at = mb_strpos(mb_strtolower($text), mb_strtolower($wrong));
        if ($at === false) return null;
        return mb_substr($text, 0, $at) . $right . mb_substr($text, $at + mb_strlen($wrong));
    }

    /** Слово известно словарю. Ответ запоминается. */
    private function known(string $word): bool
    {
        if ($word === '') return false;
        if (!array_key_exists($word, $this->knownCache)) $this->knownCache[$word] = $this->lex->analyze($word) !== [];
        return $this->knownCache[$word];
    }

    /** Правка с сохранением заглавной первой буквы: «Скока» → «Сколько». */
    private function keepCase(string $from, string $to): string
    {
        if ($from !== '' && $to !== '' && mb_substr($from, 0, 1) !== mb_strtolower(mb_substr($from, 0, 1)))
            return mb_strtoupper(mb_substr($to, 0, 1)) . mb_substr($to, 1);
        return $to;
    }

    /** Запись правки для разбора. */
    private function fix(array $rule, string $from, string $to): array
    {
        return ['kind' => (string)$rule['kind'], 'from' => $from, 'to' => $to,
            'confidence' => (float)$rule['conf'], 'rule' => (string)$rule['id']];
    }

    /** Итог разбора. */
    private function result(string $field, string $raw, string $fixed, array $fixes): array
    {
        return ['schema' => 'rita-normalize/1', $field => $raw, 'fixed' => $fixed,
            'changed' => $fixed !== $raw, 'fixed_from' => $fixes];
    }
}
