<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaHypothesis.php';

/**
 * Модуль надсмысла — метафизический разбор гипотез (слово владельца 05.11.2026, П-61; Rita/docs/68-HYPOTHESIS-MODULE.md,
 * раздел 10). Над модулем гипотез: у сложившейся связи находит, ПОЧЕМУ Рита так решила (причина — какие доводы и
 * какие конкретные цепочки сущностей их дали), что из неё СЛЕДУЕТ (виды наследуют связь, обратная связь), и даёт полное
 * алгоритмическое описание хода (шаги с числами), либо находит ошибочность и называет её причину кодом.
 *
 * Своя память: отдельная база (по умолчанию в памяти процесса), журнал rm_journal — только дописывается. Общую картину
 * мира и память модуля гипотез только читает (через RitaHypothesis), ничего не меняет.
 *
 * Вердикт: grounded — правило пути с уверенностью ≥ conf_ok, опорой ≥ support_ok, не меньше двух цепочек и согласие с
 * голосом основной системы; weak — изъянов нет, но и обоснования мало; suspect — есть изъян.
 * Изъяны (каждый проверен на мериле: у гипотез с ним доля верных ниже средней, E-45):
 *   low_conf      лучшее правило ниже conf_ok;
 *   single_chain  ровно одна конкретная цепочка;
 *   base_only     только голос основной системы, своих доводов нет;
 *   thin_margin   соседний вариант почти равен (выбор не обоснован различием).
 * Заметки (не изъяны — опровергнуто на мериле E-45): hub_path — цепочка через узел с огромным веером; generic_value —
 * значение самое общее («сделано из материала»). Гипотеза «связь через всё объясняет слабо» не подтвердилась.
 */
final class RitaMeta
{
    private PDO $own;
    private array $cfg = ['conf_ok' => 0.3, 'support_ok' => 3, 'hub_fan' => 120, 'generic_fan' => 150, 'margin' => 0.05];

    public function __construct(private RitaHypothesis $hyp, string $ownPath = ':memory:', array $cfg = [])
    {
        $this->cfg = array_merge($this->cfg, $cfg);
        $this->own = new PDO('sqlite:' . $ownPath);
        $this->own->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->own->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->own->exec('CREATE TABLE IF NOT EXISTS rm_journal (id INTEGER PRIMARY KEY, at TEXT, subj TEXT, rel TEXT, obj TEXT, verdict TEXT, flaws TEXT, cause TEXT, consequence TEXT, algorithm TEXT, outcome TEXT)');
    }

    public function own(): PDO { return $this->own; }

