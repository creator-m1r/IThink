# EXP-131 — Испытания подготовки независимого воспроизведения AL-255

**Статус:** 61 сценариев NOT_STARTED.  
**Испытуемый компонент:** `IndependentReplayPreparation`.

## Цель

Подтвердить, что AL-255 формирует только проверяемую заявку на будущий replay, не исполняет workflow и не подменяет AL-186 verdict.

## Сценарии

| ID | Сценарий | Ожидаемый результат | Статус |
| EXP131-001 | Complete source bundle and sealed preregistered plan | AL255_REPLAY_REQUEST_READY | NOT_STARTED |
| EXP131-002 | Missing original record | REJECTED | NOT_STARTED |
| EXP131-003 | Missing source manifest | REJECTED | NOT_STARTED |
| EXP131-004 | Missing workflow | REJECTED | NOT_STARTED |
| EXP131-005 | Missing ReplayPlan | REJECTED | NOT_STARTED |
| EXP131-006 | Missing AL-182 history | REJECTED | NOT_STARTED |
| EXP131-007 | Wrong AL-182 head | AL-182 rejection | NOT_STARTED |
| EXP131-008 | Broken event hash chain | AL-182 rejection | NOT_STARTED |
| EXP131-009 | Experiment ID mismatch | REJECTED | NOT_STARTED |
| EXP131-010 | Original run role REPLAY | REJECTED | NOT_STARTED |
| EXP131-011 | Original run status FAILED | REJECTED | NOT_STARTED |
| EXP131-012 | Original run status PARTIAL | REJECTED | NOT_STARTED |
| EXP131-013 | Original run status ABORTED | REJECTED | NOT_STARTED |
| EXP131-014 | Original run has parent run | REJECTED | NOT_STARTED |
| EXP131-015 | Original record digest mismatch | REJECTED | NOT_STARTED |
| EXP131-016 | Plan targets another run | REJECTED | NOT_STARTED |
| EXP131-017 | Plan digest invalid | AL-186 validator rejection | NOT_STARTED |
| EXP131-018 | Plan status not SEALED | AL-186 validator rejection | NOT_STARTED |
| EXP131-019 | Workflow schema invalid | AL-186 validator rejection | NOT_STARTED |
| EXP131-020 | Workflow digest changed | REJECTED | NOT_STARTED |
| EXP131-021 | Workflow ID mismatch | REJECTED | NOT_STARTED |
| EXP131-022 | Workflow revision mismatch | REJECTED | NOT_STARTED |
| EXP131-023 | Environment manifest invalid | AL-186 validator rejection | NOT_STARTED |
| EXP131-024 | Environment ID mismatch | REJECTED | NOT_STARTED |
| EXP131-025 | Environment manifest digest mismatch | REJECTED | NOT_STARTED |
| EXP131-026 | Original start event missing | REJECTED | NOT_STARTED |
| EXP131-027 | Original terminal event missing | REJECTED | NOT_STARTED |
| EXP131-028 | Original event reference hash mismatch | REJECTED | NOT_STARTED |
| EXP131-029 | Plan registration event missing | REJECTED | NOT_STARTED |
| EXP131-030 | Plan registration event wrong type | REJECTED | NOT_STARTED |
| EXP131-031 | Plan registration ID mismatch | REJECTED | NOT_STARTED |
| EXP131-032 | Plan registration digest mismatch | REJECTED | NOT_STARTED |
| EXP131-033 | Plan registration precedes original completion | REJECTED | NOT_STARTED |
| EXP131-034 | Plan created before original completion | REJECTED | NOT_STARTED |
| EXP131-035 | Plan registration timestamp precedes plan creation | REJECTED | NOT_STARTED |
| EXP131-036 | Replay RUN_STARTED already present | AL255_REPLAY_ALREADY_STARTED | NOT_STARTED |
| EXP131-037 | Workflow network mode UNRESTRICTED | REJECTED | NOT_STARTED |
| EXP131-038 | ALLOWLIST with empty allowlist | REJECTED | NOT_STARTED |
| EXP131-039 | Approval requirement false | REJECTED | NOT_STARTED |
| EXP131-040 | Plan allows side effects | REJECTED | NOT_STARTED |
| EXP131-041 | Required input absent from original record | REJECTED | NOT_STARTED |
| EXP131-042 | Required input absent from workflow | REJECTED | NOT_STARTED |
| EXP131-043 | Required input bytes missing | REJECTED | NOT_STARTED |
| EXP131-044 | Required input SHA-256 mismatch | REJECTED | NOT_STARTED |
| EXP131-045 | Required input byte length mismatch | REJECTED | NOT_STARTED |
| EXP131-046 | Plan input digest differs from original record | REJECTED | NOT_STARTED |
| EXP131-047 | Duplicate required input ID | REJECTED | NOT_STARTED |
| EXP131-048 | Extra unplanned input bytes | REJECTED | NOT_STARTED |
| EXP131-049 | Input artifact byte map empty | REJECTED | NOT_STARTED |
| EXP131-050 | Valid input map order shuffled | Same deterministic request digest | NOT_STARTED |
| EXP131-051 | Same source bundle replayed twice | Same request digest | NOT_STARTED |
| EXP131-052 | Request JSON field changed after sealing | Digest mismatch | NOT_STARTED |
| EXP131-053 | Request digest field changed | Digest invalid | NOT_STARTED |
| EXP131-054 | Request rebound to another original record | REJECTED | NOT_STARTED |
| EXP131-055 | Request rebound to another workflow | REJECTED | NOT_STARTED |
| EXP131-056 | Request rebound to another plan | REJECTED | NOT_STARTED |
| EXP131-057 | Target environment unknown | Request remains prepared; independence not claimed | NOT_STARTED |
| EXP131-058 | Preparation succeeds | workflow_executed=false | NOT_STARTED |
| EXP131-059 | No human approval supplied | execution_authorized=false | NOT_STARTED |
| EXP131-060 | No execution adapter available | No process started | NOT_STARTED |
| EXP131-061 | CI policy | No CI started | NOT_STARTED |

## Обязательная запись выполнения

Фиксировать commit SHA, PHP version/extensions, OS, исходный experiment ID, original run ID/record digest, source head/event count, workflow ID/revision/digest, plan ID/revision/digest, input artifact IDs/SHA-256/byte length, request ID/digest, issue codes, stdout/stderr, exit code, duration and peak memory.

Ни один сценарий не переводить из NOT_STARTED в PASS без реального исполнения. Не запускать GitHub Actions/CI без отдельного разрешения владельца.
