<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Identity;

/**
 * Validates an ordered, fully root-authenticated trust-registry snapshot chain.
 *
 * The validator is read-only. It does not repair gaps, select fork winners,
 * replay lifecycle transitions, or establish trusted wall-clock time.
 */
final class IdentityTrustRegistrySnapshotChainValidator
{
    public function __construct(
        private readonly IdentityTrustRegistrySnapshotCodec $codec = new IdentityTrustRegistrySnapshotCodec(),
        private readonly IdentityTrustRegistryRootSignatureVerifier $rootVerifier = new IdentityTrustRegistryRootSignatureVerifier()
    ) {
    }

    /**
     * @param array<int,array{payload:array<string,mixed>,envelope:array<string,mixed>}> $signedSnapshots Ordered genesis-to-head snapshots
     * @param array<string,array<string,mixed>> $configuredRootAnchors Independently configured root keys
     * @return array<string,mixed>
     */
    public function validateChain(
        array $signedSnapshots,
        array $configuredRootAnchors,
        ?string $expectedGenesisSha256 = null
    ): array {
        if (!array_is_list($signedSnapshots) || count($signedSnapshots) === 0) {
            return $this->failure('IDV-TR-019', 'Snapshot chain must be a non-empty ordered list beginning with genesis.');
        }
        if ($expectedGenesisSha256 !== null && !$this->isSha256($expectedGenesisSha256)) {
            return $this->failure('IDV-TR-001', 'Expected genesis digest must be a lowercase SHA-256 value.');
        }

        $verifiedReports = [];
        $seenSequenceDigests = [];
        $previousPayload = null;
        $registryId = null;
        $policyId = null;

        foreach ($signedSnapshots as $index => $signedSnapshot) {
            if (!is_array($signedSnapshot)
                || !isset($signedSnapshot['payload'], $signedSnapshot['envelope'])
                || !is_array($signedSnapshot['payload'])
                || !is_array($signedSnapshot['envelope'])) {
                return $this->failure('IDV-TR-001', 'Snapshot chain entry at index ' . $index . ' must contain payload and envelope arrays.');
            }

            $payload = $signedSnapshot['payload'];
            $rootReport = $this->rootVerifier->verify($payload, $signedSnapshot['envelope'], $configuredRootAnchors);
            if (($rootReport['status'] ?? null) !== IdentityTrustRegistryRootSignatureVerifier::SUCCESS) {
                return [
                    'status' => 'IDENTITY_TRUST_REGISTRY_CHAIN_REJECTED',
                    'diagnostics' => [[
                        'diagnostic_code' => 'IDV-TR-006',
                        'severity' => 'ERROR',
                        'message' => 'Snapshot at chain index ' . $index . ' failed root-signature authentication.',
                    ]],
                    'failed_snapshot_index' => $index,
                    'root_signature_report' => $rootReport,
                    'snapshot_chain_verified' => false,
                    'input_mutated' => false,
                ];
            }

            $sequence = $payload['sequence'];
            $digest = $payload['registry_payload_sha256'];

            if (array_key_exists($sequence, $seenSequenceDigests)) {
                $sameDigest = hash_equals($seenSequenceDigests[$sequence], $digest);
                return $this->failure(
                    'IDV-TR-009',
                    $sameDigest
                        ? 'The chain contains a duplicate snapshot sequence.'
                        : 'The chain contains two different snapshots at the same sequence (fork).',
                    ['failed_snapshot_index' => $index, 'sequence' => $sequence]
                );
            }
            $seenSequenceDigests[$sequence] = $digest;

            if ($sequence !== $index) {
                return $this->failure(
                    'IDV-TR-007',
                    'Snapshot sequence must be contiguous and ordered from genesis; expected ' . $index . ', received ' . $sequence . '.',
                    ['failed_snapshot_index' => $index, 'expected_sequence' => $index, 'actual_sequence' => $sequence]
                );
            }

            if ($index === 0) {
                if ($payload['previous_snapshot_sha256'] !== null) {
                    return $this->failure('IDV-TR-008', 'Genesis snapshot must not declare a predecessor digest.', ['failed_snapshot_index' => 0]);
                }
                $registryId = $payload['registry_id'];
                $policyId = $payload['policy_id'];
                if ($expectedGenesisSha256 !== null && !hash_equals($expectedGenesisSha256, $digest)) {
                    return $this->failure('IDV-TR-008', 'Genesis payload digest does not match the independently pinned genesis digest.', ['failed_snapshot_index' => 0]);
                }
                foreach (array_merge($payload['keys'], $payload['events']) as $record) {
                    if ($record['introduced_in_sequence'] !== 0) {
                        return $this->failure('IDV-TR-010', 'Every genesis key and event must declare introduced_in_sequence = 0.', ['failed_snapshot_index' => 0]);
                    }
                }
            } else {
                if ($payload['registry_id'] !== $registryId || $payload['policy_id'] !== $policyId) {
                    return $this->failure('IDV-TR-001', 'Registry ID and policy ID must remain stable throughout the snapshot chain.', ['failed_snapshot_index' => $index]);
                }
                if (!hash_equals($previousPayload['registry_payload_sha256'], $payload['previous_snapshot_sha256'])) {
                    return $this->failure('IDV-TR-008', 'Snapshot predecessor digest does not match the immediately preceding authenticated snapshot.', ['failed_snapshot_index' => $index]);
                }

                foreach (['keys', 'events'] as $collection) {
                    $previousRecords = $previousPayload[$collection];
                    $currentRecords = $payload[$collection];
                    if (count($currentRecords) < count($previousRecords)) {
                        return $this->failure(
                            $collection === 'keys' ? 'IDV-TR-010' : 'IDV-TR-012',
                            'Snapshot removes historical ' . $collection . ' records.',
                            ['failed_snapshot_index' => $index, 'collection' => $collection]
                        );
                    }
                    foreach ($previousRecords as $recordIndex => $historicalRecord) {
                        if ($this->codec->canonicalJson($historicalRecord) !== $this->codec->canonicalJson($currentRecords[$recordIndex])) {
                            return $this->failure(
                                $collection === 'keys' ? 'IDV-TR-010' : 'IDV-TR-012',
                                'Snapshot mutates or reorders a historical ' . $collection . ' record.',
                                ['failed_snapshot_index' => $index, 'collection' => $collection, 'record_index' => $recordIndex]
                            );
                        }
                    }
                    for ($newIndex = count($previousRecords); $newIndex < count($currentRecords); $newIndex++) {
                        if ($currentRecords[$newIndex]['introduced_in_sequence'] !== $sequence) {
                            return $this->failure(
                                $collection === 'keys' ? 'IDV-TR-010' : 'IDV-TR-012',
                                'New ' . $collection . ' records must declare the exact sequence in which they first appear.',
                                ['failed_snapshot_index' => $index, 'collection' => $collection, 'record_index' => $newIndex]
                            );
                        }
                    }
                }
            }

            $verifiedReports[] = [
                'sequence' => $sequence,
                'payload_sha256' => $digest,
                'root_key_id' => $rootReport['root_key_id'],
                'root_signature_verified' => true,
                'payload_digest_verified' => true,
            ];
            $previousPayload = $payload;
        }

        return [
            'status' => 'IDENTITY_TRUST_REGISTRY_CHAIN_VERIFIED',
            'registry_id' => $registryId,
            'policy_id' => $policyId,
            'snapshot_count' => count($verifiedReports),
            'genesis_sha256' => $verifiedReports[0]['payload_sha256'],
            'head_sequence' => $verifiedReports[count($verifiedReports) - 1]['sequence'],
            'head_sha256' => $verifiedReports[count($verifiedReports) - 1]['payload_sha256'],
            'snapshot_reports' => $verifiedReports,
            'root_signatures_verified' => true,
            'sequence_continuity_verified' => true,
            'predecessor_links_verified' => true,
            'historical_prefixes_verified' => true,
            'forks_detected' => false,
            'key_lifecycle_verified' => false,
            'input_mutated' => false,
            'limitations' => [
                'The chain is validated only for the snapshots supplied by the caller; omitted external snapshots cannot be discovered from this input alone.',
                'The configured root-anchor bootstrap and retention channel are outside this validator.',
                'Lifecycle event transition semantics and historical checkpoint-key authorization are not evaluated.',
                'The registry created_at and event timestamps remain publisher claims, not trusted timestamp evidence.',
            ],
        ];
    }

    private function isSha256(string $value): bool
    {
        return preg_match('/^[a-f0-9]{64}$/D', $value) === 1;
    }

    /** @param array<string,mixed> $extra */
    private function failure(string $code, string $message, array $extra = []): array
    {
        return array_merge([
            'status' => 'IDENTITY_TRUST_REGISTRY_CHAIN_REJECTED',
            'diagnostics' => [[
                'diagnostic_code' => $code,
                'severity' => 'ERROR',
                'message' => $message,
            ]],
            'snapshot_chain_verified' => false,
            'root_signatures_verified' => false,
            'input_mutated' => false,
        ], $extra);
    }
}
