# AL-AR04-591 — Unified Cognitive Engineering Validation, Virtual Prototyping, Verification and Physical Realization Planning

**Status:** L1 documentary specification.  
**Dependency:** stacked on AL-AR04-590; integrates AL-589 research evidence, AL-588 governed knowledge lifecycle, AL-587 metacognitive monitoring, AL-586 execution governance, AL-585 decision analysis, AL-584 reasoning, AL-583 working memory, AL-582 attention, AL-581 perception, AL-580 world model and AL-575 authorization boundary.  
**Invariant range:** INV-591-001…293.  
**Procedure range:** AL591.01…AL591.40.  
**Validation scenarios:** EXP-591-001…EXP-591-120, all initially NOT_STARTED.  
**Research dossier:** Research 179, 28 references.

## 1. Purpose and scope

AL-591 specifies how the unified mind evaluates whether an engineering design, calculation, computational model, virtual prototype or physical article is sufficiently supported for a declared purpose. It covers requirements verification, intended-use validation, code verification, numerical solution verification, model validation, measurement science, uncertainty evaluation, test design, virtual prototyping, hardware-in-the-loop planning, physical test planning, failure analysis, configuration control and evidence-based acceptance.

AL-591 does not implement a CAD kernel, solver, simulator, test controller, laboratory information system, metrology system or manufacturing execution system. It defines cognitive procedures, evidence contracts, state distinctions, traceability and governance boundaries for future implementations.

The capability is part of one unified mind. It is not a separate verification agent, independent engineering authority, external laboratory, safety officer or autonomous executor. Its outputs return to shared Working State, Long-Term Memory, the world model, decision process and owner-governed learning system.

## 2. Foundational distinctions

### 2.1 Product verification

Verification evaluates whether a specific configured artifact satisfies its approved requirements. It asks whether the product was built right against its requirement baseline. Acceptable evidence may include inspection, analysis, demonstration, test or a justified combination. The claim is scoped to the exact artifact, requirements, method, conditions and acceptance rule.

### 2.2 Product validation

Validation evaluates whether the product is suitable for the intended purpose and stakeholder context in the intended or representative environment. It asks whether the right product was built. A product can pass its specified requirements and still fail to satisfy its intended use.

### 2.3 Model code verification

Code verification asks whether the computer implementation correctly represents the declared mathematical model. It concerns implementation correctness, not whether the mathematical model represents reality.

### 2.4 Numerical solution verification

Solution verification estimates numerical error in solving the mathematical model for a specified quantity of interest. It includes discretization, iterative convergence, solver tolerances, round-off and numerical stability as relevant.

### 2.5 Model validation

Model validation assesses the degree to which a model represents observed physical behavior for its declared context of use. Agreement is domain-bounded and depends on data quality, representativeness, uncertainty and the decision being supported.

### 2.6 Measurement validation and metrology

A measurement result is not a raw number detached from its measurand, method, instrument, calibration, operator, environment and uncertainty. Calibration traceability, instrument suitability and uncertainty evaluation are related but distinct requirements.

### 2.7 Engineering acceptance

Acceptance is a governed decision based on predeclared criteria and evidence sufficiency. It is not identical to a successful solver run, a passed unit test, a positive simulation, a complete checklist or a high confidence score.

These distinctions are mandatory because systems-engineering guidance explicitly differentiates requirement conformity from intended-purpose validation, while model-and-simulation guidance separately treats code verification, solution verification, validation and credibility assessment [1–5]. Measurement uncertainty must be reported with the measurement result so that its reliability can be interpreted [6–7].

## 3. Normative principles

