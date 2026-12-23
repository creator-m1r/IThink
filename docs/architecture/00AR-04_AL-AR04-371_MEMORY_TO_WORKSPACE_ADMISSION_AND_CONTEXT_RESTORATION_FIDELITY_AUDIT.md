# AL-AR04-371 — Memory-to-Workspace Admission & Context Restoration Fidelity Audit

**ID:** AL-AR04-371  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-370  
**Research:** 70  
**Validation plan:** EXP-284  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-371 is a read-only, cross-owner assurance audit of the boundary between canonical long-term memory retrieval and task-scoped working-context admission, integration, demotion, eviction, checkpointing and restoration.

It does not retrieve memories, rank candidates, choose attention, allocate working-memory capacity, compress context, checkpoint state, restore a workspace, or mutate memory/workspace records. Those functions already have canonical owners. AL-371 verifies that their handoffs preserve identity, source, epistemic status, temporal applicability, unresolved dependencies, access restrictions and lifecycle state.

### Central question

When a prior memory item is retrieved for a new cognitive task, can IThink prove that:
1. the retrieved object is the exact canonical item/version returned by its memory owner;
2. the retrieval result remains distinguishable from an inference, reconstruction, hypothesis, simulation or unverified candidate;
3. the item is applicable to the current task, context, temporal target and access purpose;
4. the working-memory admission decision was issued by the correct attention/workspace owner under its actual policy and capacity constraints;
5. the active workspace representation preserves source links, epistemic labels, qualifiers, contradictions, uncertainty, temporal scope and unresolved dependencies;
6. demotion, compression, eviction and checkpointing do not silently erase protected or task-critical context;
7. restoration reactivates the correct task/workspace revision rather than a stale, mixed or semantically altered snapshot;
8. the restored workspace does not promote old retrieved content into current fact, current intent, current authority or current execution state;
9. every omission, unavailable source, pending dependency and non-restored item remains visible to downstream reasoning?

The audit evaluates the memory-to-workspace boundary, not the quality of memory retrieval or attention policy in isolation.

## 2. Canonical owners and non-duplication

Repository inspection confirms these existing owners:

| Owner | Canonical responsibility | AL-371 relationship |
|---|---|---|
| AL-023 | Canonical internal memory retrieval, spacing, consolidation and governed forgetting | Supplies memory candidate and retrieval receipts; AL-371 does not retrieve or alter memory |
| AL-118 | Partial-cue retrieval, pattern completion/separation, candidate verification and retrieval provenance | Supplies candidate identity, cue path, ambiguity and completion status |
| AL-150 | Event segmentation, episode construction, episode continuity and sequence reconstruction | Supplies episode identity, segmentation and temporal/continuity receipts |
| AL-218 | Causal/experience memory, provenance-aware retrospective retrieval and validated consolidation | Supplies validated experience and consolidation status; no duplicate replay |
| AL-272-50 | Episodic/semantic/procedural memory lifecycle, source monitoring, reconstruction, false-recollection evaluation and governed consolidation coordination | Supplies typed memory/reconstruction status and source-monitoring receipts |
| AL-325 | Associative memory access, pattern completion/separation, relational retrieval and retrieval artifacts | Supplies candidate paths and relation/context matching; does not write canonical memory |
| AL-339 | Contextual knowledge retrieval, disambiguation, applicability and reconstruction integrity governance | Supplies contextual retrieval evidence packet, ambiguity and reconstruction status |
| AL-050 / AL-074 | Evidence/provenance lifecycle; canonical memory storage, indices, versions and persistence | Remain canonical provenance and memory-storage owners |
| AL-058 | Retrieval freshness, revalidation and invalidation | Supplies freshness verdicts; AL-371 does not calculate TTL/freshness |
| AL-149 / AL-207 | Event identity, temporal semantics and valid-time reasoning | Supply event identity, ordering and temporal applicability |
| AL-272-36 | Attention allocation, working-memory admission, demotion, eviction, protection and attention policy | Owns attention/admission/eviction decisions |
| AL-272-57 | Task-scoped working memory, cognitive workspace, context integration, compression, snapshot/replay and context reinstatement | Owns workspace state, integration, checkpoint and restoration |
| AL-335 | Cross-domain version/context compatibility and consumer eligibility | Supplies compatibility findings; AL-371 does not create version policy |
| AL-130 | Provenance, event trace and reproducible replay | Supplies event and derivation refs; no second trace store |
| AL-352 | Cross-owner knowledge consolidation fidelity and epistemic preservation | Supplies source/transformation preservation findings |
| AL-357 | Cross-temporal intention persistence and return-to-pursuit continuity | Supplies intention/commitment continuity; AL-371 does not manage goals |
| AL-368 / AL-369 | Query/context/logic isolation; inference-path coverage and explanation verifiability | Supply context and derivation assurance where consumed by workspace items |

