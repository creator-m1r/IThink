# AL-AR04-336 — Evidence-Bound Decision Explanation Fidelity & Post-hoc Rationalization Audit

**ID:** AL-AR04-336  
**Статус:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Уровень:** L1 — architecture specification  
**Research:** 35  
**Validation plan:** EXP-248  
**Base dependency:** AL-AR04-335  
**Domain:** read-only cross-owner audit of whether a retrospective explanation faithfully represents the contemporaneous decision record and the limits of available evidence.

---

## 1. Назначение

AL-336 проверяет особый риск единого цифрового разума: после принятия решения система может сформировать убедительное объяснение, которое звучит как точное описание первоначального мышления, хотя часть причин была придумана, добавлена задним числом, переинтерпретирована или не подтверждается исходной историей.

AL-336 отвечает на вопрос:

> Насколько конкретное объяснение прошлого решения подтверждается именно теми записями, версиями контекста, доказательными связями и альтернативами, которые существовали в момент решения, и какие части объяснения остаются реконструкцией, новым анализом или неизвестностью?

Это не общий движок принятия решений и не новый механизм cognitive trace. Это read-only audit fidelity для explanation artifact, сформированного на основе уже существующих owner records.

### 1.1. Главная опасность

Нужно строго различать:
- что было доступно системе;
- что система действительно получила/прочитала;
- что было учтено в вычислении;
- что повлияло на оценку или выбор;
- что поддерживало итоговое утверждение;
- что было признано decisive;
- что было рассмотрено как альтернатива;
- что появилось только после решения;
- что позднее аналитик считает правдоподобным;
- что остаётся неизвестным.

Эти отношения не взаимозаменяемы. Наличие источника в памяти не доказывает, что он был прочитан; чтение не доказывает влияние; влияние не доказывает истинность; поддержка вывода не доказывает, что вывод был причинно обусловлен только этим свидетельством.

### 1.2. Основной результат

AL-336 выдаёт dimension-level fidelity audit:
- подтверждённые исторические утверждения;
- поддержанные, но не подтверждённые как фактически повлиявшие;
- неподтверждённые причинные атрибуции;
- ретроспективные дополнения;
- неразрешимые пробелы;
- новые counterfactual branches;
- ограничения наблюдаемости;
- потребность в owner clarification или human review.

Никакая единая цифра не заменяет эти различия.

## 2. Архитектурная граница и защита от дублирования

### 2.1. Canonical owners

| Owner | Каноническая ответственность | Использование в AL-336 |
|---|---|---|
| AL-130 | CognitiveTrace, TraceEvent, DecisionRecord, EvidenceLink, trace completeness, forensic reconstruction, trace-based explanation, decision evolution and replay | Основной источник contemporaneous decision/trace records; AL-336 не создаёт их и не выполняет replay |
| AL-149 | Event identity, temporal axes, partial order and temporal continuity | Использует event identity/time/ordering refs; не меняет temporal model |
| AL-238 | Reconstruction of events and causal-temporal chains from incomplete evidence | Использует уже сформированные reconstruction hypotheses and uncertainty; не реконструирует события повторно |
| AL-050 | Provenance and evidence lifecycle | Использует source lineage and evidence status; не ведёт provenance |
| AL-074 | Canonical memory persistence, event/episode persistence, snapshots and transactions | Читает exact immutable refs; не создаёт записи или snapshot |
| AL-335 | Cross-domain version compatibility and consumer eligibility | Проверяет совместимость версий входного decision context; AL-336 не повторяет этот audit |
| AL-261 | Independent scientific claim assessment | Использует scientific claim assessments as evidence about claim quality; не пересчитывает scientific validity |
| AL-272-38 and causal owners | Causal reasoning, interventions, identification and counterfactual inference | Использует типизированные causal/counterfactual results; не делает causal inference |
| AL-327 | Causal world model, mechanisms and counterfactual governance | Использует approved model/hypothesis/counterfactual refs; не создаёт альтернативные causal models |
| AL-274 | Grounded live response, ClaimVerificationSet, SupportGraph, ResponseTrace and claim-to-text binding | Может предоставить explanation/response candidate; AL-336 не генерирует разговорный ответ и не подменяет claim verification |
| AL-331 | Assessment instruments, protocols, manifests and evaluation receipts | Использует exact assessment refs; не переоценивает instrument or receipt |
| AL-333 | Event assertion semantics and temporal/causal claim conformance | Использует typed assertion classifications; не создаёт event ontology |
| AL-334 | Transition contract completeness and invariant dependency audit | Использует owner-authored transition evidence where relevant; не проверяет transitions again |
| AL-073 | CognitiveTask and shared WorkingState | Предоставляет task and WorkingState context refs; не владеет decision explanation |
| AL-104 / AL-257 and relevant approval owners | Human approval, consent and approval records | Использует exact approval/authority refs; не выдаёт approval |

