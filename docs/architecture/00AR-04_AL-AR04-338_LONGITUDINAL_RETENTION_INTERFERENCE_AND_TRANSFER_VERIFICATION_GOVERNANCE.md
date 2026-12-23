# AL-AR04-338 — Longitudinal Learning Retention, Interference & Transfer Verification Governance

**ID:** AL-AR04-338  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-337  
**Research:** 37  
**Validation:** EXP-250  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Architecture invariant:** one Cognitive Identity, one shared Working State, one canonical World Model, one governed long-term memory system; specialized competencies do not become independent minds or memory stores.

---

## 1. Назначение

AL-338 определяет read-only механизм межсистемной проверки долговременного сохранения компетенций, интерференции между знаниями/процедурами и переноса приобретённых способов решения на новые условия.

AL-338 отвечает на вопросы:
- сохранилась ли ранее подтверждённая компетенция после заданного интервала;
- была ли она независимо извлечена или только воспроизведена с подсказкой;
- не ухудшилась ли прежняя компетенция после нового обучения, revision или изменения алгоритма;
- наблюдается ли proactive или retroactive interference;
- свидетельствует ли неудача о потере знания, ошибке поиска, конкуренции кандидатов, изменении контекста, недостатке навыка или недоступности оценивания;
- переносится ли навык на новую задачу и какие измерения контекста изменились;
- не является ли наблюдаемое улучшение следствием повторного знакомства с тестом, подсказок, утечки данных или настройки на validation set;
- какие выводы допустимы в пределах фактически проверенных временных интервалов, доменов и условий.

AL-338 не является новым механизмом долговременной памяти, забывания, повторения, извлечения, оценки навыков, transfer estimation или continual-learning optimization. Это read-only cross-owner verification and comparability layer.

## 2. Главная архитектурная проблема

Краткосрочное улучшение выполнения не гарантирует долговременного обучения. Отсутствие успешного извлечения не доказывает исчезновение знания. Новое знание может конкурировать со старым, но конкуренция не равна удалению. Успешное решение похожей задачи не доказывает перенос на другой домен.

Система должна запрещать следующие ложные эквивалентности:

- immediate performance = durable learning;
- retrieval failure = knowledge erasure;
- no assessment = forgetting;
- assisted success = independent mastery;
- confidence = demonstrated competence;
- repeated benchmark success = independent generalization;
- interference = canonical overwrite;
- supersession = forgetting;
- one near-transfer success = far transfer;
- aggregate score stability = absence of subgroup regression;
- new task improvement = no damage to previous skills.

## 3. Ownership and non-duplication

### 3.1. Canonical owners

| Owner | Canonical responsibility | AL-338 integration |
|---|---|---|
| AL-019 | Skill, SkillVersion, SkillContract, PracticeSession, ExecutionTrace, FeedbackRecord, SkillEvidence, AssessmentResult and skill lifecycle | Supplies exact skill/skill-version and practice/assessment evidence; AL-338 does not own skill state |
| AL-023 | Internal experience-memory consolidation, retrieval, spacing and controlled forgetting | Supplies memory lifecycle and retrieval refs; AL-338 does not schedule repetition or change memory |
| AL-104 | TeachingEpisode, teaching actions, learner consent/autonomy, pedagogical feedback and stop/pause | Supplies learner-facing learning episode and consent context when relevant |
| AL-200 | TeachingKnowledgePacket and canonical curriculum content | Supplies source curriculum/version refs |
| AL-201 | Learner conceptual diagnosis and repair hypotheses | Supplies conceptual confusion/repair findings |
| AL-214 | LearningTrajectoryRecord, route candidates, NextLearningActionProposal and RouteContext | Supplies trajectory and route refs; AL-338 does not schedule learning |
| AL-216 | Human learner retrieval/self-explanation procedure and reconstruction evidence | Supplies learner retrieval attempt and self-explanation evidence; must not be conflated with AL-023 machine memory retrieval |
| AL-230 | Strategy experiments, outcomes, analysis and efficacy claims | Supplies controlled strategy comparison evidence when relevant |
| AL-235 | StrategyComposition and CompositionExecutionTrace | Supplies exact composed strategy refs |
| AL-250 | Transferability estimator meta-evaluation and calibration | Owns transferability estimation/calibration; AL-338 audits its scope, evidence and comparability without re-estimating transfer |
| AL-272-56 | Self-model, capability inventory interpretation, learning-outcome assessment and self-claim validation | Owns interpretation of capability and self-model; AL-338 supplies longitudinal evidence findings |
| AL-272-37 | Prediction lifecycle, observation matching, prediction error and governed model-update proposals | Supplies prediction/error refs where relevant; no duplicate forecast evaluator |
| AL-329 | Forecast reliability, drift, coverage and delayed-outcome surveillance | Supplies reliability status; not a skill retention evaluator |
| AL-330 | Governed knowledge/model revision lifecycle, impact, approval, rollback and post-change verification | Receives evidence dossier for governed revision; no autonomous update |
| AL-331 | Assessment instruments, protocols, manifests, scoring contracts, evaluator calibration, coverage and longitudinal measurement comparability | Owns instrument and comparability contract; AL-338 consumes manifests/receipts and checks longitudinal use |
| AL-337 | Outcome attribution and experience-to-improvement readiness audit | Supplies qualified outcome-learning dossiers; AL-338 does not reattribute outcomes |
| AL-050 | Evidence/provenance lifecycle and governed consolidation | Owns evidence provenance and lifecycle |
| AL-074 / Memory Core | Canonical persistence, event/episode persistence, snapshots, transactions and audit | Owns persistent state; AL-338 creates no new ledger |
| AL-130 | CognitiveTrace, DecisionRecord, trace completeness, forensic reconstruction and replay | Supplies trace refs when assessment exposure and action history need reconstruction |
| AL-333 | Event assertion semantics and temporal/causal claim conformance | Supplies event semantic/temporal conformance findings |

