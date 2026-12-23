# EXP-244 — AL-332 Cross-Owner Interface Contract Audit

**Статус:** SPEC_REVIEW_COMPLETED / OWNER_CONFIRMATION_PENDING / NOT_EXECUTED  
**Связь:** AL-AR04-332, EXP-243, AL-AR04-019, 023, 028, 050, 073, 074, 104, 200, 201, 214, 216, 230, 235, 272-28, 272-56, 331.  
**Назначение:** проверить реальные границы владения и обнаружить интерфейсные разрывы до проектирования адаптеров.

## 1. Область и метод аудита

Проведено чтение актуальных архитектурных спецификаций в одной и той же ветке репозитория `al-ar04-332-learning-episode-interoperability-governance`. Проверялись:
- назначение и явные границы владения;
- канонические сущности и логические записи;
- входные/выходные контракты между алгоритмами;
- владельцы идентичности, жизненного цикла, исполнения, памяти, согласия и evidence;
- потенциальные дубликаты, которые AL-332 мог бы создать при буквальном внедрении первоначальной версии.

Это **документальный архитектурный аудит**, не проверка программных API, схем SQL, реальных runtime payloads или работающего поведения. Отсутствие поля в прочитанном фрагменте не считается доказательством отсутствия поля в реализации.

## 2. Главный результат: границы владения скорректированы

Первоначальная версия AL-332 слишком широко описывала собственную идентичность учебного эпизода и его lifecycle. В репозитории уже есть владельцы этих функций:

1. **AL-104** — TeachingEpisode, teaching actions, педагогические решения, learner consent/autonomy, feedback, safety и stop/pause.
2. **AL-214** — LearningTrajectoryRecord, route candidates, next learning action proposal; принимает TeachingEpisodeOutcome, AL-019 competence evidence и AL-023 retrieval schedule; сохраняет trajectory через AL-074.
3. **AL-019** — Skill, SkillVersion, SkillContract, PracticeSession, ExecutionTrace, DemonstrationRecord, FeedbackRecord, ErrorRecord, SkillEvidence, AssessmentResult и skill lifecycle events.
4. **AL-216** — человеческая retrieval practice и generative self-explanation, реконструкция ученика и evidence handoff в AL-019; delayed checks используют AL-023/AL-214.
5. **AL-023** — внутренняя память IThink: consolidation, retrieval, spacing and controlled forgetting. Не является памятью внешнего ученика.
6. **AL-028** — runtime dispatch, ExecutionPacket, DispatchRecord, DeliveryReceipt, ExecutionEvent, idempotency, retry, pause/resume, cancellation, compensation and execution state.
7. **AL-073** — единая Cognitive Identity, shared runtime, CognitiveTask и WorkingState.
8. **AL-074** — долговременная память, episode/event store, provenance graph, transactions and audit ledger.
9. **AL-200 / AL-201** — TeachingKnowledgePacket and curriculum assembly / learner conceptual diagnosis.
10. **AL-230 / AL-235 / AL-331** — strategy experiments and outcomes / strategy composition and CompositionExecutionTrace / evaluation instruments, manifests and receipts.
11. **AL-050** — provenance, evidence lifecycle, applicability and governed consolidation.

**Вывод:** AL-332 не должен владеть новым canonical LearningEpisode, episode state machine, PracticeSession, ExecutionAttestation, dispatch queue, retry engine, cancellation controller, consent registry, event ledger или evidence store.

Исправленная роль AL-332 — **read-only cross-owner correlation, contract conformance, lineage-gap detection and reconciliation report**. TeachingEpisode AL-104 является корнем human-learning pathway, когда он существует. Для других путей используются существующие CognitiveTask/workflow refs AL-073/AL-028. AL-332 не генерирует новые доменные IDs.

## 3. Проверенная матрица владельцев

