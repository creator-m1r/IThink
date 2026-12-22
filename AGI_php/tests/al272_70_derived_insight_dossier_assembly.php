<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\DerivedInsightDossierAssemblyService;
use IThink\AgiPhp\Analysis\DerivedInsightDossierValidator;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27270Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-70 TEST FAIL: ' . $message);
    }
}

function al27270Dossier(string $recordId, int $revision, string $hash, string $owner = 'memory_core'): array
{
    $ref = [
        'owner_id' => $owner,
        'object_type' => 'evidence_record',
        'stable_id' => $recordId,
        'revision_id' => 1,
    ];
    return [
        'dossier_schema_version' => '1.0.0',
        'dossier_id' => 'AL27270-DID-1',
        'dossier_revision' => $revision,
        'question' => 'Which mechanism could explain the observation?',
        'target_claim' => 'A candidate mechanism may explain the observation under a bounded scope.',
        'knowledge_snapshot' => [
            'snapshot_id' => 'AL27270-SNAPSHOT-1',
            'snapshot_revision' => 1,
            'content_hash' => hash('sha256', 'snapshot'),
        ],
        'inputs' => [[
            'input_id' => 'INPUT-1',
            'object_ref' => $ref,
            'content_hash' => $hash,
            'epistemic_type' => 'OBSERVATION',
            'role' => 'premise',
            'source_refs' => ['SOURCE-1'],
            'metadata' => ['fixture' => true],
        ]],
        'nodes' => [
            [
                'node_id' => 'NODE-INPUT-1',
                'node_type' => 'persisted_input',
                'epistemic_type' => 'OBSERVATION',
                'object_ref' => $ref,
                'content_hash' => $hash,
                'scope_status' => 'UNKNOWN',
                'schema_version' => '1.0.0',
            ],
            [
                'node_id' => 'NODE-CANDIDATE-1',
                'node_type' => 'candidate_explanation',
                'epistemic_type' => 'DERIVED_INSIGHT_CANDIDATE',
                'candidate_local' => true,
                'scope_status' => 'UNKNOWN',
                'schema_version' => '1.0.0',
            ],
        ],
        'edges' => [[
            'edge_id' => 'EDGE-1',
            'from_node_id' => 'NODE-INPUT-1',
            'to_node_id' => 'NODE-CANDIDATE-1',
            'edge_type' => 'DERIVED_FROM',
            'epistemic_type' => 'INFERENCE_STEP',
            'derivation_step_id' => 'STEP-1',
            'supporting_refs' => ['INPUT-1'],
            'context' => ['scope_status' => 'UNKNOWN'],
            'schema_version' => '1.0.0',
        ]],
        'derivation_steps' => [[
            'step_id' => 'STEP-1',
            'inference_kind' => 'ABDUCTIVE',
            'premise_node_ids' => ['NODE-INPUT-1'],
            'output_node_id' => 'NODE-CANDIDATE-1',
            'procedure_ref' => 'AL-272-67:abductive-explanation',
            'procedure_version' => '1.0.0',
            'transformation' => 'Generate a defeasible explanation candidate from the declared premise.',
            'assumptions' => [],
            'preconditions' => ['Premise provenance is pinned.'],
            'scope' => ['status' => 'UNKNOWN'],
            'required_validation_owner' => 'AL-131',
            'validation_state' => 'PENDING',
            'uncertainty_propagation' => ['owner' => 'AL-107', 'status' => 'NOT_PERFORMED'],
            'expected_invariants' => ['Input epistemic status is preserved.'],
            'known_failure_modes' => ['Alternative explanations may remain viable.'],
            'required_test' => 'Compare predictions and falsifiers against alternatives.',
        ]],
        'assumptions' => [],
        'alternatives' => [],
        'residuals' => [],
        'scope' => ['status' => 'UNKNOWN'],
        'predictions' => [],
        'falsifiers' => [],
        'owner_reviews' => [],
        'uncertainty' => ['status' => 'NOT_ASSESSED'],
        'limitations' => [],
        'lifecycle_status' => 'CANDIDATE',
        'content_hash_algorithm' => 'sha256',
    ];
}

