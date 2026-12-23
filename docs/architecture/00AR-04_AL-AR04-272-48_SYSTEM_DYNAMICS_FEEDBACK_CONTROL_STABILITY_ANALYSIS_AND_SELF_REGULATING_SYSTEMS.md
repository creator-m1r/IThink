# AL-AR04-272-48 — System Dynamics, Feedback Control, Stability Analysis and Self-Regulating Systems

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-050, AL-071, AL-073, AL-089, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-272-30–47  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT_RUN

## 1. Purpose

Define a governed capability for representing, analyzing and evaluating the time-dependent behavior of dynamical systems with feedback, accumulation, delay, disturbances, constraints and optional control inputs.

AL-272-48 owns system-dynamics analysis contracts, feedback-loop semantics, equilibrium and invariant-set analysis, stability-claim classification, robustness analysis, controller-analysis proposals, self-regulation characterization and stability evidence packages.

It does not replace:
- AL-272-44, which owns scientific model construction and simulation artifact lifecycle;
- AL-272-47, which owns composition of coupled multiscale subsystem models;
- AL-272-38, which owns causal identification and intervention reasoning;
- AL-272-39, which owns scientific experiment design and governed hypothesis testing;
- AL-272-35, which owns metareasoning and resource allocation;
- AL-089, which owns emergency authority and safe-stop;
- AL-071, which owns applicability and authority;
- AL-113, which owns canonical world-model governance.

A stable trajectory observed in a finite simulation is not a proof of stability. A controller that improves one nominal trajectory is not thereby robust, safe, optimal or authorized for deployment.

## 2. Research basis and evidence limits

### 2.1 Quantitative system dynamics
Naugle, Langarudi & Clancy (2024), *What is (quantitative) system dynamics modeling? Defining characteristics and the opportunities they create*, System Dynamics Review. Identifies causal feedback structure, accumulations, delays, equation-based models, continuous time and feedback dynamics as defining characteristics. https://doi.org/10.1002/sdr.1762

### 2.2 Nonlinear stability and Lyapunov methods
Lévine & Rouchon, *Dynamic systems and control*, reviews nonlinear stability, Lyapunov synthesis, perturbation methods and bifurcations. https://www.techniques-ingenieur.fr/en/resources/control-engineering-robotics-th16/control-and-systems-engineering-ti660/dynamic-systems-and-control-s7430
Tsukamoto, Chung & Slotine (2021), *Contraction theory for nonlinear stability analysis and learning-based control: A tutorial overview*, Annual Reviews in Control. https://doi.org/10.1016/j.arcontrol.2021.10.001

### 2.3 Feedback networks and interconnected stability
Jiang & Liu (2018), *Small-gain theory for stability and control of dynamical networks: A Survey*, Annual Reviews in Control. https://doi.org/10.1016/j.arcontrol.2018.09.001

### 2.4 Delays and sampled-data systems
Fridman (2014), *Tutorial on Lyapunov-based methods for time-delay systems*, European Journal of Control. https://doi.org/10.1016/j.ejcon.2014.10.001

### 2.5 Bifurcation and nonlinear behavior
Chen & Moiola (1994), *An overview of bifurcation, chaos and nonlinear dynamics in control systems*, Journal of the Franklin Institute. https://doi.org/10.1016/0016-0032(94)90090-6
Hoffmann et al. (2025), *A Systematic Literature Review on System Dynamics*, IEEE Access. https://doi.org/10.1109/ACCESS.2025.3571620

### 2.6 Evidence limits
- A causal-loop diagram is a qualitative structural hypothesis; it does not by itself establish causal identification or quantitative dynamics.
- Positive/reinforcing and negative/balancing loop labels do not alone determine stability. Loop gain, nonlinearities, saturation, delays, operating point and interactions matter.
- Linearization conclusions are generally local unless additional conditions establish a wider domain.
- Lyapunov-function existence can be sufficient for stability claims, but failure to find a function does not prove instability.
- Eigenvalues of a local linearization do not establish global nonlinear stability.
- A finite simulation horizon cannot establish asymptotic stability or rule out rare/transient behavior.
- Delay systems may have infinitely many characteristic roots; finite-dimensional approximations require explicit error/validity analysis.
- Robust stability depends on the declared uncertainty set and uncertainty structure.
- Bifurcation detection is sensitive to parameter continuation, numerical conditioning, branch selection and event detection.
- Chaos indicators and finite-time Lyapunov exponents require careful horizon, sampling and numerical convergence checks.
- Adaptive control, reinforcement learning or online tuning can destabilize a system; adaptation is not automatically safe or beneficial.
- Stability of isolated components does not imply stability of interconnected systems.
- A control law can be mathematically stable while violating physical constraints, actuator limits, privacy, authority or safety obligations.
- Empirical fit does not prove a mechanism; control performance does not identify causality.

## 3. Scope and non-goals

