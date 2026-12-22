<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use Throwable;

/**
 * AL-AR04-259 — read-only independent verifier for AL-258 replay evidence.
 *
 * It does not launch, stop, repair, retry, authorize, or mutate an experiment.
 * Local hash-chain validity is necessary but not sufficient: deployment must
 * provide independently trusted checkpoint, target, isolation and artifact
 * evidence verifiers. Missing providers fail closed.
 */
final class IndependentReplayExecutionVerifier
{
    public const VERSION = 'AL-AR04-259-PHP-0.1.0';
    public const SCHEMA_ID = 'ithink.independent-replay-execution-verification';

    public function __construct(
        private readonly ReplayExternalCheckpointVerifier $checkpointVerifier,
        private readonly ReplayApprovalEvidenceVerifier $approvalVerifier,
        private readonly ReplayTargetEvidenceVerifier $targetVerifier,
        private readonly ReplayIsolationEvidenceVerifier $isolationVerifier,
        private readonly ReplayArtifactEvidenceVerifier $artifactVerifier
    ) {
    }

    /** @param array<string,mixed> $input @return array<string,mixed> */
    public function verify(array $input): array
    {
        $required = [
            'experiment_id', 'events', 'expected_head_hash', 'expected_execution_id',
            'expected_request_sha256', 'expected_report_sha256',
            'expected_target_manifest_sha256', 'expected_workflow_id',
            'expected_workflow_sha256', 'target_attestation',
            'isolation_attestation', 'artifact_manifest',
        ];
        foreach ($required as $field) {
            if (!array_key_exists($field, $input)) {
                return $this->rejected('AL259_REQUIRED_FIELD_MISSING', ['field' => $field]);
            }
        }

        foreach ([
            'experiment_id', 'expected_execution_id', 'expected_workflow_id',
        ] as $field) {
            if (!is_string($input[$field]) || trim($input[$field]) === '') {
                return $this->rejected('AL259_IDENTIFIER_INVALID', ['field' => $field]);
            }
        }
        foreach ([
            'expected_head_hash', 'expected_request_sha256', 'expected_report_sha256',
            'expected_target_manifest_sha256', 'expected_workflow_sha256',
        ] as $field) {
            if (!is_string($input[$field]) || !$this->isSha256($input[$field])) {
                return $this->rejected('AL259_DIGEST_INVALID', ['field' => $field]);
            }
        }
        if (!is_array($input['events']) || !array_is_list($input['events'])
            || !is_array($input['target_attestation'])
            || !is_array($input['isolation_attestation'])
            || !is_array($input['artifact_manifest'])) {
            return $this->rejected('AL259_EVIDENCE_SHAPE_INVALID');
        }

        $chain = ExperimentEventLedger::verifyExportedHistory(
            $input['events'],
            $input['expected_head_hash'],
            $input['experiment_id']
        );
        if (($chain['status'] ?? null) !== 'AL182_EXPORTED_HISTORY_VERIFIED') {
            return $this->rejected('AL259_EVENT_CHAIN_INVALID', ['chain' => $chain]);
        }

        try {
            $checkpoint = $this->checkpointVerifier->verifyCheckpoint(
                $input['experiment_id'],
                $chain['head_hash'],
                count($input['events'])
            );
        } catch (Throwable $error) {
            return $this->rejected('AL259_CHECKPOINT_VERIFIER_UNAVAILABLE', [
                'exception_type' => $error::class,
            ]);
        }
        if (($checkpoint['status'] ?? null) !== 'CHECKPOINT_VERIFIED'
            || ($checkpoint['experiment_id'] ?? null) !== $input['experiment_id']
            || ($checkpoint['head_hash'] ?? null) !== $chain['head_hash']
            || ($checkpoint['event_count'] ?? null) !== count($input['events'])
            || !is_string($checkpoint['evidence_ref'] ?? null)
            || trim($checkpoint['evidence_ref']) === '') {
            return $this->rejected('AL259_EXTERNAL_CHECKPOINT_NOT_VERIFIED', ['checkpoint' => $checkpoint]);
        }

        $events = array_map(fn($event) => $this->toArray($event), $input['events']);
        if (in_array(null, $events, true)) {
            return $this->rejected('AL259_EVENT_NORMALIZATION_FAILED');
        }

        $approval = $this->findSingleApproval($events, $input['expected_execution_id']);
        if (($approval['status'] ?? null) !== 'FOUND') {
            return $this->rejected('AL259_APPROVAL_EVENT_NOT_UNIQUE', ['approval' => $approval]);
        }
        $decision = $approval['decision'];
        $approvalEventPayload = $this->toArray($approval['event']['payload'] ?? null) ?? [];
        $approvalRecord = $this->toArray($approvalEventPayload['approval_record'] ?? null);
        if ($approvalRecord === null) {
            return $this->rejected('AL259_APPROVAL_RECORD_MISSING');
        }
        try {
            $approvalTrust = $this->approvalVerifier->verifyApprovalEvidence(
                $approvalRecord, $decision, $approval['event']
            );
        } catch (Throwable $error) {
            return $this->rejected('AL259_APPROVAL_VERIFIER_UNAVAILABLE', [
                'exception_type' => $error::class,
            ]);
        }
        if (($approvalTrust['status'] ?? null) !== 'VERIFIED'
            || ($approvalTrust['certificate_chain_verified'] ?? null) !== true
            || ($approvalTrust['decision_signature_verified'] ?? null) !== true
            || ($approvalTrust['signer_authorized'] ?? null) !== true
            || ($approvalTrust['revocation_checked'] ?? null) !== true
            || ($approvalTrust['revocation_status'] ?? null) !== 'NOT_REVOKED') {
            return $this->rejected('AL259_APPROVAL_CRYPTOGRAPHIC_TRUST_NOT_VERIFIED', [
                'approval_trust' => $approvalTrust,
            ]);
        }
        if (($decision['experiment_id'] ?? null) !== $input['experiment_id']
            || ($decision['workflow_id'] ?? null) !== $input['expected_workflow_id']
            || ($decision['workflow_sha256'] ?? null) !== $input['expected_workflow_sha256']
            || ($decision['request_sha256'] ?? null) !== $input['expected_request_sha256']
            || ($decision['admission_report_sha256'] ?? null) !== $input['expected_report_sha256']
            || ($decision['target_manifest_sha256'] ?? null) !== $input['expected_target_manifest_sha256']
            || ($decision['decision'] ?? null) !== 'APPROVE'
            || ($decision['action'] ?? null) !== 'INDEPENDENT_REPLAY_ONCE'
            || ($decision['max_attempts'] ?? null) !== 1) {
            return $this->rejected('AL259_APPROVAL_SCOPE_OR_DIGEST_MISMATCH');
        }

        $consumption = $this->findSinglePayloadEvent($events, 'AUTHORIZATION_RECORDED', 'al258_permit_consumption', $input['expected_execution_id']);
        $start = $this->findSinglePayloadEvent($events, 'RUN_STARTED', 'al258_run', $input['expected_execution_id']);
        $terminal = $this->findSingleTerminal($events, $input['expected_execution_id']);
        if (($consumption['status'] ?? null) !== 'FOUND'
            || ($start['status'] ?? null) !== 'FOUND'
            || ($terminal['status'] ?? null) !== 'FOUND') {
            return $this->rejected('AL259_EXECUTION_EVENT_SEQUENCE_INCOMPLETE', [
                'consumption' => $consumption, 'start' => $start, 'terminal' => $terminal,
            ]);
        }

        $consumeEvent = $consumption['event'];
        $consume = $consumption['payload'];
        $startEvent = $start['event'];
        $startPayload = $start['payload'];
        $terminalEvent = $terminal['event'];
        $terminalPayload = $terminal['payload'];
        $run = $terminalPayload['al258_run'] ?? null;
        if (!is_array($run)) {
            return $this->rejected('AL259_TERMINAL_PAYLOAD_INVALID');
        }

        if (!($consumeEvent['sequence'] < $startEvent['sequence']
            && $startEvent['sequence'] < $terminalEvent['sequence'])
            || ($consume['permit_consumed'] ?? null) !== true
            || ($consume['process_started'] ?? null) !== false
            || ($consume['automatic_retry_allowed'] ?? null) !== false
            || ($consume['request_sha256'] ?? null) !== $input['expected_request_sha256']
            || ($consume['admission_report_sha256'] ?? null) !== $input['expected_report_sha256']
            || ($consume['target_manifest_sha256'] ?? null) !== $input['expected_target_manifest_sha256']
            || ($consume['workflow_id'] ?? null) !== $input['expected_workflow_id']
            || ($consume['decision_id'] ?? null) !== $input['expected_execution_id']
            || ($consume['nonce'] ?? null) !== ($decision['nonce'] ?? null)
            || ($consume['approval_record_sha256'] ?? null) !== ($approvalEventPayload['approval_record_sha256'] ?? null)
            || ($startPayload['process_started'] ?? null) !== true
            || ($startPayload['decision_id'] ?? null) !== $input['expected_execution_id']
            || ($startPayload['permit_consumption_event_hash'] ?? null) !== ($consumeEvent['event_hash'] ?? null)
            || ($run['decision_id'] ?? null) !== $input['expected_execution_id']
            || ($run['process_id'] ?? null) !== ($startPayload['process_id'] ?? null)
            || ($terminalEvent['event_type'] === 'RUN_COMPLETED' && ($run['execution_result'] ?? null) !== 'SUCCEEDED')
            || ($terminalEvent['event_type'] === 'RUN_ABORTED' && !in_array(($run['execution_result'] ?? null), ['FAILED', 'ABORTED'], true))
            || ($run['automatic_retry_allowed'] ?? false) !== false
            || ($run['reproduction_established'] ?? null) !== false
            || ($run['knowledge_promoted'] ?? null) !== false) {
            return $this->rejected('AL259_EXECUTION_EVENT_BINDING_INVALID');
        }

        $processId = $startPayload['process_id'] ?? null;
        $isolationId = $startPayload['isolation_id'] ?? ($consume['isolation_id'] ?? null);
        if (!is_string($processId) || trim($processId) === ''
            || !is_string($isolationId) || trim($isolationId) === ''
            || ($consume['isolation_id'] ?? null) !== $isolationId) {
            return $this->rejected('AL259_PROCESS_OR_ISOLATION_ID_INVALID');
        }

        try {
            $target = $this->targetVerifier->verifyTargetEvidence(
                $input['target_attestation'],
                $input['expected_target_manifest_sha256'],
                $consume['target_environment_id'] ?? null,
                $consume['executor_id'] ?? null
            );
            $isolation = $this->isolationVerifier->verifyIsolationEvidence(
                $input['isolation_attestation'],
                $isolationId,
                $processId,
                $input['expected_workflow_sha256']
            );
            $artifacts = $this->artifactVerifier->verifyArtifactManifest(
                $input['artifact_manifest'],
                $run['artifact_manifest'] ?? null,
                $run['artifact_manifest_sha256'] ?? null,
                $terminalEvent['artifact_refs'] ?? []
            );
        } catch (Throwable $error) {
            return $this->rejected('AL259_EVIDENCE_PROVIDER_EXCEPTION', [
                'exception_type' => $error::class,
            ]);
        }

        if (($target['status'] ?? null) !== 'VERIFIED'
            || ($target['manifest_sha256'] ?? null) !== $input['expected_target_manifest_sha256']
            || ($target['executor_id'] ?? null) !== ($consume['executor_id'] ?? null)) {
            return $this->rejected('AL259_TARGET_EVIDENCE_NOT_VERIFIED', ['target' => $target]);
        }
        if (($isolation['status'] ?? null) !== 'VERIFIED'
            || ($isolation['isolation_id'] ?? null) !== $isolationId
            || ($isolation['process_id'] ?? null) !== $processId
            || ($isolation['workflow_sha256'] ?? null) !== $input['expected_workflow_sha256']) {
            return $this->rejected('AL259_ISOLATION_EVIDENCE_NOT_VERIFIED', ['isolation' => $isolation]);
        }
        if (($artifacts['status'] ?? null) !== 'VERIFIED'
            || ($artifacts['manifest_sha256'] ?? null) !== ($run['artifact_manifest_sha256'] ?? null)
            || ($artifacts['artifact_refs'] ?? null) !== ($terminalEvent['artifact_refs'] ?? null)) {
            return $this->rejected('AL259_ARTIFACT_EVIDENCE_NOT_VERIFIED', ['artifacts' => $artifacts]);
        }

        return [
            'status' => 'AL259_EXECUTION_EVIDENCE_VERIFIED',
            'schema_id' => self::SCHEMA_ID,
            'verifier_version' => self::VERSION,
            'experiment_id' => $input['experiment_id'],
            'execution_id' => $input['expected_execution_id'],
            'event_count' => count($events),
            'event_head_hash' => $chain['head_hash'],
            'approval_event_hash' => $approval['event']['event_hash'],
            'permit_consumption_event_hash' => $consumeEvent['event_hash'],
            'run_started_event_hash' => $startEvent['event_hash'],
            'terminal_event_hash' => $terminalEvent['event_hash'],
            'process_id' => $processId,
            'isolation_id' => $isolationId,
            'backend_outcome' => $run['execution_result'],
            'claims' => [
                'event_chain_verified' => true,
                'external_checkpoint_verified' => true,
                'approval_scope_and_bindings_verified' => true,
                'permit_consumption_preceded_start' => true,
                'target_evidence_verified' => true,
                'isolation_evidence_verified' => true,
                'artifact_evidence_verified' => true,
                'execution_record_closed' => true,
                'scientific_reproduction_established' => false,
                'knowledge_promoted' => false,
            ],
            'evidence_refs' => [
                'checkpoint' => $checkpoint['evidence_ref'],
                'target' => $target['evidence_ref'] ?? null,
                'isolation' => $isolation['evidence_ref'] ?? null,
                'artifacts' => $artifacts['evidence_ref'] ?? null,
            ],
            'automatic_retry_allowed' => false,
            'authorization_granted' => false,
            'execution_performed' => false,
        ];
    }

