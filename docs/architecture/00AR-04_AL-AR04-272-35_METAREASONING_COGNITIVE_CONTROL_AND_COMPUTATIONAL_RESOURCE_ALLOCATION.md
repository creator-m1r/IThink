# AL-AR04-272-35 — Metareasoning, Cognitive Control and Computational Resource Allocation

**Parent:** AL-AR04-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-272-27–34  
**Canonical owners:** AL-050 provenance/evidence; AL-071 authority/applicability; AL-073 competency registry; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-272-28 acquisition; AL-272-30 verification; AL-272-31 regression memory; AL-272-33 synthesis; AL-272-34 hierarchical planning  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 / S2 — architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Specify a governed metareasoning controller that decides which internal computation to perform next, how much resource to allocate, when to interrupt or continue a computation, when to request external information or human review, and when to stop deliberating.

The controller manages computation; it does not decide truth by convenience. A time limit, token limit, memory limit, low predicted value of further computation, or exhausted search budget cannot convert an unverified claim into a verified one. Resource exhaustion produces an explicit bounded/unknown result.

The controller must allocate resources across competing goals, plan branches, verification tasks, information-gathering actions and maintenance activities. It must account for the cost of metareasoning itself, avoid infinite self-analysis, and preserve fairness and priority constraints.

## 2. Research basis and design implications

1. **Russell & Wefald (1991), Principles of Metareasoning.** Computational actions have expected value insofar as their possible outcomes can change downstream decisions. This motivates an explicit value-of-computation (VOC) estimate, while recognizing that estimates depend on uncertain outcome models. https://doi.org/10.1016/0004-3702(91)90015-C
2. **Horvitz & Breese (1990), Ideal Partition of Resources for Metareasoning.** Resources committed to meta-level control are unavailable for object-level problem solving. This motivates an explicit metareasoning overhead budget and a reserve for productive work. https://www.microsoft.com/en-us/research/publication/ideal-partition-resources-metareasoning/
3. **Conitzer & Sandholm (2003), Definition and Complexity of Some Basic Metareasoning Problems.** Allocating computation across anytime procedures and selecting deliberation actions can itself be computationally hard. This motivates bounded approximations, deterministic fallbacks and explicit controller limits rather than assuming an optimal allocator is cheap. https://ijcai.org/proceedings/2003/157
4. **Zilberstein (2011), Metareasoning and Bounded Rationality.** Anytime algorithms and interruptible computation provide a way to trade computation time for solution quality under resource limits. A quality estimate is not a correctness certificate. https://academic.oup.com/mit-press-scholarship-online/book/22122/chapter/182250158
5. **Metareasoning for Planning Under Uncertainty (IJCAI 2015).** Approximate VOC methods can guide whether to continue planning or take the current best action; exact lookahead may be intractable. This motivates bounded VOC estimators and confidence/uncertainty reporting. https://ijcai.org/proceedings/2015/229
6. **A Validated Ontology for Metareasoning in Intelligent Systems (2022).** Provides a structured vocabulary for metareasoning tasks and performance profiles, including interruption decisions for anytime systems. This motivates explicit typed records and separation of performance prediction from evidence of correctness. https://pmc.ncbi.nlm.nih.gov/articles/PMC9786144/
7. **De Sabbata, Sumers & Griffiths (2024), Rational Metareasoning for Large Language Models.** Explores selective intermediate reasoning using value-of-computation ideas to manage inference cost. This is relevant to adaptive reasoning budgets, but empirical results in particular models/tasks do not establish universal performance or correctness guarantees. https://arxiv.org/abs/2410.05563

These sources motivate design choices; they do not prove IThink's implementation, optimality or general intelligence.

## 3. Scope and non-goals

