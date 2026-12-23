# Research 96 — Sensor Self-Diagnostics, Diagnostic Coverage, Proof Testing & Latent Faults

**Purpose:** scientific and standards grounding for AL-AR04-397.  
**Status:** curated research dossier. This material is not a safety certification or substitute for licensed normative standards.

## 1. IEC 61508 — Functional safety of E/E/PE safety-related systems

International Electrotechnical Commission, IEC 61508 series.
- IEC overview and scope: https://www.iec.ch/functional-safety/faq
- IEC 61508-2:2010 (reference text): https://citationregulator.vofoxsolutions.com/iec/105
- IEC 61508-4:2010 definitions: https://citationregulator.vofoxsolutions.com/iec/107

Relevant concepts:
- Diagnostic coverage is defined with respect to detected dangerous failure rates divided by total dangerous failure rates, not a fraction of passed test cases.
- Coverage analysis requires failure-mode/effect analysis and identification of which failure modes each diagnostic detects.
- Diagnostic tests may be continuous or periodic.
- A detected dangerous fault requires an application-specified reaction, such as a safe state or isolation, under the relevant safety requirements.

**AL-397 implication:** preserve failure-mode denominator, rate basis, assumptions, test interval and reaction evidence. AL-397 does not calculate unsupported percentages or define the reaction.

## 2. ISO 13849-1:2023 — Diagnostic coverage for machinery control systems

- https://citationregulator.vofoxsolutions.com/iso/35

The standard relates diagnostic coverage to dangerous failure rates and points to FMEA or equivalent methods for considering relevant faults/failure modes.

**AL-397 implication:** coverage belongs to a defined component/subsystem and application context. Generic manufacturer percentages should not be transferred without a matching failure-mode analysis.

## 3. ISO 26262-5 — Latent fault detection evidence

- https://szilassy.eu/R8/content/referredDocs/standards/ISO_26262-5.pdf#page=20

The cited section discusses evidence of diagnostic effectiveness for latent faults, detection/notification within a relevant interval, and evaluation of latent-fault diagnostic coverage. It also notes that diagnostic test interval plus reaction time must be considered against the relevant detection interval.

**AL-397 implication:** a test may be technically capable of detecting a fault yet still be too infrequent or too slow to support the required application claim. The applicable deadline must come from the responsible safety owner.

## 4. Proof testing and online diagnostics

- https://www.gt-engineering.it/en/insights/process-safety-processi-gt-engineering/proof-test-diagnostic-coverage/
- https://usa.samsongroup.com/document/w02390en.pdf

These engineering references distinguish online diagnostic coverage from proof tests intended to reveal hidden failures that automatic diagnostics do not detect. They emphasize application-specific failure modes and test procedures.

**AL-397 implication:** self-test and proof-test evidence remain separate. A passed BIST cannot silently substitute for an overdue proof test.

## 5. Built-in self-test limitations and sensor validation

*Measurement validation via expected uncertainty*:
- https://www.sciencedirect.com/science/article/abs/pii/S0263224100000658

The work discusses discrete device-specific BIST, diagnostic error and finite fault coverage: tests detect only a subset of possible sensor failure modes, and results may not remain valid between test times.

**AL-397 implication:** a test pass is scoped to its exact test, failure set, execution time and preconditions. Diagnostic blind spots and uncertainty remain explicit.

## 6. The self-validating sensor: rationale, definitions and examples

- https://www.researchgate.net/publication/236848225_The_self-validating_sensor_rationale_definitions_and_examples

Describes sensor self-diagnosis using internal signals, device-specific tests and transducer stimulation, distinguishing internal sensor knowledge from external monitoring of measurement behavior.

**AL-397 implication:** internal diagnostics may reveal otherwise inaccessible device states, but do not automatically validate external process coupling, optical/acoustic paths or the entire measurement chain.

## 7. Diagnostic coverage and fault-detection mechanisms

IEC 61508-2 Annex C material describes comparison checks, built-in test routines, external stimuli and continuous analogue monitoring as possible diagnostic techniques, while requiring analysis of the failure modes actually detected.

- https://citationregulator.vofoxsolutions.com/iec/105
- https://fliphtml5.com/agpqk/zvgo/IEC-61508-2/67/

**AL-397 implication:** classify each diagnostic by the physical/electrical/software path it exercises. A test of memory or communication is not evidence that the transducer responds correctly.

## 8. Sensor fault diagnosis: redundancy and analytical residuals

*Toward Reliable and Intelligent Sensor Systems: A Comprehensive Study of Fault Diagnosis and Mitigation*:
- https://xplorestaging.ieee.org/document/11134104

Discusses hardware redundancy and analytical redundancy as distinct sensor fault diagnosis approaches, including the limitations of replacing a failed reading with interpolation or model-derived estimates.

**AL-397 implication:** redundant measurements and model-based residuals have different independence assumptions and cannot be collapsed into one generic self-test.

## 9. Supporting reliability theory

Rausand & Høyland, *System Reliability Theory: Models, Statistical Methods, and Applications* (2004):
- https://ru.djvu.online/file/DJ7fyQusQ7kIb

Discusses diagnostic self-testing, function testing and latent failure modes. Diagnostic self-testing cannot reveal every failure mode; periodic function tests may be needed to expose hidden failures.

**AL-397 implication:** test completeness and fault detectability are different. A test system must disclose residual undetected failure modes.

## 10. Synthesis: supported principles and unsupported claims

Supported as design motivations:
- diagnostic coverage is tied to explicit failure modes and a defined denominator;
- BIST and online diagnostics have finite scope;
- proof tests and online diagnostics cover different failure sets;
- test interval and reaction latency affect latent-fault exposure;
- internal self-test may not exercise the external physical sensing path;
- redundancy can be defeated by shared causes;
- diagnostic detection, alarm delivery and containment are separate events.

Not established:
- any universal diagnostic coverage percentage for all sensors;
- that every self-test pass proves a channel is fault-free;
- that redundant sensors are independent;
- that a generic vendor coverage claim applies to a particular installation;
- that AL-397 certifies any safety standard or determines a safe operating state.

## 11. Open research questions

1. How should a general cognitive architecture represent sensor self-diagnostics whose test stimulus bypasses part of the external measurement chain?
2. How can diagnostic coverage be expressed when failure-rate estimates are unavailable but a qualitative fault-mode matrix exists?
3. How should latent intermittent faults be represented when proof tests are sparse and online diagnostics are incomplete?
4. How can common-cause dependencies between sensors, references, firmware, power and calibration be represented without false independence?
5. How should a cognitive system propagate a later-discovered latent fault to affected historical claims without rewriting immutable observations?
6. How can diagnostic tests that perturb sensor/process state be audited without the audit itself initiating unsafe tests?
