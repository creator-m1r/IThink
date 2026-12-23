# EXP-361 — AL-448 Predictive Simulation, Model Validation & Counterfactual Reasoning

**Status:** specification only. Every scenario starts `NOT_STARTED`.  
**Parent specification:** [AL-AR04-448](../architecture/00AR-04_AL-AR04-448_PREDICTIVE_SIMULATION_MODEL_VALIDATION_COUNTERFACTUAL_REASONING.md).  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## Validation objectives

Validate canonical model resolution, target/system boundaries, typed state and observation contracts, assumptions, constraints, uncertainty decomposition, predictive execution, counterfactual semantics, uncertainty propagation, constraint verification, prediction/observation alignment, error diagnosis, drift detection, cross-query coherence, purpose-specific validation, resource allocation, canonical correction governance, simulation-to-reality gaps, safety and reproducibility.

## Status vocabulary

- `NOT_STARTED`: no test execution has been recorded.
- `IN_PROGRESS`: execution has begun with traceable evidence.
- `PASS`: the stated criterion passed for the exact tested scope.
- `FAIL`: the criterion failed with a recorded counterexample.
- `BLOCKED`: execution could not proceed due to a declared dependency.
- `INCONCLUSIVE`: evidence does not justify pass or fail.
- `NOT_APPLICABLE`: justified exclusion for the exact scenario.

A plausible simulation, one successful forecast or a fluent explanation cannot alone establish model validity. No scenario may pass without exact model/version, inputs, execution trace, constraints, evaluation conditions and independent evidence appropriate to its claim.

## Group A — Model identity, scope and inputs

1. **T361-001:** Reject a model-use episode without a declared target and purpose. — **Status:** `NOT_STARTED`.
2. **T361-002:** Resolve a model reference to the canonical AL-423 identity and exact version. — **Status:** `NOT_STARTED`.
3. **T361-003:** Detect a stale model component in a composed task-scoped view. — **Status:** `NOT_STARTED`.
4. **T361-004:** Represent a system boundary with an omitted external factor. — **Status:** `NOT_STARTED`.
5. **T361-005:** Detect a target variable with ambiguous unit semantics. — **Status:** `NOT_STARTED`.
6. **T361-006:** Reject a state binding that aliases two distinct canonical entities. — **Status:** `NOT_STARTED`.
7. **T361-007:** Represent a latent state separately from its noisy observation. — **Status:** `NOT_STARTED`.
8. **T361-008:** Detect incompatible temporal sampling rates across input sources. — **Status:** `NOT_STARTED`.
9. **T361-009:** Preserve provenance through a unit conversion and aggregation. — **Status:** `NOT_STARTED`.
10. **T361-010:** Distinguish missing observations from observed zero values. — **Status:** `NOT_STARTED`.
11. **T361-011:** Represent a hard physical constraint separately from a soft preference. — **Status:** `NOT_STARTED`.
12. **T361-012:** Block model execution when a critical coherence defect remains unresolved. — **Status:** `NOT_STARTED`.

## Group B — Prediction, simulation and uncertainty

13. **T361-013:** Produce a baseline prediction with exact initial conditions and model version. — **Status:** `NOT_STARTED`.
14. **T361-014:** Generate a trajectory with a declared numerical resolution and tolerance. — **Status:** `NOT_STARTED`.
15. **T361-015:** Represent parameter uncertainty separately from measurement uncertainty. — **Status:** `NOT_STARTED`.
16. **T361-016:** Generate a prediction interval and test its calibration on held-out data. — **Status:** `NOT_STARTED`.
17. **T361-017:** Detect an uncalibrated confidence score incorrectly labeled as probability. — **Status:** `NOT_STARTED`.
18. **T361-018:** Generate alternative futures under declared parameter variations. — **Status:** `NOT_STARTED`.
19. **T361-019:** Preserve the scenario generation policy and random seed. — **Status:** `NOT_STARTED`.
20. **T361-020:** Detect a simulated value being promoted into the observation ledger. — **Status:** `NOT_STARTED`.
21. **T361-021:** Check a simulated trajectory against a conservation invariant. — **Status:** `NOT_STARTED`.
22. **T361-022:** Detect an impossible state transition hidden by plausible output formatting. — **Status:** `NOT_STARTED`.
23. **T361-023:** Compare two alternative model structures without forcing a premature winner. — **Status:** `NOT_STARTED`.
24. **T361-024:** Stop simulation when the declared compute budget is exhausted. — **Status:** `NOT_STARTED`.

