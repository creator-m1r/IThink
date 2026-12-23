# AL-AR04-519 — Scientific Hypothesis Formation, Discrimination and Evidence-Driven Discovery Assurance

**Identifier:** AL-AR04-519  
**Version:** 1.0 · **Date:** 2026-12-23  
**Maturity:** L1 — research-informed architecture specification; implementation and empirical validation are not claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Dependency:** AL-AR04-518 (PR #284, Draft, unmerged).  
**Primary owners consumed:** AL-041/435 (epistemic state and model adequacy), AL-436 (understanding), AL-437 (abstraction/generalization), AL-477 (scientific and causal model validity), AL-512 (claim/evidence), AL-518 (transfer/counterfactual assurance), AL-113 (world/context), AL-144 (execution provenance), AL-209 (representation correspondence), AL-514 (contextual relevance), AL-517 (diagnosis and refinement).

## 1. Purpose

AL-519 specifies the controlled process by which IThink converts observations, anomalies, questions, existing knowledge and unresolved contradictions into explicit scientific hypotheses; derives discriminating consequences; chooses observations, analyses, simulations or experiments that can distinguish competing explanations; evaluates results against preregistered expectations; and revises, narrows, suspends or rejects hypotheses without erasing their history.

The central objective is not to maximize the number of generated hypotheses or to make the system appear certain. It is to improve the quality of inquiry: identify what is unknown, make alternative explanations explicit, derive consequences that differ between alternatives, acquire valid evidence, preserve uncertainty and update claims in proportion to the strength and limitations of evidence.

**Core rule:** a hypothesis is a candidate explanatory claim, not a fact, a model, a proof, an accepted theory or an instruction to act.

## 2. Governing distinctions

The system MUST distinguish:

1. **Observation:** a recorded measurement, event, report or data point with provenance and conditions.
2. **Pattern:** a candidate regularity in observations; it may be noise, selection effect, confounding or coincidence.
3. **Question:** an explicit uncertainty or information need.
4. **Anomaly:** a result that differs from a specified expectation, baseline or model prediction.
5. **Hypothesis:** a provisional claim that could explain or predict observations under stated conditions.
6. **Hypothesis family:** a set of related candidate explanations sharing some assumptions.
7. **Mechanism proposal:** a candidate account of entities, processes and relations that could produce an outcome.
8. **Prediction:** a consequence expected if a hypothesis and auxiliary assumptions hold.
9. **Discriminating prediction:** a consequence for which competing hypotheses make materially different expectations.
10. **Test:** an observation, analysis, simulation or intervention designed to evaluate a specified implication.
11. **Experiment:** a planned procedure that manipulates or controls conditions to obtain evidence; not every test is an experiment.
12. **Simulation:** a model computation; it tests consequences of model assumptions, not the truth of the model by itself.
13. **Falsification attempt:** a test designed to expose a hypothesis to a meaningful possibility of failure.
14. **Confirmation evidence:** evidence more expected under a hypothesis than under relevant alternatives, subject to assumptions and design.
15. **Disconfirmation evidence:** evidence that conflicts with a hypothesis's predicted consequences.
16. **Severe test:** a test that would probably have revealed a relevant error if the claim were false, given its design and assumptions.
17. **Exploratory analysis:** analysis used to discover patterns or formulate hypotheses.
18. **Confirmatory analysis:** analysis evaluating hypotheses and outcomes specified independently of the test data or before their outcome is inspected.
19. **Post hoc hypothesis:** a candidate explanation formulated after observing a result; legitimate as exploration, not retroactively preregistered.
20. **Auxiliary assumption:** an additional condition required to derive a prediction from a hypothesis.
21. **Background condition:** a contextual fact treated as fixed for a particular inference.
22. **Confounder:** a variable or process that can create or distort an observed association.
23. **Alternative explanation:** a competing hypothesis or process that could account for the same evidence.
24. **Null or baseline model:** a specified reference model against which a candidate is compared; not necessarily a claim that nothing happens.
25. **Discriminating experiment:** an experiment whose possible outcomes have different implications for competing hypotheses.
26. **Identifiability:** whether available observations and assumptions can distinguish candidate models or estimate the target quantity.
27. **Observational equivalence:** different hypotheses/models that produce indistinguishable predictions under currently available observations.
28. **Underdetermination:** evidence insufficient to uniquely select among multiple candidate explanations.
29. **Research design:** the planned sampling, measurement, control, intervention, analysis and decision rules.
30. **Measurement model:** account of how observed records relate to the target quantity, including error, calibration and operational definitions.
31. **Data provenance:** source, collection process, transformation history, access conditions and version of evidence.
32. **Selection bias:** systematic distortion introduced by inclusion, exclusion, availability or sampling.
33. **Measurement bias:** systematic distortion introduced by instruments, procedures, observers or operational definitions.
34. **Data leakage:** information from an evaluation outcome entering hypothesis formation, model selection or training in a way that invalidates the claimed test.
35. **Multiple testing:** evaluation of many hypotheses, outcomes, subgroups or analytic paths, increasing false-positive risk if not accounted for.
36. **Researcher degrees of freedom:** unreported or flexible analytic choices that affect conclusions.
37. **Preregistration:** time-stamped specification of questions, hypotheses, outcomes, exclusions, design and analysis decisions before confirmatory outcome inspection.
38. **Exploratory-confirmatory separation:** explicit labeling and separation of discovery and independent evaluation stages.
39. **Replication:** a new study/test that examines whether a prior finding or inference recurs under an appropriately specified design.
40. **Reproduction:** rerunning a computational analysis using the same data, code/methods and conditions to assess computational consistency.
41. **Robustness check:** an analysis of whether conclusions persist under justified alternative assumptions, measures, samples or methods.
42. **Sensitivity analysis:** evaluation of how conclusions depend on parameters, assumptions, data choices or model specifications.
43. **Negative result:** a result that fails to show a specified effect under a specified design; it is not automatically proof of no effect.
44. **Inconclusive result:** a result that does not adequately distinguish the relevant hypotheses.
45. **Failed test:** a test that could not validly answer the intended question due to design, measurement, execution or data-quality problems.
46. **Hypothesis revision:** a traceable change in scope, assumptions, mechanism or predictions in response to evidence.
47. **Ad hoc rescue:** an auxiliary explanation introduced only after a failed prediction without independent justification or new testable consequences.
48. **Research stopping rule:** a declared condition for ending, extending or escalating data collection or analysis.
49. **Evidence strength:** qualified support determined by design validity, measurement, likelihood under alternatives, uncertainty, independence and replication—not raw evidence count.
50. **Discovery dossier:** the traceable record connecting question, observations, alternatives, hypotheses, predictions, tests, results, revisions and current epistemic status.

## 3. Architectural ownership and non-duplication

| Existing owner | Authority | AL-519 relationship |
|---|---|---|
| AL-041 / AL-435 | Epistemic self-state, claim status, model adequacy and uncertainty | AL-519 submits qualified hypothesis/evidence updates; does not create another truth authority |
| AL-477 | Scientific/mechanistic model validity and causal explanation | Owns scientific model review; AL-519 orchestrates hypothesis comparison and requests model receipts |
| AL-512 | Claim/evidence qualification and provenance | Owns claim-to-evidence qualification; AL-519 provides structured hypotheses, predictions and test records |
| AL-437 | Abstraction, pattern structure and generalization | Supplies abstractions and candidate regularities; AL-519 tests scope and counterexamples without creating a second abstraction engine |
| AL-518 | Transfer, generalization and counterfactual assurance | Supplies transfer/boundary/counterfactual tests; AL-519 may request them as test families |
| AL-436 | Unified meaning and understanding | Supplies semantic interpretation and knowledge integration |
| AL-113 | Canonical world/context state | Supplies versioned context; hypotheses and simulated worlds remain separate from factual state |
| AL-144 | Actual execution and decision provenance | Records executed tests and actions; plans are not execution receipts |
| AL-209 | Representation correspondence and semantic preservation | Supplies validated mappings for data and model representations |
| AL-514 | Contextual property significance | Helps identify relevant conditions and context variables |
| AL-517 | Evidence-driven diagnosis and refinement | Supplies diagnosis of reasoning/understanding gaps; AL-519 does not duplicate its learner-refinement loop |
| AL-518/causal owners | Counterfactual semantics and causal validity | Own causal assumptions and counterfactual qualification; AL-519 cannot infer causality from correlation |
| Domain, laboratory, safety and ethics owners | Valid instruments, procedures, permissions and domain constraints | Approve physical/clinical/regulated research and interventions |
| Resource/attention owners | Compute, attention and task arbitration | AL-519 emits bounded requests; does not allocate resources autonomously |

If an owner receipt, domain model, safety authorization or valid measurement process is unavailable, the result MUST remain UNKNOWN, UNASSESSED, NOT_IDENTIFIABLE or BLOCKED as appropriate. AL-519 MUST NOT manufacture missing authority.

## 4. Scientific inquiry cycle

The inquiry cycle is iterative and may begin at different points; it is not a rigid universal sequence:

1. **Notice:** register observation, anomaly, contradiction, knowledge gap or question.
2. **Characterize:** pin data, measurement process, context, provenance and uncertainty.
3. **Frame:** state the research question and its scope.
4. **Generate alternatives:** produce materially distinct candidate explanations, including a baseline and non-causal alternatives where relevant.
5. **Formalize:** express each hypothesis with operational terms, scope, assumptions and conditions.
6. **Derive:** infer predictions and observable consequences from the hypothesis plus auxiliary assumptions.
7. **Discriminate:** identify outcomes that separate alternatives; detect observational equivalence.
8. **Design:** select the least risky valid observation, analysis, simulation or experiment with sufficient expected information.
9. **Precommit:** record confirmatory predictions, primary outcomes, exclusions, analysis and stopping rules before inspecting evaluation outcomes.
10. **Execute:** conduct only authorized tests and preserve actual execution receipts.
11. **Evaluate:** compare observations with predictions and assess alternative explanations, measurement and uncertainty.
12. **Revise:** retain, narrow, split, suspend or reject hypotheses with explicit reasons.
13. **Replicate/triangulate:** seek independent evidence where possible; use multiple methods when direct replication is impossible.
14. **Communicate:** produce a dossier that allows another competent investigator to reconstruct the inference.
15. **Reopen:** new evidence, model changes, contradictions or scope changes may reopen a prior conclusion.

## 5. Hypothesis representation contract

### 5.1 Hypothesis Record (HR)

`hypothesis_id, claim_text, formal_statement, phenomenon_ref, target_scope, domain_ref, operational_definitions[], entities[], relations[], mechanism_ref, assumptions[], boundary_conditions[], predicted_observables[], disconfirming_conditions[], alternative_hypothesis_refs[], origin_type, origin_evidence_refs[], authoring_process_ref, created_at, revision, epistemic_status`.

`origin_type` MUST distinguish observation-derived, theory-derived, analogy-derived, anomaly-derived, simulation-derived, literature-derived, human-proposed and AI-generated candidates. Origin type is provenance, not quality.

### 5.2 Prediction Record (PRD)

`prediction_id, hypothesis_ref, auxiliary_assumptions[], context_snapshot_ref, predicted_variable, predicted_direction_or_distribution, predicted_range, time_horizon, measurement_model_ref, uncertainty, competing_prediction_refs[], decision_threshold_ref, preregistration_ref, status`.

Predictions MUST be specific enough to determine what observations would count as compatible, incompatible or inconclusive. Qualitative predictions are allowed when quantitative estimates are unjustified, but their observable implications and limits must be explicit.

### 5.3 Alternative Set Record (ASR)

`alternative_set_id, research_question_ref, hypothesis_refs[], baseline_model_ref, shared_assumptions[], differing_assumptions[], predicted_outcome_matrix_ref, observational_equivalence_groups[], omitted_alternative_risks[], revision, status`.

The set MUST not contain merely cosmetic paraphrases as if they were independent explanations. It SHOULD include alternatives with different mechanisms and non-causal explanations when relevant (measurement artifact, selection, confounding, chance, data leakage, process drift).

### 5.4 Test Design Record (TDR)

`test_design_id, target_hypothesis_refs[], target_predictions[], discriminating_question, test_type, sample_or_system_definition, inclusion_exclusion_rules[], variables[], controls[], intervention_or_observation_protocol_ref, measurement_model_ref, power_or_information_justification, confounder_controls[], analysis_plan_ref, stopping_rule_ref, safety_ethics_receipts[], preregistration_ref, status`.

### 5.5 Evidence Evaluation Record (EER)

`evaluation_id, test_design_ref, execution_receipt_ref, data_revision, data_provenance_refs[], quality_checks[], observed_outcomes[], prediction_comparison[], likelihood_or_fit_assessment_ref, alternative_explanation_assessment[], uncertainty, multiplicity_adjustment_ref, deviations[], limitations[], evaluator_ref, status`.

### 5.6 Hypothesis Revision Record (HRR)

`revision_id, hypothesis_ref, previous_revision, new_revision, change_type, evidence_refs[], rationale, changed_assumptions[], changed_scope[], changed_predictions[], ad_hoc_risk_review, owner_receipts[], supersession_links[], status`.

### 5.7 Discovery Dossier (DD)

`dossier_id, question_ref, observation_refs[], anomaly_refs[], context_snapshot_refs[], alternative_set_ref, hypothesis_revisions[], prediction_refs[], test_design_refs[], preregistration_refs[], execution_receipts[], evidence_evaluations[], replication_refs[], robustness_refs[], unresolved_alternatives[], conclusion, confidence_qualification, limitations[], reviewer_refs[], revision`.

## 6. Hypothesis generation

Candidate generation may use:
- induction from repeated observations;
- abduction to explain an observation or anomaly;
- deduction from existing theories and models;
- analogy and structural transfer from AL-518;
- recombination of validated mechanisms;
- contradiction between model prediction and observation;
- boundary-condition failure;
- residual analysis;
- literature and prior experiment retrieval;
- simulation-generated candidate patterns;
- human-proposed questions or mechanisms.

Every candidate MUST identify its generative route and source evidence. A language model's fluency, novelty or internal confidence is not evidence. Hypotheses generated from the same observation must not be presented as independent corroboration of that observation.

The generation process SHOULD diversify mechanisms, not just wording. It SHOULD include at least one serious alternative when the problem permits, and explicitly state when only one candidate is currently known. It MUST NOT invent a false alternative merely to satisfy a count.

## 7. Deriving discriminating predictions

For each candidate:
1. Pin the hypothesis revision and scope.
2. List auxiliary assumptions and background conditions.
3. Identify observable variables and their measurement models.
4. Derive expected outcomes, ranges or qualitative signatures.
5. Identify observations that would conflict with the candidate.
6. Compare predictions across competing hypotheses.
7. Identify whether the predictions differ in direction, magnitude, distribution, timing, spatial pattern, response to intervention or boundary behavior.
8. Determine whether the difference is measurable with available instruments/data.
9. Identify outcomes that remain observationally equivalent.
10. Record the inference chain and uncertainty.

A prediction is not discriminating merely because it is detailed. It must create a meaningful contrast among alternatives under a valid measurement design.

## 8. Test selection and information value

Test selection SHOULD prioritize:
- validity and safety;
- ability to distinguish important alternatives;
- measurement quality and uncertainty;
- expected information gain relative to cost and risk;
- independence from hypothesis-generation data;
- feasibility and reproducibility;
- sensitivity to auxiliary assumptions;
- ability to expose the hypothesis to meaningful failure.

Expected information gain is a decision aid, not an epistemic guarantee. A high-information test may be unsafe, invalid, biased or outside authorization. A low-cost test may be useful for screening but insufficient for confirmation.

AL-519 MUST distinguish:
- observing existing data;
- collecting new observational data;
- reanalyzing existing data;
- computational reproduction;
- simulation;
- controlled experiment;
- natural experiment;
- field test;
- replication;
- robustness/sensitivity analysis.

No physical or human-subject intervention may be initiated without applicable domain, safety, ethics and human authorization.

## 9. Exploratory and confirmatory separation

Exploratory analysis may generate candidate hypotheses, discover subgroups, propose variables and reveal anomalies. Those results MUST be labeled exploratory.

A confirmatory test MUST specify, before outcome inspection:
- primary hypothesis and revision;
- primary outcome and operational definition;
- target population/system and sample selection;
- inclusion/exclusion rules;
- analysis method and key assumptions;
- multiplicity handling where applicable;
- stopping rule;
- planned treatment of missing data and deviations;
- criteria for compatible, incompatible and inconclusive results.

If a hypothesis or analysis was generated after seeing the test outcomes, it MUST be marked post hoc and evaluated on independent data or a new test before being represented as confirmatory. Reusing the same data for generation and confirmation without correction MUST be flagged as leakage/circularity risk.

## 10. Evidence interpretation

Evidence evaluation MUST consider:
- whether the test was capable of distinguishing the hypotheses;
- whether the measurement process was valid and calibrated;
- whether sampling and selection could bias the result;
- whether confounding or uncontrolled variables remain;
- whether data exclusions and missingness were justified;
- whether multiple comparisons or analytic flexibility inflate false-positive risk;
- whether the result is robust to justified alternative analyses;
- whether the evidence is independent of prior evidence;
- whether a result is replicated or only reproduced computationally;
- whether the result is consistent with the model's declared domain;
- whether uncertainty is material to the conclusion.

Evidence count is not evidence strength. Several dependent measurements from one source do not equal independent replications. A single high-quality severe test can be highly informative, but its implications remain bounded by its design and assumptions.

## 10. Procedures

**AL519.01 — Register research question.** Create a scoped question with purpose, domain, risk and decision relevance.

**AL519.02 — Pin observation and anomaly.** Capture raw observation, source, timestamp, instrument and baseline revision.

**AL519.03 — Characterize measurement process.** Record operational definition, calibration, precision, missingness and known biases.

**AL519.04 — Pin factual context.** Capture AL-113 context snapshot and distinguish facts, reports, interpretations and simulations.

**AL519.05 — Frame research scope.** Define population/system, variables, time horizon, target phenomenon and exclusions.

**AL519.06 — Retrieve existing knowledge.** Collect relevant models, prior evidence, accepted claims, unresolved contradictions and provenance.

**AL519.07 — Register anomaly or knowledge gap.** Compare observation with explicit expectation; avoid calling mere novelty an anomaly without baseline.

**AL519.08 — Generate hypothesis candidates.** Use declared induction, abduction, deduction, analogy, theory or anomaly routes.

**AL519.09 — Generate alternative explanations.** Construct materially distinct mechanisms and non-causal alternatives where appropriate.

**AL519.10 — Construct baseline model.** Define reference expectation or null/baseline model without assuming absence of effect.

**AL519.11 — Formalize candidate claims.** Specify terms, entities, relations, scope, quantifier, assumptions and status.

**AL519.12 — Audit candidate diversity.** Detect paraphrases, shared hidden assumptions and omitted alternatives.

**AL519.13 — Derive candidate predictions.** Deduce observable consequences from hypothesis plus auxiliary assumptions.

**AL519.14 — Build prediction comparison matrix.** Compare direction, magnitude, distribution, timing and boundary predictions.

**AL519.15 — Detect observational equivalence.** Identify hypotheses that current observations or instruments cannot distinguish.

**AL519.16 — Define disconfirming conditions.** State outcomes that conflict with each candidate and conditions under which test is valid.

**AL519.17 — Assess testability and identifiability.** Check whether observable differences can be measured and inferred under available assumptions.

**AL519.18 — Select test family.** Choose observation, reanalysis, reproduction, simulation, experiment, field test or replication.

**AL519.19 — Design discriminating test.** Select design and variables that create material contrast among alternatives.

**AL519.20 — Audit confounders and bias.** Review sampling, selection, measurement, confounding, missing data and leakage risks.

**AL519.21 — Define analysis and stopping plan.** Predefine outcomes, exclusions, analysis, multiplicity treatment and stopping rule.

**AL519.22 — Preregister confirmatory plan.** Timestamp hypotheses and decisions before confirmatory outcome inspection.

**AL519.23 — Authorize research activity.** Obtain domain, safety, ethics, consent and human approvals before any regulated or physical intervention.

**AL519.24 — Execute authorized test.** Record actual execution through AL-144; plans and simulations are not execution receipts.

**AL519.25 — Validate resulting data.** Check lineage, integrity, calibration, deviations, completeness and measurement validity.

**AL519.26 — Evaluate evidence against predictions.** Compare observed outcomes with each prediction and its uncertainty.

**AL519.27 — Evaluate alternative explanations.** Assess whether confounding, artifact, chance or alternative mechanism accounts for the result.

**AL519.28 — Assess evidence strength.** Consider severity, design validity, dependence, uncertainty, robustness and independent support.

**AL519.29 — Classify test outcome.** Assign compatible, contradicted, inconclusive, invalid, underdetermined or stale as justified.

**AL519.30 — Revise hypothesis with provenance.** Retain, narrow, split, revise, suspend or reject through a new immutable revision.

**AL519.31 — Audit ad hoc rescue.** Require independent justification and new testable predictions for changed auxiliary assumptions.

**AL519.32 — Plan replication and triangulation.** Seek independent data, methods or evidence channels where appropriate and feasible.

**AL519.33 — Request scientific owner review.** Submit mechanism/model claims to AL-477 and evidence qualification to AL-512.

**AL519.34 — Update epistemic claim state.** Submit qualified evidence and status proposal to AL-041/435/512; no self-issued truth promotion.

**AL519.35 — Publish discovery dossier.** Provide reconstructible question-to-conclusion trace, uncertainty, alternatives and limitations.

**AL519.36 — Reopen stale or contradicted conclusions.** Reassess when new evidence, context, model, method or assumptions invalidate prior scope.

## 11. Hypothesis outcomes and revision policy

Permitted outcomes:
- **SUPPORTED_WITHIN_SCOPE:** evidence supports the specified claim under stated conditions; no universal truth claim implied.
- **CORROBORATED_BY_INDEPENDENT_EVIDENCE:** independent evidence supports the claim; independence and scope are documented.
- **CONTRADICTED_WITHIN_SCOPE:** valid evidence conflicts with a specified prediction or claim.
- **NARROWED:** the claim is retained only under a more restricted domain or conditions.
- **SPLIT:** a single hypothesis is separated into distinct sub-hypotheses.
- **REVISED:** assumptions, mechanism or predictions changed with a traceable rationale.
- **SUSPENDED:** currently unresolved or evidence is inadequate.
- **UNDERDETERMINED:** multiple alternatives remain observationally equivalent.
- **NOT_TESTABLE_WITH_CURRENT_METHODS:** no valid available test can currently evaluate the claim.
- **REJECTED:** specified claim is not retained after documented evaluation; historical record remains.
- **INCONCLUSIVE:** test result does not discriminate sufficiently.
- **TEST_INVALID:** design, execution, data or measurement invalidates the intended inference.
- **STALE:** relevant context, data, model or assumptions have changed.

A failed prediction MUST trigger evaluation of the hypothesis, auxiliary assumptions, measurement model and execution. It MUST NOT automatically be dismissed as instrument error or rescued with an unconstrained ad hoc assumption. A revised hypothesis is a new revision and requires new predictions and, where possible, independent tests.

## 12. Worked engineering example: unexpected spindle heating

Observation: a spindle temperature rises more than predicted at a particular operating point.

Candidate explanations may include:
- H1: bearing friction rises due to a change in lubrication regime;
- H2: preload or alignment differs from the assumed state;
- H3: cooling flow or heat-transfer boundary differs from the model;
- H4: sensor calibration, placement or signal processing creates an apparent rise;
- H5: the operating cycle produces transient heating not represented in the steady-state model.

The alternatives are not interchangeable. Each implies different measurable signatures. A useful test design might compare temperature at multiple locations, vibration, power draw, lubricant condition, cooling flow and time response, while checking sensor calibration and operating conditions. The design must be reviewed for safety and domain validity.

A simulation can show what H1 predicts under a selected friction model, but cannot prove H1. A measured temperature difference alone may not distinguish H1 from H2 or H3. A discriminating design seeks observations where their predictions differ. If all candidate models predict the same available measurements, the question is underdetermined and the next step is to identify a new measurement or intervention—not choose the most narratively attractive explanation.

If the data used to discover H1 are also used to fit and claim confirmation of H1, the dossier labels the analysis exploratory. Confirmation requires independent data or a pre-specified test. A failed prediction remains recorded and can narrow or reject the hypothesis.

## 13. Research governance and safety

- Hypotheses never update canonical factual world state by themselves.
- Observations, interpretations, model outputs and human reports remain separate record types.
- Every claim update is versioned; no silent overwrite.
- Preserve rejected hypotheses, contradictory evidence and negative results.
- High-risk domains require domain expert, safety, ethics and human approval.
- Simulations cannot authorize physical action.
- Do not use a model-generated confidence score as a substitute for calibrated uncertainty or evidence.
- Do not present exploratory findings as confirmatory.
- Do not present computational reproduction as independent empirical replication.
- Do not claim causal effects from observational associations without appropriate assumptions and identification.
- Do not optimize tests solely for information gain while ignoring risk, consent, cost or feasibility.
- External data acquisition and experiments must follow licensing, privacy, consent and access rules.
- All results must be reconstructible from versioned data, methods, model and execution receipts to the extent permitted by the domain.

## 14. Acceptance criteria

A hypothesis candidate is admissible only if its claim, scope, origin, assumptions, observable implications and status are explicit.

A competing-hypothesis set is admissible only if alternatives are materially distinct, shared and differing assumptions are visible, and known observational equivalences are recorded.

A discriminating test is admissible only if it identifies the alternatives it distinguishes, the predicted outcome contrast, measurement model, confounder risks, validity conditions and authorization.

A confirmatory result is admissible only if the confirmatory plan was recorded before outcome inspection, deviations are disclosed, analysis and multiplicity decisions are accounted for, and evidence provenance is preserved.

A hypothesis status update is admissible only if it links the exact hypothesis revision, test, data, analysis, limitations and owner receipts. The status MUST be no stronger than the evidence supports.

A discovery dossier is complete only if another competent investigator can reconstruct why the question was asked, how alternatives were formed, what each predicted, how the test was designed and executed, what the evidence supports, what remains unresolved and why the current status was selected.

## 15. Explicit non-goals

AL-519 does not create a second truth engine, autonomous causal discovery authority, universal scientific method, automatic proof generator, self-validating LLM, unrestricted physical experiment planner, replacement for domain expertise, autonomous clinical/industrial approval, universal numerical evidence score or automatic conversion of hypotheses into world facts. It does not own the canonical model registry, evidence qualification, abstraction hierarchy, causal model validity or external-action authorization.

## 16. Maturity and verification boundary

This is an L1 documentary architecture specification. The 100 invariants and 72 scenarios are proposed assurance obligations, not evidence of runtime correctness. No experiment, laboratory work, human-subject study, physical validation, causal discovery run, SQL execution, runtime integration, CI or GitHub Actions validation is claimed or introduced.


## AL-520 interface — hypothesis and test lifecycle

AL-519 owns hypothesis generation, competing explanations, predictions, test design and revision. AL-520 consumes AL-519 hypothesis/test records and evaluates the accumulated body of eligible evidence across studies and reports. When synthesis reveals unresolved contradictions, dependence uncertainty or scope gaps, AL-520 returns explicit research questions and candidate discrimination needs to AL-519; it does not duplicate hypothesis generation.


## AL-522 interface — causal hypotheses and discriminating tests

AL-519 retains hypothesis generation, discrimination and test orchestration. AL-522 supplies competing causal structures, mechanism signatures, observable implications and unresolved identification questions. AL-519 owns hypothesis/test lifecycle; AL-522 owns causal representation and query contracts.


## AL-523 interface — forecast-derived hypotheses

AL-523 provides residual patterns, change-point candidates, regime shifts and alternative dynamic-model implications to AL-519. AL-519 retains hypothesis lifecycle and discriminating-test orchestration. A residual or detected temporal change is not by itself a causal explanation.


## AL-524 interface — boundary between information seeking and scientific testing

AL-524 owns general information-gap detection, attention allocation and permitted acquisition-option comparison. AL-519 retains scientific hypothesis lifecycle, discriminating test design, experimental protocol and test orchestration. When a candidate acquisition is an experiment or consequential measurement, AL-524 routes it to AL-519 and domain owners; it cannot bypass their authorization.


## AL-525 interface — learned regularities are not established hypotheses

AL-525 may propose patterns, candidate rules and unresolved questions from linked episodes. AL-519 retains scientific hypothesis formation, discriminating tests and experimental orchestration. Consolidation does not establish a hypothesis or authorize an experiment; counterexamples and scope limits must travel with every candidate pattern.


## AL-526 interface — scientific goals and experiment requests

AL-526 may create epistemic goals and propose experiment-related subgoals. AL-519 retains hypothesis lifecycle, discriminating-test design and scientific experiment orchestration. A plan can request an experiment but cannot authorize or execute it. Test results return with provenance and uncertainty before a plan assumption is updated.


## AL-526 interface — scientific goals and experiment requests

AL-526 may create epistemic goals and propose experiment-related subgoals. AL-519 retains hypothesis lifecycle, discriminating-test design and scientific experiment orchestration. A plan can request an experiment but cannot authorize or execute it. Test results return with provenance and uncertainty before a plan assumption is updated.


## AL-528 interface — discriminating tests for error hypotheses

When competing error explanations make different predictions, AL-528 requests discriminating tests through AL-519. AL-519 retains scientific hypothesis lifecycle and test semantics; AL-528 consumes results and manages the experience-to-lesson proposal. Error diagnosis does not bypass hypothesis quality, preregistration or test validity requirements defined by AL-519.


## AL-529 interface — scientific skill acquisition tests

AL-529 may propose skill-learning hypotheses and assessment questions; AL-519 retains scientific hypothesis lifecycle and discriminating-test governance. Practice outcomes are not treated as controlled evidence unless sampling, task conditions, comparison and evaluation criteria support that interpretation.


## AL-530 interface — hypotheses about composition and meaning

AL-530 may formulate hypotheses about semantic rules, representation mappings and generalization failures. AL-519 retains scientific hypothesis lifecycle and discriminating experiment governance. Candidate composition rules remain hypotheses until tests distinguish them from alternatives.
