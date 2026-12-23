# EXP-161 — AL-272-37 World-State Prediction and Prediction Error Learning Validation Plan

**Parent:** AL-272-37  
**Related:** AL-050, AL-071, AL-107, AL-113, AL-121, AL-130, AL-131, AL-272-30, AL-272-34–36  
**Status:** NOT_STARTED  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate forecast identity, model binding, temporal semantics, hierarchical composition, uncertainty, observation matching, type-specific error metrics, discrepancy diagnosis, regime-change candidates, calibration, holdout integrity, model-update governance, counterfactual boundaries and immutable forecast history.

## 2. Fixture families

- versioned world-model snapshots and changing entity/relation states;
- exact, interval, categorical, probabilistic and qualitative forecasts;
- multiple temporal horizons and event windows;
- missing, late, partial, ambiguous and censored observations;
- unit, identity, timezone and coordinate-frame mismatches;
- measurement noise and model uncertainty;
- stationary, seasonal, autocorrelated and shifting time series;
- parameter drift and structural change fixtures;
- causal and non-causal correlated variables;
- intervention and counterfactual scenarios;
- data leakage and holdout contamination cases;
- competing predictive models and baselines;
- forecasts with expired/changed conditions;
- alternative explanations and discriminating future observations.

## 3. Validation scenarios

### A. Forecast identity and model binding
1. Every forecast has immutable ID.
2. Forecast binds exact AL-113 model ID.
3. Forecast binds exact model revision.
4. Initial state revision is retained.
5. Target entity identity is explicit.
6. Target variable semantics are explicit.
7. Units are explicit.
8. Coordinate frame is explicit when relevant.
9. Forecast method/version is retained.
10. Parameters/configuration are retained.
11. Parent goal/plan is linked where applicable.
12. Missing target semantics blocks issuance.
13. Forecast revision creates lineage rather than overwriting.
14. Historical forecast remains unchanged after model update.

### B. Temporal semantics and applicability
15. Issue time is recorded.
16. Valid-from and valid-until are recorded.
17. Forecast horizon is explicit.
18. Temporal resolution is explicit.
19. Event window is distinguished from exact timestamp.
20. Timezone/calendar semantics are explicit where relevant.
21. Observation latency allowance is recorded.
22. Late observation policy is applied.
23. Expired unobserved forecast is censored/expired, not false.
24. Changed conditions are detected.
25. Out-of-domain condition is classified.
26. Applicability references AL-071.
27. Assumptions and exclusions are retained.
28. Known interventions are recorded.
29. Missing variables remain explicit.
30. Forecast is blocked if mandatory conditions are unresolved.

### C. Prediction representation and uncertainty
31. Exact-value forecast is allowed only under declared contract.
32. Interval forecast defines interval semantics.
33. Predictive interval is distinct from confidence interval.
34. Engineering tolerance is distinct from statistical interval.
35. Probability vector defines outcome space.
36. Probability vector normalization is checked.
37. Set-valued forecast preserves possible outcomes.
38. Qualitative forecast has explicit categories/ordering.
39. Uncertainty references AL-107.
40. Measurement uncertainty is separate from model uncertainty.
41. Aleatoric and epistemic components remain distinct where modeled.
42. Structural uncertainty is representable.
43. Unknown uncertainty is not silently zero.
44. Precision is not treated as universal confidence.
45. Unsupported probability conversion is rejected.

### D. Hierarchical forecast composition
46. Entity-level forecast declares scale.
47. Relation-level forecast declares endpoints/semantics.
48. Process forecast declares stages and transitions.
49. Situation forecast declares dependencies.
50. Goal/plan forecast links exact plan revision.
51. Higher-level forecast identifies lower-level dependencies.
52. Missing dependency blocks unsupported composition.
53. Units across levels are compatible.
54. Time scales across levels are compatible.
55. Entity identities are consistent.
56. Uncertainty propagation preserves missingness.
57. Higher-level prediction cannot overwrite observation.
58. Lower-level discrepancy propagation is typed.
59. Cyclic dependency is detected.
60. Composition contract is checked.
61. Alternative model outputs remain separate.
62. Forecast hierarchy revision is auditable.

### E. Observation intake and matching
63. Observation has immutable source/provenance.
64. Observation time and ingestion time are distinct.
65. Measurement method is retained.
66. Measurement units are validated.
67. Coordinate frame is validated.
68. Entity identity matching is checked.
69. Variable semantics matching is checked.
70. Temporal window matching is checked.
71. Multiple candidate forecasts remain ambiguous when appropriate.
72. Partial observation is not treated as complete.
73. Missing observation is not a negative outcome.
74. Censored outcome remains censored.
75. Duplicate observations retain lineage.
76. Changed source revision is preserved.
77. Outcome-driven selection of forecast is prohibited.
78. Unmatched observation remains available for diagnosis.

### F. Prediction-error metrics
79. Metric is declared before outcome.
80. Exact match/mismatch used only for categorical/exact contracts.
81. Residual sign convention is explicit.
82. Absolute/normalized residual declares scale.
83. Interval coverage is computed against correct interval.
84. Brier score uses valid probabilistic event definition.
85. Log score handles zero-probability events safely and transparently.
86. Ranked score requires ordered outcome space.
87. Sequence discrepancy preserves order semantics.
88. Constraint violation identifies exact constraint.
89. Qualitative agreement is not forced into numeric score.
90. Incompatible metric returns NOT_COMPARABLE.
91. Small sample metric uncertainty is reported.
92. Baseline metric uses same evaluation sample.
93. No universal cross-domain scalar error is emitted.

