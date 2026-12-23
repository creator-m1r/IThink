# Research 89 — Evolutionary Identity, Self-Modeling Systems, Software Evolution & Lifelong Adaptation

**Purpose:** scientific and engineering grounding for AL-AR04-390.  
**Status:** curated research dossier. The sources motivate explicit lineage, versioned self-models and evidence-bound capability continuity; they do not prove subjective machine identity or safe autonomous self-modification.

## 1. Evolutionary identity in software architecture

*Evolution Styles: Foundations and Models for Software Architecture Evolution*.
- https://acme.able.cs.cmu.edu/pubs/uploads/pdf/sosym.pdf
- Search-accessible discussion of evolutionary identity: https://acme.able.cs.cmu.edu/pubs/uploads/pdf/sosym.pdf#page=6

The work introduces evolutionary identity: model elements at different points in an evolution path may be related as the same architectural element at different stages. Explicit identity relations support constraints and analysis across architectural versions.

**AL-390 implication:** maintain typed lineage relations between versioned elements. Do not infer identity from a shared label or path; distinguish persistent, evolved, renamed, split, merged and replaced elements.

## 2. Change as a first-class entity and history as first-class data

Nierstrasz, O., Denker, M., Gîrba, T., Lienhard, A. & Röthlisberger, D. *Change-Enabled Software Systems*.
- https://rmod-files.lille.inria.fr/Team/Texts/Papers/Nier08b-bookchapter-ChangeEnabledSoftware.pdf

The authors argue for platforms that represent change explicitly, expose system models at runtime, analyze system evolution and make change history available as a first-class artifact.

**AL-390 implication:** compare immutable version snapshots and explicit change records; treat the change event chain and historical evidence as durable data, not transient deployment notes.

## 3. Reflective systems and runtime models

*Reflective Systems Need Models at Run Time* (2016).
- https://ceur-ws.org/Vol-1742/MRT16_paper_10.pdf

The paper examines computationally reflective systems that collect, inspect, retain and analyze information about their structure and behavior, and discusses the challenges of deciding which models are fixed or variable.

**AL-390 implication:** runtime self-description and self-modification are separate. A model describing a component does not prove that the component is correctly loaded, operational or safe to change. Introspection needs external evidence and bounded claims.

## 4. Self-model for embodied artificial intelligence

Jiang, S. et al. *Self Model for Embodied Artificial Intelligence*.
- https://taoshida11.github.io/Selfmodel/origin.html

The report proposes a computational self-model for embodied AI covering body/state, capability, memory, actions and identity, and discusses perception, prediction, memory and decision as interacting parts.

**AL-390 implication:** technical self-models need explicit component/capability/state representations and temporal updates. The proposal is an architecture research contribution, not evidence that any particular system has subjective self-awareness.

## 5. Lifelong open-ended learning and cognitive architectures

Romero, A., Bellas, F. & Duro, R. J. (2023). *A Perspective on Lifelong Open-Ended Learning Autonomy for Robotics through Cognitive Architectures*. Sensors, 23(3), 1611.
- https://www.mdpi.com/1424-8220/23/3/1611
- https://doi.org/10.3390/s23031611

The review compares cognitive architectures and notes that no surveyed architecture fully solves lifelong open-ended learning autonomy. Contextual memory, learning, attention and motivation are among the functions considered important.

**AL-390 implication:** long-term capability continuity needs contextual evidence and ongoing evaluation; architecture labels or theoretical coverage do not establish validated lifelong competence.

## 6. Self-evolving computing systems

*The Vision of Self-Evolving Computing Systems*.
- https://journals.sagepub.com/doi/abs/10.3233/JID-220003
- https://www.researchgate.net/publication/359971381_The_Vision_of_Self-Evolving_Computing_Systems

The vision proposes self-representation, environmental/context awareness and evolutionary learning mechanisms for adaptation to new goals and constraints, while discussing the transition from human-driven software evolution to increasingly automated processes.

**AL-390 implication:** distinguish architecture proposal, candidate change, sandbox evidence, approval and deployment. AL-390 deliberately does not automate this evolution loop.

## 7. Self-evolving embodied AI: current limitations

*Self-evolving embodied AI*. National Science Review (2026).
- https://pmc.ncbi.nlm.nih.gov/articles/PMC13826015/
- https://academic.oup.com/nsr/article/13/21/nwag662/9013652

The review discusses co-evolution among memory, task, environment prediction, embodiment adaptation and model architecture. It characterizes model self-evolution as comparatively under-explored and highlights unresolved challenges involving convergence, stability, safety, alignment and limited empirical validation.

**AL-390 implication:** proposed self-improvement must not be reported as achieved improvement. Architecture changes need version-pinned independent evidence, regression checks, explicit scope and human governance.

## 8. Cognitive digital thread and model versioning

Wu, S. et al. (2025). *Cognitive digital thread tool-chain for model versioning in model-based systems engineering*. Advanced Engineering Informatics, 67, 103490.
- https://www.sciencedirect.com/science/article/abs/pii/S1474034625003830
- https://doi.org/10.1016/j.aei.2025.103490

The paper addresses model evolution, change/conflict history and versioning across heterogeneous MBSE data structures and semantics, emphasizing interoperability challenges.

**AL-390 implication:** version identifiers and file hashes are insufficient when model semantics, units, relations and contracts differ. Migration and cross-model correspondence need explicit semantic mappings.

## 9. Self-understanding and self-extension in robotics

Wyatt, J. L. et al. *Self-Understanding & Self-Extension: A Systems and Representational Approach*.
- https://home.nr.no/~plison/pdfs/cogx/ieee.tamd.architectures.main.pdf
- https://www.robots.ox.ac.uk/~nickh/papers/wyattetal2010tamd.pdf

The authors describe explicit representations of what a system knows and does not know, and how its understanding changes under action. Their robotic systems demonstrate limited forms of autonomous mental development/self-extension.

**AL-390 implication:** track capability gaps, uncertainty and evidence changes rather than presenting a single undifferentiated "self-improvement" score.

## 10. Synthesis: principles supported and claims not supported

The sources motivate:
- explicit identity relations across architecture versions;
- first-class change records and immutable evolution history;
- runtime models whose claims are checked against observations;
- typed capability and limitation representations;
- contextual and longitudinal evaluation;
- semantic interoperability across heterogeneous models;
- separation of proposed self-evolution from deployed, verified changes.

They do **not** establish that:
- identical names or code ancestry prove equivalent behavior;
- successful migration proves semantic preservation;
- a passing test proves all capability boundaries;
- a system can safely modify itself without external governance;
- an improved benchmark implies general competence improvement;
- technical continuity proves subjective identity or consciousness.

## 11. Open research questions

1. What formal relation best captures component identity through repeated split/merge/replacement cycles?
2. How can capability continuity be quantified without collapsing domain, environment, reliability, safety and resource dimensions?
3. How should evidence invalidation propagate through deep dependency graphs without excessive recomputation?
4. Which independent validation designs are sufficient for long-lived cognitive systems with changing tasks?
5. How should the system represent intentional capability narrowing when a safety property improves but utility decreases?
6. How can a unified cognitive identity be preserved across process restarts, hardware changes and distributed execution without conflating technical instance IDs?
7. How should semantic migration be verified when data and model representations are structurally heterogeneous?
