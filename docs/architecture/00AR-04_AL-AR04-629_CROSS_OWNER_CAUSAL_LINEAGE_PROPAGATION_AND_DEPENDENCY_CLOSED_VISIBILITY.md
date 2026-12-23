# AL-AR04-629 — Cross-Owner Causal Lineage Propagation and Dependency-Closed Visibility

**Status:** L1 documentary architecture and read-only cross-owner causal protocol contract.  
**Parent:** AL-AR04-628 — Canonical Snapshot Guarantee Conformance and Drift Assurance.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one unified mind, one Working State, one canonical World Model and canonical state owners.

## 1. Repository audit and exact architectural gap

The broad topic "causal consistency and dependency tracking" is already substantially represented and MUST NOT be recreated:

- **AL-130 and AL-050/182/183:** canonical event, trace, provenance, causal/derivation lineage and integrity records. They preserve what happened and how records are related; they are not a second store-consistency protocol.
- **AL-610:** interoperability of AL-520's Evidence Dependency Graph and AL-566's Evidence Independence Graph. It preserves evidence-dependence semantics across scientific evidence owners; it is not a general operation-causality propagation protocol.
- **AL-614:** task-scoped cross-owner context snapshot consistency, read-skew analysis, dependency closure and CCE/CCA/CAS. It assesses one assembled cognitive input at a declared cutoff; it does not define general causal context propagation through every synchronous/asynchronous operation chain.
- **AL-615:** exact reasoning-input binding and actual use of a context envelope. It records what a reasoning operation consumed; it does not require arbitrary upstream owners and downstream workers to propagate operation causality.
- **AL-627:** cross-owner publication and recovery for one logical epistemic revision transaction, including participant ordering, notification, visibility and overlapping revisions. Its transaction protocol is not the universal contract for ordinary cross-owner reads, writes, callbacks, queues, derived views and tool handoffs.
- **AL-628:** conformance of each canonical owner's declared snapshot guarantee against its exact implementation/configuration and operation histories. It assesses owner-local guarantees; it does not compose operation ancestry across owner boundaries.

**Accepted gap:** ordinary cognitive work crosses canonical owners. One owner reads a state, another derives a result, a third stores an update, and later consumers observe the result through a replica, cache, index, asynchronous queue, external tool or restarted worker. The destination operation may causally depend on a source operation even though the stores have independent versions, APIs, clocks, transaction capabilities and replication behavior.

A local guarantee can be valid while the end-to-end workflow violates causality. For example, an operation reads an approved evidence revision from one owner, derives a model update in another, and publishes that update to a third owner before the evidence revision is visible there. Each local store can truthfully report its own current version; the downstream consumer nevertheless sees the dependent result without its required predecessor. Correlation IDs, trace spans, timestamps, queue order, matching entity names and local sequence numbers do not by themselves prove the required happens-before relation.

AL-629 defines the missing **cross-owner causal lineage propagation and dependency-closed visibility contract**. It specifies how a causal frontier is captured, joined, propagated through synchronous and asynchronous boundaries, bound to exact owner versions, checked before dependent effects become visible, and reconciled across complete operation paths. It is an assessment and interface specification only; it does not implement middleware, an event broker, global sequencer, causal graph database or read gate.

## 2. Distinction from adjacent stages

| Stage | Assessment unit | Canonical question | Boundary |
|---|---|---|---|
| AL-610 | Evidence-generating study/result relationships | Are evidence dependence and independence relationships preserved across scientific evidence owners? | Does not track ordinary operation causality. |
| AL-614 | One task/cycle context assembly | Is this particular multi-owner context causally closed and coherent at its declared cutoff? | Does not propagate context through all operation descendants. |
| AL-615 | One reasoning operation | What exact context and owner revisions did reasoning actually consume? | Does not enforce upstream-to-downstream propagation. |
| AL-627 | One logical epistemic revision transaction | Can revision publication/recovery be reconciled across required owners? | Does not govern every ordinary operation chain. |
| AL-628 | One owner implementation/interface guarantee profile | Does this owner conform to its declared local snapshot guarantee? | Does not prove end-to-end causal closure across multiple owners. |
| **AL-629** | One causal operation lineage and its descendant visibility path | Did every required causal dependency survive each owner boundary and become visible before its dependent descendant? | Does not own canonical state, event history, context assembly or transaction publication. |

