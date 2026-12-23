# AL-AR04-635 — Unified Learning Evidence Integrity, Competence Promotion and Lifelong Adaptation Assurance

**Maturity:** L1 — documentary architecture and assurance specification. No implementation, learning event, runtime conformance, experiment execution or certification is claimed.
**Status:** proposed assurance stage, stacked on AL-AR04-634.
**Architectural class:** read-only cross-procedure assurance of the existing AL-AR04-588 learning lifecycle.

## 1. Purpose

AL-635 assesses whether learning claims made by the unified IThink cognitive system are traceable, experimentally defensible, bounded to demonstrated task families, resistant to evidence contamination, governed by the correct owners, reversible and closed with observable outcomes. It assesses the integrity of the complete learning lifecycle rather than introducing a new learning mechanism.

## 2. Canonical learning architecture already exists

AL-AR04-588 already defines the learning object model (`ExperienceEpisode`, `CandidateKnowledge`, `LearningProposal`, `EvaluationRecord`, `KnowledgeVersion`, `SkillVersion`), a 16-stage learning lifecycle, 40 procedures AL588.01–.40, 275 invariants, 15 read-only views, 120 validation scenarios and Research 176. It explicitly separates experience from knowledge, candidate from canonical promotion, capability from permission, and learning persistence from demonstrated improvement. It covers provenance, extraction, skill induction, transfer, counterexamples, independent review, controlled evaluation, attribution, retention, forgetting, interference, governance, post-promotion monitoring, rollback, retrieval-aware reuse, poisoning, resource bounds, retirement, audit and closure.

AL-635 does not reproduce those 40 procedures or replace the 120 AL-588 scenarios. It asks a different question: can a reviewer reconstruct and independently assess the integrity of the entire learning claim across all those existing procedures and their cross-system dependencies? AL-635 consumes the canonical records and receipts created by AL-588 and its named owners. It does not create another learner, learning lifecycle, memory, skill registry, candidate store, evidence graph, evaluator or promotion authority.

## 3. Architectural ownership and non-duplication

IThink remains one Cognitive Identity, one unified cognitive system, one canonical Long-Term Memory, one Skill Registry and one accountable cognitive loop.

- **Unified Mind Constitution:** one system identity and the rule that experience becomes shared system knowledge only after verification, provenance and controlled consolidation.
- **AL-AR04-073:** unified runtime, shared cognitive state, skill contracts, Long-Term Memory and Learning & Consolidation function.
- **AL-AR04-588:** sole learning lifecycle owner; its object model, 40 procedures, learning proposal, evaluation, versioning, governance, monitoring, rollback and closure contracts remain canonical.
- **AL-583 / AL-582:** working memory and attention context/resource coordination; AL-635 consumes their records but does not manage attention or memory.
- **AL-584 / AL-585 / AL-586:** reasoning, decision and action governance; assessment does not prove a candidate or authorize experiments/actions.
- **AL-587:** metacognitive, error, uncertainty and confidence evidence.
- **AL-580:** world-model updates and their versioned provenance.
- **AL-577:** skills and capability self-model; a candidate skill is not established competence.
- **AL-575:** sole authorization boundary for permissions and execution; AL-635 cannot grant or alter permissions.
- **00AR interface map sections 26, 28 and 29:** canonical model, attention and metacognitive contracts; process traces, lesson records, transfer assessments and provenance remain under their existing owners.
- **Research 176:** existing continual-learning and governed-adaptation evidence base for AL-588; AL-635 supplements its evaluation focus without duplicating its bibliography or claiming that literature validates IThink implementation.

AL-635 creates no second learner, learning state, memory, skill/capability registry, evidence/provenance graph, evaluator, benchmark service, replay engine, scheduler, promotion controller, deployment controller or authorization mechanism. It does not mutate canonical records, learn, train, replay, promote, approve, deploy, quarantine, roll back, delete, or execute experiments.

## 4. Learning claim and lifecycle assurance dimensions

A learning claim is assessed across the existing AL-588 artifacts and owner interfaces, not through a new persistent schema:

