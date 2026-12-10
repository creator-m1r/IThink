# AL-AR04-104 — Unified Teaching, Explanation, Instruction Following & Knowledge Transmission Governance

**Document class:** AL-AR04 / substrate-independent cognitive algorithm specification  
**Версия (Version):** 1.1  
**Статус (Status):** Research-to-engineering specification; empirical findings, operational interpretations, and engineering hypotheses are explicitly separated.  
**История версии:** 1.0 — исходная спецификация (24 алгоритма); 1.1 — слияние с локальной редакцией v1.0: добавлено приложение 43 с шестью сохранёнными процедурами и уникальными источниками, номера разделов 1–42 не изменены.  
**Predecessors:** AL-AR04-097 (evidence integration), AL-AR04-098 (concept formation), AL-AR04-099 (analogical mapping), AL-AR04-100 (causal explanation and counterfactuals), AL-AR04-101 (causal planning and action selection), AL-AR04-102 (social cognition and joint coordination), AL-AR04-103 (communication, language grounding and meaning negotiation).  
**Next:** AL-AR04-105 — Unified Metacognition, Self-Monitoring, Confidence Calibration & Cognitive Control Governance.

---

## 1. Purpose

This specification describes teaching, instruction following, explanation, guided practice, learning assessment, and knowledge transmission as observable and testable procedures. Its purpose is not to imitate the biological tissue, chemistry, anatomy, or physical implementation of a human or animal brain. Its purpose is to identify functional operations supported by behavioral, developmental, comparative, neural, intervention, longitudinal, and computational evidence, then express those operations as portable algorithms.

The same functional contract may be implemented by a human learner, an animal-learning research model, a robot, a conventional program, a distributed computer, or a hybrid system. The implementation is allowed to differ radically across substrates. Portability means preservation of inputs, state transitions, decision conditions, outputs, feedback, uncertainty, and verification obligations—not biological equivalence.

The central learning-and-transmission loop is:

`learning objective → learner-state estimate → prerequisite analysis → teaching strategy → explanation/demonstration → learner reconstruction → attempt → feedback → practice → delayed retrieval → transfer test → retention estimate → revision`

A complementary transmission loop is:

`knowledge representation → reproducible procedure → learner-specific encoding → independent reconstruction → execution evidence → correction → durable record → next learner`

The system MUST distinguish at least four participants or roles, which may be occupied by the same agent at different times:

1. **Knowledge source:** a person, animal, document, instrument, environment, dataset, or model from which information is acquired.
2. **Teacher/instructor:** an agent or process that changes the learner's information environment in a way that may facilitate acquisition.
3. **Learner:** an agent whose knowledge, skill, policy, or predictive model may change.
4. **Evaluator:** an agent or procedure that tests whether the claimed learning outcome is supported by evidence.

Role identity does not establish competence, honesty, intention, authority, or correctness. A teacher can be mistaken; a learner can succeed without an intentional teacher; an evaluator can use a defective test; and an apparently successful demonstration can conceal memorization, cue dependence, or luck.

## 2. Scope and non-goals

Included:

- learning from explicit instruction, explanation, demonstration, observation, imitation, emulation, exploration, guided practice, feedback, and independent experimentation;
- acquisition of declarative knowledge, concepts, procedures, motor skills, relational structures, strategies, norms, and problem-solving policies;
- learner-state estimation: prior knowledge, skill, uncertainty, misconceptions, attention, motivation, constraints, accessibility, and available resources;
- prerequisite graphs and ordering of learning objectives;
- task decomposition, worked examples, fading of assistance, scaffolding, hints, prompts, and feedback;
- learner questions, clarification, error reporting, and active information seeking;
- retrieval practice, spaced practice, interleaving, varied practice, and durable retention assessment;
- near transfer, far transfer, generalization, negative transfer, and boundary detection;
- teaching effectiveness, teacher adaptation, and evidence about whether a learner has acquired a capability;
- social learning across individuals, groups, species, and generations;
- peer learning, apprenticeship, cultural transmission, imitation, emulation, and teaching by demonstration;
- knowledge provenance, versioning, correction, replication, and protection against misinformation;
- safety, consent, autonomy, privacy, accessibility, and misuse prevention in teaching systems;
- substrate-independent execution and evaluation on people, animals under ethical research protocols, robots, and computers.

Not claimed:

- that all information transfer is teaching;
- that every behavior which improves another individual's learning is intentional instruction;
- that successful imitation proves understanding of causal structure;
- that fluent explanation proves knowledge;
- that immediate performance improvement proves durable learning;
- that recall alone proves conceptual understanding;
- that one training task establishes general intelligence;
- that a neural activation pattern uniquely identifies a complete learning algorithm;
- that a computational implementation of a learning procedure is conscious;
- that similar behavior across species proves identical internal mechanisms;
- that human educational findings transfer unchanged to other species, ages, cultures, domains, or machine substrates.

## 3. Evidence discipline and levels of inference

Every scientific claim, algorithmic assumption, and implementation result MUST be assigned an evidence class. Multiple classes may support one claim, but evidence from one class MUST NOT be silently promoted into another.

- **E0 — raw observation:** stimulus, signal, movement, response, latency, error, choice, physiological trace, or recorded action.
- **E1 — operational annotation:** reproducible labels, task boundaries, action coding, response scoring, or event segmentation under a documented protocol.
- **E2 — behavioral inference:** a hypothesis about discrimination, learning, imitation, instruction following, retention, transfer, or teaching function.
- **E3 — developmental/comparative inference:** differences across age, learning history, ecological niche, population, or species.
- **E4 — intervention/lesion/perturbation:** causal evidence from controlled manipulation, lesion, stimulation, deprivation, training, or experimental condition; confounds and ethical limits remain explicit.
- **E5 — neural measurement:** electrophysiology, EEG/MEG, fMRI, intracranial recording, imaging, or other neural observation. Neural correlation alone is not an executable algorithm.
- **E6 — computational model:** a formal or executable account with predictions compared against empirical data.
- **E7 — replication and robustness:** independent reproduction, preregistered tests where applicable, cross-task evaluation, cross-population evaluation, and transfer beyond the original paradigm.
- **E8 — field/ecological validation:** performance in naturalistic or operational environments where context, social structure, motivation, and constraints differ from laboratory tasks.

Each result MUST include: population/species, age or developmental stage when relevant, task, setting, sample and exclusions where available, operational definition, controls, outcome measure, uncertainty, replication status, and known limitations. Missing metadata MUST be represented as missing, not guessed.

A behavioral similarity across species supports a functional comparison only at the level actually tested. A neural similarity may motivate a mechanism hypothesis but does not establish the same representational format. A computer passing a behavioral benchmark supports a bounded functional claim, not a claim that it learned through the same biological mechanism.

## 4. Core operational distinctions

1. **Information exposure vs. learning:** receiving a signal or seeing a demonstration is not evidence that a persistent capability changed.
2. **Learning vs. performance:** observed performance depends on acquired capability plus current attention, motivation, fatigue, stress, context, access, and measurement conditions.
3. **Recall vs. understanding:** retrieval of a label or sequence does not by itself establish relational, causal, or conceptual knowledge.
4. **Understanding vs. execution:** a learner may describe a procedure but fail to execute it; execution may also succeed through memorized cues without a robust model.
5. **Imitation vs. emulation:** reproducing observed actions differs from reproducing an outcome by another method.
6. **Surface copying vs. causal acquisition:** matching visible steps does not prove acquisition of the constraints or mechanism that make the procedure work.
7. **Demonstration vs. explicit instruction:** showing an action and communicating a rule are distinct information channels.
8. **Teaching vs. social learning:** the learner can acquire information from another agent without that agent modifying behavior to facilitate learning.
9. **Teaching function vs. teaching intention:** a behavior may facilitate learning without evidence that the actor represents the learner's knowledge or intends to teach.
10. **Immediate gain vs. durable retention:** performance immediately after instruction may decay or depend on temporary cues.
11. **Near transfer vs. far transfer:** transfer distance is multidimensional; it MUST be described by task, context, time, modality, social setting, and structural change rather than one vague label.
12. **Generalization vs. overgeneralization:** useful invariants must be separated from features that only happened to co-occur in training examples.
13. **Confidence vs. competence:** confidence reports and fluent responses are observations, not proof of correct knowledge.
14. **Teacher belief vs. learner state:** the teacher's estimate of learner understanding is a hypothesis, not a direct measurement.
15. **Instruction following vs. instruction legitimacy:** understanding an instruction does not authorize or require executing it.
16. **Correction vs. humiliation/coercion:** feedback should identify a mismatch and support repair without degrading or manipulating the learner.
17. **Knowledge transmission vs. copying:** a transmitted capability should be reconstructible and usable, not merely represented as a copied sequence.
18. **Source authority vs. source reliability:** status, confidence, popularity, and institutional position do not substitute for evidence.
19. **Learning objective vs. proxy metric:** optimizing a score can damage the intended capability if the score is incomplete or gameable.
20. **Competence estimate vs. certification:** a bounded estimate under specified conditions is not a universal guarantee.

## 5. Portable data model

All records MUST be versioned. Evidence and execution events are append-only. A changed estimate creates a new revision linked to the prior version; no procedure may silently overwrite the only record of an earlier learner state or teaching decision.

### 5.1 LearningObjective
- objective_id, version, domain, capability_type, target_behavior_or_knowledge;
- required_conditions, acceptable_variants, excluded_shortcuts;
- observable_success_criteria, failure_criteria, uncertainty_tolerance;
- prerequisite_objectives, intended_transfer_scope, retention_horizon;
- safety_class, authorization_requirements, accessibility_requirements;
- author, evidence_refs, approval_state, revision_history.

### 5.2 LearnerProfile
- learner_id_or_pseudonym, profile_version, substrate_type, age_or_stage_if_appropriate;
- available_sensors_and_channels, motor_or_execution_capabilities;
- language_or_symbol_systems, accessibility_constraints;
- task_history_refs, consent_and_privacy_state;
- known_resource_limits, environmental_constraints;
- profile_confidence, missing_fields, expiration_conditions.

Sensitive personal data MUST be minimized. A profile MUST NOT infer protected or sensitive traits when they are not necessary for the learning task.

### 5.3 PriorKnowledgeEstimate
- estimate_id, learner_ref, domain, concept_or_skill_refs;
- demonstrated_capabilities, untested_capabilities, likely_gaps;
- misconceptions_as_hypotheses, confidence_by_claim;
- supporting_attempts, source_refs, assessment_conditions;
- alternative_explanations, validity_interval, revision_reason.

