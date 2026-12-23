# AL-AR04-374 — Historical Knowledge-State Reconstruction & As-Of Consistency Audit

**ID:** AL-AR04-374  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-373  
**Research:** 73  
**Validation plan:** EXP-287  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-374 is a read-only cross-owner assurance audit of historical knowledge-state reconstruction. Given a precisely defined historical query, it checks whether the system can reconstruct what was valid in the represented world, what information had entered the system, what was accessible, what had actually been retrieved or observed, what had been represented with a known epistemic status, and what was available to a specified consumer at that time.

The audit is intentionally broader than retrospective decision explanation. A historical knowledge-state query may concern an ordinary conversational answer, a research episode, an intermediate inference, a memory/workspace state, a capability assessment, or a period in which no decision was made. AL-336 remains the owner of decision-explanation fidelity; AL-374 audits the historical state and its temporal semantics without explaining or justifying a decision.

### Central question

For a target time (t), context (c), consumer (u), and declared temporal interpretation, can IThink reconstruct—with bounded and explicit uncertainty:
1. what was true or valid in the modeled world at (t);
2. what information had been published, observed, received or persisted by (t);
3. what the system had actually accessed, retrieved, attended to, or represented by (t);
4. what epistemic status and provenance each represented claim had at (t);
5. which versions and transformations were active for the specified consumer;
6. which records arrived later but refer to earlier world events;
7. what is unknowable because the required historical evidence was never recorded;
8. whether the reconstructed view is faithful to the pinned historical snapshot and does not leak later knowledge?

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-374 relationship |
|---|---|---|
| AL-149 / AL-207 | Event identity/order, temporal ontology, intervals and temporal reasoning | Supply temporal identities, relations, intervals and uncertainty |
| AL-050 / AL-074 | Evidence provenance, canonical persistence, revisions and source lineage | Supply immutable records, source and persistence receipts |
| AL-130 | CognitiveTrace, DecisionRecord, event trace and reproducible replay | Supplies historical trace and replay artifacts; AL-374 does not execute replay |
| AL-131 | Epistemic self-audit, belief revision and KnowledgeRevision | Supplies historical epistemic status transitions |
| AL-238 | Event reconstruction | Supplies reconstruction artifacts and limitations |
| AL-272-50 / AL-371 | Memory lifecycle, source monitoring, memory-to-workspace admission and restoration | Supply historical memory/workspace membership and source labels |
| AL-335 | Cross-domain version compatibility and consumer eligibility | Supplies pinned version/snapshot compatibility |
| AL-336 | Retrospective decision explanation fidelity | Owns decision-specific historical explanation; AL-374 does not explain decisions |
| AL-360 / AL-361 | Post-recovery state reconstitution and observation-epoch bridging | Supply recovery snapshots, epochs, watermarks and late-observation reconciliation |
| AL-367 | Historical downstream exposure and correction obligations | Supplies recipient/output exposure history and correction lineage |
| AL-373 | Reactivation/update lineage and original-memory preservation | Supplies original-vs-later update lineage |
| AL-374 | Historical knowledge-state as-of reconstruction integrity audit | Audits cross-owner reconstruction of what was known/valid/available at a historical time |

### AL-374 owns

1. A read-only audit contract for reconstructing a historical knowledge state from owner-issued temporal, provenance, memory, workspace, trace and version records.
2. Exact definition of the historical query: valid-time, knowledge/transaction-time, event-time, observation-time, record-time, consumer, context and snapshot cut.
3. Separation of world validity from information availability and from actual system awareness/use.
4. Verification of temporal eligibility of every included record and exclusion/labeling of later-arriving information.
5. Verification of historical epistemic status, source, confidence/uncertainty references and version transitions.
6. Verification that a historical as-of view does not silently substitute current records for unavailable historical versions.
7. Verification of partial order, clock uncertainty, event-time watermarks and late-arriving records without inventing exact chronology.
8. Verification of negative claims and absence claims against declared search/observation coverage.
9. Verification that reconstructed state preserves missingness, unknowns, conflicts and unrecorded intervals.
10. A deterministic, bounded, read-only verdict vector describing which parts of the historical state are supported, partial, unavailable or inconsistent.