### In scope
- continuous-time, discrete-time, sampled-data, hybrid and delayed dynamical system contracts;
- state, input, disturbance, output and parameter semantics;
- causal feedback-loop hypotheses and signed loop structure;
- stock/flow, accumulation and rate semantics;
- equilibria, periodic orbits and invariant sets;
- local, asymptotic, exponential, input-to-state, incremental and practical stability claim types;
- Lyapunov and control-Lyapunov candidate contracts;
- linearization and eigenvalue analysis with validity envelopes;
- contraction and small-gain analyses;
- delay, networked control and sampled-data stability;
- robustness, parameter uncertainty and structured perturbations;
- bifurcation, limit-cycle, resonance, oscillation and chaos candidate detection;
- self-regulation and disturbance rejection characterization;
- controller comparison and constrained design proposals;
- anti-windup, saturation, deadband, hysteresis and rate-limit modeling;
- observability/controllability obligations routed to specialist analyses;
- stability margins, sensitivity and degradation analysis;
- verification, counterexamples and evidence packaging.

### Out of scope
- direct control of real hardware or industrial systems;
- controller deployment, firmware modification or actuator commands;
- replacing AL-272-44/47 model construction and composition;
- replacing AL-272-38 causal identification;
- replacing AL-272-39 experiment authorization;
- claiming safety certification or operational readiness;
- autonomous adaptation of canonical algorithms, model parameters or controller settings;
- treating a controller candidate as an approved action.

## 4. Canonical ownership and routing

AL-272-48 owns:
- dynamical-system analysis task contracts;
- feedback-loop and accumulation/delay analysis projections;
- equilibrium/invariant-set candidates;
- stability-claim records and proof obligations;
- robustness and stability-margin reports;
- self-regulation characterization;
- controller-analysis and bounded design proposals;
- stability counterexamples and evidence packages.

Existing owners:
- AL-272-44 — model construction and simulation;
- AL-272-45 — parameter estimation and model refinement;
- AL-272-46 — equation discovery;
- AL-272-47 — multiscale subsystem composition and coupling;
- AL-272-38 — causal identification and intervention analysis;
- AL-272-39 — experiment design and approval;
- AL-272-30/31 — verification, counterexamples and regression memory;
- AL-272-35 — resource/metareasoning;
- AL-272-37 — prediction and prediction-error learning;
- AL-107 — uncertainty semantics;
- AL-050 — provenance;
- AL-071 — applicability and authority;
- AL-089 — emergency authority/safe-stop;
- AL-113 — canonical world model;
- AL-121 — generic composition contracts.

No duplicate model registry, control-system registry, uncertainty store, provenance store or canonical world model is introduced.

## 5. Formal dynamical-system contract

A system description is:

**DS = (X, U, W, Y, F, H, Θ, D, C, M, A, E)**

Where:
- X — state space and state semantics;
- U — control/input space;
- W — disturbances and exogenous inputs;
- Y — measured/observable outputs;
- F — transition/dynamics relation;
- H — observation/output relation;
- Θ — parameters and parameter domains;
- D — delays, clocks and sampling semantics;
- C — constraints, guards and mode transitions;
- M — model identity, version and applicability envelope;
- A — analysis contracts and claims;
- E — evidence/provenance.

Representations may include:
- continuous-time ODE/DAE: ẋ = f(x,u,w,θ,t);
- discrete-time: x[k+1] = f_d(x[k],u[k],w[k],θ,k);
- delay differential systems with explicit history functions;
- hybrid automata with continuous flows, discrete modes, guards and resets;
- event-triggered and sampled-data systems;
- stochastic/state-space systems where probability assumptions are explicit;
- networked systems with communication delays and packet/update semantics.

These representations are not silently interchangeable. Conversion requires a declared semantics-preserving transformation and approximation/error contract.

## 6. State, input, disturbance and output semantics

Every state variable declares:
- stable identity and physical/abstract meaning;
- scalar/vector/tensor or structured type;
- unit, coordinate frame and sign convention;
- domain and admissible set;
- continuous/discrete/hybrid status;
- observability status and measurement relation;
- initial-state set or distribution;
- constraints and reset semantics;
- provenance and uncertainty.

Every input/control variable declares:
- source and authority;
- range, rate and saturation;
- sample/update timing;
- delay and hold semantics;
- actuator/implementation constraints where applicable;
- whether it is hypothetical, observed, commanded or physically applied.

Disturbances remain distinct from controls. Unknown exogenous influence must not be reclassified as a controllable input merely because it appears in the same equation.

## 7. Feedback-loop semantics

A feedback loop is a closed dependency path through variables, processes and relations whose downstream effect returns to influence an upstream state or rate.

Represent:
- loop members and ordered edges;
- variable and relation identities;
- direction of influence;
- polarity under declared operating conditions;
- gain/sensitivity information where known;
- delays and accumulations;
- nonlinearities, thresholds and saturation;
- context and regime;
- evidence class: hypothesized, structurally supported, quantitatively estimated, experimentally tested.

Distinguish:
- reinforcing feedback;
- balancing feedback;
- mixed-sign/multiple-loop systems;
- delayed feedback;
- state-mediated feedback;
- event-triggered feedback;
- adaptive feedback;
- informational/computational feedback.

Polarity may change across operating regimes. A loop's qualitative sign is not a global property when nonlinear derivatives change sign.