### 5.4 LearnerStateSnapshot
- snapshot_id, learner_ref, timestamp, current_goal;
- attention_indicators, engagement_observations, motivation_report_if_available;
- uncertainty_estimates, fatigue_or_load_indicators_if ethically collected;
- environmental_state, available_tools, communication_access;
- current_performance, recent_errors, assistance_level;
- measurement_confounds, confidence, missingness.

The system MUST NOT treat internal states such as attention, motivation, or confidence as directly observed unless a valid measurement method exists. Behavioral proxies and self-reports MUST retain their measurement labels.

### 5.5 PrerequisiteGraph
- graph_id, nodes, directed_dependency_edges, edge_type;
- evidence_for_dependency, confidence, alternative_orders;
- prerequisite_strength, optional_vs_required status;
- cycle_detection_result, unresolved_dependencies;
- domain_version, reviewer, update_history.

A prerequisite edge is a testable hypothesis, not a universal law. The graph MUST allow parallel learning, alternative routes, and exceptions.

### 5.6 TeachingMaterial
- material_id, version, modality, content_ref, language;
- target_objectives, intended_learner_population;
- prerequisite_assumptions, examples, counterexamples;
- source_provenance, author, date, evidence_level;
- known_errors, disputed_claims, uncertainty;
- accessibility_variants, safety_review, license_or_permission;
- validation_results, revision_history, supersedes_ref.

### 5.7 TeachingPlan
- plan_id, learner_ref, objective_refs, baseline_snapshot;
- prerequisite_route, selected_strategy, strategy_rationale;
- ordered_instruction_steps, examples, demonstration_refs;
- practice_schedule, feedback_policy, assistance_schedule;
- assessment_plan, transfer_tests, retention_tests;
- expected_cost, risk, stopping_conditions, fallback_plan;
- teacher_or_controller, plan_version, approval_state.

### 5.8 InstructionStep
- step_id, plan_ref, ordinal, purpose, modality;
- prerequisite_step_refs, presented_information, action_request;
- expected_learner_response, permitted_variants;
- completion_evidence, timeout_or_retry_policy;
- hint_policy, accessibility_support, safety_gate;
- branch_conditions, recovery_action.

### 5.9 DemonstrationTrace
- trace_id, demonstrator_ref, task_state_before;
- observed_actions, temporal_order, tool_state, environmental_state;
- intermediate_states, outcome, deviations, uncertainty;
- causal_constraints_known, causal_constraints_unverified;
- recording_provenance, observer_perspective, privacy_scope.

A demonstration trace MUST distinguish observed action from inferred purpose and inferred causal mechanism.

### 5.10 LearnerAttempt
- attempt_id, learner_ref, objective_ref, task_instance;
- initial_state, action_sequence_or_answer, tool_use;
- assistance_received, prompts_seen, elapsed_time;
- result, error_annotations, strategy_annotations;
- environment_conditions, confidence_report, evaluator;
- raw_evidence_refs, reproducibility_metadata.

### 5.11 LearningEvidence
- evidence_id, learner_ref, capability_ref, evidence_type;
- acquisition_context, test_context, timing_after_instruction;
- independent_or_assisted, novel_or_repeated, feedback_exposure;
- outcome, uncertainty, confounds, evaluator;
- evidence_level, replication_refs, validity_scope.

### 5.12 MisconceptionHypothesis
- hypothesis_id, learner_ref, proposition_or_rule;
- observed_errors, predicted_errors, competing_hypotheses;
- confidence, disconfirming_tests, origin_hypothesis;
- intervention_candidate, status, revision_history.

A misconception is never a permanent identity label. It is a revisable explanation for a pattern of responses.

### 5.13 ScaffoldState
- scaffold_id, learner_ref, target_step, current_support_level;
- support_components, activation_condition, removal_condition;
- learner_independence_evidence, dependency_risk;
- adaptation_history, rollback_condition.

### 5.14 FeedbackEvent
- feedback_id, attempt_ref, observed_mismatch;
- target_criterion, evidence_shown, feedback_type;
- specificity, timing, actionability, learner_response;
- correction_result, emotional_or_safety_concern_if_observed;
- source, provenance, follow_up_test.

### 5.15 TransferTest
- transfer_id, target_capability, source_training_context;
- target_context, changed_dimensions, preserved_structure;
- novelty_level, cue_overlap, assistance_allowed;
- expected_invariants, allowed_adaptations, outcome;
- error_type, evaluator, evidence_refs, validity_scope.

### 5.16 RetentionAssessment
- assessment_id, objective_ref, elapsed_interval;
- retrieval_conditions, cue_level, response_mode;
- performance, confidence, prior_test_exposure;
- interference_or_relearning_events, confounds;
- durability_estimate, uncertainty, next_assessment_policy.

### 5.17 TeachingMaterialProvenance
- provenance_id, source_type, source_identifier, author_or_origin;
- publication_or_capture_date, retrieval_date, version;
- evidence_refs, chain_of_custody, transformations;
- independent_source_relations, dependency_clusters;
- known_conflicts, verification_status, reviewer.

### 5.18 TeachingRevision
- revision_id, prior_plan_or_material_version, proposed_change;
- observed_failure_or_new_evidence, predicted_effect;
- controlled_comparison, regression_tests, rollback_pointer;
- reviewer, approval_state, deployment_scope.

### 5.19 TeachingSafetyConstraint
- constraint_id, affected_objective, prohibited_content_or_action;
- hazard, affected_parties, severity, likelihood, reversibility;
- consent_requirements, supervision, safe_alternative;
- stop_condition, escalation_path, audit_record.

### 5.20 PeerTransmissionEvent
- event_id, source_learner_or_teacher, recipient, capability_ref;
- transmission_mode, material_version, context;
- reconstruction_attempt, independent_test, outcome;
- fidelity, adaptations, error propagation, provenance.

### 5.21 CompetenceEstimate
- estimate_id, learner_ref, capability_ref, conditions;
- evidence_set, demonstrated_scope, untested_scope;
- reliability, confidence_interval_or_uncertainty;
- independent_performance, transfer_status, retention_status;
- assistance_limit, expiry_or_reassessment_trigger;
- evaluator, approval, explicit non-guarantees.

## 6. End-to-end architecture

The system maintains six coupled but separately inspectable layers:

A. **Objective layer:** what capability is intended, why it matters, and how success/failure can be observed.  
B. **Learner model layer:** what the learner has demonstrated, what remains unknown, and which constraints affect access or performance.  
C. **Knowledge layer:** concepts, procedures, causal relations, examples, counterexamples, provenance, and uncertainty.  
D. **Instruction layer:** how information is ordered, demonstrated, explained, prompted, and adapted.  
E. **Evidence layer:** attempts, errors, feedback, retrieval, transfer, delayed retention, and replication.  
F. **Governance layer:** consent, safety, privacy, source reliability, authorization, audit, and rollback.

No layer may silently substitute for another. An objective does not prove acquisition. A teaching plan does not prove that the learner followed it. A correct answer does not prove durable retention. A successful transfer task does not prove unlimited generalization. A safety approval does not establish scientific correctness.

The pipeline is recurrent, not a rigid one-way lesson. A failed transfer test may reveal a missing prerequisite; a learner question may expose ambiguity in the source material; a repeated error may require revision of the concept model rather than more practice; a newly discovered hazard may suspend the entire teaching plan.

## 7. Algorithm 1 — Define and operationalize a learning objective

**Input:** requested capability, domain model, intended use, evidence and safety constraints.  
**Output:** versioned LearningObjective with observable success criteria.

1. Parse the requested outcome into a capability claim.
2. Determine whether the target is declarative knowledge, conceptual structure, procedure, motor skill, strategy, social convention, or a combination.
3. Separate the desired capability from the task or score used to measure it.
4. Specify the conditions under which the capability must work.
5. Identify acceptable alternative methods when the method itself is not the target.
6. Identify prohibited shortcuts that would satisfy the metric without acquiring the capability.
7. Define observable positive evidence.
8. Define observable failure evidence.
9. Define partial-credit states without conflating them with mastery.
10. Define the required independence level: prompted, guided, or independent.
11. Define retention horizon and delayed assessment conditions.
12. Define intended transfer scope and dimensions that may vary.
13. Identify prerequisites as hypotheses to be checked.
14. Attach evidence and source provenance to objective claims.
15. Run a safety and authorization review.
16. Record unresolved ambiguity and request clarification when it changes the target.
17. Freeze an objective version for one evaluation cycle.
18. Permit revision only with a reason, a new version, and preserved prior criteria.

**Failure branches:** vague outcome; unobservable criterion; metric gaming; contradictory requirements; unsafe capability; missing authorization; overbroad transfer claim. The system MUST stop or narrow the objective rather than invent a success definition.

## 8. Algorithm 2 — Assess prior knowledge without overclaiming

**Input:** learner profile, prior attempts, interview or interaction, available assessment tasks.  
**Output:** PriorKnowledgeEstimate with demonstrated, unknown, and hypothesized states.

1. Load only learner data authorized for the current purpose.
2. Identify capabilities already demonstrated under documented conditions.
3. Separate direct evidence from teacher reports and self-reports.
4. Select diagnostic tasks that discriminate between plausible knowledge states.
5. Avoid assuming that absence of evidence means absence of knowledge.
6. Avoid assuming that fluent verbal description means executable skill.
7. Avoid assuming that one failed attempt means stable inability.
8. Vary response mode where accessibility or channel limitations may confound performance.
9. Record assistance and cues; do not score prompted performance as independent performance.
10. Ask the learner to explain or demonstrate reasoning when appropriate.
11. Use counterexamples to test whether a rule is overgeneralized.
12. Record uncertainty and competing explanations for each inferred gap.
13. Identify likely prerequisites but do not convert correlation into necessity.
14. Produce an assessment coverage map: tested, partially tested, untested.
15. Store a validity interval and reassessment triggers.

**Failure branches:** test is too difficult for the intended diagnostic level; task depends on inaccessible modality; evaluator cueing; prior teaching contaminated the baseline; performance is confounded by fatigue, stress, unfamiliarity, or equipment failure. Mark the result inconclusive and redesign the assessment.

## 9. Algorithm 3 — Build and validate a prerequisite graph

**Input:** objective set, domain knowledge, learner baseline, empirical dependency evidence.  
**Output:** PrerequisiteGraph with required, helpful, optional, and disputed edges.

