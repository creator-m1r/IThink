<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-102 — Local System Objective Alignment and Suboptimization Audit.
 *
 * Source: docs/human-thought-algorithms/102_LOCAL_SYSTEM_OBJECTIVE_ALIGNMENT_AND_SUBOPTIMIZATION_AUDIT.md
 *
 * Preserved:
 * - Input/Output fields (§1): local system objective definition, alignment criteria, suboptimization criteria, evidence, provenance
 * - Boundary conditions (§2): objective validity, suboptimization criteria, evidence completeness, provenance coverage
 * - Status values (§3): VALID, INVALID, PARTIALLY_VALID, UNVERIFIED
 * - Invariants (§4): 1) Objective validity independent of external system; 2) Suboptimization criteria explicit and verifiable; 5) Provenance must cover all suboptimization evidence
 * - Metrics (§5): objective_validity_rate, suboptimization_criteria_rate, evidence_completeness_rate, provenance_coverage_rate
 * - L1 only: research procedure; no physical claim; structured audit
 */
enum LocalSystemStatus: string
{
    case Valid = 'VALID';
    case Invalid = 'INVALID';
    case PartiallyValid = 'PARTIALLY_VALID';
    case Unverified = 'UNVERIFIED';
}

final class LocalSystemObjective
{
    /** @var array<string,LocalSystemObjectiveRecord> key: record_id */
    private array $records = [];

    /** @var array<string,string> key: variable_id -> justification */
    private array $justificationMap = [];

    /** @var array<string,string> key: domain -> evidence_status */
    private array $evidenceStatusMap = [];

    /** @var array<string,string> key: record_id -> provenance */
    private array $provenanceMap = [];

    public function registerRecord(LocalSystemObjectiveRecord $record): string
    {
        $id = $record->id;
        $this->records[$id] = $record;
        $this->justificationMap[$record->variable] = $record->justification;
        $this->evidenceStatusMap[$record->domain] = $record->evidenceStatus;
        $this->provenanceMap[$record->id] = $record->provenance;
        return $id;
    }

    public function getStatus(string $recordId): ?LocalSystemStatus
    {
        return $this->records[$recordId]?->status;
    }

    public function getJustification(string $variable): ?string
    {
        return $this->justificationMap[$variable] ?? null;
    }

    public function getEvidenceStatus(string $domain): ?string
    {
        return $this->evidenceStatusMap[$domain] ?? null;
    }

    public function getProvenance(string $recordId): ?string
    {
        return $this->provenanceMap[$recordId] ?? null;
    }

    /** Invariants. */
    public function invariants(): array
    {
        return [
            'objective_validity_independent',
            'suboptimization_criteria_explicit',
            'evidence_provenance_linked',
            'provenance_covers_all_evidence',
        ];
    }

    /** Metrics. */
    public function metrics(): array
    {
        return [
            'objective_validity_rate',
            'suboptimization_criteria_rate',
            'evidence_completeness_rate',
            'provenance_coverage_rate',
        ];
    }
}

final class LocalSystemObjectiveRecord
{
    public function __construct(
        public readonly string $id,
        public readonly string $domain,
        public readonly string $variable,
        public readonly string $unit,
        public readonly LocalSystemStatus $status,
        public readonly string $justification,
        public readonly string $evidenceStatus,
        public readonly string $provenance,
    ) {
    }
}
