<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ArtifactEvidenceVerifier;
use IThink\AgiPhp\ArtifactStoreResolver;

function al184Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-184 FAIL: ' . $message);
    }
}

$base = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ithink-al184-' . bin2hex(random_bytes(6));
$store = $base . DIRECTORY_SEPARATOR . 'experiment';
mkdir($store, 0770, true);
$raw = "original sensor bytes\n";
$rawPath = $store . DIRECTORY_SEPARATOR . 'raw.bin';
file_put_contents($rawPath, $raw);
$rawRef = [
    'artifact_id' => 'ART-RAW-184',
    'sha256' => hash('sha256', $raw),
    'media_type' => 'application/octet-stream',
    'byte_length' => strlen($raw),
    'locator' => 'artifact-store://experiment/raw.bin',
    'role' => 'RAW_INSTRUMENT_OUTPUT',
];
$events = [[
    'event_id' => 'EV-184-01',
    'event_type' => 'RAW_ARTIFACT_REGISTERED',
    'artifact_refs' => [$rawRef],
]];
$verifier = new ArtifactEvidenceVerifier(new ArtifactStoreResolver($base));
$captureContext = [
    'equipment_ref' => ['id' => 'RIG-01', 'version' => '2'],
    'calibration_ref' => ['id' => 'CAL-07', 'version' => '1'],
    'acquisition_software_ref' => ['id' => 'DAQ-APP', 'version' => '4.2'],
    'capture_method' => 'direct sensor export',
    'operator_id' => 'operator:test',
];
$events[0]['payload'] = ['capture_context' => $captureContext];
$verifiedHeadHash = hash('sha256', 'AL-182 verified event-log head');
$report = $verifier->verify($events, $verifiedHeadHash);
al184Check($report['status'] === 'AL184_BYTE_INTEGRITY_VERIFIED', 'existing raw artifact with matching SHA-256 and byte length verifies');
al184Check($report['verified_artifact_count'] === 1, 'verified artifact count is explicit');
al184Check($report['source_head_hash'] === $verifiedHeadHash, 'artifact report is pinned to the verified AL-182 head hash');
al184Check($verifier->verify($events, 'not-a-digest')['violations'][0]['code'] === 'SOURCE_HEAD_HASH_INVALID', 'invalid source head hash is rejected');
al184Check($report['claims']['measurement_authenticity_verified'] === false, 'byte verification never claims measurement authenticity');

$missing = $rawRef;
$missing['artifact_id'] = 'ART-MISSING';
$missing['locator'] = 'artifact-store://experiment/not-present.bin';
$missingReport = $verifier->verify([['event_id' => 'EV-184-02', 'event_type' => 'RAW_ARTIFACT_REGISTERED', 'payload' => ['capture_context' => $captureContext], 'artifact_refs' => [$missing]]]);
al184Check($missingReport['status'] === 'AL184_INCOMPLETE', 'missing artifact produces incomplete package status');

$tampered = $rawRef;
$tampered['artifact_id'] = 'ART-TAMPERED';
$tampered['sha256'] = str_repeat('0', 64);
$tamperReport = $verifier->verify([['event_id' => 'EV-184-03', 'event_type' => 'RAW_ARTIFACT_REGISTERED', 'payload' => ['capture_context' => $captureContext], 'artifact_refs' => [$tampered]]]);
al184Check($tamperReport['status'] === 'AL184_FAILED', 'SHA-256 mismatch is a hard integrity failure');
al184Check($tamperReport['byte_integrity_status'] === 'FAILED', 'SHA-256 mismatch fails the byte-integrity axis');
al184Check($tamperReport['artifact_reports']['ART-TAMPERED']['status'] === 'SHA256_MISMATCH', 'hash mismatch is reported per artifact');

$wrongLength = $rawRef;
$wrongLength['artifact_id'] = 'ART-WRONG-LENGTH';
$wrongLength['byte_length']++;
$lengthReport = $verifier->verify([['event_id' => 'EV-184-04', 'event_type' => 'RAW_ARTIFACT_REGISTERED', 'payload' => ['capture_context' => $captureContext], 'artifact_refs' => [$wrongLength]]]);
al184Check($lengthReport['status'] === 'AL184_FAILED', 'byte-length mismatch is a hard integrity failure');