### AL-374 explicitly does NOT own

- a temporal database, bitemporal store, event store, event ledger or snapshot writer;
- event creation, event identity, interval algebra, causal order or timestamp correction;
- trace storage, replay execution, historical decision explanation or natural-language answer generation;
- memory retrieval, source monitoring, reconstruction, workspace admission or restoration;
- provenance storage, evidence verification, belief revision or epistemic status mutation;
- version compatibility decisions, consumer authorization or access control;
- historical correction, data repair, backfill, reindexing or canonical mutation;
- a universal clock, total-order reconstruction or inferred timestamps;
- a new "time travel" runtime or parallel world model.

AL-374 consumes canonical owner records and audits whether the requested historical view can be supported. It must not synthesize missing history.

## 3. Architectural gap and scope

Existing owners cover temporal identity and semantics, persistence, replay, memory/workspace restoration, version compatibility, decision explanation, recovery and late observations. However, their local outputs do not by themselves establish that a general-purpose historical knowledge-state query composes them without temporal leakage.

AL-374 covers the seam between:
- what was valid in the external or modeled world;
- what sources had made available;
- what had reached the system;
- what the system had actually accessed or retrieved;
- what had entered an active cognitive representation;
- what a particular consumer could legitimately read;
- what was only inferred retrospectively using later information.

The audit applies even when no decision, response or external action occurred. It does not duplicate AL-336: a decision explanation asks why a decision was made; AL-374 asks what the historical knowledge state was, including unconsidered, unavailable and unknown information.

## 4. Core temporal and epistemic distinctions

- Valid time ≠ transaction/record time.
- Event time ≠ observation time ≠ ingestion time ≠ processing time.
- Publication time ≠ system receipt time.
- Persisted ≠ accessible.
- Accessible ≠ retrieved.
- Retrieved ≠ attended to.
- Attended to ≠ understood.
- Represented ≠ believed.
- Believed ≠ justified.
- Available to one consumer ≠ available to every consumer.
- Information that could have been retrieved ≠ information actually retrieved.
- Information retrieved later ≠ information known earlier.
- A claim true at time (t) ≠ a claim known at time (t).
- A claim known at time (t) ≠ a claim used in a particular decision at time (t).
- Current truth ≠ historical belief.
- Historical belief ≠ historical evidence.
- Late-arriving evidence about an earlier event ≠ evidence available at the earlier time.
- Event ordering ≠ causal ordering.
- Timestamp equality ≠ simultaneity.
- Missing record ≠ evidence that an event did not occur.
- No retrieved result ≠ negative result.
- Unknown ≠ false.
- Reconstructed chronology ≠ directly recorded chronology.
- A present-day explanation ≠ a faithful historical knowledge-state snapshot.
- Current canonical head ≠ historical canonical revision.
- Snapshot consistency ≠ completeness of the captured universe.
- A valid-time interval does not establish when the system learned the claim.
- A historical view with unresolved fields must remain partial; it must not be completed with plausible narrative.

## 5. Formal query and state model

A historical as-of request is:

`Q=(t_v,t_k,c,u,s,pi,lambda)`

where:
- (t_v) — world/claim valid-time target or interval;
- (t_k) — system knowledge/transaction-time cutoff;
- (c) — domain/task/environment/actor context;
- (u) — exact consumer identity and capability contract;
- (s) — pinned system snapshot, schema/model/transform/policy versions and consistency cut;
- (pi) — requested epistemic layer: WORLD_VALIDITY, SOURCE_PUBLICATION, SYSTEM_RECEIPT, PERSISTED_STATE, ACCESSIBILITY, RETRIEVAL, ATTENTION, REPRESENTATION, BELIEF, or CONSUMER_VIEW;
- (lambda) — temporal interpretation, ordering assumptions, clock uncertainty and inclusion policy.

