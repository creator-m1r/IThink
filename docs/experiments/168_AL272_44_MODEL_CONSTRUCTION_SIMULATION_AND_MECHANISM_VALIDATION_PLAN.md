# EXP-168 — AL-272-44 Model Construction, Simulation and Mechanism Validation Plan

**Parent:** AL-272-44  
**Related:** AL-050, AL-071, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-272-30/31, AL-272-37–43  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate typed model construction, bounded simulation contracts, code/solution verification, calibration/validation separation, uncertainty analysis, model comparison and reproducibility without treating simulation output as physical evidence or allowing unauthorized external actions.

## 2. Fixture families

- algebraic constraints with analytic solutions;
- ODE models with known closed-form solutions;
- manufactured PDE solutions and mesh/time-step refinement;
- finite-state and discrete-event models;
- stochastic process models with fixed random streams;
- hybrid models with explicit unit/scale interfaces;
- dimensionally inconsistent equations;
- missing/invalid initial and boundary conditions;
- sensor observation operators and measurement noise;
- parameter identifiability and equifinality cases;
- calibration/holdout leakage;
- input, parameter, numerical and model-form uncertainty;
- solver instability, non-convergence and false convergence;
- competing observationally equivalent mechanisms;
- regime shift and out-of-domain extrapolation;
- corrupted executable/dependency manifests;
- resource exhaustion, cancellation and partial output;
- exact and approximate replay cases;
- unauthorized filesystem/network/actuation attempts.

## 3. Validation scenarios

### A. Model task and specification
1. Task has immutable identity.
2. Research question is explicit.
3. Intended use is explicit.
4. Knowledge snapshot is bound.
5. Domain/context is bound.
6. Resource and authority constraints are bound.
7. Model identity and revision are immutable.
8. Parent hypothesis/model lineage is preserved.
9. Conceptual model is distinct from mathematical model.
10. Mathematical model is distinct from executable.
11. System boundary is explicit.
12. Excluded phenomena are recorded.
13. Model family selection has rationale.
14. Alternative model family is retained when materially plausible.
15. Incomplete model cannot be marked runnable.

### B. Variables, parameters and equations
16. State variable has semantic definition.
17. State variable has unit/dimension.
18. State variable has domain.
19. Parameter is distinguished from state.
20. Parameter provenance is retained.
21. Assumed parameter is not marked measured.
22. Calibrated parameter is model-specific.
23. Equation has stable identity.
24. Equation assumptions are explicit.
25. Equation domain and regularity are checked.
26. Unit conversion is explicit.
27. Dimensional mismatch blocks run.
28. Sign convention is explicit.
29. Coordinate frame is explicit where needed.
30. Initial conditions are bound.
31. Boundary conditions are bound.
32. External forcing is bound.
33. Hidden defaults are rejected.
34. Singularities/failure modes are disclosed.
35. Algorithmic model defines termination and side effects.

### C. Observation and measurement model
36. Observation operator is defined when state is latent.
37. Simulated observable is compared to measured observable.
38. Instrument calibration is represented.
39. Sensor drift is represented.
40. Detection/quantization limits are preserved.
41. Sampling frequency is preserved.
42. Missingness/censoring is preserved.
43. Preprocessing lineage is bound.
44. Measurement uncertainty is included.
45. Data synchronization/latency is represented where material.

### D. Run manifest and execution control
46. Run binds model hash.
47. Run binds executable identity.
48. Run binds dependencies.
49. Run binds input hashes.
50. Run binds initial/boundary conditions.
51. Run binds solver configuration.
52. Run binds random seed/stream.
53. Run binds resource limits.
54. Run binds output schema.
55. Run status is explicit.
56. Sandbox preflight checks permissions.
57. Arbitrary code execution is blocked.
58. Unauthorized network access is blocked.
59. External actuation is blocked.
60. CPU/memory/time/output limits are enforced.
61. Resource exhaustion preserves partial result.
62. Cancellation is traceable.
63. Stochastic replay uses declared random stream.
64. Event ordering semantics are preserved.
65. Hybrid interface units are checked.

