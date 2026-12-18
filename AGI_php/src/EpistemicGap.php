<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-138 — EpistemicGap record (§11.1).
 * Конкретизированная неизвестность, для которой определены вопрос, scope, текущие свидетельства и критерий возможного разрешения.
 */
final class EpistemicGap
{
    public function __construct(
        public readonly string $gap_id,
        public readonly string $target_question_or_claim,
        public readonly string $current_belief_state,
        public readonly string $missing_variable_or_evidence,
        public readonly array $candidate_hypotheses,
        public readonly string $scope,
        public readonly string $why_existing_evidence_is_insufficient,
        public readonly array $possible_observation_channels,
        public readonly string $stopping_criteria,
    ) {
    }

    public function toArray(): array
    {
        return [
            'gap_id' => $this->gap_id,
            'target_question_or_claim' => $this->target_question_or_claim,
            'current_belief_state' => $this->current_belief_state,
            'missing_variable_or_evidence' => $this->missing_variable_or_evidence,
            'candidate_hypotheses' => $this->candidate_hypotheses,
            'scope' => $this->scope,
            'why_existing_evidence_is_insufficient' => $this->why_existing_evidence_is_insufficient,
            'possible_observation_channels' => $this->possible_observation_channels,
            'stopping_criteria' => $this->stopping_criteria,
        ];
    }
}