1. **Purpose and claim first.** No calculation, simulation or test is accepted without a declared claim and decision context.
2. **Exact configuration.** Evidence is tied to immutable design, software, model, data, instrument and environment revisions.
3. **Epistemic separation.** Requirements, assumptions, calculations, predictions, measurements, observations, judgments and decisions retain distinct types.
4. **Verification is not validation.** Requirement compliance cannot be substituted for intended-use suitability.
5. **Code verification is not model validation.** Correct implementation of equations does not prove that the equations represent the real system.
6. **Solver completion is not solution verification.** Convergence messages and small residuals do not alone establish numerical accuracy.
7. **Simulation is not observation.** A simulation output remains a model prediction even when the visualization is realistic.
8. **Calibration is not validation.** Data used to fit parameters cannot silently serve as independent evidence of predictive performance.
9. **Measurement includes uncertainty.** Every material measurement claim identifies measurand, procedure, instrument, traceability and uncertainty.
10. **Raw evidence is retained.** Failed runs, anomalies, outliers, deviations, aborts and contradictory outcomes are not deleted.
11. **Context bounds credibility.** A model is assessed for a specified use, operating domain and consequence of error; no context-free credibility label is valid.
12. **No false precision.** Numerical values, uncertainty intervals and significant digits must be supported by inputs and method.
13. **Independent challenge.** High-consequence claims require review and evidence not merely generated by the same reasoning path that produced the claim.
14. **Uncertainty informs decisions.** Acceptance thresholds, guard bands, false acceptance risk and consequences are explicit.
15. **No unauthorized execution.** AL-591 can formulate plans and recommendations but cannot conduct tests, operate machinery, procure parts, fabricate prototypes or deploy systems.
16. **AL-575 remains exclusive.** AL-575 authorizes external and physical actions; AL-586 governs their execution.
17. **Owner-governed knowledge.** Reusable procedures and failure lessons are submitted to AL-588 as candidates, never self-promoted.
18. **No simplification.** Full evidence, conditions, exceptions, negative results, provenance and traceability remain available; summaries are derived navigation layers only.

## 4. Typed evidence and engineering objects

### 4.1 VerificationClaim
Fields: claim_id; exact statement; claim_class; requirement_id; stakeholder_need_id; applicable configuration; context_of_use; quantity_of_interest; evidence_method; acceptance_rule; uncertainty requirement; reviewer; status; rationale; change history.

### 4.2 ConfigurationBaseline
Fields: baseline_id; parent baseline; CAD revisions; drawing revisions; BOM; material and process batches; software source/build/dependencies; model and solver revisions; parameters; input datasets; instrument identities and calibration; environment; assembly/test article identity; creation event; immutable manifest.

### 4.3 ModelDefinition
Fields: model_id; purpose; context_of_use; mathematical formulation; assumptions; governing equations; geometry; boundary/initial conditions; parameter set; source pedigree; numerical method; solver settings; fidelity; omitted phenomena; quantities of interest; validity domain; history.

### 4.4 VerificationRecord
Fields: verification_id; claim; requirement; method; procedure revision; configuration; preconditions; expected result; observed result; raw evidence; uncertainty; deviations; acceptance decision; reviewer; audit events.

### 4.5 ValidationRecord
Fields: validation_id; intended-use statement; stakeholder expectation; model/product revision; environment; validation dataset; independence assessment; metrics; residuals; uncertainty; domain coverage; discrepancy analysis; result; limitations; reviewer.

### 4.6 MeasurementRecord
Fields: measurand; value; unit; method; instrument; calibration; traceability; operator; fixture; environment; timestamp; raw record; corrections; uncertainty budget; coverage statement; validity flags.

### 4.7 UncertaintyBudget
Fields: output quantity; component identity; Type A/Type B classification where appropriate; distribution; estimate; standard uncertainty; sensitivity coefficient; correlation; degrees of freedom; propagation method; combined uncertainty; expanded uncertainty; coverage assumptions; limitations.

### 4.8 TestCampaign
Fields: objective; claim set; specimens; sampling design; test conditions; procedure; instrumentation; calibration; safety review; authorization reference; start/stop/abort criteria; raw data; anomalies; deviations; results; closure.

### 4.9 VirtualPrototype
Fields: system boundary; component models; exact versions; fidelity; interface contracts; geometry; solver coupling; time synchronization; state initialization; failure/degraded modes; omitted effects; validation status; uncertainty; configuration lineage.

### 4.10 Nonconformance and Anomaly
Fields: event_id; affected configuration; time; observed condition; raw evidence; severity; validity status; containment; hypotheses; confirmed cause; corrective action; verification of correction; disposition; owner; residual risk.

### 4.11 EngineeringAcceptance
Fields: decision_id; claim set; baseline; acceptance criteria; evidence manifest; uncertainty and guard-band rule; exceptions; open findings; false-acceptance consequence; false-rejection consequence; reviewer; accountable owner; disposition; reconsideration trigger.