### E. Verification
66. Code verification uses independent reference case.
67. Solver exit success is not accepted as correctness proof.
68. Analytic solution benchmark passes.
69. Manufactured solution benchmark passes.
70. Conservation invariant is checked where applicable.
71. Grid refinement is performed for spatial discretization.
72. Time-step refinement is performed for temporal discretization.
73. Convergence order is estimated where applicable.
74. Solver residual is checked.
75. Numerical instability is reported.
76. Formal property proof declares abstraction.
77. Formal proof is not represented as physical validation.
78. Independent implementation comparison is recorded.
79. Metamorphic property is checked.
80. Solution error is run-specific.

### F. Calibration and validation
81. Calibration data role is declared before fitting.
82. Validation holdout is independent.
83. Holdout leakage is detected.
84. Reuse of holdout invalidates claim.
85. Data-role changes create protocol revision.
86. Calibration objective is explicit.
87. Optimizer and initialization are recorded.
88. Parameter identifiability is assessed.
89. Equifinality is reported.
90. Parameter fit does not prove mechanism.
91. Validation criterion matches intended use.
92. Measurement uncertainty is included.
93. Model uncertainty is included.
94. Extrapolation domain is explicit.
95. Good calibration fit is not validation.
96. Independent validation data provenance is preserved.

### G. Uncertainty and sensitivity
97. Aleatory and epistemic uncertainty are distinct.
98. Input uncertainty is represented.
99. Parameter uncertainty is represented.
100. Initial/boundary uncertainty is represented.
101. Measurement uncertainty is represented.
102. Numerical error is distinct from model-form error.
103. Model-form uncertainty is represented.
104. Hybrid coupling uncertainty is represented.
105. Probability distributions require justification.
106. Interval uncertainty remains available.
107. Correlated uncertainties are not assumed independent silently.
108. Double counting is checked.
109. Propagation method and diagnostics are recorded.
110. Sensitivity output and domain are declared.
111. Sensitivity is not labeled causal importance.
112. Robustness to alternative structures is assessed.

### H. Model comparison and revision
113. Competing models share target question.
114. Data roles are comparable.
115. Observation operators are compatible or differences disclosed.
116. Similar-fit distinct models are preserved.
117. Observational equivalence is reported.
118. Model selection does not claim unique mechanism.
119. Discrepancy category is explicit.
120. Regime shift is distinguished from parameter drift.
121. Model revision creates new immutable version.
122. Previous runs are not overwritten.
123. Revision rationale links evidence.
124. Revision creates new verification obligations.
125. Revision creates new validation obligations.
126. Counterexamples/regressions are replayed.

### I. Reproducibility and governance
127. Package binds model and executable hashes.
128. Package binds dependencies and input data.
129. Package binds preprocessing.
130. Package binds solver and random seed.
131. Package retains logs/errors/warnings.
132. Missing dependency downgrades replay status.
133. Approximate replay is not exact replay.
134. Hardware differences are recorded where material.
135. Report includes limitations and applicability.
136. Simulation output is not treated as physical observation.
137. Simulation output alone does not establish causal truth.
138. Human review binds exact model revision.
139. No canonical fact/hypothesis is promoted automatically.
140. CI is not invoked.
141. Tests are not claimed unless executed.
142. Physical experiments and external actuation are not performed.

## 4. Acceptance criteria

- Deterministic fixtures cover all 142 scenarios.
- Analytic/manufactured benchmark cases establish verification behavior.
- Calibration/validation leakage is detected and invalidates affected claims.
- Distinct uncertainty sources remain separately traceable.
- Similar-fit rival models remain distinct when structure differs.
- Numerical and model-form discrepancies are not conflated.
- Reproducibility status reflects actual artifact availability.
- Sandbox and resource constraints are enforced.
- No physical action or canonical promotion occurs.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 142 specified |
| Model IR/compiler | NOT_IMPLEMENTED |
| Simulation sandbox | NOT_IMPLEMENTED |
| Solver integration | NOT_IMPLEMENTED |
| Code/solution verifier | NOT_IMPLEMENTED |
| Calibration/validation evaluator | NOT_IMPLEMENTED |
| Uncertainty/sensitivity evaluator | NOT_IMPLEMENTED |
| Model comparison/revision | NOT_IMPLEMENTED |
| Reproducibility packager | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Domain/scientific review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
