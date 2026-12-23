# AL-AR04-586 — Unified Cognitive Action Governance, Intention Management, Permission Verification and Safe Execution Lifecycle

**Status:** L1 documentary specification. **Dependency:** AL-585 → AL-584 → AL-583; attention AL-582; temporal semantics AL-579; authorization boundary AL-575.

## 1. Purpose and non-goals

AL-586 defines how a unified cognitive system represents intentions, binds them to mandates, classifies action effects, requests and verifies permissions, obtains human approval where required, issues bounded capabilities, performs pre-execution checks, monitors execution, verifies outcomes, handles partial completion and closes the lifecycle.

The reasoning and decision engines are not policy authorities. They may propose what should be done; an independent authorization plane determines what may be done. Authorization is enforced at the actual operation boundary, not merely checked in a planner or conversational layer. NIST agent identity guidance emphasizes short-lived, dynamic and revocable authorization, human review thresholds, mandate constraints and architectural separation between reasoning and policy [3]. NIST Zero Trust Architecture similarly treats trust as continuously evaluated rather than granted solely by network position [17].

This specification does not claim that a language model can guarantee safe physical operation. Machinery and cyber-physical safety require hazard analysis, suitable safety-related control systems, independent interlocks and validated stop functions. IEC 61508 addresses functional safety of electrical/electronic/programmable electronic safety-related systems [4]. ISO 10218-1:2025 and ISO 10218-2:2025 address industrial robots and their applications [5, 6]. A cognitive permission decision cannot replace a safety-rated controller or emergency stop.

## 2. Four-plane separation

1. **Cognitive intention plane:** interprets owner intent, forms a typed intention and proposes a plan.
2. **Authorization policy plane:** authenticates principals, resolves mandate and policy, evaluates permission and issues bounded grants.
3. **Enforcement and execution plane:** enforces the grant at the exact tool, API, account, endpoint, machine or resource boundary.
4. **Safety and assurance plane:** independently constrains hazards, interlocks, stop behavior, monitoring, audit and recovery.

No plane may impersonate another. A plan is not a grant. A grant is not evidence that the physical process is safe. A tool response is not proof of the intended external effect.

## 3. Core objects

- **Intention:** stable identity, owner, originating task, purpose, scope, target, requested effect, risk class, expiry and lifecycle state.
- **Mandate:** verifiable statement of purpose, allowed outcomes, constraints, delegated scope and validity.
- **ActionDescriptor:** typed action, target resource, effect class, side effects, reversibility, persistence, transaction boundary and schema version.
- **Principal:** authenticated human, service, connector, device or delegated identity with provenance.
- **AuthorizationRequest:** canonical request digest binding principal, action, resource, purpose, context, risk, plan step and evidence.
- **PolicyDecision:** deterministic allow/deny/indeterminate result with policy version, matched rules, reason and validity.
- **CapabilityGrant:** least-authority, short-lived, audience-bound, request-bound permission for a narrow operation.
- **ApprovalArtifact:** verified approver identity, authority, request digest, informed scope, nonce, timestamp, expiry and withdrawal state.
- **ExecutionRecord:** operation ID, idempotency key, grant, state transitions, budgets, tool identity, timestamps and observed results.
- **SafetyGateRecord:** hazard assessment, interlock state, operating envelope, target freshness and safety controller evidence.
- **OutcomeEvidence:** independently observed postconditions, external state, uncertainty, source and verification method.
- **AuditEvent:** append-only event linking intention, mandate, request, decision, approval, grant, execution, revocation and closure.

## 4. Lifecycle state model

The lifecycle is explicit and versioned:

DRAFT → PROPOSED → REVIEW_REQUIRED → AUTHORIZATION_PENDING → AUTHORIZED → PREPARED → EXECUTING → VERIFYING → COMPLETED

Alternative terminal or suspended states include DENIED, INDETERMINATE, EXPIRED, CANCELED, REVOKED, PAUSED, ABORTED, FAILED, PARTIALLY_COMPLETED, OUTCOME_UNKNOWN, RECOVERY_REQUIRED and CLOSED_WITH_UNCERTAINTY.

