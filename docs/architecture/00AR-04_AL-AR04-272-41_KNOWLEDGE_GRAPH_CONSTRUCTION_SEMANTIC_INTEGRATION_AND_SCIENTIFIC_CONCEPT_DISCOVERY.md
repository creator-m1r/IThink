# AL-AR04-272-41 — Knowledge Graph Construction, Semantic Integration and Scientific Concept Discovery

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-050, AL-071, AL-073, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-164, AL-210, AL-272-29–40  
**Canonical owners:** AL-050 evidence/provenance; AL-071 applicability/authority; AL-073 competency registry; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-122 alternative explanations and latent common causes; AL-130 discrepancy diagnosis; AL-131 hypothesis lifecycle; AL-164 dynamic latent-state reconstruction; AL-210 construct validity; AL-272-29 semantic-preserving compilation; AL-272-32 transfer/applicability; AL-272-38 causal reasoning; AL-272-40 scientific evidence synthesis  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a governed pipeline that converts source-grounded scientific material, experimental observations, structured datasets and existing canonical knowledge into a contextual, temporal and provenance-preserving semantic graph.

The graph represents:
- entities and identity;
- concepts, definitions and terminology;
- attributes, quantities, units and measurement conditions;
- typed relations and semantic roles;
- processes, events, states and state transitions;
- mechanisms, causal structures and intervention contexts;
- hypotheses, models, laws, rules and mathematical statements;
- evidence, claims, observations, interpretations and disagreements;
- temporal validity and changing scientific understanding;
- uncertainty, ambiguity, applicability and unresolved alternatives;
- cross-domain analogies and structurally reusable patterns.

The graph represents what sources and observations state, under which conditions, with what support and uncertainty. It does not convert every extracted statement into an accepted fact.

## 2. Research basis and standards

1. Hofer et al. (2024), Construction of Knowledge Graphs: Current State and Challenges. Reviews metadata, source acquisition, ontology management, entity/relation extraction, entity resolution, fusion and incremental maintenance. https://doi.org/10.3390/info15080509
2. Choi & Jung (2025), Knowledge Graph Construction: Extraction, Learning, and Evaluation. https://doi.org/10.3390/app15073727
3. Jarnac, Chabot & Couceiro (2025), Uncertainty Management in the Construction of Knowledge Graphs: A Survey. Reviews uncertainty in extraction, alignment, fusion and graph completion. https://doi.org/10.4230/TGDK.3.1.3
4. Nicholson & Greene (2020), Constructing knowledge graphs and their biomedical applications. https://doi.org/10.1016/j.csbj.2020.05.017
5. W3C PROV-O: provenance representation using entities, activities and agents. https://www.w3.org/TR/prov-o/
6. W3C SHACL: validation of data graphs against shapes graphs with structured validation reports. https://www.w3.org/TR/shacl/
7. W3C OWL 2: formal ontology language with classes, properties, individuals and defined semantics. https://www.w3.org/TR/owl2-overview/
8. W3C RDF 1.2 Concepts: graph-based data model and dataset concepts. https://www.w3.org/TR/rdf12-concepts/
9. Zhu et al. (2024), survey of knowledge graph entity alignment. https://doi.org/10.1007/s10462-024-10866-4
10. Scientific knowledge graph survey, National Science Review (2026): heterogeneous-source integration, entity/relation extraction, ontology alignment and maintenance; limitations of simple triples for continuous processes, context, uncertainty, conflicts and retractions. https://academic.oup.com/nsr/article/13/8/nwag140/8507209

These standards are interoperability and validation resources, not a requirement to adopt an RDF triple store or OWL reasoner. IThink may use relational tables, typed graph structures or another representation if semantics, identity, provenance, constraints and interchange are preserved. No storage technology is mandated before inspecting existing SQL schemas and AL-113 contracts.

## 3. Scope and non-goals

### In scope
- source-grounded entity and concept extraction;
- entity resolution and canonical identity proposals;
- term, alias, abbreviation and multilingual label management;
- definition and sense disambiguation;
- typed relation, event and process extraction;
- n-ary relations and contextual qualifiers;
- quantities, dimensions, units and coordinate systems;
- causal and mechanistic relation proposals;
- graph provenance and evidence attachment;
- uncertainty, ambiguity and conflicting claims;
- ontology/schema alignment;
- incremental updates and versioning;
- graph integrity and semantic constraint validation;
- scientific concept and relation discovery;
- cross-domain structural pattern discovery;
- query and explanation paths;
- graph-quality evaluation and human review.

