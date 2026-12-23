<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

use InvalidArgumentException;

/**
 * Structured result returned by one internal procedure to the common runtime.
 * Results remain candidates; they never silently become facts, active skills
 * or verified knowledge.
 */
final class InternalResult
{
    public const STATUS_COMPLETED = 'COMPLETED';
    public const STATUS_PARTIAL = 'PARTIAL';
    public const STATUS_ABSTAINED = 'ABSTAINED';
    public const STATUS_REJECTED = 'REJECTED';

    private const ALLOWED_STATUSES = [
        self::STATUS_COMPLETED,
        self::STATUS_PARTIAL,
        self::STATUS_ABSTAINED,
        self::STATUS_REJECTED,
    ];

    /**
     * @param array<string,mixed> $output
     * @param list<array<string,mixed>> $memoryProposals
     * @param list<string> $evidenceRefs
     * @param list<string> $limitations
     * @param list<string> $warnings
     */
    public function __construct(
        public readonly string $status,
        public readonly string $summary,
        public readonly array $output = [],
        public readonly array $memoryProposals = [],
        public readonly array $evidenceRefs = [],
        public readonly array $limitations = [],
        public readonly string $verificationStatus = 'NOT_VERIFIED',
        public readonly array $warnings = []
    ) {
        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('Unsupported internal result status: ' . $status);
        }
        if (trim($summary) === '') {
            throw new InvalidArgumentException('Internal result summary must be non-empty.');
        }
        if (trim($verificationStatus) === '') {
            throw new InvalidArgumentException('Internal result verificationStatus must be non-empty.');
        }
        foreach ($memoryProposals as $index => $proposal) {
            if (!is_array($proposal)) {
                throw new InvalidArgumentException('Memory proposal at index ' . $index . ' must be an array.');
            }
        }
        foreach (['evidenceRefs', 'limitations', 'warnings'] as $field) {
            foreach ($this->{$field} as $item) {
                if (!is_string($item) || trim($item) === '') {
                    throw new InvalidArgumentException('Internal result ' . $field . ' must contain non-empty strings.');
                }
            }
        }
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'summary' => $this->summary,
            'output' => $this->output,
            'memory_proposals' => $this->memoryProposals,
            'evidence_refs' => $this->evidenceRefs,
            'limitations' => $this->limitations,
            'verification_status' => $this->verificationStatus,
            'warnings' => $this->warnings,
        ];
    }
}
