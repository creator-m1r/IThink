<?php
declare(strict_types=1);

/**
 * Вес-доказательство (Rita/docs/51-ENTITY-MODEL.md, этапы 1–3 и 7, D-273r) — аналог весов LLM, но у строки с адресом:
 *   событие — «строка памяти подтверждена / опровергнута» от источника по ссылке (вердикт, вопрос ветви, эталон, решатель,
 *     человек); одно событие учитывается один раз;
 *   своё не подтверждает себя: подтверждение от того же источника, что создал строку, не засчитывается (опровержение —
 *     засчитывается: ошибку видно и своим);
 *   вина по следу (аналог обратного распространения): ответ верен — ячейкам следа доля подтверждения, неверен — доля
 *     опровержения, доля = 1 / число ячеек;
 *   вес = (Σ подтверждений + 1) / (Σ подтверждений + Σ опровержений + 2), каждое событие умножено на доверие к источнику;
 *   статус: confirmed (вес высок и источников не меньше двух), doubtful, rejected — пороги entity.method;
 *   доверие к источнику — по опыту: доля его свидетельств, совпавших с итогом строк.
 * Ключ — адрес строки в формате следа (RitaTrace::read).
 */
final class RitaEvidence
{
    private array $method;
    private array $trust = [];
    private array $lane = [];

    public function __construct(private RitaMemory $mem)
    {
        $this->method = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'entity.method' AND version = 1"), 'dir', 'key_name');
        foreach ($this->mem->rows('SELECT source, trust FROM rita_source_trust') as $r) $this->trust[(string)$r['source']] = (float)$r['trust'];
    }

    /** Событие-доказательство. → false, если не засчитано (своё подтверждение или уже было). */
    public function record(string $addr, int $sign, string $source, string $kind, string $ref, float $share = 1.0): bool
    {
        if ($sign > 0 && $this->creatorLane($addr) !== '' && self::laneOf($source) === $this->creatorLane($addr)) return false;
        $addr = mb_substr($addr, 0, 255); $ref = mb_substr($ref, 0, 200);
        if ($this->mem->value('SELECT 1 FROM rita_evidence_event WHERE addr = ? AND source = ? AND ref = ?', [$addr, $source, $ref]) !== null) return false;
        $this->mem->exec('INSERT INTO rita_evidence_event (addr, source, ref, kind, sign, share, at) VALUES (?,?,?,?,?,?,?)',
            [$addr, $source, $ref, $kind, $sign > 0 ? 1 : -1, $share, gmdate('Y-m-d H:i:s')]);
        $this->recompute($addr);
        return true;
    }

    /**
     * Вина по следу: ячейки, прочитанные при ответе (шаги RitaThink → trace[].reads или список адресов), получают долю
     * подтверждения (ответ верен) или опровержения. → число ячеек
     */
    public function blame(array $trace, bool $ok, string $source, string $kind, string $ref): int
    {
        $reads = [];
        foreach ($trace as $s) {
            if (is_string($s)) $reads[] = $s;
            elseif (is_array($s)) foreach ((array)($s['reads'] ?? []) as $a) $reads[] = (string)$a;
        }
        // Только строки знания: рабочая память и служебные таблицы — не знание о мире.
        $reads = array_values(array_unique(array_filter($reads, fn($a) => preg_match('/^rita_(relation|essence|concept|event|causal|measure|law|cross_member|branch|construction|syntax_rule|order):/', $a))));
        $reads = array_slice($reads, 0, (int)($this->method['blame_cells_max'] ?? 60));
        if ($reads === []) return 0;
        $share = 1 / count($reads);
        foreach ($reads as $a) $this->record($a, $ok ? 1 : -1, $source, $kind, $ref, $share);
        return count($reads);
    }

