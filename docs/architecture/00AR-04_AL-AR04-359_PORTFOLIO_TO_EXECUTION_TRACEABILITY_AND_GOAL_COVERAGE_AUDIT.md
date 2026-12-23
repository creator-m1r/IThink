# AL-AR04-359 — Portfolio-to-Execution Traceability & Goal Coverage Audit

**ID:** AL-AR04-359  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-358  
**Research:** 58  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Назначение

AL-359 — read-only cross-owner audit of semantic traceability from an adopted portfolio goal through intention, commitment, plan, plan node, decision, action contract, authorization, dispatch, execution attempt, observed effect and verified outcome.

Он отвечает на два взаимосвязанных вопроса:

1. **Forward coverage:** у каждой принятой цели есть прослеживаемый путь к плану, исполнению и подтверждённому результату либо явная каноническая причина, почему путь сейчас отсутствует?
2. **Backward justification:** у каждого исполняемого/исполненного действия и каждого заявленного результата есть прослеживаемое основание в принятой цели, плане, решении и полномочии?

AL-359 обнаруживает:
- orphan goal — принятая цель исчезла из плана исполнения без канонической disposition;
- orphan plan node — исполняемый узел не имеет обоснованной цели/подцели;
- orphan decision — решение не связано с актуальным планом и целью;
- orphan action — действие не имеет актуального решения и полномочия;
- orphan outcome — результат не связан с конкретной попыткой и проверяемым критерием цели;
- broken lineage — связь нарушена изменением версии, статуса, полномочия, scope или контекста;
- false completion — исполнение объявлено успешным без подтверждения критерия исходной цели.

## 2. Existing architecture and non-duplication

Repository inspection reviewed the complete procedures and contracts of:

| Existing owner | Canonical responsibility | AL-359 boundary |
|---|---|---|
| AL-078 | Goal formation, intention and commitment lifecycle | Audits goal-to-execution coverage; does not manage goals |
| AL-027 / AL-079 | Goal-to-plan transformation, hierarchical planning, plan versions and scheduling | Audits trace links; does not create plans |
| AL-080 | Decision records, action contracts, authorization gates, execution commitments and outcome evaluation | Audits evidence lineage; does not select or authorize actions |
| AL-028 | ExecutionPacket, task materialization, dispatch, runtime attempts, acceptance and replanning interface | Audits task/action provenance; does not orchestrate runtime |
| AL-029 | Distributed workflow synchronization and recovery | Audits continuity evidence; does not recover workflows |
| AL-101 | Causal planning, action selection and consequence control | Consumes causal/effect links; does not plan or actuate |
| AL-222 | Unified goals, intentions, planning and execution control | Audits cross-owner correspondence; does not create a second integrated controller |
| AL-257 | Human Approval Record and decision/execution separation | Verifies approval references; does not approve |
| AL-356 | End-to-end execution lifecycle and cross-owner conformance | Consumes lifecycle conformance; AL-359 checks semantic goal/action coverage, not generic lifecycle mechanics |
| AL-357 | Temporal intention persistence, reconsideration and return-to-pursuit | Consumes lifecycle continuity; does not maintain intentions |
| AL-358 | Portfolio membership, joint goal coherence and interaction coverage | Uses its pinned portfolio as input; does not re-audit joint goal interactions |
| AL-072 / AL-130 | Decision provenance, trace and deterministic replay | Consumes existing provenance; does not create a second trace store |
| AL-044 | Evidence-constrained inference and answer verification | Consumes evidence verification where relevant |
| AL-272-62 | Closed-loop feedback, control approval and goal maintenance | Consumes maintenance evidence; does not control plants or actuators |

**No new goal registry, planner, plan store, decision engine, authorization gate, human approval mechanism, execution runtime, event ledger, outcome evaluator or trace database is authorized.** AL-359 builds transient read-only projections over canonical owner records.

## 3. Архитектурный пробел

The reviewed owners cover the individual mechanisms:
- AL-358 checks whether the goals and their plans compose as a coherent portfolio.
- AL-079 produces plans and plan branches.
- AL-080 records decisions, binds exact action contracts to authority and evaluates outcomes.
- AL-028 dispatches plan tasks and validates runtime results.
- AL-356 audits execution lifecycle semantics.
- AL-357 preserves intention continuity.

