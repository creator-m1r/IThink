<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/knowledge/research/RitaResearchIntake.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaClaimGraph.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaSourceGateway.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaEntityModelBuilder.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaEntityQualification.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaImprovementLoop.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaResearchVerify.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaResearchVerifyCalibration.php';
require_once dirname(__DIR__) . '/knowledge/research/RitaResearchMemory.php';

/**
 * Порт исследовательского контура (Rita/ai-engineer/30, 31, 33; 34 §3): незнакомое не выдумывается, а становится
 * паспортом пробела (research.intake → research-gap/1), собираются свидетельства с происхождением
 * (research.evidence → evidence-package/1) и растёт кандидатная модель сущности (research.model → entity-model/1).
 * Формальные ворота допуска — тоже здесь; перенос в постоянную память порт всегда отказывает (свободный контур
 * не пишет в постоянную память, П-246). Назначение и область — строки контракта (данные), а не PHP.
 */
final class ResearchPort extends RitaPort
{
    public const NAME = 'research';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['action' => 'string', 'payload' => 'array'];
    public const OUT = 'research-gap';
    public const SAMPLE = ['action' => 'intake', 'payload' => []];
    public const FILES = [
        'Rita/brain/knowledge/research/RitaResearchIntake.php', 'Rita/brain/knowledge/research/RitaClaimGraph.php',
        'Rita/brain/knowledge/research/RitaSourceGateway.php', 'Rita/brain/knowledge/research/RitaEntityModelBuilder.php',
        'Rita/brain/knowledge/research/RitaEntityQualification.php', 'Rita/brain/knowledge/research/RitaImprovementLoop.php',
        'Rita/brain/knowledge/research/RitaResearchVerify.php',
        'Rita/brain/knowledge/research/RitaResearchVerifyCalibration.php',
        'Rita/brain/knowledge/research/RitaResearchConfidence.php',
        'Rita/brain/knowledge/research/RitaResearchMemory.php',
        'Rita/brain/knowledge/RitaCandidateStore.php',
        'Rita/kb/99-research.sql', 'Rita/kb/99-research-verify.sql', 'Rita/contracts/research-gap.json', 'Rita/contracts/research-evidence.json',
        'Rita/contracts/research-model.json', 'Rita/contracts/research-proposal.json', 'Rita/contracts/research-verify.json',
        'Rita/tests/rita-research-contracts.test.mjs',
        'Rita/tests/rita-research-claims.test.mjs', 'Rita/tests/rita-research-intake.test.mjs',
        'Rita/tests/rita-research-models.test.mjs',
        'Rita/tests/rita-research-qualify.test.mjs', 'Rita/tests/rita-research-verify.test.mjs',
        'Rita/ai-engineer/33-IMPLEMENTATION-AND-ACCEPTANCE-PLAN.md', 'Rita/ai-engineer/34-R0-INVENTORY.md',
    ];
    /** Действия порта, за которыми закреплён контракт выхода. */
    private const CONTRACT = ['intake' => 'research-gap', 'evidence' => 'research-evidence', 'document' => 'research-evidence',
        'model' => 'research-model', 'proposal' => 'research-proposal', 'verify' => 'research-verify'];

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/research-gap.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }

    /** Пример входа — строка данных port.sample; картина мира при проверке не меняется. */
    public function selfCheck(): array
    {
        $subject = (string)($this->ctx->mem->value("SELECT dir FROM rita_order WHERE tbl = 'port.sample' AND version = 1 AND key_name = 'research'") ?? '');
        $in = ['action' => 'intake', 'payload' => ['subject' => $subject]];
        $bad = static::checkIn($in);
        if ($bad !== []) return $bad;
        return RitaContract::check(static::OUT, $this->run($in));
    }

    /** Вызов модуля через порт: у каждого действия свой контракт выхода. */
    public function call(array $in): mixed
    {
        if (RitaContract::strict()) {
            $bad = static::checkIn($in);
            if ($bad !== []) throw new InvalidArgumentException('порт ' . static::NAME . ': ' . implode('; ', $bad));
        }
        $out = $this->run($in);
        $contract = self::CONTRACT[strtolower(trim((string)($in['action'] ?? '')))] ?? null;
        return $contract === null ? $out : RitaContract::guard($contract, $out);
    }

    protected function run(array $in): mixed
    {
        $action = strtolower(trim((string)($in['action'] ?? '')));
        $p = (array)($in['payload'] ?? []);
        $mem = $this->ctx->mem;
        return match ($action) {
            'intake' => (new RitaResearchIntake($mem))->open($p),
            'claim' => (new RitaClaimGraph($mem))->add((string)($p['gap_id'] ?? ''), (array)($p['claims'] ?? [])),
            'claim.view' => (new RitaClaimGraph($mem))->view((string)($p['claim_id'] ?? '')),
            'claim.evidence' => (new RitaClaimGraph($mem))->evidence((string)($p['claim_id'] ?? '')),
            'claim.provenance' => (new RitaClaimGraph($mem))->provenance((array)($p['source_ids'] ?? [])),
            'claim.independence' => (new RitaClaimGraph($mem))->independence((array)($p['source_ids'] ?? [])),
            'claim.recheck' => (new RitaClaimGraph($mem))->recheck((string)($p['claim_id'] ?? '')),
            'claim.history' => (new RitaClaimGraph($mem))->history((string)($p['claim_id'] ?? '')),
            'claim.can' => (new RitaClaimGraph($mem))->canMove((string)($p['from'] ?? ''), (string)($p['to'] ?? '')),
            'claim.from_candidate' => (new RitaClaimGraph($mem))->fromCandidate((string)($p['gap_id'] ?? ''), (array)($p['candidate'] ?? []), (array)($p['claim'] ?? [])),
            'evidence' => (new RitaSourceGateway($mem))->intake($p),
            'document' => (new RitaSourceGateway($mem))->document($p),
            'proposal' => (new RitaSourceGateway($mem))->proposal($p),
            'budget' => (new RitaSourceGateway($mem))->budget((string)($p['gap_id'] ?? '')),
            'calls' => (new RitaSourceGateway($mem))->calls((string)($p['gap_id'] ?? '')),
            'model' => (new RitaEntityModelBuilder($mem))->build($p),
            'model.view' => (new RitaEntityModelBuilder($mem))->view((string)($p['entity_id'] ?? ''), (int)($p['revision'] ?? 0)),
            'model.candidates' => (new RitaEntityModelBuilder($mem))->candidates((string)($p['entity_id'] ?? '')),
            'model.competing' => (new RitaEntityModelBuilder($mem))->competing((string)($p['entity_id'] ?? '')),
            'model.conflicts' => (new RitaEntityModelBuilder($mem))->conflicts((string)($p['entity_id'] ?? '')),
            'model.reconcile' => (new RitaEntityModelBuilder($mem))->reconcile((string)($p['entity_id'] ?? ''), (string)($p['candidate_a'] ?? ''), (string)($p['candidate_b'] ?? '')),
            'qualify' => (new RitaEntityQualification($mem))->qualify($p),
            'qualify.approve' => (new RitaEntityQualification($mem))->approve($p),
            'qualify.matrix' => (new RitaEntityQualification($mem))->evidenceMatrix((string)($p['entity_id'] ?? ''), (int)($p['revision'] ?? 0)),
            'model.rollback' => (new RitaEntityQualification($mem))->rollback((string)($p['entity_id'] ?? ''), (int)($p['revision'] ?? 0), (string)($p['grounds'] ?? 'rollback'), (string)($p['actor'] ?? 'rita')),
            'model.active' => (new RitaEntityQualification($mem))->activeRevision((string)($p['entity_id'] ?? '')),
            'transfer' => (new RitaEntityQualification($mem))->transferPackage((string)($p['entity_id'] ?? ''), (int)($p['revision'] ?? 0)),
            'import' => (new RitaEntityQualification($mem))->import((string)($p['entity_id'] ?? ''), $p['trusted_context'] ?? null),
            'transition' => (new RitaResearchIntake($mem))->move((string)($p['entity_ref'] ?? ''), (string)($p['to_state'] ?? ''),
                (string)($p['grounds'] ?? ''), (string)($p['actor'] ?? 'rita'), (string)($p['entity_kind'] ?? 'gap'), (string)($p['authority'] ?? 'A0')),
            'view' => (new RitaResearchIntake($mem))->view((string)($p['id'] ?? '')),
            'improve.open' => (new RitaImprovementLoop($mem))->open($p),
            'improve.report' => (new RitaImprovementLoop($mem))->report((string)($p['case_id'] ?? ''), (array)($p['run'] ?? [])),
            'improve.decide' => (new RitaImprovementLoop($mem))->decide((string)($p['case_id'] ?? ''), (string)($p['decision'] ?? ''), (string)($p['grounds'] ?? ''), (string)($p['rollback_ref'] ?? '')),
            'verify' => (new RitaResearchVerify($mem))->verify($p),
            'verify.conflicts' => (new RitaResearchVerify($mem))->conflicts((string)($p['gap_id'] ?? '')),
            'verify.confidence' => (new RitaResearchVerify($mem))->confidence((string)($p['claim_id'] ?? '')),
            'verify.shelf' => (new RitaResearchVerify($mem))->shelfOf((string)($p['claim_id'] ?? '')),
            'verify.calibration' => self::calibrate($mem, $p),
            'memory.remember' => (new RitaResearchMemory($mem))->remember($p),
            'memory.recall' => (new RitaResearchMemory($mem))->recall($p),
            'memory.answer' => (new RitaResearchMemory($mem))->answer($p),
            'memory.entries' => (new RitaResearchMemory($mem))->entries((string)($p['session_id'] ?? '')),
            'memory.hits' => (new RitaResearchMemory($mem))->hits((string)($p['session_id'] ?? '')),
            'memory.forget' => (new RitaResearchMemory($mem))->forget((string)($p['session_id'] ?? '')),
            'memory.package' => (new RitaResearchMemory($mem))->package($p),
            'memory.transfer' => (new RitaResearchMemory($mem))->transfer($p),
            default => throw new InvalidArgumentException('research: неизвестное действие'),
        };
    }

    /** Калибровка слов уверенности: фикстура из файла (fixture) или из полей входа (items, sources). */
    private static function calibrate(RitaMemory $mem, array $p): array
    {
        $o = new RitaResearchVerifyCalibration($mem);
        $path = trim((string)($p['fixture'] ?? ''));
        if ($path !== '') {
            $path = str_starts_with($path, '/') ? $path : dirname(__DIR__, 3) . '/' . ltrim($path, '/');
            return $o->run($path);
        }
        return $o->measure(['items' => (array)($p['items'] ?? []), 'sources' => (array)($p['sources'] ?? [])], (string)($p['id'] ?? ''));
    }
}