### 3.1 In scope
- model internal computations as candidate meta-actions;
- estimate expected decision impact, information gain, uncertainty reduction and resource cost;
- allocate CPU, memory, wall-clock time, storage, network quota and model/token budgets;
- schedule computations across goals and hierarchical plans;
- support anytime/interruptible tasks with safe checkpoints;
- stop, continue, switch method, request information or escalate;
- bound controller overhead and detect meta-level recursion;
- account for deadlines, priority, fairness and reserved capacity;
- preserve provenance, reproducibility and exact computation budgets;
- explain why computation was selected, delayed, interrupted or stopped.

### 3.2 Out of scope
- changing evidence truth status because a budget expired;
- autonomous changes to user goals, permissions or safety policy;
- claiming globally optimal allocation where only a heuristic was used;
- equating confidence, utility, quality and correctness;
- killing non-interruptible work without a defined safe cancellation protocol;
- spending unbounded resources to optimize the resource allocator itself;
- concealing starvation, deadline misses, dropped tasks or resource contention.

## 4. Canonical ownership and boundaries

AL-272-35 is the meta-level scheduler/controller, not a second owner for:
- plan structure and task dependencies (AL-272-34);
- algorithm/skill identity and promotion (AL-073);
- evidence and provenance (AL-050);
- uncertainty semantics (AL-107);
- applicability, authority and safety (AL-071);
- world state (AL-113);
- composition contracts (AL-121);
- verification and counterexamples (AL-272-30);
- regression evidence (AL-272-31).

The controller consumes canonical records and emits resource-allocation decisions, computation tickets, interruption/continuation decisions and audit records. It must not duplicate canonical knowledge or alter source algorithms.

## 5. Formal model

A metareasoning state is represented conceptually as:

**M = (D, Q, B, P, F, C, R, H, L)**

Where:
- D — active decision/goal context;
- Q — queue of eligible computation candidates;
- B — current belief/evidence state relevant to the decision;
- P — predicted performance profiles and uncertainty of estimates;
- F — resource availability and forecasts;
- C — hard constraints, deadlines and priority/fairness policy;
- R — reserved capacity and protected budgets;
- H — human authority/approval requirements;
- L — immutable allocation and computation history.

A computation candidate contains:
- computation ID and exact algorithm/version;
- parent goal, plan, task and decision references;
- expected outputs and decision(s) they may affect;
- preconditions, applicability and required evidence;
- estimated resource vector and duration distribution/range;
- expected quality/performance profile;
- uncertainty of the profile;
- interruptibility/checkpoint contract;
- side effects and external dependencies;
- priority/deadline class;
- minimum/maximum budget;
- stopping conditions and result schema.

Resource vector:

**r = (CPU, RAM, GPU, WALL_TIME, STORAGE, NETWORK, TOKENS, ENERGY, HUMAN_ATTENTION)**

Not every environment exposes every dimension. Unknown dimensions remain unknown; they must not be silently treated as unlimited.

## 6. Computation classes

- OBJECT_LEVEL_REASONING: solving the domain task.
- SEARCH: exploring candidate states, plans or hypotheses.
- VERIFICATION: checking properties, proofs, counterexamples or tests.
- INFORMATION_GATHERING: retrieving observations or sources.
- MODEL_UPDATE: updating a provisional model under canonical governance.
- META_EVALUATION: estimating value/cost of candidate computations.
- SCHEDULING: allocating and sequencing resource use.
- MONITORING: checking state, progress, deadline and drift.
- RECOVERY: checkpoint restoration or safe restart.
- HUMAN_REVIEW_PREPARATION: assembling evidence and decision context.
- MAINTENANCE: preserving indexes, provenance and system integrity.

Verification must not be deprioritized merely because it does not directly produce a more attractive answer. Required verification obligations and hard safety checks are protected constraints.

## 7. Value of computation

### 7.1 Decision-relative value

A computation is valuable only relative to a declared downstream decision or knowledge objective. Its expected value depends on whether possible results can change:
- selected plan or action;
- confidence/uncertainty characterization;
- verification status;
- applicability envelope;
- human escalation decision;
- whether to abstain;
- whether more information is required.

