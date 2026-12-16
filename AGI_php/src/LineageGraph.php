<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-195-A41 — deterministic dependency-lineage graph.
 *
 * Edge direction is upstream -> downstream. An ancestor of a target is any
 * node reachable by walking incoming edges from that target. Missing lineage
 * is represented as incomplete/unknown, never as independence.
 */
final class LineageGraph
{
    /** @var array<string,array<string,mixed>> */
    private array $nodes = [];
    /** @var array<string,array<int,array<string,mixed>>> */
    private array $incoming = [];
    /** @var array<string,array<int,array<string,mixed>>> */
    private array $outgoing = [];
    /** @var array<string,true> */
    private array $edgeKeys = [];

    /**
     * @param array<int,array<string,mixed>> $nodes Each node requires id and kind.
     * @param array<int,array<string,mixed>> $edges Each edge requires from and to.
     */
    public function __construct(array $nodes, array $edges)
    {
        foreach ($nodes as $node) {
            $id = (string) ($node['id'] ?? '');
            $kind = (string) ($node['kind'] ?? '');
            if ($id === '' || $kind === '') {
                throw new \InvalidArgumentException('A41_LINEAGE_NODE_ID_OR_KIND_MISSING');
            }
            if (isset($this->nodes[$id])) {
                throw new \InvalidArgumentException('A41_LINEAGE_DUPLICATE_NODE:' . $id);
            }
            $node['lineageComplete'] = (bool) ($node['lineageComplete'] ?? true);
            $this->nodes[$id] = $node;
            $this->incoming[$id] = [];
            $this->outgoing[$id] = [];
        }

        foreach ($edges as $edge) {
            $from = (string) ($edge['from'] ?? '');
            $to = (string) ($edge['to'] ?? '');
            $type = (string) ($edge['type'] ?? 'DERIVED_FROM');
            if ($from === '' || $to === '' || !isset($this->nodes[$from]) || !isset($this->nodes[$to])) {
                throw new \InvalidArgumentException('A41_LINEAGE_EDGE_ENDPOINT_UNKNOWN');
            }
            if ($from === $to) {
                throw new \InvalidArgumentException('A41_LINEAGE_SELF_LOOP:' . $from);
            }
            $key = $from . "\0" . $to . "\0" . $type;
            if (isset($this->edgeKeys[$key])) {
                throw new \InvalidArgumentException('A41_LINEAGE_DUPLICATE_EDGE');
            }
            $this->edgeKeys[$key] = true;
            $normalized = ['from' => $from, 'to' => $to, 'type' => $type];
            $this->outgoing[$from][] = $normalized;
            $this->incoming[$to][] = $normalized;
        }

        $this->assertAcyclic();
    }

    /** Reject cycles before any ancestry result can be emitted. */
    private function assertAcyclic(): void
    {
        $indegree = [];
        foreach ($this->nodes as $id => $_node) {
            $indegree[$id] = count($this->incoming[$id]);
        }
        $queue = [];
        foreach ($indegree as $id => $degree) {
            if ($degree === 0) {
                $queue[] = $id;
            }
        }
        $visited = 0;
        for ($head = 0; $head < count($queue); $head++) {
            $id = $queue[$head];
            $visited++;
            foreach ($this->outgoing[$id] as $edge) {
                $next = $edge['to'];
                $indegree[$next]--;
                if ($indegree[$next] === 0) {
                    $queue[] = $next;
                }
            }
        }
        if ($visited !== count($this->nodes)) {
            throw new \InvalidArgumentException('A41_LINEAGE_CYCLE_DETECTED');
        }
    }

    /** @return array<string,mixed> */
    public function ancestorReport(string $targetId): array
    {
        if (!isset($this->nodes[$targetId])) {
            return [
                'target' => $targetId,
                'status' => 'TARGET_NOT_FOUND',
                'ancestors' => [],
                'roots' => [],
                'complete' => false,
            ];
        }

        $seen = [$targetId => true];
        $queue = [$targetId];
        $ancestors = [];
        $roots = [];
        $complete = $this->nodes[$targetId]['lineageComplete'];

        for ($head = 0; $head < count($queue); $head++) {
            $current = $queue[$head];
            foreach ($this->incoming[$current] as $edge) {
                $parent = $edge['from'];
                if (isset($seen[$parent])) {
                    continue;
                }
                $seen[$parent] = true;
                $queue[] = $parent;
                $ancestors[] = $parent;
                if (!$this->nodes[$parent]['lineageComplete']) {
                    $complete = false;
                }
                if ($this->incoming[$parent] === []) {
                    $roots[] = $parent;
                }
            }
        }

        sort($ancestors, SORT_STRING);
        sort($roots, SORT_STRING);
        return [
            'target' => $targetId,
            'status' => $complete ? 'LINEAGE_COMPLETE' : 'LINEAGE_INCOMPLETE',
            'ancestors' => $ancestors,
            'roots' => $roots,
            'complete' => $complete,
        ];
    }