1. **Lineage:** exact source/experience, candidate, evaluation, proposal, decision, immutable version, post-promotion observation and closure.
2. **Evidence admissibility:** source authenticity, exact provenance, epistemic type, independence, counterevidence, privacy, licensing and contamination.
3. **Experimental validity:** pinned baseline and intervention, controls, holdout integrity, task sequence, sample adequacy, uncertainty, reproducibility and causal attribution.
4. **Skill competence:** specification quality, registry availability, retrieval, adoption, execution trajectory, task outcome, reuse, target-domain transfer and negative transfer.
5. **Stability and plasticity:** prior-skill retention, delayed recall, interference, forgetting, sequence effects, positive/negative transfer and subsequent learning ability.
6. **Governance and reversibility:** authorized review, artifact identity, immutable versioning, bounded rollout, monitoring, quarantine, supersession and rollback.
7. **Security and data rights:** untrusted input handling, poisoning, prompt injection, source laundering, privacy, tenant boundaries, licensing, retention and deletion propagation.
8. **Observability and closure:** resource accounting, audit completeness, rejected/failed outcomes, unresolved limitations, post-promotion results and review triggers.

## 5. Evidence and status interpretation

- **Experience captured** is not candidate knowledge.
- **Candidate extracted** is not verified knowledge.
- **Verified candidate** is not an approved LearningProposal.
- **Approved proposal** is not proof of correct deployment.
- **Published SkillVersion** is not proof it is retrieved, adopted or used correctly.
- **Successful task outcome** is not by itself evidence of causal learning or broad competence.
- **Transfer** is scoped to the target task/domain/conditions actually tested; similarity is a hypothesis, not proof.
- **Retention** at one time point does not establish lifelong retention or preserved plasticity.
- **Rollback metadata** is not proof that rollback was executed or that the prior behavior was restored.
- **Audit record** establishes traceability only to the extent its source and completeness are independently justified.

Statuses remain distinct: NOT_STARTED, NOT_EVALUATED, INSUFFICIENT_EVIDENCE, CONFOUNDED, DEPENDENT_EVIDENCE, VALIDATED_IN_SCOPE, VALIDATED_WITH_LIMITS, DISPUTED, REGRESSION_FOUND, REVALIDATION_REQUIRED, SUPERSEDED, REJECTED, QUARANTINED, ROLLED_BACK and CLOSED_WITH_LIMITATIONS. These are assessment interpretations; AL-635 does not change canonical AL-588 state transitions.

## 6. Assessment procedures

### AL635.01 — Reconstruct end-to-end learning lineage and lifecycle closure

**Purpose:** Assess whether a learning claim can be reconstructed across the existing AL-588 lifecycle—from source experience and episode capture through candidate, evaluation, proposal, owner decision, immutable version, bounded use, monitoring and closure—without missing or fabricated transitions.

**Inputs:** Canonical AL-588 ExperienceEpisode, CandidateKnowledge, LearningProposal, EvaluationRecord, KnowledgeVersion and SkillVersion records; source/provenance references; AL-588.01–.40 procedure receipts; AL-588.38 audit view; AL-588.40 closure record; AL-AR04-073 memory and skill interfaces; 00AR process-trace and lesson identifiers.

**Operations:**
1. Resolve each learning claim to its canonical object IDs and exact versions; do not infer missing IDs from names or timestamps.
2. Reconstruct the directed lifecycle from original source/experience to derived candidate, evaluation, proposal, owner decision, promoted/rejected version, post-promotion observation and closure.
3. Check every transition for required predecessor, actor, time, rationale, policy/version, input/output references and outcome receipt.
4. Compare lifecycle status with actual evidence: distinguish captured, extracted, verified, evaluated, proposed, approved, promoted, monitored, superseded, rejected, quarantined and rolled back.
5. Identify orphan objects, dangling references, impossible state transitions, duplicate identities, skipped governance stages, unclosed cases and claims whose evidence belongs to a different candidate/version.
6. Produce a read-only lineage gap and closure assessment; route missing contracts to canonical owners without inventing a substitute lifecycle.

**Output:** A claim-to-source-to-experience-to-candidate-to-evaluation-to-proposal-to-decision-to-version-to-monitoring lineage view; missing/invalid transitions; object/version coverage; closure status; owner-routed gaps.

