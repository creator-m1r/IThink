<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use DateTimeImmutable;
use DateTimeZone;
use Throwable;

/**
 * AL-AR04-258 — fail-closed controlled independent replay executor.
 *
 * AL-182 remains the only event ledger. AUTHORIZATION_RECORDED is used as the
 * atomic one-time permit-consumption event; RUN_STARTED is appended only after
 * the trusted backend confirms that a process was actually created.
 *
 * This class deliberately contains no shell invocation, PHP eval, package
 * installation, network client, or home-grown sandbox. Deployment must inject
 * independently trusted clock, approval/revocation verifier, target identity
 * verifier, isolation backend and artifact store. Missing adapters fail closed.
 *
 * A consumed permit is never restored. If a crash leaves launch/completion
 * uncertain, the run becomes AMBIGUOUS and must be reconciled by an operator;
 * this executor never retries it automatically.
 */
final class ControlledReplayExecutor
{
    public const VERSION = 'AL-AR04-258-PHP-0.1.0';
    public const SCHEMA_ID = 'ithink.controlled-replay-execution';
    public const SCHEMA_VERSION = '1.0.0';

    public function __construct(
        private readonly ExperimentEventLedger $ledger,
        private readonly ReplayApprovalTrustVerifier $approvalVerifier,
        private readonly ReplayTrustedClock $clock,
        private readonly ReplayTargetIdentityVerifier $targetVerifier,
        private readonly ReplayIsolationBackend $backend,
        private readonly ReplayArtifactStore $artifactStore
    ) {
    }

