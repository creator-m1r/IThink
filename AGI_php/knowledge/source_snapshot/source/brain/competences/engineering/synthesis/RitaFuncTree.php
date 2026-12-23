<?php
declare(strict_types=1);

/** Builds a typed function-flow graph from an engineering specification. */
final class RitaFuncTree
{
    public function __construct(private RitaMemory $mem) {}

    /**
     * @param array<string,mixed> $spec
     * @return array{schema:string,nodes:list<array<string,mixed>>,edges:list<array<string,mixed>>,missing:list<string>,complete:bool,roots:list<string>,terminals:list<string>}
     */
    public function build(array $spec): array
    {
        $requested = $this->requests($spec);
        $nodes = [];
        $missing = [];
        $seen = [];
        foreach ($requested as $pos => $request) {
            $item = $request['item'];
            $id = is_string($item) ? $item : (string)($item['func_id'] ?? $item['id'] ?? '');
            if ($id === '') { $missing[] = 'function:' . (string)$pos; continue; }
            $row = $this->mem->row('SELECT id, verb_act, flow_kind, in_state, out_state, title_ru, source FROM rita_eng_func WHERE id = ?', [$id]);
            if ($row === null) { $missing[] = $id; continue; }
            $nodeId = is_array($item) && isset($item['node_id']) ? (string)$item['node_id'] : 'fn:' . (string)$pos;
            if (isset($seen[$nodeId])) { $missing[] = 'duplicate:' . $nodeId; continue; }
            $seen[$nodeId] = true;
            $nodes[] = [
                'id' => $nodeId,
                'func_id' => (string)$row['id'],
                'flow_kind' => (string)$row['flow_kind'],
                'branch' => $request['branch'],
                'in_state' => (string)$row['in_state'],
                'out_state' => (string)$row['out_state'],
                'verb_act' => (string)$row['verb_act'],
                'source' => (string)$row['source'],
                'depends_on' => is_array($item) ? $this->listOf($item['depends_on'] ?? []) : [],
            ];
        }
        $edges = [];
        $lastByBranch = [];
        foreach ($nodes as $i => $to) {
            $dependencies = $to['depends_on'];
            if ($dependencies === [] && isset($lastByBranch[$to['branch']])) $dependencies = [$lastByBranch[$to['branch']]];
            foreach ($dependencies as $fromId) {
                $fromIndex = $this->nodeIndex($nodes, (string)$fromId);
                if ($fromIndex === null) {
                    $missing[] = 'dependency:' . (string)$fromId . '>' . $to['id'];
                    continue;
                }
                $from = $nodes[$fromIndex];
                $edges[] = ['from' => $from['id'], 'to' => $to['id'], 'branch' => $to['branch'],
                    'compatible' => $from['out_state'] === $to['in_state'], 'out_state' => $from['out_state'],
                    'in_state' => $to['in_state']];
            }
            $lastByBranch[$to['branch']] = $to['id'];
        }
        foreach ($edges as $edge) if (!$edge['compatible']) $missing[] = 'state:' . $edge['out_state'] . '>' . $edge['in_state'];
        if (!$this->acyclic($nodes, $edges)) $missing[] = 'cycle';
        $incoming = array_fill_keys(array_column($nodes, 'id'), 0);
        $outgoing = array_fill_keys(array_column($nodes, 'id'), 0);
        foreach ($edges as $edge) { $incoming[$edge['to']]++; $outgoing[$edge['from']]++; }
        $cleanMissing = array_values(array_unique($missing));
        return ['schema' => 'rita-func-tree/1', 'nodes' => $nodes, 'edges' => $edges,
            'missing' => $cleanMissing, 'complete' => $cleanMissing === [] && $nodes !== [],
            'roots' => array_keys(array_filter($incoming, static fn(int $n): bool => $n === 0)),
            'terminals' => array_keys(array_filter($outgoing, static fn(int $n): bool => $n === 0))];
    }

    /** @return list<array{item:mixed,branch:string}> */
    private function requests(array $spec): array
    {
        $source = $spec['flows'] ?? $spec['flow'] ?? $spec['functions'] ?? [];
        $out = [];
        foreach ((array)$source as $branchKey => $group) {
            if (is_array($group) && array_key_exists('functions', $group)) {
                $branch = (string)($group['flow_kind'] ?? $group['branch'] ?? $branchKey);
                foreach ((array)$group['functions'] as $item) $out[] = ['item' => $item, 'branch' => $branch];
                continue;
            }
            $branch = is_array($group)
                ? (string)($group['flow_kind'] ?? $group['branch'] ?? (is_string($branchKey) && !is_numeric($branchKey) ? $branchKey : 'default'))
                : (is_string($branchKey) && !is_numeric($branchKey) ? $branchKey : 'default');
            $out[] = ['item' => $group, 'branch' => $branch];
        }
        return $out;
    }

    /** @return list<string> */
    private function listOf(mixed $value): array
    {
        if (is_string($value) && $value !== '') return [$value];
        if (!is_array($value)) return [];
        return array_values(array_filter(array_map(static fn($v): string => (string)$v, $value), static fn(string $v): bool => $v !== ''));
    }

    /** @param list<array<string,mixed>> $nodes */
    private function nodeIndex(array $nodes, string $id): ?int
    {
        foreach ($nodes as $i => $node) if ($node['id'] === $id) return $i;
        return null;
    }

    /** @param list<array<string,mixed>> $nodes @param list<array<string,mixed>> $edges */
    private function acyclic(array $nodes, array $edges): bool
    {
        $state = array_fill_keys(array_column($nodes, 'id'), 0);
        $next = [];
        foreach ($edges as $edge) $next[$edge['from']][] = $edge['to'];
        $visit = function (string $id) use (&$visit, &$state, $next): bool {
            if ($state[$id] === 1) return false;
            if ($state[$id] === 2) return true;
            $state[$id] = 1;
            foreach ($next[$id] ?? [] as $to) if (!$visit($to)) return false;
            $state[$id] = 2;
            return true;
        };
        foreach (array_keys($state) as $id) if (!$visit($id)) return false;
        return true;
    }
}
