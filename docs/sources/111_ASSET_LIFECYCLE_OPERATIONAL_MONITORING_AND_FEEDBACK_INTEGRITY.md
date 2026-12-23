# Research 111 — Asset Lifecycle, Operational Monitoring & Evidence Feedback Integrity

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-412.  
**Status:** official public records and guidance reviewed; verify licensed editions, contractual applicability, jurisdiction and competent authority before project adoption.

## 1. ISO/IEC/IEEE 15288:2023 — System life-cycle processes
- Official ISO record: https://www.iso.org/standard/81702.html
- IEC publication record: https://webstore.iec.ch/en/publication/85673
- IEEE Standards Association record: https://standards.ieee.org/ieee/15288/10424/
- Edition 2, published 2023-05-16; IEEE record marks it Active.
- Scope: common framework of process descriptions and terminology for the life cycle of systems, including conception, development, production, utilization, support and retirement; processes may be iterative, concurrent and recursive.
- It does not prescribe a specific life-cycle model, development methodology, modeling approach or technique.
- **AL-412 implication:** represent the asset's approved lifecycle model and actual event history. Do not impose a universal linear stage sequence.

## 2. ISO 55000:2024 — Asset management: vocabulary, overview and principles
- Official ISO record: https://www.iso.org/standard/83053.html
- Edition 2, published 2024-07.
- Scope: foundational vocabulary, overview and principles for asset management and the value realized from assets over their life cycles.
- **AL-412 implication:** preserve asset, organization, lifecycle and value context. This is management-system context, not a physical condition-diagnosis algorithm or maintenance prescription.

## 3. ISO 17359:2018 — Condition monitoring and diagnostics of machines
- Official ISO record: https://www.iso.org/standard/71194.html
- Edition 3, published 2018-01; ISO record says reviewed and confirmed in 2023, therefore this version remains current as of the source record.
- Scope: general guidelines for procedures to consider when establishing a machine condition-monitoring programme.
- **AL-412 implication:** condition monitoring needs an explicit programme, objectives, parameters and context. This source does not establish a universal sensor layout, threshold, diagnosis or remaining-life method.

## 4. NASA Systems Engineering Handbook — Technical Data Management
- NASA reference: https://www.nasa.gov/reference/6-6-technical-data-management/
- NASA describes technical data management across development, deployment, operations, support, retirement and retention. It emphasizes data identification/control, adequacy/protection, access/distribution, use analysis and future value.
- NASA configuration-management and technical-data-management guidance also emphasizes preserving product configuration identity and traceability through lifecycle changes.
- **AL-412 implication:** configuration history and technical data history must be linked, but the NASA handbook is context-specific guidance, not a universal statutory requirement.

## 5. Research conclusions and limitations

1. Lifecycle processes may be iterative, concurrent, recursive and tailored; no single stage ordering should be hard-coded.
2. Configuration history and technical data management are inseparable for reconstructing the state of an asset at a past time.
3. Condition monitoring is a programme with explicit objectives, parameters, baseline and limitations, not merely a stream of sensor values.
4. Anomaly, fault, degradation, failure, diagnosis and prognosis are different concepts.
5. A model-observation residual requires comparability checks and uncertainty; it does not identify root cause by itself.
6. Maintenance completion is not equivalent to verified technical success or authorized return to service.
7. Missing monitoring data and absence of alarm cannot be interpreted as proof of normal physical condition.
8. Historical evidence must remain available after modification, retirement and archive migration, subject to applicable retention rules.

## 6. Explicit non-claims

- No claim that these standards prescribe AL-412's exact 36 algorithms or 46 invariants.
- No universal lifecycle sequence or universal condition-monitoring threshold.
- No diagnosis, root-cause determination, prognostic calculation, remaining-life estimate or maintenance interval recommendation.
- No automatic repair approval, recommissioning, return-to-service or risk acceptance.
- No implementation or independent validation of AL-412 has been performed.
