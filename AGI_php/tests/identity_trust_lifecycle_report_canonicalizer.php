<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\IdentityTrustKeyLifecycleReplay;
use IThink\AgiPhp\Identity\IdentityTrustLifecycleReportCanonicalizer;
use IThink\AgiPhp\Identity\IdentityTrustRegistryRootSignatureVerifier;
use IThink\AgiPhp\Identity\IdentityTrustRegistrySnapshotChainValidator;
use IThink\AgiPhp\Identity\IdentityTrustRegistrySnapshotCodec;

if (!function_exists('sodium_crypto_sign_keypair')) {
    fwrite(STDERR, "FAIL ext-sodium is required; skipping is prohibited.\n");
    exit(1);
}

$codec = new IdentityTrustRegistrySnapshotCodec();
$replay = new IdentityTrustKeyLifecycleReplay(
    new IdentityTrustRegistrySnapshotChainValidator(
        $codec,
        new IdentityTrustRegistryRootSignatureVerifier($codec)
    )
);
$canonicalizer = new IdentityTrustLifecycleReportCanonicalizer($codec);
$passed = 0;
$failed = 0;

function checkLifecycleReport(string $name, bool $condition): void
{
    global $passed, $failed;
    if ($condition) {
        echo "PASS {$name}\n";
        $passed++;
    } else {
        echo "FAIL {$name}\n";
        $failed++;
    }
}

$rootPair = sodium_crypto_sign_keypair();
$rootSecret = sodium_crypto_sign_secretkey($rootPair);
$rootPublic = sodium_crypto_sign_publickey($rootPair);
$checkpointPair = sodium_crypto_sign_keypair();
$checkpointPublic = sodium_crypto_sign_publickey($checkpointPair);
$key = [
    'key_id' => 'report-key-a',
    'algorithm' => 'Ed25519',
    'public_key_base64' => base64_encode($checkpointPublic),
    'public_key_sha256' => hash('sha256', $checkpointPublic),
    'purpose' => IdentityTrustRegistrySnapshotCodec::PURPOSE_IDENTITY_CHECKPOINT_SIGNING,
    'introduced_in_sequence' => 0,
];
$event = [
    'event_id' => 'report-key-a-register',
    'key_id' => 'report-key-a',
    'event_type' => 'KEY_REGISTERED',
    'effective_at' => '2026-12-18T18:00:00Z',
    'recorded_at' => '2026-12-18T18:00:00Z',
    'reason_code' => 'INITIAL_REGISTRATION',
    'evidence_refs' => ['operator-record:report-canonicalizer'],
    'supersedes_event_id' => null,
    'introduced_in_sequence' => 0,
];
$activationEvent = [
    'event_id' => 'report-key-a-activate',
    'key_id' => 'report-key-a',
    'event_type' => 'KEY_ACTIVATED',
    'effective_at' => '2026-12-18T18:01:00Z',
    'recorded_at' => '2026-12-18T18:01:00Z',
    'reason_code' => 'INITIAL_ACTIVATION',
    'evidence_refs' => ['operator-record:report-canonicalizer-activation'],
    'supersedes_event_id' => null,
    'introduced_in_sequence' => 0,
];
$unsigned = [
    'registry_format_version' => 1,
    'registry_id' => 'ithink-report-canonicalizer-test',
    'sequence' => 0,
    'previous_snapshot_sha256' => null,
    'created_at' => '2026-12-18T18:00:00Z',
    'policy_id' => 'report-policy-v1',
    'keys' => [$key],
    'events' => [$event, $activationEvent],
];
$sealedPayload = $codec->sealPayload($unsigned);
if (($sealedPayload['status'] ?? null) !== 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID') {
    throw new RuntimeException('Invalid report canonicalizer fixture: ' . json_encode($sealedPayload));
}
$payload = $sealedPayload['payload'];
$signature = sodium_crypto_sign_detached($codec->canonicalJson($payload), $rootSecret);
$snapshots = [[
    'payload' => $payload,
    'envelope' => [
        'signature_format_version' => 1,
        'algorithm' => 'Ed25519',
        'root_key_id' => 'report-root',
        'signature_base64' => base64_encode($signature),
    ],
]];
$anchors = [
    'report-root' => [
        'key_id' => 'report-root',
        'algorithm' => 'Ed25519',
        'status' => 'ACTIVE',
        'public_key_base64' => base64_encode($rootPublic),
        'public_key_sha256' => hash('sha256', $rootPublic),
    ],
];

