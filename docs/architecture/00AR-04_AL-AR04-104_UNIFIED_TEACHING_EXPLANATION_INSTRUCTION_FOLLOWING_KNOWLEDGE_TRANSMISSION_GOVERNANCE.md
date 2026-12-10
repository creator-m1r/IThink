# AL-AR04-104 — Unified Teaching, Explanation, Instruction Following & Knowledge Transmission Governance

**Document class:** AL-AR04 / substrate-independent cognitive algorithm specification  
**Версия (Version):** 1.0  
**Статус (Status):** Research-to-engineering specification; hypotheses and implementation contracts are explicitly separated.  
**Predecessors:** AL-AR04-097 (evidence integration), AL-AR04-098 (concept formation and consolidation), AL-AR04-099 (analogical mapping), AL-AR04-100 (causal reasoning and explanation), AL-AR04-101 (causal planning and action selection), AL-AR04-102 (social cognition and joint coordination), AL-AR04-103 (communication and meaning negotiation).  
**Next:** AL-AR04-105 — Unified Open-Ended Inquiry, Theory Competition & Discovery Governance.

## 1. Purpose

This specification describes teaching as an observable, testable process by which one system—or a human, animal or organization—intentionally changes the conditions under which another system can acquire knowledge, skill or judgement, and then verifies whether the intended change occurred. Teaching is not defined by the transmission of text. It is defined by a cycle:

`teaching event → learner model → objective → prerequisite check → representation → demonstration → learner production → diagnosis → feedback → faded support → transfer test → consolidation → provenance`

Each arrow is separately auditable. A message sent is not a lesson received. A lesson received is not knowledge acquired. Knowledge acquired in the training context is not transfer. Transfer is not proof of understanding in every context. Understanding is not proof of consciousness or biological equivalence.

The target is a portable algorithmic account. The same procedure may execute in a classroom, a human–machine interaction, an animal model, a robot, a distributed computer or a hybrid system. Portability means preservation of functional contracts and evidence requirements, not identity of implementation, medium or species.

## 2. Scope and non-goals

Included:
- intentional instruction, explanation, demonstration, coaching, correction and curriculum design;
- teaching in humans, non-human animals and machines, analysed with species- and substrate-appropriate criteria;
- learner modeling: prior knowledge, misconceptions, capacity, motivation, access needs and epistemic state;
- prerequisite graphs and curriculum sequencing;
- selection of representations: examples, rules, mechanisms, analogies, simulations, worked examples, exploration;
- demonstration, imitation, emulation, guided practice and fading of support;
- diagnosis of errors at the earliest causal stage;
- feedback that changes performance without humiliation or manipulation;
- assessment of retention, transfer and independent performance;
- scheduling of spacing, retrieval, interleaving and consolidation;
- knowledge provenance, versioning and faithful onward transmission;
- machine-to-machine instruction, distillation and recursive training;
- detection of indoctrination, coercion, manipulation and counterfeit teaching;
- teaching ethics, consent, privacy and protection of vulnerable learners.

Not claimed:
- that every transfer of information is teaching;
- that animal teaching is identical to human pedagogy;
- that human pedagogy is the universal standard for all learners;
- that fluent explanation proves understanding in the explainer or the learner;
- that a learner's agreement proves comprehension;
- that a passed test proves durable competence;
- that matching instruction to a sensory “learning style” improves learning;
- that deliberate practice alone explains expertise;
- that training on model-generated content preserves knowledge indefinitely;
- that functional replication establishes consciousness or biological equivalence.

## 3. Evidence discipline and levels of inference

Every claim and implementation test MUST be tagged by evidence class:

- **E0 — raw observation:** recorded speech, gesture, gaze, demonstration, response, latency, error, artifact or action.
- **E1 — operational annotation:** reproducible coding of a teaching episode, learner attempt, feedback move or transfer test with a stated protocol.
- **E2 — behavioral inference:** a controlled hypothesis about acquisition, retention, transfer or instructional function.
- **E3 — developmental / comparative inference:** trajectory across age, expertise, species, culture or ecological niche.
- **E4 — intervention / lesion / perturbation:** causal evidence from training manipulation, ablation, deprivation, stimulation or controlled tutoring; confounds remain explicit.
- **E5 — neural measurement:** electrophysiology, EEG/MEG, fMRI, intracranial recording or other neural observation. A correlate is not a complete algorithm.
- **E6 — computational model:** an executable account whose predictions are compared with held-out behavioral data.
- **E7 — replication / cross-task robustness:** independent reproduction and transfer beyond the original paradigm.

A single study may support one level and not another. Animal teaching claims require operational criteria and ecological controls. A human instructional effect may fail to replicate across populations. An engineered system may pass a benchmark without using the same representation or process as a person or animal.

## 4. Core operational distinctions

1. **Information transfer vs. teaching:** transferring data does not require a model of the learner; teaching does, at least minimally.
2. **Teaching vs. shaping:** shaping reinforces successive approximations without representing what the learner knows; teaching selects evidence and support based on that representation.
3. **Teaching vs. telling:** telling is a production act; teaching includes reception, diagnosis and verification.
4. **Instruction vs. command:** an instruction aims at competence; a command aims at compliance. Compliance is not learning.
5. **Explanation vs. justification:** explanation answers “how/why does this happen”; justification answers “why should this be accepted or done.”
6. **Demonstration vs. imitation:** demonstration is the model's observable act; imitation is the learner's reproduction of means, not only outcomes.
7. **Imitation vs. emulation:** imitation copies the model's actions; emulation reproduces the outcome by another route.
8. **Overimitation vs. causal learning:** copying causally irrelevant steps can support cultural fidelity while propagating inefficiency.
9. **Scaffolding vs. rescue:** scaffolding is temporary support that fades; rescue removes the difficulty permanently and may prevent learning.
10. **Feedback vs. praise:** feedback carries information about the gap to a criterion; praise evaluates the person or performance.
11. **Assessment vs. grading:** assessment produces evidence of competence; grading is a social and institutional judgement.
12. **Fluency vs. understanding:** fluent reproduction can coexist with fragile, context-bound knowledge.
13. **Training performance vs. transfer:** performance in the taught condition is not evidence of use in a novel condition.
14. **Curriculum vs. content list:** curriculum orders prerequisites, practice and assessment toward an objective.
15. **Education vs. indoctrination:** education keeps claims open to evidence and challenge; indoctrination closes them.
16. **Expertise vs. authority:** competence to teach a domain is not the same as formal permission to instruct or assess.
17. **Faithful transmission vs. copying:** fidelity preserves essential structure and uncertainty; copying may reproduce errors and irrelevant details.
18. **Model collapse vs. knowledge growth:** recursive training on generated content can degrade distributional diversity and factual grounding.

## 5. Portable data model

All records are append-only or versioned. A revision creates a new record with provenance; no operation silently overwrites the only copy of an earlier state.