### 3.2. AL-338 owns

1. A read-only integration contract for longitudinal competency evidence.
2. Verification that acquisition, immediate performance, delayed retention and transfer claims are not conflated.
3. Audit of exact baseline and assessment version continuity across time.
4. Audit of retrieval conditions: independent, cued, hinted, assisted, scaffolded, reconstructed or unavailable.
5. Cross-owner comparison of pre-change and post-change capability evidence.
6. Detection of performance regressions, retrieval competition and possible interference without diagnosing canonical memory mechanisms.
7. Audit of proactive vs retroactive interference claim direction and evidence.
8. Audit of transfer claims across declared dimensions of domain/task/context/time/modality/function.
9. Detection of benchmark reuse, exposure effects, evaluator leakage and non-independent validation.
10. Preservation of unknown, untested, censored, inaccessible and not-comparable states.
11. Routing of missing evidence to canonical owners.
12. Deterministic readiness audit without persistent mutation.

### 3.3. AL-338 explicitly does NOT own

- canonical memory storage, consolidation, retrieval, spacing schedules or controlled forgetting;
- Skill, SkillVersion, PracticeSession, AssessmentResult or LearningTrajectoryRecord lifecycle;
- human learner teaching/retrieval procedure or consent;
- transferability estimation, transfer calibration or transfer model;
- benchmark/instrument construction, scoring or evaluator calibration;
- causal diagnosis of interference or attribution of performance change;
- continual learning optimizer, weight update, fine-tuning, reward function or rehearsal selection;
- capability inventory, self-model or capability promotion;
- policy/algorithm/model/World Model update, approval, deployment or rollback;
- new persistent LearningEpisode, RetentionRecord, TransferRecord, InterferenceLedger, skill registry or SQL table.

AL-338 is an audit of whether existing owner evidence supports a longitudinal claim. It cannot itself declare a skill learned, forgotten, transferred or degraded.

## 4. Core concepts and strict distinctions

- **Acquisition performance:** behavior during initial learning or immediate practice.
- **Immediate assessment:** assessment close to acquisition; may be affected by recency and temporary activation.
- **Delayed retention:** performance on a later assessment after a declared interval.
- **Independent retrieval:** retrieval without hints, answer exposure or external scaffolding beyond the declared protocol.
- **Cued retrieval:** retrieval with a declared cue.
- **Assisted performance:** success with hint, tool, decomposition, external memory or human intervention.
- **Reconstruction:** re-derivation from retained rules/evidence rather than direct recall; must be labelled separately.
- **Retention interval:** interval between last relevant acquisition/retrieval intervention and assessment, with clock semantics.
- **Retrieval exposure:** prior assessment/retrieval attempts that may themselves affect later retention.
- **Forgetting candidate:** decline relative to a valid comparable baseline, not a diagnosis of storage erasure.
- **Proactive interference:** earlier knowledge/procedure competes with retrieval or application of later target knowledge.
- **Retroactive interference:** later acquired/revised knowledge competes with retrieval/application of earlier target knowledge.
- **Retrieval competition:** wrong candidate is selected despite possible availability of target.
- **Representational conflict:** incompatible or overlapping records/rules remain present and compete.
- **Canonical overwrite/deletion:** explicit lifecycle/persistence event, not inferred from task failure.
- **Near transfer:** application with limited change across declared task/context dimensions.
- **Far transfer:** application with substantial change across one or more dimensions; label alone does not establish validity.
- **Transfer envelope:** exact set of domains, conditions, tasks, constraints and invariants supported by evidence.
- **Benchmark exposure:** prior access to assessment items, feedback, labels or near-duplicates.
- **Independent evidence:** evidence collected without prohibited reuse or leakage from the development/tuning data.
- **Not assessed:** no valid assessment was performed.
- **Not comparable:** measurements differ in ways that prevent the claimed comparison.