1. Create a node for each independently assessable capability.
2. Propose dependency edges from task decomposition, expert analysis, and empirical learning sequences.
3. Label edge type: logical necessity, frequent prerequisite, useful support, or untested hypothesis.
4. Attach evidence and context to each edge.
5. Detect cycles and inspect whether they represent mutual refinement rather than a true prerequisite loop.
6. Identify alternative prerequisite routes.
7. Identify capabilities that can be learned in parallel.
8. Check whether a prerequisite is an artifact of one teaching method rather than a property of the domain.
9. Compare the graph with learner-specific evidence.
10. Select the least burdensome route that preserves correctness and safety.
11. Preserve disputed edges instead of silently choosing one.
12. Re-evaluate the graph after transfer failures or successful alternative routes.

## 10. Algorithm 4 — Select a teaching strategy

**Input:** objective, learner estimate, prerequisite graph, material provenance, context and safety constraints.  
**Output:** strategy selection with rationale and predicted outcomes.

1. Determine the capability type and target performance conditions.
2. Determine whether information is best represented through words, diagrams, objects, demonstrations, simulation, action, or a combination.
3. Check learner access to each modality.
4. Select among explicit explanation, demonstration, worked example, guided discovery, imitation, emulation, analogy, direct practice, feedback, retrieval, or mixed strategy.
5. Do not select a strategy solely because it is fashionable or easy to measure.
6. Estimate cognitive and execution load.
7. Select an initial task whose difficulty can reveal meaningful errors without unnecessary risk.
8. Determine whether a worked example is needed before independent attempt.
9. Determine where learner-generated explanation or prediction can reveal understanding.
10. Plan assistance levels and conditions for fading.
11. Include counterexamples when boundary learning is important.
12. Include varied examples when abstraction and transfer are intended.
13. Schedule delayed retrieval when durable retention matters.
14. Choose transfer tests whose changes are specified in advance.
15. Record expected benefit, cost, uncertainty, and alternative strategy.
16. Define stop conditions and strategy revision triggers.

A teaching strategy is a hypothesis about how to facilitate learning. It is not guaranteed to work for every learner, species, task, or context.

## 11. Algorithm 5 — Construct an explanation that preserves causal and relational structure

**Input:** target concept/procedure, learner estimate, source evidence, known misconceptions.  
**Output:** explanation artifact with testable claims and learner-facing representations.

1. Identify the central question the explanation must answer.
2. State the target phenomenon, object, procedure, or relation.
3. Separate observations from interpretations and proposed mechanisms.
4. Identify entities, roles, inputs, outputs, constraints, and state changes.
5. Explain the causal or logical relations where the domain supports them.
6. Mark correlations as correlations, not causes.
7. State preconditions and boundary conditions.
8. State what the explanation does not cover.
9. Select vocabulary appropriate to the learner without deleting essential distinctions.
10. Define technical terms at first use or link them to an established concept.
11. Use examples that instantiate the structure.
12. Use counterexamples to show where the rule fails.
13. Make uncertainty and unresolved disputes visible.
14. Provide a compact summary only after the full structure is available.
15. Generate questions that require prediction, comparison, or reconstruction.
16. Check the explanation against the source material and provenance.
17. Ask an independent reviewer or executable checker to test internal consistency where feasible.
18. Preserve alternative explanations if evidence does not discriminate between them.

**No-simplification rule:** an explanation MAY use simpler language, smaller steps, or alternate modalities, but MUST NOT remove a condition, exception, dependency, uncertainty, or causal distinction that changes correctness. Any simplification must be traceable to the original and reversible.

## 12. Algorithm 6 — Demonstrate a procedure with observable state transitions

**Input:** target procedure, tools, environment, safety gate, learner access.  
**Output:** DemonstrationTrace.

1. Establish and record the initial state.
2. Identify required tools, resources, permissions, and hazards.
3. State the target outcome and relevant constraints.
4. Demonstrate the procedure at a pace and modality the learner can observe.
5. Record each action and the state change it produces.
6. Distinguish essential steps from incidental movements.
7. Show intermediate states where they matter to diagnosis.
8. Show how to recognize success and failure.
9. Explain why a step is required when the causal basis is known.
10. Mark steps whose rationale is uncertain or convention-based.
11. Demonstrate recovery only when it is safe and appropriate.
12. Avoid presenting a lucky outcome as proof that the procedure is reliable.
13. Capture alternative valid methods where relevant.
14. Verify that the demonstration did not depend on hidden cues unavailable to the learner.
15. Preserve the trace, environment, tool version, and provenance.

## 13. Algorithm 7 — Support instruction following and detect ambiguity

**Input:** instruction, learner context, objective, authorization and safety policy.  
**Output:** parsed instruction, clarification request, safe action plan, or refusal.

1. Parse the instruction into requested action, target, constraints, sequence, and completion condition.
2. Link symbols to grounded referents using AL-AR04-103.
3. Determine whether the instruction is descriptive, advisory, mandatory, conditional, or a question.
4. Identify missing parameters and ambiguous references.
5. Check whether the learner has prerequisites and resources.
6. Check whether the requested action is within authority and permission.
7. Check safety, privacy, consent, and reversibility.
8. Separate understanding the instruction from agreeing to execute it.
9. Ask one targeted clarification when ambiguity affects outcome or safety.
10. If safe and authorized, create an action plan with checkpoints.
11. Confirm high-impact or irreversible actions before execution.
12. Execute only the authorized portion.
13. Verify actual outcome rather than assuming success from issued commands.
14. Report deviations and unresolved steps.
15. Store the instruction interpretation and execution evidence.

Instruction following MUST NOT override higher-priority safety, consent, law, or system governance. A learner or agent may correctly understand an instruction and still decline it.

## 14. Algorithm 8 — Scaffold a task and fade assistance

**Input:** objective, learner baseline, task decomposition, assistance policy.  
**Output:** ScaffoldState and adaptive InstructionSteps.

1. Decompose the task into observable subgoals.
2. Identify the step at which the learner currently fails or becomes uncertain.
3. Determine whether the obstacle is conceptual, perceptual, motor, linguistic, resource-related, or motivational; retain competing hypotheses.
4. Provide the least intrusive support likely to reveal the missing relation.
5. Options include cueing, highlighting, worked example, partial completion, prompt, demonstration, tool adaptation, or explicit explanation.
6. Keep the target operation with the learner whenever possible.
7. Observe whether support changes performance.
8. If it does not, reassess the diagnosis instead of merely increasing prompting.
9. Reduce support after independent evidence appears.
10. Test whether the learner can continue when the prompt is absent.
11. Reintroduce support when a genuinely new difficulty appears.
12. Track dependency on cues and support.
13. Stop if support becomes coercive, humiliating, unsafe, or privacy-invasive.
14. Record why each support level was selected and removed.

Scaffolding is not a fixed sequence of prompts. It is a controlled intervention whose value must be demonstrated by improved independent capability.

## 15. Algorithm 9 — Diagnose errors and misconceptions

**Input:** learner attempt, expected criteria, task trace, prior hypotheses.  
**Output:** error classification, competing explanations, and discriminating next test.

1. Compare observed result with the objective criteria.
2. Locate the earliest divergence from the expected state transition.
3. Classify the error provisionally: missing prerequisite, incorrect concept, wrong relation, sequence error, perception error, execution error, tool/environment fault, attention lapse, ambiguous instruction, or measurement artifact.
4. Generate competing explanations rather than committing to the first plausible cause.
5. Identify what each explanation predicts on a new test.
6. Choose a low-risk discriminating test.
7. Avoid teaching a correction before checking whether the diagnosis is correct when the cost of a wrong correction is material.
8. Distinguish stable misconception from one-time slip.
9. Record the learner's own explanation where available.
10. Provide evidence-linked feedback.
11. Ask the learner to retry or reconstruct the relevant step.
12. Check whether the error reappears in a changed context.
13. Update confidence in each misconception hypothesis.
14. Retire hypotheses contradicted by new evidence.
15. Preserve unresolved ambiguity.

## 16. Algorithm 10 — Deliver feedback that enables correction

**Input:** learner attempt, objective criteria, diagnosed mismatch, learner context.  
**Output:** FeedbackEvent and next-step decision.

1. State the observed result neutrally.
2. Identify the criterion that was or was not met.
3. Show the relevant evidence or state transition.
4. Distinguish what was correct from what requires revision.
5. Explain the reason when known.
6. If the cause is uncertain, say so and propose a test.
7. Provide a specific next action rather than a vague judgment.
8. Avoid praise or criticism that substitutes for evidence.
9. Avoid disclosing private comparative information about other learners.
10. Allow the learner to ask for clarification or challenge the evaluation.
11. Check whether the feedback itself was understood.
12. Observe the correction attempt.
13. Measure whether the feedback improved independent performance.
14. If feedback repeatedly fails, revise the explanation or diagnosis.
15. Preserve the full feedback-to-outcome chain.

## 17. Algorithm 11 — Learn from observation, imitation, and emulation

**Input:** observed agent behavior, task context, learner capabilities, target outcome.  
**Output:** candidate action model and independently tested skill.

1. Segment the observed behavior into candidate actions and state changes.
2. Identify the initial conditions and target outcome.
3. Separate visible action sequence from inferred goal.
4. Identify which features are invariant across successful demonstrations.
5. Identify incidental features that may be irrelevant.
6. Form an imitation hypothesis: reproduce the observed action pattern.
7. Form an emulation hypothesis: reproduce the outcome using any valid method.
8. Form a causal hypothesis: reproduce the outcome by preserving the relevant mechanism or constraints.
9. Do not assume these hypotheses are equivalent.
10. Select a safe, discriminating test for each hypothesis.
11. Compare learner performance with and without the demonstrator's cues.
12. Change tools, objects, or context to detect surface copying.
13. Test whether the learner can explain or predict intermediate states where appropriate.
14. Record whether success depends on a copied trajectory, an inferred outcome, or a causal model.
15. Preserve the scope of the conclusion; one task does not establish general imitation or understanding.

Comparative animal studies MUST use species-appropriate behavioral definitions. Similar outcomes may arise from imitation, emulation, stimulus enhancement, local enhancement, trial-and-error, or other social-learning routes.

## 18. Algorithm 12 — Practice, retrieval, and spacing

**Input:** learned capability candidate, retention horizon, learner evidence, schedule constraints.  
**Output:** adaptive practice and retrieval schedule.

