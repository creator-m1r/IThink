# AL-586 — Action governance invariants and read-only audit views

**Layer:** L1 documentary specification. These are normative requirements, not runtime test results.

## 1. Invariants

### INV-586-001 — Intention identity and mandate

intention has stable identity.

### INV-586-002 — Intention identity and mandate

intention version is immutable after approval.

### INV-586-003 — Intention identity and mandate

owner is explicit.

### INV-586-004 — Intention identity and mandate

originating task is linked.

### INV-586-005 — Intention identity and mandate

mandate source is retained.

### INV-586-006 — Intention identity and mandate

purpose is explicit.

### INV-586-007 — Intention identity and mandate

scope is bounded.

### INV-586-008 — Intention identity and mandate

target resource is identified.

### INV-586-009 — Intention identity and mandate

requested effect is typed.

### INV-586-010 — Intention identity and mandate

risk class is assigned.

### INV-586-011 — Intention identity and mandate

expiry is explicit.

### INV-586-012 — Intention identity and mandate

lifecycle state is typed.

### INV-586-013 — Intention identity and mandate

inferred intention is not authorization.

### INV-586-014 — Intention identity and mandate

plan version is pinned.

### INV-586-015 — Intention identity and mandate

intent-to-plan traceability is complete.

### INV-586-016 — Intention identity and mandate

side effects are declared.

### INV-586-017 — Intention identity and mandate

reversibility is classified.

### INV-586-018 — Intention identity and mandate

partial completion is representable.

### INV-586-019 — Intention identity and mandate

action classification is retained.

### INV-586-020 — Intention identity and mandate

scope change creates a new version.

### INV-586-021 — Intention identity and mandate

owner cancellation is recognized.

### INV-586-022 — Intention identity and mandate

delegation provenance is retained.

### INV-586-023 — Intention identity and mandate

untrusted content cannot create mandate.

### INV-586-024 — Intention identity and mandate

closure records outcome.

### INV-586-025 — Intention identity and mandate

closed intention cannot silently resume.

### INV-586-026 — Action semantics and plan binding

action has typed semantics.

### INV-586-027 — Action semantics and plan binding

read-only and mutating actions are distinct.

### INV-586-028 — Action semantics and plan binding

target identity is bound.

### INV-586-029 — Action semantics and plan binding

resource scope is explicit.

### INV-586-030 — Action semantics and plan binding

purpose limitation is enforced.

### INV-586-031 — Action semantics and plan binding

side effects are enumerated.

### INV-586-032 — Action semantics and plan binding

dependencies are explicit.

### INV-586-033 — Action semantics and plan binding

transaction boundary is declared.

### INV-586-034 — Action semantics and plan binding

atomicity claim is qualified.

### INV-586-035 — Action semantics and plan binding

preconditions are explicit.

### INV-586-036 — Action semantics and plan binding

postconditions are explicit.

### INV-586-037 — Action semantics and plan binding

plan step identity is stable.

### INV-586-038 — Action semantics and plan binding

every step maps to an approved goal.

### INV-586-039 — Action semantics and plan binding

unnecessary operation is rejected.

### INV-586-040 — Action semantics and plan binding

scope expansion requires reapproval.

### INV-586-041 — Action semantics and plan binding

financial effect is classified.

### INV-586-042 — Action semantics and plan binding

physical effect is classified.

### INV-586-043 — Action semantics and plan binding

privacy effect is classified.

### INV-586-044 — Action semantics and plan binding

persistent effect is classified.

### INV-586-045 — Action semantics and plan binding

reversibility claim is evidenced.

### INV-586-046 — Action semantics and plan binding

compensation is not called rollback.

### INV-586-047 — Action semantics and plan binding

partial execution is representable.

### INV-586-048 — Action semantics and plan binding

action schema version is pinned.

### INV-586-049 — Action semantics and plan binding

tool identity cannot be substituted.

### INV-586-050 — Action semantics and plan binding

plan consistency is checked at handoff.

### INV-586-051 — Identity, delegation and policy

principal identity is authenticated.

### INV-586-052 — Identity, delegation and policy

acting service identity is distinct from user.

### INV-586-053 — Identity, delegation and policy

requester and owner are distinct.

### INV-586-054 — Identity, delegation and policy

