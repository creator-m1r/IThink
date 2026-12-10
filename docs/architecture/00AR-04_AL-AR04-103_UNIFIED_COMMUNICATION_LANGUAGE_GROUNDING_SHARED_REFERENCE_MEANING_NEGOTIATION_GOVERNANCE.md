# AL-AR04-103 — Unified Communication, Language Grounding, Shared Reference & Meaning Negotiation Governance

**Document class:** AL-AR04 / substrate-independent cognitive algorithm specification  
**Status:** Research-to-engineering specification; hypotheses and implementation contracts are explicitly separated.  
**Predecessors:** AL-AR04-097 (evidence integration), AL-AR04-098 (concept formation), AL-AR04-099 (analogical mapping), AL-AR04-100 (causal explanation and counterfactuals), AL-AR04-101 (causal planning and action selection), AL-AR04-102 (social cognition and joint coordination).  
**Next:** AL-AR04-104 — Teaching, Explanation, Instruction Following & Knowledge Transmission Governance.

## 1. Purpose

This specification describes communication as an observable, testable sequence of operations that transforms signals into candidate shared references, context-sensitive interpretations, coordinated updates of knowledge, and actions whose outcomes can be checked. It does not define language as text generation alone, nor assume that every communicative signal has a human-like intention or a single stable meaning.

The target is a portable algorithmic account. A procedure may execute in a human learner, an animal-learning model, a robot, a conventional program, a distributed computer, or a hybrid system. Portability means preservation of functional contracts, not identity of implementation or biological mechanism.

The central loop is:

`signal/event → segmentation → candidate structure → context alignment → reference hypothesis → semantic composition → pragmatic inference → response → grounding test → repair/update`

Each arrow is a separately auditable transition. A received string is not automatically a decoded message; a decoded message is not automatically understood; a plausible interpretation is not automatically shared; a successful prediction is not proof of conscious experience.

## 2. Scope and non-goals

Included:
- communicative events across acoustic, visual, tactile, chemical, gestural, spatial, symbolic and machine-readable channels;
- signal detection, segmentation, temporal alignment and turn structure;
- learning statistical regularities without assuming that frequency alone equals meaning;
- mapping signals to objects, events, actions, properties, relations and abstract concepts;
- reference resolution, deixis, joint attention, common ground and discourse context;
- compositional interpretation, ambiguity management, pragmatic inference and calibrated uncertainty;
- multimodal grounding, sensorimotor and episodic links, and abstract/non-perceptual representations;
- dialogue state, clarification, confirmation, correction, repair and negotiated conventions;
- communication between agents with different sensors, bodies, languages, abilities, goals and knowledge;
- translation between natural language, formal representations, action plans and structured data;
- evaluation of whether a receiver's interpretation supports correct prediction or action;
- learning, forgetting, drift, provenance, privacy and safety.

Not claimed:
- that animal signals are simply primitive human words;
- that every animal communication system contains syntax, compositional semantics or Gricean informative intentions;
- that a language model's fluent output proves grounded understanding;
- that a word has one context-free meaning;
- that sensory-motor reenactment is necessary for every semantic operation;
- that a neural correlate identifies a unique algorithm;
- that functional replication establishes consciousness or biological equivalence.

## 3. Evidence discipline and levels of inference

Every claim and every implementation test MUST be tagged by evidence class:
- **E0 — raw observation:** waveform, image, movement, response latency, choice, error, or recorded action.
- **E1 — operational annotation:** reproducible segmentation, event label, referent label, or behavioral coding with stated protocol.
- **E2 — behavioral inference:** a hypothesis about discrimination, reference, learning, prediction, or communicative function supported by controlled behavior.
- **E3 — developmental / comparative inference:** trajectory across age, learning history, ecological niche, or species.
- **E4 — intervention / lesion / perturbation:** causal evidence from manipulation, lesion, stimulation, sensory deprivation, or controlled training; confounds remain explicit.
- **E5 — neural measurement:** electrophysiology, EEG/MEG, fMRI, intracranial recording, or other neural observation. Neural correlation is not by itself a complete algorithm.
- **E6 — computational model:** an executable account whose predictions are compared with data.
- **E7 — replication / cross-task robustness:** independent reproduction and transfer beyond the original paradigm.

A single result may support one level and not another. Species comparisons require separate operational definitions and ecological controls. A behavioral similarity does not establish homologous mechanism. An engineered system may pass a functional benchmark without proving it uses the same internal representation as an animal or person.

## 4. Core operational distinctions

1. **Signal vs. message:** signal is an observable physical event; message is a candidate interpretation assigned under a model.
2. **Correlation vs. reference:** a signal correlated with an object is not necessarily used to refer to it.
3. **Detection vs. attention:** detecting a signal does not prove that it became the focus of processing.
4. **Parsing vs. comprehension:** identifying units and structure does not prove that a coherent situation model was formed.
5. **Meaning vs. use:** lexical/conceptual knowledge and context-dependent communicative use interact but are not identical.
6. **Speaker intention vs. receiver inference:** a receiver can infer an intention incorrectly; intention is not directly observable.
7. **Common ground vs. private knowledge:** information available to one participant is not automatically shared.
8. **Agreement vs. accuracy:** participants can agree on a false interpretation.
9. **Fluency vs. grounding:** fluent continuation can occur without reliable reference to external states.
10. **Embodied support vs. mandatory embodiment:** perceptual and motor systems can contribute to meaning, but semantic processing may also use abstract, linguistic and relational representations.
11. **Compositionality vs. sequence memorization:** a system must be tested on novel combinations, not only familiar strings.
12. **Translation vs. substitution:** replacing words across languages is insufficient if referents, roles, constraints or pragmatic force change.

## 5. Portable data model

All records are append-only events or versioned states. Mutations create a new revision with provenance; no operation silently overwrites the only copy of an earlier interpretation.

### 5.1 SignalEvent
- event_id, source_agent_id, receiver_agent_id, channel, payload_reference, onset, offset, sampling_metadata;
- signal_quality, noise_estimate, detection_confidence, segmentation_candidates;
- environment_context_ref, sensor_context_ref, privacy_classification;
- raw_data_hash, acquisition_method, calibration_version.

### 5.2 SignalUnit
- unit_id, parent_event_id, modality, temporal_or_spatial_extent;
- candidate_boundary, boundary_confidence, feature_vector_ref;
- learned_unit_hypotheses, segmentation_model_version;
- alternative_segmentations, unresolved_boundary_flags.

### 5.3 SymbolHypothesis
- symbol_id, form_or_pattern, channel, variant_set;
- distributional_contexts, production_contexts, receiver_populations;
- candidate_function, confidence, counterexamples;
- acquisition_history, model_version, provenance_refs.

### 5.4 ReferentHypothesis
- referent_id, entity_or_event_ref, temporal_scope, spatial_scope;
- candidate_relation_to_signal, evidence_refs, confidence;
- alternatives, distinguishing_observations, validity_interval;
- identity_uncertainty, source_agent_perspective.

### 5.5 ConceptRepresentation
- concept_id, concept_version, label_variants, defining_relations;
- perceptual_features, action_affordances, causal_roles;
- episodic_examples, semantic_facts, linguistic_links;
- abstract_relations, prototype_or_exemplar_basis;
- known_exceptions, uncertainty, source_lineage.

### 5.6 ContextFrame
- context_id, participants, shared_task, active_goal;
- time_window, place_or_environment, discourse_history;
- visible_objects, accessible_events, presupposition_candidates;
- attention_evidence, common_ground_candidates;
- context_conflicts, expiration_conditions.

