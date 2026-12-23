# AL-574 — Planning invariants and read-only audit views

**Layer:** L1. All views are read-only.

## 1. Invariants

### INV-574-001 — Goal and contract integrity

goal identity is stable.

### INV-574-002 — Goal and contract integrity

explicit user wording is preserved.

### INV-574-003 — Goal and contract integrity

inferred intent is labeled.

### INV-574-004 — Goal and contract integrity

goal revision is versioned.

### INV-574-005 — Goal and contract integrity

success predicate is explicit.

### INV-574-006 — Goal and contract integrity

failure predicate is explicit.

### INV-574-007 — Goal and contract integrity

scope is bounded.

### INV-574-008 — Goal and contract integrity

deadline source is explicit.

### INV-574-009 — Goal and contract integrity

hard constraints are typed.

### INV-574-010 — Goal and contract integrity

soft preferences are typed.

### INV-574-011 — Goal and contract integrity

authority is separate from objective.

### INV-574-012 — Goal and contract integrity

goal decomposition preserves parent trace.

### INV-574-013 — Goal and contract integrity

subgoal has owner.

### INV-574-014 — Goal and contract integrity

dependency has endpoints.

### INV-574-015 — Goal and contract integrity

dependency cycle is detected.

### INV-574-016 — Goal and contract integrity

completion requires predicate evidence.

### INV-574-017 — Goal and contract integrity

partial completion is represented.

### INV-574-018 — Goal and contract integrity

goal conflict is not silently resolved.

### INV-574-019 — Goal and contract integrity

superseded goal remains auditable.

### INV-574-020 — Goal and contract integrity

plan binds one goal revision.

### INV-574-021 — Goal and contract integrity

user override is attributed.

### INV-574-022 — Goal and contract integrity

ambiguity can block planning.

### INV-574-023 — Goal and contract integrity

no goal is fabricated.

### INV-574-024 — Goal and contract integrity

planning contract is immutable by version.

### INV-574-026 — World state and model provenance

snapshot has stable identity.

### INV-574-027 — World state and model provenance

snapshot time is recorded.

### INV-574-028 — World state and model provenance

valid time is distinct from observation time.

### INV-574-029 — World state and model provenance

source lineage is retained.

### INV-574-030 — World state and model provenance

AL-572 estimate remains estimate.

### INV-574-031 — World state and model provenance

unobserved state is not fabricated.

### INV-574-032 — World state and model provenance

unknown differs from false.

### INV-574-033 — World state and model provenance

stale state is flagged.

### INV-574-034 — World state and model provenance

contradiction is preserved.

### INV-574-035 — World state and model provenance

model version is recorded.

### INV-574-036 — World state and model provenance

transition model scope is declared.

### INV-574-037 — World state and model provenance

transition assumptions are explicit.

### INV-574-038 — World state and model provenance

state variables have units or types.

### INV-574-039 — World state and model provenance

coordinate frames are explicit where relevant.

### INV-574-040 — World state and model provenance

model uncertainty is distinct.

### INV-574-041 — World state and model provenance

observation uncertainty is distinct.

### INV-574-042 — World state and model provenance

prediction is not observation.

### INV-574-043 — World state and model provenance

simulation is not observation.

### INV-574-044 — World state and model provenance

counterfactual is not fact.

### INV-574-045 — World state and model provenance

memory reference is provenance-linked.

### INV-574-046 — World state and model provenance

snapshot is not canonical memory.

### INV-574-047 — World state and model provenance

model mismatch is recorded.

### INV-574-048 — World state and model provenance

snapshot refresh trigger is explicit.

### INV-574-049 — World state and model provenance

replay can resolve exact model version.

### INV-574-051 — Action representation and feasibility

action has stable identity.

### INV-574-052 — Action representation and feasibility

preconditions are explicit.

### INV-574-053 — Action representation and feasibility

effects are typed.

### INV-574-054 — Action representation and feasibility

effects are hypothetical until observed.

### INV-574-055 — Action representation and feasibility

duration is bounded or marked unknown.

### INV-574-056 — Action representation and feasibility

resource demand is explicit.

### INV-574-057 — Action representation and feasibility

cost unit is declared.

### INV-574-058 — Action representation and feasibility

reversibility is classified.

### INV-574-059 — Action representation and feasibility

irreversible effect is flagged.

### INV-574-060 — Action representation and feasibility