These layers are not interchangeable. The query must state which one it asks for; if it requests several, each is reconstructed separately and then compared.

For each claim/evidence item (x), the audit inspects:

`H(x)=(id,version,valid_interval,source_time,observed_time,received_time,recorded_time,processed_time,access_time,retrieval_time,representation_time,epistemic_status,consumer,context,provenance)`

Not every owner will expose every timestamp. Missing fields are UNKNOWN/NOT_RECORDED, not inferred from neighboring events.

Historical inclusion predicates are owner-specific and must be declared. The audit must not assume a universal `timestamp <= t` rule. For example, a source assertion may have an earlier publication time but only arrive at the system after the knowledge cutoff. It may describe an event whose valid time predates the cutoff, while remaining unavailable to the system at that cutoff.

The audit checks:
- `QuerySemanticsPinned(Q)`: exact time dimensions and requested epistemic layer are explicit.
- `SnapshotCutConsistent(Q)`: source snapshots and owner watermarks refer to a compatible cut.
- `ValidAt(x,t_v)`: claim's valid interval covers the requested world-time target, under owner temporal semantics.
- `KnownBy(x,t_k)`: source/receipt/persistence/representation conditions required by the requested layer are satisfied.
- `ConsumerEligible(x,u)`: exact consumer's historical access/compatibility contract is supported.
- `EpistemicStateAt(x,t_k)`: status at the cutoff is reconstructed from the pinned revision history, not copied from current status.
- `NoFutureLeakage(x,Q)`: post-cutoff information does not influence the historical view unless explicitly displayed in a separate hindsight layer.
- `CoverageKnown(Q)`: missingness and search/observation coverage are explicit.
- `TemporalOrderSupported(Q)`: ordering respects partial order and clock uncertainty.
- `ReadOnly(Q)`: audit does not mutate canonical records.

## 6. Required historical layers

The reconstructed result must preserve distinct subviews where data exists:

1. **WORLD_VALIDITY_VIEW** — what claims/events are asserted to have been valid in the world at (t_v), with source and uncertainty.
2. **SOURCE_AVAILABLE_VIEW** — what information had been published or externally available by (t_k), without assuming system receipt.
3. **SYSTEM_RECEIVED_VIEW** — what the system had received by (t_k).
4. **PERSISTED_VIEW** — what had been durably recorded in the pinned canonical stores by (t_k).
5. **ACCESSIBLE_VIEW** — what the specified consumer could access under the historical policy/permissions/version contract.
6. **RETRIEVED_VIEW** — what the system actually retrieved, with exact retrieval events and cues.
7. **ATTENDED_VIEW** — what entered the relevant attention/workspace state, only where owner records support this distinction.
8. **REPRESENTED_VIEW** — what was present in the specified cognitive representation and its epistemic type.
9. **BELIEF_VIEW** — what the belief/claim owners recorded as accepted, disputed, uncertain, rejected or unknown at that time.
10. **HINDSIGHT_VIEW** — later evidence and current knowledge about the same historical interval, explicitly segregated from the historical view.

A query may request only a subset. Absence of an owner receipt must not be filled from another layer. In particular, SOURCE_AVAILABLE does not imply SYSTEM_RECEIVED; PERSISTED does not imply RETRIEVED; RETRIEVED does not imply BELIEF; and HINDSIGHT must never silently contaminate the earlier as-of layers.

## 7. Algorithms AL374.01–AL374.36

