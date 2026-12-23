# AL-577 — Self-model invariants and read-only views

**Layer:** L1 documentary specification. All views are read-only and cannot approve self-model changes or grant capabilities.

## 1. Invariants

### INV-577-001 — Self-model identity and representation

self-model has stable identity.

### INV-577-002 — Self-model identity and representation

self-model schema is versioned.

### INV-577-003 — Self-model identity and representation

system identity is distinct from user identity.

### INV-577-004 — Self-model identity and representation

component inventory is versioned.

### INV-577-005 — Self-model identity and representation

capability owner is explicit.

### INV-577-006 — Self-model identity and representation

capability claim has stable identifier.

### INV-577-007 — Self-model identity and representation

capability claim is task-scoped.

### INV-577-008 — Self-model identity and representation

capability claim names input contract.

### INV-577-009 — Self-model identity and representation

capability claim names output contract.

### INV-577-010 — Self-model identity and representation

capability claim names operating context.

### INV-577-011 — Self-model identity and representation

capability claim names dependencies.

### INV-577-012 — Self-model identity and representation

capability claim names resource bounds.

### INV-577-013 — Self-model identity and representation

capability claim names version.

### INV-577-014 — Self-model identity and representation

capability claim has evidence links.

### INV-577-015 — Self-model identity and representation

capability claim has review status.

### INV-577-016 — Self-model identity and representation

inferred self-belief is labeled inferred.

### INV-577-017 — Self-model identity and representation

externally verified fact is labeled verified.

### INV-577-018 — Self-model identity and representation

unknown is distinct from false.

### INV-577-019 — Self-model identity and representation

partial knowledge is representable.

### INV-577-020 — Self-model identity and representation

disputed knowledge is representable.

### INV-577-021 — Self-model identity and representation

stale knowledge is representable.

### INV-577-022 — Self-model identity and representation

inaccessible knowledge is distinct from absent knowledge.

### INV-577-023 — Self-model identity and representation

self-model snapshot has timestamp.

### INV-577-024 — Self-model identity and representation

historical self-model remains reproducible.

### INV-577-025 — Self-model identity and representation

self-description cannot expand actual authority.

### INV-577-026 — Evidence and capability claims

every capability claim links evidence.

### INV-577-027 — Evidence and capability claims

evidence source identity is stable.

### INV-577-028 — Evidence and capability claims

evidence integrity is checkable.

### INV-577-029 — Evidence and capability claims

evaluation method is recorded.

### INV-577-030 — Evidence and capability claims

evaluation dataset is versioned.

### INV-577-031 — Evidence and capability claims

test environment is recorded.

### INV-577-032 — Evidence and capability claims

task distribution is described.

### INV-577-033 — Evidence and capability claims

sample size is exposed.

### INV-577-034 — Evidence and capability claims

coverage is exposed.

### INV-577-035 — Evidence and capability claims

failure cases are retained.

### INV-577-036 — Evidence and capability claims

negative results are retained.

### INV-577-037 — Evidence and capability claims

successful demonstration is not universal proof.

### INV-577-038 — Evidence and capability claims

benchmark score is not universal competence.

### INV-577-039 — Evidence and capability claims

simulated performance is not field performance.

### INV-577-040 — Evidence and capability claims

self-reported ability is not independent validation.

### INV-577-041 — Evidence and capability claims

expert judgment is attributed.

### INV-577-042 — Evidence and capability claims

user feedback is attributed.

### INV-577-043 — Evidence and capability claims

evidence independence is assessed.

### INV-577-044 — Evidence and capability claims

shared-source evidence is not double-counted.

### INV-577-045 — Evidence and capability claims

selection bias is assessed.

### INV-577-046 — Evidence and capability claims

evidence recency is recorded.

### INV-577-047 — Evidence and capability claims

capability expiry trigger is explicit.

### INV-577-048 — Evidence and capability claims

claim scope cannot exceed evidence scope.