### AL-371 owns

1. A read-only audit contract for the memory-candidate → workspace-admission → workspace-integration → lifecycle-transition → context-restoration boundary.
2. Exact identity and version continuity between retrieved memory object, candidate, active workspace item, compressed representation, checkpoint and restored item.
3. Preservation of epistemic type and source attribution through every workspace representation.
4. Verification that admission, deferral, demotion, eviction and restoration decisions have canonical owner receipts and policy references.
5. Verification of protected-context and unresolved-dependency continuity across capacity pressure, interruption and task switching.
6. Detection of stale, inaccessible, context-incompatible, superseded or temporally invalid memory entering active workspace state.
7. Detection of semantic promotion: retrieved/reconstructed/inferred content silently becoming direct observation, canonical knowledge, current fact or current intention.
8. Detection of context contamination between tasks, episodes, users, security domains or workspace revisions.
9. Read-only reporting of missing handoff fields, incompatible owner receipts and restoration gaps.

### AL-371 explicitly does NOT own

- memory search, indexing, retrieval ranking, pattern completion/separation, source resolution or memory admission to canonical storage;
- event segmentation, episode construction, identity resolution or temporal ordering;
- working-memory capacity management, attention allocation, selection, prioritization, demotion or eviction policy;
- workspace creation, mutation, compression, snapshot writing, checkpoint execution, replay or restoration execution;
- provenance graph, evidence store, canonical memory, knowledge graph, event ledger or working-memory database;
- goal/intent persistence, prospective-memory scheduling, task orchestration or execution authority;
- confidence calculation, truth adjudication, source reliability estimation or epistemic status promotion;
- response generation, explanation generation or downstream policy enforcement.

When an owner receipt is missing, AL-371 reports UNKNOWN/INCOMPLETE. It never fabricates a memory item, fills a missing dependency, restores a workspace, changes a candidate's epistemic status or authorizes admission.

## 3. Why the seam requires an independent audit

The canonical components are individually specified, but the boundary has distinct failure modes:

1. Retrieval returns a candidate with status RECONSTRUCTED; workspace integration displays it as a direct memory.
2. A memory candidate's source reference is retained in long-term memory but dropped from its compact workspace pointer.
3. A candidate is admitted using a retrieval score as though it were epistemic confidence.
4. The workspace receives a current-looking summary of a superseded memory version.
5. A task switch restores the correct workspace ID but the wrong workspace revision.
6. A checkpoint preserves item text but loses the relations connecting it to the active task.
7. Compression retains a conclusion while dropping its exceptions, uncertainty and counterexamples.
8. An item marked UNKNOWN is rendered as a complete fact because the UI has no unknown state.
9. Two similar episodes are merged during context restoration even though episode identity remains unresolved.
10. A repeated event is treated as the same occurrence rather than a recurring event with distinct instances.
11. A reconstruction assembled from several source episodes is restored as one original episode.
12. An old intention or plan is restored as currently active without a current lifecycle receipt.
13. A memory item from one security/access scope is admitted to another workspace.
14. A protected dependency is evicted because its parent summary appears self-contained.
15. An unresolved question disappears during workspace compaction.
16. A deferred candidate is silently dropped from the queue.
17. An evicted item cannot be recovered because its canonical pointer or version was lost.
18. A stale active item survives source invalidation.
19. A workspace snapshot includes inconsistent versions from multiple owners.
20. A restored context is accepted without verifying the current task identity and consumer purpose.

These are not simply retrieval failures or attention-policy failures. They are cross-owner continuity failures between the canonical memory representation and the active cognitive workspace.

## 4. Core distinctions

