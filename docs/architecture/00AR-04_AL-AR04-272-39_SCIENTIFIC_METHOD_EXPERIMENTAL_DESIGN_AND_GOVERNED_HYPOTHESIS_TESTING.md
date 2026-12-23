# AL-AR04-272-39 — Scientific Method, Experimental Design and Governed Hypothesis Testing

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-050, AL-071, AL-073, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-272-27–38  
**Canonical owners:** AL-050 Evidence/Provenance; AL-071 Applicability/Authority; AL-073 Competency Registry; AL-107 Uncertainty; AL-113 World Model; AL-121 Composition Contracts; AL-122 Alternative Explanations/Latent Common Causes; AL-130 Discrepancy Diagnosis; AL-131 Hypothesis Lifecycle; AL-272-30 Verification; AL-272-34 Planning; AL-272-35 Resource Allocation; AL-272-37 Prediction Evaluation; AL-272-38 Causal Reasoning  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a governed scientific inquiry lifecycle that converts a knowledge gap or unresolved question into explicit research questions, competing hypotheses, discriminating predictions, preregistered study plans, feasible experimental designs, auditable observations, statistical analyses, replication attempts and bounded knowledge-update proposals.

The algorithm is intended to make IThink capable of conducting disciplined inquiry across scientific and engineering domains. It must not merely generate plausible explanations. It must determine what evidence could distinguish explanations, what experiment would obtain that evidence, what outcome would count against each hypothesis, and whether the resulting data support any permitted conclusion.

The system must distinguish:
- discovery from confirmation;
- exploratory analysis from confirmatory analysis;
- hypothesis from prediction;
- prediction from acceptance criterion;
- experiment design from experiment execution;
- random assignment from random sampling;
- replication from reproduction;
- statistical significance from practical/domain significance;
- absence of evidence from evidence of absence;
- null result from failed measurement;
- preregistration from proof of correctness;
- reproducible computation from replicable empirical result;
- result interpretation from canonical knowledge promotion.

## 2. Research basis and limitations

1. **National Academies (2019), Reproducibility and Replicability in Science.** Defines reproducibility and replicability as distinct concepts and discusses preregistration, transparency, data/material availability, and threats to reliable inference. https://doi.org/10.17226/25303
2. **Nosek et al. (2018), The preregistration revolution.** Describes preregistration as a means to distinguish confirmatory from exploratory research and reduce outcome-dependent flexibility, while not replacing sound design or analysis. https://doi.org/10.1073/pnas.1708274114
3. **Nosek & Errington (2020), What is replication?** Argues that replication should be understood as a study whose outcomes provide diagnostic evidence about a prior claim, rather than a mechanical repetition alone. https://doi.org/10.1371/journal.pbio.3000691
4. **Lakens (2022), Sample Size Justification.** Explains that sample-size decisions should be justified in relation to the research question, smallest effect of interest, precision, power, constraints and inferential goals. https://doi.org/10.1525/collabra.33267
5. **Focus on Data (2020), Statistical Design of Experiments and Sample Size Selection Using Power Analysis.** Reviews replication, randomization, blocking, multifactorial and sequential designs, and power analysis. https://pmc.ncbi.nlm.nih.gov/articles/PMC7425741/
6. **Judd, Westfall & Kenny (2017), Experiments with More Than One Random Factor.** Shows that designs with multiple sampled sources of variation require appropriate mixed models and power calculations if conclusions are to generalize beyond a single sampled factor. https://doi.org/10.1146/annurev-psych-122414-033702
7. **van den Akker et al. (2024), Preregistration in practice.** Reports that preregistration does not automatically eliminate questionable research practices, while preregistered studies more often included power analyses and larger samples in the examined sample. https://doi.org/10.3758/s13428-023-02277-0
8. **Coffman & Dreber (2025), Running replicable experiments.** Reviews piloting, preregistration, power calculations, replication packages and practical replication design. https://doi.org/10.1016/bs.hbem.2025.09.010

These sources support methodological controls, not a universal recipe. Randomization, blinding, preregistration, replication and statistical power each address particular risks and can be infeasible, inappropriate or insufficient in some domains. Preregistration does not make a flawed design valid; statistical power does not guarantee unbiased measurement; replication outcomes require interpretation in light of population, protocol, implementation and context differences.

