# AL-186.66 — Guarded DAG Recovery Executor

**Status:** implementation draft; static source/documentation review only.  
**Parent:** AL-186.65 / PR #56.  
**PHP:** `AGI_php/src/GuardedDagRecoveryExecutor.php`.  
**Migration proposal:** `AGI_php/migrations/062_guarded_dag_recovery_application.mysql.sql`.  
**EXP-118:** T18666-01–T18666-42, global scenarios 2415–2456.

## 1. Purpose

AL-186.64 observes and classifies durable crash evidence. AL-186.65 stores an immutable evidence-bound proposal and three role-separated attestations. AL-186.66 is the first component in this stack that may change a durable operation status.

Its authority is deliberately narrow: it can only reconcile an existing `STARTED` operation to one of two terminal states after independently rechecking the evidence and approvals inside one transaction.

## 2. Allowed transitions

| Requested resolution | Required AL-186.64 classification | Transition |
|---|---|---|
| `RECONCILE_AS_FAILED` | `NO_GRAPH_EFFECT_OBSERVED` | `STARTED → FAILED` |
| `RECONCILE_AS_COMMITTED` | `ATOMIC_COMMIT_EVIDENCE_WITH_STALE_OPERATION_STATUS` | `STARTED → COMMITTED` |
| `REVIEW_ONLY` | Any reviewable classification | Not executable |

### 2.1 No graph effect

For the FAILED path, the executor requires:
- current operation status STARTED;
- current classification NO_GRAPH_EFFECT_OBSERVED;
- AL-186.64 report status EVIDENCE_CONSISTENT;
- no findings;
- model graph validation VERIFIED;
- operation node absent, or a pre-existing source node for branch creation;
- branch pointer absent or exactly at its expected pre-state;
- evidence fingerprint identical to the proposal.

It updates only the operation journal status, failure code and completion timestamp. It does not retry the operation.

### 2.2 Atomic graph effect already exists

For the COMMITTED path, the executor requires:
- current operation status STARTED;
- current classification ATOMIC_COMMIT_EVIDENCE_WITH_STALE_OPERATION_STATUS;
- AL-186.64 report status EVIDENCE_REQUIRES_REVIEW with exactly the expected stale-status finding and no additional findings;
- model graph validation VERIFIED;
- operation node present;
- branch event present and still linked to STARTED;
- branch pointer at or beyond the expected post-state, with AL-186.64 proving the event target is an ancestor of the current head;
- evidence fingerprint identical to the proposal.

It changes only the operation journal status to COMMITTED and clears failure_code. It does **not** reinsert the node, parent edges, entity changes or branch event, and it does not move the branch pointer.

## 3. Transaction and lock protocol

The executor uses one caller-independent PDO transaction at REPEATABLE READ. Lock order follows AL-186.63's commit path to reduce deadlock risk:

1. Read decision/operation identity hints in autocommit mode, before opening the transaction, so no stale consistent-read snapshot is created while waiting for locks.
2. Lock the canonical model registry row as a per-model write mutex.
3. Lock the target branch row (or the indexed missing-row range for branch creation).
4. Lock the operation row.
5. Lock the decision row.
6. Lock and read all attestation rows.
7. Lock/read a matching EVALUATED_READY event.
8. Call AL-186.64 `inspectOperationWithinTransaction()` to rebuild current graph evidence without opening a nested transaction.
9. Recompute the exact AL-186.65 canonical SHA-256 evidence fingerprint.
10. Recheck classification, findings, graph validity, node/event/pointer states and actor quorum.
11. Insert the immutable application receipt.
12. Compare-and-swap operation status using operation ID, model ID, STARTED status and operation fingerprint.
13. Commit the receipt and status transition atomically.

AL-186.64 gained a transaction-scoped inspection entry point. It refuses to run outside an existing transaction and performs no transaction control itself.

AL-186.63 `commitNode()` and `createBranch()` now lock the canonical model registry row before their branch lock. AL-186.66 takes the same model lock first. This prevents a different branch in the same model from extending the DAG between evidence reconstruction and application. The preflight identity lookups occur before the transaction; the first consistent-read snapshot is therefore established only after the model/branch/operation/decision locks have been acquired. Initialization of a not-yet-registered model is deliberately not recoverable by this executor: absence of a canonical model-root row blocks application and requires separate review.

AL-186.65 attestation insertion now locks the decision row before appending. The executor locks the same decision row before reading the quorum. This serializes a concurrent attestation against application so that an additional REJECT cannot slip between quorum validation and commit.

## 4. Independent approval checks

The executor does not trust a previously returned READY result by itself. It rechecks:
- a matching EVALUATED_READY event exists for the proposal fingerprint;
- all three SUPPORT attestations exist for the same fingerprint;
- roles are INVESTIGATOR, INDEPENDENT_VERIFIER and APPROVER;
- all three actor IDs are distinct;
- no REJECT attestation exists;
- the authenticated applying actor equals the APPROVER actor.

Actor authentication and role assignment remain responsibilities of trusted middleware. The executor cannot infer identity from a string argument. Credential references are not treated as signatures.

## 5. Application receipt and idempotency

Migration 062 proposes `ithink_knowledge_dag_recovery_applications`, with:
- unique decision ID;
- unique operation ID;
- applied actor and rationale;
- exact resolution and classification;
- evidence fingerprint;
- from/to operation status;
- canonical application fingerprint;
- database timestamp.