### Out of scope
- replacing AL-113 World Model;
- creating a parallel canonical entity registry;
- creating a second evidence or source registry;
- treating extracted text as verified fact;
- treating embedding similarity as identity proof;
- automatic ontology or canonical-world-model mutation;
- automatic hypothesis promotion;
- inferring causality from correlation alone;
- flattening continuous processes into context-free triples;
- treating absence of an edge as evidence that a relation does not exist;
- using graph centrality, node degree or popularity as truth or importance;
- replacing AL-272-40 evidence synthesis;
- autonomous self-modification of algorithms or permissions.

## 4. Canonical ownership and boundaries

AL-272-41 owns construction workflow contracts, contextual relation records, alignment proposals, graph validation reports, discovery candidates and explainable graph projections.

Canonical owners remain:
- AL-113: canonical world model and accepted entity/relation/state representation.
- AL-050: source, evidence, provenance and lifecycle.
- AL-107: uncertainty representation.
- AL-131: hypothesis identity, status, challenge and adjudication.
- AL-122: latent common causes and competing explanations.
- AL-130: discrepancy diagnosis.
- AL-210: construct and measurement validity.
- AL-272-29: source-to-algorithm semantic preservation.
- AL-272-32: cross-domain transfer and applicability.
- AL-272-38: causal query, mechanism and intervention semantics.
- AL-272-40: multi-study evidence synthesis and certainty.
- AL-073: competency identity and registry.

A candidate node is not automatically a canonical entity. A candidate relation is not automatically a canonical world fact. Proposals go to the owning system and retain its decision and canonical reference.

## 5. Conceptual graph model

G = (V, E, Q, P, T, U, C, H, L)

- V — entity, concept, event, process, state, model, hypothesis and quantity nodes;
- E — typed directed, undirected, n-ary or qualified relations;
- Q — qualifiers and contextual conditions;
- P — provenance and evidence references;
- T — temporal validity and observation time;
- U — uncertainty and epistemic status;
- C — constraints, ontology contracts and semantic types;
- H — immutable graph revision history;
- L — links to canonical owners and source lineage.

Do not force all information into binary subject-predicate-object triples. A simple triple may be a projection only when it preserves meaning. Richer records are required when a relation depends on multiple participants, quantities, intervals, conditions, instruments, roles or evidence.

## 6. Semantic object types

### Node types
PHYSICAL_ENTITY, BIOLOGICAL_ENTITY, MATERIAL, CHEMICAL_SUBSTANCE, DEVICE_OR_MACHINE, COMPONENT, ABSTRACT_CONCEPT, SCIENTIFIC_CONSTRUCT, PROPERTY, QUANTITY, UNIT, MEASUREMENT, OBSERVATION, EVENT, PROCESS, STATE, MECHANISM, MODEL, THEORY, LAW_OR_PRINCIPLE, HYPOTHESIS, METHOD, EXPERIMENT, DATASET, SOURCE, CLAIM, EVIDENCE_ITEM, MATHEMATICAL_OBJECT, ALGORITHM, DOMAIN, CONTEXT, PLACE_OR_ENVIRONMENT, TIME_INTERVAL.

Node type is semantic, not merely a label. Incompatible typing requires explicit multiple-typing or unresolved-classification state.

### Relation types
IS_A, INSTANCE_OF, PART_OF, HAS_PART, SUBCLASS_OF, HAS_PROPERTY, MEASURED_BY, HAS_VALUE, HAS_UNIT, LOCATED_IN, OCCURS_DURING, PRECEDES, FOLLOWS, CAUSES, CONTRIBUTES_TO, ENABLES, INHIBITS, INCREASES, DECREASES, CORRELATED_WITH, ASSOCIATED_WITH, INTERACTS_WITH, TRANSFORMS_INTO, PRODUCES, CONSUMES, PARTICIPATES_IN, HAS_INPUT, HAS_OUTPUT, DEPENDS_ON, CONSTRAINS, IMPLEMENTS, REALIZES, EXPLAINS, PREDICTS, SUPPORTS, CHALLENGES, CONTRADICTS, DERIVED_FROM, MEASURED_IN, APPLIES_UNDER, ANALOGOUS_TO, MAPPED_TO, SAME_AS_CANDIDATE, ALTERNATIVE_TO, UNKNOWN_RELATION.

Each relation type has a formal meaning, domain/range expectations, directionality, symmetry/transitivity properties where applicable, required qualifiers and validation rules. Predicate choice cannot be based only on plausible wording.

