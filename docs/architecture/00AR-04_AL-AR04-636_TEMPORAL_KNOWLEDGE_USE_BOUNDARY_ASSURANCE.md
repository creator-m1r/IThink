# AL-636-TUB-001 — Temporal knowledge-use boundary and historical input-consumption assurance

**Parent:** AL-AR04-636 — Temporal Semantics, Historical Truth and Point-in-Time Reconstruction Assurance  
**Related owners:** AL-443, AL-435, AL-097, AL-600, AL-613, AL-614, AL-615, AL-130, AL-144, AL-607, AL-538, AL-568, AL-072, AL-071, AL-624  
**Maturity:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Implementation:** NOT_IMPLEMENTED_BY_THIS_PROFILE  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.

## 1. Exact gap and purpose

AL-636 already assures temporal-role fidelity, interval and clock semantics, bitemporal reconstruction, historical revision, forecasts and cross-owner temporal handoffs. AL-600 owns historical reconstruction; AL-614 owns task-scoped context consistency; AL-615 owns exact operation input binding and distinguishes availability from consumption; AL-130 owns cognitive trace; AL-613 owns claim-centric trajectory projection.

This addendum does **not** create another temporal model or historical reconstruction engine. It closes one narrow composition gap: a reviewer must be able to establish, for one exact reasoning operation and conclusion, the relation among:

1. what was valid in the represented world at the requested world-time interval;
2. what the single IThink Cognitive Identity had recorded, acquired or epistemically accepted by the system-known cutoff;
3. what the task-scoped context was permitted to expose;
4. what exact items were actually available to the operation;
5. what the operation inspected, selected, admitted, used as premises or constraints, transformed, rejected or excluded;
6. which exact time-bounded premises support each material output clause;
7. which of those premises informed a subsequent decision and under what authority.

These are separate questions. A fact can be valid in the world but unknown to IThink; known to IThink but absent from the task context; present in a context but not inspected; inspected but rejected; used as a premise but outside its valid interval; cited in an answer without having been used; or used by an earlier operation but not by the later decision. A single generic field named `timestamp`, `available`, `used` or `current` cannot represent these distinctions.

**Accepted scope:** read-only cross-owner assurance over exact AL-600, AL-614, AL-615, AL-130, AL-144, AL-607, AL-613 and canonical owner receipts. AL-636 remains the temporal assurance owner. This addendum is a temporal-use boundary profile, not a new AL owner, temporal ontology, history database, provenance graph, claim registry, evidence repository, input-binding system, memory, World Model, belief-revision operator, scheduler or decision authority.

## 2. Canonical ownership and non-duplication

| Concern | Canonical owner | This addendum |
|---|---|---|
| Temporal semantics, valid/event/record/epistemic time, interval and clock interpretation | AL-595 / AL-636 | Assesses preservation and correspondence; creates no time model. |
| Belief revision and historical belief states | AL-443; AL-015 | Reads exact prior/successor revisions and owner receipts; does not revise beliefs. |
| Epistemic self-state, claim identity and assessment | AL-435 | Pins canonical claim/revision and epistemic status. |
| Evidence integration and belief revision governance | AL-097 | Consumes owner assessments; does not rescore evidence. |
| Historical knowledge reconstruction and revision coordination | AL-600 | Checks exact cutoff and owner snapshot references; does not reconstruct a replacement history. |
| Claim-centric longitudinal trajectory | AL-613 | References projection manifests; does not generate another trajectory. |
| Task-scoped context snapshot consistency | AL-614 | Consumes CCE/CCA/CAS and owner snapshot receipts. |
| Exact reasoning-operation input binding and use states | AL-615 | Consumes RIB/RIM, COR, IUR and continuity receipts; creates no second input manifest. |
| Cognitive trace, provenance bundle and replay | AL-130 | Consumes exact operation/event and trace receipts. |
| Computation/value dependency and causal execution analysis | AL-144 | Consumes event/value/dependency references; no causal claim inferred locally. |
| Span attribution and derivation integrity | AL-607 | Consumes exact clause/span/source mappings. |
| Memory lifecycle and access/retention | AL-538 | Consumes canonical availability and lifecycle events. |
| Retrieval and answer grounding | AL-568 | Consumes retrieval/index/source restoration receipts. |
| Decision accountability and action boundary | AL-072; AL-071; AL-624; AL-575/586 | Consumes exact decision, applicability, safety and authorization receipts. |

