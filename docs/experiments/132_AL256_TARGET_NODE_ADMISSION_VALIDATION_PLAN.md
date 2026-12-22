# EXP-132 — Валидация AL-AR04-256 Target Node Admission Gate

**Дата:** 2026-12-22  
**Статус:** PLAN ONLY — все сценарии NOT_STARTED.  
**Связанный алгоритм:** [AL-AR04-256](../architecture/00AR-04_AL-AR04-256_TARGET_NODE_ADMISSION_GATE.md).  
**Исполнение:** не запускалось; GitHub Actions/CI запрещены без отдельного разрешения владельца.

## 1. Цель

Проверить повторную привязку AL-255 request, валидацию target EnvironmentManifest, ограниченную совместимость runner/resources, повторное использование AL-186 independence assessor, корректность статусов HOLD/HUMAN_REVIEW_REQUIRED и отсутствие несанкционированных побочных эффектов.

## 2. Методика

- Все fixtures синтетические и явно маркируются как тестовые.
- Каждый сценарий фиксирует входной bundle, версию алгоритма, ожидаемый статус, фактический статус, issue list и digest отчёта.
- Тесты не запускают workflow, shell, PATH, сеть, package manager, SQL writer или AL-182 append.
- Изменение ReplayPlan после sealing требует новой revision и нового preregistration event.
- UNKNOWN, NOT_EVALUATED, DECLARED, INFERRED и REDACTED не заменяются на OBSERVED.
- Ни один сценарий не может объявить физическую независимость только по разным строковым идентификаторам.
- Успешный admission означает только передачу человеку на рассмотрение.

## 3. Сценарии

