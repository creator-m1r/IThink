# AL-AR04-272-49 — Information Theory, Entropy, Information Gain and Optimal Information Acquisition

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-050, AL-071, AL-073, AL-107, AL-113, AL-121, AL-131, AL-272-27–48  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT_RUN

## 1. Purpose

Define a governed capability for representing information-bearing variables, quantifying uncertainty and statistical dependence under explicit models, estimating expected information gain from candidate observations, and selecting bounded information-acquisition actions.

The algorithm answers:
- What exact uncertainty or question is being addressed?
- Which variables, hypotheses, parameters, models or decisions are uncertain?
- What does a proposed observation distinguish?
- What outcomes are possible under each candidate explanation?
- How much uncertainty reduction is expected under the declared predictive model?
- Which costs, risks, delays, dependencies and authority constraints apply?
- Would the information plausibly change a decision, experiment, model, plan or next query?
- When is further acquisition no longer justified, or when must the system abstain?

Information-theoretic quantities are descriptive/statistical functionals relative to specified probability models and representations. They do not independently establish truth, causality, semantic understanding, importance, novelty, or decision value.

## 2. Research basis

### 2.1 Information measures
Shannon (1948), *A Mathematical Theory of Communication*, established entropy and information measures for communication systems. https://doi.org/10.1002/j.1538-7305.1948.tb01338.x

Cover & Thomas, *Elements of Information Theory*, 2nd edition, provides foundations for entropy, conditional entropy, mutual information, relative entropy, data processing and coding limits. https://onlinelibrary.wiley.com/doi/book/10.1002/047174882X

Verdú (2019), *Empirical Estimation of Information Measures: A Literature Guide*, surveys estimation of entropy, differential entropy, relative entropy and mutual information, emphasizing the nontrivial estimation problem. https://doi.org/10.3390/e21080720

### 2.2 Active learning and experimental design
Lindley (1956), *On a Measure of the Information Provided by an Experiment*, formalizes expected information from experiments. https://doi.org/10.1111/j.2517-6161.1956.tb00174.x

Chaloner & Verdinelli (1995), *Bayesian Experimental Design: A Review*, reviews Bayesian design criteria and computational challenges. https://doi.org/10.1214/ss/1177009939

Ryan et al. (2016), *A Review of Modern Computational Algorithms for Bayesian Optimal Design*, discusses computational strategies and tradeoffs. https://doi.org/10.1214/15-STS531

### 2.3 Decision value of information
Jackson et al. (2022), *Value of Information Analysis in Models to Inform Health Policy*, explains expected value of information, uncertainty sensitivity and research prioritization. https://doi.org/10.1146/annurev-statistics-040120-010730

Welton & Thom (2015), *Value of Information: We've Got Speed, What More Do We Need?*, discusses expected value of sample information and computational barriers. https://doi.org/10.1177/0272989X15579164

### 2.4 Caution about information criteria
Overstall (2022), *Properties of Fisher information gain for Bayesian design of experiments*, demonstrates that Fisher-information-based criteria can produce parameter redundancy and non-identifiability in some designs. https://doi.org/10.1016/j.jspi.2021.10.006

### 2.5 Evidence limitations
- Shannon entropy depends on a declared probability distribution and variable representation.
- Differential entropy is coordinate/scale dependent and is not interchangeable with discrete entropy.
- Mutual information measures statistical dependence, not causal influence.
- Mutual information can be difficult to estimate in high-dimensional, sparse or dependent samples.
- Finite-sample estimators can be biased; estimator choice and uncertainty must be reported.
- Expected information gain is conditional on the predictive model and prior. A misspecified model can confidently predict misleading information gain.
- Information gain about a parameter is not automatically information gain about a mechanism, decision or real-world truth.
- Fisher information and local asymptotic approximations can fail under nonregular, weakly identified, boundary or multimodal models.
- Maximizing entropy reduction can favor irrelevant variables unless the target uncertainty is explicitly scoped.
- Maximizing information gain can overvalue expensive, unsafe, privacy-invasive or unauthorized observations.
- A high-value observation may be unavailable, unobservable, unidentifiable, ethically impermissible or physically unsafe.
- Decision value of information depends on the available actions, loss/utility function, decision context and timing; it is not equal to entropy reduction.
- No single scalar information score is universally valid across scientific discovery, engineering decisions, language understanding and safety.

## 3. Scope and non-goals

### In scope
- typed information targets and uncertainty questions;
- entropy, conditional entropy, joint entropy, relative entropy, mutual information and information rates;
- discrete, continuous, mixed, conditional and structured variable semantics;
- probability-model and estimator declarations;
- posterior predictive distributions and expected information gain;
- query, measurement, experiment, literature search and computation candidates;
- active learning and adaptive information acquisition;
- decision-theoretic value of information (VOI), EVSI and expected net benefit;
- information redundancy, complementarity and synergy;
- sequential acquisition and stopping;
- cost, latency, risk, resource and authority constraints;
- calibration, sensitivity, robustness and misspecification analysis;
- data processing, privacy and information leakage boundaries;
- acquisition provenance and reproducibility;
- abstention and unresolved uncertainty;
- resource-aware approximation and acquisition scheduling.

