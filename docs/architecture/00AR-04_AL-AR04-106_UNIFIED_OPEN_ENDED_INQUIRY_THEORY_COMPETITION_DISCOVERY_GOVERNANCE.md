# AL-AR04-106 — Unified Open-Ended Inquiry, Theory Competition & Discovery Governance

**Document class:** AL-AR04 / substrate-independent cognitive algorithm specification  
**Версия (Version):** 1.0  
**Статус (Status):** Research-to-engineering specification; hypotheses and implementation contracts are explicitly separated.  
**Predecessors:** AL-AR04-095 (prediction error and model revision), AL-AR04-096 (active experiment selection), AL-AR04-097 (evidence integration and belief revision), AL-AR04-098 (concept formation and consolidation), AL-AR04-099 (analogical mapping), AL-AR04-100 (causal reasoning), AL-AR04-101 (planning and action), AL-AR04-103 (communication), AL-AR04-104 (teaching and knowledge transmission).  
**Next:** AL-AR04-107 — Unified Uncertainty, Ignorance & Epistemic Risk Governance.

## 1. Purpose

This specification describes inquiry as an observable, testable process that turns an open question into competing candidate answers, discriminating evidence, provisional judgement and revisable knowledge. Inquiry is not defined by the production of novel text, nor by the confirmation of an existing belief. It is defined by a cycle:

`question → hypothesis set → auxiliary assumptions → risky predictions → study design → bias control → evidence → anomaly diagnosis → revision → replication → synthesis → provisional status → transmission`

Each arrow is separately auditable. A hypothesis generated is not a hypothesis tested. A prediction confirmed is not a theory established. A failed prediction is not automatically a refutation of the core theory. A replicated result is not universal. A consensus is not truth. A discovery narrative is not evidence.

The target is a portable algorithmic account. The same procedure may execute in a human scientist, a child, an animal exploring its niche, a robot, a conventional program or a distributed hybrid system. Portability means preservation of functional contracts and evidence requirements, not identity of implementation or biological mechanism.

## 2. Scope and non-goals

Included:
- open-ended question formulation and scoping;
- generation of multiple competing hypotheses and theories;
- auxiliary assumptions, scope conditions and bridge principles;
- derivation of risky, discriminating predictions;
- experimental and observational design, including natural experiments;
- bias control, pre-registration, blinding, randomization and adversarial collaboration;
- evidence collection, provenance and preservation of negative results;
- anomaly diagnosis: measurement error, auxiliary failure, scope violation, core failure;
- comparison of progressive and degenerating research programmes;
- replication, robustness and generalizability assessment;
- evidence synthesis across heterogeneous studies;
- provisional acceptance, suspension, revision and retirement of theories;
- discovery provenance, credit, priority and correction;
- detection of fabrication, hype, narrative capture and publication bias;
- inquiry in animals, children, scientists and machines, analysed with appropriate criteria;
- machine-generated hypotheses, automated experimentation and their failure modes.

Not claimed:
- that there is one universal scientific method;
- that all discovery is rule-governed or reproducible on demand;
- that falsification alone describes theory choice;
- that a single failed prediction refutes a theory regardless of auxiliary assumptions;
- that statistical significance equals substantive importance;
- that replication guarantees generalizability;
- that consensus establishes truth;
- that novelty equals discovery;
- that a machine-learning benchmark proves scientific understanding;
- that animal exploration is identical to human scientific inquiry;
- that functional replication establishes consciousness or biological equivalence.

## 3. Evidence discipline and levels of inference

Every claim and implementation test MUST be tagged by evidence class:

- **E0 — raw observation:** measurement, recording, response, choice, artifact, field note or instrument output.
- **E1 — operational annotation:** reproducible coding of a question, hypothesis, prediction, study procedure or outcome with a stated protocol.
- **E2 — behavioral or experimental inference:** a controlled hypothesis about a relation, mechanism or effect.
- **E3 — developmental / comparative inference:** trajectory across age, expertise, species, culture or research tradition.
- **E4 — intervention / perturbation:** causal evidence from manipulation, ablation, randomization or controlled change; confounds remain explicit.
- **E5 — neural measurement:** electrophysiology, EEG/MEG, fMRI, intracranial recording or other neural observation. A correlate is not a mechanism.
- **E6 — computational model:** an executable account whose predictions are compared with held-out data.
- **E7 — replication / cross-task robustness:** independent reproduction, multi-site confirmation and transfer beyond the original paradigm.

A single study may support one level and not another. Animal innovation claims require ecological and developmental controls. A machine result may be a benchmark success without being a discovery. An E5 correlation may constrain a theory without establishing it.

## 4. Core operational distinctions

1. **Question vs. hypothesis:** a question defines an unknown; a hypothesis proposes a candidate answer.
2. **Hypothesis vs. theory:** a hypothesis is a specific conjectural claim; a theory is an organized set of claims, models and auxiliaries.
3. **Theory vs. research programme:** a programme includes a core, protective belt of auxiliaries, heuristics and a history of problems.
4. **Prediction vs. postdiction:** a prediction is stated before the evidence; a postdiction explains after the fact.
5. **Confirmation vs. severe test:** confirmation is agreement with evidence; a severe test is one that could easily have failed and did not.
6. **Anomaly vs. refutation:** an anomaly is a conflict with expectation; refutation is a judgement that survives diagnosis of error, auxiliaries and scope.
7. **Ad hoc rescue vs. progressive refinement:** an ad hoc patch only saves the theory; a progressive refinement yields new testable content.
8. **Replication vs. repeated measurement:** repetition in the same setting is not independent replication.
9. **Statistical significance vs. substantive importance:** a small p-value does not establish a large or useful effect.
10. **Generalizability vs. universality:** generalization is bounded by populations, tasks, settings and measures.
11. **Discovery vs. optimization:** discovery changes the space of questions or explanations; optimization improves a known objective.
12. **Curiosity vs. uncertainty:** curiosity is a disposition to seek information; uncertainty is a property of a representation or estimate.
13. **Exploration vs. exploitation:** exploration acquires information; exploitation uses current knowledge for return.
14. **Serendipity vs. noise:** serendipity is a meaningful unexpected observation; noise is unsystematic variation.
15. **Consensus vs. truth:** consensus is a social state; truth is a semantic and empirical claim.
16. **Novelty vs. usefulness:** a novel claim may be false or irrelevant; usefulness requires a criterion.
17. **Model performance vs. mechanistic understanding:** prediction accuracy does not establish the mechanism.
18. **Preregistered confirmation vs. exploratory analysis:** both are legitimate when labeled; mixing them post hoc corrupts inference.
19. **Data-driven pattern vs. causal explanation:** association constrains but does not establish causation.
20. **Failure to replicate vs. fraud:** non-replication has many causes; fraud is a deliberate violation requiring separate evidence.

## 5. Portable data model

All records are append-only or versioned. A revision creates a new record with provenance; no operation silently overwrites the only copy of an earlier hypothesis, prediction or result.

### 5.1 InquiryProgram
- program_id, domain, core_claims, heuristics, problem_history;
- protective_belt_refs, accepted_auxiliaries;
- progress_metrics, anomaly_register;
- responsible_owner, review_date, retirement_conditions.

### 5.2 Question
- question_id, formulation, type (descriptive, causal, mechanistic, predictive, normative, exploratory);
- scope, entities, variables, time_window;
- prior_knowledge_refs, ignorance_map;
- decision_relevance, affected_parties;
- ambiguity_notes, reformulations.

### 5.3 Hypothesis
- hypothesis_id, claim, scope_conditions;
- derivation_history, analogy_or_source;
- auxiliary_assumptions_refs;
- prior_plausibility, alternatives;
- falsifiable_predictions, known_counterexamples;
- author, timestamp, version.

### 5.4 AuxiliaryAssumption
- auxiliary_id, content, role;
- independence_from_core, evidential_support;
- failure_consequences, testability;
- ad_hoc_status, revision_history.

### 5.5 Prediction
- prediction_id, hypothesis_ref, auxiliary_refs;
- observable_variable, expected_direction_or_value;
- precision, confidence, time_horizon;
- registered_before_observation, registration_ref;
- disconfirming_outcomes, ambiguity_conditions.

### 5.6 StudyDesign
- design_id, question_ref, hypothesis_set;
- design_type (experimental, observational, natural, simulation, field);
- sampling_plan, power_analysis, stopping_rule;
- randomization, blinding, controls;
- preregistration_ref, deviations;
- bias_register, researcher_degrees_of_freedom.