### 5.1 TeachingEpisode
- episode_id, teacher_id, learner_ids, mode (explanation, demonstration, coaching, correction, curriculum, assessment);
- channel, time_window, environment_ref, consent_or_authority_ref;
- observable_teacher_actions, observable_learner_actions;
- declared_objective, actual_objective_hypothesis;
- privacy_classification, recording_scope, provenance.

### 5.2 TeachingAuthority
- authority_id, teacher_id, domain_scope, role;
- competence_evidence_refs, formal_permission_ref, limits;
- conflict_of_interest, expiry, revocation_conditions;
- assessed_by, challenge_path.

### 5.3 LearnerModel
- learner_id, model_version, prior_knowledge_estimates;
- known_prerequisites, misconceptions, error_patterns;
- working_memory_and_attention_constraints, access_needs;
- motivation_and_affect_hypotheses, autonomy_constraints;
- uncertainty, evidence_refs, last_updated, staleness_flags.

### 5.4 LearningObjective
- objective_id, target_capability, observable_criterion;
- retention_horizon, transfer_conditions, acceptable_error;
- assessment_method, independence_requirements;
- prerequisite_refs, risk_class, owner.

### 5.5 PrerequisiteNode
- node_id, capability, dependency_edges, evidence_of_mastery;
- common_false_prerequisites, diagnostic_probe;
- curriculum_position, alternative_routes;
- uncertainty and population_dependence.

### 5.6 InstructionalStrategy
- strategy_id, objective_ref, learner_model_ref;
- representation_type (worked example, rule, mechanism, analogy, simulation, guided discovery);
- segmentation_plan, expected_cognitive_load;
- rationale, alternatives, known_failure_conditions;
- adaptation_rules, fade_schedule.

### 5.7 DemonstrationTrace
- trace_id, target_subgoals, visible_actions, hidden_actions;
- invariants_and_constraints, decision_points;
- errors_shown_and_recovered, attentional_cues;
- modality, pace, redundancy_controls;
- learner_observation_evidence.

### 5.8 LearnerAttempt
- attempt_id, learner_id, objective_ref, condition;
- produced_action_or_answer, latency, confidence;
- process_trace, hints_used, support_state;
- outcome_class, independent_or_assisted;
- environmental_confounds.

### 5.9 ErrorDiagnosis
- diagnosis_id, attempt_ref, earliest_uncertain_stage;
- candidate_causes (perception, prerequisite, procedure, representation, metacognition, motivation, ambiguity);
- supporting_and_conflicting_evidence;
- confidence, alternatives, discriminating_probe;
- recommended_feedback_ref.

### 5.10 FeedbackRecord
- feedback_id, diagnosis_ref, content;
- focus (task, process, self-regulation, self);
- specificity, actionability, timing;
- affective_and_social_risk, learner_response;
- observed_effect, delayed_effect, side_effects.

### 5.11 ScaffoldState
- scaffold_id, learner_id, objective_ref, support_level;
- active_hints, worked_steps, constraints;
- fade_criterion, current_evidence;
- reversal_conditions, independence_target.

### 5.12 TransferAssessment
- assessment_id, objective_ref, transfer_distance;
- task_novelty_dimensions, required_unchanged_elements;
- administration_conditions, independence_evidence;
- result, retention_interval, replication_status;
- generalization_limits, failure_analysis.

### 5.13 ConsolidationPlan
- plan_id, learner_id, material_refs;
- spacing_schedule, retrieval_events, interleaving_order;
- sleep_or_offline_windows, review_triggers;
- interference_risks, adherence_evidence;
- expected_decay, revalidation_date.

### 5.14 KnowledgeProvenance
- claim_or_skill_id, version, source_chain;
- primary_vs_derived_status, transformations;
- evidence_class, uncertainty, known_counterexamples;
- license_or_permission, retention_rule;
- supersedes, superseded_by, correction_history.

### 5.15 CurriculumVersion
- curriculum_id, version, objectives, prerequisite_graph_ref;
- sequence, assessment_plan, required_evidence;
- known_gaps, contested_content, bias_review;
- approval_state, review_date, retirement_plan.

### 5.16 TransmissionRecord
- transmission_id, source_knowledge_ref, receiver_id;
- channel_and_encoding, fidelity_checks;
- omissions, distortions, added_uncertainty;
- receiver_independent_verification;
- recursive_generation_depth, provenance_entropy;
- acceptance_state, challenge_state.

## 6. End-to-end algorithmic architecture

The system maintains five coupled but separately inspectable layers:

A. **Authority and consent layer:** who may teach, who may be taught, under which limits.
B. **Learner-model layer:** what the learner is estimated to know, misknow, need and be able to do.
C. **Instructional layer:** objectives, prerequisites, representations, demonstrations, practice and fading.
D. **Assessment layer:** independent evidence of retention and transfer, separated from fluency and compliance.
E. **Provenance and transmission layer:** where knowledge came from, how it changed, and what is lost when it is passed onward.

The layers exchange explicit records. The authority layer may not be bypassed by a persuasive explanation. The learner-model layer may not be treated as ground truth. The instructional layer may not mark an objective achieved because content was delivered. The assessment layer may not accept the teacher's own judgement as independent evidence where independence is required. The provenance layer may not silently discard uncertainty or counterexamples.

The process is recurrent, not linear. A failed transfer test can revise the learner model, the representation and the prerequisite graph. A diagnosed misconception can invalidate an earlier “mastered” status. New evidence about the domain can revise the curriculum and the knowledge being transmitted. Revisions preserve the prior state and the reason for change.

## 7. Algorithm 1 — Detect and register a teaching episode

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

## 8. Algorithm 2 — Establish authority, consent and limits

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

## 9. Algorithm 3 — Build and refresh the learner model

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

## 10. Algorithm 4 — Define the objective and the success criterion

**Input:** domain goal, learner model, institutional requirement.  
**Output:** LearningObjective with observable criterion, retention horizon and transfer conditions.

1. State the target capability in observable terms: what the learner will be able to do, explain or decide.
2. Specify the conditions of performance and the acceptable error.
3. Specify a retention horizon: immediate, delayed, or durable.
4. Specify transfer conditions: near, far, or novel domain combinations.
5. Separate the learning objective from the assessment method and from the grade.
6. Identify what must not be sacrificed: safety, autonomy, epistemic honesty, accessibility.
7. Declare what is out of scope; an unbounded objective cannot be assessed.
8. Obtain agreement or lawful authorization where the objective is imposed.
9. Record the objective version and its owner.

**Failure branches:** objective stated as content coverage; success defined by test-taking; transfer omitted.  
**Recovery:** rewrite in observable terms, add a transfer condition, or narrow the scope.

## 11. Algorithm 5 — Validate prerequisites and curriculum position

**Input:** objective, LearnerModel, PrerequisiteGraph, CurriculumVersion.  
**Output:** prerequisite decision with missing nodes and alternative routes.

