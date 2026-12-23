<?php
declare(strict_types=1);

/*
 * Reuses the AL-272-82 SQLite Memory Core fixture and verified AL-272-81
 * assessment snapshot. The included harness is itself a focused executable
 * fixture; this file adds independent AL-272-83 assertions afterward.
 */
require_once __DIR__ . '/al272_82_scientific_assessment_snapshot_catalog.php';

use IThink\AgiPhp\Analysis\ExactExternalReferenceResolutionAuditService;

$service = new ExactExternalReferenceResolutionAuditService($memory, $persistence);
$snapshotRef = $first['object_ref'];
$snapshotHash = $first['content_hash'];

$expectedReferences = [];
foreach (['verified_dossiers', 'unresolved_dossiers'] as $collection) {
    foreach ($assessment[$collection] as $dossier) {
        $expectedReferences[] = [
            'object_ref' => $dossier['object_ref'],
            'hash' => $dossier['content_hash'],
        ];
    }
}
foreach ($provenance['dependency_manifests'] as $manifest) {
    $expectedReferences[] = [
        'object_ref' => $manifest['object_ref'],
        'hash' => $manifest['content_hash'],
    ];
}

$observations = [];
foreach ($expectedReferences as $i => $expected) {
    $observations[] = [
        'object_ref' => $expected['object_ref'],
        'outcome' => 'EXACT_REVISION_RETURNED',
        'observed_object_ref' => $expected['object_ref'],
        'observed_content_hash' => $expected['hash'],
        'owner_origin' => 'OWNER_ASSERTED',
        'resolver_id' => 'fixture-owner-adapter-' . $i,
        'transport_status' => 200,
        'observed_at' => '2026-12-22T00:00:00Z',
    ];
}

$firstAudit = $service->audit($snapshotRef, $snapshotHash, $observations, 'al27283-test', 'run-complete-001');
al27282Check($firstAudit['status'] === 'EXTERNAL_REFERENCE_AUDIT_PERSISTED', 'complete external reference audit is persisted and read-back verified');
al27282Check($firstAudit['created'] === true && $firstAudit['record_version'] === 1, 'audit record is immutable first revision');
al27282Check($firstAudit['counts']['expected_references'] === count($expectedReferences), 'audit covers every pinned DID and dependency manifest');
al27282Check($firstAudit['counts']['observed_references'] === count($expectedReferences), 'all supplied exact references are accounted for');
al27282Check($firstAudit['counts']['exact_revision_available'] === count($expectedReferences), 'exact revision availability is counted independently');
al27282Check($firstAudit['counts']['exact_identity_matches'] === count($expectedReferences), 'all exact ObjectRefs match');
al27282Check($firstAudit['counts']['content_integrity_matches'] === count($expectedReferences), 'all returned content hashes match pinned hashes');
al27282Check($firstAudit['counts']['owner_origin_confirmed'] === 0, 'owner assertion is never promoted to cryptographic origin confirmation');
al27282Check($firstAudit['summary']['attempt_coverage'] === 'COMPLETE', 'complete observation coverage is explicit');
al27282Check($firstAudit['summary']['exact_revision_availability'] === 'ALL_AVAILABLE', 'availability summary is independent');
al27282Check($firstAudit['summary']['content_integrity'] === 'ALL_MATCH', 'content integrity summary is independent');
al27282Check($firstAudit['scientific_validation'] === 'NOT_PERFORMED', 'reference audit does not validate scientific claims');
al27282Check($firstAudit['claim_truth_changed'] === false && $firstAudit['execution_authorized'] === false, 'audit has no truth mutation or execution authority');

$retry = $service->audit($snapshotRef, $snapshotHash, $observations, 'al27283-test', 'run-complete-001');
al27282Check($retry['status'] === 'EXTERNAL_REFERENCE_AUDIT_PERSISTED' && $retry['created'] === false, 'identical audit retry is idempotent');

$partial = $service->audit($snapshotRef, $snapshotHash, array_slice($observations, 0, 1), 'al27283-test', 'run-partial-001');
al27282Check($partial['status'] === 'EXTERNAL_REFERENCE_AUDIT_PERSISTED', 'partial observation set remains persistable');
al27282Check($partial['counts']['not_attempted'] === count($expectedReferences) - 1, 'omitted references are explicit NOT_ATTEMPTED records');
al27282Check($partial['summary']['attempt_coverage'] === 'INCOMPLETE', 'partial audit cannot claim complete attempt coverage');

