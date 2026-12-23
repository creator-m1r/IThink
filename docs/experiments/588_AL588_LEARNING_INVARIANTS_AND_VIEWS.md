# AL-588 — Learning invariants and read-only audit views

**Layer:** L1 documentary specification. Normative design requirements, not runtime test results.

## 1. Invariants

### INV-588-001 — Experience capture and admissibility

learning case has stable identity.

### INV-588-002 — Experience capture and admissibility

learning case declares task family.

### INV-588-003 — Experience capture and admissibility

learning case pins baseline version.

### INV-588-004 — Experience capture and admissibility

learning case pins evaluation horizon.

### INV-588-005 — Experience capture and admissibility

experience source type is explicit.

### INV-588-006 — Experience capture and admissibility

observation is distinct from report.

### INV-588-007 — Experience capture and admissibility

simulation is distinct from real-world observation.

### INV-588-008 — Experience capture and admissibility

synthetic data is labeled.

### INV-588-009 — Experience capture and admissibility

tool output preserves tool identity.

### INV-588-010 — Experience capture and admissibility

experience preserves event time.

### INV-588-011 — Experience capture and admissibility

experience preserves context version.

### INV-588-012 — Experience capture and admissibility

experience preserves original inputs.

### INV-588-013 — Experience capture and admissibility

experience preserves original outputs.

### INV-588-014 — Experience capture and admissibility

experience preserves feedback provenance.

### INV-588-015 — Experience capture and admissibility

outcome status is explicit.

### INV-588-016 — Experience capture and admissibility

delayed outcome is represented.

### INV-588-017 — Experience capture and admissibility

disputed outcome is preserved.

### INV-588-018 — Experience capture and admissibility

missing outcome remains missing.

### INV-588-019 — Experience capture and admissibility

admissibility decision is recorded.

### INV-588-020 — Experience capture and admissibility

retention permission is checked.

### INV-588-021 — Experience capture and admissibility

licensing is checked before reuse.

### INV-588-022 — Experience capture and admissibility

duplicate experience is detected.

### INV-588-023 — Experience capture and admissibility

source contamination is assessed.

### INV-588-024 — Knowledge extraction and epistemic typing

candidate has stable identity.

### INV-588-025 — Knowledge extraction and epistemic typing

candidate type is explicit.

### INV-588-026 — Knowledge extraction and epistemic typing

candidate epistemic status is explicit.

### INV-588-027 — Knowledge extraction and epistemic typing

candidate links source spans.

### INV-588-028 — Knowledge extraction and epistemic typing

candidate links source version.

### INV-588-029 — Knowledge extraction and epistemic typing

candidate preserves original wording.

### INV-588-030 — Knowledge extraction and epistemic typing

normalization preserves original form.

### INV-588-031 — Knowledge extraction and epistemic typing

entity resolution retains ambiguity.

### INV-588-032 — Knowledge extraction and epistemic typing

units are explicit.

### INV-588-033 — Knowledge extraction and epistemic typing

context-dependent meaning is scoped.

### INV-588-034 — Knowledge extraction and epistemic typing

fact is distinct from hypothesis.

### INV-588-035 — Knowledge extraction and epistemic typing

rule candidate is distinct from verified rule.

### INV-588-036 — Knowledge extraction and epistemic typing

procedure candidate is distinct from deployed procedure.

### INV-588-037 — Knowledge extraction and epistemic typing

skill candidate is distinct from demonstrated skill.

### INV-588-038 — Knowledge extraction and epistemic typing

causal claim is distinct from correlation.

### INV-588-039 — Knowledge extraction and epistemic typing

inference path is traceable.

### INV-588-040 — Knowledge extraction and epistemic typing

candidate dependencies are explicit.

### INV-588-041 — Knowledge extraction and epistemic typing

contradicting evidence is linked.

### INV-588-042 — Knowledge extraction and epistemic typing

supporting evidence is linked.