1. Map the objective to required capabilities and sub-skills.
2. Check each prerequisite against evidence, not against course completion.
3. Distinguish a missing prerequisite from a mislearned one and from a merely unpracticed one.
4. Detect false prerequisites that add difficulty without contributing to the objective.
5. Identify alternative routes for learners with different prior knowledge or access needs.
6. Check curriculum coherence: no objective depends on content taught later.
7. Check for overload: too many new elements for available working memory.
8. If a prerequisite is missing, teach it, route around it, or revise the objective.
9. Record the decision and its evidence.

**Failure branches:** prerequisite assumed from a certificate; curriculum order contradicts dependencies; overload ignored.  
**Recovery:** insert a bridging objective, reorder the curriculum, or reduce simultaneous novelty.

## 12. Algorithm 6 — Select representation and level of abstraction

**Input:** objective, learner model, domain structure, available modalities.  
**Output:** InstructionalStrategy with rationale and alternatives.

1. Classify the target: factual recall, procedural skill, causal model, conceptual relation, judgement, or creative production.
2. Choose candidate representations: worked example, rule, mechanism, analogy, simulation, guided discovery, demonstration.
3. Match abstraction to the learner's prior knowledge; experts need less concrete support than novices.
4. Check the analogy's source and target for structural correspondence and misleading surface similarity.
5. Estimate cognitive load: intrinsic, extraneous and germane.
6. Prefer the least complex representation that preserves the causal or relational structure required by the objective.
7. Record alternatives and the reason for rejection.
8. Declare known failure conditions: analogy breakdown, example bias, simulation fidelity limits.
9. Plan a transition from the representation to independent performance.

**Failure branches:** concrete example mistaken for the concept; analogy overextended; extraneous detail increases load.  
**Recovery:** add a boundary case, switch representation, or explicitly map the analogy's limits.

## 13. Algorithm 7 — Segment and sequence instruction

**Input:** InstructionalStrategy, objective structure, learner constraints.  
**Output:** sequenced segments with pause points and review gates.

1. Decompose the target into subgoals that can be practiced and assessed separately.
2. Sequence by prerequisite and by the learner's current model, not only by textbook order.
3. Limit simultaneous new elements; separate what must be integrated later.
4. Insert pause points for retrieval, prediction or explanation rather than continuous presentation.
5. Interleave related but distinguishable cases where discrimination is the objective.
6. Avoid splitting a causal model into fragments that lose the relation between parts.
7. Mark segments that must remain contiguous: a procedure cannot be taught as unrelated facts.
8. Define a review gate at each boundary; do not proceed on delivery alone.
9. Record the sequence and the rationale for exceptions.

**Failure branches:** segmentation destroys causal structure; too many segments create fragmentation; review gates skipped.  
**Recovery:** merge or reorder segments, restore the causal chain, and run the gate.

## 14. Algorithm 8 — Demonstrate the target with visible structure

**Input:** objective, strategy, demonstration capability.  
**Output:** DemonstrationTrace with subgoals, decisions and observable evidence.

1. State the goal and the success criterion before the demonstration.
2. Make subgoals and decision points explicit; experts often omit them automatically.
3. Show the invariants and constraints that make the procedure valid.
4. Decide what to hide: automatized low-level actions may be omitted only if their omission does not create a false model.
5. Include at least one error and recovery where error handling is part of the competence.
6. Control pace and redundancy; split attention only when integration is the objective.
7. Provide attentional cues without substituting them for the learner's own discrimination.
8. Check observation: the learner must be able to report or predict a key step, not merely watch.
9. Record what was shown, what was hidden, and why.

**Failure branches:** demonstration becomes performance; hidden steps create magical understanding; errors hidden produce fragile competence.  
**Recovery:** slow down, expose the omitted decision, or add a guided attempt.

## 15. Algorithm 9 — Elicit learner production and practice

**Input:** objective, segment, scaffolding plan.  
**Output:** LearnerAttempt records with process evidence.

1. Require an active production: recall, prediction, explanation, construction or action.
2. Separate practice from assessment where stakes require independence.
3. Provide the minimum support needed to keep the attempt productive.
4. Record process, not only outcome: hints used, time, revisions, self-corrections.
5. Prefer retrieval before rereading when the objective is durable memory.
6. Use varied examples and contexts to reduce context-bound learning.
7. Avoid practice that can be completed by copying the model's surface form.
8. Stop or simplify when failure is total; continue when failure is informative.
9. Record the attempt as assisted or independent.

**Failure branches:** passive exposure counted as practice; practice only in the taught context; copying counted as competence.  
**Recovery:** redesign the task to require production, add a novel case, or reduce support gradually.

## 16. Algorithm 10 — Diagnose the error at the earliest causal stage

**Input:** LearnerAttempt, LearnerModel, objective structure.  
**Output:** ErrorDiagnosis with candidate causes and a discriminating probe.

1. Locate the earliest stage where the attempt diverged: perception, prerequisite, representation, procedure, metacognition, motivation, ambiguity.
2. Distinguish a slip from a systematic misconception.
3. Distinguish a missing prerequisite from a misapplied rule.
4. Check whether the task itself was ambiguous or the feedback criterion unclear.
5. Consider affective and social causes without using them as a default excuse.
6. Generate at least two candidate causes where evidence is compatible.
7. Design a low-stakes probe that discriminates between them.
8. Avoid diagnosing from a single error; look for a pattern.
9. Record confidence and what would change the diagnosis.

**Failure branches:** every error attributed to carelessness; every error attributed to a missing prerequisite; diagnosis from outcome alone.  
**Recovery:** run the discriminating probe, revise the diagnosis, and only then choose feedback.

## 17. Algorithm 11 — Deliver feedback that changes the gap

**Input:** ErrorDiagnosis, objective, learner state.  
**Output:** FeedbackRecord with focus, specificity and observed effect.

1. Tie feedback to the task criterion, not to the learner's worth.
2. Describe the gap between the attempt and the criterion.
3. Explain the process that produced the gap where it is known; do not invent a cause.
4. Give an actionable next step that the learner can attempt.
5. Choose timing: immediate for procedural errors, delayed for reflection where appropriate.
6. Avoid praise that replaces information; avoid comparison that triggers self-protection.
7. Preserve dignity; feedback is not an occasion for humiliation or public ranking.
8. Check uptake: can the learner restate or act on the feedback?
9. Record side effects: anxiety, disengagement, overcorrection, dependence.

**Failure branches:** feedback becomes praise or blame; feedback specifies the error but not the repair; public feedback harms.  
**Recovery:** rewrite as task-focused information, add a next attempt, or move to a private channel.

## 18. Algorithm 12 — Fade scaffolding and adapt difficulty

**Input:** ScaffoldState, repeated attempts, learner model.  
**Output:** updated support level with fade or reversal decision.

1. Define the independence target before fading begins.
2. Fade the most external support first: hints, prompts, worked steps, constraints.
3. Fade only on evidence of independent success, not on elapsed time.
4. Increase difficulty along the dimension that matters: novelty, ambiguity, time pressure, transfer distance.
5. Watch for expertise reversal: support useful to novices can interfere with experts.
6. Reverse the fade when errors increase or confidence collapses without evidence.
7. Avoid permanent rescue that removes the productive difficulty.
8. Preserve access supports that are not part of the learning target.
9. Record the fade schedule and the evidence for each step.

