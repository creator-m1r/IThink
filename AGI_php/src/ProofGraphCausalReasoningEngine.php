<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.51 — evidence/proof graph inspection.
 *
 * The analyzer reports graph structure and dependency paths. It does not
 * establish truth, source independence, or causal relationships in reality.
 */
final class ProofGraphCausalReasoningEngine
{
    public const VERSION = 'AL-186.51-PHP-0.1.0';

    private const NODE_TYPES = ['SOURCE','FACT','INFERENCE','CONCLUSION','COUNTEREXAMPLE','HYPOTHESIS'];
    private const EDGE_TYPES = ['SUPPORTS','DERIVED_FROM','CONTRADICTS','DEPENDS_ON'];

    /**
     * @param array $nodes Each node: node_id, node_type, optional payload/provenance.
     * @param array $edges Each edge: edge_id, from, to, relation, optional provenance.
     */
    public function analyzeGraph(array $nodes, array $edges, array $targetIds = [], int $maxPaths = 1000): array
    {
        $issues = [];
        if ($maxPaths < 1) {
            $issues[] = ['code'=>'PATH_LIMIT_INVALID','path'=>'maxPaths'];
        }

        $nodeMap = [];
        foreach ($nodes as $i => $node) {
            if (!is_array($node) || !is_string($node['node_id'] ?? null)
                || trim($node['node_id']) === ''
                || !in_array($node['node_type'] ?? null, self::NODE_TYPES, true)) {
                $issues[] = ['code'=>'NODE_INVALID','path'=>'nodes.'.$i];
                continue;
            }
            $id = $node['node_id'];
            if (isset($nodeMap[$id])) {
                $issues[] = ['code'=>'NODE_ID_DUPLICATE','path'=>'nodes.'.$i,'node_id'=>$id];
                continue;
            }
            $nodeMap[$id] = $node;
        }

        $edgeMap = [];
        $incoming = [];
        $outgoing = [];
        foreach ($edges as $i => $edge) {
            if (!is_array($edge) || !is_string($edge['edge_id'] ?? null)
                || trim($edge['edge_id']) === ''
                || !is_string($edge['from'] ?? null) || !is_string($edge['to'] ?? null)
                || !in_array($edge['relation'] ?? null, self::EDGE_TYPES, true)) {
                $issues[] = ['code'=>'EDGE_INVALID','path'=>'edges.'.$i];
                continue;
            }
            $id = $edge['edge_id'];
            if (isset($edgeMap[$id])) {
                $issues[] = ['code'=>'EDGE_ID_DUPLICATE','path'=>'edges.'.$i,'edge_id'=>$id];
                continue;
            }
            if (!isset($nodeMap[$edge['from']]) || !isset($nodeMap[$edge['to']])) {
                $issues[] = ['code'=>'EDGE_ENDPOINT_MISSING','path'=>'edges.'.$i,
                    'from'=>$edge['from'],'to'=>$edge['to']];
                continue;
            }
            $edgeMap[$id] = $edge;
            $outgoing[$edge['from']][] = $edge;
            $incoming[$edge['to']][] = $edge;
        }

        foreach ($targetIds as $i => $target) {
            if (!is_string($target) || !isset($nodeMap[$target])) {
                $issues[] = ['code'=>'TARGET_NODE_MISSING','path'=>'targetIds.'.$i];
            }
        }

        $dependencyAdjacency = [];
        foreach ($edgeMap as $edge) {
            if (in_array($edge['relation'], ['DERIVED_FROM','DEPENDS_ON'], true)) {
                $dependencyAdjacency[$edge['from']][] = $edge['to'];
            }
        }
        $cycles = $this->findCycles(array_keys($nodeMap), $dependencyAdjacency);

        $targets = [];
        $pathBudget = $maxPaths;
        foreach ($targetIds as $target) {
            if (!isset($nodeMap[$target])) continue;
            $ancestors = $this->collectAncestors($target, $incoming);
            $paths = [];
            $truncated = false;
            $this->collectPaths($target, $incoming, [], $paths, $pathBudget, $truncated);
            $targets[$target] = [
                'node' => $nodeMap[$target],
                'upstream_node_ids' => $ancestors,
                'supporting_paths' => $paths,
                'paths_truncated' => $truncated,
                'direct_incoming_edge_ids' => array_values(array_map(
                    static fn($e) => $e['edge_id'],
                    $incoming[$target] ?? []
                )),
            ];
        }

        $unreachable = [];
        foreach ($nodeMap as $id => $node) {
            if ($node['node_type'] === 'CONCLUSION'
                && !isset($incoming[$id])) {
                $unreachable[] = $id;
            }
        }

        return [
            'schema'=>'ithink.proof-graph-analysis',
            'version'=>'1.0.0',
            'engine_version'=>self::VERSION,
            'status'=>$issues === [] ? 'ANALYZED' : 'ANALYZED_WITH_ISSUES',
            'node_count'=>count($nodeMap),
            'edge_count'=>count($edgeMap),
            'nodes'=>array_values($nodeMap),
            'edges'=>array_values($edgeMap),
            'targets'=>$targets,
            'dependency_cycles'=>$cycles,
            'unsupported_conclusions'=>$unreachable,
            'claims'=>[
                'graph_structure_analyzed'=>true,
                'logical_validity_proven'=>false,
                'causal_truth_proven'=>false,
                'source_independence_proven'=>false,
                'scientific_truth_proven'=>false,
                'automatic_winner_selected'=>false,
            ],
            'issues'=>$issues,
            'limits'=>[
                'path_limit'=>$maxPaths,
                'path_enumeration_is_bounded'=>true,
                'cycles_checked_only_for_DERIVED_FROM_and_DEPENDS_ON'=>true,
                'minimal_sufficient_support_sets_computed'=>false,
            ],
        ];
    }

