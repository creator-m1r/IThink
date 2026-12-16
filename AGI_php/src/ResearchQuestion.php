<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * ResearchQuestion record.
 */
final class ResearchQuestion
{
    public function __construct(
        public readonly string $question_id,
        public readonly string $version,
        public readonly string $normalized_question,
        public readonly string $operational_formulation,
        public readonly string $target_unknown,
        public readonly string $domain,
        public readonly string $scope,
        public readonly string $motivation,
        public readonly array $linked_gaps,
        public readonly array $prior_work,
        public readonly array $answer_types,
        public readonly array $observables,
        public readonly array $candidate_interventions,
        public readonly array $constraints,
        public readonly array $success_criteria,
        public readonly array $disconfirmation_criteria,
        public readonly string $feasibility,
        public readonly string $risk_class,
        public readonly string $resource_budget,
        public readonly string $priority_rationale,
        public readonly string $provenance,
        public readonly ResearchQuestionState $state,
    ) {
    }

    public function toArray(): array
    {
        return [
            'question_id' => $this->question_id,
            'version' => $this->version,
            'normalized_question' => $this->normalized_question,
            'operational_formulation' => $this->operational_formulation,
            'target_unknown' => $this->target_unknown,
            'domain' => $this->domain,
            'scope' => $this->scope,
            'motivation' => $this->motivation,
            'linked_gaps' => $this->linked_gaps,
            'prior_work' => $this->prior_work,
            'answer_types' => $this->answer_types,
            'observables' => $this->observables,
            'candidate_interventions' => $this->candidate_interventions,
            'constraints' => $this->constraints,
            'success_criteria' => $this->success_criteria,
            'disconfirmation_criteria' => $this->disconfirmation_criteria,
            'feasibility' => $this->feasibility,
            'risk_class' => $this->risk_class,
            'resource_budget' => $this->resource_budget,
            'priority_rationale' => $this->priority_rationale,
            'provenance' => $this->provenance,
            'state' => $this->state->value,
        ];
    }
}