### 2.2. AL-336 owns

1. A read-only audit contract for retrospective decision explanations.
2. Mapping each explanation claim to exact contemporaneous DecisionRecord/TraceEvent/EvidenceLink refs.
3. Distinguishing availability, retrieval, observation, consideration, computational influence, evidential support, decisive role and approval.
4. Checking temporal eligibility of each explanation premise.
5. Detecting post-decision knowledge leakage into a narrative of the original decision.
6. Comparing stated alternatives with alternatives recorded at decision time.
7. Separating historically recorded alternatives from newly generated analytical alternatives.
8. Checking whether causal language exceeds the evidence relation actually recorded.
9. Separating model-influence evidence from real-world causal truth.
10. Auditing counterfactuals for branch identity, assumptions, domain plausibility and provenance refs.
11. Preserving unknowns, trace gaps and observability limitations.
12. Producing a deterministic, read-only explanation fidelity report with exact evidence paths and limitations.

### 2.3. AL-336 does NOT own

- creation or persistence of CognitiveTrace, TraceEvent, DecisionRecord or EvidenceLink;
- event reconstruction, identity resolution, timeline inference or causal graph construction;
- source verification, provenance graph, evidence lifecycle or canonical memory;
- replay, exact/semantic replay or execution;
- generation of natural-language responses or claim verification;
- scientific claim assessment, causal inference or counterfactual computation;
- decision selection, ranking, policy authorization or human approval;
- global truth score, confidence score or intelligence score;
- new SQL tables, event ledger, trace ledger, provenance store, snapshot manager or background worker.

AL-336 creates no canonical decision record. Its report is an audit output bound to exact inputs and can be persisted only by an already-authorized owner under its own contract.

## 3. Epistemic and historical vocabulary

- **Available:** referenced or accessible in a system boundary at a time; no assertion that it was retrieved.
- **Retrieved:** retrieval owner records successful delivery of the object to a consumer.
- **Observed:** typed observation or event record, not a mere textual mention.
- **Consulted:** trace records access/inspection by the decision process.
- **Considered:** contemporaneous record shows the item entered a deliberative comparison or rule evaluation.
- **Influential:** trace or controlled evaluation supports that the item changed an intermediate/final computation.
- **Supporting:** evidence relation supports a claim under stated assumptions; it does not prove historical influence.
- **Contradicting:** evidence relation challenges or limits a claim.
- **Decisive:** decision record or valid influence analysis identifies the factor as meeting a declared decisive criterion.
- **Approved:** an authorized actor or mechanism emitted a valid approval record; a proposal is not an approval.
- **Retrospective:** created after the decision and not present in the original context.
- **Reconstructed:** inferred later from incomplete contemporaneous records; not an original event.
- **Counterfactual:** a separately identified hypothetical branch with explicit intervention and assumptions.
- **Unknown:** records do not permit a conclusion.
- **Unobservable:** system boundary did not record the relevant internal process; absence of trace cannot establish absence of influence.

## 4. Decision explanation input contract

### 4.1. Required request

- exact DecisionRecord ref and version;
- CognitiveTrace ref/version and trace completeness result;
- original decision timestamp/time domain and temporal refs;
- AL-335 context compatibility report ref;
- explanation artifact ref/version and generation time;
- explanation author/producer identity and generator version;
- requested audience and explanation purpose;
- intended fidelity level and claim coverage;
- access/privacy policy refs;
- available owner responses and human review status.

Missing required anchors produce PARTIAL, UNKNOWN or NOT_ASSESSABLE. AL-336 must not synthesize missing canonical IDs.

### 4.2. Explanation claim record (transient input projection)

