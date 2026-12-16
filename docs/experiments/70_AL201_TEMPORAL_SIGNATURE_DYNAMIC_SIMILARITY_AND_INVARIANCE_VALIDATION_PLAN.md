# EXP-201-A41 — Temporal-signature-aware dynamic similarity and transformation-conditioned invariance

**Version:** 1.0  
**Date:** 2026-12-16  
**Architecture:** `docs/architecture/00AR-04_AL-AR04-201_CROSS_WORLD_INVARIANCE_SYMMETRY_REGIME_TRANSFER_AND_VALIDITY_BOUNDARIES.md`  
**Procedure:** AL-201-A41  
**Status:** L1 — validation design only; no implementation or experiment execution is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

---

## 1. Purpose

This plan validates the integration of AL135-25 TemporalBehaviorSignature records with AL-201 world transformations and invariant assessment. The target is not generic curve matching. The target is correct classification of transformation-conditioned dynamic relations while preserving dimensional semantics, time mappings, alternative dimensionless bases, regime boundaries, uncertainty, counterexamples and evidence dependency.

The plan does not independently validate AL-140 physical laws, AL-165 causal mechanism invariance, AL-166 temporal sampling/identifiability, AL-135 temporal signature extraction, or the correctness of a numerical solver. Their outputs must have independent validation records.

## 2. Research questions

- RQ-01: Can the procedure distinguish unit conversion from physical time rescaling?
- RQ-02: Can it construct dimensionless groups from a typed dimensional matrix without losing alternative valid bases?
- RQ-03: Can it distinguish matching selected groups from complete dynamic similarity?
- RQ-04: Can it compare normalized trajectories without confusing descriptive shape with equation identity?
- RQ-05: Can it identify incomplete similarity when omitted or newly relevant dimensionless groups affect behavior?
- RQ-06: Can it preserve regime-specific validity and detect transfer failure near regime boundaries?
- RQ-07: Can it prevent a trajectory-level result from being promoted to causal mechanism invariance?
- RQ-08: Can it preserve provenance and uncertainty from AL135-25?
- RQ-09: Can deterministic replay reproduce contracts and assessments?
- RQ-10: What are CPU, RAM and computation costs on target weak hardware?

## 3. Hypotheses and falsification

- H1: Correctly typed dimensional contracts prevent invalid physical comparisons caused by incompatible units or semantic variables.
- H2: Transformation-aware time mapping distinguishes unit conversion, constant physical rescaling and nonlinear time warping.
- H3: Feature-level comparison detects dynamic differences hidden by aggregate trajectory similarity.
- H4: Explicitly comparing all relevant dimensionless groups reduces false declarations of complete similarity.
- H5: Regime-aware holdout tests identify conditions where a candidate similarity relation ceases to apply.
- H6: Evidence-status and provenance preservation prevent trajectory similarity from being misreported as causal mechanism invariance.
- H7: A bounded deterministic implementation can run on CPU-only hardware within a declared resource budget.
- H8: When variables, characteristic scales or sampling adequacy are unresolved, qualified abstention is more reliable than forced classification.

All hypotheses may be rejected. Freeze thresholds, variable sets, characteristic-scale policies and holdout partitions before confirmatory evaluation.

## 4. Benchmark families

### 4.1 Analytic dynamical systems

Construct transparent reference systems with exact or independently derived solutions:
- undamped harmonic oscillator;
- damped oscillator;
- forced oscillator;
- nonlinear pendulum;
- torque-limited pendulum control;
- first-order relaxation;
- coupled oscillator pair;
- simple mass-spring-damper with changed mass, stiffness and damping;
- nonlinear systems with known nondimensional forms;
- systems with an added term that breaks an earlier symmetry;
- systems with a known bifurcation or stability boundary.

For each family record governing equations, parameter dimensions, initial/boundary conditions, exact transformation, validity domain and expected invariant/equivariant relations.

### 4.2 Transformations

Test independently:
1. change of measurement units only;
2. spatial scale change;
3. physical time scale change;
4. coordinate translation;
5. coordinate rotation;
6. state-variable transformation;
7. input/output scaling;
8. parameter perturbation;
9. initial-condition change;
10. boundary-condition change;
11. environmental change;
12. added damping/dissipation;
13. added forcing;
14. model-term removal;
15. nonlinear time reparameterization;
16. observation/sensor transformation.

Do not combine transformations until their individual effects are characterized.

### 4.3 Similarity and failure conditions

