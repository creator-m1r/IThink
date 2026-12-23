# EXP-162 — AL-272-38 Causal Reasoning and Intervention Validation Plan

**Parent:** AL-272-38  
**Related:** AL-050, AL-071, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-164, AL-210, AL-272-30, AL-272-32, AL-272-34–37  
**Status:** NOT_STARTED  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate causal-query semantics, structural model integrity, graph discovery assumptions, equivalence-class preservation, confounding/selection/measurement handling, identifiability, mediation/moderation, mechanism comparison, invariance, intervention/counterfactual semantics, estimator assumptions, experiment governance, safety and provenance.

## 2. Fixture families

- synthetic SCMs with known graph and structural functions;
- observationally equivalent causal graphs;
- measured and latent common causes;
- collider and selection-bias structures;
- reverse causality and feedback/time-unrolled processes;
- measurement-error and sensor-dependency graphs;
- missingness, censoring and sample-selection cases;
- mediation/moderation with and without identification conditions;
- randomized and non-randomized intervention datasets;
- natural experiments with explicit assumptions;
- non-identifiable and partially identifiable causal queries;
- heterogeneous effects and positivity violations;
- domain/environment shifts and mechanism invariance;
- counterfactual cases with differing model assumptions;
- safe simulation-only and authority-blocked experiment cases;
- null, adverse and contradictory evidence.

## 3. Validation scenarios

### A. Causal question and variable contracts
1. Causal claim receives immutable identity.
2. Causal query is explicitly defined.
3. Estimand is distinguished from estimator.
4. Target population/system is explicit.
5. Selection frame is explicit.
6. Outcome definition is operational.
7. Exposure/intervention definition is operational.
8. Variables bind canonical AL-113 identities.
9. Variable units are checked.
10. Measurement methods are retained.
11. Time granularity and lag are explicit.
12. Missing variable definition blocks unsupported inference.
13. Model revision is bound.
14. Claim scope and intended decision are retained.
15. Evidence provenance links AL-050.

### B. Causal graph and structural model
16. Structural equation has declared parent set.
17. Exogenous terms are explicit.
18. Exogenous independence is not assumed silently.
19. Edge type distinguishes causal and associative.
20. Edge direction is versioned.
21. Edge scope is declared.
22. Mechanism is distinguished from graph edge.
23. Static DAG rejects directed cycle.
24. Dynamic feedback is time-unrolled or separately declared.
25. Time-unrolling preserves lag semantics.
26. Measurement dependency is distinct from physical mechanism.
27. Selection edge is represented.
28. Missing edge direction remains unresolved.
29. Graph revision preserves history.
30. Equation units are dimensionally compatible.
31. Structural constraints are validated.
32. Model boundary and omitted variables are recorded.

### C. Discovery assumptions and equivalence
33. PC-family method declares conditional-independence assumptions.
34. Markov assumption is explicit.
35. Faithfulness assumption is explicit where required.
36. Causal sufficiency assumption is explicit.
37. FCI-family output can represent latent confounding.
38. Score-based method records score and search configuration.
39. Functional causal model declares noise/function assumptions.
40. Time-series method declares sampling/lag assumptions.
41. Subsampling limitation is surfaced.
42. Missingness assumptions are surfaced.
43. Selection bias assumptions are surfaced.
44. Discovery method version is retained.
45. Observational equivalence class is preserved.
46. No arbitrary orientation is introduced to force a DAG.
47. Interventional data can distinguish compatible graphs where design permits.
48. Expert constraints are provenance-linked.
49. Conflicting graph candidates remain visible.
50. No unique graph claim when data identify only a class.

### D. Confounding, selection and measurement
51. Measured common cause is represented.
52. Latent common-cause candidate routes to AL-122.
53. Reverse causality is considered.
54. Collider structure is identified in fixture.
55. Conditioning on collider is flagged.
56. Mediator is not automatically adjusted away.
57. Adjustment set is query-specific.
58. Time-varying confounder is represented.
59. Exposure-induced confounder is represented.
60. Selection/survivorship mechanism is considered.
61. Dropout mechanism is considered.
62. Sensor error is separated from physical process.
63. Shared sensor artifact does not become causal mechanism.
64. Common trend/seasonality is considered.
65. Proxy variable semantics are explicit.
66. Unmeasured confounding remains an uncertainty.
67. Conflicting confounder hypotheses are preserved.
68. Adjustment assumptions are recorded.

### E. Identifiability
69. Query is checked before estimation.
70. Identified query records assumptions.
71. Non-identifiable query returns explicit status.
72. Partially identified query returns bounds only.
73. Bounds record assumptions.
74. Identification derivation is retained.
75. Identification is distinct from estimator convergence.
76. Estimation failure does not invalidate identification claim automatically.
77. Estimator output is blocked if identification gate fails.
78. Positivity/overlap violation is detected where relevant.
79. Consistency assumptions are checked where relevant.
80. Exchangeability assumptions are explicit where relevant.
81. Selection mechanism is included in identification analysis.
82. Instrument validity is required for IV use.
83. Sensitivity to unmeasured confounding is reported.
84. Target population mismatch is flagged.
85. Uncertainty is not hidden by a point estimate.

