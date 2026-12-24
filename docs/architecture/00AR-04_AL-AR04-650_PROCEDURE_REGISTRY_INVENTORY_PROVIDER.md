# AL-AR04-650 — Procedure Registry Inventory Provider

**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.  
**Scope:** expose the existing in-process procedure registry as a read-only inventory. Membership is not execution authority, verification, or proof of a complete dependency graph.

## Source and semantics

The source is `Brain/Thalamus/ProcedureRegistry`. Its `descriptors()` method returns descriptors in sorted procedure-ID order and includes the procedure ID and version. Registry membership is explicitly a capability declaration, not evidence of verification or authority to act.

## Receipt algorithm

1. Validate source revision and limit.
2. Read the registry count and its ordered descriptors.
3. Detect truncation and count disagreement.
4. Require non-empty procedure ID and version.
5. Preserve each descriptor and calculate a deterministic SHA-256 over canonical descriptor serialization.
6. Build a deterministic manifest digest.
7. Emit the inventory separately from graph nodes and edges.
8. Do not invent creation revision, creation state version, cycle, immutable source revision or content hash: the in-memory registry does not own those fields.
9. Mark graph coverage incomplete even when the registry enumeration itself is complete.

## Consistency and safety

The snapshot is an in-process enumeration, not a transactionally frozen persistent catalog. The checkpoint revision is coordinator-asserted and is not a distributed snapshot token.

The provider never calls `InternalProcedure::execute()`, never invokes a procedure, never registers or removes a procedure, and never changes registry state. Descriptor capability declarations are reported as data only.

## Integration

- `ProcedureRegistryInventoryProvider` implements the shared provider contract and identifies `procedure_registry`.
- `UnifiedMemoryGateway` accepts an optional `ProcedureRegistry` as a third constructor argument. Existing one- and two-argument construction remains valid.
- The provider is included only when the caller injects the actual registry instance.
- Other required domains remain explicitly missing.

## Validation

The standalone test contains 19 assertions for domain identity, count reconciliation, descriptor identity/version/capabilities, descriptor digest, no fabricated nodes/edges, explicit graph incompleteness, read-only behavior, empty registry semantics, coordinator registration and argument bounds.

Local commands (not executed):
- php -l src/Memory/ProcedureRegistryInventoryProvider.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al650_procedure_registry_provider.php
- php tests/al650_procedure_registry_provider.php

No GitHub Actions workflow is invoked.
