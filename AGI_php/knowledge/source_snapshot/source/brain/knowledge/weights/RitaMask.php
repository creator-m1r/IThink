<?php
declare(strict_types=1);

/**
 * Предобучение «предскажи скрытую роль» (Rita/docs/51-ENTITY-MODEL.md, этап 10, D-273r) — аналог «предскажи следующий
 * токен»: из связи картины мира (кошка — has_part — ?) значение прячется, Рита восстанавливает его по остальному знанию:
 *   голос рода — значения той же связи у родов понятия (наследование), вес genus_vote;
 *   голоса похожих — значения той же связи у похожих понятий (RitaVector, без оси скрытой связи — не подсматривать),
 *     вес — сходство.
 * Мера — доля попаданий в первую и в первые три догадки на отложенных строках (holdout_mod по хешу адреса). Попадание —
 * подтверждение строкам, давшим верный голос; промах — вина строкам, давшим голос за неверное (RitaEvidence, источник mask).
 */
final class RitaMask
{
    private array $method;

    /** Сборка гипотез (RitaPredict, D-274r): если задана — догадки из неё (единая система), иначе род + похожие. */
    private ?RitaPredict $ensemble = null;

    public function useEnsemble(RitaPredict $p, array $rels): void { $p->load($rels); $this->ensemble = $p; }

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaVector $vector, private ?RitaEvidence $evidence = null)
    {
        $this->method = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'mask.method' AND version = 1"), 'dir', 'key_name');
    }

    /** Догадки о скрытом значении связи: [{value, score, from: [адреса голосов]}] по убыванию. */
    public function predict(string $subj, string $rel): array
    {
        if ($this->ensemble !== null)
            return array_map(fn($g) => ['value' => $g['value'], 'score' => $g['score'], 'from' => $g['why']], $this->ensemble->predict($subj, $rel));
        $votes = [];
        $add = function (string $v, float $w, string $addr) use (&$votes) { $votes[$v]['score'] = ($votes[$v]['score'] ?? 0) + $w; $votes[$v]['from'][] = $addr; };
        foreach ($this->world->genera($subj) as $g)
            foreach ($this->mem->rows('SELECT obj FROM rita_relation WHERE subj = ? AND rel = ?', [$g, $rel]) as $r)
                $add((string)$r['obj'], (float)($this->method['genus_vote'] ?? 1.0), "rita_relation:{$g}|{$rel}|{$r['obj']}");
        foreach ($this->vector->similar($subj, (int)($this->method['neighbours'] ?? 8), [$rel]) as $s)
            foreach ($this->mem->rows('SELECT obj FROM rita_relation WHERE subj = ? AND rel = ?', [$s['concept'], $rel]) as $r)
                $add((string)$r['obj'], (float)$s['sim'], "rita_relation:{$s['concept']}|{$rel}|{$r['obj']}");
        $out = [];
        foreach ($votes as $v => $x) if ($v !== $subj) $out[] = ['value' => $v, 'score' => round($x['score'], 4), 'from' => array_values(array_unique($x['from']))];
        usort($out, fn($a, $b) => [$b['score'], $a['value']] <=> [$a['score'], $b['value']]);
        return $out;
    }

    /**
     * Прогон на отложенных строках: для каждой строки (s, rel, o) — догадки без неё; попадание, если o среди первых трёх.
     * $limit — сколько задач (0 — все отложенные). → {tasks, hit1, hit3, sample}
     */
    public function run(int $limit = 300, bool $learn = true, string $part = 'holdout', bool $log = true): array
    {
        $rels = array_filter(explode(',', (string)($this->method['rels'] ?? 'has_part,used_for')));
        $mod = max(2, (int)($this->method['holdout_mod'] ?? 5));
        $in = implode(',', array_fill(0, count($rels), '?'));
        $rows = $this->mem->rows("SELECT subj, rel, obj FROM rita_relation WHERE rel IN ({$in}) AND subj LIKE 'obj:%' AND status IN ('kb', 'confirmed') ORDER BY subj, rel, obj", array_values($rels));
        // Отложенные строки — остаток 0, учебные (для обучения весов, этап 11) — остаток 1.
        $want = $part === 'train' ? 1 : 0;
        $tasks = array_values(array_filter($rows, fn($r) => crc32("{$r['subj']}|{$r['rel']}|{$r['obj']}") % $mod === $want));
        if ($limit > 0) $tasks = array_slice($tasks, 0, $limit);
        $h1 = 0; $h3 = 0; $sample = [];
        foreach ($tasks as $t) {
            // Скрыта вся связь rel понятия: догадка не опирается на соседние значения той же связи у самого понятия.
            $guess = $this->predict((string)$t['subj'], (string)$t['rel']);
            $rank = array_search((string)$t['obj'], array_column($guess, 'value'), true);
            if ($rank === 0) $h1++;
            if ($rank !== false && $rank < 3) $h3++;
            if ($learn && $this->evidence !== null) {
                $ref = "{$t['subj']}|{$t['rel']}|{$t['obj']}";
                foreach (array_slice($guess, 0, 3) as $k => $g) foreach ($g['from'] as $a)
                    $this->evidence->record($a, $g['value'] === $t['obj'] ? 1 : -1, 'mask', 'mask', $ref, 1 / max(1, count($g['from'])));
            }
            if (count($sample) < 12) $sample[] = ['task' => "{$t['subj']} {$t['rel']} ?", 'answer' => $t['obj'], 'guess' => array_column(array_slice($guess, 0, 3), 'value')];
        }
        $n = max(1, count($tasks));
        $res = ['tasks' => count($tasks), 'hit1' => round($h1 / $n, 4), 'hit3' => round($h3 / $n, 4), 'sample' => $sample];
        if ($log) $this->mem->exec('INSERT INTO rita_mask_run (at, rels, tasks, hit1, hit3, note) VALUES (?,?,?,?,?,?)',
            [gmdate('Y-m-d H:i:s'), implode(',', $rels), $res['tasks'], $res['hit1'], $res['hit3'], $learn ? 'с записью доказательств' : 'мера без записи']);
        return $res;
    }

    /**
     * Гипотезы по аналогии (этап 13): понятия, у которых связи rel нет, — лучшая догадка, если сумма голосов не меньше
     * hyp_score и голосов не меньше hyp_voters, записывается гипотезой с адресами голосов. → число новых гипотез
     */
    public function hypothesize(string $rel, int $limit = 200): int
    {
        $minScore = (float)($this->method['hyp_score'] ?? 1.5); $minVoters = (int)($this->method['hyp_voters'] ?? 2);
        $n = 0;
        $have = array_flip(array_column($this->mem->rows('SELECT DISTINCT subj FROM rita_relation WHERE rel = ?', [$rel]), 'subj'));
        foreach (array_column($this->mem->rows("SELECT id FROM rita_concept WHERE id LIKE 'obj:%' ORDER BY id"), 'id') as $c) {
            if (isset($have[$c]) || $n >= $limit) continue;
            $g = $this->predict((string)$c, $rel)[0] ?? null;
            if ($g === null || $g['score'] < $minScore || count($g['from']) < $minVoters) continue;
            if ($this->mem->value('SELECT 1 FROM rita_mask_hypothesis WHERE subj = ? AND rel = ? AND obj = ?', [$c, $rel, $g['value']]) !== null) continue;
            $this->mem->exec('INSERT INTO rita_mask_hypothesis (subj, rel, obj, score, voters, proof, status, why, at) VALUES (?,?,?,?,?,?,?,?,?)',
                [$c, $rel, $g['value'], $g['score'], count($g['from']), json_encode($g['from'], JSON_UNESCAPED_UNICODE), 'hypothesis', null, gmdate('Y-m-d H:i:s')]);
            $n++;
        }
        return $n;
    }
}
