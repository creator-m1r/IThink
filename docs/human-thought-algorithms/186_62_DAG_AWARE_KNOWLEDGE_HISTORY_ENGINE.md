# AL-186.62 — DAG-Aware Knowledge History Engine

**Status:** implementation draft; static source/documentation review only.  
**Parent:** AL-186.61 / PR #52.  
**Component:** `AGI_php/src/DagAwareKnowledgeHistoryEngine.php`.  
**Migration proposal:** `AGI_php/migrations/059_dag_aware_knowledge_history.mysql.sql`.  
**EXP-118:** T18662-01–T18662-40, global scenario numbers 2255–2294.

## 1. Purpose

AL-186.61 defines a linear portable history. AL-186.62 introduces a directed acyclic graph (DAG) for knowledge evolution. A node is an immutable knowledge state or change set; parent edges express derivation; branch records are mutable named pointers to nodes. Merge nodes have two or more parents and preserve both input histories.

The engine is deliberately pure. It validates graphs, calculates deterministic topological order, plans merges, creates candidate merge nodes and performs compare-and-swap branch pointer movement in an in-memory graph value. It does not write SQL, mutate an external database, delete nodes or activate knowledge.

## 2. Data model

### Node
- `node_id`: stable unique identifier within one model.
- `model_id`: model boundary; parent edges may not cross models.
- `node_kind`: ROOT, CHANGE or MERGE.
- `parents[]`: zero parents for ROOT; exactly one for CHANGE; at least two for MERGE.
- `payload_fingerprint`: SHA-256 of the externally retained complete node payload.
- `changes[]`: explicit entity-level deltas. Each delta has `entity_id`, `operation` (ASSERT/UPDATE/RETRACT), `base_fingerprint`, and `value_fingerprint`.
- `node_fingerprint`: deterministic fingerprint of node metadata and change records.

### Branch
A branch is a named pointer to one node. The pointer is mutable only through compare-and-swap: caller supplies expected head and new head. Node contents and parent edges remain immutable.

### Merge
A merge node names both source heads as parents. The engine finds the unique maximal common ancestor, folds entity changes on both sides, classifies identical changes as convergent, independent changes as compatible, and divergent changes to the same entity as conflicts. Conflicts require an explicit resolution supplied by a caller. The engine does not choose a winner.

## 3. Algorithms

1. **Graph validation:** verify node identity, unique IDs, parent existence, same-model edges, parent uniqueness, root/merge contracts, payload and node fingerprints, change record shape, unique entity deltas per node, branch head existence and acyclicity. Missing parents are not mislabeled as cycles. The public `sealNode(array $node)` helper creates the canonical node fingerprint needed for constructing root and change nodes.
2. **Topological order:** Kahn's algorithm; lexical node ID breaks ties to guarantee deterministic output.
3. **Ancestor closure:** iterative graph traversal with visited set; cycles are rejected before merge analysis.
4. **Merge-base selection:** intersect ancestor closures and retain maximal common ancestors. Exactly one is required. Multiple maximal common ancestors are reported as ambiguous; caller must select/reconcile explicitly in a later extension.
5. **Change folding:** traverse topological order and collect each branch's effective entity delta after the merge base.
6. **Conflict classification:** one-sided change is compatible; same operation and value fingerprint is convergent; different outcomes for one entity are divergent conflicts.
7. **Merge node construction:** require a fresh node ID, payload fingerprint and explicit resolution for every conflict. The merge node has both branch heads as parents and records the merge base and plan fingerprint.
8. **Branch movement:** compare expected head with actual head and permit fast-forward only. Non-fast-forward movement requires a separate explicit policy.

## 4. Invariants and safety

