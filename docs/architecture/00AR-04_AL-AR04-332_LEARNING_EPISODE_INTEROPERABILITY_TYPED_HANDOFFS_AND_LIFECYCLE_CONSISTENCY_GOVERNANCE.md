# AL-AR04-332 — Learning Episode Interoperability, Typed Handoffs & Lifecycle Consistency Governance

**Идентификатор:** AL-AR04-332  
**Версия:** 1.0  
**Зрелость:** L1 — архитектурная спецификация и план валидации. Исполняемая реализация не заявляется.  
**База:** AL-AR04-331 — Capability Assessment Instrument Governance.  
**Нормативная константа:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Архитектурная константа:** одна Cognitive Identity, один когнитивный runtime, общий Working State, одна долговременная память и единая World Model.

## 1. Назначение

AL-332 определяет межалгоритмический контракт, связывающий уже существующие механизмы обучения IThink в один проверяемый жизненный цикл учебного эпизода.

Это **не новый алгоритм приобретения навыка, не планировщик учебной траектории, не алгоритм интервального повторения и не оценщик компетенции**. Эти функции уже принадлежат существующим владельцам. AL-332 устраняет архитектурный разрыв между ними: согласует идентичность эпизода, цель, scope, версии, разрешения, фактическое исполнение, handoff, частичные/прерванные состояния, provenance, idempotency и сведение свидетельств без потери истории.

### 1.1. Почему отдельный интеграционный контракт необходим

В IThink уже описаны:
- AL-019 — adaptive skill acquisition, curriculum, deliberate practice, retrieval/spaced practice, demonstrations, feedback, practice sessions and skill evidence;
- AL-214 — target-constrained learning trajectory planning/replanning, retrieval/spacing planning, practice/variation planning, retention/transfer checkpoints and learner consent;
- AL-216 — retrieval practice, generative self-explanation, delayed retrieval and evidence handoff to AL-019;
- AL-235 — strategy composition, compatibility, order, interference and evidence-bounded composition decisions;
- AL-230 — within-learner experiments and strategy efficacy evidence;
- AL-272-28 — competency acquisition planning and verified learning path;
- AL-272-56 — self-model and learning-outcome assessment;
- AL-331 — evaluation instrument governance and comparable assessment receipts.

AL-332 **не повторяет** ни один из этих алгоритмов. Он задаёт единый envelope и lifecycle contract, чтобы их независимые процедуры могли безопасно взаимодействовать, не создавая несовместимые session IDs, дублирующие планы и противоречивые статусы.

## 2. Архитектурная ответственность

### 2.1. AL-332 владеет — только интеграционной согласованностью

1. Read-only correlation view связывающий TeachingEpisode AL-104, LearningTrajectoryRecord AL-214, PracticeSession/ExecutionTrace AL-019, retrieval episode AL-216, strategy/experiment records AL-235/AL-230 и EvaluationManifest/EvaluationReceipt AL-331.
2. Проверкой typed handoff contract между существующими владельцами.
3. Проверкой непрерывности ссылок, версий, scope, consent и provenance при переходе между владельцами.
4. Сопоставлением planned refs с фактическими canonical execution events, без создания собственной записи исполнения.
5. Выявлением пропущенных, дублированных, осиротевших и конфликтующих ссылок.
6. Read-only реконструкцией межалгоритмической последовательности и отчётом о полноте lineage.
7. Выдачей interface-gap proposals владельцам, если требуемый идентификатор или атрибут отсутствует.
8. Проверкой того, что retry, cancellation, pause/resume и transaction semantics делегированы каноническому runtime/памяти.
9. Версионированием только собственного транспортного адаптера и conformance rules.

**Ограничение:** AL-332 не создаёт собственный LearningEpisode, episode state machine, session store, event ledger, dispatch queue, retry engine, cancellation controller, consent registry, practice record или evidence store. Состояние учебного эпизода принадлежит AL-104; состояние исполнения — AL-028; навыковые записи — AL-019; долговременная фиксация — AL-074.

### 2.2. AL-332 явно НЕ владеет