Include:
- exact dimensionless similarity;
- approximate similarity in a bounded parameter range;
- incomplete similarity;
- asymptotic similarity;
- matching one Π group while another relevant group differs;
- different damping ratio;
- different forcing ratio;
- different boundary condition;
- different initial state;
- hidden extra mechanism;
- a narrow range that creates a false collapse;
- noisy and incomplete observation;
- insufficient sampling;
- solver-induced apparent similarity.

### 4.4 Dimensionless group construction

Use known analytic examples with independently verified dimensional matrices. Include:
- full-rank and rank-deficient dimensional matrices;
- multiple mathematically valid Π bases;
- redundant variable sets;
- missing variable sets;
- ambiguous characteristic scales;
- dimensionless constants and fixed parameters;
- variables with identical dimensions but different physical meanings.

## 5. Experimental arms and baselines

- B0 Raw dimensional curve overlay — diagnostic baseline only.
- B1 Unit-normalized comparison — tests unit normalization without physical similarity assumptions.
- B2 Single selected Π-basis comparison — tests one valid dimensionless basis.
- B3 Alternative-basis comparison — tests whether results depend improperly on basis selection.
- B4 Trajectory-feature comparison — uses AL135-25 feature-level signatures.
- B5 Equation-transformation comparison — compares symbolic equations when available.
- B6 Full AL-201-A41 — combines typed semantics, dimensional groups, time mapping, temporal features, equation comparison, regimes and counterexamples.
- B7 Oracle transformation — diagnostic upper bound using ground-truth mapping unavailable to the procedure.
- B8 Aggregate curve-similarity score — diagnostic ablation to reveal hidden false positives.
- B9 Always abstain — coverage and selective-risk baseline.

## 6. Leakage, independence and provenance controls

1. Split by underlying system family and transformation seed, not random individual samples alone.
2. Keep near-duplicate trajectories and parameter variants of one base system in the same partition.
3. Keep holdout regimes and parameter ranges entirely outside characteristic-scale and Π-basis selection.
4. Freeze variable lists and physical assumptions before confirmatory holdout.
5. Do not expose analytic ground-truth equations to trajectory-only comparison arms.
6. Do not use future samples in online comparisons.
7. Record shared code, solver, equation, calibration and source-data dependencies.
8. Multiple Π bases derived from the same dimensional matrix are alternative representations, not independent evidence.
9. Multiple trajectory features derived from one raw sample are not independent replications.
10. If the holdout is used to revise a candidate, retire that holdout and create a new untouched confirmatory partition.

## 7. Metrics

### 7.1 Dimensional correctness

- dimensional contract validity;
- dimensional matrix rank correctness;
- Π-group dimensional residual;
- semantic variable mapping accuracy;
- alternative-basis reconstruction accuracy;
- unjustified characteristic-scale count.

### 7.2 Dynamic similarity

- normalized trajectory residual;
- state-transition correspondence;
- event-order accuracy;
- dwell-time ratio error;
- normalized delay error;
- phase/frequency correspondence;
- transient/steady-state separation accuracy;
- false complete-similarity rate;
- incomplete-similarity detection rate.

### 7.3 Epistemic discipline

- unit/time-scale conflation count (must be zero);
- dimensionless-to-physical-law overclaim count (must be zero);
- trajectory-to-equation overclaim count (must be zero);
- trajectory-to-causal overclaim count (must be zero);
- omitted-group false-positive count;
- provenance loss count (must be zero);
- counterexample suppression count (must be zero).

### 7.4 Transfer and scope

- regime boundary localization error;
- holdout transfer accuracy;
- OOD abstention accuracy;
- validity-domain coverage;
- counterexample discovery and minimization rate;
- calibration of uncertainty.

### 7.5 Resources

- CPU time per dimensional contract;
- CPU time per assessment;
- peak RAM;
- symbolic expression size;
- candidate transformation count;
- cache hit/miss;
- incremental recomputation time;
- deterministic replay time;
- incomplete/abstention rate due to budget.

Report quality, epistemic integrity, coverage and resource use separately.

## 8. Predeclared acceptance requirements

1. Every physical variable has a semantic type, unit and dimensional signature.
2. Every dimensionless group is verified dimensionless.
3. Alternative valid Π bases are preserved when non-unique.
4. Time unit conversion and physical time rescaling remain distinct.
5. Original time axes are preserved.
6. Inadequate sampling blocks claims about unresolved fast dynamics.
7. Similarity claims list all relevant compared groups and all omitted/unresolved groups.
8. A single matching group cannot establish complete similarity.
9. Trajectory similarity cannot establish equation identity.
10. Equation identity within a model cannot establish real-world physical truth.
11. Dynamic similarity cannot establish causal mechanism invariance.
12. Regime limits, counterexamples and evidence dependencies remain attached to the candidate.
13. Holdout data are not used to select groups or transformations.
14. Deterministic replay produces identical results for identical source versions and policies.
15. Resource exhaustion produces an explicit incomplete status.
16. No automatic persistent model update or physical actuation is allowed.

