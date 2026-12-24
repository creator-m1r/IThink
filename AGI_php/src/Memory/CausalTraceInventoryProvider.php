<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use IThink\AgiPhp\CausalWorldModel;
use IThink\AgiPhp\ExecutionTraceRecorder;
use InvalidArgumentException;
use LogicException;

/**
 * Read-only inventory of causal-world records and execution trace records.
 * Causal hypotheses and observed execution sequences remain separate collections.
 */
final class CausalTraceInventoryProvider implements DependencyInventoryDomainProvider
{
    /** @param list<ExecutionTraceRecorder> $executionTraces */
    public function __construct(
        private readonly ?CausalWorldModel $causalWorldModel,
        private readonly array $executionTraces = []
    ) {
        foreach ($executionTraces as $trace) {
            if (!$trace instanceof ExecutionTraceRecorder) {
                throw new InvalidArgumentException('CAUSAL_TRACE_RECORDER_TYPE_INVALID');
            }
        }
        if (!array_is_list($executionTraces)) {
            throw new InvalidArgumentException('CAUSAL_TRACE_COLLECTION_MUST_BE_LIST');
        }
    }

    public function domain(): string { return 'causal_trace_store'; }

    public function provide(int $sourceRevisionNo, int $limit): array
    {
        if ($sourceRevisionNo < 1 || $limit < 1 || $limit > 10000) {
            throw new InvalidArgumentException('CAUSAL_TRACE_PROVIDER_INPUT_INVALID');
        }
        $world = $this->causalWorldModel?->inventorySnapshot() ?? [];
        $allowed = [
            'entities','state_snapshots','state_variables','process_models','event_records',
            'causal_relations','constraints','observation_models','counterfactual_scenarios','forecast_records',
        ];
        foreach ($allowed as $collection) {
            if (!isset($world[$collection]) || !is_array($world[$collection]) || !array_is_list($world[$collection])) {
                if ($this->causalWorldModel !== null) {
                    throw new LogicException('CAUSAL_WORLD_MODEL_COLLECTION_INVALID:' . $collection);
                }
                $world[$collection] = [];
            }
        }
        $traceRows = [];
        foreach ($this->executionTraces as $trace) {
            $row = $trace->toArray();
            if (!is_array($row)) {
                throw new LogicException('EXECUTION_TRACE_SERIALIZATION_INVALID');
            }
            $traceRows[] = $row;
        }

        $remaining = $limit;
        $inventory = [];
        $counts = [];
        foreach ($allowed as $collection) {
            $rows = $world[$collection];
            $selected = array_slice($rows, 0, $remaining);
            $inventory[$collection] = $selected;
            $counts[$collection] = [
                'available' => count($rows),
                'enumerated' => count($selected),
            ];
            $remaining -= count($selected);
        }
        $selectedTraces = array_slice($traceRows, 0, $remaining);
        $inventory['execution_traces'] = $selectedTraces;
        $counts['execution_traces'] = [
            'available' => count($traceRows),
            'enumerated' => count($selectedTraces),
        ];
        $availableTotal = array_sum(array_column($counts, 'available'));
        $enumeratedTotal = array_sum(array_column($counts, 'enumerated'));
        $enumerationComplete = $availableTotal === $enumeratedTotal;

        $causalEvidenceClasses = [];
        foreach ($inventory['causal_relations'] as $relation) {
            $class = (string) ($relation['evidence_class'] ?? 'UNSPECIFIED');
            $causalEvidenceClasses[$class] = ($causalEvidenceClasses[$class] ?? 0) + 1;
        }
        $attributionStatuses = [];
        foreach ($inventory['event_records'] as $event) {
            $status = (string) ($event['causal_attribution_status'] ?? 'UNSPECIFIED');
            $attributionStatuses[$status] = ($attributionStatuses[$status] ?? 0) + 1;
        }
        $traceCompleteness = [];
        foreach ($selectedTraces as $trace) {
            $status = (string) ($trace['trace_completeness_status'] ?? 'UNSPECIFIED');
            $traceCompleteness[$status] = ($traceCompleteness[$status] ?? 0) + 1;
        }

        $manifest = [
            'domain' => 'causal_trace_store',
            'source_revision_no' => $sourceRevisionNo,
            'inventory' => $inventory,
            'counts' => $counts,
            'enumeration_complete' => $enumerationComplete,
            'causal_evidence_classes' => $causalEvidenceClasses,
            'event_attribution_statuses' => $attributionStatuses,
            'trace_completeness_statuses' => $traceCompleteness,
        ];
        $digest = hash('sha256', HypothesisMemoryRepository::encode($manifest));
        return [
            'domain' => 'causal_trace_store',
            'snapshot_id' => 'causal-trace-read:' . $digest,
            'source_revision_no' => $sourceRevisionNo,
            'coverage_complete' => false,
            'enumeration_complete' => $enumerationComplete,
            'evidence_ref' => 'causal-trace-manifest-sha256:' . $digest,
            'enumerated_node_count' => 0,
            'enumerated_edge_count' => 0,
            'enumerated_record_count' => $enumeratedTotal,
            'available_record_count' => $availableTotal,
            'collection_counts' => $counts,
            'causal_evidence_class_counts' => $causalEvidenceClasses,
            'event_attribution_status_counts' => $attributionStatuses,
            'trace_completeness_status_counts' => $traceCompleteness,
            'inventory' => $inventory,
            'unresolved_records' => [],
            'persistence_status' => 'INJECTED_IN_PROCESS_OBJECTS_ONLY',
            'historical_completeness' => 'NOT_ESTABLISHED',
            'snapshot_consistency' => 'single_synchronous_in_process_projection',
            'checkpoint_revision_binding' => 'coordinator_asserted_not_cross_store_atomic',
            'receipt_sha256' => $digest,
            'mutation_performed' => false,
            'causal_graph_claimed' => false,
        ];
    }
}
