# AL-632 — Unified Cognitive Continuity Invariants and Read-Only Projections

**Status:** L1 documentary assurance catalogue. These invariants are assessment obligations, not evidence that the runtime satisfies them.
**Ownership:** Canonical identity, goals, Working State, memory, world model, execution, policy and learning remain with the existing owners, especially the Unified Mind Constitution, AL-AR04-073 and 00AR.
**Rule:** AL-632 is read-only. It does not create, repair, merge or publish canonical state.

## 1. Invariant catalogue

### Cognitive identity and execution membership

- **INV-632-001:** Every internal execution is bound to the canonical Cognitive Identity revision that was authoritative when the invocation was admitted.
- **INV-632-002:** Process, host, container, session, worker, provider and execution identifiers remain technical identities and never replace the system Cognitive Identity.
- **INV-632-003:** An execution is classified as internal only when runtime membership, task lineage, skill contract and return path are evidenced.
- **INV-632-004:** Restart, failover, migration, clone, fork, restore and test execution are distinct incarnation events with explicit canonical lineage.
- **INV-632-005:** A copied identity string or matching configuration label is insufficient evidence that two processes belong to one authorized runtime.
- **INV-632-006:** An external model, service, robot or human remains external even when invoked by an internal skill or assigned an internal task.
- **INV-632-007:** Concurrent incarnations with overlapping write authority are assessed against the canonical fencing/lease contract; absence of such a contract remains unresolved.
- **INV-632-008:** Identity continuity claims are bounded by the inspected identity revision, execution interval and membership evidence.

### Working State snapshots and journal continuity

- **INV-632-009:** Every inspected Working State snapshot is bound to one task, Cognitive Identity, schema revision and canonical state owner.
- **INV-632-010:** A checkpoint identifies the exact journal cursor and the event range required to reconstruct the subsequent state.
- **INV-632-011:** Journal gaps, duplicate events, uncertain commit status and incompatible event schemas remain explicit recovery defects.
- **INV-632-012:** Event occurrence time, observation time, receipt time, journal order and commit time are not interchangeable.
- **INV-632-013:** A restored state cannot overwrite a newer committed state without an explicit canonical recovery rule and evidence.
- **INV-632-014:** Replay idempotency is established per event/operation contract and is not inferred from a repeated event identifier alone.
- **INV-632-015:** Recovery preserves the original snapshot, journal and failed-recovery evidence for independent examination.
- **INV-632-016:** Successful process startup does not establish cognitive continuity unless identity, state, memory references and journal lineage are reconciled.

### Parallel skill invocation and bounded context

- **INV-632-017:** Every parallel internal invocation retains the same canonical Cognitive Identity and its own unique execution identity.
- **INV-632-018:** Every invocation is bound to the correct task, parent goal, skill identifier and immutable skill version.
- **INV-632-019:** Each skill receives only typed inputs and memory permissions authorized by its canonical contract.
- **INV-632-020:** An invocation records the exact Working State revision or declared consistent read view used to assemble its inputs.
- **INV-632-021:** Branches may execute without a synchronization barrier only when their dependency and shared-resource contracts permit it.
- **INV-632-022:** Results from different task IDs or incompatible context revisions are not integrated as if they were one task snapshot.
- **INV-632-023:** Every returned result retains execution identity, input references, provenance, uncertainty, limitations and validation status.
- **INV-632-024:** Detached, unregistered or provenance-deficient worker output remains external or unresolved rather than silently internal.

### Concurrent state updates and semantic conflicts

- **INV-632-025:** Every proposed state delta identifies its writer, execution, base revision, read set, write set and authorized scope.
- **INV-632-026:** A canonical commit is attributable to an authorized writer and a valid base revision under the owner's concurrency contract.
- **INV-632-027:** Disjoint updates are considered independent only when their semantic and invariant dependencies are also disjoint.
- **INV-632-028:** Overlapping updates are not resolved solely by arrival time, worker priority or last-write-wins behavior.
- **INV-632-029:** Deletes, revocations, identity bindings, safety constraints, causal claims and authorization changes require their canonical owner semantics and cannot be treated as ordinary additive facts.
- **INV-632-030:** Convergent replicas may still contain false, stale, unauthorized or semantically incompatible information.
- **INV-632-031:** Merge, serialization, consensus and transaction success prove only the properties defined by their contracts, not semantic truth or safety.
- **INV-632-032:** Unresolved concurrent proposals preserve all competing values and provenance until the canonical owner records a disposition.

