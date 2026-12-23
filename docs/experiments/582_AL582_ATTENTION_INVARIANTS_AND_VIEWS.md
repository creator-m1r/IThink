# AL-582 — Attention invariants and read-only views

**Layer:** L1 documentary specification. These are normative design constraints, not claims of runtime compliance.

## 1. Invariants

### INV-582-001 — Candidate identity and evidence

every candidate has stable identity.

### INV-582-002 — Candidate identity and evidence

candidate type is explicit.

### INV-582-003 — Candidate identity and evidence

candidate source is retained.

### INV-582-004 — Candidate identity and evidence

candidate owner is explicit or unknown.

### INV-582-005 — Candidate identity and evidence

candidate context is versioned.

### INV-582-006 — Candidate identity and evidence

candidate lifecycle is explicit.

### INV-582-007 — Candidate identity and evidence

candidate expiry is defined or unknown.

### INV-582-008 — Candidate identity and evidence

candidate evidence is provenance-linked.

### INV-582-009 — Candidate identity and evidence

candidate creation time is retained.

### INV-582-010 — Candidate identity and evidence

candidate update time is retained.

### INV-582-011 — Candidate identity and evidence

duplicate candidates are detectable.

### INV-582-012 — Candidate identity and evidence

duplicate evidence is not double-counted.

### INV-582-013 — Candidate identity and evidence

candidate status is distinct from priority.

### INV-582-014 — Candidate identity and evidence

candidate priority is not factual truth.

### INV-582-015 — Candidate identity and evidence

candidate may remain unranked.

### INV-582-016 — Candidate identity and evidence

missing fields remain unknown.

### INV-582-017 — Candidate identity and evidence

candidate scope is bounded.

### INV-582-018 — Candidate identity and evidence

candidate access policy is explicit.

### INV-582-019 — Candidate identity and evidence

candidate sensitivity is labeled.

### INV-582-020 — Candidate identity and evidence

candidate deletion is auditable.

### INV-582-021 — Candidate identity and evidence

candidate merge is versioned.

### INV-582-022 — Candidate identity and evidence

candidate split is versioned.

### INV-582-023 — Candidate identity and evidence

candidate source trust is separate from salience.

### INV-582-024 — Candidate identity and evidence

candidate can be rejected with rationale.

### INV-582-025 — Candidate identity and evidence

candidate history is reconstructable.

### INV-582-026 — Goal relevance and top-down guidance

active goal has stable identifier.

### INV-582-027 — Goal relevance and top-down guidance

goal owner is recorded.

### INV-582-028 — Goal relevance and top-down guidance

goal version is pinned.

### INV-582-029 — Goal relevance and top-down guidance

goal relevance cites goal predicate.

### INV-582-030 — Goal relevance and top-down guidance

goal relevance is context-scoped.

### INV-582-031 — Goal relevance and top-down guidance

goal relevance is distinct from urgency.

### INV-582-032 — Goal relevance and top-down guidance

goal relevance is distinct from salience.

### INV-582-033 — Goal relevance and top-down guidance

goal relevance is distinct from confidence.

### INV-582-034 — Goal relevance and top-down guidance

goal dependencies are represented.

### INV-582-035 — Goal relevance and top-down guidance

goal deadline is time-zoned.

### INV-582-036 — Goal relevance and top-down guidance

goal expiry is explicit.

### INV-582-037 — Goal relevance and top-down guidance

conflicting goals remain visible.

### INV-582-038 — Goal relevance and top-down guidance

goal priority policy is versioned.

### INV-582-039 — Goal relevance and top-down guidance

goal completion evidence is required.

### INV-582-040 — Goal relevance and top-down guidance

goal cancellation is attributed.

### INV-582-041 — Goal relevance and top-down guidance

goal changes trigger reevaluation.

### INV-582-042 — Goal relevance and top-down guidance

stale goals cannot silently dominate.

### INV-582-043 — Goal relevance and top-down guidance

goal hierarchy is explicit.

### INV-582-044 — Goal relevance and top-down guidance

goal relevance can be unknown.

### INV-582-045 — Goal relevance and top-down guidance

