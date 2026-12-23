# AL-AR04-360 — Post-Recovery Cognitive State Reconstitution & Operational Re-entry Audit

**ID:** AL-AR04-360  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-359  
**Research:** 59  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Назначение

AL-360 — read-only cross-owner audit that determines whether a restored cognitive state is semantically coherent and eligible for a specified consumer operation after process restart, crash recovery, snapshot restore, storage migration or runtime succession.

It examines whether the recovered components can be interpreted together:
- Cognitive Identity and Runtime Epoch;
- Working State, active goals, intentions and commitments;
- episodic, semantic and procedural memory;
- context, conversation threads and active episodes;
- world model, entity identities, causal relations and uncertainty;
- skills, schemas, policies and permissions;
- event ledger, replay ranges and derived projections;
- runtime tasks, in-flight commands and external effects;
- learning, replay and consolidation queues.

**Главный вопрос:** не просто «сохранились ли записи?», а «восстановлено ли согласованное, причинно допустимое и семантически интерпретируемое состояние, пригодное для конкретной следующей операции?»

AL-360 does not execute recovery. It audits the evidence produced by canonical recovery and cognitive-state owners.

## 2. Existing architecture and non-duplication

Repository inspection reviewed AL-073/074, AL-091/092/093, AL-024, AL-113/147/149, AL-178/245, AL-272-50/57, AL-320, AL-334/335, AL-357/359, AL-272-90 through AL-272-99 and AL-273-00 through AL-273-05.

| Existing owner | Canonical responsibility | AL-360 boundary |
|---|---|---|
| AL-091 | Cognitive continuity, identity, snapshot, fencing, succession and external-effect reconciliation | Audits restored cognitive meaning and re-entry eligibility; does not perform succession |
| AL-092 | Transactional memory, event causality, cross-subsystem state consistency and recovery | Audits the resulting state across cognitive consumers; does not reconcile or repair |
| AL-073/074 | Cognitive runtime, typed long-term memory, provenance, retrieval and consolidation | Reads owner records; does not create another memory fabric |
| AL-024 / AL-272-57 | Working memory, attention, workspace and interruption/context restoration | Checks restored working-set validity; does not manage attention |
| AL-093 / AL-320 | Context inference, episodic segmentation and conversation continuity | Checks restored context/thread integrity; does not infer context |
| AL-113/147/149 | Situation state, partially observed world model and temporal event identity | Checks restored world-model semantics; does not estimate world state |
| AL-178/245/272-50 | Replay, consolidation, hierarchical memory and provenance | Checks replay/consolidation lineage; does not replay or consolidate |
| AL-334 | Cross-owner transition contracts and invariant dependency audit | Consumes invariant closure; does not redefine owner transitions |
| AL-335 | Version compatibility and consumer eligibility | Consumes compatibility findings; does not duplicate its compatibility engine |
| AL-272-90–AL-273-05 | Crash boundaries, receipts, snapshots, adversarial persistence and WAL evidence | Consumes storage/recovery evidence; does not verify SQLite crash protocol again |
| AL-357 | Cross-temporal intention persistence and return-to-pursuit | Checks restored intention state against lifecycle receipts |
| AL-359 | Goal-to-action semantic traceability | Checks recovered trace continuity; does not re-audit execution lineage |

**No new recovery executor, snapshot writer, checkpoint protocol, event store, replay engine, memory database, state repairer, lease issuer, authorization gate, runtime activation controller or global state machine is authorized.**

## 3. Архитектурный пробел

The repository already specifies:
- cognitive continuity and migration across runtime generations (AL-091);
- transactional and causal consistency across memory and events (AL-092);
- working/long-term memory and context restoration;
- low-level crash boundary and SQLite recovery evidence (AL-272-90–AL-273-05);
- transition invariant closure (AL-334);
- cross-domain version compatibility and consumer eligibility (AL-335).

