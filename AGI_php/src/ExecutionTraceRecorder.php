<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-139 — ExecutionTraceRecorder record (§5.6).
 * Ordered execution events, state transitions, branch decisions, tool calls,
 * resource samples, timeout/cancellation, postcondition evaluation, verification records.
 * Trace completeness status explicit: incomplete trace ≠ false verdict (§12 invariant 19).
 */
final class ExecutionTraceRecorder
{
    public function __construct(
        public readonly string $trace_id,
        public readonly string $task_id,
        public readonly string $component,
        public readonly string $capability,
        public readonly string $input_digest_protected_reference,
        public readonly string $precondition_evaluation,
        public readonly array $ordered_events,
        public readonly array $state_transitions,
        public readonly array $branch_decisions,
        public readonly array $tool_calls_results,
        public readonly array $resource_samples,
        public readonly string $timeout_cancellation,
        public readonly string $output_digest,
        public readonly string $postcondition_evaluation,
        public readonly array $error_exception_records,
        public readonly array $verification_records,
        public readonly string $trace_completeness_status,
    ) {
    }

    public function toArray(): array
    {
        return [
            'trace_id' => $this->trace_id,
            'task_id' => $this->task_id,
            'component' => $this->component,
            'capability' => $this->capability,
            'input_digest_protected_reference' => $this->input_digest_protected_reference,
            'precondition_evaluation' => $this->precondition_evaluation,
            'ordered_events' => $this->ordered_events,
            'state_transitions' => $this->state_transitions,
            'branch_decisions' => $this->branch_decisions,
            'tool_calls_results' => $this->tool_calls_results,
            'resource_samples' => $this->resource_samples,
            'timeout_cancellation' => $this->timeout_cancellation,
            'output_digest' => $this->output_digest,
            'postcondition_evaluation' => $this->postcondition_evaluation,
            'error_exception_records' => $this->error_exception_records,
            'verification_records' => $this->verification_records,
            'trace_completeness_status' => $this->trace_completeness_status,
        ];
    }
}
