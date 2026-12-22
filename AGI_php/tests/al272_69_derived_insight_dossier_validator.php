<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\DerivedInsightDossierValidator;

function al27269Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-69 TEST FAIL: ' . $message);
    }
}

function al27269HasCode(array $report, string $code): bool
{
    foreach ($report['violations'] as $violation) {
        if ($violation['code'] === $code) return true;
    }
    return false;
}

function al27269Dossier(): array
{
    $hash = hash('sha256', '{"observation":"fixture"}');
    $ref = [
        'owner_id' => 'memory_core',
        'object_type' => 'evidence_record',
        'stable_id' => 'AL27269-INPUT-1',
        'revision_id' => 1,
    ];
    return [
        'dossier_schema_version' => '1.0.0',
        'dossier_id' => 'AL27269-DID-1',
        'dossier_revision' => 1,
        'question' => 'Which mechanism could explain the observation?',
        'target_claim' => 'A candidate mechanism may explain the observation under a bounded scope.',
        'knowledge_snapshot' => [
            'snapshot_id' => 'AL27269-SNAPSHOT-1',
            'snapshot_revision' => 1,
            'content_hash' => hash('sha256', 'snapshot'),
        ],
        'inputs' => [[
            'input_id' => 'INPUT-1',
            'object_ref' => $ref,
            'content_hash' => $hash,
            'epistemic_type' => 'OBSERVATION',
            'role' => 'premise',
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
        'lifecycle_status' => 'GRAPH_VALIDATED_STRUCTURALLY',
        'content_hash_algorithm' => 'sha256',
    ];
}

$validator = new DerivedInsightDossierValidator();
$valid = al27269Dossier();
$beforeValidation = $valid;
$report = $validator->validate($valid);
al27269Check($valid === $beforeValidation, 'validator does not mutate the caller dossier');
al27269Check($report['valid'] === true, 'complete candidate envelope is structurally valid');
al27269Check($validator->validate($valid) === $report, 'identical input produces a byte-for-byte equivalent report');
al27269Check($report['persistable'] === true, 'valid candidate is eligible for downstream persistence gate');
al27269Check($report['status'] === 'STRUCTURALLY_VALID', 'valid status is deterministic');
al27269Check(is_string($report['canonical_sha256']) && strlen($report['canonical_sha256']) === 64, 'canonical SHA-256 is returned');
al27269Check($report['scientific_validation'] === 'NOT_PERFORMED', 'validator does not claim scientific validation');
al27269Check($report['canonical_promotion'] === 'NOT_PROMOTED', 'validator never promotes canonical knowledge');
al27269Check($report['execution_authorization'] === 'NOT_AUTHORIZED', 'validator never authorizes execution');

$reordered = [];
foreach (array_reverse(array_keys($valid)) as $key) $reordered[$key] = $valid[$key];
$reorderedReport = $validator->validate($reordered);
al27269Check($reorderedReport['canonical_sha256'] === $report['canonical_sha256'], 'canonical hash is independent of associative key order');

$bad = $valid;
$bad['dossier_schema_version'] = '9.0.0';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_SCHEMA_VERSION_UNSUPPORTED'), 'unsupported schema version is rejected');

$bad = $valid;
$bad['knowledge_snapshot']['snapshot_revision'] = 'latest';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_SNAPSHOT_REVISION_INVALID'), 'knowledge snapshot must pin a positive exact revision');

$bad = $valid;
$bad['knowledge_snapshot']['content_hash'] = 'unsealed';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_SNAPSHOT_HASH_INVALID'), 'knowledge snapshot must carry a SHA-256 content hash');

$bad = $valid;
$bad['knowledge_snapshot']['unregistered_snapshot_field'] = true;
al27269Check(al27269HasCode($validator->validate($bad), 'DID_UNKNOWN_FIELD'), 'unknown knowledge snapshot field is rejected');

$bad = $valid;
$bad['unexpected_authority'] = true;
$unknownReport = $validator->validate($bad);
al27269Check(al27269HasCode($unknownReport, 'DID_UNKNOWN_FIELD'), 'unknown top-level field is rejected');
al27269Check(count($unknownReport['unknown_fields']) === 1, 'unknown field is exposed separately in report');

$bad = $valid;
$bad['inputs'][0]['object_ref']['revision_id'] = 'current';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_OBJECT_REF_REVISION_NOT_EXACT'), 'floating ObjectRef revision is rejected');

$bad = $valid;
$bad['inputs'][0]['object_ref']['stable_id'] = "\xB1\x31";
al27269Check(al27269HasCode($validator->validate($bad), 'DID_OBJECT_REF_UTF8_INVALID'), 'invalid UTF-8 in exact ObjectRef is reported instead of escaping the validator');

$bad = $valid;
$bad['inputs'][0]['object_ref']['unregistered_ref_field'] = 'x';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_UNKNOWN_FIELD'), 'unknown ObjectRef field is rejected');

$bad = $valid;
$bad['nodes'][0]['object_ref']['unregistered_ref_field'] = "\xB1\x31";
al27269Check(al27269HasCode($validator->validate($bad), 'DID_UNKNOWN_FIELD'), 'invalid unknown node ObjectRef field is rejected without re-canonicalization');

$bad = $valid;
$bad['inputs'][0]['content_hash'] = str_repeat('0', 64);
$bad['nodes'][0]['content_hash'] = str_repeat('0', 64);
al27269Check(al27269HasCode($validator->validate($bad), 'DID_NODE_INPUT_HASH_MISMATCH') === false, 'node and input envelope hashes remain internally consistent');
al27269Check($validator->validate($bad)['valid'] === true, 'external hash resolution is explicitly outside this pure structural validator');

$bad = $valid;
$bad['nodes'][1]['epistemic_type'] = 'VALIDATED_RESULT';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_CANDIDATE_NODE_CANNOT_CLAIM_VALIDATED_RESULT'), 'task-local candidate cannot self-assert validated status');

$bad = $valid;
$bad['nodes'][1]['candidate_local'] = false;
al27269Check(al27269HasCode($validator->validate($bad), 'DID_NODE_ORIGIN_AMBIGUOUS'), 'node without exact reference or candidate-local declaration is rejected');

$bad = $valid;
$bad['nodes'][1]['node_id'] = 'NODE-INPUT-1';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_NODE_ID_INVALID_OR_DUPLICATE'), 'duplicate node identity is rejected');

$bad = $valid;
$bad['nodes'][1]['scope_status'] = null;
al27269Check(al27269HasCode($validator->validate($bad), 'DID_NODE_SCOPE_UNDECLARED'), 'node without scope or explicit UNKNOWN is rejected');

$bad = $valid;
$bad['edges'][0]['to_node_id'] = 'NODE-NOT-FOUND';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_EDGE_ENDPOINT_UNKNOWN'), 'dangling graph endpoint is rejected');

$bad = $valid;
$bad['edges'][0]['edge_type'] = 'CAUSES';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_EDGE_TYPE_INVALID'), 'edge type outside vocabulary is rejected');

$bad = $valid;
$bad['edges'][] = $bad['edges'][0];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_EDGE_ID_INVALID_OR_DUPLICATE'), 'duplicate edge identity is rejected');

$bad = $valid;
$bad['derivation_steps'][0]['premise_node_ids'] = ['MISSING-NODE'];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_STEP_PREMISE_NODE_UNKNOWN'), 'missing derivation premise is rejected');

$bad = $valid;
$bad['derivation_steps'][0]['output_node_id'] = 'MISSING-NODE';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_STEP_OUTPUT_NODE_UNKNOWN'), 'missing derivation output is rejected');

$bad = $valid;
$bad['derivation_steps'][0]['inference_kind'] = 'MAGIC';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_INFERENCE_KIND_INVALID'), 'unknown inference kind is rejected');

$bad = $valid;
$bad['nodes'][1]['epistemic_type'] = ['MALFORMED'];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_NODE_EPISTEMIC_TYPE_INVALID'), 'malformed epistemic type is reported without a PHP type error');

$bad = $valid;
$bad['derivation_steps'][0]['premise_node_ids'] = 'not-a-list';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_STEP_PREMISES_INVALID'), 'malformed premise collection is rejected without unsafe graph traversal');

$bad = $valid;
$bad['derivation_steps'][0]['required_validation_owner'] = 'AL-999';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_SPECIALIST_VALIDATION_OWNER_MISMATCH') === false, 'abductive owner routing remains an explicit non-hardcoded review contract');

$bad = $valid;
$bad['derivation_steps'][0]['inference_kind'] = 'STATISTICAL';
$bad['derivation_steps'][0]['required_validation_owner'] = 'AL-999';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_SPECIALIST_VALIDATION_OWNER_MISMATCH'), 'statistical inference routes to its canonical owner');

$bad = $valid;
$bad['nodes'][1]['epistemic_type'] = 'FORMAL_RESULT';
$bad['derivation_steps'][0]['inference_kind'] = 'HEURISTIC';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_FORMAL_RESULT_NOT_OWNER_VALIDATED'), 'heuristic inference cannot claim formal proof result');

$bad = $valid;
$bad['derivation_steps'][0]['transformation'] = '';
$bad['lifecycle_status'] = 'INCOMPLETE_CANDIDATE_STORED';
$incomplete = $validator->validate($bad);
al27269Check($incomplete['valid'] === true, 'safe incomplete candidate can pass structural gate');
al27269Check($incomplete['persistable'] === true, 'explicitly incomplete candidate may be retained for review');
al27269Check($incomplete['structurally_complete'] === false, 'missing derivation obligation remains visible');
al27269Check(count($incomplete['incomplete_obligations']) > 0, 'missing obligations are reported with paths');

$bad['lifecycle_status'] = 'CANDIDATE_STORED';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_INCOMPLETE_STATUS_NOT_DECLARED'), 'incomplete candidate cannot be mislabeled complete');

$bad = $valid;
$bad['lifecycle_status'] = 'ACCEPTED';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_LIFECYCLE_STATUS_FORBIDDEN'), 'accepted lifecycle status is forbidden');

$bad = $valid;
$bad['lifecycle_status'] = 'REJECTED_BEFORE_PERSISTENCE';
$rejected = $validator->validate($bad);
al27269Check($rejected['valid'] === false && $rejected['persistable'] === false, 'rejected-before-persistence lifecycle cannot be persisted');

$bad = $valid;
$bad['nodes'][] = $bad['nodes'][1];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_NODE_ID_INVALID_OR_DUPLICATE'), 'duplicate node identity remains rejected across additional rows');

$limited = $validator->validate($valid, ['max_nodes' => 1]);
al27269Check(al27269HasCode($limited, 'DID_RESOURCE_COLLECTION_LIMIT_EXCEEDED'), 'node collection limit is enforced');

$limited = $validator->validate($valid, ['max_payload_bytes' => 32]);
al27269Check(al27269HasCode($limited, 'DID_RESOURCE_PAYLOAD_LIMIT_EXCEEDED'), 'payload byte budget is enforced before persistence');

$limited = $validator->validate($valid, ['max_nesting_depth' => 2]);
al27269Check(al27269HasCode($limited, 'DID_RESOURCE_NESTING_LIMIT_EXCEEDED'), 'nesting depth budget is enforced');

$bad = $valid;
$bad['unknown_payload'] = "\xB1\x31";
unset($bad['unknown_payload']);
$bad['question'] = "\xB1\x31";
al27269Check(al27269HasCode($validator->validate($bad), 'DID_CANONICAL_SERIALIZATION_FAILED'), 'invalid UTF-8 cannot enter canonical dossier bytes');

$bad = $valid;
$bad['assumptions'] = [[
    'assumption_id' => 'A-1',
    'statement' => 'Assumed condition.',
    'epistemic_type' => 'OBSERVATION',
]];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_ASSUMPTION_EPISTEMIC_TYPE_INVALID'), 'assumption cannot be relabeled as observation');

$bad = $valid;
$bad['assumptions'] = [[
    'assumption_id' => 'A-1',
    'statement' => 'Assumed condition.',
]];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_REQUIRED_FIELD_MISSING'), 'assumption epistemic type must be explicit');

$bad = $valid;
$bad['alternatives'] = [
    ['alternative_id'=>'ALT-1','description'=>'Alternative A','status'=>'OPEN','scope'=>['status'=>'UNKNOWN'],'evidence_refs'=>['E-1']],
    ['alternative_id'=>'ALT-1','description'=>'Alternative B','status'=>'OPEN','scope'=>['status'=>'UNKNOWN'],'evidence_refs'=>['E-2']],
];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_COLLECTION_ID_INVALID_OR_DUPLICATE'), 'alternative identities must be unique');

$bad = $valid;
$bad['predictions'] = [['prediction_id'=>'P-1','statement'=>'Expected observation','scope'=>[],'test_status'=>'PENDING']];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_COLLECTION_FIELD_INVALID'), 'prediction requires a non-empty declared scope');

$bad = $valid;
$bad['owner_reviews'] = [[
    'review_id'=>'R-1','owner_id'=>'AL-272-42','review_status'=>'RECEIVED',
    'review_ref'=>['owner_id'=>'AL-272-42','object_type'=>'review','stable_id'=>'R-1','revision_id'=>'current'],
]];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_OBJECT_REF_REVISION_NOT_EXACT'), 'owner review reference must pin an exact revision');

$bad = $valid;
$bad['owner_reviews'] = [[
    'review_id'=>'R-PENDING','owner_id'=>'AL-272-42','review_status'=>'PENDING',
]];
al27269Check($validator->validate($bad)['valid'] === true, 'pending owner review does not require a fabricated review reference');

$bad['owner_reviews'][0]['review_status'] = 'RECEIVED';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_OWNER_REVIEW_REFERENCE_MISSING'), 'received owner review requires an exact review reference');

$bad = $valid;
$bad['alternatives'] = [[
    'alternative_id'=>'ALT-UNTESTED','description'=>'An untested competing explanation',
    'status'=>'UNTESTED','scope'=>['status'=>'UNKNOWN'],'evidence_refs'=>[],
]];
al27269Check($validator->validate($bad)['valid'] === true, 'untested alternative can remain explicit without invented evidence');

$bad = $valid;
$bad['inputs'][] = $bad['inputs'][0];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_DUPLICATE_INPUT_OBJECT_REF'), 'duplicate exact input ObjectRef is rejected');

$bad = $valid;
$bad['edges'][0]['derivation_step_id'] = 'STEP-MISSING';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_EDGE_DERIVATION_STEP_UNKNOWN'), 'edge cannot reference missing derivation step');

$bad = $valid;
$bad['edges'][0]['context'] = [];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_EDGE_CONTEXT_OR_SCOPE_MISSING'), 'empty edge context is not treated as a declared scope');

$bad = $valid;
$bad['edges'][0]['supporting_refs'] = [42];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_EDGE_SUPPORTING_REF_INVALID'), 'supporting references must be typed text or exact references');

$bad = $valid;
$bad['derivation_steps'][0]['procedure_ref'] = [
    'owner_id'=>'AL-272-42','object_type'=>'procedure','stable_id'=>'RULE-1','revision_id'=>'latest',
];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_OBJECT_REF_REVISION_NOT_EXACT'), 'typed procedure reference must pin an exact revision');

$bad = $valid;
$bad['nodes'][1]['epistemic_type'] = 'FORMAL_RESULT';
$bad['derivation_steps'][0]['inference_kind'] = 'DEDUCTIVE';
$bad['derivation_steps'][0]['required_validation_owner'] = 'AL-272-42';
$bad['derivation_steps'][0]['validation_state'] = 'VALIDATED_BY_OWNER';
$bad['derivation_steps'][0]['validation_ref'] = [
    'owner_id'=>'AL-272-42','object_type'=>'proof_validation','stable_id'=>'PROOF-1','revision_id'=>1,
];
al27269Check($validator->validate($bad)['valid'] === true, 'deductive formal result with exact AL-272-42 validation reference passes structural gate');

$bad['derivation_steps'][0]['validation_ref']['revision_id'] = 'current';
al27269Check(al27269HasCode($validator->validate($bad), 'DID_OBJECT_REF_REVISION_NOT_EXACT'), 'formal validation reference cannot float to current revision');

$bad = $valid;
$bad['derivation_steps'][0]['assumptions'] = ['ASSUMPTION-MISSING'];
al27269Check(al27269HasCode($validator->validate($bad), 'DID_STEP_ASSUMPTION_UNKNOWN'), 'step assumption references must resolve');

$cycle = $valid;
$cycle['nodes'] = [
    ['node_id'=>'N-A','node_type'=>'candidate','epistemic_type'=>'DERIVED_INSIGHT_CANDIDATE','candidate_local'=>true,'scope_status'=>'UNKNOWN','schema_version'=>'1.0.0'],
    ['node_id'=>'N-B','node_type'=>'candidate','epistemic_type'=>'DERIVED_INSIGHT_CANDIDATE','candidate_local'=>true,'scope_status'=>'UNKNOWN','schema_version'=>'1.0.0'],
];
$cycle['inputs'] = [];
$baseStep = $cycle['derivation_steps'][0];
$cycle['derivation_steps'] = [
    $baseStep + ['step_id'=>'S-A','premise_node_ids'=>['N-B'],'output_node_id'=>'N-A'],
    $baseStep + ['step_id'=>'S-B','premise_node_ids'=>['N-A'],'output_node_id'=>'N-B'],
];
$cycle['derivation_steps'][0]['step_id']='S-A';
$cycle['derivation_steps'][0]['premise_node_ids']=['N-B'];
$cycle['derivation_steps'][0]['output_node_id']='N-A';
$cycle['derivation_steps'][1]['step_id']='S-B';
$cycle['derivation_steps'][1]['premise_node_ids']=['N-A'];
$cycle['derivation_steps'][1]['output_node_id']='N-B';
$cycle['edges']=[];
al27269Check(al27269HasCode($validator->validate($cycle), 'DID_DERIVATION_CYCLE'), 'cyclic derivation dependency is rejected');

$multiProducerCycle = $cycle;
$multiProducerCycle['nodes'][] = [
    'node_id'=>'N-C',
    'node_type'=>'candidate',
    'epistemic_type'=>'DERIVED_INSIGHT_CANDIDATE',
    'candidate_local'=>true,
    'scope_status'=>'UNKNOWN',
    'schema_version'=>'1.0.0',
];
$alternativeProducer = $baseStep;
$alternativeProducer['step_id'] = 'S-C';
$alternativeProducer['premise_node_ids'] = ['N-C'];
$alternativeProducer['output_node_id'] = 'N-A';
$multiProducerCycle['derivation_steps'][] = $alternativeProducer;
al27269Check(al27269HasCode($validator->validate($multiProducerCycle), 'DID_DERIVATION_CYCLE'), 'cycle detection preserves all alternative producers of a premise node');

echo "AL-272-69 Derived Insight Dossier validator tests: PASS\n";
