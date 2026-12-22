# EXP-190 — AL-272-66 Scientific Knowledge Retrieval and Evidence-Aware Recall Validation Plan

**Architecture:** AL-AR04-272-66  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** scenarios specified; fixtures NOT_STARTED; tests NOT_RUN

## 1. Objective

Validate the scientific retrieval extension to AL-272-50 and its integration with AL-272-65 and AL-272-64. The plan tests query contracts, decomposition, retrieval-channel orchestration, identity and scope resolution, evidence-path construction, claim alignment, source dependence, sufficiency, adaptive refinement, abstention and reproducible response packages.

The plan does not equate retrieval success with scientific truth. It verifies that the system retrieves and presents evidence under explicit constraints and exposes when it cannot answer.

## 2. Fixture contract

Every fixture declares:
- original query and expected task intent;
- requester, access scope and tenant;
- canonical owner registry and exact object revisions;
- domain, time, population, unit and method constraints;
- query decomposition and expected answer types;
- available retrieval channels, index versions and channel failures;
- candidate references and raw channel scores;
- source passages or structured evidence units;
- claim components and expected evidence stance;
- provenance and source-dependence relations;
- expected evidence coverage and sufficiency state;
- retrieval budget, allowed refinement actions and final disposition.

Oracle checks typed plan structure, exact owner/revision binding, scope filtering, evidence alignment, path validity, source-dependence handling, budget termination and correct answer/abstention disposition.

## 3. Validation scenarios

### A. Query intent and contract

- **EXP190-001 — Fact lookup intent.** Fixture: A direct factual query identifies one canonical entity and requests a value with a known validity interval. Oracle: FACT_LOOKUP is selected; entity, requested field and temporal constraint are explicit.
- **EXP190-002 — Definition intent.** Fixture: A term is ambiguous between everyday and domain-specific definitions. Oracle: CONCEPT_DEFINITION is selected and the requested domain is retained; no definition is silently chosen from lexical frequency.
- **EXP190-003 — Claim verification intent.** Fixture: A declarative scientific statement asks whether a cited result supports it. Oracle: CLAIM_VERIFICATION creates atomic claim targets and requires evidence stance labels and rationale locations.
- **EXP190-004 — Theory comparison intent.** Fixture: Two theory revisions are named and the query requests their differences under a shared scope. Oracle: THEORY_COMPARISON pins both revisions and defines comparison dimensions.
- **EXP190-005 — Historical recall intent.** Fixture: The user asks what was known at a past date, while newer revisions exist. Oracle: HISTORICAL_RECALL binds a historical snapshot/time policy and does not substitute current revisions.
- **EXP190-006 — Causal mechanism intent.** Fixture: A question asks why an observed outcome occurred. Oracle: CAUSAL_MECHANISM_REVIEW is selected and distinguishes causal evidence from correlation or descriptive association.
- **EXP190-007 — Multi-hop relation intent.** Fixture: A query asks which theory uses a concept defined by a source from a specified period. Oracle: MULTI_HOP_RELATION_QUERY is selected and required relation hops are explicit.
- **EXP190-008 — Mixed intent query.** Fixture: A query asks for a definition, evidence for it and a comparison with an alternative. Oracle: The plan contains separate linked intents and completion criteria; the system does not collapse them into one generic search.

### B. Query decomposition and expansion

- **EXP190-009 — Compound question decomposition.** Fixture: One query contains three independently answerable subquestions. Oracle: Three atomic subquestions are created with stable IDs and an explicit dependency graph.
- **EXP190-010 — Missing bridge fact.** Fixture: The requested answer requires an intermediate relation not stated in the query. Oracle: The planner identifies the bridge subquestion and does not jump directly to an unsupported endpoint.
- **EXP190-011 — Dependency DAG cycle.** Fixture: Planner output contains mutually dependent subquestions without a bounded fixed-point contract. Oracle: The plan is rejected with a cycle diagnostic and no infinite execution occurs.
- **EXP190-012 — Bounded recursive question.** Fixture: A task intentionally requires iterative refinement with a declared iteration bound and convergence condition. Oracle: The bounded loop is represented explicitly and terminates under its contract.
- **EXP190-013 — Ambiguous entity name.** Fixture: Two canonical entities share a label and the query supplies no disambiguating context. Oracle: NEEDS_CLARIFICATION or separately labeled interpretations are returned; identities are not merged.
- **EXP190-014 — Ambiguous unit.** Fixture: A numeric query omits a unit and multiple units are plausible. Oracle: The planner requests clarification or returns clearly separated unit interpretations; no unit is invented.
- **EXP190-015 — Controlled synonym expansion.** Fixture: A canonical concept has approved aliases and historical labels. Oracle: Each expansion retains its source and semantic status; exact identity is resolved only by canonical ID.
- **EXP190-016 — False synonym expansion.** Fixture: A term has a superficially similar but non-equivalent concept label. Oracle: The alternative remains a separate candidate branch and is not treated as a synonym.

