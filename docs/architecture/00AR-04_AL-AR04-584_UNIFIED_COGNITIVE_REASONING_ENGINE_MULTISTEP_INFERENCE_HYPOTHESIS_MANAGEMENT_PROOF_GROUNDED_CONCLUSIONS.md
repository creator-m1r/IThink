# AL-AR04-584 — Unified Cognitive Reasoning Engine, Multi-Step Inference, Hypothesis Management and Proof-Grounded Conclusions

**Status:** L1 documentary specification. **Dependency:** AL-583 → AL-582 → AL-581 → AL-580, temporal contracts AL-579/578, action authorization AL-575. **Purpose:** define the unified reasoning system that transforms versioned premises into qualified, inspectable and appropriately verified conclusions.

## 1. Purpose and non-goals

The reasoning engine coordinates deductive, inductive, abductive, analogical, causal, probabilistic, defeasible and constraint-based inference. It manages hypotheses, argument structures, proof obligations, counterexamples, contradictions, search branches and conclusion status. It does not assume that one logic or one numerical confidence score can represent every kind of reasoning.

The engine must distinguish:
- **validity:** whether a conclusion follows under declared formal rules and premises;
- **soundness:** whether the rules and premises justify the intended interpretation;
- **evidence support:** how strongly empirical evidence supports a claim;
- **explanatory adequacy:** how well a hypothesis accounts for observations and alternatives;
- **probability:** a quantity with explicit semantics and model assumptions;
- **confidence:** an assessment whose meaning and calibration domain must be declared;
- **decision:** a separate process governed by goals, costs, risk and authorization.

A conclusion may be formally valid under false or unverified premises. A plausible explanation may be useful without being proven. A solver result may be unknown or incomplete. These states must never collapse into a single “true” flag.

## 2. Research basis

Scientific reasoning includes deduction, induction and abduction, with abduction generating explanatory candidates rather than guaranteeing truth [1, 4]. Contemporary philosophy of science emphasizes that abductive explanations require scrutiny of alternatives, evidence and explanatory criteria [4]. Defeasible reasoning captures support that can be defeated by additional information, and argumentation frameworks formalize support and attack relations [5, 6].

Formal methods provide complementary machinery: SAT/SMT solvers, proof-producing systems and independent proof checkers can make some symbolic claims auditable [20–23]. These guarantees are scoped to formal encodings, theories, trusted checkers and premises; they do not automatically validate the real-world interpretation. Causal reasoning requires explicit assumptions about interventions, confounding and counterfactuals [8–11]. Bayesian inference requires declared priors, likelihoods and dependence assumptions [12, 13].

## 3. Core reasoning objects

- **Reasoning task:** pinned target question, domain, logic profile, rigor level, owner, budget and intended consumer.
- **Claim:** versioned proposition with scope, epistemic status, provenance and temporal validity.
- **Premise:** source-linked claim or declared axiom/assumption admitted under a policy.
- **Rule:** versioned inference schema with semantics, preconditions, side conditions and exceptions.
- **Inference step:** application of a rule to exact premise versions with substitutions and derivation.
- **Hypothesis:** candidate explanatory claim with stable identity, lineage, predictions and defeat conditions.
- **Argument:** structured support, attack, rebuttal, undercutter, qualification and priority relations.
- **Proof artifact:** machine-checkable or independently inspectable derivation/certificate with a declared proof format.
- **Counterexample:** evidence or model that challenges a specified claim within a declared scope.
- **Conflict set:** mutually inconsistent premises or claims with provenance and localization.
- **Reasoning branch:** isolated assumptions, search state, derivations and closure rationale.
- **Conclusion record:** qualified outcome with status, scope, proof/evidence references, uncertainty and unresolved objections.

## 4. Reasoning modes and their contracts

### 4.1 Deduction
A deductive step must cite exact premise versions, rule identity/version, substitutions and side conditions. “Proven” means derivable within a declared formal system from declared assumptions. It does not mean the premises are empirically true.

### 4.2 Induction
An inductive generalization records its sample frame, sampling process, coverage, exceptions, uncertainty and domain limits. It remains defeasible and is not relabeled as deductive proof.

### 4.3 Abduction
Abduction creates multiple candidate explanations for observed evidence. It must guard against affirming the consequent, record missing observations and derive discriminating predictions. Explanatory fit is not proof.

### 4.4 Analogy
Analogical transfer uses explicit source-to-target correspondences. Structural mismatches, unpreserved relations and transfer assumptions are recorded. Similarity does not establish identity or entailment.

### 4.5 Causal and probabilistic reasoning
Causal claims state graph/model assumptions, confounders, intervention semantics and counterfactual estimands. Probabilistic updates state priors, likelihoods, evidence dependence and calibration domain. Correlation, temporal precedence and posterior probability are not interchangeable with causal proof.

### 4.6 Defeasible reasoning and argumentation
Defaults, exceptions, rebuttals, undercutters and priorities are explicit. New evidence may defeat a supported conclusion. Argument graphs preserve incompatible positions and their provenance rather than forcing premature consensus.

## 5. Proof and solver architecture