## 3. Scope and non-goals

### 3.1 In scope
- research question and knowledge-gap registration;
- evidence mapping and uncertainty characterization;
- hypothesis generation and competing hypothesis sets;
- operational definitions and falsifiable predictions;
- discriminating observations and experiments;
- preregistration and immutable plan versions;
- study design selection;
- randomization, blocking, counterbalancing and blinding where appropriate;
- sample-size and precision planning;
- measurement validation and calibration;
- pilot studies and feasibility checks;
- sequential/adaptive designs under prespecified rules;
- statistical analysis planning;
- confirmatory/exploratory separation;
- negative/null/adverse result handling;
- computational reproducibility packages;
- empirical replication and independent replication;
- evidence synthesis and meta-analysis proposals;
- bounded knowledge-update recommendations.

### 3.2 Out of scope
- autonomous execution of physical, clinical, human-subject or external-world experiments;
- treating generated hypotheses as established facts;
- automatically changing preregistered criteria after observing outcomes;
- hiding deviations, failed experiments or negative results;
- using p-values as universal evidence scores;
- equating a statistically significant result with causal identification;
- treating a non-significant result as proof of no effect;
- treating a single successful replication as universal confirmation;
- replacing AL-131 hypothesis governance, AL-050 provenance or AL-272-38 causal reasoning;
- autonomous promotion of facts, algorithms, skills or runtime permissions.

## 4. Canonical ownership and routing

AL-272-39 owns the scientific inquiry workflow, experiment protocol contracts, preregistration lifecycle, design selection orchestration and study-result interpretation contract.

It consumes:
- evidence/provenance from AL-050;
- authority/applicability from AL-071;
- competency ownership from AL-073;
- uncertainty from AL-107;
- world state and domain entities from AL-113;
- composition contracts from AL-121;
- competing explanations and latent causes from AL-122;
- discrepancy diagnosis from AL-130;
- hypothesis lifecycle from AL-131;
- verification and counterexample analysis from AL-272-30;
- goal planning and resource allocation from AL-272-34/35;
- predictive baselines and forecast evaluation from AL-272-37;
- causal estimands, identification and intervention semantics from AL-272-38.

It does not create a parallel evidence, hypothesis, entity, competency or uncertainty registry.

## 5. Scientific inquiry object

A research inquiry is a versioned object:

**RI = (id, Q, G, K, H, P, D, A, E, R, S)**

Where:
- id — immutable inquiry identity;
- Q — research question;
- G — goal and intended decision/use;
- K — current knowledge/evidence snapshot;
- H — competing hypothesis set;
- P — target population/system and context;
- D — research design and protocol;
- A — analysis plan and acceptance criteria;
- E — evidence and observations;
- R — replication/reproducibility records;
- S — lifecycle state.

Every inquiry binds exact revisions of source evidence, world-model state, hypotheses and protocols. A changed question or target population creates a new revision and may require a new protocol.

## 6. Knowledge-gap intake

A gap may originate from:
- unexplained observation;
- prediction error in AL-272-37;
- causal ambiguity in AL-272-38;
- contradiction or missing evidence in AL-130;
- uncertainty in AL-107;
- unresolved hypothesis in AL-131;
- capability gap from AL-272-27;
- literature review or external scientific source;
- engineering failure or field observation;
- user-defined research goal.

Gap intake records:
- exact unknown proposition;
- what is already known;
- evidence supporting/contradicting current explanations;
- scope and applicability;
- consequence of remaining unknown;
- decision relevance;
- whether the question is empirically answerable;
- whether ethical/legal/technical constraints permit inquiry;
- whether existing data can answer it without new experimentation.

Do not turn every unknown into an experiment. First determine whether the answer is available through source retrieval, data analysis, formal proof, simulation, measurement, causal analysis or controlled experiment.

## 7. Research question formulation

A research question must define:
- target phenomenon/system;
- variables/entities or mechanism of interest;
- target population and context;
- comparison or reference condition;
- time horizon;
- intended estimand or descriptive target;
- measurement method;
- domain boundaries;
- practical/scientific relevance;
- answerability and known limitations.