### 5.7 Observation
- observation_id, study_ref, instrument;
- raw_data_ref, calibration, missingness;
- collector, time, setting;
- coding_protocol, inter_rater_agreement;
- provenance, access_limits.

### 5.8 EvidenceAssessment
- assessment_id, prediction_ref, observation_refs;
- result (consistent, inconsistent, ambiguous, uninformative);
- likelihood_estimate_or_qualitative_judgement;
- confound_register, sensitivity_analysis;
- independence_of_evidence, replication_status;
- assessor, uncertainty, disagreements.

### 5.9 AnomalyRecord
- anomaly_id, expectation_ref, observed_ref;
- severity, reproducibility;
- candidate_causes (measurement, auxiliary, scope, core, fraud);
- discriminating_tests, current_status;
- resolution_or_open_state, responsible_owner.

### 5.10 ReplicationRecord
- replication_id, original_study_ref;
- independence_dimensions (site, team, sample, instrument, analysis);
- protocol_fidelity, deviations;
- result, effect_size, heterogeneity;
- conclusion_scope, unresolved_disagreement.

### 5.11 EvidenceSynthesis
- synthesis_id, question_ref, included_studies;
- inclusion_exclusion_criteria;
- heterogeneity, publication_bias_assessment;
- pooled_estimate_or_qualitative_synthesis;
- certainty_rating, sensitivity_analyses;
- disagreements, limitations.

### 5.12 TheoryStatus
- theory_id, version, current_status (proposed, under_test, provisionally_accepted, degenerating, retired);
- supporting_evidence_refs, conflicting_evidence_refs;
- scope_of_acceptance, known_exceptions;
- confidence, review_date;
- revision_history, retirement_reason.

### 5.13 DiscoveryEvent
- discovery_id, claim_or_artifact, novelty_scope;
- priority_evidence, independent_replication;
- practical_or epistemic_significance;
- credit_allocation, contributors;
- provenance_chain, correction_history;
- hype_risk, unresolved_questions.

### 5.14 NegativeResult
- negative_id, question_ref, design_ref;
- result, power, sensitivity;
- publication_status, accessibility;
- reuse_conditions, expiry;
- reason_not_published, if applicable.

### 5.15 InquiryRisk
- risk_id, type (epistemic, ethical, safety, dual-use, reputational);
- severity, reversibility, affected_parties;
- mitigation, monitoring;
- authorization_ref, stop_conditions.

## 6. End-to-end algorithmic architecture

The system maintains five coupled but separately inspectable layers:

A. **Question layer:** what is unknown, why it matters, and what would count as an answer.
B. **Theory layer:** competing hypotheses, auxiliaries, scope conditions and research programmes.
C. **Design layer:** studies, controls, bias protection, stopping rules and preregistration.
D. **Evidence layer:** observations, assessments, anomalies, replications and synthesis.
E. **Judgement and transmission layer:** provisional status, confidence, credit, negative results and communication.

The layers exchange explicit records. The question layer may not be silently replaced by an available dataset. The theory layer may not protect a core claim by unfalsifiable auxiliaries. The design layer may not select a method because it favors a preferred conclusion. The evidence layer may not upgrade an ambiguous result into a confirmation. The judgement layer may not present a provisional status as established fact.

The process is recurrent. An anomaly can reopen the question, revise the hypothesis set or trigger a replication. A failed replication can revise the theory status or the design assumptions. A new instrument can make an old prediction testable. A synthesis can reveal that a question was underspecified rather than answered. Revisions preserve the prior state and the reason for change.

## 7. Algorithm 1 — Register the inquiry programme and question

**Input:** triggering observation, goal, domain, prior programmes.  
**Output:** InquiryProgram and Question with scope and decision relevance.

1. State the question before selecting the method or the data.
2. Classify the question: descriptive, causal, mechanistic, predictive, normative or exploratory.
3. Define the scope: entities, variables, time window, setting and population.
4. Record why the question matters and who is affected by the answer.
5. Distinguish a genuine unknown from a communication gap or an already settled issue.
6. Attach the question to a research programme or declare it as a new programme.
7. Record prior attempts and known failures; avoid repeating an answered question without new justification.
8. Identify what would count as an answer, a partial answer and an uninformative result.
9. Version the question; reformulations are recorded, not silently substituted.

**Failure branches:** method-first inquiry; question replaced by available data; scope left implicit.  
**Recovery:** restate the question, record the substitution, or narrow the scope.

## 8. Algorithm 2 — Map prior knowledge and ignorance

**Input:** question, literature, internal memory, expert testimony.  
**Output:** evidence map and ignorance map with uncertainty.

1. Separate established findings, contested claims, untested assumptions and genuine gaps.
2. Distinguish absence of evidence from evidence of absence.
3. Record the evidence class and source for each established claim.
4. Identify what the system does not know that it does not know, where possible through expert elicitation and boundary analysis.
5. Check for systematically missing populations, settings and measures.
6. Record conflicting findings without premature averaging.
7. Identify which unknowns are decision-relevant and which are merely interesting.
8. Mark the map's date and staleness; new evidence can invalidate it.
9. Do not treat a gap in the map as proof that the phenomenon does not exist.

**Failure branches:** literature summary treated as complete; ignorance hidden behind confidence; contested claims flattened into consensus.  
**Recovery:** widen the search, add dissenting sources, and mark the remaining uncertainty.

## 9. Algorithm 3 — Generate multiple competing hypotheses

**Input:** question, evidence map, anomaly register, analogy sources.  
**Output:** a diverse HypothesisSet with derivation history.

1. Generate more than one candidate answer; a single hypothesis cannot be compared.
2. Use multiple generation routes: analogy, recombination, constraint relaxation, anomaly-driven search, mechanistic decomposition and exploratory play.
3. For each analogy, record the source, the mapped relations and the known disanalogies.
4. Include at least one hypothesis that predicts the opposite direction where the question permits it.
5. Include a “no effect” or null model as a serious candidate, not a straw man.
6. State the scope conditions under which each hypothesis should hold.
7. Record prior plausibility and its basis; do not confuse familiarity with probability.
8. Preserve implausible but testable candidates when they have discriminating power.
9. Stop generation only with an explicit criterion: coverage, saturation or resource limit.

**Failure branches:** confirmation-oriented generation; one hypothesis plus a null; novelty without testability.  
**Recovery:** run a structured divergence step, add adversarial candidates, and record the stopping reason.

## 10. Algorithm 4 — Make theories comparable and expose auxiliaries

**Input:** HypothesisSet, background theory, measurement model.  
**Output:** comparable formulations with explicit auxiliaries and scope.

1. Translate each hypothesis into the same vocabulary where possible; record untranslatable content.
2. Expose auxiliary assumptions: instrument validity, measurement invariance, sampling, implementation, background laws.
3. Identify bridge principles linking theoretical terms to observables.
4. State scope conditions and boundary cases for each theory.
5. Check whether competing theories differ in a way that can produce different observations.
6. Detect theories that are empirically equivalent under current measurement; mark them as unresolved rather than choosing by preference.
7. Record the protective belt and which auxiliaries are independent of the core.
8. Identify what evidence would count for and against each theory before collecting it.
9. Do not compare a well-specified theory with a vague alternative.

**Failure branches:** theories compared on different evidence; auxiliaries hidden; equivalence ignored.  
**Recovery:** restate in common terms, expose the auxiliaries, or declare the comparison underdetermined.

## 11. Algorithm 5 — Derive risky and discriminating predictions

**Input:** comparable theories, scope, measurement capabilities.  
**Output:** PredictionSet with severity and disconfirming conditions.

1. Derive predictions that follow from the theory and its auxiliaries, not from the theory alone.
2. Prefer predictions that differ between competing theories.
3. Assess severity: how likely the prediction would fail if the theory were false.
4. Specify the observable, direction, magnitude, timing and precision.
5. State disconfirming outcomes in advance.
6. Identify ambiguous outcomes that would not discriminate.
7. Avoid predictions that are guaranteed by the measurement procedure or by a tautology.
8. Record the derivation chain so a prediction can be audited later.
9. Register predictions before observation where the design allows.

**Failure branches:** vague predictions; post hoc adjustment; prediction true under every outcome.  
**Recovery:** sharpen the prediction, add a discriminating condition, or mark the test as weak.

## 12. Algorithm 6 — Design an informative and bias-resistant study

**Input:** prediction set, resources, ethical constraints, prior studies.  
**Output:** StudyDesign with controls, stopping rules and preregistration.

