# AL-AR04-614 — Unified Cognitive Cross-Owner Context Snapshot Consistency and Read-Skew Integrity

**Identifier:** AL-AR04-614 / AL-614.  
**Parent:** AL-AR04-613, stacked Draft PR #380.  
**Maturity:** L1 documentary architecture; read-only task-scoped context consistency coordination.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.

## 1. Repository audit and exact gap

The broad topic "context retrieval and working memory" is already specified and MUST NOT be recreated:

- **AL-525 / AL-538** own memory formation, episodic/semantic/procedural representations, retrieval, reconsolidation, archival, retention and deletion.
- **AL-559** owns attention, temporary working context, context integrity, task switching, interruption, checkpointing and resource allocation.
- **AL-560** coordinates the end-to-end cognitive cycle, including retrieval, inference, compression, handoff and cycle closure.
- **AL-568** owns request decomposition, contextual retrieval across lexical/symbolic/semantic/temporal/graph channels, candidate filtering/ranking, source restoration, evidence admission, answerability and claim-level answer grounding. It already records method/index snapshots, stale-index conditions and cache freshness checks.
- **AL-600** owns case-local cross-owner revision coordination, dependency impact, owner snapshots, revalidation routing and historical reconstruction.
- **AL-612** owns cross-owner lifecycle semantic correspondence; **AL-613** owns claim-centric longitudinal trajectory projections.
- **AL-050/182/183** remain provenance authorities; AL-113 the canonical World Model; AL-435 epistemic state; AL-520 evidence synthesis; AL-521 contradiction; AL-595 temporal semantics; AL-601 uncertainty; AL-607 attribution; AL-610 evidence dependence; AL-144 execution/decision lineage.

**Narrow accepted gap:** no separate stage owns the task-scoped consistency assessment of a context assembled from multiple independently versioned canonical owners and derived retrieval indexes. AL-568 retrieves and validates candidates; AL-559 manages the active working set; AL-560 coordinates the cognitive cycle; AL-600 coordinates revision cases. AL-614 specifies the read-only contract that determines whether a particular multi-owner context can safely be treated as one coherent input at a declared cutoff, or must be downgraded because of read skew, stale dependencies, mixed revisions, incomparable clocks, partial owner responses or index lag.

AL-614 does NOT create a global transaction manager, distributed database, event broker, second dependency graph, memory, World Model, retrieval engine, cache invalidator, evidence evaluator, causal reasoner or action gate. It does not claim that a cross-owner atomic snapshot is generally achievable.

## 2. Why a separate consistency boundary is necessary

A task may request a proposition from AL-435, evidence status from AL-520/566, contradiction status from AL-521, memory accessibility from AL-538, semantic correspondence from AL-612, a World Model state from AL-113 and retrieval candidates from AL-568. Each owner may return a valid local snapshot while the combined set is mutually incompatible.

Example: an owner publishes ClaimRevision R8; an evidence assessment still refers to R7; a retrieval index returns R6; a memory projection marks R7 superseded; and an AL-600 coordination case has not yet delivered all revalidation receipts. Every individual response can be locally authentic. The assembled context is nevertheless unsafe to present as one current state.

The reverse also matters: two owners may return different revisions because they answer different valid-time questions, not because either is stale. AL-614 checks declared dependency and time semantics, not mere revision-number equality.

## 3. Consistency vocabulary

The envelope assigns only the strongest class proven by owner receipts and declared relations:

- **OWNER_LOCAL_STABLE:** each owner snapshot is internally stable under its own guarantee; no cross-owner coherence claim.
- **CAUSALLY_CLOSED:** every declared causal/dependency predecessor required by the task is included at a compatible cut; this is not global serializability.
- **BOUNDED_STALE:** owner snapshots are not one common cut, but every stale dimension has an explicit bound accepted by the task contract.
- **PARTIAL:** one or more optional owners or fields are unavailable; known data remains usable only for obligations that do not depend on the missing part.
- **INCOHERENT:** a verified required dependency is violated, a mixed-revision/torn state is detected, or a required predecessor is missing.
- **UNVERIFIABLE:** available metadata cannot establish or refute coherence.
- **BLOCKED:** access, mandatory owner failure, retention or policy prevents a permitted assembly.

