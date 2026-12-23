# AL-AR04-627 — Cross-Owner Epistemic Revision Publication and Recovery

**Status:** L1 documentary protocol specification; read-only cross-owner protocol assessment over owner-native revision operations.  
**Parent:** AL-AR04-626 — Cognitive Outcome Evidence Producer–Verifier Separation.  
**Upstream semantic owner:** AL-AR04-443 — Belief Revision, Contradiction Resolution and Knowledge-State Coherence.  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE.  
**Architectural identity:** one Cognitive Identity, one unified mind, canonical state owners remain authoritative.

## 1. Repository audit and accepted architectural gap

AL-443 already owns belief revision semantics, conflict diagnosis, dependency closure, candidate successor states, revision transactions, baseline-version checks, governance authorization, commit/abort requests, propagation acknowledgements, recovery checkpoints and revision certificates. It explicitly requires a baseline snapshot/version vector, abort or rebase on concurrent changes, complete owner-local transitions, no partial write presented as current, idempotent retries, owner acknowledgements and recovery after interruption. Its open research question 9 asks how to coordinate atomic revision across multiple canonical owners.

AL-627 does **not** create another belief revision engine. It addresses a narrower protocol gap: AL-443 states the required properties but does not define the complete participant-level publication/recovery contract for the case where canonical owners have different local transaction capabilities and no shared transaction manager or global database.

The gap is concrete. A single epistemic revision may affect proposition/world state, source status, formal-evidence admission, durable knowledge governance, provenance and downstream dependent claims. These are separately owned stores and services. A command may reach one owner while another is unavailable; a commit receipt may be lost after a successful local commit; a notification can fail after a canonical write; retries can be duplicated or reordered; a participant contract can change while a revision is prepared; a consumer can read a mixture of old and new owner versions. A naive rollback can be invalid because epistemic history is append-only and a committed correction cannot simply be erased.

**AL-627 contribution:** a protocol-level assessment of participant discovery, capability negotiation, frozen intent, baseline vectors, prepare receipts, durable decision, owner-local commit/abort, partial publication, recovery, idempotency, ordering, notification, semantic acknowledgements, read visibility, overlapping revisions, compensation eligibility and auditable closure. It distinguishes strict 2PC where genuinely supported from staged non-atomic publication where it is not. It never claims global atomicity by default.

## 2. Canonical ownership and boundaries

| Owner | Canonical responsibility | AL-627 boundary |
|---|---|---|
| AL-443 | Belief revision semantics, RevisionTransaction, candidate state, dependency impact and revision closure | Sole semantic revision owner; AL-627 refines publication/recovery protocol contracts |
| AL-113 / AL-423 | Canonical cognitive state and World Model | Owner-local writes and version tokens remain with the state owners |
| AL-413 | Durable knowledge governance, approval, promotion and retention | Sole governance authority for canonical knowledge changes |
| AL-420 | Workflow orchestration and lifecycle sequencing | May sequence the revision workflow; does not become transaction authority or second coordinator |
| AL-075 | Authority and delegation | Retains authority and delegation decisions |
| AL-083 / AL-065 | Change impact and dependency analysis | Supplies canonical dependency closure and owner impact references |
| AL-071 | Evidence applicability, invalidation and revocation | Retains evidence lifecycle decisions |
| AL-130 / AL-145 / AL-182 / AL-183 | Provenance, event history, diagnostics and event lineage | Retain canonical evidence and event records; no second outbox or ledger |
| AL-442 | Inference and proof construction | Recomputes derivations against committed owner revisions |
| AL-435 / AL-479 | Epistemic self-model, calibration and evidence synthesis | Consume final scoped revision outcome; no duplicate belief/confidence store |
| AL-599 / AL-602 / AL-626 | Formal evidence admission, assurance receipts and producer/verifier separation | Supply exact evidence/receipt references and limits |

AL-627 owns no canonical proposition, source, rule, evidence item, belief state, World Model, memory, approval, transaction manager, event ledger, message broker, lock manager, scheduler or participant database. It defines a protocol contract and read-only reconciliation views over owner-native records.

## 3. Fundamental distinctions

