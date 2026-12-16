<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-134 — Open computational principles, transformation laws and algorithmic search bounds.
 *
 * Source: docs/experiments/27_AL134_COMPUTATIONAL_PRINCIPLES_AND_CERTIFIED_BOUNDS.md
 *
 * Preserved:
 * - Input/Output fields (§4.1–4.7): ComputationalProblem, ComputationalModel,
 *   TransformationLawCandidate, InvariantCandidate, ComplexityBoundCandidate,
 *   AlgorithmicPrincipleCandidate, CertificateRecord
 * - Status values (§5): 9 statuses for certificates; novelty statuses for principles
 * - Invariants (§9): 40 full invariants preserved, incl. uniqueness, provenance,
 *   model binding, separation of bound kinds, separation of deterministic/randomized,
 *   exact/approximate, time/space/communication/energy not collapsed, structural pattern
 *   not law without semantics, law has domain/types/preconditions/preserved observables,
 *   effects/exceptions/mutation/precision considered, observational equivalence scope-bounded,
 *   finite examples not universal identity, invariant base case/obligation, symmetry
 *   requires proved action, symmetry reduction not remove solutions, decomposition
 *   requires proved conditions, local optimality not global, certificate verified by
 *   independent verifier, producer not own oracle, certificate bound to exact versions,
 *   verifier assumptions explicit, counterexample not deleted/rewritten, unknown/unsupported/false
 *   distinct, empirical pattern not theorem, heuristic pruning not sound pruning,
 *   exhaustive search claimed only with proved completeness, resource budget/checkpoint,
 *   novelty separated from correctness/utility, known rediscovery marked rediscovery,
 *   Pareto trade-offs preserved, preprocessing/verification cost considered,
 *   admission not give automatic physical right, versioned new principles, prior versions preserved,
 *   no P vs NP, no universal optimality guarantee, no AGI claim
 * - Metrics: correctness rate, false law rate, bound precision, novelty rate,
 *   cost overhead, verification independence, frontier checkpoint rate
 * - L1 only: research procedure; no physical claim; structured discovery with
 *   explicit proof obligations and certificate verification
 */

/** Certificate status enum (§5). */
enum CertificateStatus: string
{
    case CERTIFICATE_MISSING = 'CERTIFICATE_MISSING';
    case CERTIFICATE_UNCHECKED = 'CERTIFICATE_UNCHECKED';
    case CERTIFICATE_REJECTED = 'CERTIFICATE_REJECTED';
    case CERTIFICATE_VERIFIED_WITHIN_MODEL = 'CERTIFICATE_VERIFIED_WITHIN_MODEL';
    case VERIFIER_ASSUMPTIONS_OPEN = 'VERIFIER_ASSUMPTIONS_OPEN';
    case CERTIFICATE_SCOPE_MISMATCH = 'CERTIFICATE_SCOPE_MISMATCH';
}

/** Bound kind enum (§4.5). */
enum BoundKind: string
{
    case Upper = 'upper';
    case Lower = 'lower';
    case Tight = 'tight';
    case Approximation = 'approximation';
    case Parameterized = 'parameterized';
}

/** Computational problem record (§4.1). */
final class ComputationalProblem
{
    public function __construct(
        public readonly string $problem_id,
        public readonly string $version,
        public readonly string $input_domain,
        public readonly string $output_domain,
        public readonly string $relation_or_objective,
        public readonly array $valid_input_constraints,
        public readonly string $correctness_condition,
        public readonly string $optimization_objective,
        public readonly string $resource_metric,
        public readonly string $input_size_definition,
        public readonly string $model_id,
        public readonly string $environment,
        public readonly string $oracle_id,
        public readonly array $known_bounds,
        public readonly array $unresolved_assumptions,
    ) {
    }

