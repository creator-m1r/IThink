<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-272-76 — deterministic propagation of source impact through DID derivations.
 *
 * This component analyzes graph reachability only. It does not evaluate whether
 * a conclusion is true, false, invalid, or scientifically unsupported.
 */
final class DerivationImpactAnalyzer
{
    /**
     * @param list<array<string,mixed>> $nodes
     * @param list<array<string,mixed>> $derivationSteps
     * @param list<string> $affectedInputNodeIds
     * @return array<string,mixed>
     */
    public function analyze(
        array $nodes,
        array $derivationSteps,
        array $affectedInputNodeIds,
        int $maxNodeVisits = 20000,
        int $maxStepVisits = 20000
    ): array {
        if (!array_is_list($nodes) || !array_is_list($derivationSteps) || !array_is_list($affectedInputNodeIds)) {
            throw new InvalidArgumentException('AL27276_DERIVATION_INPUTS_MUST_BE_LISTS');
        }
        if ($maxNodeVisits < 1 || $maxNodeVisits > 100000 || $maxStepVisits < 1 || $maxStepVisits > 100000) {
            throw new InvalidArgumentException('AL27276_DERIVATION_BUDGET_INVALID');
        }
        if (count($nodes) > $maxNodeVisits || count($derivationSteps) > $maxStepVisits) {
            return [
                'status'=>'ANALYSIS_INCOMPLETE',
                'affected_input_node_ids'=>[],
                'affected_node_ids'=>[],
                'affected_steps'=>[],
                'paths'=>[],
                'cycle_report'=>['is_acyclic'=>null,'component_count'=>0,'cyclic_node_ids'=>[]],
                'counts'=>[
                    'nodes'=>count($nodes),
                    'valid_derivation_steps'=>0,
                    'affected_nodes'=>0,
                    'affected_steps'=>0,
                    'node_visits'=>0,
                    'step_visits'=>0,
                ],
                'diagnostics'=>[['code'=>'GRAPH_INPUT_COLLECTION_BUDGET_EXCEEDED']],
                'scientific_validation'=>'NOT_PERFORMED',
                'claim_truth_changed'=>false,
            ];
        }

        $diagnostics = [];
        $nodeIds = [];
        foreach ($nodes as $position => $node) {
            if (!is_array($node) || !is_string($node['node_id'] ?? null) || trim($node['node_id']) === '') {
                $diagnostics[] = ['code'=>'NODE_RECORD_INVALID','position'=>(string)$position];
                continue;
            }
            $id = $node['node_id'];
            if (isset($nodeIds[$id])) {
                $diagnostics[] = ['code'=>'DUPLICATE_NODE_ID','node_id'=>$id];
                continue;
            }
            $nodeIds[$id] = true;
        }

        $steps = [];
        $consumers = [];
        foreach ($derivationSteps as $position => $step) {
            if (!is_array($step)
                || !is_string($step['step_id'] ?? null) || trim($step['step_id']) === ''
                || !is_array($step['premise_node_ids'] ?? null) || !array_is_list($step['premise_node_ids'])
                || $step['premise_node_ids'] === []
                || !is_string($step['output_node_id'] ?? null) || trim($step['output_node_id']) === '') {
                $diagnostics[] = ['code'=>'DERIVATION_STEP_INVALID','position'=>(string)$position];
                continue;
            }
            $id = $step['step_id'];
            if (isset($steps[$id])) {
                $diagnostics[] = ['code'=>'DUPLICATE_DERIVATION_STEP_ID','step_id'=>$id];
                continue;
            }
            $premises = [];
            $invalid = false;
            foreach ($step['premise_node_ids'] as $premise) {
                if (!is_string($premise) || !isset($nodeIds[$premise])) {
                    $diagnostics[] = ['code'=>'DERIVATION_PREMISE_UNKNOWN','step_id'=>$id];
                    $invalid = true;
                    continue;
                }
                $premises[$premise] = true;
            }
            $output = $step['output_node_id'];
            if (!isset($nodeIds[$output])) {
                $diagnostics[] = ['code'=>'DERIVATION_OUTPUT_UNKNOWN','step_id'=>$id];
                $invalid = true;
            }
            if ($invalid) continue;
            $premiseIds = array_keys($premises);
            sort($premiseIds, SORT_STRING);
            $steps[$id] = ['step_id'=>$id,'premise_node_ids'=>$premiseIds,'output_node_id'=>$output];
            foreach ($premiseIds as $premiseId) $consumers[$premiseId][] = $id;
        }

        foreach ($consumers as &$stepIds) sort($stepIds, SORT_STRING);
        unset($stepIds);
        ksort($steps, SORT_STRING);

        $originsByNode = [];
        $queue = [];
        $uniqueInputs = [];
        foreach ($affectedInputNodeIds as $inputId) {
            if (!is_string($inputId) || !isset($nodeIds[$inputId])) {
                $diagnostics[] = ['code'=>'AFFECTED_INPUT_NODE_UNKNOWN','node_id'=>is_string($inputId)?$inputId:'<non-string>'];
                continue;
            }
            $uniqueInputs[$inputId] = true;
        }
        $inputIds = array_keys($uniqueInputs);
        sort($inputIds, SORT_STRING);
        foreach ($inputIds as $inputId) {
            $originsByNode[$inputId][$inputId] = true;
            $queue[] = [$inputId, $inputId];
        }

        $propagatedPairs = [];
        $affectedSteps = [];
        $affectedStepOrigins = [];
        $affectedStepPremises = [];
        $nodeVisits = 0;
        $stepVisits = 0;
        $truncated = false;
        $cursor = 0;

        while ($cursor < count($queue)) {
            [$nodeId, $originId] = $queue[$cursor++];
            $nodeVisits++;
            if ($nodeVisits > $maxNodeVisits) {
                $truncated = true;
                $diagnostics[] = ['code'=>'NODE_VISIT_BUDGET_EXCEEDED'];
                break;
            }
            foreach ($consumers[$nodeId] ?? [] as $stepId) {
                $affectedStepPremises[$stepId][$originId][$nodeId] = true;
                $pairKey = $stepId . "\0" . $originId;
                if (isset($propagatedPairs[$pairKey])) continue;
                $stepVisits++;
                if ($stepVisits > $maxStepVisits) {
                    $truncated = true;
                    $diagnostics[] = ['code'=>'STEP_VISIT_BUDGET_EXCEEDED'];
                    break 2;
                }
                $propagatedPairs[$pairKey] = true;
                $step = $steps[$stepId];
                $outputId = $step['output_node_id'];
                $affectedSteps[$stepId] = $step;
                $affectedStepOrigins[$stepId][$originId] = true;
                if (!isset($originsByNode[$outputId][$originId])) {
                    $originsByNode[$outputId][$originId] = true;
                    $queue[] = [$outputId, $originId];
                }
            }
        }

        $affectedNodeIds = array_keys($originsByNode);
        sort($affectedNodeIds, SORT_STRING);
        ksort($affectedSteps, SORT_STRING);
        $stepResults = [];
        foreach ($affectedSteps as $stepId => $step) {
            $origins = array_keys($affectedStepOrigins[$stepId]);
            sort($origins, SORT_STRING);
            $stepResults[] = $step + ['affected_by_input_node_ids'=>$origins];
        }

        $pathResults = [];
        ksort($affectedStepPremises, SORT_STRING);
        foreach ($affectedStepPremises as $stepId => $originGroups) {
            ksort($originGroups, SORT_STRING);
            foreach ($originGroups as $originId => $premiseSet) {
                $premiseIds = array_keys($premiseSet);
                sort($premiseIds, SORT_STRING);
                $pathResults[] = [
                    'input_node_id'=>$originId,
                    'step_id'=>$stepId,
                    'affected_premise_node_ids'=>$premiseIds,
                    'output_node_id'=>$steps[$stepId]['output_node_id'],
                ];
            }
        }
        usort($pathResults, static fn(array $a,array $b): int => [$a['input_node_id'],$a['step_id']] <=> [$b['input_node_id'],$b['step_id']]);

        $cycleReport = $this->cycleReport($nodeIds, $steps);
        if ($cycleReport['cyclic_node_ids'] !== []) {
            $diagnostics[] = ['code'=>'DERIVATION_CYCLE_DETECTED'];
        }
        usort($diagnostics, static fn(array $a,array $b): int => $a <=> $b);

        return [
            'status' => $truncated ? 'ANALYSIS_INCOMPLETE' : ($diagnostics === [] ? 'ANALYSIS_COMPLETE' : 'ANALYSIS_WITH_GRAPH_FINDINGS'),
            'affected_input_node_ids' => $inputIds,
            'affected_node_ids' => $affectedNodeIds,
            'affected_steps' => $stepResults,
            'paths' => $pathResults,
            'cycle_report' => $cycleReport,
            'counts' => [
                'nodes' => count($nodeIds),
                'valid_derivation_steps' => count($steps),
                'affected_nodes' => count($affectedNodeIds),
                'affected_steps' => count($stepResults),
                'node_visits' => min($nodeVisits, $maxNodeVisits),
                'step_visits' => min($stepVisits, $maxStepVisits),
            ],
            'diagnostics' => $diagnostics,
            'scientific_validation' => 'NOT_PERFORMED',
            'claim_truth_changed' => false,
        ];
    }