$unsupported = $rawRef;
$unsupported['artifact_id'] = 'ART-REMOTE';
$unsupported['locator'] = 'https://example.invalid/raw.bin';
$remoteReport = $verifier->verify([['event_id' => 'EV-184-05', 'event_type' => 'RAW_ARTIFACT_REGISTERED', 'payload' => ['capture_context' => $captureContext], 'artifact_refs' => [$unsupported]]]);
al184Check($remoteReport['status'] === 'AL184_INCOMPLETE', 'network and arbitrary URL locators are not followed');

$derivedBytes = "derived analysis output\n";
$derivedPath = $store . DIRECTORY_SEPARATOR . 'derived.csv';
file_put_contents($derivedPath, $derivedBytes);
$derived = $rawRef;
$derived['sha256'] = hash('sha256', $derivedBytes);
$derived['byte_length'] = strlen($derivedBytes);
$derived['locator'] = 'artifact-store://experiment/derived.csv';
$derived['artifact_id'] = 'ART-DERIVED';
$derived['role'] = 'DERIVED_ANALYSIS_OUTPUT';
$derived['source_artifact_ids'] = ['ART-RAW-184'];
$derived['derivation'] = [
    'software_ref' => ['id' => 'SOFTWARE-1', 'version' => '2.1'],
    'workflow_ref' => ['id' => 'WORKFLOW-1', 'version' => '3'],
    'parameters_sha256' => hash('sha256', 'parameters'),
    'created_by_event_id' => 'EV-184-06',
];
$lineageReport = $verifier->verify([
    ['event_id' => 'EV-184-01', 'event_type' => 'RAW_ARTIFACT_REGISTERED', 'payload' => ['capture_context' => $captureContext], 'artifact_refs' => [$rawRef]],
    ['event_id' => 'EV-184-06', 'event_type' => 'ANALYSIS_EXECUTED', 'artifact_refs' => [$derived]],
]);
al184Check($lineageReport['status'] === 'AL184_BYTE_INTEGRITY_VERIFIED', 'complete byte and provenance evidence receives the package verified status');
al184Check($lineageReport['lineage']['edge_count'] === 1, 'derived artifact is linked to its exact source artifact');
al184Check($lineageReport['lineage']['acyclic'] === true, 'acyclic lineage graph is reported');
al184Check($lineageReport['lineage']['status'] === 'COMPLETE', 'complete derivation metadata produces a complete lineage report');

$incompleteDerived = $derived;
$incompleteDerived['artifact_id'] = 'ART-DERIVED-INCOMPLETE';
unset($incompleteDerived['derivation']);
$incompleteReport = $verifier->verify([
    ['event_id' => 'EV-184-01', 'event_type' => 'RAW_ARTIFACT_REGISTERED', 'payload' => ['capture_context' => $captureContext], 'artifact_refs' => [$rawRef]],
    ['event_id' => 'EV-184-07', 'event_type' => 'ANALYSIS_EXECUTED', 'artifact_refs' => [$incompleteDerived]],
]);
al184Check($incompleteReport['status'] === 'AL184_INCOMPLETE', 'derived artifact without workflow metadata is incomplete');

$cycleA = $derived;
$cycleA['artifact_id'] = 'ART-CYCLE-A';
$cycleA['source_artifact_ids'] = ['ART-CYCLE-B'];
$cycleA['derivation']['created_by_event_id'] = 'EV-184-08';
$cycleB = $derived;
$cycleB['artifact_id'] = 'ART-CYCLE-B';
$cycleB['source_artifact_ids'] = ['ART-CYCLE-A'];
$cycleB['derivation']['created_by_event_id'] = 'EV-184-08';
$cycleReport = $verifier->verify([
    ['event_id' => 'EV-184-08', 'event_type' => 'ANALYSIS_EXECUTED', 'artifact_refs' => [$cycleA, $cycleB]],
]);
al184Check($cycleReport['lineage']['acyclic'] === false, 'lineage cycles are detected');
al184Check($cycleReport['lineage']['status'] === 'INVALID', 'cyclic lineage is explicitly invalid');