However, those individual guarantees do not by themselves establish that the **assembled restored cognitive state** is semantically ready for a particular cognitive operation. A storage receipt may confirm a transaction while a context projection is stale; a snapshot may be valid while an event range is incomplete; a restored goal may be marked active while its intention was revoked; a world-model projection may reference a superseded entity identity; an index may lag its canonical memory; an in-flight external action may have an unknown result.

AL-360 audits this cross-layer composition at the re-entry boundary. It consumes AL-091/092 and recovery receipts rather than replacing them.

## 4. Research basis and engineering interpretation

Research 59 transfers four established ideas:
1. A distributed global snapshot must represent a consistent cut across component and communication-channel state; arbitrary local snapshots can omit in-flight messages.
2. Event-sourced state can be reconstructed by loading a snapshot and applying later events.
3. Materialized projections may be updated asynchronously and therefore lag the authoritative event stream.
4. Snapshots reduce reconstruction cost but do not replace the underlying event history.

Engineering implications:
- local storage integrity, global state consistency, event replay completeness, projection freshness, semantic compatibility and operational readiness are distinct verdict dimensions;
- a restored cognitive state is assessed relative to a specific consumer operation, not by one unqualified global READY flag;
- unknown external effects remain unknown; no recovery receipt authorizes replay or retry;
- derived caches/indexes never supersede canonical records.

## 5. Термины

- **Recovery case:** one bounded recovery/succession operation with pinned receipt, snapshot and source/target epochs.
- **Global cut:** compatible logical boundary across component states and in-flight communication/work.
- **Component snapshot:** owner-authored immutable snapshot or versioned state reference.
- **Replay range:** exact contiguous or explicitly segmented event interval applied after a snapshot.
- **Projection watermark:** highest source event/version incorporated into a derived view.
- **Cognitive reconstitution:** assembling owner-restored state into a semantically interpretable cross-owner view.
- **Operational re-entry:** eligibility of one specified consumer operation to resume under exact state, policy and authority constraints.
- **Semantic readiness:** state components are identity-, version-, time-, causal-, epistemic- and schema-compatible for the declared consumer.
- **Unknown effect:** external action result that cannot be established from authoritative evidence.
- **Resurrection:** stale or revoked state incorrectly restored as current/active.
- **Consumer scope:** exact operation and dependency set whose readiness is being assessed.

## 6. Input contract

Every AL-360 case pins:
1. Cognitive Identity and source/target Runtime Epoch.
2. Recovery operation ID, recovery receipt, immutable manifest and exact snapshot ID.
3. Storage/database identity, integrity evidence and recovery classification.
4. Participant manifest, component IDs/revisions/hashes and event descriptors.
5. Exact event sequence ranges, gaps, replay receipts and projection watermarks.
6. In-flight message, command, task, timer, dispatch and acknowledgement evidence.
7. Working State, goals, intentions, commitments, memory, context, world model and skill owner records.
8. Policy, schema, ontology, units, capability, approval, lease and fencing versions.
9. External effects, idempotency keys, acknowledgements and unresolved obligations.
10. Consumer purpose and exact required component dependency set.
11. Before/after canonical state hashes and read-only evidence.
12. Observation interval, clock assumptions, causal order and unavailable owner records.

Missing evidence remains UNKNOWN/INCOMPLETE; it is never fabricated from a summary or reconstructed by AL-360.

## 7. Formal reconstitution model

Let:
- (C) — canonical cognitive components;
- (S_c) — owner-authored component snapshots/revisions;
- (E) — event streams and replay ranges;
- (M) — in-flight messages, commands and tasks;
- (P) — derived projections, caches and indexes;
- (D) — dependency, causal and invariant relations;
- (V) — schema, policy, epoch and validity versions;
- (K) — consumer operation and its required component set.

The transient reconstitution graph is:

[
RG = (C cup S_c cup E cup M cup P, D, V)
]

