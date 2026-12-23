<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-272-76 — bounded transitive traversal across exact DID revisions.
 *
 * The input dependency index must have been built from canonical-hash-verified
 * manifests by ExactDependencyIndex. This class never substitutes a newer
 * revision, reads owner data, persists records, or evaluates scientific truth.
 */
final class InterDossierImpactTraversal
{
    private const MAX_NODES = 100000;
    private const MAX_EDGES = 250000;
    private const MAX_PATHS = 100000;

    /**
     * @param list<array{object_ref:array<string,mixed>,content_hash?:string|null}> $seedDossiers
     * @param array<string,list<array<string,mixed>>> $dependencyIndex
     * @return array<string,mixed>
     */
    public function traverse(
        array $seedDossiers,
        array $dependencyIndex,
        int $maxDepth = 64,
        int $maxNodes = 20000,
        int $maxEdges = 50000,
        int $maxPaths = 20000
    ): array {
        if (!array_is_list($seedDossiers)) {
            throw new InvalidArgumentException('AL27276_SEEDS_MUST_BE_LIST');
        }
        foreach ([
            'depth'=>[$maxDepth,1,256],
            'nodes'=>[$maxNodes,1,self::MAX_NODES],
            'edges'=>[$maxEdges,1,self::MAX_EDGES],
            'paths'=>[$maxPaths,1,self::MAX_PATHS],
        ] as $name=>$budget) {
            [$value,$min,$max] = $budget;
            if ($value < $min || $value > $max) {
                throw new InvalidArgumentException('AL27276_TRAVERSAL_BUDGET_INVALID:' . $name);
            }
        }

        $diagnostics = [];
        $queue = [];
        $knownNodes = [];
        $seedKeys = [];
        foreach ($seedDossiers as $position=>$seed) {
            if (!is_array($seed) || !is_array($seed['object_ref'] ?? null)) {
                throw new InvalidArgumentException('AL27276_SEED_OBJECT_REF_INVALID:' . $position);
            }
            $ref = $seed['object_ref'];
            $this->assertDossierRef($ref, 'AL27276_SEED_DOSSIER_REF_INVALID:' . $position);
            $key = ExactDependencyIndex::objectRefKey($ref);
            $hash = $seed['content_hash'] ?? null;
            if ($hash !== null && (!is_string($hash) || preg_match('/\A[a-f0-9]{64}\z/', $hash) !== 1)) {
                throw new InvalidArgumentException('AL27276_SEED_CONTENT_HASH_INVALID:' . $position);
            }
            if (isset($seedKeys[$key])) {
                $existingHash=$knownNodes[$key]['content_hash'];
                if ($existingHash!==$hash) {
                    $diagnostics[]=['code'=>'SEED_DOSSIER_CONTENT_HASH_CONFLICT','object_ref_key'=>$key];
                }
                continue;
            }
            $seedKeys[$key] = true;
            $knownNodes[$key] = ['object_ref'=>$ref,'content_hash'=>$hash,'depth'=>0,'seed'=>true];
            $queue[] = ['key'=>$key,'depth'=>0];
        }

        $expanded = [];
        $edges = [];
        $truncated = false;
        $cursor = 0;
        $edgeCount = 0;
        $pathCount = 0;

        while ($cursor < count($queue)) {
            $item = $queue[$cursor++];
            $sourceKey = $item['key'];
            $depth = $item['depth'];
            if (isset($expanded[$sourceKey])) continue;
            $expanded[$sourceKey] = true;
            $sourceRef = $knownNodes[$sourceKey]['object_ref'];
            $matches = ExactDependencyIndex::objectRefKey($sourceRef);
            $outgoingBindings = $dependencyIndex[$matches] ?? [];
            if ($depth >= $maxDepth) {
                if ($outgoingBindings !== []) {
                    $diagnostics[] = ['code'=>'MAX_DEPTH_REACHED','object_ref_key'=>$sourceKey];
                    $truncated = true;
                }
                continue;
            }

            foreach ($outgoingBindings as $binding) {
                if (!is_array($binding) || !is_array($binding['dossier_ref'] ?? null)) {
                    $diagnostics[] = ['code'=>'DEPENDENCY_INDEX_ENTRY_INVALID','source_object_ref_key'=>$sourceKey];
                    $truncated = true;
                    continue;
                }
                $targetRef = $binding['dossier_ref'];
                $this->assertDossierRef($targetRef, 'AL27276_INDEX_DOSSIER_REF_INVALID');
                $targetKey = ExactDependencyIndex::objectRefKey($targetRef);
                $manifestDossierHash = $binding['dossier_content_hash'] ?? null;
                if ($manifestDossierHash !== null
                    && (!is_string($manifestDossierHash) || preg_match('/\A[a-f0-9]{64}\z/', $manifestDossierHash) !== 1)) {
                    $diagnostics[] = ['code'=>'DOSSIER_CONTENT_HASH_FORMAT_INVALID','object_ref_key'=>$targetKey];
                    $truncated = true;
                    continue;
                }
                if (isset($knownNodes[$targetKey]) && $knownNodes[$targetKey]['content_hash'] !== null
                    && $manifestDossierHash !== null
                    && !hash_equals($knownNodes[$targetKey]['content_hash'], $manifestDossierHash)) {
                    $diagnostics[] = ['code'=>'DOSSIER_CONTENT_HASH_CONFLICT','object_ref_key'=>$targetKey];
                    $truncated = true;
                    continue;
                }
                if (!isset($knownNodes[$targetKey])) {
                    if (count($knownNodes) >= $maxNodes) {
                        $diagnostics[] = ['code'=>'MAX_NODE_BUDGET_REACHED'];
                        $truncated = true;
                        break 2;
                    }
                    $knownNodes[$targetKey] = [
                        'object_ref'=>$targetRef,
                        'content_hash'=>$binding['dossier_content_hash'] ?? null,
                        'depth'=>$depth+1,
                        'seed'=>false,
                    ];
                }

                $bindingCanonical = is_array($binding['binding'] ?? null)
                    ? \IThink\AgiPhp\Memory\MemoryRepository::encodeCanonical($binding['binding'])
                    : '';
                $edgeIdentity = hash('sha256', $sourceKey . "\0" . $targetKey . "\0"
                    . ($binding['manifest_record_id'] ?? '') . "\0"
                    . ($binding['manifest_revision'] ?? '') . "\0"
                    . $bindingCanonical);
                if (!isset($edges[$edgeIdentity])) {
                    if ($edgeCount >= $maxEdges) {
                        $diagnostics[] = ['code'=>'MAX_EDGE_BUDGET_REACHED'];
                        $truncated = true;
                        break 2;
                    }
                    $edges[$edgeIdentity] = [
                        'edge_id'=>$edgeIdentity,
                        'from_object_ref'=>$sourceRef,
                        'to_object_ref'=>$targetRef,
                        'manifest_record_id'=>$binding['manifest_record_id'] ?? null,
                        'manifest_revision'=>$binding['manifest_revision'] ?? null,
                        'manifest_content_hash'=>$binding['manifest_content_hash'] ?? null,
                        'binding_node_id'=>$binding['binding']['node_id'] ?? null,
                        'binding_input_id'=>$binding['binding']['input_id'] ?? null,
                        'binding_request_id'=>$binding['binding']['request_id'] ?? null,
                    ];
                    $edgeCount++;
                }

                if (!isset($expanded[$targetKey])) {
                    $queue[] = ['key'=>$targetKey,'depth'=>$depth+1];
                }
            }
        }

        // Enumerate all simple seed-to-dependent paths after graph discovery.
        // Node-simple paths prevent cycles from generating infinite path families.
        $adjacencyByKey = [];
        foreach ($edges as $edgeId=>$edge) {
            $fromKey = ExactDependencyIndex::objectRefKey($edge['from_object_ref']);
            $toKey = ExactDependencyIndex::objectRefKey($edge['to_object_ref']);
            $adjacencyByKey[$fromKey][] = ['edge_id'=>$edgeId,'to_key'=>$toKey];
        }
        foreach ($adjacencyByKey as &$outgoing) {
            usort($outgoing, static fn(array $a,array $b): int => [$a['to_key'],$a['edge_id']] <=> [$b['to_key'],$b['edge_id']]);
        }
        unset($outgoing);
        $paths = [];
        $pathSeen = [];
        $pathCount = 0;
        foreach (array_keys($seedKeys) as $seedKey) {
            $stack = [[
                'node_key'=>$seedKey,
                'node_path'=>[$seedKey=>true],
                'edge_path'=>[],
            ]];
            while ($stack !== []) {
                $state = array_pop($stack);
                foreach (array_reverse($adjacencyByKey[$state['node_key']] ?? []) as $next) {
                    if (isset($state['node_path'][$next['to_key']])) continue;
                    $edgePath = $state['edge_path'];
                    $edgePath[] = $next['edge_id'];
                    $pathIdentity = hash('sha256', $seedKey . "\0" . implode("\0", $edgePath));
                    if (!isset($pathSeen[$pathIdentity])) {
                        if ($pathCount >= $maxPaths) {
                            $diagnostics[] = ['code'=>'MAX_PATH_BUDGET_REACHED'];
                            $truncated = true;
                            break 2;
                        }
                        $pathSeen[$pathIdentity] = true;
                        $paths[] = [
                            'seed_object_ref'=>$knownNodes[$seedKey]['object_ref'],
                            'dependent_object_ref'=>$knownNodes[$next['to_key']]['object_ref'],
                            'edge_ids'=>$edgePath,
                        ];
                        $pathCount++;
                    }
                    $nodePath = $state['node_path'];
                    $nodePath[$next['to_key']] = true;
                    $stack[] = [
                        'node_key'=>$next['to_key'],
                        'node_path'=>$nodePath,
                        'edge_path'=>$edgePath,
                    ];
                }
            }
        }

        $edgeList = array_values($edges);
        usort($edgeList, static function(array $a,array $b): int {
            return [
                ExactDependencyIndex::objectRefKey($a['from_object_ref']),
                ExactDependencyIndex::objectRefKey($a['to_object_ref']),
                $a['manifest_record_id'] ?? '',
                $a['manifest_revision'] ?? 0,
                $a['binding_node_id'] ?? '',
            ] <=> [
                ExactDependencyIndex::objectRefKey($b['from_object_ref']),
                ExactDependencyIndex::objectRefKey($b['to_object_ref']),
                $b['manifest_record_id'] ?? '',
                $b['manifest_revision'] ?? 0,
                $b['binding_node_id'] ?? '',
            ];
        });
        usort($paths, static fn(array $a,array $b): int => [$a['edge_ids'],$a['seed_object_ref'],$a['dependent_object_ref']] <=> [$b['edge_ids'],$b['seed_object_ref'],$b['dependent_object_ref']]);
        $cycleReport = $this->cycleReport($knownNodes, $edgeList);
        if ($cycleReport['cyclic_object_ref_keys'] !== []) {
            $diagnostics[] = ['code'=>'INTER_DOSSIER_CYCLE_DETECTED'];
        }
        usort($diagnostics, static fn(array $a,array $b): int => $a <=> $b);

        $nodeList = array_values($knownNodes);
        usort($nodeList, static fn(array $a,array $b): int => ExactDependencyIndex::objectRefKey($a['object_ref']) <=> ExactDependencyIndex::objectRefKey($b['object_ref']));
        return [
            'status'=>$truncated ? 'TRAVERSAL_INCOMPLETE' : ($diagnostics === [] ? 'TRAVERSAL_COMPLETE' : 'TRAVERSAL_WITH_GRAPH_FINDINGS'),
            'seed_count'=>count($seedKeys),
            'nodes'=>$nodeList,
            'edges'=>$edgeList,
            'paths'=>$paths,
            'cycle_report'=>$cycleReport,
            'counts'=>[
                'nodes'=>count($nodeList),
                'edges'=>count($edgeList),
                'paths'=>count($paths),
                'expanded_nodes'=>count($expanded),
            ],
            'diagnostics'=>$diagnostics,
            'scientific_validation'=>'NOT_PERFORMED',
            'claim_truth_changed'=>false,
            'revision_substitution'=>'FORBIDDEN',
        ];
    }

