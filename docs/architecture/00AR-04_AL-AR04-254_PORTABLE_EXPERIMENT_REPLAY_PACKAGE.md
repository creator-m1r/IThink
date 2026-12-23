# AL-AR04-254 — Связка transfer evaluation с переносимым исследовательским объектом

**Версия:** 2.0.0  
**Дата:** 2026-12-22  
**Статус:** PHP integration slice authored; runtime tests NOT RUN.

## 1. Архитектурное решение

В IThink уже реализованы:
- AL-185 `ResearchObjectPackager` — BagIt 1.0 + RO-Crate 1.2 package;
- AL-184 `ArtifactEvidenceVerifier` — байтовая целостность и declared artifact lineage;
- AL-186 `EnvironmentManifestValidator`, `ExecutionRecordValidator`, `ReplayPlanValidator`, `ReproducibilityEvidenceVerifier`, `ReproducibilityReportBuilder`;
- AL-252 `TransferEvaluationReplay`.

Создавать второй portable packager или вторую environment/reproduction framework запрещено архитектурно.

AL-254 — специализированная связка:
1. повторяет AL-252;
2. проверяет исходный AL-186 evidence bundle существующим AL-186 verifier;
3. сохраняет оба результата и точные ссылки в supplemental JSON;
4. передаёт этот JSON существующему AL-185 packager;
5. проверяет перенесённый AL-185 package и повторно запускает AL-252/AL-186 уже по содержимому пакета.

## 2. Подтверждённые API и форматы

### AL-185
`ResearchObjectPackager::build(events, ledgerIntegrity, lifecycleReport, artifactReport, targetParentDirectory, packageId)` создаёт BagIt/RO-Crate directory package. Он проверяет AL-182 detached chain, AL-183 source head, AL-184 report, копирует только проверенные artifact bytes и сам вызывает `verifyPackage` до публикации.

`ResearchObjectPackager::verifyPackage(packageDirectory)` выполняет offline fixity/coverage verification.

AL-185 расширен необязательным седьмым аргументом `supplementalPayloads`. Разрешены только JSON object payloads под `data/supplemental/*.json`. Эти файлы входят в payload inventory, SHA-256/SHA-512 BagIt manifests, package-report.json и RO-Crate hasPart. Старые шесть аргументов остаются совместимыми.

### AL-186
`ReproducibilityEvidenceVerifier::verify(bundle)` требует:
- original_record, replay_record;
- original_manifest, replay_manifest;
- workflow, replay_plan;
- al182_events, al182_head_hash;
- artifact_bytes map.

Он сам вызывает существующие validators, сравнивает workflow/manifests/artifacts/event references/chronology/environment/required matches/acceptance criteria и формирует bounded evidence report. AL-254 не переписывает его проверки.

## 3. Реализация AL-254

Файл: `AGI_php/src/TransferEvaluationEvidenceBinder.php`.

### 3.1. buildSupplement(events, head, al186Bundle)

- проверяет AL-182 detached chain;
- требует exact canonical equality AL-186 events и AL-252 events;
- требует одинаковый AL-182 head;
- выполняет AL-252 replay;
- выполняет AL-186 `ReproducibilityEvidenceVerifier::verify`;
- сохраняет все AL-186 bundle fields, кроме повторяемых AL-182 events/head и artifact bytes;
- сохраняет точный отсортированный список artifact IDs, байты которых будут извлечены из AL-185 payload;
- создаёт supplemental JSON с отдельными AL-252 и AL-186 verdicts;
- не объявляет reproduction при incomplete/invalid AL-186 report.

### 3.2. verifySupplement(...)

- проверяет supplemental content SHA-256;
- проверяет schema/version;
- повторно проверяет AL-182 history;
- повторяет AL-252 и сравнивает полный canonical report;
- восстанавливает AL-186 bundle, используя artifact bytes из AL-185;
- повторяет AL-186 verifier и сравнивает полный canonical report.

### 3.3. verifyResearchObjectPackage(packageDirectory)

