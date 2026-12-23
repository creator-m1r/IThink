<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../ports/RitaPorts.php';
require_once __DIR__ . '/../RitaHeart.php';
require_once __DIR__ . '/RitaIndependentAudit.php';

/**
 * Главный инженер (регулятор S3 модели жизнеспособной системы, Rita/ai-engineer/07): один круг автономного
 * проектирования над сердцем Риты — по каскадам И1 (понимание задания) → И2 (синтез схем) → F1 (быстрый
 * прочностной расчёт) → И4 (пространственная сборка B-Rep) → F2 (тяжёлый трёхмерный сеточный расчёт) → И5
 * (выпуск ЕСКД). Каскады И1/И2/F1/ремонт/И5 зовутся только через порты реестра RitaPorts — закон слоёв
 * запрещает ядру звать competences/* напрямую (playbook, ловушка 15). И4 и F2 приходят свидетельством
 * клиентского слоя (JS-ядро B-Rep и стенд fea-headless.mjs): сам главный инженер их не считает, а сливает с
 * ответами решателей первого каскада. Итог — фронт недоминируемых вариантов (Парето) и сводка проверок.
 *
 *   run(task) — полный круг в пределах бюджета тактов сердца: распределяет такты по каскадам (доля share в
 *               данных), ведёт след каждого каскада, выбирает лучший вариант и (при составе изделия) выпускает ЕСКД
 *
 * Вход task: text|spec (задание), candidates (схемы И2, если синтез уже сделан), stage_evidence.i4/f2
 * (свидетельства И4/F2 по кандидату), bom_items (состав изделия для И5), budget, need, release.
 * Выход — rita-chief-cycle/1: состояние, кандидаты, фронт Парето, выбранный вариант, след каскадов и сводка.
 * Порядок, порты и русские названия каскадов — данные rita_chief_stage; нормы бюджета — rita_order chief.budget.
 */
final class RitaChiefEngineer
{
    private RitaPorts $ports;
    private RitaHeart $heart;
    private RitaIndependentAudit $audit;
    /** @var array<string, array{severity: string, title: string, advice: string}> */
    private array $healthRules = [];
    private string $healthRulesGen = '';

    /** @param (callable(): int)|null $clock */
    public function __construct(private RitaMemory $mem, private $clock = null, ?RitaPorts $ports = null, ?RitaHeart $heart = null)
    {
        $this->ports = $ports ?? new RitaPorts($mem);
        $this->heart = $heart ?? new RitaHeart($mem, $clock);
        $this->audit = new RitaIndependentAudit($mem);
    }

    private function now(): int { return $this->clock !== null ? (int)($this->clock)() : time(); }

    // ── Полный круг ────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Один круг главного инженера: пройти каскады по порядку, распределив такты сердца, и собрать rita-chief-cycle/1.
     * @param array{text?: string, spec?: array, candidates?: list<array>, stage_evidence?: array, bom_items?: array,
     *   budget?: int, need?: float, release?: array} $task
     */
    public function run(array $task): array
    {
        $started = $this->now();
        $budget = max(1, (int)($task['budget'] ?? $this->norm('budget', 24.0)));
        $need = (float)($task['need'] ?? $this->norm('need', 1.0));
        $work = [
            'task' => $task,
            'spec' => is_array($task['spec'] ?? null) ? $task['spec'] : null,
            'candidates' => self::inputCandidates($task),
            'results' => [],
            'pareto' => [],
            'infeasible' => [],
            'eskd' => null,
        ];
        $journal = [];
        $beats = 0;
        foreach ($this->stages() as $st) {
            $stage = (string)$st['stage'];
            if ($stage === 'i5') $work['audit'] = $this->runIndependentAudit($work, $task, $need);
            $left = $budget - $beats;
            if ($left <= 0 && $stage !== 'pareto') {
                $journal[] = self::entry($st, 0, 'budget_exhausted', [['code' => 'no_beats_left']]);
                continue;
            }
            $cap = (int)floor(((float)$st['share']) * $budget);
            $allow = min($left, max(1, $cap));
            [$work, $used, $outcome, $findings] = $this->heart->engineeringBeat(
                fn(): array => $this->stage($stage, $work, $allow, $need)
            );
            $beats += $used;
            $journal[] = self::entry($st, $used, $outcome, $findings);
        }
        $verdict = $this->verdict($work, $need, $journal);
        return [
            'format' => 'rita-chief-cycle/1',
            'state' => $verdict['state'],
            'budget' => $budget,
            'beats' => $beats,
            'spec' => $work['spec'],
            'branches' => count($work['candidates']),
            'candidates' => $this->candidateReport($work, $need),
            'pareto' => $work['pareto'],
            'chosen' => $verdict['chosen'],
            'stages' => $journal,
            'checks_summary' => $this->checksSummary($work),
            'infeasible' => $work['infeasible'],
            'eskd' => $this->eskdReport($work['eskd']),
            'audit' => $work['audit'] ?? ['format' => 'rita-independent-audit/1', 'state' => 'not_requested', 'passed' => null, 'checks' => [], 'summary' => ['total' => 0, 'passed' => 0, 'failed' => 0]],
            'algedonic' => $this->algedonic($work, $verdict, $journal, $need, $budget, $beats),
            'elapsed_s' => max(0, $this->now() - $started),
        ];
    }

