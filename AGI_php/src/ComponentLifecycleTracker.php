<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-139 — ComponentLifecycleTracker record (§5.2).
 * Tracks component lifecycle status transitions: proposed → specified → implemented_unverified
 * → build_included → loaded → operational → degraded → unavailable → deprecated → removed.
 * Runtime operational status requires runtime evidence, not only declaration (§5.2).
 */
final class ComponentLifecycleTracker
{
    public function __construct(
        public readonly string $component_id,
        public readonly string $version,
        public readonly string $declared_role,
        public readonly array $source_paths,
        public readonly array $symbols,
        public readonly array $dependency_edges,
        public readonly string $build_inclusion_status,
        public readonly string $runtime_load_status,
        public readonly array $interfaces_and_contracts,
        public readonly array $required_permissions,
        public readonly string $resource_profile,
        public readonly array $failure_modes,
        public readonly array $test_references,
        public readonly string $owner_governance_policy,
    ) {
    }

    public function toArray(): array
    {
        return [
            'component_id' => $this->component_id,
            'version' => $this->version,
            'declared_role' => $this->declared_role,
            'source_paths' => $this->source_paths,
            'symbols' => $this->symbols,
            'dependency_edges' => $this->dependency_edges,
            'build_inclusion_status' => $this->build_inclusion_status,
            'runtime_load_status' => $this->runtime_load_status,
            'interfaces_and_contracts' => $this->interfaces_and_contracts,
            'required_permissions' => $this->required_permissions,
            'resource_profile' => $this->resource_profile,
            'failure_modes' => $this->failure_modes,
            'test_references' => $this->test_references,
            'owner_governance_policy' => $this->owner_governance_policy,
        ];
    }
}
