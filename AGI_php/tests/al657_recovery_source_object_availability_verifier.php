<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\RecoveryDependencyClosureVerifier;
use IThink\AgiPhp\Memory\RecoverySourceObjectAvailabilityVerifier;
use IThink\AgiPhp\Memory\RecoverySourceObjectReader;

final class AL657FixtureReader implements RecoverySourceObjectReader
{
    public array $responses;
    public array $calls = [];
    public function __construct(array $responses) { $this->responses = $responses; }
    public function readExact(array $node): array
    {
        $this->calls[] = $node['id'];
        $response = $this->responses[$node['id']] ?? ['status' => 'NOT_FOUND'];
        if (($response['throw'] ?? false) === true) throw new RuntimeException('fixture reader failure');
        return $response;
    }
}
function al657Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-657: ' . $message);
}
function al657Node(string $id, string $payload, int $revision = 1): array
{
    return ['id' => $id, 'kind' => 'fixture', 'created_revision_no' => $revision,
        'created_state_version' => 1, 'created_cycle' => 1, 'content_sha256' => hash('sha256', $payload)];
}
function al657Inventory(array $nodes): array
{
    return ['format' => 'working-state-dependency-inventory/1', 'nodes' => $nodes, 'edges' => [],
        'coverage_complete' => true, 'unresolved_working_state_records' => [], 'findings' => [],
        'mutation_performed' => false, 'restore_performed' => false, 'authorization_granted' => false];
}
function al657Closure(array $inventory, array $ids): array
{
    return RecoveryDependencyClosureVerifier::verify($inventory, $ids);
}
function al657Available(array $node, string $bytes): array
{
    return ['status' => 'AVAILABLE', 'object_id' => $node['id'],
        'provenance_revision_no' => $node['created_revision_no'], 'payload_bytes' => $bytes,
        'read_receipt' => 'fixture-read:' . $node['id']];
}
$a = al657Node('A', 'alpha'); $b = al657Node('B', 'beta');
$inventory = al657Inventory([$a, $b]);
$closure = al657Closure($inventory, ['A', 'B']);
$reader = new AL657FixtureReader(['A' => al657Available($a, 'alpha'), 'B' => al657Available($b, 'beta')]);
$report = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $reader);
al657Check($report['status'] === 'ALL_CLOSURE_OBJECTS_RETRIEVED_AND_HASH_MATCHED_REVIEW_REQUIRED', 'exact source bytes and hashes produce review-required success');
al657Check($report['counts']['available_and_hash_matched'] === 2, 'both exact objects counted as matched');
al657Check($report['availability_claim'] === 'RETRIEVED_DURING_THIS_READ_ATTEMPT', 'availability is scoped to this read attempt');
al657Check($report['restore_authorized'] === false && $report['automatic_replay'] === 'FORBIDDEN', 'successful reads do not authorize restore or replay');
al657Check($reader->calls === ['A', 'B'], 'reader calls are deterministic and sorted by object ID');
$notFound = new AL657FixtureReader(['A' => ['status' => 'NOT_FOUND'], 'B' => al657Available($b, 'beta')]);
$nf = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $notFound);
al657Check($nf['counts']['not_found'] === 1 && $nf['counts']['available_and_hash_matched'] === 1, 'not found is distinct from verified availability');
$denied = new AL657FixtureReader(['A' => ['status' => 'ACCESS_DENIED'], 'B' => al657Available($b, 'beta')]);
$dr = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $denied);
al657Check($dr['counts']['access_denied'] === 1, 'access denial remains distinct');
$transient = new AL657FixtureReader(['A' => ['status' => 'TRANSIENT_ERROR'], 'B' => al657Available($b, 'beta')]);
$tr = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $transient);
al657Check($tr['counts']['transient_or_source_unavailable'] === 1, 'transient read failure remains distinct');
$wrongRevision = al657Available($a, 'alpha'); $wrongRevision['provenance_revision_no'] = 2;
$revisionReader = new AL657FixtureReader(['A' => $wrongRevision, 'B' => al657Available($b, 'beta')]);
$rr = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $revisionReader);
al657Check($rr['counts']['identity_or_revision_mismatch'] === 1, 'newer revision is not substituted for exact revision');
$wrongBytes = new AL657FixtureReader(['A' => al657Available($a, 'tampered'), 'B' => al657Available($b, 'beta')]);
$wr = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $wrongBytes);
al657Check($wr['counts']['content_digest_mismatch'] === 1, 'retrieved payload is rehashed and corruption detected');
$missingReceipt = al657Available($a, 'alpha'); unset($missingReceipt['read_receipt']);
$receiptReader = new AL657FixtureReader(['A' => $missingReceipt, 'B' => al657Available($b, 'beta')]);
$mr = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $receiptReader);
al657Check($mr['counts']['other_unverified'] === 1, 'missing read receipt prevents full verification status');
$exceptionReader = new AL657FixtureReader(['A' => ['throw' => true], 'B' => al657Available($b, 'beta')]);
$er = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $exceptionReader);
al657Check($er['counts']['transient_or_source_unavailable'] === 1, 'adapter exception is contained and classified');
$tamperedClosure = $closure; $tamperedClosure['closure_node_ids'] = ['A'];
$badClosureReader = new AL657FixtureReader(['A' => al657Available($a, 'alpha')]);
$badClosure = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $tamperedClosure, $badClosureReader);
al657Check($badClosure['status'] === 'SOURCE_VERIFICATION_INPUT_INVALID', 'tampered closure digest rejected');
al657Check($badClosureReader->calls === [], 'invalid closure prevents all source reads');
$changedInventory = $inventory; $changedInventory['nodes'][0]['content_sha256'] = str_repeat('0', 64);
$badInventoryReader = new AL657FixtureReader([]);
$badInventory = RecoverySourceObjectAvailabilityVerifier::verify($changedInventory, $closure, $badInventoryReader);
al657Check($badInventory['status'] === 'SOURCE_VERIFICATION_INPUT_INVALID', 'closure cannot be replayed against a changed inventory');
al657Check($badInventoryReader->calls === [], 'inventory mismatch prevents all source reads');
$wrongIdentity = al657Available($a, 'alpha'); $wrongIdentity['object_id'] = 'OTHER';
$identityReader = new AL657FixtureReader(['A' => $wrongIdentity, 'B' => al657Available($b, 'beta')]);
$ir = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $identityReader);
al657Check($ir['counts']['identity_or_revision_mismatch'] === 1, 'different object identity is rejected');
$badResponseReader = new AL657FixtureReader(['A' => [], 'B' => al657Available($b, 'beta')]);
$br = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $badResponseReader);
al657Check($br['counts']['other_unverified'] === 1, 'malformed adapter response is not treated as missing or valid');
$partialInventory = $inventory; $partialInventory['coverage_complete'] = false;
$partialClosure = al657Closure($partialInventory, ['A', 'B']);
$partialReader = new AL657FixtureReader(['A' => al657Available($a, 'alpha'), 'B' => al657Available($b, 'beta')]);
$pr = RecoverySourceObjectAvailabilityVerifier::verify($partialInventory, $partialClosure, $partialReader);
al657Check($pr['status'] === 'SOURCE_VERIFICATION_INCOMPLETE', 'upstream inventory incompleteness propagates');
al657Check($pr['recovery_readiness'] === 'NOT_ESTABLISHED', 'all matching hashes still do not establish recovery readiness');
$emptyClosure = al657Closure($inventory, []);
$emptyReader = new AL657FixtureReader([]);
$empty = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $emptyClosure, $emptyReader);
al657Check($empty['status'] === 'SOURCE_VERIFICATION_INCOMPLETE', 'empty closure is not reported as full source verification');
$duplicateNodeInventory = al657Inventory([$a, $a]);
$duplicateNodeClosure = al657Closure($duplicateNodeInventory, ['A']);
$duplicateNodeReader = new AL657FixtureReader([]);
$duplicateNode = RecoverySourceObjectAvailabilityVerifier::verify($duplicateNodeInventory, $duplicateNodeClosure, $duplicateNodeReader);
al657Check($duplicateNode['status'] === 'SOURCE_VERIFICATION_INPUT_INVALID', 'ambiguous duplicate node IDs block retrieval');
al657Check($duplicateNodeReader->calls === [], 'ambiguous inventory cannot trigger a source read');

echo "AL-657 Recovery source-object availability verifier: PASS (23 assertions)\n";