    /** Return all upstream nodes reachable through incoming graph edges. */
    private function collectAncestors(string $target, array $incoming): array
    {
        $seen = [];
        $stack = [$target];
        while ($stack !== []) {
            $current = array_pop($stack);
            foreach ($incoming[$current] ?? [] as $edge) {
                $parent = $edge['from'];
                if (isset($seen[$parent])) continue;
                $seen[$parent] = true;
                $stack[] = $parent;
            }
        }
        $ids = array_keys($seen);
        sort($ids, SORT_STRING);
        return $ids;
    }

    /**
     * Enumerate backwards paths from a target to roots. Repeated nodes stop a
     * path, so cycles are represented as bounded path termination, not loops.
     */
    private function collectPaths(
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
            $paths[] = [
                'node_ids'=>array_reverse(array_merge($reversePath, [$current])),
                'termination'=>'CYCLE_ENCOUNTERED',
            ];
            $budget--;
            return;
        }
        $nextPath = array_merge($reversePath, [$current]);
        $parents = $incoming[$current] ?? [];
        if ($parents === []) {
            $paths[] = [
                'node_ids'=>array_reverse($nextPath),
                'termination'=>'ROOT_REACHED',
            ];
            $budget--;
            return;
        }
        foreach ($parents as $edge) {
            if ($budget <= 0) {
                $truncated = true;
                return;
            }
            $this->collectPaths($edge['from'], $incoming, $nextPath, $paths, $budget, $truncated);
        }
    }

    /** DFS cycle detection on directed dependency relations. */
    private function findCycles(array $nodeIds, array $adjacency): array
    {
        $state = [];
        $stack = [];
        $cycles = [];
        $cycleKeys = [];
        $visit = function (string $node) use (&$visit, &$state, &$stack, &$cycles, &$cycleKeys, $adjacency): void {
            $state[$node] = 1;
            $stack[] = $node;
            foreach ($adjacency[$node] ?? [] as $next) {
                if (($state[$next] ?? 0) === 0) {
                    $visit($next);
                } elseif (($state[$next] ?? 0) === 1) {
                    $position = array_search($next, $stack, true);
                    $cycle = array_slice($stack, $position === false ? 0 : $position);
                    $cycle[] = $next;
                    $canonical = $cycle;
                    $body = array_slice($canonical, 0, -1);
                    if ($body !== []) {
                        $rotations = [];
                        for ($i=0; $i<count($body); $i++) {
                            $rotations[] = array_merge(array_slice($body,$i),array_slice($body,0,$i));
                        }
                        usort($rotations, static fn($a,$b)=>strcmp(implode("\0",$a),implode("\0",$b)));
                        $canonical = $rotations[0];
                        $canonical[] = $canonical[0];
                    }
                    $key = implode("\0",$canonical);
                    if (!isset($cycleKeys[$key])) {
                        $cycleKeys[$key] = true;
                        $cycles[] = $canonical;
                    }
                }
            }
            array_pop($stack);
            $state[$node] = 2;
        };
        foreach ($nodeIds as $id) {
            if (($state[$id] ?? 0) === 0) $visit($id);
        }
        return $cycles;
    }
}
