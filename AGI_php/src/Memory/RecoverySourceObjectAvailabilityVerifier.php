<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use Throwable;
use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;

/**
 * AL-657 — verifies exact source-object retrieval and payload integrity.
 *
 * This component treats the reader as an untrusted boundary: returned identity,
 * revision and bytes are checked independently against the dependency inventory.
 * A read receipt is provenance metadata, not cryptographic proof by itself.
 */
final class RecoverySourceObjectAvailabilityVerifier
{
    public const FORMAT = 'recovery-source-object-verification/1';
    private const MAX_OBJECTS = 100000;

    public static function verify(
        array $inventory,
        array $closureReport,
        RecoverySourceObjectReader $reader
    ): array {
        $blocking = [];
        $limitations = [];
        $results = [];

        if (($inventory['format'] ?? null) !== 'working-state-dependency-inventory/1'
            || !is_array($inventory['nodes'] ?? null)
            || !array_is_list($inventory['nodes'])) {
            $blocking[] = ['code' => 'SOURCE_VERIFICATION_INVENTORY_INVALID'];
        }
        if (($closureReport['format'] ?? null) !== RecoveryDependencyClosureVerifier::FORMAT) {
            $blocking[] = ['code' => 'SOURCE_VERIFICATION_CLOSURE_FORMAT_INVALID'];
        }
        $claimedClosureDigest = $closureReport['closure_sha256'] ?? null;
        $closureBody = $closureReport;
        unset($closureBody['closure_sha256']);
        $closureDigestValid = is_string($claimedClosureDigest)
            && preg_match('/\A[a-f0-9]{64}\z/', $claimedClosureDigest) === 1
            && hash_equals($claimedClosureDigest, hash('sha256', MemoryRepository::encodeCanonical($closureBody)));
        if (!$closureDigestValid) {
            $blocking[] = ['code' => 'SOURCE_VERIFICATION_CLOSURE_DIGEST_INVALID'];
        }
        $inventoryDigestValid = is_string($closureReport['inventory_sha256'] ?? null)
            && hash_equals($closureReport['inventory_sha256'], UnifiedCanonical::sha256($inventory));
        if (!$inventoryDigestValid) {
            $blocking[] = ['code' => 'SOURCE_VERIFICATION_INVENTORY_DIGEST_MISMATCH'];
        }
        if (($closureReport['status'] ?? null) === 'CLOSURE_STRUCTURALLY_INVALID'
            || !is_array($closureReport['closure_node_ids'] ?? null)
            || !array_is_list($closureReport['closure_node_ids'])) {
            $blocking[] = ['code' => 'SOURCE_VERIFICATION_CLOSURE_NOT_USABLE'];
        }

        $nodes = [];
        foreach (($inventory['nodes'] ?? []) as $index => $node) {
            if (!is_array($node) || !is_string($node['id'] ?? null) || trim($node['id']) === ''
                || !is_int($node['created_revision_no'] ?? null) || $node['created_revision_no'] < 1
                || !is_string($node['content_sha256'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $node['content_sha256']) !== 1) {
                $blocking[] = ['code' => 'SOURCE_VERIFICATION_NODE_DESCRIPTOR_INVALID', 'node_index' => $index];
                continue;
            }
            if (isset($nodes[$node['id']])) {
                $blocking[] = ['code' => 'SOURCE_VERIFICATION_NODE_ID_AMBIGUOUS', 'node_id' => $node['id']];
                continue;
            }
            $nodes[$node['id']] = $node;
        }

        $closureIds = $closureReport['closure_node_ids'] ?? [];
        if (count($closureIds) > self::MAX_OBJECTS) {
            $blocking[] = ['code' => 'SOURCE_VERIFICATION_OBJECT_LIMIT_EXCEEDED'];
            $closureIds = [];
        }
        $uniqueIds = [];
        foreach ($closureIds as $id) {
            if (!is_string($id) || trim($id) === '') {
                $blocking[] = ['code' => 'SOURCE_VERIFICATION_CLOSURE_NODE_ID_INVALID'];
                continue;
            }
            if (isset($uniqueIds[$id])) {
                $blocking[] = ['code' => 'SOURCE_VERIFICATION_CLOSURE_NODE_DUPLICATE', 'node_id' => $id];
                continue;
            }
            $uniqueIds[$id] = true;
            if (!isset($nodes[$id])) {
                $blocking[] = ['code' => 'SOURCE_VERIFICATION_CLOSURE_NODE_MISSING_FROM_INVENTORY', 'node_id' => $id];
            }
        }

        // Do not call a source adapter when its input evidence is structurally invalid.
        if ($blocking === []) {
            $ids = array_keys($uniqueIds);
            sort($ids, SORT_STRING);
            foreach ($ids as $id) {
                $node = $nodes[$id];
                try {
                    $read = $reader->readExact($node);
                } catch (Throwable $error) {
                    $results[$id] = [
                        'node_id' => $id,
                        'status' => 'READER_EXCEPTION',
                        'exception_class' => get_class($error),
                        'availability' => 'NOT_CONFIRMED',
                        'integrity' => 'NOT_CHECKED',
                    ];
                    continue;
                }

                if (!is_array($read) || !is_string($read['status'] ?? null)) {
                    $results[$id] = [
                        'node_id' => $id, 'status' => 'READER_RESPONSE_INVALID',
                        'availability' => 'NOT_CONFIRMED', 'integrity' => 'NOT_CHECKED',
                    ];
                    continue;
                }
                $readStatus = $read['status'];
                if ($readStatus !== 'AVAILABLE') {
                    $allowed = [
                        'NOT_FOUND', 'ACCESS_DENIED', 'TRANSIENT_ERROR', 'SOURCE_UNAVAILABLE',
                        'SOURCE_IDENTITY_OR_REVISION_MISMATCH', 'CONTENT_DIGEST_MISMATCH',
                        'SOURCE_DEPENDENCY_METADATA_MISSING', 'SOURCE_PAYLOAD_BYTES_INVALID',
                        'SOURCE_DOMAIN_ADAPTER_NOT_CONFIGURED', 'SOURCE_OBJECT_IDENTIFIER_INVALID',
                    ];
                    $results[$id] = [
                        'node_id' => $id,
                        'status' => in_array($readStatus, $allowed, true) ? $readStatus : 'READER_STATUS_UNRECOGNIZED',
                        'availability' => 'NOT_CONFIRMED',
                        'integrity' => 'NOT_CHECKED',
                    ];
                    continue;
                }
                if (($read['object_id'] ?? null) !== $id
                    || ($read['provenance_revision_no'] ?? null) !== $node['created_revision_no']) {
                    $results[$id] = [
                        'node_id' => $id,
                        'status' => 'SOURCE_IDENTITY_OR_REVISION_MISMATCH',
                        'availability' => 'WRONG_OBJECT_IDENTITY_OR_PROVENANCE_REVISION',
                        'integrity' => 'NOT_CHECKED',
                    ];
                    continue;
                }
                if (!is_string($read['payload_bytes'] ?? null)) {
                    $results[$id] = [
                        'node_id' => $id, 'status' => 'SOURCE_PAYLOAD_BYTES_INVALID',
                        'availability' => 'OBJECT_LOCATED',
                        'integrity' => 'NOT_CHECKED',
                    ];
                    continue;
                }
                $actualDigest = hash('sha256', $read['payload_bytes']);
                $integrityMatches = hash_equals($node['content_sha256'], $actualDigest);
                $receipt = $read['read_receipt'] ?? null;
                $receiptValid = is_string($receipt) && trim($receipt) !== '';
                $results[$id] = [
                    'node_id' => $id,
                    'status' => !$integrityMatches ? 'CONTENT_DIGEST_MISMATCH'
                        : (!$receiptValid ? 'READ_RECEIPT_MISSING' : 'AVAILABLE_AND_HASH_MATCHED'),
                    'availability' => 'EXACT_OBJECT_IDENTITY_RETRIEVED',
                    'integrity' => $integrityMatches ? 'SHA256_MATCH' : 'SHA256_MISMATCH',
                    'actual_content_sha256' => $actualDigest,
                    'read_receipt_present' => $receiptValid,
                    'receipt_semantics' => 'UNAUTHENTICATED_ADAPTER_RECEIPT',
                ];
            }
        }

        ksort($results, SORT_STRING);
        usort($blocking, static fn(array $a, array $b): int =>
            [$a['code'], $a['node_id'] ?? '', $a['node_index'] ?? -1]
            <=> [$b['code'], $b['node_id'] ?? '', $b['node_index'] ?? -1]
        );
        $counts = [
            'available_and_hash_matched' => 0,
            'not_found' => 0,
            'access_denied' => 0,
            'transient_or_source_unavailable' => 0,
            'identity_or_revision_mismatch' => 0,
            'content_digest_mismatch' => 0,
            'other_unverified' => 0,
        ];
        foreach ($results as $result) {
            switch ($result['status']) {
                case 'AVAILABLE_AND_HASH_MATCHED': $counts['available_and_hash_matched']++; break;
                case 'NOT_FOUND': $counts['not_found']++; break;
                case 'ACCESS_DENIED': $counts['access_denied']++; break;
                case 'TRANSIENT_ERROR':
                case 'SOURCE_UNAVAILABLE':
                case 'READER_EXCEPTION': $counts['transient_or_source_unavailable']++; break;
                case 'SOURCE_IDENTITY_OR_REVISION_MISMATCH': $counts['identity_or_revision_mismatch']++; break;
                case 'CONTENT_DIGEST_MISMATCH': $counts['content_digest_mismatch']++; break;
                default: $counts['other_unverified']++; break;
            }
        }
        if ($counts['not_found'] > 0) $limitations[] = ['code' => 'SOURCE_OBJECTS_NOT_FOUND', 'count' => $counts['not_found']];
        if ($counts['access_denied'] > 0) $limitations[] = ['code' => 'SOURCE_OBJECTS_ACCESS_DENIED', 'count' => $counts['access_denied']];
        if ($counts['transient_or_source_unavailable'] > 0) $limitations[] = ['code' => 'SOURCE_OBJECTS_UNAVAILABLE_OR_READ_FAILED', 'count' => $counts['transient_or_source_unavailable']];
        if ($counts['identity_or_revision_mismatch'] > 0) $limitations[] = ['code' => 'SOURCE_OBJECT_IDENTITY_OR_REVISION_MISMATCH', 'count' => $counts['identity_or_revision_mismatch']];
        if ($counts['content_digest_mismatch'] > 0) $limitations[] = ['code' => 'SOURCE_OBJECT_CONTENT_INTEGRITY_FAILURE', 'count' => $counts['content_digest_mismatch']];
        if ($counts['other_unverified'] > 0) $limitations[] = ['code' => 'SOURCE_OBJECT_VERIFICATION_INCOMPLETE', 'count' => $counts['other_unverified']];
        // AL-656 necessarily marks source bytes as unverified; AL-657 is the
        // layer that resolves those two specific limitations. Preserve every
        // other upstream limitation rather than treating graph shape as enough.
        foreach (($closureReport['limitations'] ?? []) as $closureLimitation) {
            if (!is_array($closureLimitation)) {
                $limitations[] = ['code' => 'UPSTREAM_CLOSURE_LIMITATION_MALFORMED'];
                continue;
            }
            if (in_array($closureLimitation['code'] ?? null, [
                'SOURCE_OBJECT_AVAILABILITY_NOT_VERIFIED',
                'SOURCE_OBJECT_CONTENT_NOT_RETRIEVED_OR_REHASHED',
            ], true)) {
                continue;
            }
            $limitations[] = [
                'code' => 'UPSTREAM_CLOSURE_LIMITATION',
                'source_code' => (string) ($closureLimitation['code'] ?? 'UNKNOWN'),
            ];
        }
        if (($inventory['coverage_complete'] ?? null) !== true) {
            $limitations[] = ['code' => 'UPSTREAM_INVENTORY_COVERAGE_INCOMPLETE'];
        }

        $allMatched = $blocking === [] && count($results) === count($uniqueIds)
            && $counts['available_and_hash_matched'] === count($uniqueIds)
            && $counts['other_unverified'] === 0;
        $body = [
            'format' => self::FORMAT,
            'status' => $blocking !== [] ? 'SOURCE_VERIFICATION_INPUT_INVALID'
                : ($allMatched && $limitations === [] ? 'ALL_CLOSURE_OBJECTS_RETRIEVED_AND_HASH_MATCHED_REVIEW_REQUIRED'
                    : 'SOURCE_VERIFICATION_INCOMPLETE'),
            'inventory_sha256' => UnifiedCanonical::sha256($inventory),
            'closure_sha256' => $claimedClosureDigest,
            'requested_object_count' => count($uniqueIds),
            'verified_object_count' => count($results),
            'counts' => $counts,
            'objects' => array_values($results),
            'blocking_findings' => $blocking,
            'limitations' => $limitations,
            'availability_claim' => $allMatched ? 'RETRIEVED_DURING_THIS_READ_ATTEMPT' : 'NOT_ESTABLISHED_FOR_ALL_OBJECTS',
            'integrity_claim' => $allMatched ? 'SHA256_MATCHED_FOR_RETRIEVED_BYTES' : 'NOT_ESTABLISHED_FOR_ALL_OBJECTS',
            'read_receipts' => 'PRESENT_BUT_NOT_CRYPTOGRAPHICALLY_AUTHENTICATED',
            'recovery_readiness' => 'NOT_ESTABLISHED',
            'recovery_point_selected' => false,
            'restore_authorized' => false,
            'execution_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'mutation_performed' => false,
        ];
        $body['verification_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($body));
        return $body;
    }
}