For a consumer (k in K), readiness is not a single property of the whole system. It is a bounded assessment:

[
Ready(k) = CutValid land DependenciesComplete(k) land
VersionsCompatible(k) land CausalClosure(k) land
AuthorityValid(k) land EvidenceSufficient(k) land
UnknownsWithinPolicy(k)
]

This expression is an audit predicate, not an authorization or execution command. A READY verdict for one read-only consumer does not imply readiness for an external action or memory write.

## 8. Verdict dimensions

The receipt reports independent dimensions:
- **STORAGE_RECOVERY:** COMMIT_CONFIRMED / COMMIT_NOT_OBSERVED / COMMIT_PARTIAL_OR_CORRUPT / COMMIT_UNKNOWN, inherited from canonical recovery evidence.
- **GLOBAL_CUT:** CONSISTENT / INCONSISTENT / INCOMPLETE / UNKNOWN.
- **EVENT_REPLAY:** COMPLETE / PARTIAL / GAP / DUPLICATE / UNKNOWN.
- **PROJECTION_STATE:** CURRENT_TO_WATERMARK / LAGGING / STALE / REBUILDABLE / CORRUPT / UNKNOWN.
- **SEMANTIC_COMPATIBILITY:** COMPATIBLE / INCOMPATIBLE / PARTIAL / UNKNOWN.
- **COGNITIVE_LIFECYCLE:** CONTINUOUS / LEGITIMATELY_TRANSITIONED / RESURRECTED / MISSING / UNKNOWN.
- **AUTHORITY:** VALID_FOR_DECLARED_SCOPE / EXPIRED / REVOKED / FENCED / UNKNOWN; never grants authority.
- **EXTERNAL_EFFECTS:** RECONCILED / PARTIAL / UNKNOWN / CONFLICT.
- **CONSUMER_READINESS:** READY_FOR_DECLARED_READ_ONLY_SCOPE / BLOCKED / LIMITED / UNKNOWN.

No aggregate READY is issued if a required dimension is unknown or incompatible under the consumer contract.

## 9. Алгоритмы AL360.01–AL360.36

### AL360.01 — Pin recovery case and consumer scope

Bind Cognitive Identity, source and target Runtime Epoch, recovery operation, exact receipt/manifest, snapshot boundary, consumer purpose, audit time and read-only scope.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.02 — Collect canonical recovery evidence

Read AL-272-90–AL-273-05 recovery classifications, receipt, participant manifest, snapshot ID, exact database identity, integrity checks and provenance; do not infer missing evidence.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.03 — Resolve authority and epoch lineage

Verify CID, source/target epoch, fencing token, lease issuer, revocation and storage acknowledgement using AL-091 canonical authority records.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.04 — Build component inventory

Enumerate every component required by the declared consumer: working state, goals, intentions, commitments, memory stores, world model, context, skills, policies, event ledger, tasks, projections and external obligations.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.05 — Resolve canonical owner and version pins

For every component bind owner, immutable identity, exact revision, schema, policy, source, validity interval and consistency class.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.06 — Verify snapshot global cut

Check the recovery manifest's component boundaries, sequence IDs, causal dependencies, message/channel state and in-flight work; require common cut or explicit reconciliation.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.07 — Verify event-stream boundary coverage

Check first/last sequence, gaps, duplicate identities, ordering, parent references, retention holes and exact post-snapshot replay range.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.08 — Verify replay and projection lineage

Separate source journal, replayed aggregate, materialized projection, cache and search index; check replay receipt, projection watermark and lag.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.09 — Audit in-flight messages and commands

Reconcile sent-but-not-received messages, queued tasks, dispatches, acknowledgements, leases, timers, callbacks and commands crossing the recovery cut.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.10 — Reconstruct identity and runtime continuity

Compare restored CID, epoch, identity manifest, constitutional/policy versions, runtime capabilities and succession evidence with the pinned source.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.11 — Audit goal and intention restoration