### 4.12 EvidencePackage
A reproducible, versioned manifest connecting requirements, design revisions, model revisions, input pedigree, code and solution verification, calibration and measurement records, raw data, uncertainty, validation results, deviations, review, decision and open issues.

## 5. Unified cognitive workflow

1. Receive an AL-590 design package or a request to assess an existing artifact.
2. Determine intended use, stakeholders, operating domain and consequence of an incorrect conclusion.
3. Decompose narrative assertions into atomic verification and validation claims.
4. Identify the governing requirement and design baselines.
5. Establish exact configuration manifests for product, model, data, software, instruments and environment.
6. Classify each claim: product verification, product validation, code verification, solution verification, model validation, measurement claim or governance decision.
7. Select evidence methods and define acceptance logic before observing outcomes wherever feasible.
8. Review input pedigree, units, coordinate frames, parameter ranges and assumptions.
9. For computational models, plan code verification and solution verification separately.
10. For numerical analysis, examine convergence, discretization, solver tolerances, residuals, conservation and stability.
11. For measurement, verify measurand, instrument suitability, calibration, procedure, operator, fixture and environment.
12. Construct uncertainty budgets and define the decision rule for comparing evidence with thresholds.
13. Design test sampling, fixtures, instrumentation, environmental controls and data integrity.
14. Separate parameter fitting from independent validation and assess validation data coverage.
15. Assemble virtual prototypes and verify interface contracts and co-simulation behavior.
16. Plan physical prototypes and tests with hazard analysis, stop criteria and authorization prerequisites.
17. Execute no external action unless AL-575 authorizes it and AL-586 governs it.
18. Compare results with acceptance criteria while retaining raw data, anomalies and deviations.
19. Analyze model discrepancy, residual structure, uncertainty and alternative causes.
20. Assess robustness across operating and tolerance ranges.
21. Conduct independent challenge proportional to risk and consequence.
22. Disposition each claim as supported, not supported, partially supported, inconclusive, invalid, blocked or not assessed.
23. Make acceptance recommendations only within the exact evidence scope.
24. Package evidence, uncertainty, limits, open issues and change dependencies.
25. Send design corrections to AL-590 and candidate methods/lessons to AL-588.
26. Preserve all prior baselines and results as immutable historical evidence.

## 6. Model and simulation credibility

A model credibility argument must answer all of the following:

- What decision will the model inform?
- Which quantities of interest matter to that decision?
- Which physical and computational phenomena are included?
- Which phenomena are omitted, and could they alter the decision?
- Are inputs and parameters traceable to measurements, literature, calibration or estimation?
- Has the implementation been verified against the intended equations?
- Has numerical solution error been assessed for the relevant outputs?
- Has the model been validated against appropriate observations?
- Are validation data independent from parameter fitting?
- Does the evidence cover the intended operating domain?
- What uncertainty and sensitivity affect the decision?
- What model history, peer review and process controls exist?
- What is the consequence of an incorrect prediction?

Credibility is not a single universal score. A model may be credible for a narrow interpolation task and unsuitable for extrapolation, safety qualification or a different geometry. NASA-STD-7009B establishes practices for model and simulation development, acceptance and use, with acceptance criteria set by the project and delegated technical authority [2]. The National Academies' discussion of digital twins likewise emphasizes verification, validation and uncertainty quantification as essential to responsible use [8].

## 7. Numerical verification and physical plausibility

### 7.1 Code verification
Use analytical solutions, manufactured solutions, code review, unit tests, conservation identities, independent formulations and limiting cases as appropriate. Document which algorithmic elements each test exercises. A test suite that omits a critical operator does not verify that operator.

### 7.2 Solution verification
For each quantity of interest, define numerical error contributors. Use systematic mesh/element/time-step refinement, solver tolerance studies, iterative convergence checks, stability and precision analysis. Report convergence behavior even when it is irregular or absent.

### 7.3 Physical consistency
Check dimensional homogeneity, coordinate conventions, initial and boundary conditions, conservation laws, sign conventions, constitutive ranges and physically meaningful limiting behavior. These checks are necessary but do not by themselves validate the model.

### 7.4 Independent comparison
Where feasible, compare against analytical benchmarks, independently implemented methods, reference datasets or measured results. Record shared assumptions and common-mode risks; two tools agreeing because they share the same flawed model is not independent confirmation.