The distinction is not that AL-629 creates another dependency graph. It uses exact owner-native operation, version and provenance references from AL-050/130/145/182/183. AL-610's scientific evidence dependence remains a different relation type. Its unique responsibility is the **protocol semantics connecting operation lineage to visibility obligations across independently owned systems**.

## 3. Causal semantics

A causal relation is not inferred from similarity, timestamp proximity or transport order. Accepted sources of causal order are:
1. program order within one execution/session;
2. reads-from relation where a read returns a specific write/version;
3. message-send to corresponding message-receive and descendant execution;
4. explicit owner-declared prerequisite/dependency relation;
5. transaction order where the owner contract establishes it;
6. spawn/join or equivalent parent/child execution relation;
7. externally witnessed causal relation with exact source and receipt evidence;
8. transitive closure of already accepted causal relations.

A causal context may contain several incomparable branches. Joining branches preserves dependencies but does not impose arbitrary total order. Wall-clock time, local owner counters, queue order, trace span parentage or shared entity reference cannot create a causal edge unless the canonical operation contract establishes the relation.

**Causality ≠ provenance.** Provenance records origin, derivation and custody. Some provenance edges are causal; others are descriptive, evidentiary or administrative. A source citation does not prove that the cited state was read by an operation. Conversely, an operation may causally depend on a state without that state being sufficient evidence for the resulting claim.

**Causality ≠ consistency.** A lineage can be complete while a target owner violates its declared visibility guarantee. A target owner can be locally linearizable while a cross-owner descendant omits an external predecessor. AL-628 assesses local guarantees; AL-629 assesses their use in an end-to-end causal path.

**Causality ≠ atomicity.** Dependency closure does not make several owner writes atomic. AL-627 retains revision transaction semantics. Causally visible updates may still be partially published or non-atomic if the owner contract permits that state.

## 4. Canonical data references and contracts

AL-629 defines read-only contract shapes, not a new persistent database. Exact payloads and operation records remain owned by canonical systems.

- **CCPC — Cross-Owner Causal Propagation Contract:** (scope_ref, source_owner_ref, source_operation_ref, target_owner_set, operation_family, required_causal_properties, allowed_degradation, version, validity).
- **SCC — Source Causal Context:** (origin_operation_ref, session_ref, direct_predecessor_refs, observed_read_versions, owner_frontier_refs, explicit_prerequisite_refs, provenance_refs, completeness, revision).
- **CCJR — Causal Context Join Record:** (join_operation_ref, incoming_context_refs, joined_frontier, branch_statuses, unresolved_predecessors, join_semantics, revision).
- **CVB — Causal Version Binding:** (owner_ref, object_ref, operation_ref, read_from_version, written_version, owner_sequence_ref, schema_ref, snapshot_guarantee_profile_ref, evidence_refs).
- **DCVA — Dependency-Closed Visibility Assessment:** (target_operation_ref, required_predecessors, predecessor_visibility_receipts, target_owner_capability_ref, decision, missing_frontier, validity).
- **CCVR — Cross-Owner Causal Visibility Receipt:** (path_ref, source_context_ref, direct_edges, closure_ref, owner_version_bindings, handoff_receipts, visibility_assessments, unresolved_frontier, conclusion_ceiling, revision).

These are interface/assessment records or references only. They are not new canonical event, transaction, context or provenance records.

## 5. End-to-end causal propagation algorithm