Reconcile active, suspended, deferred, blocked, completed and failed goals with AL-078/357 and AL-359 lineage; do not reactivate by inference.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.12 — Audit commitment and obligation restoration

Verify internal/external commitments, owners, deadlines, recipients, unresolved obligations, authority scope and acknowledgement continuity.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.13 — Audit working-state restoration

Check active task, current step, intermediate results, protected items, focus, interruption marker, working-set pointers and eviction/recovery status.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.14 — Audit context and episode restoration

Verify conversation/thread identity, context hypotheses, episode boundaries, retrieval cues, temporal scope and cross-session continuity.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.15 — Audit episodic memory restoration

Check immutable episode identity, source event links, event/recorded time, causal parents, completeness, duplicate handling and uncertainty.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.16 — Audit semantic memory restoration

Check claim identities, provenance, epistemic status, validity interval, contradictions, dependency closure and revoked/deprecated claims.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.17 — Audit procedural memory and skill restoration

Verify skill versions, contracts, preconditions, capability evidence, dependency versions, permissions and disabled/revoked status.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.18 — Audit world-model restoration

Check entity identity, state time, coordinate frames, units, causal relations, prediction ledger, uncertainty, observation age and unresolved changes.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.19 — Audit policy and authority restoration

Check policy hash, access scope, approval, lease, fencing, key/certificate status and revocation evidence; recovery receipt is not an action authorization.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.20 — Audit execution and external-effect restoration

Reconcile tasks, attempts, idempotency keys, effects, acknowledgements and uncertain outcomes; prohibit inferred retry safety.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.21 — Check cross-owner causal closure

Validate every required causal predecessor and owner-published dependency; distinguish missing, delayed, concurrent and unknown edges.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.22 — Check semantic schema migration

Validate field mapping, units, ontology, entity IDs, status enums, null/unknown semantics, event meaning and transformation loss across schema versions.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.23 — Check version and consumer compatibility

Use AL-335 consumer-specific eligibility; ensure each consumer sees compatible owner versions and does not mix incompatible snapshots.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.24 — Check invariant dependency closure

Use AL-334 invariant and transition dependencies to find restored components whose required invariants or guard evidence are missing.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.25 — Reconcile conflicts without last-write-wins

Preserve conflicting branches and source records; route by assertion type, authority and provenance; do not resolve merely by timestamp or newer revision.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.26 — Detect stale or resurrected state

Find expired context, revoked authority, superseded claims, completed tasks restored as active, dropped goals resurrected and stale projection values.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.27 — Audit loss, duplication and partial restoration

Compare counts, IDs, hashes, relationships, sequence ranges, content coverage and accepted exceptions; keep missing/duplicate/partial states distinct.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.28 — Audit memory retrieval and index readiness

Verify indexes/caches are derivable from canonical memory, bind them to source watermarks and ensure stale indexes cannot override canonical records.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.29 — Audit attention and working-set re-entry

Check focus priority, interruption cue, protected working items, capacity and starvation; ensure restoration does not silently change goal priority.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.30 — Audit learning and consolidation queues

Verify replay/consolidation jobs, cursor positions, candidate provenance, no duplicate promotion, and separation of restored facts from new hypotheses.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.31 — Determine consumer-specific readiness

For each proposed consumer operation evaluate required component set, consistency class, owner availability, freshness, authority and uncertainty.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.32 — Determine blocked/unknown scope

Enumerate unavailable owners, unknown external effects, missing keys, incomplete replay, stale projections and unresolved causal dependencies; keep them blocking where required.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.33 — Build semantic reconstitution graph

Create a transient graph of component snapshots, event ranges, replay/projection edges, owner dependencies, causal messages, goals and operational obligations.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.34 — Compare pre-failure and restored state

Compare canonical identities, semantic relations, lifecycle states, epistemic statuses and outstanding obligations; distinguish legitimate transitions from loss or resurrection.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.35 — Verify non-mutation and authority separation

