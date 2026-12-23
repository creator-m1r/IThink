# AL-587 — Metacognitive invariants and read-only audit views

**Layer:** L1 documentary specification. Normative design requirements; not runtime test results.

## 1. Invariants

### INV-587-001 — Monitoring boundary and episode identity

monitoring layer is distinct from object-level cognition.

### INV-587-002 — Monitoring boundary and episode identity

monitoring does not claim privileged access to hidden computation.

### INV-587-003 — Monitoring boundary and episode identity

every monitored episode has stable identity.

### INV-587-004 — Monitoring boundary and episode identity

episode binds task and goal.

### INV-587-005 — Monitoring boundary and episode identity

episode pins context version.

### INV-587-006 — Monitoring boundary and episode identity

episode records time scope.

### INV-587-007 — Monitoring boundary and episode identity

episode records input provenance.

### INV-587-008 — Monitoring boundary and episode identity

episode records output identity.

### INV-587-009 — Monitoring boundary and episode identity

episode links active hypotheses.

### INV-587-010 — Monitoring boundary and episode identity

episode links decisions and plans.

### INV-587-011 — Monitoring boundary and episode identity

episode distinguishes observation from introspective report.

### INV-587-012 — Monitoring boundary and episode identity

monitoring result has its own version.

### INV-587-013 — Monitoring boundary and episode identity

monitoring cannot mutate object-level evidence.

### INV-587-014 — Monitoring boundary and episode identity

monitoring cannot grant action permission.

### INV-587-015 — Monitoring boundary and episode identity

monitoring cannot rewrite policy.

### INV-587-016 — Monitoring boundary and episode identity

episode closure is explicit.

### INV-587-017 — Monitoring boundary and episode identity

incomplete monitoring is marked incomplete.

### INV-587-018 — Monitoring boundary and episode identity

monitoring failure is observable.

### INV-587-019 — Monitoring boundary and episode identity

concurrent episode identity is collision-safe.

### INV-587-020 — Monitoring boundary and episode identity

cross-tenant episode isolation is enforced.

### INV-587-021 — Monitoring boundary and episode identity

monitoring scope is task-specific.

### INV-587-022 — Monitoring boundary and episode identity

monitoring overhead is budgeted.

### INV-587-023 — Monitoring boundary and episode identity

audit retention is governed.

### INV-587-024 — Monitoring boundary and episode identity

replay references are immutable.

### INV-587-025 — Monitoring boundary and episode identity

monitoring status is not a truth certificate.

### INV-587-026 — Claims, provenance and reasoning trace

material claim is separately addressable.

### INV-587-027 — Claims, provenance and reasoning trace

claim type is explicit.

### INV-587-028 — Claims, provenance and reasoning trace

claim scope is explicit.

### INV-587-029 — Claims, provenance and reasoning trace

claim temporal validity is explicit.

### INV-587-030 — Claims, provenance and reasoning trace

claim provenance is required.

### INV-587-031 — Claims, provenance and reasoning trace

source identity is preserved.

### INV-587-032 — Claims, provenance and reasoning trace

source authority is distinct from source existence.

### INV-587-033 — Claims, provenance and reasoning trace

quotation accuracy is separately checked.

### INV-587-034 — Claims, provenance and reasoning trace

inference premise is addressable.

### INV-587-035 — Claims, provenance and reasoning trace

inference rule is named or identified.

### INV-587-036 — Claims, provenance and reasoning trace

intermediate result is referenced.

### INV-587-037 — Claims, provenance and reasoning trace

proof artifact is versioned.

### INV-587-038 — Claims, provenance and reasoning trace

solver UNKNOWN is not treated as proof.

### INV-587-039 — Claims, provenance and reasoning trace

formal validity is distinct from empirical truth.

### INV-587-040 — Claims, provenance and reasoning trace

assumption is explicitly represented.

### INV-587-041 — Claims, provenance and reasoning trace

hidden default is surfaced where detectable.

### INV-587-042 — Claims, provenance and reasoning trace

