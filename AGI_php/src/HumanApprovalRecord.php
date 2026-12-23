<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use DateTimeImmutable;
use DateTimeZone;
use Throwable;

/**
 * AL-257 — cryptographically verifies and records one narrowly scoped human
 * review decision. The trust-anchor public key is pinned by deployment
 * configuration; it is never accepted from the approval request itself.
 *
 * The class does not authenticate a person from a display name. It verifies
 * an Ed25519 certificate chain rooted in the pinned trust anchor, checks the
 * certificate's explicit role/permission/scope, verifies the signed decision,
 * and appends the decision to the existing AL-182 ledger with CAS semantics.
 *
 * An APPROVE decision is human approval only. It does NOT authorize execution;
 * AL-258 must independently verify and atomically consume the one-time permit.
 * No SQL schema, key generation, signing, key enrollment, or key revocation
 * service is implemented here.
 */
final class HumanApprovalRecord
{
    public const VERSION = 'AL-257-PHP-0.1.0';
    public const SCHEMA_ID = 'ithink.human-approval-record';
    public const SCHEMA_VERSION = '1.0.0';
    public const MAX_APPROVAL_TTL_SECONDS = 900;
    public const MAX_CERTIFICATE_TTL_SECONDS = 7776000;
    public const REQUIRED_ROLE = 'REPLAY_APPROVER';
    public const REQUIRED_PERMISSION = 'ithink.replay.approve';
    public const APPROVED_ACTION = 'INDEPENDENT_REPLAY_ONCE';

    private readonly string $trustAnchorPublicKey;

    public function __construct(
        private readonly ExperimentEventLedger $ledger,
        string $trustAnchorPublicKeyBase64
    ) {
        if (!function_exists('sodium_crypto_sign_verify_detached')
            || !defined('SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES')
            || !defined('SODIUM_CRYPTO_SIGN_BYTES')) {
            throw new \RuntimeException('AL257_SODIUM_UNAVAILABLE');
        }
        $decoded = base64_decode($trustAnchorPublicKeyBase64, true);
        if (!is_string($decoded) || strlen($decoded) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES) {
            throw new \InvalidArgumentException('AL257_TRUST_ANCHOR_KEY_INVALID');
        }
        $this->trustAnchorPublicKey = $decoded;
    }

