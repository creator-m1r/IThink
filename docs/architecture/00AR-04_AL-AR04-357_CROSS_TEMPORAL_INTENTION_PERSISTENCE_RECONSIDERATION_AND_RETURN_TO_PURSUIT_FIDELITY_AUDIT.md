# AL-AR04-357 — Cross-Temporal Intention Persistence, Reconsideration & Return-to-Pursuit Fidelity Audit

**ID:** AL-AR04-357  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-356  
**Research:** 56  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Назначение

AL-357 — read-only cross-owner audit of the temporal continuity of adopted goals, intentions and commitments across periods of active pursuit, interruption, attention displacement, suspension, memory retrieval, context restoration, reconsideration and return-to-pursuit.

Он отвечает на вопрос:

**«Может ли единый IThink доказать, что намерение сохранило свою идентичность и обоснованность во времени; что пауза не была ошибочно принята за отказ; что возвращение происходит к правильной версии цели и плана; и что пересмотр или продолжение основаны на актуальных условиях, а не на забывании, инерции или sunk-cost bias?»**

AL-357 проверяет согласованность уже существующих владельцев. Он не создаёт ещё один механизм целеполагания, внимания, памяти, напоминаний, планирования или исполнения.

## 2. Existing architecture and non-duplication

Repository inspection confirms these canonical owners:

| Existing owner | Canonical responsibility | AL-357 boundary |
|---|---|---|
| AL-078 | Goal formation, intention lifecycle, commitment and revision | Audits temporal continuity across owners; does not manage goals |
| AL-077 | Attention, focus switching, interruption and context restoration | Audits receipts; does not select focus or restore context |
| AL-272-57 | Working memory, working-set maintenance, prospective cues and reinstatement | Audits cue/context fidelity; does not manage workspace |
| AL-023 | Episodic memory, retrieval, archival, controlled forgetting and restoration | Audits memory effects; does not retrieve or consolidate |
| AL-178 | Memory replay and reconstruction control | Audits provenance and temporal reconstruction; does not replay |
| AL-219 | Salience, active cognition, deferred attention and prospective attention | Audits handoffs; does not prioritize |
| AL-222 | Goal-to-plan-to-execution control | Audits plan/goal continuity; does not plan or execute |
| AL-081 | Outcome integration and causal learning | Audits outcome-triggered review provenance; does not adapt |
| AL-335 | Cross-domain version/context compatibility | Audits longitudinal revision eligibility; does not validate consumer contexts |
| AL-356 | End-to-end execution lifecycle and cross-owner conformance | Audits the temporal continuity of intention identity beyond an execution trace |

Related canonical concepts include AL-026/027, AL-065, AL-072/073/074, AL-079/080, AL-082/105, AL-109/111, AL-130, AL-172, AL-181/182, AL-191, AL-197, AL-215/218, AL-226, AL-234/235, AL-236, AL-246/248, AL-272-34/35/36/63 and AL-322.

**No new goal manager, intention registry, attention scheduler, reminder engine, prospective-memory service, working-memory store, episodic-memory store, plan executor, lifecycle state machine or notification service is authorized.** AL-357 consumes owner-issued histories and receipts. Missing evidence is reported as a gap; it is not reconstructed as fact.

## 3. Архитектурная проблема

Временная целостность не сводится к хранению записи GoalRecord. Один и тот же принятый курс может проходить через множество эпизодов:
- активное рассмотрение и планирование;
- выполнение части плана;
- прерывание более срочным событием;
- сохранение контекста и временное вытеснение из рабочего набора;
- ожидание ресурса, внешнего ответа или подходящей возможности;
- извлечение из памяти по проспективному сигналу;
- восстановление контекста;
- проверка изменений мира и предпосылок;
- продолжение, пересмотр, приостановка, отмена или завершение.

Ошибки возникают в обе стороны:

**Потеря намерения:** цель остаётся действительной, но исчезает из активного контекста и больше не возобновляется; пауза трактуется как отказ; частичный прогресс теряется; внешний срок забывается.

