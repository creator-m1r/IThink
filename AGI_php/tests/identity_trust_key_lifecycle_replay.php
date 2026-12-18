<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\IdentityTrustKeyLifecycleReplay;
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
$passed = 0;
$failed = 0;

function checkLifecycle(string $name, bool $condition): void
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

function lifecycleKey(string $id, string $publicKey): array
{
    return [
        'key_id' => $id,
        'algorithm' => 'Ed25519',
        'public_key_base64' => base64_encode($publicKey),
        'public_key_sha256' => hash('sha256', $publicKey),
        'purpose' => IdentityTrustRegistrySnapshotCodec::PURPOSE_IDENTITY_CHECKPOINT_SIGNING,
        'introduced_in_sequence' => 0,
    ];
}

function lifecycleEvent(
    string $id,
    string $keyId,
    string $type,
    string $effectiveAt,
    string $recordedAt,
    ?string $supersedes = null,
    ?array $eventData = null,
    array $evidence = []
): array {
    $event = [
        'event_id' => $id,
        'key_id' => $keyId,
        'event_type' => $type,
        'effective_at' => $effectiveAt,
        'recorded_at' => $recordedAt,
        'reason_code' => 'TEST_GOVERNANCE_EVENT',
        'evidence_refs' => $evidence,
        'supersedes_event_id' => $supersedes,
        'introduced_in_sequence' => 0,
    ];
    if ($eventData !== null) {
        $event['event_data'] = $eventData;
    }
    return $event;
}

function lifecycleChain(array $keys, array $events, IdentityTrustRegistrySnapshotCodec $codec): array
{
    $rootPair = sodium_crypto_sign_keypair();
    $rootSecret = sodium_crypto_sign_secretkey($rootPair);
    $rootPublic = sodium_crypto_sign_publickey($rootPair);
    $unsigned = [
        'registry_format_version' => 1,
        'registry_id' => 'ithink-lifecycle-test',
        'sequence' => 0,
        'previous_snapshot_sha256' => null,
        'created_at' => '2026-12-18T18:00:00Z',
        'policy_id' => 'lifecycle-policy-v1',
        'keys' => $keys,
        'events' => $events,
    ];
    $sealed = $codec->sealPayload($unsigned);
    if (($sealed['status'] ?? null) !== 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID') {
        throw new RuntimeException('Invalid lifecycle fixture: ' . json_encode($sealed));
    }
    $payload = $sealed['payload'];
    $signature = sodium_crypto_sign_detached($codec->canonicalJson($payload), $rootSecret);
    $anchors = [
        'lifecycle-root' => [
            'key_id' => 'lifecycle-root',
            'algorithm' => 'Ed25519',
            'status' => 'ACTIVE',
            'public_key_base64' => base64_encode($rootPublic),
            'public_key_sha256' => hash('sha256', $rootPublic),
        ],
    ];
    return [
        'snapshots' => [[
            'payload' => $payload,
            'envelope' => [
                'signature_format_version' => 1,
                'algorithm' => 'Ed25519',
                'root_key_id' => 'lifecycle-root',
                'signature_base64' => base64_encode($signature),
            ],
        ]],
        'anchors' => $anchors,
    ];
}

