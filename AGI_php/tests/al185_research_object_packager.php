<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\ArtifactStoreResolver;
use IThink\AgiPhp\ExperimentEventLedger;
use IThink\AgiPhp\ResearchObjectPackager;

function al185Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-185 FAIL: ' . $message);
    }
}

$base = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ithink-al185-' . bin2hex(random_bytes(6));
$store = $base . DIRECTORY_SEPARATOR . 'artifact-store';
$experimentStore = $store . DIRECTORY_SEPARATOR . 'experiment';
$packages = $base . DIRECTORY_SEPARATOR . 'packages';
mkdir($experimentStore, 0770, true);
mkdir($packages, 0770, true);

$bytes = "IThink AL-185 source measurement\n";
$sourcePath = $experimentStore . DIRECTORY_SEPARATOR . 'sensor.bin';
file_put_contents($sourcePath, $bytes);
$sha256 = hash('sha256', $bytes);
$headHash = null;

$captureContext = [
    'equipment_ref' => ['id' => 'SENSOR-01', 'version' => '1.0'],
    'calibration_ref' => ['id' => 'CAL-01', 'version' => '2026-01'],
    'acquisition_software_ref' => ['id' => 'DAQ', 'version' => '2.0'],
    'capture_method' => 'direct export',
    'operator_id' => 'operator:test',
];
$artifactRef = [
    'artifact_id' => 'ART-185-RAW-01',
    'sha256' => $sha256,
    'media_type' => 'application/octet-stream',
    'byte_length' => strlen($bytes),
    'locator' => 'artifact-store://experiment/sensor.bin',
    'role' => 'RAW_INSTRUMENT_OUTPUT',
];
$events = [[
    'format_version' => 1,
    'experiment_id' => 'EXP-185-01',
    'sequence' => 1,
    'event_id' => 'EV-185-01',
    'event_type' => 'RAW_ARTIFACT_REGISTERED',
    'occurred_at' => '2026-12-22T10:00:00Z',
    'recorded_at' => '2026-12-22T10:00:01Z',
    'actor_id' => 'operator:test',
    'reason' => 'Register primary sensor output.',
    'payload' => ['capture_context' => $captureContext],
    'artifact_refs' => [$artifactRef],
    'previous_event_hash' => ExperimentEventLedger::GENESIS_HASH,
    'event_hash' => str_repeat('0', 64),
]];
$eventHashInput = $events[0];
unset($eventHashInput['event_hash']);
$events[0]['event_hash'] = hash('sha256', ExperimentEventLedger::canonicalJson($eventHashInput));
$headHash = $events[0]['event_hash'];
$ledgerIntegrity = [
    'status' => 'AL182_INTEGRITY_VERIFIED_LOCAL',
    'head_hash' => $headHash,
    'experiment_id' => 'EXP-185-01',
    'event_count' => 1,
];
$lifecycle = [
    'status' => 'AL183_STATE_VALID',
    'source_head_hash' => $headHash,
    'violations' => [],
    'experiment_id' => 'EXP-185-01',
];
$artifactEvidence = [
    'status' => 'AL184_BYTE_INTEGRITY_VERIFIED',
    'source_head_hash' => $headHash,
    'source_event_count' => 1,
    'byte_integrity_status' => 'VERIFIED',
    'lineage' => ['status' => 'COMPLETE'],
    'violations' => [],
    'artifact_reports' => [
        'ART-185-RAW-01' => [
            'artifact_id' => 'ART-185-RAW-01',
            'status' => 'BYTE_INTEGRITY_VERIFIED',
            'expected_sha256' => $sha256,
            'actual_sha256' => $sha256,
            'expected_byte_length' => strlen($bytes),
            'actual_byte_length' => strlen($bytes),
            'media_type' => 'application/octet-stream',
            'locator' => 'artifact-store://experiment/sensor.bin',
            'role' => 'RAW_INSTRUMENT_OUTPUT',
        ],
    ],
];