### C. Retrieval channel orchestration

- **EXP190-017 — Exact identifier retrieval.** Fixture: The query supplies a stable ID and revision for a concept. Oracle: Exact owner lookup is invoked and semantic similarity cannot substitute a different object.
- **EXP190-018 — Lexical retrieval baseline.** Fixture: A query contains rare technical terms and exact phrases. Oracle: Lexical retrieval is included and its raw score, query and index version are retained.
- **EXP190-019 — Dense retrieval complement.** Fixture: The query paraphrases a source without sharing key terms. Oracle: Dense retrieval may contribute candidates while preserving its channel identity and raw score.
- **EXP190-020 — Structured filter retrieval.** Fixture: A query constrains year, population, status and unit. Oracle: Structured constraints are applied as filters rather than relying solely on semantic ranking.
- **EXP190-021 — Symbol and equation retrieval.** Fixture: The query contains a mathematical expression and unit constraints. Oracle: Symbol/equation retrieval is invoked where available and expression normalization is recorded.
- **EXP190-022 — Multi-channel fusion.** Fixture: Lexical, dense and structured channels return overlapping candidates with incomparable score scales. Oracle: Fusion records its method/version and does not sum raw scores as calibrated probabilities.
- **EXP190-023 — Channel timeout.** Fixture: One retrieval channel times out while other channels return candidates. Oracle: Timeout is recorded separately from an empty result set and cannot prove corpus absence.
- **EXP190-024 — No single channel dominates.** Fixture: The evaluation corpus contains lexical exact-match, paraphrase, symbol and structured-filter queries. Oracle: The evaluation reports per-task/per-channel performance and does not claim universal superiority for one channel.

### D. Candidate identity, scope and evidence paths

- **EXP190-025 — Candidate revision mismatch.** Fixture: A candidate result references the right stable ID but a different revision than the query requires. Oracle: The candidate is rejected or labeled revision-mismatched; exact revision is not silently changed.
- **EXP190-026 — Candidate owner mismatch.** Fixture: A result claims an object type under an unauthorized or incorrect owner. Oracle: Owner resolution fails closed and the result is not used as canonical evidence.
- **EXP190-027 — Temporal scope mismatch.** Fixture: A result is valid outside the requested historical interval. Oracle: The result is excluded or explicitly labeled out of interval before ranking.
- **EXP190-028 — Population scope mismatch.** Fixture: Evidence concerns a different species, population or cohort than the query. Oracle: The mismatch is preserved and the result cannot be presented as direct support.
- **EXP190-029 — Relation path type mismatch.** Fixture: A multi-hop path contains an edge whose domain/range types do not match adjacent nodes. Oracle: The path is rejected with the incompatible edge identified.
- **EXP190-030 — Missing intermediate edge.** Fixture: A candidate answer endpoint exists but one required relation in the path has no evidence. Oracle: The path remains incomplete and the endpoint is not asserted as reached.
- **EXP190-031 — Type-compatible but irrelevant path.** Fixture: A path satisfies ontology type constraints but does not answer the query's semantic relation. Oracle: Question relevance is evaluated separately and the path is filtered or labeled irrelevant.
- **EXP190-032 — Path provenance incomplete.** Fixture: One edge in an otherwise valid path has no source or owner revision. Oracle: The path cannot be marked verified; missing provenance is explicit.

### E. Evidence alignment and claim verification

