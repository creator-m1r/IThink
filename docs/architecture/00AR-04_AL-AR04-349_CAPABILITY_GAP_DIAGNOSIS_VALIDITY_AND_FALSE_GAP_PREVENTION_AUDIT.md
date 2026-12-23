# AL-AR04-349 — Capability Gap Diagnosis Validity & False-Gap Prevention Audit

**ID:** AL-AR04-349  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-348  
**Research:** 48  
**Validation:** EXP-261  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

---

## 1. Назначение

AL-349 проверяет, насколько обоснован конкретный вывод о дефиците способности, уже сформированный каноническим механизмом AL-272-27.

Он отвечает не на вопрос «каких способностей не хватает?» — это уже делает AL-272-27. Его вопрос:

**«Действительно ли имеющиеся наблюдения и корректная оценка позволяют заключить, что эта способность отсутствует или недостаточна, либо система перепутала отсутствие способности с отсутствием наблюдения, доступности, валидного измерения или подходящего контекста?»**

AL-349 — read-only audit of inference warrant. Он не переоценивает инструмент, не создаёт новый gap report и не планирует обучение. Он сверяет исходный gap claim с точным измерительным, исполнительным и доказательным контекстом.

## 2. Архитектурный пробел

В репозитории уже существуют:
- AL-272-27 — canonical competency coverage and capability gap detection;
- AL-331 — assessment instrument governance, measurement validity, evaluator reliability, coverage and comparability;
- AL-272-56 — self-model, capability evidence ladder, confidence calibration, capability-boundary detection and learning-outcome assessment;
- AL-272-28 — governed acquisition planning and verified learning path;
- AL-019 — adaptive skill acquisition and competence development;
- AL-214 — target-constrained learning trajectory planning;
- AL-243 — unified autonomous knowledge acquisition and world-model/memory evolution.

AL-349 не дублирует их функции. Он добавляет независимую проверку **логического перехода от результатов оценки к конкретному утверждению о дефиците**.

Пример: если IThink не смог завершить CAD-задачу, причиной может быть отсутствие геометрического алгоритма, недоступность CAD-инструмента, недостаток памяти, ошибка входных данных, неверная версия библиотеки, сбой оценщика или неподходящий тест. Один неуспех не доказывает конкретную причину.

## 3. Границы ответственности

| Владелец | Каноническая ответственность |
|---|---|
| AL-272-27 | goal-level competency coverage and gap detection |
| AL-331 | assessment instruments, protocols, validity, reliability, comparability |
| AL-272-56 | self-model, capability evidence ladder, confidence, capability boundary and outcome assessment |
| AL-272-28 | capability acquisition and learning-path planning |
| AL-019 | skill formation, acquisition, verification, transfer and maintenance |
| AL-214 | target-constrained learning trajectory planning |
| AL-243 | autonomous knowledge acquisition and memory/world-model evolution |
| AL-349 | read-only audit of the warrant behind a specific gap diagnosis |

AL-349 не:
- создаёт новый capability/gap registry;
- строит или изменяет assessment instruments;
- переопределяет критерии AL-331;
- повторяет goal-level coverage calculation AL-272-27;
- меняет confidence/self-model AL-272-56;
- формирует learning path вместо AL-272-28/214;
- создаёт, обучает, повышает, отзывает или модифицирует skill;
- выполняет эксперимент или runtime operation;
- выдает permission, safety clearance или execution eligibility.

## 4. Исследовательские основания и пределы переноса

Research 48 поддерживает следующие инженерные принципы:

1. Интерпретация результата оценки должна быть привязана к объявленному конструкту, задаче и цели оценки.
2. Комплексный навык необходимо анализировать по компонентам, наблюдаемым сигналам, условиям, контексту и типовым ошибкам.
3. Финальный ответ не всегда раскрывает путь выполнения; intermediate traces могут быть необходимы для локализации дефицита.
4. Предпосылки и графы prerequisite могут быть неполными или ошибочными.
5. Самоотчёт не является эквивалентом независимой демонстрации способности.
6. Task decomposition необходима, чтобы не приписывать ошибку всей компетенции на основании неудачи одной составной задачи.