$packager = new ResearchObjectPackager(new ArtifactStoreResolver($store));
$created = $packager->build($events, $ledgerIntegrity, $lifecycle, $artifactEvidence, $packages, 'EXP-185-01');
al185Check($created['status'] === 'AL185_PACKAGE_CREATED', 'verified evidence creates a complete package');
al185Check($created['package_status'] === 'COMPLETE', 'complete source evidence remains complete in the package report');
al185Check($created['included_artifact_count'] === 1, 'verified primary artifact is copied into payload');
al185Check($created['verification']['status'] === 'AL185_PACKAGE_VALID', 'builder validates its BagIt and RO-Crate output before publishing');
al185Check(is_file($created['package_path'] . '/bagit.txt'), 'BagIt declaration is present');
al185Check(is_file($created['package_path'] . '/manifest-sha256.txt'), 'SHA-256 payload manifest is present');
al185Check(is_file($created['package_path'] . '/manifest-sha512.txt'), 'SHA-512 payload manifest is present');
al185Check(is_file($created['package_path'] . '/tagmanifest-sha256.txt'), 'tag manifest is present');
al185Check(is_file($created['package_path'] . '/ro-crate-metadata.json'), 'RO-Crate metadata document is present');
al185Check(file_get_contents($created['package_path'] . '/data/artifacts/artifact-000001.bin') === $bytes, 'artifact bytes are copied without transformation');

$supplementalPayloads = [
    'data/supplemental/transfer-evaluation-evidence.json' => [
        'schema_id' => 'ithink.transfer-evaluation-evidence',
        'schema_version' => '1.0.0',
        'content_sha256' => hash('sha256', 'synthetic supplemental evidence'),
    ],
];
$createdWithSupplement = $packager->build(
    $events,
    $ledgerIntegrity,
    $lifecycle,
    $artifactEvidence,
    $packages,
    'EXP-185-SUPPLEMENT',
    $supplementalPayloads
);
al185Check($createdWithSupplement['status'] === 'AL185_PACKAGE_CREATED', 'AL-185 accepts an optional supplemental evidence payload');
al185Check(is_file($createdWithSupplement['package_path'] . '/data/supplemental/transfer-evaluation-evidence.json'), 'supplemental evidence is included in the BagIt data payload');
$supplementVerified = ResearchObjectPackager::verifyPackage($createdWithSupplement['package_path']);
al185Check($supplementVerified['status'] === 'AL185_PACKAGE_VALID', 'BagIt and RO-Crate manifests cover supplemental evidence');
$supplementPackageReport = json_decode((string) file_get_contents($createdWithSupplement['package_path'] . '/data/package-report.json'), true);
al185Check(($supplementPackageReport['coverage']['supplemental_payloads'] ?? null) === 'INCLUDED_AND_BAGIT_HASHED', 'package report identifies supplemental payload coverage');

$verifiedAgain = ResearchObjectPackager::verifyPackage($created['package_path']);
al185Check($verifiedAgain['status'] === 'AL185_PACKAGE_VALID', 'standalone package verification works without the source database');
al185Check($verifiedAgain['claims']['package_authenticity_verified'] === false, 'manifest verification does not claim package authenticity');

$tamperedPath = $created['package_path'] . '/data/artifacts/artifact-000001.bin';
file_put_contents($tamperedPath, 'tampered');
$tampered = ResearchObjectPackager::verifyPackage($created['package_path']);
al185Check($tampered['status'] === 'AL185_PACKAGE_INVALID', 'payload tampering is detected from the manifest');
al185Check(in_array('PAYLOAD_DIGEST_MISMATCH:data/artifacts/artifact-000001.bin', $tampered['errors'], true), 'tamper report identifies the exact payload path');

