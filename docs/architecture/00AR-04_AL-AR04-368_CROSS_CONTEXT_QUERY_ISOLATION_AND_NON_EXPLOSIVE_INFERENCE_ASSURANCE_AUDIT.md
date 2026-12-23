# AL-AR04-368 — Cross-Context Query Isolation & Non-Explosive Inference Assurance Audit

**ID:** AL-AR04-368  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-367  
**Research:** 67  
**Validation plan:** EXP-281  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-368 is a read-only cross-owner assurance audit of query-time reasoning across cognitive contexts. It checks whether an inference or answer assembled from a context containing unresolved, scope-limited, incompatible or paraconsistent information remains bounded by the exact context, assumptions, evidence snapshot, query semantics and consumer contract that justified it.

The audit's central question:

**Can every conclusion delivered by a downstream cognitive consumer be traced to a valid inference under the exact context in which its premises are applicable, without allowing a local contradiction, context switch, omitted qualifier, mixed snapshot or four-valued status to produce an unrelated conclusion or false global certainty?**

This is not another contradiction detector or arbitration engine. AL-237 detects and classifies information contradictions and systemic anomalies. AL-272-59 owns conflict analysis, evidence arbitration, four-valued query evaluation, minimal revision proposals and abstention. AL-352 audits semantic/provenance fidelity during knowledge consolidation. AL-335 checks compatibility of a versioned input bundle for a declared consumer. AL-368 audits the *execution boundary between those owner results and actual downstream query/inference/response/decision consumers*.

It focuses on runtime query and inference handoffs, including retrieval, synthesis, analogy, abstraction, planning, explanation and response construction. It checks whether the consumer received and respected the context and logic contract; it does not calculate the canonical answer.

## 2. Architectural gap and non-duplication

Repository inspection established the following existing owners:

| Owner | Canonical responsibility | AL-368 relationship |
|---|---|---|
| AL-237 | Detect information contradictions, dependency anomalies, context/metric mismatch and systemic anomalies | Consumes exact conflict/anomaly findings; does not redetect them |
| AL-272-59 | ConflictCase, evidence arbitration, argument graph, four-valued/paraconsistent query evaluation, alternative explanations, minimal revision, abstention and reopening | Consumes its exact query/arbitration semantics and verdicts; does not implement a second logic engine |
| AL-352 | Read-only fidelity audit of consolidation, semantic preservation, contradiction coexistence and non-explosive containment receipts | Consumes consolidation-fidelity findings; AL-368 checks live downstream query paths rather than consolidation transformations |
| AL-335 | Cross-domain version/scope/schema/context compatibility and consumer eligibility | Consumes compatibility verdicts; does not calculate compatibility |
| AL-339 | Contextual retrieval, semantic disambiguation, reconstruction and applicability | Consumes retrieval/context receipts; does not retrieve or disambiguate |
| AL-340 | Cross-owner claim lineage and epistemic-status continuity | Consumes exact lineage/status handoffs |
| AL-054 | Evidence synthesis, contradiction classification, confidence calibration and promotion gates | Consumes evidence-synthesis receipts |
| AL-098 | Concept formation, invariant discovery and cross-context generalization | Consumes abstraction/transfer evidence and scope boundaries |
| AL-129 | Parallel branch conflict detection, invariant checks and deterministic state merge | Consumes branch/merge receipts; no merge or retry |
| AL-130 | Provenance, discrepancy diagnosis, fault localization and deterministic replay | Consumes trace and replay receipts |
| AL-131 | Hypothesis lifecycle, epistemic self-audit and governed belief revision | Consumes hypothesis/revision state; does not revise beliefs |
| AL-274 | Grounded live response construction, claim binding, response validation and correction events | Consumes response construction and validation receipts |
| AL-330 | Governed model/knowledge revision lifecycle, impact, approval and post-change monitoring | Consumes exact revision events |
| AL-356 | End-to-end cognitive execution semantics and cross-owner conformance | Consumes execution lifecycle receipts |
| AL-367 | Historical downstream exposure and correction-obligation audit | Consumes exposure/correction findings where a prior output is affected |

