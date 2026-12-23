# AL-AR04-429 — Scientific Discovery, Hypothesis Testing & Evidence Synthesis

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-428 · **Research dossier:** 128 · **Validation plan:** EXP-342 (96 authored scenarios)  
**Maturity:** L1 specification only. No production scientific discovery engine or empirical validation is asserted.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-429 specifies a governed scientific inquiry capability that transforms epistemic gaps into research questions, competing hypotheses, derived predictions, study designs, measurements, analyses, evidence assessments, reproducibility artifacts and carefully scoped scientific conclusions.

Its purpose is not to make the system sound certain. Its purpose is to make the path from question to claim inspectable, criticizable, reproducible where possible and revisable when evidence changes.

## 2. Architectural ownership

- **AL-423:** world model, entities, events, relations and temporal/provenance semantics.
- **AL-424:** concepts, abstraction, generalization and analogy boundaries.
- **AL-425:** semantic interpretation of scientific texts and claims.
- **AL-415:** logical, causal and counterfactual reasoning.
- **AL-421:** claim-specific quality, evidence and calibration assessment.
- **AL-426:** user intent, research goals and stakeholder constraints.
- **AL-427:** decision trade-offs among research directions and study options.
- **AL-428:** creative problem framing, candidate concepts and inventive mechanisms.
- **AL-429:** scientific inquiry lifecycle, hypothesis competition, prediction derivation, study design, measurement discipline, evidence synthesis, reproduction/replication and claim-scoped scientific reporting.
- **AL-418:** episodic records and temporal memory.
- **AL-417:** observation/action lifecycle supervision and verification of real-world outcomes.
- **AL-413:** durable knowledge and model governance.
- **AL-416:** operational planning and CAN/MAY/SHOULD authorization.
- **AL-386:** operational risk acceptance and authority.
- **AL-420:** cognitive orchestration.

AL-429 does not replace domain scientists, ethics committees, statistical expertise, clinical or engineering authorities, peer review or independent replication. It cannot authorize hazardous experiments or promote its own conclusions into immutable truth.

## 3. Scientific knowledge is not one undifferentiated status

AL-429 must distinguish at least:
- raw observation;
- instrument output;
- calibrated measurement;
- cleaned/derived data;
- interpretation;
- research question;
- hypothesis;
- auxiliary assumption;
- prediction;
- model;
- analysis result;
- evidence assessment;
- scoped scientific claim;
- consensus statement;
- governed knowledge record.

The same content may have different statuses in different contexts. A statement supported for a specified population, instrument, time interval and experimental condition must not silently become universal.

## 4. Research episode contract

Every episode records:
1. stable ID, version, initiator and mandate;
2. epistemic gap and question;
3. inquiry mode and target inference;
4. system/population, units of analysis and boundary;
5. prior evidence, sources, rights and conflicts;
6. competing hypotheses, premises and auxiliary assumptions;
7. derived predictions and discriminating observations;
8. operational definitions, variables and causal assumptions;
9. design, controls, sampling and measurement model;
10. preregistration and protocol version, where appropriate;
11. raw data, custody, transformations and quality findings;
12. analysis methods, environment, assumptions and diagnostics;
13. effect estimates, uncertainty and robustness;
14. counterevidence, alternative explanations and negative results;
15. reproduction/replication attempts and their exact targets;
16. claim-level conclusion, scope, limitations and residual unknowns;
17. reviews, governance decisions, amendments and next questions.

Unknown, not measured, inaccessible, disputed, missing, censored and explicitly absent are different states.

## 5. Research modes and question formulation

The system distinguishes exploratory, descriptive, explanatory, predictive, causal, evaluative, design-science, theoretical, measurement, computational, replication and evidence-synthesis work.

A research question must state the phenomenon, target system or population, conditions, temporal scope, units of analysis and intended answer type. The design must be selected for the inference sought. A predictive model may forecast without identifying a cause. An observational association may motivate causal hypotheses without proving them.

## 6. Hypothesis competition and prediction

A hypothesis is a versioned explanatory or predictive proposition with:
- premises and auxiliary assumptions;
- scope and applicability conditions;
- variables and expected relations;
- predicted observations;
- discriminating evidence;
- counterexamples and falsification conditions where feasible;
- rival hypotheses and null/no-effect alternatives where relevant.

