# Brainstem — ядро единого разума

**Функция:** одна Cognitive Identity, единый цикл, версионируемое Working State, контракты внутренних процедур, канонизация и SHA-256.

## Код

- [`UnifiedMindRuntime.php`](../../../AGI_php/src/Brain/Brainstem/UnifiedMindRuntime.php) — единый цикл исполнения и единственный владелец состояния.
- [`UnifiedWorkingState.php`](../../../AGI_php/src/Brain/Brainstem/UnifiedWorkingState.php) — версионируемое рабочее состояние и контрольные точки.
- [`CycleResultAdmissionGate.php`](../../../AGI_php/src/Brain/Brainstem/CycleResultAdmissionGate.php) — read-only admission позднего результата по runtime identity, cycle, goal и state version.
- [`InternalProcedure.php`](../../../AGI_php/src/Brain/Brainstem/InternalProcedure.php), [`InternalInvocation.php`](../../../AGI_php/src/Brain/Brainstem/InternalInvocation.php), [`InternalResult.php`](../../../AGI_php/src/Brain/Brainstem/InternalResult.php) — контракт процедуры.
- [`UnifiedCanonical.php`](../../../AGI_php/src/Brain/Brainstem/UnifiedCanonical.php) — канонический JSON и хеши.

## Спецификации и проверка

- [Единый цикл и capability runtime](UNIFIED_BRAIN_CAPABILITY_RUNTIME.md)
- [AL-AR04-320 — поздний результат: admission, quarantine и reconciliation](../../architecture/AL-AR04-320/00AR-04_AL-AR04-320_LATE_COGNITIVE_RESULT_ADMISSION_QUARANTINE_AND_RECONCILIATION.md)
- [EXP-111 — локальная проверка](EXP-111_UNIFIED_MIND_CAPABILITY_RUNTIME_VALIDATION.md)
- Тест: `php AGI_php/tests/unified_mind_runtime.php`
- Тест admission gate: `php AGI_php/tests/al320_cycle_result_admission_gate.php`
- C++20 conformance: `cpp/experiments/al320_late_result_admission` (CTest).
- CLI: [`AGI_php/bin/unified-cycle.php`](../../../AGI_php/bin/unified-cycle.php)

## Связанные базовые файлы ядра

- [Engine.php](../../../AGI_php/src/Engine.php) — базовый такт 15.
- [GoalStack.php](../../../AGI_php/src/GoalStack.php), [Workspace.php](../../../AGI_php/src/Workspace.php), [TickCard.php](../../../AGI_php/src/TickCard.php).
- [Router.php](../../../AGI_php/src/Router.php), [ProcessorExecution.php](../../../AGI_php/src/ProcessorExecution.php), [SystemIdentity.php](../../../AGI_php/src/SystemIdentity.php).