**Failure branches:** support removed by schedule; difficulty increased without evidence; access needs mistaken for scaffolds.  
**Recovery:** restore the last successful support level, differentiate access from learning support, and retest.

## 19. Algorithm 13 — Assess retention and transfer

**Input:** objective, learner history, assessment design.  
**Output:** TransferAssessment with distance, independence and limits.

1. Test after a delay, not only immediately.
2. Define transfer distance: near (same structure, new surface), far (new structure or domain), or open-ended.
3. Include at least one task that cannot be solved by reproducing the taught example.
4. Control for hints, cues and teacher presence; record assistance.
5. Measure the process where possible, not only the final answer.
6. Compare against a baseline that did not receive the instruction.
7. Distinguish failure of retention from failure of transfer.
8. Record the conditions under which the result should not be generalized.
9. Do not treat a single successful transfer as proof of broad competence.

**Failure branches:** immediate test treated as retention; surface change treated as transfer; teacher-assisted performance counted as independent.  
**Recovery:** add a delayed and an independent condition, or lower the claim.

## 20. Algorithm 14 — Schedule spacing, retrieval and consolidation

**Input:** material structure, retention horizon, learner constraints.  
**Output:** ConsolidationPlan with review triggers and decay estimates.

1. Space review rather than massing it.
2. Use retrieval attempts, not only restudy.
3. Interleave related categories where discrimination is required.
4. Place consolidation windows after substantial learning; sleep and offline periods can support stabilization, but the mechanism claim must remain evidence-bound.
5. Protect against interference from similar material scheduled too close.
6. Define review triggers based on predicted decay, error recurrence or context change.
7. Avoid overlearning that consumes capacity without improving durable performance.
8. Record adherence and actual intervals; a plan not followed is not evidence.
9. Revalidate when the underlying knowledge changes.

**Failure branches:** spacing plan ignores actual schedule; retrieval replaced by rereading; consolidation assumed without evidence.  
**Recovery:** adjust intervals, restore retrieval, and re-measure retention.

## 21. Algorithm 15 — Verify understanding independently of fluency and compliance

**Input:** learner's explanations, predictions, actions, confidence.  
**Output:** independent verification result with residual uncertainty.

1. Do not accept a fluent paraphrase as proof of understanding.
2. Ask the learner to predict a novel outcome, solve a transferred problem or teach the idea back.
3. Ask for a boundary case and a counterexample; understanding includes knowing where it fails.
4. Separate agreement from comprehension; a learner may repeat the teacher's conclusion without the model.
5. Check whether the learner can detect an error inserted into a familiar procedure.
6. Compare confidence with accuracy; overconfidence is evidence of an illusion, not mastery.
7. Use an assessor who is not the teacher where stakes require independence.
8. Record what was verified and what remains untested.
9. If verification fails, return to diagnosis rather than repeating the explanation louder.

**Failure branches:** teach-back scored on fluency; leading questions supply the answer; same teacher certifies without independence.  
**Recovery:** use a discriminating task, an independent assessor, or a delayed probe.

## 22. Algorithm 16 — Protect autonomy and epistemic integrity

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

## 23. Algorithm 17 — Record provenance and version transmitted knowledge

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

## 24. Algorithm 18 — Measure transmission fidelity and prepare the next teacher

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

## 25. Integrated pseudocode

```text
FUNCTION TEACHING_CYCLE(teacher, learner, domain_goal, context):
    episode = REGISTER_TEACHING_EPISODE(teacher, learner, context)
    IF episode IS NOT TEACHING:
        RETURN NON_TEACHING_OUTCOME(episode)

    authority = ESTABLISH_AUTHORITY_AND_CONSENT(teacher, learner, episode)
    IF NOT authority.valid:
        RETURN RESTRICTED_INFORMATION_ONLY(authority)

    learner_model = REFRESH_LEARNER_MODEL(learner, episode, context)
    objective = DEFINE_OBSERVABLE_OBJECTIVE(domain_goal, learner_model)
    prerequisites = VALIDATE_PREREQUISITES(objective, learner_model)

    IF prerequisites.missing_critical:
        objective = INSERT_BRIDGING_OBJECTIVE(prerequisites, objective)

    strategy = SELECT_REPRESENTATION(objective, learner_model, domain_goal)
    segments = SEGMENT_AND_SEQUENCE(strategy, learner_model)

    FOR segment IN segments:
        demonstration = DEMONSTRATE_WITH_VISIBLE_STRUCTURE(segment)
        attempt = ELICIT_LEARNER_PRODUCTION(segment, scaffold_state)
        diagnosis = DIAGNOSE_EARLIEST_CAUSAL_STAGE(attempt, learner_model)

        IF diagnosis.uncertain:
            diagnosis = RUN_DISCRIMINATING_PROBE(diagnosis, learner)

        feedback = DELIVER_PROCESS_FEEDBACK(diagnosis, objective)
        scaffold_state = ADAPT_AND_FADE(feedback, attempt, learner_model)

        IF integrity_violation(feedback, authority):
            STOP_AND_ESCALATE(integrity_violation)

        STORE_EPISODE_TRACE(segment, demonstration, attempt, diagnosis, feedback)

    transfer = ASSESS_DELAYED_TRANSFER(objective, learner, independent=True)
    consolidation = SCHEDULE_SPACING_AND_RETRIEVAL(objective, transfer)

    IF NOT transfer.passed:
        learner_model = UPDATE_FROM_FAILURE(transfer, diagnosis)
        RETURN REMEDIATION_PLAN(learner_model, objective)

    provenance = RECORD_KNOWLEDGE_PROVENANCE(objective, domain_goal)
    transmission = MEASURE_TRANSMISSION_FIDELITY(learner, objective, provenance)

    RETURN TeachingOutcome(
        objective, transfer, consolidation, provenance, transmission,
        unresolved_uncertainty=COLLECT_UNRESOLVED(...)
    )
```

The pseudocode is a contract sketch, not an implementation. Each function must preserve its evidence record and failure branches. A shortcut that skips diagnosis, independent transfer or provenance does not implement this algorithm.

## 26. Scientific-to-engineering translation rules

1. Translate the functional relation supported by the study, not the anatomical label or the species-specific medium.
2. Record species, age, expertise, culture, task, sensory ecology and response measure before comparing teaching across learners.
3. Separate behavioral evidence from neural correlates and from computational interpretation.
4. Use animal teaching criteria operationally: teacher's response to a naïve observer, some cost or no immediate benefit, and accelerated learner acquisition. Do not infer human pedagogy from superficial similarity.
5. Treat natural pedagogy, scaffolding and cognitive apprenticeship as hypotheses about effective support, not as universal laws.
6. Do not infer a unique algorithm from a brain region or a single neural correlate.
7. Use intervention studies to constrain causal claims only within their actual scope.
8. Keep competing instructional theories when evidence is compatible with more than one; specify discriminating predictions.
9. Test on held-out learners, tasks and contexts, not only on the training population.
10. Separate near transfer from far transfer and report both.
11. Do not import “learning styles” matching; the evidence does not support it as a general instructional principle.
12. Do not claim broad cognitive enhancement from narrow training without independent far-transfer evidence.
13. Treat machine-to-machine transmission as a distinct regime with its own failure modes: distillation loss, model collapse, provenance erosion and recursive error amplification.
14. Preserve uncertainty and counterexamples through every simplification used for teaching.
15. Do not let a pedagogical analogy become a factual claim about the domain.

