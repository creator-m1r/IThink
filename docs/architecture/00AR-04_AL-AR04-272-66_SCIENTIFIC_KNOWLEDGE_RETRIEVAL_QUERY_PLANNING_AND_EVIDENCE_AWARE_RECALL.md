# AL-AR04-272-66 — Scientific Knowledge Retrieval, Query Planning and Evidence-Aware Recall

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Related architecture:** AL-272-36, AL-272-40, AL-272-42, AL-272-50, AL-272-63, AL-272-64, AL-272-65  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Execution:** NOT_RUN

## 1. Purpose

Specify the scientific retrieval and recall-planning layer that extends, rather than replaces, the retrieval architecture already owned by AL-272-50.

AL-272-50 already defines retrieval intent parsing, multi-index candidate retrieval, access/privacy filtering, status validation, ranking, source-linked reconstruction, contradiction detection and memory quality evaluation (AL272-50-27 through AL272-50-41). AL-272-65 binds exact scientific object revisions, provenance, snapshots and owner references. AL-272-64 defines scientific concepts, definitions, relations and theories.

AL-272-66 adds the specialized scientific query planner and evidence-aware retrieval controller needed to coordinate those existing capabilities for research questions, theory inspection, claim verification, explanation, comparison, prediction audit and historical scientific recall.

It MUST NOT create another retrieval engine, knowledge graph, index owner, memory store, evidence ledger, uncertainty model, concept registry or answer-authority system.

The core cycle is:

**Question → intent contract → query decomposition → retrieval plan → candidate retrieval → typed evidence graph → sufficiency assessment → targeted refinement or abstention → source-grounded response package.**

Finding a relevant item is not the same as finding sufficient evidence. A plausible answer is not a verified answer. A retrieval system must be allowed to report that the available evidence is insufficient.

## 2. Research basis and engineering interpretation

### 2.1 Heterogeneous retrieval

BEIR evaluates lexical, sparse, dense, late-interaction and reranking approaches across heterogeneous retrieval tasks and domains. Its results show that no single retrieval method consistently dominates every dataset and task; lexical BM25 is a robust baseline, while reranking can improve quality at higher computational cost.

Engineering consequence: IThink uses a retrieval portfolio selected by query type and measured task performance. Dense similarity cannot replace exact identifier, symbol, equation, date, unit, lexical or structured retrieval. A hybrid system must preserve the contribution and failure modes of each retrieval channel.

### 2.2 Scientific claim verification

SciFact frames scientific claim verification as retrieving evidence-containing abstracts, determining whether evidence supports or refutes a claim, and identifying the rationale spans. Its dataset and task design motivate separating candidate retrieval, evidence-span identification and claim-level assessment.

Engineering consequence: a document-level relevance score is not a claim-level support judgment. Each evidence unit must be connected to the exact claim component it supports, contradicts, qualifies or fails to address.

### 2.3 Multi-hop evidence paths

Graph-hop retrieval research and ontology-guided evidence-path inference demonstrate why multi-hop questions require paths across multiple facts and why relation/type constraints can reduce noisy expansion. The retrieved path, not just the final answer entity, is important for explanation and verification.

Engineering consequence: query decomposition produces typed subquestions and a dependency graph. Each edge in an answer path must be backed by an explicit relation record or evidence unit. A path is rejected when an intermediate relation is missing, type-incompatible, temporally invalid or unsupported by the requested context.

### 2.4 Selective prediction and abstention

Selective classification formalizes the reject option: a system may answer only on a subset of inputs, trading coverage against risk. This provides a useful principle for evidence-aware recall, but classification confidence is not automatically a calibrated probability that a scientific answer is true.

Engineering consequence: the retrieval controller has explicit ANSWER, PARTIAL_ANSWER, ABSTAIN, NEEDS_CLARIFICATION and RETRIEVAL_BUDGET_EXHAUSTED outcomes. Thresholds require task-specific validation and cannot be invented from similarity scores.

