<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-252 — transfer-specific deterministic replay over existing AL-182/AL-183.
 *
 * This is a read-only projection. It does not write memory, append events,
 * execute experiments, calibrate an estimator from one observation, or
 * establish scientific/causal validity.
 */
final class TransferEvaluationReplay
{
    public const VERSION = 'AL-252-PHP-0.1.0';
    public const SCHEMA_ID = 'ithink.al250.transfer-evaluation';
    public const SCHEMA_VERSION = '1.0.0';

    public function __construct(
        private readonly ExperimentalStateProjector $projector = new ExperimentalStateProjector()
    ) {
    }

    /**
     * @param array $events Ordered AL-182 event objects or associative arrays.
     * @return array Deterministic report with explicit claims and limitations.
     */
    public function replay(array $events, string $expectedHeadHash): array
    {
        $integrity = ExperimentEventLedger::verifyExportedHistory($events, $expectedHeadHash);
        if (($integrity['status'] ?? null) !== 'AL182_EXPORTED_HISTORY_VERIFIED') {
            return $this->failure('AL252_SOURCE_CHAIN_INVALID', [
                'integrity' => $integrity,
            ]);
        }

        $normalized = $this->normalizeEvents($events);
        if ($normalized === null) {
            return $this->failure('AL252_EVENT_NORMALIZATION_FAILED');
        }

        $lifecycle = $this->projector->project($normalized, $expectedHeadHash);
        if (($lifecycle['status'] ?? null) !== 'AL183_STATE_VALID') {
            return $this->failure('AL252_EXPERIMENT_LIFECYCLE_INVALID', [
                'integrity' => $integrity,
                'lifecycle' => $lifecycle,
            ]);
        }

        $protocolEvent = null;
        $analysisEvent = null;
        $resultEvent = null;
        foreach ($normalized as $event) {
            if ($event->event_type === 'PROTOCOL_FROZEN') {
                if ($protocolEvent !== null) {
                    return $this->failure('AL252_MULTIPLE_PROTOCOL_FREEZE_EVENTS');
                }
                $protocolEvent = $event;
            } elseif ($event->event_type === 'ANALYSIS_EXECUTED') {
                if ($analysisEvent !== null) {
                    return $this->failure('AL252_MULTIPLE_ANALYSIS_EVENTS');
                }
                $analysisEvent = $event;
            } elseif ($event->event_type === 'RESULT_CLASSIFIED') {
                if ($resultEvent !== null) {
                    return $this->failure('AL252_MULTIPLE_RESULT_EVENTS');
                }
                $resultEvent = $event;
            }
        }

        if ($protocolEvent === null || $analysisEvent === null || $resultEvent === null) {
            return $this->failure('AL252_REQUIRED_EVENT_MISSING', [
                'protocol_frozen' => $protocolEvent !== null,
                'analysis_executed' => $analysisEvent !== null,
                'result_classified' => $resultEvent !== null,
            ]);
        }

        $protocolPayload = $this->objectToArray($protocolEvent->payload ?? null);
        $analysisPayload = $this->objectToArray($analysisEvent->payload ?? null);
        $resultPayload = $this->objectToArray($resultEvent->payload ?? null);
        $spec = is_array($protocolPayload) ? ($protocolPayload['al250_transfer_evaluation'] ?? null) : null;
        $outcome = is_array($resultPayload) ? ($resultPayload['al250_transfer_outcome'] ?? null) : null;
        $spec = $this->objectToArray($spec);
        $outcome = $this->objectToArray($outcome);

        $specErrors = $this->validateEvaluationSpec($spec);
        if ($specErrors !== []) {
            return $this->failure('AL252_EVALUATION_SPEC_INVALID', ['errors' => $specErrors]);
        }
        $outcomeErrors = $this->validateOutcome($outcome, $spec);
        if ($outcomeErrors !== []) {
            return $this->failure('AL252_OUTCOME_INVALID', ['errors' => $outcomeErrors]);
        }

        if (($analysisPayload['run_id'] ?? null) !== ($resultPayload['run_id'] ?? null)
            || !is_string($analysisPayload['run_id'] ?? null)
            || ($outcome['evaluation_id'] ?? null) !== $spec['evaluation_id']) {
            return $this->failure('AL252_EVALUATION_LINEAGE_MISMATCH');
        }

        $sequenceById = [];
        foreach ($normalized as $event) {
            $sequenceById[$event->event_id] = $event->sequence;
        }
        if (!isset($sequenceById[$protocolEvent->event_id], $sequenceById[$analysisEvent->event_id], $sequenceById[$resultEvent->event_id])
            || !($sequenceById[$protocolEvent->event_id] < $sequenceById[$analysisEvent->event_id]
                && $sequenceById[$analysisEvent->event_id] < $sequenceById[$resultEvent->event_id])) {
            return $this->failure('AL252_EVENT_ORDER_INVALID');
        }

        $outcomeStatus = $outcome['outcome_status'];
        $metrics = null;
        if ($outcomeStatus === 'OBSERVED') {
            $probability = (float) $spec['predicted_success_probability'];
            $observedSuccess = $outcome['target_success'] ? 1.0 : 0.0;
            $brier = ($probability - $observedSuccess) ** 2;

            $rawDifference = (float) $outcome['target_metric'] - (float) $outcome['baseline_metric'];
            $gain = $spec['metric_direction'] === 'HIGHER_IS_BETTER'
                ? $rawDifference
                : -$rawDifference;
            $tolerance = (float) $spec['null_effect_tolerance'];
            $transferClass = $gain > $tolerance
                ? 'POSITIVE'
                : ($gain < -$tolerance ? 'NEGATIVE' : 'NULL_WITHIN_DECLARED_TOLERANCE');

            $metrics = [
                'brier_score_single_observation' => $brier,
                'brier_score_is_calibration_estimate' => false,
                'target_metric' => (float) $outcome['target_metric'],
                'baseline_metric' => (float) $outcome['baseline_metric'],
                'direction_adjusted_transfer_gain' => $gain,
                'transfer_class' => $transferClass,
                'null_effect_tolerance' => $tolerance,
            ];
        }

        $report = [
            'schema_id' => 'ithink.al252.transfer-replay-report',
            'schema_version' => '1.0.0',
            'replay_engine_version' => self::VERSION,
            'experiment_id' => $integrity['experiment_id'],
            'evaluation_id' => $spec['evaluation_id'],
            'source_head_hash' => strtolower($expectedHeadHash),
            'source_event_count' => count($normalized),
            'source_event_refs' => [
                'protocol_frozen_event_id' => $protocolEvent->event_id,
                'prediction_locked_at_event_id' => $protocolEvent->event_id,
                'analysis_event_id' => $analysisEvent->event_id,
                'outcome_event_id' => $resultEvent->event_id,
            ],
            'estimator_ref' => $spec['estimator_ref'],
            'source_domain_ref' => $spec['source_domain_ref'],
            'target_domain_ref' => $spec['target_domain_ref'],
            'estimand' => $spec['estimand'],
            'outcome_status' => $outcomeStatus,
            'metrics' => $metrics,
            'lifecycle_projection' => [
                'status' => $lifecycle['status'],
                'state' => $lifecycle['state'],
                'completed_run_ids' => $lifecycle['completed_run_ids'],
                'result_count' => $lifecycle['result_count'],
            ],
            'claims' => [
                'source_hash_chain_verified' => true,
                'experiment_lifecycle_valid' => true,
                'event_order_verified' => true,
                'deterministic_projection_performed' => true,
                'measurement_truth_verified' => false,
                'source_authenticity_verified' => false,
                'scientific_validity_established' => false,
                'causal_transportability_established' => false,
                'estimator_calibration_established' => false,
                'meta_profile_written' => false,
                'knowledge_promoted' => false,
                'execution_authorized' => false,
            ],
            'limitations' => [
                'One Brier score from one binary observation is a per-case loss, not a calibration estimate.',
                'Transfer gain is a descriptive paired difference for this declared case; uncertainty and cohort-level inference are not estimated.',
                'The replay verifies internal event consistency, not measurement truth or external source authenticity.',
                'No SQL writes, memory updates, experiment execution, estimator training or policy activation occur.',
            ],
        ];
        $report['report_sha256'] = hash('sha256', ExperimentEventLedger::canonicalJson($report));

        return [
            'status' => $outcomeStatus === 'OBSERVED' ? 'AL252_REPLAY_COMPLETE' : 'AL252_REPLAY_INCOMPLETE',
            'report' => $report,
            'integrity' => $integrity,
            'lifecycle' => $lifecycle,
            'writes_performed' => false,
            'execution_performed' => false,
            'knowledge_promoted' => false,
        ];
    }

