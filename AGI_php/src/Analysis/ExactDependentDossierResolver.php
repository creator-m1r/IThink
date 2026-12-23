<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use IThink\AgiPhp\Memory\MemoryRepository;

/**
 * AL-272-76 — exact body resolution and canonical hash verification for DID nodes.
 *
 * Owner readers are explicitly registered adapters. No network lookup, latest-
 * revision fallback, persistence, truth evaluation or promotion is performed.
 */
final class ExactDependentDossierResolver
{
    /** @param array<string,ExactObjectRevisionReader> $readers owner_id => reader */
    public function __construct(private readonly array $readers)
    {
        foreach ($readers as $ownerId=>$reader) {
            if (!is_string($ownerId) || trim($ownerId)==='' || !$reader instanceof ExactObjectRevisionReader) {
                throw new InvalidArgumentException('AL27276_OWNER_READER_REGISTRY_INVALID');
            }
        }
    }

    /**
     * @param array{object_ref:array<string,mixed>,content_hash:string} $dependent
     * @return array<string,mixed>
     */
    public function resolve(array $dependent): array
    {
        if (!is_array($dependent['object_ref'] ?? null)
            || !is_string($dependent['content_hash'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $dependent['content_hash']) !== 1) {
            throw new InvalidArgumentException('AL27276_DEPENDENT_DOSSIER_ENVELOPE_INVALID');
        }
        $ref=$dependent['object_ref'];
        $this->assertDossierRef($ref);
        $owner=$ref['owner_id'];
        if (!isset($this->readers[$owner])) {
            return $this->unresolved('OWNER_READER_NOT_REGISTERED', $ref);
        }

        try {
            $read=$this->readers[$owner]->readExact($ref);
        } catch (\Throwable) {
            return $this->unresolved('EXACT_REVISION_READ_FAILED', $ref);
        }
        if (!is_array($read) || ($read['status'] ?? null)!=='EXACT_REVISION_READ') {
            $status=is_array($read) && is_string($read['status'] ?? null)
                ? $read['status'] : 'OWNER_READER_RESPONSE_INVALID';
            return $this->unresolved($status, $ref);
        }
        if (($read['record_id'] ?? null)!==$ref['stable_id']
            || ($read['record_type'] ?? null)!==$ref['object_type']
            || ($read['version_no'] ?? null)!==$ref['revision_id']
            || !is_array($read['content'] ?? null)
            || array_is_list($read['content'])
            || !is_string($read['content_hash'] ?? null)
            || preg_match('/\A[a-f0-9]{64}\z/', $read['content_hash'])!==1) {
            return $this->unresolved('EXACT_REVISION_IDENTITY_OR_ENVELOPE_MISMATCH', $ref);
        }

        try {
            $canonicalContent=MemoryRepository::encodeCanonical($read['content']);
        } catch (\Throwable) {
            return $this->unresolved('CANONICAL_CONTENT_ENCODING_FAILED', $ref);
        }
        $computed=hash('sha256',$canonicalContent);
        if (!hash_equals($read['content_hash'],$computed)) {
            return $this->unresolved('OWNER_STORED_CONTENT_HASH_MISMATCH', $ref, [
                'owner_reported_hash'=>$read['content_hash'],
                'computed_hash'=>$computed,
            ]);
        }
        if (!hash_equals($dependent['content_hash'],$computed)) {
            return $this->unresolved('MANIFEST_DOSSIER_CONTENT_HASH_MISMATCH', $ref, [
                'manifest_hash'=>$dependent['content_hash'],
                'computed_hash'=>$computed,
            ]);
        }

        return [
            'status'=>'EXACT_REVISION_VERIFIED',
            'object_ref'=>$ref,
            'content_hash'=>$computed,
            'content'=>$read['content'],
            'review_routing_declaration'=>$this->extractReviewRoutingDeclaration($read['content']),
            'verification'=>[
                'identity'=>'VERIFIED',
                'owner_reported_hash'=>'MATCHES_CANONICAL_CONTENT',
                'manifest_hash'=>'MATCHES_CANONICAL_CONTENT',
                'revision_substitution'=>'NOT_PERFORMED',
            ],
            'scientific_validation'=>'NOT_PERFORMED',
            'claim_truth_changed'=>false,
            'canonical_promotion'=>'NOT_PROMOTED',
        ];
    }


    /**
     * Extract only an explicit, versioned review-routing declaration.
     * Absence is not permission to guess an owner or competency.
     *
     * @param array<string,mixed> $content
     * @return array<string,mixed>
     */
    private function extractReviewRoutingDeclaration(array $content): array
    {
        if (!array_key_exists('review_routing', $content)) {
            return ['status'=>'NOT_DECLARED','declaration'=>null];
        }
        $routing=$content['review_routing'];
        if (!is_array($routing) || array_is_list($routing)
            || ($routing['schema_version']??null)!=='1.0.0'
            || !is_string($routing['canonical_owner_id']??null)
            || trim($routing['canonical_owner_id'])===''
            || !is_array($routing['requirements']??null)
            || !array_is_list($routing['requirements'])
            || $routing['requirements']===[]) {
            return ['status'=>'DECLARATION_INVALID','declaration'=>null];
        }
        $requirements=[];
        $seen=[];
        foreach($routing['requirements'] as $position=>$requirement) {
            if (!is_array($requirement) || array_is_list($requirement)
                || count($requirement)!==4
                || array_diff(array_keys($requirement),['requirement_id','review_type','competency_ids','reason_code'])!==[]
                || !is_string($requirement['requirement_id']??null) || trim($requirement['requirement_id'])===''
                || !is_string($requirement['review_type']??null)
                || !in_array($requirement['review_type'],[
                    'SOURCE_REVALIDATION','CAUSAL_REVIEW','STATISTICAL_REVIEW',
                    'DEDUCTIVE_REVIEW','DOMAIN_REVIEW','HYPOTHESIS_REVIEW',
                    'RIGHTS_REVIEW','DATA_QUALITY_REVIEW',
                ],true)
                || !is_string($requirement['reason_code']??null)
                || preg_match('/\A[A-Z0-9_]{3,96}\z/',$requirement['reason_code'])!==1
                || !is_array($requirement['competency_ids']??null)
                || !array_is_list($requirement['competency_ids'])) {
                return ['status'=>'DECLARATION_INVALID','declaration'=>null,'invalid_position'=>$position];
            }
            $id=$requirement['requirement_id'];
            if(isset($seen[$id])) return ['status'=>'DECLARATION_INVALID','declaration'=>null,'duplicate_requirement_id'=>$id];
            $seen[$id]=true;
            $competencies=[];
            foreach($requirement['competency_ids'] as $competencyId) {
                if(!is_string($competencyId) || trim($competencyId)==='') {
                    return ['status'=>'DECLARATION_INVALID','declaration'=>null,'invalid_position'=>$position];
                }
                $competencies[$competencyId]=true;
            }
            if($competencies===[]) return ['status'=>'DECLARATION_INVALID','declaration'=>null,'invalid_position'=>$position];
            $competencyIds=array_keys($competencies);
            sort($competencyIds,SORT_STRING);
            $requirements[]=[
                'requirement_id'=>$id,
                'review_type'=>$requirement['review_type'],
                'competency_ids'=>$competencyIds,
                'reason_code'=>$requirement['reason_code'],
            ];
        }
        usort($requirements,static fn(array $a,array $b):int=>$a['requirement_id']<=>$b['requirement_id']);
        return [
            'status'=>'DECLARED',
            'declaration'=>[
                'schema_version'=>'1.0.0',
                'canonical_owner_id'=>$routing['canonical_owner_id'],
                'requirements'=>$requirements,
            ],
        ];
    }

    /** @param array<string,mixed> $ref */
    private function assertDossierRef(array $ref): void
    {
        if (count($ref)!==4
            || array_diff(array_keys($ref),['owner_id','object_type','stable_id','revision_id'])!==[]
            || array_diff(['owner_id','object_type','stable_id','revision_id'],array_keys($ref))!==[]
            || !is_string($ref['owner_id']??null) || trim($ref['owner_id'])===''
            || ($ref['object_type']??null)!=='derived_insight_dossier'
            || !is_string($ref['stable_id']??null) || trim($ref['stable_id'])===''
            || !is_int($ref['revision_id']??null) || $ref['revision_id']<1) {
            throw new InvalidArgumentException('AL27276_DOSSIER_OBJECT_REF_INVALID');
        }
    }

    /** @param array<string,mixed> $ref @param array<string,mixed> $details */
    private function unresolved(string $reason,array $ref,array $details=[]): array
    {
        return [
            'status'=>'EXACT_REVISION_UNRESOLVED',
            'object_ref'=>$ref,
            'diagnostics'=>[['code'=>$reason]+$details],
            'verification'=>[
                'identity'=>'NOT_VERIFIED',
                'content_hash'=>'NOT_VERIFIED',
                'revision_substitution'=>'FORBIDDEN',
            ],
            'scientific_validation'=>'NOT_PERFORMED',
            'claim_truth_changed'=>false,
            'canonical_promotion'=>'NOT_PROMOTED',
        ];
    }
}
