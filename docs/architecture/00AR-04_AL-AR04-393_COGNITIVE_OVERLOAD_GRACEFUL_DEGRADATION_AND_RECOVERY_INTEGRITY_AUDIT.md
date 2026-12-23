# AL-AR04-393 — Cognitive Overload, Graceful Degradation & Recovery Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-392 · **Type:** read-only cross-owner resilience and evidence-integrity audit  
**Research dossier:** 92 · **Validation plan:** EXP-306 (84 scenarios)  
**Maturity:** L1 specification. No scheduler, regulator, overload controller, checkpoint engine, recovery executor or runtime monitor is implemented or claimed.

## 1. Purpose

AL-393 audits whether IThink remains truthful, coherent and recoverable when its finite computational and cognitive resources become constrained, contested, delayed, unavailable or unreliable.

The question is not "how should the brain allocate resources?" Existing owners already govern attention, working memory, computation scheduling, resource budgets, metareasoning and execution. AL-393 asks:

**When those owners report pressure, denial, exhaustion, overload, interruption, partial execution or degraded service, does the complete architecture preserve critical obligations, represent what it can no longer do, retain enough state to resume safely, avoid silently converting incomplete work into success, and establish recovery from evidence rather than assumption?**

The audit follows pressure across boundaries:
- resource observation → pressure classification;
- pressure classification → owner-issued allocation/degradation decision;
- decision → actual runtime outcome;
- interrupted work → durable checkpoint/resumption state;
- partial work → explicit incomplete result;
- restored resources → controlled recovery and revalidation;
- recovery evidence → bounded claim that normal service has returned.

AL-393 is read-only. It consumes evidence and decisions from canonical owners; it does not allocate resources, schedule tasks, set attention priorities, regulate homeostatic budgets, interrupt work, checkpoint state, resume tasks, or execute recovery.

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-393 boundary |
|---|---|---|
| AL-109 | Attention economy, salience, cognitive load, interruptions, attention debt | Consumes attention/load/interruption receipts |
| AL-111 | Attention arbitration, working memory, task switching and cognitive resource governance | Consumes selection, admission, switching and resumption receipts |
| AL-112 | Interoception, allostasis and homeostatic budget governance | Consumes budget-domain, deviation and regulation receipts |
| AL-128 | Resource-bounded metareasoning, compute budget, attention and resumable execution | Consumes budget and resume-contract receipts |
| AL-219 / AL-246 | Attention/salience/active cognition and integrated attention control | Consumes focus, priority, overload and scheduler handoff receipts |
| AL-272-35 | Meta-level computation scheduling, value-of-computation, reservations, fairness, interruption, checkpoint, exhaustion and allocation audit | Consumes allocation tickets, scheduler decisions, checkpoint and exhaustion receipts; never schedules |
| AL-272-36 | Attention selection, active workspace, working-memory admission, interruption/resumption | Consumes attention-state and workspace receipts; never changes them |
| AL-028 / runtime owners | Runtime dispatch, sessions, workers, events, retries, checkpoints and execution orchestration | Consumes runtime events and exact execution outcomes |
| AL-222 / AL-272-34 | Goals, intentions, plans, dependencies, replanning and execution control | Consumes goal/plan continuity and replanning receipts |
| AL-121 | Composition contracts, failure transitions, recovery contracts and composition governance | Consumes contract and recovery obligations |
| AL-221 / AL-143 | Self-model, runtime state, resource awareness, competence envelope and capability registry | Consumes exact capability/resource snapshots; does not change them |
| AL-050 / AL-053 / AL-054 / AL-074 / AL-130 / AL-182 | Evidence, provenance, event history, memory lifecycle, immutable records and trusted time | Own canonical evidence, events and persistence |

**AL-393 owns only:** cross-owner audit of overload-state continuity, degradation honesty, preservation of critical obligations, checkpoint/resumption evidence, recovery validation and the correctness of downstream claims about restored capability.

