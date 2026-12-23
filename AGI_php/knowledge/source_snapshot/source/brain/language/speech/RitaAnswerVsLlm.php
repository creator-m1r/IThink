<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaAnswerBlocks.php';

/**
 * Слепое сравнение богатого ответа с внешней языковой моделью (Rita/ai-engineer/36 §4; подорожка Ф9-L4, задача
 * f9-4-4). Судья оценивает ОДИН документ ответа по рубрике вопроса и не знает, чей он: подписи «Рита» и «модель»
 * расставляет только подсчёт пар. Ответы приходят готовыми документами rita-answer/1 (их собирает RitaAnswer из
 * результата мышления) либо простым текстом модели.
 *
 * Четыре мерила (порядок, вес и слова — данные rita_answer_vs_llm_rule и словарь lang.answer):
 *   правильность — все ожидаемые значения на месте и нет ошибочных (rubric ok / bad вопроса);
 *   полнота      — какая доля ожидаемых значений и пояснений покрыта (ok + extra);
 *   ясность      — длина предложений и доля повторов связного текста в границах данных;
 *   оформление   — какие из нужных видов блоков есть в документе (rubric evidence вопроса).
 *
 * Отложенный набор из ста вопросов и записанные ответы модели лежат в Rita/exam/answer-vs-llm.json. Здесь только
 * порядок сравнения: разбор рубрики, оценка документа, слепая пара и подсчёт пар. Русских слов в PHP нет: рубрика
 * и слова — данные, в коде лишь правила подсчёта.
 */
final class RitaAnswerVsLlm
{
    public const SCHEMA = 'rita-answer-vs-llm/1';
    /** Запасной набор мерил, если данные ещё не загружены. */
    private const FALLBACK_CRITERIA = ['correctness' => 1.0, 'completeness' => 1.0, 'clarity' => 1.0, 'formatting' => 1.0];

    private RitaAnswerBlocks $blocks;
    private ?array $crit = null;
    private string $critGen = '';

    public function __construct(private RitaMemory $mem)
    {
        $this->blocks = new RitaAnswerBlocks($mem);
    }

    /** Мерила в порядке реестра: имя → вес (таблица rita_answer_vs_llm_rule). */
    public function criteria(): array
    {
        $gen = $this->mem->tableGen('rita_answer_vs_llm_rule');
        if ($this->crit !== null && $this->critGen === $gen) return $this->crit;
        $out = [];
        try {
            foreach ($this->mem->rows('SELECT criterion, weight FROM rita_answer_vs_llm_rule ORDER BY n') as $r) {
                $c = (string)$r['criterion'];
                if ($c !== '') $out[$c] = (float)($r['weight'] ?? 1);
            }
        } catch (Throwable) {
            $out = [];
        }
        $this->critGen = $gen;
        return $this->crit = ($out !== [] ? $out : self::FALLBACK_CRITERIA);
    }

    /**
     * Оценить один документ ответа по рубрике вопроса. Документ — массив rita-answer/1 или строка текста.
     * → ['correctness'=>f, 'completeness'=>f, 'clarity'=>f, 'formatting'=>f, 'total'=>f, 'wrong'=>bool]
     */
    public function score(array $item, mixed $answer): array
    {
        $doc = $this->asDoc($answer);
        $surface = $this->surface($doc);
        $spoken = (string)($doc['text'] ?? $surface);

        $ok = $this->patterns($item['ok'] ?? []);
        $extra = $this->patterns($item['extra'] ?? []);
        $bad = $this->patterns($item['bad'] ?? []);

        $okHits = 0;
        foreach ($ok as $p) if ($this->hit($p, $surface)) $okHits++;
        $exHits = 0;
        foreach ($extra as $p) if ($this->hit($p, $surface)) $exHits++;

        $okTotal = count($ok);
        $base = $okTotal === 0 ? 1.0 : $okHits / $okTotal;
        $completeness = ($okTotal + count($extra)) === 0 ? 1.0 : ($okHits + $exHits) / ($okTotal + count($extra));

        $wrong = false;
        foreach ($bad as $p) if ($this->hit($p, $surface)) { $wrong = true; break; }
        $correctness = $wrong ? 0.0 : $base;

        $clarity = $this->clarity($spoken);
        $formatting = $this->formatting($item, $doc);

        $scores = ['correctness' => $correctness, 'completeness' => $completeness,
            'clarity' => $clarity, 'formatting' => $formatting];
        return $scores + ['total' => $this->total($scores), 'wrong' => $wrong];
    }

    /**
     * Слепая пара: судья видит два безымянных ответа и оценивает оба, не зная соответствия. Возвращает оценки по
     * слотам x и y; кто из них Рита — знает только вызывающий.
     * → ['x'=>score, 'y'=>score]
     */
    public function blindPair(array $item, mixed $x, mixed $y): array
    {
        return ['x' => $this->score($item, $x), 'y' => $this->score($item, $y)];
    }

