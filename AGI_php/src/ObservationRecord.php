<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Observation record.
 */
final class ObservationRecord
{
    public function __construct(
        public readonly string $observation_id,
        public readonly string $experiment_id,
        public readonly string $experiment_version,
        public readonly string $raw_data_reference,
        public readonly string $raw_data_hash,
        public readonly string $acquisition_timestamp,
        public readonly string $instrument_or_simulator_identity,
        public readonly string $calibration_state,
        public readonly string $environment,
        public readonly string $operator_or_automation_provenance,
        public readonly array $protocol_deviations,
        public readonly array $missingness,
        public readonly float $measurement_uncertainty,
        public readonly array $transformations,
        public readonly array $quality_flags,
        public readonly string $immutable_raw_record_pointer,
    ) {
    }

    public function toArray(): array
    {
        return [
            'observation_id' => $this->observation_id,
            'experiment_id' => $this->experiment_id,
            'experiment_version' => $this->experiment_version,
            'raw_data_reference' => $this->raw_data_reference,
            'raw_data_hash' => $this->raw_data_hash,
            'acquisition_timestamp' => $this->acquisition_timestamp,
            'instrument_or_simulator_identity' => $this->instrument_or_simulator_identity,
            'calibration_state' => $this->calibration_state,
            'environment' => $this->environment,
            'operator_or_automation_provenance' => $this->operator_or_automation_provenance,
            'protocol_deviations' => $this->protocol_deviations,
            'missingness' => $this->missingness,
            'measurement_uncertainty' => $this->measurement_uncertainty,
            'transformations' => $this->transformations,
            'quality_flags' => $this->quality_flags,
            'immutable_raw_record_pointer' => $this->immutable_raw_record_pointer,
        ];
    }
}