Compare before/after hashes; prove no owner writes, replay, repair, retry, lease issuance, gate release or external adapter call occurred.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

### AL360.36 — Issue bounded re-entry assurance receipt

Produce component-level findings, global-cut status, consumer-specific readiness, blockers, unknowns, owner routes, pinned evidence and explicit no-authority result.

**Выход:** read-only finding with exact component identities/revisions, evidence, uncertainty, consumer scope and canonical owner route.

## 10. Инварианты INV360-01–INV360-44

- **INV360-01:** AL-360 is a read-only semantic recovery-readiness audit; it is not a recovery executor, state repairer, snapshot writer, replay engine or runtime activation controller.
- **INV360-02:** AL-360 consumes canonical AL-091/092 continuity and state-consistency contracts and AL-272-90–AL-273-05 recovery evidence.
- **INV360-03:** Canonical owners retain authority over component state, lifecycle transitions, schemas, policies, permissions, replay and recovery operations.
- **INV360-04:** A valid database integrity check does not prove semantic coherence of restored cognitive state.
- **INV360-05:** Individually valid component snapshots do not prove a consistent global cognitive snapshot.
- **INV360-06:** Every component is bound to an exact canonical identity, owner, revision, schema and validity interval.
- **INV360-07:** Every event/replay range is bound to an exact source stream, sequence boundary and completeness evidence.
- **INV360-08:** Every derived projection is distinguished from its canonical source journal and source snapshot.
- **INV360-09:** Projection watermark and replay lag are explicit; readable projections are not assumed current.
- **INV360-10:** All in-flight messages, commands, tasks and callbacks crossing the recovery boundary are accounted for or marked unknown.
- **INV360-11:** Source and target Runtime Epochs and fencing tokens are explicitly verified.
- **INV360-12:** Recovery evidence never grants a new lease, write authority, action approval or external execution permission.
- **INV360-13:** Goal and intention states are restored from canonical lifecycle receipts, not inferred from memory summaries.
- **INV360-14:** Dropped, aborted, achieved and revoked states cannot be resurrected by stale snapshots without canonical successor evidence.
- **INV360-15:** Working State pointers must resolve to the exact retained objects and revisions they reference.
- **INV360-16:** Conversation/thread context and episodic boundaries retain their canonical identities and temporal scope.
- **INV360-17:** Episodic records preserve source events, causal parents, event time and recorded time.
- **INV360-18:** Semantic claims preserve provenance, epistemic status, validity intervals, contradictions and revocation lineage.
- **INV360-19:** Procedural records and skills are eligible only under current contracts, capabilities and permissions.
- **INV360-20:** World-model entities retain identity, units, coordinate frames, time scope and uncertainty.
- **INV360-21:** Policy, approval, key, certificate and authority status are checked independently of storage recovery success.
- **INV360-22:** Uncertain external effects remain UNKNOWN until reconciled by an authoritative source.
- **INV360-23:** Timeout, missing acknowledgement or absent local event is not proof that an external operation did not occur.
- **INV360-24:** Replay is bound to exact snapshot and event boundaries and is idempotency-checked by the canonical replay owner.
- **INV360-25:** Cross-owner causal predecessors and in-flight communication state are included in global consistency assessment.
- **INV360-26:** Schema transformation preserves entity identity, units, status semantics, null/unknown distinctions and provenance.
- **INV360-27:** Consumer eligibility is evaluated separately for each operation and exact dependency set.
- **INV360-28:** Invariant and transition dependencies are closed over restored components before readiness is reported.
- **INV360-29:** Conflicting records are preserved and routed; newer timestamps alone do not decide truth.
- **INV360-30:** Stale, revoked, deprecated and superseded state cannot be silently reactivated.
- **INV360-31:** Missing, duplicate, partial and corrupt records are separate findings and cannot be normalized away.
- **INV360-32:** Memory indexes and caches cannot override canonical memory records or exceed their source watermark.
- **INV360-33:** Restored attention and working-set priority cannot silently reprioritize or discard protected goals.
- **INV360-34:** Consolidation and learning queues retain cursor, provenance and idempotency; restored hypotheses remain hypotheses.
- **INV360-35:** Unknown or unavailable owner evidence remains visible and blocks only the consumer scopes whose contract requires it.
- **INV360-36:** Pre-failure and restored state comparisons distinguish legitimate post-cut events from data loss or resurrection.
- **INV360-37:** Audit projections are transient and cannot become a competing canonical state store.
- **INV360-38:** Before/after hashes establish that AL-360 itself did not mutate canonical owner state.
- **INV360-39:** AL-360 cannot trigger replay, repair, retry, compensation, command dispatch, lease issuance or gate release.
- **INV360-40:** Re-entry assurance is bounded by exact manifest, snapshot, event range, owners, schemas, consumer scope and observation time.
- **INV360-41:** Identical pinned inputs and owner receipts yield deterministic findings.
- **INV360-42:** Storage integrity, event replay completion, projection readiness and cognitive operational readiness are separate verdict dimensions.
- **INV360-43:** An operation may be eligible while another remains blocked; no single global READY label overrides consumer-specific constraints.
- **INV360-44:** All exceptions, exclusions, unknowns and unavailable records are enumerated with exact reasons.
- **INV360-45:** Successful recovery-readiness audit does not prove consciousness, subjective continuity or complete observation of the external world.

