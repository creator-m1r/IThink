# AL-AR04-272-47 — Multiscale Scientific Modeling, Coupled Equations and Hierarchical System Composition

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-050, AL-071, AL-073, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-210, AL-272-30–46  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT_RUN

## 1. Purpose

Define a governed capability for constructing, analyzing and validating hierarchical scientific models composed of interacting subsystems operating across different physical, temporal, spatial, organizational and computational scales.

The system must not merely concatenate component equations. It must define explicit subsystem boundaries, interface variables, conservation/transfer semantics, state ownership, coupling direction, algebraic loops, communication schedules, temporal synchronization, spatial mappings, uncertainty propagation, interface contracts and composition-level validation.

The output is a versioned composite-model proposal with an inspectable dependency graph, component identities, interface contracts, coupling operators, scale assumptions, initialization conditions, numerical strategy, validation evidence, uncertainty and known limitations.

A successful component model does not guarantee a valid composite model. New coupling can introduce algebraic loops, stiffness, instabilities, emergent behavior, unmodeled delays, incompatible assumptions or conservation violations.

## 2. Research basis and evidence limits

### 2.1 Multiscale modeling
- Fish, Wagner & Keten (2021), *Mesoscopic and multiscale modelling in materials*, Nature Materials. Describes methods bridging length/time scales and coupling fine-scale information to continuum behavior. https://doi.org/10.1038/s41563-020-00913-0
- Wagner (2024), *Comparing the Complexity and Efficiency of Composable Modeling Techniques for Multi-Scale and Multi-Domain Complex System Modeling and Simulation Applications*. Compares composable approaches, including co-simulation and closure modeling, and their trade-offs. https://doi.org/10.3390/systems12030096

### 2.2 Standardized model interfaces and co-simulation
- Functional Mock-up Interface (FMI) 3.0 specification. Defines Model Exchange, Co-Simulation and Scheduled Execution interfaces; communication points, clocks, events, early return, intermediate updates and capability declarations. https://fmi-standard.org/docs/3.0/
- FMI 3.0.2 documentation. https://fmi-standard.org/docs/3.0.2/
- FMI 3.0 is an interface standard, not a universal co-simulation master algorithm. A coupling orchestrator must define synchronization, communication-step negotiation, event handling and error control explicitly.

### 2.3 Evidence limitations
- Multiscale methods rely on scale separation, closure assumptions, representative volume/element choices, homogenization or explicit coupling; these assumptions are domain-specific.
- Co-simulation can introduce communication delay and numerical error. A component's internal solver accuracy does not establish accuracy of the coupled simulation.
- Coupling method choice depends on stiffness, feedback strength, discontinuities, event timing, conservation requirements, solver capabilities and computational cost.
- Interface standards define exchange contracts, not correctness of model semantics or physical validity.
- A composite can produce emergent behavior not present in isolated components; this is a property to investigate, not proof of a new physical mechanism.
- Uncertainty can amplify, attenuate or become correlated through coupling; independent-error assumptions must not be made by default.
- Closure models and reduced-order models are approximations with declared domains, not interchangeable with the underlying detailed system.
- Strongly coupled systems may require monolithic or iterative coupling; explicit one-pass exchange can be unstable or biased.
- No single decomposition or scale-bridging technique is universally optimal.

## 3. Scope and non-goals

### In scope
- hierarchical system decomposition and component identity;
- multiscale/multiphysics/multidomain model composition;
- typed subsystem interfaces and ports;
- input/output/state/parameter ownership;
- directed and bidirectional coupling graphs;
- coupling contracts, units and coordinate transformations;
- conservation and balance contracts;
- algebraic-loop detection and initialization;
- continuous, discrete, event-driven and clocked components;
- co-simulation and model-exchange orchestration proposals;
- time-scale and spatial-scale analysis;
- strong/weak coupling classification;
- coupling-step selection and synchronization error;
- numerical stability and convergence analysis;
- closure, homogenization and reduced-order model interfaces;
- uncertainty and sensitivity propagation through coupled systems;
- emergent behavior and cross-scale feedback analysis;
- component replacement and compatibility validation;
- reproducible composite-model manifests and human-governed review.

### Out of scope
- replacing AL-272-44 model construction/simulation;
- replacing AL-272-45 parameter estimation/model revision;
- replacing AL-272-46 equation discovery;
- replacing AL-272-38 causal identification;
- replacing AL-272-39 experiment design and authorization;
- creating a second canonical world-model or entity registry;
- automatic deployment, industrial control, actuation or safety certification;
- assuming FMI compliance proves component or composite model validity.

## 4. Canonical ownership

