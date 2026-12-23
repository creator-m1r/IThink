<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\TemporalLobe\TemporalHypothesisComparisonSqliteRepository;
use IThink\AgiPhp\Brain\TemporalLobe\TemporalHypothesisReviewWorkflow;

$base = dirname(__DIR__);
require_once $base . '/src/Brain/TemporalLobe/TemporalHypothesisComparisonSqliteRepository.php';
require_once $base . '/src/Brain/TemporalLobe/TemporalHypothesisReviewWorkflow.php';

function temporalReviewCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function temporalReviewNormalize(mixed $value): mixed
{
    if (!is_array($value)) {
        return $value;
    }
    if (array_is_list($value)) {
        return array_map('temporalReviewNormalize', $value);
    }
    ksort($value, SORT_STRING);
    foreach ($value as $key => $item) {
        $value[$key] = temporalReviewNormalize($item);
    }
    return $value;
}

function temporalReviewCanonicalJson(array $value): string
{
    return json_encode(
        temporalReviewNormalize($value),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION
    );
}

if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
    echo "SKIP: PDO SQLite driver is unavailable.\n";
    exit(0);
}

$schema = file_get_contents($base . '/knowledge/source_snapshot/schema/temporal_hypothesis_comparison.sql');
if (!is_string($schema)) {
    throw new RuntimeException('Cannot read temporal comparison schema.');
}
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec($schema);
$repository = new TemporalHypothesisComparisonSqliteRepository($pdo);

$left = ['hypothesis_id' => 'hypothesis-a', 'scope_id' => 'scope-1', 'state_value_fingerprint' => 'value-a'];
$right = ['hypothesis_id' => 'hypothesis-b', 'scope_id' => 'scope-1', 'state_value_fingerprint' => 'value-b'];
$comparison = [
    'format' => 'ithink-temporal-hypothesis-comparisons/1',
    'comparison_id' => 'comparison-review-001',
    'left_hypothesis_id' => 'hypothesis-a',
    'right_hypothesis_id' => 'hypothesis-b',
    'left_hypothesis_snapshot_sha256' => hash('sha256', temporalReviewCanonicalJson($left)),
    'right_hypothesis_snapshot_sha256' => hash('sha256', temporalReviewCanonicalJson($right)),
    'status' => 'VALUE_DISAGREEMENT_REQUIRES_REVIEW',
    'truth_determination' => 'NOT_PERFORMED',
];
$repository->recordComparison($comparison, $left, $right, '2026-12-20T09:00:00+01:00');
$workflow = new TemporalHypothesisReviewWorkflow($repository);

$decision = $workflow->submitDecision(
    'review-event-001',
    'comparison-review-001',
    'reviewer:opaque-42',
    'SUPPORTS',
    'The cited independent record supports the stated value within this scope.',
    ['evidence:independent-record-17'],
    '2026-12-20T09:10:00+01:00',
    'hypothesis-a'
);
temporalReviewCheck(
    $decision['workflow_status'] === 'HUMAN_REVIEW_EVENT_APPENDED',
    'Explicit reviewer decision must append a new history event.'
);
temporalReviewCheck(
    $decision['truth_determination'] === 'NOT_PERFORMED'
        && $decision['hypothesis_promotion'] === 'PROHIBITED',
    'Human review must not be converted into an algorithmic truth or promoted fact.'
);
temporalReviewCheck(
    $decision['reviewer_authentication'] === 'NOT_PERFORMED_BY_THIS_COMPONENT'
        && $decision['evidence_reference_verification'] === 'NOT_PERFORMED_OPAQUE_REFERENCES_ONLY',
    'Opaque reviewer/evidence references must not be misrepresented as authenticated.'
);

$retry = $workflow->submitDecision(
    'review-event-001',
    'comparison-review-001',
    'reviewer:opaque-42',
    'SUPPORTS',
    'The cited independent record supports the stated value within this scope.',
    ['evidence:independent-record-17'],
    '2026-12-20T09:10:00+01:00',
    'hypothesis-a'
);
temporalReviewCheck(
    $retry['workflow_status'] === 'IDENTICAL_HUMAN_REVIEW_EVENT_ALREADY_PRESENT',
    'Identical review retry must be idempotent.'
);
temporalReviewCheck(count($workflow->readHistory('comparison-review-001')) === 1, 'Retry must not duplicate history.');

$deferred = $workflow->submitDecision(
    'review-event-002',
    'comparison-review-001',
    'reviewer:opaque-43',
    'DEFERRED',
    'The available material is insufficient for a decision at this time.',
    [],
    '2026-12-20T09:12:00+01:00'
);
temporalReviewCheck(
    $deferred['evaluation']['subject_hypothesis_id'] === null,
    'A non-positional deferral must not invent a subject hypothesis.'
);

$failed = false;
try {
    $workflow->submitDecision(
        'review-event-invalid-subject',
        'comparison-review-001',
        'reviewer:opaque-42',
        'CHALLENGES',
        'This subject is not part of the stored comparison.',
        ['evidence:record-18'],
        '2026-12-20T09:13:00+01:00',
        'hypothesis-not-present'
    );
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'SUBJECT_NOT_IN_COMPARISON');
}
temporalReviewCheck($failed, 'Review subject must belong to the exact stored comparison.');

$failed = false;
try {
    $workflow->submitDecision(
        'review-event-no-evidence',
        'comparison-review-001',
        'reviewer:opaque-42',
        'SUPPORTS',
        'Unsupported positional decision.',
        [],
        '2026-12-20T09:14:00+01:00',
        'hypothesis-a'
    );
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'EVIDENCE_REQUIRED');
}
temporalReviewCheck($failed, 'SUPPORTS/CHALLENGES decisions require at least one explicit evidence reference.');

$failed = false;
try {
    $workflow->submitDecision(
        'review-event-missing-comparison',
        'comparison-does-not-exist',
        'reviewer:opaque-42',
        'DEFERRED',
        'No comparison exists.',
        [],
        '2026-12-20T09:15:00+01:00'
    );
} catch (InvalidArgumentException $error) {
    $failed = str_contains($error->getMessage(), 'COMPARISON_NOT_FOUND');
}
temporalReviewCheck($failed, 'Review cannot be appended to a missing comparison.');

echo "PASS: temporal hypothesis review workflow fixtures.\n";