1. Resolve the exact initiating operation and canonical source owner.
2. Capture only causal predecessors the source operation actually observed or was explicitly required to depend on.
3. Bind each predecessor to exact owner-native object and version references.
4. Validate direct causal edge semantics and provenance.
5. Compute transitive closure from accepted direct edges or an owner-qualified closure receipt.
6. On fan-in, join every required branch while preserving concurrency and unresolved branches.
7. Propagate context over synchronous calls, asynchronous messages, retries, process restarts, human/external handoffs, batches and derived views.
8. Require each receiver to acknowledge context acceptance, partial support or unsupported semantics.
9. Before exposing a dependent write/result/view, check mandatory predecessor visibility against the target owner's exact capability and version contract.
10. Preserve blocked, deferred or partial outcomes when a predecessor is unavailable; never convert timeout into success.
11. Reconcile all required recipients and descendant paths; distinguish transport receipt from semantic application and visibility.
12. Detect regressions, missing metadata, expired context, invalid cycles and version drift.
13. Publish a versioned CCVR to canonical consumers without modifying their records.
14. Reassess after owner implementation, configuration, schema, routing, retention or causal contract changes.

## 6. Visibility and degradation semantics

- **CAUSALLY_CLOSED_VISIBLE:** all required predecessors are evidenced visible along the assessed path.
- **CAUSALLY_CLOSED_WITH_RESTRICTIONS:** only a narrower owner/path/session/failure scope is supported.
- **PROPAGATION_PENDING:** context was sent but a required receiver has not semantically accepted it.
- **PREDECESSOR_NOT_VISIBLE:** a required predecessor is not yet visible at the target.
- **PROPAGATION_INCOMPLETE:** one or more required hops/recipients lack adequate receipts.
- **CAUSALITY_UNKNOWN:** required ancestry cannot be reconstructed or authenticated.
- **CONCURRENT:** branches are valid but unordered; no total-order claim is made.
- **CONFLICTED:** owner histories or causal metadata materially disagree.
- **STALE / EXPIRED:** context or capability evidence is no longer valid.
- **VIOLATION_OBSERVED:** an in-scope dependent effect became visible without a mandatory predecessor.
- **BLOCKED / DEFERRED / PARTIAL:** liveness or policy prevents full causal visibility; no success is implied.

These are not confidence scores and do not authorize actions. A transport ACK is not semantic application; semantic application is not replica visibility; replica visibility is not proof of truth or evidence sufficiency.

## 7. Canonical ownership and boundaries

- **AL-050, AL-130, AL-145, AL-182 and AL-183:** canonical event, trace, provenance, causal/derivation lineage and integrity records. AL-629 references their records; it creates no parallel graph or event ledger.
- **AL-610:** interoperability of AL-520's Evidence Dependency Graph and AL-566's Evidence Independence Graph. Those are evidence-generation dependencies and independence relations; AL-629 does not reinterpret them as runtime operation-causality edges. An operation's reads-from or message dependency requires its own exact operation/version evidence.
- **AL-614:** task-scoped CCE/CCA/CAS and causal closure; consumes CCVR as evidence for one context assembly.
- **AL-615:** exact reasoning input binding and actual consumption; consumes exact CCVR and owner versions.
- **AL-627:** revision transaction publication, participant ordering and recovery. AL-629 references transaction lineage when an operation is part of a revision.
- **AL-628:** owner-local snapshot guarantee conformance and drift; AL-629 cannot claim a path stronger than relevant owner profiles.
- **AL-602:** canonical verification receipt semantics.
- **AL-086/087:** external audit and integrated assurance case.
- **AL-538:** memory retention, deletion and accessibility.
- **AL-568:** retrieval and index freshness; AL-629 only records causal validity of derived views.
- **AL-420:** workflow sequencing and resumption; it does not become causal middleware or a queue.

## 8. Required failure semantics

| Condition | Required result |
|---|---|
| Trace/span ID exists but no causal edge evidence | CORRELATION_ONLY / CAUSALITY_UNKNOWN |
| Timestamp order is the only evidence | CAUSAL_ORDER_UNPROVEN |
| Read-from source version is absent | SOURCE_VERSION_UNBOUND |
| Required branch missing at fan-in | JOIN_INCOMPLETE |
| Queue delivery ACK but no context acceptance | PROPAGATION_PENDING |
| Context accepted but predecessor not visible | PREDECESSOR_NOT_VISIBLE |
| Retry reuses key with different digest | IDEMPOTENCY_COLLISION |
| One fan-out recipient is missing | PROPAGATION_INCOMPLETE |
| Cache/index hides a required predecessor | DERIVED_VIEW_UNVERIFIABLE |
| Context expires or source is inaccessible | STALE / RECONSTRUCTION_LIMITED |
| Owner profile is stale or only declared | CAPABILITY_UNKNOWN / DECLARED_ONLY |
| Dependent result is exposed before predecessor | VIOLATION_OBSERVED |
| Independent branches have no ordering edge | CONCURRENT, not forced into total order |
| Owner histories contradict | CONFLICTED |
| Deadline expires before predecessor appears | DEFERRED/BLOCKED, never PASS |