    /**
     * @param array<string,mixed> $input
     * Required: replay_request, admission_report, target_manifest,
     * source_bundle, approval_record, expected_executor_id.
     * The caller supplies immutable source evidence; the executor re-runs
     * AL-255 and AL-256 rather than trusting caller-provided status flags.
     * @return array<string,mixed>
     */
    public function execute(array $input): array
    {
        foreach ([
            'replay_request', 'admission_report', 'target_manifest',
            'source_bundle', 'approval_record', 'expected_executor_id',
        ] as $field) {
            if (!array_key_exists($field, $input)) {
                return $this->failure('AL258_REQUIRED_FIELD_MISSING', ['field' => $field]);
            }
        }

        $request = $input['replay_request'];
        $report = $input['admission_report'];
        $manifest = $input['target_manifest'];
        $bundle = $input['source_bundle'];
        $approval = $input['approval_record'];
        $executorId = $input['expected_executor_id'];
        if (!is_array($request) || !is_array($report) || !is_array($manifest)
            || !is_array($bundle) || !is_array($approval)
            || !is_string($executorId) || trim($executorId) === '') {
            return $this->failure('AL258_INPUT_SHAPE_INVALID');
        }

        $experimentId = $request['experiment_id'] ?? null;
        if (!is_string($experimentId) || trim($experimentId) === '') {
            return $this->failure('AL258_EXPERIMENT_ID_INVALID');
        }

        // Rebuild request and admission report from source evidence. A valid
        // self-digest alone is not accepted as authenticated provenance.
        $prepared = (new IndependentReplayPreparation())->prepare($bundle);
        if (($prepared['status'] ?? null) !== 'AL255_REPLAY_REQUEST_READY') {
            return $this->failure('AL258_AL255_REPREPARATION_FAILED', [
                'source_status' => $prepared['status'] ?? null,
                'source_result' => $prepared,
            ]);
        }
        $rebuiltRequest = $prepared['request'] ?? null;
        if (!is_array($rebuiltRequest) || !$this->sameDigest($rebuiltRequest, $request, 'request_sha256')) {
            return $this->failure('AL258_REQUEST_RECONSTRUCTION_MISMATCH');
        }

        $rebuiltAdmission = (new ReplayNodeAdmissionGate())->assess([
            'request' => $request,
            'source_bundle' => $bundle,
            'target_manifest' => $manifest,
        ]);
        if (($rebuiltAdmission['admission_status'] ?? null) !== 'HUMAN_REVIEW_REQUIRED'
            || !$this->sameDigest($rebuiltAdmission, $report, 'report_sha256')) {
            return $this->failure('AL258_AL256_REASSESSMENT_FAILED', [
                'admission_status' => $rebuiltAdmission['admission_status'] ?? null,
            ]);
        }

        $requestDigest = $this->digest($request, 'request_sha256');
        $reportDigest = $this->digest($report, 'report_sha256');
        $manifestDigest = $this->canonicalDigest($manifest);
        if ($requestDigest === null || $reportDigest === null || $manifestDigest === null) {
            return $this->failure('AL258_INPUT_DIGEST_INVALID');
        }

        $decision = $approval['decision'] ?? null;
        if (!is_array($decision)
            || ($approval['schema_id'] ?? null) !== HumanApprovalRecord::SCHEMA_ID
            || ($approval['approval_status'] ?? null) !== 'APPROVED_REVOCATION_UNCHECKED'
            || ($approval['execution_authorized'] ?? null) !== false
            || ($approval['execution_performed'] ?? null) !== false
            || ($decision['decision'] ?? null) !== 'APPROVE'
            || ($decision['action'] ?? null) !== 'INDEPENDENT_REPLAY_ONCE'
            || ($decision['max_attempts'] ?? null) !== 1
            || ($decision['experiment_id'] ?? null) !== $experimentId
            || ($decision['workflow_id'] ?? null) !== ($request['workflow']['workflow_id'] ?? null)
            || ($decision['workflow_sha256'] ?? null) !== ($request['workflow']['definition_sha256'] ?? null)
            || ($decision['target_environment_id'] ?? null) !== ($manifest['environment_id'] ?? null)
            || !hash_equals($requestDigest, (string) ($decision['request_sha256'] ?? ''))
            || !hash_equals($reportDigest, (string) ($decision['admission_report_sha256'] ?? ''))
            || !hash_equals($manifestDigest, (string) ($decision['target_manifest_sha256'] ?? ''))) {
            return $this->failure('AL258_APPROVAL_BINDING_INVALID');
        }

        $integrity = $this->ledger->verifyIntegrity($experimentId);
        if (($integrity['status'] ?? null) !== 'AL182_INTEGRITY_VERIFIED_LOCAL') {
            return $this->failure('AL258_LEDGER_INTEGRITY_NOT_VERIFIED', [
                'ledger_status' => $integrity['status'] ?? null,
            ]);
        }
        $history = $this->ledger->loadEvents($experimentId);
        if (($history['status'] ?? null) !== 'AL182_EVENTS_LOADED') {
            return $this->failure('AL258_LEDGER_READ_FAILED');
        }
        $approvalEvent = $this->findApprovalEvent($history['events'], $decision);
        if ($approvalEvent === null) {
            return $this->failure('AL258_APPROVAL_NOT_FOUND_IN_AL182');
        }
        $approvalRecord = $approvalEvent['approval_record'] ?? null;
        $recordedApprovalDigest = is_array($approvalRecord) ? $this->canonicalDigest($approvalRecord) : null;
        $suppliedApprovalDigest = $this->canonicalDigest($approval);
        if (!is_array($approvalRecord)
            || $recordedApprovalDigest === null
            || $suppliedApprovalDigest === null
            || !hash_equals((string) ($approvalEvent['approval_record_sha256'] ?? ''), $recordedApprovalDigest)
            || !hash_equals($recordedApprovalDigest, $suppliedApprovalDigest)
            || !hash_equals(
                (string) ($approvalEvent['nonce'] ?? ''),
                (string) ($decision['nonce'] ?? '')
            )) {
            return $this->failure('AL258_RECORDED_APPROVAL_INTEGRITY_INVALID');
        }

        $clock = $this->clock->trustedNow();
        if (($clock['status'] ?? null) !== 'TRUSTED'
            || !is_string($clock['utc'] ?? null)
            || !$this->validTimestamp($clock['utc'])
            || !is_string($clock['attestation_ref'] ?? null)
            || trim($clock['attestation_ref']) === '') {
            return $this->failure('AL258_TRUSTED_TIME_UNAVAILABLE');
        }
        if (!$this->withinWindow($decision, $clock['utc'])) {
            return $this->failure('AL258_APPROVAL_EXPIRED_OR_NOT_YET_VALID');
        }

        $approvalVerification = $this->approvalVerifier->verifyRecordedApproval(
            $approvalRecord,
            $clock
        );
        if (($approvalVerification['status'] ?? null) !== 'VALID'
            || ($approvalVerification['certificate_signature_verified'] ?? null) !== true
            || ($approvalVerification['decision_signature_verified'] ?? null) !== true
            || ($approvalVerification['certificate_revocation_checked'] ?? null) !== true
            || ($approvalVerification['certificate_revocation_status'] ?? null) !== 'NOT_REVOKED') {
            return $this->failure('AL258_APPROVAL_TRUST_OR_REVOCATION_FAILED', [
                'verification' => $approvalVerification,
            ]);
        }

        $targetIdentity = $this->targetVerifier->attestTarget($manifest, $manifestDigest);
        if (($targetIdentity['status'] ?? null) !== 'AUTHENTICATED'
            || ($targetIdentity['environment_id'] ?? null) !== ($manifest['environment_id'] ?? null)
            || !hash_equals($manifestDigest, (string) ($targetIdentity['manifest_sha256'] ?? ''))
            || ($targetIdentity['executor_id'] ?? null) !== $executorId) {
            return $this->failure('AL258_TARGET_IDENTITY_NOT_AUTHENTICATED', [
                'target_attestation' => $targetIdentity,
            ]);
        }

        $isolation = $this->backend->prepareIsolation([
            'experiment_id' => $experimentId,
            'request_sha256' => $requestDigest,
            'admission_report_sha256' => $reportDigest,
            'target_manifest_sha256' => $manifestDigest,
            'workflow' => $request['workflow'] ?? null,
            'replay_plan' => $bundle['replay_plan'] ?? null,
            'target_attestation' => $targetIdentity,
        ]);
        if (($isolation['status'] ?? null) !== 'ISOLATION_READY'
            || ($isolation['network_denied'] ?? null) !== true
            || ($isolation['host_filesystem_read_only'] ?? null) !== true
            || ($isolation['process_tree_contained'] ?? null) !== true
            || ($isolation['resource_limits_enforced'] ?? null) !== true
            || ($isolation['attestation_verified'] ?? null) !== true
            || !is_string($isolation['isolation_id'] ?? null)
            || trim($isolation['isolation_id']) === '') {
            return $this->failure('AL258_ISOLATION_NOT_PROVEN', ['isolation' => $isolation]);
        }

        // Refresh the ledger immediately before consumption. The nonce and
        // decision ID are single-use across all replay attempts for this experiment.
        $freshIntegrity = $this->ledger->verifyIntegrity($experimentId);
        $freshHistory = $this->ledger->loadEvents($experimentId);
        if (($freshIntegrity['status'] ?? null) !== 'AL182_INTEGRITY_VERIFIED_LOCAL'
            || ($freshHistory['status'] ?? null) !== 'AL182_EVENTS_LOADED') {
            return $this->failure('AL258_LEDGER_REFRESH_FAILED');
        }
        if ($this->permitAlreadyConsumed($freshHistory['events'], $decision)) {
            return $this->failure('AL258_PERMIT_ALREADY_CONSUMED');
        }

        $consumptionEventId = 'AL258-CONSUME-' . substr(hash('sha256', (string) $decision['decision_id']), 0, 24);
        $consume = $this->ledger->appendEvent(
            $experimentId,
            (string) $freshIntegrity['head_hash'],
            $consumptionEventId,
            'AUTHORIZATION_RECORDED',
            $clock['utc'],
            $clock['utc'],
            $executorId,
            'Atomically consume one-time AL-257 replay permit before process launch',
            [
                'al258_permit_consumption' => [
                    'schema_id' => self::SCHEMA_ID,
                    'decision_id' => $decision['decision_id'],
                    'nonce' => $decision['nonce'],
                    'approval_record_sha256' => $this->canonicalDigest($approvalRecord),
                    'request_sha256' => $requestDigest,
                    'admission_report_sha256' => $reportDigest,
                    'target_manifest_sha256' => $manifestDigest,
                    'target_environment_id' => $manifest['environment_id'],
                    'workflow_id' => $decision['workflow_id'],
                    'isolation_id' => $isolation['isolation_id'],
                    'executor_id' => $executorId,
                    'trusted_time_attestation_ref' => $clock['attestation_ref'],
                    'revocation_evidence_ref' => $approvalVerification['revocation_evidence_ref'] ?? null,
                    'permit_consumed' => true,
                    'process_started' => false,
                    'automatic_retry_allowed' => false,
                ],
            ],
            []
        );
        if (($consume['status'] ?? null) !== 'AL182_EVENT_APPENDED') {
            return $this->failure('AL258_PERMIT_CONSUMPTION_CAS_FAILED', [
                'ledger_status' => $consume['status'] ?? null,
                'retry_policy' => 'DO_NOT_REUSE_PERMIT; RELOAD_LEDGER_AND_RECONCILE',
            ]);
        }

        // From this point the permit is irreversibly consumed. A crash or
        // uncertain backend response is never repaired by a blind second launch.
        try {
            $launch = $this->backend->launch($isolation['isolation_id'], $request, $bundle);
        } catch (Throwable $error) {
            return $this->ambiguous($experimentId, $executorId, $decision, $consume, 'BACKEND_LAUNCH_EXCEPTION', $error::class);
        }
        if (($launch['status'] ?? null) !== 'PROCESS_STARTED'
            || !is_string($launch['process_id'] ?? null)
            || trim($launch['process_id']) === '') {
            if (($launch['status'] ?? null) === 'NOT_STARTED_CONFIRMED') {
                $abortEvent = $this->appendRunAborted(
                    $experimentId, $executorId, $clock['utc'], $decision, $consume,
                    'BACKEND_CONFIRMED_NOT_STARTED'
                );
                if (($abortEvent['status'] ?? null) !== 'AL182_EVENT_APPENDED') {
                    return $this->ambiguous(
                        $experimentId, $executorId, $decision, $consume,
                        'CONFIRMED_NOT_STARTED_BUT_ABORT_EVENT_APPEND_FAILED', null
                    );
                }
                return $this->failure('AL258_LAUNCH_NOT_STARTED_PERMIT_BURNED');
            }
            return $this->ambiguous($experimentId, $executorId, $decision, $consume, 'LAUNCH_STATE_UNKNOWN', null);
        }

        $startedAt = is_string($launch['started_at'] ?? null) && $this->validTimestamp($launch['started_at'])
            ? $launch['started_at'] : $clock['utc'];
        $startEvent = $this->appendAfterHead(
            $experimentId,
            'RUN_STARTED',
            'AL258-START-' . substr(hash('sha256', (string) $decision['decision_id']), 0, 24),
            $startedAt,
            $executorId,
            'Trusted isolation backend confirmed process creation',
            [
                'al258_run' => [
                    'decision_id' => $decision['decision_id'],
                    'process_id' => $launch['process_id'],
                    'isolation_id' => $isolation['isolation_id'],
                    'permit_consumption_event_hash' => $consume['event']['event_hash'] ?? null,
                    'process_started' => true,
                    'automatic_retry_allowed' => false,
                ],
            ]
        );
        if (($startEvent['status'] ?? null) !== 'AL182_EVENT_APPENDED') {
            return $this->ambiguous($experimentId, $executorId, $decision, $consume, 'RUN_STARTED_EVENT_APPEND_FAILED_AFTER_LAUNCH', null);
        }

        try {
            $outcome = $this->backend->await($isolation['isolation_id'], $launch['process_id']);
        } catch (Throwable $error) {
            return $this->ambiguous($experimentId, $executorId, $decision, $consume, 'PROCESS_OUTCOME_EXCEPTION', $error::class);
        }
        if (!in_array($outcome['status'] ?? null, ['SUCCEEDED', 'FAILED', 'ABORTED'], true)) {
            return $this->ambiguous($experimentId, $executorId, $decision, $consume, 'PROCESS_OUTCOME_UNKNOWN', null);
        }

        $artifacts = $this->artifactStore->collectExecutionArtifacts(
            $isolation['isolation_id'],
            $launch['process_id'],
            $outcome
        );
        if (($artifacts['status'] ?? null) !== 'ARTIFACTS_SEALED'
            || !is_array($artifacts['artifact_refs'] ?? null)
            || !array_is_list($artifacts['artifact_refs'])) {
            return $this->ambiguous($experimentId, $executorId, $decision, $consume, 'ARTIFACT_COLLECTION_UNVERIFIED', null);
        }

        $finalClock = $this->clock->trustedNow();
        if (($finalClock['status'] ?? null) !== 'TRUSTED'
            || !is_string($finalClock['utc'] ?? null)
            || !$this->validTimestamp($finalClock['utc'])
            || !is_string($finalClock['attestation_ref'] ?? null)
            || trim($finalClock['attestation_ref']) === '') {
            return $this->ambiguous(
                $experimentId, $executorId, $decision, $consume,
                'TRUSTED_TIME_LOST_DURING_FINALIZATION', null
            );
        }
        $eventType = ($outcome['status'] === 'SUCCEEDED') ? 'RUN_COMPLETED' : 'RUN_ABORTED';
        $finalEvent = $this->appendAfterHead(
            $experimentId,
            $eventType,
            'AL258-FINAL-' . substr(hash('sha256', (string) $decision['decision_id']), 0, 24),
            $finalClock['utc'],
            $executorId,
            'Controlled replay reached a backend-reported terminal state',
            [
                'al258_run' => [
                    'decision_id' => $decision['decision_id'],
                    'process_id' => $launch['process_id'],
                    'backend_outcome' => $outcome,
                    'artifact_manifest' => $artifacts['manifest'] ?? null,
                    'artifact_manifest_sha256' => $artifacts['manifest_sha256'] ?? null,
                    'final_time_attestation_ref' => $finalClock['attestation_ref'],
                    'execution_result' => $outcome['status'],
                    'reproduction_established' => false,
                    'knowledge_promoted' => false,
                ],
            ],
            $artifacts['artifact_refs']
        );
        if (($finalEvent['status'] ?? null) !== 'AL182_EVENT_APPENDED') {
            return $this->ambiguous($experimentId, $executorId, $decision, $consume, 'FINAL_EVENT_APPEND_FAILED', null);
        }

        return [
            'status' => 'AL258_REPLAY_TERMINAL_EVENT_RECORDED',
            'execution_id' => $decision['decision_id'],
            'backend_outcome' => $outcome['status'],
            'permit_consumed' => true,
            'process_started' => true,
            'automatic_retry_allowed' => false,
            'reproduction_established' => false,
            'knowledge_promoted' => false,
            'consumption_event' => $consume['event'],
            'start_event' => $startEvent['event'],
            'final_event' => $finalEvent['event'],
            'artifact_manifest' => $artifacts['manifest'] ?? null,
            'artifact_manifest_sha256' => $artifacts['manifest_sha256'] ?? null,
        ];
    }

