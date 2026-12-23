# Research 122 — World Model Construction, Knowledge Integration and Semantic-Causal Understanding

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-423.  
**Status:** survey literature and W3C specifications reviewed; draft maturity and limitations recorded.

## 1. Liu et al. (2024), Overview of Knowledge Reasoning for Knowledge Graph
- DOI: https://doi.org/10.1016/j.neucom.2024.127571
- *Neurocomputing*, 585, 127571.
- Reviews knowledge graph reasoning and highlights causal, temporal and commonsense knowledge as complementary to simple triples.
- **AL-423 implication:** world representation must model typed relations plus temporal and causal semantics; a triple-only representation is insufficient for complex processes.
- **Limit:** survey of knowledge graph reasoning, not a validated blueprint for a unified cognitive world model.

## 2. Jarnac, Chabot & Couceiro (2024), Uncertainty Management in the Construction of Knowledge Graphs: A Survey
- https://arxiv.org/abs/2405.16929
- Surveys uncertainty introduced by extraction, noisy sources, conflicting information, alignment and graph completion.
- **AL-423 implication:** preserve uncertainty from extraction through integration and downstream inference; conflict resolution cannot be postponed until after information is flattened.
- **Limit:** knowledge-graph construction focus; does not define universal uncertainty semantics.

## 3. Liang et al. (2024), A Survey of Knowledge Graph Reasoning on Graph Types: Static, Dynamic, and Multi-Modal
- DOI: https://doi.org/10.1109/TPAMI.2024.3417451
- *IEEE TPAMI*, 46(12), 9456–9478.
- Reviews static, temporal/dynamic and multimodal graph reasoning.
- **AL-423 implication:** represent time and modality explicitly; model evolution and multimodal evidence require their own semantics.
- **Limit:** survey taxonomy does not prescribe one canonical implementation.

## 4. Cai et al. (2024), A Survey on Temporal Knowledge Graph: Representation Learning and Applications
- https://arxiv.org/abs/2403.04782
- Reviews temporal knowledge graph representations, dynamic facts and applications.
- **AL-423 implication:** facts should carry time semantics and model versions; static graph assumptions are insufficient for changing entities and relations.
- **Limit:** representation-learning survey; AL-423 deliberately does not assume embeddings are the canonical source of truth.

## 5. W3C Shapes Constraint Language (SHACL), Recommendation
- https://www.w3.org/TR/shacl/
- Defines graph-shape validation and validation reports over RDF graphs.
- **AL-423 implication:** typed constraints, cardinalities, property requirements and structured validation reports can be represented as explicit, testable contracts.
- **Limit:** SHACL conformance checks graph constraints; it does not prove empirical truth or causal correctness.

## 6. W3C SHACL 1.2 Rules, Working Draft (2026)
- https://www.w3.org/TR/2026/WD-shacl12-rules-20260716/
- Describes declarative rules for deriving RDF data and query evaluation; it is a Working Draft, not a final Recommendation.
- **AL-423 implication:** inference should be rule-based, versioned, bounded and produce a separate derivation graph. Recursive rules require cycle and termination controls.
- **Limit:** working draft status and formal language scope; adoption must track later specification changes.

## 7. W3C PROV-O: The PROV Ontology
- https://www.w3.org/TR/prov-o/
- Provides an ontology for representing entities, activities, agents and provenance relations.
- **AL-423 implication:** provenance should be first-class and traceable across source artifacts, extraction activities, transformations and derived assertions.
- **Limit:** provenance vocabulary does not assess source truth or reliability by itself.

## 8. Research synthesis and design decisions

1. Use typed assertions rather than unqualified triples as the only knowledge unit.
2. Separate source artifacts, assertions, entities, relation schemas, rules, inferences and model versions.
3. Represent valid time and record time separately; preserve uncertain intervals.
4. Keep spatial reference systems and measurement context attached to geometry.
5. Treat causal semantics as distinct from association and prediction.
6. Preserve uncertainty and conflicts through source integration and inference.
7. Use explicit constraints and validation reports, while not confusing structural validity with empirical truth.
8. Keep derived assertions separate and traceable to premises and rule versions.
9. Preserve alternative world models when evidence does not justify a unique resolution.
10. Use governance for durable model revision, retraction and policy changes.

## 9. Non-claims

- No claim that a knowledge graph alone constitutes understanding.
- No claim that ontology consistency proves the model is true.
- No claim that correlation establishes causation.
- No claim that graph completion or embeddings are reliable evidence without validation.
- No claim that SHACL or provenance vocabulary verifies source truth.
- No claim that AL-423 is implemented or empirically validated.