1. **Logical revision ≠ one physical database transaction.** A logical revision can span several independent owner stores.
2. **AL-443 transaction semantics ≠ AL-627 publication protocol.** AL-443 defines what epistemic state change means; AL-627 defines how its owner-local effects are staged, committed, exposed and reconciled.
3. **Request sent ≠ participant prepared.** Receipt of a request is not a durable promise to commit or abort.
4. **Prepared ≠ committed.** A prepared participant has not published the new state.
5. **Commit command sent ≠ commit completed.** Only owner-native commit evidence proves a local commit.
6. **No response ≠ failure.** A lost response after a commit creates an unknown outcome requiring reconciliation.
7. **One participant committed ≠ logical revision committed.** Partial publication remains explicitly partial.
8. **Two-phase commit ≠ universal solution.** Use only when every required participant supports durable prepare and a valid decision protocol.
9. **Saga compensation ≠ history erasure.** A compensating epistemic revision is a new event linked to the prior partial commit.
10. **Outbox delivery ≠ exactly-once execution.** Duplicate and reordered delivery must be expected and handled idempotently.
11. **Transport acknowledgement ≠ semantic application.** A recipient can receive a notification without applying the change.
12. **Local version order ≠ global total order.** Owner-native sequence guarantees do not imply a global clock or serializability.
13. **Atomic intent ≠ atomic visibility.** Consumers must not silently mix incompatible owner versions.
14. **Commit closure ≠ propagation closure.** Owner writes can complete while downstream recomputation remains pending.
15. **Publication closure ≠ semantic revision closure.** AL-443 decides when its revision episode is closed.
16. **Abort before commit ≠ compensation after commit.** They are different state transitions with different authority and evidence requirements.
17. **Idempotent retry ≠ exactly-once transport.** The protocol makes repeated identical requests safe where owner contracts guarantee it; it does not promise exactly-once delivery.
18. **Unified mind ≠ central owner database.** One mind coordinates capabilities while canonical ownership remains distributed.
19. **Partial state ≠ invalid history.** A partially published transaction is an auditable fact, not something to hide.
20. **Consistency declaration ≠ evidence of consistency.** The final status is derived from actual owner receipts and version evidence.

## 4. Core protocol model

### 4.1 Revision Transaction Anchor (RTA)

RTA = (al443_transaction_ref, revision_episode_ref, immutable_event_id, candidate_ref, policy_ref, scope, idempotency_key, provenance)

The AL-443 transaction remains canonical. RTA is a cross-owner protocol anchor, not a second transaction record.

### 4.2 Participant Manifest (PM)

PM = (participant_owner_ref, role, affected_refs, required_or_optional, capability_contract_ref, expected_baseline_token, required_receipts, recipient_set)

Roles distinguish state writer, evidence provider, notification recipient, semantic recomputation owner and optional observer.

### 4.3 Atomicity Capability Matrix (ACM)

Each participant declares its actual support: LOCAL_ATOMIC, DURABLE_PREPARE_2PC, CONDITIONAL_APPEND, IDEMPOTENT_LOCAL_COMMIT, STAGED_PUBLICATION, or UNSUPPORTED. The selected protocol cannot exceed the weakest required participant's declared capability.

### 4.4 Frozen Revision Intent (FRI)

FRI = (transaction_ref, candidate_digest, semantic_delta, policy_revision, baseline_vector, affected_owner_refs, approval_refs, expiry, notification_plan)

A change to the candidate or semantic delta invalidates all preparation receipts and requires a new preparation round.

### 4.5 Owner Prepare Receipt (OPR)

OPR = (owner_ref, transaction_ref, intent_digest, baseline_token, staged_delta_digest, prepare_status, durable_until, abort_contract, owner_sequence, provenance_ref)

PREPARED is meaningful only if the owner promises the declared local commit/abort behavior under its documented failure model. RECEIVED is not PREPARED.

### 4.6 Revision Commit Decision (RCD)

RCD = (transaction_ref, decision_id, COMMIT_DECIDED | ABORT_DECIDED | STAGED_PUBLICATION_APPROVED, intent_digest, participant_manifest_digest, authority_refs, decision_time, provenance_ref)

The decision is immutable and must be durably anchored before dispatch. Timeouts cannot choose the decision.

### 4.7 Owner Commit / Abort Receipt

OCR = (owner_ref, transaction_ref, decision_ref, intent_digest, committed_owner_version, result, idempotency_key, provenance_ref)

OAR = (owner_ref, transaction_ref, decision_ref, intent_digest, aborted_stage_ref, result, idempotency_key, provenance_ref)

An owner receipt establishes only that owner's local result.