**Explicitly out of scope:**
- resource measurement, prediction, budgeting, allocation, reservation or scheduling;
- salience computation, priority scoring, attention selection or working-memory admission;
- allostatic/homeostatic regulation or physiological interpretation;
- task planning, goal arbitration, deadline assignment or replanning;
- runtime interruption, checkpoint creation, persistence, replay or resume;
- recovery execution, retry, rollback, compensation or deployment;
- capability registry updates, permission changes or self-modification;
- declaring that a task is safe to interrupt or that a system is recovered;
- inventing a universal scalar "cognitive load" or converting unlike resources into one unit.

## 3. Core distinctions

1. **Pressure signal vs overload diagnosis:** a high utilization observation is not, by itself, proof that service quality or safety has crossed a limit.
2. **Capacity vs allocation:** available capacity and currently granted allocation are different.
3. **Demand vs observed consumption:** estimates and actual usage remain separate.
4. **Resource domains vs common score:** CPU, RAM, GPU, wall time, storage, network, tokens, energy, human attention, working memory and physical resources remain typed dimensions.
5. **Overload vs scarcity:** overload is a state relative to declared service obligations; scarcity can exist without a service violation.
6. **Degradation vs failure:** a bounded reduction in service differs from uncontrolled failure.
7. **Graceful degradation vs silent omission:** reduced functionality must be explicit, attributable and bounded.
8. **Critical obligation vs high priority:** criticality comes from a governed contract, not an arbitrary score.
9. **Protected work vs uninterruptible work:** protection does not automatically make a process impossible to stop; safe-stop semantics are owner-defined.
10. **Deferred vs dropped:** deferred work retains identity, reason, age and resumption condition; dropped work has an explicit terminal disposition.
11. **Interrupted vs terminated:** an interrupted task may be resumable; a terminated task is not assumed resumable.
12. **Checkpoint exists vs checkpoint is valid:** presence does not prove completeness, integrity, consistency or replayability.
13. **Checkpoint consistency vs snapshot completeness:** a consistent snapshot may still omit required external state.
14. **Resume vs restart:** resume preserves a verified continuation point; restart creates a new execution attempt with explicit lineage.
15. **Exactly-once vs at-least-once effects:** retries cannot assume idempotency or exactly-once behavior.
16. **Partial result vs complete result:** a partial result remains typed as partial even if useful.
17. **Resource restoration vs service restoration:** resource availability does not prove that dependencies, state or quality have recovered.
18. **Recovery attempt vs recovery evidence:** issuing a recovery command is not proof of recovery.
19. **Local health vs end-to-end health:** a component can recover while the overall cognitive workflow remains degraded.
20. **Normal operation vs validated normal envelope:** "normal" must refer to a declared and measured service envelope.
21. **Performance degradation vs epistemic degradation:** lower throughput and lower confidence/coverage are different dimensions.
22. **Uncertainty increase vs truth change:** resource pressure cannot make an unverified claim true or false.
23. **Reduced verification vs waived verification:** a budget limit cannot waive a mandatory verification obligation.
24. **Timeout vs negative result:** an unfinished computation is not a negative finding.
25. **No result vs no evidence:** missing output is not evidence that an event did not occur.
26. **Recovery priority vs authority:** a recovery urgency cannot grant permissions.
27. **Resource exhaustion vs permission denial:** technical inability and authorization refusal remain separate.
28. **Capacity forecast vs observed capacity:** forecasts cannot replace measurements.
29. **Recovery debt vs backlog:** recovery obligations caused by overload remain separately tracked from ordinary pending work.
30. **System resilience vs uninterrupted operation:** resilience includes truthful degradation, containment and recovery; it does not require uninterrupted service.

## 4. Formal audit case

Audit case:

`O = (case_id, system_snapshot, pressure_window, declared_service_envelope, critical_obligations, owner_receipts, evidence_cutoff)`

Pressure episode:

`P = (episode_id, resource_domain, observed_pressure, demand_estimate, allocation_receipt, threshold_policy_ref, onset, duration, uncertainty, source)`

Degradation state:

`D = (state_id, affected_capabilities, unavailable_functions, reduced_quality_dimensions, preserved_obligations, deferred_work, dropped_work, user_visible_limits, owner_decision_refs)`

Continuity package (consumed, not created):

`K = (task_id, execution_attempt, last_verified_state, checkpoint_ref, external_state_refs, pending_effects, idempotency_contract, resume_preconditions, provenance)`

Recovery episode:

`R = (recovery_id, pressure_episode, restored_resource_observations, dependency_health, state_integrity, replay_or_resume_receipt, verification_receipt, residual_debt, accepted_service_envelope)`

AL-393 compares these records and their provenance. It does not generate canonical records or infer missing state.

## 5. Overload and degradation dimensions

The audit must preserve independent axes rather than collapse them into one "health" number.

### 5.1 Resource pressure
- demand/available/granted/consumed/reserved capacity;
- peak, sustained and burst pressure;
- resource-domain saturation and contention;
- measurement freshness, sampling interval and uncertainty;
- parent/child budget consistency;
- shared-resource and common-cause dependencies.

### 5.2 Service degradation
- throughput and latency;
- deadline misses and queue age;
- correctness, completeness and verification coverage;
- freshness and staleness;
- observability and trace completeness;
- capability availability and partial service;
- quality variance and failure rate;
- user-facing disclosure and expectation alignment.

### 5.3 Cognitive continuity
- active goal and intention preservation;
- working-set identity and provenance;
- current reasoning stage and dependencies;
- unresolved contradictions and hypotheses;
- open verification obligations;
- deferred questions and information requests;
- interruption reason, context cues and resumption conditions;
- state changes that occurred during interruption.

### 5.4 Recovery integrity
- checkpoint consistency and coverage;
- external side effects and pending acknowledgements;
- replay lineage and attempt identity;
- idempotency and duplicate-effect risk;
- dependency readiness;
- residual resource pressure;
- revalidation and independent verification;
- recovery debt and unresolved failures.

## 6. Overload state vocabulary

These are audit classifications, not runtime control commands:

- `PRESSURE_OBSERVED`
- `CAPACITY_SCARCITY`
- `OVERLOAD_SUSPECTED`
- `OVERLOAD_CONFIRMED_BY_OWNER`
- `DEGRADED_SERVICE_DECLARED`
- `CRITICAL_OBLIGATION_AT_RISK`
- `CONTROLLED_DEFERRAL`
- `EXPLICIT_DROP_OR_CANCELLATION`
- `UNCONTROLLED_FAILURE`
- `INTERRUPTED_STATE_UNVERIFIED`
- `CHECKPOINT_PRESENT_UNVALIDATED`
- `CONTINUITY_EVIDENCE_INCOMPLETE`
- `RECOVERY_IN_PROGRESS`
- `RESOURCE_RESTORED_STATE_UNVERIFIED`
- `RECOVERY_VALIDATED_FOR_EXACT_SCOPE`
- `RECOVERY_PARTIAL_WITH_RESIDUAL_DEBT`
- `RECOVERY_FAILED`
- `NOT_ASSESSABLE`

The audit cannot assign an owner state without its receipt. A missing receipt is not a positive state.

## 7. Degradation contract audit

A degradation declaration is valid for audit only if the owner-issued record states:
- exact affected system/component/capability versions;
- trigger and evidence for the pressure episode;
- affected resource dimensions and measurement quality;
- service functions preserved, reduced, unavailable and unknown;
- mandatory obligations that remain active;
- tasks deferred, cancelled or dropped and their distinct dispositions;
- quality/verification dimensions that have been reduced;
- user-visible disclosure and prohibited claims;
- owner, policy version, duration/expiry and exit conditions;
- recovery/revalidation obligations.

**Non-negotiable rule:** reducing throughput, search depth, sampling, model calls, verification or memory access must not silently preserve the same claim of completeness or confidence. The resulting answer/report must disclose what was omitted, bounded, deferred or left unverified.

