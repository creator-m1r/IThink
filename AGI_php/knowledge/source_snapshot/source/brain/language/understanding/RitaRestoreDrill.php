<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaRestore.php';

/**
 * Упражнения восстановления (Rita/docs/46-RESTORE.md, D-265m): Рита сама портит свои предложения — прячет одно–три слова
 * в середине, отрезает начало или конец, делает опечатку, заменяет слово абракадаброй — и учится их восстанавливать.
 * Здесь же — её правила выставления весов по ситуациям (learn): веса не задаются человеком, их выбирает Рита по исходу
 * упражнений.
 *
 * Правила обучения весов (W1–W6):
 *   W1  учиться на одном, мерить на другом — упражнения не из корпуса, по которому угадывают (иначе угадывание — память);
 *   W2  ситуация — своя мера: веса подбираются для каждого вида места и окружения, в которых упражнений достаточно (≥ 12),
 *       остальные ситуации берут общие веса;
 *   W3  сдвиг веса — по одному признаку за раз (умножить на ½, ¾, 4⁄3, 2, 4 или обнулить), остаётся лучший;
 *   W4  не хуже, чем было — сдвиг остаётся, только если угаданных строго больше на половине подбора, а на половине
 *       подтверждения не меньше; веса ситуации, не лучшие общих на подтверждении, не записываются;
 *   W5  мера — лучший вариант совпал (1) или в тройке (0,3); при равных оценках место — не в пользу ответа (иначе
 *       обнуление весов, при котором все кандидаты равны, выглядело бы угадыванием);
 *   W6  своё — с меткой: выученные веса пишутся уровнем «Рита» (rita, источник self:restore) с числом упражнений и мерой
 *       до и после; веса автора и агента не трогаются и при решении главнее (RitaRestore::w).
 */
final class RitaRestoreDrill
{
    public const MODES = ['mid1', 'mid2', 'mid3', 'start', 'end', 'typo', 'abra'];

    public function __construct(private RitaMemory $mem, private RitaWord $word, private string $root) {}

    /** Предложения источников, выбранных $pick(путь): 6–14 слов, без чисел и латиницы. */
    public function sentences(callable $pick): array
    {
        $out = [];
        foreach (RitaRestoreCorpus::sources($this->root, null) as [$rel, $text]) if ($pick($rel))
            foreach (RitaRestoreCorpus::sentences($text) as $s) {
                $ws = RitaRestoreCorpus::words($s);
                if (count($ws) >= 6 && count($ws) <= 14 && !in_array('<n>', $ws, true) && !preg_match('/[A-Za-z]/', $s)) $out[] = $ws;
            }
        return $out;
    }

