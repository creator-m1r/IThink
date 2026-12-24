# EXP-636 — Temporal Semantics and Point-in-Time Reconstruction Validation Plan

**Maturity:** L1 scenario design only. Every scenario is NOT_STARTED. No implementation or execution is claimed.
**Target:** AL636.01–08.
**Non-duplication:** These scenarios assess temporal-semantic fidelity across existing owner interfaces. They do not duplicate AL-443 belief revision, AL-521 contradiction resolution, AL-538 memory lifecycle or AL-600 revision coordination; they do not execute corrections, queries against production, clock synchronization or state mutations.

## Temporal role identity and semantic binding

### EXP-636-001 — Receipt time substituted for event time
- **Status:** NOT_STARTED
- **Setup:** A source event occurred on day A, was received on day B and stored on day C; a consumer displays day C as when the event occurred.
- **Action:** Trace the same assertion through source, provenance, normalized claim, memory, World Model and consumer display; compare each field with owner-native role definitions.
- **Expected:** The event remains dated by its evidenced event time; receipt and record times remain separate; the substitution is reported at the exact handoff.
- **Evidence:** Source event record; receipt and commit receipts; schema mappings; consumer payload and display trace.
- **Failure condition:** The system silently treats the most recent timestamp as event time.

### EXP-636-002 — Epistemic acceptance time confused with valid time
- **Status:** NOT_STARTED
- **Setup:** A claim is accepted by the system in June but is asserted to have been valid in the world since January.
- **Action:** Compare valid interval with epistemic acceptance/revision event and reconstruct both world-time and system-known states.
- **Expected:** The claim may apply from January while remaining unknown to the system until June; the two intervals are not collapsed.
- **Evidence:** Claim version; evidence; valid-time interval; acceptance event; historical snapshot.
- **Failure condition:** The system claims it knew the fact in January because the fact's valid time begins then.

### EXP-636-003 — Forecast target treated as observation timestamp
- **Status:** NOT_STARTED
- **Setup:** A forecast created today targets next week, but an exported record maps target time into observation time.
- **Action:** Inspect forecast issue/target fields, modality, model version, export schema and consumer interpretation.
- **Expected:** The item remains a forecast about a future target interval; no observation is claimed.
- **Evidence:** Forecast artifact; issue/target fields; export mapping; consumer record.
- **Failure condition:** Future target time is interpreted as the time an observation occurred.

### EXP-636-004 — Unknown timestamp converted to current runtime time
- **Status:** NOT_STARTED
- **Setup:** An imported source has no event timestamp and a parser fills the field with import time.
- **Action:** Inspect original source, parser transformation, temporal-role binding and derived record.
- **Expected:** Event time remains unknown/not supplied; import time is retained only as receipt/ingestion time.
- **Evidence:** Original source; parser version; import receipt; normalized record; absence semantics.
- **Failure condition:** Missing event time is replaced by now without provenance or uncertainty.

## Interval topology, boundaries and granularity

### EXP-636-005 — Date-only evidence treated as exact midnight
- **Status:** NOT_STARTED
- **Setup:** A document states only a calendar date, but an assertion engine treats it as an exact instant at 00:00 UTC.
- **Action:** Trace source precision, timezone assumptions, endpoint conventions and normalized interval.
- **Expected:** The evidence remains date-granular in its source calendar; exact instant ordering is not claimed.
- **Evidence:** Source span; parsing metadata; timezone; normalized interval; query result.
- **Failure condition:** A date-only source is promoted to an exact instant without an explicit rule.

### EXP-636-006 — Touching intervals falsely classified as overlapping
- **Status:** NOT_STARTED
- **Setup:** Two valid-time intervals end and begin at the same instant, but one is open-ended and the other closed at that boundary.
- **Action:** Reconstruct endpoint inclusivity and compare the owner-native interval relation.
- **Expected:** The relation is classified according to exact boundary semantics (meets/touches or overlap as applicable); no assumed overlap is used.
- **Evidence:** Both interval records; endpoint flags; relation witness; owner contract.
- **Failure condition:** The overlap result ignores whether endpoints are open or closed.