$schemaPath = dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql';
$schema = file_get_contents($schemaPath);
if (!is_string($schema) || $schema === '') {
    throw new RuntimeException('AL-272-70 TEST FAIL: Memory Core schema is unavailable');
}
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$memory = new MemoryRepository($pdo);
$input = $memory->storeRecord([
    'record_id' => 'AL27270-INPUT-1',
    'namespace' => 'al27270-fixtures',
    'record_type' => 'evidence_record',
    'logical_key' => 'input-1',
    'title' => 'Exact source evidence',
    'content' => ['observation' => 'fixture'],
    'status' => 'candidate',
    'created_by' => 'al27270-test',
]);
$hash = (string) $input['content_hash'];
$input2 = $memory->storeRecord([
    'record_id' => 'AL27270-INPUT-2',
    'namespace' => 'al27270-fixtures',
    'record_type' => 'evidence_record',
    'logical_key' => 'input-2',
    'title' => 'Second exact source evidence',
    'content' => ['observation' => 'second fixture'],
    'status' => 'candidate',
    'created_by' => 'al27270-test',
]);
$hash2 = (string) $input2['content_hash'];
$validator = new DerivedInsightDossierValidator();
$service = new DerivedInsightDossierAssemblyService($validator, $memory);
$dossier = al27270Dossier('AL27270-INPUT-1', 1, $hash);
$before = $dossier;
$context = [
    'namespace' => 'al27270-fixtures',
    'title' => 'Candidate derived insight dossier',
    'expected_current_version' => 0,
    'created_by' => 'al27270-test',
    'change_reason' => 'first_assembly',
];

$result = $service->assembleAndPersist($dossier, $context);
al27270Check($dossier === $before, 'assembly does not mutate caller dossier');
al27270Check($result['status'] === 'ASSEMBLED_AND_PERSISTED', 'valid dossier is assembled and persisted');
al27270Check($result['validation']['status'] === 'STRUCTURALLY_VALID', 'validator report is returned without scientific upgrade');
al27270Check($result['persistence']['status'] === 'CREATED', 'first write is created by Memory Core');
al27270Check($result['persistence']['verified'] === true, 'Memory Core read-back receipt is preserved');
al27270Check($result['relation_count'] === 1, 'one exact input yields one relation projection');
al27270Check($result['canonical_sha256'] === hash('sha256', MemoryRepository::encodeCanonical($dossier)), 'assembly hash equals persisted canonical envelope hash');
al27270Check($result['scientific_validation'] === 'NOT_PERFORMED', 'assembly does not claim scientific validation');
al27270Check($result['canonical_promotion'] === 'NOT_PROMOTED', 'assembly does not promote canonical knowledge');
al27270Check($result['execution_authorization'] === 'NOT_AUTHORIZED', 'assembly does not authorize execution');

$stored = $memory->getRecord('AL27270-DID-1', 1);
al27270Check($stored !== null && $stored['content'] === $dossier, 'stored dossier preserves exact validated envelope');
$relationQuery = $pdo->query("SELECT relation_id,to_record_id,context_json,evidence_json FROM memory_relations WHERE from_record_id='AL27270-DID-1' AND relation_type='derived_insight_input'");
$relation = $relationQuery->fetch(PDO::FETCH_ASSOC);
al27270Check(is_array($relation), 'revision-scoped input relation exists');
$relationContext = json_decode((string) $relation['context_json'], true, 512, JSON_THROW_ON_ERROR);
$relationEvidence = json_decode((string) $relation['evidence_json'], true, 512, JSON_THROW_ON_ERROR);
al27270Check($relation['to_record_id'] === 'AL27270-INPUT-1', 'relation points to exact input record');
al27270Check($relationContext['object_ref']['revision_id'] === 1, 'relation pins exact source revision');
al27270Check($relationContext['input_content_hash'] === $hash, 'relation preserves exact input content hash');
al27270Check($relationContext['epistemic_type'] === 'OBSERVATION', 'relation preserves epistemic type');
al27270Check($relationContext['role'] === 'premise', 'relation preserves declared input role');
al27270Check($relationContext['node_id'] === 'NODE-INPUT-1', 'relation binds unique persisted graph node');
al27270Check($relationContext['dossier_revision'] === 1, 'relation is scoped to dossier revision');
$firstRelationId = (string) $relation['relation_id'];
al27270Check($relationEvidence['source_refs'] === ['SOURCE-1'], 'source reference metadata is preserved without reinterpretation');

$retryContext = $context;
$retryContext['expected_current_version'] = 1;
$retry = $service->assembleAndPersist($dossier, $retryContext);
al27270Check($retry['status'] === 'ASSEMBLED_AND_PERSISTED', 'identical assembly retry returns service receipt');
al27270Check($retry['persistence']['status'] === 'UNCHANGED', 'identical assembly retry is idempotent');
al27270Check($retry['persistence']['version_no'] === 1, 'idempotent retry does not append a version');
al27270Check($retry['persistence']['relation_count'] === 1, 'idempotent retry confirms exact relation set');
$retryRelation = $pdo->query("SELECT relation_id FROM memory_relations WHERE from_record_id='AL27270-DID-1' AND relation_type='derived_insight_input'")->fetchColumn();
al27270Check($retryRelation === $firstRelationId, 'idempotent replay preserves deterministic relation identity');