goal relevance is explainable.

### INV-582-046 — Goal relevance and top-down guidance

goal selection does not authorize action.

### INV-582-047 — Goal relevance and top-down guidance

goal focus does not rewrite memory.

### INV-582-048 — Goal relevance and top-down guidance

goal conflict has resolution policy.

### INV-582-049 — Goal relevance and top-down guidance

goal owner override is audited.

### INV-582-050 — Goal relevance and top-down guidance

goal context is preserved across pause.

### INV-582-051 — Salience, novelty and surprise

salience feature is named.

### INV-582-052 — Salience, novelty and surprise

salience source modality is explicit.

### INV-582-053 — Salience, novelty and surprise

salience model version is pinned.

### INV-582-054 — Salience, novelty and surprise

salience score semantics are documented.

### INV-582-055 — Salience, novelty and surprise

salience is not probability.

### INV-582-056 — Salience, novelty and surprise

novelty is distinct from surprise.

### INV-582-057 — Salience, novelty and surprise

surprise is distinct from risk.

### INV-582-058 — Salience, novelty and surprise

prediction error has scoped prediction.

### INV-582-059 — Salience, novelty and surprise

prediction origin is retained.

### INV-582-060 — Salience, novelty and surprise

prediction horizon is retained.

### INV-582-061 — Salience, novelty and surprise

confidence affects surprise interpretation.

### INV-582-062 — Salience, novelty and surprise

change-point estimate is distinct from mismatch.

### INV-582-063 — Salience, novelty and surprise

rare event is not automatically important.

### INV-582-064 — Salience, novelty and surprise

intensity is not automatically relevance.

### INV-582-065 — Salience, novelty and surprise

repetition can cause habituation.

### INV-582-066 — Salience, novelty and surprise

habituation is context-scoped.

### INV-582-067 — Salience, novelty and surprise

salience cannot bypass safety policy.

### INV-582-068 — Salience, novelty and surprise

salience flooding is detected.

### INV-582-069 — Salience, novelty and surprise

adversarial urgency is assessed.

### INV-582-070 — Salience, novelty and surprise

source quality affects salience confidence.

### INV-582-071 — Salience, novelty and surprise

unknown salience is permitted.

### INV-582-072 — Salience, novelty and surprise

cross-modal salience scales are calibrated.

### INV-582-073 — Salience, novelty and surprise

salience policy is versioned.

### INV-582-074 — Salience, novelty and surprise

surprise does not prove causation.

### INV-582-075 — Salience, novelty and surprise

salience rationale is auditable.

### INV-582-076 — Priority composition and calibration

priority components are separately retained.

### INV-582-077 — Priority composition and calibration

composition policy is versioned.

### INV-582-078 — Priority composition and calibration

component units are declared.

### INV-582-079 — Priority composition and calibration

normalization method is declared.

### INV-582-080 — Priority composition and calibration

missing component handling is declared.

### INV-582-081 — Priority composition and calibration

unknown is not silently zero.

### INV-582-082 — Priority composition and calibration

weights are inspectable.

### INV-582-083 — Priority composition and calibration

weights have scope.

### INV-582-084 — Priority composition and calibration

weight changes are versioned.

### INV-582-085 — Priority composition and calibration

nonlinear transforms are documented.

### INV-582-086 — Priority composition and calibration

tie-breaking is deterministic or disclosed.

### INV-582-087 — Priority composition and calibration

priority is not a probability.

### INV-582-088 — Priority composition and calibration

priority is not moral worth.

### INV-582-089 — Priority composition and calibration

priority is not authorization.

### INV-582-090 — Priority composition and calibration

risk and urgency remain separate.

### INV-582-091 — Priority composition and calibration

deadline pressure is explicit.

### INV-582-092 — Priority composition and calibration

dependency constraints are explicit.

### INV-582-093 — Priority composition and calibration

resource cost is explicit.

### INV-582-094 — Priority composition and calibration

information value is explicit.

### INV-582-095 — Priority composition and calibration

uncertainty is explicit.

### INV-582-096 — Priority composition and calibration

policy sensitivity can be audited.

