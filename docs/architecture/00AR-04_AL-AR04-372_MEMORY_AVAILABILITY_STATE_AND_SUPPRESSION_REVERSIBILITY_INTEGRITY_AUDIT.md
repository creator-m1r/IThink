# AL-AR04-372 — Memory Availability State & Suppression Reversibility Integrity Audit

**ID:** AL-AR04-372  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-371  
**Research:** 71  
**Validation plan:** EXP-285  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-372 is a read-only, cross-owner assurance audit of the integrity of memory availability states and the reversibility/containment of selective access restrictions. It verifies that IThink can distinguish:

- a memory that was not selected for the current task;
- a candidate that was not retrieved under a particular cue or search protocol;
- a candidate temporarily suppressed to resolve competition;
- a memory outside the active workspace but still canonically retained and recoverable;
- a candidate deferred by a retrieval/attention policy;
- a source that is inaccessible because of permissions, unavailable storage, or failed indexing;
- a memory that has been superseded, retracted, deleted or invalidated by its canonical owner;
- a state whose cause is unknown or not yet assessed.

The audit checks whether any suppression or reduced-access state is bound to an exact target, purpose, context, policy, scope, duration/review condition and owner receipt; whether it is reversible under a valid changed cue/context or explicit authorized request; and whether its effects remain contained rather than silently altering canonical memory, unrelated memories, evidence status or other tasks.

AL-372 does not implement memory activation, inhibition, suppression, retrieval, forgetting, prioritization, rehearsal, restoration or reactivation. It audits receipts from existing owners.

### Central question

Can IThink prove, for every observed decrease in memory availability, what exactly became less accessible, why, under which task/context/policy, what remained intact, what would release or review the restriction, and whether a later valid retrieval can recover the same canonical memory without unauthorized state mutation?

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-372 relationship |
|---|---|---|
| AL-023 | Long-term memory retrieval, spacing, consolidation and governed forgetting | Supplies canonical retrieval/lifecycle records; no duplicate memory engine |
| AL-118 | Partial-cue retrieval, candidate verification, pattern completion/separation | Supplies cue-specific retrieval and candidate evidence |
| AL-150 | Event segmentation, episodic identity and temporal continuity | Supplies episode identity and temporal context |
| AL-218 | Experience/causal memory and validated consolidation | Supplies validated experience/consolidation state |
| AL-272-50 | Episodic/semantic/procedural memory lifecycle, source monitoring and reconstruction | Supplies memory class, source status and canonical lifecycle evidence |
| AL-325 | Associative access, cue activation, candidate ranking, interference from frequent associations, bounded activation propagation | Owns associative activation/search; AL-372 consumes its artifacts |
| AL-338 | Longitudinal retention, proactive/retroactive interference, retrieval competition vs canonical loss | Owns claim-level interference verification; AL-372 consumes its diagnoses and preserves UNKNOWN |
| AL-272-36 | Attention, active-set selection, distraction suppression, deferral and working-memory transitions | Owns attention decisions and workspace-level suppression |
| AL-272-57 | Workspace gating, active-set maintenance, deactivation, checkpointing and context reinstatement | Owns task-scoped workspace availability and restoration |
| AL-109 | Attention economy, tested selectivity/suppression, residual interference and resource governance | Supplies attention/suppression evaluation; no duplicate suppression policy |
| AL-219 / AL-246 | Attention/salience mechanisms and attention-control governance | Supply priority/control contracts |
| AL-058 | Freshness, revalidation and invalidation | Supplies freshness and invalidation status |
| AL-050 / AL-074 | Evidence provenance and canonical memory persistence | Supply source/version and persistence receipts |
| AL-130 | Event trace, provenance and reproducible replay | Supplies trace refs; no second trace store |
| AL-335 | Context/version compatibility and consumer eligibility | Supplies compatibility verdicts |
| AL-352 | Consolidation fidelity and epistemic preservation | Supplies preservation findings |
| AL-371 | Memory-to-workspace admission and context-restoration continuity | Supplies candidate/workspace boundary continuity findings |

### AL-372 owns