AL-368 owns only a **read-only assurance view of query-context-to-consumer conformance**. It does not own any canonical graph, claim, evidence, conflict, argument, hypothesis, world model, memory, context bundle, response, action or event ledger.

### Explicitly forbidden duplication

AL-368 MUST NOT:
- create a second contradiction detector, ConflictCase registry, evidence arbiter, argument graph, paraconsistent engine, truth-maintenance system or belief-revision engine;
- invent new truth values or silently reinterpret AL-272-59's four-valued semantics;
- resolve competing claims, rank sources, calibrate confidence or select the winning hypothesis;
- reconstruct missing provenance or infer a canonical context from prose;
- create a new dependency graph, world model, memory store, query broker or global workspace;
- merge contexts or make incompatible contexts compatible;
- rewrite a consumer's query, claims, assumptions or output;
- silently drop a premise, exception, defeater, uncertainty or scope qualifier to make inference succeed;
- authorize a decision, action, publication, deployment or external communication;
- claim universal logical soundness from a finite scenario suite.

## 3. Problem statement

A contradiction can be correctly represented in the source subsystem and still become dangerous at a downstream boundary.

Examples:
1. A four-valued claim state is flattened to a Boolean true/false field by a consumer adapter.
2. A consumer reads both (P) and (
eg P) but applies classical explosion and derives unrelated (Q).
3. A query scoped to machine M1 is reused for M2 without a context switch or compatibility receipt.
4. A claim true under condition C is exported without C.
5. A retrieval result from an old snapshot is combined with a current model version.
6. A planner receives an unresolved scientific disagreement as if it were an adjudicated fact.
7. An analogy engine transfers a relation across domains despite an explicit non-transfer boundary.
8. A summarizer preserves both propositions but omits that they refer to different time intervals.
9. A response builder emits a single definitive sentence from mutually incompatible claims without qualification.
10. A downstream process treats UNKNOWN as FALSE or as permission to proceed.
11. A query consumer interprets BOTH (support and refutation) as TRUE without retaining conflict status.
12. A consumer interprets NEITHER (neither support nor refutation) as FALSE.
13. A local adjudication is incorrectly treated as global adjudication across all contexts.
14. A hypothesis candidate is treated as an accepted model because its status field was not propagated.
15. An inference is logically valid in an isolated branch but invalid after branch context is discarded.
16. A context identifier is reused for different content revisions.
17. Two independently valid owner records are mixed despite incompatible task, unit, population, coordinate frame or temporal scope.
18. A proof/derivation is replayed with different premises but the old receipt remains attached.
19. A consumer's query language does not support a source logic feature, but the adapter silently approximates it.
20. A missing defeater/undercutter causes a support edge to be misread as conclusive.
21. An evidence source appears multiple times through derivative reports and is treated as independent corroboration.
22. A rule is valid only under a policy version that has since expired.
23. A negative claim is generated by absence of evidence despite an open-world assumption.
24. A closed-world database query is exported into an open-world scientific context without qualification.
25. A universal statement is inferred from a bounded sample.
26. A context-specific contradiction is treated as a contradiction in every context.
27. A contradiction in one predicate contaminates unrelated predicates due to an overbroad shared context.
28. A consumer uses a stale cache after the conflict owner reopens the case.
29. A consumer uses a conflict result from a different policy version.
30. An answer contains a correct proposition but loses the epistemic qualifier during natural-language realization.
31. A planner uses an unresolved proposition as a hard precondition.
32. A safety gate receives a context eligibility result but mistakes it for truth or authorization.
33. A query returns an empty result and the caller interprets it as proof of absence.
34. A conflict resolution is scoped to one entity, but an alias causes it to be applied to another.
35. A derived concept is used outside the environment in which its invariant was supported.
36. A cross-owner handoff preserves claim text but drops polarity, modality or quantifier.
37. A result is cached without the query, logic, context and snapshot identity.
38. A resource timeout yields a partial proof but the caller labels it complete.
39. A consumer uses a heuristic fallback without disclosing that formal semantics were unavailable.
40. An audit itself infers that no explosion occurred because no bad conclusion was observed in an incomplete trace.