function lifecycleChainWithSecondSequence(
    array $key,
    array $registration,
    array $activation,
    IdentityTrustRegistrySnapshotCodec $codec
): array {
    $rootPair = sodium_crypto_sign_keypair();
    $rootSecret = sodium_crypto_sign_secretkey($rootPair);
    $rootPublic = sodium_crypto_sign_publickey($rootPair);
    $anchors = [
        'lifecycle-root' => [
            'key_id' => 'lifecycle-root',
            'algorithm' => 'Ed25519',
            'status' => 'ACTIVE',
            'public_key_base64' => base64_encode($rootPublic),
            'public_key_sha256' => hash('sha256', $rootPublic),
        ],
    ];
    $genesisUnsigned = [
        'registry_format_version' => 1,
        'registry_id' => 'ithink-lifecycle-sequence-test',
        'sequence' => 0,
        'previous_snapshot_sha256' => null,
        'created_at' => '2026-12-18T18:00:00Z',
        'policy_id' => 'lifecycle-policy-v1',
        'keys' => [$key],
        'events' => [$registration],
    ];
    $seal = static function (array $unsigned) use ($codec, $rootSecret): array {
        $result = $codec->sealPayload($unsigned);
        if (($result['status'] ?? null) !== 'IDENTITY_TRUST_REGISTRY_PAYLOAD_VALID') {
            throw new RuntimeException('Invalid multi-sequence lifecycle fixture: ' . json_encode($result));
        }
        $payload = $result['payload'];
        return [
            'payload' => $payload,
            'envelope' => [
                'signature_format_version' => 1,
                'algorithm' => 'Ed25519',
                'root_key_id' => 'lifecycle-root',
                'signature_base64' => base64_encode(sodium_crypto_sign_detached($codec->canonicalJson($payload), $rootSecret)),
            ],
        ];
    };
    $genesis = $seal($genesisUnsigned);
    $activation['introduced_in_sequence'] = 1;
    $nextUnsigned = $genesisUnsigned;
    $nextUnsigned['sequence'] = 1;
    $nextUnsigned['previous_snapshot_sha256'] = $genesis['payload']['registry_payload_sha256'];
    $nextUnsigned['events'][] = $activation;
    $snapshot1 = $seal($nextUnsigned);
    return ['snapshots' => [$genesis, $snapshot1], 'anchors' => $anchors];
}

$pairA = sodium_crypto_sign_keypair();
$pubA = sodium_crypto_sign_publickey($pairA);
$pairB = sodium_crypto_sign_keypair();
$pubB = sodium_crypto_sign_publickey($pairB);
$keyA = lifecycleKey('key-a', $pubA);
$keyB = lifecycleKey('key-b', $pubB);

$registerA = lifecycleEvent('a-register', 'key-a', 'KEY_REGISTERED', '2026-12-18T18:00:00Z', '2026-12-18T18:00:00Z');
$activateA = lifecycleEvent('a-activate', 'key-a', 'KEY_ACTIVATED', '2026-12-18T18:01:00Z', '2026-12-18T18:01:00Z');

$run = static function (array $keys, array $events) use ($codec, $replay): array {
    $chain = lifecycleChain($keys, $events, $codec);
    return $replay->replay($chain['snapshots'], $chain['anchors']);
};

$registered = $run([$keyA], [$registerA]);
checkLifecycle('registration-only key remains REGISTERED',
    ($registered['keys']['key-a']['operational_state'] ?? null) === 'REGISTERED');

$active = $run([$keyA], [$registerA, $activateA]);
checkLifecycle('valid registration and activation produce ACTIVE',
    ($active['keys']['key-a']['operational_state'] ?? null) === 'ACTIVE');

