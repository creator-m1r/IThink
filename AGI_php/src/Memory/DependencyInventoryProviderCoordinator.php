<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use Throwable;

/** Runs installed read-only providers and never fabricates absent-domain receipts. */
final class DependencyInventoryProviderCoordinator
{
    public const REQUIRED_DOMAINS = [
        'long_term_memory','procedure_registry','goal_registry',
        'causal_trace_store','knowledge_store','external_effect_ledger',
    ];

    /** @param list<DependencyInventoryDomainProvider> $providers */
    public function __construct(private readonly array $providers)
    {
        foreach ($providers as $provider) {
            if (!$provider instanceof DependencyInventoryDomainProvider) {
                throw new InvalidArgumentException('DEPENDENCY_INVENTORY_PROVIDER_TYPE_INVALID');
            }
        }
    }

    public function collect(int $sourceRevisionNo, int $limit = 10000): array
    {
        if ($sourceRevisionNo < 1 || $limit < 1 || $limit > 10000) {
            throw new InvalidArgumentException('DEPENDENCY_INVENTORY_COORDINATOR_INPUT_INVALID');
        }
        $receipts = [];
        $findings = [];
        $registered = [];
        foreach ($this->providers as $provider) {
            $domain = $provider->domain();
            if (!in_array($domain, self::REQUIRED_DOMAINS, true)) {
                $findings[] = ['code' => 'DEPENDENCY_PROVIDER_DOMAIN_UNSUPPORTED', 'domain' => $domain];
                continue;
            }
            if (isset($registered[$domain])) {
                $findings[] = ['code' => 'DEPENDENCY_PROVIDER_DOMAIN_DUPLICATE', 'domain' => $domain];
                continue;
            }
            $registered[$domain] = true;
            try {
                $receipt = $provider->provide($sourceRevisionNo, $limit);
                if (!is_array($receipt) || ($receipt['domain'] ?? null) !== $domain) {
                    $findings[] = ['code' => 'DEPENDENCY_PROVIDER_RECEIPT_DOMAIN_MISMATCH', 'domain' => $domain];
                    continue;
                }
                $receipts[] = $receipt;
                if (($receipt['coverage_complete'] ?? false) !== true || ($receipt['enumeration_complete'] ?? false) !== true) {
                    $findings[] = ['code' => 'DEPENDENCY_PROVIDER_RECEIPT_INCOMPLETE', 'domain' => $domain];
                }
            } catch (Throwable $error) {
                $findings[] = [
                    'code' => 'DEPENDENCY_PROVIDER_EXECUTION_FAILED',
                    'domain' => $domain,
                    'error_class' => get_class($error),
                    'error_message' => $error->getMessage(),
                ];
            }
        }
        $missing = array_values(array_filter(self::REQUIRED_DOMAINS, static fn (string $d): bool => !isset($registered[$d])));
        foreach ($missing as $domain) $findings[] = ['code' => 'DEPENDENCY_PROVIDER_NOT_INSTALLED', 'domain' => $domain];
        return [
            'format' => 'working-state-dependency-provider-collection/1',
            'source_revision_no' => $sourceRevisionNo,
            'receipts' => $receipts,
            'registered_domains' => array_keys($registered),
            'missing_domains' => $missing,
            'findings' => $findings,
            'collection_complete' => $missing === [] && $findings === [],
            'mutation_performed' => false,
            'restore_performed' => false,
        ];
    }
}