A computation that cannot affect any declared decision, acceptance condition or evidence obligation has no demonstrated decision-relative value, though it may have a separately declared maintenance or exploratory purpose.

### 7.2 Conceptual estimate

For candidate computation c:

**VOC(c) = E[U(d | result(c))] − U(d | current information) − Cost(c)**

Where:
- d is the downstream decision;
- U is a declared, decision-specific utility model;
- result(c) is uncertain;
- Cost(c) includes resource opportunity cost, latency and external cost.

This is a conceptual model, not a universally valid scalar. If utility cannot be meaningfully quantified, use a qualitative/multidimensional comparison and retain unknowns.

### 7.3 Value components

Track separately:
- expected decision improvement;
- expected uncertainty reduction;
- expected information gain;
- probability of finding a counterexample;
- expected verification coverage increase;
- expected capability/plan gap resolution;
- expected reduction in risk;
- expected resource and opportunity cost;
- chance of changing the selected decision;
- estimate uncertainty and calibration history.

Do not double-count correlated benefits. Information gain is not automatically decision value; a fact can be informative yet irrelevant to the goal.

### 7.4 Value classes
- HIGH_DECISION_IMPACT;
- MODERATE_DECISION_IMPACT;
- LOW_DECISION_IMPACT;
- NO_IDENTIFIED_DECISION_IMPACT;
- VALUE_UNKNOWN;
- VALUE_CONFLICTING;
- MANDATORY_BY_CONTRACT;
- MANDATORY_BY_SAFETY_OR_AUTHORITY.

Mandatory computations are scheduled by hard constraints, not discarded by negative estimated VOC.

## 8. Cost and resource accounting

### 8.1 Resource dimensions
Record requested, reserved, consumed and remaining values separately for each measurable resource. Preserve measurement units and accounting source.

### 8.2 Cost classes
- DIRECT_COMPUTE_COST;
- MEMORY_PRESSURE_COST;
- LATENCY_COST;
- NETWORK_OR_API_COST;
- TOKEN_COST;
- ENERGY_COST;
- STORAGE_COST;
- HUMAN_ATTENTION_COST;
- OPPORTUNITY_COST;
- CONTROLLER_OVERHEAD_COST;
- INTERRUPTION_AND_RESTART_COST.

### 8.3 Budgets
Each computation receives:
- minimum viable budget;
- initial allocation;
- incremental extension policy;
- hard maximum;
- global task budget;
- parent-goal budget;
- shared system reserve;
- deadline or time window;
- cancellation/checkpoint policy.

A child computation cannot spend beyond its parent allocation unless a new explicit allocation decision is recorded.

### 8.4 Resource reservations
Reservations must be atomic or otherwise concurrency-safe. Avoid overcommitment where the resource cannot safely be oversubscribed. Soft overcommit is allowed only with an explicit policy and measurable degradation behavior.

### 8.5 Unknown cost
If a resource cost is unknown, the scheduler must use a conservative bound, sandboxed measurement or human-approved limit. It must not treat unknown cost as zero.

## 9. Performance profiles and anytime computation

A computation may publish a performance profile describing expected output quality or progress as a function of consumed resources.

The profile must identify:
- metric and its meaning;
- evaluation protocol;
- measured/estimated status;
- data/task distribution;
- algorithm and environment version;
- sample count and uncertainty;
- monotonicity assumption, if any;
- checkpoint validity;
- known failure modes.

Quality may improve, remain flat or regress; monotonicity must not be assumed without evidence.

### 9.1 Anytime contracts
An anytime computation must declare:
- valid checkpoint boundaries;
- minimum useful output;
- quality/progress metric;
- safe interruption behavior;
- resumability semantics;
- resource accounting;
- finalization conditions;
- whether output is provisional or final.

