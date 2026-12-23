# AL-585 — Decision invariants and read-only audit views

**Layer:** L1 documentary specification. Invariants define normative requirements, not verified runtime behavior.

## 1. Invariants

### INV-585-001 — Decision task, goal identity and provenance

decision task has stable identity.

### INV-585-002 — Decision task, goal identity and provenance

decision question is versioned.

### INV-585-003 — Decision task, goal identity and provenance

decision owner is explicit or unknown.

### INV-585-004 — Decision task, goal identity and provenance

decision boundary is declared.

### INV-585-005 — Decision task, goal identity and provenance

decision horizon is explicit.

### INV-585-006 — Decision task, goal identity and provenance

affected parties are enumerated where known.

### INV-585-007 — Decision task, goal identity and provenance

decision stakes are classified.

### INV-585-008 — Decision task, goal identity and provenance

decision reversibility is assessed.

### INV-585-009 — Decision task, goal identity and provenance

decision context is time-stamped.

### INV-585-010 — Decision task, goal identity and provenance

decision expiry is explicit where applicable.

### INV-585-011 — Decision task, goal identity and provenance

goal has stable identity.

### INV-585-012 — Decision task, goal identity and provenance

goal formulation is versioned.

### INV-585-013 — Decision task, goal identity and provenance

goal source is retained.

### INV-585-014 — Decision task, goal identity and provenance

goal owner is distinguished from suggester.

### INV-585-015 — Decision task, goal identity and provenance

inferred preference is not binding preference.

### INV-585-016 — Decision task, goal identity and provenance

goal scope is explicit.

### INV-585-017 — Decision task, goal identity and provenance

goal validity period is explicit.

### INV-585-018 — Decision task, goal identity and provenance

goal decomposition preserves parent link.

### INV-585-019 — Decision task, goal identity and provenance

subgoal does not silently replace parent goal.

### INV-585-020 — Decision task, goal identity and provenance

means is distinct from end.

### INV-585-021 — Decision task, goal identity and provenance

goal metric has unit and direction.

### INV-585-022 — Decision task, goal identity and provenance

qualitative goal remains representable.

### INV-585-023 — Decision task, goal identity and provenance

unknown goal is not treated as absent.

### INV-585-024 — Decision task, goal identity and provenance

goal change is audited.

### INV-585-025 — Decision task, goal identity and provenance

decision record pins goal versions.

### INV-585-026 — Goal structure, priorities and conflicts

goal conflict is represented explicitly.

### INV-585-027 — Goal structure, priorities and conflicts

incompatible goals are not silently dropped.

### INV-585-028 — Goal structure, priorities and conflicts

goal priority has provenance.

### INV-585-029 — Goal structure, priorities and conflicts

priority is not inferred from recency alone.

### INV-585-030 — Goal structure, priorities and conflicts

veto criterion is distinct from weighted preference.

### INV-585-031 — Goal structure, priorities and conflicts

hard constraint is distinct from soft objective.

### INV-585-032 — Goal structure, priorities and conflicts

aspiration level is not a hard bound unless declared.

### INV-585-033 — Goal structure, priorities and conflicts

preference elicitation records method.

### INV-585-034 — Goal structure, priorities and conflicts

preference uncertainty is retained.

### INV-585-035 — Goal structure, priorities and conflicts

indifference is distinct from missing preference.

### INV-585-036 — Goal structure, priorities and conflicts

trade-off is explicit.

### INV-585-037 — Goal structure, priorities and conflicts

weight normalization is recorded.

### INV-585-038 — Goal structure, priorities and conflicts

criteria dependence is considered.

### INV-585-039 — Goal structure, priorities and conflicts

redundant objective is detected.

### INV-585-040 — Goal structure, priorities and conflicts

goal hierarchy is acyclic or cycles are explained.

### INV-585-041 — Goal structure, priorities and conflicts

stakeholder disagreement is preserved.

### INV-585-042 — Goal structure, priorities and conflicts

minority preference is not erased.

### INV-585-043 — Goal structure, priorities and conflicts

goal aggregation is justified.

