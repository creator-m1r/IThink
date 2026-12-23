# AL-504 — Инварианты интерфейсной совместимости научных моделей и read-only views

**Связанный документ:** [AL-AR04-504](../architecture/00AR-04_AL-AR04-504_SCIENTIFIC_MODEL_INTERFACE_COMPATIBILITY.md).  
**Статус:** documentary L1; 120 инвариантов; 10 read-only evidence views.

## 1. Границы и цели

1. Every compatibility assessment has an explicit coupling purpose and target phenomenon.
2. Component and port versions are immutable within an assessment snapshot.
3. An absent interface declaration is UNKNOWN, not inferred from examples.
4. A model's individual validity does not establish composition validity.
5. A pairwise compatible link does not establish whole-composition readiness.
6. AL-504 audits interfaces; it does not compose or execute models.
7. Composition and orchestration are distinct contracts.
8. A declared scope accompanies every compatibility conclusion.
9. A model is not forced into a universal formalism.
10. Original component structure and provenance remain preserved.
11. A compatibility report does not certify empirical truth.
12. An unassessed port is never marked compatible by default.
13. A changed scope requires a new assessment version.
14. A component's assumptions and limitations remain attached to its ports.
15. A target phenomenon determines which interface properties are relevant.

## 2. Семантика и типы

16. Equal variable names do not prove equal meaning.
17. Different names may refer to equivalent quantities only after semantic resolution.
18. Semantic identity is delegated to AL-436/437.
19. Value type and scientific meaning are assessed separately.
20. Scalar/vector/tensor distinctions are explicit.
21. Shape and cardinality are part of the port contract.
22. Missing, null, zero and not-applicable values remain distinct.
23. State, parameter, observation, control and disturbance roles are not conflated.
24. Latent variables are not treated as directly observed values.
25. A derived quantity retains its derivation and source refs.
26. A unit-compatible quantity may still be semantically incompatible.
27. Ontology gaps remain UNKNOWN rather than guessed.
28. Coordinate frame and basis are explicit when spatial values are exchanged.
29. Semantic compatibility is not inferred from serialization compatibility.
30. The same numerical encoding may denote different scientific quantities.

## 3. Размерности, координаты и conventions

31. Units are explicit or the port is underspecified.
32. Physical dimensions are checked independently of labels.
33. A dimensionally valid equation is not thereby empirically true.
34. Unit conversions preserve uncertainty and significant limitations.
35. Coordinate frames and reference origins are explicit.
36. Sign conventions and flow directions are explicit.
37. Orientation and handedness are not assumed equal.
38. A coordinate transform has a defined domain and provenance.
39. A lossy projection is never labeled exact equivalence.
40. A conversion adapter has its own version and contract.
41. A conversion cannot silently change the target construct.
42. A dimensional mismatch blocks unconditional compatibility.
43. A numeric coefficient cannot silently repair incompatible units.
44. Formal proof obligations are delegated to AL-442.
45. Temperature offsets and scale conversions are distinguished from multiplicative unit changes.

## 4. Время и масштаб

46. Continuous, discrete and event-driven time are distinct.
47. Clock domains and timestamp semantics are explicit.
48. Sampling interval is not identical to characteristic process timescale.
49. Update frequency and update ordering are explicit.
50. Sample-and-hold semantics are recorded.
51. Stale values and missing updates have defined treatment or remain unknown.
52. Delays and temporal windows are explicit.
53. Different time scales require an explicit coupling rationale.
54. Temporal interpolation is a transformation with assumptions.
55. Temporal aggregation does not silently erase critical transients.
56. Multi-rate orchestration is outside AL-504 ownership.
57. Cyclic coupling records algebraic-loop and delay assumptions.
58. A temporal mismatch is not repaired by relabeling timestamps.
59. Time synchronization is assessed relative to the target phenomenon.
60. A time-zone or calendar convention is not confused with physical elapsed time.

## 5. Состояния, границы и физические ограничения

61. Read/write ownership is explicit for shared state.
62. Multiple writers require an explicit conflict-resolution owner.
63. Input and output roles do not imply causal direction.
64. Initial conditions are distinct from boundary conditions.
65. Valid ranges and forbidden states are explicit.
66. A component is not extrapolated beyond its declared regime without a separate assessment.
67. Conservation claims require domain provenance.
68. Balance equations preserve sign and control-volume conventions.
69. A flow is neither silently dropped nor counted twice.
70. A physical invariant check does not establish model completeness.
71. Spatial and temporal resolutions are explicit.
72. Grid remapping records interpolation and aggregation loss.
73. A missing boundary condition is not assumed to be zero.
74. Domain-specific causal claims are delegated to causal owners.
75. A boundary crossing between regimes requires an explicit validity reassessment.

## 6. Формализмы и неопределённость

76. ODE, PDE, algebraic, agent-based and event models retain their formalisms.
77. A formalism bridge is explicit and justified.
78. Deterministic and stochastic outputs are not conflated.
79. Random seeds and distributional assumptions are recorded where relevant.
80. Epistemic and aleatoric uncertainty remain distinct.
81. Covariance and dependence are preserved where available.
82. Uncertainty is not discarded during unit or coordinate conversion.
83. Shared source data is not counted as independent evidence.
84. A converter's error and uncertainty are explicit.
85. A black-box port is not assumed to expose all required internal states.
86. An interface is sufficient only relative to the coupling purpose.
87. Reversible and lossy transformations are distinguished.
88. Order-dependent adapters retain an explicit order.
89. Non-associative transformations are not silently reordered.
90. A stochastic realization is not mistaken for an ensemble distribution.

