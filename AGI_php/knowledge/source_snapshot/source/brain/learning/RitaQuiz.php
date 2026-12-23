<?php
declare(strict_types=1);

/**
 * Тест с вариантами ответа (D-177m): учитель спрашивает о том, чего в картине мира Риты нет; Рита не знает ответа и
 * рассуждает — оценивает каждый вариант по тому, что знает, и выбирает. Доводы варианта:
 *   связь — понятие варианта связано с понятием вопроса (4; с его родом — 2), вид вопроса («какое животное…») — 3;
 *   назначение и роли (RitaPurpose) — 2, мотив или сила (RitaMotive) — 2;
 *   сходство строения с понятием вопроса (RitaArch) — до 2: перенос знания с похожего;
 *   суть — основы слов вопроса в сути варианта, до 1,5;
 *   противоречие — род варианта несовместим (disjoint) с родом, который требует вопрос, — −5.
 * Незнакомый вариант (нет в картине мира) — без доводов, 0: Рита выбирает его, только если у известных доводов нет.
 */
final class RitaQuiz
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word, private RitaSentence $parser) {}

    /** Понятия текста (имена с признаками и без). */
    public function concepts(string $text): array
    {
        $out = [];
        foreach (preg_split('/(?<=[.!?])\s+/u', $text) as $s) foreach ($this->parser->understand((new RitaPerceive())->units($s))['nps'] as $n) {
            if (!is_string($n['head'] ?? null) || !in_array($n['kind'], ['word', 'unknown'], true)) continue;
            $mods = array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, $n['mods'] ?? [])));
            $c = $this->world->findByName((string)$n['head'], $mods) ?? $this->world->findByName((string)$n['head'], []);
            $out[] = ['head' => (string)$n['head'], 'mods' => $mods, 'id' => $c];
        }
        return $out;
    }

    /**
     * Ответ Риты: оценка вариантов и выбор. → {choice, scores: [[option, id, score, why]], confidence, unknown: [...]}
     * unknown — понятия вопроса, которых нет в картине мира (то, о чём Рита догадывается).
     */
    public function answer(string $question, array $options): array
    {
        $qc = $this->concepts($question);
        $known = array_values(array_filter(array_column($qc, 'id')));
        $unknown = array_values(array_map(fn($x) => trim(implode(' ', $x['mods']) . ' ' . $x['head']), array_filter($qc, fn($x) => $x['id'] === null && $this->learnable($x['head']))));
        $stems = [];
        foreach ($this->parser->understand((new RitaPerceive())->units($question))['readings'] as $r) if (is_string($r['lemma'] ?? null) && mb_strlen($r['lemma']) > 3) $stems[] = mb_substr($r['lemma'], 0, 4);
        // Связь, о которой спрашивают, — по глаголу вопроса: «питается» — eats, «живёт» — lives_in…
        $verbRel = ['питаться' => 'eats', 'есть' => 'eats', 'жить' => 'lives_in', 'обитать' => 'lives_in', 'расти' => 'lives_in', 'работать' => 'works_in',
            'состоять' => 'made_from', 'делать' => 'made_of', 'изготавливать' => 'made_of', 'изготовлять' => 'made_of', 'производить' => 'made_of', 'шить' => 'made_of', 'ткать' => 'made_from', 'использовать' => 'used_for', 'уметь' => 'can', 'входить' => 'part_of'];
        $askRel = null;
        foreach ($this->parser->understand((new RitaPerceive())->units($question))['verbs'] as $v) if (isset($verbRel[$v['lemma']])) { $askRel = $verbRel[$v['lemma']]; break; }
        // Категория ответа («какое животное…») — понятие вопроса, видом которого является хоть один вариант; предмет
        // связи («эвкалипт») — остальные понятия вопроса. Исключение сверяет поле варианта только с предметом.
        $optIds = array_values(array_filter(array_map(fn($o) => $this->concepts((string)$o)[0]['id'] ?? null, $options)));
        $category = array_values(array_filter($known, fn($k) => array_filter($optIds, fn($o) => $o !== $k && $this->world->isa($o, $k)) !== []));
        $objects = array_values(array_diff($known, $category));
        $arch = new RitaArch($this->mem, $this->world);
        $motive = new RitaMotive($this->mem, $this->world);
        $scores = []; $evidence = [];
        foreach ($options as $i => $opt) {
            $oc = $this->concepts((string)$opt);
            $id = $oc[0]['id'] ?? null;
            $score = 0.0; $why = [];
            if ($id !== null) {
                foreach ($known as $k) {
                    if ($k === $id) continue;
                    if ($this->world->isa($id, $k)) { $score += 3; $why[] = 'вид: ' . $this->head($k); }
                    // Связь с понятием вопроса: is_a уже учтён видом; если вопрос спрашивает о виде связи (askRel),
                    // в полную силу — только она, прочие связи — слабый довод (знакомство, а не ответ).
                    foreach ($this->mem->rows("SELECT rel, obj FROM rita_relation WHERE rel <> 'is_a' AND ((subj = ? AND obj = ?) OR (subj = ? AND obj = ?))", [$id, $k, $k, $id]) as $r) {
                        $full = $askRel === null || $r['rel'] === $askRel;
                        $score += $full ? 4 : 1; $why[] = ($full ? 'связь ' : 'слабая связь ') . "{$r['rel']}: " . $this->head($k);
                        if ($full && !in_array($k, $category, true)) $evidence[$i] = true;
                    }
                    if (($g = $this->world->genus($k)) !== null && $this->mem->value("SELECT 1 FROM rita_relation WHERE subj = ? AND obj = ? AND rel <> 'is_a'", [$id, $g])) { $score += 2; $why[] = 'связь с родом: ' . $this->head($g); }
                    // Противоречие: вопрос требует род k, а род варианта с ним несовместим.
                    if ($this->disjoint($id, $k)) { $score -= 5; $why[] = 'несовместимо с: ' . $this->head($k); }
                    $s = $arch->similarity($arch->signature($id), $arch->signature($k), 'structure');
                    if ($s !== null && $s > 0.3) { $score += 2 * $s; $why[] = 'похоже строением на «' . $this->head($k) . '»'; }
                }
                foreach ($this->world->purposeOf($id) as $roles) foreach ($roles as [$v]) if ($v !== null)
                    foreach ($stems as $st) if (str_contains(mb_strtolower((string)$v), $st)) { $score += 2; $why[] = "назначение: {$v}"; break 2; }
                if (($d = $motive->known($id)) !== null) foreach ($stems as $st) if (str_contains(mb_strtolower($d['cause'] . ' ' . $d['why']), $st)) { $score += 2; $why[] = "мотив: {$d['cause']}"; break; }
                $ess = mb_strtolower(implode(' ', array_column($this->mem->rows("SELECT note_ru FROM rita_essence WHERE concept = ? LIMIT 6", [$id]), 'note_ru')));
                $e = 0.0;
                foreach (array_unique($stems) as $st) if (str_contains($ess, $st)) { $e += 0.5; }
                if ($e > 0) { $score += min(1.5, $e); $why[] = 'суть: совпадают слова вопроса'; }
                // Исключение: поле, о котором спрашивают, у варианта известно — и понятия вопроса там нет
                // («знаю, чем питается волк — зайцами и оленями, не эвкалиптом»).
                if ($askRel !== null) {
                    $vals = array_column($this->world->relations($id, $askRel), 'obj');
                    $hit = array_filter($vals, fn($v) => in_array($v, $objects, true) || array_filter($objects, fn($k) => $this->world->isa((string)$v, $k)) !== []);
                    if ($vals !== [] && $hit === []) { $score -= 2; $why[] = 'знаю его «' . $askRel . '»: ' . implode(', ', array_map(fn($v) => $this->head((string)$v), array_slice($vals, 0, 3))) . ' — не то'; }
                    elseif ($hit !== []) { $score += 4; $evidence[$i] = true; $why[] = 'знаю: ' . $askRel . ' — ' . $this->head((string)reset($hit)); }
                }
            } else {
                $score += 1; $why[] = 'вариант мне незнаком — ответ может быть новым для меня';
                if ($category !== []) { $score += 2; $why[] = 'может подходить по роду: ' . $this->head($category[0]); }
            }
            $scores[] = ['option' => (string)$opt, 'n' => $i + 1, 'id' => $id, 'score' => round($score, 2), 'why' => array_values(array_unique($why))];
        }
        $sorted = $scores;
        usort($sorted, fn($a, $b) => $b['score'] <=> $a['score']);
        $best = $sorted[0];
        $gap = $best['score'] - ($sorted[1]['score'] ?? 0);
        // «Уверенно» — только с доводом о самом предмете вопроса (нужная связь с ним), а не по одному роду и сходству.
        $conf = $best['score'] <= 0 ? 'догадка' : ($gap >= 2 && !empty($evidence[$best['n'] - 1]) ? 'уверенно' : 'предположение');
        return ['choice' => $best['n'], 'scores' => $scores, 'confidence' => $conf, 'unknown' => $unknown, 'known' => $known];
    }

    /**
     * Годится ли незнакомое слово в понятие: прилагательное или причастие, ставшее на место имени («изученное»,
     * «полученные»), — не сущность, его не заводят. Есть разбор существительным — годится; иначе прилагательное
     * по словарю или по окончанию — нет.
     */
    public function learnable(string $head): bool
    {
        $an = $this->word->analyze($head);
        if (array_filter($an, fn($a) => strtolower((string)($a['pos'] ?? '')) === 'noun') !== []) return true;
        if (array_filter($an, fn($a) => in_array(strtolower((string)($a['pos'] ?? '')), ['adj', 'adjf', 'prtf', 'participle'], true)) !== []) return false;
        // …и возвратные глаголы, причастия на -ся, деепричастия («вращающихся», «формируя»).
        return !preg_match('/(ый|ий|ой|ая|яя|ое|ее|ые|ие|ого|его|ому|ему|ым|им|ых|их|ую|юю|ыми|ими|ся|сь|уя|юя)$/u', mb_strtolower($head));
    }

    private function disjoint(string $a, string $b): bool
    {
        foreach ($this->mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'disjoint'") as $d)
            foreach ([[$d['subj'], $d['obj']], [$d['obj'], $d['subj']]] as [$x, $y]) if ($this->world->isa($a, (string)$x) && $this->world->isa($b, (string)$y)) return true;
        return false;
    }

    private function head(string $id): string { return (string)($this->world->concept($id)['head'] ?? $id); }
}
