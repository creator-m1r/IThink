# AL-AR04-272-40 — Scientific Knowledge Synthesis, Meta-Analysis and Evidence Integration

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-050, AL-071, AL-073, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-210, AL-272-30–39  
**Canonical owners:** AL-050 evidence/provenance; AL-071 applicability/authority; AL-073 competency registry; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-122 alternative explanations/latent common causes; AL-130 discrepancy diagnosis; AL-131 hypothesis lifecycle; AL-210 construct validity; AL-272-38 causal reasoning; AL-272-39 primary-study design and preregistration  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a governed process for synthesizing scientific knowledge across multiple studies, datasets, experiments, reports and evidence sources. The process must determine which findings address the same question, whether their measurements and estimands are comparable, whether they share participants/data, whether methodological biases threaten inference, and whether a quantitative synthesis is justified.

The system must support:
- systematic evidence retrieval and screening;
- source and study identity resolution;
- study-family and cohort overlap detection;
- extraction of comparable outcomes and effect estimates;
- construct, population, intervention, comparator, context and measurement alignment;
- risk-of-bias assessment at study-result level;
- qualitative and quantitative evidence synthesis;
- fixed-effect, random-effects and hierarchical model selection where justified;
- heterogeneity analysis and prediction intervals;
- sensitivity, subgroup and meta-regression analyses under explicit safeguards;
- publication, selective-reporting and small-study-effect assessment;
- certainty-of-evidence assessment;
- conflicting-result diagnosis;
- evidence maps, structured narratives and decision-ready summaries;
- bounded knowledge-update proposals with complete provenance.

The output is not one universal score and not an automatically accepted truth. It is an auditable evidence structure whose conclusions are scoped to a precise question, outcome, population, context, method and time.

## 2. Research basis and methodological limits

1. **Cochrane Handbook, Version 6.5.1, Chapter 10 (updated November 2026).** Meta-analysis combines results from separate studies; the chapter emphasizes meaningful comparability, risk of bias, heterogeneity, sensitivity analysis and careful interpretation of random-effects estimates and prediction intervals. https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-10
2. **Cochrane Handbook, Chapter 7.** Risk-of-bias limitations must influence synthesis and interpretation. Precision and bias can trade off; no universal weighting formula for risk of bias is recommended. https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-07
3. **Cochrane Handbook, Chapter 13.** Missing evidence and selective non-reporting can bias synthesis. Funnel-plot asymmetry tests have assumptions and are inapplicable or unreliable in many small evidence sets. https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-13
4. **Cochrane Handbook, Chapter 24.** Non-randomized studies require explicit consideration of confounding, residual confounding and methodological diversity. https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-24
5. **ROBIS.** A structured tool for assessing risk of bias in systematic reviews, including eligibility, identification/selection, data collection/appraisal, synthesis and findings. https://www.bristol.ac.uk/population-health-sciences/projects/robis/robis-tool/
6. **GRADE Handbook / GRADE Book.** Certainty is assessed for a body of evidence and specific outcome, considering risk of bias, inconsistency, indirectness, imprecision and dissemination/publication bias; judgments must be justified and context-sensitive. https://book.gradepro.org/guideline/overview-of-the-grade-approach
7. **WHO guidance on evidence (2025).** Explains evidence synthesis and certainty judgments, including risk of bias, inconsistency, indirectness, imprecision and publication bias. https://tbksp.who.int/sites/default/files/2025-04/9789240103627-eng.pdf
8. **Cochrane methods guidance on synthesis standards.** Meaningful synthesis requires sufficient similarity and explicit assessment of between-study variation; simple I² or Q thresholds must not replace interpretation. https://www.cochrane.org/authors/handbooks-and-manuals/mecir-manual/standards-conduct-new-cochrane-intervention-reviews-c1-c75/performing-review-c24-c75/synthesizing-results-included-studies-c61-c73

These are methodological sources, not universal laws. GRADE was developed primarily for healthcare evidence and must not be mechanically imposed on engineering, biology, social science or formal research. ROBIS assesses systematic-review processes, not the truth of every included primary study. A funnel plot cannot prove publication bias. A pooled mean may be meaningless if studies estimate different constructs or target populations. Model choice cannot repair biased or incomparable source studies.