## 4. Core semantic distinctions

- Contradiction detection ≠ contradiction resolution.
- Conflict arbitration ≠ proof of truth.
- Paraconsistency ≠ permission to accept every inconsistent conclusion.
- Context isolation ≠ permanent separation of all knowledge.
- Context compatibility ≠ truth, authorization or action readiness.
- A claim's local support status ≠ global applicability.
- Four-valued support/refutation state ≠ ordinary Boolean truth.
- Neither-supported-nor-refuted ≠ false.
- Both-supported-and-refuted ≠ unqualified true.
- Unknown ≠ false; unknown ≠ true.
- No result ≠ negative result.
- A valid derivation under assumptions ≠ valid derivation after assumptions are dropped.
- A proof trace ≠ proof that the input premises are true.
- A query result ≠ canonical knowledge promotion.
- A consumer eligibility receipt ≠ permission to execute.
- A contradiction local to a scope ≠ global contradiction.
- A conflict group ≠ one proposition if members have different entities, times, modalities or applicability.
- An output with multiple claims can have different epistemic states per claim.
- A model's prediction ≠ observation.
- A hypothesis ≠ accepted theory.
- A source count ≠ independent evidence count.
- A cached answer is valid only under its exact query, context, evidence, logic and rule versions.
- A missing trace makes the audit UNKNOWN, not PASS.

## 5. Formal model

Pin one audit case:

`Q = (q, c, s, L, A, E, R, K)`

where:
- (q) — exact query identity, query text/AST digest and query-language version;
- (c) — exact consumer identity, purpose, skill/algorithm version and contract;
- (s) — exact context/snapshot/manifest refs, time and applicability scope;
- (L) — canonical logic semantics and version, including any paraconsistent/four-valued contract;
- (A) — assumptions, premises, rules, defeaters, exceptions and applicability declarations;
- (E) — exact evidence/claim/provenance refs and epistemic status;
- (R) — owner-issued retrieval, inference, transformation, proof and execution receipts;
- (K) — output/decision/response binding and downstream restrictions.

For each query result (y), the audit checks:

`ValidFor(y,Q) = IdentityPinned ∧ ContextCompatible ∧ LogicCompatible ∧ PremiseScopePreserved ∧ StatusPreserved ∧ TraceCompleteWithinDeclaredBoundary ∧ ConsumerContractSatisfied`

This predicate is an audit conformance relation, not a theorem that the claim is true. Every conjunct is evaluated separately as PASS, FAIL, UNKNOWN, NOT_APPLICABLE or NOT_ASSESSED, with exact owner receipts.

A non-explosion check is scoped:

`NonExplosion(Q) := for each queried consequence x, x has a valid derivation under Q's declared logic and premises; x is not derivable solely because an unrelated contradiction exists.`

The audit cannot prove global non-explosion for an arbitrary system from finite tests. It checks logic-owner proof/evaluator receipts and bounded metamorphic/negative test evidence for the declared fragment.

## 6. Four-valued state preservation

AL-272-59 defines its own four-valued query semantics. AL-368 consumes those exact semantics and verifies adapters/consumers do not collapse them.

The audit uses descriptive labels only:
- **SUPPORTED_ONLY** — support evidence exists; no refutation evidence is recorded in the pinned query context.
- **REFUTED_ONLY** — refutation evidence exists; no support evidence is recorded in the pinned query context.
- **BOTH** — support and refutation are both recorded.
- **NEITHER** — neither support nor refutation is recorded.
- **UNKNOWN / INCOMPLETE** — required owner state or query coverage is unavailable.

