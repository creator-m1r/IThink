<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Hippocampus\GitBlobShaVerifier;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;
use IThink\AgiPhp\Brain\Thalamus\CallbackProcedure;
use IThink\AgiPhp\Brain\Brainstem\InternalInvocation;
use IThink\AgiPhp\Brain\Thalamus\InternalProcedureCatalog;
use IThink\AgiPhp\Brain\Brainstem\InternalResult;
use IThink\AgiPhp\Brain\Thalamus\ProcedureRegistry;
use IThink\AgiPhp\Brain\Brainstem\UnifiedMindRuntime;

require_once dirname(__DIR__) . '/src/autoload.php';

function unifiedCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$iThinkRoot = dirname(__DIR__, 2);
$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$database = MemoryDatabase::fromPdo($pdo);
$database->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$memory = new MemoryRepository($pdo);

$registry = InternalProcedureCatalog::createRegistry();
$descriptorIds = array_column($registry->descriptors(), 'id');
foreach ([
    'core.interpret',
    'analysis.operations_research',
    'knowledge.essence_classify',
    'knowledge.graph_rings',
    'learning.corpus_partition',
    'knowledge.candidate_package_validate',
    'knowledge.sql_snapshot_scan',
    'knowledge.sql_snapshot_stage',
    'temporal.event_envelope',
    'temporal.order_resolve',
    'temporal.gap_conflict_analyze',
    'temporal.state_hypotheses',
    'temporal.compare_hypotheses',
    'planning.knowledge_gap_questions',
    'executive.depth_budget',
    'memory.shelf_classify',
    'values.evaluate_rules',
] as $requiredId) {
    unifiedCheck(in_array($requiredId, $descriptorIds, true), 'Unified registry must expose capability: ' . $requiredId);
}

$registry->register(new CallbackProcedure('test.failing_procedure', '1.0.0', [
    'title' => 'Failure fixture',
    'domain' => 'test',
], static function (InternalInvocation $invocation): InternalResult {
    throw new RuntimeException('deliberate fixture failure');
}));
$registry->register(new CallbackProcedure('test.memory_proposal', '1.0.0', [
    'title' => 'Memory proposal fixture',
    'domain' => 'test',
], static function (InternalInvocation $invocation): InternalResult {
    $value = (string) ($invocation->input['value'] ?? 'initial');
    return new InternalResult(
        status: InternalResult::STATUS_COMPLETED,
        summary: 'Fixture candidate proposal returned.',
        output: ['value' => $value],
        memoryProposals: [[
            'record_id' => 'unified-fixture-candidate-0001',
            'record_type' => 'fixture_candidate',
            'logical_key' => 'fixture-candidate',
            'title' => 'Fixture candidate',
            'status' => 'candidate',
            'review_required' => true,
            'content' => ['value' => $value, 'execution_status' => 'NOT_EXECUTABLE', 'admission_status' => 'CANDIDATE'],
        ]],
        limitations: ['Fixture output is a candidate only.'],
        verificationStatus: 'NOT_VERIFIED'
    );
}));

$runtime = null;
$registry->register(new CallbackProcedure('test.stale_context_result', '1.0.0', [
    'title' => 'Stale context result fixture',
    'domain' => 'test',
], static function (InternalInvocation $invocation) use (&$runtime): InternalResult {
    if (!$runtime instanceof UnifiedMindRuntime) {
        throw new RuntimeException('Runtime fixture is not initialized.');
    }
    // Deterministically simulate a concurrent canonical state mutation while
    // this procedure executes from its immutable invocation snapshot.
    $runtime->workingState()->addOpenQuestion(
        'fixture-concurrent-mutation',
        'Concurrent mutation during procedure execution',
        'AL-320 adversarial fixture'
    );
    return new InternalResult(
        status: InternalResult::STATUS_COMPLETED,
        summary: 'Stale-context fixture returned a candidate.',
        output: ['candidate' => 'must-not-be-integrated'],
        memoryProposals: [[
            'record_id' => 'stale-result-candidate-0001',
            'record_type' => 'fixture_candidate',
            'logical_key' => 'stale-result-candidate',
            'title' => 'Stale result candidate',
            'status' => 'candidate',
            'review_required' => true,
            'content' => ['value' => 'must-not-be-imported'],
        ]],
        evidenceRefs: ['evidence:stale-fixture'],
        limitations: ['Adversarial stale result fixture.'],
        verificationStatus: 'NOT_VERIFIED'
    );
}));