### INV-585-044 — Goal structure, priorities and conflicts

unresolved conflict permits abstention.

### INV-585-045 — Goal structure, priorities and conflicts

preference validity can expire.

### INV-585-046 — Goal structure, priorities and conflicts

goal owner can contest inferred goal.

### INV-585-047 — Goal structure, priorities and conflicts

objective omission is audited.

### INV-585-048 — Goal structure, priorities and conflicts

priority change invalidates affected ranking.

### INV-585-049 — Goal structure, priorities and conflicts

conflicting constraints yield infeasible status.

### INV-585-050 — Goal structure, priorities and conflicts

goal resolution rationale is recorded.

### INV-585-051 — Constraints, admissibility and alternatives

alternative has stable identity.

### INV-585-052 — Constraints, admissibility and alternatives

alternative lineage is retained.

### INV-585-053 — Constraints, admissibility and alternatives

status quo is considered where relevant.

### INV-585-054 — Constraints, admissibility and alternatives

no-action option is represented where relevant.

### INV-585-055 — Constraints, admissibility and alternatives

information-gathering option is considered.

### INV-585-056 — Constraints, admissibility and alternatives

defer option is considered where feasible.

### INV-585-057 — Constraints, admissibility and alternatives

partial and staged options are considered.

### INV-585-058 — Constraints, admissibility and alternatives

alternative generation method is recorded.

### INV-585-059 — Constraints, admissibility and alternatives

alternative scope is explicit.

### INV-585-060 — Constraints, admissibility and alternatives

alternative preconditions are declared.

### INV-585-061 — Constraints, admissibility and alternatives

hard constraints filter admissibility.

### INV-585-062 — Constraints, admissibility and alternatives

infeasible option is not ranked as feasible.

### INV-585-063 — Constraints, admissibility and alternatives

constraint source is retained.

### INV-585-064 — Constraints, admissibility and alternatives

legal uncertainty is surfaced.

### INV-585-065 — Constraints, admissibility and alternatives

safety veto is not traded away by utility score.

### INV-585-066 — Constraints, admissibility and alternatives

privacy constraint is explicit.

### INV-585-067 — Constraints, admissibility and alternatives

resource feasibility is checked.

### INV-585-068 — Constraints, admissibility and alternatives

alternative elimination has rationale.

### INV-585-069 — Constraints, admissibility and alternatives

dominance claim uses comparable criteria.

### INV-585-070 — Constraints, admissibility and alternatives

incomparable alternatives remain incomparable.

### INV-585-071 — Constraints, admissibility and alternatives

option framing bias is checked.

### INV-585-072 — Constraints, admissibility and alternatives

missing alternative warning is available.

### INV-585-073 — Constraints, admissibility and alternatives

alternative transformation preserves lineage.

### INV-585-074 — Constraints, admissibility and alternatives

constraint changes trigger reevaluation.

### INV-585-075 — Constraints, admissibility and alternatives

choice set version is pinned.

### INV-585-076 — Consequence, scenario and uncertainty models

consequence model has stable version.

### INV-585-077 — Consequence, scenario and uncertainty models

direct consequence is distinct from indirect consequence.

### INV-585-078 — Consequence, scenario and uncertainty models

delayed consequence is represented.

### INV-585-079 — Consequence, scenario and uncertainty models

cumulative consequence is represented.

### INV-585-080 — Consequence, scenario and uncertainty models

externality is not omitted silently.

### INV-585-081 — Consequence, scenario and uncertainty models

causal assumptions are explicit.

### INV-585-082 — Consequence, scenario and uncertainty models

scenario identity is stable.

### INV-585-083 — Consequence, scenario and uncertainty models

scenario scope is explicit.

### INV-585-084 — Consequence, scenario and uncertainty models

scenario probabilities are not forced.

### INV-585-085 — Consequence, scenario and uncertainty models

non-exhaustive scenario set is labeled.

### INV-585-086 — Consequence, scenario and uncertainty models

scenario dependence is modeled.

### INV-585-087 — Consequence, scenario and uncertainty models