$traversal = $rawRef;
$traversal['artifact_id'] = 'ART-TRAVERSAL';
$traversal['locator'] = 'artifact-store://experiment/%2e%2e/secret';
$traversalReport = $verifier->verify([['event_id' => 'EV-184-09', 'event_type' => 'RAW_ARTIFACT_REGISTERED', 'artifact_refs' => [$traversal]]]);
al184Check($traversalReport['artifact_reports']['ART-TRAVERSAL']['status'] === 'LOCATOR_PATH_INVALID', 'path traversal locator is rejected');

$duplicateReport = $verifier->verify([
    ['event_id' => 'EV-184-10', 'event_type' => 'ACTION_RECORDED', 'artifact_refs' => [$rawRef]],
    ['event_id' => 'EV-184-11', 'event_type' => 'ACTION_RECORDED', 'artifact_refs' => [$rawRef]],
]);
al184Check($duplicateReport['status'] === 'AL184_FAILED', 'duplicate artifact IDs invalidate the evidence package instead of overwriting records');

$missingCapture = $verifier->verify([[
    'event_id' => 'EV-184-12',
    'event_type' => 'RAW_ARTIFACT_REGISTERED',
    'artifact_refs' => [$rawRef],
]]);
al184Check($missingCapture['status'] === 'AL184_INCOMPLETE', 'raw artifact without equipment/calibration/software capture context is incomplete');
al184Check($missingCapture['byte_integrity_status'] === 'VERIFIED' && $missingCapture['claims']['byte_integrity_verified'] === true, 'verified bytes remain distinct from incomplete capture provenance');
al184Check($missingCapture['lineage']['status'] === 'INCOMPLETE', 'missing capture context is reflected in lineage completeness');

$missingParent = $derived;
$missingParent['artifact_id'] = 'ART-MISSING-PARENT';
$missingParent['source_artifact_ids'] = ['ART-NOT-IN-ARCHIVE'];
$missingParent['derivation']['created_by_event_id'] = 'EV-184-13';
$missingParentReport = $verifier->verify([[
    'event_id' => 'EV-184-13',
    'event_type' => 'ANALYSIS_EXECUTED',
    'artifact_refs' => [$missingParent],
]]);
al184Check($missingParentReport['status'] === 'AL184_INCOMPLETE', 'missing lineage parent is preserved as an explicit provenance gap');

$duplicateEventIdArtifact = $derived;
$duplicateEventIdArtifact['artifact_id'] = 'ART-DUPLICATE-EVENT';
$duplicateEventIdArtifact['derivation']['created_by_event_id'] = 'EV-184-DUP';
$duplicateEventIdReport = $verifier->verify([
    ['event_id' => 'EV-184-DUP', 'event_type' => 'ACTION_RECORDED'],
    ['event_id' => 'EV-184-DUP', 'event_type' => 'ANALYSIS_EXECUTED', 'artifact_refs' => [$duplicateEventIdArtifact]],
]);
al184Check($duplicateEventIdReport['status'] === 'AL184_FAILED', 'duplicate event IDs make derived artifact creation provenance ambiguous');
al184Check($duplicateEventIdReport['lineage']['status'] === 'INVALID', 'duplicate event IDs invalidate declared provenance');

$roleMismatch = $derived;
$roleMismatch['artifact_id'] = 'ART-ROLE-MISMATCH';
$roleMismatch['role'] = 'ANALYSIS_OUTPUT';
$roleMismatchReport = $verifier->verify([[
    'event_id' => 'EV-184-17',
    'event_type' => 'ANALYSIS_EXECUTED',
    'artifact_refs' => [$roleMismatch],
]]);
al184Check($roleMismatchReport['status'] === 'AL184_FAILED', 'source_artifact_ids require an explicit DERIVED_ role');