    private function validateEvaluationSpec(?array $spec): array
    {
        $errors = [];
        if (!is_array($spec)) {
            return ['AL250_TRANSFER_EVALUATION_SPEC_MISSING'];
        }
        if (($spec['schema_id'] ?? null) !== self::SCHEMA_ID) {
            $errors[] = 'SCHEMA_ID_UNSUPPORTED';
        }
        if (($spec['schema_version'] ?? null) !== self::SCHEMA_VERSION) {
            $errors[] = 'SCHEMA_VERSION_UNSUPPORTED';
        }
        foreach (['evaluation_id', 'estimand', 'outcome_definition'] as $field) {
            if (!$this->nonEmpty($spec[$field] ?? null)) {
                $errors[] = strtoupper($field) . '_MISSING';
            }
        }
        foreach (['estimator_ref', 'source_domain_ref', 'target_domain_ref', 'baseline_ref'] as $field) {
            if (!$this->validVersionedRef($spec[$field] ?? null)) {
                $errors[] = strtoupper($field) . '_INVALID';
            }
        }
        $probability = $spec['predicted_success_probability'] ?? null;
        if (!is_int($probability) && !is_float($probability)) {
            $errors[] = 'PREDICTED_PROBABILITY_NOT_NUMERIC';
        } elseif (!is_finite((float) $probability) || $probability < 0.0 || $probability > 1.0) {
            $errors[] = 'PREDICTED_PROBABILITY_OUT_OF_RANGE';
        }
        if (!in_array($spec['metric_direction'] ?? null, ['HIGHER_IS_BETTER', 'LOWER_IS_BETTER'], true)) {
            $errors[] = 'METRIC_DIRECTION_INVALID';
        }
        $tolerance = $spec['null_effect_tolerance'] ?? null;
        if ((!is_int($tolerance) && !is_float($tolerance)) || !is_finite((float) $tolerance) || $tolerance < 0.0) {
            $errors[] = 'NULL_EFFECT_TOLERANCE_INVALID';
        }
        return $errors;
    }