### 9.2 Interruptible versus non-interruptible
- INTERRUPTIBLE: can stop at declared safe points.
- CHECKPOINT_RESUMABLE: can stop and resume from a validated checkpoint.
- RESTART_ONLY: interruption discards partial progress.
- NON_INTERRUPTIBLE: must complete or use a defined abort protocol.
- UNKNOWN_INTERRUPTIBILITY: cannot be preempted until clarified.

Do not forcibly interrupt unknown/non-interruptible work.

## 10. Candidate scheduling

### 10.1 Eligibility filters
Before ranking, reject or defer candidates that:
- lack authority;
- violate hard safety constraints;
- have unsatisfied preconditions;
- exceed hard resource limits;
- conflict with mandatory reserved capacity;
- use stale or invalid computation versions;
- cannot preserve required evidence;
- lack a safe execution/interruption contract where one is required.

### 10.2 Scheduling dimensions
Among eligible candidates, consider:
- mandatory status;
- parent-goal priority;
- deadline slack;
- decision-relative value;
- expected information/verification gain;
- risk reduction;
- cost and opportunity cost;
- resource fit;
- starvation history;
- dependency criticality;
- uncertainty of performance estimate;
- human review availability.

Do not collapse these into one unexplained scalar. A policy may use explicit lexicographic ordering or bounded weighted ranking only after hard constraints and priority rules are applied.

### 10.3 Fairness
Support declared fairness policies:
- weighted fair allocation;
- per-goal quotas;
- aging of waiting tasks;
- deadline-aware scheduling;
- reserved verification capacity;
- bounded exploration allocation;
- protected interactive/user-request capacity.

Fairness does not mean equal allocation in all cases. Policy and exceptions must be explicit and auditable.

### 10.4 Dependency awareness
A computation blocked on an unmet dependency is not scheduled as runnable. The scheduler may prioritize the dependency if it unblocks high-value downstream work. Shared dependencies should not be duplicated unnecessarily.

## 11. Metareasoning overhead and bounded controller

The controller itself consumes resources. It must:
- have a fixed per-cycle or proportional overhead budget;
- use cached estimates where safe and version-valid;
- avoid recursively evaluating its own evaluation without a hard bound;
- use a simple deterministic fallback policy when meta-evaluation budget is exhausted;
- measure controller overhead separately from base-level work;
- stop optimizing the scheduler when marginal expected benefit is below declared threshold or unknown under a hard budget.

Meta-level recursion depth and compute budget are explicit. Exhausting them yields CONTROL_BUDGET_EXHAUSTED, not an assertion that the current candidate is optimal.

## 12. Allocation policies

Supported policy families:
- FIXED_CONTRACT: allocate a declared budget.
- DEADLINE_AWARE: prioritize deadline slack under explicit priority.
- VOC_GUIDED: estimate decision-relative value per cost.
- ROUND_ROBIN: bounded fair service among eligible queues.
- WEIGHTED_FAIR: allocate according to declared weights.
- PRIORITY_WITH_AGING: preserve priority while preventing indefinite starvation.
- VERIFICATION_RESERVE: protect mandatory verification budget.
- ADAPTIVE_ANYTIME: extend computation while progress/value conditions hold.
- HUMAN_GATE: pause at human decision/approval boundary.
- SAFE_FALLBACK: conservative deterministic allocation when estimates fail.

Policies are versioned and selected per context. The scheduler must record which policy and parameters were used.

## 13. Stopping, continuation and switching

### 13.1 Stop reasons
- GOAL_ACCEPTANCE_SATISFIED;
- REQUIRED_EVIDENCE_COMPLETE;
- MARGINAL_VALUE_BELOW_THRESHOLD;
- RESOURCE_BUDGET_EXHAUSTED;
- DEADLINE_REACHED;
- HARD_CONSTRAINT_BLOCK;
- NO_PROGRESS_DETECTED;
- ESTIMATE_TOO_UNCERTAIN;
- HUMAN_REQUESTED_STOP;
- SAFE_INTERRUPT_REQUIRED;
- DEPENDENCY_BLOCKED;
- CONTROLLER_BUDGET_EXHAUSTED;
- COMPUTATION_FAILED.