These responsibilities do not automatically provide one portfolio-wide audit proving that every included goal remains represented through the downstream chain and that every dispatched action has a valid upstream justification. The gap is not another executor; it is **bidirectional semantic trace coverage across owner boundaries**.

A valid plan may exist but never be selected. A selected action may not be authorized. A dispatch may time out after an external effect. A task may complete while its parent goal remains unsatisfied. A goal may be suspended legitimately, but its status must not silently disappear. A maintenance goal may be temporarily true but still require continuing observation.

## 4. Research basis and engineering interpretation

Research 58 supports the following distinctions:
1. Goals, intentions, plans, subgoals and actions are separate semantic objects.
2. An intention is a committed course of action, not merely a goal label.
3. Runtime execution selects and executes steps within intentions; plan selection and action execution are distinct transitions.
4. Goal lifecycles include suspension, resumption, abort, failure and dropping, not only success.
5. A goal specification and the plan chosen to achieve it are not the same object.
6. Goal success must be checked against its declared semantics and evidence, not inferred from the existence of a plan or successful action.
7. Maintenance goals differ from one-time achievement goals.
8. Debugging requires both forward and backward tracing through goal/plan execution.

The literature informs audit requirements; it does not prove that IThink's current data schemas already contain every required edge or receipt.

## 5. Термины

- **Trace node:** canonical typed entity owned by one existing subsystem.
- **Trace edge:** explicit, typed, version-bound relation between two canonical nodes.
- **Forward coverage:** path from an included goal to a current outcome or explicit disposition.
- **Backward justification:** path from an action/effect/outcome to its decision, plan and goal authority.
- **Orphan goal:** included adopted goal with neither valid downstream path nor canonical disposition.
- **Orphan action:** action/dispatch/attempt with no valid upstream goal-plan-decision-authorization lineage.
- **Orphan outcome:** claimed result without a verifiable link to an exact action attempt and goal criterion.
- **Disposition:** canonical state/reason such as achieved, maintenance, suspended, deferred, blocked, awaiting information, abstained, failed, dropped or aborted.
- **Coverage denominator:** exact set of goals, plan nodes, decisions, actions and outcomes included in each reported coverage ratio.
- **Maintenance obligation:** continuing observation/preservation requirement after an initial target condition becomes true.
- **Trace invalidation:** downstream evidence no longer valid because an upstream identity, revision, policy, scope, baseline or validity interval changed.

## 6. Input contract

Every audit case pins:

1. One Cognitive Identity.
2. AL-358 Portfolio Coherence Receipt and exact portfolio membership/inclusion policy.
3. Goal IDs/revisions, type, scope, success/failure predicates, owner and provenance.
4. Intention IDs/revisions, lifecycle episodes and commitment records from AL-078/357.
5. Parent-child goal and subgoal relations.
6. Published plan IDs/revisions, branches, node IDs and provenance from AL-027/079.
7. Decision IDs/revisions and exact goal/intention/plan/node bindings from AL-080.
8. Action contract IDs/versions/hashes, target, payload, scope and pre/postconditions.
9. Approval/authority receipts, nonce, expiry and exact action hash, including AL-257 when applicable.
10. Runtime session/task/attempt/ExecutionPacket/dispatch/delivery/start/checkpoint/result/acceptance references from AL-028/029.
11. Execution events, effect observations, artifacts, independent verification and external reconciliation.
12. Causal/effect evidence from AL-101 and AL-272-62 where applicable.
13. Policy, world, action schema, clock and resource versions required to interpret the trace.
14. Observation interval, event ordering and known gaps.
15. Before/after hashes for all canonical records read.

No missing edge is fabricated from labels, timestamps or inferred similarity.

## 7. Formal trace model

Let:
- (G) — included canonical goals;
- (I) — intentions and commitment episodes;
- (P) — published plan revisions and branches;
- (N) — plan nodes and parent-child dependencies;
- (D) — decision records;
- (A) — action contracts and exact payloads;
- (U) — approvals and authorization receipts;
- (X) — runtime tasks, attempts and dispatches;
- (E) — execution events and observed effects;
- (O) — artifacts, verification and outcome receipts;
- (R) — typed provenance-bearing relations;
- (V) — revisions, validity intervals and pinned baselines.

The transient trace graph is:

[
TG = (G cup I cup P cup N cup D cup A cup U cup X cup E cup O, R, V)
]

