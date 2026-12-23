# Research 130 — Physical Systems Intelligence, Spatial Reasoning and Engineering Simulation

**Prepared:** 2026-12-23  
**Purpose:** standards and technical grounding for AL-AR04-431.  
**Status:** curated public references; no claim of standards compliance or implementation.

## 1. NIST — Digital Twin Standardization
- https://www.nist.gov/digital-twins/digital-twin-standardization
- NIST describes standardization as important for common terminology, reference models, interfaces, interoperability and trustworthy digital-twin ecosystems, including manufacturing frameworks such as ISO 23247.
- **AL-431 implication:** a twin needs explicit interfaces, shared semantics, identity and lifecycle governance.
- **Limit:** standards frameworks do not automatically validate a particular model or guarantee fidelity.

## 2. NIST — Digital Twins for Advanced Manufacturing
- https://www.nist.gov/programs-projects/digital-twins-advanced-manufacturing
- NIST emphasizes requirements, data management, validated models with quantified uncertainty, standards development and testbeds.
- **AL-431 implication:** model credibility and uncertainty belong in the twin lifecycle, not as a late add-on.

## 3. ISO 23247-6:2026 — Digital Twin Framework for Manufacturing, Part 6: Digital Twin Composition
- https://www.iso.org/obp/ui?_escaped_fragment_=iso%3Astd%3Aiso%3A23247%3A-6%3Aed-1%3Av1%3Aen
- ISO describes the 23247 series as a manufacturing digital-twin framework. Part 6 addresses composition and manufacturing use cases including monitoring, predictive maintenance, adaptation and validation.
- **AL-431 implication:** represent the twin as a composition of identified components and interfaces.
- **Limit:** a framework specification is not application-specific VVUQ or safety assessment.

## 4. ASME — Verification, Validation and Uncertainty Quantification
- https://www.asme.org/codes-standards/publications-information/verification-validation-uncertainty
- ASME presents VVUQ as the basis for assessing computational model credibility. Verification concerns correctness relative to mathematical description; validation concerns adequacy against reality for intended use; uncertainty quantification addresses uncertainty in predictions.
- **AL-431 implication:** keep verification, validation and uncertainty as separate evidence streams.
- Relevant standards listed include V&V 10 for computational solid mechanics and V&V 20 for CFD and heat transfer.

## 5. NIST IR 8298 — Industrial Verification, Validation and Uncertainty Quantification Procedures in Computational Fluid Dynamics
- https://nvlpubs.nist.gov/nistpubs/ir/2020/NIST.IR.8298.pdf
- Summarizes industrial V&V/UQ practices, including model purpose, physical assumptions, code and solution verification, experimental comparison and uncertainty.
- **AL-431 implication:** separate code errors, numerical solution errors and physical model discrepancy.

## 6. ISO 10303-105:2019 — Kinematics
- https://www.iso.org/standard/78589.html
- Specifies information-model constructs for kinematic aspects of mechanical products and communication between CAD and kinematic analysis systems.
- **AL-431 implication:** kinematic relationships and exchange semantics should be represented explicitly.
- **Limit:** data representation does not itself solve kinematics or validate a motion model.

## 7. ISO/TS 10303-1796:2019 — Kinematic Motion Representation
- https://www.iso.org/standard/78664.html
- Specifies representation of motion as discretized positions and orientations, including objects moving in 3D along parameterized paths. ISO catalogue reports the 2019 edition as reviewed and confirmed in 2026.
- **AL-431 implication:** trajectories require explicit spatial pose, parameterization and temporal sequence semantics.

## 8. ISO 10303-109:2004 — Kinematic and Geometric Constraints for Assembly Models
- https://www.iso.org/standard/38039.html
- Covers representation of geometric relationships and constraints between assembly constituents, including kinematic pairs and paths.
- **AL-431 implication:** assembly constraints must be first-class graph relations with identity and kinematic meaning.

## 9. ABS Guidance Notes (2024) — Verification and Validation of Models, Simulations and Digital Twins
- https://ww2.eagle.org/content/dam/eagle/rules-and-guides/current/design_and_analysis/348-guidance-notes-on-verification-and-validation-of-models%2C-simulations%2C-and-digital-twins-2024/348-vandv-gn-nov24.pdf
- Provides risk-informed V&V guidance tailored to intended use and consequence of error.
- **AL-431 implication:** credibility assessment must be risk-informed and proportionate.

## 10. Research synthesis and non-claims

1. A digital twin needs explicit asset identity, interfaces, data mapping and synchronization semantics.
2. CAD geometry, computational model, simulation result and synchronized twin are distinct artifacts.
3. Spatial frames, units, geometry, topology, assembly constraints and kinematics need explicit semantics for reliable exchange.
4. Verification, validation and uncertainty quantification answer different questions.
5. Validation is use-specific and tied to quantities of interest, accuracy requirements and operating envelope.
6. Solver convergence and visual plausibility do not establish physical adequacy.
7. Model credibility should be revisited as data, asset state, software, model form or intended use changes.
8. Safety-critical use requires risk-appropriate evidence and independent domain review.

## 11. Non-claims

- No claim that ISO 23247 alone validates a digital twin.
- No claim that CAD geometry equals as-manufactured or as-operated geometry.
- No claim that solver convergence proves physical validity.
- No claim that simulation alone certifies safety or authorizes actuation.
- No claim that one solver or constitutive law covers every physical regime.
- No claim that AL-431 is implemented, benchmarked or certified.