### 13.2 Continue
Continue when:
- mandatory obligations remain;
- declared budget remains;
- expected progress/value remains adequate under the policy;
- no hard constraint is violated;
- the next checkpoint is valid and safe.

### 13.3 Switch
Switch to another method when:
- current method has no progress within its declared window;
- another method addresses a known failure mode;
- expected value of switching exceeds continuation under declared criteria;
- a counterexample invalidates current method assumptions;
- resource profile no longer fits available budget.

The old computation and reason for switching remain in history.

### 13.4 Stop versus success
Stopping is a control decision, not a correctness result. Final status must separately report:
- computation termination reason;
- output quality/progress;
- evidence status;
- verification status;
- goal status;
- unresolved uncertainty.

## 14. Exploration and information acquisition

Exploratory computation must be bounded and connected to a declared objective, hypothesis, knowledge gap or approved research allocation.

For each exploration:
- define question/hypothesis;
- expected information outcome;
- permitted sources/sandbox;
- resource cap;
- stopping rule;
- evidence requirements;
- risk/authority constraints;
- promotion path for resulting knowledge.

Exploration may discover useful information without proving a hypothesis. New claims follow AL-050 evidence lifecycle. No automatic canonical fact or competency promotion is permitted.

## 15. Human attention as a resource

Human review has limited availability and cognitive cost. The scheduler may batch related review requests only if doing so preserves decision boundaries and traceability.

A review package must state:
- exact decision required;
- why automated resolution is insufficient;
- relevant alternatives;
- evidence and counterevidence;
- uncertainty and consequences;
- resource/time impact of waiting;
- approval scope and expiry.

The scheduler may not infer consent from silence or from an unrelated approval.

## 16. Concurrency, contention and preemption

For concurrent computations:
- account for shared CPU/GPU/memory/network constraints;
- detect resource contention and performance degradation;
- preserve dependency and data-consistency guarantees;
- prevent priority inversion where a low-priority task holds a required resource;
- use bounded priority inheritance or equivalent explicit policy if implemented;
- preempt only at declared safe points;
- record interruption and restart overhead;
- prevent duplicate work through canonical task identity and idempotency contracts.

Parallelism is not assumed to improve throughput when memory bandwidth, serialization, thermal limits or shared-resource contention dominate.

## 17. Prediction calibration and model drift

Performance estimates must be evaluated against observed profiles:
- predicted versus actual duration;
- predicted versus actual resource use;
- predicted versus actual quality/progress;
- predicted probability of useful result;
- predicted counterexample yield;
- interruption/restart loss;
- deadline miss rate;
- fairness/starvation metrics.

Calibration records include workload class, algorithm version, hardware/environment, data distribution and measurement method. A profile from one hardware or task class cannot be silently generalized to another.

When calibration drifts:
1. mark affected estimates stale;
2. widen uncertainty or use conservative bounds;
3. reduce reliance on the affected predictor;
4. run bounded remeasurement where allowed;
5. preserve old calibration history;
6. request review if resource/safety decisions depend on the drift.

## 18. Resource exhaustion and graceful degradation

On resource pressure:
1. stop admitting optional work;
2. protect safety and mandatory verification obligations;
3. checkpoint interruptible tasks;
4. release only safely releasable resources;
5. preserve minimum interactive/user-request capacity;
6. classify tasks that cannot continue;
7. return partial results with explicit limits;
8. create continuation tickets only when resumability is valid;
9. never label incomplete work complete.

Graceful degradation modes:
- REDUCE_OPTIONAL_EXPLORATION;
- LOWER_SEARCH_BREADTH;
- USE_CACHED_VALID_RESULT;
- SWITCH_TO_LOWER_COST_METHOD;
- CHECKPOINT_AND_PAUSE;
- REQUEST_RESOURCE_OR_HUMAN_DECISION;
- ABSTAIN_WITH_LIMITATION.

Any reduced method must disclose which guarantees or coverage are lost.