A structural cycle in a graph is not automatically a physically causal feedback loop. Causal interpretation routes through AL-272-38 and AL-122 where needed.

## 8. Accumulations, rates and delays

Stock/flow semantics:
- stock/state represents accumulated quantity;
- flow/rate changes stock over time;
- units of rate must reconcile with stock units per time;
- boundary inflows/outflows and internal transfers are distinguished;
- numerical integration and discretization error are recorded.

Delay classes:
- transport/material delay;
- information/measurement delay;
- actuation/response delay;
- computation/network delay;
- distributed delay;
- state-dependent delay;
- event/scheduling delay.

A delay contract declares delay value or range, time-varying behavior, history requirement, interpolation, uncertainty, source and validity domain.

Do not replace a delay with a static gain or arbitrary discrete lag without documenting the approximation and its effect on stability.

## 9. Equilibrium and invariant-set analysis

An equilibrium candidate satisfies the relevant stationary conditions under declared constant inputs/modes, e.g. f(x*,u*,w*,θ)=0 for a continuous-time autonomous regime.

Record:
- candidate state and parameter values;
- mode and boundary conditions;
- input/disturbance assumptions;
- existence and uniqueness status;
- algebraic constraints and DAE consistency;
- numerical solver and residual;
- conditioning and sensitivity;
- physical/semantic admissibility;
- proof or evidence class.

Also identify:
- invariant sets;
- periodic orbits;
- constrained equilibria;
- relative equilibria where symmetry applies;
- attractor candidates;
- boundary equilibria and saturation regimes.

A numerical root is not automatically a physically admissible equilibrium. Multiple roots and failure to find a root must remain visible.

## 10. Stability claim taxonomy

Each claim must identify the exact model revision, equilibrium/trajectory/set, metric, assumptions, domain and time semantics.

Claim classes:
- LYAPUNOV_STABLE;
- ASYMPTOTICALLY_STABLE;
- EXPONENTIALLY_STABLE;
- LOCALLY_ASYMPTOTICALLY_STABLE;
- GLOBALLY_ASYMPTOTICALLY_STABLE;
- INPUT_TO_STATE_STABLE;
- INCREMENTALLY_STABLE;
- CONTRACTING;
- PRACTICALLY_STABLE;
- BOUNDED_INPUT_BOUNDED_OUTPUT_STABLE;
- ORBITALLY_STABLE;
- ROBUSTLY_STABLE;
- MARGINALLY_STABLE;
- UNSTABLE;
- STABILITY_UNKNOWN;
- NOT_APPLICABLE.

The taxonomy is not a total ranking. BIBO stability, state stability and input-to-state stability are different properties and must not be conflated.

For each claim specify:
- continuous/discrete/hybrid/delayed model class;
- autonomous/nonautonomous assumptions;
- equilibrium/trajectory/set;
- local/global/semiglobal domain;
- norm/metric;
- disturbance/input assumptions;
- parameter uncertainty set;
- proof method and obligations;
- numerical evidence, if any;
- counterexamples and unresolved cases.

## 11. Lyapunov and energy methods

A candidate Lyapunov function V(x) must declare:
- domain and regularity;
- lower/upper bounds;
- positive definiteness or relative-set conditions;
- derivative/difference along system dynamics;
- strict or non-strict decrease conditions;
- invariant sublevel sets;
- domain of attraction evidence;
- parameter and mode dependence.

For continuous systems, derivative conditions use V̇; for discrete systems use ΔV; hybrid systems require flow and jump conditions. Delay systems require appropriate history-dependent functionals where the selected theorem requires them.

Separate:
- candidate function discovered;
- symbolic/numerical inequalities checked;
- theorem assumptions checked;
- proof independently verified;
- domain of validity established.

Failure to find a Lyapunov function is NOT proof of instability. A sampled numerical decrease is NOT a formal derivative proof.

## 12. Linearization and local analysis

For a smooth continuous-time system, compute Jacobian A = ∂f/∂x at the declared equilibrium; for discrete-time systems analyze the corresponding transition Jacobian.

Record:
- differentiability assumptions;
- equilibrium residual;
- Jacobian construction and precision;
- eigenvalues and conditioning;
- repeated/defective eigenvalue issues;
- parameter dependence;
- local approximation domain;
- omitted nonlinear terms and remainder bounds where available.

Linearization can support local conclusions under applicable hypotheses. It does not automatically establish global behavior, constrained behavior or behavior across mode switches.

## 13. Robustness and interconnected stability

Analyze:
- parameter variation;
- structured/unstructured uncertainty;
- bounded disturbances;
- component-to-component gain;
- small-gain conditions;
- passivity/energy exchange where justified;
- contraction metrics;
- stability margins and degradation;
- uncertain delays and sampling jitter;
- model mismatch and operating-regime changes.

For interconnected subsystems, use AL-272-47 component/coupling contracts. Stability of every isolated component does not imply stability of the interconnected network. Small-gain or compositional claims require explicit subsystem input/output gains, interconnection structure, compatible norms and theorem assumptions.

## 14. Delayed, sampled-data and hybrid stability