### 4.8 Revision Visibility Envelope (RVE)

RVE = (transaction_ref, prior_complete_vector, committed_owner_versions, pending_owner_refs, recipient_ack_state, visibility_class, read_restrictions, generated_at)

Visibility classes include PRIOR_COMPLETE_STATE, NEW_COMPLETE_STATE, PARTIAL_PUBLICATION, MIXED_VIEW_BLOCKED, UNKNOWN_VIEW.

### 4.9 Revision Publication Closure (RPC)

RPC = (transaction_ref, durable_decision_ref, participant_manifest_ref, owner_outcomes, notification_manifest, acknowledgements, visibility_envelope, compensation_links, evidence_bundle, outstanding_obligations, status)

## 5. Protocol selection and guarantees

### 5.1 Strict prepared commit

Use a true prepare/commit protocol only if every required state-writing participant supports a durable prepare contract, stable transaction identity, exact baseline checks, a durable decision and owner-side resolution after restart. A coordinator cannot manufacture these guarantees for a participant that only accepts ordinary writes.

The prepare phase collects durable owner promises. The commit decision is recorded once all required participants are prepared and authorization is valid. The commit phase applies that decision to each participant. A participant timeout after the decision is COMMIT_OUTCOME_UNKNOWN, not permission to abort or issue a contradictory command. Recovery must query the participant and repeat only the same idempotent decision.

A strict 2PC transaction can block when the decision authority or participant is unavailable. Prepared work must have an explicit lease/expiry policy and recovery owner; expiry alone cannot silently convert a durable COMMIT decision to ABORT. PostgreSQL's own documentation describes prepared transactions as a facility intended for an external transaction manager, warns against leaving them prepared for long periods and requires the manager to close them promptly. AL-627 therefore does not presume that 2PC is appropriate for every IThink owner.

### 5.2 Staged non-atomic publication

If even one required owner lacks durable prepare support, the protocol must not claim global atomicity. A staged publication path may be used only when AL-413 and the affected owners approve the consistency model and the consumer visibility restrictions.

Each owner commits a local conditional change against its expected version. The protocol records every outcome. During the interval between first and last owner commit, the logical revision is PARTIALLY_COMMITTED; consumers either remain on a known prior complete view, use an explicitly supported version barrier, or block mixed reads. Once every required owner commit and required acknowledgement is reconciled, the publication can be closed. This is eventual convergence under stated conditions, not instantaneous atomic visibility.

### 5.3 Compensation and epistemic history

Business saga examples often reverse earlier local effects through compensating transactions. Epistemic revisions require stricter treatment: historical evidence, prior accepted beliefs, source corrections, proof certificates and event history must not be erased. Where a committed owner change needs correction, create a new authorized AL-443 revision event that references and supersedes the earlier effect. The original transaction remains in the audit history. Some effects may be non-compensable; they require human review or a forward repair.

### 5.4 Notification and read visibility

A transactional outbox is a useful owner-local pattern where a canonical owner can atomically persist its local state change and a notification intent. Delivery remains at-least-once in many deployments; consumers must deduplicate with stable event IDs and apply event plus local update atomically where possible. If the owner has no outbox capability, AL-627 records the notification gap and relies on reconciliation; it does not create an outbox.

Consumers must never merge arbitrary latest values from several owners into an invented consistent state. They must use a supported snapshot/version barrier, remain on a previously complete state, or expose a blocked/partial result.

## 6. State machine

DRAFT → PARTICIPANTS_RESOLVED → CAPABILITIES_RESOLVED → INTENT_FROZEN → PREPARING → PREPARED_ALL → DECISION_COMMIT | DECISION_ABORT → COMMITTING | ABORTING → OWNER_OUTCOMES_RECONCILED → NOTIFYING → ACKNOWLEDGING → VISIBILITY_RECONCILED → PUBLICATION_CLOSED

Alternative terminal/intermediate states: PREPARE_REJECTED, REBASE_REQUIRED, ABORT_INCOMPLETE, COMMIT_OUTCOME_UNKNOWN, PARTIALLY_COMMITTED, COMMIT_IN_DOUBT, PROPAGATION_PENDING, MIXED_VIEW_BLOCKED, RECOVERY_BLOCKED, COMPENSATION_REQUIRED, HUMAN_REVIEW, SUSPENDED, INCOMPLETE.

