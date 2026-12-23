# AL-AR04-621 — External Effect Outcome Reconciliation and Retry Admissibility

**Status:** L1 documentary architecture specification; Draft PR; no runtime implementation or empirical validation claimed.  
**Scope:** read-only, operation-specific reconciliation of externally consequential effects and retry admissibility across canonical execution, authorization, trace, recovery and provider owners.  
**Normative rule:** `UNKNOWN` is not `FAILED`, `NOT_APPLIED`, `REJECTED` or permission to retry.

## 1. Exact architectural gap

AL-073 already describes action invocation, external receipts and idempotency-key use. AL-130 records external-effect intent/execution/receipt events and preserves UNKNOWN when a receipt is absent. AL-548 separates initiative, commitment, authorization and action execution. AL-560 owns the cognitive cycle and outcome reconciliation. AL-617 reconciles pending effects as one dimension of recovery admissibility. AL-618 interprets external social commitments and discharge evidence.

The remaining gap is not another executor or retry engine. It is a reusable cross-owner contract that answers, for one exact logical operation: **what externally consequential effect is evidenced to have happened; what remains unknown or partial; whether a repeated request would be the same intent; and whether a retry is admissible under the endpoint's actual idempotency contract and current authority?**

A timeout cannot establish that a remote operation did not happen. A provider acknowledgement may establish acceptance without execution. A successful tool call may establish invocation without postcondition. A provider-side idempotency key may deduplicate only within its documented caller, endpoint, payload, and retention scope. A retry that is technically safe may still lack current authorization.

## 2. Canonical ownership and boundaries

| Owner | Canonical responsibility | AL-621 interaction |
|---|---|---|
| AL-073 | Unified runtime, skill invocation, action IDs, execution, idempotency usage | Consume action/attempt references; do not replace runtime |
| AL-130 | Trace events, causal provenance, execution manifests, external-effect trace | Consume event references and trace completeness; no new trace store |
| AL-144/145 | Internal computation causality and fault diagnosis | Route causal questions and discrepancy evidence |
| AL-548 | Goals, commitments, authority, external-action governance | Consume current authorization evidence; never grant authority |
| AL-560 | Cognitive cycles, transitions and outcome reconciliation | Supply operation context; consume OERA and retry receipt |
| AL-602 | Verification semantics and assurance receipts | Preserve owner-native scope/verdict; no verifier |
| AL-617 | Recovery evidence and resume admissibility | Share pending-effect evidence; AL-617 remains recovery authority |
| AL-618 | External social commitment semantics and discharge | Consume effect evidence; do not decide technical retry |
| AL-619 | Accountability and account-giving | Supply answerability context; no blame or liability |
| Provider/target owner | Provider-native transaction, resource state, endpoint contract and receipts | Remains authoritative for provider facts and idempotency behavior |

AL-621 is a **read-only semantic reconciliation contract**. It does not own action identity, action execution, provider transaction records, message delivery, idempotency key generation/storage, retries, cancellation, compensation, authorization, commitments, causal trace, world model, or a global transaction coordinator.

## 3. Normative distinctions

1. **Logical intent** — what the user/authorized principal intended to cause.
2. **Operation identity** — canonical identity for one logical intent, distinct from an individual transport attempt.
3. **Attempt** — one dispatch or delivery try; retries preserve the logical operation identity only when the owner contract says so.
4. **Dispatch** — request leaves the caller's control; does not prove provider receipt.
5. **Acceptance** — endpoint accepted or queued the request; does not prove execution.
6. **Execution** — provider performed work; does not necessarily prove current target postcondition.
7. **Effect** — externally consequential state change or communication.
8. **Observation** — evidence about target state, with source, scope, time and freshness.
9. **Acknowledgement** — protocol response whose meaning is bounded by the endpoint contract.
10. **Idempotency** — repeated requests have the same intended effect only within a declared contract; it is not a universal exactly-once guarantee.
11. **Compensation** — a separate effect intended to offset an earlier effect; it does not erase the original event.
12. **Retry admissibility** — evidence-backed assessment, never execution permission by itself.

## 4. Outcome model

Each dimension is recorded independently:

