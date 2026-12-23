<?php
declare(strict_types=1);

require_once __DIR__ . '/../world/RitaLearned.php';

/**
 * История догадок (Rita/docs/57-ENTITY-TRANSFORMER.md, Т4, D-290r): откуда у Риты каждое значение.
 *   propose  — для сущностей без связи rel лучшая догадка сборки гипотез (внимание, правила, вектор…) пишется гипотезой
 *              (rita_mask_hypothesis) с путём (какая гипотеза, через какую связь и соседа) и уверенностью: согласны ли
 *              интуиция (внимание) и обоснование (правила путей) — метапознание E-15;
 *   laws     — проверка законами (rita_rel_law — константы мира: следствия из определений, области значений): подтверждено,
 *              опровергнуто или ни то ни другое; запрещённая законом догадка — ошибка предсказания, берётся следующая;
 *   verdict  — мнение источника (человек, Luna, проба): событие RitaEvidence, в историю; опровержение — ошибка предсказания
 *              (L-20). Подтверждением мнение не считается (слово владельца);
 *   ready    — подтверждённое законом ждёт супервизора: закон готовит к переносу, но не переносит (П-246, L-150);
 *   accept   — перенос супервизором (RitaSelf::approve): rita_relation, источник «guess», статус confirmed;
 *   history  — кто предложил, через что, кто и когда подтвердил или опроверг, вес и статус сейчас.
 * Своё не подтверждает себя: предложение — источник guess:<гипотеза>, подтверждает только другой источник.
 */
final class RitaGuess
{
    public function __construct(private RitaMemory $mem, private RitaPredict $predict, private RitaEvidence $ev) {}

    public static function addr(string $s, string $rel, string $v): string { return "rita_relation:{$s}|{$rel}|{$v}"; }

