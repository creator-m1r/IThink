<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-AR04-272-90 — pure crash-boundary recovery classifier.
 *
 * This class does not mutate Memory Core, release gates, refund budgets,
 * call adapters, or authorize scientific/production actions. It classifies
 * only a caller-supplied, independently verified recovery snapshot.
 */
final class AdmissionCrashBoundaryClassifier
{
    public const SERVICE_ID = 'AL-AR04-272-90-CRASH-BOUNDARY-CLASSIFIER';
    public const SCHEMA_VERSION = '1.0.0';

    private const PRE_DISPATCH_PHASES = [
        'GATE_ACQUIRED',
        'BUDGET_RESERVED',
        'CIRCUIT_AUTHORIZATION_STARTED',
        'CIRCUIT_AUTHORIZED',
    ];

    /**
     * Required keys:
     * gate_integrity_verified, gate_status, phase,
     * attempt_intent_state, dispatch_state, outcome_state,
     * circuit_outcome_state, circuit_state,
     * supervisor_evidence_verified, exact_gate_revision_bound,
     * process_scope_complete, no_dispatch_capable_children,
     * human_approval.
     *
     * State values are deliberately explicit; missing/unknown evidence is
     * never interpreted as absence.
     *
     * @param array<string,mixed> $snapshot
     * @return array<string,mixed>
     */
    public function classify(array $snapshot): array
    {
        $required = [
            'gate_integrity_verified',
            'gate_status',
            'phase',
            'attempt_intent_state',
            'dispatch_state',
            'outcome_state',
            'circuit_outcome_state',
            'circuit_state',
            'supervisor_evidence_verified',
            'exact_gate_revision_bound',
            'process_scope_complete',
            'no_dispatch_capable_children',
            'human_approval',
        ];
        if (array_diff($required, array_keys($snapshot)) !== []
            || array_diff(array_keys($snapshot), $required) !== []) {
            throw new InvalidArgumentException('AL27290_SNAPSHOT_FIELDS_INVALID');
        }

        foreach ([
            'gate_integrity_verified',
            'supervisor_evidence_verified',
            'exact_gate_revision_bound',
            'process_scope_complete',
            'no_dispatch_capable_children',
            'human_approval',
        ] as $booleanField) {
            if (!is_bool($snapshot[$booleanField])) {
                throw new InvalidArgumentException('AL27290_BOOLEAN_FIELD_INVALID:' . $booleanField);
            }
        }

        $enums = [
            'gate_status' => ['HELD', 'QUARANTINED', 'FREE', 'UNKNOWN'],
            'phase' => [
                'GATE_ACQUIRED', 'BUDGET_RESERVED', 'CIRCUIT_AUTHORIZATION_STARTED',
                'CIRCUIT_AUTHORIZED', 'ATTEMPT_INTENT_COMMITTED', 'REMOTE_CALL_STARTED',
                'ATTEMPT_OUTCOME_COMMITTED', 'ATTEMPT_OUTCOME_UNKNOWN',
                'CIRCUIT_OUTCOME_RECORDED', 'ADMISSION_REJECTED',
                'ABANDONED_PRE_DISPATCH_HUMAN_VERIFIED', 'GATE_RELEASED', 'UNKNOWN',
            ],
            'attempt_intent_state' => ['ABSENT', 'VERIFIED', 'INVALID', 'UNKNOWN'],
            'dispatch_state' => ['NOT_STARTED', 'STARTED', 'UNKNOWN'],
            'outcome_state' => ['ABSENT', 'VERIFIED', 'INVALID', 'UNKNOWN'],
            'circuit_outcome_state' => ['ABSENT', 'VERIFIED', 'CONFLICT', 'UNKNOWN'],
            'circuit_state' => ['CLOSED', 'OPEN', 'HALF_OPEN', 'UNKNOWN'],
        ];
        foreach ($enums as $field => $allowed) {
            if (!is_string($snapshot[$field]) || !in_array($snapshot[$field], $allowed, true)) {
                throw new InvalidArgumentException('AL27290_ENUM_FIELD_INVALID:' . $field);
            }
        }

        $base = [
            'service_id' => self::SERVICE_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'network_call' => 'NOT_PERFORMED',
            'automatic_replay' => 'FORBIDDEN',
            'budget_refund' => 'FORBIDDEN',
            'scientific_validation' => 'NOT_PERFORMED',
            'canonical_promotion' => 'NOT_PROMOTED',
            'execution_authorization' => 'NOT_GRANTED',
        ];

        if ($snapshot['gate_integrity_verified'] !== true) {
            return $base + [
                'decision' => 'STOP_AND_PRESERVE_GATE',
                'status' => 'GATE_INTEGRITY_NOT_VERIFIED',
                'gate_release' => 'FORBIDDEN',
                'human_review' => 'REQUIRED',
            ];
        }

        if (!in_array($snapshot['gate_status'], ['HELD', 'QUARANTINED'], true)) {
            return $base + [
                'decision' => 'NO_AUTOMATIC_RECOVERY',
                'status' => 'NO_ACTIVE_VERIFIED_GATE',
                'gate_release' => 'NOT_APPLICABLE',
                'human_review' => 'REQUIRED_IF_STATE_DISAGREES',
            ];
        }

        if ($snapshot['circuit_outcome_state'] === 'CONFLICT'
            || $snapshot['attempt_intent_state'] === 'INVALID'
            || $snapshot['outcome_state'] === 'INVALID') {
            return $base + [
                'decision' => 'STOP_AND_PRESERVE_GATE',
                'status' => 'DURABLE_EVIDENCE_CONFLICT',
                'gate_release' => 'FORBIDDEN',
                'human_review' => 'REQUIRED',
            ];
        }

        if ($snapshot['outcome_state'] === 'VERIFIED') {
            if ($snapshot['attempt_intent_state'] !== 'VERIFIED'
                || $snapshot['dispatch_state'] !== 'STARTED') {
                return $base + [
                    'decision' => 'STOP_AND_PRESERVE_GATE',
                    'status' => 'OUTCOME_WITHOUT_CONSISTENT_INTENT_AND_DISPATCH',
                    'gate_release' => 'FORBIDDEN',
                    'human_review' => 'REQUIRED',
                ];
            }
            if ($snapshot['circuit_outcome_state'] === 'VERIFIED'
                && $snapshot['phase'] === 'CIRCUIT_OUTCOME_RECORDED') {
                return $base + [
                    'decision' => 'VERIFY_RELEASE_PRECONDITIONS',
                    'status' => 'LOCAL_OUTCOME_ALREADY_RECONCILED',
                    'gate_release' => 'ONLY_AFTER_EXACT_GATE_OWNER_AND_FENCE_RECHECK',
                    'human_review' => 'NOT_REQUIRED_BY_CLASSIFIER',
                ];
            }
            if ($snapshot['circuit_outcome_state'] === 'CONFLICT') {
                return $base + [
                    'decision' => 'STOP_AND_PRESERVE_GATE',
                    'status' => 'CIRCUIT_OUTCOME_CONFLICT',
                    'gate_release' => 'FORBIDDEN',
                    'human_review' => 'REQUIRED',
                ];
            }
            return $base + [
                'decision' => 'RECONCILE_LOCAL_BOOKKEEPING_ONLY',
                'status' => 'VERIFIED_OUTCOME_REQUIRES_LOCAL_RECONCILIATION',
                'gate_release' => 'AFTER_CIRCUIT_LEDGER_AND_EXACT_GATE_CHECKPOINTS',
                'human_review' => 'REQUIRED_IF_ANY_LOCAL_LEDGER_CONFLICTS',
            ];
        }

        // An immutable attempt intent is the irreversible ambiguity boundary.
        // Even a missing dispatch checkpoint cannot prove that no adapter call
        // happened: process death may have occurred after the checkpoint write
        // or while dispatch was in progress.
        if ($snapshot['attempt_intent_state'] === 'VERIFIED') {
            return $base + [
                'decision' => 'QUARANTINE_UNKNOWN_REMOTE_OUTCOME',
                'status' => 'INTENT_EXISTS_WITHOUT_VERIFIED_OUTCOME',
                'gate_release' => 'FORBIDDEN',
                'human_review' => 'REQUIRED',
            ];
        }

        if ($snapshot['attempt_intent_state'] === 'UNKNOWN'
            || $snapshot['outcome_state'] === 'UNKNOWN'
            || $snapshot['dispatch_state'] === 'UNKNOWN'
            || $snapshot['circuit_outcome_state'] === 'UNKNOWN'
            || $snapshot['circuit_state'] === 'UNKNOWN') {
            return $base + [
                'decision' => 'STOP_AND_PRESERVE_GATE',
                'status' => 'RECOVERY_EVIDENCE_INCOMPLETE',
                'gate_release' => 'FORBIDDEN',
                'human_review' => 'REQUIRED',
            ];
        }

        if (!in_array($snapshot['phase'], self::PRE_DISPATCH_PHASES, true)
            || $snapshot['dispatch_state'] !== 'NOT_STARTED'
            || $snapshot['outcome_state'] !== 'ABSENT'
            || $snapshot['circuit_outcome_state'] !== 'ABSENT') {
            return $base + [
                'decision' => 'STOP_AND_PRESERVE_GATE',
                'status' => 'PRE_DISPATCH_STATE_CONTRADICTION',
                'gate_release' => 'FORBIDDEN',
                'human_review' => 'REQUIRED',
            ];
        }

        $supervisorProof = $snapshot['supervisor_evidence_verified'] === true
            && $snapshot['exact_gate_revision_bound'] === true
            && $snapshot['process_scope_complete'] === true
            && $snapshot['no_dispatch_capable_children'] === true;

        if (!$supervisorProof || $snapshot['human_approval'] !== true) {
            return $base + [
                'decision' => 'HOLD_FOR_PRE_DISPATCH_ATTESTATION',
                'status' => 'PRE_DISPATCH_ABANDONMENT_NOT_AUTHORIZED',
                'gate_release' => 'FORBIDDEN_UNTIL_VERIFIED_EVIDENCE_AND_HUMAN_APPROVAL',
                'human_review' => 'REQUIRED',
            ];
        }

        if ($snapshot['circuit_state'] === 'HALF_OPEN'
            || in_array($snapshot['phase'], ['CIRCUIT_AUTHORIZATION_STARTED', 'CIRCUIT_AUTHORIZED'], true)
                && $snapshot['circuit_state'] !== 'CLOSED') {
            return $base + [
                'decision' => 'HOLD_FOR_CIRCUIT_RECONCILIATION',
                'status' => 'HALF_OPEN_OR_UNCERTAIN_CIRCUIT_AUTHORIZATION',
                'gate_release' => 'FORBIDDEN',
                'human_review' => 'REQUIRED',
            ];
        }

        return $base + [
            'decision' => 'PRE_DISPATCH_ABANDONMENT_ELIGIBLE',
            'status' => 'SUPERVISOR_PROOF_AND_HUMAN_APPROVAL_VERIFIED',
            'gate_release' => 'ELIGIBLE_ONLY_AFTER_MUTATING_SERVICE_RECHECKS_OWNER_FENCE_AND_INTENT_ABSENCE',
            'human_review' => 'APPROVAL_PRESENT',
        ];
    }
}