**Failure and recovery:** If canonical AL-588 object identifiers, procedure receipts or transition ownership cannot be resolved, return LEARNING_LINEAGE_INCOMPLETE. Do not repair the lifecycle by generating substitute records or assuming that a later state proves all prior stages occurred.

**Verification obligation:** An independent reviewer can reconstruct the exact lineage and lifecycle status for each sampled learning claim, including missing stages, exact versions and accountable owners; no unsupported transition is inferred.

### AL635.02 — Verify evidence admissibility, provenance and independence

**Purpose:** Assess whether learning evidence is authentic, admissible, correctly typed, source-linked, temporally valid, rights-compliant and independent to the degree claimed, without treating repetition, aggregation or generated summaries as corroboration.

**Inputs:** ExperienceEpisode source manifests; original source spans and hashes; CandidateKnowledge provenance and epistemic status; support/opposition links; evidence-dependency records; source reliability and rights assessments; AL-588.03–.05, .14, .19, .32–.33 receipts; existing provenance owner contracts.

**Operations:**
1. Resolve every evidence item to the original source or immutable capture and preserve exact span, transformation, source version, capture time and use rights.
2. Separate direct observation, measured outcome, user report, simulation, synthetic data, inference, generated explanation and external testimony.
3. Trace dependence among sources, copied documents, shared datasets, common upstream models, generated summaries and coordinated feedback; count independent support only where lineage justifies it.
4. Inspect admissibility, licensing, privacy, confidentiality, retention and deletion propagation across derived candidates, evaluations, replay and skill versions.
5. Check negative evidence, contradictory sources, missing/censored outcomes, contamination flags and poisoned or adversarial inputs are retained with their epistemic status.
6. Report evidence completeness, independence class, admissibility exceptions and unresolved conflicts; do not adjudicate domain truth or modify canonical provenance.

**Output:** An evidence admissibility and dependence matrix linking source artifacts to candidate/evaluation claims, with source typing, provenance completeness, independence classification, rights status, contamination flags and unresolved counterevidence.

**Failure and recovery:** If original source, transformation lineage, rights basis or evidence-dependency contract is unavailable, return EVIDENCE_ADMISSIBILITY_UNRESOLVED. A copied summary, repeated statement or missing objection cannot be promoted to independent evidence.

**Verification obligation:** Every accepted evidence item has a resolvable origin, transformation history, scope and reuse status; dependence is visible; unsupported claims and unresolved counterevidence remain explicitly unconfirmed.

### AL635.03 — Audit experimental validity, baseline integrity and causal attribution

**Purpose:** Assess whether a reported learning improvement is supported by a reproducible and appropriately controlled comparison that isolates the retained change from prompt, model, environment, task-order, evaluator, data leakage and other confounds.

**Inputs:** AL-588 EvaluationRecord; task-family and metric definitions; baseline and control revisions; intervention/change IDs; dataset/split manifests; holdout and contamination records; task order and seeds; environment/tool versions; sample sizes; adjudication protocol; AL-588.20–.21 receipts.

**Operations:**
1. Pin the exact pre-change and post-change system, skill, memory, model, prompt, tool, environment and dataset revisions, including the proposed intervention and the actually retained change.
2. Check that baseline, control, intervention, holdout, task family, metrics, sample size, repeated trials, task order, randomization and stopping criteria were specified before outcome inspection where applicable.
3. Inspect train/validation/test separation, duplicate and near-duplicate leakage, benchmark contamination, feedback leakage, evaluator access and adaptive test reuse.
4. Compare pre/post results by task, difficulty, subgroup, condition and sequence position; preserve variance, uncertainty, missing outcomes and worst-case regressions rather than reporting only an aggregate.
5. Evaluate whether the observed difference can be attributed to the claimed retained change, or whether prompt, model, context, tools, environment, task selection or external feedback changed simultaneously.
6. Classify the claim as causally supported within scope, associational, confounded, underpowered, non-reproducible or not evaluated; do not calculate unsupported universal scores.

**Output:** A read-only experiment-validity report with pinned versions, baseline/control/intervention integrity, leakage/confound review, per-task outcomes, uncertainty, reproducibility limits and causal-attribution class.