Do not infer that SUPPORTED_ONLY means metaphysically true, REFUTED_ONLY means metaphysically false, BOTH means arbitrary acceptance, or NEITHER means false. Exact owner-defined mapping and query logic version are mandatory. The labels above are a compatibility vocabulary for audit findings, not a substitute logic implementation.

## 7. Context isolation and controlled interaction

Every context boundary must be explicit and typed. Relevant dimensions include:
- entity identity and alias resolution;
- domain and subdomain;
- task, goal and consumer purpose;
- population, sample and selection process;
- location, environment and operating regime;
- temporal interval, event time and record time;
- units, dimensions, coordinate/reference frames;
- assumptions, interventions and boundary conditions;
- policy, authorization and jurisdiction;
- model, schema, transformation and logic version;
- epistemic status, evidence role and provenance closure;
- open-world/closed-world query assumptions.

Two contexts may interact only through an owner-declared compatibility or transfer contract, with exact transformation and limitation receipts. A controlled bridge does not erase the origin context. The audit checks that each imported premise retains its source context, transfer operation, applicability envelope and limitations.

A consumer may intentionally compare contexts. Such a comparison must declare whether it is:
- SAME_CONTEXT_QUERY;
- CROSS_CONTEXT_COMPARISON;
- CONTROLLED_TRANSFER;
- COUNTERFACTUAL_BRANCH_COMPARISON;
- HISTORICAL_REPLAY;
- CONTEXT_UNRESOLVED.

No context transition is inferred merely because entities share a name or propositions have similar wording.

## 8. Algorithms AL368.01–AL368.36

