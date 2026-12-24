# AL-636 — Temporal Semantics, Historical Truth and Point-in-Time Reconstruction Invariants and Projections

**Maturity:** L1 read-only assurance catalogue. These invariants are documentary obligations, not runtime conformance claims.
**Canonical boundaries:** AL-443 owns belief revision; AL-521 contradiction episodes; AL-538 memory lifecycle; AL-600 cross-owner revision coordination and temporal reconstruction; AL-595 temporal model; AL-113/580 World Model.

## 1. Invariants

### Temporal role identity and semantic binding

- **INV-636-001:** Every temporal value resolves to a canonical owner, declared semantic role, type, unit, reference system and schema version.
- **INV-636-002:** Valid time is distinct from event time, observation time, publication time, receipt/ingestion time and transaction/record time.
- **INV-636-003:** Epistemic acceptance time and revision time are distinct from the world-time interval to which a claim applies.
- **INV-636-004:** Decision time and decision effective time are separate whenever a decision is made before or after it takes effect.
- **INV-636-005:** Forecast issue time and forecast target time remain distinct; neither is substituted for observation time.
- **INV-636-006:** Retrieval time, assessment time and display time do not replace the source timestamp or the record's original temporal role.
- **INV-636-007:** Missing, unknown, unavailable, not supplied, not applicable, unobservable and not-yet-determined temporal values remain distinct owner-native states.
- **INV-636-008:** Field names, value formats, nearby timestamps or consumer convenience never authorize implicit temporal-role conversion.

### Interval topology, boundaries and granularity

- **INV-636-009:** Every interval preserves exact start/end values, endpoint inclusivity, precision, calendar and reference system.
- **INV-636-010:** Open and closed endpoints are not silently normalized to one convention.
- **INV-636-011:** Date-only, month-only, approximate and uncertain timestamps are not promoted to exact instants.
- **INV-636-012:** Before, after, meets, overlaps, starts, finishes, during, contains and equality relations are asserted only under declared interval semantics.
- **INV-636-013:** Temporal contradiction claims require a justified overlap of relevant valid-time intervals and compatible semantic scope.
- **INV-636-014:** Rounding, truncation, timezone conversion and serialization must not collapse distinct intervals or invent overlap.
- **INV-636-015:** Unbounded, unknown and not-yet-known interval endpoints remain explicit and are not replaced with the current time.
- **INV-636-016:** Interval comparison evidence includes the exact endpoint and boundary witnesses sufficient for independent reconstruction.

### Clock, timezone, calendar and temporal uncertainty

- **INV-636-017:** Every ordered timestamp comparison identifies clock source, synchronization basis, time zone/reference system and precision where available.
- **INV-636-018:** Original timestamp representation and offset remain recoverable after any authorized normalization.
- **INV-636-019:** Clock drift, synchronization uncertainty and sensor resolution are not conflated with timestamp formatting precision.
- **INV-636-020:** Ambiguous local times during daylight-saving transitions are not silently resolved to one instant.
- **INV-636-021:** Calendar conversion preserves source calendar identity and records any conversion assumptions.
- **INV-636-022:** Leap days, leap seconds, non-Gregorian calendars and time-scale differences are handled only within declared owner semantics.
- **INV-636-023:** Strict event ordering is not claimed when uncertainty intervals overlap or clocks are not comparable.
- **INV-636-024:** Estimated clock corrections remain distinguishable from measured synchronization evidence and unknown clock behavior.

### Event, observation, publication and ingestion chronology

- **INV-636-025:** Event occurrence time is distinct from observation/capture time and from the time an observer recorded its interpretation.
- **INV-636-026:** Source publication time is distinct from the event time described by the source.
- **INV-636-027:** Receipt/ingestion time is distinct from publication time and from canonical record commit/transaction time.
- **INV-636-028:** Provenance generation, use, derivation and invalidation events obey their owner-native chronology constraints.
- **INV-636-029:** Late-arriving evidence may describe an earlier event without being presented as evidence the system possessed earlier.
- **INV-636-030:** Backdated metadata, copied timestamps, re-ingestion and transport retries remain visible as separate provenance facts.
- **INV-636-031:** Correction and retraction events reference the exact prior source version and preserve the original record's creation/use history.
- **INV-636-032:** Every chronology statement identifies its temporal role, clock source and ordering evidence or explicitly states that ordering is indeterminate.