    /**
     * Required input:
     * admission_report, replay_request, signer_certificate, decision_envelope.
     *
     * signer_certificate = {claims: object, signature_base64: string}
     * decision_envelope  = {claims: object, signature_base64: string}
     *
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function verifyAndRecord(array $input): array
    {
        if (!function_exists('sodium_crypto_sign_verify_detached')) {
            return $this->failure('AL257_SODIUM_UNAVAILABLE');
        }
        foreach (['admission_report', 'replay_request', 'signer_certificate', 'decision_envelope'] as $field) {
            if (!array_key_exists($field, $input)) {
                return $this->failure('AL257_REQUIRED_FIELD_MISSING', ['field' => $field]);
            }
        }

        $report = $input['admission_report'];
        $request = $input['replay_request'];
        $certificate = $input['signer_certificate'];
        $decisionEnvelope = $input['decision_envelope'];
        if (!is_array($report) || !is_array($request)
            || !is_array($certificate) || !is_array($decisionEnvelope)) {
            return $this->failure('AL257_INPUT_SHAPE_INVALID');
        }

        $reportDigest = $this->verifyAdmissionReport($report, $request);
        if (($reportDigest['status'] ?? null) !== 'VALID') {
            return $this->failure('AL257_ADMISSION_REPORT_NOT_VERIFIED', $reportDigest);
        }
        $requestDigest = $reportDigest['request_sha256'];
        $reportSha256 = $reportDigest['report_sha256'];
        $targetDigest = $reportDigest['target_manifest_sha256'];
        $targetEnvironmentId = $reportDigest['target_environment_id'];

        $certificateResult = $this->verifyCertificate($certificate);
        if (($certificateResult['status'] ?? null) !== 'VALID') {
            return $this->failure('AL257_SIGNER_CERTIFICATE_NOT_TRUSTED', $certificateResult);
        }
        $certificateClaims = $certificateResult['claims'];

        $decisionClaims = $decisionEnvelope['claims'] ?? null;
        $decisionSignature = $this->decodeSignature($decisionEnvelope['signature_base64'] ?? null);
        if (!is_array($decisionClaims) || array_is_list($decisionClaims) || $decisionSignature === null
            || !$this->hasExactKeys($decisionClaims, [
                'schema_id', 'schema_version', 'decision_id', 'subject_id', 'key_id',
                'decision', 'issued_at', 'expires_at', 'nonce', 'reason',
                'request_sha256', 'admission_report_sha256', 'target_manifest_sha256',
                'target_environment_id', 'experiment_id', 'workflow_id', 'workflow_sha256',
                'action', 'max_attempts',
            ])) {
            return $this->failure('AL257_DECISION_ENVELOPE_INVALID');
        }
        try {
            $decisionBytes = ReplayPlanValidator::canonicalJson($decisionClaims);
        } catch (Throwable) {
            return $this->failure('AL257_DECISION_CANONICALIZATION_FAILED');
        }
        $signerPublicKey = base64_decode((string) ($certificateClaims['public_key_base64'] ?? ''), true);
        if (!is_string($signerPublicKey) || strlen($signerPublicKey) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES
            || !sodium_crypto_sign_verify_detached($decisionSignature, $decisionBytes, $signerPublicKey)) {
            return $this->failure('AL257_DECISION_SIGNATURE_INVALID');
        }

        if (!in_array($decisionClaims['decision'] ?? null, $report['approval_request']['allowed_decisions'], true)) {
            return $this->failure('AL257_DECISION_NOT_ALLOWED_BY_ADMISSION_REPORT');
        }

        $scope = $this->verifyDecisionScope(
            $decisionClaims,
            $certificateClaims,
            $request,
            $requestDigest,
            $reportSha256,
            $targetDigest,
            $targetEnvironmentId
        );
        if (($scope['status'] ?? null) !== 'VALID') {
            return $this->failure('AL257_DECISION_SCOPE_OR_POLICY_REJECTED', $scope);
        }

        $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $timeCheck = $this->verifyDecisionTime($decisionClaims, $certificateClaims, $now);
        if (($timeCheck['status'] ?? null) !== 'VALID') {
            return $this->failure('AL257_DECISION_TIME_INVALID', $timeCheck);
        }

        $experimentId = (string) $request['experiment_id'];
        $integrity = $this->ledger->verifyIntegrity($experimentId);
        if (($integrity['status'] ?? null) !== 'AL182_INTEGRITY_VERIFIED_LOCAL') {
            return $this->failure('AL257_EVENT_LEDGER_INTEGRITY_NOT_VERIFIED', [
                'ledger_status' => $integrity['status'] ?? null,
                'errors' => $integrity['errors'] ?? [],
            ]);
        }
        $history = $this->ledger->loadEvents($experimentId);
        if (($history['status'] ?? null) !== 'AL182_EVENTS_LOADED') {
            return $this->failure('AL257_EVENT_LEDGER_READ_FAILED');
        }
        $nonce = (string) $decisionClaims['nonce'];
        foreach ($history['events'] as $event) {
            $eventData = is_object($event) ? get_object_vars($event) : (is_array($event) ? $event : []);
            $payload = $eventData['payload'] ?? null;
            $payloadData = is_object($payload) ? get_object_vars($payload) : (is_array($payload) ? $payload : []);
            $approvalRecord = $payloadData['approval_record'] ?? null;
            $approvalRecordData = is_object($approvalRecord)
                ? get_object_vars($approvalRecord)
                : (is_array($approvalRecord) ? $approvalRecord : []);
            $recordedDecision = $approvalRecordData['decision'] ?? null;
            $recordedDecisionData = is_object($recordedDecision)
                ? get_object_vars($recordedDecision)
                : (is_array($recordedDecision) ? $recordedDecision : []);
            $directDecision = $payloadData['decision'] ?? null;
            $directDecisionData = is_object($directDecision)
                ? get_object_vars($directDecision)
                : (is_array($directDecision) ? $directDecision : []);
            $recordedNonce = $recordedDecisionData['nonce']
                ?? $directDecisionData['nonce']
                ?? $payloadData['nonce']
                ?? null;
            if (($eventData['event_type'] ?? null) === 'REVIEW_DECISION_RECORDED'
                && is_string($recordedNonce) && hash_equals($recordedNonce, $nonce)) {
                return $this->failure('AL257_DECISION_NONCE_ALREADY_USED', [
                    'event_id' => $eventData['event_id'] ?? null,
                ]);
            }
        }

        $decision = (string) $decisionClaims['decision'];
        $approvalStatus = match ($decision) {
            'APPROVE' => 'APPROVED_REVOCATION_UNCHECKED',
            'REJECT' => 'REJECTED_REVOCATION_UNCHECKED',
            'REQUEST_MORE_EVIDENCE' => 'MORE_EVIDENCE_REQUIRED_REVOCATION_UNCHECKED',
            default => 'INVALID',
        };
        $record = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => self::SCHEMA_VERSION,
            'component_version' => self::VERSION,
            'decision' => $decisionClaims,
            'decision_signature_base64' => $decisionEnvelope['signature_base64'],
            'signer_certificate' => $certificate,
            'trust_anchor_fingerprint_sha256' => hash('sha256', $this->trustAnchorPublicKey),
            'verification' => [
                'signature_algorithm' => 'Ed25519',
                'certificate_signature_verified' => true,
                'decision_signature_verified' => true,
                'trust_anchor_pinned' => true,
                'signer_role_and_permission_verified' => true,
                'scope_binding_verified' => true,
                'time_window_verified' => true,
                'ledger_integrity_verified_before_append' => true,
                'certificate_revocation_checked' => false,
                'trusted_time_source_authenticated' => false,
                'admission_report_provenance_authenticated' => false,
            ],
            'approval_status' => $approvalStatus,
            'execution_authorized' => false,
            'execution_performed' => false,
            'replay_attempted' => false,
        ];
        try {
            $recordDigest = hash('sha256', ReplayPlanValidator::canonicalJson($record));
        } catch (Throwable) {
            return $this->failure('AL257_RECORD_CANONICALIZATION_FAILED');
        }

        $append = $this->ledger->appendEvent(
            $experimentId,
            (string) $integrity['head_hash'],
            (string) $decisionClaims['decision_id'],
            'REVIEW_DECISION_RECORDED',
            (string) $decisionClaims['issued_at'],
            $now->format('Y-m-d\TH:i:s\Z'),
            (string) $decisionClaims['subject_id'],
            (string) $decisionClaims['reason'],
            [
                'approval_record' => $record,
                'approval_record_sha256' => $recordDigest,
                'nonce' => $nonce,
                'request_sha256' => $requestDigest,
                'admission_report_sha256' => $reportSha256,
                'target_manifest_sha256' => $targetDigest,
                'target_environment_id' => $targetEnvironmentId,
            ],
            []
        );
        if (($append['status'] ?? null) !== 'AL182_EVENT_APPENDED') {
            return $this->failure('AL257_DECISION_APPEND_FAILED', [
                'ledger_status' => $append['status'] ?? null,
                'ledger_error' => $append['error'] ?? null,
                'retry_policy' => 'RELOAD_AND_REVERIFY_ALL_INPUTS; NEVER_REUSE_STALE_HEAD',
            ]);
        }

        return [
            'status' => 'AL257_HUMAN_DECISION_RECORDED',
            'approval_record' => $record,
            'approval_record_sha256' => $recordDigest,
            'event' => $append['event'],
            'event_head_hash' => $append['head_hash'],
            'event_count' => $append['event_count'],
            'human_approval_status' => $approvalStatus,
            'execution_authorized' => false,
            'execution_performed' => false,
            'replay_attempted' => false,
            'nonce_consumed_in_event_history' => true,
            'certificate_revocation_status' => 'UNKNOWN_NOT_CHECKED',
            'trusted_time_source_status' => 'DEPLOYMENT_TRUST_REQUIRED',
            'admission_report_provenance_status' => 'DIGEST_VERIFIED_ORIGIN_NOT_AUTHENTICATED',
            'claims' => [
                'signer_certificate_chain_verified' => true,
                'human_decision_signature_verified' => true,
                'decision_scope_bound_to_exact_request' => true,
                'decision_scope_bound_to_exact_admission_report' => true,
                'decision_scope_bound_to_exact_target_manifest' => true,
                'human_approval_recorded' => true,
                'certificate_revocation_verified' => false,
                'trusted_time_source_authenticated' => false,
                'admission_report_provenance_authenticated' => false,
                'executor_authorized' => false,
                'workflow_executed' => false,
                'reproduction_established' => false,
            ],
        ];
    }

    /** @return array<string,mixed> */
    private function verifyAdmissionReport(array $report, array $request): array
    {
        if (($report['schema_id'] ?? null) !== ReplayNodeAdmissionGate::SCHEMA_ID
            || ($report['schema_version'] ?? null) !== ReplayNodeAdmissionGate::SCHEMA_VERSION
            || ($report['status'] ?? null) !== 'AL256_ADMISSION_ASSESSED'
            || !is_array($report['approval_request']['allowed_decisions'] ?? null)
            || !array_is_list($report['approval_request']['allowed_decisions'])
            || ($report['admission_status'] ?? null) !== 'HUMAN_REVIEW_REQUIRED'
            || ($report['human_approval']['required'] ?? null) !== true
            || ($report['human_approval']['authorization_granted'] ?? null) !== false
            || ($report['human_approval']['signature_verified'] ?? null) !== false
            || ($report['claims']['human_authorization_granted'] ?? null) !== false
            || ($report['claims']['workflow_executed'] ?? null) !== false
            || ($report['approval_request']['execution_authorized'] ?? null) !== false) {
            return ['status' => 'INVALID', 'reason' => 'AL256_REPORT_NOT_ELIGIBLE_FOR_HUMAN_APPROVAL'];
        }
        $requestDigest = $request['request_sha256'] ?? null;
        if (!is_string($requestDigest) || preg_match('/^[a-f0-9]{64}$/', $requestDigest) !== 1) {
            return ['status' => 'INVALID', 'reason' => 'REQUEST_DIGEST_MISSING'];
        }
        $requestBody = $request;
        unset($requestBody['request_sha256']);
        $reportBody = $report;
        $reportDigest = $reportBody['report_sha256'] ?? null;
        unset($reportBody['report_sha256']);
        try {
            $calculatedRequestDigest = hash('sha256', ReplayPlanValidator::canonicalJson($requestBody));
            $calculatedReportDigest = hash('sha256', ReplayPlanValidator::canonicalJson($reportBody));
        } catch (Throwable) {
            return ['status' => 'INVALID', 'reason' => 'CANONICALIZATION_FAILED'];
        }
        if (!is_string($reportDigest) || !hash_equals($calculatedReportDigest, $reportDigest)
            || !hash_equals($calculatedRequestDigest, $requestDigest)
            || !hash_equals($requestDigest, (string) ($report['request_sha256'] ?? ''))
            || !hash_equals($requestDigest, (string) ($report['approval_request']['request_sha256'] ?? ''))
            || !hash_equals((string) ($report['target_manifest_sha256'] ?? ''), (string) ($report['approval_request']['target_manifest_sha256'] ?? ''))
            || ($report['target_environment_id'] ?? null) !== ($report['approval_request']['target_environment_id'] ?? null)) {
            return ['status' => 'INVALID', 'reason' => 'REPORT_OR_REQUEST_BINDING_MISMATCH'];
        }
        if (($request['human_approval_required'] ?? null) !== true
            || ($request['execution_authorized'] ?? null) !== false
            || ($request['workflow_executed'] ?? null) !== false
            || ($request['replay_attempted'] ?? null) !== false
            || ($report['claims']['source_request_reverified'] ?? null) !== true) {
            return ['status' => 'INVALID', 'reason' => 'SOURCE_OR_ADMISSION_CLAIMS_INVALID'];
        }
        $workflow = $request['workflow'] ?? null;
        $record = $request['original_record'] ?? null;
        if (!is_array($workflow) || !is_array($record)
            || !is_string($request['experiment_id'] ?? null) || trim($request['experiment_id']) === ''
            || !is_string($workflow['workflow_id'] ?? null) || trim($workflow['workflow_id']) === ''
            || !is_string($workflow['definition_sha256'] ?? null)
            || preg_match('/^[a-f0-9]{64}$/', $workflow['definition_sha256']) !== 1
            || !is_string($record['workflow_id'] ?? null)
            || !is_string($record['workflow_sha256'] ?? null)
            || ($workflow['workflow_id'] ?? null) !== ($record['workflow_id'] ?? null)
            || ($workflow['definition_sha256'] ?? null) !== ($record['workflow_sha256'] ?? null)
            || !is_string($report['target_environment_id'] ?? null)
            || trim($report['target_environment_id']) === ''
            || !is_string($report['target_manifest_sha256'] ?? null)
            || preg_match('/^[a-f0-9]{64}$/', $report['target_manifest_sha256']) !== 1) {
            return ['status' => 'INVALID', 'reason' => 'REQUEST_WORKFLOW_OR_TARGET_BINDING_INVALID'];
        }
        return [
            'status' => 'VALID',
            'request_sha256' => $requestDigest,
            'report_sha256' => $reportDigest,
            'target_manifest_sha256' => $report['target_manifest_sha256'],
            'target_environment_id' => $report['target_environment_id'],
            'experiment_id' => $request['experiment_id'],
            'workflow_id' => $workflow['workflow_id'],
            'workflow_sha256' => $workflow['definition_sha256'],
        ];
    }

