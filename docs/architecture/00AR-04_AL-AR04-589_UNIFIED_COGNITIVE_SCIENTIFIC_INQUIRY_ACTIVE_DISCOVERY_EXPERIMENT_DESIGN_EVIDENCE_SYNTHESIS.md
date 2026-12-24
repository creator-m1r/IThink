# AL-AR04-589 — Unified Cognitive Scientific Inquiry, Active Discovery, Experiment Design and Evidence Synthesis

**Status:** L1 documentary specification. **Dependencies:** AL-588 learning and governed adaptation; AL-587 metacognitive monitoring; AL-586 action governance; AL-585 decision engine; AL-584 reasoning; AL-583 working memory; AL-582 attention; AL-581 perception; AL-580 world model; AL-575 authorization boundary.

## 1. Purpose

AL-589 specifies how the unified cognitive system discovers what it does not know, formulates answerable research questions, searches and evaluates evidence, develops competing hypotheses, chooses discriminating observations or experiments, analyzes results, synthesizes conflicting findings and packages research outcomes for governed knowledge integration.

Scientific inquiry is not a second agent. It is a coherent capability of the same mind, using shared world-model entities, working memory, attention, reasoning, decision analysis, metacognition and learning.

The system must distinguish unknown, unobserved, unmeasured, inaccessible and contradicted; question, hypothesis, prediction, protocol, observation, analysis and conclusion; exploratory discovery and confirmatory testing; empirical observation and simulation; association and causal effect; reproduction of analysis and independent replication of a finding; evidence strength, confidence calibration and decision relevance.

## 2. Core principles

1. Inquiry begins with an explicit knowledge gap and records why it matters.
2. Questions remain traceable through decomposition, reformulation and scope changes.
3. Multiple hypotheses remain alive; preferred explanations cannot erase alternatives or counterexamples.
4. Experiments are chosen for discrimination among models, subject to safety, feasibility and cost.
5. Exploratory and confirmatory work are labeled. Preregistration can reduce outcome-dependent flexibility in confirmatory work; exploratory discovery remains legitimate when labeled [4,5,21,27].
6. Protocol, outcomes, sample plans, exclusions and analysis rules are declared prospectively where suitable [4,7,8].
7. Design and analysis are coupled: sampling, measurement validity, precision, estimand and assumptions are considered before acquisition.
8. Null results are information, not automatic disproof; assess precision, power, measurement and model scope.
9. Evidence synthesis preserves heterogeneity, dependence and context.
10. Causal claims require identification assumptions; observational association alone does not establish intervention effects [11,12,18,19].
11. Simulation is not observation; synthetic outputs remain model-dependent.
12. No research plan authorizes execution. AL-575 is the sole authorization boundary; AL-586 governs execution.
13. Findings enter AL-588 as candidate knowledge; canonical promotion remains governed.
14. Preserve protocol, source versions, data, code, environment, deviations, analysis and limitations [1,3,5].

## 3. Research object model

### 3.1 ResearchQuestion
Stable identity; parent question; objective; question type; domain; scope; intended use; assumptions; answerability; feasibility; ethical constraints; resource budget; success and closure criteria; version history.

### 3.2 KnowledgeGap
Missing entity, variable, relation, mechanism, boundary condition, evidence class or temporal update. Each gap links the world-model snapshot, supporting evidence, uncertainty, impact and reason it remains unresolved.

### 3.3 Hypothesis and Model
Scope, mechanism, variables, assumptions, expected observations, predictions, alternatives, falsification conditions and evidence lineage. Competing models remain independently versioned.

### 3.4 ResearchProtocol
Research mode; design; population/sample; inclusion/exclusion; variables; instruments; calibration; primary/secondary outcomes; sample-size rationale; randomization/blinding; analysis plan; missing-data policy; stopping rule; safety; permissions; preregistration timestamp; amendments and deviations.

### 3.5 Observation and Dataset
Immutable raw-data reference; source/instrument identity; calibration; units; timestamps; environment; operator/process; chain of custody; schema; missingness; transformations; quality flags; privacy/license; integrity hash where supported.

### 3.6 Analysis and EvidenceSynthesis
Pinned data/code/environment; estimand; method; assumptions; diagnostics; effect sizes; uncertainty; sensitivity; dependence and heterogeneity; exclusions; alternative analyses; limitations and claim links.