## 19. Safety, authority and mandatory obligations

Safety, legal, privacy and authorization constraints are hard filters. The scheduler cannot trade them against utility or throughput.

Mandatory verification, human approval and safe-stop obligations cannot be skipped because estimated VOC is low or resources are scarce. If the required resource is unavailable, the system must block, pause or abstain and report the unmet obligation.

No computation ticket grants permission for external side effects. Execution authorization remains with the relevant canonical authority process.

## 20. Audit and reproducibility

Every allocation decision records:
- controller version;
- policy/version/parameters;
- candidate set and eligibility decisions;
- predicted VOC/cost/profile with uncertainty;
- available/reserved resource snapshot;
- priority/deadline/fairness state;
- selected action and rejected alternatives;
- actual resource consumption;
- interruption/checkpoint/restart events;
- termination reason;
- output/evidence references;
- calibration outcome;
- parent goal/plan/task revisions.

Preserve deterministic replay inputs where possible. If scheduling depends on nondeterministic runtime state, record it and classify replay reproducibility accordingly.

## 21. Result states

- QUEUED;
- ELIGIBILITY_CHECK;
- BLOCKED_BY_PRECONDITION;
- BLOCKED_BY_AUTHORITY;
- BLOCKED_BY_RESOURCE;
- RESERVED;
- RUNNING;
- CHECKPOINTED;
- PAUSED;
- RESUMABLE;
- INTERRUPT_PENDING;
- INTERRUPTED;
- RESTART_REQUIRED;
- SWITCHED_METHOD;
- COMPLETED;
- COMPLETED_WITH_LIMITATIONS;
- FAILED;
- ABORTED;
- BUDGET_EXHAUSTED;
- DEADLINE_MISSED;
- CONTROL_BUDGET_EXHAUSTED;
- HUMAN_REVIEW_REQUIRED;
- ABSTAINED;
- SUPERSEDED.

These describe computation control, not truth or goal success.

## 22. Procedures

### AL272-35-01 — Computation candidate registration
Register exact computation/version, parent context, output and contract.

### AL272-35-02 — Decision relevance mapping
Identify which declared decision, goal or evidence obligation may change.

### AL272-35-03 — Eligibility and authority filtering
Check preconditions, applicability, authority and hard constraints.

### AL272-35-04 — Resource vector estimation
Estimate resource dimensions with units, ranges and uncertainty.

### AL272-35-05 — Cost and opportunity-cost accounting
Estimate direct and indirect costs, including controller overhead.

### AL272-35-06 — Performance profile registration
Capture measured/estimated progress-quality profile and provenance.

### AL272-35-07 — Anytime contract validation
Validate checkpoints, resumability, minimum useful output and interruption behavior.

### AL272-35-08 — Value-of-computation estimation
Estimate decision-relative expected benefit and uncertainty.

### AL272-35-09 — Value component separation
Separate information gain, risk reduction, verification gain and decision impact.

### AL272-35-10 — Candidate comparison
Compare eligible candidates under declared multidimensional policy.

### AL272-35-11 — Resource reservation
Reserve resource vector atomically or with documented concurrency guarantees.

### AL272-35-12 — Hierarchical budget propagation
Propagate parent/child budgets and prohibit unauthorized overspend.

### AL272-35-13 — Policy selection
Select versioned allocation policy appropriate to task/deadline/context.

### AL272-35-14 — Fairness and aging update
Update quotas, waiting age and starvation indicators.

### AL272-35-15 — Dependency-aware scheduling
Prioritize eligible dependencies and avoid runnable blocked work.

### AL272-35-16 — Metareasoning overhead control
Bound cost of controller evaluation and invoke deterministic fallback.

### AL272-35-17 — Start and progress accounting
Record start conditions, checkpoints and actual resource consumption.

### AL272-35-18 — Marginal progress evaluation
Compare observed progress with declared profile and uncertainty.

