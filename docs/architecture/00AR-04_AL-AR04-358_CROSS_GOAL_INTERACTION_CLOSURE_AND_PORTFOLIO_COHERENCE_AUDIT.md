# AL-AR04-358 — Cross-Goal Interaction Closure & Portfolio Coherence Audit

**ID:** AL-AR04-358  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-357  
**Research:** 57  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Назначение

AL-358 — read-only cross-owner audit of whether a version-pinned set of individually adopted goals, intentions, commitments and their candidate plans composes into a coherent joint portfolio under one declared world, policy, temporal and resource context.

Он отвечает на вопрос:

**«Может ли единый IThink доказать, что все включённые в портфель цели совместимы не только по отдельности, но и совместно; что их планы не уничтожают необходимые условия друг друга; что общие ресурсы и временные интервалы согласованы; что полезные синергии и общие подзадачи обнаружены; и что неизвестные взаимодействия не выдаются за независимость?»**

AL-358 не выбирает цели, не строит планы и не распределяет ресурсы. Он проверяет полноту и согласованность межсистемных свидетельств уже существующих владельцев.

## 2. Existing architecture and non-duplication

Repository inspection reviewed the canonical responsibilities and procedures of:

| Existing owner | Canonical responsibility | AL-358 boundary |
|---|---|---|
| AL-078 | Goal formation, conflict detection/resolution, intention lifecycle and commitments | Audits cross-goal interaction closure across a portfolio; does not decide goal conflicts |
| AL-079 Planning | Hierarchical planning, plan search, scheduling, contingency and replanning | Audits composition of existing plan alternatives; does not generate or select plans |
| AL-079 Value Model | Normative constraints and ethical trade-off adjudication | Audits combined constraint evidence; does not adjudicate values |
| AL-032 | Utility modelling and risk-sensitive choice | Preserves decision criteria; does not rank goals |
| AL-046 | Cognitive resource budgeting and multi-constraint scheduling | Audits demand/capacity evidence; does not allocate resources |
| AL-047 / AL-076 | Resource-aware workflow and runtime resource arbitration | Audits cross-goal resource compatibility; does not arbitrate |
| AL-065 | Knowledge validity and dependency impact propagation | Audits shared prerequisites and impact closure; does not maintain dependencies |
| AL-072 / AL-130 | Decision trace, provenance and deterministic replay | Consumes trace/provenance; does not create a second ledger |
| AL-084 | Delegation and shared workspace governance | Audits shared work/ownership compatibility; does not delegate |
| AL-094 | Temporal horizon and counterfactual scenario governance | Consumes horizon/scenario evidence; does not forecast |
| AL-101 | Causal planning, action selection and consequence control | Audits cross-plan effects; does not plan or actuate |
| AL-242 | Civilian operations research and resource optimization | Consumes optimization evidence; does not optimize |
| AL-272-59 | Evidence arbitration and coherence maintenance | Routes evidence conflicts; does not arbitrate |
| AL-272-60 | Alternative-world simulation | Consumes scenario evidence; does not create or simulate branches |
| AL-272-61 | Causal planning, multiobjective plan evaluation and robust plan comparison | Audits composition across multiple goals; does not compare a single goal's plan portfolio |
| AL-356 | Execution lifecycle and cross-owner conformance | Consumes execution contracts; does not schedule |
| AL-357 | Temporal intention persistence and return-to-pursuit | Consumes temporal identity/continuity receipts; does not maintain goals |

**No new goal manager, goal registry, deliberation engine, plan generator, portfolio optimizer, scheduler, resource allocator, dependency store, causal simulator, execution runtime or action interface is authorized.** AL-358 reads canonical owner records and produces bounded audit findings. Missing evidence is reported as UNKNOWN/POTENTIAL, not invented.

## 3. Архитектурная проблема

AL-078 already checks conflicts when goals are formed and revised. AL-079 plans and schedules work. AL-272-61 evaluates alternatives and multiobjective trade spaces for a planning problem. Yet those responsibilities do not by themselves prove that independently valid goals and their selected plans compose into one coherent portfolio.

Examples:

