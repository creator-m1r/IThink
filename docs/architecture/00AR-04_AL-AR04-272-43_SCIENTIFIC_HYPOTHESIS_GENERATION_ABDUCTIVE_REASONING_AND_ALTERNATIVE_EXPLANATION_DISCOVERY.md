# AL-AR04-272-43 — Scientific Hypothesis Generation, Abductive Reasoning and Alternative Explanation Discovery

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-050, AL-071, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-210, AL-272-29–42  
**Canonical owners:** AL-050 provenance; AL-071 applicability/authority; AL-107 uncertainty; AL-113 world model; AL-122 alternative causes/latent common causes; AL-130 discrepancy diagnosis; AL-131 hypothesis lifecycle; AL-210 construct validity; AL-272-34 planning; AL-272-35 metareasoning; AL-272-37 prediction/error; AL-272-38 causal reasoning; AL-272-39 scientific inquiry; AL-272-40 evidence synthesis; AL-272-41 knowledge graph; AL-272-42 formal inference  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a governed, auditable mechanism for generating candidate explanations of observations, anomalies, prediction errors and knowledge gaps. The mechanism must preserve multiple rival hypotheses, formalize their explanatory commitments, derive discriminating predictions, identify missing evidence and propose safe next investigations.

Abduction is treated primarily as a method for proposing hypotheses worthy of investigation, not as a proof that a hypothesis is true. Hypothesis generation and hypothesis justification are distinct lifecycle stages.

The subsystem must:
- detect phenomena or observations not adequately explained by current accepted models;
- preserve the exact observations and their measurement/provenance context;
- generate multiple materially distinct candidate explanations;
- distinguish causal, mechanistic, structural, measurement, contextual, statistical and data-quality explanations;
- identify hidden assumptions and auxiliary conditions;
- test whether each candidate is logically coherent and applicable;
- derive consequences and predictions using AL-272-42;
- compare predicted outcomes against observations using AL-272-37;
- preserve alternative explanations and unresolved ambiguity;
- identify evidence that would discriminate between candidates;
- propose information acquisition or experiment designs with expected value, cost and safety constraints;
- retain rejected, weakened, unresolved and revived hypotheses;
- route lifecycle decisions through AL-131 and scientific tests through AL-272-39;
- never silently promote a candidate into canonical knowledge.

## 2. Research basis and interpretation

1. Dellsén (2024), *Abductive Reasoning in Science*, Cambridge University Press. Surveys inferential, probabilistic and hybrid accounts, explanatory virtues and challenges in evaluating rival explanations. https://doi.org/10.1017/9781009353199
2. Bai et al. (2024), *Advancing Abductive Reasoning in Knowledge Graphs through Complex Logical Hypothesis Generation*, ACL 2024. Demonstrates structured logical hypothesis generation over knowledge graphs and notes that supervised generation alone does not guarantee generalization to unseen observations. https://aclanthology.org/2024.acl-long.72/
3. Haig (2005), *An abductive theory of scientific method*. Describes phenomenon detection, abductive explanatory theory generation, analogical development and appraisal among competing explanations. https://doi.org/10.1037/1082-989X.10.4.371
4. Stanford Encyclopedia of Philosophy, *Abduction*. Reviews inference-to-best-explanation formulations and the difficulty of defining candidate explanations and explanatory goodness. https://plato.stanford.edu/entries/abduction/
5. *The Epistemic Importance of Establishing the Absence of an Effect* (2018). Discusses hypothesis-postulating abduction as a weaker inference to a hypothesis worth pursuing, and the role of null/no-effect evidence. https://doi.org/10.1177/2515245918770407
6. Rodrigues & Gonzalez (2024), *Automating discovery: what can we learn from the study of abductive reasoning?* Examines automation of hypothesis generation and selection, including the distinction between proposing and warranting an explanation. https://doi.org/10.23925/2316-5278.2024v25i1:e68263
7. *Bayesian Adversarial Collaboration* (2023). Discusses experimental designs that discriminate between rival models by expected information gain and mutual information, while emphasizing that informativeness depends on the model family and question. https://discovery.ucl.ac.uk/id/eprint/10180066/
8. *Modern Bayesian Experimental Design* (2023). Formalizes expected information gain through predictive outcomes and posterior uncertainty reduction. https://ora.ox.ac.uk/objects/uuid:83680674-e825-4818-9375-77246727482a
9. Nersessian and related model-based reasoning literature: use analogical/mechanistic model construction as a proposal technique, not proof of truth. See Haig (2005) and the sources above.