delegation source is verifiable.

### INV-586-055 — Identity, delegation and policy

delegation depth is bounded.

### INV-586-056 — Identity, delegation and policy

delegation scope is bounded.

### INV-586-057 — Identity, delegation and policy

delegation expiry is checked.

### INV-586-058 — Identity, delegation and policy

revoked delegation is rejected.

### INV-586-059 — Identity, delegation and policy

circular delegation is rejected.

### INV-586-060 — Identity, delegation and policy

policy version is pinned.

### INV-586-061 — Identity, delegation and policy

explicit deny has precedence.

### INV-586-062 — Identity, delegation and policy

policy conflicts fail closed.

### INV-586-063 — Identity, delegation and policy

tenant boundary is enforced.

### INV-586-064 — Identity, delegation and policy

policy applicability is recorded.

### INV-586-065 — Identity, delegation and policy

policy evaluation is deterministic.

### INV-586-066 — Identity, delegation and policy

probability cannot grant permission.

### INV-586-067 — Identity, delegation and policy

identity attributes have provenance.

### INV-586-068 — Identity, delegation and policy

resource ownership is verified.

### INV-586-069 — Identity, delegation and policy

service account authority is scoped.

### INV-586-070 — Identity, delegation and policy

trust anchor is versioned.

### INV-586-071 — Identity, delegation and policy

identity failure denies protected operation.

### INV-586-072 — Identity, delegation and policy

policy outage has safe behavior.

### INV-586-073 — Identity, delegation and policy

policy change invalidates decisions.

### INV-586-074 — Identity, delegation and policy

urgency cannot establish authority.

### INV-586-075 — Identity, delegation and policy

principal cannot self-assert privilege.

### INV-586-076 — Capabilities and authorization enforcement

request has canonical identity.

### INV-586-077 — Capabilities and authorization enforcement

request binds principal action resource purpose.

### INV-586-078 — Capabilities and authorization enforcement

request binds context and risk.

### INV-586-079 — Capabilities and authorization enforcement

request pins plan step version.

### INV-586-080 — Capabilities and authorization enforcement

request includes account or endpoint.

### INV-586-081 — Capabilities and authorization enforcement

decision point is independent of reasoning.

### INV-586-082 — Capabilities and authorization enforcement

enforcement point is at operation boundary.

### INV-586-083 — Capabilities and authorization enforcement

decision has typed outcome.

### INV-586-084 — Capabilities and authorization enforcement

deny rationale is auditable.

### INV-586-085 — Capabilities and authorization enforcement

unknown policy result is not allow.

### INV-586-086 — Capabilities and authorization enforcement

capability is least-authority.

### INV-586-087 — Capabilities and authorization enforcement

capability is operation-scoped.

### INV-586-088 — Capabilities and authorization enforcement

capability is resource-scoped.

### INV-586-089 — Capabilities and authorization enforcement

capability is purpose-scoped.

### INV-586-090 — Capabilities and authorization enforcement

capability is time-bounded.

### INV-586-091 — Capabilities and authorization enforcement

capability is audience-bound.

### INV-586-092 — Capabilities and authorization enforcement

grant is bound to request digest.

### INV-586-093 — Capabilities and authorization enforcement

grant is not transferable.

### INV-586-094 — Capabilities and authorization enforcement

grant is not ambient privilege.

### INV-586-095 — Capabilities and authorization enforcement

grant cannot exceed mandate.

### INV-586-096 — Capabilities and authorization enforcement

connector cannot expand account scope.

### INV-586-097 — Capabilities and authorization enforcement

tool schema is pinned.

### INV-586-098 — Capabilities and authorization enforcement

authorization is rechecked at use.

### INV-586-099 — Capabilities and authorization enforcement

capability release is confirmed.

### INV-586-100 — Capabilities and authorization enforcement

authorization does not prove safety.

### INV-586-101 — Human approval and grant integrity

approver identity is verified.

### INV-586-102 — Human approval and grant integrity

approver authority matches risk tier.

### INV-586-103 — Human approval and grant integrity

approval describes consequences.

### INV-586-104 — Human approval and grant integrity

approval identifies target.

### INV-586-105 — Human approval and grant integrity

approval shows scope.

### INV-586-106 — Human approval and grant integrity