No canonical owner is transferred. If an owner does not provide an exact artifact, status or receipt, the corresponding claim remains UNKNOWN, PARTIAL, UNVERIFIABLE or BLOCKED. Similar labels, timestamps or values do not authorize semantic joins.

## 3. Five temporal boundaries and three usage axes

### 3.1 Five temporal boundaries

For each reconstruction, retain independently:

- **World-valid boundary:** interval in which the proposition or state is asserted to apply in the represented world.
- **System-known boundary:** latest evidenced time by which the information was acquired, recorded or accepted under the specific query semantics. These sub-times remain separate; the query must name which one it asks.
- **Context boundary:** exact owner snapshot vector, watermarks, index state and cutoff admitted into the task context.
- **Operation boundary:** exact reasoning invocation, branch and input revisions actually made available or consumed.
- **Decision boundary:** knowledge snapshot used by proposal/selection/authorization/execution stages, each separately pinned when they differ.

### 3.2 Three usage axes

AL-615 native input-use states must remain distinct and be preserved without translation loss:

1. **Availability:** discovered, returned, present, accessible, unavailable, excluded by policy.
2. **Cognitive processing:** inspected, selected, admitted, used as premise, used as constraint, transformed, rejected.
3. **Output/decision relation:** cited, summarized, supporting a clause, qualifying a clause, contradicting a clause, used in a decision, not used.

No state on one axis implies a state on another. An item can be cited but not used; inspected but rejected; used as a constraint but not cited; available to one operation and unavailable to another.

## 4. Reconstruction query contract

Every assurance request declares:
- exact AL-435 claim and revision identity, or explicitly a non-claim output subject;
- task, cycle, operation, trace, branch and decision IDs as applicable;
- world-valid time/interval and interval semantics;
- system-known cutoff, explicitly specifying acquisition, record/transaction or epistemic acceptance time;
- AL-614 context envelope and consistency class;
- AL-615 RIB/RIM and input-use records for the exact operation;
- output artifact, version and clause/span boundaries;
- requested question: available, inspected, used, supported, cited or decision-consumed;
- required owner set, optional owners, access purpose and retention constraints;
- permitted replay class, completeness criteria and output disclosure policy.

An omitted cutoff or ambiguous purpose makes the request unresolved. A present-day query cannot be silently treated as a historical query. A current AL-613 trajectory does not replace operation-time AL-615 input-use evidence.

## 5. Output status vocabulary

Use exact owner-native statuses where present. The assessment may add only bounded integration statuses:
- `WORLD_VALIDITY_CONFIRMED`, `WORLD_VALIDITY_UNKNOWN`, `WORLD_VALIDITY_OUTSIDE_INTERVAL`;
- `KNOWN_BY_CUTOFF`, `ACQUIRED_AFTER_CUTOFF`, `RECORDED_AFTER_CUTOFF`, `ACCEPTED_AFTER_CUTOFF`, `KNOWLEDGE_TIME_UNKNOWN`;
- `AVAILABLE_TO_OPERATION`, `NOT_AVAILABLE_TO_OPERATION`, `AVAILABILITY_UNKNOWN`;
- `INSPECTED`, `SELECTED`, `ADMITTED`, `USED_AS_PREMISE`, `USED_AS_CONSTRAINT`, `TRANSFORMED`, `REJECTED`, `EXCLUDED`, `USE_UNKNOWN`;
- `OUTPUT_CITED`, `OUTPUT_SUPPORTED`, `OUTPUT_QUALIFIED`, `OUTPUT_CONTRADICTED`, `OUTPUT_UNCOVERED`;
- `DECISION_CONSUMED`, `DECISION_NOT_CONSUMED`, `DECISION_USE_UNKNOWN`;
- `PARTIAL`, `INCOMPARABLE`, `UNVERIFIABLE`, `BLOCKED`, `CONFLICTED`.