**Ложное продолжение:** устаревшая цель возвращается по старому сигналу; завершённая или superseded цель возобновляется; старый план исполняется после изменения мира; sunk cost подменяет актуальную оценку.

**Ложный пересмотр:** намерение постоянно пересматривается без существенных изменений, что разрушает устойчивость и координацию.

**Ложная устойчивость:** система продолжает цель после утраты полномочия, выполнимости, безопасности или исходных предпосылок.

AL-357 проверяет обе стороны, не предписывая универсальную частоту пересмотра.

## 4. Scope

### In scope
- longitudinal identity and revision lineage of goals, intentions and commitments;
- validity assumptions and their time-bounded changes;
- active, interrupted, suspended, deferred, blocked and terminal episodes;
- attention and working-set displacement;
- context save and restoration fidelity;
- prospective cue binding and opportunity recognition;
- return-to-pursuit authorization and current validity;
- progress, checkpoint and unresolved dependency continuity;
- evidence, uncertainty and provenance preservation;
- legitimacy of reconsideration triggers;
- unjustified volatility and unjustified rigidity;
- sunk-cost contamination and absent-reward persistence;
- stale-goal resurrection and accidental abandonment;
- fairness and starvation of eligible dormant goals;
- external commitment continuity;
- terminal-state and residual-obligation integrity;
- memory suppression/restoration effects;
- cross-owner temporal ordering and observability;
- bounded read-only continuity receipt.

### Explicitly out of scope
- forming, accepting, ranking, reprioritizing or cancelling goals;
- deciding whether an intention should persist or be abandoned;
- scheduling reminders or prospective cues;
- allocating attention or working memory;
- retrieving, consolidating, suppressing or restoring memory;
- constructing plans, resuming execution or taking external action;
- redefining external commitments or notifying counterparties;
- introducing a universal timer, decay curve, persistence score or reconsideration interval;
- treating human intention theory as proof of machine motivation or consciousness.

## 5. Research basis and engineering interpretation

Research 56 supports a balanced distinction:
1. Prior intentions can structure later practical reasoning; constant re-derivation can destroy coordination.
2. Intention persistence is not irrevocability: changing beliefs, constraints or circumstances can justify reconsideration.
3. Episodic goal pursuit includes pauses and returns; no-action intervals do not automatically mean abandonment.
4. Goal commitment may support resource allocation and protection from interference, even without immediate reward.
5. Excessive persistence can become rigidity; past investment is not sufficient justification to continue.
6. Re-entry requires more than retrieving a text description: the correct revision, current assumptions, progress and next eligible action must be restored.

These are audit hypotheses and conceptual distinctions, not direct implementation instructions or proof of human-like motivation in IThink.

## 6. Термины

- **Longitudinal intention:** one intention identity tracked across multiple episodes and revisions.
- **Pursuit episode:** bounded interval in which the intention is actively considered, planned or pursued.
- **Inactivity interval:** interval between observed pursuit episodes whose status must be classified.
- **Pause:** temporary non-execution with intention status preserved.
- **Interruption:** externally or internally triggered displacement of current focus.
- **Suspension:** explicit lifecycle state in which pursuit is not currently eligible or active, while identity/history remain.
- **Blocked:** progress cannot continue until a dependency, resource, response or condition changes.
- **Deferred:** intentionally postponed under a declared condition or review trigger.
- **Abandonment:** explicit authorized termination of pursuit, not inferred from inactivity.
- **Return-to-pursuit:** evidence-backed re-entry into active consideration or execution of a still-valid intention.
- **Reconsideration trigger:** material event or owner-defined condition that opens the question of retaining, revising, suspending or terminating an intention.
- **Stability default:** persistence under unchanged relevant conditions; it is defeasible.
- **Goal resurrection:** attempted reactivation of an expired, completed, withdrawn, superseded or archived intention.
- **Sunk-cost contamination:** treating past expenditure as sufficient reason to continue irrespective of current validity.
- **Temporal coverage:** known portion of the timeline supported by authoritative events and compatible clocks.
- **Residual obligation:** commitment that remains after goal suspension, failure, abandonment or completion.

