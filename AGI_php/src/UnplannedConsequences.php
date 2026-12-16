<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-101 — Unplanned Consequence Discovery and Verification.
 *
 * Source: docs/human-thought-algorithms/101_UNPLANNED_CONSEQUENCE_DISCOVERY_AND_VERIFICATION.md
 *
 * Preserved:
 * - Input/Output fields (§1): action/intervention record, forecast coverage set, observations, consequence domains, affected units, evidence, provenance
 * - Boundary conditions (§2): consequence domain validity, evidence quality, causal status, coverage limits
 * - Status values (§3): DETECTED_UNVERIFIED, MEASUREMENT_UNCERTAIN, REPLICATED_SIGNAL, CAUSAL_STATUS_UNRESOLVED, CAUSAL_EFFECT_IDENTIFIED_WITHIN_SCOPE, EVIDENCE_AGAINST, MONITORING_ONLY, ESCALATED, CLOSED_WITH_LIMITATIONS
 * - Invariants (§4): 1) Immutable action/forecast/observations/timestamps; 2) Unplanned signal ≠ causal link; 3) Temporal sequence ≠ causation; 4) Non-detection ≠ absence; 5) Aggregate improvement ≠ no harm to subgroups; 6) Positive/negative can coexist; 7) Unplanned ≠ unpredictable; 8) Severity ≠ single p-value; 9) Non-significance ≠ equivalence/safety; 10) Correlated sources ≠ independent replication; 11) No auto-adjust on post-treatment vars; 12) No auto-change of goals/model/policy/code/authority; 13) CLOSED ≠ all consequences found; 14) Stop/rollback requires separate authorization
 * - Metrics (§5): detection rate, false discovery rate, time to registration/escalation, provenance completeness, causal identification rate, subgroup coverage, delayed effect detection, monitoring compliance, closure criteria verification, downstream harm rates, inter-rater agreement
 * - L1 only: research procedure; no physical claim; structured UCR register
 */
enum UnplannedConsequenceStatus: string
{
    case DetectedUnverified = 'DETECTED_UNVERIFIED';
    case MeasurementUncertain = 'MEASUREMENT_UNCERTAIN';
    case ReplicatedSignal = 'REPLICATED_SIGNAL';
    case CausalStatusUnresolved = 'CAUSAL_STATUS_UNRESOLVED';
    case CausalEffectIdentifiedWithinScope = 'CAUSAL_EFFECT_IDENTIFIED_WITHIN_SCOPE';
    case EvidenceAgainst = 'EVIDENCE_AGAINST';
    case MonitoringOnly = 'MONITORING_ONLY';
    case Escalated = 'ESCALATED';
    case ClosedWithLimitations = 'CLOSED_WITH_LIMITATIONS';
}

/** Unplanned Consequence Candidate (UCC) — the core record. */
final class UnplannedConsequenceCandidate
{
    public function __construct(
        public readonly string $uccId,
        public readonly string $actionId,
        public readonly string $planVersion,
        public readonly ?string $forecastId,
        public readonly string $observedEvent,
        public readonly string $measuredVariable,
        public readonly string $unit,
        public readonly string $detectionTime,
        public readonly string $possibleOnsetInterval,
        public readonly string $duration,
        public readonly string $horizon,
        public readonly string $sourceType,
        public readonly string $sourceId,
        public readonly string $provenance,
        public readonly string $measurementQuality,
        public readonly string $forecastCoverageMatch, // MATCH / OUTSIDE_COVERAGE / PARTIAL / UNKNOWN
        public readonly array $affectedUnits,
        public readonly array $stakeholderGroups,
        public readonly array $unobservedGroups,
        public readonly string $baselineDefinition,
        public readonly ?string $comparator,
        public readonly array $concurrentInterventions,
        public readonly array $directionByGroup,
        public readonly string $severity,
        public readonly string $reversibility,
        public readonly string $distribution,
        public readonly array $candidateMechanisms,
        public readonly array $alternativeExplanations,
        public readonly string $causalStatus, // UnplannedConsequenceStatus
        public readonly ?string $estimand,
        public readonly array $assumptions,
        public readonly array $identificationLimits,
        public readonly ?string $multipleTestingScope,
        public readonly string $replicationStatus,
        public readonly ?string $escalationOwner,
        public readonly ?string $authority,
        public readonly ?string $actionTakenByAuthorizedProcess,
        public readonly array $unresolvedQuestions,
        public readonly ?string $nextObservation,
        public readonly ?string $nextReviewTime,
        public readonly UnplannedConsequenceStatus $status,
        public readonly string $closureReason,
        public readonly string $reviewer,
        public readonly string $version,
    ) {
    }