$mismatchRef = $observations;
$mismatchRef[0]['observed_object_ref']['revision_id']++;
$mismatchAudit = $service->audit($snapshotRef, $snapshotHash, $mismatchRef, 'al27283-test', 'run-identity-mismatch');
al27282Check($mismatchAudit['counts']['exact_identity_matches'] === count($expectedReferences) - 1, 'wrong revision is detected as exact identity mismatch');
al27282Check($mismatchAudit['counts']['content_integrity_matches'] === count($expectedReferences), 'content hash result remains independent of ObjectRef identity');
al27282Check($mismatchAudit['counts']['mismatched'] === 1, 'identity mismatch is counted');

$mismatchHash = $observations;
$mismatchHash[0]['observed_content_hash'] = str_repeat('0', 64);
$mismatchHashAudit = $service->audit($snapshotRef, $snapshotHash, $mismatchHash, 'al27283-test', 'run-hash-mismatch');
al27282Check($mismatchHashAudit['counts']['content_integrity_matches'] === count($expectedReferences) - 1, 'changed content hash is detected');
al27282Check($mismatchHashAudit['counts']['mismatched'] === 1, 'content mismatch is counted independently');

$unavailable = $observations;
$unavailable[0]['outcome'] = 'NOT_FOUND';
unset($unavailable[0]['observed_object_ref'], $unavailable[0]['observed_content_hash']);
$unavailableAudit = $service->audit($snapshotRef, $snapshotHash, $unavailable, 'al27283-test', 'run-not-found');
$storedFirst = $memory->getRecord($unavailableAudit['record_id'], 1);
$unavailableEntry = array_values(array_filter(
    $storedFirst['content']['observations'],
    static fn(array $item): bool => $item['outcome'] === 'NOT_FOUND'
))[0];
al27282Check($unavailableEntry['availability'] === 'NOT_FOUND', 'NOT_FOUND remains distinct from temporary outage');
al27282Check($unavailableAudit['counts']['exact_revision_available'] === count($expectedReferences) - 1, 'unavailable reference is not counted as available');

$forbidden = $observations;
$forbidden[0]['outcome'] = 'FORBIDDEN';
unset($forbidden[0]['observed_object_ref'], $forbidden[0]['observed_content_hash']);
$forbiddenAudit = $service->audit($snapshotRef, $snapshotHash, $forbidden, 'al27283-test', 'run-forbidden');
$forbiddenRecord = $memory->getRecord($forbiddenAudit['record_id'], 1);
$forbiddenEntry = array_values(array_filter(
    $forbiddenRecord['content']['observations'],
    static fn(array $item): bool => $item['outcome'] === 'FORBIDDEN'
))[0];
al27282Check($forbiddenEntry['availability'] === 'FORBIDDEN', 'access denial remains distinct from missing resource');

$temporary = $observations;
$temporary[0]['outcome'] = 'TEMPORARILY_UNAVAILABLE';
unset($temporary[0]['observed_object_ref'], $temporary[0]['observed_content_hash']);
$tempAudit = $service->audit($snapshotRef, $snapshotHash, $temporary, 'al27283-test', 'run-temporary');
$tempRecord = $memory->getRecord($tempAudit['record_id'], 1);
$tempEntry = array_values(array_filter(
    $tempRecord['content']['observations'],
    static fn(array $item): bool => $item['outcome'] === 'TEMPORARILY_UNAVAILABLE'
))[0];
al27282Check($tempEntry['availability'] === 'TEMPORARILY_UNAVAILABLE', 'temporary service failure remains retryable and distinct');

$unexpected = $observations;
$unexpected[] = $observations[0];
$unexpectedRejected = false;
try {
    $service->audit($snapshotRef, $snapshotHash, $unexpected, 'al27283-test', 'run-duplicate-extra');
} catch (InvalidArgumentException $error) {
    $unexpectedRejected = $error->getMessage() === 'AL27283_TOO_MANY_OBSERVATIONS';
}
al27282Check($unexpectedRejected, 'more observations than pinned references are rejected');

$duplicate = [$observations[0], $observations[0]];
$duplicateRejected = false;
try {
    $service->audit($snapshotRef, $snapshotHash, $duplicate, 'al27283-test', 'run-duplicate');
} catch (InvalidArgumentException $error) {
    $duplicateRejected = $error->getMessage() === 'AL27283_DUPLICATE_REFERENCE_OBSERVATION:1';
}
al27282Check($duplicateRejected, 'duplicate observations for one exact reference are rejected');

