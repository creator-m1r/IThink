# Research 99 — Measurement Validity Envelopes, Operating Domains, Dynamic Response & Uncertainty

**Purpose:** scientific and metrological grounding for AL-AR04-400.  
**Status:** curated source dossier, not a licensed normative standards copy or certification.

## 1. JCGM 100:2008 — Guide to the Expression of Uncertainty in Measurement (GUM)
- Official BIPM document: https://www.bipm.org/documents/20126/2071204/JCGM_100_2008_E.pdf/cb0ef43f-baa5-11cf-3f85-4dcd86f77bd6
- Useful sections: 3.1 (measurement and measurand), 4.1 (measurement model), 5 (combining uncertainty), 7.2 (reporting results), 8 (summary procedure).
- Supporting source: https://www.iso.org/sites/JCGM/GUM-introduction.htm

GUM states that a measurement begins with an appropriate specification of the measurand, method and procedure. A result is an estimate and is complete only when accompanied by uncertainty. The measurement model links the measurand to input quantities and influence quantities; significant effects and relevant covariances must be considered.

**AL-400 implication:** an observation cannot be declared applicable from its numeric value alone. It must be tied to the exact measurand definition, model, inputs and conditions.

## 2. NIST Technical Note 1297 — Combined standard uncertainty
- https://www.nist.gov/pml/nist-technical-note-1297/nist-tn-1297-5-combined-standard-uncertainty
- Reporting uncertainty: https://www.nist.gov/pml/nist-technical-note-1297/nist-tn-1297-7-reporting-uncertainty
- Classification of components: https://www.nist.gov/pml/nist-technical-note-1297/nist-tn-1297-2-classification-components-uncertainty
- Type B evaluation: https://www.nist.gov/pml/nist-technical-note-1297/nist-tn-1297-4-type-b-evaluation-standard-uncertainty

NIST TN 1297 describes combined standard uncertainty as a combination of component standard uncertainties, with covariances where appropriate. It requires the uncertainty basis and components to be documented. Type B evidence may include manufacturer specifications, calibration reports, prior data and scientific knowledge, with assumptions made explicit.

**AL-400 implication:** uncertainty is model- and evidence-dependent; it cannot be copied from a different sensor, range, configuration or condition without justification.

## 3. JCGM GUM-1:2023 — Guide to the expression of uncertainty in measurement, Part 1
- https://www.bipm.org/documents/20126/2071204/JCGM_GUM-1.pdf/74e7aa56-2403-7037-f975-cd6b555b80e6

The 2023 guide describes the GUM series and its applicability to broad measurement contexts, and references procedures for validating uncertainty evaluation in particular cases.

**AL-400 implication:** an uncertainty procedure itself has an applicability/validation scope; the existence of a generic formula does not prove its suitability for every measurement situation.

## 4. NIST Sensor Handbook — Application considerations and measurement uncertainty
- https://nvlpubs.nist.gov/nistpubs/Legacy/SP/nbsspecialpublication615.pdf

The handbook discusses uncertainty as a function of sensor, signal-conditioning, environmental, measurement-process and other factors. It cautions that laboratory static calibration alone may not represent measurement quality in real-world conditions. It identifies range selection and environmental/mechanical conditions such as temperature, shock, vibration, humidity, pressure, corrosive gases, magnetic/RF fields and mounting strain.

**AL-400 implication:** manufacturer/laboratory figures must not be generalized to installed operating conditions without supporting evidence.

## 5. Williams (2008) — Basic measurement concepts
- https://www.sciencedirect.com/science/article/abs/pii/S1472029908001604
- DOI: https://doi.org/10.1016/j.mpaic.2008.07.011

The review summarizes sensor transfer functions, dynamic range, sensitivity, resolution, signal-to-noise ratio, frequency response, lag, resonance, damping, systematic/random errors and calibration. It notes that response characteristics and nonlinearities affect whether a sensor reproduces changing input faithfully.

**AL-400 implication:** static calibration and numeric in-range status do not prove dynamic measurement fidelity.

## 6. Vaisala — Understanding Measurement Performance and Specifications
- https://www.vaisala.com/en/expert-article/understanding-measurement-performance-and-specifications

The article discusses range, response time, repeatability, nonlinearity, hysteresis, temperature dependency and long-term stability. It explains that a quoted accuracy figure may or may not include these effects, and that one-direction calibration can fail to expose hysteresis.

**AL-400 implication:** specification completeness and calibration path matter; unspecified influence terms must remain unknown rather than being assumed negligible.

## 7. ASHRAE Handbook — Measurement and Instruments, Uncertainty Analysis
- https://handbook.ashrae.org/handbooks/F25/SI/f25_ch38/f25_ch38_si.aspx

The chapter enumerates possible uncertainty sources across the measurement chain: mathematical model, stochastic variability, standards, drift, environmental factors, external constants/material properties, interference, impurities, inhomogeneity, resolution, incomplete discrimination, computational analysis and procedural/specification errors.

**AL-400 implication:** measurement validity must consider the complete chain, not only the sensor element.

## 8. Sensor Technology Handbook — Instrument selection and environmental effects
- https://api.pageplace.de/preview/DT0400.9780080480848_A23516902/preview-9780080480848_A23516902.pdf

The excerpt lists temperature range, shock/vibration, humidity, pressure, corrosive gases, magnetic/RF fields, transient temperature and mounting strain among selection considerations. It also discusses frequency response, resonance, linearity and hysteresis.

**AL-400 implication:** application-specific conditions and mechanical installation can alter measurement performance.

## 9. Synthesis: supported principles and unsupported claims

Supported:
- measurand specification, method, procedure and measurement model are essential;
- measurement results should carry uncertainty and a documented basis;
- uncertainty components and covariance matter;
- sensor transfer behavior and dynamic response are distinct from static range;
- hysteresis, nonlinearity, drift, environment, installation and signal processing can affect validity;
- manufacturer/laboratory accuracy claims may not cover all installed operating conditions.

Not established:
- universal numeric operating-domain margins;
- universal bandwidth ratio or sample rate for all sensor types;
- universal uncertainty threshold for accepting a measurement;
- that every in-range observation is valid;
- that every extrapolation is scientifically forbidden;
- that AL-400 may calculate uncertainty or certify measurement quality.

## 10. Open research questions

1. How should the world model represent a multidimensional operating envelope when some dimensions are continuous, some categorical and some history-dependent?
2. How can the system distinguish interpolation between calibration points from extrapolation across an untested regime boundary?
3. How should uncertainty from environmental compensation sensors propagate through a nonlinear measurement model while preserving source dependence?
4. How should a validity envelope be versioned when a model is updated but raw historical observations remain unchanged?
5. How should a derived feature carry a narrower validity envelope than its raw source signal?
6. How should a physical measurement claim be reconciled with a separate construct/predictive validity claim?
