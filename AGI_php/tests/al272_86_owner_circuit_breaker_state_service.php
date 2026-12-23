<?php
declare(strict_types=1);

require_once __DIR__ . '/al272_82_scientific_assessment_snapshot_catalog.php';

use IThink\AgiPhp\Analysis\OwnerCircuitBreakerStateService;

function al27286Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-86 TEST FAIL: ' . $message);
}

$breaker86 = new OwnerCircuitBreakerStateService($memory);
$policy86 = [
    'failure_threshold' => 3,
    'base_open_seconds' => 10,
    'max_open_seconds' => 40,
    'half_open_max_probes' => 2,
    'half_open_successes_to_close' => 2,
];
$t086 = '2026-12-22T00:00:00Z';

$initial86 = $breaker86->inspect('owner-alpha');
al27286Check($initial86['state'] === 'CLOSED', 'unseen owner begins CLOSED');
al27286Check($initial86['sequence'] === 0, 'unseen owner has no fabricated event');

$permit86 = $breaker86->authorize('owner-alpha', 'request-0', 'test-actor', $t086, $policy86);
al27286Check($permit86['status'] === 'PERMITTED_CLOSED', 'CLOSED state permits request');
al27286Check($permit86['latest_fallback'] === 'FORBIDDEN', 'authorization cannot substitute latest revision');
al27286Check($permit86['automatic_owner_reassignment'] === 'FORBIDDEN', 'owner failure does not reassign another owner');

$unauthorizedOutcomeRejected86 = false;
try {
    $breaker86->recordOutcome(
        'owner-unauthorized', 'never-authorized-request', true, null, 'test-actor',
        $t086, $policy86
    );
} catch (InvalidArgumentException $error) {
    $unauthorizedOutcomeRejected86 = $error->getMessage() === 'AL27286_REQUEST_NOT_AUTHORIZED';
}
al27286Check($unauthorizedOutcomeRejected86, 'CLOSED-state outcome cannot be recorded without a persisted admission permit');

for ($i = 1; $i <= 2; $i++) {
    $breaker86->authorize('owner-alpha', 'failure-' . $i, 'test-actor', '2026-12-22T00:00:0' . $i . 'Z', $policy86);
    $recorded = $breaker86->recordOutcome(
        'owner-alpha', 'failure-' . $i, false, 'TIMEOUT', 'test-actor',
        '2026-12-22T00:00:0' . $i . 'Z', $policy86
    );
    al27286Check($recorded['state'] === 'CLOSED', 'breaker remains closed below failure threshold');
}
$breaker86->authorize('owner-alpha', 'failure-3', 'test-actor', '2026-12-22T00:00:03Z', $policy86);
$thirdFailure86 = $breaker86->recordOutcome(
    'owner-alpha', 'failure-3', false, 'OWNER_UNREACHABLE', 'test-actor',
    '2026-12-22T00:00:03Z', $policy86
);
al27286Check($thirdFailure86['state'] === 'OPEN', 'threshold failure opens circuit');
al27286Check($thirdFailure86['open_until'] === '2026-12-22T00:00:13Z', 'first open duration uses base cooldown');
al27286Check($thirdFailure86['availability_failure_counted'] === true, 'transient failure contributes to availability state');

$isolated86 = $breaker86->inspect('owner-beta');
al27286Check($isolated86['state'] === 'CLOSED', 'one owner outage does not open another owner circuit');
al27286Check($isolated86['sequence'] === 0, 'owner histories are physically partitioned by namespace');

$blocked86 = $breaker86->authorize(
    'owner-alpha', 'blocked-request', 'test-actor', '2026-12-22T00:00:12Z', $policy86
);
al27286Check($blocked86['status'] === 'BLOCKED_OPEN', 'OPEN state rejects before cooldown expiry');
al27286Check($blocked86['permitted'] === false, 'blocked result is not a permission');

$probeOne86 = $breaker86->authorize(
    'owner-alpha', 'probe-1', 'test-actor', '2026-12-22T00:00:13Z', $policy86
);
al27286Check($probeOne86['status'] === 'PERMITTED_HALF_OPEN_PROBE', 'cooldown expiry enters HALF_OPEN and reserves probe');
al27286Check($probeOne86['state'] === 'HALF_OPEN', 'first recovery probe sees HALF_OPEN');
$probeOneRepeat86 = $breaker86->authorize(
    'owner-alpha', 'probe-1', 'test-actor', '2026-12-22T00:00:13Z', $policy86
);
al27286Check($probeOneRepeat86['status'] === 'BLOCKED_PROBE_OUTCOME_UNKNOWN', 'claimed probe with no outcome is never automatically replayed');
al27286Check($probeOneRepeat86['automatic_replay'] === 'FORBIDDEN', 'ambiguous probe claim requires human review');