- сначала вызывает AL-185 `verifyPackage`;
- читает только package event envelope, package report и supplemental JSON;
- проверяет совпадение experiment ID/head;
- проверяет регистрацию supplement и его digest в package-report.json;
- разрешает AL-186 artifact IDs только через included_artifacts;
- запрещает path traversal и symlink;
- читает artifact bytes только внутри verified package root;
- вызывает `verifySupplement` без доступа к исходной SQL базе.

## 4. Почему AL-252 и AL-186 не объединяются в один verdict

AL-252 оценивает transfer estimator и исход целевого задания. AL-186 оценивает воспроизводимость конкретной пары original/replay runs по заранее объявленному workflow, среде и критериям.

Поэтому:
- AL-252 REPLAY_COMPLETE не означает AL-186 REPRODUCED;
- AL-185 PACKAGE_VALID означает целостность BagIt/RO-Crate контейнера, а не научную достоверность;
- AL-186 REPRODUCED_WITHIN_DECLARED_REQUIRED_MATCHES остаётся ограниченным конкретной парой запусков и конкретным планом;
- ни один из этих статусов не доказывает authenticity источника или измерений.

## 5. Алгоритмы AL-254

### AL254-01 — Проверка исходной истории

**Вход:** AL-182 events and head.  
**Действия:** Вызвать ExperimentEventLedger::verifyExportedHistory и остановить обработку при любой ошибке.  
**Выход:** VerifiedSource.  
**Критерий:** AL-182 остаётся единственным hash-chain verifier.

### AL254-02 — Сверка истории AL-186

**Вход:** AL-186 bundle and AL-252 history.  
**Действия:** Проверить полное canonical equality списка событий и равенство head hash.  
**Выход:** SharedHistoryBinding.  
**Критерий:** Два набора событий нельзя склеивать по близким идентификаторам.

### AL254-03 — Повтор AL-252

**Вход:** Verified events and head.  
**Действия:** Вызвать существующий TransferEvaluationReplay и сохранить полный report.  
**Выход:** TransferReport.  
**Критерий:** Новый evaluator не создаётся.

### AL254-04 — Проверка AL-186 evidence

**Вход:** Existing reproducibility bundle.  
**Действия:** Вызвать ReproducibilityEvidenceVerifier::verify без переписывания его критериев.  
**Выход:** ReproducibilityReport.  
**Критерий:** Статусы COMPLETE/INCOMPLETE/INVALID сохраняются.

### AL254-05 — Разделение verdicts

**Вход:** AL-252 and AL-186 reports.  
**Действия:** Не выводить reproduction из одного AL-252 результата; хранить обе оценки отдельно.  
**Выход:** DualEvidenceStatus.  
**Критерий:** Transfer estimate и reproduction assessment — разные утверждения.

### AL254-06 — Выделение bundle objects

**Вход:** AL-186 bundle.  
**Действия:** Сохранить records, manifests, workflow и replay plan; убрать только повторяемые event history и artifact bytes.  
**Выход:** PortableEvidenceObjects.  
**Критерий:** Не терять поля исходного bundle.

### AL254-07 — Фиксация artifact IDs

**Вход:** AL-186 artifact_bytes map.  
**Действия:** Сохранить отсортированный список ID, для которых AL-186 запросил bytes.  
**Выход:** ArtifactClosureRefs.  
**Критерий:** Не копировать bytes второй раз в supplemental JSON.

### AL254-08 — Формирование supplemental object

**Вход:** AL-252 report, AL-186 report, refs.  
**Действия:** Создать версионированный JSON payload для AL-185.  
**Выход:** TransferEvidenceSupplement.  
**Критерий:** Supplement не является самостоятельным BagIt/RO-Crate пакетом.

### AL254-09 — Хеширование supplement

**Вход:** Canonical supplement without content_sha256.  
**Действия:** Вычислить SHA-256 по canonical JSON и добавить digest последним полем.  
**Выход:** SupplementDigest.  
**Критерий:** Digest не включает себя.

### AL254-10 — Приём supplemental payload в AL-185