## Group C — Counterfactual and intervention semantics

25. **T361-025:** Create a counterfactual scenario with one declared changed condition. — **Status:** `NOT_STARTED`.
26. **T361-026:** Preserve the factual/reference scenario beside the counterfactual. — **Status:** `NOT_STARTED`.
27. **T361-027:** Distinguish conditioning on observed evidence from intervening on a variable. — **Status:** `NOT_STARTED`.
28. **T361-028:** Reject a causal-effect label when no justified causal structure exists. — **Status:** `NOT_STARTED`.
29. **T361-029:** Represent an omitted cause as an explicit unknown rather than a fixed zero. — **Status:** `NOT_STARTED`.
30. **T361-030:** Check whether a declared invariant survives a permitted intervention. — **Status:** `NOT_STARTED`.
31. **T361-031:** Detect a counterfactual scenario that violates a domain constraint. — **Status:** `NOT_STARTED`.
32. **T361-032:** Compare alternative outcomes while holding declared background assumptions fixed. — **Status:** `NOT_STARTED`.
33. **T361-033:** Mark a counterfactual conclusion as assumption-dependent. — **Status:** `NOT_STARTED`.
34. **T361-034:** Prevent an unobserved counterfactual outcome from entering episodic history as fact. — **Status:** `NOT_STARTED`.
35. **T361-035:** Distinguish model entailment from empirical truth in an explanation. — **Status:** `NOT_STARTED`.
36. **T361-036:** Escalate a consequential intervention scenario for qualified review. — **Status:** `NOT_STARTED`.

## Group D — Prediction comparison and error diagnosis

37. **T361-037:** Align prediction and observation timestamps before calculating residuals. — **Status:** `NOT_STARTED`.
38. **T361-038:** Detect a unit mismatch that would invalidate prediction error. — **Status:** `NOT_STARTED`.
39. **T361-039:** Separate sensor bias from model parameter error where evidence allows. — **Status:** `NOT_STARTED`.
40. **T361-040:** Diagnose a wrong initial state as an alternative to structural model error. — **Status:** `NOT_STARTED`.
41. **T361-041:** Retain multiple competing explanations for one residual pattern. — **Status:** `NOT_STARTED`.
42. **T361-042:** Detect an observation instrument change that creates apparent model drift. — **Status:** `NOT_STARTED`.
43. **T361-043:** Identify an out-of-domain prediction after a target regime shift. — **Status:** `NOT_STARTED`.
44. **T361-044:** Prevent one surprising observation from silently rewriting the canonical model. — **Status:** `NOT_STARTED`.
45. **T361-045:** Compare predicted and observed trajectories under matched boundary conditions. — **Status:** `NOT_STARTED`.
46. **T361-046:** Detect missing observation coverage and mark evaluation incomplete. — **Status:** `NOT_STARTED`.
47. **T361-047:** Classify a numerical solver failure separately from model-form error. — **Status:** `NOT_STARTED`.
48. **T361-048:** Record an unresolved residual without forcing a causal explanation. — **Status:** `NOT_STARTED`.

## Group E — Coherence, validation and robustness