$activationBeforeRegistration = $run([$keyA], [$activateA, $registerA]);
checkLifecycle('activation before registration rejected',
    ($activationBeforeRegistration['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-003');

$duplicateRegistration = $run([$keyA], [$registerA, lifecycleEvent('a-register-duplicate', 'key-a', 'KEY_REGISTERED', '2026-12-18T18:00:30Z', '2026-12-18T18:00:30Z')]);
checkLifecycle('duplicate registration rejected',
    ($duplicateRegistration['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-004');

$suspend = lifecycleEvent('a-suspend', 'key-a', 'KEY_SUSPENDED', '2026-12-18T18:02:00Z', '2026-12-18T18:02:00Z');
$suspended = $run([$keyA], [$registerA, $activateA, $suspend]);
checkLifecycle('ACTIVE key can be suspended',
    ($suspended['keys']['key-a']['operational_state'] ?? null) === 'SUSPENDED');

$suspendFromRegistered = $run([$keyA], [$registerA, $suspend]);
checkLifecycle('REGISTERED key cannot be suspended',
    ($suspendFromRegistered['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-005');

$reactivate = lifecycleEvent('a-reactivate', 'key-a', 'KEY_REACTIVATED', '2026-12-18T18:03:00Z', '2026-12-18T18:03:00Z', 'a-suspend');
$reactivated = $run([$keyA], [$registerA, $activateA, $suspend, $reactivate]);
checkLifecycle('reactivation closes exact suspension and restores ACTIVE',
    ($reactivated['keys']['key-a']['operational_state'] ?? null) === 'ACTIVE');

$wrongReactivate = lifecycleEvent('a-reactivate-wrong', 'key-a', 'KEY_REACTIVATED', '2026-12-18T18:03:00Z', '2026-12-18T18:03:00Z', 'a-register');
$wrongReactivateResult = $run([$keyA], [$registerA, $activateA, $suspend, $wrongReactivate]);
checkLifecycle('reactivation with wrong supersession rejected',
    ($wrongReactivateResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-008');

$revoke = lifecycleEvent('a-revoke', 'key-a', 'KEY_REVOKED', '2026-12-18T18:04:00Z', '2026-12-18T18:04:00Z');
$revoked = $run([$keyA], [$registerA, $activateA, $revoke]);
checkLifecycle('ACTIVE key can be revoked terminally',
    ($revoked['keys']['key-a']['operational_state'] ?? null) === 'REVOKED');

$afterRevoke = lifecycleEvent('a-after-revoke', 'key-a', 'KEY_ACTIVATED', '2026-12-18T18:05:00Z', '2026-12-18T18:05:00Z');
$terminal = $run([$keyA], [$registerA, $activateA, $revoke, $afterRevoke]);
checkLifecycle('terminal REVOKED state rejects later operational transition',
    ($terminal['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-010');

$expire = lifecycleEvent('a-expire', 'key-a', 'KEY_EXPIRED', '2026-12-18T18:04:00Z', '2026-12-18T18:04:00Z');
$expired = $run([$keyA], [$registerA, $activateA, $expire]);
checkLifecycle('ACTIVE key can expire terminally',
    ($expired['keys']['key-a']['operational_state'] ?? null) === 'EXPIRED');

$expireRegistered = $run([$keyA], [$registerA, lifecycleEvent('a-expire-invalid', 'key-a', 'KEY_EXPIRED', '2026-12-18T18:01:00Z', '2026-12-18T18:01:00Z')]);
checkLifecycle('REGISTERED key cannot expire before activation',
    ($expireRegistered['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-005');

$recordedRegression = $run([$keyA], [
    $registerA,
    lifecycleEvent('a-activate-late', 'key-a', 'KEY_ACTIVATED', '2026-12-18T18:02:00Z', '2026-12-18T18:02:00Z'),
    lifecycleEvent('a-suspend-recorded-early', 'key-a', 'KEY_SUSPENDED', '2026-12-18T18:03:00Z', '2026-12-18T18:01:30Z'),
]);
checkLifecycle('recorded_at regression rejected',
    ($recordedRegression['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-006');

$effectiveRegression = $run([$keyA], [
    $registerA,
    $activateA,
    lifecycleEvent('a-suspend-backdated', 'key-a', 'KEY_SUSPENDED', '2026-12-18T18:00:30Z', '2026-12-18T18:02:00Z'),
]);
checkLifecycle('ordinary effective_at regression rejected',
    ($effectiveRegression['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-007');

$timezoneEquivalent = $run([$keyA], [
    lifecycleEvent('a-register-offset', 'key-a', 'KEY_REGISTERED', '2026-12-18T18:00:00Z', '2026-12-18T18:00:00Z'),
    lifecycleEvent('a-activate-offset', 'key-a', 'KEY_ACTIVATED', '2026-12-18T19:01:00+01:00', '2026-12-18T19:01:00+01:00'),
]);
checkLifecycle('timestamps with different offsets compare as instants',
    ($timezoneEquivalent['keys']['key-a']['operational_state'] ?? null) === 'ACTIVE');

$knownCompromiseData = [
    'compromise_classification' => 'CONFIRMED',
    'boundary_status' => 'KNOWN',
    'earliest_known_compromise_at' => '2026-12-18T18:02:00Z',
    'latest_known_compromise_at' => null,
    'retroactivity_policy' => 'REJECT_FROM_EARLIEST_BOUNDARY',
    'evidence_status' => 'VERIFIED',
    'reviewer_id' => 'reviewer-001',
];
$knownCompromise = lifecycleEvent('a-compromise-known', 'key-a', 'KEY_COMPROMISE_DECLARED', '2026-12-18T18:03:00Z', '2026-12-18T18:03:00Z', null, $knownCompromiseData, ['incident:known-001']);
$knownResult = $run([$keyA], [$registerA, $activateA, $knownCompromise]);
checkLifecycle('verified confirmed compromise with known boundary replays',
    ($knownResult['status'] ?? null) === 'IDENTITY_TRUST_LIFECYCLE_REPLAY_VERIFIED'
    && ($knownResult['keys']['key-a']['operational_state'] ?? null) === 'ACTIVE');

$unknownCompromiseData = [
    'compromise_classification' => 'SUSPECTED',
    'boundary_status' => 'UNKNOWN',
    'earliest_known_compromise_at' => null,
    'latest_known_compromise_at' => null,
    'retroactivity_policy' => 'INDETERMINATE_ALL_UNPROVEN_HISTORY',
    'evidence_status' => 'UNVERIFIED',
    'reviewer_id' => 'reviewer-002',
];
$unknownCompromise = lifecycleEvent('a-compromise-unknown', 'key-a', 'KEY_COMPROMISE_DECLARED', '2026-12-18T18:03:00Z', '2026-12-18T18:03:00Z', null, $unknownCompromiseData, ['incident:unknown-002']);
$unknownResult = $run([$keyA], [$registerA, $activateA, $unknownCompromise]);
checkLifecycle('unknown compromise boundary remains explicitly indeterminate',
    ($unknownResult['status'] ?? null) === 'IDENTITY_TRUST_LIFECYCLE_REPLAY_INDETERMINATE'
    && array_key_exists('earliest_known_compromise_at', $unknownResult['keys']['key-a']['compromise_history'][0]['event_data'])
    && $unknownResult['keys']['key-a']['compromise_history'][0]['event_data']['earliest_known_compromise_at'] === null);

$inventedUnknownBoundary = $unknownCompromiseData;
$inventedUnknownBoundary['earliest_known_compromise_at'] = '2026-12-18T18:00:00Z';
$inventedResult = $run([$keyA], [$registerA, $activateA,
    lifecycleEvent('a-compromise-invented', 'key-a', 'KEY_COMPROMISE_DECLARED', '2026-12-18T18:03:00Z', '2026-12-18T18:03:00Z', null, $inventedUnknownBoundary, ['incident:unknown-003'])]);
checkLifecycle('UNKNOWN boundary cannot carry an invented timestamp',
    ($inventedResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-014');

$secondUnknown = lifecycleEvent('a-compromise-duplicate', 'key-a', 'KEY_COMPROMISE_DECLARED', '2026-12-18T18:04:00Z', '2026-12-18T18:04:00Z', null, $unknownCompromiseData, ['incident:unknown-004']);
$duplicateCompromise = $run([$keyA], [$registerA, $activateA, $unknownCompromise, $secondUnknown]);
checkLifecycle('second unresolved compromise declaration requires explicit supersession',
    ($duplicateCompromise['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-015');

$clearance = lifecycleEvent('a-compromise-clear', 'key-a', 'KEY_COMPROMISE_CLEARED', '2026-12-18T18:04:00Z', '2026-12-18T18:04:00Z', 'a-compromise-unknown', ['clearance_basis' => 'Independent investigation closed'], ['incident:clearance-005']);
$cleared = $run([$keyA], [$registerA, $activateA, $unknownCompromise, $clearance]);
checkLifecycle('compromise clearance closes overlay without changing ACTIVE operational state',
    ($cleared['keys']['key-a']['operational_state'] ?? null) === 'ACTIVE'
    && array_key_exists('unresolved_compromise_event_id', $cleared['keys']['key-a'])
    && $cleared['keys']['key-a']['unresolved_compromise_event_id'] === null);

$wrongClearance = lifecycleEvent('a-compromise-clear-wrong', 'key-a', 'KEY_COMPROMISE_CLEARED', '2026-12-18T18:04:00Z', '2026-12-18T18:04:00Z', 'a-register', ['clearance_basis' => 'Incorrect reference'], ['incident:clearance-006']);
$wrongClearanceResult = $run([$keyA], [$registerA, $activateA, $unknownCompromise, $wrongClearance]);
checkLifecycle('compromise clearance must reference exact unresolved declaration',
    ($wrongClearanceResult['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-016');

$registerB = lifecycleEvent('b-register', 'key-b', 'KEY_REGISTERED', '2026-12-18T18:01:00Z', '2026-12-18T18:01:00Z');
$activateB = lifecycleEvent('b-activate', 'key-b', 'KEY_ACTIVATED', '2026-12-18T18:02:00Z', '2026-12-18T18:02:00Z');
$replaceA = lifecycleEvent('a-replace', 'key-a', 'KEY_REPLACED', '2026-12-18T18:03:00Z', '2026-12-18T18:03:00Z', null, [
    'replacement_key_id' => 'key-b',
    'replacement_reason' => 'KEY_ROTATION',
]);
$replaced = $run([$keyA, $keyB], [$registerA, $activateA, $registerB, $activateB, $replaceA]);
checkLifecycle('replacement requires and records separately registered replacement key',
    ($replaced['keys']['key-a']['operational_state'] ?? null) === 'REPLACED'
    && ($replaced['keys']['key-a']['replacement_key_id'] ?? null) === 'key-b');

$replaceBeforeRegistration = $run([$keyA, $keyB], [$registerA, $activateA,
    lifecycleEvent('a-replace-too-early', 'key-a', 'KEY_REPLACED', '2026-12-18T18:03:00Z', '2026-12-18T18:03:00Z', null, [
        'replacement_key_id' => 'key-b',
        'replacement_reason' => 'KEY_ROTATION',
    ]),
    $registerB,
]);
checkLifecycle('replacement before replacement-key registration rejected',
    ($replaceBeforeRegistration['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-012');

$missingRegistration = $run([$keyA], []);
checkLifecycle('key record without registration event rejected',
    ($missingRegistration['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-003');

$forwardSupersession = $run([$keyA], [
    $registerA,
    $activateA,
    lifecycleEvent('a-reactivate-forward', 'key-a', 'KEY_REACTIVATED', '2026-12-18T18:04:00Z', '2026-12-18T18:04:00Z', 'a-suspend-forward'),
    lifecycleEvent('a-suspend-forward', 'key-a', 'KEY_SUSPENDED', '2026-12-18T18:03:00Z', '2026-12-18T18:03:00Z'),
]);
checkLifecycle('forward supersession reference rejected',
    ($forwardSupersession['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-008');

$crossKeySupersession = $run([$keyA, $keyB], [
    $registerA,
    $activateA,
    $registerB,
    lifecycleEvent('b-activate', 'key-b', 'KEY_ACTIVATED', '2026-12-18T18:02:00Z', '2026-12-18T18:02:00Z'),
    lifecycleEvent('b-suspend', 'key-b', 'KEY_SUSPENDED', '2026-12-18T18:03:00Z', '2026-12-18T18:03:00Z'),
    lifecycleEvent('a-suspend', 'key-a', 'KEY_SUSPENDED', '2026-12-18T18:04:00Z', '2026-12-18T18:04:00Z', 'b-suspend'),
]);
checkLifecycle('cross-key supersession reference rejected',
    ($crossKeySupersession['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-009');

$stableChain = lifecycleChain([$keyA], [$registerA, $activateA, $suspend, $reactivate], $codec);
$beforeReplay = $stableChain;
$firstReplay = $replay->replay($stableChain['snapshots'], $stableChain['anchors']);
$secondReplay = $replay->replay($stableChain['snapshots'], $stableChain['anchors']);
checkLifecycle('repeated replay produces identical deterministic report',
    $firstReplay === $secondReplay);
checkLifecycle('replay does not mutate signed snapshots or anchor configuration',
    $stableChain === $beforeReplay);
checkLifecycle('transition report preserves source event order and exact prior states',
    ($firstReplay['keys']['key-a']['operational_transitions'][1]['prior_state'] ?? null) === 'REGISTERED'
    && ($firstReplay['keys']['key-a']['operational_transitions'][2]['prior_state'] ?? null) === 'ACTIVE'
    && ($firstReplay['keys']['key-a']['operational_transitions'][3]['prior_state'] ?? null) === 'SUSPENDED');

$sequenceChain = lifecycleChainWithSecondSequence($keyA, $registerA, $activateA, $codec);
$sequenceZeroState = $replay->stateAt(
    $sequenceChain['snapshots'], $sequenceChain['anchors'], 'key-a',
    '2026-12-18T18:02:00Z', 0
);
$sequenceOneState = $replay->stateAt(
    $sequenceChain['snapshots'], $sequenceChain['anchors'], 'key-a',
    '2026-12-18T18:02:00Z', 1
);
checkLifecycle('registry sequence zero excludes an activation first published in sequence one',
    ($sequenceZeroState['operational_state'] ?? null) === 'REGISTERED'
    && ($sequenceZeroState['selected_snapshot_sequence'] ?? null) === 0);
checkLifecycle('registry sequence one includes the later-known activation for the same claimed time',
    ($sequenceOneState['operational_state'] ?? null) === 'ACTIVE'
    && ($sequenceOneState['selected_snapshot_sequence'] ?? null) === 1
    && ($sequenceOneState['operational_source_event_ids'][0] ?? null) === 'a-activate');

$stateBeforeRegistration = $replay->stateAt(
    $stableChain['snapshots'], $stableChain['anchors'], 'key-a',
    '2026-12-18T17:59:00Z', 0
);
checkLifecycle('historical query reconstructs UNREGISTERED before registration',
    ($stateBeforeRegistration['operational_state'] ?? null) === 'UNREGISTERED'
    && ($stateBeforeRegistration['selected_snapshot_sequence'] ?? null) === 0);

$stateRegistered = $replay->stateAt(
    $stableChain['snapshots'], $stableChain['anchors'], 'key-a',
    '2026-12-18T18:00:30Z', 0
);
checkLifecycle('historical query reconstructs REGISTERED before activation',
    ($stateRegistered['operational_state'] ?? null) === 'REGISTERED'
    && ($stateRegistered['operational_source_event_ids'][0] ?? null) === 'a-register');

$stateActive = $replay->stateAt(
    $stableChain['snapshots'], $stableChain['anchors'], 'key-a',
    '2026-12-18T18:01:30Z', 0
);
checkLifecycle('historical query reconstructs ACTIVE after activation',
    ($stateActive['operational_state'] ?? null) === 'ACTIVE'
    && ($stateActive['operational_source_event_ids'][0] ?? null) === 'a-activate');

$stateSuspended = $replay->stateAt(
    $stableChain['snapshots'], $stableChain['anchors'], 'key-a',
    '2026-12-18T18:02:30Z', 0
);
checkLifecycle('historical query reconstructs SUSPENDED within its half-open interval',
    ($stateSuspended['operational_state'] ?? null) === 'SUSPENDED'
    && ($stateSuspended['operational_interval']['end_effective_at'] ?? null) === '2026-12-18T18:03:00Z');

$stateReactivated = $replay->stateAt(
    $stableChain['snapshots'], $stableChain['anchors'], 'key-a',
    '2026-12-18T18:03:00Z', 0
);
checkLifecycle('historical query uses half-open interval boundary for reactivation',
    ($stateReactivated['operational_state'] ?? null) === 'ACTIVE'
    && ($stateReactivated['operational_source_event_ids'][0] ?? null) === 'a-reactivate');

$stateOffset = $replay->stateAt(
    $stableChain['snapshots'], $stableChain['anchors'], 'key-a',
    '2026-12-18T19:03:00+01:00', 0
);
checkLifecycle('historical query compares timezone offsets as the same instant',
    ($stateOffset['operational_state'] ?? null) === 'ACTIVE');

$invalidHistoricalTime = $replay->stateAt(
    $stableChain['snapshots'], $stableChain['anchors'], 'key-a',
    '2026-02-30T12:00:00Z', 0
);
checkLifecycle('historical query rejects impossible calendar dates',
    ($invalidHistoricalTime['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-017');

$unknownHistoricalSequence = $replay->stateAt(
    $stableChain['snapshots'], $stableChain['anchors'], 'key-a',
    '2026-12-18T18:02:00Z', 999
);
checkLifecycle('historical query rejects a sequence absent from authenticated chain',
    ($unknownHistoricalSequence['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-020');

$unknownHistoricalKey = $replay->stateAt(
    $stableChain['snapshots'], $stableChain['anchors'], 'unknown-key',
    '2026-12-18T18:02:00Z', 0
);
checkLifecycle('historical query rejects key absent from selected snapshot',
    ($unknownHistoricalKey['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-002');

$compromiseChain = lifecycleChain([$keyA], [$registerA, $activateA, $knownCompromise], $codec);
$knownCompromiseAt = $replay->stateAt(
    $compromiseChain['snapshots'], $compromiseChain['anchors'], 'key-a',
    '2026-12-18T18:03:30Z', 0
);
checkLifecycle('historical query applies a known compromise boundary without trusting publisher time',
    ($knownCompromiseAt['compromise_assessment'] ?? null) === 'COMPROMISE_APPLIES_FROM_KNOWN_BOUNDARY'
    && ($knownCompromiseAt['claimed_time_is_trusted'] ?? true) === false
    && ($knownCompromiseAt['known_compromise_declaration_event_ids'][0] ?? null) === 'a-compromise-known');

$knownButNotYetEffective = $replay->stateAt(
    $compromiseChain['snapshots'], $compromiseChain['anchors'], 'key-a',
    '2026-12-18T18:02:30Z', 0
);
checkLifecycle('compromise declaration may be known in registry before its claimed effective time',
    ($knownButNotYetEffective['known_compromise_declaration_event_ids'][0] ?? null) === 'a-compromise-known'
    && array_key_exists('unresolved_compromise_event_id_at_claimed_time', $knownButNotYetEffective)
    && $knownButNotYetEffective['unresolved_compromise_event_id_at_claimed_time'] === null
    && ($knownButNotYetEffective['compromise_assessment'] ?? null) === 'NO_KNOWN_COMPROMISE_AT_CLAIMED_TIME');

$unknownCompromiseChain = lifecycleChain([$keyA], [$registerA, $activateA, $unknownCompromise], $codec);
$unknownCompromiseAt = $replay->stateAt(
    $unknownCompromiseChain['snapshots'], $unknownCompromiseChain['anchors'], 'key-a',
    '2026-12-18T18:03:30Z', 0
);
checkLifecycle('UNKNOWN compromise boundary remains indeterminate in historical query',
    ($unknownCompromiseAt['status'] ?? null) === 'IDENTITY_TRUST_KEY_STATE_AT_INDETERMINATE'
    && ($unknownCompromiseAt['compromise_assessment'] ?? null) === 'INDETERMINATE_ALL_UNPROVEN_HISTORY');

$clearanceChain = lifecycleChain([$keyA], [$registerA, $activateA, $unknownCompromise, $clearance], $codec);
$beforeClearanceAt = $replay->stateAt(
    $clearanceChain['snapshots'], $clearanceChain['anchors'], 'key-a',
    '2026-12-18T18:03:30Z', 0
);
$atClearanceBoundary = $replay->stateAt(
    $clearanceChain['snapshots'], $clearanceChain['anchors'], 'key-a',
    '2026-12-18T18:04:00Z', 0
);
checkLifecycle('historical compromise overlay remains unresolved before clearance effective boundary',
    ($beforeClearanceAt['unresolved_compromise_event_id_at_claimed_time'] ?? null) === 'a-compromise-unknown'
    && ($beforeClearanceAt['compromise_assessment'] ?? null) === 'INDETERMINATE_ALL_UNPROVEN_HISTORY');
checkLifecycle('exact clearance boundary closes the historical unresolved overlay',
    array_key_exists('unresolved_compromise_event_id_at_claimed_time', $atClearanceBoundary)
    && $atClearanceBoundary['unresolved_compromise_event_id_at_claimed_time'] === null
    && ($atClearanceBoundary['compromise_assessment'] ?? null) === 'NO_KNOWN_COMPROMISE_AT_CLAIMED_TIME'
    && in_array('a-compromise-clear', $atClearanceBoundary['compromise_history_event_ids_at_claimed_time'] ?? [], true));

$boundedCompromiseData = [
    'compromise_classification' => 'CONFIRMED',
    'boundary_status' => 'BOUNDED',
    'earliest_known_compromise_at' => '2026-12-18T18:02:00Z',
    'latest_known_compromise_at' => '2026-12-18T18:04:00Z',
    'retroactivity_policy' => 'INDETERMINATE_WITHIN_BOUND',
    'evidence_status' => 'VERIFIED',
    'reviewer_id' => 'reviewer-bounded',
];
$boundedCompromise = lifecycleEvent(
    'a-compromise-bounded', 'key-a', 'KEY_COMPROMISE_DECLARED',
    '2026-12-18T18:03:00Z', '2026-12-18T18:03:00Z',
    null, $boundedCompromiseData, ['incident:bounded-007']
);
$boundedChain = lifecycleChain([$keyA], [$registerA, $activateA, $boundedCompromise], $codec);
$boundedInside = $replay->stateAt(
    $boundedChain['snapshots'], $boundedChain['anchors'], 'key-a',
    '2026-12-18T18:03:00Z', 0
);
$boundedAtUpper = $replay->stateAt(
    $boundedChain['snapshots'], $boundedChain['anchors'], 'key-a',
    '2026-12-18T18:04:00Z', 0
);
checkLifecycle('bounded compromise inside uncertainty interval remains indeterminate',
    ($boundedInside['compromise_assessment'] ?? null) === 'INDETERMINATE_WITHIN_COMPROMISE_BOUNDARY');
checkLifecycle('bounded compromise applies at the inclusive latest possible boundary',
    ($boundedAtUpper['compromise_assessment'] ?? null) === 'COMPROMISE_APPLIES_AFTER_LATEST_BOUNDARY');

$queryInputBefore = $sequenceChain;
$queryOne = $replay->stateAt(
    $sequenceChain['snapshots'], $sequenceChain['anchors'], 'key-a',
    '2026-12-18T18:02:00Z', 1
);
$queryTwo = $replay->stateAt(
    $sequenceChain['snapshots'], $sequenceChain['anchors'], 'key-a',
    '2026-12-18T18:02:00Z', 1
);
checkLifecycle('repeated historical queries produce identical reports',
    $queryOne === $queryTwo);
checkLifecycle('historical query does not mutate signed snapshots or root anchors',
    $sequenceChain === $queryInputBefore);

$unsupportedPolicy = $replay->replay([], [], '2.0.0');
checkLifecycle('unsupported lifecycle policy version rejected',
    ($unsupportedPolicy['diagnostics'][0]['diagnostic_code'] ?? null) === 'IDV-LC-018');

echo "\n=== IdentityTrustKeyLifecycleReplay: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
