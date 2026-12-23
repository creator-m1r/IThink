<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ControlledReplayExecutor;
use IThink\AgiPhp\ExperimentEventLedger;
use IThink\AgiPhp\ReplayApprovalTrustVerifier;
use IThink\AgiPhp\ReplayArtifactStore;
use IThink\AgiPhp\ReplayIsolationBackend;
use IThink\AgiPhp\ReplayTargetIdentityVerifier;
use IThink\AgiPhp\ReplayTrustedClock;

function al258Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-258 TEST FAIL: ' . $message);
    }
}

if (!extension_loaded('pdo_sqlite')) {
    throw new RuntimeException('AL258_TEST_PREREQUISITE_MISSING:pdo_sqlite');
}

final class AL258NeverApprovalVerifier implements ReplayApprovalTrustVerifier
{
    public int $calls = 0;
    public function verifyRecordedApproval(array $approvalRecord, array $trustedClock): array
    {
        $this->calls++;
        throw new LogicException('Must not be called by preflight tests');
    }
}
final class AL258NeverClock implements ReplayTrustedClock
{
    public int $calls = 0;
    public function trustedNow(): array
    {
        $this->calls++;
        throw new LogicException('Must not be called by preflight tests');
    }
}
final class AL258NeverTargetVerifier implements ReplayTargetIdentityVerifier
{
    public int $calls = 0;
    public function attestTarget(array $manifest, string $manifestSha256): array
    {
        $this->calls++;
        throw new LogicException('Must not be called by preflight tests');
    }
}
final class AL258NeverBackend implements ReplayIsolationBackend
{
    public int $prepareCalls = 0;
    public int $launchCalls = 0;
    public int $awaitCalls = 0;
    public function prepareIsolation(array $specification): array
    {
        $this->prepareCalls++;
        throw new LogicException('Must not be called by preflight tests');
    }
    public function launch(string $isolationId, array $request, array $sourceBundle): array
    {
        $this->launchCalls++;
        throw new LogicException('Must not be called by preflight tests');
    }
    public function await(string $isolationId, string $processId): array
    {
        $this->awaitCalls++;
        throw new LogicException('Must not be called by preflight tests');
    }
}
final class AL258NeverArtifactStore implements ReplayArtifactStore
{
    public int $calls = 0;
    public function collectExecutionArtifacts(string $isolationId, string $processId, array $outcome): array
    {
        $this->calls++;
        throw new LogicException('Must not be called by preflight tests');
    }
}

$pdo = new PDO('sqlite::memory:');
$ledger = new ExperimentEventLedger($pdo);
$approval = new AL258NeverApprovalVerifier();
$clock = new AL258NeverClock();
$target = new AL258NeverTargetVerifier();
$backend = new AL258NeverBackend();
$artifacts = new AL258NeverArtifactStore();
$executor = new ControlledReplayExecutor($ledger, $approval, $clock, $target, $backend, $artifacts);

$required = [
    'replay_request', 'admission_report', 'target_manifest',
    'source_bundle', 'approval_record', 'expected_executor_id',
];
foreach ($required as $missing) {
    $input = [
        'replay_request' => [],
        'admission_report' => [],
        'target_manifest' => [],
        'source_bundle' => [],
        'approval_record' => [],
        'expected_executor_id' => 'executor:test',
    ];
    unset($input[$missing]);
    $result = $executor->execute($input);
    al258Check(
        ($result['error'] ?? null) === 'AL258_REQUIRED_FIELD_MISSING'
            && ($result['details']['field'] ?? null) === $missing,
        'missing required field is rejected: ' . $missing
    );
}

$wrongShape = $executor->execute([
    'replay_request' => 'not-an-object',
    'admission_report' => [],
    'target_manifest' => [],
    'source_bundle' => [],
    'approval_record' => [],
    'expected_executor_id' => 'executor:test',
]);
al258Check(($wrongShape['error'] ?? null) === 'AL258_INPUT_SHAPE_INVALID', 'non-array input envelope is rejected');

$blankExecutor = $executor->execute([
    'replay_request' => [],
    'admission_report' => [],
    'target_manifest' => [],
    'source_bundle' => [],
    'approval_record' => [],
    'expected_executor_id' => '   ',
]);
al258Check(($blankExecutor['error'] ?? null) === 'AL258_INPUT_SHAPE_INVALID', 'blank executor identity is rejected');

al258Check($approval->calls === 0, 'approval verifier is not called before envelope validation');
al258Check($clock->calls === 0, 'trusted clock is not called before envelope validation');
al258Check($target->calls === 0, 'target verifier is not called before envelope validation');
al258Check($backend->prepareCalls === 0 && $backend->launchCalls === 0 && $backend->awaitCalls === 0, 'no isolation preparation, launch or await occurs on invalid input');
al258Check($artifacts->calls === 0, 'artifact store is not called on invalid input');

echo "AL-258 preflight assertions passed: 13\n";