### 3.7 ResearchCase
Unifies objective, questions, knowledge gaps, source search, hypotheses, protocols, observations, analyses, synthesis, review, decisions, artifacts and closure state. History is append-only; corrections create new versions.

## 4. Inquiry lifecycle

1. Detect a knowledge gap from missingness, contradiction, uncertainty, decision need or anomaly.
2. Formulate and decompose research questions; record intended use and answerability.
3. Snapshot current world model, evidence graph, source versions and assumptions.
4. Select inquiry mode: exploratory, descriptive, comparative, causal, predictive, evaluative, design-science, replication or synthesis.
5. Search prior evidence with reproducible query strategy and documented coverage.
6. Screen sources using eligibility rules and preserve exclusion reasons.
7. Appraise methods, provenance, applicability, bias and conflicts.
8. Construct atomic claim/evidence maps with exact source spans.
9. Formulate multiple hypotheses and derive discriminating predictions.
10. Select observation or experiment based on expected discrimination, information value, decision relevance, feasibility, risk and cost.
11. Specify protocol, measurement, sampling, analysis, stopping and safety plans.
12. Preregister confirmatory elements before outcome inspection where suitable; label exploratory analyses.
13. Obtain required human, ethics, safety and action permissions before real-world execution.
14. Acquire raw observations while preserving calibration, environment and provenance.
15. Validate data integrity, units, missingness and transformations.
16. Analyze according to declared estimand and method; record justified deviations.
17. Evaluate causal assumptions, uncertainty, sensitivity and alternative explanations.
18. Synthesize across studies without concealing heterogeneity, dependence or contradictions.
19. Replicate or independently reproduce where feasible.
20. Calibrate conclusions to evidence.
21. Package reproducibility record and independent challenge.
22. Submit findings to AL-588 as candidate knowledge.
23. Close with unresolved questions, archive policy and review triggers.

## 5. Active discovery and experiment selection

For each candidate inquiry maintain competing hypotheses/models and predictive distributions; possible outcomes; expected discrimination; expected information gain and its assumptions; decision relevance; acquisition cost and opportunity cost; physical, ethical, privacy and dual-use risk; reversibility, stop conditions and permission requirements.

Bayesian experimental design provides a formal framework for choosing experiments under uncertainty, but computational cost and model misspecification are material constraints [1]. Information gain is not identical to decision utility: uncertainty about an irrelevant parameter may have little value, while information that changes a consequential decision may be valuable without maximizing entropy reduction.

Active discovery loop:
1. enumerate candidate experiments/observations;
2. predict outcomes under each model;
3. estimate discriminatory value and expected information;
4. assess expected decision impact;
5. assess cost, risk, feasibility and permissions;
6. select or abstain;
7. acquire evidence through authorized means;
8. compare result with predictions;
9. update model status without erasing alternatives;
10. choose the next inquiry and record why.

Adaptive designs update future allocations only within declared adaptation rules or a versioned amendment. They never retroactively rewrite the original protocol.

## 6. Experimental rigor and preregistration

The protocol identifies primary/secondary outcomes, confirmatory/exploratory analyses, population, variables, measurement procedures, sample-size rationale, randomization/blinding, exclusions, missing-data handling, statistical model, multiplicity handling and stopping rules. Content depends on domain and method; preregistration is not a universal substitute for sound design or a forced template for every hypothesis-generating inquiry [4,8,21].

For small samples, report uncertainty and limitations rather than treating nominal significance as reliable evidence. Consider precision/power, dependence, measurement reliability and expected effect scale [9,10]. Preserve all deviations, including legitimate safety or feasibility changes.

## 7. Causal inquiry

A causal claim specifies target estimand, population, intervention, comparator, outcome, time horizon and identification assumptions. Maintain a causal graph or equivalent structural representation where useful. Distinguish randomized intervention, quasi-experimental identification, observational adjustment, mechanistic evidence and predictive association.

State assumptions about exchangeability/confounding, positivity, consistency, measurement, selection and temporal ordering as applicable. Include sensitivity analysis for plausible violations. When identification assumptions are unsupported, report association or model-dependent inference rather than a causal effect [11,12,18,19].

## 8. Evidence synthesis and replication