    // ── Алгедонический канал (S5): сводка здоровья круга и мерила владельцу ─────────────────────────────────────

    /**
     * Прямой канал владельцу (регулятор S5, Rita/docs/72-VSM-RITA.md): непрочитанные сигналы тревоги о здоровье круга,
     * поднятые `run()`. Владелец или его окно читает их без повторного прогона.
     * @return list<array{id:int,severity:string,code:string,summary:string,metrics:array,created_at:int}>
     */
    public function signals(int $limit = 20): array
    {
        $limit = max(1, min(200, $limit));
        $out = [];
        foreach ($this->mem->rows("SELECT id, severity, code, summary_ru, metrics_json, created_at FROM rita_health_signal WHERE delivered = 0 ORDER BY id DESC LIMIT {$limit}") as $r) {
            $out[] = ['id' => (int)$r['id'], 'severity' => (string)$r['severity'], 'code' => (string)$r['code'],
                'summary' => (string)$r['summary_ru'], 'metrics' => json_decode((string)$r['metrics_json'], true) ?: [],
                'created_at' => (int)$r['created_at']];
        }
        return $out;
    }

    /** Отметить сигнал владельцу прочитанным. → число закрытых строк. */
    public function acknowledge(int $id): int { return $this->mem->exec('UPDATE rita_health_signal SET delivered = 1 WHERE id = ? AND delivered = 0', [$id]); }

    /**
     * Мерила круга (числа) и причины тревоги (коды), важность — из rita_health_rule. При важности не ниже порога
     * rita_order chief.health.alarm_severity сигнал записывается в rita_health_signal (прямой сигнал владельцу).
     */
    private function algedonic(array $work, array $verdict, array $journal, float $need, int $budget, int $beats): array
    {
        $metrics = $this->healthMetrics($work, $verdict, $need, $budget, $beats);
        $rules = $this->healthRuleTable();
        $severity = 'ok';
        $reasons = [];
        foreach ($this->healthCodes($work, $verdict, $journal, $need, $metrics) as $code) {
            $r = $rules[$code] ?? ['severity' => 'attention', 'title' => $code, 'advice' => ''];
            $reasons[] = ['code' => $code, 'severity' => $r['severity'], 'title' => $r['title'], 'advice' => $r['advice']];
            if (self::severityRank($r['severity']) > self::severityRank($severity)) $severity = $r['severity'];
        }
        $alarmAt = $this->healthNorm('alarm_severity', 'attention');
        $raise = $severity !== 'ok' && self::severityRank($severity) >= self::severityRank($alarmAt);
        $id = $raise ? $this->writeSignal($severity, $reasons, $metrics) : null;
        return ['format' => 'rita-algedonic/1', 'severity' => $severity, 'raise' => $raise, 'channel' => 'owner',
            'metrics' => $metrics, 'reasons' => $reasons, 'summary' => $this->healthSummary($reasons), 'signal_id' => $id];
    }

    /** @return array<string,mixed> Мерила круга: варианты, проверки, запас, аудит, такты, выпуск, состояние. */
    private function healthMetrics(array $work, array $verdict, float $need, int $budget, int $beats): array
    {
        $viable = 0;
        $checked = 0;
        foreach (array_keys($work['candidates']) as $cid) {
            if ($this->isValid($work, $cid, $need)) $viable++;
            if (($work['results'][$cid] ?? []) !== []) $checked++;
        }
        $cs = $this->checksSummary($work);
        $chosen = $verdict['chosen'] === null ? null : (string)$verdict['chosen'];
        return [
            'state' => (string)($verdict['state'] ?? ''),
            'candidates' => count($work['candidates']),
            'viable' => $viable,
            'checked' => $checked,
            'pareto' => count($work['pareto']),
            'checks_total' => (int)$cs['total'],
            'checks_failed' => (int)$cs['failed'],
            'min_safety' => $cs['min_safety'],
            'chosen_safety' => $chosen === null ? null : $this->candidateSafety($work, $chosen),
            'audit' => (string)($work['audit']['state'] ?? 'not_requested'),
            'infeasible' => count($work['infeasible']),
            'beats' => $beats,
            'budget' => $budget,
            'beats_left' => max(0, $budget - $beats),
            'released' => $work['eskd'] !== null ? 1 : 0,
        ];
    }

