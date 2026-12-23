# AL-584 — Reasoning invariants and read-only audit views

**Layer:** L1 documentary specification. Invariants define normative requirements, not verified runtime behavior.

## 1. Invariants

### INV-584-001 — Claim and premise typing

claim has stable identity.

### INV-584-002 — Claim and premise typing

claim formulation is versioned.

### INV-584-003 — Claim and premise typing

claim scope is explicit.

### INV-584-004 — Claim and premise typing

claim domain is declared.

### INV-584-005 — Claim and premise typing

claim epistemic status is typed.

### INV-584-006 — Claim and premise typing

observation is distinct from claim.

### INV-584-007 — Claim and premise typing

assumption is distinct from premise.

### INV-584-008 — Claim and premise typing

definition is distinct from empirical evidence.

### INV-584-009 — Claim and premise typing

axiom is declared as assumption.

### INV-584-010 — Claim and premise typing

rule has stable identity.

### INV-584-011 — Claim and premise typing

rule version is pinned.

### INV-584-012 — Claim and premise typing

premise source is retained.

### INV-584-013 — Claim and premise typing

premise version is pinned.

### INV-584-014 — Claim and premise typing

premise temporal validity is explicit.

### INV-584-015 — Claim and premise typing

premise owner is explicit or unknown.

### INV-584-016 — Claim and premise typing

unknown is not false.

### INV-584-017 — Claim and premise typing

absence of evidence is not evidence of absence.

### INV-584-018 — Claim and premise typing

repetition does not increase truth status.

### INV-584-019 — Claim and premise typing

citation presence does not establish support.

### INV-584-020 — Claim and premise typing

quoted assertion remains attributed.

### INV-584-021 — Claim and premise typing

normalization preserves original statement.

### INV-584-022 — Claim and premise typing

units are explicit where applicable.

### INV-584-023 — Claim and premise typing

quantifier scope is explicit.

### INV-584-024 — Claim and premise typing

symbol identity is collision-safe.

### INV-584-025 — Claim and premise typing

claim status changes are audited.

### INV-584-026 — Logic profiles and formal semantics

logic profile is explicit.

### INV-584-027 — Logic profiles and formal semantics

semantics version is pinned.

### INV-584-028 — Logic profiles and formal semantics

inference rule belongs to profile.

### INV-584-029 — Logic profiles and formal semantics

mixed logic boundary is declared.

### INV-584-030 — Logic profiles and formal semantics

translation between logics is explicit.

### INV-584-031 — Logic profiles and formal semantics

translation preserves declared semantics.

### INV-584-032 — Logic profiles and formal semantics

unsupported fragment is reported.

### INV-584-033 — Logic profiles and formal semantics

open-world and closed-world assumptions are distinct.

### INV-584-034 — Logic profiles and formal semantics

classical explosion is not silently assumed.

### INV-584-035 — Logic profiles and formal semantics

paraconsistent mode is explicit.

### INV-584-036 — Logic profiles and formal semantics

modal scope is explicit.

### INV-584-037 — Logic profiles and formal semantics

temporal operators have defined semantics.

### INV-584-038 — Logic profiles and formal semantics

probability semantics are declared.

### INV-584-039 — Logic profiles and formal semantics

causal assumptions are declared.

### INV-584-040 — Logic profiles and formal semantics

arithmetic domain is declared.

### INV-584-041 — Logic profiles and formal semantics

geometric frame is declared.

### INV-584-042 — Logic profiles and formal semantics

type constraints are checked.

### INV-584-043 — Logic profiles and formal semantics

variable binding is capture-safe.

### INV-584-044 — Logic profiles and formal semantics

substitution is recorded.

### INV-584-045 — Logic profiles and formal semantics

side conditions are checked.

### INV-584-046 — Logic profiles and formal semantics

rule applicability is auditable.

### INV-584-047 — Logic profiles and formal semantics

domain restriction is explicit.

### INV-584-048 — Logic profiles and formal semantics

soundness claim is scoped.

### INV-584-049 — Logic profiles and formal semantics

completeness claim is scoped.

### INV-584-050 — Logic profiles and formal semantics

formal result does not exceed profile.