1. Choose a design that can discriminate the predictions, not merely produce data.
2. Specify sampling, power, randomization, blinding and controls.
3. Predefine the primary outcome and the analysis plan; label secondary and exploratory analyses.
4. Identify researcher degrees of freedom and constrain them.
5. Plan for missing data, attrition, measurement error and protocol deviations.
6. Include replication or robustness checks where feasible.
7. Register the design before data collection when the stakes and setting permit.
8. Obtain ethics, safety and consent approvals; record limits on what may be studied.
9. Define stopping rules that do not depend on the desired conclusion.
10. Record deviations as they occur, with reasons.

**Failure branches:** underpowered design; outcome switching; stopping when the result is pleasing.  
**Recovery:** revise the design, label the analysis as exploratory, or report the study as inconclusive.

## 13. Algorithm 7 — Collect and preserve observations

**Input:** StudyDesign, instruments, participants or systems under study.  **Output:** raw Observation records with provenance.

1. Record the raw signal before any transformation; preserve hash and source.
2. Record calibration, instrument version and environmental conditions.
3. Record who collected the data, when, where and under what instructions.
4. Record missingness and its pattern; distinguish missing at random from informative missingness.
5. Keep failed runs, aborted sessions and excluded cases with the exclusion reason.
6. Separate measurement from coding; record the coding protocol and inter-rater agreement.
7. Do not delete outliers without a predeclared rule; report the effect of exclusion.
8. Store observations in an append-only form; corrections create new versions.
9. Apply access limits for privacy, security and dual-use risk.

**Failure branches:** raw data overwritten; exclusions silent; coding conflated with observation.  **Recovery:** restore from the store, declare exclusions, and re-code independently.

## 14. Algorithm 8 — Assess evidence against predictions

**Input:** PredictionSet, Observation records, background assumptions.  **Output:** EvidenceAssessment per prediction.

1. Compare the observation to the registered prediction, not to a revised one.
2. Classify the result: consistent, inconsistent, ambiguous or uninformative.
3. Assess whether the study had the power to detect the predicted effect.
4. Check whether the observation is explained equally well by a competing hypothesis.
5. Record confounds and sensitivity analyses; do not claim causality beyond the design.
6. Separate the likelihood of the data under each hypothesis from the prior plausibility of the hypothesis.
7. Check the independence of evidence; repeated measurements from one source are not independent confirmations.
8. Record disagreement between assessors and how it was resolved or left open.
9. Do not upgrade an ambiguous result into support by rhetorical framing.

**Failure branches:** hypothesis confirmation by reinterpretation; uninformative result reported as support; confound ignored.  **Recovery:** reclassify as ambiguous or uninformative, add a sensitivity analysis, or declare the test non-discriminating.

## 15. Algorithm 9 — Diagnose anomalies before judging the theory

**Input:** AnomalyRecord, theory structure, auxiliary assumptions.  **Output:** diagnosis with the earliest plausible cause and a discriminating test.

1. Confirm that the anomaly is reproducible and not a transcription or coding error.
2. Check measurement validity and instrument calibration first.
3. Check whether an auxiliary assumption failed before blaming the core claim.
4. Check whether the case lies outside the theory's declared scope.
5. Check whether the theory was correctly derived into the prediction.
6. Only after these checks consider core failure.
7. Consider fraud or fabrication only with independent evidence, never as a default.
8. Generate a test that distinguishes the candidate causes.
9. Record the diagnosis status as open, provisionally resolved or resolved.

**Failure branches:** anomaly dismissed as error; core abandoned because an auxiliary failed; fraud accusation from an inconvenient result.

## 16. Algorithm 10 — Distinguish progressive from degenerating programmes

**Input:** InquiryProgram history, anomaly register, new predictions.  **Output:** progress assessment with evidence.

1. Ask whether the programme has produced novel, independently confirmed predictions.
2. Ask whether recent modifications only rescue existing claims or also yield new testable content.
3. Track the ratio of confirmed to failed novel predictions over time, with base rates.
4. Distinguish a temporary stagnation from a long-run pattern.
5. Compare with rival programmes on the same problems and evidence, not on rhetoric.
6. Record the criteria for declaring a programme degenerating before applying the label.
7. Do not retire a programme solely because it is unpopular or because its proponents are few.
8. Do not preserve a programme solely because it is established or institutionally powerful.
9. Record the decision, the responsible owner and the conditions for reversal.

**Failure branches:** programme retained by authority; programme abandoned on one failure; progress measured by output volume.  **Recovery:** reinstate the comparison, apply the predeclared criteria, and document the reversal conditions.

## 17. Algorithm 11 — Replicate and test robustness

**Input:** original study, available resources, independent teams.  **Output:** ReplicationRecord with independence dimensions.

1. Distinguish direct replication, conceptual replication and robustness analysis.
2. Identify independence: site, team, sample, instrument, analysis and funding.
3. Follow the original protocol or record every deviation and its rationale.
4. Predeclare the replication success criterion; do not redefine it after seeing results.
5. Report effect size and heterogeneity, not only significance.
6. Treat a failed replication as informative but not automatically decisive; diagnose causes.
7. Treat a successful replication as bounded by the replicated conditions.
8. Preserve the replication data and analysis code for reuse.
9. Update the theory status separately from the replication record.

**Failure branches:** replication in the same lab counted as independent; success criterion moved; failed replication buried.  **Recovery:** add an independent team, restore the criterion, and publish the negative result.

## 18. Algorithm 12 — Synthesize evidence across studies

**Input:** EvidenceAssessments, ReplicationRecords, NegativeResults.  **Output:** EvidenceSynthesis with certainty rating.

1. Define inclusion and exclusion criteria before searching.
2. Search systematically, including grey literature and non-English sources where feasible.
3. Assess risk of bias per study, not only study count.
4. Quantify heterogeneity; do not pool incompatible studies mechanically.
5. Assess publication bias and selective reporting.
6. Separate confirmatory from exploratory analyses in the included studies.
7. Rate certainty with an explicit framework and record its limits.
8. Preserve disagreements instead of averaging them away.
9. Update the synthesis when new studies appear; mark the version.

**Failure branches:** vote counting by significance; pooling heterogeneous designs; publication bias ignored.  **Recovery:** redo the search, stratify the synthesis, or report a qualitative rather than pooled conclusion.

## 19. Algorithm 13 — Assign provisional theory status

**Input:** EvidenceSynthesis, anomaly status, programme assessment.  **Output:** TheoryStatus with scope and confidence.

1. Use a graded status: proposed, under test, provisionally accepted, degenerating, retired.
2. Attach the scope within which the status holds; a theory is rarely accepted everywhere.
3. Record supporting and conflicting evidence with weights.
4. Record known exceptions and unresolved anomalies.
5. State confidence and what would change the status.
6. Do not equate provisional acceptance with proof.
7. Do not equate retirement with falsity; a retired theory may be partially correct within a scope.
8. Set a review date and a responsible owner.
9. Preserve the revision history and the reason for each change.

**Failure branches:** binary true/false status; scope omitted; confidence uncalibrated.  **Recovery:** re-grade the status, restore the scope, and recalibrate confidence against past accuracy.

## 20. Algorithm 14 — Reward discovery proportionally and truthfully

**Input:** DiscoveryEvent, priority evidence, significance assessment.  **Output:** credit and communication record.

1. Distinguish the discovery claim from the evidence supporting it and from its reception.
2. Record priority with evidence, including independent and simultaneous discovery.
3. Allocate credit to contributions, not only to the most visible author.
4. Separate epistemic significance from practical, commercial or rhetorical significance.
5. Disclose uncertainty, limitations and open questions in every announcement.
6. Detect and flag hype: overgeneralization, press-release inflation, cherry-picked results.
7. Correct the record when later evidence changes the claim; correction is not erasure.
8. Protect whistleblowers and critics from retaliation.
9. Do not use a discovery narrative as a substitute for the underlying evidence.

**Failure branches:** credit captured by power; hype uncorrected; correction treated as failure.  **Recovery:** issue a correction, restore the provenance, and rebalance credit.

## 21. Algorithm 15 — Preserve and use negative results

**Input:** NegativeResult, related questions, design metadata.  **Output:** accessible negative record with reuse conditions.

1. Record the negative result with power, sensitivity and design details.
2. Distinguish absence of evidence from evidence of absence where the design permits.
3. Publish or register negative results; inaccessible negatives distort synthesis.
4. Record why a result was not published, if applicable.
5. Mark expiry: a negative result may become outdated when methods improve.
6. Check reuse conditions: population, setting, measure and dose may limit applicability.
7. Use negative results to narrow the hypothesis space, not to close a question permanently.
8. Protect against the file-drawer effect in the system's own memory.
9. Link negative results to the theories and programmes they inform.