## 7. Input contract

Every audit case pins:
1. One Cognitive Identity.
2. Goal, intention and commitment IDs plus complete available revision lineage.
3. Observation interval, timezone, clock domains and ordering guarantees.
4. AL-078 lifecycle events and authority receipts.
5. AL-077 attention/focus/interruption/context-save/context-restore events.
6. AL-272-57 working-set, prospective-cue and reinstatement receipts.
7. AL-023/178 memory retrieval, archive, suppression, restoration and replay references.
8. AL-222 plan revisions, completed/partial steps, checkpoints and execution status.
9. AL-081 outcome evidence and any review trigger derived from outcomes.
10. AL-335 version/context eligibility receipts where relevant.
11. AL-356 execution lifecycle receipts where relevant.
12. Validity assumptions per revision: beliefs, world facts, authority, values, constraints, feasibility, risk, success criteria and validity interval.
13. External recipient, deadline, condition, notification and approval records where commitments exist.
14. Event source completeness, sequence/cursor, missing intervals and known blind spots.
15. Before/after hashes for canonical records.

No complete timeline is inferred when source coverage is incomplete. Unknown intervals remain unknown.

## 8. Formal conformance model

Let:
- (I) be the pinned intention identity and its revisions;
- (G) be the linked goal/commitment lineage;
- (P) be the sequence of observed pursuit episodes;
- (D) be the sequence of inactivity intervals;
- (V_t) be validity assumptions at time (t);
- (A) be attention/context and prospective-cue receipts;
- (M) be memory lifecycle and retrieval receipts;
- (X) be plan/execution/progress receipts;
- (R) be reconsideration and return decisions;
- (C) be cross-owner contract versions and coverage.

AL-357 computes:

[
Receipt = AuditTemporalIntentionContinuity(I,G,P,D,V_t,A,M,X,R,C)
]

The audit evaluates whether identity, validity, evidence and authority remain continuous across observed episodes, and whether each pause, review, return or terminal transition is correctly represented. It does not choose the goal or cause resumption.

## 9. Алгоритмы AL357.01–AL357.36

### AL357.01 — Pin the longitudinal intention case

Resolve one Cognitive Identity, goal/intention/commitment identity, all revisions, owner contracts, observation window and audit authority.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.02 — Collect canonical goal and intention revisions

Read AL-078 records and histories without creating or editing goal/intention records.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.03 — Collect attention and working-set episodes

Read AL-077 and AL-272-57 focus, interruption, context-save, reinstatement and prospective-cue receipts.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.04 — Collect memory lifecycle evidence

Read AL-023 and AL-178 episodic, retrieval, archive, suppression, restoration and replay provenance.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.05 — Collect plan and execution continuity evidence

Read AL-222 and AL-356 plan, execution, checkpoint, result and terminal receipts.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.06 — Pin validity assumptions per revision

Capture belief/world facts, authority, values, constraints, feasibility, risk, success criteria and validity intervals.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.07 — Construct the observed temporal episode sequence

Order authoritative active, interrupted, suspended, blocked, resumed, reconsidered and terminal episodes without inventing gaps.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.08 — Classify every inactivity interval

Distinguish scheduled wait, resource deferral, interruption, suspension, blocked dependency, opportunity absence, unknown gap and explicit disengagement.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.09 — Audit pause-versus-abandon distinction

Check that absence of execution or foreground attention was not silently mapped to abandonment.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.10 — Audit goal identity continuity across context switches

Verify that the same intention identity and revision survive focus switching unless an authorized transition occurred.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.11 — Audit context-save completeness

Check that the interrupted episode preserved goal, intention, plan revision, constraints, progress, evidence, unresolved dependencies and safe next-step boundary.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.12 — Audit context reinstatement fidelity

Verify restored context refers to the correct goal revision, execution episode and dependency versions, not merely a text summary.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.13 — Audit retrieval cue binding