    /** @param array<string,mixed> $m @return list<string> Коды причин тревоги по свершившимся событиям круга. */
    private function healthCodes(array $work, array $verdict, array $journal, float $need, array $m): array
    {
        $codes = [];
        if ($m['infeasible'] > 0) $codes[] = 'infeasible_norms';
        foreach ($journal as $j) {
            if ((int)($j['required'] ?? 0) !== 1) continue;
            $o = (string)($j['outcome'] ?? '');
            if ($o === 'port_absent') $codes[] = 'port_absent';
            elseif (in_array($o, ['failed', 'spec_missing'], true)) $codes[] = 'stage_failed';
            elseif (in_array($o, ['budget_exhausted', 'budget_cut'], true)) $codes[] = 'budget_exhausted';
        }
        if (in_array((string)$m['audit'], ['failed', 'insufficient_evidence'], true)) $codes[] = 'audit_blocked';
        if ($m['candidates'] === 0) $codes[] = 'no_candidates';
        elseif ($m['viable'] === 0) $codes[] = 'no_viable_candidate';
        elseif ($m['chosen_safety'] !== null && $m['chosen_safety'] < $need * (float)$this->healthNorm('safety_comfort', '1.15')) $codes[] = 'thin_margin';
        $bom = $work['task']['bom_items'] ?? null;
        if (is_array($bom) && $work['eskd'] === null && $m['viable'] > 0
            && !in_array((string)$m['audit'], ['failed', 'insufficient_evidence'], true)) $codes[] = 'unreleased';
        if ($m['beats'] >= $m['budget'] && !in_array((string)$m['state'], ['done', 'repaired'], true)) $codes[] = 'budget_exhausted';
        return array_values(array_unique($codes));
    }

    /** @return array<string, array{severity: string, title: string, advice: string}> Правила тревоги из rita_health_rule. */
    private function healthRuleTable(): array
    {
        $gen = $this->mem->tableGen('rita_health_rule');
        if ($gen === $this->healthRulesGen) return $this->healthRules;
        $this->healthRulesGen = $gen;
        $this->healthRules = [];
        foreach ($this->mem->rows('SELECT code, severity, title_ru, advice_ru FROM rita_health_rule ORDER BY ord DESC') as $r) {
            $this->healthRules[(string)$r['code']] = ['severity' => (string)$r['severity'], 'title' => (string)$r['title_ru'], 'advice' => (string)$r['advice_ru']];
        }
        return $this->healthRules;
    }

    /** @param list<array{code:string,severity:string,title:string,advice:string}> $reasons */
    private function healthSummary(array $reasons): string
    {
        if ($reasons === []) return (string)($this->healthRuleTable()['ok']['title'] ?? 'ok');
        return implode('; ', array_map(static fn(array $r): string => (string)$r['title'], $reasons));
    }

    /** @param list<array{code:string,severity:string,title:string,advice:string}> $reasons @param array<string,mixed> $metrics */
    private function writeSignal(string $severity, array $reasons, array $metrics): int
    {
        $id = (int)$this->mem->value('SELECT COALESCE(MAX(id), 0) + 1 FROM rita_health_signal');
        $this->mem->exec('INSERT INTO rita_health_signal (id, severity, code, summary_ru, metrics_json, delivered, created_at, source) VALUES (?, ?, ?, ?, ?, 0, ?, ?)',
            [$id, $severity, implode(',', array_map(static fn(array $r): string => (string)$r['code'], $reasons)),
            $this->healthSummary($reasons), json_encode($metrics, JSON_UNESCAPED_UNICODE), $this->now(), 'kb:99-chief-engineer']);
        return $id;
    }

    private static function severityRank(string $severity): int { return $severity === 'pain' ? 2 : ($severity === 'attention' ? 1 : 0); }

    /** Норма алгедонического канала из rita_order chief.health (умолчание — только если строки нет). */
    private function healthNorm(string $key, string $default): string
    {
        $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'chief.health' AND version = 1 AND key_name = ?", [$key]);
        return $v === null || $v === '' ? $default : (string)$v;
    }

