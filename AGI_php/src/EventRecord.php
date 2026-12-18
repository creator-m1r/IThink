<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-136 — EventRecord record (level 4 of world model).
 */
final class EventRecord
{
    public function __construct(
        public readonly string $event_id,
        public readonly string $event_type,
        public readonly array $affected_entities,
        public readonly string $event_time_interval,
        public readonly array $pre_event_state,
        public readonly array $post_event_state,
        public readonly string $trigger_initiator,
        public readonly array $context,
        public readonly string $status,
        public readonly string $uncertainty,
        public readonly string $source,
        public readonly string $causal_attribution_status,
    ) {
    }

    public function toArray(): array
    {
        return [
            'event_id' => $this->event_id,
            'event_type' => $this->event_type,
            'affected_entities' => $this->affected_entities,
            'event_time_interval' => $this->event_time_interval,
            'pre_event_state' => $this->pre_event_state,
            'post_event_state' => $this->post_event_state,
            'trigger_initiator' => $this->trigger_initiator,
            'context' => $this->context,
            'status' => $this->status,
            'uncertainty' => $this->uncertainty,
            'source' => $this->source,
            'causal_attribution_status' => $this->causal_attribution_status,
        ];
    }
}