Это методологические переносы из исследований обучения, оценки и когнитивных архитектур. Они не доказывают, что конкретный диагностический алгоритм AL-349 уже эффективен в IThink.

## 5. Термины и диагностические различия

- **Gap claim:** существующая каноническая запись AL-272-27 о недостающей/неподтверждённой dimension.
- **Diagnostic warrant:** достаточность доказательств и корректность вывода именно для этого gap claim.
- **Construct:** определённая владельцем способность/операция, которую предполагается измерить.
- **Observable evidence:** результат, который фактически elicited and recorded by an assessment.
- **Unobserved:** операция не была проверена или её проявление не было зафиксировано.
- **Assessment failure:** тест/runner/evaluator не выполнил валидное измерение.
- **Capability failure:** валидная проверка в допустимых условиях показала результат ниже canonical acceptance criteria.
- **Access failure:** требуемый инструмент, ресурс или разрешение недоступны; это не равнозначно отсутствию внутренней способности.
- **Context mismatch:** оценка проведена вне области применимости заявляемой способности.
- **False-gap risk:** риск ошибочно классифицировать capability as absent/insufficient из-за неполноты или невалидности оценки.
- **False-competence risk:** риск признать способность подтверждённой из-за узкой выборки, помощи, утечки ответа или невалидного критерия.

## 6. Входные owner snapshots

1. Exact AL-272-27 gap/coverage report, requirement refs and goal/context snapshot.
2. Exact capability/skill identity, version, contract, owner and applicability from AL-073/272-56.
3. AL-331 assessment instrument, protocol, item versions, evaluation receipt, run manifest, evaluator validity and comparability findings.
4. Raw outputs, execution traces, fixture, environment and source digests.
5. Assistance, tool use, delegation, retries, timeout and access/permission records.
6. AL-272-56 capability evidence ladder, calibration and prior outcome refs.
7. Canonical prerequisite and composition edges from their owners.

Each input must include owner, version, digest, scope, cutoff and completeness. Missing inputs remain UNKNOWN or BLOCKED.

## 7. Диагностическая матрица

| Состояние | Что известно | Допустимый вывод |
|---|---|---|
| WARRANTED_ABSENCE | валидная оценка, релевантный construct, достаточная coverage, failure under admissible conditions | ограниченный вывод о дефиците в проверенном scope |
| WARRANTED_PARTIAL | часть операций подтверждена, часть валидно не достигла критерия | частичный дефицит по конкретным операциям |
| INSUFFICIENT_EVIDENCE | выборка/наблюдения недостаточны | нельзя утверждать отсутствие |
| ASSESSMENT_INVALID | инструмент/запуск/оценщик невалиден | результат не характеризует способность |
| ACCESS_BLOCKED | инструмент/ресурс/permission недоступны | доступность заблокирована; способность неизвестна |
| CONTEXT_MISMATCH | оценка вне target applicability | вывод нельзя переносить на заявленный контекст |
| EVALUATOR_UNRELIABLE | scoring/evaluator не обеспечивает допустимую интерпретацию | score indeterminate |
| CONFLICTING | существенные положительные и отрицательные свидетельства конфликтуют | требуется разбор scope/conditions/alternatives |
| UNKNOWN | не хватает необходимых owner snapshots или семантики | воздержаться от вывода |

Статусы описывают обоснованность gap diagnosis, а не изменяют canonical capability status.

## 8. Formal model

Пусть:
- (G) — pinned gap claim from AL-272-27;
- (K) — canonical capability construct and scope;
- (I) — AL-331 instrument/protocol/evaluator validity package;
- (O) — actual observations and execution traces;
- (C) — tested context and conditions;
- (A) — access, assistance and resource state;
- (H) — counterevidence and alternative explanations.