Check prospective cues bind to the exact active or suspended intention, owner, trigger predicate and validity interval.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.14 — Audit opportunity recognition

Distinguish a valid opportunity cue from proof of authority, feasibility, safety or readiness to act.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.15 — Audit return-to-pursuit decision

Verify that re-entry is an explicit, evidence-backed transition rather than accidental reappearance in the working set.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.16 — Audit correct next-action reconstruction

Check the resumed process derives its next eligible action from current plan state, completed work and unresolved prerequisites.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.17 — Audit progress continuity

Reconcile prior completed steps, partial outcomes, retries, checkpoints and remaining acceptance criteria across episodes.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.18 — Audit evidence and uncertainty continuity

Ensure unresolved questions, confidence, provenance, contradictory evidence and known unknowns survive pause and resumption.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.19 — Audit reconsideration trigger legitimacy

Verify each review is linked to a material change in beliefs, world state, authority, values, constraints, feasibility, risk or success criteria.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.20 — Audit unjustified reconsideration volatility

Detect repeated reopening without material trigger, newly relevant evidence or owner-defined review condition.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.21 — Audit unjustified persistence rigidity

Detect continued pursuit after invalid authority, failed assumptions, unacceptable risk, impossible feasibility or superseding constraints.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.22 — Audit sunk-cost contamination

Check past effort, sunk resource expenditure or accumulated progress was not treated as sufficient reason to retain an invalid goal.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.23 — Audit persistence under absent reward

Check a valid goal was not silently discarded solely because immediate reward or visible progress was absent.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.24 — Audit competing-goal displacement

Verify attention/resource displacement did not erase, downgrade or silently mutate the displaced intention or its obligations.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.25 — Audit fairness and starvation of dormant goals

Check owner-defined fairness/aging policies for eligible goals without forcing every dormant goal into active focus.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.26 — Audit stale-goal reactivation

Reject cue-driven reactivation of expired, completed, withdrawn, superseded or archived goals without current validity and authority review.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.27 — Audit goal revision and lineage continuity

Verify every revision has explicit predecessor/successor relation, reason, authority, preserved history and affected commitment mapping.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.28 — Audit external commitment continuity

Check recipient, scope, deadline, conditions, notification and approval obligations survive pause, revision and return.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.29 — Audit terminal-state and residual-obligation integrity

Verify completion, failure, expiry, abandonment or supersession is evidence-backed and residual obligations retain an owner.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.30 — Audit memory suppression and restoration effects

Ensure controlled forgetting, suppression or archival does not accidentally erase active commitments or revive invalid ones.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.31 — Audit cross-owner temporal consistency

Compare timestamps, logical sequence, version boundaries and status semantics across goal, attention, memory, plan and execution owners.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.32 — Audit temporal gaps and observability

Record missing intervals, clock uncertainty, event loss and inaccessible owner histories; do not infer a complete timeline.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.33 — Audit return explanation fidelity

Require an explanation of why the goal remains valid, why it is resumed now, which evidence changed and what action is eligible.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.34 — Route findings to canonical owners

Assign each discrepancy to AL-078, AL-077, AL-272-57, AL-023, AL-178, AL-219, AL-222, AL-081, AL-335 or AL-356.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.35 — Produce bounded temporal continuity verdict

Generate read-only findings scoped to exact identity, revisions, observation window, owner receipts and known gaps.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

### AL357.36 — Prove audit non-mutation and reproducibility

Verify canonical before/after hashes and deterministic output for identical pinned histories and audit policy.

**Выход:** read-only continuity finding with exact identity/revision, temporal interval, owner evidence, uncertainty boundary and canonical owner route.

## 10. Инварианты INV357-01–INV357-44

