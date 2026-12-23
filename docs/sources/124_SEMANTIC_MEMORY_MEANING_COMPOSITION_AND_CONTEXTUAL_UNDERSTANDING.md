# Research 124 — Semantic Memory, Meaning Composition and Contextual Understanding

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-425.  
**Status:** research survey and standards review; proposed architecture is not an empirically validated model of human understanding.

## 1. McCurdy, Soulos, Smolensky, Fernandez & Gao (2024)
**Toward Compositional Behavior in Neural Models: A Survey of Current Views.** Proceedings of EMNLP 2024.
- https://aclanthology.org/2024.emnlp-main.524/
- Survey of how compositional behavior is defined, evaluated and pursued. The authors report broad agreement that compositionality is important and not solved by current models, with different views on methods.
- **AL-425 implication:** define compositional competence operationally, evaluate systematic recombination and distinguish fluent output from evidence of composition.
- **Limit:** survey concerns neural-model research; it does not prescribe a complete symbolic cognitive architecture.

## 2. Donatelli & Koller (2023)
**Compositionality in Computational Linguistics.** Annual Review of Linguistics 9:463–481.
- https://doi.org/10.1146/annurev-linguistics-030521-044439
- Reviews compositionality in computational linguistics and the tension between strict compositionality and broad semantic parsing coverage.
- **AL-425 implication:** use explicit composition as a backbone while supporting constructions, idioms, contextual enrichment and other licensed non-literal mechanisms.
- **Limit:** review of computational-linguistic research, not a validation of IThink-specific rules.

## 3. Boleda (2020)
**Distributional Semantics and Linguistic Theory.** Annual Review of Linguistics 6:213–234.
- https://doi.org/10.1146/annurev-linguistics-011619-030303
- Reviews distributional semantics, including polysemy, composition and the grammar-semantics interface.
- **AL-425 implication:** graded contextual evidence can help generate lexical and sense candidates, but should be linked to typed semantic structures and explicit composition rather than treated as complete meaning by itself.
- **Limit:** distributional representations capture useful empirical regularities but do not by themselves establish reference, truth or communicative intent.

## 4. W3C RDF 1.2 Semantics (Candidate Recommendation Draft, 10 December 2026)
- https://www.w3.org/TR/2026/CRD-rdf12-semantics-20261210/
- Provides formal model-theoretic semantics and entailment conditions for RDF graphs.
- **AL-425 implication:** structured meaning records should make formal entailment rules explicit and separate formal graph entailment from broader human/social meaning, speaker intent and real-world reference.
- **Limit:** RDF semantics does not solve natural-language interpretation or pragmatics.

## 5. W3C RDF 1.2 Concepts and Abstract Data Model
- https://www.w3.org/TR/rdf12-concepts/
- Defines a graph-based data model and its relation to RDF serializations and query specifications.
- **AL-425 implication:** use explicit structured representations and preserve the distinction between source serialization and abstract semantic records.
- **Limit:** a graph data model is a storage/representation framework, not a complete theory of meaning.

## 6. W3C SHACL 1.2 Core and Rules (Working Drafts)
- Core: https://www.w3.org/TR/2026/WD-shacl12-core-20261008/
- Rules: https://www.w3.org/TR/2026/WD-shacl12-rules-20260608/
- SHACL Core defines graph shapes and constraints; SHACL Rules describes rule-based derivation of RDF data. Both cited documents are Working Drafts, not final Recommendations.
- **AL-425 implication:** validate semantic record shapes and keep derived interpretation graphs distinct from source graphs. Rule execution must include termination and provenance safeguards.
- **Limit:** conformance to shapes or rule syntax does not prove semantic correctness or human-like understanding.

## 7. Modelling meaning composition from formalism to mechanism
- https://pmc.ncbi.nlm.nih.gov/articles/PMC6939358/
- Discusses compositionality as systematic combination of symbolic forms and meanings, and why associative statistical relationships alone do not account for all meaning composition.
- **AL-425 implication:** preserve explicit constituent structure and composition operations, while allowing contextual and constructional mechanisms.
- **Limit:** theoretical analysis does not settle a single implementation or prove any one cognitive architecture.

## 8. Research synthesis and design decisions

1. Meaning must be represented at multiple linked levels: lexical, morphological, syntactic, compositional, propositional, discourse and pragmatic.
2. Explicit compositional operations are necessary for systematic recombination; strict word-by-word addition is insufficient for idioms, constructions and pragmatic enrichment.
3. Distributional or contextual similarity can generate candidates but cannot alone prove referential identity, entailment or truth.
4. Formal graph entailment must be separated from speaker intention and real-world truth.
5. Derived semantic structures must retain links to original source records.
6. Alternative readings, scope, perspective and uncertainty must be first-class records.
7. Fluent response quality is not an adequate stand-alone test of understanding.

## 9. Non-claims

- No claim that all meaning is strictly compositional.
- No claim that distributional similarity equals understanding.
- No claim that an RDF graph alone captures all natural-language or social meaning.
- No claim that a parser's single best output is always correct.
- No claim that fluent generation proves successful interpretation.
- No claim that AL-425 is implemented or empirically validated.
