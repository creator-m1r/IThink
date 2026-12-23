<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\ExactDependencyIndex;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27276IndexCheck(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-76 INDEX TEST FAIL: ' . $message);
}

$source = ['owner_id'=>'owner-A','object_type'=>'paper','stable_id'=>'paper-17','revision_id'=>2];
$manifest = [
    'manifest_schema_version'=>'1.0.0',
    'dossier_ref'=>['owner_id'=>'memory_core','object_type'=>'derived_insight_dossier','stable_id'=>'DID-1','revision_id'=>1],
    'dossier_content_hash'=>str_repeat('a',64),
    'inputs'=>[
        ['request_id'=>'r1','input_id'=>'i1','node_id'=>'n1','object_ref'=>$source,'content_hash'=>str_repeat('b',64)],
    ],
];
$hash = hash('sha256', MemoryRepository::encodeCanonical($manifest));
$indexer = new ExactDependencyIndex();
$built = $indexer->build([
    ['record_id'=>'M-1','version_no'=>1,'content_hash'=>$hash,'content'=>$manifest],
]);
al27276IndexCheck($built['status'] === 'INDEX_COMPLETE', 'valid manifest index builds');
al27276IndexCheck($built['manifest_count'] === 1 && $built['input_binding_count'] === 1, 'manifest and binding counts are exact');
al27276IndexCheck(count($indexer->findExact($source, $built['index'])) === 1, 'exact four-field ObjectRef finds one binding');

foreach ([
    ['owner_id'=>'owner-B','object_type'=>'paper','stable_id'=>'paper-17','revision_id'=>2],
    ['owner_id'=>'owner-A','object_type'=>'dataset','stable_id'=>'paper-17','revision_id'=>2],
    ['owner_id'=>'owner-A','object_type'=>'paper','stable_id'=>'paper-17','revision_id'=>3],
] as $nearMiss) {
    al27276IndexCheck($indexer->findExact($nearMiss, $built['index']) === [], 'owner, type and revision mismatches do not match');
}

$badHash = $indexer->build([
    ['record_id'=>'M-BAD','version_no'=>1,'content_hash'=>str_repeat('0',64),'content'=>$manifest],
]);
al27276IndexCheck($badHash['status'] === 'INDEX_CONTAINS_UNRESOLVED_MANIFESTS', 'hash mismatch makes index explicitly incomplete');
al27276IndexCheck($badHash['index'] === [] && $badHash['diagnostics'][0]['code'] === 'MANIFEST_CONTENT_HASH_MISMATCH', 'unverified manifest contributes no dependencies');

$duplicateRejected = false;
try {
    $indexer->build([
        ['record_id'=>'M-1','version_no'=>1,'content_hash'=>$hash,'content'=>$manifest],
        ['record_id'=>'M-1','version_no'=>1,'content_hash'=>$hash,'content'=>$manifest],
    ]);
} catch (InvalidArgumentException) {
    $duplicateRejected = true;
}
al27276IndexCheck($duplicateRejected, 'duplicate exact manifest revision is rejected');

$invalidRefRejected = false;
try {
    $indexer->findExact(['owner_id'=>'owner-A','object_type'=>'paper','stable_id'=>'paper-17','revision_id'=>'2'], $built['index']);
} catch (InvalidArgumentException) {
    $invalidRefRejected = true;
}
al27276IndexCheck($invalidRefRejected, 'string revision is rejected instead of coerced');

echo "AL-272-76 ExactDependencyIndex: PASS (10 assertions)\n";
