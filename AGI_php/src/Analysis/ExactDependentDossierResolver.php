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