### 2.5 Research limitations

- Retrieval benchmarks measure performance against their task definitions and relevance judgments; they do not prove universal retrieval quality.
- A graph path can be structurally valid but scientifically irrelevant or false.
- Evidence labels are scoped to a claim, population, method, time and context.
- Support/refutation classification does not itself establish causality.
- A high retrieval score is not a truth probability.
- Abstention is useful only when its conditions and calibration are measured.
- Research papers and their benchmarks are evidence for design choices, not authority to bypass IThink's owner contracts.

## 3. Scope and non-goals

### In scope

- scientific query intent and answer-contract parsing;
- query decomposition into atomic, typed subquestions;
- entity, concept, definition, relation, theory and evidence constraints;
- controlled query expansion and alternate terminology generation;
- multi-channel retrieval planning over existing owner indexes;
- exact revision, temporal, context and access filtering;
- multi-hop evidence path assembly;
- evidence-unit and claim-component alignment;
- support, refutation, qualification, context and non-evidence distinctions;
- contradiction and source-dependence analysis handoff;
- evidence sufficiency evaluation and targeted retrieval refinement;
- answer/partial/abstain/clarify decisions;
- retrieval trace, budget accounting and reproducibility;
- evaluation of retrieval coverage, evidence quality, path validity and abstention.

### Out of scope

- replacing AL272-50 retrieval procedures;
- replacing AL272-65 object binding and provenance;
- creating a parallel canonical graph or source index;
- inventing scientific facts to fill retrieval gaps;
- promoting a retrieved claim into canonical memory;
- treating similarity or model confidence as truth;
- performing causal inference without the relevant causal owner and evidence;
- changing canonical source, concept, theory, hypothesis or uncertainty records;
- autonomous external deployment or network actions.

## 4. Canonical ownership and integration

| Concern | Owner | AL-272-66 responsibility |
|---|---|---|
| Memory retrieval lifecycle and indexes | AL-272-50 | Specialized scientific query plan and evidence controller |
| Exact scientific object revision binding | AL-272-65 | Consume immutable ObjectRefs |
| Source/evidence identity and provenance | AL-050 | Consume source/evidence references |
| Evidence synthesis and study dependencies | AL-272-40 | Route claim-level synthesis requests |
| Formal proof and rule reasoning | AL-272-42 | Route formal subqueries and consume proof results |
| Scientific concepts, definitions, theories | AL-272-64 | Use exact typed concept/theory references |
| Uncertainty representation | AL-107 | Consume uncertainty objects; do not redefine them |
| Hypothesis lifecycle | AL-131 | Respect hypothesis status and scope |
| Canonical entities and relations | AL-113 / AL-272-41 | Use canonical identity and relation APIs |
| Working context and attention | AL-272-36 | Request scoped retrieval budget and context slots |
| Scientific research episodes | AL-272-63 | Link retrieval plan to research episode and question |

AL-272-66 may construct a temporary query evidence graph. This graph is a task-scoped derived object, not a canonical graph and not an independent store of facts.

If an owner is unavailable, the query plan records the missing capability and continues only where policy permits. It must not simulate an owner response.

## 5. Query contract

Every scientific retrieval request is normalized into a QueryContract.

Required fields:
- query_id;
- original_query_text or structured input reference;
- requester and authorized scope;
- task_intent;
- requested_output_type;
- target_claims or target_entities when known;
- domain and subdomain;
- temporal constraints;
- population/system/context constraints;
- language and terminology constraints;
- required evidence classes;
- excluded evidence classes;
- answer granularity;
- exactness requirements;
- permitted retrieval channels;
- resource/time budget;
- clarification policy;
- abstention policy;
- query parser and schema versions.