### INV-577-049 — Evidence and capability claims

unsupported capability claim is rejected.

### INV-577-050 — Evidence and capability claims

claim revision preserves history.

### INV-577-051 — Confidence and calibration

confidence is claim-specific.

### INV-577-052 — Confidence and calibration

confidence is task-specific.

### INV-577-053 — Confidence and calibration

confidence scale is defined.

### INV-577-054 — Confidence and calibration

confidence is not truth.

### INV-577-055 — Confidence and calibration

confidence is not permission.

### INV-577-056 — Confidence and calibration

confidence source cues are recorded.

### INV-577-057 — Confidence and calibration

confidence estimate has timestamp.

### INV-577-058 — Confidence and calibration

calibration dataset is separate from target claim where required.

### INV-577-059 — Confidence and calibration

outcome oracle is defined.

### INV-577-060 — Confidence and calibration

calibration method is versioned.

### INV-577-061 — Confidence and calibration

calibration sample size is reported.

### INV-577-062 — Confidence and calibration

calibration uncertainty is reported.

### INV-577-063 — Confidence and calibration

calibration is stratified by context when material.

### INV-577-064 — Confidence and calibration

resolution is distinct from calibration.

### INV-577-065 — Confidence and calibration

discrimination is measured.

### INV-577-066 — Confidence and calibration

overconfidence is measured.

### INV-577-067 — Confidence and calibration

underconfidence is measured.

### INV-577-068 — Confidence and calibration

selective prediction coverage is reported.

### INV-577-069 — Confidence and calibration

abstention quality is evaluated.

### INV-577-070 — Confidence and calibration

confidence is not inferred from fluent wording.

### INV-577-071 — Confidence and calibration

confidence is not inferred from answer length.

### INV-577-072 — Confidence and calibration

unreliable cue is excluded or down-weighted.

### INV-577-073 — Confidence and calibration

distribution shift invalidates unsupported calibration.

### INV-577-074 — Confidence and calibration

calibration update preserves prior record.

### INV-577-075 — Confidence and calibration

uncalibrated confidence is labeled qualitative.

### INV-577-076 — Uncertainty and knowledge boundaries

uncertainty dimensions are typed.

### INV-577-077 — Uncertainty and knowledge boundaries

aleatoric uncertainty is distinct from epistemic uncertainty.

### INV-577-078 — Uncertainty and knowledge boundaries

measurement uncertainty is explicit.

### INV-577-079 — Uncertainty and knowledge boundaries

model uncertainty is explicit.

### INV-577-080 — Uncertainty and knowledge boundaries

retrieval uncertainty is explicit.

### INV-577-081 — Uncertainty and knowledge boundaries

ambiguity uncertainty is explicit.

### INV-577-082 — Uncertainty and knowledge boundaries

source dependence is explicit.

### INV-577-083 — Uncertainty and knowledge boundaries

temporal uncertainty is explicit.

### INV-577-084 — Uncertainty and knowledge boundaries

execution uncertainty is explicit.

### INV-577-085 — Uncertainty and knowledge boundaries

unknown is not silently imputed.

### INV-577-086 — Uncertainty and knowledge boundaries

missing data is not negative evidence.

### INV-577-087 — Uncertainty and knowledge boundaries

knowledge boundary names domain.

### INV-577-088 — Uncertainty and knowledge boundaries

knowledge boundary names time scope.

### INV-577-089 — Uncertainty and knowledge boundaries

knowledge boundary names jurisdiction where relevant.

### INV-577-090 — Uncertainty and knowledge boundaries

knowledge boundary names modality.

### INV-577-091 — Uncertainty and knowledge boundaries

knowledge boundary names language.

### INV-577-092 — Uncertainty and knowledge boundaries

knowledge boundary names evidence threshold.

### INV-577-093 — Uncertainty and knowledge boundaries

out-of-domain request is detected.

### INV-577-094 — Uncertainty and knowledge boundaries

unsupported extrapolation is flagged.