## 11. Десять временных read-only projections

### 1. RecoveryEvidenceProjection

exact recovery receipt, snapshot, participant/event manifest and four-valued recovery classification. Временная read-only projection; не canonical store.

### 2. RuntimeEpochAndAuthorityProjection

CID, source/target epochs, fencing tokens, leases, revocations and storage acknowledgements. Временная read-only projection; не canonical store.

### 3. ComponentSnapshotInventoryProjection

owner, identity, version, schema, hash, valid-time, consistency class and availability. Временная read-only projection; не canonical store.

### 4. GlobalCutAndInFlightWorkProjection

component cut, event/channel state, in-flight messages, commands, timers and task attempts. Временная read-only projection; не canonical store.

### 5. EventReplayAndProjectionLineageProjection

event ranges, replay receipts, projection watermarks, lag, caches and indexes. Временная read-only projection; не canonical store.

### 6. CognitiveLifecycleRestorationProjection

goals, intentions, commitments, tasks, context, episode and unresolved obligation states. Временная read-only projection; не canonical store.

### 7. MemoryAndWorldModelSemanticProjection

episodic/semantic/procedural memory, entity relations, uncertainty, units and causal model. Временная read-only projection; не canonical store.

### 8. PolicySkillAndConsumerEligibilityProjection

skill contracts, policy/authority status, schema compatibility and consumer-specific eligibility. Временная read-only projection; не canonical store.

### 9. ConflictLossAndResurrectionProjection

missing/duplicate/partial/corrupt/stale/revoked/resurrected records and unresolved conflicts. Временная read-only projection; не canonical store.

### 10. PostRecoveryReentryAssuranceReceipt

bounded per-consumer readiness, blockers, unknowns, owner routes and non-mutation proof. Временная read-only projection; не canonical store.

## 12. Cross-owner restoration matrix