| Concern | Canonical owner | AL-332 role |
|---|---|---|
| TeachingEpisode, teaching actions, learner consent/autonomy, feedback, pedagogical pause/stop and teaching outcome | AL-104 | Reads canonical episode identity/status; checks continuity only |
| Knowledge packet, curriculum content, prerequisites and source-backed teaching material | AL-200 | Carries packet/version refs; never reconstructs or edits content |
| Learner conceptual diagnosis and repair hypotheses | AL-201 | Carries diagnosis refs and unresolved status |
| Skill identity, SkillVersion, SkillContract, PracticeSession, ExecutionTrace, FeedbackRecord and SkillEvidence | AL-019; registry/runtime substrate AL-073 | Carries canonical refs; never creates shadow session/evidence records |
| LearningTrajectoryRecord, route candidates, NextLearningActionProposal and pedagogical next-step proposal | AL-214 | Carries immutable trajectory/route refs; does not plan or replan |
| Internal experience-memory consolidation, retrieval, spacing and controlled forgetting | AL-023 | Carries schedule/history/evidence refs; does not select intervals |
| Human learner retrieval/self-explanation procedure and reconstruction evidence | AL-216 | Carries retrieval episode and reconstruction refs; does not replace AL-104 or AL-023 |
| Strategy composition, compatibility, sequencing, interaction hypotheses and CompositionExecutionTrace | AL-235 | Carries composition and execution-trace refs |
| Within-learner strategy experiments, outcomes, analysis and efficacy claims | AL-230 | Carries experiment/analysis refs; no causal reinterpretation |
| Competency acquisition path and promotion proposal | AL-272-28 | Carries path/stage refs; no promotion |
| Self-model and learning-outcome/capability interpretation | AL-272-56 | Publishes only typed evidence references to owner |
| AssessmentInstrument, AssessmentProtocol, EvaluationManifest and EvaluationReceipt | AL-331 | Carries validated receipt refs; no administration or rescoring |
| Runtime dispatch, ExecutionPacket, DeliveryReceipt, ExecutionEvent, retry, pause/resume, cancellation and compensation | AL-028; shared runtime identity/state AL-073 | Does not dispatch or own execution state |
| Planning scheduler and task-resource scheduling | AL-079 | Carries plan/schedule refs; no scheduling |
| Memory persistence, episode/event records, provenance graph, transactions and audit ledger | AL-074 | References canonical records; creates no second ledger |
| Provenance/evidence lifecycle and governed knowledge consolidation | AL-050 | References provenance/evidence records; no promotion or consolidation |
| Skill invocation and shared Working State | AL-073 | Uses stable task/WorkingState refs; no private AL-332 state |

### 2.3. Non-duplication rule

Before introducing a field, state transition or procedure, inspect the canonical owner schema and reuse its identifier and record. AL-332 may define a transport-only correlation wrapper, but the wrapper is not a new domain entity and is not persisted as a parallel canonical object.

If an existing owner lacks a required correlation field, AL-332 emits an interface-gap proposal to that owner. It does not create a shadow copy in its own schema.

### 2.4. Verified canonical contract map

| Existing contract / record | Owner | Verified interface facts | AL-332 integration rule |
|---|---|---|---|
| TeachingEpisode / TeachingEpisodeOutcome | AL-104 | Teaching governance owns teaching episodes, consent, safety, feedback, learning/assessment loop and stop conditions. | TeachingEpisode ID is the primary human-learning episode root whenever this pathway is active. AL-332 does not create a replacement root. |
| LearningTrajectoryRecord / NextLearningActionProposal / RouteContext | AL-214 | Route and target are planned here; AL-214 receives TeachingEpisodeOutcome, AL-019 competence evidence, AL-023 retrieval schedule and writes trajectory transaction through AL-074. | Carry trajectory and route-step refs, exact version and plan/actual deviation refs. |
| TeachingKnowledgePacket | AL-200 | AL-200 owns canonical knowledge retrieval, packet assembly, provenance, scope and curriculum proposal; AL-104 owns pedagogy. | Carry packet ID/version and source provenance refs; no copied content. |
| LearnerConceptDiagnosis | AL-201 | AL-201 owns local learner mental-model diagnosis and repair hypotheses. | Carry diagnosis ref, scope, status and unresolved hypotheses; no diagnosis in AL-332. |
| Skill / SkillVersion / SkillContract / PracticeSession / ExecutionTrace / FeedbackRecord / SkillEvidence | AL-019 | These entities and skill lifecycle events are already explicit; PracticeSession includes context, mode, attempt, hints, interventions, time, resources and result. | These are canonical practice and skill evidence records; no ExecutionAttestation replacement or duplicate practice record. |
| Retrieval reconstruction / feedback / delayed check | AL-216 | AL-216 owns human retrieval and self-explanation protocol; delayed checks route through AL-023 and AL-214; evidence handoff goes to AL-019. | AL-216 episode/attempt refs are evidence subevents under TeachingEpisode; do not treat AL-023 as human learner memory or AL-216 as internal memory storage. |
| Retrieval schedule / consolidation / forgetting | AL-023 | AL-023 owns IThink's internal experience-memory lifecycle and can supply retrieval/scheduling primitives; AL-214 consumes its schedule/history. | Carry AL-023 refs only where the internal-memory path is involved; human learning schedule remains governed through AL-104/AL-214. |
| StrategyComposition / CompositionExecutionTrace | AL-235 | Composition records include ordered components, execution trace and learner pause/stop events. | Carry the exact composition and execution trace refs, including deviations. |
| Strategy experiment and outcome | AL-230 | AL-230 defines learner strategy experiment design, outcome/assessment schedule, stopping rules and consent records; it returns evidence-bounded recommendations. | Carry protocol/run/outcome refs; do not label a strategy effective or causal. |
| EvaluationManifest / EvaluationReceipt | AL-331 | Instrument, protocol, run manifest, item-level results, deviations, uncertainty and owner publication are governed there. | Carry manifest/receipt refs; assessment remains distinct from practice. |
| ExecutionPacket / DispatchRecord / DeliveryReceipt / ExecutionEvent | AL-028 | Runtime owns dispatch, correlation IDs, idempotency, retries, pause/resume, cancellation and compensation. | AL-332 does not send commands. It validates links to AL-028 dispatch/attempt/event refs. |
| CognitiveTask / WorkingState | AL-073 | Shared cognitive runtime and task state provide stable task and working-state references. | Use shared task/WorkingState refs; no private AL-332 state or parallel executor. |
| EpisodeRecord / transaction / audit event | AL-074 | Memory fabric already contains event/episode store, provenance graph, transaction coordinator and audit/event ledger. | All persistence is through canonical AL-074 owner APIs; no AL-332 event store. |
| Provenance graph / evidence lifecycle | AL-050 | Provenance, claim/evidence links, applicability and lifecycle governance are explicit. | Use canonical provenance refs and owner decisions. |