No transition may infer a commit decision from elapsed time, message order, one participant's response or a best-effort retry. A durable COMMIT decision is never changed to ABORT because a later participant is slow. An abort decision is never changed to COMMIT. If the outcome cannot be established, the state remains unknown and the owner must be queried.

## 7. Crash, retry and concurrency semantics

- **Crash before decision:** no owner commit is permitted. Recover the frozen intent, expire or abort prepared local work according to the owner contract, and revalidate the baseline.
- **Crash after durable COMMIT decision:** only COMMIT may be retried. Reconcile each owner; never send ABORT.
- **Crash after durable ABORT decision:** only ABORT may be retried.
- **Lost commit response:** query owner-native version and transaction receipt; do not assume the commit failed.
- **Duplicate command:** reuse the same idempotency key and intent digest; owner deduplicates or returns the prior receipt.
- **Same key, different digest:** reject as idempotency collision.
- **Concurrent update before prepare:** rebase or abort before any decision.
- **Concurrent update after prepare:** participant conditional commit must reject stale token or honor its documented reservation; otherwise strict protocol is unsupported.
- **Overlapping revisions:** AL-443 resolves semantic conflict; AL-627 blocks silent overwrite and routes a new candidate/revision when needed.
- **Notification loss:** committed state remains committed, but propagation remains pending until recipient reconciliation.
- **Out-of-order notification:** recipient checks owner sequence and event dependencies; stale event cannot roll state backwards.
- **Participant contract change:** invalidate preparation if API/schema/guarantee version changed materially.
- **Resource exhaustion:** preserve checkpoint and mark partial; never claim completion.

## 8. Consumer and owner contracts

- **AL-443:** owns transaction semantics, candidate state, policy, impact closure, revision certificate and semantic closeout. AL-627 returns publication evidence and partial/recovery state.
- **AL-113/423:** own canonical state; provide local baseline tokens and conditional owner-local write receipts.
- **AL-413:** authorizes durable knowledge governance and retention.
- **AL-420:** sequences the workflow and resumes it; does not decide epistemic content or issue owner authority.
- **AL-075:** supplies authority/delegation references.
- **AL-083/065:** supply affected owner set and dependency closure.
- **AL-071:** governs evidence applicability and invalidation.
- **AL-130/145/182/183:** retain event/provenance evidence and diagnostics.
- **AL-442:** recomputes derivations against the resulting owner version vector.
- **AL-435/479:** consume the final epistemic and evidence state.
- **AL-626/599/602:** supply assurance, formal evidence and verification receipt constraints.

## 9. Safety and failure containment

AL-627 is documentary and read-only. It does not write databases, send messages, acquire locks, run 2PC, publish events, execute compensation or authorize knowledge promotion. Protocol fixtures use synthetic owner identities and simulated receipts only.

Mandatory safeguards:
- No participant commit before durable decision.
- No commit decision before all required prepare receipts and authorization in strict mode.
- No global atomicity claim when any required participant lacks prepare support.
- No inference from timeout to commit/abort.
- No change of durable decision after crash.
- No duplicate effect from repeated identical command where owner idempotency is promised.
- No rollback that erases canonical history.
- No read view that silently mixes owner versions.
- No propagation-complete claim before required semantic acknowledgements.
- No semantic revision-complete claim by AL-627 alone.

## 10. Explicit non-goals

AL-627 does not create a transaction coordinator, distributed lock manager, fencing-token issuer, scheduler, message broker, outbox/inbox database, event ledger, provenance graph, canonical state store, belief revision engine, knowledge graph, second World Model, compensation engine or new authorization service. It does not assume all owners support 2PC, exactly-once delivery, global serializability or atomic visibility. It does not replace AL-443 or AL-420.

## 11. Twenty-seven detailed procedures

### AL627.01 — Establish the logical revision transaction identity

**Purpose:** Bind one revision intent across all participating canonical owners without creating a competing revision ledger.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Resolve the AL-443 RevisionTransaction, revision episode, baseline snapshot vector, candidate state, immutable event ID, policy revision, intended scope and idempotency key. Retain owner-native references. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Revision Transaction Anchor (RTA). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Missing baseline, policy or canonical AL-443 anchor yields TRANSACTION_UNRESOLVED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** One immutable transaction anchor maps to one AL-443 revision episode and one intended logical state transition. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.02 — Derive the exact participant set

