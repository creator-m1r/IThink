<?php
declare(strict_types=1);

/**
 * Collision-preserving identity candidate registry tests.
 * Run from AGI_php: php tests/identity_candidate_registry.php
 */
require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\DocumentIdentityExtractor;
use IThink\AgiPhp\Identity\IdentityCandidateRegistry;

$extractor = new DocumentIdentityExtractor();
$registry = new IdentityCandidateRegistry();
$passed = 0;
$failed = 0;

function checkRegistry(string $name, bool $condition, string $detail = ''): void
{
    global $passed, $failed;
    if ($condition) {
        echo "PASS {$name}\n";
        $passed++;
    } else {
        echo "FAIL {$name}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
        $failed++;
    }
}

function documentResult(DocumentIdentityExtractor $extractor, string $source, string $path): array
{
    return $extractor->extract($source, $path, hash('sha256', $source));
}

$documents = [
    documentResult($extractor, "# AL-AR04-078 — First candidate\n", "docs/first.md"),
    documentResult($extractor, "# AL-AR04-078 — Second candidate\n", "docs/second.md"),
    documentResult($extractor, "# AL-078 — Compact namespace\n", "docs/compact.md"),
    documentResult($extractor, "# AL-AR04-079 — Separate identity\n", "docs/AL-AR04-080.md"),
];

$documents[] = documentResult($extractor, "# AL-AR04-081 — Revision A\\n", "docs/revision.md");
$documents[] = documentResult($extractor, "# AL-AR04-081 — Revision B\\n\\nAdditional evidence.\\n", "docs/revision.md");

$result = $registry->build($documents);
checkRegistry('registry build succeeds', $result['status'] === 'IDENTITY_CANDIDATE_REGISTRY_BUILT');
checkRegistry('unique documents counted', $result['document_count'] === 6);

$groups = [];
foreach ($result['declaration_candidate_groups'] as $group) {
    $groups[$group['raw_token']] = $group;
}
checkRegistry('duplicate declaration retained as collision', ($groups['AL-AR04-078']['distinct_document_count'] ?? 0) === 2);
checkRegistry('collision status explicit', ($groups['AL-AR04-078']['candidate_status'] ?? '') === 'MULTIPLE_DOCUMENT_CANDIDATES');
checkRegistry('compact and canonical IDs stay separate', isset($groups['AL-078'], $groups['AL-AR04-078']));
checkRegistry('same path with different blob SHAs remains separate versions', ($groups['AL-AR04-081']['distinct_document_count'] ?? 0) === 2);
checkRegistry('no namespace equivalence applied', $result['namespace_equivalence_applied'] === false);
checkRegistry('no canonical document selected', $result['canonical_document_selected'] === false);

$filenameEvidence = [];
foreach ($result['filename_evidence_groups'] as $group) {
    $filenameEvidence[$group['raw_token']] = $group;
}
checkRegistry('filename mismatch stored as separate evidence', isset($filenameEvidence['AL-AR04-080']));
checkRegistry('filename evidence never promoted', ($filenameEvidence['AL-AR04-080']['filename_occurrences'][0]['automatic_declaration'] ?? null) === false);

$reverse = $registry->build(array_reverse($documents));
checkRegistry('registry output deterministic under input permutation', $result === $reverse);

$invalid = $registry->build([['status' => 'DOCUMENT_IDENTITY_EXTRACTION_FAILED']]);
checkRegistry('failed extraction rejected fail-closed', $invalid['status'] === 'IDENTITY_CANDIDATE_REGISTRY_FAILED' && $invalid['declaration_candidate_groups'] === []);

echo "\n=== IdentityCandidateRegistry: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