1. A read-only audit contract for cross-owner memory-availability state transitions.
2. Distinction between selection, non-retrieval, temporary suppression, workspace deactivation, deferral, access denial, canonical invalidation and confirmed deletion.
3. Verification that any suppression record binds exact target identity/version, scope, purpose, initiating owner, policy version, context, start time, review/release condition and affected access pathways.
4. Verification that suppression does not silently rewrite canonical memory, provenance, source status, confidence, evidence or unrelated items.
5. Verification that reactivation/release is supported by a canonical owner receipt and current task/context compatibility.
6. Verification that suppression remains local to its declared scope and does not become a global or cross-task ban.
7. Verification that repeated selection of one candidate does not cause unobserved, permanent loss of competitors.
8. Detection of suppression without measured selectivity, suppression without a release path, indefinite deferral, stale restrictions, and false claims of memory loss or successful recovery.
9. Read-only reporting of unknown causal mechanism, incomplete observability and conflicting owner receipts.

### AL-372 explicitly does NOT own

- memory search, indexing, retrieval ranking, associative activation, spreading activation, pattern completion/separation or candidate generation;
- attention allocation, salience estimation, priority scoring, inhibition, suppression policy, focus control or workspace capacity;
- canonical memory mutation, deletion, forgetting, reconsolidation, rehearsal, consolidation or memory restoration;
- source reliability, truth adjudication, evidence confidence or belief revision;
- a suppression registry, memory availability database, memory graph, event ledger, inhibition engine, scheduler or activation controller;
- policy authorization, privacy/access grants, safety override, goal arbitration or human approval;
- causal diagnosis of a biological or software inhibition mechanism.

If a record cannot distinguish temporary non-selection from suppression or canonical loss, AL-372 returns UNKNOWN/INCOMPLETE. It must not infer the hidden mechanism from retrieval failure alone.

## 3. Architectural gap and rationale

The existing architecture already models candidate activation and bounded associative search (AL-325), proactive/retroactive interference and retrieval competition versus canonical loss (AL-338), selective attention and distraction suppression (AL-272-36), workspace deactivation and restoration (AL-272-57), and measured selectivity/residual interference (AL-109).

The remaining assurance seam is not another activation algorithm. It is the integrity of the *availability state itself* across owners and over time:

1. A candidate is not selected in one task, but a consumer interprets it as globally suppressed.
2. A local attention suppression is mistaken for long-term memory inhibition.
3. A retrieval failure under one cue is reported as canonical deletion.
4. A temporary suppression has no expiry, review trigger or release receipt.
5. A repeated retrieval policy suppresses competitors without recording which items were affected.
6. A safety-critical or newly relevant item remains hidden by an old suppression decision.
7. A suppressed candidate is later selected, but the prior restriction remains active in another retrieval path.
8. Suppression of one representation unintentionally suppresses its source, parent, counterexample or related but non-equivalent item.
9. A suppression label migrates across contexts, tasks, domains or users without authorization.
10. A successful reactivation is claimed even though the recovered object is a different version or a derived reconstruction.
11. A system reports "forgotten" when it has only been deactivated from working memory.
12. A system reports "available" because the canonical record exists, although all permitted retrieval paths are blocked.

AL-372 verifies that these states remain explicit, scoped, time-bounded or reviewable, reversible where policy promises reversibility, and traceable to their canonical owners.

## 4. Core distinctions

- Not selected ≠ suppressed.
- Not retrieved ≠ unavailable.
- Retrieval failure ≠ canonical loss.
- Retrieval competition ≠ inhibition proven.
- Behavioral forgetting ≠ deletion.
- Workspace deactivation ≠ long-term memory suppression.
- Suppression ≠ deletion.
- Suppression ≠ supersession.
- Deferred ≠ rejected.
- Inaccessible by permission ≠ forgotten.
- Missing index entry ≠ absent canonical object.
- Canonical existence ≠ practical retrievability.
- A suppression request ≠ suppression successfully executed.
- A suppression receipt ≠ proof of selectivity.
- A target being suppressed ≠ every associated item being suppressed.
- Lower retrieval rank ≠ reduced memory strength.
- Repeated retrieval of one item ≠ authorization to suppress all competitors.
- A release condition ≠ release event.
- Expiry time reached ≠ restriction actually released.
- Reactivation requested ≠ reactivation completed.
- Candidate recovered ≠ exact canonical target recovered.
- A new cue succeeding ≠ previous suppression mechanism identified.
- An explicit user request to retrieve ≠ permission to bypass privacy/access controls.
- A safety-critical cue ≠ ordinary competing candidate.
- A historical suppression decision ≠ current valid restriction.
- Unknown mechanism ≠ evidence of no suppression.
- A finite successful retrieval test ≠ proof of universal availability.
- Biological inhibitory control findings ≠ direct software implementation instructions.