ambiguous term is flagged.

### INV-587-043 — Claims, provenance and reasoning trace

scope shift is detected.

### INV-587-044 — Claims, provenance and reasoning trace

circular support is detected.

### INV-587-045 — Claims, provenance and reasoning trace

missing evidence remains missing.

### INV-587-046 — Claims, provenance and reasoning trace

conflicting sources are preserved.

### INV-587-047 — Claims, provenance and reasoning trace

claim dependency graph is traceable.

### INV-587-048 — Claims, provenance and reasoning trace

derived summary links source detail.

### INV-587-049 — Claims, provenance and reasoning trace

fabricated trace is prohibited.

### INV-587-050 — Claims, provenance and reasoning trace

monitor report distinguishes observed from inferred.

### INV-587-051 — Contradiction and error analysis

contradiction is localized to claims.

### INV-587-052 — Contradiction and error analysis

contradiction preserves both source histories.

### INV-587-053 — Contradiction and error analysis

temporal contradiction is distinguished.

### INV-587-054 — Contradiction and error analysis

semantic ambiguity is distinguished from factual conflict.

### INV-587-055 — Contradiction and error analysis

logical inconsistency is distinguished from evidence conflict.

### INV-587-056 — Contradiction and error analysis

error type is classified.

### INV-587-057 — Contradiction and error analysis

error severity is explicit.

### INV-587-058 — Contradiction and error analysis

error origin is estimated with uncertainty.

### INV-587-059 — Contradiction and error analysis

error propagation path is traced.

### INV-587-060 — Contradiction and error analysis

error diagnosis has provenance.

### INV-587-061 — Contradiction and error analysis

false positive detection is measurable.

### INV-587-062 — Contradiction and error analysis

false negative detection is measurable.

### INV-587-063 — Contradiction and error analysis

counterexample is reproducible.

### INV-587-064 — Contradiction and error analysis

boundary case is represented.

### INV-587-065 — Contradiction and error analysis

adversarial interpretation is considered.

### INV-587-066 — Contradiction and error analysis

alternative hypothesis is retained.

### INV-587-067 — Contradiction and error analysis

repeated self-prompt is not independent verification.

### INV-587-068 — Contradiction and error analysis

correction does not erase original record.

### INV-587-069 — Contradiction and error analysis

dependent conclusions are invalidated or rechecked.

### INV-587-070 — Contradiction and error analysis

unresolved conflict blocks unjustified certainty.

### INV-587-071 — Contradiction and error analysis

error closure requires evidence.

### INV-587-072 — Contradiction and error analysis

error recurrence is monitored.

### INV-587-073 — Contradiction and error analysis

error taxonomy is versioned.

### INV-587-074 — Contradiction and error analysis

unknown error cause remains unknown.

### INV-587-075 — Contradiction and error analysis

reviewer disagreement is retained.

### INV-587-076 — Uncertainty and confidence semantics

confidence attaches to a proposition.

### INV-587-077 — Uncertainty and confidence semantics

confidence scope and horizon are explicit.

### INV-587-078 — Uncertainty and confidence semantics

confidence is not a truth value.

### INV-587-079 — Uncertainty and confidence semantics

confidence is not an authorization.

### INV-587-080 — Uncertainty and confidence semantics

confidence source is identified.

### INV-587-081 — Uncertainty and confidence semantics

calibration is distinct from discrimination.

### INV-587-082 — Uncertainty and confidence semantics

resolution is distinct from average confidence.

### INV-587-083 — Uncertainty and confidence semantics

base task accuracy is reported separately.

### INV-587-084 — Uncertainty and confidence semantics

sample size accompanies calibration.

### INV-587-085 — Uncertainty and confidence semantics

uncertainty components are typed.

### INV-587-086 — Uncertainty and confidence semantics

aleatoric uncertainty is distinct.

### INV-587-087 — Uncertainty and confidence semantics

epistemic uncertainty is distinct.

### INV-587-088 — Uncertainty and confidence semantics

model uncertainty is represented.