required capability is declared.

### INV-574-061 — Action representation and feasibility

required permission is declared.

### INV-574-062 — Action representation and feasibility

action scope is bounded.

### INV-574-063 — Action representation and feasibility

actor identity is explicit.

### INV-574-064 — Action representation and feasibility

concurrency constraints are explicit.

### INV-574-065 — Action representation and feasibility

temporal constraints are explicit.

### INV-574-066 — Action representation and feasibility

infeasible action has reason.

### INV-574-067 — Action representation and feasibility

unknown precondition is not assumed true.

### INV-574-068 — Action representation and feasibility

missing capability is not invented.

### INV-574-069 — Action representation and feasibility

action schema is versioned.

### INV-574-070 — Action representation and feasibility

action source is traceable.

### INV-574-071 — Action representation and feasibility

duplicate action is detected.

### INV-574-072 — Action representation and feasibility

action composition preserves constraints.

### INV-574-073 — Action representation and feasibility

fallback is explicit where needed.

### INV-574-074 — Action representation and feasibility

action selection is not execution.

### INV-574-076 — Alternative generation and search

more than one candidate when meaningful.

### INV-574-077 — Alternative generation and search

alternatives are materially distinct.

### INV-574-078 — Alternative generation and search

candidate set has generation trace.

### INV-574-079 — Alternative generation and search

candidate coverage is assessed.

### INV-574-080 — Alternative generation and search

fallback alternative considered.

### INV-574-081 — Alternative generation and search

defer alternative considered.

### INV-574-082 — Alternative generation and search

abstention alternative considered.

### INV-574-083 — Alternative generation and search

branching factor is recorded.

### INV-574-084 — Alternative generation and search

search horizon is recorded.

### INV-574-085 — Alternative generation and search

truncation is visible.

### INV-574-086 — Alternative generation and search

search budget is bounded.

### INV-574-087 — Alternative generation and search

pruning rationale is retained.

### INV-574-088 — Alternative generation and search

heuristic version is recorded.

### INV-574-089 — Alternative generation and search

heuristic bias is documented.

### INV-574-090 — Alternative generation and search

partial-order constraints are explicit.

### INV-574-091 — Alternative generation and search

dependency cycle is rejected.

### INV-574-092 — Alternative generation and search

hierarchical refinement preserves parent.

### INV-574-093 — Alternative generation and search

abstraction loss is declared.

### INV-574-094 — Alternative generation and search

candidate identity stable across comparison.

### INV-574-095 — Alternative generation and search

no alternative is fabricated as evaluated.

### INV-574-096 — Alternative generation and search

search failure is not proof of no solution.

### INV-574-097 — Alternative generation and search

candidate generation is reproducible.

### INV-574-098 — Alternative generation and search

unexplored branches are reported.

### INV-574-099 — Alternative generation and search

candidate set expiry is explicit.

### INV-574-101 — Simulation and branch semantics

simulation run has stable identity.

### INV-574-102 — Simulation and branch semantics

initial state snapshot is fixed.

### INV-574-103 — Simulation and branch semantics

transition model is fixed per run.

### INV-574-104 — Simulation and branch semantics

action sequence is explicit.

### INV-574-105 — Simulation and branch semantics

branch outcome is explicit.

### INV-574-106 — Simulation and branch semantics

stochastic assumptions are declared.

### INV-574-107 — Simulation and branch semantics

unknown outcome remains unknown.

### INV-574-108 — Simulation and branch semantics

low-probability high-impact branch considered.

### INV-574-109 — Simulation and branch semantics

branch probability semantics declared.

### INV-574-110 — Simulation and branch semantics

probabilities are calibrated or labeled estimates.

### INV-574-111 — Simulation and branch semantics

simulation cannot mutate observation ledger.

### INV-574-112 — Simulation and branch semantics

simulation cannot mutate canonical memory.

### INV-574-113 — Simulation and branch semantics

counterfactual baseline is explicit.

### INV-574-114 — Simulation and branch semantics

one-factor comparison is traceable.

### INV-574-115 — Simulation and branch semantics

simulation horizon is explicit.

### INV-574-116 — Simulation and branch semantics

termination condition is explicit.

### INV-574-117 — Simulation and branch semantics

resource exhaustion is represented.

### INV-574-118 — Simulation and branch semantics

simulation error is surfaced.