Question classes:
- DESCRIPTIVE;
- EXPLANATORY;
- CAUSAL;
- PREDICTIVE;
- MECHANISTIC;
- COMPARATIVE;
- VALIDATION;
- REPLICATION;
- EXPLORATORY;
- OPTIMIZATION;
- SAFETY;
- FORMAL_OR_MATHEMATICAL.

The class determines which methods are appropriate. A descriptive question does not require a causal intervention; a causal question requires AL-272-38 semantics and identification checks.

## 8. Hypothesis portfolio

Each inquiry may hold multiple competing hypotheses plus a null/no-effect or baseline model where meaningful.

Hypothesis record:
- immutable hypothesis ID and revision;
- precise proposition;
- scope and applicability;
- operational variables;
- mechanism/relationship claim;
- supporting evidence;
- contradicting evidence;
- assumptions;
- derived predictions;
- expected direction/range where justified;
- disconfirming outcomes;
- alternative hypotheses;
- prior evidence and uncertainty;
- origin and generation method;
- lifecycle state from AL-131.

Hypothesis generation must preserve alternatives that differ in mechanism, not merely paraphrase the same explanation. Include plausible measurement-error, selection, confounding, reverse-causality and no-effect alternatives when relevant.

## 9. Falsifiability and discriminating predictions

For each hypothesis:
1. derive observable consequences;
2. define conditions under which they should occur;
3. define observations that would count against the hypothesis;
4. identify alternative hypotheses predicting different outcomes;
5. select measurements capable of distinguishing those outcomes;
6. identify predictions shared by all hypotheses (non-discriminating);
7. define uncertainty and tolerance ranges;
8. document whether the prediction is genuinely testable.

A hypothesis that accommodates every possible outcome is not empirically discriminating. If no feasible observation distinguishes alternatives, mark the inquiry UNDERDETERMINED and seek new measurement, stronger theory, formal analysis or abstention.

Do not require every scientific hypothesis to be falsifiable by one immediate experiment: some claims are tested through converging evidence, formal derivation, historical records or multi-stage research. Record the relevant evidential route.

## 10. Design selection

Select design based on question, causal structure, feasibility, ethical constraints and target inference.

Possible designs:
- observational cross-sectional;
- longitudinal/cohort;
- case-control;
- randomized controlled;
- cluster-randomized;
- crossover/within-unit;
- factorial/multifactorial;
- blocked/randomized-block;
- matched comparison;
- quasi-experimental;
- interrupted time series;
- regression discontinuity;
- natural experiment;
- N-of-1/repeated measurement;
- simulation/computational experiment;
- bench/engineering test;
- field test;
- qualitative/mixed-method;
- formal proof or model-checking study.

Design selection must state why the chosen design answers the question and what alternatives were rejected. If a causal claim is intended, design and analysis must be checked by AL-272-38.

## 11. Experimental units, sampling and assignment

Distinguish:
- target population;
- sampling frame;
- sampled unit;
- experimental unit;
- observational unit;
- assignment unit;
- measurement unit;
- analysis unit.

Random sampling supports population representation under its assumptions. Random assignment supports causal comparison by balancing treatment assignment in expectation. They are different procedures and neither should be claimed when absent.

Record:
- inclusion/exclusion criteria;
- recruitment/sampling process;
- assignment mechanism;
- cluster/nested structure;
- unit dependencies/interference;
- attrition and missingness;
- sampling weights where applicable;
- generalization target.

## 12. Randomization, blocking and blinding

When applicable:
- randomize treatment assignment using a recorded algorithm and seed;
- retain allocation concealment details where relevant;
- use blocks to control known nuisance variation;
- stratify when justified by predeclared variables;
- counterbalance order in repeated/crossover designs;
- blind participants, operators, assessors or analysts where feasible;
- record unavoidable unblinding and its timing.

Randomization does not repair invalid measurement, noncompliance, interference, attrition or incorrect analysis. Blocking must be reflected in the analysis model. Blinding is not always possible, especially in engineering or observational studies; limitations and compensating controls must be recorded.

## 13. Sample size, power and precision

