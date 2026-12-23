# AL-629 — Cross-Owner Causal Lineage Invariants and Read-Only Views

These invariants constrain documentary causal propagation and visibility assessment. They do not assert that any current IThink owner implements cross-owner causal consistency.

## 1. Invariants

### scope and identity

- **INV-629-001:** Every causal assessment is bound to an exact operation family and owner path.
- **INV-629-002:** Canonical owner identity is resolved before an edge is accepted.
- **INV-629-003:** Operation names alone do not establish operation identity.
- **INV-629-004:** Source and target interface versions are pinned.
- **INV-629-005:** Unresolved identity remains UNKNOWN.
- **INV-629-006:** An operation scope cannot expand silently after context capture.
- **INV-629-007:** Every recipient is classified as required or optional.
- **INV-629-008:** A changed scope creates a new contract revision.
- **INV-629-009:** No owner mutation occurs in an assessment.
- **INV-629-010:** The one Cognitive Identity remains canonical.

### causal event classes

- **INV-629-011:** Program order is accepted only within a proven execution/session order.
- **INV-629-012:** Reads-from requires exact source operation and version evidence.
- **INV-629-013:** Message causality binds a send to its corresponding receive.
- **INV-629-014:** Explicit prerequisites require a canonical owner declaration.
- **INV-629-015:** Transaction order is accepted only under its owner contract.
- **INV-629-016:** Spawn/join semantics retain parent and child identities.
- **INV-629-017:** Provenance edges are not automatically causal edges.
- **INV-629-018:** Temporal proximity is not causality.
- **INV-629-019:** Correlation identifiers alone do not prove happens-before.
- **INV-629-020:** Unclassified relations cannot satisfy mandatory dependencies.

### source context

- **INV-629-021:** The source context contains only observed or explicitly declared predecessors.
- **INV-629-022:** Every direct predecessor has an evidence reference.
- **INV-629-023:** Observed reads bind to exact owner versions.
- **INV-629-024:** Unobserved background state is not inserted into source context.
- **INV-629-025:** Source session and process identity are explicit.
- **INV-629-026:** Missing frontier completeness is disclosed.
- **INV-629-027:** Context digest binds the exact frontier revision.
- **INV-629-028:** Source context is immutable for one operation revision.
- **INV-629-029:** Context capture preserves uncertainty and inaccessible items.
- **INV-629-030:** No causal ancestry is fabricated from current state.

### transitive closure

- **INV-629-031:** Transitive closure is computed only from accepted direct edges.
- **INV-629-032:** Every derived path is reconstructable.
- **INV-629-033:** Owner-supplied closure summaries are version-bound and qualified.
- **INV-629-034:** Missing ancestors prevent closure.
- **INV-629-035:** Cycles are detected and not flattened away.
- **INV-629-036:** Direct and transitive edges remain distinguishable.
- **INV-629-037:** Closure is scoped to the operation lineage.
- **INV-629-038:** No closure edge is inferred from timestamps.
- **INV-629-039:** Concurrent branches remain incomparable.
- **INV-629-040:** A closure result is not a global event ledger.

### fan-in join

- **INV-629-041:** Every mandatory input branch is represented at fan-in.
- **INV-629-042:** Join preserves each branch identity and exact frontier.
- **INV-629-043:** A join does not invent order between concurrent branches.
- **INV-629-044:** Missing required branches yield JOIN_INCOMPLETE.
- **INV-629-045:** Optional branches remain explicitly optional.
- **INV-629-046:** Partial joins cannot be marked complete.
- **INV-629-047:** Join version binds exact input context revisions.
- **INV-629-048:** Duplicate branches are deduplicated by canonical identity.
- **INV-629-049:** Join preserves unresolved ancestors.
- **INV-629-050:** Join does not imply atomic multi-owner transaction.

### synchronous propagation

- **INV-629-051:** Every synchronous handoff carries the required context reference.
- **INV-629-052:** Context revision is exact and integrity-bound.
- **INV-629-053:** Receiver response distinguishes accepted, downgraded and unsupported.
- **INV-629-054:** A context field omission is explicit.
- **INV-629-055:** A client-side pre-check is not target-side enforcement.
- **INV-629-056:** Receiver cannot claim a dependency is satisfied without visibility evidence.
- **INV-629-057:** A request ACK is not semantic context acceptance.
- **INV-629-058:** Handoff preserves scope and expiry.
- **INV-629-059:** A failed handoff cannot silently proceed as complete.
- **INV-629-060:** Synchronous call order is not global total order.