file_put_contents($sourcePath, "changed between AL-184 and AL-185");
$sourceChanged = $packager->build($events, $ledgerIntegrity, $lifecycle, $artifactEvidence, $packages, 'EXP-185-SOURCE-CHANGED');
al185Check($sourceChanged['status'] === 'AL185_FAILED', 'source bytes changed after AL-184 cannot be packaged');
file_put_contents($sourcePath, $bytes);

$incompleteEvidence = $artifactEvidence;
$incompleteEvidence['status'] = 'AL184_INCOMPLETE';
$incompleteEvidence['byte_integrity_status'] = 'INCOMPLETE';
$incompleteEvidence['lineage']['status'] = 'INCOMPLETE';
$incompleteEvidence['artifact_reports']['ART-185-RAW-01']['status'] = 'FILE_NOT_FOUND';
$incompleteEvidence['artifact_reports']['ART-185-RAW-01']['actual_sha256'] = null;
$incompleteEvidence['artifact_reports']['ART-185-RAW-01']['actual_byte_length'] = null;
$incomplete = $packager->build($events, $ledgerIntegrity, $lifecycle, $incompleteEvidence, $packages, 'EXP-185-02');
al185Check($incomplete['status'] === 'AL185_INCOMPLETE_PACKAGE_CREATED', 'incomplete scientific evidence can be preserved without being promoted');
al185Check($incomplete['package_status'] === 'INCOMPLETE', 'package report retains incomplete status');
al185Check($incomplete['omitted_artifact_count'] === 1, 'unverified artifact is not silently copied');
al185Check($incomplete['verification']['status'] === 'AL185_PACKAGE_VALID', 'incomplete research evidence can still have a valid BagIt container');
$incompleteReport = json_decode((string) file_get_contents($incomplete['package_path'] . '/data/package-report.json'), true);
al185Check($incompleteReport['claims']['scientific_validity_verified'] === false, 'incomplete package explicitly does not claim scientific validity');

$tamperedEvents = $events;
$tamperedEvents[0]['reason'] = 'Changed after AL-182 verification.';
$tamperedHistory = $packager->build($tamperedEvents, $ledgerIntegrity, $lifecycle, $artifactEvidence, $packages, 'EXP-185-TAMPERED-HISTORY');
al185Check($tamperedHistory['error'] === 'AL182_EXPORTED_HISTORY_INVALID', 'package builder independently rejects modified exported event history');

$changedEvidenceHead = $artifactEvidence;
$changedEvidenceHead['source_head_hash'] = str_repeat('b', 64);
$evidenceHeadMismatch = $packager->build($events, $ledgerIntegrity, $lifecycle, $changedEvidenceHead, $packages, 'EXP-185-EVIDENCE-HEAD');
al185Check($evidenceHeadMismatch['error'] === 'AL184_REPORT_NOT_ACCEPTABLE_OR_NOT_PINNED_TO_HEAD', 'AL-184 report must be pinned to the same event head');

$badHead = $ledgerIntegrity;
$badHead['head_hash'] = str_repeat('f', 64);
$headMismatch = $packager->build($events, $badHead, $lifecycle, $artifactEvidence, $packages, 'EXP-185-03');
al185Check($headMismatch['status'] === 'AL185_FAILED', 'different source heads cannot be combined');
al185Check($headMismatch['error'] === 'AL182_EXPORTED_HISTORY_INVALID', 'a detached event chain cannot be rebound to a different head hash');

$wrongExperiment = $lifecycle;
$wrongExperiment['experiment_id'] = 'EXP-OTHER';
$experimentMismatch = $packager->build($events, $ledgerIntegrity, $wrongExperiment, $artifactEvidence, $packages, 'EXP-185-SCOPE');
al185Check($experimentMismatch['error'] === 'EXPERIMENT_ID_SCOPE_MISMATCH', 'AL-182 and AL-183 experiment identities must match');