## 3. Scope and non-goals

### 3.1 In scope
- systematic and scoping evidence retrieval;
- review-question and eligibility criteria;
- search strategy versioning and search coverage;
- deduplication and study-family identity;
- full-text eligibility and exclusion reasons;
- extraction provenance and correction history;
- evidence-to-claim traceability;
- construct/measurement equivalence;
- population, context and intervention alignment;
- primary-study risk of bias and review-process risk of bias;
- study-result dependency and cohort overlap;
- narrative synthesis and evidence mapping;
- quantitative meta-analysis where meaningful;
- fixed-effect, random-effects and multilevel models;
- heterogeneity and prediction interval reporting;
- subgroup and meta-regression safeguards;
- sensitivity and influence analyses;
- missing-evidence and publication-bias assessment;
- certainty-of-evidence judgments;
- conflicting evidence and alternative explanations;
- knowledge-gap detection and next-study proposals.

### 3.2 Out of scope
- automatic declaration that the majority view is true;
- universal scalar ranking of scientific sources;
- automatic pooling of all studies sharing keywords;
- automatic exclusion of studies because they disagree with a preferred conclusion;
- treating p-values, journal prestige, citation counts or sample size as stand-alone evidence quality;
- treating a pooled estimate as a causal effect without causal identification;
- replacing AL-050 evidence records or AL-131 hypothesis lifecycle;
- replacing AL-272-39 primary-study design and preregistration;
- automatically promoting synthesized conclusions into canonical world knowledge;
- generating or modifying executable algorithms without the relevant review and approval process.

## 4. Canonical ownership and routing

AL-272-40 owns evidence-synthesis workflow contracts, study-comparability assessment, synthesis eligibility, synthesis-model selection, cross-study heterogeneity interpretation, evidence-body certainty assessment and synthesis-report construction.

It consumes:
- immutable source and extraction provenance from AL-050;
- applicability and authority from AL-071;
- uncertainty representations from AL-107;
- entities, contexts and relations from AL-113;
- construct validity and measurement comparability from AL-210;
- alternative explanations and latent common causes from AL-122;
- discrepancy diagnosis from AL-130;
- hypothesis lifecycle from AL-131;
- causal estimands and identification assumptions from AL-272-38;
- study design, preregistration, deviations and primary results from AL-272-39.

It does not create a second evidence registry, hypothesis registry, world model, source database or competency registry. A synthesis is a versioned projection over canonical evidence, with explicit links to source records.

## 5. Evidence synthesis object

A synthesis object is versioned:

**ES = (id, Q, P, C, S, X, M, U, R, V)**

Where:
- id — immutable synthesis identity;
- Q — review question and intended inference;
- P — protocol, eligibility and search plan;
- C — candidate source/study corpus;
- S — resolved study families and included study reports;
- X — extracted result records and transformations;
- M — comparability, risk-of-bias and dependency model;
- U — synthesis methods and uncertainty;
- R — result interpretation, limitations and recommendations;
- V — immutable version and provenance lineage.

Every result is bound to the exact review question, protocol, search snapshot, included studies, extraction revision, model specification, software version and analysis output.

## 6. Review-question and evidence-target formalization

Before searching, define:
- phenomenon or claim;
- target population/system;
- exposure/intervention/process;
- comparator/reference condition;
- outcome/construct;
- time horizon;
- context/environment;
- target estimand or knowledge claim;
- eligible study designs and evidence types;
- intended use and decision relevance;
- exclusion boundaries.

Use PICO or another domain-appropriate structure only when it fits. For engineering research, fields may include machine type, material, geometry, load, speed, environment, measurement protocol and operating regime. For theoretical work, the target may be a formal proposition, proof family or model class.

A synthesis must not collapse distinct questions merely because they share vocabulary.

## 7. Search and retrieval coverage

Record:
- databases, repositories, registries and source collections;
- exact search strings and syntax;
- search dates and time zones;
- date/language/document-type restrictions;
- citation chasing and related-work methods;
- grey literature, theses, preprints, standards, patents and technical reports where relevant;
- author/contact requests if made;
- unavailable full texts;
- search errors, access failures and known coverage gaps.

