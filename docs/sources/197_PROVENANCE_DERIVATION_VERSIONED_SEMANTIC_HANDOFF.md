# Research 197 — Provenance, derivation and versioned semantic handoff

**Purpose:** support the AL-AR04-609 interface design for carrying exact source, activity, agent, derivation, revision and interpretation references between semantic interpretation and contradiction-intake owners. This dossier does not define an IThink provenance store or decide the truth of claims.

## 1. Findings

1. W3C PROV-DM distinguishes entities, activities, agents, derivations, responsibility and bundles. It provides a domain-agnostic vocabulary for describing how outputs were produced and which inputs influenced them.
2. PROV-O gives an OWL ontology for the PROV model. Its Entity/Activity/Agent distinction helps preserve the difference between a source artifact, an interpretation/normalization process and an accountable actor or software component.
3. PROV Primer explains that a revised document is a new entity related to its prior version, rather than an overwritten record. This supports immutable, revision-pinned handoff packages.
4. PROV derivation is not equivalent to co-occurrence. A generated entity is derived from another when its existence/content/characteristics are at least partly due to the prior entity. A shared source alone does not establish two outputs as independent.
5. Provenance can support quality and trust assessments, but provenance completeness is not semantic correctness. AL-609 therefore transports provenance references while AL-512 and AL-521 retain their own assessment authority.
6. Provenance of provenance (bundles) is relevant when an interpretation is assembled from multiple owner receipts, mappings and transformations. The handoff must identify which receipts and resource versions were used.
7. The distinction between transport success and owner acceptance is an application-level protocol requirement; PROV does not itself define AL-521's intake workflow or contradiction semantics.
8. SHACL can validate RDF graph shapes and constraints when a future implementation chooses RDF representations; shape conformance does not prove that a claim is true or that two assertions are comparable.

## 2. External standards sources

1. W3C. *PROV-DM: The PROV Data Model*. https://www.w3.org/TR/prov-dm/
2. W3C. *PROV-O: The PROV Ontology*. https://www.w3.org/TR/prov-o/
3. W3C. *PROV Model Primer*. https://www.w3.org/TR/prov-primer/
4. W3C. *PROV-CONSTRAINTS: Constraints of the PROV Data Model*. https://www.w3.org/TR/prov-constraints/
5. W3C. *PROV-N: The Provenance Notation*. https://www.w3.org/TR/prov-n/
6. W3C. *PROV-Overview*. https://www.w3.org/TR/prov-overview/
7. W3C. *RDF 1.1 Concepts and Abstract Syntax*. https://www.w3.org/TR/rdf11-concepts/
8. W3C. *Shapes Constraint Language (SHACL)*. https://www.w3.org/TR/shacl/

## 3. IThink documents reviewed

- Unified Mind constitution and AL-AR04-073/074: single Cognitive Identity, shared Working State, Long-Term Memory and World Model.
- AL-AR04-597: semantic interpretation, lexical sense, contextual composition, discourse and reference.
- AL-AR04-608: interpretation revision continuity and downstream consumer revalidation.
- AL-AR04-521: canonical contradiction episode, normalized assertion envelope, comparability, contextual reconciliation and four-valued containment.
- AL-AR04-601: uncertainty preservation and cross-representation handoff.
- AL-AR04-602: verification-result semantics and receipts.
- AL-AR04-607: source-span attribution, quotation and derivation lineage.
- AL-050/182/183 and AL-512: canonical provenance and claim/evidence qualification.

## 4. Limits

PROV is a provenance model, not an epistemic logic or truth-maintenance system. SHACL checks graph shape, not truth. A complete derivation graph may still describe a false interpretation. This is a focused standards mapping, not a systematic literature review or empirical test campaign.
