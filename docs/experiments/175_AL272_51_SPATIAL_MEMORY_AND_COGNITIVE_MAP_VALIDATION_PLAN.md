# EXP-175 — AL-272-51 Spatial Memory and Cognitive Map Validation Plan

**Parent:** AL-272-51  
**Status:** NOT_STARTED  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT RUN  
**GitHub Actions / CI:** NOT INVOKED

## 1. Objective

Validate multi-layer spatial representations, coordinate-frame contracts, transform composition, uncertainty propagation, topology/metric/geometry semantics, localization, registration, map fusion, route proposals, hypothetical spatial reasoning, temporal updates and safety/authority boundaries.

## 2. Fixture families

- frame trees with valid, missing, cyclic and mismatched frame edges;
- right-handed and left-handed coordinate conventions;
- mixed units, axis order and coordinate epochs;
- well-conditioned, ill-conditioned, singular and uncertain transforms;
- point/pose covariance and interval/set-valued uncertainty;
- topological graphs with directed, blocked, unknown and conditional portals;
- metric occupancy grids at multiple resolutions;
- point clouds, meshes, surfaces and exact geometry with tolerance metadata;
- semantic objects with ambiguous aliases and affordances;
- partial, conflicting and dynamic occupancy observations;
- landmark aliasing and repeated visual patterns;
- localization cases with observable and degenerate geometry;
- map-registration datasets with inliers, outliers and narrow coverage;
- true and false loop-closure candidates;
- local metric submaps linked by uncertain topometric transforms;
- route problems with agent footprints, dynamic obstacles and unknown regions;
- hypothetical CAD/assembly configurations with omitted physics;
- map revisions, retractions, sensor calibration changes and stale snapshots;
- imported maps with untrusted provenance and incompatible frames.

## 3. Validation scenarios

### A. Spatial identity and representation
1. Spatial entity binds canonical entity ID.
2. Proximity does not merge entity identity.
3. Similar shape does not merge identity.
4. Ambiguous alias remains unresolved.
5. Map has stable identity.
6. Map revision is explicit.
7. Environment scope is explicit.
8. Intended use is explicit.
9. Spatial extent is explicit.
10. Resolution/precision is explicit.
11. Temporal validity is explicit.
12. Provenance is present.
13. Uncertainty is present or explicitly unavailable.
14. Topological layer is distinct from metric layer.
15. Metric layer is distinct from geometric layer.
16. Geometric layer is distinct from semantic layer.
17. Dynamic layer is time-indexed.
18. Cross-layer reference binds revisions.
19. Unknown representation type is quarantined.
20. No duplicate canonical world model is created.

### B. Coordinate frames and transforms
21. Coordinate tuple without frame is rejected.
22. Coordinate tuple with missing units is rejected.
23. Axis order mismatch is detected.
24. Handedness mismatch is detected.
25. Dimensionality mismatch is detected.
26. Coordinate epoch mismatch is detected.
27. Local frame is distinct from world frame.
28. Sensor frame is distinct from body frame.
29. Camera pixel frame is not treated as metric without calibration.
30. Machine frame is not treated as world frame without transform.
31. Part frame is not treated as assembly frame without transform.
32. Transform source frame is explicit.
33. Transform target frame is explicit.
34. Transform direction is explicit.
35. Transform convention is explicit.
36. Transform composition order is correct.
37. Intermediate frame mismatch blocks composition.
38. Frame revision mismatch blocks composition.
39. Inverse is not assumed.
40. Singular transform is detected.
41. Ill-conditioned transform is flagged.
42. Transform parameter uncertainty is retained.
43. Coordinate uncertainty is propagated.
44. Correlated uncertainty is retained where available.
45. Unknown covariance is not treated as zero.
46. Transform residual is retained.
47. Empirical error is not hidden.
48. Time-dependent transform uses epoch.
49. Dynamic frame transform is evaluated at correct epoch.
50. Transform chain lineage is inspectable.
51. Non-invertible transform is not inverted.
52. Units conversion is explicit.
53. Angular units are explicit.
54. Coordinate operation is deterministic or declares stochastic method.
55. Transform error bounds are propagated to downstream geometry.

### C. Topology, metric and geometry
56. Topological connectivity is distinguished from traversability.
57. Directed edge direction is respected.
58. Blocked portal is not traversed.
59. Unknown portal remains unknown.
60. Portal clearance is evaluated.
61. Region containment is distinguished from proximity.
62. Overlap is distinct from containment.
63. Disjointness requires valid evidence.
64. Qualitative left/right binds observer frame.
65. Front/behind binds orientation convention.
66. Above/below binds vertical axis.
67. Directional relation changes under frame rotation as expected.
68. Metric distance requires compatible frames.
69. Metric distance requires compatible units.
70. Distance uncertainty is propagated.
71. Geometric intersection uses declared tolerance.
72. Tangency uses declared tolerance.
73. Parallelism uses angular tolerance.
74. Perpendicularity uses angular tolerance.
75. Mesh approximation error is preserved.
76. Mesh is not treated as exact B-Rep.
77. Static geometric non-intersection is not safety certification.
78. Functional accessibility is distinct from geometric reachability.
79. Affordance is not inferred from semantic label alone.
80. Clearance uses agent/tool footprint.
81. Region boundary uncertainty is represented.
82. Open/closed boundary semantics are preserved.
83. Partial observation is not a complete boundary.
84. Grid resolution is not accuracy.
85. Unknown occupancy is not free.
86. Unknown occupancy is not occupied.
87. Conflicted occupancy remains conflicted.
88. Dynamic occupancy has timestamp.
89. Occupancy update preserves source history.
90. Map coverage and blind spots are reported.