## 8. Measurement science and uncertainty

The system must distinguish:
- measurement error from measurement uncertainty;
- instrument resolution from accuracy;
- calibration traceability from suitability for the task;
- repeatability from reproducibility;
- physical sample variability from uncertainty in a reported measurand;
- uncertainty in inputs from uncertainty in model form and numerical solution.

The uncertainty workflow identifies influence quantities, evaluates relevant Type A and Type B components, selects distributions and sensitivity coefficients, accounts for correlations, propagates uncertainty and reports the result with a coverage statement appropriate to the method. The system must not invent distributions, assume independence without rationale or report an expanded uncertainty without stating its coverage assumptions.

JCGM 100 (GUM) provides general principles for evaluating and expressing measurement uncertainty; BIPM's publication page lists a 2026 amendment to JCGM 100:2008, so the exact applicable edition and amendment must be checked before normative application [6–7]. Uncertainty is not a universal substitute for measurement quality or a guarantee that all unknown systematic effects have been captured.

## 9. Virtual prototype, digital twin and hardware-in-the-loop boundaries

A virtual prototype is a configured collection of models used to evaluate a design. A digital twin additionally requires a defined relationship to an identifiable real asset and a maintained data connection or synchronization process. An offline model of a proposed machine is not automatically a digital twin.

Each virtual prototype must document:
- component model identity, revision and fidelity;
- geometry, coordinate frames and physical units;
- interfaces, signal semantics and ownership;
- time synchronization and solver coupling;
- initialization and transient behavior;
- control, sensing and actuator abstractions;
- uncertainty and validation domain;
- failure modes and omitted phenomena;
- mapping to any physical article.

Hardware-in-the-loop is a real-time integration method and has additional timing, electrical, I/O, fault-containment and safety requirements. A virtual commissioning result does not establish physical machine safety or authorize operation.

## 10. Physical realization planning and action governance

AL-591 may specify a staged path from digital model to physical realization:
- analytical assessment;
- digital mock-up;
- software or model-in-the-loop;
- bench-level prototype;
- subsystem prototype;
- integrated prototype;
- controlled acceptance and operational validation.

Each stage has entry criteria, intended risk reduction, configuration requirements, test evidence, stop conditions and exit criteria. Physical realization planning identifies hazards and competent reviewers. It does not purchase, manufacture, assemble, energize, actuate, test or deploy anything.

AL-575 remains the only authorization boundary for external and physical actions. AL-586 controls execution. An approval of a document, model, test plan or engineering recommendation cannot be interpreted as permission to act.

## 11. Acceptance logic and decision states

Each claim must end in one explicit state:
- **SUPPORTED:** evidence meets predeclared acceptance logic within stated scope.
- **NOT_SUPPORTED:** evidence contradicts the claim or fails the acceptance rule.
- **PARTIALLY_SUPPORTED:** only a stated subset of conditions or requirements is supported.
- **INCONCLUSIVE:** evidence cannot resolve the claim.
- **INVALID_EVIDENCE:** procedure, configuration, instrumentation or data integrity defects prevent interpretation.
- **BLOCKED:** required authorization, safety control, evidence, data or competent review is missing.
- **NOT_ASSESSED:** no assessment has been performed.

A product-level recommendation may be ACCEPT, REJECT, CONDITIONAL, REDESIGN, RETEST or ABSTAIN, but only with accountable owner and exact evidence scope. Conditional acceptance must state limitations, compensating controls, expiry or review trigger and responsible authority. No aggregate score may conceal an unmet hard safety or legal requirement.

## 12. Forty normative procedures

### AL591.01 — Verification objective and context-of-use formalization

**Purpose:** Bind each proposed verification or validation activity to a specific design baseline, intended use, stakeholder expectation, operating environment, decision consequence and required confidence. Record what the activity can and cannot establish.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.02 — Configuration and evidence baseline establishment

**Purpose:** Freeze the exact requirement set, drawings, BOM, CAD/model revisions, software build, solver settings, material data, calibration state and environmental configuration. Any mismatch creates a new configuration or a declared deviation.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.03 — Verification-validation classification