Each atomic explanation claim should expose:
- claim ID and exact text/normalized proposition;
- claim type: historical fact, input, consulted item, influence, support, reason, alternative, causal assertion, counterfactual, uncertainty, approval or outcome;
- subject and temporal scope;
- referenced owner objects and versions;
- asserted relation to decision;
- stated certainty and modality;
- provenance of explanation generation;
- whether the claim was generated after decision time;
- explicit assumptions and exclusions.

### 4.3. Historical evidence binding

Every claim receives one or more typed bindings:
- CONTEMPORANEOUS_RECORD;
- TRACE_ACCESS_RECORD;
- COMPUTATION_INPUT;
- INTERMEDIATE_RESULT;
- DECISION_CRITERION;
- ALTERNATIVE_RECORD;
- EVIDENCE_SUPPORT_LINK;
- CONTRADICTION_LINK;
- APPROVAL_RECORD;
- OUTCOME_RECORD;
- RETROSPECTIVE_SOURCE;
- RECONSTRUCTION_HYPOTHESIS;
- COUNTERFACTUAL_BRANCH;
- OWNER_UNAVAILABLE;
- NO_BINDING.

The binding describes the relationship actually supported by source records. AL-336 may not upgrade one relation to another.

## 5. Historical fidelity model

### 5.1. Independent dimensions

For each claim, assess separately:

1. **Identity fidelity:** does the referenced object resolve to the exact original object/version?
2. **Temporal fidelity:** did the referenced item exist and apply at the claimed decision time?
3. **Access fidelity:** was it actually delivered/read, or merely available?
4. **Consideration fidelity:** is there a contemporaneous record that it entered consideration?
5. **Influence fidelity:** is there evidence that it changed computation or choice?
6. **Support fidelity:** does the evidence relation support the proposition under stated assumptions?
7. **Alternative fidelity:** was the alternative recorded then or generated later?
8. **Causal fidelity:** does the causal statement exceed the recorded/inferred causal status?
9. **Counterfactual validity:** is the hypothetical branch explicit and domain-justified?
10. **Uncertainty fidelity:** are missing data, dissent, assumptions and unresolved conflicts preserved?
11. **Authority fidelity:** are proposal, selection, approval and execution attributed to the correct actor?
12. **Outcome fidelity:** is later outcome evidence kept separate from original decision evidence?

### 5.2. Claim-level verdicts

- **HISTORICALLY_SUPPORTED:** exact contemporaneous records support the historical claim at its stated strength.
- **SUPPORTED_NOT_INFLUENCE_PROVEN:** evidence supports the proposition, but historical influence on the decision is not established.
- **INFLUENCE_RECORDED:** contemporaneous trace records influence at the declared granularity; no claim of sole causation.
- **CONSIDERED_NOT_DECISIVE:** the item was considered, but decisive role is not established.
- **RETROSPECTIVE_ADDITION:** claim depends on information generated/available only after the decision.
- **RECONSTRUCTED_WITH_LIMITS:** plausible reconstruction from incomplete records; not an original record.
- **COUNTERFACTUAL_ONLY:** claim belongs to a hypothetical branch, not the historical path.
- **OVERSTATED_CAUSALITY:** causal wording exceeds available evidence.
- **UNSUPPORTED:** required binding is absent or invalid.
- **CONTRADICTED:** available records contradict the claim.
- **UNKNOWN:** insufficient evidence or observability.
- **NOT_ASSESSED:** no audit was performed.

These are audit findings, not canonical epistemic lifecycle states and not proof of truth.

### 5.3. Overall explanation status

- **FAITHFUL_WITHIN_OBSERVED_TRACE:** no material overstatement detected within the recorded/observable boundary.
- **FAITHFUL_WITH_LIMITATIONS:** supported core explanation with explicit gaps/uncertainty.
- **MIXED_HISTORICAL_AND_RETROSPECTIVE:** combines original facts and later analysis, clearly separable.
- **POST_HOC_RATIONALIZATION_RISK:** material claims are presented as historical reasons without sufficient contemporaneous binding.
- **INCONSISTENT:** material claims contradict DecisionRecord/Trace or exact versions.
- **UNASSESSABLE:** critical source/trace/context is missing or unresolvable.
- **NOT_ASSESSED:** no completed audit.

FAITHFUL_WITHIN_OBSERVED_TRACE is deliberately bounded. It never means that every internal cause is known.

## 6. Temporal leakage and historical separation

