# AL-AR04-646 — Working State Recovery Dependency Impact

**Status:** implementation-backed, read-only impact analysis.  
**Dependency:** AL-644 verified checkpoint history and AL-645 candidate assessment.  
**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.

## 1. Purpose

AL-646 evaluates what would be affected if a particular AL-645 recovery candidate were later authorized. It does not choose that candidate. The caller names a candidate revision explicitly for a hypothetical assessment.

A dependency inventory is an explicit evidence artifact. The analyzer never infers undocumented dependencies from names, timestamps, text similarity, or graph proximity. It rejects inventories above 100,000 nodes or 500,000 edges before graph traversal to bound resource consumption. A complete inventory must be assembled by trusted domain repositories and must enumerate every relevant node and edge for the cognitive system at the same current checkpoint.

## 2. Inventory contract

Format: `working-state-dependency-inventory/1`.

Required fields:
- `system_id`: exact cognitive system identity;
- `coverage_complete`: true only when all relevant dependency domains and pages have been enumerated;
- `current_checkpoint_revision_no`: the same current immutable Working State revision used by AL-645;
- `nodes`: artifacts with unique IDs, kind, creation revision, state version, cycle and SHA-256 content digest;
- `edges`: directed relationships with source, dependent, relation type and a non-empty provenance reference.

Graph direction is fixed: `source_id -> dependent_id` means the dependent requires the source to remain available and valid. Edge provenance must identify the trace, event, record or other evidence establishing that relationship.

## 3. Impact algorithm

1. Require an AL-645 status that permits owner review; blocked or empty assessments are not evidence for impact analysis.
2. Locate the exact candidate revision in the ranked candidate set and require `eligible_for_owner_review=true` and `automatic_restore_permitted=false`.
3. Require matching system identity, complete inventory coverage and an identical current checkpoint revision.
4. Validate every node ID, kind, creation coordinate and lowercase SHA-256 content digest; reject duplicates and nodes later than the current checkpoint.
5. Validate every edge, provenance reference and endpoint. Reject self-edges, duplicate edges, missing endpoints and temporal edges whose source was created after its dependent.
6. Run Kahn topological validation. Any cycle blocks the analysis; a cycle is not silently collapsed or ignored.
7. Mark every node created after the candidate revision and at or before the current revision as an initial affected root.
8. Traverse source-to-dependent edges to compute the transitive affected closure. This conservatively marks all downstream consumers of a potentially rolled-back artifact.
9. Treat all other nodes as retained candidates, not as proven safe. Their own content and external dependencies still require later revalidation.
10. Use index-based queue traversal rather than repeated front-removal, keeping graph traversal linear in vertices plus edges. Sort final IDs deterministically and bind the report to SHA-256 of both the exact AL-645 assessment and dependency inventory.
11. Emit a dry-run-only report with explicit false values for selection, restoration, mutation and authorization.

## 4. Blocking findings

- RECOVERY_CANDIDATE_ASSESSMENT_NOT_ACCEPTABLE
- RECOVERY_ASSESSMENT_BASELINE_INVALID
- RECOVERY_CANDIDATE_NOT_PRESENT_IN_ASSESSMENT
- RECOVERY_CANDIDATE_NOT_ELIGIBLE_FOR_IMPACT_REVIEW
- DEPENDENCY_INVENTORY_FORMAT_UNSUPPORTED
- DEPENDENCY_INVENTORY_SYSTEM_MISMATCH
- DEPENDENCY_INVENTORY_INCOMPLETE
- DEPENDENCY_INVENTORY_BASELINE_MISMATCH
- DEPENDENCY_INVENTORY_GRAPH_INVALID
- DEPENDENCY_NODE_METADATA_INVALID
- DEPENDENCY_NODE_ID_DUPLICATE
- DEPENDENCY_NODE_AFTER_CURRENT_BASELINE
- DEPENDENCY_EDGE_METADATA_INVALID
- DEPENDENCY_EDGE_ENDPOINT_MISSING
- DEPENDENCY_SELF_REFERENCE
- DEPENDENCY_EDGE_DUPLICATE
- DEPENDENCY_TEMPORAL_ORDER_INVALID
- DEPENDENCY_GRAPH_CYCLE_DETECTED
- DEPENDENCY_INVENTORY_SIZE_LIMIT_EXCEEDED

## 5. Statuses

- `IMPACT_ASSESSMENT_BLOCKED`: evidence or graph validation failed.
- `NO_POST_CHECKPOINT_DEPENDENCIES_FOUND`: complete graph contains no nodes created after the hypothetical checkpoint.
- `IMPACT_REVIEW_REQUIRED`: one or more nodes require invalidation or revalidation review.

A node marked `RETAIN_CANDIDATE` is not certified safe. The impact report does not inspect the node's domain-specific semantics and cannot prove that rollback is operationally safe.

## 6. Gateway integration

`UnifiedMemoryGateway::assessWorkingStateRecoveryImpact(systemId, candidateRevisionNo, dependencyInventory, maxVersions, policy)` obtains the AL-645 assessment through the existing read-only checkpoint-history path, then delegates to this analyzer. The dependency inventory remains read-only input; no second memory store is introduced.

## 7. Safety boundaries and next evidence requirement

No graph finding grants restore authority. A later plan must re-read every exact source revision, verify hashes and concurrency preconditions, inspect external effects that cannot be rolled back, calculate a before/after diff, and require explicit owner authorization bound to the exact plan hash. Unknown dependencies must be represented as incomplete coverage and block the analysis.

The inventory completeness flag is a trust assertion by its producer, not a cryptographic proof that every subsystem was queried. Production integration must add per-domain coverage receipts, cursor/page completion, source snapshot IDs and timestamps before claiming completeness across distributed stores.

## 8. Validation

The standalone test contains 27 assertions for valid transitive closure, candidate binding, source report hashes, identity and baseline mismatch, incomplete coverage, dangling endpoints, cycles, self-edges, duplicate nodes, temporal ordering, malformed hashes, missing provenance, future nodes, empty impact and invalid candidate revisions.

Local commands (not executed):
- php -l src/Brain/Brainstem/WorkingStateRecoveryImpactAnalyzer.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al646_working_state_recovery_dependency_impact.php
- php tests/al646_working_state_recovery_dependency_impact.php

No GitHub Actions workflow is invoked.