Forward trace:

[
F(g) = Goal ightarrow Intention ightarrow Plan ightarrow Node
ightarrow Decision ightarrow Action ightarrow Authorization
ightarrow Dispatch ightarrow Attempt ightarrow Effect ightarrow Outcome
]

The path may legitimately terminate in a canonical non-executable disposition rather than an outcome.

Backward trace:

[
B(o) = Outcome/Effect ightarrow Attempt ightarrow Dispatch
ightarrow Authorization ightarrow Action ightarrow Decision
ightarrow PlanNode ightarrow Plan ightarrow Goal/Commitment
]

A trace is valid only when each edge is supported by owner evidence, exact revisions, valid time interval and compatible scope. Missing links remain UNKNOWN/INCOMPLETE.

## 8. Coverage semantics

Coverage is never one unqualified percentage. The receipt reports separate denominators and numerators:
- goal-to-plan coverage;
- goal disposition coverage;
- plan-node-to-goal justification coverage;
- decision-to-plan binding coverage;
- action-to-decision/authorization coverage;
- dispatch-to-attempt evidence coverage;
- attempt-to-effect attribution coverage;
- effect-to-goal acceptance coverage;
- backward action/outcome justification coverage;
- maintenance-obligation continuity coverage.

For each measure, report:
- included count;
- covered count;
- uncovered count;
- unknown count;
- explicitly excluded count and reason;
- unavailable owner records;
- exact observation window;
- coverage policy version.

A 100% ratio is not allowed if the denominator excludes unknown or inaccessible included records without disclosure. Unknown and excluded are not the same state.

## 9. Алгоритмы AL359.01–AL359.36

### AL359.01 — Pin the traceability case

Resolve one Cognitive Identity, portfolio membership receipt, observation interval, world/policy baseline and audit cut-off. Pin all canonical owner revisions and trace windows.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.02 — Collect canonical portfolio membership

Read the AL-358 Portfolio Coherence Receipt and the canonical AL-078 goal set. Preserve inclusion, exclusion, unknown membership and reasons.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.03 — Resolve canonical goal identities

Bind each goal to stable identity, exact revision, type, scope, success/failure predicates, maintenance conditions, owner and provenance.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.04 — Resolve intention and commitment lineage

Read AL-078/357 intention and commitment receipts. Bind each lifecycle episode to the same goal identity while retaining revision and state history.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.05 — Resolve parent-child goal hierarchy

Collect parent goals, subgoals, dependency edges and the exact parent plan condition each child is expected to satisfy.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.06 — Resolve canonical plan revisions

Read AL-027/079 published plan IDs, revisions, goal bindings, branch identities, validity, status and provenance.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.07 — Resolve plan-node identities

Enumerate task, subtask, action, test, wait, observation, subgoal, compensation and terminal nodes without flattening their semantics.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.08 — Resolve decision records

Read AL-080 decision IDs/revisions and bind each decision to its exact goal, intention, plan, plan node, alternatives, policy, evidence and chosen/abstained outcome.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.09 — Resolve action contracts and authorization receipts

Read AL-080 action contract hashes, scope, subject, object, pre/postconditions, approvals, authority, nonce, expiry and final authorization result.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.10 — Resolve runtime task and dispatch records

Read AL-028 session, task, attempt, executor, ExecutionPacket, dispatch, delivery, start, checkpoint, result and acceptance references.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.11 — Resolve execution events and outcome evidence

Read AL-028/080/356 execution events, observations, side effects, independent verification, external-state reconciliation and acceptance receipts.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.12 — Build typed end-to-end trace graph

Construct a transient graph of canonical goal, intention, commitment, plan, node, decision, action, authorization, task, attempt, event, artifact and outcome identities.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.13 — Validate edge semantics and provenance

For each edge, verify relation type, source owner, target owner, exact revisions, creation/validity interval, provenance and evidence.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.14 — Validate goal-to-plan coverage

For each included goal, identify at least one current plan/branch or an explicit canonical non-executable disposition with reason, owner and reconsideration trigger.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.15 — Validate plan-to-goal justification

For each published plan and executable plan node, verify a valid goal, subgoal, commitment or explicitly permitted system-maintenance rationale.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.16 — Validate parent-child subgoal closure

Check that every subgoal maps to its parent dependency and that child completion/failure is reflected in the correct parent plan state.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.17 — Validate decision-to-plan-node binding

