<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Thalamus;

use IThink\AgiPhp\Brain\Brainstem\InternalProcedure;

use InvalidArgumentException;

/**
 * Registry of internal procedures available to the single runtime. Registry
 * membership is a capability declaration, not evidence of verification or
 * authority to act.
 */
final class ProcedureRegistry
{
    /** @var array<string,InternalProcedure> */
    private array $procedures = [];

    public function register(InternalProcedure $procedure): void
    {
        $id = $procedure->id();
        $version = $procedure->version();
        if (trim($id) === '' || trim($version) === '') {
            throw new InvalidArgumentException('Procedure id and version must be non-empty.');
        }
        if (isset($this->procedures[$id])) {
            throw new InvalidArgumentException('Procedure already registered: ' . $id);
        }
        $this->procedures[$id] = $procedure;
    }

    /**
     * @return array{status:string,procedure:?InternalProcedure}
     */
    public function find(string $id, ?string $expectedVersion = null): array
    {
        if (!isset($this->procedures[$id])) {
            return ['status' => 'NOT_REGISTERED', 'procedure' => null];
        }
        $procedure = $this->procedures[$id];
        if ($expectedVersion !== null && $procedure->version() !== $expectedVersion) {
            return ['status' => 'VERSION_MISMATCH', 'procedure' => null];
        }
        return ['status' => 'FOUND', 'procedure' => $procedure];
    }

    public function get(string $id): ?InternalProcedure
    {
        return $this->procedures[$id] ?? null;
    }

    public function count(): int
    {
        return count($this->procedures);
    }

    /** @return list<array<string,mixed>> */
    public function descriptors(): array
    {
        $ids = array_keys($this->procedures);
        sort($ids, SORT_STRING);
        $result = [];
        foreach ($ids as $id) {
            $descriptor = $this->procedures[$id]->descriptor();
            $descriptor['id'] = $this->procedures[$id]->id();
            $descriptor['version'] = $this->procedures[$id]->version();
            $result[] = $descriptor;
        }
        return $result;
    }
}