    private function findSingleApproval(array $events, string $executionId): array
    {
        $matches = [];
        foreach ($events as $event) {
            if (($event['event_type'] ?? null) !== 'REVIEW_DECISION_RECORDED') {
                continue;
            }
            $payload = $this->toArray($event['payload'] ?? null) ?? [];
            $record = $this->toArray($payload['approval_record'] ?? null) ?? [];
            $decision = $this->toArray($record['decision'] ?? null) ?? [];
            if (($decision['decision_id'] ?? null) === $executionId) {
                $matches[] = ['event' => $event, 'decision' => $decision];
            }
        }
        return count($matches) === 1 ? ['status' => 'FOUND'] + $matches[0] : ['status' => 'NOT_UNIQUE', 'count' => count($matches)];
    }

    private function findSinglePayloadEvent(array $events, string $type, string $key, string $executionId): array
    {
        $matches = [];
        foreach ($events as $event) {
            if (($event['event_type'] ?? null) !== $type) {
                continue;
            }
            $payload = $this->toArray($event['payload'] ?? null) ?? [];
            $record = $this->toArray($payload[$key] ?? null) ?? [];
            if (($record['decision_id'] ?? null) === $executionId) {
                $matches[] = ['event' => $event, 'payload' => $record];
            }
        }
        return count($matches) === 1 ? ['status' => 'FOUND'] + $matches[0] : ['status' => 'NOT_UNIQUE', 'count' => count($matches)];
    }

