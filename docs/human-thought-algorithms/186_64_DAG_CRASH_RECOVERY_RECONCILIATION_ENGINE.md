# AL-186.64 — DAG Crash Recovery and Commit Reconciliation Engine

**Status:** implementation draft; static source/documentation review only.  
**Parent:** AL-186.63 / PR #54.  
**Component:** `AGI_php/src/DagCrashRecoveryReconciliationEngine.php`.  
**EXP-118:** T18664-01–T18664-40, global scenario numbers 2335–2374.

## 1. Purpose

Inspect durable DAG operation records after interrupted writes and reconcile five independent evidence domains:

1. durable operation journal;
2. immutable node, parent-edge and entity-change records;
3. branch event journal;
4. current branch pointer and pointer version;
5. reconstructed model DAG and canonical root registry.

The component is deliberately read-only. It does not mark operations FAILED/COMMITTED/RECOVERY_REQUIRED, move branch pointers, insert or delete graph rows, retry writes, or repair malformed history.

## 2. Difference from AL-186.58

AL-186.58 reconciles the linear snapshot commit journal. AL-186.64 is DAG-specific and depends on AL-186.63:
- merge operations retain multiple parent edges;
- branch pointer evidence is checked against the exact branch event;
- an older successful event remains valid when the branch has subsequently advanced by fast-forward descendants;
- model-level verification checks the DAG and its single registered canonical ROOT lineage;
- branch creation and model initialization have distinct evidence shapes from CHANGE/MERGE commits.

This component does not call or mutate the AL-186.58 reconciler.

## 3. Public API

### `inspectOperation(operationId)`

Reads one operation and its linked evidence inside one repeatable-read, read-only transaction. Returns operation status, node state, ordered parent rows, entity-change rows, matching branch events, current pointer, graph validation, classification and findings.

### `inspectModel(modelId, limit=100)`

Reads STARTED operations for one model and validates the model DAG in the same snapshot. Limits are clamped to 1–500.

### `verifyOperationHistory(modelId, limit=500)`

Audits durable operation/event links and branch event continuity. Limits are clamped to 1–2000. It reports findings; it does not repair or normalize records.

## 4. Evidence rules

For an ordinary CHANGE/MERGE commit, the operation records expected branch head/version and candidate node ID. Its atomic transaction should persist:
- candidate node;
- ordered parent edges;
- entity changes;
- branch pointer at expected version + 1;
- one branch event from expected head to candidate;
- operation state COMMITTED.

For model initialization, expected version is zero and expected head is empty. The transaction creates ROOT, model root registry, first branch and initial event (0→1).

For branch creation, expected version is zero and expected head stores the source node. The transaction creates a new branch pointer at that existing node and initial event (0→1); it does not create a new graph node.

A branch may have advanced after the operation under inspection. Therefore a committed event is considered compatible with the current pointer only when its event target is an ancestor of the current branch head and the pointer version is not older than the event's resulting version. Equality of current head and historical event target is not required.

## 5. Classifications

- `COMMITTED_EVIDENCE_CONSISTENT`: committed status and linked graph/event/pointer evidence agree.
- `NO_GRAPH_EFFECT_OBSERVED`: STARTED operation has no operation-created node/event and branch pointer remains at the exact pre-state (or a new branch remains absent). This is evidence, not authorization to retry.
- `ATOMIC_COMMIT_EVIDENCE_WITH_STALE_OPERATION_STATUS`: node/event/pointer show a complete atomic commit while operation row remains STARTED. This should not arise from the AL-186.63 InnoDB transaction; it indicates a contradictory store or out-of-band mutation.
- `CONTRADICTORY_OR_PARTIAL_EVIDENCE`: evidence domains disagree or only some expected effects are visible.
- `COMMITTED_WITH_INCOMPLETE_EVIDENCE`: terminal COMMITTED status lacks expected linked evidence.
- `FAILED_WITH_NO_GRAPH_EFFECT`: FAILED operation has no operation-created graph effect.
- `FAILED_WITH_GRAPH_EVIDENCE`: FAILED operation is associated with graph effects and requires investigation.
- `TERMINAL_OR_RECOVERY_STATE_REQUIRES_REVIEW`: status is outside the explicitly analyzed states.

Classifications never claim to prove the exact instant or cause of a process crash. They describe the currently observed persisted evidence.

## 6. Canonical model validation

