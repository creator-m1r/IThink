<?php
declare(strict_types=1);

/**
 * Полномочия самостоятельного проектного решения (Rita/docs/82-CONSCIOUS-V2.md, D-424m;
 * Rita/ai-engineer/26-AUTONOMOUS-DECISION-MAKING.md).
 *
 * Каждое решение получает уровень A0…A4 по данным rita_authority_rule: A0 — стоп-кран безопасности и норм,
 * A1 — затрагивает заданные человеком границы (спросить), A2 — меняет схему (проверить опытом), A3 — выбор между
 * допустимыми вариантами (решить с протоколом), A4 — однозначно следует из расчёта и ряда (решить самой).
 *
 * Риск считается как ожидаемая потеря от немедленного выбора лучшего по умолчанию. Род неопределённости берётся из
 * данных rita_uncertainty_rule: физика и расчёт проверяются опытом самой Риты, целевые вопросы заказчика выносятся
 * человеку — о законах природы она человека не спрашивает. Опыт ставится, только если ожидаемый выигрыш информации
 * EVI_lab перекрывает цену опыта C_lab (данные conscious.evi). Решение записывается в rita_decision_log с основаниями,
 * допущениями и условием пересмотра: изменился вход — решение пересматривается, а не остаётся молча устаревшим.
 */
final class RitaDecisionAuthority
{
    public const LEVELS = ['A0', 'A1', 'A2', 'A3', 'A4'];
    public const ACTIONS = ['block', 'ask', 'experiment', 'act'];
    public const UNCERTAINTY = ['physical', 'computational', 'goal'];

    private ?array $rules = null;
    private ?array $thresholds = null;
    private ?array $resolvers = null;

    public function __construct(private RitaMemory $mem, private string $session = '', private $clock = null)
    {
        if ($clock !== null && !is_callable($clock)) throw new InvalidArgumentException('clock must be callable');
    }

    private function now(): int { return $this->clock !== null ? (int)($this->clock)() : time(); }

    /** @return list<array{id: string, level: string, safety: int, touches_external: int, reversibility: string, norm: string, note: string}> */
    public function rules(): array
    {
        $gen = $this->mem->tableGen('rita_authority_rule');
        if (isset($this->rules['__gen']) && $this->rules['__gen'] === $gen) return $this->rules['rows'];
        $rows = [];
        foreach ($this->mem->rows('SELECT * FROM rita_authority_rule ORDER BY n, id') as $r) {
            $rows[] = ['id' => (string)$r['id'], 'level' => (string)$r['level'], 'safety' => (int)$r['safety'],
                'touches_external' => (int)$r['touches_external'], 'reversibility' => (string)$r['reversibility'],
                'norm' => (string)$r['norm'], 'note' => (string)($r['note_ru'] ?? '')];
        }
        return ($this->rules = ['__gen' => $gen, 'rows' => $rows])['rows'];
    }

