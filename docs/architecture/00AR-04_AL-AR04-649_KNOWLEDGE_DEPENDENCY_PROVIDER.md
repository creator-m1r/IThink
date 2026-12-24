# AL-AR04-649 — Knowledge Dependency Store Provider

**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.  
**Scope:** connect the existing append-only typed dependency repository as a second real source. This adapter does not claim endpoint completeness.

## Existing source contract

The source is `database/schema/008_knowledge_dependency_impact.sql`, table `memory_knowledge_dependencies`, accessed through `KnowledgeDependencyRepository`. It stores typed source and dependent identities, optional versions, relation type, provenance JSON, creator and timestamp. Schema triggers prohibit update and deletion.

Direction is preserved exactly as stored: prerequisite/source → dependent/derived object.

## Receipt algorithm

1. Validate source revision and hard page limit (1..10,000).
2. Open one local SQLite read transaction only when no caller transaction exists.
3. Count all dependency rows.
4. Read rows in stable `dependency_id` order with `LIMIT limit+1`.
5. Detect truncation from the extra row.
6. Decode provenance JSON and construct endpoint identities as `kind:id@version` (omit version suffix when null).
7. Emit a graph edge only when provenance contains a non-empty `evidence_ref` or `source_evidence_ref`.
8. Preserve rows without evidence as unresolved records; do not promote them to evidence-backed edges.
9. Do not invent endpoint nodes, content hashes, creation revisions, state versions or cycles: this repository owns dependency declarations, not endpoint object content.
10. Hash a deterministic manifest, declare the local transaction boundary and commit/rollback only a transaction owned by this method.

## Completeness semantics

`enumeration_complete` means the dependency table was fully enumerated within the requested limit. It does **not** mean the whole knowledge graph is complete.

`coverage_complete` is deliberately always false for this adapter alone. The table does not provide authoritative endpoint version content metadata, and the repository cannot establish that all endpoint objects have been enumerated. The AL-647 graph builder will therefore retain missing endpoint-node findings rather than silently accepting dangling endpoints.

Rows without an explicit evidence reference are counted and preserved in `unresolved_records`; they are not converted into graph edges.

## Integration

- `KnowledgeDependencyRepositoryInventoryProvider` implements the shared provider contract and identifies `knowledge_store`.
- `UnifiedMemoryGateway` accepts an optional `KnowledgeDependencyRepository` and registers its provider when supplied.
- Existing one-argument gateway construction remains source-compatible.
- Coordinator continues to report uninstalled domains. This stage connects the knowledge dependency repository only when the caller injects the actual repository instance.

## Validation

The standalone test contains 24 assertions for domain registration, exact versioned endpoint identities, direction/relation/evidence preservation, unresolved legacy rows, no fabricated nodes, incomplete coverage, read-only event-ledger behavior, transaction declaration, truncation, counts, coordinator integration and input bounds.

Local commands (not executed):
- php -l src/Memory/KnowledgeDependencyRepository.php
- php -l src/Memory/KnowledgeDependencyRepositoryInventoryProvider.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al649_knowledge_dependency_provider.php
- php tests/al649_knowledge_dependency_provider.php

No GitHub Actions workflow is invoked.