1. Decision time, source valid time, retrieval time, trace time, explanation generation time and later outcome time remain distinct.
2. A source created after decision time cannot be represented as a contemporaneous premise unless the source contains an independently verifiable earlier version.
3. A later source may validate, contradict or reinterpret a prior decision, but it does not rewrite what was known then.
4. A later correction to an old source must preserve both original and corrected versions and their respective availability times.
5. A retrospective reconstruction may be useful but must retain RECONSTRUCTED_WITH_LIMITS.
6. If time ordering is incomparable, AL-336 must not invent a total order.
7. A late-ingested record with earlier event time is not automatically proven to have been available to the decision process.
8. A future outcome cannot be used as evidence that the original decision-maker knew the outcome.

## 7. Alternatives and counterfactual branches

- **Recorded alternative:** exact alternative captured in contemporaneous DecisionRecord/Trace.
- **Unselected candidate:** candidate was considered but not selected.
- **Rejected alternative:** rejection and reason were recorded at decision time.
- **Later-generated alternative:** created after decision; never backdated.
- **Counterfactual branch:** explicit hypothetical with intervention, fixed/changed variables, assumptions, model version, domain constraints and branch provenance.
- **Unknown alternative:** cannot establish whether it was considered.

AL-336 checks the classification and provenance of alternatives. It does not generate candidates, rank options, run simulations or determine causal effects.

Counterfactual evaluation must distinguish:
- prediction change under model intervention;
- plausibility under domain constraints;
- causal identification;
- historical influence on the original decision.

A model-output flip is not evidence that the hypothetical is physically possible or that the factor caused the original decision.

## 8. Ten transient read-only projections

These are request-scoped projections, not persistent tables, entities or new ledgers.

### 8.1. DecisionAnchorProjection
Exact DecisionRecord, CognitiveTrace, trace completeness, original time, task and owner refs.

### 8.2. ExplanationClaimProjection
Atomic claims, claim types, modalities, temporal scope and exact referenced objects.

### 8.3. ContemporaneousAvailabilityProjection
Evidence of when an object existed, became accessible, was retrieved or was delivered to the consumer.

### 8.4. ConsiderationInfluenceProjection
Owner-recorded access, consideration, computation input, intermediate result and influence refs; preserves distinctions.

### 8.5. EvidenceRoleProjection
Supports/contradicts/qualifies/depends_on/decisive role declarations and their exact evidence links.

### 8.6. AlternativeHistoryProjection
Recorded, rejected, unselected, later-generated and unknown alternatives with exact time/provenance.

### 8.7. CounterfactualBranchProjection
Separate branch refs, intervention definition, assumptions, model version, domain constraints and evaluation status.

### 8.8. TemporalLeakageProjection
Claims using post-decision or temporally incomparable sources as if they were available at decision time.

### 8.9. ObservabilityAndUncertaintyProjection
Trace gaps, opaque operations, unknown influences, unresolved contradictions, inaccessible sources and limits of inference.

### 8.10. ExplanationFidelityAuditReport
Dimension-level verdicts, exact evidence paths, materiality, owner routing, overall bounded status and audit rule version.

## 9. Алгоритмы AL336.01–AL336.32

### AL336.01 — Разрешить decision anchor
Получить exact DecisionRecord, CognitiveTrace, task and owner versions. Не создавать отсутствующие записи.

### AL336.02 — Проверить trace completeness boundary
Прочитать AL-130 TraceCompleteness. Зафиксировать, какие выводы допустимы при данном уровне полноты; не запускать replay.

### AL336.03 — Разрешить explanation artifact
Получить exact artifact version, generator, author, generation time and provenance. Неразрешённая версия блокирует исторические утверждения, зависящие от неё.

### AL336.04 — Атомизировать explanation claims
Разделить объяснение на минимальные проверяемые утверждения, сохранив исходный текст, модальность, кванторы, отрицания и причинные глаголы.

### AL336.05 — Классифицировать claim type
Определить, заявляет ли тезис исторический факт, доступность, чтение, рассмотрение, влияние, поддержку, решающую роль, альтернативу, причинность, контрфактуал, одобрение или результат.

### AL336.06 — Разрешить exact object bindings
Каждая ссылка должна разрешаться к точному canonical owner/object/version. Alias, близкое имя или пересказ не заменяют ObjectRef.

### AL336.07 — Установить temporal eligibility
Сопоставить decision time, valid time, recorded time, availability time, retrieval time and explanation time. Сохранить clock domains and incomparability.