### INV-588-043 — Knowledge extraction and epistemic typing

negative evidence is retained.

### INV-588-044 — Knowledge extraction and epistemic typing

candidate novelty is assessed.

### INV-588-045 — Knowledge extraction and epistemic typing

rephrasing is not counted as new evidence.

### INV-588-046 — Knowledge extraction and epistemic typing

summary links full source detail.

### INV-588-047 — Provenance, evidence and contradiction control

provenance graph is versioned.

### INV-588-048 — Provenance, evidence and contradiction control

source identity is immutable.

### INV-588-049 — Provenance, evidence and contradiction control

source authority is separately assessed.

### INV-588-050 — Provenance, evidence and contradiction control

source independence is assessed.

### INV-588-051 — Provenance, evidence and contradiction control

correlated evidence is not double-counted.

### INV-588-052 — Provenance, evidence and contradiction control

evidence polarity is explicit.

### INV-588-053 — Provenance, evidence and contradiction control

evidence quality is explicit.

### INV-588-054 — Provenance, evidence and contradiction control

evidence temporal scope is explicit.

### INV-588-055 — Provenance, evidence and contradiction control

evidence context is explicit.

### INV-588-056 — Provenance, evidence and contradiction control

contradiction preserves both sides.

### INV-588-057 — Provenance, evidence and contradiction control

contradiction is localized.

### INV-588-058 — Provenance, evidence and contradiction control

temporal conflict is distinguished.

### INV-588-059 — Provenance, evidence and contradiction control

semantic conflict is distinguished.

### INV-588-060 — Provenance, evidence and contradiction control

logical conflict is distinguished.

### INV-588-061 — Provenance, evidence and contradiction control

source conflict is distinguished.

### INV-588-062 — Provenance, evidence and contradiction control

source supersession is recorded.

### INV-588-063 — Provenance, evidence and contradiction control

derived claim links parent evidence.

### INV-588-064 — Provenance, evidence and contradiction control

dependency invalidation is propagated.

### INV-588-065 — Provenance, evidence and contradiction control

missing provenance blocks promotion.

### INV-588-066 — Provenance, evidence and contradiction control

fabricated provenance is rejected.

### INV-588-067 — Provenance, evidence and contradiction control

source laundering is detected.

### INV-588-068 — Provenance, evidence and contradiction control

citation span resolves to exact source version.

### INV-588-069 — Provenance, evidence and contradiction control

evidence aggregation method is declared.

### INV-588-070 — Algorithms, rules and causal model induction

procedure preconditions are explicit.

### INV-588-071 — Algorithms, rules and causal model induction

procedure postconditions are explicit.

### INV-588-072 — Algorithms, rules and causal model induction

procedure invariants are explicit.

### INV-588-073 — Algorithms, rules and causal model induction

procedure failure modes are explicit.

### INV-588-074 — Algorithms, rules and causal model induction

procedure termination conditions are explicit.

### INV-588-075 — Algorithms, rules and causal model induction

procedure side effects are declared.

### INV-588-076 — Algorithms, rules and causal model induction

algorithm candidate has version.

### INV-588-077 — Algorithms, rules and causal model induction

algorithm candidate has source lineage.

### INV-588-078 — Algorithms, rules and causal model induction

algorithm candidate has test cases.

### INV-588-079 — Algorithms, rules and causal model induction

algorithm candidate has counterexamples.

### INV-588-080 — Algorithms, rules and causal model induction

rule scope is explicit.

### INV-588-081 — Algorithms, rules and causal model induction

rule exceptions are explicit.

### INV-588-082 — Algorithms, rules and causal model induction

rule falsification conditions are explicit.

### INV-588-083 — Algorithms, rules and causal model induction

causal hypothesis states mechanism.

### INV-588-084 — Algorithms, rules and causal model induction

causal hypothesis distinguishes confounders.

### INV-588-085 — Algorithms, rules and causal model induction