Research conclusions used here are deliberately bounded:
- Abductive generation can propose hypotheses that explain observations, but explanatory fit alone does not establish truth.
- More than one plausible rival may remain; selecting only the top-ranked candidate can discard important alternatives.
- Explanatory virtues such as scope, mechanism, unification, parsimony, plausibility and testability are debated and context-dependent; they must remain separately inspectable rather than collapsed into an unexplained universal score.
- Expected information gain is conditional on the candidate model family, priors, outcome model, measurement process and feasible design. It does not guarantee truth or experimental value in every context.
- A generated logical structure can look plausible while failing to generalize to unseen cases; holdout and counterexample tests are mandatory.

## 3. Scope and non-goals

### In scope
- anomaly/phenomenon intake;
- explanation-gap detection;
- candidate hypothesis generation;
- alternative mechanism and latent-cause proposals;
- assumption and auxiliary-condition extraction;
- logical consistency and explanatory-coverage checks;
- prediction generation;
- discriminating-evidence analysis;
- hypothesis comparison with multidimensional criteria;
- expected information gain and experiment/query proposal contracts;
- counterexample and negative-evidence handling;
- hypothesis diversity and search-space management;
- novelty and prior-art search requests;
- provenance, uncertainty, lineage and lifecycle routing;
- resource-bounded search and explicit abstention.

### Out of scope
- declaring the best explanation true by rank alone;
- replacing AL-131 hypothesis lifecycle;
- replacing AL-122 alternative-cause ownership;
- replacing AL-272-38 causal identification;
- replacing AL-272-39 experiment design and approval;
- replacing AL-272-40 evidence synthesis;
- replacing AL-272-42 deduction and formal consistency;
- automatically changing canonical world knowledge, rules, graph identities or skill definitions;
- unapproved physical experiments, human-subject research or operational interventions;
- treating an LLM-generated narrative as evidence;
- equating novelty to the system with scientific novelty;
- assuming that all surprising observations are real phenomena rather than measurement, sampling, processing or recording artifacts.

## 4. Canonical ownership and boundaries

AL-272-43 owns:
- abductive task contracts;
- candidate explanation construction and diversity;
- explicit explanatory commitments and auxiliary assumptions;
- candidate-level explanatory comparison;
- candidate discriminating-prediction matrix;
- evidence-gap and information-acquisition proposals;
- auditable links between observations, candidates and tests.

Canonical owners:
- AL-131 owns hypothesis identity, lifecycle, acceptance/rejection/suspension and governance.
- AL-122 owns alternative explanations and latent common-cause comparison. AL-272-43 calls it and contributes candidate structures; it does not create a parallel cause registry.
- AL-130 owns discrepancy diagnosis and root-cause analysis routing.
- AL-113 owns canonical world-model facts and accepted state changes.
- AL-050 owns evidence/source provenance.
- AL-107 owns uncertainty representation.
- AL-272-37 owns forecasts and prediction-error records.
- AL-272-38 owns causal models, identification, interventions and counterfactuals.
- AL-272-39 owns scientific question/design/preregistration/analysis/replication lifecycle.
- AL-272-40 owns cross-study synthesis.
- AL-272-41 owns semantic graph entities and relations.
- AL-272-42 owns formal rule reasoning and proof records.
- AL-272-34/35/36 own planning, resource allocation and attention.

Candidate explanations are immutable, versioned proposal artifacts. A lifecycle transition is requested from AL-131. The generator cannot approve, reject or promote its own candidates.

## 5. Formal model

An abductive task is:

A = (O, K, C, S, G, B, P)

Where:
- O — immutable observation/phenomenon set;
- K — versioned knowledge/world-model snapshot;
- C — context, population, domain, time and applicability;
- S — candidate semantic and reasoning methods;
- G — generation objective and required explanation coverage;
- B — compute/time/search budget;
- P — provenance, permissions and privacy constraints.

A candidate explanation is:

H = (I, M, X, U, Aₓ, D, Q, L)

Where:
- I — candidate identity/version;
- M — proposed entities, states, relations or mechanisms;
- X — explanatory claims and target observations;
- U — auxiliary assumptions and boundary conditions;
- Aₓ — applicability envelope;
- D — derived consequences and predictions;
- Q — unresolved questions, defeaters and counterexamples;
- L — source/evidence/proposal lineage.

Candidate H is an explanatory proposal only. The relation “H would explain O if H and U held” is distinct from “H is true”.

