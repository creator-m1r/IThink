<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';

/**
 * Планирование сложной задачи: текст задачи → упорядоченные шаги (Rita/docs/31-DEDUCE.md, раздел «План»).
 *
 *   vocab($mem)        — словарь из данных (rita_order: plan.word, plan.label, plan.kernel; Rita/kb/99-brain-plan.sql).
 *   plan($task, $vocab) — разбор: цель («Почини стол: …»), порядок («сначала… затем… наконец»), условия с цепочкой
 *                        «если А и Б, то X; иначе если В, то Y; иначе Z», циклы «повтори N раз» и «пока C, повтори X».
 *                        Шаг ветки зависит от шага условия и своей ветви; шаг после ветвления — от всех её концов.
 *   bind($plan, $vocab, $resolve) — сопоставление шагов: $resolve(текст) → ['act' => id действия графа|null];
 *                        ядро — по основе слова из plan.kernel. Шаг без сопоставления получает вопрос «как это делать?».
 *   render($plan, $vocab) — текст плана по номерам с подписями.
 *   signalled($plan)   — есть ли признак плана (порядок, цель, цикл): без него реплику не разбираем как план.
 *
 * Исход plan: { shape: empty|single|linear|branching|looping|too_large, steps: [...], questions: [], signals: n }
 *   шаг: { id, text, kind: goal|action|condition|loop, after: [id], branch: null|{if, on}, logic: null|and|or,
 *          loop: null|{times}|{while}, act: null, kernel: null, status: null|act|kernel|unknown }
 * Чистая функция текста: памяти не меняет. Словарь — параметр, поэтому тесты берут его из того же файла данных.
 */
final class RitaPlanner
{
    /** Больше шагов — задача слишком велика для одного плана: её нужно разбить. */
    public const MAX_STEPS = 20;

    /** @return array{word: array<string, list<string>>, label: array<string, string>, kernel: array<string, string>} */
    public static function vocab(RitaMemory $mem): array
    {
        $v = ['word' => [], 'label' => [], 'kernel' => []];
        foreach ($mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE tbl IN ('plan.word', 'plan.label', 'plan.kernel') AND version = 1 ORDER BY tbl, n") as $r) {
            if ($r['tbl'] === 'plan.word') $v['word'][(string)$r['dir']][] = (string)$r['key_name'];
            elseif ($r['tbl'] === 'plan.label') $v['label'][(string)$r['key_name']] = (string)$r['dir'];
            else $v['kernel'][(string)$r['key_name']] = (string)$r['dir'];
        }
        return $v;
    }