causal hypothesis includes alternatives.

### INV-588-086 — Algorithms, rules and causal model induction

causal claim requires intervention or suitable evidence.

### INV-588-087 — Algorithms, rules and causal model induction

example is not sufficient proof of universal rule.

### INV-588-088 — Algorithms, rules and causal model induction

induction uncertainty is explicit.

### INV-588-089 — Algorithms, rules and causal model induction

analogy is not proof.

### INV-588-090 — Algorithms, rules and causal model induction

boundary conditions are tested.

### INV-588-091 — Algorithms, rules and causal model induction

negative examples are retained.

### INV-588-092 — Algorithms, rules and causal model induction

human-reviewable steps are available.

### INV-588-093 — Skill construction and transfer

skill has stable identity.

### INV-588-094 — Skill construction and transfer

skill version is immutable.

### INV-588-095 — Skill construction and transfer

skill declares trigger conditions.

### INV-588-096 — Skill construction and transfer

skill declares required inputs.

### INV-588-097 — Skill construction and transfer

skill declares required tools.

### INV-588-098 — Skill construction and transfer

skill declares preconditions.

### INV-588-099 — Skill construction and transfer

skill declares execution steps.

### INV-588-100 — Skill construction and transfer

skill declares output contract.

### INV-588-101 — Skill construction and transfer

skill declares verification procedure.

### INV-588-102 — Skill construction and transfer

skill declares limitations.

### INV-588-103 — Skill construction and transfer

skill distinguishes required capability from permission.

### INV-588-104 — Skill construction and transfer

skill scope is task-family specific.

### INV-588-105 — Skill construction and transfer

skill prerequisites are explicit.

### INV-588-106 — Skill construction and transfer

skill dependencies are versioned.

### INV-588-107 — Skill construction and transfer

skill transfer hypothesis is explicit.

### INV-588-108 — Skill construction and transfer

source-target correspondence is documented.

### INV-588-109 — Skill construction and transfer

domain differences are documented.

### INV-588-110 — Skill construction and transfer

target-domain test is required.

### INV-588-111 — Skill construction and transfer

negative transfer is measured.

### INV-588-112 — Skill construction and transfer

skill success is outcome-based.

### INV-588-113 — Skill construction and transfer

single success does not prove mastery.

### INV-588-114 — Skill construction and transfer

skill retrieval is logged.

### INV-588-115 — Skill construction and transfer

skill application is logged.

### INV-588-116 — Verification and experimental evaluation

candidate verification method is declared.

### INV-588-117 — Verification and experimental evaluation

checker identity is recorded.

### INV-588-118 — Verification and experimental evaluation

checker version is pinned.

### INV-588-119 — Verification and experimental evaluation

checker independence is assessed.

### INV-588-120 — Verification and experimental evaluation

same-model repetition is not independent proof.

### INV-588-121 — Verification and experimental evaluation

failed verification is preserved.

### INV-588-122 — Verification and experimental evaluation

inconclusive verification is preserved.

### INV-588-123 — Verification and experimental evaluation

timeout is not a pass.

### INV-588-124 — Verification and experimental evaluation

holdout data is separated.

### INV-588-125 — Verification and experimental evaluation

evaluation leakage is assessed.

### INV-588-126 — Verification and experimental evaluation

baseline condition is pinned.

### INV-588-127 — Verification and experimental evaluation

control condition is defined.

### INV-588-128 — Verification and experimental evaluation

task ordering is recorded.

### INV-588-129 — Verification and experimental evaluation

repeated trials are specified.

### INV-588-130 — Verification and experimental evaluation

sample adequacy is justified.

### INV-588-131 — Verification and experimental evaluation

stopping rule is explicit.

### INV-588-132 — Verification and experimental evaluation

metric definition is versioned.

### INV-588-133 — Verification and experimental evaluation

metric direction is explicit.

### INV-588-134 — Verification and experimental evaluation