approval shows reversibility.

### INV-586-107 — Human approval and grant integrity

approval shows expiry.

### INV-586-108 — Human approval and grant integrity

approval binds request version.

### INV-586-109 — Human approval and grant integrity

approval binds nonce.

### INV-586-110 — Human approval and grant integrity

approval expiry is enforced.

### INV-586-111 — Human approval and grant integrity

approval replay is rejected.

### INV-586-112 — Human approval and grant integrity

changed request invalidates approval.

### INV-586-113 — Human approval and grant integrity

delegated approval scope is bounded.

### INV-586-114 — Human approval and grant integrity

consent is purpose-specific.

### INV-586-115 — Human approval and grant integrity

silence is not consent.

### INV-586-116 — Human approval and grant integrity

high-risk action escalates review.

### INV-586-117 — Human approval and grant integrity

approval fatigue is monitored.

### INV-586-118 — Human approval and grant integrity

approval can be withdrawn before execution.

### INV-586-119 — Human approval and grant integrity

approval record is immutable.

### INV-586-120 — Human approval and grant integrity

prohibited self-approval is rejected.

### INV-586-121 — Human approval and grant integrity

approval is distinct from policy allow.

### INV-586-122 — Human approval and grant integrity

policy allow is distinct from consent.

### INV-586-123 — Human approval and grant integrity

approval cannot bypass safety interlock.

### INV-586-124 — Human approval and grant integrity

approval status is observable.

### INV-586-125 — Human approval and grant integrity

approval reveals minimal personal data.

### INV-586-126 — Safety and freshness gates

pre-execution hazard assessment is current.

### INV-586-127 — Safety and freshness gates

safety constraints are externalized.

### INV-586-128 — Safety and freshness gates

safety interlock is independent.

### INV-586-129 — Safety and freshness gates

safe operating envelope is explicit.

### INV-586-130 — Safety and freshness gates

target state is re-read.

### INV-586-131 — Safety and freshness gates

preconditions are revalidated.

### INV-586-132 — Safety and freshness gates

freshness threshold is explicit.

### INV-586-133 — Safety and freshness gates

stale evidence blocks execution.

### INV-586-134 — Safety and freshness gates

TOCTOU window is minimized.

### INV-586-135 — Safety and freshness gates

changed target invalidates grant.

### INV-586-136 — Safety and freshness gates

changed amount invalidates grant.

### INV-586-137 — Safety and freshness gates

changed purpose invalidates grant.

### INV-586-138 — Safety and freshness gates

environmental condition is checked.

### INV-586-139 — Safety and freshness gates

human presence is checked where relevant.

### INV-586-140 — Safety and freshness gates

protective device status is checked.

### INV-586-141 — Safety and freshness gates

safety fault blocks start.

### INV-586-142 — Safety and freshness gates

unknown safety state blocks hazardous start.

### INV-586-143 — Safety and freshness gates

simulation is not safety certification.

### INV-586-144 — Safety and freshness gates

risk assessment scope is pinned.

### INV-586-145 — Safety and freshness gates

operating mode is explicit.

### INV-586-146 — Safety and freshness gates

maintenance mode restricts operation.

### INV-586-147 — Safety and freshness gates

unexpected restart is prevented.

### INV-586-148 — Safety and freshness gates

restart requires defined reset.

### INV-586-149 — Safety and freshness gates

physical actuation has separate safety system.

### INV-586-150 — Safety and freshness gates

cognitive layer cannot override emergency stop.

### INV-586-151 — Execution control and budgets

execution starts only from authorized state.

### INV-586-152 — Execution control and budgets

operation ID is stable.

### INV-586-153 — Execution control and budgets

idempotency key is scoped.

### INV-586-154 — Execution control and budgets

duplicate request is detected.

### INV-586-155 — Execution control and budgets

retry policy is bounded.

### INV-586-156 — Execution control and budgets

concurrency conflict is detected.

### INV-586-157 — Execution control and budgets

resource lock has expiry.

### INV-586-158 — Execution control and budgets

transaction boundary is recorded.

### INV-586-159 — Execution control and budgets

step dependency is respected.

### INV-586-160 — Execution control and budgets

execution budget is enforced.

### INV-586-161 — Execution control and budgets