$runtime = new UnifiedMindRuntime([
    'system_id' => 'unified-test-system',
    'memoryRepository' => $memory,
    'registry' => $registry,
]);

$fixtureSql = "CREATE TABLE item (id INTEGER PRIMARY KEY, label TEXT NOT NULL);\nINSERT INTO item (id, label) VALUES (1, 'alpha');\n";
$source = [
    'origin_repository' => 'external_knowledge_source',
    'origin_commit' => str_repeat('a', 40),
    'source_path' => 'knowledge/snapshot/item.sql',
    'source_blob_sha' => (new GitBlobShaVerifier())->calculate($fixtureSql),
];
$package = [
    'format' => 'unified-candidate-transfer/1',
    'version' => 1,
    'ready' => false,
    'reviewable' => true,
    'candidate' => [
        'id' => 'fixture-candidate-001',
        'source' => [
            'url' => 'https://example.invalid/source',
            'finalUrl' => 'https://example.invalid/source/chapter-1',
            'title' => 'Fixture source',
            'author' => 'Fixture author',
            'format' => 'text',
            'extractionVersion' => 'fixture-1',
        ],
        'book' => 'Fixture book',
        'chapterPage' => 'chapter 1',
        'quote' => 'A source-grounded candidate statement.',
        'position' => ['start' => 10, 'end' => 53],
        'entities' => [['id' => 'entity-a', 'label' => 'Entity A']],
        'relations' => [['from' => 'entity-a', 'type' => 'related_to', 'to' => 'entity-b']],
        'scope' => 'fixture domain',
        'sortingRule' => 'review before admission',
        'status' => 'candidate',
        'basisRefs' => [['source' => 'fixture-source', 'locator' => 'chapter 1']],
        'decisions' => [],
    ],
];
$events = [
    ['format' => 'ithink-temporal-event-candidate/1', 'event_id' => 'event-a', 'execution_status' => 'NOT_EXECUTABLE', 'replay_status' => 'PROHIBITED', 'evidence' => [['evidence_id' => 'ev-1']]],
    ['format' => 'ithink-temporal-event-candidate/1', 'event_id' => 'event-b', 'execution_status' => 'NOT_EXECUTABLE', 'replay_status' => 'PROHIBITED', 'evidence' => [['evidence_id' => 'ev-2']]],
];
$claims = [[
    'claim_id' => 'claim-1',
    'before_event_id' => 'event-a',
    'after_event_id' => 'event-b',
    'basis' => 'reviewed source order',
    'review_status' => 'REVIEWED',
    'evidence_ids' => ['ev-1'],
]];

$cycleOne = $runtime->runCycle([
    'goal' => [
        'question' => 'Integrate one cycle through the unified cognitive runtime',
        'successCriterion' => 'all requested internal procedures return explicit candidate results',
        'errorCost' => 'низкая',
        'reversibility' => 'обратимо',
        'responsible' => 'test-suite',
        'mission' => 'Unified cognitive system verification',
    ],
    'items' => [
        ['id' => 'item-1', 'kind' => 'lemma', 'summary' => 'structured input one', 'relevance' => 2, 'urgency' => 1, 'ignoreCost' => 1],
        ['id' => 'item-2', 'kind' => 'lemma', 'summary' => 'structured input two', 'relevance' => 1, 'urgency' => 1, 'ignoreCost' => 1],
    ],
    'procedures' => [
        ['procedure_id' => 'core.interpret', 'input' => ['lemmas' => [[
            'id' => 'L-1',
            'formulation' => 'Датчик не передаёт сигнал.',
            'type' => 'O',
        ]]]],
        ['procedure_id' => 'knowledge.essence_classify', 'input' => [
            'definition' => [
                'concept_id' => 'object:table',
                'traits' => [
                    ['kind' => 'essential', 'property' => 'work_surface', 'operator' => 'exists', 'expected' => true],
                    ['kind' => 'typical', 'property' => 'leg_count', 'operator' => 'equals', 'expected' => 4],
                ],
            ],
            'observations' => [
                'work_surface' => ['status' => 'OBSERVED', 'value' => true],
                'leg_count' => ['status' => 'OBSERVED', 'value' => 3],
            ],
        ]],
        ['procedure_id' => 'knowledge.graph_rings', 'input' => [
            'operation' => 'around',
            'edges' => [
                ['from' => 'A', 'to' => 'B', 'relation' => 'is_a', 'order' => 1],
                ['from' => 'B', 'to' => 'C', 'relation' => 'part_of', 'order' => 2],
            ],
            'relation_order' => ['is_a' => 1, 'part_of' => 2],
            'seeds' => ['A'],
            'max_ring' => 2,
        ]],
        ['procedure_id' => 'learning.corpus_partition', 'input' => [
            'sources' => [[
                'source_id' => 'source-1',
                'chapters' => [
                    ['title' => 'One', 'text' => 'first chapter'],
                    ['title' => 'Two', 'text' => 'second chapter'],
                ],
            ]],
            'holdout_every' => 2,
        ]],
        ['procedure_id' => 'temporal.order_resolve', 'input' => ['events' => $events, 'claims' => $claims]],
        ['procedure_id' => 'knowledge.sql_snapshot_stage', 'input' => [
            'sql' => $fixtureSql,
            'source' => $source,
            'rights_classification' => 'RIGHTS_REVIEW_REQUIRED',
        ]],
        ['procedure_id' => 'knowledge.candidate_package_validate', 'input' => ['package' => $package]],
        ['procedure_id' => 'test.failing_procedure', 'input' => []],
        ['procedure_id' => 'missing.capability', 'input' => []],
        ['procedure_id' => 'test.stale_context_result', 'input' => []],
    ],
]);