- dispatch: NOT_DISPATCHED / DISPATCHED / PARTIALLY_DISPATCHED / UNKNOWN;
- delivery: NOT_DELIVERED / DELIVERED / UNKNOWN;
- provider acceptance: ACCEPTED / REJECTED / QUEUED / DEDUPLICATED / UNKNOWN;
- execution: NOT_STARTED / IN_PROGRESS / COMPLETED / PARTIAL / FAILED / CANCELLED / UNKNOWN;
- postcondition: SATISFIED / NOT_SATISFIED / PARTIAL / STALE / NOT_OBSERVABLE / UNKNOWN;
- authorization: CURRENT / EXPIRED / REVOKED / OUT_OF_SCOPE / UNKNOWN;
- idempotency contract: SUPPORTED / UNSUPPORTED / EXPIRED / MISMATCHED / UNKNOWN;
- duplicate relation: SAME_LOGICAL_OPERATION / DISTINCT_INTENT / POSSIBLE_DUPLICATE / UNKNOWN;
- compensation: NONE / PROPOSED / AUTHORIZED / EXECUTED / VERIFIED / PARTIAL / UNKNOWN.

No axis is collapsed into a single Boolean success flag.

## 5. Assessment and retry dispositions

**Operation Effect Reconciliation Assessment (OERA)** dispositions:
- CONFIRMED_NOT_APPLIED
- CONFIRMED_APPLIED
- PARTIALLY_APPLIED
- IN_PROGRESS
- REJECTED
- CANCELLED_EFFECTIVE
- COMPENSATED_WITH_RESIDUALS
- UNKNOWN
- DISPUTED

**Retry admissibility receipt:**
- ALLOW_SAME_INTENT_RETRY — only where the same logical operation is pinned and endpoint contract supports safe replay under current scope/retention.
- ALLOW_NEW_INTENT — the proposed request is explicitly a distinct intent and separately authorized; never disguise it as retry.
- QUERY_ONLY — obtain status evidence; no mutating replay.
- REQUIRE_HUMAN_DECISION — ambiguity or consequence requires human judgment.
- BLOCK — known duplicate risk, revoked authority, expired contract or prohibited operation.
- UNKNOWN — insufficient evidence; non-permissive.

A receipt contains operation reference, exact attempt set, endpoint/target, contract revision, authorization revision, evidence vector, disposition, permitted action class, conditions, expiry, unresolved questions and consumer scope.

## 6. Core assessment algorithm

1. Pin canonical logical intent, operation identity and every known attempt.
2. Bind exact owner revisions and authorization context.
3. Reconstruct dispatch and transport evidence without assuming delivery.
4. Reconcile provider acceptance, execution and terminality separately.
5. Inspect endpoint idempotency semantics, key scope, retention and payload matching.
6. Observe target postconditions through canonical target-state owners where available.
7. Decompose composite operations into effect components; preserve partial outcomes.
8. Detect duplicate, concurrent, late and distinct-intent attempts.
9. Revalidate authorization, consent, deadline, preconditions and external state drift.
10. Produce OERA with explicit UNKNOWN/DISPUTED intervals and exact evidence.
11. Assess retry admissibility for the exact proposed next operation.
12. Route unresolved questions to canonical owners; require human decision where consequence or ambiguity warrants.
13. Publish consumer-specific receipts to AL-560/617/618/619/130.
14. Preserve assessment history; late evidence creates a new revision.

## 7. Failure and containment semantics

- A caller timeout after dispatch is UNKNOWN unless authoritative evidence proves non-delivery or non-application.
- A successful HTTP response or tool return is not automatically external-effect completion.
- A provider ACCEPTED/QUEUED state is not COMPLETED.
- A missing provider status query result is not proof of absence.
- A retry without stable operation identity and endpoint-supported idempotency is not presumed safe.
- An expired idempotency-key retention window invalidates prior retry assumptions.
- Same key with changed intent/payload is a contract violation unless endpoint semantics explicitly permit it.
- A late request may execute after a newer action or cancellation request; retain it as an independent event.
- Cancellation request/acknowledgement does not prove that in-flight work stopped.
- Compensation is a new externally consequential action and requires its own authority and verification.
- Unknown or partial high-consequence effects remain contained; no blind retry, duplicate action or optimistic closure.

## 8. Twenty-six detailed procedures

### AL621.01 — Declare the external-effect reconciliation subject

