# Research 60 — Post-Recovery Stream Epoch Bridging, Event-Time Watermarks & Late Observation Reconciliation

**Research ID:** 60  
**Related architecture:** AL-AR04-361 — Post-Recovery Observation Epoch Bridging & Fresh-Evidence Reconciliation Audit  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Research question

After a cognitive runtime recovers, how can it establish that newly arriving observations are correctly related to the pre-failure observation history, rather than silently treating a new transport/session epoch as a continuation, losing buffered observations, duplicating replayed observations, or confusing event time with arrival/processing time?

The target is not a new perception system or stream processor. It is an audit of the boundary between restored cognitive state and the first post-recovery observations, across sensor/source epochs, sequence cursors, time domains, buffered data, late arrivals, watermarks and downstream model updates.

## 2. Source 1 — Apache Flink: Timely Stream Processing

**Apache Flink documentation.** *Timely Stream Processing.*  
https://nightlies.apache.org/flink/flink-docs-stable/docs/concepts/time/

The documentation distinguishes event time (when an event occurred according to the producing device), ingestion time (when the stream processor ingested it) and processing time (when an operator processed it). These clocks need not coincide. Event time can progress independently of processing time, particularly when buffered historical data is processed rapidly. Watermarks communicate a stream's estimate/claim of event-time progress; events arriving behind a watermark are late. The documentation explicitly notes that late events can occur in real systems and that no finite delay bound is universally guaranteed.

**Engineering transfer:** IThink must preserve event, acquisition/observation, ingestion and processing time as separate dimensions. A recovered runtime wall clock cannot be substituted for source event time. Watermarks are source- and contract-scoped progress evidence, not proof that no earlier observation can ever arrive. Late observations must remain representable and trigger controlled revision of affected downstream interpretations.

**Limit:** Flink's watermark contract belongs to its stream-processing model. AL-361 does not assume every sensor provides watermarks or that a Flink-style watermark can be manufactured for a source without evidence.

## 3. Source 2 — Apache Flink: Stateful Stream Processing

**Apache Flink documentation.** *Stateful Stream Processing.*  
https://nightlies.apache.org/flink/flink-docs-stable/docs/concepts/stateful-stream-processing/

Flink describes checkpointing as binding operator state to positions in each input stream. Recovery restores the state and replays records from the corresponding positions. The documentation emphasizes that checkpoint/state consistency and source replayability are prerequisites for the intended recovery semantics.

**Engineering transfer:** a cognitive stream consumer's restored state must be reconciled with each source's exact cursor/offset and replay capability. A valid cognitive snapshot without matching source positions cannot establish which observations were already reflected in the restored model. Source position, operator state, deduplication state and downstream effects must be examined as one lineage.

**Limit:** Flink's exactly-once semantics are scoped to a configured dataflow and source/sink guarantees. They cannot be generalized to arbitrary physical sensors, human reports, external systems or IThink as a whole.

## 4. Source 3 — Apache Flink: Fault Tolerance

**Apache Flink documentation.** *Fault Tolerance.*  
https://nightlies.apache.org/flink/flink-docs-stable/docs/learn-flink/fault_tolerance/

The documentation distinguishes at-most-once, at-least-once and exactly-once processing effects. It clarifies that "exactly once" concerns the effect of records on managed state, not necessarily that every record is physically processed only once. End-to-end exactly-once additionally requires replayable sources and transactional or idempotent sinks.

**Engineering transfer:** AL-361 must not infer that a sensor event was physically received once, that an event was processed once, and that its cognitive effect was committed once as equivalent facts. It must separately reconcile observation identity, processing attempts, model-update proposals, committed state transitions and downstream side effects. Duplicate delivery can be safe only where the relevant consumer's idempotency contract is established.

**Limit:** the documentation describes Flink's implementation and assumptions, not a general guarantee for distributed cognitive systems.

## 5. Source 4 — Apache Beam Programming Guide: Watermarks and Late Data

**Apache Beam documentation.** *Programming Guide — Watermarks and late data.*  
https://beam.apache.org/documentation/programming-guide/#watermarks-and-late-data