unifiedCheck($cycleOne['format'] === UnifiedMindRuntime::CYCLE_FORMAT, 'Cycle result format must be versioned.');
unifiedCheck($cycleOne['cycle'] === 1 && $cycleOne['system_id'] === 'unified-test-system', 'Cycle must belong to the single identity.');
unifiedCheck($cycleOne['identity']['system_id'] === 'unified-test-system', 'Identity must be unified.');
unifiedCheck($cycleOne['automatic_fact_promotion'] === false && $cycleOne['external_action_authorized'] === false, 'Runtime must not promote facts or authorize external action.');
unifiedCheck($cycleOne['decision']['action'] === 'NO_EXTERNAL_ACTION', 'Cycle decision must stay non-executing.');
unifiedCheck($cycleOne['attention']['active_ids'] === ['item-1', 'item-2'], 'Workspace attention must be bounded and deterministic.');
unifiedCheck(count($cycleOne['procedures']) === 10, 'All requested procedures must be reported explicitly.');

$byId = [];
foreach ($cycleOne['procedures'] as $procedureReport) {
    $byId[$procedureReport['procedure_id']] = $procedureReport;
}
unifiedCheck($byId['core.interpret']['status'] === 'COMPLETED', 'Core interpret procedure must complete.');
unifiedCheck($byId['knowledge.essence_classify']['output']['classification']['status'] === 'MATCH', 'Essence procedure must classify candidates.');
unifiedCheck($byId['knowledge.graph_rings']['output']['result']['B']['ring'] === 1, 'Graph procedure must traverse rings.');
unifiedCheck($byId['learning.corpus_partition']['status'] === 'COMPLETED', 'Corpus partition procedure must complete with holdout.');
unifiedCheck($byId['temporal.order_resolve']['output']['resolution']['resolution_status'] === 'ORDER_TOTAL', 'Temporal ordering procedure must resolve explicit claims.');
unifiedCheck($byId['knowledge.sql_snapshot_stage']['status'] === 'COMPLETED', 'SQL snapshot staging procedure must complete.');
unifiedCheck($byId['knowledge.sql_snapshot_stage']['memory_proposals_count'] === 2, 'SQL snapshot staging must return schema and row proposals.');
unifiedCheck($byId['knowledge.sql_snapshot_stage']['memory_imported_count'] === 2, 'SQL snapshot candidates must commit to shared memory.');
unifiedCheck($byId['knowledge.candidate_package_validate']['memory_imported_count'] === 1, 'Candidate package must stage one candidate proposal.');
unifiedCheck($byId['test.failing_procedure']['status'] === 'FAILED', 'Procedure failure must be explicit and isolated.');
unifiedCheck($byId['missing.capability']['status'] === 'NOT_REGISTERED', 'Missing capability must be recorded as a gap.');
unifiedCheck($byId['test.stale_context_result']['status'] === 'STALE_CONTEXT_REJECTED', 'Stale procedure result must be quarantined.');
unifiedCheck($byId['test.stale_context_result']['memory_commit_status'] === 'NOT_ATTEMPTED', 'Quarantined proposals must not be committed.');
unifiedCheck($byId['test.stale_context_result']['memory_imported_count'] === 0, 'Quarantined proposals must not enter shared memory.');
unifiedCheck($byId['test.stale_context_result']['output'] === [], 'Quarantined raw output must not enter integrated output.');
unifiedCheck($byId['test.stale_context_result']['quarantined_result']['output']['candidate'] === 'must-not-be-integrated', 'Complete raw output remains available only in quarantine.');
unifiedCheck(count($byId['test.stale_context_result']['quarantined_result']['memory_proposals']) === 1, 'Uncommitted proposals remain available for owner reconciliation.');
unifiedCheck(strlen($byId['test.stale_context_result']['quarantined_result_sha256']) === 64, 'Complete quarantined result has a deterministic digest.');
unifiedCheck($byId['test.stale_context_result']['memory_proposals_count'] === 1, 'Quarantine report must preserve proposal count.');
unifiedCheck($memory->getRecord('stale-result-candidate-0001') === null, 'Quarantined proposal must not exist in shared memory.');
unifiedCheck(in_array('stale-procedure-result-1-9', array_column($cycleOne['open_questions'], 'id'), true), 'Stale result must create an owner-reconciliation question.');
unifiedCheck(strlen($byId['test.stale_context_result']['quarantined_output_sha256']) === 64, 'Quarantined output digest must be retained.');
unifiedCheck($byId['test.stale_context_result']['admission']['reason_code'] === 'WORKING_STATE_VERSION_MISMATCH', 'Stale result must report exact admission mismatch.');

