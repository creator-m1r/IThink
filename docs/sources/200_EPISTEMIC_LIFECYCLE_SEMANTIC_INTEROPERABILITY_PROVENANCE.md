# Research 200 — Semantic interoperability, ontology alignment, provenance and constraint validation

**Purpose:** support AL-AR04-612's narrow cross-owner lifecycle correspondence contract. These standards provide representation and mapping principles; they do not supply IThink's owner-specific lifecycle semantics or authorize cross-owner state transitions.

## 1. Findings relevant to the architecture

1. SKOS distinguishes mapping relations such as exactMatch, closeMatch, broadMatch, narrowMatch and relatedMatch. These relations are not interchangeable. In particular, closeMatch and hierarchical mapping relations are not generally transitive. A cross-owner lifecycle mapping must therefore carry relation type, direction, intended use and composition rules instead of treating all correspondences as equivalence.
2. OWL 2 distinguishes class equivalence, subclass relations and disjointness. Semantic equivalence is stronger than shared labels or structural similarity. If two lifecycle states have different object types or different conditions, class equivalence is not justified merely because both are named "accepted".
3. PROV-DM models entities, activities, agents, derivations, bundles and collections. Its revision model treats a revised artifact as a new entity linked to its predecessor, supporting preservation of historical versions and the activities/agents responsible for change.
4. The PROV Primer explains that documents in different versions are distinct entities and that revision activities use prior versions and generate new ones. This supports a non-destructive transition lineage rather than silent replacement.
5. SHACL provides a graph constraint language for validating RDF data graphs against shapes graphs. It is relevant as a possible future validation mechanism for structural conformance, but a shape pass cannot prove that a lifecycle mapping is scientifically or institutionally correct.
6. A mapping relation is a statement with provenance and scope, not an authority grant. A mapping can be correct for search/retrieval but insufficient for state translation, policy execution or canonical publication.
7. Lifecycle state and lifecycle event must remain distinct. A current-state label alone does not explain who changed it, under which policy, based on what evidence, or when the change became effective.
8. Semantic interoperability requires preservation of object type and context. Epistemic status, evidence appraisal, certificate validity, memory retention, proposal workflow, contradiction state and revision-coordination status are separate dimensions.
9. Mapping coverage is not semantic completeness. Unknown or unrecognized terms and missing owner schemas must remain visible and block automatic conversion.
10. Historical interpretation depends on the exact vocabulary, mapping and policy versions that were available at the time. A new crosswalk must not silently rewrite prior decisions.

## 2. External standards and references

1. W3C (2009). *SKOS Simple Knowledge Organization System Reference*, especially mapping properties and transitivity. https://www.w3.org/TR/skos-reference/
2. W3C (2009). *SKOS Simple Knowledge Organization System Primer*, concept scheme alignment. https://www.w3.org/TR/skos-primer/
3. W3C (2012). *OWL 2 Web Ontology Language Structural Specification and Functional-Style Syntax (Second Edition)*, equivalent classes, subclass and disjointness axioms. https://www.w3.org/TR/owl2-syntax/
4. W3C (2013). *PROV-DM: The PROV Data Model*, entities, activities, derivations, agents, bundles and collections. https://www.w3.org/TR/prov-dm/
5. W3C (2013). *PROV-O: The PROV Ontology*. https://www.w3.org/TR/prov-o/
6. W3C (2013). *PROV Model Primer*, versioning, revision and derivation examples. https://www.w3.org/TR/prov-primer/
7. W3C (2013). *PROV-CONSTRAINTS: The PROV Constraints*. https://www.w3.org/TR/prov-constraints/
8. W3C (2017). *Shapes Constraint Language (SHACL)*, graph validation model. https://www.w3.org/TR/shacl/
9. W3C (2013). *PROV-N: The Provenance Notation*, human-readable provenance serialization. https://www.w3.org/TR/prov-n/
10. W3C (2014). *RDF 1.1 Concepts and Abstract Syntax*, graph and dataset model. https://www.w3.org/TR/rdf11-concepts/

## 3. Repository documents audited

- AL-435: epistemic states, ClaimRevision, EpistemicAssessment, owner-governed state assignment and cross-owner interfaces.
- AL-538: Memory Lifecycle Record, memory lifecycle states, consolidation, revalidation, supersession, retention, archive, access restriction and authorized deletion.
- AL-520: Result Records, Evidence Synthesis Dossier, Knowledge Consolidation Proposal and owner-approved epistemic update.
- AL-521: contradiction episode, scoped four-valued evidence profiles, resolution outcomes and canonical-owner transitions.
- AL-562: knowledge revision, conflict alternatives, epistemic consistency and historical preservation.
- AL-566: ClaimLifecycle, separate KnowledgeCertificate status, evidence evaluation, lifecycle assignment, drift and canonical handoff.
- AL-600: owner snapshots, revision impact, competing branches, temporal validity, owner receipts and historical reconstruction.
- AL-595: temporal semantics and historical/current knowledge distinction.
- AL-512: claim/evidence qualification and reality correspondence.
- AL-050/182/183: canonical provenance and immutable lineage.

## 4. Limits

SKOS/OWL mappings do not determine the domain semantics of IThink's lifecycle terms. PROV does not decide truth or authority. SHACL validates declared structural constraints, not the scientific correctness of a mapping. The cited standards do not justify merging epistemic, evidence, certificate, memory and workflow states into one ontology class or one state machine. Domain owners must approve any mapping used for a consequential consumer.
