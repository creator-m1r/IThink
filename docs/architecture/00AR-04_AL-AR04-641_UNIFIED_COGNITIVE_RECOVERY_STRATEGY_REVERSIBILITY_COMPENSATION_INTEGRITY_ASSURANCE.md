# AL-AR04-641 — Unified Cognitive Recovery Strategy, Reversibility and Compensation Integrity Assurance

**Identifier:** AL-AR04-641 / AL-641  
**Maturity:** L1 documentary, read-only cross-owner assurance specification  
**Parent:** AL-AR04-640 / PR #408  
**Architecture:** one Cognitive Identity, one shared cognitive memory, one canonical World Model, canonical owner authority  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Authority:** assessment and evidence routing only. AL-641 does not select, execute, authorize, schedule or coordinate recovery operations.

## 1. Purpose and exact architectural gap

AL-641 assesses whether a proposed recovery strategy is semantically appropriate for the affected operation and whether its reversibility, replay, retry, compensation, side effects and post-recovery verification are adequately evidenced across canonical owners.

The repository already contains substantial recovery mechanisms and protocols. The missing assurance boundary is not another recovery engine. It is a single read-only cross-owner contract for examining the *meaning and consequences of the recovery strategy itself*: whether restoration is being confused with compensation, replay with rollback, local reversibility with reversibility of external effects, technical completion with semantic success, or a partial/unknown outcome with a completed recovery.

A cognitive process can resume while its original external action remains pending. A local snapshot can be restored while an external recipient has already acted. A replay can repeat a notification or physical operation. A compensating action can offset one consequence while leaving another irreversible. A successful process restart does not prove that the original intent, rights constraints, shared-state invariants or task postconditions have been restored.

AL-641 makes these distinctions inspectable while retaining all existing operational authority.

## 2. Repository audit and canonical ownership

| Existing owner | Canonical responsibility retained | AL-641 boundary |
|---|---|---|
| 00AB execution error handling | Error containment, safe stop, recovery modes, integrity checks and recovery confirmation | Audits cross-owner strategy fit and evidence completeness; does not execute its algorithms. |
| AL-129 | Parallel branch conflict detection, deterministic state merge and provenance | Consumes branch/merge evidence; does not merge or resolve conflicts. |
| AL-546 | Cognitive state continuity, temporal self-consistency, snapshots and identity history | Consumes state lineage and time semantics; does not create or restore checkpoints. |
| AL-558 / AL-559 / AL-560 | Self-state, Working State, checkpoints, cycle lifecycle and resume orchestration | Consumes checkpoint, restoration and resume receipts; does not capture, restore or resume. |
| AL-600 | Knowledge revision coordination, dependency impact, revalidation and historical consistency | Consumes revision and revalidation outcomes; does not coordinate revisions or decide closure. |
| AL-617 | Recovery evidence reconciliation and operation-specific cognitive resume admissibility | AL-617 remains the pre-resume evidence/admissibility owner; AL-641 assesses the strategy's reversibility/side-effect semantics and post-recovery evidence, not resume permission. |
| AL-621 | External-effect outcome reconciliation and retry admissibility | AL-621 remains authoritative for operation/attempt/effect and endpoint retry semantics; AL-641 checks that recovery proposals respect its findings. |
| AL-627 | Cross-owner epistemic revision publication, partial commit, compensation and recovery protocol | AL-627 retains publication protocol semantics; AL-641 assesses cross-domain recovery strategy fit without coordinating participant transactions. |
| AL-528 / AL-588 / AL-635 | Experience learning, evidence admission, validated lessons and competence promotion | Consume verified outcomes under their own governance; AL-641 does not learn or modify knowledge. |
| AL-638 / AL-639 / AL-640 | Normative continuity, intent preservation, detection coverage and diagnostic evidence | Supply constraints, intent and findings; AL-641 does not re-decide values, intent or causes. |
| AL-548 / AL-073 / AL-130 / AL-144 | Authority, execution, trace and causal provenance | Remain canonical for permissions, actions, event history and causal diagnosis. |