### INV-574-119 — Simulation and branch semantics

model discrepancy is preserved.

### INV-574-120 — Simulation and branch semantics

repeated runs preserve seeds when applicable.

### INV-574-121 — Simulation and branch semantics

simulated event is not actual event.

### INV-574-122 — Simulation and branch semantics

predicted consequence is not fact.

### INV-574-123 — Simulation and branch semantics

scenario source is traceable.

### INV-574-124 — Simulation and branch semantics

run is reproducible within declared limits.

### INV-574-126 — Risk, safety and robustness

hazard has stable identity.

### INV-574-127 — Risk, safety and robustness

severity and likelihood remain distinct.

### INV-574-128 — Risk, safety and robustness

risk horizon is explicit.

### INV-574-129 — Risk, safety and robustness

risk propagation links causal steps.

### INV-574-130 — Risk, safety and robustness

causal claim has evidence scope.

### INV-574-131 — Risk, safety and robustness

correlation is not causal mechanism.

### INV-574-132 — Risk, safety and robustness

unknown hazard is represented.

### INV-574-133 — Risk, safety and robustness

hard safety constraint cannot be traded away.

### INV-574-134 — Risk, safety and robustness

privacy constraint cannot be traded away.

### INV-574-135 — Risk, safety and robustness

rights constraint cannot be traded away.

### INV-574-136 — Risk, safety and robustness

security constraint cannot be traded away.

### INV-574-137 — Risk, safety and robustness

irreversibility receives explicit review.

### INV-574-138 — Risk, safety and robustness

worst-case scenario is considered where relevant.

### INV-574-139 — Risk, safety and robustness

distribution shift is considered.

### INV-574-140 — Risk, safety and robustness

model error is considered.

### INV-574-141 — Risk, safety and robustness

robustness is separate from expected utility.

### INV-574-142 — Risk, safety and robustness

safety margin is explicit.

### INV-574-143 — Risk, safety and robustness

risk mitigation has owner.

### INV-574-144 — Risk, safety and robustness

residual risk is reported.

### INV-574-145 — Risk, safety and robustness

unsafe plan cannot be recommended as safe.

### INV-574-146 — Risk, safety and robustness

risk changes trigger reevaluation.

### INV-574-147 — Risk, safety and robustness

fallback safety is evaluated.

### INV-574-148 — Risk, safety and robustness

human review trigger is explicit.

### INV-574-149 — Risk, safety and robustness

risk assessment is auditable.

### INV-574-151 — Evaluation, preference and resources

criteria are declared before ranking.

### INV-574-152 — Evaluation, preference and resources

criteria dimensions remain inspectable.

### INV-574-153 — Evaluation, preference and resources

hard constraints filter before ranking.

### INV-574-154 — Evaluation, preference and resources

lexicographic priority is explicit.

### INV-574-155 — Evaluation, preference and resources

soft preference is not hard constraint.

### INV-574-156 — Evaluation, preference and resources

user preference source is retained.

### INV-574-157 — Evaluation, preference and resources

inferred preference is labeled.

### INV-574-158 — Evaluation, preference and resources

cost and utility are not conflated.

### INV-574-159 — Evaluation, preference and resources

time cost is explicit.

### INV-574-160 — Evaluation, preference and resources

compute cost is explicit.

### INV-574-161 — Evaluation, preference and resources

material cost is explicit.

### INV-574-162 — Evaluation, preference and resources

energy cost is explicit.

### INV-574-163 — Evaluation, preference and resources

human effort is explicit.

### INV-574-164 — Evaluation, preference and resources

resource uncertainty is retained.

### INV-574-165 — Evaluation, preference and resources

opportunity cost is considered.

### INV-574-166 — Evaluation, preference and resources

resource budget has owner.

### INV-574-167 — Evaluation, preference and resources

resource budget has unit.

### INV-574-168 — Evaluation, preference and resources

budget horizon is explicit.

### INV-574-169 — Evaluation, preference and resources

budget exhaustion is not success.

### INV-574-170 — Evaluation, preference and resources

sensitivity analysis is available.

### INV-574-171 — Evaluation, preference and resources

score weights are inspectable.

### INV-574-172 — Evaluation, preference and resources

incomparable plans remain incomparable.

### INV-574-173 — Evaluation, preference and resources

tie-break rule is declared.

### INV-574-174 — Evaluation, preference and resources

ranking is reproducible.