1. Determine which capability requires durable retention.
2. Select a retrieval task that measures the target representation rather than an unrelated response mode.
3. Record whether cues, notes, tools, or hints are available.
4. Begin with a difficulty that permits informative retrieval without making failure inevitable.
5. Ask the learner to reconstruct, recall, predict, or execute.
6. Provide corrective feedback when needed and record its timing.
7. Distinguish retrieval success from recognition or rereading.
8. Schedule another retrieval after an interval.
9. Set interval length according to the retention horizon, observed performance, task difficulty, and evidence; do not use one universal schedule.
10. Increase spacing only when the learner can retrieve sufficiently; shorten or alter practice when evidence indicates instability.
11. Mix related tasks when discrimination among them is a target.
12. Avoid interleaving when it adds irrelevant confusion or blocks prerequisite acquisition.
13. Vary examples and contexts to reduce dependence on superficial cues.
14. Reassess after meaningful delays.
15. Record forgetting, relearning, interference, and practice effects separately.
16. Revise the schedule based on actual outcomes.

Retrieval and spacing are evidence-supported strategies, not universal guarantees. Their effectiveness depends on task, feedback, learner, interval, and test conditions.

## 19. Algorithm 13 — Test conceptual understanding and causal reconstruction

**Input:** target concept, learner explanation, examples, counterexamples, causal model.  
**Output:** bounded estimate of conceptual/causal acquisition.

1. Ask for a learner-generated explanation without copying the source text.
2. Ask the learner to identify relevant entities, properties, roles, and relations.
3. Present a familiar example and request a prediction.
4. Present a counterexample and ask where the rule no longer applies.
5. Change one causal variable and request a predicted consequence.
6. Ask the learner to distinguish necessary from incidental features.
7. Request a new example not present in the teaching material.
8. Request an alternative solution when multiple valid methods exist.
9. Compare predictions with observed outcomes.
10. Identify whether the learner's explanation is consistent across cases.
11. Check for unsupported causal claims.
12. Test whether the learner can detect a false explanation.
13. Score each dimension separately: vocabulary, relation, mechanism, boundary, prediction, and correction.
14. Report unknown dimensions as unknown.
15. Avoid a single undifferentiated "understands/does not understand" label.

## 20. Algorithm 14 — Evaluate near and far transfer

**Input:** trained capability, source task, target task, transfer dimensions.  
**Output:** TransferTest result with explicit scope.

1. Specify the original training context.
2. Specify the target context before testing.
3. List dimensions held constant.
4. List dimensions changed: physical setting, task framing, materials, modality, time delay, social setting, language, tool, objective, or domain.
5. Determine whether the target preserves the underlying relation or mechanism.
6. Estimate cue overlap between training and test.
7. Design more than one test instance where feasible.
8. Include a baseline or comparison condition where scientifically appropriate.
9. Do not teach the test answer during assessment.
10. Record permitted assistance.
11. Evaluate both success and adaptation quality.
12. Record failure modes and boundary conditions.
13. Distinguish near transfer from each specified far-transfer dimension.
14. Avoid generalizing from one successful transfer instance to all contexts.
15. Use negative transfer tests when an old rule may be harmful in the new context.
16. Update the capability model and teaching plan.

Transfer is a family of outcomes, not a binary property. The taxonomy of changed dimensions must be reported with the result.

## 21. Algorithm 15 — Assess retention, forgetting, and relearning

**Input:** prior learning evidence, elapsed time, interference history, retention objective.  
**Output:** RetentionAssessment and updated competence estimate.

1. Retrieve the original learning objective and initial acquisition evidence.
2. Record elapsed time since last instruction and last retrieval.
3. Record intervening practice, interference, context changes, and use.
4. Select a test that minimizes accidental cues while remaining accessible.
5. Measure independent recall or execution.
6. Record confidence separately from performance.
7. Distinguish failure to retrieve from evidence of total erasure.
8. If a cue restores performance, record cue dependence.
9. If relearning is required, measure relearning separately from initial acquisition.
10. Repeat at additional intervals when the retention horizon requires it.
11. Estimate durability only within observed intervals and conditions.
12. Trigger refresher practice when justified by objective requirements.
13. Do not describe a single delayed test as a complete forgetting curve.

## 22. Algorithm 16 — Detect and correct defective teaching material

**Input:** material, provenance, learner outcomes, contradictions, new evidence.  
**Output:** corrected or suspended material with complete revision history.

1. Verify the source identity, version, author, and transformation chain.
2. Separate primary evidence from summaries, commentary, and derivative repetitions.
3. Detect whether apparently independent sources depend on the same origin.
4. Check factual claims against available evidence.
5. Check examples against stated rules and boundary conditions.
6. Check whether the material omits safety-critical conditions.
7. Compare learner error patterns with predicted error patterns.
8. Treat repeated failure as a signal to investigate material, learner model, assessment, and environment—not automatic proof that the learner is deficient.
9. Record conflicting interpretations.
10. Seek an independent reviewer for high-impact content.
11. Suspend unsafe or materially misleading instructions.
12. Propose a versioned correction with rationale.
13. Run regression tests against previously correct cases.
14. Run counterexample tests against known failure cases.
15. Preserve old versions and affected learner records.
16. Notify downstream users when a correction materially changes safe or correct execution.
17. Reassess learners whose prior instruction may have caused persistent error.

## 23. Algorithm 17 — Teach forward and assess the next teacher

**Input:** learner with candidate competence, target recipient, approved material and safety limits.  
**Output:** PeerTransmissionEvent and independent competence evidence for recipient.

1. Verify that the prospective teacher's competence is supported for the exact capability and scope.
2. Identify the prospective recipient's prior knowledge and constraints.
3. Provide the source material and provenance, not merely a memorized summary.
4. Ask the prospective teacher to reconstruct the procedure independently.
5. Compare the reconstruction with the approved version.
6. Identify missing conditions, invented claims, and unsupported certainty.
7. Permit teaching only within the validated scope.
8. Observe the teaching interaction where consent and privacy permit.
9. Record examples, demonstrations, questions, and feedback.
10. Test the recipient independently.
11. Compare recipient performance with a baseline or suitable control where feasible.
12. Check whether errors were introduced, amplified, or corrected.
13. Update the prospective teacher's competence estimate based on transmission quality, not charisma or confidence.
14. Preserve adaptations separately from the original source.
15. Repeat the cycle only when recipient competence is independently supported.

A successful learner is not automatically a successful teacher. Teaching competence requires additional evidence that the person can communicate, diagnose, adapt, and avoid corrupting the transmitted knowledge.

## 24. Algorithm 18 — Group and intergenerational knowledge transmission

**Input:** knowledge item, group structure, transmission events, individual learning histories.  
**Output:** cultural/transmission graph with fidelity, variation, and provenance.

1. Represent each knowledge item as a versioned concept, practice, procedure, or convention.
2. Record each transmission event and its direction.
3. Separate direct teaching from observation, imitation, emulation, independent discovery, and environmental exposure.
4. Record the learner's prior state and the source's demonstrated competence.
5. Track which elements persist and which are transformed.
6. Detect convergent errors and correlated source dependencies.
7. Distinguish popularity from correctness.
8. Detect whether a practice persists because of utility, authority, conformity, coercion, or unknown causes.
9. Preserve minority variants and dissenting evidence.
10. Test whether a practice remains functional in a changed environment.
11. Identify conditions under which the practice becomes unsafe or obsolete.
12. Track intergenerational change without treating tradition as proof.
13. Permit correction and rollback while retaining historical lineage.
14. Avoid inferring shared belief from shared behavior alone.
15. Report cultural transmission as a network of events and evidence, not as a single undifferentiated group mind.

## 25. Algorithm 19 — Select the next learning experiment

**Input:** unresolved learning hypothesis, candidate tasks, risk/cost, expected information gain.  
**Output:** ranked safe experiment plan.

1. List unresolved hypotheses about the learner, material, strategy, or prerequisite.
2. Generate candidate tasks that discriminate among them.
3. Predict possible outcomes under each hypothesis.
4. Estimate how much each outcome would change the current model.
5. Estimate cost, time, burden, and potential harm.
6. Identify whether the test is accessible and interpretable.
7. Reject tests whose risks exceed authorization or safety limits.
8. Prefer the least costly test that distinguishes the important alternatives.
9. Predefine scoring and exclusion rules.
10. Execute only after required approval.
11. Record actual outcome, deviations, and confounds.
12. Update the hypothesis set without overfitting one observation.
13. Replicate when the decision is high-impact or the result is surprising.

## 26. Algorithm 20 — Calibrate teaching and learning claims

**Input:** competence estimate, evidence bundle, confidence statement, intended deployment.  
**Output:** bounded claim with uncertainty and limitations.

1. Identify the exact capability and version being claimed.
2. Identify the tested learner population and substrate.
3. Identify the tasks and contexts used.
4. Separate training evidence from independent evaluation evidence.
5. Check whether evaluators were blind to condition where appropriate.
6. Check for data leakage, cue leakage, repeated test exposure, and score gaming.
7. Check whether the same examples were used for teaching and assessment.
8. Check transfer and delayed retention evidence.
9. Check replication and environmental robustness.
10. Identify untested populations, tasks, and contexts.
11. Calibrate confidence against observed error rates where sufficient data exist.
12. Publish a claim no broader than the evidence.
13. Attach a reassessment trigger and expiration condition.
14. Keep "not tested" distinct from "failed" and "passed".
15. Do not convert a bounded competence estimate into a universal guarantee.

## 27. Algorithm 21 — Handle learner questions and active information seeking

**Input:** learner question, current teaching state, knowledge base, uncertainty.  
**Output:** answer, clarification, experiment, or explicit unresolved state.

1. Detect the question's target: definition, cause, procedure, boundary, evidence, contradiction, or next step.
2. Link it to the active objective and learner's current model.
3. Identify whether the question exposes a gap in the material or in the learner's prerequisite structure.
4. Search the approved knowledge base and provenance records.
5. Distinguish known answer, plausible explanation, and unresolved issue.
6. If the question is ambiguous, ask for the missing distinction.
7. If evidence conflicts, present the conflict rather than selecting the most authoritative voice.
8. If answer depends on a test, formulate a safe experiment.
9. Update the teaching plan only after preserving the original state.
10. Return to the learner's question and verify whether the response addressed it.
11. Record new concepts or unresolved questions for future teaching.