**Accepted gap:** a read-only assurance contract that evaluates recovery-mode fit, reversibility and point-of-no-return boundaries, compensation consequence coverage, replay/retry side-effect fencing, degraded-operation limits and post-recovery semantic/invariant evidence as one cross-owner assessment.

## 3. Core semantic distinctions

1. **Restore ≠ compensate.** Restoring local state does not reverse an external effect.
2. **Replay ≠ rollback.** Replay re-applies recorded operations; rollback changes state toward a prior condition or uses a compensating operation.
3. **Recompute ≠ reproduce.** Changed inputs, models, code, environment or random state can produce a new result.
4. **Retry ≠ same logical operation by default.** Identity and idempotency scope are owner/endpoint-specific.
5. **Compensation ≠ erasure.** The original event remains historical evidence; compensation is a distinct linked effect.
6. **Reversible local state ≠ reversible whole operation.** External, social, physical and epistemic consequences may be irreversible.
7. **Request sent ≠ effect applied.** Unknown remains unknown until canonical evidence resolves it.
8. **Process resumed ≠ task recovered.** Resume, state reconstruction, postcondition satisfaction and intent achievement are distinct.
9. **Technical success ≠ semantic correctness.** A completed procedure can violate intent, rights, constraints or dependent invariants.
10. **Degraded mode ≠ normal mode.** Reduced capabilities and prohibitions must remain visible and bounded.
11. **Compensation proposal ≠ authorization.** No recovery assessment grants permission to act.
12. **Recovery closure ≠ historical rewrite.** The failure and recovery history remains append-only under canonical owners.

## 4. Assessment object and disposition vocabulary

The assessment object is a read-only join of owner-native references, not a new persistent recovery case or transaction record. It may include operation identity, affected scope, original intent, fault/diagnostic references, recovery proposal, baseline versions, checkpoint references, owner-local state changes, external effects, replay manifest, idempotency contract, authorization receipts, compensation proposal, postconditions, invariant checks and unresolved residual effects.

Permitted findings include STRATEGY_FIT, STRATEGY_MISMATCH, STRATEGY_UNDETERMINED, REVERSIBLE_WITH_EVIDENCE, COMPENSABLE_WITH_LIMITS, RETRYABLE_WITHIN_CONTRACT, IRREVERSIBLE_EFFECT, POINT_OF_NO_RETURN_CROSSED, REPLAY_SIDE_EFFECT_RISK, INPUT_LINEAGE_DIVERGENCE, DEGRADED_SCOPE_ONLY, POSTCONDITION_UNVERIFIED, SEMANTIC_INVARIANT_GAP, PARTIAL_RECOVERY, RESIDUAL_EFFECTS_OPEN, OWNER_EVIDENCE_PENDING and ASSESSMENT_INCOMPLETE.

These are assessment findings only. They do not replace AL-617 RAA, AL-621 OERA, AL-627 publication state, AL-600 revision state, execution receipts, authorization or canonical memory/world state.

## 5. Eight detailed read-only procedures

### AL641.01 — Recovery case and canonical strategy ownership

**Purpose:** Pin the failed operation, affected cognitive scope, recovery request and exact canonical owners before assessing any proposed recovery strategy.

**Inputs:** AL-640 detection/diagnostic findings; AL-617 Recovery Admissibility Assessment; AL-558/559/560 checkpoint and cycle references; AL-621 external-effect outcomes; AL-627 publication state; AL-600 revision impact; AL-129 branch reconciliation; owner-issued recovery proposals.

**Operations:**
1. Resolve one Cognitive Identity, operation/cycle identity, affected scope, exact state versions and recovery time boundary.
2. Identify the canonical owner of each affected state, external effect, recovery decision and execution permission; reject unowned strategy claims.
3. Enumerate proposed recovery modes only as owner-native references: restore, replay, recompute, forward recovery, compensate, isolate, degrade, defer or manual review.
4. Verify that each proposal states purpose, preconditions, target state, affected scope, side effects, reversibility and required authorization.
5. Map cross-owner dependencies, pending effects, unresolved conflicts, point-of-no-return boundaries and unknown outcomes.
6. Issue a read-only ownership and strategy map; route missing ownership or contradictory proposals to canonical owners.