| Record / domain | Canonical owner | What the repository already specifies | AL-332 may do |
|---|---|---|---|
| TeachingEpisode / TeachingEpisodeOutcome | AL-104 | Teaching loop, learner state, consent, safety, feedback, delayed retrieval and stop conditions | Read refs/status; correlate only |
| LearningTrajectoryRecord / RouteContext / NextLearningActionProposal | AL-214 | Target graph, route candidates, learner state snapshot, trajectory transaction, route revision | Pin and compare route refs; no replanning |
| TeachingKnowledgePacket | AL-200 | Canonical retrieval, provenance, scope, curriculum proposal, pedagogical handoff to AL-104 | Carry packet/version refs |
| LearnerConceptDiagnosis | AL-201 | Misconception hypotheses, conceptual repair and unresolved diagnosis | Carry diagnosis refs |
| Skill / SkillVersion / SkillContract | AL-019 | Versioned skill identity, contract and lifecycle | Carry refs |
| PracticeSession / ExecutionTrace | AL-019 | Context, mode, attempt, hints, interventions, time, resources, result and trace | Read refs and compare against plan |
| FeedbackRecord / SkillEvidence / AssessmentResult | AL-019 | Feedback provenance, evidence independence, quality, conditions, reproducibility and negative results | Carry refs; no scoring |
| Human retrieval/self-explanation episode | AL-216 | Cue, unaided reconstruction, explanation, feedback, application, delayed check, partial/paused/declined states | Carry refs; no human-memory store |
| Internal experience retrieval/spacing | AL-023 | Consolidation, retrieval, forgetting governance and schedule primitives | Carry refs only in internal-memory pathway |
| StrategyComposition / CompositionExecutionTrace | AL-235 | Ordered components, branch conditions, transition rules, execution trace, learner pause/stop events | Carry refs; no composition decisions |
| Strategy experiment / outcome | AL-230 | Experiment plan, outcomes, assessment schedule, stop rules, consent record, analysis | Carry refs; no causal reinterpretation |
| EvaluationInstrument / Protocol / Manifest / Receipt | AL-331 | Construct mapping, protocol, run manifest, item outcomes, uncertainty, comparability and publication | Carry refs; no administration/rescoring |
| DispatchRecord / ExecutionPacket / DeliveryReceipt / ExecutionEvent | AL-028 | Dispatch, correlation IDs, idempotency, retry, pause/resume, cancellation and compensation | Read refs; no command |
| CognitiveTask / WorkingState | AL-073 | Shared cognitive identity, task and working state | Reuse refs; no private state |
| Episode/event record / transaction / audit | AL-074 | Canonical event/episode stores, provenance graph, transactions, audit ledger | Read snapshots and refs |
| Provenance / evidence lifecycle | AL-050 | Claim/evidence links, applicability, contradiction and lifecycle governance | Reference canonical records |

## 4. Data-ownership correction

| AL-332 proposed structure | Decision after audit |
|---|---|
| LearningEpisodeEnvelope | Keep as transient transport-only correlation view. Use TeachingEpisode/task IDs from canonical owner. |
| EpisodeSegmentContract | Projection of existing owner task/procedure contract, not a new canonical contract. |
| HandoffRequest | Projection of existing owner/runtime handoff; AL-028 owns dispatch record and ExecutionPacket. |
| OwnerReceipt | Projection of canonical DeliveryReceipt/ExecutionEvent/owner acknowledgement. |
| EpisodeEventRef | Valid as a typed reference to AL-074/owner event. No new event ledger. |
| ExecutionAttestation | Rename/restrict to read-only join of AL-019 PracticeSession/ExecutionTrace and AL-028 events. Never persist as new evidence. |
| EvidenceBundleRef | Index of canonical evidence refs only. No copied payload or independent maturity decision. |
| DeviationRecord | Transient comparison result; no canonical event ID unless source owner supplies one. |
| EpisodeReconciliationReport | AL-332-owned report artifact, derived read-only from source records. |
| EpisodeClosureRecord | Replace with read-only closure projection. AL-104/AL-214/AL-028 own their respective terminal states. |

## 5. Confirmed interface facts and unresolved questions

### 5.1 Confirmed from repository documents

- AL-214 explicitly receives TeachingEpisodeOutcome from AL-104, competence evidence from AL-019 and retrieval schedule/evidence from AL-023.
- AL-214 sends NextLearningActionProposal and RouteContext to AL-104; it commits LearningTrajectoryRecord through AL-074.
- AL-216 explicitly distinguishes canonical knowledge, learner reconstruction and learning evidence; it hands evidence to AL-019 and schedules delayed checks through AL-023/AL-214.
- AL-019 explicitly defines PracticeSession, ExecutionTrace and SkillEvidence; a practice session stores context, mode, attempt, hints, interventions, time, resources and result.
- AL-028 explicitly owns dispatch records, execution packets, delivery receipts, execution events, idempotency, retries, pause/resume, cancellation and compensation.
- AL-073 explicitly defines CognitiveTask and WorkingState.
- AL-074 explicitly defines event/episode storage, provenance graph, transactions and audit ledger.
- AL-331 explicitly publishes validated EvaluationReceipt references to canonical owners; it does not change capability status.
- AL-200 explicitly owns TeachingKnowledgePacket and hands it to AL-104; AL-104 owns pedagogical control.
- AL-230 and AL-235 define their own experiment/composition evidence and stop/sequence records.

