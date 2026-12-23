<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaEntityModelBuilder.php';
require_once __DIR__ . '/RitaResearchIntake.php';
require_once __DIR__ . '/RitaClaimGraph.php';

/**
 * Формальные ворота допуска кандидатной модели (Rita/ai-engineer/30 §8–9, 33 §3.1 и §6.B, 34 §2.4–2.5): перед
 * синтезом модель проверяется по обязательным разделам паспорта — определение, таксономия, единицы, доказательства,
 * область применимости, план проверки, непротиворечивость диапазонов, подстановка (Лисков). Список и русские
 * подписи ворот — строки данных research.gate; в PHP только порядок проверок.
 *
 * Матрица доказательств (30 §5–6) сводит утверждения сущности и их свидетельства: по каждому утверждению — знак,
 * независимые голоса и происхождение, а по модели — покрытие разделов и достаточность. Ответ внешней модели не
 * может быть единственным основанием допуска.
 *
 * Итог исследования (30 §9) — статус QUALIFIED / PARTIAL / INCONCLUSIVE / CONFLICTED / UNSUPPORTED /
 * STOPPED_BY_AUTHORITY / REJECTED_WITH_EVIDENCE; подписи — строки данных research.stop, порядок — в PHP.
 *
 * Допуск E5_QUALIFIED выдаётся только через RitaDecisionAuthority уровнем не ниже A3 и подтверждением человека
 * (33 §3.1, §9): решение о допуске приходит сюда данными (поле decision — итог choose() полномочий), а здесь
 * проверяются полномочие, подтверждение и доказательная достаточность. Перенос в постоянную память всегда
 * отказывается: свободный контур не пишет в постоянную память (П-246).
 *
 * Ревизии неизменяемы (30 §8.2, §11): новая ревизия ссылается на прежнюю (supersedes), а откат возвращает
 * указатель действующей ревизии (rita_research_model_head) и пишется в append-only журнал, не стирая ничего.
 */
final class RitaEntityQualification
{
    public function __construct(private RitaMemory $mem) {}

    /**
     * Формальные ворота допуска. → {entity_id, revision, ok, gates[], verdict, matrix, status}. Прошедшая модель
     * переводится в E4_VALIDATED; E5_QUALIFIED здесь не выдаётся — только уполномоченным уровнем не ниже A3 и
     * подтверждением человека (см. approve).
     */
    public function qualify(array $in): array
    {
        $entityId = trim((string)($in['entity_id'] ?? ''));
        $revision = (int)($in['revision'] ?? 0);
        $model = (new RitaEntityModelBuilder($this->mem))->view($entityId, $revision);
        if ($model === null) return ['ok' => false, 'code' => 'model-not-found', 'entity_id' => $entityId];
        $gates = $this->gateResults($model);
        $all = $this->allGates($gates);
        $matrix = $this->evidenceMatrix($entityId, (int)$model['revision']);
        $verdict = $this->stopVerdict($model, $gates, $matrix, !empty($in['stopped']));
        $status = (string)$model['status'];
        if ($all) {
            $moved = (new RitaResearchIntake($this->mem))->move($entityId, 'E4_VALIDATED', 'gates', (string)($in['actor'] ?? 'rita'), 'model');
            if (($moved['ok'] ?? false) === true) $status = 'E4_VALIDATED';
        }
        return ['entity_id' => $entityId, 'revision' => (int)$model['revision'], 'ok' => $all, 'gates' => $gates,
            'verdict' => $verdict, 'verdict_note' => $this->stopNote($verdict), 'matrix' => $matrix['summary'], 'status' => $status];
    }