**Purpose:** Bind one logical external operation to its canonical AL-073/AL-130 execution references, AL-548 authorization and exact intended effect.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Reject ambiguous operation identity; distinguish logical intent, transport attempt, provider operation and observed world effect. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Emit a scoped reconciliation subject with owner references, revision vector and declared decision question. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Missing canonical identity or conflicting operation references yields UNKNOWN and owner-routed clarification. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** One subject is bound to exactly one declared logical intent and preserves all attempt references. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.02 — Separate intent, dispatch, acceptance and effect

**Purpose:** Classify intent creation, authorization, dispatch, transport receipt, provider acceptance, execution, persistence and externally observable effect as distinct events.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Use exact event references and producer semantics; do not infer later stages from earlier acknowledgements. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return a stage-by-stage event map with explicit missing and unknown stages. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Out-of-order or absent events remain unresolved; request canonical evidence. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** An acknowledgment never proves completion unless its contract explicitly defines that effect. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.03 — Define the operation identity and equivalence boundary

**Purpose:** Establish whether attempts refer to the same user intent, same logical operation, same payload revision and same intended effect.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Compare caller scope, intent identity, target, operation type, semantic parameters, revision and idempotency contract. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return an equivalence assessment and exact reasons for SAME_INTENT, DISTINCT_INTENT or UNKNOWN. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Same-looking requests may represent two intended actions; ambiguity blocks deduplication. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Payload equality alone never establishes intent identity. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.04 — Assess idempotency contract strength

**Purpose:** Inspect endpoint-owned contract for supported key scope, retention, payload matching, replay response, conflict behavior and expiration.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Distinguish protocol-level idempotent method semantics from endpoint-specific side effects and business-level equivalence. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return contract evidence and scope-limited retry-safety classification. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Missing, expired or mismatched contract yields UNKNOWN/UNSAFE_TO_RETRY. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Idempotency is asserted only within the endpoint's documented scope and interval. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.05 — Reconcile dispatch evidence and transport ambiguity

**Purpose:** Determine whether a request was not sent, partially sent, transmitted, accepted by transport or has unknown delivery status.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Use producer trace, transport receipts, provider request IDs and causal ordering; preserve gaps. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return dispatch disposition and unresolved delivery interval. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Transport timeout, connection loss or caller crash after dispatch remains UNKNOWN unless evidence excludes delivery. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** A client-side timeout is not proof of non-delivery. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.06 — Reconcile provider acceptance and operation identity

**Purpose:** Determine whether the provider accepted, rejected, queued, deduplicated or could not identify the request.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Consume provider-native receipts and exact operation IDs; preserve provider status vocabulary. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return acceptance state with provider scope and evidence. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Conflicting provider receipts remain DISPUTED/UNKNOWN. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Acceptance means only what the provider contract defines. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.07 — Reconcile execution and terminality evidence

**Purpose:** Compare provider execution events, completion records, cancellation, rejection and terminal-state semantics.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Require endpoint-native evidence whose semantics cover the declared effect, not merely request processing. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return execution state: NOT_STARTED, IN_PROGRESS, COMPLETED, REJECTED, CANCELLED, PARTIAL or UNKNOWN. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Nonterminal or stale status cannot close the operation. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Terminality is operation-specific and evidence-bounded. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.08 — Assess externally observable postconditions

**Purpose:** Check the actual target state or externally visible consequence against the declared postcondition and observation method.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Use canonical target-state owners, versioned observations and freshness bounds; distinguish direct observation from reports. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return postcondition assessment with observed state, scope, time and confidence limitations. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Unobservable or stale target state remains UNKNOWN, not absent. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Provider execution and current world state are separate dimensions. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.09 — Preserve partial and multi-effect outcomes

**Purpose:** Decompose composite operations into declared effect components and reconcile each independently.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Represent completed, pending, failed, compensated and unknown components without flattening. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return a partial-effect matrix and residual obligations. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Any unbounded component prevents whole-operation COMPLETE. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Partial success remains visible even when the parent operation is blocked. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.10 — Detect duplicate and concurrent attempts

**Purpose:** Compare attempts under canonical logical intent, stable keys, provider IDs and causal relations.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Identify duplicate delivery, concurrent submission, late arrival, distinct intent and indeterminate overlap. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return attempt relation set with duplicate confidence and evidence. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Unresolved overlap blocks unsafe retry and triggers owner reconciliation. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Duplicate suppression never erases independent external effects. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.11 — Reconcile late arrivals and delayed execution