## 5. Longitudinal evidence contract

### 5.1. Required anchors

Every longitudinal claim must bind:
- exact competency/skill and version refs;
- canonical owner and contract version;
- original acquisition/practice episode refs;
- baseline assessment instrument/protocol/manifest and receipt;
- acquisition date/time and declared time source;
- immediate assessment refs, if present;
- each delayed assessment ref and retention interval;
- evaluator version, scoring rubric and calibration status;
- exposure history: practice, retrieval, hints, feedback, rehearsal, answer visibility and tool assistance;
- task/domain/context version and applicability envelope;
- prior and post-change algorithm/model/knowledge versions where revision is relevant;
- comparison cohort, denominator, exclusions and missingness;
- provenance and evidence quality;
- owner-issued capability and transfer findings;
- relevant AL-337 outcome attribution report when improvement follows a decision/outcome.

Missing anchors remain missing. AL-338 may not infer an acquisition date, fabricate a baseline or synthesize an assessment result.

### 5.2. Assessment condition types

- UNAIDED_RECALL;
- UNAIDED_EXECUTION;
- DECLARED_CUE;
- HINTED;
- TOOL_ASSISTED;
- HUMAN_ASSISTED;
- EXTERNAL_MEMORY_AVAILABLE;
- OPEN_BOOK;
- RECONSTRUCTION_FROM_RULES;
- REHEARSED_BEFORE_TEST;
- REPEATED_ITEM_EXPOSURE;
- UNKNOWN_CONDITION.

These conditions are not a universal ranking of intelligence. They describe the assessment context and must be interpreted against the target skill contract.

### 5.3. Longitudinal comparison manifest

The comparison manifest must bind:
- target competency and claim;
- baseline assessment manifest and all follow-up manifests;
- stable construct definition and allowed protocol changes;
- exact task/item versions and exposure history;
- evaluator/scorer versions and calibration;
- domain and condition envelope;
- time intervals and event clocks;
- matching rules and exclusions;
- missingness/censoring status;
- subgroup/regime breakdowns;
- declared minimum evidence and decision thresholds owned by AL-331;
- transfer dimensions owned by AL-250;
- capability interpretation owner (AL-272-56).

AL-338 checks manifest integrity and comparability; AL-331 remains owner of instrument validity and measurement comparability.

## 6. Retention and forgetting claim governance

### 6.1. Retention status

- RETENTION_SUPPORTED_WITHIN_HORIZON;
- RETENTION_SUPPORTED_WITH_LIMITATIONS;
- RETENTION_DECLINE_OBSERVED;
- RETENTION_NOT_ESTABLISHED;
- RETENTION_NOT_COMPARABLE;
- RETENTION_NOT_ASSESSED;
- RETENTION_UNKNOWN.

### 6.2. Decline interpretation

A decline is only a measured difference under a declared comparable protocol. It does not by itself establish:
- memory deletion;
- permanent loss;
- loss of underlying competence;
- causal effect of a later revision;
- general decline across all tasks/domains;
- irreversible forgetting.

To claim that a revision caused a decline, the causal owner must provide the relevant design, comparison and attribution method. AL-338 only consumes that result.

### 6.3. No-test and inaccessible states

- no assessment → NOT_ASSESSED;
- evaluator unavailable → EVALUATOR_UNAVAILABLE;
- target not sampled → NOT_COVERED;
- target inaccessible due to permissions/runtime → ACCESS_UNAVAILABLE;
- ambiguous target mapping → TARGET_UNRESOLVED;
- incompatible protocol → NOT_COMPARABLE.

None may be silently recoded as forgotten or failed.

## 7. Interference governance

### 7.1. Directionality

