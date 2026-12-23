# AL-AR04-255 — Подготовка независимого воспроизведения

**Версия:** 1.0.0  
**Дата:** 2026-12-22  
**Статус:** preparation gate authored; runtime tests NOT RUN.

## 1. Назначение

AL-255 реализует pre-execution preparation gate для независимого повторения вычислительного эксперимента. Он проверяет исходную запись, исходную среду, неизменяемый workflow, sealed AL-186 ReplayPlan, AL-182 chronology и точные байты исходных входов, выходов и журналов. На выходе формирует детерминированный переносимый replay request.

AL-255 **не исполняет** workflow. Он не запускает argv/shell, не устанавливает зависимости, не подключается к сети, не создаёт execution record для будущего запуска и не утверждает, что replay состоялся.

## 2. Архитектурное разделение

| Компонент | Ответственность |
|---|---|
| AL-182 | История событий, chronology source, head/hash verification |
| AL-184 | Артефакты и declared lineage |
| AL-185 | Переносимый BagIt/RO-Crate пакет |
| AL-186 | EnvironmentManifest, WorkflowDefinition, ExecutionRecord, ReplayPlan и reproduction evidence validators |
| AL-252 | Детерминированное воспроизведение оценки transfer |
| AL-254 | Связывание AL-252/AL-186 evidence с AL-185 package |
| **AL-255** | Проверка готовности и создание sealed replay request до исполнения |

Не создаются новые event types, SQL tables, package formats, comparison engines или reproduction verdicts.

## 3. Реализованный компонент

Файл: `AGI_php/src/IndependentReplayPreparation.php`.

### 3.1. Входной bundle

- `original_record` — валидная запись ORIGINAL/SUCCEEDED;
- `original_manifest` — исходная вычислительная среда;
- `workflow` — неизменяемое описание команд/шагов как данные;
- `replay_plan` — sealed AL-186 ReplayPlan;
- `al182_events`, `al182_head_hash` — точная цепочка до регистрации плана включительно;
- `artifact_bytes` — map полного исходного artifact closure: inputs, original outputs и log artifacts.

### 3.2. Preparation gate

1. Проверяет экспортированную AL-182 историю.
2. Вызывает существующие AL-186 validators для record, manifest, workflow и plan.
3. Сверяет experiment/run/workflow/manifest digests.
4. Проверяет start/terminal event refs исходного запуска.
5. Находит ACTION_RECORDED с `evidence_kind=REPLAY_PLAN_SEALED`, exact plan ID и digest.
6. Проверяет chronology: исходный run → sealed plan → plan registration.
7. Отклоняет заявку, если replay уже стартовал после регистрации плана.
8. Сверяет network policy workflow с ReplayPlan: DISABLED↔DENY или ALLOWLIST↔ALLOWLIST; для ALLOWLIST требует непустой allowlist.
9. Требует approval_required=true, side_effects_allowed=false, пустой workflow side_effects и step timeout не выше глобального plan timeout.
10. Проверяет полное множество исходных artifact IDs: inputs, original outputs и log artifacts; пересчитывает SHA-256/byte length каждого байтового объекта.
11. Сверяет required input subset с original record и sealed plan, а также проверяет объявление входов в workflow.
12. Включает полные original ExecutionRecord, EnvironmentManifest, WorkflowDefinition, ReplayPlan и artifact descriptors в request; bytes остаются в AL-185 payload.
13. Формирует canonical JSON request и его SHA-256.

### 3.3. Request verification

`verifyRequest()` не доверяет полям готового request. Он проверяет его digest, заново строит request из исходного bundle и сравнивает полный canonical JSON.

## 4. Границы и безопасность

- `argv` и shell declarations остаются данными; никакого process execution.
- Нет PATH resolution, package installation, network access, database writes или event append.
- Нет implicit authorization: `execution_authorized=false`.
- Human approval remains required.
- Unknown target environment не превращается в independent host.
- Подготовленный request не доказывает исполнение, replay attempt, reproduction, scientific validity или authenticity.
- Request digest доказывает только согласованность содержимого с предъявленным digest.

## 5. Формат результата

`AL255_REPLAY_REQUEST_READY` содержит:
- deterministic request ID;
- AL-182 source head and event count;
- original run ID/record digest;
- original environment ID/manifest digest;
- complete immutable WorkflowDefinition and digest;
- sealed ReplayPlan;
- complete original-run artifact closure (inputs, outputs, logs) with SHA-256/byte length; required inputs separately bound to ReplayPlan;
- execution constraints;
- target environment requirements;
- mandatory human approval flag;
- explicit false claims for execution/authorization/replay.