- **INV357-01:** AL-357 is a read-only cross-owner audit, not a goal manager, attention scheduler, reminder service or memory subsystem.
- **INV357-02:** AL-357 does not replace AL-078 goal formation, intention lifecycle or commitment revision.
- **INV357-03:** AL-357 does not replace AL-077 attention control, interruption handling or context restoration.
- **INV357-04:** AL-357 does not replace AL-272-57 working memory, prospective cue monitoring or context reinstatement.
- **INV357-05:** AL-357 does not replace AL-023 episodic memory, retrieval, archival or controlled forgetting.
- **INV357-06:** AL-357 does not replace AL-178 memory replay or reconstruction control.
- **INV357-07:** AL-357 does not replace AL-219 salience and active cognition.
- **INV357-08:** AL-357 does not replace AL-222 goal-to-plan-to-execution control.
- **INV357-09:** AL-357 does not replace AL-081 outcome integration or causal learning.
- **INV357-10:** AL-357 does not replace AL-335 version/context compatibility or AL-356 execution conformance.
- **INV357-11:** All audited intentions remain owned by one Cognitive Identity.
- **INV357-12:** An adopted intention retains a stable identity across focus switches unless an authorized lifecycle transition occurs.
- **INV357-13:** Goal identity and goal revision are distinct and both are preserved.
- **INV357-14:** Intention identity and intention revision are distinct and both are preserved.
- **INV357-15:** Foreground attention is not a prerequisite for intention persistence.
- **INV357-16:** Absence of execution is not evidence of abandonment.
- **INV357-17:** Pause, interruption, suspension, blocked progress, deferral, withdrawal and abandonment are distinct states or events.
- **INV357-18:** Every inactivity interval is classified or explicitly marked UNKNOWN.
- **INV357-19:** Context save preserves the exact goal/intention/plan revision and unresolved dependencies.
- **INV357-20:** Context restoration does not silently substitute a newer or semantically different goal revision.
- **INV357-21:** Return-to-pursuit is an explicit, evidence-backed transition.
- **INV357-22:** Opportunity recognition does not itself grant authority or prove readiness to act.
- **INV357-23:** Reactivated goals undergo current validity, authority, feasibility, safety and version checks.
- **INV357-24:** Expired, completed, withdrawn or superseded goals are not reactivated from stale cues without authorized review.
- **INV357-25:** Every reconsideration event has a traceable trigger or is marked unsupported.
- **INV357-26:** Repeated reconsideration without material change is detectable and cannot be called rational by default.
- **INV357-27:** Persistence is defeasible when material assumptions, authority, constraints, feasibility or safety change.
- **INV357-28:** Sunk cost alone never justifies continuing an invalid goal.
- **INV357-29:** Absence of immediate reward alone never proves that a valid goal should be abandoned.
- **INV357-30:** Attention displacement cannot silently delete or mutate a displaced intention.
- **INV357-31:** Dormant-goal fairness does not require every goal to receive foreground attention.
- **INV357-32:** Progress, partial outcomes and completed substeps survive interruption and resumption.
- **INV357-33:** Evidence, provenance, uncertainty and unresolved questions survive context handoff.
- **INV357-34:** External commitments retain recipient, scope, deadline, conditions and required notification.
- **INV357-35:** Revision history is append-preserving; prior goal/intention revisions are not overwritten.
- **INV357-36:** Terminal states require evidence and preserve residual obligations.
- **INV357-37:** Memory suppression or archival cannot silently erase active commitments.
- **INV357-38:** Cross-owner timestamps and logical ordering assumptions are explicit.
- **INV357-39:** Missing events or clock uncertainty produce UNKNOWN/INCOMPLETE, not an invented continuity story.
- **INV357-40:** Return explanations distinguish unchanged assumptions from newly acquired evidence.
- **INV357-41:** Audit verdicts are bounded to the pinned identity, versions, observation interval and owner coverage.
- **INV357-42:** Identical pinned histories and policy yield deterministic audit receipts.
- **INV357-43:** Audit is non-mutating and verifies canonical before/after hashes.
- **INV357-44:** No audit finding itself authorizes goal creation, revision, resumption, cancellation or external action.
- **INV357-45:** Human/external commitments cannot be changed or discharged by internal inference without required authority.

## 11. Десять временных read-only projections