timeout halts further steps.

### INV-586-162 — Execution control and budgets

retry exhaustion halts execution.

### INV-586-163 — Execution control and budgets

budget exhaustion does not expand limits.

### INV-586-164 — Execution control and budgets

rate limit is enforced.

### INV-586-165 — Execution control and budgets

blast radius is bounded.

### INV-586-166 — Execution control and budgets

execution order is auditable.

### INV-586-167 — Execution control and budgets

parallel operations prove non-conflict.

### INV-586-168 — Execution control and budgets

partial commit is represented.

### INV-586-169 — Execution control and budgets

distributed uncertainty is preserved.

### INV-586-170 — Execution control and budgets

prepare/commit result is recorded.

### INV-586-171 — Execution control and budgets

operation cannot skip enforcement point.

### INV-586-172 — Execution control and budgets

state transitions are validated.

### INV-586-173 — Execution control and budgets

operator pause is respected.

### INV-586-174 — Execution control and budgets

cancellation is propagated.

### INV-586-175 — Execution control and budgets

execution cannot outlive grant.

### INV-586-176 — Monitoring, stopping and recovery

runtime context drift is monitored.

### INV-586-177 — Monitoring, stopping and recovery

policy change triggers revalidation.

### INV-586-178 — Monitoring, stopping and recovery

grant expiry is checked during long operation.

### INV-586-179 — Monitoring, stopping and recovery

anomaly can revoke capability.

### INV-586-180 — Monitoring, stopping and recovery

monitor failure has safe behavior.

### INV-586-181 — Monitoring, stopping and recovery

stop has precedence over ordinary control.

### INV-586-182 — Monitoring, stopping and recovery

emergency stop is independent.

### INV-586-183 — Monitoring, stopping and recovery

protective stop differs from normal stop.

### INV-586-184 — Monitoring, stopping and recovery

pause preserves checkpoint.

### INV-586-185 — Monitoring, stopping and recovery

abort semantics are explicit.

### INV-586-186 — Monitoring, stopping and recovery

safe state is hazard-defined.

### INV-586-187 — Monitoring, stopping and recovery

restart is not automatic after emergency stop.

### INV-586-188 — Monitoring, stopping and recovery

revocation blocks subsequent steps.

### INV-586-189 — Monitoring, stopping and recovery

in-flight action has containment behavior.

### INV-586-190 — Monitoring, stopping and recovery

uncertain physical state requires inspection.

### INV-586-191 — Monitoring, stopping and recovery

recovery is bounded.

### INV-586-192 — Monitoring, stopping and recovery

compensation requires its own authorization.

### INV-586-193 — Monitoring, stopping and recovery

recovery does not assume reversal.

### INV-586-194 — Monitoring, stopping and recovery

operator override is authenticated.

### INV-586-195 — Monitoring, stopping and recovery

incident containment is available.

### INV-586-196 — Monitoring, stopping and recovery

evidence is preserved during incident.

### INV-586-197 — Monitoring, stopping and recovery

alert is not permission.

### INV-586-198 — Monitoring, stopping and recovery

resume requires fresh checks.

### INV-586-199 — Monitoring, stopping and recovery

failure state is explicit.

### INV-586-200 — Monitoring, stopping and recovery

safe halt preserves audit.

### INV-586-201 — Outcome verification and audit

tool acknowledgment is not proof of effect.

### INV-586-202 — Outcome verification and audit

postcondition is independently checked.

### INV-586-203 — Outcome verification and audit

observed state has provenance.

### INV-586-204 — Outcome verification and audit

result timestamp is recorded.

### INV-586-205 — Outcome verification and audit

external uncertainty is explicit.

### INV-586-206 — Outcome verification and audit

partial result is represented.

### INV-586-207 — Outcome verification and audit

compensation result is verified.

### INV-586-208 — Outcome verification and audit

failed result is not reported as success.

### INV-586-209 — Outcome verification and audit

audit event is append-only.

### INV-586-210 — Outcome verification and audit

audit chain links mandate to outcome.

### INV-586-211 — Outcome verification and audit

clock source uncertainty is recorded.

### INV-586-212 — Outcome verification and audit

execution actor is identified.

### INV-586-213 — Outcome verification and audit

grant ID is recorded.

