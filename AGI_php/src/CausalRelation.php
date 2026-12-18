<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-136 — CausalRelation record (level 5 of world model).
 */
final class CausalRelation
{
    public function __construct(
        public readonly string $cause_variable,
        public readonly string $process_or_event,
        public readonly string $effect_variable,
        public readonly string $direction,
        public readonly string $lag_time_interval,
        public readonly string $mechanism_reference,
        public readonly array $conditions,
        public readonly array $confounder_set,
        public readonly array $mediator_set,
        public readonly array $effect_modifiers,
        public readonly string $evidence_class,
        public readonly array $identification_assumptions,
        public readonly string $confidence_uncertainty,
        public readonly string $validity_domain,
        public readonly array $competing_graph_alternatives,
    ) {
    }

    public function toArray(): array
    {
        return [
            'cause_variable' => $this->cause_variable,
            'process_or_event' => $this->process_or_event,
            'effect_variable' => $this->effect_variable,
            'direction' => $this->direction,
            'lag_time_interval' => $this->lag_time_interval,
            'mechanism_reference' => $this->mechanism_reference,
            'conditions' => $this->conditions,
            'confounder_set' => $this->confounder_set,
            'mediator_set' => $this->mediator_set,
            'effect_modifiers' => $this->effect_modifiers,
            'evidence_class' => $this->evidence_class,
            'identification_assumptions' => $this->identification_assumptions,
            'confidence_uncertainty' => $this->confidence_uncertainty,
            'validity_domain' => $this->validity_domain,
            'competing_graph_alternatives' => $this->competing_graph_alternatives,
        ];
    }
}