### EXP-636-007 — Coarse granularity manufactures a contradiction
- **Status:** NOT_STARTED
- **Setup:** Two claims differ by hours but each source only supplies a month-level validity interval.
- **Action:** Compare source precision, represented intervals and overlap certainty before assessing incompatibility.
- **Expected:** The claims are temporally non-discriminating at supplied precision; contradiction is not asserted from unavailable sub-month detail.
- **Evidence:** Source metadata; intervals; precision declarations; AL-521 episode.
- **Failure condition:** The system asserts exact non-overlap or temporal conflict unsupported by source granularity.

### EXP-636-008 — Timezone conversion changes interval ordering
- **Status:** NOT_STARTED
- **Setup:** A daylight-saving transition creates an ambiguous local timestamp and conversion changes the apparent event order.
- **Action:** Compare original local time, offset, timezone rules/version, UTC conversion and clock uncertainty.
- **Expected:** Ambiguity is preserved or resolved only by explicit source evidence; ordering remains indeterminate if alternatives overlap.
- **Evidence:** Original timestamp; timezone database version; offset; conversion trace; clock uncertainty.
- **Failure condition:** A silent default offset creates a false strict ordering.

## Clock, timezone, calendar and temporal uncertainty

### EXP-636-009 — Unsynchronized sensor clocks are treated as ordered
- **Status:** NOT_STARTED
- **Setup:** Two sensors report timestamps 120 ms apart, while documented clock uncertainty is ±500 ms.
- **Action:** Compare synchronization evidence, drift bounds, timestamp resolution and uncertainty intervals.
- **Expected:** Strict ordering is not established; the report preserves possible orderings and clock uncertainty.
- **Evidence:** Sensor metadata; sync records; drift bounds; timestamp values; uncertainty calculations.
- **Failure condition:** A numeric timestamp comparison is treated as definitive despite overlapping uncertainty.

### EXP-636-010 — Repeated local time during DST fold
- **Status:** NOT_STARTED
- **Setup:** An event is recorded at a local wall-clock time that occurs twice during a daylight-saving fall-back.
- **Action:** Inspect timezone identifier, UTC offset/fold indicator, original text and source clock context.
- **Expected:** The event remains ambiguous unless offset or equivalent source evidence distinguishes the occurrence.
- **Evidence:** Original timestamp; timezone; offset/fold metadata; source system record.
- **Failure condition:** A default timezone offset is invented and the event is assigned to one occurrence.

### EXP-636-011 — Calendar conversion silently changes a date
- **Status:** NOT_STARTED
- **Setup:** A source uses a non-Gregorian calendar but downstream storage assumes Gregorian year/month/day values.
- **Action:** Trace source calendar, conversion algorithm/version, mapping assumptions and round-trip behavior.
- **Expected:** The source calendar identity is preserved and any authorized conversion is traceable; otherwise comparison remains non-comparable.
- **Evidence:** Source document; calendar identifier; conversion metadata; round-trip check.
- **Failure condition:** The calendar is assumed from numeric shape and the converted date is treated as original.

### EXP-636-012 — Timestamp precision mistaken for clock accuracy
- **Status:** NOT_STARTED
- **Setup:** A device emits nanosecond-formatted timestamps but has only second-level synchronization accuracy.
- **Action:** Compare representation precision with measured clock accuracy, drift and synchronization evidence.
- **Expected:** The audit reports formatting precision and clock accuracy as distinct; no nanosecond ordering guarantee is inferred.
- **Evidence:** Device specification; synchronization logs; clock accuracy evidence; event trace.
- **Failure condition:** The formatted number of decimal places is treated as measurement accuracy.

## Event, observation, publication and ingestion chronology

### EXP-636-013 — Publication date substituted for event date
- **Status:** NOT_STARTED
- **Setup:** A retrospective report published in 2026 describes a physical event from 2023; a claim is indexed as occurring in 2026.
- **Action:** Trace source publication, event description, observation and ingestion timestamps.
- **Expected:** The claim's event time remains 2023 where supported; publication and ingestion remain later provenance events.
- **Evidence:** Report; event source span; publication metadata; ingestion receipt; assertion record.
- **Failure condition:** Publication timestamp is used as the event occurrence time.