Check that each decision refers to the exact selected plan branch and node revision; detect detached decisions or decisions bound only by mutable labels.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.18 — Validate action-to-decision authorization

Check that every action contract is covered by the exact current decision and one-time authorization for its immutable payload hash.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.19 — Validate authorization-to-dispatch continuity

Check that dispatch subject, target, payload, scope, executor and time fall within the authorization; detect altered or expired grants.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.20 — Validate dispatch-to-execution evidence

Reconcile delivery, acknowledgement, start, progress, completion, failure, timeout and unknown outcome without inferring missing events.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.21 — Validate execution-to-effect attribution

Map observed effects and artifacts to the exact action attempt and distinguish predicted, attempted, observed and independently verified effects.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.22 — Validate effect-to-goal acceptance

Check that accepted effects satisfy the canonical goal's success criteria and do not rely solely on executor self-report where independent verification is required.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.23 — Audit bidirectional trace completeness

Run forward goal-to-outcome traversal and backward action/outcome-to-goal traversal; detect orphan goals, orphan plan nodes, orphan decisions and orphan actions.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.24 — Audit multi-goal action support

Where one action supports several goals, require separate typed support edges, scope compatibility and acceptance evidence for each goal.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.25 — Audit goal disposition coverage

For goals not currently executing, verify canonical achieved, maintenance, suspended, deferred, blocked, awaiting-information, abstained, failed, dropped or aborted state and reason.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.26 — Audit maintenance-goal continuity

Verify that maintenance goals retain ongoing observation/feedback obligations after an initial condition becomes true; no one-time success closes the maintenance contract.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.27 — Audit revision invalidation propagation

When goal, portfolio, plan, decision, action contract, policy or world baseline changes, identify all downstream edges and receipts that must be revalidated or invalidated.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.28 — Audit partial execution and compensation lineage

Preserve completed, partial, failed and unknown effects. Link compensation as a new authorized action while retaining the original action and effect history.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.29 — Audit suspension, resumption and return-to-pursuit

Check that paused or resumed execution retains goal identity, plan revision relation, completed work, pending obligations and fresh authorization where required.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.30 — Audit portfolio-level trace coverage

Measure goal, plan-node, decision, action and outcome coverage against explicit denominators and declared inclusion policy; expose excluded and unknown items.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.31 — Audit evidence independence and acceptance authority

Check verifier identity, source independence, acceptance authority, evidence provenance and any requirement for human or specialized approval.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.32 — Audit temporal and causal consistency

Verify event order, causal prerequisites, validity intervals, deadline windows and that outcome evidence follows the action it is claimed to verify.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.33 — Audit external obligations and side-effect closure

Trace external commitments, recipients, notifications, physical/financial/legal effects and unresolved obligations to their owning goal and authorized action.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.34 — Audit trace ambiguity and duplicate identities

Detect alias collisions, ambiguous parent links, duplicated attempts, reused identifiers, missing references and edges inferred from names alone.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.35 — Route trace defects to canonical owners

Assign goal/lifecycle defects to AL-078/357; plan defects to AL-027/079; decision/authorization to AL-080/257; runtime to AL-028/029; provenance to AL-072/130; causal/control to AL-101/222/272-62.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

### AL359.36 — Produce bounded deterministic traceability receipt

Emit read-only forward/backward coverage, orphan findings, invalidated links, unknowns, owner routes, pinned revisions and non-mutation proof.

**Выход:** read-only trace finding with exact identities/revisions, relation type, provenance, evidence, uncertainty and canonical owner route.

## 10. Инварианты INV359-01–INV359-44