1. Two goals are logically compatible but require the same exclusive resource during overlapping intervals.
2. A plan for goal A removes a condition that goal B must preserve between two of its steps.
3. Three goals each consume a portion of a shared capacity; every pair is feasible, but all three together exceed the total capacity.
4. Two goals require separate trips to the same location and could share one compatible subplan, but independent planning duplicates cost.
5. A goal creates an enabling condition for another goal; ignoring this positive interaction hides a lower-cost combined opportunity.
6. A shared prerequisite fails, invalidating multiple goal plans through one dependency.
7. Individually safe actions produce an unsafe combined state or violate a protected condition.
8. Two goals appear conflicting at goal level, but alternative plan branches remove the conflict.
9. Two plans have compatible final states but one intermediate action violates another plan's in-condition.
10. A supposed synergy is only correlation, or a shared subplan does not satisfy all linked acceptance criteria.

A binary pairwise conflict check is insufficient: interactions can be directed, asymmetric, conditional, temporal, causal, resource-dependent or higher-order. Conversely, an absence of observed conflict is not proof of independence when models or owner receipts are incomplete.

## 4. Scope

### In scope
- explicit portfolio membership and inclusion policy;
- exact goal/intention/commitment/plan identity and revision bindings;
- common world, policy and temporal baseline compatibility;
- goal-level versus plan-level interaction distinctions;
- pairwise positive, negative and unknown interaction relations;
- logical final-state compatibility;
- preconditions, in-conditions, protected conditions and preparatory effects;
- shared prerequisites and dependency coupling;
- positive enabling and synergy claims;
- redundant effort and shared subplan compatibility;
- necessary, possible and selected-plan resource demands;
- consumable, reusable, exclusive, renewable and capacity-limited resources;
- cumulative resource feasibility for three or more goals;
- interval-based temporal compatibility and deadlines;
- direct, indirect, intermediate and delayed causal effects;
- external commitment interactions;
- normative and safety composition;
- higher-order interaction sets and search coverage;
- decomposition and independence assumptions;
- uncertainty and missing interaction evidence;
- portfolio objective comparability and Pareto incomparability;
- version freshness and stale relation invalidation;
- read-only portfolio coherence receipt.

### Explicitly out of scope
- forming, accepting, ranking, reprioritizing, suspending or abandoning goals;
- deciding which goals should be pursued;
- generating or selecting plans;
- scheduling actions or reserving/allocating resources;
- solving a new global optimization problem;
- merging distinct goals into one goal;
- automatically creating a new goal to resolve interference;
- executing, authorizing or notifying external parties;
- treating positive synergy as permission to change commitments;
- asserting complete interaction closure when source models are incomplete.

## 5. Research basis and engineering interpretation

Research 57 supports the following distinctions:

1. Multiple goals can positively or negatively interact.
2. Goal interactions include resources and conditions, not only desired final states.
3. Effects can violate conditions another goal must maintain during execution.
4. Preparatory effects achieved by one plan step may need protection until dependent steps complete.
5. Positive interaction includes enabling and synergy; a rational system should not only avoid conflict but also recognize compatible shared opportunities.
6. Goal-level and plan-level incompatibility are different; alternate plans may alter the relationship.
7. Multiple separately planned goals can be combined only under explicit interaction assumptions.
8. Resource requirements may be necessary, possible or specific to the selected plan; consumable and reusable resources differ.
9. Pairwise interaction analysis cannot establish higher-order portfolio feasibility in general.
10. A relation's absence from the model is not evidence that the relation is absent in the world.

These are audit constraints and research-derived hypotheses, not a guarantee that every interaction is observable or decidable in IThink.

## 6. Термины

- **Portfolio:** version-pinned set of included goals, intentions, commitments and relevant plan branches under a declared inclusion rule.
- **Goal-level interaction:** relation between goal contracts independent of a particular selected plan.
- **Plan-level interaction:** relation induced by specific plan revisions, action schemas, intervals, preconditions and effects.
- **Positive interaction:** evidence-backed contribution where one goal/plan enables, protects, accelerates or reduces cost/risk for another.
- **Negative interference:** effect that blocks, delays, invalidates or makes another goal/plan infeasible or unsafe.
- **Protected condition:** state required to remain true during a declared interval or until a dependent step completes.
- **Preparatory effect:** intermediate condition established by one step and relied upon by a later step.
- **Necessary resource:** resource required by every currently known valid plan for a goal within the declared model.
- **Possible resource:** resource required by at least one currently known plan alternative.
- **Selected-plan demand:** resource demand of one exact plan revision.
- **Higher-order interaction:** interaction that appears only for a subset of three or more goals/plans.
- **Shared subplan:** one canonical work segment referenced by multiple goals under compatible scope, ownership and acceptance contracts.
- **Synergy:** supported positive contribution beyond mere coexistence; not itself an authorization or ranking.
- **Independence claim:** bounded assertion that specified interaction classes are absent under explicit model and coverage assumptions.
- **Portfolio coherence:** compatibility of the included set under pinned contracts and declared observation/model boundaries.