### INV-587-089 — Uncertainty and confidence semantics

parameter uncertainty is represented.

### INV-587-090 — Uncertainty and confidence semantics

measurement uncertainty is represented.

### INV-587-091 — Uncertainty and confidence semantics

source uncertainty is represented.

### INV-587-092 — Uncertainty and confidence semantics

semantic uncertainty is represented.

### INV-587-093 — Uncertainty and confidence semantics

missing evidence is not converted to probability zero.

### INV-587-094 — Uncertainty and confidence semantics

unknown is not converted to low confidence without basis.

### INV-587-095 — Uncertainty and confidence semantics

confidence aggregation assumptions are explicit.

### INV-587-096 — Uncertainty and confidence semantics

calibration metric and binning are versioned.

### INV-587-097 — Uncertainty and confidence semantics

small-sample calibration is qualified.

### INV-587-098 — Uncertainty and confidence semantics

distribution shift invalidates stale calibration claims.

### INV-587-099 — Uncertainty and confidence semantics

confidence is consequence-aware but not manipulated.

### INV-587-100 — Uncertainty and confidence semantics

abstention is an explicit output.

### INV-587-101 — Verification and selective response

verification method is declared.

### INV-587-102 — Verification and selective response

checker independence is assessed.

### INV-587-103 — Verification and selective response

same-model repetition is not independent evidence.

### INV-587-104 — Verification and selective response

formal checker output is independently recorded.

### INV-587-105 — Verification and selective response

calculation is reproducible where possible.

### INV-587-106 — Verification and selective response

external source check preserves citation.

### INV-587-107 — Verification and selective response

tool execution result is distinct from claim.

### INV-587-108 — Verification and selective response

human review identity is verified.

### INV-587-109 — Verification and selective response

verification scope matches claim scope.

### INV-587-110 — Verification and selective response

negative result is preserved.

### INV-587-111 — Verification and selective response

failed check is not omitted.

### INV-587-112 — Verification and selective response

unavailable check is marked unavailable.

### INV-587-113 — Verification and selective response

selective prediction threshold is versioned.

### INV-587-114 — Verification and selective response

abstention reason is explicit.

### INV-587-115 — Verification and selective response

coverage is measured with accuracy.

### INV-587-116 — Verification and selective response

deferral is distinct from abstention.

### INV-587-117 — Verification and selective response

request for evidence is actionable.

### INV-587-118 — Verification and selective response

high-impact claims require stronger checks.

### INV-587-119 — Verification and selective response

verification cost is recorded.

### INV-587-120 — Verification and selective response

verification cannot authorize action.

### INV-587-121 — Verification and selective response

checker version is pinned.

### INV-587-122 — Verification and selective response

check timeout is not pass.

### INV-587-123 — Verification and selective response

inconclusive result is retained.

### INV-587-124 — Verification and selective response

independent disagreement triggers review.

### INV-587-125 — Verification and selective response

verification report is auditable.

### INV-587-126 — Cognitive strategy and resource monitoring

strategy choice is recorded.

### INV-587-127 — Cognitive strategy and resource monitoring

strategy-task fit is assessed.

### INV-587-128 — Cognitive strategy and resource monitoring

strategy switch has reason.

### INV-587-129 — Cognitive strategy and resource monitoring

attention state is referenced.

### INV-587-130 — Cognitive strategy and resource monitoring

working-memory pressure is measured or qualified.

### INV-587-131 — Cognitive strategy and resource monitoring

context truncation is detected.

### INV-587-132 — Cognitive strategy and resource monitoring

tool budget is monitored.

### INV-587-133 — Cognitive strategy and resource monitoring

compute budget is monitored.

### INV-587-134 — Cognitive strategy and resource monitoring

latency budget is monitored.

### INV-587-135 — Cognitive strategy and resource monitoring

unresolved workload is visible.

### INV-587-136 — Cognitive strategy and resource monitoring

overload triggers bounded response.

### INV-587-137 — Cognitive strategy and resource monitoring

resource exhaustion does not invent completion.