    /**
     * Прогнать набор: items — вопросы с рубрикой; rita — ответы Риты по id (документ); llm — ответы модели по id
     * (строка или документ). Слот пары (кто первый) задаётся зерном и номером вопроса, чтобы порядок не выдавал
     * сторону. Возвращает протокол сравнения.
     */
    public function run(array $items, array $rita, array $llm, int $seed = 1): array
    {
        $crit = $this->criteria();
        $eps = $this->blocks->number('cmp_epsilon', 0.000001);
        $target = $this->blocks->number('cmp_target_share', 0.8);

        $sumR = $sumL = [];
        foreach (array_keys($crit) as $c) { $sumR[$c] = 0.0; $sumL[$c] = 0.0; }
        $notWorse = 0; $corrRita = 0; $corrLlm = 0; $corrTie = 0;
        $byKind = []; $cases = []; $count = 0;

        foreach ($items as $i => $item) {
            $id = (string)($item['id'] ?? $i);
            $ra = $this->asDoc($rita[$id] ?? []);
            $la = $this->asDoc($llm[$id] ?? ($item['llm'] ?? ''));
            // Слепой слот: чётность (зерно + номер) решает, кто в слоте x, а кто в y. Судья этого не видит.
            $flip = (($seed + $i) % 2) === 0;
            $pair = $this->blindPair($item, $flip ? $la : $ra, $flip ? $ra : $la);
            $rs = $flip ? $pair['y'] : $pair['x'];
            $ls = $flip ? $pair['x'] : $pair['y'];

            foreach (array_keys($crit) as $c) { $sumR[$c] += (float)$rs[$c]; $sumL[$c] += (float)$ls[$c]; }
            $nw = (float)$rs['total'] >= (float)$ls['total'] - $eps;
            if ($nw) $notWorse++;
            $cwin = (float)$rs['correctness'] > (float)$ls['correctness'] + $eps;
            $lwin = (float)$ls['correctness'] > (float)$rs['correctness'] + $eps;
            if ($cwin) $corrRita++; elseif ($lwin) $corrLlm++; else $corrTie++;

            $kind = (string)($item['kind'] ?? '');
            $byKind[$kind] ??= ['pairs' => 0, 'not_worse' => 0, 'rita' => 0.0, 'llm' => 0.0];
            $byKind[$kind]['pairs']++;
            $byKind[$kind]['not_worse'] += $nw ? 1 : 0;
            $byKind[$kind]['rita'] += (float)$rs['total'];
            $byKind[$kind]['llm'] += (float)$ls['total'];

            $cases[] = ['id' => $id, 'kind' => $kind, 'not_worse' => $nw, 'correct_win' => $cwin,
                'rita' => round((float)$rs['total'], 4), 'llm' => round((float)$ls['total'], 4),
                'rita_correct' => round((float)$rs['correctness'], 4), 'llm_correct' => round((float)$ls['correctness'], 4)];
            $count++;
        }

        $n = max(1, $count);
        $meanR = []; $meanL = [];
        foreach (array_keys($crit) as $c) { $meanR[$c] = round($sumR[$c] / $n, 4); $meanL[$c] = round($sumL[$c] / $n, 4); }
        $ritaMean = round(array_sum($meanR) / max(1, count($meanR)), 4);
        $llmMean = round(array_sum($meanL) / max(1, count($meanL)), 4);
        $share = round($notWorse / $n, 4);
        foreach ($byKind as $k => $v) {
            $byKind[$k]['rita'] = round($v['rita'] / max(1, $v['pairs']), 4);
            $byKind[$k]['llm'] = round($v['llm'] / max(1, $v['pairs']), 4);
            $byKind[$k]['share'] = round($v['not_worse'] / max(1, $v['pairs']), 4);
        }

        return [
            'schema' => self::SCHEMA,
            'judge' => $this->blocks->word('cmp_judge_name', 'rita-answer-vs-llm'),
            'blind' => true, 'seed' => $seed, 'pairs' => $count,
            'criteria' => array_keys($crit),
            'rita' => ['mean' => $ritaMean, 'by_criterion' => $meanR],
            'llm' => ['mean' => $llmMean, 'by_criterion' => $meanL],
            'not_worse' => $notWorse, 'not_worse_share' => $share,
            'correctness' => ['rita_wins' => $corrRita, 'llm_wins' => $corrLlm, 'ties' => $corrTie],
            'by_kind' => $byKind,
            'target' => ['not_worse_share' => $target, 'correctness_advantage' => true],
            'met' => ['not_worse' => $share >= $target,
                'correctness' => $corrRita > $corrLlm && $meanR['correctness'] > $meanL['correctness']],
            'failures' => array_values(array_map(static fn(array $c): string => (string)$c['id'],
                array_filter($cases, static fn(array $c): bool => !$c['not_worse']))),
            'cases' => $cases,
        ];
    }