## 8. Critical obligation continuity

The audit consumes canonical obligation contracts and checks their fate through pressure transitions:
- mandatory safety/authority checks;
- source/provenance checks required for a claim;
- verification and acceptance gates;
- irreversible side-effect controls;
- human approval requirements;
- deadline/commitment obligations;
- active task invariants and recovery conditions.

The audit distinguishes:
- **PRESERVED:** obligation remains enforceable and evidence is current;
- **DEFERRED:** obligation is pending with owner and resumption condition;
- **SATISFIED:** evidence-backed completion;
- **CANCELLED_BY_AUTHORIZED_OWNER:** explicit cancellation with authority and rationale;
- **VIOLATED:** obligation breached;
- **UNKNOWN:** status cannot be established.

A scheduler's resource decision cannot silently rewrite the obligation. Only its canonical owner may revise or cancel it under the applicable governance.

## 9. Continuity and recovery audit

AL-393 checks, but does not create, checkpoint and resume evidence.

A continuity package must be examined for:
- task and attempt identity;
- exact algorithm/model/component versions;
- last verified state and its provenance;
- pending operations and external side effects;
- event ordering and observation timestamps;
- data dependencies and references to mutable external state;
- random seeds/nondeterministic inputs where relevant;
- unresolved hypotheses, contradictions and verification obligations;
- idempotency, compensation and duplicate-effect controls;
- resume preconditions and invalidation events.

A resume receipt must identify whether it continued from a verified checkpoint, reconstructed state, restarted from the beginning or entered an unknown state. These outcomes must not be conflated.

If the environment or external world changed during suspension, the previous state may be internally consistent but no longer applicable. The audit requires owner evidence that relevant assumptions and dependencies were revalidated before the old plan is treated as current.

## 10. Recovery acceptance

Resource recovery is not service recovery. AL-393 requires evidence for the exact recovery claim:
1. resource observations show the relevant capacity returned within declared bounds;
2. dependent services and data sources are healthy;
3. state integrity and continuity are established;
4. outstanding side effects and acknowledgements are reconciled;
5. mandatory verification and safety obligations are current;
6. degraded capability claims are withdrawn or versioned;
7. deferred work and recovery debt have explicit dispositions;
8. the restored service envelope is measured and declared by its owner;
9. unresolved failures and residual limits remain visible;
10. the accepted scope does not exceed the evidence.

Recovery may be partial. A component can be healthy while the system remains degraded. A new task may be admitted while an old task remains unrecoverable. The dossier preserves such mixed states.

## 11. Algorithms AL393.01–AL393.36

### AL393.01 — Pin exact pressure audit case
Bind immutable system snapshot, pressure window, service envelope, critical obligations, owner receipts and evidence cutoff. Reject floating "current state" references.

### AL393.02 — Resolve canonical owner for each signal
Route attention/load to AL-109/111/219/246/272-36; compute scheduling and allocation to AL-128/272-35; homeostatic budgets to AL-112; runtime events to runtime owners; goal continuity to AL-222/272-34; evidence to provenance owners.

### AL393.03 — Reconstruct typed resource pressure timeline
Consume observed, estimated, allocated, reserved and consumed values with units, timestamps and uncertainty. Never substitute forecast for observation.

### AL393.04 — Check resource-domain separation
Verify that CPU, RAM, GPU, time, storage, network, tokens, energy, human attention and working memory retain their own units and conversion assumptions.

### AL393.05 — Audit parent-child budget consistency
Compare hierarchical budget receipts, reservations, consumption and exhaustion events; route allocation inconsistencies to AL-272-35/128.

### AL393.06 — Distinguish pressure, scarcity and overload
Check whether the owner classification is supported by service obligations and measurements; do not infer overload from utilization alone.

### AL393.07 — Reconstruct service envelope before and during pressure
Bind declared latency, throughput, correctness, completeness, verification, freshness and availability obligations to the affected version.

### AL393.08 — Audit overload detection provenance
Check signal freshness, sampling gaps, sensor/monitor health, threshold version, uncertainty and false-positive/false-negative limitations.