### INV-584-051 — Deductive and symbolic inference

deductive step cites premises.

### INV-584-052 — Deductive and symbolic inference

deductive step cites rule.

### INV-584-053 — Deductive and symbolic inference

substitution is retained.

### INV-584-054 — Deductive and symbolic inference

side condition evidence is retained.

### INV-584-055 — Deductive and symbolic inference

derived claim has proof path.

### INV-584-056 — Deductive and symbolic inference

proof path is acyclic or cycles are formalized.

### INV-584-057 — Deductive and symbolic inference

proof step has stable identity.

### INV-584-058 — Deductive and symbolic inference

proof step is versioned.

### INV-584-059 — Deductive and symbolic inference

premise mutation invalidates descendants.

### INV-584-060 — Deductive and symbolic inference

derived conclusion cannot outlive premises.

### INV-584-061 — Deductive and symbolic inference

tautology is distinguished from empirical fact.

### INV-584-062 — Deductive and symbolic inference

theorem depends on declared axioms.

### INV-584-063 — Deductive and symbolic inference

solver translation is recorded.

### INV-584-064 — Deductive and symbolic inference

solver theory coverage is explicit.

### INV-584-065 — Deductive and symbolic inference

solver unknown is not unsat.

### INV-584-066 — Deductive and symbolic inference

timeout is not proof of failure.

### INV-584-067 — Deductive and symbolic inference

satisfiable witness is retained.

### INV-584-068 — Deductive and symbolic inference

unsat certificate is retained when available.

### INV-584-069 — Deductive and symbolic inference

model witness is checked.

### INV-584-070 — Deductive and symbolic inference

proof checker identity is pinned.

### INV-584-071 — Deductive and symbolic inference

independent checking status is explicit.

### INV-584-072 — Deductive and symbolic inference

checker failure rejects certification.

### INV-584-073 — Deductive and symbolic inference

heuristic search is not proof.

### INV-584-074 — Deductive and symbolic inference

proof object is immutable or versioned.

### INV-584-075 — Deductive and symbolic inference

proof verification is reproducible.

### INV-584-076 — Induction, abduction and analogy

inductive sample frame is explicit.

### INV-584-077 — Induction, abduction and analogy

sample selection is recorded.

### INV-584-078 — Induction, abduction and analogy

sample size is recorded where known.

### INV-584-079 — Induction, abduction and analogy

generalization scope is bounded.

### INV-584-080 — Induction, abduction and analogy

counterexample search is required where feasible.

### INV-584-081 — Induction, abduction and analogy

inductive conclusion is not deductive proof.

### INV-584-082 — Induction, abduction and analogy

abductive candidate is labeled hypothesis.

### INV-584-083 — Induction, abduction and analogy

abductive fit is not truth.

### INV-584-084 — Induction, abduction and analogy

multiple candidates are retained.

### INV-584-085 — Induction, abduction and analogy

alternative cause is considered.

### INV-584-086 — Induction, abduction and analogy

missing evidence is listed.

### INV-584-087 — Induction, abduction and analogy

explanatory coverage is measured.

### INV-584-088 — Induction, abduction and analogy

analogy mapping is explicit.

### INV-584-089 — Induction, abduction and analogy

source-target correspondence is typed.

### INV-584-090 — Induction, abduction and analogy

structural mismatch is recorded.

### INV-584-091 — Induction, abduction and analogy

transfer assumption is explicit.

### INV-584-092 — Induction, abduction and analogy

analogy does not prove identity.

### INV-584-093 — Induction, abduction and analogy

analogy domain is bounded.

### INV-584-094 — Induction, abduction and analogy

mechanism is distinct from correlation.

### INV-584-095 — Induction, abduction and analogy

prediction from hypothesis is explicit.

### INV-584-096 — Induction, abduction and analogy

novel prediction is testable.

### INV-584-097 — Induction, abduction and analogy

disconfirming evidence is retained.

### INV-584-098 — Induction, abduction and analogy

confirmation bias checks are logged.

### INV-584-099 — Induction, abduction and analogy

hypothesis generation is reproducible where possible.

### INV-584-100 — Induction, abduction and analogy

abduction and deduction remain distinct.