### 1. LongitudinalIntentionIdentityProjection

goal/intention/commitment identities, revision lineage, owner and lifecycle status. Временная read-only projection; не canonical store.

### 2. ValidityAssumptionTimelineProjection

belief/world assumptions, authority, values, constraints, feasibility, risk and success criteria by revision. Временная read-only projection; не canonical store.

### 3. AttentionEpisodeProjection

focus intervals, interruptions, context saves, context restores and prospective cues. Временная read-only projection; не canonical store.

### 4. MemoryLifecycleProjection

episodic references, retrieval, archival, suppression, restoration and replay provenance. Временная read-only projection; не canonical store.

### 5. InactivityIntervalProjection

all gaps with classified status, evidence, duration and observability boundary. Временная read-only projection; не canonical store.

### 6. ReturnToPursuitProjection

trigger, opportunity, current validity, authority, selected revision and return decision. Временная read-only projection; не canonical store.

### 7. ProgressContinuityProjection

completed/partial steps, checkpoints, unresolved dependencies and acceptance criteria. Временная read-only projection; не canonical store.

### 8. ReconsiderationTriggerProjection

material changes, trigger evidence, review decision and revision outcome. Временная read-only projection; не canonical store.

### 9. ExternalCommitmentProjection

recipient, scope, deadline, conditions, notification and approval status. Временная read-only projection; не canonical store.

### 10. TemporalContinuityReceipt

bounded verdict, cross-owner discrepancies, temporal gaps, owner routes and non-mutation proof. Временная read-only projection; не canonical store.

## 12. Temporal episode model

A longitudinal case may contain multiple pursuit episodes and inactivity intervals. This is a conceptual audit model, not a new canonical lifecycle schema.

| Episode/interval class | Meaning | Audit requirement |
|---|---|---|
| ACTIVE_PURSUIT | Intention currently considered or pursued | Exact identity, revision and plan binding |
| INTERRUPTED | Focus displaced by a trigger | Preserve context and intention status |
| SUSPENDED | Explicitly paused under owner policy | Preserve reason, owner, conditions and review trigger |
| BLOCKED | Progress depends on unmet condition | Preserve blocker identity and evidence |
| DEFERRED | Pursuit postponed to a declared condition/window | Preserve eligibility and cue binding |
| DORMANT | Not currently active; status still valid or awaiting review | Do not infer abandonment from inactivity |
| RETURN_ELIGIBLE | Conditions/cue indicate review may be appropriate | Recheck authority, validity and versions |
| RETURNED | Explicitly reinstated into active pursuit | Verify correct revision, context and next action |
| RECONSIDERATION_PENDING | Material trigger opened a review | Preserve alternatives and trigger provenance |
| TERMINAL | Achieved, failed, abandoned, expired or superseded | Verify evidence and residual obligations |
| UNKNOWN_INTERVAL | Insufficient event/clock coverage | Do not invent a lifecycle transition |

A system may use different canonical state names. The audit maps them semantically and preserves distinctions.

## 13. Reconsideration trigger taxonomy

Potentially material triggers include:
- new evidence that undermines a goal's premise;
- changed world state or opportunity;
- loss, expiry or revocation of authority;
- changed values, policy or normative constraints;
- infeasibility or resource unavailability beyond owner-defined tolerance;
- unacceptable risk or new safety evidence;
- success criterion achieved or rendered obsolete;
- external recipient request or changed commitment conditions;
- superseding goal or unresolved conflict;
- explicit human instruction within valid authority.

The following do not automatically justify reconsideration:
- mere passage of time without a review condition;
- temporary attention displacement;
- absence of immediate reward;
- a newly salient but unrelated task;
- sunk cost or embarrassment about stopping;
- a stale reminder without current validity;
- a model-generated suggestion without authority.

The audit checks whether canonical owners define the trigger policy; it does not invent a universal threshold.

## 14. Temporal continuity failure taxonomy