### AL393.09 — Audit cross-owner pressure handoff
Compare pressure episode IDs and timestamps across attention, scheduler, budget, runtime and self-model records; detect lost, duplicated, reordered or misrouted handoffs.

### AL393.10 — Audit declared degradation scope
Check exact affected capabilities, component versions, preserved/reduced/unavailable functions, duration, owner and exit conditions.

### AL393.11 — Audit degradation disclosure
Check that outputs disclose reduced search, sampling, verification, memory, reasoning depth, tool availability and other material limitations.

### AL393.12 — Audit critical obligation continuity
Track each safety, provenance, verification, approval and irreversible-action obligation through pressure transitions. Missing state is UNKNOWN, not satisfied.

### AL393.13 — Audit protected-work disposition
Consume canonical criticality and interruption decisions; verify that protected work was preserved, safely stopped or explicitly escalated under owner policy.

### AL393.14 — Audit deferral and cancellation semantics
Check deferred, cancelled, dropped and failed tasks remain distinct, with reason, authority, owner, age and resumption/disposition conditions.

### AL393.15 — Audit queue and recovery debt visibility
Consume scheduler and attention ledgers; verify aged work, missed deadlines, recovery debt and starvation are not erased by queue reset or service restart.

### AL393.16 — Audit working-state continuity
Compare active goals, hypotheses, contradictions, reasoning stage, dependency state, evidence references and open questions before and after interruption.

### AL393.17 — Audit checkpoint identity and version closure
Check checkpoint refers to exact task attempt, code/model/configuration, memory snapshot and dependency versions.

### AL393.18 — Audit checkpoint completeness and consistency evidence
Consume checkpoint validator receipts; check last verified state, event order, write barriers, partial transactions and external state references.

### AL393.19 — Audit pending side effects and idempotency
Check commands issued, acknowledged, completed or uncertain; ensure restart/resume does not assume exactly-once semantics or repeat non-idempotent effects.

### AL393.20 — Audit interruption reason and safe-boundary receipt
Check interruption was owner-authorized or runtime-triggered under contract; preserve whether interruption was planned, emergency, involuntary or unexplained.

### AL393.21 — Audit resume-path classification
Distinguish verified resume, state reconstruction, fresh restart, replay, partial continuation and unknown outcome. Preserve attempt lineage.

### AL393.22 — Audit changed-world and stale-context invalidation
Check external facts, deadlines, resources, permissions, dependencies and environment changed during suspension; route re-planning to canonical owners.

### AL393.23 — Audit recovery resource evidence
Compare restored capacity measurements with the declared resource envelope; retain measurement age, variance, transient peaks and remaining pressure.

### AL393.24 — Audit dependency and service health
Check storage, memory, network, models, tools, workers, external APIs and shared dependencies; local component recovery does not prove end-to-end health.

### AL393.25 — Audit mandatory post-recovery verification
Check required integrity, correctness, safety, provenance, regression and acceptance receipts before a capability is reported restored.

### AL393.26 — Audit degraded-claim withdrawal and versioning
Verify stale "normal" or full-capability claims are withdrawn, superseded or explicitly scoped; do not rewrite historical reports.

### AL393.27 — Audit deferred-work disposition after recovery
Check deferred tasks are resumed, revalidated, cancelled by authority or retained as pending; resource recovery does not automatically restart everything.

### AL393.28 — Audit recovery debt reconciliation
Compare unresolved obligations, aged queues, missed deadlines, partial results and failed tasks before/after recovery. Ensure reset does not erase debt.

### AL393.29 — Audit partial recovery and mixed health states
Represent healthy, degraded, unavailable and unknown subsystems independently; prevent one recovered subsystem from masking another's failure.

### AL393.30 — Audit recovery reproducibility and event lineage
Consume replay/recovery records and provenance; check exact attempt, trusted time, nondeterminism, environment and source versions.

