# AL-AR04-253 — Независимая проверка воспроизводимости transfer replay

**Версия:** 1.0.0  
**Дата:** 2026-12-22  
**Статус:** Audit and test expansion authored; PHP execution NOT RUN.

## 1. Цель

AL-253 проверяет AL-252 как вычислительную процедуру над detached export. Он не реализует новый replay engine, event ledger, lifecycle machine или environment manager. Используются:
- AL-182 `ExperimentEventLedger::verifyExportedHistory`;
- AL-183 `ExperimentalStateProjector::project`;
- AL-186 environment manifest and reproduction comparison contracts;
- AL-252 `TransferEvaluationReplay`.

## 2. Проведённый source audit

Проверены актуальные исходники:
- `AGI_php/src/ExperimentEventLedger.php`;
- `AGI_php/src/ExperimentalStateProjector.php`;
- `AGI_php/src/TransferEvaluationReplay.php`;
- `AGI_php/tests/al252_transfer_evaluation_replay.php`;
- `AGI_php/tests/run.php`;
- `AGI_php/src/autoload.php`;
- `AGI_php/README.md`.

Подтверждено:
1. AL-182 экспортная проверка требует непустой ordered list, корректные format version, sequence, event identity, closed event type, timestamp, actor/reason, payload, artifact refs, previous hash, event hash и expected head.
2. AL-183 требует object events, contiguous sequence, valid lifecycle and artifact/run/analysis/result references; его итоговый статус — `AL183_STATE_VALID` только при отсутствии violations.
3. AL-183 не заменяет AL-182 hash verification; AL-252 правильно вызывает оба слоя последовательно.
4. `tests/run.php` уже подключает `al252_transfer_evaluation_replay.php`; дополнительная регистрация не нужна.
5. PHP 8.4 доступен в отдельной рабочей среде, но исходники репозитория не смонтированы в ней; сетевое получение исходников из этого окружения недоступно. Поэтому нельзя честно заявить о PHP lint или выполнении тестов.
6. AL-182 прямо ограничивает смысл hash-chain: это внутренняя согласованность экспортированной истории, не authenticity, completeness или scientific truth.

## 3. Изменения тестов

Расширен `AGI_php/tests/al252_transfer_evaluation_replay.php`:
- wrong expected head;
- LOWER_IS_BETTER;
- отрицательный transfer;
- null transfer в пределах заранее объявленной tolerance;
- строгий boolean outcome;
- неизвестная версия AL250 schema;
- cross-run result rejection;
- обязательная причина цензурирования.

Существующие тесты включают deterministic digest, tamper detection, positive gain, per-case Brier, censored result, invalid probability и lifecycle failure.

Эти проверки **добавлены, но не исполнены**.

## 4. Алгоритмы AL-253

### AL253-01 — Фиксация исходного объекта

**Вход:** Detached AL-182 export, expected head hash.  
**Действия:** Принимать только полный экспорт в исходном порядке; сохранить его fingerprint, число событий и expected head.  
**Выход:** ReplayInputManifest.  
**Критерий:** Fingerprint фиксируется до проверки.

### AL253-02 — Проверка формата входа

**Вход:** Events and head hash.  
**Действия:** Проверить list shape, непустоту, допустимый SHA-256 формат head.  
**Выход:** InputDecision.  
**Критерий:** Неверный контейнер не нормализуется молча.

### AL253-03 — Проверка hash chain

**Вход:** Detached events.  
**Действия:** Вызвать ExperimentEventLedger::verifyExportedHistory без собственной реализации хэширования.  
**Выход:** AL182IntegrityReport.  
**Критерий:** Используется один canonical verifier.

### AL253-04 — Сопоставление event count

**Вход:** Integrity report and source manifest.  
**Действия:** Сравнить число событий в исходном manifest и отчёте verifier.  
**Выход:** CountAgreement.  
**Критерий:** Никакие события не теряются при преобразовании.

### AL253-05 — Нормализация JSON типов

**Вход:** Verified event sequence.  
**Действия:** Преобразовать associative arrays в объекты, сохранив list arrays, scalar types и null.  
**Выход:** NormalizedHistory.  
**Критерий:** Нормализация не меняет семантику canonical JSON.