    private function findSingleTerminal(array $events, string $executionId): array
    {
        $matches = [];
        foreach ($events as $event) {
            if (!in_array($event['event_type'] ?? null, ['RUN_COMPLETED', 'RUN_ABORTED'], true)) {
                continue;
            }
            $payload = $this->toArray($event['payload'] ?? null) ?? [];
            $run = $this->toArray($payload['al258_run'] ?? null) ?? [];
            if (($run['decision_id'] ?? null) === $executionId) {
                $matches[] = ['event' => $event, 'payload' => $payload];
            }
        }
        return count($matches) === 1 ? ['status' => 'FOUND'] + $matches[0] : ['status' => 'NOT_UNIQUE', 'count' => count($matches)];
    }

    private function toArray(mixed $value): ?array
    {
        if (is_object($value)) {
            $value = get_object_vars($value);
        }
        return is_array($value) ? $value : null;
    }

    private function isSha256(string $value): bool
    {
        return preg_match('/^[a-f0-9]{64}$/', $value) === 1;
    }

    private function rejected(string $code, array $details = []): array
    {
        return [
            'status' => 'AL259_EXECUTION_EVIDENCE_REJECTED',
            'error' => $code,
            'details' => $details,
            'execution_evidence_verified' => false,
            'scientific_reproduction_established' => false,
            'knowledge_promoted' => false,
            'authorization_granted' => false,
            'execution_performed' => false,
        ];
    }
}

/** Independently re-verifies AL-257 certificate chain, signature, role and current revocation. */
interface ReplayApprovalEvidenceVerifier
{
    public function verifyApprovalEvidence(array $approvalRecord, array $decision, array $approvalEvent): array;
}

/** Verifies independently published AL-182 head checkpoints (e.g. signed/WORM). */
interface ReplayExternalCheckpointVerifier
{
    public function verifyCheckpoint(string $experimentId, string $headHash, int $eventCount): array;
}

/** Verifies hardware/host attestation against a pinned trust policy. */
interface ReplayTargetEvidenceVerifier
{
    public function verifyTargetEvidence(array $attestation, string $manifestSha256, mixed $environmentId, mixed $executorId): array;
}

/** Verifies the actual isolation policy and backend/process binding. */
interface ReplayIsolationEvidenceVerifier
{
    public function verifyIsolationEvidence(array $attestation, string $isolationId, string $processId, string $workflowSha256): array;
}

/** Resolves immutable artifact references and rehashes the actual stored bytes. */
interface ReplayArtifactEvidenceVerifier
{
    public function verifyArtifactManifest(array $suppliedManifest, mixed $recordedManifest, mixed $recordedDigest, array $recordedRefs): array;
}