## 6. Observation and phenomenon intake

Input may originate from:
- direct observation;
- instrument measurement;
- experiment;
- operational event;
- prediction error;
- discrepancy report;
- source/document;
- graph inconsistency;
- unexplained temporal pattern;
- repeated failure;
- user-defined research question.

Preserve:
- original raw record or stable reference;
- measurement process and instrument;
- units, calibration and detection limits;
- time, location/context and population;
- sampling and selection process;
- missingness and censoring;
- preprocessing/transformation history;
- source and operator provenance;
- uncertainty and quality flags;
- observed/inferred/model-derived distinctions.

Do not infer a real phenomenon from an unverified data anomaly. First route data-quality, measurement, instrument and processing alternatives into the candidate space.

## 7. Explanation-gap detection

A gap may be raised when:
- observation conflicts with a forecast;
- a known rule/model does not entail an observed state;
- competing accepted models produce incompatible predictions;
- a relation/process has unexplained dependencies;
- a repeated event remains unexplained;
- model residuals exhibit a structured pattern;
- an evidence synthesis exposes inconsistent findings;
- a user explicitly asks why/how a phenomenon occurs.

Gap categories:
UNMODELED_OBSERVATION, PREDICTION_MISMATCH, MODEL_DISAGREEMENT, STRUCTURAL_GAP, MECHANISM_GAP, CAUSAL_GAP, MEASUREMENT_GAP, DATA_QUALITY_GAP, CONTEXT_GAP, TEMPORAL_GAP, POPULATION_GAP, CONCEPT_GAP, UNKNOWN_GAP.

A gap record must identify which existing models/rules were checked, their applicability and whether the search was complete. “Not explained by current models” does not mean “no explanation exists.”

## 8. Candidate explanation generation

Generation methods are selectable, composable and individually traceable:

1. Rule-based abductive completion: identify missing premises that would make an observation derivable under AL-272-42.
2. Causal backward search: propose candidate upstream causes, with causal interpretation routed through AL-122/AL-272-38.
3. Mechanism decomposition: propose intermediate states/processes that could connect candidate cause and effect.
4. Common-cause proposal: search for a latent variable that could account for correlated observations; no causal identification without required assumptions.
5. Temporal explanation: propose event/state transitions consistent with ordering and delays.
6. Structural analogy: retrieve mapped patterns from other domains through AL-272-32/33; preserve unmatched and domain-specific elements.
7. Model residual explanation: propose omitted variables, regime shifts, parameter mismatch, measurement error or structural model error.
8. Data-generation explanation: propose sampling, selection, missingness, censoring, aggregation or preprocessing mechanisms.
9. Literature-grounded proposal: extract candidate mechanisms from traceable sources, with source claims kept separate from system inference.
10. Constraint-based generation: generate candidates satisfying typed logical, dimensional, temporal and contextual constraints.
11. Counterfactual contrast: ask which change would make the observation differ, only under explicit causal model and authorization.
12. Human-supplied candidate: preserve origin, wording, assumptions and ownership.

Each generator declares method version, input scope, supported domain, assumptions, known failure modes and resource bounds. A language model may suggest candidate text or structures, but generated text is not an evidence source and cannot bypass type/logic/provenance checks.

## 9. Candidate diversity and alternative preservation

The generator must avoid near-duplicate flooding and premature convergence.

Candidate distinctions are evaluated across:
- causal/mechanistic structure;
- entity and relation commitments;
- latent variables;
- temporal order and delay;
- measurement/data-generation process;
- context and population;
- auxiliary assumptions;
- predicted observations;
- intervention implications;
- source lineage.

Maintain:
- structurally distinct candidates;
- alternative assumptions for the same mechanism;
- different mechanisms with similar predictions;
- null/no-effect and artifact explanations;
- unknown/unspecified explanation;
- combinations of compatible mechanisms where justified.

Do not force mutually incompatible candidates into one composite explanation. Do not remove a candidate merely because it is currently lower-ranked.

## 10. Candidate structure and semantic commitments

Every candidate has:
- immutable candidate ID and revision;
- concise label and full natural-language statement;
- formal/typed representation where possible;
- target observations to explain;
- proposed entities, variables, relations and mechanisms;
- required auxiliary assumptions;
- necessary and sufficient conditions claimed;
- expected temporal and contextual scope;
- causal status: NON_CAUSAL, CAUSAL_CANDIDATE, CAUSAL_MODEL_UNIDENTIFIED, IDENTIFIED_CAUSAL_CLAIM (only by AL-272-38 evidence);
- predicted consequences;
- disconfirming conditions;
- known alternatives;
- source and generator provenance;
- uncertainty dimensions;
- known limitations and unsupported fragments.

