<?php
declare(strict_types=1);

/**
 * Identity review queue tests.
 * Run from AGI_php: php tests/identity_review_engine.php
 */
require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\DocumentIdentityExtractor;
use IThink\AgiPhp\Identity\IdentityCandidateRegistry;
use IThink\AgiPhp\Identity\IdentityReviewEngine;

$extractor = new DocumentIdentityExtractor();
$registryBuilder = new IdentityCandidateRegistry();
$engine = new IdentityReviewEngine();
$passed = 0;
$failed = 0;

function checkReview(string $name, bool $condition, string $detail = ''): void
{
    global $passed, $failed;
    if ($condition) {
        echo "PASS {$name}\n";
    } else {
        echo "FAIL {$name}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
    }
    $condition ? $passed++ : $failed++;
}

function reviewDocument(DocumentIdentityExtractor $extractor, string $source, string $path): array
{
    return $extractor->extract($source, $path, hash('sha256', $source));
}

$documents = [
    reviewDocument($extractor, "# AL-AR04-078 — Candidate A\n", "docs/candidate-a.md"),
    reviewDocument($extractor, "# AL-AR04-078 — Candidate B\n", "docs/candidate-b.md"),
    reviewDocument($extractor, "# AL-078 — Compact candidate\n", "docs/compact.md"),
    reviewDocument($extractor, "# AL-AR04-079 — Declared identity\n", "docs/AL-AR04-080.md"),
    reviewDocument($extractor, "# AL-AR04-081 — Version A\n", "docs/versioned.md"),
    reviewDocument($extractor, "# AL-AR04-081 — Version B\n\nChanged content.\n", "docs/versioned.md"),
    reviewDocument($extractor, "# AL-AR04-090 — Multiple declarations\n\nID: AL-AR04-091\n", "docs/multiple.md"),
];

$registry = $registryBuilder->build($documents);
$queue = $engine->buildReviewQueue($registry);
checkReview('review queue builds from successful registry', $queue['status'] === 'IDENTITY_REVIEW_QUEUE_BUILT');

$casesByType = [];
foreach ($queue['review_cases'] as $case) {
    $casesByType[$case['case_type']][] = $case;
}
checkReview('duplicate declaration creates review case', count($casesByType['DUPLICATE_DECLARED_IDENTIFIER'] ?? []) >= 1);
checkReview('multiple declarations create review case', count($casesByType['MULTIPLE_DECLARATIONS_IN_DOCUMENT'] ?? []) === 1);
checkReview('filename mismatch creates review case', count($casesByType['FILENAME_DECLARATION_MISMATCH'] ?? []) === 1);
checkReview('same path content versions create review case', count($casesByType['SAME_PATH_MULTIPLE_CONTENT_VERSIONS'] ?? []) === 1);
checkReview('compact and canonical-looking IDs create review lead', count($casesByType['POSSIBLE_NAMESPACE_EQUIVALENCE'] ?? []) === 1);

$namespaceCase = $casesByType['POSSIBLE_NAMESPACE_EQUIVALENCE'][0] ?? [];
checkReview('namespace review lead does not apply equivalence', ($namespaceCase['evidence']['equivalence_applied'] ?? true) === false);
checkReview('all cases wait for human review', count(array_filter($queue['review_cases'], static fn(array $case): bool => $case['status'] !== 'PENDING_HUMAN_REVIEW')) === 0);
checkReview('no automatic decision or mutation', $queue['automatic_resolution_performed'] === false && $queue['canonical_document_selected'] === false && $queue['source_mutation_performed'] === false);

$reverseRegistry = $registryBuilder->build(array_reverse($documents));
$reverseQueue = $engine->buildReviewQueue($reverseRegistry);
checkReview('review queue deterministic under input permutation', $queue === $reverseQueue);

$invalid = $engine->buildReviewQueue(['status' => 'IDENTITY_CANDIDATE_REGISTRY_FAILED']);
checkReview('invalid registry rejected fail-closed', $invalid['status'] === 'IDENTITY_REVIEW_QUEUE_FAILED' && $invalid['review_cases'] === []);

echo "\n=== IdentityReviewEngine: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
