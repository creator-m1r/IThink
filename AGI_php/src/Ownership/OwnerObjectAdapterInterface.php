<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Ownership;

interface OwnerObjectAdapterInterface
{
    public function ownerId(): string;
    public function resolve(array $objectRef): array;
}