## 7. Input contract

Every audit case pins:

1. One Cognitive Identity.
2. A versioned portfolio inclusion rule and explicit observation time/interval.
3. Goal IDs, revisions, status, scope, predicates, success/failure criteria and provenance.
4. Intention IDs/revisions and lifecycle/validity receipts from AL-078/357.
5. Commitment IDs, recipient, scope, deadlines, conditions, authority and notification/approval requirements.
6. Plan IDs/revisions and all considered branches from AL-079/AL-272-61.
7. Action schema revisions, preconditions, effects, in-conditions, protected conditions, preparatory effects and side effects.
8. Common world baseline, causal-model versions, policy versions and applicability boundaries.
9. Resource demand profiles: units, quantity, capacity, consumability, exclusivity, reuse, duration and uncertainty.
10. Temporal intervals, precedence constraints, deadlines, validity windows and horizon semantics.
11. Shared prerequisites, dependencies, common subplans and ownership records.
12. Normative, legal, authority and safety constraints.
13. Objective vectors, units, stakeholder source and non-comparability declarations.
14. Scenario/uncertainty evidence from AL-094/AL-272-60 where relevant.
15. Source completeness, search limits, missing effects, unavailable branches and known blind spots.
16. Before/after hashes for canonical records.

No plan or portfolio state is mutated. No missing interaction is inferred as a fact.

## 8. Formal conformance model

Let:
- (G) be the included goal set;
- (I) be the linked intention/commitment set;
- (P_g) be the plan-branch set for goal (g);
- (W) be the pinned world/policy baseline;
- (R) be the typed resource model;
- (T) be temporal intervals and precedence relations;
- (E) be causal/action effects and protected conditions;
- (D) be shared prerequisites and dependencies;
- (N) be normative/safety constraints;
- (M) be the observed interaction relation set;
- (U) be uncertainty, missing coverage and search limits.

AL-358 computes:

[
Receipt = AuditPortfolioCoherence(G,I,P_g,W,R,T,E,D,N,M,U)
]

For each relation, the audit records polarity, direction, scope, interval, involved revisions, evidence and uncertainty. It separately evaluates pairwise and higher-order interaction coverage. A PASS is permitted only within declared source coverage and search bounds.

## 9. Алгоритмы AL358.01–AL358.36

### AL358.01 — Pin the portfolio audit case

Resolve one Cognitive Identity, portfolio membership rule, observation time, world/policy baseline, goal/intention/commitment revisions and authority boundary. Include active, suspended-but-valid and otherwise relevant goals under the declared inclusion policy.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.02 — Collect canonical goal contracts

Read AL-078 goal predicates, success/failure conditions, hard constraints, soft objectives, stakeholders, authority, obligations, status and provenance. Do not copy or mutate canonical goal records.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.03 — Collect intention and commitment bindings

Resolve which intentions and external commitments implement each goal, including revision lineage, deadlines, recipient, conditions and approval constraints.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.04 — Collect plan alternatives per goal

Read AL-079 and AL-272-61 plan branches, exact revisions, baseline bindings, action schemas, preconditions, effects, duration, resource profiles and plan status.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.05 — Pin a common world and policy context

Verify that all compared plans refer to compatible world snapshots, causal models, policy versions, units, coordinate frames and observation intervals.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.06 — Normalize goal and plan scope

Normalize entity, population, geography, time horizon, lifecycle interval, success criteria, units and affected parties while preserving source values.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.07 — Construct the portfolio membership graph

Represent included goals, intentions, commitments, plans, branches, owners and dependency references; mark excluded or unavailable records explicitly.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.08 — Extract goal-level interaction claims

Collect declared positive, negative, prerequisite, enabling, maintaining, blocking, redundant, duplicate and independent relations from canonical owners.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.09 — Extract plan-level interaction claims

Derive candidate interaction evidence from action preconditions/effects, in-conditions, protected conditions, preparatory effects, causal links and plan intervals.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.10 — Build the pairwise interaction matrix

For each relevant pair, classify observed relation, direction, polarity, affected interval, exact revisions, evidence and unresolved assumptions.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.11 — Detect final-state logical incompatibility

Check whether jointly required predicates or success conditions are mutually inconsistent under the same entity, scope and time semantics.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.12 — Detect protected-condition interference