Artifact bytes остаются в AL-185 payload, не дублируются в request JSON. Request содержит полные исходные record/manifest/workflow/plan и descriptors всего исходного artifact closure.

## 6. Алгоритмы AL-255

### AL255-01 — Проверка состава заявки

**Вход:** Replay preparation bundle.  
**Действия:** Потребовать исходную запись, манифест, workflow, ReplayPlan, историю AL-182, head и map байтов полного source artifact closure.  
**Выход:** PreparedInput.  
**Ограничение:** Неполная заявка не запускает дальнейшую проверку.

### AL255-02 — Проверка цепочки

**Вход:** Events and head.  
**Действия:** Вызвать ExperimentEventLedger::verifyExportedHistory с experiment ID исходного запуска.  
**Выход:** VerifiedHistory.  
**Ограничение:** Head из пакета не принимается без проверки.

### AL255-03 — Валидация исходного запуска

**Вход:** Original ExecutionRecord.  
**Действия:** Вызвать ExecutionRecordValidator; допустить только ORIGINAL + SUCCEEDED + parent=null.  
**Выход:** ValidatedOriginalRun.  
**Ограничение:** FAILED/PARTIAL/ABORTED не становятся исходной базой воспроизведения.

### AL255-04 — Валидация исходной среды

**Вход:** Original EnvironmentManifest.  
**Действия:** Вызвать EnvironmentManifestValidator и сохранить неизвестные поля как unknown.  
**Выход:** ValidatedOriginalEnvironment.  
**Ограничение:** Валидность схемы не доказывает физическую подлинность среды.

### AL255-05 — Валидация workflow

**Вход:** Frozen WorkflowDefinition.  
**Действия:** Вызвать WorkflowDefinitionValidator без запуска argv или shell.  
**Выход:** ValidatedWorkflow.  
**Ограничение:** Workflow рассматривается как данные.

### AL255-06 — Валидация плана

**Вход:** Sealed AL-186 ReplayPlan.  
**Действия:** Вызвать ReplayPlanValidator и проверить plan digest.  
**Выход:** ValidatedReplayPlan.  
**Ограничение:** План должен иметь статус SEALED.

### AL255-07 — Сверка experiment/run

**Вход:** Record, history, plan.  
**Действия:** Сверить experiment ID, original run ID, record digest и parent semantics.  
**Выход:** RunBinding.  
**Ограничение:** Несовпадение блокирует подготовку.

### AL255-08 — Сверка workflow

**Вход:** Workflow and three digests.  
**Действия:** Пересчитать canonical workflow digest и сравнить с record и plan.  
**Выход:** WorkflowBinding.  
**Ограничение:** Равенство ID без digest недостаточно.

### AL255-09 — Сверка environment

**Вход:** Original manifest and record.  
**Действия:** Пересчитать canonical manifest digest и сверить environment ID.  
**Выход:** EnvironmentBinding.  
**Ограничение:** Манифест исходного запуска не подменяется текущей средой.

### AL255-10 — Проверка исходной хронологии

**Вход:** Original event refs.  
**Действия:** Разрешить start/terminal events, проверить run ID, hashes и последовательность.  
**Выход:** OriginalChronology.  
**Ограничение:** Нельзя использовать только временные поля записи.

### AL255-11 — Проверка регистрации ReplayPlan

**Вход:** Plan event refs.  
**Действия:** Найти ACTION_RECORDED с evidence_kind=REPLAY_PLAN_SEALED и точными plan ID/digest.  
**Выход:** PlanRegistration.  
**Ограничение:** Одной отметки status=SEALED недостаточно.

### AL255-12 — Проверка порядка планирования

**Вход:** Original terminal and plan event.  
**Действия:** Убедиться, что план создан после original completion и зарегистрирован после original event.  
**Выход:** PreregisteredPlan.  
**Ограничение:** Позднее редактирование не маскируется новым digest.

### AL255-13 — Проверка отсутствия старта

**Вход:** Events after plan registration.  
**Действия:** Отклонить заявку, если в данной вертикали уже зарегистрирован RUN_STARTED после регистрации плана.  
**Выход:** NotYetStarted.  
**Ограничение:** Нельзя выдавать позднюю заявку за preregistration.

### AL255-14 — Проверка политики сети

