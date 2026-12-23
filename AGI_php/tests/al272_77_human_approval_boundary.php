<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\HumanApprovalBoundary;
use IThink\AgiPhp\Analysis\HumanReviewDecisionVerifier;

final class AL27277FakeDecisionVerifier implements HumanReviewDecisionVerifier
{
    /** @param array<string,mixed> $result */
    public function __construct(private readonly array $result) {}
    public function verifyExactReviewDecision(array $approvalEnvelope,array $obligation):array { return $this->result; }
}
function al27277ApprovalCheck(bool $condition,string $message):void
{
    if(!$condition)throw new RuntimeException('AL-272-77 HUMAN APPROVAL TEST FAIL: '.$message);
}
$ref=['owner_id'=>'memory_core','object_type'=>'derived_insight_dossier','stable_id'=>'DID-APPROVAL-1','revision_id'=>2];
$obligation=[
    'obligation_id'=>str_repeat('a',64),
    'target_object_ref'=>$ref,
    'target_content_hash'=>str_repeat('b',64),
    'review_type'=>'DOMAIN_REVIEW',
    'status'=>'ROUTE_PROPOSAL_READY',
];
$boundary=new HumanApprovalBoundary(new AL27277FakeDecisionVerifier([
    'status'=>'VERIFIED',
    'decision'=>'APPROVE',
    'obligation_id'=>$obligation['obligation_id'],
    'target_object_ref'=>$ref,
    'target_content_hash'=>$obligation['target_content_hash'],
    'review_type'=>'DOMAIN_REVIEW',
    'reviewer_ref'=>'reviewer://people/7',
    'approval_record_ref'=>'approval://records/42',
    'signature_digest'=>str_repeat('c',64),
]));
$missing=$boundary->evaluate($obligation,null);
al27277ApprovalCheck($missing['status']==='REVIEW_DISPATCH_BLOCKED' && $missing['diagnostics'][0]['code']==='HUMAN_APPROVAL_REQUIRED','missing human decision blocks dispatch');
$approved=$boundary->evaluate($obligation,['opaque'=>'signed-envelope']);
al27277ApprovalCheck($approved['status']==='REVIEW_DISPATCH_APPROVED' && $approved['review_dispatch_authorized']===true,'verified exact approval permits review dispatch');
al27277ApprovalCheck($approved['execution_authorized']===false && $approved['canonical_promotion']==='NOT_AUTHORIZED','review approval never authorizes execution or promotion');
al27277ApprovalCheck($approved['reviewer_ref']==='reviewer://people/7' && $approved['obligation_id']===$obligation['obligation_id'],'approval receipt preserves exact reviewer and obligation identity');

$mismatch=new HumanApprovalBoundary(new AL27277FakeDecisionVerifier([
    'status'=>'VERIFIED',
    'decision'=>'APPROVE',
    'obligation_id'=>$obligation['obligation_id'],
    'target_object_ref'=>$ref,
    'target_content_hash'=>str_repeat('d',64),
    'review_type'=>'DOMAIN_REVIEW',
    'reviewer_ref'=>'reviewer://people/7',
    'approval_record_ref'=>'approval://records/43',
    'signature_digest'=>str_repeat('c',64),
]));
$rejected=$mismatch->evaluate($obligation,['opaque'=>'signed-envelope']);
al27277ApprovalCheck($rejected['status']==='REVIEW_DISPATCH_BLOCKED','approval for another exact content hash is rejected');

$notReady=$obligation;
$notReady['status']='ROUTE_PROPOSAL_BLOCKED';
$blocked=$boundary->evaluate($notReady,['opaque'=>'signed-envelope']);
al27277ApprovalCheck($blocked['diagnostics'][0]['code']==='ROUTE_PROPOSAL_NOT_READY','blocked proposal cannot be approved for dispatch');

echo "AL-272-77 HumanApprovalBoundary: PASS (6 assertions)\n";
