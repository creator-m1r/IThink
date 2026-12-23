# Research 185 — Semantic interpretation, lexical meaning, discourse, terminology and knowledge representation

**Purpose:** research register for AL-AR04-597. This index informs architecture decisions; it is not a formal standards compliance assessment, proof of cognitive theory, or declaration that any listed resource is deployed.

## Research synthesis

### 1. Semantic identity is not string identity

Lexical resources distinguish word forms from senses and concepts. WordNet organizes word senses into synsets; FrameNet associates lexical units with semantic frames; terminology standards distinguish objects, concepts, definitions and designations. These models motivate separate identities for source occurrence, lexical form, lexeme, lexical sense, concept, discourse referent and world entity. Their inventories are useful but partial: language, domain, period, register and resource granularity affect the mapping.

### 2. Syntax is evidence for meaning, not meaning itself

Universal Dependencies provides cross-linguistic morphology and dependency structures, while PropBank, VerbNet and FrameNet model predicate-argument or frame-semantic information. These resources differ in theoretical commitments, granularity and annotation. A semantic system must retain the source scheme and map roles explicitly rather than treating labels such as ARG0, Agent and Experiencer as interchangeable.

### 3. Meaning is compositional and context-sensitive

Formal semantics, discourse representation and pragmatic theory distinguish lexical content, predicate-argument structure, scope, discourse referents, presupposition, entailment and conversational implicature. A sentence cannot reliably be interpreted by concatenating dictionary glosses. Multi-turn interpretation also changes discourse context: a new utterance may introduce referents, correct prior commitments or shift perspective. The system must preserve speaker attribution and historical discourse versions.

### 4. Ontology validation is not truth verification

RDF represents graph statements; RDFS and OWL provide vocabulary and formal semantics; SKOS represents concept schemes and vocabulary mappings; SHACL validates graph structure against declared shapes; PROV-O represents provenance. Passing a graph validator or deriving a formal entailment does not show that the premises are true in the physical world. Empirical grounding remains with 00T-10/AL-596 and the shared World Model AL-113.

### 5. Concept formation and grounding already have owners in IThink

00T-9 already defines concept formation, abstraction, definitions, invariants, counterexamples, applicability scope, drift and merge/split lifecycle. 00T-10 already defines grounding claims in perception, action and experience. AL-597 therefore focuses on semantic interpretation and the interface between language/symbols and these existing concept and grounding contracts. It does not create a duplicate concept lifecycle or grounding repository.

### 6. Theories of concepts remain plural

Prototype, exemplar, theory-based, perceptual-symbol and relational/analogy accounts explain different phenomena and have different limits. AL-597 must not declare a single theory universally correct. Candidate semantic interpretations and category models require task/domain evidence, counterexamples, transfer limits and explicit theoretical provenance.

## Bibliography (36 sources)

1. **ISO 704:2022 — Terminology work — Principles and methods.** https://www.iso.org/standard/79077.html — Principles for terminology work and links among objects, concepts, definitions and designations; not a complete theory of cognition or semantic understanding.

2. **ISO 25964-1:2011 — Thesauri and interoperability with other vocabularies — Part 1.** https://www.iso.org/standard/53657.html — Published edition confirmed current in 2022 at time of review; ISO catalogue also shows a 2027-01 second edition under publication, so check status before standards procurement or conformance claims.

3. **ISO 30042:2019 — Management of terminology resources — TermBase eXchange (TBX).** https://www.iso.org/standard/62510.html — Terminology resource metamodel, data categories and XML styles for exchange and terminology database design.

4. **ISO 12620-1:2022 — Management of terminology resources — Data categories — Part 1: Specifications.** https://www.iso.org/standard/79078.html — Requirements and recommendations for creating, documenting, harmonizing and maintaining language-resource data category specifications.

5. **ISO 12620-2:2022 — Management of terminology resources — Data categories — Part 2: Repositories.** https://www.iso.org/standard/79018.html — Repository governance, roles and procedures for managing data categories and quality assurance.

6. **ISO 24613-1:2024 — Language resource management — Lexical Markup Framework — Part 1: Core model.** https://www.iso.org/standard/82014.html — Current published LMF core metamodel for representing and integrating monolingual and multilingual lexical resources; 2019 edition is withdrawn.