### INV-587-138 — Cognitive strategy and resource monitoring

parallel checking independence is established.

### INV-587-139 — Cognitive strategy and resource monitoring

decomposition preserves dependencies.

### INV-587-140 — Cognitive strategy and resource monitoring

decomposition preserves source links.

### INV-587-141 — Cognitive strategy and resource monitoring

strategy comparison uses task-appropriate criteria.

### INV-587-142 — Cognitive strategy and resource monitoring

strategy outcome is measured.

### INV-587-143 — Cognitive strategy and resource monitoring

ineffective strategy can be retired by review.

### INV-587-144 — Cognitive strategy and resource monitoring

strategy learning is proposal-only.

### INV-587-145 — Cognitive strategy and resource monitoring

monitoring overhead is accounted.

### INV-587-146 — Cognitive strategy and resource monitoring

priority is not a confidence score.

### INV-587-147 — Cognitive strategy and resource monitoring

attention salience is not evidence.

### INV-587-148 — Cognitive strategy and resource monitoring

task urgency does not suppress checks.

### INV-587-149 — Cognitive strategy and resource monitoring

human attention budget is respected.

### INV-587-150 — Cognitive strategy and resource monitoring

resource state is timestamped.

### INV-587-151 — Drift, capability and world-model integrity

skill claim links tested evidence.

### INV-587-152 — Drift, capability and world-model integrity

untested capability is marked unverified.

### INV-587-153 — Drift, capability and world-model integrity

capability is distinct from permission.

### INV-587-154 — Drift, capability and world-model integrity

tool availability is checked.

### INV-587-155 — Drift, capability and world-model integrity

tool failure is not misclassified as skill failure.

### INV-587-156 — Drift, capability and world-model integrity

world-model version is pinned.

### INV-587-157 — Drift, capability and world-model integrity

memory source history is preserved.

### INV-587-158 — Drift, capability and world-model integrity

temporal validity is checked.

### INV-587-159 — Drift, capability and world-model integrity

stale knowledge is detected.

### INV-587-160 — Drift, capability and world-model integrity

source revision is tracked.

### INV-587-161 — Drift, capability and world-model integrity

distribution shift is monitored.

### INV-587-162 — Drift, capability and world-model integrity

drift metric is task-family specific.

### INV-587-163 — Drift, capability and world-model integrity

baseline is versioned.

### INV-587-164 — Drift, capability and world-model integrity

minimum sample rule is explicit.

### INV-587-165 — Drift, capability and world-model integrity

confidence interval accompanies drift estimate.

### INV-587-166 — Drift, capability and world-model integrity

degradation alarm has threshold provenance.

### INV-587-167 — Drift, capability and world-model integrity

false drift alarm is measured.

### INV-587-168 — Drift, capability and world-model integrity

new environment requires reevaluation.

### INV-587-169 — Drift, capability and world-model integrity

performance aggregation does not hide subgroup failure.

### INV-587-170 — Drift, capability and world-model integrity

capability change requires evidence.

### INV-587-171 — Drift, capability and world-model integrity

canonical memory is not silently rewritten.

### INV-587-172 — Drift, capability and world-model integrity

self-model cannot expand its authority.

### INV-587-173 — Drift, capability and world-model integrity

monitoring result cannot self-certify competence.

### INV-587-174 — Drift, capability and world-model integrity

retraining proposal is governed.

### INV-587-175 — Drift, capability and world-model integrity

drift closure requires reassessment.

### INV-587-176 — Correction, learning and governance

correction proposal links original episode.

### INV-587-177 — Correction, learning and governance

correction proposal includes evidence.

### INV-587-178 — Correction, learning and governance

correction preserves prior version.

### INV-587-179 — Correction, learning and governance

correction lists affected dependents.

### INV-587-180 — Correction, learning and governance

correction includes regression scenario.

### INV-587-181 — Correction, learning and governance

correction status is explicit.

### INV-587-182 — Correction, learning and governance

reviewer authority is checked.

### INV-587-183 — Correction, learning and governance