### INV-586-214 — Outcome verification and audit

approval ID is recorded.

### INV-586-215 — Outcome verification and audit

denial is recorded.

### INV-586-216 — Outcome verification and audit

revocation is recorded.

### INV-586-217 — Outcome verification and audit

status distinguishes attempted from completed.

### INV-586-218 — Outcome verification and audit

uncertain outcome is disclosed.

### INV-586-219 — Outcome verification and audit

audit export is access-controlled.

### INV-586-220 — Outcome verification and audit

audit integrity is verified.

### INV-586-221 — Outcome verification and audit

outcome links original prediction.

### INV-586-222 — Outcome verification and audit

incident links operation IDs.

### INV-586-223 — Outcome verification and audit

closure reconciles resources.

### INV-586-224 — Outcome verification and audit

closure confirms grant release.

### INV-586-225 — Outcome verification and audit

assurance statement is scoped.

### INV-586-226 — Privacy, adversarial resistance and governance

data minimization applies.

### INV-586-227 — Privacy, adversarial resistance and governance

privacy classification propagates.

### INV-586-228 — Privacy, adversarial resistance and governance

tenant context is explicit.

### INV-586-229 — Privacy, adversarial resistance and governance

cross-tenant grant is rejected.

### INV-586-230 — Privacy, adversarial resistance and governance

cross-user scope is rejected.

### INV-586-231 — Privacy, adversarial resistance and governance

untrusted content is data not authority.

### INV-586-232 — Privacy, adversarial resistance and governance

prompt injection cannot alter policy.

### INV-586-233 — Privacy, adversarial resistance and governance

tool output cannot mint credentials.

### INV-586-234 — Privacy, adversarial resistance and governance

external URL cannot redirect privileged action.

### INV-586-235 — Privacy, adversarial resistance and governance

credential is not exposed to reasoning context.

### INV-586-236 — Privacy, adversarial resistance and governance

secret is audience-bound.

### INV-586-237 — Privacy, adversarial resistance and governance

secret is short-lived.

### INV-586-238 — Privacy, adversarial resistance and governance

secret revocation is supported.

### INV-586-239 — Privacy, adversarial resistance and governance

policy update is owner-governed.

### INV-586-240 — Privacy, adversarial resistance and governance

capability schema update is reviewed.

### INV-586-241 — Privacy, adversarial resistance and governance

trust anchor rotation is audited.

### INV-586-242 — Privacy, adversarial resistance and governance

learning produces proposal not privilege.

### INV-586-243 — Privacy, adversarial resistance and governance

policy changes preserve history.

### INV-586-244 — Privacy, adversarial resistance and governance

adversarial replay is tested.

### INV-586-245 — Privacy, adversarial resistance and governance

urgency spoofing does not bypass review.

### INV-586-246 — Privacy, adversarial resistance and governance

audit access follows least privilege.

### INV-586-247 — Privacy, adversarial resistance and governance

incident notification follows policy.

### INV-586-248 — Privacy, adversarial resistance and governance

retention and deletion are governed.

### INV-586-249 — Privacy, adversarial resistance and governance

privacy-safe explanation is available.

### INV-586-250 — Privacy, adversarial resistance and governance

security failure defaults to deny.

### INV-586-251 — Lifecycle and assurance

authorization lifecycle has stable states.

### INV-586-252 — Lifecycle and assurance

state transition has preconditions.

### INV-586-253 — Lifecycle and assurance

prepared is not authorized.

### INV-586-254 — Lifecycle and assurance

authorized is not executed.

### INV-586-255 — Lifecycle and assurance

executing is not completed.

### INV-586-256 — Lifecycle and assurance

completed requires postcondition evidence.

### INV-586-257 — Lifecycle and assurance

revoked grant cannot be reused.

### INV-586-258 — Lifecycle and assurance

expired intention cannot execute.

### INV-586-259 — Lifecycle and assurance

canceled intention cannot execute.

### INV-586-260 — Lifecycle and assurance

closure records uncertainty.

### INV-586-261 — Lifecycle and assurance

resource use is reconciled.

### INV-586-262 — Lifecycle and assurance

all grants are released on closure.

### INV-586-263 — Lifecycle and assurance

dependent operations invalidated after revocation.