**Output:** Bounded recovery case map linking one operation to owner-native strategy proposals, evidence, dependencies and decision authority.

**Failure and recovery:** Preserve the failed assessment attempt and all source references. If the operation identity, owner authority, effect status, baseline, strategy preconditions or postcondition evidence cannot be established, report UNKNOWN or ASSESSMENT_INCOMPLETE. Never infer that an effect did not happen, that compensation succeeded, or that recovery is safe. Route missing evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the strategy classification, affected scope, reversibility boundary, side-effect treatment, owner authority and post-recovery conclusion from exact owner-native revisions.

### AL641.02 — Recovery-mode semantics and strategy fit

**Purpose:** Assess whether the proposed recovery mode matches the failure class, state semantics and available evidence without selecting or executing a strategy.

**Inputs:** Failure classification; owner-native strategy proposals; checkpoint manifests; replay inputs; recomputation contracts; operation semantics; external-effect receipts; AL-617/621/627 assessments.

**Operations:**
1. Classify the target as cognitive state, epistemic revision, internal computation, workflow progress, external effect or physical-world effect.
2. Verify whether the proposal restores a prior state, reapplies recorded intent, recomputes from current inputs, advances from partial completion or offsets an existing effect.
3. Check that a snapshot restore is not substituted for compensation of an external effect and replay is not mistaken for rollback.
4. Assess whether source state, schema, dependencies, environment and operation semantics satisfy the selected mode's preconditions.
5. Record incompatible modes, unsupported assumptions, stale checkpoints, missing evidence and cases where no safe mode is established.
6. Report fit, mismatch or indeterminate status with owner-routed questions; do not rank strategies or choose one.

**Output:** Mode-fit assessment distinguishing restoration, replay, recomputation, forward recovery, compensation, isolation, graceful degradation, deferral and manual intervention.

**Failure and recovery:** Preserve the failed assessment attempt and all source references. If the operation identity, owner authority, effect status, baseline, strategy preconditions or postcondition evidence cannot be established, report UNKNOWN or ASSESSMENT_INCOMPLETE. Never infer that an effect did not happen, that compensation succeeded, or that recovery is safe. Route missing evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the strategy classification, affected scope, reversibility boundary, side-effect treatment, owner authority and post-recovery conclusion from exact owner-native revisions.

### AL641.03 — Reversibility and point-of-no-return boundary

**Purpose:** Assess which state transitions are reversible, compensable, retryable or irreversible and whether the proposal respects the exact boundary.

**Inputs:** Operation contracts; effect receipts; provider contracts; transaction/publication states; authorization evidence; AL-621 and AL-627 owner-native records; physical/process constraints.

**Operations:**
1. Decompose the recovery episode into owner-local state changes and externally consequential effects.
2. Determine whether each change can be restored exactly, compensated only approximately, retried idempotently, or cannot be reversed.
3. Identify pivot/point-of-no-return transitions and the evidence that proves they have or have not occurred.
4. Check that time, retention, endpoint, payload, environment and authorization constraints do not invalidate claimed reversibility.
5. Preserve irrecoverable consequences, residual effects, uncertainty and required human/owner approval.
6. Issue a scoped reversibility assessment; never infer that an operation is reversible because its local database state can be restored.

**Output:** Reversibility map with explicit compensable, reversible, retryable, irreversible and unknown segments and their authority owners.

**Failure and recovery:** Preserve the failed assessment attempt and all source references. If the operation identity, owner authority, effect status, baseline, strategy preconditions or postcondition evidence cannot be established, report UNKNOWN or ASSESSMENT_INCOMPLETE. Never infer that an effect did not happen, that compensation succeeded, or that recovery is safe. Route missing evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the strategy classification, affected scope, reversibility boundary, side-effect treatment, owner authority and post-recovery conclusion from exact owner-native revisions.

### AL641.04 — Compensation semantics and consequence completeness

