# Research 113 — Semantic Understanding, Context, Frames, Dialogue Acts and Compositional Meaning

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-414.  
**Status:** official public recommendations and standard catalogue records reviewed. Full licensed standards and resource-specific licenses must be checked before implementation or redistribution.

## 1. W3C RDF 1.1 Concepts and Abstract Syntax
- Official Recommendation: https://www.w3.org/TR/rdf11-concepts/
- Defines RDF graphs as sets of subject-predicate-object triples and RDF datasets as collections of graphs, including named graphs.
- RDF provides a common graph data model for representing resource descriptions and exchanging structured information.
- **AL-414 implication:** graph relations are useful for entities and predicates, but contextual meaning requires additional structures for scope, attribution, modality, time, discourse and source alignment. RDF triples alone are not a complete natural-language understanding model.

## 2. FrameNet and Frame Semantics
- Berkeley ICSI FrameNet project: https://icsi.berkeley.edu/projects/framenet-project/
- FrameNet is a lexical resource organized around semantic frames describing situations, relations or entities and their participants; lexical units evoke frames and frame elements represent roles.
- Project information describes a large manually annotated resource and its use in language technology and reasoning about events.
- NLTK FrameNet documentation: https://www.nltk.org/howto/framenet.html
- **AL-414 implication:** lexical sense interpretation should connect predicates and lexical units to structured event/situation frames and participant roles. FrameNet is a resource and theory-informed annotation system, not a universal ontology or complete account of meaning.

## 3. ISO 24617-2:2020 — Dialogue acts
- Official ISO catalogue: https://www.iso.org/standard/76443.html
- Edition 2, published December 2020; catalogue states it was reviewed and confirmed in 2026 and remains current.
- Defines concepts for dialogue annotation, DiAML, semantic-unit segmentation and multidimensional annotation of communicative functions in spoken, written and multimodal dialogues.
- **AL-414 implication:** utterances must be represented by communicative function as well as propositional content; a question, assertion, request and commitment cannot be collapsed into the same representation.

## 4. W3C RDF Primer
- Official W3C document: https://www.w3.org/TR/rdf-primer/
- Explains that common graph syntax supports exchange, while coherent interpretation also requires agreement about the semantics of predicates and relations.
- **AL-414 implication:** storing triples does not automatically provide shared meaning. Predicate definitions, domain/range, context, version and inference semantics must be explicit.

## 5. Research conclusions and boundaries

1. Meaning requires more than lexical lookup: frames and participant roles contribute structured situation information.
2. Compositional interpretation must preserve operator scope, attribution, negation, modality and time.
3. Dialogue utterances have communicative functions that are distinct from their propositional content.
4. Graph data models support structured relations but do not by themselves resolve natural-language ambiguity or pragmatic context.
5. Multimodal interpretation requires alignment and uncertainty rather than unqualified identity claims.
6. Context snapshots and provenance are necessary to reproduce earlier interpretations.
7. Semantic interpretation should distinguish explicit content, inference, assumption and external-world truth.

## 6. Explicit non-claims

- No claim that RDF, FrameNet or ISO 24617-2 prescribes AL-414's exact algorithms or invariants.
- No claim that frame semantics alone solves all ambiguity, reference, pragmatics or grounding.
- No claim that a structured interpretation demonstrates consciousness, sentience or subjective experience.
- No automatic truth certification, professional diagnosis, legal conclusion or operational authorization.
- No implementation or independent validation of AL-414 has been performed.