- **INV359-01:** AL-359 is a read-only cross-owner traceability audit, not a goal manager, planner, decision engine, authorization gate, executor, outcome evaluator or trace store.
- **INV359-02:** AL-359 consumes the AL-358 portfolio membership/coherence receipt and canonical AL-078 goal records.
- **INV359-03:** Canonical owners retain authority over all lifecycle, planning, decision, authorization, dispatch, execution and acceptance transitions.
- **INV359-04:** Goal, intention, commitment, plan, plan node, decision, action contract, authorization, runtime task, attempt, event, artifact and outcome are distinct typed entities.
- **INV359-05:** Every trace edge binds exact canonical source and target identities and revisions.
- **INV359-06:** Display names, labels, descriptions and positional indexes are not sufficient identity evidence.
- **INV359-07:** Every edge records relation type, owner, provenance, validity interval and evidence.
- **INV359-08:** Missing references produce UNKNOWN or INCOMPLETE, not an inferred valid edge.
- **INV359-09:** Every included goal is represented in the audit denominator, including blocked, deferred and suspended goals.
- **INV359-10:** Portfolio exclusions require an explicit inclusion-policy reason and owner receipt.
- **INV359-11:** An adopted goal must have a current plan path or an explicit canonical disposition.
- **INV359-12:** A published plan must be traceable to a valid goal, subgoal, commitment or explicitly permitted maintenance rationale.
- **INV359-13:** Every executable plan node has a justified parent plan and goal scope.
- **INV359-14:** Every subgoal has a parent dependency and a defined completion/failure effect on the parent plan.
- **INV359-15:** A plan's existence does not prove selection, authorization, dispatch or execution.
- **INV359-16:** A decision record does not prove that its selected action was dispatched.
- **INV359-17:** An action contract does not prove that the action was authorized.
- **INV359-18:** Authorization is bound to the exact payload hash, subject, target, scope, nonce and validity window.
- **INV359-19:** Any payload, target, scope, policy or context change invalidates dependent authorization evidence as required by AL-080.
- **INV359-20:** Every dispatched action has an exact current decision and authorization lineage.
- **INV359-21:** Every runtime attempt refers to the exact task, plan version and execution packet.
- **INV359-22:** Dispatch, delivery, acceptance, start, progress, completion and verified outcome remain distinct events.
- **INV359-23:** Timeout or missing acknowledgement is not proof that an action did not execute.
- **INV359-24:** Attempted effects, observed effects and independently verified effects remain distinct.
- **INV359-25:** Execution success does not by itself prove goal achievement.
- **INV359-26:** Goal achievement requires the canonical goal's success criteria and sufficient evidence.
- **INV359-27:** Maintenance goals retain ongoing observation and preservation obligations after a condition first becomes true.
- **INV359-28:** Suspended, resumed, deferred, blocked, failed, dropped and aborted goals require canonical lifecycle receipts and reasons.
- **INV359-29:** Every action and outcome must have a valid backward path to a goal, plan node, decision and authorization, unless a documented system-maintenance exception applies.
- **INV359-30:** Every adopted goal must have a forward path to an outcome or explicit non-executable disposition.
- **INV359-31:** One action may support multiple goals only through explicit per-goal support edges and acceptance criteria.
- **INV359-32:** Compensation is a new action with its own decision and authorization lineage; it does not erase the original effect.
- **INV359-33:** Partial execution preserves completed, pending, failed and unknown effects separately.
- **INV359-34:** Goal, plan, portfolio, decision, action, policy or world revision changes invalidate affected downstream trace claims.
- **INV359-35:** Coverage denominators are explicit; excluded, unknown and unavailable records cannot be silently removed.
- **INV359-36:** Independent verification requirements are inherited from the canonical acceptance contract and cannot be bypassed by executor self-report.
- **INV359-37:** Event order and causal dependencies must be consistent with the pinned time and clock semantics.
- **INV359-38:** External commitments, notifications and side effects remain traceable until their obligations are closed or explicitly unresolved.
- **INV359-39:** Ambiguous or duplicated identities cannot be repaired by matching labels or nearest timestamps alone.
- **INV359-40:** AL-359 never creates, edits, drops, reprioritizes or marks a canonical goal achieved.
- **INV359-41:** AL-359 never creates plans, decisions, action contracts, approvals, authorizations, dispatches or execution events.
- **INV359-42:** AL-359 never issues commands, retries actions, compensates effects or reserves resources.
- **INV359-43:** Identical pinned inputs, owner receipts and audit policy yield deterministic traceability receipts.
- **INV359-44:** Canonical before/after hashes prove the audit is non-mutating.
- **INV359-45:** Verdicts are bounded by portfolio membership, exact revisions, owner evidence, observation interval and trace coverage.

## 11. Десять временных read-only projections

### 1. PortfolioGoalCoverageProjection

all included goals, exclusions, dispositions and denominator bindings. Временная read-only projection; не canonical store.

### 2. GoalIntentionCommitmentLineageProjection

