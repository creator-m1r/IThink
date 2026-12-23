# Research 221 — World-Model, Ontology and Knowledge-Structure Adequacy Evaluation

**Scope:** methods for assessing whether a versioned semantic/world model represents its declared domain adequately for particular tasks, including concept/entity coverage, relation semantics, observability, compositional structure, dynamic validity, transfer and explicit uncertainty.

**Architectural use:** AL-AR04-631 procedures AL631.52–59. This research supports a read-only assurance protocol over canonical IThink owner artifacts. It does not authorize a new ontology, world-model store, entity/relation graph, estimator, causal model, discovery engine or automatic model-repair mechanism.

## 1. Ontology Evaluation: Verification, Validation and Fitness

**Source:** National Academies of Sciences, Engineering, and Medicine (2022), *Ontologies in the Behavioral Sciences: Accelerating Research and the Spread of Knowledge*, chapter “Engineering Behavioral Ontologies — Evaluation”. https://www.nationalacademies.org/read/26464/chapter/7

The report distinguishes verification (whether an ontology was built correctly against its specification) from validation (whether it correctly represents the intended domain/application). It identifies completeness, accuracy, consistency, efficiency and clarity as relevant quality dimensions and emphasizes logic, validity and usefulness.

**AL-631 consequence:** structural consistency, domain validity and task fitness must be assessed separately. A well-formed ontology is not automatically a faithful model of reality, and a valid domain model is not necessarily sufficient for every consumer task.

**Limitations:** ontology quality dimensions and their relative importance depend on the intended domain and use. The report does not supply a universal completeness metric.

## 2. Uncertainty Management in the Construction of Knowledge Graphs: A Survey

**Source:** *Uncertainty Management in the Construction of Knowledge Graphs: A Survey* (2024), Transactions on Graph Data and Knowledge. https://drops.dagstuhl.de/storage/08tgdk/tgdk-vol003/tgdk-vol003-issue001/html/TGDK.3.1.3/TGDK.3.1.3.html

The survey reviews uncertainty arising in knowledge-graph construction and discusses completeness, accuracy, timeliness, availability and redundancy. It explains how open-world, closed-world and local closed-world assumptions change the interpretation of missing facts.

**AL-631 consequence:** an absent triple cannot be treated as false without a declared closure assumption. Completeness claims require a task/domain boundary, denominator and explicit treatment of inaccessible or unassessed regions.

**Limitations:** quality metrics depend on graph construction method, domain and available reference data; a large graph cannot generally be compared with a complete ground truth.

## 3. The Evaluation of Ontologies: Toward Improved Semantic Interoperability

**Source:** Leo Obrst, Benjamin Ashpole, Werner Ceusters, Inderjeet Mani, Steve Ray and Barry Smith (2007), *The Evaluation of Ontologies: Toward Improved Semantic Interoperability*, NIST publication. https://tsapps.nist.gov/publication/get_pdf.cfm?pub_id=822618

The paper argues for systematic ontology evaluation across representation quality, task performance, alignment with other ontologies and compatibility with automated reasoning. It emphasizes that ontologies vary in quality and that evaluation must be methodical.

**AL-631 consequence:** concept definitions, relation axioms, mappings, task performance and interoperability are separate evaluation targets. Relation labels and graph connectivity do not establish semantic correctness.

**Limitations:** the paper surveys and proposes evaluation approaches; it does not define a single universally accepted score or certification procedure.

## 4. A Conceptual Model for Ontology Quality Assessment: A Systematic Review

**Source:** R. S. I. Wilson et al. (2023), *A conceptual model for ontology quality assessment: A systematic review*, Semantic Web. https://doi.org/10.3233/SW-233393

The review identifies the lack of a universally agreed ontology-quality methodology and reports variation in quality concepts and the characteristics evaluated in practice.

**AL-631 consequence:** quality dimensions must be selected and justified against the specific task. A single aggregate score can conceal critical defects in definitions, coverage, consistency, usability or applicability.

**Limitations:** a systematic review of quality models does not itself establish a universally validated metric set.

## 5. Technical Validation of a Curated Ontology-Based Knowledge Graph

**Source:** *A curated, ontology-based, large-scale knowledge graph of artificial intelligence tasks and benchmarks* (2022), Scientific Data. https://pmc.ncbi.nlm.nih.gov/articles/PMC9205953/

The article discusses technical validation of a domain knowledge graph and criteria including accuracy, clarity, completeness, conciseness, adaptability, computational efficiency and consistency. It describes manual curation as part of quality assurance.

**AL-631 consequence:** schema quality and population quality require different evidence. Definitions and instances should be evaluated against task-specific requirements and provenance, not simply counted.

**Limitations:** the resource is a particular curated domain graph; its validation process and quality indicators are not automatically transferable to all world models.

