<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;

final class MemoryRepositoryDependencyInventoryProvider implements DependencyInventoryDomainProvider
{
    public function __construct(private readonly MemoryRepository $memory) {}

    public function domain(): string { return 'long_term_memory'; }

    public function provide(int $sourceRevisionNo, int $limit): array
    {
        if ($sourceRevisionNo < 1 || $limit < 1 || $limit > 10000) {
            throw new InvalidArgumentException('MEMORY_DEPENDENCY_PROVIDER_INPUT_INVALID');
        }
        return $this->memory->exportDependencyInventoryReceipt($sourceRevisionNo, $limit);
    }
}
