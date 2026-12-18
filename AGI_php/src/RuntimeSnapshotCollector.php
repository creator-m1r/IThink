<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-139 — RuntimeSnapshotCollector record (§5.5).
 * Snapshot of the running system: loaded components, active capabilities, task queues,
 * resource counters (memory/CPU/storage/network), errors, dependency health, permissions.
 * Snapshot provenance and sampling gaps explicitly recorded (§5.5).
 */
final class RuntimeSnapshotCollector
{
    public function __construct(
        public readonly string $snapshot_id,
        public readonly string $system_identity,
        public readonly string $build_identity,
        public readonly string $runtime_identity,
        public readonly string $timestamp,
        public readonly string $clock_source,
        public readonly array $loaded_components,
        public readonly array $active_capabilities,
        public readonly string $task_queue_state,
        public readonly int $memory_counter,
        public readonly int $cpu_counter,
        public readonly int $storage_counter,
        public readonly int $network_counter,
        public readonly array $errors_warnings,
        public readonly string $dependency_health,
        public readonly string $permission_state,
        public readonly array $degraded_modes,
        public readonly string $sampling_gaps,
        public readonly string $snapshot_provenance,
    ) {
    }

    public function toArray(): array
    {
        return [
            'snapshot_id' => $this->snapshot_id,
            'system_identity' => $this->system_identity,
            'build_identity' => $this->build_identity,
            'runtime_identity' => $this->runtime_identity,
            'timestamp' => $this->timestamp,
            'clock_source' => $this->clock_source,
            'loaded_components' => $this->loaded_components,
            'active_capabilities' => $this->active_capabilities,
            'task_queue_state' => $this->task_queue_state,
            'memory_counter' => $this->memory_counter,
            'cpu_counter' => $this->cpu_counter,
            'storage_counter' => $this->storage_counter,
            'network_counter' => $this->network_counter,
            'errors_warnings' => $this->errors_warnings,
            'dependency_health' => $this->dependency_health,
            'permission_state' => $this->permission_state,
            'degraded_modes' => $this->degraded_modes,
            'sampling_gaps' => $this->sampling_gaps,
            'snapshot_provenance' => $this->snapshot_provenance,
        ];
    }
}