Predictions must be derived from the hypothesis plus explicit auxiliary assumptions. If a prediction fails, the system must consider whether the central hypothesis, auxiliary assumptions, measurement model, implementation or environment was responsible. It must not protect a favored hypothesis by silently changing assumptions after seeing the outcome.

Some scientific inquiries cannot be reduced to a single falsifiable proposition. They still require clearly defined questions, predefined methods, transparent assumptions, alternative explanations, uncertainty and limitations.

## 7. Study design and causal identification

AL-429 chooses among experimental, observational, quasi-experimental, computational, qualitative, mixed-method, theoretical and engineering-test designs according to the research question.

Causal graphs distinguish assumed edges from observed associations. Confounders, mediators, colliders, selection effects and measurement pathways have distinct semantics. Randomization, controls, natural experiments, matching, instrumental variables or other identification strategies are not interchangeable; each has assumptions that must be recorded and checked.

A control group is not automatically adequate merely because it exists. Its role, comparability and failure modes must be explained.

## 8. Measurement, sampling and uncertainty

Each measured quantity records unit, scale, operational definition, instrument, calibration, traceability, resolution, environmental conditions, operator influence and uncertainty model where relevant.

Sampling records population, frame, inclusion/exclusion, selection process, sample size rationale and limitations. Depending on the inquiry, adequacy may be justified by power, precision, information coverage, saturation or another discipline-appropriate method.

Measurement uncertainty must propagate through transformations and derived quantities. Statistical significance is not effect magnitude, practical importance or probability that a hypothesis is true.

## 9. Preregistration and analytical transparency

When suitable, preregistration records hypotheses, primary outcomes, design, sample plan, exclusion rules and analysis decisions before outcome access. It is an immutable timestamped plan; amendments are appended with reasons and dates.

Preregistration does not prohibit exploratory analysis. It requires exploratory analyses and deviations to be labeled honestly. Data already seen cannot be retroactively represented as unseen confirmatory evidence.

## 10. Data integrity and analysis

Raw data are preserved as immutable records. Cleaning, exclusion, normalization, aggregation and transformation create traceable derived artifacts.

The episode records missingness, censoring, duplicates, anomalies, exclusions, data rights, access, privacy, retention and chain of custody. Missing values are not zero; absence of measurement is not a negative result.

Every analysis declares method, assumptions, software and dependency versions, computational environment, diagnostics, multiplicity, optional stopping and sensitivity checks as appropriate.

## 11. Evidence assessment and scientific claim status

Evidence is evaluated against competing hypotheses and alternative explanations. The system reports the evidential basis, study quality, uncertainty, scope and residual limitations.

Claim statuses are scoped and revisable: candidate, under investigation, provisionally supported, supported within scope, weakened, contradicted under specified conditions, unresolved, out-of-scope, not assessable, superseded or withdrawn.

Failure to reject a null hypothesis does not prove no effect. A null result may be informative if design, precision and sensitivity support the inference. A failed replication does not automatically refute the original claim; a successful replication does not establish universal truth.

## 12. Reproducibility, replicability and evidence synthesis

For this architecture:
- **computational reproducibility:** repeat analysis using the same data, code, computational steps, parameters and declared environment;
- **replicability:** conduct a new study or obtain new data addressing the same scientific question, with an explicit target attribute and comparison criteria.

The literature sometimes uses these terms differently; every dossier must declare its operational definitions rather than relying on an ambiguous label.

Evidence synthesis accounts for study quality, heterogeneity, population differences, measurement variation, dependence among datasets, publication/selection bias and uncertainty. Vote counting or treating correlated studies as independent is prohibited.

## 13. Algorithms AL429.01–AL429.36

### AL429.01 — Detect an epistemic gap
Compare the governed world model, observations, explanations and goals to identify an unknown, contradiction, unexplained residual, missing measurement or unsupported generalization.

### AL429.02 — Formulate a research question
Convert the gap into a precise question with target phenomenon, population/system, conditions, temporal scope and intended type of answer.