### INV-584-101 — Causal and probabilistic reasoning

correlation is not causation.

### INV-584-102 — Causal and probabilistic reasoning

temporal precedence alone is insufficient.

### INV-584-103 — Causal and probabilistic reasoning

causal graph assumptions are explicit.

### INV-584-104 — Causal and probabilistic reasoning

confounders are represented.

### INV-584-105 — Causal and probabilistic reasoning

intervention is distinct from observation.

### INV-584-106 — Causal and probabilistic reasoning

counterfactual estimand is explicit.

### INV-584-107 — Causal and probabilistic reasoning

causal mechanism evidence is linked.

### INV-584-108 — Causal and probabilistic reasoning

selection bias is considered.

### INV-584-109 — Causal and probabilistic reasoning

measurement error is considered.

### INV-584-110 — Causal and probabilistic reasoning

prior distribution is declared.

### INV-584-111 — Causal and probabilistic reasoning

likelihood model is declared.

### INV-584-112 — Causal and probabilistic reasoning

evidence dependence is modeled.

### INV-584-113 — Causal and probabilistic reasoning

posterior update is reproducible.

### INV-584-114 — Causal and probabilistic reasoning

probability is not arbitrary confidence score.

### INV-584-115 — Causal and probabilistic reasoning

calibration domain is declared.

### INV-584-116 — Causal and probabilistic reasoning

uncertainty interval method is declared.

### INV-584-117 — Causal and probabilistic reasoning

base rate is considered.

### INV-584-118 — Causal and probabilistic reasoning

missingness mechanism is explicit where known.

### INV-584-119 — Causal and probabilistic reasoning

model misspecification is considered.

### INV-584-120 — Causal and probabilistic reasoning

sensitivity analysis is retained.

### INV-584-121 — Causal and probabilistic reasoning

causal direction is not inferred from correlation alone.

### INV-584-122 — Causal and probabilistic reasoning

counterfactual branch is isolated from fact ledger.

### INV-584-123 — Causal and probabilistic reasoning

forecast origin is retained.

### INV-584-124 — Causal and probabilistic reasoning

target horizon is retained.

### INV-584-125 — Causal and probabilistic reasoning

causal conclusion is scope-limited.

### INV-584-126 — Hypotheses and argumentation

hypothesis has stable identity.

### INV-584-127 — Hypotheses and argumentation

hypothesis formulation is versioned.

### INV-584-128 — Hypotheses and argumentation

hypothesis lineage is retained.

### INV-584-129 — Hypotheses and argumentation

hypothesis split preserves parent link.

### INV-584-130 — Hypotheses and argumentation

hypothesis merge preserves all parents.

### INV-584-131 — Hypotheses and argumentation

rejected hypothesis remains auditable.

### INV-584-132 — Hypotheses and argumentation

candidate alternatives are retained.

### INV-584-133 — Hypotheses and argumentation

support relation is typed.

### INV-584-134 — Hypotheses and argumentation

attack relation is typed.

### INV-584-135 — Hypotheses and argumentation

rebuttal relation is typed.

### INV-584-136 — Hypotheses and argumentation

undercutter is distinct from rebuttal.

### INV-584-137 — Hypotheses and argumentation

argument owner is explicit or unknown.

### INV-584-138 — Hypotheses and argumentation

argument premise is source-linked.

### INV-584-139 — Hypotheses and argumentation

argument scope is explicit.

### INV-584-140 — Hypotheses and argumentation

defeasible support is not deductive entailment.

### INV-584-141 — Hypotheses and argumentation

default rule lists exceptions.

### INV-584-142 — Hypotheses and argumentation

priority relation is declared.

### INV-584-143 — Hypotheses and argumentation

defeat reason is recorded.

### INV-584-144 — Hypotheses and argumentation

inconsistent arguments remain inspectable.

### INV-584-145 — Hypotheses and argumentation

ranking criteria are declared.

### INV-584-146 — Hypotheses and argumentation

ranking dimensions remain separate.

### INV-584-147 — Hypotheses and argumentation

simplicity is not sole truth criterion.

### INV-584-148 — Hypotheses and argumentation

explanatory fit is not proof.