**Purpose:** Classify each claim as requirement conformity (verification), intended-purpose suitability (validation), model implementation correctness (code verification), numerical solution accuracy (solution verification), or empirical model agreement (model validation). Multiple classifications may coexist but must not be conflated.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.04 — Claim-evidence decomposition

**Purpose:** Decompose each engineering assertion into atomic claims, required observables, evidence method, acceptance threshold, uncertainty, applicable configuration and responsible reviewer. Reject untestable claims or mark them as unresolved.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.05 — Verification method selection

**Purpose:** Select inspection, analysis, demonstration, test or justified combinations based on requirement semantics, lifecycle phase, risk, observability, resource limits and decision consequence. Document why excluded methods are inadequate.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.06 — Model context-of-use and credibility planning

**Purpose:** Declare the decision supported by the model, output quantities of interest, input ranges, physical regimes, consequence of error, validation domain and required credibility evidence before accepting model outputs.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.07 — Computational code verification

**Purpose:** Determine whether the implementation correctly realizes the intended mathematical or physical model using code review, manufactured solutions, analytical benchmarks, unit tests and independent implementation comparisons where applicable.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.08 — Numerical solution verification

**Purpose:** Estimate numerical error for the specified model and quantity of interest using convergence studies, discretization refinement, solver tolerances, residual analysis, stability checks and round-off assessment.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.09 — Analytical benchmark construction

**Purpose:** Create exact, manufactured, limiting-case or independently derived benchmark problems with known expected behavior. State which equations and boundary conditions the benchmark actually exercises.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.10 — Discretization and convergence assessment

**Purpose:** Vary mesh, element order, time step, iteration tolerance and other numerical controls systematically. Demonstrate convergence or characterize non-convergence; do not infer accuracy from solver completion.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.11 — Conservation and balance verification

**Purpose:** Check applicable mass, energy, momentum, charge, flow and state balances. Define control volumes, sign conventions, residual scales and acceptable closure based on numerical and measurement uncertainty.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.12 — Input-data and parameter verification

**Purpose:** Trace each input to its source, units, transformation, timestamp, calibration, statistical treatment and applicability. Detect stale, duplicated, mis-mapped, missing and out-of-domain values.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.13 — Dimensional and coordinate consistency

**Purpose:** Validate units, dimensions, coordinate frames, reference datums, sign conventions, handedness, transformations, tolerances and numerical precision across all connected models and data sources.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.14 — Measurement-system characterization

**Purpose:** Identify instrument, fixture, operator, environment, resolution, repeatability, reproducibility, drift, hysteresis, loading effects and measurement procedure contributions before interpreting measured differences.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.15 — Calibration and metrological traceability

**Purpose:** Verify calibration identity, validity period, traceability chain, range, uncertainty, correction factors and pre/post-use checks. A calibration certificate does not by itself prove suitability for a particular measurement.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.16 — Measurement uncertainty evaluation

**Purpose:** Build an uncertainty model from relevant Type A and Type B components, correlations, sensitivity coefficients, distributions, degrees of freedom and coverage assumptions. Report the result and its uncertainty in a usable form.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.17 — Test design and sampling strategy

**Purpose:** Choose sample size, test points, repetitions, operating conditions, randomization, blocking and coverage from the objective, variability, expected effect, risk and resource constraints. State the statistical assumptions.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.18 — Test fixture and instrumentation design

**Purpose:** Specify fixture stiffness, alignment, boundary conditions, loading path, sensor ranges, bandwidth, sampling rate, synchronization, calibration and possible fixture-induced artifacts.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.19 — Environmental and operating-condition control

**Purpose:** Define temperature, humidity, vibration, contamination, power quality, fluid properties, operator behavior, installation and other environmental factors that affect the claim. Record excursions.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.20 — Data acquisition integrity and provenance

**Purpose:** Define raw-data formats, clocks, sampling, filtering, dropped-sample detection, checksums, metadata, access control, immutable raw records and transformation lineage from sensor to reported quantity.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.21 — Anomaly, deviation and failure capture

**Purpose:** Record unexpected behavior, outliers, aborted runs, instrument faults, protocol deviations and adverse events without deleting them. Separate invalid data, valid adverse outcomes and unexplained anomalies.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.22 — Calibration-versus-validation separation