**Purpose:** Assess whether a proposed compensation accounts for the original effect, causal links, affected parties and residual consequences without issuing compensation.

**Inputs:** Original operation and effect identities; provider/target observations; compensation proposal; commitments/rights/consent records; causal trace; owner authorization; postcondition evidence.

**Operations:**
1. Resolve the exact original effect and determine whether it is confirmed, partial, unknown, rejected or not applied.
2. Verify that the compensation is a distinct new effect linked to the original, not deletion or rewriting of history.
3. Compare intended offset with actual postcondition and identify non-equivalent, delayed, partial or collateral consequences.
4. Check current authorization, stakeholder/rights constraints, consent and external-owner capability for the compensating action.
5. Retain unresolved downstream consequences, duplicate-compensation risk and cases where compensation would create additional harm.
6. Report compensation coverage and residual liabilities to canonical owners; no action dispatch, cancellation or authorization.

**Output:** Compensation completeness assessment preserving original event, compensating event, relation, residual effect and owner disposition.

**Failure and recovery:** Preserve the failed assessment attempt and all source references. If the operation identity, owner authority, effect status, baseline, strategy preconditions or postcondition evidence cannot be established, report UNKNOWN or ASSESSMENT_INCOMPLETE. Never infer that an effect did not happen, that compensation succeeded, or that recovery is safe. Route missing evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the strategy classification, affected scope, reversibility boundary, side-effect treatment, owner authority and post-recovery conclusion from exact owner-native revisions.

### AL641.05 — Replay, retry and recomputation integrity

**Purpose:** Assess whether repeated or reconstructed computation preserves original intent, input lineage, determinism claims and external side-effect boundaries.

**Inputs:** AL-615 input bindings; AL-616 handoff receipts; AL-621 operation/attempt identity and endpoint idempotency contracts; AL-627 participant receipts; replay manifests; code/model/configuration revisions.

**Operations:**
1. Pin the logical operation identity separately from each execution attempt and transport request.
2. Verify exact inputs, schemas, model/code versions, prompts, tools, random seeds and environmental dependencies relevant to reproducibility.
3. Distinguish deterministic replay, best-effort reproduction, recomputation under changed inputs and forward continuation.
4. Check idempotency scope, deduplication guarantees, retry window and provider-specific payload/endpoint constraints.
5. Identify external calls, notifications, physical actions or irreversible side effects that must not be replayed blindly.
6. Report replay/retry limitations and required owner checks without starting execution or claiming exactly-once behavior.

**Output:** Replay and recomputation admissibility evidence map, including input equivalence, version drift, idempotency scope and side-effect fencing.

**Failure and recovery:** Preserve the failed assessment attempt and all source references. If the operation identity, owner authority, effect status, baseline, strategy preconditions or postcondition evidence cannot be established, report UNKNOWN or ASSESSMENT_INCOMPLETE. Never infer that an effect did not happen, that compensation succeeded, or that recovery is safe. Route missing evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the strategy classification, affected scope, reversibility boundary, side-effect treatment, owner authority and post-recovery conclusion from exact owner-native revisions.

### AL641.06 — Isolation, graceful degradation and safe continuation limits

**Purpose:** Assess whether a proposed containment or degraded mode preserves essential cognitive invariants and makes capability loss explicit.

**Inputs:** AL-640 findings; owner-native fault containment; resource/availability evidence; capability contracts; task intent and hard constraints; AL-558/560 lifecycle state; AL-548 authority.

**Operations:**
1. Identify affected capability, dependent functions, active operations and potentially unsafe continuation paths.
2. Check whether isolation boundaries prevent propagation to shared memory, identity, world model, external tools and other tasks.
3. Compare proposed degraded behavior with the original goal, rights, hard constraints and user-visible service commitments.
4. Verify that omitted functions, stale data, reduced precision and delayed outputs are explicitly represented to downstream consumers.
5. Assess exit conditions, expiry, revalidation requirements and criteria for returning to normal operation.
6. Report safe-continuation limits and escalation needs; do not activate isolation, shed load or change scheduler state.