Every interference claim declares:
- target knowledge/skill version;
- potentially interfering knowledge/skill version;
- temporal order of acquisition/revision;
- direction: PROACTIVE, RETROACTIVE, BIDIRECTIONAL, UNKNOWN;
- task and retrieval context;
- intrusion/error evidence;
- whether target remained independently retrievable;
- owner-issued diagnosis, if any;
- counterexamples and alternative explanations.

### 7.2. Interference classes

- PROACTIVE_COMPETITION_CANDIDATE;
- RETROACTIVE_COMPETITION_CANDIDATE;
- BIDIRECTIONAL_COMPETITION_CANDIDATE;
- RETRIEVAL_CUE_COLLISION;
- PROCEDURAL_INTERFERENCE;
- REPRESENTATIONAL_CONFLICT;
- ROUTING_OR_SELECTION_ERROR;
- SUPERSESSION_WITHOUT_LOSS;
- CANONICAL_OVERWRITE_CONFIRMED;
- DELETION_CONFIRMED;
- UNKNOWN;
- NOT_ASSESSED.

AL-338 does not diagnose the internal memory mechanism. It validates that the evidence supports the chosen label and that canonical lifecycle records are not replaced by a behavioral guess.

### 7.3. Disambiguation sequence

1. Verify target identity and version.
2. Verify assessment conditions and task semantics.
3. Verify whether the target was sampled and accessible.
4. Verify retrieval cues and competing candidate set, if recorded.
5. Check whether a wrong candidate intruded.
6. Check whether target can be retrieved under an alternative valid cue/protocol.
7. Inspect canonical owner-issued supersession/overwrite/deletion events.
8. Consume owner-issued interference/causal diagnosis if present.
9. Preserve unknown if the evidence cannot distinguish retrieval competition from unavailability or loss.

## 8. Transfer claim governance

### 8.1. Transfer dimensions

A transfer claim must explicitly compare source and target along:
1. knowledge/concept domain;
2. task objective and structure;
3. physical or simulated context;
4. input modality and representation;
5. output modality and action;
6. functional role;
7. temporal distance and retention interval;
8. tools/resources/assistance;
9. social/organizational context where applicable;
10. underlying principles and invariant structure;
11. risk level and reversibility;
12. distribution and environmental regime.

A transfer vector contains source/target values and the evidence for each dimension. No single near/far label replaces it.

### 8.2. Transfer statuses

- TRANSFER_SUPPORTED_WITHIN_ENVELOPE;
- TRANSFER_SUPPORTED_WITH_LIMITATIONS;
- LOCAL_REUSE_ONLY;
- TRANSFER_NOT_ESTABLISHED;
- TRANSFER_CONTRADICTED;
- TRANSFER_NOT_COMPARABLE;
- TRANSFER_NOT_ASSESSED;
- TRANSFER_UNKNOWN.

### 8.3. Transfer safeguards

- Similar wording or surface form is not sufficient.
- A shared tool or representation does not prove shared underlying principle.
- One successful target case does not establish population-level transfer.
- Transfer to a new domain requires independent assessment and risk-specific validation.
- A task can transfer on one dimension and fail on another; preserve the vector.
- AL-250 owns transfer estimation and calibration. AL-338 audits scope, data lineage, manifests and owner findings without recalculating a transfer score.

## 9. Assessment contamination and intervention effects

Assessment can alter the system being assessed. Retrieval practice, feedback, hints, answer exposure, repeated item presentation, test-specific tuning and evaluator interaction may change later performance.

AL-338 requires exposure accounting for:
- direct item exposure;
- near-duplicate item exposure;
- answer/key exposure;
- feedback and corrections;
- hint/scaffold/tool exposure;
- prior test attempts;
- training or tuning on evaluation feedback;
- test-time adaptation;
- repeated prompts or templates;
- data leakage across train/validation/test partitions.

Exposure status:
- NEVER_EXPOSED_KNOWN;
- EXPOSED_WITH_HISTORY;
- POSSIBLE_CONTAMINATION;
- CONTAMINATED;
- EXPOSURE_UNKNOWN;
- NOT_ASSESSED.

A contaminated item may remain useful for practice but cannot be represented as independent evidence of generalization.

## 10. Post-revision regression and retention audit

For every governed change that may affect a competency:
1. pin pre-change baseline and target versions;
2. identify prior competencies and dependencies declared by canonical owners;
3. select valid assessment manifests from AL-331;
4. compare post-change receipts under compatible conditions;
5. retain per-skill, per-domain and per-subgroup results;
6. distinguish immediate adaptation from delayed retention;
7. record newly acquired capability separately from retained capability;
8. detect regressions, interference candidates and unassessed areas;
9. route discrepancy evidence to AL-330 and canonical owner;
10. require owner/human approval before any rollback or revision.