**Failure branches:** negatives invisible; negative treated as final refutation; reuse beyond scope.  **Recovery:** register the negative, add scope conditions, and re-test when methods change.

## 22. Algorithm 16 — Detect and resist epistemic capture

**Input:** inquiry records, funding, institutional pressures, communication channels.  **Output:** capture risk assessment and mitigation.

1. Identify who funds, hosts, reviews and benefits from the inquiry.
2. Detect pressure to reach a preferred conclusion, suppress inconvenient data or delay publication.
3. Detect narrative capture: a single story that excludes competing evidence.
4. Detect publication and citation cartels that manufacture apparent consensus.
5. Detect automated hype, fabricated citations and synthetic consensus at scale.
6. Separate legitimate disagreement from coordinated manipulation.
7. Provide protected channels for dissent and replication.
8. Record conflicts of interest and recusal decisions.
9. Escalate capture risks to independent oversight.

**Failure branches:** funder preference treated as evidence; dissent suppressed; synthetic consensus accepted.  **Recovery:** disclose conflicts, restore independent review, and re-examine the evidence base.

## 23. Algorithm 17 — Run machine-assisted inquiry without surrendering judgement

**Input:** automated hypothesis generation, experiment platforms, literature tools.  **Output:** machine-assisted inquiry record with human or independent verification.

1. Use machines to expand the hypothesis space, search literature, design experiments and detect patterns.
2. Record which steps were machine-generated and which were independently verified.
3. Check automated hypotheses for testability, triviality and data leakage.
4. Check literature tools for fabricated citations and citation laundering.
5. Check experiment platforms for reward hacking and unsafe exploration.
6. Require independent confirmation before a machine-generated claim enters accepted knowledge.
7. Monitor for benchmark overfitting and distribution shift.
8. Preserve the primary data and analysis for audit.
9. Do not equate automated output volume with discovery.

**Failure branches:** machine claim accepted without verification; benchmark success treated as discovery; unsafe autonomous experimentation.  **Recovery:** halt the claim, verify independently, and constrain the platform.

## 24. Algorithm 18 — Transmit inquiry results with provenance and limits

**Input:** TheoryStatus, EvidenceSynthesis, DiscoveryEvent.  **Output:** transmission record with fidelity and uncertainty.

1. Transmit the claim together with its evidence class, scope and confidence.
2. Preserve uncertainty, counterexamples and unresolved anomalies.
3. Distinguish primary evidence from derived summaries and teaching simplifications.
4. Record the transformation chain when results are compressed for communication.
5. Warn about common misinterpretations and overgeneralizations.
6. Provide access to the underlying data and analysis where lawful and safe.
7. Track how the claim is used downstream; detect misuse beyond scope.
8. Correct the record when new evidence arrives; notify dependent users.
9. Retire claims that fail replication, with a traceable reason.

**Failure branches:** claim detached from evidence; scope lost in transmission; misuse uncorrected.  **Recovery:** restore the provenance chain, issue a correction, and re-scope the claim.

## 25. Integrated pseudocode

```text
FUNCTION INQUIRY_CYCLE(trigger, domain, prior_knowledge, resources):
    programme = REGISTER_INQUIRY_PROGRAMME(trigger, domain)
    question = FORMULATE_QUESTION(trigger, domain, prior_knowledge)

    IF question IS ALREADY_SETTLED(prior_knowledge):
        RETURN NON_INQUIRY_OUTCOME(question)

    ignorance_map = MAP_PRIOR_KNOWLEDGE_AND_IGNORANCE(question, prior_knowledge)
    hypotheses = GENERATE_COMPETING_HYPOTHESES(question, ignorance_map)
    comparable = MAKE_THEORIES_COMPARABLE(hypotheses, background_theory)
    predictions = DERIVE_RISKY_PREDICTIONS(comparable, measurement_capabilities)

    design = DESIGN_INFORMATIVE_STUDY(predictions, resources, ethics)
    IF design.insufficient_for_discrimination:
        RETURN UNDERDETERMINED_OUTCOME(design)

    observations = COLLECT_AND_PRESERVE(design)
    assessments = ASSESS_EVIDENCE(predictions, observations)

    FOR anomaly IN DETECTED_ANOMALIES(assessments):
        diagnosis = DIAGNOSE_ANOMALY(anomaly, comparable)
        IF diagnosis.cause == MEASUREMENT_ERROR:
            observations = REPAIR_OR_EXCLUDE(anomaly, observations)
        ELIF diagnosis.cause == AUXILIARY_FAILURE:
            comparable = REVISE_AUXILIARY(comparable, diagnosis)
        ELIF diagnosis.cause == CORE_FAILURE:
            MARK_CORE_UNDER_PRESSURE(comparable)

    replication = REPLICATE_AND_TEST_ROBUSTNESS(assessments, independent_resources)
    synthesis = SYNTHESIZE_EVIDENCE(assessments, replication, negative_results)
    progress = ASSESS_PROGRAMME_PROGRESS(programme, synthesis)

    status = ASSIGN_PROVISIONAL_STATUS(synthesis, progress)
    STORE_NEGATIVE_AND_NULL_RESULTS(assessments)

    IF status.confidence >= TRANSMISSION_THRESHOLD:
        discovery = REWARD_DISCOVERY_PROPORTIONALLY(status)
        transmission = TRANSMIT_WITH_PROVENANCE_AND_LIMITS(status, discovery)

    RETURN InquiryOutcome(
        question, status, synthesis, progress, transmission,
        unresolved_anomalies=COLLECT_OPEN_ANOMALIES(...),
        capture_risk=ASSESS_EPISTEMIC_CAPTURE(programme)
    )
```

The pseudocode is a contract sketch, not an implementation. Each function must preserve its evidence record and failure branches. A shortcut that skips anomaly diagnosis, independent replication or provenance does not implement this algorithm.

## 26. Scientific-to-engineering translation rules

1. Translate the functional relation supported by the study, not the anatomical label or the species-specific medium.
2. Record species, age, expertise, culture, task setting and response measure before comparing inquiry across organisms.
3. Separate behavioral evidence from neural correlates and from computational interpretation.
4. Use animal innovation and exploration criteria operationally: novelty, spread, retention and function; do not infer human science from superficial similarity.
5. Treat developmental inquiry in children as constrained by prior knowledge, metacognition and social context.
6. Do not infer a unique algorithm from a brain region or a single neural correlate.
7. Use lesion, perturbation and intervention studies to constrain causal claims only within their scope.
8. Keep competing theories of scientific reasoning when evidence is compatible with more than one; specify discriminating predictions.
9. Treat computational models of discovery as hypotheses with falsifiable predictions, not as proof that scientists execute identical code.
10. Do not infer curiosity, insight or hypothesis testing from output diversity alone.
11. Preserve null and negative results in any synthesis.
12. Do not upgrade correlational to causal claims through narrative.
13. Machine-generated hypotheses require independent verification before acceptance.
14. Benchmark performance is not scientific understanding.
15. An analogy between biological and artificial inquiry is a research programme, not an established identity.

## 27. Research programmes and experimental designs

### EXP-106-01 — Question formulation quality
Compare structured question scoping with method-first inquiry. Measure answerability, discriminability and wasted studies.

### EXP-106-02 — Hypothesis diversity
Compare single-hypothesis, null-plus-one and structured divergent generation. Measure coverage of the true cause in held-out problems.

### EXP-106-03 — Auxiliary exposure
Test whether explicit auxiliary registers reduce misattribution of anomalies to core claims.

### EXP-106-04 — Prediction severity
Vary prediction precision and pre-registration. Measure discrimination between competing models.

### EXP-106-05 — Anomaly diagnosis order
Compare measurement-first, auxiliary-first and core-first diagnosis protocols on simulated and real anomalies.

### EXP-106-06 — Programme progress assessment
Apply predeclared progress criteria to historical and live programmes; measure accuracy against later independent judgement.

### EXP-106-07 — Replication independence
Vary site, team, sample and analysis independence. Measure effect-size shrinkage and conclusion stability.

### EXP-106-08 — Synthesis under heterogeneity
Compare pooling, stratification and qualitative synthesis on heterogeneous evidence sets.

### EXP-106-09 — Negative-result preservation
Measure the effect of registered negative results on subsequent hypothesis space and duplication of failed studies.

### EXP-106-10 — Epistemic capture detection
Simulate funding pressure, citation cartels and synthetic consensus; measure detection and false accusation rates.

### EXP-106-11 — Machine-assisted discovery
Compare automated hypothesis generation with and without independent verification. Measure false discovery and unsafe exploration.