### Out of scope
- replacing AL-107 uncertainty semantics or storage;
- replacing AL-050 provenance;
- replacing AL-272-39 experiment design and authorization;
- replacing AL-272-38 causal identification;
- replacing AL-272-43 hypothesis generation;
- replacing AL-272-40 evidence synthesis;
- replacing AL-272-35 metareasoning and resource allocation;
- replacing AL-272-36 attention selection;
- replacing AL-272-37 prediction and discrepancy learning;
- autonomous physical experiments, data collection from protected systems or external actuation;
- unrestricted collection, surveillance, credential acquisition or privacy boundary bypass;
- treating a scalar entropy or information score as universal truth/importance/quality metric.

## 4. Canonical ownership and routing

AL-272-49 owns:
- information-measure request contracts;
- target-scoped entropy/dependence/information-gain calculations and estimator declarations;
- candidate information-acquisition evaluation;
- expected information gain and VOI comparison reports;
- information redundancy/complementarity analysis;
- acquisition stopping/abstention recommendations;
- reproducibility manifests for information calculations.

Existing owners:
- AL-107 — canonical uncertainty representation and semantics;
- AL-050 — evidence/provenance lifecycle;
- AL-071 — applicability, privacy/authority and permitted-use gates;
- AL-272-35 — metareasoning, resource allocation and stopping policy;
- AL-272-36 — attention and working-memory prioritization;
- AL-272-37 — predictions and predictive distributions;
- AL-272-38 — causal interpretation and intervention identification;
- AL-272-39 — experiment design, preregistration and execution governance;
- AL-272-40 — evidence synthesis and meta-analysis;
- AL-272-41 — semantic graph and entity/relation integration;
- AL-272-42 — formal inference;
- AL-272-43 — alternative hypothesis generation;
- AL-272-44–48 — scientific models, coupled systems and dynamics;
- AL-113 — canonical world-model governance;
- AL-131 — hypothesis lifecycle.

No parallel uncertainty, provenance, source, experiment or canonical knowledge store is created.

## 5. Formal information-acquisition problem

Define an acquisition task:

**IAT = (Q, Z, M, P, A, C, R, T, G, U, V, E)**

Where:
- Q — target question/uncertainty object;
- Z — target variable(s), hypothesis set, parameter, model or decision;
- M — declared probabilistic/predictive model family and revision;
- P — prior/current joint distribution or uncertainty representation;
- A — candidate acquisition actions;
- C — predicted outcome spaces and observation models;
- R — resource costs and constraints;
- T — time horizon, deadline and information freshness;
- G — governance, privacy, safety and authority constraints;
- U — decision utility/loss contract, if decision value is evaluated;
- V — estimator/approximation and validation configuration;
- E — evidence/provenance references.

Task cannot be evaluated if target, model semantics, uncertainty representation or acquisition authority are materially ambiguous. It may return an explicit partial assessment identifying missing prerequisites.

## 6. Information target and question typing

Target types:
- VARIABLE_UNCERTAINTY;
- HYPOTHESIS_DISCRIMINATION;
- PARAMETER_UNCERTAINTY;
- MODEL_CLASS_UNCERTAINTY;
- PREDICTIVE_UNCERTAINTY;
- CAUSAL_STRUCTURE_UNCERTAINTY;
- MECHANISM_UNCERTAINTY;
- ENTITY_IDENTITY_UNCERTAINTY;
- RELATION_UNCERTAINTY;
- MEASUREMENT_UNCERTAINTY;
- DECISION_UNCERTAINTY;
- PLAN_BRANCH_UNCERTAINTY;
- KNOWLEDGE_GAP;
- SOURCE_RELIABILITY_UNCERTAINTY;
- APPLICABILITY_UNCERTAINTY.

Every target defines:
- stable identity and revision;
- question in explicit semantic form;
- scope, population/domain and time;
- candidate states/values or uncertainty representation;
- what counts as resolving or reducing the uncertainty;
- downstream consumer and intended decision, if any;
- dependencies and exclusions;
- source and evidence lineage.

An acquisition cannot silently change its target after observing outcomes. Target changes create a new linked task revision.

## 7. Probability and uncertainty representation contract

Supported representations may include:
- finite categorical distributions;
- discrete distributions;
- continuous densities;
- parametric distributions;
- empirical distributions;
- posterior samples;
- intervals and sets;
- probability bounds;
- credal sets;
- qualitative ordinal uncertainty;
- unresolved/conflicting evidence states.

Do not force interval, set-valued, qualitative or unknown states into an arbitrary probability distribution. If an information measure requires probabilistic semantics, either establish a justified probabilistic model or return NOT_COMPUTABLE_UNDER_CURRENT_REPRESENTATION.

Record:
- probability space and event semantics;
- conditioning information;
- prior source and revision;
- likelihood/observation model;
- dependence assumptions;
- support and boundary behavior;
- missingness mechanism where relevant;
- calibration status;
- approximation and truncation;
- model version and parameterization.