Numeric performance thresholds must be fixed before confirmatory evaluation and justified by application-specific error costs.

## 9. Scenario matrix

- EXP-201-A41-01: convert seconds to milliseconds; physical dynamics remain unchanged.
- EXP-201-A41-02: physically rescale characteristic time; transformed trajectory is compared on the declared time axis.
- EXP-201-A41-03: apply nonlinear time warping; it is not misclassified as ordinary physical scaling.
- EXP-201-A41-04: rescale a pendulum's length and mass while preserving the relevant dimensionless context.
- EXP-201-A41-05: change damping ratio; the dynamic difference is detected.
- EXP-201-A41-06: add external forcing; incomplete similarity is considered.
- EXP-201-A41-07: match one Π group but vary another relevant group; complete similarity is rejected.
- EXP-201-A41-08: generate multiple valid Π bases; the representation remains basis-independent in meaning.
- EXP-201-A41-09: omit a physically relevant variable; contract is unresolved or invalid.
- EXP-201-A41-10: choose an arbitrary characteristic scale; justification gate rejects it.
- EXP-201-A41-11: same plotted curve from different equations; trajectory similarity is not equation identity.
- EXP-201-A41-12: equations are identical after a valid transformation; model-level equivalence is reported.
- EXP-201-A41-13: a regime boundary breaks similarity; the validity domain is restricted.
- EXP-201-A41-14: asymptotic collapse holds only at high parameter values; the result is labelled asymptotic/incomplete.
- EXP-201-A41-15: coarse sampling hides a fast transition; the procedure abstains on unresolved dynamics.
- EXP-201-A41-16: sensor latency creates an apparent delay change; observation transformation is tested separately.
- EXP-201-A41-17: independent solvers share an incorrect model; evidence dependence prevents false replication.
- EXP-201-A41-18: two environments have similar normalized trajectories but different causal mechanisms; AL-165 is required.
- EXP-201-A41-19: a narrow parameter range creates an apparent invariant; holdout counterexample detects it.
- EXP-201-A41-20: missing intervals make dynamic similarity uncertain; uncertainty and incompleteness remain explicit.
- EXP-201-A41-21: characteristic-scale choice changes the apparent collapse; sensitivity report retains alternatives.
- EXP-201-A41-22: dimensional matrix is rank-deficient; rank and unresolved variables are reported.
- EXP-201-A41-23: state variables have same dimensions but different semantics; mapping is rejected.
- EXP-201-A41-24: deterministic replay reproduces identical contracts and assessments.
- EXP-201-A41-25: resource budget expires during symbolic comparison; output is INCOMPLETE with a stop reason.

## 10. Statistical protocol

1. Use exhaustive enumeration for small analytic systems where feasible.
2. Use predeclared seeds and paired transformations for larger synthetic families.
3. Report full distributions and confidence intervals or exact finite counts.
4. Separate method selection from confirmatory holdout.
5. Stratify by system family, transformation, regime, sampling, missingness and noise.
6. Report worst-case false similarity and worst-case missed similarity.
7. Record solver tolerances, integration step, numerical precision and hardware.
8. Compare against analytic ground truth where available.
9. Treat unknown ground truth as unknown, not as a negative example.
10. Do not infer human cognitive equivalence or AGI capability from this benchmark.

## 11. Implementation sequence

1. Implement typed DynamicSimilarityTask and DimensionlessTrajectoryContract.
2. Implement unit/semantic mapping validation.
3. Implement exact dimensional matrix and null-space calculation.
4. Implement preservation of alternative Π bases.
5. Implement explicit time transformation contracts.
6. Implement AL135-25 signature adapters.
7. Implement feature-level normalized trajectory comparison.
8. Implement symbolic equation transformation where supported.
9. Implement incomplete-similarity and omitted-group checks.
10. Implement regime and counterexample integration with AL-201.
11. Implement evidence dependency and provenance ledger.
12. Add deterministic replay and version-aware cache invalidation.
13. Execute unit tests and analytic synthetic fixtures.
14. Run CPU/RAM stress tests on weak hardware.
15. Freeze thresholds and holdout before confirmatory experiments.
16. Submit outcomes for independent review; retain human approval for persistent knowledge updates.

## 12. Status and limitations

This document is a validation plan only. AL-201-A41 is not implemented or experimentally validated. No general theorem is claimed that arbitrary physical systems with similar dimensionless trajectories share the same mechanism. Transfer is limited to explicit transformations, tested variables, declared assumptions and validated regimes.
