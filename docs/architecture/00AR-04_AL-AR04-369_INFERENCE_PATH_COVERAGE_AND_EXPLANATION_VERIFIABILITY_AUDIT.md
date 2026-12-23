# AL-AR04-369 — Inference Path Coverage & Explanation Verifiability Audit

**ID:** AL-AR04-369  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-368  
**Research:** 68  
**Validation plan:** EXP-282  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-369 is a read-only, cross-owner assurance audit of whether an explanation of a cognitive result can be independently checked against the exact records of the process that produced that result.

It evaluates the **coverage and verifiability of the path from an originating observation or input through interpretation, retrieval, transformation, inference, evaluation, selection and final claim/output**. It checks which links are directly recorded, which are logically derivable from owner-issued records, which are reconstructed under explicit assumptions, and which remain unknown or unobservable.

AL-369 does not reconstruct missing events, generate explanations, create causal relations, infer undocumented mental operations, replay computation, evaluate the truth of source evidence or select decisions. Those responsibilities remain with canonical owners. AL-369 audits the sufficiency and fidelity of the evidence available to support an explanation artifact.

### Central question

For every material claim in an explanation, can an authorized reviewer follow exact, versioned references backward to the inputs and observations, forward through the transformations and inference operations that actually occurred, inspect the warrant and uncertainty, and distinguish recorded facts from reconstruction, interpretation, post-hoc analysis and unknown internal activity?

The target is not an attractive narrative. The target is a **verifiable explanation whose claims are bounded by the observable execution record**.

## 2. Architectural ownership and non-duplication

Repository inspection established these existing owners:

| Owner | Canonical responsibility | AL-369 relationship |
|---|---|---|
| AL-130 | CognitiveTrace, TraceEvent, DecisionRecord, EvidenceLink, trace completeness, deterministic replay, forensic reconstruction and trace-based explanation | Supplies the canonical trace and reconstruction artifacts. AL-369 does not record, reconstruct, replay or generate explanations |
| AL-336 | Retrospective decision-explanation fidelity, contemporaneous availability/influence, post-hoc rationalization, alternatives and causal overstatement audit | Supplies decision-specific historical fidelity findings. AL-369 does not repeat decision-time analysis |
| AL-340 | Cross-owner claim identity, lineage, epistemic status, semantic qualifier, evidence and provenance continuity | Supplies handoff continuity findings. AL-369 checks whether an explanation can be verified across those handoffs |
| AL-274 | Grounded live response construction, SupportGraph, ClaimVerificationSet, ResponseTrace and claim-to-text binding | Supplies response claims and response trace. AL-369 does not construct conversational responses or re-verify the answer as a response owner |
| AL-356 | End-to-end cognitive execution lifecycle and cross-owner conformance | Supplies execution trace/lifecycle conformance. AL-369 focuses on explanation-to-inference path coverage, not runtime lifecycle |
| AL-368 | Query/context/logic boundary and non-explosive inference assurance | Supplies query and logic conformance findings. AL-369 does not re-evaluate paraconsistent semantics |
| AL-050 / AL-074 | Evidence lifecycle, canonical persistence, snapshots and provenance | Supplies canonical source and persistence records |
| AL-043 / AL-044 / AL-053 / AL-054 | Retrieval, evidence-constrained reasoning, scientific evidence validation and synthesis | Supplies retrieval, reasoning, evidence and synthesis receipts |
| AL-237 / AL-272-59 | Contradiction detection, conflict arbitration and paraconsistent query semantics | Supplies conflict and arbitration receipts |
| AL-098 / AL-339 | Concept abstraction/transfer and contextual retrieval/reconstruction | Supplies applicability and retrieval context |
| AL-131 / AL-330 | Hypothesis/belief revision and governed revision lifecycle | Supplies revision history and state transition receipts |
| AL-238 / AL-327 / causal owners | Event reconstruction, causal world models and governed counterfactual reasoning | Supplies owner-issued reconstruction/causal/counterfactual results |
| AL-012 / AL-073 / AL-028 | Result synthesis, shared working state and plan execution orchestration | Supplies synthesis and task/plan context |

