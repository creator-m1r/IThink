<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use IThink\AgiPhp\Memory\MemoryRepository;

/** Builds deterministic review proposals; it never dispatches or authorizes them. */
final class ReviewObligationBuilder
{
    /** @param array<string,mixed> $objectRef @param array<string,mixed> $owner @param array<string,mixed> $competencies @param list<string> $impactPathIds */
    public function build(
        array $objectRef,
        string $dossierHash,
        string $assessmentDigest,
        string $routingPolicyDigest,
        array $requirement,
        array $owner,
        array $competencies,
        array $impactPathIds
    ): array {
        if(($owner['status']??null)!=='OWNER_RESOLVED'
            || !in_array($competencies['status']??null,['COMPETENCIES_RESOLVED','COMPETENCIES_UNRESOLVED'],true)) {
            throw new InvalidArgumentException('AL27277_OBLIGATION_INPUT_NOT_RESOLVED');
        }
        $targetKey=ExactDependencyIndex::objectRefKey($objectRef);
        $identity=[
            'target_object_ref'=>$objectRef,
            'target_content_hash'=>$dossierHash,
            'assessment_digest'=>$assessmentDigest,
            'routing_policy_digest'=>$routingPolicyDigest,
            'requirement_id'=>$requirement['requirement_id'],
        ];
        $obligationId=hash('sha256',MemoryRepository::encodeCanonical($identity));
        $ready=$competencies['status']==='COMPETENCIES_RESOLVED';
        sort($impactPathIds,SORT_STRING);
        return [
            'obligation_id'=>$obligationId,
            'target_object_ref'=>$objectRef,
            'target_object_ref_key'=>$targetKey,
            'target_content_hash'=>$dossierHash,
            'assessment_digest'=>$assessmentDigest,
            'routing_policy_digest'=>$routingPolicyDigest,
            'requirement_id'=>$requirement['requirement_id'],
            'review_type'=>$requirement['review_type'],
            'reason_code'=>$requirement['reason_code'],
            'canonical_owner'=>[
                'owner_id'=>$owner['owner_id'],
                'owner_type'=>$owner['owner_type'],
                'authority_ref'=>$owner['authority_ref'],
            ],
            'competencies'=>$competencies['resolved'],
            'unresolved_competencies'=>$competencies['unresolved'],
            'impact_path_ids'=>array_values(array_unique($impactPathIds)),
            'status'=>$ready?'ROUTE_PROPOSAL_READY':'ROUTE_PROPOSAL_BLOCKED',
            'human_decision_required'=>true,
            'approval_status'=>'NOT_REQUESTED',
            'dispatch_status'=>'NOT_DISPATCHED',
            'execution_authorized'=>false,
            'canonical_promotion'=>'NOT_AUTHORIZED',
        ];
    }
}