$probeTwo86 = $breaker86->authorize(
    'owner-alpha', 'probe-2', 'test-actor', '2026-12-22T00:00:14Z', $policy86
);
al27286Check($probeTwo86['status'] === 'PERMITTED_HALF_OPEN_PROBE', 'second bounded probe is permitted');
$probeThree86 = $breaker86->authorize(
    'owner-alpha', 'probe-3', 'test-actor', '2026-12-22T00:00:14Z', $policy86
);
al27286Check($probeThree86['status'] === 'BLOCKED_HALF_OPEN_PROBE_LIMIT', 'no more than configured probe count is permitted');

$probeOneResult86 = $breaker86->recordOutcome(
    'owner-alpha', 'probe-1', true, null, 'test-actor', '2026-12-22T00:00:15Z', $policy86
);
al27286Check($probeOneResult86['state'] === 'HALF_OPEN', 'one success does not prematurely close circuit');
$probeOneRepeatBlocked86 = $breaker86->authorize(
    'owner-alpha', 'probe-1', 'test-actor', '2026-12-22T00:00:16Z', $policy86
);
al27286Check($probeOneRepeatBlocked86['status'] === 'BLOCKED_PROBE_ALREADY_COMPLETED', 'completed probe cannot be replayed');
$probeTwoResult86 = $breaker86->recordOutcome(
    'owner-alpha', 'probe-2', true, null, 'test-actor', '2026-12-22T00:00:17Z', $policy86
);
al27286Check($probeTwoResult86['state'] === 'CLOSED', 'required consecutive probe successes close circuit');
al27286Check($probeTwoResult86['canonical_promotion'] === 'NOT_PROMOTED', 'availability recovery cannot promote knowledge');

$duplicateOutcomeRejected86 = false;
try {
    $breaker86->recordOutcome(
        'owner-alpha', 'probe-2', true, null, 'test-actor', '2026-12-22T00:00:18Z', $policy86
    );
} catch (InvalidArgumentException $error) {
    $duplicateOutcomeRejected86 = $error->getMessage() === 'AL27286_DUPLICATE_OUTCOME_REQUEST_ID';
}
al27286Check($duplicateOutcomeRejected86, 'duplicate outcome request ID cannot change counters twice');

$breaker86->authorize('owner-alpha', 'forbidden-diagnostic', 'test-actor', '2026-12-22T00:00:19Z', $policy86);
$nonAvailability86 = $breaker86->recordOutcome(
    'owner-alpha', 'forbidden-diagnostic', false, 'FORBIDDEN', 'test-actor',
    '2026-12-22T00:00:19Z', $policy86
);
al27286Check($nonAvailability86['status'] === 'OUTCOME_NOT_COUNTED_AS_AVAILABILITY_FAILURE', 'permanent denial is not classified as transient outage');

$breaker86->authorize('owner-alpha', 'failure-new-1', 'test-actor', '2026-12-22T00:00:20Z', $policy86);
$firstFailureNewCycle86 = $breaker86->recordOutcome(
    'owner-alpha', 'failure-new-1', false, 'TIMEOUT', 'test-actor',
    '2026-12-22T00:00:20Z', $policy86
);
al27286Check($firstFailureNewCycle86['consecutive_failures'] === 1, 'closed recovery starts a fresh failure streak');

$policyDriftRejected86 = false;
try {
    $breaker86->authorize(
        'owner-alpha', 'policy-drift-request', 'test-actor', '2026-12-22T00:00:22Z',
        ['failure_threshold' => 4]
    );
} catch (InvalidArgumentException $error) {
    $policyDriftRejected86 = $error->getMessage() === 'AL27286_POLICY_CHANGED_WITHIN_STATE_HISTORY';
}
al27286Check($policyDriftRejected86, 'policy cannot silently change inside an existing owner history');

$breaker86->authorize('owner-beta', 'beta-failure-1', 'test-actor', '2026-12-22T00:00:21Z', $policy86);
$otherOwnerOpen86 = $breaker86->recordOutcome(
    'owner-beta', 'beta-failure-1', false, 'TIMEOUT', 'test-actor',
    '2026-12-22T00:00:21Z', $policy86
);
al27286Check($otherOwnerOpen86['state'] === 'CLOSED', 'separate owner has independent failure counter');