    public function toArray(): array
    {
        return [
            'uccId' => $this->uccId,
            'actionId' => $this->actionId,
            'planVersion' => $this->planVersion,
            'forecastId' => $this->forecastId,
            'observedEvent' => $this->observedEvent,
            'measuredVariable' => $this->measuredVariable,
            'unit' => $this->unit,
            'detectionTime' => $this->detectionTime,
            'possibleOnsetInterval' => $this->possibleOnsetInterval,
            'duration' => $this->duration,
            'horizon' => $this->horizon,
            'sourceType' => $this->sourceType,
            'sourceId' => $this->sourceId,
            'provenance' => $this->provenance,
            'measurementQuality' => $this->measurementQuality,
            'forecastCoverageMatch' => $this->forecastCoverageMatch,
            'affectedUnits' => $this->affectedUnits,
            'stakeholderGroups' => $this->stakeholderGroups,
            'unobservedGroups' => $this->unobservedGroups,
            'baselineDefinition' => $this->baselineDefinition,
            'comparator' => $this->comparator,
            'concurrentInterventions' => $this->concurrentInterventions,
            'directionByGroup' => $this->directionByGroup,
            'severity' => $this->severity,
            'reversibility' => $this->reversibility,
            'distribution' => $this->distribution,
            'candidateMechanisms' => $this->candidateMechanisms,
            'alternativeExplanations' => $this->alternativeExplanations,
            'causalStatus' => $this->causalStatus,
            'estimand' => $this->estimand,
            'assumptions' => $this->assumptions,
            'identificationLimits' => $this->identificationLimits,
            'multipleTestingScope' => $this->multipleTestingScope,
            'replicationStatus' => $this->replicationStatus,
            'escalationOwner' => $this->escalationOwner,
            'authority' => $this->authority,
            'actionTakenByAuthorizedProcess' => $this->actionTakenByAuthorizedProcess,
            'unresolvedQuestions' => $this->unresolvedQuestions,
            'nextObservation' => $this->nextObservation,
            'nextReviewTime' => $this->nextReviewTime,
            'status' => $this->status->value,
            'closureReason' => $this->closureReason,
            'reviewer' => $this->reviewer,
            'version' => $this->version,
        ];
    }
}

final class UnplannedConsequences
{
    /** @var array<string,UnplannedConsequenceCandidate> key: uccId */
    private array $uccRegister = [];

    /** @var array<string,array> key: domain -> coverage info */
    private array $coverageMap = [];

    /** @var array<string,array> key: action_id -> baseline info */
    private array $baselines = [];

    public function registerUCC(UnplannedConsequenceCandidate $ucc): string
    {
        $id = $ucc->uccId;
        $this->uccRegister[$id] = $ucc;
        return $id;
    }

    public function getUCC(string $uccId): ?UnplannedConsequenceCandidate
    {
        return $this->uccRegister[$uccId] ?? null;
    }

    public function getAllUCCs(): array
    {
        return array_map(
            static fn (UnplannedConsequenceCandidate $ucc) => $ucc->toArray(),
            array_values($this->uccRegister)
        );
    }

    /** Invariants. */
    public function invariants(): array
    {
        return [
            'immutable_action_forecast_observations_timestamps',
            'unplanned_signal_not_causal_link',
            'temporal_sequence_not_causation',
            'non_detection_not_absence',
            'aggregate_improvement_not_no_harm_subgroups',
            'positive_negative_coexist',
            'unplanned_not_unpredictable',
            'severity_not_single_pvalue',
            'non_significance_not_equivalence_safety',
            'correlated_sources_not_independent_replication',
            'no_auto_adjust_post_treatment_vars',
            'no_auto_change_goals_model_policy_code_authority',
            'closed_not_all_consequences_found',
            'stop_rollback_requires_separate_authorization',
        ];
    }

    /** Metrics. */
    public function metrics(): array
    {
        return [
            'detection_rate_on_synthetic_benchmarks',
            'false_discovery_rate',
            'time_to_registration_escalation',
            'provenance_completeness',
            'causal_identification_rate',
            'subgroup_coverage',
            'delayed_effect_detection',
            'monitoring_compliance',
            'closure_criteria_verification',
            'downstream_harm_false_reassurance',
            'inter_rater_agreement',
        ];
    }
}