- Retrieved memory candidate is not automatically admitted workspace content.
- Workspace admission is not canonical memory admission.
- Retrieval rank is not truth confidence, relevance approval or permission.
- Familiarity is not recollection; recollection is not source verification.
- Reconstructed content is not a direct event record.
- A compressed representation is not the original memory item.
- A pointer is not its payload; pointer resolution must be version-pinned.
- A workspace snapshot is not the current workspace.
- Restoring a workspace is not restoring the world state.
- Historical fact is not current fact.
- Historical intention is not current intention.
- An episode ID is not a recurring-event type ID.
- Temporal proximity is not causal order.
- Similarity is not identity.
- Missing source is not proof of absence.
- Eviction from working memory is not deletion from canonical memory.
- Deferral is not rejection.
- Demotion is not loss of truth status.
- Checkpoint creation is not checkpoint validity.
- Checkpoint validity is not restoration success.
- Restoration success is not semantic fidelity.
- A displayed summary is not evidence that all dependencies were restored.
- An unresolved dependency is not optional merely because its content is not visible.
- Workspace capacity pressure cannot override access control, safety, consent or protected-context policy.
- AL-371 audit success is bounded to inspected owner receipts and does not prove memory truth or cognitive completeness.

## 5. Formal audit model

For a task/workspace lifecycle (w), bind:

`W = (Q, R, A, I, L, C, S, X, V, P)`

where:
- (Q) — task identity, purpose, security/access scope and current context;
- (R) — canonical memory retrieval request, result set and exact candidate refs;
- (A) — attention/working-memory admission, deferral and priority decisions;
- (I) — active workspace item representations and typed bindings;
- (L) — lifecycle transitions: update, integration, compression, demotion, eviction and invalidation;
- (C) — checkpoint/snapshot and task-switch records;
- (S) — restoration request, restored workspace revision and unresolved items;
- (X) — source/derivation lineage, event/episode identity and temporal validity;
- (V) — exact owner, schema, policy, model, item and workspace versions;
- (P) — privacy, permission, protection and non-mutation evidence.

Audit relations:
- `CandidateBound(R,Q)`: every candidate is tied to exact retrieval request, task and purpose.
- `AdmittedByOwner(A,R)`: admission/deferral is supported by AL-272-36/57 owner decision.
- `RepresentationFaithful(I,R)`: workspace representation preserves source, epistemic type, scope and required properties.
- `LifecycleContinuous(L,I)`: every update/compression/demotion/eviction has a valid transition receipt and retained dependencies.
- `CheckpointBound(C,Q,I,V)`: checkpoint pins exact task/workspace/item versions and completeness.
- `RestorationFaithful(S,C,Q)`: restored state is compatible with current task and checkpoint, with gaps explicit.
- `AccessCompatible(R,A,I,S)`: access purpose and security scope are preserved at every boundary.
- `NoSemanticPromotion(R,I,S)`: retrieval/reconstruction/inference does not become a stronger epistemic class without canonical owner receipt.
- `ClosureKnown(W)`: all required items are active, deferred, evicted-with-recoverable-pointer, unavailable, invalidated or explicitly unknown.

Verdict is a vector:
`WorkspaceContinuity(W) = (identity, version, source, epistemic_type, temporal_scope, access, admission, representation, dependency, lifecycle, checkpoint, restoration, closure)`.

No scalar "memory continuity score" may conceal a failure dimension.

## 6. Required handoff contract

Every boundary record must preserve:
- producer owner and receiving owner;
- exact canonical object ID, object type and owner-issued version;
- retrieval request/cue ID and candidate ID;
- task, workspace, episode and active goal/intent refs where applicable;
- epistemic status: observed, user-stated, source-asserted, retrieved, reconstructed, inferred, hypothesis, simulation, unknown, conflicted, superseded;
- source/provenance refs and dependency lineage;
- temporal valid-time, event-time, recorded-time and clock uncertainty;
- context/domain/environment and applicability constraints;
- retrieval path, match evidence, exclusions and ambiguity;
- access policy, privacy classification and purpose;
- admission/deferral/demotion/eviction status and owner-issued reason;
- workspace item ID and representation schema/version;
- compression transform/version, omitted fields and preserved dependencies;
- protected status, mandatory dependencies and unresolved questions;
- checkpoint ID, workspace revision, item-set manifest and snapshot completeness;
- restoration request, consumer/task identity, restored revision and unresolved gaps;
- freshness/invalidation verdict and supersession lineage;
- exact owner acknowledgement and consumed fields.