### INV-582-097 — Priority composition and calibration

priority ranking is reproducible.

### INV-582-098 — Priority composition and calibration

priority decay is declared.

### INV-582-099 — Priority composition and calibration

priority refresh trigger is declared.

### INV-582-100 — Priority composition and calibration

priority override is attributed.

### INV-582-101 — Focus stability and switching

focus set is explicit.

### INV-582-102 — Focus stability and switching

focus owner is explicit.

### INV-582-103 — Focus stability and switching

focus scope is explicit.

### INV-582-104 — Focus stability and switching

focus start time is recorded.

### INV-582-105 — Focus stability and switching

focus end condition is declared.

### INV-582-106 — Focus stability and switching

current task checkpoint exists.

### INV-582-107 — Focus stability and switching

interrupt threshold is versioned.

### INV-582-108 — Focus stability and switching

interrupt source is retained.

### INV-582-109 — Focus stability and switching

switch reason is recorded.

### INV-582-110 — Focus stability and switching

switch cost is estimated.

### INV-582-111 — Focus stability and switching

switch cost uncertainty is retained.

### INV-582-112 — Focus stability and switching

non-interruptible operation is marked.

### INV-582-113 — Focus stability and switching

preemption point is safe.

### INV-582-114 — Focus stability and switching

partial result is preserved.

### INV-582-115 — Focus stability and switching

resume condition is explicit.

### INV-582-116 — Focus stability and switching

resumption validates evidence freshness.

### INV-582-117 — Focus stability and switching

focus drift is detectable.

### INV-582-118 — Focus stability and switching

distraction resistance is measurable.

### INV-582-119 — Focus stability and switching

repeated interruption is monitored.

### INV-582-120 — Focus stability and switching

switch hysteresis is defined.

### INV-582-121 — Focus stability and switching

urgent exception is bounded.

### INV-582-122 — Focus stability and switching

focus release is auditable.

### INV-582-123 — Focus stability and switching

abandoned task is not silently forgotten.

### INV-582-124 — Focus stability and switching

context reconstruction is verified.

### INV-582-125 — Focus stability and switching

switch does not imply task completion.

### INV-582-126 — Resource allocation and scheduling

resource type is explicit.

### INV-582-127 — Resource allocation and scheduling

resource capacity is measured.

### INV-582-128 — Resource allocation and scheduling

resource budget has time scope.

### INV-582-129 — Resource allocation and scheduling

allocation owner is explicit.

### INV-582-130 — Resource allocation and scheduling

allocation is bounded.

### INV-582-131 — Resource allocation and scheduling

hard limits cannot be exceeded.

### INV-582-132 — Resource allocation and scheduling

soft budget policy is declared.

### INV-582-133 — Resource allocation and scheduling

CPU allocation is measured.

### INV-582-134 — Resource allocation and scheduling

memory allocation is measured.

### INV-582-135 — Resource allocation and scheduling

tool-call budget is measured.

### INV-582-136 — Resource allocation and scheduling

network or bandwidth budget is measured.

### INV-582-137 — Resource allocation and scheduling

human attention cost is represented.

### INV-582-138 — Resource allocation and scheduling

task dependency is explicit.

### INV-582-139 — Resource allocation and scheduling

deadline is explicit or absent.

### INV-582-140 — Resource allocation and scheduling

aging policy is declared.

### INV-582-141 — Resource allocation and scheduling

starvation is monitored.

### INV-582-142 — Resource allocation and scheduling

fairness policy is versioned.

### INV-582-143 — Resource allocation and scheduling

parallel task independence is checked.

### INV-582-144 — Resource allocation and scheduling

shared resource contention is visible.

### INV-582-145 — Resource allocation and scheduling

duplicate work is detected.

### INV-582-146 — Resource allocation and scheduling

resource reservation expires.

### INV-582-147 — Resource allocation and scheduling

resource release is recorded.

### INV-582-148 — Resource allocation and scheduling

scheduler decision is explainable.

### INV-582-149 — Resource allocation and scheduling

overload fallback is defined.

### INV-582-150 — Resource allocation and scheduling

resource use is audited.