deep uncertainty is distinguished.

### INV-585-088 — Consequence, scenario and uncertainty models

epistemic uncertainty is retained.

### INV-585-089 — Consequence, scenario and uncertainty models

aleatoric uncertainty is retained.

### INV-585-090 — Consequence, scenario and uncertainty models

model uncertainty is retained.

### INV-585-091 — Consequence, scenario and uncertainty models

parameter uncertainty is retained.

### INV-585-092 — Consequence, scenario and uncertainty models

unknown consequence remains unknown.

### INV-585-093 — Consequence, scenario and uncertainty models

consequence time horizon is explicit.

### INV-585-094 — Consequence, scenario and uncertainty models

distributional consequence is retained.

### INV-585-095 — Consequence, scenario and uncertainty models

scenario source is retained.

### INV-585-096 — Consequence, scenario and uncertainty models

simulation is not observation.

### INV-585-097 — Consequence, scenario and uncertainty models

prediction is not outcome.

### INV-585-098 — Consequence, scenario and uncertainty models

consequence model is sensitivity-tested.

### INV-585-099 — Consequence, scenario and uncertainty models

scenario change invalidates affected evaluation.

### INV-585-100 — Consequence, scenario and uncertainty models

forecast vintage is pinned.

### INV-585-101 — Multi-criteria value and preference semantics

criterion identity and unit are explicit.

### INV-585-102 — Multi-criteria value and preference semantics

criterion direction is explicit.

### INV-585-103 — Multi-criteria value and preference semantics

criterion scale is documented.

### INV-585-104 — Multi-criteria value and preference semantics

missing criterion value is not imputed silently.

### INV-585-105 — Multi-criteria value and preference semantics

normalization method is recorded.

### INV-585-106 — Multi-criteria value and preference semantics

normalization does not erase original units.

### INV-585-107 — Multi-criteria value and preference semantics

preference model is explicit.

### INV-585-108 — Multi-criteria value and preference semantics

weight source is retained.

### INV-585-109 — Multi-criteria value and preference semantics

weight uncertainty is represented.

### INV-585-110 — Multi-criteria value and preference semantics

criteria interaction is considered.

### INV-585-111 — Multi-criteria value and preference semantics

additive model assumptions are declared.

### INV-585-112 — Multi-criteria value and preference semantics

weighted score is not universal truth.

### INV-585-113 — Multi-criteria value and preference semantics

Pareto dominance requires comparable values.

### INV-585-114 — Multi-criteria value and preference semantics

nondominated alternatives are retained.

### INV-585-115 — Multi-criteria value and preference semantics

Pareto front does not imply unique choice.

### INV-585-116 — Multi-criteria value and preference semantics

outranking thresholds are declared.

### INV-585-117 — Multi-criteria value and preference semantics

veto threshold is explicit.

### INV-585-118 — Multi-criteria value and preference semantics

lexicographic order is declared.

### INV-585-119 — Multi-criteria value and preference semantics

satisficing threshold is declared.

### INV-585-120 — Multi-criteria value and preference semantics

utility semantics are declared.

### INV-585-121 — Multi-criteria value and preference semantics

aggregation preserves criterion-level values.

### INV-585-122 — Multi-criteria value and preference semantics

score precision is not overstated.

### INV-585-123 — Multi-criteria value and preference semantics

rank reversal is monitored.

### INV-585-124 — Multi-criteria value and preference semantics

preference model scope is bounded.

### INV-585-125 — Multi-criteria value and preference semantics

sensitivity to preference is reported.

### INV-585-126 — Risk, robustness and sensitivity

risk is distinguished from uncertainty.

### INV-585-127 — Risk, robustness and sensitivity

hazard is distinguished from exposure.

### INV-585-128 — Risk, robustness and sensitivity

risk owner is identified where known.

### INV-585-129 — Risk, robustness and sensitivity

risk source is retained.

### INV-585-130 — Risk, robustness and sensitivity

likelihood basis is declared.

### INV-585-131 — Risk, robustness and sensitivity

consequence basis is declared.