### 2.5. Interface gaps requiring owner confirmation

The repository specifications establish domain ownership and many record fields, but do not yet establish a single, fully verified cross-document API schema for all IDs and event names. The following are open interface questions, not assumed missing implementations:

1. Does AL-104 TeachingEpisode expose a stable correlation ID accepted by AL-019 PracticeSession, AL-216 retrieval episodes and AL-331 EvaluationManifest?
2. Do AL-019 PracticeSession and AL-216 retrieval records carry a canonical parent TeachingEpisode ID, or only local task/attempt refs?
3. Does AL-028 ExecutionEvent preserve all canonical domain refs (PracticeSession, retrieval attempt, assessment run) without embedding domain payloads?
4. Which exact AL-074 API returns immutable event refs, transaction versions and read-only episode snapshots for AL-332 reconciliation?
5. Which AL-010/AL-028 idempotency contract is canonical for a pedagogical action initiated by AL-104?
6. Does AL-104 or AL-214 own the authoritative learner-visible pause/resume state when an activity is paused while an execution task is still running?
7. How are AL-023 internal-memory retrieval events distinguished from AL-216 human learner retrieval attempts in shared event taxonomies?
8. Which exact version pin links AL-235 composition and AL-230 experiment run to the AL-214 route snapshot and AL-104 TeachingEpisode?
9. How are delayed retention assessments linked back to the original TeachingEpisode without treating them as one uninterrupted execution session?
10. Which canonical owner issues owner acknowledgements for a teaching episode that spans several child procedures?

Until owners confirm these fields, AL-332 MUST treat them as unresolved, retain local canonical refs separately, and report a lineage gap. It must not mint a competing ID, state machine, event type or storage schema.

## 3. Research basis and engineering interpretation

### 3.1. Ruitenburg et al. (2026) — retrieval, distributed and interleaved practice in authentic classrooms

Ruitenburg, Goos, Lambert, Kirschner, Jarodzka & Camp (2026), *A Meta-Analysis of the Effectiveness and Boundary Conditions of Retrieval Practice, Distributed Practice, and Interleaved Practice in Authentic School Classrooms*, Educational Psychology Review 38, Article 137.  
DOI: https://doi.org/10.1007/s10648-026-10225-5  
Open access: https://link.springer.com/article/10.1007/s10648-026-10225-5

The three-level meta-analysis synthesizes 233 effect sizes from 53 studies (7,303 participants). It reports average effects for testing, spacing and interleaving, with moderators including knowledge type, post-test format, retention interval, interval/retention ratio and feedback timing. The authors conclude that the processes underlying each strategy must actually be elicited and that a context-dependent rather than one-size-fits-all approach is warranted.

**Engineering transfer:** cross-algorithm handoffs must preserve learning goal, task/knowledge type, retention horizon, practice format, feedback timing and actual fidelity. The integration layer must not convert evidence of average effects into a universal schedule.

**Limit:** authentic classroom evidence does not establish optimal parameters for IThink's symbolic algorithms, machine skills, autonomous software learning or every learner. AL-332 does not set interval values or claim that these effect sizes transfer directly.

### 3.2. Mawson & Kang (2025) — distributed practice in classroom learning

Mawson & Kang (2025), *The Distributed Practice Effect on Classroom Learning: A Meta-Analytic Review of Applied Research*, Behavioral Sciences 15(6), 771.  
DOI: https://doi.org/10.3390/bs15060771  
Open access: https://www.mdpi.com/2076-328X/15/6/771

The review reports a moderate average advantage for distributed over massed practice in its included applied classroom studies. It also notes the limitations of moderator analysis and the need to distinguish applied classroom evidence from decontextualized laboratory findings.

**Engineering transfer:** record the actual temporal distribution of practice and its deviations; a planned interval is not evidence that the interval occurred.

**Limit:** the meta-analytic average is not an interval prescription for a particular skill or system.

### 3.3. Individual differences in learning sequence (2025)

*The optimal sequence for learning can depend on one's strategy: An individual differences approach*, Learning and Individual Differences 120 (2025), 102684.  
DOI: https://doi.org/10.1016/j.lindif.2025.102684  
Open access: https://www.sciencedirect.com/science/article/pii/S1041608025000603

Three experiments report that the relative advantage of interleaving versus blocking can depend on whether participants rely on memorization or rule abstraction in the studied category-learning tasks.

