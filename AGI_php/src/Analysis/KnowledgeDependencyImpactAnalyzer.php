<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * ALG-LOGIC-005 — deterministic, bounded prerequisite-to-dependent traversal.
 *
 * The analyzer never infers edges from text and never changes entity truth/status.
 * Each edge is an explicit record: source -> dependent.
 */
final class KnowledgeDependencyImpactAnalyzer
{
    public function analyze(string $rootKind, string $rootId, ?string $rootVersion, array $edges, array $limits = []): array
    {
        $rootKind = $this->required($rootKind, 'rootKind');
        $rootId = $this->required($rootId, 'rootId');
        $maxDepth = $this->limit($limits['max_depth'] ?? 32, 'max_depth', 1, 256);
        $maxNodes = $this->limit($limits['max_nodes'] ?? 1000, 'max_nodes', 1, 100000);
        $maxEdges = $this->limit($limits['max_edges'] ?? 5000, 'max_edges', 1, 500000);

        $adjacency = [];
        foreach ($edges as $edge) {
            foreach (['dependency_id','source_kind','source_id','dependent_kind','dependent_id','relation_type'] as $field) {
                if (!isset($edge[$field]) || !is_string($edge[$field]) || trim($edge[$field]) === '') {
                    throw new InvalidArgumentException('Dependency edge missing non-empty field: ' . $field);
                }
            }
            $source = $this->key($edge['source_kind'], $edge['source_id'], $edge['source_version'] ?? null);
            $adjacency[$source][] = $edge;
        }
        foreach ($adjacency as &$outgoing) {
            usort($outgoing, static fn(array $a, array $b): int =>
                [$a['dependent_kind'], $a['dependent_id'], (string)($a['dependent_version'] ?? ''), $a['relation_type'], $a['dependency_id']]
                <=> [$b['dependent_kind'], $b['dependent_id'], (string)($b['dependent_version'] ?? ''), $b['relation_type'], $b['dependency_id']]
            );
        }
        unset($outgoing);

        $root = ['kind' => $rootKind, 'id' => $rootId, 'version' => $rootVersion];
        $rootKey = $this->key($rootKind, $rootId, $rootVersion);
        $queue = [['key' => $rootKey, 'entity' => $root, 'depth' => 0, 'path' => [], 'path_keys' => [$rootKey]]];
        $visited = [$rootKey => 0];
        $items = [];
        $visitedEdges = [];
        $cycles = [];
        $truncated = [];
        $head = 0;

        while (isset($queue[$head])) {
            $current = $queue[$head++];
            if ($current['depth'] >= $maxDepth) {
                if (!empty($adjacency[$current['key']])) {
                    $truncated['MAX_DEPTH'] = true;
                }
                continue;
            }
            foreach ($adjacency[$current['key']] ?? [] as $edge) {
                if (!isset($visitedEdges[$edge['dependency_id']])) {
                    if (count($visitedEdges) >= $maxEdges) {
                        $truncated['MAX_EDGES'] = true;
                        break 2;
                    }
                    $visitedEdges[$edge['dependency_id']] = true;
                }
                $entity = [
                    'kind' => $edge['dependent_kind'],
                    'id' => $edge['dependent_id'],
                    'version' => $edge['dependent_version'] ?? null,
                ];
                $key = $this->key($entity['kind'], $entity['id'], $entity['version']);
                $depth = $current['depth'] + 1;
                $path = $current['path'];
                $path[] = [
                    'dependency_id' => $edge['dependency_id'],
                    'relation_type' => $edge['relation_type'],
                    'source' => $current['entity'],
                    'dependent' => $entity,
                ];
                if (array_key_exists($key, $visited)) {
                    if (in_array($key, $current['path_keys'], true)) {
                        $cycles[] = ['entity' => $entity, 'first_depth' => $visited[$key], 'cycle_depth' => $depth];
                    }
                    continue;
                }
                if (count($visited) >= $maxNodes) {
                    $truncated['MAX_NODES'] = true;
                    break 2;
                }
                $visited[$key] = $depth;
                $items[] = [
                    'entity' => $entity,
                    'minimum_depth' => $depth,
                    'dependency_path' => $path,
                    'review_status' => 'RECHECK_REQUIRED',
                ];
                $pathKeys = $current['path_keys'];
                $pathKeys[] = $key;
                $queue[] = ['key' => $key, 'entity' => $entity, 'depth' => $depth, 'path' => $path, 'path_keys' => $pathKeys];
            }
        }

        return [
            'analysis_contract' => 'AL-AR04-005',
            'root' => $root,
            'direction' => 'PREREQUISITE_TO_DEPENDENT',
            'items' => $items,
            'cycles' => $cycles,
            'limits' => ['max_depth' => $maxDepth, 'max_nodes' => $maxNodes, 'max_edges' => $maxEdges],
            'visited_node_count' => count($visited),
            'visited_edge_count' => count($visitedEdges),
            'completeness_status' => $truncated === [] ? 'COMPLETE' : 'INCOMPLETE',
            'truncation_reasons' => array_keys($truncated),
            'semantic_warning' => 'RECHECK_REQUIRED is a review flag, not a falsity judgment or automatic status transition.',
        ];
    }

    private function key(string $kind, string $id, ?string $version): string
    {
        return json_encode([$kind, $id, $version], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function required(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be non-empty text');
        }
        return $value;
    }

    private function limit(mixed $value, string $field, int $min, int $max): int
    {
        if (!is_int($value) || $value < $min || $value > $max) {
            throw new InvalidArgumentException($field . ' must be an integer from ' . $min . ' to ' . $max);
        }
        return $value;
    }
}