**Purpose:** Evaluate requests and receipts arriving after timeout, cancellation, expiry or a newer attempt.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Preserve event time, observation time, provider processing time and causal order separately. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return late-arrival impact and whether previous disposition must be revised prospectively. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Late evidence creates a new assessment revision and may reopen downstream review. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Late arrival changes present knowledge, not historical fact. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.12 — Assess cancellation and stop effectiveness

**Purpose:** Determine whether cancellation was requested, accepted, propagated, honored and whether work continued.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Use cancellation token/receipt and provider-native stop state; assess each effect component. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return cancellation effectiveness with residual in-flight risk. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Missing stop evidence remains IN_PROGRESS/UNKNOWN. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Cancellation intent is not cancellation completion. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.13 — Evaluate compensation and reversal evidence

**Purpose:** Assess whether a separately authorized compensating action was proposed, approved, executed and verified.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Bind compensation to the exact original effect, causal relation, scope and residual differences. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return compensation assessment and remaining divergence. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Irreversible effects and incomplete compensation remain explicit. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Compensation is a new effect, not erasure of the original effect. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.14 — Classify retry safety for the exact operation

**Purpose:** Combine operation semantics, endpoint contract, attempt history, current state, authorization and deadlines.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Choose only among SAFE_SAME_KEY_RETRY, SAFE_NEW_OPERATION, QUERY_ONLY, HUMAN_REVIEW, PROHIBITED or UNKNOWN. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return retry-admissibility receipt with scope, conditions and expiry. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Any unknown prior effect or unsupported idempotency contract prohibits blind retry. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Retry permission is operation-specific, time-bounded and evidence-dependent. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.15 — Reconcile idempotency-key lifecycle and scope

**Purpose:** Check key origin, caller, endpoint, operation binding, payload fingerprint contract, retention and expiry.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Detect key reuse for distinct intent, accidental key rotation, cross-tenant collision and provider retention lapse. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return key-contract conformance and limitations. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Expired or mismatched key cannot justify replay safety. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** A key is meaningful only within its issuer and receiver contract. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.16 — Check payload and semantic drift across retries

**Purpose:** Compare request revisions and normalized semantic parameters across attempts without treating serialization identity as intent identity.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Identify changed target, quantity, recipient, timing, safety constraints, preconditions and effect scope. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return drift report and whether existing key remains valid under provider contract. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Material drift requires new authorization and possibly a new logical operation. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Same key with materially different intent is a contract violation unless explicitly allowed. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.17 — Reconcile authorization and consent at retry time

**Purpose:** Revalidate the current AL-548 authority evidence and any external consent/commitment constraints for the exact retry.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Check actor, scope, purpose, target, amount, environment, validity interval, revocation and human approval requirements. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return current authorization applicability as a separate axis. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Expired, revoked, changed or absent authority blocks retry. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** A technically safe retry may still be unauthorized. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.18 — Check deadline, expiry and temporal admissibility

**Purpose:** Evaluate operation deadline, provider key-retention window, cancellation deadline, business validity and evidence freshness.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Keep wall-clock, monotonic, provider and business times distinct; apply owner-defined uncertainty bounds. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return temporal admissibility and remaining valid interval. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Clock discontinuity or unknown key retention yields UNKNOWN. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** A retry after expiry may be a new action rather than continuation. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.19 — Reconcile external state drift and intervening actors

**Purpose:** Determine whether the target changed after the original request or through an independent actor.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Compare version/ETag/revision, actor provenance, preconditions and causal predecessors. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return target drift and conditional retry safety. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Concurrent modification blocks unconditional replay unless endpoint contract proves safety. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** An operation may be idempotent in isolation but unsafe against changed state. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.20 — Handle provider unavailability and query limits

**Purpose:** Determine whether authoritative status queries are available, bounded, rate-limited and safe.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Use provider-declared read endpoints, consistency windows, rate limits and query semantics. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return query-only plan constraints and next evidence requirement. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Unavailable or eventually consistent query leaves outcome UNKNOWN until a bounded review point. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** A missing query result is not proof of missing effect. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.21 — Preserve cross-owner evidence semantics