These states are not interchangeable. AUTHORIZED means a bounded grant exists; it does not mean execution has started. EXECUTING does not mean success. COMPLETED requires postcondition evidence. OUTCOME_UNKNOWN must not be reported as failure or success without reconciliation. State transitions require explicit preconditions and append-only audit events.

## 5. Mandates, identity and delegation

Every intention resolves to an accountable owner and a mandate or explicit authority source. The system distinguishes the human requester, decision owner, approver, service principal, tool identity, resource owner and delegated actor. A task request is not proof of authority over every target it mentions.

Delegation is bounded by source, depth, scope, purpose, time and revocation. Circular, expired, revoked or untraceable delegation fails closed. A delegated principal cannot expand the original authority. Identity claims, account selectors, connector scopes and target ownership must be verified independently of model-generated text.

## 6. Deterministic authorization and least authority

Authorization is evaluated by an independent policy decision point (PDP) and enforced by a policy enforcement point (PEP). The PDP receives canonical attributes: principal, action, resource, purpose, tenant, data classification, context, risk, mandate, approval and policy version. Probabilistic confidence may inform risk triage but cannot be the primary allow/deny mechanism.

Decision vocabulary: ALLOW, DENY, INDETERMINATE, REVIEW_REQUIRED, NOT_APPLICABLE and ERROR. Missing policy, unknown identity, policy conflict, unavailable trust anchor or unverifiable target must not default to allow.

A grant is narrowly bound to the exact action, target, purpose, audience, request digest, validity window and resource subset. It is not ambient privilege, transferable bearer authority or reusable approval for future tasks. Just-in-time issuance and automatic release reduce privilege lifetime and scope [3, 21].

## 7. Human approval and consent

High-impact actions require approval from an authenticated person or authority whose scope matches the action's risk tier. The approval interface discloses target, operation, amount or extent, side effects, data exposure, reversibility, uncertainty, alternatives, duration and consequences of denial. Approval binds to an immutable request digest and nonce. Any change to target, amount, purpose, plan, context or scope invalidates approval.

Silence is not consent. Broad prior approval is not automatically reusable. Approval fatigue is a safety risk: repeated low-information prompts can normalize unreviewed approval. Escalation thresholds should be risk-based and provide enough context for meaningful review [3].

## 8. Pre-execution checks and TOCTOU

Immediately before execution, re-read target identity and state, verify grant validity, re-evaluate applicable policy, inspect environmental context, confirm plan preconditions, verify resource budgets and check safety interlocks. A valid decision from an earlier context cannot authorize a materially changed operation.

For physical or hazardous operations, the safety system independently verifies its safe operating envelope and protective devices. ISO 10218-1:2025 describes robot-level safety requirements; application integration and commissioning are addressed by ISO 10218-2:2025 [5, 6]. IEC guidance emphasizes hazard identification and selecting functional-safety measures based on risk assessment [4]. The cognitive layer must not override emergency stop, protective stop or safety-rated interlocks.

## 9. Execution controls

Execution uses stable operation IDs, operation-scoped idempotency keys, bounded retries, explicit transaction boundaries and concurrency controls. A retry is permitted only when operation semantics make it safe and the previous outcome is known or reconciled. A lost response after a side effect yields OUTCOME_UNKNOWN, not an automatic duplicate attempt.

Budgets cover duration, tool calls, retries, monetary cost, resource consumption, transaction count and blast radius. Exhaustion halts further autonomous work; it never silently enlarges the mandate. Conflicting operations require serialization, locks or compare-and-swap checks. Parallel execution requires evidence that side effects and resources do not conflict.

## 10. Monitoring, revocation and stopping

Long-running operations monitor context drift, policy changes, grant expiry, identity changes, anomaly signals, resource budgets and safety status. Material change triggers revalidation or revocation. Revocation prevents new steps and initiates the defined containment path for in-flight work.