Searches are reproducible, versioned and updateable. A new search does not silently overwrite an earlier corpus. Distinguish no result found from source not accessible, source not indexed and search not performed.

## 8. Source, report, study and cohort identity

Distinguish:
- source item/publication;
- report/version;
- study or experiment;
- cohort/sample;
- dataset;
- outcome-specific result;
- independent replication;
- secondary analysis;
- preprint and peer-reviewed version.

One study may have multiple reports. One report may contain multiple studies. Multiple papers may reuse the same participants or experimental runs. A dataset can appear in several derivative analyses.

Resolve identities using explicit identifiers, authors, sites, dates, recruitment windows, sample sizes, intervention details, dataset hashes and stated cohort links. Identity resolution can be uncertain; preserve candidate links and confidence evidence rather than forcing a merge.

Detect overlap at participant, site, time-window, machine/test-run and dataset levels where information allows. Overlapping records are not independent replications and must not be counted as independent samples in a pooled estimate.

## 9. Eligibility and screening

Apply predeclared inclusion/exclusion criteria to title/abstract and full text. Preserve:
- decision and reason;
- reviewer/agent identity;
- evidence span supporting the decision;
- uncertainty and disagreement;
- adjudication record;
- protocol revision used.

If criteria change, create a protocol amendment and identify whether results were inspected. Do not silently rewrite eligibility criteria to fit a preferred result.

Automated screening may prioritize records but cannot invent full-text evidence or claim human review occurred. Unresolved screening cases remain unresolved.

## 10. Extraction and transformation provenance

Each extracted field stores:
- source/report ID and version;
- page/table/figure/paragraph location;
- exact raw value and unit;
- normalized value and unit;
- extraction method and software version;
- transformation formula and inputs;
- reviewer/verification status;
- missing/ambiguous status;
- correction history.

Never overwrite raw extracted values with normalized values. Derived standard errors, variances, effect sizes, confidence intervals, event counts or unit conversions must retain formulas and source inputs. Extraction uncertainty propagates into synthesis uncertainty where material.

## 11. Construct and result comparability

Before pooling, evaluate whether studies estimate the same or a defensibly related quantity.

Compare:
- construct definition;
- operationalization;
- measurement instrument and calibration;
- outcome direction and coding;
- time point and follow-up;
- population/system;
- intervention/exposure;
- comparator;
- context/environment;
- design and assignment;
- estimand;
- adjustment set;
- unit of analysis;
- effect measure and scale.

Classifications:
- DIRECTLY_COMPARABLE;
- COMPARABLE_AFTER_DECLARED_TRANSFORMATION;
- PARTIALLY_COMPARABLE_STRATIFY;
- CONCEPTUALLY_RELATED_NARRATIVE_ONLY;
- INCOMPARABLE;
- COMPARABILITY_UNKNOWN.

Do not infer measurement equivalence from similar names. Construct validity routes to AL-210. Unit conversion is not construct equivalence. A standardized effect size does not make conceptually different outcomes interchangeable.

## 12. Risk of bias and study limitations

Assess relevant domains by study design and outcome:
- selection and allocation;
- confounding and residual confounding;
- deviations from intended intervention;
- missing data and attrition;
- measurement and outcome assessment;
- selective outcome/reporting;
- analysis flexibility;
- temporal or site-specific biases;
- researcher/observer influence;
- conflicts of interest and funding where relevant.

Risk-of-bias judgments are domain-specific, result-specific and justified by source evidence. Do not create a universal numeric bias score unless a validated domain-specific method explicitly defines it. Do not assume that a larger study is less biased.

Review-process risk of bias is distinct from primary-study risk of bias. ROBIS-like assessment examines eligibility, search/selection, extraction/appraisal, synthesis and interpretation; it does not replace appraisal of primary studies.

## 13. Evidence dependency and overlap

Build a dependency graph:
- publication/report → study;
- study → cohort/sample;
- study → dataset;
- result → participants/experimental units;
- result → outcome/timepoint;
- secondary analysis → parent dataset;
- replication → target study/claim.