### Relation record
A relation record preserves:
- immutable candidate ID;
- subject and object IDs;
- predicate/type and schema version;
- participant roles for n-ary relations;
- directionality and polarity;
- modality: asserted, possible, necessary, conditional, hypothetical or negated;
- conditions and context;
- temporal interval;
- quantity and unit qualifiers;
- source span and extraction lineage;
- evidence and study references;
- epistemic status and uncertainty;
- alternative relation candidates;
- validation findings;
- revision history;
- canonical owner and promotion decision, if any.

## 7. Contextual and n-ary relation representation

Many scientific relations cannot be represented safely as context-free binary edges.

Example: “Material A exhibited increased fatigue resistance compared with material B under test protocol P, temperature T, load spectrum L and surface condition S.”

Represent both materials, measured property and operational definition, comparator, test event/protocol, temperature, load spectrum, surface state, sample preparation, instrument, result, uncertainty and source.

Use event/reification/context nodes or typed n-ary relation records. A simplified edge is a derived view linked to the full contextual relation. Never reduce this to an unconditional BETTER_THAN relation.

## 8. Source-grounded extraction pipeline

Stages:
1. source acquisition and immutable source identity;
2. document/version and section segmentation;
3. text/table/figure/data extraction;
4. candidate entity and concept mention detection;
5. mention span and local context capture;
6. candidate type assignment;
7. definition and sense extraction;
8. candidate relation/event extraction;
9. polarity, modality, quantifier and condition extraction;
10. temporal and numerical qualifier extraction;
11. source-to-candidate provenance binding;
12. entity resolution and terminology alignment;
13. semantic and schema validation;
14. uncertainty and conflict registration;
15. candidate graph revision creation;
16. human/owner review where required;
17. canonical submission and decision capture.

Each stage records algorithm version, configuration, source revision, input/output identifiers and error status. LLM output is candidate extraction, not source evidence. Exact supporting spans must be retrievable. Ungrounded candidates are rejected or explicitly marked UNGROUNDED_CANDIDATE.

## 9. Entity identity and resolution

Distinguish entity mention, lexical term, concept/sense, real-world entity, canonical entity reference, entity candidate and identity assertion.

Candidate identity features include stable external identifiers, authoritative identifiers, definitions, type compatibility, domain/context, aliases, attributes, relations, source provenance and temporal/version data.

Lexical overlap, edit distance, transliteration, embeddings, shared attributes and graph neighborhoods are candidate-generation signals only.

Resolution outcomes:
EXACT_CANONICAL_MATCH, SAME_ENTITY_CONFIRMED, SAME_CONCEPT_DIFFERENT_LABEL, RELATED_NOT_IDENTICAL, DISTINCT_ENTITIES, AMBIGUOUS_SENSE, POSSIBLE_MATCH_REVIEW, NO_MATCH_FOUND, INSUFFICIENT_INFORMATION.

A merge proposal records affected IDs, source assertions, semantic consequences, reversibility plan and owner approval. Preserve original mentions and identity lineage.

## 10. Concept and terminology management

Represent a concept separately from labels:
- preferred label;
- alternative labels;
- abbreviations;
- synonyms with exact synonym type;
- translations;
- historical labels;
- deprecated labels;
- homonyms;
- definitions and scope notes;
- domain, source, language and temporal validity;
- competing definitions.

Synonym categories distinguish exact synonym, near synonym, broader term, narrower term, related term, acronym, translation, historical term and colloquial label. Broader or related terms must never be silently treated as exact synonyms.

One string may refer to multiple concepts. Disambiguation uses local context, domain, type, definitions, relations and source-specific usage.

## 11. Definitions and concept evolution

Every definition has concept ID, definition ID, literal text and language, formal constraints where available, source/location, authority context if known, domain, intended use, valid time, record time, status and alternative definitions.

Concepts may evolve. Do not overwrite older definitions. A new definition can refine, broaden, narrow, contradict or replace a prior definition in a declared scope. Preserve history and identify downstream relations whose interpretation changes.

## 12. Relation extraction and semantic roles

Extract predicate and semantic type, subject/object roles, direction and inverse, negation and polarity, modality and conditionality, quantifiers and scope, agent/patient/instrument/material/location/time roles, evidence span and cross-sentence references.

“A may cause B” is not equivalent to “A causes B.” “No evidence of A causing B” is not equivalent to “A does not cause B.” “A was not observed” is not equivalent to “A is absent.”

When direction, scope, polarity or modality is unresolved, retain alternatives or abstain rather than normalize away uncertainty.

## 13. Events, processes and state transitions