    /**
     * Ошибка (аналог функции потерь): ответ не совпал с мерилом — запись в журнал и вина ячейкам следа. Повтор той же
     * ошибки (источник и ссылка) — не новая строка. → номер ошибки
     */
    public function error(string $kind, string $source, string $ref, string $input, string $expected, string $got, array $trace): int
    {
        $id = $this->mem->value("SELECT id FROM rita_error WHERE source = ? AND ref = ? AND status = 'open'", [$source, mb_substr($ref, 0, 200)]);
        if ($id === null) {
            $reads = [];
            foreach ($trace as $s) foreach (is_array($s) ? (array)($s['reads'] ?? []) : [$s] as $a) $reads[] = (string)$a;
            $this->mem->exec('INSERT INTO rita_error (at, kind, source, ref, input, expected, got, trace, status) VALUES (?,?,?,?,?,?,?,?,?)',
                [gmdate('Y-m-d H:i:s'), $kind, $source, mb_substr($ref, 0, 200), $input, $expected, $got, json_encode(array_values(array_unique($reads)), JSON_UNESCAPED_UNICODE), 'open']);
            $id = $this->mem->value('SELECT MAX(id) FROM rita_error');
        }
        $this->blame($trace, false, $source, $kind, $ref);
        return (int)$id;
    }