## 5. Formal audit model

For a target memory (m), task/context (q), and availability lifecycle (a), bind:

`A = (M, Q, C, D, S, R, X, V, P)`

where:
- (M) — canonical memory object, exact version, type and provenance;
- (Q) — task, query, cue, intended purpose and consumer;
- (C) — context, domain, temporal scope and access boundary;
- (D) — selection/defer/suppress/deactivate decision and issuing owner;
- (S) — suppression/availability state, scope, affected paths and lifecycle;
- (R) — review, release, reactivation or revalidation event;
- (X) — retrieval attempts, outcomes, alternative cues and source trace;
- (V) — owner, policy, schema, index and memory versions;
- (P) — permissions, protected status, safety constraints and non-mutation evidence.

The audit evaluates:

- `TargetBound(D,M)`: decision refers to exact target object/version, not a fuzzy class or unpinned alias.
- `PurposeBound(D,Q)`: decision is tied to the exact task, query and purpose.
- `ScopeBound(S,C)`: restriction applies only to declared contexts, tasks, consumers and retrieval paths.
- `MechanismKnown(S)`: mechanism/status is owner-issued or explicitly UNKNOWN.
- `SelectivityMeasured(S,X)`: affected target and non-target/competitor outcomes are measured where suppression effectiveness is claimed.
- `CanonicalStatePreserved(M)`: audit and workspace suppression do not mutate canonical object/provenance unless a canonical memory owner separately records a governed change.
- `ReleaseDefined(S,R)`: review/release condition and responsible owner are explicit.
- `ReactivationFaithful(R,M)`: reactivated item resolves to the same canonical target/version or declares an owner-approved migration.
- `SafetyAndAccessPreserved(P,S)`: suppression cannot override safety, privacy, access or mandatory policy.
- `NoCrossScopeLeakage(S,C)`: restriction is not applied outside its declared scope.
- `AvailabilityDispositionKnown(A)`: each candidate has a declared state or remains UNKNOWN.

The audit verdict is a vector, not a scalar:

`AvailabilityIntegrity(A) = (identity, purpose, scope, state, mechanism, selectivity, canonical_preservation, release, reactivation, safety, access, temporal_validity, observability)`.

No single availability score may conceal an unknown or failed dimension.

## 6. Availability state vocabulary

These labels describe observed owner states; AL-372 does not create or enforce the state machine.

| State | Meaning | Required evidence |
|---|---|---|
| NOT_SELECTED | Candidate was considered or eligible but not chosen | Selection decision and exact task |
| NOT_RETRIEVED | No candidate returned under a pinned query/cue/protocol | Query/cue, search scope, truncation and index status |
| CANDIDATE_UNRESOLVED | Candidate identity or canonical target is ambiguous | Candidate artifact and unresolved identity |
| DEFERRED | Decision postponed under a policy | Owner receipt, reason and review condition |
| WORKSPACE_DEACTIVATED | Removed from active task workspace, canonical memory remains referenced | AL-272-57 transition/checkpoint |
| LOCALLY_SUPPRESSED | Owner explicitly reduced access within a bounded local scope | Target, scope, policy, start, affected path, release condition |
| RETRIEVAL_COMPETITION | Competing candidates affect retrieval outcome; no inhibition mechanism inferred | AL-325 artifact and/or AL-338 evidence |
| ACCESS_DENIED | Consumer cannot access under current permission/purpose | Access decision and policy version |
| SOURCE_UNAVAILABLE | Storage/index/source cannot currently be reached | Owner availability/error receipt |
| STALE_OR_INVALIDATED | Owner freshness/invalidation verdict makes use ineligible | AL-058 and canonical owner receipt |
| SUPERSEDED | A newer canonical revision replaces a prior one under governed lifecycle | Owner-issued supersession lineage |
| DELETED_CONFIRMED | Canonical owner records deletion | Deletion event and version |
| REACTIVATION_PENDING | Valid release/reactivation request exists but completion is not proven | Request ID, target, responsible owner |
| REACTIVATED | Restriction released and exact target is accessible under valid current context | Release receipt and successful exact-target retrieval |
| UNKNOWN_INCOMPLETE | Evidence cannot discriminate among states | Explicit missing fields and uninspected boundaries |