### AL253-06 — Повторная проверка head

**Вход:** Normalized history.  
**Действия:** Передать тот же expected head в AL-183; убедиться, что projector связывает проекцию с проверенным источником.  
**Выход:** ProjectionHeadBinding.  
**Критерий:** Проекция не может относиться к другому head.

### AL253-07 — Проверка lifecycle

**Вход:** Normalized events.  
**Действия:** Вызвать ExperimentalStateProjector::project; не копировать state machine.  
**Выход:** AL183LifecycleReport.  
**Критерий:** Только AL183_STATE_VALID разрешает предметную оценку.

### AL253-08 — Проверка версии projector

**Вход:** Lifecycle report.  
**Действия:** Сохранить фактическую AL-183 version в provenance отчёта AL-253.  
**Выход:** ProjectorVersion.  
**Критерий:** Изменение projector версии меняет provenance.

### AL253-09 — Сверка source event count

**Вход:** AL-182 and AL-183 reports.  
**Действия:** Сопоставить event_count/source_event_count и last sequence.  
**Выход:** HistoryCompletenessCheck.  
**Критерий:** Обе проекции должны видеть одну историю.

### AL253-10 — Проверка единственности evaluation

**Вход:** Frozen protocol envelope.  
**Действия:** Найти ровно один AL250 evaluation envelope для поддерживаемого L1 профиля.  
**Выход:** EvaluationCardinality.  
**Критерий:** Нулевая или множественная неоднозначность блокирует scoring.

### AL253-11 — Проверка временной фиксации прогноза

**Вход:** PROTOCOL_FROZEN event.  
**Действия:** Убедиться, что prediction и estimand находятся в frozen protocol, а не только в result payload.  
**Выход:** ProspectiveLock.  
**Критерий:** Поздняя подмена прогноза обнаруживается hash chain.

### AL253-12 — Проверка версии evaluation schema

**Вход:** schema_id/schema_version.  
**Действия:** Требовать точную поддерживаемую версию; не применять автоматическую миграцию payload.  
**Выход:** SchemaCompatibility.  
**Критерий:** Неизвестная версия отклоняется явно.

### AL253-13 — Проверка event lineage

**Вход:** protocol, analysis, result refs.  
**Действия:** Проверить sequence, run ID, analysis event ID и evaluation ID без join по похожим именам.  
**Выход:** LineageGraph.  
**Критерий:** Все связи точные и versioned.

### AL253-14 — Проверка baseline и domain refs

**Вход:** Versioned refs.  
**Действия:** Сопоставить estimator, source, target и baseline refs с frozen spec.  
**Выход:** ReferenceIntegrity.  
**Критерий:** Нельзя подменять latest reference.

### AL253-15 — Проверка числового домена

**Вход:** Probability and metrics.  
**Действия:** Отвергать NaN, infinity, numeric strings, неверные типы и выход за диапазон.  
**Выход:** NumericDomainDecision.  
**Критерий:** Неявное преобразование типов запрещено.

### AL253-16 — Проверка направления метрики

**Вход:** Metric direction.  
**Действия:** Проверить HIGHER_IS_BETTER/LOWER_IS_BETTER и воспроизвести оба знака.  
**Выход:** DirectionDecision.  
**Критерий:** Один raw difference не трактуется универсально.

### AL253-17 — Проверка зоны нулевого эффекта

**Вход:** Preregistered tolerance.  
**Действия:** Проверить симметричное применение tolerance до и после нуля.  
**Выход:** NullBandDecision.  
**Критерий:** Порог не подбирается после исхода.

### AL253-18 — Проверка статуса исхода

**Вход:** Outcome status and reason.  
**Действия:** Разделить OBSERVED, CENSORED и NON_COMPARABLE; требовать reason для неполных случаев.  
**Выход:** OutcomeAvailability.  
**Критерий:** Недоступный результат не кодируется нулём.

### AL253-19 — Сравнение независимых запусков