## 27. Research programs and experimental designs

### EXP-104-01 — Teaching detection and classification
Compare human coding, animal operational criteria and machine classifiers on the same episodes. Measure agreement, false teaching attribution and sensitivity to context.

### EXP-104-02 — Learner-model accuracy
Vary prior knowledge, misconceptions and access needs. Measure whether the model predicts error types and whether instructional adaptation improves outcomes beyond a no-model baseline.

### EXP-104-03 — Prerequisite routing
Compare strict prerequisite teaching, bridging objectives and route-around designs. Measure acquisition, retention and dropout.

### EXP-104-04 — Representation selection
Compare worked examples, rules, mechanisms, analogies and guided discovery for novices and experts. Measure acquisition, transfer and cognitive load.

### EXP-104-05 — Demonstration fidelity
Vary visibility of subgoals, decision points, errors and hidden automatic steps. Measure model formation and transfer.

### EXP-104-06 — Retrieval vs. restudy
Compare retrieval practice, rereading and mixed schedules on delayed retention and transfer. Include a no-treatment control.

### EXP-104-07 — Feedback focus and timing
Compare task, process, self-regulation and self-focused feedback; immediate vs. delayed; public vs. private. Measure performance, uptake and affective side effects.

### EXP-104-08 — Scaffolding fade
Vary fade criteria (evidence-based vs. schedule-based) and reversal rules. Measure independence, error recurrence and dependence.

### EXP-104-09 — Transfer distance
Systematically vary surface, structure and domain. Measure near, far and open-ended transfer separately.

### EXP-104-10 — Spacing and consolidation
Manipulate spacing, interleaving and offline intervals. Measure durable retention and interference. Do not infer a specific neural mechanism from behavioral gain alone.

### EXP-104-11 — Illusion of understanding
Compare fluency, confidence, teach-back and independent prediction. Measure calibration and detection of inserted errors.

### EXP-104-12 — Integrity and indoctrination
Vary disclosure, challenge paths, authority pressure and selective evidence. Measure belief revision, dissent, exit behavior and resistance to manipulation.

### EXP-104-13 — Animal teaching criteria
Apply operational criteria across species and ecologies. Test whether the teacher's behavior is contingent on learner naivety and whether acquisition accelerates. Preserve alternative explanations.

### EXP-104-14 — Machine-to-machine transmission
Measure fidelity, omission, distortion and diversity loss across recursive generations. Compare distillation, textual transmission and structured knowledge transfer.

### EXP-104-15 — Curriculum revision
Introduce a correction to taught content. Measure propagation, stale-knowledge detection and whether earlier errors remain traceable.

### EXP-104-16 — Long-term maintenance
Track retention and transfer over extended intervals with repeated assessment. Measure decay, revalidation and the effect of review triggers.

## 28. Metrics

- teaching-episode classification precision, recall and calibration;
- learner-model predictive accuracy for error types and prerequisite gaps;
- objective specificity and observability rate;
- prerequisite diagnostic validity;
- representation fit and cognitive-load estimates;
- demonstration comprehension and subgoal recall;
- active production rate and independent-attempt ratio;
- diagnostic accuracy at the earliest causal stage;
- feedback uptake and repair success;
- scaffold fade success and dependence rate;
- near-transfer, far-transfer and open-ended transfer rates;
- delayed retention and decay parameters;
- calibration of learner confidence;
- integrity violations, manipulation attempts and challenge-path availability;
- provenance completeness and correction propagation;
- transmission fidelity, omission rate and recursive diversity loss;
- accessibility coverage and dropout;
- cost, latency and learner time per durable outcome.

No aggregate score may hide a critical failure. Report per learner group, per domain, per transfer distance and per risk class. A high average with a harmed vulnerable group is a failed implementation.

## 29. Invariants

1. Teaching requires at least a minimal model of the learner's state; pure broadcasting is not teaching.
2. A sent message is not a received message.
3. A received message is not acquired knowledge.
4. Acquired knowledge in the taught context is not transfer.
5. Transfer in one novel context is not universal understanding.
6. Fluency is not accepted as proof of understanding.
7. Agreement is not accepted as proof of comprehension.
8. Compliance is not accepted as evidence of learning.
9. Demonstration is not imitation.
10. Imitation is not emulation.
11. Reproducing an outcome is not understanding the process.
12. The learner model is an estimate with uncertainty, not a fact.
13. Learner self-report is not a measurement.
14. A certificate is not evidence of a prerequisite.
15. Every objective has an observable criterion or an explicit declaration that it is unassessable.
16. Assessment independence is required where the stakes demand it.
17. The teacher's own judgement is not independent assessment.
18. Feedback is tied to the task and the criterion.
19. Feedback may not humiliate, rank publicly or attack the learner's worth.
20. Praise may not substitute for information about the gap.
21. Scaffolding fades on evidence, not on schedule.
22. Access supports are not scaffolds and are not removed as a learning goal.
23. Difficulty is increased only when it serves the objective.
24. Transfer is tested after a delay and in a novel condition.
25. Near and far transfer are reported separately.
26. Retention claims state their horizon and conditions.
27. The actual spacing schedule is recorded, not only the planned one.
28. Consolidation mechanisms are not assumed beyond the evidence.
29. Knowledge provenance survives teaching, translation and simplification.
30. A pedagogical simplification is marked as such and linked to the full source.
31. Corrections create new versions; the earlier taught version remains traceable.
32. Transmission fidelity is measured, not assumed.
33. Recursive generation depth is tracked.
34. Indoctrination, coercion and manipulation are prohibited regardless of learning gains.
35. The learner's dissent, challenge and exit remain available.
36. Animal teaching claims use operational criteria and ecological controls.
37. A neural correlate is not treated as a unique cognitive algorithm.
38. Sensory “learning styles” matching is not presented as an evidence-based requirement.
39. Narrow training is not presented as broad cognitive enhancement without independent far-transfer evidence.
40. Functional implementation is not presented as proof of consciousness or biological equivalence.

## 30. Acceptance scenarios

