<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.52 — bounded path-root minimization and graph counterfactual analysis.
 *
 * Minimal path-root sets are not equivalent to minimal logically sufficient
 * premise sets. The engine only reasons over declared graph connectivity.
 */
final class MinimalEvidenceCounterfactualEngine
{
    public const VERSION = 'AL-186.52-PHP-0.1.0';

    /**
     * Extract inclusion-minimal root sets from bounded paths ending at target.
     * Only graph roots reached by incoming-edge traversal are considered.
     */
    public function findMinimalPathRootSets(
        array $nodes,
        array $edges,
        string $targetId,
        int $maxPaths = 1000
    ): array {
        $graph = $this->indexGraph($nodes, $edges);
        if ($maxPaths < 1) {
            return ['status'=>'INVALID_BUDGET','root_sets'=>[],'issues'=>[['code'=>'PATH_LIMIT_INVALID']]];
        }
        if (!isset($graph['nodes'][$targetId])) {
            return ['status'=>'TARGET_NOT_FOUND','root_sets'=>[],'issues'=>[['code'=>'TARGET_NODE_MISSING']]];
        }

        $paths = [];
        $budget = $maxPaths;
        $truncated = false;
        $this->enumerateRootPaths($targetId, $graph['incoming'], [], $paths, $budget, $truncated);

        $candidateSets = [];
        foreach ($paths as $path) {
            if (($path['termination'] ?? '') !== 'ROOT_REACHED') continue;
            $root = $path['node_ids'][0] ?? null;
            if (!is_string($root)) continue;
            $set = [$root];
            sort($set, SORT_STRING);
            $candidateSets[implode("\0", $set)] = $set;
        }

        $sets = array_values($candidateSets);
        usort($sets, static function(array $a, array $b): int {
            return count($a) <=> count($b) ?: strcmp(implode("\0",$a), implode("\0",$b));
        });
        $minimal = [];
        foreach ($sets as $candidate) {
            $isSuperset = false;
            foreach ($minimal as $accepted) {
                if (count(array_diff($accepted, $candidate)) === 0) {
                    $isSuperset = true;
                    break;
                }
            }
            if (!$isSuperset) $minimal[] = $candidate;
        }

        return [
            'status'=>$truncated ? 'INCOMPLETE' : 'ANALYZED',
            'target_id'=>$targetId,
            'minimal_path_root_sets'=>$minimal,
            'candidate_root_set_count'=>count($sets),
            'enumerated_path_count'=>count($paths),
            'paths_truncated'=>$truncated,
            'interpretation'=>'INCLUSION_MINIMAL_ROOTS_AMONG_ENUMERATED_GRAPH_PATHS_ONLY',
            'claims'=>[
                'logical_sufficiency_proven'=>false,
                'global_minimum_proven'=>false,
                'causal_sufficiency_proven'=>false,
            ],
            'issues'=>$graph['issues'],
            'limits'=>['max_paths'=>$maxPaths,'path_enumeration_bounded'=>true],
        ];
    }

    /**
     * Remove explicitly selected nodes/edges in a temporary view, then compare
     * target reachability and upstream ancestry. Original input is not mutated.
     */
    public function analyzeCounterfactual(
        array $nodes,
        array $edges,
        string $targetId,
        array $removeNodeIds = [],
        array $removeEdgeIds = []
    ): array {
        $baseline = $this->reachabilitySnapshot($nodes, $edges, $targetId);
        $removedNodes = array_fill_keys(array_filter($removeNodeIds, 'is_string'), true);
        $removedEdges = array_fill_keys(array_filter($removeEdgeIds, 'is_string'), true);

        $counterfactualNodes = [];
        foreach ($nodes as $node) {
            if (is_array($node) && isset($node['node_id']) && !isset($removedNodes[$node['node_id']])) {
                $counterfactualNodes[] = $node;
            }
        }
        $counterfactualEdges = [];
        foreach ($edges as $edge) {
            if (!is_array($edge) || !isset($edge['edge_id'])) continue;
            if (isset($removedEdges[$edge['edge_id']])) continue;
            if (isset($removedNodes[$edge['from'] ?? '']) || isset($removedNodes[$edge['to'] ?? ''])) continue;
            $counterfactualEdges[] = $edge;
        }

        $after = $this->reachabilitySnapshot($counterfactualNodes, $counterfactualEdges, $targetId);
        $beforeSet = array_fill_keys($baseline['upstream_node_ids'], true);
        $afterSet = array_fill_keys($after['upstream_node_ids'], true);
        $lost = array_values(array_diff(array_keys($beforeSet), array_keys($afterSet)));
        $gained = array_values(array_diff(array_keys($afterSet), array_keys($beforeSet)));
        sort($lost, SORT_STRING);
        sort($gained, SORT_STRING);

        $targetRemoved = isset($removedNodes[$targetId]);
        $changed = $baseline['target_present'] !== $after['target_present']
            || $lost !== [] || $gained !== [];

        return [
            'schema'=>'ithink.counterfactual-graph-analysis',
            'version'=>'1.0.0',
            'engine_version'=>self::VERSION,
            'status'=>($baseline['status'] !== 'ANALYZED' || $after['status'] !== 'ANALYZED')
                ? 'ANALYZED_WITH_ISSUES' : 'ANALYZED',
            'target_id'=>$targetId,
            'intervention'=>[
                'removed_node_ids'=>array_values(array_keys($removedNodes)),
                'removed_edge_ids'=>array_values(array_keys($removedEdges)),
            ],
            'baseline'=>$baseline,
            'counterfactual'=>$after,
            'comparison'=>[
                'target_presence_changed'=>$baseline['target_present'] !== $after['target_present'],
                'upstream_provenance_reachability_changed'=>$baseline['has_upstream_provenance'] !== $after['has_upstream_provenance'],
                'upstream_nodes_lost'=>$lost,
                'upstream_nodes_gained'=>$gained,
                'graph_dependency_view_changed'=>$changed,
                'interpretation'=>$changed ? 'DECLARED_GRAPH_DEPENDENCIES_CHANGED' : 'NO_REACHABILITY_CHANGE_OBSERVED',
            ],
            'claims'=>[
                'real_world_causal_effect_proven'=>false,
                'logical_conclusion_validity_proven'=>false,
                'intervention_is_simulated_only'=>true,
                'original_input_mutated'=>false,
            ],
        ];
    }