These labels are not a replacement for AL-615's IUR states or any owner's native epistemic/lifecycle vocabulary. Mapping must be directional, versioned and non-strengthening.

## 6. Twelve detailed procedures

### AL636.TUB.01 — Declare the temporal-use reconstruction question

**Purpose:** Declare the temporal-use reconstruction question.

**Inputs:** AL-600 historical reconstruction dossier; AL-636 temporal assessment scope; AL-614 Context Consistency Envelope; AL-615 Reasoning Input Binding; AL-130 CognitiveTrace; target AL-435 claim/revision; AL-072 decision when applicable.

**Operations:** Declare separately the modeled-world valid-time question, system-known cutoff, reasoning-operation cutoff, and requested consumer output. Pin the target claim/revision, task/cycle, operation, trace, branch, decision, population, context and purpose. State whether the question concerns availability, inspection, selection, premise use, constraint use, transformation, rejection, or citation in output.

**Output:** Immutable query-scope manifest referencing canonical owner records.

**Failure and recovery:** Missing or ambiguous cutoff, target identity, branch or purpose yields SCOPE_UNRESOLVED; do not infer a default from current time.

**Verification obligation:** Every reconstruction result is bound to an explicit multi-axis question and exact subject.

### AL636.TUB.02 — Pin the historical world and system-knowledge boundaries

**Purpose:** Pin the historical world and system-knowledge boundaries.

**Inputs:** AL-636 temporal-role map; AL-600 point-in-time owner snapshots; AL-113 World Model; AL-435/443 epistemic revisions; AL-050/182/183 source history; AL-538 lifecycle records.

**Operations:** Pin valid-time interval and system transaction/record/epistemic cutoff separately. Record event, observation, publication, receipt, ingestion, acceptance, assessment and decision times where present. Retain timezone, clock, calendar, precision, interval boundary and uncertainty witnesses.

**Output:** Dual-cutoff boundary manifest and temporal role map.

**Failure and recovery:** If owner snapshots are non-atomic or clocks incomparable, preserve bounded/partial status and route to AL-614/636; do not fabricate one global instant.

**Verification obligation:** No later-arriving knowledge is included in a prior system-known view without evidence of earlier availability.

### AL636.TUB.03 — Resolve the task-scoped context envelope

**Purpose:** Resolve the task-scoped context envelope.

**Inputs:** AL-614 CCE/CCA/CAS, owner snapshot receipts, watermarks, consistency guarantees, dependency receipts, retrieval-index manifests and access decisions.

**Operations:** Verify the envelope's exact revisions, cutoff, consistency class, required/optional owners, bounded staleness and gaps. Distinguish owner-local stable from cross-owner coherent; check whether its declared time axes match the reconstruction request.

**Output:** Pinned context-consistency receipt reference and scope delta.

**Failure and recovery:** Incoherent, blocked, unverifiable or incompatible envelope cannot support a complete reconstruction; optional omissions remain explicit.

**Verification obligation:** A locally valid snapshot is never treated as proof of a coherent multi-owner historical context.

### AL636.TUB.04 — Bind the actual reasoning operation and its input revisions

**Purpose:** Bind the actual reasoning operation and its input revisions.

**Inputs:** AL-615 RIB/RIM, Consumer Operation Receipt, Input Use Records, AL-130 trace, AL-144 execution episode/value versions.

**Operations:** Bind one operation invocation to one exact context envelope and exact owner artifact revisions. Preserve whether each item was discovered, returned, present, accessible, inspected, selected, admitted, used as premise, used as constraint, transformed, rejected or excluded. Record actual read/use events when available, not only declared availability.

**Output:** Operation-scoped temporal input binding crosswalk.