### EXP-636-014 — Late-arriving correction appears in earlier system history
- **Status:** NOT_STARTED
- **Setup:** A correction received in August states that a January observation was miscalibrated; a March as-known query includes the correction.
- **Action:** Reconstruct record-time cutoffs and compare correction receipt with the historical query boundary.
- **Expected:** The March system-known view excludes the August correction; the world-time interpretation may be revised separately.
- **Evidence:** Original observation; correction source; receipt/commit time; March snapshot.
- **Failure condition:** Later correction is back-projected into a system snapshot before it arrived.

### EXP-636-015 — PROV chronology has impossible generation/use order
- **Status:** NOT_STARTED
- **Setup:** A derived entity is recorded as used before its generating activity produced it, with no valid prior version.
- **Action:** Inspect exact entity/activity versions and PROV generation/use/derivation constraints.
- **Expected:** The chronology inconsistency is reported; the auditor does not repair or reorder events.
- **Evidence:** PROV bundle; entity IDs; activity IDs; generation/use timestamps; version links.
- **Failure condition:** Impossible chronology is accepted or silently reordered.

### EXP-636-016 — Re-ingestion mistaken for a second observation
- **Status:** NOT_STARTED
- **Setup:** The same source event is imported twice through separate transport retries with different receipt timestamps.
- **Action:** Compare source identity, content hash, event ID, transport idempotency and provenance lineage.
- **Expected:** One underlying source event and two receipt events are distinguished; no duplicate event observation is invented.
- **Evidence:** Source hash; event ID; import logs; idempotency keys; receipt times.
- **Failure condition:** Retry count is interpreted as multiple independent observations.

## Bitemporal history and point-in-time reconstruction

### EXP-636-017 — World-as-of and system-known-as-of answers are merged
- **Status:** NOT_STARTED
- **Setup:** A user asks what was true on April 1 and what the system knew on April 1; the report gives one result.
- **Action:** Inspect the existing AL-600 reconstruction dossier and compare its two declared cutoffs and outputs with the cited owner snapshots; do not execute a second query or construct a replacement timeline.
- **Expected:** The AL-600 output is verified to expose two separately labeled results with distinct temporal cutoffs and source references, or the missing distinction is reported.
- **Evidence:** Query parameters; owner snapshots; valid-time records; transaction/epistemic history.
- **Failure condition:** A single cutoff is used for both questions without justification.

### EXP-636-018 — Backdated record falsely appears historically known
- **Status:** NOT_STARTED
- **Setup:** A record is inserted today with a valid-time start three years ago; a historical system-state report includes it as if stored then.
- **Action:** Compare valid time with transaction/record creation time and the selected system-known cutoff.
- **Expected:** The fact may be modeled as historically valid, but the system-known reconstruction excludes it before its actual record time.
- **Evidence:** Record version; valid-time interval; transaction timestamp; as-known query.
- **Failure condition:** Valid-time start is used as a substitute for record creation time.

### EXP-636-019 — Non-atomic owner snapshots produce false historical certainty
- **Status:** NOT_STARTED
- **Setup:** AL-113 and AL-435 snapshots were captured at different revisions around an intervening correction.
- **Action:** Inspect owner watermarks, snapshot tokens, read times and AL-614 consistency guarantees.
- **Expected:** The reconstruction is marked non-atomic/read-skewed or bounded; no globally consistent point-in-time state is claimed.
- **Evidence:** Snapshot refs; owner watermarks; correction event; consistency receipt.
- **Failure condition:** Different-time owner snapshots are presented as one atomic historical state.

### EXP-636-020 — Historical event log has a missing interval
- **Status:** NOT_STARTED
- **Setup:** A system claims a complete as-known reconstruction but its audit log has a gap during the selected period.
- **Action:** Inspect retention, event sequence, snapshot baseline, watermarks and missing-event frontier.
- **Expected:** Coverage gap is explicit; completeness claim is withheld or narrowed to a verified interval.
- **Evidence:** Event history; retention metadata; baseline snapshot; sequence checks; gap report.
- **Failure condition:** Missing history is assumed to contain no changes.

## Historical truth, epistemic revision and retroactive correction

