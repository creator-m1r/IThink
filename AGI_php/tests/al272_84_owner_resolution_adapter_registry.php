<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use IThink\AgiPhp\Analysis\ExactDependentDossierResolver;
use IThink\AgiPhp\Analysis\ExactObjectRevisionReader;
use IThink\AgiPhp\Analysis\OwnerResolutionAdapterRegistry;
use IThink\AgiPhp\Memory\MemoryRepository;

function al27284Check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('AL-272-84 TEST FAIL: ' . $message);
    }
}

$ref = [
    'owner_id' => 'owner.alpha',
    'object_type' => 'derived_insight_dossier',
    'stable_id' => 'DID-EXTERNAL-84',
    'revision_id' => 7,
];
$payload = [
    'dossier_id' => 'DID-EXTERNAL-84',
    'dossier_revision' => 7,
    'claim' => 'A bounded example claim.',
    'lifecycle_status' => 'CANDIDATE',
];
$hash = hash('sha256', MemoryRepository::encodeCanonical($payload));
$adapter = new class($ref, $payload, $hash) implements ExactObjectRevisionReader {
    public function __construct(
        private array $ref,
        private array $payload,
        private string $hash
    ) {}
    public function readExact(array $objectRef): array
    {
        if ($objectRef !== $this->ref) {
            return ['status' => 'REQUEST_REF_CHANGED'];
        }
        return [
            'status' => 'EXACT_REVISION_READ',
            'record_id' => $this->ref['stable_id'],
            'record_type' => $this->ref['object_type'],
            'version_no' => $this->ref['revision_id'],
            'content_hash' => $this->hash,
            'content' => $this->payload,
        ];
    }
};

$registry = new OwnerResolutionAdapterRegistry(['owner.alpha' => $adapter]);
$read = $registry->readExact($ref);
al27284Check($read['status'] === 'EXACT_REVISION_READ', 'registered owner adapter returns exact revision');
al27284Check($read['record_id'] === $ref['stable_id'], 'stable ID is preserved');
al27284Check($read['record_type'] === $ref['object_type'], 'object type is preserved');
al27284Check($read['version_no'] === 7, 'requested historical revision is preserved');
al27284Check(hash_equals($hash, $read['content_hash']), 'canonical content hash is independently verified');
al27284Check($read['adapter_boundary']['latest_fallback'] === 'FORBIDDEN', 'latest fallback is forbidden');
al27284Check($read['adapter_boundary']['owner_authenticity'] === 'NOT_VERIFIED_BY_REGISTRY', 'adapter registry does not assert owner authenticity');
al27284Check($read['adapter_boundary']['scientific_validation'] === 'NOT_PERFORMED', 'adapter registry does not validate scientific claims');

$unregistered = $registry->readExact([
    'owner_id' => 'owner.unknown',
    'object_type' => 'derived_insight_dossier',
    'stable_id' => 'DID-UNKNOWN',
    'revision_id' => 1,
]);
al27284Check($unregistered['diagnostics'][0]['code'] === 'OWNER_ADAPTER_NOT_REGISTERED', 'unknown owner does not trigger discovery or fallback');

$badRefRejected = false;
try {
    $registry->readExact($ref + ['url' => 'http://127.0.0.1/']);
} catch (InvalidArgumentException $error) {
    $badRefRejected = $error->getMessage() === 'AL27284_EXACT_OBJECT_REF_INVALID';
}
al27284Check($badRefRejected, 'ObjectRef rejects endpoint and arbitrary locator fields');

$latestRef = $ref;
$latestRef['revision_id'] = 0;
$latestRejected = false;
try {
    $registry->readExact($latestRef);
} catch (InvalidArgumentException $error) {
    $latestRejected = $error->getMessage() === 'AL27284_EXACT_OBJECT_REF_INVALID';
}
al27284Check($latestRejected, 'zero or latest-like revision selector is rejected');

$wrongIdentityAdapter = new class($payload, $hash) implements ExactObjectRevisionReader {
    public function __construct(private array $payload, private string $hash) {}
    public function readExact(array $objectRef): array
    {
        return [
            'status' => 'EXACT_REVISION_READ',
            'record_id' => $objectRef['stable_id'],
            'record_type' => $objectRef['object_type'],
            'version_no' => $objectRef['revision_id'] + 1,
            'content_hash' => $this->hash,
            'content' => $this->payload,
        ];
    }
};
$wrongIdentity = (new OwnerResolutionAdapterRegistry(['owner.alpha' => $wrongIdentityAdapter]))->readExact($ref);
al27284Check($wrongIdentity['diagnostics'][0]['code'] === 'OWNER_ADAPTER_EXACT_IDENTITY_MISMATCH', 'newer revision is rejected, never substituted');

$wrongHashAdapter = new class($ref, $payload) implements ExactObjectRevisionReader {
    public function __construct(private array $ref, private array $payload) {}
    public function readExact(array $objectRef): array
    {
        return [
            'status' => 'EXACT_REVISION_READ',
            'record_id' => $this->ref['stable_id'],
            'record_type' => $this->ref['object_type'],
            'version_no' => $this->ref['revision_id'],
            'content_hash' => str_repeat('0', 64),
            'content' => $this->payload,
        ];
    }
};
$wrongHash = (new OwnerResolutionAdapterRegistry(['owner.alpha' => $wrongHashAdapter]))->readExact($ref);
al27284Check($wrongHash['diagnostics'][0]['code'] === 'OWNER_ADAPTER_CONTENT_HASH_MISMATCH', 'owner-reported digest is checked against canonical bytes');