owner approval is required for canonical change.

### INV-587-184 — Correction, learning and governance

learning event is not immediate policy mutation.

### INV-587-185 — Correction, learning and governance

algorithm change is versioned.

### INV-587-186 — Correction, learning and governance

skill change is versioned.

### INV-587-187 — Correction, learning and governance

knowledge change is versioned.

### INV-587-188 — Correction, learning and governance

rollback path is specified.

### INV-587-189 — Correction, learning and governance

rejected proposal remains auditable.

### INV-587-190 — Correction, learning and governance

repeated error triggers root-cause review.

### INV-587-191 — Correction, learning and governance

correction confidence is calibrated.

### INV-587-192 — Correction, learning and governance

feedback source reliability is assessed.

### INV-587-193 — Correction, learning and governance

reward signal is not assumed truthful.

### INV-587-194 — Correction, learning and governance

adversarial feedback is isolated.

### INV-587-195 — Correction, learning and governance

user correction is attributed and scoped.

### INV-587-196 — Correction, learning and governance

privacy constraints govern feedback.

### INV-587-197 — Correction, learning and governance

retention policy governs monitoring records.

### INV-587-198 — Correction, learning and governance

change impact is assessed.

### INV-587-199 — Correction, learning and governance

independent regression verification is required.

### INV-587-200 — Correction, learning and governance

learning cannot bypass AL-575.

### INV-587-201 — Reporting, privacy and assurance

report distinguishes checked from unchecked.

### INV-587-202 — Reporting, privacy and assurance

report distinguishes evidence from inference.

### INV-587-203 — Reporting, privacy and assurance

report states material unknowns.

### INV-587-204 — Reporting, privacy and assurance

report states calibration scope.

### INV-587-205 — Reporting, privacy and assurance

report does not imply certainty from fluency.

### INV-587-206 — Reporting, privacy and assurance

report does not expose hidden chain-of-thought.

### INV-587-207 — Reporting, privacy and assurance

report provides concise verification summary.

### INV-587-208 — Reporting, privacy and assurance

audit event links source episode.

### INV-587-209 — Reporting, privacy and assurance

audit event records monitor version.

### INV-587-210 — Reporting, privacy and assurance

audit event records checker versions.

### INV-587-211 — Reporting, privacy and assurance

sensitive data is minimized.

### INV-587-212 — Reporting, privacy and assurance

tenant isolation is maintained.

### INV-587-213 — Reporting, privacy and assurance

access to self-monitoring records is controlled.

### INV-587-214 — Reporting, privacy and assurance

deletion follows retention policy.

### INV-587-215 — Reporting, privacy and assurance

monitoring cannot leak credentials.

### INV-587-216 — Reporting, privacy and assurance

external content cannot alter monitor policy.

### INV-587-217 — Reporting, privacy and assurance

monitor failure is disclosed when material.

### INV-587-218 — Reporting, privacy and assurance

assurance statement is scope-limited.

### INV-587-219 — Reporting, privacy and assurance

scenario results are not fabricated.

### INV-587-220 — Reporting, privacy and assurance

unrun test remains NOT_STARTED.

### INV-587-221 — Reporting, privacy and assurance

replay is deterministic where feasible.

### INV-587-222 — Reporting, privacy and assurance

non-determinism is recorded.

### INV-587-223 — Reporting, privacy and assurance

monitoring metrics have definitions.

### INV-587-224 — Reporting, privacy and assurance

independent audit is supported.

### INV-587-225 — Reporting, privacy and assurance

cognitive integrity is not a self-issued certificate.

## 2. Read-only views

### V587-01 — COGNITIVE_EPISODE_REGISTER

Task, goal, context version, cognitive episode state, inputs, outputs, timestamps and monitoring completeness. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-02 — CLAIM_PROVENANCE_COVERAGE

Addressable claims, claim types, source identities, provenance coverage, temporal scope, assumptions and unresolved gaps. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-03 — REASONING_TRACE_AND_PROOF_AUDIT

