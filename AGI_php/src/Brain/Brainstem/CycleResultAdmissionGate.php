<?php
declare(strict_types=1);
namespace IThink\AgiPhp\Brain\Brainstem;

/** Read-only admission gate for a returned procedure result. */
final class CycleResultAdmissionGate
{
    /** @return array{status:string,reason_code:string,invocation_runtime_id:string,current_runtime_id:string,invocation_goal_id:string,current_goal_id:?string,invocation_state_version:int,current_state_version:int,invocation_cycle:int,current_cycle:int} */
    public function assess(InternalInvocation $invocation, UnifiedWorkingState $state): array
    {
        $decision = static fn(string $status, string $reason): array => [
            'status' => $status,
            'reason_code' => $reason,
            'invocation_runtime_id' => $invocation->runtimeId,
            'current_runtime_id' => $state->systemId(),
            'invocation_goal_id' => $invocation->goalId,
            'current_goal_id' => $state->goalId(),
            'invocation_state_version' => $invocation->stateVersion,
            'current_state_version' => $state->version(),
            'invocation_cycle' => $invocation->cycle,
            'current_cycle' => $state->cycle(),
        ];
        if ($invocation->runtimeId !== $state->systemId()) return $decision('QUARANTINE', 'RUNTIME_IDENTITY_MISMATCH');
        if ($invocation->cycle !== $state->cycle()) return $decision('QUARANTINE', 'CYCLE_VERSION_MISMATCH');
        if ($invocation->goalId !== $state->goalId()) return $decision('QUARANTINE', 'GOAL_ID_MISMATCH');
        if ($invocation->stateVersion !== $state->version()) return $decision('QUARANTINE', 'WORKING_STATE_VERSION_MISMATCH');
        return $decision('ADMIT', 'INVOCATION_CONTEXT_CURRENT');
    }
}
