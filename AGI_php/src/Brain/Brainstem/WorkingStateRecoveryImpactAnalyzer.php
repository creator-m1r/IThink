<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

/**
 * Computes a conservative dependency impact for a hypothetical Working State
 * recovery candidate. It consumes an explicit dependency inventory and never
 * mutates, restores, selects or authorizes anything.
 *
 * Graph direction: source_id -> dependent_id means the dependent requires
 * the source to remain available and valid.
 */
final class WorkingStateRecoveryImpactAnalyzer
{
    private const MAX_NODES = 100000;
    private const MAX_EDGES = 500000;
    /**
     * @param array<string,mixed> $candidateAssessment Output of WorkingStateRecoveryPlanAdvisor.
     * @param array<string,mixed> $inventory Read-only dependency inventory.
     * @return array<string,mixed>
     */
    public function analyze(array $candidateAssessment, array $inventory, int $candidateRevisionNo): array
    {
        if ($candidateRevisionNo < 1) {
            throw new \InvalidArgumentException('RECOVERY_IMPACT_CANDIDATE_REVISION_INVALID');
        }

        $findings = [];
        $assessmentStatus = $candidateAssessment['status'] ?? null;
        if (!in_array($assessmentStatus, ['CANDIDATES_READY_FOR_OWNER_REVIEW', 'OWNER_REVIEW_REQUIRED'], true)) {
            $findings[] = ['code' => 'RECOVERY_CANDIDATE_ASSESSMENT_NOT_ACCEPTABLE', 'severity' => 'BLOCKING'];
        }

        $systemId = $candidateAssessment['system_id'] ?? null;
        $current = $candidateAssessment['current_checkpoint'] ?? null;
        if (!is_string($systemId) || trim($systemId) === '' || !is_array($current)
            || !is_int($current['revision_no'] ?? null) || $current['revision_no'] < 1) {
            $findings[] = ['code' => 'RECOVERY_ASSESSMENT_BASELINE_INVALID', 'severity' => 'BLOCKING'];
        }

        $candidate = null;
        foreach (($candidateAssessment['candidates_ranked_newest_first'] ?? []) as $entry) {
            if (is_array($entry) && ($entry['revision_no'] ?? null) === $candidateRevisionNo) {
                $candidate = $entry;
                break;
            }
        }
        if ($candidate === null) {
            $findings[] = ['code' => 'RECOVERY_CANDIDATE_NOT_PRESENT_IN_ASSESSMENT', 'severity' => 'BLOCKING'];
        } elseif (($candidate['eligible_for_owner_review'] ?? false) !== true
            || ($candidate['automatic_restore_permitted'] ?? true) !== false) {
            $findings[] = ['code' => 'RECOVERY_CANDIDATE_NOT_ELIGIBLE_FOR_IMPACT_REVIEW', 'severity' => 'BLOCKING'];
        }

        $inventorySystemId = $inventory['system_id'] ?? null;
        $inventoryComplete = ($inventory['coverage_complete'] ?? false) === true;
        $inventoryFormat = $inventory['format'] ?? null;
        if ($inventoryFormat !== 'working-state-dependency-inventory/1') {
            $findings[] = ['code' => 'DEPENDENCY_INVENTORY_FORMAT_UNSUPPORTED', 'severity' => 'BLOCKING'];
        }
        if (!is_string($inventorySystemId) || !is_string($systemId) || !hash_equals($systemId, $inventorySystemId)) {
            $findings[] = ['code' => 'DEPENDENCY_INVENTORY_SYSTEM_MISMATCH', 'severity' => 'BLOCKING'];
        }
        if (!$inventoryComplete) {
            $findings[] = ['code' => 'DEPENDENCY_INVENTORY_INCOMPLETE', 'severity' => 'BLOCKING'];
        }
        if (($inventory['current_checkpoint_revision_no'] ?? null) !== ($current['revision_no'] ?? null)) {
            $findings[] = ['code' => 'DEPENDENCY_INVENTORY_BASELINE_MISMATCH', 'severity' => 'BLOCKING'];
        }

        $nodesInput = $inventory['nodes'] ?? null;
        $edgesInput = $inventory['edges'] ?? null;
        if (!is_array($nodesInput) || !is_array($edgesInput)) {
            $findings[] = ['code' => 'DEPENDENCY_INVENTORY_GRAPH_INVALID', 'severity' => 'BLOCKING'];
            $nodesInput = [];
            $edgesInput = [];
        }
        if (count($nodesInput) > self::MAX_NODES || count($edgesInput) > self::MAX_EDGES) {
            $findings[] = ['code' => 'DEPENDENCY_INVENTORY_SIZE_LIMIT_EXCEEDED', 'severity' => 'BLOCKING'];
            $nodesInput = [];
            $edgesInput = [];
        }

        $nodes = [];
        foreach ($nodesInput as $index => $node) {
            if (!is_array($node) || !is_string($node['id'] ?? null) || trim($node['id']) === ''
                || !is_string($node['kind'] ?? null) || trim($node['kind']) === ''
                || !is_int($node['created_revision_no'] ?? null) || $node['created_revision_no'] < 1
                || !is_int($node['created_state_version'] ?? null) || $node['created_state_version'] < 0
                || !is_int($node['created_cycle'] ?? null) || $node['created_cycle'] < 0
                || !is_string($node['content_sha256'] ?? null)
                || preg_match('/^[a-f0-9]{64}$/D', $node['content_sha256']) !== 1) {
                $findings[] = ['code' => 'DEPENDENCY_NODE_METADATA_INVALID', 'severity' => 'BLOCKING', 'node_index' => $index];
                continue;
            }
            if (isset($nodes[$node['id']])) {
                $findings[] = ['code' => 'DEPENDENCY_NODE_ID_DUPLICATE', 'severity' => 'BLOCKING', 'node_id' => $node['id']];
                continue;
            }
            if (is_array($current) && is_int($current['revision_no'] ?? null)
                && $node['created_revision_no'] > $current['revision_no']) {
                $findings[] = ['code' => 'DEPENDENCY_NODE_AFTER_CURRENT_BASELINE', 'severity' => 'BLOCKING', 'node_id' => $node['id']];
                continue;
            }
            $nodes[$node['id']] = $node;
        }

        $adjacency = [];
        $indegree = array_fill_keys(array_keys($nodes), 0);
        $seenEdges = [];
        foreach ($edgesInput as $index => $edge) {
            if (!is_array($edge) || !is_string($edge['source_id'] ?? null)
                || !is_string($edge['dependent_id'] ?? null)
                || !is_string($edge['relation'] ?? null) || trim($edge['relation']) === ''
                || !is_string($edge['evidence_ref'] ?? null) || trim($edge['evidence_ref']) === '') {
                $findings[] = ['code' => 'DEPENDENCY_EDGE_METADATA_INVALID', 'severity' => 'BLOCKING', 'edge_index' => $index];
                continue;
            }
            $source = $edge['source_id'];
            $dependent = $edge['dependent_id'];
            if (!isset($nodes[$source]) || !isset($nodes[$dependent])) {
                $findings[] = ['code' => 'DEPENDENCY_EDGE_ENDPOINT_MISSING', 'severity' => 'BLOCKING', 'edge_index' => $index];
                continue;
            }
            if ($source === $dependent) {
                $findings[] = ['code' => 'DEPENDENCY_SELF_REFERENCE', 'severity' => 'BLOCKING', 'edge_index' => $index];
                continue;
            }
            $key = $source . "\0" . $dependent . "\0" . $edge['relation'];
            if (isset($seenEdges[$key])) {
                $findings[] = ['code' => 'DEPENDENCY_EDGE_DUPLICATE', 'severity' => 'BLOCKING', 'edge_index' => $index];
                continue;
            }
            $seenEdges[$key] = true;
            if ($nodes[$source]['created_revision_no'] > $nodes[$dependent]['created_revision_no']) {
                $findings[] = ['code' => 'DEPENDENCY_TEMPORAL_ORDER_INVALID', 'severity' => 'BLOCKING', 'edge_index' => $index];
            }
            $adjacency[$source][] = $dependent;
            $indegree[$dependent]++;
        }

        $queue = [];
        foreach ($indegree as $nodeId => $degree) {
            if ($degree === 0) {
                $queue[] = $nodeId;
            }
        }
        sort($queue, SORT_STRING);
        $topologicalCount = 0;
        $queueIndex = 0;
        while ($queueIndex < count($queue)) {
            $nodeId = $queue[$queueIndex++];
            $topologicalCount++;
            foreach ($adjacency[$nodeId] ?? [] as $dependentId) {
                $indegree[$dependentId]--;
                if ($indegree[$dependentId] === 0) {
                    $queue[] = $dependentId;
                }
            }
        }
        if ($topologicalCount !== count($nodes)) {
            $findings[] = ['code' => 'DEPENDENCY_GRAPH_CYCLE_DETECTED', 'severity' => 'BLOCKING'];
        }

        $blocking = count(array_filter($findings, static fn (array $finding): bool => $finding['severity'] === 'BLOCKING'));
        $affected = [];
        if ($blocking === 0 && is_array($candidate) && is_array($current)) {
            $queue = [];
            foreach ($nodes as $nodeId => $node) {
                if ($node['created_revision_no'] > $candidateRevisionNo
                    && $node['created_revision_no'] <= $current['revision_no']) {
                    $affected[$nodeId] = true;
                    $queue[] = $nodeId;
                }
            }
            sort($queue, SORT_STRING);
            $queueIndex = 0;
            while ($queueIndex < count($queue)) {
                $sourceId = $queue[$queueIndex++];
                foreach ($adjacency[$sourceId] ?? [] as $dependentId) {
                    if (!isset($affected[$dependentId])) {
                        $affected[$dependentId] = true;
                        $queue[] = $dependentId;
                    }
                }
            }
        }

        $affectedIds = array_keys($affected);
        $retainedIds = array_values(array_diff(array_keys($nodes), $affectedIds));
        sort($affectedIds, SORT_STRING);
        sort($retainedIds, SORT_STRING);
        $affectedNodes = [];
        foreach ($affectedIds as $nodeId) {
            $affectedNodes[] = [
                'id' => $nodeId,
                'kind' => $nodes[$nodeId]['kind'],
                'created_revision_no' => $nodes[$nodeId]['created_revision_no'],
                'content_sha256' => $nodes[$nodeId]['content_sha256'],
                'impact' => 'INVALIDATE_OR_REVALIDATE',
            ];
        }
        $retainedNodes = [];
        foreach ($retainedIds as $nodeId) {
            $retainedNodes[] = [
                'id' => $nodeId,
                'kind' => $nodes[$nodeId]['kind'],
                'created_revision_no' => $nodes[$nodeId]['created_revision_no'],
                'content_sha256' => $nodes[$nodeId]['content_sha256'],
                'impact' => $blocking > 0 ? 'UNASSESSED' : 'RETAIN_CANDIDATE',
            ];
        }

        $blocking = count(array_filter($findings, static fn (array $finding): bool => $finding['severity'] === 'BLOCKING'));
        $status = $blocking > 0 ? 'IMPACT_ASSESSMENT_BLOCKED'
            : (count($affectedIds) === 0 ? 'NO_POST_CHECKPOINT_DEPENDENCIES_FOUND' : 'IMPACT_REVIEW_REQUIRED');

        return [
            'format' => 'working-state-recovery-impact-assessment/1',
            'status' => $status,
            'system_id' => is_string($systemId) ? $systemId : null,
            'candidate_revision_no' => $candidateRevisionNo,
            'candidate_state_sha256' => is_array($candidate) ? ($candidate['state_sha256'] ?? null) : null,
            'current_checkpoint_revision_no' => is_array($current) ? ($current['revision_no'] ?? null) : null,
            'source_assessment_sha256' => UnifiedCanonical::sha256($candidateAssessment),
            'source_dependency_inventory_sha256' => UnifiedCanonical::sha256($inventory),
            'dependency_graph_direction' => 'source_requires_preservation_for_dependent',
            'dependency_inventory_complete' => $inventoryComplete,
            'node_count' => count($nodes),
            'edge_count' => count($seenEdges),
            'affected_node_count' => count($affectedIds),
            'retained_node_count' => count($retainedIds),
            'affected_nodes' => $affectedNodes,
            'retained_nodes' => $retainedNodes,
            'findings' => $findings,
            'recovery_point_selected' => false,
            'restore_performed' => false,
            'memory_mutation_performed' => false,
            'authorization_granted' => false,
            'owner_confirmation_required' => true,
            'dry_run_only' => true,
        ];
    }
}
