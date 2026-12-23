# Research 117 — Episodic Memory, Experience Consolidation and Temporal World Models

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-418.  
**Status:** public research and standards sources reviewed; applicability and limitations recorded.

## 1. Tulving (2002), Episodic Memory: From Mind to Brain
- Annual Review of Psychology 53:1–25.
- https://www.annualreviews.org/content/journals/10.1146/annurev.psych.53.100901.135114
- The review traces the episodic-memory construct and its distinction from semantic memory, including the later emphasis on self, subjective time and recollective experience.
- **AL-418 implication:** represent particular situated occurrences separately from generalized facts and concepts.
- **Limit:** human subjective recollection and autonoetic consciousness are not engineering requirements that can be inferred from a database architecture.

## 2. Nolden et al. (2024), Prediction error and event segmentation in episodic memory
- Neuroscience & Biobehavioral Reviews, 157, 105533.
- https://www.sciencedirect.com/science/article/pii/S0149763424000010
- The review discusses event segmentation and prediction error as contributors to forming meaningful episodic representations.
- **AL-418 implication:** boundary detection may use state transitions and prediction error, but segmentation must retain uncertainty and context.
- **Limit:** this review does not establish one universally correct segmentation algorithm or a fixed episode granularity.

## 3. Dong, Lu, Norman & Michelmann (2025), Towards large language models with human-like episodic memory
- Trends in Cognitive Sciences 29(10), 928–941.
- https://doi.org/10.1016/j.tics.2025.06.016
- The review identifies dynamic memory updating, event segmentation, selective encoding and retrieval, temporal contiguity and competition at retrieval as important properties for evaluating episodic-memory-augmented language models. It also notes limitations in current computational approaches and the need for more realistic benchmarks.
- **AL-418 implication:** evaluate more than simple question-answer retrieval; include temporal structure, event boundaries, selective encoding, competing memories and updating.
- **Limit:** the article is a research review, not an implementation specification or evidence that a particular architecture reproduces human memory.

## 4. Episodic representation: A mental models account
- https://pmc.ncbi.nlm.nih.gov/articles/PMC9355728/
- Proposes that episodic representations can be understood as structured event models with spatiotemporal organization, context-dependent boundaries and linked event sequences.
- **AL-418 implication:** preserve event structure, temporal intervals, context and relations rather than storing only prose summaries.
- **Limit:** a theoretical account does not settle all debates about the cognitive architecture of memory.

## 5. W3C PROV-O — The PROV Ontology (W3C Recommendation)
- https://www.w3.org/TR/prov-o/
- PROV-O represents provenance using entities, activities and agents, with relations for generation, derivation, usage, association and attribution. It is extensible for domain-specific provenance.
- **AL-418 implication:** episode and consolidation artifacts should record source entities, transformation activities, responsible agents and derivation chains.
- **Limit:** PROV-O is a provenance model, not an episodic-memory schema, temporal database engine or truth-validation mechanism.

## 6. W3C PROV Primer
- https://www.w3.org/TR/prov-primer/
- Explains usage/generation, responsibility, time, alternate entity descriptions and collections within provenance descriptions.
- **AL-418 implication:** preserve provenance across source versions, transformed summaries and collections of event traces.
- **Limit:** domain-specific epistemic statuses and memory lifecycle policies must be designed separately.

## 7. Generative model of memory construction and consolidation (Nature Human Behaviour)
- https://www.nature.com/articles/s41562-023-01799-z
- The publication describes a computational account connecting initial encoding, gradual consolidation, extraction of statistical regularities, relational inference and generalization.
- **AL-418 implication:** distinguish rapid event capture from slower abstraction and generalization; retain individual episode traces alongside consolidated patterns.
- **Limit:** a theoretical computational model is not a universal biological consensus and does not prescribe an IThink data structure.

## 8. What Constitutes an Episode in Episodic Memory? (Ezzyat & Davachi)
- https://pmc.ncbi.nlm.nih.gov/articles/PMC4451827/
- Discusses event segmentation and how event boundaries relate to associative memory for information within versus across events.
- **AL-418 implication:** segmentation choices can affect which details are associated; boundary decisions should be inspectable and revisable.
- **Limit:** experimental findings from narrative tasks do not directly determine episode boundaries for industrial, software or conversational data.

## 9. Architectural conclusions for IThink

1. Store unique event occurrences independently of summaries and semantic generalizations.
2. Represent episode segmentation as versioned, context-sensitive hypotheses.
3. Preserve temporal and spatial structure, participants, goals, actions and outcomes where evidenced.
4. Keep source observation, reported account, inference, hypothesis, summary and reconstruction epistemically distinct.
5. Consolidate gradually into new derived artifacts while retaining source episodes and counterexamples.
6. Retrieval must model competition among candidates and temporal/contextual relevance.
7. Similarity is a retrieval cue, not proof of event identity or causal equivalence.
8. Experience transfer requires explicit context and precondition checks.
9. Temporal world models should preserve both represented-world validity time and record/update time.
10. Provenance should cover entities, activities, agents and derivation transformations.
11. Corrections should add versioned knowledge rather than rewrite historical records.
12. Retention, deletion, privacy and access require separate governance.

## 10. Non-claims

- No claim that IThink has subjective recollection, selfhood or consciousness.
- No claim that episode boundaries can always be determined uniquely.
- No claim that generated reconstructions reproduce a witnessed event.
- No claim that semantic generalization is always correct or should replace individual traces.
- No claim that W3C PROV-O validates factual truth.
- No claim that AL-418 algorithms are biologically equivalent to hippocampal or cortical processes.
- No claim that this specification has been implemented or empirically validated.
