# AL-640 Local Gate Validation Record

**Date:** 2026-12-24  
**Source commit under test:** `c4d3bf30176037bad311b824ccca81494b180748`  
**Scope:** isolated decision-gate conformance only.

## C++20

- Compiler: GNU g++ 14.2.0.
- Command: `g++ -std=c++20 -Wall -Wextra -Wpedantic -Wconversion -Wsign-conversion -Werror main.cpp -o test && ./test`.
- Result: PASS; 9 assertions.
- Covered: current-context admission; retained identity evidence; stale state version; stale cycle; changed goal; changed runtime identity; malformed invocation; future state version; read-only input state.

## PHP

- Runtime: PHP 8.4.24 CLI.
- Syntax commands: `php -l CycleResultAdmissionGate.php`; `php -l al640_cycle_result_admission_gate.php`.
- Result: PASS; no syntax errors.
- Isolated semantic harness: compatible minimal InternalInvocation and UnifiedWorkingState fixtures; 11 assertions passed.
- Covered: current-context admission; explicit reason; both goal identities retained; stale state version; retained version pair; cycle mismatch; goal mismatch; runtime identity mismatch; future version mismatch; read-only behavior.

## Limitations

The PHP semantic harness used minimal compatible fixtures, not the repository's real classes, database schema, or complete runtime. The C++ check compiled the standalone source directly, not the full CMake project. The following remain unexecuted and must not be reported as passed:

- `php AGI_php/tests/al640_cycle_result_admission_gate.php`
- `php AGI_php/tests/unified_mind_runtime.php`
- `php AGI_php/tests/run.php`
- Full CMake build and CTest suite.

GitHub Actions were not triggered, consistent with the repository's energy-use policy.