Sample size planning must specify the inferential objective:
- minimum effect of scientific/practical interest;
- desired confidence-interval width or precision;
- target power and type-I error where frequentist testing is appropriate;
- expected variance and effect-size source;
- multiplicity and planned contrasts;
- clustering, repeated measures and random factors;
- attrition/missing data;
- feasibility, resource and ethical limits.

Do not calculate sample size from an observed effect in the same data without accounting for selection/estimation bias. Do not treat conventional thresholds as universal scientific laws.

When assumptions are uncertain, provide sensitivity curves or a range of feasible sample sizes rather than false precision. If the required sample is infeasible, report the attainable precision/power and downgrade the intended claim; do not silently lower standards after seeing outcomes.

For Bayesian or estimation-focused designs, specify prior assumptions, decision thresholds or precision criteria appropriate to the method. Distinguish assurance from frequentist power.

## 14. Measurement and instrumentation

Protocol records:
- operational definitions;
- instrument identity/version;
- calibration procedure and validity interval;
- resolution, accuracy, precision and detection limits;
- measurement uncertainty;
- sampling frequency and synchronization;
- environmental conditions;
- operator procedures;
- data transformations;
- sensor failures and maintenance;
- missingness and censoring;
- repeatability/reproducibility evidence.

Measurement validity is not guaranteed by a sensor returning a numeric value. Distinguish instrument precision, accuracy, construct validity, criterion validity and measurement invariance. Route construct validity to AL-210 and provenance to AL-050.

## 15. Pilot studies and feasibility

A pilot may assess:
- protocol comprehension;
- equipment and instrument operation;
- recruitment/availability;
- variance and nuisance factors;
- data pipeline integrity;
- safety and operational feasibility;
- randomization/blinding implementation;
- failure modes and stopping rules.

Pilot results are not automatically confirmatory evidence for the main hypothesis. If pilot data influence effect-size estimates, design changes or analysis, record that influence and avoid pretending those decisions were independent of observed outcomes.

## 16. Preregistration and immutable protocol

Before confirmatory data collection or outcome inspection, freeze:
- research question;
- hypotheses;
- primary/secondary outcomes;
- design and assignment;
- inclusion/exclusion criteria;
- sample-size rationale;
- stopping rule;
- data-quality rules;
- primary statistical model;
- contrasts and multiplicity strategy;
- missing-data handling;
- outlier handling;
- planned subgroup/interaction analysis;
- decision/interpretation criteria;
- safety and authority approvals;
- code/material versions.

The preregistration is an immutable, timestamped protocol revision with content hash. Any later change creates an amendment with timestamp, author, reason, evidence available at the time and whether outcome data had been inspected.

Preregistration separates confirmatory from exploratory work; it does not forbid exploration. Deviations are reported, not concealed. If preregistration is impossible or inappropriate, state why and classify the analysis accordingly.

## 17. Confirmatory and exploratory analysis

Every analysis is labelled:
- PREREGISTERED_CONFIRMATORY;
- PREREGISTERED_SECONDARY;
- EXPLORATORY;
- POST_HOC;
- SENSITIVITY;
- REPLICATION;
- QUALITY_CONTROL.

Exploratory discoveries may generate new hypotheses but must not be retroactively represented as preregistered predictions. Confirmatory tests follow the frozen plan unless a justified deviation is declared. New analyses are preserved as additional records, never substituted silently for the original plan.

## 18. Sequential, adaptive and stopping designs

Sequential/adaptive designs are allowed only with prespecified:
- interim analysis schedule;
- decision boundaries;
- adaptation variables;
- sample-size re-estimation rules;
- type-I error or posterior decision control;
- stopping conditions;
- safety monitoring;
- handling of missing/interim outcomes.

Unplanned repeated peeking and stopping when a preferred result appears must be flagged. A safety stop may occur at any time under the safety protocol; it must not be confused with a confirmatory efficacy decision.

## 19. Statistical analysis contract

The analysis plan specifies:
- estimand;
- outcome and predictor definitions;
- model family and assumptions;
- covariates and rationale;
- contrasts;
- effect-size metric;
- uncertainty interval;
- test statistic or posterior quantity;
- multiplicity control;
- missing-data method;
- model diagnostics;
- robustness/sensitivity analyses;
- clustering/repeated-measure structure;
- software/library versions;
- decision criteria.