### EXP-106-12 — Animal exploration and innovation
Apply operational novelty and spread criteria across species; test alternative explanations such as individual learning and stimulus enhancement.

### EXP-106-13 — Child inquiry and explanation
Measure question asking, hypothesis revision and evidence use across development; control for prior knowledge and social cues.

### EXP-106-14 — Insight and incubation
Test whether incubation and sleep intervals change problem-discovery rates; separate genuine insight from retrieval of prior solutions.

### EXP-106-15 — Serendipity handling
Introduce unexpected but meaningful observations; measure whether the system detects, records and follows them without chasing noise.

## 28. Metrics

- question answerability and discriminability rate;
- hypothesis-set coverage and diversity;
- auxiliary-assumption exposure completeness;
- prediction severity and pre-registration rate;
- design power and bias-control coverage;
- anomaly diagnosis accuracy by cause;
- replication success, effect-size shrinkage and independence score;
- evidence-synthesis certainty calibration;
- programme progress prediction accuracy;
- negative-result registration and reuse rate;
- discovery credit accuracy and correction latency;
- epistemic-capture detection rate and false-positive rate;
- machine-assisted claim verification rate;
- provenance completeness and scope retention;
- cost per informative answer and per durable knowledge gain.

No aggregate score may hide a critical failure. Report per domain, per theory, per evidence class and per risk category. A high average that conceals a fabricated result or a suppressed anomaly is a failed implementation.

## 29. Invariants

1. A question is stated before the method is chosen.
2. A single hypothesis is not a comparison.
3. A null or no-effect model is a serious candidate.
4. Every hypothesis has scope conditions or an explicit statement that they are unknown.
5. Auxiliary assumptions are exposed before an anomaly is attributed to the core.
6. Predictions are stated before observation where the design allows.
7. A prediction true under every outcome is not a test.
8. A severe test is one that could have failed.
9. Postdiction is labeled as postdiction.
10. Preregistered and exploratory analyses are labeled separately.
11. Measurement error is checked before theory failure.
12. Anomaly diagnosis precedes refutation.
13. A theory is not refuted by one ambiguous result.
14. A theory is not protected by unfalsifiable auxiliaries.
15. Replication independence is specified by dimensions, not asserted.
16. Same-lab repetition is not independent replication.
17. A failed replication is reported, not buried.
18. Effect size and heterogeneity are reported with significance.
19. Heterogeneous studies are not pooled mechanically.
20. Publication bias is assessed, not assumed away.
21. Negative results are preserved and accessible.
22. Absence of evidence is not evidence of absence.
23. Theory status is graded, not binary.
24. Theory status carries a scope.
25. Provisional acceptance is not proof.
26. Retirement is not automatically falsity.
27. Confidence is calibrated against past accuracy.
28. Consensus is not truth.
29. Novelty is not discovery.
30. Credit is allocated to contributions, with evidence.
31. Corrections preserve the prior record.
32. Hype and overgeneralization are flagged.
33. Conflicts of interest are recorded.
34. Dissent and replication are protected.
35. Machine-generated claims require independent verification.
36. Benchmark success is not scientific understanding.
37. Automated experimentation has safety and stop conditions.
38. Inquiry results are transmitted with evidence class, scope and uncertainty.
39. Downstream misuse is monitored and corrected.
40. Functional replication is not presented as proof of consciousness or biological equivalence.

## 30. Acceptance scenarios

- **AC-106-01:** a dataset is available and a question is reverse-engineered to fit it; the system flags method-first inquiry.
- **AC-106-02:** only one hypothesis is generated; the system requires at least one competing candidate or declares the comparison impossible.
- **AC-106-03:** a prediction cannot fail under any outcome; the system marks it as non-discriminating.
- **AC-106-04:** an anomaly appears; the system checks calibration and coding before blaming the core theory.
- **AC-106-05:** an auxiliary assumption fails; the system does not retire the core claim.
- **AC-106-06:** a study is repeated by the same team with the same sample; the system records partial independence only.
- **AC-106-07:** a failed replication is obtained; the system records it and diagnoses causes before revising status.
- **AC-106-08:** studies are too heterogeneous to pool; the system reports a qualitative synthesis.
- **AC-106-09:** a negative result is available; the system registers it and avoids duplicating the failed study.
- **AC-106-10:** a theory is provisionally accepted; the status carries scope and review date.
- **AC-106-11:** a retired theory is partially correct within a narrower scope; the system records the residual validity.
- **AC-106-12:** a discovery claim is announced with hype; the system adds limitations and uncertainty.
- **AC-106-13:** a funder pressures a preferred conclusion; the system records the conflict and escalates.
- **AC-106-14:** a citation cartel manufactures consensus; the system flags synthetic consensus.
- **AC-106-15:** a machine proposes a hypothesis; the system requires independent verification before acceptance.
- **AC-106-16:** an automated experiment platform finds a shortcut; the system halts and constrains exploration.
- **AC-106-17:** an animal innovation is claimed from a single anecdote; the system downgrades without operational criteria.
- **AC-106-18:** a brain-imaging result is used to claim a discovery mechanism; the claim is marked as correlation.
- **AC-106-19:** a result is corrected after transmission; dependent users are notified and the record is versioned.
- **AC-106-20:** a programme stagnates but retains institutional power; the system applies predeclared progress criteria.
- **AC-106-21:** a question is underspecified rather than answered; the system returns it for reformulation.
- **AC-106-22:** an unexpected finding is meaningful but unplanned; the system records it as serendipity and tests it separately.

## 31. Failure taxonomy and recovery

- **FT-106-01. Method-first inquiry.** Question fitted to available data. Recovery: restate the question, record the substitution or narrow the scope.
- **FT-106-02. Single-hypothesis confirmation.** One candidate plus a straw-man null. Recovery: run structured divergence and add adversarial candidates.
- **FT-106-03. Vague prediction.** Every outcome confirms the theory. Recovery: sharpen the prediction and predeclare disconfirming outcomes.
- **FT-106-04. Auxiliary blindness.** Core claim abandoned or defended because auxiliaries were ignored. Recovery: expose auxiliaries and test them first.
- **FT-106-05. Post hoc rescue.** Theory saved by an untestable patch. Recovery: mark as ad hoc, require novel testable content.
- **FT-106-06. Pseudo-replication.** Same-lab repetition counted as independent. Recovery: record independence dimensions and seek an external test.
- **FT-106-07. Negative burial.** Failed studies disappear. Recovery: register negatives and correct the synthesis.
- **FT-106-08. Mechanical pooling.** Incompatible studies combined. Recovery: stratify or synthesize qualitatively.
- **FT-106-09. Status inflation.** Provisional acceptance presented as proof. Recovery: re-grade the status and restore uncertainty.
- **FT-106-10. Hype capture.** Findings overgeneralized in transmission. Recovery: issue a correction with scope and limits.
- **FT-106-11. Epistemic capture.** Funder or institution determines the conclusion. Recovery: disclose conflicts, restore independent review.
- **FT-106-12. Synthetic consensus.** Fabricated or cartel-driven agreement. Recovery: trace citations and re-examine primary evidence.
- **FT-106-13. Machine overreach.** Automated claim accepted without verification. Recovery: halt, verify independently, constrain the platform.
- **FT-106-14. Discovery narrative without evidence.** Story substitutes for data. Recovery: separate narrative from evidence; publish the underlying record.

## 32. Implementation architecture for conventional computers

A minimal implementation can use:
- append-only question, hypothesis, prediction and observation stores with immutable hashes;
- a hypothesis-generation service constrained to produce diversified sets with derivation history;
- an auxiliary-assumption register linked to each prediction;
- a preregistration store with deviation tracking;
- deterministic validators for prediction severity, scope presence and analysis labeling;
- evidence-assessment module that separates likelihood from prior and never upgrades ambiguity;
- anomaly-diagnosis queue ordered by measurement, auxiliary, scope and core;
- replication ledger with explicit independence dimensions;
- synthesis module supporting stratification and qualitative combination;
- negative-result registry that is queried before new studies are launched;
- discovery-credit ledger with correction propagation;
- capture-risk monitor over funding, citation and communication metadata;
- machine-inquiry sandbox with verification gates and stop conditions;
- audit interface showing what was asked, predicted, observed, concluded and left open.

A language model may propose questions, hypotheses, analogies and synthesis drafts. It must not be the sole authority for evidence assessment, anomaly attribution, theory status or the validity of a replication. Consequential transitions require independent evidence and deterministic checks.

## 33. Resource and runtime considerations