**Purpose:** Identify every canonical owner whose data or obligations are materially affected.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Compute participants from AL-443 impact manifest, dependency closure and AL-083/065 owner-native dependency references. Distinguish required state writers, evidence-only readers, notification recipients and optional observers. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Participant Manifest (PM). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Unknown required owner or incomplete dependency closure yields PARTICIPANT_SET_INCOMPLETE. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Every participant has an owner identity, responsibility, affected references and required protocol role. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.03 — Resolve participant authority and capabilities

**Purpose:** Ensure each participant can perform only the owner-local operation it owns.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Bind AL-413 governance approval, AL-075 authority/delegation, owner API capabilities, supported prepare/commit/abort semantics, version preconditions and retention constraints. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Participant Capability Contract (PCC). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Unsupported atomicity, missing authority or absent owner API contract yields CAPABILITY_UNSUPPORTED or AUTHORITY_REQUIRED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** The protocol never assumes all owners support a common database transaction. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.04 — Freeze the revision candidate and intent

**Purpose:** Prevent the meaning of the revision from changing during publication.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Bind exact candidate content/digest, additions, withdrawals, suspensions, branch changes, policy, approvals, affected entities, expected owner effects and notification plan. Any semantic edit creates a new candidate revision. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Frozen Revision Intent (FRI). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Candidate mutation after freeze yields INTENT_CHANGED and requires a new preparation round. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Every owner prepares against the same immutable intent identity and digest. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.05 — Establish baseline version vector and read consistency

**Purpose:** Ensure all participants assess one declared logical baseline.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Capture owner-native revision/version tokens and snapshot vector; record read time, valid-time, epistemic-time, consistency guarantees, missing versions and skew. Use owner-native conditional reads. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Baseline Version Vector (BVV). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Missing or incompatible version token yields BASELINE_UNSAFE. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** The baseline vector states exactly which owner revisions were read and what cross-store consistency is not guaranteed. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.06 — Classify the required atomicity model

**Purpose:** Select a protocol only when the participating stores actually support its semantics.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** For each participant classify local atomic transaction, durable prepare/2PC, conditional append, idempotent local commit, staged publication or unsupported. Choose strict prepare/commit only if all required participants support it; otherwise choose explicitly non-atomic staged publication with visibility restrictions. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Atomicity Capability Matrix (ACM). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Mixed or unsupported capabilities cannot be silently described as globally atomic. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** The selected model and its guarantees are explicit before any owner mutation. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.07 — Prepare owner-local changes without publication

**Purpose:** Ask each required owner to validate and durably stage its exact local change.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Submit frozen intent, owner-local delta, expected version, authority references and expiry to the canonical owner. Require a durable prepare receipt or explicit unsupported/rejected response. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Owner Prepare Receipt (OPR). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Missing, expired, rejected or ambiguous prepare receipt blocks commit decision. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Every prepared receipt binds owner, transaction, intent digest, baseline token, staged delta digest and expiry. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.08 — Validate prepare receipt completeness

**Purpose:** Ensure owner acknowledgements mean durable, enforceable preparation—not receipt of a request.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Check receipt provenance, status, owner identity, transaction ID, intent digest, baseline, resource reservation, abortability, expiry, durability promise and local atomicity scope. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Prepare Completeness Assessment (PCA). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** A receipt that only acknowledges message receipt is not PREPARED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Prepared means the owner can honor the declared commit/abort contract under its documented failure model. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.09 — Reconcile concurrent baseline changes

**Purpose:** Detect changes that invalidate preparation before the commit decision.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Compare current owner versions with prepared baseline tokens; identify semantic conflicts, write-write conflicts, changed policy/authority, dependency updates and new evidence. Require owner-native compare-and-swap or equivalent conditional commit where available. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Concurrency Reconciliation (CR). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Any conflicting or unrecognized baseline change yields REBASE_REQUIRED or ABORT_REQUIRED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** No stale prepared candidate is committed on the assumption that the earlier read is still current. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.10 — Decide commit, abort or staged publication

**Purpose:** Choose a durable protocol decision from complete participant evidence.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Require all mandatory prepare receipts, valid authorization, matching intent digest, acceptable baseline and policy. Record COMMIT_DECIDED or ABORT_DECIDED before issuing participant commands. If strict prepare unavailable, require explicit policy approval for staged publication and mark non-atomic. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Revision Commit Decision (RCD). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Missing required receipt or authority forbids COMMIT_DECIDED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** A transaction has one immutable decision; timeouts alone never imply commit or abort. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.11 — Persist the decision before dispatch

