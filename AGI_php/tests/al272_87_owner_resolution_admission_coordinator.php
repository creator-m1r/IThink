<?php
declare(strict_types=1);

require_once __DIR__ . '/al272_82_scientific_assessment_snapshot_catalog.php';

use IThink\AgiPhp\Analysis\ExactObjectRevisionReader;
use IThink\AgiPhp\Analysis\OwnerResolutionAdmissionCoordinator;
use IThink\AgiPhp\Analysis\OwnerResolutionAdmissionBudgetService;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27287Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-87 TEST FAIL: ' . $message);
}

$payload87 = [
    'dossier_id' => $refB['stable_id'],
    'dossier_revision' => $refB['revision_id'],
    'claim' => 'Exact pinned owner content for admission coordinator test.',
    'lifecycle_status' => 'CANDIDATE',
];
$hash87 = hash('sha256', MemoryRepository::encodeCanonical($payload87));
$successResponse87 = [
    'status' => 'EXACT_REVISION_READ',
    'record_id' => $refB['stable_id'],
    'record_type' => $refB['object_type'],
    'version_no' => $refB['revision_id'],
    'content_hash' => $hash87,
    'content' => $payload87,
];
$timeoutResponse87 = [
    'status' => 'EXACT_REVISION_READ_FAILED',
    'diagnostics' => [['code' => 'TIMEOUT']],
];

$reader87 = new class([$successResponse87, $timeoutResponse87]) implements ExactObjectRevisionReader {
    public int $calls = 0;
    public function __construct(private array $responses) {}
    public function readExact(array $objectRef): array
    {
        $this->calls++;
        $response = array_shift($this->responses);
        if (!is_array($response)) throw new RuntimeException('No AL-272-87 fixture response configured');
        return $response;
    }
};

$coordinator87 = new OwnerResolutionAdmissionCoordinator($memory, $reader87);
$attemptPolicy87 = [
    'max_attempts' => 3,
    'base_delay_seconds' => 5,
    'max_delay_seconds' => 30,
    'max_total_window_seconds' => 300,
];
$circuitPolicy87 = [
    'failure_threshold' => 1,
    'base_open_seconds' => 10,
    'max_open_seconds' => 40,
    'half_open_max_probes' => 1,
    'half_open_successes_to_close' => 1,
];
$now87 = '2026-12-22T00:00:00Z';

$success87 = $coordinator87->runNext(
    $refB, $hash87, 'coordinator-success-campaign', 'al27287-test',
    $now87, $attemptPolicy87, $circuitPolicy87
);
al27287Check($success87['status'] === 'RESOLUTION_SUCCEEDED', 'exact attempt succeeds through coordinator');
al27287Check($success87['attempt_executed'] === true, 'coordinator distinguishes executed attempt from replayed result');
al27287Check($success87['owner_call'] === 'ONE_EXACT_READ_PERFORMED', 'one invocation performs one exact owner read');
al27287Check($success87['circuit_outcome']['status'] === 'OUTCOME_RECORDED', 'successful exact read is recorded in owner circuit');
al27287Check($success87['latest_fallback'] === 'FORBIDDEN', 'coordinator preserves exact revision pinning');
al27287Check($success87['canonical_promotion'] === 'NOT_PROMOTED', 'successful retrieval does not promote scientific knowledge');

$readerCallsAfterSuccess87 = $reader87->calls;
$recovered87 = $coordinator87->runNext(
    $refB, $hash87, 'coordinator-success-campaign', 'al27287-test',
    $now87, $attemptPolicy87, $circuitPolicy87
);
al27287Check($recovered87['status'] === 'ATTEMPT_NOT_ADMITTED', 'completed campaign is returned by preflight without another admission');
al27287Check($recovered87['attempt_executed'] === false, 'completed campaign is not represented as a fresh attempt');
al27287Check($reader87->calls === $readerCallsAfterSuccess87, 'completed campaign does not call owner again');