$replayReport = $replay->replay($snapshots, $anchors);
$queryReport = $replay->stateAt(
    $snapshots, $anchors, 'report-key-a', '2026-12-18T18:00:30Z', 0
);
checkLifecycleReport('replay fixture is authenticated and lifecycle-valid',
    ($replayReport['status'] ?? null) === 'IDENTITY_TRUST_LIFECYCLE_REPLAY_VERIFIED');
checkLifecycleReport('historical query fixture is authenticated and resolved',
    ($queryReport['status'] ?? null) === 'IDENTITY_TRUST_KEY_STATE_AT_RESOLVED');

$replayBefore = $replayReport;
$sealedReplay = $canonicalizer->seal($replayReport);
checkLifecycleReport('valid lifecycle replay report sealed',
    ($sealedReplay['status'] ?? null) === 'IDENTITY_TRUST_LIFECYCLE_REPORT_SEALED'
    && preg_match('/^[a-f0-9]{64}$/D', $sealedReplay['report_sha256'] ?? '') === 1);
checkLifecycleReport('sealing does not mutate original replay report',
    $replayReport === $replayBefore);

$verifiedReplay = $canonicalizer->verify($sealedReplay['sealed_report'] ?? []);
checkLifecycleReport('sealed replay report digest verifies',
    ($verifiedReplay['status'] ?? null) === 'IDENTITY_TRUST_LIFECYCLE_REPORT_DIGEST_VERIFIED'
    && ($verifiedReplay['canonical_payload_integrity_verified'] ?? false) === true);

$sealedQuery = $canonicalizer->seal($queryReport);
$verifiedQuery = $canonicalizer->verify($sealedQuery['sealed_report'] ?? []);
checkLifecycleReport('historical query report sealed and verified',
    ($sealedQuery['report_kind'] ?? null) === 'HISTORICAL_KEY_STATE_QUERY'
    && ($verifiedQuery['status'] ?? null) === 'IDENTITY_TRUST_LIFECYCLE_REPORT_DIGEST_VERIFIED');

$sealedReplayAgain = $canonicalizer->seal($replayReport);
checkLifecycleReport('repeated sealing yields identical canonical digest',
    ($sealedReplayAgain['report_sha256'] ?? null) === ($sealedReplay['report_sha256'] ?? null));

$reorderedReplay = array_reverse($replayReport, true);
$sealedReorderedReplay = $canonicalizer->seal($reorderedReplay);
checkLifecycleReport('associative object key order does not change canonical digest',
    ($sealedReorderedReplay['report_sha256'] ?? null) === ($sealedReplay['report_sha256'] ?? null));