7. **ISO 24617-2:2020 — Language resource management — Semantic annotation framework — Part 2: Dialogue acts.** https://www.iso.org/standard/76443.html — Dialogue segmentation, communicative functions, DiAML and multidimensional annotation; ISO catalogue reports confirmation in 2026.

8. **ISO 639:2023 — Code for individual languages and language groups.** https://www.iso.org/standard/74575.html — Language code and naming principles; does not by itself identify dialect, register or individual speaker.

9. **RFC 5646 / BCP 47 — Tags for Identifying Languages.** https://www.rfc-editor.org/rfc/rfc5646 — Language tags and subtags for language identification; tags do not establish semantic equivalence.

10. **Unicode UAX #15, Unicode 18.0 — Unicode Normalization Forms.** https://www.unicode.org/reports/tr15/ — Normalization forms and conformance; normalization may change code-point sequences and must not overwrite original spans.

11. **W3C RDF 1.1 Concepts — RDF 1.1 Concepts and Abstract Syntax.** https://www.w3.org/TR/rdf-concepts/ — RDF graph, triples, IRIs, literals and blank nodes; graph syntax does not prove the truth of represented statements.

12. **W3C RDF 1.1 Semantics — RDF 1.1 Semantics.** https://www.w3.org/TR/rdf11-mt/ — Formal semantics and entailment regimes for RDF; entailment is relative to graph and semantics, not empirical verification.

13. **W3C RDFS — RDF Schema 1.1.** https://www.w3.org/TR/rdf-schema/ — Vocabulary for classes, properties, domains, ranges and subclass/subproperty relations.

14. **W3C OWL 2 Primer — OWL 2 Web Ontology Language Primer, Second Edition.** https://www.w3.org/TR/owl-primer/ — Classes, properties, individuals, data values and ontology modeling; reasoning consequences depend on axioms and open-world semantics.

15. **W3C SKOS Reference — Simple Knowledge Organization System Reference.** https://www.w3.org/TR/skos-reference/ — Concept schemes, labels, notations, documentation, hierarchical and associative relations, and cross-scheme mappings.

16. **W3C SKOS Primer — Simple Knowledge Organization System Primer.** https://www.w3.org/TR/skos-primer/ — Practical guide to preferred/alternative/hidden labels, concept schemes and broader/narrower/related relationships.

17. **W3C SHACL — Shapes Constraint Language.** https://www.w3.org/TR/shacl/ — Validation of RDF graphs against declared structural constraints; passing SHACL does not establish semantic truth or real-world grounding.

18. **W3C PROV-O — The PROV Ontology.** https://www.w3.org/TR/prov-o/ — Representing and exchanging provenance entities, activities, agents and derivation across contexts.

19. **Princeton WordNet — WordNet lexical database.** https://wordnet.princeton.edu/ — Lexical forms grouped by word senses/synsets with semantic and lexical relations; Princeton project is no longer actively developed, so preserve release and provenance.

20. **Open English WordNet — Open English WordNet project.** https://github.com/globalwordnet/english-wordnet — Community-maintained open English WordNet resource; release, license and mapping must be pinned.

21. **Berkeley FrameNet — FrameNet Project.** https://icsi.berkeley.edu/projects/framenet-project/ — Lexical units linked to semantic frames and frame elements; frame coverage and English-centered resource scope must be considered.

22. **PropBank — The Proposition Bank.** https://propbank.github.io/ — Predicate-argument annotations and role sets; role labels are tied to framesets and are not universally interchangeable with FrameNet roles.

23. **VerbNet — VerbNet lexical resource.** https://verbs.colorado.edu/verbnet/ — Verb classes, syntactic frames, thematic roles, selectional restrictions and semantic predicates; English lexical resource with versioned mappings.

24. **Universal Dependencies v2 — Universal Dependencies guidelines and treebanks.** https://universaldependencies.org/ — Cross-linguistic morphosyntactic annotation; universal parallelism has limits and language-specific refinements remain necessary.

