<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ExperimentEventLedger;
use IThink\AgiPhp\HumanApprovalRecord;
use IThink\AgiPhp\ReplayPlanValidator;

function al257Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-257 APPROVAL FAIL: ' . $message);
    }
}

if (!extension_loaded('sodium') || !extension_loaded('pdo_sqlite')) {
    throw new RuntimeException('AL257_TEST_PREREQUISITE_MISSING:sodium,pdo_sqlite');
}

$schema = file_get_contents(__DIR__ . '/../../database/schema/009_experiment_event_ledger.sql');
if (!is_string($schema) || trim($schema) === '') {
    throw new RuntimeException('AL257_TEST_SCHEMA_MISSING');
}
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$ledger = new ExperimentEventLedger($pdo);

$now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
$nowText = $now->format('Y-m-d\TH:i:s\Z');
$experimentId = 'EXP-AL257-001';
$created = $ledger->createExperiment(
    $experimentId,
    $now->modify('-60 seconds')->format('Y-m-d\TH:i:s\Z'),
    'actor:fixture',
    'Create synthetic AL-257 approval test experiment',
    ['id' => 'HYP-AL257-001', 'version' => '1'],
    ['id' => 'PROTOCOL-AL257-001', 'version' => '1'],
    'EV-AL257-REGISTERED'
);
al257Check(($created['status'] ?? null) === 'AL182_EXPERIMENT_CREATED', 'AL-182 fixture experiment created');