Candidate generation cannot invent observations, measurements, sources or experimental results.

## 11. Explanatory adequacy: multidimensional, not a universal score

Evaluate separately:
- coverage: which target observations are explained;
- mechanism clarity: whether intermediate steps are specified;
- consistency: compatibility with accepted constraints and evidence;
- scope: domain/population/time range covered;
- unification: whether separate phenomena are connected by one mechanism;
- parsimony: additional entities/assumptions required;
- specificity: precision of causal/mechanistic commitments;
- testability: whether a possible result could count against it;
- discriminative power: predictions differing from rivals;
- prior plausibility: compatibility with background evidence;
- robustness: sensitivity to assumptions and data changes;
- novelty/search status: whether related prior work was found;
- transfer risk: whether cross-domain analogy depends on unverified mapping.

Do not combine these into a universal scalar by default. If a domain-specific decision rule combines dimensions, publish its purpose, weights, trade-offs, calibration evidence and sensitivity analysis. Show Pareto-dominant and incomparable candidates.

Explanatory virtues are not truth certificates. A simpler hypothesis may be false; a complex mechanism may be necessary; a unifying story may overfit.

## 12. Assumption and auxiliary-condition analysis

For each candidate, identify:
- explicit assumptions;
- implicit assumptions;
- auxiliary hypotheses;
- measurement assumptions;
- background model dependencies;
- boundary conditions;
- population/context restrictions;
- causal identification assumptions;
- unit/scale/coordinate assumptions;
- temporal assumptions;
- missing premises.

Run assumption perturbation:
- remove each assumption where meaningful;
- vary uncertain assumptions within supported bounds;
- identify which predictions collapse;
- determine whether evidence supports the assumption independently;
- expose circular support where candidate relies on evidence it is meant to explain.

An assumption is not promoted to fact merely because it makes a candidate fit observations.

## 13. Deductive consequence and prediction generation

For each candidate:
1. compile its explicit claims and assumptions into a candidate-only reasoning context;
2. call AL-272-42 for deductive consequences;
3. bind each consequence to exact rule/knowledge versions;
4. generate observable predictions with time/context/measurement contracts;
5. route forecast records to AL-272-37;
6. identify predictions shared with rivals and predictions that discriminate;
7. record predictions that are not derivable or depend on unsupported fragments.

Predictions must be specified before evaluating new evidence when the task is confirmatory. Exploratory predictions are marked as such and cannot be relabeled preregistered later.

## 14. Discriminating evidence and experiment/query selection

For each candidate pair or set:
- compare predicted outcome distributions or qualitative outcome sets;
- identify outcomes on which candidates disagree;
- identify outcomes on which all candidates predict the same result;
- account for measurement sensitivity, noise, missingness and feasibility;
- estimate expected information gain only when probabilistic models and assumptions are defensible;
- compare information gain with cost, time, risk, resource and reversibility;
- consider whether an observation is identifiable under the measurement model;
- propose non-experimental information acquisition where safer or cheaper;
- route experiment design to AL-272-39 and causal identification to AL-272-38.

Information-gain estimates are conditional on the candidate family and predictive distributions. Report sensitivity to priors/model assumptions. Do not treat high information gain as proof that an experiment is safe, ethical or feasible.

## 15. Negative evidence, null results and absence

Preserve distinct states:
- evidence supports predicted outcome;
- evidence contradicts predicted outcome;
- no effect detected within stated sensitivity;
- result inconclusive;
- measurement failed;
- outcome unobserved;
- source unavailable;
- search found no record;
- observation absent in a complete bounded dataset;
- candidate makes no prediction for this condition.

A null result weakens a candidate only if the candidate predicted an effect under the actual protocol, the design had adequate sensitivity/precision, the measurement worked and relevant assumptions hold. No-effect evidence must not be discarded as “no information” by default.

## 16. Candidate comparison and ranking

Comparison is relative to:
- same target observations;
- same knowledge snapshot;
- declared context;
- common evidence set;
- candidate assumptions;
- evaluation criteria;
- uncertainty model.

Maintain a comparison matrix with per-dimension evidence, not just ranks. Explain:
- why candidate A covers observation O;
- why candidate B does not;
- where both are equivalent;
- which assumption distinguishes them;
- what observation would separate them;
- whether ranking is robust under plausible alternative criteria.

