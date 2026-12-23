<?php
declare(strict_types=1);

/*
 * Reuses the AL-272-82 SQLite Memory Core fixture so the controller is tested
 * against the actual repository and schema, not a mock persistence layer.
 */
require_once __DIR__ . '/al272_82_scientific_assessment_snapshot_catalog.php';

use IThink\AgiPhp\Analysis\BoundedResolutionAttemptController;
use IThink\AgiPhp\Analysis\ExactObjectRevisionReader;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27285Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-85 TEST FAIL: ' . $message);
}

$payload85 = [
    'dossier_id' => $refB['stable_id'],
    'dossier_revision' => $refB['revision_id'],
    'claim' => 'Exact pinned external dossier content.',
    'lifecycle_status' => 'CANDIDATE',
];
$payloadHash85 = hash('sha256', MemoryRepository::encodeCanonical($payload85));
$success85 = [
    'status' => 'EXACT_REVISION_READ',
    'record_id' => $refB['stable_id'],
    'record_type' => $refB['object_type'],
    'version_no' => $refB['revision_id'],
    'content_hash' => $payloadHash85,
    'content' => $payload85,
];
$timeout85 = [
    'status' => 'EXACT_REVISION_READ_FAILED',
    'diagnostics' => [['code' => 'TIMEOUT']],
];

$reader85 = new class([$timeout85, $success85]) implements ExactObjectRevisionReader {
    public int $calls = 0;
    public function __construct(private array $responses) {}
    public function readExact(array $objectRef): array
    {
        $this->calls++;
        $response = array_shift($this->responses);
        if (!is_array($response)) throw new RuntimeException('No fixture response configured');
        return $response;
    }
};
$controller85 = new BoundedResolutionAttemptController($memory, $reader85);
$policy85 = [
    'max_attempts' => 3,
    'base_delay_seconds' => 10,
    'max_delay_seconds' => 20,
    'max_total_window_seconds' => 600,
];
$now85 = '2026-12-22T00:00:00Z';

$firstAttempt85 = $controller85->runNext(
    $refB, $payloadHash85, 'campaign-timeout-then-success', 'al27285-test', $now85, $policy85
);
al27285Check($firstAttempt85['status'] === 'WAITING_UNTIL', 'transient timeout schedules a bounded follow-up');
al27285Check($firstAttempt85['attempt_no'] === 1, 'first attempt is numbered one');
al27285Check($firstAttempt85['diagnostic_code'] === 'TIMEOUT', 'transient diagnostic is preserved');
al27285Check($firstAttempt85['delay_seconds'] >= 5 && $firstAttempt85['delay_seconds'] <= 10, 'first delay uses bounded deterministic jitter');
al27285Check($reader85->calls === 1, 'one controller invocation performs at most one owner read');
al27285Check($firstAttempt85['latest_fallback'] === 'FORBIDDEN', 'attempt controller never changes the pinned revision');
al27285Check($firstAttempt85['scientific_validation'] === 'NOT_PERFORMED', 'attempt controller does not validate scientific claims');

$waiting85 = $controller85->runNext(
    $refB, $payloadHash85, 'campaign-timeout-then-success', 'al27285-test', $now85, $policy85
);
al27285Check($waiting85['status'] === 'WAITING_UNTIL', 'early invocation remains in waiting state');
al27285Check($reader85->calls === 1, 'early invocation does not call the owner again');

$secondAttemptTime85 = $firstAttempt85['next_attempt_not_before'];
$secondAttempt85 = $controller85->runNext(
    $refB, $payloadHash85, 'campaign-timeout-then-success', 'al27285-test', $secondAttemptTime85, $policy85
);
al27285Check($secondAttempt85['status'] === 'RESOLUTION_SUCCEEDED', 'due retry reads the exact pinned revision successfully');
al27285Check($secondAttempt85['attempt_no'] === 2, 'successful retry advances by exactly one attempt');
al27285Check($secondAttempt85['content'] === $payload85, 'successful invocation returns exact verified content to caller');
al27285Check($reader85->calls === 2, 'only one additional read occurs at the due time');

$repeatSuccess85 = $controller85->runNext(
    $refB, $payloadHash85, 'campaign-timeout-then-success', 'al27285-test', $secondAttemptTime85, $policy85
);
al27285Check($repeatSuccess85['status'] === 'RESOLUTION_SUCCEEDED', 'completed campaign is recovered from immutable outcome');
al27285Check($repeatSuccess85['content'] === null, 'recovered outcome does not pretend to re-fetch content');
al27285Check($reader85->calls === 2, 'completed campaign is not replayed');

