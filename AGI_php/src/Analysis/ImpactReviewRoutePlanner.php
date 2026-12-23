<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-77 — deterministic review-route proposal planner.
 * Proposals are not messages, assignments, approvals, or execution authority.
 */
final class ImpactReviewRoutePlanner
{
    public function __construct(
        private readonly CanonicalOwnerResolver $owners,
        private readonly CompetencyRequirementResolver $competencies,
        private readonly ReviewObligationBuilder $obligations,
        private readonly ReviewRouteConflictAnalyzer $conflicts
    ) {}

    /**
     * @param array<string,mixed> $assessment
     * @param array<string,array<string,mixed>> $ownerDirectory
     * @param array<string,array<string,mixed>> $competencyRegistry
     * @return array<string,mixed>
     */
    public function plan(array $assessment,array $ownerDirectory,array $competencyRegistry): array
    {
        if(!in_array($assessment['status']??null,['DEPENDENCY_IMPACT_ASSESSMENT_COMPLETE','DEPENDENCY_IMPACT_ASSESSMENT_INCOMPLETE'],true)
            || !is_array($assessment['verified_dossiers']??null)
            || !array_is_list($assessment['verified_dossiers'])
            || !is_array($assessment['unresolved_dossiers']??null)
            || !array_is_list($assessment['unresolved_dossiers'])
            || !is_array($assessment['graph']??null)
            || !is_array($assessment['graph']['paths']??null)
            || !array_is_list($assessment['graph']['paths'])
            || ($assessment['claim_truth_changed']??null)!==false
            || ($assessment['scientific_validation']??null)!=='NOT_PERFORMED') {
            throw new InvalidArgumentException('AL27277_IMPACT_ASSESSMENT_ENVELOPE_INVALID');
        }
        foreach($assessment['verified_dossiers'] as $position=>$dossier) {
            if(!is_array($dossier)||($dossier['status']??null)!=='EXACT_REVISION_VERIFIED'
                || !is_array($dossier['object_ref']??null)
                || !is_string($dossier['content_hash']??null)
                || preg_match('/\A[a-f0-9]{64}\z/',$dossier['content_hash'])!==1
                || !is_array($dossier['verification']??null)
                || ($dossier['verification']['identity']??null)!=='VERIFIED'
                || ($dossier['verification']['owner_reported_hash']??null)!=='MATCHES_CANONICAL_CONTENT'
                || ($dossier['verification']['manifest_hash']??null)!=='MATCHES_CANONICAL_CONTENT'
                || ($dossier['verification']['revision_substitution']??null)!=='NOT_PERFORMED') {
                throw new InvalidArgumentException('AL27277_VERIFIED_DOSSIER_INVALID:'.$position);
            }
            $this->assertExactDossierRef($dossier['object_ref'],'AL27277_VERIFIED_DOSSIER_REF_INVALID:'.$position);
        }
        $digestInput=[
            'status'=>$assessment['status'],
            'graph'=>$assessment['graph']??[],
            'counts'=>$assessment['counts']??[],
            'verified_dossiers'=>array_map(static fn(array $d):array=>[
                'object_ref'=>$d['object_ref']??null,
                'content_hash'=>$d['content_hash']??null,
                'review_routing_declaration'=>$d['review_routing_declaration']??null,
            ],$assessment['verified_dossiers']),
            'unresolved_dossiers'=>$assessment['unresolved_dossiers'],
        ];
        $assessmentDigest=hash('sha256',MemoryRepository::encodeCanonical($digestInput));
        $routingPolicyDigest=hash('sha256',MemoryRepository::encodeCanonical([
            'owner_directory'=>$ownerDirectory,
            'competency_registry'=>$competencyRegistry,
        ]));
        $proposals=[];$unroutable=[];
        foreach($assessment['verified_dossiers'] as $position=>$dossier) {
            if(!is_array($dossier)||!is_array($dossier['object_ref']??null)
                || !is_string($dossier['content_hash']??null)
                || preg_match('/\A[a-f0-9]{64}\z/',$dossier['content_hash'])!==1) {
                throw new InvalidArgumentException('AL27277_VERIFIED_DOSSIER_INVALID:'.$position);
            }
            $declaration=$dossier['review_routing_declaration']??['status'=>'NOT_DECLARED','declaration'=>null];
            if(($declaration['status']??null)!=='DECLARED'
                || !is_array($declaration['declaration']??null)
                || !$this->isValidRoutingDeclaration($declaration['declaration'])) {
                $unroutable[]=[
                    'object_ref'=>$dossier['object_ref'],
                    'content_hash'=>$dossier['content_hash'],
                    'reason'=>($declaration['status']??null)==='DECLARED'?'DECLARATION_INVALID':($declaration['status']??'DECLARATION_STATUS_MISSING'),
                ];
                continue;
            }
            $decl=$declaration['declaration'];
            $owner=$this->owners->resolve($decl['canonical_owner_id']??'', $ownerDirectory);
            if(($owner['status']??null)!=='OWNER_RESOLVED') {
                $unroutable[]=[
                    'object_ref'=>$dossier['object_ref'],
                    'content_hash'=>$dossier['content_hash'],
                    'declared_canonical_owner_id'=>$decl['canonical_owner_id'],
                    'reason'=>$owner['reason']??'OWNER_UNRESOLVED',
                ];
                continue;
            }
            $pathIds=[];
            $targetRefKey=ExactDependencyIndex::objectRefKey($dossier['object_ref']);
            foreach($assessment['graph']['paths'] as $path) {
                if(is_array($path) && is_array($path['dependent_object_ref']??null)
                    && ExactDependencyIndex::objectRefKey($path['dependent_object_ref'])===$targetRefKey) {
                    $pathIds[]=hash('sha256',MemoryRepository::encodeCanonical($path));
                }
            }
            foreach($decl['requirements'] as $requirement) {
                $competencies=$this->competencies->resolve($requirement['competency_ids'],$competencyRegistry);
                $proposals[]=$this->obligations->build(
                    $dossier['object_ref'],
                    $dossier['content_hash'],
                    $assessmentDigest,
                    $routingPolicyDigest,
                    $requirement,
                    $owner,
                    $competencies,
                    $pathIds
                );
            }
        }
        $conflictReport=$this->conflicts->analyze($proposals);
        usort($proposals,static fn(array $a,array $b):int=>[$a['target_object_ref_key'],$a['requirement_id'],$a['obligation_id']]<=>[$b['target_object_ref_key'],$b['requirement_id'],$b['obligation_id']]);
        usort($unroutable,static fn(array $a,array $b):int=>ExactDependencyIndex::objectRefKey($a['object_ref'])<=>ExactDependencyIndex::objectRefKey($b['object_ref']));
        $assessmentComplete=$assessment['status']==='DEPENDENCY_IMPACT_ASSESSMENT_COMPLETE'
            && $assessment['unresolved_dossiers']===[];
        $ready=count(array_filter($proposals,static fn(array $p):bool=>$p['status']==='ROUTE_PROPOSAL_READY'));
        $blocked=count($proposals)-$ready;
        $complete=$assessmentComplete && $unroutable===[] && $blocked===0 && !$conflictReport['conflicts_present'];
        return [
            'status'=>$complete?'REVIEW_ROUTE_PLAN_COMPLETE':'REVIEW_ROUTE_PLAN_INCOMPLETE',
            'assessment_digest'=>$assessmentDigest,
            'routing_policy_digest'=>$routingPolicyDigest,
            'routing_policy_snapshot'=>[
                'owner_directory'=>$ownerDirectory,
                'competency_registry'=>$competencyRegistry,
            ],
            'obligations'=>$proposals,
            'unroutable_dossiers'=>$unroutable,
            'conflict_report'=>$conflictReport,
            'counts'=>[
                'verified_dossiers'=>count($assessment['verified_dossiers']),
                'unresolved_dossiers'=>count($assessment['unresolved_dossiers']),
                'obligations'=>count($proposals),
                'ready_proposals'=>$ready,
                'blocked_proposals'=>$blocked,
                'unroutable_dossiers'=>count($unroutable),
            ],
            'dispatch_status'=>'NOT_DISPATCHED',
            'approval_status'=>'NOT_REQUESTED',
            'human_decision_required'=>true,
            'execution_authorized'=>false,
            'canonical_promotion'=>'NOT_AUTHORIZED',
            'scientific_validation'=>'NOT_PERFORMED',
            'claim_truth_changed'=>false,
        ];
    }