For every quantitative synthesis, identify whether effect estimates share participants, controls, test runs, sites or repeated measurements. Shared control groups and multi-arm studies require appropriate covariance or split-group handling. Repeated outcomes from the same sample are not independent observations.

If dependency cannot be resolved, classify independence as UNKNOWN and run conservative sensitivity analyses or do not pool. Never inflate effective sample size by counting duplicate reports or shared samples multiple times.

## 14. Synthesis method selection

Choose among:
- structured narrative synthesis;
- evidence map;
- vote-counting of direction only as a limited descriptive aid, never as effect synthesis;
- single-study structured report;
- pairwise meta-analysis;
- multivariate/multilevel meta-analysis;
- network meta-analysis;
- individual participant data synthesis;
- qualitative thematic/meta-synthesis;
- mechanistic synthesis;
- formal proof/result synthesis;
- no synthesis due to incompatibility or insufficient data.

The selection record states target question, assumptions, comparability, dependencies, data availability, limitations and rejected alternatives.

A systematic review need not contain a meta-analysis. No pooled estimate is preferable to a misleading pooled estimate.

## 15. Effect measures and transformations

Define outcome-specific effect measure:
- mean difference;
- standardized mean difference;
- risk ratio;
- odds ratio;
- risk difference;
- hazard ratio;
- rate ratio;
- correlation/Fisher z;
- regression coefficient;
- standardized engineering/physical parameter;
- domain-specific estimand.

Record scale, direction, reference category, baseline, unit and time horizon. Transformations must be mathematically valid and retain covariance/variance assumptions. Avoid combining adjusted and unadjusted estimates without explicit rationale. Do not combine incompatible estimands merely because they can be expressed numerically.

## 16. Fixed-effect, random-effects and hierarchical models

Model selection is driven by the estimand and data-generating assumptions, not by a routine rule or heterogeneity test alone.

Distinguish:
- common-effect model: one common underlying effect is assumed for the defined evidence set;
- random-effects model: study-specific effects are modeled as a distribution;
- multilevel model: nested or crossed dependence (e.g. multiple outcomes, sites, cohorts) is represented;
- multivariate model: correlated outcomes/effect estimates are represented;
- robust variance methods: used only when assumptions and number of independent clusters support them.

Record:
- likelihood and effect distribution;
- within-study variance;
- between-study variance;
- estimator for heterogeneity;
- small-sample correction;
- covariance assumptions;
- prior distributions if Bayesian;
- convergence and diagnostics;
- model version and numerical tolerances.

A random-effects mean is not a universal effect for every context. It describes the center of the modeled distribution. Report between-study spread and, where justified, prediction intervals. With few studies, heterogeneity estimates and prediction intervals may be highly unstable.

## 17. Heterogeneity decomposition and interpretation

Distinguish:
- clinical/domain heterogeneity;
- methodological heterogeneity;
- measurement heterogeneity;
- statistical heterogeneity;
- population heterogeneity;
- context/regime heterogeneity;
- construct/estimand heterogeneity;
- unexplained heterogeneity.

I², Q and Tau² are descriptive/model-dependent quantities, not universal thresholds for deciding truth or whether to pool. Examine effect direction, magnitude, uncertainty, study design, outcome definitions and plausible mechanisms.

When heterogeneity is material:
1. verify extraction and unit-of-analysis correctness;
2. inspect study-level estimates and intervals;
3. examine predeclared effect modifiers;
4. assess methodological bias patterns;
5. assess population/context/measurement differences;
6. perform justified sensitivity analyses;
7. consider stratified synthesis or narrative-only reporting;
8. retain unexplained heterogeneity explicitly.

## 18. Subgroups and meta-regression

Subgroup and meta-regression hypotheses should be prespecified where possible. Record:
- effect modifier and causal/theoretical rationale;
- unit of analysis;
- number of studies and independent clusters;
- within-study versus between-study information;
- multiplicity and model complexity;
- ecological bias risk;
- missing moderator data;
- model diagnostics;
- exploratory/confirmatory status.

Study-level associations cannot automatically establish individual-level mechanisms. Meta-regression is vulnerable to confounding, ecological fallacy, sparse data and multiple testing. Post-hoc subgroup discoveries generate hypotheses; they do not become confirmed explanations merely because a regression coefficient is significant.