### 5.2 Open questions — owner confirmation required

These questions are not evidence that the implementation is missing; the architecture documents alone do not prove the actual API wiring:

1. Does TeachingEpisode expose one stable ID accepted by PracticeSession, retrieval episode and EvaluationManifest?
2. Do PracticeSession and AL-216 retrieval records contain parent TeachingEpisode ID or only task/attempt refs?
3. Does AL-028 ExecutionEvent preserve domain refs to PracticeSession, retrieval attempt and assessment run?
4. Which AL-074 API returns immutable event refs, transaction versions and read-only episode snapshots?
5. Which exact AL-010/AL-028 idempotency contract is used when AL-104 initiates a pedagogical action?
6. Who owns learner-visible pause/resume when TeachingEpisode is paused but an AL-028 execution task is still running?
7. How are AL-023 internal-memory retrieval events distinguished from AL-216 human learner retrieval attempts in shared event taxonomies?
8. Which exact version pin links AL-235 composition and AL-230 experiment run to the AL-214 route snapshot and AL-104 TeachingEpisode?
9. How are delayed retention assessments linked to the original TeachingEpisode without merging them into one uninterrupted execution session?
10. Which owner emits the final acknowledgement for a teaching episode spanning multiple canonical procedures?

## 6. Required integration rules

1. **No synthetic canonical identity:** never mint an episode, session, event or attempt ID in AL-332.
2. **No state authority transfer:** AL-104 owns pedagogical state; AL-214 owns trajectory state; AL-028 owns runtime execution state; AL-074 owns persistence/transaction state.
3. **No direct dispatch:** AL-332 is read-only. Any execution must be authorized and dispatched through AL-104/AL-028.
4. **No duplicated persistence:** no AL-332 SQL table for episodes, sessions, events, evidence, receipts or retries.
5. **No payload copying:** retain stable refs, version pins, hashes and provenance, subject to ACL.
6. **No false lifecycle flattening:** a teaching episode can be paused while a runtime attempt is still cancelling; preserve both states and report conflict.
7. **No conflation of human and machine memory:** AL-216 human learner retrieval is not AL-023 IThink internal memory retrieval.
8. **No implied evidence:** scheduled practice is not execution; execution is not mastery; assessment receipt is not causal strategy efficacy.
9. **No guessed schema:** unknown field or API remains unresolved until owner confirms it.
10. **No owner bypass:** interface gaps return to the canonical owner for amendment, not to an AL-332 shadow schema.

## 7. Contract audit scenarios T244-001–T244-048

All scenarios are NOT_RUN.

### Ownership and identity
1. T244-001: Human learning pathway has TeachingEpisode ID — AL-332 reuses it.
2. T244-002: No TeachingEpisode exists — use canonical CognitiveTask/workflow ref, do not mint ID.
3. T244-003: Two candidate roots conflict — report unresolved, no recency-based winner.
4. T244-004: Parent correlation absent in source record — report lineage gap.
5. T244-005: AL-332 attempts to create PracticeSession — authority violation.
6. T244-006: AL-332 attempts to create event/episode table — architecture violation.

### Owner boundary
7. T244-007: TeachingEpisode stop and runtime still RUNNING — preserve both states.
8. T244-008: AL-028 dispatch receipt exists without execution event — do not report execution.
9. T244-009: AL-019 PracticeSession has hints/interventions — preserve assistance refs.
10. T244-010: AL-216 retrieval attempt is linked to AL-023 schedule — preserve both distinct owners.
11. T244-011: AL-023 internal memory event appears as human retrieval — reject semantic conflation.
12. T244-012: AL-331 receipt is NOT_RUN — do not classify as failed learner competence.
13. T244-013: AL-230 experiment stops for safety — no efficacy claim.
14. T244-014: AL-235 composition sequence differs from route plan — record deviation, no reorder.