A syntactically valid workspace pointer is insufficient if it resolves to an unpinned version, has missing provenance, or belongs to a different task/access scope.

## 7. Algorithms AL371.01–AL371.36

- **AL371.01 Pin task/workspace lifecycle:** bind task, workspace, security scope, purpose, active goal and current revision.
- **AL371.02 Resolve canonical owners:** map memory, retrieval, provenance, temporal, attention, workspace and restoration records to their owners.
- **AL371.03 Pin retrieval request:** capture exact cue, retrieval purpose, query context, search scope and policy version.
- **AL371.04 Pin candidate identity:** bind candidate to canonical memory object, object type, owner version and retrieval artifact.
- **AL371.05 Verify candidate epistemic type:** preserve observed, user-stated, source-asserted, retrieved, reconstructed, inferred, hypothesis, simulation and unknown labels.
- **AL371.06 Verify source lineage:** resolve source/provenance refs and common-origin dependencies without creating a provenance graph.
- **AL371.07 Verify retrieval completeness:** consume owner-declared search scope, truncation, ambiguity and unavailable-index status.
- **AL371.08 Verify temporal validity:** consume AL-058/149/207 freshness and event-time/valid-time semantics for the task's temporal target.
- **AL371.09 Verify context/applicability:** consume AL-339/335 context, domain, purpose and compatibility verdicts.
- **AL371.10 Verify access and privacy:** compare memory access policy, task purpose, workspace security scope and permitted projection.
- **AL371.11 Verify admission owner receipt:** require AL-272-36/57 decision, policy version, capacity and candidate disposition.
- **AL371.12 Verify admission semantics:** distinguish active admission, deferred, rejected, suppressed, staged and pending states.
- **AL371.13 Verify priority dimensions:** ensure relevance, urgency, safety, uncertainty, protection and resource cost remain separate owner-issued dimensions.
- **AL371.14 Verify workspace representation binding:** bind active item/pointer to exact canonical item/version and retrieval artifact.
- **AL371.15 Verify semantic preservation:** compare claim boundaries, polarity, modality, quantifiers, units, exceptions and uncertainty before/after integration.
- **AL371.16 Verify source-status preservation:** detect promotion of reconstruction/inference/hypothesis into direct observation or canonical fact.
- **AL371.17 Verify dependency closure:** enumerate required parent, child, source, relation, constraint and unresolved-question dependencies.
- **AL371.18 Verify contradiction preservation:** ensure incompatible memory items remain distinguishable and are not silently merged.
- **AL371.19 Verify episode identity continuity:** distinguish unique episode instances, recurring-event classes and reconstructed multi-episode composites.
- **AL371.20 Verify temporal/causal ordering:** consume owner-issued partial order and temporal intervals; never infer causal order from display order.
- **AL371.21 Verify compression transform receipt:** bind original representation, transform, output, version, omissions and semantic-preservation evidence.
- **AL371.22 Verify protected-context retention:** check mandatory task constraints, safety instructions, access restrictions and unresolved blockers against owner-issued protection.
- **AL371.23 Verify deferral continuity:** confirm deferred candidates retain stable identity, reason, review condition and recoverability.
- **AL371.24 Verify demotion/eviction continuity:** distinguish demotion, eviction and canonical deletion; verify exact owner lifecycle event and recoverable pointer.
- **AL371.25 Verify invalidation propagation:** ensure superseded, retracted, stale or access-revoked items cannot remain active as current.
- **AL371.26 Verify checkpoint manifest:** pin workspace revision, exact item versions, dependencies, omitted/deferred items and snapshot completeness.
- **AL371.27 Verify interruption/task-switch boundary:** bind source workspace, destination workspace, switch reason and suspended context.
- **AL371.28 Verify restoration request identity:** require exact intended task/workspace identity, revision and consumer purpose.
- **AL371.29 Verify restored revision:** compare restored item-set manifest and versions to checkpoint, allowing only owner-declared migrations.
- **AL371.30 Verify restoration semantic fidelity:** compare epistemic labels, provenance, dependencies, contradictions, uncertainty and temporal scope after restoration.
- **AL371.31 Verify current-context compatibility:** ensure historical items do not silently become current facts, permissions, goals or execution states.
- **AL371.32 Verify partial restoration disclosure:** preserve unavailable, corrupt, redacted, stale and non-restored items as explicit gaps.
- **AL371.33 Verify cross-task isolation:** detect leakage of private, unrelated or incompatible workspace content across task/user/security domains.
- **AL371.34 Reconcile owner receipts:** preserve conflicting memory, attention, workspace, freshness and temporal receipts; route without arbitration.
- **AL371.35 Produce lifecycle continuity matrix:** emit candidate-to-workspace-to-checkpoint-to-restoration mapping and per-field verdicts.
- **AL371.36 Produce deterministic read-only audit receipt:** pin inputs, classifications, omissions, owner routes and before/after non-mutation proof.

