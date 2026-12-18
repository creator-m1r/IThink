<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-139 — SystemIdentity record (§5.1).
 * Immutable identity of the computational system, including repository/revision,
 * build/deployment/runtime context, platform, configuration digest and provenance.
 * Identity is a model of the system, not the system itself (§12 invariant 1).
 */
final class SystemIdentity
{
    public function __construct(
        public readonly string $system_id,
        public readonly string $repository,
        public readonly string $revision,
        public readonly string $build_id,
        public readonly string $deployment_id,
        public readonly string $runtime_instance_id,
        public readonly string $version,
        public readonly string $platform,
        public readonly string $architecture,
        public readonly string $configuration_digest,
        public readonly array $dependency_manifest,
        public readonly string $start_time,
        public readonly string $validity_interval,
        public readonly string $identity_provenance,
    ) {
    }

    public function toArray(): array
    {
        return [
            'system_id' => $this->system_id,
            'repository' => $this->repository,
            'revision' => $this->revision,
            'build_id' => $this->build_id,
            'deployment_id' => $this->deployment_id,
            'runtime_instance_id' => $this->runtime_instance_id,
            'version' => $this->version,
            'platform' => $this->platform,
            'architecture' => $this->architecture,
            'configuration_digest' => $this->configuration_digest,
            'dependency_manifest' => $this->dependency_manifest,
            'start_time' => $this->start_time,
            'validity_interval' => $this->validity_interval,
            'identity_provenance' => $this->identity_provenance,
        ];
    }
}