**Failure and recovery:** A missing input-use receipt remains AVAILABLE_NOT_PROVEN_USED or USE_UNKNOWN; never upgrade from citation or envelope membership.

**Verification obligation:** Every claimed premise/use is linked to the exact input revision and operation.

### AL636.TUB.05 — Reconstruct temporal applicability of each consumed item

**Purpose:** Reconstruct temporal applicability of each consumed item.

**Inputs:** AL-636 interval and clock findings; AL-595 temporal contracts; AL-071 applicability/guardrails; AL-435/443 claim scopes; AL-113 state intervals; owner-native validity/expiry.

**Operations:** For every consumed item, evaluate its valid interval against the modeled-world question and its availability against the system-known and operation cutoffs. Preserve future-effective, expired, stale, retroactive, estimated and hypothetical states. Apply domain-specific applicability only from canonical owner decisions.

**Output:** Per-input temporal applicability matrix.

**Failure and recovery:** Missing validity or expiry evidence yields applicability UNKNOWN; no retrieval-time freshness shortcut.

**Verification obligation:** Use of an item is not represented as valid or applicable unless both conditions are independently established.

### AL636.TUB.06 — Trace transformations without shifting temporal meaning

**Purpose:** Trace transformations without shifting temporal meaning.

**Inputs:** AL-130 ProvenanceBundle/TraceEvent; AL-144 ValueVersion and DependencyEdge; AL-607 span attribution; AL-050/182/183 source lineage; AL-615 transformation/use records.

**Operations:** Follow exact source-to-derived artifact transformations. Preserve each input's temporal role, valid interval, acquisition cutoff, transformation time, rule version, output span/value and semantic loss. Distinguish source fact time from transformation execution time.

**Output:** Temporal transformation lineage with loss/uncertainty witnesses.

**Failure and recovery:** A transformation that drops or broadens temporal scope produces a downgraded result and owner-directed gap.

**Verification obligation:** Derived content never inherits a broader temporal scope than its supported inputs.

### AL636.TUB.07 — Reconstruct the epistemic state at the operation boundary

**Purpose:** Reconstruct the epistemic state at the operation boundary.

**Inputs:** AL-435 canonical claim/revision and assessment; AL-443 revision event and prior/successor state; AL-097 evidence integration; AL-521 contradiction status; AL-600 revision receipts.

**Operations:** Determine which claim revision/status was published and available to the operation, which alternatives/conflicts were visible, and whether later revisions existed only after the operation cutoff. Preserve accepted/provisional/disputed/rejected/suspended/unknown distinctions exactly as owner-native.

**Output:** Operation-time epistemic state manifest with revision ancestry.

**Failure and recovery:** If owner state and operation trace disagree, preserve conflict and request canonical owner adjudication; no local belief revision.

**Verification obligation:** The system's later current belief is never backdated into the operation's historical epistemic state.

### AL636.TUB.08 — Verify memory and retrieval visibility boundaries

**Purpose:** Verify memory and retrieval visibility boundaries.

**Inputs:** AL-538 memory lifecycle/access/retention; AL-568 retrieval and answer grounding; AL-559 Working State; AL-560 cognitive cycle; AL-614 index/canonical snapshot alignment.

**Operations:** Separate stored, retained, archived, indexed, retrieved, returned, accessible, inspected and consumed states. Pin index version, cache freshness, memory access policy and source restoration receipts. Verify that a memory entry's temporal scope and lifecycle status survive retrieval.

**Output:** Memory/retrieval visibility and use map.

**Failure and recovery:** An item present in storage but not retrievable/accessible is not claimed to have been available to the operation; deletion/access restrictions remain authoritative.

**Verification obligation:** Availability is defined at the relevant operation boundary, not by present-day database presence.

### AL636.TUB.09 — Bind conclusion clauses to actual temporal premises

**Purpose:** Bind conclusion clauses to actual temporal premises.

**Inputs:** AL-130 trace explanation; AL-607 span/derivation attribution; AL-613 trajectory projection; AL-615 output support coverage; AL-144 explanation claims.