## 8. Invariants INV371-01–INV371-44

1. **INV371-01:** Every audit pins one exact task, workspace, purpose and security/access scope.
2. **INV371-02:** Every candidate resolves to one canonical memory owner and exact object/version or remains unresolved.
3. **INV371-03:** AL-371 creates no canonical memory, workspace, checkpoint, provenance or event record.
4. **INV371-04:** AL-023 remains canonical owner of internal memory retrieval and governed forgetting.
5. **INV371-05:** AL-118 remains owner of partial-cue candidate retrieval and verification.
6. **INV371-06:** AL-150 remains owner of event segmentation and episode continuity/reconstruction.
7. **INV371-07:** AL-272-50 remains owner of memory lifecycle coordination, source monitoring and reconstruction quality.
8. **INV371-08:** AL-325 remains owner of associative retrieval and pattern completion/separation.
9. **INV371-09:** AL-339 remains owner of contextual retrieval and reconstruction integrity governance.
10. **INV371-10:** AL-050/074 retain provenance and canonical memory persistence.
11. **INV371-11:** AL-058 retains retrieval freshness/revalidation/invalidation semantics.
12. **INV371-12:** AL-272-36 retains attention, admission, demotion and eviction policy ownership.
13. **INV371-13:** AL-272-57 retains working-memory/workspace integration, compression, checkpoint and restoration ownership.
14. **INV371-14:** AL-335 retains cross-owner version/context compatibility decisions.
15. **INV371-15:** AL-130 retains canonical event/provenance trace and replay ownership.
16. **INV371-16:** AL-352 retains cross-owner knowledge consolidation fidelity audit.
17. **INV371-17:** AL-357 retains goal/intention continuity across pursuit episodes.
18. **INV371-18:** Retrieval candidate status is never silently promoted by workspace admission.
19. **INV371-19:** Retrieval rank is not truth confidence, source authority or permission.
20. **INV371-20:** Reconstructed content is never represented as a direct original event.
21. **INV371-21:** Every workspace item/pointer preserves exact canonical object and version identity.
22. **INV371-22:** Every workspace item preserves source/provenance or explicit source-unknown status.
23. **INV371-23:** Every workspace item preserves epistemic type and uncertainty.
24. **INV371-24:** Context, domain, purpose and temporal applicability remain bound to the item.
25. **INV371-25:** Access restrictions and privacy classifications survive retrieval, admission, compression and restoration.
26. **INV371-26:** Admission, deferral, demotion and eviction require canonical owner receipts.
27. **INV371-27:** Relevance, urgency, safety, uncertainty, protection and resource cost are not collapsed into one score by the audit.
28. **INV371-28:** Compression records transform/version, omissions and semantic-preservation evidence.
29. **INV371-29:** Compression cannot silently remove exceptions, counterexamples, contradictions or unresolved dependencies.
30. **INV371-30:** Protected context cannot be evicted without an owner-authorized lifecycle transition.
31. **INV371-31:** Eviction from working memory is not canonical memory deletion.
32. **INV371-32:** Deferred candidates retain identity, reason, review condition and recoverability.
33. **INV371-33:** Stale, superseded, retracted or access-revoked items are not represented as current without owner revalidation.
34. **INV371-34:** Episode instances remain distinct from recurring-event classes and reconstructed composites.
35. **INV371-35:** Event time, valid time, recorded time and causal ordering remain distinct.
36. **INV371-36:** Checkpoint manifests pin exact workspace and item versions plus dependency closure status.
37. **INV371-37:** Restoration targets the exact task/workspace identity and revision or declares an owner-approved migration.
38. **INV371-38:** Restoration does not promote historical fact, intention, permission or execution state into current state.
39. **INV371-39:** Partial, corrupt, redacted and unavailable restoration components remain explicit.
40. **INV371-40:** Cross-task and cross-security-domain isolation is preserved.
41. **INV371-41:** Missing owner receipts remain UNKNOWN/INCOMPLETE, not inferred success.
42. **INV371-42:** Conflicting owner receipts remain visible and are routed, not arbitrated by AL-371.
43. **INV371-43:** Identical pinned inputs and audit rules produce deterministic classifications.
44. **INV371-44:** Before/after checks prove read-only behavior; uninspected boundaries remain explicit.