AL-272-47 owns:
- composite-model composition contracts;
- subsystem boundary and port compatibility reports;
- coupling graph and coupling-operator proposals;
- scale-bridging contracts;
- synchronization and coupling-error reports;
- algebraic-loop and initialization diagnostics;
- composite validation plans and cross-component discrepancy reports.

Existing owners remain:
- AL-113 — canonical world model and entity identity;
- AL-050 — evidence/provenance;
- AL-107 — uncertainty semantics;
- AL-071 — applicability and authority;
- AL-121 — generic composition contracts;
- AL-130 — discrepancy diagnosis;
- AL-131 — hypothesis lifecycle;
- AL-272-30 — verification and counterexamples;
- AL-272-34 — hierarchical planning;
- AL-272-35 — resource/metareasoning;
- AL-272-37 — prediction;
- AL-272-38 — causal analysis;
- AL-272-39 — experiment design;
- AL-272-40 — evidence synthesis;
- AL-272-41/42/43 — graph, inference and hypothesis proposals;
- AL-272-44 — component model construction and simulation artifact lifecycle;
- AL-272-45 — parameter estimation and model refinement;
- AL-272-46 — equation discovery.

Do not create a second canonical component registry, model registry, evidence store, uncertainty store or world-model database. Composite artifacts reference canonical model/component identities and carry their own immutable composition version.

## 5. Formal composite-system model

A composite model is:

**CSM = (G, C, P, L, X, U, Y, Q, T, S, I, V, E)**

Where:
- G — hierarchical decomposition graph;
- C — component model instances and immutable versions;
- P — typed ports and interface variables;
- L — coupling links and directionality;
- X — state ownership and state mappings;
- U — inputs, disturbances and external boundary conditions;
- Y — outputs and observables;
- Q — coupling operators, transformations and conservation contracts;
- T — temporal/spatial scale and synchronization model;
- S — solver/orchestrator configuration;
- I — initialization and consistency conditions;
- V — validation, uncertainty and applicability evidence;
- E — provenance, execution environment and reproducibility manifest.

The graph may contain hierarchy, shared resources, feedback, cyclic coupling, event dependencies and spatial adjacency. It must not be forced into a tree if the real system is a network.

## 6. Component model contract

Each component reference binds:
- canonical component/model identity and immutable version;
- model class and governing-equation references;
- declared state variables;
- input/output ports;
- internal parameters and parameter authority;
- units, coordinate frames and sign conventions;
- operating envelope and boundary conditions;
- temporal/spatial resolution;
- initialization requirements;
- solver/integration capabilities;
- event/clock behavior;
- uncertainty representation;
- conservation/balance properties;
- assumptions, exclusions and failure modes;
- provenance and validation evidence.

A component's internal variables are private unless explicitly exposed through a port. A composition cannot silently mutate component parameters or reinterpret hidden states.

## 7. Typed ports and interface semantics

Port kinds include:
- POWER / ENERGY;
- MASS_FLOW / MATERIAL_FLOW;
- FORCE / TORQUE;
- MOTION / POSITION / VELOCITY;
- THERMAL;
- ELECTRICAL;
- FLUID / PRESSURE / FLOW;
- SIGNAL / MEASUREMENT;
- COMMAND / CONTROL;
- EVENT / CLOCK;
- INFORMATION / STATE_ESTIMATE;
- CUSTOM_TYPED.

A port contract declares:
- direction: INPUT, OUTPUT, BIDIRECTIONAL, EVENT_INPUT, EVENT_OUTPUT;
- quantity semantic and unit;
- coordinate frame and orientation;
- causal/temporal interpretation;
- continuous/discrete/event behavior;
- sampling and update policy;
- range, rate and validity constraints;
- quality/uncertainty;
- ownership and authority;
- failure/invalid-value behavior.

Matching names or dimensions do not prove semantic compatibility. For example, torque and energy share units but are different quantities. Typed semantics must reject such false matches.

## 8. Coupling contracts

Each coupling link declares:
- source and destination port identities;
- transformation function and version;
- directionality and feedthrough semantics;
- unit/frame conversion;
- latency and communication interval;
- interpolation/extrapolation policy;
- hold-last-value or missing-data behavior;
- conservation/balance obligation;
- uncertainty/covariance mapping;
- error tolerance;
- event propagation rules;
- failure isolation and fallback;
- applicability envelope.

Coupling categories:
- DIRECT_FEEDTHROUGH;
- DELAYED;
- SAMPLE_AND_HOLD;
- EVENT_TRIGGERED;
- CLOCK_SYNCHRONIZED;
- ITERATIVE_STRONG;
- ONE_WAY_WEAK;
- BIDIRECTIONAL_WEAK;
- CONSERVATIVE_FLUX;
- SPATIAL_FIELD_MAPPING;
- REDUCED_ORDER_CLOSURE.

