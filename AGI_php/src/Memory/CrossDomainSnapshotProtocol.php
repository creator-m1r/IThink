<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use Throwable;

/**
 * AL-663 — explicit prepare/read/verify/release protocol for participating
 * domain stores. It does not adapt legacy providers implicitly.
 */
final class CrossDomainSnapshotProtocol
{
    public const FORMAT = 'cross-domain-snapshot-protocol/1';
    private const GUARANTEES = [
        'GLOBAL_ATOMIC_SNAPSHOT',
        'DOMAIN_MVCC_PINNED',
        'VERSION_FENCED',
        'BEST_EFFORT',
    ];

    /** @param list<CrossDomainSnapshotParticipant> $participants */
    public function __construct(private readonly array $participants)
    {
        foreach ($participants as $participant) {
            if (!$participant instanceof CrossDomainSnapshotParticipant) {
                throw new InvalidArgumentException('CROSS_DOMAIN_SNAPSHOT_PARTICIPANT_TYPE_INVALID');
            }
        }
    }

    public function capture(string $operationId, int $checkpointRevisionNo, int $limit = 10000): array
    {
        if ($operationId === '' || trim($operationId) !== $operationId
            || $checkpointRevisionNo < 1 || $limit < 1 || $limit > 10000) {
            throw new InvalidArgumentException('CROSS_DOMAIN_SNAPSHOT_INPUT_INVALID');
        }

        $byDomain = [];
        $findings = [];
        foreach ($this->participants as $participant) {
            $domain = $participant->domain();
            if (!in_array($domain, DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS, true)) {
                $findings[] = ['code' => 'SNAPSHOT_PARTICIPANT_DOMAIN_UNSUPPORTED', 'domain' => $domain];
                continue;
            }
            if (isset($byDomain[$domain])) {
                $findings[] = ['code' => 'SNAPSHOT_PARTICIPANT_DOMAIN_DUPLICATE', 'domain' => $domain];
                continue;
            }
            $byDomain[$domain] = $participant;
        }

        $missing = array_values(array_filter(
            DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS,
            static fn(string $domain): bool => !isset($byDomain[$domain])
        ));
        foreach ($missing as $domain) $findings[] = ['code' => 'SNAPSHOT_PARTICIPANT_NOT_CONFIGURED', 'domain' => $domain];

        $prepared = [];
        $acquiredTokens = [];
        $receipts = [];
        $verification = [];
        $released = [];
        try {
            // Phase 1: acquire all source fences before reading any domain.
            foreach (DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS as $domain) {
                if (!isset($byDomain[$domain])) continue;
                try {
                    $descriptor = $byDomain[$domain]->beginSnapshot($operationId, $checkpointRevisionNo);
                    if (!is_array($descriptor) || !array_key_exists('token', $descriptor)) {
                        $findings[] = ['code' => 'SNAPSHOT_PREPARE_DESCRIPTOR_INVALID', 'domain' => $domain];
                        continue;
                    }
                    $acquiredTokens[$domain] = ['participant' => $byDomain[$domain], 'token' => $descriptor['token']];
                    $guarantee = $descriptor['snapshot_guarantee'] ?? null;
                    if (!is_string($guarantee) || !in_array($guarantee, self::GUARANTEES, true)) {
                        $findings[] = ['code' => 'SNAPSHOT_GUARANTEE_INVALID', 'domain' => $domain];
                        continue;
                    }
                    if (($descriptor['source_revision_no'] ?? null) !== $checkpointRevisionNo) {
                        $findings[] = ['code' => 'SNAPSHOT_PREPARE_REVISION_MISMATCH', 'domain' => $domain];
                        continue;
                    }
                    if ($guarantee === 'GLOBAL_ATOMIC_SNAPSHOT'
                        && (!is_string($descriptor['global_snapshot_id'] ?? null)
                            || trim($descriptor['global_snapshot_id']) === '')) {
                        $findings[] = ['code' => 'GLOBAL_SNAPSHOT_ID_MISSING', 'domain' => $domain];
                        continue;
                    }
                    $prepared[$domain] = [
                        'participant' => $byDomain[$domain],
                        'token' => $descriptor['token'],
                        'guarantee' => $guarantee,
                        'global_snapshot_id' => $descriptor['global_snapshot_id'] ?? null,
                    ];
                } catch (Throwable $error) {
                    $findings[] = ['code' => 'SNAPSHOT_PREPARE_FAILED', 'domain' => $domain, 'error_class' => get_class($error)];
                }
            }

            // Do not read a partial set when any required fence could not be acquired.
            if ($missing === [] && $findings === [] && count($prepared) === count(DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS)) {
                // Phase 2: read every domain through its exact prepared token.
                foreach (DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS as $domain) {
                    try {
                        $receipt = $prepared[$domain]['participant']->readSnapshot($prepared[$domain]['token'], $limit);
                        if (!self::validReceipt($receipt, $domain, $checkpointRevisionNo, $prepared[$domain]['guarantee'], $prepared[$domain]['global_snapshot_id'])) {
                            $findings[] = ['code' => 'SNAPSHOT_READ_RECEIPT_INVALID', 'domain' => $domain];
                            continue;
                        }
                        $receipts[$domain] = $receipt;
                    } catch (Throwable $error) {
                        $findings[] = ['code' => 'SNAPSHOT_READ_FAILED', 'domain' => $domain, 'error_class' => get_class($error)];
                    }
                }

                // Phase 3: verify all fences remain valid after all reads completed.
                if (count($receipts) === count(DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS)) {
                    foreach (DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS as $domain) {
                        try {
                            $check = $prepared[$domain]['participant']->verifySnapshot($prepared[$domain]['token']);
                            $valid = is_array($check)
                                && ($check['unchanged'] ?? null) === true
                                && ($check['source_revision_no'] ?? null) === $checkpointRevisionNo
                                && ($prepared[$domain]['guarantee'] !== 'GLOBAL_ATOMIC_SNAPSHOT'
                                    || ($check['global_snapshot_id'] ?? null) === $prepared[$domain]['global_snapshot_id']);
                            if (!$valid) {
                                $findings[] = ['code' => 'SNAPSHOT_FENCE_CHANGED_OR_UNVERIFIED', 'domain' => $domain];
                            }
                            $verification[$domain] = [
                                'unchanged' => $valid,
                                'source_revision_no' => $check['source_revision_no'] ?? null,
                                'global_snapshot_id' => $check['global_snapshot_id'] ?? null,
                            ];
                        } catch (Throwable $error) {
                            $findings[] = ['code' => 'SNAPSHOT_FENCE_VERIFICATION_FAILED', 'domain' => $domain, 'error_class' => get_class($error)];
                            $verification[$domain] = ['unchanged' => false];
                        }
                    }
                }
            }
        } finally {
            // Release every acquired fence even if a later participant failed.
            foreach (array_reverse(array_keys($acquiredTokens)) as $domain) {
                try {
                    $acquiredTokens[$domain]['participant']->releaseSnapshot($acquiredTokens[$domain]['token']);
                    $released[$domain] = true;
                } catch (Throwable $error) {
                    $findings[] = ['code' => 'SNAPSHOT_RELEASE_FAILED', 'domain' => $domain, 'error_class' => get_class($error)];
                }
            }
        }

        $allPrepared = count($prepared) === count(DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS);
        $allRead = count($receipts) === count(DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS);
        $allVerified = count($verification) === count(DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS)
            && count(array_filter($verification, static fn(array $v): bool => ($v['unchanged'] ?? false) === true))
                === count(DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS);
        $globalIds = array_values(array_unique(array_map(
            static fn(array $p): mixed => $p['global_snapshot_id'],
            $prepared
        )));
        $allGlobalAtomic = $allPrepared
            && count(array_filter($prepared, static fn(array $p): bool => $p['guarantee'] === 'GLOBAL_ATOMIC_SNAPSHOT')) === count($prepared)
            && count($globalIds) === 1
            && is_string($globalIds[0] ?? null)
            && $allVerified;
        $allReleased = count($released) === count($acquiredTokens);
        $status = $findings !== [] ? 'SNAPSHOT_PROTOCOL_INCOMPLETE'
            : ($allGlobalAtomic ? 'GLOBAL_ATOMIC_SNAPSHOT_VERIFIED'
                : ($allPrepared && $allRead && $allVerified ? 'DOMAIN_FENCES_VERIFIED_GLOBAL_COHERENCE_UNPROVEN'
                    : 'SNAPSHOT_PROTOCOL_INCOMPLETE'));

        $domainReports = [];
        foreach (DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS as $domain) {
            $domainReports[$domain] = [
                'participant_configured' => isset($byDomain[$domain]),
                'fence_acquired' => isset($acquiredTokens[$domain]),
                'snapshot_guarantee' => $prepared[$domain]['guarantee'] ?? null,
                'receipt_available' => isset($receipts[$domain]),
                'fence_verified' => $verification[$domain]['unchanged'] ?? false,
                'fence_released' => $released[$domain] ?? false,
                'receipt_sha256' => $receipts[$domain]['receipt_sha256'] ?? null,
            ];
        }
        $body = [
            'format' => self::FORMAT,
            'operation_id' => $operationId,
            'checkpoint_revision_no' => $checkpointRevisionNo,
            'status' => $status,
            'domains' => $domainReports,
            'missing_domains' => $missing,
            'findings' => $findings,
            'global_snapshot_id' => $allGlobalAtomic ? $globalIds[0] : null,
            'global_atomic_snapshot_verified' => $allGlobalAtomic,
            'all_domain_fences_verified' => $allVerified,
            'all_fences_released' => $allReleased,
            'recovery_readiness' => 'NOT_ESTABLISHED',
            'restore_authorized' => false,
            'execution_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'mutation_performed' => false,
        ];
        $body['protocol_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($body));
        return $body;
    }

    private static function validReceipt(mixed $receipt, string $domain, int $revision, string $guarantee, mixed $globalSnapshotId): bool
    {
        if (!is_array($receipt) || ($receipt['domain'] ?? null) !== $domain
            || ($receipt['source_revision_no'] ?? null) !== $revision
            || ($receipt['enumeration_complete'] ?? null) !== true
            || ($receipt['coverage_complete'] ?? null) !== true
            || ($receipt['mutation_performed'] ?? null) !== false
            || ($receipt['snapshot_guarantee'] ?? null) !== $guarantee
            || ($guarantee === 'GLOBAL_ATOMIC_SNAPSHOT'
                && ($receipt['global_snapshot_id'] ?? null) !== $globalSnapshotId)) {
            return false;
        }
        foreach (['snapshot_id', 'evidence_ref'] as $field) {
            if (!is_string($receipt[$field] ?? null) || trim($receipt[$field]) === '') return false;
        }
        $digest = $receipt['receipt_sha256'] ?? null;
        return is_string($digest)
            && preg_match('/\A[a-f0-9]{64}\z/', $digest) === 1
            && str_ends_with($receipt['snapshot_id'], $digest)
            && str_ends_with($receipt['evidence_ref'], $digest);
    }
}