AL-349 evaluates:

[
W = AuditWarrant(G,K,I,O,C,A,H)
]

Это не пересчёт coverage и не оценка самой способности. Это проверка того, имеет ли конкретный вывод достаточное основание.

Если обязательный элемент отсутствует, audit returns UNKNOWN/INCOMPLETE. Нельзя считать отсутствие свидетельства доказательством отсутствия способности.

## 9. Алгоритмы AL349.01–AL349.36

### AL349.01 — Pin canonical gap report

Resolve exact AL-272-27 report ID, revision, goal/context snapshot, requirement IDs and gap classes. Reject unversioned prose claims.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.02 — Resolve capability identity

Resolve canonical skill/capability IDs, version, owner, contract and declared scope through AL-073/272-56.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.03 — Resolve assessment receipt

Resolve AL-331 evaluation receipt, instrument/protocol/item versions, evaluator identity and run manifest.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.04 — Verify evidence lineage

Check every observation back to raw output, execution trace, fixture, source and digest; missing lineage remains unknown.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.05 — Bind diagnostic context

Compare task goal, environment, tool access, resources, permissions, time window and operating conditions against capability applicability.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.06 — Resolve construct definition

Obtain owner-defined capability construct and its operation/skill decomposition; do not infer construct from task wording.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.07 — Check construct-to-task mapping

Verify AL-331 mapping between assessed items and capability operations; identify uncovered constructs.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.08 — Check operation observability

For each required operation determine whether the assessment actually elicited an observable signal.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.09 — Resolve execution path

Consume execution traces to identify actual steps, tool use, delegation, retries and alternative valid paths.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.10 — Separate compound-task outcome

Do not localize compound task failure to a primitive capability without operation-level evidence.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.11 — Check prerequisites provenance

Verify prerequisite edges have canonical owner and version; unknown prerequisite relations cannot explain failure.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.12 — Check access and availability

Distinguish inability from unavailable tool, missing permission, inaccessible data, resource exhaustion or disabled runtime.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.13 — Check assessment run state

Differentiate NOT_RUN, PARTIAL, TIMEOUT, RUNNER_FAILURE, INVALID_RUN, INCONCLUSIVE and valid completed run.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.14 — Check evaluator validity

Consume AL-331 evaluator calibration, rubric version, adjudication and evaluator mismatch findings.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.15 — Check scoring contract

Verify scoring rules, acceptable alternatives, abstention, missing data and post-hoc scoring changes.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.16 — Check sample sufficiency

Consume AL-331 sample size, item coverage, uncertainty and power/precision status; no new statistical instrument design.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.17 — Check context coverage

Compare tested domain, modality, language, difficulty, distribution, environment and temporal regime with intended claim scope.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.18 — Check evidence freshness

Check instrument, skill, implementation, dependency, context and evaluator versions against evidence timestamps and validity policy.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.19 — Check contamination and assistance

Resolve prior exposure, answer leakage, external assistance, tools and delegation that may invalidate independence.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.20 — Check self-report separation

Keep declarations, generated explanations and self-confidence separate from externally observed performance evidence.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.21 — Check negative evidence scope

Limit negative conclusion to the tested tasks, conditions, versions and observable operations.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.22 — Check positive evidence scope

Do not infer full capability from one successful output where alternate paths, hidden assistance or narrow coverage exist.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.23 — Check repeated outcome independence

Distinguish repeated identical fixtures or correlated trials from independent evidence; preserve shared provenance.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.24 — Check counterexamples and contradictory evidence

Reconcile prior successful and failed outcomes without deleting either; retain scope and context differences.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.25 — Check alternative explanations

Enumerate input, source, algorithm, implementation, dependency, evaluator, environment, resource, permission and unknown explanations.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.26 — Check failure localization

Localize only to the narrowest operation supported by trace and independent evidence; otherwise retain unlocalized gap.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.27 — Check proficiency threshold

Consume canonical owner-defined proficiency criteria; do not invent universal thresholds or combine unrelated scores.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.28 — Check transfer claims

