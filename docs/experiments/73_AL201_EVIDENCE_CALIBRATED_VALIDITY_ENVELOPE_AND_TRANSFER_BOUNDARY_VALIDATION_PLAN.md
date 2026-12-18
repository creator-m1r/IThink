# EXP-73 — AL-201-A44 Evidence-Calibrated Validity Envelope and Transfer-Boundary Validation Plan

**Версия:** 1.1  
**Статус:** L1 — план валидации; исполнение экспериментов и эмпирические результаты не заявляются.  
**Date:** 2026-12-16  
**Owner:** IThink / AL-201  
**Source owners:** AL-199, AL-140, AL-204, AL-166, AL-200  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

EXP-73 validates the composition of versioned scope, predictive-validation, uncertainty, regime and boundary evidence into a claim-specific validity envelope. It tests that formal bounds, numerical residuals, statistical estimates, empirical holdout results and exploratory simulations remain distinct. AL-199 owns scope checking, AL-140 owns physical uncertainty and validation, AL-204 owns bifurcation discovery, AL-200 owns experiment selection, and AL-201-A44 owns the cross-source envelope and certificate protocol.

## 2. Research questions

- RQ1: Does the algorithm bind validity to an exact claim, model version, intended use, metric, tolerance and horizon?
- RQ2: Does it preserve the joint constrained validity space, including disconnected and non-convex regions?
- RQ3: Does it keep formal bounds, numerical residuals, statistical estimators and empirical results distinct?
- RQ4: Does it avoid unjustified aggregation and double counting of correlated uncertainty?
- RQ5: Does it distinguish supported, refuted and unknown regions?
- RQ6: Does it preserve boundary uncertainty and non-smooth/stratified topology?
- RQ7: Does it prevent transfer through unjustified coordinate or semantic mappings?
- RQ8: Does it invalidate stale certificates when material dependencies change?
- RQ9: Does it select discriminating tests for unresolved boundary regions?
- RQ10: Are partial envelopes deterministic, reproducible and resumable under CPU/memory budgets?

## 3. Hypotheses

- H1: A typed claim/use contract prevents inappropriate reuse of a validity envelope across different target metrics or horizons.
- H2: Evidence-class separation reduces false rigorous-certification claims.
- H3: Explicit supported/refuted/unknown regions prevent untested regions from being mislabeled as failures or successes.
- H4: Dependency graphs prevent shared-source datasets from being counted as independent replication.
- H5: Boundary uncertainty bands reduce false precision in transfer decisions near bifurcations and context shifts.
- H6: Version-aware invalidation prevents stale certificates from being reused after material changes.

All hypotheses are untested.

## 4. Benchmark fixtures

### B1 — Exact reduced model with known error bound
Use a reduced model with an analytically or rigorously computable error bound on a known parameter subdomain. Verify that only the justified region receives a bounded certificate.

### B2 — Residual without error-bound implication
Construct a model with a small equation residual but large prediction error caused by model-form mismatch or wrong boundary conditions. The residual must not be promoted to a prediction-error bound.

### B3 — Holdout-supported limited regime
Create a model that meets the output tolerance in one regime but violates it in another. The envelope must remain regime-specific.

### B4 — Bifurcation boundary with uncertainty
Import an AL-204 boundary with an explicit uncertainty interval and test transfer points on either side and inside the uncertainty band.

### B5 — Disconnected supported regions
Construct two regions with valid evidence separated by an untested hole. The hole remains unknown.

### B6 — Constrained parameter manifold
Use dependent parameters where an axis-aligned bounding box contains invalid combinations. The envelope must preserve the constraint.

### B7 — Shared-source evidence
Create two apparent validation datasets derived from overlapping raw observations and verify that the dependency graph prevents independent-replication claims.

### B8 — Material version changes
Change model structure, solver, sensor calibration, data preprocessing, transformation or intended use and verify certificate invalidation/suspension.

### B9 — Context shift
Import AL-199-A21 context-shift evidence and verify that the certificate enters review or suspended state.