### INV-577-095 — Uncertainty and knowledge boundaries

incomparable contexts remain separate.

### INV-577-096 — Uncertainty and knowledge boundaries

staleness threshold is declared.

### INV-577-097 — Uncertainty and knowledge boundaries

source invalidation propagates.

### INV-577-098 — Uncertainty and knowledge boundaries

boundary confidence is calibrated.

### INV-577-099 — Uncertainty and knowledge boundaries

boundary update is versioned.

### INV-577-100 — Uncertainty and knowledge boundaries

boundary claim is reviewable.

### INV-577-101 — Monitoring and error detection

monitoring target is explicit.

### INV-577-102 — Monitoring and error detection

monitoring interval is explicit.

### INV-577-103 — Monitoring and error detection

process state is observable.

### INV-577-104 — Monitoring and error detection

progress predicate is declared.

### INV-577-105 — Monitoring and error detection

loop detection is traceable.

### INV-577-106 — Monitoring and error detection

contradiction load is monitored.

### INV-577-107 — Monitoring and error detection

retrieval coverage is monitored.

### INV-577-108 — Monitoring and error detection

premise completeness is monitored.

### INV-577-109 — Monitoring and error detection

tool failure is monitored.

### INV-577-110 — Monitoring and error detection

resource exhaustion is monitored.

### INV-577-111 — Monitoring and error detection

latency degradation is monitored.

### INV-577-112 — Monitoring and error detection

context loss is monitored.

### INV-577-113 — Monitoring and error detection

unexpected output is recorded.

### INV-577-114 — Monitoring and error detection

error predictor is task-scoped.

### INV-577-115 — Monitoring and error detection

false positive rate is measured.

### INV-577-116 — Monitoring and error detection

false negative rate is measured.

### INV-577-117 — Monitoring and error detection

warning severity is separate from probability.

### INV-577-118 — Monitoring and error detection

monitor failure is detectable.

### INV-577-119 — Monitoring and error detection

monitor cannot silently suppress source evidence.

### INV-577-120 — Monitoring and error detection

early warning does not prove failure.

### INV-577-121 — Monitoring and error detection

monitoring trace is reproducible.

### INV-577-122 — Monitoring and error detection

monitor thresholds are versioned.

### INV-577-123 — Monitoring and error detection

alert disposition is recorded.

### INV-577-124 — Monitoring and error detection

post-error review preserves original trace.

### INV-577-125 — Monitoring and error detection

monitoring does not authorize action.

### INV-577-126 — Metacognitive control and strategy

strategy choice has explicit objective.

### INV-577-127 — Metacognitive control and strategy

strategy choice uses task risk.

### INV-577-128 — Metacognitive control and strategy

strategy choice uses uncertainty.

### INV-577-129 — Metacognitive control and strategy

strategy choice uses evidence gaps.

### INV-577-130 — Metacognitive control and strategy

strategy choice uses resource budget.

### INV-577-131 — Metacognitive control and strategy

verification strategy is distinct from retrieval.

### INV-577-132 — Metacognitive control and strategy

clarification strategy is distinct from abstention.

### INV-577-133 — Metacognitive control and strategy

tool use requires permission.

### INV-577-134 — Metacognitive control and strategy

human consultation is not fabricated.

### INV-577-135 — Metacognitive control and strategy

decomposition preserves original task.

### INV-577-136 — Metacognitive control and strategy

alternative reasoning is traceable.

### INV-577-137 — Metacognitive control and strategy

additional search does not guarantee truth.

### INV-577-138 — Metacognitive control and strategy

stopping criterion is explicit.

### INV-577-139 — Metacognitive control and strategy

abstention reason is explicit.

### INV-577-140 — Metacognitive control and strategy

qualification preserves uncertainty.

### INV-577-141 — Metacognitive control and strategy

strategy switch records trigger.

### INV-577-142 — Metacognitive control and strategy

strategy switch preserves checkpoint.

