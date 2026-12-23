<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';

/**
 * Случай улучшения (Rita/ai-engineer/32 §10, 34 §2.7): постоянная append-only история улучшений. Наблюдаемый
 * дефект, минимальный воспроизводитель (ссылка на rita_error или rita_doubt), затронутые слои, baseline,
 * гипотезы причин, варианты, план проверки, результаты «до и после» на одном наборе входов, решение, откат,
 * побочные эффекты, ответственный и статус. Неудачный вариант остаётся частью истории.
 *
 * Решения (латинские коды) и статусы — структурные значения; человеческие подписи живут в данных отчёта.
 * Журнал только дополняется: строки не переписываются и не удаляются.
 */
final class RitaImprovementLoop
{
    private const DECISIONS = ['keep_baseline', 'adopt_challenger', 'rollback', 'defer'];
    private const KINDS = ['baseline', 'challenger'];

    public function __construct(private RitaMemory $mem) {}

    /** Открыть случай улучшения: дефект и воспроизводитель. → случай со статусом open. */
    public function open(array $in): array
    {
        $defect = trim((string)($in['defect'] ?? ''));
        if ($defect === '') throw new InvalidArgumentException('improvement: нужен defect — наблюдаемый дефект');
        $id = self::id('rimp');
        $this->mem->exec(
            'INSERT INTO rita_improvement_case (id, defect_ru, reproducer_ref, layers, baseline, hypotheses, alternatives, test_plan, decision, rollback_ref, side_effects, owner, status, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$id, $defect, (string)($in['reproducer_ref'] ?? ''), (string)($in['layers'] ?? ''),
             self::json((array)($in['baseline'] ?? [])), self::lines((array)($in['hypotheses'] ?? [])),
             self::lines((array)($in['alternatives'] ?? [])), self::lines((array)($in['test_plan'] ?? [])),
             'open', '', self::lines((array)($in['side_effects'] ?? [])), (string)($in['owner'] ?? ''), 'open', self::now(), 'improvement']
        );
        return $this->view($id);
    }

    /** Записать прогон на наборе входов (baseline или challenger) с метриками и вердиктом. Append-only. */
    public function report(string $caseId, array $run): array
    {
        if ($this->mem->value('SELECT id FROM rita_improvement_case WHERE id = ?', [$caseId]) === null)
            throw new InvalidArgumentException('improvement: случай не найден');
        $kind = (string)($run['candidate_kind'] ?? 'challenger');
        if (!in_array($kind, self::KINDS, true)) throw new InvalidArgumentException('improvement: candidate_kind baseline | challenger');
        $id = self::id('rrun');
        $this->mem->exec(
            'INSERT INTO rita_improvement_run (id, case_id, candidate_kind, dataset, seed, metrics_json, verdict, at, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$id, $caseId, $kind, (string)($run['dataset'] ?? ''), (string)($run['seed'] ?? ''), self::json((array)($run['metrics'] ?? [])), (string)($run['verdict'] ?? ''), self::now(), 'improvement']
        );
        return ['id' => $id, 'case_id' => $caseId, 'candidate_kind' => $kind, 'dataset' => (string)($run['dataset'] ?? ''),
            'seed' => (string)($run['seed'] ?? ''), 'metrics' => (array)($run['metrics'] ?? []), 'verdict' => (string)($run['verdict'] ?? '')];
    }

    /** Принять решение по случаю с основанием и ссылкой на откат. → обновлённый случай. */
    public function decide(string $caseId, string $decision, string $grounds, string $rollbackRef = ''): array
    {
        if (!in_array($decision, self::DECISIONS, true)) throw new InvalidArgumentException('improvement: неизвестное решение');
        if (trim($grounds) === '') throw new InvalidArgumentException('improvement: решение требует основания');
        $this->mem->exec('UPDATE rita_improvement_case SET decision = ?, rollback_ref = ?, status = ? WHERE id = ?', [$decision, $rollbackRef, 'decided', $caseId]);
        return $this->view($caseId);
    }

    /** Случай с прогонами. */
    public function view(string $id): array
    {
        $r = $this->mem->row('SELECT * FROM rita_improvement_case WHERE id = ?', [$id]);
        if ($r === null) throw new InvalidArgumentException('improvement: случай не найден');
        return ['id' => (string)$r['id'], 'defect' => (string)$r['defect_ru'], 'reproducer_ref' => (string)$r['reproducer_ref'],
            'layers' => (string)$r['layers'], 'baseline' => self::decode((string)$r['baseline']),
            'hypotheses' => self::lines(explode("\n", (string)$r['hypotheses'])), 'alternatives' => self::lines(explode("\n", (string)$r['alternatives'])),
            'test_plan' => self::lines(explode("\n", (string)$r['test_plan'])), 'decision' => (string)$r['decision'],
            'rollback_ref' => (string)$r['rollback_ref'], 'side_effects' => self::lines(explode("\n", (string)$r['side_effects'])),
            'owner' => (string)$r['owner'], 'status' => (string)$r['status'], 'at' => (string)$r['at'], 'runs' => $this->runs($id)];
    }

    /** Прогоны случая (append-only история). */
    public function runs(string $caseId): array
    {
        return array_map(static fn($r) => ['id' => (string)$r['id'], 'candidate_kind' => (string)$r['candidate_kind'], 'dataset' => (string)$r['dataset'],
            'seed' => (string)$r['seed'], 'metrics' => self::decode((string)$r['metrics_json']), 'verdict' => (string)$r['verdict'], 'at' => (string)$r['at']],
            $this->mem->rows('SELECT * FROM rita_improvement_run WHERE case_id = ? ORDER BY at, id', [$caseId]));
    }

    private static function lines(array $xs): string
    {
        $out = [];
        foreach ($xs as $x) { $x = trim((string)$x); if ($x !== '' && !in_array($x, $out, true)) $out[] = $x; }
        return implode("\n", $out);
    }

    private static function json(array $v): string { return (string)json_encode($v, JSON_UNESCAPED_UNICODE); }
    private static function decode(string $json): array { $d = json_decode($json, true); return is_array($d) ? $d : []; }
    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }
}