- **AL368.01 Pin query assurance case:** bind exact query, consumer, context, logic version, owner refs, execution epoch and output digest.
- **AL368.02 Resolve canonical owners:** map every query input/result to AL-237, AL-272-59, AL-335, AL-339, AL-340, AL-352 and relevant domain owners.
- **AL368.03 Verify query identity:** confirm exact query AST/text digest, parameters, language and normalization version.
- **AL368.04 Verify consumer contract:** pin consumer purpose, competency/algorithm version, supported logic fragment and required epistemic fields.
- **AL368.05 Pin context snapshot:** consume owner-issued context/manifest/snapshot refs and exact completeness boundary.
- **AL368.06 Verify context compatibility:** consume AL-335 compatibility verdicts for the exact query consumer; do not calculate compatibility.
- **AL368.07 Verify conflict identity:** bind each conflict result to exact AL-237/AL-272-59 ConflictCase and claim revisions.
- **AL368.08 Verify arbitration semantics:** consume exact AL-272-59 outcome, evidence snapshot, policy version, active alternatives and abstention state.
- **AL368.09 Verify logic contract:** confirm consumer and producer agree on logic semantics, inference rules, four-valued mapping and version.
- **AL368.10 Audit Boolean/four-valued adapters:** detect mapping that collapses BOTH, NEITHER, UNKNOWN, disputed or incomplete states.
- **AL368.11 Audit polarity preservation:** verify negation and refutation are not lost, double-negated or converted by text normalization.
- **AL368.12 Audit modality preservation:** preserve possible, necessary, conditional, obligation, permission, reported and hypothetical distinctions.
- **AL368.13 Audit quantifier preservation:** preserve all/some/none, cardinality, range and quantifier scope across consumer handoffs.
- **AL368.14 Audit entity and alias boundary:** consume canonical entity identity; detect accidental cross-entity context leakage.
- **AL368.15 Audit temporal boundary:** verify valid time, event time, record time and snapshot order for every premise.
- **AL368.16 Audit environment/population boundary:** verify population, sample, environment, operating regime and exclusion constraints.
- **AL368.17 Audit units and coordinate frame:** verify dimensions, units, conversions and coordinate/reference-frame declarations.
- **AL368.18 Audit assumption closure:** check every inference premise has exact assumption/rule refs and no dropped precondition.
- **AL368.19 Audit defeater/exception closure:** verify rebuttals, undercutters, exceptions and qualifications remain visible to the consumer.
- **AL368.20 Audit source dependence:** consume provenance/dependence findings; prevent duplicate descendants from being counted as independent support.
- **AL368.21 Audit context transition:** classify same-context, cross-context comparison, controlled transfer, counterfactual, historical replay or unresolved context.
- **AL368.22 Audit transfer receipt:** consume AL-098/transfer-owner applicability and negative-transfer receipts; do not estimate transfer.
- **AL368.23 Audit inference trace completeness:** verify owner-issued derivation/proof trace covers all premises, rules, transformations and exclusions within its declared boundary.
- **AL368.24 Audit non-explosive consequence evidence:** check that unrelated conclusions are not derived solely from an inconsistent premise set under the declared logic fragment.
- **AL368.25 Audit unrelated-query isolation:** compare query result with and without a logically unrelated conflict; detect spurious result changes.
- **AL368.26 Audit context contamination:** detect facts from a different entity/task/time/environment/policy context entering the query without an authorized bridge.
- **AL368.27 Audit open-world/closed-world semantics:** ensure absence and negative conclusions obey the query owner's declared world assumption.
- **AL368.28 Audit cache identity:** bind cache keys to query, consumer, context, snapshot, logic, policy and schema versions.
- **AL368.29 Audit stale conflict reopening:** detect consumer use of a resolution superseded/reopened by newer owner events.
- **AL368.30 Audit partial/timeout results:** preserve incomplete execution, resource exhaustion and truncated proof status; reject false completeness.
- **AL368.31 Audit retrieval-to-inference handoff:** reconcile AL-339 retrieval candidates, ambiguity, abstention and exact selected refs with inference premises.
- **AL368.32 Audit inference-to-response handoff:** consume AL-274 claim binding and verify epistemic/scope qualifiers survive natural-language realization.
- **AL368.33 Audit inference-to-planning handoff:** verify unresolved or context-limited claims are not silently promoted to hard plan preconditions.
- **AL368.34 Audit consumer-specific restrictions:** verify compatibility, evidence and epistemic states are not mistaken for truth, authority or execution permission.
- **AL368.35 Reconcile cross-owner query findings:** preserve conflicting receipts, unknowns, omitted checks and exact canonical-owner routes.
- **AL368.36 Produce deterministic read-only assurance receipt:** emit query/context/logic/consumer lineage, property findings, non-explosion test coverage, limitations and before/after hashes.

## 9. Invariants INV368-01–INV368-44