    /** Предложения из связей картины мира по образцам; $parity — чётность crc32 имени (0 — упражнения, 1 — замер). */
    public function worldSentences(int $parity): array
    {
        $tpl = ['eats' => ['ест', 'acc'], 'lives_in' => ['живёт в', 'prep'], 'made_of' => ['делают из', 'gen'], 'works_in' => ['работает в', 'prep']];
        $out = [];
        foreach ($tpl as $rel => [$verb, $case]) foreach ($this->mem->rows("SELECT a.head s, b.head o FROM rita_relation r JOIN rita_concept a ON a.id = r.subj JOIN rita_concept b ON b.id = r.obj
                WHERE r.rel = ? AND a.mods = '' AND b.mods = '' AND a.tail = '' AND b.tail = '' AND a.id LIKE 'obj:%' AND b.id LIKE 'obj:%' ORDER BY r.subj, r.n", [$rel]) as $r) {
            if (crc32((string)$r['s']) % 2 !== $parity) continue;
            $o = $this->word->inflect((string)$r['o'], "{$case}_sg");
            if ($o === null || $this->word->analyze((string)$r['s']) === []) continue;
            $out[] = [...RitaRestoreCorpus::words($r['s'] . ' ' . $verb), RitaWord::norm($o)];
        }
        return $out;
    }

    /** Испортить предложение: [вход, ответ (слова)] или null. */
    public function damage(array $ws, string $mode): ?array
    {
        $n = count($ws);
        $content = array_values(array_filter(range(0, $n - 1), fn($i) => mb_strlen($ws[$i]) >= 5));
        switch ($mode) {
            case 'mid1': case 'mid2': case 'mid3':
                $k = (int)substr($mode, 3);
                if ($n < $k + 3) return null;
                $i = mt_rand(1, $n - $k - 1);
                return [implode(' ', array_slice($ws, 0, $i)) . ' … ' . implode(' ', array_slice($ws, $i + $k)) . '.', array_slice($ws, $i, $k)];
            case 'start': $k = mt_rand(1, 2); return ['… ' . implode(' ', array_slice($ws, $k)) . '.', array_slice($ws, 0, $k)];
            case 'end': $k = mt_rand(1, 2); return [implode(' ', array_slice($ws, 0, $n - $k)) . ' …', array_slice($ws, $n - $k)];
            case 'wend': return [implode(' ', array_slice($ws, 0, -1)) . ' _.', [end($ws)]];
            case 'typo': case 'abra':
                if ($content === []) return null;
                $i = $content[mt_rand(0, count($content) - 1)];
                $ch = mb_str_split($ws[$i]);
                if ($mode === 'abra') { $ab = mb_str_split('бвгджзклмнпрстфхцчшщ'); $ch = array_map(fn() => $ab[mt_rand(0, count($ab) - 1)], $ch); }
                else for ($e = 0, $ne = mt_rand(1, 2); $e < $ne; $e++) {
                    $p = mt_rand(1, count($ch) - 2);
                    $op = mt_rand(0, 2);
                    if ($op === 0) [$ch[$p], $ch[$p + 1]] = [$ch[$p + 1], $ch[$p]];
                    elseif ($op === 1) array_splice($ch, $p, 1);
                    else $ch[$p] = mb_str_split('аеиоуыкнгшзхфвпрлдж')[mt_rand(0, 18)];
                }
                $x = $ws; $x[$i] = implode('', $ch);
                return [implode(' ', $x) . '.', [$ws[$i]]];
        }
        return null;
    }

    /**
     * Задания: [{set, mode, in, gold}]. $sets — ['held' => предложения, 'world' => предложения]; у образцов картины мира
     * виды — «нет последнего слова» (wend) и опечатка.
     */
    public function cases(array $sets, array $modes, int $n, int $seed): array
    {
        mt_srand($seed);
        $out = [];
        foreach ($sets as $set => $sents) {
            shuffle($sents);
            foreach ($set === 'world' ? ['wend', 'typo'] : $modes as $mode) {
                $k = 0;
                foreach ($sents as $ws) {
                    if ($k >= $n) break;
                    if (($d = $this->damage($ws, $mode)) === null || $d[1] === []) continue;
                    $out[] = ['set' => $set, 'mode' => $mode, 'in' => $d[0], 'gold' => $d[1]]; $k++;
                }
            }
        }
        return $out;
    }

    /** Решить задания с признаками кандидатов (для подбора весов): + situation, cands [{words, f}], gold_at. */
    public function solve(RitaRestore $R, array $cases): array
    {
        foreach ($cases as &$c) {
            $r = $R->restore($c['in'], ['max' => 60, 'features' => true]);
            $s = $r['slots'][0] ?? null;
            $c['situation'] = $s['situation'] ?? '*';
            $c['cands'] = array_map(fn($x) => ['words' => RitaRestoreCorpus::words($x['text']), 'f' => $x['f']], $s['candidates'] ?? []);
            $c['gold_at'] = -1;
            foreach ($c['cands'] as $i => $x) if ($x['words'] === $c['gold']) { $c['gold_at'] = $i; break; }
        }
        return $cases;
    }

    /** W5: мера заданий при весах $wt (признак → вес): [доля верных первыми, доля в тройке, мера]. */
    public static function measure(array $cases, array $wt): array
    {
        $top1 = 0; $top3 = 0; $marg = 0.0;
        foreach ($cases as $c) {
            if ($c['cands'] === []) continue;
            $sc = array_map(fn($x) => array_sum(array_map(fn($k) => ($wt[$k] ?? 0) * ($x['f'][$k] ?? 0), RitaRestore::FEATURES)), $c['cands']);
            $gold = $c['gold_at'] >= 0 ? $sc[$c['gold_at']] : null;
            // Равенство — не в пользу ответа: иначе «обнулить все веса» выглядело бы угадыванием (все кандидаты равны).
            $rank = $gold === null ? 99 : count(array_filter($sc, fn($v) => $v >= $gold - 1e-9)) - 1;
            if ($rank === 0) $top1++;
            if ($rank < 3) $top3++;
            if ($gold !== null) { $o = $sc; unset($o[$c['gold_at']]); $marg += max(-3, min(3, $gold - ($o === [] ? $gold : max($o)))); }
        }
        $n = max(1, count($cases));
        return [$top1 / $n, $top3 / $n, ($top1 + 0.3 * $top3) / $n];
    }

    /**
     * W2–W4: подобрать веса. $cases — решённые задания (solve); $base — общие веса. → [ситуация → {cases, before, after,
     * weights}] для ситуаций, где сдвиг выдержал подтверждение; «*» — общие веса по всем заданиям.
     */
    public function learn(array $cases, array $base, int $min = 12): array
    {
        $groups = ['*' => $cases];
        foreach ($cases as $c) $groups[$c['situation']][] = $c;
        $out = [];
        foreach ($groups as $sit => $g) {
            if (count($g) < $min) continue;
            // W1 внутри ситуации: чётные задания — подбор, нечётные — подтверждение.
            $fit = []; $check = [];
            foreach (array_values($g) as $i => $c) { if ($i % 2 === 0) $fit[] = $c; else $check[] = $c; }
            $start = $sit === '*' ? $base : ($out['*']['weights'] ?? $base);
            $wt = $start;
            $best = self::measure($fit, $wt)[2];
            for ($round = 0; $round < 4; $round++) {
                $moved = false;
                foreach (RitaRestore::FEATURES as $k) {
                    $cur = $wt[$k] ?? 0.0;
                    foreach ([0.0, 0.25, 0.5, 0.75, 4 / 3, 2.0, 4.0] as $mul) {
                        $try = $wt; $try[$k] = $cur == 0.0 ? ($mul == 0.0 ? 0.0 : $mul) : round($cur * $mul, 4);
                        $m = self::measure($fit, $try)[2];
                        if ($m > $best + 1e-6) { $best = $m; $wt = $try; $moved = true; }
                    }
                }
                if (!$moved) break;
            }
            $before = self::measure($check, $start); $after = self::measure($check, $wt);
            // W4: на подтверждении — не хуже по мере; иначе остаются прежние веса.
            if ($after[2] <= $before[2] + 1e-9) $wt = $start;   // W4: не лучше на подтверждении — не своё правило, а случай
            $after = self::measure($check, $wt);
            $out[$sit] = ['cases' => count($g), 'recall' => round(count(array_filter($g, fn($c) => $c['gold_at'] >= 0)) / count($g), 3),
                'before' => ['top1' => round($before[0], 3), 'top3' => round($before[1], 3)], 'after' => ['top1' => round($after[0], 3), 'top3' => round($after[1], 3)],
                'weights' => $wt, 'kept' => $wt !== $start];
        }
        return $out;
    }

    /** W6: записать выученные веса в память (источник self:restore); веса базы знаний не трогаются. */
    public function save(array $learned): int
    {
        $n = 0;
        foreach ($learned as $sit => $l) {
            if (!$l['kept']) continue;
            $sit = $sit === '*' ? 'all' : $sit;   // общие выученные — ситуация all; веса базы знаний «*» не переписываются
            $note = "упражнений {$l['cases']}; верно первым {$l['before']['top1']} → {$l['after']['top1']}";
            foreach ($l['weights'] as $k => $v) {
                if (!in_array($k, RitaRestore::FEATURES, true)) continue;
                $this->mem->exec("REPLACE INTO rita_restore_weights (situation, name, tier, value, source, note) VALUES (?, ?, 'rita', ?, 'self:restore', ?)", [$sit, $k, (float)$v, $note]);
                $n++;
            }
        }
        $this->mem->touch();
        return $n;
    }
}