**Failure and recovery:** If the baseline, intervention, holdout, adjudication or relevant system versions cannot be reconstructed, return LEARNING_EFFECT_UNATTRIBUTABLE. Do not interpret a before/after anecdote or single successful run as demonstrated learning.

**Verification obligation:** A reviewer can determine what changed, what remained controlled, which data were held out, what outcomes were observed, what confounds remain and exactly how far the improvement claim may be generalized.

### AL635.04 — Assess skill acquisition, reuse, transfer and negative transfer as separate outcomes

**Purpose:** Verify that a learned skill is not equated with a stored candidate or generated procedure, and that skill specification quality, correct retrieval/adoption, execution trajectory, task outcome, reuse and transfer are separately evidenced within explicit target boundaries.

**Inputs:** Canonical SkillVersion and KnowledgeVersion; skill passport; CandidateKnowledge and LearningProposal; task-family and source/target mappings; AL-588.07–.19, .21, .27 and .36 receipts; AL-AR04-073 skill registry; AL-587 competence_boundary_id and transfer_assessment_id; tool and permission dependencies.

**Operations:**
1. Resolve the claimed skill to its immutable version, complete passport, parent version, task family, prerequisites, contraindications, required tools and supported operating envelope.
2. Separate candidate creation, skill-specification quality, registry availability, retrieval, selection, correct adoption, execution-step fidelity, task outcome and repeatable reuse; do not infer one from another.
3. Compare source and target tasks by structural correspondence, causal mechanism, constraints, units, context, tools, error modes and prerequisite differences.
4. Inspect target-domain held-out tasks, multiple instances, task order, positive and negative transfer, boundary cases and counterexamples; retain evidence where a skill harms performance or is ignored/misapplied.
5. Check whether external tools, human intervention, model upgrades or privileged permissions contributed to apparent transfer, and preserve the distinction between internal competence and tool-dependent success.
6. Report supported source scope, validated target scopes, conditional transfer, untested regions, negative transfer and failure modes without changing the canonical skill passport or competence boundary.

**Output:** A read-only skill-evidence matrix separating specification quality, availability, retrieval, adoption, trajectory alignment, outcome, reuse, transfer, negative transfer, prerequisites and exact scope.

**Failure and recovery:** If source-target mapping, skill version, target-domain outcomes or execution trace is missing, return SKILL_TRANSFER_UNVERIFIED. Similar task labels or successful source-domain performance do not establish transfer.

**Verification obligation:** For each claimed capability, an independent reviewer can identify the exact skill version, what it can do, whether it was actually used, how well it executed, where it worked, where it failed and whether transfer was measured in the target domain.

### AL635.05 — Verify stability, retention, forgetting, interference and future plasticity

**Purpose:** Assess whether acquiring or promoting a capability preserves prior capabilities, avoids harmful interference, remains available after delays and task-sequence changes, and does not silently reduce the system's ability to acquire subsequent skills.

**Inputs:** AL-588.08, .16–.17, .22, .26–.27 and .36 evaluation records; prior-capability baseline; delayed probe outcomes; task sequences/order; retrieval traces; replay provenance; resource/storage/compute budgets; skill and memory versions; known interference and forgetting records.

**Operations:**
1. Reconstruct the pre-learning capability baseline and the full sequence of learning events, including task order, intervening tasks, memory retrieval, replay and skill selection.
2. Compare prior and new task performance immediately after acquisition and at declared delayed horizons, with task-specific and worst-case results retained.
3. Inspect positive transfer, backward transfer, forgetting, retrieval competition, interference, negative transfer and context-dependent availability as separate outcomes.
4. Assess whether replay or consolidation evidence is representative, source-admissible and correctly distinguished from synthetic or generated material.
5. Where the evaluation design supports it, assess subsequent-task acquisition and plasticity separately from retention of previous performance; do not assume that preserving old performance proves continued learnability.
6. Report stability/plasticity trade-offs, sequence sensitivity, horizon limits and unmeasured capabilities; do not select replay strategies, alter memory or change learning policy.

**Output:** A read-only stability/plasticity report with baseline and delayed probes, task-order sensitivity, retention and forgetting evidence, interference/negative-transfer cases, replay provenance and future-learning evidence.