### AL336.08 — Проверить contemporaneous existence
Проверить, существовала ли конкретная версия источника до/в момент решения. Поздняя версия не подменяет прежнюю.

### AL336.09 — Проверить availability
Определить, была ли информация доступна в соответствующей системной границе. Availability не повышать до retrieval or consideration.

### AL336.10 — Проверить retrieval/delivery
Использовать точные owner trace records доставки/получения. Не выводить retrieval из наличия записи в памяти.

### AL336.11 — Проверить observation status
Различить sensor/source observation, quoted assertion, inferred value, simulation and model-generated statement.

### AL336.12 — Проверить consideration evidence
Требовать contemporaneous record that item entered comparison, rule evaluation or deliberative context. Просмотр не всегда означает рассмотрение.

### AL336.13 — Проверить influence evidence
Сопоставить computation inputs, intermediate results, decision criteria and trace dependencies. Если internal process opaque, вернуть UNKNOWN/UNOBSERVABLE.

### AL336.14 — Проверить decisive-role claim
Проверить, существует ли owner-defined criterion or explicit DecisionRecord role supporting "decisive". Не выводить решающую роль из простого наличия evidence.

### AL336.15 — Проверить support relation
Проверить exact EvidenceLink and relation semantics. Support does not imply influence; influence does not imply truth.

### AL336.16 — Проверить contradiction and qualification
Сохранить contradicting, qualifying, superseding and disputed refs. Не удалять неудобные свидетельства из реконструкции.

### AL336.17 — Проверить alternative history
Сопоставить заявленные альтернативы с exact contemporaneous alternative refs. Не добавлять поздние варианты в историю рассмотрения.

### AL336.18 — Классифицировать rejected/unselected options
Различить отвергнутую, не выбранную, не рассмотренную и неизвестную альтернативу. Причина отказа требует отдельного основания.

### AL336.19 — Обнаружить retrospective additions
Выявить знания, источники, метрики, модели и критерии, появившиеся после decision time. Пометить их как retrospective.

### AL336.20 — Обнаружить temporal leakage
Найти claim, который использует позднее знание в роли первоначальной предпосылки. Сформировать точный leakage path.

### AL336.21 — Проверить causal language
Сопоставить причинные формулировки с типом causal evidence, identification status, confounders and owner conclusions. Correlation or narrative order is not causation.

### AL336.22 — Проверить counterfactual branch identity
Проверить, что гипотетический сценарий имеет отдельный branch/ref, intervention, fixed variables, assumptions and provenance.

### AL336.23 — Проверить counterfactual plausibility
Потребить owner-issued domain plausibility and support results. Не генерировать альтернативный мир и не считать модельный flip достаточным.

### AL336.24 — Проверить influence-vs-truth distinction
Если фактор повлиял на модель, не выводить, что фактор истинен, нормативно допустим или причинно определяет внешний объект.

### AL336.25 — Проверить outcome leakage
Разделить факты, известные до решения, и последующие последствия. Не приписывать раннему решению знание будущего исхода.

### AL336.26 — Проверить uncertainty preservation
Сравнить explanation with unresolved uncertainties, trace gaps, confidence limitations, dissent and unavailable sources. Нельзя превращать UNKNOWN в отрицание.

### AL336.27 — Проверить actor/authority attribution
Сопоставить proposal, computation, selection, approval and execution с exact actor/authority records. Не приписывать runtime решение человеку и наоборот.

### AL336.28 — Проверить version compatibility
Использовать AL-335 report for exact component bundle. Не повторять version compatibility computation.

### AL336.29 — Сформировать claim-level fidelity verdicts
Выдать отдельный статус по каждой dimension and claim, с evidence refs, missing refs, limits and materiality.

### AL336.30 — Проверить material narrative overstatement
Выявить claims whose wording is stronger than evidence: "used" vs "available", "considered" vs "retrieved", "decisive" vs "supporting", "caused" vs "associated".

### AL336.31 — Сформировать owner/human review requests
Маршрутизировать unresolved questions к владельцу источника или уполномоченному reviewer. Не изменять исходный DecisionRecord и не выдавать approval.

### AL336.32 — Выпустить deterministic fidelity audit
Связать результат с exact input refs, rule version, temporal boundary, checks, skipped checks and observability limits. Одинаковые immutable inputs and rules дают одинаковую классификацию.