$workflow = [
    'workflow_id' => 'WF-AL257-001',
    'definition_sha256' => hash('sha256', 'workflow-fixture'),
];
$originalRecord = [
    'run_id' => 'RUN-AL257-ORIGINAL',
    'workflow_id' => $workflow['workflow_id'],
    'workflow_sha256' => $workflow['definition_sha256'],
];
$request = [
    'schema_id' => 'ithink.independent-replay-request',
    'schema_version' => '1.0.0',
    'request_id' => 'IRR-AL257-001',
    'experiment_id' => $experimentId,
    'human_approval_required' => true,
    'workflow' => $workflow,
    'original_record' => $originalRecord,
    'execution_authorized' => false,
    'workflow_executed' => false,
    'replay_attempted' => false,
];
$request['request_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson($request));

$targetDigest = hash('sha256', 'target-manifest-fixture');
$report = [
    'schema_id' => 'ithink.replay-node-admission',
    'schema_version' => '1.0.0',
    'gate_version' => 'AL-256-PHP-0.1.0',
    'status' => 'AL256_ADMISSION_ASSESSED',
    'request_sha256' => $request['request_sha256'],
    'target_environment_id' => 'ENV-AL257-TARGET',
    'target_manifest_sha256' => $targetDigest,
    'admission_status' => 'HUMAN_REVIEW_REQUIRED',
    'human_approval' => [
        'required' => true,
        'decision' => 'NOT_RECORDED',
        'authorization_granted' => false,
        'signature_verified' => false,
    ],
    'approval_request' => [
        'schema_id' => 'ithink.replay-human-review-request',
        'schema_version' => '1.0.0',
        'request_sha256' => $request['request_sha256'],
        'target_environment_id' => 'ENV-AL257-TARGET',
        'target_manifest_sha256' => $targetDigest,
        'allowed_decisions' => ['APPROVE', 'REJECT', 'REQUEST_MORE_EVIDENCE'],
        'execution_authorized' => false,
    ],
    'claims' => [
        'source_request_reverified' => true,
        'workflow_executed' => false,
        'human_authorization_granted' => false,
        'reproduction_established' => false,
    ],
];
$report['report_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson($report));

$rootKeypair = sodium_crypto_sign_keypair();
$rootSecret = sodium_crypto_sign_secretkey($rootKeypair);
$rootPublic = sodium_crypto_sign_publickey($rootKeypair);
$signerKeypair = sodium_crypto_sign_keypair();
$signerSecret = sodium_crypto_sign_secretkey($signerKeypair);
$signerPublic = sodium_crypto_sign_publickey($signerKeypair);

$certificateClaims = [
    'schema_id' => 'ithink.human-approval-certificate',
    'schema_version' => '1.0.0',
    'certificate_id' => 'CERT-AL257-001',
    'subject_id' => 'person:reviewer-001',
    'key_id' => 'key:reviewer-001',
    'public_key_base64' => base64_encode($signerPublic),
    'roles' => ['REPLAY_APPROVER'],
    'permissions' => ['ithink.replay.approve'],
    'allowed_experiment_ids' => [$experimentId],
    'allowed_workflow_ids' => [$workflow['workflow_id']],
    'allowed_target_environment_ids' => ['ENV-AL257-TARGET'],
    'valid_from' => $now->modify('-60 seconds')->format('Y-m-d\TH:i:s\Z'),
    'valid_until' => $now->modify('+3600 seconds')->format('Y-m-d\TH:i:s\Z'),
];
$certificate = [
    'claims' => $certificateClaims,
    'signature_base64' => base64_encode(sodium_crypto_sign_detached(
        ReplayPlanValidator::canonicalJson($certificateClaims),
        $rootSecret
    )),
];

$decisionClaims = [
    'schema_id' => 'ithink.human-replay-decision',
    'schema_version' => '1.0.0',
    'decision_id' => 'DECISION-AL257-0001',
    'subject_id' => 'person:reviewer-001',
    'key_id' => 'key:reviewer-001',
    'decision' => 'APPROVE',
    'issued_at' => $nowText,
    'expires_at' => $now->modify('+300 seconds')->format('Y-m-d\TH:i:s\Z'),
    'nonce' => bin2hex(random_bytes(32)),
    'reason' => 'Synthetic fixture approval for one replay only',
    'request_sha256' => $request['request_sha256'],
    'admission_report_sha256' => $report['report_sha256'],
    'target_manifest_sha256' => $targetDigest,
    'target_environment_id' => 'ENV-AL257-TARGET',
    'experiment_id' => $experimentId,
    'workflow_id' => $workflow['workflow_id'],
    'workflow_sha256' => $workflow['definition_sha256'],
    'action' => 'INDEPENDENT_REPLAY_ONCE',
    'max_attempts' => 1,
];
$decisionEnvelope = [
    'claims' => $decisionClaims,
    'signature_base64' => base64_encode(sodium_crypto_sign_detached(
        ReplayPlanValidator::canonicalJson($decisionClaims),
        $signerSecret
    )),
];

$approval = new HumanApprovalRecord($ledger, base64_encode($rootPublic));
$input = [
    'admission_report' => $report,
    'replay_request' => $request,
    'signer_certificate' => $certificate,
    'decision_envelope' => $decisionEnvelope,
];
$result = $approval->verifyAndRecord($input);
al257Check(($result['status'] ?? null) === 'AL257_HUMAN_DECISION_RECORDED', 'valid root-certified human approval is recorded');
al257Check(($result['human_approval_status'] ?? null) === 'APPROVED_REVOCATION_UNCHECKED', 'APPROVE decision is preserved as human approval');
al257Check(($result['execution_authorized'] ?? null) === false, 'human approval does not authorize executor');
al257Check(($result['replay_attempted'] ?? null) === false, 'recording approval does not attempt replay');
al257Check(($result['claims']['decision_scope_bound_to_exact_admission_report'] ?? null) === true, 'decision is bound to exact admission report');

$duplicate = $approval->verifyAndRecord($input);
al257Check(($duplicate['error'] ?? null) === 'AL257_DECISION_NONCE_ALREADY_USED', 'one-time nonce cannot be recorded twice');

$tamperedSignatureInput = $input;
$tamperedSignatureInput['decision_envelope']['signature_base64'] = base64_encode(random_bytes(SODIUM_CRYPTO_SIGN_BYTES));
$tamperedSignature = $approval->verifyAndRecord($tamperedSignatureInput);
al257Check(($tamperedSignature['error'] ?? null) === 'AL257_DECISION_SIGNATURE_INVALID', 'invalid decision signature is rejected');

$tamperedReportInput = $input;
$tamperedReportInput['admission_report']['target_environment_id'] = 'ENV-ATTACKER';
$tamperedReport = $approval->verifyAndRecord($tamperedReportInput);
al257Check(($tamperedReport['error'] ?? null) === 'AL257_ADMISSION_REPORT_NOT_VERIFIED', 'tampered admission report is rejected');

$wrongRootApproval = new HumanApprovalRecord($ledger, base64_encode(random_bytes(SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES)));
$wrongRoot = $wrongRootApproval->verifyAndRecord($input);
al257Check(($wrongRoot['error'] ?? null) === 'AL257_SIGNER_CERTIFICATE_NOT_TRUSTED', 'certificate not signed by pinned root is rejected');

$ledgerCheck = $ledger->verifyIntegrity($experimentId);
al257Check(($ledgerCheck['status'] ?? null) === 'AL182_INTEGRITY_VERIFIED_LOCAL', 'recorded human decision preserves AL-182 hash-chain integrity');

echo "AL-257 human approval record harness: 11 assertions authored; NOT RUN.\n";
