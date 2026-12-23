# Research 104 — Manufacturing Process Planning, Resource Models, Digital Thread & Execution Readiness

**Purpose:** research grounding for AL-AR04-405.  
**Status:** public-source research dossier; limited abstracts and public guidance only. It does not reproduce licensed standards or replace a manufacturer's controlled process specifications, machine manuals, safety procedures or engineering authority.

## 1. ISO 14649-10:2004 — General process data
- Official ISO catalogue: https://www.iso.org/standard/40895.html
- Search references: turn389802search3, turn389802search13, turn389802search14.
- ISO describes common NC-machining process data, including workplans, workingsteps, NC functions, workpiece definition, feature catalogue and operation definition.
- The standard describes execution sequence structures and is not standalone: at least one technology-specific part is needed (for example milling or turning).
- **AL-405 implication:** route/operation sequence and technology-specific semantics must be explicit; a generic operation name does not prove process feasibility.

## 2. ISO/TS 14649-201:2011 — Machine-tool data for cutting processes
- Official ISO catalogue: https://www.iso.org/standard/60042.html
- Search references: turn389802search0, turn389802search8, turn389802search16.
- ISO describes technology-specific machine-tool data needed for manufacturing resource description, initially milling machines, machining centres, turning machines and multitasking machines.
- ISO lists applications including CNC programming, process planning, machining simulation, expected machining-time and machine-energy analysis, and evaluation of machine tools.
- Catalogue status states published; last reviewed/confirmed in 2021, while another catalogue life-cycle view reports review under way. Verify current edition/status with ISO before normative use.
- **AL-405 implication:** resource matching requires actual machine capability dimensions and configuration, not merely machine class/name. Scope is not universal to all manufacturing technologies.

## 3. ISO 23247 — Digital twin framework for manufacturing
- Part 1: https://www.iso.org/standard/75066.html
- Part 2: https://www.iso.org/standard/78743.html
- Part 5 (2026): https://www.iso.org/standard/87425.html
- Part 6 (2026): https://www.iso.org/standard/87426.html
- Search references: turn389802search5, turn389802search12, turn389802search1, turn389802search4, turn389802search2, turn389802search9.
- Part 1 gives general principles and requirements; Part 2 gives reference architecture and functional views.
- Part 5, published June 2026, addresses digital-thread connectivity/management across product lifecycle including design, planning, production and testing.
- Part 6, published July 2026, addresses integrated, unified and federated composition of manufacturing digital twins.
- The framework does not prescribe one universal data format or communication protocol.
- **AL-405 implication:** readiness may depend on federated evidence from product, machine, material, process, personnel and facility domains. Exact source snapshots and provenance must remain visible.

## 4. U.S. DoD Producibility and Manufacturability Guide (2024)
- Public PDF: https://www.cto.mil/wp-content/uploads/2024/06/DoD-Producibility-and-Manufacturability-2024.pdf
- Search reference: turn389802search60.
- The guide's process-planning discussion includes requirements analysis, raw-material selection, operation and sequence definition, machine-tool selection, tooling/jigs/fixtures/inspection equipment, machine conditions, floor layout, work instructions and manufacturing times.
- It also discusses identifying critical manufacturing processes/parameters and use of process-risk analysis during design.
- **AL-405 implication:** resource feasibility must cover the entire route and supporting resource chain, not just machine availability.
- **Applicability caution:** this is a U.S. defence-sector guide and is used only as a public engineering checklist; it is not a universal civilian manufacturing standard or an IThink authority source.

## 5. NIST Smart Manufacturing Systems Test Bed
- Official NIST page: https://www.nist.gov/laboratories/tools-instruments/smart-manufacturing-systems-sms-test-bed
- Search reference: turn389802search15.
- NIST describes a CAx environment including CAD, CAM, inspection, PDM and verification/validation, connected to a manufacturing lab with CNC milling/turning and inspection equipment. Data collection uses MTConnect.
- **AL-405 implication:** cross-domain data binding and evidence exchange between engineering, manufacturing and inspection are practical integration challenges. Site-specific schemas and adapters still require direct inspection.

## 6. Cross-source synthesis and domain-specific requirements

1. Workplan, workingstep and operation-sequence semantics must be explicit.
2. Operation-specific resource demands must be compared to actual resource instance data.
3. Machine capability evidence is configuration-dependent and can be stale after maintenance, retrofit, option change or control update.
4. Material lot, actual blank geometry, tool assembly, fixture and setup are separate evidence domains.
5. Program provenance includes postprocessor and target controller/machine configuration.
6. Simulation results are conditional on model boundary conditions and represented physical configuration.
7. Personnel competence, facility utilities and environment may be hard process prerequisites.
8. Inspection readiness depends on the measurement method and equipment, not merely on the existence of an inspection plan.
9. Statistical process capability and machine/resource compatibility are separate questions.
10. Shared resource concurrency and scheduling feasibility belong to planning/scheduling owners; AL-405 audits their receipts.
11. Readiness is a time-bounded snapshot; changed machine/material/personnel/facility state requires reassessment.
12. Hard safety, quality and regulatory constraints cannot be traded against soft objectives.

## 7. Explicit non-claims

- No universal process plan, machine capability, tooling or resource schema.
- No universal machining parameter recommendations.
- No assertion that a simulation proves physical safety or successful production.
- No assertion that catalog machine data proves current equipment condition.
- No production authorization, safety approval, operator qualification issuance, process capability certification or product acceptance.
- No claim that ISO 14649 covers all manufacturing technologies.
- No claim that ISO 23247 prescribes a specific adapter, data protocol or IThink implementation.
- No claim that the DoD guide is normative for civilian manufacturers.