    /**
     * Ворота допуска E5_QUALIFIED (33 §3.1, §6.B, §9): формальные ворота пройдены, решение о допуске — от
     * RitaDecisionAuthority уровнем не ниже требуемого (данные research.default/authority_e5), есть подтверждение
     * человека, доказательства не сводятся к ответам внешних моделей. → {ok, code?, entity_id, revision, status,
     * level, confirmed_by, verdict, matrix}. Модель переводится в E5_QUALIFIED только при всех условиях.
     */
    public function approve(array $in): array
    {
        $entityId = trim((string)($in['entity_id'] ?? ''));
        $revision = (int)($in['revision'] ?? 0);
        $model = (new RitaEntityModelBuilder($this->mem))->view($entityId, $revision);
        if ($model === null) return ['ok' => false, 'code' => 'model-not-found', 'entity_id' => $entityId];
        $rev = (int)$model['revision'];
        $gates = $this->gateResults($model);
        $matrix = $this->evidenceMatrix($entityId, $rev);
        $verdict = $this->stopVerdict($model, $gates, $matrix, !empty($in['stopped']));
        $base = ['entity_id' => $entityId, 'revision' => $rev, 'verdict' => $verdict, 'gates' => $gates, 'matrix' => $matrix['summary']];
        if (!$this->allGates($gates)) return ['ok' => false, 'code' => 'gates-not-passed'] + $base;
        if ($verdict === 'CONFLICTED') return ['ok' => false, 'code' => 'conflicted'] + $base;
        $need = $this->default('authority_e5');
        $decision = (array)($in['decision'] ?? []);
        $level = trim((string)($decision['level'] ?? $in['authority'] ?? ''));
        if (!$this->authorized($level, $need)) return ['ok' => false, 'code' => 'authority-too-low', 'need' => $need, 'level' => $level] + $base;
        if (($in['human_confirmed'] ?? false) !== true) return ['ok' => false, 'code' => 'human-confirmation-required'] + $base;
        $by = trim((string)($in['confirmed_by'] ?? ''));
        if ($by === '') return ['ok' => false, 'code' => 'confirmer-required'] + $base;
        if (($matrix['summary']['refuted'] ?? 0) > 0) return ['ok' => false, 'code' => 'refuted-evidence'] + $base;
        if (($matrix['summary']['model_only'] ?? false) === true) return ['ok' => false, 'code' => 'model-proposal-not-evidence'] + $base;
        $grounds = trim((string)($in['grounds'] ?? ''));
        if ($grounds === '') $grounds = 'approve';
        $moved = (new RitaClaimGraph($this->mem))->moveLifecycle($entityId, 'E5_QUALIFIED', $grounds, $by, 'model', $level);
        if (($moved['ok'] ?? false) !== true) return ['ok' => false, 'code' => (string)($moved['code'] ?? 'move-failed')] + $base;
        return ['ok' => true, 'status' => 'E5_QUALIFIED', 'level' => $level, 'confirmed_by' => $by,
            'decision' => $decision, 'at' => (string)($moved['at'] ?? '')] + $base;
    }

    /**
     * Матрица доказательств сущности (30 §5–6): утверждения всех её пробелов со знаком, независимыми голосами и
     * происхождением; покрытие обязательных разделов и достаточность. Ответ внешней модели помечается
     * model_proposal_only — он не может быть единственным основанием допуска. → {entity_id, revision, found,
     * claims[], summary{...}}.
     */
    public function evidenceMatrix(string $entityId, int $revision = 0): array
    {
        $empty = ['entity_id' => $entityId, 'revision' => $revision, 'found' => false, 'claims' => [],
            'summary' => ['claims' => 0, 'supported' => 0, 'refuted' => 0, 'open' => 0, 'unresolved' => 0,
                'independent_sources' => 0, 'model_only' => false, 'missing' => [], 'sufficient' => false]];
        $builder = new RitaEntityModelBuilder($this->mem);
        $model = $builder->view($entityId, $revision);
        if ($model === null) return $empty;
        $rev = (int)$model['revision'];
        $cg = new RitaClaimGraph($this->mem);
        $rows = [];
        $sources = [];
        foreach ($this->gapsOf($entityId) as $gapId) {
            foreach ($cg->claims($gapId) as $claim) {
                $count = $cg->support((string)$claim['id']);
                $evidence = $cg->evidence((string)$claim['id']);
                $origins = [];
                $claimSources = [];
                $modelOnly = true;
                foreach ($evidence as $e) {
                    $origins[(string)$e['origin_kind']] = true;
                    $claimSources[(string)$e['source_id']] = true;
                    if ((string)$e['origin_kind'] !== 'model_proposal') $modelOnly = false;
                    if ((string)$e['source_id'] !== '') $sources[(string)$e['source_id']] = true;
                }
                if ($evidence === []) $modelOnly = false;
                $rows[] = ['claim_id' => (string)$claim['id'], 'subject' => (string)$claim['subject'],
                    'predicate' => (string)$claim['predicate'], 'value' => (string)$claim['value'], 'unit' => (string)$claim['unit'],
                    'status' => (string)$claim['status'], 'verdict' => (string)$claim['verdict'],
                    'support' => (int)$count['support'], 'refute' => (int)$count['refute'], 'context' => (int)$count['context'],
                    'sources' => array_keys($claimSources), 'origin_kinds' => array_keys($origins), 'model_proposal_only' => $modelOnly];
            }
        }
        $supported = count(array_filter($rows, static fn(array $r): bool => $r['verdict'] === 'corroborated'));
        $refuted = count(array_filter($rows, static fn(array $r): bool => $r['verdict'] === 'refuted'));
        $open = count(array_filter($rows, static fn(array $r): bool => $r['verdict'] === 'open'));
        $unresolved = count(array_filter($rows, static fn(array $r): bool => $r['verdict'] === 'unresolved'));
        $modelOnly = $rows !== [] && count(array_filter($rows, static fn(array $r): bool => $r['model_proposal_only'] === true)) === count($rows);
        $missing = $builder->missingSections($model);
        $sufficient = $refuted === 0 && ($rows === [] ? (array)$model['evidence_refs'] !== [] : $supported === count($rows));
        return ['entity_id' => $entityId, 'revision' => $rev, 'found' => true, 'claims' => $rows,
            'summary' => ['claims' => count($rows), 'supported' => $supported, 'refuted' => $refuted, 'open' => $open,
                'unresolved' => $unresolved, 'independent_sources' => count($sources), 'model_only' => $modelOnly,
                'missing' => $missing, 'sufficient' => $sufficient]];
    }