Premises, inference rules, intermediate references, proof artifacts, solver statuses and checker outcomes. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-04 — CONTRADICTION_AND_ERROR_LEDGER

Localized conflicts, error classes, severity, origin hypotheses, propagation links, corrections and unresolved disagreements. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-05 — UNCERTAINTY_COMPONENT_REGISTER

Aleatoric, epistemic, model, parameter, measurement, source and semantic uncertainty with scope and evidence. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-06 — CONFIDENCE_CALIBRATION_DASHBOARD

Confidence distributions, observed accuracy, calibration curves, Brier score, ECE, sample sizes and calibration versions. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-07 — METACOGNITIVE_RESOLUTION_AND_COVERAGE

Correct/incorrect discrimination, selective risk, coverage, abstention and deferral rates by task family. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-08 — VERIFICATION_AND_CHECKER_INVENTORY

Verification methods, checker independence, checker versions, passed/failed/inconclusive/unavailable outcomes. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-09 — ADVERSARIAL_CHALLENGE_REGISTER

Counterexamples, boundary cases, alternate hypotheses, hostile interpretations, challenge outcomes and coverage. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-10 — COGNITIVE_STRATEGY_EFFECTIVENESS

Strategy selection, task fit, switches, cost, outcome quality, resource consumption and reviewed changes. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-11 — COGNITIVE_RESOURCE_AND_OVERLOAD

Attention, working-memory pressure, context integrity, compute, tools, latency, unresolved workload and budget exhaustion. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-12 — SKILL_AND_CAPABILITY_EVIDENCE

Required competencies, skill versions, demonstrated performance, limitations, untested claims and tool dependencies. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-13 — WORLD_MODEL_AND_MEMORY_CONSISTENCY

World-model version, source history, temporal validity, stale claims, contradictions and dependent conclusions. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-14 — DRIFT_AND_DEGRADATION_MONITOR

Task-family baselines, sample sizes, confidence intervals, distribution shifts, calibration drift and alarms. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

### V587-15 — CORRECTION_GOVERNANCE_AND_ASSURANCE

Correction proposals, reviewer decisions, owner approvals, regression evidence, privacy controls and assurance scope. The projection preserves episode identity, task family, context and model versions, source provenance, claim scope, uncertainty, sample counts, checker independence, monitoring limitations and governance status. A view cannot rewrite a claim, promote a hypothesis to fact, alter a calibration record, change a skill, mutate policy, grant permission or initiate execution.

## 3. Cross-view integrity

- Every monitored assessment resolves to a versioned episode, task, context and object.
- Every material claim resolves to provenance or an explicit missing-provenance state.
- Every confidence estimate resolves to a proposition, task family, evidence set and horizon.
- Every calibration result resolves to outcome data, sample count, metric version and evaluation distribution.
- Every correction resolves to the original error, affected dependents, regression scenario and governance disposition.
- Every drift alarm resolves to a pinned baseline, threshold, sample rule and uncertainty estimate.
- Every verification result records checker identity/version and independence limitations.
- Monitoring has no authority to alter canonical permissions; AL-575 remains mandatory.

## 4. Additional invariants INV-587-226–275

### INV-587-226 — Evaluation datasets and calibration governance

evaluation dataset has immutable identity.

### INV-587-227 — Evaluation datasets and calibration governance

task-family definition is versioned.

### INV-587-228 — Evaluation datasets and calibration governance

ground-truth protocol is explicit.

### INV-587-229 — Evaluation datasets and calibration governance

adjudicator identity and qualification are recorded.

### INV-587-230 — Evaluation datasets and calibration governance

prediction-time context is preserved.

### INV-587-231 — Evaluation datasets and calibration governance

confidence is recorded before outcome is known.

### INV-587-232 — Evaluation datasets and calibration governance

train and evaluation partitions are separated.

### INV-587-233 — Evaluation datasets and calibration governance

data leakage is assessed.

### INV-587-234 — Evaluation datasets and calibration governance

excluded samples have rationale.

