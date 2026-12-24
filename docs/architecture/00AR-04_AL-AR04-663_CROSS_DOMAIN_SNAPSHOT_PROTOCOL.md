# AL-AR04-663 — Cross-Domain Snapshot Protocol

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.  
**Implementation:** `CrossDomainSnapshotProtocol` and opt-in `CrossDomainSnapshotParticipant`.

## Why a protocol is required

AL-654/662 establish that a shared coordinator revision is not a distributed transaction. Existing `DependencyInventoryDomainProvider` exposes only `provide(revision, limit)`; it has no prepare/fence/read-at-token/revalidate/release contract. AL-663 therefore does not silently adapt legacy providers or claim they already support a common snapshot.

## Participant contract

A participant implements four explicit operations:
1. `beginSnapshot(operationId, checkpointRevisionNo)`: acquire a source-specific immutable snapshot or version fence and return an opaque token plus declared guarantee.
2. `readSnapshot(token, limit)`: enumerate only through the exact token; return a domain receipt bound to the pinned source version.
3. `verifySnapshot(token)`: after all reads, confirm the token still denotes the same source revision.
4. `releaseSnapshot(token)`: release the fence in every success and failure path.

Guarantees are distinct: `GLOBAL_ATOMIC_SNAPSHOT`, `DOMAIN_MVCC_PINNED`, `VERSION_FENCED`, and `BEST_EFFORT`. Only the first can contribute to a global atomic claim, and then every required domain must return the same non-empty `global_snapshot_id`, have a valid complete receipt, and pass post-read fence verification. A per-domain MVCC snapshot or matching revision integer is not global atomicity.

## Execution phases

- Validate the exact participant set and reject missing, duplicate or unsupported domains.
- Acquire all six fences before reading any source.
- If any required fence is unavailable, perform no reads.
- Read every domain with its exact opaque token.
- Verify every token after all reads complete.
- Release every acquired token in reverse acquisition order, including when a read or verification throws.
- Emit a deterministic report with typed findings and separate domain/global guarantee fields.

The protocol does not persist the opaque tokens, sign provider receipts, authenticate clocks, or implement a distributed commit protocol. A participant must itself guarantee that the token is bound to the declared revision and that `verifySnapshot` checks the same pinned source boundary.

## Current integration status

No existing production inventory provider is assumed to implement this interface. The protocol is opt-in and test-driven; existing providers remain on their prior best-effort contracts until separately adapted and independently verified. It is not safe to retrofit a global guarantee based only on shared Memory Core storage or coordinator arguments.

## Authority boundary

This is a read-only observation protocol. It does not restore state, replay actions, authorize execution, or prove historical completeness. Output always keeps `restore_authorized=false`, `execution_authorized=false`, and `automatic_replay=FORBIDDEN`.

## Validation

Twenty standalone assertions cover acquisition-before-read ordering, post-read fence verification, reverse release lifecycle, version-fenced versus global atomic semantics, mismatched global snapshot IDs, source changes, read failures, missing domains, and input validation. Runtime validation and PHP lint have not been executed.