### 5.7 InterpretationHypothesis
- interpretation_id, signal_event_id, structure_candidate;
- lexical_candidates, syntactic_or_relational_structure;
- referent_assignments, semantic_composition;
- pragmatic_inferences, inferred_speech_act_or_signal_function;
- confidence_vector, alternative_readings, unresolved_slots;
- prediction_set, disconfirming_evidence, provenance.

### 5.8 GroundingTest
- test_id, interpretation_id, predicted_observable_consequence;
- test_channel, test_protocol, safety_gate, expected_outcomes;
- observed_outcome, result_class, evaluator, timestamp;
- confound_register, replication_status.

### 5.9 DialogueState
- dialogue_id, participants, turn_index, current_topic;
- commitments, open_questions, accepted_referents;
- disputed_interpretations, repair_status, shared_conventions;
- participant_specific_knowledge, expiry_and_revalidation_rules.

### 5.10 MeaningNegotiation
- negotiation_id, candidate_convention, participants;
- proposals, counterproposals, examples, boundary_cases;
- acceptance_evidence, dissent, scope, revision;
- stability_tests, withdrawal_conditions.

### 5.11 CommunicationAct
- act_id, producer, intended_recipient_set, channel;
- content_representation, pragmatic_force_hypothesis;
- delivery_state, attention_state, comprehension_state;
- response_state, authorization_state, provenance.

### 5.12 SemanticUpdate
- update_id, target_concept_or_symbol, old_version, new_version;
- supporting_evidence, conflicting_evidence, generalization_scope;
- regression_tests, rollback_pointer, approval_state.

### 5.13 TranslationAlignment
- alignment_id, source_representation, target_representation;
- aligned_entities, roles, relations, temporal/aspectual features;
- untranslatable_or_missing_content, confidence, alternatives;
- pragmatic_force_preservation, verification_examples.

### 5.14 CommunicativeRisk
- risk_id, ambiguity, consequence_severity, reversibility;
- affected_agents, privacy_or_security_class, manipulation_risk;
- confirmation_requirement, safe_fallback, authorization.

## 6. End-to-end algorithmic architecture

The system maintains three coupled but separately inspectable layers:
A. **Signal layer:** physical observations, segmentation, channel quality and timing.
B. **Interpretation layer:** candidate symbols, structures, concepts, references and pragmatic hypotheses.
C. **Interaction layer:** participant perspectives, common ground, dialogue commitments, repair and action consequences.

The layers exchange explicit records. The signal layer may not write a semantic fact directly. The interpretation layer may not mark a fact as shared merely because it generated an answer. The interaction layer may not treat a commitment as executed until evidence of execution exists.

The pipeline is not strictly linear. It is a recurrent hypothesis-testing system: later context can revise earlier segmentation; a grounding failure can trigger a new parse; a changed referent can revise the dialogue state; new sensor evidence can alter a word's learned concept boundary. Revisions must preserve the previous state and the reason for change.

## 7. Algorithm 1 — Detect and register communicative event

**Input:** continuous or event-triggered sensory streams, channel metadata, receiver state.  
**Output:** one or more SignalEvent candidates with quality and uncertainty.  
**Procedure:**
1. Acquire the raw stream with source, time base, sensor identity and calibration.
2. Estimate background noise and channel-specific corruption.
3. Detect candidate events without assuming communicative intent.
4. Preserve low-confidence events when downstream cost of omission is high.
5. Separate overlapping sources when the channel permits; otherwise mark source mixture.
6. Estimate onset, offset and temporal uncertainty.
7. Record whether the receiver could physically access the event.
8. Compare against known environmental causes and non-communicative events.
9. Assign a provisional event class: communicative candidate, environmental event, artifact, or unresolved.
10. Store raw evidence and hashes before interpretation.
11. Emit alternative event boundaries and source attributions.
12. Trigger re-acquisition or alternate sensor only when permitted and useful.
13. Never convert event detection into a claim of comprehension or intention.

**Failure branches:** clipping, missing channel, source collision, clock drift, spoofed signal, sensor saturation, unknown modality.  
**Acceptance:** same raw input and configuration reproduce event boundaries within declared tolerance; uncertainty is retained.

## 8. Algorithm 2 — Segment streams into candidate units

1. Generate multiple segmentation candidates using acoustic, visual, temporal, spatial or tactile boundaries.
2. Use pauses, transitions, repetition, co-occurrence and learned regularities as evidence, not absolute rules.
3. Preserve continuous and overlapping-unit alternatives.
4. Estimate boundary confidence and duration distributions.
5. Compare segmentation candidates against previously observed patterns.
6. Avoid forcing unfamiliar sequences into known units.
7. Detect nested or hierarchical structure where evidence supports it.
8. Store unit-to-parent relations and original sample offsets.
9. Test whether a segmentation predicts recurrence or functional contrasts.
10. Retain uncertainty when boundaries are gradual or channel-dependent.
11. Re-segment when later context or new data materially changes the posterior ranking.
12. Version the segmentation model and record why a boundary changed.

**Failure branches:** false word boundary, over-segmentation, under-segmentation, coarticulation, continuous gesture, multimodal synchrony failure.  
**Acceptance:** novel sequences can be represented without destructive forced alignment.

## 9. Algorithm 3 — Learn distributional and sequential regularities

1. Collect contexts in which candidate units occur.
2. Normalize only for known acquisition differences; retain original frequencies.
3. Estimate co-occurrence, transition, positional and conditional distributions.
4. Track source, participant, task, environment and temporal regime.
5. Separate statistical regularity from semantic interpretation.
6. Compare whether a pattern predicts next-unit, event-class or action distributions.
7. Test on held-out contexts and novel combinations.
8. Detect frequency confounds caused by repeated demonstrations or correlated sources.
9. Maintain separate estimates for individuals and populations when variation matters.
10. Use prediction error to revise distributions, but do not treat surprise alone as evidence of meaning.
11. Record negative examples and unobserved-but-possible contexts.
12. Detect distribution shift and suspend confident generalization when necessary.
13. Permit learning without immediate reward or explicit feedback when the paradigm supports it.
14. Evaluate transfer to new speakers, animals, environments, channels and tasks.

**Failure branches:** spurious association, frequency domination, dataset leakage, speaker identity confound, nonstationarity, rare but meaningful signal.  
**Acceptance:** model reports calibration and out-of-distribution uncertainty, not only next-token accuracy.

## 10. Algorithm 4 — Generate symbol-to-referent hypotheses

1. Enumerate entities, events, properties, actions and relations available in the current context.
2. Register which candidates were perceptually accessible to each participant.
3. Align signal timing with gaze, pointing, orientation, manipulation, movement or other relevant cues when present.
4. Generate candidate reference mappings, including non-referential functions such as arousal, contact, warning or turn regulation.
5. Compare candidate mappings across repeated contexts.
6. Estimate whether the signal distinguishes one candidate from alternatives.
7. Test generalization across exemplars, locations, individuals and time.
8. Distinguish reference to an individual, category, event, relation, location or action.
9. Record whether the signal may be indexical, iconic, conventional, learned, or mixed.
10. Do not infer a referent solely from simultaneous occurrence.
11. Keep competing mappings and identify the observation that would discriminate them.
12. Update only the scope supported by evidence.

**Failure branches:** false referent due to gaze bias, observer expectation, co-occurrence confound, signal manipulation, multiple simultaneous referents.  
**Acceptance:** system can say “unknown” and preserve alternatives.