**Engineering transfer:** AL-332 preserves the strategy and sequencing rationale chosen by AL-235/AL-214 and the context in which it was chosen. It never silently normalizes different strategies to one universal ordering.

**Limit:** the study used specific category-learning materials and does not establish a general fixed learner trait or a universal rule for all subject domains.

### 3.4. Synthesis

The research informs interface requirements, not ownership transfer:
- preserve the context needed to interpret an episode;
- preserve planned and actual execution separately;
- preserve the strategy, order, feedback and temporal facts that condition interpretation;
- preserve non-completion and deviations;
- route outcomes to the owner that can interpret them;
- never infer causal benefit from an unrandomized or non-comparable episode.

## 4. Terms

- **LearningEpisode:** bounded, traceable unit of learning activity linked to a canonical goal and owner.
- **EpisodeEnvelope:** cross-owner transport contract carrying references, constraints, versions and lifecycle metadata.
- **EpisodeRoot:** top-level identity for one user/system learning intention.
- **EpisodeSegment:** child activity owned by one canonical algorithm.
- **Handoff:** typed request/response between owners, preserving correlation and authority.
- **OwnerReceipt:** acknowledgement by a canonical owner that a handoff was accepted, rejected or deferred.
- **PlanSnapshot:** immutable reference to the exact trajectory/plan version used.
- **ExecutionAttestation:** evidence of what actually ran, by which owner/runtime and under which conditions.
- **EvidenceRef:** pointer to canonical evidence, not a copied evidence payload.
- **EpisodeLineage:** parent/child and causal/temporal relation between episode segments.
- **ConsentBinding:** reference to permission/consent valid for this exact activity, scope and time.
- **Deviation:** difference between planned and actual activity, including reason and impact.
- **Reconciliation:** comparison of owner receipts and actual events to determine lifecycle consistency, not epistemic truth.
- **IdempotencyKey:** stable key preventing duplicate execution/registration on retries.
- **CompensationRequest:** request to the owner to safely close or correct its own operation; not direct rollback authority for AL-332.

## 5. Logical integration projections

The following ten structures are read-only projections / transport DTOs, not new canonical domain records or physical tables. Every field must map to a canonical owner field or an explicitly marked unresolved interface question in §2.5. A projection may be assembled transiently in Working State; persistence and audit remain AL-074 responsibilities.

If a field cannot be mapped, its value is UNKNOWN/UNRESOLVED. It is not generated locally to make the projection appear complete.

### 5.1. LearningEpisodeEnvelope (transport-only correlation view)
- teaching_episode_ref (AL-104 when human teaching is involved), or canonical task/workflow ref when no teaching episode exists;
- root_episode_ref and parent_episode_ref only when supplied by the canonical owner; otherwise unresolved;
- segment_ref to the canonical AL-019/AL-216/AL-230/AL-235/AL-331/AL-028 record;
- objective_ref and canonical capability/skill refs;
- plan_ref and plan_version;
- learner/actor ref and consent_binding_ref from AL-104;
- scope, domain, context, modality and applicability refs;
- prerequisite refs and prerequisite-evidence refs;
- strategy/composition refs;
- target outcomes and scoring/evaluation refs;
- schedule_ref and planned interval refs from AL-214/AL-023;
- resource reservation/budget refs from the runtime/resource owner;
- safety/authorization refs from canonical owners;
- provenance refs, schema version and envelope digest.

### 5.2. EpisodeSegmentContractProjection
- segment_ref and canonical version;
- owning algorithm and procedure ID;
- typed input refs and required versions;
- preconditions/postconditions refs;
- expected canonical owner receipt/event refs;
- timeout, retry and cancellation contract refs owned by AL-028;
- resource/safety boundary refs;
- allowed side effects and owner;
- evidence output refs and completion criteria refs.

### 5.3. HandoffRequestProjection
- handoff/dispatch ref issued by AL-028 or source owner;
- canonical idempotency key and request digest refs, never minted by AL-332;
- episode/task/segment correlation refs;
- sender/recipient owner IDs;
- request type and schema version;
- exact input refs and version pins;
- authority/consent refs;
- requested action class;
- deadline and retry policy refs from canonical runtime;
- payload digest and provenance.

### 5.4. OwnerReceiptProjection
- canonical receipt/event ref;
- source owner and procedure version;
- source status without remapping it to a new owner state;
- reason and typed error refs;
- accepted scope and actual version pins;
- output refs;
- event_time and observed_time;
- integrity/provenance refs where supported.

### 5.5. EpisodeEventRef
- canonical event ref and source owner;
- canonical task/TeachingEpisode/segment correlation IDs where present;
- event type and event time;
- event version;
- source trace/provenance refs;
- causal/temporal relation;
- integrity and duplicate-detection fields from source ledger.

### 5.6. ExecutionAttestationProjection (read-only join)
- canonical AL-019 PracticeSession/ExecutionTrace refs and/or AL-028 ExecutionEvent/attempt refs;
- AL-104 TeachingEpisode and AL-214 route snapshot refs;
- actual action/order/time only when exposed by canonical source records;
- pause, hint, feedback and tool refs from their owning records;
- resource telemetry refs from runtime/resource owner;
- deviations computed as a read-only comparison;
- source owner, source version, event_time and observed_time.
No new execution attestation is written by AL-332.