### Schema and version lineage
15. T244-015: AL-214 route version changes — preserve pinned original.
16. T244-016: AL-019 SkillVersion changes mid-path — retain both version refs and scope.
17. T244-017: AL-200 TeachingKnowledgePacket source revision changes — do not mutate old packet ref.
18. T244-018: AL-331 instrument version changes — comparability belongs to AL-331.
19. T244-019: AL-028 ExecutionPacket schema differs — reject incompatible adapter.
20. T244-020: Unknown optional field — apply declared schema compatibility, never silently drop meaningful data.
21. T244-021: Unknown mandatory field — report schema incompatibility.
22. T244-022: Hash/digest mismatch — quarantine the projection.

### Consent, pause, cancellation and retries
23. T244-023: AL-104 consent withdrawn — no new teaching action may be inferred as permitted.
24. T244-024: AL-028 cancellation pending — AL-332 must not report cancelled.
25. T244-025: AL-028 cancellation confirmed but AL-104 still active — report cross-owner conflict.
26. T244-026: AL-104 paused but AL-028 task running — preserve both states.
27. T244-027: Retry outcome unknown — defer to AL-028/AL-010; no AL-332 retry.
28. T244-028: Duplicate delivery shares canonical idempotency key — inspect AL-028/AL-074 record, do not mint new key.
29. T244-029: Learner declines retrieval — AL-216/AL-104 state preserved; no automatic restart.
30. T244-030: Resume requested after consent expiry — AL-104 must reauthorize before action.

### Evidence and lineage
31. T244-031: Practice exists without independent assessment — no mastery inference.
32. T244-032: Assessment receipt has no linked practice — report incomplete lineage.
33. T244-033: Delayed retention event occurs later — link to original objective without merging execution sessions.
34. T244-034: Evidence payload contains sensitive content — use permitted refs/ACL, do not copy payload.
35. T244-035: Event source owner missing — quarantine orphan ref.
36. T244-036: Event time and observed time differ — preserve both.
37. T244-037: Evidence version superseded — retain original historical ref and current relation.
38. T244-038: Two owners disagree on scope — unresolved conflict, no automatic merge.

### Persistence and reconstruction
39. T244-039: AL-074 snapshot incomplete — report incomplete reconstruction.
40. T244-040: Transaction commit pending — do not report durable persistence.
41. T244-041: Duplicate event ref — preserve source idempotency semantics.
42. T244-042: Revoked source evidence — report lifecycle status from AL-050/AL-074.
43. T244-043: ACL denies one source — report partial view, do not bypass access.
44. T244-044: Reconstruction repeated against same immutable snapshot — deterministic output expected.
45. T244-045: New owner schema version — adapter compatibility must be explicit.
46. T244-046: Owner API unavailable — UNKNOWN, not empty.
47. T244-047: Owner acknowledgement absent — pending/unresolved, not approved.
48. T244-048: All links consistent — report integration consistency only, never competence or learning efficacy.

## 8. Acceptance criteria

- AL-332 has no canonical episode/session/event/receipt/consent/retry/dispatch state ownership.
- Every displayed identity and status maps to a canonical owner source.
- Missing cross-owner IDs are visible as unresolved lineage gaps.
- AL-104, AL-019, AL-023, AL-028 and AL-074 authority boundaries are preserved.
- Human learner memory and IThink internal memory are not conflated.
- No direct dispatch, cancellation, retry, scheduling, scoring or memory write occurs.
- A read-only report can be reconstructed from pinned owner snapshots.
- No source evidence or negative result is discarded.

## 9. Audit result and maturity

**Documentary architecture review:** COMPLETED for the files listed in this plan.  
**Ownership corrections:** incorporated into AL-332 specification.  
**Owner/API confirmation:** PENDING.  
**Runtime/API inspection:** NOT PERFORMED.  
**SQL schema inspection:** NOT PERFORMED.  
**Implementation:** NOT_IMPLEMENTED.  
**Fixtures/tests/benchmarks:** NOT_RUN.  
**Independent review:** NOT_STARTED.  
**GitHub Actions/CI:** NOT RUN.

This audit establishes a better architecture boundary; it does not establish that the cross-owner interfaces already work in code.