**Operations:** For each material output clause, map the exact premise revisions and source spans actually consumed, the applicable time interval, inference/transformation step and operation. Distinguish citation, contextual mention, inspected evidence and causal contribution. Mark generated connective or unsupported temporal language.

**Output:** Clause-to-premise temporal support matrix.

**Failure and recovery:** A citation without a consumption record does not prove use; unsupported temporal generalization remains uncovered.

**Verification obligation:** Every material temporal assertion in the output is bounded by the temporal scope of its actual premises.

### AL636.TUB.10 — Verify decision and action time boundaries

**Purpose:** Verify decision and action time boundaries.

**Inputs:** AL-072 decision/accountability trace; AL-071 applicability; AL-624 safety closure; AL-575/586 action governance; AL-130 trace and operation binding.

**Operations:** Separate decision proposal time, information cutoff, selection time, authorization time, execution time, observation time and outcome verification time. Check which knowledge snapshot the decision actually consumed and whether a late revision arrived before authorization or execution.

**Output:** Decision-time knowledge binding and authorization boundary report.

**Failure and recovery:** A later rationale cannot be used as evidence for an earlier decision unless the operation trace proves it was available then; no action permission inferred.

**Verification obligation:** Decision explanations state the knowledge and authority actually available at each lifecycle stage.

### AL636.TUB.11 — Compare historical reconstructions across cutoffs

**Purpose:** Compare historical reconstructions across cutoffs.

**Inputs:** AL-600 point-in-time reconstruction outputs; AL-613 trajectory projections; AL-130 trace; AL-615 RIB/RIM; AL-636 temporal assessment; exact owner watermarks.

**Operations:** Compare two declared cutoff sets and classify each delta as world-state change, late acquisition, new assessment, belief revision, memory lifecycle event, index lag, changed input use, interpretation change or decision event. Identify first divergence and downstream affected clauses without merging distinct timelines.

**Output:** Cutoff-delta and first-divergence report.

**Failure and recovery:** If cutoffs or snapshots are incomparable, return INCOMPARABLE/PARTIAL; no synthetic total order or merged timeline.

**Verification obligation:** Every observed delta is assigned to an evidence-supported temporal dimension or remains unresolved.

### AL636.TUB.12 — Issue bounded reconstruction and closure evidence

**Purpose:** Issue bounded reconstruction and closure evidence.

**Inputs:** All prior procedure outputs; owner receipts; AL-636 temporal assurance; AL-130 trace completeness; AL-614 consistency class; AL-615 continuity receipt.

**Operations:** Produce a read-only result that separately states world-as-of, system-known-as-of, operation-available, operation-consumed, conclusion-supported and decision-used boundaries. Report owner coverage, gaps, non-atomicity, temporal uncertainty, replay class, semantic loss and prohibited inferences. Retain exact mapping/contract versions.

**Output:** Temporal Knowledge Use Boundary Assessment (TKUBA) as a read-only assessment referencing canonical records.

**Failure and recovery:** Mandatory missing owner, stale input, unresolved identity, temporal ambiguity or unsupported use claim prevents COMPLETE; partial results retain known facts and gaps.

**Verification obligation:** A reviewer can distinguish what existed, what was known, what was available, what was used, what supported the answer and what informed the decision.

## 7. Normative invariants