For delayed systems preserve history state and delay bounds. Analyze delay-dependent or delay-independent conditions only under their stated assumptions.

For sampled-data systems record sampling period, zero-order hold or other reconstruction, jitter, computation/communication delay and asynchronous clocks.

For hybrid systems record:
- discrete modes;
- continuous dynamics per mode;
- guards;
- reset maps;
- dwell-time assumptions;
- Zeno behavior analysis;
- mode-dependent Lyapunov conditions;
- switching stability conditions.

A continuous-time stable plant may become unstable under sampling, delay, saturation or switching. The reverse can also occur in particular systems; no direction is assumed without analysis.

## 15. Bifurcations, oscillations and nonlinear regimes

Detect and classify candidates:
- saddle-node/fold;
- transcritical;
- pitchfork;
- Hopf;
- period-doubling;
- boundary-induced and hybrid bifurcations;
- limit cycles;
- quasiperiodicity;
- resonance;
- multistability;
- hysteresis;
- relaxation oscillation;
- chaotic regime candidates.

Methods may include parameter continuation, eigenvalue crossing, normal-form analysis, Poincaré maps, Floquet multipliers, spectral analysis and bounded chaos diagnostics.

Preserve branch identity, continuation direction, parameter interval, solver settings, numerical uncertainty and independent confirmation obligations.

A detected oscillation may be forced, transient, limit-cycle, numerical or noise-induced. Do not classify it as a self-sustained autonomous oscillation without discrimination.

## 16. Self-regulation and disturbance rejection

Characterize self-regulation as a measurable system property, not an anthropomorphic label.

Possible properties:
- return toward an equilibrium or invariant set after bounded disturbance;
- maintain output within a declared tolerance band;
- reject specified disturbance classes;
- preserve constraints under specified perturbations;
- recover after a declared fault;
- maintain bounded operation under parameter drift;
- adapt internal state within explicit authority.

Each property defines disturbance class, initial-state domain, target set, recovery time, overshoot, settling band, control effort, constraint margins and uncertainty.

Distinguish passive self-regulation from feedback control and adaptive parameter update. Self-regulation does not imply consciousness, intention, autonomy or safety.

## 17. Controller analysis and bounded design proposals

Controller families may include:
- state feedback;
- output feedback;
- PID and filtered PID;
- feedforward plus feedback;
- gain scheduling;
- robust control;
- adaptive control;
- model predictive control;
- event-triggered control;
- sliding-mode and nonlinear control;
- learning-based control.

For each candidate record:
- plant/model revision;
- controller equation and version;
- feedback signals and sensor assumptions;
- gains/parameters and provenance;
- actuator constraints and saturation;
- sampling/computation delays;
- stability proof obligations;
- robustness assumptions;
- performance metrics;
- failure modes and fallback behavior;
- comparison baselines;
- authorization boundary.

Controller synthesis is a proposal. It cannot change a real actuator, write firmware, deploy control software or modify canonical parameters. Human approval must bind exact controller/model hashes and scope; real-world deployment requires separate engineering and safety governance.

## 18. Constraints, saturation and anti-windup

Represent:
- state constraints;
- input/actuator saturation;
- rate limits;
- dead zones;
- backlash;
- hysteresis;
- quantization;
- sensor clipping;
- integrator windup;
- actuator lag;
- thermal/current/torque limits.

Analyze stability and performance under these nonlinearities. A controller proof that assumes unconstrained input is not applicable when actuators saturate unless the proof explicitly covers saturation.

## 19. Observability, controllability and identifiability boundaries

Route specialist questions rather than conflating them:
- controllability/reachability: whether inputs can move state across declared sets;
- observability: whether internal state can be reconstructed from outputs;
- detectability: whether unobservable modes are stable under applicable definitions;
- identifiability: whether parameters/mechanisms can be inferred from observations;
- causal identifiability: AL-272-38.

A system can be stable but poorly observable; controllable but unstable; identifiable only under a particular experiment; or neither observable nor identifiable from available sensors.

## 20. Numerical verification and counterexamples

Require:
- solver tolerance and convergence;
- step-size refinement;
- independent solver or method comparison where feasible;
- invariant and constraint monitoring;
- energy/balance residual checks where applicable;
- initial-condition and parameter sweeps;
- finite-horizon limitation disclosure;
- stiffness and conditioning diagnostics;
- event localization validation;
- reproducibility manifests.

Counterexamples bind exact model revision and claim. Distinguish:
- confirmed mathematical counterexample;
- numerical candidate requiring independent confirmation;
- finite-horizon adverse trajectory;
- out-of-domain trajectory;
- invalid initial condition;
- solver artifact;
- measurement discrepancy.

A single adverse trajectory can refute a universal claim if it is valid and satisfies the claim's domain assumptions; a trajectory outside the declared domain cannot do so without revising the scope.

## 21. Evidence and claim lifecycle

A stability record progresses through:
- DRAFT;
- MODEL_BOUND;
- ASSUMPTIONS_REVIEWED;
- ANALYSIS_PENDING;
- NUMERICALLY_SUPPORTED;
- FORMALLY_SUPPORTED;
- INDEPENDENTLY_REVIEWED;
- DOMAIN_VALIDATED;
- RESTRICTED;
- REFUTED;
- INCONCLUSIVE;
- SUPERSEDED.

