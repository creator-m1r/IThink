<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\ExactDependencyIndex;
use IThink\AgiPhp\Analysis\InterDossierImpactTraversal;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27276TraversalCheck(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-272-76 TRAVERSAL TEST FAIL: ' . $message);
}

function al27276DossierRef(string $id, int $revision=1): array
{
    return ['owner_id'=>'memory_core','object_type'=>'derived_insight_dossier','stable_id'=>$id,'revision_id'=>$revision];
}

function al27276ManifestVersion(string $manifestId, array $dossierRef, array $inputRefs): array
{
    $inputs=[];
    foreach($inputRefs as $position=>$ref){
        $inputs[]=[
            'request_id'=>'request-'.$position,
            'input_id'=>'input-'.$position,
            'node_id'=>'node-'.$position,
            'object_ref'=>$ref,
            'content_hash'=>str_repeat('b',64),
        ];
    }
    $content=[
        'manifest_schema_version'=>'1.0.0',
        'dossier_ref'=>$dossierRef,
        'dossier_content_hash'=>str_repeat('a',64),
        'inputs'=>$inputs,
    ];
    return [
        'record_id'=>$manifestId,
        'version_no'=>1,
        'content_hash'=>hash('sha256',MemoryRepository::encodeCanonical($content)),
        'content'=>$content,
    ];
}

$A=al27276DossierRef('DID-A',1);
$B=al27276DossierRef('DID-B',1);
$C=al27276DossierRef('DID-C',1);
$D=al27276DossierRef('DID-D',1);
$B2=al27276DossierRef('DID-B',2);
$versions=[
    al27276ManifestVersion('M-B',$B,[$A]),
    al27276ManifestVersion('M-D',$D,[$A]),
    al27276ManifestVersion('M-C',$C,[$B,$D]),
    al27276ManifestVersion('M-A',$A,[$C]),
];
$index=(new ExactDependencyIndex())->build($versions);
al27276TraversalCheck($index['status']==='INDEX_COMPLETE','all manifest versions are hash-verified and indexed');

$traversal=new InterDossierImpactTraversal();
$result=$traversal->traverse([['object_ref'=>$A,'content_hash'=>str_repeat('a',64)]],$index['index']);
al27276TraversalCheck($result['status']==='TRAVERSAL_COMPLETE','bounded graph traversal completes');
al27276TraversalCheck($result['counts']['nodes']===4 && $result['counts']['edges']===5,'all exact DID nodes and dependency edges are retained');
al27276TraversalCheck($result['cycle_report']['is_acyclic']===false,'inter-dossier cycle is detected');
al27276TraversalCheck(count($result['paths'])===4,'both independent paths to the common dependent dossier are preserved');
$edgeIds=array_column($result['edges'],'edge_id');
$allPathEdgeIds=[];
foreach($result['paths'] as $pathRecord) foreach($pathRecord['edge_ids'] as $edgeId) $allPathEdgeIds[]=$edgeId;
al27276TraversalCheck(array_diff(array_unique($allPathEdgeIds),$edgeIds)===[],'every path edge identifier resolves to an emitted edge record');
al27276TraversalCheck($result['scientific_validation']==='NOT_PERFORMED' && $result['claim_truth_changed']===false,'traversal does not alter scientific truth');

$nearMiss=$traversal->traverse([['object_ref'=>$B2]],$index['index']);
al27276TraversalCheck($nearMiss['counts']['nodes']===1 && $nearMiss['counts']['edges']===0,'newer revision is not substituted for pinned revision');

$bounded=$traversal->traverse([['object_ref'=>$A]],$index['index'],1,100,100,100);
al27276TraversalCheck($bounded['status']==='TRAVERSAL_INCOMPLETE','depth ceiling reports incomplete closure');

$pathBounded=$traversal->traverse([['object_ref'=>$A]],$index['index'],64,100,100,1);
al27276TraversalCheck($pathBounded['status']==='TRAVERSAL_INCOMPLETE','path ceiling reports incomplete closure');

$invalidRefRejected=false;
try {
    $traversal->traverse([['object_ref'=>['owner_id'=>'memory_core','object_type'=>'derived_insight_dossier','stable_id'=>'DID-A','revision_id'=>'1']]],$index['index']);
} catch (InvalidArgumentException) {
    $invalidRefRejected=true;
}
al27276TraversalCheck($invalidRefRejected,'revision type is strict and is not coerced');

echo "AL-272-76 InterDossierImpactTraversal: PASS (10 assertions)\\n";
