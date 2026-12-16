# EXP-72 — AL-201-A43 Parameterized Model-Family Equivalence Validation Plan

**Version:** 1.0  
**Status:** L1 — validation design only; no experiment execution or empirical result is claimed.  
**Date:** 2026-12-16  
**Owner:** IThink / AL-201  
**Upstream evidence owner:** AL-204  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

This plan validates the ability to compare parameterized dynamical-system families under explicit parameter-space and state-space transformations. It tests the distinction between pointwise matches, weak parameterized equivalence, jointly regular family equivalence, time-preserving conjugacy, orbital equivalence and bifurcation-diagram correspondence.

AL-204 remains responsible for bifurcation discovery, continuation, boundary estimation and transition classification. EXP-72 consumes versioned AL-204 records and tests whether AL-201-A43 compares them correctly. The plan does not claim that any experiment has already run.

## 2. Research questions

- RQ1: Does the algorithm distinguish isolated pointwise equivalence from a family-level relation?
- RQ2: Does it verify parameter-map bijectivity, domain and boundary behaviour?
- RQ3: Does it distinguish weak pointwise family equivalence from joint continuity or differentiability?
- RQ4: Does it verify the parameterized state-space intertwining identity?
- RQ5: Does it preserve time semantics across the entire parameter family?
- RQ6: Does it correctly map bifurcation strata, codimension and incidence?
- RQ7: Does it compare adjacent parameter regions rather than only boundary geometry?
- RQ8: Does it preserve AL-204 uncertainty and stale-version controls?
- RQ9: Can adaptive sampling expose counterexamples near boundaries and intersections?
- RQ10: Are partial results reproducible under deterministic CPU budgets?

## 3. Hypotheses

- H1: Explicit parameter maps and family contracts reduce false matches compared with curve-shape matching.
- H2: Pointwise matches can be detected without incorrectly promoting them to joint family equivalence.
- H3: Exact family intertwining correctly classifies analytic fixtures with known transformations.
- H4: Bifurcation-stratum matching that includes codimension and adjacent-region signatures rejects visually similar but structurally different diagrams.
- H5: Stale or uncertain AL-204 evidence is never silently treated as exact.
- H6: Adaptive refinement plus counterexample search improves boundary coverage over a fixed coarse grid, within a declared budget.

These hypotheses are untested.

## 4. Benchmark families

### B1 — Exact affine parameter reparameterization

Create known families with `beta = a alpha + b`, where `a != 0`, and an explicit state transformation. Include orientation-preserving and orientation-reversing parameter maps. Verify the map and inverse exactly.

### B2 — Nonlinear monotone parameter map

Use a smooth monotone bijection on a bounded open interval and a separately constructed non-monotone map. Verify that only the former meets the one-dimensional global homeomorphism contract on the declared domain.

### B3 — Pointwise but not jointly regular family maps

Construct a family where each fixed parameter admits a state-space homeomorphism but the chosen family of maps is discontinuous in the parameter. Test weak versus joint family classification.

### B4 — Known saddle-node and cusp families

Use standard local normal forms with known parameter and state transformations. Include codimension-one fold strata and codimension-two cusp intersections. Keep theorem assumptions and local domains explicit.

### B5 — Different local bifurcation types

Construct families whose sampled diagrams appear similar but whose local bifurcation types, codimensions or genericity conditions differ. Ensure the classifier does not equate them from geometry alone.

### B6 — Same strata, different adjacent regimes

Construct two diagrams with a candidate boundary correspondence but deliberately different regime signatures on one side. This must fail full diagram correspondence.

### B7 — Partial and uncertain boundaries

Inject missing segments, noisy continuation points, stale model versions and uncertainty intervals. Verify partial/unresolved classifications.

### B8 — Time semantics

Use families with a parameter-dependent positive time rescaling and families with time reversal or a vanishing time factor. Test exact conjugacy versus orbital equivalence.

### B9 — Higher-codimension intersections

Construct intersecting boundary strata and test incidence, branch count, local classification and codimension matching near intersections.

### B10 — AL-204 interface integrity

Import versioned AL-204 outputs and ensure AL-201-A43 references rather than duplicates, overwrites or reclassifies the source evidence.

## 5. Baselines

- BL0: compare sampled bifurcation-curve geometry only.
- BL1: compare boundary type labels and codimension without parameter-map verification.
- BL2: compare pointwise state-space models independently at a fixed parameter grid.
- BL3: AL-201-A43 typed family correspondence with parameter and state maps.
- BL4: typed correspondence plus AL-204 uncertainty, adaptive refinement and counterexample search.

BL0–BL2 are diagnostic baselines, not acceptance oracles.

## 6. Metrics

- Family relation-class accuracy.
- False-positive rate for global family equivalence.
- Parameter-map injectivity/surjectivity classification accuracy.
- Correct detection of boundary and domain mismatch.
- Pointwise-to-joint promotion error rate.
- Family intertwining residual (symbolic and numerical, separately).
- Bifurcation-stratum type and codimension matching accuracy.
- Incidence and adjacency correspondence accuracy.
- Parameter-region regime signature agreement.
- Coverage fraction and unresolved boundary length/area.
- Counterexample discovery and minimization rate.
- Stale-evidence rejection rate.
- Reproducibility across fixed versions and seeds.
- CPU time, memory, parameter samples, continuation records consumed and refinement budget use.

## 7. Leakage and validity controls

1. Keep parameter-map generation and holdout parameter values disjoint.
2. Do not fit and validate a parameter transformation on the same boundary samples.
3. Keep exact symbolic families separate from numerical candidate-generation hints.
4. Use independent AL-204 output versions for holdout verification.
5. Preserve uncertainty intervals and solver tolerances.
6. Test parameter boundaries, disconnected components and singular points.
7. Include counterexamples near codimension-two and higher intersections.
8. A finite grid pass is not proof of global family equivalence.
9. No AL-201-A43 operation may rewrite the source AL-204 classification.

