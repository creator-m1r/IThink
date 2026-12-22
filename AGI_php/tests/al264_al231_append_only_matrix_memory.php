<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\AL231CompetingHypothesisAssessmentAdapter;
use IThink\AgiPhp\Memory\AL231MatrixMemoryBridge;
use IThink\AgiPhp\Memory\HypothesisMemoryRepository;
use IThink\AgiPhp\Memory\MemoryDatabase;

function al264Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-264 TEST FAIL: ' . $message);
    }
}

function al264Rejects(callable $operation, string $message, string $expectedFragment): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        al264Check(str_contains($error->getMessage(), $expectedFragment), $message . ' (unexpected error: ' . $error->getMessage() . ')');
        return;
    }
    throw new RuntimeException('AL-264 TEST FAIL: ' . $message . ' (no exception)');
}

$pdo = new PDO('sqlite::memory:');
$database = new MemoryDatabase($pdo);
$database->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$memory = new HypothesisMemoryRepository($pdo);

$claim = [
    'claim_id' => 'CLAIM-A',
    'version' => '1',
    'statement' => 'The defined intervention changes the measured outcome within the declared scope.',
    'claim_type' => 'CAUSAL',
    'scope' => ['population' => 'P-1', 'setting' => 'S-1'],
    'operational_definitions' => ['intervention' => 'I-1', 'outcome' => 'O-1'],
    'predictions' => ['PRED-1'],
    'falsifiers' => ['FALS-1'],
];
$alternative = [
    'id' => 'CLAIM-B',
    'version' => '1',
    'statement' => 'The observed change is explained by a concurrent environmental factor.',
    'scope' => ['population' => 'P-1', 'setting' => 'S-1'],
    'predictions' => ['PRED-B'],
    'falsifiers' => ['FALS-B'],
];
$claimHypothesis = [
    'hypothesis_id' => 'CLAIM-A',
    'statement' => $claim['statement'],
    'formalization' => [],
    'scope' => $claim['scope'],
    'assumptions' => [],
    'predictions' => $claim['predictions'],
    'falsifiers' => $claim['falsifiers'],
];
$alternativeHypothesis = [
    'hypothesis_id' => 'CLAIM-B',
    'statement' => $alternative['statement'],
    'formalization' => [],
    'scope' => $alternative['scope'],
    'assumptions' => [],
    'predictions' => $alternative['predictions'],
    'falsifiers' => $alternative['falsifiers'],
];
$memory->registerHypothesis($claimHypothesis, 'researcher-1', 'initial claim snapshot');
$memory->registerHypothesis($alternativeHypothesis, 'researcher-1', 'initial alternative snapshot');

$canonicalBundle = [
    'evidence_items' => [[
        'evidence_id' => 'EVID-1',
        'version' => '7',
        'evidence_kind' => 'MEASUREMENT',
        'provenance_ref' => 'PROV-1',
        'source_independence_group' => 'STUDY-1',
        'evidence_status' => 'VERIFIED',
    ]],
];
$memory->recordEvidence([
    'evidence_id' => 'EVID-1@7',
    'description' => 'Pre-registered outcome measurement from study one.',
    'review_status' => 'VERIFIED',
    'observation_state' => 'OBSERVED',
    'source_ref' => 'PROV-1',
    'source_independence_group' => 'STUDY-1',
], 'researcher-1');

$adapterInput = [
    'focal_claim_hypothesis_id' => 'CLAIM-A',
    'hypotheses' => [[
        'id' => 'CLAIM-A',
        'version' => '1',
        'statement' => $claim['statement'],
        'scope' => $claim['scope'],
        'predictions' => $claim['predictions'],
        'falsifiers' => $claim['falsifiers'],
    ], $alternative],
    'evidence' => [[
        'evidence_ref' => 'EVID-1@7',
        'description' => 'Pre-registered outcome measurement from study one.',
        'observation_state' => 'OBSERVED',
    ]],
    'relations' => [
        [
            'id' => 'REL-1', 'hypothesis_id' => 'CLAIM-A', 'evidence_ref' => 'EVID-1@7',
            'relation' => 'CONSISTENT', 'diagnosticity' => 'MEDIUM',
            'rationale' => 'The measured direction matches the preregistered prediction.',
            'coder_id' => 'REVIEWER-1',
        ],
        [
            'id' => 'REL-2', 'hypothesis_id' => 'CLAIM-B', 'evidence_ref' => 'EVID-1@7',
            'relation' => 'INCONSISTENT', 'diagnosticity' => 'LOW',
            'rationale' => 'The observation does not match the alternative prediction.',
            'coder_id' => 'REVIEWER-1',
        ],
    ],
];
$adapter = new AL231CompetingHypothesisAssessmentAdapter();
$assessment = $adapter->assess($claim, [
    'al231_input' => $adapterInput,
    'evidence_bundle' => $canonicalBundle,
]);
$report = $assessment['matrix_report'];
$bridge = new AL231MatrixMemoryBridge($memory);