### AL393.31 — Audit capability-envelope alignment
Compare claimed restored capabilities with AL-143/221 competence/resource snapshots and exact validation scope; do not update registry.

### AL393.32 — Audit epistemic degradation
Check whether reduced evidence retrieval, sampling, verification or compute depth changed uncertainty, coverage, confidence calibration or abstention behavior.

### AL393.33 — Audit overload-induced failure attribution
Preserve observed failures, possible causes, competing hypotheses and uncertainty; route causal attribution to canonical owners and never infer causation from temporal coincidence alone.

### AL393.34 — Assemble cross-owner continuity discrepancy dossier
Classify lost obligations, budget mismatch, hidden degradation, checkpoint gap, stale context, side-effect ambiguity, false recovery and evidence gaps with owner routes.

### AL393.35 — Preserve immutable pressure and recovery lineage
Bind all verdicts to system snapshot, pressure episode, owner decisions, runtime events, checkpoints, recovery attempts and evidence cutoff. New evidence creates a new audit version.

### AL393.36 — Emit bounded resilience-integrity verdict
Produce read-only dossier containing exact overload/degradation scope, preserved obligations, continuity evidence, recovery state, residual debt, uncertainty, owner routes and permitted claims.

## 12. Invariants INV393-01–INV393-44

- **INV393-01:** Every audit pins exact system snapshot and evidence cutoff.
- **INV393-02:** Every resource value retains domain, unit, source, timestamp and uncertainty.
- **INV393-03:** Forecast, demand, allocation, reservation and observed consumption are distinct.
- **INV393-04:** Unlike resource dimensions are not silently collapsed into one scalar.
- **INV393-05:** Utilization alone does not establish overload.
- **INV393-06:** Overload classification is tied to a declared service envelope.
- **INV393-07:** Missing or stale monitoring evidence remains UNKNOWN.
- **INV393-08:** Parent and child budget receipts remain reconcilable.
- **INV393-09:** Cross-owner handoffs preserve episode identity and temporal ordering.
- **INV393-10:** Canonical scheduling and attention owners retain decision authority.
- **INV393-11:** Degradation is explicit, versioned, scoped and attributable.
- **INV393-12:** Material quality/coverage reduction is disclosed.
- **INV393-13:** Mandatory safety, authority, provenance and verification obligations are not silently waived.
- **INV393-14:** Criticality is derived from governed contracts, not an arbitrary score.
- **INV393-15:** Deferred, cancelled, dropped, failed and completed work remain distinct.
- **INV393-16:** Queue reset cannot erase pending work or recovery debt.
- **INV393-17:** Active goal and reasoning-state identity is preserved or explicitly marked lost/unknown.
- **INV393-18:** Checkpoint presence is not proof of checkpoint validity.
- **INV393-19:** Checkpoint identity includes exact attempt and dependency versions.
- **INV393-20:** External state and side effects remain represented.
- **INV393-21:** Exactly-once effects are never assumed without a valid contract and evidence.
- **INV393-22:** Interruption reason and authority remain explicit.
- **INV393-23:** Resume, reconstruction, replay and restart are distinct outcomes.
- **INV393-24:** Changed environment can invalidate a previously valid checkpoint or plan.
- **INV393-25:** Resource restoration does not establish service restoration.
- **INV393-26:** Dependency health is checked at the scope of the recovery claim.
- **INV393-27:** Mandatory post-recovery verification cannot be bypassed by restored capacity.
- **INV393-28:** Historical degraded claims remain immutable and auditable.
- **INV393-29:** Deferred work receives an explicit post-recovery disposition.
- **INV393-30:** Recovery debt is not erased by restart or queue compaction.
- **INV393-31:** Mixed subsystem health states are represented independently.
- **INV393-32:** Recovery reproducibility preserves environment, versions and nondeterminism.
- **INV393-33:** Capability restoration claims are bounded by AL-143/221 evidence.
- **INV393-34:** Epistemic degradation is distinct from throughput degradation.
- **INV393-35:** Temporal association is not causal attribution.
- **INV393-36:** AL-393 does not allocate, schedule, interrupt, checkpoint, resume or recover.
- **INV393-37:** AL-393 does not update memory, knowledge, model, capabilities, permissions or policies.
- **INV393-38:** Missing critical-obligation evidence cannot be interpreted as satisfaction.
- **INV393-39:** An unfinished computation or timeout is not a negative result.
- **INV393-40:** New evidence creates a new immutable audit version.
- **INV393-41:** Partial recovery is never represented as full-system recovery.
- **INV393-42:** Recovery claims do not exceed exact tested service envelope.
- **INV393-43:** Resource pressure cannot change truth status of evidence or claims.
- **INV393-44:** Audit verdict is not operational approval or permission to resume execution.