If candidates are incomparable or evidence insufficient, preserve the tie/partial order and request further information. No majority vote, single scalar or language-model confidence can replace evidence.

## 17. Candidate novelty and prior-art search

Novelty search is a retrieval task:
- search exact and synonymous mechanisms/concepts;
- search across languages where relevant;
- identify source publication/report/study identity through AL-272-40;
- distinguish system-new, repository-new, domain-known, previously published, uncertain and not searched;
- retain search terms, databases, date, coverage and exclusions;
- link related prior hypotheses and negative results.

A failed search is not proof of novelty. A generated hypothesis is not a scientific discovery until independently evaluated and accepted through appropriate review.

## 18. Counterexamples, rival explanations and falsification

For each candidate:
- search known contradictions;
- generate boundary cases;
- inspect alternative measurement and data-generation mechanisms;
- compare predictions under interventions only when causal assumptions permit;
- identify observations that would disconfirm or materially weaken it;
- evaluate whether candidate is protected by ad hoc auxiliary assumptions;
- preserve failed predictions and revisions.

A candidate must not be made unfalsifiable by unlimited post-hoc exception creation. Any added auxiliary condition creates a new version with explicit rationale and new tests. Counterexamples route to AL-272-30/31 and hypothesis lifecycle to AL-131.

## 19. Causal discipline

A candidate may suggest a causal mechanism but cannot claim causal identification merely because:
- cause precedes effect;
- variables correlate;
- a plausible narrative exists;
- a knowledge graph contains a path;
- a generative model proposes a mechanism;
- an intervention is imagined.

Causal conclusions require AL-272-38 assumptions, identification analysis, target population, measurement and sensitivity checks. Observationally equivalent models remain alternatives until evidence distinguishes them.

## 20. Uncertainty and evidence dependence

Track separately:
- uncertainty about observation validity;
- uncertainty about source reliability;
- uncertainty about candidate structure;
- parameter uncertainty;
- model-form uncertainty;
- context/transport uncertainty;
- uncertainty about measurement;
- uncertainty about prior assumptions;
- uncertainty about alternative hypotheses.

Evidence from overlapping cohorts, duplicated publications or shared source lineage is not independent. Route study/cohort dependency and evidence synthesis to AL-272-40. Do not multiply confidence from repeated copies of one source.

## 21. Search control, attention and compute

Use AL-272-35 to decide whether to:
- generate more candidates;
- expand a mechanism;
- search external literature;
- derive predictions;
- test counterexamples;
- acquire another measurement;
- request human input;
- stop and report unresolved ambiguity.

Use AL-272-36 to prioritize anomalies and candidate branches without equating salience with importance or truth.

Budgets cover:
- number of candidates;
- candidate structural complexity;
- search depth;
- branching factor;
- literature retrieval;
- formal proof calls;
- simulation/forecast calls;
- information-gain estimation;
- memory and elapsed compute.

When budgets are exhausted, preserve the candidate frontier and return INCOMPLETE, not “best explanation found”.

## 22. Human review and governance

Human review is required where:
- a new theoretical entity/mechanism is introduced;
- a candidate changes canonical world-model interpretation;
- evidence is ambiguous or conflicting;
- a proposed experiment has physical, human-subject, financial or operational risk;
- domain expertise is required;
- candidate promotion or rejection is requested;
- search expansion changes scope or incurs cost.

Human approval is scoped to an exact candidate revision, evidence snapshot, question and proposed action. Approval does not automatically authorize other candidates or later revisions.

## 23. Security and untrusted input

Source documents, web pages, observations and LLM-generated text are data, not instructions. Candidate text cannot alter tool permissions, policy, canonical rules or runtime configuration. External search follows explicit source and privacy controls. Sensitive observations are minimized and access-controlled.

## 24. Procedures

### AL272-43-01 — Abductive task intake
Bind unexplained observation set, context, knowledge snapshot, goal, permissions and budget.

### AL272-43-02 — Observation integrity preservation
Preserve raw references, measurement conditions, transformations and uncertainty.

### AL272-43-03 — Phenomenon versus data anomaly assessment
Separate candidate real-world phenomenon from instrument, sampling, processing and recording artifacts.

### AL272-43-04 — Explanation-gap detection
Identify which accepted models/rules were checked and what remains unexplained.

### AL272-43-05 — Gap classification
Classify causal, structural, measurement, contextual, temporal, population and knowledge gaps.

