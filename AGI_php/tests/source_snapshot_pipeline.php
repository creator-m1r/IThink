<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Hippocampus\GitBlobShaVerifier;
use IThink\AgiPhp\Brain\Hippocampus\SourceSnapshotScanner;
use IThink\AgiPhp\Brain\Hippocampus\SourceSnapshotCatalog;
use IThink\AgiPhp\Brain\Hippocampus\SqlCandidateMemoryImporter;
use IThink\AgiPhp\Brain\Cerebellum\SqlKnowledgeScanner;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/autoload.php';

function pipelineCheck(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$agiRoot = dirname(__DIR__);
$iThinkRoot = dirname($agiRoot);
$manifestPath = $agiRoot . '/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json';
pipelineCheck(is_file($manifestPath), 'Full transfer manifest must exist.');

$manifest = json_decode((string) file_get_contents($manifestPath), true, 512, JSON_THROW_ON_ERROR);
pipelineCheck(is_array($manifest), 'Transfer manifest must be a JSON object.');
pipelineCheck(($manifest['manifest_format'] ?? null) === SourceSnapshotScanner::MANIFEST_FORMAT, 'Manifest format must be versioned.');
pipelineCheck(count($manifest['entries']) === (int) $manifest['file_count'], 'Manifest entry count must match file_count.');
pipelineCheck((int) $manifest['file_count'] >= 2000, 'Full source snapshot must contain the bulk of the source tree.');

$snapshotScanner = new SourceSnapshotScanner();
$verification = $snapshotScanner->verifyManifest($iThinkRoot, $manifest);
pipelineCheck(
    $verification['status'] === 'MANIFEST_VERIFIED' && $verification['errors'] === []
        && $verification['checked_files'] === (int) $manifest['file_count'],
    'Full source snapshot must verify against SHA-256 and Git blob SHA-1 manifest.'
);

$tamperedManifest = $manifest;
$tamperedManifest['entries'][0]['sha256'] = str_repeat('0', 64);
$tamperedResult = $snapshotScanner->verifyManifest($iThinkRoot, $tamperedManifest);
pipelineCheck(
    $tamperedResult['status'] === 'MANIFEST_MISMATCH'
        && str_contains(implode('|', $tamperedResult['errors']), 'sha256_mismatch:'),
    'Manifest verification must reject byte changes.'
);

$catalog = SourceSnapshotCatalog::fromFile($iThinkRoot, $manifestPath);
$formulaTargetPath = null;
foreach ($catalog->targetPaths() as $candidateTargetPath) {
    if (str_ends_with($candidateTargetPath, '/27-formulas.sql')) {
        $formulaTargetPath = $candidateTargetPath;
        break;
    }
}
pipelineCheck($formulaTargetPath !== null, 'Formula snapshot must be listed in the manifest.');
$formulaDescriptor = $catalog->describeTargetFile($formulaTargetPath);
pipelineCheck(
    str_ends_with($formulaDescriptor['source_path'], '/27-formulas.sql')
        && $formulaDescriptor['source_blob_sha'] === 'eac69f6651d5f4977687ef972e66d4fe50b29eac',
    'Catalog must bind target file to exact source provenance.'
);

$gitBlob = new GitBlobShaVerifier();
$fixtureSql = <<<'SQL'
-- Schema fixture
CREATE TABLE item (
    id INTEGER PRIMARY KEY,
    label VARCHAR(40) NOT NULL
);
INSERT INTO item (id, label) VALUES (1, 'alpha'), (2, 'beta');
UPDATE item SET label = 'gamma' WHERE id = 2;
DELETE FROM item WHERE id = 1;
INSERT INTO item (id, label) VALUES (3, NOW());
SQL;
$fixtureSource = [
    'origin_repository' => 'external_knowledge_source',
    'origin_commit' => str_repeat('a', 40),
    'source_path' => 'knowledge/snapshot/fixture.sql',
    'source_blob_sha' => $gitBlob->calculate($fixtureSql),
];
$scanner = new SqlKnowledgeScanner();
$scan = $scanner->scan($fixtureSql, $fixtureSource, 'RIGHTS_REVIEW_REQUIRED');
pipelineCheck($scan['format'] === SqlKnowledgeScanner::FORMAT, 'Scan report format must be versioned.');
pipelineCheck($scan['statement_count'] === 5, 'All SQL statements must be segmented.');
pipelineCheck($scan['statement_kinds']['CREATE_TABLE'] === 1, 'CREATE TABLE must be classified.');
pipelineCheck($scan['statement_kinds']['INSERT'] === 2, 'Both INSERT statements must be classified.');
pipelineCheck($scan['statement_kinds']['UPDATE'] === 1, 'UPDATE must be classified.');
pipelineCheck($scan['statement_kinds']['DELETE'] === 1, 'DELETE must be counted as an unsupported statement kind.');
pipelineCheck($scan['parsed_schema_count'] === 1, 'Schema reference must be parsed.');
pipelineCheck($scan['parsed_row_statement_count'] === 1 && $scan['parsed_row_count'] === 2, 'Two valid rows must be parsed.');
pipelineCheck($scan['parsed_operation_count'] === 1, 'One operation candidate must be parsed.');
pipelineCheck($scan['schema_reference_count'] === 1, 'One schema candidate must be emitted.');
pipelineCheck($scan['row_candidate_count'] === 2, 'Two row candidates must be emitted.');
pipelineCheck($scan['operation_candidate_count'] === 1, 'One operation candidate must be emitted.');
pipelineCheck($scan['issue_count'] === 1 && $scan['issues'][0]['code'] === 'INSERT_PARSE_ERROR', 'Unsupported expression must be reported without silently dropping the statement.');
pipelineCheck(
    $scan['execution_status'] === 'NOT_EXECUTABLE' && $scan['sql_executed'] === false,
    'Scan must remain passive and non-executable.'
);
$scanAgain = $scanner->scan($fixtureSql, $fixtureSource, 'RIGHTS_REVIEW_REQUIRED');
pipelineCheck($scan['row_candidates'][0]['candidate_id'] === $scanAgain['row_candidates'][0]['candidate_id'], 'Row candidate identity must be deterministic.');
pipelineCheck($scan['schema_references'][0]['schema_id'] === $scanAgain['schema_references'][0]['schema_id'], 'Schema reference identity must be deterministic.');
pipelineCheck($scan['operation_candidates'][0]['candidate_id'] === $scanAgain['operation_candidates'][0]['candidate_id'], 'Operation candidate identity must be deterministic.');

$mismatchRejected = false;
try {
    $changedSource = $fixtureSource;
    $changedSource['source_blob_sha'] = str_repeat('b', 40);
    $scanner->scan($fixtureSql, $changedSource, 'RIGHTS_REVIEW_REQUIRED');
} catch (InvalidArgumentException $error) {
    $mismatchRejected = str_contains($error->getMessage(), 'SOURCE_HASH_MISMATCH');
}
pipelineCheck($mismatchRejected, 'Scanner must reject a source whose Git blob SHA does not match.');

$limitRejected = false;
try {
    $scanner->scan($fixtureSql, $fixtureSource, 'RIGHTS_REVIEW_REQUIRED', true, 1);
} catch (InvalidArgumentException $error) {
    $limitRejected = str_contains($error->getMessage(), 'SCAN_CANDIDATE_LIMIT_EXCEEDED');
}
pipelineCheck($limitRejected, 'Candidate limit overflow must fail without silent truncation.');

$pdo = new PDO('sqlite::memory:');
MemoryDatabase::configure($pdo, 5000);
$memoryDatabase = MemoryDatabase::fromPdo($pdo);
$memoryDatabase->installSchema($iThinkRoot . '/database/schema/001_memory_core.sql');
$memory = new MemoryRepository($pdo);
$importer = new SqlCandidateMemoryImporter($pdo, $memory);
$importResult = $importer->importScanResult($scan);
pipelineCheck($importResult['status'] === 'IMPORT_COMPLETED', 'Scan result must import explicitly.');
pipelineCheck($importResult['total_candidates'] === 4 && $importResult['imported_count'] === 4, 'All four candidates must be imported.');
pipelineCheck($importResult['unchanged_count'] === 0, 'First import must not report unchanged records.');
pipelineCheck($importResult['execution_status'] === 'NOT_EXECUTABLE' && $importResult['automatic_promotion'] === false, 'Import must preserve non-execution and non-promotion.');
$retryImport = $importer->importScanResult($scan);
pipelineCheck(
    $retryImport['imported_count'] === 0 && $retryImport['unchanged_count'] === 4,
    'Identical re-import must be idempotent.'
);

$rowCandidate = $scan['row_candidates'][0];
$rowRecordId = 'unified-sql-row-candidate-' . substr($rowCandidate['fingerprint'], 0, 40);
$rowRecord = $memory->getRecord($rowRecordId);
pipelineCheck(is_array($rowRecord), 'Imported row candidate must be readable from SQL memory.');
pipelineCheck($rowRecord['namespace_key'] === SqlCandidateMemoryImporter::NAMESPACE, 'Imported record must use the unified memory namespace.');
pipelineCheck($rowRecord['record_type'] === 'sql_row_candidate', 'Imported record type must identify row candidate.');
pipelineCheck($rowRecord['lifecycle_status'] === 'candidate', 'Imported record must remain a candidate.');
pipelineCheck($rowRecord['content']['execution_status'] === 'NOT_EXECUTABLE', 'Imported content must remain non-executable.');
pipelineCheck($rowRecord['content']['review_required'] === true, 'Imported content must require review.');
pipelineCheck(
    MemoryRepository::encodeCanonical($rowRecord['content']['candidate']) === MemoryRepository::encodeCanonical($rowCandidate),
    'Imported candidate envelope must be preserved without loss.'
);

$sourceLink = $pdo->prepare('SELECT COUNT(*) FROM memory_record_sources WHERE record_id = :id AND source_role = :role');
$sourceLink->execute([':id' => $rowRecordId, ':role' => 'origin']);
pipelineCheck((int) $sourceLink->fetchColumn() === 1, 'Imported candidate must be linked to its source snapshot.');
$evidenceCount = $pdo->prepare('SELECT COUNT(*) FROM memory_evidence WHERE record_id = :id AND evidence_type = :type');
$evidenceCount->execute([':id' => $rowRecordId, ':type' => 'sql_candidate_provenance']);
pipelineCheck((int) $evidenceCount->fetchColumn() === 1, 'Imported candidate must retain provenance evidence.');
$schemaRecord = $memory->getRecord('unified-sql-schema-candidate-' . substr($scan['schema_references'][0]['fingerprint'], 0, 40));
pipelineCheck(is_array($schemaRecord) && $schemaRecord['record_type'] === 'sql_schema_candidate', 'Schema reference must be stored as a non-executable candidate.');
$operationRecord = $memory->getRecord('unified-sql-operation-candidate-' . substr($scan['operation_candidates'][0]['fingerprint'], 0, 40));
pipelineCheck(
    is_array($operationRecord)
        && $operationRecord['content']['candidate']['pre_update_state']['state_status'] === 'UNKNOWN_NOT_RECONSTRUCTED'
        && $operationRecord['content']['candidate']['post_update_state']['state_status'] === 'NOT_COMPUTED',
    'Operation candidate must keep unknown pre-state and uncomputed post-state.'
);

$badCandidate = $rowCandidate;
$badCandidate['execution_status'] = 'EXECUTED';
$rejected = false;
try {
    $importer->importCandidate($badCandidate, 'row');
} catch (InvalidArgumentException $error) {
    $rejected = str_contains($error->getMessage(), 'NON_EXECUTABLE');
}
pipelineCheck($rejected, 'Importer must reject an executable candidate.');

$collisionCandidate = $rowCandidate;
$collisionCandidate['decoded_values'][0]['value'] = 'tampered';
$collisionRejected = false;
try {
    $importer->importCandidate($collisionCandidate, 'row');
} catch (RuntimeException $error) {
    $collisionRejected = str_contains($error->getMessage(), 'different content');
}
pipelineCheck($collisionRejected, 'Deterministic record identity collision must be rejected.');

// Real transferred snapshot smoke: formulas file has 52 REPLACE rows and no parse issues.
$formulaPath = $iThinkRoot . '/' . $formulaDescriptor['target_path'];
$formulaSql = (string) file_get_contents($formulaPath);
$formulaSource = [
    'origin_repository' => $formulaDescriptor['origin_repository'],
    'origin_commit' => $formulaDescriptor['origin_commit'],
    'source_path' => $formulaDescriptor['source_path'],
    'source_blob_sha' => $formulaDescriptor['source_blob_sha'],
];
$formulaScan = $scanner->scan($formulaSql, $formulaSource, $formulaDescriptor['rights_classification']);
pipelineCheck($formulaScan['statement_count'] === 4 && $formulaScan['parsed_row_count'] === 52, 'Checked-in formula snapshot must parse into 52 passive rows.');
pipelineCheck($formulaScan['issue_count'] === 0, 'Checked-in formula snapshot must have no parse issues.');
$formulaImport = $importer->importScanResult($formulaScan);
pipelineCheck($formulaImport['total_candidates'] === 52 && $formulaImport['imported_count'] === 52, 'Formula snapshot candidates must import into SQL memory.');
$formulaRetry = $importer->importScanResult($formulaScan);
pipelineCheck($formulaRetry['unchanged_count'] === 52, 'Formula snapshot re-import must be idempotent.');

echo "PASS: external full source snapshot pipeline fixtures.\n";