**Output:** Degraded-operation assessment with retained capabilities, prohibited operations, scope restrictions, expiration and unresolved risks.

**Failure and recovery:** Preserve the failed assessment attempt and all source references. If the operation identity, owner authority, effect status, baseline, strategy preconditions or postcondition evidence cannot be established, report UNKNOWN or ASSESSMENT_INCOMPLETE. Never infer that an effect did not happen, that compensation succeeded, or that recovery is safe. Route missing evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the strategy classification, affected scope, reversibility boundary, side-effect treatment, owner authority and post-recovery conclusion from exact owner-native revisions.

### AL641.07 — Post-recovery semantic and invariant evidence

**Purpose:** Assess whether owner-reported recovery outcomes re-establish required cognitive and operational invariants without confusing technical completion with semantic correctness.

**Inputs:** Owner recovery receipts; before/after state references; AL-617 resume admissibility; AL-600 revalidation receipts; AL-631 procedure integrity; AL-638 normative continuity; AL-639 intent continuity; AL-640 detection evidence.

**Operations:**
1. Pin the exact pre-failure baseline, approved recovery scope, post-recovery state and owner revisions.
2. Verify identity, memory, world-model, temporal, provenance, authority, intent, rights and dependency invariants relevant to the affected scope.
3. Distinguish process resumed, local operation completed, state reconstructed, postconditions satisfied and task intent achieved.
4. Check stale assumptions, unvalidated descendants, mixed owner versions, hidden partial effects and changes in environment since the baseline.
5. Require owner-native verification for each invariant; preserve unavailable, untested, waived and failed checks as separate outcomes.
6. Issue a bounded post-recovery assessment; no global recovery certification or canonical state mutation.

**Output:** Post-recovery evidence assessment linking declared invariants, observed state, semantic checks, unresolved differences and independent verification limits.

**Failure and recovery:** Preserve the failed assessment attempt and all source references. If the operation identity, owner authority, effect status, baseline, strategy preconditions or postcondition evidence cannot be established, report UNKNOWN or ASSESSMENT_INCOMPLETE. Never infer that an effect did not happen, that compensation succeeded, or that recovery is safe. Route missing evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the strategy classification, affected scope, reversibility boundary, side-effect treatment, owner authority and post-recovery conclusion from exact owner-native revisions.

### AL641.08 — Integrated recovery assurance dossier and closure routing

**Purpose:** Verify the end-to-end evidence chain from detected fault through strategy proposal, reversibility boundary, compensation/replay constraints, execution receipt and post-recovery verification.

**Inputs:** AL-640 detection dossier; AL-617 RAA; AL-621 OERA; AL-627 publication receipts; AL-600 revision case; AL-129 merge evidence; owner-native recovery and postcondition records.

**Operations:**
1. Reconstruct one recovery episode with stable operation identity and explicit temporal boundaries.
2. Join owner-native evidence without copying or replacing canonical records; preserve event identity and source revision.
3. Verify each handoff preserves intent, scope, uncertainty, authority, side effects and status semantics.
4. Check that unknown outcomes are not reclassified as failure or non-execution and that partial recovery is not reported as complete.
5. Trace unresolved issues to the correct owner and define evidence required for reassessment; preserve rejected/waived items and rationale.
6. Issue an auditable bounded closure or non-closure assessment; no recovery execution, transaction coordination, memory update or action authorization.

**Output:** Versioned read-only Recovery Integrity Assessment with strategy-fit findings, irreversible boundaries, compensation gaps, replay restrictions, invariant results and open owner actions.

**Failure and recovery:** Preserve the failed assessment attempt and all source references. If the operation identity, owner authority, effect status, baseline, strategy preconditions or postcondition evidence cannot be established, report UNKNOWN or ASSESSMENT_INCOMPLETE. Never infer that an effect did not happen, that compensation succeeded, or that recovery is safe. Route missing evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the strategy classification, affected scope, reversibility boundary, side-effect treatment, owner authority and post-recovery conclusion from exact owner-native revisions.

## 6. Global invariants