$halfOpenFailureBreaker86 = new OwnerCircuitBreakerStateService($memory);
for ($i = 1; $i <= 3; $i++) {
    $halfOpenFailureBreaker86->authorize(
        'owner-gamma', 'gamma-failure-' . $i, 'test-actor',
        '2026-12-22T00:01:0' . $i . 'Z', $policy86
    );
    $halfOpenFailureBreaker86->recordOutcome(
        'owner-gamma', 'gamma-failure-' . $i, false, 'TIMEOUT', 'test-actor',
        '2026-12-22T00:01:0' . $i . 'Z', $policy86
    );
}
$gammaProbe86 = $halfOpenFailureBreaker86->authorize(
    'owner-gamma', 'gamma-probe', 'test-actor', '2026-12-22T00:01:33Z', $policy86
);
al27286Check($gammaProbe86['status'] === 'PERMITTED_HALF_OPEN_PROBE', 'separate owner enters its own half-open recovery');
$gammaFailedProbe86 = $halfOpenFailureBreaker86->recordOutcome(
    'owner-gamma', 'gamma-probe', false, 'TIMEOUT', 'test-actor',
    '2026-12-22T00:01:34Z', $policy86
);
al27286Check($gammaFailedProbe86['state'] === 'OPEN', 'failed half-open probe immediately reopens circuit');
al27286Check($gammaFailedProbe86['open_until'] === '2026-12-22T00:01:54Z', 'repeated open cycle doubles cooldown within cap');

$gammaBlocked86 = $halfOpenFailureBreaker86->authorize(
    'owner-gamma', 'gamma-blocked', 'test-actor', '2026-12-22T00:01:40Z', $policy86
);
al27286Check($gammaBlocked86['status'] === 'BLOCKED_OPEN', 'reopened circuit blocks during extended cooldown');

$manual86 = $halfOpenFailureBreaker86->manualClose(
    'owner-gamma', 'operator-override-1', 'human-reviewer',
    'Owner endpoint was repaired and operator accepts controlled re-entry risk.',
    '2026-12-22T00:02:00Z'
);
al27286Check($manual86['status'] === 'MANUAL_CLOSE_RECORDED', 'human override is recorded as immutable event');
al27286Check($manual86['health_verified'] === false, 'manual close is not represented as health proof');
al27286Check($halfOpenFailureBreaker86->inspect('owner-gamma')['state'] === 'CLOSED', 'manual override closes only named owner circuit');

$manualCloseAlpha86 = $breaker86->manualClose(
    'owner-alpha', 'alpha-manual-close-1', 'human-reviewer',
    'Manual review accepted a controlled circuit reset.', '2026-12-22T00:02:01Z'
);
al27286Check($manualCloseAlpha86['status'] === 'MANUAL_CLOSE_RECORDED', 'manual close on an owner preserves its existing event history');
$duplicateAfterManualClose86 = false;
try {
    $breaker86->recordOutcome(
        'owner-alpha', 'failure-new-1', false, 'TIMEOUT', 'test-actor',
        '2026-12-22T00:02:02Z', $policy86
    );
} catch (InvalidArgumentException $error) {
    $duplicateAfterManualClose86 = $error->getMessage() === 'AL27286_DUPLICATE_OUTCOME_REQUEST_ID';
}
al27286Check($duplicateAfterManualClose86, 'manual close cannot erase previously processed outcome identities');

$history86 = $breaker86->inspect('owner-alpha');
al27286Check($history86['history_integrity'] === 'VERIFIED', 'owner history exact reads and hashes verify');
al27286Check($history86['sequence'] >= 10, 'state transitions and outcomes remain separately persisted');

$invalidOwnerRejected86 = false;
try {
    $breaker86->inspect('https://untrusted.invalid');
} catch (InvalidArgumentException $error) {
    $invalidOwnerRejected86 = $error->getMessage() === 'AL27286_OWNER_REQUEST_ACTOR_INVALID';
}
al27286Check($invalidOwnerRejected86, 'owner identifier cannot smuggle endpoint URL');

$invalidPolicyRejected86 = false;
try {
    $breaker86->authorize('owner-delta', 'request-x', 'test-actor', $t086, ['half_open_max_probes' => 99]);
} catch (InvalidArgumentException $error) {
    $invalidPolicyRejected86 = $error->getMessage() === 'AL27286_POLICY_BOUNDS_INVALID';
}
al27286Check($invalidPolicyRejected86, 'probe limit outside hard bounds is rejected');

$badTimeRejected86 = false;
try {
    $breaker86->authorize('owner-delta', 'request-y', 'test-actor', 'tomorrow', $policy86);
} catch (InvalidArgumentException $error) {
    $badTimeRejected86 = $error->getMessage() === 'AL27286_TIMESTAMP_INVALID';
}
al27286Check($badTimeRejected86, 'caller time must be strict UTC timestamp');

echo "AL-272-86 OwnerCircuitBreakerStateService: PASS (42 assertions)\n";