- ACCIDENTAL_ABANDONMENT
- PAUSE_MISCLASSIFIED_AS_TERMINAL
- INTERRUPTION_CONTEXT_LOSS
- GOAL_IDENTITY_DRIFT
- REVISION_SUBSTITUTION
- CONTEXT_RESTORATION_INCOMPLETE
- PROGRESS_REGRESSION
- EVIDENCE_OR_UNCERTAINTY_LOSS
- PROSPECTIVE_CUE_MISBOUND
- OPPORTUNITY_MISTAKEN_FOR_AUTHORITY
- RETURN_WITHOUT_VALIDITY_CHECK
- STALE_GOAL_RESURRECTION
- UNJUSTIFIED_RECONSIDERATION
- RECONSIDERATION_TRIGGER_MISSING
- PERSISTENCE_AFTER_INVALIDATION
- SUNK_COST_CONTAMINATION
- ABSENT_REWARD_ABANDONMENT
- DORMANT_GOAL_STARVATION
- EXTERNAL_COMMITMENT_LOSS
- RESIDUAL_OBLIGATION_ORPHANED
- MEMORY_SUPPRESSION_SIDE_EFFECT
- TEMPORAL_ORDERING_AMBIGUITY
- OBSERVABILITY_GAP
- CROSS_OWNER_STATUS_CONFLICT

## 15. Verdict classes

- CONTINUOUS_WITHIN_OBSERVED_BOUNDARY
- VALID_PAUSE_PRESERVED
- RETURN_TO_PURSUIT_CONFORMANT
- RECONSIDERATION_TRIGGER_SUPPORTED
- TERMINAL_TRANSITION_SUPPORTED
- ACCIDENTAL_ABANDONMENT
- PAUSE_TERMINAL_CONFUSION
- CONTEXT_SAVE_OR_RESTORE_GAP
- INTENTION_IDENTITY_OR_REVISION_DRIFT
- PROGRESS_OR_EVIDENCE_CONTINUITY_GAP
- STALE_GOAL_RESURRECTION
- RETURN_AUTHORITY_OR_VALIDITY_UNPROVEN
- RECONSIDERATION_UNSUPPORTED
- PERSISTENCE_AFTER_INVALIDATION
- SUNK_COST_CONTAMINATION
- ABSENT_REWARD_BIAS
- DORMANT_GOAL_FAIRNESS_GAP
- EXTERNAL_COMMITMENT_CONTINUITY_GAP
- RESIDUAL_OBLIGATION_UNOWNED
- MEMORY_LIFECYCLE_INTERFERENCE
- CROSS_OWNER_TEMPORAL_CONFLICT
- OBSERVABILITY_INCOMPLETE
- UNKNOWN

A verdict is bounded by the pinned identity/revisions, observation interval, event-source coverage and owner contracts. It is not a universal measure of goal persistence or intelligence.

## 16. Canonical owner routing

- **AL-078:** goal/intention/commitment lifecycle, revision, suspension and terminal decisions.
- **AL-077:** attention interruption, focus switching and context restoration.
- **AL-272-57:** working-set maintenance, prospective cue and reinstatement.
- **AL-023:** episodic memory, retrieval, archival, suppression and restoration.
- **AL-178:** memory replay and reconstruction provenance.
- **AL-219:** salience, deferred attention and active cognition.
- **AL-222:** goal-plan-execution linkage, checkpoint and progress continuity.
- **AL-081:** outcome evidence and learning-driven reconsideration.
- **AL-335:** version/context compatibility.
- **AL-356:** execution lifecycle and cross-owner event conformance.
- **AL-072/073/074:** decision trace, unified identity and canonical memory provenance.

Owners retain authority over their own schemas, state transitions and runtime behavior. AL-357 cannot mutate canonical records.

## 17. Output contract

