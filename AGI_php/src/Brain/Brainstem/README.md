# Brainstem — единый цикл, рабочее состояние и контракты процедур

Функциональная область единого мозга. Все процедуры принадлежат одному runtime; отдел не имеет собственной памяти или идентичности.

Файлы кода:
- [`InternalInvocation.php`](InternalInvocation.php)
- [`InternalProcedure.php`](InternalProcedure.php)
- [`InternalResult.php`](InternalResult.php)
- [`UnifiedCanonical.php`](UnifiedCanonical.php)
- [`UnifiedMindRuntime.php`](UnifiedMindRuntime.php)
- [`CycleResultAdmissionGate.php`](CycleResultAdmissionGate.php) — admission check for late procedure results against identity, cycle, goal and state version.
- [`UnifiedWorkingState.php`](UnifiedWorkingState.php)

Спецификация и индекс: [docs/brain/Brainstem/README.md](../../../../docs/brain/Brainstem/README.md).