### asynchronous propagation

- **INV-629-061:** Every asynchronous descendant preserves its triggering context.
- **INV-629-062:** Message identity and causal parent are bound.
- **INV-629-063:** Queue order is not substituted for causal order.
- **INV-629-064:** Redelivery preserves original logical operation identity.
- **INV-629-065:** Delivery ACK is distinct from semantic application.
- **INV-629-066:** Dead-letter recovery retains causal ancestry.
- **INV-629-067:** Retry lineage is explicit and append-only.
- **INV-629-068:** Missing context creates PROPAGATION_GAP.
- **INV-629-069:** Queue partition changes do not erase dependencies.
- **INV-629-070:** Asynchronous descendants cannot claim closure without receipts.

### process/session continuity

- **INV-629-071:** Process restart preserves causality only from authenticated durable context.
- **INV-629-072:** Session identity and generation are explicit.
- **INV-629-073:** Worker migration binds old and new process generations.
- **INV-629-074:** Checkpoint age and expiry are assessed.
- **INV-629-075:** New sessions do not inherit old frontier by assumption.
- **INV-629-076:** A resumed operation references exact checkpoint receipts.
- **INV-629-077:** Unproven continuation yields CONTINUITY_UNKNOWN.
- **INV-629-078:** Context restoration cannot exceed retained source evidence.
- **INV-629-079:** Session migration preserves owner version tokens.
- **INV-629-080:** No new session or checkpoint store is created.

### version binding

- **INV-629-081:** Every read-from edge binds an exact source version.
- **INV-629-082:** Every write result binds an exact target version.
- **INV-629-083:** Owner-local version counters are not globally compared.
- **INV-629-084:** Schema version is preserved.
- **INV-629-085:** Transaction identity is retained where applicable.
- **INV-629-086:** Snapshot token semantics come from owner contract.
- **INV-629-087:** AL-628 profile is pinned for relevant owner paths.
- **INV-629-088:** Version ambiguity yields VERSION_UNBOUND.
- **INV-629-089:** A new owner revision does not rewrite prior causal history.
- **INV-629-090:** No version is invented from timestamps.

### dependency visibility

- **INV-629-091:** Mandatory predecessors must be evidenced visible before dependent visibility.
- **INV-629-092:** Target-side enforcement is required where client checks race.
- **INV-629-093:** Missing predecessor is not interpreted as absent or satisfied.
- **INV-629-094:** Timeout cannot discharge a dependency.
- **INV-629-095:** Deferred and blocked states remain distinct from success.
- **INV-629-096:** Partial visibility is explicit.
- **INV-629-097:** Visibility evidence is owner/path/version bound.
- **INV-629-098:** A locally valid target write may still violate end-to-end causality.
- **INV-629-099:** A dependent effect exposed too early is VIOLATION_OBSERVED.
- **INV-629-100:** Causal closure does not imply truth or authorization.

### read-your-writes

- **INV-629-101:** Read-your-writes is scoped to the declared session.
- **INV-629-102:** Cross-owner RYW requires explicit propagation evidence.
- **INV-629-103:** Write receipt binds the committed owner version.
- **INV-629-104:** A descendant read must preserve the write predecessor.
- **INV-629-105:** Replica routing is part of the scope.
- **INV-629-106:** Session migration requires continuity evidence.
- **INV-629-107:** Missing receipt yields RYW_UNVERIFIED.
- **INV-629-108:** No global linearizability is inferred.
- **INV-629-109:** Read visibility and semantic application remain distinct.
- **INV-629-110:** AL-628 owns local snapshot conformance.

### monotonic reads