Check whether effects or intermediate steps of one plan can violate another plan's required in-conditions, invariants, safety conditions or achieved preparatory effects.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.13 — Detect shared-prerequisite coupling

Identify prerequisites, assets, approvals, information, infrastructure and enabling conditions shared by multiple goals; preserve failure propagation and ownership.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.14 — Detect positive enabling and synergy

Identify evidence-backed contributions where one goal or plan enables, protects, accelerates or reduces the cost/risk of another without treating correlation as causation.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.15 — Detect redundancy and duplicate effort

Identify overlapping outputs, repeated acquisition, duplicate subgoals or reusable work; verify semantic equivalence, scope, version and acceptance criteria before declaring reuse.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.16 — Audit shared subplan compatibility

Check whether a common subplan can satisfy each linked goal's requirements, authority, acceptance criteria, ownership, provenance and lifecycle without silently merging goals.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.17 — Audit plan-level alternatives

Compare selected and unselected branches to determine whether an apparent goal conflict is avoidable through a compatible alternative plan.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.18 — Audit resource demand semantics

Separate necessary, possible and selected-plan demands; distinguish consumable, reusable, capacity-limited, exclusive, renewable and time-windowed resources with units.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.19 — Detect cumulative portfolio capacity violations

Aggregate simultaneous and sequential demand over the full portfolio; detect higher-order overloads that no pairwise check reveals.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.20 — Audit temporal interval compatibility

Compare complete resource-use and protected-condition intervals, deadlines, precedence, overlap, waiting periods and temporal windows; do not rely on point timestamps alone.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.21 — Audit causal side-effect closure

Trace direct, indirect, delayed and intermediate effects across plans to identify cross-goal interference, shared benefits and unowned consequences.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.22 — Audit external commitment interactions

Check recipients, contractual scope, deadlines, exclusivity, notifications, approvals and conflicts among commitments without inferring consent or authority.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.23 — Audit normative and safety constraint composition

Verify that combined pursuit does not violate a hard constraint, right, policy, safety boundary or protected party even when each goal is individually admissible.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.24 — Detect higher-order interaction sets

Search triples and larger subsets where aggregate effects, shared capacities, logical conditions or dependencies create interaction absent from every pair.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.25 — Verify independence claims and decomposition boundaries

Require evidence that omitted cross-links are irrelevant under declared scope; record assumptions that permit separate planning or optimization.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.26 — Audit uncertainty and model incompleteness

Propagate unknown action effects, missing resource profiles, uncertain durations, incomplete goal relations and model mismatch into UNKNOWN/POTENTIAL findings.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.27 — Audit portfolio temporal horizon compatibility

Check whether goals with different horizons or validity windows can coexist and whether short-horizon actions undermine long-horizon conditions.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.28 — Audit interaction direction and asymmetry

Preserve directional effects: G1 may enable G2 while G2 does not enable G1; avoid collapsing asymmetric dependencies into undirected compatibility.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.29 — Audit interaction version freshness

Verify that goal, plan, action, world, policy, resource and causal-model revisions used by interaction claims remain compatible and current.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.30 — Audit portfolio-level objective comparability

Preserve objective vectors, stakeholder provenance, units, non-comparable dimensions and Pareto alternatives; reject implicit aggregation or hidden scalarization.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.31 — Audit conflict response traceability

For known conflicts, verify the canonical owner recorded its resolution, sequencing, suspension, alternative plan, escalation or abstention; AL-358 does not choose the response.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.32 — Audit synergy realization claims

Distinguish theoretical synergy from selected-plan synergy and observed realized benefit; require causal/evidence provenance and preserve uncertainty.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.33 — Audit residual interaction coverage

Identify unclassified pairs, higher-order subsets, missing action schemas, unobserved side effects and unverified independence claims; quantify only the observed coverage denominator.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.34 — Route findings to canonical owners

Assign each interaction defect to AL-078, AL-079, AL-032, AL-046/047/076, AL-065, AL-084, AL-094, AL-101, AL-242, AL-272-59/60/61 or AL-356.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.35 — Produce bounded portfolio coherence verdict

Generate read-only findings for the exact portfolio membership, revisions, baseline, time horizon, interaction coverage and model assumptions.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

### AL358.36 — Prove non-mutation and reproducibility

Verify canonical before/after hashes and deterministic audit receipts for identical pinned inputs, owner evidence and audit policy.