- **AL374.01 Parse historical query semantics:** extract valid-time target, knowledge-time cutoff, consumer, context, snapshot and requested epistemic layer.
- **AL374.02 Reject ambiguous as-of requests:** require clarification or return AMBIGUOUS_TEMPORAL_QUERY when "as of" does not specify which temporal dimension is intended.
- **AL374.03 Pin system snapshot cut:** consume owner-issued snapshot IDs, schema/model/transform versions and watermarks for a consistent historical cut.
- **AL374.04 Pin exact consumer identity:** bind consumer, capabilities, access policy and contract version valid at the requested time.
- **AL374.05 Resolve temporal owner references:** consume AL-149/207 event IDs, intervals, temporal relations and uncertainty without recreating their semantics.
- **AL374.06 Reconstruct world-validity layer:** collect claims whose valid intervals cover (t_v), preserving source, epistemic type and limitations.
- **AL374.07 Reconstruct source-publication layer:** identify source material published/available by (t_k), separately from system receipt.
- **AL374.08 Reconstruct system-receipt layer:** identify exact inbound records and receipt times no later than the knowledge cutoff.
- **AL374.09 Reconstruct persisted-state layer:** pin canonical revisions and persistence receipts present at the historical cut.
- **AL374.10 Reconstruct accessibility layer:** consume historical access/compatibility decisions for the exact consumer; do not infer access from existence.
- **AL374.11 Reconstruct retrieval layer:** consume exact retrieval events, cues, candidate versions and retrieval times.
- **AL374.12 Reconstruct attention/workspace layer:** consume AL-371/attention owner receipts; never infer awareness from retrieval alone.
- **AL374.13 Reconstruct representation layer:** inspect exact active representations and their source, context and epistemic labels.
- **AL374.14 Reconstruct belief layer:** consume AL-131/claim owner revision history as it existed at (t_k).
- **AL374.15 Separate hindsight layer:** segregate all evidence, corrections and beliefs first available after (t_k).
- **AL374.16 Apply bitemporal inclusion rules:** verify valid-time and transaction/knowledge-time predicates independently.
- **AL374.17 Preserve late-arriving evidence:** use event-time and receipt/ingestion-time records; do not backfill later receipt into historical knowledge.
- **AL374.18 Verify historical status transitions:** reconstruct status from ordered, pinned owner revision events; never use current status as a substitute.
- **AL374.19 Verify partial-order consistency:** consume owner-issued causal/temporal order and leave incomparable events unordered.
- **AL374.20 Verify clock uncertainty:** preserve clock source, precision, offset and uncertainty intervals.
- **AL374.21 Verify consumer-specific visibility:** distinguish system-wide existence from exact consumer access and representation.
- **AL374.22 Verify context compatibility:** pin domain, task, environment, entity, units, schema and model context at the historical cut.
- **AL374.23 Verify source and provenance continuity:** bind every historical claim to its source/revision and transformation lineage.
- **AL374.24 Verify absence-claim coverage:** require declared observation/search universe and coverage before reporting "not present" or "did not know".
- **AL374.25 Verify negative evidence semantics:** distinguish observed negative result, no result, failed retrieval, inaccessible source and unobserved interval.
- **AL374.26 Detect hindsight leakage:** compare historical output against all later records and identify any post-cutoff content embedded in the historical reconstruction.
- **AL374.27 Detect current-head substitution:** ensure a current object/version is not silently substituted for the historical revision.
- **AL374.28 Verify snapshot/watermark completeness:** compare source partitions, owner cursors, late-event policy and unclosed intervals.
- **AL374.29 Verify recovery-epoch continuity:** consume AL-360/361 epoch transitions and ensure historical cut does not mix incompatible epochs.
- **AL374.30 Verify memory/update lineage:** consume AL-373 to distinguish original, later candidate and accepted revision at each cutoff.
- **AL374.31 Verify historical output exposure:** consume AL-367 when reconstructing what a recipient actually received or relied upon.
- **AL374.32 Compare independent historical layers:** report contradictions between world-validity, source-available, received, persisted, retrieved, represented and belief views without arbitration.
- **AL374.33 Verify reproducibility references:** bind reconstruction to exact owner inputs, snapshots, rule versions and AL-130 trace/replay references.
- **AL374.34 Produce coverage and uncertainty report:** expose missing owners, absent timestamps, incomplete partitions, ambiguous ordering and unrecorded states.
- **AL374.35 Produce historical knowledge-state matrix:** provide per-claim layer membership, valid interval, knowledge cutoff, consumer, source, epistemic status and verdict.
- **AL374.36 Produce deterministic read-only as-of audit receipt:** pin query semantics, all input versions, verdict vector, limitations and non-mutation evidence.

