<?php
declare(strict_types=1);

/**
 * Кандидат заполнения слота с полным паспортом происхождения (Rita/docs/79-GENERATIVE-PROTOTYPING.md, раздел 4;
 * Rita/ai-engineer/14-IMPL-SYNTHESIS-AND-SUPERPOSITION.md, раздел 1): значение, от какого родителя оно пришло,
 * доля родителя (alpha_r) и доказательство-адреса строк картины мира. Свободный кандидат (значение 'none') несёт
 * признак free: слот есть у одного родителя, у другого его нет, и выбор откладывается до ситуации.
 */
final class RitaSlotCandidate
{
    /**
     * @param array<int, string> $proof адреса строк картины мира (rita_relation:, rita_class_slot:)
     * @param array<string, mixed> $meta role, qty, status, free
     */
    public function __construct(
        public readonly string $value,
        public readonly string $originParent,
        public readonly float $shareWeight,
        public readonly array $proof = [],
        public readonly array $meta = [],
    ) {}

    public function isFree(): bool
    {
        return ($this->meta['free'] ?? false) === true;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'origin_parent' => $this->originParent,
            'share_weight' => $this->shareWeight,
            'proof' => $this->proof,
            'meta' => $this->meta,
        ];
    }
}