- **TUB-INV-001 (scope-and-identity):** Every reconstruction declares world-time, system-known, operation and output cutoffs separately where relevant.
- **TUB-INV-002 (scope-and-identity):** The target claim and revision family resolve through canonical AL-435 identity.
- **TUB-INV-003 (scope-and-identity):** A task, cycle, operation, trace, branch and decision are distinct identities.
- **TUB-INV-004 (scope-and-identity):** A task-level context does not substitute for operation-level input binding.
- **TUB-INV-005 (scope-and-identity):** Cutoff semantics and purpose are immutable within one assessment.
- **TUB-INV-006 (scope-and-identity):** A missing cutoff is unresolved, never silently defaulted to now.
- **TUB-INV-007 (scope-and-identity):** Historical scope includes population, context, units and modality where material.
- **TUB-INV-008 (scope-and-identity):** Sibling branch inputs never merge without explicit owner-governed branch correspondence.
- **TUB-INV-009 (scope-and-identity):** Every identifier is pinned to owner, revision and schema.
- **TUB-INV-010 (snapshot-and-availability):** AL-614 remains owner of task-scoped cross-owner context consistency.
- **TUB-INV-011 (snapshot-and-availability):** AL-615 remains owner of operation-scoped input binding and use states.
- **TUB-INV-012 (snapshot-and-availability):** Owner-local consistency is not cross-owner coherence.
- **TUB-INV-013 (snapshot-and-availability):** An owner watermark does not imply all other owners reached the same logical cut.
- **TUB-INV-014 (snapshot-and-availability):** Canonical owner state and retrieval-index state are separately versioned.
- **TUB-INV-015 (snapshot-and-availability):** Storage presence is not retrieval availability.
- **TUB-INV-016 (snapshot-and-availability):** Retrieval return is not accessibility or inspection.
- **TUB-INV-017 (snapshot-and-availability):** Inspection is not selection, admission or premise use.
- **TUB-INV-018 (snapshot-and-availability):** Access-denied, deleted, archived, stale, not-indexed and unavailable remain distinct.
- **TUB-INV-019 (actual-input-use):** Every claimed consumed premise binds to one exact operation and artifact revision.
- **TUB-INV-020 (actual-input-use):** Input presence in a context envelope does not prove use.
- **TUB-INV-021 (actual-input-use):** A source citation does not prove that the source was read or used.
- **TUB-INV-022 (actual-input-use):** Discovered, returned, present, accessible, inspected, selected, admitted, used, transformed, rejected and excluded remain distinct states.
- **TUB-INV-023 (actual-input-use):** A rejected item cannot be represented as a supporting premise.
- **TUB-INV-024 (actual-input-use):** A constraint is distinct from a supporting premise.
- **TUB-INV-025 (actual-input-use):** A control predicate and branch outcome are preserved when material.
- **TUB-INV-026 (actual-input-use):** A trace read event is not automatically causal influence.
- **TUB-INV-027 (actual-input-use):** Unknown use remains unknown; no inference from output similarity.
- **TUB-INV-028 (temporal-applicability):** Valid time and system transaction/record time remain distinct.
- **TUB-INV-029 (temporal-applicability):** Publication, receipt, ingestion, observation, event and epistemic times remain distinct.
- **TUB-INV-030 (temporal-applicability):** A source's availability is evaluated at the exact operation cutoff.
- **TUB-INV-031 (temporal-applicability):** A source may describe an earlier event while being acquired later.
- **TUB-INV-032 (temporal-applicability):** Retrieval time does not establish evidence freshness.
- **TUB-INV-033 (temporal-applicability):** Future-effective knowledge cannot be applied before its valid interval.
- **TUB-INV-034 (temporal-applicability):** Expired knowledge cannot be upgraded by recent retrieval.
- **TUB-INV-035 (temporal-applicability):** Retroactive correction preserves both corrected valid time and later knowledge time.
- **TUB-INV-036 (temporal-applicability):** Uncertain clocks and partial intervals prevent unjustified strict ordering.
- **TUB-INV-037 (epistemic-state):** AL-435 remains canonical owner of claim identity and epistemic assessment.
- **TUB-INV-038 (epistemic-state):** AL-443 remains canonical owner of belief revision semantics and historical state transitions.
- **TUB-INV-039 (epistemic-state):** AL-097 retains evidence integration and belief revision governance.
- **TUB-INV-040 (epistemic-state):** AL-521 retains contradiction diagnosis and resolution authority.
- **TUB-INV-041 (epistemic-state):** AL-600 retains cross-owner revision coordination and historical case reconstruction.
- **TUB-INV-042 (epistemic-state):** Current epistemic status is never backdated into an earlier operation.
- **TUB-INV-043 (epistemic-state):** Prior accepted, provisional, disputed, rejected, suspended and unknown statuses retain native meanings.
- **TUB-INV-044 (epistemic-state):** A revision event is not itself proof of a world-state change.
- **TUB-INV-045 (epistemic-state):** Owner disagreements remain conflicted until canonical adjudication.
- **TUB-INV-046 (transformation-and-attribution):** Every temporal transformation pins exact inputs, algorithm/rule revision and execution time.
- **TUB-INV-047 (transformation-and-attribution):** Derived content cannot broaden the valid interval of its supporting inputs without separate evidence.
- **TUB-INV-048 (transformation-and-attribution):** AL-607 owns exact source/output span attribution and semantic scope changes.
- **TUB-INV-049 (transformation-and-attribution):** AL-144 owns computation event/value/dependency and causal analysis.
- **TUB-INV-050 (transformation-and-attribution):** Source event time is not transformation execution time.
- **TUB-INV-051 (transformation-and-attribution):** Translation/OCR/transcription uncertainty remains attached to derived content.
- **TUB-INV-052 (transformation-and-attribution):** Generated connective language is not misattributed to a source.
- **TUB-INV-053 (transformation-and-attribution):** Temporal scope loss is explicit and cannot be repaired by guesswork.
- **TUB-INV-054 (transformation-and-attribution):** Every material output clause maps to actual premises or remains uncovered.
- **TUB-INV-055 (decision-and-governance):** AL-072 owns decision trace and accountability.
- **TUB-INV-056 (decision-and-governance):** Proposal, selection, authorization, execution, observation and outcome verification are separate lifecycle events.
- **TUB-INV-057 (decision-and-governance):** The decision's consumed knowledge snapshot is pinned independently from later explanation data.
- **TUB-INV-058 (decision-and-governance):** A later rationale cannot be represented as an earlier premise.
- **TUB-INV-059 (decision-and-governance):** AL-071 applicability and AL-624 safety obligations remain independently authoritative.
- **TUB-INV-060 (decision-and-governance):** AL-575/586 retain action authorization and execution governance.
- **TUB-INV-061 (decision-and-governance):** Temporal reconstruction grants no action authority.
- **TUB-INV-062 (decision-and-governance):** A decision's knowledge cutoff and action time are separately recorded.
- **TUB-INV-063 (decision-and-governance):** Unresolved safety, authority or temporal applicability gaps block corresponding claims.
- **TUB-INV-064 (replay-and-closure):** A reconstruction projection is not an execution replay.
- **TUB-INV-065 (replay-and-closure):** Exact replay requires exact input, environment, tool, index and owner snapshots where relevant.
- **TUB-INV-066 (replay-and-closure):** Replay creates a new trace and never mutates original history.
- **TUB-INV-067 (replay-and-closure):** Cutoff comparisons use compatible owner watermarks and consistency guarantees.
- **TUB-INV-068 (replay-and-closure):** Non-atomic snapshots are reported as partial or unverifiable.
- **TUB-INV-069 (replay-and-closure):** Completeness is a vector; mandatory dimensions cannot be hidden by a scalar score.
- **TUB-INV-070 (replay-and-closure):** A complete result is scoped to exact owners, artifacts, cutoffs, branches and purpose.
- **TUB-INV-071 (replay-and-closure):** No temporal assessment proves truth, causal influence, consciousness or runtime implementation.
- **TUB-INV-072 (replay-and-closure):** All projections are read-only and preserve unresolved frontiers.