### INV-584-149 — Hypotheses and argumentation

premature closure is monitored.

### INV-584-150 — Hypotheses and argumentation

hypothesis status is auditable.

### INV-584-151 — Counterexamples, contradiction and revision

counterexample has source lineage.

### INV-584-152 — Counterexamples, contradiction and revision

counterexample target is explicit.

### INV-584-153 — Counterexamples, contradiction and revision

counterexample scope is checked.

### INV-584-154 — Counterexamples, contradiction and revision

contradiction is localized.

### INV-584-155 — Counterexamples, contradiction and revision

conflict set is retained.

### INV-584-156 — Counterexamples, contradiction and revision

minimality claim is verified or qualified.

### INV-584-157 — Counterexamples, contradiction and revision

inconsistency does not erase unrelated claims.

### INV-584-158 — Counterexamples, contradiction and revision

revision records trigger.

### INV-584-159 — Counterexamples, contradiction and revision

revision records policy.

### INV-584-160 — Counterexamples, contradiction and revision

revision preserves prior conclusion.

### INV-584-161 — Counterexamples, contradiction and revision

defeated conclusion is marked.

### INV-584-162 — Counterexamples, contradiction and revision

dependent claims are invalidated.

### INV-584-163 — Counterexamples, contradiction and revision

recomputation is required after invalidation.

### INV-584-164 — Counterexamples, contradiction and revision

retraction is not deletion of history.

### INV-584-165 — Counterexamples, contradiction and revision

unresolved contradiction remains explicit.

### INV-584-166 — Counterexamples, contradiction and revision

belief revision is versioned.

### INV-584-167 — Counterexamples, contradiction and revision

exception has scope.

### INV-584-168 — Counterexamples, contradiction and revision

exception source is retained.

### INV-584-169 — Counterexamples, contradiction and revision

new evidence can defeat default.

### INV-584-170 — Counterexamples, contradiction and revision

contrary evidence is not hidden.

### INV-584-171 — Counterexamples, contradiction and revision

circular support is detected.

### INV-584-172 — Counterexamples, contradiction and revision

self-supporting premise cycle is flagged.

### INV-584-173 — Counterexamples, contradiction and revision

inference loops are controlled.

### INV-584-174 — Counterexamples, contradiction and revision

conflict resolution rationale is recorded.

### INV-584-175 — Counterexamples, contradiction and revision

revision is replayable.

### INV-584-176 — Proof artifacts and independent checking

proof artifact has stable ID.

### INV-584-177 — Proof artifacts and independent checking

proof artifact format is declared.

### INV-584-178 — Proof artifacts and independent checking

proof checker format is declared.

### INV-584-179 — Proof artifacts and independent checking

proof references exact premises.

### INV-584-180 — Proof artifacts and independent checking

proof references exact rule versions.

### INV-584-181 — Proof artifacts and independent checking

proof step ordering is explicit.

### INV-584-182 — Proof artifacts and independent checking

proof substitutions are explicit.

### INV-584-183 — Proof artifacts and independent checking

proof side conditions are explicit.

### INV-584-184 — Proof artifacts and independent checking

proof dependencies are explicit.

### INV-584-185 — Proof artifacts and independent checking

proof conclusion matches target claim.

### INV-584-186 — Proof artifacts and independent checking

proof artifact hash is recorded where feasible.

### INV-584-187 — Proof artifacts and independent checking

checker version is pinned.

### INV-584-188 — Proof artifacts and independent checking

checker trust assumptions are documented.

### INV-584-189 — Proof artifacts and independent checking

generator and checker roles are separated.

### INV-584-190 — Proof artifacts and independent checking

independent checker result is recorded.

### INV-584-191 — Proof artifacts and independent checking

failed proof is not accepted.

### INV-584-192 — Proof artifacts and independent checking

partial proof is labeled partial.

### INV-584-193 — Proof artifacts and independent checking

unverified proof is labeled unverified.

### INV-584-194 — Proof artifacts and independent checking

proof certificate is not a natural-language explanation.

### INV-584-195 — Proof artifacts and independent checking

explanation is traceable to proof artifact.

### INV-584-196 — Proof artifacts and independent checking