No implicit unit, sign, coordinate, temporal or semantic conversion is permitted.

## 9. Coupling graph and dependency analysis

Construct a directed multigraph over components, ports and coupling operators. Preserve multiple physical and informational links between the same component pair.

Analyze:
- strongly connected components;
- feedforward and feedback paths;
- algebraic loops;
- delayed cycles;
- event dependencies;
- shared-resource contention;
- state ownership conflicts;
- dependency ordering;
- causal versus merely computational edges;
- cycle-breaking assumptions.

A graph cycle is not automatically an algebraic loop: delay, state and event semantics matter. Conversely, an apparent acyclic component diagram can hide algebraic loops inside interface equations.

## 10. Algebraic loops and consistent initialization

Detect simultaneous constraints where outputs depend instantaneously on connected inputs in a closed cycle.

For each loop:
- derive participating equations and port variables;
- classify linear/nonlinear and continuous/discrete structure;
- identify whether a state or delay breaks the loop;
- define a consistent initialization problem;
- specify solver and convergence criteria;
- define admissible initial-state set;
- test uniqueness/existence where possible;
- preserve multiple or no-solution states;
- report conditioning and sensitivity.

No arbitrary initial value or hidden delay may be introduced merely to make a simulation run. If consistent initialization cannot be established, composite execution is blocked or explicitly marked exploratory.

## 11. Temporal scale and synchronization

Each component declares:
- fastest and slowest relevant dynamics;
- internal integration step or event schedule;
- communication interval;
- event timing precision;
- output sampling;
- solver stability region/limitations;
- latency and transport delay.

The orchestrator evaluates:
- fixed versus variable communication steps;
- synchronized clocks;
- event localization;
- interpolation/extrapolation;
- communication-step rejection/retry;
- rollback capability;
- early return;
- adaptive step refinement;
- temporal aliasing and missed events.

A communication interval is not automatically equal to a component's integration step. Large communication steps may miss fast transients or destabilize strong feedback. Small steps may waste resources and still fail if component solvers are incompatible.

## 12. Spatial and physical scale bridging

Scale relations may involve:
- atomistic/molecular to mesoscopic;
- mesoscopic to continuum;
- component to machine;
- machine to production line;
- local process to facility/system;
- sensor sampling to physical field;
- discrete geometry to continuous approximation.

Bridge types:
- homogenization;
- representative volume/element;
- averaging/coarse-graining;
- upscaling/downscaling;
- domain decomposition;
- boundary-condition exchange;
- closure model;
- reduced-order surrogate;
- spatial interpolation/projection;
- conservative remapping.

Every bridge declares scale separation, assumptions, representative domain, boundary effects, unresolved degrees of freedom, conservation properties, error bounds and validity range. If scale separation is absent, a standard homogenization assumption cannot be applied without justification.

## 13. Conservation, balances and interface consistency

Where applicable, define conservation contracts for:
- mass;
- energy;
- momentum;
- charge;
- material species;
- fluid volume;
- information/accounting quantities where formally meaningful.

A balance contract specifies:
- control volume/system boundary;
- sign convention;
- storage term;
- inflow/outflow;
- generation/consumption;
- exchange with neighboring components;
- units and temporal integration;
- numerical tolerance and uncertainty.

For a shared interface, outgoing flux from one component and incoming flux to another must reconcile under the declared transformation and sign convention. Nonconservative coupling is allowed only when explicitly justified and its discrepancy is measured.

Do not impose conservation on an open subsystem without accounting for external exchange. Do not equate numerical balance residual with physical model correctness.

## 14. Coupling strength and numerical strategy

Classify coupling:
- weak: one-way or weak feedback under declared sensitivity bounds;
- strong: outputs materially affect upstream states within the coupling interval;
- stiff: widely separated dynamic time constants or fast constraints;
- event-dominated: discontinuities/triggered transitions dominate;
- algebraically constrained: instantaneous simultaneous equations;
- multirate: component time scales require distinct integration schedules.

Possible strategies:
- monolithic integration;
- partitioned explicit coupling;
- partitioned implicit/iterative coupling;
- waveform relaxation;
- multirate integration;
- event-driven scheduling;
- co-simulation with communication-step control;
- reduced-order coupling.

Selection must account for stability, convergence, conservation, error, solver capabilities and resource budget. The specification does not mandate one universal master algorithm.

## 15. Coupling error and convergence