## 8. Read-only projections

1. **TemporalUseQueryScope.**
2. **DualCutoffBoundaryManifest.**
3. **ContextEnvelopeTemporalCompatibility.**
4. **OperationToInputRevisionBinding.**
5. **InputAvailabilityVersusConsumption.**
6. **PerInputTemporalApplicability.**
7. **TransformationTemporalScopeLineage.**
8. **OperationTimeEpistemicState.**
9. **MemoryAndIndexVisibilityAtCutoff.**
10. **OutputClauseToConsumedPremiseMapping.**
11. **DecisionKnowledgeAndAuthorityTimeline.**
12. **CrossCutoffFirstDivergence.**
13. **TemporalUseCompletenessVector.**
14. **OwnerCoverageAndMissingnessFrontier.**
15. **ReplayEligibilityForHistoricalUse.**
16. **TemporalKnowledgeUseBoundaryAssessment.**

Every projection is a temporary, version-pinned view over canonical owner records. It is not a new authoritative store, graph, event ledger or memory tier.

## 9. Failure semantics and bounded explanations

A complete temporal-use reconstruction is blocked or downgraded when any mandatory identity, cutoff, context, operation-use, temporal applicability, attribution, claim-revision, decision or owner receipt is absent or incompatible. A partial result MUST preserve the known subgraph and exact unresolved frontier.