1. **INV368-01:** Every audit pins exact query identity and consumer identity.
2. **INV368-02:** Every query is bound to an exact context/snapshot and declared completeness boundary.
3. **INV368-03:** Logic semantics and version are owner-issued, never inferred from labels.
4. **INV368-04:** AL-368 does not implement a second contradiction, arbitration or logic engine.
5. **INV368-05:** Conflict identity and claim revisions remain exact across handoffs.
6. **INV368-06:** A conflict-owner verdict is not a truth proof.
7. **INV368-07:** Four-valued states are not silently collapsed to Boolean values.
8. **INV368-08:** BOTH does not authorize arbitrary acceptance of either polarity.
9. **INV368-09:** NEITHER does not imply false.
10. **INV368-10:** UNKNOWN/INCOMPLETE does not imply false, true or permission to proceed.
11. **INV368-11:** Local contradiction cannot entail an unrelated conclusion solely by explosion.
12. **INV368-12:** Non-explosion claims are limited to the exact logic fragment, rules and tested query boundary.
13. **INV368-13:** A finite test suite does not prove universal logical soundness.
14. **INV368-14:** Context scope is preserved across every query and consumer handoff.
15. **INV368-15:** Context transitions require explicit declared type and owner receipt.
16. **INV368-16:** Similar wording or shared aliases do not establish same entity or context.
17. **INV368-17:** Entity, population, environment and operating regime boundaries are explicit.
18. **INV368-18:** Temporal validity and event/record time are not collapsed.
19. **INV368-19:** Units, dimensions and coordinate frames remain compatible or explicitly unresolved.
20. **INV368-20:** Assumptions and preconditions cannot disappear silently.
21. **INV368-21:** Defeaters, exceptions, rebuttals and undercutters remain visible.
22. **INV368-22:** Polarity, modality, quantifier and relation semantics are preserved.
23. **INV368-23:** Source dependence is not mistaken for independent corroboration.
24. **INV368-24:** A transfer requires canonical transfer/applicability evidence.
25. **INV368-25:** Context-specific evidence cannot be generalized outside its scope without an authorized transfer contract.
26. **INV368-26:** Proof/derivation trace must cover the declared inference boundary.
27. **INV368-27:** Missing trace coverage yields UNKNOWN/INCOMPLETE, not PASS.
28. **INV368-28:** Open-world and closed-world assumptions remain explicit.
29. **INV368-29:** Absence of a query result is not proof of non-existence unless owner semantics warrant it.
30. **INV368-30:** Cache identity includes query, consumer, context, snapshot and logic/policy versions.
31. **INV368-31:** Reopened or superseded conflict results cannot be treated as current without owner confirmation.
32. **INV368-32:** Partial, timed-out or resource-limited inference is never reported as complete.
33. **INV368-33:** Retrieval ambiguity and candidate alternatives are preserved through inference handoff.
34. **INV368-34:** Natural-language realization preserves epistemic status and applicability qualifiers.
35. **INV368-35:** Unresolved claims are not silently promoted to hard planning preconditions.
36. **INV368-36:** Compatibility does not imply truth, authorization or action readiness.
37. **INV368-37:** A query consumer cannot mutate canonical claims, conflict cases or evidence.
38. **INV368-38:** Conflicting owner receipts remain visible and are not resolved by timestamp or majority.
39. **INV368-39:** The audit does not create global context or snapshot registries.
40. **INV368-40:** Every finding is bound to exact source, consumer and execution receipts.
41. **INV368-41:** No universal confidence, coherence or contradiction scalar is invented.
42. **INV368-42:** Same pinned inputs and audit rules produce deterministic classifications.
43. **INV368-43:** Before/after integrity checks demonstrate read-only behavior.
44. **INV368-44:** Unknown, omitted and not-assessed checks remain explicitly reported.

## 10. Read-only projections

1. **QueryIdentityProjection** — exact query, parameters, AST/text digest, query language and version.
2. **ConsumerContractProjection** — consumer purpose, competency version, supported logic fragment and output obligations.
3. **ContextSnapshotProjection** — exact context/snapshot refs, scope, completeness boundary and temporal semantics.
4. **ConflictAndArbitrationProjection** — exact conflict cases, claim revisions, evidence snapshot, owner verdict and alternatives.
5. **LogicSemanticsProjection** — owner-defined inference rules, four-valued mapping, policy and logic version.
6. **PremiseAndAssumptionProjection** — premises, assumptions, rules, defeaters, exceptions and applicability declarations.
7. **InferenceTraceProjection** — derivation/proof steps, source lineage, transformations, omissions and trace coverage.
8. **ContextTransitionProjection** — same-context, cross-context, controlled transfer, counterfactual, replay or unresolved.
9. **ConsumerHandoffProjection** — retrieval-to-inference, inference-to-response, inference-to-planning and downstream receipts.
10. **NonExplosionAssuranceProjection** — bounded negative/metamorphic test evidence, unrelated-query isolation findings, limitations and unknowns.

All projections are transient and read-only. They do not form a second query cache, conflict registry, context store or inference ledger.

## 11. Assurance verdicts

Verdicts are dimension-specific. No single global score is permitted.