## 11. Algorithm 5 — Build grounded concept representations

1. Link a candidate symbol to existing concepts only after checking feature and relational compatibility.
2. Collect multimodal properties: visual, auditory, tactile, olfactory, gustatory, proprioceptive and spatial where available.
3. Add action affordances and interaction outcomes.
4. Link episodes without collapsing episodic memory into general semantic facts.
5. Distinguish typical features from necessary features and accidental correlations.
6. Represent causal roles and relational structure, not only surface appearance.
7. Include linguistic definitions and relations as one information source among several.
8. Support abstract concepts through social, causal, temporal, affective, normative and relational examples where relevant.
9. Keep concept uncertainty and disagreement among sources.
10. Store concept boundaries, counterexamples and known exceptions.
11. Test recognition and use in non-linguistic tasks where possible.
12. Test whether the representation supports prediction, explanation and action selection.
13. Avoid assuming that sensorimotor simulation is required for every concept.
14. Version the concept when evidence changes its extension or internal relations.

**Failure branches:** overgeneralization, prototype fixation, category collapse, language-only grounding, modality absence, culturally local definition mistaken for universal.  
**Acceptance:** a concept must support more than repeating its label.

## 12. Algorithm 6 — Resolve reference in context

1. Load current ContextFrame and participant-specific access records.
2. Identify referring expressions or signals: names, descriptions, pronouns, demonstratives, pointing, gaze, spatial cues or structured identifiers.
3. Generate candidate antecedents or referents.
4. Score candidates using grammatical/structural fit, discourse salience, spatial and temporal access, task relevance and prior commitments.
5. Keep each evidence source separately visible.
6. Detect conflicts between syntax, discourse, gaze and world state.
7. Avoid treating salience as proof.
8. Use recency and persistence as defeasible evidence, not hard rules.
9. Check whether a candidate exists in the speaker's accessible context.
10. Detect reference to absent, imagined, hypothetical, fictional or past entities.
11. Request clarification when ambiguity has material consequences.
12. Confirm resolved reference by downstream prediction or action when safe.
13. Preserve unresolved reference slots rather than silently selecting the highest score.
14. Update the discourse model only after the resolution is sufficiently supported.

**Failure branches:** pronoun ambiguity, deictic mismatch, stale context, mistaken identity, absent referent, adversarial ambiguity.  
**Acceptance:** the system distinguishes top-ranked candidate from verified referent.

## 13. Algorithm 7 — Compose meaning across units and relations

1. Parse candidate units and structural relations without discarding alternative parses.
2. Map each unit to candidate concepts, operators, roles or functions.
3. Build a compositional structure with explicit scope and attachment.
4. Bind entities to semantic roles only when constraints support the binding.
5. Represent negation, quantification, modality, time, aspect, causality, comparison and conditionals explicitly.
6. Track who did what, to whom, where, when, under which conditions and with what certainty.
7. Preserve ambiguity in scope and attachment.
8. Compare the composition with the current world model and task context.
9. Generate predicted consequences for each candidate reading.
10. Check whether novel combinations are interpreted productively.
11. Do not equate syntactic well-formedness with factual truth.
12. Keep semantic contradiction distinct from pragmatic oddity and world-model mismatch.
13. Expose unsupported assumptions and missing arguments.
14. Return a structured representation plus a readable explanation.

**Failure branches:** role reversal, scope error, negation loss, temporal collapse, attachment ambiguity, compositional failure.  
**Acceptance:** meaning can be exported into an explicit graph or typed representation and independently inspected.

## 14. Algorithm 8 — Integrate predictive processing without substituting prediction for understanding

1. Generate expectations from lexical, syntactic, semantic, discourse and task context.
2. Record each expectation before observing the next input when experimental design permits.
3. Weight predictions by reliability and context relevance.
4. Compare actual input with predicted input.
5. Decompose mismatch into sensory noise, segmentation error, lexical uncertainty, structural uncertainty, referential mismatch, semantic conflict and genuine novelty.
6. Revise only the affected level unless evidence supports broader revision.
7. Avoid suppressing low-probability input merely because it violates expectation.
8. Maintain surprise and uncertainty separately from semantic value.
9. Measure whether prediction improves comprehension, memory or action.
10. Compare predictive behavior against non-predictive baselines.
11. Use neural findings as constraints on timing and information flow, not as direct proof of software architecture.
12. Retain a path for unexpected but valid input.

**Failure branches:** confirmation bias, hallucinated completion, overconfident prediction, context lock-in, novelty suppression.  
**Acceptance:** system can accept surprising evidence and revise its interpretation.

## 15. Algorithm 9 — Infer pragmatic function and communicative force

1. Start from the literal or direct signal interpretation.
2. Enumerate possible functions: inform, request, warn, invite, refuse, coordinate, question, regulate attention, signal affect, maintain contact, deceive or perform another context-supported act.
3. Separate signal producer's possible goals from receiver's inference.
4. Evaluate shared context and participant-specific knowledge.
5. Generate alternative pragmatic readings.
6. Check whether the inferred function is consistent with timing, response options and consequences.
7. Avoid assuming cooperative intent.
8. Detect indirectness, politeness, irony, metaphor, humor and deception only with explicit uncertainty.
9. Distinguish evidence of communicative intent from evidence of successful communication.
10. Ask for clarification when high-stakes ambiguity remains.
11. Preserve the literal content even when pragmatic inference is strong.
12. Update pragmatic conventions only within the observed community and context scope.

**Failure branches:** over-attributed intention, cultural mismatch, sarcasm misread, coercive request disguised as consent, false assumption of shared norms.  
**Acceptance:** system reports both content and pragmatic-force hypothesis separately.

## 16. Algorithm 10 — Establish common ground and shared reference

1. Track what each participant directly observed.
2. Track what each participant was told, by whom and with what reliability.
3. Track what was jointly attended to, with observable evidence.
4. Track which facts have been explicitly acknowledged.
5. Distinguish public availability from individual uptake.
6. Distinguish mutual knowledge hypotheses from confirmed common ground.
7. Use bounded recursive models of “A believes B knows…” only when needed.
8. Attach uncertainty and depth limits to nested belief estimates.
9. Detect asymmetry: one participant may know something another does not.
10. Maintain a shared referent registry with participant-specific aliases.
11. Confirm critical shared references through paraphrase, pointing, selection or action.
12. Expire common-ground assumptions when participants, context or task changes.
13. Preserve dissent and unresolved disagreement.
14. Do not treat silence as agreement.

**Failure branches:** false common ground, egocentric projection, missing acknowledgement, stale shared context, group false consensus.  
**Acceptance:** the system can identify exactly which participants have evidence of access, attention, understanding and agreement.

## 17. Algorithm 11 — Manage dialogue, turns and interaction state

1. Maintain turn ownership and expected response windows as context-dependent estimates.
2. Detect initiation, continuation, interruption, backchannel, repair and closure events.
3. Separate channel-level turn completion from semantic completion.
4. Track open questions, unresolved references, commitments and topic state.
5. Select response content based on task, shared context and recipient capabilities.
6. Use explicit response structure when ambiguity or risk is high.
7. Monitor whether a response was delivered and whether the receiver could access it.
8. Do not infer comprehension from message delivery.
9. Handle overlapping turns and multi-party addressing.
10. Allow participants to decline, defer, correct or exit.
11. Preserve dialogue history with privacy and retention controls.
12. Summarize state transitions without erasing uncertainty or dissent.
13. Detect conversation drift and re-establish task context when required.
14. End the interaction only when closure conditions are met or a participant exits.

