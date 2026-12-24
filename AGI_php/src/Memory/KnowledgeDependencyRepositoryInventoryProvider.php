<?php
declare(strict_types=1);

namespace IThink\\AgiPhp\\Memory;

use InvalidArgumentException;

final class KnowledgeDependencyRepositoryInventoryProvider implements DependencyInventoryDomainProvider
{
    public function __construct(private readonly KnowledgeDependencyRepository $repository) {}

    public function domain(): string { return 'knowledge_store'; }

    public function provide(int $sourceRevisionNo, int $limit): array
    {
        if ($sourceRevisionNo < 1 || $limit < 1 || $limit > 10000) {
            throw new InvalidArgumentException('KNOWLEDGE_DEPENDENCY_PROVIDER_INPUT_INVALID');
        }
        return $this->repository->exportDependencyInventoryReceipt($sourceRevisionNo, $limit);
    }
}
