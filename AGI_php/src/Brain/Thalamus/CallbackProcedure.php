<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Thalamus;

use IThink\AgiPhp\Brain\Brainstem\InternalInvocation;
use IThink\AgiPhp\Brain\Brainstem\InternalProcedure;
use IThink\AgiPhp\Brain\Brainstem\InternalResult;

use InvalidArgumentException;

/**
 * Generic internal procedure wrapper. The descriptor remains data and the
 * callable receives the runtime invocation snapshot.
 */
final class CallbackProcedure implements InternalProcedure
{
    /** @var callable(InternalInvocation):InternalResult */
    private $handler;

    /**
     * @param array<string,mixed> $descriptor
     * @param callable(InternalInvocation):InternalResult $handler
     */
    public function __construct(
        private readonly string $procedureId,
        private readonly string $procedureVersion,
        private readonly array $descriptor,
        callable $handler
    ) {
        if (trim($procedureId) === '' || trim($procedureVersion) === '') {
            throw new InvalidArgumentException('Procedure id and version must be non-empty.');
        }
        $this->handler = $handler;
    }

    public function id(): string
    {
        return $this->procedureId;
    }

    public function version(): string
    {
        return $this->procedureVersion;
    }

    public function descriptor(): array
    {
        return $this->descriptor + [
            'id' => $this->procedureId,
            'version' => $this->procedureVersion,
            'memory_policy' => 'RETURNS_CANDIDATE_PROPOSALS_ONLY',
        ];
    }

    public function execute(InternalInvocation $invocation): InternalResult
    {
        if ($invocation->procedureId !== $this->procedureId) {
            throw new InvalidArgumentException('Procedure invocation id mismatch.');
        }
        $result = ($this->handler)($invocation);
        if (!$result instanceof InternalResult) {
            throw new \UnexpectedValueException('Internal procedure must return InternalResult.');
        }
        return $result;
    }
}