**Failure branches:** turn collision, lost message, cross-talk, accidental interruption, unresolved question, unacknowledged refusal.  
**Acceptance:** dialogue state can be reconstructed from event history.

## 18. Algorithm 12 — Detect misunderstanding and repair communication

1. Detect explicit correction, clarification request, incompatible action, unexpected response or prediction failure.
2. Identify the earliest uncertain transition: detection, segmentation, symbol mapping, reference, composition, pragmatic inference or common-ground update.
3. Generate candidate failure causes without prematurely blaming a participant.
4. Request the smallest discriminating clarification.
5. Offer alternative paraphrases, examples, demonstrations or referent selections.
6. Re-check the receiver's interpretation through an independent response.
7. If the misunderstanding affects a plan, suspend unsafe dependent actions.
8. Update the relevant context or concept only after evidence supports the correction.
9. Preserve the failed interpretation and its consequences for audit.
10. Test whether the repair generalizes to a new example.
11. Detect recurring systematic errors and revise the model or communication protocol.
12. Do not repeatedly ask the same question when the channel or task is the actual cause.
13. Permit “unresolved” as a valid terminal state.
14. Escalate to a human or trusted interpreter when stakes exceed system competence.

**Failure branches:** repair loop, blame attribution, superficial acknowledgement, repeated ambiguous clarification, unsafe continuation.  
**Acceptance:** repaired understanding is demonstrated by correct discrimination or action, not merely by “yes”.

## 19. Algorithm 13 — Negotiate and learn conventions

1. Detect recurring signal-use patterns that may indicate an emerging convention.
2. Propose a candidate signal-to-function mapping with evidence and scope.
3. Test the proposal with diverse examples and boundary cases.
4. Permit counterexamples, alternate conventions and local variants.
5. Distinguish individual idiosyncrasy from group convention.
6. Track who has adopted the convention and who has not.
7. Test mutual use in both production and comprehension.
8. Evaluate whether convention reduces ambiguity or creates new ambiguity.
9. Store explicit definitions and examples when participants consent.
10. Version the convention with adoption history and dissent.
11. Avoid imposing a majority convention on a minority without authorization.
12. Detect convention drift and renegotiate when necessary.
13. Allow withdrawal and reversion.
14. Do not equate repeated compliance under coercion with shared meaning.

**Failure branches:** false consensus, power asymmetry, dialect collapse, coercive standardization, convention drift.  
**Acceptance:** convention has operational examples, counterexamples, scope and adoption evidence.

## 20. Algorithm 14 — Translate across languages, modalities and representational systems

1. Parse source content into a structured representation before generating target form.
2. Preserve entities, roles, relations, time, aspect, negation, modality, uncertainty and pragmatic force.
3. Map concepts across languages using context and usage, not dictionary substitution alone.
4. Record concepts without a direct equivalent.
5. Distinguish lexical gaps from conceptual gaps and cultural convention differences.
6. Translate deictic expressions relative to the correct speaker, time and place.
7. Preserve ambiguity when the source is ambiguous.
8. Generate target expression appropriate to recipient knowledge and channel.
9. Back-translate or independently reconstruct the structured meaning.
10. Compare source and target representations for semantic loss.
11. Test with contrastive examples, adversarial ambiguity and domain-specific terminology.
12. Maintain bilingual/multimodal alignment evidence and versioning.
13. Refuse to invent missing content to make a translation sound fluent.
14. Expose untranslatable distinctions and ask for domain clarification when necessary.

**Failure branches:** false friend, role reversal, omitted negation, politeness-force shift, cultural presupposition injection, lossy modality conversion.  
**Acceptance:** translation preserves task-relevant truth conditions and action consequences within declared limits.

## 21. Algorithm 15 — Ground abstract and relational meaning

1. Detect that a concept is not reducible to one directly observable object.
2. Identify its roles, relations, constraints, contrasts and consequences.
3. Collect diverse episodes, explanations, social practices and non-linguistic examples.
4. Separate the concept's defining relations from culturally variable conventions.
5. Use causal and counterfactual tests to identify which relations matter.
6. Connect the concept to relevant perceptual, motor, affective, social, temporal and linguistic systems where evidence supports it.
7. Maintain amodal or abstract relational structure when no single sensory modality is sufficient.
8. Generate examples and counterexamples.
9. Test transfer to unfamiliar contexts and novel combinations.
10. Detect metaphorical extension and distinguish it from literal category membership.
11. Represent normative terms with explicit authority, community and context.
12. Preserve disagreement among theories or communities.
13. Update abstraction boundaries only with traceable evidence.
14. Avoid circular definitions that merely replace one unknown word with another.

**Failure branches:** vague abstraction, category reification, metaphor literalization, culturally narrow generalization, circular grounding.  
**Acceptance:** concept supports discrimination, explanation, counterfactual reasoning and appropriate transfer.

## 22. Algorithm 16 — Verify understanding through prediction and action

1. Convert the candidate interpretation into observable predictions.
2. Select a low-risk test that distinguishes the leading alternatives.
3. Use paraphrase, referent selection, sorting, demonstration, prediction or task execution as appropriate.
4. Ensure the test does not merely repeat the original signal.
5. Compare observed result with predicted result.
6. Separate lucky success from robust generalization.
7. Test across changes in wording, modality, speaker and context.
8. For physical actions, require authorization and safety checks.
9. For high-stakes communication, require stronger independent confirmation.
10. Record the test protocol and outcome.
11. Update confidence only in proportion to diagnostic value.
12. Mark the interpretation as supported, contradicted, partially supported or unresolved.
13. Preserve the possibility that the test itself was misunderstood.
14. Re-test after material concept or context updates.

**Failure branches:** circular test, test leakage, reward hacking, accidental success, unsafe probing, culturally biased assessment.  
**Acceptance:** understanding is supported by independent consequence-sensitive tests.

## 23. Algorithm 17 — Learn from communicative experience without corrupting knowledge

1. Store raw signal, context, interpretation, response and outcome as linked events.
2. Separate reliable corrections from unverified assertions.
3. Estimate source reliability per domain and context, not as a global character score.
4. Detect correlated sources and copied claims.
5. Compare new evidence against existing concepts and counterexamples.
6. Update candidate mappings without deleting previous versions.
7. Run regression tests for previously understood expressions.
8. Monitor catastrophic forgetting and semantic drift.
9. Detect adversarial poisoning and repeated coordinated misinformation.
10. Restrict high-impact concept updates pending independent verification.
11. Preserve provenance and reversible rollback.
12. Distinguish learning a community convention from accepting its factual claims.
13. Measure retention, transfer and calibration over time.
14. Permit explicit forgetting and privacy-preserving deletion according to governance rules.

**Failure branches:** poisoned lexicon, copied-source consensus, overfitting to one speaker, forgetting, stale definitions, unauthorized retention.  
**Acceptance:** every material semantic update is traceable, testable and reversible.

## 24. Algorithm 18 — Select communication strategy under uncertainty and risk

1. Identify task objective and recipient capabilities.
2. Estimate channel reliability, recipient access and context completeness.
3. Generate candidate messages: direct, clarified, demonstrated, structured, multimodal or deferred.
4. Estimate ambiguity and consequence of misunderstanding.
5. Evaluate privacy, consent, safety and power asymmetry.
6. Select the least intrusive message that meets the task's information requirement.
7. Include uncertainty and source provenance when material.
8. Request confirmation for irreversible or high-impact consequences.
9. Avoid manipulative framing, deceptive omission and false urgency.
10. Provide accessible alternatives for sensory, linguistic or cognitive differences.
11. Monitor response and repair if interpretation diverges.
12. Stop or escalate when authorization is absent or risk is unacceptable.
13. Evaluate communication effectiveness without optimizing merely for compliance.
14. Record why the chosen strategy was selected.