    /**
     * Откат сущности на прежнюю ревизию (30 §8.2, §11): указатель действующей ревизии возвращается назад, новая
     * ревизия не удаляется, содержимое строк неизменно, откат пишется в append-only журнал. Откат возможен только
     * на ревизию строго старше действующей.
     */
    public function rollback(string $entityId, int $revision, string $grounds = 'rollback', string $actor = 'rita'): array
    {
        $builder = new RitaEntityModelBuilder($this->mem);
        $target = $builder->view($entityId, $revision);
        if ($target === null) return ['ok' => false, 'code' => 'revision-not-found', 'entity_id' => $entityId, 'revision' => $revision];
        $head = $this->activeRevision($entityId);
        if ($revision >= $head) return ['ok' => false, 'code' => 'not-older-revision', 'entity_id' => $entityId, 'revision' => $revision, 'active' => $head];
        $at = self::now();
        $this->mem->exec('REPLACE INTO rita_research_model_head (entity_id, revision, reason, at, source) VALUES (?, ?, ?, ?, ?)',
            [$entityId, $revision, $grounds, $at, 'research-qualify']);
        $current = $builder->view($entityId, $head);
        (new RitaClaimGraph($this->mem))->note($entityId, (string)($current['status'] ?? ''), (string)$target['status'], $grounds, $actor, 'model');
        return ['ok' => true, 'entity_id' => $entityId, 'revision' => $revision, 'active' => $revision,
            'from_revision' => $head, 'status' => (string)$target['status'], 'grounds' => $grounds, 'at' => $at];
    }

    /** Действующая ревизия сущности: указатель отката, иначе последняя ревизия. */
    public function activeRevision(string $entityId): int
    {
        $head = (int)($this->mem->value('SELECT revision FROM rita_research_model_head WHERE entity_id = ?', [$entityId]) ?? 0);
        if ($head > 0) return $head;
        return (int)($this->mem->value('SELECT MAX(revision) FROM rita_research_model WHERE entity_id = ?', [$entityId]) ?? 0);
    }

    /** Пакет модели для проверки уполномоченным супервизором, без переноса и без скрытого допуска. */
    public function transferPackage(string $entityId, int $revision = 0): array
    {
        $model = (new RitaEntityModelBuilder($this->mem))->view($entityId, $revision);
        return ['format' => 'entity-model-transfer', 'version' => 1, 'model' => $model, 'ready' => false];
    }

    /**
     * Перенос кандидатной модели в постоянную память. Всегда отказывает: свободный контур в постоянную память не
     * пишет; строка actor не является полномочием. Модель переносит супервизор (владелец или Claude) после ворот.
     */
    public function import(string $entityId, mixed $trustedContext = null): array
    {
        $package = $this->transferPackage($entityId);
        return ['ok' => false, 'code' => 'trusted-permanent-context-unavailable', 'entity_id' => $entityId, 'package' => $package];
    }