## 9. Twenty-seven detailed procedures

### AL629.01 — Declare causal propagation scope

**Purpose:** Identify the exact operation family and owner path requiring causal preservation.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Bind initiating operation, source and target owners, API scope, synchronous/asynchronous boundaries, required causal properties, failure assumptions and permitted degradation. Distinguish ordinary operation flow from AL-627 revision transactions and AL-614 task-context assembly. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Cross-Owner Causal Propagation Contract (CCPC). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Ambiguous scope yields SCOPE_UNRESOLVED. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Every later claim is bounded to the exact operation family and owner path. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.02 — Resolve canonical operation identities

**Purpose:** Prevent edges from attaching to similarly named noncanonical operations.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Resolve owner IDs, object IDs, operation IDs, interface versions, producer/consumer roles, process/session identity, deployment route and exact API method. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Canonical Operation Identity Binding (COIB). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing canonical identity yields IDENTITY_UNRESOLVED. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Every dependency references exact canonical operation and owner identities. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.03 — Define causal event classes

**Purpose:** Separate genuine happens-before relations from correlation and semantic association.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Classify program order, reads-from, write-depends-on, message-send/receive, explicit prerequisite, transaction order, spawn/join and externally witnessed causal relations. Distinguish concurrent, temporal, provenance and business-reference relations. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Event Semantics Profile (CESP). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Unknown relation remains UNCLASSIFIED and cannot satisfy a mandatory dependency. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Every causal relation has a typed origin and admissible evidence. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.04 — Capture source causal context

**Purpose:** Freeze predecessors actually observed or explicitly required by the source operation.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Collect owner-native operation/version refs, read-from receipts, session frontier, parent context, explicit prerequisites and provenance. Separate observed dependencies from inferred candidates and unobserved background state. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Source Causal Context (SCC). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing frontier yields CONTEXT_INCOMPLETE. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** The source context never claims dependencies the source did not observe or declare. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.05 — Derive transitive causal closure

**Purpose:** Represent required causal ancestors without confusing transitive implication with direct edges.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Compute closure only from authenticated direct edges or owner-qualified summaries. Retain direct-edge evidence; distinguish minimal frontier from full audit lineage; validate cycles, missing ancestors and conflicting parentage. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Dependency Closure Assessment (CDCA). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing ancestor or unsupported summary yields CLOSURE_INCOMPLETE. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Every claimed predecessor is reachable through evidence-backed causal edges. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.06 — Join causal contexts at fan-in

**Purpose:** Preserve dependencies when parallel branches converge.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Join required frontiers while preserving branch identities, owner versions, unresolved ancestors, independent concurrent branches and partial arrivals. Do not invent order between concurrent branches. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Context Join Record (CCJR). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing required branch yields JOIN_INCOMPLETE. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Joined context contains every required incoming frontier without unsupported ordering. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.07 — Propagate context across synchronous calls

**Purpose:** Carry causal context through direct owner-to-owner calls.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Specify request/response references for context revision, origin, parent operation, dependency frontier, scope, integrity and expiry. Record accepted, rejected, downgraded and unsupported outcomes. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Synchronous Causal Handoff Contract (SCHC). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Receiver unable to preserve context yields CONTEXT_UNSUPPORTED or typed downgrade. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** No synchronous handoff silently drops required dependencies. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.08 — Propagate context across asynchronous boundaries