**Вход:** Supplement map and relative path.  
**Действия:** Расширить существующий ResearchObjectPackager optional parameter; разрешить только безопасный data/supplemental/*.json path.  
**Выход:** AL185SupplementInput.  
**Критерий:** Старые вызовы AL-185 остаются совместимыми.

### AL254-11 — Запись payload

**Вход:** Validated supplemental object.  
**Действия:** Сохранить JSON в staging data tree; запретить traversal, symlink и произвольные расширения.  
**Выход:** SupplementFile.  
**Критерий:** Путь остаётся внутри data/.

### AL254-12 — BagIt coverage

**Вход:** Supplement file and payload inventory.  
**Действия:** Включить supplement в SHA-256/SHA-512 payload manifests.  
**Выход:** BagItPayloadCoverage.  
**Критерий:** Существующий AL-185 verifier проверяет полный payload coverage.

### AL254-13 — RO-Crate coverage

**Вход:** Supplement file metadata.  
**Действия:** Добавить supplement в support files и hasPart graph.  
**Выход:** RoCrateSupplementEntity.  
**Критерий:** RO-Crate graph ссылается на тот же относительный путь.

### AL254-14 — Package report binding

**Вход:** Supplement path and digest.  
**Действия:** Внести path и file SHA-256 в package-report.json.  
**Выход:** SupplementPackageRecord.  
**Критерий:** Отчёт связывает supplement с конкретным BagIt payload.

### AL254-15 — Standalone AL-185 verification

**Вход:** Completed BagIt package.  
**Действия:** Вызвать ResearchObjectPackager::verifyPackage без SQLite.  
**Выход:** VerifiedResearchObject.  
**Критерий:** Проверяется fixity контейнера, не подлинность пакета.

### AL254-16 — Извлечение event history

**Вход:** Verified AL-185 package.  
**Действия:** Прочитать data/experiment-events.json, head и experiment ID.  
**Выход:** DetachedHistory.  
**Критерий:** Исходная БД не нужна.

### AL254-17 — Извлечение artifact bytes

**Вход:** Package report included_artifacts.  
**Действия:** Разрешить только файлы data/artifacts внутри проверенного package root; сопоставить ID и path.  
**Выход:** ResolvedArtifactBytes.  
**Критерий:** AL-186 получает exact bytes из AL-185 payload.

### AL254-18 — Повтор AL-252 на другом узле

**Вход:** Embedded events and head.  
**Действия:** Повторно выполнить TransferEvaluationReplay и сравнить весь canonical report.  
**Выход:** TransferReplayEquivalence.  
**Критерий:** Сравнение не ограничивается одной метрикой.

### AL254-19 — Повтор AL-186 на другом узле

**Вход:** Embedded bundle and resolved artifact bytes.  
**Действия:** Восстановить исходный bundle и повторить ReproducibilityEvidenceVerifier.  
**Выход:** ReproducibilityReplayEquivalence.  
**Критерий:** Оригинальный AL-186 verdict не подменяется.

### AL254-20 — Агрегация независимой проверки

**Вход:** AL-185, AL-252, AL-186 verification results.  
**Действия:** Вернуть отдельные статусы package validity, transfer replay validity и reproduction assessment.  
**Выход:** PortableEvidenceVerification.  
**Критерий:** AL185 valid не означает AL186 reproduced.

## 6. Архитектурные инварианты

1. AL-254 is an integration/binding layer, not a second research-object package format.
2. AL-185 remains the sole BagIt 1.0 / RO-Crate 1.2 packager.
3. AL-186 remains the sole computational environment and reproduction evidence authority.
4. AL-182 remains the canonical experimental event history.
5. AL-183 remains the lifecycle projector.
6. AL-184 remains the artifact byte-integrity and lineage verifier.
7. AL-252 remains the transfer-evaluation engine.
8. AL-254 must not duplicate BagIt manifests or RO-Crate generation.
9. AL-254 must not duplicate environment manifest validation.
10. AL-254 must not duplicate execution record validation.
11. AL-254 must not duplicate replay plan validation.
12. AL-254 must not duplicate independent environment assessment.
13. AL-254 must not duplicate reproduction comparators or acceptance criteria.
14. AL-252 and AL-186 consume the same exact AL-182 events and head.
15. Canonical event list equality is required, not matching event IDs alone.
16. Source head hashes must be identical across AL-252 and AL-186 evidence.
17. AL-252 report is recomputed before binding.
18. AL-186 report is produced by ReproducibilityEvidenceVerifier.
19. AL-186 COMPLETE, INCOMPLETE and INVALID statuses remain distinct.
20. An AL-252 completed report does not imply AL-186 reproduction.
21. An AL-185 valid package does not imply scientific validity.
22. An AL-186 reproduced verdict remains limited to its declared run pair and criteria.
23. AL-186 bundle fields are preserved without lossy projection.
24. Only duplicated event history and artifact byte map are omitted from supplement body.
25. Exact artifact IDs required by AL-186 are retained in sorted order.
26. Artifact bytes are not duplicated in supplemental JSON.
27. Artifact bytes are resolved only from AL-185 included_artifacts.
28. An AL-186 artifact ID absent from AL-185 payload prevents independent package verification.
29. AL-185 supplemental payload path is restricted to data/supplemental/*.json.
30. Path traversal and symlink payloads are rejected by package safety rules.
31. Supplemental JSON is included in BagIt SHA-256 payload manifest.
32. Supplemental JSON is included in BagIt SHA-512 payload manifest.
33. Supplemental JSON is represented in RO-Crate hasPart.
34. Supplemental JSON path and SHA-256 are listed in package-report.json.
35. AL-185 standalone verifier must accept and verify supplemental payload coverage.
36. AL-254 rechecks supplement digest before reading its claims.
37. AL-254 rechecks AL-185 BagIt/RO-Crate package before loading evidence.
38. AL-254 checks package-report supplemental digest against actual file bytes.
39. AL-254 checks package source experiment ID and head against event envelope.
40. AL-254 checks artifact file paths remain under package root.
41. AL-254 checks artifact bytes using AL-186 verifier, not a new comparator.
42. AL-254 recomputes AL-252 report and compares full canonical JSON.
43. AL-254 recomputes AL-186 report and compares full canonical JSON.
44. AL-254 does not rewrite, repair or normalize a failed package.
45. Package validity, transfer replay validity and reproduction status are separate outputs.
46. Hash-chain integrity does not authenticate exporter or source actor.
47. BagIt fixity does not authenticate package author.
48. Environment manifest validity does not authenticate physical host.
49. AL-186 reproduction does not establish scientific validity.
50. AL-252 single-observation Brier loss is not calibration.
51. AL-252 single transfer gain is not population transportability.
52. Incomplete AL-186 evidence remains incomplete in the supplement.
53. Invalid AL-186 evidence is preserved as invalid and never upgraded.
54. No SQL migration or new memory store is introduced.
55. No event is appended and no existing event is rewritten.
56. No experiment or workflow is executed by binder.
57. No hypothesis, estimator profile or policy is promoted.
58. Runtime tests remain NOT_RUN until execution evidence exists.
59. GitHub Actions/CI remain disabled without explicit owner approval.

## 7. Изменённые и используемые файлы

| Файл | Назначение |
|---|---|
| `AGI_php/src/TransferEvaluationEvidenceBinder.php` | AL-254 integration/binding and offline verification |
| `AGI_php/src/ResearchObjectPackager.php` | AL-185 optional supplemental payload integration |
| `AGI_php/src/TransferEvaluationReplay.php` | Existing AL-252 replay |
| `AGI_php/src/ReproducibilityEvidenceVerifier.php` | Existing AL-186 verifier |
| `AGI_php/tests/al252_transfer_evaluation_replay.php` | 29 authored assertions incl. AL-254 binding and portable package round-trip |
| `AGI_php/tests/al185_research_object_packager.php` | 35 authored assertions incl. optional supplemental payload |
| `AGI_php/tests/run.php` | Both focused harnesses already registered |

Duplicate `ExperimentReplayPackage.php` codec was removed; AL-185 remains the only package writer.

## 8. План EXP-130

60 scenarios, all NOT_STARTED. Includes AL-185/AL-186/AL-252 integration, exact event binding, artifact closure, BagIt/RO-Crate supplemental coverage, tamper, offline verification and claim boundaries.

| ID | Сценарий | Ожидаемый результат | Статус |
| EXP130-001 | Same valid event history for AL-252 and AL-186 | Binding accepted | NOT_STARTED |
| EXP130-002 | Different event order in AL-186 bundle | Binding rejected | NOT_STARTED |
| EXP130-003 | Different AL-182 head | Binding rejected | NOT_STARTED |
| EXP130-004 | Tampered event payload | AL-182 rejects | NOT_STARTED |
| EXP130-005 | AL-252 replay fails | No supplement | NOT_STARTED |
| EXP130-006 | AL-252 outcome censored | Incomplete transfer status preserved | NOT_STARTED |
| EXP130-007 | AL-186 bundle complete and reproduced | Separate positive AL-186 status preserved | NOT_STARTED |
| EXP130-008 | AL-186 bundle incomplete | AL254_EVIDENCE_BINDING_INCOMPLETE | NOT_STARTED |
| EXP130-009 | AL-186 bundle invalid | Invalid report preserved; no reproduction claim | NOT_STARTED |
| EXP130-010 | AL-186 verifier report malformed | Binding rejected | NOT_STARTED |
| EXP130-011 | Artifact bytes map missing | Binding rejected | NOT_STARTED |
| EXP130-012 | Artifact bytes map empty list | Binding rejected | NOT_STARTED |
| EXP130-013 | Artifact IDs sorted | Deterministic supplement | NOT_STARTED |
| EXP130-014 | AL-185 package without supplemental payload | Normal legacy package still valid | NOT_STARTED |
| EXP130-015 | Supplemental payload valid JSON object | Accepted | NOT_STARTED |
| EXP130-016 | Supplement path traversal | Rejected | NOT_STARTED |
| EXP130-017 | Supplement path outside data/supplemental | Rejected | NOT_STARTED |
| EXP130-018 | Supplement non-JSON extension | Rejected | NOT_STARTED |
| EXP130-019 | Supplement non-array payload | Rejected | NOT_STARTED |
| EXP130-020 | Supplement path duplicate | Rejected | NOT_STARTED |
| EXP130-021 | Supplement file write failure | Package build fails and staging removed | NOT_STARTED |
| EXP130-022 | Supplement SHA-256 payload manifest | Included | NOT_STARTED |
| EXP130-023 | Supplement SHA-512 payload manifest | Included | NOT_STARTED |
| EXP130-024 | Supplement RO-Crate hasPart | Included | NOT_STARTED |
| EXP130-025 | Supplement package-report digest | Included | NOT_STARTED |
| EXP130-026 | Legacy AL-185 call with six arguments | Backward-compatible | NOT_STARTED |
| EXP130-027 | BagIt manifest tampered | AL-185 rejects | NOT_STARTED |
| EXP130-028 | RO-Crate hasPart omits supplement | AL-185 rejects coverage | NOT_STARTED |
| EXP130-029 | Supplement modified after packaging | AL-185 rejects payload digest | NOT_STARTED |
| EXP130-030 | Supplement metadata digest changed | AL-254 rejects package binding | NOT_STARTED |
| EXP130-031 | Missing experiment-events.json | AL-254 rejects | NOT_STARTED |
| EXP130-032 | Missing package-report.json | AL-254 rejects | NOT_STARTED |
| EXP130-033 | Package experiment ID mismatch | AL-254 rejects | NOT_STARTED |
| EXP130-034 | Package source head mismatch | AL-254 rejects | NOT_STARTED |
| EXP130-035 | Supplement digest mismatch | AL-254 rejects | NOT_STARTED |
| EXP130-036 | Unsupported supplement schema | AL-254 rejects | NOT_STARTED |
| EXP130-037 | AL-252 engine version mismatch | AL-254 rejects | NOT_STARTED |
| EXP130-038 | AL-252 report content changed | AL-254 rejects | NOT_STARTED |
| EXP130-039 | AL-186 verifier version mismatch | AL-254 rejects | NOT_STARTED |
| EXP130-040 | AL-186 report content changed | AL-254 rejects | NOT_STARTED |
| EXP130-041 | Required AL-186 artifact absent from package | AL-254 rejects | NOT_STARTED |
| EXP130-042 | Artifact path traversal | AL-254 rejects | NOT_STARTED |
| EXP130-043 | Artifact symlink | AL-185/AL-254 rejects | NOT_STARTED |
| EXP130-044 | Artifact bytes modified | AL-185 rejects or AL-186 recheck fails | NOT_STARTED |
| EXP130-045 | Artifact map exact ID set | AL-254 accepts | NOT_STARTED |
| EXP130-046 | Artifact map has missing ID | AL-254 rejects | NOT_STARTED |
| EXP130-047 | Artifact map has extra ID | AL-254 rejects closure mismatch | NOT_STARTED |
| EXP130-048 | Package verified without source database | AL254_RESEARCH_OBJECT_VERIFIED | NOT_STARTED |
| EXP130-049 | Package moved to another directory | Verification remains path-independent | NOT_STARTED |
| EXP130-050 | Package copied to another machine | Verification succeeds when runtime/schema compatible | NOT_STARTED |
| EXP130-051 | Different PHP runtime | Environment difference retained by AL-186 | NOT_STARTED |
| EXP130-052 | Different OS/hardware | EnvironmentIndependenceAssessor reports dimensions | NOT_STARTED |
| EXP130-053 | AL-185 package valid but AL-186 incomplete | Statuses remain separate | NOT_STARTED |
| EXP130-054 | AL-185 package valid but AL-252 report invalid | AL-254 rejects supplement replay | NOT_STARTED |
| EXP130-055 | AL-186 reproduction established | No scientific validity claim added | NOT_STARTED |
| EXP130-056 | No signature/trusted timestamp | No authenticity claim | NOT_STARTED |
| EXP130-057 | No SQL database | Detached verification remains possible | NOT_STARTED |
| EXP130-058 | Read-only binder | No SQL/event/memory writes | NOT_STARTED |
| EXP130-059 | Read-only package verification | No experiment execution | NOT_STARTED |
| EXP130-060 | GitHub Actions/CI policy | No CI started | NOT_STARTED |

## 9. Условия приёмки

- Existing AL-185 writer is reused.
- Existing AL-186 verifier is reused.
- AL-252 and AL-186 consume exactly the same event list/head.
- Supplemental file is covered by BagIt SHA-256/SHA-512 and RO-Crate graph.
- Package report pins supplement path and SHA-256.
- Offline verifier first validates AL-185 package, then reruns AL-252 and AL-186.
- All referenced AL-186 artifact bytes are read from AL-185 payload and reverified.
- Complete/incomplete/invalid statuses remain separate.
- No new package codec, SQL migration, memory table, event type or writer.
- No SQL writes, event appends, experiment execution or knowledge promotion.
- PHP lint, focused tests and full suite must be executed and logged before PASS.
- CI/GitHub Actions remain disabled without explicit owner approval.

## 10. Реальный статус

- AL-254 binder committed: YES.
- AL-185 optional supplemental payload support committed: YES.
- AL-252/AL-254 harness assertions: 29 authored.
- AL-185 harness assertions: 35 authored.
- Tests registered in `tests/run.php`: YES (both were already registered).
- PHP syntax/lint: NOT RUN.
- Focused tests: NOT RUN.
- Full suite: NOT RUN.
- Cross-machine execution: NOT RUN.
- SQL migrations/writes: NONE.
- GitHub Actions/CI: NOT RUN.

Следующий этап разделён: [AL-255](00AR-04_AL-AR04-255_INDEPENDENT_REPLAY_PREPARATION.md) готовит preregistered replay request без запуска workflow; затем AL-256 должен отдельно принять целевой узел и человеческое разрешение. Реальное исполнение и перенос BagIt/RO-Crate проверяются только после появления явно контролируемого executor.