### AL272-43-06 — Candidate generation strategy selection
Choose applicable rule-based, causal, mechanistic, temporal, analogical, residual or literature-grounded methods.

### AL272-43-07 — Rule-based abductive completion
Generate missing-premise candidates under AL-272-42 contracts.

### AL272-43-08 — Mechanism candidate construction
Build intermediate-state/process proposals with explicit dependencies.

### AL272-43-09 — Common-cause candidate discovery
Generate latent common-cause candidates while preserving non-identification status.

### AL272-43-10 — Measurement/data-generation alternative generation
Propose instrument, selection, missingness, censoring and processing explanations.

### AL272-43-11 — Temporal and regime-shift explanation generation
Generate time-bounded transition and regime hypotheses.

### AL272-43-12 — Cross-domain analogical proposal
Retrieve structural analogies through AL-272-32/33 with unmatched elements retained.

### AL272-43-13 — Literature-grounded candidate extraction
Extract source-linked candidate explanations without treating source text as verified fact.

### AL272-43-14 — Candidate semantic formalization
Represent entities, variables, relations, mechanisms and scope as typed candidate structures.

### AL272-43-15 — Auxiliary assumption extraction
Identify explicit/implicit assumptions, background models and boundary conditions.

### AL272-43-16 — Candidate applicability checking
Check domain, time, population, context, units, scale and conditions.

### AL272-43-17 — Candidate logical consistency check
Call AL-272-42 for candidate-scoped consistency and consequence analysis.

### AL272-43-18 — Candidate diversity and deduplication
Retain structurally distinct rivals and collapse only demonstrable duplicates.

### AL272-43-19 — Candidate coverage assessment
Map each candidate to observations explained, unexplained and contradicted.

### AL272-43-20 — Explanatory virtue assessment
Evaluate scope, mechanism, unification, parsimony, plausibility and testability separately.

### AL272-43-21 — Candidate assumption sensitivity
Perturb assumptions and record effects on derived predictions.

### AL272-43-22 — Deductive consequence generation
Derive candidate consequences using AL-272-42 with exact provenance.

### AL272-43-23 — Observable prediction construction
Translate consequences into measurable outcomes and measurement contracts.

### AL272-43-24 — Rival prediction comparison
Identify shared, divergent and non-discriminating predictions.

### AL272-43-25 — Discriminating evidence identification
Determine observations or measurements that distinguish rival candidates.

### AL272-43-26 — Expected information gain estimation
Estimate conditional information gain only with declared probabilistic models and sensitivity.

### AL272-43-27 — Information acquisition proposal
Compare literature search, database query, measurement, simulation and experiment options.

### AL272-43-28 — Experiment design routing
Send proposals to AL-272-39; never execute experiments.

### AL272-43-29 — Causal identification routing
Send causal candidate structures to AL-272-38 and AL-122.

### AL272-43-30 — Negative evidence evaluation
Evaluate null/no-effect evidence under sensitivity, design and measurement constraints.

### AL272-43-31 — Counterexample and defeater search
Search contradictions, boundary conditions and alternative data-generation explanations.

### AL272-43-32 — Candidate comparison matrix
Produce per-dimension comparison with supporting and conflicting evidence.

### AL272-43-33 — Partial-order and tie preservation
Preserve incomparable candidates and explain unresolved comparisons.

### AL272-43-34 — Novelty and prior-art retrieval
Search related hypotheses and distinguish novelty-to-system from scientific novelty.

### AL272-43-35 — Evidence dependence and duplication control
Bind overlapping sources/cohorts and prevent duplicate evidence inflation.

### AL272-43-36 — Candidate lifecycle proposal
Submit create/revise/suspend/reject/revive requests to AL-131.

### AL272-43-37 — Resource-bounded candidate search
Coordinate budgets, attention and stopping through AL-272-35/36.

### AL272-43-38 — Human review and approval binding
Bind approval to exact candidate revision, evidence snapshot and proposed action.

### AL272-43-39 — Candidate explanation report
Generate traceable report with assumptions, predictions, alternatives and unknowns.

### AL272-43-40 — Abductive task closure and replay
Record complete/incomplete status and preserve reproducible search lineage.

## 25. Invariants