No aggregate improvement may conceal a material regression in a critical prior competency or invariant. AL-338 does not define the risk threshold; AL-331 and the relevant domain owner do.

## 11. Ten transient read-only projections

These are request-scoped projections, not persistent entities, SQL tables or parallel registries.

### 11.1. CompetencyBaselineProjection
Exact competency, SkillVersion, acquisition evidence, baseline assessment and owner contract.

### 11.2. AssessmentExposureProjection
Practice/retrieval attempts, hints, feedback, tool assistance, answer exposure and benchmark reuse.

### 11.3. RetentionTimelineProjection
Acquisition time, immediate and delayed assessments, retention intervals, missingness and censoring.

### 11.4. LongitudinalComparabilityProjection
Instrument/protocol versions, evaluator calibration, task sampling, matching rules and comparability findings from AL-331.

### 11.5. RetrievalConditionProjection
Unaided, cued, assisted, scaffolded, reconstructed and unavailable retrieval conditions.

### 11.6. InterferenceEvidenceProjection
Target and competitor versions, temporal direction, intrusions, cue collisions, canonical lifecycle events and owner diagnosis.

### 11.7. TransferDimensionProjection
Source/target task, domain, context, modality, function, tools, temporal interval, environment and applicability envelope.

### 11.8. PostRevisionRegressionProjection
Pre/post version pins, previous competencies, subgroup evidence, regression signals and AL-330 change context.

### 11.9. EvidenceIndependenceProjection
Train/validation/test lineage, repeated exposure, near-duplicate items, feedback leakage and independent replication status.

### 11.10. LongitudinalLearningIntegrityAudit
Dimension-level findings, readiness statuses, owner routing, exclusions, unknowns and explicit non-claims.

## 12. Алгоритмы AL338.01–AL338.36

### AL338.01 — Разрешить competency anchors
Получить canonical competency/Skill/SkillVersion refs and owner contract. Не создавать собственный реестр компетенций.

### AL338.02 — Зафиксировать acquisition baseline
Получить exact acquisition/practice refs, baseline assessment manifest, evaluator version and timestamp. Отсутствующий baseline не восстанавливать догадкой.

### AL338.03 — Разделить acquisition и mastery claims
Классифицировать immediate acquisition evidence отдельно от durable retention. Immediate success не повышать до mastery.

### AL338.04 — Собрать assessment exposure history
Потребить практику, retrieval, feedback, hints, tools, answer exposure and rehearsal refs от владельцев. Не считать тест пассивным наблюдением без проверки.

### AL338.05 — Разрешить retrieval condition
Определить unaided/cued/assisted/reconstructed/open-book condition по manifest. Unknown condition остаётся UNKNOWN.

### AL338.06 — Проверить assessment instrument
Потребить AL-331 manifest, protocol, calibration and receipt. Не создавать новый evaluator и не пересчитывать score.

### AL338.07 — Построить retention timeline
Связать acquisition, immediate assessment, delayed assessments and intervening learning events. Сохранить разные clock domains.

### AL338.08 — Проверить retention interval
Проверить фактический интервал и правила его вычисления. Не считать два assessment сопоставимыми только из-за одинаковой подписи «через неделю».

### AL338.09 — Проверить longitudinal comparability
Потребить AL-331 comparability findings, evaluator version, construct definition and task sampling. Не менять scoring contract.

### AL338.10 — Различить retention и retrieval availability
Если retrieval не удался, проверить условия, доступность target и альтернативные cues по owner evidence. Не объявлять удаление знания.

### AL338.11 — Классифицировать delayed retention
Сформировать bounded retention status на основе валидных receipts и горизонта. Не экстраполировать за пределы наблюдения.

### AL338.12 — Обработать отсутствующие assessments
Различить NOT_ASSESSED, NOT_COVERED, ACCESS_UNAVAILABLE, EVALUATOR_UNAVAILABLE and NOT_COMPARABLE. Не кодировать missing как failure.

### AL338.13 — Проверить proactive interference claim
Проверить temporal order, target/competitor identity, intrusion evidence and owner diagnosis: earlier knowledge allegedly interferes with later target. Без доказательств — candidate/unknown.

### AL338.14 — Проверить retroactive interference claim
Проверить whether later acquired/revised material is associated with decline or intrusion on earlier target. Не делать причинный вывод без owner method.

