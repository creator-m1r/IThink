<?php
declare(strict_types=1);

/**
 * Разговорная память (Rita/docs/71-OWN-CONVERSATION.md): сказанное собеседником как связи «кто — что — о чём» с отрицанием,
 * чей предмет и какой исходный оборот. Живёт в рабочей памяти разговора и в картину мира не идёт (L-116): факт от
 * незнакомца — это его слова, а не знание. «Он» и «это» указывают на последнюю тему разговора.
 *
 *   tell(act, sit, graph) → graph   — добавить утверждение
 *   about(topic, graph)   → связи о теме
 *   resolve(act, graph)   → тема с учётом ссылки
 */
final class RitaTalkGraph
{
    public function __construct(private RitaMemory $mem) {}

    private function list(string $tbl): array
    {
        return array_column($this->mem->rows('SELECT key_name FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]), 'key_name');
    }

    private static function norm(string $s): string { return mb_strtolower(trim($s)); }

    /** Подлежащее утверждения: первое существительное в роли подлежащего; местоимение — последняя тема. */
    private function subject(array $sit, array $graph): ?array
    {
        $pron = $this->list('rsense.pronoun');
        foreach ($sit['nps'] as $n) {
            if (($n['role'] ?? '') !== 'subj') continue;
            $head = self::norm((string)($n['head'] ?? ''));
            if ($head === '' || str_starts_with((string)($n['concept'] ?? ''), 'ptr:')) continue;
            if (in_array($head, $pron, true)) return isset($graph['last']) ? ['head' => (string)$graph['last'], 'said' => $head] : null;
            return ['head' => $head, 'said' => null];
        }
        foreach ($sit['readings'] as $r) if (in_array(self::norm((string)($r['word'] ?? '')), $pron, true)) return isset($graph['last']) ? ['head' => (string)$graph['last'], 'said' => self::norm((string)$r['word'])] : null;
        return null;
    }

    public function tell(array $act, array $sit, array $graph): array
    {
        $s = $this->subject($sit, $graph);
        if ($s === null) return $graph;
        $clause = rtrim($act['text'], " .!…");
        // Оборот хранится с подставленным именем: «Он был рыжий» → «кот был рыжий».
        if ($s['said'] !== null) $clause = (string)preg_replace('/(?<!\p{L})' . preg_quote($s['said'], '/') . '(?!\p{L})/iu', $s['head'], $clause, 1);
        $graph['facts'][] = ['s' => $s['head'], 'verb' => $act['verb'] !== null ? (string)$act['verb'] : null, 'verbs' => array_values((array)($act['verbs'] ?? [])), 'neg' => (bool)$act['neg'], 'clause' => $clause, 'words' => self::stems($clause)];
        $graph['last'] = $s['head'];
        return $graph;
    }

    /** «Если X, то Y»: условие и следствие как правило разговора. */
    public function addRule(string $text, string $pattern, array $graph): array
    {
        if (preg_match('~' . $pattern . '~iu', rtrim($text, " .!…"), $m)) $graph['rules'][] = ['if' => trim($m[1]), 'then' => trim($m[2]), 'stems' => self::stems($m[1])];
        return $graph;
    }

    /**
     * Применить правила к реплике. Условие подходит, если в реплике есть две трети его основ или названо определённое
     * человеком слово из условия; слово считается названным и тогда, когда описано своим определением («не откручивается»).
     * @param array<string, string> $words определения человека
     * @return array{rule: array, via: ?string}|null
     */
    public function apply(string $text, array $graph, array $words): ?array
    {
        $q = self::stems($text);
        $named = [];
        foreach ($words as $w => $d) {
            // Use the same stemmer for the definition name and rule clauses. A raw four-character
            // prefix makes inflected names disagree: "глухарь" becomes "глуха", while the rule
            // clause contains the stem "глух".
            $ws = self::stems((string)$w)[0] ?? '';
            if ($ws !== '' && (in_array($ws, $q, true) || count(array_intersect($q, self::stems((string)$d))) >= 2)) $named[$ws] = (string)$w;
        }
        foreach (array_reverse($graph['rules'] ?? []) as $r) {
            foreach ($named as $ws => $w) if (in_array($ws, $r['stems'], true)) return ['rule' => $r, 'via' => in_array($ws, $q, true) ? null : $w];
            if ($r['stems'] !== [] && count(array_intersect($q, $r['stems'])) / count($r['stems']) >= 2 / 3) return ['rule' => $r, 'via' => null];
        }
        return null;
    }

    /** Основы слов для поиска по сказанному. */
    public static function stems(string $s): array
    {
        $out = [];
        foreach (preg_split('/[^\p{L}]+/u', mb_strtolower($s), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $w) if (mb_strlen($w) >= 3) $out[] = mb_substr($w, 0, 4);
        return array_values(array_unique($out));
    }

    /** Тема намерения: названная или, если её нет или это ссылка, последняя тема разговора. */
    public function topic(array $act, array $graph): ?string
    {
        $t = $act['topic'] !== null ? self::norm((string)$act['topic']) : null;
        if ($t !== null && !in_array($t, $this->list('rsense.pronoun'), true)) return $t;
        return isset($graph['last']) ? (string)$graph['last'] : null;
    }

    /** @return list<array> связи о теме, новые первыми */
    public function about(?string $topic, array $graph): array
    {
        if ($topic === null) return [];
        return array_reverse(array_values(array_filter($graph['facts'] ?? [], fn($f) => $f['s'] === $topic)));
    }

    /** Ось свойства по слову вопроса: «какого цвета» → obj:color (таблица групп rita_axis_group). */
    public function askedAxis(array $sit): ?string
    {
        foreach ($sit['nps'] as $n) {
            $v = $this->mem->value('SELECT axis FROM rita_axis_group WHERE word = ?', [self::norm((string)($n['head'] ?? ''))]);
            if (is_string($v)) return $v;
        }
        return null;
    }

    /** Признак нужной оси в сказанном: «рыжий» при оси цвета. */
    public function propOf(RitaWord $word, string $clause, string $axis): ?string
    {
        foreach (preg_split('/[^\p{L}-]+/u', mb_strtolower($clause), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $w)
            foreach ($word->analyze($w) as $a) if (($a['pos'] ?? '') === 'ADJ' && $this->mem->value('SELECT 1 FROM rita_adj_axis WHERE lemma = ? AND axis = ?', [(string)$a['lemma'], $axis])) return (string)$a['lemma'];
        return null;
    }

    /** Сказанное о теме, ближе всего к словам вопроса. */
    public function nearest(array $act, array $graph): ?array
    {
        $q = self::stems((string)$act['text']);
        $best = null; $score = 0;
        foreach ($this->about($this->topic($act, $graph), $graph) as $f) {
            $n = count(array_intersect($q, $f['words']));
            if ($n > $score) { $score = $n; $best = $f; }
        }
        return $best ?? ($this->about($this->topic($act, $graph), $graph)[0] ?? null);
    }
}
