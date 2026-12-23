# Research 234 — System-Level Hazard Interaction, Common-Cause Failure and Cumulative Safety Assurance

## 1. Purpose and evidence limits

This research set informs AL-642's read-only assurance boundary. It does not certify IThink, establish a complete hazard inventory, calculate a system failure probability or prescribe one universal safety method. Methods must be selected by the domain's competent safety owners and applied to the exact system, operating envelope and applicable standards.

## 2. Sources

1. **Nancy Leveson, STPA Handbook (MIT-STAMP-001).** https://psas.mit.edu/get_file.php?name=STPA_Handbook.pdf — System-Theoretic Process Analysis considers unsafe interactions among system components, including cases where components have not failed; supports system-level constraints, control structure, unsafe control actions and loss scenarios.
2. **MIT Partnership for Systems Approaches to Safety and Security — STAMP Materials.** https://psas.mit.edu/handbooks — Official handbook collection and context for STPA/CAST, safety-guided design and integrating safety analysis into system engineering.
3. **ICAO, Safety Risk Management Methodology: STPA.** https://www.icao.int/sites/default/files/SMI/TrainingDocs/Chapter%202%20Safety%20Management%20Fundamentals/2.6-05-SRM-Methodology-STPA.pdf — Explains system-level hazards, unsafe interactions and emergent safety properties in complex human/technical systems.
4. **NASA, Fault Tree Handbook with Aerospace Applications, Version 1.1.** https://s3vi.ndc.nasa.gov/ssri-kb/static/resources/Fault%20Tree%20Handbook_NASA.pdf — Fault-tree structure, dependent events and common-cause failure analysis; demonstrates why event definitions and dependencies affect the analysis.
5. **International Electrotechnical Commission, Functional Safety FAQ (IEC 61508 explained).** https://www.iec.ch/functional-safety/faq — Hazard analysis, safety-function requirements, integrity requirements and application-specific allocation; the standard does not prescribe one universal set of requirements for every system.
6. **STAMP Institute, STPA Primer.** https://stamp-institute.org/stpa-primer/ — Unsafe interactions, control actions, feedback, loss scenarios and system constraints; reinforces analysis of interactions rather than component failure alone.
7. **JCGM 100:2008, Guide to the Expression of Uncertainty in Measurement.** https://www.bipm.org/en/committees/jc/jcgm/publications — Uncertainty evaluation and correlation considerations; relevant to avoiding unsupported independence assumptions when evidence or measurements share influences.
8. **NIST AI Risk Management Framework 1.0.** https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.100-1.pdf — Systematic measurement, monitoring, documentation and management of AI risks and trustworthiness characteristics; supports evidence-bounded and lifecycle-aware assurance.

## 3. Synthesis for AL-642

- Safety is a system property that can be lost through interactions even when individual components function as designed.
- Atomic requirement closure and component reliability are not sufficient to establish system-level safety.
- Common-cause and dependent failures require explicit treatment; apparent redundancy can share inputs, infrastructure, assumptions or maintenance paths.
- Unsafe control actions can be absent, incorrect, mistimed, out of sequence or applied for an unsafe duration.
- Temporal overlap, cascading paths and interacting human/technical processes must remain visible.
- Safety-function and integrity requirements depend on the hazard analysis and application context; AL-642 must not assign universal SIL values or certify compliance.
- Correlated measurements and shared influences prevent naive independence assumptions; uncertainty and source dependence remain explicit.
- Risk evidence, assumptions, exclusions, residual risk and owner acceptance must remain traceable and configuration-specific.

## 4. Limitations

STPA, fault-tree analysis, IEC 61508 and NIST AI RMF have different scopes and assumptions. They are references for evidence discipline and systems-level reasoning, not interchangeable procedures. AL-642 is a documentary cross-owner assurance contract and is not itself an STPA study, fault-tree analysis, certification or operational safety assessment.