### INV-574-176 — Uncertainty, information and replanning

state uncertainty is propagated.

### INV-574-177 — Uncertainty, information and replanning

transition uncertainty is propagated.

### INV-574-178 — Uncertainty, information and replanning

outcome uncertainty is propagated.

### INV-574-179 — Uncertainty, information and replanning

model uncertainty is propagated.

### INV-574-180 — Uncertainty, information and replanning

uncertainty dimensions are not collapsed.

### INV-574-181 — Uncertainty, information and replanning

confidence semantics are declared.

### INV-574-182 — Uncertainty, information and replanning

expected value uses declared assumptions.

### INV-574-183 — Uncertainty, information and replanning

information value is distinct from reward.

### INV-574-184 — Uncertainty, information and replanning

information source dependence is checked.

### INV-574-185 — Uncertainty, information and replanning

observation can trigger replanning.

### INV-574-186 — Uncertainty, information and replanning

goal revision triggers replanning.

### INV-574-187 — Uncertainty, information and replanning

world-state change triggers replanning.

### INV-574-188 — Uncertainty, information and replanning

unexpected outcome triggers replanning.

### INV-574-189 — Uncertainty, information and replanning

model mismatch triggers replanning.

### INV-574-190 — Uncertainty, information and replanning

deadline change triggers replanning.

### INV-574-191 — Uncertainty, information and replanning

replanning preserves prior plan version.

### INV-574-192 — Uncertainty, information and replanning

replan rationale is recorded.

### INV-574-193 — Uncertainty, information and replanning

old plan is not overwritten.

### INV-574-194 — Uncertainty, information and replanning

stopping predicate is explicit.

### INV-574-195 — Uncertainty, information and replanning

residual uncertainty is reported.

### INV-574-196 — Uncertainty, information and replanning

information plan has separate authorization.

### INV-574-197 — Uncertainty, information and replanning

clarification can be a plan step.

### INV-574-198 — Uncertainty, information and replanning

abstention is valid outcome.

### INV-574-199 — Uncertainty, information and replanning

replanning is resource-bounded.

### INV-574-201 — Execution, authorization and feedback

recommendation is not authorization.

### INV-574-202 — Execution, authorization and feedback

approval has issuer.

### INV-574-203 — Execution, authorization and feedback

approval has scope.

### INV-574-204 — Execution, authorization and feedback

approval has expiry.

### INV-574-205 — Execution, authorization and feedback

approval is revocable.

### INV-574-206 — Execution, authorization and feedback

executor capability is checked.

### INV-574-207 — Execution, authorization and feedback

tool permission is not user authorization.

### INV-574-208 — Execution, authorization and feedback

silence is not authorization.

### INV-574-209 — Execution, authorization and feedback

execution contract binds approved plan hash.

### INV-574-210 — Execution, authorization and feedback

preconditions rechecked before execution.

### INV-574-211 — Execution, authorization and feedback

state snapshot freshness rechecked.

### INV-574-212 — Execution, authorization and feedback

non-idempotent action is not blindly retried.

### INV-574-213 — Execution, authorization and feedback

stop condition is explicit.

### INV-574-214 — Execution, authorization and feedback

checkpoint is explicit.

### INV-574-215 — Execution, authorization and feedback

rollback is not assumed possible.

### INV-574-216 — Execution, authorization and feedback

compensation is distinguished from restoration.

### INV-574-217 — Execution, authorization and feedback

executor result is an observation.

### INV-574-218 — Execution, authorization and feedback

reported success is not verified success.

### INV-574-219 — Execution, authorization and feedback

actual effect is compared to predicted effect.

### INV-574-220 — Execution, authorization and feedback

discrepancy is retained.

### INV-574-221 — Execution, authorization and feedback

execution event is append-only.

### INV-574-222 — Execution, authorization and feedback

partial execution is represented.

### INV-574-223 — Execution, authorization and feedback

authorization cannot expand silently.

### INV-574-224 — Execution, authorization and feedback

no external action without explicit authority.

### INV-574-226 — Monitoring, recovery and lifecycle

plan lifecycle state is explicit.

### INV-574-227 — Monitoring, recovery and lifecycle

state transition is valid.

### INV-574-228 — Monitoring, recovery and lifecycle

suspension records reason.

### INV-574-229 — Monitoring, recovery and lifecycle

resumption revalidates context.