### B10 — Non-smooth and stratified boundaries
Construct validity regions with corners, intersections, folds, disconnected components and regime strata. Verify that no single smooth hypersurface is fabricated.

## 5. Baselines

- BL0: single global validity range with no evidence typing.
- BL1: residual-only thresholding.
- BL2: holdout accuracy without explicit context/horizon scope.
- BL3: ModelScopeContract check only.
- BL4: AL-201-A44 envelope composition with typed evidence, dependency graph, boundary uncertainty and certificate lifecycle.

BL0–BL3 are diagnostic baselines and are not acceptance oracles.

## 6. Metrics

- claim/use contract completeness;
- evidence-class classification accuracy;
- false rigorous-certificate rate;
- false-supported and false-refuted region rates;
- unknown-region preservation rate;
- boundary location error and uncertainty-band coverage;
- constrained-domain preservation;
- disconnected component and hole preservation;
- evidence-dependence detection rate;
- certificate invalidation latency and correctness;
- transfer decision accuracy on holdout target conditions;
- calibration/coverage metrics for statistical estimators, where applicable;
- deterministic reproduction rate;
- CPU time, memory, cells assessed, samples consumed and frontier size.

## 7. Leakage and validity controls

1. Separate calibration, envelope construction and holdout evaluation data.
2. Keep target-domain holdout conditions out of candidate boundary fitting.
3. Do not tune tolerance after observing the holdout result.
4. Track raw-data, preprocessing, solver, model and calibration dependencies.
5. Preserve AL-204 source uncertainty rather than replacing it with a point estimate.
6. Keep simulation-only evidence separate from physical observations.
7. Do not count synthetic worlds generated from one model as independent evidence.
8. Do not interpret finite sampling as global certification.
9. Pre-register intended use and prediction horizon.
10. Keep safety/operational authorization outside AL-201-A44.

## 8. Acceptance criteria

- AC1: incomplete claim/use contract blocks a use-qualified certificate.
- AC2: evidence classes remain distinct in storage, comparison and explanation.
- AC3: residual-only evidence cannot create a rigorous prediction-error bound.
- AC4: unknown space is never automatically labeled refuted.
- AC5: disconnected supported regions and internal unknown holes are preserved.
- AC6: parameter constraints and validity-space topology are preserved.
- AC7: shared-source evidence is not treated as independent replication.
- AC8: uncertain bifurcation/context boundaries produce ambiguous transfer status near the band.
- AC9: mathematical equivalence alone cannot establish empirical validity in a new physical domain.
- AC10: material dependency changes invalidate or suspend dependent certificates.
- AC11: resource exhaustion returns partial coverage and a resumable frontier.
- AC12: every certificate is reproducible from immutable references and includes reviewer status.

Any false positive that labels unsupported or unknown space as rigorously certified blocks acceptance.

## 9. Scenario matrix

1. Exact formal claim with complete proof obligations.
2. Rigorous numerical bound valid only on a strict subdomain.
3. Small residual but wrong model-form term.
4. Empirical holdout pass in regime A and failure in regime B.
5. Statistical confidence interval for mean misused as future-trajectory prediction interval.
6. Correlated uncertainty components incorrectly treated as independent.
7. Two datasets sharing raw observations.
8. One supported connected region.
9. Two disconnected supported regions with an unknown gap.
10. A counterexample refutes only one cell.
11. Unsearched region remains UNKNOWN.
12. Parameter manifold with invalid combinations inside its bounding box.
13. Non-smooth boundary with a corner.
14. Boundary intersection with unresolved ordering.
15. AL-204 fold boundary with narrow uncertainty band.
16. AL-204 candidate bifurcation with wide uncertainty band.
17. AL-199 context shift near target condition.
18. Sensor calibration update invalidates dependent evidence.
19. Solver change invalidates numerical error estimates.
20. Model-form change invalidates previous certificate.
21. Target use changes from qualitative classification to precision prediction.
22. Prediction horizon increases beyond validated range.
23. AL-201-A43 family equivalence but no target-domain empirical validation.
24. AL-201-A42 conjugacy but different physical model-form uncertainty.
25. AL-201-A41 dimensionless similarity but no quantitative output-error bound.
26. Transfer coordinate map has ambiguous inverse.
27. Target point lies inside boundary uncertainty band.
28. Adaptive refinement budget exhaustion.
29. New observation suggests envelope widening but human review is pending.
30. Certificate superseded while historical result must remain reproducible.
31. Two model variants disagree but share a common source dependency.
32. Missing critical input prevents complete validity-space construction.
33. Holdout dataset has temporal aliasing or insufficient sampling resolution.
34. Evidence aggregation is rejected by independent reviewer.
35. Repeated run with identical versions and deterministic configuration.