### AL-369 owns

1. A read-only audit contract linking each explanation claim to its supporting path coverage.
2. Coverage analysis from input/observation to intermediate representations, inference, evaluation and output.
3. Classification of each path edge as directly observed/recorded, owner-derived, logically entailed within a declared rule set, reconstructed, asserted without sufficient evidence, or unknown.
4. Detection of unsupported jumps, missing intermediate transformations, mismatched versions, unexplained branch selection and unbound output claims.
5. Verification that a human reviewer can navigate the evidence path and independently test material premises and inference steps using authorized source artifacts.
6. Explicit separation of procedural provenance ("what operations are recorded") from epistemic warrant ("why the conclusion follows") and causal influence ("what actually changed the computation").
7. Coverage/limitation reporting by claim, path segment, source, owner and requested explanation purpose.

### AL-369 explicitly does NOT own

- creation, persistence, repair, completion or canonicalization of CognitiveTrace, DecisionRecord, EvidenceLink, provenance graph or explanation artifact;
- forensic reconstruction of missing events or hidden internal reasoning;
- generation or rewriting of natural-language explanations;
- proof construction, theorem proving, causal inference, counterfactual computation or truth maintenance;
- claim verification already owned by AL-044/AL-274 or evidence validation owned by AL-053/054;
- historical decision influence analysis already owned by AL-336;
- cross-owner claim identity/status repair already owned by AL-340;
- replay, simulation, external tool calls, physical actions or action authorization;
- a second provenance graph, trace ledger, explanation ontology, evidence store, global workspace or query engine;
- a universal explanation-quality, trust, truth or intelligence scalar.

If a canonical owner cannot supply a required receipt, AL-369 reports an observability/contract gap. It must not infer the missing event from a plausible story.

## 3. Problem statement

A process may have a valid trace while a particular explanation is still unverifiable. A trace can be complete for execution accounting but insufficient to substantiate every claim in a human-facing explanation. Conversely, an explanation may cite valid sources while omitting the actual transformation that connected them to the output.

Failure patterns include:

1. Input observation is recorded, final conclusion is recorded, but one or more intermediate operations are absent.
2. An explanation says "because of X" although X was merely present in context and no influence relation is recorded.
3. A source supports a premise, but the premise does not entail the final claim under the recorded inference rule.
4. A chain contains provenance links but no inferential warrant.
5. A chain contains a valid derivation but loses the identity/version of the source premise.
6. An explanation cites an intermediate result whose own upstream lineage is incomplete.
7. A transformation is named but its input/output versions are missing.
8. An operation is described as executed when the trace records only a plan or proposal.
9. A branch is said to have been selected without a selection event or decision record.
10. A rejected alternative is described as considered although no contemporaneous record supports that.
11. A counterexample is omitted from the explanation despite materially limiting the claim.
12. A confidence/uncertainty field is copied from a different stage or context.
13. A causal phrase ("caused", "led to", "therefore") is used for a mere temporal or provenance edge.
14. A logical implication is asserted where only statistical association is recorded.
15. A model prediction is presented as an observation.
16. A hypothesis is presented as an accepted fact.
17. A reconstructed event is presented as an original trace event.
18. A missing trace section is filled with a plausible natural-language bridge.
19. An explanation uses a newer source revision than the one available during the original inference.
20. A final answer claim cannot be mapped to the exact response segment that expressed it.
21. One response sentence combines claims with different source paths and epistemic statuses.
22. A derived claim has no declared rule or transformation version.
23. An explanation uses a summary instead of the primary source but omits the summary's derivation boundary.
24. A provenance graph is mistaken for a causal graph.
25. A causal model result is mistaken for evidence of actual runtime influence.
26. A successful replay is mistaken for proof that the original inference was valid.
27. A deterministic trace is mistaken for proof that the source observation was true.
28. A reviewer can open a source but cannot determine which exact passage/record supports the claim.
29. A cited source is inaccessible, superseded or outside the consumer's permission boundary.
30. A multi-hop path is truncated at a subsystem boundary without marking the unobserved segment.
31. A parallel branch's intermediate result is attributed to the wrong branch.
32. A branch merge hides which inputs were retained, rejected or unresolved.
33. A tool output is attributed to the agent without preserving the tool identity and exact call/response.
34. A memory item is cited without its consolidation/source lineage.
35. An explanation is correct in wording but materially incomplete about alternatives and limitations.
36. An explanation claims completeness while the trace owner reports partial coverage.
37. An explanation is generated after the fact and describes the likely reasoning rather than recorded reasoning.
38. A reviewer is given a single confidence score instead of the missing/weak path segments.
39. An explanation is technically traceable but not verifiable because it withholds necessary method, units or assumptions.
40. An audit concludes PASS because no missing link was noticed, despite not inspecting the full declared path.

