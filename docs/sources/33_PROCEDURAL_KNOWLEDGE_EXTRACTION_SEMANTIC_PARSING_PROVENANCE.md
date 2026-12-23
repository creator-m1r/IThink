# Research 33 — Procedural Knowledge Extraction, Instructional Semantic Parsing, Algorithm Reconstruction & Provenance

**Supports:** AL-AR04-445. This is a selected research dossier and design synthesis, not a systematic review, meta-analysis, independent reproduction or empirical validation of IThink.

## 1. Procedural knowledge extraction from text

**Source:** Carriero, V. A., Azzini, A., Baroni, I., Scrocca, M., & Celino, I. (2025; online preprint 2024). *Human Evaluation of Procedural Knowledge Graph Extraction from Text with Large Language Models*. Lecture Notes in Computer Science, 15370, 434–452. DOI: https://doi.org/10.1007/978-3-031-77792-9_26. Preprint: https://arxiv.org/abs/2412.03589

The work treats procedural knowledge as know-how expressed through task steps, often distributed across manuals and documents. It describes extracting steps, actions, objects, equipment and temporal information into a procedural knowledge graph under a predefined ontology, and evaluates perceived quality through a human study.

**AL-445 design consequence:** procedure extraction needs explicit ontology/role types, temporal relations, provenance and human evaluation. A graph representation is useful, but graph plausibility alone does not establish procedural completeness, correctness or safety.

## 2. Process knowledge extraction and knowledge graph construction

**Source:** Bellan, P., Dragoni, M., & Ghidini, C. (2024). *Process Knowledge Extraction and Knowledge Graph Construction Through Prompting: A Quantitative Analysis*. Proceedings of the 39th ACM/SIGAPP Symposium on Applied Computing, 1634–1641. DOI: https://doi.org/10.1145/3605098.3635957

The paper studies extraction of conceptual process elements from natural-language process descriptions and their conversion into knowledge-graph representations using a multi-turn prompting strategy. It highlights the difficulty of constructing domain-specific process knowledge from limited annotated data and unstructured documents.

**AL-445 design consequence:** staged extraction and typed intermediate representations are preferable to an unstructured one-shot summary. Extraction accuracy must be evaluated against task-specific references and domain constraints.

## 3. Planning-guided semantic parsing of instructional text

**Source:** Cohen, V., & Mooney, R. (2023). *Using Planning to Improve Semantic Parsing of Instructional Texts*. Proceedings of the ACL Workshop on Natural Language Reasoning and Structured Explanations. https://aclanthology.org/2023.nlrse-1.5/

The authors transform long-form instructional text into action sequences in a formal language. They identify long-context dependencies, ambiguity and domain-specific language as challenges, and use planning/domain information to rank or correct candidate parses. Evaluation spans household instruction and cooking domains.

**AL-445 design consequence:** algorithm reconstruction must test whether a candidate action sequence forms a coherent plan under declared preconditions and effects. Planning consistency can reject or rank candidates, but cannot prove that the source author intended a particular missing step.

## 4. Procedural graph extraction benchmarks

**Source:** Du, W., Liao, W., Liang, H., & Lei, W. (2024). *PAGED: A Benchmark for Procedural Graphs Extraction from Documents*. https://arxiv.org/abs/2408.03630

The work introduces a benchmark for extracting procedural graphs from documents and evaluates baseline and LLM-based methods. Its reported analysis highlights difficulty in recovering optimal procedural graph structure, including non-sequential relationships, and investigates self-refinement.

**AL-445 design consequence:** evaluation must cover graph topology and non-sequential relations, not merely step-level text extraction. Benchmarks should include edge precision/recall, ordering, branches, dependencies and missing relations, alongside human/domain review.

## 5. Procedural knowledge management in industrial settings

**Source:** Celino, I., Carriero, V. A., Azzini, A., Baroni, I., & Scrocca, M. (2025). *Procedural knowledge management in Industry 5.0: Challenges and opportunities for knowledge graphs*. Journal of Web Semantics. DOI: https://doi.org/10.1016/j.websem.2024.100850

The article discusses procedural knowledge in industrial organizations, including explicit documentation and tacit expertise held by workers. It positions knowledge graphs and procedural ontologies as potential tools for capturing what, how and why work is performed, while emphasizing human-in-the-loop considerations.

**AL-445 design consequence:** documentary extraction does not capture all tacit know-how. Interview, observation and authorized workplace feedback require distinct evidence channels and owners; extracted instructions need worker/domain review before operational reliance.

## 6. Provenance data model and interoperability

**Sources:**
- W3C. *PROV-DM: The PROV Data Model*. W3C Recommendation, 30 April 2013. https://www.w3.org/TR/prov-dm/
- W3C. *PROV-O: The PROV Ontology*. W3C Recommendation, 30 April 2013. https://www.w3.org/TR/prov-o/
- W3C. *PROV Model Primer*. https://www.w3.org/TR/prov-primer/

PROV-DM describes entities, activities, agents, derivations, bundles and collections. It explains that provenance can support assessments of quality, reliability and trustworthiness, and that provenance records can be exchanged across heterogeneous systems. PROV-O provides an OWL2 vocabulary for representing and specializing provenance structures.

**AL-445 design consequence:** each extracted claim and algorithm component should preserve source entity, extraction activity, responsible system/agent, transformation derivation and version. Provenance of an extraction process is itself versioned and reviewable. PROV is a grounding/interchange reference, not a substitute for IThink's domain-specific epistemic statuses.

## 7. Knowledge graph construction and extraction evaluation

**Source:** Hofer, M., Obraczka, D., Saeedi, A., Köpcke, H., & Rahm, E. (2024). *Construction of Knowledge Graphs: Current State and Challenges*. Information, 15(8), 509. DOI: https://doi.org/10.3390/info15080509

This survey reviews knowledge graph construction from unstructured and structured sources and identifies challenges around extraction, integration, evaluation and ongoing updates.

**AL-445 design consequence:** knowledge acquisition is not a one-off extraction pass. It must preserve versioned transformations, support incremental reprocessing and coordinate updates with canonical knowledge owners.

## 8. Synthesis: design requirements and limits

The selected literature supports the feasibility and research value of extracting procedural structures, entities, actions, relations and provenance from text. It does not establish a universally reliable solution for arbitrary documents, languages, domains or safety-critical procedures. Evaluation settings are task-specific, and human ratings, graph metrics and planning consistency measure different properties.

AL-445 therefore requires:
- source/version and rights controls before extraction;
- structure-aware and modality-aware document representation;
- explicit attribution, modality, negation, scope and uncertainty;
- typed semantic units and source-local concept frames;
- a distinction between procedure and formal algorithm;
- exact source-span provenance for each recovered element;
- explicit missing slots and alternative reconstructions;
- separate semantic, logical, domain, empirical and safety validation;
- source-dependence analysis for multi-document corroboration;
- human review and canonical owner handoff;
- transparent partial coverage and error stratification.

**Evidence boundary:** these sources inform architecture design. They do not validate AL-445 implementation, establish that IThink understands text, or prove autonomous algorithm learning.