These classes are not a confidence scale. OWNER_LOCAL_STABLE does not imply cross-owner coherence. CAUSALLY_CLOSED does not imply a globally atomic instant, semantic truth, evidence sufficiency or serializable transaction. BOUNDED_STALE is admissible only when the task contract explicitly permits the exact stale dimensions. PARTIAL must never be silently rendered as complete.

## 4. Core data contracts

**Context Consistency Contract (CCC):** versioned task requirement containing Task ID, cycle ID, query contract, required owner/object set, dependency criticality, cutoff semantics, allowed consistency classes, maximum staleness by dimension, mandatory/optional owner rules, access purpose, retention requirements and invalidation triggers.

**Owner Snapshot Receipt (OSR):** canonical-owner response reference containing owner ID, object ID/type, exact revision, schema version, snapshot token if supplied, watermark/offset/sequence, clock domain and precision, valid-time/record-time boundaries, read time, consistency guarantee, response ID, integrity digest, access result and explicit limitations. An OSR is evidence about what an owner returned; it is not a claim that the owner data is true or globally synchronized.

**Context Consistency Envelope (CCE):** immutable assembly manifest containing CCC revision, owner snapshot vector, dependency receipts, per-owner watermarks, index snapshots, temporal model, semantic mapping versions, consistency class, validation results, coverage gaps, stale bounds, access/retention policy, transformation lineage, hashes and expiry.

**Context Coherence Assessment (CCA):** read-only result recording each required check, exact source receipts, PASS/FAIL/UNKNOWN, affected owner/object pair, severity, downgrade reason and unresolved frontier. CCA does not certify truth or grant permission.

**Context Assembly Snapshot (CAS):** task-scoped read-only bundle of canonical references and immutable snapshot payloads where owners permit. It is not a new memory tier or World Model. Every item retains owner, exact revision, valid time, provenance and access labels.

## 5. Cross-owner dependency and cut semantics

The consistency checker consumes only owner-declared dependencies and AL-600 case receipts. It does not infer a dependency because two objects are adjacent in a graph, share a timestamp or mention the same entity.

Each required relation records source/target canonical IDs and exact revisions; relation type and direction; whether it is a hard prerequisite, qualification, derivation, assessment, supersession, reference or contextual association; owner-declared temporal semantics; required predecessor/successor condition; source receipt and mapping version; and whether the edge is complete, missing, stale, denied or unresolved.

A consistent cut is a set of owner snapshots closed over all required predecessor relations that the owners actually expose. It is not necessarily a single wall-clock instant. If owner APIs do not expose enough causal/version information, the outcome is UNVERIFIABLE rather than assumed consistent.

## 6. Temporal and version rules

- Revision identifiers from different owners are not globally comparable.
- Wall-clock timestamps are not a substitute for causal ordering; clock skew and precision remain explicit.
- A vector of owner watermarks is a vector, not one scalar global revision.
- Valid time, transaction/record time, acquisition time, assessment time and decision time remain separate.
- A newer index generation does not prove that every source object has been indexed.
- A stale index pointer must be resolved to the canonical owner revision before use.
- A later owner response cannot be inserted into an earlier task-cycle snapshot without creating a new envelope.
- Missing event/receipt history cannot be synthesized from current state.

## 7. Assembly and downgrade algorithm

1. Freeze CCC and required owner set.
2. Acquire owner-specific OSRs and index manifests using read-only requests.
3. Validate owner identity, object identity, access and schema.
4. Resolve only declared dependency receipts.
5. Check cutoff compatibility and causal closure.
6. Detect mixed revisions, read skew, missing prerequisites and index lag.
7. Compute per-dimension freshness bounds where mathematically comparable.
8. Assign the strongest supported consistency class.
9. Assemble only permitted references/payloads.
10. Preserve gaps, rejected items, uncertainty and provenance.
11. Revalidate before consequential reasoning when CCC requires it.
12. Publish immutable CCE/CCA/CAS revisions; never mutate canonical owners.