- **CONFORMANT_WITHIN_PINNED_SCOPE** — all required checks pass within the exact declared query/consumer/logic/snapshot boundary.
- **CONTEXT_LEAKAGE_DETECTED** — premise or result crossed a context boundary without an authorized bridge.
- **LOGIC_SEMANTICS_MISMATCH** — producer and consumer do not share the declared inference semantics.
- **FOUR_VALUED_COLLAPSE** — a multi-valued epistemic state was reduced without a valid owner contract.
- **NON_EXPLOSION_FAILURE** — a tested unrelated conclusion is derived solely from inconsistent premises contrary to the declared logic.
- **PREMISE_SCOPE_LOSS** — a premise's applicability conditions were omitted or widened.
- **DEFEATER_OR_EXCEPTION_LOSS** — a defeating or qualifying condition was dropped.
- **TRACE_INCOMPLETE** — derivation trace does not cover the declared boundary.
- **STALE_CONFLICT_RESULT** — conflict was reopened/superseded after the consumer snapshot.
- **CACHE_CONTEXT_MISMATCH** — cached result does not match the pinned query/context/logic identity.
- **TRANSFER_UNSUPPORTED** — cross-context premise lacks required transfer/applicability receipt.
- **WORLD_ASSUMPTION_MISMATCH** — open-world/closed-world semantics changed without declaration.
- **CONSUMER_CONTRACT_VIOLATION** — downstream consumer uses result beyond its declared purpose/logic support.
- **OWNER_RECEIPT_CONFLICT** — canonical owner receipts disagree.
- **INCOMPLETE_OR_UNKNOWN** — evidence or execution coverage is insufficient.
- **NOT_ASSESSED / NOT_APPLICABLE** — explicitly recorded where appropriate.

A PASS is not a claim that the conclusion is true. It means only that the inspected handoff respected the declared owner semantics within its pinned scope.

## 12. Cross-owner handoff rules

- AL-237 supplies conflict/anomaly references and classification; AL-368 checks their exact use.
- AL-272-59 supplies arbitration, paraconsistent query semantics, active alternatives, abstention and reopening state; AL-368 checks adapters and consumers.
- AL-335 supplies consumer-context compatibility; AL-368 verifies the exact receipt was used.
- AL-339 supplies retrieval candidates, ambiguity, reconstruction and applicability receipts.
- AL-098 supplies concept/generalization and transfer applicability evidence.
- AL-054 supplies evidence synthesis and source-dependence assessment.
- AL-340 supplies claim lineage and epistemic-status continuity.
- AL-352 supplies consolidation-fidelity and preservation findings.
- AL-274 supplies response/claim bindings and validation receipts.
- AL-129 supplies parallel-branch merge/conflict outcomes.
- AL-130 supplies trace, provenance and deterministic replay references.
- AL-131 supplies hypothesis and belief revision lifecycle.
- AL-356 supplies end-to-end execution conformance.
- AL-367 supplies historical exposure/correction findings where prior output was affected.

If an owner has no machine-readable receipt for a required contract, the result is UNKNOWN/INCOMPLETE and routed for owner review. AL-368 must not infer the contract from implementation guesses or documentation headings.

## 13. Resource and runtime constraints

The audit must be bounded by an explicit budget:
- maximum query count and context count;
- maximum inference trace depth and node/edge count;
- maximum number of premises, defeaters and alternatives;
- maximum replay/metamorphic probes;
- wall-clock and CPU budget;
- memory budget and cancellation behavior.

Budget exhaustion is a first-class result. The audit must not silently truncate the trace and then claim completeness. It should report exact completed/omitted checks, the cutoff point and whether the owner result itself was complete. No large combinatorial enumeration is required for every production query; use representative bounded negative probes and existing proof/evaluator receipts, with deeper validation scheduled separately.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 67: WRITTEN.
- EXP-281: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact query, context, proof and consumer receipts require owner review.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive assurance report does not prove that the underlying premises are true, that all possible contexts were tested, that every downstream consumer is instrumented, or that a formal theorem holds for the whole IThink system. It certifies only conformance of the pinned handoff and bounded checks.