canonical goal identities, intention episodes, commitment scopes and lifecycle transitions. Временная read-only projection; не canonical store.

### 3. PlanAndSubgoalTraceProjection

plan revisions, branches, nodes, parent-child dependencies and goal bindings. Временная read-only projection; не canonical store.

### 4. DecisionAndActionAuthorizationTraceProjection

decision records, action contract hashes, approvals, authority, nonce and expiry. Временная read-only projection; не canonical store.

### 5. RuntimeDispatchAttemptTraceProjection

task instances, ExecutionPackets, dispatches, acknowledgements, attempts and checkpoints. Временная read-only projection; не canonical store.

### 6. ExecutionEffectEvidenceProjection

predicted, attempted, observed and independently verified effects and artifacts. Временная read-only projection; не canonical store.

### 7. ForwardGoalOutcomeCoverageProjection

goal-to-plan-to-action-to-outcome paths and explicit dispositions. Временная read-only projection; не canonical store.

### 8. BackwardActionGoalJustificationProjection

action/outcome-to-decision-to-plan-to-goal paths and orphan findings. Временная read-only projection; не canonical store.

### 9. RevisionInvalidationAndTemporalProjection

stale links, revision dependencies, event order, validity intervals and causal constraints. Временная read-only projection; не canonical store.

### 10. PortfolioExecutionTraceabilityReceipt

bounded coverage, orphan findings, unknowns, owner routes and non-mutation proof. Временная read-only projection; не canonical store.

## 12. Trace edge taxonomy

| Edge | Meaning | Required evidence |
|---|---|---|
| GOAL_HAS_INTENTION | Goal is pursued by an intention episode | AL-078/357 canonical binding |
| INTENTION_HAS_COMMITMENT | Intention has an internal/external commitment | Commitment identity and scope |
| GOAL_DECOMPOSED_TO | Parent goal is decomposed into a subgoal | Parent plan dependency |
| GOAL_HAS_PLAN | Plan revision is published for goal | AL-027/079 plan publication |
| PLAN_HAS_NODE | Node belongs to exact plan revision | Node identity and plan version |
| NODE_SUPPORTS_GOAL | Node contributes to a goal criterion | Explicit support relation |
| NODE_HAS_DECISION | Decision covers exact node/action candidate | AL-080 Decision Record |
| DECISION_SELECTS_ACTION | Decision selects exact action contract | Decision/action hash binding |
| ACTION_AUTHORIZED_BY | Action is covered by authorization | Gate receipt, scope, nonce, expiry |
| ACTION_DISPATCHED_AS | Action maps to runtime task/dispatch | AL-028 dispatch receipt |
| DISPATCH_HAS_ATTEMPT | Dispatch is associated with exact attempt | Attempt and delivery evidence |
| ATTEMPT_PRODUCED_EFFECT | Attempt is causally linked to effect | Runtime observation/effect evidence |
| EFFECT_SATISFIES_CRITERION | Effect supports goal success predicate | Goal criterion and verifier receipt |
| GOAL_HAS_DISPOSITION | Goal is in a canonical non-executing lifecycle state | Owner state/reason/trigger |
| COMPENSATES | New action compensates for earlier effect | Separate decision/authorization lineage |
| INVALIDATES | Revision change invalidates a dependent edge | Version/dependency receipt |

The taxonomy is a transient mapping vocabulary. Canonical owners retain their own schemas and relation names.

## 13. Goal disposition and maintenance semantics

A goal without a current executable path is not automatically an orphan if the canonical owner records a valid disposition:
- **SUSPENDED:** intention is paused, with reason and resumption condition.
- **DEFERRED:** pursuit is postponed under a declared trigger/time.
- **BLOCKED:** required dependency, authority, information or resource is unavailable.
- **AWAITING_INFORMATION:** a named evidence request is outstanding.
- **ABSTAINED:** the system has deliberately not selected an action, with reason and review condition.
- **FAILED:** goal success is no longer reachable under its declared failure semantics.
- **DROPPED/ABORTED:** canonical owner has performed the corresponding lifecycle transition.
- **ACHIEVED:** success criteria have been verified.
- **MAINTENANCE:** condition is currently satisfied but remains under observation/preservation obligations.

A maintenance goal cannot be closed by a one-time achievement receipt. Its ongoing monitoring path must be linked to the appropriate feedback/control owner and current observation contract.

