# AL-641 — Invariants and Read-Only Projections

## 1. Invariants

- **INV-641-001 — Identity and operation scope:** Every finding is pinned to one Cognitive Identity, one logical operation, a bounded affected scope and exact assessment time.
- **INV-641-002 — Canonical owner authority:** Only the canonical owner may authorize, execute or attest a recovery operation within its authority domain.
- **INV-641-003 — Affected-state inventory:** The assessment enumerates every potentially affected owner state and external effect; absent inventory remains an explicit gap.
- **INV-641-004 — Strategy proposal provenance:** Every recovery proposal is linked to its originating owner, source revision, requester and declared purpose.
- **INV-641-005 — Recovery-mode distinction:** Restore, replay, recompute, forward recovery, compensation, retry, isolation and degraded operation are never conflated.
- **INV-641-006 — Restoration semantics:** Restoring a local checkpoint does not claim that external or downstream effects have been reversed.
- **INV-641-007 — Replay semantics:** Replay means reapplying a recorded operation sequence and does not imply restoration of a prior state.
- **INV-641-008 — Recomputation semantics:** Recomputation under changed inputs or versions is not described as exact reproduction.
- **INV-641-009 — Forward-recovery semantics:** Forward recovery continues from a partial state and preserves already-applied effects and their consequences.
- **INV-641-010 — Compensation semantics:** Compensation is a distinct new effect intended to offset a prior effect; it is not deletion of the original event.
- **INV-641-011 — Isolation semantics:** Isolation contains propagation but does not itself repair or validate the isolated state.
- **INV-641-012 — Degraded-mode semantics:** Degraded mode explicitly states which capabilities and guarantees are reduced or unavailable.
- **INV-641-013 — Manual-review boundary:** Manual review remains an explicit path when evidence or authority is insufficient for automated continuation.
- **INV-641-014 — Strategy preconditions:** Each mode-fit claim is checked against its owner-defined preconditions and operation semantics.
- **INV-641-015 — Baseline version integrity:** Baseline state and version references are exact and cannot be silently replaced by latest state.
- **INV-641-016 — Checkpoint applicability:** A checkpoint is applicable only within its declared identity, scope, schema and validity conditions.
- **INV-641-017 — Schema compatibility:** Schema changes are evaluated before replay or restore; incompatible versions remain blocked or unknown.
- **INV-641-018 — Environment compatibility:** Environment and dependency differences are disclosed when they can change recovery semantics.
- **INV-641-019 — Input lineage equivalence:** Replay equivalence requires the original input bindings or an explicit declaration of changed inputs.
- **INV-641-020 — Model and code version pinning:** Model, code, tool and configuration revisions are pinned wherever they affect the operation result.
- **INV-641-021 — Randomness and nondeterminism disclosure:** Random seeds, nondeterministic services and unrecorded environment variables are disclosed as reproduction limits.
- **INV-641-022 — Reversibility evidence:** Reversibility is claimed only with an owner contract and evidence identifying the exact reversible state transition.
- **INV-641-023 — Local versus global reversibility:** Local reversibility is never generalized to the complete cognitive or external operation.
- **INV-641-024 — Point-of-no-return identification:** Point-of-no-return boundaries are identified with source evidence and cannot be inferred from silence.
- **INV-641-025 — Irreversible effect preservation:** Irreversible effects remain in the historical record with residual consequences explicitly stated.
- **INV-641-026 — External side-effect inventory:** All external calls, notifications, messages, writes and physical effects are enumerated before replay or retry.
- **INV-641-027 — Physical-world effect boundary:** Physical-world effects require target-side evidence; restoring software state does not reverse physical movement or damage.
- **INV-641-028 — Social and commitment consequence boundary:** Social commitments, communications and stakeholder consequences are not erased by technical rollback.
- **INV-641-029 — Epistemic history preservation:** Epistemic corrections and revisions preserve historical claims, source status and revision lineage.
- **INV-641-030 — Compensation event identity:** Each compensation has its own identity, time, owner and provenance.
- **INV-641-031 — Original-to-compensation linkage:** Every compensating effect references the exact original effect and intended offset.
- **INV-641-032 — Compensation postcondition evidence:** Compensation success requires owner-native postcondition evidence, not dispatch or acknowledgement alone.
- **INV-641-033 — Compensation collateral effects:** Collateral and non-equivalent effects of compensation remain visible.
- **INV-641-034 — Residual consequence disclosure:** Residual consequences remain open until resolved by the canonical owner; no forced closure is allowed.
- **INV-641-035 — Authorization remains owner-controlled:** AL-641 never grants authorization or executes compensation.
- **INV-641-036 — Consent and rights remain applicable:** Rights, consent, commitments and hard constraints remain applicable during recovery.
- **INV-641-037 — Retry authority remains with AL-621:** Retry admissibility is consumed from AL-621 and is not recalculated or overridden by AL-641.
- **INV-641-038 — Unknown effect is not non-execution:** Unknown external outcome is never relabeled as failed, not applied or safe to retry.
- **INV-641-039 — Idempotency scope is explicit:** Idempotency is evaluated only within the exact endpoint, caller, payload, key and retention contract.
- **INV-641-040 — Retry window and retention constraints:** Retry eligibility expires or changes when the provider's documented contract or retention window no longer applies.
- **INV-641-041 — Replay side-effect fencing:** Replay cannot repeat external side effects unless the canonical operation contract explicitly proves safe handling.
- **INV-641-042 — Duplicate execution risk disclosure:** Duplicate operation and attempt identities are distinguished and traced.
- **INV-641-043 — Exactly-once claims prohibited absent evidence:** Exactly-once execution is not claimed from transport retries, acknowledgements or local deduplication alone.
- **INV-641-044 — Partial publication remains partial:** Partial owner publication is preserved as partial and never presented as global atomic success.
- **INV-641-045 — Owner-local commit evidence:** Owner-local commit or recovery completion requires evidence from that owner.
- **INV-641-046 — Mixed-version visibility detection:** Consumers do not silently combine incompatible owner versions into a fictitious consistent state.
- **INV-641-047 — Concurrent update conflict preservation:** Concurrent updates and unresolved conflicts remain visible and route to AL-129 or the canonical owner.
- **INV-641-048 — Recovery strategy does not mutate canonical state:** AL-641 is read-only and cannot mutate checkpoints, memory, world model, action state or owner transactions.
- **INV-641-049 — Degraded capability disclosure:** Reduced capabilities are visible to downstream users and cognitive functions.
- **INV-641-050 — Degraded scope and expiry:** Every degraded mode declares its scope, owner, start time and expiration/renewal conditions.
- **INV-641-051 — Prohibited operation visibility:** Prohibited operations and unavailable guarantees are explicit, not hidden behind a success status.
- **INV-641-052 — Exit and revalidation criteria:** Exit from degraded mode requires owner evidence and applicable revalidation.
- **INV-641-053 — Process resume versus task recovery:** Cycle resumed is not equivalent to task recovered or goal achieved.
- **INV-641-054 — State reconstruction versus semantic correctness:** State reconstruction is not evidence that the restored state is semantically correct.
- **INV-641-055 — Postcondition verification:** Task postconditions require independent owner-native evidence within the declared scope.
- **INV-641-056 — Intent preservation after recovery:** Original intent and constraints remain traceable through the recovery operation.
- **INV-641-057 — Normative constraint preservation:** Rights, consent and normative constraints are not weakened to make recovery easier.
- **INV-641-058 — Memory and world-model consistency:** Shared memory, identity and World Model references remain coherent under the canonical owners.
- **INV-641-059 — Temporal and provenance continuity:** Temporal order, event time, transaction time and provenance are preserved.
- **INV-641-060 — Dependency revalidation evidence:** Dependency changes require the canonical AL-600 revalidation path where applicable.
- **INV-641-061 — Unknown and untested states remain distinct:** UNKNOWN, NOT_OBSERVABLE, NOT_TESTED, PARTIAL and FAILED remain distinct statuses.
- **INV-641-062 — Residual risk and open-owner action:** Every residual risk, unresolved effect and pending owner action is included in the dossier.
- **INV-641-063 — Historical assessment immutability:** Each assessment version is immutable; new evidence creates a new assessment rather than rewriting the old one.
- **INV-641-064 — Independent reconstruction:** An independent reviewer can reconstruct every conclusion from exact owner-native references and declared limits.

## 2. Read-only projections

### PROJ-641-001 — Recovery case and canonical owner map

Logical operation, affected owners, proposals, evidence provenance and authority boundaries.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-641-002 — Recovery-mode fit and precondition matrix

Restore/replay/recompute/forward-recover/compensate/isolate/degrade/manual paths against owner-defined preconditions.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-641-003 — Reversibility and point-of-no-return map

Reversible, compensable, retryable, irreversible and unknown transitions with evidence and responsible owners.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-641-004 — Compensation and residual consequence view

Original effects, compensating effects, postconditions, collateral effects and unresolved consequences.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-641-005 — Replay, retry and side-effect fencing view

Input/version lineage, idempotency scope, retry limits, deterministic claims and external side-effect risks.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-641-006 — Degraded operation and safe-continuation limits

Capability loss, restrictions, expiration, prohibited operations and exit/revalidation evidence.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-641-007 — Post-recovery semantic invariant view

Before/after state references, intent/rights/identity/memory/world-model constraints and owner verification receipts.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-641-008 — Integrated recovery integrity dossier

End-to-end evidence continuity, owner dispositions, partial/unknown states and open recovery gaps.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