### F. Mediation, moderation and temporal direction
86. Total effect definition is explicit.
87. Direct effect definition is explicit.
88. Indirect effect definition is explicit.
89. Controlled direct effect is distinguished.
90. Natural direct/indirect effects record required assumptions.
91. Treatment-induced mediator-outcome confounding is checked.
92. Regression coefficient attenuation alone does not establish mediation.
93. Moderation/effect modification declares scale.
94. Interaction semantics are explicit.
95. Temporal order is checked.
96. Timestamp precision is considered.
97. Clock synchronization is considered.
98. Sampling interval can conceal faster process.
99. Delayed effect is represented.
100. Reverse causality remains alternative where plausible.
101. Feedback is not removed silently.

### G. Mechanism discovery and invariance
102. Mechanism candidate defines inputs and output.
103. Mechanism declares operating conditions.
104. Mechanism has falsifying predictions.
105. Competing mechanism is preserved.
106. Observational fit is not sole selection criterion.
107. Intervention predictions are compared where available.
108. Physical/domain constraints are checked.
109. Invariance is tested across declared environments.
110. Mechanism shift is distinguished from measurement drift.
111. Contextual parent candidate is considered.
112. Effect modification is considered.
113. Transportability routes to AL-272-32.
114. Out-of-domain claim is blocked or qualified.
115. Independent evidence is retained.
116. Failed mechanism remains historical evidence.

### H. Intervention and counterfactual semantics
117. Observational query uses conditional semantics.
118. Intervention query uses intervention semantics.
119. do(X=x) is not implemented as ordinary conditioning.
120. Intervention target is explicit.
121. Intervention value/range is explicit.
122. Intervention duration is explicit.
123. Intervention mechanism replacement is explicit.
124. Intervention scope/population is explicit.
125. Side effects are considered.
126. Counterfactual binds factual context.
127. Counterfactual binds hypothetical intervention.
128. Counterfactual binds outcome and horizon.
129. Counterfactual assumptions are explicit.
130. Counterfactual is labelled model-dependent.
131. Individual attribution is not inferred from population effect.
132. Simulation is not labelled real intervention.
133. Natural experiment is not automatically labelled randomized.
134. Intervention history and adherence are recorded.

### I. Estimation and experiment design
135. Estimator matches estimand and design.
136. Estimator assumptions are checked.
137. Estimate is separate from identification derivation.
138. Uncertainty interval is reported.
139. Sample size and target scope are reported.
140. Sensitivity analysis is available.
141. Randomized assignment is distinguished from treatment adherence.
142. Factorial design captures declared interactions.
143. Natural experiment assumptions are explicit.
144. Additional measurement design identifies targeted uncertainty.
145. Experiment candidate discriminates competing models.
146. Expected information gain is not treated as safety override.
147. Cost/compute request routes through AL-272-35.
148. Experiment planning routes through AL-272-34.

### J. Safety, governance and evidence lifecycle
149. Physical experiment requires qualified authority.
150. Human-subject experiment requires applicable ethics/legal approval.
151. Consent/approval requirements are checked where relevant.
152. Hazard/risk analysis is present for physical intervention.
153. Safe stop condition is defined.
154. Rollback/recovery plan is defined.
155. Missing approval yields BLOCKED_BY_AUTHORITY.
156. Simulation-only plan remains explicitly simulated.
157. No autonomous actuation occurs.
158. Experiment proposal does not grant execution authority.
159. Negative result is preserved.
160. Null result is preserved.
161. Adverse outcome is preserved.
162. Hypothesis lifecycle routes to AL-131.
163. Canonical model change is a proposal only.
164. Evidence conflicts remain visible.
165. Report lists known, assumed, unidentified and missing facts.
166. Exact method/data/model lineage is reproducible.
167. Causal claim remains scoped to tested population and conditions.
168. CI is not invoked.

## 4. Acceptance criteria

- All 168 scenarios have deterministic fixtures and expected outcomes.
- Observational/interventional/counterfactual semantics are distinct.
- Equivalence classes and unresolved directions are preserved.
- Confounding, selection and measurement structures are represented.
- Identifiability precedes estimation.
- Non-identifiable queries abstain or return justified bounds.
- Mechanism candidates include falsifiable predictions and alternatives.
- Real-world intervention is blocked without authority.
- Negative/null/adverse outcomes remain in provenance history.
- Canonical ownership boundaries are preserved.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 168 specified |
| Deterministic fixtures | NOT_STARTED |
| Causal graph/SCM integration | NOT_IMPLEMENTED |
| Discovery methods | NOT_IMPLEMENTED |
| Identifiability evaluator | NOT_IMPLEMENTED |
| Causal effect estimators | NOT_IMPLEMENTED |
| Intervention/counterfactual engine | NOT_IMPLEMENTED |
| Experiment governance integration | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Independent domain review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Physical/external intervention | NOT AUTHORIZED |
