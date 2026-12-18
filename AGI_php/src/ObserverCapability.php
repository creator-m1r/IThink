<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-138 — ObserverCapability record (§5.2).
 * Capability описывает допустимый диапазон возможностей, а не гарантирует, что каждое конкретное измерение качественно.
 */
final class ObserverCapability
{
    public function __construct(
        public readonly string $capability_id,
        public readonly string $observation_modality,
        public readonly array $measurable_variables,
        public readonly string $range_domain,
        public readonly string $resolution,
        public readonly string $sampling_rate,
        public readonly string $field_of_view_coverage,
        public readonly string $latency,
        public readonly string $precision_accuracy_characterization,
        public readonly string $calibration_status,
        public readonly string $operational_conditions,
        public readonly array $constraints,
        public readonly string $permission_requirement,
        public readonly array $known_blind_spots,
    ) {
    }

    public function toArray(): array
    {
        return [
            'capability_id' => $this->capability_id,
            'observation_modality' => $this->observation_modality,
            'measurable_variables' => $this->measurable_variables,
            'range_domain' => $this->range_domain,
            'resolution' => $this->resolution,
            'sampling_rate' => $this->sampling_rate,
            'field_of_view_coverage' => $this->field_of_view_coverage,
            'latency' => $this->latency,
            'precision_accuracy_characterization' => $this->precision_accuracy_characterization,
            'calibration_status' => $this->calibration_status,
            'operational_conditions' => $this->operational_conditions,
            'constraints' => $this->constraints,
            'permission_requirement' => $this->permission_requirement,
            'known_blind_spots' => $this->known_blind_spots,
        ];
    }
}