| ID | Область | Проверка | Статус |
|---|---|---|---|
| EXP132-001 | Source binding and integrity | Valid AL-255 request is rebound to exact source bundle | NOT_STARTED |
| EXP132-002 | Source binding and integrity | Missing request field is rejected | NOT_STARTED |
| EXP132-003 | Source binding and integrity | Tampered request digest is rejected | NOT_STARTED |
| EXP132-004 | Source binding and integrity | Tampered source artifact bytes are rejected | NOT_STARTED |
| EXP132-005 | Source binding and integrity | Source bundle with changed original record is rejected | NOT_STARTED |
| EXP132-006 | Source binding and integrity | Source bundle with changed ReplayPlan is rejected | NOT_STARTED |
| EXP132-007 | Source binding and integrity | Source bundle with changed workflow is rejected | NOT_STARTED |
| EXP132-008 | Source binding and integrity | Source bundle with changed original manifest is rejected | NOT_STARTED |
| EXP132-009 | Source binding and integrity | Source history head mismatch remains rejected | NOT_STARTED |
| EXP132-010 | Source binding and integrity | Canonical request rebuild is deterministic | NOT_STARTED |
| EXP132-011 | Target manifest validation and privacy | Valid target manifest is accepted for assessment | NOT_STARTED |
| EXP132-012 | Target manifest validation and privacy | Missing target manifest field is rejected | NOT_STARTED |
| EXP132-013 | Target manifest validation and privacy | Unsupported target manifest schema version is rejected | NOT_STARTED |
| EXP132-014 | Target manifest validation and privacy | Unknown observations remain UNKNOWN | NOT_STARTED |
| EXP132-015 | Target manifest validation and privacy | Declared runtime version is not treated as OBSERVED | NOT_STARTED |
| EXP132-016 | Target manifest validation and privacy | Inferred hardware fact is not treated as OBSERVED | NOT_STARTED |
| EXP132-017 | Target manifest validation and privacy | Redacted environment variable remains unavailable | NOT_STARTED |
| EXP132-018 | Target manifest validation and privacy | Secret-like environment variable is rejected by existing validator | NOT_STARTED |
| EXP132-019 | Target manifest validation and privacy | Target manifest digest changes when an observed field changes | NOT_STARTED |
| EXP132-020 | Target manifest validation and privacy | Target capture timestamp contributes to target manifest digest | NOT_STARTED |
| EXP132-021 | Runner compatibility | PHP CLI runner matches observed PHP CLI major/minor | NOT_STARTED |
| EXP132-022 | Runner compatibility | PHP major/minor mismatch produces INCOMPATIBLE | NOT_STARTED |
| EXP132-023 | Runner compatibility | PHP language mismatch produces INCOMPATIBLE | NOT_STARTED |
| EXP132-024 | Runner compatibility | Non-CLI SAPI produces INCOMPATIBLE | NOT_STARTED |
| EXP132-025 | Runner compatibility | Missing runtime language produces UNKNOWN | NOT_STARTED |
| EXP132-026 | Runner compatibility | Missing runtime version produces UNKNOWN | NOT_STARTED |
| EXP132-027 | Runner compatibility | Missing SAPI produces UNKNOWN | NOT_STARTED |
| EXP132-028 | Runner compatibility | Unsupported runner ID produces NOT_EVALUATED | NOT_STARTED |
| EXP132-029 | Runner compatibility | Runner argv is never used to infer runner identity | NOT_STARTED |
| EXP132-030 | Runner compatibility | Patch version differences do not claim full runtime equivalence | NOT_STARTED |
| EXP132-031 | Resource compatibility | Observed process memory limit satisfies max_memory_bytes | NOT_STARTED |
| EXP132-032 | Resource compatibility | Observed process memory limit below requirement produces INCOMPATIBLE | NOT_STARTED |
| EXP132-033 | Resource compatibility | Unknown process memory limit produces UNKNOWN | NOT_STARTED |
| EXP132-034 | Resource compatibility | Total host RAM is not substituted for process memory limit | NOT_STARTED |
| EXP132-035 | Resource compatibility | Missing resource constraints produce UNKNOWN | NOT_STARTED |
| EXP132-036 | Resource compatibility | Unsupported resource constraint produces NOT_EVALUATED | NOT_STARTED |
| EXP132-037 | Resource compatibility | Invalid max_memory_bytes type fails closed | NOT_STARTED |
| EXP132-038 | Resource compatibility | Zero or negative memory requirement is rejected or held | NOT_STARTED |
| EXP132-039 | Resource compatibility | Resource units remain bytes and are not silently converted | NOT_STARTED |
| EXP132-040 | Resource compatibility | Multiple resource constraints preserve each individual status | NOT_STARTED |
| EXP132-041 | Independence and common causes | Existing AL-186 assessor is reused | NOT_STARTED |
| EXP132-042 | Independence and common causes | Observed distinct host identity matches INDEPENDENT requirement | NOT_STARTED |
| EXP132-043 | Independence and common causes | Shared host identity fails INDEPENDENT requirement | NOT_STARTED |
| EXP132-044 | Independence and common causes | Partially known host identity is not treated as DISTINCT | NOT_STARTED |
| EXP132-045 | Independence and common causes | Explicitly allowed UNKNOWN remains visible | NOT_STARTED |
| EXP132-046 | Independence and common causes | UNKNOWN without explicit allowance blocks admission | NOT_STARTED |
| EXP132-047 | Independence and common causes | Shared runtime configuration creates common-cause edge | NOT_STARTED |
| EXP132-048 | Independence and common causes | Shared dependency lockfile creates common-cause edge | NOT_STARTED |
| EXP132-049 | Independence and common causes | Shared external service remains a possible common cause | NOT_STARTED |
| EXP132-050 | Independence and common causes | Capture tool digest match remains a possible shared observation cause | NOT_STARTED |
| EXP132-051 | Admission and human review boundary | All supported checks pass and requirements match: HUMAN_REVIEW_REQUIRED | NOT_STARTED |
| EXP132-052 | Admission and human review boundary | Runner incompatibility produces HOLD | NOT_STARTED |
| EXP132-053 | Admission and human review boundary | Resource unknown produces HOLD | NOT_STARTED |
| EXP132-054 | Admission and human review boundary | Independence requirement mismatch produces HOLD | NOT_STARTED |
| EXP132-055 | Admission and human review boundary | Incomplete independence assessment produces HOLD | NOT_STARTED |
| EXP132-056 | Admission and human review boundary | Approval request is created only for HUMAN_REVIEW_REQUIRED | NOT_STARTED |
| EXP132-057 | Admission and human review boundary | Approval request lists only APPROVE REJECT REQUEST_MORE_EVIDENCE | NOT_STARTED |
| EXP132-058 | Admission and human review boundary | Approval request never grants authorization | NOT_STARTED |
| EXP132-059 | Admission and human review boundary | AL-256 never records a human decision | NOT_STARTED |
| EXP132-060 | Admission and human review boundary | AL-256 never executes workflow | NOT_STARTED |
| EXP132-061 | Digest, safety and non-effects | Report self-digest verifies after removing digest field | NOT_STARTED |
| EXP132-062 | Digest, safety and non-effects | Report self-digest has no recursive approval reference | NOT_STARTED |
| EXP132-063 | Digest, safety and non-effects | Canonicalization failure is fail-closed | NOT_STARTED |
| EXP132-064 | Digest, safety and non-effects | Target manifest digest is bound into report | NOT_STARTED |
| EXP132-065 | Digest, safety and non-effects | Source request digest is bound into report | NOT_STARTED |
| EXP132-066 | Digest, safety and non-effects | Execution isolation remains NOT_ASSESSED | NOT_STARTED |
| EXP132-067 | Digest, safety and non-effects | Network policy declaration is not treated as enforcement | NOT_STARTED |
| EXP132-068 | Digest, safety and non-effects | Side-effect declaration is not treated as sandbox proof | NOT_STARTED |
| EXP132-069 | Digest, safety and non-effects | No shell or PATH invocation occurs | NOT_STARTED |
| EXP132-070 | Digest, safety and non-effects | No network package installation SQL write or event append occurs | NOT_STARTED |

## 4. Критерии завершения

1. Все 60 сценариев имеют фактические результаты и ссылки на fixtures.
2. Все отрицательные сценарии подтверждают fail-closed поведение.
3. Неизвестные и неподдерживаемые требования не приводят к автоматическому PASS.
4. HUMAN_REVIEW_REQUIRED не трактуется как APPROVED.
5. Ни один сценарий не запускает workflow и не изменяет исходную историю.
6. Digest отчёта пересчитывается независимо.
7. Независимый reviewer проверяет соответствие AL-186 semantics.
8. Результаты не переносятся в SQL memory как подтверждённое знание до отдельной процедуры review.

## 5. Текущее состояние

- Сценариев: 60.
- NOT_STARTED: 60.
- PASSED: 0.
- FAILED: 0.
- INCONCLUSIVE: 0.
- Runtime execution: NOT RUN.
- PHP lint: NOT RUN.
- Full test suite: NOT RUN.
- GitHub Actions/CI: NOT RUN.
- Cross-host validation: NOT RUN.
