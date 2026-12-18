<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-138 — ObserverRecord record (§5.1).
 * Identity наблюдателя не должна автоматически наследовать достоверность или полномочия другого источника.
 */
final class ObserverRecord
{
    public function __construct(
        public readonly string $observer_id,
        public readonly string $version,
        public readonly string $observer_kind,
        public readonly string $owner_controller,
        public readonly string $authority_scope,
        public readonly array $capabilities,
        public readonly array $unavailable_capabilities,
        public readonly array $sensor_channel_registry,
        public readonly array $coordinate_time_frames,
        public readonly array $calibration_references,
        public readonly string $access_policy,
        public readonly string $operational_status,
        public readonly array $known_failure_modes,
        public readonly string $provenance,
        public readonly string $validity_interval,
    ) {
    }

    public function toArray(): array
    {
        return [
            'observer_id' => $this->observer_id,
            'version' => $this->version,
            'observer_kind' => $this->observer_kind,
            'owner_controller' => $this->owner_controller,
            'authority_scope' => $this->authority_scope,
            'capabilities' => $this->capabilities,
            'unavailable_capabilities' => $this->unavailable_capabilities,
            'sensor_channel_registry' => $this->sensor_channel_registry,
            'coordinate_time_frames' => $this->coordinate_time_frames,
            'calibration_references' => $this->calibration_references,
            'access_policy' => $this->access_policy,
            'operational_status' => $this->operational_status,
            'known_failure_modes' => $this->known_failure_modes,
            'provenance' => $this->provenance,
            'validity_interval' => $this->validity_interval,
        ];
    }
}