Prior probabilities are assumptions/evidence summaries, not objective truth labels.

## 8. Core information measures

For a discrete random variable X:

**H(X) = -Σₓ p(x) log₂ p(x)**

Conditional entropy:

**H(X|Y) = -Σᵧ p(y) Σₓ p(x|y) log₂ p(x|y)**

Mutual information:

**I(X;Y) = Σₓ,ᵧ p(x,y) log₂[p(x,y)/(p(x)p(y))]**

Relative entropy/KL divergence:

**D_KL(P||Q) = Σₓ P(x) log[P(x)/Q(x)]**

For continuous variables, differential entropy and density-based divergences require explicit measure/coordinate semantics and estimator declarations.

All calculations record logarithm base and units (bits, nats or another explicitly defined unit). A change of base rescales numerical values and must not alter qualitative claims.

KL divergence is asymmetric and may be infinite when support conditions fail. It is not a metric and must not be used as an undirected distance without explicit justification.

Mutual information is symmetric and measures dependence. It does not specify direction, temporal precedence, causal effect or mechanism.

## 9. Joint, conditional and temporal information

Support:
- joint entropy;
- conditional entropy;
- conditional mutual information;
- total correlation/multi-information;
- conditional dependence;
- entropy rate for declared stochastic processes;
- directed information for appropriate temporal/channel models;
- transfer entropy as a predictive dependence measure under declared estimator and conditioning set.

Do not interpret transfer entropy as causal effect without causal identification assumptions and suitable design. Conditioning-set omission, common causes, nonstationarity, finite samples and estimator bias can create misleading values.

Time series tasks declare:
- sampling interval;
- temporal ordering;
- stationarity/regime assumptions;
- lag selection;
- missing observations;
- autocorrelation;
- filtering and preprocessing;
- effective sample-size concerns.

## 10. Estimation and numerical method selection

Estimator families:
- exact enumeration;
- analytic distribution formulas;
- plug-in/frequency estimator;
- Bayesian posterior integration;
- Monte Carlo and quasi-Monte Carlo;
- k-nearest-neighbor estimators;
- kernel density approaches;
- parametric estimation;
- variational bounds;
- neural estimators, only as explicitly labeled approximations;
- permutation/null estimators;
- bootstrap or other uncertainty assessment.

Selection depends on:
- variable type and dimension;
- sample size and dependence;
- support sparsity;
- continuity/smoothness;
- distribution tails;
- computational budget;
- estimator bias/variance;
- known failure regimes.

Every estimate records:
- estimator identity/version;
- preprocessing;
- hyperparameters;
- sample count/effective sample size;
- random seed or deterministic procedure;
- convergence diagnostics;
- bias correction;
- confidence/credible interval or other uncertainty;
- sensitivity to estimator choice;
- approximation error where known.

No estimator is selected solely because it returns a finite number.

## 11. Expected information gain

For target hypothesis/state H and candidate action a with future observation D:

**EIG(a) = H(H|K) − E_{D|a,K}[H(H|K,D,a)]**

Equivalently, under the declared joint predictive model:

**EIG(a) = I(H;D|a,K)**

Where K is current information state.

Evaluation stages:
1. Bind target and current evidence snapshot.
2. Enumerate candidate action and outcome space.
3. Validate predictive distribution P(D|a,K).
4. Generate or integrate possible outcomes.
5. Update target uncertainty for each outcome.
6. Calculate posterior target measure.
7. Average by predictive outcome probabilities.
8. Compare against prior uncertainty using the same target and representation.
9. Estimate numerical error and model sensitivity.
10. Preserve outcome-specific posterior changes, not only mean score.

For a finite candidate hypothesis set, calculate exact sums where feasible. For continuous/high-dimensional targets, use bounded integration/sampling and report convergence/error.

Expected information gain is nonnegative under a consistent exact probability model; estimated Monte Carlo differences can appear negative within numerical error and must be diagnosed rather than silently clamped.

A realized observation may increase uncertainty or reveal conflict. That does not contradict nonnegative expected information gain.

## 12. Decision-theoretic value of information

Information gain and decision value are separate outputs.

Given actions d, state θ, loss L(d,θ), current information K and candidate experiment a:

- current Bayes risk: minimum expected loss using K;
- post-observation Bayes risk: expected minimum loss after observing D;
- expected value of sample information: expected reduction in decision loss;
- expected net benefit: decision value less acquisition and opportunity costs.

A general representation:

**EVSI(a) = R(K) − E_{D|a,K}[R(K,D)]**

**ENBS(a) = EVSI(a) − Cost(a)**

The exact sign convention and utility/loss scale must be declared.

Decision value depends on:
- feasible action set;
- loss/utility function;
- decision-maker and affected parties;
- time horizon and discounting, where justified;
- acquisition cost and delay;
- opportunity cost;
- irreversibility;
- risk and safety constraints.

If information cannot change any feasible decision under the declared model, its decision value may be zero even when entropy reduction is positive. It may still have scientific or future option value, which must be represented separately.

Never invent a utility function or silently monetize ethical, privacy or safety impacts.

## 13. Candidate acquisition action types

