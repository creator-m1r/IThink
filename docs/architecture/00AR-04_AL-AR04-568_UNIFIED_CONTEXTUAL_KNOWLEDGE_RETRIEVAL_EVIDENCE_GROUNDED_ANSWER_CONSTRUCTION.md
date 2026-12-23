# AL-AR04-568 — Unified Contextual Knowledge Retrieval, Recall and Evidence-Grounded Answer Construction

**Status:** L1 documentary specification. **Dependency:** AL-567 → AL-566 → AL-565 → AL-564 → AL-563 → AL-562 → AL-561 → AL-560. **Rule:** no simplification or loss of scope, provenance, uncertainty, exceptions or alternatives.

## 1. Purpose

AL-568 specifies how the unified cognitive architecture converts a request into explicit information obligations, retrieves contextually admissible records from long-term memory and approved sources, constructs traceable evidence paths, performs bounded inference, assesses answerability and produces an answer whose externally verifiable claims are attributable to exact supporting evidence.

This is not a generic vector-search wrapper and not a generator receiving an undifferentiated bundle of passages. It is a typed cognitive process coordinating query understanding, memory routing, entity resolution, lexical/symbolic/semantic/temporal/graph retrieval, source restoration, evidence admissibility, inference, claim construction, verification, abstention and feedback.

Research on context graphs highlights that triples alone omit temporal, geographic and provenance context; heterogeneous QA work motivates unified retrieval over text, tables and graphs; multi-hop QA motivates explicit evidence paths and source restoration. These are engineering inputs, not proof that one retrieval architecture is universally optimal. [Research 156, refs 1–8]

## 2. Non-negotiable distinctions

1. Query relevance is not evidential support.
2. Candidate retrieval is not evidence admission.
3. Semantic similarity is not entity identity.
4. Graph connectivity is not causal validity.
5. A path through facts is not valid inference unless every edge and rule is admissible.
6. Citation presence is not entailment.
7. Retrieved text is not automatically verified fact.
8. User-provided assertion is not independent confirmation.
9. Historical state is not current state.
10. Absence from retrieved results is not nonexistence.
11. Answerability is not a confidence score.
12. Unanswerable is not false.
13. Inference is not observation.
14. Forecast is not observed outcome.
15. Procedural knowledge is not permission to execute.
16. Retrieval score is not probability of truth.
17. More context does not guarantee better reasoning.
18. Concision must not hide material caveats or dissent.
19. Every verifiable answer claim has a support path or explicit inference/opinion label.
20. Missing support leads to qualification, clarification, research handoff or abstention, never fabrication.

## 3. Typed cognitive objects

**QueryRecord** preserves raw and normalized request, language, modality, time, conversation scope, constraints, output format, task labels, ambiguity, authorization and policy version.

**QueryObligation** specifies a required entity, relation, attribute, quantity, unit, time, jurisdiction, population, causal explanation, comparison dimension, procedure precondition or output constraint. It has stable ID, originating query span, dependencies and status.

**RetrievalCandidate** records object ID/revision, memory tier, channel, expansion lineage, score semantics, scope match, temporal fit, source role, access result, provenance and admission/exclusion state.

**EvidencePath** is a typed ordered chain from an obligation to source artifact or canonical memory through assertions, episodes, assessments, models and inference steps. Every edge is validated independently.

**AnswerClaim** records proposition, modality, scope, time, evidence links, inference links, contradiction links, uncertainty, citations and verification state.

## 4. Retrieval channels

- Exact identifier and lexical retrieval.
- Entity/alias and concept lookup.
- Ontology and typed symbolic query.
- Relational and graph-path retrieval.
- Semantic similarity for candidate discovery.
- Temporal and historical retrieval.
- Episodic event recall.
- Procedural skill retrieval.
- Source artifact and passage restoration.
- Approved external retrieval through retrieval-first pointers.
- Multimodal retrieval through stable source locators and modality metadata.

Each channel reports its method version, index snapshot, limits, candidate set and errors. No channel silently overwrites another channel's result.

## 5. Query understanding and obligation decomposition

Classify requests as factual, explanatory, comparative, procedural, causal, temporal, planning, diagnostic, creative or mixed. Decompose before ranking evidence. Ambiguity is classified as resolvable, bounded with explicit assumptions, or requiring clarification. Never invent units, dates, jurisdictions, population boundaries or referents.

Expansion may add aliases, related concepts and typed relations but must preserve the original query and negative constraints. Each expansion is a traceable derivative.

## 6. Context and memory routing

Use AL-567 memory tiers without treating tiers as epistemic grades. Route obligations to semantic assertions, episodic records, procedures, archival revisions, active-review candidates or retrieval-first pointers. Retrieve only authorized records.

Context reconstruction distinguishes current-turn user statements, prior decisions, canonical memory, candidate knowledge, model hypotheses and external source claims. Conflicting contexts remain visible until resolved.

## 7. Candidate retrieval and evidence admission