Check model assumptions and data integrity before interpretation. Report estimates and uncertainty, not only p-values. Distinguish statistical significance, practical importance, causal interpretation and external validity.

## 20. Null, negative and ambiguous results

Result classes:
- SUPPORTS_PREDICTION_WITHIN_SCOPE;
- CONTRADICTS_PREDICTION_WITHIN_SCOPE;
- NO_PRECISE_EFFECT_DETECTED;
- EVIDENCE_FOR_PRACTICAL_EQUIVALENCE;
- INCONCLUSIVE_LOW_PRECISION;
- MEASUREMENT_FAILURE;
- PROTOCOL_FAILURE;
- ANALYSIS_FAILURE;
- MIXED_OR_HETEROGENEOUS_EFFECT;
- ADVERSE_OR_UNEXPECTED_OUTCOME;
- MODEL_MISSPECIFICATION;
- OUT_OF_SCOPE;
- NOT_INTERPRETABLE.

A non-significant result is not automatically evidence of no effect. Equivalence or non-inferiority requires prespecified margins and appropriate analysis. A failed experiment is not automatically a failed hypothesis: first diagnose protocol, measurement, compliance, data and analysis validity.

All outcomes, including null and adverse results, remain in evidence history.

## 21. Replication, reproduction and robustness

Distinguish:
- computational reproducibility: same data/code/environment produce the same result;
- methods reproduction: same or closely matched protocol applied again;
- direct replication: new data collected to test the same claim under closely matched conditions;
- conceptual replication: different operationalization/design tests the same theoretical claim;
- independent replication: different investigators/team or independent infrastructure;
- robustness analysis: alternative defensible assumptions/models on the same data.

A replication plan states which aspects remain fixed and which change, what outcomes are diagnostic, and how context differences affect interpretation. Failure to reproduce may arise from implementation, context, measurement, sampling, model or original claim; diagnose before conclusion.

## 22. Evidence synthesis

When multiple studies exist:
- assess design and risk of bias;
- verify independence/overlap of samples;
- harmonize constructs and outcome definitions;
- distinguish fixed/random effects and hierarchical structure;
- assess heterogeneity;
- evaluate publication/selective-reporting bias;
- preserve incompatible methods and populations;
- avoid double counting;
- record protocol and analysis differences.

Meta-analysis is not automatically appropriate when studies estimate different constructs or incomparable effects. Synthesis results route through AL-050 and AL-131; no automatic canonical promotion.

## 23. Experiment safety and authority

Every proposed experiment is classified:
- SIMULATION_ONLY;
- PASSIVE_OBSERVATION;
- NON_HUMAN_BENCH_TEST;
- PHYSICAL_EQUIPMENT_TEST;
- HUMAN_PARTICIPANT_STUDY;
- CLINICAL_OR_HEALTH_RESEARCH;
- ENVIRONMENTAL_OR_FIELD_INTERVENTION;
- EXTERNAL_SERVICE_OR_POLICY_INTERVENTION.

Before real-world execution, require applicable legal/ethical review, risk assessment, qualified responsible person, permissions, consent where required, monitoring, stop criteria, safe state and rollback/recovery plan.

For industrial equipment, use qualified personnel, safe isolation/lockout procedures and documented hazard controls. IThink may prepare protocols and checklists but must never actuate machinery or change operational parameters autonomously.

## 24. Scientific decision and knowledge update

The result processor creates a report containing:
- inquiry/protocol/data/model revisions;
- preregistered and exploratory analyses;
- observed outcomes;
- deviations and failures;
- effect estimates and uncertainty;
- hypothesis-by-hypothesis evidence;
- alternative explanations;
- replication status;
- applicability scope;
- remaining uncertainty;
- next discriminating experiment;
- recommendation and human-review requirement.

A result may support, weaken, restrict, leave unresolved or refute a hypothesis within a declared scope. It does not directly rewrite AL-113 or promote an algorithm/skill. Proposed knowledge updates are routed to AL-131 and canonical owners with complete AL-050 lineage.