### INV-582-151 — Uncertainty, value of information and exploration

uncertainty source is explicit.

### INV-582-152 — Uncertainty, value of information and exploration

uncertainty scope is explicit.

### INV-582-153 — Uncertainty, value of information and exploration

information value is task-specific.

### INV-582-154 — Uncertainty, value of information and exploration

information value assumptions are retained.

### INV-582-155 — Uncertainty, value of information and exploration

information acquisition cost is estimated.

### INV-582-156 — Uncertainty, value of information and exploration

information acquisition risk is estimated.

### INV-582-157 — Uncertainty, value of information and exploration

expected value is not guaranteed outcome.

### INV-582-158 — Uncertainty, value of information and exploration

approximation error is disclosed.

### INV-582-159 — Uncertainty, value of information and exploration

exploration budget is bounded.

### INV-582-160 — Uncertainty, value of information and exploration

exploration has declared purpose.

### INV-582-161 — Uncertainty, value of information and exploration

exploration is distinct from distraction.

### INV-582-162 — Uncertainty, value of information and exploration

exploitation has current evidence basis.

### INV-582-163 — Uncertainty, value of information and exploration

exploration can be deferred.

### INV-582-164 — Uncertainty, value of information and exploration

unknown unknowns are not fabricated.

### INV-582-165 — Uncertainty, value of information and exploration

repeated evidence dependence is checked.

### INV-582-166 — Uncertainty, value of information and exploration

uncertainty reduction is measured after acquisition.

### INV-582-167 — Uncertainty, value of information and exploration

information gain is not task utility.

### INV-582-168 — Uncertainty, value of information and exploration

decision relevance is explicit.

### INV-582-169 — Uncertainty, value of information and exploration

high uncertainty alone does not force endless analysis.

### INV-582-170 — Uncertainty, value of information and exploration

stopping criterion is declared.

### INV-582-171 — Uncertainty, value of information and exploration

value-of-information policy is versioned.

### INV-582-172 — Uncertainty, value of information and exploration

active observation follows AL-581.

### INV-582-173 — Uncertainty, value of information and exploration

simulation remains distinct from observation.

### INV-582-174 — Uncertainty, value of information and exploration

forecast remains distinct from fact.

### INV-582-175 — Uncertainty, value of information and exploration

exploration does not authorize action.

### INV-582-176 — Memory, checkpoints and continuity

checkpoint has stable ID.

### INV-582-177 — Memory, checkpoints and continuity

checkpoint references task version.

### INV-582-178 — Memory, checkpoints and continuity

checkpoint records active goal.

### INV-582-179 — Memory, checkpoints and continuity

checkpoint records focus scope.

### INV-582-180 — Memory, checkpoints and continuity

checkpoint records evidence cursor.

### INV-582-181 — Memory, checkpoints and continuity

checkpoint records assumptions.

### INV-582-182 — Memory, checkpoints and continuity

checkpoint records unresolved questions.

### INV-582-183 — Memory, checkpoints and continuity

checkpoint records partial outputs.

### INV-582-184 — Memory, checkpoints and continuity

checkpoint records resource state.

### INV-582-185 — Memory, checkpoints and continuity

checkpoint records side-effect state.

### INV-582-186 — Memory, checkpoints and continuity

checkpoint timestamp is explicit.

### INV-582-187 — Memory, checkpoints and continuity

checkpoint is immutable or versioned.

### INV-582-188 — Memory, checkpoints and continuity

resume validates checkpoint integrity.

### INV-582-189 — Memory, checkpoints and continuity

resume validates dependency freshness.

### INV-582-190 — Memory, checkpoints and continuity

changed world state is reconciled.

### INV-582-191 — Memory, checkpoints and continuity

stale checkpoint is flagged.

### INV-582-192 — Memory, checkpoints and continuity

context omitted from active set remains retrievable.

### INV-582-193 — Memory, checkpoints and continuity

attention activation is not durable memory.

### INV-582-194 — Memory, checkpoints and continuity

memory proposal requires evidence.

### INV-582-195 — Memory, checkpoints and continuity

canonical memory update is owner-governed.

