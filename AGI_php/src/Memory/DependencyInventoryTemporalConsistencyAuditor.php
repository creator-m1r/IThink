<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use DateTimeImmutable;
use DateTimeZone;

/**
 * AL-662 audits temporal claims made by a multi-domain inventory collection.
 *
 * Equal checkpoint revision numbers are not treated as a shared database
 * snapshot. Provider timestamps are assertions, not independently authenticated
 * clock evidence. This component never reads or mutates a source domain.
 */
final class DependencyInventoryTemporalConsistencyAuditor
{
    public const FORMAT = 'dependency-inventory-temporal-consistency/1';

    public static function audit(
        array $collection,
        array $consistencyAudit,
        int $expectedRevisionNo
    ): array {
        if ($expectedRevisionNo < 1) {
            throw new InvalidArgumentException('TEMPORAL_AUDIT_EXPECTED_REVISION_INVALID');
        }

        $blocking = [];
        $limitations = [];
        $collectionDigest = MemoryRepository::encodeCanonical($collection);
        $collectionSha256 = hash('sha256', $collectionDigest);

        $auditBody = $consistencyAudit;
        $claimedAuditDigest = $auditBody['audit_sha256'] ?? null;
        unset($auditBody['audit_sha256']);
        $auditDigestValid = is_string($claimedAuditDigest)
            && preg_match('/\A[a-f0-9]{64}\z/', $claimedAuditDigest) === 1
            && hash_equals($claimedAuditDigest, hash('sha256', MemoryRepository::encodeCanonical($auditBody)));
        if (($consistencyAudit['format'] ?? null) !== 'dependency-inventory-consistency-audit/1'
            || !$auditDigestValid) {
            $blocking[] = ['code' => 'TEMPORAL_AUDIT_UPSTREAM_CONSISTENCY_REPORT_INVALID'];
        }
        if (($consistencyAudit['source_collection_sha256'] ?? null) !== $collectionSha256) {
            $blocking[] = ['code' => 'TEMPORAL_AUDIT_COLLECTION_BINDING_MISMATCH'];
        }
        if (($collection['format'] ?? null) !== 'working-state-dependency-provider-collection/1'
            || ($collection['source_revision_no'] ?? null) !== $expectedRevisionNo
            || ($consistencyAudit['expected_revision_no'] ?? null) !== $expectedRevisionNo) {
            $blocking[] = ['code' => 'TEMPORAL_AUDIT_CHECKPOINT_REVISION_INVALID'];
        }
        if (($consistencyAudit['structurally_valid'] ?? null) !== true) {
            $blocking[] = ['code' => 'TEMPORAL_AUDIT_UPSTREAM_COLLECTION_NOT_STRUCTURALLY_VALID'];
        }
        if (($consistencyAudit['cross_domain_atomicity'] ?? null) !== 'NOT_ESTABLISHED') {
            $blocking[] = ['code' => 'TEMPORAL_AUDIT_UPSTREAM_ATOMICITY_SEMANTICS_INVALID'];
        }

        $receipts = $collection['receipts'] ?? null;
        if (!is_array($receipts) || !array_is_list($receipts)) {
            $blocking[] = ['code' => 'TEMPORAL_AUDIT_RECEIPTS_NOT_LIST'];
            $receipts = [];
        }

        $requiredDomains = DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS;
        $byDomain = [];
        foreach ($receipts as $index => $receipt) {
            if (!is_array($receipt)) {
                $blocking[] = ['code' => 'TEMPORAL_AUDIT_RECEIPT_INVALID', 'receipt_index' => $index];
                continue;
            }
            $domain = $receipt['domain'] ?? null;
            if (!is_string($domain) || !in_array($domain, $requiredDomains, true)) {
                $blocking[] = ['code' => 'TEMPORAL_AUDIT_DOMAIN_INVALID', 'receipt_index' => $index];
                continue;
            }
            if (isset($byDomain[$domain])) {
                $blocking[] = ['code' => 'TEMPORAL_AUDIT_DOMAIN_DUPLICATE', 'domain' => $domain];
                continue;
            }
            $byDomain[$domain] = $receipt;
        }

        $domainReports = [];
        $snapshotOwners = [];
        $validIntervals = [];
        $revisionAligned = true;
        foreach ($requiredDomains as $domain) {
            if (!isset($byDomain[$domain])) {
                $limitations[] = ['code' => 'TEMPORAL_AUDIT_REQUIRED_DOMAIN_RECEIPT_MISSING', 'domain' => $domain];
                $domainReports[$domain] = ['receipt_present' => false, 'temporal_status' => 'RECEIPT_MISSING'];
                continue;
            }
            $receipt = $byDomain[$domain];
            $revision = $receipt['source_revision_no'] ?? null;
            if (!is_int($revision) || $revision !== $expectedRevisionNo) {
                $revisionAligned = false;
                $blocking[] = [
                    'code' => 'TEMPORAL_AUDIT_DOMAIN_REVISION_MISMATCH',
                    'domain' => $domain,
                    'expected_revision_no' => $expectedRevisionNo,
                    'actual_revision_no' => $revision,
                ];
            }
            $snapshotId = $receipt['snapshot_id'] ?? null;
            $evidenceRef = $receipt['evidence_ref'] ?? null;
            $receiptHash = $receipt['receipt_sha256'] ?? null;
            if (!is_string($snapshotId) || trim($snapshotId) === ''
                || !is_string($evidenceRef) || trim($evidenceRef) === ''
                || !is_string($receiptHash) || preg_match('/\A[a-f0-9]{64}\z/', $receiptHash) !== 1
                || !str_ends_with($snapshotId, $receiptHash)
                || !str_ends_with($evidenceRef, $receiptHash)) {
                $blocking[] = ['code' => 'TEMPORAL_AUDIT_SNAPSHOT_IDENTITY_INVALID', 'domain' => $domain];
            } else {
                $snapshotOwners[$snapshotId][] = $domain;
            }

            $consistency = $receipt['snapshot_consistency'] ?? null;
            if (!is_string($consistency) || trim($consistency) === '') {
                $limitations[] = ['code' => 'TEMPORAL_AUDIT_SNAPSHOT_CONSISTENCY_UNDECLARED', 'domain' => $domain];
            }
            if (($receipt['checkpoint_revision_binding'] ?? null) !== 'coordinator_asserted_not_cross_store_atomic') {
                $limitations[] = ['code' => 'TEMPORAL_AUDIT_CHECKPOINT_BINDING_NOT_CROSS_STORE_ATOMIC', 'domain' => $domain];
            }

            $startRaw = $receipt['observation_started_at_utc'] ?? null;
            $endRaw = $receipt['observation_completed_at_utc'] ?? null;
            $interval = self::parseInterval($startRaw, $endRaw);
            if ($interval['status'] === 'ABSENT') {
                $limitations[] = ['code' => 'TEMPORAL_AUDIT_OBSERVATION_INTERVAL_NOT_RECORDED', 'domain' => $domain];
            } elseif ($interval['status'] !== 'VALID') {
                $blocking[] = [
                    'code' => 'TEMPORAL_AUDIT_OBSERVATION_INTERVAL_INVALID',
                    'domain' => $domain,
                    'reason' => $interval['status'],
                ];
            } else {
                $validIntervals[$domain] = $interval;
            }

            $domainReports[$domain] = [
                'receipt_present' => true,
                'source_revision_no' => $revision,
                'snapshot_id' => is_string($snapshotId) ? $snapshotId : null,
                'receipt_sha256' => is_string($receiptHash) ? $receiptHash : null,
                'snapshot_consistency' => is_string($consistency) ? $consistency : null,
                'checkpoint_revision_binding' => $receipt['checkpoint_revision_binding'] ?? null,
                'observation_started_at_utc' => $interval['start'] ?? null,
                'observation_completed_at_utc' => $interval['end'] ?? null,
                'temporal_status' => $interval['status'],
            ];
        }

        foreach ($snapshotOwners as $snapshotId => $owners) {
            if (count($owners) > 1) {
                $limitations[] = [
                    'code' => 'TEMPORAL_AUDIT_SNAPSHOT_ID_SHARED_ACROSS_DOMAINS',
                    'snapshot_id' => $snapshotId,
                    'domains' => $owners,
                ];
            }
        }

        $intervalRelation = 'NOT_COMPUTABLE';
        if (count($validIntervals) === count($requiredDomains)) {
            $latestStart = max(array_column($validIntervals, 'start_epoch_us'));
            $earliestEnd = min(array_column($validIntervals, 'end_epoch_us'));
            $intervalRelation = $latestStart <= $earliestEnd ? 'ALL_DECLARED_INTERVALS_OVERLAP' : 'DECLARED_INTERVALS_DISJOINT';
            if ($intervalRelation === 'DECLARED_INTERVALS_DISJOINT') {
                $limitations[] = ['code' => 'TEMPORAL_AUDIT_DOMAIN_OBSERVATION_INTERVALS_DISJOINT'];
            } else {
                $limitations[] = ['code' => 'TEMPORAL_AUDIT_INTERVAL_OVERLAP_DOES_NOT_PROVE_SHARED_SNAPSHOT'];
            }
        } else {
            $limitations[] = ['code' => 'TEMPORAL_AUDIT_CROSS_DOMAIN_INTERVAL_RELATION_UNAVAILABLE'];
        }

        if (($consistencyAudit['status'] ?? null) !== 'COMPLETE') {
            $limitations[] = ['code' => 'TEMPORAL_AUDIT_UPSTREAM_INVENTORY_NOT_COMPLETE'];
        }
        foreach (($consistencyAudit['incompleteness_findings'] ?? []) as $finding) {
            if (is_array($finding)) {
                $limitations[] = [
                    'code' => 'TEMPORAL_AUDIT_UPSTREAM_INCOMPLETENESS',
                    'source_code' => (string) ($finding['code'] ?? 'UNKNOWN'),
                    'domain' => $finding['domain'] ?? null,
                ];
            } else {
                $limitations[] = ['code' => 'TEMPORAL_AUDIT_UPSTREAM_INCOMPLETENESS_MALFORMED'];
            }
        }

        usort($blocking, static fn(array $a, array $b): int => strcmp(
            json_encode($a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '',
            json_encode($b, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: ''
        ));
        usort($limitations, static fn(array $a, array $b): int => strcmp(
            json_encode($a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '',
            json_encode($b, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: ''
        ));
        ksort($domainReports, SORT_STRING);
        $intervalsComplete = count($validIntervals) === count($requiredDomains);
        $body = [
            'format' => self::FORMAT,
            'status' => $blocking !== [] ? 'TEMPORAL_EVIDENCE_INPUT_INVALID'
                : ($intervalRelation === 'DECLARED_INTERVALS_DISJOINT' ? 'DOMAIN_OBSERVATIONS_TEMPORALLY_DISJOINT'
                    : 'CROSS_DOMAIN_TEMPORAL_CONSISTENCY_NOT_ESTABLISHED'),
            'expected_checkpoint_revision_no' => $expectedRevisionNo,
            'declared_revision_alignment' => $revisionAligned ? 'ALL_RECEIPTS_MATCH_COORDINATOR_CHECKPOINT' : 'REVISION_MISMATCH',
            'domain_count' => count($domainReports),
            'observation_intervals_complete' => $intervalsComplete,
            'observation_interval_relation' => $intervalRelation,
            'domains' => $domainReports,
            'blocking_findings' => $blocking,
            'limitations' => $limitations,
            'timestamp_provenance' => 'PROVIDER_ASSERTED_NOT_INDEPENDENTLY_AUTHENTICATED',
            'checkpoint_binding' => 'COORDINATOR_ASSERTED_NOT_CROSS_STORE_ATOMIC',
            'cross_domain_snapshot_coherence' => 'NOT_PROVEN',
            'cross_domain_atomicity' => 'NOT_ESTABLISHED',
            'historical_completeness' => 'NOT_ESTABLISHED',
            'recovery_readiness' => 'NOT_ESTABLISHED',
            'restore_authorized' => false,
            'execution_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'mutation_performed' => false,
        ];
        $body['temporal_audit_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($body));
        return $body;
    }

    /** @return array{status:string,start?:string,end?:string,start_epoch_us?:int,end_epoch_us?:int} */
    private static function parseInterval(mixed $start, mixed $end): array
    {
        if ($start === null && $end === null) return ['status' => 'ABSENT'];
        if (!is_string($start) || !is_string($end)) return ['status' => 'INCOMPLETE_OR_NON_STRING'];
        $parse = static function (string $value): ?array {
            if (preg_match('/\A(\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2})(?:\.(\d{1,6}))?Z\z/', $value, $m) !== 1) {
                return null;
            }
            $fraction = str_pad($m[2] ?? '', 6, '0');
            $normalized = $m[1] . '.' . $fraction . 'Z';
            $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i:s.u\Z', $normalized, new DateTimeZone('UTC'));
            $errors = DateTimeImmutable::getLastErrors();
            if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
                return null;
            }
            $canonical = $date->format('Y-m-d\TH:i:s.u\Z');
            if ($canonical !== $normalized) return null;
            return [
                'value' => $value,
                'epoch_us' => ((int) $date->format('U')) * 1000000 + (int) $date->format('u'),
            ];
        };
        $parsedStart = $parse($start);
        $parsedEnd = $parse($end);
        if ($parsedStart === null || $parsedEnd === null) return ['status' => 'INVALID_UTC_TIMESTAMP'];
        if ($parsedStart['epoch_us'] > $parsedEnd['epoch_us']) return ['status' => 'START_AFTER_END'];
        return [
            'status' => 'VALID',
            'start' => $parsedStart['value'],
            'end' => $parsedEnd['value'],
            'start_epoch_us' => $parsedStart['epoch_us'],
            'end_epoch_us' => $parsedEnd['epoch_us'],
        ];
    }
}