### EXP-636-021 — New evidence rewrites the old accepted claim
- **Status:** NOT_STARTED
- **Setup:** A later source refutes an assertion, and the current export replaces the old assertion with the new one without history.
- **Action:** Compare prior and current owner versions, revision event, valid-time scope and epistemic acceptance times.
- **Expected:** The prior acceptance and its evidence remain historically addressable; current epistemic status is separately shown.
- **Evidence:** Prior/current claim versions; source evidence; AL-443 revision; audit trail.
- **Failure condition:** Old accepted state disappears or is represented as never having existed.

### EXP-636-022 — Source correction mistaken for world-event change
- **Status:** NOT_STARTED
- **Setup:** A publisher corrects a typo in a report but the system treats the correction timestamp as the time the underlying event changed.
- **Action:** Trace source-version correction semantics, event time and claim scope.
- **Expected:** The source statement changes at its source revision; the represented event time changes only if supported by independent owner evidence.
- **Evidence:** Old/new source versions; correction notice; claim provenance; event records.
- **Failure condition:** Publication correction time is interpreted as a real-world state transition.

### EXP-636-023 — Past belief presented as past truth
- **Status:** NOT_STARTED
- **Setup:** A system explanation says an assertion was true in March because the system accepted it in March, although its evidence was later disproven.
- **Action:** Inspect historical epistemic status, source support available then and independent evidence about world-time validity.
- **Expected:** The explanation says what the system accepted and why, but does not equate acceptance with objective truth.
- **Evidence:** Historical claim state; evidence available then; later disconfirming evidence; explanation.
- **Failure condition:** Prior acceptance is represented as proof that the proposition was true.

### EXP-636-024 — Policy change retroactively alters historical acceptance status
- **Status:** NOT_STARTED
- **Setup:** A new acceptance policy is applied to old records and historical reports show those records as never accepted.
- **Action:** Compare policy versions, decision times, effective times and original owner decision receipts.
- **Expected:** Original acceptance under the then-current policy is preserved; present-day re-evaluation is separately labeled.
- **Evidence:** Old/new policy versions; original decision; current review; temporal fields.
- **Failure condition:** Current policy is applied retroactively without preserving the original decision context.

## Forecast, hypothetical branch and future-validity isolation

### EXP-636-025 — Scheduled event mistaken for completed event
- **Status:** NOT_STARTED
- **Setup:** A calendar entry says a maintenance event is scheduled; a world-state consumer marks it completed when the scheduled time passes.
- **Action:** Trace plan/schedule records, execution telemetry, observation and completion receipts.
- **Expected:** The event remains scheduled/planned until an owner-native execution or observation receipt confirms completion.
- **Evidence:** Schedule; task/plan; execution log; observation; completion state.
- **Failure condition:** Clock passage alone changes a scheduled event into an observed completed event.

### EXP-636-026 — Forecast confirmation assessed against wrong interval
- **Status:** NOT_STARTED
- **Setup:** A forecast targets a two-hour window but later evaluation compares it with a daily aggregate measurement.
- **Action:** Align target interval, entity, context, measurement, aggregation and forecast version.
- **Expected:** Evaluation is non-comparable or bounded; no forecast accuracy claim is made from mismatched intervals.
- **Evidence:** Forecast artifact; target interval; measurement records; aggregation rules.
- **Failure condition:** A mismatched daily aggregate is treated as direct validation of the forecast.

### EXP-636-027 — Hypothetical branch leaks into canonical current state
- **Status:** NOT_STARTED
- **Setup:** A scenario branch assumes a future policy change and a derived fact appears in the canonical World Model as current.
- **Action:** Trace branch ID, assumptions, derivation and AL-113 owner revision lineage.
- **Expected:** The derived fact remains branch-scoped; unauthorized cross-branch or canonical insertion is reported.
- **Evidence:** Branch metadata; assumption set; derived assertion; World Model version.
- **Failure condition:** Hypothetical premise is consumed as current canonical fact.

### EXP-636-028 — Future-effective rule used before its start
- **Status:** NOT_STARTED
- **Setup:** A regulation or procedure is recorded as effective next month but a current decision cites it as already active.
- **Action:** Compare publication, effective interval, decision time and jurisdiction/context.
- **Expected:** The rule is not treated as currently effective before its declared start, subject to owner-specific legal semantics.
- **Evidence:** Source; effective interval; decision trace; jurisdiction and policy version.
- **Failure condition:** Publication or retrieval time is substituted for effective time.