    /**
     * Дедукция по законам (прежде догадки): закон-следствие (entail) выводит значения наверняка — «y — часть x ⇒ у x есть
     * часть y» заполняет обратные связи (L-43). Пишется гипотезой со статусом ok и событием law:… → число новых
     */
    public function deduce(string $rel, int $limit = 1000): int
    {
        $n = 0;
        foreach ($this->mem->rows("SELECT id, k FROM rita_rel_law WHERE rel = ? AND kind = 'entail'", [$rel]) as $l) {
            [$b, $dir] = explode('.', (string)$l['k']);
            $sql = $dir === 'inv' ? 'SELECT obj AS s, subj AS v FROM rita_relation WHERE rel = ?' : 'SELECT subj AS s, obj AS v FROM rita_relation WHERE rel = ?';
            foreach ($this->mem->rows($sql, [$b]) as $r) {
                if ($n >= $limit) break 2;
                [$s, $v] = [(string)$r['s'], (string)$r['v']];
                if ($this->mem->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$s, $rel, $v]) !== null) continue;
                if ($this->mem->value('SELECT 1 FROM rita_mask_hypothesis WHERE subj = ? AND rel = ? AND obj = ?', [$s, $rel, $v]) !== null) continue;
                if ($this->laws($s, $rel, $v)['refuted'] !== []) continue;
                // Закон верен, но размножает ошибку посылки («ссадина — часть кожи» ⇒ «у кожи есть часть ссадина», L-49):
                // вывод из неподтверждённой посылки остаётся гипотезой «выведено законом», в картину мира — после проверки посылки.
                $premise = $dir === 'inv' ? "rita_relation:{$v}|{$b}|{$s}" : "rita_relation:{$s}|{$b}|{$v}";
                $sure = ($this->ev->weight($premise)['status'] ?? '') === 'confirmed';
                $proof = ['path' => ["закон {$l['id']}: {$b}({$v}, {$s})"], 'confidence' => 'выведено законом', 'score' => 1.0, 'laws' => [(string)$l['id']], 'premise' => $premise];
                $this->mem->exec('INSERT INTO rita_mask_hypothesis (subj, rel, obj, score, voters, proof, status, why, at) VALUES (?,?,?,?,?,?,?,?,?)',
                    [$s, $rel, $v, 1.0, 1, json_encode($proof, JSON_UNESCAPED_UNICODE), $sure ? 'ok' : 'hypothesis', "выведено законом {$l['id']} из посылки {$premise}" . ($sure ? ' (посылка подтверждена)' : ' — посылка не проверена'), gmdate('Y-m-d H:i:s')]);
                if ($sure) $this->ev->record(self::addr($s, $rel, $v), 1, (string)$l['id'], 'law', 'rita_rel_law');
                $n++;
            }
        }
        return $n;
    }

    /**
     * Вердикты Luna по гипотезам (rita_guess_verdict, файлы Rita/kb/world/guesses/<дорожка>.sql): confirm — нашла закон,
     * стандарт или правило со ссылкой: событие law:luna с текстом закона и источником, статус ok; reject — статус wrong,
     * гипотеза остаётся в журнале как история опыта. → [подтверждено, отклонено]
     */
    public function applyVerdicts(): array
    {
        $ok = 0; $no = 0;
        try { $rows = $this->mem->rows('SELECT * FROM rita_guess_verdict ORDER BY subj, rel, obj'); } catch (Throwable) { return [0, 0]; }
        foreach ($rows as $r) {
            $a = self::addr((string)$r['subj'], (string)$r['rel'], (string)$r['obj']);
            if ($this->mem->value('SELECT 1 FROM rita_mask_hypothesis WHERE subj = ? AND rel = ? AND obj = ?', [$r['subj'], $r['rel'], $r['obj']]) === null)
                $this->mem->exec('INSERT INTO rita_mask_hypothesis (subj, rel, obj, score, voters, proof, status, why, at) VALUES (?,?,?,?,?,?,?,?,?)',
                    [$r['subj'], $r['rel'], $r['obj'], 0.0, 0, json_encode(['path' => []], JSON_UNESCAPED_UNICODE), 'hypothesis', 'из вердикта Luna', gmdate('Y-m-d H:i:s')]);
            if ($r['verdict'] === 'confirm' && trim((string)$r['law_text']) !== '' && trim((string)$r['source_ref']) !== '') {
                $this->ev->record($a, 1, 'law:luna:' . $r['lane'], 'law', mb_substr("{$r['law_text']} — {$r['source_ref']}", 0, 200));
                $this->mem->exec("UPDATE rita_mask_hypothesis SET status = 'ok', why = ? WHERE subj = ? AND rel = ? AND obj = ?", ["подтверждено законом (Luna {$r['lane']}): {$r['law_text']} — {$r['source_ref']}", $r['subj'], $r['rel'], $r['obj']]);
                $ok++;
            } elseif ($r['verdict'] === 'reject') {
                $this->ev->record($a, -1, 'luna:' . $r['lane'], 'verdict', mb_substr((string)($r['law_text'] ?: 'закон не найден'), 0, 200));
                $this->mem->exec("UPDATE rita_mask_hypothesis SET status = 'wrong', why = ? WHERE subj = ? AND rel = ? AND obj = ?", ["отклонено (Luna {$r['lane']}): " . ($r['law_text'] ?: 'закон или источник не найден'), $r['subj'], $r['rel'], $r['obj']]);
                $no++;
            }
        }
        return [$ok, $no];
    }

    /** Предложить догадки rel для сущностей без неё. $only — список сущностей (иначе все obj:). → число новых */
    public function propose(string $rel, int $limit = 50, array $only = []): int
    {
        $have = array_flip(array_column($this->mem->rows('SELECT DISTINCT subj FROM rita_relation WHERE rel = ?', [$rel]), 'subj'));
        // Применимость связи: rel обычна для класса сущности (доля членов класса с rel ≥ порога) — «для чего» не предлагается
        // полостям, износу и отсутствию.
        $min = (float)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'guess.method' AND key_name = 'min_class_share' AND version = 1") ?? 0.3);
        $cross = new RitaCross($this->mem, new RitaWorld($this->mem, new RitaTrace()));
        $cls = []; $share = function (string $c) use (&$cls, $cross, $have): float {
            $k = $cross->classOf($c, 2);
            if (!isset($cls[$k])) { $all = 0; $with = 0; foreach ($this->classMembers($cross, $k) as $x) { $all++; if (isset($have[$x])) $with++; } $cls[$k] = $all ? $with / $all : 0.0; }
            return $cls[$k];
        };
        $cands = $only ?: array_column($this->mem->rows("SELECT id FROM rita_concept WHERE id LIKE 'obj:%' ORDER BY id"), 'id');
        $n = 0;
        foreach ($cands as $s) {
            $s = (string)$s;
            if ($n >= $limit || isset($have[$s])) continue;
            if ($share($s) < $min) continue;
            // Догадка проверяется законами: запрещённая законом — ошибка предсказания, берётся следующая разрешённая.
            $g = null; $law = ['confirmed' => [], 'refuted' => []];
            foreach (array_slice($this->predict->predict($s, $rel, RitaPredict::HYPS, 'sum'), 0, 5) as $i => $cand) {
                $l = $this->laws($s, $rel, (string)$cand['value']);
                if ($l['refuted'] !== []) {
                    if ($i === 0) $this->ev->error('mask', $l['refuted'][0], "propose:{$rel}", "{$s} {$rel} ?", 'значение, разрешённое законом', (string)$cand['value'], $cand['why']);
                    continue;
                }
                $g = $cand; $law = $l; break;
            }
            if ($g === null) continue;
            if ($this->mem->value('SELECT 1 FROM rita_mask_hypothesis WHERE subj = ? AND rel = ? AND obj = ?', [$s, $rel, $g['value']]) !== null) continue;
            $intu = array_key_first($this->sorted($this->predict->hyp('attend', $s, $rel)));
            $reason = array_key_first($this->sorted($this->predict->hyp('rules', $s, $rel)));
            $conf = $intu !== null && (string)$intu === $g['value'] && (string)$reason === $g['value'] ? 'согласны интуиция и обоснование'
                : ((string)$intu === $g['value'] ? 'только интуиция' : ((string)$reason === $g['value'] ? 'только обоснование' : 'ни интуиция, ни обоснование первыми'));
            $proof = ['path' => $g['why'], 'confidence' => $conf, 'score' => $g['score'], 'laws' => $law['confirmed']];
            $status = $law['confirmed'] !== [] ? 'ok' : 'hypothesis';
            $this->mem->exec('INSERT INTO rita_mask_hypothesis (subj, rel, obj, score, voters, proof, status, why, at) VALUES (?,?,?,?,?,?,?,?,?)',
                [$s, $rel, $g['value'], $g['score'], count($g['why']), json_encode($proof, JSON_UNESCAPED_UNICODE), $status, $conf . ($status === 'ok' ? '; подтверждено законом ' . implode(', ', $law['confirmed']) : ''), gmdate('Y-m-d H:i:s')]);
            foreach ($law['confirmed'] as $id) $this->ev->record(self::addr($s, $rel, (string)$g['value']), 1, $id, 'law', 'rita_rel_law');
            $n++;
        }
        return $n;
    }

    private ?array $byClass = null;
    private function classMembers(RitaCross $cross, string $k): array
    {
        if ($this->byClass === null) { $this->byClass = []; foreach ($this->mem->rows("SELECT id FROM rita_concept WHERE id LIKE 'obj:%'") as $r) $this->byClass[$cross->classOf((string)$r['id'], 2)][] = (string)$r['id']; }
        return $this->byClass[$k] ?? [];
    }

    private function sorted(array $h): array { uasort($h, fn($a, $b) => $b[0] <=> $a[0]); return $h; }

    /**
     * Вердикт источника: +1 подтверждение, −1 опровержение. Опровержение — ошибка предсказания с путём догадки.
     * → статус строки в RitaEvidence после вердикта
     */
    public function verdict(string $s, string $rel, string $v, int $sign, string $source, string $ref, string $expected = '', string $kind = 'human'): string
    {
        $h = $this->mem->row('SELECT * FROM rita_mask_hypothesis WHERE subj = ? AND rel = ? AND obj = ?', [$s, $rel, $v]);
        $this->ev->record(self::addr($s, $rel, $v), $sign, $source, $kind, $ref);
        if ($h !== null) $this->mem->exec('UPDATE rita_mask_hypothesis SET status = ? WHERE subj = ? AND rel = ? AND obj = ?', [$sign > 0 ? 'ok' : 'wrong', $s, $rel, $v]);
        if ($sign < 0 && $h !== null) {
            $path = (array)(json_decode((string)$h['proof'], true)['path'] ?? []);
            $this->ev->error('mask', $source, $ref, "{$s} {$rel} ?", $expected, $v, $path);
        }
        return (string)($this->ev->weight(self::addr($s, $rel, $v))['status'] ?? 'candidate');
    }

    /**
     * Законы о значении (rita_rel_law): какие подтверждают (следствие из картины мира) и какие запрещают (область значений).
     * → {confirmed: [id], refuted: [id]}
     */
    public function laws(string $s, string $rel, string $v): array { return self::lawsOf($this->mem, $s, $rel, $v); }

    /** То же без экземпляра: законам нужна только память (проверка гипотез нейросетевого слоя). */
    public static function lawsOf(RitaMemory $mem, string $s, string $rel, string $v): array
    {
        $w = new RitaWorld($mem, new RitaTrace());
        $isAny = fn(string $list) => array_filter(array_map('trim', explode(',', $list)), fn($g) => $g === 'act:*' ? str_starts_with($v, 'act:') : $w->isa($v, $g)) !== [];
        $out = ['confirmed' => [], 'refuted' => []];
        foreach ($mem->rows('SELECT id, kind, k FROM rita_rel_law WHERE rel = ? ORDER BY id', [$rel]) as $l) {
            if ($l['kind'] === 'entail') {
                [$b, $dir] = explode('.', (string)$l['k']);
                $hit = $dir === 'inv' ? $mem->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$v, $b, $s]) : $mem->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$s, $b, $v]);
                if ($hit) $out['confirmed'][] = (string)$l['id'];
            } elseif ($l['kind'] === 'range' && !$isAny((string)$l['k'])) $out['refuted'][] = (string)$l['id'];
            elseif ($l['kind'] === 'range_not' && $isAny((string)$l['k'])) $out['refuted'][] = (string)$l['id'];
        }
        return $out;
    }

    /** Догадки, подтверждённые законом (событие law:… без опровержения законом), которых нет в картине мира. → list<{subj, rel, obj}> */
    public function ready(string $rel = ''): array
    {
        $out = [];
        foreach ($this->mem->rows("SELECT subj, rel, obj FROM rita_mask_hypothesis WHERE status = 'ok'" . ($rel !== '' ? ' AND rel = ?' : ''), $rel !== '' ? [$rel] : []) as $h) {
            // Подтверждение — только законом (слово владельца): мнение человека или Luna в историю пишется, но не принимает.
            $a = self::addr((string)$h['subj'], (string)$h['rel'], (string)$h['obj']);
            if ($this->mem->value("SELECT 1 FROM rita_evidence_event WHERE addr = ? AND source LIKE 'law:%' AND sign > 0", [$a]) === null) continue;
            if ($this->laws((string)$h['subj'], (string)$h['rel'], (string)$h['obj'])['refuted'] !== []) continue;
            if ($this->mem->value('SELECT 1 FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$h['subj'], $h['rel'], $h['obj']]) !== null) continue;
            $out[] = $h;
        }
        return $out;
    }

    /** Перенос готовой догадки в картину мира: решает супервизор, журнал — RitaSelf. → true, если перенесено */
    public function accept(RitaSelf $self, string $s, string $rel, string $v, string $by, string $why): bool
    {
        if (!RitaLearned::supervisor($by) || !in_array(['subj' => $s, 'rel' => $rel, 'obj' => $v], $this->ready($rel), true)) return false;
        RitaLearned::of($this->mem, 'hypothesis')->write("INSERT INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES (?, ?, ?, NULL, 9, 'candidate', 'guess', 'guess')", [$s, $rel, $v]);
        return $self->approve("rel:{$s}|{$rel}|{$v}", $by, $why);
    }

    /** Откуда значение: предложение, путь, уверенность, вердикты, вес и статус. */
    public function history(string $s, string $rel, string $v): array
    {
        $h = $this->mem->row('SELECT * FROM rita_mask_hypothesis WHERE subj = ? AND rel = ? AND obj = ?', [$s, $rel, $v]);
        $a = self::addr($s, $rel, $v);
        $row = $this->mem->row('SELECT source, status FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', [$s, $rel, $v]);
        return [
            'value' => "{$s} {$rel} {$v}",
            'in_world' => $row ? "{$row['status']} (источник {$row['source']})" : 'нет',
            'proposed' => $h ? ['at' => $h['at'], 'score' => (float)$h['score'], 'confidence' => $h['why'], 'path' => (array)(json_decode((string)$h['proof'], true)['path'] ?? []), 'status' => $h['status']] : null,
            'events' => $this->mem->rows('SELECT source, ref, kind, sign, at FROM rita_evidence_event WHERE addr = ? ORDER BY at', [$a]),
            'evidence' => $this->ev->weight($a),
        ];
    }
}