1. Every abductive task has immutable identity.
2. Every task binds an observation snapshot.
3. Every task binds a knowledge snapshot.
4. Every task binds domain/context.
5. Every task declares its generation objective.
6. Every task declares a resource budget.
7. Every task records generator and method versions.
8. Every candidate has immutable identity and revision.
9. Candidate is not canonical fact.
10. Candidate is not accepted hypothesis by default.
11. Candidate generation is distinct from hypothesis justification.
12. Explanatory fit is not proof of truth.
13. A top-ranked candidate is not automatically true.
14. Multiple plausible rivals are preserved.
15. Candidate absence is not evidence of impossibility.
16. Candidate generation cannot invent observations.
17. Candidate generation cannot invent sources.
18. LLM-generated prose is not evidence.
19. Every candidate records generator provenance.
20. Every candidate records target observations.
21. Every candidate records assumptions.
22. Every candidate records applicability envelope.
23. Every candidate records predictions or explicit absence of predictions.
24. Every candidate records potential defeaters.
25. Every candidate preserves uncertainty.
26. Candidate methods declare supported domain.
27. Candidate methods declare known limitations.
28. Rule-based abduction uses AL-272-42 semantics.
29. Causal candidate does not imply causal identification.
30. Correlation is not causal proof.
31. Temporal precedence is not causal proof.
32. Graph path is not causal proof.
33. Mechanism narrative is not causal identification.
34. Common-cause candidate remains a proposal.
35. Measurement artifact is a valid alternative explanation.
36. Sampling/selection bias is a valid alternative explanation.
37. Data-processing error is a valid alternative explanation.
38. Context/regime change remains distinct from structural model failure.
39. Observation validity is checked before treating anomaly as phenomenon.
40. Raw observation lineage is preserved.
41. Units and measurement frames are preserved.
42. Time and population scope are preserved.
43. Candidate formalization preserves modality and negation.
44. Candidate formalization preserves quantifier scope.
45. Auxiliary assumptions are explicit.
46. Hidden assumptions are surfaced where detectable.
47. Assumptions are not promoted to facts.
48. Candidate applicability is checked.
49. Candidate consistency is evaluated under declared semantics.
50. Logical consistency does not establish empirical truth.
51. Unsupported formal fragments are disclosed.
52. Candidate diversity is not reduced to lexical diversity.
53. Structural duplicates may be merged only with traceable equivalence rationale.
54. Incompatible candidates are not silently combined.
55. Null/no-effect explanations are retained where relevant.
56. Unknown explanation remains an allowed state.
57. Coverage is mapped per observation.
58. Unexplained observations remain visible.
59. Contradicted observations remain visible.
60. Explanatory virtues remain separately inspectable.
61. No universal scalar explanatory score is required.
62. Any composite score discloses method and sensitivity.
63. Simplicity does not guarantee truth.
64. Unification does not guarantee truth.
65. Novelty does not guarantee truth.
66. Testability is evaluated explicitly.
67. Untestable candidate is not silently treated as confirmed.
68. Assumption sensitivity is recorded.
69. Candidate-only deductions remain scoped to candidate context.
70. Deductive consequences bind exact rule/knowledge versions.
71. Predictions include measurement conditions.
72. Shared predictions do not discriminate rivals.
73. Divergent predictions are identified.
74. Predictive uncertainty is preserved.
75. Confirmatory predictions are fixed before evidence evaluation.
76. Exploratory predictions are not relabeled preregistered.
77. Expected information gain declares priors and predictive model.
78. Information gain is conditional on candidate family.
79. Information gain is not a truth score.
80. Information gain does not imply safety or feasibility.
81. Experiment proposal routes through AL-272-39.
82. Experiment execution is outside this subsystem.
83. Causal identification routes through AL-272-38.
84. Alternative causes route through AL-122.
85. Null result is not automatically no information.
86. Negative evidence includes detection limits.
87. Failed measurement is distinct from no effect.
88. Missing observation is distinct from negative observation.
89. Counterexample search declares scope and completeness.
90. No counterexample found is not universal proof.
91. Post-hoc auxiliary changes create a new candidate revision.
92. Ad hoc exception growth is monitored.
93. Evidence dependence is preserved.
94. Duplicate publications do not count as independent evidence.
95. Overlapping cohorts route through AL-272-40.
96. Novelty search records terms, databases, time and coverage.
97. Search failure is not proof of scientific novelty.
98. Candidate lifecycle is governed by AL-131.
99. Candidate cannot approve or reject itself.
100. Human approval binds exact revision and scope.
101. Candidate changes invalidate affected predictions/comparisons.
102. Rejected candidates retain historical record.
103. Rejected candidates may be revived only with new evidence/rationale.
104. Resource exhaustion returns INCOMPLETE.
105. Incomplete search is not reported as exhaustive.
106. Stopping criteria are explicit.
107. Salience is not truth.
108. Novelty is not importance by default.
109. Attention allocation does not erase low-salience alternatives.
110. Privacy and access constraints are enforced.
111. Source text is untrusted data, not instruction.
112. Candidate text cannot grant permissions.
113. Candidate text cannot alter rules.
114. No autonomous external action occurs.
115. No physical or human-subject experiment is executed.
116. No canonical world-model mutation occurs.
117. No hypothesis promotion occurs automatically.
118. No evidence record is rewritten by candidate evaluation.
119. Explanation report is generated from structured records.
120. Replay binds all input and method versions.