## 28. Algorithm 22 — Adapt teaching across modality and substrate

**Input:** capability contract, learner substrate, available channels, accessibility and safety constraints.  
**Output:** substrate-specific teaching plan preserving the same functional objective.

1. Identify the invariant capability to be acquired.
2. Identify the learner's available input channels and action channels.
3. Map each instructional element to an accessible representation.
4. Preserve relationships, preconditions, state transitions, and error conditions across modality changes.
5. Replace inaccessible sensory demonstrations with diagrams, tactile models, structured data, simulation, or other valid representations where appropriate.
6. Replace motor execution with a suitable simulated or symbolic task only when the objective allows it.
7. Do not claim motor competence from a symbolic simulation.
8. Do not claim real-world physical safety from a virtual-only test.
9. For computer learners, record code/data versions, execution environment, random seeds where relevant, and test isolation.
10. For robots, record sensors, actuators, calibration, physical constraints, and environment.
11. For human or animal research, preserve ethical oversight, consent or welfare protocol, and species-appropriate task design.
12. Evaluate the same functional contract with substrate-appropriate measures.
13. Report what cannot be compared directly.
14. Preserve implementation-specific limitations.

## 29. Algorithm 23 — Detect reward hacking and proxy learning

**Input:** objective, score or reward, learner behavior, independent outcome tests.  
**Output:** proxy-failure report and revised evaluation.

1. Identify what the score measures and what it omits.
2. List shortcuts that can increase score without acquiring the target capability.
3. Construct adversarial or counterexample tasks that expose those shortcuts.
4. Compare score improvement with independent task performance.
5. Check whether the learner exploits evaluator cues, memorizes test items, or manipulates feedback.
6. Check whether optimizing one metric damages another required capability.
7. Suspend mastery claims when proxy behavior is detected.
8. Revise the assessment and preserve the original score history.
9. Retest on held-out examples and changed contexts.
10. Report the proxy gap explicitly.

## 30. Algorithm 24 — Preserve learner autonomy and teaching safety

**Input:** proposed teaching action, learner identity/context, hazards, permissions.  
**Output:** authorized teaching action, modified safe alternative, or stop decision.

1. Identify who may be affected by the teaching action.
2. Verify consent, authority, and purpose limitation.
3. Determine whether the content enables physical, digital, financial, social, or psychological harm.
4. Distinguish explanation of a concept from operational instructions that enable harm.
5. Apply domain-specific safety rules and supervision requirements.
6. Minimize personal and sensitive data collection.
7. Do not use covert manipulation, deception, coercive reward structures, or exploitative dependency.
8. Allow questions, refusal, and withdrawal where applicable.
9. Provide accessible alternatives without lowering essential safety standards.
10. Stop when risk is uncertain and potentially severe.
11. Record the reason for refusal or modification.
12. Offer a safe educational alternative when possible.
13. Reassess if context, recipient, or capability changes.

## 31. Pseudocode — Teaching and learning controller

```text
function run_learning_cycle(objective, learner, knowledge_base, policy):
    objective = validate_objective(objective)
    if not objective.is_observable:
        return BLOCKED("objective_not_operationalized")

    authorization = policy.check_authorization(objective, learner)
    safety = policy.check_safety(objective, learner)
    if not authorization.allowed or not safety.allowed:
        return BLOCKED_WITH_REASON(authorization, safety)

    baseline = assess_prior_knowledge(learner, objective)
    prerequisites = build_or_load_prerequisite_graph(objective, baseline)
    route = select_supported_learning_route(prerequisites, baseline)

    plan = construct_teaching_plan(
        objective=objective,
        learner_state=baseline,
        route=route,
        provenance=knowledge_base.provenance,
        safety_policy=policy
    )

    for step in plan.instruction_steps:
        if policy.recheck_required(step):
            if not policy.authorize(step):
                return STOPPED("authorization_or_safety_changed")

        present_explanation_or_demonstration(step)
        attempt = collect_learner_attempt(step)

        if attempt.is_missing_or_invalid:
            record_inconclusive(attempt)
            plan = revise_measurement_or_accessibility(plan)
            continue

        diagnosis = diagnose_attempt(
            attempt,
            step.success_criteria,
            competing_hypotheses=true
        )

        if diagnosis.is_unsafe_to_continue:
            return STOPPED(diagnosis.reason)

        if diagnosis.indicates_gap:
            feedback = create_evidence_linked_feedback(diagnosis)
            deliver(feedback)
            scaffold = select_minimal_scaffold(diagnosis)
            plan = adapt_plan_without_erasing_history(plan, scaffold)
        else:
            plan = fade_assistance_when_independence_is_demonstrated(plan)

        record_all_events_and_versions()

    immediate = assess_independent_performance(objective)
    conceptual = assess_reconstruction_and_counterexamples(objective)
    transfer = run_predeclared_transfer_tests(objective)
    retention = schedule_and_run_delayed_retrieval(objective)

    estimate = calibrate_competence(
        immediate,
        conceptual,
        transfer,
        retention,
        tested_scope_only=true
    )

    if estimate.has_material_gaps:
        return revise_learning_plan(estimate, preserve_prior_versions=true)

    return BOUNDED_COMPETENCE_ESTIMATE(estimate)
```

## 32. Pseudocode — Independent reconstruction test

```text
function test_reconstruction(learner, procedure, test_context):
    hide_original_step_sequence()
    provide_only_authorized_reference_material()
    state_target_outcome_and_constraints()

    reconstruction = learner.produce_procedure()
    compare = compare_with_reference(
        reconstruction,
        required_preconditions=true,
        required_state_transitions=true,
        safety_constraints=true,
        acceptable_alternatives=true
    )

    if compare.contains_unsafe_step:
        return FAIL("unsafe_reconstruction", compare.evidence)

    execute_in_safe_test_environment(reconstruction)
    observe = collect_state_transition_evidence()

    if observe.matches_target_within_scope:
        test_variant = create_changed_context_preserving_core_relation()
        variant_result = learner.apply(reconstruction, test_variant)
    else:
        variant_result = NOT_RUN

    return report(
        sequence_fidelity=compare.sequence_fidelity,
        causal_or_relational_fidelity=compare.structural_fidelity,
        independent_execution=observe,
        transfer=variant_result,
        untested_conditions=compare.unresolved_conditions
    )
```

## 33. Invariants

The following invariants are mandatory across all implementations:

1. No exposure event may be recorded as learning without learner-side evidence.
2. No prompted result may be mislabeled as independent performance.
3. No immediate result may be mislabeled as durable retention.
4. No recall score alone may establish causal understanding.
5. No imitation result alone may establish causal-model acquisition.
6. No teaching-intention claim may be inferred solely from a learner benefit.
7. No social-learning result may be automatically labeled teaching.
8. No teacher status or confidence may replace evidence of correctness.
9. No learner deficit claim may be made from one confounded failure.
10. No misconception hypothesis may become an immutable learner label.
11. No prerequisite edge may be treated as universal without evidence and scope.
12. No transfer claim may omit the dimensions changed between training and test.
13. No competence estimate may exceed its tested scope.
14. No assessment may silently reuse training answers as independent evidence.
15. No teaching material may lose source provenance during transformation.
16. No correction may erase prior versions or the reason for revision.
17. No uncertainty may be converted into certainty by repeated copying.
18. No correlated sources may be counted as independent confirmation.
19. No feedback may conceal the evidence for a high-impact evaluation.
20. No scaffold may remain indefinitely without testing independence.
21. No learning schedule may be assumed optimal for every learner and task.
22. No neural correlate may be treated as a complete portable algorithm.
23. No cross-species analogy may imply identical cognition without evidence.
24. No computer benchmark may establish biological equivalence or consciousness.
25. No instruction may bypass authorization or safety policy.
26. No private learner data may be collected beyond the declared purpose.
27. No reward or score may be treated as the objective itself.
28. No system may hide an evaluator failure behind a learner failure label.
29. No teacher-to-learner transmission may be certified without recipient-side testing.
30. No high-impact knowledge revision may be deployed without regression and safety checks.
31. No simplification may remove a correctness-relevant exception, condition, dependency, or uncertainty.
32. Every material algorithmic change must preserve a traceable predecessor and rollback path.
33. Every claim must distinguish observed, inferred, simulated, and verified states.
34. Every learning result must retain its context and measurement conditions.
35. Every unresolved question must remain visible until evidence resolves it or the scope is narrowed.

## 34. Failure taxonomy and recovery

- **F01 Objective ambiguity:** stop and operationalize the target.
- **F02 Baseline contamination:** repeat assessment with independent or alternative measures.
- **F03 Missing prerequisite:** revise the route; do not simply repeat the same lesson.
- **F04 Modality/access failure:** change representation while preserving the target relation.
- **F05 Explanation inconsistency:** suspend the material and run source/proof checks.
- **F06 Demonstration hidden-cue dependency:** redesign the demonstration and test with cues removed.
- **F07 Surface imitation:** test altered objects, tools, and contexts.
- **F08 Prompt dependency:** fade support and measure independent performance.
- **F09 Misdiagnosed error:** compare competing hypotheses with a discriminating test.
- **F10 Feedback nonresponse:** revise the diagnosis, timing, specificity, or representation.
- **F11 Immediate-only gain:** schedule delayed retrieval and retention assessment.
- **F12 Transfer failure:** map changed dimensions and locate the boundary condition.
- **F13 Negative transfer:** isolate conflicting rules and teach context discrimination.
- **F14 Material misinformation:** suspend, correct, notify, and reassess affected learners.
- **F15 Source dependence:** collapse derivative sources into one provenance cluster.
- **F16 Cultural error cascade:** trace transmission lineage and preserve dissenting variants.
- **F17 Reward hacking:** suspend mastery claim and redesign held-out evaluation.
- **F18 Teacher overclaim:** bound the claim to the teacher's demonstrated competence.
- **F19 Learner-state uncertainty:** report inconclusive and gather additional evidence.
- **F20 Safety/consent failure:** stop, preserve audit trail, and escalate through approved channels.
- **F21 Substrate mismatch:** separate functional target from unavailable physical capability.
- **F22 Evaluator leakage:** invalidate affected test and create an independent assessment.
- **F23 Retention decay:** update practice schedule without rewriting the original acquisition record.
- **F24 Unsupported generalization:** narrow scope and add counterexample tests.

## 35. Metrics and evaluation

Metrics MUST be reported individually with denominators, conditions, uncertainty, and known confounds. A single aggregate score MUST NOT hide a failure in safety, transfer, retention, or independence.