Separate:
- component integration error;
- communication/interpolation error;
- spatial mapping error;
- coupling iteration error;
- initialization error;
- model-form discrepancy;
- measurement error;
- scale-bridging/closure error.

For iterative coupling, preserve:
- iteration sequence;
- residual definition;
- convergence norm;
- tolerance;
- relaxation/acceleration method;
- maximum iterations;
- divergence detection;
- rollback/restart behavior.

Convergence of an iteration does not prove that the underlying model is physically valid. A small coupling residual does not eliminate component model-form error.

## 16. Uncertainty and sensitivity propagation

Preserve uncertainty types and dependencies:
- parameter uncertainty;
- state uncertainty;
- measurement uncertainty;
- structural/model-form uncertainty;
- boundary-condition uncertainty;
- coupling-transform uncertainty;
- numerical uncertainty;
- scale-bridge uncertainty.

Do not assume component uncertainties are independent. Shared measurements, common parameters, common environmental inputs and feedback create correlation.

Propagation methods may include:
- interval bounds;
- linearized covariance;
- sensitivity/Jacobian propagation;
- Monte Carlo;
- ensemble propagation;
- polynomial chaos or other surrogate expansions where justified;
- worst-case bounded analysis.

Every method declares distributional/independence assumptions, approximation error and computational cost. If uncertainty cannot be propagated credibly, report an incomplete uncertainty result rather than a falsely precise output.

## 17. Emergent behavior and cross-component effects

Analyze system-level phenomena such as:
- oscillations from feedback;
- resonance and synchronization;
- instability introduced by coupling;
- bottlenecks and queue propagation;
- cascading failure;
- phase transitions/regime changes;
- resource competition;
- emergent delay;
- nonlinear threshold effects;
- amplification or attenuation of local disturbances.

Distinguish:
- behavior present in a component;
- behavior produced by coupling;
- behavior produced by boundary/initial conditions;
- numerical artifact;
- unmodeled external influence.

An emergent pattern is a descriptive observation until mechanism and causal claims are separately tested. Preserve rival explanations and discriminating predictions through AL-272-43/38.

## 18. Reduced-order and closure models

A reduced-order or closure component must bind:
- source high-fidelity model/data;
- reduction method and version;
- retained states/modes/features;
- discarded dynamics;
- training/calibration domain;
- error bounds and validation;
- conservation and stability properties;
- extrapolation restrictions;
- update/retraining authority.

A closure model is not silently treated as a physical component with exact semantics. Coupling a reduced model to another subsystem requires interface compatibility and error propagation analysis.

## 19. Model replacement and version compatibility

Replacing a component requires:
- semantic interface compatibility;
- port/unit/frame compatibility;
- state mapping;
- parameter mapping;
- initialization mapping;
- event/clock compatibility;
- conservation compatibility;
- temporal/spatial scale compatibility;
- uncertainty comparison;
- regression replay;
- composite-level validation.

Version-compatible interfaces do not imply behavioral equivalence. A replacement proposal must preserve both old and new component references and identify affected composite models.

## 20. Co-simulation interface and standards alignment

Where external model exchange is used, inspect standards such as FMI 3.0 and explicitly distinguish:
- Model Exchange: importer owns integration;
- Co-Simulation: component typically advances with its own solver;
- Scheduled Execution: importer schedules model partitions.

Record capability flags and unsupported features. FMI is an interface contract; the composite orchestrator must still specify synchronization, event handling, error control, initialization and rollback. Never infer support for a feature not declared by the component.

No external binary, FMU or plugin is executed merely because it conforms to an interface. Execution requires sandbox, provenance, resource, security and human-authority checks.

## 21. Composite validation and test strategy

Validation must occur at multiple levels:
1. component contract validation;
2. port and coupling compatibility;
3. graph and loop validation;
4. initialization consistency;
5. numerical solver/coupling convergence;
6. conservation and balance;
7. temporal/spatial scale adequacy;
8. uncertainty propagation;
9. composite behavior against independent observations;
10. perturbation, fault and boundary tests;
11. model replacement regression;
12. intended-use validation.

A validated component is not automatically a validated subsystem, and validated subsystems are not automatically a validated composite.

## 22. Reproducible composite-model package

The immutable package binds:
- composite model identity/version;
- component identities/versions/hashes;
- decomposition graph;
- ports and interface schemas;
- coupling links and operators;
- unit/frame mappings;
- scale-bridge contracts;
- solver/orchestrator configuration;
- time-step and event schedules;
- initialization conditions;
- data and boundary-condition snapshots;
- uncertainty assumptions;
- validation fixtures and results;
- software/hardware environment;
- execution seed/stream where relevant;
- resource usage;
- output and trace hashes;
- human review/approval scope.

