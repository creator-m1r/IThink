<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaClaimGraph.php';

/**
 * Приём исследовательской нужды (Rita/ai-engineer/30 §4.1, 33 §5.1, 34 §2.1): незнание становится паспортом
 * пробела research-gap/1, а не выдумкой. Предмет, контекст, недостающие утверждения, последствия незнания,
 * требуемая точность, время и стоимость, критерии завершения и причина открытия. Лестница состояний E0–E7 и
 * нормы по умолчанию — строки данных rita_order (tbl research.state.map, research.default, research.risk);
 * в PHP только порядок работы. Переходы — append-only журнал rita_research_transition.
 */
final class RitaResearchIntake
{
    public function __construct(private RitaMemory $mem) {}

    /** Строки-данные одного словаря: значение → подпись, в порядке n. */
    private function order(string $tbl): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]) as $r)
            $out[(string)$r['key_name']] = (string)$r['dir'];
        return $out;
    }

    private function defaults(): array { return $this->order('research.default'); }

    /** Лестница состояний E0–E7 по порядку n: коды. */
    public function ladder(): array { return array_keys($this->order('research.state.map')); }

    /** Существующий статус-родственник для кода состояния (или ''). */
    public function relativeStatus(string $state): string { return $this->order('research.state.map')[$state] ?? ''; }

    /**
     * Открыть паспорт пробела: незнакомый предмет и причина открытия → research-gap/1 в состоянии E0_DISCOVERED.
     * Недостающие поля берутся из данных (research.default), а не зашиты в код.
     */
    public function open(array $in): array
    {
        $subject = trim((string)($in['subject'] ?? ''));
        if ($subject === '') throw new InvalidArgumentException('research.intake: нужен subject — предмет нужды в знании');
        $def = $this->defaults();
        $context = trim((string)($in['context'] ?? ''));
        $missing = $in['missing_claims'] ?? null;
        if (!is_array($missing)) $missing = explode('|', (string)($def['missing_claims'] ?? ''));
        $missing = self::lines(array_map(static fn($x) => (string)$x, $missing));
        $risk = trim((string)($in['risk_level'] ?? ''));
        $risks = $this->order('research.risk');
        if ($risk === '') $risk = array_key_first($risks) ?? 'medium';
        if (!isset($risks[$risk])) throw new InvalidArgumentException('research.intake: неизвестный risk_level');
        $precision = trim((string)($in['required_precision'] ?? ''));
        if ($precision === '') $precision = (string)($def['precision'] ?? '');
        $bIn = (array)($in['budget'] ?? []);
        $budget = [
            'time_s' => (int)($bIn['time_s'] ?? (int)($def['budget_time_s'] ?? 0)),
            'cost' => (float)($bIn['cost'] ?? (float)($def['budget_cost'] ?? 0)),
            'currency' => (string)($bIn['currency'] ?? (string)($def['budget_currency'] ?? '')),
        ];
        $criteria = self::lines(array_map(static fn($x) => (string)$x, (array)($in['acceptance_criteria'] ?? [])));
        $from = (array)($in['created_from'] ?? []);
        $created = ['kind' => (string)($from['kind'] ?? 'request'), 'ref' => (string)($from['ref'] ?? '')];
        $state = $this->ladder()[0] ?? 'E0_DISCOVERED';
        $id = self::id('rgap');
        $at = self::now();
        $this->mem->exec(
            'INSERT INTO rita_research_gap (id, subject, context, missing_claims, risk_level, required_precision, budget_time_s, budget_cost, budget_currency, acceptance_criteria, created_from_kind, created_from_ref, state, opened_at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$id, $subject, $context, implode("\n", $missing), $risk, $precision, $budget['time_s'], $budget['cost'], $budget['currency'], implode("\n", $criteria), $created['kind'], $created['ref'], $state, $at, 'research-intake']
        );
        $this->move($id, $state, 'open', (string)($in['actor'] ?? 'rita'), 'gap');
        return $this->view($id);
    }

    /** Паспорт пробела по id как research-gap/1. */
    public function view(string $id): ?array
    {
        $r = $this->mem->row('SELECT * FROM rita_research_gap WHERE id = ?', [$id]);
        return $r === null ? null : self::gapOf($r);
    }

    /** Открытые пробелы (state или предмет — фильтр). */
    public function list(array $filter = []): array
    {
        $where = []; $args = [];
        if (($filter['state'] ?? '') !== '') { $where[] = 'state = ?'; $args[] = $filter['state']; }
        if (($filter['subject'] ?? '') !== '') { $where[] = 'subject = ?'; $args[] = $filter['subject']; }
        return array_map([self::class, 'gapOf'], $this->mem->rows('SELECT * FROM rita_research_gap' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY opened_at, id', $args));
    }

    /** Предмет нужды по последнему пробелу: чем незнакома сущность. */
    public function subjectState(string $subject): string
    {
        return (string)($this->mem->value('SELECT state FROM rita_research_gap WHERE subject = ? ORDER BY opened_at DESC', [$subject]) ?? '');
    }

    /**
     * Перевести сущность в новое состояние E0–E7: механизм перехода с журналом причин живёт в графе утверждений
     * (RitaClaimGraph::moveLifecycle) — один закон перехода на весь исследовательский контур, без двойника.
     */
    public function move(string $entityRef, string $toState, string $grounds, string $actor, string $kind = 'gap', string $authority = 'A0'): array
    {
        return (new RitaClaimGraph($this->mem))->moveLifecycle($entityRef, $toState, $grounds, $actor, $kind, $authority);
    }

    /** Журнал переходов сущности (append-only, по порядку записи). */
    public function transitions(string $entityRef): array
    {
        return (new RitaClaimGraph($this->mem))->transitions($entityRef);
    }

    /** Паспорт пробела из строки памяти. */
    public static function gapOf(array $r): array
    {
        return ['schema' => 'research-gap/1', 'id' => (string)$r['id'], 'subject' => (string)$r['subject'],
            'context' => (string)$r['context'], 'missing_claims' => self::lines(explode("\n", (string)$r['missing_claims'])),
            'risk_level' => (string)$r['risk_level'], 'required_precision' => (string)$r['required_precision'],
            'budget' => ['time_s' => (int)$r['budget_time_s'], 'cost' => (float)$r['budget_cost'], 'currency' => (string)$r['budget_currency']],
            'acceptance_criteria' => self::lines(explode("\n", (string)$r['acceptance_criteria'])),
            'created_from' => ['kind' => (string)$r['created_from_kind'], 'ref' => (string)$r['created_from_ref']],
            'state' => (string)$r['state'], 'opened_at' => (string)$r['opened_at']];
    }

    private static function lines(array $xs): array
    {
        $out = [];
        foreach ($xs as $x) { $x = trim((string)$x); if ($x !== '' && !in_array($x, $out, true)) $out[] = $x; }
        return array_values($out);
    }

    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }
}