    /** @return array{0: array, 1: int, 2: string, 3: list<array>} [работа, тактов, исход каскада, замечания] */
    private function stage(string $stage, array $work, int $allow, float $need): array
    {
        return match ($stage) {
            'i1' => $this->stageSpec($work),
            'i2' => $this->stageSynthesize($work, $allow),
            'f1' => $this->stageChecks($work, $allow),
            'i4', 'f2' => $this->stageEvidence($work, $stage),
            'repair' => $this->stageRepair($work, $allow, $need),
            'pareto' => $this->stagePareto($work, $need),
            'i5' => $this->stageEskd($work, $allow, $need),
            default => [$work, 0, 'unknown_stage', [['code' => 'unknown_stage', 'stage' => $stage]]],
        };
    }

    // ── Каскад И1: разбор задания в СИ (порт eng.spec) ────────────────────────────────────────────────────────

    private function stageSpec(array $work): array
    {
        if ($work['spec'] !== null) return [$work, 0, 'given', []];
        $text = trim((string)($work['task']['text'] ?? ''));
        if ($text === '') return [$work, 0, 'spec_missing', [['code' => 'no_spec_source']]];
        if (!$this->has('eng.spec')) return [$work, 0, 'port_absent', [['code' => 'port_absent', 'port' => 'eng.spec']]];
        $out = $this->call('eng.spec', ['text' => $text]);
        if (isset($out['__error'])) return [$work, 1, 'failed', [['code' => 'spec_failed', 'error' => $out['__error']]]];
        $work['spec'] = is_array($out['spec'] ?? null) ? $out['spec'] : null;
        $findings = [];
        foreach ((array)($out['conflicts'] ?? []) as $_) $findings[] = ['code' => 'spec_conflict'];
        foreach ((array)($out['questions'] ?? []) as $_) $findings[] = ['code' => 'spec_question'];
        return [$work, 1, $work['spec'] === null ? 'spec_missing' : 'done', $findings];
    }

    // ── Каскад И2: синтез схем (порт eng.synth или готовый список кандидатов) ─────────────────────────────────

    private function stageSynthesize(array $work, int $allow): array
    {
        if ($work['candidates'] !== []) return [$work, 0, 'given', []];
        if ($work['spec'] === null) return [$work, 0, 'spec_missing', [['code' => 'synth_needs_spec']]];
        if (!$this->has('eng.synth')) return [$work, 0, 'port_absent', [['code' => 'port_absent', 'port' => 'eng.synth']]];
        $out = $this->call('eng.synth', ['spec' => $work['spec'], 'budget' => $allow]);
        if (isset($out['__error'])) return [$work, 1, 'failed', [['code' => 'synth_failed', 'error' => $out['__error']]]];
        $work['candidates'] = self::inputCandidates(['candidates' => (array)($out['candidates'] ?? [])]);
        return [$work, 1, $work['candidates'] === [] ? 'no_candidates' : 'done',
            $work['candidates'] === [] ? [['code' => 'no_candidates']] : []];
    }

    // ── Каскад F1: быстрый прочностной расчёт (порты solver.*) ────────────────────────────────────────────────

    private function stageChecks(array $work, int $allow): array
    {
        $used = 0;
        $findings = [];
        foreach (array_keys($work['candidates']) as $cid) {
            foreach ((array)($work['candidates'][$cid]['checks'] ?? []) as $k => $chk) {
                if ($used >= $allow) { $findings[] = ['code' => 'budget_cut', 'candidate' => $cid]; return [$work, $used, 'budget_cut', $findings]; }
                $f = $this->oneCheck($work, $cid, $k, is_array($chk) ? $chk : []);
                $used++;
                if ($f !== null) $findings[] = $f;
            }
        }
        return [$work, $used, $used === 0 ? 'no_checks' : 'checked', $findings];
    }

    /** Одна проверка кандидата через порт solver.*; → замечание (нарушение/ошибка) или null. */
    private function oneCheck(array &$work, string $cid, int|string $k, array $chk): ?array
    {
        $port = (string)($chk['port'] ?? '');
        $scene = is_array($chk['scene'] ?? null) ? $chk['scene'] : (is_array($chk['input'] ?? null) ? $chk['input'] : []);
        if ($port === '' || !str_starts_with($port, 'solver.') || !$this->has($port)) {
            $work['results'][$cid]['checks'][$k] = ['port' => $port, 'ok' => false, 'error' => 'port_absent'];
            return ['code' => 'check_port_absent', 'candidate' => $cid, 'check' => (string)$k, 'port' => $port];
        }
        $out = $this->call($port, ['scene' => $scene]);
        if (isset($out['__error'])) {
            $work['results'][$cid]['checks'][$k] = ['port' => $port, 'ok' => false, 'error' => $out['__error']];
            return ['code' => 'check_failed', 'candidate' => $cid, 'check' => (string)$k, 'port' => $port, 'error' => $out['__error']];
        }
        // Перебор подбора профиля (attempts) — отвергнутые лёгкие сечения с passed = false, а не нарушения выбранного.
        $checks = self::scanChecks(array_diff_key($out, ['attempts' => true]));
        $failed = self::failedChecks($checks);
        $ok = ($out['ok'] ?? true) !== false && $failed === [];
        $entry = ['port' => $port, 'ok' => $ok, 'safety' => self::minSafety($out, $checks)];
        if ($failed !== []) $entry['failures'] = $failed;
        $work['results'][$cid]['checks'][$k] = $entry;
        if (!$ok) return ['code' => 'violation', 'candidate' => $cid, 'check' => (string)$k, 'port' => $port, 'failures' => count($failed)];
        return null;
    }