**Выход:** read-only portfolio finding with exact portfolio membership, goal/plan revisions, interaction relation, temporal scope, evidence, uncertainty boundary and canonical owner route.

## 10. Инварианты INV358-01–INV358-44

- **INV358-01:** AL-358 is a read-only cross-owner audit, not a goal deliberator, portfolio optimizer, plan generator, scheduler or resource allocator.
- **INV358-02:** AL-358 does not replace AL-078 goal conflict detection, resolution or intention lifecycle.
- **INV358-03:** AL-358 does not replace AL-079 planning, plan search, scheduling or contingency management.
- **INV358-04:** AL-358 does not replace AL-032 utility/risk choice policy or AL-079 Value Model normative adjudication.
- **INV358-05:** AL-358 does not replace AL-046/047/076 resource budgeting, workflow adaptation or runtime arbitration.
- **INV358-06:** AL-358 does not replace AL-065 dependency impact propagation or AL-101 causal planning.
- **INV358-07:** AL-358 does not replace AL-242 operations research or AL-272-61 multiobjective plan evaluation.
- **INV358-08:** AL-358 consumes AL-272-60 scenario evidence and does not create or simulate alternative worlds.
- **INV358-09:** AL-358 does not replace AL-272-59 evidence arbitration or AL-356 execution conformance.
- **INV358-10:** All portfolio records belong to one pinned Cognitive Identity unless an explicitly governed shared-identity contract states otherwise.
- **INV358-11:** Portfolio membership is defined by a versioned inclusion rule; absent records are not silently excluded.
- **INV358-12:** Each goal, intention, commitment and plan retains its own canonical identity and revision.
- **INV358-13:** Goal-level compatibility and plan-level compatibility are distinct findings.
- **INV358-14:** Individual goal feasibility does not imply joint portfolio feasibility.
- **INV358-15:** Pairwise compatibility does not prove higher-order portfolio compatibility.
- **INV358-16:** Every interaction claim binds to exact goal and plan revisions.
- **INV358-17:** Every interaction claim records direction, polarity, scope, interval, evidence and uncertainty.
- **INV358-18:** Positive synergy is distinct from absence of conflict.
- **INV358-19:** Negative interference is broader than logical contradiction between final goal predicates.
- **INV358-20:** Preconditions, in-conditions, protected conditions and preparatory effects are included when available.
- **INV358-21:** Intermediate and delayed effects are not omitted merely because final states appear compatible.
- **INV358-22:** Necessary, possible and selected-plan resource demands remain distinct.
- **INV358-23:** Unknown resource demand is not treated as zero demand.
- **INV358-24:** Consumable, reusable, exclusive, renewable and capacity-limited resources are not conflated.
- **INV358-25:** Resource units, capacity intervals and time windows are dimensionally compatible before aggregation.
- **INV358-26:** Temporal compatibility is evaluated over complete intervals and declared precedence relations.
- **INV358-27:** Shared prerequisites preserve dependency ownership and failure propagation.
- **INV358-28:** Shared subplans are reusable only when scope, version, acceptance criteria, provenance and authority are compatible.
- **INV358-29:** Redundant effort is not declared without semantic and scope equivalence evidence.
- **INV358-30:** Goal conflict resolution remains with the canonical goal owner.
- **INV358-31:** Plan alternative generation and selection remain with canonical planning owners.
- **INV358-32:** Portfolio objective vectors preserve units, stakeholder source and non-comparability.
- **INV358-33:** Pareto-incomparable alternatives are not collapsed by implicit scalarization.
- **INV358-34:** Hard normative, legal, authority and safety constraints cannot be compensated by aggregate benefit.
- **INV358-35:** External commitments preserve recipient, scope, deadline, condition and required approval/notification.
- **INV358-36:** Synergy claims distinguish predicted contribution from observed realized benefit.
- **INV358-37:** An unmodeled effect or missing owner receipt produces UNKNOWN/POTENTIAL, not proven independence.
- **INV358-38:** Independence and decomposition claims state the interaction restrictions and coverage boundary.
- **INV358-39:** Every higher-order check states the subset size and search/coverage limit.
- **INV358-40:** Search truncation is visible and cannot produce a complete-portfolio PASS.
- **INV358-41:** Stale goal, plan, action, resource or world-model revisions invalidate dependent interaction findings.
- **INV358-42:** Audit findings do not silently merge, weaken, suspend, reprioritize or terminate canonical goals.
- **INV358-43:** No audit finding authorizes an action, commitment change, external notification or resource reservation.
- **INV358-44:** Identical pinned inputs, owner evidence and audit policy yield deterministic receipts.
- **INV358-45:** Canonical before/after hashes prove the audit is non-mutating.