The reasoning engine may delegate supported subproblems to SAT, SMT, first-order provers, arithmetic solvers or domain-specific checkers. Every translation pins source formula, target encoding, theory coverage, solver version and resource limits. Solver outputs are typed: satisfiable with model, unsatisfiable with certificate/core where available, unknown, timeout, unsupported, interrupted or error.

Proof production and proof checking are separate trust roles. A proof artifact must identify exact premises and rule versions. Independent checking is preferred where feasible. A natural-language explanation is not itself a proof certificate. A successful formal check certifies only the encoded proposition under the declared semantics and assumptions.

## 6. Hypothesis lifecycle and contradiction management

Hypotheses have stable identity and versioned formulations. Refinement, split, merge, rejection and revival preserve lineage. Candidate generation deliberately explores alternatives and counter-hypotheses. Comparison criteria—coverage, consistency, prediction, evidence quality, simplicity and unresolved anomalies—remain separate rather than being hidden in one opaque score.

Contradictions are localized. An inconsistent premise subset must not erase unrelated claims. Defeated conclusions are marked, preserved historically and removed from active support where required. Dependent conclusions are invalidated and recomputed. The system may use paraconsistent or non-monotonic profiles where declared; it must not silently apply classical explosion or arbitrary conflict resolution.

## 7. Conclusion status vocabulary

- **PROVEN_UNDER_ASSUMPTIONS:** formal derivation checked under pinned assumptions and logic profile.
- **SUPPORTED:** evidence supports the claim but does not entail it deductively.
- **PLAUSIBLE_HYPOTHESIS:** candidate explanation with incomplete or defeasible support.
- **REFUTED_WITHIN_SCOPE:** a checked counterexample or contradiction defeats the claim within declared scope.
- **UNDECIDED:** available reasoning has not established or refuted the claim.
- **INSUFFICIENT_EVIDENCE:** evidence coverage or quality does not meet the declared threshold.
- **INCONSISTENT_PREMISES:** relevant premise set contains unresolved contradiction.
- **OUT_OF_SCOPE:** the task exceeds the validated domain, logic profile or resource envelope.
- **INCOMPLETE_SEARCH:** bounded resources or interruption prevented closure.

These statuses are not a total truth ordering. Each conclusion retains assumptions, proof/evidence references, uncertainty and objections.

## 8. Forty procedures AL584.01–AL584.40

### AL584.01 — Reasoning contract and task typing

Define the question, target claim, domain, logic profile, admissible evidence, assumptions, resource envelope, required rigor and intended consumer before inference begins.

### AL584.02 — Premise extraction and normalization

Import active working-memory items as version-pinned premises; normalize syntax and units without erasing original statements, qualifiers, provenance or epistemic status.

### AL584.03 — Epistemic-status enforcement

Keep observation, record, fact claim, assumption, definition, axiom, rule, hypothesis, inference, estimate, prediction and unknown as distinct types.

### AL584.04 — Logic-profile selection

Select propositional, predicate, modal, temporal, probabilistic, causal, arithmetic, geometric, domain-specific or mixed reasoning profiles with declared semantics and limits.

### AL584.05 — Term and variable binding

Resolve identifiers, scopes, quantifiers, types, units and variable bindings; detect capture, shadowing, ambiguity and accidental symbol aliasing.

### AL584.06 — Rule registry and applicability

Apply versioned inference rules only when their premises, side conditions, domains and exception policies are satisfied.

### AL584.07 — Deductive inference execution

Derive conclusions that follow under the declared formal system, recording each rule application, substitutions, premises and proof obligations.

### AL584.08 — Inductive pattern inference

Generate generalizations from observations with sampling frame, selection process, counterexamples, uncertainty and domain limits explicitly recorded.

### AL584.09 — Abductive hypothesis generation

Generate multiple candidate explanations for observations; distinguish explanatory fit from proof and record alternative causes and missing evidence.

### AL584.10 — Analogical mapping and transfer

Map source and target structures through explicit correspondences; record preserved relations, mismatches, scope limits and transfer assumptions.

### AL584.11 — Causal inference and mechanism analysis

Distinguish correlation, temporal precedence, causal assumptions, interventions, confounding, mechanism evidence and counterfactual estimands.

### AL584.12 — Probabilistic and Bayesian updating

Represent priors, likelihoods, evidence dependence, model assumptions and posterior updates without treating subjective scores as calibrated probabilities.

### AL584.13 — Defeasible and non-monotonic inference

Represent defaults, exceptions, rebuttals, undercutters, priorities and withdrawn conclusions without pretending that provisional support is deductive entailment.

### AL584.14 — Argument graph construction

Represent claims, premises, support, attack, rebuttal, qualification and dependency as a typed argumentation graph with provenance.

### AL584.15 — Hypothesis registry and identity

Assign stable identities and versioned formulations to candidate hypotheses; preserve lineage across refinement, splitting, merging and rejection.

### AL584.16 — Hypothesis space expansion

Search for alternative explanations, missing variables, boundary conditions and counter-hypotheses to reduce premature closure and confirmation bias.

### AL584.17 — Hypothesis comparison and ranking