Task intents include:
- FACT_LOOKUP;
- CONCEPT_DEFINITION;
- THEORY_EXPLANATION;
- CLAIM_VERIFICATION;
- THEORY_COMPARISON;
- EVIDENCE_SYNTHESIS;
- CAUSAL_MECHANISM_REVIEW;
- PREDICTION_AUDIT;
- HISTORICAL_RECALL;
- PROCEDURE_RECALL;
- MULTI_HOP_RELATION_QUERY;
- RESEARCH_GAP_IDENTIFICATION;
- SOURCE_DISCOVERY.

A request may have multiple intents, but each must be explicitly represented. The system must not silently convert a request for source discovery into a request to assert truth.

## 6. Query decomposition and planning

### 6.1 Atomic subquestions

Decompose a complex query into atomic subquestions whose answers can be independently retrieved or verified. Each subquestion declares:
- subquestion_id;
- semantic target;
- expected answer type;
- required relation path or evidence class;
- scope and temporal constraints;
- prerequisite subquestions;
- completion condition;
- owner capability;
- failure/unknown policy.

The decomposition is a plan hypothesis. It may be revised after evidence arrives, but each revision is retained in the retrieval trace.

### 6.2 Dependency DAG

Represent subquestion dependencies as a directed acyclic graph where the task requires a DAG. Cycles indicate a planning defect or a mutually recursive task requiring an explicitly bounded fixed-point procedure; cycles must never be silently traversed as ordinary dependencies.

Each edge identifies whether a subquestion:
- supplies an entity or relation anchor;
- supplies a bridge fact;
- constrains the answer type;
- verifies a premise;
- checks an exception or boundary;
- evaluates a candidate answer.

### 6.3 Query expansion

Generate alternative search expressions from:
- canonical labels and aliases;
- historical labels and deprecated terms;
- approved translations;
- symbols, abbreviations and units;
- definition terms and operationalizations;
- known relation names and inverse relation labels;
- cited source terminology.

Every expansion records its origin, transformation and confidence/status. Generated synonyms are candidate search expressions, not asserted equivalences. Ambiguous expansions remain separate branches.

### 6.4 Clarification gate

Ask for clarification when ambiguity changes the identity, domain, population, time interval, unit, causal meaning, comparison baseline or required evidence standard in a material way. Do not ask merely because optional preferences are absent. When safe and useful, return explicitly separated interpretations rather than merging them.

## 7. Retrieval portfolio and channel orchestration

The planner may request candidates from existing channels:
- exact ID/revision lookup;
- lexical/BM25 retrieval;
- sparse term retrieval;
- dense semantic retrieval;
- symbol/equation/unit index;
- structured SQL/property filters;
- canonical entity/relation traversal;
- temporal index;
- source citation/reference lookup;
- full-text passage retrieval;
- prior research episode retrieval;
- approved external-source discovery.

Each channel returns its own provenance, index/version, query expression, candidate IDs, scores, limits and failure status.

Fusion rules:
1. Preserve raw channel scores and their scales.
2. Do not add incomparable scores as if they were calibrated probabilities.
3. Record rank-fusion or reranking method and version.
4. Deduplicate only when canonical identity or exact content identity supports it.
5. Similarity is not identity.
6. A failed channel is not equivalent to an empty corpus.
7. A channel timeout is not evidence that no supporting record exists.
8. Retrieval order is not evidential authority.

The system begins with a low-cost channel portfolio suitable for the query, then escalates only when expected information gain justifies additional cost or the evidence sufficiency test identifies a specific gap.

## 8. Candidate filtering and evidence graph

### 8.1 Hard constraints before ranking

Apply access, tenant, privacy, license, owner, exact revision, temporal validity, domain, population, unit, instrument and requested evidence-class constraints before ranking wherever they can be evaluated reliably.

A candidate excluded by a hard constraint is not silently reintroduced because of a high semantic score.

### 8.2 Evidence unit

A retrieved item is represented as an EvidenceUnitRef, which points to an owner-controlled source passage, structured observation, proof result, dataset record, or other exact evidence object.