**Purpose:** Prevent a coordinator crash from producing contradictory participant commands.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Use the existing canonical revision/event/provenance owners to persist the decision reference and its digest before sending commit/abort commands. Bind sequence, decision time, authority and participant manifest. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Durable Decision Anchor (DDA). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** If decision persistence is unknown, no participant command is issued. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Recovery can determine the chosen decision without inferring it from a subset of participant outcomes. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.12 — Commit prepared owner-local changes

**Purpose:** Apply the single durable commit decision to each prepared participant.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Dispatch idempotent owner-local commit command with exact transaction ID, decision reference, intent digest and participant token. Record each response and resulting owner version. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Owner Commit Receipt (OCR). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Unknown response yields COMMIT_OUTCOME_UNKNOWN and reconciliation, never speculative retry with a new transaction identity. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Each successful receipt proves only that one named owner committed its exact local delta. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.13 — Abort prepared owner-local changes

**Purpose:** Release staged work when the durable decision is abort.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Dispatch idempotent abort to each prepared participant, collect owner receipts and preserve the original candidate and history. Do not delete the revision episode or erase preparation evidence. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Owner Abort Receipt (OAR). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Any participant that cannot confirm abort leaves ABORT_INCOMPLETE and requires recovery. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Abort completion requires every required prepared owner to confirm its local abort or explicit terminal owner disposition. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.14 — Handle mixed commit outcomes without false atomicity

**Purpose:** Represent partial publication truthfully when participants have different results.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Reconcile committed, not-committed, unknown, rejected and unavailable participants against the durable decision. Publish a partial-commit manifest and block dependent claims requiring the complete logical revision. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Partial Publication Manifest (PPM). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Mixed outcomes yield PARTIALLY_COMMITTED or COMMIT_IN_DOUBT, never COMMITTED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** A single logical revision is not called complete until all required owner commits and mandatory acknowledgements are reconciled. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.15 — Recover after coordinator or participant crash

**Purpose:** Resume from durable protocol evidence rather than replaying assumptions.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Load DDA, participant manifest, prepare/commit/abort receipts, owner versions and last checkpoints. Reconcile each participant before retry; obey the already durable decision and owner idempotency contracts. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Revision Recovery Checkpoint (RRC). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Missing decision evidence or conflicting receipts yields RECOVERY_BLOCKED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Crash recovery never changes a durable decision and never reuses a new identity for the same logical operation. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.16 — Make retries idempotent and deduplicate delivery

**Purpose:** Prevent duplicate notifications or retries from repeating owner mutations.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Bind stable command/event IDs, transaction ID, participant ID, intent digest, operation kind and monotonic owner sequence. Consume owner-native deduplication receipts and preserve duplicate-delivery history. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Idempotent Delivery Record (IDR). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Same key with different intent digest is a collision and must be rejected. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** At-least-once delivery may occur; repeated identical command processing must not duplicate the logical owner effect where the owner contract promises idempotency. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.17 — Preserve per-owner ordering and causal sequence

**Purpose:** Prevent a later revision from overtaking an unresolved earlier revision on the same canonical subject.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Compare owner-native sequence/version preconditions and dependency order; enforce per-subject ordering only through owner contracts. Identify gaps, duplicates, reordering and concurrent revision conflicts. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Owner Sequence Reconciliation (OSR). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Missing sequence or conflicting order yields ORDER_UNRESOLVED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** The protocol distinguishes local owner order from global causal order. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.18 — Publish change notifications safely

**Purpose:** Ensure downstream owners learn of committed changes without dual-write ambiguity.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Consume owner-native atomic change/outbox references where available; bind notification to the committed owner revision, event ID, intent digest and required recipient set. If no atomic outbox exists, mark publication gap and reconcile. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Revision Notification Manifest (RNM). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Commit without confirmed notification is COMMITTED_PROPAGATION_PENDING, not fully closed. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** A notification cannot precede or falsely imply an uncommitted owner mutation. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.19 — Reconcile recipient acknowledgements

**Purpose:** Determine whether every required downstream owner has observed and processed the revision.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Track recipient-specific received, admitted, applied, rejected, deferred and unknown states with owner-native event IDs, applied version and result reference. Distinguish transport receipt from semantic application. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Propagation Acknowledgement Matrix (PAM). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Missing required semantic acknowledgement leaves propagation pending. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Completion requires exactly the acknowledgements mandated by the frozen impact manifest and owner policy. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.20 — Contain stale reads during partial publication