## 11. Десять временных read-only projections

### 1. PortfolioMembershipProjection

included goals, intentions, commitments, plans, branches, owners and exclusion reasons. Временная read-only projection; не canonical store.

### 2. GoalPlanRevisionBindingProjection

canonical identity, revision lineage and goal-to-intention-to-plan bindings. Временная read-only projection; не canonical store.

### 3. PairwiseInteractionMatrixProjection

directed positive/negative/unknown relations with evidence, scope and interval. Временная read-only projection; не canonical store.

### 4. HigherOrderInteractionSetProjection

triple and larger interaction sets, subset size, search coverage and unresolved combinations. Временная read-only projection; не canonical store.

### 5. ProtectedConditionAndCausalLinkProjection

preconditions, in-conditions, protected states, preparatory effects and causal dependencies. Временная read-only projection; не canonical store.

### 6. ResourceDemandEnvelopeProjection

necessary/possible/selected demands, units, capacities, consumability and temporal intervals. Временная read-only projection; не canonical store.

### 7. TemporalCompatibilityProjection

deadlines, intervals, precedence, overlaps, horizons and validity windows. Временная read-only projection; не canonical store.

### 8. SynergyAndRedundancyProjection

enabling relations, shared subplans, duplicate effort and realization evidence. Временная read-only projection; не canonical store.

### 9. PortfolioConstraintAndObjectiveProjection

hard constraints, objective vectors, stakeholder provenance and incomparable alternatives. Временная read-only projection; не canonical store.

### 10. PortfolioCoherenceReceipt

bounded verdict, interaction coverage, uncertainty, canonical owner routes and non-mutation proof. Временная read-only projection; не canonical store.

## 12. Interaction relation taxonomy

| Relation | Meaning | Required evidence |
|---|---|---|
| COMPATIBLE | No conflict found within declared model and coverage | Complete relevant requirements/effects/intervals |
| INCOMPATIBLE | Joint pursuit violates a hard or logical condition | Contradictory predicates or hard constraint witness |
| ENABLES | One goal/plan establishes a prerequisite for another | Directed causal/precondition link |
| PROTECTS | One goal/plan preserves a condition needed by another | In-condition/protected-condition evidence |
| INTERFERES | One effect invalidates or delays another's required condition | Effect and temporal overlap |
| RESOURCE_COMPETITION | Shared resource demand exceeds or conflicts with capacity | Typed resource profiles and overlapping intervals |
| RESOURCE_COMPLEMENT | Resource uses are compatible or sequentially reusable | Capacity, duration and reuse evidence |
| SYNERGISTIC | Joint pursuit yields supported combined benefit | Causal/effect evidence and compatible scope |
| REDUNDANT | Work/output overlaps under equivalent acceptance criteria | Semantic equivalence and provenance |
| SHARED_PREREQUISITE | Multiple goals depend on one condition/resource/approval | Shared dependency identity |
| HIGHER_ORDER_CONFLICT | Conflict appears only in a subset of three or more | Joint constraint/effect witness |
| HIGHER_ORDER_SYNERGY | Benefit appears only in a subset of three or more | Joint causal/effect witness |
| UNKNOWN | Evidence insufficient to classify | Missing models, effects, receipts or coverage |

These labels are semantic audit classifications. Canonical owners may use different schema names; AL-358 maps without creating a competing relation registry.

## 13. Pairwise and higher-order reasoning

### 13.1 Pairwise matrix

For (n) included goals, a complete unordered pair coverage requires (n(n-1)/2) pair checks, but this count alone does not establish that each check had sufficient evidence. Each cell records:
- goal and plan revision identities;
- relation polarity and direction;
- required conditions and effects;
- temporal overlap and resource scope;
- evidence references and model versions;
- status: supported, refuted, potential or unknown;
- reason for exclusion if the pair is outside scope.

### 13.2 Higher-order subsets

Pairwise compatibility is insufficient for cumulative capacity, joint state constraints and multi-way dependencies. The audit therefore records the subset sizes evaluated and any search truncation. For example, three goals may each demand one unit from a capacity-two resource; every pair is feasible but the triple is not.