    // ── Каскады И4/F2: свидетельства клиентского слоя (B-Rep и 3D МКЭ) ────────────────────────────────────────

    private function stageEvidence(array $work, string $key): array
    {
        $ev = $work['task']['stage_evidence'][$key] ?? null;
        if (!is_array($ev)) return [$work, 0, 'no_evidence', [['code' => 'no_evidence', 'stage' => $key]]];
        $merged = 0;
        $findings = [];
        foreach (array_keys($work['candidates']) as $cid) {
            if (!is_array($ev[$cid] ?? null)) continue;
            $work['results'][$cid][$key] = $ev[$cid];
            $merged++;
            if ($key === 'i4') {
                $clash = self::clashOf($ev[$cid]);
                if ($clash > 0) $findings[] = ['code' => 'clash', 'candidate' => $cid, 'clash' => $clash];
            } else {
                $s = self::num($ev[$cid]['minSafetyFactor'] ?? null);
                if ($s !== null && $s < 1.0) $findings[] = ['code' => 'fea_low_safety', 'candidate' => $cid, 'safety' => $s];
            }
        }
        return [$work, $merged > 0 ? 1 : 0, $merged > 0 ? 'merged' : 'no_evidence', $findings];
    }

    // ── Каскад ремонта: разбор отказов (порт eng.repair) ──────────────────────────────────────────────────────

    private function stageRepair(array $work, int $allow, float $need): array
    {
        $bad = [];
        foreach (array_keys($work['candidates']) as $cid) if (!$this->isValid($work, $cid, $need)) $bad[] = $cid;
        if ($bad === []) return [$work, 0, 'nothing_to_repair', []];
        if (!$this->has('eng.repair')) return [$work, 0, 'port_absent',
            [['code' => 'port_absent', 'port' => 'eng.repair', 'candidates' => count($bad)]]];
        $used = 0;
        $findings = [];
        foreach ($bad as $cid) {
            if ($used >= $allow) { $findings[] = ['code' => 'budget_cut', 'candidate' => $cid]; break; }
            $out = $this->call('eng.repair', ['candidate' => $work['candidates'][$cid], 'violations' => $this->violationsOf($work, $cid), 'history' => []]);
            $used++;
            if (isset($out['__error'])) { $findings[] = ['code' => 'repair_failed', 'candidate' => $cid, 'error' => $out['__error']]; continue; }
            $level = (int)($out['level'] ?? 0);
            $work['results'][$cid]['repair'] = ['level' => $level, 'proof_infeasible' => (bool)($out['proof_infeasible'] ?? false)];
            if (!empty($out['proof_infeasible'])) {
                $work['infeasible'][] = ['candidate' => $cid, 'proof' => $out['proof_infeasible']];
                $findings[] = ['code' => 'infeasible', 'candidate' => $cid];
            }
            $patch = $out['patched_candidate'] ?? null;
            if (is_array($patch)) {
                $pid = (string)($patch['id'] ?? ($cid . ':r'));
                $patch['id'] = $pid;
                $work['candidates'][$pid] = $patch;
                $work['results'][$pid]['repaired_from'] = $cid;
                $findings[] = ['code' => 'patched', 'candidate' => $cid, 'patched' => $pid, 'level' => $level];
                foreach ((array)($patch['checks'] ?? []) as $k => $chk) {
                    if ($used >= $allow) break;
                    $f = $this->oneCheck($work, $pid, $k, is_array($chk) ? $chk : []);
                    $used++;
                    if ($f !== null) $findings[] = $f + ['after_repair' => true];
                }
            }
        }
        return [$work, $used, 'repaired', $findings];
    }

    // ── Каскад Парето: недоминируемые варианты для человека ───────────────────────────────────────────────────

    private function stagePareto(array $work, float $need): array
    {
        $work['pareto'] = $this->paretoFront($work, $need);
        return [$work, 0, $work['pareto'] === [] ? 'empty' : 'front', []];
    }