| Cognitive layer | Canonical owners | Restoration question |
|---|---|---|
| Identity/runtime | AL-091, authority registry | Same CID? Correct epoch? Old writer fenced? |
| Goals/intentions | AL-078, AL-357 | Did lifecycle and commitment state survive without resurrection? |
| Execution/tasks | AL-028/029, AL-080, AL-359 | Are attempts, in-flight commands and action lineage reconciled? |
| Working memory | AL-024, AL-272-57 | Do active pointers and protected intermediate results still resolve? |
| Context/episodes | AL-093, AL-320 | Are thread identity, event boundaries and retrieval cues valid? |
| Episodic memory | AL-074, AL-092, AL-272-50 | Are source events and causal parents complete? |
| Semantic memory | AL-050/051/054/055/065/068 | Are claims, validity, contradictions and revocations current? |
| Procedural memory/skills | AL-073, AL-034, AL-071 | Are contracts and capabilities compatible with current runtime? |
| World model | AL-113/147/149, AL-101 | Are entities, time, units, uncertainty and causal relations coherent? |
| Attention/learning | AL-077, AL-178/245, AL-272-57 | Are priorities, replay cursors and consolidation candidates safe? |
| Policies/authority | AL-091, AL-080, AL-257, AL-335 | Are policy and authority current and scoped? |
| Storage/recovery | AL-272-90–AL-273-05 | What exactly is proven about commit, snapshot and event evidence? |

## 13. Re-entry and safety semantics

AL-360 can report that a particular read-only cognitive query is eligible while a state-changing operation remains blocked. It must not collapse all readiness into a single global flag.

Examples:
- a memory retrieval projection may be usable up to its verified watermark while the latest events remain unreplayed;
- an old conversation context may be available as historical evidence but not as the current active thread;
- a restored goal may be visible but remain suspended pending owner lifecycle evidence;
- a world model may be readable for historical analysis but not eligible for physical action if observation freshness or units are unresolved;
- an external action with unknown outcome must not be retried merely because local state restoration succeeded.

Only canonical owners and explicit authorization mechanisms can perform reactivation, replay, retry, repair, lease issuance or external operations.

## 14. Conflict, loss and resurrection handling

AL-360 distinguishes:
- missing component;
- missing event range;
- duplicate event identity;
- duplicate projection;
- partial transaction;
- stale projection;
- invalid schema transformation;
- conflicting owner revisions;
- revoked/expired policy or authority;
- stale active intention;
- resurrected terminal goal;
- unresolved external side effect;
- unavailable verifier;
- ambiguous causal order.

It preserves all source alternatives and routes each defect to its canonical owner. It does not choose the newest record as universally true, silently merge branches, repair pointers or rewrite lifecycle states.

## 15. Canonical owner routing

- **AL-091:** CID, runtime epoch, succession, fencing and snapshot authority.
- **AL-092:** event causality, transactional memory and cross-subsystem reconciliation.
- **AL-073/074:** runtime, memory stores, provenance, retrieval and consolidation.
- **AL-024 / AL-272-57:** working memory, attention and interruption restoration.
- **AL-093 / AL-320:** context, episode and dialogic thread continuity.
- **AL-113/147/149:** world model, partial observability and temporal identity.
- **AL-178/245/272-50:** replay, consolidation and memory reconstruction.
- **AL-334:** transition/invariant dependency declarations.
- **AL-335:** schema/version/context compatibility and consumer eligibility.
- **AL-272-90–AL-273-05:** crash, snapshot, receipt, WAL and recovery evidence.
- **AL-078/357:** goal and intention lifecycle.
- **AL-028/029/080/257/359:** tasks, decisions, action authorization, approval and execution lineage.

AL-360 routes findings; it cannot repair owner records or activate a runtime.

## 16. Output contract

Read-only Post-Recovery Cognitive Re-entry Assurance Receipt:
- Cognitive Identity, source/target epochs and recovery operation;
- exact recovery receipt, manifest, snapshot and global-cut evidence;
- component inventory with owner, identity, revision, schema, hash and validity;
- event ranges, replay coverage and projection watermarks;
- in-flight messages, commands, tasks and external effects;
- goal/intention/commitment and working-state continuity;
- context, episode, memory and world-model semantic status;
- skill, policy, authority and consumer compatibility;
- loss, duplicate, stale, revoked, conflict and resurrection findings;
- per-consumer readiness and blocked/limited/unknown scopes;
- canonical owner routes;
- before/after non-mutation proof;
- explicit `replay_authorized=false`, `repair_authorized=false`, `retry_authorized=false`, `lease_issuance_authorized=false`, `external_execution_authorized=false`.