    private function reachabilitySnapshot(array $nodes, array $edges, string $targetId): array
    {
        $graph = $this->indexGraph($nodes, $edges);
        if (!isset($graph['nodes'][$targetId])) {
            return ['status'=>'TARGET_NOT_FOUND','target_present'=>false,'has_upstream_provenance'=>false,'upstream_node_ids'=>[],'issues'=>$graph['issues']];
        }
        $seen = [];
        $stack = [$targetId];
        while ($stack !== []) {
            $current = array_pop($stack);
            foreach ($graph['incoming'][$current] ?? [] as $edge) {
                $parent = $edge['from'];
                if (isset($seen[$parent])) continue;
                $seen[$parent] = true;
                $stack[] = $parent;
            }
        }
        $ids = array_keys($seen);
        sort($ids, SORT_STRING);
        return ['status'=>'ANALYZED','target_present'=>true,'has_upstream_provenance'=>$ids !== [],'upstream_node_ids'=>$ids,'issues'=>$graph['issues']];
    }

    private function indexGraph(array $nodes, array $edges): array
    {
        $nodeMap = [];
        $incoming = [];
        $issues = [];
        foreach ($nodes as $i=>$node) {
            if (!is_array($node) || !is_string($node['node_id'] ?? null) || trim($node['node_id']) === '') {
                $issues[] = ['code'=>'NODE_INVALID','index'=>$i];
                continue;
            }
            $id = $node['node_id'];
            if (isset($nodeMap[$id])) {
                $issues[] = ['code'=>'NODE_ID_DUPLICATE','node_id'=>$id];
                continue;
            }
            $nodeMap[$id] = $node;
        }
        $edgeIds = [];
        foreach ($edges as $i=>$edge) {
            if (!is_array($edge) || !is_string($edge['edge_id'] ?? null)
                || !is_string($edge['from'] ?? null) || !is_string($edge['to'] ?? null)
                || !is_string($edge['relation'] ?? null)) {
                $issues[] = ['code'=>'EDGE_INVALID','index'=>$i];
                continue;
            }
            if (isset($edgeIds[$edge['edge_id']])) {
                $issues[] = ['code'=>'EDGE_ID_DUPLICATE','edge_id'=>$edge['edge_id']];
                continue;
            }
            $edgeIds[$edge['edge_id']] = true;
            if (!isset($nodeMap[$edge['from']]) || !isset($nodeMap[$edge['to']])) {
                $issues[] = ['code'=>'EDGE_ENDPOINT_MISSING','edge_id'=>$edge['edge_id']];
                continue;
            }
            $incoming[$edge['to']][] = $edge;
        }
        return ['nodes'=>$nodeMap,'incoming'=>$incoming,'issues'=>$issues];
    }

    private function enumerateRootPaths(
        string $current,
        array $incoming,
        array $reversePath,
        array &$paths,
        int &$budget,
        bool &$truncated
    ): void {
        if ($budget <= 0) {
            $truncated = true;
            return;
        }
        if (in_array($current, $reversePath, true)) {
            $paths[] = ['node_ids'=>array_reverse(array_merge($reversePath,[$current])),'termination'=>'CYCLE_ENCOUNTERED'];
            $budget--;
            return;
        }
        $next = array_merge($reversePath,[$current]);
        $parents = $incoming[$current] ?? [];
        if ($parents === []) {
            $paths[] = ['node_ids'=>array_reverse($next),'termination'=>'ROOT_REACHED'];
            $budget--;
            return;
        }
        foreach ($parents as $edge) {
            if ($budget <= 0) {
                $truncated = true;
                return;
            }
            $this->enumerateRootPaths($edge['from'],$incoming,$next,$paths,$budget,$truncated);
        }
    }
}