### G. Discrepancy diagnosis
94. Forecast mismatch creates discrepancy record.
95. Prediction error is not automatically model error.
96. Measurement error hypothesis is considered.
97. Identity mismatch hypothesis is considered.
98. Unit/time alignment error is considered.
99. Condition change is checked.
100. Intervention/policy change is checked.
101. Parameter mismatch is distinguished from structural mismatch.
102. Missing causal variable remains candidate explanation.
103. Multiple explanations can coexist.
104. Unknown cause remains unknown.
105. Explanations link supporting and contradicting evidence.
106. Explanations are routed to AL-130/131.
107. Plausible narrative without discriminating test is marked speculative.
108. Discriminating prediction is generated for competing explanations.

### H. Regime change and temporal behavior
109. Detector declares assumptions.
110. Autocorrelation impact is considered.
111. Seasonality is considered.
112. Minimum sample requirement is checked.
113. False-alarm behavior is recorded.
114. Detection latency is recorded.
115. Change point is candidate, not confirmed regime by default.
116. Parameter drift is distinguished from structural change.
117. Independent evidence is requested where required.
118. Regime split proposal preserves old regime history.
119. Regime merge proposal preserves lineage.
120. Detector is compared against suitable baseline.
121. Missing/irregular timestamps are handled explicitly.

### I. Calibration and generalization
122. Calibration and discrimination are reported separately.
123. Reliability diagram includes sample count.
124. Calibration error reports uncertainty.
125. Interval coverage and width are both reported.
126. Point loss matches decision/data assumptions.
127. Forecast horizon is stratified.
128. Domain/regime is stratified.
129. Missing/censored outcomes are disclosed.
130. Persistence baseline is included where appropriate.
131. Domain-specific baseline is documented.
132. Holdout split respects temporal ordering.
133. Future information leakage is detected.
134. Holdout reuse/tuning history is recorded.
135. Model selection history is preserved.
136. Performance is not generalized outside tested domain.
137. Better historical score is not treated as causal proof.
138. Negative results are retained.

### J. Learning and governance
139. Parameter update is a proposal.
140. Variable addition is a proposal.
141. Relation change is a proposal.
142. Causal structure change is a proposal.
143. Applicability revision is a proposal.
144. Measurement model revision is a proposal.
145. Original model revision is preserved.
146. Proposal includes evidence lineage.
147. Proposal includes competing hypotheses.
148. Proposal includes expected discriminating predictions.
149. Proposal includes counterexamples/regression tests.
150. Proposal includes rollback/reversal plan.
151. AL-113 governance controls canonical update.
152. No automatic fact promotion occurs.
153. No automatic skill promotion occurs.
154. No canonical model mutation occurs during forecast evaluation.

### K. Counterfactuals, interventions and orchestration
155. Observational forecast is distinct from intervention forecast.
156. Counterfactual is not presented as observed fact.
157. Causal assumptions are explicit.
158. Confounder assumptions are explicit.
159. Intervention semantics are explicit.
160. External intervention requires authority.
161. Prediction discrepancy can emit attention request to AL-272-36.
162. Prediction discrepancy can request replanning from AL-272-34.
163. Resource request routes through AL-272-35.
164. Orchestration event does not grant execution permission.
165. Goal scope is not silently changed.

### L. Audit and lifecycle
166. Forecast issue record is immutable.
167. Observation-match record is immutable.
168. Discrepancy record is immutable.
169. Supersession preserves prior forecast.
170. Cancellation reason is retained.
171. Expiry/censoring status is explicit.
172. Every issued forecast reaches terminal or unresolved status.
173. Replay inputs and versions are retained.
174. Nondeterminism is disclosed.
175. CI is not invoked.
176. Runtime execution is not claimed.

## 4. Acceptance criteria

- All 176 scenarios have deterministic fixtures and expected outcomes.
- Forecasts are bound to exact model revision, conditions, horizon and metric.
- Observation matching handles ambiguity, partiality, delay and censoring.
- Metrics are type-specific and assumption-aware.
- Measurement, model, parameter and regime discrepancies are distinct.
- Alternative explanations are testable.
- Calibration, baselines, holdouts and leakage are auditable.
- Model updates remain proposals under AL-113 governance.
- Forecast lifecycle and negative outcomes are immutable.
- CI is not invoked.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 176 specified |
| Deterministic fixtures | NOT_STARTED |
| Forecast object/schema integration | NOT_IMPLEMENTED |
| Hierarchical prediction engine | NOT_IMPLEMENTED |
| Observation matcher | NOT_IMPLEMENTED |
| Prediction-error evaluator | NOT_IMPLEMENTED |
| Discrepancy/change-point diagnosis | NOT_IMPLEMENTED |
| Calibration and baseline evaluator | NOT_IMPLEMENTED |
| Model-update proposal integration | NOT_IMPLEMENTED |
| Local tests | NOT RUN |
| Independent review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Runtime execution | NOT AUTHORIZED |
