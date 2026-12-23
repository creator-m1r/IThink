# Research 32 — Cross-Domain Knowledge Integration, Ontology Matching, Provenance and Interdisciplinary Synthesis

**Supports:** AL-AR04-444. This is a research-grounded design synthesis, not a systematic review, meta-analysis, implementation report or empirical validation of IThink.

## 1. Ontology and schema matching under semantic heterogeneity

**Source:** Portisch, J., Hladik, M., & Paulheim, H. (2024). *Background knowledge in ontology matching: A survey*. Semantic Web, 15(6), 2639–2693. https://doi.org/10.3233/SW-223085  
Full text: https://journals.sagepub.com/doi/full/10.3233/SW-223085

The survey describes ontology/schema matching as a key step for semantic interoperability. A major difficulty is semantic heterogeneity: independently designed conceptualizations differ, and their semantics are often incomplete or tied to contexts that are not explicitly represented. The work reviews external background knowledge, concept-linking strategies and ways of exploiting background knowledge.

**AL-444 consequence:** compare contextualized conceptualizations, not just labels or graph structure. Use background definitions, source-domain assumptions and relation semantics. Treat matching as a candidate correspondence process with multiple evidence dimensions and explicit uncertainty.

**Limitations:** ontology matching is a technical subproblem of integration. It does not by itself resolve scientific disagreement, causal transfer, disciplinary values or empirical validity.

## 2. Ontology matching evaluation and alignment semantics

**Source:** Ontology Matching 2024 workshop, collocated with ISWC 2024. Proceedings: https://ceur-ws.org/Vol-3897/om2024_preface.pdf  
Workshop: https://om.ontologymatching.org/2024/

The workshop characterizes ontology matching as producing alignments: correspondences between semantically related entities in distinct ontologies. Such alignments can support ontology merging, data interlinking, query answering and navigation. The workshop also reports evaluation campaigns and a range of matching systems, highlighting the need for systematic evaluation rather than intuition alone.

**AL-444 consequence:** represent alignment as a set of typed correspondences with evidence, scope and evaluation status. Do not assume that every alignment requires or justifies merging the underlying ontologies. Evaluate matching quality on declared benchmarks and task-specific fixtures.

**Limitations:** workshop evaluation tasks cover selected matching problems and benchmark conditions; they do not validate universal cross-disciplinary synthesis.

## 3. Entity alignment in heterogeneous knowledge graphs

**Source:** Zhu, B., Wang, R., Wang, J., Shao, F., et al. (2024). *A survey: knowledge graph entity alignment research based on graph embedding*. Artificial Intelligence Review, 57, 229. https://doi.org/10.1007/s10462-024-10866-4

This survey reviews embedding-based entity alignment approaches. Entity alignment seeks to identify entities that represent the same real-world object across knowledge graphs. It is an important knowledge-fusion task, but entity alignment is not the same as aligning concepts, relations, mechanisms or whole domain theories.

**AL-444 consequence:** keep entity identity (AL-116) separate from concept correspondence and ontology alignment. Embedding-based methods may generate candidates, but they cannot independently authorize canonical identity merges or establish that two concepts have equivalent meanings.

**Limitations:** representation learning and benchmark performance do not establish ontological correctness in every target domain.

## 4. Provenance-aware knowledge representation

**Source:** Sikos, L. F., & Philp, D. (2020). *Provenance-Aware Knowledge Representation: A Survey of Data Models and Contextualized Knowledge Graphs*. SN Computer Science, 1, 293–316. https://doi.org/10.1007/s41019-020-00118-0

The survey examines models and frameworks for attaching provenance to semantic statements and contextualized knowledge representations. It emphasizes that ordinary triples alone do not automatically retain the provenance needed to assess automatically generated or transformed information.

**AL-444 consequence:** each synthesis statement must preserve source identity, source version, transformation activity, mapping decisions and derivation lineage. Contextualization and provenance are not optional annotations added after integration; they are part of the integration artifact's semantics.

**Limitations:** provenance representation makes lineage inspectable but does not determine truth, reliability or independence of sources.

## 5. Multi-source knowledge fusion

**Source:** *Multi-source knowledge fusion: a survey*. The Visual Computer / World Wide Web (Springer). https://doi.org/10.1007/s11280-020-00811-0

The survey describes multi-source knowledge graphs as heterogeneous and complementary. Fusion is not simply merging graphs: it requires discovering equivalent instances, attributes and classes, then deciding which entities and relations can be aligned. Entities with the same name can denote different things, while different expressions can refer to the same entity.

**AL-444 consequence:** separate entity resolution, attribute correspondence, class alignment, relation mapping and graph fusion. Keep one-to-many and many-to-many mappings when appropriate. Do not flatten source graphs before correspondence decisions are supported.

**Limitations:** the survey focuses on knowledge-graph fusion methods and does not settle domain-specific epistemic or scientific questions.

## 6. Knowledge graph construction and schema matching

**Source:** *Construction of Knowledge Graphs: Current State and Challenges* (2024). Information, 15(8), 509. https://www.mdpi.com/2078-2489/15/8/509

The review discusses ontology/schema matching as a key step when integrating heterogeneous sources. It identifies matching of concepts, properties and entities as necessary to decide which elements already exist in a target representation and which are new. It also notes the relationship between ontology matching and entity resolution.

**AL-444 consequence:** an integration workflow needs explicit matching and mismatch diagnosis before any canonical merge. New concepts, duplicate concepts, property correspondences and entity matches are separate decision types with separate owners.

**Limitations:** knowledge graph construction is not equivalent to constructing a complete unified model of human knowledge.

## 7. Semantic interoperability and data spaces

**Source:** Auer, S. (2022). *Semantic Integration and Interoperability*. In *Designing Data Spaces*, pp. 195–210. https://doi.org/10.1007/978-3-030-93975-5_12

