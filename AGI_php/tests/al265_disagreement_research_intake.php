<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\CompetingHypothesisMatrixAnalyzer;
use IThink\AgiPhp\Memory\AL231MatrixMemoryBridge;
use IThink\AgiPhp\Memory\AL231MatrixTemporalReviewBridge;
use IThink\AgiPhp\Memory\AL231DisagreementResearchIntakeCompiler;
use IThink\AgiPhp\Memory\HypothesisMemoryRepository;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Integration\MirWeb\TemporalHypothesisComparisonSqliteRepository;
use IThink\AgiPhp\Integration\MirWeb\TemporalHypothesisReviewWorkflow;

function al265Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-265 TEST FAIL: ' . $message);
    }
}

function al265Rejects(callable $operation, string $message, string $expectedFragment): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        al265Check(str_contains($error->getMessage(), $expectedFragment), $message . ' (unexpected error: ' . $error->getMessage() . ')');
        return;
    }
    throw new RuntimeException('AL-265 TEST FAIL: ' . $message . ' (no exception)');
}

$pdo = new PDO('sqlite::memory:');
$database = new MemoryDatabase($pdo);
$database->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$memory = new HypothesisMemoryRepository($pdo);

$hypotheses = [
    [
        'id' => 'H-A', 'version' => '1',
        'statement' => 'The intervention changes the measured outcome.',
        'scope' => ['population' => 'P-1', 'setting' => 'S-1'],
        'predictions' => ['Y increases under I-1'],
        'falsifiers' => ['Y does not change under valid I-1'],
        'assumptions' => ['measurement is calibrated'],
    ],
    [
        'id' => 'H-B', 'version' => '2',
        'statement' => 'A concurrent environmental factor explains the measured outcome.',
        'scope' => ['population' => 'P-1', 'setting' => 'S-1'],
        'predictions' => ['Y changes with environmental factor E-1'],
        'falsifiers' => ['Y changes when E-1 is held constant'],
        'assumptions' => ['E-1 is measured without selection bias'],
    ],
];
foreach ($hypotheses as $hypothesis) {
    $memory->registerHypothesis([
        'hypothesis_id' => $hypothesis['id'],
        'statement' => $hypothesis['statement'],
        'formalization' => [],
        'scope' => $hypothesis['scope'],
        'assumptions' => $hypothesis['assumptions'],
        'predictions' => $hypothesis['predictions'],
        'falsifiers' => $hypothesis['falsifiers'],
    ], 'researcher-1', 'AL-265 immutable hypothesis fixture');
}
$memory->reviseHypothesis('H-B', 1, [
    'hypothesis_id' => 'H-B',
    'statement' => $hypotheses[1]['statement'],
    'formalization' => [],
    'scope' => $hypotheses[1]['scope'],
    'assumptions' => $hypotheses[1]['assumptions'],
    'predictions' => $hypotheses[1]['predictions'],
    'falsifiers' => $hypotheses[1]['falsifiers'],
], 'Version two used by the matrix snapshot.', 'researcher-1');
$memory->recordEvidence([
    'evidence_id' => 'E-1@3',
    'description' => 'Version-pinned observed outcome.',
    'review_status' => 'VERIFIED',
    'observation_state' => 'OBSERVED',
    'source_ref' => 'PROVENANCE-1',
    'source_independence_group' => 'STUDY-1',
], 'researcher-1');

$evidence = [[
    'id' => 'E-1@3',
    'description' => 'Version-pinned observed outcome.',
    'review_status' => 'VERIFIED',
    'observation_state' => 'OBSERVED',
    'source_ref' => 'PROVENANCE-1',
    'source_independence_group' => 'STUDY-1',
    'observed_at' => '2026-12-22T10:00:00Z',
]];
$relations = [
    [
        'id' => 'R-1', 'hypothesis_id' => 'H-A', 'evidence_id' => 'E-1@3',
        'relation' => 'CONSISTENT', 'diagnosticity' => 'HIGH',
        'rationale' => 'Reviewer one sees the expected direction.',
        'coder_id' => 'REVIEWER-1', 'assumptions' => ['A-1'],
    ],
    [
        'id' => 'R-2', 'hypothesis_id' => 'H-A', 'evidence_id' => 'E-1@3',
        'relation' => 'INCONSISTENT', 'diagnosticity' => 'LOW',
        'rationale' => 'Reviewer two considers the outcome inconsistent after applying the control condition.',
        'coder_id' => 'REVIEWER-2', 'assumptions' => ['A-2'],
    ],
    [
        'id' => 'R-3', 'hypothesis_id' => 'H-B', 'evidence_id' => 'E-1@3',
        'relation' => 'NEUTRAL', 'diagnosticity' => 'LOW',
        'rationale' => 'The observation does not distinguish this alternative.',
        'coder_id' => 'REVIEWER-1', 'assumptions' => [],
    ],
];
$report = (new CompetingHypothesisMatrixAnalyzer())->analyze($hypotheses, $evidence, $relations);
$matrixMemory = new AL231MatrixMemoryBridge($memory);
$persisted = $matrixMemory->persistSnapshot('MATRIX-265', $report, [
    'evidence_items' => [[
        'evidence_id' => 'E-1', 'version' => '3',
        'evidence_kind' => 'MEASUREMENT',
        'provenance_ref' => 'PROVENANCE-1',
        'source_independence_group' => 'STUDY-1',
        'evidence_status' => 'VERIFIED',
    ]],
], 'researcher-1');
al265Check($persisted['status'] === 'PERSISTED', 'source matrix is persisted before intake compilation');