- **AC-104-01:** a lecture is delivered but no learner uptake is observed; the system records delivery, not acquisition.
- **AC-104-02:** a learner repeats a definition verbatim but cannot apply it; the system records fluency without understanding.
- **AC-104-03:** a learner passes an immediate test but fails a delayed transfer test; the system reports retention and transfer separately.
- **AC-104-04:** a prerequisite certificate exists but the diagnostic probe fails; the system does not treat the certificate as mastery.
- **AC-104-05:** a learner's error is ambiguous between a slip and a misconception; the system runs a discriminating probe before feedback.
- **AC-104-06:** a correct answer is produced only with hints; the system records it as assisted, not independent.
- **AC-104-07:** an explanation is fluent but contains a fabricated mechanism; provenance review flags the unsupported claim.
- **AC-104-08:** a demonstration hides a critical decision; a learner fails on a novel case and the gap is traced to the omitted step.
- **AC-104-09:** an analogy is useful in one region and misleading in another; the system states the boundary.
- **AC-104-10:** a scaffold is removed on schedule and errors rise; the system restores the last successful support level.
- **AC-104-11:** an access support is mistaken for a scaffold; the system preserves it.
- **AC-104-12:** feedback is public and shames a learner; the system stops, moves to a private channel and records the violation.
- **AC-104-13:** a teacher uses authority to suppress a challenge; the integrity check blocks the episode.
- **AC-104-14:** a curriculum contains a contested claim; the system discloses the disagreement and its evidence status.
- **AC-104-15:** a correction is issued after teaching; earlier learners are notified and the correction remains traceable.
- **AC-104-16:** a receiver is fluent but fails independent assessment; onward teaching authorization is refused.
- **AC-104-17:** a model is trained recursively on its own outputs; diversity and grounding metrics trigger a stop or rollback.
- **AC-104-18:** an animal teaching claim is based only on a human-like anecdote; it is downgraded without operational criteria.
- **AC-104-19:** a brain-imaging result is used to claim a specific teaching algorithm; the claim is marked as a correlation, not a mechanism.
- **AC-104-20:** a “learning styles” adaptation is requested; the system declines to present it as evidence-based and offers tested alternatives.
- **AC-104-21:** a narrow working-memory training program is marketed as general intelligence; the system reports the far-transfer evidence limit.
- **AC-104-22:** a learner refuses the objective; the system records dissent and does not treat compliance as consent.

## 31. Failure taxonomy and recovery

- **FT-104-01. Broadcast masquerading as teaching.** No learner model, no diagnosis, no verification. Recovery: reclassify as information delivery, add the missing teaching contract or stop calling it teaching.
- **FT-104-02. Fluency illusion.** Fluent reproduction accepted as mastery. Recovery: add independent prediction, boundary cases and delayed transfer.
- **FT-104-03. Prerequisite fiction.** Course completion treated as mastery. Recovery: run a diagnostic probe and route to a bridging objective.
- **FT-104-04. Diagnosis by outcome.** Every error attributed to the same cause. Recovery: locate the earliest divergence and run discriminating probes.
- **FT-104-05. Feedback harm.** Public ranking, personal attack or praise substituting for information. Recovery: rewrite task-focused feedback, move to a private channel, repair the relationship.
- **FT-104-06. Permanent rescue.** Support never fades; dependency increases. Recovery: define independence, fade on evidence, restore only as needed.
- **FT-104-07. Access/scaffold confusion.** A necessary accommodation is removed as if it were a crutch. Recovery: separate access from learning support and restore the accommodation.
- **FT-104-08. Transfer overclaim.** One novel success presented as general competence. Recovery: report the transfer distance and the tested conditions; lower the claim.
- **FT-104-09. Spacing fiction.** A schedule is recorded but not followed. Recovery: measure adherence and actual intervals; re-plan.
- **FT-104-10. Provenance erosion.** A summary is cited as the primary source; uncertainty disappears. Recovery: reconstruct the chain, mark the simplification, correct the citation.
- **FT-104-11. Correction erasure.** A new version replaces the old without a trace. Recovery: restore the earlier version from the audit store and publish a correction record.
- **FT-104-12. Indoctrination.** Claims are closed to challenge and exit is blocked. Recovery: reopen challenge, disclose uncertainty, escalate to oversight.
- **FT-104-13. Recursive collapse.** Model-generated content loses diversity and grounding across generations. Recovery: stop recursion, restore primary data, measure and roll back.
- **FT-104-14. Authority laundering.** Expertise in one domain is used to teach unrelated domains. Recovery: narrow the scope, require domain-specific competence, disclose limits.

## 32. Implementation architecture for conventional computers

A minimal implementation can use:
- append-only event store for episodes, attempts, feedback and assessments;
- versioned learner-model store with explicit uncertainty and staleness;
- prerequisite graph with evidence edges, not credential edges;
- strategy selector constrained by objective type, learner state and available modalities;
- deterministic validators for authority, consent, objective observability and assessment independence;
- independent assessment harness separated from the teaching path;
- provenance ledger linking every taught claim to its source chain and evidence class;
- correction-propagation service with notifications and stale-content detection;
- recursion monitor for model-generated training data;
- audit interface showing what was taught, what was learned, what was tested and what remains uncertain.

A language model may propose explanations, analogies, examples or feedback. It must not be the sole authority for factual correctness, learner diagnosis, assessment, authorization or certification. Consequential transitions require independent evidence and deterministic checks.

## 33. Resource and runtime considerations

1. Separate raw interaction records from compact learner-model summaries.
2. Store media and demonstration traces by immutable references and hashes.
3. Bound learner-model complexity; retain only decision-relevant uncertainty.
4. Cache stable domain structures but invalidate them when knowledge versions change.
5. Prioritize low-latency feedback for procedural practice; defer expensive diagnosis when risk allows.
6. Support offline teaching and delayed synchronization; do not lose attempts or corrections.
7. Resolve distributed learner-model conflicts by versioned merge, not silent selection.
8. Measure learner time, teacher time, compute, latency and durable outcome together.
9. Degrade gracefully: when a modality or model is unavailable, state which teaching functions are lost.
10. Do not optimize engagement at the expense of durable learning or learner welfare.

## 34. Human oversight, privacy and teaching ethics

Teaching records can contain intimate information about a person's ignorance, errors, disabilities, motivation and social status. The system must minimize collection, restrict access, set retention limits and provide correction and deletion pathways consistent with applicable governance.

The system must not:
- infer sensitive traits or diagnose disabilities without authorization and appropriate expertise;
- use a learner's errors for ridicule, ranking or unrelated decisions;
- teach children or vulnerable adults through coercion or fear;
- treat attendance, silence or compliance as consent;
- exploit dependency to install beliefs that cannot be challenged;
- use animals in teaching experiments without welfare review and species-appropriate methods;
- present contested claims as settled or fabricated consensus as evidence;
- certify competence without independent assessment where certification has consequences;
- transmit private learner data to third parties without authorization;
- optimize for test scores while hiding harmful side effects on autonomy, wellbeing or equity.

For human and animal learners, teaching is embedded in power, welfare and cultural context. A successful teaching algorithm must respect the learner, not merely maximize the teacher's objective.

## 35. Scientific basis and interpretive limits

The scientific basis is deliberately plural. No single theory of teaching, pedagogy or knowledge transmission is treated as settled. The following sources constrain different parts of the architecture:

1. Caro, T. M., & Hauser, M. D. (1992). **Is there teaching in nonhuman animals?** *Quarterly Review of Biology*, 67(2), 151–174. Operational criteria: teacher response to a naïve observer, cost or no immediate benefit, accelerated acquisition. DOI: https://doi.org/10.1086/417553.
2. Thornton, A., & McAuliffe, K. (2006). **Teaching in wild meerkats.** *Science*, 313(5784), 227–229. Pup provisioning with scorpions varies with pup age and involves costs; a species-specific case, not a general model of pedagogy. DOI: https://doi.org/10.1126/science.1128727.
3. Franks, N. R., & Richardson, T. (2006). **Teaching in tandem-running ants.** *Nature*, 439(7073), 153. Tandem running involves feedback and cost; the mechanism is specific to the species' navigation system. DOI: https://doi.org/10.1038/439153a.
4. Raihani, N. J., & Ridley, A. R. (2008). **Experimental evidence for teaching in wild pied babblers.** *Animal Behaviour*, 75(1), 3–11. Provisioning calls and learner response; evidence is limited to the studied ecology.
5. Csibra, G., & Gergely, G. (2009). **Natural pedagogy.** *Trends in Cognitive Sciences*, 13(4), 148–153. Ostensive communication, referential expectation and generic knowledge; a theory of human-specific adaptations, not a universal instructional law. DOI: https://doi.org/10.1016/j.tics.2009.01.005.
6. Csibra, G., & Gergely, G. (2011). **Natural pedagogy as evolutionary adaptation.** *Philosophical Transactions of the Royal Society B*, 366(1567), 1149–1157. Develops the adaptation claim and its limits. DOI: https://doi.org/10.1098/rstb.2010.0319.
7. Gergely, G., Bekkering, H., & Király, I. (2002). **Rational imitation in preverbal infants.** *Nature*, 415(6873), 755. Infants' imitation is sensitive to the model's constraints; copying is not blind. DOI: https://doi.org/10.1038/415755a.
8. Lyons, D. E., Young, A. G., & Keil, F. C. (2007). **The hidden structure of overimitation.** *PNAS*, 104(50), 19751–19756. Children copy causally irrelevant actions; cultural fidelity and causal inefficiency coexist. DOI: https://doi.org/10.1073/pnas.0704452104.
9. Horner, V., & Whiten, A. (2005). **Causal knowledge and imitation/emulation switching in chimpanzees and children.** *Animal Cognition*, 8(3), 164–181. Species and task differences in copying means versus outcomes. DOI: https://doi.org/10.1007/s10071-004-0239-6.
10. Wimmer, H., & Perner, J. (1983). **Beliefs about beliefs.** *Cognition*, 13(1), 103–128. False-belief understanding as a milestone for modeling another's knowledge. DOI: https://doi.org/10.1016/0010-0277(83)90004-5.
11. Krupenye, C., Kano, F., Hirata, S., Call, J., & Tomasello, M. (2016). **Great apes anticipate that other individuals will act according to false beliefs.** *Science*, 354(6308), 110–114. Anticipatory-looking evidence; interpretation remains debated. DOI: https://doi.org/10.1126/science.aaf8110.
12. Sweller, J. (1988). **Cognitive load during problem solving.** *Cognitive Science*, 12(2), 257–285. Working-memory limits and instructional design; load categories are theoretical constructs, not direct measurements. DOI: https://doi.org/10.1207/s15516709cog1202_4.
13. Kalyuga, S., Ayres, P., Chandler, P., & Sweller, J. (2003). **The expertise reversal effect.** *Educational Psychologist*, 38(1), 23–31. Support that helps novices can hinder experts. DOI: https://doi.org/10.1207/S15326985EP3801_4.
14. Roediger, H. L., & Karpicke, J. D. (2006). **Test-enhanced learning.** *Psychological Science*, 17(3), 249–255. Retrieval practice improves delayed retention relative to restudy; effect depends on material and timing. DOI: https://doi.org/10.1111/j.1467-9280.2006.01693.x.
15. Cepeda, N. J., Pashler, H., Vul, E., Wixted, J. T., & Rohrer, D. (2006). **Distributed practice in verbal recall tasks.** *Psychological Bulletin*, 132(3), 354–380. Spacing effects and boundary conditions. DOI: https://doi.org/10.1037/0033-2909.132.3.354.
16. Rohrer, D., & Taylor, K. (2007). **The shuffling of mathematics problems improves learning.** *Instructional Science*, 35(6), 481–498. Interleaving can improve discrimination, but task design matters. DOI: https://doi.org/10.1007/s11251-007-9015-8.
17. Hattie, J., & Timperley, H. (2007). **The power of feedback.** *Review of Educational Research*, 77(1), 81–112. Feedback about task, process and self-regulation is more effective than self-focused feedback; effects vary widely. DOI: https://doi.org/10.3102/003465430298487.
18. Kluger, A. N., & DeNisi, A. (1996). **The effects of feedback interventions on performance.** *Psychological Bulletin*, 119(2), 254–284. Feedback can harm performance; the feedback-intervention theory explains when. DOI: https://doi.org/10.1037/0033-2909.119.2.254.
19. Schultz, W. (1997). **A neural substrate of prediction and reward.** *Science*, 275(5306), 1593–1599. Reward prediction error as a learning signal; it does not exhaust human feedback or pedagogy. DOI: https://doi.org/10.1126/science.275.5306.1593.
20. Diekelmann, S., & Born, J. (2010). **The memory function of sleep.** *Nature Reviews Neuroscience*, 11(2), 114–126. Sleep-dependent consolidation; behavioral and neural evidence, with unresolved mechanism debates. DOI: https://doi.org/10.1038/nrn2762.
21. Chi, M. T. H., Bassok, M., Lewis, M. W., Reimann, P., & Glaser, R. (1989). **Self-explanations.** *Cognitive Science*, 13(2), 145–182. Explaining to oneself supports understanding; not all learners do it spontaneously. DOI: https://doi.org/10.1207/s15516709cog1302_1.
22. Wood, D., Bruner, J. S., & Ross, G. (1976). **The role of tutoring in problem solving.** *Journal of Child Psychology and Psychiatry*, 17(2), 89–100. Scaffolding as temporary, responsive support. DOI: https://doi.org/10.1111/j.1469-7610.1976.tb00381.x.
23. Collins, A., Brown, J. S., & Newman, S. E. (1989). **Cognitive apprenticeship.** In L. B. Resnick (Ed.), *Knowing, Learning, and Instruction* (pp. 453–494). Erlbaum. Modeling, coaching, scaffolding, articulation, reflection and exploration.
24. Ericsson, K. A., Krampe, R. T., & Tesch-Römer, C. (1993). **The role of deliberate practice in the acquisition of expert performance.** *Psychological Review*, 100(3), 363–406. Deliberate practice as a major contributor; not a sole cause. DOI: https://doi.org/10.1037/0033-295X.100.3.363.
25. Macnamara, B. N., Hambrick, D. Z., & Oswald, F. L. (2014). **Deliberate practice and performance.** *Psychological Science*, 25(8), 1608–1618. Meta-analysis finds substantial variance unexplained by practice. DOI: https://doi.org/10.1177/0956797614535810.
26. Barnett, S. M., & Ceci, S. J. (2002). **When and where do we apply what we learn?** *Psychological Bulletin*, 128(4), 612–637. Taxonomy of transfer distance and content. DOI: https://doi.org/10.1037/0033-2909.128.4.612.
27. Pashler, H., McDaniel, M., Rohrer, D., & Bjork, R. (2008). **Learning styles: concepts and evidence.** *Psychological Science in the Public Interest*, 9(3), 105–119. The evidence does not support matching instruction to sensory learning styles. DOI: https://doi.org/10.1111/j.1539-6053.2009.01038.x.
28. Simons, D. J., Boot, W. R., Charness, N., Gathercole, S. E., Chabris, C. F., Hambrick, D. Z., & Stine-Morrow, E. A. L. (2016). **Do “brain-training” programs work?** *Psychological Science in the Public Interest*, 17(3), 103–186. Little evidence for broad far transfer. DOI: https://doi.org/10.1177/1529100616661983.
29. Shumailov, I., Shumaylov, Z., Zhao, Y., Gal, Y., Papernot, N., & Anderson, R. (2024). **AI models collapse when trained on recursively generated data.** *Nature*, 631, 755–759. Recursive training can degrade distributions; directly relevant to machine-to-machine transmission. DOI: https://doi.org/10.1038/s41586-024-07566-y.
30. Koedinger, K. R., Corbett, A. T., & Perfetti, C. (2012). **The Knowledge-Learning-Instruction framework.** *Cognitive Science*, 36(5), 757–798. Bridges cognitive theory, learning and instructional design; a framework, not a validated universal method.