## 19. Sensitivity, influence and robustness

Perform declared analyses when data permit:
- exclude high-risk-of-bias studies;
- alternative defensible effect measures;
- alternative heterogeneity estimators;
- alternative correlation assumptions;
- leave-one-study-out;
- influence diagnostics;
- exclude uncertain overlapping cohorts;
- alternative missing-data assumptions;
- alternative population/context strata;
- adjusted versus unadjusted estimates;
- alternative extraction decisions;
- model specification sensitivity.

Report how conclusions change, not just whether a p-value crosses a threshold. A sensitivity analysis does not prove which model is correct. If results depend strongly on one study or modeling decision, this dependence is a central finding.

## 20. Missing evidence and dissemination bias

Search for:
- unpublished studies;
- registered but unreported studies;
- conference abstracts;
- dissertations and theses;
- technical reports;
- regulatory/standards documents;
- preprints;
- negative/null-result repositories;
- duplicate and selectively reported outcomes.

Assess selective non-reporting of studies and results. Funnel asymmetry can arise from publication bias, small-study effects, heterogeneity, methodological differences or chance. Tests of asymmetry require adequate study numbers and suitable assumptions; they are not a detector that proves publication bias. Absence of funnel asymmetry does not prove absence of missing evidence.

Preserve search coverage limitations and unavailable sources. Do not treat absence of located evidence as evidence that no study exists.

## 21. Certainty of the evidence body

Assess certainty for each outcome/claim and target scope, not as one grade for an entire topic.

Potential dimensions:
- risk of bias;
- inconsistency;
- indirectness/applicability;
- imprecision;
- publication/dissemination bias;
- coherence with causal/mechanistic knowledge;
- measurement validity;
- replication and robustness;
- source independence and data overlap.

GRADE may be used as a domain-specific framework where applicable, especially health/intervention questions. Do not automatically apply its initial study-design hierarchy to all engineering, biological, social or theoretical knowledge. For other domains, use a transparent domain-specific assessment with the same discipline: explicit criteria, justifications, uncertainty and applicability.

Avoid adding domain ratings as if they were independent numeric penalties. A single underlying problem may appear in multiple domains; double-counting must be prevented. Any overall certainty label is accompanied by domain judgments and reasons.

## 22. Conflicting findings and alternative explanations

When studies disagree:
- verify identity, extraction and unit conversions;
- check overlap and non-independence;
- compare population, context, measurement and estimand;
- compare design, confounding and analysis choices;
- assess effect modification and regime changes;
- evaluate selective reporting;
- compare causal/mechanistic explanations through AL-122 and AL-272-38;
- determine whether disagreement is expected from different target conditions;
- preserve unresolved contradictions.

Do not resolve conflict by majority vote, journal prestige, citation count, publication date alone or arbitrary source ranking. A single well-designed, directly applicable study may be more informative for a specific question than many indirect studies, but its limits must remain explicit.

## 23. Evidence maps and narrative synthesis

For each claim, map:
- supporting studies/results;
- contradicting studies/results;
- neutral/inconclusive results;
- source and study independence;
- risk-of-bias domains;
- applicability;
- methods and constructs;
- uncertainty and missing evidence;
- unresolved questions.

Narrative synthesis must use structured comparisons, not selective storytelling. Distinguish evidence quantity from evidence certainty. A large number of low-quality or dependent studies does not automatically outweigh a smaller set of robust, independent and directly applicable studies.

## 24. Knowledge integration and world-model proposals

A synthesis result creates a proposed evidence-backed claim package:
- proposition and scope;
- outcome/construct;
- target population/context;
- supporting and contradicting evidence;
- source lineage;
- synthesis method;
- assumptions and uncertainty;
- applicability restrictions;
- confidence/certainty rationale;
- alternative explanations;
- unresolved conflicts;
- date and version.

Route:
- evidence records and lineage → AL-050;
- hypothesis support/challenge → AL-131;
- world-model proposal → AL-113;
- construct/measurement issues → AL-210;
- causal interpretation → AL-272-38;
- uncertainty → AL-107.