    /**
     * Нормы выбора действия из данных conscious.evi: границы риска, цена и надёжность проверочного опыта.
     * @return array{auto_risk: float, ask_risk: float, lab_cost: float, lab_reliability: float}
     */
    private function thresholds(): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if (isset($this->thresholds['__gen']) && $this->thresholds['__gen'] === $gen) return $this->thresholds;
        $t = ['auto_risk' => 0.35, 'ask_risk' => 1.0, 'lab_cost' => 0.5, 'lab_reliability' => 0.85];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'conscious.evi' AND version = 1 ORDER BY n") as $r) {
            $k = (string)$r['key_name'];
            if (array_key_exists($k, $t) && is_numeric($r['dir'])) $t[$k] = (float)$r['dir'];
        }
        return $this->thresholds = $t + ['__gen' => $gen];
    }

    /**
     * Род неопределённости и кто её разрешает: физику и расчёт — опыт самой Риты, цель заказчика — человек.
     * @return array{kind: string, resolves_by: string}
     */
    public function uncertainty(?string $kind = null): array
    {
        $kind = $kind === null ? '' : strtolower(trim($kind));
        if (!in_array($kind, self::UNCERTAINTY, true)) $kind = 'physical';
        $map = $this->resolvers();
        return ['kind' => $kind, 'resolves_by' => $map[$kind] ?? 'lab'];
    }

    /** @return array<string,string> род → кто разрешает */
    private function resolvers(): array
    {
        $gen = $this->mem->tableGen('rita_uncertainty_rule');
        if (isset($this->resolvers['__gen']) && $this->resolvers['__gen'] === $gen) return $this->resolvers['rows'];
        $rows = [];
        foreach ($this->mem->rows('SELECT kind, resolves_by FROM rita_uncertainty_rule ORDER BY kind') as $r) {
            $rows[(string)$r['kind']] = (string)$r['resolves_by'];
        }
        return ($this->resolvers = ['__gen' => $gen, 'rows' => $rows])['rows'];
    }

    /**
     * Уровень решения по признакам: безопасность, внешние границы, обратимость (high|medium|low),
     * норма (strict_law|tradeoff|any).
     * @return array{level: string, rule: string, note: string, safety: bool, external: bool}
     */
    public function classify(array $d): array
    {
        $safety = !empty($d['safety']);
        $external = !empty($d['touches_external']);
        $rev = (string)($d['reversibility'] ?? 'high');
        $norm = (string)($d['norm'] ?? 'strict_law');
        $rules = $this->rules();
        if ($rules === []) return ['level' => $safety ? 'A0' : ($external ? 'A1' : 'A3'), 'rule' => 'fallback', 'note' => '', 'safety' => $safety, 'external' => $external];
        foreach ($rules as $r) {
            if ($r['safety'] === 1 && $safety) return ['level' => $r['level'], 'rule' => $r['id'], 'note' => $r['note'], 'safety' => true, 'external' => $external];
            if ($r['safety'] === 0 && $r['touches_external'] === 1 && $external && !$safety) return ['level' => $r['level'], 'rule' => $r['id'], 'note' => $r['note'], 'safety' => false, 'external' => true];
        }
        foreach ($rules as $r) {
            if ($r['safety'] === 1 || $r['touches_external'] === 1) continue;
            if ($r['reversibility'] !== 'any' && $r['reversibility'] !== $rev) continue;
            if ($r['norm'] !== 'any' && $r['norm'] !== $norm) continue;
            return ['level' => $r['level'], 'rule' => $r['id'], 'note' => $r['note'], 'safety' => false, 'external' => false];
        }
        return ['level' => 'A3', 'rule' => 'fallback', 'note' => '', 'safety' => false, 'external' => false];
    }

    /**
     * Ожидаемая потеря от немедленного выбора лучшего по умолчанию действия:
     * Risk = Σ p_k (L_k − min_j L_j). Одновременно это полная ценность точного сведения о неопределённости.
     * @param list<array{p: float|int, loss: float|int}> $outcomes
     */
    public function risk(array $outcomes): float
    {
        if ($outcomes === []) return 0.0;
        $sum = 0.0; $best = null;
        foreach ($outcomes as $o) { $sum += max(0.0, (float)($o['p'] ?? 0.0)); $l = (float)($o['loss'] ?? 0.0); $best = $best === null ? $l : min($best, $l); }
        if ($sum <= 0.0 || $best === null) return 0.0;
        $r = 0.0;
        foreach ($outcomes as $o) $r += (max(0.0, (float)($o['p'] ?? 0.0)) / $sum) * max(0.0, (float)($o['loss'] ?? 0.0) - $best);
        return round($r, 4);
    }

    /**
     * Ожидаемый выигрыш информации от проверочного опыта: доля полной ценности сведения, равная надёжности опыта.
     * Опыт стоит ставить, если выигрыш перекрывает цену опыта (net > 0).
     * @param list<array{p: float|int, loss: float|int}> $outcomes
     * @param array{reliability?: float|int, cost?: float|int} $probe
     * @return array{evi: float, cost: float, net: float, reliability: float, worthwhile: bool}
     */
    public function eviLab(array $outcomes, array $probe = []): array
    {
        $t = $this->thresholds();
        $rel = isset($probe['reliability']) ? (float)$probe['reliability'] : (float)$t['lab_reliability'];
        $rel = max(0.0, min(1.0, $rel));
        $cost = isset($probe['cost']) ? max(0.0, (float)$probe['cost']) : (float)$t['lab_cost'];
        $evi = round($rel * $this->risk($outcomes), 4);
        $net = round($evi - $cost, 4);
        return ['evi' => $evi, 'cost' => round($cost, 4), 'net' => $net, 'reliability' => round($rel, 4), 'worthwhile' => $net > 0.0];
    }

    /**
     * Что делать с решением: стоп, спросить, проверить опытом или действовать.
     * Уровень задаёт полномочие, род неопределённости — кому её разрешать, EVI_lab — стоит ли ставить опыт.
     * @param array{point?: string, safety?: bool, touches_external?: bool, reversibility?: string, norm?: string,
     *   uncertainty?: string, outcomes?: list<array{p: float|int, loss: float|int}>,
     *   probe?: array{reliability?: float|int, cost?: float|int}} $d
     * @return array{level: string, action: string, risk: float, rule: string, note: string, uncertainty: string,
     *   resolves_by: string, evi_lab: float, lab_cost: float, net_value: float, worthwhile: bool}
     */
    public function choose(array $d): array
    {
        $c = $this->classify($d);
        $outcomes = (array)($d['outcomes'] ?? []);
        $risk = $this->risk($outcomes);
        $t = $this->thresholds();
        $u = $this->uncertainty(isset($d['uncertainty']) ? (string)$d['uncertainty'] : null);
        $lab = $this->eviLab($outcomes, (array)($d['probe'] ?? []));
        $action = match ($c['level']) {
            'A0' => 'block',
            'A1' => 'ask',
            'A2' => $this->resolveA2($u['resolves_by'], $risk, $t),
            'A3' => $this->resolveA3($u['resolves_by'], $risk, $lab, $t),
            default => 'act',
        };
        return ['level' => $c['level'], 'action' => $action, 'risk' => $risk, 'rule' => $c['rule'], 'note' => $c['note'],
            'uncertainty' => $u['kind'], 'resolves_by' => $u['resolves_by'], 'evi_lab' => $lab['evi'],
            'lab_cost' => $lab['cost'], 'net_value' => $lab['net'], 'worthwhile' => $lab['worthwhile']];
    }

    /** A2 — меняет схему: физику проверяем опытом, целевую развилку при высоком риске выносим человеку. */
    private function resolveA2(string $by, float $risk, array $t): string
    {
        if ($by === 'human') return $risk > $t['ask_risk'] ? 'ask' : 'act';
        return 'experiment';
    }

    /** A3 — выбор между допустимыми: малый риск решаем сами, высокий — опытом (физика) или вопросом (цель). */
    private function resolveA3(string $by, float $risk, array $lab, array $t): string
    {
        if ($risk <= $t['ask_risk']) return 'act';
        if ($by === 'human') return 'ask';
        return $lab['worthwhile'] ? 'experiment' : 'act';
    }

    /**
     * Записать решение в журнал (append-only). → номер записи сеанса.
     * @param list<string> $grounds адреса законов, ГОСТов, опытов
     * @param list<string> $assumptions от каких допущений зависит выбор
     * @param list<array{param: string, op: string, value: mixed}> $invalidation условие автоматического пересмотра
     */
    public function record(array $d, array $choice, array $grounds = [], array $assumptions = [], array $invalidation = [], string $project = ''): int
    {
        if (!in_array((string)($choice['level'] ?? ''), self::LEVELS, true)) throw new InvalidArgumentException('unknown authority level');
        if (!in_array((string)($choice['action'] ?? ''), self::ACTIONS, true)) throw new InvalidArgumentException('unknown authority action');
        $json = static fn(mixed $v): string => (string)json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $seq = (int)$this->mem->value('SELECT COALESCE(MAX(seq), 0) FROM rita_decision_log WHERE session_id = ?', [$this->session]) + 1;
        $this->mem->exec('INSERT INTO rita_decision_log (session_id, seq, project_id, level, action, decision_point, chosen, rejected, grounds, assumptions, invalidation, risk, created_at, superseded_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)',
            [$this->session, $seq, mb_substr($project, 0, 60), (string)$choice['level'], (string)$choice['action'],
                mb_substr((string)($d['point'] ?? ''), 0, 160), $json($d['chosen'] ?? null), $json($d['rejected'] ?? []),
                $json(array_values(array_map('strval', $grounds))), $json(array_values(array_map('strval', $assumptions))),
                $json(array_values($invalidation)), (float)($choice['risk'] ?? 0.0), $this->now()]);
        return $seq;
    }

    /** Записи журнала: последние решения сеанса. */
    public function recent(int $limit = 10): array
    {
        $rows = $this->mem->rows('SELECT * FROM rita_decision_log WHERE session_id = ? ORDER BY seq DESC LIMIT ' . max(1, min(100, $limit)), [$this->session]);
        return array_map(static fn(array $r) => ['seq' => (int)$r['seq'], 'project' => (string)$r['project_id'], 'level' => (string)$r['level'],
            'action' => (string)$r['action'], 'point' => (string)$r['decision_point'], 'risk' => (float)$r['risk'],
            'chosen' => json_decode((string)$r['chosen'], true), 'rejected' => json_decode((string)$r['rejected'], true) ?: [],
            'grounds' => json_decode((string)$r['grounds'], true) ?: [], 'assumptions' => json_decode((string)$r['assumptions'], true) ?: [],
            'invalidation' => json_decode((string)$r['invalidation'], true) ?: [], 'superseded_by' => (int)$r['superseded_by']], $rows);
    }

    /** Отметить решение устаревшим: заменено новым, но не удалено. */
    public function supersede(int $seq, int $by): void
    {
        $this->mem->exec('UPDATE rita_decision_log SET superseded_by = ? WHERE session_id = ? AND seq = ?', [$by, $this->session, $seq]);
    }

    /**
     * Пора ли пересматривать решение: сработало ли условие пересмотра на новых значениях входа.
     * @param array<string,mixed> $params текущие значения входа (имя → число или строка)
     */
    public function revisit(array $row, array $params): bool
    {
        foreach ((array)($row['invalidation'] ?? []) as $cond) {
            if (!is_array($cond) || !isset($cond['param'], $cond['op'])) continue;
            $name = (string)$cond['param'];
            if (!array_key_exists($name, $params)) continue;
            $now = $params[$name];
            $was = $cond['value'] ?? null;
            $num = is_numeric($now) && is_numeric($was);
            $a = $num ? (float)$now : (string)$now;
            $b = $num ? (float)$was : (string)$was;
            $hit = match ((string)$cond['op']) {
                '>' => $a > $b, '>=' => $a >= $b, '<' => $a < $b, '<=' => $a <= $b,
                '==' => $a === $b, '!=' => $a !== $b, default => false,
            };
            if ($hit) return true;
        }
        return false;
    }

    // ── Пересмотр при правке ТЗ (карточка f8-3-3, D-474r) ─────────────────────────────────────────────────────────

    /**
     * Величины ТЗ плоским словарём: {"loads": {"F": 5}} → {"loads.F": 5, "F": 5}; последнее имя — тоже ключ, чтобы
     * условие пересмотра могло назвать величину коротко.
     */
    public static function flatten(array $spec, string $prefix = ''): array
    {
        $out = [];
        foreach ($spec as $k => $v) {
            $key = $prefix === '' ? (string)$k : $prefix . '.' . $k;
            if (is_array($v) && $v !== [] && array_keys($v) !== range(0, count($v) - 1)) { $out += self::flatten($v, $key); continue; }
            $val = is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : $v;
            $out[$key] = $val;
            $short = (string)$k;
            if (!array_key_exists($short, $out)) $out[$short] = $val;
        }
        return $out;
    }

    /**
     * Правка ТЗ: какие действующие решения пора пересмотреть. Причины: сработало условие пересмотра (invalidation) на
     * новых значениях; изменилась величина, названная в допущениях; решение опирается (grounds «decision:<seq>») на уже
     * пересматриваемое — каскадом. Каждый пересмотр — строка журнала rita_decision_revisit (append-only); сами решения
     * не меняются и не удаляются: заменить их может только новое решение (supersede).
     * → list<{seq, point, reasons: list<string>, changed: list<string>}>
     */
    public function onSpecPatch(array $before, array $after, string $project = ''): array
    {
        $a = self::flatten($before); $b = self::flatten($after);
        $changed = [];
        foreach (array_unique([...array_keys($a), ...array_keys($b)]) as $k) {
            $x = $a[$k] ?? null; $y = $b[$k] ?? null;
            $same = is_numeric($x) && is_numeric($y) ? abs((float)$x - (float)$y) <= 1e-12 * max(1.0, abs((float)$x)) : $x === $y;
            if (!$same) $changed[] = (string)$k;
        }
        if ($changed === []) return [];
        $sql = 'SELECT * FROM rita_decision_log WHERE session_id = ? AND superseded_by = 0' . ($project !== '' ? ' AND project_id = ?' : '') . ' ORDER BY seq';
        $rows = $this->mem->rows($sql, $project !== '' ? [$this->session, $project] : [$this->session]);
        $hit = [];
        foreach ($rows as $r) {
            $row = ['invalidation' => json_decode((string)$r['invalidation'], true) ?: []];
            $reasons = [];
            if ($this->revisit($row, $b)) $reasons[] = 'invalidation';
            foreach ((array)(json_decode((string)$r['assumptions'], true) ?: []) as $as) {
                foreach ($changed as $c) if (self::mentions((string)$as, $c)) { $reasons[] = 'assumption:' . $c; break; }
            }
            if ($reasons !== []) $hit[(int)$r['seq']] = ['seq' => (int)$r['seq'], 'point' => (string)$r['decision_point'], 'reasons' => array_values(array_unique($reasons))];
        }
        // Каскад: решение, опирающееся на пересматриваемое, тоже пересматривается.
        do {
            $grew = false;
            foreach ($rows as $r) {
                $seq = (int)$r['seq'];
                if (isset($hit[$seq])) continue;
                foreach ((array)(json_decode((string)$r['grounds'], true) ?: []) as $g) {
                    if (preg_match('/^decision:(\d+)$/', (string)$g, $m) && isset($hit[(int)$m[1]])) {
                        $hit[$seq] = ['seq' => $seq, 'point' => (string)$r['decision_point'], 'reasons' => ['depends:' . $m[1]]];
                        $grew = true; break;
                    }
                }
            }
        } while ($grew);
        ksort($hit);
        $now = $this->now();
        foreach ($hit as $h) {
            $this->mem->exec('INSERT INTO rita_decision_revisit (session_id, seq, reasons, changed, at) VALUES (?, ?, ?, ?, ?)',
                [$this->session, $h['seq'], (string)json_encode($h['reasons'], JSON_UNESCAPED_UNICODE), (string)json_encode($changed, JSON_UNESCAPED_UNICODE), $now]);
        }
        return array_map(fn($h) => $h + ['changed' => $changed], array_values($hit));
    }

    /** Решения, ждущие пересмотра: есть строка пересмотра и решение ещё не заменено. */
    public function pendingRevisits(): array
    {
        return array_map(static fn(array $r) => ['seq' => (int)$r['seq'], 'point' => (string)$r['decision_point'], 'reasons' => json_decode((string)$r['reasons'], true) ?: []],
            $this->mem->rows('SELECT v.seq, l.decision_point, v.reasons FROM rita_decision_revisit v JOIN rita_decision_log l ON l.session_id = v.session_id AND l.seq = v.seq
                WHERE v.session_id = ? AND l.superseded_by = 0 GROUP BY v.seq, l.decision_point, v.reasons ORDER BY v.seq', [$this->session]));
    }

    /** Допущение называет величину: имя целиком как отдельное слово (loads.F — и «F», и «loads.F»). */
    private static function mentions(string $text, string $param): bool
    {
        $short = (string)preg_replace('/^.*\./', '', $param);
        foreach (array_unique([$param, $short]) as $p) if ($p !== '' && preg_match('/(^|[^\p{L}\p{N}_.])' . preg_quote($p, '/') . '($|[^\p{L}\p{N}_])/u', $text)) return true;
        return false;
    }
}