**Purpose:** Prevent consumers from combining incompatible old/new owner revisions as if they were one coherent state.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Publish a revision visibility envelope describing participant versions and incomplete components. Consumers must request a consistent owner-native snapshot, use a supported version barrier, or remain in bounded old-state view; never mix silently. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Revision Visibility Envelope (RVE). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Consumer cannot establish compatible view yields MIXED_REVISION_VIEW_BLOCKED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Every exposed read declares whether it sees prior complete state, new complete state or a bounded partial state. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.21 — Resolve superseding revisions and overlapping transactions

**Purpose:** Prevent two revisions from independently publishing incompatible candidates against the same baseline.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Detect overlapping participant sets and affected subjects; compare causal order, baseline vectors, intent digests and owner conflict outcomes. Require owner-native conditional update or AL-443 rebase/new revision episode. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Overlap Resolution Record (ORR). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Unresolved overlap yields SERIALIZATION_REVIEW_REQUIRED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** No later transaction silently overwrites or invalidates an earlier committed revision. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.22 — Define compensation eligibility for epistemic changes

**Purpose:** Distinguish reversible staged writes from irreversible historical knowledge events.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Classify each owner operation as abortable-before-commit, reversible by a new compensating event, append-only/non-compensable or externally irreversible. Preserve historical publication and create a new correction/supersession event instead of erasure. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Compensation Eligibility Profile (CEP). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Unknown compensation semantics blocks automatic compensation. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Compensation is a new governed revision, not deletion or time reversal. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.23 — Execute authorized compensating revision when needed

**Purpose:** Restore a coherent current view after a committed subset cannot be completed, where owners permit compensation.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Require AL-413 and owner authorization; create a linked new AL-443 revision event referencing the partial transaction, exact committed effects, reason and target successor state. Use owner-native changes and fresh baseline checks. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Compensating Revision Link (CRL). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** No authority or non-compensable owner effect yields HUMAN_REVIEW/REPAIR_REQUIRED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** The original partial publication remains auditable and the compensating revision has its own identity and evidence. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.24 — Reconcile participant contract evolution

**Purpose:** Detect when owner APIs, schemas or transaction semantics changed during a long-running revision.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Pin capability-contract versions and verify they remain valid at prepare, decision, commit and recovery. Route changed schema/policy to AL-120/413 and affected owners. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Participant Contract Drift Report (PCDR). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Contract version mismatch yields REPREPARE_REQUIRED or REVIEW_REQUIRED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** No prepared receipt is reused after its owner contract expires or changes materially. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.25 — Audit transaction evidence and reconstruct state

**Purpose:** Make the final outcome independently reconstructable from owner-native evidence.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Join exact AL-443 transaction anchor, baseline vector, participant manifests, prepare receipts, decision, commit/abort receipts, notifications, acknowledgements, visibility envelope, compensation links and AL-130/145 provenance. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Revision Publication Evidence Bundle (RPEB). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Missing critical receipt or provenance gap yields EVIDENCE_INCOMPLETE. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** An auditor can reconstruct which owners changed, when, under which decision and what remains pending. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.26 — Close, suspend or escalate the revision publication episode

**Purpose:** Declare a terminal state only when the protocol obligations for that state are met.

**Inputs:** Canonical AL-443 RevisionTransaction, revision episode, candidate successor state, policy and baseline snapshot vector; AL-083/065 dependency and affected-owner references; AL-413 governance approval; AL-075 authority/delegation; owner-native capability contracts and version tokens; AL-113/423 state-owner records; AL-130/145/182/183 provenance and event references; AL-420 workflow checkpoint; AL-071 evidence lifecycle findings; AL-442 recomputation obligations; AL-435/479 epistemic/evidence handoffs; AL-626/599/602 assurance receipts.

**Operations:** Compare frozen required participants, durable decision, owner outcomes, notifications, acknowledgements, visibility restrictions, recovery obligations and AL-443 closure conditions. Produce explicit status and outstanding debt. Preserve the exact transaction identity, immutable candidate digest, participant set, local capability, expected owner version, durable decision, owner-local result, notification and acknowledgement evidence. Never infer a state transition from a request, timeout, transport acknowledgement or partial set of owner responses.

