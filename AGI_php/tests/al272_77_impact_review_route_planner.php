<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\CanonicalOwnerResolver;
use IThink\AgiPhp\Analysis\CompetencyRequirementResolver;
use IThink\AgiPhp\Analysis\CompetencyRequirementResolver;
use IThink\AgiPhp\Analysis\ImpactReviewRoutePlanner;
use IThink\AgiPhp\Analysis\ReviewObligationBuilder;
use IThink\AgiPhp\Analysis\ReviewRouteConflictAnalyzer;

function al27277Check(bool $condition,string $message):void
{
    if(!$condition) throw new RuntimeException('AL-272-77 ROUTE PLANNER TEST FAIL: '.$message);
}

$ref=['owner_id'=>'memory_core','object_type'=>'derived_insight_dossier','stable_id'=>'DID-ROUTE-01','revision_id'=>4];
$hash=str_repeat('a',64);
$declaration=[
    'status'=>'DECLARED',
    'declaration'=>[
        'schema_version'=>'1.0.0',
        'canonical_owner_id'=>'owner-causal-lab',
        'requirements'=>[
            [
                'requirement_id'=>'REQ-CAUSAL-01',
                'review_type'=>'CAUSAL_REVIEW',
                'competency_ids'=>['causal-inference','experimental-design'],
                'reason_code'=>'CAUSAL_DERIVATION_DEPENDENCY',
            ],
        ],
    ],
];
$assessment=[
    'status'=>'DEPENDENCY_IMPACT_ASSESSMENT_COMPLETE',
    'claim_truth_changed'=>false,
    'scientific_validation'=>'NOT_PERFORMED',
    'graph'=>[
        'paths'=>[[
            'seed_object_ref'=>$ref,
            'dependent_object_ref'=>$ref,
            'edge_ids'=>['edge-1'],
        ]],
    ],
    'counts'=>['discovered_dossiers'=>1],
    'verified_dossiers'=>[[
        'status'=>'EXACT_REVISION_VERIFIED',
        'object_ref'=>$ref,
        'content_hash'=>$hash,
        'verification'=>[
            'identity'=>'VERIFIED',
            'owner_reported_hash'=>'MATCHES_CANONICAL_CONTENT',
            'manifest_hash'=>'MATCHES_CANONICAL_CONTENT',
            'revision_substitution'=>'NOT_PERFORMED',
        ],
        'review_routing_declaration'=>$declaration,
    ]],
    'unresolved_dossiers'=>[],
];
$owners=[
    'owner-causal-lab'=>[
        'owner_id'=>'owner-causal-lab',
        'owner_type'=>'RESEARCH_GROUP',
        'authority_ref'=>'registry://owners/owner-causal-lab',
        'status'=>'ACTIVE',
    ],
];
$competencies=[
    'causal-inference'=>[
        'competency_id'=>'causal-inference',
        'taxonomy_version'=>'1.2.0',
        'definition_ref'=>'taxonomy://competencies/causal-inference',
        'status'=>'ACTIVE',
    ],
    'experimental-design'=>[
        'competency_id'=>'experimental-design',
        'taxonomy_version'=>'1.2.0',
        'definition_ref'=>'taxonomy://competencies/experimental-design',
        'status'=>'ACTIVE',
    ],
];
$planner=new ImpactReviewRoutePlanner(
    new CanonicalOwnerResolver(),
    new CompetencyRequirementResolver(),
    new ReviewObligationBuilder(),
    new ReviewRouteConflictAnalyzer()
);
$result=$planner->plan($assessment,$owners,$competencies);
al27277Check($result['status']==='REVIEW_ROUTE_PLAN_COMPLETE','complete exact assessment and explicit registries produce complete route plan');
al27277Check($result['routing_policy_snapshot']['owner_directory']===$owners && $result['routing_policy_snapshot']['competency_registry']===$competencies,'route plan retains exact owner and competency registry snapshots');
al27277Check($result['counts']['obligations']===1 && $result['counts']['ready_proposals']===1,'one declared review requirement produces one ready proposal');
al27277Check($result['obligations'][0]['canonical_owner']['owner_id']==='owner-causal-lab','canonical owner is resolved from explicit owner directory');
al27277Check(count($result['obligations'][0]['competencies'])===2,'all declared active competencies are resolved');
al27277Check($result['obligations'][0]['impact_path_ids']!==[],'exact impact path evidence is attached');
al27277Check($result['dispatch_status']==='NOT_DISPATCHED' && $result['approval_status']==='NOT_REQUESTED','route planning neither dispatches nor requests approval');
al27277Check($result['execution_authorized']===false && $result['claim_truth_changed']===false,'route planning grants no execution authority and changes no truth');
$repeat=$planner->plan($assessment,$owners,$competencies);
al27277Check($repeat['obligations'][0]['obligation_id']===$result['obligations'][0]['obligation_id'],'obligation identity is deterministic');