## 4. Core distinctions

- **Trace existence** is not trace completeness.
- **Trace completeness** is not explanation coverage.
- **Explanation coverage** is not explanation correctness.
- **Provenance** records origin/derivation; it does not by itself prove truth or causal influence.
- **Derivation** is not automatically logical entailment.
- **Logical entailment** is not empirical truth of premises.
- **Evidence support** is not proof of actual computational influence.
- **Availability** is not retrieval; retrieval is not consideration; consideration is not influence.
- **Temporal order** is not causation.
- **Causal relation** requires a causal owner's warrant; a provenance edge cannot substitute for it.
- **A recorded operation** differs from an intended, proposed, simulated or reconstructed operation.
- **A reconstruction** is not an original event.
- **A missing record** is not evidence that an event did not occur.
- **A source citation** is not a claim-to-source support relation.
- **A complete source path** is not a complete inference path.
- **A valid inference rule** does not make its premises true.
- **A correct output** does not prove that the explanation of how it was reached is faithful.
- **A faithful process trace** does not prove that the process used sound reasoning.
- **A plausible explanation** is not a faithful explanation.
- **A human-readable explanation** is not necessarily independently verifiable.
- **A replay** is a new execution/reconstruction under stated conditions, not a time machine.
- **An explanation can be complete for one audience/purpose and insufficient for another.**
- **An audit PASS** is bounded by exact source artifacts, observed process boundary and requested explanation contract.

## 5. Formal audit model

For each explanation claim (c_i), bind:

`E_i = (c_i, o_i, P_i, W_i, X_i, U_i, V_i, A_i)`

where:
- (c_i) — exact explanation claim, claim identity and text/version;
- (o_i) — exact output/decision/response segment being explained;
- (P_i) — declared path of source entities, observations, intermediate artifacts and owner refs;
- (W_i) — declared warrant: inference rule, evidence relation, model/algorithm, causal result or other owner-defined justification;
- (X_i) — execution/trace evidence for operations that actually occurred;
- (U_i) — uncertainty, counterevidence, defeaters, missing segments and observability boundary;
- (V_i) — versions, timestamps, context, logic and environment identity;
- (A_i) — audience, task and explanation-purpose contract.

Each path edge is independently classified:
- `RECORDED_DIRECTLY` — exact authoritative event/owner receipt records the relation;
- `OWNER_DERIVED` — canonical owner supplies a derived relation with a declared method;
- `LOGICALLY_ENTAILED_WITHIN_RULESET` — follows from pinned premises and exact rule set; this does not assert premise truth;
- `RECONSTRUCTED_WITH_LIMITS` — reconstructed by a canonical owner from incomplete records;
- `ASSERTED_UNWARRANTED` — explanation asserts a link with no adequate supporting receipt;
- `MISSING_OR_UNOBSERVABLE` — no adequate record is available;
- `CONFLICTING_RECEIPTS` — authoritative owner artifacts disagree;
- `NOT_APPLICABLE` — relation is not required by the declared explanation contract.