Statuses are not a simple maturity ladder. A claim can be formally supported under narrow assumptions and still be restricted for the intended application.

All claims bind provenance via AL-050, uncertainty via AL-107, applicability via AL-071 and model identity/version via AL-272-44/47.

## 22. Resource-aware analysis

Analysis planning estimates:
- state dimension;
- parameter dimension;
- nonlinear solver cost;
- continuation cost;
- simulation horizon;
- stiffness;
- uncertainty ensemble size;
- proof search complexity;
- memory and storage.

Use AL-272-35 to allocate resources. Permit staged/anytime results, but preserve incomplete status. Do not replace an uncompleted proof with a heuristic score.

## 23. Procedures

### AL272-48-01 — Dynamical analysis intake
Bind the scientific question, intended use, system boundary, model revision and authority.

### AL272-48-02 — Dynamical model classification
Classify continuous, discrete, sampled-data, hybrid, delayed, stochastic and nonautonomous semantics.

### AL272-48-03 — State/input/disturbance/output contract
Validate typed state and signal semantics.

### AL272-48-04 — Feedback structure extraction
Build a provenance-bound feedback dependency projection.

### AL272-48-05 — Feedback polarity analysis
Evaluate local reinforcing/balancing polarity under declared regimes.

### AL272-48-06 — Feedback gain and sensitivity analysis
Estimate or bound loop sensitivities without assuming global constancy.

### AL272-48-07 — Accumulation and stock-flow validation
Check state/rate semantics and dimensional consistency.

### AL272-48-08 — Delay inventory and classification
Identify transport, information, actuation, computation and distributed delays.

### AL272-48-09 — Delay semantics validation
Validate history, sampling, interpolation, uncertainty and applicability.

### AL272-48-10 — Equilibrium candidate discovery
Generate equilibrium candidates under explicit operating conditions.

### AL272-48-11 — Equilibrium existence and admissibility review
Check residual, constraints, uniqueness status and physical meaning.

### AL272-48-12 — Invariant-set analysis
Identify candidate invariant regions and constraint-preserving sets.

### AL272-48-13 — Periodic-orbit candidate analysis
Identify candidate periodic solutions and bind their parameter regime.

### AL272-48-14 — Stability claim formalization
Create typed claim with model, target, metric, assumptions and domain.

### AL272-48-15 — Lyapunov candidate evaluation
Check positivity and decrease obligations over declared domain.

### AL272-48-16 — Lyapunov proof-obligation generation
Produce theorem-specific assumptions and proof obligations.

### AL272-48-17 — Linearization and Jacobian analysis
Compute local linear model and disclose approximation limits.

### AL272-48-18 — Eigenvalue and local-mode classification
Classify local modes with conditioning and parameter sensitivity.

### AL272-48-19 — Contraction analysis
Evaluate contraction metric candidates under declared conditions.

### AL272-48-20 — Small-gain interconnection analysis
Evaluate compatible subsystem gains and network stability conditions.

### AL272-48-21 — Robust stability analysis
Evaluate stability across explicit structured/unstructured uncertainty sets.

### AL272-48-22 — Stability-margin estimation
Estimate margins and disclose method-specific limits.

### AL272-48-23 — Delay-dependent stability analysis
Evaluate declared delay ranges and theorem assumptions.

### AL272-48-24 — Sampled-data stability analysis
Analyze sampling, hold, jitter and computation delay.

### AL272-48-25 — Hybrid and switching stability analysis
Analyze modes, guards, resets, dwell time and Zeno risk.

### AL272-48-26 — Bifurcation candidate detection
Identify parameter-dependent qualitative regime changes.

### AL272-48-27 — Limit-cycle and oscillation classification
Distinguish forced, transient, self-sustained and numerical oscillations.

### AL272-48-28 — Resonance and frequency-response analysis
Analyze frequency-dependent amplification under declared linearization/domain.

### AL272-48-29 — Chaos-candidate diagnostics
Apply bounded, converged and cross-checked nonlinear diagnostics.

### AL272-48-30 — Self-regulation characterization
Measure return, rejection, recovery, boundedness and constraint preservation.

### AL272-48-31 — Disturbance rejection analysis
Evaluate specified disturbance classes and performance envelopes.

### AL272-48-32 — Controller candidate formalization
Create immutable controller proposals bound to plant and sensor revisions.

### AL272-48-33 — Controller stability and robustness audit
Check proof obligations, margins, constraints and uncertainty.

### AL272-48-34 — Saturation and anti-windup analysis
Evaluate actuator limits, dead zones, rate limits and integrator windup.

### AL272-48-35 — Observability/controllability routing
Identify specialist analysis obligations without conflating properties.

### AL272-48-36 — Numerical stability-evidence validation
Check solver convergence, refinement, conditioning and independent methods.

### AL272-48-37 — Stability counterexample generation
Generate bounded candidate trajectories and formal counterexamples.

### AL272-48-38 — Claim scope and applicability validation
Ensure every stability claim is limited to justified conditions.