Exhaustive enumeration is not required when computationally infeasible. In that case the result must state the bound and cannot claim complete portfolio coherence. Sound pruning is permitted only with a documented proof that the pruned subset cannot contain an unexamined interaction under the pinned model.

### 13.3 Independence claims

A portfolio may be decomposed into independent subsets only if the relevant interaction classes are covered and no cross-edge remains under the declared model. Missing action effects, unmodeled resources or unavailable plan branches prohibit a universal independence claim.

## 14. Resource and temporal composition

Resource demand must be typed and time-indexed:
- consumable: quantity is depleted by use;
- reusable: capacity becomes available after use;
- exclusive: only one compatible use at a time;
- renewable: replenished under a declared process;
- capacity-limited: cumulative simultaneous use cannot exceed a bound;
- uncertain: demand/duration represented as a range or unknown.

Necessary, possible and selected-plan demands are not interchangeable. An unselected branch's optional resource must not be added as certain consumption. Unknown demand is not zero.

Temporal compatibility is checked over complete intervals, not only start timestamps. The audit preserves:
- action duration and uncertainty;
- start/finish windows;
- precedence and synchronization constraints;
- deadlines and validity windows;
- resource occupancy intervals;
- protected-condition intervals;
- waiting and release conditions.

## 15. Synergy, redundancy and shared work

A positive relation is not inferred from proximity, shared labels or simultaneous timing alone. The audit distinguishes:
1. **Potential synergy:** a model predicts a contribution, but it has not been selected or observed.
2. **Selected-plan synergy:** exact plan revisions intentionally share or exploit the contribution.
3. **Observed synergy:** outcome evidence supports that the contribution occurred.
4. **Unverified synergy:** the evidence/model is insufficient.

Shared subplans are compatible only when goal scope, version, acceptance criteria, provenance, authority, owner and failure semantics align. Reusing work does not merge goal identities or external commitments. Duplicate effort may be reported only after semantic equivalence has been established.

## 16. Verdict classes

- PORTFOLIO_COHERENT_WITHIN_OBSERVED_BOUNDARY
- PORTFOLIO_COHERENCE_INCOMPLETE
- GOAL_LEVEL_INCOMPATIBILITY
- PLAN_LEVEL_INTERFERENCE
- PROTECTED_CONDITION_VIOLATION
- SHARED_PREREQUISITE_FAILURE
- RESOURCE_CAPACITY_CONFLICT
- TEMPORAL_WINDOW_CONFLICT
- HIGHER_ORDER_CONFLICT
- POSITIVE_SYNERGY_SUPPORTED
- POTENTIAL_SYNERGY_UNVERIFIED
- SHARED_SUBPLAN_COMPATIBLE
- SHARED_SUBPLAN_ACCEPTANCE_MISMATCH
- REDUNDANT_WORK_CANDIDATE
- CAUSAL_SIDE_EFFECT_CONFLICT
- EXTERNAL_COMMITMENT_CONFLICT
- NORMATIVE_OR_SAFETY_COMPOSITION_FAILURE
- OBJECTIVE_INCOMPARABILITY_PRESERVED
- STALE_INTERACTION_EVIDENCE
- INDEPENDENCE_UNPROVEN
- SEARCH_COVERAGE_LIMITED
- UNKNOWN

A verdict is bounded by the pinned portfolio membership, exact revisions, common baseline, model assumptions, interaction classes and subset search coverage. It is not a universal proof that goals never interfere in the real world.

## 17. Canonical owner routing

- **AL-078:** goal-level conflict and relationship evidence; no new goal decision.
- **AL-079 Planning:** plan alternatives, scheduling and contingency evidence.
- **AL-079 Value Model / AL-032:** normative constraints, value and risk semantics.
- **AL-046/047/076:** resource demand, capacity and arbitration.
- **AL-065:** shared prerequisite and dependency impact.
- **AL-084:** shared workspace and delegated ownership.
- **AL-094 / AL-272-60:** temporal horizon and alternative-world evidence.
- **AL-101 / AL-272-61:** causal effects, plan branches and objective evaluation.
- **AL-242:** operations research/optimization evidence.
- **AL-272-59:** unresolved evidence conflict.
- **AL-356:** execution lifecycle and observed outcome receipts.
- **AL-357:** intention identity and temporal continuity.
- **AL-072/130:** provenance and deterministic trace.

Canonical owners retain authority over their schemas and state transitions. AL-358 cannot resolve a conflict or change a portfolio.

## 18. Output contract