25. **Nivre 2016 — Universal Dependencies: A Cross-Linguistic Perspective on Grammar and Lexicon.** https://aclanthology.org/W16-3806/ — Position paper on dependency syntax and lexicalist morphology across languages.

26. **de Marneffe et al. 2021 — Universal Dependencies.** https://aclanthology.org/2021.cl-2.11/ — Computational Linguistics overview of UD theory, treebanks and cross-linguistic annotation.

27. **Banarescu et al. 2013 — Abstract Meaning Representation (AMR) 1.0 Specification.** https://www.isi.edu/results/publications/14628/abstract-meaning-representation-amr-1-0-specification/ — Graph-based sentence meaning representation; AMR abstracts away from some surface lexical details and is not a universal ontology.

28. **Harnad 1990 — The Symbol Grounding Problem.** https://www.southampton.ac.uk/~harnad/Papers/Harnad/harnad90.sgproblem.html — Foundational discussion of how symbolic representations may be grounded beyond symbol-to-symbol definitions; proposed account is a research position, not settled consensus.

29. **Barsalou 1999 — Perceptual Symbol Systems.** https://doi.org/10.1017/S0140525X99002149 — Perceptual/sensorimotor account of conceptual representation; include as one theoretical perspective among alternatives.

30. **Murphy 2016 — Is there an exemplar theory of concepts?.** https://pubmed.ncbi.nlm.nih.gov/27294422/ — Review comparing prototype and exemplar theories and discussing explanatory limits of exemplar accounts.

31. **Rosch 1978 — Principles of Categorization.** https://doi.org/10.1016/B978-1-4832-1446-7.50017-2 — Classic work on category structure, prototypes and typicality; prototype effects do not establish necessary/sufficient definitions.

32. **Gentner 1983 — Structure-Mapping: A Theoretical Framework for Analogy.** https://doi.org/10.1207/s15516709cog0702_3 — Relational mapping and systematicity in analogy; analogical transfer must preserve mapped and unmapped structure and disanalogies.

33. **Kamp, van Genabith and Reyle — Discourse Representation Theory.** https://plato.stanford.edu/entries/discourse-representation-theory/ — Context-dependent discourse interpretation, anaphora and tense; theoretical framework with multiple variants.

34. **Grice 1975 — Logic and Conversation.** https://web.stanford.edu/class/psych205/papers/Grice-1975.pdf — Distinction between what is said and what is conversationally implicated; implicatures are context-sensitive and may be cancellable.

35. **Fillmore / Frame Semantics — FrameNet and Frame Semantics overview.** https://www.nltk.org/howto/framenet.html — Frame semantics links lexical units to frames and participant roles; resource coverage and role inventories are bounded.

36. **ISO 25964-1 current catalogue note — ISO 25964-1:2011 current status and forthcoming edition.** https://www.iso.org/standard/53657.html — Catalogue metadata reviewed 2026-12-23: 2011 edition confirmed in 2022; successor edition 2, 2027-01 shown as under publication. Recheck after publication.

## Version and status cautions

- ISO 24613-1:2024 is the published LMF core model; ISO 24613-1:2019 is withdrawn.
- ISO 24617-2:2020 was confirmed current in 2026 according to the ISO catalogue.
- ISO 25964-1:2011 was last reviewed and confirmed in 2022; the ISO catalogue shows a second edition dated 2027-01 under publication as of the 2026-12-23 research snapshot. Recheck the catalogue after publication.
- ISO 12620-1:2022 is published and shown as under revision; do not treat a draft successor as a published replacement.
- Unicode UAX #15 version 58 corresponds to Unicode 18.0.0 (2026-08); normalization must preserve the original source representation.
- Universal Dependencies is a community framework with release-specific guidelines and language-dependent coverage; do not assume every construction maps identically across languages.
- Princeton WordNet is no longer developed by its original project; pin the actual release and license or use an actively maintained alternative with its own provenance.
- RDF/OWL entailment, SKOS mapping and SHACL validation operate under formal semantics and declared schemas; none independently proves the real-world truth of a claim.
- Research articles and theories represent competing explanatory accounts. Record their scope and limitations rather than presenting one as a settled complete theory of meaning.
- No parser, ontology, terminology database, lexical resource, inference engine or runtime implementation is claimed by this research register.