### INV-582-196 — Memory, checkpoints and continuity

checkpoint deletion is audited.

### INV-582-197 — Memory, checkpoints and continuity

interrupted task remains discoverable.

### INV-582-198 — Memory, checkpoints and continuity

resumption is not assumed success.

### INV-582-199 — Memory, checkpoints and continuity

cross-session continuation is versioned.

### INV-582-200 — Memory, checkpoints and continuity

AL-578/579 temporal semantics are preserved.

### INV-582-201 — Safety, fairness and adversarial resilience

safety-critical candidate has escalation path.

### INV-582-202 — Safety, fairness and adversarial resilience

risk estimate has evidence.

### INV-582-203 — Safety, fairness and adversarial resilience

severity is distinct from likelihood.

### INV-582-204 — Safety, fairness and adversarial resilience

irreversibility is explicit.

### INV-582-205 — Safety, fairness and adversarial resilience

urgency spoofing is detectable.

### INV-582-206 — Safety, fairness and adversarial resilience

priority injection is detectable.

### INV-582-207 — Safety, fairness and adversarial resilience

repetition attack is detectable.

### INV-582-208 — Safety, fairness and adversarial resilience

salience flooding is bounded.

### INV-582-209 — Safety, fairness and adversarial resilience

source impersonation is checked.

### INV-582-210 — Safety, fairness and adversarial resilience

untrusted content cannot change policy.

### INV-582-211 — Safety, fairness and adversarial resilience

candidate cannot grant own priority override.

### INV-582-212 — Safety, fairness and adversarial resilience

fairness constraints are enforced.

### INV-582-213 — Safety, fairness and adversarial resilience

protected tasks cannot be starved.

### INV-582-214 — Safety, fairness and adversarial resilience

sensitive data uses least privilege.

### INV-582-215 — Safety, fairness and adversarial resilience

purpose limitation is enforced.

### INV-582-216 — Safety, fairness and adversarial resilience

human override is attributed.

### INV-582-217 — Safety, fairness and adversarial resilience

override scope is bounded.

### INV-582-218 — Safety, fairness and adversarial resilience

override expiry is explicit.

### INV-582-219 — Safety, fairness and adversarial resilience

scheduler cannot bypass AL-575.

### INV-582-220 — Safety, fairness and adversarial resilience

attention cannot trigger unauthorized actuation.

### INV-582-221 — Safety, fairness and adversarial resilience

resource exhaustion has safe mode.

### INV-582-222 — Safety, fairness and adversarial resilience

failure mode is visible.

### INV-582-223 — Safety, fairness and adversarial resilience

degraded mode preserves audit.

### INV-582-224 — Safety, fairness and adversarial resilience

policy rollback is supported.

### INV-582-225 — Safety, fairness and adversarial resilience

emergency escalation is auditable.

### INV-582-226 — Feedback, metacognition and evaluation

selection outcome is linked to decision.

### INV-582-227 — Feedback, metacognition and evaluation

missed signal is measurable.

### INV-582-228 — Feedback, metacognition and evaluation

false interruption is measurable.

### INV-582-229 — Feedback, metacognition and evaluation

switch cost is measured.

### INV-582-230 — Feedback, metacognition and evaluation

task resumption quality is measured.

### INV-582-231 — Feedback, metacognition and evaluation

deadline performance is measured.

### INV-582-232 — Feedback, metacognition and evaluation

resource efficiency is measured.

### INV-582-233 — Feedback, metacognition and evaluation

fairness is measured.

### INV-582-234 — Feedback, metacognition and evaluation

attention calibration is scoped.

### INV-582-235 — Feedback, metacognition and evaluation

metric denominator is declared.

### INV-582-236 — Feedback, metacognition and evaluation

benchmark workload is pinned.

### INV-582-237 — Feedback, metacognition and evaluation

evaluation data is versioned.

### INV-582-238 — Feedback, metacognition and evaluation

training and evaluation leakage is prevented.

### INV-582-239 — Feedback, metacognition and evaluation

policy change is compared to baseline.

### INV-582-240 — Feedback, metacognition and evaluation

ablation is possible.