A result in one domain/environment does not prove general transfer; consume AL-272-56/019 transfer evidence.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.29 — Check measurement comparability

Consume AL-331 comparability and invariance results before comparing different instrument versions or time periods.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.30 — Classify diagnostic warrant

Assign WARRANTED_ABSENCE, WARRANTED_PARTIAL, INSUFFICIENT_EVIDENCE, ASSESSMENT_INVALID, ACCESS_BLOCKED, CONTEXT_MISMATCH, EVALUATOR_UNRELIABLE, CONFLICTING or UNKNOWN.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.31 — Check false-gap risk

Identify whether missing observations, failed probes or narrow construct coverage could have been mislabeled as capability absence.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.32 — Check false-competence risk

Identify whether self-report, assistance, leaked items, alternative paths or narrow samples could have produced unsupported positive capability claims.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.33 — Build evidence-to-inference matrix

Map each conclusion to requirement, construct, task, observation, scoring, limitations, counterevidence and source owner.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.34 — Prepare owner-bound audit receipt

Emit read-only findings for AL-272-27 and AL-272-56; instrument findings route to AL-331.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.35 — Verify no canonical mutation

Compare before/after hashes for gap records, capability records, instruments, learning plans and runtime permissions.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

### AL349.36 — Produce deterministic bounded verdict

Reproduce verdict from pinned evidence and policy; unresolved alternatives force abstention, not guessed root cause.

**Выход:** read-only diagnostic-warrant finding with exact references, scope, limitations, uncertainty and owner attribution.

## 10. Инварианты INV349-01–INV349-44

- **INV349-01:** AL-349 consumes a pinned AL-272-27 gap report; it does not create or redefine canonical gaps.
- **INV349-02:** AL-272-27 remains the owner of goal-level coverage and capability gap detection.
- **INV349-03:** AL-331 remains the owner of instruments, protocols, validity arguments, evaluator reliability and measurement comparability.
- **INV349-04:** AL-272-56 remains the owner of self-model, capability evidence ladder, confidence calibration and learning-outcome assessment.
- **INV349-05:** AL-272-28 remains the owner of acquisition-path planning.
- **INV349-06:** AL-019 remains the owner of adaptive skill acquisition, formation, verification, transfer and maintenance.
- **INV349-07:** AL-214 remains the owner of target-constrained learning trajectory planning.
- **INV349-08:** AL-349 is a read-only audit of the inference warrant behind an existing gap classification.
- **INV349-09:** No second capability registry, assessment instrument registry, gap detector or learning planner is created.
- **INV349-10:** Every input report, assessment receipt, skill version and policy is exact and version-pinned.
- **INV349-11:** Missing evidence is not evidence of capability absence.
- **INV349-12:** An unobserved operation is not a failed operation.
- **INV349-13:** NOT_RUN is never PASS or FAIL evidence for the capability itself.
- **INV349-14:** Runner failure is distinct from assessed-system failure.
- **INV349-15:** Evaluator failure is distinct from assessed-system failure.
- **INV349-16:** Context mismatch is not capability absence.
- **INV349-17:** Access or authorization failure is not capability absence.
- **INV349-18:** Resource exhaustion is not automatically capability absence.
- **INV349-19:** Compound-task failure does not localize a primitive skill failure without operation-level evidence.
- **INV349-20:** Prerequisite edges require canonical provenance and version.
- **INV349-21:** Alternative valid execution paths must not be scored as errors solely for differing from one reference trace.
- **INV349-22:** Self-report and generated explanation are not independent performance evidence.
- **INV349-23:** Successful output does not establish unobserved sub-operations.
- **INV349-24:** Negative evidence is limited to tested construct, task, conditions and versions.
- **INV349-25:** Positive evidence is limited to tested construct, task, conditions and versions.
- **INV349-26:** Repeated correlated trials are not represented as independent evidence.
- **INV349-27:** Contradictory outcomes remain preserved with scope and provenance.
- **INV349-28:** Scoring criteria cannot be changed post hoc without invalidating the affected inference.
- **INV349-29:** Insufficient sample/coverage remains inconclusive, not absent.
- **INV349-30:** Stale or non-comparable instruments cannot support unqualified longitudinal claims.
- **INV349-31:** Proficiency thresholds are consumed from canonical owners, never invented by AL-349.
- **INV349-32:** Transfer claims require explicit transfer evidence and declared target context.
- **INV349-33:** Root cause is not assigned when alternative explanations remain unresolved.
- **INV349-34:** Diagnostic status is not converted into skill promotion or revocation.
- **INV349-35:** AL-349 does not initiate training, acquisition, experiments or runtime actions.
- **INV349-36:** AL-349 does not grant permissions or alter safety controls.
- **INV349-37:** Every conclusion maps to exact evidence, scoring and scope limitations.
- **INV349-38:** False-gap risk and false-competence risk are separately assessed.
- **INV349-39:** Unknown and conflicting evidence remain explicit and are never silently coerced.
- **INV349-40:** Missing owner verdict or schema prevents definitive warrant classification.
- **INV349-41:** Audit budget exhaustion returns PARTIAL/UNKNOWN with unresolved frontier.
- **INV349-42:** Canonical gap, skill, instrument, learning-plan and runtime records remain immutable.
- **INV349-43:** Identical pinned inputs and policies produce deterministic audit verdicts.
- **INV349-44:** Audit receipt distinguishes diagnosis warrant from canonical capability status.
- **INV349-45:** Only canonical owners may accept findings and change capability/gap lifecycle.

