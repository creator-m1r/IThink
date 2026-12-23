<?php
declare(strict_types=1);

use IThink\AgiPhp\Brain\Hippocampus\CandidateAdmissionPolicy;
use IThink\AgiPhp\Brain\Hippocampus\CandidatePackageImporter;
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\MemoryRepository;

require_once dirname(__DIR__) . '/src/Memory/MemoryRepository.php';
require_once dirname(__DIR__) . '/src/Memory/MemoryDatabase.php';
require_once dirname(__DIR__) . '/src/Brain/Hippocampus/CandidateAdmissionPolicy.php';
require_once dirname(__DIR__) . '/src/Brain/Hippocampus/CandidatePackageImporter.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$pdo = new PDO('sqlite::memory:');
$database = new MemoryDatabase($pdo);
$database->installSchema(dirname(__DIR__, 2) . '/database/schema/001_memory_core.sql');
$memory = new MemoryRepository($pdo);
$importer = new CandidatePackageImporter($pdo, $memory);

$package = [
    'format' => 'unified-candidate-transfer/1',
    'version' => 1,
    'ready' => false,
    'reviewable' => true,
    'candidate' => [
        'id' => 'fixture-candidate-001',
        'source' => [
            'url' => 'https://example.invalid/book',
            'finalUrl' => 'https://example.invalid/book/chapter-1',
            'title' => 'Fixture source',
            'author' => 'Fixture author',
            'format' => 'text',
            'extractionVersion' => 'fixture-1',
        ],
        'book' => 'Fixture book',
        'chapterPage' => 'chapter 1',
        'quote' => 'A source-grounded example statement.',
        'position' => ['start' => 10, 'end' => 52],
        'entities' => [['id' => 'entity-a', 'label' => 'Entity A']],
        'relations' => [['from' => 'entity-a', 'type' => 'related_to', 'to' => 'entity-b']],
        'scope' => 'fixture domain',
        'sortingRule' => 'review before admission',
        'status' => 'candidate',
        'basisRefs' => [['source' => 'fixture-source', 'locator' => 'chapter 1']],
        'decisions' => [],
    ],
];

$first = $importer->importPackage($package);
$second = $importer->importPackage($package);

check($first['status'] === 'IMPORTED_AS_CANDIDATE', 'First import must create a candidate.');
check($second['status'] === 'UNCHANGED', 'Second import must be idempotent.');
check($first['record_id'] === $second['record_id'], 'Deterministic record identity must be stable.');

$record = $memory->getRecord($first['record_id']);
check($record !== null, 'Imported candidate must be readable.');
check($record['lifecycle_status'] === 'candidate', 'Imported candidate must not be promoted.');
check(($record['content']['execution_status'] ?? null) === 'NOT_EXECUTABLE', 'Candidate must remain non-executable.');
check(($record['content']['review_required'] ?? null) === true, 'Candidate must require review.');

$rejected = $package;
$rejected['ready'] = true;
$blocked = false;
try {
    (new CandidateAdmissionPolicy())->validate($rejected);
} catch (InvalidArgumentException) {
    $blocked = true;
}
check($blocked, 'A transfer package claiming readiness must be rejected.');

echo "PASS: external candidate import, provenance, quarantine and idempotency checks.\n";
