# Research 42 — Abstraction Levels, Cross-Level Correspondence & Sound Concretization

**Research ID:** 42  
**Target architecture:** AL-AR04-343 — Cross-Level Representation Continuity & Grounding Audit  
**Status:** RESEARCH_GROUNDED / ARCHITECTURE_MAPPING_REQUIRED  
**Evidence rule:** cited work supports formal distinctions and design constraints; it does not prove that the proposed IThink implementation is sound or complete.

## 1. Research question

How can a system preserve semantic identity, evidence lineage, applicability, uncertainty and relevant detail while moving between concrete observations, attributes, concepts, relations, mechanisms, principles and cross-domain abstractions—and how can it detect when a reverse explanation cannot faithfully reconstruct the original concrete material?

AL-343 is a cross-owner audit layer. It does not create abstractions, concepts, ontologies, hierarchies, world models or explanations. It checks the continuity contracts between their existing owners.

## 2. Research sources

### 2.1 A taxonomy of abstraction

**Reed, S. K. (2016).** *A Taxonomic Analysis of Abstraction*. Perspectives on Psychological Science, 11(6), 817–837.  
DOI: https://doi.org/10.1177/1745691616646304  
PubMed: https://pubmed.ncbi.nlm.nih.gov/27899726/

Reed distinguishes abstraction of entities without material referents, abstraction that selects attributes from multicomponent instances, and abstraction that applies an idea across many category instances. The taxonomy makes clear that “abstraction” is not a single operation: it may concern instances, selected attributes, or categories/classes.

**Transfer hypothesis:** every level transition must declare what is abstracted: entity reference, selected attributes, category membership, relation structure, process, or rule. AL-343 must not treat a transition label such as “more abstract” as a complete semantic contract.

**Limit:** the taxonomy is a cognitive-science account, not a normative software schema.

### 2.2 Abstraction depends on context and purpose

**Hampton, J. A. (2003).** *Abstraction and context in concept representation*. Philosophical Transactions of the Royal Society B, 358, 1251–1259.  
DOI: https://doi.org/10.1098/rstb.2003.1314  
Open access: https://pmc.ncbi.nlm.nih.gov/articles/PMC1693212/

The paper discusses abstraction and context dependence in concept representation. A concept's usable representation cannot always be treated as context-free.

**Transfer hypothesis:** a cross-level mapping must carry domain, task, temporal, perspective and intended-use context. A mapping valid for one task cannot be silently reused as a universal definition.

**Limit:** psychological concept representation does not validate any particular IThink mapping.

### 2.3 Abstraction and analogy in AI

**Hofstadter/Gentner-related review: Gentner, D. and colleagues (2021).** *Abstraction and analogy-making in artificial intelligence*. Annals of the New York Academy of Sciences, 1505(1), 79–101.  
DOI: https://doi.org/10.1111/nyas.14619  
Publisher: https://nyaspubs.onlinelibrary.wiley.com/doi/10.1111/nyas.14619

The review examines symbolic, neural and probabilistic-program approaches to abstraction and analogy, and discusses limitations and evaluation challenges. It emphasizes that abstraction and analogy are difficult capabilities, not solved merely by matching surface similarity.

**Transfer hypothesis:** cross-domain correspondence must be based on typed relations, role mappings, constraints and counterexamples—not shared vocabulary or superficial resemblance alone. Every transfer claim needs an explicit validation record.

**Limit:** a review of AI approaches does not establish that IThink can form human-like abstractions.

### 2.4 Hierarchical levels and coordination of abstractions

**Abstract thought in STEM education: an integrative literature review (2025).** International Journal of STEM Education.  
https://link.springer.com/article/10.1186/s40594-025-00573-z

The review synthesizes multiple abstraction hierarchies and describes abstraction as involving recursive coordination across layers, not simply deletion of detail. It also notes that the appropriate abstraction level depends on the purpose; the highest level is not always the most useful.

**Transfer hypothesis:** AL-343 checks transitions as typed correspondences in a graph. It must preserve cross-layer links and allow different useful abstraction levels for different tasks; it must not force a single linear ladder.

**Limit:** educational models are not a universal ontology or a validated cognitive architecture.

### 2.5 Formal abstraction and concretization

**Cousot, P. & Cousot, R. (2014).** *A Galois Connection Calculus for Abstract Interpretation*. POPL 2014.  
DOI: https://doi.org/10.1145/2535838.2537850  
Author material: https://cs.nyu.edu/~pcousot/publications.www/CousotCousot-POPL14-ACM-2014-aux-mat.pdf

Abstract interpretation relates concrete and abstract domains through abstraction and concretization mappings. A Galois connection provides formal conditions for a sound correspondence; abstraction is generally an approximation and may lose precision. Soundness and completeness are distinct properties.

**Transfer hypothesis:** use explicit forward and reverse mapping contracts, approximation direction, order/constraint semantics, and soundness status. Do not claim that a reverse mapping reconstructs the original instance unless an exactness condition is established. Where a formal Galois connection is not available, mark the mapping as empirical/heuristic and do not borrow its guarantees.