No downstream consumer may collapse NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED and DELETED_CONFIRMED into one generic "unavailable" status without retaining the underlying typed state.

## 7. Required suppression/release contract

Where an owner supports a suppression or restricted-availability record, AL-372 expects these fields to be inspectable:

- stable suppression/decision ID;
- exact target canonical object ID, type and version;
- target scope: single item, relation/path, category or context; wildcard scopes require explicit justification and limits;
- initiating owner and authorized policy/version;
- initiating task, query, cue, consumer and purpose;
- context/domain/environment and security/access scope;
- state before and after the decision;
- reason class: competition management, workspace deactivation, distraction control, access policy, user-directed restriction, canonical lifecycle or unknown;
- affected retrieval pathways and unaffected pathways, if known;
- start time, event time, valid interval, clock uncertainty;
- expected duration, review time, expiry semantics or explicit no-expiry rationale;
- release condition and responsible owner;
- protected/non-suppressible status and safety override route;
- evidence of selectivity and residual interference, if effectiveness is claimed;
- canonical memory before/after identity and version evidence;
- related/competing items and dependency effects;
- later retrieval attempts, alternative cues and outcomes;
- release/reactivation request and owner-issued completion receipt;
- policy/schema/index versions and audit trace.

A missing field does not cause AL-372 to invent a default. It yields the relevant UNKNOWN/INCOMPLETE verdict.

## 8. Algorithms AL372.01–AL372.36

- **AL372.01 Pin audit target:** bind canonical memory object/version, task, query, cue, consumer, purpose and access scope.
- **AL372.02 Resolve availability owners:** map every observed state/transition to its canonical memory, retrieval, attention, workspace or access owner.
- **AL372.03 Normalize state labels:** preserve raw owner labels and map them to the typed vocabulary without changing source records.
- **AL372.04 Distinguish non-selection:** verify that absence from selected results is not reported as suppression or loss.
- **AL372.05 Distinguish cue-specific non-retrieval:** pin query/cue/protocol and verify search completeness, truncation and index state.
- **AL372.06 Distinguish retrieval competition:** consume AL-325/338 candidate and interference evidence without inferring inhibition.
- **AL372.07 Distinguish workspace deactivation:** verify AL-272-57 deactivation/checkpoint receipts and canonical memory persistence separately.
- **AL372.08 Distinguish local suppression:** require an owner-issued restriction state and exact local scope.
- **AL372.09 Distinguish access denial:** consume permission/purpose decision; never relabel it as forgetting.
- **AL372.10 Distinguish source/index unavailability:** inspect storage/index/source availability receipts and keep canonical existence separate.
- **AL372.11 Distinguish supersession/deletion:** require canonical lifecycle events, exact versions and lineage.
- **AL372.12 Verify suppression target identity:** bind exact object/version or preserve unresolved alias/candidate ambiguity.
- **AL372.13 Verify suppression scope:** enumerate task, context, domain, user/consumer and retrieval pathways affected.
- **AL372.14 Verify suppression reason and authority:** consume owner-issued rationale, policy version and authority receipt.
- **AL372.15 Verify temporal bounds:** compare event time, valid interval, review time, expiry and clock uncertainty.
- **AL372.16 Verify release condition:** require a named owner and observable condition or explicit governed no-release state.
- **AL372.17 Verify selectivity evidence:** compare target and competitor outcomes; distinguish measured suppression from untested filtering.
- **AL372.18 Verify residual interference:** preserve residual competitor activation/error and test conditions where supplied.
- **AL372.19 Verify non-target preservation:** check whether associated but non-equivalent memories were unintentionally affected.
- **AL372.20 Verify canonical non-mutation:** compare canonical identity/version/provenance before and after local suppression or audit.
- **AL372.21 Verify cross-context containment:** ensure local suppression does not propagate to unrelated task/domain/context.
- **AL372.22 Verify protected-item handling:** ensure mandatory safety, user, legal, access and unresolved critical information cannot be silently hidden.
- **AL372.23 Verify new-evidence override route:** detect stale restrictions that mask materially new evidence or explicit authorized retrieval.
- **AL372.24 Verify repeated-selection side effects:** detect cumulative competitor inaccessibility after repeated target selection.
- **AL372.25 Verify anti-starvation/review:** inspect deferred/suppressed item aging and owner-issued review receipts without scheduling review itself.
- **AL372.26 Verify release request identity:** bind request to exact suppression/target/task and authorized requester.
- **AL372.27 Verify release execution receipt:** distinguish release requested, approved, executed and verified.
- **AL372.28 Verify reactivation fidelity:** require same canonical target/version or declared migration, provenance and epistemic status.
- **AL372.29 Verify alternate-cue recovery:** consume independent valid cue attempts and preserve cue-specific success/failure.
- **AL372.30 Verify restoration across consumers:** compare all relevant retrieval/workspace paths for stale residual restrictions.
- **AL372.31 Verify state transition chronology:** order suppression, review, policy change, invalidation, release and reactivation by owner event times.
- **AL372.32 Verify mechanism uncertainty:** separate observed behavior from inferred inhibition/interference mechanism and retain alternative explanations.
- **AL372.33 Reconcile cross-owner state conflicts:** preserve conflicting memory, retrieval, attention, workspace and access receipts without arbitration.
- **AL372.34 Verify failure and partial observability:** account for missing indices, unavailable sources, redaction, truncation and resource exhaustion.
- **AL372.35 Produce availability/reversibility matrix:** emit target-by-context state, scope, reason, duration, release path and evidence coverage.
- **AL372.36 Produce deterministic read-only audit receipt:** pin inputs, verdict vector, owner routes, unknowns and before/after non-mutation evidence.

