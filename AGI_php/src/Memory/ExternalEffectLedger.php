<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;

/**
 * Append-only durable ledger over Memory Core records.
 * It records evidence supplied by callers; it never performs external actions.
 */
final class ExternalEffectLedger
{
    private const DISPATCH = ['NOT_DISPATCHED','DISPATCH_ATTEMPTED','ACKNOWLEDGED','REJECTED','UNKNOWN'];
    private const OUTCOME = ['UNKNOWN','NO_EFFECT_CONFIRMED','EFFECT_REPORTED','EFFECT_OBSERVED','EFFECT_DISPUTED','COMPENSATION_REPORTED','COMPENSATION_OBSERVED'];
    private const VERIFICATION = ['NOT_VERIFIED','SOURCE_ACKNOWLEDGED','INDEPENDENTLY_VERIFIED','DISPUTED','UNKNOWN'];

    public function __construct(private readonly MemoryRepository $memory) {}

    /** @return array<string,mixed> */
    public function append(ExternalEffectRecord $effect): array
    {
        $content = $effect->toArray();
        foreach (['effect_id','idempotency_key','action_name','target_reference','request_digest','initiator','occurred_at'] as $field) {
            if (trim((string) $content[$field]) === '') {
                throw new InvalidArgumentException('EXTERNAL_EFFECT_REQUIRED_FIELD_MISSING:' . $field);
            }
        }
        if (!in_array($effect->dispatch_status, self::DISPATCH, true)
            || !in_array($effect->observed_outcome_status, self::OUTCOME, true)
            || !in_array($effect->verification_status, self::VERIFICATION, true)) {
            throw new InvalidArgumentException('EXTERNAL_EFFECT_STATUS_INVALID');
        }
        if (!array_is_list($effect->verification_evidence_refs)) {
            throw new InvalidArgumentException('EXTERNAL_EFFECT_EVIDENCE_REFS_MUST_BE_LIST');
        }
        foreach ($effect->verification_evidence_refs as $reference) {
            if (!is_string($reference) || trim($reference) === '') {
                throw new InvalidArgumentException('EXTERNAL_EFFECT_EVIDENCE_REFERENCE_INVALID');
            }
        }
        if ($effect->verification_status === 'INDEPENDENTLY_VERIFIED'
            && ($effect->verification_evidence_refs === [] || trim($effect->external_receipt_reference) === '')) {
            throw new InvalidArgumentException('EXTERNAL_EFFECT_INDEPENDENT_VERIFICATION_REQUIRES_EVIDENCE');
        }
        if (in_array($effect->observed_outcome_status, ['EFFECT_OBSERVED','COMPENSATION_OBSERVED'], true)
            && $effect->verification_evidence_refs === []) {
            throw new InvalidArgumentException('EXTERNAL_EFFECT_OBSERVED_OUTCOME_REQUIRES_EVIDENCE');
        }
        if (in_array($effect->observed_outcome_status, ['COMPENSATION_REPORTED','COMPENSATION_OBSERVED'], true)
            && trim($effect->compensates_effect_id) === '') {
            throw new InvalidArgumentException('EXTERNAL_EFFECT_COMPENSATION_TARGET_REQUIRED');
        }

        // Stable key maps one idempotency key to exactly one immutable record.
        $recordId = 'external-effect-' . hash('sha256', $effect->idempotency_key);
        $existing = $this->memory->getRecord($recordId);
        if ($existing !== null) {
            $same = hash_equals(
                hash('sha256', MemoryRepository::encodeCanonical($existing['content'])),
                hash('sha256', MemoryRepository::encodeCanonical($content))
            );
            if (!$same) {
                throw new InvalidArgumentException('EXTERNAL_EFFECT_IDEMPOTENCY_CONFLICT');
            }
            return [
                'status' => 'ALREADY_RECORDED',
                'record_id' => $recordId,
                'content_hash' => $existing['content_hash'],
                'current_version' => $existing['current_version'],
                'mutation_performed' => false,
            ];
        }
        $stored = $this->memory->storeRecord([
            'record_id' => $recordId,
            'namespace' => 'unified_memory',
            'record_type' => 'external_effect_record',
            'logical_key' => $effect->effect_id,
            'title' => 'External effect evidence: ' . $effect->action_name,
            'content' => $content,
            'created_by' => $effect->initiator,
            'status' => 'recorded',
            'change_reason' => 'append_external_effect_evidence',
            'namespace_description' => 'Single logical long-term memory of the unified cognitive system.',
        ]);
        return [
            'status' => 'RECORDED',
            'record_id' => $recordId,
            'content_hash' => $stored['content_hash'],
            'current_version' => $stored['current_version'],
            'mutation_performed' => true,
        ];
    }

    /** @return list<array<string,mixed>> */
    public function listRecords(int $limit = 10000): array
    {
        if ($limit < 1 || $limit > 10000) {
            throw new InvalidArgumentException('EXTERNAL_EFFECT_LIST_LIMIT_INVALID');
        }
        $metadata = $this->memory->listRecordVersionsByType('external_effect_record', 'unified_memory', $limit);
        $records = [];
        foreach ($metadata as $item) {
            $record = $this->memory->getRecord((string) $item['record_id'], (int) $item['version_no']);
            if ($record === null || !is_array($record['content'] ?? null)
                || !hash_equals((string) $item['content_hash'], hash('sha256', MemoryRepository::encodeCanonical($record['content'])))) {
                throw new InvalidArgumentException('EXTERNAL_EFFECT_LEDGER_CONTENT_HASH_MISMATCH');
            }
            $records[] = [
                'record_id' => (string) $item['record_id'],
                'version_no' => (int) $item['version_no'],
                'current_version' => (int) $item['current_version'],
                'content_hash' => (string) $item['content_hash'],
                'content' => $record['content'],
            ];
        }
        return $records;
    }

    public function countRecords(): int
    {
        return count($this->memory->listRecordVersionsByType('external_effect_record', 'unified_memory', 10000));
    }
}