The engine reconstructs the persisted graph through AL-186.63 repository read APIs and validates it through AL-186.62 `DagAwareKnowledgeHistoryEngine`. It additionally checks:
- model root registry row exists;
- registered root node exists and has kind ROOT;
- every node is reachable from that canonical root through parent-to-child edges.

A missing or inconsistent root registry, invalid graph, broken parent edge, invalid node fingerprint or cycle prevents a clean evidence result. No repair is attempted.

## 7. Snapshot and read-only boundary

Each public inspection rejects a PDO connection that already has an active transaction. It configures the next transaction as REPEATABLE READ and READ ONLY, then performs all evidence queries and graph reconstruction inside that snapshot. The caller must provide a dedicated connection whose DB principal has SELECT-only privileges for these tables. Application-level read-only behavior is not a substitute for DB permissions.

The component does not issue INSERT, UPDATE, DELETE, DDL, branch movement, retry or recovery commands. It returns `writes_performed=false` and `automatic_recovery=false`.

## 8. Recovery proposal contract

The only current proposal for a STARTED operation with no observed graph effects is `HUMAN_REVIEW_BEFORE_RETRY_OR_TERMINALIZATION`. This is not a runnable command. Before any future terminalization or retry protocol is implemented, a separate stage must define:
- operator authorization and immutable decision record;
- proof that no transaction remains in flight;
- re-check under transaction/branch locks;
- operation-ID reuse semantics;
- handling of unique node IDs and competing branch advances;
- a durable reconciliation event with evidence fingerprint;
- a second independent verifier.

There is no automatic transition from STARTED to FAILED, COMMITTED or RECOVERY_REQUIRED in AL-186.64.

## 9. EXP-118 T18664-01–T18664-40

01. Empty operation ID is rejected.  
02. Unknown operation ID returns NOT_FOUND.  
03. Inspection refuses an already active caller transaction.  
04. Inspection uses one REPEATABLE READ, READ ONLY snapshot.  
05. A clean committed CHANGE operation is classified consistently.  
06. A clean committed MERGE operation retains both parent rows.  
07. A committed operation missing its node is flagged.  
08. A committed operation missing its branch event is flagged.  
09. A committed operation with a mismatching event fingerprint is flagged.  
10. A committed operation whose pointer never advanced is flagged.  
11. A historical committed event remains valid after later fast-forward commits.  
12. A historical event is rejected when current branch head is not its descendant.  
13. A STARTED commit with no node/event and unchanged pointer is classified NO_GRAPH_EFFECT_OBSERVED.  
14. NO_GRAPH_EFFECT_OBSERVED does not authorize an automatic retry.  
15. A STARTED operation with node/event/pointer evidence is flagged as stale status.  
16. A STARTED operation with only a node row is classified contradictory.  
17. A STARTED operation with only a branch event is classified contradictory.  
18. A STARTED operation with pointer movement but no matching event is classified contradictory.  
19. A FAILED operation with no graph effects is classified separately.  
20. A FAILED operation with graph effects is flagged.  
21. A STARTED initialization with no ROOT and no branch is inspected without mutation.  
22. A committed initialization checks ROOT, model registry, branch and initial event.  
23. A committed branch creation recognizes the source node as pre-existing.  
24. A STARTED branch creation with no branch/event remains a review proposal only.  
25. A branch event linked to a different operation status is flagged.  
26. More than one event for one operation is flagged.  
27. Event target missing from node storage is flagged.  
28. Event fingerprint differing from stored node fingerprint is flagged.  
29. A missing model root registry is flagged.  
30. A root registry pointing to a non-ROOT node is flagged.  
31. A graph node outside canonical root lineage is flagged.  
32. A malformed persisted graph is reported without repair.  
33. A cyclic graph fails independent DAG validation.  
34. Missing parent nodes are reported.  
35. Cross-model parent edges are reported.  
36. Duplicate entity changes are rejected by graph validation.  
37. Branch event version gaps are detected by branch-history audit.  
38. Branch pointer/event-chain divergence is detected.  
39. Model inspection analyzes STARTED operations and graph under one snapshot.  
40. Operation-history audit performs no writes and never changes operation state.

All scenarios remain NOT_STARTED until manually executed.

## 10. Maturity and limitations

AL-186.64 is L1 implementation draft. Static source/documentation review only. PHP lint/runtime, MySQL read-only transaction behavior, integration, concurrency snapshots, corruption fixtures, crash/fault injection, manual EXP-118 scenarios, GitHub Actions and CI have not run. The engine is an evidence classifier, not a proof of crash causality, not a recovery executor, and not a substitute for database backups or external audit anchoring.
