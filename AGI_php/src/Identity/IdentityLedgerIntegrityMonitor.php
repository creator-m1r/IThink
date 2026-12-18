<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

use DateTimeImmutable;
use Throwable;

/**
 * Independent read-only integrity inspection for a persisted identity ledger.
 *
 * This monitor does not repair storage, create decisions, or authenticate a
 * checkpoint publisher. A matching checkpoint is useful only when its digest
 * and expected values are retained in a separate trusted failure domain.
 */
final class IdentityLedgerIntegrityMonitor
{
    public function __construct(
        private readonly IdentityDecisionLedgerSqlStore $store
    ) {
    }

    /**
     * @param array<string,mixed>|null $checkpoint
     * @return array<string,mixed>
     */
    public function inspect(string $ledgerId, ?array $checkpoint = null): array
    {
        $loaded = $this->store->loadLedger($ledgerId);
        if (($loaded['status'] ?? null) !== 'IDENTITY_SQL_LEDGER_LOADED') {
            return [
                'status' => 'IDENTITY_INTEGRITY_FAILED',
                'ledger_id' => $ledgerId,
                'checks' => [
                    'storage_load' => false,
                    'domain_chain' => false,
                    'checkpoint' => $checkpoint === null ? 'NOT_SUPPLIED' : 'NOT_EVALUATED',
                ],
                'diagnostics' => $loaded['diagnostics'] ?? [],
                'repair_performed' => false,
            ];
        }

        $checks = [
            'storage_load' => true,
            'record_count_matches' => ($loaded['record_count'] ?? null) === count($loaded['ledger']['records'] ?? []),
            'domain_chain' => true,
            'checkpoint' => $checkpoint === null ? 'NOT_SUPPLIED' : 'PENDING',
        ];
        $diagnostics = [];

        if (!$checks['record_count_matches']) {
            $diagnostics[] = $this->diagnostic('IDV-INT-001', 'Loaded record count differs from the reconstructed ledger.');
        }

        if ($checkpoint !== null) {
            $checkpointValidation = $this->validateCheckpoint($ledgerId, $checkpoint);
            if ($checkpointValidation !== null) {
                $checks['checkpoint'] = 'INVALID';
                $diagnostics[] = $checkpointValidation;
            } else {
                $matches = (int) $checkpoint['record_count'] === (int) $loaded['record_count']
                    && hash_equals((string) $checkpoint['head_hash'], (string) $loaded['head_hash']);
                $checks['checkpoint'] = $matches ? 'MATCH' : 'MISMATCH';
                if (!$matches) {
                    $diagnostics[] = $this->diagnostic(
                        'IDV-INT-002',
                        'Persisted ledger head differs from the supplied independent checkpoint.'
                    );
                }
            }
        }

        $failed = !$checks['record_count_matches']
            || ($checkpoint !== null && $checks['checkpoint'] !== 'MATCH');

        return [
            'status' => $failed ? 'IDENTITY_INTEGRITY_FAILED' : (
                $checkpoint === null
                    ? 'IDENTITY_INTEGRITY_VERIFIED_LOCAL'
                    : 'IDENTITY_INTEGRITY_VERIFIED_WITH_CHECKPOINT'
            ),
            'ledger_id' => $ledgerId,
            'record_count' => $loaded['record_count'],
            'head_hash' => $loaded['head_hash'],
            'checks' => $checks,
            'diagnostics' => $diagnostics,
            'repair_performed' => false,
            'checkpoint_authenticity_verified' => false,
            'limitations' => [
                'A checkpoint digest detects accidental or partial modification of the checkpoint payload, not a forged replacement.',
                'Checkpoint authenticity requires a signature or separately controlled trusted publication channel.',
                'A local hash chain without an independently retained head cannot prove that the entire database history was not rewritten.',
            ],
        ];
    }

