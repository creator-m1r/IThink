# AL-AR04-569 — Unified Cognitive Reasoning, Hypothesis Evaluation and Multi-Stage Deliberation

**Status:** L1 documentary specification. **Dependency:** AL-568 → AL-567 → AL-566 → AL-565 → AL-564 → AL-563 → AL-562 → AL-561 → AL-560. **Architectural rule:** no simplification, hidden premises, loss of dissent or conversion of plausibility into fact.

## 1. Purpose

AL-569 specifies the reasoning engine that operates over the evidence-grounded memory and retrieval mechanisms of AL-568. Its task is not merely to produce a plausible response. It must construct explicit arguments, generate competing explanations, derive implications, search for counterexamples, compare models, test sensitivity, identify unresolved assumptions and produce a conclusion whose status is justified by a reproducible trace.

The reasoning process is deliberately separated into: (a) task and premise formalization, (b) candidate generation, (c) inference and derivation, (d) criticism and falsification, (e) evidence evaluation, (f) model comparison, (g) decision and answer construction, and (h) governance handoff. Generation never validates itself.

Research motivates several design constraints. Explicit hypothesis-testing and intermediate verification have been studied for deductive reasoning; counterexample-oriented strategies can reveal invalid conclusions; scientific hypothesis-generation benchmarks identify hallucination and grounding as major challenges; and automated falsification research emphasizes sequential, testable implications. These findings inform design but do not establish that one universal reasoning algorithm is sufficient. [Research 157, refs 1–9]

## 2. Architectural distinctions

1. A premise is not an assumption; an assumption is not an observation.
2. A hypothesis is not a fact, even if it explains the available observations.
3. An explanation is not confirmation.
4. A prediction derived from a hypothesis is not independent evidence for that hypothesis.
5. A deduction is not an induction; induction is not abduction.
6. A valid inference form does not guarantee true premises.
7. A counterexample search that finds nothing does not prove a universal claim.
8. A synthetic counterexample is not an empirical observation.
9. A causal association is not a causal mechanism.
10. A graph path is not a proof.
11. Analogy proposes a mapping; it does not prove transfer.
12. A probability score is not a calibrated probability unless its semantics and calibration are established.
13. Explanatory simplicity is not truth.
14. Model agreement is not independent evidence.
15. A conclusion can remain underdetermined after extensive reasoning.
16. Epistemic acceptance is not a practical decision.
17. A practical decision is not authorization to act.
18. A failed search is not proof of absence.
19. Reasoning effort is not evidence quality.
20. A generated explanation is not an auditable proof object unless its premises and derivation are reconstructible.

## 3. Typed reasoning objects

**ReasoningContract**: request ID, target proposition(s), task obligations, scope, allowed inference kinds, evidence standards, risk class, resource budget, stopping conditions and policy versions.

**PremiseRecord**: immutable assertion, source ID/revision/span, source role, proposition, polarity, modality, scope, time, units, uncertainty, dependence links and admissibility state.

**AssumptionRecord**: explicit or discovered assumption, rationale, provenance, owner, status, affected conclusions, testability and removal impact.

**HypothesisRecord**: stable ID, proposition, mechanism, scope, generation trace, assumptions, alternatives, predicted implications, falsification conditions, evidence alignment, uncertainty, version and status.

**InferenceStep**: inference kind, rule/model ID and version, ordered premises, transformations, preconditions, exceptions, output proposition, uncertainty propagation and verification state.

**CounterexampleRecord**: target claim, premise satisfaction, contradiction witness, search domain, source/synthetic status, scope, completeness and verification.

**ArgumentGraph**: directed acyclic derivation subgraph where possible, with explicit cycle detection, premise roots, inference nodes, conclusions, alternative branches, counterarguments and support lineage.

**ConclusionAssessment**: claim, scope, status, supporting and contradicting paths, assumptions, unresolved alternatives, robustness and reviewer/owner state.

## 4. Reasoning modes

- Deduction: validity of conclusion from premises under a declared rule system.
- Induction: scoped generalization from observations with sampling and counterinstance limits.
- Abduction: candidate explanation of observations, compared with alternatives and discriminating implications.
- Causal reasoning: causal structures, interventions, mechanisms and identifiability, inheriting AL-564 constraints.
- Analogy: explicit source-target relational mapping and disanalogy audit.
- Probabilistic reasoning: declared priors, likelihoods, dependence, probability semantics and calibration.
- Calculation: deterministic or numerical transformation with dimensional and arithmetic verification.
- Planning: selection of information-gathering or action options under constraints; execution authorization remains separate.

