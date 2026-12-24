<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

interface DependencyInventoryDomainProvider
{
    public function domain(): string;

    /** @return array<string,mixed> */
    public function provide(int $sourceRevisionNo, int $limit): array;
}