    /** @param array<string,mixed> $declaration */
    private function isValidRoutingDeclaration(array $declaration):bool
    {
        $fields=['schema_version','canonical_owner_id','requirements'];
        if(count($declaration)!==3 || array_diff(array_keys($declaration),$fields)!==[]
            || array_diff($fields,array_keys($declaration))!==[]
            || ($declaration['schema_version']??null)!=='1.0.0'
            || !is_string($declaration['canonical_owner_id']??null)
            || trim($declaration['canonical_owner_id'])===''
            || !is_array($declaration['requirements']??null)
            || !array_is_list($declaration['requirements'])
            || $declaration['requirements']===[]) return false;
        $seen=[];
        foreach($declaration['requirements'] as $requirement) {
            $requiredFields=['requirement_id','review_type','competency_ids','reason_code'];
            if(!is_array($requirement)||array_is_list($requirement)||count($requirement)!==4
                || array_diff(array_keys($requirement),$requiredFields)!==[]
                || array_diff($requiredFields,array_keys($requirement))!==[]
                || !is_string($requirement['requirement_id']??null)||trim($requirement['requirement_id'])===''
                || isset($seen[$requirement['requirement_id']])
                || !is_string($requirement['review_type']??null)
                || !in_array($requirement['review_type'],[
                    'SOURCE_REVALIDATION','CAUSAL_REVIEW','STATISTICAL_REVIEW',
                    'DEDUCTIVE_REVIEW','DOMAIN_REVIEW','HYPOTHESIS_REVIEW',
                    'RIGHTS_REVIEW','DATA_QUALITY_REVIEW',
                ],true)
                || !is_string($requirement['reason_code']??null)
                || preg_match('/\A[A-Z0-9_]{3,96}\z/',$requirement['reason_code'])!==1
                || !is_array($requirement['competency_ids']??null)
                || !array_is_list($requirement['competency_ids'])
                || $requirement['competency_ids']===[]) return false;
            $seen[$requirement['requirement_id']]=true;
            foreach($requirement['competency_ids'] as $competencyId) {
                if(!is_string($competencyId)||trim($competencyId)==='') return false;
            }
        }
        return true;
    }

    /** @param array<string,mixed> $ref */
    private function assertExactDossierRef(array $ref,string $code):void
    {
        $fields=['owner_id','object_type','stable_id','revision_id'];
        if(count($ref)!==4
            || array_diff(array_keys($ref),$fields)!==[]
            || array_diff($fields,array_keys($ref))!==[]
            || !is_string($ref['owner_id']??null) || trim($ref['owner_id'])===''
            || ($ref['object_type']??null)!=='derived_insight_dossier'
            || !is_string($ref['stable_id']??null) || trim($ref['stable_id'])===''
            || !is_int($ref['revision_id']??null) || $ref['revision_id']<1) {
            throw new InvalidArgumentException($code);
        }
    }

}