### INV-582-241 — Feedback, metacognition and evaluation

overload is detectable.

### INV-582-242 — Feedback, metacognition and evaluation

fixation is detectable.

### INV-582-243 — Feedback, metacognition and evaluation

distraction is detectable.

### INV-582-244 — Feedback, metacognition and evaluation

repeated deferral is detectable.

### INV-582-245 — Feedback, metacognition and evaluation

blind spot is recorded.

### INV-582-246 — Feedback, metacognition and evaluation

human feedback is attributed.

### INV-582-247 — Feedback, metacognition and evaluation

feedback does not auto-edit policy.

### INV-582-248 — Feedback, metacognition and evaluation

regression threshold is declared.

### INV-582-249 — Feedback, metacognition and evaluation

readiness scope is explicit.

### INV-582-250 — Feedback, metacognition and evaluation

certification decision is owner-attributed.

### INV-582-251 — Interfaces, provenance and governance

attention interface schema is versioned.

### INV-582-252 — Interfaces, provenance and governance

candidate contract is typed.

### INV-582-253 — Interfaces, provenance and governance

consumer receives component priorities.

### INV-582-254 — Interfaces, provenance and governance

consumer receives rationale.

### INV-582-255 — Interfaces, provenance and governance

consumer receives uncertainty.

### INV-582-256 — Interfaces, provenance and governance

consumer receives resource budget.

### INV-582-257 — Interfaces, provenance and governance

consumer receives expiry.

### INV-582-258 — Interfaces, provenance and governance

consumer receives privacy label.

### INV-582-259 — Interfaces, provenance and governance

decision trace is immutable or versioned.

### INV-582-260 — Interfaces, provenance and governance

policy version is pinned.

### INV-582-261 — Interfaces, provenance and governance

model version is pinned.

### INV-582-262 — Interfaces, provenance and governance

input source lineage is retained.

### INV-582-263 — Interfaces, provenance and governance

override trace is retained.

### INV-582-264 — Interfaces, provenance and governance

read-only projection cannot mutate policy.

### INV-582-265 — Interfaces, provenance and governance

API cannot execute tasks implicitly.

### INV-582-266 — Interfaces, provenance and governance

planning and execution are separate.

### INV-582-267 — Interfaces, provenance and governance

capability and permission remain separate.

### INV-582-268 — Interfaces, provenance and governance

AL-575 authorization is mandatory.

### INV-582-269 — Interfaces, provenance and governance

AL-576 skill governance is preserved.

### INV-582-270 — Interfaces, provenance and governance

AL-577 self-model boundary is preserved.

### INV-582-271 — Interfaces, provenance and governance

AL-580 world model remains source of entity identity.

### INV-582-272 — Interfaces, provenance and governance

AL-581 observation provenance is preserved.

### INV-582-273 — Interfaces, provenance and governance

AL-579 temporal contract is preserved.

### INV-582-274 — Interfaces, provenance and governance

owner approval controls canonical policy.

### INV-582-275 — Interfaces, provenance and governance

release scope is auditable.

### INV-582-276 — Lifecycle and cross-context robustness

operating workload is declared.

### INV-582-277 — Lifecycle and cross-context robustness

resource envelope is declared.

### INV-582-278 — Lifecycle and cross-context robustness

latency target is declared.

### INV-582-279 — Lifecycle and cross-context robustness

supported modality is declared.

### INV-582-280 — Lifecycle and cross-context robustness

context boundary is declared.

### INV-582-281 — Lifecycle and cross-context robustness

priority policy portability is tested.

### INV-582-282 — Lifecycle and cross-context robustness

domain shift is measured.

### INV-582-283 — Lifecycle and cross-context robustness

goal shift is measured.

### INV-582-284 — Lifecycle and cross-context robustness

sensor salience shift is measured.

### INV-582-285 — Lifecycle and cross-context robustness

task-switch frequency is measured.

### INV-582-286 — Lifecycle and cross-context robustness

high interruption workload is tested.

### INV-582-287 — Lifecycle and cross-context robustness

long-duration workload is tested.

### INV-582-288 — Lifecycle and cross-context robustness