    // ── Каскад И5: выпуск ЕСКД (порт eng.eskd) ────────────────────────────────────────────────────────────────

    private function stageEskd(array $work, int $allow, float $need): array
    {
        if (($work['audit']['state'] ?? 'not_requested') === 'failed' || ($work['audit']['state'] ?? '') === 'insufficient_evidence')
            return [$work, 0, 'audit_blocked', [['code' => 'independent_audit_required']]];
        $bom = $work['task']['bom_items'] ?? null;
        if (!is_array($bom)) return [$work, 0, 'eskd_skipped', [['code' => 'no_bom']]];
        if (!$this->has('eng.eskd')) return [$work, 0, 'port_absent', [['code' => 'port_absent', 'port' => 'eng.eskd']]];
        $in = ['bom_items' => $bom];
        if ($work['spec'] !== null) $in['spec'] = $work['spec'];
        $cid = $this->bestCandidate($work, $need);
        if ($cid !== null) {
            $in['candidate'] = $work['candidates'][$cid];
            $in['solver_results'] = $work['results'][$cid];
        }
        if (is_array($work['task']['release'] ?? null)) $in['release'] = $work['task']['release'];
        $out = $this->call('eng.eskd', $in);
        if (isset($out['__error'])) return [$work, 1, 'failed', [['code' => 'eskd_failed', 'error' => $out['__error']]]];
        $work['eskd'] = $out;
        return [$work, 1, 'released', []];
    }

    // ── Разбор состояния и сводка ─────────────────────────────────────────────────────────────────────────────

    /** Кандидат признан годным: он проверен, все проверки пройдены, нет столкновений и запас не ниже нужного. */
    private function isValid(array $work, string $cid, float $need): bool
    {
        // Синтез сам пометил схему неготовой (нехватка момента, нет стыковки портов) — на фронт она не идёт.
        if (($work['candidates'][$cid]['ok'] ?? null) === false) return false;
        $r = $work['results'][$cid] ?? null;
        if (!is_array($r) || $r === []) return false;
        if ((array)($r['checks'] ?? []) === [] && !isset($r['i4']) && !isset($r['f2'])) return false;
        foreach ((array)($r['checks'] ?? []) as $c) if (($c['ok'] ?? false) !== true) return false;
        if (self::clashOf($r['i4'] ?? null) > 0) return false;
        $fea = self::num($r['f2']['minSafetyFactor'] ?? null);
        return $fea === null || $fea >= $need;
    }

    private function violationsOf(array $work, string $cid): array
    {
        $r = $work['results'][$cid] ?? [];
        $v = [];
        foreach ((array)($r['checks'] ?? []) as $k => $c) {
            if (($c['ok'] ?? false) === true) continue;
            $v[] = ['kind' => 'solver', 'port' => (string)($c['port'] ?? ''), 'check' => (string)$k]
                + (isset($c['failures']) ? ['failures' => $c['failures']] : [])
                + (isset($c['error']) ? ['error' => $c['error']] : []);
        }
        $clash = self::clashOf($r['i4'] ?? null);
        if ($clash > 0) $v[] = ['kind' => 'clash', 'clash' => $clash];
        $fea = self::num($r['f2']['minSafetyFactor'] ?? null);
        if ($fea !== null && $fea < 1.0) $v[] = ['kind' => 'fea', 'safety' => $fea];
        return $v;
    }

    private function candidateSafety(array $work, string $cid): ?float
    {
        $r = $work['results'][$cid] ?? [];
        $s = null;
        foreach ((array)($r['checks'] ?? []) as $c) { $x = self::num($c['safety'] ?? null); if ($x !== null) $s = $s === null ? $x : min($s, $x); }
        $x = self::num($r['f2']['minSafetyFactor'] ?? null);
        if ($x !== null) $s = $s === null ? $x : min($s, $x);
        return $s;
    }

    /** Лучший вариант: сперва годный, затем наименьшая масса, затем наибольший запас. */
    private function bestCandidate(array $work, float $need): ?string
    {
        $best = null;
        $bestKey = null;
        foreach (array_keys($work['candidates']) as $cid) {
            $valid = $this->isValid($work, $cid, $need) ? 0 : 1;
            $mass = self::num($work['candidates'][$cid]['metrics']['mass_kg'] ?? null) ?? INF;
            $safety = $this->candidateSafety($work, $cid) ?? 0.0;
            $key = [$valid, $mass, -$safety];
            if ($bestKey === null || self::cmp($key, $bestKey) < 0) { $bestKey = $key; $best = $cid; }
        }
        return $best;
    }