- LITERATURE_SEARCH;
- SOURCE_RETRIEVAL;
- DOCUMENT_INSPECTION;
- DATABASE_QUERY;
- SENSOR_MEASUREMENT;
- PASSIVE_OBSERVATION;
- SIMULATION;
- COMPUTATIONAL_ANALYSIS;
- HUMAN_QUESTION;
- EXPERIMENT_PROPOSAL;
- CONTROLLED_TEST_PROPOSAL;
- MODEL_COMPARISON;
- INDEPENDENT_REPLICATION_PROPOSAL;
- DATA_QUALITY_AUDIT;
- CALIBRATION_CHECK;
- NO_ACQUISITION / ABSTAIN.

Each action declares:
- exact information target;
- predicted outcomes;
- observation likelihood;
- required access and permissions;
- cost, time, compute and storage;
- privacy/security/safety classification;
- reversibility;
- external side effects;
- data retention requirements;
- provenance and expected quality;
- fallback and failure states.

An experiment proposal is not an experiment authorization. A measurement candidate is not permission to access a sensor or system.

## 14. Information redundancy, complementarity and synergy

Evaluate whether candidate sources/actions:
- duplicate already available information;
- provide conditionally redundant information;
- provide complementary information;
- reveal interactions not visible from isolated sources;
- share common bias or provenance;
- depend on the same measurement process;
- create correlated errors.

For sources A and B relative to target H, compare I(H;A), I(H;B), I(H;A,B), and conditional terms under a declared model.

Do not assume independent evidence because sources are separately published or separately stored. Shared datasets, common instruments, shared authorship, copied claims and common upstream sources can induce dependence.

Information synergy is target- and model-dependent; no universal additive decomposition is assumed.

## 15. Information quality and epistemic safeguards

Information quantity does not establish:
- truth;
- source reliability;
- measurement validity;
- causal identification;
- semantic correctness;
- relevance to user intent;
- novelty relative to scientific literature;
- applicability to target domain.

Quality dimensions remain separately represented:
- provenance completeness;
- source authority and independence;
- measurement validity;
- construct validity;
- calibration;
- bias and missingness;
- temporal freshness;
- population/domain match;
- uncertainty;
- replication;
- contradiction status.

Route these dimensions to canonical owners. Do not fold them into entropy or a single opaque confidence score.

## 16. Adaptive and sequential information acquisition

Sequential acquisition:
1. Snapshot current knowledge and target.
2. Generate permitted candidates.
3. Estimate expected information and decision value.
4. Apply governance and resource constraints.
5. Select a bounded proposal.
6. Obtain required human/system authorization.
7. Receive observation through an authorized pathway.
8. Validate source, measurement and data integrity.
9. Update the uncertainty representation through AL-107 governance.
10. Recompute target-scoped acquisition options.
11. Record whether the result changed the next action.
12. Stop, continue, defer or abstain with explicit rationale.

Stopping conditions may include:
- expected net benefit below declared threshold;
- no feasible action with positive justified value;
- target uncertainty sufficiently resolved for stated purpose;
- deadline or resource budget reached;
- evidence model invalidated;
- risk/authority barrier;
- diminishing returns;
- no decision-relevant change expected;
- unresolved model misspecification.

Stopping is task-specific. It does not mean global knowledge completeness.

## 17. Exploration versus exploitation

Distinguish:
- exploration: acquisition to improve knowledge/model understanding;
- exploitation: use of current knowledge for a declared task;
- dual-purpose action: both, with separate expected values.

Do not assume curiosity maximization is always optimal. Exploration may be costly, risky or distracting. Conversely, immediate decision utility may undervalue foundational scientific knowledge. Maintain separate scientific information value and decision value rather than collapsing them without a declared policy.

Route allocation among tasks to AL-272-35 and attentional priority to AL-272-36.

## 18. Model misspecification and robustness

Every EIG/VOI result is conditional on the assumed model.

Stress-test:
- alternative priors;
- alternative likelihoods;
- omitted hypotheses;
- misspecified observation noise;
- dependence violations;
- selection bias;
- nonstationarity;
- missing-not-at-random mechanisms;
- adversarial or corrupted inputs;
- parameter non-identifiability;
- model-class uncertainty.

Where candidate outcomes are not represented by the predictive model, preserve out-of-model outcome states. Do not renormalize them away.

Compare candidate action rankings across plausible model variants. If ranking is unstable, return MODEL_SENSITIVE or INCONCLUSIVE rather than a false precise winner.

## 19. Privacy, security, safety and authority

Information acquisition must respect:
- user consent and declared purpose;
- data minimization;
- source access permissions;
- confidentiality and retention rules;
- personal-data boundaries;
- safety of physical measurements and experiments;
- cybersecurity and system integrity;
- human-subject and environmental review where applicable.

High information gain does not override permissions, safety or privacy. Do not acquire credentials, bypass access controls, surveil people, exfiltrate data or trigger physical measurements.

If access is unavailable, return ACCESS_NOT_AUTHORIZED or ACCESS_UNAVAILABLE and propose a lawful alternative only where appropriate.

## 20. Information acquisition report