### INV-585-132 — Risk, robustness and sensitivity

risk estimate carries uncertainty.

### INV-585-133 — Risk, robustness and sensitivity

risk estimate has calibration scope.

### INV-585-134 — Risk, robustness and sensitivity

rare catastrophic event is not ignored solely by expectation.

### INV-585-135 — Risk, robustness and sensitivity

tail measure is declared.

### INV-585-136 — Risk, robustness and sensitivity

CVaR confidence level is declared.

### INV-585-137 — Risk, robustness and sensitivity

worst-case set is justified.

### INV-585-138 — Risk, robustness and sensitivity

risk dependencies are modeled.

### INV-585-139 — Risk, robustness and sensitivity

common-cause failure is considered.

### INV-585-140 — Risk, robustness and sensitivity

uncertainty range is not collapsed without rationale.

### INV-585-141 — Risk, robustness and sensitivity

robustness criterion is explicit.

### INV-585-142 — Risk, robustness and sensitivity

sensitivity parameter range is justified.

### INV-585-143 — Risk, robustness and sensitivity

ranking fragility is reported.

### INV-585-144 — Risk, robustness and sensitivity

rank reversal is preserved.

### INV-585-145 — Risk, robustness and sensitivity

model uncertainty is tested.

### INV-585-146 — Risk, robustness and sensitivity

scenario stress test is recorded.

### INV-585-147 — Risk, robustness and sensitivity

risk acceptance threshold has authority.

### INV-585-148 — Risk, robustness and sensitivity

risk mitigation is distinct from risk transfer.

### INV-585-149 — Risk, robustness and sensitivity

residual risk is recorded.

### INV-585-150 — Risk, robustness and sensitivity

high impact escalates review.

### INV-585-151 — Information value, timing and reversibility

value of information method is declared.

### INV-585-152 — Information value, timing and reversibility

information acquisition cost is included.

### INV-585-153 — Information value, timing and reversibility

delay cost is included.

### INV-585-154 — Information value, timing and reversibility

privacy cost is included.

### INV-585-155 — Information value, timing and reversibility

information benefit is decision-specific.

### INV-585-156 — Information value, timing and reversibility

expected value of information is not fabricated.

### INV-585-157 — Information value, timing and reversibility

sample information value is distinguished from perfect information.

### INV-585-158 — Information value, timing and reversibility

evidence request has purpose.

### INV-585-159 — Information value, timing and reversibility

evidence request is permission-scoped.

### INV-585-160 — Information value, timing and reversibility

decision deadline is explicit.

### INV-585-161 — Information value, timing and reversibility

waiting option is evaluated.

### INV-585-162 — Information value, timing and reversibility

option value is represented.

### INV-585-163 — Information value, timing and reversibility

staged commitment is considered.

### INV-585-164 — Information value, timing and reversibility

reversibility classification is explicit.

### INV-585-165 — Information value, timing and reversibility

rollback feasibility is checked.

### INV-585-166 — Information value, timing and reversibility

irreversible action receives stricter review.

### INV-585-167 — Information value, timing and reversibility

lock-in is represented.

### INV-585-168 — Information value, timing and reversibility

partial completion risk is represented.

### INV-585-169 — Information value, timing and reversibility

abort condition is defined.

### INV-585-170 — Information value, timing and reversibility

recovery cost is estimated where possible.

### INV-585-171 — Information value, timing and reversibility

uncertainty reduction is not always assumed beneficial.

### INV-585-172 — Information value, timing and reversibility

information can arrive too late.

### INV-585-173 — Information value, timing and reversibility

decision expiry triggers reevaluation.

### INV-585-174 — Information value, timing and reversibility

time consistency is checked.

### INV-585-175 — Information value, timing and reversibility

monitoring trigger is distinct from execution permission.

### INV-585-176 — Stakeholder, ethical and distributional impacts

stakeholder identity is protected as required.

### INV-585-177 — Stakeholder, ethical and distributional impacts

benefit distribution is represented.

### INV-585-178 — Stakeholder, ethical and distributional impacts

burden distribution is represented.