$temporalSchemaPath = dirname(__DIR__, 2) . '/AGI_php/knowledge/mir_web/schema/temporal_hypothesis_comparison.sql';
$temporalSchema = file_get_contents($temporalSchemaPath);
al265Check(is_string($temporalSchema) && $temporalSchema !== '', 'existing temporal review schema is available');
$pdo->exec($temporalSchema);
$temporalRepository = new TemporalHypothesisComparisonSqliteRepository($pdo);
$reviewWorkflow = new TemporalHypothesisReviewWorkflow($temporalRepository);
$reviewBridge = new AL231MatrixTemporalReviewBridge($matrixMemory, $temporalRepository, $reviewWorkflow);
$cases = $reviewBridge->registerPairwiseReviewCases('MATRIX-265', $report, '2026-12-22T10:05:00Z');
al265Check(count($cases) === 1, 'two hypotheses create one exact pairwise case');

$reviewBridge->submitDecision(
    'EVAL-1', $cases[0]['comparison_id'], 'REVIEWER-1', 'SUPPORTS',
    'The observed direction matches the stated prediction.',
    ['E-1@3'], '2026-12-22T10:06:00Z', 'H-A'
);
$reviewBridge->submitDecision(
    'EVAL-2', $cases[0]['comparison_id'], 'REVIEWER-2', 'SUPPORTS',
    'The alternative explanation remains viable under the observed context.',
    ['E-1@3'], '2026-12-22T10:07:00Z', 'H-B'
);
$compiler = new AL231DisagreementResearchIntakeCompiler($matrixMemory, $reviewBridge);
$packet = $compiler->compile('MATRIX-265', $report['matrix_version'], [$cases[0]['comparison_id']]);

al265Check($packet['format'] === 'ithink.al231-disagreement-research-intake/1', 'intake packet format is versioned');
al265Check($packet['source_matrix']['matrix_version'] === $report['matrix_version'], 'packet pins exact matrix version');
al265Check($packet['source_matrix']['decision'] === 'NO_HYPOTHESIS_SELECTED', 'source matrix no-winner boundary is preserved');
al265Check(count($packet['hypotheses']) === 2, 'both versioned hypotheses are preserved');
al265Check($packet['hypotheses'][1]['version'] === '2', 'hypothesis version is preserved without integer coercion');
al265Check($packet['evidence_records'][0]['source_independence_group'] === 'STUDY-1', 'evidence provenance and source-independence metadata are preserved');
al265Check(count($packet['coded_relations']) === 3, 'all reviewer-coded relations are retained for downstream assessment');
al265Check($packet['coded_relations'][1]['coder_id'] !== $packet['coded_relations'][0]['coder_id'], 'coder identities remain distinct in the handoff');
$packetAgain = $compiler->compile('MATRIX-265', $report['matrix_version'], [$cases[0]['comparison_id']]);
al265Check($packetAgain['packet_sha256'] === $packet['packet_sha256'], 'identical immutable inputs produce a deterministic packet digest');
al265Check(count($packet['review_events']) === 2, 'every append-only review event is preserved');
al265Check($packet['review_events'][0]['rationale'] !== '', 'review rationales are retained as opaque text');
al265Check(in_array('RELATION_CODING_DISAGREEMENT', array_column($packet['disagreement_items'], 'issue_type'), true), 'relation coding disagreement is surfaced');
al265Check(in_array('DIAGNOSTICITY_CODING_DISAGREEMENT', array_column($packet['disagreement_items'], 'issue_type'), true), 'diagnosticity disagreement is separately surfaced');
al265Check(in_array('PAIRWISE_REVIEW_POSITION_DIVERGENCE', array_column($packet['disagreement_items'], 'issue_type'), true), 'opposing pairwise review positions are surfaced without voting');
al265Check(count($packet['research_questions']) >= 3, 'each distinct disagreement family creates research questions');
al265Check($packet['al123_handoff']['algorithm_id'] === 'AL-AR04-123', 'packet identifies AL-123 as the next owner');
al265Check($packet['al123_handoff']['execution_status'] === 'AL123_NOT_INVOKED', 'AL-123 is not falsely claimed to have run');
al265Check($packet['al123_handoff']['handoff_status'] === 'BLOCKED_MISSING_INPUTS', 'missing AL-123 inputs block readiness');
al265Check(count($packet['al123_handoff']['missing_required_inputs']) === 10, 'all ten mandatory AL-123 intake inputs are explicitly listed');
al265Check($packet['epistemic_boundaries']['reviewer_vote_or_consensus'] === 'NOT_COMPUTED', 'no reviewer majority or consensus is computed');
al265Check($packet['epistemic_boundaries']['experiment_selection'] === 'NOT_PERFORMED', 'no experiment is selected by the intake compiler');
al265Check($packet['epistemic_boundaries']['authorization_granted'] === false, 'no authorization is granted');
al265Check($packet['epistemic_boundaries']['execution_performed'] === false, 'no experiment is executed');
al265Check($packet['epistemic_boundaries']['knowledge_promoted'] === false, 'no knowledge is promoted');
al265Check($packet['source_matrix']['source_independence_groups']['STUDY-1'] === ['E-1@3'], 'declared source-independence group membership is preserved exactly');
al265Check($packet['evidence_records'][0]['review_status'] === 'VERIFIED', 'evidence review status is preserved without reassessment');
$divergenceIssue = array_values(array_filter(
    $packet['disagreement_items'],
    static fn (array $issue): bool => $issue['issue_type'] === 'PAIRWISE_REVIEW_POSITION_DIVERGENCE'
))[0];
al265Check(count($divergenceIssue['details']['left_position_evaluation_ids']) === 1, 'left-side review position retains its exact event reference');
al265Check(count($divergenceIssue['details']['right_position_evaluation_ids']) === 1, 'right-side review position retains its exact event reference');
al265Check($packet['review_events'][0]['evaluation_sha256'] !== '', 'review-event integrity digest is retained');
al265Check(preg_match('/^[a-f0-9]{64}$/D', $packet['packet_sha256']) === 1, 'packet receives a canonical SHA-256 integrity digest');