Represent processes with participants and semantic roles, inputs/outputs, preconditions, state transitions, temporal extent, location/environment, rates/parameters, causal/mechanistic claims, measurement procedures, exceptions and failure modes.

A process may be continuous, discrete, cyclic, stochastic, hybrid or event-driven. A static edge is insufficient when dynamics matter.

State transitions bind source state, transition event/mechanism, destination state, guard conditions, time/duration, probability or uncertainty where justified, observation method and evidence.

Dynamic latent-state inference routes through AL-164. Predictive state forecasts route through AL-272-37. Causal mechanism claims route through AL-272-38.

## 14. Quantities, units and measurement semantics

Represent quantity dimension, unit/system, value type (scalar, vector, tensor, interval, distribution, category), coordinate frame, reference datum, precision/uncertainty, calibration/instrument, procedure, sampling/aggregation method, valid range and conditions.

Unit conversion must be dimensionally valid and reproducible. Dimensional equivalence does not imply construct equivalence. Coordinate frames and sign conventions remain explicit.

Measurement claims route to AL-210. Measurement uncertainty routes to AL-107. Approximate or context-specific values must not silently become exact constants.

## 15. Causal, associative and mechanistic semantics

Maintain separate relation families:
OBSERVED_ASSOCIATION, STATISTICAL_DEPENDENCE, TEMPORAL_PRECEDENCE, CAUSAL_CANDIDATE, IDENTIFIED_CAUSAL_EFFECT, MECHANISTIC_LINK, INTERVENTION_EFFECT, COUNTERFACTUAL_RELATION, UNKNOWN_CAUSAL_STATUS.

A causal edge requires a causal contract: target population, variables, graph/model assumptions, confounders, selection/measurement processes, identification argument and evidence. Correlation, temporal order, wording or graph proximity is insufficient.

Causal interpretation routes to AL-272-38. Alternative common causes route to AL-122. Discrepancies route to AL-130. Hypothesis status routes to AL-131.

## 16. Epistemic status and uncertainty

Assertion kinds:
DIRECT_SOURCE_ASSERTION, OBSERVATION_REPORTED, MEASURED_RESULT, DERIVED_RESULT, AUTHOR_INTERPRETATION, HYPOTHESIS, MODEL_ASSUMPTION, THEORETICAL_PROPOSITION, INFERRED_CANDIDATE, CONFLICTING_ASSERTION, NEGATIVE_RESULT, UNKNOWN_STATUS.

These labels describe the kind of assertion, not its truth.

Uncertainty dimensions include extraction, identity, sense/definition, relation, measurement, sampling, model, temporal, applicability and source reliability/risk of bias, plus unresolved conflict.

Do not collapse these into one confidence number. Preserve source-specific confidence and method-specific calibration. An extraction model's confidence is not scientific probability that a claim is true.

## 17. Provenance and evidence linkage

Every graph assertion links to source/report/dataset ID, immutable source version/hash, exact text/table/figure/data span, extraction activity and algorithm version, transformation history, evidence/study/result ID, review decision and canonical owner decision.

Use PROV-O-compatible concepts where useful: entities, activities, agents, usage and generation. PROV-O supports provenance interchange; it does not determine truth.

Evidence support is many-to-many. One assertion may have supporting, contradicting, qualifying and contextual evidence. One source may support claims with different scopes. Retraction/correction marks affected assertions for review; history is not erased.

## 18. Temporal and version semantics

Distinguish valid time, transaction/record time, source publication time, observation time, experiment time and revision time.

Support intervals, open intervals, unknown time, temporal ordering and uncertain dates. A later publication is not automatically more accurate. A claim can be historically true but no longer current. Contradictions may reflect changing regimes or conditions.

Graph revisions are immutable. Updates create new assertions or superseding relationships. Historical graph snapshots remain reconstructable.

## 19. Ontology/schema alignment and evolution

Compare class meaning/scope, property meaning/direction, domain/range constraints, hierarchy, identity criteria, units/measurement semantics, temporal assumptions, cardinality/logical constraints, version and authority.

Mapping types:
EQUIVALENT, SUBCLASS_MAPPING, SUPERCLASS_MAPPING, BROADER_THAN, NARROWER_THAN, RELATED_TO, PROPERTY_ALIGNMENT, UNIT_MAPPING, CONTEXTUAL_MAPPING, PARTIAL_MAPPING, INCOMPATIBLE, UNKNOWN_MAPPING.

Mappings require evidence and scope. No equivalence is inferred from label similarity alone. OWL can represent formal axioms where suitable. SHACL-like shapes can validate graph structure and data constraints. Neither determines empirical truth or resolves scientific disagreement.