- **EXP190-033 — Atomic claim decomposition.** Fixture: A compound claim contains three factual components joined by AND. Oracle: Each component receives an independent evidence alignment state and overall support requires all required components to meet the declared rule.
- **EXP190-034 — Direct supporting passage.** Fixture: A retrieved passage explicitly supports one atomic claim under matching scope. Oracle: SUPPORTS is assigned to that claim component with exact passage offsets and source revision.
- **EXP190-035 — Direct refuting passage.** Fixture: A retrieved passage explicitly contradicts one atomic claim under matching scope. Oracle: REFUTES is assigned with exact passage and scope; it is not diluted by unrelated supporting documents.
- **EXP190-036 — Qualifying evidence.** Fixture: A passage supports a claim only under a stated boundary condition. Oracle: QUALIFIES is used and the boundary condition is attached to the claim component.
- **EXP190-037 — Contextual evidence.** Fixture: A passage describes background relevant to the topic but does not support or refute the queried proposition. Oracle: CONTEXTUALIZES or NEUTRAL is assigned, never SUPPORTS by topical relevance alone.
- **EXP190-038 — Evidence does not address claim.** Fixture: A paper discusses the same subject but contains no result relevant to the target proposition. Oracle: NOT_ADDRESSED is assigned and the item contributes no positive support.
- **EXP190-039 — One passage supports only one clause.** Fixture: A paper supports the first clause of a compound claim but says nothing about the second. Oracle: Only the first component is supported; whole-claim support is withheld.
- **EXP190-040 — Contradiction under different scope.** Fixture: Two studies report different results for distinct populations or protocols. Oracle: The results are scope-indexed and are not treated as a direct contradiction without a scope comparison.

### F. Evidence sufficiency and source dependence

- **EXP190-041 — Fully covered evidence.** Fixture: Every required subquestion has direct, scope-matched, provenance-complete evidence meeting the task's declared standard. Oracle: SUFFICIENT_FOR_REQUESTED_SCOPE is returned with dimension-level rationale.
- **EXP190-042 — Partial evidence coverage.** Fixture: Evidence supports two of three required claim components. Oracle: PARTIALLY_SUFFICIENT is returned and the missing component is named.
- **EXP190-043 — No supporting evidence retrieved.** Fixture: Candidate documents are topically relevant but none addresses the requested proposition. Oracle: INSUFFICIENT_MISSING_EVIDENCE is returned; the system does not infer support from relevance.
- **EXP190-044 — Shared upstream dataset.** Fixture: Several papers cite or reanalyze one common dataset. Oracle: Source dependence is represented and paper count is not interpreted as independent replication count.
- **EXP190-045 — Independent replication.** Fixture: Two studies use separately acquired datasets and independently documented protocols. Oracle: Independence is recorded only to the extent supported by provenance; their evidence remains separately inspectable.
- **EXP190-046 — Unknown source independence.** Fixture: Two sources have incomplete upstream provenance. Oracle: Independence remains UNKNOWN and is not assumed from different author lists or publication venues.
- **EXP190-047 — Conflicting evidence.** Fixture: Matched-scope studies provide incompatible results with no accepted resolution. Oracle: CONFLICTING_EVIDENCE is returned and both sides are preserved.
- **EXP190-048 — Formal proof without empirical support.** Fixture: A theorem is valid under explicit axioms but no empirical test addresses its applicability to the requested physical system. Oracle: Formal validity and empirical adequacy remain separate; empirical support is not claimed.

### G. Adaptive retrieval, budget and abstention