**Вход:** Workflow network policy.  
**Действия:** Требовать точное соответствие DISABLED↔DENY или ALLOWLIST↔ALLOWLIST; allowlist должен быть непустым.  
**Выход:** NetworkBoundary.  
**Ограничение:** Подготовка не подключается к сети.

### AL255-15 — Проверка side effects

**Вход:** ReplayPlan execution constraints.  
**Действия:** Требовать side_effects_allowed=false, пустой список workflow side_effects и step timeout не выше ReplayPlan timeout.  
**Выход:** SideEffectBoundary.  
**Ограничение:** Разрешение побочных эффектов не предполагается.

### AL255-16 — Проверка approval gate

**Вход:** Workflow safety policy.  
**Действия:** Требовать safety.approval_required=true и сохранять execution_authorized=false.  
**Выход:** HumanApprovalRequired.  
**Ограничение:** Подготовка не является разрешением на запуск.

### AL255-17 — Проверка closure входов

**Вход:** Plan, original record, workflow.  
**Действия:** Сверить ID обязательных входов с original record и workflow inputs.  
**Выход:** InputClosure.  
**Ограничение:** Необъявленные входы не передаются молча.

### AL255-18 — Проверка байтов входов

**Вход:** Exact input byte map.  
**Действия:** Пересчитать SHA-256 и byte length всех исходных inputs/outputs/logs; required inputs дополнительно сверить с plan.  
**Выход:** VerifiedInputBytes.  
**Ограничение:** Хеш из декларации не заменяет проверку байтов.

### AL255-19 — Формирование запроса

**Вход:** Verified source objects.  
**Действия:** Сформировать детерминированный request с точными refs, workflow, plan, input descriptors и constraints.  
**Выход:** ReplayRequest.  
**Ограничение:** В JSON-запросе нет копии artifact bytes.

### AL255-20 — Независимая проверка запроса

**Вход:** Request and source bundle.  
**Действия:** Пересчитать request digest, заново построить заявку из исходных доказательств и сравнить полный canonical JSON.  
**Выход:** VerifiedReplayRequest.  
**Ограничение:** Ни одно поле предъявленного запроса не является самоудостоверяющимся.

## 7. Архитектурные инварианты

1. AL-255 is a preparation gate, not a workflow executor.
2. AL-255 never invokes process, shell, interpreter or external command.
3. AL-255 never resolves executable names through PATH.
4. AL-255 never installs dependencies or downloads packages.
5. AL-255 never accesses the network.
6. AL-255 never writes SQL or appends AL-182 events.
7. AL-255 never modifies the original run, manifest, workflow or plan.
8. AL-255 never modifies artifact bytes.
9. AL-255 never promotes a hypothesis, estimator profile or knowledge record.
10. AL-182 remains the only source event-chain verifier.
11. AL-186 ExecutionRecordValidator remains the only execution-record schema validator.
12. AL-186 EnvironmentManifestValidator remains the only environment-manifest schema validator.
13. AL-186 WorkflowDefinitionValidator remains the only workflow schema validator.
14. AL-186 ReplayPlanValidator remains the only replay-plan schema validator.
15. AL-255 must not duplicate AL-186 comparison or acceptance-criteria logic.
16. Only ORIGINAL and SUCCEEDED source runs are eligible in this vertical slice.
17. Original run parent_run_id must be null.
18. Original record experiment ID must match AL-182 experiment ID.
19. Original record digest must match ReplayPlan target_original_record_sha256.
20. ReplayPlan target_original_run_id must match original record run_id.
21. Workflow ID and revision must match original record and ReplayPlan.
22. Workflow canonical digest must match original record and ReplayPlan.
23. Original environment ID must match original manifest.
24. Original manifest canonical digest must match original record.
25. Original run start and terminal events must resolve by ID and event hash.
26. Original run event refs must identify the same run ID.
27. Original record head must match its terminal event reference.
28. ReplayPlan must be SEALED and pass its own digest validator.
29. ReplayPlan event refs must resolve in the exact AL-182 history.
30. A matching ACTION_RECORDED event with REPLAY_PLAN_SEALED evidence kind is mandatory.
31. Plan registration event must bind exact plan ID and plan digest.
32. Plan registration sequence must follow original terminal event sequence.
33. Plan created_at must not precede original run completion.
34. Plan registration timestamp must not precede plan created_at.
35. No RUN_STARTED may occur after plan registration in this single-replay preparation slice.
36. An already-started replay cannot be re-labelled as preregistered.
37. Workflow network policy must match ReplayPlan: DISABLED↔DENY or ALLOWLIST↔ALLOWLIST; unrestricted modes are rejected.
38. ALLOWLIST network mode requires a non-empty allowlist.
39. Workflow safety.approval_required must be true.
40. ReplayPlan side_effects_allowed=false; workflow side_effects is empty; every step timeout is within the global plan limit.
41. Required input IDs must be unique.
42. Every required input must exist in original record inputs.
43. Every required input must be declared in WorkflowDefinition inputs.
44. Every required input must have exact bytes supplied to preparation.
45. SHA-256/byte length of every original input, output and log artifact is recalculated from bytes, not trusted from metadata.
46. Input byte length is recalculated from bytes.
47. Input digest and length must match both original record and sealed ReplayPlan.
48. Supplied artifact byte map must equal the exact original-run closure (inputs + outputs + logs).
49. Unplanned extra bytes are rejected rather than silently carried forward.
50. Replay request contains complete original record, original environment manifest, complete workflow, sealed plan and source artifact descriptors; artifact bytes are not duplicated in request JSON.
51. Replay request includes exact source head, event count and original record digest.
52. Replay request includes exact workflow and sealed ReplayPlan.
53. Replay request includes execution constraints and target environment requirements.
54. Replay request ID is deterministic from immutable plan and original record digests.
55. Replay request digest excludes its own digest field.
56. Request verification rebuilds from source evidence and compares full canonical JSON.
57. Request digest alone is not treated as source authenticity.
58. Prepared request does not prove target host independence.
59. Prepared request does not prove that replay was attempted.
60. Prepared request does not prove workflow execution.
61. Prepared request does not prove reproduction or scientific validity.
62. Human approval remains required after preparation.
63. AL-255 output is safe to include as an AL-185 supplemental JSON payload.
64. AL-185 remains the only BagIt/RO-Crate package writer.
65. AL-186 remains the only reproduction verdict authority.
66. All preparation failures preserve explicit status and diagnostics.
67. Runtime tests remain NOT_RUN until actually executed.
68. GitHub Actions/CI remain disabled without explicit owner approval.