## 10. Инварианты INV336-01–INV336-44

1. **INV336-01:** AL-336 is read-only and audits explanation fidelity only.
2. **INV336-02:** AL-336 creates no canonical DecisionRecord or CognitiveTrace.
3. **INV336-03:** every audited explanation is pinned to exact artifact version.
4. **INV336-04:** every historical claim is bound to exact owner refs or explicitly unbound.
5. **INV336-05:** source availability is not source retrieval.
6. **INV336-06:** source retrieval is not evidence of consideration.
7. **INV336-07:** consideration is not proof of influence.
8. **INV336-08:** evidential support is not proof of historical influence.
9. **INV336-09:** influence is not proof of truth.
10. **INV336-10:** influence is not proof of sole or decisive causation.
11. **INV336-11:** decisive role requires declared criterion or explicit owner record.
12. **INV336-12:** exact source/version identity is preserved.
13. **INV336-13:** decision time, valid time, recorded time, retrieval time and explanation time remain distinct.
14. **INV336-14:** timestamp order alone does not establish causal order.
15. **INV336-15:** incomparable temporal order remains incomparable.
16. **INV336-16:** late-ingested records are not assumed available at decision time.
17. **INV336-17:** later source versions do not overwrite original historical context.
18. **INV336-18:** retrospective additions are explicitly labeled.
19. **INV336-19:** retrospective additions are never backdated.
20. **INV336-20:** reconstructed events are not represented as original events.
21. **INV336-21:** trace incompleteness limits claims about internal causes.
22. **INV336-22:** absence of trace is not proof of absence of influence.
23. **INV336-23:** unknown/unobservable is not converted into false/absent.
24. **INV336-24:** alternatives recorded then are distinct from alternatives generated later.
25. **INV336-25:** rejected and unselected alternatives are not conflated.
26. **INV336-26:** counterfactual branch is separate from historical decision path.
27. **INV336-27:** counterfactual model-output change is not causal identification.
28. **INV336-28:** counterfactual plausibility requires owner/domain evidence.
29. **INV336-29:** post-decision outcome is not evidence of prior knowledge.
30. **INV336-30:** causal language must not exceed owner-issued causal status.
31. **INV336-31:** contradictions and dissent are preserved.
32. **INV336-32:** uncertainty and assumptions are not removed during explanation.
33. **INV336-33:** actor proposal, selection, approval and execution are distinct.
34. **INV336-34:** approval requires exact authorized approval record.
35. **INV336-35:** AL-335 owns cross-domain version compatibility; AL-336 consumes its report.
36. **INV336-36:** AL-130 owns traces, DecisionRecord, replay and trace-based explanation.
37. **INV336-37:** AL-238 owns event reconstruction and causal-temporal chains.
38. **INV336-38:** AL-050/074 own provenance/evidence lifecycle and canonical persistence.
39. **INV336-39:** AL-274 owns live response construction and claim-to-text verification.
40. **INV336-40:** AL-261 and causal owners retain scientific/counterfactual assessment.
41. **INV336-41:** fidelity report does not prove truth of source content or correctness of decision.
42. **INV336-42:** fidelity report is not human approval or execution authorization.
43. **INV336-43:** no new SQL table, trace ledger, event ledger, provenance store or snapshot manager is introduced.
44. **INV336-44:** same immutable inputs and audit rule versions produce deterministic verdicts.

## 11. Failure taxonomy

- DECISION_ANCHOR_MISSING
- TRACE_UNAVAILABLE
- TRACE_COMPLETENESS_UNKNOWN
- EXPLANATION_VERSION_UNRESOLVED
- CLAIM_ATOMIZATION_AMBIGUOUS
- OWNER_OBJECT_UNRESOLVED
- VERSION_PIN_MISMATCH
- TEMPORAL_SCOPE_UNKNOWN
- SOURCE_NOT_CONTEMPORANEOUS
- AVAILABILITY_NOT_PROVEN
- RETRIEVAL_NOT_PROVEN
- CONSIDERATION_NOT_PROVEN
- INFLUENCE_NOT_PROVEN
- DECISIVE_ROLE_OVERCLAIM
- SUPPORT_RELATION_MISSING
- CONTRADICTION_OMITTED
- ALTERNATIVE_BACKDATED
- RETROSPECTIVE_KNOWLEDGE_LEAKAGE
- CAUSAL_LANGUAGE_OVERCLAIM
- COUNTERFACTUAL_BRANCH_UNRESOLVED
- COUNTERFACTUAL_IMPLAUSIBLE
- MODEL_INFLUENCE_CONFUSED_WITH_TRUTH
- OUTCOME_LEAKAGE
- UNCERTAINTY_COLLAPSED
- OBSERVABILITY_LIMIT_OMITTED
- ACTOR_ATTRIBUTION_MISMATCH
- AUTHORITY_OVERCLAIM
- OWNER_CONFIRMATION_REQUIRED
- HUMAN_REVIEW_REQUIRED
- PROVENANCE_GAP
- HISTORICAL_CONTEXT_MUTATION_ATTEMPT

