# AL-AR04-517 — Contextual Explanation Adaptation and Understanding-Driven Refinement Assurance

**Identifier:** AL-AR04-517  
**Title:** Contextual Explanation Adaptation and Understanding-Driven Refinement Assurance  
**Version:** 1.0  
**Date:** 2026-12-23  
**Maturity:** L1 — research-informed architectural specification; no implementation or empirical validation is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Branch:** `al-ar04-517-contextual-explanation-adaptation-understanding-driven-refinement`  
**Dependency:** AL-AR04-516 (PR #282; draft, unmerged), based on AL-515 (PR #281; draft, unmerged).  
**Consumes:** AL-436, AL-435, AL-041, AL-058, AL-080, AL-103, AL-113, AL-144, AL-209, AL-437, AL-477, AL-512–516 and domain-owned assessment/evidence interfaces.

## 1. Purpose

AL-517 specifies how the unified mind can adapt an explanation in response to evidence about a particular person's or system operator's current task understanding, identify the most plausible location and type of a comprehension gap, choose a justified explanatory intervention, and test whether the intervention improved the ability to reason and act correctly.

The target is not a permanent psychological profile and not a universal learner score. The target is a **task-, concept-, context- and time-bounded understanding evidence state**. It records what has and has not been demonstrated under stated conditions, what remains uncertain, and what evidence would discriminate competing explanations of a difficulty.

AL-517 does not define truth, generate canonical domain knowledge, decide whether a scientific theory is true, or own the general understanding model. It consumes verified knowledge and explanation packages, then orchestrates a controlled explanatory refinement cycle.

## 2. Governing distinction

Four independent questions MUST remain separate:

1. **Knowledge validity:** Is the domain claim supported, appropriately qualified and applicable? Owner: domain/evidence authorities (AL-041, AL-435, AL-477, AL-512 and relevant specialists).
2. **Explanation adequacy:** Does the explanation meet the declared explanatory obligations? Owner: AL-515.
3. **Presentation organization:** Is the selected sequence and disclosure path valid and reconstructible? Owner: AL-516.
4. **Learner understanding evidence:** What can the recipient currently interpret, explain, predict, transfer, diagnose or perform under specified conditions? Owner: AL-436 and authorized assessment owners; AL-517 coordinates evidence collection and adaptation.

A learner's agreement, confidence, fluency, response speed, repetition of wording or subjective satisfaction alone MUST NOT be treated as proof of understanding. A correct answer alone MUST NOT prove a complete mental model. A failed answer alone MUST NOT prove absence of knowledge.

## 3. Architectural boundary and non-duplication

| Existing owner | Owns | AL-517 relationship |
|---|---|---|
| AL-436 | Integrated meaning, situation model, operational understanding evaluation | Consumes its authorized evaluation and semantic-gap interfaces; does not create a second understanding engine |
| AL-435 / AL-041 | Epistemic self-state, evidence quality, model adequacy and scientific applicability | Consumes epistemic status and domain validity; learner difficulty cannot modify truth status |
| AL-515 | Explanatory obligations, adequacy dossier and reconstructibility | Consumes accepted or explicitly provisional explanation package; does not re-score adequacy |
| AL-516 | Typed dependency graph, ordering, progressive disclosure and re-entry | Requests valid alternate routes/layers; does not reorder dependencies itself |
| AL-209 | Representation switching and semantic preservation | Consumes authorized alternative representations and round-trip receipts |
| AL-437 | Abstraction hierarchy, generalization and transfer | Consumes concept levels and transfer constraints; does not invent abstractions |
| AL-144 | Actual internal computation, action and decision provenance | Records actual adaptation decision trace; AL-517 does not fabricate runtime events |
| AL-103 / AL-113 | Language grounding, shared reference, context and world state | Consumes grounded terms and task context |
| AL-512 / 513 / 514 | Claim-evidence qualification, representation correspondence, contextual property significance | Consumes verified claims, correspondences and context-scoped relevance |
| Domain and assessment owners | Valid task items, rubrics, reference solutions, safety policy and scoring | Supply approved instruments and answer keys; AL-517 cannot self-certify them |
| AL-058 / AL-080 | Retention and completion/acceptance rules | Supplies obligations and completion authority; no new completion authority |
| AL-419 / 420 / 237 | Attention, arbitration and resource allocation | AL-517 emits a bounded recommendation, not an attention or resource command |

Missing owner receipts remain UNKNOWN, NOT_ASSESSED or BLOCKED. They are never replaced with an AL-517 guess.

## 4. Definitions

1. **Recipient:** person or authorized agent for whom an explanation is presented; the term does not imply a stored identity profile.
2. **Understanding target:** a precisely scoped concept, relation, mechanism, procedure, model or task capability.
3. **Task envelope:** declared goal, domain, context, constraints, risk class, time horizon and success criteria.
4. **Understanding evidence:** observable response or action relevant to the target, with task, condition, provenance and scoring authority.
5. **Understanding state:** current bounded record of demonstrated, contradicted, uncertain and unassessed capabilities; not a claim about a person's total mental state.
6. **Evidence item:** a response, explanation, prediction, derivation, diagnostic act, transfer performance or other authorized observation.
7. **Evidence condition:** the wording, representation, available tools, hints, time, environment, language and support under which evidence was produced.
8. **Misconception hypothesis:** a candidate explanatory account of a recurring incorrect interpretation or reasoning pattern; provisional until discriminated by evidence.
9. **Knowledge gap:** an unestablished prerequisite, concept, relation, procedure or evidence link.
10. **Semantic gap:** a failure to ground or distinguish a term, referent, category, quantifier or proposition.
11. **Relational gap:** inability to represent a required relation among otherwise recognized entities or concepts.
12. **Causal-model gap:** an unsupported or incorrect account of causal direction, mechanism, feedback or intervention.
13. **Procedural gap:** inability to select, order or execute valid operations under stated preconditions.
14. **Representational gap:** difficulty interpreting a particular notation, diagram, verbal form, equation, code or physical representation.
15. **Transfer gap:** inability to apply a principle to a new case within the principle's validity conditions.
16. **Retrieval gap:** failure to retrieve a known item under current conditions; not equivalent to absence of knowledge.
17. **Execution slip:** an isolated performance error compatible with otherwise demonstrated knowledge; must not be assumed without evidence.
18. **Misconception:** a stable or recurring incorrect model supported by multiple diagnostic observations; never a label for a person.
19. **Alternative explanation:** a competing account of the observed difficulty, such as ambiguous task wording, missing data, language mismatch, fatigue, tool failure, inaccessible notation or prerequisite absence.
20. **Diagnostic probe:** a deliberately selected task designed to distinguish among candidate gap hypotheses.
21. **Explanatory intervention:** a bounded change in example, representation, sequence, granularity, analogy, derivation, demonstration, contrast or guided practice.
22. **Intervention contract:** a record of target gap, rationale, expected observable change, risks, source package and stopping rule.
23. **Response evidence:** the recipient's observable response to the intervention; not automatically a learning gain.
24. **Transfer evidence:** performance on a novel but validity-matched task that tests whether the relation or principle can be used beyond the exact demonstration.
25. **Retention evidence:** later performance after a declared interval; not inferred from immediate success.
26. **Metacognitive report:** recipient's own account of confidence, uncertainty or perceived strategy; useful evidence about self-monitoring, not a substitute for performance evidence.
27. **Support level:** amount and type of hint, cue, scaffold, worked example or external aid available during a task.
28. **Assistance dependency:** performance that succeeds only while a particular hint or scaffold is present.
29. **Understanding update:** revision to the bounded evidence state after new observations and review.
30. **Refinement cycle:** diagnose → select intervention → present → observe → evaluate → update or escalate.
31. **Non-understanding:** a scoped finding that a capability has not yet been demonstrated under specified tests; not a global assertion.
32. **False mastery:** a positive mastery decision unsupported by sufficient independent evidence.
33. **False deficit:** a negative mastery decision caused by invalid task, access, language, tool or context conditions.
34. **Evidence sufficiency:** adequacy of the observations for the specific inference and decision, as judged by the assessment owner.
35. **Calibration:** correspondence between confidence reports and observed performance over repeated suitable cases.
36. **Instructional side effect:** confusion, overload, false analogy, dependence, unsafe action or misconception introduced by an intervention.
37. **Semantic fidelity:** preservation of claim meaning, modality, conditions, units, scope, exceptions and uncertainty across adapted presentations.
38. **Adaptation scope:** the exact target and conditions within which an intervention is permitted.
39. **Learning trajectory:** time-ordered, task-scoped evidence changes; not an assumed monotonic score.
40. **Exit criterion:** declared evidence required to stop, continue, revert or refer the refinement cycle.

## 5. Data contracts

### 5.1 Understanding Evidence Record (UER)

`uer_id, recipient_pseudonymous_ref, target_ref, task_envelope_ref, evidence_type, response_ref, rubric_ref, observed_result, evidence_condition_ref, support_level, timestamp, assessor_ref, validity_status, confidence_status, source_revision, retention_policy_ref`.

The recipient reference MUST be purpose-limited and pseudonymous where identity is not operationally required. Sensitive personal attributes, inferred diagnoses, emotional labels or unrelated behavioral profiles MUST NOT be collected as proxies for understanding.

### 5.2 Bounded Understanding State (BUS)

`bus_id, recipient_ref, target_ref, task_scope, context_snapshot_ref, demonstrated_capabilities[], unverified_capabilities[], contradicted_hypotheses[], unresolved_gaps[], evidence_refs[], support_dependencies[], validity_conditions[], expiry_or_review_condition, status`.

BUS records claims about demonstrated capability under conditions, not hidden mental contents. Each positive or negative inference must link to evidence and its assessment authority.

### 5.3 Gap Hypothesis Record (GHR)

`ghr_id, target_ref, gap_class, candidate_explanation, supporting_evidence[], contradicting_evidence[], alternative_hypotheses[], discriminating_probe_refs[], owner_ref, probability_or_status_ref, scope, validity_conditions, status`.

Where no defensible probability model exists, use qualitative states (SUPPORTED, PLAUSIBLE, WEAK, CONTRADICTED, UNKNOWN); do not manufacture numerical confidence.

### 5.4 Diagnostic Probe Contract (DPC)

`dpc_id, target_ref, hypotheses_discriminated[], task_ref, expected_observable_patterns[], rubric_ref, accessibility_requirements[], allowed_support[], risk_class, domain_validation_ref, stop_condition, status`.

### 5.5 Explanatory Intervention Contract (EIC)

`eic_id, target_gap_ref, explanation_package_ref, presentation_plan_ref, representation_route_ref, intervention_type, rationale, expected_observable_change, semantic_fidelity_receipt, prerequisite_receipts[], risk_controls[], comparison_task_ref, support_schedule, rollback_route, stop_condition, status`.

### 5.6 Refinement Outcome Record (ROR)

`ror_id, intervention_ref, pre_intervention_evidence[], post_intervention_evidence[], comparison_conditions, immediate_outcome, transfer_outcome, delayed_outcome, support_dependency, side_effects[], validity_review_ref, assessor_ref, status`.

### 5.7 Adaptation Decision Trace (ADT)

`adt_id, input_state_refs[], candidate_hypotheses[], candidate_interventions[], rejected_options[], selection_basis, owner_receipts[], constraints_checked[], decision, expected_outcome, actual_outcome_ref, revision, replay_ref`.

No data contract permits modification of canonical domain knowledge or deletion of earlier evidence. Corrections supersede records with provenance.

## 6. Gap taxonomy and differential diagnosis

The system MUST distinguish at least the following candidate causes of difficulty:

- term or referent not grounded;
- concept/category boundary confusion;
- missing prerequisite knowledge;
- entity recognized but relation not understood;
- directionality or role reversal;
- causal relation confused with correlation or temporal sequence;
- mechanism incomplete or missing intermediate step;
- condition, quantifier, unit or scope misunderstood;
- procedure or precondition misapplied;
- symbol, diagram, equation or code notation inaccessible;
- example overgeneralized beyond its validity domain;
- counterexample or exception not integrated;
- source evidence or uncertainty misunderstood;
- retrieval failure or memory interference;
- execution slip or transcription error;
- task ambiguity, missing information or defective rubric;
- language or translation mismatch;
- tool, interface or environmental failure;
- insufficient practice or unstable transfer;
- assistance dependency;
- conflicting prior model or competing explanation;
- overload or pacing mismatch, where supported by observable task evidence;
- unclassified / insufficient evidence.

No single incorrect answer uniquely identifies a misconception. The system MUST retain multiple live hypotheses when observations are compatible with more than one cause.

## 7. Evidence model and inference restrictions

Evidence must be interpreted relative to target, task, conditions and support. A response is not a context-free measurement of understanding.

The following evidence forms can contribute, subject to domain rubric:
- recognition and discrimination;
- explanation in the recipient's own words;
- prediction before observing the outcome;
- derivation or reconstruction of a relation;
- diagnosis of a deliberately introduced error;
- comparison of competing explanations;
- application to a new case;
- performance with changed surface features;
- independent performance after hints are removed;
- delayed retrieval and transfer;
- explanation of limits and counterexamples;
- metacognitive confidence and uncertainty report.

Evidence is stronger when multiple task forms converge and plausible alternative causes have been controlled. Repeating the same item, asking for verbal agreement, or requesting a paraphrase copied from the explanation is insufficient on its own.

Assessment confidence MUST be calibrated by the instrument's validation status and the number, diversity and independence of observations. If the rubric is unvalidated, the result remains provisional. A task may test several prerequisites simultaneously; a wrong final answer must not be assigned to one skill without step-level evidence or a discriminating probe.

## 8. Refinement loop

1. Pin the target, task envelope, context and valid explanation package.
2. Collect or import permitted evidence with its exact conditions.
3. Check evidence validity, accessibility, ambiguity and assessment provenance.
4. Compare the observed response with expected patterns from the authorized rubric.
5. Generate candidate gap hypotheses, including non-cognitive and task-defect alternatives.
6. Identify what observation would distinguish the leading hypotheses.
7. Select or request a validated diagnostic probe; do not over-test.
8. Update the bounded understanding state with uncertainty preserved.
9. Select an intervention that targets the diagnosed gap and preserves the canonical knowledge.
10. Verify that intervention content is supported, appropriate and semantically faithful.
11. Present using AL-516's valid ordering and AL-209's authorized representation route.
12. Observe response under recorded support conditions.
13. Assess immediate performance and, where relevant, independent transfer.
14. Check for newly introduced errors, false analogy, overload and assistance dependency.
15. Update evidence state; retain prior versions and rejected hypotheses.
16. Stop, continue, revert, escalate to human/domain expert, or mark not assessed according to explicit criteria.

The loop is evidence-driven, not a compulsory endless optimization cycle.

## 9. Intervention selection policy

Candidate interventions may include:
- clarify a term or referent;
- expose a missing prerequisite;
- contrast two easily confused concepts;
- change from verbal to diagrammatic, symbolic, mathematical, physical or code representation;
- use a worked example with explicit reasoning steps;
- use a partially completed example and gradually remove support;
- provide a counterexample or boundary case;
- make causal intermediates explicit;
- show a prediction followed by observation;
- ask the recipient to reconstruct a relation;
- compare competing models against the same evidence;
- provide a new transfer task;
- change pacing or segment size;
- request a learner-generated example and test its validity;
- return to source evidence or a domain expert.

Selection MUST be tied to a specific gap hypothesis and expected observable pattern. A different wording is not automatically a different intervention. Analogies must include mapping, non-mapping and breakdown conditions. Worked solutions must distinguish given facts, assumptions, transformations and conclusions. No intervention may hide uncertainty, strengthen claim modality or erase a counterexample.

The system should prefer the least intrusive intervention that discriminates or addresses the diagnosed gap, but not at the cost of omitting required reasoning or safety information.

## 10. Outcome interpretation

Possible outcomes:
- **SUPPORTED_IMPROVEMENT:** relevant independent evidence improved under comparable conditions.
- **PARTIAL_IMPROVEMENT:** some target capabilities improved; named gaps remain.
- **NO_DEMONSTRATED_CHANGE:** available evidence does not establish improvement.
- **ADVERSE_EFFECT:** intervention introduced confusion, false generalization, overload, unsafe interpretation or another material side effect.
- **INCONCLUSIVE:** task or evidence conditions prevent a valid comparison.
- **TRANSFER_NOT_DEMONSTRATED:** immediate task success did not generalize to a valid new case.
- **SUPPORT_DEPENDENT:** success remains dependent on hints or scaffolding.
- **STALE:** evidence or context is no longer applicable.
- **NOT_ASSESSED:** no valid outcome assessment exists.

A successful immediate response must not be reported as durable mastery. Improvement on a rehearsed item must not be reported as transfer. A lack of improvement does not prove that the recipient is incapable; it may indicate a wrong diagnosis, poor intervention, invalid task or insufficient evidence.

## 11. Procedures

1. **AL517.01 Register refinement request.** Capture target, intended task, context, recipient reference, risk and authorized purpose. Reject unscoped requests.
2. **AL517.02 Pin knowledge and explanation revisions.** Resolve canonical claims, EAD and presentation plan to immutable revisions.
3. **AL517.03 Define capability target.** Express the desired capability as observable interpretation, reasoning, prediction, transfer or performance.
4. **AL517.04 Register task envelope.** Record domain, context, conditions, tools, constraints, time horizon and success criteria.
5. **AL517.05 Import prior evidence.** Retrieve only permitted, relevant evidence and its conditions; do not infer missing history.
6. **AL517.06 Validate evidence provenance.** Verify source, assessor, rubric, version and collection conditions.
7. **AL517.07 Validate task and rubric.** Check ambiguity, correctness, accessibility, domain validity and risk.
8. **AL517.08 Normalize evidence conditions.** Make support, language, representation, hints and environmental differences explicit.
9. **AL517.09 Map response to target capabilities.** Use authorized skill/concept mapping; retain multi-skill ambiguity.
10. **AL517.10 Classify observed response.** Separate correct, partial, unsupported, contradictory, missing and unscorable components.
11. **AL517.11 Generate gap hypotheses.** Create candidate semantic, relational, causal, procedural, representational, transfer, retrieval or alternative hypotheses.
12. **AL517.12 Generate non-understanding alternatives.** Check task defect, access, language, tool failure, missing data and execution slip.
13. **AL517.13 Register evidence for and against.** Attach supporting, contradicting and neutral observations to each hypothesis.
14. **AL517.14 Detect underdetermination.** Preserve multiple plausible hypotheses when the evidence cannot discriminate them.
15. **AL517.15 Select discriminating probe.** Request a validated task that separates candidate hypotheses with minimal unnecessary burden.
16. **AL517.16 Validate probe safety and fairness.** Check accessibility, domain policy, expected answer and risk before use.
17. **AL517.17 Evaluate probe result.** Apply authorized rubric and record exact conditions; no ad hoc score changes.
18. **AL517.18 Update bounded understanding state.** Revise only target-scoped capability claims and preserve uncertainty.
19. **AL517.19 Identify target dependency.** Trace the gap to prerequisite concepts, relations, representations or procedures using owner interfaces.
20. **AL517.20 Request intervention candidates.** Enumerate explanation forms and routes owned by AL-209/516/domain systems.
21. **AL517.21 Match intervention to hypothesis.** Record why the selected intervention is expected to change a discriminating observable.
22. **AL517.22 Validate semantic fidelity.** Compare claim modality, polarity, units, quantifiers, conditions, exceptions and uncertainty with canonical source.
23. **AL517.23 Validate analogy and example boundaries.** Record mapping, non-mapping and breakdown conditions; reject misleading analogy.
24. **AL517.24 Build intervention contract.** Pin package, target gap, expected result, support, risk controls, rollback and stop condition.
25. **AL517.25 Present adapted explanation.** Use approved AL-516 ordering and AL-209 representation; record actual delivered revision.
26. **AL517.26 Collect immediate response evidence.** Capture response without treating agreement or fluency as mastery.
27. **AL517.27 Assess independent performance.** Where safe and appropriate, reduce or remove support and use a distinct task.
28. **AL517.28 Assess transfer and retention.** Schedule validity-matched novel or delayed tasks where the target requires transfer or durable learning.
29. **AL517.29 Evaluate side effects and outcome.** Detect new misconceptions, false mastery, dependence, overload and invalid comparisons.
30. **AL517.30 Update trajectory and decide next action.** Stop, continue, revert, refer, or mark inconclusive; append evidence and decision trace.
31. **AL517.31 Detect contradictory evidence.** Preserve conflicting observations and request owner review rather than averaging away contradictions.
32. **AL517.32 Calibrate confidence.** Compare confidence reports with suitable observed performance over time; do not infer from a single event.
33. **AL517.33 Handle forgetting and context change.** Mark old evidence as time/context bounded; do not erase it or assume monotonic decline.
34. **AL517.34 Handle language and accessibility variation.** Distinguish concept difficulty from language, modality or access barriers using valid alternate forms.
35. **AL517.35 Escalate unresolved diagnosis.** Route to a human educator, domain expert or assessor when evidence is ambiguous, high-risk or outside authority.
36. **AL517.36 Invalidate stale refinement.** Reassess when canonical knowledge, task, context, rubric or intervention revisions change.

## 12. Assurance states

- **PASS:** specified adaptation and evidence checks passed for the exact target and context.
- **CONDITIONAL:** adaptation is allowed with explicit limitations, support or human review.
- **BLOCKED:** required knowledge, rubric, owner receipt, accessibility control or safety condition is missing.
- **INVALID:** intervention distorts canonical meaning or evidence inference is invalid.
- **INCONCLUSIVE:** evidence cannot distinguish candidate explanations or compare outcomes.
- **NOT_ASSESSED:** no valid assessment has been performed.
- **UNKNOWN:** relevant state cannot be determined from available records.
- **STALE:** a source, task, context, rubric or evidence condition changed.
- **ADVERSE_EFFECT:** intervention introduced a material negative effect requiring rollback or review.

These states apply to a scoped record, never to the worth, intelligence or identity of a recipient.

## 13. Worked example: understanding a bearing's thermal behavior

Target: explain and predict how bearing speed, load, lubrication and heat removal affect operating temperature and service life for a specified spindle duty cycle.

Observed evidence: the learner correctly names speed and temperature but predicts that increasing speed always decreases temperature because "friction time is shorter." This response may reflect a causal-model gap, a mistaken proportional rule, confusion between instantaneous power and duration, or an ambiguous question.

AL-517 must not immediately label the learner as holding a misconception. It creates competing hypotheses and selects a discriminating probe: compare two operating conditions with known frictional power and duty duration, ask for a prediction, and require the reasoning chain. The domain model and measurement conditions must be independently validated.

If the learner understands the entities but not the power/energy distinction, an intervention may contrast power, accumulated heat, heat transfer and steady-state temperature using a diagram and a worked calculation. The adapted explanation must preserve model assumptions and applicability limits. The learner then predicts a new case with changed speed and cooling, explains the mechanism, and identifies when the model would not apply.

Success is not "the learner repeats that speed increases heat." Success requires a correct conditional model, independent prediction and appropriate recognition of limitations. If the evidence remains ambiguous, the state stays INCONCLUSIVE.

## 14. Safety, privacy and governance

- Do not infer medical, psychological, cognitive-disability or personality diagnoses from learning errors.
- Do not use protected or unrelated personal attributes to select explanations.
- Do not store sensitive data unless a separate authorized governance basis explicitly permits it; minimize and purpose-limit all evidence.
- Do not use learner modeling to rank human worth, gate unrelated opportunities or make high-stakes decisions without validated instruments and human oversight.
- For medicine, engineering safety, legal or other high-risk domains, the domain owner controls competency criteria, permitted practice and escalation.
- A learner's performance must not be used to change the truth status of a scientific claim.
- Adaptation logs must preserve the exact explanation delivered, its source revisions and the observed evidence, with appropriate access and retention controls.

## 15. Acceptance criteria

An AL-517 refinement cycle is acceptable only if:
- target capability and task envelope are explicit;
- knowledge and explanation source revisions are pinned;
- evidence includes collection conditions and authorized rubric;
- alternative causes of failure are considered;
- multiple hypotheses remain live when evidence is underdetermined;
- diagnostic probes are valid, safe and discriminating;
- intervention rationale is linked to a specific gap hypothesis;
- canonical claim meaning and epistemic status remain unchanged;
- the actual delivered representation and sequence are recorded;
- immediate performance is distinguished from independent transfer and delayed retention;
- assistance dependency and adverse effects are checked where relevant;
- the outcome state does not overclaim mastery or learning gain;
- records remain traceable, purpose-limited and correctable through versioning;
- unresolved/high-risk cases can be escalated to authorized humans.

## 16. Explicit non-goals

AL-517 does not implement a general psychological model, diagnose clinical conditions, infer emotions from text, create a universal intelligence score, define canonical truth, generate domain assessments without validation, autonomously certify professional competence, control attention or resources, modify model weights, rewrite canonical knowledge, or replace human educators and domain experts.

## 17. Maturity and verification boundary

This is an L1 documentary architecture specification. The 100 invariants and 72 scenarios are proposed assurance obligations, not evidence of runtime correctness. No learner study, model benchmark, SQL execution, runtime integration, clinical validation, physical experiment, CI or GitHub Actions validation is claimed or introduced.


## AL-518 interface — transfer and counterfactual probes

AL-517 owns evidence-driven diagnosis and explanatory refinement. AL-518 requests transfer and counterfactual probes as target-specific assessment tasks, and returns their task envelope, support conditions, mapping receipt, model assumptions and outcomes to AL-517/AL-436. Failure to transfer MUST be routed as a candidate gap with alternatives (retrieval, mapping, prerequisite, mechanism, language, tool or task defect); it is not automatically a misconception. AL-518 does not duplicate AL-517's refinement loop.
