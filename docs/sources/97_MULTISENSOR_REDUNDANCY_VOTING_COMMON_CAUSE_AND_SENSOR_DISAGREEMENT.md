# Research 97 — Multi-Sensor Redundancy, Voting Architectures, Common-Cause Failures & Disagreement

**Purpose:** research and standards grounding for AL-AR04-398.  
**Status:** curated research dossier. This is not a licensed normative standards copy, functional-safety assessment or certification.

## 1. IEC 61508-6:2010 — Guidance on common-cause failure

- IEC 61508-6 reference: https://citationregulator.vofoxsolutions.com/iec/109

Annex D describes a beta-factor/common-cause methodology and explicitly limits its scope to hardware common-cause failures. The text cautions that software-related systematic failures cannot be covered by the same hardware-only probability model. It also notes that sensors, logic subsystems and final elements experience different environments and diagnostic tests, so CCF analysis should be scoped to relevant subsystems.

**AL-398 implication:** common-cause assumptions are explicit and scope-bound. A hardware CCF factor is not a universal model of software, configuration, data, environment or system-level dependencies.

## 2. IEC 61508-2:2010 — Diagnostic coverage and failure-mode analysis

- https://citationregulator.vofoxsolutions.com/iec/105

Annex C links diagnostic coverage and safe failure fraction to failure-mode and effects analysis of component failure modes and their effects on the safety-related system.

**AL-398 implication:** diagnostic coverage, fault tolerance and voting semantics are distinct. A voter cannot infer channel reliability from the number of inputs.

## 3. ISO 13849-1:2023 — Diagnostic coverage

- https://citationregulator.vofoxsolutions.com/iso/35

Section 6.1.5 defines diagnostic coverage from detected dangerous failure rates relative to total dangerous failure rates, and calls for FMEA or equivalent failure-mode reasoning.

**AL-398 implication:** channel diagnostic evidence must remain connected to the declared failure set. A 2oo3 label does not itself establish a diagnostic coverage or safety integrity value.

## 4. Evaluation of the Impact of Diagnostic Coverage and Common Cause Failures on Multi-Sensor Architectures in SIS Design (2023)

IEEE Congress on Information Science and Technology, DOI: 10.1109/CiSt56084.2023.10409966.
- https://ieeexplore.ieee.org/document/10409966

The work compares multi-sensor redundant architectures using dangerous failure frequency, diagnostic coverage, mission/proof-test interval and common-cause factors.

**AL-398 implication:** architecture evaluation depends jointly on topology, diagnostics, time intervals and common-cause assumptions. The study does not justify a universal preferred voter.

## 5. Granig, Faller, Hammerschmidt & Zangl (2019) — Dependability considerations of redundant sensor systems

Reliability Engineering & System Safety, 190, 106522. DOI: 10.1016/j.ress.2019.106522.
- https://doi.org/10.1016/j.ress.2019.106522

The study analyzes dependability of redundant sensor systems, including correlation of sensor deviations, diagnostic coverage, availability, noise and consecutive detected failures.

**AL-398 implication:** correlated channel deviations matter to dependability; sensor count cannot be substituted for evidence independence.

## 6. Kajmakovic et al. (2022) — Degradation Detection in a Redundant Sensor Architecture

Sensors, 22(12), 4649. DOI: 10.3390/s22124649.
- https://doi.org/10.3390/s22124649
- https://pmc.ncbi.nlm.nih.gov/articles/PMC9228164/

The paper studies a 1oo2 sensor architecture and degradation detection from discrepancy signals. It discusses permanent and intermittent faults, process variation, wear, aging, mechanical defects, loose connections and harsh environmental conditions.

**AL-398 implication:** disagreement can be an early diagnostic signal, but a discrepancy alone does not identify which channel is wrong or establish root cause.

## 7. Diverse redundancy and common-mode failures

Health and Safety Executive (UK), Control systems — Technical measures:
- https://www.hse.gov.uk/comah/sragtech/techmeascontsyst.htm

The HSE guidance describes redundancy and diversity as defenses against different failure classes and notes that diversity can help against common-mode failures while not eliminating systematic failures.

**AL-398 implication:** hardware diversity, software diversity, installation diversity and common environmental exposure must remain separate claims.

## 8. Bao, Shorthill & Zhang (2020) — Hazard analysis for identifying common cause failures of digital safety systems using a redundancy-guided systems-theoretic approach

Annals of Nuclear Energy, 148, 107686. DOI: 10.1016/j.anucene.2020.107686.
- https://doi.org/10.1016/j.anucene.2020.107686

The study applies a redundancy-guided systems-theoretic approach to identify common-cause failure pathways in digital safety systems and potential single points of failure.

**AL-398 implication:** system-level dependency and interaction paths can defeat nominal redundancy; topology alone is insufficient.

## 9. Fundamental differences in the reliability of N-modular redundancy and N-version programming (1988)

Journal of Systems and Software, 8(4), 313–318.
- https://doi.org/10.1016/0164-1212(88)90014-3

The paper distinguishes hardware N-modular redundancy from N-version software programming and discusses the limitations of assuming independent failures across versions.

**AL-398 implication:** replicating software or models is not equivalent to independent physical sensing; common design and development faults can correlate outputs.

## 10. Synthesis: supported principles and unsupported claims

Supported as design motivations:
- voting architectures encode different assumptions and output semantics;
- channel redundancy does not imply statistical or causal independence;
- common-cause failures can defeat majority voting and nominal fault tolerance;
- diagnostics, proof-test intervals and architecture topology jointly affect dependability;
- channel disagreement is useful evidence but does not by itself identify the faulty channel;
- hardware common-cause models have explicit limits and cannot be generalized to all systematic/software dependencies;
- voter outputs should retain source lineage and the original channel disagreement.

Not established:
- any universally optimal 1oo2/1oo2D/2oo3/MooN architecture;
- that majority voting is always safer or more accurate;
- that different sensor models are independent;
- that a particular sensor set achieves SIL/PL or any probability target;
- that AL-398 certifies any safety standard or determines a safe operating state.

## 11. Open research questions

1. How should the unified mind represent a voter whose nominal quorum is met but whose independence assumptions are contradicted by a shared upstream source?
2. How can vote eligibility be made task-specific without confusing sensor health, calibration validity, acquisition freshness and safety authorization?
3. How should the architecture compare asymmetric costs of false acceptance, false rejection, spurious trip and missed detection without inventing risk policy?
4. How should majority, median, weighted vote and probabilistic fusion coexist without being mislabeled as interchangeable mechanisms?
5. How should a later-discovered common-cause fault propagate to historical voter outputs and dependent world-state claims without rewriting immutable evidence?
6. How can voter conformance be audited when implementation details are partially opaque but external I/O traces are available?
