<?php
declare(strict_types=1);

/**
 * Document identity extractor tests.
 * Run from AGI_php: php tests/document_identity_extractor.php
 *
 * These tests verify declaration evidence only. They do not resolve canonical
 * identity, approve aliases, or infer dependencies.
 */
require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\DocumentIdentityExtractor;

$extractor = new DocumentIdentityExtractor();
$passed = 0;
$failed = 0;

function checkIdentity(string $name, bool $condition, string $detail = ''): void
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

function extractIdentity(DocumentIdentityExtractor $extractor, string $source, string $path): array
{
    return $extractor->extract($source, $path, hash('sha256', $source));
}

$single = extractIdentity(
    $extractor,
    "# AL-AR04-215 — Causal model\n\nBody mentions AL-AR04-216.\n",
    "docs/AL-AR04-215_CAUSAL_MODEL.md"
);
checkIdentity('title declaration recognized', $single['identity_status'] === 'SINGLE_DECLARATION');
checkIdentity('title ID retained', $single['distinct_declared_ids'] === ['AL-AR04-215']);
checkIdentity('body mention not declaration', count(array_filter($single['occurrences'], static fn(array $o): bool => $o['role'] === 'BODY_MENTION' && $o['raw_token'] === 'AL-AR04-216')) === 1);
checkIdentity('filename token remains separate candidate', ($single['filename_candidates'][0]['automatic_declaration'] ?? null) === false);
checkIdentity('resolution remains unresolved', $single['resolution'] === 'UNRESOLVED' && $single['canonical_document_selected'] === false);

$filenameMismatch = extractIdentity(
    $extractor,
    "# AL-AR04-215 — Declared identity\\n",
    "docs/AL-AR04-999.md"
);
checkIdentity('filename mismatch is not merged into declaration', $filenameMismatch['distinct_declared_ids'] === ['AL-AR04-215']);
checkIdentity('mismatching filename candidate preserved separately', ($filenameMismatch['filename_candidates'][0]['raw_token'] ?? '') === 'AL-AR04-999');

$repeated = extractIdentity(
    $extractor,
    "# AL-AR04-219 — Same declaration\\n\\nID: AL-AR04-219\\n",
    "docs/repeated.md"
);
checkIdentity('repeated same-ID declarations preserve two occurrences', count($repeated['declarations']) === 2);
checkIdentity('repeated same-ID declarations yield one distinct value', $repeated['distinct_declared_ids'] === ['AL-AR04-219']);

$metadata = extractIdentity(
    $extractor,
    "# Research document\n\nИдентификатор: AL-AR04-219\n\nBody AL-AR04-220.\n",
    "docs/research.md"
);
checkIdentity('metadata declaration recognized', $metadata['distinct_declared_ids'] === ['AL-AR04-219']);

$multiple = extractIdentity(
    $extractor,
    "# AL-AR04-078 — Duplicate title\n\nID: AL-AR04-079\n",
    "docs/ambiguous.md"
);
checkIdentity('multiple declarations preserved', $multiple['identity_status'] === 'MULTIPLE_DECLARATIONS');
checkIdentity('all distinct declarations retained', $multiple['distinct_declared_ids'] === ['AL-AR04-078', 'AL-AR04-079']);
checkIdentity('multiple declarations not auto-resolved', $multiple['canonical_document_selected'] === false);

$compact = extractIdentity(
    $extractor,
    "# AL-215 — Compact namespace\n",
    "docs/AL-215.md"
);
checkIdentity('compact ID retained literally', $compact['distinct_declared_ids'] === ['AL-215']);

$bodyOnly = extractIdentity(
    $extractor,
    "# Notes\n\nThis text discusses AL-AR04-230 but does not declare it.\n",
    "docs/notes.md"
);
checkIdentity('body-only mention is not declaration', $bodyOnly['identity_status'] === 'NO_DECLARATION');

$laterHeading = extractIdentity(
    $extractor,
    "# Document title\n\n## Later section AL-AR04-234\n",
    "docs/later-heading.md"
);
checkIdentity('later heading is not title declaration', $laterHeading['identity_status'] === 'NO_DECLARATION');

$invalid = $extractor->extract("\xC3\x28", "docs/invalid.md", hash('sha256', "\xC3\x28"));
checkIdentity('invalid UTF-8 fails closed', $invalid['status'] === 'DOCUMENT_IDENTITY_EXTRACTION_FAILED');

echo "\n=== DocumentIdentityExtractor: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