### 5.7. EvidenceBundleRef
- evidence refs by type: exposure, retrieval, practice, feedback, independent execution, delayed retention, transfer, assessment;
- source owner and instrument refs;
- independence/assistance flags as reported by canonical evidence owners;
- task novelty and scope;
- timestamps and evidence maturity;
- unresolved contradictions and missing dimensions.

### 5.8. DeviationRecordProjection
- deviation ID generated only as transient report-local key, not canonical event ID;
- planned value and actual value refs;
- type: timing, sequence, task, prompt, hint, feedback, environment, tool, resource, consent, evaluator or other;
- reason, source and timestamp refs;
- impact on interpretation/comparability;
- owner responsible for interpretation;
- correction/compensation ref from owner.

### 5.9. EpisodeReconciliationReport
- TeachingEpisode/task and segment refs;
- expected owner sequence refs from canonical plans;
- observed handoffs and receipts;
- orphan/missing/duplicate refs;
- version/scope/consent consistency;
- partial completion map derived from source states;
- evidence lineage completeness;
- conflicts and unresolved state;
- routed owner actions as recommendations, not commands;
- report digest.

### 5.10. EpisodeClosureProjection (read-only)
- TeachingEpisode/task refs;
- observed canonical status refs from AL-104 and AL-028;
- completed/partial/failed child record refs;
- evidence refs and unresolved lineage gaps;
- owner acknowledgement refs only where canonical owner actually emits them;
- resume/cancel refs from AL-104/AL-028, never a locally minted token;
- closure timestamp and audit ref from canonical source.

## 6. Derived lifecycle consistency view — not a canonical state machine

AL-332 MUST NOT introduce a new canonical episode lifecycle. It computes a derived consistency view by observing the following independent owner states:

- AL-104: pedagogical TeachingEpisode state (consent, learner pause/stop, teaching outcome);
- AL-214: trajectory/route state (planned, revised, blocked, paused, abandoned, objective met/partial/retention pending/transfer pending);
- AL-019: skill/practice evidence and Skill lifecycle state;
- AL-216: retrieval/self-explanation attempt state (including partial, unresolved, paused or declined);
- AL-230: experiment state and stop reason;
- AL-028: execution task/attempt state (dispatch, delivery, running, pause/cancel acknowledgement, completion/unknown);
- AL-331: assessment run state (including NOT_RUN and invalid/partial outcomes);
- AL-074: persistence/transaction state.

The derived projection may report CONSISTENT, INCOMPLETE, CONFLICT, WAITING_FOR_OWNER, UNKNOWN or RECONCILIATION_REQUIRED. These are AL-332 report labels, not owner state transitions.

A pause or cancellation in one owner does not automatically imply a terminal state in another. AL-332 reports the discrepancy and routes it to the owner with authority. No dispatch, pause, cancellation, retry or resume command is issued by AL-332.

## 7. Algorithms AL332.01–AL332.36

### AL332.01 — Resolve canonical learning objective
Resolve objective, goal owner, skill/capability refs and current applicability from AL-214/AL-019/AL-272-28. Preserve original user/system intent. Missing owner → GOAL_OWNER_UNRESOLVED.

### AL332.02 — Resolve canonical episode reference
Use AL-104 TeachingEpisode ID for a human-learning pathway, or the existing AL-073/AL-028 task/workflow reference for a non-pedagogical pathway. Never mint a new root ID. If canonical cross-owner correlation is absent, return CORRELATION_REF_UNRESOLVED and open an interface-gap proposal.

### AL332.03 — Resolve domain record owner
Resolve exact record type and canonical owner: AL-104 teaching episode; AL-200 knowledge packet; AL-201 diagnosis; AL-214 trajectory; AL-019 practice/skill evidence; AL-216 human retrieval; AL-023 internal memory retrieval; AL-235 composition; AL-230 experiment; AL-331 assessment; AL-028 execution; AL-074 persistence. Unknown type → NO_CANONICAL_OWNER.

### AL332.04 — Bind exact plan snapshot
Bind the immutable plan/trajectory version and relevant route step. Any later plan change creates a new snapshot/segment relation, not silent mutation. Missing plan ref → PLAN_NOT_BOUND.

### AL332.05 — Validate envelope schema
Validate required fields, types, version pins, provenance and digest. Unknown optional fields are preserved or explicitly rejected by schema policy; never silently drop semantically meaningful fields.

### AL332.06 — Validate scope continuity
Compare objective, domain, task, environment, modality and applicability envelope across sender and recipient. Scope expansion requires the canonical owner to approve. Conflict → SCOPE_MISMATCH.

### AL332.07 — Verify consent and authorization lineage
Read the current consent/safety/authority decision from AL-104 and the execution permission decision from the canonical authority/runtime owner. AL-332 does not grant, renew, infer or revoke consent and does not authorize dispatch.

### AL332.08 — Validate prerequisites
Resolve prerequisite refs and evidence freshness from canonical owners. Distinguish missing evidence, failed prerequisite, expired evidence and unknown status. Never convert unknown to satisfied.