    /** @param array<string,mixed> $ref */
    private function assertDossierRef(array $ref, string $code): void
    {
        if (count($ref)!==4
            || array_diff(array_keys($ref),['owner_id','object_type','stable_id','revision_id'])!==[]
            || array_diff(['owner_id','object_type','stable_id','revision_id'],array_keys($ref))!==[]
            || !is_string($ref['owner_id']??null) || trim($ref['owner_id'])===''
            || !is_string($ref['object_type']??null) || $ref['object_type']!=='derived_insight_dossier'
            || !is_string($ref['stable_id']??null) || trim($ref['stable_id'])===''
            || !is_int($ref['revision_id']??null) || $ref['revision_id']<1) {
            throw new InvalidArgumentException($code);
        }
    }

    /** @param array<string,array<string,mixed>> $nodes @param list<array<string,mixed>> $edges */
    private function cycleReport(array $nodes, array $edges): array
    {
        $adjacency=[]; $reverse=[];
        foreach($edges as $edge){
            $from=ExactDependencyIndex::objectRefKey($edge['from_object_ref']);
            $to=ExactDependencyIndex::objectRefKey($edge['to_object_ref']);
            $adjacency[$from][$to]=true; $reverse[$to][$from]=true;
        }
        foreach($adjacency as &$targets) ksort($targets,SORT_STRING); unset($targets);
        foreach($reverse as &$sources) ksort($sources,SORT_STRING); unset($sources);
        $all=array_keys($nodes); sort($all,SORT_STRING);
        $visited=[]; $finish=[];
        foreach($all as $root){
            if(isset($visited[$root])) continue;
            $visited[$root]=true; $stack=[[$root,array_keys($adjacency[$root]??[]),0]];
            while($stack!==[]){
                $last=count($stack)-1; [$node,$targets,$offset]=$stack[$last];
                if($offset<count($targets)){
                    $next=$targets[$offset]; $stack[$last][2]++;
                    if(!isset($visited[$next])){$visited[$next]=true;$stack[]=[$next,array_keys($adjacency[$next]??[]),0];}
                }else{$finish[]=$node;array_pop($stack);}
            }
        }
        $assigned=[];$cyclic=[];
        for($i=count($finish)-1;$i>=0;$i--){
            $root=$finish[$i];if(isset($assigned[$root]))continue;
            $component=[];$stack=[$root];$assigned[$root]=true;
            while($stack!==[]){
                $node=array_pop($stack);$component[]=$node;
                foreach(array_keys($reverse[$node]??[]) as $prev)if(!isset($assigned[$prev])){$assigned[$prev]=true;$stack[]=$prev;}
            }
            if(count($component)>1||isset($adjacency[$root][$root]))foreach($component as $node)$cyclic[$node]=true;
        }
        $ids=array_keys($cyclic);sort($ids,SORT_STRING);
        return ['is_acyclic'=>$ids===[],'cyclic_object_ref_keys'=>$ids];
    }
}