### Local competence and global context

- **INV-632-033:** Every specialist output retains its domain, assumptions, validity conditions and declared authority boundary.
- **INV-632-034:** An output's epistemic status is preserved across serialization, summary, aggregation and integration.
- **INV-632-035:** A local estimate, hypothesis, heuristic or preference is not promoted into a global fact, goal or policy by naming or schema coercion.
- **INV-632-036:** Global constraints inherited by a specialist remain attached to its result and any proposed downstream operation.
- **INV-632-037:** Specialist results preserve source dependence and do not claim independent confirmation when they reuse the same data or method.
- **INV-632-038:** Contradictory specialist outputs remain distinguishable by object identity, context, time, method, source and uncertainty.
- **INV-632-039:** Only the canonical owner may accept a proposed global state, model, goal or policy revision under its approval lifecycle.
- **INV-632-040:** An internal skill's technical ability to write a field does not establish authority to alter the field's canonical meaning.

### Cross-scale goal, constraint and state propagation

- **INV-632-041:** Every child task and subgoal retains the identity and revision of its parent goal or originating instruction.
- **INV-632-042:** Every inherited constraint retains its canonical source, authority level, scope and validity interval.
- **INV-632-043:** A material parent-goal revision has an auditable impact path to all dependent tasks and active operations.
- **INV-632-044:** A local optimization cannot relax, reinterpret or supersede a higher-authority constraint without an explicit authorized decision.
- **INV-632-045:** Safety stops, consent revocations and authority changes propagate according to their canonical contracts and are not delayed by local utility.
- **INV-632-046:** Missing dependency edges or missing acknowledgments remain open propagation gaps rather than presumed successful delivery.
- **INV-632-047:** Upward escalation preserves the original local evidence and does not replace it with an unsupported summary.
- **INV-632-048:** Cross-scale change disposition distinguishes acknowledged, applied, blocked, superseded, deferred, failed and unknown states.

### Resource, attention and interruption coordination

- **INV-632-049:** Every material resource allocation is bound to a task, goal, skill execution, policy revision and allocation receipt.
- **INV-632-050:** Local scheduling cannot silently rewrite the global goal hierarchy or the canonical priority basis.
- **INV-632-051:** Resource requests, reservations, leases, actual usage and release events remain distinct records.
- **INV-632-052:** Preemption and interruption preserve the exact operation identity, checkpoint and side-effect uncertainty required for safe resumption.
- **INV-632-053:** Paused, blocked, starved, expired, failed, cancelled and completed operations are distinct states.
- **INV-632-054:** Retries are bounded by the canonical idempotency and resource policy and cannot continue indefinitely by default.
- **INV-632-055:** Priority inversion, starvation, deadlock and protected-capacity violations remain explicit findings with evidence.
- **INV-632-056:** Safety stop and authority revocation take precedence over performance optimization according to the canonical policy.

### Integration, conflict disposition and accountability

- **INV-632-057:** Every integrated result is traceable to the exact internal invocation or explicitly external source that produced it.
- **INV-632-058:** Integration preserves all material evidence classes, provenance, uncertainty, limitations and negative results.
- **INV-632-059:** Conflict disposition distinguishes evidence-resolved, owner-rule-resolved, bounded-uncertainty, deferred, rejected-with-reason and unresolved.
- **INV-632-060:** Majority vote, confidence averaging, newest timestamp or scheduler convenience cannot silently erase semantic disagreement.
- **INV-632-061:** Every accepted state or memory change cites its canonical commit, validation and consolidation receipt.
- **INV-632-062:** An explanation distinguishes internal specialist contributions, external inputs, unverified claims, missing branches and actual actions.
- **INV-632-063:** Missing lineage is reported as missing and is never reconstructed from temporal proximity or narrative plausibility.
- **INV-632-064:** An assurance projection is read-only and cannot become a new canonical ledger, state store, coordinator or conflict-resolution authority.

