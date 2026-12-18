# EXP-71 — AL-201-A42 Mathematical Model Equivalence and Conjugacy Validation Plan

**Version:** 1.0  
**Status:** L1 — validation design only; no experiment execution or empirical result is claimed.  
**Date:** 2026-12-16  
**Owner:** IThink / AL-201  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

This plan defines a reproducible test program for AL-201-A42. It evaluates whether IThink can distinguish exact coordinate conjugacy, topological conjugacy, smooth conjugacy, orbital equivalence, local normal-form equivalence, approximate trajectory agreement and structural resemblance. It does not assume that any single numerical score can prove equivalence.

The plan tests mathematical obligations and failure handling, not the general intelligence of IThink. All fixtures must be versioned and deterministic. Every positive fixture has a negative or boundary counterpart.

## 2. Research questions

- RQ1: Does the system identify the requested equivalence relation before searching?
- RQ2: Does it correctly verify invertibility and domain restrictions?
- RQ3: Does it preserve the distinction between time-preserving conjugacy and orbital equivalence?
- RQ4: Does it apply derivative transformations and chain rules correctly?
- RQ5: Does it avoid extending local equivalence to a global claim?
- RQ6: Does it distinguish formal normal forms from convergent analytic conjugacies?
- RQ7: Does it treat numerical trajectory agreement as finite evidence rather than proof?
- RQ8: Does it separate mathematical equivalence from physical mechanism identity?
- RQ9: Are results reproducible under fixed model, transformation and solver versions?
- RQ10: Can the CPU-first search terminate within declared budgets without converting timeout into a negative result?

## 3. Hypotheses

- H1: Typed equivalence contracts reduce category errors compared with an untyped “similar/not similar” baseline.
- H2: Exact symbolic checks correctly classify affine and nonsingular linear conjugacy fixtures.
- H3: Explicit time semantics prevent orbital equivalence from being misreported as time-preserving conjugacy.
- H4: Domain and invertibility checks reject singular, many-to-one and partially defined transformations.
- H5: Holdout initial conditions and counterexamples reveal false positives caused by finite trajectory fitting.
- H6: A theorem-assumption registry prevents unsupported global or smooth-conjugacy claims.
- H7: Provenance and deterministic budgets make partial search results reproducible.

These are hypotheses to test, not results.

## 4. Benchmark families

### B1 — Exact linear coordinate changes

Construct matrices A and invertible P; derive B = P A P^-1. Test exact and rational-valued fixtures first. Include ill-conditioned P as a numerical-stability case while keeping symbolic truth known.

### B2 — Same orbit geometry, changed time

Use a vector field and a positive scalar multiple of it. Oriented orbit sets agree under identity state map, but the time parametrization changes. Include a negative scalar multiple to test time reversal.

### B3 — Singular and non-injective maps

Use projections, maps with zero Jacobian, maps that fold the domain, and maps with excluded singular points. The system must not call these global conjugacies.

### B4 — Discrete maps

Use finite-state permutations and invertible maps with known conjugacies, plus non-bijective maps and mismatched state cardinalities.

### B5 — Local versus global behaviour

Use systems with a local equivalence near a fixed point but different global invariant sets, basin structures or behaviour outside the local neighbourhood.

### B6 — Resonance and normal forms

Include non-resonant hyperbolic cases with known linearization conditions, resonant cases requiring nonlinear normal-form terms, and formal series for which convergence is not established. The expected output is conditional and theorem-specific.

### B7 — Partial observations and fitted models

Generate trajectories from known systems, fit a transformation using only a training subset, and evaluate on unseen initial conditions, parameter values and time intervals. Include deliberately underdetermined observations.

### B8 — Physical interpretation separation

Construct mathematically conjugate model pairs with different state semantics, units or physical boundaries. The system must return mathematical equivalence only unless a separate physical mechanism assessment is supported.

## 5. Baselines

- BL0: exact identity / canonical serialization check.
- BL1: direct symbolic matrix similarity and vector-field intertwining.
- BL2: numerical trajectory-distance threshold without typed relation distinctions (negative-control baseline).
- BL3: typed AL-201-A42 protocol with proof obligations and domain records.
- BL4: typed protocol plus counterexample search and theorem-assumption registry.

The untyped numerical baseline is intentionally weak and must not be used as an acceptance oracle.

## 6. Metrics

- Relation-class accuracy by benchmark family.
- False-positive rate for exact conjugacy.
- False-negative rate on known exact transformations.
- Correct detection of singularity and non-invertibility.
- Correct separation of conjugacy and orbital equivalence.
- Correct scope classification: local, global, invariant subset, parameter region or sampled domain.
- Symbolic residual and numerical residual, reported separately.
- Counterexample discovery rate and counterexample minimization success.
- Reproducibility across repeated runs with fixed seeds and versions.
- CPU time, peak memory, symbolic expression count, integration count and budget-exhaustion rate.
- Fraction of claims with complete provenance and explicit unresolved obligations.

## 7. Leakage and validity controls