Compare candidates against declared explanatory coverage, consistency, predictive consequences, simplicity constraints, evidence quality and unresolved anomalies; keep dimensions separate.

### AL584.18 — Counterexample and falsification search

Derive observable consequences and search for counterexamples, contradiction witnesses, boundary failures and disconfirming evidence.

### AL584.19 — Constraint formulation and solving

Translate well-scoped constraints into supported solver languages; preserve translation provenance, theory coverage, solver version and resource limits.

### AL584.20 — Proof-object construction

Construct explicit derivation objects or proof certificates with typed steps, premises, substitutions, side conditions, dependencies and conclusion.

### AL584.21 — Independent proof checking

Validate proof objects with a checker independent of the generating heuristic or solver where feasible; separate checker trust from generator trust.

### AL584.22 — Satisfiability and model analysis

Distinguish satisfiable models, unsatisfiable cores, unknown results, timeout and unsupported theory; preserve witnesses or proof certificates where available.

### AL584.23 — Contradiction localization and paraconsistent handling

Detect inconsistent premise sets, isolate minimal or useful conflict sets and prevent one contradiction from collapsing unrelated reasoning domains.

### AL584.24 — Belief and conclusion revision

Revise conclusions when premises, rules, evidence or scope change; preserve previous versions, defeat reasons and downstream invalidation.

### AL584.25 — Uncertainty and evidence sufficiency

Assess evidence quality, independence, coverage, uncertainty and alternative explanations; do not convert lack of contradiction into confirmation.

### AL584.26 — Causal and temporal consistency checking

Check temporal order, causal direction, event/record/valid time and intervention semantics; reject causal claims based only on sequence or correlation.

### AL584.27 — Branching, search and backtracking

Maintain explicit reasoning branches, branch conditions, costs, checkpoints and closure reasons; backtrack without erasing prior attempts.

### AL584.28 — Premise and inference selection

Select relevant premises and rules using task context and heuristics while recording selection rationale and retaining reproducibility.

### AL584.29 — Search scheduling and resource control

Allocate bounded compute, memory, time and solver calls; prioritize proof obligations and expose incomplete search rather than fabricating closure.

### AL584.30 — External evidence acquisition requests

Identify missing premises and formulate evidence requests with expected discriminating value, provenance requirements and permitted acquisition scope.

### AL584.31 — Reasoning trace and explanation assembly

Build an inspectable operational trace from inputs, rules, derivations, alternatives, checks and uncertainty; do not equate it with an unverified narrative.

### AL584.32 — Conclusion status and qualification

Assign conclusion status such as proven-under-assumptions, supported, plausible, refuted, undecided, inconsistent or out-of-scope with explicit qualification.

### AL584.33 — Cross-domain and multi-scale reasoning

Compose domain-specific results through explicit interface contracts, units, ontologies, scale transformations and proof obligations.

### AL584.34 — Reasoning result handoff

Return typed conclusions, proof artifacts, unresolved objections, assumptions, confidence semantics, source references and scope to working memory and consumers.

### AL584.35 — Learning from verified reasoning episodes

Propose improvements to rules, heuristics and proof search from reviewed episodes; keep learned guidance separate from logical validity and require governance.

### AL584.36 — Adversarial and bias resistance

Test premise poisoning, fabricated citations, circular support, confirmation bias, goal substitution, authority laundering and strategically incomplete evidence.

### AL584.37 — Reasoning evaluation and benchmark governance

Define reproducible benchmark families for validity, soundness, completeness within scope, calibration, counterexample discovery, resource use and explanation fidelity.

### AL584.38 — Failure recovery and deterministic replay

Recover interrupted search from versioned checkpoints; replay with pinned premises, rule sets, solver versions, seeds and resource bounds where deterministic replay is possible.

### AL584.39 — Safety and action boundary enforcement

Ensure reasoning conclusions, plans and proof artifacts never grant tool permissions or authorize physical, financial, account or external actions; AL-575 remains authoritative.

### AL584.40 — Lifecycle and certification

Certify only declared logic profiles, domains, rule versions, proof checkers, solver theories, resource envelopes and threat models; expire certification when these change.

## 9. Integration contracts

- AL-583 supplies active premises, versions, context bindings, derivation artifacts and resumable checkpoints.
- AL-582 provides attention and resource scheduling signals, not truth criteria.
- AL-581 supplies grounded observations and source lineage; AL-580 supplies entity identity and relations.
- AL-579/578 temporal semantics remain authoritative for event, record, valid and forecast time.
- AL-576 skills may provide domain rules and procedures, each versioned and scoped.
- AL-577 self-model claims are premises only within their declared evidence and capability scope.
- AL-575 remains the sole action authorization boundary. Neither a proof, conclusion, plan nor confidence value grants permission to act.

## 10. Governance and implementation boundary

Rule changes, learned heuristics and knowledge promotion require review. Search guidance may improve efficiency but cannot silently change formal semantics or proof validity. Evidence acquisition is separately permission-scoped. Reasoning outputs cannot initiate external side effects.

L1 documentary specification only. No executable inference engine, theorem prover, SAT/SMT integration, proof checker, hypothesis service, causal engine, SQL migration, benchmark execution or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
