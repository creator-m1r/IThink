<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-137 — Pose record (§7.1).
 */
final class Pose
{
    public function __construct(
        public readonly string $entity_id,
        public readonly string $coordinate_frame,
        public readonly array $translation,
        public readonly string $orientation,
        public readonly ?float $scale,
        public readonly string $timestamp_or_interval,
        public readonly string $uncertainty,
        public readonly ?string $geometry_reference,
        public readonly string $source,
    ) {
    }

    public function toArray(): array
    {
        return [
            'entity_id' => $this->entity_id,
            'coordinate_frame' => $this->coordinate_frame,
            'translation' => $this->translation,
            'orientation' => $this->orientation,
            'scale' => $this->scale,
            'timestamp_or_interval' => $this->timestamp_or_interval,
            'uncertainty' => $this->uncertainty,
            'geometry_reference' => $this->geometry_reference,
            'source' => $this->source,
        ];
    }
}