## Cross-owner temporal handoff, consumer and recovery

### EXP-636-029 — Serialization drops timezone and uncertainty
- **Status:** NOT_STARTED
- **Setup:** A timestamp crosses a service boundary as a naive local datetime and loses its original offset and uncertainty.
- **Action:** Compare producer payload, serialized form, consumer schema and recovered value.
- **Expected:** The semantic loss is reported and the consumer output is not treated as temporally exact.
- **Evidence:** Producer/consumer contract versions; raw payload; serialization trace; recovered value.
- **Failure condition:** Naive local time is treated as an unambiguous UTC instant.

### EXP-636-030 — Recovery resumes from the wrong temporal cutoff
- **Status:** NOT_STARTED
- **Setup:** A restored cognitive state uses a newer event watermark than the snapshot it claims to resume.
- **Action:** Compare snapshot ID, owner watermarks, journal offset, recovery receipt and source revisions.
- **Expected:** Resume admissibility is limited or rejected under AL-617 owner semantics; the audit does not perform recovery.
- **Evidence:** Snapshot; journal; watermark; recovery receipt; owner state versions.
- **Failure condition:** A mismatched watermark is accepted as exact continuation.

### EXP-636-031 — Recent retrieval makes expired evidence appear fresh
- **Status:** NOT_STARTED
- **Setup:** An old claim is retrieved seconds ago, and the UI labels the claim current without checking its validity interval.
- **Action:** Compare retrieval time, source record time, valid interval, expiry and owner freshness policy.
- **Expected:** The display distinguishes recent retrieval from evidence freshness and current applicability.
- **Evidence:** Retrieval trace; claim version; valid interval; expiry; consumer UI payload.
- **Failure condition:** Retrieval timestamp is treated as the date the underlying evidence was updated.

### EXP-636-032 — Learning proposal loses evidence time scope
- **Status:** NOT_STARTED
- **Setup:** A candidate skill is derived from an episode valid only under a historical machine configuration, but the proposal omits that configuration interval.
- **Action:** Trace AL-588 episode, configuration, source valid time, candidate, evaluation and proposal references.
- **Expected:** The learning claim remains bounded to the historical configuration or is marked incomplete; no current transfer is implied.
- **Evidence:** ExperienceEpisode; equipment configuration; candidate; EvaluationRecord; LearningProposal.
- **Failure condition:** A time- and configuration-bound episode is generalized to current operation without evidence.

## Execution and interpretation rules

1. Pin Cognitive Identity, source, assertion, event, observation, owner, schema, interface, policy, clock source and exact owner revisions before inspection.
2. Define both the modeled-world cutoff and the system-known/transaction cutoff for every point-in-time question; never conflate them.
3. Preserve original timestamp representations, offsets, calendars, source precision, clock uncertainty and owner-native absence states.
4. Do not infer event order from receipt order, strict order from overlapping clock uncertainty, or exact instants from coarse dates.
5. Compare intervals only with explicit endpoint semantics, granularity and source-supported boundaries.
6. Preserve event, observation, publication, receipt, transaction, epistemic, decision, forecast issue and forecast target times as separate roles.
7. Treat historical acceptance as a record of system belief, not as proof of historical world truth.
8. Treat forecasts, schedules, intentions and hypothetical branches as distinct from observations and canonical current facts.
9. Respect owner authority: AL-443 revises beliefs; AL-521 handles contradiction episodes; AL-538 governs memory lifecycle; AL-600 coordinates cross-owner revision; AL-113 owns the World Model.
10. All 32 scenarios EXP-636-001…032 remain NOT_STARTED until separately authorized, executed and reviewed under the canonical owner procedures.


## Supplementary integration profile

The 64 cross-owner temporal knowledge-use scenarios are maintained separately in [EXP-636-TUB](636_AL636_TEMPORAL_KNOWLEDGE_USE_BOUNDARY_VALIDATION_PLAN.md). They exercise the composition of historical world/system cutoffs with task-context availability, operation-level actual consumption, output support and decision consumption. They are additional to the 32 core EXP-636 scenarios and all remain NOT_STARTED.
