<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

/**
 * Append-only, hash-chained ledger for explicit human identity-review decisions.
 *
 * The ledger records decisions; it does not apply aliases, rename documents,
 * rewrite references, or alter the review case that supplied the evidence.
 */
final class IdentityDecisionLedger
{
    public const VERSION = '1.0.0';
    public const FORMAT_VERSION = 1;
    public const GENESIS_HASH = '0000000000000000000000000000000000000000000000000000000000000000';

    private const DECISION_CODES = [
        'CONFIRM_DUPLICATE',
        'DISTINCT_DOCUMENTS',
        'ACCEPT_ALIAS',
        'REJECT_ALIAS',
        'CONFIRM_REVISION',
        'PARALLEL_SPECIFICATIONS',
        'CORRECT_DECLARATION',
        'INSUFFICIENT_EVIDENCE',
        'DEFER',
    ];

    /** @return array<string,mixed> */
    public function createEmpty(): array
    {
        return [
            'status' => 'IDENTITY_DECISION_LEDGER_VALID',
            'format_version' => self::FORMAT_VERSION,
            'ledger_version' => self::VERSION,
            'record_count' => 0,
            'head_hash' => self::GENESIS_HASH,
            'records' => [],
        ];
    }

    /**
     * Appends a human decision. A second decision for the same case must
     * explicitly supersede the latest record for that case.
     *
     * @param array<string,mixed> $ledger
     * @param array<string,mixed> $reviewCase
     * @param array<int,array<string,mixed>> $evidenceReferences
     * @return array<string,mixed>
     */
    public function appendDecision(
        array $ledger,
        array $reviewCase,
        string $decisionCode,
        string $reviewerId,
        string $rationale,
        string $recordedAt,
        array $evidenceReferences,
        ?string $supersedesRecordHash = null
    ): array {
        $validation = $this->validate($ledger);
        if ($validation['status'] !== 'IDENTITY_DECISION_LEDGER_VALID') {
            return $this->failure('IDV-LED-001', 'Cannot append to an invalid ledger.', $validation['diagnostics']);
        }

        foreach (['case_id', 'case_type', 'evidence'] as $field) {
            if (!array_key_exists($field, $reviewCase)) {
                return $this->failure('IDV-LED-002', 'Review case is missing required field: ' . $field);
            }
        }
        if (!is_string($reviewCase['case_id']) || $reviewCase['case_id'] === ''
            || !is_string($reviewCase['case_type']) || $reviewCase['case_type'] === ''
            || !is_array($reviewCase['evidence'])
            || ($reviewCase['status'] ?? null) !== 'PENDING_HUMAN_REVIEW') {
            return $this->failure('IDV-LED-003', 'Review case identity or evidence is malformed.');
        }
        if (!in_array($decisionCode, self::DECISION_CODES, true)) {
            return $this->failure('IDV-LED-004', 'Unsupported decision code.');
        }
        if (trim($reviewerId) === '' || trim($rationale) === '') {
            return $this->failure('IDV-LED-005', 'Reviewer identity and decision rationale are mandatory.');
        }
        if (!$this->isValidTimestamp($recordedAt)) {
            return $this->failure('IDV-LED-006', 'Recorded-at value must be an explicit ISO-8601 timestamp with timezone.');
        }
        if ($evidenceReferences === []) {
            return $this->failure('IDV-LED-007', 'At least one evidence reference is required.');
        }

        $normalizedRefs = [];
        foreach ($evidenceReferences as $reference) {
            if (!is_array($reference)
                || !isset($reference['source_path'], $reference['source_blob_sha'], $reference['locator'], $reference['evidence_sha256'])
                || !is_string($reference['source_path']) || trim($reference['source_path']) === ''
                || !$this->isSha256($reference['source_blob_sha'])
                || !is_string($reference['locator']) || trim($reference['locator']) === ''
                || !$this->isSha256($reference['evidence_sha256'])) {
                return $this->failure('IDV-LED-008', 'Each evidence reference requires source path, source blob SHA-256, locator, and evidence SHA-256.');
            }
            $normalizedRefs[] = [
                'source_path' => $reference['source_path'],
                'source_blob_sha' => strtolower($reference['source_blob_sha']),
                'locator' => $reference['locator'],
                'evidence_sha256' => strtolower($reference['evidence_sha256']),
            ];
        }
        usort($normalizedRefs, static fn(array $a, array $b): int =>
            [$a['source_path'], $a['source_blob_sha'], $a['locator'], $a['evidence_sha256']]
            <=> [$b['source_path'], $b['source_blob_sha'], $b['locator'], $b['evidence_sha256']]
        );

        $latestForCase = null;
        foreach ($ledger['records'] as $record) {
            if (($record['case_id'] ?? null) === $reviewCase['case_id']) {
                $latestForCase = $record;
            }
        }
        if ($latestForCase === null && $supersedesRecordHash !== null) {
            return $this->failure('IDV-LED-009', 'A first decision cannot supersede a prior record.');
        }
        if ($latestForCase !== null
            && (!is_string($supersedesRecordHash)
                || !hash_equals($latestForCase['record_hash'], $supersedesRecordHash))) {
            return $this->failure('IDV-LED-010', 'A subsequent decision must explicitly supersede the latest decision for this case.');
        }

        $sequence = count($ledger['records']) + 1;
        $record = [
            'sequence' => $sequence,
            'case_id' => $reviewCase['case_id'],
            'case_type' => $reviewCase['case_type'],
            'review_case_evidence_sha256' => hash('sha256', $this->canonicalJson($reviewCase['evidence'])),
            'decision_code' => $decisionCode,
            'reviewer_id' => trim($reviewerId),
            'rationale' => trim($rationale),
            'recorded_at' => $recordedAt,
            'evidence_references' => $normalizedRefs,
            'previous_record_hash' => $ledger['head_hash'],
            'supersedes_record_hash' => $supersedesRecordHash,
        ];
        $record['record_hash'] = hash('sha256', $this->canonicalJson($record));

        $ledger['records'][] = $record;
        $ledger['record_count'] = count($ledger['records']);
        $ledger['head_hash'] = $record['record_hash'];

        return [
            'status' => 'IDENTITY_DECISION_LEDGER_VALID',
            'ledger' => $ledger,
            'appended_record' => $record,
            'automatic_decision_performed' => false,
            'source_mutation_performed' => false,
        ];
    }

