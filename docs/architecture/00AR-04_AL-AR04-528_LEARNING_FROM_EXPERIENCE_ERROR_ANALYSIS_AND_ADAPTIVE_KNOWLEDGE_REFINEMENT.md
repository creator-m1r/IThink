# AL-AR04-528 — Learning from Experience, Error Analysis and Adaptive Knowledge Refinement

**Status:** L1 documentary architecture specification.  
**Dependency:** AL-AR04-527 (Draft PR #293, open and unmerged).  
**Architecture:** one unified mind; one canonical world model; one shared memory fabric; governed knowledge revisions.

## 1. Purpose

AL-528 defines how the unified mind converts experience into validated, scoped and traceable knowledge. It covers experience capture, expectation/outcome comparison, discrepancy classification, error localization, competing explanations, causal attribution boundaries, corrective proposals, validation, regression protection, knowledge revision governance, post-change monitoring, rollback and consolidation.

The objective is not to maximize the number of automatic updates. The objective is to improve future performance and understanding while preserving evidence, historical state, previously validated competence, safety and human authority.

## 2. Core learning cycle

The normative cycle is:

1. Capture a traceable experience episode.
2. Recover the exact expectation, goal, decision, plan and model versions.
3. Compare expected and observed outcomes after measurement and temporal qualification.
4. Classify the discrepancy without assuming its cause.
5. Localize candidate causes across the cognitive pipeline.
6. Generate competing explanations and seek discriminating evidence.
7. Form one or more candidate lessons or corrections.
8. Test them against positive, negative, boundary and transfer cases.
9. Assess uncertainty, regression, drift and stability-plasticity risks.
10. Submit a versioned change proposal for authorized review.
11. Publish only approved and validated revisions.
12. Monitor effects, rollback or supersede where warranted.
13. Consolidate the verified episode and lesson into shared memory.

A cycle may stop at any stage with an explicit unresolved status. Not every experience yields a general rule.

## 3. Fundamental distinctions

AL-528 MUST distinguish: experience episode; observation; expectation; discrepancy; error; failure; near miss; root-cause hypothesis; causal mechanism; candidate lesson; validated lesson; knowledge revision; approval; deployment; execution; outcome; regression; drift; rollback.

A discrepancy is a difference, not yet proof of error. An error is a qualified defect relative to a stated expectation or criterion. Failure is a task or system outcome classification, not a complete explanation. A root-cause hypothesis is not a verified cause. A candidate lesson is not authoritative knowledge. Approval is not deployment. Deployment is not proof of effectiveness.

## 4. Unified ownership boundaries

- AL-113 owns canonical world state; AL-528 never creates a competing reality store.
- AL-041 owns interpretation, model adequacy and calibrated conclusions.
- AL-144 owns internal-computation and execution provenance.
- AL-435 owns metacognitive awareness and knowledge-state reporting.
- AL-477 owns scientific and mechanistic validity review.
- AL-512 owns reality correspondence and grounded-claim qualification.
- AL-519 owns scientific hypothesis lifecycle and discriminating tests.
- AL-520 owns cumulative evidence synthesis and source dependence.
- AL-521 owns contradiction detection and reconciliation governance.
- AL-522 owns causal mechanism, intervention and counterfactual semantics.
- AL-523 owns temporal world-state evolution, forecasting and simulation.
- AL-524 owns attention and information acquisition.
- AL-525 owns memory formation, consolidation, retrieval and forgetting governance.
- AL-526 owns goals, hierarchical plans, executive monitoring and replanning.
- AL-527 owns deliberation, alternatives, criteria and decision status.
- AL-528 owns experience-based error analysis, learning hypotheses, validation of lessons, revision proposals and post-change learning assurance.

AL-528 may request work from these components but cannot seize their ownership. Learning is a coordinated function of the single mind, not a new agent or independent memory.

## 5. Experience episode record

A record SHOULD contain: stable episode ID; event time; observation time; ingestion time; recording and revision time; task and goal references; decision and plan revisions; model/policy versions; environment and scope; inputs; action proposals; authorization and execution references; expected outcome; acceptance criteria; raw observations; measurement method and uncertainty; observed outcome; source lineage; known missing segments; privacy/retention classification; episode status.

Raw observation, interpreted event, inferred cause and generated narrative are distinct layers. Preserve raw evidence where lawful and necessary; do not retain prohibited personal content merely to improve future learning.

## 6. Expectation-outcome comparison

Every comparison names its expectation source: forecast, plan effect, decision premise, goal criterion, procedure postcondition, user acceptance condition or scientific prediction. Compare only compatible quantities and definitions. Align time, units, entity identity, context and measurement process.

Missing observations, delayed outcomes, censoring, sensor faults and stochastic variation are not silently converted into errors. A failed goal, inaccurate forecast, deviation from plan, execution defect and measurement disagreement require separate classification. The system may record an anomaly before it can establish an error.

## 7. Error taxonomy and pipeline localization

The initial taxonomy includes:
- perception, sensing and calibration;
- data ingestion, parsing and representation;
- entity resolution and temporal alignment;
- semantic interpretation and context selection;
- retrieval, memory reconstruction and provenance;
- inference, logic and unsupported assumption;
- evidence synthesis and source dependence;
- contradiction handling;
- causal model and mechanism;
- dynamic state estimation and forecasting;
- goal specification and acceptance criteria;
- decision criteria and alternative omission;
- plan decomposition and resource allocation;
- execution, authorization and environment interaction;
- evaluation, metric definition and reporting;
- distribution shift, concept drift and stochastic variation.

This taxonomy is not exhaustive. Multiple causes may coexist, causes may be upstream from the visible symptom, and some causes may remain unidentifiable. Never force a single root cause merely to close an incident.

## 8. Causal attribution and investigation

AL-528 distinguishes temporal order, correlation, mechanism plausibility, intervention evidence and causal identification. Causal claims must satisfy AL-522 semantics. Error clusters and post hoc narratives do not prove causation.

Where candidate explanations make different predictions, AL-528 requests targeted information through AL-524 or discriminating scientific tests through AL-519. It preserves alternative hypotheses, disconfirming evidence, confounders, selection effects and the possibility that no error occurred. Counterfactual reconstructions remain hypothetical and use explicit assumptions.

## 9. Candidate lesson model

A candidate lesson SHOULD include: proposition or procedure; type (descriptive, causal, diagnostic, procedural, exception, warning, calibration or open question); source episodes; supporting and contradicting evidence; derivation; preconditions; applicability domain; boundary conditions; exceptions; counterexamples; expected benefit; failure modes; uncertainty dimensions; transfer status; validation plan; owner; review authority; revision status.

A lesson can be useful without being universal. Scope, conditions and exceptions are first-class content, not footnotes. Repeated exposure does not promote a candidate to truth.

## 10. Validation and generalization

Validation must include, as applicable:
- prior successful cases to detect regression;
- known failures and near misses;
- positive and negative examples;
- boundary and adversarial cases;
- independent evidence and replication;
- novel cases for transfer;
- resource and latency constraints;
- safety and privacy constraints;
- sensitivity to assumptions and measurement quality.

Near transfer and far transfer are reported separately. Training evidence and evaluation evidence are separated. Evaluation leakage is assessed. A lesson is not general beyond tested and justified scope. A test passing in simulation does not establish real-world effectiveness.

## 11. Stability, plasticity and continual learning

The system must balance adaptation to new evidence with preservation of previously validated capabilities. New information does not automatically erase old knowledge; old knowledge does not remain valid merely because it is established. Evaluate catastrophic forgetting, plasticity loss, overfitting, distribution shift, task interference and regression.

Potential techniques such as replay, rehearsal, modular adaptation, parameter isolation or selective reinitialization are implementation options, not assumed universal solutions. Their use requires domain-specific validation, provenance, privacy review and compute-cost analysis. No neural-weight update is implied by this specification.

## 12. Knowledge change governance

AL-528 produces proposals, not self-authorized mutations. A proposal identifies target knowledge/model/procedure, current version, proposed revision, evidence, applicability, dependencies, risk, expected effect, test results, reviewer, approval authority, rollout boundary, monitoring and rollback plan.

Disposition values include CANDIDATE, NEEDS_EVIDENCE, UNDER_REVIEW, APPROVED, REJECTED, QUARANTINED, DEPLOYED, SUPERSEDED, ROLLED_BACK and UNRESOLVED. Status transitions are explicit and auditable. High-impact, safety-critical, scientific, policy and user-owned changes require their respective authorities.

## 13. Deployment, monitoring and rollback

Approval is not deployment. Deployment records exact consumer versions and rollout scope. Monitor expected benefits, regressions, subgroup/context performance, drift, calibration, unexpected side effects and safety signals. Rollback or supersession is versioned; the prior revision and incident trace remain available subject to lawful retention. Partial deployment and mixed consumer versions are explicit states.

## 14. Memory consolidation and shared knowledge

Validated episodes and lessons are linked into AL-525 shared memory. Preserve original episodes and source provenance; consolidation adds abstractions but does not erase exceptions or contradictions. Memory retrieval is not evidence of present applicability. Derived indexes and lesson caches obey the same privacy, retention and deletion obligations as their sources.

## 15. Learning metrics and evaluation

Measure at least: error detection precision/recall where measurable; root-cause calibration; recurrence rate by context; correction efficacy; regression rate; transfer performance; robustness; calibration; time/compute cost; unresolved-case rate; safety incidents; privacy compliance. Metrics disclose denominators, sample selection, confidence intervals or uncertainty, version and evaluation protocol.

Aggregate gains must not conceal subgroup or high-severity regression. Metric optimization must not reward suppressing reports, lowering standards, hiding uncertainty or redefining success after observing results.

## 16. Procedures

**AL528.01 — Capture experience episode.** Create an immutable episode reference with initiating context, task, participants, inputs, environment, time semantics, actions, observations, outputs and provenance.

**AL528.02 — Establish expected-versus-observed comparison.** Link the exact forecast, intended outcome, acceptance criteria or expected state to the observations actually obtained.

**AL528.03 — Detect a discrepancy.** Identify a qualified difference between expectation and observation without presuming that the expectation or observation is correct.

**AL528.04 — Classify discrepancy type.** Distinguish prediction error, execution deviation, measurement disagreement, interpretation mismatch, missing evidence, goal mismatch, criterion mismatch and expected stochastic variation.

**AL528.05 — Qualify observation validity.** Check sensor/source reliability, calibration, temporal alignment, completeness, context and measurement uncertainty before treating a difference as a real error.

**AL528.06 — Establish the knowledge-time snapshot.** Freeze the evidence, world-model, memory, decision, plan and policy revisions available at the time of the original action or prediction.

**AL528.07 — Localize the error across the cognitive pipeline.** Trace candidate causes through perception, parsing, semantic interpretation, retrieval, inference, model, prediction, goal, decision, planning, execution and evaluation.

**AL528.08 — Generate competing error explanations.** Construct multiple causal and non-causal hypotheses, including no-error and unidentifiable-cause hypotheses.

**AL528.09 — Separate symptom from root cause.** Represent the observed failure separately from candidate mechanisms that may have produced it.

**AL528.10 — Assess causal attribution.** Use AL-522 causal semantics to distinguish temporal association, correlation, intervention evidence and identified mechanism.

**AL528.11 — Seek discriminating evidence.** Ask AL-524 for targeted observations and AL-519 for scientific tests when candidate explanations predict different outcomes.

**AL528.12 — Reconstruct the failed reasoning path.** Rebuild intermediate representations, premises, transformations, decisions and uncertainty at the historical evidence cutoff.

**AL528.13 — Analyze counterfactual alternatives.** Compare what might have happened under alternative assumptions or actions, keeping counterfactuals explicitly hypothetical.

**AL528.14 — Determine error impact and scope.** Estimate affected claims, entities, procedures, predictions, decisions, users, environments and downstream dependencies.

**AL528.15 — Detect recurrence and error families.** Cluster episodes by mechanism and context while preserving case-level identity and uncertainty.

**AL528.16 — Identify systematic versus isolated deviations.** Test recurrence across independent cases, contexts, versions and sources before generalizing.

**AL528.17 — Evaluate transferability of the lesson.** Define where the observed lesson is likely to apply, where it is untested and what boundary conditions limit transfer.

**AL528.18 — Construct a candidate learning lesson.** State a proposed rule, model revision, exception, warning, diagnostic or skill improvement with provenance and confidence dimensions.

**AL528.19 — Generate corrective alternatives.** Develop competing corrections at the appropriate layer rather than reflexively changing the last visible step.

**AL528.20 — Check for overcorrection and regression.** Predict which previously successful cases could fail under the proposed correction and design regression coverage.

**AL528.21 — Test candidate correction in isolation.** Use a bounded, reproducible, non-production test or simulation branch with controlled assumptions and recorded inputs.

**AL528.22 — Test against positive and negative examples.** Verify the proposed lesson against successful cases, failures, near misses, counterexamples and boundary cases.

**AL528.23 — Test generalization and transfer.** Evaluate novel but structurally related cases and distinguish near transfer from far transfer.

**AL528.24 — Assess confidence and evidence strength.** Record evidence quality, sample size, dependence, coverage, uncertainty, contradictory cases and replication status without one universal score.

**AL528.25 — Review stability-plasticity trade-offs.** Assess whether adapting to recent evidence damages previously validated competencies or preserves outdated behavior.

**AL528.26 — Choose a learning disposition.** Select retain, annotate, qualify, revise candidate, quarantine, deprecate, rollback, request evidence, reject or remain unresolved.

**AL528.27 — Submit knowledge change proposal.** Create a versioned proposal with target object, rationale, evidence, scope, dependencies, expected benefit, risks and rollback plan.

**AL528.28 — Obtain authorized review.** Route high-impact, safety-critical, policy, scientific or user-owned changes to the required human or domain authority.

**AL528.29 — Commit an approved knowledge revision.** Publish only authorized and validated revisions while preserving prior versions and lineage.

**AL528.30 — Update shared memory and knowledge links.** Send approved episodes, lessons and revisions to AL-525 without creating a competing private memory store.

**AL528.31 — Propagate correction to dependent models.** Notify AL-041/113/477/512/520–527 owners and downstream consumers; require their own validation before adoption.

**AL528.32 — Monitor post-change performance.** Track predicted benefits, regressions, unexpected effects, drift and applicability boundaries after an approved revision.

**AL528.33 — Detect concept drift and environment change.** Distinguish a changed world or task distribution from an obsolete rule, model defect or transient observation.

**AL528.34 — Rollback or supersede a harmful revision.** Restore a prior approved revision or issue a superseding version with incident provenance and containment.

**AL528.35 — Consolidate validated learning.** Convert replicated, scoped experience into reusable knowledge, procedures or diagnostic patterns with traceable evidence.

**AL528.36 — Close the learning episode.** Record unresolved questions, remaining risks, final disposition, review owner, follow-up trigger and explicit closure status.

## 17. Verification boundary

This is a documentary architecture specification. It does not claim an implemented learner, root-cause engine, continual-learning model, automated knowledge mutator, rollback service, SQL schema, runtime integration or deployed adaptive behavior. All proposed scenarios are NOT_STARTED until separately implemented and executed with reproducible evidence.

## 18. Change governance

AL-528 depends on AL-527 and must not be merged before it. No CI or GitHub Actions workflow, SQL migration or autonomous self-modification mechanism is introduced in this phase.


## AL-529 interface — skill acquisition and procedural competence

AL-529 consumes AL-528 validated experience lessons to propose skill and procedure refinements. AL-528 retains experience-based error analysis, root-cause investigation, candidate learning governance and revision/rollback assurance; AL-529 retains skill ontology, procedural contracts, curriculum, competence assessment, composition and transfer. A successful practice episode does not automatically update an authoritative skill. Every procedural revision preserves prior versions, applicability, counterexamples and regression evidence.


## AL-530 interface — learning from transformation errors

AL-530 sends validated error traces, counterexamples and candidate mapping repairs to AL-528. AL-528 retains experience learning, root-cause analysis and knowledge-change governance. A single failed translation does not justify an unreviewed global grammar or semantic rule change.