## 10. Statistical and numerical protocol

Use exact arithmetic for analytic fixtures. Use interval arithmetic or validated numerics only where the implementation supports the required proof obligations. For statistical estimators, report sample design, calibration population, coverage definition, confidence level, dependence assumptions and out-of-distribution limitations. Do not label heuristic uncertainty scores as calibrated probabilities. Report region coverage separately from boundary coverage. Preserve all tolerances and solver settings before execution.

## 11. Implementation sequence

M0 typed claim/use contract. M1 evidence registry and provenance dependency graph. M2 evidence class and uncertainty semantics. M3 constrained validity-space cells. M4 supported/refuted/unknown state machine. M5 AL-199/AL-140/AL-204 adapters. M6 boundary uncertainty and transfer checks. M7 certificate invalidation. M8 deterministic refinement and resumable frontier. M9 review and reproducibility. M10 integration tests with AL-201-A41/A42/A43.

## 12. Provisional CPU resource budget

Initial target profile: 2–4 CPU cores, 1–2 GB RAM, up to 20,000 validity cells per task, maximum 100,000 sampled evaluation points per run, adaptive refinement depth 12, and explicit caps on interval subdivision and provenance graph size. These are provisional engineering ceilings, not measured performance claims. Lower-resource profiles must be supported. Budget exhaustion must preserve a resumable frontier and mark remaining space unknown.

## 13. Research references

- Homescu, Petzold & Serban (2007), “Error Estimation for Reduced-Order Models of Dynamical Systems,” *SIAM Review* 49(2), 277–299. https://doi.org/10.1137/070684392
- Feng, Chellappa & Benner (2024), “A posteriori error estimation for model order reduction of parametric systems,” *Advanced Modeling and Simulation in Engineering Sciences* 11, 5. https://doi.org/10.1186/s40323-024-00260-8
- Riedmaier et al. (2021), “Unified Framework and Survey for Model Verification, Validation and Uncertainty Quantification,” *Archives of Computational Methods in Engineering* 28, 2655–2688. https://doi.org/10.1007/s11831-020-09473-7
- Adamson & Morozov (2014), “Bifurcation analysis of models with uncertain function specification: how should we proceed?” *Bulletin of Mathematical Biology* 76, 1218–1240. https://doi.org/10.1007/s11538-014-9951-9
- Uecker (2022), “Continuation and Bifurcation in Nonlinear PDEs – Algorithms, Applications, and Experiments,” *Jahresbericht der Deutschen Mathematiker-Vereinigung* 124, 43–80. https://doi.org/10.1365/s13291-021-00241-5

## 14. Validator correction record

The initial workflow for this plan stopped because the then-current AL-201-A44 specification lacked the required Russian version/status metadata. AL-201-A44 metadata was corrected in commit `92e5521ddbc9843745f96d5d590275cda8e8d20`. This revision exists to rerun structural validation against the corrected repository state. It does not claim that EXP-73 experiments were executed.

## 15. Result reporting template

Every execution report includes run ID, code commit, claim and model versions, intended use, target quantity, metric/tolerance/horizon, validity-space definition, evidence classes, provenance dependency graph, supported/refuted/unknown regions, boundary uncertainty, target-transfer decisions, holdout outcomes, counterexamples, invalidation events, resource usage, reviewer state and deviations from protocol.

**Current status:** validation design only. No benchmark has been run and no acceptance criterion has passed.