### Compatibility, versioning and evidence independence

- **INV-632-065:** Every cross-function message and state artifact is interpreted under its exact schema and semantic version.
- **INV-632-066:** Backward-compatible field shape does not establish semantic compatibility when units, status meanings, authority or validity rules changed.
- **INV-632-067:** An adapter or migration preserves original records and records the transformation and source/target versions.
- **INV-632-068:** Parallel branches compared as one result set share a compatible task purpose, object revision, temporal scope and evaluation basis.
- **INV-632-069:** Independent verification is not claimed when producer and verifier share the same source, method, assumptions or failure mode.
- **INV-632-070:** An owner contract missing from the inspected revision yields OWNER_CONTRACT_MISSING rather than an invented fallback.
- **INV-632-071:** Positive assurance conclusions state their task, domain, time, version and evidence boundaries.
- **INV-632-072:** Structural completeness, hashes, deterministic replay and convergence are not reported as proof of cognitive correctness or consciousness.

## 2. Read-only assessment projections

- **PROJ-632-001: Cognitive Identity and execution membership.** Canonical system identity/version, process and host incarnations, sessions, task/skill/execution lineage, internal/external classification, duplicate membership and unresolved boundaries.

- **PROJ-632-002: Working State snapshot and journal continuity.** Task state revisions, snapshot hashes, journal cursors, event coverage, schema compatibility, replay/idempotency receipts, recovery/fencing evidence and unresolved gaps.

- **PROJ-632-003: Parallel invocation and bounded context.** Concurrent skill calls, shared identity, task/goal binding, skill versions, input manifests, context snapshots, permission scopes, dependencies, branch status and returned provenance.

- **PROJ-632-004: Concurrent state update and semantic conflict.** Writer identity, base revisions, read/write sets, transaction receipts, overlapping changes, conflict classes, semantic compatibility, owner disposition and canonical commits.

- **PROJ-632-005: Local competence to global context.** Specialist domains, assumptions, evidence classes, uncertainty, source dependence, inherited constraints, integration transformations and owner-approved global changes.

- **PROJ-632-006: Cross-scale goal and constraint propagation.** Parent/child goal revisions, inherited authority and constraints, dependency paths, impact events, acknowledgments, local overrides and unresolved propagation.

- **PROJ-632-007: Resource, attention and interruption coordination.** Task priority basis, requests/reservations/leases, actual usage, scheduling, preemption, checkpoints, interruption/resumption, starvation and safety-stop precedence.

- **PROJ-632-008: Unified integration, conflict disposition and accountability.** End-to-end identity/task lineage, specialist/external contributions, conflict categories, evidence and owner resolutions, canonical state commits, explanations and missing links.

## 3. Interpretation constraints

1. One Cognitive Identity is a logical system property, not a requirement for one process, one machine or one physical memory device.
2. A technical worker or replica is not a cognitive subject and is not automatically an authorized internal execution.
3. One logical Working State may have physical copies, but copies require canonical ownership, version, freshness and reconciliation evidence.
4. Parallel execution is admissible only under the task, context, permission, dependency and resource contracts already owned by the runtime.
5. A converged or transactionally committed value may still be semantically wrong, stale, unauthorized or unsafe.
6. Local competence may contribute evidence and proposals; global goals, policy, canonical knowledge and authority remain with their existing owners.
7. Cross-scale propagation is not complete until each affected operation has an evidenced disposition or remains explicitly unresolved.
8. Conflicts are preserved until resolved by new evidence or the applicable canonical owner rule; no vote or scalar confidence average silently erases them.
9. Recovery preserves historical identity, event order, source revisions and uncertainty; replay does not rewrite the past.
10. AL-632 exposes read-only views only. It never writes Working State, memory, world model, identity, goal, policy, schedule, lease or execution state.
11. These invariants do not assert that IThink already conforms to them. Conformance requires separately authorized evidence and execution.