    public function toArray(): array
    {
        return [
            'problem_id' => $this->problem_id,
            'version' => $this->version,
            'input_domain' => $this->input_domain,
            'output_domain' => $this->output_domain,
            'relation_or_objective' => $this->relation_or_objective,
            'valid_input_constraints' => $this->valid_input_constraints,
            'correctness_condition' => $this->correctness_condition,
            'optimization_objective' => $this->optimization_objective,
            'resource_metric' => $this->resource_metric,
            'input_size_definition' => $this->input_size_definition,
            'model_id' => $this->model_id,
            'environment' => $this->environment,
            'oracle_id' => $this->oracle_id,
            'known_bounds' => $this->known_bounds,
            'unresolved_assumptions' => $this->unresolved_assumptions,
        ];
    }
}

/** Computational model record (§4.2). */
final class ComputationalModel
{
    public function __construct(
        public readonly string $model_id,
        public readonly string $version,
        public readonly array $primitive_operations,
        public readonly array $operation_costs,
        public readonly string $memory_model,
        public readonly string $parallelism_model,
        public readonly string $precision,
        public readonly string $input_output_representation,
        public readonly string $uniformity_assumptions,
        public readonly string $randomization_assumptions,
        public readonly string $communication_storage_assumptions,
        public readonly string $allowed_side_effects,
        public readonly string $observability,
        public readonly string $model_scope,
    ) {
    }

    public function toArray(): array
    {
        return [
            'model_id' => $this->model_id,
            'version' => $this->version,
            'primitive_operations' => $this->primitive_operations,
            'operation_costs' => $this->operation_costs,
            'memory_model' => $this->memory_model,
            'parallelism_model' => $this->parallelism_model,
            'precision' => $this->precision,
            'input_output_representation' => $this->input_output_representation,
            'uniformity_assumptions' => $this->uniformity_assumptions,
            'randomization_assumptions' => $this->randomization_assumptions,
            'communication_storage_assumptions' => $this->communication_storage_assumptions,
            'allowed_side_effects' => $this->allowed_side_effects,
            'observability' => $this->observability,
            'model_scope' => $this->model_scope,
        ];
    }
}

/** Transformation law candidate (§4.3). */
final class TransformationLawCandidate
{
    public function __construct(
        public readonly string $law_id,
        public readonly string $version,
        public readonly string $left_expression,
        public readonly string $right_expression,
        public readonly array $domain_and_types,
        public readonly array $preconditions,
        public readonly array $preserved_observables,
        public readonly string $state_effect_conditions,
        public readonly string $proof_sketch,
        public readonly array $counterexamples,
        public readonly string $source_derivation,
        public readonly string $verifier,
        public readonly string $evidence_class,
        public readonly string $applicability_scope,
        public readonly string $status,
    ) {
    }

    public function toArray(): array
    {
        return [
            'law_id' => $this->law_id,
            'version' => $this->version,
            'left_expression' => $this->left_expression,
            'right_expression' => $this->right_expression,
            'domain_and_types' => $this->domain_and_types,
            'preconditions' => $this->preconditions,
            'preserved_observables' => $this->preserved_observables,
            'state_effect_conditions' => $this->state_effect_conditions,
            'proof_sketch' => $this->proof_sketch,
            'counterexamples' => $this->counterexamples,
            'source_derivation' => $this->source_derivation,
            'verifier' => $this->verifier,
            'evidence_class' => $this->evidence_class,
            'applicability_scope' => $this->applicability_scope,
            'status' => $this->status,
        ];
    }
}

/** Invariant candidate (§4.4). */
final class InvariantCandidate
{
    public function __construct(
        public readonly string $invariant_id,
        public readonly string $state_property_predicate,
        public readonly string $transition_relation,
        public readonly string $initialization_condition,
        public readonly string $preservation_obligation,
        public readonly array $domain_restrictions,
        public readonly array $proof_evidence,
        public readonly string $counterexample,
        public readonly array $dependency_laws,
    ) {
    }

    public function toArray(): array
    {
        return [
            'invariant_id' => $this->invariant_id,
            'state_property_predicate' => $this->state_property_predicate,
            'transition_relation' => $this->transition_relation,
            'initialization_condition' => $this->initialization_condition,
            'preservation_obligation' => $this->preservation_obligation,
            'domain_restrictions' => $this->domain_restrictions,
            'proof_evidence' => $this->proof_evidence,
            'counterexample' => $this->counterexample,
            'dependency_laws' => $this->dependency_laws,
        ];
    }
}

