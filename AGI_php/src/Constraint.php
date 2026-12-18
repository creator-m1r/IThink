<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-136 — Constraint record (level 6 of world model).
 */
final class Constraint
{
    public function __construct(
        public readonly string $expression,
        public readonly array $variables,
        public readonly string $domain,
        public readonly string $unit_consistency,
        public readonly string $hard_soft_classification,
        public readonly string $source,
        public readonly string $validity_range,
        public readonly string $proof_validation_status,
        public readonly string $violation_policy,
    ) {
    }

    public function toArray(): array
    {
        return [
            'expression' => $this->expression,
            'variables' => $this->variables,
            'domain' => $this->domain,
            'unit_consistency' => $this->unit_consistency,
            'hard_soft_classification' => $this->hard_soft_classification,
            'source' => $this->source,
            'validity_range' => $this->validity_range,
            'proof_validation_status' => $this->proof_validation_status,
            'violation_policy' => $this->violation_policy,
        ];
    }
}