### AL332.09 — Bind strategy composition
Attach AL-235 composition and AL-214 route refs, including sequence, rationale, moderators and uncertainty. Do not choose or reorder strategy components.

### AL332.10 — Bind retrieval session
For retrieval/self-explanation segments, carry AL-216 session, cue, feedback, response mode and delayed-retrieval refs. Do not generate retrieval prompts or choose intervals.

### AL332.11 — Bind practice session
For deliberate practice, demonstration or skill execution, carry AL-019 PracticeSession/SkillVersion/contract refs. Do not create an alternate PracticeSession store.

### AL332.12 — Bind assessment protocol
Attach AL-331 instrument/protocol/manifest refs for evaluation. Ensure assessment is not confused with practice. Do not rescore outputs.

### AL332.13 — Verify resource reservation lineage
Read reservation and actual-usage refs from AL-028 and canonical resource owners. AL-332 does not reserve, allocate, release or optimize resources.

### AL332.14 — Validate typed handoff contract
Validate the existing AL-104/AL-028/owner handoff record for sender, recipient, canonical correlation refs, action type, schema version, permission and payload digest. AL-332 does not construct an executable request or duplicate ExecutionPacket.

### AL332.15 — Validate dispatch lineage
Do not dispatch. Read the canonical AL-028 DispatchRecord/ExecutionPacket/DeliveryReceipt/ExecutionEvent refs and verify that the pedagogical/learning owner authorized the action. Missing runtime or dispatch ref → DISPATCH_LINEAGE_UNRESOLVED.

### AL332.16 — Validate owner receipt
Check recipient identity, schema, handoff ID, accepted scope, version pins, status and output refs. Invalid receipt → RECEIPT_INVALID.

### AL332.17 — Verify canonical retry lineage
Use AL-010/AL-028 idempotency semantics and AL-074 transaction identity. AL-332 does not generate keys or retry commands. If canonical attempt/dispatch outcome is uncertain, report it and block any claim of completion; the runtime owner decides retry safety.

### AL332.18 — Reconcile planned and actual execution
Compare plan snapshot with ExecutionAttestation: order, task, timing, hints, feedback, tools, environment and resources. Record every deviation without rewriting the plan.

### AL332.19 — Preserve assistance level
Carry hints, demonstrations, scaffolding, external help and tool assistance. Assisted performance cannot be reclassified as independent merely because the final answer is correct.

### AL332.20 — Reconcile temporal facts
Record scheduled time, actual start/end, pause durations, inter-session interval and retention horizon. Actual interval is derived from actual timestamps, not the plan.

### AL332.21 — Preserve strategy and sequence
Ensure actual sequence maps to AL-235/AL-214 strategy version. Sequence drift is a deviation and may invalidate strategy-effect interpretation.

### AL332.22 — Route immediate feedback
Bind feedback record to the exact task, attempt, criterion and source. Ensure feedback is not mistaken for independent evidence of later retrieval.

### AL332.23 — Collect typed evidence references
Collect canonical refs for exposure, retrieval, practice, independent performance, feedback, delayed retention, transfer and assessment. No evidence payload is copied into AL-332.

### AL332.24 — Preserve evidence maturity
Distinguish planned, observed, self-reported, externally observed, independently assessed and validated evidence. Maturity changes only through canonical owner processes.

### AL332.25 — Detect evidence lineage gaps
Find missing links: goal→plan, plan→segment, segment→execution, execution→assessment, assessment→owner acknowledgement. Report gaps without fabricating intermediate events.

### AL332.26 — Reconcile partial completion
Represent each child segment separately. A partially completed root is not marked fully complete; completed child segments remain valid historical events.

### AL332.27 — Reconcile pause/resume state
Read pause/resume records from AL-104, AL-216, AL-230 and AL-028. Do not create resume tokens or issue resume commands. If pedagogical consent state and runtime execution state disagree, report PAUSE_RESUME_STATE_CONFLICT and route to the relevant owner.

### AL332.28 — Reconcile cancellation and uncertain outcomes
Read cancellation requests and acknowledgements from AL-104/AL-028. Do not send cancellation commands. Distinguish learner withdrawal/teaching stop from runtime cancellation confirmation. Unknown execution outcome remains UNKNOWN until AL-028 supplies authoritative evidence.

### AL332.29 — Handle owner failure and timeout
Distinguish transport failure, owner rejection, owner execution failure and unknown execution outcome. Retry only when owner contract guarantees idempotency or confirms no side effect.

### AL332.30 — Detect cross-owner conflicts
Detect inconsistent skill version, objective, route step, instrument, timestamps, scope, consent or status. Do not pick a winner by recency alone; route conflict to canonical owners.

### AL332.31 — Verify owner-side compensation lineage
Read any compensation request/result emitted by AL-028 or the original domain owner. AL-332 cannot create or execute compensation commands, reverse a practice, erase a learner response or mutate canonical evidence.

### AL332.32 — Reconstruct episode read-only
Build a timeline from canonical events and receipts; preserve event time vs observation time, missing events and uncertainty. Reconstruction never writes back into source ledgers.