### Bitemporal history and point-in-time reconstruction

- **INV-636-033:** World-time query cutoff and system-known/transaction-time cutoff are explicit and independently version-pinned.
- **INV-636-034:** A world-as-of reconstruction answers which state applied in the modeled world at the selected valid time.
- **INV-636-035:** A system-known-as-of reconstruction answers which evidence, records and decisions were present by the selected record/epistemic cutoff.
- **INV-636-036:** Later corrections and late-arriving sources do not appear in an earlier system-known reconstruction unless their earlier availability is evidenced.
- **INV-636-037:** Retroactive corrections preserve both the corrected world-time interval and the later system time when the correction became known.
- **INV-636-038:** Historical snapshots bind exact owner revisions, event watermarks, query parameters and consistency guarantees.
- **INV-636-039:** Non-atomic owner snapshots and missing event history are reported as reconstruction gaps rather than silently reconciled.
- **INV-636-040:** AL-636 verifies the existing AL-600 as-of-world and as-known outputs against their respective cutoffs and owner source references; it does not produce replacement reconstructions.

### Historical truth, epistemic revision and retroactive correction

- **INV-636-041:** A prior accepted assertion remains historically addressable after supersession, retraction, qualification or refutation.
- **INV-636-042:** Historical world-time applicability is not inferred solely from the system's former acceptance of a claim.
- **INV-636-043:** Historical system belief is not rewritten merely because later evidence changes current epistemic status.
- **INV-636-044:** New evidence, source correction, retroactive fact correction, interpretation change, policy change and temporal expiry remain distinct change classes.
- **INV-636-045:** Superseded, retracted, refuted, qualified, disputed and expired states retain their owner-defined semantics and temporal scope.
- **INV-636-046:** Historical explanations distinguish what the system knew then from what later evidence established.
- **INV-636-047:** A later correct answer does not imply the earlier system had access to that evidence or was justified in claiming it.
- **INV-636-048:** Claims about past truth or past knowledge are bounded by source, clock, evidence, scope and reconstruction completeness.

### Forecast, hypothetical branch and future-validity isolation

- **INV-636-049:** Forecast issue time and target interval are both retained with the exact model/version and scenario assumptions.
- **INV-636-050:** Observed, estimated, forecast, planned, intended, scheduled and hypothetical states remain distinct modalities.
- **INV-636-051:** Future-effective facts are not presented as current observations before their effective interval begins.
- **INV-636-052:** Branch-specific temporal assumptions cannot leak into another branch without an explicit owner-governed merge.
- **INV-636-053:** Forecast evaluation aligns the target interval, entity, context, measurement, model version and observation evidence.
- **INV-636-054:** An issued forecast remains historically immutable when later observations confirm or disconfirm it.
- **INV-636-055:** Forecast horizon and target-time uncertainty are not hidden by a single nominal target timestamp.
- **INV-636-056:** Plans and intentions do not become historical events without execution/observation evidence from the canonical owners.

### Cross-owner temporal handoff, consumer and recovery

- **INV-636-057:** Every temporal handoff pins producer and consumer contract versions and exact source revisions.
- **INV-636-058:** Serialization and representation conversion preserve temporal role, interval boundaries, timezone, reference system and precision.
- **INV-636-059:** Temporal uncertainty and unknown states survive retrieval, working-state, reasoning and result handoffs.
- **INV-636-060:** Consumer display time or current runtime time never silently replaces the source's valid/event/record time.
- **INV-636-061:** Snapshot and recovery receipts preserve query cutoffs, source revisions, event watermarks and consistency guarantees.
- **INV-636-062:** Downstream learning and decisions retain the time scope and validity limits of the evidence they consume.
- **INV-636-063:** An expired or stale temporal claim is not upgraded to current merely because it was retrieved recently.
- **INV-636-064:** Any temporal meaning loss is explicitly downgraded and routed to the canonical consumer owner; assurance does not repair state.

## 2. Read-only projections

- **PROJ-636-001: Temporal role and owner binding.** Canonical owner, field/schema version, temporal role, type, unit, source reference system, explicit absence state, mapping path and semantic mismatch.

- **PROJ-636-002: Interval topology and boundary fidelity.** Start/end values, open/closed boundaries, precision/granularity, calendar, interval relation witness, overlap evidence, unbounded endpoints and non-comparability.