$campaignKey85 = $firstAttempt85['campaign_key'];
$intentId85 = 'ORAI-' . hash('sha256', $campaignKey85 . ':1');
$outcomeId85 = 'ORAO-' . hash('sha256', $intentId85);
$intentRecord85 = $memory->getRecord($intentId85, 1);
$outcomeRecord85 = $memory->getRecord($outcomeId85, 1);
al27285Check($intentRecord85 !== null && $intentRecord85['current_version'] === 1, 'attempt intent is immutable first revision');
al27285Check($outcomeRecord85 !== null && $outcomeRecord85['current_version'] === 1, 'attempt outcome is immutable first revision');
al27285Check($intentRecord85['content']['object_ref'] === $refB, 'intent pins exact ObjectRef');
al27285Check($intentRecord85['content']['expected_content_hash'] === $payloadHash85, 'intent pins expected content hash');
al27285Check($outcomeRecord85['content']['decision'] === 'RETRY_SCHEDULED', 'first attempt outcome is retained independently');

$permanentReader85 = new class implements ExactObjectRevisionReader {
    public int $calls = 0;
    public function readExact(array $objectRef): array
    {
        $this->calls++;
        return ['status' => 'EXACT_REVISION_READ_FAILED', 'diagnostics' => [['code' => 'FORBIDDEN']]];
    }
};
$permanentController85 = new BoundedResolutionAttemptController($memory, $permanentReader85);
$permanent85 = $permanentController85->runNext(
    $refB, $payloadHash85, 'campaign-forbidden', 'al27285-test', $now85, $policy85
);
al27285Check($permanent85['status'] === 'RESOLUTION_STOPPED', 'access denial stops without retry');
al27285Check($permanent85['diagnostic_code'] === 'FORBIDDEN', 'permanent denial reason is retained');
$permanentRepeat85 = $permanentController85->runNext(
    $refB, $payloadHash85, 'campaign-forbidden', 'al27285-test', $now85, $policy85
);
al27285Check($permanentRepeat85['status'] === 'RESOLUTION_STOPPED', 'permanent outcome remains terminal on resume');
al27285Check($permanentReader85->calls === 1, 'forbidden response is never automatically repeated');

$mismatchReader85 = new class($success85) implements ExactObjectRevisionReader {
    public int $calls = 0;
    public function __construct(private array $response) {}
    public function readExact(array $objectRef): array
    {
        $this->calls++;
        return $this->response;
    }
};
$mismatchController85 = new BoundedResolutionAttemptController($memory, $mismatchReader85);
$mismatch85 = $mismatchController85->runNext(
    $refB, str_repeat('0', 64), 'campaign-pinned-hash-mismatch', 'al27285-test', $now85, $policy85
);
al27285Check($mismatch85['status'] === 'RESOLUTION_STOPPED', 'pinned hash mismatch is terminal');
al27285Check($mismatch85['diagnostic_code'] === 'PINNED_CONTENT_HASH_MISMATCH', 'pinned hash mismatch has explicit reason');
al27285Check($mismatchReader85->calls === 1, 'integrity mismatch is not retried');

$singleAttemptReader85 = new class implements ExactObjectRevisionReader {
    public int $calls = 0;
    public function readExact(array $objectRef): array
    {
        $this->calls++;
        return ['status' => 'EXACT_REVISION_READ_FAILED', 'diagnostics' => [['code' => 'TIMEOUT']]];
    }
};
$singleAttemptController85 = new BoundedResolutionAttemptController($memory, $singleAttemptReader85);
$singleAttempt85 = $singleAttemptController85->runNext(
    $refB,
    $payloadHash85,
    'campaign-single-attempt-budget',
    'al27285-test',
    $now85,
    ['max_attempts' => 1, 'base_delay_seconds' => 5, 'max_delay_seconds' => 5, 'max_total_window_seconds' => 30]
);
al27285Check($singleAttempt85['status'] === 'RESOLUTION_STOPPED', 'last allowed attempt does not schedule an impossible retry');
al27285Check($singleAttempt85['diagnostic_code'] === 'RETRY_BUDGET_EXHAUSTED', 'exhausted retry budget is explicit');
al27285Check($singleAttemptReader85->calls === 1, 'attempt budget is enforced');

$windowReader85 = new class implements ExactObjectRevisionReader {
    public function readExact(array $objectRef): array
    {
        return ['status' => 'EXACT_REVISION_READ_FAILED', 'diagnostics' => [['code' => 'TIMEOUT']]];
    }
};
$windowController85 = new BoundedResolutionAttemptController($memory, $windowReader85);
$window85 = $windowController85->runNext(
    $refB,
    $payloadHash85,
    'campaign-total-window',
    'al27285-test',
    $now85,
    ['max_attempts' => 3, 'base_delay_seconds' => 10, 'max_delay_seconds' => 20, 'max_total_window_seconds' => 1]
);
al27285Check($window85['status'] === 'RESOLUTION_STOPPED', 'retry beyond campaign deadline is not scheduled');
al27285Check($window85['diagnostic_code'] === 'TOTAL_RETRY_WINDOW_EXCEEDED', 'campaign-wide deadline violation is explicit');