### D. Localization, registration and map fusion
91. Landmark identity has confidence/status.
92. Repeated pattern aliasing is detected.
93. Landmark stability assumption is explicit.
94. Landmark observations retain provenance.
95. Localization returns pose uncertainty.
96. Localization supports multiple hypotheses.
97. Localization observability is assessed.
98. Degenerate geometry is detected.
99. Sensor model is explicit.
100. Motion prior is explicit.
101. Localization result binds map revision.
102. Localization result is timestamped.
103. Registration source/target maps are explicit.
104. Registration frame compatibility is checked.
105. Registration units are checked.
106. Registration epochs are checked.
107. Correspondence set is recorded.
108. Rejected correspondence is recorded.
109. Outlier policy is explicit.
110. Residual distribution is retained.
111. Spatial coverage is evaluated.
112. Narrow coverage flags weak global registration.
113. Degenerate registration is detected.
114. Independent validation is used where feasible.
115. Low residual does not prove global correctness.
116. Map fusion checks resolution.
117. Map fusion checks semantics.
118. Map fusion checks time validity.
119. Map fusion checks source trust.
120. Conflicting maps remain separately addressable.
121. Loop closure remains a candidate hypothesis.
122. False loop closure is challenged.
123. Loop closure checks topology and geometry.
124. Loop closure checks temporal change.
125. Loop closure revision is recorded.
126. Previous map snapshot is recoverable.
127. Topometric edge binds relative transform.
128. Topometric edge binds uncertainty.
129. Local submap identity remains stable.
130. Global topology does not invent local geometry.

### E. Spatial reasoning, navigation and imagination
131. Route request binds start state.
132. Route request binds goal state.
133. Goal tolerance is explicit.
134. Route request binds map revision.
135. Route request binds agent footprint.
136. Route request binds motion model.
137. Route request binds time horizon.
138. Route request binds traversability constraints.
139. Unknown space is not traversed by default.
140. Exploration policy is explicit.
141. Candidate routes are preserved.
142. Distance/time/energy/risk are separate.
143. Scalar route score declares weights.
144. Pareto-incomparable routes remain available.
145. Dynamic obstacles are time-indexed.
146. Predicted obstacle envelope is considered.
147. Clearance is checked along full route.
148. Route output is a proposal.
149. Route proposal does not authorize motion.
150. Stale map triggers review.
151. Localization degradation triggers review.
152. Blocked route triggers replanning.
153. Goal revision invalidates stale route.
154. Spatial imagination is labeled hypothetical.
155. Simulated state is distinct from observation.
156. Hypothetical object is not canonical real entity.
157. What-if output binds model revision.
158. What-if output binds assumptions.
159. Simulation fidelity is explicit.
160. Omitted physics is declared.
161. Geometric feasibility is not manufacturing feasibility.
162. Candidate assembly is not approved assembly.
163. Simulated trajectory is not actual movement.
164. Hypothetical state is not written as observed world state.
165. Collision candidate is not safety certification.

### F. Dynamics, memory, governance and safety
166. Trajectory binds frame and clock.
167. Velocity units are explicit.
168. Acceleration units are explicit.
169. Motion model is declared.
170. Prediction horizon is explicit.
171. Trajectory uncertainty is preserved.
172. Prediction is compared with timestamped observation.
173. Prediction error is typed.
174. Localization drift is distinguished from object motion.
175. Map change is distinguished from pose change.
176. Sensor calibration revision is retained.
177. Spatial observation is stored as episodic trace.
178. Observation binds source/sensor.
179. Observation binds timestamp.
180. Observation binds frame.
181. Map update is a candidate.
182. Map update binds source observations.
183. Map update is revisioned.
184. Remapping preserves previous map.
185. Canonical semantic owner remains AL-113.
186. Provenance owner remains AL-050.
187. Uncertainty owner remains AL-107.
188. Hypothesis owner remains AL-131.
189. Spatial memory owner remains AL-272-50.
190. Planning owner remains AL-272-34.
191. No duplicate canonical spatial store is created.
192. Imported map is untrusted until validation.
193. Imported map units are checked.
194. Imported map frames are checked.
195. Imported map provenance is retained.
196. External sensor access requires authority.
197. Physical movement is not authorized.
198. Machine actuation is not authorized.
199. Safety-critical use requires independent safety gates.
200. No autonomous map promotion occurs.

## 4. Acceptance criteria

- Coordinate and transform contracts reject ambiguous frame/unit/convention combinations.
- All map layers preserve distinct semantics and revision-bound cross-links.
- Unknown space and uncertainty survive localization, fusion and route generation.
- Registration and loop-closure methods detect degeneracy and preserve alternatives.
- Route planning is separated from physical actuation.
- Hypothetical spatial configurations never become observed world facts.
- Every map update preserves source lineage and previous snapshots.
- Canonical owner routing is validated.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 200 specified |
| Frame/transform validator | NOT_IMPLEMENTED |
| Topological/metric/geometric map integration | NOT_IMPLEMENTED |
| Localization/registration evaluator | NOT_IMPLEMENTED |
| Map fusion and loop-closure evaluator | NOT_IMPLEMENTED |
| Spatial relation engine | NOT_IMPLEMENTED |
| Route proposal planner | NOT_IMPLEMENTED |
| Spatial imagination/simulation evaluator | NOT_IMPLEMENTED |
| Fixtures | NOT_STARTED |
| Local tests | NOT RUN |
| Domain/safety review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