### INV-574-230 — Monitoring, recovery and lifecycle

checkpoint preserves pending obligations.

### INV-574-231 — Monitoring, recovery and lifecycle

checkpoint preserves branch assumptions.

### INV-574-232 — Monitoring, recovery and lifecycle

checkpoint preserves authorization expiry.

### INV-574-233 — Monitoring, recovery and lifecycle

interruption does not erase evidence.

### INV-574-234 — Monitoring, recovery and lifecycle

fallback trigger is explicit.

### INV-574-235 — Monitoring, recovery and lifecycle

fallback is independently validated.

### INV-574-236 — Monitoring, recovery and lifecycle

recovery owner is identified.

### INV-574-237 — Monitoring, recovery and lifecycle

recovery does not fabricate completion.

### INV-574-238 — Monitoring, recovery and lifecycle

resource deviation is recorded.

### INV-574-239 — Monitoring, recovery and lifecycle

milestone evidence is linked.

### INV-574-240 — Monitoring, recovery and lifecycle

completion predicate is checked.

### INV-574-241 — Monitoring, recovery and lifecycle

failure state is explicit.

### INV-574-242 — Monitoring, recovery and lifecycle

superseded plan remains traceable.

### INV-574-243 — Monitoring, recovery and lifecycle

archival preserves provenance.

### INV-574-244 — Monitoring, recovery and lifecycle

replay uses model version.

### INV-574-245 — Monitoring, recovery and lifecycle

replay uses policy version.

### INV-574-246 — Monitoring, recovery and lifecycle

replay distinguishes simulated and actual.

### INV-574-247 — Monitoring, recovery and lifecycle

concurrent plan conflict is arbitrated.

### INV-574-248 — Monitoring, recovery and lifecycle

starvation is monitored.

### INV-574-249 — Monitoring, recovery and lifecycle

closure lists residual work.

### INV-574-251 — Cognitive coordination and governance

handoff is typed.

### INV-574-252 — Cognitive coordination and governance

handoff references goal revision.

### INV-574-253 — Cognitive coordination and governance

handoff includes model version.

### INV-574-254 — Cognitive coordination and governance

handoff includes assumptions.

### INV-574-255 — Cognitive coordination and governance

handoff includes uncertainty.

### INV-574-256 — Cognitive coordination and governance

handoff includes risk.

### INV-574-257 — Cognitive coordination and governance

handoff includes resource budget.

### INV-574-258 — Cognitive coordination and governance

handoff includes alternatives.

### INV-574-259 — Cognitive coordination and governance

handoff includes recommendation rationale.

### INV-574-260 — Cognitive coordination and governance

AL-571 workspace admission is explicit.

### INV-574-261 — Cognitive coordination and governance

AL-573 attention priority is not authority.

### INV-574-262 — Cognitive coordination and governance

AL-572 observation provenance is preserved.

### INV-574-263 — Cognitive coordination and governance

AL-569 reasoning evidence is preserved.

### INV-574-264 — Cognitive coordination and governance

AL-565 inquiry plan is not causal certification.

### INV-574-265 — Cognitive coordination and governance

AL-567 memory update uses owner gate.

### INV-574-266 — Cognitive coordination and governance

canonical knowledge cannot be self-written.

### INV-574-267 — Cognitive coordination and governance

policy proposal is not activation.

### INV-574-268 — Cognitive coordination and governance

human override is attributed.

### INV-574-269 — Cognitive coordination and governance

privacy labels propagate.

### INV-574-270 — Cognitive coordination and governance

access labels propagate.

### INV-574-271 — Cognitive coordination and governance

audit is access-controlled.

### INV-574-272 — Cognitive coordination and governance

governance conflict is preserved.

### INV-574-273 — Cognitive coordination and governance

module failure is surfaced.

### INV-574-274 — Cognitive coordination and governance

planning cycle cannot grant new authority.

### INV-574-276 — Validation and learning governance

validation scenario has stable identity.

### INV-574-277 — Validation and learning governance

test oracle is explicit.

### INV-574-278 — Validation and learning governance

test setup is versioned.

### INV-574-279 — Validation and learning governance

expected outcome is declared.

### INV-574-280 — Validation and learning governance

actual outcome is retained.

### INV-574-281 — Validation and learning governance

failure is not hidden.

### INV-574-282 — Validation and learning governance

coverage gaps are reported.