**Purpose:** Preserve causality through queues, events, callbacks and delayed work.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Bind message identity, causal parent, frontier, producer revision, consumer receipt, delivery attempt, queue/partition, retry lineage and idempotency reference. Separate delivery order from causal order. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Asynchronous Causal Handoff Contract (ACHC). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing/corrupt context yields PROPAGATION_GAP. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Every asynchronous descendant retains its triggering causal context. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.09 — Preserve context across process/session boundaries

**Purpose:** Prevent restart or worker migration from severing causal dependencies.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Bind durable operation identity, checkpoint ref, session continuity receipt, process generation, restart epoch, client identity, expiry and owner-native frontier. Distinguish continuation from a new session. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Process and Session Causal Continuity Record (PSCCR). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Unproven continuation yields NEW_CONTEXT_REQUIRED or CONTINUITY_UNKNOWN. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Resumption uses only authenticated, unexpired context. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.10 — Bind causal context to owner-local versions

**Purpose:** Attach dependencies to exact versions, not just object names.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Bind read-from source version, write target version, owner sequence, transaction ID, schema version, snapshot token and mutation result. Separate object identity from version identity. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Version Binding (CVB). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing/incomparable version yields VERSION_UNBOUND. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Every dependency points to exact version or explicit unresolved version. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.11 — Check predecessor visibility before dependent exposure

**Purpose:** Prevent dependent effects becoming visible while mandatory predecessors are unavailable.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Define target-side visibility preconditions, dependency satisfaction receipts, read admission, deferred exposure, bounded wait, partial result and explicit unavailable result. Require target-side enforcement where client pre-checks race. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Dependency-Closed Visibility Assessment (DCVA). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Unsatisfied predecessor yields NOT_VISIBLE, DEFERRED, PARTIAL or BLOCKED. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** No dependent version is declared visible before mandatory predecessors are visible or explicitly excluded by contract. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.12 — Preserve read-your-writes across owner handoffs

**Purpose:** Ensure an acknowledged write remains visible to causal descendants within declared scope.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Bind write receipt/version, session frontier, subsequent read owner, routing path, replica visibility evidence and session migration. Distinguish local from cross-owner RYW. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Cross-Owner Read-Your-Writes Assessment (CRYW). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing receipt or unsupported propagation yields RYW_UNVERIFIED. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Descendant cannot claim observation without exact owner version or visibility receipt. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.13 — Preserve monotonic reads and causal read order

**Purpose:** Prevent later reads omitting an already observed causal predecessor.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Compare exact versions/frontiers across successive reads; record replica route, session continuity, owner-specific order and incomparable version families. Distinguish local from cross-owner monotonicity. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Read Progress Record (CRPR). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Proven regression yields CAUSAL_READ_REGRESSION. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** No later read in the same causal session omits an already observed required predecessor. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.14 — Preserve concurrency without false ordering

**Purpose:** Avoid forcing total order on independent parallel branches.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Represent concurrent branches as incomparable unless synchronization, reads-from or explicit prerequisite orders them. Preserve conflict/convergence references with canonical owners. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Concurrent Branch Preservation Record (CBPR). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Insufficient evidence yields CONCURRENT_OR_UNKNOWN. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** No happens-before relation is manufactured from wall clock, queue order or shared labels. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.15 — Handle retries and duplicate descendants

**Purpose:** Preserve original ancestry across retry and redelivery.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Bind stable operation ID, idempotency key, payload digest, causal context digest, attempt ID, owner result and deduplication receipt. Distinguish retry of same intent from new intent. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Retry Identity Record (CRIR). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Same key with changed payload/context yields IDEMPOTENCY_COLLISION. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Retry references the same logical operation and ancestry unless explicitly re-created. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.16 — Handle partial fan-out and recipients

**Purpose:** Prevent one recipient's success from proving all required descendants received context.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Track recipient set, per-recipient delivery, context acceptance, dependency availability, semantic application and visibility. Distinguish required and optional recipients. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Fan-Out Reconciliation (CFR). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing required recipient yields PROPAGATION_INCOMPLETE. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Completion is computed only over the declared required recipients and semantic acknowledgements. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.17 — Preserve lineage through batching and aggregation