The audit verdict is a vector, not one score:

`Coverage(E_i) = (identity, source, observation, transformation, inference, selection, output_binding, uncertainty, reviewer_verifiability)`

Each dimension is PASS, FAIL, PARTIAL, UNKNOWN, NOT_ASSESSED or NOT_APPLICABLE with exact refs and limitations.

A path is not "complete" merely because every visible node has a citation. The audit must inspect the declared source-to-output boundary, all required intermediate stages, and owner-reported trace completeness. If the owner has not instrumented a segment, the segment remains unknown.

## 6. Explanation contracts and audience requirements

Every audit request pins:
- explanation artifact ID/version and exact claims;
- result/decision/response being explained;
- task and consumer purpose;
- audience role and technical capability;
- requested explanation type: provenance, procedural, inferential, evidential, causal, contrastive, historical, operational or mixed;
- required detail level and verification objective;
- permitted source access and privacy policy;
- exact trace, evidence, claim-lineage and owner receipt refs;
- requested temporal boundary and whether explanation is retrospective;
- accepted verification operations (inspect source, check calculation, inspect rule, compare alternatives, reproduce a bounded result, etc.).

An explanation sufficient for a software engineer debugging a transformation may not be sufficient for a domain expert validating a scientific claim or an operator checking a safety-related recommendation. The audit therefore checks sufficiency relative to the declared audience and task; it does not impose one universal narrative format.

Audience adaptation may change terminology, ordering and detail, but must not change proposition, modality, certainty, scope, source identity or warrant. If privacy policy restricts source disclosure, the report must state the resulting verification limitation rather than pretend full verifiability.

## 7. Path coverage and warrant verification

### 7.1 Source and observation boundary

For each source premise:
- pin exact source/entity/version and relevant fragment, record, measurement or observation ID;
- preserve original value, units, coordinate/time basis and transformation history;
- distinguish raw observation, source assertion, retrieved passage, sensor reading, tool output, derived feature and memory summary;
- inspect source authenticity/validation status as supplied by its owner;
- do not upgrade source credibility based on trace completeness.

### 7.2 Transformation boundary

For each transformation:
- pin exact activity/algorithm/skill/model version;
- bind exact input and output artifacts;
- preserve parameters, units, normalization, filtering, aggregation, rounding and exclusions;
- classify whether the operation is executed, proposed, simulated, reconstructed or merely described;
- verify the trace owner records the operation and its completion status;
- identify any opaque or uninstrumented transformation.

### 7.3 Inference boundary

For each inference:
- pin premises, rule/model version, assumptions and context;
- distinguish deductive, inductive, abductive, statistical, causal, heuristic, analogy-based and policy-based warrant;
- inspect whether the explanation's language matches the warrant strength;
- retain defeaters, counterexamples, alternatives and unresolved conflicts;
- distinguish valid derivation from empirically supported conclusion;
- do not run the inference again or replace the canonical result.

### 7.4 Selection and decision boundary

For each selected result:
- pin the selection event, decision criterion, candidate set and owner receipts;
- distinguish generated candidate, considered candidate, rejected candidate, selected candidate, approved decision and executed action;
- ensure a post-hoc rationale is not presented as contemporaneous influence;
- route historical decision claims to AL-336;
- do not rank alternatives or authorize the selected action.

### 7.5 Output binding boundary

For each final claim:
- bind exact response segment, answer claim, decision field or output artifact;
- preserve one-to-many and many-to-one transformations without losing claim identity;
- detect unsupported additions, deleted qualifiers, merged epistemic states and unbound numbers/dates/causal language;
- consume AL-274 and AL-340 verification/continuity receipts;
- do not rewrite the response or canonical claim.

## 8. Algorithms AL369.01–AL369.36