Read-only Portfolio Coherence Receipt:
- Cognitive Identity and versioned inclusion policy;
- exact goal/intention/commitment/plan membership and revision lineage;
- common world/policy/time baseline and compatibility;
- pairwise interaction matrix with direction, polarity and evidence;
- higher-order interaction subsets, search bounds and coverage;
- protected conditions, preparatory effects and causal links;
- resource demand envelope with units and time intervals;
- temporal compatibility and deadlines;
- shared prerequisites and shared subplan compatibility;
- potential/selected/observed synergy distinctions;
- redundant work candidates with equivalence evidence;
- hard normative/safety composition findings;
- objective vectors and preserved incomparability;
- unknowns, missing models, excluded records and observability gaps;
- canonical owner routes;
- bounded verdict and non-mutation proof.

No goal, intention, commitment, plan, resource reservation or execution record is created or modified.

## 19. Acceptance criteria

- Portfolio membership and exclusions are explicit and versioned.
- Goal, intention, commitment and plan identities/revisions remain distinct.
- Goal-level and plan-level compatibility are separately evaluated.
- Pairwise coverage is reported with evidence completeness.
- Higher-order interaction checks state subset size and search limits.
- Positive and negative interactions are both represented.
- Protected conditions, intermediate effects and shared prerequisites are included where modeled.
- Necessary, possible and selected-plan resource demands remain distinct.
- Cumulative capacity and interval-based temporal constraints are checked.
- Unknown resource/effect data never become zero or proven independence.
- Shared subplans require compatible scope, version, acceptance and authority.
- Synergy is not conflated with authorization or observed benefit.
- Hard normative/safety constraints remain non-compensatory.
- External commitments and recipient obligations remain distinct and traceable.
- Pareto-incomparable objectives are preserved without hidden scalarization.
- Stale revisions invalidate dependent interaction claims.
- Canonical state remains unchanged.
- Identical pinned inputs and policy produce deterministic receipts.

## 20. EXP-270 — 84 scenarios

Полный набор T270-001–T270-084 находится в docs/experiments/270_AL358_PORTFOLIO_COHERENCE_VALIDATION_PLAN.md.

## 21. Maturity and implementation boundary

**L1 — current:** Research 57, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections and EXP-270 plan.

**L2 — before implementation:**
1. Owner review by AL-078, AL-079, AL-032, AL-046/047/076, AL-065, AL-084, AL-094, AL-101, AL-242, AL-272-59/60/61, AL-356 and AL-357.
2. Inspect real goal/plan/action/resource/commitment schemas and revision lineage.
3. Establish common world, policy, time, units and version compatibility.
4. Map available preconditions, in-conditions, effects, protected conditions and preparatory effects.
5. Determine the authoritative resource profiles and interval semantics.
6. Define feasible higher-order coverage bounds and sound pruning requirements.
7. Create fixtures for pairwise and higher-order conflict, synergy, resource and temporal interaction, shared prerequisites and incomplete models.
8. Implement only read-only adapters after owner approval.
9. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:** exact portfolio membership, pairwise matrix, higher-order subset coverage, protected-condition checks, cumulative resource feasibility, interval compatibility, synergy classification, shared subplan contracts, external commitments and non-mutation.

**L4:** relation-specific production assurance after owner review and independent validation. No universal claim of complete real-world interaction detection is implied.

## 22. Open questions

1. Which canonical owner publishes the authoritative set of adopted goals for one Cognitive Identity?
2. Which plan branches must be included: selected only, or all currently eligible alternatives?
3. Which action schema fields are sufficiently complete to establish protected-condition non-interference?
4. Which resource profiles are authoritative and how are consumable/reusable semantics represented?
5. What portfolio sizes and higher-order subset bounds are practical on supported hardware?
6. Which interactions are evaluated at goal level versus plan level?
7. How are shared subplans represented without merging goal identities?
8. How are potential synergies distinguished from realized causal contributions?
9. Which owner adjudicates an unresolved conflict when multiple canonical owners disagree?
10. What evidence is required before a subset can be declared independent?

## 23. Итоговый архитектурный контракт

AL-358 отвечает на вопрос:

**«Совместимы ли все принятые цели и их планы как единая система, или каждая цель выглядит выполнимой лишь потому, что мы ещё не рассмотрели её взаимодействие с остальными?»**

Главный принцип: портфель целей — это не сумма изолированных целей. Совместимость, конфликт, синергия и неизвестность должны быть представлены явно, на уровне целей, конкретных планов и их комбинаций.