Required metadata:
- exact source ObjectRef and revision;
- location within source (passage, table, row, figure, equation or structured field);
- extraction method/version;
- source-monitoring label;
- claim component addressed;
- stance: SUPPORTS, REFUTES, QUALIFIES, CONTEXTUALIZES, NEUTRAL, NOT_ADDRESSED, or UNKNOWN;
- population/domain/time/method scope;
- limitations and uncertainty references;
- retrieval channel and query path.

The evidence payload remains with its canonical owner. The evidence graph stores references and task-local alignment results.

### 8.3 Evidence graph

Nodes may represent:
- original query and subquestions;
- candidate answer components;
- concept/definition/theory revisions;
- source/evidence units;
- claims and premises;
- entities and relations;
- proof/model/experiment results.

Edges are typed, directional and revision-bound. A graph path is admissible only when every required edge resolves and its type, scope and temporal constraints match the query.

### 8.4 Claim-evidence alignment

Break compound claims into atomic components. For each component, record which evidence units support, refute, qualify, contextualize or do not address it.

Do not label an entire paper as supporting a multi-part claim merely because one sentence supports one component. Do not treat absence of a retrieved refutation as positive support.

## 9. Evidence sufficiency controller

The controller evaluates sufficiency per requested answer component, not merely per query or document.

Required dimensions:
- coverage of all material subquestions;
- directness of evidence;
- source quality and source-monitoring status;
- independence/dependence of evidence origins;
- agreement and contradiction;
- scope and population match;
- temporal validity;
- measurement/method compatibility;
- exact revision and provenance completeness;
- uncertainty and known limitations;
- whether a formal or empirical verification is required and available.

The output is a structured EvidenceSufficiencyAssessment, not a single opaque confidence score.

Possible statuses:
- SUFFICIENT_FOR_REQUESTED_SCOPE;
- PARTIALLY_SUFFICIENT;
- INSUFFICIENT_MISSING_EVIDENCE;
- INSUFFICIENT_SCOPE_MISMATCH;
- INSUFFICIENT_PROVENANCE;
- CONFLICTING_EVIDENCE;
- STALE_EVIDENCE;
- UNVERIFIABLE;
- BUDGET_EXHAUSTED;
- OWNER_UNAVAILABLE.

Sufficiency is relative to the query contract and declared answer standard. It does not mean universal truth.

## 10. Adaptive retrieval refinement

If evidence is insufficient, the controller identifies the specific gap and chooses a bounded next action:
- search a missing source type;
- retrieve a missing bridge relation;
- resolve an ambiguous entity or definition;
- inspect the cited primary source;
- expand a temporal window;
- retrieve a counterexample or negative result;
- request an independent dataset or replication;
- query a formal proof/model checker owner;
- ask the user to clarify scope;
- stop and abstain.

Every refinement records:
- triggering insufficiency;
- expected information need;
- selected action and rationale;
- new query/subquestion version;
- budget consumed;
- new candidates and evidence;
- changed sufficiency assessment.

The controller must stop when the plan is complete, the evidence is sufficient for the requested scope, the resource budget is exhausted, a required owner is unavailable, or no permissible retrieval action can address the gap.

## 11. Contradictions and source dependence

Contradictory evidence is not resolved by majority vote or source count.

The system must distinguish:
- genuine disagreement under matched scope;
- apparent disagreement caused by different populations, time periods, units or methods;
- different operational definitions;
- source dependence or shared upstream data;
- preliminary versus corrected/retracted results;
- formal inconsistency versus empirical disagreement;
- unresolved contradiction.

When source independence is unknown, it remains UNKNOWN. Repeated publication, citation or quotation of one underlying result does not create independent corroboration.

Conflicting evidence may support a bounded answer describing the disagreement. It must not be collapsed into a single claim unless a valid owner-controlled synthesis procedure justifies that transformation.