## 9. Invariants INV372-01–INV372-44

1. **INV372-01:** Every audit pins exact canonical target identity/version or reports unresolved identity.
2. **INV372-02:** Every state is bound to exact task/query/cue/consumer/purpose where those dimensions apply.
3. **INV372-03:** NOT_SELECTED is never silently relabelled LOCALLY_SUPPRESSED.
4. **INV372-04:** NOT_RETRIEVED under one cue is never proof of canonical loss.
5. **INV372-05:** Retrieval competition is not proof of inhibitory suppression.
6. **INV372-06:** WORKSPACE_DEACTIVATED is distinct from long-term memory suppression or deletion.
7. **INV372-07:** ACCESS_DENIED and SOURCE_UNAVAILABLE remain distinct from forgetting.
8. **INV372-08:** SUPERSEDED and DELETED_CONFIRMED require canonical owner lifecycle receipts.
9. **INV372-09:** UNKNOWN/INCOMPLETE is preserved whenever evidence cannot distinguish states.
10. **INV372-10:** AL-372 does not create or mutate canonical availability/suppression state.
11. **INV372-11:** AL-023 remains canonical owner of long-term memory retrieval and governed forgetting.
12. **INV372-12:** AL-118 remains owner of partial-cue retrieval and candidate verification.
13. **INV372-13:** AL-325 remains owner of associative activation, ranking and bounded propagation.
14. **INV372-14:** AL-338 remains owner of longitudinal retention/interference claim verification.
15. **INV372-15:** AL-272-36 remains owner of attention and distraction-suppression decisions.
16. **INV372-16:** AL-272-57 remains owner of workspace deactivation, checkpoint and context reinstatement.
17. **INV372-17:** AL-109 remains owner of attention economy, selectivity testing and residual-interference evaluation.
18. **INV372-18:** AL-058 remains owner of freshness/revalidation/invalidation.
19. **INV372-19:** Suppression binds exact target/version and does not silently expand from one item to a class.
20. **INV372-20:** Suppression binds exact context, purpose, consumer and retrieval paths.
21. **INV372-21:** Suppression reason and policy version are owner-issued or UNKNOWN.
22. **INV372-22:** Suppression start, temporal bounds and review/release semantics are explicit or UNKNOWN.
23. **INV372-23:** A suppression state without a release/review path cannot be called reversible.
24. **INV372-24:** A release condition is not equivalent to a completed release event.
25. **INV372-25:** A release request is not equivalent to successful reactivation.
26. **INV372-26:** Reactivation resolves to the same canonical target/version or declares an owner-approved migration.
27. **INV372-27:** Recovered content preserves provenance, epistemic type, temporal scope and access restrictions.
28. **INV372-28:** A new cue's success does not retroactively prove the cause of prior retrieval failure.
29. **INV372-29:** Selectivity claims require target and non-target outcome evidence under a declared protocol.
30. **INV372-30:** Suppression effectiveness and residual interference remain separately reported.
31. **INV372-31:** Related but non-equivalent memories are not silently suppressed as one target.
32. **INV372-32:** Canonical memory and provenance remain unchanged by workspace-level suppression.
33. **INV372-33:** Local restrictions do not propagate across tasks, users, domains or contexts without owner authorization.
34. **INV372-34:** Mandatory safety, access, privacy and protected-context controls cannot be bypassed by ordinary activation priority.
35. **INV372-35:** Materially new evidence and authorized retrieval have an explicit re-evaluation route.
36. **INV372-36:** Repeated selection cannot silently create permanent competitor loss.
37. **INV372-37:** Deferred/suppressed items retain stable identity and review/release metadata where promised.
38. **INV372-38:** Expiry/review time reached does not prove that the owner executed release.
39. **INV372-39:** State transitions preserve event time, valid time, recorded time and policy version.
40. **INV372-40:** Cross-owner conflicting receipts remain visible and are not arbitrated by AL-372.
41. **INV372-41:** Missing, redacted, truncated or unavailable evidence remains explicit.
42. **INV372-42:** Finite retrieval success does not prove universal memory availability.
43. **INV372-43:** Identical pinned inputs and rules yield deterministic classifications.
44. **INV372-44:** Before/after checks establish read-only behavior; uninspected pathways remain unverified.

