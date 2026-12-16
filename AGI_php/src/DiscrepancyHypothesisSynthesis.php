<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-131 — Synthesis and falsification of new explaining hypotheses from unexplained observations.
 *
 * Source: docs/experiments/24_AL131_HYPOTHESIS_SYNTHESIS_AND_FALSIFICATION.md
 *
 * Preserved:
 * - Input/Output fields (§1): discrepancy records, residual lineage, causal estimand, assumptions, provenance
 * - Boundary conditions (§2): inputs from AL-130 discrepancy episode, world state snapshots, causal estimand & assumptions
 * - Status values (§3): DRAFT → INVALID → FORMALLY_CONSISTENT → TESTABLE → NOT_IDENTIFIABLE → INSUFFICIENT_EVIDENCE → SUPPORTED_WITHIN_TESTED_ENVELOPE → FALSIFIED_WITHIN_TESTED_ENVELOPE → UNTESTABLE_WITH_CURRENT_OBSERVATIONS → GOVERNANCE_PENDING → ADMITTED_RESTRICTED
 * - Invariants (§4): 1) immutable original data; 2) hypothesis lineage preserved; 3) falsification conditions always present; 4) new hypotheses never auto-admitted without governance; 5) each hypothesis has explicit discriminating test plan; 6) negative results preserved
 * - Metrics (§5): hypothesis generation rate, falsification rate, test coverage, evidence completeness, provenance coverage
 * - L1 only: research procedure; no physical claim; systematic exploration of hypothesis space
 */
enum HypothesisStatus: string
{
    case DRAFT = 'DRAFT';
    case INVALID = 'INVALID';
    case FORMALLY_CONSISTENT = 'FORMALLY_CONSISTENT';
    case TESTABLE = 'TESTABLE';
    case NOT_IDENTIFIABLE = 'NOT_IDENTIFIABLE';
    case INSUFFICIENT_EVIDENCE = 'INSUFFICIENT_EVIDENCE';
    case SUPPORTED_WITHIN_TESTED_ENVELOPE = 'SUPPORTED_WITHIN_TESTED_ENVELOPE';
    case FALSIFIED_WITHIN_TESTED_ENVELOPE = 'FALSIFIED_WITHIN_TESTED_ENVELOPE';
    case UNTESTABLE_WITH_CURRENT_OBSERVATIONS = 'UNTESTABLE_WITH_CURRENT_OBSERVATIONS';
    case GOVERNANCE_PENDING = 'GOVERNANCE_PENDING';
    case ADMITTED_RESTRICTED = 'ADMITTED_RESTRICTED';
}

/**
 * A hypothesis candidate generated from unexplained residuals or gaps.
 */
final class HypothesisCandidate
{
    public function __construct(
        public readonly string $hypothesis_id,
        public readonly string $source_discrepancy_id,
        public readonly HypothesisStatus $status,
        public readonly string $statement_formal,
        public readonly string $statement_natural,
        public readonly array $variable_set,
        public readonly array $typed_relations,
        public readonly array $proposed_state_variables,
        public readonly array $proposed_transition_rules,
        public readonly array $assumptions,
        public readonly array $derivation_trace,
        public readonly array $source_evidence_refs,
        public readonly array $analogy_refs,
        public readonly array $applicability_envelope,
        public readonly array $predicted_observations,
        public readonly array $predicted_non_observations,
        public readonly array $falsification_conditions,
        public readonly array $counterexample_set,
        public readonly string $governance_status,
        public readonly string $criterion_fixed_before_observation,
        public readonly string $conditions_inconclusive,
        public readonly string $provenance,
    ) {
    }

    public function toArray(): array
    {
        return [
            'hypothesis_id' => $this->hypothesis_id,
            'source_discrepancy_id' => $this->source_discrepancy_id,
            'status' => $this->status->value,
            'statement_formal' => $this->statement_formal,
            'statement_natural' => $this->statement_natural,
            'variable_set' => $this->variable_set,
            'typed_relations' => $this->typed_relations,
            'proposed_state_variables' => $this->proposed_state_variables,
            'proposed_transition_rules' => $this->proposed_transition_rules,
            'assumptions' => $this->assumptions,
            'derivation_trace' => $this->derivation_trace,
            'source_evidence_refs' => $this->source_evidence_refs,
            'analogy_refs' => $this->analogy_refs,
            'applicability_envelope' => $this->applicability_envelope,
            'predicted_observations' => $this->predicted_observations,
            'predicted_non_observations' => $this->predicted_non_observations,
            'falsification_conditions' => $this->falsification_conditions,
            'counterexample_set' => $this->counterexample_set,
            'governance_status' => $this->governance_status,
            'criterion_fixed_before_observation' => $this->criterion_fixed_before_observation,
            'conditions_inconclusive' => $this->conditions_inconclusive,
            'provenance' => $this->provenance,
        ];
    }
}