$wrongLifecycle = $dossier;
$wrongLifecycle['lifecycle_status'] = 'GRAPH_VALIDATED_STRUCTURALLY';
$lifecycleResult = $service->assembleAndPersist($wrongLifecycle, $retryContext);
al27270Check($lifecycleResult['status'] === 'ASSEMBLY_REJECTED', 'validator-safe non-candidate lifecycle is rejected by persistence adapter gate');
al27270Check($lifecycleResult['code'] === 'DID_ASSEMBLY_LIFECYCLE_MUST_REMAIN_CANDIDATE', 'candidate-only persistence boundary has a stable code');

$conflictingReplay = $dossier;
$conflictingReplay['question'] = 'A different question under the same dossier revision';
$conflict = $service->assembleAndPersist($conflictingReplay, $retryContext);
al27270Check($conflict['status'] === 'ASSEMBLY_REJECTED', 'same-revision changed content is rejected before repository write');
al27270Check($conflict['code'] === 'DID_ASSEMBLY_EXISTING_REVISION_CONTENT_CONFLICT', 'same-revision content conflict has a stable code');
al27270Check($memory->getRecord('AL27270-DID-1', 2) === null, 'conflicting replay does not silently append a new version');

$bad = $dossier;
unset($bad['target_claim']);
$rejected = $service->assembleAndPersist($bad, $context);
al27270Check($rejected['status'] === 'VALIDATION_REJECTED', 'invalid dossier is rejected before persistence');
al27270Check($rejected['persistence'] === 'NOT_ATTEMPTED', 'validation rejection never invokes persistence');
al27270Check($memory->getRecord('AL27270-DID-1', 2) === null, 'invalid dossier creates no second revision');

$external = al27270Dossier('AL27270-INPUT-1', 1, $hash, 'AL-050');
$external['dossier_id'] = 'AL27270-DID-EXT';
$externalContext = $context;
$externalContext['expected_current_version'] = 0;
$externalResult = $service->assembleAndPersist($external, $externalContext);
al27270Check($externalResult['status'] === 'OWNER_ADAPTER_REQUIRED', 'external owner is routed to a future explicit adapter');
al27270Check($externalResult['required_owners'] === ['AL-050'], 'external owner identity is reported exactly');
al27270Check($externalResult['persistence'] === 'NOT_ATTEMPTED', 'unsupported owner prevents partial persistence');

$ambiguous = $dossier;
$ambiguous['dossier_id'] = 'AL27270-DID-AMBIG';
$ambiguousNode = $ambiguous['nodes'][0];
$ambiguousNode['node_id'] = 'NODE-INPUT-ALIAS';
$ambiguous['nodes'][] = $ambiguousNode;
$ambiguousResult = $service->assembleAndPersist($ambiguous, $externalContext);
al27270Check($ambiguousResult['status'] === 'ASSEMBLY_REJECTED', 'ambiguous input-node mapping is rejected');
al27270Check($ambiguousResult['code'] === 'DID_ASSEMBLY_INPUT_NODE_MAPPING_AMBIGUOUS', 'ambiguous mapping has a stable error code');

$badVersionContext = $context;
$badVersionContext['expected_current_version'] = 4;
$badVersion = $service->assembleAndPersist($dossier, $badVersionContext);
al27270Check($badVersion['status'] === 'ASSEMBLY_REJECTED', 'skipped expected version is rejected before repository call');
al27270Check($badVersion['code'] === 'DID_ASSEMBLY_STALE_EXPECTED_VERSION', 'stale expected version has a distinct stable code');

$missingInput = al27270Dossier('AL27270-NONEXISTENT-INPUT', 1, str_repeat('a', 64));
$missingInput['dossier_id'] = 'AL27270-DID-MISSING';
$missingRejected = false;
try {
    $service->assembleAndPersist($missingInput, $context);
} catch (InvalidArgumentException $error) {
    $missingRejected = str_contains($error->getMessage(), 'DID_EXACT_INPUT_REVISION_NOT_FOUND');
}
al27270Check($missingRejected, 'repository refuses missing exact input revision');
al27270Check($memory->getRecord('AL27270-DID-1', 2) === null, 'missing input leaves dossier history unchanged');