**Purpose:** Prevent batch processing from erasing constituent ancestry.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Record each constituent, source frontier, batch membership, aggregation rule, output dependency union, omitted inputs and per-item outcome. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Batch Causal Lineage Record (BCLR). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing constituent lineage yields BATCH_LINEAGE_INCOMPLETE. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Aggregate output carries every required causal dependency of each contributing input. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.18 — Handle caches, replicas and derived projections

**Purpose:** Prevent cached or derived results appearing causally current when source dependencies are not.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Bind source revision vector, projection generation, cache key/version, invalidation state, lag, derivation receipt, owner route and causal frontier. Distinguish freshness from causal closure and semantic validity. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Derived View Causal Validity Record (DVCVR). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Unobserved source lag yields DERIVED_VIEW_UNVERIFIABLE. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Derived view cannot claim a causal frontier beyond the source frontier it proves. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.19 — Preserve lineage through external tools and human handoffs

**Purpose:** Retain causal evidence across external systems and human decisions.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Bind external request/response IDs, tool receipts, human review records, actor/session scope, declared inputs, returned outputs and explicit causal edges. Distinguish observation from inference and acknowledgement from application. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** External Causal Boundary Record (ECBR). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Unverified external parentage yields EXTERNAL_CAUSALITY_UNVERIFIED. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** External events enter the frontier only with exact source and receipt evidence. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.20 — Handle context expiry and retention

**Purpose:** Prevent stale causal context reuse after evidence is unavailable.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Assess expiry, retention/deletion policy, dependency compaction, checkpoint age, replay availability and minimum retained frontier. Preserve historical status without resurrecting inaccessible data. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Context Validity Envelope (CCVE). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Expired/unresolvable context yields STALE, EXPIRED or RECONSTRUCTION_LIMITED. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Expiry never silently converts a missing predecessor into an independent operation. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.21 — Recover missing/corrupt causal metadata

**Purpose:** Handle absent or invalid lineage safely.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Classify absent, malformed, tampered, truncated, contradictory and unsupported context. Recover only from canonical receipts and immutable provenance; never infer ancestry from timestamps, text similarity or current state. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Metadata Recovery Assessment (CMRA). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Unrecoverable metadata yields CAUSALITY_UNKNOWN. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Recovery is evidence-backed and preserves original metadata failure. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.22 — Detect causal cycles and impossible claims

**Purpose:** Identify invalid cycles and owner sequence contradictions.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Check edge identity/direction, operation type compatibility, parentage, transaction boundaries and evidence chronology. Distinguish operation cycles from semantic-reference cycles. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Relation Integrity Assessment (CRIA). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Unresolved cycle yields CAUSAL_GRAPH_INVALID or RELATION_CONFLICTED. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Every accepted causal relation is directionally and temporally admissible. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.23 — Assess owner propagation capability

**Purpose:** Determine whether owner interfaces preserve, check and report causal context.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Bind API version, supported fields, propagation behavior, enforcement point, replica semantics, failure response, conformance evidence and AL-628 profile. Distinguish declared support from tested behavior. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Propagation Capability Profile (CPCP). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing/stale evidence yields DECLARED_ONLY or CAPABILITY_UNKNOWN. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Path claim cannot exceed weakest required owner path. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.24 — Reconcile end-to-end visibility

**Purpose:** Assess the entire multi-owner path, not only local hops.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Join operation lineage, owner profiles, version bindings, propagation receipts, predecessor visibility, fan-out and derived-view evidence. Identify first broken edge and affected descendants. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** End-to-End Causal Visibility Assessment (E2ECVA). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing hop yields INCOMPLETE/UNVERIFIABLE; verified regression yields VIOLATION_OBSERVED. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Conformance is limited to exact path, operation family, versions, topology and failure model. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.25 — Publish receipts to canonical consumers

**Purpose:** Make causal evidence available without replacing canonical provenance/context/revision records.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Publish read-only references to AL-614, AL-615, AL-627, AL-628 and AL-130/145/182/183 with exact revisions and validity. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Cross-Owner Causal Visibility Receipt (CCVR). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing consumer acknowledgement remains pending. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Consumers use only exact receipt revision and declared scope. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.26 — Audit and challenge lineage

