<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-136 — StateVariable record (level 2 of world model).
 */
final class StateVariable
{
    public function __construct(
        public readonly string $variable_id,
        public readonly string $semantic_meaning,
        public readonly string $domain_type,
        public readonly string $unit_dimension,
        public readonly array $range_constraints,
        public readonly string $observability,
        public readonly string $controllability,
        public readonly string $measurement_model,
        public readonly string $uncertainty,
        public readonly string $update_rule_reference,
    ) {
    }

    public function toArray(): array
    {
        return [
            'variable_id' => $this->variable_id,
            'semantic_meaning' => $this->semantic_meaning,
            'domain_type' => $this->domain_type,
            'unit_dimension' => $this->unit_dimension,
            'range_constraints' => $this->range_constraints,
            'observability' => $this->observability,
            'controllability' => $this->controllability,
            'measurement_model' => $this->measurement_model,
            'uncertainty' => $this->uncertainty,
            'update_rule_reference' => $this->update_rule_reference,
        ];
    }
}
