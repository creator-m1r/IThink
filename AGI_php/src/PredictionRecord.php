<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Prediction record.
 */
final class PredictionRecord
{
    public function __construct(
        public readonly string $prediction_id,
        public readonly string $hypothesis_id,
        public readonly string $hypothesis_version,
        public readonly array $experiment_conditions,
        public readonly array $predicted_observables,
        public readonly array $predicted_range_or_distribution,
        public readonly string $prediction_time,
        public readonly array $derivation_trace,
        public readonly string $calibration_status,
        public readonly string $uncertainty_model,
        public readonly string $distinguishing_power,
        public readonly string $pre_registration_hash,
        public readonly bool $hidden_holdout_flag,
    ) {
    }

    public function toArray(): array
    {
        return [
            'prediction_id' => $this->prediction_id,
            'hypothesis_id' => $this->hypothesis_id,
            'hypothesis_version' => $this->hypothesis_version,
            'experiment_conditions' => $this->experiment_conditions,
            'predicted_observables' => $this->predicted_observables,
            'predicted_range_or_distribution' => $this->predicted_range_or_distribution,
            'prediction_time' => $this->prediction_time,
            'derivation_trace' => $this->derivation_trace,
            'calibration_status' => $this->calibration_status,
            'uncertainty_model' => $this->uncertainty_model,
            'distinguishing_power' => $this->distinguishing_power,
            'pre_registration_hash' => $this->pre_registration_hash,
            'hidden_holdout_flag' => $this->hidden_holdout_flag,
        ];
    }
}