**Failure and recovery:** If no prior baseline, delayed evaluation, task sequence or replay provenance is available, return CONTINUAL_LEARNING_STABILITY_UNVERIFIED. Do not claim lifelong retention or preserved plasticity from a single post-training score.

**Verification obligation:** The reviewer can distinguish acquisition from retention, positive transfer from negative transfer, immediate from delayed performance, and old-skill stability from the ability to learn new tasks.

### AL635.06 — Audit canonical promotion, governance and reversibility boundaries

**Purpose:** Verify that candidate learning remains distinct from canonical knowledge/skill promotion, that the authorized owner decision is explicit, and that version publication, bounded rollout, quarantine, supersession and rollback preserve provenance and authority separation.

**Inputs:** LearningProposal; owner/reviewer decision and authorization records; KnowledgeVersion/SkillVersion parent and compatibility metadata; AL-588.23–.26 and .37–.40 receipts; AL-575 authorization records; deployment/rollout observations; rollback and quarantine records; policy versions.

**Operations:**
1. Trace each proposed change to its candidate, verification, evaluation, affected task families, risk/privacy review, required reviewer and designated canonical owner.
2. Verify that the proposer, candidate generator, self-evaluator or skill executor did not self-approve a canonical change and that reviewer authority is valid for the specific change and scope.
3. Compare approval decision, approved artifact hash/version, published version, deployment target, rollout bounds and actual deployed artifact; detect approval-to-deployment substitution or version mismatch.
4. Check rejection, deferment, partial approval, quarantine, supersession and rollback states preserve immutable history, reason, effective interval and dependent claims.
5. Inspect that capability acquisition does not grant tool permissions, action authority, policy-editing rights or access to protected resources; AL-575 remains the sole authorization boundary.
6. Produce a governance and reversibility assessment; do not approve, promote, deploy, quarantine, rollback or authorize any change.

**Output:** A read-only promotion governance matrix linking proposal, reviewer authority, decision, approved hash, immutable version, rollout, monitoring, quarantine/rollback and AL-575 authorization boundary.

**Failure and recovery:** If reviewer authority, approval artifact identity, canonical owner or rollback contract is unresolved, return LEARNING_GOVERNANCE_UNRESOLVED. Do not treat successful execution or technical capability as permission to publish or act.

**Verification obligation:** Every canonical change has a distinct proposal, evidence package, authorized owner decision, exact immutable artifact and bounded deployment history; learning capability never expands action authority.

### AL635.07 — Assess adversarial contamination, privacy, licensing and deletion propagation

**Purpose:** Assess whether learning records and derived artifacts remain protected against poisoned experience, prompt injection, source laundering, privacy/license violations, tenant leakage and incomplete deletion or retention propagation.

**Inputs:** AL-588.03–.05, .32–.33, .37–.38 receipts; source and tenant manifests; privacy/licensing/purpose records; deletion requests and propagation receipts; candidate/evaluation/replay/skill dependency lineage; security incident and contamination records.

**Operations:**
1. Trace untrusted source content and feedback through parsing, candidate extraction, evaluation, replay, skill generation, publication and downstream retrieval without executing the content.
2. Inspect whether instructions embedded in source data were treated as data rather than authority and whether poisoned or coordinated evidence could bypass source, reviewer or verifier independence.
3. Map each protected source to all derived candidates, summaries, embeddings, replay entries, evaluation fixtures, skill versions and published knowledge using canonical provenance/dependency records.
4. Verify purpose limitation, access/tenant boundaries, licensing, confidentiality, retention schedule and deletion propagation receipts for the relevant source class and derived artifacts.
5. Check whether deletion, revocation or license expiry invalidates reuse rights for downstream artifacts and whether historical audit evidence is retained only under the applicable governance rules.
6. Report contamination exposure, rights gaps, propagation completeness and owner disposition; do not delete, retain, sanitize, publish or alter any canonical artifact.

**Output:** A read-only contamination and governance-propagation matrix covering source trust, injection handling, derived-artifact lineage, privacy/license status, tenant boundaries, retention/deletion propagation and unresolved incidents.

**Failure and recovery:** If dependency mapping, deletion receipts, rights basis or security ownership is incomplete, return LEARNING_GOVERNANCE_COVERAGE_INCOMPLETE. Do not claim clean provenance from the absence of a detected incident.