    /** Недоминируемые варианты по осям «масса и цена меньше, запас больше» (фронт Парето). */
    private function paretoFront(array $work, float $need): array
    {
        $pts = [];
        foreach (array_keys($work['candidates']) as $cid) {
            if (!$this->isValid($work, $cid, $need)) continue;
            $c = $work['candidates'][$cid];
            $mass = self::num($c['metrics']['mass_kg'] ?? null);
            $cost = self::num($c['metrics']['cost_rel'] ?? null);
            $safety = $this->candidateSafety($work, $cid);
            if ($mass === null || $cost === null || $safety === null) continue;
            $pts[] = ['id' => $cid, 'title' => (string)($c['title'] ?? ''), 'mass_kg' => $mass, 'cost_rel' => $cost,
                'min_safety' => $safety, 'clash' => self::clashOf($work['results'][$cid]['i4'] ?? null)];
        }
        $front = [];
        foreach ($pts as $a) {
            foreach ($pts as $b) {
                if ($b['id'] === $a['id']) continue;
                $le = $b['mass_kg'] <= $a['mass_kg'] && $b['cost_rel'] <= $a['cost_rel'] && $b['min_safety'] >= $a['min_safety'];
                $lt = $b['mass_kg'] < $a['mass_kg'] || $b['cost_rel'] < $a['cost_rel'] || $b['min_safety'] > $a['min_safety'];
                if ($le && $lt) continue 2;
            }
            $front[] = $a;
        }
        usort($front, static fn(array $x, array $y): int => ($x['mass_kg'] <=> $y['mass_kg']) ?: ($x['cost_rel'] <=> $y['cost_rel']));
        return array_slice($front, 0, max(1, (int)$this->norm('max_exposed', 5.0)));
    }

    private function candidateReport(array $work, float $need): array
    {
        $out = [];
        foreach (array_keys($work['candidates']) as $cid) {
            $c = $work['candidates'][$cid];
            $state = $this->isValid($work, $cid, $need) ? 'valid' : (($work['results'][$cid] ?? []) === [] ? 'unchecked' : 'violated');
            $out[] = ['id' => $cid, 'title' => (string)($c['title'] ?? ''),
                'mass_kg' => self::num($c['metrics']['mass_kg'] ?? null),
                'cost_rel' => self::num($c['metrics']['cost_rel'] ?? null),
                'min_safety' => $this->candidateSafety($work, $cid),
                'clash' => self::clashOf($work['results'][$cid]['i4'] ?? null),
                'state' => $state, 'violations' => $this->violationsOf($work, $cid),
                'repair' => $work['results'][$cid]['repair'] ?? null,
                'repaired_from' => $work['results'][$cid]['repaired_from'] ?? null];
        }
        return $out;
    }

    private function checksSummary(array $work): array
    {
        $total = 0; $passed = 0; $min = null;
        foreach ($work['results'] as $r) {
            foreach ((array)($r['checks'] ?? []) as $c) {
                $total++;
                if (($c['ok'] ?? false) === true) $passed++;
                $x = self::num($c['safety'] ?? null);
                if ($x !== null) $min = $min === null ? $x : min($min, $x);
            }
        }
        return ['total' => $total, 'passed' => $passed, 'failed' => $total - $passed, 'min_safety' => $min];
    }

    /** @param list<array> $journal */
    private function verdict(array $work, float $need, array $journal): array
    {
        if ($work['candidates'] === []) return ['state' => 'insufficient_input', 'chosen' => null];
        if ($work['infeasible'] !== []) return ['state' => 'infeasible', 'chosen' => null];
        if (in_array($work['audit']['state'] ?? 'not_requested', ['failed', 'insufficient_evidence'], true)) return ['state' => 'blocked', 'chosen' => null];
        $chosen = $this->bestCandidate($work, $need);
        if ($chosen !== null && $this->isValid($work, $chosen, $need)) {
            return ['state' => $this->anyRepaired($work) ? 'repaired' : 'done', 'chosen' => $chosen];
        }
        foreach ($journal as $j) {
            if ((int)($j['required'] ?? 0) === 1 && in_array((string)$j['outcome'], ['port_absent', 'failed', 'spec_missing'], true))
                return ['state' => 'blocked', 'chosen' => null];
        }
        return ['state' => 'blocked', 'chosen' => $chosen];
    }

    private function anyRepaired(array $work): bool
    {
        foreach ($work['results'] as $r) if (isset($r['repaired_from'])) return true;
        return false;
    }

    private function runIndependentAudit(array $work, array $task, float $need): array
    {
        $cid = $this->bestCandidate($work, $need);
        $candidate = $cid === null ? [] : (array)($work['candidates'][$cid] ?? []);
        $audit = is_array($task['audit'] ?? null) ? $task['audit'] : (is_array($candidate['audit'] ?? null) ? $candidate['audit'] : []);
        return $this->audit->audit($audit);
    }