## 8. Invariants INV374-01–INV374-44

1. **INV374-01:** Every historical query explicitly pins its target time and requested temporal dimension.
2. **INV374-02:** Valid time and knowledge/transaction time are never collapsed.
3. **INV374-03:** Event time, observation time, publication time, receipt time and processing time remain distinct.
4. **INV374-04:** Persisted, accessible, retrieved, attended, represented and believed remain distinct states.
5. **INV374-05:** "Could retrieve" is never reported as "did retrieve".
6. **INV374-06:** Retrieval is never treated as proof of awareness, comprehension or belief.
7. **INV374-07:** Current truth is not substituted for historical belief.
8. **INV374-08:** Historical belief is not presented as objective truth.
9. **INV374-09:** Hindsight information is segregated from the historical as-of view.
10. **INV374-10:** Later-arriving evidence is not backdated into system knowledge.
11. **INV374-11:** Late evidence may describe an earlier valid-time interval while remaining later knowledge.
12. **INV374-12:** Exact historical object/version is pinned; current head is not substituted.
13. **INV374-13:** Historical status is reconstructed from owner revision history, not copied from current status.
14. **INV374-14:** Consumer-specific visibility is not inferred from system-wide existence.
15. **INV374-15:** Access permission at present does not establish access permission at historical time.
16. **INV374-16:** A source publication date does not prove system receipt or awareness.
17. **INV374-17:** Snapshot consistency does not imply complete source-universe coverage.
18. **INV374-18:** Missing record does not prove non-occurrence.
19. **INV374-19:** No retrieval result is not automatically a negative result.
20. **INV374-20:** Unknown remains distinct from false, absent and inaccessible.
21. **INV374-21:** Absence claims require explicit search/observation coverage and closure semantics.
22. **INV374-22:** Event order is not promoted to causal order without owner evidence.
23. **INV374-23:** Incomparable events remain incomparable.
24. **INV374-24:** Timestamp precision and clock uncertainty are preserved.
25. **INV374-25:** Timestamp equality does not prove simultaneity.
26. **INV374-26:** Temporal intervals are not converted to exact instants without evidence.
27. **INV374-27:** Context and schema/model versions are bound to the historical cut.
28. **INV374-28:** Incompatible snapshots are not merged into a synthetic coherent past.
29. **INV374-29:** Recovery epochs and stream watermarks remain explicit.
30. **INV374-30:** Historical workspace membership is not inferred from memory existence.
31. **INV374-31:** Original memory and later revisions remain separately addressable.
32. **INV374-32:** Later correction does not erase the historically recorded belief.
33. **INV374-33:** A present-day explanation is not passed off as contemporaneous knowledge.
34. **INV374-34:** Decision explanation remains AL-336 responsibility.
35. **INV374-35:** Historical downstream exposure/correction obligations remain AL-367 responsibility.
36. **INV374-36:** Temporal ontology and event identity remain AL-149/207 responsibility.
37. **INV374-37:** Trace/replay storage and execution remain AL-130 responsibility.
38. **INV374-38:** Historical version compatibility remains AL-335 responsibility.
39. **INV374-39:** AL-374 performs no canonical mutation, backfill, correction or replay execution.
40. **INV374-40:** Every verdict is bounded to pinned owners, records, versions, consumers and time ranges.
41. **INV374-41:** Missing historical owner receipts remain UNKNOWN/PARTIAL; they are not synthesized.
42. **INV374-42:** Identical pinned inputs, query semantics and rules yield deterministic audit classification.
43. **INV374-43:** Read-only behavior is evidenced by before/after hashes and absence of mutation calls.
44. **INV374-44:** A successful historical reconstruction does not prove that the reconstructed world state was objectively true or that every unrecorded cognitive state is recoverable.