**Вход:** Same frozen input repeated.  
**Действия:** Повторить replay с неизменными событиями и средой; сравнить полный report digest и содержимое.  
**Выход:** DeterminismComparison.  
**Критерий:** Одинаковые входы и версии дают одинаковый отчёт.

### AL253-20 — Регистрация ограничений и отказов

**Вход:** All reports and failures.  
**Действия:** Сохранить ошибки, предупреждения, версии, source refs и запрет claims; не писать память.  
**Выход:** ReplayAuditRecord.  
**Критерий:** Ни один отказ не превращается в успех или knowledge promotion.

## 5. Архитектурные инварианты

1. AL-253 is a verification protocol for AL-252, not a second replay engine.
2. AL-182 remains the only canonical event hash-chain verifier.
3. AL-183 remains the only lifecycle state-machine authority.
4. AL-186 remains the authority for environment manifests and reproduction comparison.
5. Detached input must be a non-empty ordered list.
6. Expected head must be a 64-character hexadecimal SHA-256.
7. Every event sequence equals its one-based position.
8. Event IDs are unique within the export.
9. All events belong to one experiment.
10. Every event type belongs to the AL-182 closed event vocabulary.
11. Every event has valid format version and timestamps.
12. Canonical event hash is recalculated by AL-182, never reimplemented in AL-253.
13. Every previous hash links to the preceding event hash.
14. Final event hash equals expected head.
15. Event count remains constant across verification and projection.
16. JSON normalization preserves object/list distinction.
17. Normalization preserves scalar types and null values.
18. AL-183 receives exactly the verified event sequence.
19. AL-183 projection must bind to the same source head hash.
20. AL-183_STATE_VALID is mandatory before transfer metrics.
21. AL-183 version is recorded in report provenance.
22. Lifecycle violations are not suppressed by a valid hash chain.
23. Exactly one AL250 transfer evaluation is supported by this L1 report.
24. Prediction is read only from frozen protocol.
25. Outcome is read only from a linked result event.
26. Estimator version is exact and immutable for the evaluation.
27. Source and target domains remain distinct.
28. Baseline identity is preregistered.
29. Evaluation schema version is exact and explicit.
30. Run identity must match across analysis and result.
31. Result analysis_event_id must point to the linked analysis.
32. Evaluation ID must match frozen spec and outcome.
33. Probability must be finite numeric [0,1].
34. Boolean outcome must be strict boolean.
35. Metrics must be finite numeric values.
36. Metric direction must be explicit.
37. Null tolerance must be finite and non-negative.
38. OBSERVED is the only scored outcome state.
39. CENSORED requires an explicit reason.
40. NON_COMPARABLE requires an explicit reason.
41. Single-case Brier loss is not estimator calibration.
42. Single paired difference is not population transferability.
43. Same input bytes and algorithm versions produce same report digest.
44. Report digest excludes its own digest field.
45. Source head and event IDs are included in report provenance.
46. AL-182 integrity does not prove authenticity or completeness of an export.
47. AL-183 validity does not prove scientific truth.
48. AL-253 does not execute experiments.
49. AL-253 does not write SQL or mutate memory.
50. AL-253 does not promote hypotheses, estimators or policies.
51. Runtime tests are NOT_RUN until an authorized local execution is captured.
52. GitHub Actions/CI remains disabled absent owner approval.

## 6. План экспериментов EXP-129

68 сценариев ниже имеют статус NOT_STARTED. Исполнение должно фиксировать commit SHA, PHP version, extensions, exact command, stdout/stderr, exit code, elapsed time, peak memory, input event count, expected head, report digest и повторный digest.