    private function appendAfterHead(
        string $experimentId,
        string $eventType,
        string $eventId,
        string $at,
        string $actor,
        string $reason,
        array $payload,
        array $artifactRefs = []
    ): array {
        $integrity = $this->ledger->verifyIntegrity($experimentId);
        if (($integrity['status'] ?? null) !== 'AL182_INTEGRITY_VERIFIED_LOCAL') {
            return ['status' => 'AL258_LEDGER_INTEGRITY_FAILED'];
        }
        return $this->ledger->appendEvent(
            $experimentId, (string) $integrity['head_hash'], $eventId,
            $eventType, $at, $at, $actor, $reason, $payload, $artifactRefs
        );
    }

    private function appendRunAborted(
        string $experimentId, string $actor, string $at, array $decision,
        array $consume, string $reason
    ): array {
        return $this->appendAfterHead(
            $experimentId, 'RUN_ABORTED',
            'AL258-ABORT-' . substr(hash('sha256', (string) $decision['decision_id']), 0, 24),
            $at, $actor, $reason,
            ['al258_run' => [
                'decision_id' => $decision['decision_id'],
                'permit_consumed' => true,
                'process_started' => false,
                'execution_result' => 'NOT_STARTED_CONFIRMED',
                'automatic_retry_allowed' => false,
            ]]
        );
    }