**Limit:** mathematical guarantees apply only when the domains, orderings and mappings satisfy the formal assumptions. Natural-language concepts and heterogeneous scientific models do not automatically form such domains.

### 2.6 Abstraction is a spectrum, not necessarily a separate memory layer

**The schema spectrum: Emergent structures and levels of abstraction in AI and the brain (2026).** Neuron, 114(11), 1898–1907.  
DOI: https://doi.org/10.1016/j.neuron.2026.05.007  
Publisher: https://www.sciencedirect.com/science/article/pii/S0896627326003788

The perspective discusses schemas as a conceptual way to describe prior knowledge and experience along a spectrum of abstraction, rather than necessarily a distinct class of mnemonic objects.

**Transfer hypothesis:** do not create a second canonical “abstraction memory”. Represent abstraction level, mappings and schema-like organization as typed, versioned relations over existing knowledge objects and owner-managed stores.

**Limit:** a perspective article is a theoretical proposal, not consensus proof about biological memory or a design mandate for IThink.

### 2.7 Knowledge graphs and semantic integration

**Chaudhri, V. K. et al. (2022).** *Knowledge graphs: Introduction, history, and perspectives*. AI Magazine, 43(1), 17–29.  
DOI: https://doi.org/10.1002/aaai.12033  
Publisher: https://onlinelibrary.wiley.com/doi/full/10.1002/aaai.12033

The article describes knowledge graphs as a representation for organizing structured knowledge and integrating information from multiple sources.

**Transfer hypothesis:** use stable node/edge references and typed mappings to connect levels and domains. Graph connectivity alone does not establish semantic equivalence, entailment or causal identity.

**Limit:** a graph data structure is not a truth guarantee; semantics and validation remain necessary.

## 3. Cross-source synthesis

1. Abstraction can select attributes, form categories, identify relational structure, or construct general rules; these operations must be distinguished.
2. The useful level of abstraction depends on purpose and context; “higher” is not automatically “better”.
3. Cross-domain analogy requires structural/relational correspondence and counterexample testing, not surface similarity.
4. Abstraction usually loses detail. A reverse path is not automatically an inverse function.
5. Formal soundness requires explicit domains, orderings and mapping conditions; do not claim formal guarantees outside those assumptions.
6. Context, temporal scope, domain and intended use must travel with mappings.
7. Multiple levels may form a graph with alternate paths and cross-links, not one universal tree.
8. Schema-like structure should not become a duplicate canonical memory store.
9. Mapping confidence and evidence are separate from truth of the abstract claim.
10. A successful mapping audit is a statement about correspondence integrity in a declared scope, not proof of universal applicability.
11. Missing concrete detail must be reported as abstraction loss/unknown, not reconstructed by plausible completion.
12. Cross-level continuity is an integration/audit responsibility; creation and governance remain with existing owners.

## 4. Architecture mapping

| Research finding | AL-343 mechanism | Validation family |
|---|---|---|
| Distinguish abstraction operations | AL343.01–.06 | T255-001–012 |
| Context- and purpose-bound mapping | AL343.07–.12 | T255-013–024 |
| Forward/reverse correspondence | AL343.13–.19 | T255-025–042 |
| Loss, soundness and exactness | AL343.20–.25 | T255-043–060 |
| Cross-domain relation mapping | AL343.26–.30 | T255-061–072 |
| Provenance and cross-owner handoff | AL343.31–.36 | T255-073–084 |

## 5. Boundaries and unresolved questions

- AL-343 does not form concepts (AL-241), discover invariants/generalizations (AL-133), compose hierarchical models (AL-134), govern abstraction candidates and applicability (AL-326), define semantic identities/ontologies (AL-055), or manage evidence synthesis/lineage (AL-340).
- AL-343 audits cross-owner transitions and correspondence manifests only.
- It does not require all mappings to satisfy a Galois connection. Formal guarantees are permitted only when domains, orders and maps are explicitly defined and verified.
- Reverse concretization may return a set, range, template or list of source references; it must not fabricate a unique original instance.
- No universal numeric abstraction level is assumed.
- No universal abstraction quality score or transfer threshold is established.
- The precise owner APIs and schemas remain subject to review.
- The proposed architecture is L1 and has not been implemented or independently validated.

## 6. References

1. Reed, S. K. (2016). https://doi.org/10.1177/1745691616646304
2. Hampton, J. A. (2003). https://doi.org/10.1098/rstb.2003.1314
3. *Abstraction and analogy-making in artificial intelligence* (2021). https://doi.org/10.1111/nyas.14619
4. *Abstract thought in STEM education: an integrative literature review* (2025). https://link.springer.com/article/10.1186/s40594-025-00573-z
5. Cousot, P. & Cousot, R. (2014). https://doi.org/10.1145/2535838.2537850
6. *The schema spectrum: Emergent structures and levels of abstraction in AI and the brain* (2026). https://doi.org/10.1016/j.neuron.2026.05.007
7. Chaudhri, V. K. et al. (2022). https://doi.org/10.1002/aaai.12033