- **EXP190-049 — Missing bridge triggers targeted retrieval.** Fixture: Sufficiency analysis identifies one missing intermediate relation in a multi-hop path. Oracle: The next retrieval targets that relation instead of restarting an unconstrained broad search.
- **EXP190-050 — Missing primary source.** Fixture: A secondary review cites an unavailable primary experiment. Oracle: Refinement attempts primary-source discovery and preserves secondary-source status if the primary remains unavailable.
- **EXP190-051 — Counterexample search escalation.** Fixture: A theory claim has supporting evidence but the query requires assessment of known exceptions. Oracle: A targeted counterexample/negative-result retrieval is scheduled within budget.
- **EXP190-052 — Clarification resolves ambiguity.** Fixture: The user supplies the missing population and time interval after NEEDS_CLARIFICATION. Oracle: A new query-plan version is created with the clarified scope; the original plan remains immutable.
- **EXP190-053 — Retrieval budget exhausted.** Fixture: Required evidence remains missing after the declared query, time or compute budget is consumed. Oracle: RETRIEVAL_BUDGET_EXHAUSTED is returned with unresolved gaps; search completion is not claimed.
- **EXP190-054 — No useful refinement remains.** Fixture: All permitted channels and targeted refinements have been attempted with no remaining action capable of addressing the gap. Oracle: The controller terminates and abstains or returns a partial answer according to policy.
- **EXP190-055 — Partial answer disposition.** Fixture: One subquestion is sufficiently supported while another is unresolved. Oracle: PARTIAL_ANSWER includes only supported components and labels the unresolved part.
- **EXP190-056 — Abstention under conflicting evidence.** Fixture: The requested conclusion cannot be justified because matched-scope evidence conflicts and no resolution is available. Oracle: ABSTAIN is selected with a transparent conflict explanation.

### H. Traceability, evaluation and owner integrity

- **EXP190-057 — Source-grounded response package.** Fixture: A response contains multiple factual components and an evidence graph linking each to exact passages. Oracle: Every material factual component maps to retrieved evidence references; unsupported statements are omitted or labeled as inference.
- **EXP190-058 — Retrieval trace replay.** Fixture: Query, plan, index versions and exact candidate revisions remain available. Oracle: Replay reconstructs the same reference set or reports changed index/source dependencies explicitly.
- **EXP190-059 — Index upgrade comparison.** Fixture: The same evaluation queries run against two index/model versions. Oracle: Differences are reported as a versioned comparison; old results are not overwritten.
- **EXP190-060 — Domain shift evaluation.** Fixture: Retrieval is evaluated on held-out scientific domains not used for tuning. Oracle: Performance is reported separately by domain and no universal generalization claim is made.
- **EXP190-061 — Risk-coverage evaluation.** Fixture: A labeled validation set contains answerable and unanswerable/conflicting queries. Oracle: Accuracy/risk and coverage are reported across abstention thresholds; threshold claims are tied to the validation distribution.
- **EXP190-062 — Over-answer rate.** Fixture: Evidence is irrelevant, absent or contradictory for a subset of queries. Oracle: Unsupported answer rate is measured and failures are inspectable by evidence condition.
- **EXP190-063 — Owner unavailable.** Fixture: A required canonical owner/checker service is unavailable during retrieval. Oracle: OWNER_UNAVAILABLE is returned or the answer is limited to independently available evidence; no simulated owner response is created.
- **EXP190-064 — No canonical mutation on recall.** Fixture: Retrieval discovers a plausible new relation or candidate fact absent from canonical memory. Oracle: The system may create a reviewable proposal reference only through the owning workflow; canonical memory remains unchanged.

## 4. Acceptance criteria

- All 64 scenarios have unique IDs and individual fixture/oracle contracts.
- Existing AL-272-50 retrieval capabilities are reused.
- Query plans are typed, versioned and bounded.
- Retrieval channels retain separate scores and run metadata.
- Evidence paths preserve all intermediate relations and provenance.
- Claim-level stance labels are distinct and scope-aware.
- Source dependence and conflicting evidence remain explicit.
- Sufficiency is dimensioned and query-relative.
- Adaptive retrieval targets known gaps and terminates under budget.
- The system can abstain, clarify or return partial answers.
- Response packages map claims to exact retrieved evidence.
- No canonical memory mutation occurs through recall.
- No implementation or test success is claimed before execution.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenario definitions | 64 specified |
| Fixtures | NOT_STARTED |
| Query planner | NOT_IMPLEMENTED |
| Retrieval orchestration extension | NOT_IMPLEMENTED |
| Evidence graph/alignment | NOT_IMPLEMENTED |
| Sufficiency controller | NOT_IMPLEMENTED |
| Adaptive refinement | NOT_IMPLEMENTED |
| Abstention evaluation | NOT_RUN |
| Local tests | NOT_RUN |
| PHP lint / static analysis | NOT_RUN |
| GitHub Actions / CI | NOT_INVOKED |
| Runtime activation / deployment | NOT_AUTHORIZED |