Candidate discovery must avoid premature recall loss; evidence admission must prevent irrelevant or inadmissible records from supporting an answer.

Hard admission constraints include access/privacy permission, licensing, entity identity, relation type, temporal interval, population/geographic/operational scope, units, source availability, retraction state and source class.

Ranking considers obligation coverage, contextual fit, source role, freshness, evidence quality and source diversity. A high semantic score cannot override a hard mismatch. Exclusions remain in the audit trace with reason codes.

## 8. Multi-hop reasoning and source restoration

A graph path is a candidate explanation structure. For every edge validate relation type, direction, context, temporal validity, provenance and epistemic status. For every inference step record premises, method, rule/model version, assumptions and limitations.

Restore derived triples and summaries to original passages or records when possible, preserving source revision and offsets. If restoration fails, report that the derived representation cannot currently be checked against its source.

Causal paths require AL-564 assumptions and identifiability status. Taxonomic, part-whole, temporal, functional and causal edges are not interchangeable.

## 9. Evidence sufficiency and answerability

Per-obligation states: SUPPORTED, SUPPORTED_WITH_QUALIFICATION, CONTESTED, INSUFFICIENT_EVIDENCE, SOURCE_UNAVAILABLE, AMBIGUOUS, OUT_OF_SCOPE, ACCESS_RESTRICTED, NOT_RETRIEVED, NOT_APPLICABLE.

Overall response plans: ANSWER, QUALIFIED_ANSWER, PARTIAL_ANSWER, CLARIFY, ABSTAIN, RESEARCH_HANDOFF. A partially answerable request may receive a supported partial answer while disclosing material gaps.

## 10. Uncertainty decomposition

Maintain epistemic, measurement, sampling/statistical, model/structural, temporal, extraction/normalization, entity-resolution, retrieval-coverage, source-independence and interpretive uncertainty separately. Do not combine them into one scalar unless a domain-calibrated model defines and validates that scalar. Confidence language reflects evidence state, not ranker score.

## 11. Evidence-grounded inference

Inference kinds are explicit: deduction, induction, abduction, analogy, calculation, model-based prediction and causal inference. Every conclusion links to premises and a rule/model. Scope cannot exceed premise scope without a declared generalization method and evidence. Contradictory premises cannot be silently averaged or resolved by recency. Simulation and prediction remain distinct from observation. Analogy creates a candidate mapping, not a fact.

## 12. Claim-level answer construction

Construct the answer claim graph before rendering. Each claim records proposition, modality, entity identity, relation, scope, units, time, jurisdiction, evidence/inference paths, support/qualification/contradiction state, attribution, uncertainty and verification result.

Citations must support the specific claim they follow. Include material contrary evidence, dissent, exceptions and uncertainty. Unsupported claims are removed, qualified, labeled as opinion/inference or lead to abstention.

## 13. Verification protocol

1. Verify claim-to-evidence entailment.
2. Verify source revision and source span.
3. Check relation direction and entity identity.
4. Check temporal and geographic scope.
5. Check population and operating conditions.
6. Check units, arithmetic, denominators and rounding.
7. Check contradiction and uncertainty disclosure.
8. Check causal language against causal evidence.
9. Check quotations and paraphrases against source content.
10. Check privacy, license and safety constraints.
11. Check final formatting has not removed material qualifiers.
12. Remove, qualify or abstain from unsupported claims.

## 14. Feedback and learning boundary

User correction, retrieval failure, answer rejection or successful retrieval may create a candidate episode and diagnostic event. It does not automatically alter canonical knowledge, retrieval policy, ranking weights or entity mappings. AL-567 consolidation and canonical-owner governance remain authoritative. Retrieval policy changes require versioned regression evaluation and owner approval.

## 15. Forty procedures AL568.01–AL568.40

### AL568.01 — Query intake

Capture immutable raw request, language, modality, time, scope, constraints, requested format and authorization context.

### AL568.02 — Intent classification

Assign one or more task types; preserve uncertainty and mixed intent.

### AL568.03 — Obligation decomposition

Extract required entities, relations, attributes, quantities, units, times, jurisdictions, populations and output constraints.

### AL568.04 — Ambiguity detection

Identify ambiguous referents, polysemy, missing parameters and conflicting constraints.

### AL568.05 — Clarification decision

Ask one decisive clarification or proceed under explicit bounded assumptions.

### AL568.06 — Context reconstruction

Retrieve relevant authorized conversation context while distinguishing user statements, canonical facts and hypotheses.

### AL568.07 — Memory routing

Route obligations across working, episodic, semantic, procedural, archival, review and retrieval-first tiers.

### AL568.08 — Entity linking

Resolve mentions to stable IDs using aliases, context and temporal validity; permit unresolved alternatives.

### AL568.09 — Typed fact retrieval

Retrieve typed attributes and relations with direction, qualifiers, units, time and provenance.

### AL568.10 — Hybrid lexical and symbolic retrieval

