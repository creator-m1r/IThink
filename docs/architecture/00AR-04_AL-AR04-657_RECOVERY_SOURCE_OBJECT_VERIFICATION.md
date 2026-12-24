# AL-AR04-657 — Recovery Source Object Availability and Integrity Verification

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.  
**Input:** the exact dependency inventory, an AL-656 closure report derived from that inventory, and a read-only `RecoverySourceObjectReader`.  
**Output:** per-object retrieval outcomes, exact identity/revision checks, recomputed SHA-256 values, aggregate limitations and a deterministic report digest.

## Algorithm

1. Validate the inventory format and node descriptors.
2. Recompute the AL-656 closure report digest and reject altered reports.
3. Recompute the inventory digest and require it to match the digest embedded in AL-656. This prevents a closure from being replayed against a different inventory.
4. Require every closure node ID to resolve to exactly one inventory descriptor. Ambiguous duplicate IDs block all reads.
5. Sort exact object IDs and call `readExact(node)` once per object. The reader contract is read-only and must not substitute a newer revision, repair bytes, migrate data, or trigger recovery.
6. Classify `NOT_FOUND`, `ACCESS_DENIED`, `TRANSIENT_ERROR`, `SOURCE_UNAVAILABLE`, adapter-reported identity/revision mismatch, content digest mismatch, missing dependency metadata, invalid payload bytes, malformed responses and thrown exceptions separately.
7. For an `AVAILABLE` response, compare the returned object ID and provenance revision to the exact inventory descriptor. The provenance revision is the Working State revision at which the dependency descriptor was created; it is not automatically the storage system's own version number. The object ID must itself be an exact, version-specific locator, and the adapter must resolve that locator without substituting a newer object.
8. Require raw payload bytes and recompute SHA-256 over those exact bytes. Compare the result to the inventory's claimed content digest.
9. Record whether a non-empty read receipt was supplied. The receipt is treated as unauthenticated adapter metadata, not cryptographic proof.
10. Emit counts, per-object evidence and a canonical report digest. No payload bytes are copied into the report.

## Evidence semantics

- `EXACT_OBJECT_IDENTITY_RETRIEVED` means the adapter returned bytes while claiming the requested version-specific object ID and provenance revision; the verifier independently checked the returned ID and provenance revision. The adapter remains responsible for resolving the version-specific ID against its own source-store version model.
- `SHA256_MATCH` means the bytes returned in this read attempt hash to the inventory's claimed digest.
- `RETRIEVED_DURING_THIS_READ_ATTEMPT` is time-scoped. It does not prove future availability, durable retention, independent store integrity, authorization for a restore, or successful restoration.
- A read receipt is not authenticated by this component. A future adapter may provide a verifiable signed receipt, but AL-657 does not assume one.
- The verifier cannot prove that a reader is honest or side-effect-free at runtime. The interface contract, adapter review and deployment controls remain necessary.

## Statuses

The verifier distinguishes absent objects, denied access, transient/unavailable sources, reader exceptions, identity/revision mismatch, digest mismatch, malformed responses, and complete matching retrieval. It never silently retries, substitutes, repairs or downgrades a failure.

Even when every object is retrieved and every digest matches, `recovery_readiness` remains `NOT_ESTABLISHED`, `restore_authorized` and `execution_authorized` remain false, and automatic replay remains forbidden.

## Validation

23 standalone assertions cover successful exact retrieval, per-failure classification, wrong revision and identity, corrupted bytes, missing receipts, thrown reader exceptions, altered closure reports, altered inventories, incomplete upstream coverage and no-authority invariants.

Authored but not executed:
- `php -l src/Memory/RecoverySourceObjectReader.php`
- `php -l src/Memory/RecoverySourceObjectAvailabilityVerifier.php`
- `php -l tests/al657_recovery_source_object_availability_verifier.php`
- `php tests/al657_recovery_source_object_availability_verifier.php`
- `php tests/run.php`

GitHub Actions are intentionally not invoked.