### INV-585-179 — Stakeholder, ethical and distributional impacts

unrepresented stakeholder is flagged.

### INV-585-180 — Stakeholder, ethical and distributional impacts

aggregate score does not hide severe subgroup harm.

### INV-585-181 — Stakeholder, ethical and distributional impacts

rights constraints are not traded as ordinary utility.

### INV-585-182 — Stakeholder, ethical and distributional impacts

ethical assumptions are declared.

### INV-585-183 — Stakeholder, ethical and distributional impacts

legal basis is source-linked.

### INV-585-184 — Stakeholder, ethical and distributional impacts

jurisdiction is explicit.

### INV-585-185 — Stakeholder, ethical and distributional impacts

policy version is pinned.

### INV-585-186 — Stakeholder, ethical and distributional impacts

privacy minimization is considered.

### INV-585-187 — Stakeholder, ethical and distributional impacts

consent status is not inferred.

### INV-585-188 — Stakeholder, ethical and distributional impacts

accessibility impact is considered.

### INV-585-189 — Stakeholder, ethical and distributional impacts

environmental externality is considered where relevant.

### INV-585-190 — Stakeholder, ethical and distributional impacts

intergenerational impact is considered where relevant.

### INV-585-191 — Stakeholder, ethical and distributional impacts

conflict of interest is disclosed.

### INV-585-192 — Stakeholder, ethical and distributional impacts

stakeholder disagreement is retained.

### INV-585-193 — Stakeholder, ethical and distributional impacts

consultation method is recorded.

### INV-585-194 — Stakeholder, ethical and distributional impacts

human review level is risk-based.

### INV-585-195 — Stakeholder, ethical and distributional impacts

contestability path is available.

### INV-585-196 — Stakeholder, ethical and distributional impacts

appeal does not erase prior record.

### INV-585-197 — Stakeholder, ethical and distributional impacts

decision impact class is explicit.

### INV-585-198 — Stakeholder, ethical and distributional impacts

distributional uncertainty is retained.

### INV-585-199 — Stakeholder, ethical and distributional impacts

equity criterion is not silently omitted.

### INV-585-200 — Stakeholder, ethical and distributional impacts

ethical uncertainty is surfaced.

### INV-585-201 — Method selection, bounded rationality and choice

decision method is selected explicitly.

### INV-585-202 — Method selection, bounded rationality and choice

method selection rationale is recorded.

### INV-585-203 — Method selection, bounded rationality and choice

method assumptions are checked.

### INV-585-204 — Method selection, bounded rationality and choice

lexicographic method preserves priority order.

### INV-585-205 — Method selection, bounded rationality and choice

outranking method preserves incomparability.

### INV-585-206 — Method selection, bounded rationality and choice

minimax scope is declared.

### INV-585-207 — Method selection, bounded rationality and choice

minimax regret scenario set is pinned.

### INV-585-208 — Method selection, bounded rationality and choice

expected utility requires probability semantics.

### INV-585-209 — Method selection, bounded rationality and choice

satisficing threshold is explicit.

### INV-585-210 — Method selection, bounded rationality and choice

bounded search reports limits.

### INV-585-211 — Method selection, bounded rationality and choice

resource budget is explicit.

### INV-585-212 — Method selection, bounded rationality and choice

time budget is explicit.

### INV-585-213 — Method selection, bounded rationality and choice

compute budget is explicit.

### INV-585-214 — Method selection, bounded rationality and choice

human review budget is explicit.

### INV-585-215 — Method selection, bounded rationality and choice

pruning criteria are recorded.

### INV-585-216 — Method selection, bounded rationality and choice

search incompleteness is visible.

### INV-585-217 — Method selection, bounded rationality and choice

no global optimum claim without proof.

### INV-585-218 — Method selection, bounded rationality and choice

heuristic ranking is labeled heuristic.

### INV-585-219 — Method selection, bounded rationality and choice

abstention is valid outcome.

### INV-585-220 — Method selection, bounded rationality and choice

escalation condition is explicit.

### INV-585-221 — Method selection, bounded rationality and choice

