<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-136 — ObservationModel record (level 7 of world model).
 */
final class ObservationModel
{
    public function __construct(
        public readonly string $latent_state,
        public readonly string $measured_signal,
        public readonly string $sensor_instrument,
        public readonly string $calibration,
        public readonly string $sampling_rate,
        public readonly string $delay,
        public readonly string $noise_model,
        public readonly float $bias_drift,
        public readonly string $saturation,
        public readonly string $missingness,
        public readonly string $measurement_transform,
        public readonly string $uncertainty,
        public readonly array $failure_modes,
    ) {
    }

    public function toArray(): array
    {
        return [
            'latent_state' => $this->latent_state,
            'measured_signal' => $this->measured_signal,
            'sensor_instrument' => $this->sensor_instrument,
            'calibration' => $this->calibration,
            'sampling_rate' => $this->sampling_rate,
            'delay' => $this->delay,
            'noise_model' => $this->noise_model,
            'bias_drift' => $this->bias_drift,
            'saturation' => $this->saturation,
            'missingness' => $this->missingness,
            'measurement_transform' => $this->measurement_transform,
            'uncertainty' => $this->uncertainty,
            'failure_modes' => $this->failure_modes,
        ];
    }
}