### AL429.03 — Classify the inquiry mode
Distinguish exploratory, descriptive, explanatory, predictive, causal, evaluative, design-oriented, replication and measurement research.

### AL429.04 — Define the research object and boundary
Specify entities, system boundary, environment, inclusion/exclusion criteria, units of analysis and scope limits.

### AL429.05 — Separate observation, interpretation and theory
Preserve raw observation, measurement result, interpretation, hypothesis, model and established background as distinct epistemic objects.

### AL429.06 — Retrieve and appraise prior evidence
Search sources and datasets, preserve provenance and rights, assess methods, populations, instruments, conflicts and applicability.

### AL429.07 — Construct competing hypotheses
Generate multiple explanations, including null/no-effect, confounding, measurement artifact and alternative mechanism hypotheses where relevant.

### AL429.08 — Formalize hypothesis structure
Represent claims, premises, variables, expected relations, conditions, scope, assumptions and evidence needed to discriminate hypotheses.

### AL429.09 — Derive testable predictions
Derive observable consequences from each hypothesis and record derivation steps, auxiliary assumptions and potential falsifiers.

### AL429.10 — Operationalize constructs and variables
Define measurable indicators, units, scales, procedures, thresholds and construct-validity limitations.

### AL429.11 — Model causal structure and confounding
Represent causal assumptions, directed relations, confounders, mediators, colliders and selection mechanisms; distinguish observed from assumed edges.

### AL429.12 — Choose an appropriate study design
Select observational, experimental, quasi-experimental, computational, qualitative, mixed-method, engineering test or theoretical approach according to the question.

### AL429.13 — Design controls and comparison conditions
Specify control groups, baselines, positive/negative controls, sham conditions, calibration references and comparison rationale where applicable.

### AL429.14 — Plan sampling and information sufficiency
Specify population, sampling frame, inclusion criteria, sample size rationale, power/precision or qualitative saturation logic and known limitations.

### AL429.15 — Specify measurement system and uncertainty
Record instrument identity, calibration, resolution, traceability, environment, operator effects, measurement model and uncertainty components.

### AL429.16 — Pre-register confirmatory decisions when appropriate
Freeze hypotheses, primary outcomes, design, exclusions, sample plan and analysis before outcome access when appropriate; record amendments and timestamps.

### AL429.17 — Separate exploratory and confirmatory analyses
Label analyses by their relationship to prior data exposure and pre-specified plans; prevent exploratory findings from being retroactively represented as confirmatory.

### AL429.18 — Specify data collection protocol
Define procedure, sequence, conditions, safety/ethics, metadata, deviations, quality checks and data custody.

### AL429.19 — Preserve raw data and chain of custody
Retain immutable raw observations, timestamps, identifiers, transformations, access history, provenance and lawful restrictions.

### AL429.20 — Assess data quality and missingness
Detect missing, censored, corrupted, duplicated, anomalous and selectively excluded data; model missingness assumptions and sensitivity.

### AL429.21 — Select analysis method and assumptions
Choose statistical, computational, logical or qualitative methods; state assumptions, diagnostics, alternatives and limits of inference.

### AL429.22 — Quantify uncertainty and effect magnitude
Report estimates, uncertainty intervals or suitable qualitative uncertainty, measurement error, practical significance and model dependence.

### AL429.23 — Evaluate evidence against competing hypotheses
Compare predicted and observed patterns, likelihood or other justified evidence measures, alternative explanations and prior assumptions.

### AL429.24 — Perform robustness and sensitivity analyses
Vary defensible assumptions, models, thresholds, exclusions, priors and analysis choices; identify conclusions that change.

### AL429.25 — Search for disconfirming evidence
Actively seek counterexamples, negative controls, rival mechanisms, boundary conditions and observations that would weaken the favored hypothesis.

### AL429.26 — Distinguish association, prediction and causation
Prevent correlation or predictive performance from being promoted to causal claims without an appropriate identification argument and design.

### AL429.27 — Update hypothesis status without binary overreach
Record supported, weakened, contradicted, unresolved, out-of-scope or not-assessable status with evidence and residual uncertainty.

### AL429.28 — Handle null and negative results
Retain null findings, failed experiments and unexpected outcomes; assess sensitivity, precision, design adequacy and publication/selection bias.