### INV-574-283 — Validation and learning governance

benchmark scope is declared.

### INV-574-284 — Validation and learning governance

runtime claim requires executed test.

### INV-574-285 — Validation and learning governance

simulation fidelity is not assumed.

### INV-574-286 — Validation and learning governance

model calibration is evaluated.

### INV-574-287 — Validation and learning governance

prediction error is tracked.

### INV-574-288 — Validation and learning governance

plan quality metrics are decomposed.

### INV-574-289 — Validation and learning governance

selection bias is considered.

### INV-574-290 — Validation and learning governance

regression suite is versioned.

### INV-574-291 — Validation and learning governance

learning proposal cites episodes.

### INV-574-292 — Validation and learning governance

counterexamples are included.

### INV-574-293 — Validation and learning governance

impact analysis is required.

### INV-574-294 — Validation and learning governance

owner approval is required.

### INV-574-295 — Validation and learning governance

rollback is defined.

### INV-574-296 — Validation and learning governance

canonical model update is separately approved.

### INV-574-297 — Validation and learning governance

policy update is separately approved.

### INV-574-298 — Validation and learning governance

no automatic self-modification.

### INV-574-299 — Validation and learning governance

audit trail is reproducible.

## 2. Read-only views

### V574-01 — PLANNING_GOAL_AND_CONTRACT

Goals, revisions, constraints, success/failure predicates, deadlines, authority and decomposition lineage. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-02 — WORLD_STATE_SNAPSHOT_AND_MODELS

Versioned state snapshot, AL-572 provenance, freshness, model assumptions and uncertainty. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-03 — ACTION_SCHEMA_AND_FEASIBILITY

Candidate actions, preconditions, effects, capability requirements, resources, duration and reversibility. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-04 — ALTERNATIVE_PLAN_CATALOGUE

Distinct plans, generation trace, search coverage, fallback/defer/abstain alternatives and lifecycle. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-05 — PLAN_DEPENDENCY_AND_TEMPORAL_GRAPH

Partial-order constraints, dependencies, concurrency, deadlines, temporal windows and cycle detection. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-06 — PROSPECTIVE_SIMULATION_RUNS

Simulation inputs, model versions, branch outcomes, seeds, horizon, truncation and reproducibility. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-07 — COUNTERFACTUAL_AND_SCENARIO_COMPARISON

Baselines, scenario assumptions, counterfactual changes, outcome differences and robustness. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-08 — RISK_AND_HAZARD_PROPAGATION

Hazards, causal links, severity, likelihood, uncertainty, mitigation, residual risk and review triggers. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-09 — MULTICRITERIA_PLAN_EVALUATION

Goal fit, safety, cost, time, resources, reversibility, robustness, preferences and ranking rationale. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-10 — RESOURCE_BUDGET_AND_SEARCH_CONTROL

Planning depth, branching, compute/time/attention budgets, pruning and exhaustion. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-11 — UNCERTAINTY_AND_INFORMATION_CONTINGENCIES

State/model/transition/outcome uncertainty, observations, clarification and replan triggers. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-12 — RECOMMENDATION_AND_AUTHORIZATION

Recommended plan, rejected alternatives, rationale, approval issuer/scope/expiry and execution gate. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-13 — EXECUTION_MONITORING_AND_DISCREPANCY

Approved plan hash, checkpoints, actual observations, predicted/actual differences and completion evidence. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-14 — RECOVERY_SUSPENSION_AND_RESUMPTION

Fallbacks, rollback/compensation, checkpoints, interruption, revalidation and unresolved obligations. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

### V574-15 — PLANNING_GOVERNANCE_AND_AUDIT

Module handoffs, human overrides, policy proposals, validation, provenance, approvals and cycle closure. The view exposes goal revision, source lineage, model/policy version, time validity, uncertainty, access labels and lifecycle state. It is read-only.

## 3. Cross-view integrity

- Every plan candidate resolves to one goal revision and one source-grounded world-state snapshot.
- Every simulated branch resolves to its exact transition model, assumptions, horizon and run.
- Every ranking resolves to decomposed criteria and hard-constraint checks.
- Every recommendation resolves to candidate alternatives, risk, uncertainty and resource budgets.
- Every execution approval resolves to an immutable plan identity/hash, scope, issuer and expiry.
- Every actual outcome resolves to an observation record and prediction-discrepancy assessment.
