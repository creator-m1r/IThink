<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use IThink\AgiPhp\Brain\Brainstem\UnifiedCanonical;

/**
 * AL-660 audits the declared relationship between inventory domains and
 * configured recovery-reader routes. It never reads source objects.
 */
final class RecoverySourceDomainCoverageAuditor
{
    public const FORMAT = 'recovery-source-domain-coverage/1';

    /**
     * @param array<string,string> $domainPrefixes Exact domain => reader prefix
     * @param list<string> $requiredDomains Domains required by this recovery policy
     */
    public static function audit(
        array $inventory,
        RecoverySourceObjectReaderRouter $router,
        array $domainPrefixes,
        array $requiredDomains = DependencyInventoryProviderCoordinator::REQUIRED_DOMAINS
    ): array {
        $blocking = [];
        $limitations = [];
        if (($inventory['format'] ?? null) !== 'working-state-dependency-inventory/1'
            || !is_array($inventory['nodes'] ?? null)
            || !array_is_list($inventory['nodes'])) {
            $blocking[] = ['code' => 'DOMAIN_COVERAGE_INVENTORY_INVALID'];
        }
        if (!array_is_list($requiredDomains) || $requiredDomains === []) {
            throw new InvalidArgumentException('DOMAIN_COVERAGE_REQUIRED_DOMAINS_INVALID');
        }
        $required = [];
        foreach ($requiredDomains as $domain) {
            if (!is_string($domain) || trim($domain) === '' || isset($required[$domain])) {
                throw new InvalidArgumentException('DOMAIN_COVERAGE_REQUIRED_DOMAIN_INVALID');
            }
            $required[$domain] = true;
        }

        $mapping = [];
        foreach ($domainPrefixes as $domain => $prefix) {
            if (!is_string($domain) || !isset($required[$domain])
                || !is_string($prefix) || $prefix === '' || trim($prefix) !== $prefix) {
                $blocking[] = ['code' => 'DOMAIN_COVERAGE_MAPPING_INVALID', 'domain' => (string) $domain];
                continue;
            }
            if (isset($mapping[$domain])) {
                $blocking[] = ['code' => 'DOMAIN_COVERAGE_DOMAIN_MAPPING_DUPLICATE', 'domain' => $domain];
                continue;
            }
            $mapping[$domain] = $prefix;
        }

        $configuredPrefixes = $router->configuredPrefixes();
        $configured = array_fill_keys($configuredPrefixes, true);
        $routeStatus = [];
        foreach ($requiredDomains as $domain) {
            if (!isset($mapping[$domain])) {
                $routeStatus[$domain] = 'DOMAIN_PREFIX_NOT_DECLARED';
                $limitations[] = ['code' => 'DOMAIN_PREFIX_NOT_DECLARED', 'domain' => $domain];
            } elseif (!isset($configured[$mapping[$domain]])) {
                $routeStatus[$domain] = 'READER_ROUTE_NOT_CONFIGURED';
                $limitations[] = [
                    'code' => 'READER_ROUTE_NOT_CONFIGURED',
                    'domain' => $domain,
                    'prefix' => $mapping[$domain],
                ];
            } else {
                $routeStatus[$domain] = 'ROUTE_CONFIGURED';
            }
        }

        $prefixOwners = [];
        foreach ($mapping as $domain => $prefix) {
            if (isset($prefixOwners[$prefix]) && $prefixOwners[$prefix] !== $domain) {
                $blocking[] = [
                    'code' => 'DOMAIN_PREFIX_OWNERSHIP_AMBIGUOUS',
                    'prefix' => $prefix,
                    'domains' => [$prefixOwners[$prefix], $domain],
                ];
            } else {
                $prefixOwners[$prefix] = $domain;
            }
        }

        $observedCounts = array_fill_keys($requiredDomains, 0);
        $unmatched = [];
        $duplicateIds = [];
        $seenIds = [];
        foreach (($inventory['nodes'] ?? []) as $index => $node) {
            if (!is_array($node) || !is_string($node['id'] ?? null) || trim($node['id']) === '') {
                $blocking[] = ['code' => 'DOMAIN_COVERAGE_NODE_DESCRIPTOR_INVALID', 'node_index' => $index];
                continue;
            }
            $id = $node['id'];
            if (isset($seenIds[$id])) {
                $duplicateIds[] = $id;
                $blocking[] = ['code' => 'DOMAIN_COVERAGE_NODE_ID_DUPLICATE', 'node_id' => $id];
                continue;
            }
            $seenIds[$id] = true;
            $matches = [];
            foreach ($mapping as $domain => $prefix) {
                if (str_starts_with($id, $prefix)) {
                    $matches[$domain] = $prefix;
                }
            }
            if ($matches === []) {
                $unmatched[] = $id;
                continue;
            }
            $longest = max(array_map('strlen', array_values($matches)));
            $owners = [];
            foreach ($matches as $domain => $prefix) {
                if (strlen($prefix) === $longest) $owners[] = $domain;
            }
            if (count($owners) !== 1) {
                $blocking[] = ['code' => 'DOMAIN_COVERAGE_NODE_DOMAIN_AMBIGUOUS', 'node_id' => $id, 'domains' => $owners];
                continue;
            }
            $observedCounts[$owners[0]]++;
        }
        sort($unmatched, SORT_STRING);
        foreach ($unmatched as $id) {
            $limitations[] = ['code' => 'INVENTORY_NODE_DOMAIN_UNMAPPED', 'node_id' => $id];
        }
        $domains = [];
        foreach ($requiredDomains as $domain) {
            $domains[$domain] = [
                'route_status' => $routeStatus[$domain] ?? 'DOMAIN_PREFIX_NOT_DECLARED',
                'reader_prefix' => $mapping[$domain] ?? null,
                'configured_route' => ($routeStatus[$domain] ?? null) === 'ROUTE_CONFIGURED',
                'observed_inventory_node_count' => $observedCounts[$domain] ?? 0,
            ];
            if (($observedCounts[$domain] ?? 0) > 0 && ($routeStatus[$domain] ?? null) !== 'ROUTE_CONFIGURED') {
                $limitations[] = ['code' => 'OBSERVED_DOMAIN_HAS_NO_CONFIGURED_READER', 'domain' => $domain];
            }
        }
        if (($inventory['coverage_complete'] ?? null) !== true) {
            $limitations[] = ['code' => 'UPSTREAM_INVENTORY_COVERAGE_INCOMPLETE'];
        }
        if (($inventory['unresolved_working_state_records'] ?? null) !== []) {
            $limitations[] = ['code' => 'UPSTREAM_WORKING_STATE_DEPENDENCIES_UNRESOLVED'];
        }
        if (($inventory['findings'] ?? null) !== []) {
            $limitations[] = ['code' => 'UPSTREAM_INVENTORY_FINDINGS_PRESENT'];
        }
        $configuredRequiredCount = count(array_filter($routeStatus, static fn(string $s): bool => $s === 'ROUTE_CONFIGURED'));
        $allRoutesConfigured = $configuredRequiredCount === count($requiredDomains);
        $allNodesMapped = $unmatched === [] && $blocking === [];
        $coverageComplete = $allRoutesConfigured && $allNodesMapped && $limitations === [];
        ksort($domains, SORT_STRING);
        usort($blocking, static fn(array $a, array $b): int => strcmp(
            json_encode($a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '',
            json_encode($b, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: ''
        ));
        usort($limitations, static fn(array $a, array $b): int => strcmp(
            json_encode($a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '',
            json_encode($b, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: ''
        ));
        $body = [
            'format' => self::FORMAT,
            'status' => $blocking !== [] ? 'DOMAIN_COVERAGE_INPUT_INVALID'
                : ($coverageComplete ? 'ALL_REQUIRED_DOMAINS_AND_NODES_ROUTED_REVIEW_REQUIRED' : 'DOMAIN_COVERAGE_INCOMPLETE'),
            'inventory_sha256' => UnifiedCanonical::sha256($inventory),
            'configured_reader_prefixes' => $configuredPrefixes,
            'required_domain_count' => count($requiredDomains),
            'configured_required_domain_count' => $configuredRequiredCount,
            'observed_inventory_node_count' => count($seenIds),
            'mapped_inventory_node_count' => array_sum($observedCounts),
            'unmapped_inventory_node_ids' => $unmatched,
            'duplicate_inventory_node_ids' => $duplicateIds,
            'domains' => $domains,
            'blocking_findings' => $blocking,
            'limitations' => $limitations,
            'source_objects_read' => false,
            'source_object_availability' => 'NOT_VERIFIED',
            'source_object_integrity' => 'NOT_VERIFIED',
            'historical_completeness' => 'NOT_ESTABLISHED',
            'durability' => 'NOT_ESTABLISHED',
            'recovery_readiness' => 'NOT_ESTABLISHED',
            'restore_authorized' => false,
            'execution_authorized' => false,
            'automatic_replay' => 'FORBIDDEN',
            'mutation_performed' => false,
        ];
        $body['report_sha256'] = hash('sha256', MemoryRepository::encodeCanonical($body));
        return $body;
    }
}