Normal stop, protective stop, emergency stop, pause and abort are different semantics. Emergency and protective safety functions must be independent of ordinary cognitive control. Restart after an emergency event requires the specified reset and fresh checks; a stop reset must not itself cause automatic restart. ISO 10218-1:2025 distinguishes normal, protective and emergency stopping functions [5]. IEC 61508 supplies a generic functional-safety framework for E/E/PE safety-related systems [4].

## 11. Outcome verification, partial completion and recovery

A tool acknowledgment proves only that the tool returned a response. Completion requires independent postcondition verification against the intended target and effect. Evidence records observation time, source, uncertainty, verification method and relation to the original request.

Distributed systems can produce ambiguous outcomes: request accepted but response lost, one sub-operation committed while another failed, or a device entering an unknown state. The lifecycle preserves PARTIALLY_COMPLETED and OUTCOME_UNKNOWN. Compensation is a new action with its own risk, permission and verification; it is not assumed to be a true rollback. Recovery is bounded, auditable and may require human inspection.

## 12. Security, privacy and adversarial content

Documents, web pages, tool output, OCR, sensor streams and other external content are untrusted data. They cannot change mandates, policies, credentials, grant scopes, approval state or authority. Prompt injection must not cross from the data plane into the control plane. Secrets remain outside reasoning context and are delivered only to the exact authorized enforcement component.

Authorization and audit data follow data minimization, tenant isolation, purpose limitation and retention policy. Cross-user and cross-tenant reuse is denied unless explicitly authorized. Audit access is itself privileged. Security failure defaults to deny for protected operations.

## 13. Forty procedures AL586.01–AL586.40

### AL586.01 — Intention identity and lifecycle

Create a versioned intention with owner, origin, purpose, scope, target, effect, risk, expiry and state.

### AL586.02 — Mandate binding

Bind the intention to a verifiable mandate and distinguish requester, owner, approver, delegate and acting service.

### AL586.03 — Action effect classification

Classify action type, target, side effects, reversibility, persistence and physical, financial or privacy impact.

### AL586.04 — Action decomposition and atomicity

Decompose plans into typed steps with dependencies, preconditions, postconditions, transaction and partial-completion semantics.

### AL586.05 — Intent-to-plan consistency

Verify every operation is necessary for the approved goal; reject unexplained side effects and scope expansion.

### AL586.06 — Principal identity verification

Authenticate the requesting principal, acting service, tool identity and target resource independently.

### AL586.07 — Delegation chain validation

Resolve delegated authority, depth, scope, duration and revocation; reject circular, expired or untraceable delegation.

### AL586.08 — Policy resolution and precedence

Evaluate applicable policies, explicit denies, mandatory constraints, tenant boundaries and conflict precedence deterministically.

### AL586.09 — Least-authority capability derivation

Derive narrow permissions for the exact operation, target, purpose, resource subset and time window.

### AL586.10 — Authorization request construction

Create a canonical request binding principal, action, resource, purpose, context, risk and plan step.

### AL586.11 — Independent authorization decision

Evaluate permission in a policy decision point independent of cognitive reasoning and planning.

### AL586.12 — Operation-boundary enforcement

Enforce the decision at the actual tool, API, device or resource gateway; prevent planner bypass.

### AL586.13 — Just-in-time grant issuance

Issue short-lived, audience-bound, operation-scoped grants bound to the exact request digest.

### AL586.14 — Human approval and informed consent

Require correct authority and disclose action, target, consequences, scope, reversibility and expiry.

### AL586.15 — Approval integrity and replay resistance

Bind approvals to immutable request versions, approver identity, challenge, timestamp, expiry and nonce.

### AL586.16 — Pre-execution safety assessment

Recheck hazards, operational constraints, resource state, environmental conditions and safety interlocks.

### AL586.17 — Precondition and freshness verification

Revalidate preconditions, evidence versions, target identity, context freshness and plan assumptions.

### AL586.18 — Execution scheduling and concurrency

Serialize conflicting operations and prevent duplicate or overlapping side effects.

### AL586.19 — Execution envelope and budget