## 25. Inquiry lifecycle

1. Intake knowledge gap.
2. Retrieve existing evidence and prior experiments.
3. Determine whether new empirical data are needed.
4. Formulate research question and intended decision.
5. Define target population/system and applicability.
6. Generate competing hypotheses.
7. Derive discriminating predictions.
8. Select research/experimental design.
9. Check causal identification when causal claims are intended.
10. Validate measurement and instrumentation.
11. Justify sample size, precision and feasibility.
12. Define analysis, stopping and decision rules.
13. Complete ethics, safety and authority review.
14. Freeze preregistration.
15. Obtain human authorization for real-world execution.
16. Execute only through authorized human-controlled workflow.
17. Preserve raw observations and deviations.
18. Run quality-control and preregistered analyses.
19. Run clearly labelled exploratory analyses.
20. Interpret results and uncertainty.
21. Preserve null, negative and adverse outcomes.
22. Prepare reproduction/replication package.
23. Route hypotheses and proposed knowledge updates through canonical owners.
24. Plan next inquiry or close with explicit unresolved questions.

## 26. Procedures

### AL272-39-01 — Knowledge-gap intake
Register exact unknown, origin, decision relevance and current evidence.

### AL272-39-02 — Existing-evidence retrieval
Search canonical evidence and external sources before proposing new data collection.

### AL272-39-03 — Empirical-answerability assessment
Determine whether question requires experiment, observation, formal proof, simulation or source retrieval.

### AL272-39-04 — Research-question formalization
Define phenomenon, target, comparison, time and intended inference.

### AL272-39-05 — Inquiry-scope binding
Bind population/system, domain and applicability limits.

### AL272-39-06 — Hypothesis portfolio construction
Generate competing, null and measurement/selection alternatives.

### AL272-39-07 — Hypothesis operationalization
Translate propositions into measurable variables and conditions.

### AL272-39-08 — Discriminating prediction derivation
Derive outcomes that differ between hypotheses.

### AL272-39-09 — Falsification-condition registration
Specify observations that count against each hypothesis.

### AL272-39-10 — Underdetermination detection
Identify when available measurements cannot distinguish alternatives.

### AL272-39-11 — Design-family selection
Select a design appropriate to question and intended inference.

### AL272-39-12 — Experimental-unit and estimand mapping
Distinguish sampling, assignment, observational and analysis units.

### AL272-39-13 — Sampling-frame and recruitment specification
Define inclusion/exclusion and target population.

### AL272-39-14 — Randomization plan construction
Define assignment method, seed, concealment and allocation record.

### AL272-39-15 — Blocking/stratification/counterbalancing design
Control declared nuisance variation and order effects.

### AL272-39-16 — Blinding plan
Specify roles, masking feasibility and unblinding records.

### AL272-39-17 — Sample-size justification
Calculate or bound sample size using declared objective and assumptions.

### AL272-39-18 — Precision/power sensitivity analysis
Show how uncertainty in variance/effect assumptions changes feasibility.

### AL272-39-19 — Measurement protocol validation
Bind instrument, calibration, resolution, accuracy and uncertainty.

### AL272-39-20 — Pilot feasibility plan
Assess protocol, pipeline, equipment, recruitment and safety without overstating confirmatory evidence.

### AL272-39-21 — Preregistration construction
Freeze hypotheses, outcomes, design, analysis and stopping criteria.

### AL272-39-22 — Immutable protocol hashing
Bind protocol revision, timestamp, author and content hash.

### AL272-39-23 — Protocol amendment governance
Record reason, timing, outcome-data exposure and scope of every deviation.

### AL272-39-24 — Confirmatory/exploratory analysis separation
Label analyses and prevent post-hoc results from being presented as prespecified.

### AL272-39-25 — Sequential/adaptive design validation
Check interim rules, adaptation and stopping boundaries.

### AL272-39-26 — Statistical analysis-plan validation
Check estimand, model, contrasts, multiplicity, missingness and diagnostics.

### AL272-39-27 — Data-quality and protocol-deviation assessment
Identify measurement, adherence, missingness and execution problems.

### AL272-39-28 — Result classification
Distinguish support, contradiction, equivalence, imprecision, failure and ambiguity.