- **AL369.01 Pin explanation audit request:** bind exact explanation artifact/version, result/decision/response, task, audience, purpose, requested detail and execution boundary.
- **AL369.02 Resolve canonical owners:** map every path segment to its exact trace, evidence, reasoning, response, decision, memory and domain owner.
- **AL369.03 Pin explanation claims:** consume exact atomic claim IDs, text, modality, scope, epistemic status and segment bindings; do not extract replacement claims.
- **AL369.04 Pin explained output:** bind exact output/decision/response version and identify all material claims that the explanation purports to explain.
- **AL369.05 Pin trace boundary:** consume AL-130 CognitiveTrace, TraceCompleteness, ExecutionManifest and owner-declared observability boundary.
- **AL369.06 Pin source/evidence boundary:** consume exact AL-050/074 and evidence-owner source, validation, provenance and access refs.
- **AL369.07 Pin claim lineage:** consume AL-340 handoff/identity/status/qualifier continuity report for the exact path.
- **AL369.08 Pin execution conformance:** consume AL-356 lifecycle and observed-trace findings; distinguish completed, partial, failed, cancelled and proposed operations.
- **AL369.09 Reconcile trace and explanation versions:** verify the explanation references the exact trace, output, context, model, rule and source versions.
- **AL369.10 Build transient path coverage view:** assemble a request-scoped read-only view of already-declared nodes/edges and required path segments; do not create a graph store.
- **AL369.11 Classify path edge evidence:** label every relation RECORDED_DIRECTLY, OWNER_DERIVED, LOGICALLY_ENTAILED_WITHIN_RULESET, RECONSTRUCTED_WITH_LIMITS, ASSERTED_UNWARRANTED, MISSING_OR_UNOBSERVABLE, CONFLICTING_RECEIPTS or NOT_APPLICABLE.
- **AL369.12 Verify source-to-premise binding:** ensure each material premise maps to exact source fragment/observation and preserve source validation status.
- **AL369.13 Verify observation semantics:** distinguish direct measurement, sensor report, human report, source assertion, retrieved text, tool output and derived representation.
- **AL369.14 Verify transformation completeness:** inspect input/output refs, activity version, parameters, units, filters, normalization and exclusions for every declared transformation.
- **AL369.15 Verify operation reality status:** distinguish executed, proposed, simulated, replayed, reconstructed and described operations.
- **AL369.16 Verify inference warrant binding:** consume exact owner-issued rules, model, proof, statistical, causal or heuristic warrant and verify explanation wording does not exceed it.
- **AL369.17 Verify premise and assumption closure:** check every inference step's premises, assumptions, preconditions, domain restrictions and context.
- **AL369.18 Verify defeater and counterevidence visibility:** ensure material counterexamples, exceptions, rebuttals and unresolved conflicts are not omitted.
- **AL369.19 Verify alternative and branch attribution:** consume exact branch/selection receipts; prevent cross-branch or post-hoc alternative attribution.
- **AL369.20 Verify causal language boundary:** distinguish provenance, temporal order, influence, causal mechanism and identified causal effect; defer causal verdicts to canonical owners.
- **AL369.21 Verify statistical and inductive language:** ensure association, prediction, confidence interval, sample evidence and generalization scope are not narrated as deductive certainty.
- **AL369.22 Verify abstraction and analogy boundary:** consume AL-098/transfer-owner applicability and negative-transfer receipts; preserve source and target domain limits.
- **AL369.23 Verify memory lineage:** trace a memory-derived premise to its consolidation/source lineage and exact version; do not create memory provenance.
- **AL369.24 Verify tool/agent attribution:** bind tool invocation, exact input/output, responsible agent identity and completion/failure status.
- **AL369.25 Verify branch and parallel merge coverage:** consume AL-129 branch and merge receipts; retain rejected, unresolved and partially merged contributions.
- **AL369.26 Verify intermediate artifact lineage:** recursively inspect declared upstream provenance closure to the requested boundary; stop and report at unavailable owner boundaries.
- **AL369.27 Verify output-to-explanation coverage:** ensure every material explanation claim maps to the exact output segment or decision field it explains.
- **AL369.28 Verify explanation omission risk:** compare required material path elements with explanation claims and flag omitted limitations, qualifiers or decisive transformations.
- **AL369.29 Verify uncertainty and observability limits:** consume trace gaps, opaque steps, unknown influences, resource cutoffs and privacy restrictions.
- **AL369.30 Verify reviewer verifiability:** check that a reviewer with the declared permissions can open exact artifacts and perform the stated verification operation.
- **AL369.31 Verify audience sufficiency:** evaluate whether methods, units, assumptions, definitions and evidence detail are sufficient for the declared audience/purpose without changing semantics.
- **AL369.32 Verify post-hoc reconstruction labeling:** distinguish contemporaneous trace, later reconstruction, later interpretation and newly generated explanation.
- **AL369.33 Verify explanation change history:** bind revisions to prior explanation versions and identify changed claims, path edges, qualifiers and source refs.
- **AL369.34 Reconcile cross-owner findings:** preserve conflicting, missing, stale and incomplete owner receipts without selecting a winner.
- **AL369.35 Produce claim-level coverage matrix:** issue dimension-specific coverage and verifiability findings with exact source refs and bounded limitations.
- **AL369.36 Produce deterministic read-only assurance receipt:** emit pinned inputs, claim/path findings, owner routes, completeness boundary and before/after non-mutation evidence.