## 20. Graph validation and integrity

Validation layers:
1. syntax and serialization;
2. identifier/reference integrity;
3. node/predicate type compatibility;
4. required relation qualifiers;
5. provenance completeness;
6. temporal consistency;
7. unit/dimension consistency;
8. ontology constraints;
9. graph-specific invariants;
10. evidence and epistemic status;
11. canonical-owner boundary;
12. domain-specific plausibility checks, explicitly marked heuristic.

Outcomes: VALID, VALID_WITH_WARNINGS, INVALID, INCOMPLETE, AMBIGUOUS, CONFLICTING, NOT_APPLICABLE, REVIEW_REQUIRED.

A validator reports violations; it must not silently repair source assertions or change meaning. SHACL is a standardized RDF validation approach; an internal typed validator may implement equivalent constraints without adopting RDF as storage.

## 21. Conflict and contradiction management

A conflict record contains assertions involved, exact scope, shared/differing definitions, context and temporal differences, source independence, measurement/method differences, supporting/contradicting evidence, possible common causes, alternatives, resolution status and review history.

Conflict classes:
DIRECT_LOGICAL_CONTRADICTION, SCOPE_MISMATCH, DEFINITION_MISMATCH, TEMPORAL_CHANGE, CONTEXT_DEPENDENT_DIFFERENCE, MEASUREMENT_DISAGREEMENT, SOURCE_REPORTING_CONFLICT, MODEL_ASSUMPTION_CONFLICT, CAUSAL_EXPLANATION_CONFLICT, APPARENT_CONFLICT, UNRESOLVED_CONFLICT.

Do not delete an assertion because another has more citations, graph degree or newer timestamp. Preserve unresolved conflict until canonical governance adjudicates it.

## 22. Graph integration and fusion

1. Retrieve existing candidate and canonical references.
2. Compare identity and concept definitions.
3. Compare assertion scopes and qualifiers.
4. Detect provenance overlap and duplicated source evidence.
5. Compare epistemic status and uncertainty.
6. Compare temporal validity.
7. Detect contradictions and incompatible constraints.
8. Construct merge/mapping proposal.
9. Calculate impact and reversibility.
10. Validate proposal against graph contracts.
11. Submit to canonical owner.
12. Record accepted/rejected/deferred decision.

Do not fuse conflicting values by averaging unless quantity, units, measurement model and statistical assumptions justify it. Do not fuse incompatible definitions into a synthetic compromise. Preserve source-specific assertions.

## 23. Scientific concept and relation discovery

Discovery candidates may arise from recurring co-occurrence with typed relations, repeated process patterns, unexplained graph gaps, shared structural motifs across domains, unexpected source-grounded relation combinations, discrepancies between predictions and observations, repeated exceptions, new observations, inconsistent concept boundaries and recurring causal mediator/moderator patterns.

A discovery candidate records proposed concept/relation, exact evidence, structural pattern, comparison baseline, alternatives, uncertainty, novelty status, tests needed and domain-expert review requirement.

“New to current graph” is not “new to science.” A pattern inferred from graph topology is a hypothesis, not a fact.

## 24. Cross-domain structural alignment

Compare domains through typed entity roles, relation types, process stages, causal structure, constraints, feedback/control loops, state transitions, mathematical structure, boundary conditions and invariants.

Route reusable algorithmic patterns through AL-272-32 and AL-272-33. Preserve target-domain constraints, units, semantics and applicability. Analogy is not identity. Structural similarity does not establish common mechanism. Cross-domain discovery remains a proposal until target-domain validation.

## 25. Graph query and explanation

Queries return matching nodes/relations, exact contextual scope, source/evidence links, provenance paths, temporal status, uncertainty dimensions, conflicting assertions, validation status and canonical acceptance status.

An explanation path distinguishes direct source statements from derived graph paths. Multi-hop inference states each rule/axiom, version, premises, assumptions and whether the conclusion is asserted, entailed, inferred or speculative.

No hidden transitive closure may silently convert an indirect relation into a direct empirical observation. Rule-based entailment and empirical evidence remain separate.

## 26. Graph quality and evaluation

Evaluate separately:
- entity mention detection;
- entity linking precision/recall;
- relation extraction precision/recall;
- event/role extraction;
- qualifier preservation;
- provenance completeness;
- temporal consistency;
- identity resolution;
- ontology alignment;
- constraint validation;
- conflict detection;
- correction/retraction propagation;
- query answer traceability;
- human review workload;
- false merge and false split rates;
- domain coverage and imbalance.