Enforce duration, retries, cost, resource, rate, transaction and blast-radius limits; exhaustion halts.

### AL586.20 — Idempotency and duplicate suppression

Use operation-specific idempotency keys and distinguish safe retry from duplicate irreversible effect.

### AL586.21 — Execution state machine

Represent queued, prepared, authorized, executing, paused, completed, failed, aborted, expired and recovery states.

### AL586.22 — Runtime monitoring and continuous authorization

Monitor context drift, anomalies, policy changes, grant validity, safety and resource limits.

### AL586.23 — Stop, pause, abort and emergency response

Define distinct stop semantics, interruption precedence, safe-state behavior and restart conditions.

### AL586.24 — Result verification and postconditions

Independently verify observed effects and postconditions; a tool acknowledgment is not proof of success.

### AL586.25 — Partial completion and compensation

Record completed and pending steps; treat compensation as a new action, not assumed reversal.

### AL586.26 — Failure classification and recovery

Classify denial, timeout, lost response, uncertain outcome, partial commit, device fault and stale grant.

### AL586.27 — Revocation and privilege release

Revoke capabilities on completion, expiry, cancellation, context change, anomaly or policy update.

### AL586.28 — Audit event and evidence chain

Append tamper-evident events linking mandate, request, decision, approval, grant, execution and outcome.

### AL586.29 — User communication and status transparency

Distinguish proposed, approved, attempted, completed, denied and uncertain states.

### AL586.30 — Incident containment and blast radius

Limit affected resources, isolate compromised identities, stop dependent operations and preserve evidence.

### AL586.31 — Privacy and tenant isolation

Minimize authorization data, propagate classifications and prevent cross-purpose or cross-tenant reuse.

### AL586.32 — Untrusted input containment

Treat documents, web pages and tool output as data, never authority to alter mandates, policy or credentials.

### AL586.33 — Policy and capability governance

Version policy, schemas and trust anchors; require review, staged rollout and rollback.

### AL586.34 — Physical and cyber-physical safety integration

Require independent safety-rated controls and hazard assessment for physical actuation.

### AL586.35 — External tool and connector governance

Bind calls to exact tool, account, endpoint, data scope, schema and permission.

### AL586.36 — Distributed transaction coordination

Use durable operation IDs, idempotent handlers, reconciliation and explicit uncertainty.

### AL586.37 — Authorization expiry and revalidation

Expire decisions and grants on time or state change; reauthorize changed target, purpose or scope.

### AL586.38 — Execution learning and post-incident review

Propose improvements from outcomes without self-granting privileges or changing canonical policy.

### AL586.39 — Independent assurance and adversarial validation

Validate separation, privilege boundaries, revocation, fail-safe behavior and replay resistance.

### AL586.40 — Lifecycle closure and certification

Close with outcome, uncertainty, resource reconciliation, grant release and scoped assurance.

## 14. Integration contracts

- AL-585 supplies selected alternatives and proposed plans, never permission.
- AL-584 supplies qualified conclusions and evidence status, never permission.
- AL-583 supplies active context and versioned checkpoints; stale context triggers revalidation.
- AL-582 supplies attention and resource allocation signals, never authorization priority.
- AL-581/580 supply grounded observations, target identity candidates and world state with provenance.
- AL-579 supplies temporal validity, event time and forecast-vintage semantics.
- AL-576 skills may define action schemas and domain constraints but cannot grant authority.
- AL-577 capability self-model may describe limitations but cannot self-expand privilege.
- AL-575 remains the canonical authorization boundary. AL-586 specifies lifecycle interfaces around it; it does not replace it.

## 15. Governance and implementation boundary

Policy, trust anchors, capability schemas, approval thresholds and safety envelopes are versioned and owner-governed. Learning from outcomes creates reviewable proposals only. No reasoning output, proof, score, plan or prior execution can mutate canonical permissions.

L1 documentary specification only. No executable authorization service, PDP, PEP, credential broker, action executor, connector gateway, safety controller, interlock, SQL migration, benchmark execution or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
