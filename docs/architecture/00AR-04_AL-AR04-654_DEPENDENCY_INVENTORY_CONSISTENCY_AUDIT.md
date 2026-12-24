# AL-AR04-654 — Six-Domain Dependency Inventory Consistency Audit

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.  
**Input:** output of `DependencyInventoryProviderCoordinator::collect()`.  
**Role:** independently audit structural integrity and declared completeness; do not authorize restoration.

## Why this layer exists

The coordinator executes providers and records which providers returned receipts. Its `collection_complete` flag is useful orchestration metadata, not a sufficient proof that each receipt is well-formed, bound to the same checkpoint revision, digest-consistent, or complete in coverage. AL-654 independently re-evaluates the collection.

## Audit algorithm

Given a collection and an independently supplied expected revision number:

1. Reject a non-positive expected revision.
2. Check the exact collection format, collection revision, and side-effect flags. Inventory collection must not mutate memory or restore state.
3. Require the receipt container to be a list.
4. For each receipt, validate object shape, supported domain identity, and uniqueness.
5. Require receipt source revision to equal the expected revision exactly.
6. Require non-empty snapshot identity and evidence reference.
7. Validate `receipt_sha256` as lowercase 64-character hexadecimal.
8. Check that the evidence reference and snapshot identifier end in the exact receipt digest. This checks internal digest binding; it does not recompute the provider-specific manifest because the six providers use different canonical manifest schemas.
9. Require boolean enumeration and coverage flags. False enumeration or coverage is an explicit incompleteness finding, not silently coerced to true.
10. Require `mutation_performed=false`; require snapshot consistency metadata.
11. Surface unresolved records and provider findings as incompleteness. Malformed optional finding collections are structural errors.
12. Compare returned receipt domains with the coordinator's required six-domain contract. Distinguish a provider that was not installed (declared in `missing_domains`) from an installed provider that failed to return a receipt; the latter is an operational incompleteness, not a malformed missing-domain declaration.
13. Reject a coordinator `collection_complete=true` claim whenever independent findings show a missing, partial, unresolved or structurally invalid source.
14. Emit a deterministic audit digest over the full audit body and the source collection digest.

## Status semantics

- `STRUCTURALLY_INVALID`: a schema, identity, revision, digest-binding, uniqueness or side-effect invariant failed. Do not rely on the collection.
- `CONSISTENT_BUT_INCOMPLETE`: receipts are structurally coherent, but a required domain is missing, enumeration/coverage is partial, unresolved records exist, or cross-store revision atomicity is not established.
- `COMPLETE`: reserved for a future state where all required domain receipts are present, structurally valid, enumerated, coverage-complete and free of unresolved findings. Current six-domain providers honestly report incomplete coverage, so this state is not expected today.

## Explicit non-claims

The audit does not:
- recompute the six provider-specific source manifests or independently query their stores;
- prove that source data is truthful or that an in-process source is historically complete;
- prove a distributed atomic snapshot across SQLite, in-process registries and runtime objects;
- prove that every external side effect was captured;
- prove recoverability, authorize restore, authorize execution or permit replay.

Therefore `recovery_readiness` is always `NOT_ESTABLISHED_BY_INVENTORY_AUDIT`, `cross_domain_atomicity` is `NOT_ESTABLISHED`, and `automatic_replay` is `FORBIDDEN`.

## Validation

Standalone test: 32 assertions covering coherent-but-incomplete receipts, missing domain, revision mismatch, digest mismatch, duplicate domains, mutation flags, unresolved records, partial enumeration, unsupported complete claims and invalid input.

Commands authored, not executed:
- `php -l src/Memory/DependencyInventoryConsistencyAuditor.php`
- `php -l tests/al654_dependency_inventory_consistency_auditor.php`
- `php tests/al654_dependency_inventory_consistency_auditor.php`
- `php tests/run.php`

No GitHub Actions workflow is invoked.