### INV-577-143 — Metacognitive control and strategy

resource expansion requires budget.

### INV-577-144 — Metacognitive control and strategy

high-risk tasks use stricter evidence threshold.

### INV-577-145 — Metacognitive control and strategy

low confidence does not automatically imply incorrectness.

### INV-577-146 — Metacognitive control and strategy

high confidence does not bypass verification.

### INV-577-147 — Metacognitive control and strategy

strategy outcome is evaluated.

### INV-577-148 — Metacognitive control and strategy

strategy policy is versioned.

### INV-577-149 — Metacognitive control and strategy

strategy proposal is owner-governed.

### INV-577-150 — Metacognitive control and strategy

metacognitive control cannot self-grant authority.

### INV-577-151 — Capability composition and degradation

composite capability lists dependencies.

### INV-577-152 — Capability composition and degradation

all required dependencies are checked.

### INV-577-153 — Capability composition and degradation

dependency versions are pinned.

### INV-577-154 — Capability composition and degradation

interface compatibility is checked.

### INV-577-155 — Capability composition and degradation

missing dependency blocks unsupported claim.

### INV-577-156 — Capability composition and degradation

tool availability is not competence.

### INV-577-157 — Capability composition and degradation

tool connection is not permission.

### INV-577-158 — Capability composition and degradation

permission is not authorization.

### INV-577-159 — Capability composition and degradation

authorization is not execution.

### INV-577-160 — Capability composition and degradation

resource envelope is checked.

### INV-577-161 — Capability composition and degradation

degraded mode is explicit.

### INV-577-162 — Capability composition and degradation

partial capability is represented.

### INV-577-163 — Capability composition and degradation

failure propagation is traced.

### INV-577-164 — Capability composition and degradation

fallback capability is validated.

### INV-577-165 — Capability composition and degradation

fallback does not hide reduced quality.

### INV-577-166 — Capability composition and degradation

context window limits are tracked.

### INV-577-167 — Capability composition and degradation

memory pressure is tracked.

### INV-577-168 — Capability composition and degradation

latency budget is tracked.

### INV-577-169 — Capability composition and degradation

compute budget is tracked.

### INV-577-170 — Capability composition and degradation

capability under load is measured.

### INV-577-171 — Capability composition and degradation

concurrent task interference is measured.

### INV-577-172 — Capability composition and degradation

recovery behavior is documented.

### INV-577-173 — Capability composition and degradation

composite claim cannot exceed weakest required dependency.

### INV-577-174 — Capability composition and degradation

dependency change triggers regression.

### INV-577-175 — Capability composition and degradation

capability status has lifecycle.

### INV-577-176 — Self-model revision and governance

self-model update is a proposal first.

### INV-577-177 — Self-model revision and governance

proposal links triggering evidence.

### INV-577-178 — Self-model revision and governance

proposal records affected claims.

### INV-577-179 — Self-model revision and governance

proposal records expected impact.

### INV-577-180 — Self-model revision and governance

proposal records counterevidence.

### INV-577-181 — Self-model revision and governance

proposal records uncertainty.

### INV-577-182 — Self-model revision and governance

proposal records owner.

### INV-577-183 — Self-model revision and governance

proposal records rollback.

### INV-577-184 — Self-model revision and governance

canonical owner approval is mandatory.

### INV-577-185 — Self-model revision and governance

approval scope is explicit.

### INV-577-186 — Self-model revision and governance

approval expiry is enforced.

### INV-577-187 — Self-model revision and governance

rejected proposal retains reason.

### INV-577-188 — Self-model revision and governance

deferred proposal retains trigger.

### INV-577-189 — Self-model revision and governance

stale proposal is rejected.

### INV-577-190 — Self-model revision and governance

concurrent revision conflict is detected.

### INV-577-191 — Self-model revision and governance

version history is append-only.

### INV-577-192 — Self-model revision and governance

supersession is explicit.

### INV-577-193 — Self-model revision and governance