- Every assessment is bound to one Cognitive Identity, one logical operation, one affected scope, exact owner revisions and explicit temporal boundaries.
- Strategy classification is owner-referenced; AL-641 never selects or executes a recovery mode.
- Restore, replay, recompute, forward recovery, compensation, retry, isolation, graceful degradation and manual review remain distinct.
- Local restoration never implies reversal of external, social, epistemic or physical effects.
- Every claimed reversible transition identifies the exact owner contract and evidence supporting reversibility.
- Irreversible and point-of-no-return boundaries remain explicit; they cannot be crossed by inference.
- Compensation is a new effect linked to the original event; history is never erased or rewritten.
- Partial, unknown and delayed external effects remain unresolved until the canonical owner provides evidence.
- Replay requires exact input, schema, code/model/configuration and environment lineage to the extent required by its declared determinism contract.
- Replaying an operation cannot silently repeat external notifications, payments, physical actions or other side effects.
- Retry admissibility remains with AL-621 and is never inferred from timeout, missing receipt or local rollback.
- Degraded operation preserves explicit capability limits, prohibitions, expiration and revalidation requirements.
- Post-recovery process completion is distinct from state reconstruction, postcondition satisfaction and intent achievement.
- Normative rights, consent, commitments, hard constraints and original intent remain applicable during recovery.
- Recovery evidence cannot authorize action, compensation, retry, rollback, replay or resume.
- All findings preserve provenance, uncertainty, historical versions and canonical owner boundaries.
- Incomplete evidence never yields a global recovery certification or PASS.
- No second memory, event ledger, recovery engine, transaction coordinator, executor, scheduler, rollback manager, compensation service or authorization system is created.

## 7. Required owner interfaces and evidence

AL-641 consumes exact references and receipts from canonical owners. Minimum evidence includes: logical operation identity; failure/detection and diagnosis references; baseline state/version vector; recovery strategy proposal and owner; checkpoint/replay/recomputation manifests; external-effect and provider receipts; idempotency contract; authorization and consent evidence; compensation proposal and result; postcondition observations; invariant verification receipts; residual risk and owner disposition.

Every evidence item must identify its canonical owner, source revision, event/transaction time semantics, scope, integrity status and known omissions. If owner-native evidence is unavailable, the assessment remains incomplete. No universal global event order or exactly-once effect guarantee is assumed.

## 8. Failure handling and reassessment

Failure classes include ambiguous operation identity, missing baseline, conflicting strategy proposals, stale checkpoint, unsupported replay determinism, changed schema/model/tool, uncertain external effect, expired idempotency window, crossed point of no return, unauthorized compensation, incomplete stakeholder impact, residual side effects, partial owner publication, mixed owner versions and missing postconditions.

Reassessment consumes new owner-native evidence and creates a new assessment version. It does not revise the prior finding, erase the original incident, trigger compensation, retry a request, restore state or publish knowledge. Previously unresolved effects remain unresolved until the canonical owner supplies evidence.

## 9. Explicit non-goals

AL-641 creates no recovery engine, rollback manager, checkpoint store/writer, replay engine, transaction coordinator, saga orchestrator, event store, event bus, outbox, retry scheduler, idempotency-key service, executor, compensation service, incident manager, causal reasoner, memory, learning engine, dependency graph, authorization service, safety controller or second mind. It does not guarantee that all effects are reversible, infer provider state from timeout, certify safety, perform physical intervention or promise exactly-once execution.

## 10. Maturity and acceptance gate

**Maturity: L1 documentary assurance specification only.** All EXP-641 scenarios are NOT_STARTED. Structural document checks do not prove semantic correctness, runtime conformance, empirical recovery success, reversibility, causal correctness, safety or AGI. No tests, benchmarks, runtime integrations, database migrations, CI workflows or GitHub Actions are included or run.

Acceptance requires eight complete read-only procedures with six operations each; 64 unique sequential invariants; eight unique projections; 32 complete validation scenarios explicitly NOT_STARTED; Research 233 indexed; exact owner boundaries reviewed; and every claim bounded by owner-native evidence.