### AL338.15 — Проверить bidirectional interference
Проверить evidence for both directions independently. Один конфликт не доказывает двунаправленность.

### AL338.16 — Различить retrieval competition и canonical loss
Сопоставить retrieval attempts с canonical supersession/overwrite/deletion records от AL-023/AL-074. Behavioral failure не становится deletion event.

### AL338.17 — Проверить cue and context changes
Сопоставить cues, task context, representation and retrieval path. Изменение контекста не считать утратой содержания автоматически.

### AL338.18 — Потребить conceptual diagnosis
Получить AL-201 repair hypotheses and diagnostic findings. Не создавать параллельный conceptual diagnosis engine.

### AL338.19 — Разрешить transfer source competency
Зафиксировать source skill/knowledge version, source domain, assessment conditions and success envelope.

### AL338.20 — Разрешить transfer target context
Зафиксировать target task, domain, environment, modality, function, tools and risk. Неполные dimensions остаются unknown.

### AL338.21 — Построить transfer dimension vector
Сопоставить source/target по объявленным dimensions. Не сводить многомерное отличие к одному far/near score.

### AL338.22 — Потребить transfer estimator result
Получить AL-250 estimator, calibration and uncertainty refs. Не вычислять transfer probability или score повторно.

### AL338.23 — Проверить transfer envelope
Проверить target conditions against validated applicability envelope. Успех вне envelope остаётся exploratory evidence.

### AL338.24 — Проверить independent target assessment
Проверить target task independence, item exposure, evaluator separation and replication. Повтор знакомого item не считать переносом.

### AL338.25 — Проверить cross-domain transfer
Потребовать explicit source/target mapping and domain owner review. Один общий термин или инструмент не доказывает общую компетенцию.

### AL338.26 — Проверить transfer under distribution shift
Потребить owner-issued OOD/regime status, sample coverage and target conditions. Не объявлять устойчивость за пределами проверенных распределений.

### AL338.27 — Проверить benchmark exposure
Связать prior item/near-duplicate/answer/feedback exposure. Contaminated evidence не использовать как independent confirmation.

### AL338.28 — Проверить assessment intervention
Учитывать retrieval, hints, feedback, rehearsal and test-time adaptation как события, способные изменить последующие результаты.

### AL338.29 — Сопоставить pre/post revision
Получить exact pre-change and post-change versions, comparable manifests and owner receipts. Не сравнивать разные constructs как один показатель.

### AL338.30 — Проверить regression locality
Разложить результаты по skill, domain, task, subgroup and critical invariant. Aggregate gain не должен скрывать local regression.

### AL338.31 — Проверить delayed post-change retention
Отделить immediate post-update gain от delayed retention after declared interval. Не объявлять устойчивое улучшение по первому прогону.

### AL338.32 — Проверить continual-learning interference
Потребить AL-330 impact and AL-329 reliability context, previous competency evidence and canonical owner diagnosis. Не запускать optimizer/rehearsal.

### AL338.33 — Проверить denominator and missingness
Сохранить tested, excluded, untested, censored and inaccessible populations. Не улучшать retention rate исключением сложных случаев.

### AL338.34 — Сформировать bounded longitudinal claims
Каждое утверждение должно содержать competency, horizon, conditions, instrument, exposure, domain, uncertainty, denominator and owner refs.

### AL338.35 — Маршрутизировать evidence gaps
Направить gaps в AL-019/023/214/216/250/272-56/331/330 или соответствующего domain owner. Не выполнять чужие canonical procedures.

### AL338.36 — Выпустить integrity audit and enforce read-only boundary
Сформировать deterministic report. Заблокировать любые попытки записи в память, изменения SkillVersion, capability promotion, transfer estimator update, optimizer execution or deployment.

## 13. Инварианты INV338-01–INV338-44