- **INV-629-111:** A causal session cannot omit an already observed mandatory predecessor.
- **INV-629-112:** Owner-local sequence is not global sequence.
- **INV-629-113:** Replica failover preserves or downgrades causal frontier.
- **INV-629-114:** Version family comparability is explicit.
- **INV-629-115:** Read regression is checked against exact predecessors.
- **INV-629-116:** Incomparable versions are not ordered by label.
- **INV-629-117:** Session identity is bound across reads.
- **INV-629-118:** Unknown route yields UNVERIFIABLE.
- **INV-629-119:** Monotonicity is not generalized across unrelated sessions.
- **INV-629-120:** No wall-clock sorting substitutes for causal order.

### concurrency

- **INV-629-121:** Concurrent branches remain concurrent absent an ordering edge.
- **INV-629-122:** Wall-clock order alone does not create happens-before.
- **INV-629-123:** Queue arrival order alone does not create happens-before.
- **INV-629-124:** A fan-in join preserves branch incomparability.
- **INV-629-125:** Conflict resolution remains with canonical owners.
- **INV-629-126:** Concurrent updates are not mistaken for causal predecessors.
- **INV-629-127:** No global total order is fabricated.
- **INV-629-128:** Partial orders remain partial.
- **INV-629-129:** Owner-local total order does not imply cross-owner total order.
- **INV-629-130:** Causal consistency does not imply serializability.

### retries

- **INV-629-131:** Retry preserves the original logical operation ID.
- **INV-629-132:** Idempotency key binds payload and context digest.
- **INV-629-133:** Changed payload under same key is collision.
- **INV-629-134:** A retry does not acquire a new causal parent silently.
- **INV-629-135:** Lost response remains UNKNOWN until owner reconciliation.
- **INV-629-136:** Duplicate delivery is not exactly-once proof.
- **INV-629-137:** Retry receipts are retained.
- **INV-629-138:** Context expiry blocks silent reuse.
- **INV-629-139:** Canonical idempotency owners retain mutation semantics.
- **INV-629-140:** Retry does not erase original attempt history.

### fan-out

- **INV-629-141:** Required recipients are explicitly enumerated.
- **INV-629-142:** Each required recipient has its own delivery and acceptance state.
- **INV-629-143:** One recipient success does not prove all recipient success.
- **INV-629-144:** Semantic application differs from delivery.
- **INV-629-145:** Optional recipients do not conceal required gaps.
- **INV-629-146:** Recipient set changes require a new contract revision.
- **INV-629-147:** Partial fan-out remains incomplete.
- **INV-629-148:** Each recipient's owner version is pinned.
- **INV-629-149:** No global recipient registry is created.
- **INV-629-150:** Completion uses only the declared required recipient set.

### batching

- **INV-629-151:** Every batch constituent retains its source context.
- **INV-629-152:** Batch aggregation unions required causal frontiers.
- **INV-629-153:** Batch order does not create causal order.
- **INV-629-154:** Partial processing remains explicit.
- **INV-629-155:** Output references exact input operations.
- **INV-629-156:** Omitted inputs are disclosed.
- **INV-629-157:** Duplicate constituents are canonicalized.
- **INV-629-158:** Aggregation cannot drop a mandatory dependency.
- **INV-629-159:** Batch output cannot claim stronger closure than its weakest required input.
- **INV-629-160:** No batch engine is created.

### derived views

- **INV-629-161:** Derived views bind exact source revisions.
- **INV-629-162:** Cache/index generation does not prove source completeness.
- **INV-629-163:** Projection lineage includes every contributing source.
- **INV-629-164:** Stale projection yields DERIVED_VIEW_UNVERIFIABLE.
- **INV-629-165:** Cache invalidation is not assumed instantaneous.
- **INV-629-166:** AL-568 retains retrieval/index ownership.
- **INV-629-167:** AL-629 does not compute derived knowledge.
- **INV-629-168:** Replica path is part of view validity.
- **INV-629-169:** A view cannot claim a newer causal frontier than its sources.
- **INV-629-170:** No cache invalidator or indexer is created.

### external boundaries