    private function validateOutcome(?array $outcome, array $spec): array
    {
        if (!is_array($outcome)) {
            return ['AL250_TRANSFER_OUTCOME_MISSING'];
        }
        $errors = [];
        if (($outcome['evaluation_id'] ?? null) !== ($spec['evaluation_id'] ?? null)) {
            $errors[] = 'EVALUATION_ID_MISMATCH';
        }
        $status = $outcome['outcome_status'] ?? null;
        if (!in_array($status, ['OBSERVED', 'CENSORED', 'NON_COMPARABLE'], true)) {
            $errors[] = 'OUTCOME_STATUS_INVALID';
            return $errors;
        }
        if ($status === 'OBSERVED') {
            if (!is_bool($outcome['target_success'] ?? null)) {
                $errors[] = 'TARGET_SUCCESS_INVALID';
            }
            foreach (['target_metric', 'baseline_metric'] as $field) {
                $value = $outcome[$field] ?? null;
                if ((!is_int($value) && !is_float($value)) || !is_finite((float) $value)) {
                    $errors[] = strtoupper($field) . '_INVALID';
                }
            }
        } elseif (!$this->nonEmpty($outcome['reason'] ?? null)) {
            $errors[] = 'OUTCOME_REASON_REQUIRED';
        }
        return $errors;
    }

    private function normalizeEvents(array $events): ?array
    {
        if (!array_is_list($events)) {
            return null;
        }
        $normalized = [];
        foreach ($events as $event) {
            if (is_object($event)) {
                $normalized[] = $event;
            } elseif (is_array($event) && !array_is_list($event)) {
                try {
                    $normalized[] = json_decode(json_encode($event, JSON_THROW_ON_ERROR), false, 512, JSON_THROW_ON_ERROR);
                } catch (\Throwable) {
                    return null;
                }
            } else {
                return null;
            }
        }
        return $normalized;
    }

    private function objectToArray(mixed $value): ?array
    {
        if (is_array($value)) {
            return $value;
        }
        if (!is_object($value)) {
            return null;
        }
        try {
            return json_decode(json_encode($value, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            return null;
        }
    }

    private function validVersionedRef(mixed $value): bool
    {
        $ref = $this->objectToArray($value);
        return is_array($ref) && $this->nonEmpty($ref['id'] ?? null)
            && (is_string($ref['version'] ?? null) || is_int($ref['version'] ?? null))
            && trim((string) $ref['version']) !== '';
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    private function failure(string $status, array $details = []): array
    {
        return [
            'status' => $status,
            'details' => $details,
            'writes_performed' => false,
            'execution_performed' => false,
            'knowledge_promoted' => false,
        ];
    }
}