The assessment must never:
- infer that an available item was used;
- infer that a cited item was read;
- infer that a read item supported the conclusion;
- infer that a premise was valid at the world-time cutoff because it was accepted by the system;
- infer that current epistemic status existed at an earlier operation;
- infer that a decision used the same context as an earlier answer;
- infer causality from timestamp order or input presence;
- infer authorization or execution from decision selection;
- silently substitute current-time values, current indexes or current owner snapshots into historical reconstruction.

A complete result is scoped to exact owners, records, revisions, query cutoffs, operation, branch, output and purpose. It does not establish that the conclusion was true, rational, formally proved or causally determined.

## 10. Integration with AL-636 and adjacent owners

This profile extends AL-636.05 and AL-636.08 with an explicit operation-consumption boundary. It consumes AL-600's historical reconstruction rather than creating another. It consumes AL-614's consistency envelope rather than assembling another. It consumes AL-615's RIB/RIM and IUR rather than defining another input-binding model. It consumes AL-130's trace and AL-144's value lineage rather than creating another execution log. It consumes AL-607's clause-level attribution and AL-613's trajectory projection rather than building a second provenance/trajectory graph.

The key integration rule is:

`World-validity` ≠ `system-known` ≠ `context-available` ≠ `operation-consumed` ≠ `output-supported` ≠ `decision-consumed`.

Any conversion between these predicates requires exact owner evidence and a declared semantic rule. No predicate may be promoted from another by convenience.

## 11. Maturity and explicit non-claims

L1 documentary assurance only. No temporal query engine, event store, history database, provenance graph, cross-owner API, RIB/IUR runtime, replay engine, belief revision, memory update, World Model mutation, decision/action execution or consumer repair is implemented by this profile.

The companion plan contains 64 prospective scenarios TUB-001…TUB-064, all NOT_STARTED. No tests, CI, GitHub Actions, builds, database writes, migrations, releases, deployments, replay execution, owner API mutations, memory writes, claim promotion or decision/action execution are authorized or performed.

## 12. Research and standards basis

- W3C PROV Constraints defines ordering constraints for provenance events and notes that physical timestamp values and provenance event ordering are distinct; use explicit owner-native ordering evidence rather than treating wall-clock timestamps as a universal total order: https://www.w3.org/TR/prov-constraints/
- W3C PROV-DM defines provenance through entity use and generation by activities and influence by agents; it supplies a provenance vocabulary, not epistemic truth or actual cognitive-use evidence: https://www.w3.org/TR/prov-dm/
- Bitemporal data literature distinguishes valid-time and transaction/assertion-time histories and supports reconstruction of historical state under separate cutoffs; AL-636 and AL-600 remain the canonical IThink owners for temporal semantics and reconstruction: https://www.sciencedirect.com/book/monograph/9780124080676/bitemporal-data
- Recent review of bitemporal databases discusses current implementations and temporal data management trade-offs; it is research context, not a mandate for a particular IThink storage technology: https://link.springer.com/article/10.1007/s42488-026-00162-x

External standards and literature do not establish that IThink implements these capabilities.