    private function ambiguous(
        string $experimentId, string $actor, array $decision, array $consume,
        string $reason, ?string $exceptionType
    ): array {
        return [
            'status' => 'AL258_EXECUTION_OUTCOME_AMBIGUOUS',
            'reason' => $reason,
            'exception_type' => $exceptionType,
            'experiment_id' => $experimentId,
            'decision_id' => $decision['decision_id'] ?? null,
            'permit_consumed' => true,
            'process_started' => 'UNKNOWN',
            'automatic_retry_allowed' => false,
            'required_recovery' => 'INDEPENDENT_BACKEND_RECONCILIATION; NEVER_RELAUNCH_FROM_THIS_RECORD',
            'consumption_event' => $consume['event'] ?? null,
        ];
    }

    private function findApprovalEvent(array $events, array $decision): ?array
    {
        foreach ($events as $event) {
            $event = $this->normalizeArray($event);
            if (!is_array($event) || ($event['event_type'] ?? null) !== 'REVIEW_DECISION_RECORDED') {
                continue;
            }
            $payload = $event['payload'] ?? [];
            $payload = is_object($payload) ? get_object_vars($payload) : $payload;
            $record = is_array($payload) ? ($payload['approval_record'] ?? null) : null;
            $record = $this->normalizeArray($record);
            $claims = is_array($record) ? ($record['decision'] ?? null) : null;
            $claims = is_object($claims) ? get_object_vars($claims) : $claims;
            if (is_array($claims)
                && ($claims['decision_id'] ?? null) === ($decision['decision_id'] ?? null)
                && ($claims['nonce'] ?? null) === ($decision['nonce'] ?? null)) {
                return [
                    'approval_record' => $record,
                    'approval_record_sha256' => $payload['approval_record_sha256'] ?? null,
                    'nonce' => $payload['nonce'] ?? null,
                    'event_id' => $event['event_id'] ?? null,
                    'event_hash' => $event['event_hash'] ?? null,
                ];
            }
        }
        return null;
    }

