# Research 114 — Logical, Causal, Counterfactual Reasoning and Decision Analysis

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-415.  
**Status:** public research and official guidance reviewed; source assumptions and limits are recorded below.

## 1. Judea Pearl — An Introduction to Causal Inference (2011)
- University of California eScholarship: https://escholarship.org/uc/item/5wk4j60p
- Summarizes structural causal models and emphasizes assumptions underlying causal claims, as well as distinct queries about interventions, counterfactuals and direct/indirect effects.
- **AL-415 implication:** causal claims must expose their assumptions and target query; observed association is not interchangeable with intervention or counterfactual reasoning.

## 2. Stanford Encyclopedia of Philosophy — Causal Models
- https://plato.stanford.edu/entries/causal-models/
- Provides an academic overview of causal models, interventions and do-calculus, including conditions under which observational quantities can identify intervention quantities.
- **AL-415 implication:** identification is a separate question from estimation. A query may be non-identifiable under the available graph and assumptions.

## 3. Structural Counterfactuals: A Brief Introduction
- Cognitive Science, Wiley: https://onlinelibrary.wiley.com/doi/full/10.1111/cogs.12065
- Introduces structural counterfactual semantics and highlights the role of structural mechanisms and assumptions in deriving counterfactuals from observations.
- **AL-415 implication:** individual-case counterfactuals require more than population-level association; the model and cross-world assumptions must be explicit.

## 4. NASA Systems Engineering Handbook — Decision Analysis
- https://www.nasa.gov/reference/6-8-decision-analysis/
- Describes decision analysis as support for decision-making bodies, including alternatives, criteria, evaluation methods and uncertainty. It notes that analysis effort should fit decision complexity and consequences.
- **AL-415 implication:** analysis and recommendation are distinct from decision authority; alternatives, criteria, methods and uncertainty must be documented.
- Additional trade-study reference: https://www.nasa.gov/reference/system-engineering-handbook-appendix/

## 5. NIST AI Risk Management Framework 1.0
- Official publication: https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.100-1.pdf
- Discusses validity, reliability, robustness, ongoing testing/monitoring and the need for human intervention where systems cannot detect or correct errors.
- **AL-415 implication:** reasoning systems need context-specific validation, robustness assessment, limitation disclosure and escalation boundaries.

## 6. Explicit research limits

1. Structural causal models are one formal family, not a universal solution to every causal question.
2. Causal graphs encode assumptions; graph structure is not automatically discovered truth.
3. Identifiability depends on the target estimand, graph, data and assumptions.
4. Counterfactuals are model-relative and depend on structural mechanisms and cross-world assumptions.
5. Simulation output is conditional on simulator structure, parameters and initial conditions.
6. NASA guidance is systems-engineering guidance, not a universal law of reasoning.
7. NIST AI RMF is a voluntary risk-management framework; it does not validate any IThink result.
8. No source establishes that AL-415's specific algorithms or invariants are empirically validated.

## 7. Non-claims

- No claim that AL-415 has discovered true causal structure from correlation alone.
- No claim that counterfactual outcomes are observed facts.
- No guarantee of causal identification, point estimates or accurate simulation.
- No autonomous decision authority, professional advice or authorization to perform experiments.
- No claim of consciousness, sentience or universal correctness.
