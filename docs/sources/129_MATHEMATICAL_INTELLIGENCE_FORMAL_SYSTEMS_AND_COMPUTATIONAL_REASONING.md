# Research 129 — Mathematical Intelligence, Formal Systems and Computational Reasoning

**Prepared:** 2026-12-23  
**Purpose:** methodological and standards grounding for AL-AR04-430.  
**Status:** selected primary documentation and standards references; this dossier does not validate the proposed architecture.

## 1. Lean Language Reference — Lean 4
- https://lean-lang.org/doc/reference/latest
- Describes Lean as an interactive theorem prover based on dependent type theory, used in advanced mathematics and software verification. Its core theory is checked by a small kernel; tactics and automation construct terms that are then checked by that kernel.
- **AL-430 implication:** separate proof search/tactics from the trusted proof checker; preserve theory and kernel provenance.
- **Limit:** Lean is one possible proof-assistant backend, not a required or exclusive architecture for IThink.

## 2. Theorem Proving in Lean 4 — Avigad, de Moura, Kong and Ullrich
- https://leanprover.github.io/theorem_proving_in_lean4/
- Describes propositions as types, proofs as terms, dependent type theory, definitions, tactics, rewriting and formal verification.
- **AL-430 implication:** represent propositions and proof artifacts with explicit types and make proof checking a distinct stage.
- **Limit:** formalization in one foundational system does not establish empirical truth of a model's premises.

## 3. Mathematics in Lean — Lean Community
- https://leanprover-community.github.io/mathematics_in_lean/
- Practical guide to formalizing mathematics through definitions, statements and proofs in Lean 4, with feedback and machine checking.
- **AL-430 implication:** mathematical objects, statements and proof terms must be represented explicitly rather than inferred from untyped prose alone.

## 4. SMT-LIB Standard, Version 2.7
- https://smt-lib.org/language.shtml
- https://smt-lib.org/papers/smt-lib-reference-v2.7-r2025-07-07.pdf
- Specifies common languages and background theories for satisfiability modulo theories. The problem is whether a formula has a model under a declared theory; the result depends on logic, theory and input fragment.
- **AL-430 implication:** solver outputs must include logic/theory, supported fragment and result status; SAT/UNSAT/UNKNOWN are not interchangeable.
- **Limit:** SMT solving covers specified fragments and does not replace general mathematical proof or human interpretation.

## 5. IEEE 754-2019 — Standard for Floating-Point Arithmetic
- https://standards.ieee.org/ieee/754/6210/
- Specifies floating-point interchange and arithmetic formats, operations and exception handling for binary and decimal arithmetic.
- **AL-430 implication:** numerical computation must record representation, precision, rounding and exceptional behavior rather than treating machine arithmetic as exact real arithmetic.
- **Limit:** compliance with floating-point arithmetic standards does not itself prove numerical stability or application correctness.

## 6. NIST — Guide to the Expression of Uncertainty in Measurement (GUM) resources
- https://www.nist.gov/pml/nist-technical-note-1297
- https://www.nist.gov/pml/nist-technical-note-1297/nist-tn-1297-5-combined-standard-uncertainty
- NIST guidance describes combined standard uncertainty and propagation of uncertainty components, including covariance where relevant.
- **AL-430 implication:** uncertainty is a modeled quantity; propagate it through equations with stated assumptions and dependence rather than dropping it during calculation.
- **Limit:** the applicable uncertainty model depends on the measurand, measurement procedure and distributional assumptions.

## 7. NIST Uncertainty Machine
- https://uncertainty.nist.gov/
- Implements uncertainty evaluation methods described in GUM and Monte Carlo supplements, including correlated inputs and uncertainty budgets.
- **AL-430 implication:** analytical propagation and Monte Carlo propagation are alternative methods with explicit applicability, not universal interchangeable buttons.

## 8. Synthesis and architectural decisions

1. Typed formal representations are needed to distinguish objects, propositions and proofs.
2. Proof search must be separated from trusted proof checking.
3. A proof certificate establishes derivability relative to a formal foundation and its axioms, not empirical truth.
4. SMT and other solvers return results relative to declared theories and supported fragments.
5. Exact symbolic computation and floating-point approximation are separate computational regimes.
6. Numerical correctness requires attention to rounding, conditioning, stability and error propagation.
7. Measurement uncertainty and computational roundoff are different sources and should be represented separately.
8. Mathematical models must preserve empirical premises and limits when integrated with AL-429 and engineering domains.

## 9. Non-claims

- No claim that Lean or any one proof assistant is the only acceptable foundation.
- No claim that every mathematical problem is decidable or solvable by automated search.
- No claim that timeout or failed search disproves a theorem.
- No claim that a checked proof validates empirical assumptions.
- No claim that floating-point output equals exact real arithmetic.
- No claim that a solver result extends beyond its declared logic/theory.
- No claim that AL-430 is implemented or empirically validated.