$badLifecycle = $lifecycle;
$badLifecycle['status'] = 'AL183_SEQUENCE_INVALID';
$invalidLifecycle = $packager->build($events, $ledgerIntegrity, $badLifecycle, $artifactEvidence, $packages, 'EXP-185-04');
al185Check($invalidLifecycle['status'] === 'AL185_FAILED', 'invalid event sequence cannot be packaged as a valid research object');

$badArtifactReport = $artifactEvidence;
$badArtifactReport['status'] = 'AL184_FAILED';
$failedEvidence = $packager->build($events, $ledgerIntegrity, $lifecycle, $badArtifactReport, $packages, 'EXP-185-05');
al185Check($failedEvidence['status'] === 'AL185_FAILED', 'hard artifact integrity failure blocks packaging');

$invalidPackageId = $packager->build($events, $ledgerIntegrity, $lifecycle, $artifactEvidence, $packages, '../escape');
al185Check($invalidPackageId['error'] === 'PACKAGE_ID_INVALID', 'package ID cannot inject path traversal');

$existing = $packager->build($events, $ledgerIntegrity, $lifecycle, $artifactEvidence, $packages, 'EXP-185-01');
al185Check($existing['error'] === 'PACKAGE_DESTINATION_ALREADY_EXISTS', 'existing package is never overwritten');

$emptyEvidence = $artifactEvidence;
$emptyEvidence['artifact_reports'] = [];
$emptyEvidence['artifact_count'] = 0;
$emptyEvents = $events;
$emptyEvents[0]['artifact_refs'] = [];
$emptyHashInput = $emptyEvents[0];
unset($emptyHashInput['event_hash']);
$emptyEvents[0]['event_hash'] = hash('sha256', ExperimentEventLedger::canonicalJson($emptyHashInput));
$emptyHeadHash = $emptyEvents[0]['event_hash'];
$emptyLedgerIntegrity = $ledgerIntegrity;
$emptyLedgerIntegrity['head_hash'] = $emptyHeadHash;
$emptyLifecycle = $lifecycle;
$emptyLifecycle['source_head_hash'] = $emptyHeadHash;
$emptyEvidence['source_head_hash'] = $emptyHeadHash;
$emptyEvidence['source_event_count'] = 1;
$emptyEvidence['status'] = 'AL184_INCOMPLETE';
$emptyEvidence['byte_integrity_status'] = 'NOT_ASSESSED';
$emptyEvidence['lineage']['status'] = 'NOT_ASSESSED';
$noArtifactPackage = $packager->build($emptyEvents, $emptyLedgerIntegrity, $emptyLifecycle, $emptyEvidence, $packages, 'EXP-185-06');
al185Check($noArtifactPackage['status'] === 'AL185_INCOMPLETE_PACKAGE_CREATED', 'absence of artifacts is represented as incomplete rather than complete');

$symlinkPackage = $packages . DIRECTORY_SEPARATOR . 'EXP-185-SYMLINK';
mkdir($symlinkPackage . DIRECTORY_SEPARATOR . 'data', 0770, true);
file_put_contents($symlinkPackage . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'payload.bin', 'x');
if (function_exists('symlink')) {
    @symlink($symlinkPackage . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'payload.bin',
        $symlinkPackage . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'link.bin');
    if (is_link($symlinkPackage . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'link.bin')) {
        $symlinkResult = ResearchObjectPackager::verifyPackage($symlinkPackage);
        al185Check($symlinkResult['status'] === 'AL185_PACKAGE_INVALID', 'package verifier rejects symlinks');
    }
}

$removeTree = static function (string $path) use (&$removeTree): void {
    if (is_link($path) || is_file($path)) {
        @unlink($path);
        return;
    }
    if (!is_dir($path)) {
        return;
    }
    foreach (scandir($path) ?: [] as $entry) {
        if ($entry !== '.' && $entry !== '..') {
            $removeTree($path . DIRECTORY_SEPARATOR . $entry);
        }
    }
    @rmdir($path);
};
$removeTree($base);

echo "AL-185 checks passed.\n";