Define study eligibility, construct comparability, dependence, effect measure, weighting, heterogeneity and sensitivity before synthesis. Preserve individual study results and source quality; do not allow pooled averages to conceal context variation.

Distinguish absence of retrieved evidence; absence of measured effect; evidence against a prespecified effect size; imprecise/inconclusive estimate; failed measurement/protocol; and contradictory context-dependent effects.

Reproduction reruns an analysis using the same data/code or sufficiently equivalent artifacts. Replication independently tests whether a finding recurs under a new sample or study. Record deviations and independence rather than collapsing both into binary success [3].

## 9. Research integrity, safety and ethics

Detect analytical flexibility, p-hacking, HARKing, selective outcome reporting, cherry-picking, citation laundering, fabricated data, source injection and conflicts of interest. Preserve protocol timeline and analysis history so exploratory discoveries cannot be represented retrospectively as prespecified predictions.

Human/animal research, personal data, hazardous materials, physical experiments, environmental interventions and dual-use work require domain-appropriate review. The system must not execute a physical experiment or access restricted data merely because it has formulated a protocol. AL-575 and AL-586 remain mandatory.

## 10. Forty procedures AL589.01–AL589.40

### AL589.01 — Research objective formalization

Convert an information gap into an explicit research objective with domain, intended use, scope, stakeholders, constraints, success criteria and assumptions.

### AL589.02 — Question generation and decomposition

Generate answerable primary and secondary questions, decompose compound questions and preserve parent-child lineage.

### AL589.03 — Knowledge-gap detection

Compare the versioned world model and evidence graph to identify missing variables, weak relations, contradictions, stale claims and unobserved conditions.

### AL589.04 — Inquiry mode selection

Choose exploratory, descriptive, comparative, causal, predictive, evaluative, design-science, replication or synthesis mode.

### AL589.05 — Research-state snapshot

Pin knowledge, source, model, tool, environment and time versions that motivated the inquiry.

### AL589.06 — Question feasibility and scope control

Assess answerability, access, ethics, time, resource budgets and measurement feasibility; record narrowing or deferral.

### AL589.07 — Prior evidence retrieval

Search internal and external sources with documented queries, indexes, inclusion scope, temporal boundaries and limitations.

### AL589.08 — Search strategy design

Construct reproducible search strings, synonym expansions, controlled vocabulary, source tiers and stopping criteria.

### AL589.09 — Source eligibility and screening

Apply inclusion/exclusion criteria; preserve screening decisions, reason codes, duplicates and unresolved cases.

### AL589.10 — Source quality and bias appraisal

Assess methods, provenance, sample, measurement, confounding, selective reporting, conflicts and applicability.

### AL589.11 — Evidence map and claim decomposition

Break sources into atomic claims, methods, data, assumptions, findings and limitations linked to exact spans.

### AL589.12 — Research question prioritization

Rank questions by relevance, uncertainty, decision impact, tractability, ethical risk, information value and cost.

### AL589.13 — Hypothesis formulation

Create falsifiable scoped hypotheses with mechanism, variables, assumptions, alternatives, predictions and defeat conditions.

### AL589.14 — Prediction derivation

Derive observable predictions and state what results support, weaken, distinguish or leave a hypothesis unresolved.

### AL589.15 — Competing model construction

Maintain alternative causal, statistical, mechanistic and conceptual models without premature collapse.

### AL589.16 — Discriminating experiment selection

Identify observations or interventions that distinguish competing hypotheses and model expected outcomes.

### AL589.17 — Experimental design selection

Select randomized, quasi-experimental, observational, simulation, measurement, field, case-study or formal design as appropriate.

### AL589.18 — Variable and measurement specification

Define constructs, operational variables, units, procedures, instruments, calibration, validity, reliability and missingness.

### AL589.19 — Sampling and power planning

Specify population, sampling frame, eligibility, sample-size rationale, power/precision target and stopping rule.

### AL589.20 — Bias and confounding analysis

Identify selection, measurement, observer, expectancy, survivorship, publication, confounding, collider and leakage risks.

### AL589.21 — Protocol and analysis-plan preregistration

Record confirmatory hypotheses, outcomes, design, exclusions, sample plan, methods and decision rules prospectively where suitable.

### AL589.22 — Exploratory-confirmatory separation