**Purpose:** Make causal claims reconstructable from source through descendant visibility.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Reassemble source context, direct edges, closure, joins, handoffs, visibility checks, owner profiles, failures, retries, derived views, reviewer and conclusion ceiling. Preserve counterexamples and dissent. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Lineage Audit Bundle (CLAB). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Missing raw evidence yields AUDIT_INCOMPLETE. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Auditor can reconstruct why a descendant was or was not causally visible. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

### AL629.27 — Govern liveness and backpressure

**Purpose:** Prevent safety-preserving checks causing unbounded waits, silent drops or false completion.

**Inputs:** Canonical source and target owner identities; exact operation and object IDs; owner-native versions and read/write receipts; SCC and predecessor references; CCPC revision; process/session identity; direct causal edge evidence; AL-130/145/182/183 provenance; AL-627 transaction references where applicable; AL-628 owner conformance profiles; AL-614 context contract and AL-615 binding references where applicable; retention and access constraints.

**Operations:** Specify bounded wait, retry budget, backpressure, queue pressure, resource exhaustion, partial response, escalation and resume semantics. Separate liveness from causal safety. Preserve original causal frontier, exact owner versions, direct edges, propagation attempts, recipient outcomes, visibility receipts, retries, unresolved branches and owner capability revisions. Never infer a causal edge from timestamps, textual similarity, transport order or an unverified trace identifier. No runtime operation is executed by this documentary stage.

**Output:** Causal Liveness and Backpressure Assessment (CLBA). Output is a versioned read-only assessment and evidence reference. It is not a new causal graph, event, token issuer, mutation permit, execution authorization or canonical state record.

**Failure and recovery:** Deadline/resource exhaustion yields DEFERRED, PARTIAL, BLOCKED or HUMAN_REVIEW. Preserve missing, corrupted, expired, partial and contradictory evidence. Recover only from canonical owner receipts and immutable provenance; if reconstruction is impossible, retain CAUSALITY_UNKNOWN and block any claim requiring closure. A new attempt creates a new assessment revision; it never edits prior history.

**Verification obligation:** Fallback preserves causal safety or explicitly reports guarantee unavailable. Test source-to-target propagation across synchronous calls, queues, fan-out/fan-in, retries, process restart, session migration, caches, replicas, external tools and derived views. Include concurrent branches, missing predecessors, stale owner profiles, clock skew, delivery loss, duplicate delivery, metadata corruption and partial visibility. Structural checks are not empirical conformance tests; every scenario remains NOT_STARTED until executed and independently reviewed.

## 10. Non-goals and explicit prohibitions

AL-629 does not create a second causal graph, dependency graph, event store, trace system, provenance repository, message broker, transactional outbox, queue, global sequencer, distributed transaction manager, snapshot assembler, context envelope, retrieval engine, cache invalidator, scheduler, identity service, authorization service, middleware implementation or second cognitive identity. It does not execute production operations, send messages, mutate canonical state, issue causal tokens, authorize actions, force a total order or guarantee global serializability. It does not treat trace correlation, wall-clock timestamps, owner-local sequence numbers, matching labels or semantic association as proof of causality.

No causal metadata may be dropped merely to make a handoff succeed. If an owner cannot preserve or enforce the required frontier, the result must be explicitly downgraded, deferred, partial or blocked. Availability/liveness pressure cannot convert an unverified causal dependency into a satisfied predecessor.

## 11. Maturity and acceptance

L1 documentary protocol and interface specification only. Structural acceptance requires 27 detailed procedures with six mandatory sections each, 260 unique invariants, 26 read-only projections, 104 validation scenarios, ten research sources and README/source-index registration. All 104 scenarios remain NOT_STARTED. No empirical cross-service causal conformance, formal proof, benchmark, runtime integration, database migration, test execution or production contact is claimed. No CI workflow or GitHub Actions run was added or invoked.

The stage specifies how IThink should preserve and assess causal dependencies across independently owned state systems. It does not claim that any existing owner interface currently propagates or enforces those dependencies. A future implementation requires owner-specific interface agreements, exact operation/version receipts, independently checked histories and separately authorized isolated fault testing.