$tamperedState = $sealedReplay['sealed_report'];
$tamperedState['keys']['report-key-a']['operational_state'] = 'REVOKED';
$tamperedStateResult = $canonicalizer->verify($tamperedState);
checkLifecycleReport('operational state tampering is detected',
    ($tamperedStateResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-003');

$tamperedDigest = $sealedReplay['sealed_report'];
$tamperedDigest['report_sha256'] = str_repeat('0', 64);
$tamperedDigestResult = $canonicalizer->verify($tamperedDigest);
checkLifecycleReport('digest substitution is detected',
    ($tamperedDigestResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-003');

$tamperedCompromiseHistory = $sealedReplay['sealed_report'];
$tamperedCompromiseHistory['keys']['report-key-a']['compromise_history'][] = [
    'event_id' => 'fabricated-compromise-event',
    'event_type' => 'KEY_COMPROMISE_DECLARED',
];
$tamperedCompromiseResult = $canonicalizer->verify($tamperedCompromiseHistory);
checkLifecycleReport('compromise history tampering is detected',
    ($tamperedCompromiseResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-003');

$reorderedTransitions = $sealedReplay['sealed_report'];
$reorderedTransitions['keys']['report-key-a']['operational_transitions'] = array_reverse(
    $reorderedTransitions['keys']['report-key-a']['operational_transitions']
);
$reorderedTransitionsResult = $canonicalizer->verify($reorderedTransitions);
checkLifecycleReport('list order is preserved and reordering is detected',
    ($reorderedTransitionsResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-003');

$malformedDigest = $sealedReplay['sealed_report'];
$malformedDigest['report_sha256'] = 'not-a-digest';
$malformedDigestResult = $canonicalizer->verify($malformedDigest);
checkLifecycleReport('malformed digest rejected',
    ($malformedDigestResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-001');

$unsupportedVersion = $sealedReplay['sealed_report'];
$unsupportedVersion['report_format_version'] = 2;
$unsupportedVersionResult = $canonicalizer->verify($unsupportedVersion);
checkLifecycleReport('unsupported report envelope version rejected',
    ($unsupportedVersionResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-001');

$wrongKind = $sealedReplay['sealed_report'];
$wrongKind['report_kind'] = 'HISTORICAL_KEY_STATE_QUERY';
$wrongKindResult = $canonicalizer->verify($wrongKind);
checkLifecycleReport('report kind mismatch rejected',
    ($wrongKindResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-002');

$incomplete = $canonicalizer->seal(['status' => 'IDENTITY_TRUST_LIFECYCLE_REPLAY_VERIFIED']);
checkLifecycleReport('incomplete replay report cannot be sealed',
    ($incomplete['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-002');

$forgedPositiveClaims = $sealedReplay['sealed_report'];
$forgedPositiveClaims['report_authenticity_verified'] = true;
unset($forgedPositiveClaims['report_sha256']);
$forgedPositiveClaims['report_sha256'] = hash('sha256', $codec->canonicalJson($forgedPositiveClaims));
$forgedPositiveClaimsResult = $canonicalizer->verify($forgedPositiveClaims);
checkLifecycleReport('positive authenticity claim rejected even with a recomputed payload digest',
    ($forgedPositiveClaimsResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-002');

$inputWithFalseTrustClaim = $replayReport;
$inputWithFalseTrustClaim['report_authenticity_verified'] = true;
$inputWithFalseTrustClaimResult = $canonicalizer->seal($inputWithFalseTrustClaim);
checkLifecycleReport('sealing refuses input that already claims report authenticity',
    ($inputWithFalseTrustClaimResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-002');

checkLifecycleReport('sealed payload carries explicit non-authenticity and non-retention markers',
    ($sealedReplay['sealed_report']['report_signature_status'] ?? null) === 'NOT_SIGNED'
    && ($sealedReplay['sealed_report']['report_authenticity_verified'] ?? true) === false
    && ($sealedReplay['sealed_report']['source_chain_reverified'] ?? true) === false
    && ($sealedReplay['sealed_report']['trusted_timestamp_verified'] ?? true) === false
    && ($sealedReplay['sealed_report']['independent_retention_verified'] ?? true) === false);

$forgedSourceValidation = $sealedReplay['sealed_report'];
$forgedSourceValidation['source_chain_reverified'] = true;
unset($forgedSourceValidation['report_sha256']);
$forgedSourceValidation['report_sha256'] = hash('sha256', $codec->canonicalJson($forgedSourceValidation));
$forgedSourceValidationResult = $canonicalizer->verify($forgedSourceValidation);
checkLifecycleReport('source-chain revalidation claim rejected even with recomputed digest',
    ($forgedSourceValidationResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-002');

$inputWithSourceValidationClaim = $replayReport;
$inputWithSourceValidationClaim['source_chain_reverified'] = true;
$inputWithSourceValidationClaimResult = $canonicalizer->seal($inputWithSourceValidationClaim);
checkLifecycleReport('sealing refuses a producer report claiming revalidation by this component',
    ($inputWithSourceValidationClaimResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-002');

$alreadySealed = $canonicalizer->seal($sealedReplay['sealed_report']);
checkLifecycleReport('already sealed report cannot be sealed a second time',
    ($alreadySealed['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-001');

$rejected = $canonicalizer->seal([
    'status' => 'IDENTITY_TRUST_LIFECYCLE_REPLAY_REJECTED',
    'diagnostics' => [],
]);
checkLifecycleReport('rejected replay report is not misrepresented as accepted audit result',
    ($rejected['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LR-002');

checkLifecycleReport('digest verification does not claim authenticity, trusted time, or retention',
    ($verifiedReplay['report_authenticity_verified'] ?? true) === false
    && ($verifiedReplay['trusted_timestamp_verified'] ?? true) === false
    && ($verifiedReplay['independent_retention_verified'] ?? true) === false);

checkLifecycleReport('sealed report contains no private-key material',
    !str_contains(json_encode($sealedReplay['sealed_report'], JSON_THROW_ON_ERROR), base64_encode($rootSecret))
    && !str_contains(json_encode($sealedReplay['sealed_report'], JSON_THROW_ON_ERROR), base64_encode(sodium_crypto_sign_secretkey($checkpointPair))));

checkLifecycleReport('seal output explicitly states signature is absent',
    ($sealedReplay['signature_status'] ?? null) === 'NOT_SIGNED');

echo "\n=== IdentityTrustLifecycleReportCanonicalizer: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