## 9. Ten transient read-only projections

1. **HistoricalQuerySemanticsProjection** — target times, epistemic layer, consumer, context and inclusion policy.
2. **SnapshotCutAndVersionProjection** — owner snapshot IDs, schema/model versions, watermarks and consistency cut.
3. **WorldValidityProjection** — claims/events valid at the requested world-time interval.
4. **SourceAvailabilityProjection** — publication/source availability distinct from system receipt.
5. **SystemReceiptAndPersistenceProjection** — inbound and canonical persistence events up to knowledge cutoff.
6. **ConsumerAccessibilityProjection** — historical access and compatibility for exact consumer.
7. **RetrievalAttentionRepresentationProjection** — exact retrieval, attention/workspace and represented state.
8. **HistoricalBeliefAndHindsightProjection** — belief revision state at cutoff and segregated later knowledge.
9. **TemporalOrderAndCoverageProjection** — partial order, clock uncertainty, missingness, watermarks and search coverage.
10. **HistoricalKnowledgeStateIntegrityProjection** — cross-layer comparison, hindsight leakage, verdict vector and non-mutation evidence.

All projections are request-scoped, transient and read-only. They do not form a temporal database, event ledger, snapshot store, replay engine or new world model.

## 10. Verdict vocabulary

- **AS_OF_CONFORMANT_WITHIN_SCOPE** — requested historical layers are supported by pinned records within declared coverage.
- **AMBIGUOUS_TEMPORAL_QUERY** — valid-time/knowledge-time or requested layer is underspecified.
- **SNAPSHOT_CUT_INCONSISTENT** — owner snapshots/watermarks do not form a compatible historical cut.
- **HISTORICAL_VERSION_UNAVAILABLE** — required historical version is not preserved or retrievable.
- **CURRENT_HEAD_SUBSTITUTED** — current revision was used in place of historical revision.
- **VALID_TIME_KNOWLEDGE_TIME_COLLAPSE** — world validity and system knowledge time were conflated.
- **LATE_KNOWLEDGE_BACKDATED** — later-received information appears in the earlier knowledge view.
- **HINDSIGHT_LEAKAGE** — later evidence/current belief contaminated historical reconstruction.
- **EPISTEMIC_LAYER_PROMOTION** — accessible/retrieved/represented information is promoted to awareness/belief without owner evidence.
- **CONSUMER_VISIBILITY_UNPROVEN** — system existence is mistaken for historical consumer access.
- **HISTORICAL_STATUS_UNRECONSTRUCTABLE** — owner revision history is incomplete for requested cutoff.
- **TEMPORAL_ORDER_OVERCLAIM** — partial/incomparable order is forced into a total chronology.
- **CLOCK_UNCERTAINTY_COLLAPSED** — clock precision/offset/uncertainty was discarded.
- **ABSENCE_CLAIM_UNSUPPORTED** — absence/no-occurrence claim lacks declared observation/search coverage.
- **NEGATIVE_RESULT_MISCLASSIFIED** — no result, retrieval failure, access denial or unobserved interval is treated as negative evidence.
- **CONTEXT_OR_SCHEMA_MISMATCH** — historical view mixes incompatible contexts or versions.
- **RECOVERY_EPOCH_MIXED** — records from incompatible recovery/stream epochs are merged.
- **MEMORY_REVISION_LINEAGE_GAP** — original/update/current version relationship is incomplete.
- **OWNER_RECEIPT_CONFLICT** — canonical owners provide incompatible identity, status, time or version receipts.
- **COVERAGE_PARTIAL** — some required source partitions, consumers, time ranges or layers are not inspected.
- **UNKNOWN_NOT_RECORDED** — required historical state was not recorded and cannot be reconstructed.
- **NOT_ASSESSED / NOT_APPLICABLE** — explicit non-assessment or irrelevant dimension.