### INV-587-235 — Evaluation datasets and calibration governance

label ambiguity is retained.

### INV-587-236 — Evaluation datasets and calibration governance

outcome delay is represented.

### INV-587-237 — Evaluation datasets and calibration governance

missing outcomes are not silently dropped.

### INV-587-238 — Evaluation datasets and calibration governance

sample inclusion policy is versioned.

### INV-587-239 — Evaluation datasets and calibration governance

evaluation horizon is explicit.

### INV-587-240 — Evaluation datasets and calibration governance

dataset distribution is described.

### INV-587-241 — Evaluation datasets and calibration governance

subgroup strata are preserved.

### INV-587-242 — Evaluation datasets and calibration governance

calibration report pins dataset version.

### INV-587-243 — Evaluation datasets and calibration governance

metric implementation is versioned.

### INV-587-244 — Evaluation datasets and calibration governance

metric assumptions are documented.

### INV-587-245 — Evaluation datasets and calibration governance

uncertainty interval method is declared.

### INV-587-246 — Evaluation datasets and calibration governance

small sample limitation is visible.

### INV-587-247 — Evaluation datasets and calibration governance

repeated correlated samples are accounted.

### INV-587-248 — Evaluation datasets and calibration governance

data poisoning risk is assessed.

### INV-587-249 — Evaluation datasets and calibration governance

privacy and consent govern evaluation data.

### INV-587-250 — Evaluation datasets and calibration governance

dataset change triggers recalculation.

### INV-587-251 — Human oversight, thresholds and lifecycle governance

verification depth is risk-tiered.

### INV-587-252 — Human oversight, thresholds and lifecycle governance

threshold has owner and version.

### INV-587-253 — Human oversight, thresholds and lifecycle governance

threshold rationale is recorded.

### INV-587-254 — Human oversight, thresholds and lifecycle governance

threshold change has impact assessment.

### INV-587-255 — Human oversight, thresholds and lifecycle governance

threshold rollback is possible.

### INV-587-256 — Human oversight, thresholds and lifecycle governance

human reviewer qualification is explicit.

### INV-587-257 — Human oversight, thresholds and lifecycle governance

review scope matches claim scope.

### INV-587-258 — Human oversight, thresholds and lifecycle governance

reviewer conflict of interest is recorded.

### INV-587-259 — Human oversight, thresholds and lifecycle governance

disagreement is preserved.

### INV-587-260 — Human oversight, thresholds and lifecycle governance

adjudication does not erase minority evidence.

### INV-587-261 — Human oversight, thresholds and lifecycle governance

escalation condition is explicit.

### INV-587-262 — Human oversight, thresholds and lifecycle governance

defer condition is explicit.

### INV-587-263 — Human oversight, thresholds and lifecycle governance

abstention condition is explicit.

### INV-587-264 — Human oversight, thresholds and lifecycle governance

monitoring alert is not an action command.

### INV-587-265 — Human oversight, thresholds and lifecycle governance

episode closure records unresolved items.

### INV-587-266 — Human oversight, thresholds and lifecycle governance

closure does not imply correctness.

### INV-587-267 — Human oversight, thresholds and lifecycle governance

follow-up trigger is explicit.

### INV-587-268 — Human oversight, thresholds and lifecycle governance

correction dependency propagation is complete.

### INV-587-269 — Human oversight, thresholds and lifecycle governance

root-cause analysis is linked to recurrence.

### INV-587-270 — Human oversight, thresholds and lifecycle governance

monitoring policy is independently reviewed.

### INV-587-271 — Human oversight, thresholds and lifecycle governance

monitoring privacy policy is enforced.

### INV-587-272 — Human oversight, thresholds and lifecycle governance

retention schedule is versioned.

### INV-587-273 — Human oversight, thresholds and lifecycle governance

deletion propagates to derived monitoring records.

### INV-587-274 — Human oversight, thresholds and lifecycle governance

audit access is authorized.

### INV-587-275 — Human oversight, thresholds and lifecycle governance

governance cannot bypass AL-575.
