# AL-483 — Error learning invariants and read-only views

**Связанный документ:** [AL-AR04-483](../architecture/00AR-04_AL-AR04-483_NEUROSCIENCE_ERROR_LEARNING_FEEDBACK.md).

## 88 invariants
1. Prediction is registered before feedback.
2. Unexpectedness alone does not prove error.
3. Direction and magnitude remain distinct.
4. Signed and unsigned errors are not conflated.
5. Sensory and reward prediction errors remain distinct.
6. Selection and execution errors remain distinct.
7. Measurement and model errors remain distinct.
8. Observation has source and timestamp.
9. Units and coordinates are comparable.
10. Noise is not treated as signal.
11. Observation uncertainty remains explicit.
12. Missing data is not guessed.
13. Delayed feedback is explicitly marked.
14. Sparse feedback does not invent intermediate scores.
15. Partial feedback is not a complete evaluation.
16. Positive outcome does not prove causal model.
17. Negative outcome does not refute whole model.
18. Conflicting sources are not averaged blindly.
19. Evidence provenance is retained.
20. Instrument quality is checked.
21. Localization seeks minimal explanatory discrepancy.
22. Correlation alone does not establish cause.
23. Alternative hypotheses remain available.
24. Tests discriminate between hypotheses.
25. Counterfactual reasoning belongs to AL-247.
26. Credit is not assigned by temporal adjacency alone.
27. Multiple steps may contribute.
28. Delayed outcome needs cautious attribution.
29. Environmental change is represented.
30. Change point is not inferred from one noisy sample.
31. Volatility affects confidence in old expectations.
32. New context does not inherit calibration blindly.
33. Immediate compensation differs from long-term learning.
34. Online correction differs from across-trial adaptation.
35. Correction of execution does not automatically rewrite model.
36. Local correction needs evidence.
37. Systematic error may require global revision.
38. Old hypothesis is retained until new one is tested.
39. Correction has risk and reversibility assessment.
40. Verification criteria are predeclared.
41. Post-correction independent verification is required.
42. One success does not prove stability.
43. Repeatability is checked across contexts.
44. Negative transfer is monitored.
45. No universal feedback schedule is assumed.
46. More feedback is not always better.
47. Feedback removal tests independence.
48. Self-prediction differs from post-hoc rationalization.
49. Subjective error awareness is calibrated.
50. Confidence does not replace evidence.
51. Unresolved uncertainty triggers escalation.
52. Critical discrepancy stops automatic continuation.
53. Unknown state is not assumed safe.
54. External action requires AL-417.
55. Execution belongs to AL-028/420.
56. Executive control belongs to AL-441.
57. Causal diagnosis belongs to AL-095/100.
58. Prediction-error ownership is not duplicated.
59. World Model remains AL-423.
60. Learning trajectory remains AL-214.
61. Semantic integration remains AL-436.
62. Abstraction remains AL-437.
63. Confidence calibration remains AL-435/470.
64. Agency monitoring remains AL-471.
65. Sensorimotor model remains AL-472.
66. Provenance remains AL-182/183.
67. Memory consolidation remains AL-074/023/177/178/245.
68. Continual learning remains AL-481.
69. Skill correction does not create another learner.
70. New knowledge retains provenance.
71. Simulation does not validate physical outcome.
72. Tool feedback has known limits.
73. Human feedback accounts for source competence.
74. Source disagreement remains visible until resolved.
75. Workaround is marked temporary.
76. Unresolved error is not marked fixed.
77. Changes retain history and rollback.
78. Correction is explainable from evidence.
79. Training data is not sole independent validation.
80. No hidden self-modification.
81. No second error engine.
82. No second evidence engine.
83. No separate belief database.
84. No new canonical owner.
85. Neural analogy is not implementation.
86. Structural checks are not scientific validation.
87. Scenarios remain NOT_STARTED until performed.
88. No CI/GitHub Actions.

## 10 read-only views
### EV483-V01 — Prediction register

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V02 — Error taxonomy

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V03 — Observation quality

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V04 — Discrepancy localization

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V05 — Causal diagnosis

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V06 — Correction proposals

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V07 — Feedback and credit assignment

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V08 — Post-correction validation

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V09 — Confidence and escalation

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

### EV483-V10 — Canonical owner audit

Read-only representation of predictions, observations, discrepancy evidence, provenance, uncertainty, correction history and canonical owner boundaries. No mutation of knowledge, confidence, skills, permissions or execution state.

## Structural acceptance
- 65 algorithm IDs AL483.01–AL483.65.
- 88 numbered invariants.
- 10 views EV483-V01–V10.
- 96 scenarios T396-001–T396-096, 8 × 12, all NOT_STARTED.
- Existing canonical owners remain unchanged; no parallel error/learner/evidence subsystem.