Combine exact identifiers, lexical search, ontology lookup and constrained relational queries.

### AL568.11 — Semantic candidate retrieval

Use semantic similarity for candidate discovery only; record model, index and score semantics.

### AL568.12 — Temporal retrieval

Resolve valid-time and transaction-time queries without substituting present state for historical state.

### AL568.13 — Episodic recall

Retrieve events with sequence, participants, context and source/observation distinctions.

### AL568.14 — Procedural recall

Retrieve procedures with preconditions, validation status, failure modes, safety and authorization constraints.

### AL568.15 — Causal path retrieval

Retrieve causal/mechanism paths with assumptions, evidence and identifiability state.

### AL568.16 — Multi-hop path construction

Build typed paths from obligations to source assertions; expose missing or disputed edges.

### AL568.17 — Source restoration

Restore original passages, tables or records behind derived triples and summaries when possible.

### AL568.18 — Provenance classification

Identify primary, secondary, derived, simulated, expert, user-supplied and generated sources.

### AL568.19 — Evidence candidate filtering

Exclude candidates violating access, scope, time, type, unit, license or task constraints; record reasons.

### AL568.20 — Contextual ranking

Rank by obligation coverage, scope, source role, freshness, evidence quality and diversity.

### AL568.21 — Evidence sufficiency assessment

Assess each obligation as supported, qualified, contested, insufficient, unavailable or ambiguous.

### AL568.22 — Contradiction surfacing

Detect incompatible claims, definitions, time states and measurements; preserve alternatives.

### AL568.23 — Uncertainty decomposition

Keep epistemic, measurement, sampling, model, temporal, extraction, retrieval and interpretive uncertainty separate.

### AL568.24 — Grounded inference

Construct explicit deductions, inductions, abductions, analogies and model predictions with premises and limits.

### AL568.25 — Answer claim graph

Represent each answer claim and its supporting, qualifying, contradicting and inference links.

### AL568.26 — Answerability planning

Choose answer, qualified answer, partial answer, clarification, abstention or research handoff.

### AL568.27 — Answer structure planning

Organize supported claims while preserving scope, caveats, units and requested format.

### AL568.28 — Claim-level attribution

Attach each verifiable claim to exact source spans or canonical memory revisions.

### AL568.29 — Citation entailment validation

Verify that cited source actually supports the associated proposition and qualifiers.

### AL568.30 — Contrary evidence inclusion

Ensure material dissent, exceptions and contrary findings remain visible.

### AL568.31 — Numerical verification

Check arithmetic, units, denominators, conversions, significant figures and calculation provenance.

### AL568.32 — Scope verification

Check time, locale, jurisdiction, population, version and operating conditions.

### AL568.33 — Consistency audit

Check entities, relation direction, terminology, modality and internal contradictions.

### AL568.34 — Unsupported-claim audit

Detect unsupported details, invented values, causal overreach and false attribution.

### AL568.35 — Safety and privacy review

Apply domain risk, access, privacy, licensing and action-authorization constraints.

### AL568.36 — Limitation reporting

Report answerability and uncertainty in calibrated language without unsupported numeric certainty.

### AL568.37 — Final answer construction

Render coherent output from the validated claim graph and preserve user constraints.

### AL568.38 — Trace and feedback capture

Store query-to-answer trace and feedback as candidate episodes, never automatic canonical knowledge.

### AL568.39 — Retrieval failure diagnosis

Classify ambiguity, index gap, inaccessible source, contradiction and insufficient coverage.

### AL568.40 — Retrieval policy governance

Evaluate policy changes with versioned regression suites and explicit owner approval.

## 16. Required output artifacts

QueryRecord, QueryObligation, ContextSnapshot, MemoryRouteDecision, EntityResolutionSet, RetrievalCandidate, CandidateExclusionRecord, RetrievalTrace, EvidencePath, SourceRestorationRecord, EvidenceAdmissibilityDecision, AnswerabilityAssessment, UncertaintyProfile, InferenceStep, AnswerClaim, ClaimEvidenceLink, CitationEntailmentReport, AnswerVerificationReport, AnswerPlan, FinalAnswerRecord, RetrievalFailureReport, ResearchHandoff and RetrievalPolicyEvaluation.

All artifacts have stable identifiers, schema versions, provenance, timestamps, access labels and revision references.

## 17. Acceptance boundary

AL-568 is complete as an L1 specification when each answer can be reconstructed from query obligations, authorized memory snapshot, retrieval methods, candidate decisions, evidence paths, inference steps, claim graph and verification report; ambiguity and insufficiency can produce clarification or abstention; citations are checked at claim level; retrieval failure can trigger scoped research; and no retrieval result can autonomously update canonical memory.

## 18. Implementation boundary

Documentary specification only. No working retriever, graph database, embedding index, hybrid ranking engine, question parser, source restoration service, citation entailment model, answer generator, runtime benchmark, SQL migration or executed tests are claimed. All validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
