# Research 196 — Concept scheme mappings, semantic identity and provenance-aware revision continuity

**Purpose:** research basis for AL-AR04-608. The dossier supports cautious cross-scheme mapping, typed semantic relations, revision provenance and owner-bounded continuity. It does not define a universal ontology alignment algorithm or authorize IThink to merge concepts.

## 1. Findings translated into IThink constraints

1. SKOS distinguishes concepts from their lexical labels and places concepts within concept schemes. A scheme-specific concept URI provides a stable reference in that scheme; the URI itself does not prove that two different schemes' concepts are identical.
2. SKOS provides distinct mapping relations: `exactMatch`, `closeMatch`, `broadMatch`, `narrowMatch` and `relatedMatch`. Their semantics are not interchangeable. In particular, `closeMatch` is deliberately non-transitive to reduce compound mapping errors; `exactMatch` is transitive within the SKOS model. IThink must not generalize transitivity to other relation types or assert a mapping without an owner decision.
3. OWL's `sameAs` is a strong identity relation between individuals. It is not a generic similarity predicate for concept schemes. Equivalence of classes, properties and individuals are different semantic commitments and have different consequences.
4. Provenance models such as W3C PROV describe entities, activities, agents and derivations. They provide a basis for preserving which interpretation revision and resources were used to produce a downstream artifact; they do not decide whether the interpretation is correct.
5. Semantic interpretation and concept formation have different owners in IThink. AL-597 maps language and context to meaning structures; 00T-9 owns concept lifecycle; AL-113 owns canonical World Model; AL-600 coordinates dependency impact. AL-608 must remain a consumer-continuity boundary, not a second ontology or memory.
6. A downstream artifact can be historically correct relative to an earlier interpretation while being unsuitable for present use. Historical reconstruction and current applicability must therefore remain distinct.
7. The most dangerous continuity defect is a silent rebind: a consumer retains the same label or ID while the meaning behind it changes. Consumer owners must explicitly decide whether to continue, qualify, revalidate, replace or withdraw their artifacts.

## 2. External sources

1. W3C. *SKOS Simple Knowledge Organization System Reference*. https://www.w3.org/TR/skos-reference/
2. W3C. *SKOS Simple Knowledge Organization System Primer*. https://www.w3.org/TR/skos-primer/
3. W3C. *OWL 2 Web Ontology Language Primer (Second Edition)*. https://www.w3.org/TR/owl2-primer/
4. W3C. *PROV-DM: The PROV Data Model*. https://www.w3.org/TR/prov-dm/
5. W3C. *PROV-O: The PROV Ontology*. https://www.w3.org/TR/prov-o/
6. W3C. *RDF 1.1 Concepts and Abstract Syntax*. https://www.w3.org/TR/rdf11-concepts/
7. W3C. *OWL 2 Web Ontology Language: Structural Specification and Functional-Style Syntax*. https://www.w3.org/TR/owl2-syntax/
8. W3C. *Shapes Constraint Language (SHACL)*. https://www.w3.org/TR/shacl/

## 3. Existing IThink owner documents reviewed

- Constitution of the Unified Mind and AL-AR04-073: one Cognitive Identity, shared Working State, Long-Term Memory and World Model.
- AL-AR04-074: canonical memory fabric, typed semantic records, provenance, dependency and retrieval contracts.
- AL-AR04-597: lexical sense, context composition, concept-to-language mapping, ontology alignment, semantic drift and semantic revision.
- AL-AR04-600: canonical owner map, dependency impact, version-pinned revalidation, stale-use containment and historical reconstruction.
- AL-AR04-601/602: uncertainty and verification receipt interoperability.
- AL-AR04-603/604/605/606/607: argument, interchange, dialogue, revision continuity and span-level attribution owners.
- Unified Brain Capability Runtime and existing EntityEssenceClassifier: deterministic trait classification returns MATCH/REJECT/INDETERMINATE candidates and does not merge entities or decide memory admission.

## 4. Limits

- SKOS mapping relations are not a general-purpose proof of real-world identity.
- OWL formal semantics do not guarantee that an ontology models a domain adequately.
- PROV lineage completeness does not prove semantic correctness.
- SHACL conformance checks graph shape constraints, not truth.
- This is a focused standards dossier, not a systematic literature review or empirical ontology alignment study.
