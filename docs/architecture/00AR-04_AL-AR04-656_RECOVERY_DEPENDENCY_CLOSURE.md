# AL-AR04-656 — Recovery Dependency Closure Verification

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.  
**Input:** a versioned dependency inventory and an explicit list of exact recovery-scope root node IDs.  
**Output:** deterministic transitive closure report, structural findings, cycle information and explicit limitations.

## Procedure

1. Validate the inventory envelope, node list, edge list and configured size bounds.
2. Validate every node descriptor: stable ID, kind, creation revision, Working State version, cycle and SHA-256 content digest.
3. Reject duplicate node identities. If one ID carries different descriptors, preserve that as a contradiction rather than choosing a preferred version.
4. Validate every dependency edge and both endpoint identities. Reject dangling endpoints, self-references and duplicate/contradictory edge keys.
5. For each edge, compare its declared source creation revision and content digest with the exact source node descriptor. If either binding is absent or mismatched, preserve a limitation; do not infer it from the dependent node or evidence URI.
6. Validate explicit root IDs. Missing or repeated roots are reported; an empty root set is incomplete.
7. Compute the dependency closure by traversing incoming edges from each root. The edge orientation is `source_id → dependent_id`: a dependent requires its source.
8. Restrict cycle detection and topological sorting to the induced closure graph. Kahn's algorithm returns a deterministic order only if the closure is acyclic. Residual nodes are reported as cyclic; no order is fabricated.
9. Propagate upstream inventory incompleteness and unresolved records.
10. Emit a deterministic SHA-256 report with no mutation, restore, replay or authorization side effects.

## Exact boundary of the result

The current inventory format carries node descriptors and dependency edge evidence references. A descriptor's `content_sha256` is a claimed digest; it is not the payload bytes and does not prove that the bytes remain retrievable. An `evidence_ref` is a reference string, not a dereferenced or independently authenticated object.

Consequently this verifier explicitly reports:
- `payload_availability = NOT_VERIFIED`;
- `payload_integrity = NOT_REHASHED`;
- `recovery_readiness = NOT_ESTABLISHED`.

A graph can be structurally closed while the underlying source object is deleted, inaccessible, corrupt, permission-denied, or served from a different revision. AL-656 does not contact stores or fetch content. Exact edge-to-source version binding is accepted only when the edge explicitly includes both `source_created_revision_no` and `source_content_sha256`; the current upstream builder does not yet preserve these optional edge fields, so its generated edges will honestly remain unbound until a separately reviewed schema extension is implemented.

Cycles are not automatically declared impossible in every storage model; they are marked as requiring an explicit atomic-group or cycle-resolution policy. AL-656 does not invent such a policy.

## Validation

Standalone test: 21 assertions cover transitive closure, exclusion of unrelated nodes, deterministic topological order, cycles, exact version binding, missing endpoints and roots, duplicate/contradictory nodes and edges, incomplete upstream coverage and no-authority guarantees.

Commands authored, not executed:
- `php -l src/Memory/RecoveryDependencyClosureVerifier.php`
- `php -l tests/al656_recovery_dependency_closure_verifier.php`
- `php tests/al656_recovery_dependency_closure_verifier.php`
- `php tests/run.php`

GitHub Actions are intentionally not invoked.