Label discovery analyses exploratory and distinguish them from prespecified confirmatory tests; preserve deviations.

### AL589.23 — Simulation and synthetic experiment design

Use simulation to inspect design behavior while labeling outputs model-dependent, not empirical observations.

### AL589.24 — Safe experiment authorization boundary

Prepare protocols with hazards, permissions, stop conditions and rollback; require AL-575 authorization and AL-586 enforcement.

### AL589.25 — Observation and measurement acquisition

Capture raw observations, instrument state, calibration, timestamps, environment, operator and deviations without overwriting.

### AL589.26 — Data quality and integrity assessment

Check provenance, schema, units, outliers, drift, duplicates, contamination, missingness and transformations.

### AL589.27 — Statistical and computational analysis

Select methods matching design, assumptions, data structure and estimand; report uncertainty, effect size and diagnostics.

### AL589.28 — Causal identification and intervention reasoning

State estimand, identification assumptions, causal graph, intervention, counterfactual contrast and limits.

### AL589.29 — Evidence synthesis and meta-analysis

Combine comparable findings with explicit eligibility, dependence, heterogeneity, weighting and sensitivity.

### AL589.30 — Contradiction and null-result interpretation

Preserve conflicts; distinguish absence of evidence from evidence of absence; assess precision, power and measurement.

### AL589.31 — Replication and independent reproduction

Separate reproducing an analysis from replicating a finding; pin data, code, environment and protocol.

### AL589.32 — Research conclusion and claim calibration

Express conclusions at evidence-supported strength and scope; separate observation, interpretation, hypothesis and recommendation.

### AL589.33 — Research artifact and provenance packaging

Package question, protocol, data dictionary, source set, raw-data references, code, environment, results and limitations.

### AL589.34 — Knowledge integration and learning proposal

Convert verified outputs into AL-588 candidate knowledge; retain rejected and unresolved claims.

### AL589.35 — Research portfolio orchestration

Coordinate dependent inquiries, prevent duplicates, identify shared resources and maintain a research backlog.

### AL589.36 — Adaptive inquiry and value-of-information update

Reassess next inquiry using discrimination, uncertainty, decision relevance, cost, risk and opportunity cost.

### AL589.37 — Research integrity and adversarial review

Test p-hacking, HARKing, selective reporting, cherry-picking, citation laundering, fabrication and conflicts.

### AL589.38 — Ethics, safety and societal impact review

Assess subjects, privacy, physical/environmental hazards, dual use, fairness, consent and stakeholder impacts.

### AL589.39 — Research lifecycle closure and archive

Close with answer status, evidence inventory, unresolved questions, reproducibility package and review triggers.

### AL589.40 — Independent challenge and red-team review

Construct alternative explanations, detect unsupported assumptions and identify disconfirming evidence.

## 11. Integration contracts

- AL-588 receives verified findings as candidate knowledge; inquiry does not promote canonical knowledge directly.
- AL-587 contributes uncertainty, error and confidence-calibration signals; confidence is not evidence.
- AL-584 supplies proof, inference, hypothesis comparison and contradiction analysis.
- AL-583 holds active research context and checkpoints; source archives remain durable.
- AL-582 prioritizes inquiry under budgets; salience is not evidential weight.
- AL-585 evaluates downstream decision relevance; utility is not truth.
- AL-580 supplies versioned state and receives only governed updates.
- AL-586 / AL-575 govern all external experiments, data access and tool execution.
- AL-581 provides measured observations with calibration and sensor provenance.
- AL-577 indicates method capability; capability does not grant permission.

## 12. Implementation boundary

L1 documentary specification only. No executable research planner, search orchestration engine, active experiment optimizer, statistical runtime, causal discovery engine, laboratory controller, dataset ingestion service, SQL migration, benchmark execution or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.


## AL-152 interface — law-claim correspondence and bounded scientific conclusion

AL-589 remains the canonical owner of the unified cognitive scientific inquiry lifecycle. AL-152 provides a specialized read-only assurance dossier when an inquiry yields a candidate mathematical/physical law: typed statement, formal theory and proof status, invariance/conservation obligations, observable correspondence, empirical support, falsification, replication and transfer envelope. AL-589 retains research orchestration, experiment choice and knowledge lifecycle authority; AL-152 creates no second inquiry engine or law registry.
