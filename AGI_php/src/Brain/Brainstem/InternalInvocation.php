<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

use InvalidArgumentException;

/**
 * Immutable input snapshot passed from the single runtime to one internal
 * procedure. Every invocation belongs to one identity, cycle and working-state
 * version; it does not create a separate cognitive subject.
 */
final class InternalInvocation
{
    /**
     * @param array<string,mixed> $input
     * @param array<string,mixed> $context
     */
    public function __construct(
        public readonly string $runtimeId,
        public readonly int $cycle,
        public readonly string $procedureId,
        public readonly string $procedureVersion,
        public readonly string $goalId,
        public readonly int $stateVersion,
        public readonly array $input,
        public readonly array $context = []
    ) {
        foreach ([
            'runtimeId' => $runtimeId,
            'procedureId' => $procedureId,
            'procedureVersion' => $procedureVersion,
            'goalId' => $goalId,
        ] as $field => $value) {
            if (trim($value) === '') {
                throw new InvalidArgumentException('Internal invocation requires non-empty ' . $field . '.');
            }
        }
        if ($cycle < 1) {
            throw new InvalidArgumentException('Internal invocation cycle must be >= 1.');
        }
        if ($stateVersion < 0) {
            throw new InvalidArgumentException('Internal invocation stateVersion must be >= 0.');
        }
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'runtime_id' => $this->runtimeId,
            'cycle' => $this->cycle,
            'procedure_id' => $this->procedureId,
            'procedure_version' => $this->procedureVersion,
            'goal_id' => $this->goalId,
            'state_version_before' => $this->stateVersion,
            'input' => $this->input,
            'context' => $this->context,
        ];
    }
}
