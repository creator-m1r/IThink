<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Memory\DocumentSectionExtractor;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

$agiRoot = dirname(__DIR__);
$database = MemoryDatabase::connectFromConfig($agiRoot . '/config/memory.php');
$memoryDatabase = MemoryDatabase::fromPdo($database);
$memoryDatabase->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$repository = new MemoryRepository($database);
$limit = isset($argv[1]) ? (int) $argv[1] : 5000;
$documents = $repository->listCurrentDocumentsForExtraction($limit);
if ($documents === []) {
    fwrite(STDERR, "No imported SQL documents found. Run memory-import-docs.php first.\n");
    exit(3);
}

$extractor = new DocumentSectionExtractor();
$extracted = 0;
$unchanged = 0;
$failed = [];
foreach ($documents as $document) {
    try {
        $candidates = $extractor->extract($document);
        foreach ($candidates as $candidate) {
            $result = $repository->storeDocumentExtraction($candidate);
            if ($result['status'] === 'EXTRACTED') {
                $extracted++;
            } else {
                $unchanged++;
            }
        }
    } catch (Throwable $error) {
        $failed[] = [
            'document_id' => $document['document_id'],
            'source_path' => $document['source_path'],
            'error' => get_class($error) . ': ' . $error->getMessage(),
        ];
    }
}

$result = [
    'status' => $failed === [] ? 'EXTRACTION_COMPLETED' : 'EXTRACTION_COMPLETED_WITH_ERRORS',
    'documents_scanned' => count($documents),
    'sections_extracted' => $extracted,
    'sections_unchanged' => $unchanged,
    'failed_documents' => $failed,
    'extractor_key' => DocumentSectionExtractor::EXTRACTOR_KEY,
    'extractor_version' => DocumentSectionExtractor::VERSION,
    'semantic_interpretation' => 'NOT_PERFORMED',
    'automatic_promotion' => false,
];
fwrite(STDOUT, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
exit($failed === [] ? 0 : 2);