## 8. Файлы

| Файл | Изменение |
|---|---|
| `AGI_php/src/IndependentReplayPreparation.php` | New AL-255 preparation gate |
| `AGI_php/tests/al186_reproducibility_evidence.php` | 44 assertion calls, including 8 AL-255 checks |
| `AGI_php/tests/run.php` | Existing runner already includes AL-186 harness |
| `AGI_php/README.md` | AL-255 component and preparation contract |
| `docs/human-thought-algorithms/186_COMPUTATIONAL_ENVIRONMENT_CAPTURE_AND_INDEPENDENT_REPRODUCTION.md` | AL-255 integration boundary |
| `docs/architecture/00AR-04_AL-AR04-255_INDEPENDENT_REPLAY_PREPARATION.md` | This specification |
| `docs/experiments/131_AL255_INDEPENDENT_REPLAY_PREPARATION_VALIDATION_PLAN.md` | 60 validation scenarios |

## 9. EXP-131

61 scenarios, all NOT_STARTED. Includes valid preparation, malformed inputs, chronology, plan sealing, source digests, network/side-effect/approval boundaries, exact source artifact closure, request determinism and tamper/rebinding.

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

## 10. Условия приёмки

- Existing AL-182 and AL-186 validators are reused.
- No arbitrary workflow execution occurs.
- Exact plan registration is present in the event history.
- Plan chronology is after original completion and before replay start.
- All required input bytes match both original record and sealed plan.
- Request digest and full canonical rebind are deterministic.
- No authorization, replay attempt or reproduction claim is emitted.
- PHP lint and AL-186 focused harness are executed and logged before PASS.
- Cross-machine execution is a later stage, not part of this preparation slice.
- GitHub Actions/CI remain disabled without explicit owner approval.

## 11. Реальный статус

- PHP class committed: YES.
- AL-255 checks authored: 8.
- AL-186/AL-255 harness assertion calls: 44 total.
- Existing runner includes AL-186 harness: YES.
- PHP lint: NOT RUN.
- AL-186 harness: NOT RUN.
- Full suite: NOT RUN.
- Cross-machine replay: NOT RUN.
- SQL migrations/writes: NONE.
- GitHub Actions/CI: NOT RUN.

Следующий этап — AL-256: отдельная admission/authorization gate для целевого вычислительного узла, capture его EnvironmentManifest, сверка environment requirements и human approval. Реальное исполнение workflow останется отдельным явно разрешаемым механизмом с sandbox policy.