A retry is a new assembly attempt with a new receipt set. It cannot overwrite the old attempt or retroactively make the earlier context coherent.

## 8. Required failure semantics

| Condition | Required result |
|---|---|
| Owner unavailable / timeout | UNVERIFIABLE or PARTIAL; not "no record" |
| Access denied | BLOCKED for mandatory data; explicit omission for optional data |
| Stale replica / lagging index | downgrade; resolve canonical revision before use |
| Missing dependency receipt | UNVERIFIABLE or INCOHERENT according to contract |
| Verified predecessor omitted | INCOHERENT |
| Incomparable clock domains | no wall-clock ordering claim |
| Schema/mapping drift | UNVERIFIABLE or INCOHERENT; no silent coercion |
| Relevant owner update during assembly | revalidate or start new attempt |
| Retention/deletion event | obey owner policy; do not restore deleted content |
| Hash mismatch / corrupted snapshot | reject affected snapshot and preserve integrity alert |

## 9. Twenty-six detailed procedures

### AL614.01 — Declare task-scoped context consistency requirements

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Classify task and identify owner facts that must be mutually compatible.
2. Declare required consistency class, cutoff, owner coverage and criticality.
3. Set per-dimension staleness bounds and mandatory/optional owners.
4. Pin the contract; never infer stronger guarantees from task importance.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.02 — Resolve canonical owner and object identities

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Resolve each requested object to canonical owner and stable ID.
2. Record aliases, object type, revision family and access path.
3. Keep similar labels distinct until canonical owner confirms identity.
4. Return unresolved identity items as blockers or alternatives.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.03 — Acquire version-pinned owner snapshots

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Issue read-only snapshot requests with exact object, revision and cutoff constraints.
2. Capture snapshot IDs, schema versions, read times, tokens and receipts.
3. Preserve owner-declared semantics without translating them into global guarantees.
4. Record unavailable snapshots as explicit coverage gaps.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.04 — Record owner watermarks and consistency guarantees

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Collect owner-defined commit sequence, event offset, logical clock or watermark.
2. Record clock domain, precision, monotonicity and comparability.
3. Never compare unrelated counters as a global clock.
4. Mark absent or incomparable watermarks UNKNOWN.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.05 — Resolve cross-owner dependency receipts

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Request only dependencies declared by canonical owners or AL-600 receipts.
2. Resolve each edge to exact endpoint IDs/revisions and relation semantics.
3. Distinguish prerequisite, derivation, qualification, assessment, supersession and reference.
4. Do not build a global dependency graph or infer missing edges.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.06 — Classify snapshot consistency and read-skew risk

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Test owner-local stability, causal closure, bounded staleness or unverified mixture.
2. Check required predecessor events and referenced revisions against receipts.
3. Detect dependent object newer than prerequisite or control ahead of required detail.
4. Return only the strongest proven class.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.07 — Select an admissible common-cutoff strategy

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Prefer owner-supported common snapshot token when available.
2. Otherwise build conservative per-owner cutoff vector and verify declared causal dependencies.
3. If a consistent cut cannot be proven, downgrade to PARTIAL or UNVERIFIABLE.
4. Record strategy and owner limitations in CCE.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.08 — Detect mixed-revision and torn-context conditions

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Compare assembled objects against dependency receipts and revision constraints.
2. Detect mixed before/after states, missing companion records and index lag.
3. Preserve conflicting versions and exact observations that revealed mismatch.
4. Never silently refresh one object while retaining stale dependencies.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.09 — Validate temporal and causal compatibility

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Compare valid, record, acquisition, assessment and decision times under owner semantics.
2. Check causal predecessor constraints without inferring causation from wall-clock order.
3. Represent concurrent or incomparable events as such.
4. Reject unsupported cutoff interpretations.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.10 — Validate semantic and schema compatibility

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Validate schema, ontology/mapping revision, unit definitions and semantic interpretation versions.
2. Apply AL-612 only for exact declared scope and versions.
3. Keep unmapped fields explicit; never coerce by label similarity.
4. Record semantic drift as consistency failure or bounded limitation.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.11 — Validate lifecycle-axis compatibility

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Keep epistemic, appraisal, certificate, memory, contradiction and coordination states in separate axes.
2. Check each status belongs to exact object revision and valid time.
3. Do not let one lifecycle axis overwrite another.
4. Return cross-axis ambiguity without deriving a global truth state.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.12 — Reconcile retrieval-index snapshots with canonical owners

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Pin retrieval channel, index revision, model version, query expansion and index watermark.
2. Resolve candidates to canonical owner revisions and source-restoration receipts.
3. Detect stale, lagging, partially rebuilt or mixed index generations.
4. Treat index hits as candidate pointers, not canonical snapshots.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.13 — Handle concurrent owner updates during assembly

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Capture owner update notifications and changed watermarks during assembly.
2. Determine whether update invalidates acquired snapshot under declared rules.
3. Restart affected reads only when safe; otherwise abandon and create a new attempt.
4. Preserve previous attempt receipts; do not mutate owner data.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.14 — Handle partial, unavailable and delayed owner responses

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Distinguish unavailable, timeout, delayed replica, denied access and explicit no-record.
2. Apply bounded retries only when policy permits; timeout is not absence.
3. Allow partial context only when CCC permits and disclose missing owners.
4. Mandatory-owner gaps yield BLOCKED or UNVERIFIABLE.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.15 — Build the Context Consistency Envelope

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Create immutable CCE with task, query, owner vector, dependencies, cutoff and class.
2. Attach schema/index/policy versions, access decisions, temporal bounds and hashes.
3. Record proof obligations and exact checks used for classification.
4. Corrections create successor revisions; never mutate published envelope.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.16 — Assemble the task-scoped read-only context

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Assemble only references and immutable payloads admitted by CCE.
2. Preserve source identity, owner, revision, valid time, provenance and access labels.
3. Separate canonical facts from derived summaries and local annotations.
4. Do not create a second World Model, memory store or evidence graph.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.17 — Preserve provenance through context transformations

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Record input IDs, algorithm version and output hash for every transformation.
2. Preserve claim/evidence links, exclusions, uncertainty, temporal scope and owner identity.
3. Reject qualifier loss or label loss and prohibit dependent use.
4. Keep originals subject to source retention/access policy.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.18 — Apply context admission and exclusion rules

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Evaluate each item against task obligations, owner authority, scope, time and access.
2. Record accepted, rejected, deferred and unresolved items with reason codes.
3. Do not let relevance, recency or rank override hard consistency/access constraints.
4. Return ranking and evidence admission to AL-568.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.19 — Assess freshness and bounded-staleness conditions

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Use owner-defined validity and version signals, not universal age thresholds.
2. Compute staleness only when clocks and update semantics are comparable.
3. Require task-level acceptance for bounded-stale data.
4. Old but historically valid knowledge is not false solely due to age.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.20 — Revalidate context before consequential reasoning

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Before high-impact reasoning, verify required revisions and dependency receipts remain valid.
2. Re-check volatile state; request fresh envelope if invalidated.
3. Route owner-specific revalidation to owners and coordination to AL-600.
4. Do not execute actions, change claims or certify correctness.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.21 — Checkpoint and resume context assembly safely

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Checkpoint CCC, receipts, CCE revision and completed validation steps.
2. On resume revalidate access, retention, owner revisions, expiry and volatile dependencies.
3. Resume only from valid checkpoint; otherwise start a new attempt.
4. Do not infer missing ephemeral context from narrative summaries.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.22 — Compare context snapshots across task-cycle boundaries

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Compare two envelopes by owner revision, watermark, dependency, access and class.
2. Classify owner update, index lag, mapping drift, access change or unexplained mismatch.
3. Preserve both historical snapshots and task-cycle boundary.
4. Do not rewrite prior cycle's working state.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.23 — Explain coherence findings and unresolved gaps

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Report owner snapshots, verified relations, mismatch, missing receipts and downgrade reason.
2. Label owner facts, deterministic checks, local classifications and unresolved hypotheses.
3. Explain guarantees and explicitly state when no global atomic snapshot exists.
4. Do not claim truth/completeness/causality from coherence alone.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.24 — Protect access, privacy and retention boundaries

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Evaluate authorization per owner, object, field, purpose and retention version.
2. Prevent leakage through joins, counts, hashes, timing and differencing.
3. Preserve safe placeholders and denial reasons where policy allows.
4. Snapshot cannot outlive source retention or access authorization.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.25 — Replay and audit a context assembly

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Serialize contract, owner vector, dependency receipts, algorithms and transformations.
2. Replay read-only checks against same pinned snapshots; never replay source actions.
3. Compare output hashes and expose unavailable/nondeterministic inputs.
4. Do not claim deterministic replay when snapshots/clocks are missing.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

