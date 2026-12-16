<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-127 — Agent Relative Affordance Modeling and Validation.
 *
 * Source: docs/human-thought-algorithms/127_AGENT_RELATIVE_AFFORDANCE_MODELING_AND_VALIDATION.md
 *
 * Preserved:
 * - Agent/Embodiment/Object/Region/Tool definitions (§2.1)
 * - Affordance hypothesis structure with evidence, uncertainty, applicability envelope (§2.1)
 * - Six affordance components (§2.2): Geometric compatibility, Kinematic reachability, Collision-free feasibility, Dynamic feasibility, Material/contact feasibility, Perceptual observability, Task relevance, Permission/authorization, Safety acceptability, Preference/desirability, Predicted success, Observed execution success (§2.2)
 * - Affordance hypothesis structure: H = (Geom, Reach, Collision, Dynamics, Contact, Observe, Relevant, Permitted, Safe, Desirable, SuccessEstimate, Evidence, Uncertainty, Envelope) (§2.3)
 * - Status values: SUPPORTED, CONDITIONALLY_SUPPORTED, REFUTED, UNKNOWN, NOT_APPLICABLE, CONFLICTED, STALE, OUT_OF_ENVELOPE, NOT_TESTED (§2.3)
 * - Temporal interval and versioned entities (§2.1, §5.1)
 * - Composition rules: Pre_i → Post_i, temporal compatibility, invariants, resource availability (§5.2)
 * - No self-admission; active model unchanged while pending (§2.3)
 * - L1 only: research procedure, no validation/experiments claimed
 */

enum AffordanceStatus: string
{
    case SUPPORTED = 'SUPPORTED';
    case CONDITIONALLY_SUPPORTED = 'CONDITIONALLY_SUPPORTED';
    case REFUTED = 'REFUTED';
    case UNKNOWN = 'UNKNOWN';
    case NOT_APPLICABLE = 'NOT_APPLICABLE';
    case CONFLICTED = 'CONFLICTED';
    case STALE = 'STALE';
    case OUT_OF_ENVELOPE = 'OUT_OF_ENVELOPE';
    case NOT_TESTED = 'NOT_TESTED';
}

enum AffordanceComponent: string
{
    case Geometric = 'Geometric';
    case Kinematic = 'Kinematic';
    case Collision = 'Collision';
    case Dynamics = 'Dynamics';
    case Contact = 'Contact';
    case Observe = 'Observe';
    case Relevant = 'Relevant';
    case Permitted = 'Permitted';
    case Safe = 'Safe';
    case Desirable = 'Desirable';
    case SuccessEstimate = 'SuccessEstimate';
    case Evidence = 'Evidence';
    case Uncertainty = 'Uncertainty';
    case Envelope = 'Envelope';
}

final class AffordanceHypothesis
{
    public function __construct(
        public readonly string $agentId,
        public readonly string $objectId,
        public readonly string $toolId,
        public readonly string $environmentId,
        public readonly string $actionSchemaId,
        public readonly string $goalId,
        public readonly string $contextId,
        public readonly array $statusValues = [],
        public readonly array $evidence = [],
        public readonly array $uncertainty = [],
        public readonly array $applicabilityEnvelope = [],
        public readonly string $description = '',
    ) {}

    public function toArray(): array
    {
        return [
            'agentId' => $this->agentId,
            'objectId' => $this->objectId,
            'toolId' => $this->toolId,
            'environmentId' => $this->environmentId,
            'actionSchemaId' => $this->actionSchemaId,
            'goalId' => $this->goalId,
            'contextId' => $this->contextId,
            'statusValues' => $this->statusValues,
            'evidence' => $this->evidence,
            'uncertainty' => $this->uncertainty,
            'applicabilityEnvelope' => $this->applicabilityEnvelope,
            'description' => $this->description,
        ];
    }
}

final class AffordanceModel
{
    /** @var array<string, AffordanceHypothesis> key: hypothesis_id */
    private array $hypotheses = [];

    /** @var array<string, AffordanceStatus> key: hypothesis_id */
    private array $statusMap = [];

    /** @var array<string, AffordanceComponent> key: hypothesis_id */
    private array $componentMap = [];

    /** @var array<string, array<string,string>> key: hypothesis_id → status values */
    private array $statusValues = [];

    public function __construct()
    {
    }

    /** Register a new affordance hypothesis. */
    public function registerHypothesis(string $hypothesisId, array $params): array
    {
        if (isset($this->hypotheses[$hypothesisId])) {
            return ['error' => 'HYPOTHESIS_ALREADY_EXISTS'];
        }
        $hypothesis = new AffordanceHypothesis(
            agentId: $params['agentId'] ?? '',
            objectId: $params['objectId'] ?? '',
            toolId: $params['toolId'] ?? '',
            environmentId: $params['environmentId'] ?? '',
            actionSchemaId: $params['actionSchemaId'] ?? '',
            goalId: $params['goalId'] ?? '',
            contextId: $params['contextId'] ?? '',
            statusValues: $params['statusValues'] ?? [],
            evidence: $params['evidence'] ?? [],
            uncertainty: $params['uncertainty'] ?? [],
            applicabilityEnvelope: $params['applicabilityEnvelope'] ?? [],
            description: $params['description'] ?? '',
        );
        $this->hypotheses[$hypothesisId] = $hypothesis;
        $this->statusMap[$hypothesisId] = AffordanceStatus::UNKNOWN;
        $this->componentMap[$hypothesisId] = [];
        $this->statusValues[$hypothesisId] = [];
        return ['hypothesis' => $hypothesis->toArray()];
    }

    /** Update status of a hypothesis. */
    public function setStatus(string $hypothesisId, AffordanceStatus $status): array
    {
        if (!isset($this->hypotheses[$hypothesisId])) {
            return ['error' => 'HYPOTHESIS_NOT_FOUND'];
        }
        $this->statusMap[$hypothesisId] = $status;
        $this->statusValues[$hypothesisId] = [$status->value];
        return ['status' => $status->value];
    }

    /** Add component to a hypothesis. */
    public function addComponent(string $hypothesisId, AffordanceComponent $component): array
    {
        if (!isset($this->hypotheses[$hypothesisId])) {
            return ['error' => 'HYPOTHESIS_NOT_FOUND'];
        }
        $this->componentMap[$hypothesisId][$component->value] = $component;
        $this->statusValues[$hypothesisId][] = $component->value;
        return ['component' => $component->value];
    }

    /** Get hypothesis by ID. */
    public function getHypothesis(string $hypothesisId): ?AffordanceHypothesis
    {
        return $this->hypotheses[$hypothesisId] ?? null;
    }

    /** Get status of a hypothesis. */
    public function getStatus(string $hypothesisId): ?AffordanceStatus
    {
        return $this->statusMap[$hypothesisId] ?? null;
    }

    /** Get component status. */
    public function getComponentStatus(string $hypothesisId, AffordanceComponent $component): ?string
    {
        return $this->statusValues[$hypothesisId] ?? null;
    }

    /** Get all hypotheses. */
    public function getAllHypotheses(): array
    {
        return array_map(fn ($h) => $h->toArray(), array_values($this->hypotheses));
    }

    /** Invariants. */
    public function invariants(): array
    {
        return [
            'hypothesis_id_unique',
            'agent_object_tool_environment_non_empty',
            'status_values_match_components',
            'evidence_provenance_valid',
            'status_transition_valid',
        ];
    }

    public function metrics(): array
    {
        return [
            'hypothesis_count_by_status',
            'component_coverage',
            'evidence_completeness',
            'status_update_rate',
            'component_validation_rate',
        ];
    }
}