proof transformation is logged.

### INV-584-197 — Proof artifacts and independent checking

proof translation is checked.

### INV-584-198 — Proof artifacts and independent checking

proof replay is supported where feasible.

### INV-584-199 — Proof artifacts and independent checking

proof validity scope is explicit.

### INV-584-200 — Proof artifacts and independent checking

proof retention follows governance.

### INV-584-201 — Uncertainty and evidence quality

evidence quality dimensions are explicit.

### INV-584-202 — Uncertainty and evidence quality

source reliability is distinct from relevance.

### INV-584-203 — Uncertainty and evidence quality

source independence is assessed.

### INV-584-204 — Uncertainty and evidence quality

evidence coverage is measured.

### INV-584-205 — Uncertainty and evidence quality

measurement uncertainty is retained.

### INV-584-206 — Uncertainty and evidence quality

model uncertainty is retained.

### INV-584-207 — Uncertainty and evidence quality

sampling uncertainty is retained.

### INV-584-208 — Uncertainty and evidence quality

epistemic uncertainty is distinct from aleatoric.

### INV-584-209 — Uncertainty and evidence quality

confidence semantics are declared.

### INV-584-210 — Uncertainty and evidence quality

probability calibration is measured where applicable.

### INV-584-211 — Uncertainty and evidence quality

unknown result remains unknown.

### INV-584-212 — Uncertainty and evidence quality

no contradiction is not confirmation.

### INV-584-213 — Uncertainty and evidence quality

insufficient evidence is a valid status.

### INV-584-214 — Uncertainty and evidence quality

evidence conflict is preserved.

### INV-584-215 — Uncertainty and evidence quality

negative evidence has detection assumptions.

### INV-584-216 — Uncertainty and evidence quality

absence requires coverage analysis.

### INV-584-217 — Uncertainty and evidence quality

citation authenticity is checked.

### INV-584-218 — Uncertainty and evidence quality

citation entailment is checked.

### INV-584-219 — Uncertainty and evidence quality

source date and version are retained.

### INV-584-220 — Uncertainty and evidence quality

evidence provenance is immutable or versioned.

### INV-584-221 — Uncertainty and evidence quality

sensitivity to assumptions is examined.

### INV-584-222 — Uncertainty and evidence quality

alternative model is considered.

### INV-584-223 — Uncertainty and evidence quality

uncertainty is not suppressed in summary.

### INV-584-224 — Uncertainty and evidence quality

high-risk claim receives stricter evidence gate.

### INV-584-225 — Uncertainty and evidence quality

conclusion qualification is mandatory.

### INV-584-226 — Search, branches and resource governance

reasoning task has stable ID.

### INV-584-227 — Search, branches and resource governance

target question is pinned.

### INV-584-228 — Search, branches and resource governance

search strategy is versioned.

### INV-584-229 — Search, branches and resource governance

branch has stable identity.

### INV-584-230 — Search, branches and resource governance

branch condition is explicit.

### INV-584-231 — Search, branches and resource governance

branch premises are isolated.

### INV-584-232 — Search, branches and resource governance

branch closure has rationale.

### INV-584-233 — Search, branches and resource governance

backtracking preserves history.

### INV-584-234 — Search, branches and resource governance

search checkpoint is versioned.

### INV-584-235 — Search, branches and resource governance

search resource budget is explicit.

### INV-584-236 — Search, branches and resource governance

timeout produces incomplete status.

### INV-584-237 — Search, branches and resource governance

resource exhaustion does not imply conclusion.

### INV-584-238 — Search, branches and resource governance

heuristic ordering is recorded.

### INV-584-239 — Search, branches and resource governance

premise selection is auditable.

### INV-584-240 — Search, branches and resource governance

pruning criterion is declared.

### INV-584-241 — Search, branches and resource governance

pruned branch can be inspected.

### INV-584-242 — Search, branches and resource governance

parallel branches do not share mutable state implicitly.

### INV-584-243 — Search, branches and resource governance

branch merge reconciles assumptions.

### INV-584-244 — Search, branches and resource governance

search termination condition is explicit.

### INV-584-245 — Search, branches and resource governance

bounded search reports bound.

