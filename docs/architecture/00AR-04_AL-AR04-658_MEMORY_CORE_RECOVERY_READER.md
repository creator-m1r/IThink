# AL-AR04-658 — Concrete Memory Core Recovery Source Reader

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.  
**Scope:** first concrete adapter for the `long_term_memory` domain. This is not an adapter for the other five inventory domains.

## Exact locator

Memory Core inventory uses `memory-record:<record_id>@<version_no>`. The storage version is parsed from the terminal `@<version_no>` segment. Unversioned or malformed identifiers are rejected; the adapter never falls back to the current version.

## Read and verification procedure

1. Parse the exact version-specific node identifier.
2. Call `MemoryRepository::getRecord(record_id, version_no)`, never the current-version shortcut.
3. Require the returned record ID and version number to match the locator.
4. Canonically serialize the complete stored content and recompute its storage-row SHA-256. Compare it with the immutable `content_hash` returned by Memory Core.
5. Validate every dependency metadata field against the requested inventory descriptor: node ID, kind, Working State provenance revision, state version, cycle and payload digest.
6. Remove only `dependency_metadata` from the decoded content, canonically serialize the remaining payload and return those exact bytes to AL-657.
7. Compute a read receipt digest binding the domain, exact versioned ID, storage version, full-record digest and dependency-payload digest. The receipt is deterministic adapter metadata and is not signed or independently authenticated.

## Two distinct hashes

- **Storage row hash:** SHA-256 of canonical serialization of the complete Memory Core version content, including dependency metadata. It checks consistency between the fetched row and Memory Core's stored `content_hash`.
- **Dependency payload hash:** SHA-256 of canonical serialization after removing only `dependency_metadata`. It must equal the dependency inventory's `content_sha256` and is the byte string returned to AL-657.

The two hashes have different subjects and must not be substituted for one another.

## Scope and limitations

AL-658 proves only that this SQLite Memory Core adapter can resolve the exact immutable version row and produce bytes whose storage and dependency hashes match the respective claims during this read. It does not prove filesystem durability, backup recoverability, database authenticity, cross-store atomicity, or availability of other domains.

The adapter catches repository read failures and reports source unavailability. It does not retry, repair, mutate, migrate, restore or replay. It does not create missing dependency records.

The five remaining domains—`procedure_registry`, `goal_registry`, `causal_trace_store`, `knowledge_store` and `external_effect_ledger`—remain explicitly unimplemented by this adapter.

## Validation

12 standalone assertions cover historical exact-version retrieval after a later version exists, storage-version/provenance-revision separation, distinct payloads, missing and malformed locators, descriptor mismatch, integration through AL-657, and no-authority invariants.

Authored; PHP lint and runtime execution have not been performed. GitHub Actions are intentionally not invoked.