resource contention is tested.

### INV-582-289 — Lifecycle and cross-context robustness

partial tool outage is tested.

### INV-582-290 — Lifecycle and cross-context robustness

missing priority feature is tested.

### INV-582-291 — Lifecycle and cross-context robustness

conflicting goals are tested.

### INV-582-292 — Lifecycle and cross-context robustness

stale evidence is tested.

### INV-582-293 — Lifecycle and cross-context robustness

deadline collision is tested.

### INV-582-294 — Lifecycle and cross-context robustness

safety escalation is tested.

### INV-582-295 — Lifecycle and cross-context robustness

adversarial input is tested.

### INV-582-296 — Lifecycle and cross-context robustness

fairness under load is tested.

### INV-582-297 — Lifecycle and cross-context robustness

checkpoint recovery is tested.

### INV-582-298 — Lifecycle and cross-context robustness

policy rollback is tested.

### INV-582-299 — Lifecycle and cross-context robustness

degraded mode is tested.

### INV-582-300 — Lifecycle and cross-context robustness

certification expiration is explicit.

## 2. Read-only views

### V582-01 — ATTENTION_CANDIDATE_REGISTER

Candidates, source lineage, type, context, owner, lifecycle, privacy label and expiry. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-02 — ACTIVE_GOAL_RELEVANCE

Goal predicates, candidate relevance evidence, dependencies, deadlines and conflicts. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-03 — SALIENCE_AND_NOVELTY_COMPONENTS

Modality-specific salience, novelty, surprise and prediction-error components with model versions. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-04 — PRIORITY_COMPOSITION_AUDIT

Component values, units, missingness, normalization, weights, policy version and sensitivity. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-05 — CURRENT_FOCUS_AND_INTERRUPTIBILITY

Active focus set, protected tasks, interrupt thresholds, current checkpoint and permitted interruption causes. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-06 — TASK_SWITCH_DECISION_TRACE

Continue/switch/pause/defer alternatives, rationale, switching cost, expected benefit and selected transition. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-07 — CHECKPOINT_AND_RESUMPTION_LEDGER

Immutable task checkpoints, evidence cursors, assumptions, partial outputs, freshness checks and resume status. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-08 — COGNITIVE_RESOURCE_BUDGET

CPU, memory, tool calls, time, bandwidth, human review and reserved capacity. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-09 — SCHEDULER_FAIRNESS_AND_AGING

Queue order, deadlines, aging, starvation, fairness constraints, dependency graph and resource contention. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-10 — INFORMATION_VALUE_AND_EXPLORATION

Uncertainty, information value estimates, acquisition costs, risks, exploration budget and outcomes. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-11 — ATTENTION_FEEDBACK_AND_METRICS

Missed signals, false interruptions, task outcomes, switch costs, overload, calibration and resource efficiency. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-12 — ADVERSARIAL_PRIORITY_MONITOR

Urgency spoofing, priority injection, repetition, salience flooding and untrusted-source alerts. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-13 — HUMAN_REVIEW_AND_OVERRIDE

Escalations, review context, decision deadlines, override scope, owner and audit history. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-14 — POLICY_VERSION_AND_GOVERNANCE

Policy versions, thresholds, weights, approvals, change rationale, rollback and certification scope. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

### V582-15 — ATTENTION_PROVENANCE_AND_INTEGRATION

Decision lineage, source/model versions, temporal contract, privacy labels and downstream interface consumers. Each projection must expose applicable provenance, time scope, policy version, component semantics, uncertainty, resource limits, privacy labels and audit history. Views are read-only and cannot alter policy, checkpoints, canonical memory or execution authorization.

## 3. Cross-view integrity

- Every priority decision resolves to its candidate, evidence, component values and policy version.
- Every focus transition resolves to prior and next focus, interruption cause, switch cost and checkpoint.
- Every resource allocation resolves to a bounded budget, owner, reservation and release event.
- Every resumed task resolves to a checkpoint and freshness validation.
- Every human override resolves to reviewer, scope, rationale, expiry and affected decisions.
- Every attention output preserves AL-575 authorization separation.