**Output:** Revision Publication Closure (RPC). The output is a read-only cross-owner protocol assessment and owner-native receipt manifest. It does not perform the state mutation, send the command, issue authority or create a new canonical transaction.

**Failure and recovery:** Unresolved owner, notification, visibility or recovery obligation yields SUSPENDED/INCOMPLETE/REVIEW_REQUIRED. Preserve every owner receipt, unresolved outcome, baseline mismatch and partial effect. Resume only from durable AL-443/owner-native evidence and the existing immutable decision. If the decision or owner outcome cannot be established, retain UNKNOWN/IN_DOUBT and route to the responsible owner or human reviewer.

**Verification obligation:** Publication closure and semantic revision closure remain distinct; no stronger status is inferred. Test crashes before and after the durable decision, lost responses after successful commits, duplicate and reordered messages, participant refusal, expired preparation, baseline races, contract drift, notification loss, partial owner publication, non-compensable history, stale reads and missing semantic acknowledgements. Scenarios remain NOT_STARTED until executed and independently recorded.

### AL627.27 — Maintain protocol liveness, escalation and bounded termination

**Purpose:** Ensure that an unavailable participant, unresolved owner outcome or non-progressing notification path cannot leave a revision silently appearing active or complete forever.

**Inputs:** Durable decision anchor; participant manifest; per-owner prepare/commit/abort status; owner availability and retry policy; AL-420 workflow checkpoints; AL-413 authority; owner-defined deadlines and expiry; notification and acknowledgement matrix; resource budgets; recovery and escalation history.

**Operations:** Evaluate progress only against owner-declared deadlines, retry limits and liveness conditions. Distinguish a temporarily unavailable participant, expired preparation, permanently unsupported operation, unknown commit outcome, unresolved semantic acknowledgement and policy-blocked escalation. Produce a bounded next-action recommendation for AL-420 and the responsible canonical owner. Preserve all prior attempts, receipts, wait intervals and resource consumption. A liveness timeout may trigger reconciliation or escalation but never choose COMMIT/ABORT, invent a participant result, or relax a required safety/knowledge constraint.

**Output:** Protocol Liveness and Escalation Assessment (PLEA), containing last confirmed progress, stalled participant, durable decision, remaining obligations, expiry status, permitted recovery action, escalation owner, retry budget and terminal uncertainty.

**Failure and recovery:** Missing deadline policy, unknown participant status or insufficient evidence yields LIVENESS_UNKNOWN and human/owner review. Exhausted retries yield SUSPENDED or ESCALATION_REQUIRED, not success. Resume only from the same transaction identity and durable decision after owner state is reconciled.

**Verification obligation:** Test permanently unavailable participant, intermittent recovery, deadline expiry before and after decision, retry-budget exhaustion, contradictory owner replies, repeated recovery without progress, and escalation authority unavailable. Verify no timeout invents commit/abort and no nonterminal state is falsely closed.

## 12. Maturity and acceptance

L1 documentary protocol specification. Structural acceptance requires 27 detailed procedures with six mandatory sections each, 260 unique invariants, 26 read-only projections, 104 validation scenarios, ten research sources and README/source-index registration. No transaction manager, distributed coordinator, database write, SQL migration, outbox, broker, 2PC execution, compensation execution, runtime integration, benchmark, empirical test, formal proof, CI or GitHub Actions run is included. All 104 scenarios remain NOT_STARTED.

## 13. Research interpretation and limitations

Two-phase commit is valid only when participants implement durable prepare and the transaction decision is reliably managed. PostgreSQL documents PREPARE TRANSACTION as a facility for an external transaction manager and cautions against leaving prepared transactions open. A participant that cannot durably prepare cannot be treated as a 2PC participant by convention.

When owner stores cannot share a distributed transaction, saga-style local transactions and compensating actions may help eventual convergence, but they introduce eventual consistency, idempotency, concurrency and observability concerns. For epistemic data, compensation must be an append-only, authorized corrective revision; the original historical state is never erased. Transactional outbox patterns reduce the dual-write gap between a local state change and notification, but duplicate delivery remains possible and consumers must be idempotent. These are protocol design patterns, not proof that IThink currently implements them.

The protocol deliberately offers no universal guarantee of global atomicity, exactly-once transport, serializable cross-store snapshots or instantaneous visibility. Each guarantee must be supported by every relevant canonical owner and the exact implementation contract.