**Failure branches:** persuasive manipulation, information overload, unsafe ambiguity, privacy leakage, accessibility mismatch.  
**Acceptance:** success criteria include recipient comprehension, autonomy and safety, not just sender objective.

## 25. Integrated pseudocode

```text
FUNCTION COMMUNICATION_CYCLE(stream, receiver, context, dialogue_state):
    raw_events = DETECT_EVENTS(stream)
    results = []

    FOR event IN raw_events:
        IF NOT ACCESSIBLE_TO_RECEIVER(event, receiver):
            STORE_EVENT_WITH_ACCESS_LIMIT(event)
            CONTINUE

        units = SEGMENT_WITH_ALTERNATIVES(event)
        regularities = UPDATE_DISTRIBUTIONAL_HYPOTHESES(units, context)
        references = GENERATE_REFERENT_HYPOTHESES(units, context, receiver)
        concepts = RETRIEVE_AND_GROUND_CONCEPTS(units, references, context)
        parses = COMPOSE_CANDIDATE_MEANINGS(units, concepts, context)
        pragmatic = INFER_PRAGMATIC_FUNCTIONS(parses, dialogue_state)

        interpretations = SCORE_WITHOUT_COLLAPSING_ALTERNATIVES(
            parses, pragmatic, evidence=event.provenance
        )

        FOR interpretation IN interpretations:
            predictions = DERIVE_OBSERVABLE_PREDICTIONS(interpretation)
            risk = ASSESS_MISUNDERSTANDING_RISK(interpretation, predictions)

            IF risk.requires_clarification:
                response = REQUEST_MINIMAL_DISCRIMINATING_CLARIFICATION()
            ELSE:
                response = SELECT_ACCESSIBLE_RESPONSE(interpretation, receiver)

            delivery = SEND_OR_PRESENT(response)
            uptake = OBSERVE_RECEIVER_RESPONSE(delivery)
            grounding = VERIFY_BY_INDEPENDENT_CONSEQUENCE(
                interpretation, uptake, predictions
            )

            IF grounding == CONTRADICTED OR uptake.indicates_repair:
                interpretation = REPAIR_FROM_EARLIEST_UNCERTAIN_STAGE(
                    event, units, references, concepts, parses, pragmatic
                )

            STORE_IMMUTABLE_TRACE(
                event, units, interpretations, response, uptake, grounding
            )
            UPDATE_DIALOGUE_STATE_ONLY_WITH_SUPPORTED_TRANSITIONS(
                dialogue_state, interpretation, grounding
            )
            results.append(grounding)

    RETURN results, dialogue_state
```

## 26. Scientific-to-engineering translation rules

1. Translate only the functional relation supported by the study; do not copy anatomical labels as software modules.
2. Record the experimental task, species, age, sensory ecology, training history and response measure.
3. Separate behavioral evidence from neural correlates and computational interpretation.
4. Where studies disagree, preserve competing models and specify discriminating predictions.
5. Use lesion and intervention studies to constrain causal necessity only within their actual scope.
6. Use neuroimaging to identify distributed participation, not to infer a unique algorithm from activation.
7. Use electrophysiology and MEG/EEG to constrain temporal ordering while accounting for source-localization limits.
8. Compare models on the same behavioral task and held-out data.
9. Avoid reverse inference from a brain region to a mental operation.
10. Treat animal communication as diverse systems shaped by ecology and evolutionary history.
11. Do not infer human-like syntax, semantics or informative intention from superficial signal complexity.
12. Use computational models as hypotheses with falsifiable predictions, not as proof that the brain executes identical code.

## 27. Research programs and experimental designs

### EXP-103-01 — Signal segmentation under noise
Compare boundary detection across clean, noisy, overlapping and unfamiliar streams. Measure boundary precision, recall, calibration and preservation of alternatives.

### EXP-103-02 — Distributional learning vs. semantic mapping
Train models on co-occurrence statistics, then test referential and causal understanding on counterbalanced novel contexts. Detect when distributional success fails to transfer.

### EXP-103-03 — Cross-modal grounding
Pair words/signals with objects, actions, sounds, tactile events and spatial relations. Test transfer when one modality is absent or misleading.

### EXP-103-04 — Reference under joint attention
Vary gaze, pointing, object salience, speaker access and competing referents. Measure whether the model distinguishes attention cue from verified reference.

### EXP-103-05 — Compositional generalization
Test novel combinations of known units and roles, including negation, quantifiers, temporal order and relational reversals.

### EXP-103-06 — Pragmatic ambiguity and perspective
Manipulate common ground, knowledge asymmetry, indirect requests and misleading context. Evaluate calibration and resistance to egocentric projection.

### EXP-103-07 — Dialogue repair
Inject controlled misunderstandings at detection, segmentation, reference, composition and pragmatic stages. Measure repair latency, diagnostic precision and recurrence.

### EXP-103-08 — Animal communication comparison
Use species-appropriate paradigms and ecological validity. Compare signal function, receiver response, flexibility and learning without assuming human linguistic categories.

### EXP-103-09 — Abstract concept transfer
Test concepts grounded in causal, social, temporal and normative relations across unfamiliar examples and contexts. Preserve cultural and theoretical disagreement.

### EXP-103-10 — Translation invariance
Translate between natural languages, structured graphs, action plans and sensorimotor instructions. Test preservation of entities, roles, negation, time, uncertainty and pragmatic force.

### EXP-103-11 — Predictive processing and surprise
Record expectations before input; compare predicted and observed signals. Separate prediction error, novelty, ambiguity and semantic revision.

### EXP-103-12 — Grounded understanding vs. fluent imitation
Compare surface fluency with independent referent selection, counterfactual prediction, tool-mediated action and explanation under changed conditions.

### EXP-103-13 — Communication across agent capabilities
Vary channel bandwidth, memory, sensory access, language proficiency and response latency. Test adaptive encoding without silently lowering semantic fidelity.

### EXP-103-14 — Convention formation and drift
Study how local signal conventions emerge, stabilize, split and change. Track adoption, dissent, ambiguity and power asymmetry.

### EXP-103-15 — Adversarial communication
Test spoofed signals, false referents, misleading testimony, prompt injection analogues and coordinated misinformation. Measure detection without indiscriminate distrust.

### EXP-103-16 — Longitudinal semantic stability
Measure retention, generalization, interference and forgetting over extended sequences; run regression tests after every concept revision.

## 28. Metrics

- event detection precision/recall and calibration;
- segmentation boundary error and alternative coverage;
- symbol discrimination and out-of-distribution detection;
- referent identification accuracy under counterbalanced context;
- compositional generalization to novel combinations;
- semantic role and scope preservation;
- pragmatic-force calibration and false-intention attribution rate;
- common-ground precision and false-shared-knowledge rate;
- clarification efficiency and repair success;
- cross-modal transfer and modality ablation robustness;
- translation semantic preservation and omission rate;
- grounding-test diagnosticity and independent replication;
- semantic drift, forgetting and rollback success;
- provenance completeness and source-dependence detection;
- privacy leakage, unauthorized inference and accessibility coverage.