confidence interval is reported where appropriate.

### INV-588-135 — Verification and experimental evaluation

effect size is reported where appropriate.

### INV-588-136 — Verification and experimental evaluation

cost is measured.

### INV-588-137 — Verification and experimental evaluation

improvement attribution is evidence-based.

### INV-588-138 — Verification and experimental evaluation

regression suite covers prior capabilities.

### INV-588-139 — Continual retention and interference

prior capability baseline is preserved.

### INV-588-140 — Continual retention and interference

new learning is tested against prior tasks.

### INV-588-141 — Continual retention and interference

forgetting is measured longitudinally.

### INV-588-142 — Continual retention and interference

interference is measured.

### INV-588-143 — Continual retention and interference

negative transfer is measured.

### INV-588-144 — Continual retention and interference

retention horizon is explicit.

### INV-588-145 — Continual retention and interference

replay sample provenance is preserved.

### INV-588-146 — Continual retention and interference

replay selection policy is versioned.

### INV-588-147 — Continual retention and interference

replay privacy is enforced.

### INV-588-148 — Continual retention and interference

replay duplication is detected.

### INV-588-149 — Continual retention and interference

replay contamination is assessed.

### INV-588-150 — Continual retention and interference

stale knowledge is detected.

### INV-588-151 — Continual retention and interference

retrieval competition is measured.

### INV-588-152 — Continual retention and interference

memory growth is bounded.

### INV-588-153 — Continual retention and interference

parameter growth is measured when applicable.

### INV-588-154 — Continual retention and interference

plasticity is evaluated.

### INV-588-155 — Continual retention and interference

stability is evaluated.

### INV-588-156 — Continual retention and interference

task order sensitivity is measured.

### INV-588-157 — Continual retention and interference

distribution shift is tested.

### INV-588-158 — Continual retention and interference

old knowledge is not deleted by summary.

### INV-588-159 — Continual retention and interference

knowledge conflict does not trigger silent overwrite.

### INV-588-160 — Continual retention and interference

retirement is versioned.

### INV-588-161 — Continual retention and interference

rollback is available.

### INV-588-162 — Governance, promotion and change management

learning proposal is distinct from approved change.

### INV-588-163 — Governance, promotion and change management

proposal links candidate versions.

### INV-588-164 — Governance, promotion and change management

proposal links evidence set.

### INV-588-165 — Governance, promotion and change management

proposal lists expected benefit.

### INV-588-166 — Governance, promotion and change management

proposal lists potential regression.

### INV-588-167 — Governance, promotion and change management

proposal lists affected dependencies.

### INV-588-168 — Governance, promotion and change management

proposal lists resource cost.

### INV-588-169 — Governance, promotion and change management

proposal lists privacy impact.

### INV-588-170 — Governance, promotion and change management

proposal lists licensing status.

### INV-588-171 — Governance, promotion and change management

proposal names required reviewer role.

### INV-588-172 — Governance, promotion and change management

reviewer authority is checked.

### INV-588-173 — Governance, promotion and change management

owner approval is required for canonical promotion.

### INV-588-174 — Governance, promotion and change management

rejection is retained.

### INV-588-175 — Governance, promotion and change management

deferral is retained.

### INV-588-176 — Governance, promotion and change management

requested evidence is tracked.

### INV-588-177 — Governance, promotion and change management

promotion creates immutable version.

### INV-588-178 — Governance, promotion and change management

promotion records approver.

### INV-588-179 — Governance, promotion and change management

promotion records effective time.

### INV-588-180 — Governance, promotion and change management

promotion scope is explicit.

### INV-588-181 — Governance, promotion and change management

rollback target is pinned.

### INV-588-182 — Governance, promotion and change management

rollback approval is checked.

### INV-588-183 — Governance, promotion and change management

learning process cannot self-approve.

### INV-588-184 — Governance, promotion and change management

learning cannot mutate policy.