## 8. Acceptance criteria

- AC1: known exact parameterized transformations are recovered or verified within the declared supported class.
- AC2: non-bijective parameter maps fail global equivalence.
- AC3: pointwise matches with discontinuous parameter dependence are not called jointly continuous family equivalence.
- AC4: family intertwining is checked over the declared state and parameter scope.
- AC5: time-preserving and orbital relations remain distinct.
- AC6: bifurcation strata match only when type, codimension and declared incidence obligations pass.
- AC7: adjacent regime mismatches block full diagram correspondence.
- AC8: stale or uncertain AL-204 evidence remains stale or uncertain.
- AC9: finite sampling is reported as finite coverage, not global proof.
- AC10: budget exhaustion returns partial coverage and a resumable frontier.
- AC11: all assessments preserve model, parameter-map and AL-204 versions.

Any false-positive global family-equivalence classification on a known negative fixture blocks acceptance.

## 9. Scenario matrix

1. Identity parameter map and identity state map.
2. Affine orientation-preserving parameter map.
3. Affine orientation-reversing parameter map.
4. Smooth monotone nonlinear parameter bijection.
5. Non-monotone parameter map with fold.
6. Locally invertible but globally non-injective parameter map.
7. Parameter map with unmatched boundary points.
8. Two individually conjugate samples with discontinuous family state map.
9. Jointly continuous family map with exact inverse.
10. Differentiable family map with verified joint Jacobian.
11. Family map with hidden parameter dependence omitted from derivative calculation.
12. Exact continuous-time family intertwining.
13. Discrete-time family map conjugacy.
14. Positive parameter-dependent time rescaling.
15. Time reversal under a family map.
16. Time-change factor vanishing on a parameter-state subset.
17. Saddle-node family with known local parameter transformation.
18. Cusp family with codimension-two intersection.
19. Fold stratum mapped to cusp stratum.
20. Same boundary curve geometry but different adjacent regime signatures.
21. Same bifurcation type but unmatched codimension.
22. Boundary with missing segment.
23. Stale AL-204 branch record.
24. AL-204 boundary with wide uncertainty interval.
25. Higher-codimension intersection with incorrect incidence map.
26. Two disconnected parameter components mapped into one component.
27. State transformation valid only on one side of a boundary.
28. Finite grid match with holdout mismatch.
29. Adaptive refinement finds a narrow unmatched region.
30. Adaptive refinement exhausts its budget.
31. Numerical boundary fit with residual inside tolerance but no exact map.
32. Exact symbolic parameter map with numerical solver error.
33. Independent rerun with identical versions and seeds.
34. Updated AL-204 source version invalidates cached family assessment.
35. Human reviewer rejects unsupported physical-mechanism identity inferred from matching diagrams.

## 10. Statistical and numerical protocol

Use exact arithmetic for rational and affine fixtures. For numerical continuation data, store solver, step-size strategy, tolerances, continuation direction, branch-switching policy, initial seeds and uncertainty estimates. Parameter-space holdout points must be selected before candidate fitting. For random fixtures, publish deterministic seeds and confidence intervals. Report region coverage separately from boundary coverage. Do not convert an empirical curve alignment into a theorem.

## 11. Implementation sequence

M0 typed family contracts and parameter registry.  
M1 parameter map verification.  
M2 pointwise state map and inverse checks.  
M3 joint regularity and family intertwining for linear families.  
M4 AL-204 evidence import and version checking.  
M5 bifurcation-stratum and adjacency matching.  
M6 adaptive parameter-space refinement.  
M7 uncertainty and counterexample handling.  
M8 immutable assessment and reviewer state.  
M9 integration tests across AL-201-A42 and AL-204.

## 12. Resource budget

Initial CPU-first profile: 2–4 cores, 1–2 GB RAM, up to 10,000 parameter samples per family for coarse screening, maximum 100,000 state/parameter verification points per task, symbolic polynomial degree up to 4, term cap 500, and deterministic adaptive refinement depth 12. These are provisional engineering ceilings, not measured performance claims. The system must permit lower-resource profiles and persist partial search frontiers.

## 13. Evidence and sources

- Haschke (2003), Section 3.1, Definition 3.2, parameterized dynamical-system equivalence and distinction between weak and joint family correspondence: https://ni.www.techfak.uni-bielefeld.de/files/Haschke2003-BID.pdf
- Kuznetsov (1998), *Elements of Applied Bifurcation Theory*, Chapter 2: https://sites2.icmc.usp.br/tiago/index.html/assets/kuznetsov.pdf
- Balibrea, Oliveira & Valverde (2017), one-parameter bifurcation-family equivalence: https://doi.org/10.1007/s00332-016-9347-0
- Glendinning & Simpson (2023), differentiable conjugacies and elementary bifurcations of maps: https://doi.org/10.1137/22M1503701
- Palis (1978), stability moduli and bifurcation theory: https://www.mathunion.org/fileadmin/ICM/Proceedings/ICM1978.2/ICM1978.2.ocr.pdf

## 14. Result reporting template

Every execution report must include: run ID; code commit; source and target family versions; parameter and state transformation versions; requested relation; assessed relation; parameter-domain and state-domain coverage; joint regularity; time semantics; AL-204 source versions; stratum matches and mismatches; adjacent regime comparisons; symbolic and numerical evidence; holdout results; counterexamples; uncertainty; resource use; deviations from plan; reviewer state; and a statement that the experiment does not establish general intelligence or universal physical-model discovery.

**Current status:** design only. No benchmark has been run and no acceptance criterion has been passed.