### AL272-35-19 — Continue/stop decision
Select continuation or stop with explicit reason and status separation.

### AL272-35-20 — Safe interruption
Interrupt only at a valid checkpoint or approved abort protocol.

### AL272-35-21 — Checkpoint integrity and resume
Validate checkpoint identity, dependencies, environment and integrity before resume.

### AL272-35-22 — Method switching
Select alternate computation after declared trigger and preserve prior attempt.

### AL272-35-23 — Exploration budget governance
Bound exploratory work by objective, source policy, evidence and resource cap.

### AL272-35-24 — Human-attention scheduling
Package and schedule review without inferring consent.

### AL272-35-25 — Concurrent resource arbitration
Resolve contention, priority inversion and shared-resource conflicts.

### AL272-35-26 — Calibration update
Compare predicted and observed resource/performance profiles.

### AL272-35-27 — Predictor drift detection
Detect stale or miscalibrated estimates and apply conservative fallback.

### AL272-35-28 — Resource exhaustion handling
Apply graceful degradation while preserving mandatory obligations.

### AL272-35-29 — Deadline and miss classification
Record deadline slack, miss reason and affected goal impact.

### AL272-35-30 — Mandatory verification protection
Reserve resources for required verification and safety checks.

### AL272-35-31 — Allocation audit record
Persist candidates, policy, estimates, decision, consumption and outcome.

### AL272-35-32 — Deterministic replay packaging
Capture sufficient context to replay allocation decisions or disclose nondeterminism.

### AL272-35-33 — Scheduler self-evaluation bound
Limit meta-meta-reasoning and detect recursive controller expansion.

### AL272-35-34 — Computation completion classification
Separate termination, output quality, evidence, verification and goal status.

### AL272-35-35 — Allocation policy review
Compare policy outcomes and fairness/resource objectives without silently changing policy.

### AL272-35-36 — Resource allocation completeness audit
Check that all active/queued/blocked computations and resource reservations are accounted for.

## 23. Invariants

1. Every computation has immutable identity and exact version.
2. Every computation links to a parent goal/plan/task or declared maintenance objective.
3. Decision relevance is explicit or classified unknown.
4. Hard authority constraints are applied before ranking.
5. Hard safety constraints are never traded against utility.
6. Mandatory verification cannot be skipped due to low VOC.
7. Unknown resource cost is not zero.
8. Resource dimensions preserve units.
9. Requested, reserved, consumed and remaining resources are distinct.
10. Child budgets cannot silently exceed parent budgets.
11. Reservations are concurrency-safe.
12. Controller overhead is measured.
13. Meta-level recursion is bounded.
14. Exhausted controller budget does not imply optimal allocation.
15. VOC is decision-relative.
16. Information gain is not automatically decision value.
17. Correlated value components are not double-counted.
18. VOC estimates retain uncertainty and model provenance.
19. Heuristic ranking is not a proof of optimality.
20. Candidate eligibility precedes ranking.
21. Dependencies are respected.
22. Mandatory tasks are not discarded by optional-task ranking.
23. Fairness policy is explicit and versioned.
24. Starvation is measured.
25. Deadlines do not erase safety or authority obligations.
26. Anytime quality metric is explicit.
27. Quality is not equated with correctness.
28. Monotonic progress is not assumed without evidence.
29. Interruption occurs only at safe declared points.
30. Unknown interruptibility is not treated as safe.
31. Checkpoints are integrity- and version-validated.
32. Restart cost is included where measurable.
33. Stop reason is distinct from result correctness.
34. Budget exhaustion produces explicit limitation.
35. No-progress detection uses declared metric/window.
36. Switching methods preserves previous attempt.
37. Exploration has objective, budget and stopping rule.
38. Human attention is treated as constrained resource.
39. Silence is not approval.
40. Resource contention is observed and recorded.
41. Parallelism is not assumed to increase throughput.
42. Performance profiles are environment/task-version bound.
43. Calibration drift invalidates affected estimates.
44. Graceful degradation discloses lost coverage/guarantees.
45. Partial output is not labeled complete.
46. Required evidence obligations remain visible.
47. Allocation decisions are auditable.
48. Replay limitations are disclosed.
49. Scheduler policy changes are versioned.
50. No hidden priority can supersede explicit user priority without authority.
51. User goals are not modified by resource controller.
52. Computation ticket is not execution authorization.
53. Resource allocation does not promote a skill.
54. No evidence status changes merely because a computation stopped.
55. Goal achievement remains owned by AL-272-34 and evidence governance.
56. No canonical algorithm mutation occurs automatically.
57. Optional exploration cannot consume protected mandatory reserves.
58. Every active reservation has owner and release condition.
59. Every terminal computation has explicit termination classification.
60. Every claim of optimal allocation is bounded by model and search limits.
61. A fallback policy is deterministic and documented.
62. A scheduler failure does not bypass safety gates.
63. No mandatory task silently disappears from queues.
64. All estimates distinguish measured, inferred and assumed values.