### AL272-48-39 — Stability evidence and provenance packaging
Bind proof, data, solver, model, environment and reviewer lineage.

### AL272-48-40 — Human review and authorization boundary
Present claim and controller proposal for scoped human decision; never execute.

### AL272-48-41 — Regression and model-change impact analysis
Identify claims invalidated by model, parameter, sensor, controller or coupling changes.

### AL272-48-42 — Resource-aware analysis scheduling
Estimate cost and route bounded analysis to AL-272-35.

### AL272-48-43 — Stability claim lifecycle audit
Preserve draft, supported, restricted, refuted and superseded histories.

### AL272-48-44 — Canonical ownership and routing audit
Ensure no duplicate model, provenance, uncertainty or authority stores.

### AL272-48-45 — Stability analysis synthesis
Produce a versioned, assumption-explicit system stability report and bounded next-step proposals.

## 24. Invariants

1. Every analysis binds immutable model identity and revision.
2. Every analysis declares intended use.
3. Every analysis declares system boundary.
4. Every analysis declares operating regime.
5. Every analysis declares time semantics.
6. Every state has stable identity.
7. Every state has declared meaning.
8. Every state has unit or explicit unknown unit.
9. Every state has domain.
10. Every state has initial-condition semantics.
11. Every state has uncertainty/provenance.
12. Every input is distinguished from disturbance.
13. Every control input has authority semantics.
14. Every output binds its measurement relation.
15. Hidden state is not assumed observable.
16. Continuous and discrete state semantics are not conflated.
17. Hybrid mode identity is explicit.
18. Delay semantics are explicit.
19. Sampling semantics are explicit.
20. Model class is explicit.
21. Causal loop hypothesis is not automatically identified causal fact.
22. Every feedback loop preserves ordered membership.
23. Every loop edge preserves relation identity.
24. Every polarity claim declares operating regime.
25. Polarity changes across regimes are permitted.
26. Reinforcing loop label does not alone prove instability.
27. Balancing loop label does not alone prove stability.
28. Loop gain assumptions are explicit.
29. Nonlinearities are retained.
30. Saturation is retained.
31. Hysteresis is retained.
32. Deadband is retained.
33. Accumulated stock is distinct from flow.
34. Flow units reconcile with stock/time.
35. Boundary flow is distinguished from internal transfer.
36. Delay class is explicit.
37. Delay magnitude/range is explicit or unknown.
38. Delay history semantics are explicit.
39. Delay uncertainty is preserved.
40. Delay is not silently replaced by static gain.
41. Equilibrium binds exact inputs and disturbances.
42. Equilibrium residual is recorded.
43. Equilibrium constraints are checked.
44. Multiple equilibria are preserved.
45. Failure to find equilibrium is not proof of nonexistence.
46. Numerical root is not automatically physically admissible.
47. Invariant set binds exact model and assumptions.
48. Periodic orbit is distinct from equilibrium.
49. Attractor claim requires supporting evidence.
50. Stability claim binds exact target equilibrium/trajectory/set.
51. Stability claim declares metric or norm.
52. Stability claim declares domain.
53. Stability claim declares local/global scope.
54. Stability claim declares input/disturbance assumptions.
55. Stability claim declares parameter assumptions.
56. Stability claim declares proof/evidence method.
57. Lyapunov stability is distinct from asymptotic stability.
58. Asymptotic stability is distinct from exponential stability.
59. Local stability is distinct from global stability.
60. State stability is distinct from BIBO stability.
61. Input-to-state stability is distinct from incremental stability.
62. Practical stability is distinct from asymptotic stability.
63. Orbital stability is distinct from equilibrium stability.
64. Robust stability binds uncertainty set.
65. Unknown stability remains unknown.
66. A finite simulation is not proof of asymptotic stability.
67. Absence of observed divergence is not proof of stability.
68. A finite horizon cannot rule out delayed instability.
69. Lyapunov candidate is distinct from verified proof.
70. Positivity conditions are checked.
71. Derivative/difference conditions are checked.
72. Hybrid jump conditions are checked.
73. Delay functional assumptions are checked where required.
74. Candidate failure is not proof of instability.
75. Numerical decrease is not formal derivative proof.
76. Proof domain is explicit.
77. Domain of attraction is not assumed global.
78. Linearization is scoped locally unless stronger theorem applies.
79. Differentiability assumptions are explicit.
80. Jacobian construction is versioned.
81. Eigenvalue conditioning is recorded.
82. Repeated/defective eigenvalues are considered.
83. Nonlinear remainder is disclosed where relevant.
84. Eigenvalues alone do not prove global stability.
85. Parameter dependence of eigenvalues is retained.
86. Contraction metric is positive definite over declared domain.
87. Contraction claim binds metric and domain.
88. Small-gain analysis binds subsystem gains.
89. Small-gain norms are compatible.
90. Interconnection structure is explicit.
91. Isolated component stability does not imply network stability.
92. Robustness binds uncertainty structure.
93. Parameter intervals are explicit.
94. Structured uncertainty is distinguished from unstructured.
95. Disturbance bounds are explicit.
96. Stability margins identify method and assumptions.
97. Margin estimate is not universal safety margin.
98. Delay-dependent theorem assumptions are checked.
99. Delay-independent claims are not inferred without proof.
100. Delay system history is preserved.
101. Delay approximation error is disclosed.
102. Sample period is explicit.
103. Hold/reconstruction semantics are explicit.
104. Sampling jitter is represented.
105. Computation delay is represented.
106. Network delay is represented.
107. Asynchronous clocks are represented.
108. Continuous-time stability is not transferred automatically to sampled-data model.
109. Hybrid modes are explicit.
110. Guards are explicit.
111. Reset maps are explicit.
112. Dwell-time assumptions are explicit.
113. Zeno behavior is considered.
114. Mode-dependent stability obligations are checked.
115. Switching stability is not inferred from each mode alone.
116. Bifurcation claim binds parameter continuation.
117. Continuation branch identity is preserved.
118. Parameter step and solver settings are recorded.
119. Eigenvalue crossing is not sole proof for every bifurcation type.
120. Limit cycle is distinguished from transient oscillation.
121. Forced oscillation is distinguished from autonomous oscillation.
122. Numerical oscillation is considered.
123. Poincare section definition is explicit.
124. Floquet multipliers bind periodic orbit.
125. Resonance claim binds frequency range and model regime.
126. Chaos candidate uses bounded diagnostics.
127. Finite-time Lyapunov estimate is not automatically asymptotic exponent.
128. Chaos claim requires convergence/sensitivity checks.
129. Numerical precision and sampling are disclosed.
130. Multistability preserves separate attractor candidates.
131. Hysteresis is tested by direction-dependent parameter sweeps.
132. Self-regulation is operationally defined.
133. Self-regulation is not anthropomorphic intention.
134. Disturbance class is explicit.
135. Initial-state domain is explicit.
136. Target set/tolerance band is explicit.
137. Recovery time is defined.
138. Overshoot is measured.
139. Settling time is measured.
140. Control effort is measured where relevant.
141. Constraint margins are measured.
142. Disturbance rejection is not assumed for all disturbances.
143. Passive regulation is distinguished from active control.
144. Adaptive update is distinguished from fixed feedback.
145. Adaptation is not assumed stabilizing.
146. Controller proposal binds plant revision.
147. Controller proposal binds sensor assumptions.
148. Controller proposal binds actuator assumptions.
149. Controller equation is explicit.
150. Controller parameter provenance is preserved.
151. Controller sampling semantics are explicit.
152. Controller delay is explicit.
153. Controller saturation is modeled.
154. Controller stability proof obligations are explicit.
155. Controller robustness assumptions are explicit.
156. Controller performance baselines are explicit.
157. Controller failure modes are explicit.
158. Controller proposal does not authorize deployment.
159. No actuator command is emitted by this algorithm.
160. No firmware is modified by this algorithm.
161. No controller is deployed automatically.
162. Human approval binds exact controller hash.
163. Human approval binds exact plant hash.
164. Approval scope is explicit.
165. Model change invalidates affected controller claims.
166. Input saturation is modeled.
167. Rate limits are modeled.
168. Dead zones are modeled.
169. Backlash is modeled where relevant.
170. Sensor clipping is modeled.
171. Integrator windup is considered.
172. Anti-windup behavior is validated.
173. Unconstrained-input proof is not applied to saturated actuator without justification.
174. State constraints are explicit.
175. Constraint violation is not hidden by output clipping.
176. Observability is distinct from stability.
177. Controllability is distinct from stability.
178. Reachability is distinct from identifiability.
179. Detectability is distinguished from observability.
180. Causal identifiability routes to AL-272-38.
181. Numerical solver is identified.
182. Solver tolerances are recorded.
183. Step refinement is performed for numerical claims.
184. Independent solver comparison is used where feasible.
185. Stiffness is considered.
186. Conditioning is reported.
187. Event localization is validated.
188. Invariant violations are monitored.
189. Conservation residual is not proof of stability.
190. Finite simulation claims disclose horizon.
191. Counterexample binds exact model revision.
192. Counterexample binds exact claim.
193. Counterexample binds domain assumptions.
194. Out-of-domain trajectory is not silently treated as refutation.
195. Numerical candidate is distinguished from confirmed mathematical counterexample.
196. Solver artifact is considered.
197. Invalid initial state is distinguished.
198. Measurement discrepancy is distinguished.
199. Failed analysis remains visible.
200. Claim status is explicit.
201. FORMALLY_SUPPORTED requires proof obligations checked.
202. NUMERICALLY_SUPPORTED is not FORMALLY_SUPPORTED.
203. INDEPENDENTLY_REVIEWED identifies reviewer and scope.
204. DOMAIN_VALIDATED binds intended use and domain evidence.
205. Restricted claim remains restricted.
206. Refuted claim preserves counterexample.
207. Superseded claim preserves history.
208. Provenance remains under AL-050.
209. Uncertainty semantics remain under AL-107.
210. Applicability remains under AL-071.
211. Model construction remains under AL-272-44.
212. Coupled multiscale composition remains under AL-272-47.
213. Causal identification remains under AL-272-38.
214. Experiment authorization remains under AL-272-39.
215. Emergency authority remains under AL-089.
216. Resource allocation remains under AL-272-35.
217. Canonical world model remains under AL-113.
218. No duplicate control registry is created.
219. No duplicate model registry is created.
220. No duplicate evidence store is created.
221. No automatic canonical model promotion occurs.
222. No autonomous parameter mutation occurs.
223. No autonomous controller activation occurs.
224. No real-world actuation occurs.
225. No physical experiment occurs automatically.
226. No engineering safety certification is implied.
227. No production deployment is implied.
228. No test is claimed unless executed.
229. No proof is claimed unless proof obligations are checked.
230. No benchmark result is claimed unless reproduced.
231. Resource exhaustion preserves partial diagnostics.
232. Incomplete proof remains incomplete.
233. Analysis budget is explicit.
234. Solver budget is explicit.
235. Memory/storage budget is explicit.
236. Anytime output preserves incomplete status.
237. Model assumptions are visible to reviewer.
238. Alternative models remain available.
239. Stability under one model does not establish truth of that model.
240. Controller performance does not establish causal mechanism.
241. Numerical stability is distinguished from physical stability.
242. Internal algorithm stability is not conflated with physical-system stability.
243. Self-regulation does not imply consciousness.
244. Self-regulation does not imply autonomy.
245. Self-regulation does not imply safety.
246. All reports preserve uncertainty and limitations.
247. Every claim has explicit version lineage.
248. Model/controller change triggers impact analysis.
249. Approval never transfers automatically to changed versions.
250. CI is not invoked without explicit user request.