## 14. Partial execution, uncertainty and compensation

The audit distinguishes:
- planned;
- selected;
- authorized;
- dispatched;
- delivered;
- accepted;
- started;
- partially executed;
- completed;
- observed;
- independently verified;
- reconciled;
- unknown.

Timeout does not prove non-execution. A partial effect is not discarded when a task fails. Compensation is a new action, not erasure of the old event. The compensation action requires its own goal/decision/authorization path and is linked to the original effect with a compensates relation. An unresolved external effect remains open in the receipt.

## 15. Revision and invalidation propagation

An upstream change can invalidate downstream trace evidence:
- goal revision → intention/commitment/plan support and acceptance criteria;
- portfolio membership revision → coverage denominator and cross-goal assumptions;
- plan revision → node identity, decision selection, task materialization and downstream action links;
- decision revision → action selection and authorization;
- action payload/target/scope change → authorization and dispatch eligibility;
- policy/capability/approval expiry → authorization validity;
- world/causal baseline change → preconditions, predicted effects and acceptance evidence;
- execution schema change → event interpretation and result verification.

AL-359 identifies affected links; only the canonical owner may invalidate or reissue its own records.

## 16. Verdict classes

- TRACE_COMPLETE_WITHIN_OBSERVED_BOUNDARY
- TRACE_COVERAGE_INCOMPLETE
- ORPHAN_GOAL
- GOAL_WITH_VALID_NONEXECUTABLE_DISPOSITION
- ORPHAN_PLAN_NODE
- ORPHAN_DECISION
- ORPHAN_ACTION
- ORPHAN_DISPATCH
- ORPHAN_EXECUTION_ATTEMPT
- ORPHAN_EFFECT
- ORPHAN_OUTCOME
- INVALID_GOAL_TO_PLAN_BINDING
- INVALID_DECISION_TO_PLAN_BINDING
- INVALID_ACTION_AUTHORIZATION_BINDING
- INVALID_AUTHORIZATION_TO_DISPATCH_BINDING
- INVALID_ATTEMPT_TO_EFFECT_ATTRIBUTION
- GOAL_ACHIEVEMENT_UNVERIFIED
- FALSE_COMPLETION_CANDIDATE
- MAINTENANCE_OBLIGATION_GAP
- SUBGOAL_PARENT_CLOSURE_GAP
- MULTI_GOAL_SUPPORT_UNPROVEN
- STALE_TRACE_EDGE
- REVISION_INVALIDATION_REQUIRED
- PARTIAL_EFFECT_UNRECONCILED
- COMPENSATION_LINEAGE_INCOMPLETE
- INDEPENDENT_VERIFICATION_MISSING
- EXTERNAL_OBLIGATION_OPEN
- TRACE_IDENTITY_AMBIGUOUS
- OWNER_RECEIPT_UNAVAILABLE
- UNKNOWN

A verdict is bounded by the pinned portfolio membership, exact revisions, observation interval, owner evidence and coverage policy. It is not a guarantee that every real-world effect was observed.

## 17. Canonical owner routing

- **AL-078/357:** goal, intention, commitment and disposition lineage.
- **AL-027/079:** plan publication, branch, plan node and goal-to-plan mapping.
- **AL-080:** Decision Record, Action Contract, authorization, execution commitment and outcome evaluation.
- **AL-257:** human approval identity, scope, signature and decision/execution separation.
- **AL-028/029:** runtime task, dispatch, attempt, event, acceptance and recovery references.
- **AL-072/130:** provenance, trace integrity and deterministic replay.
- **AL-101/222:** causal and integrated goal/plan/action semantics.
- **AL-272-62:** maintenance feedback, control approval and observed condition continuity.
- **AL-044:** evidence sufficiency and claim-level verification.
- **AL-356:** generic execution lifecycle conformance.
- **AL-358:** portfolio membership and coherence assumptions.

AL-359 routes findings; it cannot repair owner records or authorize state transitions.

## 18. Output contract

