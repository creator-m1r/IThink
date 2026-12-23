# Research 100 — Measurement Uncertainty in Conformity Assessment, Decision Rules & Guard Bands

**Purpose:** scientific/metrological grounding for AL-AR04-401.  
**Status:** curated source dossier; not a licensed normative standards copy, legal opinion or certification.

## 1. JCGM 106:2012 — Evaluation of measurement data: The role of measurement uncertainty in conformity assessment
- Official BIPM record: https://www.bipm.org/en/doi/10.59161/JCGM106-2012
- Official document PDF: https://www.bipm.org/documents/20126/2071204/JCGM_106_2012_E.pdf
- Relevant areas: definitions in Clause 3; decision rules and acceptance limits in Clause 8; guard bands in Clause 8.3; evaluation of risks in Clause 9.
- DOI: 10.59161/JCGM106-2012

JCGM 106 provides guidance and procedures for assessing conformity of an item with specified requirements. Its metrology framework distinguishes the tolerance interval (values of the property specified as conforming) from the acceptance interval (measured values accepted by a decision rule). It discusses simple acceptance and guarded acceptance. Guard bands can reduce the probability of false acceptance, but the choice of acceptance limits affects the balance between consumer's and producer's risks. It also distinguishes risk for an individual item from risk associated with a production process.

**AL-401 implication:** measurement value, tolerance limit and decision outcome are different objects. A decision requires a declared rule, an applicable uncertainty statement and an explicit risk interpretation.

## 2. JCGM GUM-1:2023 — Guide to the expression of uncertainty in measurement, Part 1: Introduction
- Official BIPM PDF: https://www.bipm.org/documents/20126/2071204/JCGM_GUM-1.pdf
- Relevant sections: 2.3 (comparison with specifications), 4.3–4.6 (uncertainty results and information required), 5.1 (law of propagation), 5.2 (conformity assessment).

GUM-1 explains that measurement results normally include measured value and associated uncertainty. It describes conformity assessment as comparison with specifications and notes that JCGM 106 supplies procedures for acceptance limits and balancing producer/consumer risks.

It also emphasizes that uncertainty propagation depends on the measurement model, input estimates, uncertainties, degrees of freedom and correlations. A coverage interval or distribution must be grounded in its method and assumptions.

**AL-401 implication:** uncertainty is not a universal buffer. Its scope and assumptions must match the measurement and the rule using it.

## 3. JCGM 101:2008 and JCGM 102:2011 — Propagation of distributions
- JCGM 101:2008: https://www.bipm.org/documents/20126/2071204/JCGM_101_2008_E.pdf
- JCGM 102:2011: https://www.bipm.org/documents/20126/2071204/JCGM_102_2011_E.pdf

These supplements describe propagation of probability distributions through measurement models, including Monte Carlo methods and multivariate output quantities. They provide alternatives where a simple linearized uncertainty propagation may not adequately represent the output distribution.

**AL-401 implication:** a conformity decision must not rely on an uncertainty representation whose calculation method is known to be inadequate for the model or distribution. AL-401 consumes method-owner receipts; it does not perform propagation.

## 4. Eurachem (2021) — Use of uncertainty information in compliance assessment, 2nd edition
- https://www.eurachem.org/index.php/publications/guides/uncertcompliance

The guide addresses decisions about compliance with regulatory or manufacturing limits using a decision rule, measurement result and associated uncertainty. It discusses guard bands and interpretation of compliance decisions.

**AL-401 implication:** decision rules and uncertainty statements should be explicit and interpretable by parties relying on the conformity result.

## 5. ILAC-G8:09/2019 — Guidelines on Decision Rules and Statements of Conformity
- ILAC publication landing page: https://ilac.org/publications-and-resources/ilac-guidance-series/
- Reference copy (verify current official edition before normative use): https://studylib.net/doc/28167747/ilac-g8-09-2019

ILAC-G8 discusses decision rules, statements of conformity, measurement decision risk and guard bands. The reference copy describes how measurement uncertainty affects the risk of incorrect conformity decisions and why guard bands may be introduced.

**AL-401 implication:** conformity wording should name the decision rule and not imply that a measured value alone reveals the true property value.

## 6. Conceptual distinctions derived from the sources

- Tolerance limits describe requirements for the measurand/property.
- Acceptance limits describe which measured values are accepted under a rule.
- A simple acceptance rule may share the same numerical limits as the specification but still carries decision risk.
- Guard bands change acceptance limits relative to tolerance limits and trade one class of incorrect decision against another.
- Consumer's risk and producer's risk are distinct and context-dependent.
- Specific item risk and global/process risk are different questions.
- Coverage factor, coverage interval and coverage probability are not interchangeable without assumptions.
- A process distribution and a measurement uncertainty distribution describe different sources of variation.
- Decision rules should be pinned to the requirement, measurement method, population/context and effective period.

## 7. Not established by these sources

The sources do not establish:
- a universal guard-band ratio or uncertainty threshold;
- a universal coverage probability for a given coverage factor under all distributions;
- that guarded acceptance eliminates false acceptance;
- that a single scalar conformity rule applies to multivariate or composite requirements;
- that a risk model can be inferred without a process/measurement model and assumptions;
- that AL-401 can select rules, set risk targets or authorize decisions.

## 8. Open research questions

1. How should decision rules compose when one product requirement depends on several correlated measurands?
2. How should uncertainty and decision risk be handled when measurements are sequential and retesting is allowed?
3. How can the system detect selective retesting and optional stopping without confusing legitimate remeasurement with p-hacking?
4. How should a conformity decision be revised when the measurement model or calibration is later found defective?
5. How should process-level risk be communicated when the process distribution is nonstationary or multimodal?
6. How should uncertainty-aware decision rules interact with precautionary governance for irreversible harm, without silently replacing legal or safety authority?