## 9. Invariants INV369-01–INV369-44

1. **INV369-01:** Every audit pins exact explanation artifact/version and exact explained output/version.
2. **INV369-02:** Every material explanation claim has an exact claim identity and output binding.
3. **INV369-03:** AL-369 creates no canonical trace, provenance, claim, evidence, decision or explanation artifact.
4. **INV369-04:** AL-130 remains the canonical owner of CognitiveTrace, forensic reconstruction, replay and trace-based explanation.
5. **INV369-05:** AL-336 remains the owner of retrospective decision-explanation historical fidelity.
6. **INV369-06:** AL-340 remains the owner of cross-owner claim identity and epistemic/semantic continuity.
7. **INV369-07:** AL-274 remains the owner of live response construction, SupportGraph, ResponseTrace and claim-to-text binding.
8. **INV369-08:** AL-356 remains the owner of execution lifecycle and cross-owner execution conformance.
9. **INV369-09:** Trace existence is not equivalent to trace completeness.
10. **INV369-10:** Trace completeness is not equivalent to explanation path coverage.
11. **INV369-11:** Explanation path coverage is not equivalent to truth or correctness of the conclusion.
12. **INV369-12:** Provenance relations are not silently interpreted as causal relations.
13. **INV369-13:** Temporal ordering is not silently interpreted as influence or causation.
14. **INV369-14:** Availability, retrieval, observation, consideration, influence and decisive role remain distinct.
15. **INV369-15:** A recorded operation is not conflated with a proposed, simulated, replayed or reconstructed operation.
16. **INV369-16:** A reconstructed event is never presented as an original trace event.
17. **INV369-17:** Missing trace data yields UNKNOWN/PARTIAL, not proof that an event did or did not occur.
18. **INV369-18:** Every path edge has an explicit evidence classification and exact owner refs.
19. **INV369-19:** Owner-derived relations retain method/version and are not represented as directly recorded facts.
20. **INV369-20:** Logical entailment is asserted only under exact pinned premises, assumptions and rule version.
21. **INV369-21:** Logical derivability does not establish truth of premises.
22. **INV369-22:** Empirical, statistical, causal, heuristic and analogy warrants retain distinct semantics.
23. **INV369-23:** Explanation wording cannot exceed the strength of the supplied warrant.
24. **INV369-24:** Every transformation preserves exact input/output artifact identity and algorithm/version refs.
25. **INV369-25:** Units, measurement basis, coordinate frame, temporal scope and normalization are retained.
26. **INV369-26:** Material defeaters, counterexamples, dissent and unresolved conflict remain visible.
27. **INV369-27:** Alternative candidates retain exact branch identity and recorded-vs-later status.
28. **INV369-28:** A selection claim requires a canonical selection/decision receipt.
29. **INV369-29:** A causal claim requires a causal-owner warrant; provenance alone is insufficient.
30. **INV369-30:** Model prediction is not represented as direct observation.
31. **INV369-31:** Hypothesis, candidate, accepted model and verified fact are not conflated.
32. **INV369-32:** Memory-derived claims retain source/consolidation lineage and version.
33. **INV369-33:** Tool outputs retain exact tool identity, call/input/output and completion state.
34. **INV369-34:** Parallel branch and merge contributions retain branch membership and unresolved state.
35. **INV369-35:** Every material output claim is covered or explicitly marked unexplained/unassessed.
36. **INV369-36:** Explanation omissions of material assumptions, scope limits or uncertainty are reported.
37. **INV369-37:** Reviewer verifiability is evaluated against exact access rights and artifact availability.
38. **INV369-38:** Audience adaptation cannot alter claim meaning, scope, modality, uncertainty or warrant.
39. **INV369-39:** Privacy restrictions are reported as verification limits, not hidden as complete evidence.
40. **INV369-40:** Retrospective reconstruction and post-hoc interpretation remain explicitly labelled.
41. **INV369-41:** Conflicting owner receipts are preserved; AL-369 does not arbitrate them.
42. **INV369-42:** A single global explanation score cannot replace the dimension-specific coverage vector.
43. **INV369-43:** Same pinned inputs and audit rules produce deterministic classifications.
44. **INV369-44:** Before/after integrity checks demonstrate read-only behavior; uninspected boundaries remain explicit.

