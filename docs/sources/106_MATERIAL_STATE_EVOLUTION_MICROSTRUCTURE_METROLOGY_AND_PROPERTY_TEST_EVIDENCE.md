# Research 106 — Material-State Evolution, Microstructure Metrology & Property-Test Evidence

**Purpose:** research grounding for AL-AR04-407.  
**Status:** public-source research dossier. This is not a substitute for licensed standards, material specifications, controlled laboratory procedures, OEM/supplier records or competent engineering approval.

## 1. NIST — Structural Metrology of Advanced Manufacturing Processes
- Official page: https://www.nist.gov/programs-projects/structural-metrology-advanced-manufacturing-processes
- Reference: turn161321search0.
- NIST describes measurement solutions for structural and microstructural evolution during manufacturing. It emphasizes heterogeneous structures, multiple length scales, kinetics-driven changes and in-situ characterization. Its examples span metal/ceramic processing and energy-intensive industries.
- **AL-407 implication:** material state is spatially and temporally dependent; a lot-wide state label or a single ex-situ sample may not describe every region or intermediate state.

## 2. NIST AM Bench — Phase composition and transformation in AM nickel alloy 718
- Official publication: https://www.nist.gov/publications/phase-composition-and-phase-transformation-additively-manufactured-nickel-alloy-718-am
- DOI: https://doi.org/10.1007/s40192-023-00338-y
- Reference: turn161321search1.
- The 2024 study reports phase composition and evolution in AM IN718 through as-built, homogenization and subsequent aging states, using high-energy synchrotron X-ray diffraction, in-situ scattering and high-resolution TEM. It provides benchmark data for computational microstructure prediction.
- **AL-407 implication:** a material can have distinct, documented intermediate and final states across a processing sequence; evidence must bind the state, time, specimen and method.

## 3. NIST AM Bench 2022 — In-situ heat-treatment challenge
- Official challenge page: https://www.nist.gov/ambench/amb2022-01-benchmark-measurements-and-challenge-problems
- Reference: turn161321search7.
- NIST publishes a challenge concerning phase formation/evolution and phase fractions during heat treatment of IN718, with specified treatment stages and measurement descriptions.
- **AL-407 implication:** state-history evidence can be time-resolved; final state alone does not preserve the path or validate intermediate state claims.

## 4. NIST — Additive Manufacturing of Metals
- Official project page: https://www.nist.gov/programs-projects/additive-manufacturing-metals
- Reference: turn161321search8.
- NIST describes measurements, mechanism studies, AM Bench data, physics-based models, uncertainty quantification and data assimilation in relation to microstructure and material performance.
- **AL-407 implication:** measured structure, model inference and property prediction are separate evidence classes; model output should not silently become measured material condition.

## 5. ISO 6892-1:2019 — Metallic materials, tensile testing at room temperature
- Official ISO record: https://www.iso.org/standard/78322.html
- Reference: turn161321search2.
- The current ISO record identifies ISO 6892-1:2019, confirmed in 2025, as a method for tensile testing metallic materials at room temperature and determining mechanical properties obtainable by that test.
- **AL-407 implication:** tensile property evidence must retain test-method revision, specimen, test condition and property semantics. The result is not automatically transferable to another temperature, orientation, local region or property type.

## 6. ISO 6507-1:2023 — Vickers hardness test
- Official ISO record: https://www.iso.org/standard/83898.html
- Reference: turn161321search3.
- The standard specifies Vickers hardness test method and ranges. The public abstract includes limitations related to indentation diagonal size and coating thickness, and notes applicability conditions for coatings and cross-sections.
- **AL-407 implication:** hardness evidence must preserve force, indentation geometry, surface/coating/cross-section context and method limitations. A single hardness value does not universally establish bulk strength or microstructure.

## 7. ASM International — Heat-treatment and microstructure references
- ASM Heat Treating Society handbook overview: https://www.asminternational.org/hts/asm-handbooks/
- Conventional heat-treatment chapter: https://dl.asminternational.org/technical-books/monograph/118/chapter-abstract/2209202/Conventional-Heat-Treatment-Basic-Concepts
- Steel phase/microstructure chapter: https://dl.asminternational.org/technical-books/monograph/141/chapter-abstract/2418460/Fundamentals-of-Steel-Heat-Treatment-1
- References: turn161321search9, turn161321search4, turn161321search6, turn161321search10.
- ASM references describe heat-treatment sequences, phase transformations, microstructure formation, property changes, quench severity, cooling curves, grain size and heat-treatment-related defects.
- **AL-407 implication:** a recipe or grade name alone is not a complete material-state record. Actual thermal history, chemistry, prior state and relevant test evidence must remain connected. These sources are copyrighted; consult them under applicable access/licensing terms.

## 8. Cross-source synthesis

1. Material structure evolves with process history and can be heterogeneous across spatial scales.
2. Intermediate state and final state are distinct records; a final result does not reconstruct all prior states.
3. Property evidence is method-specific and must preserve specimen, orientation, location, conditioning, test environment and uncertainty.
4. A witness coupon or local measurement is not automatically representative of the whole lot or part.
5. Model prediction, direct structural measurement, laboratory property test and supplier declaration are different evidence classes.
6. Material-state continuity depends on joining physical event history to specimen/property evidence; a digital chain alone cannot prove physical continuity.

## 9. Explicit non-claims

- No universal material-state ontology with a fixed set of fields for every material.
- No universal mapping from hardness to tensile strength or from process recipe to phase fraction.
- No claim that AM Bench results generalize to all manufacturing processes or alloy families.
- No inference of actual material microstructure from a nominal grade, heat-treatment recipe or furnace setpoint.
- No property prediction, material certification, conformity decision, process qualification or production-release authority.
- No implementation or empirical validation is claimed by this dossier.