    private function normalizeArray(mixed $value): mixed
    {
        if (is_object($value)) {
            $value = get_object_vars($value);
        }
        if (!is_array($value)) {
            return $value;
        }
        foreach ($value as $key => $entry) {
            $value[$key] = $this->normalizeArray($entry);
        }
        return $value;
    }

    private function permitAlreadyConsumed(array $events, array $decision): bool
    {
        foreach ($events as $event) {
            $event = is_object($event) ? get_object_vars($event) : $event;
            if (!is_array($event)) {
                continue;
            }
            $payload = $event['payload'] ?? [];
            $payload = is_object($payload) ? get_object_vars($payload) : $payload;
            $consumption = is_array($payload) ? ($payload['al258_permit_consumption'] ?? null) : null;
            $consumption = is_object($consumption) ? get_object_vars($consumption) : $consumption;
            if (is_array($consumption)
                && (($consumption['decision_id'] ?? null) === ($decision['decision_id'] ?? null)
                    || ($consumption['nonce'] ?? null) === ($decision['nonce'] ?? null))) {
                return true;
            }
        }
        return false;
    }

    private function sameDigest(array $a, array $b, string $field): bool
    {
        $left = $this->digest($a, $field);
        $right = $this->digest($b, $field);
        return $left !== null && $right !== null && hash_equals($left, $right);
    }