    /** @param array<string,mixed> $ledger
     *  @return array<string,mixed>
     */
    public function validate(array $ledger): array
    {
        if (($ledger['format_version'] ?? null) !== self::FORMAT_VERSION
            || !isset($ledger['records'], $ledger['head_hash'], $ledger['record_count'])
            || !is_array($ledger['records'])
            || !is_string($ledger['head_hash'])
            || !$this->isSha256($ledger['head_hash'])
            || !is_int($ledger['record_count'])) {
            return $this->validationFailure('IDV-LED-011', 'Ledger envelope is malformed or unsupported.');
        }

        $previousHash = self::GENESIS_HASH;
        $latestByCase = [];
        foreach ($ledger['records'] as $index => $record) {
            $requiredRecordFields = [
                'sequence', 'case_id', 'case_type', 'review_case_evidence_sha256',
                'decision_code', 'reviewer_id', 'rationale', 'recorded_at',
                'evidence_references', 'previous_record_hash', 'supersedes_record_hash', 'record_hash',
            ];
            if (!is_array($record)
                || array_diff($requiredRecordFields, array_keys($record)) !== []
                || !is_int($record['sequence'] ?? null)
                || !is_string($record['case_id'] ?? null)
                || !is_string($record['record_hash'] ?? null)
                || !is_string($record['previous_record_hash'] ?? null)
                || !is_string($record['case_type'] ?? null) || trim($record['case_type']) === ''
                || !$this->isSha256($record['review_case_evidence_sha256'] ?? '')
                || !is_array($record['evidence_references'] ?? null)
                || $record['evidence_references'] === []
                || !in_array($record['decision_code'] ?? null, self::DECISION_CODES, true)
                || !is_string($record['reviewer_id'] ?? null) || trim($record['reviewer_id']) === ''
                || !is_string($record['rationale'] ?? null) || trim($record['rationale']) === ''
                || !is_string($record['recorded_at'] ?? null) || !$this->isValidTimestamp($record['recorded_at'])) {
                return $this->validationFailure('IDV-LED-012', 'Malformed ledger record at index ' . $index . '.');
            }
            if ($record['sequence'] !== $index + 1
                || !hash_equals($previousHash, $record['previous_record_hash'])) {
                return $this->validationFailure('IDV-LED-013', 'Sequence or previous-record hash mismatch at index ' . $index . '.');
            }

            foreach ($record['evidence_references'] as $reference) {
                if (!is_array($reference)
                    || !isset($reference['source_path'], $reference['source_blob_sha'], $reference['locator'], $reference['evidence_sha256'])
                    || !is_string($reference['source_path']) || trim($reference['source_path']) === ''
                    || !$this->isSha256($reference['source_blob_sha'])
                    || !is_string($reference['locator']) || trim($reference['locator']) === ''
                    || !$this->isSha256($reference['evidence_sha256'])) {
                    return $this->validationFailure('IDV-LED-017', 'Malformed evidence reference at record index ' . $index . '.');
                }
            }

            $claimedHash = $record['record_hash'];
            $hashPayload = $record;
            unset($hashPayload['record_hash']);
            $computedHash = hash('sha256', $this->canonicalJson($hashPayload));
            if (!$this->isSha256($claimedHash) || !hash_equals($computedHash, $claimedHash)) {
                return $this->validationFailure('IDV-LED-014', 'Record hash mismatch at index ' . $index . '.');
            }

            $caseId = $record['case_id'];
            $prior = $latestByCase[$caseId] ?? null;
            $supersedes = $record['supersedes_record_hash'] ?? null;
            if (($prior === null && $supersedes !== null)
                || ($prior !== null && (!is_string($supersedes) || !hash_equals($prior, $supersedes)))) {
                return $this->validationFailure('IDV-LED-015', 'Decision revision chain is invalid for case ' . $caseId . '.');
            }

            $latestByCase[$caseId] = $claimedHash;
            $previousHash = $claimedHash;
        }

        if (count($ledger['records']) !== ($ledger['record_count'] ?? null)
            || !hash_equals($previousHash, $ledger['head_hash'])) {
            return $this->validationFailure('IDV-LED-016', 'Ledger count or head hash mismatch.');
        }

        return [
            'status' => 'IDENTITY_DECISION_LEDGER_VALID',
            'record_count' => count($ledger['records']),
            'head_hash' => $previousHash,
            'diagnostics' => [],
        ];
    }