Every report contains:
- task and target identifiers/revisions;
- current knowledge snapshot;
- uncertainty representation;
- probability/predictive model and assumptions;
- candidate actions and outcome spaces;
- estimator and numerical method;
- EIG and uncertainty intervals;
- EVSI/ENBS only if utility/loss is explicitly defined;
- cost/resource/time estimates;
- source dependence/redundancy analysis;
- model sensitivity;
- governance/authority result;
- recommended bounded next step or abstention;
- provenance and reproducibility manifest;
- known limitations and unresolved questions.

No scalar score replaces this structured record.

## 21. Procedures

### AL272-49-01 — Information task intake
Create a versioned acquisition task with purpose and intended use.

### AL272-49-02 — Target uncertainty formalization
Specify the exact variable, hypothesis, model or decision uncertainty.

### AL272-49-03 — Target scope and population binding
Bind domain, population, temporal horizon and exclusions.

### AL272-49-04 — Uncertainty representation inspection
Determine whether probabilistic information measures are justified.

### AL272-49-05 — Probability-model contract validation
Validate support, dependence, conditioning and model revision.

### AL272-49-06 — Entropy calculation
Compute target-scoped discrete or supported continuous entropy.

### AL272-49-07 — Conditional entropy analysis
Evaluate remaining uncertainty after declared conditioning information.

### AL272-49-08 — Relative entropy analysis
Compute directed divergence with support and reference-distribution checks.

### AL272-49-09 — Mutual information analysis
Measure statistical dependence between declared variables.

### AL272-49-10 — Conditional dependence analysis
Evaluate conditional mutual information and conditioning-set sensitivity.

### AL272-49-11 — Temporal information analysis
Analyze entropy rates or directed temporal measures where assumptions hold.

### AL272-49-12 — Estimator selection
Choose method based on variable type, sample regime and computational constraints.

### AL272-49-13 — Estimator bias and uncertainty assessment
Quantify finite-sample and estimator uncertainty.

### AL272-49-14 — Effective sample and dependence audit
Assess autocorrelation, duplicated observations and effective information content.

### AL272-49-15 — Predictive outcome model validation
Validate candidate-action outcome distributions.

### AL272-49-16 — Expected information gain calculation
Estimate expected target-specific posterior uncertainty reduction.

### AL272-49-17 — Outcome-wise posterior analysis
Preserve distinct possible posterior outcomes and their probabilities.

### AL272-49-18 — Numerical integration and sampling audit
Validate convergence and approximation error.

### AL272-49-19 — Information acquisition candidate generation
Generate permitted search, measurement, computation and experiment proposals.

### AL272-49-20 — Candidate observation model construction
Bind each candidate to its measurement/response model.

### AL272-49-21 — Decision value contract validation
Require explicit action set and utility/loss before decision-value calculation.

### AL272-49-22 — EVSI evaluation
Estimate expected reduction in decision risk.

### AL272-49-23 — Net benefit and cost evaluation
Include monetary, time, compute, opportunity and declared non-monetary costs.

### AL272-49-24 — Source redundancy analysis
Identify overlapping information and shared upstream provenance.

### AL272-49-25 — Complementarity and synergy analysis
Assess joint value beyond isolated source/action contributions.

### AL272-49-26 — Sequential acquisition planning
Recompute next information action after each validated observation.

### AL272-49-27 — Stopping and diminishing-return analysis
Recommend stop/continue/defer under declared task policy.

### AL272-49-28 — Model misspecification stress test
Evaluate EIG/VOI sensitivity to plausible alternative models.

### AL272-49-29 — Prior sensitivity analysis
Compare candidate ranking under alternative defensible priors.

### AL272-49-30 — Likelihood and measurement sensitivity analysis
Test observation-model uncertainty and measurement failure modes.

### AL272-49-31 — Out-of-model outcome handling
Preserve observations not represented by current predictive model.

### AL272-49-32 — Privacy and authority gate
Validate access, purpose, consent and safety constraints.

### AL272-49-33 — Acquisition cost and resource routing
Route compute/time allocation to AL-272-35.

### AL272-49-34 — Attention and task-priority routing
Route cognitive prioritization to AL-272-36.

### AL272-49-35 — Evidence and provenance integration
Bind source lineage through AL-050 and evidence quality owners.

### AL272-49-36 — Uncertainty update integration
Route approved uncertainty changes through AL-107.

### AL272-49-37 — Hypothesis and experiment routing
Route alternatives to AL-272-43 and experiment proposals to AL-272-39.

### AL272-49-38 — Causal-information boundary audit
Prevent dependence measures from being misrepresented as causal effects.

### AL272-49-39 — Acquisition report and reproducibility packaging
Produce complete, versioned information-acquisition report.

### AL272-49-40 — Abstention and human review
Return explicit abstention or scoped approval request where evidence/authority is insufficient.

### AL272-49-41 — Acquisition outcome evaluation
Compare predicted and realized information outcomes.

### AL272-49-42 — Acquisition policy regression analysis
Detect repeated low-value, redundant or biased acquisition patterns.