$persisted = $bridge->persistSnapshot('MATRIX-1', $report, $canonicalBundle, 'researcher-1');
al264Check($persisted['status'] === 'PERSISTED', 'first snapshot is appended');
al264Check($persisted['matrix_id'] === 'MATRIX-1', 'matrix identity is preserved');
al264Check($persisted['matrix_version'] === $report['matrix_version'], 'analyzer matrix version is preserved');
al264Check($persisted['cell_count'] === 2, 'every hypothesis/evidence cell is persisted');
al264Check($persisted['history_mutated'] === false, 'snapshot persistence does not rewrite hypothesis history');
al264Check($persisted['winner_selected'] === false, 'persistence does not select a winner');

$readBack = $bridge->readVerifiedSnapshot('MATRIX-1', $report['matrix_version']);
al264Check(is_array($readBack), 'verified snapshot can be read');
al264Check($readBack['content_hash'] === $persisted['content_hash'], 'readback content hash matches');
al264Check(($readBack['report']['decision'] ?? null) === 'NO_HYPOTHESIS_SELECTED', 'readback preserves no-winner boundary');
al264Check(count($readBack['cells']) === 2, 'readback includes all matrix cells');

$eventsBefore = (int) $pdo->query("SELECT COUNT(*) FROM memory_hypothesis_events WHERE event_type='HYPOTHESIS_MATRIX_SNAPSHOT_STORED'")->fetchColumn();
$again = $bridge->persistSnapshot('MATRIX-1', $report, $canonicalBundle, 'researcher-2');
$eventsAfter = (int) $pdo->query("SELECT COUNT(*) FROM memory_hypothesis_events WHERE event_type='HYPOTHESIS_MATRIX_SNAPSHOT_STORED'")->fetchColumn();
al264Check($again['status'] === 'ALREADY_PERSISTED_IDENTICALLY', 'identical retry is idempotent');
al264Check($eventsBefore === $eventsAfter, 'identical retry does not append duplicate history events');

$changedReport = $report;
$changedReport['limitations'][] = 'tampered after analysis';
al264Rejects(
    fn () => $bridge->persistSnapshot('MATRIX-1', $changedReport, $canonicalBundle, 'researcher-2'),
    'same matrix identity cannot overwrite different content',
    'AL264_IMMUTABLE_SNAPSHOT_ID_COLLISION'
);

$changedBundle = $canonicalBundle;
$changedBundle['evidence_items'][0]['source_independence_group'] = 'OTHER-STUDY';
al264Rejects(
    fn () => $bridge->persistSnapshot('MATRIX-2', $report, $changedBundle, 'researcher-1'),
    'canonical lineage mismatch is rejected',
    'AL264_MATRIX_EVIDENCE_AUTHORITY_FIELDS_MISMATCH'
);

$unknownVersionReport = $report;
$unknownVersionReport['hypotheses'][0]['version'] = '2';
al264Rejects(
    fn () => $bridge->persistSnapshot('MATRIX-3', $unknownVersionReport, $canonicalBundle, 'researcher-1'),
    'unknown hypothesis version is rejected',
    'AL264_UNKNOWN_HYPOTHESIS_VERSION'
);

$nonNumericVersionReport = $report;
$nonNumericVersionReport['hypotheses'][0]['version'] = 'v1';
al264Rejects(
    fn () => $bridge->persistSnapshot('MATRIX-4', $nonNumericVersionReport, $canonicalBundle, 'researcher-1'),
    'non-numeric hypothesis version is rejected rather than coerced',
    'AL264_HYPOTHESIS_VERSION_MUST_MAP'
);

$invalidBoundaryReport = $report;
$invalidBoundaryReport['decision'] = 'CLAIM_CONFIRMED';
al264Rejects(
    fn () => $bridge->persistSnapshot('MATRIX-5', $invalidBoundaryReport, $canonicalBundle, 'researcher-1'),
    'truth-claim escalation is rejected',
    'AL264_REPORT_ENVELOPE_OR_EPISTEMIC_BOUNDARY_INVALID'
);

$missingEvidenceBundle = ['evidence_items' => []];
al264Rejects(
    fn () => $bridge->persistSnapshot('MATRIX-6', $report, $missingEvidenceBundle, 'researcher-1'),
    'evidence absent from canonical bundle is rejected',
    'AL264_MATRIX_EVIDENCE_NOT_IN_CANONICAL_BUNDLE'
);

$duplicateBundle = $canonicalBundle;
$duplicateBundle['evidence_items'][] = $canonicalBundle['evidence_items'][0];
al264Rejects(
    fn () => $bridge->persistSnapshot('MATRIX-7', $report, $duplicateBundle, 'researcher-1'),
    'duplicate canonical evidence versions are rejected',
    'AL264_DUPLICATE_CANONICAL_EVIDENCE_REFERENCE'
);

$history = $memory->getHypothesisHistory('CLAIM-A');
al264Check(count($history) === 1, 'matrix persistence does not create or revise hypotheses');
al264Check($bridge->readVerifiedSnapshot('MATRIX-UNKNOWN', 'missing') === null, 'unknown snapshot read returns null');

echo "AL-264 AL-231 append-only matrix memory harness: 20 assertions authored; NOT RUN.\n";
