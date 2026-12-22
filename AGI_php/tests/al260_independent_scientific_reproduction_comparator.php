<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../src/IndependentReplayExecutionVerifier.php';

use IThink\AgiPhp\IndependentReplayExecutionVerifier;
use IThink\AgiPhp\IndependentScientificReproductionComparator;
use IThink\AgiPhp\ReplayApprovalEvidenceVerifier;
use IThink\AgiPhp\ReplayArtifactEvidenceVerifier;
use IThink\AgiPhp\ReplayExternalCheckpointVerifier;
use IThink\AgiPhp\ReplayIsolationEvidenceVerifier;
use IThink\AgiPhp\ReplayTargetEvidenceVerifier;
use IThink\AgiPhp\ReproducibilityEvidenceVerifier;
use IThink\AgiPhp\ReplayPlanValidator;

function al260Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-260 TEST FAIL: ' . $message);
    }
}

final class AL260NeverApproval implements ReplayApprovalEvidenceVerifier
{
    public int $calls = 0;
    public function verifyApprovalEvidence(array $approvalRecord, array $decision, array $approvalEvent): array
    {
        $this->calls++;
        throw new LogicException('Invalid preflight must not reach approval provider');
    }
}
final class AL260NeverCheckpoint implements ReplayExternalCheckpointVerifier
{
    public int $calls = 0;
    public function verifyCheckpoint(string $experimentId, string $headHash, int $eventCount): array
    {
        $this->calls++;
        throw new LogicException('Invalid preflight must not reach checkpoint provider');
    }
}
final class AL260NeverTarget implements ReplayTargetEvidenceVerifier
{
    public int $calls = 0;
    public function verifyTargetEvidence(array $attestation, string $manifestSha256, mixed $environmentId, mixed $executorId): array
    {
        $this->calls++;
        throw new LogicException('Invalid preflight must not reach target provider');
    }
}
final class AL260NeverIsolation implements ReplayIsolationEvidenceVerifier
{
    public int $calls = 0;
    public function verifyIsolationEvidence(array $attestation, string $isolationId, string $processId, string $workflowSha256): array
    {
        $this->calls++;
        throw new LogicException('Invalid preflight must not reach isolation provider');
    }
}
final class AL260NeverArtifacts implements ReplayArtifactEvidenceVerifier
{
    public int $calls = 0;
    public function verifyArtifactManifest(array $suppliedManifest, mixed $recordedManifest, mixed $recordedDigest, array $recordedRefs): array
    {
        $this->calls++;
        throw new LogicException('Invalid preflight must not reach artifact provider');
    }
}

$approval = new AL260NeverApproval();
$checkpoint = new AL260NeverCheckpoint();
$target = new AL260NeverTarget();
$isolation = new AL260NeverIsolation();
$artifacts = new AL260NeverArtifacts();

$executionVerifier = new IndependentReplayExecutionVerifier(
    $checkpoint, $approval, $target, $isolation, $artifacts
);
$comparator = new IndependentScientificReproductionComparator(
    $executionVerifier,
    new ReproducibilityEvidenceVerifier()
);

$missingExecution = $comparator->compare(['reproducibility_bundle' => []]);
al260Check($missingExecution['verdict'] === 'INCONCLUSIVE', 'missing execution evidence is inconclusive');
al260Check($missingExecution['error'] === 'AL260_REQUIRED_FIELD_MISSING', 'missing execution field is explicit');

$missingBundle = $comparator->compare(['execution_evidence' => []]);
al260Check($missingBundle['verdict'] === 'INCONCLUSIVE', 'missing reproduction bundle is inconclusive');
al260Check($missingBundle['error'] === 'AL260_REQUIRED_FIELD_MISSING', 'missing bundle field is explicit');

$wrongShape = $comparator->compare([
    'execution_evidence' => 'caller says verified',
    'reproducibility_bundle' => [],
]);
al260Check($wrongShape['verdict'] === 'INVALID_EVIDENCE', 'string evidence package is rejected');
al260Check($wrongShape['error'] === 'AL260_INPUT_SHAPE_INVALID', 'wrong input shape has stable error');

$forgedBoolean = $comparator->compare([
    'al259_verified' => true,
    'scientific_reproduction_established' => true,
    'execution_evidence' => [],
    'reproducibility_bundle' => [],
]);
al260Check($forgedBoolean['verdict'] === 'INVALID_EVIDENCE', 'caller-supplied verified booleans cannot bypass AL-259');
al260Check($forgedBoolean['claims']['scientific_validity_verified'] === false, 'scientific validity is never inferred');
al260Check($forgedBoolean['claims']['hypothesis_truth_established'] === false, 'hypothesis truth is never inferred');
al260Check($forgedBoolean['claims']['knowledge_promoted'] === false, 'knowledge is never promoted');
al260Check($forgedBoolean['claims']['authorization_granted'] === false, 'comparator never grants authorization');
al260Check($forgedBoolean['claims']['execution_performed_by_comparator'] === false, 'comparator never executes workflow');

$al259Rejected = $comparator->compare([
    'execution_evidence' => [],
    'reproducibility_bundle' => [],
]);
al260Check($al259Rejected['error'] === 'AL260_AL259_EXECUTION_EVIDENCE_NOT_VERIFIED', 'AL-259 rejection blocks scientific comparison');
al260Check($al259Rejected['claims']['execution_evidence_verified'] === false, 'failed AL-259 result is not marked verified');

foreach ([$approval, $checkpoint, $target, $isolation, $artifacts] as $provider) {
    al260Check($provider->calls === 0, 'invalid preflight does not invoke trust providers');
}

$report = $forgedBoolean;
$digest = $report['report_sha256'];
unset($report['report_sha256']);
al260Check(
    is_string($digest) && hash_equals($digest, hash('sha256', ReplayPlanValidator::canonicalJson($report))),
    'report digest covers canonical report payload'
);

echo "AL-260 preflight harness: 20 assertions authored; NOT RUN.\n";