### AL272-49-43 — Information measure applicability audit
Check whether the chosen metric answers the target question.

### AL272-49-44 — Canonical ownership and routing audit
Prevent duplicate uncertainty, evidence, experiment and resource systems.

### AL272-49-45 — Optimal information acquisition synthesis
Produce a bounded, model-sensitive, cost-aware next-acquisition proposal.

## 22. Invariants

1. Every task has immutable identity and revision.
2. Every task declares purpose.
3. Every task declares intended use.
4. Every task defines an explicit information target.
5. Target scope is explicit.
6. Target population/domain is explicit.
7. Target time horizon is explicit.
8. Target uncertainty type is explicit.
9. Target representation is explicit.
10. Unknown is not silently converted to a probability.
11. Qualitative uncertainty is not assigned arbitrary numeric entropy.
12. Interval uncertainty is not forced into a distribution without justification.
13. Probability space is declared.
14. Prior provenance is recorded.
15. Likelihood provenance is recorded.
16. Conditioning information is explicit.
17. Dependence assumptions are explicit.
18. Model revision is immutable.
19. Support and boundary behavior are explicit.
20. Missingness assumptions are explicit.
21. Calibration status is preserved.
22. Entropy base is recorded.
23. Information units are recorded.
24. Discrete entropy is distinguished from differential entropy.
25. Differential entropy coordinate semantics are explicit.
26. Differential entropy is not treated as invariant under arbitrary transformation.
27. Joint entropy binds joint distribution.
28. Conditional entropy binds conditioning variables.
29. Mutual information binds joint and marginal distributions.
30. Mutual information is not causal effect.
31. Statistical dependence is not direction.
32. KL divergence direction is preserved.
33. KL divergence is not treated as symmetric distance.
34. KL support conditions are checked.
35. Infinite divergence is preserved when mathematically applicable.
36. Logarithm base changes scale, not underlying inference.
37. Estimator identity is recorded.
38. Estimator version is recorded.
39. Preprocessing is recorded.
40. Sample count is recorded.
41. Effective sample size is assessed where relevant.
42. Autocorrelation is not ignored.
43. Duplicate observations are not counted as independent evidence.
44. Estimator bias is assessed.
45. Estimator variance/uncertainty is assessed.
46. Hyperparameters are recorded.
47. Random seed or deterministic execution is recorded.
48. Convergence diagnostics are recorded.
49. Approximation error is reported where available.
50. Estimator choice is justified by data regime.
51. Sparse high-dimensional samples trigger caution.
52. Continuous/discrete estimator assumptions are explicit.
53. Mixed variables retain type semantics.
54. Selection bias is considered.
55. Missing-not-at-random risk is considered.
56. Nonstationarity is considered for temporal measures.
57. Entropy is not interpreted as truth.
58. Entropy is not interpreted as importance.
59. Entropy is not interpreted as novelty.
60. Entropy is not interpreted as semantic understanding.
61. Information quantity is distinct from evidence quality.
62. Source authority is not inferred from information magnitude.
63. Provenance quality is not collapsed into entropy.
64. Expected information gain binds target.
65. Expected information gain binds predictive model.
66. Expected information gain binds current evidence snapshot.
67. Expected information gain binds candidate action.
68. Outcome space is explicit.
69. Outcome probabilities are explicit.
70. Posterior update is defined for each outcome.
71. Posterior outcomes remain separately inspectable.
72. EIG estimator uncertainty is reported.
73. Exact and approximate EIG are distinguished.
74. EIG is nonnegative under consistent exact model assumptions.
75. Negative estimated EIG is investigated as numerical/model inconsistency.
76. Realized observation may increase posterior uncertainty.
77. Realized uncertainty increase is not hidden.
78. EIG is conditional on prior and likelihood.
79. Model misspecification risk is explicit.
80. Out-of-model outcomes are preserved.
81. EIG does not prove model correctness.
82. EIG does not prove a hypothesis.
83. EIG does not prove causal mechanism.
84. EIG is not automatically decision value.
85. Target cannot silently change after observation.
86. Target change creates linked revision.
87. Candidate action has immutable identity.
88. Candidate action declares observation model.
89. Candidate action declares cost.
90. Candidate action declares time.
91. Candidate action declares compute/resource needs.
92. Candidate action declares permissions.
93. Candidate action declares privacy classification.
94. Candidate action declares safety classification.
95. Candidate action declares reversibility.
96. Candidate action declares side effects.
97. Candidate action declares data retention.
98. Candidate action declares provenance.
99. Search and measurement actions are distinct.
100. Simulation is distinct from physical experiment.
101. Experiment proposal is not authorization.
102. Sensor measurement proposal is not sensor access permission.
103. Human question is scoped to intended purpose.
104. No unauthorized access is performed.
105. No credential acquisition is attempted.
106. No access control is bypassed.
107. No surveillance is authorized by EIG.
108. No protected data is exfiltrated.
109. No physical measurement is triggered automatically.
110. No experiment is executed automatically.
111. No external actuation is triggered.
112. Decision utility/loss is explicit before EVSI.
113. Feasible action set is explicit.
114. Decision context is explicit.
115. Decision horizon is explicit.
116. Loss/utility units are explicit.
117. Sign convention is explicit.
118. EVSI is distinct from EIG.
119. Net benefit includes declared acquisition cost.
120. Opportunity cost is represented where relevant.
121. Non-monetary constraints are not silently monetized.
122. Ethical/privacy/safety constraints cannot be overridden by value score.
123. No utility function is invented silently.
124. If feasible action does not change, decision value may be zero.
125. Scientific information value remains distinct from decision value.
126. Future option value is separately declared.
127. Cost estimate uncertainty is preserved.
128. Delay can reduce information value.
129. Information freshness is explicit.
130. Candidate ranking includes cost/risk constraints.
131. No universal scalar ranking is assumed.
132. Redundant sources are detected where possible.
133. Shared upstream provenance is considered.
134. Separate publication does not prove source independence.
135. Common measurement bias is considered.
136. Conditional redundancy is distinguished from marginal overlap.
137. Complementarity is target-specific.
138. Synergy is model-specific.
139. Information contributions are not assumed additive.
140. Joint source value is separately computed.
141. Source quality is not inferred from source count.
142. Conflicting sources remain distinct.
143. Evidence dependence routes to AL-272-40.
144. Provenance routes to AL-050.
145. Uncertainty semantics route to AL-107.
146. Causal interpretation routes to AL-272-38.
147. Hypothesis alternatives route to AL-272-43.
148. Experiment design routes to AL-272-39.
149. Prediction model routes to AL-272-37.
150. Attention routing remains AL-272-36.
151. Resource allocation remains AL-272-35.
152. Canonical world model remains AL-113.
153. Sequential acquisition snapshots current knowledge.
154. Sequential update requires validated observation.
155. Failed measurement is not a negative result.
156. Missing observation is not a null observation.
157. Corrupted observation is not silently used.
158. Acquisition outcome preserves raw/processed distinction.
159. Posterior update is reproducible.
160. Acquisition policy records prior actions.
161. Stopping rule is task-specific.
162. Stopping threshold is declared.
163. Resource exhaustion preserves incomplete status.
164. Diminishing returns are not global knowledge completeness.
165. No candidate action remains a valid abstention result.
166. No feasible action is distinct from no uncertainty.
167. Model invalidation triggers reevaluation.
168. Prior sensitivity is assessed when material.
169. Likelihood sensitivity is assessed when material.
170. Omitted hypotheses are considered.
171. Dependence violations are considered.
172. Nonstationarity is considered.
173. Adversarial/corrupted input is considered.
174. Parameter non-identifiability is considered.
175. Model-class uncertainty is preserved.
176. Candidate ranking instability is reported.
177. Model-sensitive ranking is not called optimal.
178. Fisher information is not assumed universally adequate.
179. Local asymptotic assumptions are explicit.
180. Nonregular and boundary cases trigger caution.
181. Parameter redundancy is checked where relevant.
182. Privacy purpose is explicit.
183. Data minimization is observed.
184. Retention is declared.
185. Consent/access basis is validated.
186. Confidentiality is preserved.
187. Safety review is required where applicable.
188. Human-subject governance is not bypassed.
189. Cybersecurity constraints are preserved.
190. High EIG does not override authority.
191. High EIG does not override safety.
192. High EIG does not override privacy.
193. Unauthorized action returns explicit blocked status.
194. Access failure is not represented as evidence against target.
195. Information report includes assumptions.
196. Information report includes estimator.
197. Information report includes model sensitivity.
198. Information report includes costs and constraints.
199. Information report includes provenance.
200. Information report includes limitations.
201. No opaque score replaces report.
202. EIG and EVSI are separately reported.
203. Numeric estimate is not a formal guarantee.
204. Approximate integration is labeled.
205. Monte Carlo error is reported.
206. Reproducibility manifest is preserved.
207. Exact data lineage is preserved.
208. Model and target revisions are bound.
209. Approval is revision-bound.
210. Changed target invalidates prior acquisition ranking where relevant.
211. Changed prior invalidates dependent estimates.
212. Changed likelihood invalidates dependent estimates.
213. Changed cost invalidates net-benefit ranking.
214. Changed action set invalidates decision value.
215. No canonical uncertainty mutation bypasses AL-107.
216. No evidence mutation bypasses AL-050.
217. No hypothesis promotion occurs automatically.
218. No world-model fact is promoted automatically.
219. No skill is activated automatically.
220. No runtime permission is changed.
221. No external data source is accessed without authority.
222. No physical experiment is executed.
223. No real-world actuation occurs.
224. No production decision is made autonomously.
225. No test is claimed unless executed.
226. No benchmark result is claimed unless reproduced.
227. Incomplete computation remains incomplete.
228. Partial estimates preserve error bounds and limitations.
229. Resource budget is explicit.
230. Compute cost is recorded.
231. Memory/storage cost is recorded.
232. Time budget is explicit.
233. Anytime estimates are labeled provisional.
234. Candidate generation is deterministic or seed-bound.
235. Tie handling is explicit.
236. Ranking criteria are versioned.
237. Ranking can return incomparable candidates.
238. No false precision is introduced.
239. Units and scales are checked.
240. Log base is preserved in comparisons.
241. Transformations preserve target semantics.
242. Preprocessing changes create provenance records.
243. Compression is not confused with knowledge gain.
244. Data volume is not confused with information.
245. Novelty is not inferred from entropy.
246. Surprise is not automatically evidence quality.
247. Rare event is not automatically important.
248. Common event is not automatically uninformative.
249. Scientific exploration is distinguished from exploitation.
250. Dual-purpose acquisition records both values.
251. Exploration value is not reduced to immediate decision utility.
252. Exploitation does not suppress required uncertainty checks.
253. Human review is available for ambiguous or high-impact tasks.
254. Abstention reason is explicit.
255. Acquisition outcome is evaluated against predicted outcome.
256. Repeated low-value actions are audited.
257. Policy regression is versioned.
258. Algorithm owner routing is checked.
259. No duplicate acquisition registry is created.
260. No duplicate uncertainty store is created.
261. No duplicate source registry is created.
262. No duplicate experiment registry is created.
263. No duplicate resource scheduler is created.
264. AL-272-49 does not replace AL-272-35.
265. AL-272-49 does not replace AL-272-39.
266. AL-272-49 does not replace AL-272-40.
267. AL-272-49 does not replace AL-107.
268. All reports preserve uncertainty and model limitations.
269. Every result is reproducible from its manifest where data access permits.
270. CI is not invoked without explicit user request.