Read-only Portfolio-to-Execution Traceability Receipt:
- Cognitive Identity, AL-358 portfolio receipt and exact inclusion policy;
- exact canonical nodes and revisions;
- typed forward/backward trace graph and edge provenance;
- goal-to-plan and goal disposition coverage;
- plan-node-to-goal justification coverage;
- decision-to-plan and action-to-authorization coverage;
- dispatch-to-attempt and attempt-to-effect attribution;
- effect-to-goal acceptance and independent verification;
- orphan goal/plan-node/decision/action/dispatch/effect/outcome findings;
- maintenance, partial execution, compensation and external obligation status;
- revision invalidation dependencies;
- coverage denominators, unknowns, exclusions and unavailable owners;
- canonical owner routes;
- bounded verdict and before/after non-mutation proof.

No goal, plan, decision, action, authorization, dispatch, execution event, acceptance decision or trace record is created or modified.

## 19. Acceptance criteria

- Forward goal-to-outcome and backward action-to-goal traversal are both specified.
- Every trace node is typed and bound to canonical identity/revision.
- Every trace edge has owner, relation, provenance, validity and evidence.
- Adopted goals remain in the coverage denominator, including blocked/suspended/deferred states.
- Every goal has a plan path or explicit canonical disposition.
- Every executable plan node and action has valid upstream goal justification.
- Every action is bound to exact decision and authorization payload/scope.
- Dispatch and execution evidence bind to the exact authorized action.
- Attempted, observed and verified effects remain distinct.
- Goal achievement requires its own success criteria and adequate evidence.
- Maintenance goals retain ongoing observation obligations.
- Partial effects, timeout ambiguity and compensation lineage are preserved.
- Revision changes invalidate dependent trace claims.
- Coverage ratios disclose denominator, unknowns and exclusions.
- Independent verification requirements are enforced as declared by canonical acceptance contracts.
- External commitments and side effects remain traceable until closed or explicitly unresolved.
- Audit remains read-only and deterministic.

## 20. EXP-272 — 84 scenarios

Полный набор T272-001–T272-084 находится в docs/experiments/272_AL359_PORTFOLIO_EXECUTION_TRACEABILITY_VALIDATION_PLAN.md.

## 21. Maturity and implementation boundary

**L1 — current:** Research 58, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections and EXP-272 plan.

**L2 — before implementation:**
1. Owner review by AL-078/357, AL-027/079, AL-080, AL-257, AL-028/029, AL-072/130, AL-101/222, AL-272-62, AL-044, AL-356 and AL-358.
2. Inspect real canonical schemas, identifiers, revisions, event references and lifecycle receipts.
3. Verify that every required edge is published by a canonical owner; do not infer missing edges.
4. Define exact coverage denominators and inclusion semantics.
5. Map maintenance, external obligation, partial effect and compensation semantics.
6. Establish independent verification rules and authority boundaries.
7. Create fixtures for orphan nodes, revision invalidation, goal disposition, false completion and both traversal directions.
8. Implement only read-only adapters after owner approval.
9. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:** exact trace identities, both traversal directions, goal coverage, action justification, authorization binding, dispatch attribution, effect verification, maintenance continuity, revision invalidation, unknown coverage and non-mutation.

**L4:** production assurance only after canonical owner review and independent validation. No universal claim of complete real-world observation is implied.

## 22. Open questions

1. Which canonical owner publishes the authoritative goal-to-plan support edge?
2. Are plan-node identities stable across plan revisions, or must every revision receive new node identities?
3. Which owner publishes the canonical relation between an AL-080 decision and a specific AL-028 task instance?
4. Which event proves that an external action actually occurred when acknowledgement is missing?
5. Which verifier is independent for each class of goal success criterion?
6. How are maintenance goals represented in the portfolio denominator and their ongoing acceptance contracts?
7. Which dispositions are terminal, resumable or subject to review?
8. How are shared actions linked to multiple goals without conflating their acceptance criteria?
9. How are external obligations represented after internal plan completion?
10. What minimum provenance is mandatory for each edge across legacy owner schemas?

## 23. Итоговый архитектурный контракт

AL-359 отвечает на вопрос:

**«Можем ли мы для каждой принятой цели проследить её путь до подтверждённого результата или честно зафиксированной причины остановки — и можем ли мы для каждого фактического действия доказать, ради какой цели, по какому плану, на основании какого решения и с каким полномочием оно было совершено?»**

Главный принцип: единый цифровой мозг должен сохранять не только состояние целей и событий, но и проверяемую смысловую связь между ними. Нельзя считать наличие плана исполнением, исполнение — достижением цели, а отсутствие записи — доказательством отсутствия действия.