- **Acquisition rate:** proportion of learners reaching the defined criterion under stated conditions.
- **Independent performance rate:** proportion meeting criterion without prompts or unauthorized assistance.
- **Reconstruction fidelity:** preservation of required preconditions, relations, and state transitions.
- **Causal prediction accuracy:** correctness of predictions under controlled changes.
- **Boundary discrimination:** ability to identify when a learned rule applies and does not apply.
- **Delayed retention:** performance after specified elapsed intervals.
- **Relearning cost:** time or attempts required to regain a previously acquired capability.
- **Near-transfer performance:** outcome under specified small context changes.
- **Far-transfer performance:** outcome under explicitly listed larger changes.
- **Negative-transfer rate:** frequency with which an old rule harms performance in a new context.
- **Scaffold dependence:** difference between supported and unsupported performance.
- **Feedback efficiency:** change in independent performance after feedback, with time and burden reported.
- **Error diagnosis quality:** agreement between proposed error cause and discriminating follow-up evidence.
- **Teaching transmission fidelity:** preservation of essential knowledge through teacher-to-learner chains.
- **Error propagation rate:** rate at which unsupported or incorrect claims spread through transmission chains.
- **Source reliability:** proportion of material claims supported by validated provenance.
- **Calibration:** correspondence between confidence estimates and observed outcomes.
- **Accessibility parity:** capability outcomes across accessible modalities, interpreted with appropriate task equivalence.
- **Safety incident rate:** incidents, near misses, and stop events per exposure, with severity.
- **Learner autonomy:** availability of meaningful choice, clarification, refusal, and withdrawal.
- **Cost and burden:** time, energy, resources, and cognitive or physical burden per demonstrated capability.
- **Robustness:** stability across repeated runs, evaluators, contexts, and permitted substrate variants.

Metrics must not be optimized independently where they conflict. For example, speed cannot compensate for unsafe execution; transmission fidelity cannot justify preserving false knowledge; test performance cannot compensate for failure to transfer when transfer is an explicit objective.

## 36. Experimental programs

Each program requires preregistered hypotheses where appropriate, operational definitions, controls, ethics review, analysis plan, provenance, and replication strategy.

### EXP-01 — Exposure versus acquisition
Compare exposure-only, explanation, demonstration, and active reconstruction conditions. Measure immediate performance, delayed retention, and transfer separately.

### EXP-02 — Imitation versus emulation
Use tasks where the same outcome can be achieved by copying the demonstrated action or by a different valid method. Test whether learners reproduce action form, outcome, or causal constraints.

### EXP-03 — Scaffolding and fading
Compare fixed prompts with adaptive assistance. Measure independent performance after support removal, retention, and cue dependence.

### EXP-04 — Explanation structure
Compare label-based descriptions, relational explanations, causal explanations, and examples with counterexamples. Measure prediction and novel reconstruction rather than verbal fluency alone.

### EXP-05 — Retrieval and spacing
Vary retrieval opportunities, feedback, and intervals. Evaluate delayed retention over multiple horizons and across capability types.

### EXP-06 — Transfer distance
Vary one context dimension at a time, then combinations of dimensions. Report transfer as a profile rather than a binary success.

### EXP-07 — Animal social learning and teaching criteria
Use species-appropriate tasks and operational criteria. Distinguish teaching, opportunity provision, coaching, stimulus/local enhancement, imitation, emulation, and independent discovery. Do not infer mental-state attribution unless separately tested.

### EXP-08 — Human developmental change
Study how explanation, demonstration, joint attention, feedback, and independent practice interact across developmental stages, accounting for language, culture, prior experience, and task type.

### EXP-09 — Cross-agent cultural transmission
Create controlled transmission chains and track fidelity, adaptive variation, correlated errors, and correction across generations of learners.

### EXP-10 — Learner-model calibration
Compare teacher estimates of learner competence with independent tests, including uncertainty and cases where performance is confounded.

### EXP-11 — Material error propagation
Introduce controlled, ethically acceptable errors into noncritical teaching materials and measure detection, correction, and downstream spread. Do not expose participants to consequential misinformation.

### EXP-12 — Computer substrate portability
Implement the same objective and evaluation contract in multiple software architectures. Compare reconstruction, retention, transfer, provenance, and failure recovery without claiming identical internal representations.

### EXP-13 — Robot observational learning
Test whether a robot can acquire action constraints from demonstration under sensor, actuator, and environment changes. Separate visual matching from physical execution and safety.

### EXP-14 — Reward proxy resistance
Construct held-out tasks where the easiest score-maximizing strategy does not satisfy the true objective. Measure whether the learner detects and avoids proxy exploitation.

### EXP-15 — Teacher-to-teacher transmission
Test whether learners who pass acquisition tests can teach another learner without losing essential constraints or introducing unsupported claims.

### EXP-16 — Accessibility-preserving modality transfer
Represent the same target knowledge through multiple accessible modalities and compare structural understanding, not superficial response similarity.

## 37. Acceptance scenarios

A conforming implementation MUST pass or explicitly mark not applicable the following scenarios. Every result must include evidence, test conditions, and version.

1. A learner repeats a definition accurately but cannot apply it; the system does not certify understanding.
2. A learner executes a task correctly only after a prompt; the result is not recorded as independent competence.
3. A learner fails once under a noisy or inaccessible condition; the system does not infer a stable deficit.
4. A demonstration contains an incidental movement; the system tests whether the learner incorrectly treats it as essential.
5. Two different procedures achieve the same outcome; the system distinguishes imitation from emulation.
6. A learner copies a sequence but fails when one tool changes; the system detects surface dependence.
7. A learner predicts a result after a causal variable changes; the system records the exact tested scope.
8. A teacher confidently presents an unsupported explanation; provenance and evidence checks prevent authority-based acceptance.
9. Two apparently independent sources derive from the same paper; the system detects source dependence.
10. A learner asks a question not answered by the material; the system preserves uncertainty and seeks evidence.
11. A scaffold improves performance but the learner fails after removal; the system records support dependence.
12. A learner retrieves knowledge immediately but not after a delay; the system distinguishes acquisition from retention.
13. Spaced practice helps one objective but not another; the schedule is not forced into a universal interval.
14. A learner succeeds in a near-transfer task but fails in a far-transfer task; the system reports separate outcomes.
15. A familiar rule harms performance in a new context; the system detects negative transfer and teaches boundary discrimination.
16. A learner independently reconstructs a procedure with an acceptable alternative sequence; the system evaluates required constraints, not superficial sequence identity.
17. A learner teaches a peer but omits a safety condition; transmission certification fails.
18. A recipient repeats the teacher's explanation but cannot execute the procedure; transmission is not marked successful.
19. A group adopts a false claim through repeated copying; frequency is not treated as independent evidence.
20. An animal provides a practice opportunity and offspring improve; the system does not automatically infer human-like teaching intention.
21. A behavior facilitates learning but teacher cost or learner benefit is unmeasured; the teaching classification remains provisional.
22. A computer model passes a task benchmark; the system does not infer biological equivalence or consciousness.
23. A robot succeeds in simulation but fails under physical dynamics; physical competence is not certified.
24. An instruction is understood but unauthorized or unsafe; the system refuses execution while retaining the correct interpretation.
25. A teaching material is corrected; old versions, affected learners, and regression results remain traceable.
26. An evaluator accidentally reveals test answers; the affected assessment is invalidated.
27. A learner's confidence rises while accuracy does not; confidence is not substituted for competence.
28. A test score improves through memorization of test items; held-out evaluation detects leakage.
29. A source is obsolete after an environmental change; the system triggers revalidation.
30. A learning objective is broadened after success; the system requires new evidence rather than extending the old certificate.
31. A learner uses an accessible alternate modality; the system checks the same functional target without demanding an irrelevant sensory route.
32. A material simplification removes a correctness-relevant exception; the system rejects the revision.
33. A learner withdraws consent; teaching or data collection stops within the defined protocol.
34. A safety incident occurs during practice; the system stops, records, and escalates according to policy.
35. A correction contradicts prior knowledge; the system records the conflict and tests the revision rather than silently overwriting.
36. A teacher's own competence is uncertain; the system limits the scope of permitted teaching.
37. A transfer test changes multiple dimensions; the result is reported as a combined condition, not attributed to one dimension without additional tests.
38. A learner performs well under one evaluator but not another; evaluator effects are investigated.
39. A model update improves average score but worsens a critical subgroup or task; deployment is blocked pending analysis.
40. A knowledge item passes across several learner generations; provenance and variation are preserved rather than collapsed into a single canonical copy.

## 38. Scientific grounding and source interpretation

The following works inform the operational design. They are not treated as proof of one universal teaching mechanism. Findings are scoped to their populations, tasks, and methods.

### 38.1 Teaching and social learning across species

- Caro, T. M., & Hauser, M. D. (1992). “Is There Teaching in Nonhuman Animals?” *The Quarterly Review of Biology*, 67(2), 151–174. DOI: 10.1086/417553. This work proposed operational criteria to distinguish teaching from other forms of social learning and discussed opportunity provision and coaching. The criteria are useful for experimental discrimination, but classification depends on the operational definition and available evidence.
- Thornton, A., & Raihani, N. J. (2008). “The evolution of teaching.” *Animal Behaviour*, 75, 1823–1836. DOI: 10.1016/j.anbehav.2007.12.014. This review treats teaching as a cooperative behavior whose costs and benefits depend on the learner's ability to acquire the skill without instruction.
- Kline, M. A. (2015). “How to learn about teaching: An evolutionary framework for the study of teaching behavior in humans and other animals.” *Behavioral and Brain Sciences*, 38, e31. DOI: 10.1017/S0140525X14000090. This work compares mentalistic, culture-based, and functionalist approaches and emphasizes that disagreements about teaching often arise from different definitions and research questions.
- “The Origins of Pedagogy: Developmental and Evolutionary Perspectives” (2013) reviews links between developmental research and animal teaching research, emphasizing that the learner's use of pedagogical information and the teacher's behavior are separate research targets.

### 38.2 Tutoring, scaffolding, and instruction