    /** @param array{word: array<string, list<string>>, label: array<string, string>, kernel: array<string, string>} $vocab */
    public static function plan(string $task, array $vocab): array
    {
        // Пробелы сворачиваем, переносы строк сохраняем: по ним идёт разбиение на шаги.
        $text = trim((string)preg_replace('/[ \t]+/u', ' ', $task));
        if ($text === '') return self::result('empty', [], [self::label($vocab, 'empty')], 0);
        // «Чтобы повесить полку, сначала…» — рассказ о способе: его запоминает путь обучения, не план.
        $purpose = implode('|', array_map(fn($w) => preg_quote($w, '/'), $vocab['word']['purpose'] ?? [])) ?: '(?!)';
        if (preg_match('/^(?:' . $purpose . ')(?=[\s,:]|$)/iu', $text)) return self::result('purpose', [], [], 0);

        $steps = [];
        $questions = [];
        $signals = 0;
        $prev = [];
        $add = function (string $t, string $kind, array $after, ?array $branch, ?string $logic = null, ?array $loop = null) use (&$steps): int {
            $id = count($steps) + 1;
            $steps[] = ['id' => $id, 'text' => $t, 'kind' => $kind, 'after' => $after, 'branch' => $branch,
                'logic' => $logic, 'loop' => $loop, 'act' => null, 'kernel' => null, 'status' => null];
            return $id;
        };

        $order = self::alt($vocab, ['first', 'next', 'last']);
        $orderRe = '/(?:^|,\s+|\s+)(?=(?:' . $order . ')(?=[\s,:]|$))/iu';
        $sepRe = '/\s*(?:;|\n|(?<=[.!?])(?<!\d\.)\s+(?=\p{Lu})|\s+(?=\d+[.)]\s))\s*/u';

        // Пункт, начинающийся с «иначе», — продолжение условия предыдущего пункта («если А, то X; иначе Y»).
        $clauses = [];
        foreach (preg_split($sepRe, $text, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $c) {
            if ($clauses !== [] && preg_match('/^(?:' . self::alt($vocab, ['else']) . ')(?=[\s,:]|$)/iu', trim($c))) $clauses[count($clauses) - 1] .= ', ' . trim($c);
            else $clauses[] = $c;
        }
        foreach ($clauses as $clause) {
            $clause = trim((string)preg_replace('/^\s*(?:\d+[.)]|[-—•])\s+/u', '', $clause));
            if ($clause === '') continue;
            // Цель через двоеточие: «Почини стол: найди ножку» — цель, затем шаги.
            if (preg_match('/^([^:]{2,80}):\s*(.+)$/u', $clause, $g) && !preg_match('/^(?:' . $order . '|' . self::alt($vocab, ['if', 'while', 'repeat']) . ')/iu', $g[1])) {
                $steps[] = ['id' => count($steps) + 1, 'text' => self::sentence($g[1]), 'kind' => 'goal', 'after' => [], 'branch' => null,
                    'logic' => null, 'loop' => null, 'act' => null, 'kernel' => null, 'status' => null];
                $signals++;
                $prev = [];
                $clause = $g[2];
            }
            foreach (preg_split($orderRe, $clause, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $part) {
                $part = trim($part);
                $first = false;
                if (preg_match('/^(' . $order . ')(?=[\s,:]|$)\s*(.*)$/iu', $part, $m)) {
                    $role = self::roleOf($vocab, $m[1]);
                    $first = $role === 'first';
                    $signals++;
                    $part = $m[2];
                }
                $part = self::strip($part, $vocab);
                if ($part === '') continue;
                $after = $first ? [] : $prev;

                // Цикл: «повтори X 3 раза», «пока C, повтори X».
                if (preg_match('/^(?:' . self::alt($vocab, ['repeat']) . ')\S*\s+(.+?)\s+(\d+)\s*(?:' . self::alt($vocab, ['times']) . ')\S*$/iu', $part, $l)) {
                    $prev = [$add(self::sentence($l[1]), 'loop', $after, null, null, ['times' => (int)$l[2]])];
                    $signals++;
                    continue;
                }
                if (preg_match('/^(?:' . self::alt($vocab, ['while']) . ')\s+(.+?)\s*,\s*(?:(?:' . self::alt($vocab, ['repeat']) . ')\S*\s+)?(.+)$/iu', $part, $l)) {
                    $prev = [$add(self::sentence($l[2]), 'loop', $after, null, null, ['while' => self::sentence($l[1])])];
                    $signals++;
                    continue;
                }

                // Условие с цепочкой веток: «если А, то X; иначе если В, то Y; иначе Z».
                if (preg_match('/^(?:' . self::alt($vocab, ['if']) . ')\s+/iu', $part)) {
                    $pieces = preg_split('/,?\s+(?:' . self::alt($vocab, ['else']) . ')\s+/iu', $part, -1, PREG_SPLIT_NO_EMPTY) ?: [$part];
                    $ends = [];
                    $falseFrom = null;     // шаг условия, чья ветка «нет» открыта
                    $open = false;         // последнее условие без «иначе»
                    $lastCond = null;
                    foreach ($pieces as $i => $piece) {
                        $piece = trim($piece);
                        if (preg_match('/^(?:' . self::alt($vocab, ['if']) . ')\s+(.+?),?\s+(?:' . self::alt($vocab, ['then']) . ')\s+(.+)$/iu', $piece, $c)) {
                            $condText = self::sentence($c[1]);
                            [$logic, $parts] = self::logic($condText, $vocab);
                            $cAfter = $i === 0 ? $after : ($falseFrom !== null ? [$falseFrom] : []);
                            $cBranch = $i === 0 || $falseFrom === null ? null : ['if' => $falseFrom, 'on' => false];
                            $cId = $add($condText, 'condition', $cAfter, $cBranch, $logic);
                            $steps[$cId - 1]['parts'] = $parts;
                            $yes = $add(self::sentence($c[2]), 'action', [$cId], ['if' => $cId, 'on' => true]);
                            $ends[] = $yes;
                            $falseFrom = $cId;
                            $open = true;
                            $lastCond = $cId;
                        } else {
                            // Последняя ветка «иначе» (без условия).
                            $ends[] = $add(self::sentence($piece), 'action', $falseFrom !== null ? [$falseFrom] : [], $falseFrom !== null ? ['if' => $falseFrom, 'on' => false] : null);
                            $open = false;
                        }
                    }
                    if ($open && $lastCond !== null) $questions[] = self::label($vocab, 'q_else', ['c' => $steps[$lastCond - 1]['text']]);
                    // Условие само по себе — не признак плана («если А, то Б» разбирает RitaDeduce); признак — порядок, цель, цикл.
                    $prev = $ends;
                    continue;
                }

                $prev = [$add(self::sentence($part), 'action', $after, null)];
            }
        }

        if ($steps === []) return self::result('empty', [], [self::label($vocab, 'empty')], 0);
        foreach ($steps as $s) {
            if ($s['kind'] === 'action' && !str_contains($s['text'], ' ') && mb_strlen($s['text']) < 4) {
                $questions[] = self::label($vocab, 'q_short', ['s' => $s['text']]);
            }
        }
        if (count($steps) > self::MAX_STEPS) {
            return self::result('too_large', array_slice($steps, 0, self::MAX_STEPS), [self::label($vocab, 'q_long', ['max' => (string)self::MAX_STEPS])], $signals);
        }
        $hasLoop = array_filter($steps, fn($s) => $s['kind'] === 'loop') !== [];
        $hasBranch = array_filter($steps, fn($s) => $s['branch'] !== null || $s['kind'] === 'condition') !== [];
        $shape = $hasLoop ? 'looping' : ($hasBranch ? 'branching' : (count($steps) === 1 ? 'single' : 'linear'));
        return self::result($shape, $steps, array_values(array_unique($questions)), $signals);
    }

    /**
     * Сопоставление шагов: $resolve(текст шага) → ['act' => id действия графа или null]. Команда ядра — по основе
     * слова (plan.kernel). Шаг без сопоставления получает статус unknown и вопрос «как это делать?».
     * @param callable(string): array{act: ?string} $resolve
     */
    public static function bind(array $plan, array $vocab, callable $resolve): array
    {
        foreach ($plan['steps'] as &$s) {
            if ($s['kind'] === 'condition') continue;
            $r = $resolve($s['text']);
            $s['act'] = $r['act'] ?? null;
            $s['kernel'] = self::kernelOf($s['text'], $vocab);
            $s['status'] = $s['act'] !== null ? 'act' : ($s['kernel'] !== null ? 'kernel' : 'unknown');
            if ($s['status'] === 'unknown' && $s['kind'] !== 'goal') $plan['questions'][] = self::label($vocab, 'q_unknown', ['s' => $s['text']]);
        }
        unset($s);
        $plan['questions'] = array_values(array_unique($plan['questions']));
        return $plan;
    }

    /** Команда ядра по основам слов шага: первое совпадение. */
    public static function kernelOf(string $text, array $vocab): ?string
    {
        foreach (preg_split('/[^\p{L}]+/u', mb_strtolower($text)) ?: [] as $w) {
            if ($w === '') continue;
            foreach ($vocab['kernel'] as $stem => $cmd) if (str_starts_with($w, $stem)) return $cmd;
        }
        return null;
    }

    /** Есть признак плана: порядок, цель или цикл. Без признака реплика — не план (её разбирает обычный разбор). */
    public static function signalled(array $plan): bool
    {
        if ($plan['signals'] === 0) return false;
        return count($plan['steps']) >= 2 || in_array('loop', array_column($plan['steps'], 'kind'), true);
    }

    /** Текст плана по номерам: подписи — из данных. */
    public static function render(array $plan, array $vocab): string
    {
        if ($plan['steps'] === []) return implode("\n", $plan['questions']);
        $lines = [];
        foreach ($plan['steps'] as $s) {
            $tag = match (true) {
                $s['kind'] === 'goal' => self::label($vocab, 'goal') . ': ',
                $s['kind'] === 'condition' && $s['branch'] !== null => self::label($vocab, 'check') . ' (' . self::label($vocab, 'no') . ' ' . $s['branch']['if'] . '): ',
                $s['kind'] === 'condition' => self::label($vocab, 'check') . ': ',
                $s['kind'] === 'loop' && isset($s['loop']['times']) => self::label($vocab, 'loop_times', ['n' => (string)$s['loop']['times']]) . ': ',
                $s['kind'] === 'loop' => self::label($vocab, 'loop_while', ['c' => (string)$s['loop']['while']]) . ': ',
                $s['branch'] !== null && $s['branch']['on'] => self::label($vocab, 'yes') . ' (' . $s['branch']['if'] . '): ',
                $s['branch'] !== null => self::label($vocab, 'no') . ' (' . $s['branch']['if'] . '): ',
                default => '',
            };
            $by = match ($s['status']) {
                'act' => ' [' . self::label($vocab, 'by_act') . ']',
                'kernel' => ' [' . self::label($vocab, 'by_kernel', ['k' => (string)$s['kernel']]) . ']',
                default => '',
            };
            $lines[] = $s['id'] . '. ' . $tag . $s['text'] . $by;
        }
        foreach ($plan['questions'] as $q) $lines[] = '? ' . $q;
        return implode("\n", $lines);
    }

    /** @return array{shape: string, steps: list<array>, questions: list<string>, signals: int} */
    private static function result(string $shape, array $steps, array $questions, int $signals): array
    {
        return ['shape' => $shape, 'steps' => $steps, 'questions' => $questions, 'signals' => $signals];
    }

    /** Подпись из данных; {ключ} подставляется. */
    private static function label(array $vocab, string $key, array $vars = []): string
    {
        $t = $vocab['label'][$key] ?? $key;
        foreach ($vars as $k => $v) $t = str_replace('{' . $k . '}', $v, $t);
        return $t;
    }

    /** Регулярное выражение по ролям слов: длинные слова раньше коротких; */
    private static function alt(array $vocab, array $roles): string
    {
        $words = [];
        foreach ($roles as $r) foreach ($vocab['word'][$r] ?? [] as $w) $words[] = $w;
        usort($words, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        return implode('|', array_map(fn($w) => preg_quote($w, '/'), $words)) ?: '(?!)';
    }

    private static function roleOf(array $vocab, string $word): ?string
    {
        foreach ($vocab['word'] as $role => $words) if (in_array(mb_strtolower($word), $words, true)) return (string)$role;
        return null;
    }

    /** Срезать союз в конце шага («проверь и», «проверь а»). */
    private static function strip(string $part, array $vocab): string
    {
        $t = trim($part, " \t,.;:");
        foreach ($vocab['word']['conj'] ?? [] as $c) {
            if (preg_match('/^(.*)\s+' . preg_quote($c, '/') . '$/iu', $t, $m)) $t = trim($m[1], " \t,.;:");
        }
        return $t;
    }

    /** Логика условия: «или» — хотя бы одно, «и» — все. → [logic|null, части]. */
    private static function logic(string $cond, array $vocab): array
    {
        $or = self::alt($vocab, ['or']);
        if ($or !== '(?!)' && preg_match('/\s(?:' . $or . ')\s/iu', $cond)) {
            return ['or', array_map('trim', preg_split('/\s+(?:' . $or . ')\s+/iu', $cond) ?: [$cond])];
        }
        $conj = $vocab['word']['conj'] ?? [];
        if (preg_match('/\s(?:' . implode('|', array_map(fn($c) => preg_quote($c, '/'), $conj)) . ')\s/iu', $cond)) {
            return ['and', array_map('trim', preg_split('/\s+(?:' . implode('|', array_map(fn($c) => preg_quote($c, '/'), $conj)) . ')\s+/iu', $cond) ?: [$cond])];
        }
        return [null, [$cond]];
    }

    /** Фраза шага: первая буква заглавная, без хвостовых знаков. */
    private static function sentence(string $t): string
    {
        $t = trim($t, " \t,.;");
        return $t === '' ? '' : mb_strtoupper(mb_substr($t, 0, 1)) . mb_substr($t, 1);
    }
}
