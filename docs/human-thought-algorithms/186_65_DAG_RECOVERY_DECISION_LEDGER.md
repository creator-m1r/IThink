# AL-186.65 — DAG Recovery Decision Ledger and Guarded Resolution Protocol

**Status:** implementation draft; static source/documentation review only.  
**Parent:** AL-186.64 / PR #55.  
**PHP:** `AGI_php/src/DagRecoveryDecisionLedger.php`.  
**Migration proposal:** `AGI_php/migrations/061_dag_recovery_decision_ledger.mysql.sql`.  
**EXP-118:** T18665-01–T18665-40, global scenarios 2375–2414.

## 1. Purpose

AL-186.64 detects and classifies crash evidence. AL-186.65 adds a durable, append-only decision record that captures:
- the operation being investigated;
- exact evidence fingerprint and classification at proposal time;
- requested resolution;
- the proposal document;
- independent role-bound attestations;
- evaluation history and current evidence comparison.

The ledger preserves not only what the system observed, but also which decision was proposed, who attested, what evidence they attested to, and whether that evidence remains current.

## 2. Deliberate execution boundary

AL-186.65 does **not** execute recovery. It does not update operation status, node rows, branch pointers, branch events, or graph data. A result of `READY_FOR_GUARDED_EXECUTION` means only that the proposal has current matching evidence and the configured attestations. It is not a command, authorization token, or guarantee that a later executor may skip revalidation.

A separate future executor must re-read and revalidate the evidence, attestations, operation status and branch pointer under appropriate database locks inside the same transaction that applies a narrowly defined state transition. The executor must append its own immutable application event. No such executor is included here.

## 3. Persistent records

Migration 061 proposes three append-only InnoDB tables:

### Recovery decisions

One immutable proposal per decision ID, including operation/model IDs, evidence fingerprint, classification, requested resolution, canonical proposal JSON and creator identity.

### Attestations

One row per actor and role for a decision. Each attestation records SUPPORT or REJECT, the exact evidence fingerprint, rationale, optional credential reference and timestamp. A unique key prevents the same actor from repeating the same role for one decision.

### Decision events

Append-only lifecycle observations: PROPOSED, ATTESTED, EVALUATED_READY, EVALUATED_STALE, EVALUATED_REJECTED or EVALUATED_INSUFFICIENT. Events preserve the evidence fingerprint used for that observation.

Deployment must grant INSERT/SELECT and deny UPDATE/DELETE on all three tables. Database administrators remain a separate trust boundary.

## 4. Public API

### `propose(operationId, decisionId, resolution, createdBy)`

Calls AL-186.64 read-only inspection, requires a usable evidence object, computes a deterministic SHA-256 fingerprint over canonical JSON and stores the complete proposal. Supported resolutions are deliberately narrow:
- `RECONCILE_AS_FAILED`: only when classification is `NO_GRAPH_EFFECT_OBSERVED`;
- `RECONCILE_AS_COMMITTED`: only when classification is `ATOMIC_COMMIT_EVIDENCE_WITH_STALE_OPERATION_STATUS`;
- `REVIEW_ONLY`: no state transition requested.

The operation may change after proposal creation. That makes the proposal stale; it does not authorize applying an old observation.

### `attest(decisionId, actorId, role, attestation, evidenceFingerprint, rationale, credentialReference)`

Appends an attestation tied to the proposal's exact fingerprint. Roles:
- `INVESTIGATOR`;
- `INDEPENDENT_VERIFIER`;
- `APPROVER`.

The same actor cannot fill multiple roles in a qualifying quorum. Any REJECT vetoes readiness. The caller must obtain actor identity and role from a trusted authentication/authorization layer; the PHP method arguments alone do not authenticate a person. A credential reference is metadata, not cryptographic proof. No public-key signature verification is implemented.

### `evaluate(decisionId)`

Re-runs AL-186.64 inspection, recomputes the evidence fingerprint, reads attestations and appends an evaluation event. Results:
- `STALE`: evidence or classification changed;
- `BLOCKED`: requested resolution no longer matches the classification;
- `REJECTED`: at least one REJECT attestation exists;
- `INSUFFICIENT_ATTESTATIONS`: fewer than three distinct actors in all three roles;
- `READY_FOR_GUARDED_EXECUTION`: current evidence matches and all three distinct roles support.

Evaluation does not alter the operation. Attestations are append-only. A later evaluation can discover changed evidence and report STALE. A concurrent change after evaluation remains possible; the future executor must revalidate under locks.

## 5. Deterministic evidence fingerprint

The evidence object is recursively canonicalized:
- associative object keys sorted lexically;
- list order preserved;
- JSON encoded with unescaped Unicode/slashes, preserved zero fractions and exception-on-error;
- SHA-256 calculated over the resulting UTF-8 bytes.

The fingerprint binds the proposal and every attestation to one exact evidence representation. It is an integrity checksum, not a digital signature, identity proof, timestamp authority or proof that the underlying evidence is truthful.

## 6. Trust, authorization and concurrency