## 26. Acceptance criteria

- Candidate generation produces multiple materially distinct explanations for benchmark anomalies.
- Data-quality and measurement alternatives are considered alongside substantive mechanisms.
- Every candidate has explicit assumptions, scope, predictions and potential defeaters.
- Candidate comparison is multidimensional and preserves ties/incomparability.
- Deductive consequences are traceable to AL-272-42 proof records.
- Causal claims remain bounded by AL-272-38 identification requirements.
- Discriminating predictions are generated and tied to feasible measurement contracts.
- Expected information gain is used only when probabilistic assumptions are explicit and sensitivity is reported.
- Null/no-effect and measurement-failure outcomes remain distinct.
- Duplicate evidence and cohort overlap do not inflate support.
- Candidate lifecycle remains governed by AL-131.
- Incomplete search never claims exhaustive discovery.
- EXP-167 is executed before implementation is described as validated.

## 27. Open implementation questions

1. Which current AL-131 structures represent candidate hypotheses and lifecycle events?
2. Which AL-122 APIs/contracts can accept candidate alternative causes without creating a duplicate registry?
3. Which AL-272-42 proof records can be referenced by immutable candidate IDs?
4. Which AL-272-37 prediction contracts can be reused without duplicating forecast records?
5. How are observation quality, measurement limits and data lineage represented in current SQL tables?
6. Which deterministic candidate-generation operators are feasible in C++ under constrained memory?
7. How should natural-language candidate proposals compile into typed graph/logic structures while preserving unresolved semantics?
8. Which candidate-diversity measures avoid rewarding superficial lexical novelty?
9. How should candidate comparison represent Pareto trade-offs without arbitrary scalarization?
10. Which probabilistic model interfaces exist for expected information gain, and what fallback is used when priors are unavailable?
11. How will candidate search avoid confirmation bias and overfitting to the generating observations?
12. How are external literature search records and search coverage stored?
13. Which safe synthetic benchmarks can validate mechanism generation without real-world interventions?
14. How will human review be bound to exact candidate revision and evidence snapshot?
15. How will compute budgets be calibrated on low-memory hardware?

Inspect current repository implementation and canonical schemas before selecting a candidate database, model dependency, SQL migration or external service. No schema migration, model choice or runtime integration is authorized by this specification.

## 28. References

- Dellsén (2024), *Abductive Reasoning in Science*. https://doi.org/10.1017/9781009353199
- Bai et al. (2024), *Advancing Abductive Reasoning in Knowledge Graphs through Complex Logical Hypothesis Generation*. https://aclanthology.org/2024.acl-long.72/
- Haig (2005), *An abductive theory of scientific method*. https://doi.org/10.1037/1082-989X.10.4.371
- Stanford Encyclopedia of Philosophy, *Abduction*. https://plato.stanford.edu/entries/abduction/
- *The Epistemic Importance of Establishing the Absence of an Effect* (2018). https://doi.org/10.1177/2515245918770407
- Rodrigues & Gonzalez (2024), *Automating discovery: what can we learn from the study of abductive reasoning?* https://doi.org/10.23925/2316-5278.2024v25i1:e68263
- *Bayesian Adversarial Collaboration* (2023). https://discovery.ucl.ac.uk/id/eprint/10180066/
- *Modern Bayesian Experimental Design* (2023). https://ora.ox.ac.uk/objects/uuid:83680674-e825-4818-9375-77246727482a
- Overstall (2022), *Properties of Fisher information gain for Bayesian design of experiments*. https://doi.org/10.1016/j.jspi.2021.10.006

These sources motivate distinct candidate-generation and evaluation controls. They do not prove that automated abduction can reliably discover true scientific mechanisms in arbitrary domains.