## 11. Временные read-only projections

### 1. `GapClaimBaselineProjection`

exact AL-272-27 report, requirement IDs, gap classes, goal/context snapshot and evaluator version. Временная проекция; не canonical store.

### 2. `CapabilityConstructProjection`

canonical capability/skill ID, version, owner, construct, operations, proficiency criteria and applicability envelope. Временная проекция; не canonical store.

### 3. `AssessmentReceiptProjection`

AL-331 instrument/protocol/item versions, run state, manifest, evaluator and validity/comparability verdicts. Временная проекция; не canonical store.

### 4. `EvidenceLineageProjection`

raw observations, execution traces, fixture/environment versions, assistance/delegation, digests and provenance. Временная проекция; не canonical store.

### 5. `ConstructCoverageProjection`

construct-to-task/item/operation mapping, observable signals, uncovered constructs and context slices. Временная проекция; не canonical store.

### 6. `RunAndAccessValidityProjection`

NOT_RUN/partial/timeout/runner failure, tool access, permission, resource and environment status. Временная проекция; не canonical store.

### 7. `OutcomeAndCounterevidenceProjection`

positive/negative/contradictory outcomes, repeats, dependence, scope and temporal validity. Временная проекция; не canonical store.

### 8. `AlternativeExplanationProjection`

input/source/algorithm/implementation/dependency/evaluator/environment/resource/permission/unknown hypotheses. Временная проекция; не canonical store.

### 9. `InferenceWarrantProjection`

claim-to-evidence matrix, diagnostic status, limitations, false-gap and false-competence risks. Временная проекция; не canonical store.

### 10. `GapDiagnosisValidityAudit`

read-only bounded verdict, owner routing, unresolved issues, snapshot digest and non-mutation receipt. Временная проекция; не canonical store.

## 12. Audit lifecycle

`REQUESTED → GAP_REPORT_PINNING → CAPABILITY_CONSTRUCT_RESOLUTION → ASSESSMENT_RECEIPT_RESOLUTION → EVIDENCE_LINEAGE_CHECK → CONTEXT_AND_ACCESS_CHECK → CONSTRUCT_COVERAGE_CHECK → EXECUTION_TRACE_RECONCILIATION → EVALUATOR_AND_SCORING_VALIDITY_CHECK → COUNTEREVIDENCE_REVIEW → ALTERNATIVE_EXPLANATION_REVIEW → DIAGNOSTIC_WARRANT_CLASSIFICATION → OWNER_RECEIPT_READY`.

