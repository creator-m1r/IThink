# AL-186.63 — Transactional DAG Knowledge Repository

**Status:** implementation draft; static source/documentation review only.  
**Parent:** AL-186.62 / PR #53.  
**Component:** \`AGI_php/src/TransactionalDagKnowledgeRepository.php\`.  
**Migration proposal:** \`AGI_php/migrations/060_transactional_dag_knowledge_repository.mysql.sql\`.  
**EXP-118:** T18663-01–T18663-40, global scenario numbers 2295–2334.

## 1. Purpose

Persist the AL-186.62 DAG in MySQL/InnoDB without weakening its immutability and merge semantics. A successful commit atomically inserts one node, its parent edges, its entity deltas, the branch pointer update, a branch-history event and the operation's COMMITTED state. A failed transaction exposes none of those partial data writes.

## 2. Transaction protocol

1. Validate identifiers and canonicalize the candidate node.
2. Calculate operation fingerprint over model, branch, expected head/version and complete node.
3. Insert a durable STARTED operation outside the node transaction. Reusing an operation ID with a different fingerprint is rejected; a previously COMMITTED operation returns idempotent success; a STARTED operation requires inspection.
4. Begin InnoDB transaction.
5. Lock target branch row with SELECT FOR UPDATE.
6. Compare actual head and pointer version with caller's expected head/version.
7. Load current graph, verify every parent exists, ensure expected branch head is a direct parent, append candidate node in memory and call DAG graph validator.
8. Insert node metadata, ordered parent edges and entity deltas.
9. Update branch head with a second compare-and-swap predicate over expected head and pointer version.
10. Insert branch event and transition operation STARTED→COMMITTED.
11. Commit once. Any failure rolls back node, edges, changes, pointer, event and COMMITTED transition together; operation is marked FAILED separately where possible.

## 3. Initialization

\`initializeModel()\` creates the first ROOT node and first branch pointer in one transaction, with a durable operation record and an initial branch event (version 0→1). It registers one canonical root per model in `ithink_knowledge_dag_models`, then creates the first branch. The model registry primary key serializes competing initializations and prevents multiple canonical roots. It rejects a model that already has nodes.

## 4. Read and audit APIs

- \`loadGraph(modelId)\`: reconstruct nodes, parent arrays, change records and branch pointers.
- \`inspectIncompleteOperations(modelId, limit)\`: read-only list of STARTED operations; never performs recovery.
- \`verifyBranchHistory(modelId, branchName)\`: compare append-only branch events against continuous versions and current pointer.
- \`commitNode(...)\`: append one node and atomically advance one branch.
- \`initializeModel(...)\`: create root and initial branch.

The repository accepts a single branch pointer movement per commit. A merge node stores both parent edges, but only the target branch pointer advances; the source pointer is not moved.

## 5. Concurrency and idempotency

- Branch row lock serializes writers to the same branch.
- Expected head plus monotonically increasing pointer version prevent stale writers and ABA-style head reuse.
- Operation ID is an idempotency key bound to a complete operation fingerprint.
- Unique node and parent keys prevent duplicate persistence.
- Different branches can progress independently, subject to unique node IDs and immutable parent rows.
- Runtime DB role must have INSERT/SELECT for immutable history tables and UPDATE only for branch pointers and operation state; no DELETE on immutable records.

## 6. Recovery boundary

A crash after durable STARTED and before successful commit leaves STARTED for inspection. This stage does not infer whether a partially acknowledged client request succeeded, does not retry automatically, and does not repair or delete records. A later AL-186 stage must compare operation journal, node rows, branch event, branch pointer and transaction outcome before proposing a recovery state.

## 7. Persistence schema

Migration 060 adds \`node_metadata_json\` to preserve complete node metadata needed to reconstruct the canonical fingerprint, plus operation and branch-event journals. It depends on migration 059. DDL is a proposal and must be applied through a reviewed migration process. Existing 057–059 migrations remain unchanged.

## 8. EXP-118 T18663-01–T18663-40

01. Initialize a model with a valid root and branch. 02. Empty model ID rejected. 03. Empty branch rejected. 04. Duplicate initialization rejected. 05. Commit a valid CHANGE node. 06. Commit a valid MERGE node with two parents. 07. Missing parent rejected. 08. Cross-model parent rejected. 09. Invalid node fingerprint rejected or resealed deterministically. 10. Invalid payload fingerprint rejected. 11. Expected head mismatch rejected. 12. Expected pointer version mismatch rejected. 13. Stale concurrent writer rejected. 14. Same operation ID and same fingerprint returns idempotent result. 15. Same operation ID with changed payload rejected. 16. Existing node ID rejected. 17. Node and parent edges commit atomically. 18. Node changes commit atomically. 19. Branch pointer advances exactly one version. 20. Branch event is committed with pointer. 21. Injected failure rolls back all graph writes. 22. Durable STARTED remains inspectable after simulated crash boundary. 23. FAILED operation is not silently retried. 24. Parent edge ordering is preserved. 25. Node metadata survives loadGraph round trip. 26. Loaded graph passes independent DAG validation. 27. Branch event chain verifies. 28. Missing branch event is detected against pointer version. 29. Branch pointer divergence is detected. 30. Merge stores both parent edges. 31. Only target branch pointer moves on merge commit. 32. Two independent branches can advance independently. 33. A new branch can be created atomically at an existing node. 34. Branch history uses model isolation. 35. Invalid entity delta rejected. 36. Duplicate entity delta rejected. 37. Root cannot be committed through commitNode. 38. Branch move and event are one transaction. 39. Incomplete operation inspection is read-only. 40. Malformed persisted graph is rejected without repair. Operation history remains isolated by model.

All scenarios remain NOT_STARTED until manually executed.

## 9. Maturity

AL-186.63 is L1 implementation draft. Static source/documentation review only. PHP lint/runtime, MySQL migration execution, integration, two-connection concurrency, crash/fault injection, manual EXP-118 scenarios, GitHub Actions and CI have not run.


## AL-186.66 concurrency hardening addendum

AL-186.66 requires a per-model serialization point during guarded evidence reconstruction. Accordingly, the repository's `commitNode()` and `createBranch()` now acquire `SELECT root_node_id ... FOR UPDATE` on the canonical `ithink_knowledge_dag_models` row before locking a branch. The guarded executor acquires the same model-row lock first. This prevents a commit on another branch of the same model from changing the DAG between evidence reinspection and recovery application. This is a source-level concurrency hardening included in the AL-186.66 stacked branch; it has not been runtime-tested.