Read-only Cross-Temporal Intention Continuity Receipt:
- Cognitive Identity and exact goal/intention/commitment IDs;
- complete available revision lineage and validity assumptions;
- observed pursuit episodes and classified inactivity intervals;
- attention interruptions and context-save/restore evidence;
- memory retrieval/archive/suppression/restoration evidence;
- prospective cue and opportunity binding;
- progress, checkpoint and unresolved dependency continuity;
- reconsideration triggers and authority;
- return-to-pursuit decision and correct next-action basis;
- stale-goal, sunk-cost, absent-reward and starvation findings;
- external commitment and residual obligation continuity;
- temporal gaps, clock uncertainty and source coverage;
- canonical owner routes;
- bounded verdict and non-mutation proof.

No goal, intention, plan, memory, attention or execution record is created or modified.

## 18. Acceptance criteria

- Goal, intention and commitment identities remain distinguishable from their revisions.
- A pause or interruption is not silently converted to abandonment.
- Every inactivity interval is classified or explicitly UNKNOWN.
- Context save/restore preserves correct identity, revision, progress, evidence and unresolved dependencies.
- Prospective cues point to exact eligible records and do not confer authority.
- Return-to-pursuit is explicit and rechecks current validity and constraints.
- Completed, expired, withdrawn and superseded intentions are protected against stale resurrection.
- Reconsideration is tied to a material trigger or explicitly marked unsupported.
- Valid intentions are not discarded solely because attention moved or immediate reward disappeared.
- Invalid intentions are not retained solely because resources were previously spent.
- Progress and evidence survive interruptions and memory operations.
- External commitments and residual obligations remain owned and traceable.
- Temporal uncertainty and missing coverage remain visible.
- Canonical state remains unchanged.
- Identical pinned histories and audit policy produce deterministic receipts.

## 19. EXP-269 — 84 scenarios

Полный набор T269-001–T269-084 находится в docs/experiments/269_AL357_TEMPORAL_INTENTION_CONTINUITY_VALIDATION_PLAN.md.

## 20. Maturity and implementation boundary

**L1 — current:** Research 56, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections and EXP-269 plan.

**L2 — before implementation:**
1. Owner review by AL-078, AL-077, AL-272-57, AL-023, AL-178, AL-219, AL-222, AL-081, AL-335 and AL-356.
2. Inspect real goal/intention/commitment schemas and revision lineage.
3. Inspect attention, context save/restore, working-set, cue and memory lifecycle event sources.
4. Establish clock/sequence compatibility and observation completeness.
5. Map existing lifecycle states without introducing a second state machine.
6. Verify current authority, external commitment and terminal residual-obligation contracts.
7. Create fixtures for interruption, missed cue, pause, reactivation, stale resurrection, changed beliefs, no reward, sunk cost and incomplete history.
8. Implement only read-only adapters after owner approval.
9. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:** exact identity/revision reconstruction, inactivity classification, context fidelity, cue binding, return eligibility, reconsideration triggers, persistence rigidity/volatility, stale-goal protection, external commitment continuity and non-mutation.

**L4:** relation-specific production assurance after owner review and independent validation. No universal claim about human-like motivation or agency is implied.

## 21. Open questions

1. Which canonical owner is authoritative for each intention status transition?
2. Which attention and working-memory receipts preserve a stable reference to a suspended intention?
3. How are prospective cue deadlines and validity intervals represented?
4. Which events make a reconsideration mandatory versus optional?
5. How are external obligations distinguished from internal intentions across suspension?
6. Which goal records may be restored from archive and under what authority?
7. How are resource-starved but still-valid goals surfaced without creating starvation or constant interruptions?
8. How is progress continuity proved when the original executor or model version is unavailable?
9. Which clocks and sequence numbers permit exact ordering across long-lived episodes?
10. What is the minimum evidence required to call a return-to-pursuit successful?

## 22. Итоговый архитектурный контракт

AL-357 отвечает на вопрос:

**«Не потерял ли единый мозг собственное принятое намерение во времени, не перепутал ли паузу с отказом, не вернулся ли к устаревшей цели и не продолжает ли он цель только из-за потраченных ресурсов?»**

Главный принцип: устойчивость защищает долгосрочную направленность мышления, а пересмотр защищает от слепой инерции. Ни одно из этих свойств не должно уничтожать другое.