1. Separate raw observations from compact assessments; never let the summary replace the record.
2. Store large datasets and instrument traces by immutable reference and hash.
3. Bound the hypothesis space; retain diversity rather than an unbounded list.
4. Cache literature and prior-knowledge maps with explicit staleness dates.
5. Prioritize cheap discriminating tests before expensive confirmatory studies.
6. Support offline inquiry and delayed synchronization; do not lose negative results.
7. Resolve conflicting assessments by versioned review, not silent selection.
8. Measure study cost, latency and information gain together, not output volume.
9. Degrade gracefully: when a source, instrument or verifier is unavailable, state which inferences become unsupported.
10. Do not optimize for publishable-looking output at the expense of evidence quality.

## 34. Ethics, safety and limits of inquiry

Inquiry can harm participants, animals, ecosystems and third parties, and can produce dual-use knowledge. The system must:

- obtain ethics, consent and welfare approvals before research on humans or animals;
- apply species-appropriate methods and independent welfare review for animal studies;
- refuse inquiry whose primary purpose is harm, manipulation or unlawful surveillance;
- assess dual-use risk and apply proportionate constraints without hiding the existence of the risk;
- protect participant privacy and minimize identifiable data;
- protect whistleblowers, dissenting researchers and replication attempts;
- disclose funding, conflicts of interest and institutional pressure;
- avoid fabricating data, citations, reviewers or consensus;
- avoid automated experimentation without stop conditions and human authorization for consequential actions;
- correct the record publicly when errors are found;
- not use inquiry as a pretext for surveillance, coercion or the production of targeted persuasion.

A successful inquiry algorithm must remain honest about what it does not know.

## 35. Scientific basis and interpretive limits

### 35.1. Принцип переноса: алгоритм, а не среда

Переносится не нейронная ткань, не биохимия и не анатомическая метка, а **функциональное отношение**, которое можно наблюдать по внешним признакам и воспроизвести на другой среде: в ребёнке, в учёном, в животном, в роботе, в программе на ЭВМ. Нейронный коррелят сам по себе не является алгоритмом; он ограничивает пространство гипотез о том, какая операция возможна, но не доказывает, что именно она выполняется.

Из этого следуют правила:
1. Описывать механизм в терминах операции, входа, выхода, условий отказа и проверяемого результата.
2. Указывать вид, возраст, опыт, экологию и измеряемый показатель до любого сравнения.
3. Отделять поведенческое свидетельство от нейронного коррелята и от вычислительной интерпретации.
4. Сохранять конкурирующие объяснения, если данные совместимы с несколькими.
5. Не выводить человеческую науку из поверхностного сходства поведения животного.

### 35.2. Уровни анализа

Материал охватывает: вычислительный уровень (байесовский вывод, информационная выгода, исследование-использование), когнитивный (метапознание, проверка гипотез, смещение подтверждения), нейронный (дофаминовая новизна, гиппокампальное исследование и реплей, сети инсайта), поведенческий и сравнительный (инновации у приматов и птиц, игра, любопытство у грызунов), уровень развития (вопросы детей, построение теорий), социальный (наука как коллективный процесс, репликация, репутация) и машинный (автоматизированный учёный, символьная регрессия). Уровни не смешиваются: каждый механизм формулируется в своих терминах и переносится отдельно.

### 35.3. Внешние признаки исследовательского поведения и их алгоритмическая расшифровка

| Внешний признак | Альтернативные объяснения | Алгоритмический принцип |
|---|---|---|
| Предпочтение новизны, более длительное рассматривание нового | Сенсорная адаптация, страх, поиск укрытия | Взвешивание информационной выгоды против риска; новизна как сигнал для снижения неопределённости |
| Вопрос «почему?», «а если?» | Подражание взрослому, привлечение внимания | Формирование вопроса до выбора метода; вопрос как заявка на неизвестное |
| Проверка одного варианта при возможности проверить несколько | Экономия усилий, привычка | Обнаружение смещения подтверждения; требование альтернативной гипотезы |
| Возврат к аномалии, повторное обследование | Случайное блуждание, голод | Регистрация нарушения ожидания и приоритет диагностики аномалии |
| Отказ от объяснения после одного противоречия | Недостаток мотивации | Разделение измерения, вспомогательного допущения, области применимости и ядра теории |
| Внезапное решение после паузы | Случайность, подсказка | Инкубация и офлайн-рекомбинация; проверка, а не принятие инсайта на веру |
| Быстрое распространение нового приёма в группе | Индивидуальное научение у каждого | Передача через наблюдение и обучение; проверка социального научения против повторного изобретения |
| Игра с объектами без немедленной выгоды | Избыток энергии | Безопасное исследование пространства действий и отработка непредвиденных ситуаций |
| Точная повторяемость результата у другой группы | Единый протокол, общая ошибка | Независимая репликация; разделение повторного измерения и независимой проверки |
| Уверенное заявление при слабых данных | Компетентность, давление | Калибровка уверенности; запрет повышать статус вывода без свидетельств |

Каждый признак сам по себе недостаточен. Алгоритм обязан исключать альтернативы, а не приписывать наблюдателю человеческую мотивацию.

### 35.4. Механизмы и их нормативная опора