## 10. Ten transient read-only projections

1. **ExplanationRequestProjection** — exact explanation/output refs, task, audience, purpose and requested fidelity.
2. **ExplanationClaimBindingProjection** — atomic claims, output segment bindings, modality, scope and epistemic status.
3. **SourceObservationProjection** — source/observation identity, exact fragment, validation status and temporal scope.
4. **TransformationPathProjection** — input/output artifacts, activity versions, parameters, units and operation reality status.
5. **InferenceWarrantProjection** — premises, rules/models, assumptions, warrant type, defeaters and inference-owner receipts.
6. **ExecutionAndBranchProjection** — actual execution events, branch membership, tool/agent identity, selection and merge receipts.
7. **ProvenanceAndLineageProjection** — owner-declared provenance closure, claim identity continuity and exact version links.
8. **UncertaintyAndObservabilityProjection** — missing/opaque steps, reconstructed elements, counterevidence, privacy and resource boundaries.
9. **ReviewerVerificationProjection** — source accessibility, permissions, verification operations, audience and task sufficiency.
10. **ExplanationPathCoverageProjection** — claim-level coverage vector, edge classifications, failures, unknowns, owner routes and non-mutation proof; emits the transient ExplanationPathCoverageReport.

All projections are request-scoped, transient and read-only. They do not form a new graph, registry, cache or canonical ledger.

## 11. Verdict vocabulary

### Path-edge classifications

- **RECORDED_DIRECTLY**
- **OWNER_DERIVED**
- **LOGICALLY_ENTAILED_WITHIN_RULESET**
- **RECONSTRUCTED_WITH_LIMITS**
- **ASSERTED_UNWARRANTED**
- **MISSING_OR_UNOBSERVABLE**
- **CONFLICTING_RECEIPTS**
- **NOT_APPLICABLE**

### Claim-level coverage verdicts

