# Research 108 — Structural Load Paths, Finite-Element Model Credibility & Structural Test Evidence

**Purpose:** research grounding for AL-AR04-409.  
**Status:** public-source research dossier. Controlled editions, project requirements, licensed standards and delegated engineering authority govern operational use.

## 1. ASME V&V 10-2019 (R2025) — Computational Solid Mechanics
- Official ASME record: https://www.asme.org/codes-standards/find-codes-standards/standard-for-verification-and-validation-in-computational-solid-mechanics/2019
- Reference: turn220553search2.
- ASME describes V&V 10 as a common language and conceptual framework for verification, validation and uncertainty quantification of computational solid mechanics models. The listed edition is 2019, reaffirmed in 2025, and placed on stabilized maintenance.
- **AL-409 implication:** model credibility is an evidence program; it is not inferred from a solver run or a visually detailed mesh. AL-409 consumes model-owner V&V records and audits their binding to the structural claim.

## 2. NASA-STD-5001B w/Change 3 — Structural Design and Test Factors of Safety for Spaceflight Hardware
- Official NASA standards record: https://standards.nasa.gov/standard/nasa/nasa-std-5001
- Reference: turn220553search0.
- NASA lists this edition active, with Change 3 dated 2022-10-24. Its scope is structural design/test factors and service-life factors for spaceflight hardware.
- **AL-409 implication:** factor provenance and scope must be pinned to the governing program and intended use. Spaceflight factors are not universal industrial acceptance criteria.

## 3. NASA Lessons Learned — Finite Element Model Creation and Validation
- Official NASA Lessons Learned: https://llis.nasa.gov/lesson/815
- Reference: turn220553search1.
- NASA notes that FE model complexity should follow the intended analysis; analysts need to understand structural load paths and static/dynamic behavior. It describes input-data checks, static and modal sanity checks and mechanical-test correlation.
- **AL-409 implication:** load-path understanding and physical test correlation are not replaced by a visually detailed finite-element mesh.

## 4. NASA — Loads and Structural Dynamics requirements (JSC 65829 Rev B)
- Public NASA NTRS PDF: https://ntrs.nasa.gov/api/citations/20240003625/downloads/JSC-65829%20Loads%20-Dyn_Req_for_SF_Hardware-cover.pdf?attachment=true
- Reference: turn220553search64.
- NASA document discusses model QA, structural mathematical model verification, correlation with measured data, component/subsystem/vehicle-level testing and additional rationale or model-uncertainty factors when correlation goals are not met.
- **AL-409 implication:** correlation failure does not automatically prove a model unusable, but it requires documented technical rationale, additional evidence or conservative treatment under the relevant authority.

## 5. NASA-HDBK-5026 (2024) — Additively Manufactured Parts
- Official NASA PDF: https://standards.nasa.gov/sites/default/files/standards/NASA/Baseline/0/NASA-HDBK-5026-Final-8-12-2024.pdf
- Reference: turn220553search63.
- The handbook discusses structural analysis using hand calculations and/or FEA, model assumptions and idealizations, mesh adequacy/convergence, load derivation, boundary conditions, geometry, material properties, roughness, residual stress, heat treatment, build direction, multiaxial stress states and failure modes for AM parts.
- **AL-409 implication:** manufacturing history and as-built state can affect structural evidence. This handbook is scoped to AM hardware guidance and is not universal law.

## 6. NASA TM — Structural finite-element model verification and validation example
- NASA NTRS PDF: https://ntrs.nasa.gov/api/citations/20140002412/downloads/20140002412.pdf
- Reference: turn220553search66.
- The document's verification checklist includes geometry, material properties, coordinate systems, element normals, mechanical/thermal loads, units, boundary conditions, solution procedure, convergence, mesh refinement and comparison to analytical or independent numerical solutions.
- **AL-409 implication:** these input and numerical checks need explicit evidence and exact model revision binding.

## 7. NIST — Design of Experiments Approach to Verification and Uncertainty Estimation of FEM Simulations
- Official NIST publication: https://www.nist.gov/publications/design-experiments-approach-verification-and-uncertainty-estimation-simulations-based
- Reference: turn220553search6.
- NIST presents a metrological design-of-experiments approach to FEM verification and uncertainty estimation, treating simulations as virtual experiments and accounting for uncertainties introduced by mathematical idealization.
- **AL-409 implication:** uncertainty is not only instrument uncertainty; model and numerical approximations also matter and must remain distinguishable.

## 8. NASA — Structural Design and Test Factors overview
- NASA article: https://www.nasa.gov/centers-and-facilities/white-sands/structural-design-and-test-factors-of-safety-for-space-flight-hardware-nasa-std-5001/
- Reference: turn220553search7.
- NASA describes the role of structural design/test and service-life factors for flight hardware.
- **AL-409 implication:** factors have a defined program/sector scope and delegated authority; AL-409 checks provenance rather than selecting factors.

## 9. Synthesis and non-claims

1. Structural model credibility depends on intended use, load-path representation, geometry, material, constraints, numerical checks and validation evidence.
2. A global equilibrium check does not alone establish realistic local load transfer or joint behavior.
3. Mesh refinement and numerical convergence are necessary evidence for some quantities, but not physical validation.
4. Test/model comparisons require configuration, boundary, instrumentation and uncertainty commensurability.
5. Calibration is not independent validation; model discrepancy remains a separate evidence item.
6. Evidence transfer from coupon to joint, component and assembly requires explicit similarity and scope.
7. NASA spaceflight requirements are specialized; they are not universal manufacturing design rules.

## 10. Explicit non-claims

- No structural solver, FEA preprocessor/postprocessor, stress/strain calculator or topology optimizer is implemented.
- No load derivation, safety-factor selection, margin computation or design acceptance is performed.
- No universal allowable stress, factor of safety or acceptance criterion is asserted.
- No assumption that global equilibrium proves all local load paths.
- No claim that a component test validates a full assembly without transfer evidence.
- No implementation or empirical validation is claimed by this dossier.