## 12. Answer disposition and response package

Allowed dispositions:
- ANSWER — evidence meets the declared sufficiency standard for the stated scope;
- PARTIAL_ANSWER — some components are supported; unresolved components are explicitly marked;
- ABSTAIN — evidence is insufficient, conflicting or unverifiable for the requested assertion;
- NEEDS_CLARIFICATION — material query ambiguity prevents valid retrieval;
- RETRIEVAL_BUDGET_EXHAUSTED — a required evidence gap remains after bounded search;
- OWNER_UNAVAILABLE — a required canonical service/checker could not be consulted.

A response package contains:
- original query and normalized intent;
- interpretation/scope assumptions;
- disposition;
- answer components;
- exact supporting and contradicting EvidenceUnitRefs;
- provenance and revision references;
- evidence coverage matrix;
- source dependence and conflict analysis;
- uncertainty/limitations;
- unaddressed subquestions;
- retrieval plan and trace ID;
- budget and channel failures;
- sufficiency rationale;
- follow-up retrieval or clarification requirement.

No answer component may cite a source that was not actually retrieved and aligned to that component.

## 13. Logical data contracts (not a migration)

These are logical records. Before physical SQL design, inspect current schemas and reuse AL-272-50, AL-272-65 and canonical owner structures.

- `scientific_query_contract`: normalized request, scope, task and answer requirements.
- `scientific_query_plan`: plan version, subquestions, dependencies and owner capabilities.
- `query_expansion_ref`: original term, alternative, origin and semantic status.
- `retrieval_run_ref`: channel, index/version, query, budget and outcome.
- `retrieval_candidate_ref`: exact owner/type/stable ID/revision and channel score metadata.
- `evidence_unit_ref`: source location, extraction reference and claim-component alignment.
- `evidence_graph_edge_ref`: typed task-local relation between exact references.
- `evidence_sufficiency_assessment`: dimensioned coverage, gaps, conflict and status.
- `retrieval_refinement_event`: insufficiency trigger, action, result and budget.
- `answer_disposition_record`: answer/partial/abstain/clarify state and rationale.
- `retrieval_trace_manifest`: reproducible plan, owner/index versions and exact result references.

These logical names do not authorize creation of new physical tables. Existing AL-272-50 retrieval traces and AL-272-65 snapshot/binding contracts take precedence.

## 14. Procedures

### AL272-66-01 — Scientific retrieval intent classification
Classify the request into explicit scientific task intents and preserve the original request.

### AL272-66-02 — Query contract construction
Build a typed QueryContract with scope, time, domain, population, answer type and evidence requirements.

### AL272-66-03 — Material ambiguity detection
Identify ambiguities that change identity, scope, unit, time, method or causal meaning and request clarification where required.

### AL272-66-04 — Atomic query decomposition
Decompose compound questions into independently testable subquestions and completion criteria.

### AL272-66-05 — Query dependency DAG construction
Build a typed dependency graph for subquestions and reject unbounded cycles.

### AL272-66-06 — Answer-type and relation constraint extraction
Extract expected entity, value, definition, relation, proof, comparison or explanation types and constrain paths accordingly.

### AL272-66-07 — Controlled terminology expansion
Generate traceable alias, translation, symbol, abbreviation and historical-term variants without asserting equivalence.

### AL272-66-08 — Retrieval portfolio selection
Select lexical, dense, structured, exact-ID, symbol, temporal, graph and source channels according to query intent and measured performance.

### AL272-66-09 — Retrieval budget allocation
Allocate time, compute, result-count and expansion budgets across subquestions and escalation stages.

### AL272-66-10 — Parallel candidate retrieval orchestration
Invoke authorized existing retrieval owners/channels and preserve individual run status and metadata.

### AL272-66-11 — Candidate identity and revision resolution
Resolve candidate references to canonical owner/type/stable ID/exact revision using AL-272-65.