No single aggregate score may hide critical failures. Report per-task, per-population, per-context and per-risk-class performance.

## 29. Invariants

1. Raw signal evidence is never overwritten by an interpretation.
2. Signal detection does not imply communicative intent.
3. Segmentation uncertainty is preserved.
4. Distributional regularity is not equivalent to meaning.
5. Co-occurrence alone does not establish reference.
6. A candidate referent is not a verified referent.
7. Receiver access, attention, comprehension and agreement are distinct states.
8. Private knowledge is not automatically common ground.
9. Silence is not consent or agreement.
10. Producer intention and receiver inference remain separate.
11. Alternative interpretations remain available until discriminating evidence is sufficient.
12. Semantic composition preserves negation, roles, time, scope and modality.
13. Fluency is not accepted as proof of grounding.
14. Abstract concepts may have relational and non-sensory representations.
15. Sensorimotor grounding is supported where evidenced, not imposed universally.
16. Animal communication is analyzed in species-appropriate terms.
17. Behavioral analogy is not treated as proof of neural homology.
18. Neural activation is not reverse-inferred into a unique cognitive algorithm.
19. Predictions do not suppress valid unexpected evidence.
20. A grounding test must be independent enough to discriminate alternatives.
21. Agreement does not establish truth.
22. Translation may not silently erase uncertainty or pragmatic force.
23. Semantic updates are versioned and reversible.
24. Source reliability is domain- and context-specific.
25. Correlated testimony is not counted as independent evidence.
26. Communication optimization may not bypass consent, privacy or safety.
27. High-impact ambiguity requires clarification or safe abstention.
28. A participant may decline, correct or leave an interaction.
29. Every material inference has provenance and uncertainty.
30. Unresolved meaning is a valid result, not a defect to conceal.
31. No simplification may remove a branch that changes correctness, safety or interpretation.
32. Functional implementation does not establish consciousness or biological equivalence.
33. A successful benchmark does not prove general language understanding.
34. The system must support human inspection and challenge of its interpretation.
35. No model update may erase the causal history of an earlier error.

## 30. Acceptance scenarios

- **AC-103-01:** noisy speech with two plausible segmentations retains both until context distinguishes them.
- **AC-103-02:** an unfamiliar signal correlated with an object is not immediately declared a word for that object.
- **AC-103-03:** a receiver without sensory access is not assumed to know the event.
- **AC-103-04:** a signal with an arousal function is not forced into a referential interpretation.
- **AC-103-05:** a familiar word in an unfamiliar context produces calibrated alternatives.
- **AC-103-06:** a novel combination of known symbols is interpreted compositionally or marked unresolved.
- **AC-103-07:** negation and agent/patient roles survive parsing and translation.
- **AC-103-08:** a pronoun with two equally plausible antecedents triggers clarification when action risk is material.
- **AC-103-09:** a receiver's “yes” is not treated as proof of understanding without an independent check where required.
- **AC-103-10:** common ground is not updated merely because a message was sent.
- **AC-103-11:** silence after a request is not interpreted as consent.
- **AC-103-12:** an indirect request is reported as a pragmatic hypothesis, not a literal fact.
- **AC-103-13:** an animal signal is described using the evidence-supported function without importing human grammar.
- **AC-103-14:** a fluent but false explanation fails a counterfactual grounding test.
- **AC-103-15:** a valid unexpected input can override a strong but incorrect prediction.
- **AC-103-16:** a misunderstanding is localized to the earliest uncertain processing stage.
- **AC-103-17:** clarification distinguishes two candidate referents without repeating the ambiguous phrase.
- **AC-103-18:** translation preserves uncertainty, negation, time and role assignment.
- **AC-103-19:** a concept update retains previous versions and can be rolled back.
- **AC-103-20:** copied claims from dependent sources do not count as independent corroboration.
- **AC-103-21:** local convention is not imposed on a participant who has not adopted it.
- **AC-103-22:** accessibility adaptation preserves task-relevant meaning.
- **AC-103-23:** high-risk ambiguity suspends dependent action until confirmation.
- **AC-103-24:** adversarial signal injection is logged and tested against independent evidence.
- **AC-103-25:** a model reports unresolved meaning rather than inventing a referent.
- **AC-103-26:** semantic knowledge learned from text transfers to non-linguistic discrimination only when evidence supports it.
- **AC-103-27:** an embodied feature contributes when relevant but its absence does not invalidate an abstract relational concept.
- **AC-103-28:** communication across low-bandwidth channels preserves critical constraints or explicitly reports loss.
- **AC-103-29:** the full event-to-repair trace can be reconstructed from append-only records.
- **AC-103-30:** the same interpretation is challenged successfully by a counterexample and revised without erasing provenance.
- **AC-103-31:** statistical learning from passive exposure is distinguished from explicit teaching and reward-based learning.
- **AC-103-32:** context shift triggers recalibration rather than blind reuse of stale meanings.
- **AC-103-33:** a system distinguishes successful imitation of a phrase from understanding its causal implications.
- **AC-103-34:** pragmatic force is preserved in translation or explicitly marked as uncertain.
- **AC-103-35:** a disputed term retains multiple community definitions with scope and attribution.
- **AC-103-36:** a user can inspect why a referent was selected and challenge the evidence.
- **AC-103-37:** no participant's private information is exposed merely to improve prediction.
- **AC-103-38:** a correction changes the appropriate concept layer and does not corrupt unrelated concepts.
- **AC-103-39:** evaluation includes held-out speakers, environments, modalities and novel compositions.
- **AC-103-40:** the implementation distinguishes operational communication competence from claims about subjective experience.

## 31. Failure taxonomy and recovery

**F-01 Sensor/channel failure:** reacquire, switch channel, mark unavailable; do not hallucinate missing input.  
**F-02 Segmentation failure:** retain raw stream, generate alternate boundaries, request slower/repeated signal when safe.  
**F-03 Lexical/symbol failure:** mark unknown unit, collect contrastive examples, avoid forced nearest-neighbor substitution.  
**F-04 Referential failure:** enumerate candidates, inspect participant access and context, clarify.  
**F-05 Compositional failure:** expose unresolved roles/scope, request structured restatement.  
**F-06 Pragmatic failure:** preserve literal reading, list plausible functions, avoid assuming intention.  
**F-07 Common-ground failure:** roll back unsupported shared-state update and identify who actually received evidence.  
**F-08 Translation failure:** retain source representation, mark loss, request domain expertise.  
**F-09 Grounding failure:** suspend dependent action, choose a discriminating safe test.  
**F-10 Poisoning or deception:** quarantine claim, preserve source chain, seek independent corroboration.  
**F-11 Drift/forgetting:** compare versioned regression suite, rollback or retrain with balanced evidence.  
**F-12 Governance failure:** stop processing, minimize retained data, seek authorization or human review.

## 32. Implementation architecture for conventional computers

A minimal implementation can use:
- append-only event store for raw signals and provenance;
- typed intermediate representation for concepts, roles and relations;
- graph or relational store for referents and context;
- versioned probabilistic hypotheses for ambiguous mappings;
- deterministic validators for invariants, authorization and schema completeness;
- pluggable perception and language models whose outputs remain proposals;
- dialogue-state machine with explicit transition guards;
- test harness for counterexamples, perturbations and regression;
- audit interface showing evidence, alternatives, confidence and revision history.

A language model may propose segmentation, paraphrases or candidate interpretations. It must not be the sole authority for factual grounding, authorization, safety or persistent semantic updates. Deterministic checks and external observations should validate consequential transitions.