- Actor identity and role must originate in a trusted authentication/authorization layer.
- Distinct actor IDs are required across the three supporting roles.
- REJECT vetoes readiness.
- Evidence is re-inspected at evaluation.
- The evaluation result is advisory for a future executor only.
- A future executor must lock and re-check the operation, decision, attestations and branch pointer atomically; it must not trust a previously returned READY result.
- Append-only DB grants are mandatory for tamper resistance against the runtime role. They do not protect against privileged administrators or storage-level compromise.
- No cryptographic signatures, external trust anchors, trusted timestamps, encryption or key management are implemented.

## 7. Recovery semantics

The only proposed state transitions are narrowly associated with AL-186.64 evidence:
- no observed graph effects → possible later transition to FAILED;
- complete atomic graph/event/pointer evidence with stale STARTED status → possible later transition to COMMITTED;
- contradictory/partial evidence → REVIEW_ONLY, never automatic repair.

These transitions are not performed in AL-186.65. The AL-186.63 transaction model should make a node/event/pointer commit and COMMITTED status atomic; therefore stale STARTED with complete effects is an anomaly requiring a separately approved, locked reconciliation path.

## 8. EXP-118 T18665-01–T18665-40

01. Empty operation ID is rejected.  
02. Empty decision ID is rejected.  
03. Empty creator identity is rejected.  
04. Unknown resolution is rejected.  
05. Unknown operation produces no proposal.  
06. Inspection without evidence cannot create a proposal.  
07. RECONCILE_AS_FAILED is accepted only for NO_GRAPH_EFFECT_OBSERVED.  
08. RECONCILE_AS_COMMITTED is accepted only for ATOMIC_COMMIT_EVIDENCE_WITH_STALE_OPERATION_STATUS.  
09. REVIEW_ONLY accepts a reviewable classification.  
10. Proposal stores canonical evidence fingerprint.  
11. Proposal preserves the complete inspection report.  
12. Duplicate decision ID is rejected by primary key.  
13. Existing caller transaction is rejected for proposal write.  
14. PROPOSED event is written atomically with proposal.  
15. Empty actor ID is rejected.  
16. Unknown role is rejected.  
17. Unknown attestation value is rejected.  
18. Malformed evidence fingerprint is rejected.  
19. Attestation with another fingerprint is rejected.  
20. Unknown decision ID cannot receive an attestation.  
21. Same actor/role duplicate is rejected by unique key.  
22. Distinct actor IDs across roles are required for quorum.  
23. All three required roles are required.  
24. Any REJECT vetoes readiness.  
25. A SUPPORT attestation is tied to the proposal fingerprint.  
26. Evaluation re-inspects current operation evidence.  
27. Changed evidence returns STALE.  
28. Changed classification returns STALE.  
29. Resolution/classification mismatch returns BLOCKED.  
30. Fewer than three roles returns INSUFFICIENT_ATTESTATIONS.  
31. Repeated actor across roles does not satisfy quorum.  
32. Three distinct supporting actors can produce READY_FOR_GUARDED_EXECUTION.  
33. READY does not mutate operation status.  
34. READY does not move branch pointer.  
35. Evaluation appends an immutable event.  
36. Evaluation event records the current evidence fingerprint.  
37. Decision, attestation and event rows are append-only by deployment privilege.  
38. Credential reference is not treated as cryptographic proof.  
39. Caller-provided actor identity is not treated as authenticated without trusted middleware.  
40. Concurrent changes after evaluation require a future executor to revalidate under locks.

All scenarios remain NOT_STARTED until manually executed.

## 9. Maturity and limitations

AL-186.65 is L1 implementation draft. Static source/documentation review only. PHP lint/runtime, MySQL migration/integration, role-authentication integration, concurrent attestation/evaluation tests, append-only privilege tests, mutation/fault injection, manual EXP-118 scenarios, GitHub Actions and CI have not run. The decision ledger is not a recovery executor and does not provide cryptographic non-repudiation.


## AL-186.66 concurrency hardening addendum

The `attest()` write path now begins its transaction and locks the decision row with `SELECT ... FOR UPDATE` before inserting an attestation. AL-186.66 locks the same decision row before checking quorum and applying a decision. This serializes a concurrent SUPPORT/REJECT attestation against the recovery application transaction. It does not authenticate actor identity; trusted middleware remains mandatory. This source-level change is included in the AL-186.66 stacked branch and has not been runtime-tested.


## AL-186.67 evaluation serialization addendum

The `evaluate()` path now acquires the decision row with `SELECT ... FOR UPDATE` before reading attestations and appending an evaluation event. It checks for an existing `APPLIED` event while holding that same lock and rejects evaluation after application. This closes the event-order race in which an evaluation could otherwise be appended after the terminal APPLIED event. The operation inspection used by evaluation remains advisory; AL-186.66 still performs its own fresh evidence inspection under the model/branch/operation/decision lock protocol. This source-level change is included in the AL-186.67 stacked branch and has not been runtime-tested.


## AL-186.67 quorum hardening addendum

During evaluation, the ledger now records duplicate SUPPORT roles and refuses READY when more than one matching-fingerprint SUPPORT attestation exists for the same role. The guarded executor independently rejects the same condition. This aligns the evaluator, executor and independent verifier on an exact three-role quorum with three distinct actors. Source-level change only; runtime and concurrency validation remain NOT_STARTED.