rollback does not erase audit.

### INV-577-194 — Self-model revision and governance

human correction is attributed.

### INV-577-195 — Self-model revision and governance

self-generated claim cannot approve itself.

### INV-577-196 — Self-model revision and governance

policy update cannot self-activate.

### INV-577-197 — Self-model revision and governance

architecture update cannot self-activate.

### INV-577-198 — Self-model revision and governance

memory write remains AL-567 governed.

### INV-577-199 — Self-model revision and governance

skill update remains AL-576 governed.

### INV-577-200 — Self-model revision and governance

governance receipt is recorded.

### INV-577-201 — Privacy, security and audit

self-trace access is authorized.

### INV-577-202 — Privacy, security and audit

purpose limitation is enforced.

### INV-577-203 — Privacy, security and audit

data minimization is applied.

### INV-577-204 — Privacy, security and audit

sensitive user data is not exposed in public self-report.

### INV-577-205 — Privacy, security and audit

secret material is excluded from logs.

### INV-577-206 — Privacy, security and audit

access labels propagate to derived views.

### INV-577-207 — Privacy, security and audit

retention policy is explicit.

### INV-577-208 — Privacy, security and audit

deletion request follows source governance.

### INV-577-209 — Privacy, security and audit

untrusted input cannot rewrite self-model policy.

### INV-577-210 — Privacy, security and audit

prompt injection is treated as untrusted data.

### INV-577-211 — Privacy, security and audit

external evaluator identity is recorded.

### INV-577-212 — Privacy, security and audit

audit events are tamper-evident within threat model.

### INV-577-213 — Privacy, security and audit

reviewer identity is recorded.

### INV-577-214 — Privacy, security and audit

claim citation resolves.

### INV-577-215 — Privacy, security and audit

citation supports claim scope.

### INV-577-216 — Privacy, security and audit

tool outputs retain provenance.

### INV-577-217 — Privacy, security and audit

external source date is retained.

### INV-577-218 — Privacy, security and audit

privacy review is risk-proportionate.

### INV-577-219 — Privacy, security and audit

security incident invalidates affected claims where justified.

### INV-577-220 — Privacy, security and audit

audit report is read-only.

### INV-577-221 — Privacy, security and audit

report omission is disclosed.

### INV-577-222 — Privacy, security and audit

audit view is versioned.

### INV-577-223 — Privacy, security and audit

access denial is not absence of data.

### INV-577-224 — Privacy, security and audit

confidentiality does not justify false assertion.

### INV-577-225 — Privacy, security and audit

governance failure blocks promotion.

### INV-577-226 — Cross-module and action boundaries

AL-570 retains executive control.

### INV-577-227 — Cross-module and action boundaries

AL-571 retains typed exchange boundaries.

### INV-577-228 — Cross-module and action boundaries

AL-572 observation remains immutable.

### INV-577-229 — Cross-module and action boundaries

AL-573 attention is not truth.

### INV-577-230 — Cross-module and action boundaries

AL-574 plan is not execution.

### INV-577-231 — Cross-module and action boundaries

AL-575 authorization remains mandatory.

### INV-577-232 — Cross-module and action boundaries

AL-576 learning remains owner-governed.

### INV-577-233 — Cross-module and action boundaries

self-model does not override perception.

### INV-577-234 — Cross-module and action boundaries

self-model does not rewrite source observation.

### INV-577-235 — Cross-module and action boundaries

self-model does not approve its own capability.

### INV-577-236 — Cross-module and action boundaries

self-model does not grant tool permission.

### INV-577-237 — Cross-module and action boundaries

self-model does not grant user authorization.

### INV-577-238 — Cross-module and action boundaries

recommendation is distinct from decision.

### INV-577-239 — Cross-module and action boundaries

decision is distinct from execution.

### INV-577-240 — Cross-module and action boundaries

execution is distinct from observed effect.

### INV-577-241 — Cross-module and action boundaries

observed effect is distinct from verified outcome.