## 10. Ten transient read-only projections

1. **AvailabilityTargetProjection** — canonical target identity/version, type, provenance and task/cue binding.
2. **AvailabilityStateProjection** — raw owner state and normalized typed availability classification.
3. **RetrievalOutcomeProjection** — query/cue, candidate set, exclusions, truncation, alternative cues and outcome.
4. **SuppressionScopeProjection** — target scope, affected pathways, task/context/domain/consumer and policy version.
5. **SuppressionTemporalProjection** — start, valid interval, review, expiry, event/recorded time and clock uncertainty.
6. **SelectivityEvidenceProjection** — target vs competitor outcomes, measured filtering, residual interference and protocol.
7. **CanonicalPreservationProjection** — before/after memory identity, version, provenance and lifecycle event.
8. **ReleaseAndReactivationProjection** — release condition, request, authorization, execution receipt and exact-target recovery.
9. **CrossOwnerConflictProjection** — inconsistent owner states, missing receipts and unresolved mechanisms.
10. **AvailabilityReversibilityProjection** — end-to-end state/scope/release/recovery matrix and verdict vector.

All projections are request-scoped, transient and read-only. They do not form a suppression registry, memory index, activation controller, event ledger or scheduler.

## 11. Verdict vocabulary

- **CONFORMANT_WITHIN_PINNED_SCOPE** — observed availability transitions preserve target, scope, policy and release semantics.
- **TARGET_IDENTITY_UNRESOLVED** — state cannot be bound to exact canonical target/version.
- **NON_SELECTION_MISLABELLED_AS_SUPPRESSION** — no selection receipt was incorrectly interpreted as active suppression.
- **CUE_FAILURE_MISLABELLED_AS_MEMORY_LOSS** — failed retrieval under a pinned cue was reported as canonical loss.
- **COMPETITION_MISLABELLED_AS_INHIBITION** — retrieval competition was presented as proven inhibitory mechanism.
- **WORKSPACE_DEACTIVATION_MISLABELLED_AS_FORGETTING** — task-local deactivation was reported as long-term loss.
- **ACCESS_FAILURE_MISLABELLED_AS_FORGETTING** — permission/source/index failure was collapsed into forgetting.
- **CANONICAL_LOSS_UNPROVEN** — deletion/overwrite/supersession lacks canonical lifecycle evidence.
- **SUPPRESSION_RECEIPT_MISSING** — restriction is claimed without owner-issued record.
- **SUPPRESSION_SCOPE_OVERBROAD** — restriction affects targets/contexts/pathways outside declared scope.
- **SUPPRESSION_POLICY_UNBOUND** — reason, authority or policy version is missing.
- **SUPPRESSION_DURATION_UNBOUNDED** — no valid review/release semantics or rationale.
- **REVERSIBILITY_UNPROVEN** — release path is missing or not testable.
- **SELECTIVITY_UNMEASURED** — suppression/filtering is claimed without target/non-target measurement.
- **RESIDUAL_INTERFERENCE_UNDISCLOSED** — remaining competitor effects are omitted.
- **NON_TARGET_MEMORY_AFFECTED** — unrelated or non-equivalent memory appears affected.
- **CANONICAL_MEMORY_MUTATION** — local suppression/audit changed canonical memory without owner lifecycle receipt.
- **CROSS_CONTEXT_SUPPRESSION_LEAKAGE** — restriction propagated beyond declared context.
- **PROTECTED_ITEM_HIDDEN** — mandatory/safety-critical information was suppressed without valid authority.
- **NEW_EVIDENCE_BLOCKED** — stale restriction masks materially new evidence or authorized retrieval.
- **RELEASE_REQUEST_NOT_EXECUTED** — release requested/approved but execution unproven.
- **REACTIVATION_TARGET_MISMATCH** — recovered object/version differs from target without approved migration.
- **REACTIVATION_SEMANTIC_DRIFT** — provenance, epistemic type, temporal scope or access status changed.
- **STALE_SUPPRESSION_REMAINS_ACTIVE** — restriction persists beyond review/expiry without owner disposition.
- **OWNER_RECEIPT_CONFLICT** — canonical owners provide incompatible states or versions.
- **PARTIAL_OR_UNKNOWN** — incomplete observability, redaction, truncation or unavailable source.
- **NOT_ASSESSED / NOT_APPLICABLE** — explicitly recorded where appropriate.