- **VERIFIABLE_WITHIN_PINNED_BOUNDARY** — material path segments and warrant are inspectable and adequately bound for the declared purpose.
- **VERIFIABLE_WITH_LIMITATIONS** — core path is inspectable but explicit gaps/uncertainties constrain interpretation.
- **PARTIAL_PATH_COVERAGE** — one or more required segments are missing or opaque.
- **UNSUPPORTED_EXPLANATORY_LINK** — explanation asserts a material relation without adequate owner evidence.
- **WARRANT_LANGUAGE_MISMATCH** — explanation language is stronger or different from the supplied warrant.
- **PROVENANCE_CAUSALITY_CONFUSION** — provenance or temporal edge is narrated as causal influence.
- **RECONSTRUCTION_MISREPRESENTED** — reconstructed or post-hoc material is presented as original event/record.
- **OUTPUT_BINDING_MISSING** — explanation claim cannot be bound to exact output segment.
- **OWNER_RECEIPT_CONFLICT** — authoritative owner records disagree.
- **REVIEWER_CANNOT_VERIFY** — required artifact or operation is inaccessible to the declared reviewer.
- **AUDIENCE_DETAIL_INSUFFICIENT** — required technical detail is missing for the declared purpose.
- **UNKNOWN_OR_UNASSESSABLE** — critical source/trace/context is missing or unresolved.
- **NOT_ASSESSED / NOT_APPLICABLE** — explicitly recorded where appropriate.

No global score is permitted. The overall status is a summary over claim-level findings and may not hide a failed or unknown material claim.

## 12. Cross-owner handoff protocol

- AL-130 provides exact trace, event, completeness, replay and forensic reconstruction refs.
- AL-336 provides historical decision explanation fidelity and post-hoc rationalization findings.
- AL-340 provides claim identity, semantic qualifier, epistemic status and provenance continuity findings.
- AL-274 provides response claim, support graph, claim verification and output segment binding refs.
- AL-356 provides observed execution lifecycle and cross-owner conformance.
- AL-368 provides query/context/logic boundary and non-explosion findings.
- AL-050/074 provide evidence lifecycle, canonical persistence, snapshots and provenance refs.
- AL-043/044/053/054 provide retrieval, reasoning, evidence validation and synthesis receipts.
- AL-098/339 provide abstraction/transfer applicability and retrieval context.
- AL-129 provides branch and merge receipts.
- AL-131/330 provide hypothesis/belief revision and governed revision history.
- AL-238/327/causal owners provide reconstruction, causal model and counterfactual findings.
- AL-012/073/028 provide result synthesis, task and plan context.

Each receipt must include owner identity, object identity/version, method/contract version, temporal context, completeness status and exact reference. If an owner cannot expose the necessary field, AL-369 records an interface gap and requests owner review. It does not create an adapter that fabricates semantics.

## 13. Resource, privacy and reviewer constraints

- Path inspection is bounded by maximum nodes, edges, source fragments, recursion depth, branch count, trace span and wall-clock/CPU/memory budget.
- Budget exhaustion is reported with exact inspected/uninspected ranges; it cannot yield COMPLETE.
- The audit does not fetch restricted sources on its own. It consumes authorized owner access receipts and checks reviewer permissions.
- Redaction may hide sensitive source content, but must preserve a verifiable redaction marker, source identity, policy basis and exact limitation.
- A reviewer without permission to inspect a critical source cannot receive VERIFIABLE_WITHIN_PINNED_BOUNDARY.
- A hash or signature proves integrity under its cryptographic assumptions, not truth or relevance.
- A source excerpt can be sufficient for one claim and insufficient for another; exact granularity is claim-specific.
- Explanation detail should be purpose-driven, not maximized indiscriminately. More detail does not automatically improve verification.
- No external action, replay, simulation, source modification or decision is authorized by this audit.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 68: WRITTEN.
- EXP-282: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; actual owner receipts and access-control contracts require confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-369 finding means only that the inspected explanation claims have adequate, accessible, version-pinned paths within the declared trace and reviewer boundary. It does not prove the truth of source premises, complete observability of all internal computation, causal correctness, soundness of every algorithm or universal transparency of IThink.