## 7. Совместимость и ремонт

91. Compatibility is evaluated dimension by dimension.
92. Overall COMPATIBLE requires every required dimension to pass.
93. CONDITIONALLY_COMPATIBLE lists every required condition.
94. INCOMPATIBLE records a concrete contradiction or violated contract.
95. UNDERSPECIFIED is distinct from INCOMPATIBLE.
96. NOT_ASSESSED is distinct from compatible and unknown.
97. A pairwise matrix preserves the reason for every status.
98. A suggested adapter is not automatically inserted.
99. A proposed repair does not mutate the source component.
100. Minimality of a repair does not prove scientific validity.
101. A repair preserves provenance and original versions.
102. Interface sufficiency is assessed against explananda.
103. Compositional interoperability exceeds syntax and type matching.
104. A failed compatibility test is a valid result, not a system failure.
105. A conditional status cannot be silently promoted after assumptions change.

## 8. Provenance, handoff и governance

106. Every port and adapter has provenance.
107. Assessment records identify exact component and port versions.
108. Shared assumptions are not counted as independent support.
109. A compatibility result never promotes epistemic status by itself.
110. AL-137 owns theory synthesis and composition decisions.
111. AL-193 owns causal model families and causal adjudication.
112. AL-436/437 own semantic resolution and abstraction.
113. AL-442 owns formal derivation and proof checking.
114. AL-245/030 own provenance.
115. AL-502 owns cross-source principle synthesis.
116. AL-503 owns explanatory obligation and gap diagnosis.
117. AL-504 creates no second model repository or semantic ontology.
118. AL-423 remains the sole World Model.
119. No assessment changes active knowledge without existing governance.
120. Human review and domain-owner authority remain attached to any proposed repair.

## 10 read-only evidence views

### EV504-V01 — Контекст и состав компонентов

**Поля:** coupling_request_ref; purpose; target_phenomena; component_refs; component_versions; formalism; declared_scope; applicability_regimes; reviewer_refs.

**Режим:** read-only projection over existing model, semantic, causal, formal and provenance owners. No new canonical store.

### EV504-V02 — Каталог интерфейсных портов

**Поля:** port_ref; component_ref; direction; semantic_entity_ref; role; value_type; shape; cardinality; optionality; read_write_semantics; provenance.

**Режим:** read-only projection over existing model, semantic, causal, formal and provenance owners. No new canonical store.

### EV504-V03 — Семантика, типы и единицы

**Поля:** source_port; target_port; semantic_resolution_ref; value_type; physical_dimension; unit; conversion_ref; missing_value_semantics; status; rationale.

**Режим:** read-only projection over existing model, semantic, causal, formal and provenance owners. No new canonical store.

### EV504-V04 — Координаты и conventions

**Поля:** source_frame; target_frame; basis; origin; orientation; handedness; sign_convention; transform_ref; transform_domain; uncertainty; compatibility_status.

**Режим:** read-only projection over existing model, semantic, causal, formal and provenance owners. No new canonical store.

### EV504-V05 — Время и пространственно-временной масштаб

**Поля:** clock_domain; timestamp_semantics; time_representation; sampling_interval; update_frequency; delay; temporal_window; spatial_grid; resolution; scale_compatibility.

**Режим:** read-only projection over existing model, semantic, causal, formal and provenance owners. No new canonical store.

### EV504-V06 — Состояния, режимы и физические ограничения

**Поля:** state_role; read_write_owners; initial_conditions; boundary_conditions; valid_range; regime; conservation_constraints; balance_terms; forbidden_states; domain_refs.

**Режим:** read-only projection over existing model, semantic, causal, formal and provenance owners. No new canonical store.

### EV504-V07 — Формализмы и неопределённость

**Поля:** formalism; solver_assumptions; deterministic_stochastic; uncertainty_type; covariance; dependence_refs; adapter_refs; lossiness; provenance.

**Режим:** read-only projection over existing model, semantic, causal, formal and provenance owners. No new canonical store.

### EV504-V08 — Матрица совместимости портов

**Поля:** source_port; target_port; dimension_statuses; overall_status; incompatibility_reason; assumptions; required_adapters; unresolved_items; assessment_version.

**Режим:** read-only projection over existing model, semantic, causal, formal and provenance owners. No new canonical store.

### EV504-V09 — Достаточность композиционного интерфейса

**Поля:** target_phenomenon; required_variables; exposed_variables; hidden_dependencies; missing_ports; information_loss; order_dependence; feedback_cycles; sufficiency_status.

**Режим:** read-only projection over existing model, semantic, causal, formal and provenance owners. No new canonical store.

### EV504-V10 — Передача и аудит

**Поля:** composition_readiness_ref; AL137/AL193 handoff; semantic/formal/provenance owner refs; proposed_repairs; reviewer; version_lineage; stop_reason; unresolved obligations.

**Режим:** read-only projection over existing model, semantic, causal, formal and provenance owners. No new canonical store.