    /** Итог исследования (30 §9): порядок решений, слова и подписи — данные research.stop. */
    private function stopVerdict(array $model, array $gates, array $matrix, bool $stopped): string
    {
        if ($stopped) return 'STOPPED_BY_AUTHORITY';
        if ($this->conflictsOf((string)$model['entity_id']) !== []) return 'CONFLICTED';
        $s = $matrix['summary'];
        if (($s['refuted'] ?? 0) > 0) return 'REJECTED_WITH_EVIDENCE';
        if ($this->allGates($gates)) return 'QUALIFIED';
        if ((array)($model['unknowns'] ?? []) !== [] && (array)($model['evidence_refs'] ?? []) === [] && (int)($s['claims'] ?? 0) === 0) return 'UNSUPPORTED';
        if (($s['supported'] ?? 0) > 0) return 'PARTIAL';
        return 'INCONCLUSIVE';
    }

    /** Список ворот по коду с русской подписью из данных (порядок n). */
    private function gateResults(array $model): array
    {
        $out = [];
        foreach ($this->gateTitles() as $code => $why) $out[] = ['code' => $code, 'ok' => $this->gate($code, $model), 'why' => $why];
        return $out;
    }

    /** Все ли ворота пройдены. */
    private function allGates(array $gates): bool
    {
        foreach ($gates as $g) if (!$g['ok']) return false;
        return $gates !== [];
    }

    /** Проверка одного ворот по коду. */
    private function gate(string $code, array $m): bool
    {
        return match ($code) {
            'definition' => (string)$m['definition']['name'] !== '' && (string)$m['definition']['essence'] !== '',
            'taxonomy' => (string)$m['taxonomy']['parent'] !== '' && (string)$m['taxonomy']['class_kind'] !== '',
            'units' => $this->unitsTyped((array)$m['properties']),
            'evidence' => (array)$m['evidence_refs'] !== [],
            'applicability' => (string)$m['applicability']['domain'] !== '',
            'validation' => (array)$m['validation_plan'] !== [],
            'invariants' => $this->invariantsHold((array)$m['properties']),
            'liskov' => $this->liskovHolds($m),
            default => false,
        };
    }

    /** У каждой величины указана единица (кроме качественных признаков). */
    private function unitsTyped(array $properties): bool
    {
        foreach ($properties as $p) if ((string)$p['unit'] === '' && (string)$p['kind'] !== 'qualitative') return false;
        return $properties !== [];
    }

    /** Диапазоны величин не противоречат: нижний предел не выше верхнего. */
    private function invariantsHold(array $properties): bool
    {
        foreach ($properties as $p) if ($p['min'] !== null && $p['max'] !== null && (float)$p['min'] > (float)$p['max']) return false;
        return true;
    }

    /** Подстановка (Лисков): производный вид объявляет родителя и не меняет его при новой ревизии. */
    private function liskovHolds(array $m): bool
    {
        $parent = (string)$m['taxonomy']['parent'];
        if ($parent === '') return false;
        if (!empty($m['supersedes'])) {
            $prev = (new RitaEntityModelBuilder($this->mem))->view((string)$m['entity_id'], (int)$m['revision'] - 1);
            if ($prev !== null && (string)$prev['taxonomy']['parent'] !== $parent) return false;
        }
        return true;
    }

    /** Полномочие authority не ниже требуемого (A0…A4). */
    private function authorized(string $authority, string $need): bool
    {
        if ($need === '') return false;
        $rank = static fn(string $a): int => (int)substr($a, 1);
        return $rank($authority) >= $rank($need);
    }

    /** Пробелы знания сущности (утверждения живут на пробеле, предмет которого — сущность). */
    private function gapsOf(string $entityId): array
    {
        return array_map('strval', array_column($this->mem->rows('SELECT id FROM rita_research_gap WHERE subject = ? ORDER BY opened_at, id', [$entityId]), 'id'));
    }

    /** Непримиримые расхождения кандидатов сущности. */
    private function conflictsOf(string $entityId): array
    {
        return $this->mem->rows('SELECT kind FROM rita_research_model_conflict WHERE entity_id = ? LIMIT 1', [$entityId]);
    }

    /** Норма по умолчанию из данных research.default. */
    private function default(string $key): string
    {
        return (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'research.default' AND version = 1 AND key_name = ?", [$key]) ?? '');
    }

    /** Русская подпись статуса итога из данных research.stop. */
    private function stopNote(string $verdict): string
    {
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'research.stop' AND version = 1 ORDER BY n") as $r)
            if ((string)$r['key_name'] === $verdict) return (string)$r['dir'];
        return '';
    }

    /** Ворота и русские подписи из данных, в порядке n. */
    private function gateTitles(): array
    {
        $out = [];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'research.gate' AND version = 1 ORDER BY n") as $r) $out[(string)$r['key_name']] = (string)$r['dir'];
        return $out;
    }

    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }
}