- **INV-629-171:** External causal parentage requires exact source evidence.
- **INV-629-172:** Tool correlation IDs alone are insufficient.
- **INV-629-173:** Human acknowledgement is not semantic application.
- **INV-629-174:** External response is bound to exact request and payload.
- **INV-629-175:** External retries preserve operation identity.
- **INV-629-176:** Actor/session scope is explicit.
- **INV-629-177:** Unverified external event yields EXTERNAL_CAUSALITY_UNVERIFIED.
- **INV-629-178:** No external identity authority is created.
- **INV-629-179:** Human review does not itself prove causal visibility.
- **INV-629-180:** External action authority remains with canonical owners.

### expiry and retention

- **INV-629-181:** Causal context has an explicit validity envelope.
- **INV-629-182:** Expired context cannot be silently reused.
- **INV-629-183:** Retention/deletion restrictions remain authoritative.
- **INV-629-184:** Unavailable source evidence is not reconstructed from cache by assumption.
- **INV-629-185:** Compaction preserves a sufficient causal frontier or marks loss.
- **INV-629-186:** Checkpoint age is assessed.
- **INV-629-187:** Stale owner capability downgrades the path.
- **INV-629-188:** Historical status is preserved without resurrecting deleted content.
- **INV-629-189:** Expiry yields STALE or RECONSTRUCTION_LIMITED.
- **INV-629-190:** AL-538 retains memory retention and deletion.

### metadata recovery

- **INV-629-191:** Malformed causal metadata is rejected or downgraded.
- **INV-629-192:** Tampered context digest is detected.
- **INV-629-193:** Truncation remains explicit.
- **INV-629-194:** Recovery uses canonical owner receipts only.
- **INV-629-195:** Timestamps do not fill missing causal edges.
- **INV-629-196:** Current state cannot invent historical ancestry.
- **INV-629-197:** Original failure evidence is preserved.
- **INV-629-198:** Unrecoverable metadata yields CAUSALITY_UNKNOWN.
- **INV-629-199:** Recovery creates a new assessment revision.
- **INV-629-200:** No second provenance store is created.

### relation integrity

- **INV-629-201:** Causal edge direction is validated.
- **INV-629-202:** Operation types are compatible with relation type.
- **INV-629-203:** Owner sequence constraints are checked.
- **INV-629-204:** Causal cycles are identified.
- **INV-629-205:** Semantic-reference cycles are distinguished from operation cycles.
- **INV-629-206:** Contradictory edges remain CONFLICTED.
- **INV-629-207:** No edge is accepted without provenance.
- **INV-629-208:** A relation's validity is scoped to its contract revision.
- **INV-629-209:** Cycle detection does not rewrite source records.
- **INV-629-210:** Unknown relations remain unresolved.

### owner capability

- **INV-629-211:** Owner propagation claims are version-bound.
- **INV-629-212:** Declared support is distinct from tested conformance.
- **INV-629-213:** AL-628 owner profile is consumed by exact revision.
- **INV-629-214:** Target-side dependency enforcement is assessed separately from metadata transport.
- **INV-629-215:** Replica and cache paths are included.
- **INV-629-216:** Expired capability yields CAPABILITY_UNKNOWN.
- **INV-629-217:** Weakest required hop bounds the path claim.
- **INV-629-218:** One owner pass does not prove end-to-end conformance.
- **INV-629-219:** No new capability registry is created.
- **INV-629-220:** Owner canonical implementation remains authoritative.

### end-to-end path

- **INV-629-221:** Every required hop in the assessed path is represented.
- **INV-629-222:** A missing hop prevents complete path conformance.
- **INV-629-223:** The first broken edge is identified.
- **INV-629-224:** Local consistency does not prove cross-owner causal closure.
- **INV-629-225:** Path scope includes replicas, caches and derived views.
- **INV-629-226:** Failure model is explicit.
- **INV-629-227:** A path result is version and configuration bound.
- **INV-629-228:** One in-scope violation refutes the path claim within scope.
- **INV-629-229:** No universal guarantee is inferred from finite tests.
- **INV-629-230:** AL-614 remains owner of task-scoped CCE/CCA/CAS.

### consumer handoff

