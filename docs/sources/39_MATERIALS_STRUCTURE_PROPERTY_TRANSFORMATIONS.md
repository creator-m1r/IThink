# Research 39 — Materials Science, Structure–Property Relations & Transformations

**Supports:** AL-AR04-451.  
**Evidence status:** selected design dossier, not a systematic review or meta-analysis.

## 1. Authoritative chemical and phase terminology

### 1.1 IUPAC Compendium of Chemical Terminology (Gold Book), 5th edition, Version 5.0.0 (2025): “chemical reaction”.
- Source: https://goldbook.iupac.org/terms/view/C01033
- DOI: https://doi.org/10.1351/goldbook.C01033
- Contribution: defines a chemical reaction as a process resulting in interconversion of chemical species; elementary and stepwise reactions are distinguished.
- Architectural implication: AL-451 must distinguish chemical species conversion from physical mixing, dissolution and structural change; net reaction does not itself specify the elementary mechanism.
- Limitation: terminology standard, not a kinetic model or proof that a reaction occurred in a particular specimen.

### 1.2 IUPAC Gold Book (2025): “phase transition”.
- Source: https://goldbook.iupac.org/terms/view/P04537
- DOI: https://doi.org/10.1351/goldbook.P04537
- Contribution: defines a phase transition as change in phase nature or phase count due to changed external conditions, including temperature, pressure, component activity or fields.
- Architectural implication: phase transition must be represented separately from every microstructural change; external conditions and coexistence must be explicit.
- Limitation: definition does not specify kinetics, hysteresis or process-scale microstructure.

### 1.3 IUPAC Gold Book (2025): “chemical diffusion”.
- Source: https://goldbook.iupac.org/terms/view/CT06757
- DOI: https://doi.org/10.1351/goldbook.CT06757
- Contribution: defines chemical diffusion under chemical-composition gradients and notes coupled constituent/vacancy counterflow in concentrated solid solutions.
- Architectural implication: distinguish chemical/interdiffusion from tracer/self-diffusion and preserve composition-dependent transport.
- Limitation: terminology reference, not a universal diffusion constitutive law.

### 1.4 IUPAC Gold Book (2025): “diffusional transition”.
- Source: https://goldbook.iupac.org/terms/view/D01717
- DOI: https://doi.org/10.1351/goldbook.D01717
- Contribution: distinguishes transformations requiring rearrangement of atoms/ions/molecules over distances beyond cooperative atomic displacement.
- Architectural implication: transformation pathway classification must distinguish diffusion-controlled rearrangement from diffusionless/cooperative transitions.
- Limitation: definition alone does not determine the pathway for a particular material and process.

## 2. Materials modelling and multiscale structure–property relations

### 2.1 Deshmukh, Akash A.; Ranganathan, Raghavan (2025). “Recent advances in modelling structure-property correlations in high-entropy alloys.” *Journal of Materials Science & Technology*, 204, 127–151.
- DOI: https://doi.org/10.1016/j.jmst.2024.03.027
- Source: https://www.sciencedirect.com/science/article/pii/S1005030224004080
- Contribution: reviews CALPHAD, molecular dynamics, ab initio calculations and multiscale approaches for phase stability, ductility, thermal/magnetic behavior and other properties of high-entropy alloys.
- Architectural implication: composition/structure/property reasoning requires model-scale and applicability metadata; no single method spans every scale and phenomenon.
- Limitation: high-entropy alloys are a specialized material family; model transfer must be independently validated.

### 2.2 Zhang, Lai-Chang et al. (2024). “Accelerating the Exploration of High-Entropy Alloys: Synergistic Effects of Integrating Computational Simulation and Experiments.” *Small Structures*.
- DOI: https://doi.org/10.1002/sstr.202400110
- Source: https://onlinelibrary.wiley.com/doi/full/10.1002/sstr.202400110
- Contribution: reviews experimental and computational approaches including first-principles methods, molecular dynamics, phase diagrams and finite-element simulation for structure, defects, diffusion, phase transitions and properties.
- Architectural implication: simulation and experiment should be linked through explicit hypotheses, sample lineage and cross-scale validation, not treated as interchangeable evidence.
- Limitation: selected high-entropy alloy discovery context; not a universal materials workflow.

## 3. Reference materials and measurement uncertainty

### 3.1 NIST — Reference Materials.
- Source: https://www.nist.gov/reference-materials
- Contribution: distinguishes certified Standard Reference Materials, Reference Materials and research-grade test materials; certified values include measurement uncertainty and a certificate of analysis.
- Architectural implication: distinguish certified reference values, non-certified reference measurements and research-grade data; retain certificate and intended-use scope.
- Limitation: NIST programs and materials do not cover every material class or jurisdiction; suitability depends on intended use.

### 3.2 NIST — Measurement Uncertainty.
- Source: https://www.nist.gov/itl/sed/topic-areas/measurement-uncertainty
- Contribution: describes measurement as attributing a quantitative value to a measurand through comparison with a standard and an instrument, with uncertainty as part of the measurement result.
- Architectural implication: material property records must preserve measurand definition, instrument, calibration/reference, conditions and uncertainty.
- Limitation: general metrology guidance; method-specific standards and uncertainty models remain necessary.

### 3.3 NIST — Data Models for Expression of Uncertainty in Materials Data.
- Source: https://www.nist.gov/programs-projects/data-models-expression-uncertainty-materials-data
- Contribution: describes data models intended to express uncertainty in materials measurements and support exchange of domain-specific materials datasets.
- Architectural implication: uncertainty should be structured data, not a free-text confidence label; preserve method and dependency details.
- Limitation: project page and data-model scope do not certify the quality of arbitrary uploaded materials datasets.

## 4. Design synthesis

The selected sources motivate:
1. Distinguishing chemical species, phases, materials, samples and finished products.
2. Connecting composition, structure, processing, properties and performance without collapsing them into a single label.
3. Separating thermodynamic stability, kinetic accessibility and process-path microstructure.
4. Distinguishing chemical reaction, physical change, phase transition, diffusion and structural evolution.
5. Preserving multiscale model assumptions and applicability ranges.
6. Keeping measured, certified, reference, fitted, database-derived and simulated values distinct.
7. Representing measurement uncertainty and detection limits as structured metadata.
8. Linking simulation and experiment through sample identity, provenance and explicit validation.
9. Preserving material heterogeneity, process history and negative transfer.
10. Requiring qualified review and authorization for chemical handling, synthesis, manufacturing and testing.

## 5. Evidence limits

This dossier is a curated design input, not a systematic search, formal evidence grading, meta-analysis or independent reproduction. IUPAC provides terminology rather than validation of a particular reaction. NIST provides reference-material and uncertainty resources, not automatic certification of arbitrary datasets. The materials modelling reviews cover high-entropy alloys and cannot be generalized to all materials without new evidence. AL-451 remains a proposed specification until implemented, benchmarked and independently validated.
