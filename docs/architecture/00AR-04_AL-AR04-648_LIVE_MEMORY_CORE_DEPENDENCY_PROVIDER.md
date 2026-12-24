# AL-AR04-648 — Live Memory Core Dependency Provider

**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.  
**Scope:** first real adapter; this does not claim all six domains are connected.

## Existing storage reused

The adapter reads the existing SQLite `memory_records` and `memory_record_versions` tables. It enumerates every immutable version, not only current heads. Each record-version is a separate graph node, so a dependency on version 1 cannot silently resolve to version 2.

Ordinary `memory_relations` are deliberately not interpreted as dependency edges: their general relation types do not prove prerequisite/dependent semantics. Only explicit `dependency_metadata.dependency_refs` are converted into directed edges.

## Version annotation contract

A version intended to participate in a complete dependency graph must store `dependency_metadata` in its immutable content:
- `node_id` exactly `memory-record:<record_id>@<version_no>`;
- `kind`;
- `created_revision_no`, `created_state_version`, `created_cycle`;
- `content_sha256`, canonical digest of payload excluding the metadata envelope;
- `dependency_refs`, each with exact `target_id`, `relation`, and `evidence_ref`.

Bare record IDs are insufficient because they do not identify an immutable version. The Memory Core outer content hash covers the full immutable payload; the inner digest independently covers payload excluding dependency metadata.

## Read algorithm

1. Validate source revision and hard limit (1..10,000).
2. Open one local SQLite read transaction if none exists; otherwise respect the caller-owned transaction.
3. Count all rows in `memory_record_versions`.
4. Read ordered record/version rows using `LIMIT limit+1`; the extra row detects truncation.
5. Decode every payload and verify its stored Memory Core content hash.
6. Require valid typed metadata and independently verify the inner content digest.
7. Emit one node per exact record-version; emit only explicit evidence-bound dependency edges.
8. Preserve every unresolved version with a typed finding.
9. Hash a deterministic manifest of enumerated rows, nodes, edges and unresolved findings.
10. Commit or roll back only a transaction owned by this method.

## Consistency boundary

The receipt declares `snapshot_consistency=single_sqlite_read_transaction`. Its checkpoint revision is coordinator-asserted: Memory Core and Working State currently expose no shared distributed transaction clock or cross-store snapshot token. The receipt explicitly says `coordinator_asserted_not_cross_store_atomic`; consumers must not interpret it as an atomic distributed snapshot.

Completeness requires full version enumeration and valid dependency metadata for every version. Legacy rows without annotations remain unresolved; the provider never fabricates creation revisions or dependencies.

## Provider coordination

- `DependencyInventoryDomainProvider` defines the read-only adapter contract.
- `MemoryRepositoryDependencyInventoryProvider` provides the actual `long_term_memory` domain.
- `DependencyInventoryProviderCoordinator` invokes only installed providers, records failures and reports all missing required domains. It never creates empty receipts for absent stores.
- `UnifiedMemoryGateway::collectWorkingStateDependencyReceipts()` exposes installed providers.

Only `long_term_memory` is connected in this stage. Procedure registry, goal registry, causal trace store, knowledge store and external effect ledger remain explicit gaps until adapters are written against their actual repositories.

## Validation

The standalone test contains 22 assertions covering immutable version enumeration, exact node identities, explicit edge direction, evidence provenance, local read consistency declaration, cross-store caveat, read-only behavior, truncation, missing metadata, corrupted content hashes, missing-domain reporting, absence of synthetic receipts and input bounds.

Local commands (not executed):
- php -l src/Memory/MemoryRepository.php
- php -l src/Memory/DependencyInventoryDomainProvider.php
- php -l src/Memory/MemoryRepositoryDependencyInventoryProvider.php
- php -l src/Memory/DependencyInventoryProviderCoordinator.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al648_memory_core_dependency_provider.php
- php tests/al648_memory_core_dependency_provider.php

No GitHub Actions workflow is invoked.