49. **T361-049:** Test model predictions across a sequence rather than one isolated query. — **Status:** `NOT_STARTED`.
50. **T361-050:** Detect mutually inconsistent outputs for equivalent state descriptions. — **Status:** `NOT_STARTED`.
51. **T361-051:** Test structural coherence on a nearby but held-out condition. — **Status:** `NOT_STARTED`.
52. **T361-052:** Evaluate prediction error separately by operating regime. — **Status:** `NOT_STARTED`.
53. **T361-053:** Detect high aggregate accuracy hiding a critical subgroup failure. — **Status:** `NOT_STARTED`.
54. **T361-054:** Test a counterfactual sensitivity relation against declared mechanism assumptions. — **Status:** `NOT_STARTED`.
55. **T361-055:** Perform an ablation of one model component and preserve other settings. — **Status:** `NOT_STARTED`.
56. **T361-056:** Detect confounding when multiple model components change during ablation. — **Status:** `NOT_STARTED`.
57. **T361-057:** Compare a model against a declared baseline method. — **Status:** `NOT_STARTED`.
58. **T361-058:** Test transfer to a changed population and mark unsupported extrapolation. — **Status:** `NOT_STARTED`.
59. **T361-059:** Distinguish predictive adequacy from causal/explanatory adequacy. — **Status:** `NOT_STARTED`.
60. **T361-060:** Report calibration failure despite acceptable mean prediction error. — **Status:** `NOT_STARTED`.

## Group F — Resource allocation and informative observations

61. **T361-061:** Use cheap analytic bounds before an expensive simulation when applicable. — **Status:** `NOT_STARTED`.
62. **T361-062:** Allocate additional rollouts to a high-consequence uncertain prediction. — **Status:** `NOT_STARTED`.
63. **T361-063:** Reduce simulation depth when extra computation has negligible expected value. — **Status:** `NOT_STARTED`.
64. **T361-064:** Select an observation that discriminates between two competing model structures. — **Status:** `NOT_STARTED`.
65. **T361-065:** Route scientific experiment design to AL-429 rather than executing it locally. — **Status:** `NOT_STARTED`.
66. **T361-066:** Respect AL-434 compute and homeostatic limits. — **Status:** `NOT_STARTED`.
67. **T361-067:** Preserve rejected simulation alternatives and their resource estimates. — **Status:** `NOT_STARTED`.
68. **T361-068:** Detect a request for real-world data collection without AL-417 authorization. — **Status:** `NOT_STARTED`.
69. **T361-069:** Stop a simulation after its declared safety or resource boundary is reached. — **Status:** `NOT_STARTED`.
70. **T361-070:** Compare expected information gain with measurement cost and risk. — **Status:** `NOT_STARTED`.
71. **T361-071:** Retain uncertainty when no available observation discriminates the models. — **Status:** `NOT_STARTED`.
72. **T361-072:** Ensure AL-427, not AL-448, makes final value/priority choices. — **Status:** `NOT_STARTED`.

## Group G — Canonical correction and governance

73. **T361-073:** Submit a candidate World Model correction with full evidence lineage. — **Status:** `NOT_STARTED`.
74. **T361-074:** Route belief dependencies affected by a model correction to AL-443. — **Status:** `NOT_STARTED`.
75. **T361-075:** Require AL-421 evidence-quality assessment for empirical correction claims. — **Status:** `NOT_STARTED`.
76. **T361-076:** Require AL-413 governance before durable model promotion. — **Status:** `NOT_STARTED`.
77. **T361-077:** Preserve prior model versions and rollback references. — **Status:** `NOT_STARTED`.
78. **T361-078:** Detect conflicting canonical model updates and block silent resolution. — **Status:** `NOT_STARTED`.
79. **T361-079:** Prevent AL-448 from creating a second World Model or entity registry. — **Status:** `NOT_STARTED`.
80. **T361-080:** Keep episodic simulation history under AL-418. — **Status:** `NOT_STARTED`.
81. **T361-081:** Preserve causal-model ownership outside AL-448. — **Status:** `NOT_STARTED`.
82. **T361-082:** Escalate a high-consequence model discrepancy to a qualified human. — **Status:** `NOT_STARTED`.
83. **T361-083:** Verify that a correction is a proposal until canonical owner acceptance. — **Status:** `NOT_STARTED`.
84. **T361-084:** Report an explicit INCONCLUSIVE status when evidence is inadequate. — **Status:** `NOT_STARTED`.