    /**
     * Audits every ledger namespace returned by the SQL store. A failure in
     * one ledger is recorded and does not prevent inspection of later ledgers.
     *
     * @param array<string,mixed>|null $checkpointsByLedgerId
     * @return array<string,mixed>
     */
    public function inspectAll(?array $checkpointsByLedgerId = null): array
    {
        $enumeration = $this->store->listLedgerIds();
        if (($enumeration['status'] ?? null) !== 'IDENTITY_SQL_LEDGER_IDS_LISTED') {
            return [
                'status' => 'IDENTITY_INTEGRITY_BATCH_FAILED',
                'enumeration' => [
                    'status' => 'FAILED',
                    'diagnostics' => $enumeration['diagnostics'] ?? [],
                ],
                'ledger_count' => 0,
                'reports' => [],
                'diagnostics' => $enumeration['diagnostics'] ?? [],
                'repair_performed' => false,
                'checkpoint_authenticity_verified' => false,
            ];
        }

        $ids = $enumeration['ledger_ids'];
        $reports = [];
        $diagnostics = [];
        $verifiedLocal = 0;
        $verifiedWithCheckpoint = 0;
        $failed = 0;
        $knownIds = array_fill_keys($ids, true);

        foreach ($ids as $ledgerId) {
            $checkpointSupplied = $checkpointsByLedgerId !== null
                && array_key_exists($ledgerId, $checkpointsByLedgerId);

            if ($checkpointSupplied && !is_array($checkpointsByLedgerId[$ledgerId])) {
                $report = [
                    'status' => 'IDENTITY_INTEGRITY_FAILED',
                    'ledger_id' => $ledgerId,
                    'checks' => [
                        'storage_load' => 'NOT_EVALUATED',
                        'domain_chain' => 'NOT_EVALUATED',
                        'checkpoint' => 'INVALID',
                    ],
                    'diagnostics' => [
                        $this->diagnostic('IDV-INT-005', 'Checkpoint map entry must be an object-like array.'),
                    ],
                    'repair_performed' => false,
                    'checkpoint_authenticity_verified' => false,
                ];
            } else {
                $checkpoint = $checkpointSupplied ? $checkpointsByLedgerId[$ledgerId] : null;
                $report = $this->inspect($ledgerId, $checkpoint);
            }

            $reports[] = $report;
            foreach (($report['diagnostics'] ?? []) as $diagnostic) {
                $diagnostics[] = $diagnostic + ['ledger_id' => $ledgerId];
            }

            if (($report['status'] ?? null) === 'IDENTITY_INTEGRITY_VERIFIED_LOCAL') {
                $verifiedLocal++;
            } elseif (($report['status'] ?? null) === 'IDENTITY_INTEGRITY_VERIFIED_WITH_CHECKPOINT') {
                $verifiedWithCheckpoint++;
            } else {
                $failed++;
            }
        }

        $unmatchedCheckpointIds = [];
        if ($checkpointsByLedgerId !== null) {
            foreach (array_keys($checkpointsByLedgerId) as $checkpointLedgerId) {
                $checkpointLedgerId = (string) $checkpointLedgerId;
                if (!isset($knownIds[$checkpointLedgerId])) {
                    $unmatchedCheckpointIds[] = $checkpointLedgerId;
                }
            }
            sort($unmatchedCheckpointIds, SORT_STRING);
            foreach ($unmatchedCheckpointIds as $unmatchedId) {
                $diagnostics[] = [
                    'diagnostic_code' => 'IDV-INT-006',
                    'severity' => 'WARNING',
                    'ledger_id' => $unmatchedId,
                    'message' => 'Checkpoint was supplied for a ledger identifier not present in the current SQL inventory.',
                ];
            }
        }

        $ledgerCount = count($ids);
        $warningCount = count($unmatchedCheckpointIds);
        $status = $ledgerCount === 0
            ? 'IDENTITY_INTEGRITY_BATCH_EMPTY'
            : ($failed > 0
                ? 'IDENTITY_INTEGRITY_BATCH_FAILED'
                : ($warningCount > 0
                    ? 'IDENTITY_INTEGRITY_BATCH_COMPLETED_WITH_WARNINGS'
                    : 'IDENTITY_INTEGRITY_BATCH_VERIFIED'));

        return [
            'status' => $status,
            'enumeration' => [
                'status' => 'SUCCEEDED',
                'ordering' => $enumeration['ordering'],
            ],
            'ledger_count' => $ledgerCount,
            'verified_local_count' => $verifiedLocal,
            'verified_with_checkpoint_count' => $verifiedWithCheckpoint,
            'failed_count' => $failed,
            'unmatched_checkpoint_ids' => $unmatchedCheckpointIds,
            'reports' => $reports,
            'diagnostics' => $diagnostics,
            'repair_performed' => false,
            'checkpoint_authenticity_verified' => false,
            'limitations' => [
                'Enumeration proves only which ledger identifiers are present in the current SQL head table; it cannot detect a ledger row deleted by an actor with unrestricted database access.',
                'Each ledger is loaded and inspected independently; the batch is not a single database-wide snapshot under concurrent writes.',
                'Checkpoint digests are not signatures and do not authenticate checkpoint publishers.',
            ],
        ];
    }