- The graph is acyclic; no parent can be missing.
- Parent edges never cross model boundaries.
- Node IDs are unique; parent IDs within a node are unique.
- Roots have no parents; derived nodes cannot masquerade as roots.
- Branch pointers always target existing nodes.
- Existing nodes are never edited or removed by this component.
- A merge plan is bound to the exact heads and fingerprint; stale plans are rejected.
- Conflicts cannot be silently resolved.
- Source and target branch pointers remain unchanged when a merge node is built.
- A merge candidate is not persisted or activated.
- Fast-forward branch movement uses expected-head compare-and-swap.
- Hashes establish deterministic consistency only; they do not authenticate authorship or prove knowledge truth.

## 5. Merge limitations

This first version accepts a unique maximal common ancestor. Criss-cross histories with multiple maximal common ancestors return `AMBIGUOUS_MERGE_BASE`; no arbitrary base is selected. Entity-level change folding is deterministic but is not a semantic theorem prover: the engine cannot decide whether two different facts are logically compatible. A future semantic conflict service must inspect typed entities, provenance, rule dependencies and domain constraints. Payload fingerprints refer to content managed by the caller; this component does not fetch or reconstruct payload bytes.

## 6. Persistence proposal

Migration 059 proposes four InnoDB tables:
- immutable node metadata and payload fingerprints;
- parent edges with composite same-model foreign keys;
- entity change records;
- named branch pointers with compare-and-swap versioning.

Migration is a proposal only. No migration is executed. Append-only enforcement requires database permissions and/or carefully reviewed triggers in deployment; the PHP in-memory engine itself cannot guarantee remote database immutability.

## 7. API

- `validateGraph(array $graph)`
- `sealNode(array $node)`: calculate and attach the canonical node fingerprint
- `topologicalOrder(array $graph)`
- `planMerge(array $graph, string $sourceBranch, string $targetBranch)`
- `buildMergeNode(array $graph, array $plan, string $nodeId, string $payloadFingerprint, array $resolutions)`
- `moveBranch(array $graph, string $branch, string $expectedHead, string $newHead)`

## 8. EXP-118 scenarios T18662-01–T18662-40

01. Empty graph validates with zero nodes and zero branches. 02. Valid root and branch validate. 03. Duplicate node ID rejected. 04. Missing parent rejected. 05. Cross-model parent rejected. 06. Duplicate parent edge rejected. 07. Root with parent rejected. 08. Non-root without parent rejected. 09. Invalid payload fingerprint rejected. 10. Malformed entity change rejected. 11. Missing branch head rejected. 12. Cycle detected. 13. Deterministic topological order returned. 14. Lexical tie-breaking stable. 15. Two branches from common root validate. 16. No common ancestor reported. 17. Unique maximal merge base selected. 18. Multiple maximal merge bases reported ambiguous. 19. Independent entity changes combine. 20. Identical entity changes classified convergent. 21. Divergent same-entity updates classified conflict. 22. Retract versus update classified conflict. 23. Conflict-free merge plan fingerprint deterministic. 24. Changed branch head invalidates stale merge plan. 25. Merge without explicit resolution rejected. 26. Explicit resolution permits candidate merge node. 27. Merge node contains both branch heads as parents. 28. Merge node preserves merge-base reference. 29. Building merge node leaves branch pointers unchanged. 30. Duplicate merge node ID rejected. 31. Invalid merge payload fingerprint rejected. 32. Cross-model merge rejected. 33. Branch move with stale expected head rejected. 34. Fast-forward branch move succeeds. 35. Non-fast-forward branch move rejected. 36. Branch move to missing node rejected. 37. Existing node content is not modified. 38. Multiple branches may point to same node. 39. Empty changes remain valid. 40. Malformed graph returns structured findings without silent repair.

All scenarios remain NOT_STARTED until manually executed.

## 9. Maturity

AL-186.62 is L1 implementation draft. Static source/documentation review only. PHP lint/runtime, SQL migration review against live schema, graph property tests, merge mutation tests, concurrency tests and manual EXP-118 scenarios have not run. GitHub Actions/CI not run.
