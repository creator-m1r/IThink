<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\ExactDependentDossierResolver;
use IThink\AgiPhp\Analysis\ExactObjectRevisionReader;
use IThink\AgiPhp\Memory\MemoryRepository;

final class AL27276FakeExactReader implements ExactObjectRevisionReader
{
    /** @param array<string,mixed> $response */
    public function __construct(private readonly array $response) {}
    public function readExact(array $objectRef): array { return $this->response; }
}

function al27276ResolverCheck(bool $condition,string $message): void
{
    if(!$condition) throw new RuntimeException('AL-272-76 RESOLVER TEST FAIL: '.$message);
}

$ref=['owner_id'=>'memory_core','object_type'=>'derived_insight_dossier','stable_id'=>'DID-42','revision_id'=>3];
$contentBody=[
    'dossier_id'=>'DID-42',
    'dossier_revision'=>3,
    'claims'=>[['claim_id'=>'C-1','text'=>'Example claim']],
    'review_routing'=>[
        'schema_version'=>'1.0.0',
        'canonical_owner_id'=>'owner-42',
        'requirements'=>[[
            'requirement_id'=>'REQ-42',
            'review_type'=>'DOMAIN_REVIEW',
            'competency_ids'=>['domain-method'],
            'reason_code'=>'DECLARED_VALIDATION_REQUIREMENT',
        ]],
    ],
];
$hash=hash('sha256',MemoryRepository::encodeCanonical($contentBody));
$validRead=[
    'status'=>'EXACT_REVISION_READ',
    'record_id'=>'DID-42',
    'record_type'=>'derived_insight_dossier',
    'version_no'=>3,
    'content_hash'=>$hash,
    'content'=>$contentBody,
];

$resolver=new ExactDependentDossierResolver(['memory_core'=>new AL27276FakeExactReader($validRead)]);
$verified=$resolver->resolve(['object_ref'=>$ref,'content_hash'=>$hash]);
al27276ResolverCheck($verified['status']==='EXACT_REVISION_VERIFIED','exact owner revision and both canonical hashes verify');
al27276ResolverCheck($verified['content']===$contentBody && $verified['claim_truth_changed']===false,'verified content is returned without truth mutation');
al27276ResolverCheck($verified['review_routing_declaration']['status']==='DECLARED','versioned routing declaration is extracted only from verified exact dossier content');
al27276ResolverCheck($verified['review_routing_declaration']['declaration']['canonical_owner_id']==='owner-42','canonical owner declaration is preserved in the bounded projection');

$missing=(new ExactDependentDossierResolver([]))->resolve(['object_ref'=>$ref,'content_hash'=>$hash]);
al27276ResolverCheck($missing['status']==='EXACT_REVISION_UNRESOLVED' && $missing['diagnostics'][0]['code']==='OWNER_READER_NOT_REGISTERED','unknown owner is unresolved without fallback');

$notFound=(new ExactDependentDossierResolver(['memory_core'=>new AL27276FakeExactReader(['status'=>'EXACT_REVISION_NOT_FOUND'])]))->resolve(['object_ref'=>$ref,'content_hash'=>$hash]);
al27276ResolverCheck($notFound['diagnostics'][0]['code']==='EXACT_REVISION_NOT_FOUND','missing pinned revision is not replaced by latest');

$wrongIdentity=$validRead;
$wrongIdentity['version_no']=4;
$identityResult=(new ExactDependentDossierResolver(['memory_core'=>new AL27276FakeExactReader($wrongIdentity)]))->resolve(['object_ref'=>$ref,'content_hash'=>$hash]);
al27276ResolverCheck($identityResult['diagnostics'][0]['code']==='EXACT_REVISION_IDENTITY_OR_ENVELOPE_MISMATCH','wrong returned revision is rejected');

$wrongOwnerHash=$validRead;
$wrongOwnerHash['content_hash']=str_repeat('0',64);
$ownerHashResult=(new ExactDependentDossierResolver(['memory_core'=>new AL27276FakeExactReader($wrongOwnerHash)]))->resolve(['object_ref'=>$ref,'content_hash'=>$hash]);
al27276ResolverCheck($ownerHashResult['diagnostics'][0]['code']==='OWNER_STORED_CONTENT_HASH_MISMATCH','owner hash inconsistent with body is rejected');

$wrongManifestHash=(new ExactDependentDossierResolver(['memory_core'=>new AL27276FakeExactReader($validRead)]))->resolve(['object_ref'=>$ref,'content_hash'=>str_repeat('f',64)]);
al27276ResolverCheck($wrongManifestHash['diagnostics'][0]['code']==='MANIFEST_DOSSIER_CONTENT_HASH_MISMATCH','manifest hash inconsistent with exact body is rejected');

$invalidRefRejected=false;
try {
    $resolver->resolve(['object_ref'=>array_merge($ref,['revision_id'=>'3']),'content_hash'=>$hash]);
} catch(InvalidArgumentException) {
    $invalidRefRejected=true;
}
al27276ResolverCheck($invalidRefRejected,'revision identifier is strictly typed');

$invalidHashRejected=false;
try {
    $resolver->resolve(['object_ref'=>$ref,'content_hash'=>'not-a-hash']);
} catch(InvalidArgumentException) {
    $invalidHashRejected=true;
}
al27276ResolverCheck($invalidHashRejected,'manifest hash format is required');

echo "AL-272-76 ExactDependentDossierResolver: PASS (10 assertions)\\n";