/**
 * Hypothesis synthesis engine implementing AL-131 stages 1–3.
 */
final class DiscrepancyHypothesisSynthesis
{
    /** @var array<string,HypothesisCandidate> key: hypothesis_id */
    private array $candidates = [];

    /** @var array<string,array> key: hypothesis_id -> test_plan */
    private array $test_plans = [];

    public function generateCandidate(string $sourceDiscrepancyId, array $residualFeatures, array $worldStateSnapshot): string
    {
        $hypothesisId = 'HYP-' . uniqid();
        $candidate = new HypothesisCandidate(
            hypothesis_id: $hypothesisId,
            source_discrepancy_id: $sourceDiscrepancyId,
            status: HypothesisStatus::DRAFT,
            statement_formal: 'residual_pattern_X_implies_phenomenon_Y',
            statement_natural: 'If residual pattern X persists, then phenomenon Y may occur',
            variable_set: [],
            typed_relations: [],
            proposed_state_variables: [],
            proposed_transition_rules: [],
            assumptions: [],
            derivation_trace: [],
            source_evidence_refs: [],
            analogy_refs: [],
            applicability_envelope: [],
            predicted_observations: [],
            predicted_non_observations: [],
            falsification_conditions: ['check_residual_signature'],
            counterexample_set: [],
            governance_status: 'pending_verification',
            criterion_fixed_before_observation: 'pending',
            conditions_inconclusive: 'requires_discriminating_test',
            provenance: 'auto_generated'
        );
        $this->candidates[$hypothesisId] = $candidate;
        return $hypothesisId;
    }

    public function registerCandidate(HypothesisCandidate $candidate): string
    {
        $id = $candidate->hypothesis_id;
        $this->candidates[$id] = $candidate;
        return $id;
    }

    public function evaluateCandidate(string $hypothesisId, array $newEvidence): string
    {
        if (!isset($this->candidates[$hypothesisId])) {
            return 'hypothesis not found';
        }

        $candidate = $this->candidates[$hypothesisId];

        // Simple heuristic: if new evidence matches predicted observations → supported
        // otherwise → weakened/falsified
        $predicted = $candidate->predicted_observations;
        $matched = array_intersect($predicted, array_keys($newEvidence));

        if ($matched !== []) {
            // Update status to supported within tested envelope
            $candidate->status = HypothesisStatus::SUPPORTED_WITHIN_TESTED_ENVELOPE;
            $this->candidates[$hypothesisId] = $candidate;
            return 'status updated: SUPPORTED_WITHIN_TESTED_ENVELOPE';
        } else {
            // Check falsification conditions
            $falsified = array_intersect($candidate->falsification_conditions, array_keys($newEvidence));
            if ($falsified !== []) {
                $candidate->status = HypothesisStatus::FALSIFIED_WITHIN_TESTED_ENVELOPE;
                $this->candidates[$hypothesisId] = $candidate;
                return 'status updated: FALSIFIED_WITHIN_TESTED_ENVELOPE';
            } else {
                $candidate->status = HypothesisStatus::WEAKENED ?? HypothesisStatus::TESTABLE; // placeholder
                $this->candidates[$hypothesisId] = $candidate;
                return 'status updated: TESTABLE';
            }
        }
    }

    public function generateTestPlan(string $hypothesisId): array
    {
        if (!isset($this->candidates[$hypothesisId])) {
            return ['error' => 'hypothesis not found'];
        }

        $candidate = $this->candidates[$hypothesisId];
        $this->test_plans[$hypothesisId] = [
            'hypothesis_id' => $hypothesisId,
            'expected_observations' => $candidate->predicted_observations,
            'falsification_conditions' => $candidate->falsification_conditions,
            'test_type' => 'discriminating_observation',
            'required_authorization' => true,
        ];
        return $this->test_plans[$hypothesisId];
    }

    public function getCandidate(string $hypothesisId): ?HypothesisCandidate
    {
        return $this->candidates[$hypothesisId] ?? null;
    }

    public function allCandidates(): array
    {
        return array_map(fn($c) => $c->toArray(), array_values($this->candidates));
    }

    /** Invariants (§4). */
    public function invariants(): array
    {
        return [
            'immutable_original_data',
            'hypothesis_lineage_preserved',
            'falsification_conditions_always_present',
            'no_auto_admission_without_governance',
            'each_hypothesis_has_discriminating_test_plan',
            'negative_results_preserved',
        ];
    }

    /** Metrics (§5). */
    public function metrics(): array
    {
        return [
            'hypothesis_generation_rate',
            'falsification_rate',
            'test_coverage',
            'evidence_completeness',
            'provenance_coverage',
        ];
    }
}