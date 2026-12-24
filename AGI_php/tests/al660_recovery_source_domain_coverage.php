<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\RecoverySourceObjectReader;
use IThink\AgiPhp\Memory\RecoverySourceObjectReaderRouter;
use IThink\AgiPhp\Memory\RecoverySourceDomainCoverageAuditor;

final class AL660NoopReader implements RecoverySourceObjectReader
{
    public function readExact(array $node): array
    {
        throw new RuntimeException('AL-660 auditor must never read source objects');
    }
}
function al660Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-660: ' . $message);
}
$reader = new AL660NoopReader();
$router = new RecoverySourceObjectReaderRouter([
    'memory-record:' => $reader,
    'knowledge-object:' => $reader,
    'procedure:' => $reader,
]);
$inventory = [
    'format' => 'working-state-dependency-inventory/1',
    'nodes' => [
        ['id' => 'memory-record:alpha@1'],
        ['id' => 'knowledge-object:entity@2'],
        ['id' => 'procedure:compile@3'],
    ],
    'edges' => [],
    'coverage_complete' => true,
    'unresolved_working_state_records' => [],
    'findings' => [],
];
$required = ['long_term_memory', 'knowledge_store', 'procedure_registry'];
$mapping = [
    'long_term_memory' => 'memory-record:',
    'knowledge_store' => 'knowledge-object:',
    'procedure_registry' => 'procedure:',
];
$complete = RecoverySourceDomainCoverageAuditor::audit($inventory, $router, $mapping, $required);
al660Check($complete['status'] === 'ALL_REQUIRED_DOMAINS_AND_NODES_ROUTED_REVIEW_REQUIRED', 'all required domains and observed nodes are routed');
al660Check($complete['configured_required_domain_count'] === 3, 'all required domain routes counted');
al660Check($complete['mapped_inventory_node_count'] === 3, 'all inventory nodes mapped');
al660Check($complete['domains']['knowledge_store']['observed_inventory_node_count'] === 1, 'domain-specific inventory node count is reported');
al660Check($complete['source_objects_read'] === false, 'coverage audit does not read source objects');
al660Check($complete['source_object_availability'] === 'NOT_VERIFIED' && $complete['source_object_integrity'] === 'NOT_VERIFIED', 'routing does not imply availability or integrity');
al660Check($complete['restore_authorized'] === false && $complete['automatic_replay'] === 'FORBIDDEN', 'coverage audit grants no recovery authority');

$incomplete = RecoverySourceDomainCoverageAuditor::audit(
    $inventory,
    new RecoverySourceObjectReaderRouter(['memory-record:' => $reader]),
    ['long_term_memory' => 'memory-record:', 'knowledge_store' => 'knowledge-object:'],
    $required
);
al660Check($incomplete['status'] === 'DOMAIN_COVERAGE_INCOMPLETE', 'missing routes are reported as incomplete');
al660Check($incomplete['domains']['knowledge_store']['route_status'] === 'READER_ROUTE_NOT_CONFIGURED', 'declared but unconfigured route is explicit');
al660Check($incomplete['domains']['procedure_registry']['route_status'] === 'DOMAIN_PREFIX_NOT_DECLARED', 'missing domain mapping is explicit');
al660Check(in_array('procedure:compile@3', $incomplete['unmapped_inventory_node_ids'], true), 'unmapped inventory object is reported');
al660Check($incomplete['source_objects_read'] === false, 'incomplete audit also remains read-only');

$ambiguous = RecoverySourceDomainCoverageAuditor::audit(
    $inventory,
    $router,
    ['long_term_memory' => 'memory-record:', 'knowledge_store' => 'memory-record:'],
    ['long_term_memory', 'knowledge_store']
);
al660Check($ambiguous['status'] === 'DOMAIN_COVERAGE_INPUT_INVALID', 'same prefix cannot be owned by two domains');

$badInventory = $inventory;
$badInventory['nodes'][] = ['id' => 'memory-record:alpha@1'];
$duplicate = RecoverySourceDomainCoverageAuditor::audit($badInventory, $router, $mapping, $required);
al660Check($duplicate['status'] === 'DOMAIN_COVERAGE_INPUT_INVALID', 'duplicate object identifiers invalidate domain coverage');

$thrown = false;
try {
    RecoverySourceDomainCoverageAuditor::audit($inventory, $router, $mapping, []);
} catch (InvalidArgumentException) {
    $thrown = true;
}
al660Check($thrown, 'empty required-domain policy is rejected');

echo "AL-660 recovery source domain coverage: PASS (15 assertions)\n";