## 23. Acceptance criteria

- Targets and uncertainty representations are explicit and typed.
- Entropy, divergence, dependence and information gain use mathematically appropriate definitions.
- Discrete, continuous, temporal and mixed data semantics are not conflated.
- Estimator uncertainty and finite-sample limitations are visible.
- EIG is model-conditional and outcome-specific.
- EVSI/ENBS require explicit decision utilities/losses and feasible actions.
- Redundancy, dependence and common provenance are considered.
- Candidate acquisition is bounded by cost, time, privacy, safety and authority.
- Sequential acquisition updates only from validated observations.
- Stopping and abstention are task-specific and explainable.
- No automatic experiment, data access, world-model mutation or deployment is possible.

## 24. Open implementation questions

1. Which existing AL-107 uncertainty records can expose probability distributions without duplicating their canonical storage?
2. Which current SQL tables represent source snapshots, posterior samples, likelihood models and acquisition-task lineage?
3. Which deterministic sampling and numerical integration utilities already exist?
4. Which estimator implementations are available under current project dependencies and licenses?
5. How should continuous differential entropy be represented alongside coordinate-invariant divergences?
6. Which uncertainty classes should refuse entropy calculation rather than accept arbitrary probability conversion?
7. How will candidate action schemas reuse AL-272-39 experiment proposals and external search/source retrieval contracts?
8. How should EIG and EVSI be stored separately while sharing posterior computation?
9. How will model sensitivity and out-of-model outcomes be represented in existing hypothesis/evidence structures?
10. Which low-dimensional exact fixtures should form the first deterministic vertical slice?
11. How should resource estimates integrate with AL-272-35 without a competing scheduler?
12. How should privacy and source-access constraints integrate with AL-071?
13. Which acquisition outcomes require human review before updating canonical uncertainty?
14. How will estimator version changes invalidate old reports?
15. How will repeated acquisition-policy bias be evaluated without turning historical correlations into universal policy?

