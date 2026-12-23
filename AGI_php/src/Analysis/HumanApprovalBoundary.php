<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * Fail-closed boundary between a proposed review route and dispatch approval.
 * This boundary never authorizes experiment execution or canonical promotion.
 */
final class HumanApprovalBoundary
{
    public function __construct(private readonly HumanReviewDecisionVerifier $verifier)
    {
    }

    /** @param array<string,mixed> $obligation @param array<string,mixed>|null $approvalEnvelope */
    public function evaluate(array $obligation,?array $approvalEnvelope): array
    {
        if(!is_string($obligation['obligation_id']??null)
            || !is_array($obligation['target_object_ref']??null)
            || !is_string($obligation['target_content_hash']??null)
            || preg_match('/\A[a-f0-9]{64}\z/',$obligation['target_content_hash'])!==1
            || !is_string($obligation['review_type']??null)) {
            throw new InvalidArgumentException('AL27277_OBLIGATION_ENVELOPE_INVALID');
        }
        $this->assertExactDossierRef($obligation['target_object_ref']);
        if(($obligation['status']??null)!=='ROUTE_PROPOSAL_READY') {
            return $this->denied('ROUTE_PROPOSAL_NOT_READY');
        }
        if($approvalEnvelope===null) return $this->denied('HUMAN_APPROVAL_REQUIRED');
        try {
            $verified=$this->verifier->verifyExactReviewDecision($approvalEnvelope,$obligation);
        } catch(\Throwable) {
            return $this->denied('HUMAN_DECISION_VERIFICATION_FAILED');
        }
        if(!is_array($verified)
            || ($verified['status']??null)!=='VERIFIED'
            || ($verified['decision']??null)!=='APPROVE'
            || ($verified['obligation_id']??null)!==$obligation['obligation_id']
            || !is_array($verified['target_object_ref']??null)
            || !$this->sameExactRef($verified['target_object_ref'],$obligation['target_object_ref'])
            || ($verified['target_content_hash']??null)!==$obligation['target_content_hash']
            || ($verified['review_type']??null)!==$obligation['review_type']
            || !is_string($verified['reviewer_ref']??null)
            || trim($verified['reviewer_ref'])===''
            || !is_string($verified['approval_record_ref']??null)
            || trim($verified['approval_record_ref'])===''
            || !is_string($verified['signature_digest']??null)
            || preg_match('/\A[a-f0-9]{64}\z/',$verified['signature_digest'])!==1) {
            return $this->denied('HUMAN_DECISION_SCOPE_OR_PROOF_MISMATCH');
        }
        return [
            'status'=>'REVIEW_DISPATCH_APPROVED',
            'obligation_id'=>$obligation['obligation_id'],
            'target_object_ref'=>$obligation['target_object_ref'],
            'target_content_hash'=>$obligation['target_content_hash'],
            'review_type'=>$obligation['review_type'],
            'reviewer_ref'=>$verified['reviewer_ref'],
            'approval_record_ref'=>$verified['approval_record_ref'],
            'signature_digest'=>$verified['signature_digest'],
            'review_dispatch_authorized'=>true,
            'execution_authorized'=>false,
            'canonical_promotion'=>'NOT_AUTHORIZED',
            'decision'=>'APPROVE',
        ];
    }


    /** @param array<string,mixed> $left @param array<string,mixed> $right */
    private function sameExactRef(array $left,array $right):bool
    {
        if(!$this->isExactDossierRef($left) || !$this->isExactDossierRef($right)) return false;
        return ExactDependencyIndex::objectRefKey($left)===ExactDependencyIndex::objectRefKey($right);
    }

    /** @param array<string,mixed> $ref */
    private function isExactDossierRef(array $ref):bool
    {
        $fields=['owner_id','object_type','stable_id','revision_id'];
        return count($ref)===4 && array_diff(array_keys($ref),$fields)===[]
            && array_diff($fields,array_keys($ref))===[]
            && is_string($ref['owner_id']??null) && trim($ref['owner_id'])!==''
            && ($ref['object_type']??null)==='derived_insight_dossier'
            && is_string($ref['stable_id']??null) && trim($ref['stable_id'])!==''
            && is_int($ref['revision_id']??null) && $ref['revision_id']>=1;
    }

    /** @param array<string,mixed> $ref */
    private function assertExactDossierRef(array $ref):void
    {
        if(!$this->isExactDossierRef($ref)) throw new InvalidArgumentException('AL27277_APPROVAL_TARGET_REF_INVALID');
    }

    private function denied(string $reason): array
    {
        return [
            'status'=>'REVIEW_DISPATCH_BLOCKED',
            'diagnostics'=>[['code'=>$reason]],
            'review_dispatch_authorized'=>false,
            'execution_authorized'=>false,
            'canonical_promotion'=>'NOT_AUTHORIZED',
        ];
    }
}