A component update creates a new composite revision. Historical runs remain bound to the exact component set used.

## 23. Procedures

### AL272-47-01 — Composite modeling task intake
Declare system boundary, intended use, required scales, outputs, evidence and authority.

### AL272-47-02 — Hierarchical system decomposition
Decompose system into components without erasing network and feedback topology.

### AL272-47-03 — Component identity and version binding
Bind canonical model identities and immutable revisions.

### AL272-47-04 — Component contract extraction
Extract state, parameters, ports, assumptions, capabilities and validation envelope.

### AL272-47-05 — Port semantic typing
Assign quantity semantics, units, frames and direction.

### AL272-47-06 — Port compatibility analysis
Check semantic, dimensional, temporal and operational compatibility.

### AL272-47-07 — Coupling-link construction
Create explicit links and transformation contracts.

### AL272-47-08 — Coupling graph construction
Build directed multigraph and preserve parallel interactions.

### AL272-47-09 — Dependency and cycle analysis
Identify feedback paths, strongly connected components and event dependencies.

### AL272-47-10 — Algebraic-loop detection
Find instantaneous closed dependency loops.

### AL272-47-11 — Consistent initialization analysis
Construct and validate composite initial conditions.

### AL272-47-12 — Time-scale characterization
Classify component time constants, event rates and solver steps.

### AL272-47-13 — Temporal synchronization planning
Define clock, communication-point and event synchronization.

### AL272-47-14 — Coupling-step adaptation
Propose communication-step refinement/rejection from error and stability evidence.

### AL272-47-15 — Spatial-scale characterization
Record domains, meshes, resolutions and representative scales.

### AL272-47-16 — Scale-bridging method selection
Select justified homogenization, mapping, closure or reduction contracts.

### AL272-47-17 — Conservative field/flux mapping
Validate transfer of spatial fields and conserved quantities.

### AL272-47-18 — Conservation contract construction
Define boundary, storage, inflow/outflow and balance semantics.

### AL272-47-19 — Cross-component balance audit
Compare paired exchange terms and system-level conservation residuals.

### AL272-47-20 — Coupling-strength classification
Classify weak, strong, stiff, event-driven and algebraically constrained links.

### AL272-47-21 — Numerical coupling strategy selection
Compare monolithic, explicit, implicit, iterative, multirate and co-simulation approaches.

### AL272-47-22 — Iterative coupling convergence audit
Evaluate residuals, iteration stability and stopping conditions.

### AL272-47-23 — Coupling error decomposition
Separate solver, communication, mapping, initialization and model errors.

### AL272-47-24 — Uncertainty dependency graph construction
Preserve shared sources and correlated uncertainties.

### AL272-47-25 — Composite uncertainty propagation
Propagate uncertainty under explicit assumptions and method limits.

### AL272-47-26 — Sensitivity and influence analysis
Trace local parameter/state perturbations through system dependencies.

### AL272-47-27 — Emergent behavior detection
Identify composite behaviors absent from isolated-component baselines.

### AL272-47-28 — Emergence artifact discrimination
Compare physical, coupling, numerical and external-cause explanations.

### AL272-47-29 — Reduced-order component contract
Bind reduction method, retained/discarded dynamics and validity domain.

### AL272-47-30 — Closure model validity audit
Check scale assumptions, stability, conservation and extrapolation.

### AL272-47-31 — Component replacement compatibility
Compare interface and behavioral contracts across versions.

### AL272-47-32 — Composite regression impact analysis
Identify affected composite models and historical experiments after component changes.

### AL272-47-33 — FMI capability and interface audit
Inspect declared Model Exchange, Co-Simulation and Scheduled Execution capabilities.

### AL272-47-34 — Co-simulation orchestration contract
Specify master coordination, communication steps, events, rollback and error handling.

### AL272-47-35 — Fault and boundary propagation analysis
Trace component faults, saturation, missing signals and boundary disturbances.

### AL272-47-36 — Composite model validation planning
Generate multilevel validation obligations and independent evidence requirements.

### AL272-47-37 — Composite counterexample generation
Construct bounded interface, coupling and system-level counterexamples.

### AL272-47-38 — Composite discrepancy diagnosis
Route observed mismatch to data, component, coupling, scale or system-structure hypotheses.

### AL272-47-39 — Cross-scale model discrimination
Identify observations distinguishing alternative coupling/closure models.

### AL272-47-40 — Resource-aware composition analysis
Estimate memory, compute, communication and storage cost; route budgets to AL-272-35.

### AL272-47-41 — Composite reproducibility packaging
Create immutable manifest of components, couplings, solvers, inputs and outputs.