## 9. Ten transient read-only projections

1. **TaskWorkspaceIdentityProjection** — task, workspace, purpose, security scope, active goal and revision.
2. **MemoryCandidateLineageProjection** — retrieval request, cue, candidate, canonical object/version, source and retrieval path.
3. **EpistemicStatusProjection** — observed/user-stated/source-asserted/retrieved/reconstructed/inferred/hypothesis/simulation/unknown status.
4. **AdmissionDispositionProjection** — owner decision, active/deferred/rejected/suppressed state, priority dimensions and policy version.
5. **WorkspaceRepresentationProjection** — pointer/item identity, exact source version, semantic fields, uncertainty and access scope.
6. **DependencyAndConflictProjection** — parent/source/relation/constraint dependencies, unresolved questions and conflicting candidates.
7. **LifecycleTransitionProjection** — update, compression, demotion, eviction, invalidation, protection and recoverability.
8. **CheckpointManifestProjection** — checkpoint/workspace revisions, exact item set, dependencies, omissions and completeness.
9. **RestorationFidelityProjection** — target identity, restored revision, migrations, unavailable components and semantic comparison.
10. **MemoryWorkspaceContinuityProjection** — end-to-end candidate-to-restored-item matrix, verdict vector, owner routes and non-mutation proof.

All projections are request-scoped, transient and read-only. They are not another memory index, working-memory store, checkpoint manifest, scheduler or provenance graph.

## 10. Verdict vocabulary

- **CONFORMANT_WITHIN_PINNED_SCOPE** — inspected transitions preserve required identity, semantics, provenance, access and lifecycle state.
- **CANONICAL_OBJECT_UNRESOLVED** — candidate does not resolve to one canonical object/version.
- **RETRIEVAL_RECEIPT_INCOMPLETE** — retrieval scope, cue path, candidate status or truncation is unavailable.
- **EPISTEMIC_STATUS_PROMOTION** — retrieved/reconstructed/inferred content is represented as a stronger epistemic class without owner receipt.
- **PROVENANCE_ORIGIN_LOSS** — source or dependency lineage is missing or altered.
- **TEMPORAL_APPLICABILITY_FAILURE** — item is stale, out of interval or event ordering is unsupported.
- **CONTEXT_OR_PURPOSE_MISMATCH** — item is incompatible with current task, domain or consumer purpose.
- **ACCESS_SCOPE_VIOLATION** — privacy/access policy is not preserved.
- **ADMISSION_RECEIPT_MISSING** — workspace admission lacks canonical owner decision.
- **WORKSPACE_BINDING_MISMATCH** — active item/pointer resolves to wrong canonical version.
- **SEMANTIC_COMPRESSION_LOSS** — compression removed required qualifiers, uncertainty, exceptions or dependencies.
- **DEPENDENCY_CLOSURE_GAP** — required parent/source/constraint/question dependency is missing.
- **CONFLICT_OR_EPISODE_COLLAPSE** — distinct episodes or incompatible candidates were merged without owner evidence.
- **PROTECTED_CONTEXT_LOSS** — protected item or mandatory dependency was dropped.
- **DEFERRED_ITEM_DISAPPEARANCE** — deferred candidate lacks recoverable identity or review condition.
- **EVICTION_DELETE_CONFUSION** — workspace eviction is represented as canonical deletion or vice versa.
- **CHECKPOINT_MANIFEST_MISMATCH** — checkpoint does not pin the actual item/version set.
- **RESTORATION_REVISION_MISMATCH** — restored workspace does not match target revision or approved migration.
- **RESTORATION_SEMANTIC_DRIFT** — restored item has changed source, epistemic type, temporal scope or dependencies.
- **CURRENT_STATE_PROMOTION** — historical memory becomes current fact/goal/permission/execution without owner transition.
- **CROSS_TASK_LEAKAGE** — unrelated or restricted context crosses task/security boundary.
- **PARTIAL_OR_UNKNOWN** — unavailable, redacted, corrupt or uninspected component remains unresolved.
- **OWNER_RECEIPT_CONFLICT** — canonical owners provide incompatible statuses or versions.
- **NOT_ASSESSED / NOT_APPLICABLE** — explicitly recorded where appropriate.