## 17. Acceptance criteria

- Storage recovery and cognitive semantic readiness are separate verdict dimensions.
- Global snapshot cut accounts for component and in-flight communication state.
- Event replay ranges are exact and gaps remain explicit.
- Projections, caches and indexes are bound to canonical source watermarks.
- Runtime epoch and fencing evidence are verified.
- Goal, intention, task, context and memory lifecycle state cannot be resurrected by stale snapshots.
- Working-set pointers resolve to exact canonical objects and revisions.
- Episodic, semantic and procedural memory retain provenance and epistemic distinctions.
- World-model identity, time, units, causality and uncertainty are preserved.
- Policy, skill, capability and authority versions are consumer-compatible.
- External effects with unknown results remain unknown and are not retried.
- Cross-owner causal and invariant dependencies are closed or reported.
- Schema migration loss and semantic drift are explicit.
- Consumer readiness is scope-specific; no global readiness inference.
- Before/after hashes establish non-mutation.
- No replay, repair, retry, lease issuance, gate release or external operation is invoked.

## 18. EXP-273 — 84 scenarios

Полный набор T273-001–T273-084 находится в `docs/experiments/273_AL360_POST_RECOVERY_COGNITIVE_REENTRY_VALIDATION_PLAN.md`.

## 19. Maturity and implementation boundary

**L1 — current:** Research 59, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections and EXP-273 plan.

**L2 — before implementation:**
1. Owner review by AL-091/092, AL-073/074, AL-024/272-57, AL-093/320, AL-113/147/149, AL-178/245/272-50, AL-334/335, AL-272-90–AL-273-05, AL-078/357, AL-028/029/080/257/359.
2. Inspect real owner schemas, snapshot manifests, event ranges, projection watermarks and runtime epoch records.
3. Define consumer-specific required component sets and consistency classes.
4. Verify global-cut and in-flight-message evidence sources.
5. Map lifecycle resurrection and external-effect uncertainty.
6. Define semantic schema migration and unit/ontology validation.
7. Create fixtures for stale projection, incomplete replay, missing channel state, revoked authority, goal resurrection and context mismatch.
8. Implement only read-only adapters after owner approval.
9. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:** global cut, event coverage, projection freshness, semantic compatibility, lifecycle continuity, authority separation, unknown external effects, per-consumer readiness and non-mutation.

**L4:** production assurance only after owner review and independent validation. No universal claim of complete world observation or subjective continuity is implied.

## 20. Open questions

1. Which canonical owner publishes the authoritative global-cut proof across non-transactional cognitive stores?
2. Which owner declares in-flight message/channel state for each cross-owner interface?
3. Which consumers tolerate projection lag, and what exact watermark is acceptable?
4. Which schemas preserve entity identity and epistemic status across migration?
5. How are active goal/intention snapshots reconciled with lifecycle events committed after the snapshot?
6. Which source is authoritative for external effects when a local acknowledgement is missing?
7. How are restored world-model observations aged and invalidated by sensor downtime?
8. Which read-only cognitive consumers can operate under partial recovery?
9. How are learning/replay queues fenced from duplicate promotion after restart?
10. Which component dependencies are critical versus optional for each cognitive operation?

## 21. Итоговый архитектурный контракт

AL-360 отвечает на вопрос:

**«После сбоя или перезапуска мы действительно восстановили единое, причинно и семантически согласованное состояние мозга — или только прочитали набор отдельных сохранённых записей?»**

Принцип: восстановление данных, восстановление когнитивного смысла и разрешение продолжить конкретную операцию — три самостоятельных доказательных этапа.