### AL272-47-42 — Composite applicability-envelope construction
Declare validated system configurations, operating ranges and excluded regimes.

### AL272-47-43 — Human engineering/scientific review
Present interfaces, assumptions, conservation, uncertainty, numerical risks and validation.

### AL272-47-44 — Canonical ownership and lifecycle audit
Ensure no duplicate registries or unauthorized model promotion.

### AL272-47-45 — Composite model revision proposal
Produce a new immutable composite candidate with explicit change impact and revalidation obligations.

## 24. Invariants

1. Every composite has immutable identity.
2. Every composite revision has a distinct version.
3. Every composite binds intended use.
4. Every composite declares system boundary.
5. Every composite declares operating context.
6. Every composite binds component identities.
7. Every component version is immutable in the composition manifest.
8. Component lineage is preserved.
9. Component assumptions are preserved.
10. Component applicability is preserved.
11. Component validation evidence is preserved.
12. Component internal states are private by default.
13. Exposed states require explicit port contracts.
14. Component parameter ownership is explicit.
15. Composition cannot silently mutate component parameters.
16. Every port has stable identity.
17. Every port has semantic type.
18. Every port has direction.
19. Every port has unit or explicit unknown unit.
20. Every port has coordinate frame where relevant.
21. Every port has sign convention where relevant.
22. Every port has temporal semantics.
23. Every port has sampling/update policy.
24. Every port has validity range.
25. Every port has uncertainty/quality semantics.
26. Names do not establish port compatibility.
27. Equal dimensions do not establish semantic identity.
28. Torque and energy remain semantically distinct.
29. Every coupling has stable identity.
30. Every coupling binds source port.
31. Every coupling binds destination port.
32. Every coupling declares directionality.
33. Every coupling declares transformation.
34. Every coupling transformation is versioned.
35. Unit conversion is explicit.
36. Coordinate transformation is explicit.
37. Sign conversion is explicit.
38. Temporal conversion is explicit.
39. No hidden latency is introduced.
40. Direct feedthrough is explicit.
41. Delayed coupling is explicit.
42. Sample-and-hold semantics are explicit.
43. Event coupling semantics are explicit.
44. Clock synchronization semantics are explicit.
45. Missing-value behavior is explicit.
46. Interpolation policy is explicit.
47. Extrapolation policy is explicit.
48. Coupling error tolerance is explicit.
49. Coupling applicability is explicit.
50. Coupling graph is a directed multigraph where required.
51. Parallel links are not collapsed without semantic equivalence.
52. Feedback paths are preserved.
53. Strongly connected components are identified.
54. Graph cycle is not automatically called algebraic loop.
55. Algebraic loops are detected from instantaneous dependencies.
56. Delays and state dependencies are distinguished.
57. Event dependencies are preserved.
58. Computational dependency is not automatically causal relation.
59. State ownership conflicts are detected.
60. Shared-resource dependencies are preserved.
61. Cycle-breaking assumptions are explicit.
62. Algebraic-loop participants are listed.
63. Algebraic-loop equations are preserved.
64. Loop linearity/nonlinearity is classified.
65. Loop solver is explicit.
66. Loop convergence criterion is explicit.
67. Loop initialization is explicit.
68. Multiple initial solutions are preserved.
69. No-solution initialization is preserved.
70. Arbitrary initial values are not silently injected.
71. Hidden delay is not used to conceal a loop.
72. Initialization failure blocks validated status.
73. Component fastest relevant time scale is declared.
74. Component slowest relevant time scale is declared where known.
75. Internal solver step is distinct from communication step.
76. Communication interval is explicit.
77. Event timing precision is explicit.
78. Clock semantics are explicit.
79. Temporal aliasing risk is evaluated.
80. Missed-event risk is evaluated.
81. Step refinement criteria are explicit.
82. Step rejection/retry behavior is explicit.
83. Rollback capability is declared.
84. Early-return capability is declared.
85. Solver stability limitations are preserved.
86. Temporal synchronization does not assume identical component clocks.
87. Spatial domain is explicit.
88. Coordinate frame is explicit.
89. Mesh/grid resolution is preserved.
90. Spatial sampling limitations are preserved.
91. Scale hierarchy is explicit.
92. Scale separation is not presumed.
93. Representative volume/element assumptions are explicit.
94. Homogenization assumptions are explicit.
95. Coarse-graining method is versioned.
96. Upscaling transformation is explicit.
97. Downscaling transformation is explicit.
98. Boundary effects are retained.
99. Unresolved degrees of freedom are disclosed.
100. Closure model validity range is explicit.
101. Reduced-order model source is preserved.
102. Discarded dynamics are disclosed.
103. Reduction error is quantified or unknown.
104. Reduced model stability is evaluated.
105. Reduced model conservation behavior is evaluated.
106. Extrapolation limits are explicit.
107. Mass balance boundary is explicit where applicable.
108. Energy balance boundary is explicit where applicable.
109. Momentum balance boundary is explicit where applicable.
110. Charge balance boundary is explicit where applicable.
111. Species/material balance boundary is explicit where applicable.
112. Storage terms are explicit.
113. Inflow terms are explicit.
114. Outflow terms are explicit.
115. Generation/consumption terms are explicit.
116. Sign conventions are consistent.
117. Interface fluxes reconcile under declared transformations.
118. Open-system exchange is not mistaken for violation.
119. Nonconservative coupling is disclosed.
120. Numerical residual is not proof of physical correctness.
121. Coupling strength is classified.
122. Stiffness is considered.
123. Event-dominated behavior is classified.
124. Algebraic constraints are classified.
125. Strong feedback is not treated as one-way coupling.
126. Explicit coupling stability is evaluated.
127. Implicit coupling convergence is evaluated.
128. Monolithic solver requirements are disclosed.
129. Multirate solver schedule is explicit.
130. Co-simulation master behavior is specified.
131. No universal coupling algorithm is assumed.
132. Component integration error is separated.
133. Communication error is separated.
134. Interpolation error is separated.
135. Spatial mapping error is separated.
136. Coupling iteration error is separated.
137. Initialization error is separated.
138. Model-form error is separated.
139. Measurement error is separated.
140. Scale-bridge error is separated.
141. Iteration residual definition is explicit.
142. Convergence norm is explicit.
143. Iteration tolerance is explicit.
144. Maximum iteration count is explicit.
145. Divergence is detected.
146. Relaxation method is recorded.
147. Failed iteration is preserved.
148. Convergence does not prove physical validity.
149. Component uncertainty is preserved.
150. Shared uncertainty sources are preserved.
151. Correlation is not assumed absent.
152. Common inputs are identified.
153. Shared parameters are identified.
154. Feedback-induced dependence is considered.
155. Parameter uncertainty is distinguished.
156. State uncertainty is distinguished.
157. Boundary uncertainty is distinguished.
158. Coupling uncertainty is distinguished.
159. Numerical uncertainty is distinguished.
160. Structural uncertainty is distinguished.
161. Scale-bridge uncertainty is distinguished.
162. Propagation method is explicit.
163. Distribution assumptions are explicit.
164. Independence assumptions are explicit.
165. Approximation error is disclosed.
166. Uncertainty failure returns incomplete status.
167. Sensitivity pathways are traceable.
168. Local perturbation propagation is evaluated.
169. Shared resource competition is represented.
170. Emergent behavior is compared to isolated baselines.
171. Emergent behavior is not automatically called a new mechanism.
172. Numerical artifact is considered.
173. Boundary-condition explanation is considered.
174. External influence explanation is considered.
175. Rival explanations are preserved.
176. Regime changes are scoped.
177. Cascading failures are bounded and modeled safely.
178. Fault propagation does not authorize actuation.
179. Component replacement creates new composite revision.
180. Old component version remains referenced historically.
181. Interface compatibility is checked.
182. Behavioral compatibility is checked separately.
183. State mapping is explicit.
184. Parameter mapping is explicit.
185. Initialization mapping is explicit.
186. Event/clock compatibility is checked.
187. Conservation compatibility is checked.
188. Scale compatibility is checked.
189. Uncertainty compatibility is checked.
190. Regression replay is required for affected claims.
191. FMI interface type is declared where used.
192. FMI capability flags are inspected.
193. Model Exchange solver ownership is explicit.
194. Co-Simulation solver ownership is explicit.
195. Scheduled Execution scheduler ownership is explicit.
196. FMI compliance does not prove model correctness.
197. FMI standard does not define the complete master algorithm.
198. Communication-point semantics are explicit.
199. Intermediate updates are used only when declared supported.
200. Event and clock handling are explicit.
201. External binaries are not executed merely due to interface compliance.
202. External model execution requires security and authority review.
203. Component contract validation precedes composition claims.
204. Port compatibility precedes coupling validation.
205. Graph validation precedes execution proposal.
206. Initialization validation precedes dynamic run.
207. Numerical convergence is assessed.
208. Conservation/balance is assessed where applicable.
209. Temporal adequacy is assessed.
210. Spatial adequacy is assessed.
211. Uncertainty propagation is assessed.
212. Composite validation uses independent observations where available.
213. Fault and boundary tests are included.
214. Model replacement regression is included.
215. Intended-use validation is explicit.
216. Component validity does not imply composite validity.
217. Subsystem validity does not imply whole-system validity.
218. Composite manifest binds exact component versions.
219. Composite manifest binds coupling versions.
220. Composite manifest binds solver settings.
221. Composite manifest binds initial conditions.
222. Composite manifest binds boundary conditions.
223. Composite manifest binds data snapshots.
224. Composite manifest binds uncertainty assumptions.
225. Composite manifest binds environment.
226. Composite manifest binds output hashes.
227. Composite run preserves resource usage.
228. Nondeterminism is disclosed.
229. Historical runs remain immutable.
230. Partial composite results remain partial.
231. Resource exhaustion preserves diagnostic artifacts.
232. No duplicate canonical component registry is created.
233. No duplicate model registry is created.
234. No duplicate world model is created.
235. Provenance remains under AL-050.
236. Uncertainty semantics remain under AL-107.
237. Generic composition contracts remain under AL-121.
238. Canonical entity identity remains under AL-113.
239. Model artifact lifecycle remains under AL-272-44.
240. Parameter estimation remains under AL-272-45.
241. Equation discovery remains under AL-272-46.
242. Causal identification remains under AL-272-38.
243. Experiment authorization remains under AL-272-39.
244. No canonical model promotion occurs automatically.
245. No production deployment is implied.
246. No engineering certification is implied.
247. No physical actuation is permitted by this algorithm.
248. No autonomous external experiment is permitted.
249. Human approval binds exact composite revision and scope.
250. Later component changes invalidate affected approvals.
251. No test is claimed unless executed.
252. No benchmark result is claimed unless reproduced.
253. Documentation alone does not establish implementation.
254. A composite result must disclose its component and coupling limitations.
255. Search, simulation and review status remain distinct.