| ID | Сценарий | Ожидаемый результат | Статус |
| EXP129-001 | Empty event list | Input rejected before verifier | NOT_STARTED |
| EXP129-002 | Associative map instead of list | Input rejected | NOT_STARTED |
| EXP129-003 | Malformed expected head | Input rejected | NOT_STARTED |
| EXP129-004 | Wrong expected head | AL-182 verification rejects | NOT_STARTED |
| EXP129-005 | Valid detached history | Integrity passes | NOT_STARTED |
| EXP129-006 | Tampered event payload | Hash mismatch | NOT_STARTED |
| EXP129-007 | Tampered event type | Hash mismatch or closed-vocabulary rejection | NOT_STARTED |
| EXP129-008 | Tampered previous hash | Chain mismatch | NOT_STARTED |
| EXP129-009 | Missing middle event | Sequence/head verification rejects | NOT_STARTED |
| EXP129-010 | Duplicated event ID | AL-182 rejects | NOT_STARTED |
| EXP129-011 | Mixed experiment IDs | AL-182 rejects | NOT_STARTED |
| EXP129-012 | Unknown event type | AL-182 rejects | NOT_STARTED |
| EXP129-013 | Unsupported format version | AL-182 rejects | NOT_STARTED |
| EXP129-014 | Invalid timestamp | AL-182 rejects | NOT_STARTED |
| EXP129-015 | Invalid actor/reason | AL-182 rejects | NOT_STARTED |
| EXP129-016 | Malformed artifact ref | AL-182 rejects | NOT_STARTED |
| EXP129-017 | Artifact hash changed | AL-182 rejects | NOT_STARTED |
| EXP129-018 | Event count mismatch | AL-253 blocks projection | NOT_STARTED |
| EXP129-019 | Associative array event input | Normalization preserves values and projection passes | NOT_STARTED |
| EXP129-020 | Object event input | Projection passes with unchanged canonical meaning | NOT_STARTED |
| EXP129-021 | List/object ambiguity in nested payload | Normalization test verifies type preservation | NOT_STARTED |
| EXP129-022 | Null payload field | Null remains null | NOT_STARTED |
| EXP129-023 | Unicode payload | Canonical digest remains stable | NOT_STARTED |
| EXP129-024 | Different object key insertion order | Canonical digest remains equal | NOT_STARTED |
| EXP129-025 | Different list element order | Canonical digest differs | NOT_STARTED |
| EXP129-026 | AL-183 projector invalid sequence | AL-253 blocks scoring | NOT_STARTED |
| EXP129-027 | AL-183 source head mismatch | Projection binding rejects | NOT_STARTED |
| EXP129-028 | AL-183 version changed | Report provenance records changed version | NOT_STARTED |
| EXP129-029 | No frozen protocol event | AL-252/253 rejects | NOT_STARTED |
| EXP129-030 | Multiple evaluation envelopes | Ambiguity blocks scoring | NOT_STARTED |
| EXP129-031 | Prediction only in result payload | Prospective lock rejects | NOT_STARTED |
| EXP129-032 | Prediction changed but event hash not updated | AL-182 rejects | NOT_STARTED |
| EXP129-033 | Estimator version omitted | Spec rejects | NOT_STARTED |
| EXP129-034 | Source domain ref omitted | Spec rejects | NOT_STARTED |
| EXP129-035 | Target domain ref omitted | Spec rejects | NOT_STARTED |
| EXP129-036 | Baseline ref omitted | Spec rejects | NOT_STARTED |
| EXP129-037 | Unknown evaluation schema | Spec rejects | NOT_STARTED |
| EXP129-038 | Probability numeric string | Spec rejects | NOT_STARTED |
| EXP129-039 | Probability NaN | Spec rejects | NOT_STARTED |
| EXP129-040 | Probability infinity | Spec rejects | NOT_STARTED |
| EXP129-041 | Probability below zero | Spec rejects | NOT_STARTED |
| EXP129-042 | Probability above one | Spec rejects | NOT_STARTED |
| EXP129-043 | Strict boolean target | Outcome accepted | NOT_STARTED |
| EXP129-044 | Integer target 0/1 | Outcome rejected | NOT_STARTED |
| EXP129-045 | Metric NaN/infinity | Outcome rejects | NOT_STARTED |
| EXP129-046 | Run ID mismatch | AL-183/AL-252 rejects | NOT_STARTED |
| EXP129-047 | Analysis event ref mismatch | AL-183 rejects | NOT_STARTED |
| EXP129-048 | Evaluation ID mismatch | AL-252 rejects | NOT_STARTED |
| EXP129-049 | HIGHER_IS_BETTER positive gain | Positive class | NOT_STARTED |
| EXP129-050 | HIGHER_IS_BETTER negative gain | Negative class | NOT_STARTED |
| EXP129-051 | LOWER_IS_BETTER positive gain | Sign reversed correctly | NOT_STARTED |
| EXP129-052 | LOWER_IS_BETTER negative gain | Negative class | NOT_STARTED |
| EXP129-053 | Gain exactly at tolerance | Null class | NOT_STARTED |
| EXP129-054 | Gain inside tolerance | Null class | NOT_STARTED |
| EXP129-055 | Gain outside tolerance | Positive or negative class | NOT_STARTED |
| EXP129-056 | Censored with reason | Incomplete, no metrics | NOT_STARTED |
| EXP129-057 | Censored without reason | Outcome rejects | NOT_STARTED |
| EXP129-058 | Non-comparable with reason | Incomplete, no metrics | NOT_STARTED |
| EXP129-059 | Non-comparable without reason | Outcome rejects | NOT_STARTED |
| EXP129-060 | Repeat identical replay 100 times | Same report digest | NOT_STARTED |
| EXP129-061 | Reorder input events | Integrity rejects | NOT_STARTED |
| EXP129-062 | Change replay engine version | Provenance/digest changes | NOT_STARTED |
| EXP129-063 | Change AL-183 version | Provenance/digest changes | NOT_STARTED |
| EXP129-064 | Inspect claims after successful replay | No truth/authenticity/calibration claim | NOT_STARTED |
| EXP129-065 | Inspect claims after failure | No success or knowledge promotion | NOT_STARTED |
| EXP129-066 | No database configured | Detached read-only replay has no DB dependency | NOT_STARTED |
| EXP129-067 | Read-only audit | No SQL mutation or event append | NOT_STARTED |
| EXP129-068 | CI policy | No GitHub Actions run | NOT_STARTED |