No universal memory-continuity score is permitted. A lifecycle is complete only when each candidate has an explicit terminal/current disposition and each restoration gap is disclosed.

## 11. Cross-owner protocol

1. AL-023/118/325 supply canonical memory retrieval candidates and retrieval artifacts.
2. AL-150 supplies event/episode identity, segmentation and sequence receipts.
3. AL-218/272-50 supply memory type, source monitoring, reconstruction and consolidation status.
4. AL-050/074 supply source/provenance and canonical item/version refs.
5. AL-058 supplies freshness/revalidation/invalidation verdicts.
6. AL-149/207 supply event/time identity and temporal semantics.
7. AL-339 supplies context, applicability, reconstruction integrity and retrieval evidence packet.
8. AL-272-36 supplies admission, deferral, demotion, eviction and protection receipts.
9. AL-272-57 supplies workspace item, integration, compression, checkpoint, snapshot and restoration receipts.
10. AL-335 supplies version/context compatibility verdicts.
11. AL-130 supplies event/trace/replay refs.
12. AL-352 supplies consolidation fidelity findings.
13. AL-357 supplies intention/commitment continuity where workspace items reference goals or obligations.
14. AL-368/369 supply context/logic and inference-path assurance where applicable.

Each receipt must include owner, object/version, contract version, task/workspace binding, temporal scope, status, completeness, consumed fields and stable reference. NOT_SUPPORTED/UNKNOWN must remain explicit.

## 12. Failure handling and resource bounds

- Missing canonical object/version → CANONICAL_OBJECT_UNRESOLVED.
- Missing admission receipt → ADMISSION_RECEIPT_MISSING; do not infer admission from display.
- Stale or invalidated memory → TEMPORAL_APPLICABILITY_FAILURE; do not silently substitute latest.
- Access denial → ACCESS_SCOPE_VIOLATION or PARTIAL; do not retry with broader privilege.
- Missing source lineage → PROVENANCE_ORIGIN_LOSS.
- Compression receipt missing → cannot assert semantic preservation.
- Checkpoint manifest missing → CHECKPOINT_MANIFEST_MISMATCH.
- Partial restore → preserve restored and missing sets separately.
- Conflicting owner receipts → OWNER_RECEIPT_CONFLICT; route without arbitration.
- Audit resource exhaustion → PARTIAL with inspected/uninspected boundary.
- Privacy redaction → preserve redaction and limitation; do not expose restricted content.
- Audit itself must be bounded by maximum candidates, transitions, dependency depth, checkpoint size, task count, CPU/memory/time budget.

## 13. Research and evidence discipline

Research 70 supports the functional importance of contextual cues, source monitoring, content/context separation, and controlled working-memory admission. These findings are translated as testable engineering hypotheses, not as claims that IThink reproduces a biological memory circuit.

Every transferred finding must preserve:
- studied population/system and task;
- operational definition of recall, reconstruction, source attribution or working-memory gating;
- encoding/retrieval conditions and context overlap;
- whether source attribution was directly remembered or reconstructively guessed;
- outcome measure, sample size, uncertainty and limitations;
- transfer assumption to a software workspace and independent validation status.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 70: WRITTEN.
- EXP-284: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact cross-owner receipts require confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-371 finding means only that the inspected candidate-to-workspace lifecycle preserves the declared properties for pinned task/workspace versions. It does not prove that the underlying memory is true, that retrieval is complete, that attention selection is optimal, that the workspace contains every cognitively relevant item, or that biological episodic memory has been reproduced.