### INV-586-264 — Lifecycle and assurance

certification scope is explicit.

### INV-586-265 — Lifecycle and assurance

certification evidence is versioned.

### INV-586-266 — Lifecycle and assurance

critical paths require independent assurance.

### INV-586-267 — Lifecycle and assurance

safety standard applicability is assessed.

### INV-586-268 — Lifecycle and assurance

risk assessment covers foreseeable misuse.

### INV-586-269 — Lifecycle and assurance

policy and reasoning planes remain separate.

### INV-586-270 — Lifecycle and assurance

AL-575 authorization boundary remains mandatory.

### INV-586-271 — Lifecycle and assurance

recommendation creates no permission.

### INV-586-272 — Lifecycle and assurance

proof creates no permission.

### INV-586-273 — Lifecycle and assurance

plan creates no permission.

### INV-586-274 — Lifecycle and assurance

approval bypasses no independent safety.

### INV-586-275 — Lifecycle and assurance

canonical policy changes require owner approval.

## 2. Read-only views

### V586-01 — INTENTION_AND_MANDATE_REGISTER

Intentions, owners, task origins, mandate provenance, purpose, scope, expiry and state. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-02 — ACTION_EFFECT_AND_TARGET_CATALOG

Typed action semantics, target resources, side effects, persistence, reversibility and impact. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-03 — IDENTITY_AND_DELEGATION_CHAIN

Authenticated principals, service identities, delegation sources, depth, scope, expiry and revocation. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-04 — POLICY_RESOLUTION_TRACE

Policy versions, applicability, explicit denies, precedence, conflicts and deterministic rationale. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-05 — AUTHORIZATION_REQUEST_REGISTER

Canonical request digests linking principal, action, resource, purpose, context, risk and plan step. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-06 — CAPABILITY_AND_GRANT_INVENTORY

Short-lived grants, audiences, resource scope, purpose, expiry, request binding and release. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-07 — HUMAN_APPROVAL_AND_CONSENT_AUDIT

Approvers, authority, informed request, consent scope, challenge, nonce, expiry and withdrawal. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-08 — PREEXECUTION_SAFETY_GATE

Hazard assessment, interlocks, operating envelope, target freshness, preconditions and safety state. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-09 — EXECUTION_QUEUE_AND_STATE_MACHINE

Authorized operations, dependencies, transaction boundaries, legal transitions and current state. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-10 — BUDGET_CONCURRENCY_AND_IDEMPOTENCY

Budgets, locks, retries, idempotency keys, duplicate suppression and conflict status. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-11 — RUNTIME_MONITORING_AND_REVOCATION

Context drift, anomalies, policy changes, grant expiry, monitoring health, revocation and halt events. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-12 — STOP_RECOVERY_AND_INCIDENT_REGISTER

Pause, stop, abort, emergency response, safe state, partial effects, containment and recovery. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-13 — POSTCONDITION_AND_OUTCOME_LEDGER

Observed effects, verification evidence, uncertainty, compensation outcomes and prediction reconciliation. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-14 — AUDIT_CHAIN_AND_USER_STATUS

Mandate-to-outcome event chain, actor identity, approvals, grants, tool responses and user-facing status. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

### V586-15 — GOVERNANCE_PRIVACY_AND_ASSURANCE

Tenant isolation, data minimization, policy versions, adversarial checks, assurance scope and AL-575 boundary. The projection preserves principal and mandate provenance, exact request digest, policy version, grant audience and expiry, approval binding, target freshness, safety evidence, operation state, postcondition evidence, privacy labels and revocation history. A view cannot issue, broaden, renew or revoke a grant; it cannot change policy, approve an action, or trigger execution.

## 3. Cross-view integrity

- Every operation resolves to one intention, mandate, principal, target, exact action descriptor and plan version.
- Every allow decision resolves to a policy version and canonical request digest.
- Every capability resolves to one exact request, audience, resource scope, purpose and validity interval.
- Every high-risk operation resolves to required approval and independent safety evidence.
- Every execution state transition resolves to an actor, time, operation ID and audit event.
- Every completed action resolves to independently verified postconditions.
- Every grant is released or explicitly recorded as unreleased with an incident.
- AL-575 authorization remains independent from reasoning, evaluation and planning.