    private function eskdReport(mixed $eskd): ?array
    {
        if (!is_array($eskd)) return null;
        $rows = 0;
        foreach ((array)($eskd['sections'] ?? []) as $s) $rows += count((array)($s['rows'] ?? []));
        return ['schema' => (string)($eskd['schema'] ?? ''), 'rows' => $rows,
            'calc_note' => isset($eskd['calc_note']), 'release' => isset($eskd['release']),
            'issues' => count((array)($eskd['issues'] ?? []))];
    }

    // ── Данные и общие вспомогательные ────────────────────────────────────────────────────────────────────────

    /** @return list<array> Каскады в порядке хода (rita_chief_stage), данные базы знаний. */
    private function stages(): array
    {
        return $this->mem->rows("SELECT stage, port, origin, ord, share, required, title_ru FROM rita_chief_stage ORDER BY ord, stage");
    }

    private function norm(string $key, float $default): float
    {
        $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'chief.budget' AND version = 1 AND key_name = ?", [$key]);
        return $v === null || $v === '' ? $default : (float)$v;
    }

    private function has(string $port): bool { return array_key_exists($port, RitaPorts::MAP); }

    /** Вызов порта с защитой: ошибка каскада не рушит круг, а становится замечанием следа. */
    private function call(string $port, array $in): array
    {
        try { $out = $this->ports->port($port)->call($in); }
        catch (Throwable $e) { return ['__error' => get_class($e)]; }
        return is_array($out) ? $out : ['__error' => 'bad_output'];
    }

    private static function entry(array $st, int $beats, string $outcome, array $findings): array
    {
        return ['stage' => (string)$st['stage'], 'title' => (string)$st['title_ru'], 'port' => (string)$st['port'],
            'origin' => (string)$st['origin'], 'required' => (int)$st['required'], 'beats' => $beats,
            'outcome' => $outcome, 'findings' => array_values($findings)];
    }

    /** Кандидаты из входа или из ответа синтеза: с ключом-именем, чтобы след совпадал с адресом. */
    private static function inputCandidates(array $task): array
    {
        $out = [];
        foreach ((array)($task['candidates'] ?? []) as $i => $c) {
            if (!is_array($c)) continue;
            $id = (string)($c['id'] ?? ('cand:' . ($i + 1)));
            $c['id'] = $id;
            if (!array_key_exists('title', $c)) $c['title'] = '';
            $out[$id] = $c;
        }
        return $out;
    }

    /** Проверки предельных состояний в ответе решателя: любые записи с булевым «passed». */
    private static function scanChecks(array $node, array $out = []): array
    {
        foreach ($node as $v) {
            if (!is_array($v)) continue;
            if (array_key_exists('passed', $v) && is_bool($v['passed']))
                $out[] = ['kind' => (string)($v['kind'] ?? ''), 'passed' => $v['passed'], 'safety' => self::num($v['safety_factor'] ?? null)];
            $out = self::scanChecks($v, $out);
        }
        return $out;
    }

    private static function failedChecks(array $checks): array
    {
        $f = [];
        foreach ($checks as $c) if (($c['passed'] ?? true) === false) $f[] = (string)$c['kind'];
        return array_values(array_unique($f));
    }

    private static function minSafety(array $out, array $checks): ?float
    {
        $s = null;
        foreach ($checks as $c) { $x = self::num($c['safety'] ?? null); if ($x !== null) $s = $s === null ? $x : min($s, $x); }
        foreach (['min_safety', 'minSafetyFactor', 'safety_factor'] as $k) {
            $x = self::num($out[$k] ?? null);
            if ($x !== null) $s = $s === null ? $x : min($s, $x);
        }
        return $s;
    }

    private static function num(mixed $v): ?float { return is_numeric($v) ? (float)$v : null; }

    private static function clashOf(mixed $ev): int
    {
        if (!is_array($ev)) return 0;
        foreach (['clash', 'clashes', 'clash_count', 'intersections'] as $k) if (isset($ev[$k]) && is_numeric($ev[$k])) return (int)$ev[$k];
        if (isset($ev['pairs']) && is_array($ev['pairs'])) return count($ev['pairs']);
        return 0;
    }

    /** Сравнение кортежей равной длины слева направо. */
    private static function cmp(array $a, array $b): int
    {
        foreach ($a as $i => $x) {
            $y = $b[$i] ?? 0;
            if ($x < $y) return -1;
            if ($x > $y) return 1;
        }
        return 0;
    }
}