## 25. Acceptance criteria

- Dynamical model types preserve continuous, discrete, delayed, sampled and hybrid semantics.
- Feedback-loop polarity and gain are scoped to operating conditions.
- Equilibrium and invariant-set candidates preserve existence/uniqueness uncertainty.
- Stability claims distinguish local/global, asymptotic/exponential, state/BIBO, robust and input-to-state properties.
- Lyapunov and linearization evidence cannot silently become stronger claims.
- Delays, sampling, switching, saturation and network coupling are included in stability obligations.
- Robustness and interconnected-system claims preserve uncertainty structure.
- Oscillation, bifurcation and chaos candidates are discriminated from forced/transient/numerical effects.
- Self-regulation is measurable and does not imply autonomous control authority.
- Controller proposals remain non-executable and require separate human authorization.
- Counterexamples and proofs bind exact model and claim revisions.
- EXP-172 validation is completed and reviewed before implementation can be described as validated.

## 26. Open implementation questions

1. Which existing AL-272-44 model IR represents ODE, DAE, discrete, delayed and hybrid systems without a competing model language?
2. Which numerical libraries are already approved or vendored in the repository?
3. Can deterministic small-dimensional stability analysis run on constrained target hardware?
4. Which symbolic algebra and interval arithmetic capabilities are available?
5. How will proof obligations be represented in existing typed IR?
6. Which solver supports event localization and stiff dynamics?
7. How will delay history be stored without unbounded memory growth?
8. Which SQL entities should store stability claims and their model-bound evidence?
9. How should parameter uncertainty and structured uncertainty reuse AL-107?
10. Which benchmark systems have reproducible data and compatible licenses?
11. How will numerical candidate counterexamples be independently confirmed?
12. How should controller proposals be rendered for human review without implying deployment?
13. Which safe-stop obligations should route to AL-089?
14. How will model revision invalidate dependent claims and approvals?
15. Which minimal vertical slice should be implemented first: linear equilibrium stability, nonlinear Lyapunov obligations, delayed systems or hybrid switching?