**Purpose:** Reconcile AL-130 trace events, AL-560 outcome records, AL-617 recovery matrix, AL-602 assurance receipts and canonical provider records without flattening.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Bind exact revisions and owner-native statuses; keep integrity, authenticity, execution, observation and assurance independent. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return cross-owner evidence matrix with provenance and scope. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Contradictory owner records produce DISPUTED and owner-routed review. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** No consumer may silently promote another owner's weaker status. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.22 — Determine operation-level disposition and uncertainty

**Purpose:** Synthesize stage states, postconditions, partial effects, duplicate relations, authorization and freshness.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Use explicit disposition classes: CONFIRMED_NOT_APPLIED, CONFIRMED_APPLIED, PARTIALLY_APPLIED, IN_PROGRESS, REJECTED, CANCELLED_EFFECTIVE, COMPENSATED_WITH_RESIDUALS, UNKNOWN, DISPUTED. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return a versioned Operation Effect Reconciliation Assessment (OERA). The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Insufficient evidence remains UNKNOWN; conflicting evidence remains DISPUTED. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Disposition names must preserve the evidence ceiling and unresolved intervals. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.23 — Issue retry-admissibility receipt

**Purpose:** Evaluate proposed retry against the OERA, exact operation identity, provider contract and current authorization.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Emit one of ALLOW_SAME_INTENT_RETRY, ALLOW_NEW_INTENT, QUERY_ONLY, REQUIRE_HUMAN_DECISION, BLOCK or UNKNOWN with conditions. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return immutable receipt for AL-560/AL-548 execution gate consumption. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** No retry receipt is permissive if effect state is UNKNOWN and duplicate risk is material. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Retry admissibility is a recommendation/evidence contract, not execution authority. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.24 — Route unresolved discrepancies and human decisions

**Purpose:** Identify which canonical owner can resolve each gap and what exact question/evidence is required.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Route provider status to endpoint owner, authority to AL-548, causal traces to AL-144/145, commitments to AL-618, recovery to AL-617. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return owner-routed issue set and human-decision request when required. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Unresolved high-consequence effects remain contained pending owner/human response. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Escalation does not itself change operation status. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.25 — Publish consumer-specific handoff and lifecycle continuity

**Purpose:** Prepare exact references for AL-560 cycle control, AL-617 recovery, AL-618 commitment discharge, AL-619 accountability and AL-130 trace.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** State what each consumer may infer, what remains prohibited and which revision/expiry invalidates the receipt. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return consumer-scoped handoff package and revalidation triggers. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** Stale receipt or changed owner revision requires new reconciliation. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** A reconciliation receipt is never a universal completion certificate. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL621.26 — Close assessment without erasing uncertainty

**Purpose:** Close only the assessment instance, preserving unresolved effects and follow-up obligations.

**Inputs:** Canonical logical intent and operation references; AL-073 invocation and attempt IDs; AL-130 trace/provenance events; AL-548 authority and consent references; endpoint/target identity and contract version; provider receipts and status vocabulary; target-state observations; AL-560 cycle and outcome references; AL-617 recovery references where relevant; AL-618 commitment references where relevant; temporal, privacy, policy and retention constraints.

**Operations:** Record closure basis, exact evidence, residual risk, next review trigger, superseding assessment and immutable history. Preserve source wording, exact revisions, provenance, validity intervals, observation time and all uncertainty. Treat each attempt as a distinct event linked to a logical operation only through explicit identity evidence.

**Output:** Return closed assessment state: RESOLVED, OPEN_WITH_MONITORING, DEFERRED or ESCALATED. The output is a read-only assessment/projection with canonical owner references, evidence ceiling, unresolved questions and revalidation triggers.

**Failure and recovery:** New late evidence reopens through a new assessment revision, never by rewriting history. Preserve the original evidence and assessment. Request owner-native clarification or a fresh observation; never infer non-execution from silence and never automatically issue another mutating request.

**Verification obligation:** Assessment closure and external-effect closure are distinct. Verify both positive and negative cases, including delayed replies, process crashes, provider-side completion without caller receipt, concurrent actors, partial success, stale observations and changed authorization. Scenario status remains NOT_STARTED until executed and independently recorded.

## 9. Normative data contracts

### 9.1 LogicalOperationReference

`logical_operation_ref, canonical_owner, canonical_id, revision, principal_ref, intent_ref, target_ref, operation_kind, declared_effect, semantic_scope, created_at, expiry, provenance_refs`.

### 9.2 AttemptReference