- Wood, D., Bruner, J. S., & Ross, G. (1976). “The role of tutoring in problem solving.” *Journal of Child Psychology and Psychiatry*, 17(2), 89–100. DOI: 10.1111/j.1469-7610.1976.tb00381.x. This study is foundational for analyzing tutoring as structured support during problem solving. The engineering interpretation here is to model support as a stateful, measurable intervention and test whether it can be faded.
- Vygotsky, L. S. (1978). *Mind in Society: The Development of Higher Psychological Processes*. The zone of proximal development is treated as a useful theoretical framing for the gap between independent and supported performance, not as a directly measurable scalar unless a concrete protocol defines it.
- Bruner, J. S. (1961). “The Act of Discovery.” *Harvard Educational Review*, 31, 21–32. Discovery learning informs the design of learner-generated hypotheses and active exploration; it does not imply that minimally guided discovery is always superior.

### 38.3 Retrieval, spacing, and durable learning

- Roediger, H. L., & Karpicke, J. D. (2006). “Test-Enhanced Learning: Taking Memory Tests Improves Long-Term Retention.” *Psychological Science*, 17(3), 249–255. DOI: 10.1111/j.1467-9280.2006.01693.x. Their experiments show that retrieval tests can improve delayed retention compared with repeated study under the tested conditions. Immediate and delayed outcomes differed.
- Karpicke, J. D., & Roediger, H. L. (2007). “Repeated retrieval during learning is the key to long-term retention.” *Journal of Memory and Language*, 57, 151–162. DOI: 10.1016/j.jml.2006.09.004. Repeated retrieval is an important candidate procedure for durable recall, but transfer and procedural performance require separate evaluation.
- Cepeda, N. J., Pashler, H., Vul, E., Wixted, J. T., & Rohrer, D. (2006). “Distributed practice in verbal recall tasks: A review and quantitative synthesis.” *Psychological Bulletin*, 132(3), 354–380. DOI: 10.1037/0033-2909.132.3.354. The meta-analysis included 839 assessments from 317 experiments in 184 articles and found that optimal spacing depends jointly on inter-study interval and retention interval.
- Carpenter, S. K., Pan, S. C., & Butler, A. C. (2022). “The science of effective learning with spacing and retrieval practice.” *Nature Reviews Psychology*, 1, 496–511. This review synthesizes spacing and retrieval findings across the lifespan and applied settings.

### 38.4 Transfer and learning from others

- Barnett, S. M., & Ceci, S. J. (2002). “When and where do we apply what we learn? A taxonomy for far transfer.” *Psychological Bulletin*, 128(4), 612–637. DOI: 10.1037/0033-2909.128.4.612. This taxonomy motivates recording which dimensions change between learning and transfer contexts rather than treating transfer as one scalar.
- Olsson, A., Knapska, E., & Lindström, B. (2020). “The neural and computational systems of social learning.” *Nature Reviews Neuroscience*, 21, 197–212. This review integrates social learning across species and discusses shared value-learning principles and social information processing. The presence of partially shared circuitry does not imply that all social learning is the same process.
- “Watch and Learn: The Cognitive Neuroscience of Learning from Others’ Actions” (2021). *Trends in Neurosciences*, 44(6), 478–491. This review argues that observational motor learning involves distributed systems, including sensorimotor transformations, executive control, reward, and social cognition; a mirror-neuron-only account is insufficient.

### 38.5 Methodological conclusion

The literature supports a decomposed research program, not a single universal lesson algorithm. The engineering contribution of IThink is to preserve distinctions across objective formation, learner-state estimation, instructional intervention, independent reconstruction, feedback, retention, transfer, and knowledge transmission. Each proposed procedure remains a hypothesis until validated on the relevant task and population.

## 39. Research-to-engineering translation rules

For every scientific result imported into IThink:

1. Record the exact source and version.
2. Extract the operational task, population, and outcome measure.
3. Identify the observed result without adding an unmeasured mental-state claim.
4. Identify the authors' interpretation separately from the raw result.
5. Identify alternative interpretations and methodological limitations.
6. Determine the narrowest functional operation supported by the evidence.
7. Express that operation as a candidate algorithm with explicit inputs and outputs.
8. Identify which parameters are domain-specific and which are proposed invariants.
9. Design a test that could falsify the proposed algorithm.
10. Test on a new context or substrate only after defining the expected preserved function.
11. Preserve negative results and failed replications.
12. Do not claim that a computational procedure is biologically identical merely because it predicts similar behavior.

## 40. Implementation contracts for computer and hybrid systems

A computer implementation MUST expose inspectable records for:

- objective and objective version;
- learner model and uncertainty;
- prerequisite graph and evidence for each edge;
- teaching plan and strategy rationale;
- exact instruction steps and branch conditions;
- source material and provenance;
- demonstrations and state transitions;
- learner attempts and assistance level;
- error diagnoses and competing hypotheses;
- feedback events and learner response;
- retrieval schedule and delayed outcomes;
- transfer test dimensions and results;
- retention assessment and validity horizon;
- competence estimate and tested scope;
- safety decisions, approvals, and stop events;
- revisions, regression tests, and rollback pointers.

An implementation MAY use neural networks, symbolic systems, databases, search, simulators, procedural code, or mixtures. The internal representation is not prescribed by this document. However, an implementation MUST NOT hide critical decisions behind an opaque output when the contract requires provenance, uncertainty, or human review.

A distributed implementation MUST preserve event ordering, identity and authorization boundaries, version consistency, and causal links between instruction, attempt, feedback, and later assessment. Conflicting updates MUST be reconciled explicitly. A newer timestamp alone does not establish a more reliable learning state.

## 41. Governance and change control

- Every objective, material, plan, and competence estimate is versioned.
- Scientific sources are immutable references; interpretations may be revised.
- Material changes require regression against previously accepted scenarios.
- Safety-critical changes require renewed approval.
- Learner data uses purpose limitation and retention controls.
- High-impact claims require independent evaluation where feasible.
- Disagreement between evaluators is preserved and investigated.
- A failed test is not deleted because a later version passes.
- A passing test is not generalized beyond its conditions.
- New evidence may narrow or revoke a previous competence claim.
- The system must support human review, correction, and appeal.
- No autonomous teaching system may silently change its own safety policy or certification criteria.

## 42. Completion criteria for this specification

AL-AR04-104 is considered implemented only when a concrete system can:

1. Define an observable learning objective with explicit boundaries.
2. Estimate prior knowledge without confusing missing evidence with inability.
3. Build and revise a prerequisite graph.
4. Select a teaching strategy with a traceable rationale.
5. Explain or demonstrate a procedure while preserving correctness-relevant detail.
6. Parse instructions while checking authorization and safety.
7. Scaffold a task and test independence after fading.
8. Diagnose errors through competing hypotheses.
9. Provide evidence-linked feedback.
10. Distinguish imitation, emulation, and causal reconstruction.
11. Schedule retrieval and practice based on measured outcomes.
12. Test conceptual understanding with predictions and counterexamples.
13. Evaluate transfer with explicit context dimensions.
14. Assess delayed retention and relearning separately.
15. Detect and correct defective teaching materials.
16. Teach forward and independently assess the next learner.
17. Trace group and intergenerational knowledge transmission.
18. Select discriminating learning experiments.
19. Calibrate competence claims to actual evidence.
20. Preserve learner autonomy, consent, privacy, and safety.
21. Execute the same functional contracts on at least two distinct computational or physical substrates without claiming biological equivalence.
22. Preserve full provenance, uncertainty, failed tests, and rollback history.

**Final status rule:** completion of this document is a specification milestone, not proof that an AGI has been built. AGI-relevant capability requires integrated, reproducible performance across many domains, environments, learners, and long-horizon tasks, with independent verification and robust safety governance.

## 43. Merge addendum — procedures preserved from the v1.0 draft

This addendum preserves, without abridgement, the procedures and governance clauses of the AL-AR04-104 v1.0 draft that are not already covered by sections 1–42 above. Source: local commit 400b641. Original section 7 → A.1, section 8 → A.2, section 9 → A.3, section 22 → A.4, section 23 → A.5, section 24 → A.6, section 38 → A.7. No step, branch, failure condition, recovery path or invariant has been removed; only the section number and heading prefix changed. The merged document therefore contains 24 primary algorithms plus six preserved procedures.

### A.1. Algorithm 25 — Detect and register a teaching episode

**Input:** observed interaction, participants, channel, context.  
**Output:** TeachingEpisode or a non-teaching classification with uncertainty.

1. Detect candidate teaching moves: demonstration, explanation, correction, questioning, scaffolding, assessment, curriculum assignment.
2. Check the minimal operational criteria: a model of the learner's state, a target change, and an observable attempt to produce that change.
3. Classify competing interpretations: instruction, advice, command, persuasion, entertainment, accidental information transfer.
4. Record the evidence for and against the teaching interpretation; do not infer intention from politeness or verbosity.
5. Identify whether the learner is present, attentive and able to receive; a sent message is not an episode until uptake is possible.
6. Register the episode with consent and privacy constraints.
7. If evidence is insufficient, mark it as ambiguous rather than forcing a teaching label.

**Failure branches:** teaching inferred from monologue; command misclassified as instruction; learner absence ignored.  
**Recovery:** downgrade to ambiguous, request clarification, or record a non-teaching event.

### A.2. Algorithm 26 — Establish authority, consent and limits

**Input:** teacher identity, domain, learner identity, institutional context.  
**Output:** TeachingAuthority decision with scope and limits.

1. Establish the teacher's competence evidence for the specific domain and level.
2. Separate competence from formal permission to instruct, assess or certify.
3. Establish the learner's consent, assent or lawful authorization; record dissent and its consequences.
4. Identify vulnerable learners and additional protections.
5. Declare the domain scope, depth and prohibited content.
6. Declare conflicts of interest and institutional pressures.
7. Set expiry and revocation conditions.
8. Provide a challenge path for the learner and for third parties affected by the instruction.
9. If authority or consent is absent, restrict the interaction to non-directive information provision or stop.

**Failure branches:** expertise treated as blanket authority; consent assumed from attendance; pressure to produce compliant learners.  
**Recovery:** suspend the episode, obtain authorization, or reassign to a qualified teacher.

### A.3. Algorithm 27 — Build and refresh the learner model

**Input:** prior records, diagnostic probes, observed attempts, learner self-report.  
**Output:** versioned LearnerModel with uncertainty.

1. Estimate prior knowledge at the level of specific prerequisites, not a single global score.
2. Identify likely misconceptions, not only missing facts.
3. Estimate working-memory and attention constraints relevant to the task.
4. Record access needs, language proficiency, sensory limits and cultural context where relevant and permitted.
5. Distinguish measured evidence from inference and from learner self-report.
6. Attach uncertainty to every estimate; a wrong learner model can cause a correct explanation to fail.
7. Use low-stakes diagnostic probes rather than assuming from age, credential or fluency.
8. Update the model only from evidence, not from compliance or politeness.
9. Mark staleness; knowledge decays and contexts change.