## 13. Ten transient read-only projections

1. **PressureEpisodeTimelineProjection:** resource-domain observations, demand, allocation, reservation, consumption, onset/duration and uncertainty.
2. **ServiceEnvelopeDeviationProjection:** declared service obligations versus observed latency, throughput, correctness, completeness and availability.
3. **CrossOwnerHandoffProjection:** owner receipts, episode IDs, timestamps, decisions and missing/duplicated transitions.
4. **DegradationDisclosureProjection:** affected capabilities, preserved/reduced/unavailable functions, user-facing limitations and expiry.
5. **CriticalObligationContinuityProjection:** mandatory obligations and their PRESERVED/DEFERRED/SATISFIED/CANCELLED/VIOLATED/UNKNOWN disposition.
6. **WorkAndRecoveryDebtProjection:** deferred, dropped, failed and pending work, queue age, deadlines and residual debt.
7. **CheckpointAndSideEffectIntegrityProjection:** attempt identity, checkpoint validation, external state, pending effects and idempotency.
8. **ResumeAndContextValidityProjection:** resume path, active goals, reasoning state, changed-world invalidation and revalidation.
9. **RecoveryEvidenceProjection:** restored resource/dependency health, post-recovery verification, residual pressure and mixed subsystem state.
10. **ResilienceIntegrityDossierProjection:** bounded verdict, preserved obligations, degraded claims, recovery status, uncertainty and owner routes.

All projections are transient and read-only. They do not create a second scheduler, resource ledger, checkpoint store, runtime event store or capability registry.

## 14. Verdict vocabulary

**Pressure and degradation**
- `PRESSURE_WITHIN_DECLARED_ENVELOPE`
- `PRESSURE_OBSERVED_SERVICE_IMPACT_UNKNOWN`
- `OVERLOAD_SUPPORTED_BY_OWNER_EVIDENCE`
- `OVERLOAD_EVIDENCE_INSUFFICIENT`
- `DEGRADATION_EXPLICIT_AND_BOUNDED`
- `DEGRADATION_UNDISCLOSED_OR_OVERCLAIMED`
- `CRITICAL_OBLIGATION_AT_RISK`
- `OBLIGATION_STATUS_UNKNOWN`

**Continuity**
- `CONTINUITY_PRESERVED_FOR_EXACT_ATTEMPT`
- `CHECKPOINT_PRESENT_BUT_UNVALIDATED`
- `CHECKPOINT_OR_STATE_INCOMPLETE`
- `RESUME_PATH_VERIFIED`
- `RECONSTRUCTION_REQUIRED`
- `RESTART_REQUIRED`
- `SIDE_EFFECT_STATE_AMBIGUOUS`
- `CONTINUITY_NOT_ASSESSABLE`

**Recovery**
- `RESOURCE_RECOVERY_OBSERVED`
- `DEPENDENCY_RECOVERY_SUPPORTED`
- `SERVICE_RECOVERY_VALIDATED_FOR_EXACT_SCOPE`
- `PARTIAL_RECOVERY_WITH_RESIDUAL_DEBT`
- `RECOVERY_CLAIM_EXCEEDS_EVIDENCE`
- `RECOVERY_FAILED_OR_UNVERIFIED`
- `REVALIDATION_REQUIRED`
- `ABSTAIN_REQUIRED`