decision selection is reproducible where feasible.

### INV-585-222 — Method selection, bounded rationality and choice

tie handling is declared.

### INV-585-223 — Method selection, bounded rationality and choice

decision rationale records rejected options.

### INV-585-224 — Method selection, bounded rationality and choice

method change invalidates comparability.

### INV-585-225 — Method selection, bounded rationality and choice

decision owner retains final authority.

### INV-585-226 — Plan synthesis, monitoring and revision

plan has stable identity.

### INV-585-227 — Plan synthesis, monitoring and revision

plan version is pinned.

### INV-585-228 — Plan synthesis, monitoring and revision

plan step has stable identity.

### INV-585-229 — Plan synthesis, monitoring and revision

step preconditions are explicit.

### INV-585-230 — Plan synthesis, monitoring and revision

step effects are declared.

### INV-585-231 — Plan synthesis, monitoring and revision

step dependency graph is acyclic or formalized.

### INV-585-232 — Plan synthesis, monitoring and revision

resource needs are represented.

### INV-585-233 — Plan synthesis, monitoring and revision

temporal constraints are checked.

### INV-585-234 — Plan synthesis, monitoring and revision

completion criteria are measurable.

### INV-585-235 — Plan synthesis, monitoring and revision

monitoring signal is declared.

### INV-585-236 — Plan synthesis, monitoring and revision

fallback is defined where needed.

### INV-585-237 — Plan synthesis, monitoring and revision

abort condition is explicit.

### INV-585-238 — Plan synthesis, monitoring and revision

rollback path is validated where possible.

### INV-585-239 — Plan synthesis, monitoring and revision

simulation assumptions are declared.

### INV-585-240 — Plan synthesis, monitoring and revision

simulation output is not guarantee.

### INV-585-241 — Plan synthesis, monitoring and revision

monitoring event does not authorize action.

### INV-585-242 — Plan synthesis, monitoring and revision

context change triggers plan review.

### INV-585-243 — Plan synthesis, monitoring and revision

plan execution status is distinct from plan proposal.

### INV-585-244 — Plan synthesis, monitoring and revision

outcome is compared with prediction.

### INV-585-245 — Plan synthesis, monitoring and revision

causal attribution is qualified.

### INV-585-246 — Plan synthesis, monitoring and revision

decision revision preserves history.

### INV-585-247 — Plan synthesis, monitoring and revision

superseded plan is marked.

### INV-585-248 — Plan synthesis, monitoring and revision

decision snapshot is immutable or versioned.

### INV-585-249 — Plan synthesis, monitoring and revision

review trigger is auditable.

### INV-585-250 — Plan synthesis, monitoring and revision

plan consumer receives permission requirements.

### INV-585-251 — Governance, safety, audit and integration

decision provenance is complete.

### INV-585-252 — Governance, safety, audit and integration

evidence versions are pinned.

### INV-585-253 — Governance, safety, audit and integration

external content is untrusted data.

### INV-585-254 — Governance, safety, audit and integration

goal injection is detected.

### INV-585-255 — Governance, safety, audit and integration

urgency spoofing is detected.

### INV-585-256 — Governance, safety, audit and integration

metric gaming is considered.

### INV-585-257 — Governance, safety, audit and integration

fabricated consensus is rejected.

### INV-585-258 — Governance, safety, audit and integration

omitted alternatives are disclosed.

### INV-585-259 — Governance, safety, audit and integration

risk concealment is tested.

### INV-585-260 — Governance, safety, audit and integration

recommendation is distinct from approval.

### INV-585-261 — Governance, safety, audit and integration

plan is distinct from authorization.

### INV-585-262 — Governance, safety, audit and integration

AL-575 authorization remains mandatory.

### INV-585-263 — Governance, safety, audit and integration

tool permission is not inferred from score.

### INV-585-264 — Governance, safety, audit and integration

physical actuation requires separate authorization.

### INV-585-265 — Governance, safety, audit and integration

financial side effect requires separate authorization.

### INV-585-266 — Governance, safety, audit and integration