1. **INV338-01:** AL-338 is a read-only cross-owner longitudinal evidence audit.
2. **INV338-02:** AL-338 creates no canonical competency, skill, practice, memory or assessment entity.
3. **INV338-03:** every claim pins exact competency and version identity.
4. **INV338-04:** acquisition performance and durable learning remain distinct.
5. **INV338-05:** immediate performance alone cannot establish retention.
6. **INV338-06:** every retention claim declares a measured horizon and conditions.
7. **INV338-07:** retrieval condition is explicit or UNKNOWN.
8. **INV338-08:** assisted performance is not silently labelled unaided mastery.
9. **INV338-09:** reconstruction is distinguished from direct retrieval.
10. **INV338-10:** retrieval assessment exposure is recorded as a possible intervention.
11. **INV338-11:** no assessment is NOT_ASSESSED, not forgetting.
12. **INV338-12:** one failed retrieval does not prove canonical deletion.
13. **INV338-13:** canonical overwrite/deletion requires canonical lifecycle evidence.
14. **INV338-14:** supersession is not equivalent to forgetting.
15. **INV338-15:** proactive and retroactive interference are distinct directional claims.
16. **INV338-16:** bidirectional interference requires independent evidence for both directions.
17. **INV338-17:** interference diagnosis is consumed from canonical owner; AL-338 does not invent causal diagnosis.
18. **INV338-18:** target and competitor identity/version are pinned.
19. **INV338-19:** changed cues/context are not automatically treated as content loss.
20. **INV338-20:** assessment instruments and scoring remain owned by AL-331.
21. **INV338-21:** comparability requires compatible construct, protocol, evaluator and sampling or explicit limitation.
22. **INV338-22:** retention status is bounded to observed horizon.
23. **INV338-23:** transfer is represented across declared dimensions, not a single scalar alone.
24. **INV338-24:** transfer estimator and calibration remain owned by AL-250.
25. **INV338-25:** a near-transfer result does not establish far transfer.
26. **INV338-26:** one target success does not establish generalization across a population.
27. **INV338-27:** target applicability envelope is explicit.
28. **INV338-28:** distribution shift and domain changes remain visible.
29. **INV338-29:** contaminated benchmark items are not independent validation evidence.
30. **INV338-30:** repeated test exposure and feedback are retained in provenance.
31. **INV338-31:** test-time adaptation is not silently treated as prior learning.
32. **INV338-32:** pre/post revision comparisons pin exact versions.
33. **INV338-33:** aggregate improvement cannot conceal critical subgroup or skill regression.
34. **INV338-34:** new competency acquisition and prior competency retention are separate claims.
35. **INV338-35:** missing, censored, inaccessible and untested cases remain visible in denominator accounting.
36. **INV338-36:** owner-issued causal attribution is required before claiming revision-caused decline.
37. **INV338-37:** one observed decline does not establish permanent or universal forgetting.
38. **INV338-38:** one observed success does not establish permanent or universal retention.
39. **INV338-39:** human memory findings are engineering analogies, not asserted software equivalences.
40. **INV338-40:** AL-023 owns memory consolidation/retrieval/spacing/controlled forgetting.
41. **INV338-41:** AL-019 owns skill lifecycle and AL-216 owns human learner retrieval/self-explanation.
42. **INV338-42:** AL-250 owns transferability estimation and AL-331 owns assessment comparability.
43. **INV338-43:** AL-330 and canonical owners retain all update, approval, persistence and deployment authority.
44. **INV338-44:** same immutable inputs and audit rule versions produce deterministic findings; no hidden memory/model mutation is allowed.

## 14. Failure taxonomy

- COMPETENCY_ANCHOR_UNRESOLVED
- SKILL_VERSION_MISMATCH
- ACQUISITION_BASELINE_MISSING
- ASSESSMENT_MANIFEST_MISSING
- EVALUATOR_VERSION_CHANGED
- CONSTRUCT_DRIFT
- RETENTION_INTERVAL_INVALID
- RETRIEVAL_CONDITION_UNKNOWN
- ASSISTANCE_UNDISCLOSED
- EXPOSURE_HISTORY_INCOMPLETE
- RETENTION_NOT_COMPARABLE
- RETRIEVAL_FAILURE_OVERCLAIMED_AS_FORGETTING
- CANONICAL_LIFECYCLE_EVIDENCE_MISSING
- INTERFERENCE_DIRECTION_UNSUPPORTED
- COMPETITOR_IDENTITY_UNKNOWN
- CUE_COLLISION_UNRESOLVED
- TRANSFER_DIMENSIONS_INCOMPLETE
- TRANSFER_ENVELOPE_EXCEEDED
- TRANSFER_ESTIMATOR_UNCALIBRATED
- TARGET_TASK_CONTAMINATED
- TRAIN_TEST_LEAKAGE
- TEST_TIME_ADAPTATION_UNDISCLOSED
- DISTRIBUTION_SHIFT_UNCOVERED
- POST_REVISION_BASELINE_MISMATCH
- AGGREGATE_MASKS_LOCAL_REGRESSION
- DENOMINATOR_INCOMPLETE
- MISSINGNESS_MISCLASSIFIED
- CAUSAL_ATTRIBUTION_ABSENT
- OWNER_BOUNDARY_VIOLATION
- AUTONOMOUS_MEMORY_MUTATION_ATTEMPT
- AUTONOMOUS_CAPABILITY_PROMOTION_ATTEMPT
- OPTIMIZER_OR_DEPLOYMENT_ATTEMPT