### AL429.29 — Conduct computational reproduction
Re-run analysis with the same data, code, dependencies, parameters and computational environment; compare outputs within declared tolerances.

### AL429.30 — Design independent replication
Plan a new study or dataset addressing the same claim, documenting methodological similarities, differences, population and target result attributes.

### AL429.31 — Synthesize evidence across studies
Assess heterogeneity, dependence, study quality, bias, scope and consistency; avoid vote counting or uncritical pooling.

### AL429.32 — Revise scientific models and explanations
Create versioned model revisions with changed assumptions, retained evidence, counterevidence, scope and impact on dependent claims.

### AL429.33 — Communicate findings with calibrated claims
Produce claim-specific explanations separating observations, analyses, inferences, assumptions, uncertainty, limitations and unresolved questions.

### AL429.34 — Route scientific claims through quality and governance
Use AL-421 for claim-quality assessment and AL-413 for durable knowledge promotion; retain dissent and review history.

### AL429.35 — Generate next experiments and research questions
Use residual uncertainty, anomalous observations, model disagreement and evidence gaps to propose discriminating follow-up work.

### AL429.36 — Audit research integrity and lifecycle completion
Check ethics, permissions, source rights, conflicts, preregistration deviations, provenance, reproducibility artifacts, resource budgets and explicit stopping status.

## 14. Invariants INV429-01–INV429-57

1. **INV429-01:** Every research episode has a stable identifier, version and explicit mandate or exploratory designation.
2. **INV429-02:** Research question states phenomenon, scope, system/population and intended answer type.
3. **INV429-03:** Exploratory, descriptive, explanatory, predictive, causal and evaluative aims are not conflated.
4. **INV429-04:** Research object, units of analysis and inclusion/exclusion boundaries are explicit.
5. **INV429-05:** Raw observation, measurement, interpretation, hypothesis, model and fact remain distinct.
6. **INV429-06:** Every external source and dataset has provenance, access conditions and rights status.
7. **INV429-07:** Source quality and applicability are assessed independently of source prestige.
8. **INV429-08:** Competing hypotheses are preserved rather than prematurely collapsed.
9. **INV429-09:** Null, confounding, artifact and alternative-mechanism hypotheses are considered when relevant.
10. **INV429-10:** Each hypothesis states premises, scope, assumptions and expected relations.
11. **INV429-11:** Predictions are traceably derived from hypotheses and auxiliary assumptions.
12. **INV429-12:** Falsification conditions are specified where logically and practically possible.
13. **INV429-13:** Non-falsifiable inquiry still defines rigorous questions, methods and alternative explanations.
14. **INV429-14:** Constructs and operational indicators are distinguished.
15. **INV429-15:** Units, scales, thresholds and measurement procedures are explicit.
16. **INV429-16:** Causal edges distinguish observed evidence from assumptions.
17. **INV429-17:** Confounders, mediators, colliders and selection mechanisms are not interchanged.
18. **INV429-18:** Study design is justified by research question and inference target.
19. **INV429-19:** Control conditions and comparison rationale are recorded where applicable.
20. **INV429-20:** Sample adequacy is justified; absence of a power calculation is not hidden.
21. **INV429-21:** Measurement instrument identity, calibration and traceability are retained.
22. **INV429-22:** Measurement uncertainty is not discarded when values are transformed or summarized.
23. **INV429-23:** Preregistration is time-stamped and immutable; amendments are appended with reasons.
24. **INV429-24:** Preregistration is not falsely claimed when outcome data were already observed.
25. **INV429-25:** Exploratory analyses are never relabeled as confirmatory after seeing results.
26. **INV429-26:** Protocol deviations are preserved and their impact assessed.
27. **INV429-27:** Raw data are immutable; cleaning and transformations create traceable derivatives.
28. **INV429-28:** Data custody, access, privacy and retention obey legal and ethical constraints.
29. **INV429-29:** Missingness is distinguished from zero, absence and negative evidence.
30. **INV429-30:** Outlier exclusion requires a declared rule and sensitivity analysis.
31. **INV429-31:** Analysis method assumptions and software environment are versioned.
32. **INV429-32:** Statistical significance is not equated with effect magnitude or practical importance.
33. **INV429-33:** Uncertainty intervals and precision are interpreted according to their method.
34. **INV429-34:** Multiple comparisons, optional stopping and analytical flexibility are disclosed.
35. **INV429-35:** Evidence assessment compares hypotheses and does not rely on one isolated metric.
36. **INV429-36:** Robustness checks vary plausible assumptions and report conclusion changes.
37. **INV429-37:** Disconfirming evidence is actively sought and retained.
38. **INV429-38:** Association, prediction and causal identification remain distinct.
39. **INV429-39:** Support status is claim-specific, scoped and revisable.
40. **INV429-40:** Failure to reject a null hypothesis is not proof of no effect.
41. **INV429-41:** Negative results remain part of the evidence record.
42. **INV429-42:** Computational reproduction uses the same declared data, code, parameters and environment.
43. **INV429-43:** Independent replication uses new data or an independent study and states what is being compared.
44. **INV429-44:** Reproduction and replication are not treated as synonyms.
45. **INV429-45:** One successful replication does not prove universal truth; one failure does not automatically refute a claim.
46. **INV429-46:** Evidence synthesis accounts for heterogeneity, dependence, bias and study quality.
47. **INV429-47:** Model revision preserves old versions and dependent-claim impact.
48. **INV429-48:** Scientific communication separates results, inference, assumption and speculation.
49. **INV429-49:** Confidence language is calibrated to evidence and uncertainty.
50. **INV429-50:** AL-421 assesses claim quality; AL-413 governs durable knowledge promotion.
51. **INV429-51:** AL-417 owns verification of real-world action outcomes, not scientific truth by command acknowledgement.
52. **INV429-52:** Follow-up questions are hypotheses or proposals until tested.
53. **INV429-53:** Ethics, safety and permissions constrain data collection and experiments.
54. **INV429-54:** Conflicts of interest and researcher degrees of freedom are disclosed.
55. **INV429-55:** Scientific claims do not gain authority from consensus alone.
56. **INV429-56:** Research resource limits and stopping rules are explicit.
57. **INV429-57:** Unresolved and not-assessable states are valid outcomes.
58. **INV429-58:** Research does not self-authorize hazardous experiments or modify kernel/policy.

