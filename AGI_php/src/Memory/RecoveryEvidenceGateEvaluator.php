<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;

/**
 * AL-661 evaluates consistency between dependency closure, source-object
 * verification and domain-route coverage. It is an evidence gate, not a
 * restore authorization or durability attestation.
 */
final class RecoveryEvidenceGateEvaluator
{
    public const FORMAT = 'recovery-evidence-gate-report/1';

    public static function evaluate(
        array $inventory,
        array $closureReport,
        array $sourceVerification,
        array $domainCoverage
    ): array {
        $blocking = [];
        $limitations = [];
        $inventoryDigest = UnifiedCanonical::sha256($inventory);

        if (($inventory['format'] ?? null) !== 'working-state-dependency-inventory/1') {
            $blocking[] = ['code' => 'EVIDENCE_GATE_INVENTORY_FORMAT_INVALID'];
        }

        $closureBody = $closureReport;
        $closureFingerprint = $closureBody['closure_sha256'] ?? null;
        unset($closureBody['closure_sha256']);
        $closureFingerprintValid = is_string($closureFingerprint)
            && preg_match('/\A[a-f0-9]{64}\z/', $closureFingerprint) === 1
            && hash_equals($closureFingerprint, hash('sha256', MemoryRepository::encodeCanonical($closureBody)));
        if (($closureReport['format'] ?? null) !== RecoveryDependencyClosureVerifier::FORMAT
            || !$closureFingerprintValid) {
            $blocking[] = ['code' => 'EVIDENCE_GATE_CLOSURE_REPORT_INVALID'];
        }
        if (($closureReport['inventory_sha256'] ?? null) !== $inventoryDigest) {
            $blocking[] = ['code' => 'EVIDENCE_GATE_CLOSURE_INVENTORY_MISMATCH'];
        }

        $sourceBody = $sourceVerification;
        $sourceFingerprint = $sourceBody['verification_sha256'] ?? null;
        unset($sourceBody['verification_sha256']);
        $sourceFingerprintValid = is_string($sourceFingerprint)
            && preg_match('/\A[a-f0-9]{64}\z/', $sourceFingerprint) === 1
            && hash_equals($sourceFingerprint, hash('sha256', MemoryRepository::encodeCanonical($sourceBody)));
        if (($sourceVerification['format'] ?? null) !== RecoverySourceObjectAvailabilityVerifier::FORMAT
            || !$sourceFingerprintValid) {
            $blocking[] = ['code' => 'EVIDENCE_GATE_SOURCE_VERIFICATION_INVALID'];
        }
        if (($sourceVerification['inventory_sha256'] ?? null) !== $inventoryDigest) {
            $blocking[] = ['code' => 'EVIDENCE_GATE_SOURCE_INVENTORY_MISMATCH'];
        }
        if (($sourceVerification['closure_sha256'] ?? null) !== $closureFingerprint) {
            $blocking[] = ['code' => 'EVIDENCE_GATE_SOURCE_CLOSURE_MISMATCH'];
        }

        $coverageBody = $domainCoverage;
        $coverageFingerprint = $coverageBody['report_sha256'] ?? null;
        unset($coverageBody['report_sha256']);
        $coverageFingerprintValid = is_string($coverageFingerprint)
            && preg_match('/\A[a-f0-9]{64}\z/', $coverageFingerprint) === 1
            && hash_equals($coverageFingerprint, hash('sha256', MemoryRepository::encodeCanonical($coverageBody)));
        if (($domainCoverage['format'] ?? null) !== RecoverySourceDomainCoverageAuditor::FORMAT
            || !$coverageFingerprintValid) {
            $blocking[] = ['code' => 'EVIDENCE_GATE_DOMAIN_COVERAGE_INVALID'];
        }
        if (($domainCoverage['inventory_sha256'] ?? null) !== $inventoryDigest) {
            $blocking[] = ['code' => 'EVIDENCE_GATE_COVERAGE_INVENTORY_MISMATCH'];
        }

        $closureIds = $closureReport['closure_node_ids'] ?? null;
        if (!is_array($closureIds) || !array_is_list($closureIds)) {
            $blocking[] = ['code' => 'EVIDENCE_GATE_CLOSURE_NODE_SET_INVALID'];
            $closureIds = [];
        }
        $requested = $sourceVerification['requested_object_count'] ?? null;
        $verified = $sourceVerification['verified_object_count'] ?? null;
        $counts = $sourceVerification['counts'] ?? null;
        if (!is_array($counts)
            || !is_int($requested) || $requested !== count($closureIds)
            || !is_int($verified) || $verified !== $requested
            || ($counts['available_and_hash_matched'] ?? null) !== $requested
            || ($counts['not_found'] ?? null) !== 0
            || ($counts['access_denied'] ?? null) !== 0
            || ($counts['transient_or_source_unavailable'] ?? null) !== 0
            || ($counts['identity_or_revision_mismatch'] ?? null) !== 0
            || ($counts['content_digest_mismatch'] ?? null) !== 0
            || ($counts['other_unverified'] ?? null) !== 0) {
            $limitations[] = ['code' => 'EVIDENCE_GATE_NOT_ALL_CLOSURE_OBJECTS_VERIFIED'];
        }
        if (($sourceVerification['status'] ?? null)
            !== 'ALL_CLOSURE_OBJECTS_RETRIEVED_AND_HASH_MATCHED_REVIEW_REQUIRED') {
            $limitations[] = ['code' => 'EVIDENCE_GATE_SOURCE_VERIFICATION_NOT_COMPLETE'];
        }
        if (($domainCoverage['status'] ?? null)
            !== 'ALL_REQUIRED_DOMAINS_AND_NODES_ROUTED_REVIEW_REQUIRED') {
            $limitations[] = ['code' => 'EVIDENCE_GATE_DOMAIN_COVERAGE_NOT_COMPLETE'];
        }
        if (($domainCoverage['source_objects_read'] ?? null) !== false
            || ($domainCoverage['source_object_availability'] ?? null) !== 'NOT_VERIFIED'
            || ($domainCoverage['source_object_integrity'] ?? null) !== 'NOT_VERIFIED') {
            $blocking[] = ['code' => 'EVIDENCE_GATE_DOMAIN_COVERAGE_SEMANTICS_INVALID'];
        }
        foreach ([
            'closure' => $closureReport['limitations'] ?? null,
            'source_verification' => $sourceVerification['limitations'] ?? null,
            'domain_coverage' => $domainCoverage['limitations'] ?? null,
        ] as $reportName => $reportLimitations) {
            if (!is_array($reportLimitations) || !array_is_list($reportLimitations)) {
                $limitations[] = ['code' => 'EVIDENCE_GATE_UPSTREAM_LIMITATIONS_INVALID', 'report' => $reportName];
                continue;
            }
            foreach ($reportLimitations as $limitation) {
                if (!is_array($limitation)) {
                    $limitations[] = ['code' => 'EVIDENCE_GATE_UPSTREAM_LIMITATION_MALFORMED', 'report' => $reportName];
                    continue;
                }
                $code = (string) ($limitation['code'] ?? 'UNKNOWN');
                if ($reportName === 'closure' && in_array($code, [
                    'SOURCE_OBJECT_AVAILABILITY_NOT_VERIFIED',
                    'SOURCE_OBJECT_CONTENT_NOT_RETRIEVED_OR_REHASHED',
                ], true)) {
                    continue;
                }
                $limitations[] = [
                    'code' => 'EVIDENCE_GATE_UPSTREAM_LIMITATION',
                    'report' => $reportName,
                    'source_code' => $code,
                ];
            }
        }
        if (($inventory['coverage_complete'] ?? null) !== true) {
            $limitations[] = ['code' => 'EVIDENCE_GATE_UPSTREAM_INVENTORY_COVERAGE_INCOMPLETE'];
        }
        if (($inventory['unresolved_working_state_records'] ?? null) !== []) {
            $limitations[] = ['code' => 'EVIDENCE_GATE_UPSTREAM_DEPENDENCIES_UNRESOLVED'];
        }
        if (($inventory['findings'] ?? null) !== []) {
            $limitations[] = ['code' => 'EVIDENCE_GATE_UPSTREAM_INVENTORY_FINDINGS_PRESENT'];
        }
        if (($closureReport['status'] ?? null) === 'CLOSURE_STRUCTURALLY_INVALID') {
            $blocking[] = ['code' => 'EVIDENCE_GATE_CLOSURE_STRUCTURALLY_INVALID'];
        }

        usort($blocking, static fn(array $a, array $b): int => strcmp(
            json_encode($a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '',
            json_encode($b, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: ''
        ));
        usort($limitations, static fn(array $a, array $b): int => strcmp(
            json_encode($a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '',
            json_encode($b, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: ''
        ));
        $evidenceGateSatisfied = $blocking === [] && $limitations === [];
        $body = [
            'format' => self::FORMAT,
            'status' => $blocking !== [] ? 'EVIDENCE_GATE_INPUT_INVALID'
                : ($evidenceGateSatisfied ? 'EVIDENCE_GATES_SATISFIED_REVIEW_REQUIRED' : 'EVIDENCE_GATES_NOT_SATISFIED'),
            'inventory_sha256' => $inventoryDigest,
            'closure_sha256' => $closureFingerprint,
            'source_verification_sha256' => $sourceFingerprint,
            'domain_coverage_sha256' => $coverageFingerprint,
            'closure_object_count' => count($closureIds),
            'verified_object_count' => is_int($verified) ? $verified : 0,
            'evidence_gate_satisfied' => $evidenceGateSatisfied,
            'blocking_findings' => $blocking,
            'limitations' => $limitations,
            'availability' => $evidenceGateSatisfied ? 'RETRIEVED_AND_HASH_MATCHED_DURING_THIS_ATTEMPT' : 'NOT_ESTABLISHED_FOR_ALL_OBJECTS',
            'durability' => 'NOT_ESTABLISHED',
            'historical_completeness' => 'NOT_ESTABLISHED',
            'receipt_authenticity' => 'NOT_ESTABLISHED',
            'recovery_readiness' => 'NOT_ESTABLISHED',
            'human_review_required' => true,
            'restore_authorized' => false,
            'execution_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'mutation_performed' => false,
        ];
        $body['report_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($body));
        return $body;
    }
}