A composite task may use multiple modes, but each transition is recorded and each conclusion states which mode produced it.

## 5. Hypothesis space and generation

The hypothesis registry must support competing, nested, composite, null/baseline, boundary and unknown hypotheses. Candidate generation can use evidence patterns, known mechanisms, causal models, analogical transfer and unexplained residuals. Every candidate records its generation method and lineage. Duplicate detection may collapse paraphrases but cannot erase distinct mechanisms or assumptions.

For every hypothesis, derive:
- atomic claims and mechanism components;
- necessary and sufficient conditions where meaningful;
- hidden and explicit assumptions;
- predicted observations and discriminating implications;
- conditions that would count against it;
- plausible alternatives and null explanations;
- scope, exceptions and unresolved variables.

Candidate generation may be broad; candidate admission and acceptance must be strict. No generated candidate is canonical knowledge merely because it is coherent or novel.

## 6. Argument construction and proof obligations

Each inference step must identify its premises, rule, rule version, preconditions, scope and exceptions. The system checks circularity, unsupported roots, invalid inference forms, equivocation, quantifier and negation scope, modality shifts, dimensional errors and temporal inconsistency.

A proof object must be reconstructible from an immutable premise snapshot. If premises are inconsistent, the reasoning engine must not silently average, discard or explode them into arbitrary conclusions. It records the conflict and applies a declared paraconsistent or scoped conflict-handling policy where available; otherwise it abstains from the affected conclusion.

## 7. Criticism, counterexamples and falsification

Every high-impact or universal claim receives a counterexample-oriented review. Search should target boundary conditions, opposite properties, alternative causal paths, exceptions and cases where premises hold but the conclusion fails.

A counterexample is accepted only when:
- its relation to the target proposition is explicit;
- all claimed premises are shown to hold in the relevant scope;
- the target conclusion is genuinely contradicted;
- provenance and synthetic/empirical status are declared;
- the case is not merely a semantic or measurement mismatch.

The engine reports search domain and completeness. Failure to find a counterexample is not proof. Falsification conditions must include measurement assumptions and auxiliary assumptions, because a failed prediction may implicate the hypothesis, measurement process or auxiliary model.

## 8. Evidence alignment and dependence

For every evidence object, classify its relation to each hypothesis as SUPPORTS, CONTRADICTS, QUALIFIES, IRRELEVANT, INDETERMINATE or INADMISSIBLE. Preserve source lineage and dependence so duplicated publications, shared cohorts or reused model outputs are not counted as independent support.

Evidence gathered to generate a hypothesis is not automatically independent confirmation. Predictions derived from the hypothesis must be registered before their outcomes are observed when preregistration is applicable. Null and negative results remain visible.

## 9. Probabilistic and causal reasoning

Probabilistic estimates require explicit semantics, prior provenance, likelihood model, dependence structure and calibration evidence. Do not assign arbitrary numeric probabilities to qualitative uncertainty. Posterior probability is not certainty and cannot repair invalid premises.

Causal reasoning inherits AL-564: causal graph assumptions, confounding, selection, identifiability, intervention type, transportability and mechanism evidence must remain explicit. Association alone cannot justify causal language.

Analogical reasoning must map entities, relations, constraints and mechanisms across domains and list material disanalogies. Transfer is limited to the supported mapping.

## 10. Model comparison and parsimony

Compare candidates over declared dimensions: explanatory coverage, logical consistency, predictive discrimination, evidence quality, source independence, assumption burden, robustness, scope fit and known failure modes. Dimensions must not be silently combined into one universal score.

Parsimony may be used only under an explicit criterion. A simpler model is not automatically true; a complex model is not automatically false. If evidence does not discriminate, retain the tie or underdetermination state.

## 11. Sensitivity, uncertainty and robustness

Perturb uncertain premises, definitions, parameters, source inclusion, model structures, priors and boundary conditions. Record which conclusions change and which remain invariant. Keep uncertainty components separate and propagate them through inference steps. Precision cannot increase without a justified information source or mathematical transformation.

## 12. Deliberation control

The engine schedules further work according to unresolved obligations, expected discrimination, consequence, uncertainty, reversibility, available resources and authorization. It detects repeated loops and prevents repetition from being counted as new evidence.

Stopping conditions include:
- sufficient proof/evidence for the declared task and scope;
- unresolved ambiguity requiring clarification;
- competing hypotheses not discriminated by available evidence;
- resource/time budget exhausted;
- further work has low expected value;
- high-impact uncertainty requires owner or human review.