### AL272-66-12 — Hard scope and access filtering
Apply access, tenant, license, temporal, population, domain, unit and method constraints before ranking.

### AL272-66-13 — Multi-channel result fusion
Fuse ranked candidates while preserving raw scores, rank provenance, channel failures and deduplication rationale.

### AL272-66-14 — Evidence passage and structured-unit extraction
Resolve precise passages, tables, equations, measurements, proof objects and structured fields from retrieved source records.

### AL272-66-15 — Compound claim atomization
Break a proposed or queried claim into atomic components with explicit conjunction and dependency structure.

### AL272-66-16 — Evidence-to-claim alignment
Classify each evidence unit as supporting, refuting, qualifying, contextualizing, neutral, not addressing or unknown for a specific claim component.

### AL272-66-17 — Multi-hop evidence path assembly
Assemble relation-constrained evidence paths and verify each intermediate edge and endpoint type.

### AL272-66-18 — Path scope and temporal validation
Check every path edge for exact revision, context, temporal validity and requested applicability.

### AL272-66-19 — Source dependence analysis handoff
Pass upstream source and dataset relations to the evidence owner; preserve unknown independence.

### AL272-66-20 — Contradiction classification
Separate genuine disagreement from scope, method, unit, temporal, definition and source-dependence differences.

### AL272-66-21 — Evidence coverage matrix construction
Map every material subquestion and claim component to retrieved supporting, refuting and missing evidence.

### AL272-66-22 — Evidence sufficiency assessment
Evaluate directness, coverage, provenance, scope, conflict, source quality and uncertainty without collapsing them into an opaque score.

### AL272-66-23 — Missing-evidence diagnosis
Identify the exact missing premise, bridge fact, primary source, counterexample, replication or owner result.

### AL272-66-24 — Adaptive retrieval refinement
Select a bounded retrieval action that targets a diagnosed gap and record expected information need.

### AL272-66-25 — Retrieval termination and budget enforcement
Stop on sufficient evidence, no useful permissible action, owner failure or budget exhaustion and preserve the reason.

### AL272-66-26 — Answer/partial/abstain disposition
Select only an allowed disposition supported by the evidence sufficiency state and query contract.

### AL272-66-27 — Source-grounded response package assembly
Assemble answer components with exact evidence references, provenance, scope, limitations and unresolved questions.

### AL272-66-28 — Retrieval trace sealing and replay
Seal the plan and result manifest and replay the same references/channels where dependencies remain available.

### AL272-66-29 — Retrieval quality evaluation
Measure recall, precision, nDCG/MRR where appropriate, evidence coverage, path validity, provenance completeness and cost separately.

### AL272-66-30 — Abstention calibration evaluation
Measure risk-coverage behavior and over-answer/under-answer rates on held-out task-specific validation sets.

### AL272-66-31 — Query-plan correction from user feedback
Record corrections to query interpretation as a new plan version without rewriting the original request or historical retrieval trace.

### AL272-66-32 — Scientific retrieval owner and memory integrity audit
Verify that all retrieval and evidence references route to canonical owners and that no duplicate store is created.

## 15. Invariants

