# Research 105 — Manufacturing Physical Models, Model Credibility, Process Observations & Digital-Twin Evidence

**Purpose:** research grounding for AL-AR04-406.  
**Status:** public-source research dossier. Summaries below are limited to public abstracts/official descriptions; they do not reproduce licensed standards or replace material data, OEM documentation, controlled process specifications or competent engineering review.

## 1. NASA-STD-7009B — Standard for Models and Simulations
- Official NASA standards record: https://standards.nasa.gov/standard/nasa/nasa-std-7009
- References: turn890291search0, turn890291search5.
- The official record identifies version B, change 1, dated 2024-03-05, and lists the standard as active. Its scope is model/simulation design, development and use; acceptance criteria are defined by the relevant program/project and approved by delegated technical authority.
- The standard record identifies credibility products across model lifecycle phases and lists uncertainty, sensitivity, validation and verification among key concerns.
- **AL-406 implication:** model credibility must be assessed for an intended use, with acceptance criteria and decision authority explicitly identified. This is a NASA standard, not a universal manufacturing standard.

## 2. NIST — Metrology for Additive Manufacturing Model Validation
- Official NIST project page: https://www.nist.gov/programs-projects/metrology-am-model-validation
- Reference: turn890291search10.
- NIST describes multiphysics and data-driven models for metal additive processes such as powder bed fusion (PBF) and directed energy deposition (DED). It states that models need validation before use in process design or qualification decisions, and highlights the expense and complexity of empirical validation.
- **AL-406 implication:** physical plausibility and numerical detail are not substitutes for validation data and measurement capability. The page is specific to additive manufacturing and does not automatically generalize to other process families.

## 3. NIST — Inverse Method for Estimating Shear Stress in Machining
- Official NIST publication page: https://www.nist.gov/publications/inverse-method-estimating-shear-stress-machining
- Reference: turn890291search8.
- Burns, Mates, Rhorer, Whitenton and Basak (2015) describe an inverse method for estimating shear stress in the work material near the chip-tool contact region. The method uses estimates/measurements of temperature and an empirically based friction/contact model.
- **AL-406 implication:** local physical quantities inferred from indirect process observations depend on explicit observation/inversion assumptions and experimental temperature evidence. A measured aggregate force/current/acoustic signal is not automatically a direct local stress measurement.

## 4. ISO 23247-1:2021 — Manufacturing digital twin framework
- Official ISO record: https://www.iso.org/standard/75066.html
- References: turn890291search6, turn890291search1.
- Part 1 gives overview and general principles. The public ISO text describes observable manufacturing elements that include personnel, equipment, material, process, facility, environment, product and supporting documents. The framework is purpose-dependent and does not prescribe one universal data format or communication protocol.
- **AL-406 implication:** physical-model evidence needs exact bindings to the observed material/process/equipment context and must preserve the identity of each representation.

## 5. ISO 23247-6:2026 — Digital twin composition
- Official ISO record: https://www.iso.org/standard/87426.html
- References: turn890291search2, turn890291search3.
- Published in July 2026, Part 6 specifies manufacturing digital-twin composition, including integrated, unified and federated compositions, and addresses communication, aggregation and interoperation.
- **AL-406 implication:** physical evidence may be assembled across independently owned digital representations; composition does not remove the need for source identity, synchronization, scope and provenance.

## 6. NASA guidance on model validation reporting
- NASA Systems Engineering Handbook page: https://swehb.nasa.gov/spaces/SWEHBVD/pages/102695452/SWE-070%2B-%2BModels%2BSimulations%2BTools
- Reference: turn890291search4.
- The public guidance calls for recording validation conditions, metrics, validation datasets and results; it also identifies uncertainty sources, credibility, and numerical/conceptual error reporting.
- **AL-406 implication:** a bare “validated” flag is insufficient; the evidence dossier must include validation conditions, metrics, datasets, uncertainty and limitations.

## 7. NASA computational materials V&V/UQ technical memorandum
- Public NASA technical memorandum: https://ntrs.nasa.gov/api/citations/20260001729/downloads/NASA-TM-20260001729.pdf
- References: turn890291search60, turn890291search63.
- The public summary states that verification/validation are intended-use dependent; uncertainty quantification should be explicit; validation data should be separate from calibration data; and extrapolation beyond a validated domain requires caution. It also notes that validation evidence and measurement data have their own uncertainty.
- **AL-406 implication:** do not reuse calibration data as independent validation, do not treat measurements as infallible, and do not transfer validation outside the supported domain without a separate argument.

## 8. Cross-source synthesis

1. Model credibility is use-specific and depends on declared acceptance criteria and authority.
2. Physical models for manufacturing can be multiphysics and data-intensive, but validation requires empirical reference evidence.
3. Inverse estimation of local physical quantities depends on an observation model and measurements.
4. A manufacturing digital twin joins material, process, equipment, product and supporting documents; it does not automatically establish predictive validity.
5. Calibration, code verification, solution verification and independent validation are distinct evidence classes.
6. Validation data and measured reference quantities have uncertainty and finite spatial/temporal resolution.
7. A validated model does not become universally valid for new materials, geometries, equipment, process regimes or intended uses.
8. Physical-model evidence must be joined to exact manufacturing operation and feature claims, while generic physical modeling remains with AL-136/140/272-44.

## 9. Explicit non-claims

- No universal manufacturing physics model, constitutive law, process window or parameter table.
- No claim that NIST additive-manufacturing findings transfer automatically to subtractive, forming, joining or thermal processes.
- No claim that NASA standards impose universal manufacturing requirements.
- No claim that ISO 23247 specifies a particular IThink data protocol.
- No assertion that a simulation proves physical safety, product conformity or process qualification.
- No implementation or empirical validation is claimed by this research dossier.