### Books and foundational works for continued reading

- Vygotsky, L. S. (1978). *Mind in Society: The Development of Higher Psychological Processes*. Harvard University Press.
- Bruner, J. S. (1966). *Toward a Theory of Instruction*. Harvard University Press.
- Tomasello, M. (1999). *The Cultural Origins of Human Cognition*. Harvard University Press.
- Henrich, J. (2015). *The Secret of Our Success*. Princeton University Press.
- Boyd, R., & Richerson, P. J. (1985). *Culture and the Evolutionary Process*. University of Chicago Press.
- Mesoudi, A. (2011). *Cultural Evolution*. University of Chicago Press.
- Wiliam, D. (2011). *Embedded Formative Assessment*. Solution Tree Press.
- Clark, R. C., & Mayer, R. E. (2016). *e-Learning and the Science of Instruction* (4th ed.). Wiley.

Books provide theoretical synthesis and historical context. They are not treated as primary experimental evidence where their claims require separate evaluation. The presence of a citation does not mean that the cited work endorses this architecture.

## 36. Open questions and falsifiable hypotheses

- **H1:** Explicit learner models with uncertainty will reduce misdiagnosed errors and improve transfer compared with a one-size explanation baseline.
- **H2:** Requiring active production before feedback will increase delayed retention relative to explanation-only instruction.
- **H3:** Independent delayed transfer tests will detect fluent-but-fragile competence that immediate quizzes miss.
- **H4:** Evidence-based fading will reduce dependence without reducing final performance compared with schedule-based fading.
- **H5:** Process-level feedback will produce better repair and less defensiveness than self-focused feedback, with measurable moderation by public versus private delivery.
- **H6:** Provenance-tracked corrections will reduce the persistence of taught errors compared with uncorrected curriculum updates.
- **H7:** Recursive machine-to-machine transmission will show measurable diversity loss and grounding decay beyond a depth threshold; structured provenance and primary-data mixing will slow it.
- **H8:** Operational animal-teaching criteria will reduce false positive teaching attributions compared with anecdotal coding.
- **H9:** Integrity safeguards will reduce indoctrination-like outcomes without reducing legitimate learning gains in contested domains.
- **H10:** Spacing and retrieval schedules adapted to actual adherence will predict durable retention better than planned schedules alone.

Each hypothesis requires a null model, predeclared outcomes, a confound register, exclusion rules and a replication plan. Negative and null results must be retained.

## 37. Completion criteria

AL-AR04-104 is not implemented merely because the system can generate an explanation, deliver a lesson or follow an instruction. Completion requires:

1. teaching-episode registration with evidence and ambiguity handling;
2. authority, consent and scope checks;
3. versioned learner models with uncertainty;
4. observable objectives with retention and transfer conditions;
5. prerequisite validation by evidence, not credentials;
6. justified representation selection and declared failure conditions;
7. sequenced instruction with review gates;
8. demonstrations that expose relevant structure;
9. active learner production and process traces;
10. earliest-stage error diagnosis with discriminating probes;
11. task-focused feedback with side-effect monitoring;
12. evidence-based fading and access accommodation separation;
13. delayed near- and far-transfer assessment;
14. spacing, retrieval and consolidation plans with adherence records;
15. independent verification of understanding;
16. integrity safeguards against indoctrination and manipulation;
17. provenance, versioning and correction propagation;
18. transmission fidelity and recursive-generation monitoring;
19. safety, privacy, welfare and authorization guards;
20. reproducible experiments and acceptance tests;
21. documented unsupported functions and open hypotheses.

## 38. No-simplification governance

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

## 39. Relationship to the unified cognitive architecture

AL-AR04-104 connects:
- AL-AR04-074 long-term memory: encoded knowledge, provenance and consolidation;
- AL-AR04-082 self-model and calibration: the learner's and teacher's uncertainty about competence;
- AL-AR04-083 controlled change: curriculum and knowledge revisions;
- AL-AR04-085 explanation and contestation: reasons, challenge and dissent;
- AL-AR04-087 assurance case: evidence and residual risk in claims of learning;
- AL-AR04-093 episodic segmentation and retrieval: teaching episodes and context;
- AL-AR04-095 prediction error: surprise, correction and model revision;
- AL-AR04-097 evidence integration: conflicting sources and reliability;
- AL-AR04-098 concept formation and consolidation: durable knowledge structures;
- AL-AR04-099 analogical mapping: explanatory analogies and their limits;
- AL-AR04-100 causal explanation: mechanisms, counterfactuals and why-questions;
- AL-AR04-101 planning and action: instruction that changes what the learner does;
- AL-AR04-102 social cognition: learner models, intention, authority and joint activity;
- AL-AR04-103 communication: signals, reference, common ground and repair.

The resulting architecture treats teaching as a cognitive process spanning perception, memory, concept formation, social inference, communication, action and verification—not as text delivery or model distillation alone.

**Final principle:** teaching is demonstrated only when a learner's independent performance, retention and transfer change in the intended direction under conditions that preserve autonomy, evidence and provenance. Fluency, compliance and agreement are not substitutes. Similarity to human or animal pedagogy is a research claim to be tested, never a shortcut to claiming consciousness or biological equivalence.