### AL614.26 — Publish, invalidate and retire context snapshots

**Purpose:** Establish a verifiable task-scoped condition for combining independently versioned owner records without asserting unsupported global atomicity.

**Inputs:** Task/cycle identity; CCC; owner-native object IDs and revisions; OSRs; owner-declared dependency receipts; retrieval index manifests; AL-612 mappings; AL-595 temporal metadata; access and retention policy.

**Operations:**
1. Publish immutable task-scoped envelope with class, coverage and expiry.
2. Invalidate/supersede when owner reports relevant revision or access/retention change.
3. Notify consumers through existing task-cycle and AL-600 contracts.
4. Never publish as canonical knowledge or mutate memory, claims or World Model.

**Output:** Versioned procedure result and explicit evidence/coverage record attached to the CCE.

**Failure and recovery:** Preserve exact owner responses, classify the failure and downgrade or block the assembly. Recovery creates a new attempt; no canonical record is changed.

**Verification obligation:** Recompute the procedure from the same pinned receipts and confirm identical checks, status and unresolved frontier.

## 10. Canonical ownership and non-goals

AL-614 is a read-only consistency boundary. AL-568 retains retrieval, ranking, source restoration, evidence admission and answerability. AL-559 retains attention and working-memory resource allocation. AL-560 retains cognitive-cycle orchestration. AL-600 retains revision coordination and dependency impact. AL-595 retains temporal semantics. AL-612 retains lifecycle mapping. AL-613 retains claim-centric trajectory projection. AL-144 retains execution/decision causal reconstruction. Canonical owners retain source records, policies and transitions.

No owner is required to implement a distributed transaction protocol for AL-614. If a canonical owner cannot provide a stable snapshot token, watermark, revision or dependency receipt, the envelope records that limitation and weakens its consistency class.

## 11. Acceptance criteria

An L1 implementation design is acceptable only if it can express task-specific consistency requirements before acquisition; pin every owner snapshot and retrieval index generation; distinguish owner-local stability from cross-owner causal closure; detect read skew and missing required predecessor records when owner receipts permit; preserve incomparable versions and clock domains; downgrade rather than infer a global atomic snapshot; assemble a read-only context with full source and transformation lineage; revalidate volatile dependencies before high-impact reasoning; replay the same checks from pinned snapshots; and preserve all owner boundaries and access/retention decisions.

## 12. Maturity and implementation boundary

L1 documentary architecture only. No distributed transaction manager, global snapshot service, event broker, graph database, cache invalidator, context assembly runtime, SQL schema/migration, owner API, benchmark or executed scenario is implemented or claimed. All 104 validation scenarios are NOT_STARTED. No GitHub Actions workflow is added or invoked.