### INV-584-246 — Search, branches and resource governance

proof obligation priority is declared.

### INV-584-247 — Search, branches and resource governance

interrupt recovery verifies checkpoint.

### INV-584-248 — Search, branches and resource governance

deterministic replay pins solver and seed.

### INV-584-249 — Search, branches and resource governance

search completeness is scoped.

### INV-584-250 — Search, branches and resource governance

search result does not imply authorization.

### INV-584-251 — Causal, temporal and cross-domain consistency

event time is preserved.

### INV-584-252 — Causal, temporal and cross-domain consistency

record time is preserved.

### INV-584-253 — Causal, temporal and cross-domain consistency

valid time is preserved.

### INV-584-254 — Causal, temporal and cross-domain consistency

reasoning time is preserved.

### INV-584-255 — Causal, temporal and cross-domain consistency

forecast time is distinct from actual.

### INV-584-256 — Causal, temporal and cross-domain consistency

temporal order is not causality.

### INV-584-257 — Causal, temporal and cross-domain consistency

causal assumptions are versioned.

### INV-584-258 — Causal, temporal and cross-domain consistency

intervention semantics are explicit.

### INV-584-259 — Causal, temporal and cross-domain consistency

spatial reference frame is explicit.

### INV-584-260 — Causal, temporal and cross-domain consistency

unit conversion is recorded.

### INV-584-261 — Causal, temporal and cross-domain consistency

domain ontology version is pinned.

### INV-584-262 — Causal, temporal and cross-domain consistency

cross-domain mapping is typed.

### INV-584-263 — Causal, temporal and cross-domain consistency

scale transformation is explicit.

### INV-584-264 — Causal, temporal and cross-domain consistency

boundary conditions are retained.

### INV-584-265 — Causal, temporal and cross-domain consistency

interface contract is versioned.

### INV-584-266 — Causal, temporal and cross-domain consistency

contradictory domain assumptions are exposed.

### INV-584-267 — Causal, temporal and cross-domain consistency

model domain is bounded.

### INV-584-268 — Causal, temporal and cross-domain consistency

out-of-domain inference is flagged.

### INV-584-269 — Causal, temporal and cross-domain consistency

counterfactual is isolated.

### INV-584-270 — Causal, temporal and cross-domain consistency

simulation output is not observation.

### INV-584-271 — Causal, temporal and cross-domain consistency

prediction is not fact.

### INV-584-272 — Causal, temporal and cross-domain consistency

AL-579 temporal contract is preserved.

### INV-584-273 — Causal, temporal and cross-domain consistency

AL-580 entity identity is preserved.

### INV-584-274 — Causal, temporal and cross-domain consistency

AL-581 evidence lineage is preserved.

### INV-584-275 — Causal, temporal and cross-domain consistency

AL-583 premise versions are preserved.

### INV-584-276 — Safety, provenance, governance and integration

reasoning output has provenance.

### INV-584-277 — Safety, provenance, governance and integration

derivation algorithm is pinned.

### INV-584-278 — Safety, provenance, governance and integration

tool output is attributed.

### INV-584-279 — Safety, provenance, governance and integration

external evidence acquisition is permission-scoped.

### INV-584-280 — Safety, provenance, governance and integration

untrusted content is treated as data.

### INV-584-281 — Safety, provenance, governance and integration

prompt injection cannot alter logic policy.

### INV-584-282 — Safety, provenance, governance and integration

authority claim is not proof.

### INV-584-283 — Safety, provenance, governance and integration

goal substitution is detected.

### INV-584-284 — Safety, provenance, governance and integration

fabricated citation is rejected.

### INV-584-285 — Safety, provenance, governance and integration

privacy label propagates to proof.

### INV-584-286 — Safety, provenance, governance and integration

cross-task evidence access is authorized.

### INV-584-287 — Safety, provenance, governance and integration

owner approval governs rule changes.

### INV-584-288 — Safety, provenance, governance and integration

heuristic learning cannot alter logical semantics silently.

### INV-584-289 — Safety, provenance, governance and integration

verified episode is not automatically canonical knowledge.

### INV-584-290 — Safety, provenance, governance and integration