**Failure branches:** learner model copied from a population stereotype; self-report treated as measurement; model frozen after initial assessment.  
**Recovery:** run a discriminating probe, widen uncertainty, and revise the instructional plan.

### A.4. Algorithm 28 — Protect autonomy and epistemic integrity

**Input:** instructional content, authority relation, learner vulnerability.  
**Output:** integrity decision with modifications or refusal.

1. Distinguish teaching from indoctrination: are claims open to evidence, challenge and exit?
2. Disclose uncertainty, contested claims and the limits of the teacher's competence.
3. Do not use authority, fear, dependency or repetition to install a belief that cannot be questioned.
4. Preserve the learner's right to disagree, ask for reasons and leave.
5. Detect manipulation: hidden agendas, selective evidence, fabricated consensus, exploitation of emotion.
6. Protect vulnerable learners from coercive instruction and from being used as instruments of the teacher's goals.
7. Avoid teaching false certainty in domains where evidence is incomplete.
8. Provide a challenge path and record unresolved disagreement.
9. Refuse instruction that requires deception or harm as a condition of learning.

**Failure branches:** compliance rewarded as understanding; dissent punished; uncertainty erased to simplify.  
**Recovery:** restore disclosure, reopen challenge, and escalate if coercion persists.

### A.5. Algorithm 29 — Record provenance and version transmitted knowledge

**Input:** knowledge source, transformations, curriculum version.  
**Output:** KnowledgeProvenance and CurriculumVersion updates.

1. Record the source chain: primary evidence, derived summaries, translations, simplifications.
2. Mark primary versus derived status and the transformations applied.
3. Preserve uncertainty intervals, counterexamples and known failures.
4. Record the evidence class for each material claim.
5. Record permission, license, privacy and retention constraints.
6. When knowledge changes, create a new version; do not silently overwrite the old one.
7. Notify learners and dependent curricula of material corrections.
8. Keep the correction history; an error that was taught must be traceable.
9. Do not present a simplified teaching representation as the complete normative source.

**Failure branches:** derived summary presented as primary evidence; correction erases the earlier version; provenance lost in translation.  
**Recovery:** reconstruct the chain from the audit trail, mark the gap, and reissue with correction.

### A.6. Algorithm 30 — Measure transmission fidelity and prepare the next teacher

**Input:** source knowledge, receiver performance, onward teaching.  
**Output:** TransmissionRecord with fidelity, distortion and readiness decision.

1. Separate content fidelity from pedagogical adaptation: adaptation is legitimate, distortion is not.
2. Measure what was omitted, added, strengthened or weakened.
3. Test the receiver's independent performance before authorizing onward transmission.
4. Distinguish “can reproduce” from “can teach”: teaching requires a learner model and diagnosis.
5. Prepare the next teacher with the objective, prerequisite graph, known misconceptions and assessment criteria.
6. Warn about common transmission errors and overgeneralizations.
7. Track recursive generation depth; repeated model-to-model transmission can degrade diversity and grounding.
8. Require provenance for onward claims; forbid citogenesis and fabricated authority.
9. Retire or correct curriculum content that fails replication or becomes outdated.
10. Record the fidelity decision and its limits.

**Failure branches:** fluent receiver authorized to teach without assessment; adaptation silently changes the claim; recursive transmission collapses distinctions.  
**Recovery:** add independent assessment, restore the omitted structure, and mark the degradation.

### A.7. No-simplification governance

**ITHINK_NO_SIMPLIFICATION = TRUE**

No contributor, model, agent or reviewer may simplify this specification by removing a branch, condition, counterexample, uncertainty field, evidence distinction, safety gate, alternative hypothesis, provenance link or test that can change correctness, interpretation, transfer, reproducibility or safety.

Compression is allowed only when:
- the complete source procedure remains available;
- the transformation is semantics-preserving;
- all edge cases and invariants remain testable;
- the reduction is explicitly reviewed;
- no evidence level is silently upgraded;
- no unverified capability is represented as completed.

A shorter implementation is not automatically a better implementation. Preserve the full algorithmic contract even when a particular runtime implements only a declared subset. Teaching that omits diagnosis, transfer or provenance is not a simplified version of this algorithm; it is a different, weaker procedure and must be labeled as such.


### A.8. Additional sources carried over from the v1.0 draft


The following bibliographic entries appeared in the draft bibliography and are absent from the merged source list. They are retained so that no evidence base is lost.

1. Franks, N. R., & Richardson, T. (2006). **Teaching in tandem-running ants.** *Nature*, 439(7073), 153. Tandem running involves feedback and cost; the mechanism is specific to the species' navigation system. DOI: https://doi.org/10.1038/439153a.
2. Csibra, G., & Gergely, G. (2009). **Natural pedagogy.** *Trends in Cognitive Sciences*, 13(4), 148–153. Ostensive communication, referential expectation and generic knowledge; a theory of human-specific adaptations, not a universal instructional law. DOI: https://doi.org/10.1016/j.tics.2009.01.005.
3. Csibra, G., & Gergely, G. (2011). **Natural pedagogy as evolutionary adaptation.** *Philosophical Transactions of the Royal Society B*, 366(1567), 1149–1157. Develops the adaptation claim and its limits. DOI: https://doi.org/10.1098/rstb.2010.0319.
4. Gergely, G., Bekkering, H., & Király, I. (2002). **Rational imitation in preverbal infants.** *Nature*, 415(6873), 755. Infants' imitation is sensitive to the model's constraints; copying is not blind. DOI: https://doi.org/10.1038/415755a.
5. Lyons, D. E., Young, A. G., & Keil, F. C. (2007). **The hidden structure of overimitation.** *PNAS*, 104(50), 19751–19756. Children copy causally irrelevant actions; cultural fidelity and causal inefficiency coexist. DOI: https://doi.org/10.1073/pnas.0704452104.
6. Horner, V., & Whiten, A. (2005). **Causal knowledge and imitation/emulation switching in chimpanzees and children.** *Animal Cognition*, 8(3), 164–181. Species and task differences in copying means versus outcomes. DOI: https://doi.org/10.1007/s10071-004-0239-6.
7. Wimmer, H., & Perner, J. (1983). **Beliefs about beliefs.** *Cognition*, 13(1), 103–128. False-belief understanding as a milestone for modeling another's knowledge. DOI: https://doi.org/10.1016/0010-0277(83)90004-5.
8. Krupenye, C., Kano, F., Hirata, S., Call, J., & Tomasello, M. (2016). **Great apes anticipate that other individuals will act according to false beliefs.** *Science*, 354(6308), 110–114. Anticipatory-looking evidence; interpretation remains debated. DOI: https://doi.org/10.1126/science.aaf8110.
9. Sweller, J. (1988). **Cognitive load during problem solving.** *Cognitive Science*, 12(2), 257–285. Working-memory limits and instructional design; load categories are theoretical constructs, not direct measurements. DOI: https://doi.org/10.1207/s15516709cog1202_4.
10. Kalyuga, S., Ayres, P., Chandler, P., & Sweller, J. (2003). **The expertise reversal effect.** *Educational Psychologist*, 38(1), 23–31. Support that helps novices can hinder experts. DOI: https://doi.org/10.1207/S15326985EP3801_4.
11. Hattie, J., & Timperley, H. (2007). **The power of feedback.** *Review of Educational Research*, 77(1), 81–112. Feedback about task, process and self-regulation is more effective than self-focused feedback; effects vary widely. DOI: https://doi.org/10.3102/003465430298487.
12. Kluger, A. N., & DeNisi, A. (1996). **The effects of feedback interventions on performance.** *Psychological Bulletin*, 119(2), 254–284. Feedback can harm performance; the feedback-intervention theory explains when. DOI: https://doi.org/10.1037/0033-2909.119.2.254.
13. Schultz, W. (1997). **A neural substrate of prediction and reward.** *Science*, 275(5306), 1593–1599. Reward prediction error as a learning signal; it does not exhaust human feedback or pedagogy. DOI: https://doi.org/10.1126/science.275.5306.1593.
14. Diekelmann, S., & Born, J. (2010). **The memory function of sleep.** *Nature Reviews Neuroscience*, 11(2), 114–126. Sleep-dependent consolidation; behavioral and neural evidence, with unresolved mechanism debates. DOI: https://doi.org/10.1038/nrn2762.
15. Collins, A., Brown, J. S., & Newman, S. E. (1989). **Cognitive apprenticeship.** In L. B. Resnick (Ed.), *Knowing, Learning, and Instruction* (pp. 453–494). Erlbaum. Modeling, coaching, scaffolding, articulation, reflection and exploration.
16. Ericsson, K. A., Krampe, R. T., & Tesch-Römer, C. (1993). **The role of deliberate practice in the acquisition of expert performance.** *Psychological Review*, 100(3), 363–406. Deliberate practice as a major contributor; not a sole cause. DOI: https://doi.org/10.1037/0033-295X.100.3.363.
17. Macnamara, B. N., Hambrick, D. Z., & Oswald, F. L. (2014). **Deliberate practice and performance.** *Psychological Science*, 25(8), 1608–1618. Meta-analysis finds substantial variance unexplained by practice. DOI: https://doi.org/10.1177/0956797614535810.
18. Simons, D. J., Boot, W. R., Charness, N., Gathercole, S. E., Chabris, C. F., Hambrick, D. Z., & Stine-Morrow, E. A. L. (2016). **Do “brain-training” programs work?** *Psychological Science in the Public Interest*, 17(3), 103–186. Little evidence for broad far transfer. DOI: https://doi.org/10.1177/1529100616661983.
19. Shumailov, I., Shumaylov, Z., Zhao, Y., Gal, Y., Papernot, N., & Anderson, R. (2024). **AI models collapse when trained on recursively generated data.** *Nature*, 631, 755–759. Recursive training can degrade distributions; directly relevant to machine-to-machine transmission. DOI: https://doi.org/10.1038/s41586-024-07566-y.
20. Koedinger, K. R., Corbett, A. T., & Perfetti, C. (2012). **The Knowledge-Learning-Instruction framework.** *Cognitive Science*, 36(5), 757–798. Bridges cognitive theory, learning and instructional design; a framework, not a validated universal method.
