<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

/**
 * Immutable evidence record about an attempted or observed external effect.
 * Constructing this value does not dispatch an action or assert that it occurred.
 */
final class ExternalEffectRecord
{
    public function __construct(
        public readonly string $effect_id,
        public readonly string $idempotency_key,
        public readonly string $action_name,
        public readonly string $target_reference,
        public readonly string $request_digest,
        public readonly string $initiator,
        public readonly string $dispatch_status,
        public readonly string $observed_outcome_status,
        public readonly string $verification_status,
        public readonly array $verification_evidence_refs,
        public readonly string $external_receipt_reference,
        public readonly string $uncertainty,
        public readonly string $occurred_at,
        public readonly string $compensates_effect_id = '',
    ) {}

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'format' => 'external-effect-record/1',
            'effect_id' => $this->effect_id,
            'idempotency_key' => $this->idempotency_key,
            'action_name' => $this->action_name,
            'target_reference' => $this->target_reference,
            'request_digest' => $this->request_digest,
            'initiator' => $this->initiator,
            'dispatch_status' => $this->dispatch_status,
            'observed_outcome_status' => $this->observed_outcome_status,
            'verification_status' => $this->verification_status,
            'verification_evidence_refs' => $this->verification_evidence_refs,
            'external_receipt_reference' => $this->external_receipt_reference,
            'uncertainty' => $this->uncertainty,
            'occurred_at' => $this->occurred_at,
            'compensates_effect_id' => $this->compensates_effect_id,
        ];
    }
}
