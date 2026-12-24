<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use IThink\AgiPhp\Brain\Thalamus\ProcedureRegistry;
use InvalidArgumentException;

final class ProcedureRegistryInventoryProvider implements DependencyInventoryDomainProvider
{
    public function __construct(private readonly ProcedureRegistry $registry) {}

    public function domain(): string { return 'procedure_registry'; }

    public function provide(int $sourceRevisionNo, int $limit): array
    {
        if ($sourceRevisionNo < 1 || $limit < 1 || $limit > 10000) {
            throw new InvalidArgumentException('PROCEDURE_REGISTRY_PROVIDER_INPUT_INVALID');
        }
        $declaredCount = $this->registry->count();
        $descriptors = $this->registry->descriptors();
        $truncated = count($descriptors) > $limit;
        if ($truncated) {
            $descriptors = array_slice($descriptors, 0, $limit);
        }
        $inventory = [];
        $unresolved = [];
        foreach ($descriptors as $descriptor) {
            $id = $descriptor['id'] ?? null;
            $version = $descriptor['version'] ?? null;
            if (!is_string($id) || trim($id) === '' || !is_string($version) || trim($version) === '') {
                $unresolved[] = ['code' => 'PROCEDURE_DESCRIPTOR_IDENTITY_INVALID'];
                continue;
            }
            $inventory[] = [
                'procedure_id' => $id,
                'procedure_version' => $version,
                'descriptor' => $descriptor,
                'descriptor_sha256' => hash('sha256', HypothesisMemoryRepository::encode($descriptor)),
            ];
        }
        $enumerationComplete = !$truncated && count($descriptors) === $declaredCount;
        $digest = hash('sha256', HypothesisMemoryRepository::encode([
            'domain' => 'procedure_registry',
            'source_revision_no' => $sourceRevisionNo,
            'declared_count' => $declaredCount,
            'inventory' => $inventory,
            'unresolved' => $unresolved,
        ]));
        return [
            'domain' => 'procedure_registry',
            'snapshot_id' => 'procedure-registry-read:' . $digest,
            'source_revision_no' => $sourceRevisionNo,
            'coverage_complete' => false,
            'enumeration_complete' => $enumerationComplete,
            'evidence_ref' => 'procedure-registry-manifest-sha256:' . $digest,
            'enumerated_node_count' => 0,
            'enumerated_edge_count' => 0,
            'enumerated_procedure_count' => count($inventory),
            'declared_procedure_count' => $declaredCount,
            'nodes' => [],
            'edges' => [],
            'procedure_inventory' => $inventory,
            'unresolved_records' => $unresolved,
            'node_metadata_status' => 'REGISTRY_HAS_NO_CREATION_REVISION_OR_IMMUTABLE_CONTENT_HASH',
            'snapshot_consistency' => 'in_process_registry_enumeration',
            'checkpoint_revision_binding' => 'coordinator_asserted_not_cross_store_atomic',
            'receipt_sha256' => $digest,
            'mutation_performed' => false,
        ];
    }
}