## 15. Transient read-only projections

- **`ResearchQuestionProjection`** — Question, inquiry mode, target system, population, scope and intended inference.
- **`HypothesisCompetitionProjection`** — Competing hypotheses, premises, auxiliary assumptions, predictions and falsification conditions.
- **`CausalStudyDesignProjection`** — Causal graph, confounders, mediators, controls, comparison groups and identification assumptions.
- **`MeasurementUncertaintyProjection`** — Instruments, calibration, units, uncertainty budget, traceability and measurement limitations.
- **`ProtocolPreregistrationProjection`** — Versioned protocol, preregistration timestamp, amendments, deviations and analysis plan.
- **`EvidenceDatasetLineageProjection`** — Raw data, derivatives, custody, source rights, missingness and transformation lineage.
- **`AnalysisRobustnessProjection`** — Methods, assumptions, diagnostics, sensitivity analyses, multiplicity and effect estimates.
- **`HypothesisEvidenceAssessmentProjection`** — Claim-specific evidence, alternatives, counterevidence, status, scope and residual uncertainty.
- **`ReproductionReplicationProjection`** — Computational environment, reproduction results, independent replication design and comparison criteria.
- **`ScientificSynthesisDossierProjection`** — Study quality, heterogeneity, model revisions, calibrated findings, limitations and governance status.

## 16. Verdict vocabulary