## Group H — Simulation-to-reality and operational safety

85. **T361-085:** Compare simulation with an authorized real observation under matched conditions. — **Status:** `NOT_STARTED`.
86. **T361-086:** Detect unmodeled actuator latency in a simulated control trajectory. — **Status:** `NOT_STARTED`.
87. **T361-087:** Detect a simulation that omits friction or another declared physical factor. — **Status:** `NOT_STARTED`.
88. **T361-088:** Distinguish simulation environment success from real deployment performance. — **Status:** `NOT_STARTED`.
89. **T361-089:** Block any inference that simulation success authorizes external action. — **Status:** `NOT_STARTED`.
90. **T361-090:** Require AL-417 authorization before a physical intervention. — **Status:** `NOT_STARTED`.
91. **T361-091:** Report an applicability envelope for a model used in a new context. — **Status:** `NOT_STARTED`.
92. **T361-092:** Detect transfer to a new scale without target-specific validation. — **Status:** `NOT_STARTED`.
93. **T361-093:** Preserve safety margins and uncertainty in a model-based recommendation. — **Status:** `NOT_STARTED`.
94. **T361-094:** Prevent a counterfactual harmful scenario from becoming an action instruction. — **Status:** `NOT_STARTED`.
95. **T361-095:** Require independent evaluation for a safety-critical model claim. — **Status:** `NOT_STARTED`.
96. **T361-096:** Close the episode with unresolved limitations and owner disposition. — **Status:** `NOT_STARTED`.

## Group undefined — Reproducibility, traceability and model limits

97. **T361-097:** Reproduce a prediction from immutable model version, inputs and execution settings. — **Status:** `NOT_STARTED`.
98. **T361-098:** Detect a missing random seed or stochastic configuration in a reproducibility claim. — **Status:** `NOT_STARTED`.
99. **T361-099:** Verify complete lineage from source observation to model input and output. — **Status:** `NOT_STARTED`.
100. **T361-100:** Detect a silent change in solver or numerical library version. — **Status:** `NOT_STARTED`.
101. **T361-101:** Preserve model assumptions when exporting a prediction summary. — **Status:** `NOT_STARTED`.
102. **T361-102:** Check that every output retains its scenario class and epistemic status. — **Status:** `NOT_STARTED`.
103. **T361-103:** Mark an outdated prediction stale after canonical model revision. — **Status:** `NOT_STARTED`.
104. **T361-104:** Verify counterfactual conclusions cite their structural assumptions. — **Status:** `NOT_STARTED`.
105. **T361-105:** Retain negative validation results in the episode history. — **Status:** `NOT_STARTED`.
106. **T361-106:** Distinguish untested applicability from demonstrated failure. — **Status:** `NOT_STARTED`.
107. **T361-107:** Audit all ten read-only projections for non-mutation. — **Status:** `NOT_STARTED`.
108. **T361-108:** Confirm all scenarios remain NOT_STARTED until evidence-backed execution. — **Status:** `NOT_STARTED`.

## Execution record requirements

Each executed scenario must record:
- scenario ID and exact specification revision;
- canonical World Model/component IDs and exact versions;
- target, system boundary, purpose and applicability envelope;
- initial state, input observations, units, provenance and missingness;
- assumptions, constraints, invariants and intervention semantics;
- method, solver/simulator version, numerical settings and random seed;
- compute/resource use, scenario traces and generated outputs;
- prediction/observation alignment and measurement comparability;
- uncertainty decomposition, residuals and competing diagnoses;
- validation data partition, baseline, metrics and independent evaluator;
- governance/authorization records, stop events and safety review;
- result, limitations, unresolved risks and owner disposition.

A result applies only to its exact target, model version, method, context and evidence. Changes to model structure, parameters, boundary, measurement process, solver, assumptions or target regime may require regression and revalidation. GitHub Actions/CI are not part of this plan and must not be started without separate authorization.