    private function isValidTimestamp(string $value): bool
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/D', $value) !== 1) {
            return false;
        }
        try {
            $date = new \DateTimeImmutable($value);
            $errors = \DateTimeImmutable::getLastErrors();

            // DateTimeImmutable may normalize impossible calendar values
            // (for example, February 30) while reporting parser warnings.
            // A syntactically valid timestamp is not valid evidence time
            // unless parsing completed without warnings or errors.
            if ($errors !== false
                && (($errors['warning_count'] ?? 0) > 0 || ($errors['error_count'] ?? 0) > 0)) {
                return false;
            }

            return $date->format('Y-m-d\TH:i:sP') !== '';
        } catch (\Exception) {
            return false;
        }
    }

    private function isSha256(string $value): bool
    {
        return preg_match('/^[a-f0-9]{64}$/iD', $value) === 1;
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

    /** @return array<string,mixed> */
    private function failure(string $code, string $message, array $causes = []): array
    {
        return [
            'status' => 'IDENTITY_DECISION_APPEND_REJECTED',
            'automatic_decision_performed' => false,
            'source_mutation_performed' => false,
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
                'causes' => $causes,
            ]],
        ];
    }

    /** @return array<string,mixed> */
    private function validationFailure(string $code, string $message): array
    {
        return [
            'status' => 'IDENTITY_DECISION_LEDGER_INVALID',
            'record_count' => 0,
            'head_hash' => null,
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
        ];
    }
}