    /** @param array<string,bool> $nodeIds @param array<string,array<string,mixed>> $steps */
    private function cycleReport(array $nodeIds, array $steps): array
    {
        $adjacency = [];
        $reverse = [];
        foreach ($steps as $step) {
            foreach ($step['premise_node_ids'] as $source) {
                $target = $step['output_node_id'];
                $adjacency[$source][$target] = true;
                $reverse[$target][$source] = true;
            }
        }
        foreach ($adjacency as &$targets) ksort($targets, SORT_STRING);
        unset($targets);
        foreach ($reverse as &$sources) ksort($sources, SORT_STRING);
        unset($sources);

        // Iterative Kosaraju traversal: exact strongly connected components without recursion.
        $visited = [];
        $finishOrder = [];
        $allNodeIds = array_keys($nodeIds);
        sort($allNodeIds, SORT_STRING);
        foreach ($allNodeIds as $start) {
            if (isset($visited[$start])) continue;
            $visited[$start] = true;
            $stack = [[$start, array_keys($adjacency[$start] ?? []), 0]];
            while ($stack !== []) {
                $last = count($stack) - 1;
                [$nodeId, $targets, $offset] = $stack[$last];
                if ($offset < count($targets)) {
                    $target = $targets[$offset];
                    $stack[$last][2]++;
                    if (!isset($visited[$target])) {
                        $visited[$target] = true;
                        $stack[] = [$target, array_keys($adjacency[$target] ?? []), 0];
                    }
                } else {
                    $finishOrder[] = $nodeId;
                    array_pop($stack);
                }
            }
        }

        $assigned = [];
        $cyclic = [];
        $componentCount = 0;
        for ($i = count($finishOrder) - 1; $i >= 0; $i--) {
            $root = $finishOrder[$i];
            if (isset($assigned[$root])) continue;
            $componentCount++;
            $component = [];
            $stack = [$root];
            $assigned[$root] = true;
            while ($stack !== []) {
                $nodeId = array_pop($stack);
                $component[] = $nodeId;
                foreach (array_keys($reverse[$nodeId] ?? []) as $source) {
                    if (!isset($assigned[$source])) {
                        $assigned[$source] = true;
                        $stack[] = $source;
                    }
                }
            }
            if (count($component) > 1 || isset($adjacency[$root][$root])) {
                foreach ($component as $nodeId) $cyclic[$nodeId] = true;
            }
        }
        $cyclicIds = array_keys($cyclic);
        sort($cyclicIds, SORT_STRING);
        return [
            'is_acyclic'=>$cyclicIds===[],
            'component_count'=>$componentCount,
            'cyclic_node_ids'=>$cyclicIds,
        ];
    }
}