Severity: BLOCKING, MAJOR, MINOR, INFORMATIONAL. Severity describes the impact on the declared explanation purpose, not probability that the underlying decision is true or false.

## 12. Метрики

- proportion of historical claims with exact contemporaneous bindings;
- availability/retrieval/consideration/influence relation precision;
- decisive-role overclaim rate;
- retrospective knowledge leakage rate;
- unsupported causal language rate;
- alternative-history classification accuracy;
- counterfactual branch provenance completeness;
- uncertainty and dissent preservation rate;
- actor/authority attribution accuracy;
- unobservable/unknown disclosure rate;
- contradiction omission rate;
- explanation material-overstatement rate;
- owner-resolution coverage;
- false-faithful rate under independently adjudicated fixtures;
- false-alarm rate for retrospective additions.

Every metric requires denominator, task class, trace completeness boundary, model/version and adjudication method. Increasing the apparent faithful rate by hiding unknowns is prohibited.

## 13. EXP-248 validation plan

EXP-248 contains 84 scenarios T248-001–T248-084:
- exact decision/explanation anchors;
- availability vs retrieval vs consideration vs influence;
- support vs decisive role;
- temporal leakage and late-ingested records;
- version and source identity;
- alternatives and post-hoc additions;
- counterfactual branch validity;
- causal language and influence-vs-truth;
- future outcome leakage;
- uncertainty, dissent and trace gaps;
- human/agent authority attribution;
- deterministic reporting and no-side-effect restrictions.

All scenarios are NOT_STARTED. No implementation or test execution is claimed.

## 14. Реализация и maturity

- **L1:** specification, Research 35 and EXP-248 written.
- **L2:** not implemented. No new decision-record store, trace collector, explanation generator, counterfactual engine or SQL schema is claimed.
- **L3:** not independently validated.
- **L4:** not reached.

Future implementation should be a pure/read-only adapter over AL-130/149/238/050/074/335/261/274 owner records. It must not infer unobservable internals from generated prose. Owner API/schema confirmation is a prerequisite.

No runtime inspection, SQL inspection, fixtures, tests, benchmarks, independent validation or GitHub Actions/CI execution is claimed.

## 15. Интеграционный маршрут

1. AL-073 supplies CognitiveTask and WorkingState context refs.
2. AL-130 supplies exact CognitiveTrace, DecisionRecord, EvidenceLink, trace completeness, recorded alternatives and trace-based explanation refs.
3. AL-149 supplies temporal identity and ordering refs.
4. AL-238 supplies existing event-reconstruction hypotheses and uncertainty, when relevant.
5. AL-050/AL-074 supply evidence/provenance and canonical immutable object refs.
6. AL-335 supplies cross-domain version compatibility and consumer eligibility.
7. AL-261 supplies independent scientific claim assessment refs, when the decision is scientific.
8. AL-272-38/AL-327 and causal owners supply causal/counterfactual assessment refs.
9. AL-274 supplies candidate response/claim bindings when explanation is delivered conversationally.
10. AL-331 supplies assessment instrument/protocol/evaluation refs.
11. AL-333 supplies event assertion semantics and temporal/causal claim conformance.
12. AL-336 checks whether a retrospective explanation overstates what those exact records support, and returns a bounded fidelity report without changing any source.

**Итог:** AL-336 защищает единую память и объяснения IThink от незаметного превращения поздней правдоподобной истории в якобы точную историю первоначального решения. Он не обещает открыть скрытые внутренние причины; он честно отделяет то, что зафиксировано, что выведено, что проверено позднее и что остаётся неизвестным.