Timeout and budget exhaustion are explicit states, never silent success.

## 13. Conclusion states and decisions

Epistemic statuses: SUPPORTED, SUPPORTED_WITH_QUALIFICATION, PLAUSIBLE, UNRESOLVED, UNDERDETERMINED, CONTRADICTED, REJECTED_WITHIN_SCOPE, NOT_ASSESSABLE.

Decision states are separate: NO_DECISION, OPTIONS_PRESENTED, RECOMMENDATION_CONDITIONAL, DECISION_PROPOSED, OWNER_APPROVAL_REQUIRED, AUTHORIZED_BY_OWNER. A conclusion cannot authorize an external action or experiment.

## 14. Explanation and replay

A human-auditable explanation contains:
- question and interpreted scope;
- decisive premises and their provenance;
- assumptions and unresolved alternatives;
- inference modes and named rules;
- intermediate conclusions;
- counterexamples and contrary evidence;
- model comparison and sensitivity;
- conclusion status and limitations;
- decision criterion, if a recommendation is made;
- exact trace and version identifiers.

The system may provide a concise rendering, but the complete argument graph remains available. Concision must not delete decisive caveats or dissent.

## 15. Forty procedures AL569.01–AL569.40

### AL569.01 — Reasoning task contract

Convert a query and its obligations into a typed reasoning contract: target conclusion, scope, permitted inference kinds, evidence requirements, resource budget, safety constraints and stopping conditions.

### AL569.02 — Premise ledger construction

Create immutable premise records with source, revision, scope, modality, polarity, time, provenance, uncertainty and admissibility state.

### AL569.03 — Question and conclusion formalization

Represent the question as one or more explicit propositions or decision variables; preserve natural-language interpretation and unresolved semantic alternatives.

### AL569.04 — Reasoning mode selection

Select deduction, induction, abduction, causal reasoning, analogical mapping, probabilistic inference, calculation, planning or a declared composition; justify selection.

### AL569.05 — Inference rule resolution

Resolve each proposed inference to a named, versioned rule with formal preconditions, scope, exceptions and known limitations.

### AL569.06 — Hypothesis space initialization

Construct an explicit hypothesis space including null, alternative, composite, boundary and unknown hypotheses where appropriate.

### AL569.07 — Hypothesis generation

Generate candidate explanations from evidence, mechanisms, domain rules and gaps; label novelty, source lineage and speculative components.

### AL569.08 — Hypothesis diversity control

Detect paraphrase duplicates and structurally equivalent candidates while preserving genuinely different mechanisms, assumptions and predictions.

### AL569.09 — Hypothesis decomposition

Break composite hypotheses into atomic claims, necessary conditions, sufficient conditions, mechanisms, intermediate variables and testable implications.

### AL569.10 — Assumption extraction

Enumerate explicit and hidden assumptions, assign each an owner/source/status, and determine which conclusions depend on each assumption.

### AL569.11 — Premise dependency graph

Build a directed graph from premises and assumptions through inference steps to intermediate and final conclusions; detect cycles and unsupported roots.

### AL569.12 — Deductive derivation

Apply valid rules only when their premises and scope conditions hold; preserve proof objects and identify the exact derivation.

### AL569.13 — Inductive generalization

Infer patterns from observations while recording sample frame, representativeness, counterinstances, uncertainty and limits on generalization.

### AL569.14 — Abductive explanation

Generate candidate explanations for observations without treating explanatory fit as confirmation; compare alternatives and discriminating implications.

### AL569.15 — Causal reasoning integration

Use causal graphs, mechanisms, interventions and identifiability conditions from AL-564; block causal claims from mere association.

### AL569.16 — Analogical mapping

Map source and target domains through explicit correspondences, relational structure, known disanalogies and transfer limits.

### AL569.17 — Probabilistic assessment

Represent uncertainty with declared probability semantics, priors, likelihood assumptions, dependence structure and calibration evidence; do not invent numerical probabilities.

### AL569.18 — Counterexample search

Actively seek cases satisfying premises but violating a proposed conclusion, and record search domain, completeness and limits.

### AL569.19 — Adversarial alternative construction

Construct strongest plausible opposing explanations, reverse assumptions, boundary cases and rival causal mechanisms without manufacturing evidence.

### AL569.20 — Prediction derivation

Derive observable predictions that discriminate candidate hypotheses; distinguish novel predictions from facts already used to construct the hypothesis.

### AL569.21 — Evidence-to-hypothesis matching

Map each evidence item to support, contradiction, qualification or irrelevance for each hypothesis, preserving dependence and source lineage.