`attempt_ref, logical_operation_ref, attempt_sequence_if_owner_defined, transport_request_ref, endpoint_ref, payload_revision_ref, idempotency_key_ref_if_any, dispatch_evidence_ref, provider_request_ref, attempt_time, provenance_refs`.

Attempt sequence is not inferred from wall-clock timestamps. Missing sequence remains unknown.

### 9.3 EndpointIdempotencyContract

`endpoint_ref, contract_revision, supported_operation_kinds, key_scope, key_retention, payload_equivalence_rule, replay_response_semantics, conflict_semantics, concurrency_semantics, expiration_behavior, documented_evidence_ref`.

### 9.4 OperationEffectReconciliationAssessment (OERA)

`assessment_id, assessment_revision, logical_operation_ref, attempt_refs[], owner_revision_vector, dispatch_axis, delivery_axis, acceptance_axis, execution_axis, postcondition_axis, authorization_axis, idempotency_axis, duplicate_relation_axis, compensation_axis, disposition, unknown_intervals[], disputed_evidence_refs[], residual_effects[], retry_conditions[], expiry, consumer_scope, provenance_refs`.

### 9.5 RetryAdmissibilityReceipt

`receipt_id, assessment_ref, proposed_next_action_ref, logical_operation_ref, same_intent_or_new_intent, endpoint_contract_ref, authorization_ref, admissibility, allowed_action_class, conditions[], prohibited_assumptions[], valid_until, revalidation_triggers[], consumer_refs[], provenance_refs`.

These are interchange/assessment contracts, not new canonical stores or database schemas.

## 10. Consumer contracts

- **AL-073:** receives an operation-specific assessment; remains the runtime and action-execution owner.
- **AL-130:** retains canonical trace events and execution provenance; AL-621 references, never rewrites, them.
- **AL-548:** retains authority; a retry receipt cannot grant or extend authorization.
- **AL-560:** may use the assessment to keep a cycle WAITING, BLOCKED, PARTIAL, UNKNOWN or eligible for a separately authorized continuation.
- **AL-617:** consumes pending-effect reconciliation as recovery evidence; AL-621 does not decide resume admissibility.
- **AL-618:** consumes effect evidence when assessing commitment fulfillment/discharge; technical completion does not automatically settle a social commitment.
- **AL-619:** may use the assessment as account-giving evidence; uncertainty does not establish misconduct.
- **AL-602:** preserves assurance scope and owner-native verdicts; OERA is not a universal verification certificate.

## 11. Security, privacy and human oversight

Use least-disclosure references to provider records. Do not copy payment credentials, access tokens, private messages or sensitive payloads into a general cognitive context. Retain only the minimum evidence required to identify operation, target, effect, scope and provider status; detailed payloads remain with canonical owners. Human review is required when the effect is high consequence, irreversible, ambiguous, disputed, or cannot be safely reconciled with owner-native evidence. No retry receipt overrides physical interlocks, policy denial, consent withdrawal or human stop.

## 12. Explicit non-goals

AL-621 does not implement a distributed transaction coordinator, saga orchestrator, outbox/inbox, message broker, provider adapter, idempotency-key generator, retry scheduler, polling service, cancellation executor, compensation planner, action executor, permission service, payment system, legal adjudicator, world model, trace store, evidence store or truth engine. It makes no claim that arbitrary external systems support exactly-once execution.

## 13. Maturity and acceptance

Documentary maturity L1 only. No SQL migration, API implementation, runtime change, provider integration, benchmark, live external action, empirical reliability claim, cryptographic verification or CI/GitHub Actions run is included. All 104 validation scenarios are NOT_STARTED. Structural acceptance requires 26 procedures with all six sections, 260 unique invariants, 26 read-only views, 104 scenario IDs, ten research sources, README/source-index registration and explicit owner-boundary review.

## 14. Research interpretation

The sources establish bounded engineering principles, not guarantees for every endpoint. RFC 9110 distinguishes idempotent intended effects from arbitrary side effects and cautions against automatic retry of non-idempotent requests without additional knowledge. AWS guidance emphasizes caller-provided stable request identifiers, semantic replay behavior and late-arriving requests. Google Spanner documents unknown commit status after connection failure; Azure documents duplicate delivery and consumer-side deduplication limits. AL-621 applies these lessons as evidence and governance contracts, not as a claim of universal exactly-once semantics.