## 33. Resource and runtime considerations

1. Separate raw-data retention from compact semantic summaries.
2. Store large media by immutable references and hashes; keep structured metadata local.
3. Use bounded candidate sets only with explicit pruning criteria and a recoverable path to discarded alternatives.
4. Cache stable concepts but invalidate context-dependent reference resolutions when context changes.
5. Prioritize low-latency event detection and defer expensive semantic analysis when task risk allows.
6. Use incremental parsing without committing irreversible meaning prematurely.
7. Permit local/offline operation and delayed synchronization.
8. Resolve distributed conflicts through versioned merge policies; do not silently select a winner.
9. Measure memory, compute, latency and bandwidth alongside semantic quality.
10. Degrade gracefully: when a channel or model is unavailable, state which functions are no longer supported.

## 34. Human oversight, privacy and communication ethics

Communication traces may contain intimate, identifying or strategically sensitive information. The system must minimize collection, restrict access, set retention limits and provide deletion or correction pathways consistent with applicable governance.

The system must not:
- infer sensitive personal traits without a legitimate, authorized purpose;
- treat persuasion success as comprehension;
- manipulate a recipient by hiding material uncertainty;
- impersonate a person or animal;
- fabricate consensus, credentials, citations or evidence;
- disclose another participant's private information without authorization;
- use inferred intention as a substitute for explicit consent;
- continue high-impact actions after a refusal or unresolved ambiguity.

For humans and animals, communication is embedded in welfare, autonomy, power and ecological context. A successful communication algorithm must respect the recipient, not merely optimize the sender's objective.

## 35. Scientific basis and interpretive limits

The scientific basis is deliberately plural. No single theory of language or semantic cognition is treated as settled. The following sources constrain different portions of the architecture:

1. Fedorenko, Ivanova & Regev (2024), **The language network as a natural kind within the broader landscape of the human brain**, *Nature Reviews Neuroscience*, 25, 289–312. Review of language-selective networks and their interactions with perceptual, motor, knowledge and reasoning systems. DOI: https://doi.org/10.1038/s41583-024-00802-4.
2. Hagoort and colleagues / Annual Review (2025), **Computational Architecture of Speech Comprehension in the Human Brain**, *Annual Review of Linguistics*, 11, 209–226. Integrates representations, operations and information flow using neurophysiology, neuropsychology, linguistic theory and computational modeling. DOI: https://doi.org/10.1146/annurev-linguistics-031120-111245.
3. Lambon Ralph, Jefferies, Patterson & Rogers (2017), **The neural and computational bases of semantic cognition**, *Nature Reviews Neuroscience*, 18, 42–55. Controlled semantic cognition and interacting representation/control systems; hub-and-spoke account. DOI: https://doi.org/10.1038/nrn.2016.150.
4. Patterson, Nestor & Rogers (2007), **Where do you know what you know? The representation of semantic knowledge in the human brain**, *Nature Reviews Neuroscience*, 8, 976–987. Semantic knowledge, modality-specific features and distributed networks. DOI: https://doi.org/10.1038/nrn2277.
5. Kumar (2021), **Semantic memory: A review of methods, models, and current challenges**, *Psychonomic Bulletin & Review*, 28, 40–80. Reviews network, feature and distributional models, context sensitivity, grounding, compositionality and computational evaluation. DOI: https://doi.org/10.3758/s13423-020-01792-x.
6. Scott-Phillips & Heintz (2023), **Animal Communication in Linguistic and Cognitive Perspective**, *Annual Review of Linguistics*, 9, 93–111. Distinguishes analogy and homology and proposes graded analysis of attention-manipulating signals. DOI: https://doi.org/10.1146/annurev-linguistics-030421-061233.
7. Aslin & Saffran (2025), **Statistical learning: A core mechanism in a developmental hierarchy**. Review of statistical learning in humans and other animals, including learning from environmental distributions without immediate reward or feedback. Use to constrain distribution-learning hypotheses, not as proof that statistical learning alone yields meaning.
8. Isbilen & Christiansen (2022), **Statistical Learning of Language: A Meta-Analysis Into 25 Years of Research**, *Cognitive Science*, 46(9), e13198. DOI: https://doi.org/10.1111/cogs.13198.
9. **Embodied Processing at Six Linguistic Granularity Levels: A Consensus Paper** (2023). Reviews grounded influences from sub-word features through words, sentences, texts, conversations and corpora; emphasizes methodological plurality and boundary conditions.
10. Pulvermüller (2023), **Neurobiological mechanisms for language, symbols and concepts: Clues from brain-constrained deep neural networks**, *Progress in Neurobiology*. Discusses neurobiologically constrained computational models; model proposals remain hypotheses requiring empirical tests. DOI: https://doi.org/10.1016/j.pneurobio.2023.102511.
11. **Dynamics of language grounding: on the time course, durability, adaptability, and vulnerability of embodied effects** (2025). Review spanning behavioral, neuropsychological, neuroanatomical, hemodynamic, MEG, EEG and intracranial methods. Use as evidence that grounding effects vary in time and by experience, not as a universal requirement.
12. Kölbl et al. (2026), **Prediction, syntax and semantic grounding in the brain and large language models**, *Scientific Reports*, 16, 8728. EEG/MEG study of continuous speech and model comparison; limited sample and task-specific findings should not be generalized beyond the measured conditions. DOI: https://doi.org/10.1038/s41598-026-41532-0.

### Books and foundational works for continued reading

- Tomasello, M. (2003). *Constructing a Language: A Usage-Based Theory of Language Acquisition*. Harvard University Press.
- Tomasello, M. (2008). *Origins of Human Communication*. MIT Press.
- Christiansen, M. H., & Chater, N. (2016). *Creating Language: Integrating Evolution, Acquisition, and Processing*. MIT Press.
- Clark, A. (1996). *Being There: Putting Brain, Body, and World Together Again*. MIT Press.
- Barsalou, L. W. (1999). **Perceptual symbol systems**, *Behavioral and Brain Sciences*, 22, 577–660. DOI: https://doi.org/10.1017/S0140525X99002149.
- Deacon, T. W. (1997). *The Symbolic Species: The Co-Evolution of Language and the Brain*. W. W. Norton.
- Fitch, W. T. (2010). *The Evolution of Language*. Cambridge University Press.
- Hauser, M. D. (1996). *The Evolution of Communication*. MIT Press.
- Seyfarth, R. M., & Cheney, D. L. (2018). *The Social Origins of Language*. Princeton University Press.

Books provide theoretical synthesis and historical context. They are not treated as primary experimental evidence where their claims require separate evaluation.

## 36. Open questions and falsifiable hypotheses

- H1: A layered architecture separating signal, interpretation and interaction state will reduce false common-ground updates compared with a monolithic message-to-state pipeline.
- H2: Explicit concept-to-action and concept-to-perception links will improve transfer beyond text-only distributional learning on selected grounded tasks.
- H3: Maintaining multiple referent hypotheses will improve accuracy under ambiguity at the cost of latency and memory; the trade-off can be measured.
- H4: Independent grounding tests will detect fluent but ungrounded interpretations more reliably than self-reported confidence alone.
- H5: Explicit provenance and source-dependence modeling will reduce false consensus under copied or coordinated testimony.
- H6: Adaptive communication strategies will improve mutual task success when agents have asymmetric sensory access or limited channels.
- H7: Abstract concepts require multiple representational supports whose relative contribution depends on concept type and task; no single grounding route will explain all concepts.
- H8: Repair initiated from the earliest uncertain stage will reduce repeated misunderstanding compared with generic paraphrase-only repair.