1. AL-272-66 extends AL-272-50; it does not replace its retrieval architecture.
2. AL-272-66 creates no parallel memory, evidence or canonical graph store.
3. AL-272-65 owns exact scientific object binding and revision contracts.
4. AL-050 owns source/evidence identity and provenance.
5. AL-272-40 owns evidence synthesis and study dependency semantics.
6. AL-272-42 owns formal proof and rule reasoning.
7. AL-272-64 owns scientific concept and theory formation.
8. AL-107 owns uncertainty semantics.
9. AL-131 owns hypothesis lifecycle.
10. AL-113/AL-272-41 own canonical entity and relation identity.
11. AL-272-50 owns general memory retrieval lifecycle and indexes.
12. Original query text is preserved.
13. Query interpretation is versioned.
14. Material ambiguity is never silently resolved.
15. Query expansion is recorded and does not establish synonym equivalence.
16. Every subquestion has an answer type or explicit unresolved type.
17. Query dependency cycles are rejected or explicitly bounded.
18. Every retrieval run records its channel and index/version.
19. Channel failure is distinct from empty results.
20. Raw scores from different channels are not treated as calibrated probabilities.
21. Retrieval rank is not truth rank.
22. Semantic similarity is not identity proof.
23. Exact ID lookup takes precedence for explicitly identified objects.
24. Hard access and scope constraints cannot be overridden by relevance scores.
25. Tenant and privacy boundaries apply before payload exposure.
26. License restrictions apply to source retrieval and export.
27. Candidate references preserve owner, type, stable ID and revision.
28. Historical query results never silently retarget to current revisions.
29. Evidence units resolve to exact source locations.
30. Claim support is assessed at atomic component level.
31. Whole-document relevance is not whole-claim support.
32. NOT_ADDRESSED is not SUPPORTS.
33. Absence of retrieved refutation is not confirmation.
34. Support and refutation may coexist under different scopes.
35. Evidence path edges are typed and directional.
36. Every required intermediate path relation must resolve.
37. Type-compatible paths are not automatically question-relevant.
38. A graph path is not a causal explanation by itself.
39. Source dependence is evaluated upstream where possible.
40. Unknown source independence remains unknown.
41. Copies and repeated citations do not create independent evidence.
42. Contradictions are not settled by majority vote.
43. Scope, method, population, unit and time differences are checked before contradiction resolution.
44. Formal consistency and empirical support remain separate.
45. Evidence sufficiency is relative to declared query scope and answer standard.
46. Sufficiency is not universal truth.
47. Sufficiency is represented by explicit dimensions and gaps.
48. No single opaque score hides a critical missing premise or provenance failure.
49. Missing evidence is represented explicitly.
50. Adaptive retrieval targets a diagnosed gap.
51. Every refinement records its trigger, rationale and budget.
52. Retrieval loops have finite budgets and termination conditions.
53. A timeout is not evidence of absence.
54. Owner unavailability is not fabricated as an owner result.
55. User feedback creates a new query-plan version.
56. Retrieval traces are immutable after sealing.
57. Reproducibility limitations are explicit when indexes or source revisions are unavailable.
58. Answer components cite only retrieved and aligned evidence.
59. ANSWER requires the declared sufficiency conditions to pass.
60. PARTIAL_ANSWER marks every unsupported component.
61. ABSTAIN is an acceptable and testable result.
62. NEEDS_CLARIFICATION is used for material ambiguity.
63. BUDGET_EXHAUSTED is not misreported as a completed search.
64. Retrieval confidence is not automatically scientific confidence.
65. A fluent generated explanation is not proof of source support.
66. No retrieved candidate is promoted to canonical memory by this architecture.
67. Retrieval does not mutate concept, theory, hypothesis or source owners.
68. Every response preserves source-monitoring labels.
69. Every result preserves uncertainty and known limitations.
70. Retrieval quality metrics are reported separately by task and domain.
71. Benchmark success in one domain is not generalized to all domains.
72. Index and model versions are recorded for evaluation.
73. Resource budgets are explicit and enforceable.
74. No external network action occurs without a separately authorized retrieval capability.
75. No source-code self-modification is authorized.
76. No autonomous deployment or canonical update is authorized.
77. Physical SQL design requires inspection of existing schemas first.
78. Existing AL-272-50/65 structures are reused where equivalent.
79. Fixtures are distinct from executed tests.
80. Tests are not claimed passed without recorded results.
81. CI is not invoked without explicit user request.
82. Biological analogies do not establish retrieval correctness.
83. Unknown and conflicting evidence remain explicit.
84. Query plan, evidence graph and response package retain stable trace identity.
85. The system never describes an unimplemented mechanism as operational.

