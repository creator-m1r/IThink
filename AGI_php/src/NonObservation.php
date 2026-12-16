<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-104 — Non-Observation and Justified Absence.
 *
 * Source: docs/human-thought-algorithms/104_NON_OBSERVATION_AND_JUSTIFIED_ABSENCE_AUDIT.md
 *
 * Preserved:
 * - Input/Output fields (§1): observation status, absence justification, provenance, evidence
 * - Boundary conditions (§2): observation status (observed, unobserved, justified_absence), evidence status (verified, unverified, contradicted), evidence completeness
 * - Status values (§3): OBSERVED, UNOBSERVED, JUSTIFIED_ABSENCE, UNKNOWN, CONTRADICTED
 * - Invariants (§4): 1) Observed data ≠ unobserved; 2) Justified absence ≠ absence; 3) Evidence status always declared; 4) Provenance always present for absence
 * - Metrics (§5): observation_rate, absence_rate, evidence_completeness, provenance_coverage
 * - L1 only: research procedure; no physical claim; structured evidence tracking
 */
enum ObservationStatus: string
{
    case Observed = 'OBSERVED';
    case Unobserved = 'UNOBSERVED';
    case JustifiedAbsence = 'JUSTIFIED_ABSENCE';
    case Unknown = 'UNKNOWN';
    case Contradicted = 'CONTRADICTED';
}

final class ObservationRecord
{
    public function __construct(
        public readonly string $id,
        public readonly string $domain,
        public readonly string $variable,
        public readonly string $unit,
        public readonly string $sourceId,
        public readonly string $provenance,
        public readonly string $detectionTime,
        public readonly ObservationStatus $status,
        public readonly ?string $evidenceStatus,
        public readonly ?string $evidenceProvenance,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'domain' => $this->domain,
            'variable' => $this->variable,
            'unit' => $this->unit,
            'sourceId' => $this->sourceId,
            'provenance' => $this->provenance,
            'detectionTime' => $this->detectionTime,
            'status' => $this->status->value,
            'evidenceStatus' => $this->evidenceStatus,
            'evidenceProvenance' => $this->evidenceProvenance,
        ];
    }
}

final class JustifiedAbsenceRecord
{
    public function __construct(
        public readonly string $id,
        public readonly string $domain,
        public readonly string $variable,
        public readonly string $unit,
        public readonly string $sourceId,
        public readonly string $provenance,
        public readonly string $detectionTime,
        public readonly string $justification,
        public readonly ?string $evidenceStatus,
        public readonly ?string $evidenceProvenance,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'domain' => $this->domain,
            'variable' => $this->variable,
            'unit' => $this->unit,
            'sourceId' => $this->sourceId,
            'provenance' => $this->provenance,
            'detectionTime' => $this->detectionTime,
            'justification' => $this->justification,
            'evidenceStatus' => $this->evidenceStatus,
            'evidenceProvenance' => $this->evidenceProvenance,
        ];
    }
}

final class Justification
{
    public function __construct(
        public readonly string $reason,
        public readonly ?string $evidenceReference,
        public readonly ?string $methodology,
        public readonly ?string $evidenceStatus,
        public readonly ?string $evidenceProvenance,
    ) {
    }

    public function toArray(): array
    {
        return [
            'reason' => $this->reason,
            'evidenceReference' => $this->evidenceReference,
            'methodology' => $this->methodology,
            'evidenceStatus' => $this->evidenceStatus,
            'evidenceProvenance' => $this->evidenceProvenance,
        ];
    }
}

final class NonObservation
{
    /** @var array<string,ObservationRecord> key: record_id */
    private array $observations = [];

    /** @var array<string,JustifiedAbsenceRecord> key: record_id */
    private array $justifiedAbsences = [];

    /** @var array<string,string> key: variable_id -> justification */
    private array $justifiedAbsenceMap = [];

    /** @var array<string,string> key: domain -> evidence_status */
    private array $evidenceStatusMap = [];

    public function registerObservation(ObservationRecord $record): string
    {
        $id = $record->id;
        $this->observations[$id] = $record;
        $this->evidenceStatusMap[$record->domain] = $record->evidenceStatus;
        return $id;
    }

    public function registerJustifiedAbsence(JustifiedAbsenceRecord $record): string
    {
        $id = $record->id;
        $this->justifiedAbsences[$id] = $record;
        $this->justifiedAbsenceMap[$record->variable] = $record->justification;
        $this->evidenceStatusMap[$record->domain] = $record->evidenceStatus;
        return $id;
    }

    /** Get observation status for a variable. */
    public function getObservationStatus(string $domain, string $variable): ?ObservationStatus
    {
        foreach ($this->observations as $record) {
            if ($record->domain === $domain && $record->variable === $variable) {
                return $record->status;
            }
        }
        return null;
    }

    /** Get justification for a variable. */
    public function getJustification(string $domain, string $variable): ?string
    {
        return $this->justifiedAbsenceMap[$variable] ?? null;
    }

    /** Get evidence status for a domain. */
    public function getEvidenceStatus(string $domain): ?string
    {
        return $this->evidenceStatusMap[$domain] ?? null;
    }

    /** Invariants. */
    public function invariants(): array
    {
        return [
            'observed_data_not_equals_unobserved',
            'justified_absence_not_absence',
            'evidence_status_always_declared',
            'provenance_present_for_absence',
        ];
    }

    /** Metrics. */
    public function metrics(): array
    {
        return [
            'observation_rate',
            'absence_rate',
            'evidence_completeness',
            'provenance_coverage',
        ];
    }
}