$missingOwner=$planner->plan($assessment,[],$competencies);
al27277Check($missingOwner['status']==='REVIEW_ROUTE_PLAN_INCOMPLETE' && $missingOwner['counts']['unroutable_dossiers']===1,'missing canonical owner blocks route creation');

$missingCompetency=$planner->plan($assessment,$owners,[]);
al27277Check($missingCompetency['counts']['blocked_proposals']===1 && $missingCompetency['obligations'][0]['status']==='ROUTE_PROPOSAL_BLOCKED','unknown competency blocks proposal readiness');

$noDeclaration=$assessment;
$noDeclaration['verified_dossiers'][0]['review_routing_declaration']=['status'=>'NOT_DECLARED','declaration'=>null];
$noRoute=$planner->plan($noDeclaration,$owners,$competencies);
al27277Check($noRoute['counts']['unroutable_dossiers']===1 && $noRoute['obligations']===[],'undeclared routing requirements are not guessed');

$invalidDeclaration=$assessment;
$invalidDeclaration['verified_dossiers'][0]['review_routing_declaration']['declaration']['requirements'][0]['review_type']='UNCONTROLLED_REVIEW';
$invalidRoute=$planner->plan($invalidDeclaration,$owners,$competencies);
al27277Check($invalidRoute['counts']['unroutable_dossiers']===1 && $invalidRoute['obligations']===[],'unsupported review types are rejected at the planner boundary');

$partial=$assessment;
$partial['status']='DEPENDENCY_IMPACT_ASSESSMENT_INCOMPLETE';
$partialResult=$planner->plan($partial,$owners,$competencies);
al27277Check($partialResult['status']==='REVIEW_ROUTE_PLAN_INCOMPLETE','incomplete impact closure cannot produce complete route plan');

$conflictAnalyzer=new ReviewRouteConflictAnalyzer();
$duplicate=$result['obligations'][0];
$conflict=$conflictAnalyzer->analyze([$duplicate,$duplicate]);
al27277Check($conflict['conflicts_present']===true,'duplicate obligation records are surfaced as conflicts');

$mixedTaxonomy=$competencies;
$mixedTaxonomy['experimental-design']['taxonomy_version']='2.0.0';
$mixedResult=$planner->plan($assessment,$owners,$mixedTaxonomy);
al27277Check($mixedResult['counts']['blocked_proposals']===1,'mixed competency taxonomy versions block proposal readiness');
al27277Check($mixedResult['obligations'][0]['obligation_id']!==$result['obligations'][0]['obligation_id'],'taxonomy registry changes produce a distinct obligation identity');
$changedOwnerDirectory=$owners;
$changedOwnerDirectory['owner-causal-lab']['authority_ref']='registry://owners/owner-causal-lab/revision-2';
$changedOwnerPlan=$planner->plan($assessment,$changedOwnerDirectory,$competencies);
al27277Check($changedOwnerPlan['routing_policy_digest']!==$result['routing_policy_digest'],'owner directory snapshot is pinned by a separate routing policy digest');

$emptyCompetencyRejected=false;
try {
    (new CompetencyRequirementResolver())->resolve([],[]);
} catch(InvalidArgumentException) {
    $emptyCompetencyRejected=true;
}
al27277Check($emptyCompetencyRejected,'direct competency resolution rejects an empty requirement list');

$unverifiedAssessment=$assessment;
$unverifiedAssessment['verified_dossiers'][0]['status']='EXACT_REVISION_UNRESOLVED';
$unverifiedRejected=false;
try {
    $planner->plan($unverifiedAssessment,$owners,$competencies);
} catch(InvalidArgumentException) {
    $unverifiedRejected=true;
}
al27277Check($unverifiedRejected,'unverified DID cannot enter review routing');

$wrongScientificState=$assessment;
$wrongScientificState['scientific_validation']='PERFORMED';
$scientificStateRejected=false;
try {
    $planner->plan($wrongScientificState,$owners,$competencies);
} catch(InvalidArgumentException) {
    $scientificStateRejected=true;
}
al27277Check($scientificStateRejected,'planner accepts only dependency assessment without scientific truth evaluation');

echo "AL-272-77 ImpactReviewRoutePlanner: PASS (21 assertions)\n";