unifiedCheck($cycleOne['memory_commit_totals']['imported_count'] === 3, 'Three candidate records must commit through one memory gateway.');
unifiedCheck($cycleOne['memory_commit_totals']['conflicted_count'] === 0, 'No conflicts expected on first cycle.');
unifiedCheck($cycleOne['checkpoint']['status'] === 'CREATED', 'First cycle must create one working-state checkpoint.');
unifiedCheck($cycleOne['episode']['status'] === 'RECORDED', 'Cycle episode must be recorded in the same memory.');
unifiedCheck($cycleOne['working_state']['format'] === 'unified-working-state/1', 'Working state format must be versioned.');
unifiedCheck($cycleOne['working_state']['state_version'] > 0 && strlen($cycleOne['working_state']['state_sha256']) === 64, 'Working state must be versioned and hashed.');
unifiedCheck(count($cycleOne['open_questions']) >= 2, 'Failure and missing capability gaps must produce open questions.');
unifiedCheck(count($cycleOne['limitations']) >= 2, 'Explicit procedure limitations must be preserved.');
$traceTypes = array_column($cycleOne['trace'], 'type');
foreach (['WORKSPACE_SELECTED', 'PROCEDURE_EXECUTED', 'PROCEDURE_FAILED', 'PROCEDURE_NOT_AVAILABLE', 'PROCEDURE_RESULT_QUARANTINED', 'MEMORY_PROPOSALS_PROCESSED', 'CONFIDENCE_ASSESSED'] as $traceType) {
    unifiedCheck(in_array($traceType, $traceTypes, true), 'Trace must contain event: ' . $traceType);
}

