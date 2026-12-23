<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

/**
 * One internal procedure (function/skill) of the single cognitive system.
 *
 * A procedure has no independent identity, goal hierarchy or long-term memory.
 * It receives an immutable invocation snapshot, returns a candidate result and
 * may propose candidate memory records for the runtime to commit explicitly.
 */
interface InternalProcedure
{
    public function id(): string;

    public function version(): string;

    /** @return array<string,mixed> */
    public function descriptor(): array;

    public function execute(InternalInvocation $invocation): InternalResult;
}