## 25. Acceptance criteria

- Composite graph preserves component, port, coupling, feedback and hierarchy semantics.
- Port matching detects semantic mismatch even when units match.
- Algebraic loops and consistent initialization are handled explicitly.
- Temporal and spatial scale assumptions are declared and validated.
- Conservation and balance contracts are checked where applicable.
- Coupling error is separated from component and model-form error.
- Correlated uncertainty is not silently treated as independent.
- Co-simulation interface capabilities and orchestration behavior are explicit.
- Component replacement creates a new composite version and regression obligations.
- Emergent behavior is distinguished from numerical artifacts and causal mechanisms.
- Composite validation is separate from component validation.
- EXP-171 must be executed and reviewed before implementation is described as validated.

## 26. Open implementation questions

1. Which existing model/typed-IR structures from AL-272-44–46 can represent components and coupling equations without creating a competing model representation?
2. Which SQL tables should store composite manifests, port contracts, coupling links, solver schedules and validation traces?
3. Which unit and coordinate transformation services are already canonical?
4. Which numerical solver capabilities are realistically supportable on target hardware?
5. What is the smallest deterministic co-simulation kernel that can be built and tested locally?
6. Should first implementation use an internal native model contract, FMI import, or both in separate stages?
7. How will algebraic-loop solving be bounded and diagnosed?
8. Which conservative field mapping methods are needed for initial engineering domains?
9. How should component uncertainty and cross-component covariance be represented in SQL?
10. Which test system can validate strong feedback, delays, events and multirate coupling?
11. How will reduced-order models carry provenance and validation scope?
12. How can composite manifests remain compact while retaining exact component/coupling lineage?
13. Which component failures require safe-stop routing to existing authority contracts?
14. How will a composite model be reviewed before it is used for real engineering decisions?
15. Which public benchmarks and reference models have compatible licenses and reproducible data?

Inspect current repository implementation and schemas before selecting storage, dependencies, migrations or runtime architecture. This specification authorizes no schema migration, autonomous model promotion, physical experiment, external actuation, certification or deployment.

## 27. References

- Fish, Wagner & Keten (2021), *Mesoscopic and multiscale modelling in materials*. https://doi.org/10.1038/s41563-020-00913-0
- Wagner (2024), *Comparing the Complexity and Efficiency of Composable Modeling Techniques for Multi-Scale and Multi-Domain Complex System Modeling and Simulation Applications*. https://doi.org/10.3390/systems12030096
- Modelica Association, Functional Mock-up Interface 3.0. https://fmi-standard.org/docs/3.0/
- Modelica Association, Functional Mock-up Interface 3.0.2. https://fmi-standard.org/docs/3.0.2/

These sources motivate multiscale and composable modeling methods and interface patterns. They do not prove that a particular decomposition, solver or coupling method is valid for every system or for IThink.