### AL272-39-29 — Null/negative/adverse-result preservation
Store all outcomes with complete provenance.

### AL272-39-30 — Robustness and sensitivity analysis
Evaluate defensible alternative assumptions and models.

### AL272-39-31 — Replication-design construction
Define which claim and protocol components will be retested.

### AL272-39-32 — Computational reproducibility package
Bind source, code, dependencies, data transformations, environment and run instructions.

### AL272-39-33 — Independent replication assessment
Evaluate independence, context and diagnostic value of replication outcome.

### AL272-39-34 — Evidence synthesis readiness
Assess comparability, sample overlap, heterogeneity and bias before pooling studies.

### AL272-39-35 — Scientific result report
Generate complete scope-bounded report with deviations and uncertainty.

### AL272-39-36 — Hypothesis lifecycle routing
Submit evidence and alternatives to AL-131.

### AL272-39-37 — Canonical knowledge-update proposal
Prepare proposal for AL-113/AL-050 owners without automatic mutation.

### AL272-39-38 — Experiment authority and safety gate
Block real-world execution without applicable human approvals.

### AL272-39-39 — Resource and schedule feasibility
Route compute/time/budget requests to AL-272-35 and task dependencies to AL-272-34.

### AL272-39-40 — Inquiry closure and next-question generation
Close only with explicit result status, unresolved issues and next discriminating question.

## 27. Invariants

1. Every inquiry has immutable identity.
2. Research question is explicit.
3. Intended inference is explicit.
4. Target population/system is explicit.
5. Scope and applicability are explicit.
6. Existing evidence is retrieved before new experiment proposal.
7. Evidence provenance is owned by AL-050.
8. Hypothesis lifecycle is owned by AL-131.
9. World-model mutation is owned by AL-113.
10. Uncertainty semantics are owned by AL-107.
11. Causal claims route through AL-272-38.
12. Every hypothesis has operational meaning.
13. Competing hypotheses are preserved.
14. Null/baseline hypothesis is included where meaningful.
15. Measurement-error alternatives are considered.
16. Selection/confounding alternatives are considered where relevant.
17. Predictions are derived before outcome inspection for confirmatory tests.
18. Disconfirming outcomes are declared.
19. Non-discriminating predictions are identified.
20. Underdetermined questions are not falsely presented as testable.
21. Design matches question and estimand.
22. Sampling unit is distinguished from assignment unit.
23. Assignment unit is distinguished from analysis unit.
24. Random sampling is not confused with random assignment.
25. Randomization method is recorded.
26. Random seed/allocation lineage is retained when applicable.
27. Blocking is reflected in analysis.
28. Counterbalancing is considered for order effects.
29. Blinding feasibility and limitations are recorded.
30. Randomization does not imply absence of all bias.
31. Sample-size objective is explicit.
32. Effect-size assumptions have provenance.
33. Precision/power assumptions are visible.
34. Infeasible sample size is reported honestly.
35. No post-outcome lowering of thresholds is allowed.
36. Multiple random factors are represented in design/analysis where relevant.
37. Instrument identity/version is recorded.
38. Calibration validity is recorded.
39. Measurement uncertainty is retained.
40. Construct validity routes to AL-210.
41. Sensor output is not automatically treated as valid construct measurement.
42. Pilot evidence is not silently treated as confirmatory.
43. Preregistration is immutable and timestamped.
44. Protocol hash binds exact contents.
45. Protocol amendments preserve prior revisions.
46. Outcome-data exposure at amendment time is recorded.
47. Confirmatory and exploratory analyses remain distinct.
48. Exploratory results may generate new hypotheses.
49. Exploratory results are not retroactively labelled preregistered.
50. Stopping rules are prespecified for sequential designs.
51. Safety stopping is distinguished from efficacy stopping.
52. Repeated unplanned peeking is flagged.
53. Statistical model assumptions are recorded.
54. Multiplicity is addressed where relevant.
55. Missing-data method is declared.
56. Outlier handling is declared.
57. Effect estimates and uncertainty are reported.
58. P-value is not a universal evidence score.
59. Statistical significance is not practical importance.
60. Statistical association is not causal identification.
61. Non-significance is not proof of no effect.
62. Equivalence requires prespecified margin and suitable analysis.
63. Failed measurement is distinct from null scientific result.
64. Protocol failure is distinct from hypothesis refutation.
65. Negative/null/adverse outcomes are preserved.
66. Deviations are disclosed.
67. Reproducibility is distinct from replication.
68. Replication has a declared diagnostic question.
69. Replication independence is evaluated.
70. Context differences are recorded.
71. One replication does not establish universal truth.
72. Computational package binds exact code/environment/data transformation.
73. Evidence synthesis checks sample overlap.
74. Heterogeneity is not hidden by pooled estimate.
75. Incomparable constructs are not pooled without justification.
76. Preregistration does not prove design validity.
77. Randomization/blinding are used only where suitable and feasible.
78. Human/physical experiments require applicable authority and safety review.
79. No autonomous experiment execution or actuation occurs.
80. Simulation is not real-world evidence.
81. Experiment proposal is not execution authorization.
82. Consent/ethics/legal controls apply where required.
83. Resource allocation routes through AL-272-35.
84. Planning routes through AL-272-34.
85. Causal identification routes through AL-272-38.
86. Discrepancy analysis routes through AL-130.
87. No parallel evidence/hypothesis registry is created.
88. Canonical knowledge update is a proposal only.
89. All source, protocol, data and analysis lineage is retained.
90. Every report states known, assumed, uncertain, unidentified and unresolved matters.