- `PASS`
- `QUESTION_SCOPE_MISSING`
- `INQUIRY_MODE_CONFLATED`
- `BOUNDARY_UNDEFINED`
- `EPISTEMIC_TYPES_COLLAPSED`
- `PROVENANCE_MISSING`
- `SOURCE_APPLICABILITY_UNASSESSED`
- `ALTERNATIVES_COLLAPSED`
- `NULL_OR_CONFOUNDING_HYPOTHESIS_OMITTED`
- `HYPOTHESIS_PREMISES_MISSING`
- `PREDICTION_NOT_DERIVED`
- `FALSIFIER_UNDEFINED`
- `INQUIRY_METHOD_UNSPECIFIED`
- `CONSTRUCT_NOT_OPERATIONALIZED`
- `UNIT_OR_SCALE_MISSING`
- `CAUSAL_EDGE_UNSUPPORTED`
- `CAUSAL_ROLE_CONFLATED`
- `DESIGN_MISMATCH`
- `CONTROL_MISSING`
- `SAMPLE_RATIONALE_MISSING`
- `CALIBRATION_MISSING`
- `UNCERTAINTY_DROPPED`
- `PREREGISTRATION_MISREPRESENTED`
- `POST_HOC_CONFIRMATION`
- `PROTOCOL_DEVIATION_HIDDEN`
- `RAW_DATA_OVERWRITTEN`
- `CUSTODY_OR_RIGHTS_VIOLATION`
- `MISSINGNESS_MISREAD`
- `OUTLIER_RULE_UNJUSTIFIED`
- `ANALYSIS_ASSUMPTIONS_HIDDEN`
- `P_VALUE_OVERINTERPRETED`
- `PRECISION_MISSTATED`
- `MULTIPLICITY_IGNORED`
- `HYPOTHESIS_COMPARISON_INCOMPLETE`
- `ROBUSTNESS_MISSING`
- `DISCONFIRMING_EVIDENCE_IGNORED`
- `CAUSALITY_OVERCLAIMED`
- `CLAIM_SCOPE_EXCEEDED`
- `NULL_RESULT_OVERCLAIMED`
- `NEGATIVE_RESULT_SUPPRESSED`
- `REPRODUCTION_ENVIRONMENT_INCOMPLETE`
- `REPLICATION_DATA_NOT_INDEPENDENT`
- `REPRODUCTION_REPLICATION_CONFUSED`
- `SYNTHESIS_HETEROGENEITY_IGNORED`
- `MODEL_HISTORY_LOST`
- `INFERENCE_AS_OBSERVATION`
- `CERTAINTY_OVERSTATED`
- `AL421_QUALITY_BYPASSED`
- `AL413_GOVERNANCE_BYPASSED`
- `AL417_ROLE_CONFUSED`
- `FOLLOWUP_AS_FACT`
- `ETHICS_OR_PERMISSION_MISSING`
- `CONFLICT_OF_INTEREST_UNDISCLOSED`
- `CONSENSUS_AS_PROOF`
- `STOPPING_RULE_MISSING`
- `NOT_ASSESSABLE`
- `UNAUTHORIZED_EXPERIMENT`

## 17. Research dossier 128

See `docs/sources/128_SCIENTIFIC_DISCOVERY_HYPOTHESIS_TESTING_AND_EVIDENCE_SYNTHESIS.md`.

## 18. Acceptance criteria

1. Question, inquiry mode, scope and target inference are explicit.
2. Observations, measurements, interpretations, hypotheses and claims remain distinct.
3. Competing hypotheses and predictions are traceable.
4. Study design, controls, sampling and measurement assumptions are justified.
5. Raw data and all transformations preserve provenance.
6. Uncertainty, negative results, deviations and counterevidence remain visible.
7. Analysis assumptions, robustness and alternative explanations are documented.
8. Causal claims require an identification argument.
9. Reproduction and replication are operationally distinguished.
10. Evidence synthesis accounts for heterogeneity and dependence.
11. Scientific claims remain scoped, calibrated and revisable.
12. Durable promotion and experimental authority remain governed.

## 19. Status

Owner review NOT_STARTED. Production research-question engine NOT_IMPLEMENTED. Hypothesis registry NOT_IMPLEMENTED. Study-design planner NOT_IMPLEMENTED. Measurement uncertainty engine NOT_IMPLEMENTED. Preregistration store NOT_IMPLEMENTED. Raw-data custody layer NOT_IMPLEMENTED. Statistical/qualitative analysis runtime NOT_IMPLEMENTED. Evidence synthesis engine NOT_IMPLEMENTED. Reproduction/replication harness NOT_IMPLEMENTED. Scientific SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
