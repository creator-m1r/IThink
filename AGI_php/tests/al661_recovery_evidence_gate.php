<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use IThink\AgiPhp\Memory\RecoverySourceObjectReader;
use IThink\AgiPhp\Memory\RecoverySourceObjectReaderRouter;
use IThink\AgiPhp\Memory\RecoveryDependencyClosureVerifier;
use IThink\AgiPhp\Memory\RecoverySourceObjectAvailabilityVerifier;
use IThink\AgiPhp\Memory\RecoverySourceDomainCoverageAuditor;
use IThink\AgiPhp\Memory\RecoveryEvidenceGateEvaluator;

final class AL661EvidenceFixtureReader implements RecoverySourceObjectReader
{
    public function __construct(private readonly string $bytes, private readonly int $revision = 4) {}
    public function readExact(array $node): array
    {
        return [
            'status' => 'AVAILABLE',
            'object_id' => $node['id'],
            'provenance_revision_no' => $this->revision,
            'payload_bytes' => $this->bytes,
            'read_receipt' => 'fixture:read-only',
        ];
    }
}
function al661Check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException('AL-661: ' . $message);
}
$payload = 'AL-661 evidence gate payload';
$node = [
    'id' => 'memory-record:gate@1',
    'kind' => 'long_term_memory_record',
    'created_revision_no' => 4,
    'created_state_version' => 2,
    'created_cycle' => 1,
    'content_sha256' => hash('sha256', $payload),
];
$inventory = [
    'format' => 'working-state-dependency-inventory/1',
    'nodes' => [$node],
    'edges' => [],
    'coverage_complete' => true,
    'unresolved_working_state_records' => [],
    'findings' => [],
    'mutation_performed' => false,
    'restore_performed' => false,
    'authorization_granted' => false,
];
$closure = RecoveryDependencyClosureVerifier::verify($inventory, [$node['id']]);
$reader = new AL661EvidenceFixtureReader($payload, 4);
$router = new RecoverySourceObjectReaderRouter(['memory-record:' => $reader]);
$source = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $router);
$coverage = RecoverySourceDomainCoverageAuditor::audit(
    $inventory,
    $router,
    ['long_term_memory' => 'memory-record:'],
    ['long_term_memory']
);
$gate = RecoveryEvidenceGateEvaluator::evaluate($inventory, $closure, $source, $coverage);
al661Check($gate['status'] === 'EVIDENCE_GATES_SATISFIED_REVIEW_REQUIRED', 'matching closure, source verification and route coverage satisfy evidence gate');
al661Check($gate['evidence_gate_satisfied'] === true, 'evidence gate boolean is true only for internally consistent complete reports');
al661Check($gate['closure_object_count'] === 1 && $gate['verified_object_count'] === 1, 'closure and retrieved object counts agree');
al661Check($gate['durability'] === 'NOT_ESTABLISHED', 'successful read does not prove durability');
al661Check($gate['historical_completeness'] === 'NOT_ESTABLISHED', 'successful read does not prove historical completeness');
al661Check($gate['receipt_authenticity'] === 'NOT_ESTABLISHED', 'adapter receipt is not promoted to authenticated proof');
al661Check($gate['restore_authorized'] === false && $gate['automatic_replay'] === 'FORBIDDEN', 'evidence gate grants no restore or replay authority');

$tamperedCoverage = $coverage;
$tamperedCoverage['configured_required_domain_count'] = 0;
$tampered = RecoveryEvidenceGateEvaluator::evaluate($inventory, $closure, $source, $tamperedCoverage);
al661Check($tampered['status'] === 'EVIDENCE_GATE_INPUT_INVALID', 'tampered coverage report fails its own fingerprint check');

$mismatchedSource = $source;
$mismatchedSource['inventory_sha256'] = str_repeat('0', 64);
$mismatch = RecoveryEvidenceGateEvaluator::evaluate($inventory, $closure, $mismatchedSource, $coverage);
al661Check($mismatch['status'] === 'EVIDENCE_GATE_INPUT_INVALID', 'source report bound to another inventory is rejected');

$badReader = new class implements RecoverySourceObjectReader {
    public function readExact(array $node): array { return ['status' => 'NOT_FOUND']; }
};
$badRouter = new RecoverySourceObjectReaderRouter(['memory-record:' => $badReader]);
$badSource = RecoverySourceObjectAvailabilityVerifier::verify($inventory, $closure, $badRouter);
$badCoverage = RecoverySourceDomainCoverageAuditor::audit(
    $inventory, $badRouter, ['long_term_memory' => 'memory-record:'], ['long_term_memory']
);
$failedGate = RecoveryEvidenceGateEvaluator::evaluate($inventory, $closure, $badSource, $badCoverage);
al661Check($failedGate['status'] === 'EVIDENCE_GATES_NOT_SATISFIED', 'missing source object prevents evidence gate satisfaction');
al661Check($failedGate['evidence_gate_satisfied'] === false, 'failed source evidence never returns a positive gate boolean');

$badCoverageInventory = $inventory;
$badCoverageInventory['coverage_complete'] = false;
$badCoverageReport = RecoverySourceDomainCoverageAuditor::audit(
    $badCoverageInventory, $router, ['long_term_memory' => 'memory-record:'], ['long_term_memory']
);
$inventoryMismatch = RecoveryEvidenceGateEvaluator::evaluate($inventory, $closure, $source, $badCoverageReport);
al661Check($inventoryMismatch['status'] === 'EVIDENCE_GATE_INPUT_INVALID', 'coverage report bound to changed inventory is rejected');

echo "AL-661 recovery evidence gate: PASS (13 assertions)\n";