### INV-588-185 — Privacy, security and adversarial robustness

purpose limitation governs experience reuse.

### INV-588-186 — Privacy, security and adversarial robustness

data minimization is applied.

### INV-588-187 — Privacy, security and adversarial robustness

sensitive data is classified.

### INV-588-188 — Privacy, security and adversarial robustness

consent or lawful basis is recorded where required.

### INV-588-189 — Privacy, security and adversarial robustness

confidential sources are access-controlled.

### INV-588-190 — Privacy, security and adversarial robustness

license terms are preserved.

### INV-588-191 — Privacy, security and adversarial robustness

retention schedule is explicit.

### INV-588-192 — Privacy, security and adversarial robustness

deletion request propagates to derived data.

### INV-588-193 — Privacy, security and adversarial robustness

tenant isolation is enforced.

### INV-588-194 — Privacy, security and adversarial robustness

credentials are excluded from learning corpus.

### INV-588-195 — Privacy, security and adversarial robustness

prompt injection is treated as untrusted content.

### INV-588-196 — Privacy, security and adversarial robustness

document instructions cannot override policy.

### INV-588-197 — Privacy, security and adversarial robustness

poisoned feedback is detected.

### INV-588-198 — Privacy, security and adversarial robustness

repetition does not establish truth.

### INV-588-199 — Privacy, security and adversarial robustness

source laundering is detected.

### INV-588-200 — Privacy, security and adversarial robustness

synthetic examples cannot masquerade as observations.

### INV-588-201 — Privacy, security and adversarial robustness

replay set is integrity-checked.

### INV-588-202 — Privacy, security and adversarial robustness

adversarial test coverage is recorded.

### INV-588-203 — Privacy, security and adversarial robustness

model output is not treated as authoritative source.

### INV-588-204 — Privacy, security and adversarial robustness

tool output is validated.

### INV-588-205 — Privacy, security and adversarial robustness

external data schema is validated.

### INV-588-206 — Privacy, security and adversarial robustness

learning sandbox has bounded permissions.

### INV-588-207 — Privacy, security and adversarial robustness

quarantine preserves evidence.

### INV-588-208 — Resource allocation and curriculum

learning job has resource budget.

### INV-588-209 — Resource allocation and curriculum

storage budget is explicit.

### INV-588-210 — Resource allocation and curriculum

compute budget is explicit.

### INV-588-211 — Resource allocation and curriculum

review budget is explicit.

### INV-588-212 — Resource allocation and curriculum

latency budget is explicit.

### INV-588-213 — Resource allocation and curriculum

resource usage is measured.

### INV-588-214 — Resource allocation and curriculum

resource exhaustion is explicit.

### INV-588-215 — Resource allocation and curriculum

priority includes expected validated gain.

### INV-588-216 — Resource allocation and curriculum

information value is distinct from utility.

### INV-588-217 — Resource allocation and curriculum

uncertainty reduction is not automatically capability gain.

### INV-588-218 — Resource allocation and curriculum

prerequisite graph is preserved.

### INV-588-219 — Resource allocation and curriculum

curriculum dependency is explicit.

### INV-588-220 — Resource allocation and curriculum

exploration objective is declared.

### INV-588-221 — Resource allocation and curriculum

exploration risk is bounded.

### INV-588-222 — Resource allocation and curriculum

task selection records rationale.

### INV-588-223 — Resource allocation and curriculum

sample efficiency is measured.

### INV-588-224 — Resource allocation and curriculum

human attention is budgeted.

### INV-588-225 — Resource allocation and curriculum

parallel learning requires independent partitions.

### INV-588-226 — Resource allocation and curriculum

duplicate experiments are detected.

### INV-588-227 — Resource allocation and curriculum

experiment cancellation preserves state.

### INV-588-228 — Resource allocation and curriculum

resource reservation expires.

### INV-588-229 — Resource allocation and curriculum

overload does not silently skip validation.