    /** Return the exact common recorded ancestors of two targets. */
    public function commonAncestors(string $leftId, string $rightId): array
    {
        $left = $this->ancestorReport($leftId);
        $right = $this->ancestorReport($rightId);
        $common = array_values(array_intersect($left['ancestors'], $right['ancestors']));
        sort($common, SORT_STRING);
        return $common;
    }

    /**
     * No shared recorded ancestor is deliberately NOT called independence.
     * Independence requires additional source-specific evidence outside graph
     * reachability alone.
     */
    public function compareTargets(string $leftId, string $rightId): array
    {
        $left = $this->ancestorReport($leftId);
        $right = $this->ancestorReport($rightId);
        if ($left['status'] === 'TARGET_NOT_FOUND' || $right['status'] === 'TARGET_NOT_FOUND') {
            $status = 'TARGET_NOT_FOUND';
        } else {
            $common = array_values(array_intersect($left['ancestors'], $right['ancestors']));
            sort($common, SORT_STRING);
            if ($common !== []) {
                $status = 'SHARED_DEPENDENCY_FOUND';
            } elseif (!$left['complete'] || !$right['complete']) {
                $status = 'UNKNOWN_LINEAGE';
            } else {
                $status = 'NO_SHARED_RECORDED_ANCESTOR_NOT_PROOF_OF_INDEPENDENCE';
            }
        }
        $common = ($left['status'] !== 'TARGET_NOT_FOUND' && $right['status'] !== 'TARGET_NOT_FOUND')
            ? $this->commonAncestors($leftId, $rightId)
            : [];
        return [
            'left' => $leftId,
            'right' => $rightId,
            'status' => $status,
            'commonAncestors' => $common,
            'leftLineageStatus' => $left['status'],
            'rightLineageStatus' => $right['status'],
        ];
    }

    /**
     * Connected components over known shared ancestors. Unknown pairs are
     * reported separately and are never silently treated as independent.
     *
     * @param string[] $targetIds
     */
    public function dependencyComponents(array $targetIds): array
    {
        $ids = array_values(array_unique($targetIds));
        foreach ($ids as $id) {
            if (!isset($this->nodes[$id])) {
                return ['status' => 'TARGET_NOT_FOUND', 'components' => [], 'unknownPairs' => [], 'missingTarget' => $id];
            }
        }
        $parent = [];
        foreach ($ids as $id) {
            $parent[$id] = $id;
        }
        $find = static function (string $x) use (&$parent, &$find): string {
            if ($parent[$x] !== $x) {
                $parent[$x] = $find($parent[$x]);
            }
            return $parent[$x];
        };
        $unknownPairs = [];
        $sharedPairs = [];
        for ($i = 0; $i < count($ids); $i++) {
            for ($j = $i + 1; $j < count($ids); $j++) {
                $assessment = $this->compareTargets($ids[$i], $ids[$j]);
                if ($assessment['status'] === 'SHARED_DEPENDENCY_FOUND') {
                    $a = $find($ids[$i]);
                    $b = $find($ids[$j]);
                    if ($a !== $b) {
                        $parent[$b] = $a;
                    }
                    $sharedPairs[] = $assessment;
                } elseif ($assessment['status'] === 'UNKNOWN_LINEAGE') {
                    $unknownPairs[] = $assessment;
                }
            }
        }
        $groups = [];
        foreach ($ids as $id) {
            $root = $find($id);
            $groups[$root][] = $id;
        }
        $components = array_values($groups);
        foreach ($components as &$component) {
            sort($component, SORT_STRING);
        }
        unset($component);
        usort($components, static fn (array $a, array $b): int => strcmp($a[0], $b[0]));
        return [
            'status' => $unknownPairs === [] ? 'KNOWN_DEPENDENCIES_PARTITIONED' : 'PARTITION_WITH_UNKNOWN_PAIRS',
            'components' => $components,
            'sharedPairs' => $sharedPairs,
            'unknownPairs' => $unknownPairs,
        ];
    }

    /** Deterministic fingerprint of the known ancestry and node versions. */
    public function fingerprint(string $targetId): ?string
    {
        $report = $this->ancestorReport($targetId);
        if ($report['status'] === 'TARGET_NOT_FOUND') {
            return null;
        }
        $ids = array_merge([$targetId], $report['ancestors']);
        sort($ids, SORT_STRING);
        $records = [];
        foreach ($ids as $id) {
            $node = $this->nodes[$id];
            $records[] = [
                'id' => $id,
                'kind' => $node['kind'],
                'version' => $node['version'] ?? null,
                'lineageComplete' => $node['lineageComplete'],
            ];
        }
        return hash('sha256', json_encode($records, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }
}
