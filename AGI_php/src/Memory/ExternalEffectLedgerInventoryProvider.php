<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;

/** Read-only projection of the durable append-only external-effect evidence records. */
final class ExternalEffectLedgerInventoryProvider implements DependencyInventoryDomainProvider
{
    public function __construct(private readonly ExternalEffectLedger $ledger) {}

    public function domain(): string { return 'external_effect_ledger'; }

    public function provide(int $sourceRevisionNo, int $limit): array
    {
        if ($sourceRevisionNo < 1 || $limit < 1 || $limit > 10000) {
            throw new InvalidArgumentException('EXTERNAL_EFFECT_PROVIDER_INPUT_INVALID');
        }
        $records = $this->ledger->listRecords(min(10000, $limit + 1));
        $truncated = count($records) > $limit || ($limit === 10000 && count($records) === 10000);
        $selected = array_slice($records, 0, $limit);
        $dispatch = [];
        $outcomes = [];
        $verification = [];
        $findings = [];
        foreach ($selected as $record) {
            $content = $record['content'];
            $dispatchStatus = (string) ($content['dispatch_status'] ?? 'UNSPECIFIED');
            $outcomeStatus = (string) ($content['observed_outcome_status'] ?? 'UNSPECIFIED');
            $verificationStatus = (string) ($content['verification_status'] ?? 'UNSPECIFIED');
            $dispatch[$dispatchStatus] = ($dispatch[$dispatchStatus] ?? 0) + 1;
            $outcomes[$outcomeStatus] = ($outcomes[$outcomeStatus] ?? 0) + 1;
            $verification[$verificationStatus] = ($verification[$verificationStatus] ?? 0) + 1;
            if (($record['version_no'] ?? 0) !== 1 || ($record['current_version'] ?? 0) !== 1) {
                $findings[] = ['code' => 'EXTERNAL_EFFECT_RECORD_NOT_IMMUTABLE_VERSION_ONE', 'record_id' => $record['record_id']];
            }
        }
        $manifest = [
            'domain' => 'external_effect_ledger',
            'source_revision_no' => $sourceRevisionNo,
            'records' => $selected,
            'dispatch_status_counts' => $dispatch,
            'outcome_status_counts' => $outcomes,
            'verification_status_counts' => $verification,
            'enumeration_complete' => !$truncated,
        ];
        $digest = hash('sha256', MemoryRepository::encodeCanonical($manifest));
        return [
            'domain' => 'external_effect_ledger',
            'snapshot_id' => 'external-effect-ledger-read:' . $digest,
            'source_revision_no' => $sourceRevisionNo,
            'coverage_complete' => false,
            'enumeration_complete' => !$truncated,
            'evidence_ref' => 'external-effect-ledger-manifest-sha256:' . $digest,
            'enumerated_record_count' => count($selected),
            'metadata_rows_loaded_count' => count($records),
            'dispatch_status_counts' => $dispatch,
            'outcome_status_counts' => $outcomes,
            'verification_status_counts' => $verification,
            'records' => $selected,
            'findings' => $findings,
            'persistence_status' => 'MEMORY_CORE_APPEND_ONLY_RECORDS',
            'external_world_coverage' => 'NOT_ESTABLISHED_BY_LEDGER_ALONE',
            'snapshot_consistency' => 'bounded_read_across_memory_core_queries_not_atomic',
            'checkpoint_revision_binding' => 'coordinator_asserted_not_cross_store_atomic',
            'receipt_sha256' => $digest,
            'mutation_performed' => false,
            'external_action_performed' => false,
        ];
    }
}