Beam explains the distinction between event time and processing time and the possibility that events arrive out of event-time order. A watermark estimates how far event-time completeness has progressed. Once a watermark has passed a window, an event belonging to that earlier window is late. Triggers allow early outputs and later updates, trading completeness, latency and cost.

**Engineering transfer:** post-recovery model updates may be provisional and revisable. A new observation can arrive after a prior event-time boundary was considered complete. The cognitive model must preserve revision lineage and distinguish initial interpretation, late-data correction and finality policy. No global, irreversible "history complete" assertion is permitted merely because a timeout elapsed.

**Limit:** Beam's windowing/triggers are data-processing abstractions. Their exact semantics must not be copied as a universal cognitive event model.

## 6. Synthesis: nine distinctions

1. **Event time ≠ acquisition time ≠ ingestion time ≠ processing time.** All must retain source clock domain and conversion evidence.
2. **Runtime epoch ≠ source epoch.** A process restart can occur without a sensor restart; a sensor can restart without a process restart.
3. **Transport sequence ≠ semantic observation identity.** Sequence numbers may reset, wrap, be reused or be scoped to a connection.
4. **Snapshot position ≠ source position.** Restored cognitive state is only reconcilable when its consumed-source frontier is known.
5. **Replayable source ≠ complete source.** A replay cursor does not prove that the source retained every observation or that acquisition had no gap.
6. **Watermark ≠ absolute no-more-events proof.** It is a contract-scoped progress assertion/estimate; late events remain possible under source-specific semantics.
7. **Received once ≠ processed once ≠ effect committed once.** These are separate lifecycle claims.
8. **First new observation ≠ continuity established.** Sensor identity, calibration, clock, coordinate frame, source epoch and gap evidence must be checked.
9. **Model updated ≠ old interpretation erased.** Late or corrected evidence creates a new revision with preserved provenance and affected downstream dependencies.

## 7. Engineering transfer to AL-361

AL-361 is a read-only audit of:
- recovery case and exact restored cognitive model revision;
- per-source identity, source epoch, transport/session epoch and sequence namespace;
- last acquired, last durably persisted, last ingested, last processed and last model-committed observation frontiers;
- buffered, in-flight, replayable, dropped and unavailable source intervals;
- event/acquisition/ingestion/processing/commit time and clock calibration;
- sensor calibration, firmware/configuration, coordinate frame, units and modality schema across restart;
- duplicate, gap, reordered, delayed and late observations;
- watermark provenance, source semantics, allowed lateness and correction policy;
- observation-to-event segmentation, belief revision and world-model update lineage;
- idempotency and effect boundaries for downstream consumers;
- first post-recovery observation qualification and bounded re-entry evidence.

It does not ingest observations, issue watermarks, control sensors, replay sources, mutate the World Model, revise beliefs or authorize actions.

## 8. Existing IThink owner reuse

AL-361 consumes:
- AL-091/092 — runtime epoch, recovery, transactional state and causal event reconciliation;
- AL-114 — sensor acquisition, qualification, source timing and raw observation provenance;
- AL-113 — situation state estimation and World Model synchronization;
- AL-147 — partially observable belief state, missing/late/conflicting observations;
- AL-149 — temporal event identity and distinct time dimensions;
- AL-150 / AL-272-54 — event segmentation, phase continuity and episodic updates;
- AL-172 — active information acquisition and observation policy;
- AL-187 — cognitive cycle runtime and reproducible execution contracts;
- AL-238 — partial temporal order and reconstruction under incomplete evidence;
- AL-333 — event assertion semantics and cross-owner evidence typing;
- AL-360 — post-recovery cognitive state reconstitution and consumer-specific re-entry.

AL-361 is a boundary assurance profile, not another sensor manager, temporal database, event segmenter, belief engine, world model or cognitive runtime.

## 9. Evidence boundary

The cited documentation supports separate event/ingestion/processing times, source-position/state checkpoint alignment, replay-based recovery, distinctions among processing guarantees, and watermarks/late-event handling. Transfer to heterogeneous cognitive and physical sensor streams is an engineering hypothesis requiring source-specific contract review and fixtures.

No IThink runtime tests, sensor experiments, benchmarks or independent validation were performed for this research synthesis.