$recordRows = $pdo->query('SELECT record_id,record_type,lifecycle_status FROM memory_records ORDER BY record_id')->fetchAll(PDO::FETCH_ASSOC);
unifiedCheck(count($recordRows) === 4, 'Shared memory must contain three candidates and one working-state checkpoint.');
$types = [];
foreach ($recordRows as $row) {
    unifiedCheck(in_array($row['lifecycle_status'], ['candidate', 'checkpoint'], true), 'No active or verified record may be created by the runtime.');
    $types[$row['record_type']] = ($types[$row['record_type']] ?? 0) + 1;
}
unifiedCheck(($types['sql_schema_candidate'] ?? 0) === 1 && ($types['sql_row_candidate'] ?? 0) === 1, 'SQL candidates must keep typed candidate records.');
unifiedCheck(($types['knowledge_candidate'] ?? 0) === 1, 'Package candidate must keep candidate record type.');
unifiedCheck(($types['unified_working_state'] ?? 0) === 1, 'Working-state checkpoint must use the same memory.');
$namespaceCounts = $pdo->query("SELECT n.namespace_key, COUNT(*) AS c FROM memory_records r JOIN memory_namespaces n ON n.namespace_id=r.namespace_id GROUP BY n.namespace_key")->fetchAll(PDO::FETCH_ASSOC);
unifiedCheck(count($namespaceCounts) === 1 && $namespaceCounts[0]['namespace_key'] === 'unified_memory', 'All runtime records must live in one logical unified memory namespace.');
$sourceLinkCount = (int) $pdo->query("SELECT COUNT(*) FROM memory_record_sources")->fetchColumn();
unifiedCheck($sourceLinkCount === 3, 'SQL candidates and package candidate must retain source links.');
$evidenceCount = (int) $pdo->query("SELECT COUNT(*) FROM memory_evidence WHERE evidence_type='sql_candidate_provenance'")->fetchColumn();
unifiedCheck($evidenceCount === 2, 'SQL candidates must retain provenance evidence.');

$cycleTwo = $runtime->runCycle([
    'goal' => ['question' => 'Repeat candidate staging and trigger conflict fixture'],
    'procedures' => [
        ['procedure_id' => 'knowledge.sql_snapshot_stage', 'input' => [
            'sql' => $fixtureSql,
            'source' => $source,
            'rights_classification' => 'RIGHTS_REVIEW_REQUIRED',
        ]],
        ['procedure_id' => 'knowledge.candidate_package_validate', 'input' => ['package' => $package]],
        ['procedure_id' => 'test.memory_proposal', 'input' => ['value' => 'first']],
    ],
]);
unifiedCheck($cycleTwo['cycle'] === 2, 'Cycle counter must advance for the same identity.');
unifiedCheck($cycleTwo['memory_commit_totals']['unchanged_count'] === 3 && $cycleTwo['memory_commit_totals']['imported_count'] === 1, 'Repeated candidates must be idempotent while a new proposal imports.');
unifiedCheck($cycleTwo['checkpoint']['status'] === 'REVISED' && $cycleTwo['checkpoint']['version_no'] === 2, 'Working-state checkpoint must append a new version.');
unifiedCheck($cycleTwo['working_state']['previous_state_sha256'] === $cycleOne['working_state']['state_sha256'], 'Next checkpoint must link the previous state hash.');

$cycleThree = $runtime->runCycle([
    'goal' => ['question' => 'Trigger deterministic memory conflict without overwrite'],
    'procedures' => [
        ['procedure_id' => 'test.memory_proposal', 'input' => ['value' => 'changed']],
    ],
]);
unifiedCheck($cycleThree['memory_commit_totals']['conflicted_count'] === 1, 'Changed content under the same record_id must be reported as a conflict.');
unifiedCheck(count($cycleThree['conflicts']) === 1, 'Conflict must be preserved in working state.');
$fixtureRecord = $memory->getRecord('unified-fixture-candidate-0001');
unifiedCheck(is_array($fixtureRecord) && $fixtureRecord['content']['value'] === 'first', 'Existing memory content must not be overwritten by a conflicting proposal.');

// Restart the same identity from shared memory: state and cycle continue.
$restarted = new UnifiedMindRuntime([
    'system_id' => 'unified-test-system',
    'memoryRepository' => $memory,
]);
unifiedCheck($restarted->workingState()->cycle() === 3, 'Restarted runtime must restore the same cycle from shared memory.');
$cycleFour = $restarted->runCycle([
    'goal' => ['question' => 'Continue the same identity after restart'],
    'procedures' => [],
]);
unifiedCheck($cycleFour['cycle'] === 4 && $cycleFour['system_id'] === 'unified-test-system', 'Restored runtime must continue the same identity and cycle.');
unifiedCheck($cycleFour['checkpoint']['version_no'] === 4, 'Checkpoint history must continue append-only after restart.');
unifiedCheck($cycleFour['working_state']['previous_state_sha256'] === $cycleThree['working_state']['state_sha256'], 'Restored checkpoint must preserve previous hash linkage.');
unifiedCheck($cycleFour['automatic_fact_promotion'] === false && $cycleFour['external_action_authorized'] === false, 'Restarted runtime must preserve non-promotion guarantees.');

echo "PASS: unified mind runtime integration fixtures.\n";