    /**
     * Creates a deterministic checkpoint payload. The caller must export and
     * retain it outside the database failure domain.
     *
     * @param array<string,mixed> $loadedLedgerResult
     * @return array<string,mixed>
     */
    public function createCheckpoint(array $loadedLedgerResult, string $capturedAt): array
    {
        if (($loadedLedgerResult['status'] ?? null) !== 'IDENTITY_SQL_LEDGER_LOADED'
            || !is_string($loadedLedgerResult['ledger_id'] ?? null)
            || !is_int($loadedLedgerResult['record_count'] ?? null)
            || !is_string($loadedLedgerResult['head_hash'] ?? null)
            || !$this->isSha256($loadedLedgerResult['head_hash'])
            || !$this->validTimestamp($capturedAt)) {
            return [
                'status' => 'IDENTITY_CHECKPOINT_REJECTED',
                'diagnostics' => [$this->diagnostic('IDV-INT-003', 'Cannot create checkpoint from invalid ledger state or timestamp.')],
            ];
        }

        $payload = [
            'checkpoint_format_version' => 1,
            'ledger_id' => $loadedLedgerResult['ledger_id'],
            'record_count' => $loadedLedgerResult['record_count'],
            'head_hash' => $loadedLedgerResult['head_hash'],
            'captured_at' => $capturedAt,
        ];
        $payload['checkpoint_sha256'] = hash('sha256', $this->canonicalJson($payload));

        return [
            'status' => 'IDENTITY_CHECKPOINT_CREATED',
            'checkpoint' => $payload,
            'signature_status' => 'NOT_SIGNED',
            'external_storage_required' => true,
        ];
    }

    /** @param array<string,mixed> $checkpoint */
    private function validateCheckpoint(string $ledgerId, array $checkpoint): ?array
    {
        foreach (['checkpoint_format_version', 'ledger_id', 'record_count', 'head_hash', 'captured_at', 'checkpoint_sha256'] as $field) {
            if (!array_key_exists($field, $checkpoint)) {
                return $this->diagnostic('IDV-INT-003', 'Checkpoint is missing field: ' . $field);
            }
        }
        if ($checkpoint['checkpoint_format_version'] !== 1
            || $checkpoint['ledger_id'] !== $ledgerId
            || !is_int($checkpoint['record_count'])
            || $checkpoint['record_count'] < 0
            || !is_string($checkpoint['head_hash'])
            || !$this->isSha256($checkpoint['head_hash'])
            || !is_string($checkpoint['captured_at'])
            || !$this->validTimestamp($checkpoint['captured_at'])
            || !is_string($checkpoint['checkpoint_sha256'])
            || !$this->isSha256($checkpoint['checkpoint_sha256'])) {
            return $this->diagnostic('IDV-INT-003', 'Checkpoint fields are malformed or refer to another ledger.');
        }

        $payload = $checkpoint;
        unset($payload['checkpoint_sha256']);
        $expected = hash('sha256', $this->canonicalJson($payload));
        if (!hash_equals($expected, $checkpoint['checkpoint_sha256'])) {
            return $this->diagnostic('IDV-INT-004', 'Checkpoint payload digest is invalid.');
        }
        return null;
    }

    /** @param mixed $value */
    private function canonicalize($value)
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map(fn($item) => $this->canonicalize($item), $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $item) {
            $value[$key] = $this->canonicalize($item);
        }
        return $value;
    }

    /** @param mixed $value */
    private function canonicalJson($value): string
    {
        return json_encode(
            $this->canonicalize($value),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }

    private function isSha256(string $value): bool
    {
        return preg_match('/^[a-f0-9]{64}$/D', $value) === 1;
    }

    private function validTimestamp(string $value): bool
    {
        if (preg_match('/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}(?:\\.\\d+)?(?:Z|[+-]\\d{2}:\\d{2})$/D', $value) !== 1) {
            return false;
        }
        try {
            new DateTimeImmutable($value);
            $errors = DateTimeImmutable::getLastErrors();
            return $errors === false
                || (($errors['warning_count'] ?? 0) === 0 && ($errors['error_count'] ?? 0) === 0);
        } catch (Throwable) {
            return false;
        }
    }

    /** @return array<string,mixed> */
    private function diagnostic(string $code, string $message): array
    {
        return ['diagnostic_code' => $code, 'severity' => 'ERROR', 'message' => $message];
    }
}
