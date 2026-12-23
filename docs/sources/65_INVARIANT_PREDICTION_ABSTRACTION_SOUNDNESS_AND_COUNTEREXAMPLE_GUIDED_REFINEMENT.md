# Research 65 — Invariant Prediction, Abstraction Soundness, Counterexample-Guided Refinement and Domain Validity

**Research ID:** 65  
**Related architecture:** AL-AR04-366  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

What evidence and formal conditions are needed before a candidate invariant or generalized claim can be treated as warranted within a declared scope? How should the system distinguish empirical stability, statistical compatibility, causal invariance and formal proof, and how should counterexamples refine an abstraction without being erased?

This research supports an assurance audit. It does not claim that a single invariance method can discover universal laws.

## 2. Peters, Bühlmann & Meinshausen (2016): Invariant Causal Prediction

Jonas Peters, Peter Bühlmann and Nicolai Meinshausen. *Causal inference by using invariant prediction: identification and confidence intervals*. Journal of the Royal Statistical Society: Series B, 78(5), 947–1012 (2016).  
https://doi.org/10.1111/rssb.12167

The method uses stability of predictive relations across multiple experimental environments as evidence relevant to causal inference. The paper states assumptions under which causal predictors can be identified and discusses robustness to model misspecification.

**Engineering implication:** invariance claims must name the environments, interventions, assumptions, tested variables and identification conditions. Stability across a limited set of environments does not automatically establish a universal mechanism.

**Limitation:** conclusions depend on assumptions and environment diversity; observational stability alone may leave multiple plausible explanations.

## 3. Arjovsky et al. (2019): Invariant Risk Minimization

Martin Arjovsky, Léon Bottou, Ishaan Gulrajani and David Lopez-Paz. *Invariant Risk Minimization* (2019).  
https://arxiv.org/abs/1907.02893

IRM proposes learning representations for which an optimal classifier is shared across training environments. It is an important formalization of environment-level invariance for out-of-distribution generalization.

**Engineering implication:** an invariant objective is tied to a specific representation, loss, environment set and optimization procedure. The learned representation and its validation evidence must be versioned.

**Limitation:** the method's stated objective is not a universal guarantee of OOD generalization.

## 4. Rosenfeld, Ravikumar & Risteski (2021): Risks of IRM

Elan Rosenfeld, Pradeep Ravikumar and Andrej Risteski. *The Risks of Invariant Risk Minimization* (2021).  
https://arxiv.org/abs/2010.05761

The authors analyze conditions under which IRM and related objectives fail to recover an optimal invariant predictor, including failures under model and distribution conditions that undermine the intended generalization.

**Engineering implication:** do not accept "invariant" because a method optimizes an invariance objective. Audit the assumptions, environment diversity, model class, objective and target regime.

**Limitation:** theoretical counterexamples and studied settings do not imply that every use of IRM fails; they establish that the objective alone is not sufficient evidence.

## 5. Kamath et al. (2021): Does IRM Capture Invariance?

Pritish Kamath, Akilesh Tangella, Danica J. Sutherland and Nathan Srebro. *Does Invariant Risk Minimization Capture Invariance?* (2021).  
https://arxiv.org/abs/2101.01134

The paper identifies gaps between the idealized IRM formulation and practical approximations, and shows that learned invariance can fail even in simple settings.

**Engineering implication:** preserve the exact algorithmic formulation and approximation used; a theorem about an ideal objective cannot be silently attributed to an implemented surrogate.

**Limitation:** results concern specified formulations and settings; they do not establish universal impossibility of invariant representation learning.

## 6. Counterexample-Guided Abstraction Refinement (CEGAR)

Clarke, Grumberg, Jha, Lu and Veith (2003). *Counterexample-Guided Abstraction Refinement*. In CAV 2000 proceedings, LNCS 1855, 154–169.  
https://doi.org/10.1007/10722167_15

CEGAR uses an abstract model to make verification tractable, then checks whether an abstract counterexample corresponds to a real behavior in the concrete system. Spurious counterexamples motivate refinement; feasible counterexamples reveal actual violations.

**Engineering implication:** the audit must distinguish abstract witness from concrete counterexample and require a reproducible concretization check. Refinement must preserve the original abstraction and counterexample history.