$invalidContextRejected = false;
try {
    $service->assembleAndPersist($dossier, ['namespace' => 'al27270-fixtures', 'title' => 'Missing expected version']);
} catch (InvalidArgumentException $error) {
    $invalidContextRejected = str_contains($error->getMessage(), 'DID_ASSEMBLY_CONTEXT_FIELD_MISSING:expected_current_version');
}
al27270Check($invalidContextRejected, 'expected current version is a mandatory explicit assembly input');

$nextRevision = $dossier;
$nextRevision['dossier_revision'] = 2;
$nextRevision['question'] = 'Which revised mechanism could explain the observation?';
$ref2 = [
    'owner_id' => 'memory_core',
    'object_type' => 'evidence_record',
    'stable_id' => 'AL27270-INPUT-2',
    'revision_id' => 1,
];
$nextRevision['inputs'][] = [
    'input_id' => 'INPUT-2',
    'object_ref' => $ref2,
    'content_hash' => $hash2,
    'epistemic_type' => 'OBSERVATION',
    'role' => 'corroborating_input',
    'source_refs' => ['SOURCE-2'],
];
$nextRevision['nodes'][] = [
    'node_id' => 'NODE-INPUT-2',
    'node_type' => 'persisted_input',
    'epistemic_type' => 'OBSERVATION',
    'object_ref' => $ref2,
    'content_hash' => $hash2,
    'scope_status' => 'UNKNOWN',
    'schema_version' => '1.0.0',
];
$nextRevision['derivation_steps'][0]['premise_node_ids'][] = 'NODE-INPUT-2';
$nextRevision['edges'][] = [
    'edge_id' => 'EDGE-2',
    'from_node_id' => 'NODE-INPUT-2',
    'to_node_id' => 'NODE-CANDIDATE-1',
    'edge_type' => 'DERIVED_FROM',
    'epistemic_type' => 'INFERENCE_STEP',
    'derivation_step_id' => 'STEP-1',
    'supporting_refs' => ['INPUT-2'],
    'context' => ['scope_status' => 'UNKNOWN'],
    'schema_version' => '1.0.0',
];
$nextContext = $context;
$nextContext['expected_current_version'] = 1;
$nextContext['change_reason'] = 'second_dossier_revision';
$revised = $service->assembleAndPersist($nextRevision, $nextContext);
al27270Check($revised['status'] === 'ASSEMBLED_AND_PERSISTED', 'next dossier revision is assembled and persisted');
al27270Check($revised['persistence']['status'] === 'REVISED', 'Memory Core appends the expected next version');
al27270Check($revised['persistence']['version_no'] === 2, 'dossier revision two maps to Memory Core version two');
al27270Check($revised['relation_count'] === 2, 'multi-input revision assembles both exact inputs');
al27270Check($revised['persistence']['relation_count'] === 2, 'atomic repository receipt confirms both input projections');
al27270Check($memory->getRecord('AL27270-DID-1', 2)['content'] === $nextRevision, 'second revision preserves exact dossier envelope');
$revisionTwoRows = [];
foreach ($pdo->query("SELECT relation_id,to_record_id,context_json FROM memory_relations WHERE from_record_id='AL27270-DID-1' AND relation_type='derived_insight_input'")->fetchAll(PDO::FETCH_ASSOC) as $relationRow) {
    $contextRow = json_decode((string) $relationRow['context_json'], true, 512, JSON_THROW_ON_ERROR);
    if (($contextRow['dossier_revision'] ?? null) === 2) $revisionTwoRows[$relationRow['to_record_id']] = $contextRow;
}
al27270Check(count($revisionTwoRows) === 2, 'second revision retains a complete two-input relation projection set');
al27270Check(($revisionTwoRows['AL27270-INPUT-2']['input_content_hash'] ?? null) === $hash2, 'second input relation preserves its exact content hash');
al27270Check(($revisionTwoRows['AL27270-INPUT-2']['node_id'] ?? null) === 'NODE-INPUT-2', 'second input relation binds its unique graph node');
$secondRelationId = null;
foreach ($pdo->query("SELECT relation_id,context_json FROM memory_relations WHERE from_record_id='AL27270-DID-1' AND relation_type='derived_insight_input'")->fetchAll(PDO::FETCH_ASSOC) as $relationRow) {
    $contextRow = json_decode((string) $relationRow['context_json'], true, 512, JSON_THROW_ON_ERROR);
    if (($contextRow['dossier_revision'] ?? null) === 2) $secondRelationId = $relationRow['relation_id'];
}
al27270Check(is_string($secondRelationId) && $secondRelationId !== $firstRelationId, 'new dossier revision receives a distinct deterministic relation identity');

echo "AL-272-70: " . 48 . " assertions authored; execution status NOT_RUN.\n";
