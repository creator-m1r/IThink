<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\DependencyImpactAssessmentService;
use IThink\AgiPhp\Analysis\ExactDependentDossierResolver;
use IThink\AgiPhp\Analysis\ExactObjectRevisionReader;
use IThink\AgiPhp\Analysis\InterDossierImpactTraversal;
use IThink\AgiPhp\Memory\MemoryRepository;

final class AL27276AssessmentReader implements ExactObjectRevisionReader
{
    /** @param array<string,array<string,mixed>> $records */
    public function __construct(private readonly array $records) {}
    public function readExact(array $objectRef): array
    {
        $key=$objectRef['stable_id'].':'.$objectRef['revision_id'];
        return $this->records[$key]??['status'=>'EXACT_REVISION_NOT_FOUND'];
    }
}

function al27276AssessmentCheck(bool $condition,string $message):void
{
    if(!$condition)throw new RuntimeException('AL-272-76 ASSESSMENT TEST FAIL: '.$message);
}

function al27276AssessmentManifest(string $manifestId,array $target,array $source):array
{
    $body=['dossier_id'=>$target['stable_id'],'claims'=>[['claim_id'=>'C-'.$target['stable_id']]]];
    $hash=hash('sha256',MemoryRepository::encodeCanonical($body));
    $manifest=[
        'manifest_schema_version'=>'1.0.0',
        'dossier_ref'=>$target,
        'dossier_content_hash'=>$hash,
        'inputs'=>[['request_id'=>'r','input_id'=>'i','node_id'=>'n','object_ref'=>$source,'content_hash'=>str_repeat('b',64)]],
    ];
    return [
        'version'=>['record_id'=>$manifestId,'version_no'=>1,'content_hash'=>hash('sha256',MemoryRepository::encodeCanonical($manifest)),'content'=>$manifest],
        'read'=>['status'=>'EXACT_REVISION_READ','record_id'=>$target['stable_id'],'record_type'=>$target['object_type'],'version_no'=>$target['revision_id'],'content_hash'=>$hash,'content'=>$body],
    ];
}

$root=['owner_id'=>'memory_core','object_type'=>'derived_insight_dossier','stable_id'=>'DID-ROOT','revision_id'=>1];
$child=['owner_id'=>'memory_core','object_type'=>'derived_insight_dossier','stable_id'=>'DID-CHILD','revision_id'=>2];
$rootBody=['dossier_id'=>'DID-ROOT','claims'=>[['claim_id'=>'ROOT']]];
$rootHash=hash('sha256',MemoryRepository::encodeCanonical($rootBody));
$childFixture=al27276AssessmentManifest('M-CHILD',$child,$root);
$manifestVersions=[$childFixture['version']];
$index=(new IThink\AgiPhp\Analysis\ExactDependencyIndex())->build($manifestVersions);

$rootRead=['status'=>'EXACT_REVISION_READ','record_id'=>'DID-ROOT','record_type'=>'derived_insight_dossier','version_no'=>1,'content_hash'=>$rootHash,'content'=>$rootBody];
$records=[
    'DID-ROOT:1'=>$rootRead,
    'DID-CHILD:2'=>$childFixture['read'],
];
$service=new DependencyImpactAssessmentService(
    new InterDossierImpactTraversal(),
    new ExactDependentDossierResolver(['memory_core'=>new AL27276AssessmentReader($records)])
);
$result=$service->assess([['object_ref'=>$root,'content_hash'=>$rootHash]],$index['index']);
al27276AssessmentCheck($result['status']==='DEPENDENCY_IMPACT_ASSESSMENT_COMPLETE','complete graph and exact body verification produce complete assessment');
al27276AssessmentCheck($result['counts']['discovered_dossiers']===2 && $result['counts']['verified_dossiers']===2,'root and dependent exact revisions are verified');
al27276AssessmentCheck($result['counts']['dependency_edges']===1,'direct dependency edge is retained');
al27276AssessmentCheck($result['scientific_validation']==='NOT_PERFORMED' && $result['claim_truth_changed']===false,'assessment does not decide scientific truth');

$missingReader=new DependencyImpactAssessmentService(new InterDossierImpactTraversal(),new ExactDependentDossierResolver([]));
$incomplete=$missingReader->assess([['object_ref'=>$root,'content_hash'=>$rootHash]],$index['index']);
al27276AssessmentCheck($incomplete['status']==='DEPENDENCY_IMPACT_ASSESSMENT_INCOMPLETE','unavailable owner prevents complete assessment');
al27276AssessmentCheck($incomplete['counts']['unresolved_dossiers']===2,'unresolved exact revisions are enumerated');

echo "AL-272-76 DependencyImpactAssessmentService: PASS (6 assertions)\\n";