    /** Привести ответ к документу: строка — один текстовый блок, массив rita-answer/1 — как есть. */
    public function asDoc(mixed $answer): array
    {
        if (is_array($answer)) {
            if (isset($answer['blocks']) && is_array($answer['blocks'])) return $answer;
            if (isset($answer['text'])) return ['schema' => 'rita-answer/1',
                'blocks' => [['kind' => 'text', 'md' => (string)$answer['text']]], 'text' => (string)$answer['text']];
            return ['schema' => 'rita-answer/1', 'blocks' => []];
        }
        $s = trim((string)$answer);
        return ['schema' => 'rita-answer/1', 'blocks' => $s === '' ? [] : [['kind' => 'text', 'md' => $s]], 'text' => $s];
    }

    /**
     * Видимая человеку часть документа: текст, список, таблица, график, формула, модель, код. Источники и свёрнутый
     * ход мысли в оценку содержания не входят — это служебные блоки.
     */
    public function surface(array $doc): string
    {
        $parts = [];
        foreach ((array)($doc['blocks'] ?? []) as $b) {
            if (!is_array($b)) continue;
            $kind = (string)($b['kind'] ?? '');
            switch ($kind) {
                case 'text': $parts[] = (string)($b['md'] ?? ''); break;
                case 'list': $parts[] = (string)($b['caption'] ?? ''); foreach ((array)($b['items'] ?? []) as $x) $parts[] = (string)$x; break;
                case 'table':
                    $parts[] = (string)($b['caption'] ?? '');
                    foreach ((array)($b['columns'] ?? []) as $x) $parts[] = (string)$x;
                    foreach ((array)($b['rows'] ?? []) as $row) foreach ((array)$row as $x) $parts[] = (string)$x;
                    break;
                case 'chart':
                    $parts[] = (string)($b['caption'] ?? '');
                    foreach ((array)($b['series'] ?? []) as $s) $parts[] = is_array($s) ? (string)($s['name'] ?? '') : (string)$s;
                    break;
                case 'formula': $parts[] = (string)($b['tex'] ?? ''); $parts[] = (string)($b['explain'] ?? ''); break;
                case 'model3d': $parts[] = (string)($b['caption'] ?? ''); $parts[] = (string)($b['rcl'] ?? ''); break;
                case 'code': $parts[] = (string)($b['text'] ?? ''); break;
            }
        }
        if ($parts === []) $parts[] = (string)($doc['text'] ?? '');
        return implode(' ', array_filter(array_map('trim', $parts), static fn(string $s): bool => $s !== ''));
    }

    /** Оформление: доля нужных видов блоков, которые есть в документе (rubric evidence). Нет требования — единица. */
    public function formatting(array $item, mixed $doc): float
    {
        $doc = $this->asDoc($doc);
        $need = $this->patterns($item['evidence'] ?? []);
        if ($need === []) return 1.0;
        $have = [];
        foreach ((array)($doc['blocks'] ?? []) as $b) if (is_array($b)) $have[(string)($b['kind'] ?? '')] = true;
        $hit = 0;
        foreach ($need as $k) if (isset($have[$k])) $hit++;
        return $hit / count($need);
    }

    /** Ясность связного текста: предложения, средняя длина, доля повторов — в границах данных. */
    public function clarity(string $text): float
    {
        $t = trim($text);
        if ($t === '') return 0.0;
        $sent = array_values(array_filter(preg_split('/[.!?…]+/u', $t), static fn(string $s): bool => trim($s) !== ''));
        $ns = max(1, count($sent));
        $words = array_values(array_filter(preg_split('/[^\p{L}\p{N}]+/u', $t), static fn(string $w): bool => $w !== ''));
        $nw = count($words);
        $avg = $nw / $ns;
        $uniq = [];
        foreach ($words as $w) $uniq[mb_strtolower($w)] = true;
        $rep = $nw > 0 ? 1.0 - (count($uniq) / $nw) : 0.0;

        $min = (int)$this->blocks->number('cmp_sent_min', 1);
        $lo = $this->blocks->number('cmp_avg_lo', 2);
        $hi = $this->blocks->number('cmp_avg_hi', 40);
        $repMax = $this->blocks->number('cmp_repeat_max', 0.7);

        $score = 1.0;
        if ($ns < $min) $score -= 0.5;
        if ($avg < $lo || $avg > $hi) $score -= 0.25;
        if ($rep > $repMax) $score -= 0.25;
        return max(0.0, min(1.0, $score));
    }

    /** Общая оценка документа: среднее мерил с их весами. */
    public function total(array $scores): float
    {
        $crit = $this->criteria();
        $sum = 0.0; $w = 0.0;
        foreach ($crit as $c => $weight) {
            if (!array_key_exists($c, $scores)) continue;
            $sum += (float)$scores[$c] * (float)$weight;
            $w += (float)$weight;
        }
        return $w > 0 ? $sum / $w : 0.0;
    }

    /** Проверка одного регулярного шаблона по тексту (шаблон — данные рубрики). */
    private function hit(string $pattern, string $text): bool
    {
        if ($pattern === '') return false;
        $r = @preg_match('/' . $pattern . '/iu', $text);
        return $r === 1;
    }

    /** @return list<string> */
    private function patterns(mixed $v): array
    {
        $out = [];
        foreach ((array)$v as $x) if (is_string($x) && $x !== '') $out[] = $x;
        return $out;
    }
}
