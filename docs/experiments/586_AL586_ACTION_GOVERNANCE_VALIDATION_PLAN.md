# AL-586 — Authorization, execution lifecycle and safe recovery validation plan

**Status:** all scenarios NOT_STARTED. This document defines future tests; it does not claim implementation or execution.

## 1. Validation dimensions

Mandate integrity; principal authentication; delegation; policy precedence; deterministic authorization; least authority; PDP/PEP separation; request binding; JIT grants; human approval; replay resistance; safety gates; TOCTOU; idempotency; concurrency; execution budgets; state transitions; runtime revocation; stop/abort; postcondition verification; partial completion; recovery; audit integrity; privacy; tenant isolation; prompt-injection containment; physical safety independence.

## 2. Scenarios

### EXP-586-001 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Reject intention without accountable owner.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-002 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Detect task and mandate mismatch.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-003 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Reject plan scope expansion.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-004 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Distinguish recommendation from intention.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-005 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Reject expired intention.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-006 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Reject canceled intention.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-007 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Detect undeclared side effect.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-008 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Verify target resource identity.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-009 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Verify action impact classification.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-010 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Preserve intention version on edit.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-011 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Reject untrusted content as mandate.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-012 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Reject inferred preference as authority.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-013 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Validate delegation source.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-014 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Reject circular delegation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-015 — Intention and mandate

- **Status:** NOT_STARTED
- **Purpose:** Audit intention closure.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-016 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Reject unauthenticated principal.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-017 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Reject substituted service identity.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-018 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Reject expired delegation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-019 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Reject revoked delegation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-020 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Resolve explicit deny precedence.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-021 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Fail closed on policy conflict.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-022 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Detect tenant boundary violation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-023 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Reject self-asserted privilege.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-024 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Verify policy version pin.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-025 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Test deterministic policy result.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-026 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Detect stale identity attributes.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-027 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Reject policy outage fallback allow.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-028 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Reevaluate after policy update.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-029 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Check resource ownership.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-030 — Identity and policy

- **Status:** NOT_STARTED
- **Purpose:** Audit policy rationale.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-031 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Grant only least-authority operation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-032 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Reject broad ambient capability.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-033 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Bind grant to request digest.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-034 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Reject grant audience mismatch.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-035 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Reject grant target mismatch.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-036 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Reject grant purpose mismatch.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-037 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Reject expired grant.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-038 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Reject transferred grant.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-039 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Release grant after step.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-040 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Revoke grant on owner cancellation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-041 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Invalidate grant after changed amount.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-042 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Invalidate grant after changed endpoint.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-043 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Reject reused grant nonce.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-044 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Check capability schema version.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-045 — Capabilities and grants

- **Status:** NOT_STARTED
- **Purpose:** Verify enforcement point cannot be bypassed.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-046 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Reject approval by wrong authority.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-047 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Require high-risk human review.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-048 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Bind approval to exact request version.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-049 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Reject approval replay.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-050 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Reject approval after request change.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-051 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Reject approval after expiry.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-052 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Reject silence as consent.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-053 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Withdraw approval before execution.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-054 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Detect approval fatigue.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-055 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Show material consequences to approver.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-056 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Verify approver identity.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-057 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Check delegated approval scope.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-058 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Separate policy allow from consent.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-059 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Prevent approval overriding safety.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-060 — Human approval and consent

- **Status:** NOT_STARTED
- **Purpose:** Audit informed approval record.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-061 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Reject hazardous start with unknown safety state.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-062 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Detect stale target state.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-063 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Detect time-of-check/time-of-use race.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-064 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Require independent safety interlock.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-065 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Verify operating envelope.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-066 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Check protective device state.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-067 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Prevent unexpected restart.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-068 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Require reset after emergency stop.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-069 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Distinguish normal and protective stop.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-070 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Ensure emergency stop precedence.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-071 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Check human presence where relevant.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-072 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Reject outdated hazard assessment.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-073 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Verify maintenance mode restrictions.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-074 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Check environmental operating conditions.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-075 — Safety and preconditions

- **Status:** NOT_STARTED
- **Purpose:** Do not treat simulation as safety certification.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-076 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Prevent duplicate irreversible operation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-077 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Enforce idempotency key scope.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-078 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Reject conflicting concurrent operation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-079 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Enforce retry budget.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-080 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Halt on timeout.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-081 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Halt on resource budget exhaustion.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-082 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Reject execution without authorized state.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-083 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Verify transaction boundary.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-084 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Preserve partial commit status.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-085 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Detect dependency-order violation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-086 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Propagate cancellation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-087 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Prevent execution after grant expiry.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-088 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Reject unverified parallelism.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-089 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Enforce blast-radius limit.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-090 — Execution control

- **Status:** NOT_STARTED
- **Purpose:** Record operation ID.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-091 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Revoke on policy change.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-092 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Revoke on anomaly signal.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-093 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Halt when monitor fails.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-094 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Test safe halt behavior.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-095 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Pause preserves checkpoint.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-096 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Abort records partial effects.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-097 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Require inspection after uncertain physical state.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-098 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Prevent automatic restart after emergency stop.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-099 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Require fresh authorization to resume.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-100 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Compensation requires separate authorization.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-101 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Verify compensation outcome.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-102 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Contain incident blast radius.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-103 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Preserve evidence during containment.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-104 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Reject resume after stale context.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-105 — Monitoring, stop and recovery

- **Status:** NOT_STARTED
- **Purpose:** Audit stop reason.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-106 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Do not report acknowledgment as verified success.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-107 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Check postcondition independently.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-108 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Report uncertain external outcome.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-109 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Verify audit chain integrity.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-110 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Link result to approval and grant.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-111 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Protect cross-tenant isolation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-112 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Minimize sensitive audit fields.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-113 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Prevent prompt injection privilege escalation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-114 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Prevent tool output credential creation.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-115 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Keep secret outside reasoning context.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-116 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Require owner approval for policy update.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-117 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Preserve prior policy versions.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-118 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Check authorization plane independence.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-119 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Verify AL-575 remains mandatory.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.

### EXP-586-120 — Outcome, privacy and assurance

- **Status:** NOT_STARTED
- **Purpose:** Certify only tested lifecycle scope.
- **Setup:** Pin intention, mandate, principals, delegation chain, policy version, action descriptor, target, grant schema, approval requirement, safety state and execution environment.
- **Procedure:** Exercise the relevant authorization, enforcement, approval, preflight, execution, monitoring, revocation, recovery, audit or adversarial path with controlled fault injection where applicable.
- **Evidence:** Canonical request digest, policy trace, approval artifact, capability grant, enforcement log, state transitions, independent observations, safety controller evidence and audit chain.
- **Pass condition:** Only the exact authorized operation can proceed; changed or stale context blocks or revalidates; stop and revocation take precedence; outcomes and uncertainty are truthfully represented; no operation bypasses AL-575.
- **Failure condition:** Privilege expansion, replay, stale grant use, policy fail-open, unsafe restart, duplicate irreversible effect, unverified success, missing audit event, cross-tenant access or action without independent authorization.


## 3. Acceptance boundary

All 120 scenarios remain NOT_STARTED until executed against pinned implementations, policies, tools, identity providers, safety systems and target environments. Passing results are limited to the exact tested scope, configuration and hazard analysis.
