<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Identity\IdentityDecisionLedger;

$ledgerService = new IdentityDecisionLedger();
$passed = 0;
$failed = 0;

function checkLedger(string $name, bool $condition, string $detail = ''): void
{
    global $passed, $failed;
    if ($condition) {
        echo "PASS {$name}\n";
    } else {
        echo "FAIL {$name}" . ($detail !== '' ? " — {$detail}" : '') . "\n";
    }
    $condition ? $passed++ : $failed++;
}

$case = [
    'case_id' => 'IRV-0123456789ABCDEF0123',
    'case_type' => 'DUPLICATE_DECLARED_IDENTIFIER',
    'status' => 'PENDING_HUMAN_REVIEW',
    'evidence' => [
        'raw_token' => 'AL-AR04-078',
        'document_keys' => ['doc-a', 'doc-b'],
        'declaration_occurrences' => ['occ-a', 'occ-b'],
    ],
];
$evidence = [[
    'source_path' => 'docs/a.md',
    'source_blob_sha' => hash('sha256', 'source-a'),
    'locator' => 'line:1;occurrence:occ-a',
    'evidence_sha256' => hash('sha256', 'evidence-a'),
], [
    'source_path' => 'docs/b.md',
    'source_blob_sha' => hash('sha256', 'source-b'),
    'locator' => 'line:1;occurrence:occ-b',
    'evidence_sha256' => hash('sha256', 'evidence-b'),
]];

$ledger = $ledgerService->createEmpty();
checkLedger('empty ledger validates', $ledgerService->validate($ledger)['status'] === 'IDENTITY_DECISION_LEDGER_VALID');

$append = $ledgerService->appendDecision(
    $ledger,
    $case,
    'DISTINCT_DOCUMENTS',
    'reviewer:human-001',
    'The documents describe separate responsibilities and their full source evidence was compared.',
    '2026-12-18T18:30:00Z',
    $evidence
);
checkLedger('human decision appended', $append['status'] === 'IDENTITY_DECISION_LEDGER_VALID');
$ledger = $append['ledger'] ?? $ledger;
checkLedger('first record sequence and genesis link', ($ledger['records'][0]['sequence'] ?? null) === 1 && ($ledger['records'][0]['previous_record_hash'] ?? null) === IdentityDecisionLedger::GENESIS_HASH);
checkLedger('record contains source evidence digests', count($ledger['records'][0]['evidence_references'] ?? []) === 2);
checkLedger('record does not mutate sources', ($append['source_mutation_performed'] ?? true) === false);
checkLedger('ledger validates after append', $ledgerService->validate($ledger)['status'] === 'IDENTITY_DECISION_LEDGER_VALID');

$secondWithoutSupersedes = $ledgerService->appendDecision(
    $ledger, $case, 'CONFIRM_DUPLICATE', 'reviewer:human-002',
    'A second review reached a different conclusion.', '2026-12-18T18:31:00Z', $evidence
);
checkLedger('second decision without supersession rejected', $secondWithoutSupersedes['status'] === 'IDENTITY_DECISION_APPEND_REJECTED');

$second = $ledgerService->appendDecision(
    $ledger, $case, 'CONFIRM_DUPLICATE', 'reviewer:human-002',
    'A second review supersedes the earlier assessment after new evidence was inspected.',
    '2026-12-18T18:32:00Z', $evidence, $ledger['head_hash']
);
checkLedger('explicit decision revision appended', $second['status'] === 'IDENTITY_DECISION_LEDGER_VALID');
$revisedLedger = $second['ledger'] ?? $ledger;
checkLedger('decision history preserved as two records', count($revisedLedger['records']) === 2);
checkLedger('decision revision chain validates', $ledgerService->validate($revisedLedger)['status'] === 'IDENTITY_DECISION_LEDGER_VALID');

$tampered = $revisedLedger;
$tampered['records'][0]['rationale'] = 'Tampered rationale';
checkLedger('tampered record rejected', $ledgerService->validate($tampered)['status'] === 'IDENTITY_DECISION_LEDGER_INVALID');

$badEvidenceLedger = $revisedLedger;
$badEvidenceLedger['records'][0]['evidence_references'][0]['source_blob_sha'] = 'broken';
checkLedger('malformed stored evidence reference rejected', $ledgerService->validate($badEvidenceLedger)['status'] === 'IDENTITY_DECISION_LEDGER_INVALID');

