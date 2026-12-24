# AL-AR04-636 — Temporal Semantics, Historical Truth and Point-in-Time Reconstruction Assurance

**Identifier:** AL-AR04-636 / AL-636. **Maturity:** L1 read-only documentary assurance specification. **Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`. **Parent:** AL-AR04-635 / PR #402 head. **Status:** no runtime implementation, temporal database, clock service, schema migration or empirical conformance is claimed.

## 1. Purpose

AL-636 assesses whether the single IThink Cognitive Identity preserves temporal meaning across canonical records, owner interfaces, reasoning, memory, revision, forecasts and explanations. Its subject is not the creation or revision of temporal facts. Its subject is the fidelity of temporal semantics: whether the system can distinguish when something was true in the modeled world, when it happened, when it was observed, when a source published it, when the system received and recorded it, when the system accepted or revised it, and when a forecast or decision applies.

The principal assurance question is:

**Can an independent reviewer reconstruct both (a) the state that applied in the represented world at a selected time and (b) what the system had actually recorded or accepted by a separate knowledge-time cutoff, without silently substituting one time dimension for another?**

## 2. Architectural ownership and non-duplication

| Existing owner | Canonical responsibility retained | AL-636 interaction |
|---|---|---|
| AL-595 temporal model and temporal semantics contracts | Canonical temporal concepts and time representation | Read owner-native temporal types and contracts; do not create another time model. |
| AL-113 / AL-580 World Model | One canonical world state, temporal state evolution and forecasts | Inspect versioned state/forecast records; never write world facts or forecasts. |
| AL-050 / AL-182 / AL-183 | Source/event provenance and immutable lineage | Inspect source, activity and event timestamps; create no provenance store. |
| AL-435 / AL-443 | Epistemic claims, belief revision and historical knowledge-state transitions | Inspect owner revisions and historical snapshots; do not revise beliefs. |
| AL-521 | Contradiction episodes, scope normalization, temporal comparison and reconciliation dossiers | Inspect temporal conflict classification; do not classify or resolve contradictions independently. |
| AL-538 | Memory lifecycle, temporal validity, supersession, archival and deletion governance | Inspect lifecycle history; do not mutate memory or perform deletion. |
| AL-600 | Cross-owner revision coordination, temporal impact, owner handoffs and point-in-time reconstruction | Assess semantic fidelity of its outputs; do not create another coordinator or dependency slice. |
| AL-614 / AL-615 / AL-616 / AL-617 | Snapshot consistency, exact input binding, result handoff and recovery admissibility | Inspect time/cutoff preservation at their boundaries; do not create a transaction manager or recovery engine. |
| AL-588 | Learning episodes, evidence, evaluation and governed promotion | Check time-scoped learning evidence; do not create or promote knowledge. |
| 00AR interface map and relevant consumer owners | Consumer-specific interpretation and display | Report loss or ambiguity to the owning consumer; do not repair its canonical state. |

**Critical boundary:** AL-443 already owns belief revision and historical knowledge-state change; AL-521 owns temporal contradiction analysis; AL-538 owns memory revision governance; AL-600 owns cross-owner revision coordination and temporal point-in-time reconstruction. AL-636 adds only an assurance layer for temporal-role fidelity, clock/interval comparability and preservation of two distinct as-of questions across handoffs. It does not duplicate their algorithms, records, authority or projections.

AL-636 creates no second temporal ontology, temporal database, clock registry, event ledger, provenance graph, truth-maintenance system, belief-revision operator, contradiction manager, World Model, memory, revision coordinator, global timeline, scheduler or action authority.

## 3. Temporal dimensions that must remain distinct

A temporal value must be interpreted according to its owner-declared semantic role. The following roles are not interchangeable:

1. **Valid time:** when a proposition or state is claimed to hold in the represented world.
2. **Event time:** when the represented event or action occurred.
3. **Observation time:** when a sensor, observer or measurement captured evidence.
4. **Publication time:** when a source/document made a statement available.
5. **Receipt/ingestion time:** when the system received or imported the source.
6. **Transaction/record time:** when a record version was stored or present in the system.
7. **Epistemic acceptance/revision time:** when the system accepted, qualified, disputed or revised a claim.
8. **Decision/effective time:** when a decision was made and/or becomes applicable, with the two roles distinguished where necessary.
9. **Forecast issue time:** when a prediction was produced and fixed as a historical artifact.
10. **Forecast target time:** the future instant or interval the prediction concerns.
11. **Retrieval/assessment time:** when a historical record was retrieved or assessed; this is not its source time.
12. **Clock/reference metadata:** clock source, time zone/offset, calendar, time scale, resolution, precision and uncertainty.

Not every record requires every dimension. An absent dimension must retain an explicit owner-native absence meaning such as unknown, unavailable, not supplied, not applicable, unobservable or not yet determined. Absence is not a license to substitute another timestamp.

## 4. Core assurance distinctions

- World-time truth and system-known-at-the-time are different queries.
- A later correction may change the current understanding of an earlier world interval without changing when the correction entered the system.
- A source published late may describe an earlier event; publication time is not event time.
- Receipt order is not proof of event order when clocks are unsynchronized.
- Two intervals are not contradictory merely because their descriptions differ; valid-time overlap and compatible semantic scope must be established.
- An interval boundary is not exact if the source only provides a day, month, approximate time or uncertainty range.
- A future plan, intention, forecast and scheduled event are not an observation.
- Historical validity, current applicability, epistemic acceptance and source availability are separate dimensions.
- A current database snapshot cannot by itself reconstruct what the system knew at an earlier cutoff.
- Temporal uncertainty must survive transformations and explanations; it must not be rounded into false precision.

## 5. Assurance procedures

### AL636.01 — Temporal role identity and semantic binding assurance

**Purpose.** Verify that every temporal value is interpreted according to its declared role and owner-native contract, not inferred from field names or convenient timestamps.

**Inputs.** Canonical assertion, event, observation, source, memory, World Model, revision, forecast and transaction records; AL-595 temporal contract; AL-443/521/600 interfaces; schema and API versions.

**Operations.**
1. Resolve each temporal field to its canonical owner, declared semantic role, type, unit, reference system and version.
2. Distinguish valid time, event time, observation time, publication time, receipt/ingestion time, transaction/record time, epistemic acceptance/revision time, decision/effective time, forecast issue time and forecast target time.
3. Compare field mappings across source records, normalized assertions, memory representations, World Model records, contradiction episodes, revision dossiers and consumer inputs.
4. Identify role coercion, field aliasing, implicit substitution, duplicate timestamps with different meanings and lossy serialization.
5. Check typed absence states: unknown, not supplied, not applicable, unobservable, withheld and not yet determined; do not convert them to a guessed timestamp or null-equivalent meaning.
6. Produce a read-only role-binding assessment with exact owner versions, mapping witnesses, semantic mismatches and unresolved coverage.

**Output.** A version-pinned temporal-role map and mismatch report. No new temporal vocabulary, canonical record or field registry is created.

**Failure and recovery.** If a field's semantics or owner is unavailable, mark the mapping indeterminate and route a contract question to that owner; do not infer meaning from its label or value shape.

**Verification obligation.** Every assessed value has an explicit owner-native role or a recorded unresolved mapping; no timestamp is silently reinterpreted as another temporal dimension.

### AL636.02 — Interval topology, boundary and granularity assurance

**Purpose.** Verify that temporal interval comparisons preserve endpoints, open/closed boundaries, precision and the semantics of overlap, adjacency and containment.

**Inputs.** Owner-native temporal intervals; source granularity; calendar/time scale; AL-521 normalized assertions; AL-600 temporal impact projection; OWL-Time/Allen relation references where used.

**Operations.**
1. Pin each interval's start/end values, endpoint inclusivity, precision, time scale, calendar and source definition.
2. Reconstruct the represented interval without rounding, truncating, filling gaps or assuming closed endpoints.
3. Compare overlap, meets, before/after, during/contains, starts/finishes and equality only where the owner contract defines the required relation.
4. Detect interval collapse caused by date-only values, coarse timestamps, timezone normalization, precision loss or daylight-saving transitions.
5. Check that temporal conflict claims require a justified overlap of the relevant valid-time scopes and compatible granularity.
6. Emit the exact comparison witness, endpoint assumptions, precision limits and unresolved boundary cases.

**Output.** Read-only interval comparison evidence and a list of claims whose temporal comparability is not established.

**Failure and recovery.** If the endpoint convention, granularity or reference system is missing, preserve a non-comparable result; never invent a boundary convention.

**Verification obligation.** Every temporal relation claim is reproducible from exact endpoints, boundary rules, granularity and owner-native semantics.

### AL636.03 — Clock, timezone, calendar and temporal uncertainty assurance

**Purpose.** Verify that timestamps from different clocks and temporal reference systems are not falsely ordered or treated as exact instants.

**Inputs.** Clock source and synchronization evidence; offsets/timezones; leap-second/calendar conventions; sensor precision; uncertainty intervals; event and ingestion records.

**Operations.**
1. Identify the clock source, synchronization method, stated accuracy, drift bounds, timestamp resolution and time zone/reference system for each relevant value.
2. Preserve original timestamp text/value and offset alongside any owner-authorized normalized representation.
3. Inspect daylight-saving folds/gaps, leap days, leap seconds, calendar conversions, local-time ambiguity and date-only or partial-date values.
4. Compare timestamp uncertainty intervals before asserting strict ordering or simultaneity.
5. Separate deterministic clock correction evidence from estimated offsets, inferred ordering and unknown clock behavior.
6. Produce a clock-comparability assessment with uncertainty bounds and cases where ordering cannot be established.

**Output.** Read-only clock and calendar comparability report; no clock synchronization service or correction is performed.

**Failure and recovery.** If clocks are unsynchronized or uncertainty intervals overlap, retain partial order or indeterminate ordering instead of forcing a total order.

**Verification obligation.** No strict temporal order or exact instant is claimed beyond the supplied clock accuracy, resolution, calendar and timezone evidence.

### AL636.04 — Event, observation, publication and ingestion chronology assurance

**Purpose.** Verify that provenance chronology does not confuse when something happened, was observed, described, published, received or recorded.

**Inputs.** AL-050/182/183 provenance and event records; PROV-DM activity/entity lineage; source publication metadata; sensors; ingestion receipts; correction events.

**Operations.**
1. Resolve each assertion to its source event, observation activity, source publication, retrieval/receipt and canonical record-generation events where available.
2. Preserve event occurrence time separately from sensor capture time, document publication time, system receipt time and record commit time.
3. Validate provenance chronology constraints for generation, use, derivation and invalidation without assuming all source clocks are comparable.
4. Detect late-arriving evidence, backdated records, copied publication dates, re-ingestion, duplicate transport events and out-of-order receipts.
5. Verify that correction/retraction events refer to the exact prior source version and do not rewrite the time at which the prior record was created or used.
6. Report chronology gaps, impossible sequences, source-clock uncertainty and the exact provenance links needed for reconstruction.

**Output.** Read-only chronology and provenance consistency findings bound to canonical source and event IDs.

**Failure and recovery.** Missing source timestamps or inconsistent clocks remain gaps; no fabricated event time, publication time or record time is inserted.

**Verification obligation.** Every chronology statement identifies which temporal role it uses, the source clock and the evidence supporting event order.

### AL636.05 — Bitemporal history and point-in-time reconstruction assurance

**Purpose.** Verify that the canonical AL-600 point-in-time reconstruction output distinguishes what was valid in the modeled world from what the system had recorded or accepted at a separate cutoff. AL-636 assesses the reconstruction contract; it does not perform a second reconstruction.

**Inputs.** AL-600 point-in-time reconstruction dossier and projection; AL-113 canonical World Model revisions; AL-435 epistemic state; AL-443 historical snapshots; AL-538 lifecycle history; AL-614 owner snapshots, watermarks and consistency receipts.

**Operations.**
1. Inspect the requested world-time point/interval and separate system-known/transaction-time cutoff already declared by the AL-600 case; pin the exact AL-600 output version and referenced owner snapshots.
2. Compare the AL-600 as-of-world result with the cited AL-113 valid-time records, state versions and temporal relations; verify that the output does not substitute transaction time for valid time.
3. Compare the AL-600 as-known result with AL-435/443 epistemic transitions, AL-538 lifecycle events, AL-050 provenance receipts and owner transaction/record timestamps.
4. Inspect late-arriving evidence and retroactive corrections to confirm that the AL-600 historical system-known view does not expose them before their evidenced receipt/record/acceptance time.
5. Verify that every reconstruction result binds exact owner revisions, event watermarks, snapshot consistency guarantees, cutoff semantics and known history gaps.
6. Report semantic mismatches, unsupported completeness claims, missing owner receipts and non-atomic snapshot limitations against the existing AL-600 output; do not issue a replacement timeline or query result.

**Output.** A read-only validation report for the AL-600 as-of-world and as-known-by-system outputs, including exact comparison witnesses, cutoff semantics and coverage limitations.

**Failure and recovery.** If AL-600 output, owner snapshots or historical events are missing/non-atomic, report the exact reconstruction gap and route it to AL-600 or the relevant canonical owner; do not synthesize a replacement reconstruction.

**Verification obligation.** Every assessed AL-600 output is checked against its exact owner records and cutoff receipts; AL-636 adds no reconstruction algorithm, persistent timeline or authoritative historical state.

### AL636.06 — Historical truth, epistemic revision and retroactive correction assurance

**Purpose.** Verify that changes in current knowledge do not erase the fact that an earlier assertion, interpretation or decision existed, and do not overstate what was true then.

**Inputs.** AL-443 belief-revision history; AL-521 contradiction episodes; AL-538 knowledge lifecycle; AL-600 revision dossiers; canonical AL-435 claims and AL-113 facts.

**Operations.**
1. Pin the prior assertion/version, its valid-time scope, epistemic status, support, owner decision and acceptance/revision time.
2. Classify the incoming change as newly discovered evidence, source correction, retroactive fact correction, interpretation change, policy change, temporal expiry or scope refinement.
3. Compare the affected world-time interval with the system's knowledge-time interval; determine whether the change alters historical applicability, historical knowledge or only present status.
4. Verify supersession, retraction, refutation, qualification and correction are represented as distinct owner-native transitions with reason and evidence.
5. Check dependent claims and explanations preserve the prior state and identify which conclusions were reasonable or supportable under the then-available evidence, without asserting they were objectively true.
6. Report any retroactive rewrite, collapsed epistemic/world-time axis, missing revision rationale or unsupported historical truth claim.

**Output.** Read-only historical-revision fidelity assessment linked to canonical revision and contradiction records.

**Failure and recovery.** If evidence cannot determine whether a change is retroactive or newly discovered, retain competing interpretations and request owner adjudication.

**Verification obligation.** The audit distinguishes what was true in the modeled world, what the system knew, what it accepted and what it later revised.

### AL636.07 — Forecast, hypothetical branch and future-validity temporal isolation assurance

**Purpose.** Verify that predictions, plans, hypothetical scenarios and future-effective claims are not confused with observations or present facts.

**Inputs.** AL-580/113 World Model forecasts and state branches; AL-443 context/hypothesis branches; AL-521 modality/time normalization; AL-600 dependency and revision projections.

**Operations.**
1. Resolve forecast issue time, target time/interval, horizon, model version, scenario assumptions and branch identity.
2. Distinguish observed/past state, current estimate, forecast, plan, intention, scheduled future event and hypothetical proposition.
3. Verify that forecast targets and future-effective intervals remain separate from observation/event times and current-state assertions.
4. Inspect branch-specific assumptions, shared evidence and branch merge restrictions for accidental cross-branch temporal leakage.
5. Compare a forecast with later observations only after aligning target interval, entity, context, measurement and model version; preserve the forecast as issued.
6. Report temporal/modality substitutions, branch leakage, horizon mismatch and unsupported claims that a forecast became an observed fact.

**Output.** Read-only forecast and branch temporal-separation report; no forecast is regenerated or mutated.

**Failure and recovery.** If target-time or branch assumptions are absent, keep the item classified as unresolved prediction/plan rather than observed fact.

**Verification obligation.** No future or hypothetical state is presented as current observation; issued forecasts remain historically immutable and evaluable against aligned outcomes.

### AL636.08 — Cross-owner temporal handoff, consumer and recovery assurance

**Purpose.** Verify that temporal meaning survives cross-owner snapshots, serialization, retrieval, reasoning, memory, recovery and user-facing explanations.

**Inputs.** AL-614/615/616/617 context snapshot, input binding, result handoff and recovery contracts; AL-597/608 semantic revision; AL-600 coordination; AL-588 learning evidence.

**Operations.**
1. Pin producer and consumer contract versions and exact source temporal fields at each handoff boundary.
2. Compare temporal role, interval, timezone/reference system, precision, uncertainty, validity and cutoff semantics before and after serialization or representation conversion.
3. Inspect retrieval, working-state, reasoning and result records for omitted time qualifiers or substitution of current time for source time.
4. Verify snapshots and recovery receipts preserve the exact temporal cutoff, source revision, event watermark and uncertainty state.
5. Inspect downstream learning, explanations and decisions for time-sensitive claims whose source validity expired or whose temporal scope was narrowed.
6. Produce a read-only end-to-end handoff trace with loss points, consumer acknowledgements, recovery gaps and exact owner-directed obligations.

**Output.** Cross-owner temporal semantic preservation trace and consumer coverage report.

**Failure and recovery.** If a consumer cannot preserve the temporal contract, mark its output time-unqualified or stale/indeterminate under the consumer owner's policy; do not repair its state.

**Verification obligation.** Temporal meaning is preserved or explicitly downgraded at every inspected handoff; no consumer silently upgrades temporal certainty or freshness.

## 6. Read-only output contract

An AL-636 assessment references, but never replaces, canonical owner records. Its output may contain:
- assessment ID, scope, query intent and exact world-time/system-time cutoffs;
- Cognitive Identity, owner, schema, interface and source revision references;
- temporal-role mappings and unresolved role bindings;
- interval endpoints, endpoint semantics, granularity and relation witnesses;
- clock source, timezone/reference system, calendar, precision and uncertainty bounds;
- provenance chronology links and ordering constraints;
- separately reconstructed world-as-of and system-known-as-of views;
- prior/current assertion versions and owner-native revision transitions;
- forecast issue/target times and branch identity;
- cross-owner handoff trace, consumer acknowledgements and recovery coverage;
- missing fields, non-comparable values, non-atomic snapshots and historical gaps;
- residual uncertainty, excluded scope, reviewer and owner-directed follow-up.

This output is a bounded assurance report, not a new persistent temporal ledger or authoritative timeline. Any durable correction, revision, conflict decision, World Model update, memory change or consumer repair must occur through the existing canonical owner and governance contract.

## 7. Maturity and prohibited interpretations

AL-636 is L1 documentary assurance only. A complete structural or document-level result does not prove that the runtime preserves temporal semantics. A successful reconstruction for one scope does not prove complete global history. An interval comparison does not establish physical truth. A timestamp with high precision does not establish clock accuracy. A bitemporal representation does not by itself guarantee correct historical semantics. Temporal consistency does not establish consciousness, understanding or AGI.

No runtime integration, database migration, schema change, temporal query engine, benchmark runner, clock correction, source mutation, belief revision, contradiction resolution, World Model update, memory mutation, learning operation, permission change or physical/digital action is authorized by this specification.

## 8. Research and standards basis

Research 228 provides bounded research support for interval semantics, provenance chronology, bitemporal history and evidence-based belief revision. Existing Research 188/200 and AL-443/521/600 remain canonical broader references; this stage does not replace them.


## 5.1. Temporal knowledge-use boundary assurance addendum

[AL-636-TUB-001](00AR-04_AL-AR04-636_TEMPORAL_KNOWLEDGE_USE_BOUNDARY_ASSURANCE.md) extends AL636.05 and AL636.08 with a narrowly scoped, read-only cross-owner assessment of the distinction among world-validity, system-known state, task-context availability, operation-level consumption, output support and decision consumption. It consumes AL-600 reconstruction, AL-614 context envelopes, AL-615 RIB/RIM and IUR, AL-130 trace, AL-144 execution/value lineage, AL-607 span attribution and AL-613 trajectory references. It creates no replacement temporal model, reconstruction engine, context envelope, input-binding manifest, provenance graph, claim registry or decision authority.

The companion EXP-636-TUB plan contains 64 prospective integration scenarios TUB-001…TUB-064, all NOT_STARTED. These supplement, but do not replace, the 32 core EXP-636 scenarios or the independent validation plans of AL-600/614/615/130/144/607/613.