## 7. Метод воспроизводимости

Для каждого запуска фиксировать:
1. exact commit SHA;
2. AL-182 version и canonical JSON contract;
3. AL-183 projector version;
4. AL-252 replay engine version;
5. PHP runtime и extensions;
6. exact detached fixture/export SHA-256;
7. expected event head;
8. event count;
9. command line and process exit code;
10. report SHA-256;
11. wall-clock duration and peak memory;
12. reviewer and execution environment identity.

Повторный запуск должен сравнивать не только report digest, но и структурное содержимое отчёта. Различие digest требует остановки и классификации причины, не автоматического выбора «последнего» отчёта.

## 8. Критерии прохождения

- AL-182 rejects tampering and malformed chain.
- AL-183 rejects invalid lifecycle and source-head mismatch.
- AL-252 rejects unknown schemas, malformed estimands and invalid numeric domains.
- HIGHER_IS_BETTER and LOWER_IS_BETTER behave symmetrically.
- Positive, negative and null outcomes remain distinct.
- Censored and non-comparable outcomes are never scored as zero.
- Repeated identical replay yields identical canonical report digest.
- No SQL writes, event appends, memory mutations or knowledge promotion.
- PHP syntax, focused test and full suite must be executed locally and logged before claiming PASS.
- CI/GitHub Actions are not run without explicit owner approval.

## 9. Текущий статус и ограничения

- Source audit: completed through repository file inspection.
- Test expansion: committed.
- PHP lint: NOT RUN.
- Focused AL-252 tests: NOT RUN.
- Full PHP test suite: NOT RUN.
- Runtime reproducibility experiment: NOT RUN.
- SQL mutations: none.
- GitHub Actions/CI: not run.

Следующий этап после локального исполнения — исправление фактических failures и проверка AL-254 integration, которая использует AL-185/AL-186 вместо второго package/reproduction engine. См. [AL-AR04-254](00AR-04_AL-AR04-254_PORTABLE_EXPERIMENT_REPLAY_PACKAGE.md) и [EXP-130](../experiments/130_AL254_PORTABLE_REPLAY_PACKAGE_VALIDATION_PLAN.md). Не добавлять durable SQL writer до успешной независимой проверки.
