# AL-AR04-659 — Deterministic Recovery Source Reader Routing

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.  
**Component:** `RecoverySourceObjectReaderRouter`.  
**Contract:** implements the AL-657 `RecoverySourceObjectReader` read-only boundary.

## Purpose

AL-658 connected one concrete source: versioned Memory Core records in `long_term_memory`. A unified recovery closure may eventually contain objects owned by several independent stores. A single generic reader must not guess which repository owns an identifier, nor may it silently send an unknown identifier to the Memory Core adapter.

AL-659 introduces explicit routing from an object-identifier prefix to a concrete reader. It is an orchestration layer, not a storage implementation and not proof that every configured store is durable.

## Route construction

Input is an associative map:

- key: non-empty exact prefix, with no leading or trailing whitespace;
- value: an object implementing `RecoverySourceObjectReader`.

An empty route map is invalid. Non-reader values are invalid. No default route exists.

## Resolution algorithm

1. Validate that the descriptor contains a non-empty string `id` without surrounding whitespace.
2. Sort configured prefixes by descending byte length; break equal-length ties lexicographically.
3. Examine prefixes in that deterministic order.
4. Select the first prefix for which `str_starts_with(id, prefix)` is true.
5. Delegate the complete descriptor unchanged to exactly one selected reader.
6. Return the reader result unchanged. Exact version resolution, provenance validation and payload hashing remain the selected reader's responsibility.
7. If no prefix matches, return `SOURCE_DOMAIN_ADAPTER_NOT_CONFIGURED` with `NO_PREFIX_MATCH`. Do not call any reader and do not attempt a fallback.

Longest-prefix selection permits a narrow namespace to override a broader namespace without order-dependent behavior. The configured prefix list is observable in the same specificity order.

## Failure semantics

- `SOURCE_OBJECT_IDENTIFIER_INVALID`: missing, empty, non-string, or whitespace-padded identifier.
- `SOURCE_DOMAIN_ADAPTER_NOT_CONFIGURED`: no configured source owns the identifier prefix.
- Constructor exceptions: empty route map, invalid prefix, or target that does not implement the reader contract.
- Exceptions from a selected reader are not swallowed; AL-657 remains responsible for recording a reader exception as unverified evidence.

AL-657 recognizes `SOURCE_DOMAIN_ADAPTER_NOT_CONFIGURED` as a typed adapter status. It remains an unverified result, never a successful read.

## Safety invariants

- No adapter is inferred from a domain label or guessed storage schema.
- No default or fallback reader exists.
- At most one reader receives a descriptor.
- The full descriptor is passed without mutation.
- This router performs no storage mutation, repair, migration, restoration, execution or replay.
- Routing configuration does not establish historical completeness or cryptographic authenticity.

## Current coverage boundary

AL-658's `MemoryRepositoryRecoverySourceObjectReader` can be registered for `memory-record:`. Other prefixes must be added only when a source-specific reader exists and its exact-version and integrity contract has been verified. In particular, in-process `ProcedureRegistry`, `GoalStack` and causal-trace projections are not promoted to durable immutable stores by this router.

## Validation

Thirteen standalone assertions cover explicit routing, unchanged descriptor delegation, overlapping-prefix precedence, independent namespaces, unsupported domains, invalid identifiers, deterministic prefix order, empty configuration rejection and invalid target rejection. The test is registered in the common PHP test runner.

PHP lint and runtime execution have not been performed. GitHub Actions are intentionally not invoked.
