<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-138 — ObservationCandidate record (§11.2).
 */
final class ObservationCandidate
{
    public function __construct(
        public readonly string $candidate_id,
        public readonly string $observer_or_channel,
        public readonly string $target_and_perspective,
        public readonly string $expected_measurement,
        public readonly string $predicted_visibility_coverage,
        public readonly string $expected_discriminative_power,
        public readonly string $expected_information_gain_or_alternative_utility,
        public readonly string $cost_time_latency,
        public readonly string $risk_safety,
        public readonly string $permissions,
        public readonly string $resource_requirements,
        public readonly string $failure_likelihood,
        public readonly string $validity_assumptions,
    ) {
    }

    public function toArray(): array
    {
        return [
            'candidate_id' => $this->candidate_id,
            'observer_or_channel' => $this->observer_or_channel,
            'target_and_perspective' => $this->target_and_perspective,
            'expected_measurement' => $this->expected_measurement,
            'predicted_visibility_coverage' => $this->predicted_visibility_coverage,
            'expected_discriminative_power' => $this->expected_discriminative_power,
            'expected_information_gain_or_alternative_utility' => $this->expected_information_gain_or_alternative_utility,
            'cost_time_latency' => $this->cost_time_latency,
            'risk_safety' => $this->risk_safety,
            'permissions' => $this->permissions,
            'resource_requirements' => $this->resource_requirements,
            'failure_likelihood' => $this->failure_likelihood,
            'validity_assumptions' => $this->validity_assumptions,
        ];
    }
}