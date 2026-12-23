# Research 131 — Multimodal Perception, Sensor Fusion and Observation Provenance

**Prepared:** 2026-12-23  
**Purpose:** standards and technical grounding for AL-AR04-432.  
**Status:** curated public references; no claim of standards conformance or implementation.

## 1. OGC SensorThings API 2.0 — Observation and sensor interoperability
- https://docs.ogc.org/is/23-019/23-019.html
- Published 2026-11-04. The standard defines a data model and HTTP/MQTT bindings for interoperable sensing and time-series observations. Its observation model includes phenomenon time, result time, feature of interest, observed property and observer. The 2.0 announcement highlights contextual metadata useful for evaluating agent reasoning.
- **AL-432 implication:** observation records should preserve the observed property, feature, observer, time semantics and contextual metadata instead of storing an unqualified value.
- **Limit:** SensorThings is an interoperability data model/API, not a perception algorithm or sensor-fusion truth oracle.

## 2. OGC SensorThings API — Official overview
- https://www.ogc.org/standards/sensorthings/
- Provides an open, geospatially enabled way to connect heterogeneous IoT devices, data and applications; Part 1 Sensing manages observations and sensor metadata.
- **AL-432 implication:** design adapter boundaries so heterogeneous sensors can be normalized without losing their native identity and metadata.

## 3. W3C PROV-O — The PROV Ontology
- https://www.w3.org/TR/prov-o/
- W3C Recommendation for expressing provenance using entities, activities, agents and relationships, with extension points for domain-specific provenance.
- **AL-432 implication:** raw observations, transformations, model outputs and responsible agents can be linked in a machine-processable lineage graph.
- **Limit:** provenance records explain origin and derivation; they do not prove that the originating observation is accurate.

## 4. W3C PROV-DM — The PROV Data Model
- https://www.w3.org/TR/prov-dm/
- Defines core provenance structures for entities, activities and agents, with derivation and responsibility relationships.
- **AL-432 implication:** represent transformation activities and derived perceptual artifacts explicitly; support backward and forward provenance queries.

## 5. W3C Web of Things — Thing Description 1.1
- https://www.w3.org/TR/wot-thing-description/
- W3C Recommendation (2023) defining a machine-readable description of a physical or virtual Thing, its metadata, interaction affordances, data schemas, security definitions and links.
- **AL-432 implication:** sensor adapters can use typed device descriptions and declared data schemas rather than relying on undocumented device-specific assumptions.
- **Limit:** a device description is not proof of sensor calibration, data integrity or device trustworthiness.

## 6. ISO 19156:2023 / OGC Observations, Measurements and Samples
- https://www.iso.org/standard/80695.html
- OGC/ISO observation model underpinning SensorThings. It provides concepts for observations, measurements, samples, observed properties, features of interest and procedures.
- **AL-432 implication:** distinguish the act of observing, the procedure/observer, the feature observed and the resulting value.

## 7. NIST — Sensor and measurement assurance context
- https://www.nist.gov/pml
- NIST's Physical Measurement Laboratory provides metrology resources on measurement traceability, calibration and uncertainty.
- **AL-432 implication:** measurement quality requires calibration history, reference standards, uncertainty and conditions, not only a sensor confidence score.
- **Limit:** calibration traceability does not remove all environmental, model or sampling uncertainty.

## 8. Research synthesis and non-claims

1. Observation data should preserve observer, observed property, feature of interest, event/result time and context.
2. Provenance is a graph of entities, activities and agents; lineage is essential for explaining derived perceptual claims.
3. Sensor descriptions and interface schemas improve interoperability but do not establish device accuracy.
4. Calibration, clock synchronization and spatial registration are first-class sources of uncertainty.
5. Multimodal fusion must account for correlated errors and preserve disagreement.
6. Unknown and out-of-domain observations are necessary to avoid forced false classifications.
7. Human annotations are evidence with context and disagreement, not automatic ground truth.
8. Perception systems need privacy, consent, purpose and retention controls alongside technical quality.

## 9. Non-claims

- No claim that SensorThings API 2.0 implements perception or fusion.
- No claim that PROV provenance proves observation truth.
- No claim that a device description proves calibration or security.
- No claim that repeated correlated sensors constitute independent confirmation.
- No claim that benchmark performance guarantees deployment-domain reliability.
- No claim that AL-432 is implemented, benchmarked, certified or independently validated.