$wrongEventTypeDerived = $derived;
$wrongEventTypeDerived['artifact_id'] = 'ART-DERIVED-WRONG-EVENT';
$wrongEventTypeDerived['derivation']['created_by_event_id'] = 'EV-184-20';
$wrongEventTypeReport = $verifier->verify([[
    'event_id' => 'EV-184-20',
    'event_type' => 'RAW_ARTIFACT_REGISTERED',
    'payload' => ['capture_context' => $captureContext],
    'artifact_refs' => [$wrongEventTypeDerived],
]]);
al184Check($wrongEventTypeReport['status'] === 'AL184_FAILED', 'derived artifact cannot be recorded as raw instrument output');
al184Check($wrongEventTypeReport['lineage']['status'] === 'INVALID', 'derived-versus-raw event mismatch invalidates provenance');

$futureDerived = $derived;
$futureDerived['derivation']['created_by_event_id'] = 'EV-184-18';
$futureParentReport = $verifier->verify([
    [
        'event_id' => 'EV-184-18',
        'sequence' => 1,
        'event_type' => 'ANALYSIS_EXECUTED',
        'artifact_refs' => [$futureDerived],
    ],
    [
        'event_id' => 'EV-184-19',
        'sequence' => 2,
        'event_type' => 'RAW_ARTIFACT_REGISTERED',
        'payload' => ['capture_context' => $captureContext],
        'artifact_refs' => [$rawRef],
    ],
]);
al184Check($futureParentReport['status'] === 'AL184_FAILED', 'derived output cannot cite an artifact registered later in event history');
al184Check($futureParentReport['lineage']['status'] === 'INVALID', 'non-chronological lineage is invalid');

$numericId = $rawRef;
$numericId['artifact_id'] = '0';
$numericIdReport = $verifier->verify([['event_id' => 'EV-184-16', 'event_type' => 'RAW_ARTIFACT_REGISTERED', 'payload' => ['capture_context' => $captureContext], 'artifact_refs' => [$numericId]]]);
al184Check($numericIdReport['verified_artifact_count'] === 1, 'numeric-looking artifact IDs are handled without PHP array-key type errors');

$emptyReport = $verifier->verify([]);
al184Check($emptyReport['status'] === 'AL184_INCOMPLETE', 'empty event history cannot receive a verified status');
$noArtifactsReport = $verifier->verify([['event_id' => 'EV-184-14', 'event_type' => 'ACTION_RECORDED']]);
al184Check($noArtifactsReport['status'] === 'AL184_INCOMPLETE', 'event history without artifact references cannot receive a verified status');

if (function_exists('symlink')) {
    $outside = dirname($base) . DIRECTORY_SEPARATOR . 'ithink-al184-outside-' . bin2hex(random_bytes(6)) . '.bin';
    file_put_contents($outside, 'outside');
    $linkPath = $store . DIRECTORY_SEPARATOR . 'escape-link.bin';
    if (@symlink($outside, $linkPath)) {
        $escape = $rawRef;
        $escape['artifact_id'] = 'ART-SYMLINK-ESCAPE';
        $escape['locator'] = 'artifact-store://experiment/escape-link.bin';
        $escapeReport = $verifier->verify([['event_id' => 'EV-184-15', 'event_type' => 'RAW_ARTIFACT_REGISTERED', 'payload' => ['capture_context' => $captureContext], 'artifact_refs' => [$escape]]]);
        al184Check($escapeReport['artifact_reports']['ART-SYMLINK-ESCAPE']['status'] === 'LOCATOR_ESCAPES_STORE_ROOT', 'symlink escaping the configured root is rejected');
        @unlink($linkPath);
    }
    @unlink($outside);
}

$invalidCollection = $verifier->verify(['not-an-event']);
al184Check($invalidCollection['violations'] !== [], 'malformed event entries are reported');

@unlink($derivedPath);
@unlink($rawPath);
@rmdir($store);
@rmdir($base);

echo "PASS: AL-184 artifact evidence verifier checks\n";