$notPendingCase = $case;
$notPendingCase['status'] = 'DECIDED';
$notPendingAppend = $ledgerService->appendDecision($ledger, $notPendingCase, 'DISTINCT_DOCUMENTS', 'reviewer:human-004', 'A decided case must not be re-appended as pending.', '2026-12-18T18:35:00Z', $evidence);
checkLedger('non-pending review case rejected', $notPendingAppend['status'] === 'IDENTITY_DECISION_APPEND_REJECTED');

$badHead = $revisedLedger;
$badHead['head_hash'] = str_repeat('f', 64);
checkLedger('tampered ledger head rejected', $ledgerService->validate($badHead)['status'] === 'IDENTITY_DECISION_LEDGER_INVALID');

$missingRationale = $ledgerService->appendDecision(
    $ledger, $case, 'DISTINCT_DOCUMENTS', 'reviewer:human-003',
    '   ', '2026-12-18T18:33:00Z', $evidence
);
checkLedger('empty rationale rejected', $missingRationale['status'] === 'IDENTITY_DECISION_APPEND_REJECTED');

$missingEvidence = $ledgerService->appendDecision(
    $ledger, $case, 'DISTINCT_DOCUMENTS', 'reviewer:human-003',
    'Insufficient evidence is documented.', '2026-12-18T18:33:00Z', []
);
checkLedger('empty evidence list rejected', $missingEvidence['status'] === 'IDENTITY_DECISION_APPEND_REJECTED');

$badShaEvidence = $evidence;
$badShaEvidence[0]['source_blob_sha'] = 'not-a-sha';
$badEvidence = $ledgerService->appendDecision(
    $ledger, $case, 'DISTINCT_DOCUMENTS', 'reviewer:human-003',
    'Evidence reference malformed.', '2026-12-18T18:33:00Z', $badShaEvidence
);
checkLedger('malformed evidence SHA rejected', $badEvidence['status'] === 'IDENTITY_DECISION_APPEND_REJECTED');

$badTimestamp = $ledgerService->appendDecision(
    $ledger, $case, 'DISTINCT_DOCUMENTS', 'reviewer:human-003',
    'Timestamp is malformed.', 'yesterday', $evidence
);
checkLedger('implicit or malformed timestamp rejected', $badTimestamp['status'] === 'IDENTITY_DECISION_APPEND_REJECTED');

$impossibleCalendarDate = $ledgerService->appendDecision(
    $ledger, $case, 'DISTINCT_DOCUMENTS', 'reviewer:human-003',
    'Impossible calendar date must be rejected.', '2026-02-30T18:33:00Z', $evidence
);
checkLedger('impossible calendar date rejected', $impossibleCalendarDate['status'] === 'IDENTITY_DECISION_APPEND_REJECTED');

$impossibleLeapDay = $ledgerService->appendDecision(
    $ledger, $case, 'DISTINCT_DOCUMENTS', 'reviewer:human-003',
    'Non-leap-year February 29 must be rejected.', '2025-02-29T18:33:00Z', $evidence
);
checkLedger('non-leap-year February 29 rejected', $impossibleLeapDay['status'] === 'IDENTITY_DECISION_APPEND_REJECTED');

$timestampValidationLedger = $ledgerService->createEmpty();
$validLeapDay = $ledgerService->appendDecision(
    $timestampValidationLedger, $case, 'DISTINCT_DOCUMENTS', 'reviewer:human-003',
    'Leap-year February 29 is a valid calendar date.', '2024-02-29T18:33:00Z', $evidence
);
checkLedger('valid leap-year date accepted', $validLeapDay['status'] === 'IDENTITY_DECISION_LEDGER_VALID');


$unsupported = $ledgerService->appendDecision(
    $ledger, $case, 'AUTO_APPROVE', 'reviewer:human-003',
    'Unsupported decision code.', '2026-12-18T18:33:00Z', $evidence
);
checkLedger('unsupported decision code rejected', $unsupported['status'] === 'IDENTITY_DECISION_APPEND_REJECTED');

$wrongSupersedes = $ledgerService->appendDecision(
    $ledger, $case, 'CONFIRM_DUPLICATE', 'reviewer:human-002',
    'Wrong predecessor.', '2026-12-18T18:34:00Z', $evidence, str_repeat('a', 64)
);
checkLedger('incorrect supersession hash rejected', $wrongSupersedes['status'] === 'IDENTITY_DECISION_APPEND_REJECTED');

echo "\n=== IdentityDecisionLedger: {$passed} passed, {$failed} failed ===\n";
exit($failed === 0 ? 0 : 1);