**Purpose:** If parameters are fitted using a dataset, label it calibration/training data and reserve independent data or justified cross-validation for validation. Never claim independent validation on reused fitting data.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.23 — Independent validation dataset design

**Purpose:** Define data provenance, representativeness, independence, coverage of the intended domain, exclusion rules and leakage controls. Document gaps between the validation dataset and intended operational conditions.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.24 — Validation metric and acceptance criterion definition

**Purpose:** Choose metrics linked to the quantity of interest and use context, including bias, error distribution, interval coverage, classification performance or engineering tolerance as appropriate. Define thresholds before examining outcomes when feasible.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.25 — Model-to-reality discrepancy analysis

**Purpose:** Compare predictions and observations under matched configurations and conditions. Analyze residual structure, bias, heteroscedasticity, regime dependence, missing physics and alternative explanations.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.26 — Sensitivity and uncertainty propagation

**Purpose:** Propagate input, parameter, numerical and model-form uncertainty to outputs using an appropriate analytical, sampling or interval method. Record correlations, nonlinearity and sensitivity of decisions.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.27 — Robustness and tolerance analysis

**Purpose:** Evaluate parameter variation, manufacturing tolerance stacks, disturbances, aging, environmental variation and operating extremes. Distinguish nominal success from robust performance across a declared envelope.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.28 — Virtual prototype configuration and review

**Purpose:** Assemble CAD, kinematic, dynamic, electrical, control, thermal, fluid, software and human-interface models into a versioned virtual prototype with explicit fidelity, interfaces and omitted phenomena.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.29 — Co-simulation and interface verification

**Purpose:** Verify units, coordinate conventions, signal definitions, timing, sample-and-hold behavior, solver coupling, latency, initialization, fault propagation and numerical stability across coupled simulators.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.30 — Hardware-in-the-loop planning

**Purpose:** Specify hardware boundary, real-time constraints, deterministic timing, I/O conditioning, sensor/actuator emulation, fault injection, safe states, fidelity limits and independent authorization before any execution.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.31 — Prototype maturity and staged realization planning

**Purpose:** Define digital mock-up, analytical prototype, bench prototype, subsystem prototype and integrated prototype stages with entry/exit criteria, risk reduction objectives and configuration control.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.32 — Physical test safety and authorization planning

**Purpose:** Identify hazards, stored energy, moving parts, electrical/thermal/pressure risks, guarding, emergency stops, exclusion zones, operator competency and permit requirements. Planning is not permission to conduct a test.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.33 — Requirements verification matrix construction

**Purpose:** Trace every requirement to one or more verification methods, configurations, procedures, acceptance criteria, evidence records, responsible roles and closure status. Identify unverified and unverifiable requirements.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.34 — Acceptance decision and nonconformance disposition

**Purpose:** Compare evidence with predeclared criteria while accounting for uncertainty, guard bands and decision risk. Dispositions include accept, reject, conditional acceptance with authority, retest, redesign or unresolved.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.35 — Regression and impact verification

**Purpose:** When design, code, model, material, process, calibration or environment changes, identify affected claims and tests through dependency graphs. Retain unaffected evidence only with a documented impact rationale.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.36 — Engineering change and configuration control

**Purpose:** Create immutable change records with reason, affected artifacts, risk, compatibility, approval state, re-verification scope and rollback path. Never silently replace the baseline used for a prior result.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.37 — Failure analysis and causal investigation

**Purpose:** Use structured fault trees, FMEA/FMECA, root-cause hypotheses, causal graphs and evidence checks to distinguish initiating cause, contributing conditions, detection failure and systemic factors.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.38 — Evidence synthesis and model credibility assessment

**Purpose:** Combine verification, validation, input pedigree, uncertainty, robustness, model history, process quality and context-of-use into a bounded credibility argument. Credibility is use-specific, not a universal model score.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

### AL591.39 — Governed handoff to AL-588 and AL-590

**Purpose:** Package verified procedures, measured limits, failure knowledge and reusable test algorithms as candidate knowledge for AL-588; return design corrections to AL-590. Canonical promotion remains owner-governed.

**Required inputs:** claim and requirement references; exact configuration; relevant data, models and procedures; declared context of use; applicable acceptance criteria; authorization status where external activity is contemplated.

