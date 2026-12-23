# Research 39 — Cross-Owner Claim Lineage, Epistemic Status Continuity & Research Object Interoperability

**Consumer:** AL-AR04-340  
**Status:** architecture-grounding sources; no claim that a general provenance standard proves semantic truth.  
**Purpose:** ground a read-only audit of continuity across owner-produced evidence, assessment, synthesis, derived-insight and answer artifacts.

## 1. Research and standards

### R39.01 — Provenance as entities, activities and agents

**Source:** W3C. *PROV-DM: The PROV Data Model*. W3C Recommendation, 30 April 2013.  
https://www.w3.org/TR/prov-dm/

**Finding:** PROV-DM models provenance through entities, activities and agents and relations including usage, generation, derivation, attribution, association and delegation. It distinguishes an entity (a thing with fixed aspects) from an activity that uses or generates entities.

**Engineering implication:** a cross-owner handoff should preserve which artifact was used, which activity produced a derived artifact, and which responsible owner/system performed the activity. A simple list of source IDs cannot represent all these distinctions.

**Limit:** PROV-DM is a provenance data model, not a proof of source authenticity, semantic entailment, scientific validity or correctness of a claim.

### R39.02 — Provenance constraints and valid relations

**Source:** W3C. *Constraints of the PROV Data Model*. W3C Recommendation, 30 April 2013.  
https://www.w3.org/TR/prov-constraints/

**Finding:** PROV constraints define validity conditions over provenance descriptions, including typing, ordering and relations among entities, activities and agents.

**Engineering implication:** an audit can test whether owner-declared lineage relations are structurally and temporally coherent, whether required endpoints exist, and whether a claimed derivation has a declared generating activity and inputs.

**Limit:** conformance to provenance constraints does not establish that the asserted derivation actually occurred unless the underlying records and attestations are trusted and independently checked.

### R39.03 — FAIR principles and machine-actionable reuse

**Source:** Wilkinson, M. D., Dumontier, M., Aalbersberg, I. J. J., et al. (2016). “The FAIR Guiding Principles for scientific data management and stewardship.” *Scientific Data*, 3, 160018. DOI: https://doi.org/10.1038/sdata.2016.18.  
https://www.nature.com/articles/sdata201618

**Finding:** FAIR principles emphasize Findability, Accessibility, Interoperability and Reusability of research data, including machine-actionable use and reuse.

**Engineering implication:** owner handoffs require stable identifiers, accessible metadata, explicit vocabularies/types and sufficient context for downstream consumers to interpret an artifact without guessing.

**Limit:** FAIR is a set of guiding principles, not a universal schema, semantic validation algorithm or guarantee of data quality/truth.

### R39.04 — Research Object Crate as a portable metadata description

**Source:** Sefton, P., Ó Carragáin, E., Soiland-Reyes, S. (eds.). *RO-Crate Metadata Specification 1.1*. Recommendation, 26 April 2023. DOI: https://doi.org/10.5281/zenodo.7867028.  
Specification: https://w3id.org/ro/crate/1.1  
Introduction: https://www.researchobject.org/ro-crate/specification/1.1/introduction.html  
Metadata: https://www.researchobject.org/ro-crate/specification/1.1/metadata.html

**Finding:** RO-Crate uses JSON-LD and linked-data principles to describe a research object, its data entities and contextual entities. It supports metadata about creators, software, equipment, workflows, licenses, provenance and related resources.

**Engineering implication:** evidence and analysis artifacts can be exchanged with a machine-readable description of content, context and provenance, while preserving references to externally owned resources.

**Limit:** RO-Crate metadata is not necessarily a complete file inventory and does not by itself provide all fixity guarantees. It is not a mandate for IThink to introduce JSON-LD, a crate archive or another storage system.

### R39.05 — PROV-O provides reusable provenance vocabulary

**Source:** W3C. *PROV-O: The PROV Ontology*. W3C Recommendation, 30 April 2013.  
https://www.w3.org/TR/prov-o/

**Finding:** PROV-O provides ontology terms for Entity, Activity, Agent and qualified relations, allowing provenance statements to be expressed in a reusable form.

**Engineering implication:** the audit should distinguish source artifact, transformation activity, responsible owner and qualified relation (e.g. used, generated, derived, attributed) rather than flattening every link into a generic “supports” edge.

**Limit:** adopting PROV terms does not make domain-specific claim semantics interoperable automatically; IThink must map its own typed contracts explicitly.

## 2. Cross-source synthesis for AL-340

1. An artifact identity and the activity that generated it are different facts.
2. Source usage, derivation, generation, attribution and responsibility are different relations.
3. Structural provenance validity does not prove semantic entailment or truth.
4. Machine-actionable reuse needs stable identifiers, declared types, accessible metadata and explicit context.
5. A downstream consumer must not infer missing owner fields or silently reinterpret unknown relation types.
6. Claim wording, scope, units, modality, temporal qualifiers and epistemic status must remain traceable across transformations.
7. Every cross-owner transformation must declare its input artifact versions and output artifact identity.
8. A derived artifact must not be presented as the original source or as a canonical fact.
9. An owner handoff receipt proves only the declared handoff contract under its trust boundary; it does not prove scientific validity.
10. A successful end-to-end lineage audit is bounded by the records, adapters, scopes and attestations actually inspected.

## 3. Distinctions AL-340 must preserve

| Distinction | Correct treatment | Invalid shortcut |
|---|---|---|
| Entity vs activity | Artifact vs transformation | Treat both as one record |
| Usage vs derivation | Input consumed vs output derived | Generic source link |
| Attribution vs association | Responsibility for artifact vs participation in activity | Same “owner” field |
| Structural validity vs truth | Valid lineage shape vs valid claim | Valid graph means true |
| Exact source ref vs citation text | Canonical owner/type/ID/revision | Textual label is identity |
| Claim support vs derivation | Evidence supports claim vs artifact produced from input | All links mean “supports” |
| Epistemic status vs lifecycle status | Evidence meaning vs record lifecycle | ACTIVE means verified |
| Transformation vs approval | Processing vs authorization | Produced output is approved |
| Reuse vs promotion | Consumer reuse vs canonical admission | Handoff implies memory write |
| Missing vs negative | Unknown/unavailable vs refutation | No record means false |

## 4. Evidence limitations

- These standards define provenance/interoperability concepts, not IThink-specific contracts.
- Provenance correctness depends on the accuracy and trustworthiness of source declarations and independent verification.
- Stable IDs and digests establish identity/integrity under defined assumptions, not truth.
- Machine-readable metadata can still be incomplete, semantically ambiguous or incorrect.
- FAIR and RO-Crate are design guidance and interoperability standards, not mandatory IThink storage formats.
- AL-340 is a read-only continuity audit. It does not create an evidence graph, provenance store, claim registry, answer generator or canonical record.

## 5. References

- W3C PROV-DM: https://www.w3.org/TR/prov-dm/
- W3C PROV Constraints: https://www.w3.org/TR/prov-constraints/
- W3C PROV-O: https://www.w3.org/TR/prov-o/
- Wilkinson et al. (2016): https://doi.org/10.1038/sdata.2016.18
- RO-Crate 1.1: https://doi.org/10.5281/zenodo.7867028