- **INV-629-231:** AL-614 consumes exact CCVR revision.
- **INV-629-232:** AL-615 binds exact causal version references used by reasoning.
- **INV-629-233:** AL-627 retains revision transaction semantics.
- **INV-629-234:** AL-628 retains owner-local guarantee conformance.
- **INV-629-235:** No consumer may strengthen a restricted receipt.
- **INV-629-236:** Missing consumer acknowledgement remains pending.
- **INV-629-237:** Handoff preserves validity and expiry.
- **INV-629-238:** Owner references remain canonical.
- **INV-629-239:** No duplicate context envelope is created.
- **INV-629-240:** A CCVR is evidence, not an authorization token.

### audit challenge

- **INV-629-241:** Raw operation histories remain distinguishable from derived summaries.
- **INV-629-242:** Every causal edge is reconstructable from evidence.
- **INV-629-243:** Reviewer scope and competence are recorded.
- **INV-629-244:** Counterexamples are preserved even when reproduction later fails.
- **INV-629-245:** Hidden reasoning traces are not required as causal evidence.
- **INV-629-246:** Dissent remains visible.
- **INV-629-247:** Missing evidence yields AUDIT_INCOMPLETE.
- **INV-629-248:** Audit bundle binds exact path and versions.
- **INV-629-249:** No shadow audit ledger is created.
- **INV-629-250:** AL-086/087 retain audit governance.

### liveness backpressure

- **INV-629-251:** Safety and liveness are assessed separately.
- **INV-629-252:** Timeout never satisfies a dependency.
- **INV-629-253:** Backpressure preserves causal metadata.
- **INV-629-254:** Retry exhaustion yields explicit partial/deferred state.
- **INV-629-255:** Resource exhaustion cannot create false closure.
- **INV-629-256:** Wait policy is bounded and documented.
- **INV-629-257:** Optional degradation is explicit and policy-bound.
- **INV-629-258:** No silent dependency dropping is allowed.
- **INV-629-259:** A fallback must preserve safety or disclose unavailable guarantee.
- **INV-629-260:** No scheduler, queue or retry engine is created.

## 2. Read-only projections

- **VIEW-629-01 — Scope and canonical operation identity:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-02 — Causal event semantics profile:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-03 — Source causal context and completeness:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-04 — Direct edge and transitive closure assessment:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-05 — Fan-in causal context join:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-06 — Synchronous handoff propagation assessment:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-07 — Asynchronous handoff propagation assessment:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-08 — Process/session continuity record:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-09 — Owner version and read-from binding:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-10 — Dependency-closed visibility assessment:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-11 — Cross-owner read-your-writes assessment:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-12 — Causal monotonic-read progress:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-13 — Concurrent branch preservation:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-14 — Retry and idempotency lineage:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-15 — Fan-out recipient reconciliation:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-16 — Batch constituent causal lineage:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-17 — Cache/replica/derived-view causal validity:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-18 — External and human handoff lineage:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-19 — Causal context expiry and retention:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-20 — Causal metadata recovery:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-21 — Causal relation integrity and cycle findings:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-22 — Owner propagation capability profile:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-23 — End-to-end causal path assessment:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-24 — Cross-owner causal visibility receipt:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-25 — Causal lineage audit and challenge bundle:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.
- **VIEW-629-26 — Liveness, backpressure and escalation:** canonical source/target operation refs; CCPC revision; direct predecessor edges; source versions; joined frontier; process/session identity; handoff receipts; target visibility evidence; AL-628 capability profile; unresolved branches; expiry; drift; verdict and conclusion ceiling. Read-only; no event creation, owner mutation, queue operation, context assembly or action authorization.

## 3. Global invariants

- One Cognitive Identity remains the only mind; owners are canonical state authorities, not separate minds.
- AL-130/145/182/183 and AL-050 remain provenance/event/trace authorities.
- AL-610 evidence dependence is not silently treated as operation causality.
- AL-614 remains owner of task-scoped context snapshot consistency and CCE/CCA/CAS.
- AL-615 remains owner of exact reasoning input binding and actual consumption.
- AL-627 remains owner of epistemic revision publication/recovery.
- AL-628 remains owner of canonical owner snapshot guarantee conformance.
- Causal context is evidence of operation ancestry, not an authorization token or proof of truth.
- A local owner guarantee does not imply an end-to-end causal guarantee.
- No second causal graph, event ledger, middleware, broker, sequencer, snapshot assembler, context envelope or transaction manager is created.