The chapter discusses semantic standards, global identifiers, RDF, RDFS, OWL and linking/mapping across data and knowledge representations. Semantic interoperability depends on shared understanding, identifiers and explicit links between different representations.

**AL-444 consequence:** use stable references and explicit mappings between domain representations. Standards can provide interoperability mechanisms, but the existence of a common serialization format does not imply that domain concepts have become semantically identical.

**Limitations:** standards support data exchange and formal representation; domain interpretation and empirical validation remain separate tasks.

## 8. W3C PROV-O: provenance model

**Source:** W3C Recommendation. *PROV-O: The PROV Ontology*. https://www.w3.org/TR/prov-o/

PROV-O provides vocabulary for describing entities, activities and agents, along with relations such as usage, generation, derivation, attribution, association and responsibility. It supports provenance chains that explain how one entity was derived from another and which activities or agents were involved.

**AL-444 consequence:** align integration provenance with explicit entity/activity/agent-style records where useful. Record source snapshots as entities, transformations and mapping operations as activities, and responsible owners/software as agents. Preserve derivation chains and provenance of provenance where required.

**Limitations:** PROV-O records lineage; it does not define domain semantics, evidence quality, truth, source independence or authorization policy. It is a provenance vocabulary, not a knowledge-integration engine.

## 9. RDF datasets and named graph contexts

**Source:** W3C. *RDF 1.2 Concepts and Abstract Data Model*. https://www.w3.org/TR/rdf12-concepts/

RDF datasets comprise a default graph and zero or more named graphs. Named graphs can provide a way to group and query graph content by context. However, the graph name is syntactically paired with a graph; RDF does not require the name to denote that graph or establish the graph's domain semantics.

**AL-444 consequence:** context-separated graph views can be useful for keeping domain conceptualizations distinct while exposing mappings. But graph separation alone is not enough: each context still needs explicit semantics, owner, scope, provenance and version. Do not mistake a named graph for a complete epistemic context model.

**Limitations:** RDF dataset semantics are a data model; they do not automatically solve contextual reasoning or cross-domain alignment.

## 10. Interdisciplinary knowledge integration

**Source:** *A conceptual framework for knowledge integration in cross-disciplinary collaborations* (2025). Environmental Science & Policy, 172, 104197. https://doi.org/10.1016/j.envsci.2025.104197

The article synthesizes literature on inter-/transdisciplinarity, knowledge co-production and science-of-team-science research. It proposes an input-process-outcome framework and identifies dimensions relevant to knowledge integration across disciplines and sectors.

**AL-444 consequence:** cross-domain synthesis must consider not only formal concept matching but also disciplinary methods, stakeholder perspectives, practical context, problem framing and integration outcomes. A technically aligned ontology is not yet a complete interdisciplinary synthesis.

**Limitations:** the framework concerns cross-disciplinary collaboration and does not prescribe a machine reasoning architecture.

## 11. Research-to-specification trace

| Source | Contribution | AL-444 design consequence | Evidence boundary |
|---|---|---|---|
| R32-01 | semantic heterogeneity and background knowledge in ontology matching | domain-local conceptualization and contextual matching | survey of ontology matching |
| R32-02 | evaluated ontology alignment as typed correspondences | explicit mappings and benchmarkable alignment | workshop/campaign scope |
| R32-03 | entity alignment across knowledge graphs | separate entity identity from concept alignment | embedding/alignment research |
| R32-04 | provenance-aware representations | provenance as part of synthesis semantics | provenance models |
| R32-05 | multi-source knowledge fusion | do not equate fusion with graph concatenation | KG fusion survey |
| R32-06 | schema matching in KG construction | separate class/property/entity matching | KG construction review |
| R32-07 | semantic interoperability standards | stable identifiers and explicit mappings | interoperability chapter |
| R32-08 | entities, activities, agents and derivation chains | transformation and source lineage | W3C provenance standard |
| R32-09 | named graph contexts | retain separate graph contexts without assuming semantics | W3C data model |
| R32-10 | interdisciplinary integration factors | include methods, perspectives and process outcomes | conceptual framework |

## 12. Falsifiable design hypotheses

1. Typed mappings with explicit scope will reduce false equivalence compared with label-only matching.
2. Domain-local grounding before alignment will improve mapping precision on heterogeneous-domain fixtures.
3. Explicit source-dependence groups will reduce double-counting of copied or correlated evidence.
4. Provenance-complete synthesis artifacts will improve independent reconstruction of integration decisions.
5. Separating entity identity, concept equivalence, analogy and functional correspondence will reduce invalid merges.
6. Target-domain validation obligations will expose negative transfer that source-domain-only evaluation misses.
7. Incremental dependency refresh will preserve correctness relative to full rebuild on deterministic change fixtures.

These hypotheses require independently designed datasets, expert-annotated mappings, negative and ambiguous examples, provenance graphs, domain-specific evaluation, transfer experiments and independent replication. No experiment was performed for this dossier.

## 13. Open research questions

- How should a system represent conceptual pluralism without making every mapping arbitrary?
- How can source-dependence be inferred when provenance is incomplete or adversarial?
- What combination of symbolic constraints, domain ontologies, statistical candidate generation and human review yields reliable mappings?
- How can a system learn when not to integrate?
- How should the system quantify mapping uncertainty without equating it with proposition truth?
- How can interdisciplinary integration account for tacit methodological assumptions and institutional context?
- How should a mapping be revised when the source domain changes its conceptualization?
- What criteria authorize a bridge from exploratory analogy to validated transfer?

**Research status:** source-grounded design synthesis. No systematic meta-analysis, experiment, implementation, SQL migration, local runtime validation or independent reproduction was performed.