The receipt is inserted in the same transaction as the operation status update, together with an immutable `APPLIED` decision event. The migration extends the decision-event enum with `APPLIED`. AL-186.65 `attest()` checks this event while holding the decision row lock and refuses all later attestations, freezing the approval set after application. A unique decision and unique operation constraint prevent two decisions from applying to the same operation. Repeating the same already-applied decision returns ALREADY_APPLIED without another mutation. A different decision cannot recover an operation that already has an application receipt.

The application receipt table must be INSERT/SELECT-only for the runtime executor role. The operation journal UPDATE privilege must be narrowly scoped to the executor deployment role; application-level code alone is not a database security boundary.

## 6. Public API

`apply(decisionId, applicationId, actorId, rationale)`

Possible successful results:
- `APPLIED`: receipt and status transition committed together;
- `ALREADY_APPLIED`: idempotent replay of the same decision.

Any stale fingerprint, changed classification, invalid graph, additional finding, incomplete quorum, REJECT, actor mismatch, missing READY event, status race or SQL error returns a structured rejection and rolls back the transaction.

The result explicitly reports:
- `graph_mutated=false`;
- `branch_pointer_mutated=false`;
- `automatic_recovery=false`.

## 7. Persistence and deployment

Migration 062 is a proposal only. It requires migrations 059, 060 and 061. It has not been executed. Deployment must:
- apply schema migrations in stack order;
- use InnoDB;
- grant SELECT/INSERT on the application receipt table;
- deny UPDATE/DELETE on application receipts;
- restrict UPDATE on the operation journal to the executor role;
- use trusted authentication middleware for actor identity;
- use a dedicated PDO connection per operation.

No database grants are embedded in the migration because production role names and deployment privilege boundaries are environment-specific.

## 8. EXP-118 T18666-01–T18666-42

01. Empty decision ID is rejected.  
02. Empty application ID is rejected.  
03. Empty actor ID is rejected.  
04. Empty rationale is rejected.  
05. An already active caller transaction is rejected.  
06. Unknown decision ID is rejected.  
07. Missing operation is rejected.  
08. Decision/operation model mismatch is rejected.  
09. REVIEW_ONLY cannot be applied.  
10. Operation status other than STARTED is rejected unless the same application already exists.  
11. Replaying the same applied decision returns ALREADY_APPLIED.  
12. A different decision cannot apply to an already recovered operation.  
13. Canonical model registry row is locked before any branch row.  
14. Branch row is locked before operation row.  
15. Operation row is locked before decision row.  
16. Decision row is locked before attestations are read.  
16. Missing INVESTIGATOR support blocks application.  
17. Missing INDEPENDENT_VERIFIER support blocks application.  
18. Missing APPROVER support blocks application.  
19. Repeated actor IDs across roles block application.  
20. Any REJECT attestation blocks application.  
21. Attestation fingerprint mismatch is excluded from quorum.  
22. Applying actor must equal the APPROVER actor.  
23. A matching EVALUATED_READY event is required.  
24. Transaction-scoped inspection requires an active caller transaction.  
25. Evidence fingerprint is recomputed from current AL-186.64 evidence.  
26. Changed evidence fingerprint rolls back application.  
27. Changed classification rolls back application.  
28. Invalid model DAG blocks application.  
29. Additional or unexpected findings block FAILED reconciliation.  
30. FAILED reconciliation requires NO_GRAPH_EFFECT_OBSERVED.  
31. FAILED reconciliation requires absent/pre-existing source node semantics.  
32. FAILED reconciliation requires absent or exact pre-state branch pointer.  
33. COMMITTED reconciliation requires exactly the expected stale-status finding.  
34. COMMITTED reconciliation requires operation node and branch event.  
35. COMMITTED reconciliation requires verified expected post-state/descendant pointer.  
36. Application receipt and operation status update commit atomically.  
37. Operation status compare-and-swap requires STARTED and matching operation fingerprint.  
38. Application receipt is unique by decision and operation.  
39. No node, edge, entity-change, branch-event or branch-pointer mutation occurs.  
40. Any rejection or SQL exception rolls back both receipt and status transition.

41. Model registry lock serializes all normal DAG commits and branch creation against guarded evidence reconstruction.  
42. After APPLIED is committed, AL-186.65 rejects any further SUPPORT or REJECT attestation for that decision.

All scenarios remain NOT_STARTED until manually executed.

## 9. Maturity and limitations

AL-186.66 is L1 implementation draft. Static source/documentation review only. PHP lint/runtime, MySQL migration/integration, lock-order and deadlock tests, concurrent attestation/application tests, transaction rollback tests, role-authentication integration, privilege tests, fault injection, manual EXP-118 scenarios, GitHub Actions and CI have not run. No automatic retries or DAG repairs are implemented.


## AL-186.67 quorum hardening addendum

The guarded executor now rejects a second matching-fingerprint SUPPORT attestation for a role already represented in the quorum (`DUPLICATE_SUPPORT_ROLE`). The decision ledger's evaluation path records duplicate roles and does not issue READY when one role has multiple SUPPORT attestations. This makes the executor's accepted approval set exactly one SUPPORT per required role, with three distinct actors. The change is included in the AL-186.67 stacked branch and has not been runtime-tested.