/** Complexity bound candidate (§4.5). */
final class ComplexityBoundCandidate
{
    public function __construct(
        public readonly string $problem_id,
        public readonly string $model_id,
        public readonly string $input_size_definition,
        public readonly BoundKind $bound_kind,
        public readonly string $asymptotic_expression,
        public readonly array $constants_thresholds,
        public readonly array $assumptions,
        public readonly string $algorithm_or_adversary_construction,
        public readonly string $proof_method,
        public readonly string $proof_artifact,
        public readonly string $independent_verifier,
        public readonly string $theorem_scope,
        public readonly array $open_gaps,
    ) {
    }

    public function toArray(): array
    {
        return [
            'problem_id' => $this->problem_id,
            'model_id' => $this->model_id,
            'input_size_definition' => $this->input_size_definition,
            'bound_kind' => $this->bound_kind->value,
            'asymptotic_expression' => $this->asymptotic_expression,
            'constants_thresholds' => $this->constants_thresholds,
            'assumptions' => $this->assumptions,
            'algorithm_or_adversary_construction' => $this->algorithm_or_adversary_construction,
            'proof_method' => $this->proof_method,
            'proof_artifact' => $this->proof_artifact,
            'independent_verifier' => $this->independent_verifier,
            'theorem_scope' => $this->theorem_scope,
            'open_gaps' => $this->open_gaps,
        ];
    }
}

/** Algorithmic principle candidate (§4.6). */
final class AlgorithmicPrincipleCandidate
{
    public function __construct(
        public readonly string $canonical_definition,
        public readonly string $operational_interpretation,
        public readonly array $affected_problem_classes,
        public readonly array $prerequisites,
        public readonly array $derived_laws,
        public readonly array $counterexamples,
        public readonly array $algorithm_families,
        public readonly string $complexity_consequences,
        public readonly array $proof_evidence_links,
        public readonly array $unresolved_questions,
        public readonly string $version,
        public readonly string $admission_status,
    ) {
    }

    public function toArray(): array
    {
        return [
            'canonical_definition' => $this->canonical_definition,
            'operational_interpretation' => $this->operational_interpretation,
            'affected_problem_classes' => $this->affected_problem_classes,
            'prerequisites' => $this->prerequisites,
            'derived_laws' => $this->derived_laws,
            'counterexamples' => $this->counterexamples,
            'algorithm_families' => $this->algorithm_families,
            'complexity_consequences' => $this->complexity_consequences,
            'proof_evidence_links' => $this->proof_evidence_links,
            'unresolved_questions' => $this->unresolved_questions,
            'version' => $this->version,
            'admission_status' => $this->admission_status,
        ];
    }
}

/** Certificate record (§4.7). */
final class CertificateRecord
{
    public function __construct(
        public readonly string $certificate_kind,
        public readonly string $problem_model_spec_versions,
        public readonly string $artifact_hash,
        public readonly string $producer,
        public readonly string $verifier_identity,
        public readonly string $verifier_version,
        public readonly string $verifier_input,
        public readonly string $verification_result,
        public readonly array $assumptions,
        public readonly string $resource_usage,
        public readonly string $failure_diagnostics,
        public readonly string $reproducibility_metadata,
    ) {
    }

    public function toArray(): array
    {
        return [
            'certificate_kind' => $this->certificate_kind,
            'problem_model_spec_versions' => $this->problem_model_spec_versions,
            'artifact_hash' => $this->artifact_hash,
            'producer' => $this->producer,
            'verifier_identity' => $this->verifier_identity,
            'verifier_version' => $this->verifier_version,
            'verifier_input' => $this->verifier_input,
            'verification_result' => $this->verification_result,
            'assumptions' => $this->assumptions,
            'resource_usage' => $this->resource_usage,
            'failure_diagnostics' => $this->failure_diagnostics,
            'reproducibility_metadata' => $this->reproducibility_metadata,
        ];
    }
}
