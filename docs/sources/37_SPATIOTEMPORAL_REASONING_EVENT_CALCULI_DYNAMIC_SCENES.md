# Research 37 — Spatiotemporal Reasoning, Event Calculi, Dynamic Scene Understanding & Robotics

**Supports:** AL-AR04-449.  
**Evidence status:** selected design dossier, not a systematic review or meta-analysis.

## 1. Neuro-symbolic spatiotemporal reasoning

### 1.1 Lee, Jae Hee; Sioutis, Michael; Ahrens, Kyra; Alirezaie, Marjan; Kerzel, Matthias; Wermter, Stefan (2023). “Neuro-Symbolic Spatio-Temporal Reasoning.” In *Compendium of Neurosymbolic Artificial Intelligence*.
- DOI: https://doi.org/10.3233/FAIA230151
- Contribution: surveys the role of spatial and temporal knowledge in physical-world interaction and task planning; discusses qualitative spatial/temporal reasoning and neural-symbolic integration.
- Architectural implication: retain explicit symbolic relations and constraints while allowing perceptual systems to supply uncertain observations; the two representations should interact without collapsing into one opaque score.
- Limitation: chapter-level overview, not an empirical demonstration of a complete cognitive architecture.
- Source: https://journals.sagepub.com/doi/pdf/10.3233/FAIA230151

## 2. Temporal interval and event reasoning

### 2.1 Allen, James F.; Koomen, Johannes A. G. M. (1983). “Planning Using a Temporal World Model.” *Proceedings of IJCAI-83*, 741–746.
- Contribution: interval-based temporal world model supporting actions with duration, overlapping events, partial temporal constraints and hypothetical reasoning.
- Architectural implication: represent durative events and partial orders; do not serialize every event or force a total ordering when not required.
- Limitation: foundational formalism; computational and representational choices must be selected for each application.
- Source: https://ijcai.org/proceedings/1983/0180.pdf

### 2.2 Freksa, Christian (1992). “Temporal reasoning based on semi-intervals.” *Artificial Intelligence*, 54(1–2), 199–227.
- DOI: https://doi.org/10.1016/0004-3702(92)90090-K
- Contribution: introduces semi-interval reasoning and conceptual neighborhoods, enabling reasoning with coarse/incomplete event information.
- Architectural implication: allow uncertain/incomplete event boundaries and qualitative transitions without inventing precise timestamps.
- Limitation: specific qualitative temporal algebra; tractability guarantees apply only to defined subsets.
- Source: https://www.sciencedirect.com/science/article/abs/pii/000437029290090K

### 2.3 Knez, Timotej; Žitnik, Slavko (2023). “Event-Centric Temporal Knowledge Graph Construction: A Survey.” *Mathematics*, 11(23), 4852.
- DOI: https://doi.org/10.3390/math11234852
- Contribution: reviews event-centric temporal knowledge graph construction and the need to represent time-related information beyond static fact triples.
- Architectural implication: event records and temporal qualification are first-class structures; preserve event identity, temporal extent and relations.
- Limitation: knowledge-graph construction survey; not a universal model of time or cognition.
- Source: https://www.mdpi.com/2227-7390/11/23/4852

### 2.4 Stanford Encyclopedia of Philosophy (2024). “Temporal Logic.”
- Contribution: explains instant-based and interval-based models, including interval relations and the distinction between temporal structures.
- Architectural implication: do not assume instants are sufficient for durative processes; select a temporal ontology that matches the domain.
- Limitation: philosophical reference article, not a system implementation specification.
- Source: https://plato.stanford.edu/entries/logic-temporal/

## 3. Spatial and qualitative relation reasoning

### 3.1 Ligozat, Gérard; Mitra, Debasis; Condotta, Jean-François (2003). “Spatial and Temporal Reasoning: Beyond Allen's Calculus.” AAAI Spring Symposium Technical Report.
- Contribution: reviews qualitative spatial and temporal calculi, consistency questions, relation networks and computational properties.
- Architectural implication: topological/qualitative relations complement metric geometry; consistency and complexity are calculus-dependent.
- Limitation: overview of formalisms, not a single unified spatial theory.
- Source: https://cdn.aaai.org/Symposia/Spring/2003/SS-03-03/SS03-03-009.pdf

## 4. Event cognition and anticipatory reasoning

### 4.1 “A cognitive architecture theory of anticipatory thinking” (2022).
- Source: https://onlinelibrary.wiley.com/doi/full/10.1002/aaai.12102
- Contribution: argues that anticipatory thinking depends on event cognition and representations of temporally extended events, not only instantaneous states.
- Architectural implication: a unified cognitive system needs reusable event representations for memory, anticipation, narrative decomposition and monitoring.
- Limitation: theoretical cognitive architecture proposal; not evidence that a specific machine implementation has human-like event cognition.

## 5. Dynamic spatiotemporal knowledge graphs

### 5.1 “From data fusion to dynamic reasoning: A survey on spatio-temporal knowledge graph construction and embedding methods” (2025). *Neurocomputing*, 658, 131590.
- DOI: https://doi.org/10.1016/j.neucom.2025.131590
- Contribution: surveys spatiotemporal knowledge graph construction from data fusion and semantic modeling through dynamic reasoning.
- Architectural implication: represent temporal evolution and spatial context as structured dependencies; keep learned representations distinct from canonical facts and evidence.
- Limitation: survey of a developing research field; embedding performance does not establish transparent causal understanding.
- Source: https://www.sciencedirect.com/science/article/pii/S0925231225022623

## 6. Synthesis for AL-449

The selected sources motivate:
1. Explicit coordinate frames, transforms, units and calibration lineage.
2. Event-centered temporal intervals, partial orders, overlap and concurrency.
3. Distinction between event time, observation time, ingestion time and processing time.
4. Separate qualitative topology and quantitative metric geometry.
5. Trajectories as time-indexed hypotheses with gaps, identity uncertainty and provenance.
6. Explicit synchronization and uncertainty for heterogeneous sensor streams.
7. Separation of temporal precedence from causal dependence.
8. Separation of geometric reachability, dynamic feasibility, safety and authorization.
9. Reproducible comparison of observed and predicted spatiotemporal evolution.
10. Canonical model and durable history ownership remains with AL-423, AL-418 and AL-413.

## 7. Evidence limits

This dossier is a curated design input, not a systematic literature search, formal evidence grading, meta-analysis or independent reproduction. Qualitative calculi have domain-specific expressivity and computational complexity. Temporal and spatial models may be uncertain, partial, multi-scale or non-Euclidean. Robotics examples motivate engineering safeguards but do not validate this cognitive architecture. AL-449 remains a proposed specification until implemented and independently tested.
