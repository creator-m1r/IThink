<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-89 typed supervisor-evidence verifier.
 *
 * HMAC is a bounded deployment adapter for the initial implementation.
 * Production trust-key provisioning, rotation and hardware-backed signing
 * remain external governance responsibilities.
 */
final class SupervisorTerminationEvidenceVerifier
{
    public const SERVICE_ID = 'AL-AR04-272-89-SUPERVISOR-EVIDENCE-VERIFIER';
    public const POLICY_VERSION = '1.0.0';

    /** @param array<string,string> $trustedSupervisorKeys supervisor ID => secret */
    public function __construct(private readonly array $trustedSupervisorKeys)
    {
        foreach ($trustedSupervisorKeys as $supervisorId => $secret) {
            if (!is_string($supervisorId) || trim($supervisorId) === ''
                || !is_string($secret) || strlen($secret) < 32) {
                throw new InvalidArgumentException('AL27289_TRUST_REGISTRY_ENTRY_INVALID');
            }
        }
    }

    /**
     * @param array<string,mixed> $evidence
     * @param array<string,mixed> $expected exact gate/worker identity
     * @return array<string,mixed>
     */
    public function verify(
        array $evidence,
        array $expected,
        string $now,
        int $maximumAgeSeconds = 60
    ): array {
        if ($maximumAgeSeconds < 1 || $maximumAgeSeconds > 86400) {
            throw new InvalidArgumentException('AL27289_EVIDENCE_MAX_AGE_INVALID');
        }

        $required = [
            'evidence_id', 'supervisor_id', 'host_id', 'boot_id', 'worker_id',
            'process_start_identity', 'observed_state', 'observed_at',
            'supervisor_reference', 'process_scope', 'dispatch_checkpoint',
            'attempt_intent', 'gate_record_id', 'gate_record_version',
            'gate_journal_head_hash', 'signature',
        ];
        foreach ($required as $field) {
            if (!array_key_exists($field, $evidence)) {
                return $this->reject('EVIDENCE_FIELD_MISSING:' . $field);
            }
        }

        $supervisorId = $evidence['supervisor_id'];
        if (!is_string($supervisorId) || !isset($this->trustedSupervisorKeys[$supervisorId])) {
            return $this->reject('SUPERVISOR_NOT_TRUSTED');
        }
        if (($evidence['observed_state'] ?? null) !== 'TERMINATED'
            || ($evidence['process_scope'] ?? null) !== 'COMPLETE_NO_DISPATCH_CAPABLE_CHILDREN'
            || ($evidence['dispatch_checkpoint'] ?? null) !== 'ABSENT'
            || ($evidence['attempt_intent'] ?? null) !== 'ABSENT') {
            return $this->reject('PRE_DISPATCH_TERMINATION_CONDITIONS_NOT_PROVEN');
        }

        foreach ([
            'evidence_id', 'host_id', 'boot_id', 'worker_id', 'process_start_identity',
            'supervisor_reference', 'gate_record_id', 'gate_journal_head_hash',
        ] as $field) {
            if (!is_string($evidence[$field]) || trim($evidence[$field]) === '') {
                return $this->reject('EVIDENCE_FIELD_INVALID:' . $field);
            }
        }
        if (!is_int($evidence['gate_record_version']) || $evidence['gate_record_version'] < 1
            || preg_match('/\A[a-f0-9]{64}\z/', $evidence['gate_journal_head_hash']) !== 1) {
            return $this->reject('GATE_REVISION_BINDING_INVALID');
        }

        foreach ([
            'host_id' => 'host_id',
            'boot_id' => 'boot_id',
            'worker_id' => 'worker_id',
            'process_start_identity' => 'process_start_identity',
            'gate_record_id' => 'gate_record_id',
            'gate_record_version' => 'gate_record_version',
            'gate_journal_head_hash' => 'gate_journal_head_hash',
        ] as $evidenceField => $expectedField) {
            if (!array_key_exists($expectedField, $expected)
                || $evidence[$evidenceField] !== $expected[$expectedField]) {
                return $this->reject('EXPECTED_IDENTITY_MISMATCH:' . $expectedField);
            }
        }

        try {
            $observedAt = new DateTimeImmutable((string) $evidence['observed_at']);
            $nowAt = new DateTimeImmutable($now);
        } catch (\Throwable) {
            return $this->reject('EVIDENCE_TIMESTAMP_INVALID');
        }
        if ($observedAt->getTimezone()->getName() === ''
            || $nowAt->getTimezone()->getName() === '') {
            return $this->reject('EVIDENCE_TIMESTAMP_TIMEZONE_REQUIRED');
        }
        $age = $nowAt->getTimestamp() - $observedAt->getTimestamp();
        if ($age < 0 || $age > $maximumAgeSeconds) {
            return $this->reject('EVIDENCE_STALE_OR_FUTURE');
        }

        $signature = $evidence['signature'];
        if (!is_string($signature) || preg_match('/\A[a-f0-9]{64}\z/', $signature) !== 1) {
            return $this->reject('EVIDENCE_SIGNATURE_FORMAT_INVALID');
        }
        $unsigned = $evidence;
        unset($unsigned['signature']);
        $payload = MemoryRepository::encodeCanonical($unsigned);
        $expectedSignature = hash_hmac('sha256', $payload, $this->trustedSupervisorKeys[$supervisorId]);
        if (!hash_equals($expectedSignature, $signature)) {
            return $this->reject('EVIDENCE_SIGNATURE_INVALID');
        }

        return [
            'status' => 'PRE_DISPATCH_ABANDONMENT_EVIDENCE_VERIFIED',
            'service_id' => self::SERVICE_ID,
            'policy_version' => self::POLICY_VERSION,
            'evidence_id' => $evidence['evidence_id'],
            'evidence_hash' => hash('sha256', $payload),
            'supervisor_id' => $supervisorId,
            'gate_record_id' => $evidence['gate_record_id'],
            'gate_record_version' => $evidence['gate_record_version'],
            'gate_journal_head_hash' => $evidence['gate_journal_head_hash'],
            'network_call' => 'NOT_PERFORMED',
            'execution_authorization' => 'NOT_GRANTED',
            'scientific_validation' => 'NOT_PERFORMED',
        ];
    }

    /** @return array<string,mixed> */
    private function reject(string $reason): array
    {
        return [
            'status' => 'INSUFFICIENT_EVIDENCE',
            'reason' => $reason,
            'owner_gate_release' => 'FORBIDDEN',
            'network_call' => 'NOT_PERFORMED',
        ];
    }
}