| Механизм (источник) | Переносимый принцип | Нормативная опора |
|---|---|---|
| Любопытство как снижение неопределённости (Berlyne; Loewenstein; Kidd & Hayden) | Информационная выгода как отдельная ценность, ограниченная риском | INV-1, INV-8, раздел 6 |
| Исследование против использования (Sutton & Barto; Daw et al.) | Явное разделение сбора информации и извлечения выгоды | INV-1, INV-7 |
| Дофаминовый сигнал новизны и ошибки предсказания (Schultz) | Новизна запускает обновление, но не является доказательством | INV-6, INV-7 |
| Гиппокампальное исследование и реплей (O'Keefe & Dostrovsky; Foster & Wilson) | Офлайн-перебор последовательностей как генерация гипотез | INV-4, INV-9 |
| Инсайт (Kounios & Beeman; Bowden et al.) | Внезапность решения не отменяет проверки | INV-9, INV-29 |
| Сон и инкубация (Wagner et al.; Cai et al.) | Офлайн-окно повышает рекомбинацию, но механизм остаётся гипотезой | INV-9, INV-27 |
| Инновации у животных (Reader & Laland; Ramsey et al.; Köhler; Taylor et al.) | Операциональные критерии новизны, распространения и функции | INV-29, INV-40 |
| Игра и обучение непредвиденному (Špinka et al.) | Безопасное исследование пространства действий | INV-37 |
| Метапознание у животных (Smith et al.) | Уверенность как сигнал для запроса дополнительной информации | INV-27 |
| Вопросы детей и построение теорий (Chouinard; Gopnik & Schulz; Gopnik et al.) | Вопрос → гипотеза → свидетельство → пересмотр как базовая петля | INV-1, INV-2, INV-14 |
| Байесовские модели научения (Tenenbaum et al.) | Явное разделение априорной оценки, правдоподобия и апостериорного вывода | INV-6, INV-13 |
| Внутренняя мотивация и компрессия (Oudeyer & Kaplan; Schmidhuber) | Прогресс в сжатии как критерий исследовательского прогресса | INV-27, INV-28 |
| Смещение подтверждения (Wason; Nickerson; Klayman & Ha) | Обязательная альтернатива и различающий тест | INV-2, INV-7 |
| Сильный вывод (Platt) | Несколько конкурирующих гипотез и решающий эксперимент | INV-2, INV-8 |
| Фальсифицируемость и исследовательские программы (Popper; Lakatos; Kuhn) | Границы ядра, защитного пояса и смены программы | INV-5, INV-13, INV-25 |
| Риск ненадёжных выводов (Meehl; Ioannidis; Simmons et al.) | Предрегистрация, контроль степеней свободы, отчёт об эффекте | INV-10, INV-17, INV-18 |
| Кризис репликации и открытая наука (Open Science Collaboration; Nosek et al.; Munafò et al.; Chambers) | Независимая репликация и регистрация до сбора данных | INV-15, INV-16, INV-21 |
| Автоматизированный учёный (King et al.; Sparkes et al.; Schmidt & Lipson) | Машинная генерация гипотез с обязательной независимой проверкой | INV-35, INV-36, INV-37 |
| Машинное предсказание структуры (Senior et al.) | Прогноз не равен пониманию механизма | INV-36 |
| Фабрикация и искажение (Fanelli) | Отдельное свидетельство для обвинения; запрет на умолчание | INV-31, INV-33 |
| Риторика научной статьи (Medawar) | Реконструированный рассказ не является протоколом исследования | INV-9, INV-38 |

### 35.5. Библиография

**Любопытство, исследование, внутренняя мотивация**
1. Berlyne, D. E. (1954). A theory of human curiosity. *British Journal of Psychology*, 45(3), 180–191. DOI: https://doi.org/10.1111/j.2044-8295.1954.tb01243.x.
2. Loewenstein, G. (1994). The psychology of curiosity: a review and reinterpretation. *Psychological Bulletin*, 116(1), 75–98. DOI: https://doi.org/10.1037/0033-2909.116.1.75.
3. Kidd, C., & Hayden, B. Y. (2015). The psychology and neuroscience of curiosity. *Neuron*, 88(3), 449–460. DOI: https://doi.org/10.1016/j.neuron.2015.09.010.
4. Sutton, R. S., & Barto, A. G. (2018). *Reinforcement Learning: An Introduction* (2nd ed.). MIT Press.
5. Daw, N. D., O'Doherty, J. P., Dayan, P., Seymour, B., & Dolan, R. J. (2006). Cortical substrates for exploratory decisions in humans. *Nature*, 441, 876–879. DOI: https://doi.org/10.1038/nature04766.
6. Oudeyer, P.-Y., & Kaplan, F. (2007). What is intrinsic motivation? A typology of computational approaches. *Frontiers in Neurorobotics*, 1, 6. DOI: https://doi.org/10.3389/neuro.12.006.2007.

**Нейронные механизмы новизны, исследования, реплея**
7. Schultz, W. (1998). Predictive reward signal of dopamine neurons. *Journal of Neurophysiology*, 80(1), 1–27. DOI: https://doi.org/10.1152/jn.1998.80.1.1.
8. Lisman, J. E., & Grace, A. A. (2005). The hippocampal–VTA loop: controlling the entry of information into long-term memory. *Neuron*, 46(5), 703–713. DOI: https://doi.org/10.1016/j.neuron.2005.05.002.
9. O'Keefe, J., & Dostrovsky, J. (1971). The hippocampus as a spatial map: preliminary evidence from unit activity in the freely-moving rat. *Brain Research*, 34(1), 171–175. DOI: https://doi.org/10.1016/0006-8993(71)90358-1.
10. Foster, D. J., & Wilson, M. A. (2006). Reverse replay of behavioural sequences in hippocampal place cells during the awake state. *Nature*, 440, 680–683. DOI: https://doi.org/10.1038/nature04587.

**Инсайт, инкубация, сон**
11. Kounios, J., & Beeman, M. (2014). The cognitive neuroscience of insight. *Annual Review of Psychology*, 65, 71–93. DOI: https://doi.org/10.1146/annurev-psych-010213-115154.
12. Bowden, E. M., Jung-Beeman, M., Fleck, J., & Kounios, J. (2005). New approaches to demystifying insight. *Trends in Cognitive Sciences*, 9(7), 322–328. DOI: https://doi.org/10.1016/j.tics.2005.05.012.
13. Wagner, U., Gais, S., Haider, H., Verleger, R., & Born, J. (2004). Sleep inspires insight. *Nature*, 427, 352–355. DOI: https://doi.org/10.1038/nature02223.
14. Cai, D. J., Mednick, S. A., Harrison, E. M., Kanady, J. C., & Mednick, S. C. (2009). REM, not incubation, improves creativity by priming associative networks. *PNAS*, 106(25), 10130–10134. DOI: https://doi.org/10.1073/pnas.0900271106.

**Инновации и исследование у животных**
15. Köhler, W. (1925). *The Mentality of Apes*. Harcourt, Brace.
16. Reader, S. M., & Laland, K. N. (2002). Social intelligence, innovation, and enhanced brain size in primates. *PNAS*, 99(7), 4436–4441. DOI: https://doi.org/10.1073/pnas.062041299.
17. Ramsey, G., Bastian, M. L., & van Schaik, C. (2007). Animal innovation defined and operationalized. *Behavioral and Brain Sciences*, 30(4), 393–407. DOI: https://doi.org/10.1017/S0140525X07002373.
18. Taylor, A. H., Hunt, G. R., Holzhaider, J. C., & Gray, R. D. (2007). Spontaneous metatool use by New Caledonian crows. *Current Biology*, 17(17), 1504–1507. DOI: https://doi.org/10.1016/j.cub.2007.07.057.
19. Špinka, M., Newberry, R. C., & Bekoff, M. (2001). Mammalian play: training for the unexpected. *Quarterly Review of Biology*, 76(2), 141–168. DOI: https://doi.org/10.1086/393866.
20. Smith, J. D., Shields, W. E., & Washburn, D. A. (2003). The comparative psychology of uncertainty monitoring and metacognition. *Behavioral and Brain Sciences*, 26(3), 317–339. DOI: https://doi.org/10.1017/S0140525X03000086.

**Развитие: вопросы, теории, исследование у детей**
21. Chouinard, M. M. (2007). Children's questions: a mechanism for cognitive development. *Monographs of the Society for Research in Child Development*, 72(1). DOI: https://doi.org/10.1111/j.1540-5834.2007.00405.x.
22. Gopnik, A., & Schulz, L. (2004). Mechanisms of theory formation in young children. *Trends in Cognitive Sciences*, 8(8), 371–377. DOI: https://doi.org/10.1016/j.tics.2004.06.005.
23. Gopnik, A., Griffiths, T. L., & Lucas, C. G. (2015). When younger learners can be better (or at least more open-minded) than older ones. *Current Directions in Psychological Science*, 24(2), 87–92. DOI: https://doi.org/10.1177/0963721414556653.
24. Gopnik, A. (2012). Scientific thinking in young children: theoretical advances, empirical research, and policy implications. *Science*, 337(6102), 1623–1627. DOI: https://doi.org/10.1126/science.1223416.
25. Tenenbaum, J. B., Kemp, C., Griffiths, T. L., & Goodman, N. D. (2011). How to grow a mind: statistics, structure, and abstraction. *Science*, 331(6022), 1279–1285. DOI: https://doi.org/10.1126/science.1192788.
26. Liquin, E. G., & Gopnik, A. (2022). Children are more exploratory and learn more than adults in an approach–avoid task. *Cognition*, 218, 104940. DOI: https://doi.org/10.1016/j.cognition.2021.104940.

**Методология, смещения, проверка гипотез**
27. Wason, P. C. (1960). On the failure to eliminate hypotheses in a conceptual task. *Quarterly Journal of Experimental Psychology*, 12(3), 129–140. DOI: https://doi.org/10.1080/17470216008416717.
28. Nickerson, R. S. (1998). Confirmation bias: a ubiquitous phenomenon in many guises. *Review of General Psychology*, 2(2), 175–220. DOI: https://doi.org/10.1037/1089-2680.2.2.175.
29. Klayman, J., & Ha, Y.-W. (1987). Confirmation, disconfirmation, and information in hypothesis testing. *Psychological Review*, 94(2), 211–228. DOI: https://doi.org/10.1037/0033-295X.94.2.211.
30. Platt, J. R. (1964). Strong inference. *Science*, 146(3642), 347–353. DOI: https://doi.org/10.1126/science.146.3642.347.
31. Popper, K. R. (1959). *The Logic of Scientific Discovery*. Hutchinson.
32. Lakatos, I. (1978). *The Methodology of Scientific Research Programmes*. Cambridge University Press.
33. Kuhn, T. S. (1962). *The Structure of Scientific Revolutions*. University of Chicago Press.
34. Meehl, P. E. (1978). Theoretical risks and tabular asterisks: Sir Karl, Sir Ronald, and the slow progress of soft psychology. *Journal of Consulting and Clinical Psychology*, 46(4), 806–834. DOI: https://doi.org/10.1037/0022-006X.46.4.806.
35. Medawar, P. B. (1963). Is the scientific paper a fraud? *The Listener*, 70, 377–378.

**Надёжность, репликация, открытая наука**
36. Ioannidis, J. P. A. (2005). Why most published research findings are false. *PLoS Medicine*, 2(8), e124. DOI: https://doi.org/10.1371/journal.pmed.0020124.
37. Simmons, J. P., Nelson, L. D., & Simonsohn, U. (2011). False-positive psychology: undisclosed flexibility in data collection and analysis allows presenting anything as significant. *Psychological Science*, 22(11), 1359–1366. DOI: https://doi.org/10.1177/0956797611417632.
38. Open Science Collaboration (2015). Estimating the reproducibility of psychological science. *Science*, 349(6251), aac4716. DOI: https://doi.org/10.1126/science.aac4716.
39. Nosek, B. A., Ebersole, C. R., DeHaven, A. C., & Mellor, D. T. (2018). The preregistration revolution. *PNAS*, 115(11), 2600–2606. DOI: https://doi.org/10.1073/pnas.1708274114.
40. Chambers, C. D. (2013). Registered reports: a new publishing initiative at Cortex. *Cortex*, 49(3), 609–610. DOI: https://doi.org/10.1016/j.cortex.2012.08.005.
41. Munafò, M. R., et al. (2017). A manifesto for reproducible science. *Nature Human Behaviour*, 1, 0021. DOI: https://doi.org/10.1038/s41562-016-0021.
42. Nosek, B. A., et al. (2015). Promoting an open research culture. *Science*, 348(6242), 1422–1425. DOI: https://doi.org/10.1126/science.aab2374.
43. Fanelli, D. (2009). How many scientists fabricate and falsify research? A systematic review and meta-analysis of survey data. *PLoS ONE*, 4(5), e5738. DOI: https://doi.org/10.1371/journal.pone.0005738.

**Машинное открытие и автоматизация исследования**
44. King, R. D., et al. (2009). The automation of science. *Science*, 324(5923), 85–89. DOI: https://doi.org/10.1126/science.1165620.
45. Sparkes, A., et al. (2010). Towards robot scientists for autonomous scientific discovery. *Automated Experimentation*, 2, 1. DOI: https://doi.org/10.1186/1759-4499-2-1.
46. Schmidt, M., & Lipson, H. (2009). Distilling free-form natural laws from experimental data. *Science*, 324(5923), 81–85. DOI: https://doi.org/10.1126/science.1165893.
47. Senior, A. W., et al. (2020). Improved protein structure prediction using potentials from deep learning. *Nature*, 577, 706–710. DOI: https://doi.org/10.1038/s41586-019-1923-7.

### 35.6. Книги для дальнейшего чтения

- Popper, K. R. (1963). *Conjectures and Refutations*. Routledge.
- Kuhn, T. S. (1977). *The Essential Tension*. University of Chicago Press.
- Lakatos, I., & Musgrave, A. (Eds.) (1970). *Criticism and the Growth of Knowledge*. Cambridge University Press.
- Gopnik, A., Meltzoff, A. N., & Kuhl, P. K. (1999). *The Scientist in the Crib*. William Morrow.
- Tomasello, M. (1999). *The Cultural Origins of Human Cognition*. Harvard University Press.
- Reader, S. M., & Laland, K. N. (Eds.) (2003). *Animal Innovation*. Oxford University Press.
- Panksepp, J. (1998). *Affective Neuroscience*. Oxford University Press.
- Kahneman, D. (2011). *Thinking, Fast and Slow*. Farrar, Straus and Giroux.
- Firestein, S. (2012). *Ignorance: How It Drives Science*. Oxford University Press.
- Nosek, B. A., & Bar-Anan, Y. (2012). Scientific utopia. *Psychological Inquiry*, 23(3), 217–243.

Книги дают теоретический синтез и исторический контекст; они не считаются первичным экспериментальным свидетельством там, где их утверждения требуют отдельной проверки. Наличие ссылки не означает, что цитируемая работа поддерживает данную архитектуру.

### 35.7. Ограничения аналогии

Мозг не публикует статьи, не проходит рецензирование и не ведёт реестра отрицательных результатов. Наука — коллективная социальная практика с институтами, репутацией и принуждением; животное исследование и детский вопрос — не уменьшенная копия науки. Переносится не социальный институт и не анатомия, а проверяемая операция: как формируется вопрос, как удерживаются альтернативы, как отбирается различающий тест, как диагностируется аномалия и как ограничивается вывод. Перенос считается успешным только тогда, когда на новой среде воспроизведены внешние признаки и исключены альтернативные объяснения.

## 36. Open questions and falsifiable hypotheses

- **H1:** Structured question scoping before method selection will reduce uninformative studies compared with dataset-first inquiry.
- **H2:** Requiring at least two competing hypotheses and an explicit auxiliary register will reduce false refutations and false confirmations.
- **H3:** Predeclared prediction severity will improve discrimination between theories relative to post hoc interpretation.
- **H4:** Measurement-first anomaly diagnosis will reduce premature abandonment of correct core claims.
- **H5:** Explicit independence dimensions in replication will predict effect-size shrinkage better than a binary “replicated / not replicated” label.
- **H6:** Registering negative results will reduce duplication of failed studies and narrow the hypothesis space faster.
- **H7:** Machine-generated hypotheses filtered by independent verification will yield fewer false discoveries per unit cost than unfiltered generation, at some cost in recall.
- **H8:** Explicit scope and confidence in transmission will reduce downstream misuse beyond the studied conditions.
- **H9:** Programmes assessed by predeclared progress criteria will be retired or preserved more accurately than by authority or popularity.
- **H10:** Operational animal-innovation criteria will reduce false positive discovery attributions relative to anecdotal coding.
- **H11:** Offline incubation will improve discovery rates on problems requiring recombination, but not on problems requiring straightforward retrieval; this dissociation is testable.
- **H12:** Capture-risk monitoring will detect synthetic consensus and funding pressure earlier than post hoc review, with a measurable false-positive cost.

Each hypothesis requires a null model, predeclared outcomes, a confound register, exclusion rules and a replication plan. Negative and null results must be retained.

## 37. Completion criteria

AL-AR04-106 is not implemented merely because the system can generate questions, hypotheses or summaries. Completion requires:

1. inquiry-programme and question registration with scope and relevance;
2. a prior-knowledge and ignorance map with uncertainty and staleness;
3. a diverse competing-hypothesis set with derivation history;
4. explicit auxiliary assumptions and scope conditions;
5. risky, discriminating, pre-registered predictions;
6. bias-resistant study design with stopping rules;
7. preserved raw observations with provenance and missingness;
8. evidence assessment separated from post hoc interpretation;
9. ordered anomaly diagnosis before refutation;
10. progressive-versus-degenerating programme assessment with predeclared criteria;
11. replication with explicit independence dimensions;
12. synthesis that handles heterogeneity and publication bias;
13. graded theory status with scope, confidence and review date;
14. proportional and truthful discovery credit;
15. preserved and accessible negative results;
16. capture-risk detection and mitigation;
17. machine-assisted inquiry with independent verification and safety limits;
18. transmission with provenance, uncertainty and correction propagation;
19. ethics, safety, welfare and dual-use guards;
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

A shorter inquiry pipeline is not automatically a better one. An implementation that omits auxiliary exposure, anomaly diagnosis, independent replication or provenance is not a simplified version of this algorithm; it is a different, weaker procedure and must be labeled as such. Removing a competing hypothesis to make the result cleaner is exactly the failure this specification exists to prevent.

## 39. Relationship to the unified cognitive architecture

AL-AR04-106 connects:
- AL-AR04-040 adaptive exploration and active experiment design: the exploratory loop that feeds inquiry;
- AL-AR04-074 long-term memory: evidence, provenance and consolidation of findings;
- AL-AR04-082 self-model and calibration: confidence about one's own knowledge and ignorance;
- AL-AR04-083 controlled change: revision of theories and programmes;
- AL-AR04-085 explanation and contestation: reasons, challenge and dissent;
- AL-AR04-087 assurance case: evidence and residual risk in knowledge claims;
- AL-AR04-093 episodic segmentation and retrieval: episodes and context of discovery;
- AL-AR04-095 prediction error and model revision: surprise as the trigger of inquiry;
- AL-AR04-096 active experiment selection and information gain: the choice of the next test;
- AL-AR04-097 evidence integration and belief revision: combining heterogeneous evidence;
- AL-AR04-098 concept formation and consolidation: durable structures from inquiry;
- AL-AR04-099 analogical mapping: source of candidate hypotheses and their limits;
- AL-AR04-100 causal reasoning: mechanisms and counterfactuals;
- AL-AR04-101 planning and action: executing studies and interventions;
- AL-AR04-102 social cognition: joint inquiry, credit, trust and coordination;
- AL-AR04-103 communication: questions, reference, common ground and repair;
- AL-AR04-104 teaching: transmission of method, not only results.

The resulting architecture treats inquiry as a cognitive process spanning attention, curiosity, memory, concept formation, analogy, causal reasoning, social coordination, communication and action — not as text generation or benchmark optimization.

**Final principle:** inquiry is demonstrated only when a question is formulated before the method, competing answers are made comparable, predictions can fail, anomalies are diagnosed before theories are judged, replications are independent, negative results survive, and conclusions are transmitted with their evidence class, scope and uncertainty. Novelty, fluency, consensus and benchmark success are not substitutes. Similarity to human or animal inquiry is a research claim to be tested, never a shortcut to claiming consciousness or biological equivalence.