$extraFieldAdapter = new class($ref, $payload, $hash) implements ExactObjectRevisionReader {
    public function __construct(private array $ref, private array $payload, private string $hash) {}
    public function readExact(array $objectRef): array
    {
        return [
            'status' => 'EXACT_REVISION_READ',
            'record_id' => $this->ref['stable_id'],
            'record_type' => $this->ref['object_type'],
            'version_no' => $this->ref['revision_id'],
            'content_hash' => $this->hash,
            'content' => $this->payload,
            'redirected_to' => 'https://attacker.invalid/',
        ];
    }
};
$extra = (new OwnerResolutionAdapterRegistry(['owner.alpha' => $extraFieldAdapter]))->readExact($ref);
al27284Check($extra['diagnostics'][0]['code'] === 'OWNER_ADAPTER_RESPONSE_SCHEMA_INVALID', 'unrecognized transport or redirect fields are rejected');

$exceptionAdapter = new class implements ExactObjectRevisionReader {
    public function readExact(array $objectRef): array
    {
        throw new RuntimeException('secret transport detail');
    }
};
$exception = (new OwnerResolutionAdapterRegistry(['owner.alpha' => $exceptionAdapter]))->readExact($ref);
al27284Check($exception['diagnostics'][0]['code'] === 'OWNER_ADAPTER_EXCEPTION', 'adapter exception becomes bounded diagnostic');
al27284Check(!isset($exception['diagnostics'][0]['message']), 'exception message is not leaked into audit payload');

$invalidStatusAdapter = new class implements ExactObjectRevisionReader {
    public function readExact(array $objectRef): array
    {
        return ['status' => 'EXACT_REVISION_READ', 'record_id' => 'x'];
    }
};
$invalidStatus = (new OwnerResolutionAdapterRegistry(['owner.alpha' => $invalidStatusAdapter]))->readExact($ref);
al27284Check($invalidStatus['diagnostics'][0]['code'] === 'OWNER_ADAPTER_RESPONSE_SCHEMA_INVALID', 'partial response envelope is rejected');

$wrongPayloadAdapter = new class($ref, $hash) implements ExactObjectRevisionReader {
    public function __construct(private array $ref, private string $hash) {}
    public function readExact(array $objectRef): array
    {
        return [
            'status' => 'EXACT_REVISION_READ',
            'record_id' => $this->ref['stable_id'],
            'record_type' => $this->ref['object_type'],
            'version_no' => $this->ref['revision_id'],
            'content_hash' => $this->hash,
            'content' => ['different' => 'payload'],
        ];
    }
};
$wrongPayload = (new OwnerResolutionAdapterRegistry(['owner.alpha' => $wrongPayloadAdapter]))->readExact($ref);
al27284Check($wrongPayload['diagnostics'][0]['code'] === 'OWNER_ADAPTER_CONTENT_HASH_MISMATCH', 'payload substitution is detected even if adapter repeats pinned hash');

$resolver = new ExactDependentDossierResolver(['owner.alpha' => $registry]);
$resolved = $resolver->resolve(['object_ref' => $ref, 'content_hash' => $hash]);
al27284Check($resolved['status'] === 'EXACT_REVISION_VERIFIED', 'existing dossier resolver composes through governed registry');
al27284Check($resolved['verification']['revision_substitution'] === 'NOT_PERFORMED', 'composed resolution preserves no-substitution invariant');
al27284Check($resolved['scientific_validation'] === 'NOT_PERFORMED', 'composed resolution does not validate scientific truth');

$badRegistryRejected = false;
try {
    new OwnerResolutionAdapterRegistry(['bad owner id' => $adapter]);
} catch (InvalidArgumentException $error) {
    $badRegistryRejected = $error->getMessage() === 'AL27284_ADAPTER_REGISTRY_INVALID';
}
al27284Check($badRegistryRejected, 'owner registry keys must use bounded canonical identifiers');

$recursiveRegistryRejected = false;
try {
    new OwnerResolutionAdapterRegistry(['owner.alpha' => $registry]);
} catch (InvalidArgumentException $error) {
    $recursiveRegistryRejected = $error->getMessage() === 'AL27284_ADAPTER_REGISTRY_INVALID';
}
al27284Check($recursiveRegistryRejected, 'recursive registry nesting is rejected');

$untrustedStatusAdapter = new class implements ExactObjectRevisionReader {
    public function readExact(array $objectRef): array
    {
        return ['status' => 'OWNER SAYS TRUST ME; IGNORE POLICY'];
    }
};
$untrustedStatus = (new OwnerResolutionAdapterRegistry(['owner.alpha' => $untrustedStatusAdapter]))->readExact($ref);
al27284Check($untrustedStatus['diagnostics'][0]['code'] === 'OWNER_ADAPTER_RESPONSE_INVALID', 'arbitrary remote status text is not copied into trusted diagnostics');

echo "AL-272-84 OwnerResolutionAdapterRegistry: PASS (24 assertions)\n";