    private function digest(array $value, string $field): ?string
    {
        $digest = $value[$field] ?? null;
        if (!is_string($digest) || preg_match('/^[a-f0-9]{64}$/', $digest) !== 1) {
            return null;
        }
        $body = $value;
        unset($body[$field]);
        try {
            return hash_equals($digest, hash('sha256', ReplayPlanValidator::canonicalJson($body)))
                ? $digest : null;
        } catch (Throwable) {
            return null;
        }
    }

    private function canonicalDigest(array $value): ?string
    {
        try {
            return hash('sha256', ReplayPlanValidator::canonicalJson($value));
        } catch (Throwable) {
            return null;
        }
    }

    private function withinWindow(array $decision, string $now): bool
    {
        try {
            $current = new DateTimeImmutable($now);
            $issued = new DateTimeImmutable((string) ($decision['issued_at'] ?? ''));
            $expires = new DateTimeImmutable((string) ($decision['expires_at'] ?? ''));
            return $current >= $issued && $current <= $expires
                && ($expires->getTimestamp() - $issued->getTimestamp()) <= HumanApprovalRecord::MAX_APPROVAL_TTL_SECONDS;
        } catch (Throwable) {
            return false;
        }
    }

    private function validTimestamp(string $value): bool
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $value) === 1;
    }

    private function failure(string $error, array $details = []): array
    {
        return [
            'status' => 'AL258_EXECUTION_BLOCKED',
            'error' => $error,
            'details' => $details,
            'permit_consumed' => false,
            'process_started' => false,
            'automatic_retry_allowed' => false,
            'execution_authorized' => false,
            'reproduction_established' => false,
            'knowledge_promoted' => false,
        ];
    }
}

