<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-139 — CapabilityContractChecker record (§5.3).
 * Validates capability preconditions, postconditions, invariants, envelope conditions.
 * Status ladder: declared → implemented_unverified → build_verified → runtime_smoke_tested
 * → functionally_tested → independently_verified → field_validated → suspended → expired.
 * No status transition without evidence (§12 invariant 11).
 */
final class CapabilityContractChecker
{
    public function __construct(
        public readonly string $capability_id,
        public readonly string $version,
        public readonly string $operation,
        public readonly array $input_types,
        public readonly array $output_types,
        public readonly array $preconditions,
        public readonly array $postconditions,
        public readonly array $invariants,
        public readonly array $required_components,
        public readonly array $required_configuration,
        public readonly array $permission_requirements,
        public readonly string $resource_envelope,
        public readonly array $failure_modes,
        public readonly string $timeout_behavior,
        public readonly string $cancellation_behavior,
        public readonly array $evidence_references,
        public readonly string $validated_scope,
        public readonly string $unsupported_cases,
    ) {
    }

    public function toArray(): array
    {
        return [
            'capability_id' => $this->capability_id,
            'version' => $this->version,
            'operation' => $this->operation,
            'input_types' => $this->input_types,
            'output_types' => $this->output_types,
            'preconditions' => $this->preconditions,
            'postconditions' => $this->postconditions,
            'invariants' => $this->invariants,
            'required_components' => $this->required_components,
            'required_configuration' => $this->required_configuration,
            'permission_requirements' => $this->permission_requirements,
            'resource_envelope' => $this->resource_envelope,
            'failure_modes' => $this->failure_modes,
            'timeout_behavior' => $this->timeout_behavior,
            'cancellation_behavior' => $this->cancellation_behavior,
            'evidence_references' => $this->evidence_references,
            'validated_scope' => $this->validated_scope,
            'unsupported_cases' => $this->unsupported_cases,
        ];
    }
}
