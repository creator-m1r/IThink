# AL-186.60 — Portable Knowledge Verification Package

**Status:** implementation draft; static source/documentation review only.  
**Parent:** AL-186.59 / PR #50.  
**Components:** `AGI_php/src/PortableKnowledgeVerificationPackage.php` and `AGI_php/src/PortableKnowledgeVerificationPackageExporter.php`.  
**EXP-118:** T18660-01–T18660-40, global scenario numbers 2175–2214.

## 1. Purpose

Define a portable JSON package that contains a selected knowledge snapshot and the evidence required for an independent offline consistency review. The receiving IThink instance must not need a connection to the source MySQL database or instantiate AL-186.57/58 repository/recovery classes.

This stage implements the package contract, an offline verifier and a read-only MySQL exporter. It does not implement a package transport protocol, signature service, or import/restore operation.

## 2. Package contents

The package contains seven named artifacts:
1. `snapshot_record`: snapshot identity, parent revision, exact raw `snapshot_json`, `model_json`, `dependency_index_json` strings and persisted fingerprints.
2. `dependency_edges`: normalized SQL edge rows.
3. `snapshot_event_rows`: event ordinals and exact raw event JSON strings.
4. `operation_record`: operation ID, model/revision, status, operation fingerprint, expected parent metadata, model/index fingerprints and snapshot reference.
5. `recovery_events`: ordered AL-186.58 recovery journal rows, including exact raw assessment JSON strings.
6. `revision_lineage`: revision, parent revision, snapshot ID and snapshot fingerprint for each revision in the model's linear history.
7. `model_head`: model ID and current revision/snapshot pointer.

The package embeds raw JSON strings rather than decoding and re-encoding the source payloads. This preserves the exact byte sequences against which the source database stored SHA-256 fingerprints were calculated.

## 3. Manifest and package integrity

Each artifact receives a deterministic SHA-256 digest over canonical JSON. The manifest lists every required artifact exactly once. A package-level digest covers schema, subject, producer claim, artifacts, manifest and assurance metadata.

Canonicalization recursively sorts associative-object keys and preserves list order. JSON encoding uses unescaped Unicode/slashes and throws on invalid data. Unknown artifact names may be retained by future schema versions, but the 1.0 verifier requires all seven declared artifacts.

Unkeyed hashes detect accidental changes and internal inconsistency. They do not prove who created the package or when.

## 4. Offline verification

The receiver independently:
- validates the package schema and complete manifest;
- verifies each artifact digest and package fingerprint;
- parses exact snapshot/model/index payload strings;
- checks snapshot identity and raw snapshot fingerprint;
- rebuilds the normalized model and forward/reverse dependency index;
- compares model/index fingerprints and index structure;
- compares normalized dependency edges;
- checks event payloads and contiguous zero-based ordinals;
- checks operation identity, terminal status, expected parent and operation fingerprint where parent metadata is known;
- checks recovery-event transition continuity and assessment fields;
- checks revision lineage metadata and the current model head.

The verifier uses PHP only. It has no PDO, SQL, network or filesystem dependency. A receiver can save the package JSON and pass it to the offline verifier in a separate process.

## 5. Lineage scope

The initial package includes metadata for every revision but embeds full payload data only for the selected revision. Therefore it can validate parent-link continuity, target membership and head correspondence, but it cannot independently re-verify the historical payload contents. A future full-history package profile may embed each revision's payload and child rows.

## 6. API contract

- `create(array $source): array`: builds package from caller-supplied records. Caller is responsible for retrieving them from one consistent read transaction.
- `encode(array $package): array`: returns portable JSON text.
- `decode(string $json): array`: parses untrusted JSON without executing it.
- `verify(array $package): array`: performs offline integrity and semantic checks.

No package import, DB write, automatic repair, trust promotion or code execution is provided.

## 7. Assurance boundaries

- Package hashes are not digital signatures.
- The producer string is a claim, not verified identity.
- A malicious producer can modify payloads and recompute all unkeyed hashes.
- A privileged source database administrator can rewrite related rows coherently.
- The package does not prove that facts, sources, rules or inferences are true.
- No encryption, access control, confidential-data filtering or selective disclosure is included; caller must decide whether the package may contain sensitive or proprietary knowledge.
- The exporter adapter must use a consistent database snapshot/read transaction; this class cannot attest that it did.
- Revision history is metadata-only in this profile.
- No automatic import into the receiving knowledge base; verification is not authorization to merge or execute knowledge.

## 8. EXP-118 scenarios T18660-01–T18660-40

01. Missing source field rejected. 02. Empty model ID rejected. 03. Invalid revision rejected. 04. Non-array artifact collection rejected. 05. Package created from complete source fixture. 06. All seven artifacts present. 07. Manifest contains each artifact once. 08. Missing manifest entry detected. 09. Duplicate manifest entry detected. 10. Unknown artifact digest mismatch detected. 11. Changed artifact detected. 12. Changed package fingerprint detected. 13. Invalid package schema detected. 14. Malformed raw snapshot JSON detected. 15. Malformed model JSON detected. 16. Malformed dependency index JSON detected. 17. Snapshot raw hash mismatch detected. 18. Subject/snapshot identity mismatch detected. 19. Independent index rebuild matches fixture. 20. Modified forward index detected. 21. Modified reverse index detected. 22. Modified conclusion map detected. 23. Modified contradiction set detected. 24. Missing dependency edge detected. 25. Extra dependency edge detected. 26. Event JSON mismatch detected. 27. Missing event row detected. 28. Non-contiguous event ordinal detected. 29. Operation identity mismatch detected. 30. Operation parent mismatch detected. 31. Operation fingerprint mismatch detected. 32. Non-terminal operation status detected. 33. Recovery event target mismatch detected. 34. Broken recovery status chain detected. 35. Missing RECOVERED_COMMITTED audit event detected. 36. Broken revision parent chain detected. 37. Target absent from lineage detected. 38. Model-head mismatch detected. 39. Offline encode/decode round trip preserves verification result. 40. Package verification requires no PDO or database access; exporter obtains all source rows in one read-only repeatable-read transaction.

All scenarios remain NOT_STARTED until manually executed.

## 9. Compatibility corrections discovered during independent implementation

While reproducing the AL-186.56 fingerprint contract, review found that the independent normalization in AL-186.59 had omitted the empty `issues` member included by the original normalizer. The AL-186.59 implementation carried on this branch now includes `issues: []` in the normalized model fingerprint input.

The same review found that AL-186.58 stores recovery event JSON as an envelope with top-level `from_status`, `to_status`, `model_id` and `revision`, plus a nested `assessment`. The AL-186.59 verifier on this branch now checks those actual envelope fields rather than looking for them inside the nested assessment object.

These are source-level corrections only; no runtime validation has been performed.

## 10. Maturity

AL-186.60 is L1 implementation draft. Static source/documentation review only. PHP lint/runtime, cross-version portability, mutation/fault-injection, database-export adapter integration, manual EXP-118 scenarios, GitHub Actions and CI have not run.