Inspect existing repository structures before choosing implementation dependencies, schemas, migrations or runtime interfaces. This specification authorizes no runtime control, external actuation, autonomous parameter update, physical experiment, certification or deployment.

## 27. References

- Naugle, Langarudi & Clancy (2024), *What is (quantitative) system dynamics modeling?* https://doi.org/10.1002/sdr.1762
- Lévine & Rouchon, *Dynamic systems and control*. https://www.techniques-ingenieur.fr/en/resources/control-engineering-robotics-th16/control-and-systems-engineering-ti660/dynamic-systems-and-control-s7430
- Tsukamoto, Chung & Slotine (2021), *Contraction theory for nonlinear stability analysis and learning-based control*. https://doi.org/10.1016/j.arcontrol.2021.10.001
- Jiang & Liu (2018), *Small-gain theory for stability and control of dynamical networks*. https://doi.org/10.1016/j.arcontrol.2018.09.001
- Fridman (2014), *Tutorial on Lyapunov-based methods for time-delay systems*. https://doi.org/10.1016/j.ejcon.2014.10.001
- Chen & Moiola (1994), *An overview of bifurcation, chaos and nonlinear dynamics in control systems*. https://doi.org/10.1016/0016-0032(94)90090-6
- Hoffmann et al. (2025), *A Systematic Literature Review on System Dynamics*. https://doi.org/10.1109/ACCESS.2025.3571620

These sources establish research methods and limitations, not universal stability of any IThink model or controller.