    /**
     * Разбор одной гипотезы $h (элемент propose) с альтернативами $alts (остальные варианты того же вопроса).
     * → {verdict, flaws, cause: [{kind, body, conf, support, chains}], consequence: {kinds, inverse}, algorithm: [шаги]}
     */
    public function analyze(int $sid, string $subj, string $rel, array $h, array $alts = []): array
    {
        $o = (string)$h['value'];
        $rules = $this->hyp->sessionRules($sid, $rel);
        $cause = []; $chainsAll = []; $hub = false; $bestConf = 0.0; $bestSup = 0;
        foreach ($h['evidence'] ?? [] as $e) {
            if (!preg_match('/^rule:(.+)=>/', (string)$e, $m)) continue;
            $body = $m[1];
            [$sup, $cnt, $conf] = $rules[$body] ?? [0, 0, 0.0];
            $ch = $this->hyp->chains($sid, $subj, $body, $o, 3);
            foreach ($ch as $c) {
                $chainsAll[implode('>', $c)] = true;
                for ($i = 2; $i < count($c) - 1; $i += 2) if ($this->hyp->sliceFan($sid, (string)$c[$i]) > $this->cfg['hub_fan']) $hub = true;
            }
            if ($conf > $bestConf) { $bestConf = $conf; $bestSup = $sup; }
            $cause[] = ['kind' => 'path_rule', 'body' => $body, 'conf' => $conf, 'support' => $sup, 'made' => $cnt, 'chains' => $ch];
        }
        $gens = array_keys(array_filter($h['origin'] ?? [], fn($v) => $v > 0));
        if (in_array('base', $gens, true)) $cause[] = ['kind' => 'base', 'score' => $h['origin']['base']];
        if (in_array('link', $gens, true)) $cause[] = ['kind' => 'link', 'score' => round((float)$h['origin']['link'], 3)];
        $own = array_values(array_intersect($gens, ['rule', 'link']));
        // Изъяны — только те, что на мериле предсказывают ошибку (E-45): hub_path и generic_value оказались НЕ изъянами
        // (у верных чаще среднего) — остаются заметками notes, не влияют на вердикт.
        $flaws = []; $notes = [];
        if ($hub) $notes[] = 'hub_path';
        if ($own !== [] && in_array('rule', $own, true) && $bestConf < $this->cfg['conf_ok']) $flaws[] = 'low_conf';
        if (count($chainsAll) === 1) $flaws[] = 'single_chain';
        if ($own === [] && in_array('base', $gens, true)) $flaws[] = 'base_only';
        if ($this->hyp->globalFan($o) > $this->cfg['generic_fan']) $notes[] = 'generic_value';
        $next = $alts[0]['score'] ?? null;
        if ($next !== null && (float)$h['score'] - (float)$next < $this->cfg['margin'] * max(1e-9, (float)$h['score'])) $flaws[] = 'thin_margin';
        $grounded = $bestConf >= $this->cfg['conf_ok'] && $bestSup >= $this->cfg['support_ok'] && count($chainsAll) >= 2 && in_array('base', $gens, true);
        $verdict = $flaws === [] && $grounded ? 'grounded' : ($flaws === [] ? 'weak' : 'suspect');
        $kinds = $this->hyp->kinds($subj, 50);
        $consequence = ['kinds' => count($kinds), 'kinds_sample' => array_slice($kinds, 0, 5), 'inverse' => $rel === 'has_part' ? "$o part_of $subj" : ($rel === 'part_of' ? "$o has_part $subj" : null)];
        $algorithm = [
            ['step' => 'copy', 'hops' => $this->hyp->cfg('hops'), 'max_nodes' => $this->hyp->cfg('max_nodes')],
            ['step' => 'mine_rules', 'head' => $rel, 'rules' => count($rules), 'min_support' => $this->hyp->cfg('min_support')],
            ['step' => 'apply', 'fired' => count($cause), 'chains' => count($chainsAll)],
            ['step' => 'fuse', 'score' => $h['score'], 'parts' => $h['origin'] ?? [], 'next_best' => $next],
            ['step' => 'check', 'state' => $h['state'] ?? '', 'checks' => $h['checks'] ?? []],
            ['step' => 'verdict', 'verdict' => $verdict, 'flaws' => $flaws],
        ];
        return ['verdict' => $verdict, 'flaws' => $flaws, 'notes' => $notes, 'cause' => $cause, 'consequence' => $consequence, 'algorithm' => $algorithm];
    }

    /** Журнал надсмысла: только INSERT; $outcome — итог, если известен (подтвердилось / нет). */
    public function journal(string $subj, string $rel, string $obj, array $a, string $outcome = ''): void
    {
        $j = fn($x) => json_encode($x, JSON_UNESCAPED_UNICODE);
        $this->own->prepare('INSERT INTO rm_journal (at, subj, rel, obj, verdict, flaws, cause, consequence, algorithm, outcome) VALUES (?,?,?,?,?,?,?,?,?,?)')
            ->execute([gmdate('c'), $subj, $rel, $obj, $a['verdict'], $j($a['flaws']), $j($a['cause']), $j($a['consequence']), $j($a['algorithm']), $outcome]);
    }

    /** Сводка: по вердикту и коду изъяна — сколько гипотез и доля подтвердившихся (outcome = hit). */
    public function summary(): array
    {
        $o = [];
        foreach ($this->own->query("SELECT verdict, COUNT(*) n, SUM(outcome = 'hit') h FROM rm_journal GROUP BY verdict")->fetchAll() as $r) $o['verdict'][$r['verdict']] = [(int)$r['n'], round((int)$r['h'] / max(1, (int)$r['n']), 3)];
        foreach ($this->own->query('SELECT flaws, outcome FROM rm_journal')->fetchAll() as $r) foreach (json_decode((string)$r['flaws'], true) ?: [] as $f) {
            $o['flaw'][$f][0] = ($o['flaw'][$f][0] ?? 0) + 1; $o['flaw'][$f][1] = ($o['flaw'][$f][1] ?? 0) + ($r['outcome'] === 'hit');
        }
        foreach ($o['flaw'] ?? [] as $f => [$n, $h]) $o['flaw'][$f] = [$n, round($h / max(1, $n), 3)];
        return $o;
    }
}
