<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\DocumentIdentityExtractor;
use IThink\AgiPhp\Identity\IdentityCandidateRegistry;
use IThink\AgiPhp\Identity\IdentityReviewEngine;
use IThink\AgiPhp\Identity\IdentityDecisionLedger;

$passed = 0;
$failed = 0;

function checkGovernancePipeline(string $name, bool $condition): void
{
    global $passed, $failed;
    echo ($condition ? 'PASS ' : 'FAIL ') . $name . "\n";
    $condition ? $passed++ : $failed++;
}

$sourceA = "# AL-AR04-113 — First specification\n\nPurpose A.\n";
$sourceB = "# AL-AR04-113 — Second specification\n\nPurpose B.\n";
$pathA = 'docs/architecture/spec-a.md';
$pathB = 'docs/architecture/spec-b.md';
$shaA = hash('sha256', $sourceA);
$shaB = hash('sha256', $sourceB);

$extractor = new DocumentIdentityExtractor();
$extractedA = $extractor->extract($sourceA, $pathA, $shaA);
$extractedB = $extractor->extract($sourceB, $pathB, $shaB);
checkGovernancePipeline('extractor accepts pinned source versions', $extractedA['status'] === 'DOCUMENT_IDENTITY_EXTRACTION_COMPLETE' && $extractedB['status'] === 'DOCUMENT_IDENTITY_EXTRACTION_COMPLETE');

$registryBuilder = new IdentityCandidateRegistry();
$registry = $registryBuilder->build([$extractedA, $extractedB]);
checkGovernancePipeline('registry preserves duplicate declaration candidates', $registry['status'] === 'IDENTITY_CANDIDATE_REGISTRY_BUILT' && count($registry['declaration_candidate_groups']) === 1);

$reviewEngine = new IdentityReviewEngine();
$queue = $reviewEngine->buildReviewQueue($registry);
$duplicateCases = array_values(array_filter(
    $queue['review_cases'],
    static fn(array $case): bool => $case['case_type'] === 'DUPLICATE_DECLARED_IDENTIFIER'
));
checkGovernancePipeline('review engine creates a human review case', $queue['status'] === 'IDENTITY_REVIEW_QUEUE_BUILT' && count($duplicateCases) === 1);

$reviewCase = $duplicateCases[0] ?? [];
$occurrences = $reviewCase['evidence']['declaration_occurrences'] ?? [];
$refs = [];
foreach ([[$pathA, $shaA, $sourceA], [$pathB, $shaB, $sourceB]] as [$path, $sha, $source]) {
    $refs[] = [
        'source_path' => $path,
        'source_blob_sha' => $sha,
        'locator' => 'document-header:first-heading',
        'evidence_sha256' => hash('sha256', explode("\n", $source)[0]),
    ];
}
$decisionLedger = new IdentityDecisionLedger();
$emptyLedger = $decisionLedger->createEmpty();
$append = $decisionLedger->appendDecision(
    $emptyLedger,
    $reviewCase,
    'DISTINCT_DOCUMENTS',
    'reviewer:integration-test',
    'The two source documents have distinct stated purposes and were reviewed independently.',
    '2026-12-18T19:00:00Z',
    $refs
);
checkGovernancePipeline('decision ledger records a pinned human disposition', $append['status'] === 'IDENTITY_DECISION_LEDGER_VALID');
checkGovernancePipeline('record pins exact review evidence snapshot', isset($append['appended_record']['review_case_evidence_sha256']) && strlen($append['appended_record']['review_case_evidence_sha256']) === 64);
checkGovernancePipeline('record retains source blob versions', count($append['appended_record']['evidence_references'] ?? []) === 2);
checkGovernancePipeline('complete governance chain validates', $decisionLedger->validate($append['ledger'] ?? [])['status'] === 'IDENTITY_DECISION_LEDGER_VALID');
checkGovernancePipeline('pipeline does not automatically resolve or mutate identity', ($queue['automatic_resolution_performed'] ?? true) === false && ($append['automatic_decision_performed'] ?? true) === false && ($append['source_mutation_performed'] ?? true) === false);

echo "\n=== Identity governance pipeline: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
