# AL-522 — Causal Reasoning Invariants and Read-Only Views

**Version:** 1.0 · **Date:** 2026-12-23 · **Status:** normative specification; implementation not assessed.

## Normative invariant catalogue

- **INV-522-001 — Causal question is explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-002 — Treatment or exposure is operationally defined.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-003 — Comparator is defined.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-004 — Outcome is operationally defined.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-005 — Target population is defined.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-006 — System boundary is defined.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-007 — Context is recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-008 — Time horizon is explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-009 — Intervention version is recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-010 — Estimand is distinguished from estimator.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-011 — Association is not causal effect.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-012 — Prediction is not causal effect.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-013 — Temporal precedence alone is insufficient.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-014 — Mechanistic plausibility is not proof.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-015 — Graph edge has declared semantics.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-016 — Graph edge has rationale.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-017 — Unknown edges remain unknown.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-018 — Disputed edges remain disputed.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-019 — Alternative graphs are retained.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-020 — Graph scope is explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-021 — Variable definitions are versioned.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-022 — Units are explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-023 — Temporal resolution is explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-024 — Exogenous factors are represented.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-025 — Disturbances are represented.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-026 — Structural equations preserve provenance.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-027 — DAG assumptions are declared.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-028 — Feedback is not silently removed.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-029 — Dynamic models declare time indexing.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-030 — Mechanistic links have evidence status.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-031 — Confounders are considered.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-032 — Mediators are distinguished.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-033 — Colliders are distinguished.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-034 — Selection variables are considered.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-035 — Reverse causation is considered.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-036 — Measurement error is considered.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-037 — Time-varying confounding is considered.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-038 — Treatment-confounder feedback is considered.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-039 — Interference is considered.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-040 — Positivity is assessed.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-041 — Consistency assumptions are declared.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-042 — Treatment versions are explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-043 — Missingness and censoring are considered.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-044 — Adjustment set is justified.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-045 — Post-treatment adjustment is reviewed.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-046 — Causal sufficiency is not presumed.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-047 — Unmeasured confounding is disclosed.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-048 — Instrument assumptions are explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-049 — Proxy limitations are recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-050 — Sampling process is represented.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-051 — Identification precedes estimation.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-052 — Non-identification is reported.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-053 — Estimand is linked to model.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-054 — Estimator matches estimand.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-055 — Diagnostics are design-specific.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-056 — Sensitivity analysis is recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-057 — Negative controls are interpreted cautiously.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-058 — Placebo tests are recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-059 — Refutation is not proof of truth.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-060 — Estimate uncertainty is retained.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-061 — Observation is distinct from conditioning.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-062 — Conditioning is distinct from intervention.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-063 — do-operation semantics are explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-064 — Physical intervention is distinct from simulation.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-065 — Intervention dose is recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-066 — Intervention timing is recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-067 — Adherence is recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-068 — Co-interventions are recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-069 — Spillovers are considered.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-070 — Action authorization is external.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-071 — Counterfactual has explicit target unit or population.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-072 — Factual history is preserved.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-073 — Alternative condition is explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-074 — Outcome horizon is explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-075 — Model assumptions are explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-076 — Individual counterfactual is not observed fact.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-077 — Potential outcomes are distinguished.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-078 — Hypothetical scenario is labeled.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-079 — Cross-world assumptions are disclosed.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-080 — Counterfactual uncertainty is retained.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-081 — Causal discovery algorithm is versioned.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-082 — Discovery data snapshot is recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-083 — Discovery assumptions are explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-084 — Equivalence class is preserved.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-085 — Unresolved edge orientation is preserved.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-086 — Background constraints are recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-087 — Preprocessing is traceable.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-088 — Stability analysis is recorded.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-089 — Discovered graph is a candidate.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-090 — Discovery does not promote truth.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-091 — Mechanism includes intermediate states.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-092 — Mechanism includes enabling conditions.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-093 — Mechanism includes inhibiting conditions.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-094 — Mechanism includes delays and thresholds.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-095 — Feedback paths are represented.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-096 — Intermediate signatures are predicted.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-097 — Mechanism links have evidence class.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-098 — Competing mechanisms are retained.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-099 — Mechanism owner reviews validity.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-100 — Narrative alone is insufficient.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-101 — Effect heterogeneity is represented.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-102 — Transport target is explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-103 — Invariance assumptions are explicit.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-104 — Context changes are considered.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-105 — Generalization authority remains AL-437.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-106 — Transfer assessment remains AL-518.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-107 — Context relevance remains AL-514.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-108 — Causal model pluralism is retained.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-109 — Uncertainty sources are not collapsed.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-110 — Model weights and priors are disclosed.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-111 — AL-519 owns hypothesis/test orchestration.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-112 — AL-520 owns cumulative synthesis.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-113 — AL-521 owns contradiction episodes.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-114 — AL-512 owns claim qualification.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-115 — AL-041/435 own epistemic state.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-116 — AL-477 owns model validity.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-117 — AL-113 owns canonical world state.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-118 — AL-144 records actual execution.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-119 — Domain owners authorize interventions.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-522-120 — Missing owner receipt remains unresolved.** The implementation and every causal dossier MUST preserve this property; violation invalidates the affected scope.

## Read-only views

### V522.01 — Causal question and estimand
Treatment, comparator, outcome, target population, context, time horizon, estimand and eligibility.
**Access:** read-only projection. It MUST NOT alter causal claims, canonical epistemic state, factual world state, or authorize interventions.

### V522.02 — Causal model and graph alternatives
Variables, directed edges, structural assumptions, exogenous factors, feedback, equivalence classes and disputed links.
**Access:** read-only projection. It MUST NOT alter causal claims, canonical epistemic state, factual world state, or authorize interventions.

### V522.03 — Mechanism traceability
Entities, activities, intermediate states, enabling/inhibiting conditions, flows, delays, signatures and evidence status.
**Access:** read-only projection. It MUST NOT alter causal claims, canonical epistemic state, factual world state, or authorize interventions.

### V522.04 — Confounding and identification
Candidate confounders, mediators, colliders, selection, positivity, interference, adjustment sets and identification derivations.
**Access:** read-only projection. It MUST NOT alter causal claims, canonical epistemic state, factual world state, or authorize interventions.

### V522.05 — Estimation and refutation
Estimator, diagnostics, sensitivity, negative controls, placebo tests, robustness and residual uncertainty.
**Access:** read-only projection. It MUST NOT alter causal claims, canonical epistemic state, factual world state, or authorize interventions.

### V522.06 — Intervention and counterfactual contracts
do-semantics, physical/simulated distinction, intervention version, factual history, alternative condition and outcome horizon.
**Access:** read-only projection. It MUST NOT alter causal claims, canonical epistemic state, factual world state, or authorize interventions.

### V522.07 — Transportability and model uncertainty
Source/target context, invariance assumptions, effect modification, competing models and uncertainty components.
**Access:** read-only projection. It MUST NOT alter causal claims, canonical epistemic state, factual world state, or authorize interventions.

### V522.08 — Causal dossier and owner decisions
AL-512/041/435/477/519/520/521 links, domain authorization, execution provenance, dissent and epistemic status.
**Access:** read-only projection. It MUST NOT alter causal claims, canonical epistemic state, factual world state, or authorize interventions.

## View governance

All views MUST be revision-pinned, provenance-preserving and scope-explicit. They MUST expose alternative graphs, disputed edges, identification failure, unmeasured-confounding limitations, context boundaries and authorization state. A read-only view MUST NOT convert an association, discovered edge, simulation or counterfactual into a canonical fact.