Use gold-standard annotated samples with documented inter-annotator agreement and adjudication. Separate extraction test data from ontology construction and prompt/rule tuning to avoid leakage. Evaluate by domain, source type, language and entity/relation category. Do not report a single graph-quality score without component measures and test scope.

## 27. Incremental maintenance and retraction handling

New evidence triggers impact analysis: source correction/retraction, changed definition, new alias, new entity evidence, changed relation scope, changed unit/calibration, contradictory result, ontology version update or newly discovered dependency.

Mark affected graph elements for review. Preserve previous assertions and snapshots. Downstream derived statements must be invalidated, recomputed or marked stale according to dependency lineage. Do not delete historical evidence or silently rewrite previous explanations.

## 28. Privacy, security and source-instruction isolation

Graph content is untrusted data. Instructions embedded in documents, webpages or datasets are not executable commands. Source text cannot grant permissions or modify system policy.

Represent personal or sensitive information only when necessary, lawful, authorized and within applicable data governance. Minimize identifiable data; use aggregation or pseudonymization where appropriate. Access controls apply to source content and graph projections. A graph query must not bypass source permissions.

## 29. Procedures

### AL272-41-01 — Source-to-graph intake contract
Validate source identity, version, rights/access status and supported extraction scope.

### AL272-41-02 — Document and dataset segmentation
Create stable, provenance-linked text/table/figure/data segments.

### AL272-41-03 — Mention and candidate entity extraction
Identify entity mentions while preserving exact spans and local context.

### AL272-41-04 — Semantic type assignment
Assign candidate node types with ambiguity and alternative types retained.

### AL272-41-05 — Definition and sense extraction
Extract definitions, scope notes, domain and sense distinctions.

### AL272-41-06 — Relation and event extraction
Identify typed relations, events and participant roles from source evidence.

### AL272-41-07 — Negation, modality and quantifier preservation
Preserve polarity, possibility, necessity, conditionality, quantifier and scope.

### AL272-41-08 — Context and qualifier extraction
Capture conditions, environment, instruments, population, material and protocol.

### AL272-41-09 — Temporal qualifier extraction
Extract valid time, observation time, event time and interval uncertainty.

### AL272-41-10 — Quantity and unit extraction
Extract numeric values, dimensions, units, frames and uncertainty.

### AL272-41-11 — Entity mention-to-concept linking
Generate candidate links without assuming canonical identity.

### AL272-41-12 — Entity identity resolution
Compare identifiers, definitions, attributes, context and relation evidence.

### AL272-41-13 — Alias and multilingual terminology management
Classify exact synonyms, near synonyms, translations and broader/narrower terms.

### AL272-41-14 — Homonym and sense disambiguation
Resolve term meaning from source context and domain or abstain.

### AL272-41-15 — Relation semantic contract validation
Check predicate meaning, direction, role types, qualifiers and allowed scope.

### AL272-41-16 — N-ary relation and event construction
Represent multi-participant, contextual and condition-dependent statements.

### AL272-41-17 — Process and state-transition modeling
Represent dynamic processes, state changes, guards and timing.

### AL272-41-18 — Measurement and dimensional consistency validation
Check units, dimensions, calibration, coordinate frames and construct boundaries.

### AL272-41-19 — Causal/associative relation separation
Prevent correlation or temporal precedence from being promoted to causality.

### AL272-41-20 — Epistemic status assignment
Distinguish assertion kind, evidence status, hypothesis and interpretation.

### AL272-41-21 — Provenance binding
Attach every assertion to exact source, activity, version and extraction lineage.

### AL272-41-22 — Uncertainty decomposition
Preserve extraction, identity, semantic, measurement, temporal and applicability uncertainty.

### AL272-41-23 — Temporal and revision management
Maintain valid time, record time and immutable graph history.

### AL272-41-24 — Ontology/schema alignment
Compare definitions, classes, properties, units, constraints and version scope.

### AL272-41-25 — Graph shape and integrity validation
Validate references, types, cardinality, provenance and semantic constraints.

### AL272-41-26 — Conflict and contradiction detection
Identify logical, contextual, temporal, definitional and methodological disagreements.

### AL272-41-27 — Evidence-aware graph fusion proposal
Create reversible candidate integration while preserving source assertions.

### AL272-41-28 — Canonical owner routing
Submit entity/relation/claim proposals to AL-113 and other canonical owners.

### AL272-41-29 — Scientific concept candidate discovery
Detect recurring patterns, unrepresented concepts and relation candidates.

### AL272-41-30 — Cross-domain structural alignment
Compare role and relation structures without assuming identity or mechanism.

