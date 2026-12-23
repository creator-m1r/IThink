# Research 203 — Context propagation, operation-scoped provenance and consumer lineage

**Associated architecture:** AL-AR04-615 — Reasoning Input Binding and Context Drift Containment.  
**Research boundary:** These sources inform context propagation, provenance and operation lineage. They do not establish that IThink's proposed RIB contract is empirically validated, nor do they provide cognitive truth or reasoning correctness.

## Sources

1. **W3C Trace Context Recommendation.** Standardized propagation of trace context across service boundaries; useful for correlation continuity, not for semantic or evidential authority. https://www.w3.org/TR/trace-context/
2. **OpenTelemetry — Context Propagation.** Context injection/extraction and causal correlation across execution boundaries. https://opentelemetry.io/docs/concepts/context-propagation/
3. **OpenTelemetry — Trace API and Data Model.** Distinguishes execution context, spans, links and trace relationships; supports the separation of telemetry lineage from cognitive evidence. https://opentelemetry.io/docs/specs/otel/trace/api/
4. **W3C PROV-DM.** Entity, activity and agent relations for representing provenance and derivation. https://www.w3.org/TR/prov-dm/
5. **W3C PROV-O.** OWL ontology for interoperable provenance descriptions. https://www.w3.org/TR/prov-o/
6. **W3C PROV Constraints.** Constraints on valid provenance expressions; informs structural integrity checks while not proving source truth. https://www.w3.org/TR/prov-constraints/
7. **OpenLineage Specification.** Run/job/dataset lineage facets and extensible metadata for operation-scoped lineage. https://openlineage.io/spec/.
8. **CloudEvents Specification.** Event identity, source and context attributes for interoperable event envelopes; event metadata remains distinct from domain truth. https://github.com/cloudevents/spec.
9. **W3C JSON-LD 1.1.** Context-aware linked-data serialization and explicit processing model; useful for preserving identifier and vocabulary scope across representations. https://www.w3.org/TR/json-ld11/
10. **W3C Web Annotation Data Model.** Target/source selectors and annotation provenance for exact resource-span binding. https://www.w3.org/TR/annotation-model/

## Synthesis and limitations

Trace Context and OpenTelemetry provide transport/correlation patterns. Their identifiers can help correlate internal procedure execution but do not define what a proposition means, whether a source is admissible, or whether a conclusion follows. PROV-DM/PROV-O provide provenance relations and derivation structure, but provenance is not truth. OpenLineage offers a useful model for linking runs and inputs/outputs, yet its data-engineering semantics must not be copied as cognitive semantics. CloudEvents provides envelope identity/context patterns but does not guarantee delivery, ordering or truth. JSON-LD and Web Annotation support scoped identifiers and exact target references, but do not resolve identity or authorize use by themselves.

AL-615 therefore adapts only structural ideas: exact operation identity, immutable input references, explicit context propagation, derivation lineage, source-span binding and separate event/context metadata. It adds domain-specific safeguards for one Cognitive Identity, canonical owner authority, epistemic roles, access purpose, late-arriving information, branch isolation and context drift. Those safeguards are IThink design requirements, not claims made by the cited standards.
