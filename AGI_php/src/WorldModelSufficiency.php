<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-125 — World-model sufficiency: determining whether the world model captures
 * all relevant entities, relations, and causal chains; checking completeness of
 * knowledge statuses, epistemic coverage, conflict resolution, and whether
 * additional data/experiments are needed. L1 research procedure only.
 *
 * Source: docs/human-thought-algorithms/125_WORLD_MODEL_SUFFICIENCY_CHECK.md
 *
 * Preserved:
 * - World state attributes with KnowledgeStatus per attribute (AL-108).
 * - Epistemic status progresses UNKNOWN → DERIVED_CANDIDATE → CONFIRMED/RETRACTED.
 * - Conflict records: incompatibilities between claims, minimal sets, common deps.
 * - Provenance lineage for each derived claim.
 * - Sufficiency checks: does the current ontology contain enough to answer queries?
 * - Completion criteria §13; metrics §12 enumerated separately.
 * - Invariants preserved; no candidate submitted via summary alone.
 * - L1 only: research procedure, no validation/experiments claimed.
 */

enum SufficiencyVerdict: string
{
    case Sufficient = 'SUFFICIENT';
    case InsufficientData = 'INSUFFICIENT_DATA';
    case NeedsExperiment = 'NEEDS_EXPERIMENT';
    case NeedsGovernance = 'NEEDS_GOVERNANCE';
    case Unresolved = 'UNRESOLVED';
}

final class SufficiencyRecord
{
    public function __construct(
        public readonly string $worldModelId,
        public readonly SufficiencyVerdict $verdict,
        public readonly array $missingEntities = [],
        public readonly array $missingAttributes = [],
        public readonly array $conflicts = [],
        public readonly array $unknownVariables = [],
        public readonly array $handoffs = [],
        public readonly array $recommendations = [],
        public readonly string $reason = '',
    ) {}

    public function toArray(): array
    {
        return [
            'worldModelId' => $this->worldModelId, 'verdict' => $this->verdict->value,
            'missingEntities' => $this->missingEntities, 'missingAttributes' => $this->missingAttributes,
            'conflicts' => $this->conflicts, 'unknownVariables' => $this->unknownVariables,
            'handoffs' => $this->handoffs, 'recommendations' => $this->recommendations,
            'reason' => $this->reason,
        ];
    }
}

/** Main manager: evaluates world-model sufficiency across checks. */
final class WorldModelSufficiency
{
    /** @var array<string,WorldStateRecord> key: worldModelId@stateVersion */
    private array $records = [];

    public function register(WorldStateRecord $record): void
    {
        $key = $record->worldModelId . '@' . $record->stateVersion;
        $this->records[$key] = $record;
    }

    /**
     * Evaluate sufficiency of the active world state record.
     * - Unknown variables ≠ absent (invariant).
     * - Missing coverage flagged; conflicts preserved.
     */
    public function evaluate(string $worldModelId, int $stateVersion): array
    {
        $key = $worldModelId . '@' . $stateVersion;
        $record = $this->records[$key] ?? null;
        if (!$record) return ['error' => 'WORLD_STATE_NOT_FOUND'];

        $missingAttributes = [];
        $unknownVariables = [];
        $conflicts = [];
        foreach ($record->attributes as $attr) {
            if ($attr->status === KnowledgeStatus::Unknown) {
                $missingAttributes[] = $attr->name;
            }
        }
        foreach ($record->unknowns as $u) {
            $unknownVariables[] = $u;
        }
        foreach ($record->conflicts as $c) {
            $conflicts[] = $c;
        }

        $recommendations = [];
        $handoffs = [];
        if ($missingAttributes !== []) {
            $recommendations[] = 'collect missing attribute data';
        }
        if ($unknownVariables !== []) {
            $recommendations[] = 'unknown variables remain — do not treat as absent';
            $handoffs[] = 'AL-126 spatiotemporal / AL-127 affordance context needed';
        }
        if ($conflicts !== []) {
            $recommendations[] = 'resolve conflicts before sufficiency';
            $handoffs[] = 'AL-103 conflict analysis';
        }
        if ($record->latentCandidates !== []) {
            $handoffs[] = 'AL-121 representation discovery';
        }

        $verdict = SufficiencyVerdict::InsufficientData;
        if ($missingAttributes === [] && $unknownVariables === [] && $conflicts === []) {
            $verdict = SufficiencyVerdict::Sufficient;
        } elseif ($missingAttributes !== [] || $unknownVariables !== []) {
            $verdict = SufficiencyVerdict::NeedsExperiment;
        } elseif ($conflicts !== []) {
            $verdict = SufficiencyVerdict::NeedsGovernance;
        } else {
            $verdict = SufficiencyVerdict::Unresolved;
        }

        $result = new SufficiencyRecord($worldModelId, $verdict, [], $missingAttributes, $conflicts, $unknownVariables, $handoffs, $recommendations,
            'sufficiency check AL-125 (L1); verdict does not imply control authority');
        return ['sufficiency' => $result->toArray()];
    }

    public function invariants(): array
    {
        return [
            'unknown_variable_neq_absent',
            'knowledge_status_not_confidence_ladder',
            'conflict_preserved_not_voted',
            'provenance_lineage_complete_per_claim',
            'sufficiency_verdict_explicit',
            'no_auto_control_from_prediction_sufficiency',
        ];
    }

    public function metrics(): array
    {
        return [
            'sufficient world states per query',
            'missing attribute rate',
            'conflict resolution rate',
            'handoff completion',
            'unknown variable reduction',
        ];
    }
}