    /** @return array<string,mixed> */
    private function verifyCertificate(array $certificate): array
    {
        $claims = $certificate['claims'] ?? null;
        $signature = $this->decodeSignature($certificate['signature_base64'] ?? null);
        if (!is_array($claims) || array_is_list($claims) || $signature === null
            || !$this->hasExactKeys($claims, [
                'schema_id', 'schema_version', 'certificate_id', 'subject_id', 'key_id',
                'public_key_base64', 'roles', 'permissions', 'allowed_experiment_ids',
                'allowed_workflow_ids', 'allowed_target_environment_ids', 'valid_from', 'valid_until',
            ])
            || ($claims['schema_id'] ?? null) !== 'ithink.human-approval-certificate'
            || ($claims['schema_version'] ?? null) !== '1.0.0') {
            return ['status' => 'INVALID', 'reason' => 'CERTIFICATE_ENVELOPE_INVALID'];
        }
        foreach (['valid_from', 'valid_until'] as $timestampField) {
            if (!is_string($claims[$timestampField] ?? null)
                || preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $claims[$timestampField]) !== 1) {
                return ['status' => 'INVALID', 'reason' => 'CERTIFICATE_TIMESTAMP_INVALID:' . $timestampField];
            }
        }
        try {
            $bytes = ReplayPlanValidator::canonicalJson($claims);
        } catch (Throwable) {
            return ['status' => 'INVALID', 'reason' => 'CERTIFICATE_CANONICALIZATION_FAILED'];
        }
        if (!sodium_crypto_sign_verify_detached($signature, $bytes, $this->trustAnchorPublicKey)) {
            return ['status' => 'INVALID', 'reason' => 'CERTIFICATE_ROOT_SIGNATURE_INVALID'];
        }
        foreach (['certificate_id', 'subject_id', 'key_id', 'public_key_base64', 'valid_from', 'valid_until'] as $field) {
            if (!is_string($claims[$field] ?? null) || trim($claims[$field]) === '') {
                return ['status' => 'INVALID', 'reason' => 'CERTIFICATE_FIELD_INVALID:' . $field];
            }
        }
        $publicKey = base64_decode($claims['public_key_base64'], true);
        if (!is_string($publicKey) || strlen($publicKey) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES) {
            return ['status' => 'INVALID', 'reason' => 'CERTIFICATE_PUBLIC_KEY_INVALID'];
        }
        try {
            $certificateFrom = new DateTimeImmutable($claims['valid_from']);
            $certificateUntil = new DateTimeImmutable($claims['valid_until']);
        } catch (Throwable) {
            return ['status' => 'INVALID', 'reason' => 'CERTIFICATE_VALIDITY_PARSE_FAILED'];
        }
        $certificateTtl = $certificateUntil->getTimestamp() - $certificateFrom->getTimestamp();
        if ($certificateTtl < 1 || $certificateTtl > self::MAX_CERTIFICATE_TTL_SECONDS) {
            return ['status' => 'INVALID', 'reason' => 'CERTIFICATE_VALIDITY_RANGE_INVALID'];
        }
        foreach (['roles', 'permissions', 'allowed_experiment_ids', 'allowed_workflow_ids', 'allowed_target_environment_ids'] as $field) {
            if (!is_array($claims[$field] ?? null) || !array_is_list($claims[$field])) {
                return ['status' => 'INVALID', 'reason' => 'CERTIFICATE_SCOPE_INVALID:' . $field];
            }
        }
        if (!in_array(self::REQUIRED_ROLE, $claims['roles'], true)
            || !in_array(self::REQUIRED_PERMISSION, $claims['permissions'], true)) {
            return ['status' => 'INVALID', 'reason' => 'SIGNER_ROLE_OR_PERMISSION_MISSING'];
        }
        return ['status' => 'VALID', 'claims' => $claims];
    }

    /** @return array<string,mixed> */
    private function verifyDecisionScope(
        array $decision,
        array $certificate,
        array $request,
        string $requestDigest,
        string $reportDigest,
        string $targetDigest,
        string $targetEnvironmentId
    ): array {
        $workflow = $request['workflow'];
        $expected = [
            'schema_id' => 'ithink.human-replay-decision',
            'schema_version' => '1.0.0',
            'subject_id' => $certificate['subject_id'],
            'key_id' => $certificate['key_id'],
            'request_sha256' => $requestDigest,
            'admission_report_sha256' => $reportDigest,
            'target_manifest_sha256' => $targetDigest,
            'target_environment_id' => $targetEnvironmentId,
            'experiment_id' => $request['experiment_id'],
            'workflow_id' => $workflow['workflow_id'],
            'workflow_sha256' => $workflow['definition_sha256'],
            'action' => self::APPROVED_ACTION,
            'max_attempts' => 1,
        ];
        foreach ($expected as $field => $value) {
            if (($decision[$field] ?? null) !== $value) {
                return ['status' => 'INVALID', 'reason' => 'DECISION_SCOPE_MISMATCH:' . $field];
            }
        }
        if (!in_array($decision['decision'] ?? null, ['APPROVE', 'REJECT', 'REQUEST_MORE_EVIDENCE'], true)
            || !is_string($decision['decision_id'] ?? null)
            || preg_match('/^[A-Za-z0-9][A-Za-z0-9._:-]{7,199}$/', $decision['decision_id']) !== 1
            || !is_string($decision['nonce'] ?? null)
            || preg_match('/^[a-fA-F0-9]{64,128}$/', $decision['nonce']) !== 1
            || !is_string($decision['reason'] ?? null) || trim($decision['reason']) === '' || strlen($decision['reason']) > 2000) {
            return ['status' => 'INVALID', 'reason' => 'DECISION_FIELDS_INVALID'];
        }
        foreach ([
            'allowed_experiment_ids' => $request['experiment_id'],
            'allowed_workflow_ids' => $workflow['workflow_id'],
            'allowed_target_environment_ids' => $targetEnvironmentId,
        ] as $field => $requiredValue) {
            if (!in_array($requiredValue, $certificate[$field], true)) {
                return ['status' => 'INVALID', 'reason' => 'CERTIFICATE_SCOPE_DENIED:' . $field];
            }
        }
        return ['status' => 'VALID'];
    }

    /** @return array<string,mixed> */
    private function verifyDecisionTime(array $decision, array $certificate, DateTimeImmutable $now): array
    {
        try {
            foreach (['issued_at', 'expires_at'] as $field) {
                if (!is_string($decision[$field] ?? null)
                    || preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/', $decision[$field]) !== 1) {
                    return ['status' => 'INVALID', 'reason' => 'DECISION_TIMESTAMP_INVALID:' . $field];
                }
            }
            $issued = new DateTimeImmutable($decision['issued_at']);
            $expires = new DateTimeImmutable($decision['expires_at']);
            $certFrom = new DateTimeImmutable($certificate['valid_from']);
            $certUntil = new DateTimeImmutable($certificate['valid_until']);
        } catch (Throwable) {
            return ['status' => 'INVALID', 'reason' => 'TIMESTAMP_PARSE_FAILED'];
        }
        $ttl = $expires->getTimestamp() - $issued->getTimestamp();
        if ($ttl < 1 || $ttl > self::MAX_APPROVAL_TTL_SECONDS
            || $issued > $now || $expires <= $now
            || $issued < $certFrom || $expires > $certUntil
            || $now < $certFrom || $now >= $certUntil) {
            return ['status' => 'INVALID', 'reason' => 'DECISION_OR_CERTIFICATE_OUTSIDE_VALIDITY_WINDOW'];
        }
        return ['status' => 'VALID', 'ttl_seconds' => $ttl];
    }

    private function hasExactKeys(array $value, array $expected): bool
    {
        $actual = array_keys($value);
        sort($actual, SORT_STRING);
        sort($expected, SORT_STRING);
        return $actual === $expected;
    }

    private function decodeSignature(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }
        $decoded = base64_decode($value, true);
        return is_string($decoded) && strlen($decoded) === SODIUM_CRYPTO_SIGN_BYTES ? $decoded : null;
    }


    /**
     * Re-verify the cryptographic and ledger provenance of one previously
     * recorded AL-257 decision. This verifies signatures and immutable ledger
     * inclusion; it deliberately does not claim full AL-255/AL-256 scope
     * re-execution because the original request/report bundles are not stored
     * in the AL-257 event payload.
     *
     * @return array<string,mixed>
     */
    public function verifyRecordedDecision(
        string $experimentId,
        string $eventId,
        string $expectedApprovalRecordHash
    ): array {
        if (!$this->isSha256Digest($expectedApprovalRecordHash)) {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_EXPECTED_RECORD_HASH_INVALID'];
        }
        $integrity = $this->ledger->verifyIntegrity($experimentId);
        if (($integrity['status'] ?? null) !== 'AL182_INTEGRITY_VERIFIED_LOCAL') {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_EVENT_LEDGER_INTEGRITY_NOT_VERIFIED'];
        }
        $history = $this->ledger->loadEvents($experimentId);
        if (($history['status'] ?? null) !== 'AL182_EVENTS_LOADED') {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_EVENT_LEDGER_READ_FAILED'];
        }

        $matches = [];
        foreach ($history['events'] as $event) {
            $data = $this->deepArray($event);
            if (($data['event_id'] ?? null) === $eventId) {
                $matches[] = $data;
            }
        }
        if (count($matches) !== 1) {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_DECISION_EVENT_NOT_UNIQUE'];
        }

        $event = $matches[0];
        if (($event['experiment_id'] ?? null) !== $experimentId
            || ($event['event_type'] ?? null) !== 'REVIEW_DECISION_RECORDED'
            || !is_string($event['event_hash'] ?? null)
            || !$this->isSha256Digest($event['event_hash'])) {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_DECISION_EVENT_BINDING_INVALID'];
        }
        $payload = $event['payload'] ?? null;
        if (!is_array($payload) || !is_array($payload['approval_record'] ?? null)) {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_APPROVAL_RECORD_MISSING'];
        }
        $record = $payload['approval_record'];
        try {
            $recordDigest = hash('sha256', ReplayPlanValidator::canonicalJson($record));
        } catch (Throwable) {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_RECORD_CANONICALIZATION_FAILED'];
        }
        if (!hash_equals($expectedApprovalRecordHash, $recordDigest)
            || !is_string($payload['approval_record_sha256'] ?? null)
            || !hash_equals($recordDigest, $payload['approval_record_sha256'])) {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_APPROVAL_RECORD_HASH_MISMATCH'];
        }
        if (($record['schema_id'] ?? null) !== self::SCHEMA_ID
            || ($record['schema_version'] ?? null) !== self::SCHEMA_VERSION
            || ($record['execution_authorized'] ?? null) !== false
            || ($record['execution_performed'] ?? null) !== false
            || ($record['replay_attempted'] ?? null) !== false
            || ($record['approval_status'] ?? null) !== 'APPROVED_REVOCATION_UNCHECKED') {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_APPROVAL_RECORD_POLICY_INVALID'];
        }

        $certificate = $this->deepArray($record['signer_certificate'] ?? null);
        $certificateResult = $this->verifyCertificate($certificate);
        if (($certificateResult['status'] ?? null) !== 'VALID') {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_SIGNER_CERTIFICATE_NOT_TRUSTED'];
        }
        $certificateClaims = $certificateResult['claims'];
        $decision = $this->deepArray($record['decision'] ?? null);
        if (!$this->hasExactKeys($decision, [
            'schema_id', 'schema_version', 'decision_id', 'subject_id', 'key_id',
            'decision', 'issued_at', 'expires_at', 'nonce', 'reason',
            'request_sha256', 'admission_report_sha256', 'target_manifest_sha256',
            'target_environment_id', 'experiment_id', 'workflow_id', 'workflow_sha256',
            'action', 'max_attempts',
        ]) || ($decision['schema_id'] ?? null) !== 'ithink.human-replay-decision'
            || ($decision['schema_version'] ?? null) !== '1.0.0'
            || ($decision['decision_id'] ?? null) !== $eventId
            || ($decision['experiment_id'] ?? null) !== $experimentId
            || ($decision['decision'] ?? null) !== 'APPROVE'
            || ($decision['subject_id'] ?? null) !== ($certificateClaims['subject_id'] ?? null)
            || ($decision['key_id'] ?? null) !== ($certificateClaims['key_id'] ?? null)
            || ($event['actor_id'] ?? null) !== ($decision['subject_id'] ?? null)) {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_RECORDED_DECISION_CLAIMS_INVALID'];
        }

        $eventPayloadBindings = [
            'nonce' => $decision['nonce'] ?? null,
            'request_sha256' => $decision['request_sha256'] ?? null,
            'admission_report_sha256' => $decision['admission_report_sha256'] ?? null,
            'target_manifest_sha256' => $decision['target_manifest_sha256'] ?? null,
            'target_environment_id' => $decision['target_environment_id'] ?? null,
        ];
        foreach ($eventPayloadBindings as $field => $expected) {
            if (!array_key_exists($field, $payload) || $payload[$field] !== $expected) {
                return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_DECISION_EVENT_PAYLOAD_BINDING_MISMATCH:' . $field];
            }
        }

        $signature = $this->decodeSignature($record['decision_signature_base64'] ?? null);
        $publicKey = base64_decode((string) ($certificateClaims['public_key_base64'] ?? ''), true);
        try {
            $decisionBytes = ReplayPlanValidator::canonicalJson($decision);
        } catch (Throwable) {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_DECISION_CANONICALIZATION_FAILED'];
        }
        if ($signature === null || !is_string($publicKey)
            || !sodium_crypto_sign_verify_detached($signature, $decisionBytes, $publicKey)) {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_DECISION_SIGNATURE_INVALID'];
        }
        try {
            // Validate the signed decision's original validity interval against
            // the certificate at issuance time, not against today's wall clock.
            // This does not authenticate the historical timestamp source.
            $issuedAt = new DateTimeImmutable((string) $decision['issued_at']);
        } catch (Throwable) {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_DECISION_ISSUED_AT_INVALID'];
        }
        $historicalTimeCheck = $this->verifyDecisionTime($decision, $certificateClaims, $issuedAt);
        if (($historicalTimeCheck['status'] ?? null) !== 'VALID') {
            return ['status' => 'AL257_RECORDED_DECISION_REJECTED', 'error' => 'AL257_RECORDED_DECISION_TIME_WINDOW_INVALID'];
        }

        return [
            'status' => 'AL257_RECORDED_DECISION_CRYPTOGRAPHICALLY_VERIFIED',
            'experiment_id' => $experimentId,
            'event_id' => $eventId,
            'event_hash' => $event['event_hash'],
            'approval_record_sha256' => $recordDigest,
            'decision_id' => $decision['decision_id'],
            'decision' => $decision['decision'],
            'subject_id' => $decision['subject_id'],
            'approval_status' => $record['approval_status'],
            'certificate_signature_verified' => true,
            'decision_signature_verified' => true,
            'decision_time_window_verified_against_certificate' => true,
            'event_ledger_integrity_verified_local' => true,
            'approval_record_hash_verified' => true,
            'scope_reexecution' => 'NOT_VERIFIED_ORIGINAL_AL255_AL256_BUNDLES_NOT_PRESENT',
            'certificate_revocation_status' => 'UNKNOWN_NOT_CHECKED',
            'trusted_time_status' => 'NOT_AUTHENTICATED',
            'execution_authorized' => false,
        ];
    }

    /** @return array<string,mixed> */
    private function deepArray(mixed $value): array
    {
        if (is_object($value)) {
            $value = get_object_vars($value);
        }
        if (!is_array($value)) {
            return [];
        }
        foreach ($value as $key => $child) {
            if (is_object($child) || is_array($child)) {
                $value[$key] = $this->deepArray($child);
            }
        }
        return $value;
    }

    private function isSha256Digest(mixed $value): bool
    {
        return is_string($value) && preg_match('/\A[a-f0-9]{64}\z/', $value) === 1;
    }


    private function failure(string $code, array $details = []): array
    {
        return [
            'status' => 'AL257_DECISION_REJECTED',
            'error' => $code,
            'details' => $details,
            'human_approval_recorded' => false,
            'execution_authorized' => false,
            'workflow_executed' => false,
            'replay_attempted' => false,
        ];
    }
}