### AL332.33 — Prepare owner-routed evidence index
Produce a read-only index of canonical evidence refs and the intended receiving owner. Actual publication must use that owner's existing interface or AL-074 transaction contract; AL-332 does not introduce a new evidence-publishing channel. Missing canonical acknowledgement remains unresolved.

### AL332.34 — Publish read-only integration completeness
Generate a reconciliation report only. Do not close or suspend TeachingEpisode or LearningTrajectoryRecord. AL-104 and AL-214 retain their respective terminal-state authority; AL-074 persists canonical owner events.

### AL332.35 — Version interface schemas
Use explicit schema versions and compatibility rules. Breaking change requires new schema version and migration contract; never reinterpret an old payload silently.

### AL332.36 — Audit integration conformance
Evaluate read-only contract fixtures for owner identity, canonical state ownership, correlation, version pins, idempotency evidence, provenance, consent lineage and evidence references. Conformance does not validate pedagogical effectiveness or capability.

## 8. Failure taxonomy and recovery

- `GOAL_OWNER_UNRESOLVED`: route to AL-214/AL-272-28 owner resolution.
- `EPISODE_ID_CONFLICT`: read canonical root, do not create another.
- `NO_CANONICAL_OWNER`: stop; request architecture ownership decision.
- `PLAN_NOT_BOUND`: no dispatch.
- `SCOPE_MISMATCH`: return to owner; no automatic widening.
- `AUTHORIZATION_MISMATCH`: block; request fresh permission.
- `PREREQUISITE_UNKNOWN`: wait or request evidence.
- `RESOURCE_UNAVAILABLE`: defer; no unapproved overcommit.
- `DISPATCH_UNAVAILABLE`: preserve request; no success claim.
- `RECEIPT_INVALID`: quarantine receipt.
- `HANDOFF_OUTCOME_UNKNOWN`: query owner before retry.
- `EXECUTION_DEVIATION`: preserve actual trace and request owner interpretation.
- `EVIDENCE_LINEAGE_GAP`: publish incomplete bundle and explicit gap.
- `OWNER_CONFLICT`: freeze dependent transition until reconciled.
- `CANCEL_OUTCOME_UNKNOWN`: prevent duplicate dispatch and retain uncertainty.
- `SCHEMA_INCOMPATIBLE`: stop handoff; request explicit adapter/version support.
- `OWNER_ACK_TIMEOUT`: pending; no implied approval.

Recovery never erases source events, changes a skill version, reclassifies assistance, modifies a schedule or promotes competence.

## 9. Invariants INV332-01–INV332-44

- **INV332-01:** AL-332 never mints a domain episode/root ID; it reuses canonical owner references.
- **INV332-02:** child segment correlation exists only where the canonical owner supplies the parent/root relation; otherwise the gap remains unresolved.
- **INV332-03:** every segment has exactly one canonical procedure owner.
- **INV332-04:** AL-332 creates no skill, competency or capability identity.
- **INV332-05:** AL-332 creates no independent learning schedule.
- **INV332-06:** plan snapshots are immutable and version-pinned.
- **INV332-07:** a plan is not evidence of execution.
- **INV332-08:** dispatch is owned by AL-028; AL-332 only reads dispatch lineage.
- **INV332-09:** transport delivery receipt is not execution start.
- **INV332-10:** execution is not successful learning.
- **INV332-11:** completed activity is not automatically retained competence.
- **INV332-12:** assessment receipts are not rescored by AL-332.
- **INV332-13:** learning trajectory and human learner's next-step proposal remain AL-214/AL-104; AL-023 owns IThink internal memory retrieval/spacing primitives.
- **INV332-14:** human learner retrieval/self-explanation procedure remains AL-216; AL-023 is not a substitute for human learner memory.
- **INV332-15:** skill acquisition/practice procedure remains AL-019 responsibility.
- **INV332-16:** strategy composition and interference remain AL-235 responsibility.
- **INV332-17:** strategy causal evaluation remains AL-230 responsibility.
- **INV332-18:** competency path and promotion proposal remain AL-272-28 responsibility.
- **INV332-19:** self-model and capability status remain AL-272-56 responsibility.
- **INV332-20:** instrument validity and comparability remain AL-331 responsibility.
- **INV332-21:** resource allocation remains AL-111/AL-046/AL-272-35 and AL-028 runtime reservation owners.
- **INV332-22:** canonical memory persistence, event/episode records and audit remain AL-074.
- **INV332-23:** provenance and trace remain AL-050/AL-130.
- **INV332-24:** every handoff has sender, recipient, type, schema version and correlation IDs.
- **INV332-25:** idempotency key binds to exact request digest.
- **INV332-26:** uncertain execution outcome is never blindly retried.
- **INV332-27:** consent and authorization are scope/time bound.
- **INV332-28:** scope expansion requires canonical owner approval.
- **INV332-29:** unknown prerequisite is not satisfied prerequisite.
- **INV332-30:** planned and actual timestamps are separate.
- **INV332-31:** actual interval is calculated from actual execution timestamps.
- **INV332-32:** planned and actual task sequence are separately preserved.
- **INV332-33:** hints, scaffolding and external assistance are explicit.
- **INV332-34:** assisted result is not independent evidence.
- **INV332-35:** partial child completion does not close all root segments.
- **INV332-36:** AL-332 never issues cancellation; AL-028 confirms execution cancellation and AL-104 owns pedagogical stop/withdrawal state.
- **INV332-37:** pause/resume validation is performed by AL-104/AL-028 owners; AL-332 only detects cross-owner inconsistency.
- **INV332-38:** source events are immutable; reconciliation is read-only.
- **INV332-39:** missing evidence lineage remains visible.
- **INV332-40:** owner conflict is not resolved by recency or aggregate score alone.
- **INV332-41:** compensation is requested from the operation owner; AL-332 has no rollback authority.
- **INV332-42:** schema evolution is explicit and versioned.
- **INV332-43:** AL-332 emits a read-only integration-completeness report and never closes canonical owner episodes.
- **INV332-44:** no operation claims consciousness, biological equivalence or achieved AGI.