## 28. Acceptance criteria

- Inquiry, question, hypothesis and protocol have immutable versioned identities.
- Competing hypotheses yield explicit discriminating predictions.
- Exploratory and confirmatory analyses cannot be silently conflated.
- Design selection explains population, unit, assignment and inference.
- Randomization, blocking, blinding and sample-size decisions have declared assumptions.
- Measurement validity and uncertainty are explicit.
- Preregistration and amendments preserve a verifiable history.
- Sequential designs use prespecified adaptation/stopping rules.
- Null, negative, adverse, inconclusive and failed-protocol outcomes remain distinct.
- Reproducibility and replication are separately evaluated.
- Real-world experiment execution remains human-authorized.
- Canonical ownership and evidence provenance remain intact.
- EXP-163 must be executed before implementation is described as validated.

## 29. Open implementation questions

1. Which existing AL-131 structures represent inquiry and hypothesis revisions?
2. Which AL-050 records can bind immutable protocol/data/code artifacts?
3. Is there already a canonical experiment registry or should this be a read-only projection?
4. Which AL-113 model snapshot identifiers can be bound to protocols?
5. Which deterministic randomization utilities already exist?
6. Which statistical routines are available without GPU dependency?
7. How are units, clusters, repeated measures and random factors represented?
8. Which local file formats should store raw data, metadata and reproducibility manifests?
9. How are consent, ethics and industrial safety approvals represented?
10. Which replication relationships already exist in evidence storage?

Inspect existing schemas and procedures before adding tables, registries, migrations or duplicate lifecycle state.

## 30. References

- National Academies (2019). *Reproducibility and Replicability in Science*. https://doi.org/10.17226/25303
- Nosek et al. (2018). *The preregistration revolution*. https://doi.org/10.1073/pnas.1708274114
- Nosek & Errington (2020). *What is replication?* https://doi.org/10.1371/journal.pbio.3000691
- Lakens (2022). *Sample Size Justification*. https://doi.org/10.1525/collabra.33267
- *Focus on Data: Statistical Design of Experiments and Sample Size Selection Using Power Analysis* (2020). https://pmc.ncbi.nlm.nih.gov/articles/PMC7425741/
- Judd, Westfall & Kenny (2017). *Experiments with More Than One Random Factor*. https://doi.org/10.1146/annurev-psych-122414-033702
- van den Akker et al. (2024). *Preregistration in practice*. https://doi.org/10.3758/s13428-023-02277-0
- Coffman & Dreber (2025). *Running replicable experiments*. https://doi.org/10.1016/bs.hbem.2025.09.010

These works motivate specific design and transparency controls. None guarantees that a given experiment is unbiased, valid, safe or generalizable.