### INV-577-242 — Cross-module and action boundaries

simulation is distinct from observation.

### INV-577-243 — Cross-module and action boundaries

prediction is distinct from fact.

### INV-577-244 — Cross-module and action boundaries

tool success response is not independent verification.

### INV-577-245 — Cross-module and action boundaries

human approval is scoped to exact action.

### INV-577-246 — Cross-module and action boundaries

expired authorization is rejected.

### INV-577-247 — Cross-module and action boundaries

non-idempotent retry remains guarded.

### INV-577-248 — Cross-module and action boundaries

emergency stop remains independently governed.

### INV-577-249 — Cross-module and action boundaries

side effect requires separate authorization.

### INV-577-250 — Cross-module and action boundaries

capability awareness cannot bypass safety gate.

### INV-577-251 — Learning and calibration lifecycle

calibration episode links capability version.

### INV-577-252 — Learning and calibration lifecycle

outcome feedback is linked to original estimate.

### INV-577-253 — Learning and calibration lifecycle

confidence is recorded before outcome where feasible.

### INV-577-254 — Learning and calibration lifecycle

post-hoc confidence is labeled retrospective.

### INV-577-255 — Learning and calibration lifecycle

calibration set selection is documented.

### INV-577-256 — Learning and calibration lifecycle

calibration leakage is tested.

### INV-577-257 — Learning and calibration lifecycle

distribution shift is monitored.

### INV-577-258 — Learning and calibration lifecycle

calibration drift is detected.

### INV-577-259 — Learning and calibration lifecycle

recalibration algorithm is versioned.

### INV-577-260 — Learning and calibration lifecycle

calibration update is reproducible.

### INV-577-261 — Learning and calibration lifecycle

skill evidence is routed to AL-576.

### INV-577-262 — Learning and calibration lifecycle

learning proposal does not self-activate.

### INV-577-263 — Learning and calibration lifecycle

old calibration remains queryable.

### INV-577-264 — Learning and calibration lifecycle

regression suite includes prior domains.

### INV-577-265 — Learning and calibration lifecycle

rare high-impact failures are included.

### INV-577-266 — Learning and calibration lifecycle

subgroup performance is inspected when relevant.

### INV-577-267 — Learning and calibration lifecycle

evidence coverage gaps remain visible.

### INV-577-268 — Learning and calibration lifecycle

confidence reduction is not hidden.

### INV-577-269 — Learning and calibration lifecycle

capability expansion requires new evidence.

### INV-577-270 — Learning and calibration lifecycle

capability contraction is traceable.

### INV-577-271 — Learning and calibration lifecycle

uncertainty improvement is measured.

### INV-577-272 — Learning and calibration lifecycle

abstention is assessed for utility.

### INV-577-273 — Learning and calibration lifecycle

human feedback is not treated as ground truth automatically.

### INV-577-274 — Learning and calibration lifecycle

external evaluation disagreement is preserved.

### INV-577-275 — Learning and calibration lifecycle

learning closure records open risks.

### INV-577-276 — Disclosure and lifecycle

material limitation is disclosed.

### INV-577-277 — Disclosure and lifecycle

unknown answer is not fabricated.

### INV-577-278 — Disclosure and lifecycle

partial completion is disclosed.

### INV-577-279 — Disclosure and lifecycle

tool failure is disclosed when material.

### INV-577-280 — Disclosure and lifecycle

unverified result is labeled unverified.

### INV-577-281 — Disclosure and lifecycle

source conflict is disclosed.

### INV-577-282 — Disclosure and lifecycle

stale knowledge is disclosed.

### INV-577-283 — Disclosure and lifecycle

scope limitation is disclosed.

### INV-577-284 — Disclosure and lifecycle

confidence wording matches calibration.

### INV-577-285 — Disclosure and lifecycle

claim language does not exceed evidence.

### INV-577-286 — Disclosure and lifecycle

self-assessment snapshot is timestamped.