**Limitation:** CEGAR is grounded in formal model semantics and specific verification contracts. It cannot be applied as a generic empirical truth test without a concrete model and sound abstraction relation.

## 7. Cousot & Cousot: Abstract Interpretation and Soundness

Patrick Cousot and Radhia Cousot. *Abstract Interpretation: A Unified Lattice Model for Static Analysis of Programs by Construction or Approximation of Fixpoints* (POPL 1977).  
https://doi.org/10.1145/512950.512973

Abstract interpretation formalizes sound approximation between concrete and abstract semantics. Soundness depends on the abstraction/concretization relation and transfer functions; imprecision can remain even when soundness is preserved.

**Engineering implication:** an abstraction claim must retain its concrete-to-abstract mapping and the exact property-preservation contract. A successful abstract proof is meaningful only under the relevant soundness relation.

**Limitation:** formal soundness in a defined semantic model does not establish that the model accurately represents a physical system.

## 8. Rosen (2025): Scientific Theory and Possibility / Domain Validity

*Scientific Theory and Possibility*, Erkenntnis (2025).  
https://doi.org/10.1007/s10670-025-00939-3

The discussion treats effective theories as empirically adequate over restricted circumstances and emphasizes resilience within tested circumstances while remaining open to defeaters and theory change.

**Engineering implication:** represent the domain of validity as an evidence-linked envelope rather than a universal label. Re-audit when new conditions, defeaters or theory changes appear.

**Limitation:** philosophical analysis clarifies concepts and warrant boundaries; it is not an operational test protocol by itself.

## 9. Formal Methods Manifesto (2010): Soundness and Completeness Trade-offs

Dagstuhl Manifesto, *Modeling, Analysis, and Verification — The F* (2010).  
https://drops.dagstuhl.de/storage/03dagstuhl-manifestos/volume001/issue01/DagMan.1.1.21/DagMan.1.1.21.pdf

The manifesto describes formal verification methods including abstract interpretation and highlights practical trade-offs between soundness and completeness, including false alarms and missed properties.

**Engineering implication:** an audit must state whether a method is sound, complete, bounded, approximate or heuristic and preserve its false-positive/false-negative behavior. "No counterexample found" cannot be read as proof when the method is incomplete.

**Limitation:** formal-method guarantees are relative to the modeled system, semantics and checker assumptions.

## 10. Synthesis for IThink

1. Every invariant claim needs a precise definition, class, owner, version and scope.
2. Evidence from multiple environments matters only if those environments vary along relevant dimensions.
3. Environment count is not a substitute for intervention diversity or mechanism-relevant coverage.
4. Predictive invariance is not causal invariance.
5. Statistical non-rejection is not proof of equality or invariance.
6. Formal proof is conditional on its theory, assumptions and semantics.
7. Bounded checking must not be reported as unbounded proof without a completeness argument.
8. Abstract counterexamples require concretization; real counterexamples must not be dismissed as spurious.
9. Failed, censored, aborted and inconclusive tests must remain visible.
10. Scope written after observing a counterexample is post-hoc and requires independent prospective validation.
11. Evidence derived from the same cohort, source, instrument or pipeline is not independent replication.
12. Candidate-search multiplicity and validation leakage can inflate apparent support.
13. Abstraction loss can erase the distinction that explains an exception.
14. A stable pattern is a scoped empirical result until stronger warrant is supplied.
15. Re-audit is required after claim, theory, model, instrument or context changes.

## 11. Mapping to AL-366

AL-366 consumes AL-133 candidate invariant/generalization records, AL-326 abstraction/applicability governance records, AL-350 cross-owner transfer reconciliation where relevant, and canonical formal, statistical, causal and scientific evidence receipts. It audits claim-to-warrant fidelity, evidence dependence, environment coverage, counterexample disposition, scope timing, validation leakage and downstream use.

It does not generate invariants, abstractions, counterexamples, experiments, causal models or proofs. It does not modify scopes or beliefs.

## 12. Evidence boundary

The cited work supports the distinctions between predictive and causal invariance, the conditional nature of invariant learning, formal abstraction soundness, concretization of abstract counterexamples, and scoped empirical adequacy. AL-366 is an engineering assurance proposal. It requires owner review, pinned schemas, fixtures, experiments and independent validation. No runtime tests, benchmarks, target-domain experiments or independent validation were performed.
