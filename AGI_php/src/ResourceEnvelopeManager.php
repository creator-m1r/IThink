<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-139 — ResourceEnvelopeManager record (§5.8).
 * CPU, memory, storage, network, energy budget with units, source, measurement resolution.
 * Unknown resources must be marked unknown, not zero (§12 invariant 42).
 * Resource exhaustion is never masked as a logical error (§12 invariant 22).
 */
final class ResourceEnvelopeManager
{
    public function __construct(
        public readonly string $resource_id,
        public readonly string $cpu_quota_observed_use,
        public readonly string $memory_limit_observed_use,
        public readonly string $storage_budget_io,
        public readonly string $network_allowance,
        public readonly string $energy_budget,
        public readonly int $concurrency,
        public readonly string $deadline,
        public readonly int $queue_capacity,
        public readonly string $thermal_operational_constraints,
        public readonly string $measurement_resolution_source,
    ) {
    }

    public function toArray(): array
    {
        return [
            'resource_id' => $this->resource_id,
            'cpu_quota_observed_use' => $this->cpu_quota_observed_use,
            'memory_limit_observed_use' => $this->memory_limit_observed_use,
            'storage_budget_io' => $this->storage_budget_io,
            'network_allowance' => $this->network_allowance,
            'energy_budget' => $this->energy_budget,
            'concurrency' => $this->concurrency,
            'deadline' => $this->deadline,
            'queue_capacity' => $this->queue_capacity,
            'thermal_operational_constraints' => $this->thermal_operational_constraints,
            'measurement_resolution_source' => $this->measurement_resolution_source,
        ];
    }
}
