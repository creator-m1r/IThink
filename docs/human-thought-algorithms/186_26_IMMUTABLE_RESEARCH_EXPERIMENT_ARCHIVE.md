# AL-186.26 — Immutable Research Experiment Archive

**ID:** AL-186.26  
**Version:** 1.0.0  
**Component:** `AGI_php/src/ImmutableResearchExperimentArchive.php`  
**Parent:** AL-186.25 PSD Witness Reproducibility Laboratory  
**Validation:** EXP-118, T18626-01–T18626-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.26 defines a portable, content-addressed research archive envelope. It groups experiment identity, source references, algorithm references, knowledge references, artifact payloads, environment metadata and an append-only event history. It provides deterministic hashes and a verifiable event chain. It returns new archive values rather than mutating the caller's archive.

## 2. Archive structure

The archive contains:
- schema ID and version;
- deterministic archive ID derived from experiment ID and genesis-event hash;
- experiment descriptor: ID, title, kind, description, supplied creation time, source references, algorithm references and knowledge references;
- artifact list with stable artifact ID, semantic role, media type, exact payload bytes represented as a PHP string, byte length and SHA-256;
- ordered event list beginning with GENESIS;
- archive head hash;
- archive engine version and explicit append-only storage model;
- archive SHA-256 over the canonical archive envelope excluding the archive hash field itself.

Artifacts are embedded as payload strings in this initial implementation. A later storage layer may move large payloads to content-addressed blobs, but must preserve exact byte length and digest and must not silently replace content.

## 3. Immutability model

The PHP API is value-oriented. `create` constructs an archive; `appendEvent` returns a new archive value and does not modify the input array. Existing events and artifact payloads are copied unchanged. The event chain links each event to the previous event hash. The archive head identifies the final event.

This is logical append-only integrity, not storage-level immutability. A caller with write access can replace the entire archive and recompute all hashes. Stronger guarantees require external write-once storage, signed checkpoints, independent trust roots and access-control policy. This component does not claim tamper-proof storage.

## 4. Artifact integrity

Each artifact requires a unique non-empty `artifact_id`, non-empty semantic `role`, non-empty `media_type` and string `payload`. The implementation calculates `byte_length` using `strlen` and SHA-256 over the exact payload bytes. Verification recalculates both. Duplicate IDs, non-string payloads, hash mismatches and length mismatches are rejected.

Artifact roles should distinguish at least source data, candidate assumptions, algorithm specification, algorithm implementation, execution report, witness, independent verification, reproducibility report, environment description and explanatory conclusion. Roles are caller-supplied labels; the component does not infer scientific meaning.

## 5. Event model

The genesis event is sequence zero and records the experiment descriptor, artifact count, caller-supplied environment metadata and archive engine version. Each appended event contains:
- unique event ID;
- monotonically increasing sequence number;
- event type;
- previous event SHA-256 (null only for genesis);
- caller-supplied payload;
- event SHA-256 calculated over the canonical event excluding its own hash.

Events may describe experiment execution, verification, reproduction, discrepancy, human review, hypothesis registration, conclusion revision or export. Event payload semantics remain explicit caller data. The archive does not infer that an event is scientifically correct merely because its hash is valid.

## 6. Canonical serialization and hashes

Canonicalization recursively sorts associative keys lexicographically while preserving list order. Scalar JSON types are preserved; `JSON_PRESERVE_ZERO_FRACTION` prevents a float such as `1.0` from silently serializing as an integer `1`. Encoding uses unescaped Unicode and slashes with JSON exceptions enabled.

- Artifact digest: SHA-256 of exact payload bytes.
- Event digest: SHA-256 of canonical event fields excluding `event_sha256`.
- Archive digest: SHA-256 of canonical archive fields excluding `archive_sha256`.
- Archive ID: `ira-` plus a 24-hex prefix derived from experiment ID and genesis digest.

SHA-256 detects accidental or unauthorized changes when the expected digest is trusted. It does not authenticate an author, prove trusted time, or establish source truth.

## 7. API

```php
$archiveEngine = new ImmutableResearchExperimentArchive();
$created = $archiveEngine->create($experiment, $artifacts, $environment);
$archive = $created['result'];
$updated = $archiveEngine->appendEvent(
    $archive,
    'WITNESS_VERIFIED',
    ['witness_id' => 'witness-001', 'status' => 'VERIFIED'],
    'event-0001'
);
$verification = $archiveEngine->verify($updated['result']);
```

The API example is illustrative and has not been runtime-tested in this publication.

## 8. Verification procedure

1. Validate schema ID and required archive collections.
2. Validate every artifact record and unique artifact ID.
3. Recalculate exact payload byte length and SHA-256.
4. Require a non-empty event list.
5. Require event sequence numbers to match list indices.
6. Require the first previous hash to be null and every subsequent link to match the preceding event digest.
7. Recalculate each event digest.
8. Require archive head to equal the final event digest.
9. Recalculate the complete archive digest.
10. Return all discovered integrity issues without rewriting the archive.

The verifier reports integrity of the supplied in-memory envelope only. It cannot prove the storage medium has not been replaced by an attacker who can rewrite both data and hashes.

## 9. Statuses

| Status | Meaning |
|---|---|
| ARCHIVE_CREATED | Initial archive envelope created |
| EVENT_APPENDED | New event appended to a verified archive value |
| ARCHIVE_VALID | All checked artifact, event-chain, head and archive hashes agree |
| ARCHIVE_INVALID | One or more integrity or schema checks failed |
| INVALID_INPUT | Input descriptor, artifact or event parameters invalid |

## 10. Knowledge and epistemic separation