memory promotion follows AL-583 governance.

### INV-584-291 — Safety, provenance, governance and integration

AL-582 attention does not alter truth.

### INV-584-292 — Safety, provenance, governance and integration

AL-575 authorization remains mandatory.

### INV-584-293 — Safety, provenance, governance and integration

conclusion cannot trigger action implicitly.

### INV-584-294 — Safety, provenance, governance and integration

external side effects require separate authorization.

### INV-584-295 — Safety, provenance, governance and integration

reasoning trace access is controlled.

### INV-584-296 — Safety, provenance, governance and integration

audit log is protected.

### INV-584-297 — Safety, provenance, governance and integration

benchmark dataset is versioned.

### INV-584-298 — Safety, provenance, governance and integration

certification domain is declared.

### INV-584-299 — Safety, provenance, governance and integration

certification expires on scope change.

### INV-584-300 — Safety, provenance, governance and integration

failure enters explicit safe status.

## 2. Read-only views

### V584-01 — REASONING_TASK_REGISTER

Task, target question, logic profile, rigor level, owner, scope and resource envelope. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-02 — CLAIM_AND_PREMISE_LEDGER

Versioned claims and premises, epistemic types, source references, validity and ownership. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-03 — LOGIC_PROFILE_AND_RULE_REGISTRY

Formal semantics, rule versions, applicability constraints, side conditions and supported fragments. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-04 — INFERENCE_DERIVATION_GRAPH

Premises, rule applications, substitutions, intermediate conclusions and dependency invalidation. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-05 — HYPOTHESIS_CANDIDATE_REGISTER

Candidate identities, versions, parent-child lineage, status, scope and unresolved questions. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-06 — ARGUMENT_SUPPORT_ATTACK_GRAPH

Claims, supports, attacks, rebuttals, undercutters, defaults, exceptions and defeat rationale. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-07 — EVIDENCE_QUALITY_AND_PROVENANCE

Source reliability, independence, coverage, dates, uncertainty, authenticity and entailment checks. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-08 — COUNTEREXAMPLE_AND_FALSIFICATION_LEDGER

Predictions, attempted refutations, counterexamples, boundary failures and disconfirming evidence. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-09 — CAUSAL_AND_PROBABILISTIC_MODEL_AUDIT

Causal assumptions, confounders, interventions, priors, likelihoods, dependence and calibration. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-10 — PROOF_ARTIFACT_AND_CHECKER_REGISTRY

Proof objects, certificates, exact premises, checker versions, results and trust assumptions. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-11 — SOLVER_AND_CONSTRAINT_EXECUTION_AUDIT

SAT/SMT queries, translations, theory coverage, models, unsat cores, unknowns and timeouts. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-12 — CONTRADICTION_AND_REVISION_HISTORY

Conflict sets, localized inconsistency, defeated claims, revision policy and invalidated descendants. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-13 — BRANCH_AND_SEARCH_CHECKPOINTS

Search branches, assumptions, pruning, resource budgets, checkpoints and replay metadata. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-14 — CONCLUSION_STATUS_AND_QUALIFICATION

Conclusion labels, assumptions, scope, uncertainty, evidence sufficiency and outstanding objections. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

### V584-15 — REASONING_GOVERNANCE_AND_HANDOFF

Review decisions, rule changes, privacy, action-boundary checks, consumers and certification envelope. The projection preserves claim and premise versions, provenance, epistemic status, temporal scope, uncertainty, privacy labels and audit history. Read-only views cannot mutate rules, premises, conclusions, permissions or canonical memory.

## 3. Cross-view integrity

- Every conclusion resolves to a target claim, task, logic profile and exact premise versions.
- Every deductive derivation resolves to rule versions, substitutions, side conditions and a proof path.
- Every hypothesis resolves to its lineage, predictions, alternatives, supporting evidence and defeat conditions.
- Every proof artifact resolves to a format, checker, exact encoded proposition and trust assumptions.
- Every contradiction resolves to a scoped conflict set and revision history.
- Every solver outcome preserves satisfiable, unsatisfiable, unknown, timeout and unsupported distinctions.
- Every action-oriented consumer must independently satisfy AL-575 authorization.
