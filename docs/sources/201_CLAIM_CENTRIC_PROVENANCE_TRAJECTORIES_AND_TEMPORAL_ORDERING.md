# Research 201 — Claim-centric provenance trajectories, derivation history and temporal ordering

**Purpose:** provide standards grounding for AL-613's read-only claim-centric projection. These references do not establish IThink-specific owner semantics, truth, causality or completeness.

## 1. Findings

1. W3C PROV-DM separates entities, activities, agents, usage, generation, derivation, attribution and responsibility. This provides a standards-based vocabulary for linking claim revisions, source records, transformations, responsible actors and decisions without flattening them into one event type.
2. PROV-DM defines revision as a kind of derivation in which a resulting entity is a revised version of an original. A trajectory must still preserve the exact revision assertion and cannot infer semantic equivalence or universal supersession from it.
3. PROV Primer explains that distinct document versions are distinct entities, activities use prior entities and generate new entities, and event times may be attached to provenance. This supports a non-destructive history of claim and evidence artifacts.
4. PROV-CONSTRAINTS provides validity constraints and permitted inferences for provenance descriptions. A structurally valid provenance graph is not proof that its assertions are true or causally sufficient.
5. PROV-N offers a human-readable notation for provenance assertions; useful as a possible interchange/review representation, not as a required implementation format.
6. OWL-Time models temporal entities, instants, intervals, durations and qualitative temporal relations such as before, meets, overlaps and during. This supports partial ordering and interval semantics rather than forcing every event into a single timestamp-sorted list.
7. OWL-Time's interval relations do not establish causal influence. Temporal precedence remains distinct from provenance, derivation and causal claims.
8. A claim-centric trajectory is a read-only projection across owner-native records. It must not replace canonical provenance stores, evidence synthesis, contradiction management, memory lifecycle, revision coordination or execution tracing.
9. Historical "what happened" and historical "what was available to the system" are different queries. Publication, acquisition, assessment, decision and record times must remain distinct.
10. A readable explanation must preserve clause-level traceability, missingness and access limits; narrative coherence is not a substitute for source coverage.

## 2. External standards and references

1. W3C (2013). *PROV-DM: The PROV Data Model*, entities, activities, derivations, revision, usage, generation and agents. https://www.w3.org/TR/prov-dm/
2. W3C (2013). *PROV Model Primer*, versioning, derivation, activities and time. https://www.w3.org/TR/prov-primer/
3. W3C (2013). *PROV-CONSTRAINTS: The PROV Constraints*, validity and permitted inference. https://www.w3.org/TR/prov-constraints/
4. W3C (2013). *PROV-N: The Provenance Notation*, human-readable provenance serialization. https://www.w3.org/TR/prov-n/
5. W3C (2013). *PROV-O: The PROV Ontology*. https://www.w3.org/TR/prov-o/
6. W3C (2017). *Time Ontology in OWL (OWL-Time)*, temporal entities, intervals, instants, durations and temporal relations. https://www.w3.org/TR/owl-time/
7. W3C (2020). *Extensions to the OWL-Time Ontology — entity relations*, additional temporal relations. https://www.w3.org/TR/vocab-owl-time-rel/
8. W3C (2014). *RDF 1.1 Concepts and Abstract Syntax*, graph and dataset model. https://www.w3.org/TR/rdf11-concepts/
9. W3C (2017). *Shapes Constraint Language (SHACL)*, validation of RDF graphs against declared shapes. https://www.w3.org/TR/shacl/
10. W3C (2013). *PROV Overview*, overview of the provenance family and component relationships. https://www.w3.org/TR/prov-overview/

## 3. Repository ownership audit

- AL-435: canonical epistemic claims, ClaimRevision, EpistemicAssessment and epistemic-state coordination.
- AL-600.35: point-in-time historical reconstruction of revision coordination cases.
- AL-600.37: end-to-end revision trace and final-disposition explanation.
- AL-144: execution episodes/events, value lineage, decision records, causal computation, slicing, replay and explanation claims.
- AL-612: cross-owner lifecycle semantic correspondence and native-axis preservation.
- AL-050/182/183: canonical source/event provenance.
- AL-520: evidence synthesis and Result Records.
- AL-521: contradiction episodes and scoped resolution.
- AL-538: memory lifecycle, retention and authorized deletion.
- AL-566: scientific claim appraisal and certificate lifecycle.
- AL-595: temporal semantics.
- AL-601: uncertainty semantics.
- AL-611: scientific disagreement handoff.

## 4. Limits

PROV records provenance assertions; it does not prove source truth or causal sufficiency. OWL-Time describes temporal relations; it does not infer causation. SHACL validates declared graph shapes; it cannot certify semantic correctness, evidence quality or completeness. AL-613's projection cannot claim that a missing record never existed or that the visible trajectory is the complete history unless canonical owners provide coverage evidence.
