# AL-518 — Invariants and Read-Only Views

**Version:** 1.0 · **Date:** 2026-12-23 · **Status:** normative specification; implementation not assessed.

## Normative invariant catalogue

- **INV-518-001 — Source situation pinned.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-002 — Target situation pinned.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-003 — Transfer target explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-004 — Task envelope explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-005 — Source capability evidenced.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-006 — Source support level recorded.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-007 — Target support level recorded.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-008 — Surface differences separated.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-009 — Structural differences separated.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-010 — Representation differences separated.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-011 — Domain differences recorded.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-012 — Mechanism differences recorded.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-013 — Mapping owner identified.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-014 — Candidate mapping not accepted implicitly.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-015 — Accepted mapping receipt required.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-016 — Unmatched source elements retained.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-017 — Unmatched target elements retained.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-018 — Rejected mappings retained.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-019 — Mapping scope explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-020 — Mapping revision pinned.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-021 — Invariant owner identified.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-022 — Invariant evidence required.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-023 — Validity domain explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-024 — Preconditions explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-025 — Contextual boundaries explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-026 — Regime changes considered.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-027 — Transfer distance multidimensional.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-028 — No unsupported scalar transfer score.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-029 — Near transfer distinguished.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-030 — Far transfer distinguished.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-031 — Transfer rubric validated.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-032 — Accessibility checked.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-033 — Ambiguous task excluded.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-034 — Negative transfer checked.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-035 — Counterexample included.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-036 — Boundary case included.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-037 — Mechanism-change case included.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-038 — Insufficient-information case included.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-039 — Transfer failure scoped.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-040 — No global learner deficit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-041 — Generalization based on multiple cases.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-042 — Cases independently characterized.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-043 — Entity mapping explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-044 — Relation mapping explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-045 — Quantifier explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-046 — Scope explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-047 — Necessary vs sufficient distinguished.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-048 — Universal vs statistical distinguished.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-049 — Causal vs correlational distinguished.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-050 — Deterministic vs probabilistic distinguished.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-051 — Counterexamples retained.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-052 — Alternative rules retained.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-053 — Generalization owner receipt required.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-054 — Candidate not treated as accepted.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-055 — Rule revision pinned.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-056 — Abstraction provenance retained.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-057 — No unrestricted induction.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-058 — No detail erasure.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-059 — Contradiction triggers review.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-060 — Restricted generalization remains traceable.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-061 — Factual baseline pinned.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-062 — Antecedent explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-063 — Intervention semantics explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-064 — Observation vs intervention distinguished.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-065 — Held-fixed variables explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-066 — Propagated variables explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-067 — Exogenous conditions explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-068 — Causal model revision pinned.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-069 — Model assumptions recorded.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-070 — Model validity domain checked.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-071 — Logical consistency checked.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-072 — Physical feasibility separately checked.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-073 — Operational feasibility separately checked.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-074 — Safety feasibility separately checked.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-075 — Causal identifiability assessed.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-076 — Conditioning vs do-operation distinguished.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-077 — Parameter perturbation distinguished.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-078 — Simulation vs observation distinguished.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-079 — Counterfactual branch isolated.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-080 — No hypothetical fact contamination.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-081 — Sensitivity considered.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-082 — Alternative models considered.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-083 — Uncertainty preserved.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-084 — Model-relative label explicit.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-085 — Empirical validation not inferred.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-086 — No causal claim from correlation alone.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-087 — No real intervention from speculation.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-088 — High-risk human review.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-089 — Owner receipts required.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-090 — Missing owner means blocked or unknown.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-091 — Transfer evidence returned to AL-436/517.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-092 — AL-437 remains abstraction owner.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-093 — AL-513 remains correspondence owner.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-094 — AL-514 supplies contextual relevance.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-095 — AL-144 records actual execution.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-096 — Stale model invalidates result.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-097 — Stale mapping invalidates result.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-098 — Stale context invalidates result.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-099 — No runtime or CI claim without execution.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-518-100 — Assurance scope declared.** The implementation and every assurance dossier MUST preserve this property; violation invalidates the affected scope.

## Read-only views

### V518.01 — Transfer case and context comparison
Source/target context, task envelope, surface/structural differences and status.
**Access:** read-only projection; no owner-store mutation, truth reclassification, mapping acceptance or factual-world mutation.

### V518.02 — Structural correspondence audit
Candidate/accepted mappings, unmatched entities, relation pairs, rejected mappings and owner receipts.
**Access:** read-only projection; no owner-store mutation, truth reclassification, mapping acceptance or factual-world mutation.

### V518.03 — Transfer validity and boundary register
Invariants, preconditions, mechanism assumptions, validity domain, regime boundaries and negative-transfer risks.
**Access:** read-only projection; no owner-store mutation, truth reclassification, mapping acceptance or factual-world mutation.

### V518.04 — Generalization and counterexample register
Candidate rules, quantified scope, supporting cases, counterexamples, alternatives and owner acceptance.
**Access:** read-only projection; no owner-store mutation, truth reclassification, mapping acceptance or factual-world mutation.

### V518.05 — Counterfactual query specification
Factual baseline, antecedent, intervention semantics, held-fixed variables, propagated variables and model revision.
**Access:** read-only projection; no owner-store mutation, truth reclassification, mapping acceptance or factual-world mutation.

### V518.06 — Feasibility and identifiability audit
Logical, physical, operational, safety and causal-identifiability states shown separately.
**Access:** read-only projection; no owner-store mutation, truth reclassification, mapping acceptance or factual-world mutation.

### V518.07 — Transfer and counterfactual evidence
Observed task results, model-conditional results, sensitivity, alternative models and evidence provenance.
**Access:** read-only projection; no owner-store mutation, truth reclassification, mapping acceptance or factual-world mutation.

### V518.08 — Scenario branches and assurance dashboard
Isolated hypothetical branches, stale dependencies, unresolved questions and scoped assurance states.
**Access:** read-only projection; no owner-store mutation, truth reclassification, mapping acceptance or factual-world mutation.

## View governance

All views are revision-pinned projections over canonical source, target, evidence, model and owner records. They MUST expose missing data, contradictory evidence, rejected mappings, scope and status rather than silently filtering them. A view is not a second source of truth. Hypothetical branches remain isolated from factual world-state stores.