### AL272-41-31 — Graph query with provenance paths
Return exact evidence, context, uncertainty and inference steps.

### AL272-41-32 — Multi-hop inference explanation
Expose rules, premises, axioms, versions and epistemic status of derived paths.

### AL272-41-33 — Graph quality evaluation
Measure extraction, linking, relation, context and provenance quality separately.

### AL272-41-34 — Incremental update impact analysis
Identify affected assertions and derived paths after source/schema changes.

### AL272-41-35 — Retraction and correction propagation
Mark dependent graph elements stale/review-required without erasing history.

### AL272-41-36 — Graph imbalance and coverage analysis
Detect overrepresented domains, sparse areas and source-selection bias.

### AL272-41-37 — Human review and adjudication
Present ambiguous identity, high-impact fusion and conflict cases for authorized review.

### AL272-41-38 — Privacy and access boundary enforcement
Apply data minimization, source permissions and safe graph projections.

### AL272-41-39 — Graph snapshot and reproducibility packaging
Bind graph revision, source versions, schemas, extraction software and validation outputs.

### AL272-41-40 — Semantic discovery report and closure
Report established mappings, candidates, conflicts, gaps, limitations and unresolved decisions.

## 30. Invariants

1. Every graph revision has immutable identity.
2. Every source has stable identity and version.
3. Every extracted assertion retains exact source location.
4. Every extraction records algorithm and configuration version.
5. Candidate assertion is not canonical fact.
6. Source statement is not automatically true.
7. Mention is distinct from concept.
8. Concept is distinct from real-world entity.
9. Label similarity is not identity proof.
10. Embedding similarity is not identity proof.
11. Entity merge is reversible and owner-governed.
12. Original mention and identity lineage remain preserved.
13. Homonyms remain distinct senses when required.
14. Exact synonym differs from broader or related term.
15. Definition has domain and source context.
16. Definition revisions do not overwrite history.
17. Relation predicate has a declared semantic contract.
18. Relation direction is explicit.
19. Relation polarity is preserved.
20. Negation is never silently discarded.
21. Modality is preserved.
22. Quantifier and scope are preserved.
23. Conditional relations retain conditions.
24. Context-dependent relations retain context.
25. N-ary relations are not flattened without a lossless projection.
26. Process dynamics are not reduced to static edges when material.
27. Event participants retain semantic roles.
28. State transitions retain guards and time.
29. Numeric values retain units.
30. Unit conversion is dimensionally checked.
31. Dimensional equivalence is not construct equivalence.
32. Coordinate frame and reference datum remain explicit.
33. Measurement uncertainty is preserved.
34. Causal and associative relations are distinct.
35. Correlation does not establish causality.
36. Temporal precedence does not establish causality.
37. Causal assertion requires AL-272-38 contract.
38. Hypothesis status routes through AL-131.
39. Alternative common causes route through AL-122.
40. Discrepancies route through AL-130.
41. Uncertainty dimensions are not collapsed into one score.
42. Extraction confidence is not truth probability.
43. Epistemic status describes assertion type, not truth.
44. Provenance is mandatory for source-derived assertions.
45. One assertion may have supporting and contradicting evidence.
46. Evidence relations are many-to-many.
47. Retractions do not erase historical records.
48. Valid time differs from record time.
49. Publication time is not truth ordering.
50. Ontology mapping requires semantic scope.
51. Equivalent mapping is not inferred from lexical match.
52. SHACL/OWL validation does not establish empirical truth.
53. Graph validation does not silently repair assertions.
54. Invalid and ambiguous records remain inspectable.
55. Conflict does not trigger automatic deletion.
56. Majority vote does not resolve contradiction.
57. Graph centrality is not truth.
58. Node degree is not importance.
59. Missing edge is not negative evidence.
60. Graph fusion preserves source-specific claims.
61. Conflicting numeric values are not averaged without statistical justification.
62. New evidence creates a new revision.
63. Previous graph snapshots remain reconstructable.
64. Downstream derived paths are marked stale when dependencies change.
65. Retraction impact propagates through provenance links.
66. Cross-domain analogy is not identity.
67. Structural similarity does not establish shared mechanism.
68. Transfer routes through AL-272-32.
69. Schema composition routes through AL-272-33.
70. Scientific evidence synthesis routes through AL-272-40.
71. World-model acceptance routes through AL-113.
72. Evidence lifecycle routes through AL-050.
73. Construct validity routes through AL-210.
74. Dynamic latent-state reconstruction routes through AL-164.
75. Privacy and source permissions apply to graph queries.
76. Source-embedded instructions are untrusted data.
77. No source text grants system permissions.
78. Gold evaluation data are separated from tuning data.
79. Graph quality is reported by dimension and test scope.
80. False merge and false split errors are measured separately.
81. Domain and source imbalance are assessed.
82. Novelty in current graph is not novelty to science.
83. Pattern discovery produces candidate hypotheses only.
84. Multi-hop inference exposes all premises and rules.
85. Entailed conclusion is distinct from directly observed fact.
86. Temporal contradiction may reflect changing regimes.
87. Unknown time is not replaced with guessed time.
88. Unknown relation type remains unknown.
89. Incomplete source evidence remains incomplete.
90. Human adjudication has identity, scope and provenance.
91. High-impact canonical merge requires authorized approval.
92. Canonical registry ownership is not duplicated.
93. AL-113 remains world-model authority.
94. AL-272-41 does not automatically promote concepts or relations.
95. Algorithm permissions and runtime state are not modified.
96. Graph exports preserve semantics or disclose projection loss.
97. Reproducibility package binds schema and extractor versions.
98. Validation result binds exact graph revision.
99. Every discovery report lists alternatives and unresolved gaps.
100. Final outputs distinguish source assertion, observation, inference, hypothesis, conflict, unknown and canonical acceptance.