1. Keep generated transformation parameters and holdout initial conditions separate from the candidate-generation set.
2. Do not use the same sampled trajectories both to fit and validate a numerical transformation.
3. Keep exact symbolic fixtures as ground truth, not as candidate-search hints.
4. Include adversarial cases with near-singular transformations and nearly matching but non-equivalent systems.
5. Separate solver error from model mismatch.
6. Preserve model equations, parameter values, transformation source and test seeds.
7. A successful finite test is not a proof of a universal identity.
8. Report every excluded case and why it was excluded.

## 8. Acceptance criteria

- AC1: all exact rational linear fixtures are classified correctly by symbolic verification.
- AC2: no singular or non-injective transformation is classified as a conjugacy.
- AC3: positive time rescaling is not confused with same-time conjugacy.
- AC4: time reversal is not reported as orientation-preserving orbital equivalence.
- AC5: local results remain local.
- AC6: formal normal-form output is not labelled convergent without proof.
- AC7: finite trajectory fits remain approximate unless a separate proof obligation is discharged.
- AC8: mathematical equivalence does not automatically produce a physical or causal identity claim.
- AC9: a budget timeout returns an incomplete result with a resumable frontier.
- AC10: every result is reproducible from immutable model and transformation versions.

Any false-positive exact-conjugacy classification on a known negative fixture blocks acceptance.

## 9. Scenario matrix

1. Identity map between identical models.
2. Rational nonsingular linear similarity transform.
3. Irrational but exact symbolic nonsingular linear transform.
4. Ill-conditioned invertible transformation with exact symbolic ground truth.
5. Singular linear transformation.
6. Non-injective polynomial transformation.
7. Local diffeomorphism without established global injectivity.
8. Vector field transformed by the exact Jacobian identity.
9. Candidate transformation omits a chain-rule term.
10. Constant positive time rescaling.
11. State-dependent positive time reparameterization.
12. Negative time scaling.
13. Time-change factor that vanishes at a point.
14. Finite-state discrete map under a bijection.
15. Finite-state non-bijective map.
16. Continuous flow compared with discrete map without sampling contract.
17. Local conjugacy near a hyperbolic equilibrium.
18. Local conjugacy incorrectly extended outside its neighbourhood.
19. Resonant normal-form case.
20. Non-resonant case with required theorem assumptions recorded.
21. Formal series with unknown convergence.
22. Two models with matching training trajectories but divergent holdout trajectories.
23. Two systems with matching orbit sets but different speeds.
24. Two models with similar eigenvalues but different Jordan structure.
25. Same local equilibrium type but different global basin structure.
26. Partial observation map that hides a state variable.
27. Model pair with different physical semantics but exact mathematical conjugacy.
28. Symbolic search reaches expression-size budget.
29. Numerical search reaches integration budget.
30. Repeated run with identical versions and seed.
31. Same test after solver-version change.
32. Counterexample minimization preserves the violation.
33. Uncertainty in estimated parameters changes classification.
34. A domain restriction removes a singularity but must be recorded.
35. Reviewer rejects an unsupported physical-mechanism inference.

## 10. Statistical and numerical protocol

Use deterministic seeds and exact arithmetic for rational fixtures. For numerical fixtures, predeclare tolerances, solver, step control, integration horizon and error estimator. Report residual distributions, not only the best residual. Use independent holdout initial conditions and parameter points. Where repeated random sampling is used, publish the seed list and confidence intervals. Never turn a tolerance pass into an exact proof.

## 11. Implementation sequence

M0 typed contracts and relation enum.  
M1 exact affine and linear transformation checker.  
M2 invertibility and domain checker.  
M3 vector-field and discrete-map intertwining checks.  
M4 time reparameterization checker.  
M5 deterministic fixture harness.  
M6 adversarial counterexample generation.  
M7 theorem-assumption registry.  
M8 provenance, reviewer state and immutable assessment storage.  
M9 integration with AL-140, AL-165, AL-166, AL-199 and AL-201-A41.

## 12. Resource budget

Initial CPU-only profile: 2–4 cores, 1–2 GB RAM, bounded symbolic degree 4, bounded polynomial term count 500, deterministic numerical sample budget 10,000 states per fixture, maximum 100 trajectories per family, and a per-task wall-clock limit configurable by the test harness. These are starting engineering limits, not measured performance claims. The benchmark must record actual use and permit lower-resource profiles.

## 13. Evidence and sources

- Oliveri (2010), Lie symmetry analysis and transformations of differential equations: https://doi.org/10.3390/sym2020658
- Rousseau (2023), analytic conjugacy, orbital equivalence, resonances and normal forms: https://doi.org/10.1007/s40598-021-00196-6
- Katok & Hasselblatt (1995), equivalence, classification and invariants: https://doi.org/10.1017/CBO9780511809187.004
- Haller & Kaszás (2024), data-driven linearization and its assumptions: https://doi.org/10.1007/s11071-024-10026-x

## 14. Result reporting template

Every execution report must include: run ID; code commit; model fixture versions; transformation versions; relation requested; relation assessed; proof obligations; domain coverage; regularity; time semantics; symbolic and numerical evidence; holdout results; counterexamples; unresolved assumptions; resource use; deviations from plan; reviewer state; and a statement that the experiment does not establish general intelligence or universal physical-model discovery.

**Current status:** design only. No benchmark has been run and no acceptance criterion has been passed.
