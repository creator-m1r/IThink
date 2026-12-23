# Research 91 — Compositionality, Systematic Generalization, Contract-Based Design & Joint-System Validity

**Purpose:** scientific grounding for AL-AR04-392.  
**Status:** curated research dossier. Sources motivate compositional structure, systematic generalization, interface assumptions/guarantees and the distinction between local component correctness and joint-system claims. They do not provide a universal recipe for safe composition.

## 1. Systematic compositional generalization in cognition and AI

Lake, B. M. & Baroni, M. (2023). *Human-like systematic generalization through a meta-learning neural network*. Nature 623, 115–121.
- https://www.nature.com/articles/s41586-023-06668-3
- https://pmc.ncbi.nlm.nih.gov/articles/PMC10620072/

The study investigates whether learned components and rules can be recombined into novel instructions and task structures. It reports improved systematicity through meta-learning for compositionality, while noting that neural networks still struggle on systematicity tests.

**AL-392 implication:** successful performance on known members is not sufficient evidence for novel combinations. Holdout combinations and systematicity must be separately evaluated.

## 2. Structure and content in the brain

O’Reilly, R. C., Ranganath, C. & Russin, J. L. (2022). *The Structure of Systematicity in the Brain*. Current Directions in Psychological Science, 31(2), 124–130.
- https://pmc.ncbi.nlm.nih.gov/articles/PMC9246245/
- https://doi.org/10.1177/09637214211049233

The authors discuss pathways encoding abstract structure of space, events and tasks separately from pathways encoding specific content, and propose that their interaction supports systematicity and generativity.

**AL-392 implication:** preserve component/content identity separately from reusable relational structure. This is a cognitive-science proposal, not proof that a software architecture reproduces human neural mechanisms.

## 3. Compositionality and neural systems

* Tensors and compositionality in neural systems* (2019).
- https://pmc.ncbi.nlm.nih.gov/articles/PMC6939350/

This work examines how representations bind variables and values, and why representation structure matters for compositional meaning.

**AL-392 implication:** interface binding and semantic role preservation must be checked, not inferred from compatible tensor shape, type or schema alone.

## 4. Contract-based design and compositional verification

Cimatti, A. & Tonetta, S. (2015). *Contracts-refinement proof system for component-based embedded systems*. Science of Computer Programming 97, Part 3, 333–348.
- https://doi.org/10.1016/j.scico.2014.06.011

The paper describes contracts as environmental assumptions and component guarantees. Contract refinement supports compositional reasoning and stepwise verification, with proof obligations for decomposed components.

**AL-392 implication:** formal contract receipts must retain assumptions and guarantees. A proof about a component or an abstract model is not automatically a proof of an operational composite outside those assumptions.

Bartocci, E. et al. (2025). *Information-flow interfaces*. Formal Methods in System Design 66, 3–48.
- https://link.springer.com/article/10.1007/s10703-024-00447-0

The work presents formal contracts and interface theories supporting composition and refinement of assumptions and guarantees.

**AL-392 implication:** interface composition has explicit logical obligations. An interface that is syntactically compatible may still fail semantic or information-flow requirements.

## 5. Compositionality and neurocompositional computing

*Neurocompositional computing: From the Central Paradox of Cognition to a new generation of AI systems*.
- https://onlinelibrary.wiley.com/doi/full/10.1002/aaai.12065

The article discusses complex representations assembled from simpler structures and the compositionality principle, as well as limitations of purely symbolic and purely neural approaches.

**AL-392 implication:** a cognitive architecture needs explicit representation of constituent structure and composition rules; however, a theoretical framework is not a validated implementation or guarantee of general intelligence.

## 6. Systematicity is graded and architecture-dependent

O’Reilly, R. C. et al. *How Limited Systematicity Emerges: A Computational Cognitive Neuroscience Approach*.
- https://ccnlab.org/papers/OReillyPetrovCohenEtAl14.pdf

The authors argue for a spectrum of processing mechanisms between context-sensitive and more combinatorial/systematic processing, with different specialized systems contributing to cognition.

**AL-392 implication:** systematic composition should be measured over explicit dimensions and contexts, not declared as a binary universal property from a small set of successful examples.

## 7. Synthesis: supported principles and unsupported claims

Research motivates:
- explicit constituent identity and composition rules;
- systematicity tests with novel combinations;
- preservation of structure/content bindings;
- assumption/guarantee contracts for component interaction;
- exact scope for formal proof and model abstraction;
- separation of local component evidence from joint-system evidence;
- caution against assuming arbitrary generalization.

Research does **not** establish:
- that every system-level behavior is the sum of component behaviors;
- that pairwise testing captures all higher-order effects;
- that contract compatibility proves real-world system correctness;
- that aggregate component scores predict composite competence;
- that successful composition in one configuration generalizes to all unseen compositions;
- that compositionality alone produces human-like intelligence or consciousness.

## 8. Open research questions

1. How can higher-order interaction coverage be made tractable without silently assuming pairwise sufficiency?
2. Which evidence is adequate to separate semantic interface compatibility from type/schema compatibility?
3. How should uncertainty propagate through a composition graph with shared and dependent evidence?
4. How can one detect compensatory behavior that masks a persistent component defect?
5. How should dynamic reconfiguration invalidate or preserve composition-level evidence?
6. What constitutes a fair baseline for estimating synergy in a complex, stateful system?
7. How can compositional generalization be tested without conflating new combinations with new domains?
8. How should formal proofs, simulations, integration tests and field evidence be reconciled without collapsing their epistemic status?