Severity: BLOCKING, MAJOR, MINOR, INFORMATIONAL. Severity describes claim integrity, not the absolute intelligence or competence of the system.

## 15. Metrics

All metrics must declare competency, domain, task family, assessment condition, evaluator version, exposure, horizon, denominator, exclusions and uncertainty.

- delayed retention coverage by horizon;
- retention evidence comparability rate;
- immediate-to-delayed performance divergence;
- unaided vs assisted performance difference;
- proportion of skills with repeated independent delayed assessment;
- proactive/retroactive interference claim evidence coverage;
- retrieval intrusion rate under controlled protocol;
- proportion of behavioral declines with canonical lifecycle confirmation;
- transfer evidence coverage by each dimension;
- transfer claims inside/outside validated envelope;
- independent target-task validation rate;
- benchmark contamination/exposure rate;
- pre/post revision regression coverage;
- local regression detection rate;
- denominator/missingness completeness;
- false retention/transfer claim rate under independent adjudication;
- owner-routing correctness;
- read-only/no-side-effect compliance.

No metric may be interpreted as a universal intelligence score. Aggregate metrics must not hide a critical regression or missing subpopulation.

## 16. EXP-250 validation plan

EXP-250 contains 84 scenarios T250-001–T250-084:
- acquisition vs immediate and delayed retention;
- retention interval and clock/version comparability;
- unaided, cued, assisted, reconstructed and open-book assessment;
- no assessment, evaluator unavailable, access unavailable and censored cases;
- proactive, retroactive and bidirectional interference;
- retrieval competition vs canonical overwrite/deletion/supersession;
- changed cues and context;
- near/far and multidimensional transfer;
- transfer envelope, domain shift and target independence;
- benchmark reuse, item exposure, hints, feedback and test-time adaptation;
- pre/post revision regression and delayed post-change retention;
- subgroup/denominator/missingness integrity;
- canonical owner routing and prohibited side effects.

All scenarios are NOT_STARTED. No implementation or test execution is claimed.

## 17. Implementation maturity and limitations

- L1: architecture specification, Research 37 and EXP-250 documented.
- L2: NOT_IMPLEMENTED. No retention estimator, interference engine, transfer estimator, scheduler, memory store or continual-learning optimizer is claimed.
- L3: NOT_INDEPENDENTLY_VALIDATED.
- L4: NOT_REACHED.

Future implementation must be a read-only adapter over canonical owner APIs. Owner API and SQL schema confirmation is mandatory before implementation. Missing interfaces must produce an explicit integration gap, never a parallel shadow system.

No API/schema inspection, runtime inspection, SQL inspection, fixtures, tests, benchmarks, independent validation or GitHub Actions/CI execution is claimed.

## 18. Integration route

1. AL-019 supplies Skill/SkillVersion/PracticeSession/AssessmentResult lifecycle refs.
2. AL-023 supplies internal memory consolidation, retrieval, spacing and controlled-forgetting refs.
3. AL-104/AL-200/AL-201 supply teaching episode, curriculum and conceptual diagnosis refs.
4. AL-214 supplies learning trajectory and route refs.
5. AL-216 supplies human learner retrieval and self-explanation evidence, separate from AL-023.
6. AL-230/AL-235 supply controlled strategy experiment and composition evidence where relevant.
7. AL-250 supplies transferability estimates and calibration.
8. AL-272-56 supplies capability/self-model interpretation.
9. AL-331 supplies valid assessment instruments, protocols, manifests, receipts and longitudinal comparability findings.
10. AL-337 supplies qualified outcome-to-improvement evidence where revisions are considered.
11. AL-329 supplies reliability/drift and delayed-outcome context.
12. AL-330 coordinates any governed model/knowledge revision and rollback.
13. AL-050/AL-074 provide canonical provenance and persistence.
14. AL-338 returns only a bounded longitudinal integrity audit and routes evidence gaps to the canonical owners.

**Итог:** AL-338 не пытается объявить разум обученным по одному удачному ответу. Он проверяет сохранение навыков во времени, различает retrieval failure и утрату знания, выявляет риск интерференции и требует измеримого, многомерного подтверждения переноса. Новое обучение должно дополнять ранее приобретённые компетенции, а не незаметно разрушать их.