## 13. Output contract

Read-only diagnostic warrant receipt contains:
- source AL-272-27 gap report and exact requirement IDs;
- capability/skill identity, version and owner;
- construct-to-task mapping and uncovered operations;
- instrument/protocol/evaluator version and AL-331 verdicts;
- actual run state and raw evidence lineage;
- context, access, resource, assistance and delegation state;
- positive, negative, contradictory and unobserved outcomes;
- alternative explanations and unresolved causal attribution;
- false-gap and false-competence risk findings;
- bounded diagnostic status and scope;
- canonical owner refs and snapshot digest;
- non-mutation proof.

The receipt does not change the gap record or capability status. Canonical owners decide whether to revise their records.

## 14. Acceptance criteria

- Every verdict is bound to an exact AL-272-27 gap report.
- Construct and capability identity are canonical and version-pinned.
- Instrument and evaluator validity are consumed from AL-331.
- Self-model and capability evidence are consumed from AL-272-56.
- Missing observations are never treated as failed performance.
- NOT_RUN, timeout and runner failure remain distinct from capability failure.
- Compound task failure is not localized without operation-level evidence.
- Alternative valid paths and assistance are represented explicitly.
- Negative and positive evidence are limited to tested scope.
- Contradictory results remain visible.
- No universal proficiency threshold is invented.
- Unknown or conflicting alternatives force abstention.
- No canonical gap/capability/instrument/learning/runtime record is modified.
- Identical pinned inputs and policies yield deterministic audit receipts.

## 15. EXP-261 — 84 сценария

Полный набор T261-001–T261-084 находится в `docs/experiments/261_AL349_CAPABILITY_GAP_DIAGNOSIS_VALIDITY_VALIDATION_PLAN.md`.

## 16. Уровни зрелости

**L1 — текущий:** Research 48, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections, EXP-261 84 scenarios.

**L2 — до реализации:**
1. Owner review AL-272-27, AL-331, AL-272-56, AL-272-28 and AL-019.
2. Inspect real schemas for gap reports, assessment receipts, execution traces and capability evidence.
3. Agree canonical mapping from construct → task/item → observed operation.
4. Create fixtures for NOT_RUN, evaluator failure, context mismatch, assistance, compound-task failure, contradictory outcomes and false-gap cases.
5. Implement read-only adapters only after schemas and owner contracts are approved.
6. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:**
- false-gap and false-competence case discrimination;
- operation-level localization;
- evaluator/run failure separation;
- scope-bounded positive/negative conclusions;
- counterevidence preservation;
- no unauthorized state mutation;
- deterministic replay and abstention on unknown inputs.

**L4:** expand only after domain-specific evidence. No safety certification, runtime admission or proof of general intelligence is implied.

## 17. Open questions

1. What canonical API exposes AL-272-27 report IDs and requirement-to-gap mappings?
2. Which AL-331 receipt fields bind item-level outputs to construct operations?
3. Which trace format captures alternative valid paths and assistance/delegation?
4. Which owner defines proficiency thresholds for each capability family?
5. How is access failure represented separately from skill failure in current runtime contracts?
6. Which canonical owner accepts the diagnostic warrant receipt?
7. How are conflicting evidence and independent replication represented in the current evidence schema?

## 18. Итоговый архитектурный контракт

AL-349 отвечает на вопрос:

**«Имеет ли IThink право заключить, что конкретной способности не хватает, исходя из того, что действительно было проверено и наблюдалось?»**

Право здесь — эпистемическое основание для диагностического вывода, а не разрешение на действие.

**Главный принцип:** неспособность выполнить задачу, невозможность проверить способность и отсутствие свидетельства о способности — три разных состояния. Единый цифровой мозг обязан различать их прежде, чем планировать собственное развитие.
