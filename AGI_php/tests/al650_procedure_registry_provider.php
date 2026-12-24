<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Brain\Brainstem\InternalInvocation;
use IThink\AgiPhp\Brain\Brainstem\InternalProcedure;
use IThink\AgiPhp\Brain\Brainstem\InternalResult;
use IThink\AgiPhp\Brain\Thalamus\ProcedureRegistry;
use IThink\AgiPhp\Memory\DependencyInventoryProviderCoordinator;
use IThink\AgiPhp\Memory\ProcedureRegistryInventoryProvider;

function al650Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-650: ' . $message);
}

$registry = new ProcedureRegistry();
$procedure = new class implements InternalProcedure {
    public function id(): string { return 'al650.fixture.procedure'; }
    public function version(): string { return '2.1.0'; }
    public function descriptor(): array
    {
        return ['name' => 'Fixture procedure', 'capabilities' => ['read_memory'], 'risk_class' => 'read_only'];
    }
    public function execute(InternalInvocation $invocation): InternalResult
    {
        return new InternalResult(InternalResult::STATUS_ABSTAINED, 'Inventory fixture does not execute.');
    }
};
$registry->register($procedure);
$provider = new ProcedureRegistryInventoryProvider($registry);
$receipt = $provider->provide(11, 100);
al650Check($provider->domain() === 'procedure_registry', 'provider maps to required procedure_registry domain');
al650Check($receipt['enumeration_complete'] === true, 'registered descriptors fully enumerated');
al650Check($receipt['enumerated_procedure_count'] === 1 && $receipt['declared_procedure_count'] === 1, 'registry count reconciles');
al650Check($receipt['procedure_inventory'][0]['procedure_id'] === 'al650.fixture.procedure', 'procedure identity preserved');
al650Check($receipt['procedure_inventory'][0]['procedure_version'] === '2.1.0', 'procedure version preserved');
al650Check($receipt['procedure_inventory'][0]['descriptor']['capabilities'] === ['read_memory'], 'descriptor capability declaration preserved');
al650Check(preg_match('/^[a-f0-9]{64}$/D', $receipt['procedure_inventory'][0]['descriptor_sha256']) === 1, 'descriptor digest is emitted');
al650Check($receipt['nodes'] === [] && $receipt['edges'] === [], 'no unsupported graph nodes or edges are fabricated');
al650Check($receipt['coverage_complete'] === false, 'missing lifecycle metadata blocks graph coverage claim');
al650Check($receipt['node_metadata_status'] === 'REGISTRY_HAS_NO_CREATION_REVISION_OR_IMMUTABLE_CONTENT_HASH', 'metadata limitation is explicit');
al650Check($receipt['mutation_performed'] === false, 'inventory does not mutate registry');
$limited = $provider->provide(11, 0 + 1);
al650Check($limited['enumeration_complete'] === true, 'single item fits one-item limit');
$empty = new ProcedureRegistry();
$emptyReceipt = (new ProcedureRegistryInventoryProvider($empty))->provide(11, 10);
al650Check($emptyReceipt['enumeration_complete'] === true && $emptyReceipt['enumerated_procedure_count'] === 0, 'empty registry is completely enumerated');
al650Check($emptyReceipt['coverage_complete'] === false, 'empty registry is not mistaken for complete global procedure graph');
$collection = (new DependencyInventoryProviderCoordinator([$provider]))->collect(11, 100);
al650Check(in_array('procedure_registry', $collection['registered_domains'], true), 'coordinator registers procedure provider');
al650Check(!in_array('procedure_registry', $collection['missing_domains'], true), 'registered procedure domain is not missing');
al650Check(!$collection['collection_complete'], 'unconnected domains keep collection incomplete');
$badRevision = false;
try { $provider->provide(0, 10); } catch (InvalidArgumentException) { $badRevision = true; }
al650Check($badRevision, 'non-positive revision rejected');
$badLimit = false;
try { $provider->provide(11, 10001); } catch (InvalidArgumentException) { $badLimit = true; }
al650Check($badLimit, 'limit above hard maximum rejected');

echo "AL-650 Procedure registry provider: PASS (19 assertions)\n";