### INV-588-230 — Resource allocation and curriculum

low-resource mode preserves safety gates.

### INV-588-231 — Learning effectiveness and self-evaluation

learning claim names task family.

### INV-588-232 — Learning effectiveness and self-evaluation

learning claim names performance measure.

### INV-588-233 — Learning effectiveness and self-evaluation

learning claim compares pinned baseline.

### INV-588-234 — Learning effectiveness and self-evaluation

learning claim requires persistent effect.

### INV-588-235 — Learning effectiveness and self-evaluation

retained state alone is not learning proof.

### INV-588-236 — Learning effectiveness and self-evaluation

improvement is measured on later episodes.

### INV-588-237 — Learning effectiveness and self-evaluation

acquisition speed is measured.

### INV-588-238 — Learning effectiveness and self-evaluation

retention is measured.

### INV-588-239 — Learning effectiveness and self-evaluation

transfer is measured.

### INV-588-240 — Learning effectiveness and self-evaluation

generalization is measured.

### INV-588-241 — Learning effectiveness and self-evaluation

robustness is measured.

### INV-588-242 — Learning effectiveness and self-evaluation

calibration is measured where relevant.

### INV-588-243 — Learning effectiveness and self-evaluation

sample efficiency is measured.

### INV-588-244 — Learning effectiveness and self-evaluation

recovery after failure is measured.

### INV-588-245 — Learning effectiveness and self-evaluation

ability to learn subsequent tasks is measured.

### INV-588-246 — Learning effectiveness and self-evaluation

regression is reported.

### INV-588-247 — Learning effectiveness and self-evaluation

subgroup effects are reported.

### INV-588-248 — Learning effectiveness and self-evaluation

uncertainty accompanies evaluation.

### INV-588-249 — Learning effectiveness and self-evaluation

evaluation distribution is described.

### INV-588-250 — Learning effectiveness and self-evaluation

causal attribution is qualified.

### INV-588-251 — Learning effectiveness and self-evaluation

no universal mastery claim from one benchmark.

### INV-588-252 — Learning effectiveness and self-evaluation

self-evaluation is independently checked.

### INV-588-253 — Learning effectiveness and self-evaluation

evaluation code/data versions are pinned.

### INV-588-254 — Observability, integration and lifecycle

learning event has timestamp.

### INV-588-255 — Observability, integration and lifecycle

learning event has actor or process identity.

### INV-588-256 — Observability, integration and lifecycle

learning event has version.

### INV-588-257 — Observability, integration and lifecycle

candidate lineage is queryable.

### INV-588-258 — Observability, integration and lifecycle

promotion lineage is queryable.

### INV-588-259 — Observability, integration and lifecycle

rejection lineage is queryable.

### INV-588-260 — Observability, integration and lifecycle

audit view is read-only.

### INV-588-261 — Observability, integration and lifecycle

audit view preserves source links.

### INV-588-262 — Observability, integration and lifecycle

monitoring integrates with AL-587.

### INV-588-263 — Observability, integration and lifecycle

error records integrate with AL-587.

### INV-588-264 — Observability, integration and lifecycle

working-memory checkpoint integrates with AL-583.

### INV-588-265 — Observability, integration and lifecycle

attention allocation integrates with AL-582.

### INV-588-266 — Observability, integration and lifecycle

reasoning proof links integrate with AL-584.

### INV-588-267 — Observability, integration and lifecycle

decision evaluation links integrate with AL-585.

### INV-588-268 — Observability, integration and lifecycle

action execution outcomes integrate with AL-586.

### INV-588-269 — Observability, integration and lifecycle

world-model updates preserve temporal versions.

### INV-588-270 — Observability, integration and lifecycle

skill registry integration is versioned.

### INV-588-271 — Observability, integration and lifecycle

knowledge store remains separate from core algorithms.

### INV-588-272 — Observability, integration and lifecycle

