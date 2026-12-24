<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

use InvalidArgumentException;

/**
 * AL-560.30 — bounded iteration admission.
 *
 * Consumes estimates produced by canonical metareasoning/calibration owners.
 * It does not calculate value of information, allocate resources, change goals,
 * dispatch procedures, or perform external effects.
 */
final class CycleIterationGate
{
    private const ACTIVE_STATES = [
        'CREATED', 'INTAKE', 'QUALIFICATION', 'ATTENTION', 'CONTEXT_READY',
        'INTERPRETATION', 'KNOWLEDGE_RETRIEVAL', 'HYPOTHESIS_FORMATION',
        'REASONING', 'VERIFICATION', 'DECISION_GATE', 'ACTION_OR_RESPONSE',
        'OUTCOME_RECONCILIATION', 'LEARNING_REVIEW', 'RESEARCH_REQUIRED',
        'INTERRUPTED', 'SUSPENDED', 'DEGRADED', 'PARTIAL',
    ];
    /**
     * @param array<string,mixed> $cycle
     * @param array<string,mixed> $signals
     * @param array<string,mixed> $estimate
     * @return array{status:string,reason_codes:list<string>,next_iteration:int,may_dispatch_work:bool,may_perform_external_effects:bool}
     */
    public function decide(array $cycle, array $signals, array $estimate): array
    {
        $finish = static function (string $status, string $reason, int $next): array {
            return [
                'status' => $status,
                'reason_codes' => [$reason],
                'next_iteration' => $next,
                'may_dispatch_work' => false,
                'may_perform_external_effects' => false,
            ];
        };

        foreach (['cycle_id', 'lifecycle_state', 'iteration', 'maximum_iterations'] as $field) {
            if (!array_key_exists($field, $cycle)) {
                return $finish('INVALID_INPUT', 'CYCLE_FIELD_MISSING:' . $field, 0);
            }
        }
        if (!is_string($cycle['cycle_id']) || trim($cycle['cycle_id']) === '' ||
            !is_string($cycle['lifecycle_state']) || trim($cycle['lifecycle_state']) === '' ||
            !is_int($cycle['iteration']) || $cycle['iteration'] < 1 ||
            !is_int($cycle['maximum_iterations']) || $cycle['maximum_iterations'] < 1 ||
            $cycle['iteration'] > $cycle['maximum_iterations']) {
            return $finish('INVALID_INPUT', 'CYCLE_ID_OR_ITERATION_INVALID', 0);
        }

        $iteration = $cycle['iteration'];
        $next = $iteration + 1;
        if (in_array($cycle['lifecycle_state'], ['COMPLETE', 'FAILED', 'CANCELLED'], true)) {
            return $finish('CYCLE_TERMINAL', 'CYCLE_ALREADY_TERMINAL', $iteration);
        }
        if ($cycle['lifecycle_state'] === 'BLOCKED') {
            return $finish('BLOCKED', 'CYCLE_BLOCKED_BY_CANONICAL_OWNER', $iteration);
        }
        if (!in_array($cycle['lifecycle_state'], self::ACTIVE_STATES, true) &&
            $cycle['lifecycle_state'] !== 'WAITING_FOR_INPUT') {
            return $finish('INVALID_INPUT', 'CYCLE_LIFECYCLE_STATE_UNSUPPORTED', $iteration);
        }
        if (($signals['completion_criteria_satisfied'] ?? false) === true) {
            return $finish('CLOSE_COMPLETE', 'COMPLETION_CRITERIA_SATISFIED', $iteration);
        }
        if ($cycle['lifecycle_state'] === 'WAITING_FOR_INPUT') {
            return $finish('WAIT', 'CYCLE_WAITING_FOR_REQUIRED_INPUT', $iteration);
        }
        if ($iteration >= $cycle['maximum_iterations']) {
            return $finish('ITERATION_LIMIT_REACHED', 'MAXIMUM_ITERATIONS_REACHED', $iteration);
        }

        $unresolved = ($signals['has_unresolved_questions'] ?? false) === true;
        $unmet = ($signals['has_unmet_criteria'] ?? false) === true;
        $newEvent = $signals['new_event_id'] ?? null;
        $lastEvent = $signals['last_processed_event_id'] ?? null;
        if ($newEvent !== null && (!is_string($newEvent) || trim($newEvent) === '')) {
            return $finish('INVALID_INPUT', 'NEW_EVENT_ID_INVALID', $iteration);
        }
        if ($lastEvent !== null && (!is_string($lastEvent) || trim($lastEvent) === '')) {
            return $finish('INVALID_INPUT', 'LAST_EVENT_ID_INVALID', $iteration);
        }
        $hasFreshEvent = is_string($newEvent) && $newEvent !== $lastEvent;
        if (!$unresolved && !$unmet && !$hasFreshEvent) {
            return $finish('CLOSE_NO_VALUE', 'NO_OPEN_QUESTION_CRITERION_OR_FRESH_EVENT', $iteration);
        }

        if (($estimate['status'] ?? null) !== 'CALIBRATED') {
            return $finish('NEEDS_ASSESSMENT', 'ITERATION_VALUE_ESTIMATE_NOT_CALIBRATED', $iteration);
        }
        foreach (['expected_information_value', 'expected_compute_cost', 'remaining_resource_budget'] as $field) {
            if (!isset($estimate[$field]) || !is_numeric($estimate[$field]) ||
                !is_finite((float) $estimate[$field]) || (float) $estimate[$field] < 0.0) {
                return $finish('NEEDS_ASSESSMENT', 'ESTIMATE_FIELD_INVALID:' . $field, $iteration);
            }
        }
        foreach (['calibration_ref', 'common_unit', 'estimate_basis'] as $field) {
            if (!is_string($estimate[$field] ?? null) || trim($estimate[$field]) === '') {
                return $finish('NEEDS_ASSESSMENT', 'ESTIMATE_PROVENANCE_MISSING:' . $field, $iteration);
            }
        }
        $cost = (float) $estimate['expected_compute_cost'];
        $value = (float) $estimate['expected_information_value'];
        $budget = (float) $estimate['remaining_resource_budget'];
        if ($cost > $budget) {
            return $finish('BLOCKED_RESOURCE', 'ITERATION_COST_EXCEEDS_REMAINING_BUDGET', $iteration);
        }
        if ($value <= $cost) {
            return $finish('CLOSE_NO_VALUE', 'EXPECTED_INFORMATION_VALUE_NOT_GREATER_THAN_COST', $iteration);
        }

        return [
            'status' => 'CONTINUE',
            'reason_codes' => ['OPEN_COGNITIVE_OBLIGATION_AND_POSITIVE_CALIBRATED_NET_VALUE'],
            'next_iteration' => $next,
            'may_dispatch_work' => false,
            'may_perform_external_effects' => false,
        ];
    }
}