$expiredReader85 = new class implements ExactObjectRevisionReader {
    public int $calls = 0;
    public function readExact(array $objectRef): array
    {
        $this->calls++;
        return ['status' => 'EXACT_REVISION_READ_FAILED', 'diagnostics' => [['code' => 'TIMEOUT']]];
    }
};
$expiredController85 = new BoundedResolutionAttemptController($memory, $expiredReader85);
$expiredPolicy85 = [
    'max_attempts' => 3,
    'base_delay_seconds' => 5,
    'max_delay_seconds' => 5,
    'max_total_window_seconds' => 10,
];
$expiredFirst85 = $expiredController85->runNext(
    $refB, $payloadHash85, 'campaign-expired-window', 'al27285-test', $now85, $expiredPolicy85
);
al27285Check($expiredFirst85['status'] === 'WAITING_UNTIL', 'first retry is scheduled within campaign deadline');
$expiredResume85 = $expiredController85->runNext(
    $refB, $payloadHash85, 'campaign-expired-window', 'al27285-test', '2026-12-22T00:00:11Z', $expiredPolicy85
);
al27285Check($expiredResume85['status'] === 'RETRY_WINDOW_EXPIRED', 'expired campaign cannot start another owner read');
al27285Check($expiredReader85->calls === 1, 'expired campaign performs no hidden late retry');

$orphanPolicy85 = [
    'max_attempts' => 3,
    'base_delay_seconds' => 5,
    'max_delay_seconds' => 300,
    'max_total_window_seconds' => 3600,
];
$orphanCampaignBody85 = [
    'schema_version' => '1.0.0',
    'object_ref' => $refB,
    'expected_content_hash' => $payloadHash85,
    'resolution_run_id' => 'campaign-orphan-intent',
    'policy' => $orphanPolicy85,
];
$orphanCampaignKey85 = hash('sha256', MemoryRepository::encodeCanonical($orphanCampaignBody85));
$orphanIntentId85 = 'ORAI-' . hash('sha256', $orphanCampaignKey85 . ':1');
$memory->storeRecord([
    'record_id' => $orphanIntentId85,
    'namespace' => BoundedResolutionAttemptController::MEMORY_NAMESPACE,
    'record_type' => BoundedResolutionAttemptController::INTENT_TYPE,
    'logical_key' => $orphanCampaignKey85 . ':1',
    'title' => 'AL-272-85 orphan intent fixture',
    'content' => [
        'schema_version' => '1.0.0',
        'campaign_key' => $orphanCampaignKey85,
        'attempt_id' => $orphanIntentId85,
        'attempt_no' => 1,
        'object_ref' => $refB,
        'expected_content_hash' => $payloadHash85,
        'claimed_at' => $now85,
    ],
    'created_by' => 'al27285-test',
    'created_at' => $now85,
    'change_reason' => 'immutable_orphan_intent_fixture',
]);
$orphanReader85 = new class implements ExactObjectRevisionReader {
    public int $calls = 0;
    public function readExact(array $objectRef): array
    {
        $this->calls++;
        return ['status' => 'EXACT_REVISION_READ_FAILED', 'diagnostics' => [['code' => 'TIMEOUT']]];
    }
};
$orphanController85 = new BoundedResolutionAttemptController($memory, $orphanReader85);
$orphan85 = $orphanController85->runNext(
    $refB, $payloadHash85, 'campaign-orphan-intent', 'al27285-test', $now85, $orphanPolicy85
);
al27285Check($orphan85['status'] === 'ATTEMPT_OUTCOME_UNKNOWN', 'intent without outcome requires human review');
al27285Check($orphan85['automatic_replay'] === 'FORBIDDEN', 'ambiguous attempt is never silently replayed');
al27285Check($orphanReader85->calls === 0, 'orphan intent prevents a duplicate remote read');

$badPolicyRejected85 = false;
try {
    $controller85->runNext($refB, $payloadHash85, 'campaign-invalid-policy', 'al27285-test', $now85, ['max_attempts' => 99]);
} catch (InvalidArgumentException $error) {
    $badPolicyRejected85 = $error->getMessage() === 'AL27285_POLICY_BOUNDS_INVALID';
}
al27285Check($badPolicyRejected85, 'attempt count outside hard bound is rejected');

$badRefRejected85 = false;
try {
    $controller85->runNext($refB + ['url' => 'https://attacker.invalid'], $payloadHash85, 'campaign-invalid-ref', 'al27285-test', $now85, $policy85);
} catch (InvalidArgumentException $error) {
    $badRefRejected85 = $error->getMessage() === 'AL27285_EXACT_OBJECT_REF_INVALID';
}
al27285Check($badRefRejected85, 'attempt controller accepts no endpoint locator in ObjectRef');

$badTimeRejected85 = false;
try {
    $controller85->runNext($refB, $payloadHash85, 'campaign-invalid-time', 'al27285-test', 'yesterday', $policy85);
} catch (InvalidArgumentException $error) {
    $badTimeRejected85 = $error->getMessage() === 'AL27285_TIMESTAMP_INVALID';
}
al27285Check($badTimeRejected85, 'caller time must be strict UTC timestamp');

echo "AL-272-85 BoundedResolutionAttemptController: PASS (42 assertions)\n";