Inspect current repository implementation and schemas before selecting dependencies, migrations or runtime interfaces. This specification authorizes no autonomous external search beyond permitted interfaces, protected-data access, physical experiment, actuator control, canonical knowledge mutation or deployment.

## 25. References

- Shannon (1948), *A Mathematical Theory of Communication*. https://doi.org/10.1002/j.1538-7305.1948.tb01338.x
- Cover & Thomas, *Elements of Information Theory*, 2nd ed. https://onlinelibrary.wiley.com/doi/book/10.1002/047174882X
- Verdú (2019), *Empirical Estimation of Information Measures: A Literature Guide*. https://doi.org/10.3390/e21080720
- Lindley (1956), *On a Measure of the Information Provided by an Experiment*. https://doi.org/10.1111/j.2517-6161.1956.tb00174.x
- Chaloner & Verdinelli (1995), *Bayesian Experimental Design: A Review*. https://doi.org/10.1214/ss/1177009939
- Ryan et al. (2016), *A Review of Modern Computational Algorithms for Bayesian Optimal Design*. https://doi.org/10.1214/15-STS531
- Jackson et al. (2022), *Value of Information Analysis in Models to Inform Health Policy*. https://doi.org/10.1146/annurev-statistics-040120-010730
- Welton & Thom (2015), *Value of Information: We've Got Speed, What More Do We Need?* https://doi.org/10.1177/0272989X15579164
- Overstall (2022), *Properties of Fisher information gain for Bayesian design of experiments*. https://doi.org/10.1016/j.jspi.2021.10.006

These works support information measures and decision-theoretic acquisition methods; they do not establish that any particular IThink probability model is calibrated or true.