### AL569.22 — Falsification condition specification

Define what observation or result would count against a hypothesis, including measurement model, scope, threshold and possible auxiliary assumptions.

### AL569.23 — Hypothesis test planning handoff

Convert unresolved discriminating predictions into research questions and candidate designs for AL-565; do not execute experiments.

### AL569.24 — Model comparison

Compare hypotheses using declared dimensions: explanatory coverage, consistency, predictive discrimination, complexity, assumptions, robustness and evidence quality.

### AL569.25 — Complexity and parsimony audit

Penalize unnecessary assumptions only under an explicit domain-appropriate criterion; do not confuse simplicity with truth or omit mechanisms.

### AL569.26 — Sensitivity and robustness analysis

Vary uncertain premises, parameters, definitions, model structures and boundary conditions; record which conclusions remain invariant.

### AL569.27 — Contradiction and exception handling

Preserve inconsistent premises and local exceptions; determine whether conflict is semantic, temporal, measurement-related, source-related or substantive.

### AL569.28 — Uncertainty propagation

Propagate uncertainty through each inference step and retain its components; prevent precision from increasing without justified information.

### AL569.29 — Decision criterion declaration

Separate epistemic acceptance, practical choice, risk tolerance and authorization; state objective, constraints and loss function when choosing.

### AL569.30 — Deliberation scheduling

Allocate further reasoning effort according to unresolved obligations, expected discrimination, consequence, uncertainty and computational budget.

### AL569.31 — Stopping and escalation

Stop only when declared criteria are met, resources exhausted, or further reasoning has low expected value; escalate unresolved high-impact issues.

### AL569.32 — Conclusion status assignment

Assign supported, supported-with-qualification, plausible, unresolved, contradicted, rejected-under-scope or not-assessable statuses with reasons.

### AL569.33 — Proof and argument packaging

Create a human-auditable argument object containing premises, inference rules, intermediate steps, alternatives, counterexamples and scope.

### AL569.34 — Independent verification pass

Reconstruct key conclusions from recorded premises and rules using an independent verification path where feasible; avoid self-confirmation loops.

### AL569.35 — Reasoning error diagnosis

Classify invalid form, hidden assumption, scope shift, base-rate neglect, circularity, equivocation, causal overreach, cherry-picking and calculation errors.

### AL569.36 — Explanation generation

Render an explanation matched to the requested level while preserving decisive premises, uncertainty, limitations and material alternatives.

### AL569.37 — Reasoning trace persistence

Store versioned deliberation traces as episodic candidates with provenance, access controls and replay requirements; do not automatically canonicalize.

### AL569.38 — Feedback and correction intake

Translate user or evaluator feedback into candidate corrections and regression cases; retain original trace and route canonical changes to owners.

### AL569.39 — Reasoning policy evaluation

Evaluate rule sets and deliberation policies on versioned challenge suites, adversarial cases, calibration and resource costs before activation.

### AL569.40 — Cognitive governance handoff

Submit proposed knowledge, model or policy changes to canonical owners with evidence, dissent, risk, reversibility and rollback plan.

## 16. Required output artifacts

ReasoningContract, PremiseRecord, AssumptionRecord, HypothesisRecord, HypothesisVersion, HypothesisDependencyGraph, InferenceRuleReference, InferenceStep, ArgumentGraph, CounterexampleRecord, FalsificationCondition, EvidenceHypothesisAlignment, ModelComparisonReport, SensitivityReport, UncertaintyPropagationRecord, DeliberationSchedule, StopDecision, ConclusionAssessment, DecisionAssessment, ProofPackage, ExplanationRecord, ReplaySnapshot, ReasoningFailureReport, PolicyEvaluation and CanonicalOwnerHandoff.

Every artifact carries stable ID, schema version, provenance, creation event, source references, access label and revision. Generated artifacts remain candidates until accepted by their canonical owner.

## 17. Acceptance criteria

AL-569 is complete as an L1 specification when the architecture can: reconstruct every conclusion from premises and rules; preserve competing hypotheses; distinguish deduction, induction, abduction, causal reasoning, analogy and probabilistic reasoning; search and validate counterexamples; identify unsupported assumptions and circularity; compare models without opaque universal truth scores; propagate uncertainty; stop or escalate transparently; and prevent reasoning traces from autonomously changing canonical memory or policy.

## 18. Implementation boundary

Documentary specification only. No executable theorem prover, hypothesis generator, Bayesian engine, model-comparison service, counterexample search engine, deliberation scheduler, SQL migration, benchmark or runtime test is claimed. All validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