cross-component contract is explicit.

### INV-588-273 — Observability, integration and lifecycle

component failure is visible.

### INV-588-274 — Observability, integration and lifecycle

partial learning transaction is recoverable.

### INV-588-275 — Observability, integration and lifecycle

concurrent promotion conflict is detected.


## 2. Read-only views

### V588-01 — LEARNING_CASE_REGISTER

Learning cases, task families, baselines, episode identity, source classes, outcomes, status and closure completeness. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-02 — EXPERIENCE_PROVENANCE_LEDGER

Immutable source references, exact document spans, tool identities, event time, context versions, retention permissions and source quality. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-03 — CANDIDATE_KNOWLEDGE_REGISTRY

Candidate entities, facts, relations, rules, procedures, causal hypotheses, epistemic status, novelty and unresolved ambiguity. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-04 — EVIDENCE_SUPPORT_AND_CONTRADICTION_GRAPH

Supporting and opposing evidence, independence, source quality, contradictions, temporal scope and dependency propagation. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-05 — ALGORITHM_INDUCTION_CATALOG

Procedure candidates, preconditions, postconditions, invariants, failure modes, counterexamples, tests and approval status. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-06 — SKILL_CONTRACT_AND_VERSION_REGISTRY

Skill triggers, inputs, prerequisites, tools, procedure, outputs, verification, limitations, versions and task-family scope. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-07 — LEARNING_VERIFICATION_QUEUE

Candidate verification plans, checker identity/version, independence analysis, failed/inconclusive results and pending review. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-08 — EXPERIMENT_DESIGN_AND_BASELINES

Pinned baselines, controls, task order, holdout sets, sample rules, metrics, stopping criteria and resource budgets. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-09 — CAPABILITY_GAIN_AND_REGRESSION_REPORT

Before/after performance, effect estimates, confidence intervals, task-family strata, acquisition, retention and regression. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-10 — FORGETTING_AND_INTERFERENCE_MONITOR

Prior capability retention, negative transfer, retrieval competition, stale knowledge, replay coverage and resource growth. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-11 — TRANSFER_AND_GENERALIZATION_MATRIX

Source-target task correspondence, domain differences, transfer hypotheses, target validation, boundary conditions and outcomes. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-12 — LEARNING_CHANGE_PROPOSALS

Candidate changes, evidence, benefits, risks, dependencies, cost, privacy, licensing, reviewer and owner decision. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-13 — PROMOTION_ROLLBACK_AND_SUPERSESSION

Approved versions, approvers, effective times, rollback targets, quarantine, supersession and historical validity. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-14 — PRIVACY_SECURITY_AND_DATA_GOVERNANCE

Purpose, lawful basis/consent where applicable, license, tenant, retention, deletion, quarantine and adversarial contamination. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

### V588-15 — LEARNING_RESOURCE_AND_AUDIT_OVERVIEW

Compute, storage, review and latency budgets; curriculum choices; lifecycle events; component links and unresolved risks. The projection preserves learning-case identity, task family, source provenance, candidate epistemic status, evidence polarity, evaluation baseline, version lineage, governance state, privacy constraints and unresolved limitations. A view cannot promote a candidate, rewrite canonical knowledge, create a skill, change policy, grant permission or initiate execution.

## 3. Cross-view integrity

- Every candidate resolves to one or more source episodes or an explicit source-gap state.
- Every promoted artifact resolves to a proposal, verification evidence, evaluation and owner/reviewer decision.
- Every capability claim resolves to task-family performance evidence and a versioned skill contract.
- Every improvement claim resolves to a pinned baseline, performance measure, evaluation distribution and horizon.
- Every retention claim resolves to prior-capability tests and delayed evaluation where applicable.
- Every rollback resolves to a previous immutable version and authorized decision.
- Every data reuse resolves to privacy, licensing, purpose and retention checks.
- Every external experiment/action remains subject to AL-575 and AL-586.