No automatic fact promotion, deletion of conflicting claims, algorithm promotion or runtime activation.

## 25. Next-study and information-gap planning

Identify which uncertainty most limits the conclusion:
- missing population/context;
- missing outcome or measurement;
- insufficient precision;
- unresolved mechanism;
- high risk of bias;
- study dependence/overlap;
- missing negative evidence;
- unexplained heterogeneity;
- absent independent replication.

Generate study proposals that discriminate explanations or fill coverage gaps. Route design to AL-272-39, causal identification to AL-272-38, task planning to AL-272-34 and resource allocation to AL-272-35. Do not automatically launch studies.

## 26. Procedures

### AL272-40-01 — Review-question formalization
Bind claim, population/system, context, outcome and intended inference.

### AL272-40-02 — Evidence-source strategy construction
Select databases, repositories and grey-literature sources with explicit coverage rationale.

### AL272-40-03 — Search protocol versioning
Preserve exact query, date, filters, syntax and search results snapshot.

### AL272-40-04 — Search coverage assessment
Identify inaccessible sources, language restrictions and collection gaps.

### AL272-40-05 — Source/report/study identity resolution
Distinguish publication records, reports, experiments, cohorts and datasets.

### AL272-40-06 — Duplicate and version detection
Link preprints, journal versions, corrections and duplicate reports.

### AL272-40-07 — Study-family and cohort-overlap detection
Identify shared participants, controls, sites, test runs and datasets.

### AL272-40-08 — Eligibility screening
Apply immutable inclusion/exclusion criteria with evidence spans.

### AL272-40-09 — Screening disagreement adjudication
Preserve conflicting reviewer decisions and resolution provenance.

### AL272-40-10 — Extraction schema construction
Define result fields, units, constructs and missingness codes.

### AL272-40-11 — Provenance-bound data extraction
Bind every extracted value to exact source location and version.

### AL272-40-12 — Extraction verification and correction
Retain raw value, corrected value, reason and reviewer lineage.

### AL272-40-13 — Construct and measurement comparability assessment
Evaluate whether nominally similar outcomes measure the same construct.

### AL272-40-14 — Population/context applicability mapping
Compare study settings with the target domain and use case.

### AL272-40-15 — Estimand and effect-measure harmonization
Verify that study estimates address a compatible quantity.

### AL272-40-16 — Risk-of-bias assessment
Evaluate design-specific, outcome-specific and result-specific limitations.

### AL272-40-17 — Review-process bias assessment
Assess search, selection, extraction, synthesis and interpretation process.

### AL272-40-18 — Evidence dependency graph construction
Represent study/report/cohort/dataset/result dependencies.

### AL272-40-19 — Non-independent estimate detection
Identify shared controls, repeated measures and duplicate samples.

### AL272-40-20 — Synthesis eligibility decision
Choose quantitative pooling, stratified pooling, narrative synthesis or no synthesis.

### AL272-40-21 — Synthesis model selection
Select common-effect, random-effects, multilevel or other suitable model.

### AL272-40-22 — Effect-size transformation validation
Verify formulas, units, direction, variance and covariance assumptions.

### AL272-40-23 — Heterogeneity estimation and interpretation
Assess between-study variation without simplistic threshold rules.

### AL272-40-24 — Prediction-interval construction
Estimate and qualify the distribution of effects in comparable future settings where justified.

### AL272-40-25 — Subgroup hypothesis validation
Separate prespecified effect modifiers from post-hoc discoveries.

### AL272-40-26 — Meta-regression safeguards
Check ecological bias, sparse data, multiplicity and study-level confounding.

### AL272-40-27 — Sensitivity and influence analysis
Evaluate dependence on studies, assumptions, extraction and model decisions.

### AL272-40-28 — Missing-evidence assessment
Search for unpublished, unreported, inaccessible and selectively omitted findings.

### AL272-40-29 — Funnel-asymmetry applicability check
Determine whether visual/statistical asymmetry assessment is justified.

### AL272-40-30 — Certainty-of-evidence assessment
Evaluate certainty per outcome and target scope with explicit domain rationale.