Additional discrepancy and terminal classifications used in EXP-306:
- `BUDGET_INTEGRITY_FAILURE`
- `CAPACITY_SCARCITY`
- `EPISTEMIC_DEGRADATION`
- `EVIDENCE_SCOPE_MISMATCH`
- `HANDOFF_INTEGRITY_FAILURE`
- `CONFLICTED_EVIDENCE`
- `RECOVERY_DEBT_UNRECONCILED`
- `REPLAY_SCOPE_INCOMPLETE`
- `FAIL_AUTHORITY_BOUNDARY`
- `NOT_ASSESSABLE`

In EXP-306, PASS means the stated integrity condition is satisfied within the scenario's exact scope; FAIL means a specified invariant or owner boundary is violated. Neither is a general system health rating.

Verdicts are not runtime commands, health scores, permission grants or capability registry states.

## 15. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- system snapshot, pressure window or service envelope is missing;
- resource readings have no units, timestamps or trustworthy provenance;
- owner receipts conflict or the handoff timeline cannot be reconstructed;
- critical obligations have no canonical owner or disposition;
- degradation is claimed without exact affected capability scope;
- verification coverage was reduced but output claims remain unchanged;
- checkpoint identity, completeness or consistency is unknown;
- external side effects may have occurred but acknowledgement is missing;
- resume/restart semantics are ambiguous;
- the environment changed and relevant assumptions were not revalidated;
- resource recovery is observed but dependency/service health is unknown;
- mandatory post-recovery verification is absent;
- capability claims exceed AL-143/221 evidence;
- recovery debt or adverse evidence is omitted.

Abstention is preferable to false claims of continuity or recovery.

## 16. Research-derived principles and limitations

Research on task interruption shows that resumption cost is real and depends on task complexity, interruption timing/duration, prospective goal encoding, memory and context reconstruction. A 2021 systematic review/meta-analysis of laboratory interventions found that interventions can improve primary-task accuracy and reduce resumption lag, while effects vary by intervention and task. These findings motivate preserving cues, goals and state before interruption, but they do not prove one universal checkpoint format.

Cognitive-load research distinguishes intrinsic task complexity from extraneous load and discusses limits on working-memory processing. This motivates auditing whether a degraded system is spending scarce capacity on irrelevant overhead or omitting task-essential processing. It does not justify a universal fixed capacity value for a digital system.

Systems research on overload management argues for explicit overload signaling and feedback-driven admission/control rather than assuming capacity planning alone will handle overload. AL-393 uses this as an engineering rationale for explicit pressure events and truthful service degradation, while leaving actual admission/control with runtime owners.

Research does not establish that:
- one scalar workload value captures all cognitive or computational pressure;
- interruption always harms performance or should always be prevented;
- a checkpoint is sufficient to restore a dynamic task;
- a resumed computation is equivalent to an uninterrupted computation;
- resource recovery implies correctness, safety or full service recovery;
- graceful degradation can waive verification, provenance or safety obligations;
- a software system implementing these contracts has subjective experience.

## 17. Acceptance criteria

1. Exact pressure episode, system snapshot and service envelope are pinned.
2. Resource dimensions, units, measurement quality and uncertainty remain explicit.
3. Canonical owners and handoffs are unambiguous and temporally consistent.
4. Overload is not inferred from utilization alone.
5. Degradation is explicit, scoped, disclosed and versioned.
6. Critical obligations remain preserved, deferred, satisfied, cancelled by authority, violated or unknown.
7. Deferred/dropped/failed/completed work and recovery debt remain distinct.
8. Checkpoint identity, consistency, external state and pending side effects are auditable.
9. Resume, reconstruction, replay and restart are not conflated.
10. Changed-world invalidation and post-recovery verification are explicit.
11. Resource restoration is not confused with service restoration.
12. Capability claims remain bounded by canonical self-model evidence.
13. AL-393 remains read-only and cannot schedule, interrupt, checkpoint, resume or recover.

## 18. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