Each hypothesis must have a null model, measurable outcomes, confound register, predeclared exclusion rules and replication plan. Negative results must be retained.

## 37. Completion criteria

AL-AR04-103 is not implemented merely because the system can tokenize text, call a language model or produce a fluent response. Completion requires:
1. event-to-interpretation provenance;
2. explicit alternatives and calibrated uncertainty;
3. context-sensitive reference resolution;
4. compositional semantic representation;
5. separate pragmatic and literal content;
6. participant-specific knowledge and common-ground tracking;
7. dialogue and repair state;
8. grounding tests independent of the original message;
9. translation preserving task-relevant structure;
10. versioned semantic learning and rollback;
11. species- and task-appropriate comparative evaluation;
12. safety, privacy and authorization guards;
13. reproducible experiments and acceptance tests;
14. documentation of unsupported functions and open hypotheses.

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

A shorter implementation is not automatically a better implementation. Preserve the full algorithmic contract even when a particular runtime implements only a declared subset.

## 39. Relationship to the unified cognitive architecture

AL-AR04-103 connects:
- AL-093 episodic segmentation and retrieval: communicative episodes and context;
- AL-095 prediction error: unexpected signals and interpretation revision;
- AL-097 evidence integration: source reliability and conflicting testimony;
- AL-098 concept formation: symbols and grounded concepts;
- AL-099 analogical mapping: semantic transfer and relational meaning;
- AL-100 causal explanation: meaning linked to mechanisms and consequences;
- AL-101 planning and action selection: instructions and action consequences;
- AL-102 social cognition: participant perspectives, common ground and joint coordination.

The resulting architecture treats communication as a cognitive process spanning perception, memory, concept formation, reasoning, social interaction and action—not as an isolated text module.

**Final principle:** a system has operational evidence of understanding only to the extent that its interpretation is grounded in traceable context, survives discriminating tests, supports correct predictions or actions, and remains open to correction. Similarity to human or animal communication algorithms is a research claim to be tested, never a shortcut to claiming consciousness or biological equivalence.

### Phase 01 — Detect and register communicative event

**Inputs:** raw sensory streams; channel metadata.  
**Outputs:** SignalEvent candidates with source, timing, access and uncertainty.  
**Invariant:** Detection is not evidence of intent or comprehension.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 02 — Segment streams into candidate units

**Inputs:** SignalEvent and raw media.  
**Outputs:** SignalUnit alternatives with boundaries and confidence.  
**Invariant:** Do not force unfamiliar sequences into known units.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 03 — Learn distributional and sequential regularities

**Inputs:** SignalUnit histories and contexts.  
**Outputs:** Versioned conditional distributions and regularity hypotheses.  
**Invariant:** Statistical predictability is not semantic grounding.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 04 — Generate symbol-to-referent hypotheses

**Inputs:** units, scene, participant access.  
**Outputs:** ReferentHypothesis alternatives.  
**Invariant:** Co-occurrence alone cannot establish reference.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 05 — Build grounded concept representations

**Inputs:** symbol hypotheses, episodes, actions, modalities.  
**Outputs:** Versioned ConceptRepresentation.  
**Invariant:** Do not require one sensory route for every concept.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 06 — Resolve reference in context

**Inputs:** ContextFrame, discourse and participant access.  
**Outputs:** ranked candidate referents or unresolved slots.  
**Invariant:** Top-ranked is not verified.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 07 — Compose meaning across units and relations

**Inputs:** units, concepts, structural candidates.  
**Outputs:** typed compositional interpretation graph.  
**Invariant:** Preserve negation, scope, time and semantic roles.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 08 — Integrate predictive processing

**Inputs:** context, parses, expectations, observed input.  
**Outputs:** decomposed prediction errors and revised hypotheses.  
**Invariant:** Surprise is not meaning; prediction is defeasible.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 09 — Infer pragmatic function

**Inputs:** literal interpretation, context, participant perspectives.  
**Outputs:** separate pragmatic-force hypotheses.  
**Invariant:** Do not collapse receiver inference into producer intention.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 10 — Establish common ground

**Inputs:** participant-specific access and acknowledgements.  
**Outputs:** shared-reference state with evidence per participant.  
**Invariant:** Message sent is not shared knowledge.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 11 — Manage dialogue, turns and interaction state

**Inputs:** events, dialogue history, commitments.  
**Outputs:** versioned DialogueState.  
**Invariant:** Delivery, uptake, understanding and agreement are distinct.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 12 — Detect misunderstanding and repair

**Inputs:** prediction failures, corrections, incompatible actions.  
**Outputs:** repair trace and corrected interpretation.  
**Invariant:** Repair from earliest uncertain stage; preserve failure history.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 13 — Negotiate and learn conventions

**Inputs:** recurring signal-use events and participant feedback.  
**Outputs:** scoped, versioned MeaningNegotiation.  
**Invariant:** Repeated compliance is not necessarily shared convention.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 14 — Translate across languages and modalities

**Inputs:** structured source meaning and target constraints.  
**Outputs:** TranslationAlignment and target expression.  
**Invariant:** Preserve meaning, uncertainty and pragmatic force.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 15 — Ground abstract and relational meaning

**Inputs:** examples, relations, causal/social context.  
**Outputs:** abstract ConceptRepresentation with boundary tests.  
**Invariant:** Avoid circular definitions and category reification.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 16 — Verify understanding through prediction and action

**Inputs:** candidate interpretation and safe test protocol.  
**Outputs:** GroundingTest result.  
**Invariant:** A verbal acknowledgement is not an independent test.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 17 — Learn from communicative experience

**Inputs:** event traces, tests, corrections and source provenance.  
**Outputs:** versioned SemanticUpdate.  
**Invariant:** Protect against poisoning, drift and forgetting.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.

### Phase 18 — Select communication strategy under uncertainty and risk

**Inputs:** task, recipient, channel, ambiguity and risk.  
**Outputs:** authorized communication act.  
**Invariant:** Optimize mutual understanding and autonomy, not compliance.

1. Validate all required inputs and their provenance before processing.
2. Load the relevant participant, context, task and model versions.
3. Generate more than one candidate whenever the evidence underdetermines a unique result.
4. Score candidates using separately recorded evidence channels; do not hide the contribution of any one cue.
5. Preserve raw observations and the complete candidate set before pruning.
6. Identify missing observations and determine whether they can be safely acquired.
7. Compare each candidate with counterexamples and known boundary conditions.
8. Estimate uncertainty per field rather than assigning one confidence value to the whole interpretation.
9. Check whether the proposed result changes any shared state, concept, commitment or planned action.
10. Require a stronger confirmation protocol when the consequence is irreversible, safety-critical or privacy-sensitive.
11. Emit a typed result, including unresolved fields and reasons for abstention.
12. Store the decision trace, alternatives, rejected hypotheses and model versions.
13. Run the phase-specific regression tests before promoting a durable update.
14. If evidence conflicts, retain conflict and route it to the relevant repair or evidence-integration process.
15. Revisit this phase when later context changes a premise on which the result depended.

**Failure handling:** detect missing or corrupted input; distinguish model failure from channel failure; suspend dependent actions; retain the last verified state; expose a minimal clarification request; never fabricate a missing observation.

**Acceptance check:** the phase can be replayed from stored inputs, produces the same result under the same deterministic configuration, and exposes all uncertainty and provenance needed for independent review.