### AL272-40-31 — Double-counting of bias concerns prevention
Detect overlapping reasons across certainty domains and avoid duplicate downgrading.

### AL272-40-32 — Conflicting-result diagnosis
Compare methods, constructs, populations, estimands, context and alternative explanations.

### AL272-40-33 — Evidence-map construction
Link claims to supporting, contradicting, neutral and missing evidence.

### AL272-40-34 — Narrative synthesis construction
Produce structured, balanced comparisons without selective interpretation.

### AL272-40-35 — Evidence-body claim package generation
Create scoped claim proposal with complete source and analysis lineage.

### AL272-40-36 — Canonical knowledge routing
Submit evidence, hypotheses and world-model proposals to canonical owners.

### AL272-40-37 — Next-study information-gap generation
Identify which new evidence would most reduce material uncertainty.

### AL272-40-38 — Synthesis reproducibility package
Bind protocol, searches, extraction, code, dependencies, data and outputs.

### AL272-40-39 — Review update and living synthesis
Add new studies as immutable revisions and preserve historical conclusions.

### AL272-40-40 — Synthesis closure and limitations report
State what is known, uncertain, conflicting, missing and not inferable.

## 27. Invariants

1. Every synthesis has immutable identity and version.
2. Review question is explicit.
3. Intended inference is explicit.
4. Target population/system and context are explicit.
5. Outcome/construct is explicit.
6. Eligibility criteria are versioned.
7. Search strings and dates are preserved.
8. Search coverage gaps are disclosed.
9. No-result is distinct from inaccessible source.
10. Source item is distinct from report.
11. Report is distinct from study.
12. Study is distinct from cohort/dataset.
13. Duplicate reports are not independent studies.
14. Shared samples are not independent replications.
15. Study-family identity uncertainty is preserved.
16. Eligibility decisions have source evidence.
17. Exclusion reasons are retained.
18. Protocol amendments preserve prior revisions.
19. Extracted values retain exact source location.
20. Raw values are never overwritten by normalized values.
21. Transformations retain formula and inputs.
22. Units and outcome direction are explicit.
23. Construct similarity is not inferred from matching labels.
24. Measurement equivalence is separately assessed.
25. Population/context applicability is explicit.
26. Estimand compatibility is checked before pooling.
27. Adjusted and unadjusted estimates are not silently mixed.
28. Risk of bias is assessed by relevant design and result.
29. Review-process bias is distinct from primary-study bias.
30. No universal numeric risk-of-bias score is invented.
31. Sample size is not a stand-alone quality measure.
32. Citation count and journal prestige are not stand-alone evidence weights.
33. Cohort overlap is checked before quantitative pooling.
34. Shared control groups are handled with covariance-aware methods.
35. Repeated outcomes are not treated as independent.
36. Unknown dependence blocks naive independence assumptions.
37. Synthesis method is justified.
38. Narrative-only synthesis is permitted.
39. No meta-analysis is preferable to misleading pooling.
40. Effect measure matches estimand.
41. Transformations preserve uncertainty and covariance assumptions.
42. Model choice follows explicit assumptions.
43. Common-effect and random-effects interpretations are distinct.
44. Random-effects mean is not a universal context-specific effect.
45. Between-study variation is reported where estimable.
46. Prediction intervals are qualified by model assumptions and study count.
47. Heterogeneity statistics are not universal decision thresholds.
48. Clinical/domain heterogeneity is distinct from statistical heterogeneity.
49. Methodological diversity is considered.
50. Extraction errors are checked when heterogeneity is surprising.
51. Subgroup hypotheses are labelled prespecified or exploratory.
52. Meta-regression does not establish individual-level causality.
53. Sparse study counts limit moderator inference.
54. Multiplicity and model complexity are disclosed.
55. Post-hoc moderator findings generate hypotheses only.
56. Sensitivity analyses report conclusion changes.
57. Leave-one-out analysis is not proof of robustness.
58. Influence of single studies is disclosed.
59. Missing evidence is actively considered.
60. Funnel asymmetry is not equated with publication bias.
61. Funnel tests require suitable study numbers and assumptions.
62. No asymmetry does not prove no publication bias.
63. Inaccessible studies are not treated as nonexistent.
64. Certainty is assessed per outcome/claim and target scope.
65. GRADE is not mechanically imposed outside suitable domains.
66. Domain-specific certainty framework states its criteria.
67. Certainty judgments include reasons and evidence spans.
68. Overlapping bias concerns are not double-counted.
69. Contradictory findings are preserved.
70. Majority vote does not resolve scientific disagreement.
71. One directly applicable study may be more informative than many indirect studies.
72. Evidence quantity is distinct from evidence certainty.
73. Narrative synthesis is balanced and structured.
74. Supporting and contradicting evidence are both represented.
75. Alternative explanations are routed to AL-122 and AL-272-38.
76. Causal claims require causal identification.
77. A pooled association is not automatically causal.
78. Evidence claims retain complete AL-050 lineage.
79. Hypothesis status routes through AL-131.
80. World-model changes route through AL-113.
81. Construct validity routes through AL-210.
82. Uncertainty routes through AL-107.
83. No canonical fact is automatically promoted.
84. No conflicting claim is silently deleted.
85. New evidence creates a new synthesis revision.
86. Previous synthesis outputs remain retrievable.
87. Reproducibility package binds exact code and data transformations.
88. A synthesis conclusion is scoped to its target.
89. Missing and unresolved evidence is explicitly listed.
90. Every final report distinguishes known, inferred, assumed, uncertain, conflicting and not identifiable.