## 16. Acceptance criteria

- Existing AL-272-50 retrieval procedures are reused rather than duplicated.
- A scientific query produces a versioned QueryContract and typed subquestion plan.
- Exact, lexical, structured, graph and semantic channels can be orchestrated without conflating their scores.
- Every candidate resolves to canonical owner and exact revision where required.
- Multi-hop paths preserve every intermediate relation and scope constraint.
- Evidence is aligned to atomic claim components.
- Support, refutation, qualification, non-evidence and unknown are distinct.
- Source dependence and contradiction are exposed.
- Evidence sufficiency is dimensioned and gap-specific.
- Adaptive retrieval has explicit budgets and termination.
- The system can abstain or ask for clarification rather than inventing a supported answer.
- The final response package is traceable to exact retrieved evidence and plan versions.
- No implementation, fixtures or test success is claimed before execution.

## 17. Open implementation questions

1. Which AL-272-50 retrieval interfaces are currently executable and which remain design-only?
2. Which lexical, structured, symbol, temporal and semantic indexes already exist?
3. Which query and retrieval trace formats are already persisted?
4. Which owner APIs support exact revision resolution at retrieval time?
5. How are source passage offsets stabilized across document revisions?
6. Which graph traversal APIs expose edge provenance and temporal scope?
7. How is source dependence represented in AL-050 and AL-272-40?
8. Which evidence stance labels already exist and can be reused?
9. Which task-specific sufficiency rules can be formalized without pretending to universalize them?
10. Which evaluation datasets and licensed corpora are available for scientific retrieval?
11. How are multilingual terms, symbols and unit aliases canonicalized?
12. What are the compute/time budgets for local retrieval on supported hardware?
13. Which result fusion algorithm is deterministic and auditable?
14. How will calibration be validated on held-out domains and populations?
15. How will retrieval traces be replayed after index/model upgrades?
16. Which query ambiguities should trigger user clarification rather than branching?
17. How are partial answers represented in the existing response renderer?
18. Which privacy and licensing checks occur before passage-level extraction?

Inspect existing PHP services, SQL migrations, indexes and memory procedures before implementation. Prefer a small read-only vertical slice: exact-ID + lexical retrieval, typed candidate references, claim-evidence alignment, and explicit abstention. Do not add a vector database or graph engine without measured need and an approved architecture decision.

## 18. References

- Thakur et al. (2021), *BEIR: A Heterogeneous Benchmark for Zero-shot Evaluation of Information Retrieval Models*, NeurIPS Datasets and Benchmarks. https://datasets-benchmarks-proceedings.neurips.cc/paper/2021/hash/65b9eea6e1cc6bb9f0cd2a47751a186f-Abstract-round2.html
- Wadden et al. (2020), *Fact or Fiction: Verifying Scientific Claims*, EMNLP. https://aclanthology.org/2020.emnlp-main.609/
- Zhu et al. (2024), *Towards Graph-hop Retrieval and Reasoning in Complex Question Answering over Textual Database*, LREC-COLING. https://aclanthology.org/2024.lrec-main.1437/
- Shan et al. (2026), *Ontology-Guided Evidence Path Inference for Multi-hop Knowledge Graph Question Answering*, arXiv preprint. https://arxiv.org/abs/2606.28076
- Geifman & El-Yaniv (2017), *Selective Classification for Deep Neural Networks*, NeurIPS. https://papers.nips.cc/paper/2017/hash/4a8423d5e91fda00bb7e46540e2b0cf1-Abstract.html
- Azad & Deepak (2019), *Query expansion techniques for information retrieval: A survey*, Information Processing & Management. https://doi.org/10.1016/j.ipm.2019.05.009

The sources motivate retrieval portfolio, evidence-path, scientific verification and abstention patterns. They do not prove the correctness of any individual retrieved claim or authorize a universal sufficiency threshold.