**Execution contract:** (1) validate preconditions and source identity; (2) snapshot inputs and versions; (3) perform the method-specific checks; (4) preserve raw and intermediate evidence; (5) quantify uncertainty and identify limitations; (6) compare with predeclared criteria; (7) record deviations and unresolved branches; (8) assign a bounded claim state; (9) retain an audit event and reviewer rationale.

**Failure and abstention:** missing baseline, invalid data, inadequate instrumentation, unknown assumptions, unverified solver behavior, out-of-domain use, missing safety controls or absent authorization block the relevant conclusion. Do not repair missing evidence by guessing or silently substituting another method.

**Outputs:** versioned procedure record, evidence references, uncertainty/limitation record, claim disposition, open findings and downstream impact links.

## 13. Integration contracts

- **AL-590:** receives design corrections, model discrepancies, failed assumptions, verified constraints and requirements coverage. AL-591 does not rewrite the original concept history.
- **AL-589:** receives empirical observations and scientific findings with source, method, uncertainty and evidence type. A design test result is not automatically a general scientific fact.
- **AL-588:** receives reusable verification procedures, measurement methods, failure patterns and engineering lessons as candidate knowledge. Canonical promotion remains owner-governed.
- **AL-587:** receives calibration of confidence and error-detection performance; confidence scores never replace evidence.
- **AL-586 / AL-575:** govern external data acquisition, procurement, fabrication, physical testing, actuation, deployment and all external actions.
- **AL-585:** evaluates acceptance decision consequences, false-acceptance risk, false-rejection risk, reversibility and value of additional information.
- **AL-584:** supplies mathematical reasoning, dimensional analysis, causal analysis, counterexample construction and consistency checks.
- **AL-583 / AL-582:** manage active verification context and attention without discarding evidence lineage.
- **AL-581:** supplies observations with sensor identity, calibration, context and provenance.
- **AL-580:** receives only governed updates to the world model, preserving the distinction between prediction and observation.

## 14. Maturity and implementation boundary

This document is L1 documentary specification. Structural numbering checks do not demonstrate that procedures are executable, correct or effective. The 120 scenarios remain NOT_STARTED until independently executed against versioned fixtures.

No executable test engine, metrology integration, CAD/CAE solver, digital-twin runtime, hardware-in-the-loop controller, laboratory connection, SQL migration, production code, runtime test, benchmark execution or physical experiment is created by this specification. No GitHub Actions workflow is added. Further maturity requires implementation proposals, approved test fixtures, domain-expert review, independent evidence and separate AL-575 authorization for any external or physical execution.

## 15. Research basis

Research 179 records the source map for model credibility, systems verification and validation, uncertainty, metrology, simulation and engineering lifecycle processes. Sources support specific methodological concepts; they do not prove that the IThink algorithms themselves are valid. See `docs/sources/179_ENGINEERING_VERIFICATION_VALIDATION_VIRTUAL_PROTOTYPING_AND_METROLOGY.md`.


### AL591.40 — Operational feedback, field monitoring and post-release revalidation

**Purpose:** Preserve the evidence chain after a design enters controlled operation and detect when changing conditions invalidate earlier verification or validation claims.

**Required inputs:** released configuration baseline; approved operating envelope; service-life assumptions; field observations; maintenance and inspection records; failure and near-miss reports; environmental and usage history; monitoring permissions and applicable privacy constraints.

**Execution contract:** (1) bind each field record to the exact asset and configuration; (2) compare actual use and environment with the validated context; (3) detect drift, degradation, configuration substitutions and previously unmodeled regimes; (4) classify each observation as measurement, operator report, maintenance finding, anomaly or confirmed failure; (5) preserve raw records and uncertainty; (6) assess whether existing verification/validation evidence remains applicable; (7) identify reinspection, recalibration, revalidation or redesign needs; (8) route new findings to AL-589 where they constitute empirical research questions, to AL-590 for design revision and to AL-588 as candidate operational knowledge; (9) request owner review and any required AL-575 authorization before external action.

**Failure and abstention:** Missing asset identity, untraceable field data, unauthorized telemetry, unclear privacy basis, unknown configuration or unassessed safety-critical drift blocks any claim that the released system remains validated.

**Outputs:** versioned field-evidence package, operating-envelope comparison, drift and degradation findings, revalidation triggers, candidate lessons and explicit unresolved risks.