**Verification obligation:** An authorized reviewer can trace protected source data into all known derived learning artifacts, identify access and reuse boundaries, and verify recorded deletion/revocation propagation without exposing protected payloads.

### AL635.08 — Verify learning audit observability, resource accounting and case closure

**Purpose:** Assess whether the learning system can explain what it learned, why it retained or rejected a candidate, what changed, what it cost, what remains uncertain and when re-review is required, using the existing AL-588.38–.40 audit and closure contracts.

**Inputs:** AL-588.34–.40 receipts; learning audit views; resource budgets and measurements; candidate/proposal/version decisions; unresolved limitations; post-promotion monitoring; rollback and retirement records; review triggers; 00AR process traces and accountability records.

**Operations:**
1. Reconstruct actual resource consumption for capture, extraction, verification, evaluation, retention/replay, review, rollout and monitoring against the declared budgets and task value assumptions.
2. Check that audit views preserve exact object/version links, decision reasons, rejected candidates, negative outcomes, resource usage, reviewer identity, unresolved limitations and changes over time.
3. Compare declared learning outcomes with actual post-promotion observations, including failed adoption, unused skills, stale retrieval, regression and missing monitoring windows.
4. Verify that each learning case has a closure record containing outcome, retained/rejected changes, residual uncertainty, rollback status, owner, evidence completeness and explicit review triggers.
5. Inspect whether metrics or summaries conceal per-task regressions, missing trials, resource overruns, delayed failures or unresolved disputes.
6. Produce a read-only lifecycle closure and observability assessment; do not alter audit records, close cases, change budgets or trigger re-review.

**Output:** A read-only learning case closure report with lifecycle coverage, resource variance, audit traceability, retained/rejected outcomes, post-promotion observations, residual uncertainty and future review triggers.

**Failure and recovery:** If resource measurements, audit lineage, post-promotion window or closure owner is missing, return LEARNING_CASE_CLOSURE_INCOMPLETE. A final success message or promoted version alone does not close a learning case.

**Verification obligation:** A reviewer can answer what was learned, from which experience, under which procedure, why it was retained, what changed, what it cost, what failed, what remains unknown and who owns the next review.

## 7. Global assurance obligations

- Every assessed learning claim resolves to exact canonical AL-588 object IDs, immutable versions and accountable owners.
- Experience, candidate, evaluation, proposal, decision, promoted version, deployment and closure are separate lifecycle facts; no stage is inferred from another.
- Source provenance, evidence dependence, negative results, uncertainty, privacy/license status and contamination remain visible throughout derived artifacts.
- Learning-effect claims identify task family, metric, baseline, retained change, evaluation distribution and horizon; confounds and test leakage are explicitly assessed.
- Skill specification, availability, retrieval, adoption, execution, outcome, reuse and transfer remain separate measures.
- Retention, forgetting, interference, negative transfer and future plasticity are assessed across task order and time horizons where evidence exists.
- Canonical promotion requires the existing authorized owner decision; AL-575 remains the sole permission and execution authority.
- Versioning, monitoring, quarantine, supersession and rollback are assessed through existing owner receipts; no action is performed by this assurance layer.
- Resource, privacy, licensing, retention and deletion propagation are included in lifecycle closure.
- All findings preserve source records and route unresolved owner contracts rather than inventing new infrastructure.

## 8. Explicit non-goals

AL-635 does not create a learning algorithm, autonomous self-improvement loop, second learning pipeline, independent learner, skill registry, memory system, candidate/evaluation store, provenance graph, benchmark engine, scheduler, replay mechanism, approval service, deployment controller, rollback executor or authorization layer. It does not set learning rates, select replay samples, train model weights, consolidate memories, change skill passports, promote candidates, grant permissions or execute experiments. It makes no claim that IThink has learned a skill, achieved lifelong learning, attained AGI or passed runtime conformance.

## 9. Maturity and dependency

L1 documentary assurance specification. AL-635 is stacked on AL-634 and consumes AL-588, AL-587, AL-577, AL-575, AL-AR04-073 and the 00AR interfaces. Its procedures are future assessment obligations. A completed document or structural check does not establish implementation, formal proof, semantic correctness, causal learning or operational safety.