- **PROJ-636-003: Clock, timezone and temporal uncertainty.** Clock source, synchronization, drift/accuracy, timezone/offset, calendar/time scale, precision, uncertainty interval and ordering admissibility.

- **PROJ-636-004: Event and provenance chronology.** Event, observation, publication, receipt/ingestion, transaction/record and correction timestamps; source versions; provenance generation/use/derivation/invalidation order.

- **PROJ-636-005: Bitemporal point-in-time reconstruction.** World-time cutoff; system-known/transaction cutoff; exact owner snapshots; event watermarks; as-of-world result; as-known result; late arrivals; corrections; reconstruction coverage.

- **PROJ-636-006: Historical assertion and epistemic revision.** Prior assertion versions; valid interval; epistemic acceptance/revision time; owner-native transition; correction class; historical explanation; unresolved past-truth claims.

- **PROJ-636-007: Forecast and hypothetical temporal isolation.** Issue/target time, horizon, modality, model version, scenario branch, assumptions, future-effective intervals, later aligned observations and immutable forecast record.

- **PROJ-636-008: Cross-owner temporal handoff and recovery.** Producer/consumer contract versions, serialized temporal roles, snapshot cutoffs, event watermarks, retrieval/display semantics, recovery receipts, downstream use and downgrade obligations.

## 3. Interpretation constraints

1. These projections are temporary read-only assurance views over canonical owner records; they are not a temporal database, global timeline or durable event ledger.
2. A complete bitemporal representation does not prove that the represented fact is true; it only makes two temporal questions distinguishable.
3. A timestamp's formatting precision does not establish clock accuracy, synchronization or event-order certainty.
4. A temporal relation is only as strong as its endpoint semantics, granularity, clock comparability and uncertainty bounds.
5. A past assertion can be historically recorded without being historically true; a later correction can change current knowledge without changing when it was recorded.
6. AL-443, AL-521, AL-538 and AL-600 retain their respective revision, contradiction, memory and coordination authorities.
7. Forecast, plan, intention, scheduled event and hypothetical proposition never become observation merely because their target time has arrived.
8. A no-deviation result is limited to the exact owner versions, cutoffs, records, temporal roles, clock evidence and handoffs inspected.
9. AL-636 is read-only and cannot normalize canonical timestamps, correct clocks, revise claims, resolve conflicts, mutate the World Model, memory or downstream consumers.


## 4. Supplementary temporal knowledge-use boundary projections

The following 16 projections are defined by AL-636-TUB-001. They are read-only compositions of canonical owner references and do not create new stores:

- **PROJ-636-TUB-001: TemporalUseQueryScope.**
- **PROJ-636-TUB-002: DualCutoffBoundaryManifest.**
- **PROJ-636-TUB-003: ContextEnvelopeTemporalCompatibility.**
- **PROJ-636-TUB-004: OperationToInputRevisionBinding.**
- **PROJ-636-TUB-005: InputAvailabilityVersusConsumption.**
- **PROJ-636-TUB-006: PerInputTemporalApplicability.**
- **PROJ-636-TUB-007: TransformationTemporalScopeLineage.**
- **PROJ-636-TUB-008: OperationTimeEpistemicState.**
- **PROJ-636-TUB-009: MemoryAndIndexVisibilityAtCutoff.**
- **PROJ-636-TUB-010: OutputClauseToConsumedPremiseMapping.**
- **PROJ-636-TUB-011: DecisionKnowledgeAndAuthorityTimeline.**
- **PROJ-636-TUB-012: CrossCutoffFirstDivergence.**
- **PROJ-636-TUB-013: TemporalUseCompletenessVector.**
- **PROJ-636-TUB-014: OwnerCoverageAndMissingnessFrontier.**
- **PROJ-636-TUB-015: ReplayEligibilityForHistoricalUse.**
- **PROJ-636-TUB-016: TemporalKnowledgeUseBoundaryAssessment.**

The 72 TUB invariants are specified in `docs/architecture/00AR-04_AL-AR04-636_TEMPORAL_KNOWLEDGE_USE_BOUNDARY_ASSURANCE.md`. The 64 scenarios are specified in `docs/experiments/636_AL636_TEMPORAL_KNOWLEDGE_USE_BOUNDARY_VALIDATION_PLAN.md`; all remain NOT_STARTED.