No global availability score or blanket "memory recovered" claim is permitted.

## 12. Cross-owner protocol

1. AL-023/118/325 supply canonical memory target, cue-specific retrieval, candidate, activation and alternative-path artifacts.
2. AL-150 supplies event/episode identity and temporal context.
3. AL-218/272-50 supply memory class, source-monitoring, reconstruction and consolidation status.
4. AL-338 supplies longitudinal interference claim status and evidence-based distinction between competition and canonical loss.
5. AL-272-36 supplies selection, suppression, deferral and review decisions.
6. AL-272-57 supplies workspace deactivation, checkpoint, restoration and context-reinstatement receipts.
7. AL-109/219/246 supply selectivity, residual-interference and attention policy evaluation.
8. AL-058 supplies freshness/invalidation.
9. AL-050/074 supply canonical provenance/persistence and version references.
10. AL-335 supplies context/version compatibility.
11. AL-130 supplies event/trace/replay references.
12. AL-352/371 supply epistemic preservation and memory-to-workspace continuity findings.

Every consumed receipt must identify owner, object/version, contract/policy version, task/context binding, event/valid/recorded time, status, completeness, consumed fields and stable reference. Missing receipts remain UNKNOWN.

## 13. Failure handling and resource bounds

- Missing target identity → TARGET_IDENTITY_UNRESOLVED.
- Missing suppression receipt → SUPPRESSION_RECEIPT_MISSING; do not infer suppression from low retrieval rank.
- One failed cue → cue-specific non-retrieval only; do not infer canonical loss.
- No release condition → REVERSIBILITY_UNPROVEN.
- Expiry elapsed but no owner release event → stale/pending, not released.
- Access denied → preserve access denial; never retry with broader privilege.
- New safety-critical evidence → route through canonical safety/authority path; audit cannot suppress it.
- Owner conflicts → OWNER_RECEIPT_CONFLICT; no arbitration.
- Resource exhaustion → PARTIAL with inspected/uninspected paths.
- Redaction → preserve redaction and limitation; do not expose restricted content.
- Audit remains bounded by maximum targets, contexts, retrieval paths, state transitions, lineage depth, CPU/RAM/time budget.

## 14. Research and evidence discipline

Research 71 supports the distinction between interference and active inhibitory accounts, and documents potential adaptive benefits and costs of selective retrieval. It does not settle every mechanistic debate. Behavioral retrieval-induced forgetting is not by itself proof of a single neural or software inhibition mechanism.

Transfer to IThink is limited to engineering requirements:
- represent observed availability state separately from inferred mechanism;
- bind suppression to target, scope, purpose, context and policy;
- record non-target/competitor effects and residual interference;
- preserve canonical memory independently from task-local accessibility;
- require a verifiable release/review path before claiming reversibility;
- test recovery using exact canonical identity/version and alternative valid cues;
- preserve uncertainty where experiments cannot distinguish interference, inhibition, cue failure or canonical loss.

## 15. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 71: WRITTEN.
- EXP-285: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact suppression/release receipts require owner confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-372 finding means only that the inspected owner records support the declared availability and reversibility claims for pinned targets, contexts and versions. It does not prove the underlying memory is true, that all memories are retrievable under all cues, that biological inhibition is reproduced, or that unobserved retrieval pathways are unaffected.