## 24. Acceptance criteria

- Candidate computations are typed and decision-linked.
- Eligibility and hard constraints precede ranking.
- VOC/cost estimates expose assumptions and uncertainty.
- Resource accounting covers requested/reserved/consumed/remaining.
- Parent/child budget limits are enforced.
- Anytime and interruption contracts are validated.
- Fairness, deadlines, dependencies and reserves are represented.
- Controller overhead and recursion are bounded.
- Stop/continue/switch decisions are auditable.
- Resource exhaustion degrades safely and preserves mandatory checks.
- Calibration drift changes estimate trust appropriately.
- Termination, correctness, verification and goal achievement remain separate.
- EXP-159 must be executed before implementation is described as validated.

## 25. Open implementation questions

1. Which existing runtime scheduler/queue, if any, can host the controller?
2. Which telemetry is available for CPU, RAM, GPU, network, token and energy accounting?
3. How can budgets be reserved atomically across local PHP/C++ processes?
4. Which current computation types expose safe checkpoint contracts?
5. How should performance profiles be stored without duplicating canonical evidence?
6. Which deterministic fallback is appropriate on the weakest supported hardware?
7. How should per-goal fairness coexist with user-interactive latency?
8. Which metrics are available to calibrate estimated VOC without circular evaluation?
9. How are resource limits enforced across local and external model providers?
10. Which controller actions require explicit user approval because they incur cost or external side effects?

Inspect actual runtime and database code before claiming any integration or adding migrations. No scheduler interface or telemetry availability is assumed by this document.

## 26. References

- Russell, S., Wefald, E. (1991). *Principles of Metareasoning*. Artificial Intelligence 49(1–3), 361–395. https://doi.org/10.1016/0004-3702(91)90015-C
- Horvitz, E., Breese, J. (1990). *Ideal Partition of Resources for Metareasoning*. Stanford KSL-90-26. https://www.microsoft.com/en-us/research/publication/ideal-partition-resources-metareasoning/
- Conitzer, V., Sandholm, T. (2003). *Definition and Complexity of Some Basic Metareasoning Problems*. IJCAI. https://ijcai.org/proceedings/2003/157
- Zilberstein, S. (2011). *Metareasoning and Bounded Rationality*. https://academic.oup.com/mit-press-scholarship-online/book/22122/chapter/182250158
- *Metareasoning for Planning Under Uncertainty*. IJCAI 2015. https://ijcai.org/proceedings/2015/229
- *A Validated Ontology for Metareasoning in Intelligent Systems* (2022). https://pmc.ncbi.nlm.nih.gov/articles/PMC9786144/
- De Sabbata, C. N., Sumers, T. R., Griffiths, T. L. (2024). *Rational Metareasoning for Large Language Models*. https://arxiv.org/abs/2410.05563

The literature motivates the control model. It does not establish that IThink has implemented it, that a VOC estimate is calibrated, or that a selected allocation is globally optimal.