    /** Строки-кандидаты на исправление: открытые ошибки → ячейки следа по сумме вины. → [[addr, вина, ошибок]] */
    public function suspects(int $limit = 20): array
    {
        return $this->mem->rows("SELECT e.addr, ROUND(SUM(e.share), 4) blame, COUNT(*) errors FROM rita_evidence_event e WHERE e.sign < 0
            GROUP BY e.addr ORDER BY blame DESC, e.addr LIMIT " . max(1, $limit));
    }

    /** Вес и статус строки (без событий — нейтрально: вес 0,5, статус пуст). */
    public function weight(string $addr): array
    {
        $r = $this->mem->row('SELECT * FROM rita_evidence WHERE addr = ?', [$addr]);
        return $r === null ? ['addr' => $addr, 'support' => 0.0, 'refute' => 0.0, 'sources' => 0, 'weight' => 0.5, 'status' => ''] :
            ['addr' => $addr, 'support' => (float)$r['support'], 'refute' => (float)$r['refute'], 'sources' => (int)$r['sources'], 'weight' => (float)$r['weight'], 'status' => (string)$r['status']];
    }

    /** Почему у строки такой вес: события по порядку. */
    public function explain(string $addr): array
    {
        return $this->weight($addr) + ['events' => $this->mem->rows('SELECT source, kind, ref, sign, share, at FROM rita_evidence_event WHERE addr = ? ORDER BY at, source, ref', [$addr])];
    }

    /** Адреса со статусом doubtful или rejected (с началом адреса — например, rita_relation:). */
    public function downgraded(string $prefix = ''): array
    {
        return array_column($this->mem->rows("SELECT addr FROM rita_evidence WHERE status IN ('doubtful', 'rejected') AND addr LIKE ?", [$prefix . '%']), 'addr');
    }

    /** Пересчёт сводки строки из её событий. */
    public function recompute(string $addr): void
    {
        $sup = 0.0; $ref = 0.0; $srcs = [];
        foreach ($this->mem->rows('SELECT source, sign, share FROM rita_evidence_event WHERE addr = ?', [$addr]) as $e) {
            $t = $this->trustOf((string)$e['source']);
            if ((int)$e['sign'] > 0) { $sup += $t * (float)$e['share']; $srcs[self::laneOf((string)$e['source'])] = true; }
            else $ref += $t * (float)$e['share'];
        }
        $w = ($sup + 1) / ($sup + $ref + 2);
        $m = fn(string $k, float $d) => (float)($this->method[$k] ?? $d);
        $status = $w <= $m('reject_weight', 0.2) && $ref >= $m('reject_refute', 3) ? 'rejected'
            : ($w <= $m('doubt_weight', 0.35) ? 'doubtful'
            : ($w >= $m('confirm_weight', 0.8) && count($srcs) >= (int)$m('confirm_sources', 2) ? 'confirmed' : 'candidate'));
        $this->mem->exec('REPLACE INTO rita_evidence (addr, support, refute, sources, weight, status, updated) VALUES (?,?,?,?,?,?,?)',
            [$addr, round($sup, 6), round($ref, 6), count($srcs), round($w, 6), $status, gmdate('Y-m-d H:i:s')]);
    }

    /**
     * Доверие к источникам по опыту (этап 3): свидетельство «совпало», если его знак сходится с итогом строки (confirmed —
     * подтверждение, doubtful/rejected — опровержение); доверие = (совпало + 1) / (всего + 2), не ниже trust_min. Затем
     * пересчёт всех строк. → [источник => доверие]
     */
    public function learnTrust(): array
    {
        $stat = [];
        foreach ($this->mem->rows("SELECT e.source, e.sign, v.status FROM rita_evidence_event e JOIN rita_evidence v ON v.addr = e.addr WHERE v.status IN ('confirmed', 'doubtful', 'rejected')") as $r) {
            $agree = ((int)$r['sign'] > 0) === ($r['status'] === 'confirmed');
            $s = &$stat[(string)$r['source']];
            $s ??= [0, 0];
            $s[$agree ? 0 : 1]++;
            unset($s);
        }
        $min = (float)($this->method['trust_min'] ?? 0.2);
        $this->trust = [];
        foreach ($stat as $src => [$a, $d]) {
            $t = max($min, ($a + 1) / ($a + $d + 2));
            $this->trust[$src] = $t;
            $this->mem->exec('REPLACE INTO rita_source_trust (source, agree, disagree, trust) VALUES (?,?,?,?)', [$src, $a, $d, round($t, 6)]);
        }
        foreach (array_column($this->mem->rows('SELECT DISTINCT addr FROM rita_evidence_event'), 'addr') as $a) $this->recompute((string)$a);
        return $this->trust;
    }

    /** Вердикты перекрёстных связей → события по членам групп (адрес rita_cross_member:<группа>|<понятие>). → записано */
    public function importCross(): int
    {
        $n = 0;
        // Только вердикты к группам, которые есть сейчас: группы пересчитываются, когда меняются правила (устаревшие — не знание).
        foreach ($this->mem->rows('SELECT v.grp, v.concept, v.verdict, v.source FROM rita_cross_verdict v JOIN rita_cross_member m ON m.grp = v.grp AND m.concept = v.concept ORDER BY v.grp, v.concept, v.source') as $v)
            $n += (int)$this->record("rita_cross_member:{$v['grp']}|{$v['concept']}", $v['verdict'] === 'ok' ? 1 : -1, 'verdict:' . $v['source'], 'verdict', (string)$v['grp']);
        return $n;
    }

    /** Сводка: строк, событий, по статусам. */
    public function summary(): array
    {
        return ['rows' => (int)$this->mem->value('SELECT COUNT(*) FROM rita_evidence'), 'events' => (int)$this->mem->value('SELECT COUNT(*) FROM rita_evidence_event'),
            'status' => array_column($this->mem->rows('SELECT status, COUNT(*) n FROM rita_evidence GROUP BY status ORDER BY status'), 'n', 'status'),
            'trust' => array_column($this->mem->rows('SELECT source, trust FROM rita_source_trust ORDER BY trust'), 'trust', 'source')];
    }

    // ── Источники ──────────────────────────────────────────────────────────────────────────────────────────────

    /** Дорожка источника: «verdict:world:cross/xnat/check» → world:cross/xnat; «world:botany/120» → world:botany; «kb:89» → kb. */
    public static function laneOf(string $source): string
    {
        $s = preg_replace('/^(verdict|probe|eval|solver|human|mask):/', '', $source);
        if (str_starts_with($s, 'world:cross/')) return implode('/', array_slice(explode('/', $s), 0, 2));
        if (str_starts_with($s, 'world:')) return explode('/', $s)[0];
        return explode(':', $s)[0];
    }

    /** Дорожка, создавшая строку по адресу (своё не подтверждает себя); '' — неизвестно. */
    private function creatorLane(string $addr): string
    {
        if (array_key_exists($addr, $this->lane)) return $this->lane[$addr];
        [$tbl, $key] = array_pad(explode(':', $addr, 2), 2, '');
        $src = null;
        try {
            $src = match ($tbl) {
                'rita_relation' => count($p = explode('|', $key)) === 3 ? $this->mem->value('SELECT source FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ?', $p) : null,
                'rita_essence' => $this->mem->value('SELECT source FROM rita_essence WHERE concept = ? ORDER BY n LIMIT 1', [$key]),
                'rita_concept' => $this->mem->value('SELECT source FROM rita_concept WHERE id = ?', [$key]),
                'rita_cross_member' => $this->mem->value('SELECT source FROM rita_cross_frame WHERE concept = ? ORDER BY source LIMIT 1', [(string)substr($key, (int)strrpos($key, '|') + 1)]),
                default => null,
            };
        } catch (Throwable) { $src = null; }
        return $this->lane[$addr] = $src === null ? '' : self::laneOf((string)$src);
    }

    private function trustOf(string $source): float { return $this->trust[$source] ?? 1.0; }
}