/** Deployment-owned cryptographic and revocation verification. */
interface ReplayApprovalTrustVerifier
{
    /** @param array<string,mixed> $approvalRecord @param array<string,mixed> $trustedClock */
    public function verifyRecordedApproval(array $approvalRecord, array $trustedClock): array;
}

/** Must be backed by authenticated monotonic/trusted time, not PHP system time alone. */
interface ReplayTrustedClock
{
    /** @return array<string,mixed> status=TRUSTED, utc, attestation_ref */
    public function trustedNow(): array;
}

/** Must attest the actual host/node identity, not merely echo the manifest. */
interface ReplayTargetIdentityVerifier
{
    /** @param array<string,mixed> $manifest */
    public function attestTarget(array $manifest, string $manifestSha256): array;
}

/**
 * Trusted isolation provider. prepareIsolation must prove containment before
 * launch; launch must return PROCESS_STARTED only after OS-level confirmation.
 * await must distinguish known terminal states from UNKNOWN.
 */
interface ReplayIsolationBackend
{
    public function prepareIsolation(array $specification): array;
    public function launch(string $isolationId, array $request, array $sourceBundle): array;
    public function await(string $isolationId, string $processId): array;
}

/** Stores immutable logs, outputs and the final artifact manifest. */
interface ReplayArtifactStore
{
    public function collectExecutionArtifacts(string $isolationId, string $processId, array $outcome): array;
}