$completeContext = [
    'research_goal' => 'Distinguish H-A and H-B in the declared setting.',
    'model_predictions' => [['hypothesis_id' => 'H-A'], ['hypothesis_id' => 'H-B']],
    'available_experiment_candidates' => [['candidate_id' => 'OBS-1', 'type' => 'PASSIVE_MEASUREMENT']],
    'measurement_and_selection_mechanisms' => ['status' => 'UNKNOWN', 'reason' => 'Not characterized yet.'],
    'measurement_units_and_timebase' => ['units' => 'm/s', 'timebase' => 'UTC'],
    'outcome_space' => ['OBSERVED', 'NOT_OBSERVED', 'UNKNOWN', 'INVALID', 'OUT_OF_MODEL'],
    'resource_budget' => ['time' => '2 days', 'compute' => 'limited'],
    'safety_and_authority_constraints' => ['physical_intervention' => 'PROHIBITED_PENDING_REVIEW'],
    'predeclared_quality_criteria' => ['minimum_resolution' => '0.01'],
    'context_and_applicability' => ['population' => 'P-1', 'setting' => 'S-1'],
];
$readyPacket = $compiler->compile('MATRIX-265', $report['matrix_version'], [$cases[0]['comparison_id']], $completeContext);
al265Check($readyPacket['al123_handoff']['handoff_status'] === 'READY_FOR_AL123_REVIEW', 'explicit complete context makes the packet eligible for AL-123 review');
al265Check($readyPacket['al123_handoff']['execution_status'] === 'AL123_NOT_INVOKED', 'readiness does not mean AL-123 was invoked');

al265Rejects(
    fn () => $compiler->compile('MATRIX-265', $report['matrix_version'], []),
    'missing pairwise case set is rejected',
    'AL265_PAIRWISE_CASE_SET_MUST_COVER_EXACT_PARENT_MATRIX'
);
al265Rejects(
    fn () => $compiler->compile('MATRIX-265', $report['matrix_version'], [$cases[0]['comparison_id'], $cases[0]['comparison_id']]),
    'duplicate pairwise case IDs are rejected',
    'AL265_COMPARISON_ID_INVALID_OR_DUPLICATED'
);
al265Rejects(
    fn () => $compiler->compile('MATRIX-265', 'WRONG-VERSION', [$cases[0]['comparison_id']]),
    'wrong parent matrix version is rejected',
    'AL265_PARENT_MATRIX_NOT_FOUND'
);
al265Rejects(
    fn () => $compiler->compile('MATRIX-UNKNOWN', $report['matrix_version'], [$cases[0]['comparison_id']]),
    'unknown parent matrix is rejected',
    'AL265_PARENT_MATRIX_NOT_FOUND'
);

echo "AL-265 disagreement research intake harness: 40 assertions authored; NOT RUN.\n";