## 28. Acceptance criteria

- Search, eligibility, extraction and analysis are reproducible from immutable protocol revisions.
- Study, report, cohort and dataset identity are not conflated.
- Duplicate reports and overlapping samples cannot inflate independent evidence.
- Quantitative pooling is blocked when constructs, estimands or dependencies are incompatible or unresolved.
- Risk-of-bias and review-process limitations are explicit.
- Heterogeneity, prediction intervals and model assumptions are interpreted rather than thresholded mechanically.
- Publication-bias diagnostics state applicability limits.
- Certainty judgments are outcome-specific, scoped and justified.
- Contradictions and null findings remain visible.
- Canonical ownership and provenance are preserved.
- EXP-164 must be executed before implementation is described as validated.

## 29. Open implementation questions

1. Which AL-050 records already model source/report/study/result lineage?
2. Which canonical IDs can represent cohorts, participants, test runs and shared datasets without new parallel registries?
3. Which existing extraction and transformation ledger can be reused?
4. Which units/dimensions ontology is canonical?
5. Which statistical libraries are already available and license-compatible?
6. Which deterministic methods support multilevel and multivariate meta-analysis on CPU-only hardware?
7. How are covariance matrices and shared-control designs represented?
8. Which evidence-review schema exists for eligibility and reviewer disagreement?
9. How are review protocol versions and search snapshots stored?
10. Which GRADE/ROBIS-like assessments are already represented, and how can domain-specific frameworks be plugged in without imposing healthcare-specific assumptions?
11. How are living reviews updated while preserving historical snapshots?
12. Which file formats should hold reproducibility manifests and extracted data?

Inspect current schemas and contracts before adding tables, registries, migrations or duplicate lifecycle state.

## 30. References

- Cochrane Handbook v6.5.1 (2026), Chapter 10: https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-10
- Cochrane Handbook, Chapter 7: https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-07
- Cochrane Handbook, Chapter 13: https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-13
- Cochrane Handbook, Chapter 24: https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-24
- ROBIS tool, University of Bristol: https://www.bristol.ac.uk/population-health-sciences/projects/robis/robis-tool/
- GRADE Book, Overview: https://book.gradepro.org/guideline/overview-of-the-grade-approach
- WHO (2025), Guidance on evidence: https://tbksp.who.int/sites/default/files/2025-04/9789240103627-eng.pdf
- Cochrane MECIR synthesis standards: https://www.cochrane.org/authors/handbooks-and-manuals/mecir-manual/standards-conduct-new-cochrane-intervention-reviews-c1-c75/performing-review-c24-c75/synthesizing-results-included-studies-c61-c73

These sources establish useful methods and limitations; they do not justify a universal cross-domain evidence score or automatic knowledge promotion.