## 10. Metrics

Integration quality only:
- handoff schema validity rate;
- owner receipt completeness;
- duplicate dispatch lineage detected from AL-028/AL-074 canonical records;
- unknown-outcome retry ambiguity detected and reported to AL-028;
- planned/actual deviation capture rate;
- episode lineage completeness;
- unresolved owner conflict count;
- orphan/duplicate event count;
- consent/scope mismatch block rate;
- partial/cancelled/paused state accuracy;
- owner acknowledgement latency, when exposed by the canonical owner;
- schema compatibility failures;
- resource reservation mismatch;
- reconstruction determinism.

These metrics do not measure learning efficacy, retention, intelligence or skill mastery.

## 11. EXP-243 / EXP-244 — validation and interface audit

EXP-243 defines 84 lifecycle/lineage scenarios T243-001–T243-084. All scenarios are NOT_STARTED. EXP-244 documents the cross-owner interface audit, corrected ownership map, confirmed contract facts and 48 additional scenarios T244-001–T244-048. EXP-244 documentary review is completed; owner/API confirmation is pending; all executable scenarios are NOT_RUN. Categories:
- canonical ownership and episode identity;
- immutable plan snapshot and schema validation;
- scope, consent, authorization and prerequisites;
- typed handoff, receipts and idempotent retries;
- execution attestation and actual-vs-planned reconciliation;
- hints, feedback and independence;
- temporal facts and sequence preservation;
- partial, pause, resume, cancellation and timeout;
- evidence lineage, maturity and owner acknowledgement;
- cross-owner conflict and compensation;
- read-only reconstruction and schema evolution;
- resource boundaries and forbidden authority escalation.

EXP-244 audit: `docs/experiments/244_AL332_CROSS_OWNER_INTERFACE_CONTRACT_AUDIT.md`. It confirms that AL-332 must remain a read-only integration projection and must not create canonical episode/session/event/dispatch state.

## 12. Maturity levels

- **L1:** specification, source review, owner mapping and validation plan.
- **L2:** contract schemas, deterministic validators and fixtures using mocked owner receipts.
- **L3:** read-only adapters to canonical owners; no autonomous learning execution or dispatch.
- **L4:** integration tests with real owner schemas and AL-028 runtime, idempotency evidence and recovery under failure.
- **L5:** production lifecycle governance with audited owner acknowledgements and bounded resource use.

L1 does not mean that IThink already implements a working learning runtime.

## 13. Implementation sequence

1. Freeze the corrected ownership map and request canonical owner acknowledgement from AL-104, AL-200, AL-201, AL-019, AL-214, AL-023, AL-216, AL-235, AL-230, AL-331, AL-028, AL-073, AL-074 and AL-050.
2. Inspect actual owner schemas and versioned API definitions before declaring any cross-owner field available.
3. Define transport-only DTO adapters pointing to existing owner IDs and immutable versions; do not create a new episode/session/event table.
4. Implement deterministic read-only schema/reference validation only after owners confirm the contracts.
5. Use mocked owner records for missing-link, duplicate-link and conflicting-version scenarios; no practice/dispatch actions.
6. Implement read-only reconciliation and timeline reconstruction through AL-074 snapshots/events.
7. Route consent and pause/stop authority to AL-104; execution cancellation/retry authority to AL-028.
8. Integrate one read-only owner adapter at a time behind explicit feature gates.
9. Validate partial, interrupted, resumed and failed episodes before production dispatch.
10. Resource accounting must use observed telemetry.
11. Do not run GitHub Actions/CI on intermediate specification steps.
12. `ITHINK_NO_SIMPLIFICATION = TRUE`: preserve assumptions, exceptions, negative outcomes, provenance, uncertainty and unresolved ownership.

## 14. Explicit non-goals

- no new skill or capability registry;
- no new scheduler, interval optimizer or practice policy;
- no retrieval/self-explanation implementation;
- no new learner profile or memory store;
- no scoring, evaluation or competency promotion;
- no causal interpretation of learning outcomes;
- no direct model, code, policy or canonical-memory modification;
- no independent internal agents;
- no claims of consciousness or AGI.
