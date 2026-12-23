# Research 23 — Semantic Cognition, Conceptual Composition, Event Models and Formal Meaning Structures

**Supports:** AL-AR04-436. This research dossier identifies relevant scientific and technical foundations and their limits. It is not a claim that one source or theory provides a complete architecture for unified artificial cognition.

## 1. Controlled semantic cognition: representation and control

**Primary source:** Lambon Ralph, M. A., Jefferies, E., Patterson, K., & Rogers, T. T. (2017). *The neural and computational bases of semantic cognition*. Nature Reviews Neuroscience, 18, 42–55. https://doi.org/10.1038/nrn.2016.150  
Publisher record: https://www.nature.com/articles/nrn.2016.150

The controlled semantic cognition framework distinguishes semantic representation from semantic control. Conceptual knowledge is supported by distributed modality-linked information and convergence across experiences; control mechanisms regulate which semantic knowledge is activated for a particular context and task. The review discusses hub-and-spoke accounts and evidence from cognitive neuroscience and semantic impairment.

**AL-436 implications:** represent concepts through multiple kinds of evidence/features and relations; maintain a distinction between the stored semantic structure and task-conditioned selection; avoid assuming a single undifferentiated semantic activation score.

**Limitations:** a neurocognitive framework is not a software architecture specification; proposed computational correspondences require independent implementation and evaluation. Brain-region analogies do not establish that an artificial system has the same mechanisms.

## 2. Concepts, control and context in a unified computational account

**Primary source:** Hoffman, P., McClelland, J. L., & Lambon Ralph, M. A. (2018). *Concepts, control, and context: A connectionist account of normal and disordered semantic cognition*. Psychological Review, 125(3), 293–328. https://doi.org/10.1037/rev0000094  
PubMed: https://pubmed.ncbi.nlm.nih.gov/29733663/

The paper presents a computational account integrating conceptual representations, semantic control and context. It addresses concrete and abstract concepts, taxonomic and associative relationships, and context-sensitive meaning. The model combines distributed feature-based representation with context-sensitive activation.

**AL-436 implications:** distinguish stored relations from task-specific activation; represent associative and taxonomic relations separately; evaluate abstract and concrete concepts; test ambiguity and context dependence.

**Limitations:** model success on its evaluation tasks does not demonstrate general human-level understanding or a complete model of all semantic relations.

## 3. Event cognition and situation models

**Primary source:** Zacks, J. M., & colleagues. *Event Perception*. https://pmc.ncbi.nlm.nih.gov/articles/PMC3472805/  
Related book chapter: Radvansky, G. A., & Zacks, J. M., *Event Model Structure and Processing*. https://doi.org/10.1093/acprof:oso/9780199898138.003.0002  
Recent review: *Events in the stream of behavior* (Current Opinion in Behavioral Sciences, 2025). https://doi.org/10.1016/j.cobeha.2025.101581

Event cognition research describes representations of ongoing events that integrate participants, objects, space, time, causes, goals and changing states. Event boundaries and updates affect how experience is understood, remembered and used in planning. Recent review work emphasizes multidimensional, multiscale event models and both incremental feature updates and larger model replacement.

**AL-436 implications:** integrate entity, event, state, temporal, spatial and goal structures; allow nested/overlapping events; distinguish incremental updates from model replacement; retain boundary uncertainty.

**Limitations:** event-model theories are active research areas. They do not imply that every cognitive representation should be a single event graph or that event segmentation has one universally accepted algorithm.

## 4. Formal graph semantics and typed relations

**Technical foundation:** W3C RDF 1.2 Concepts and Abstract Data Model (Working Draft, 2026). https://www.w3.org/TR/rdf12-concepts/  
**Formal semantics:** W3C RDF 1.2 Semantics. https://www.w3.org/TR/rdf12-semantics/  
**Query language:** W3C SPARQL 1.1 Query Language. https://www.w3.org/TR/sparql11-query/

RDF provides a graph-based data model built from subject-predicate-object triples; RDF semantics defines formal entailment conditions for RDF graphs. SPARQL provides graph-pattern querying, including conjunction, disjunction and optional patterns. These standards are useful for precise representation and retrieval, but the existence of a graph edge does not automatically make a relation cognitively meaningful or empirically true.

**AL-436 implications:** use typed predicates, explicit direction and formal semantics where applicable; distinguish graph connectivity from semantic validity; keep source graphs and provenance separable; require owner-specific validation for domain relations.

**Limitations:** RDF is a data model and formal semantics, not a full theory of human meaning, context, causal reasoning, functional understanding or subjective experience.

## 5. Design hypotheses requiring empirical tests

- Context-conditioned integration can improve task relevance without altering truth status.
- Typed relations can reduce category errors between association, part-whole, function, analogy and causation.
- Whole-part constraint propagation can detect incoherent compositions earlier than isolated fact checks.
- Event/situation models can improve temporal and goal-sensitive interpretation on held-out tasks.
- Explicit disanalogies and counterexamples can reduce false transfer from superficial similarity.
- Provenance-linked multiscale representations can support both abstraction and exact drill-down.
- A separate integration episode can coordinate canonical owners without duplicating their databases.

Each hypothesis requires preregistered fixtures, baselines, negative controls, ablation studies, held-out tasks, error analysis and independent replication where feasible.

## 6. Source register and confidence boundary

| ID | Source | Contribution | Limitation |
|---|---|---|---|
| R23-01 | Lambon Ralph et al. (2017), Nature Reviews Neuroscience | Controlled semantic cognition; representation/control distinction | Not a direct software design |
| R23-02 | Hoffman et al. (2018), Psychological Review | Implemented computational account of concepts, control and context | Task-bounded model; not general understanding proof |
| R23-03 | Zacks et al., Event Perception | Event models and event segmentation | Multiple theories and open questions |
| R23-04 | Radvansky & Zacks, Event Model Structure and Processing | Participants, objects, space, time, causes and goals in event models | Book chapter, not universal architecture |
| R23-05 | Events in the stream of behavior (2025) | Multidimensional and multiscale event-model review | Review does not settle implementation |
| R23-06 | W3C RDF 1.2 Concepts (2026 WD) | Typed graph data model and datasets | Working Draft; not cognitive semantics |
| R23-07 | W3C RDF 1.2 Semantics | Formal entailment and graph semantics | Formal graph semantics only |
| R23-08 | W3C SPARQL 1.1 | Structured graph-pattern querying | Query language, not meaning evaluator |

## 7. Open questions

1. What observable test distinguishes a coherent semantic composition from a plausible but unsupported narrative?
2. How can one represent context-sensitive meaning while preserving stable concept identity?
3. Which semantic dimensions must remain invariant across translation, paraphrase, modality and abstraction?
4. How should the system represent concepts that have no direct sensory grounding?
5. How can role-based structural mapping avoid false analogy?
6. How should overlapping, nested and multiscale event models be reconciled?
7. How can whole-part propagation avoid circular reinforcement of an initially incorrect whole?
8. What independent metrics assess meaning construction without rewarding surface fluency?
9. How should competing integrated models be retained and selected under incomplete evidence?
10. What is the minimum sufficient representation for a task without deleting detail needed for future reinterpretation?

**Research status:** source-grounded design synthesis. No systematic meta-analysis, new experiment, implementation, local runtime validation or independent reproduction was performed for this dossier.
