<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;

/**
 * AL-654 — independent structural and provenance audit of a six-domain
 * dependency inventory collection. This is not a recovery authorization.
 */
final class DependencyInventoryConsistencyAuditor
{
    /**
     * @param array<string,mixed> $collection Coordinator output
     * @return array<string,mixed> Deterministic audit receipt
     */
    public static function audit(array $collection, int $expectedRevisionNo): array
    {
        if ($expectedRevisionNo < 1) {
            throw new InvalidArgumentException('DEPENDENCY_INVENTORY_AUDIT_REVISION_INVALID');
        }
        $structural = [];
        $incompleteness = [];
        if (($collection['format'] ?? null) !== 'working-state-dependency-provider-collection/1') {
            $structural[] = ['code' => 'COLLECTION_FORMAT_INVALID'];
        }
        if (($collection['source_revision_no'] ?? null) !== $expectedRevisionNo) {
            $structural[] = ['code' => 'COLLECTION_SOURCE_REVISION_MISMATCH'];
        }
        if (($collection['mutation_performed'] ?? null) !== false
            || ($collection['restore_performed'] ?? null) !== false) {
            $structural[] = ['code' => 'COLLECTION_SIDE_EFFECT_FLAGS_INVALID'];
        }
        $receipts = $collection['receipts'] ?? null;
        if (!is_array($receipts) || !array_is_list($receipts)) {
            $structural[] = ['code' => 'COLLECTION_RECEIPTS_NOT_LIST'];
            $receipts = [];
        }

        $byDomain = [];
        $domainSummaries = [];
        foreach ($receipts as $index => $receipt) {
            if (!is_array($receipt)) {
                $structural[] = ['code' => 'RECEIPT_NOT_OBJECT', 'index' => $index];
                continue;
            }
            $domain = $receipt['domain'] ?? null;
            if (!is_string($domain) || !in_array($domain, DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS, true)) {
                $structural[] = ['code' => 'RECEIPT_DOMAIN_INVALID', 'index' => $index];
                continue;
            }
            if (isset($byDomain[$domain])) {
                $structural[] = ['code' => 'RECEIPT_DOMAIN_DUPLICATE', 'domain' => $domain];
                continue;
            }
            $byDomain[$domain] = true;

            $receiptFindings = [];
            if (($receipt['source_revision_no'] ?? null) !== $expectedRevisionNo) {
                $receiptFindings[] = ['code' => 'RECEIPT_SOURCE_REVISION_MISMATCH'];
            }
            foreach (['snapshot_id', 'evidence_ref'] as $field) {
                if (!is_string($receipt[$field] ?? null) || trim($receipt[$field]) === '') {
                    $receiptFindings[] = ['code' => 'RECEIPT_REQUIRED_IDENTITY_MISSING', 'field' => $field];
                }
            }
            $digest = $receipt['receipt_sha256'] ?? null;
            if (!is_string($digest) || preg_match('/\A[a-f0-9]{64}\z/', $digest) !== 1) {
                $receiptFindings[] = ['code' => 'RECEIPT_DIGEST_INVALID'];
            } else {
                if (is_string($receipt['evidence_ref'] ?? null)
                    && !str_ends_with($receipt['evidence_ref'], $digest)) {
                    $receiptFindings[] = ['code' => 'RECEIPT_EVIDENCE_DIGEST_BINDING_MISMATCH'];
                }
                if (is_string($receipt['snapshot_id'] ?? null)
                    && !str_ends_with($receipt['snapshot_id'], $digest)) {
                    $receiptFindings[] = ['code' => 'RECEIPT_SNAPSHOT_DIGEST_BINDING_MISMATCH'];
                }
            }
            if (!is_bool($receipt['enumeration_complete'] ?? null)
                || !is_bool($receipt['coverage_complete'] ?? null)) {
                $receiptFindings[] = ['code' => 'RECEIPT_COMPLETENESS_FLAGS_INVALID'];
            } else {
                if ($receipt['enumeration_complete'] !== true) {
                    $incompleteness[] = ['code' => 'DOMAIN_ENUMERATION_INCOMPLETE', 'domain' => $domain];
                }
                if ($receipt['coverage_complete'] !== true) {
                    $incompleteness[] = ['code' => 'DOMAIN_COVERAGE_INCOMPLETE', 'domain' => $domain];
                }
            }
            if (($receipt['mutation_performed'] ?? null) !== false) {
                $receiptFindings[] = ['code' => 'PROVIDER_MUTATION_FLAG_INVALID'];
            }
            foreach (['findings', 'unresolved_records'] as $optionalList) {
                if (array_key_exists($optionalList, $receipt)
                    && (!is_array($receipt[$optionalList]) || !array_is_list($receipt[$optionalList]))) {
                    $receiptFindings[] = ['code' => 'RECEIPT_OPTIONAL_FINDINGS_SHAPE_INVALID', 'field' => $optionalList];
                } elseif (($receipt[$optionalList] ?? []) !== []) {
                    $incompleteness[] = ['code' => 'DOMAIN_HAS_UNRESOLVED_FINDINGS', 'domain' => $domain, 'field' => $optionalList];
                }
            }
            if (!is_string($receipt['snapshot_consistency'] ?? null)
                || trim($receipt['snapshot_consistency']) === '') {
                $receiptFindings[] = ['code' => 'SNAPSHOT_CONSISTENCY_NOT_DECLARED'];
            }
            if (($receipt['checkpoint_revision_binding'] ?? null) !== 'coordinator_asserted_not_cross_store_atomic') {
                $incompleteness[] = ['code' => 'CROSS_STORE_REVISION_ATOMICITY_NOT_PROVEN', 'domain' => $domain];
            }
            foreach ($receiptFindings as $finding) {
                $structural[] = ['domain' => $domain, ...$finding];
            }
            $domainSummaries[] = [
                'domain' => $domain,
                'receipt_sha256' => is_string($digest) ? $digest : null,
                'enumeration_complete' => $receipt['enumeration_complete'] ?? null,
                'coverage_complete' => $receipt['coverage_complete'] ?? null,
                'snapshot_consistency' => $receipt['snapshot_consistency'] ?? null,
                'structural_finding_count' => count($receiptFindings),
            ];
        }

        foreach (DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS as $domain) {
            if (!isset($byDomain[$domain])) {
                $incompleteness[] = ['code' => 'REQUIRED_DOMAIN_RECEIPT_MISSING', 'domain' => $domain];
            }
        }
        $registered = $collection['registered_domains'] ?? null;
        if (!is_array($registered) || !array_is_list($registered)) {
            $structural[] = ['code' => 'REGISTERED_DOMAIN_LIST_INVALID'];
        } else {
            $registeredSet = array_fill_keys(array_filter($registered, 'is_string'), true);
            foreach ($registeredSet as $domain => $_) {
                if (in_array($domain, DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS, true)
                    && !isset($byDomain[$domain])) {
                    $incompleteness[] = ['code' => 'REGISTERED_PROVIDER_DID_NOT_RETURN_RECEIPT', 'domain' => $domain];
                }
            }
        }
        $declaredMissing = $collection['missing_domains'] ?? null;
        if (!is_array($declaredMissing) || !array_is_list($declaredMissing)) {
            $structural[] = ['code' => 'DECLARED_MISSING_DOMAIN_LIST_INVALID'];
        } else {
            $registeredSet = is_array($registered) && array_is_list($registered)
                ? array_fill_keys(array_filter($registered, 'is_string'), true)
                : [];
            foreach (DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS as $domain) {
                $providerWasNotInstalled = !isset($registeredSet[$domain]);
                if (in_array($domain, $declaredMissing, true) !== $providerWasNotInstalled) {
                    $structural[] = ['code' => 'DECLARED_MISSING_DOMAIN_SET_MISMATCH', 'domain' => $domain];
                }
            }
        }
        if (($collection['collection_complete'] ?? null) === true
            && ($structural !== [] || $incompleteness !== [])) {
            $structural[] = ['code' => 'COORDINATOR_COMPLETENESS_CLAIM_UNSUPPORTED'];
        }

        $structurallyValid = $structural === [];
        $complete = $structurallyValid && $incompleteness === [];
        $body = [
            'format' => 'dependency-inventory-consistency-audit/1',
            'expected_revision_no' => $expectedRevisionNo,
            'status' => !$structurallyValid ? 'STRUCTURALLY_INVALID'
                : ($complete ? 'COMPLETE' : 'CONSISTENT_BUT_INCOMPLETE'),
            'structurally_valid' => $structurallyValid,
            'enumeration_and_coverage_complete' => $complete,
            'recovery_readiness' => 'NOT_ESTABLISHED_BY_INVENTORY_AUDIT',
            'cross_domain_atomicity' => 'NOT_ESTABLISHED',
            'execution_authorized' => false,
            'restore_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'registered_receipt_count' => count($byDomain),
            'required_domain_count' => count(DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS),
            'domains' => $domainSummaries,
            'structural_findings' => $structural,
            'incompleteness_findings' => $incompleteness,
            'source_collection_sha256' => hash('sha256', MemoryRepository::encodeCanonical($collection)),
            'mutation_performed' => false,
        ];
        $body['audit_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($body));
        return $body;
    }
}
