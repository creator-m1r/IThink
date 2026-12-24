# AL-AR04-647 — Evidence-Bound Working State Dependency Inventory

**Status:** implementation-backed builder and gateway integration.  
**Dependency:** AL-644 checkpoint history, AL-645 recovery candidate assessment, AL-646 impact analyzer.  
**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.

## 1. Purpose

AL-647 creates the dependency inventory consumed by AL-646. It composes one immutable Working State checkpoint with independently enumerated receipts from six external domains. It is read-only and never restores, selects, mutates, authorizes or infers dependencies from arbitrary text.

## 2. Required domains and receipt contract

Exactly one receipt is required for each domain:
1. `long_term_memory` — durable episodic, semantic and other memory records.
2. `procedure_registry` — procedure definitions, versions and execution artifacts.
3. `goal_registry` — goals, goal-stack entries and task dependencies.
4. `causal_trace_store` — causal events, predecessor/successor and trace links.
5. `knowledge_store` — facts, concepts, hypotheses and derived knowledge.
6. `external_effect_ledger` — external actions, messages, writes and other effects that may not be reversible.

A receipt contains domain, snapshot ID, source revision, coverage and enumeration completion flags, evidence reference, nodes, edges and enumerated node/edge counts. Counts must equal supplied arrays; source revision must equal the current checkpoint revision. Missing, duplicate, stale or partial receipts block completeness.

The producer must define pagination/cursor completion, filters, inaccessible partitions, tombstones and its consistency snapshot. The builder checks declared receipts and internal consistency; it cannot prove that a provider truthfully enumerated its entire database.

## 3. Typed Working State annotations

The builder inspects `procedure_results`, `knowledge_candidates`, `trace`, `open_questions`, `conflicts` and `memory_refs`. Each structured record participating in the graph must carry `dependency_metadata`:
- `node_id`, `kind`;
- `created_revision_no`, `created_state_version`, `created_cycle`;
- `content_sha256`, computed over the record excluding only `dependency_metadata`;
- `dependency_refs`, each with `target_id`, `relation`, and `evidence_ref`.

A dependent record B referencing prerequisite A becomes edge A → B. Missing metadata is retained as unresolved evidence and prevents completeness; it is never interpreted as having no dependencies.

## 4. Build algorithm

1. Validate Working State format, identity, version, cycle and state hash; recompute the canonical digest.
2. Inspect every structured record in each recognized collection.
3. Validate typed node metadata and recompute each record digest.
4. Convert explicit references into prerequisite-to-dependent edges with provenance.
5. Validate and uniquely index the six provider receipts.
6. Require matching checkpoint revision, complete coverage, complete enumeration, evidence reference and reconciled counts.
7. Validate every provider node and edge; reject malformed metadata.
8. Reject duplicate IDs across domains, dangling endpoints, self-edges and duplicate typed edges.
9. Enforce 100,000-node and 500,000-edge limits.
10. Sort nodes, edges, findings and unresolved records deterministically.
11. Set `coverage_complete=true` only if all required domains are present and valid and no unresolved Working State record remains.

## 5. Evidence and completeness

The output binds the exact checkpoint hash, revision, state version and cycle. It preserves provider snapshot IDs, evidence references, per-receipt SHA-256 values, node and edge counts, findings and unresolved records. Completeness is a conservative gate, not a confidence score or cryptographic proof of provider honesty.

## 6. Gateway integration

`UnifiedMemoryGateway::buildWorkingStateDependencyInventory(systemId, domainReceipts, maxVersions, policy)` obtains the AL-645 assessment, loads the persisted Working State snapshot, checks that its hash still matches the assessment baseline and delegates to the builder. An unavailable or changed checkpoint blocks inventory construction.

The gateway is a composition boundary, not a claim that six live adapters already exist. The domain receipts must be produced by the respective repositories.

## 7. Validation

The standalone test contains 25 assertions for complete composition, edge direction, checkpoint binding, read-only invariants, missing/duplicate receipts, partial coverage, stale revision, enumeration mismatch, missing local metadata, checkpoint and record hash mismatch, dangling references, missing provenance, duplicate IDs, invalid domains, malformed node metadata, unsupported format and invalid revision.

Local commands (not executed):
- php -l src/Brain/Brainstem/WorkingStateDependencyInventoryBuilder.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al647_working_state_dependency_inventory_builder.php
- php tests/al647_working_state_dependency_inventory_builder.php

No GitHub Actions workflow is invoked.