$wrongSnapshotHash = $service->audit($snapshotRef, str_repeat('0', 64), $observations, 'al27283-test', 'run-wrong-snapshot');
al27282Check($wrongSnapshotHash['status'] === 'EXTERNAL_REFERENCE_AUDIT_SNAPSHOT_NOT_VERIFIED', 'wrong source snapshot hash prevents audit');

$invalidObservedRef = $observations;
$invalidObservedRef[0]['observed_object_ref']['revision_id'] = 0;
$invalidObservedRefRejected = false;
try {
    $service->audit($snapshotRef, $snapshotHash, $invalidObservedRef, 'al27283-test', 'run-invalid-observed-ref');
} catch (InvalidArgumentException $error) {
    $invalidObservedRefRejected = $error->getMessage() === 'AL27283_OBSERVED_OBJECT_REF_INVALID';
}
al27282Check($invalidObservedRefRejected, 'invalid observed exact revision is rejected');

$ownerClaim = $observations;
$ownerClaim[0]['owner_origin'] = 'CONFIRMED';
$ownerClaimRejected = false;
try {
    $service->audit($snapshotRef, $snapshotHash, $ownerClaim, 'al27283-test', 'run-owner-claim');
} catch (InvalidArgumentException $error) {
    $ownerClaimRejected = $error->getMessage() === 'AL27283_OBSERVATION_PROVENANCE_INVALID';
}
al27282Check($ownerClaimRejected, 'unverified owner confirmation claim is rejected');

$invalidTimestamp = $observations;
$invalidTimestamp[0]['observed_at'] = 'yesterday';
$invalidTimestampRejected = false;
try {
    $service->audit($snapshotRef, $snapshotHash, $invalidTimestamp, 'al27283-test', 'run-invalid-timestamp');
} catch (InvalidArgumentException $error) {
    $invalidTimestampRejected = $error->getMessage() === 'AL27283_OBSERVATION_PROVENANCE_INVALID';
}
al27282Check($invalidTimestampRejected, 'observation timestamp must be timezone-qualified ISO 8601');

$badTransport = $observations;
$badTransport[0]['outcome'] = 'NOT_FOUND';
$badTransport[0]['transport_status'] = 503;
$badTransportRejected = false;
try {
    $service->audit($snapshotRef, $snapshotHash, $badTransport, 'al27283-test', 'run-transport-conflict');
} catch (InvalidArgumentException $error) {
    $badTransportRejected = $error->getMessage() === 'AL27283_OUTCOME_TRANSPORT_STATUS_MISMATCH';
}
al27282Check($badTransportRejected, 'resolver outcome cannot contradict HTTP transport status');

$unknownField = $observations;
$unknownField[0]['instruction'] = 'ignored payload';
$unknownFieldRejected = false;
try {
    $service->audit($snapshotRef, $snapshotHash, $unknownField, 'al27283-test', 'run-unknown-field');
} catch (InvalidArgumentException $error) {
    $unknownFieldRejected = $error->getMessage() === 'AL27283_OBSERVATION_UNKNOWN_FIELDS:0';
}
al27282Check($unknownFieldRejected, 'resolver observations reject unrecognized fields');

$gone = $observations;
$gone[0]['outcome'] = 'GONE';
$gone[0]['transport_status'] = 410;
unset($gone[0]['observed_object_ref'], $gone[0]['observed_content_hash']);
$goneAudit = $service->audit($snapshotRef, $snapshotHash, $gone, 'al27283-test', 'run-gone');
$goneRecord = $memory->getRecord($goneAudit['record_id'], 1);
$goneEntry = array_values(array_filter(
    $goneRecord['content']['observations'],
    static fn(array $item): bool => $item['outcome'] === 'GONE'
))[0];
al27282Check($goneEntry['availability'] === 'GONE', 'permanent unavailability signal remains distinct from ordinary not-found');

$timeout = $observations;
$timeout[0]['outcome'] = 'TIMEOUT';
$timeout[0]['transport_status'] = 504;
unset($timeout[0]['observed_object_ref'], $timeout[0]['observed_content_hash']);
$timeoutAudit = $service->audit($snapshotRef, $snapshotHash, $timeout, 'al27283-test', 'run-timeout');
$timeoutRecord = $memory->getRecord($timeoutAudit['record_id'], 1);
$timeoutEntry = array_values(array_filter(
    $timeoutRecord['content']['observations'],
    static fn(array $item): bool => $item['outcome'] === 'TIMEOUT'
))[0];
al27282Check($timeoutEntry['availability'] === 'TIMEOUT', 'gateway timeout is not misclassified as missing resource');

echo "AL-272-83 ExactExternalReferenceResolutionAuditService: PASS (36 assertions)\n";
