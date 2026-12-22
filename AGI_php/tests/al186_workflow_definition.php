<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\WorkflowDefinitionValidator;

function al186WorkflowCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-186 WORKFLOW FAIL: ' . $message);
    }
}

$workflow = [
    'schema_id' => 'ithink.workflow-definition',
    'schema_version' => '1.0.0',
    'workflow_id' => 'WF-EXAMPLE-001',
    'revision' => '1',
    'definition_sha256' => str_repeat('a', 64),
    'runner' => ['id' => 'runner:php-cli', 'version' => '8.3'],
    'steps' => [
        [
            'step_id' => 'STEP-001',
            'order' => 1,
            'argv' => ['/usr/bin/php', 'scripts/analyze.php', '--input', 'data/input.csv'],
            'working_directory' => '/workspace/project',
            'timeout_seconds' => 120,
            'retry' => ['max_attempts' => 0],
            'inputs' => [['artifact_id' => 'ART-INPUT-001']],
            'outputs' => [['artifact_id' => 'ART-OUTPUT-001']],
        ],
    ],
    'inputs' => [['artifact_id' => 'ART-INPUT-001']],
    'outputs' => [['artifact_id' => 'ART-OUTPUT-001']],
    'parameters' => ['seed' => 42, 'mode' => 'deterministic'],
    'network_policy' => ['mode' => 'DISABLED', 'allowlist' => []],
    'side_effects' => [],
    'safety' => ['approval_required' => true, 'sandbox_required' => true],
];

$validator = new WorkflowDefinitionValidator();
$valid = $validator->validate($workflow);
al186WorkflowCheck($valid['status'] === 'AL186_WORKFLOW_DEFINITION_VALID', 'valid immutable workflow definition is accepted');
al186WorkflowCheck($valid['claims']['workflow_executed'] === false, 'validation never claims workflow execution');
al186WorkflowCheck($valid['claims']['workflow_safety_certified'] === false, 'structural validation never certifies execution safety');

$badDigest = $workflow;
$badDigest['definition_sha256'] = 'not-a-digest';
al186WorkflowCheck($validator->validate($badDigest)['status'] === 'AL186_WORKFLOW_DEFINITION_INVALID', 'invalid workflow digest is rejected');

$duplicateStep = $workflow;
$duplicateStep['steps'][] = $duplicateStep['steps'][0];
al186WorkflowCheck(
    in_array('STEP_ID_DUPLICATE', array_column($validator->validate($duplicateStep)['issues'], 'code'), true),
    'duplicate step IDs are rejected'
);

$badArgv = $workflow;
$badArgv['steps'][0]['argv'] = 'php script.php';
al186WorkflowCheck(
    in_array('ARGV_MUST_BE_NON_EMPTY_LIST', array_column($validator->validate($badArgv)['issues'], 'code'), true),
    'shell-like command strings are not accepted as argv arrays'
);

$nullByte = $workflow;
$nullByte['steps'][0]['argv'][1] = "script.php\0--unsafe";
al186WorkflowCheck(
    in_array('ARGV_ELEMENT_INVALID', array_column($validator->validate($nullByte)['issues'], 'code'), true),
    'NUL bytes in argv elements are rejected'
);

$badOrder = $workflow;
$badOrder['steps'][0]['order'] = 7;
al186WorkflowCheck(
    in_array('STEP_ORDER_NOT_CONTIGUOUS', array_column($validator->validate($badOrder)['issues'], 'code'), true),
    'step order must be contiguous and deterministic'
);

$badTimeout = $workflow;
$badTimeout['steps'][0]['timeout_seconds'] = 0;
al186WorkflowCheck(
    in_array('TIMEOUT_INVALID', array_column($validator->validate($badTimeout)['issues'], 'code'), true),
    'zero timeout is rejected'
);

$badRetry = $workflow;
$badRetry['steps'][0]['retry'] = ['max_attempts' => -1];
al186WorkflowCheck(
    in_array('RETRY_POLICY_INVALID', array_column($validator->validate($badRetry)['issues'], 'code'), true),
    'negative retry count is rejected'
);

$badNetwork = $workflow;
$badNetwork['network_policy']['mode'] = 'MAGIC';
al186WorkflowCheck(
    in_array('NETWORK_POLICY_MODE_INVALID', array_column($validator->validate($badNetwork)['issues'], 'code'), true),
    'unknown network policy is rejected'
);

$missingApproval = $workflow;
unset($missingApproval['safety']['approval_required']);
al186WorkflowCheck(
    in_array('SAFETY_APPROVAL_POLICY_MISSING', array_column($validator->validate($missingApproval)['issues'], 'code'), true),
    'workflow safety policy must state whether approval is required'
);

$untrackedShell = $workflow;
$untrackedShell['steps'][0]['shell_script'] = 'rm -rf /';
al186WorkflowCheck(
    in_array('UNDECLARED_SHELL_SCRIPT_FORBIDDEN', array_column($validator->validate($untrackedShell)['issues'], 'code'), true),
    'undeclared shell script field is rejected'
);

$declaredShellIncomplete = $workflow;
$declaredShellIncomplete['steps'][0]['shell'] = ['enabled' => true, 'executable' => '/bin/sh'];
al186WorkflowCheck(
    in_array('SHELL_IDENTITY_OR_SCRIPT_INCOMPLETE', array_column($validator->validate($declaredShellIncomplete)['issues'], 'code'), true),
    'shell execution requires explicit executable, version and script metadata'
);

$malformedShell = $workflow;
$malformedShell['steps'][0]['shell'] = 'sh -c';
al186WorkflowCheck(
    in_array('SHELL_POLICY_INVALID', array_column($validator->validate($malformedShell)['issues'], 'code'), true),
    'shell policy must be a structured object, not an unparsed command string'
);

$missingExecutable = $workflow;
$missingExecutable['steps'][0]['argv'][0] = '';
al186WorkflowCheck(
    in_array('EXECUTABLE_ARGUMENT_MISSING', array_column($validator->validate($missingExecutable)['issues'], 'code'), true),
    'argv must identify a non-empty executable argument'
);

$emptySteps = $workflow;
$emptySteps['steps'] = [];
al186WorkflowCheck(
    in_array('STEPS_MUST_BE_NON_EMPTY_LIST', array_column($validator->validate($emptySteps)['issues'], 'code'), true),
    'workflow cannot silently omit all steps'
);

echo "AL-186 workflow definition harness: 17 assertions authored.\n";
