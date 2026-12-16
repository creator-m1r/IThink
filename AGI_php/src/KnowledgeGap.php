<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-135 — Knowledge Gap record.
 * Gap kind enum and status enum.
 */
enum GapKind: string
{
    case MissingRelation = 'missing_relation';
    case MissingMechanism = 'missing_mechanism';
    case ConflictingEvidence = 'conflicting_evidence';
    case UnexplainedObservation = 'unexplained_observation';
    case UnknownBoundary = 'unknown_boundary';
    case UntestedPrediction = 'untested_prediction';
    case ModelDisagreement = 'model_disagreement';
    case MeasurementGap = 'measurement_gap';
    case RepresentationGap = 'representation_gap';
}

enum KnowledgeGapStatus: string
{
    case DETECTED = 'DETECTED';
    case VERIFIED = 'VERIFIED';
    case SEARCH_FAILURE = 'SEARCH_FAILURE';
    case DATA_GAP = 'DATA_GAP';
    case MEASUREMENT_GAP = 'MEASUREMENT_GAP';
    case MODEL_GAP = 'MODEL_GAP';
    case RESOLVED = 'RESOLVED';
    case DEFERRED = 'DEFERRED';
}

final class KnowledgeGap
{
    public function __construct(
        public readonly string $gap_id,
        public readonly string $version,
        public readonly string $domain,
        public readonly array $concept_ids,
        public readonly GapKind $gap_kind,
        public readonly array $supporting_records,
        public readonly array $contradictory_records,
        public readonly string $scope,
        public readonly string $confidence,
        public readonly string $uncertainty_representation,
        public readonly string $provenance,
        public readonly string $relevance,
        public readonly array $known_attempts,
        public readonly KnowledgeGapStatus $status,
        public readonly array $review_history,
    ) {
    }

    public function toArray(): array
    {
        return [
            'gap_id' => $this->gap_id,
            'version' => $this->version,
            'domain' => $this->domain,
            'concept_ids' => $this->concept_ids,
            'gap_kind' => $this->gap_kind->value,
            'supporting_records' => $this->supporting_records,
            'contradictory_records' => $this->contradictory_records,
            'scope' => $this->scope,
            'confidence' => $this->confidence,
            'uncertainty_representation' => $this->uncertainty_representation,
            'provenance' => $this->provenance,
            'relevance' => $this->relevance,
            'known_attempts' => $this->known_attempts,
            'status' => $this->status->value,
            'review_history' => $this->review_history,
        ];
    }
}