### INV-577-287 — Disclosure and lifecycle

open issue has owner.

### INV-577-288 — Disclosure and lifecycle

review trigger is explicit.

### INV-577-289 — Disclosure and lifecycle

review deadline is explicit when applicable.

### INV-577-290 — Disclosure and lifecycle

lifecycle status is explicit.

### INV-577-291 — Disclosure and lifecycle

closure requires evidence snapshot.

### INV-577-292 — Disclosure and lifecycle

closure preserves unresolved questions.

### INV-577-293 — Disclosure and lifecycle

closure records owner disposition.

### INV-577-294 — Disclosure and lifecycle

closure records proposed revisions.

### INV-577-295 — Disclosure and lifecycle

closure does not activate proposal.

### INV-577-296 — Disclosure and lifecycle

self-model report is reproducible.

### INV-577-297 — Disclosure and lifecycle

read-only view cannot mutate state.

### INV-577-298 — Disclosure and lifecycle

audit count is exact.

### INV-577-299 — Disclosure and lifecycle

historical claim can be reconstructed.

### INV-577-300 — Disclosure and lifecycle

self-model remains corrigible.

## 2. Read-only views

### V577-01 — SELF_MODEL_SNAPSHOT

Versioned system self-model with identity, component inventory, evidence timestamp and lifecycle state. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-02 — CAPABILITY_EVIDENCE_REGISTER

Task-scoped capability claims and linked demonstrations, evaluations, failures and operating conditions. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-03 — KNOWLEDGE_BOUNDARY_MAP

Known, partial, unknown, disputed, stale and inaccessible domains with temporal and contextual limits. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-04 — SKILL_COMPETENCE_PROFILE

Validated skill versions, mastery scope, performance, recency, reliability and unresolved weaknesses. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-05 — CONFIDENCE_CALIBRATION_LEDGER

Prospective confidence estimates aligned with verified outcomes, calibration and resolution measures. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-06 — UNCERTAINTY_DECOMPOSITION

Typed uncertainty sources, estimates, dependencies, assumptions and propagation paths. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-07 — INTROSPECTION_SIGNAL_RELIABILITY

Monitoring cues, predictive validity, false alarms, missed errors and context-specific reliability. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-08 — COGNITIVE_PROCESS_MONITOR

Active processes, progress predicates, loops, contradictions, resource state and anomalies. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-09 — ERROR_PREDICTION_AND_ALERTS

Task-scoped risk predictions, alert thresholds, observed outcomes and disposition. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-10 — CAPABILITY_GAP_REGISTER

Missing skills, tools, evidence, permissions, modalities and unsupported operating contexts. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-11 — KNOWLEDGE_FRESHNESS_AND_DRIFT

Source age, validity windows, domain shifts, invalidations and review triggers. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-12 — METACOGNITIVE_STRATEGY_TRACE

Verification, retrieval, clarification, decomposition, tool use, abstention and strategy outcomes. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-13 — SELF_MODEL_CHANGE_PROPOSALS

Evidence-linked proposed changes, impact, counterevidence, owner decisions and rollback. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-14 — SELF_MODEL_GOVERNANCE_AUDIT

Approvals, access, privacy, rights, reviewer identity, version history and audit receipts. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

### V577-15 — SELF_MODEL_REGRESSION_REPORT

Calibration, capability, abstention, error detection and strategy performance across versions. The view exposes claim scope, source lineage, context, estimator/version, uncertainty, access labels, review state and lifecycle. It cannot mutate canonical state.

## 3. Cross-view integrity

- Every capability claim resolves to evidence and an evaluation scope.
- Every confidence estimate resolves to its estimator, cues and outcome-validation path.
- Every uncertainty value identifies its uncertainty class and assumptions.
- Every monitoring cue has measured reliability or an explicit UNASSESSED status.
- Every canonical self-model revision resolves to owner approval and a version receipt.
- Every read-only report preserves unknowns, limitations and contradictory evidence.