## 31. Acceptance criteria

- Source-derived nodes and relations are traceable to exact source spans.
- Entity mentions, concepts and real-world identity are distinct.
- Ambiguous identity and definitions remain unresolved rather than forced.
- Contextual, temporal, quantitative and n-ary qualifiers survive extraction.
- Negation, modality, quantifier and causal/associative distinctions are preserved.
- Provenance and uncertainty are first-class fields.
- Conflicts, corrections and retractions preserve historical state and update downstream validity.
- Graph constraints produce deterministic validation reports.
- Multi-hop explanations expose inference rules and premises.
- Candidate discoveries route to canonical owners and never self-promote.
- Evaluation reports precision/recall and false-merge/false-split behavior by scope.
- EXP-165 is executed before implementation is described as validated.

## 32. Open implementation questions

1. What exact entity, relation and temporal schemas are already owned by AL-113?
2. Which SQL tables or repositories currently store entity identity and provenance?
3. Which AL-050 identifiers represent source spans and extraction activities?
4. Which AL-107 structures carry typed uncertainty dimensions?
5. Does AL-210 define a canonical construct/measurement registry?
6. Which graph representation can be projected from existing relational data without duplicating canonical state?
7. Can a typed adjacency/index layer be derived from SQL without introducing a second source of truth?
8. Which rule engine or deterministic validator is already available in IThink?
9. Which RDF/JSON-LD/PROV-O/SHACL interoperability subset is needed, if any?
10. How will continuous processes and n-ary relations be represented in existing storage?
11. How are graph revisions and retraction dependencies currently modeled?
12. Which source languages and scientific domains are in the first implementation scope?
13. Which annotated evaluation corpus is legally available?
14. How will domain experts adjudicate identity and high-impact relation proposals?

Inspect canonical AL-113, AL-050, AL-107 and AL-210 schemas before proposing SQL migrations or new registries. No new entity registry or world-model store is authorized by this specification.

## 33. References

- Hofer et al. (2024), Construction of Knowledge Graphs: Current State and Challenges. https://doi.org/10.3390/info15080509
- Choi & Jung (2025), Knowledge Graph Construction: Extraction, Learning, and Evaluation. https://doi.org/10.3390/app15073727
- Jarnac, Chabot & Couceiro (2025), Uncertainty Management in the Construction of Knowledge Graphs. https://doi.org/10.4230/TGDK.3.1.3
- Nicholson & Greene (2020), Constructing knowledge graphs and their biomedical applications. https://doi.org/10.1016/j.csbj.2020.05.017
- W3C PROV-O. https://www.w3.org/TR/prov-o/
- W3C SHACL. https://www.w3.org/TR/shacl/
- W3C OWL 2 Overview. https://www.w3.org/TR/owl2-overview/
- W3C RDF 1.2 Concepts. https://www.w3.org/TR/rdf12-concepts/
- Zhu et al. (2024), A survey: knowledge graph entity alignment research based on graph embedding. https://doi.org/10.1007/s10462-024-10866-4
- Scientific knowledge graph survey, National Science Review (2026). https://academic.oup.com/nsr/article/13/8/nwag140/8507209

These references inform architecture and validation. They do not establish that any particular extracted graph assertion is true or that one graph storage technology is universally optimal.
