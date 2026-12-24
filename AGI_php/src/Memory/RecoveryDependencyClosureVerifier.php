<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;

/**
 * AL-656 — computes the transitive dependency closure for explicitly selected
 * recovery roots. It validates graph structure and version bindings but does
 * not claim that referenced payload bytes are available in their source stores.
 */
final class RecoveryDependencyClosureVerifier
{
    public const FORMAT = 'recovery-dependency-closure-report/1';
    private const MAX_NODES = 100000;
    private const MAX_EDGES = 500000;

    /**
     * @param array<string,mixed> $inventory WorkingStateDependencyInventoryBuilder output
     * @param list<string> $rootIds Exact node IDs required by the proposed recovery scope
     */
    public static function verify(array $inventory, array $rootIds): array
    {
        if (!array_is_list($rootIds)) {
            throw new InvalidArgumentException('RECOVERY_CLOSURE_ROOTS_MUST_BE_LIST');
        }
        foreach ($rootIds as $root) {
            if (!is_string($root) || trim($root) === '') {
                throw new InvalidArgumentException('RECOVERY_CLOSURE_ROOT_ID_INVALID');
            }
        }
        $blocking = [];
        $limitations = [];
        $rawNodes = $inventory['nodes'] ?? null;
        $rawEdges = $inventory['edges'] ?? null;
        if (($inventory['format'] ?? null) !== 'working-state-dependency-inventory/1') {
            $blocking[] = ['code' => 'DEPENDENCY_INVENTORY_FORMAT_INVALID'];
        }
        if (!is_array($rawNodes) || !array_is_list($rawNodes)) {
            $blocking[] = ['code' => 'DEPENDENCY_INVENTORY_NODES_INVALID'];
            $rawNodes = [];
        }
        if (!is_array($rawEdges) || !array_is_list($rawEdges)) {
            $blocking[] = ['code' => 'DEPENDENCY_INVENTORY_EDGES_INVALID'];
            $rawEdges = [];
        }
        if (count($rawNodes) > self::MAX_NODES || count($rawEdges) > self::MAX_EDGES) {
            $blocking[] = ['code' => 'DEPENDENCY_INVENTORY_SIZE_LIMIT_EXCEEDED'];
        }

        $nodes = [];
        foreach ($rawNodes as $index => $node) {
            if (!is_array($node) || !is_string($node['id'] ?? null) || trim($node['id']) === ''
                || !is_string($node['kind'] ?? null) || trim($node['kind']) === ''
                || !is_int($node['created_revision_no'] ?? null) || $node['created_revision_no'] < 1
                || !is_int($node['created_state_version'] ?? null) || $node['created_state_version'] < 0
                || !is_int($node['created_cycle'] ?? null) || $node['created_cycle'] < 0
                || !is_string($node['content_sha256'] ?? null)
                || preg_match('/\A[a-f0-9]{64}\z/', $node['content_sha256']) !== 1) {
                $blocking[] = ['code' => 'DEPENDENCY_NODE_DESCRIPTOR_INVALID', 'node_index' => $index];
                continue;
            }
            $id = $node['id'];
            if (isset($nodes[$id])) {
                $blocking[] = [
                    'code' => $nodes[$id] === $node ? 'DEPENDENCY_NODE_DUPLICATE' : 'DEPENDENCY_NODE_ID_CONTRADICTION',
                    'node_id' => $id,
                ];
                continue;
            }
            $nodes[$id] = $node;
        }

        $incoming = [];
        $normalizedEdges = [];
        $edgeKeys = [];
        foreach ($rawEdges as $index => $edge) {
            if (!is_array($edge) || !is_string($edge['source_id'] ?? null)
                || trim($edge['source_id']) === '' || !is_string($edge['dependent_id'] ?? null)
                || trim($edge['dependent_id']) === '' || !is_string($edge['relation'] ?? null)
                || trim($edge['relation']) === '' || !is_string($edge['evidence_ref'] ?? null)
                || trim($edge['evidence_ref']) === '') {
                $blocking[] = ['code' => 'DEPENDENCY_EDGE_DESCRIPTOR_INVALID', 'edge_index' => $index];
                continue;
            }
            $sourceId = $edge['source_id'];
            $dependentId = $edge['dependent_id'];
            if (!isset($nodes[$sourceId]) || !isset($nodes[$dependentId])) {
                $blocking[] = [
                    'code' => 'DEPENDENCY_EDGE_ENDPOINT_MISSING',
                    'edge_index' => $index,
                    'source_id' => $sourceId,
                    'dependent_id' => $dependentId,
                ];
                continue;
            }
            if ($sourceId === $dependentId) {
                $blocking[] = ['code' => 'DEPENDENCY_SELF_REFERENCE', 'node_id' => $sourceId];
                continue;
            }
            $key = $sourceId . "\0" . $dependentId . "\0" . $edge['relation'];
            if (isset($edgeKeys[$key])) {
                $blocking[] = ['code' => 'DEPENDENCY_EDGE_DUPLICATE_OR_CONTRADICTORY', 'edge_index' => $index];
                continue;
            }
            $edgeKeys[$key] = true;

            $sourceNode = $nodes[$sourceId];
            $versionBound = is_int($edge['source_created_revision_no'] ?? null)
                && $edge['source_created_revision_no'] === $sourceNode['created_revision_no']
                && is_string($edge['source_content_sha256'] ?? null)
                && hash_equals($sourceNode['content_sha256'], $edge['source_content_sha256']);
            if (!$versionBound) {
                $limitations[] = [
                    'code' => 'DEPENDENCY_EDGE_EXACT_SOURCE_VERSION_BINDING_MISSING_OR_MISMATCHED',
                    'source_id' => $sourceId,
                    'dependent_id' => $dependentId,
                    'relation' => $edge['relation'],
                ];
            }
            $normalized = [
                'source_id' => $sourceId,
                'dependent_id' => $dependentId,
                'relation' => $edge['relation'],
                'evidence_ref' => $edge['evidence_ref'],
                'exact_source_version_bound' => $versionBound,
            ];
            $normalizedEdges[] = $normalized;
            $incoming[$dependentId][] = $normalized;
        }

        $rootSet = [];
        foreach ($rootIds as $rootId) {
            if (isset($rootSet[$rootId])) {
                $blocking[] = ['code' => 'RECOVERY_ROOT_DUPLICATE', 'root_id' => $rootId];
            }
            $rootSet[$rootId] = true;
            if (!isset($nodes[$rootId])) {
                $blocking[] = ['code' => 'RECOVERY_ROOT_NOT_FOUND', 'root_id' => $rootId];
            }
        }
        if ($rootIds === []) {
            $limitations[] = ['code' => 'RECOVERY_ROOT_SET_EMPTY'];
        }

        // Traverse incoming edges: each dependent requires its source dependency.
        $closure = [];
        $closureEdges = [];
        $queue = array_values(array_unique($rootIds));
        $visited = [];
        while ($queue !== []) {
            $current = array_shift($queue);
            if (isset($visited[$current]) || !isset($nodes[$current])) {
                continue;
            }
            $visited[$current] = true;
            $closure[$current] = $nodes[$current];
            foreach ($incoming[$current] ?? [] as $edge) {
                $edgeKey = $edge['source_id'] . "\0" . $edge['dependent_id'] . "\0" . $edge['relation'];
                $closureEdges[$edgeKey] = $edge;
                if (!isset($visited[$edge['source_id']])) {
                    $queue[] = $edge['source_id'];
                }
            }
        }

        // Kahn's algorithm on the induced closure graph. Residual nodes are
        // cyclic; no arbitrary topological order is asserted for them.
        $indegree = array_fill_keys(array_keys($closure), 0);
        $adjacency = [];
        foreach ($closureEdges as $edge) {
            $adjacency[$edge['source_id']][] = $edge['dependent_id'];
            $indegree[$edge['dependent_id']]++;
        }
        $ready = [];
        foreach ($indegree as $id => $degree) {
            if ($degree === 0) $ready[] = $id;
        }
        sort($ready, SORT_STRING);
        $topological = [];
        while ($ready !== []) {
            $id = array_shift($ready);
            $topological[] = $id;
            foreach ($adjacency[$id] ?? [] as $dependentId) {
                $indegree[$dependentId]--;
                if ($indegree[$dependentId] === 0) {
                    $ready[] = $dependentId;
                    sort($ready, SORT_STRING);
                }
            }
        }
        $cyclic = array_values(array_diff(array_keys($closure), $topological));
        sort($cyclic, SORT_STRING);
        if ($cyclic !== []) {
            $limitations[] = ['code' => 'DEPENDENCY_CYCLE_IN_CLOSURE', 'node_ids' => $cyclic];
        }

        // A node descriptor is not the payload itself and does not prove that
        // the bytes can be fetched or that their external store is still live.
        if ($closure !== []) {
            $limitations[] = ['code' => 'SOURCE_OBJECT_AVAILABILITY_NOT_VERIFIED'];
            $limitations[] = ['code' => 'SOURCE_OBJECT_CONTENT_NOT_RETRIEVED_OR_REHASHED'];
        }
        if (($inventory['coverage_complete'] ?? null) !== true) {
            $limitations[] = ['code' => 'UPSTREAM_INVENTORY_COVERAGE_INCOMPLETE'];
        }
        if (($inventory['unresolved_working_state_records'] ?? null) !== []) {
            $limitations[] = ['code' => 'UPSTREAM_WORKING_STATE_DEPENDENCIES_UNRESOLVED'];
        }
        if (($inventory['findings'] ?? null) !== []) {
            $limitations[] = ['code' => 'UPSTREAM_INVENTORY_FINDINGS_PRESENT'];
        }
        if (($inventory['mutation_performed'] ?? null) !== false
            || ($inventory['restore_performed'] ?? null) !== false
            || ($inventory['authorization_granted'] ?? null) !== false) {
            $blocking[] = ['code' => 'UPSTREAM_INVENTORY_SIDE_EFFECT_OR_AUTHORITY_FLAGS_INVALID'];
        }

        usort($blocking, static fn (array $a, array $b): int =>
            [$a['code'], $a['node_id'] ?? '', $a['root_id'] ?? '', $a['edge_index'] ?? -1]
            <=> [$b['code'], $b['node_id'] ?? '', $b['root_id'] ?? '', $b['edge_index'] ?? -1]
        );
        usort($limitations, static fn (array $a, array $b): int =>
            [$a['code'], $a['source_id'] ?? '', $a['dependent_id'] ?? '', $a['node_ids'] ?? []]
            <=> [$b['code'], $b['source_id'] ?? '', $b['dependent_id'] ?? '', $b['node_ids'] ?? []]
        );
        ksort($closure, SORT_STRING);
        ksort($closureEdges, SORT_STRING);
        $body = [
            'format' => self::FORMAT,
            'status' => $blocking !== [] ? 'CLOSURE_STRUCTURALLY_INVALID'
                : ($limitations !== [] ? 'CLOSURE_INCOMPLETE' : 'CLOSURE_GRAPH_COMPLETE_REVIEW_REQUIRED'),
            'inventory_sha256' => UnifiedCanonical::sha256($inventory),
            'root_ids' => array_values(array_unique($rootIds)),
            'closure_node_ids' => array_keys($closure),
            'closure_edge_count' => count($closureEdges),
            'closure_edges' => array_values($closureEdges),
            'topological_order' => $cyclic === [] ? $topological : null,
            'cyclic_node_ids' => $cyclic,
            'blocking_findings' => $blocking,
            'limitations' => $limitations,
            'payload_availability' => 'NOT_VERIFIED',
            'payload_integrity' => 'NOT_REHASHED',
            'recovery_readiness' => 'NOT_ESTABLISHED',
            'recovery_point_selected' => false,
            'restore_authorized' => false,
            'execution_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'mutation_performed' => false,
        ];
        $body['closure_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($body));
        return $body;
    }
}