No single "historical confidence score" may conceal layer-specific failures or unknowns.

## 11. Cross-owner protocol

1. AL-149/207 supply event identity, temporal intervals, partial order and temporal relation semantics.
2. AL-050/074 supply source provenance, immutable record versions and persistence receipts.
3. AL-130 supplies trace, DecisionRecord and reproducible replay references; AL-374 does not run replay.
4. AL-131 supplies historical claim/belief revision state.
5. AL-238 supplies event reconstruction outputs and uncertainty.
6. AL-272-50/371 supply memory origin, historical workspace membership and restoration records.
7. AL-335 supplies consumer-specific historical version compatibility.
8. AL-336 is consulted only when the query includes an explanation of a specific historical decision.
9. AL-360/361 supply recovery epoch, snapshot and late-observation reconciliation evidence.
10. AL-367 supplies externalized output/recipient exposure and correction history.
11. AL-373 supplies original memory and later update lineage.

Each receipt must include owner, stable object ID, exact version/hash, temporal dimensions and precision, schema/policy version, source references, context, consumer scope, status, completeness and stable reference. Missing fields remain UNKNOWN. AL-374 does not resolve owner conflicts or infer missing events.

## 12. Failure handling and resource bounds

- Ambiguous "as-of" request → AMBIGUOUS_TEMPORAL_QUERY; do not guess temporal semantics.
- Missing historical version → HISTORICAL_VERSION_UNAVAILABLE; never substitute current head.
- Inconsistent owner snapshots → SNAPSHOT_CUT_INCONSISTENT; return partial layer results where safe.
- Missing receipt/unknown timestamp → UNKNOWN_NOT_RECORDED or COVERAGE_PARTIAL.
- Late event with old event-time → preserve event-time and later receipt-time; exclude from earlier knowledge layer.
- No retrieval event → do not claim no access, no awareness or no knowledge without the corresponding owner records.
- Missing search coverage → no absence/no-occurrence claim.
- Incomparable event timestamps → preserve partial order.
- Missing historical access policy → consumer visibility unproven.
- Hindsight content embedded in historical view → HINDSIGHT_LEAKAGE.
- Resource exhaustion → PARTIAL with inspected/uninspected partitions, owners, consumers and temporal intervals.
- Privacy/redaction boundary → preserve restriction and report coverage limitation without revealing protected content.
- Audit remains bounded by number of owners, records, temporal intervals, partitions, consumers, revisions, lineage depth and CPU/RAM/time budget.

## 13. Research and evidence discipline

Research 73 reviews temporal context reinstatement, episodic retrieval, source/context reconstruction and the reconstructive nature of temporal memory. The evidence supports a cautious design principle: remembered events can be accompanied by contextual reinstatement, but chronology is not necessarily stored as a complete exact timestamp sequence; temporal judgments can be reconstructed from event and contextual clues.

Engineering transfer is limited to:
- represent context and temporal relations as evidence-bearing records;
- distinguish direct temporal records from inferred/reconstructed chronology;
- preserve uncertainty and partial order;
- separate what was valid in the world from what was available to and known by the system;
- keep repeated/recurring event instances distinct from general event classes;
- never use present-day knowledge to fill historical gaps without marking a separate hindsight layer.

Neural context reinstatement is not implemented as a software mechanism. Temporal-context models and neurophysiological findings do not prove that a machine can recover unrecorded cognitive states or exact historical timestamps.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 73: WRITTEN.
- EXP-287: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact historical receipts and time semantics require owner confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-374 finding means only that the inspected historical layers can be reconstructed from the pinned records within declared temporal and coverage limits. It does not prove objective world truth, complete historical recording, unrecorded awareness, or universal recovery of a past cognitive state.