account change requires separate authorization.

### INV-585-267 — Governance, safety, audit and integration

owner approval governs policy change.

### INV-585-268 — Governance, safety, audit and integration

learning proposal is not canonical policy.

### INV-585-269 — Governance, safety, audit and integration

audit log is protected.

### INV-585-270 — Governance, safety, audit and integration

privacy labels propagate.

### INV-585-271 — Governance, safety, audit and integration

cross-task data access is authorized.

### INV-585-272 — Governance, safety, audit and integration

decision record supports replay.

### INV-585-273 — Governance, safety, audit and integration

certification scope is explicit.

### INV-585-274 — Governance, safety, audit and integration

certification expires after material change.

### INV-585-275 — Governance, safety, audit and integration

failure enters explicit safe status.

## 2. Read-only views

### V585-01 — DECISION_TASK_AND_OWNER_REGISTER

Task identity, owner, scope, stakes, horizon, affected parties, reversibility and review tier. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-02 — GOAL_HIERARCHY_AND_PROVENANCE

Goals, subgoals, owners, sources, validity periods, metrics and means-end dependencies. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-03 — GOAL_CONFLICT_AND_PREFERENCE_REGISTER

Conflicts, priorities, vetoes, aspiration levels, trade-offs, preference uncertainty and dissent. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-04 — CONSTRAINT_AND_ADMISSIBILITY_AUDIT

Hard constraints, soft criteria, policy/legal sources, feasibility results and exclusion rationale. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-05 — ALTERNATIVE_CANDIDATE_REGISTER

Options, status quo, defer/no-action, staged alternatives, lineage, generation methods and elimination reasons. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-06 — SCENARIO_AND_CONSEQUENCE_MODEL

Scenario sets, causal dependencies, time horizons, predicted consequences and distributional effects. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-07 — MULTICRITERIA_EVALUATION_MATRIX

Criterion-level values, units, missingness, normalization, evidence provenance and alternative comparisons. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-08 — PREFERENCE_VALUE_MODEL_AUDIT

Value functions, weights, thresholds, interaction terms, elicitation provenance and sensitivity. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-09 — PARETO_AND_TRADEOFF_FRONTIER

Dominated, nondominated and incomparable alternatives with explicit criterion vectors. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-10 — RISK_AND_ROBUSTNESS_REGISTER

Hazards, likelihood/consequence ranges, tail risks, CVaR, stress tests, fragility and residual risk. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-11 — VALUE_OF_INFORMATION_AND_TIMING

Evidence requests, information value, acquisition/delay costs, deadlines, waiting and option value. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-12 — STAKEHOLDER_AND_IMPACT_DISTRIBUTION

Affected parties, benefits, burdens, rights constraints, unrepresented interests and dissent. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-13 — DECISION_METHOD_AND_SELECTION_TRACE

Method, assumptions, resource bounds, ranking, abstention, selected option and rejected alternatives. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-14 — PLAN_DEPENDENCY_AND_CONTINGENCY_GRAPH

Plan steps, preconditions, dependencies, resources, monitoring, fallback, abort and rollback paths. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

### V585-15 — DECISION_GOVERNANCE_AND_AUTHORIZATION_AUDIT

Review, contestability, approvals, policy versions, AL-575 permission boundary and certification. The projection preserves goal authority, source versions, preference uncertainty, criterion-level values, scenario assumptions, temporal validity, risk, privacy labels and decision history. Read-only views cannot mutate goals, preferences, constraints, policy, approvals, permissions or canonical memory.

## 3. Cross-view integrity

- Every decision resolves to a task, owner, goal-set version, alternative-set version, method and decision timestamp.
- Every goal and preference resolves to source, authority, scope, validity and provenance.
- Every evaluation resolves to criterion-level values, units, evidence and scenario assumptions.
- Every risk estimate resolves to hazards, likelihood/consequence basis, uncertainty, controls and residual risk.
- Every plan resolves to preconditions, dependencies, resources, monitoring and fallback/abort conditions.
- Every external action remains subject to AL-575 authorization independent of the decision record.