Archive roles and event types can preserve distinctions among source observations, licensed references, hypotheses, candidate assumptions, computed outputs, independent checks, human decisions and conclusions. The archive records supplied labels and payloads; it does not itself judge epistemic status. A future semantic validator must enforce typed evidence classes and prohibit unsupported promotion from hypothesis to fact.

## 11. Procedures AL18626.01–AL18626.40

01. Validate experiment ID. 02. Validate title. 03. Validate experiment kind. 04. Require artifact list. 05. Validate artifact records. 06. Require unique artifact IDs. 07. Require semantic roles. 08. Validate media types. 09. Require byte-string payloads. 10. Calculate exact payload byte lengths. 11. Calculate artifact SHA-256. 12. Preserve payload bytes. 13. Preserve source references. 14. Preserve algorithm references. 15. Preserve knowledge references. 16. Record supplied environment metadata. 17. Create genesis event. 18. Assign genesis sequence zero. 19. Hash genesis event canonically. 20. Derive stable archive ID. 21. Initialize archive head. 22. Calculate archive envelope digest. 23. Verify archive schema. 24. Recheck artifact uniqueness. 25. Recheck artifact byte lengths. 26. Recheck artifact digests. 27. Validate event sequence. 28. Validate previous-event links. 29. Recalculate event digests. 30. Validate archive head. 31. Recalculate archive digest. 32. Reject duplicate event IDs. 33. Append only after verifying existing archive. 34. Preserve prior events. 35. Preserve existing artifacts. 36. Return a new archive value. 37. Report all integrity issues. 38. Distinguish integrity from authenticity. 39. Distinguish logical append-only from storage immutability. 40. Preserve provenance for future portable export.

## 12. Invariants INV18626-01–INV18626-40

01. Archive schema ID is explicit. 02. Schema version is explicit. 03. Experiment ID is non-empty. 04. Artifact IDs are unique. 05. Artifact roles are explicit. 06. Media types are explicit. 07. Payloads are strings. 08. Payload bytes are preserved. 09. Byte length equals exact payload length. 10. Artifact digest covers exact payload bytes. 11. Artifact order is preserved. 12. Experiment source references are retained. 13. Algorithm references are retained. 14. Knowledge references are retained. 15. Environment metadata is caller-supplied. 16. Genesis sequence is zero. 17. Genesis previous hash is null. 18. Event sequence matches list position. 19. Event IDs are unique. 20. Event types are explicit. 21. Every later event links to its predecessor. 22. Event hashes exclude their own hash field. 23. Archive head equals last event hash. 24. Archive hash excludes its own hash field. 25. Canonical maps sort keys. 26. Canonical lists preserve order. 27. Scalar numeric types remain distinguishable. 28. Invalid JSON is not silently accepted. 29. Existing archive is verified before append. 30. Append returns a new value. 31. Prior events are preserved. 32. Prior artifacts are preserved. 33. Duplicate event IDs are rejected. 34. Invalid chain links are rejected. 35. Artifact tampering is detected. 36. Event tampering is detected. 37. Archive envelope tampering is detected. 38. Integrity is not confused with authenticity. 39. Hash chains are not claimed to be immutable storage. 40. Hypotheses and facts are not semantically conflated by archive hashing.

## 13. Test scenarios T18626-01–T18626-40

01. Empty experiment ID is rejected. 02. Empty title is rejected. 03. Empty kind is rejected. 04. Non-list artifacts are rejected. 05. Invalid artifact entry is rejected. 06. Duplicate artifact ID is rejected. 07. Missing role is rejected. 08. Invalid media type is rejected. 09. Non-string payload is rejected. 10. Byte length matches multibyte UTF-8 bytes. 11. Artifact SHA-256 matches exact payload. 12. Payload bytes survive archive creation. 13. Source references survive creation. 14. Algorithm references survive creation. 15. Knowledge references survive creation. 16. Environment metadata survives genesis. 17. Genesis event has sequence zero. 18. Genesis previous hash is null. 19. Archive ID is stable for same experiment/genesis. 20. Archive head equals genesis hash. 21. Archive digest verifies after creation. 22. Correct archive returns ARCHIVE_VALID. 23. Changed artifact payload is detected. 24. Changed artifact length is detected. 25. Changed artifact digest is detected. 26. Missing event list is rejected. 27. Incorrect event sequence is detected. 28. Broken previous-event link is detected. 29. Modified event payload is detected. 30. Modified event hash is detected. 31. Incorrect archive head is detected. 32. Modified archive metadata is detected. 33. Duplicate event ID is rejected. 34. Invalid archive cannot be appended. 35. Valid append creates sequence one. 36. Append preserves earlier events. 37. Append preserves artifact payloads. 38. Input archive remains unchanged. 39. Reordered associative keys preserve canonical digest. 40. Valid hashes do not claim author authenticity or tamper-proof storage.

## 14. Complexity and limits

Let B be total artifact payload bytes, A artifact count, E event count and P total metadata/payload JSON size. Artifact hashing is O(B). Event-chain verification is O(E plus serialized event payload size). Archive hashing and canonicalization are O(P) time and O(P) additional memory in the current in-memory implementation. The component currently embeds payload strings and has no explicit payload-size cap; production deployment must add caller-side or future configurable byte limits before accepting untrusted large archives.

## 15. Acceptance and maturity

Acceptance requires manual review of canonical serialization, byte-preserving artifact hashing, duplicate handling, event-chain order, genesis rules, append semantics, archive-head integrity, mutation behavior and trust-boundary wording. PHP lint, tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.26 remains L1.

**Conclusion:** AL-186.26 creates a structured experiment archive whose artifacts are content-addressed and whose history is append-only by hash-chain convention. It preserves research provenance without claiming that hashes alone provide immutable storage or scientific truth.
