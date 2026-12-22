# EXP-126 — План проверки AL-251: интеграция с существующей памятью

**Статус:** план; 60 сценариев NOT_STARTED.  
**Architecture:** [AL-AR04-251](../architecture/00AR-04_AL-AR04-251_EXISTING_MEMORY_INTEGRATION_AND_TRANSFER_EVALUATION_TRACEABILITY.md).  
**Read-only audit:** [EXP-126 audit findings](126_AL251_MEMORY_INTEGRATION_AUDIT_AND_VALIDATION_PLAN.md).

## Цель

После реализации проверить, что AL-250 использует существующий SQL Memory Core и AL-182 event ledger, не создавая дублирующих таблиц/реестров и сохраняя прогнозы, исходы, evidence lineage и версионированные профили.

## Сценарии

| ID | Сценарий | Ожидаемый результат | Статус |
| EXP126-001 | Проверка ownership TransferAssessment | Reuse AL-018 TransferAssessment; no duplicate record type | NOT_STARTED |
| EXP126-002 | Проверка ownership MetaExperience | Reuse existing episode/outcome lineage; no parallel experience object | NOT_STARTED |
| EXP126-003 | Проверка ownership TransferReport | Reuse AL-034 TransferReport artifact contract | NOT_STARTED |
| EXP126-004 | Проверка ownership TransferValidationRecord | Keep AL-163 validation record as distinct outcome artifact | NOT_STARTED |
| EXP126-005 | Проверка ownership HeldOutEnvironmentValidation | Keep AL-165 environment-level holdout report as distinct artifact | NOT_STARTED |
| EXP126-006 | Проверка ownership Transfer Certificate | Keep AL-249 certificate as transfer-specific scope authority | NOT_STARTED |
| EXP126-007 | Концептуальная сущность без реализации PHP-класса | Mark implementation status UNKNOWN until code confirms | NOT_STARTED |
| EXP126-008 | Ссылка на точную версию record | Resolve exact immutable version | NOT_STARTED |
| EXP126-009 | Ссылка на отсутствующую версию | Return UNRESOLVED_REFERENCE | NOT_STARTED |
| EXP126-010 | Ссылка с устаревшей версией | Retain stale reference; do not auto-upgrade | NOT_STARTED |
| EXP126-011 | Ссылка только по имени | Reject ambiguous resolution | NOT_STARTED |
| EXP126-012 | Ссылка на artifact digest | Verify digest and artifact origin | NOT_STARTED |
| EXP126-013 | Отсутствующий source_id | Evidence insertion blocked or marked incomplete | NOT_STARTED |
| EXP126-014 | Evidence с source lineage | Source and locator remain queryable | NOT_STARTED |
| EXP126-015 | Два source refs одной независимой группы | Do not count as independent evidence | NOT_STARTED |
| EXP126-016 | Два действительно независимых источника | Independent group may support replication claim subject to design | NOT_STARTED |
| EXP126-017 | Регистрация evaluation run в AL-182 | Experiment ID and genesis event created | NOT_STARTED |
| EXP126-018 | Protocol freeze до прогноза | Frozen protocol digest precedes prediction | NOT_STARTED |
| EXP126-019 | Estimator output до target outcome | Prediction event timestamp/sequence precedes outcome | NOT_STARTED |
| EXP126-020 | Prediction после раскрытия target outcome | Mark RETROSPECTIVE_ONLY; exclude confirmatory calibration | NOT_STARTED |
| EXP126-021 | Повторный event ID | Reject duplicate ID | NOT_STARTED |
| EXP126-022 | Дублированный идентичный event | Idempotent no-op with same fingerprint | NOT_STARTED |
| EXP126-023 | Повторный event с изменённым payload | Reject immutable event mutation | NOT_STARTED |
| EXP126-024 | Append с stale head hash | Reject stale append | NOT_STARTED |
| EXP126-025 | Неверный event type | Reject event type not in AL-182 enum | NOT_STARTED |
| EXP126-026 | Неизвестный payload schema version | Reject or quarantine unsupported payload version | NOT_STARTED |
| EXP126-027 | ANALYSIS_EXECUTED с AL250 payload | Accept with stable event type and typed payload | NOT_STARTED |
| EXP126-028 | RESULT_CLASSIFIED с transfer outcome | Outcome appended, prediction unchanged | NOT_STARTED |
| EXP126-029 | REVIEW_DECISION_RECORDED без promotion | No policy promotion occurs | NOT_STARTED |
| EXP126-030 | CORRECTION_APPENDED сохраняет оригинал | Original preserved; correction linked | NOT_STARTED |
| EXP126-031 | REPLICATION_LINKED связывает независимую проверку | Replication provenance and independence recorded | NOT_STARTED |
| EXP126-032 | DATA_WITHDRAWAL_RECORDED сохраняет историю | Withdrawal appended; historical record retained | NOT_STARTED |
| EXP126-033 | Hash chain tampering | Integrity verification fails | NOT_STARTED |
| EXP126-034 | Event order mutation | Integrity verification fails | NOT_STARTED |
| EXP126-035 | Truncated event chain | Integrity verification fails against head | NOT_STARTED |
| EXP126-036 | Valid hash chain с ложным измерением | Integrity passes but scientific truth remains unverified | NOT_STARTED |
| EXP126-037 | ForecastLedger process restart | Durable replay reads AL-182, not PHP object arrays | NOT_STARTED |
| EXP126-038 | ForecastLedger ретроспективный прогноз | Exclude from prospective evaluation | NOT_STARTED |
| EXP126-039 | Censored target outcome | Mark CENSORED; do not score as zero | NOT_STARTED |
| EXP126-040 | Execution not confirmed | Mark UNKNOWN/non-attributable | NOT_STARTED |
| EXP126-041 | Target mismatch | Mark NON_COMPARABLE | NOT_STARTED |
| EXP126-042 | Unit mismatch | Mark NON_COMPARABLE unless verified conversion | NOT_STARTED |
| EXP126-043 | Horizon mismatch | Mark NON_COMPARABLE | NOT_STARTED |
| EXP126-044 | Environment mismatch | Mark NON_COMPARABLE or separate stratum | NOT_STARTED |
| EXP126-045 | Measurement process shift | Audit measurement shift before mechanism conclusion | NOT_STARTED |
| EXP126-046 | Transfer gain against target-only baseline | Paired gain/loss computed with uncertainty | NOT_STARTED |
| EXP126-047 | Negative transfer | Negative transfer preserved and counted | NOT_STARTED |
| EXP126-048 | Null transfer | Null transfer distinct from negative | NOT_STARTED |
| EXP126-049 | Inconclusive transfer | Do not force binary success/failure | NOT_STARTED |
| EXP126-050 | TransferReport без baseline | Block score without baseline | NOT_STARTED |
| EXP126-051 | Transfer Certificate с новой версией | Create new certificate version/event; preserve prior | NOT_STARTED |
| EXP126-052 | Meta-profile snapshot versioning | Append new memory_record_versions snapshot | NOT_STARTED |
| EXP126-053 | Meta-profile rebuild from event stream | Reconstructed report matches immutable source events | NOT_STARTED |
| EXP126-054 | Hypothesis evidence SUPPORTS | Link SUPPORTS to exact hypothesis version | NOT_STARTED |
| EXP126-055 | Hypothesis evidence CONTRADICTS | Link CONTRADICTS to exact hypothesis version | NOT_STARTED |
| EXP126-056 | Evidence linked to wrong hypothesis version | Reject mismatched hypothesis version | NOT_STARTED |
| EXP126-057 | AL-250 handoff to AL-018 | Append evidence handoff; AL-018 decides its process | NOT_STARTED |
| EXP126-058 | AL-250 handoff to AL-034 | Append evidence handoff; AL-034 retains governance | NOT_STARTED |
| EXP126-059 | AL-250 handoff to AL-249 | Append evidence handoff; AL-249 retains certificate authority | NOT_STARTED |
| EXP126-060 | No SQL migration and no CI invocation | No schema change; no CI run | NOT_STARTED |

## Execution record

Для каждого запуска сохранять commit SHA, schema migration set, PHP/runtime version, SQLite version, fixture hashes, event stream export, expected/actual replay digest, test output, resource usage and reviewer. До реализации все сценарии остаются NOT_STARTED. GitHub Actions/CI не запускать без отдельного разрешения владельца.
