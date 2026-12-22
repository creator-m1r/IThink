<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\IndependentReplayExecutionVerifier;
use IThink\AgiPhp\ReplayApprovalEvidenceVerifier;
use IThink\AgiPhp\ReplayArtifactEvidenceVerifier;
use IThink\AgiPhp\ReplayExternalCheckpointVerifier;
use IThink\AgiPhp\ReplayIsolationEvidenceVerifier;
use IThink\AgiPhp\ReplayTargetEvidenceVerifier;

function al259Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-259 TEST FAIL: ' . $message);
    }
}

final class AL259NeverCheckpoint implements ReplayExternalCheckpointVerifier
{
    public int $calls = 0;
    public function verifyCheckpoint(string $experimentId, string $headHash, int $eventCount): array
    {
        $this->calls++;
        throw new LogicException('Preflight must reject before checkpoint verification');
    }
}
final class AL259NeverApproval implements ReplayApprovalEvidenceVerifier
{
    public int $calls = 0;
    public function verifyApprovalEvidence(array $approvalRecord, array $decision, array $approvalEvent): array
    {
        $this->calls++;
        throw new LogicException('Preflight must reject before approval verification');
    }
}
final class AL259NeverTarget implements ReplayTargetEvidenceVerifier
{
    public int $calls = 0;
    public function verifyTargetEvidence(array $attestation, string $manifestSha256, mixed $environmentId, mixed $executorId): array
    {
        $this->calls++;
        throw new LogicException('Preflight must reject before target verification');
    }
}
final class AL259NeverIsolation implements ReplayIsolationEvidenceVerifier
{
    public int $calls = 0;
    public function verifyIsolationEvidence(array $attestation, string $isolationId, string $processId, string $workflowSha256): array
    {
        $this->calls++;
        throw new LogicException('Preflight must reject before isolation verification');
    }
}
final class AL259NeverArtifacts implements ReplayArtifactEvidenceVerifier
{
    public int $calls = 0;
    public function verifyArtifactManifest(array $suppliedManifest, mixed $recordedManifest, mixed $recordedDigest, array $recordedRefs): array
    {
        $this->calls++;
        throw new LogicException('Preflight must reject before artifact verification');
    }
}

$checkpoint = new AL259NeverCheckpoint();
$approval = new AL259NeverApproval();
$target = new AL259NeverTarget();
$isolation = new AL259NeverIsolation();
$artifacts = new AL259NeverArtifacts();
$verifier = new IndependentReplayExecutionVerifier($checkpoint, $approval, $target, $isolation, $artifacts);

$base = [
    'experiment_id' => 'exp:test',
    'events' => [],
    'expected_head_hash' => str_repeat('a', 64),
    'expected_execution_id' => 'decision:test',
    'expected_request_sha256' => str_repeat('b', 64),
    'expected_report_sha256' => str_repeat('c', 64),
    'expected_target_manifest_sha256' => str_repeat('d', 64),
    'expected_workflow_id' => 'workflow:test',
    'expected_workflow_sha256' => str_repeat('e', 64),
    'target_attestation' => [],
    'isolation_attestation' => [],
    'artifact_manifest' => [],
];

$required = array_keys($base);
foreach ($required as $field) {
    $input = $base;
    unset($input[$field]);
    $result = $verifier->verify($input);
    al259Check(
        ($result['error'] ?? null) === 'AL259_REQUIRED_FIELD_MISSING'
            && ($result['details']['field'] ?? null) === $field,
        'required field rejected: ' . $field
    );
}

$badId = $base;
$badId['experiment_id'] = ' ';
al259Check(($verifier->verify($badId)['error'] ?? null) === 'AL259_IDENTIFIER_INVALID', 'blank experiment ID rejected');

$badDigest = $base;
$badDigest['expected_workflow_sha256'] = 'not-a-digest';
al259Check(($verifier->verify($badDigest)['error'] ?? null) === 'AL259_DIGEST_INVALID', 'malformed digest rejected');

$badShape = $base;
$badShape['events'] = ['unexpected_key' => 'not-an-event-object'];
al259Check(($verifier->verify($badShape)['error'] ?? null) === 'AL259_EVENT_SHAPE_INVALID', 'event collection shape rejected');

al259Check($checkpoint->calls === 0, 'checkpoint provider not called for invalid preflight');
al259Check($approval->calls === 0 && $target->calls === 0 && $isolation->calls === 0 && $artifacts->calls === 0, 'external evidence providers not called for invalid preflight');

echo "AL-259 preflight assertions passed: 17\n";