$timeout87 = $coordinator87->runNext(
    $refB, $hash87, 'coordinator-timeout-campaign', 'al27287-test',
    $now87, $attemptPolicy87, $circuitPolicy87
);
al27287Check($timeout87['status'] === 'WAITING_UNTIL', 'transient failure retains retry schedule from AL-272-85');
al27287Check($timeout87['attempt_executed'] === true, 'scheduled retry result came from a real owner attempt');
al27287Check($timeout87['circuit_outcome']['state'] === 'OPEN', 'AL-272-86 opens circuit at configured transient-failure threshold');
al27287Check($timeout87['circuit_outcome']['availability_failure_counted'] === true, 'transient owner failure is counted once');

$blocked87 = $coordinator87->runNext(
    $refB, $hash87, 'coordinator-blocked-campaign', 'al27287-test',
    '2026-12-22T00:00:01Z', $attemptPolicy87, $circuitPolicy87
);
al27287Check($blocked87['status'] === 'OWNER_CIRCUIT_BLOCKED', 'OPEN circuit blocks another campaign before owner access');
al27287Check($blocked87['attempt_executed'] === false, 'blocked campaign executes no attempt');
al27287Check($reader87->calls === 2, 'blocked campaign does not increase remote read count');

$inspect87 = $coordinator87->inspectOwner($refB['owner_id']);
al27287Check($inspect87['history_integrity'] === 'VERIFIED', 'coordinator exposes only verified owner-state projection');
al27287Check($timeout87['automatic_owner_reassignment'] === 'FORBIDDEN', 'coordinator never substitutes another owner');
al27287Check($success87['budget']['category'] === 'INITIAL', 'first campaign attempt consumes initial-request budget');
al27287Check($timeout87['budget']['category'] === 'INITIAL', 'new campaign attempt uses separate initial-request quota');
al27287Check(!isset($blocked87['budget']), 'known OPEN circuit is rejected before consuming a budget slot');

$budget87 = new OwnerResolutionAdmissionBudgetService($memory);
$budgetPolicy87 = [
    'initial_per_minute' => 2,
    'retry_per_minute' => 1,
    'recovery_probe_per_minute' => 1,
];
$retryReservation87 = $budget87->reserve(
    'budget-owner', 'r-' . hash('sha256', 'retry-budget-request-1'), 2,
    'CLOSED', $now87, 'al27287-test', $budgetPolicy87
);
al27287Check($retryReservation87['permitted'] === true && $retryReservation87['category'] === 'RETRY', 'retry attempts use a distinct owner-wide retry quota');
$retryExhausted87 = $budget87->reserve(
    'budget-owner', 'r-' . hash('sha256', 'retry-budget-request-2'), 2,
    'CLOSED', $now87, 'al27287-test', $budgetPolicy87
);
al27287Check($retryExhausted87['status'] === 'OWNER_ADMISSION_BUDGET_EXHAUSTED', 'retry quota caps aggregate retries across campaigns');
$probeReservation87 = $budget87->reserve(
    'budget-owner', 'r-' . hash('sha256', 'recovery-budget-request-1'), 2,
    'HALF_OPEN', $now87, 'al27287-test', $budgetPolicy87
);
al27287Check($probeReservation87['permitted'] === true && $probeReservation87['category'] === 'RECOVERY_PROBE', 'recovery probes have an independent quota');
$probeExhausted87 = $budget87->reserve(
    'budget-owner', 'r-' . hash('sha256', 'recovery-budget-request-2'), 2,
    'HALF_OPEN', $now87, 'al27287-test', $budgetPolicy87
);
al27287Check($probeExhausted87['status'] === 'OWNER_ADMISSION_BUDGET_EXHAUSTED', 'recovery-probe quota is independently bounded');

echo "AL-272-87 OwnerResolutionAdmissionCoordinator: PASS (25 assertions)\n";