## 6. Rethinking Knowledge Graph Evaluation Under the Open-World Assumption

**Source:** Haotong Yang, Zhouchen Lin and Muhan Zhang (2022), *Rethinking Knowledge Graph Evaluation Under the Open-World Assumption*, NeurIPS 2022. https://arxiv.org/abs/2205.12527

The work examines how incomplete knowledge graphs complicate completion evaluation. Treating every unrecorded triple as false can distort evaluation because unknown triples may be true but absent from the graph.

**AL-631 consequence:** missing facts must not automatically be labeled false during world-model assessment. Evaluation protocols must account for unobserved positives and the assumptions used to construct negative examples.

**Limitations:** the paper addresses knowledge-graph completion evaluation; its metrics do not solve the broader problem of validating a model against an incompletely observable physical world.

## 7. A Survey of World Model Benchmarks

**Source:** *A Survey of World Model Benchmarks* (2026), preprint. https://www.preprints.org/manuscript/202609.0665/v1

The survey compares world-model benchmarks across evaluation targets, protocols, metrics and data. It argues that benchmark evidence is claim-dependent: an open-loop prediction score does not by itself establish reliable control, intervention response or downstream decision capability.

**AL-631 consequence:** every adequacy claim must be matched to an observable test protocol. Predictive performance, control capability, intervention response, generalization and decision usefulness cannot be inferred from one another without direct evidence.

**Limitations:** the survey is a preprint and benchmark coverage remains incomplete; its synthesis should be treated as a research map rather than a normative standard.

## 8. Toward Improved Ontology Evaluation Across the Life Cycle

**Source:** NIST, *Toward ontology evaluation across the life cycle*, NIST report. https://nvlpubs.nist.gov/nistpubs/ir/2014/NIST.IR.8008.pdf

The report discusses ontology evaluation dimensions including logical structure, graph-theoretic properties, modularity, interpretation and fitness. It describes competency questions and scenarios as one source of evidence for whether an ontology supports intended query-answering functions.

**AL-631 consequence:** competency questions should be explicit and versioned, but successful answers are evidence for the tested functionality, not a proof of total model adequacy. Structural metrics must be interpreted in the context of domain requirements.

**Limitations:** structural metrics and query tests can identify some defects but cannot independently establish that a formal model faithfully represents every aspect of the real domain.

## 9. Evaluation of Ontologies

**Source:** *Evaluation of ontologies* (2007), review article. https://oa.upm.es/72438/1/REV_JCR_07_C.pdf

The review discusses ontology evaluation against requirements and competency questions, including definitions, axioms, imported knowledge and inferred consequences. It emphasizes correspondence between the formally represented model and the domain intended to be represented.

**AL-631 consequence:** assessment should inspect not only explicitly stored facts but also imported mappings and inferences that affect task behavior. Every inferred conclusion must remain traceable to the axioms and assumptions that support it.

**Limitations:** ontology validation depends on a known reference frame and domain expertise; formal entailment does not guarantee empirical truth.

## 10. Large Language Models for Ontology Engineering: A Systematic Literature Review

**Source:** *Large Language Models for Ontology Engineering: A Systematic Literature Review* (2026), Journal of Information Science. https://journals.sagepub.com/doi/10.1177/22104968261465514

The review reports that empirical validation is common in ontology-engineering research, using expert-curated benchmarks, quantitative and qualitative measures, and expert assessment of conceptual soundness and domain relevance. It notes that different datasets and baselines make direct comparisons difficult.

**AL-631 consequence:** automated suggestions for concepts, classes or relations remain candidates until independently evaluated for meaning, scope and domain relevance. Benchmark scores from different tasks or datasets are not automatically comparable.

**Limitations:** pipeline-level results may not isolate the contribution of the language model; automation does not remove the need for expert review or provenance.

## Synthesis for AL-631

The sources support the following assessment distinctions:

- Internal logical consistency versus empirical/domain validity versus task fitness.
- Schema/category coverage versus instance/population coverage versus property/relation coverage.
- Open-world unknowns versus closed-world negatives and local closure.
- Entity identity versus concept equivalence, category membership, analogy and referential grounding.
- Relation syntax/connectivity versus relation truth conditions, direction, temporal validity and causal meaning.
- Hierarchical structure versus valid compositional explanation across scales.
- Direct observation versus inferred latent state, prediction and unobserved possibility.
- Predictive performance versus causal identification, intervention response and decision usefulness.
- Source-domain success versus target-domain validation and transfer robustness.
- Assessment finding versus canonical owner correction, knowledge promotion and publication.

No source supports a universal scalar score for completeness of an open-ended world model. AL-631 therefore evaluates claim-specific adequacy under explicit task, domain, temporal, observational and abstraction boundaries, while leaving all canonical knowledge changes to existing IThink owners.
