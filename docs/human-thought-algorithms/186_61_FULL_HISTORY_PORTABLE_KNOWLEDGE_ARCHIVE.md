# AL-186.61 — Full-History Portable Knowledge Archive

**Status:** implementation draft; static source/documentation review only.  
**Parent:** AL-186.60 / PR #51.  
**Components:** \`AGI_php/src/FullHistoryPortableKnowledgeArchive.php\` and \`AGI_php/src/FullHistoryPortableKnowledgeArchiveExporter.php\`.  
**EXP-118:** T18661-01–T18661-40, global scenario numbers 2215–2254.

## 1. Purpose

AL-186.60 exports and independently verifies one full snapshot while carrying metadata for the surrounding revision lineage. AL-186.61 extends the transport unit from one revision to the complete history of one knowledge model.

A full-history archive contains one complete AL-186.60 package per revision. Each package carries the complete snapshot, model, dependency index, edge rows, event rows, operation record and recovery journal for that revision. The archive adds a complete ordered manifest, a deterministic revision hash chain and archive-level fingerprint.

The archive is a portable evidence object, not a database backup and not permission to import or execute the archived knowledge.

## 2. Archive structure

Top-level fields:
- \`schema\`, \`schema_version\`, \`archive_format\`;
- \`producer\` and single-model \`subject\`;
- \`revision_count\`;
- \`revision_packages[]\`: full AL-186.60 package for every revision;
- \`manifest[]\`: position, revision and package fingerprint;
- \`revision_chain[]\`: position, revision, previous chain fingerprint, package fingerprint and chain fingerprint;
- \`assurance\`;
- \`archive_fingerprint\`.

No source payload is replaced with a summary or truncated. The archive contains all selected model revisions in full, including model/index and event payloads, and all recovery journal entries linked to their operations.

## 3. Revision completeness contract

The archive verifier requires:
1. Every embedded package has the same model ID.
2. Revision packages are strictly ordered and unique.
3. The first revision has no parent.
4. Every later revision names the immediately preceding archived revision as its parent.
5. The revision set exactly covers the lineage metadata included in every package.
6. Every lineage entry resolves to exactly one package with matching snapshot ID and raw snapshot fingerprint.
7. Every package has the same lineage metadata and model-head record.
8. The head points to the final archived revision and snapshot.
9. The archive manifest and chain reproduce exactly from the ordered packages.

This profile models the current AL-186.57/58 repository as a single linear revision chain. Branching knowledge histories and merge revisions require a future DAG archive profile; they must not be flattened into this format.

## 4. Independent verification

The receiver:
- verifies the archive schema and top-level fingerprint;
- verifies manifest cardinality, ordering and package references;
- recomputes every revision-chain link;
- invokes the AL-186.60 offline package verifier independently for every revision;
- verifies each full snapshot/model/index/event/operation/recovery payload;
- compares the full-history package set with lineage metadata;
- checks parent continuity and model-head agreement;
- reports each revision's independent verification status plus archive-wide findings.

A warning in any revision remains a warning in the archive result. Any revision package with verification errors makes the archive verification fail. No missing or malformed historical revision may be treated as a successful partial archive.

## 5. Consistent database export

\`FullHistoryPortableKnowledgeArchiveExporter::export(string $modelId)\` reads all snapshots, edges, events, operation records, recovery events and model head inside one MySQL \`REPEATABLE READ, READ ONLY\` transaction. It creates a complete AL-186.60 package for each revision and then assembles the full-history archive before committing the read transaction.

The exporter rejects an empty model ID and a PDO connection with an already active transaction. It performs SELECT statements only. The caller must provide a SELECT-only database principal and ensure migrations 057/058 are installed.

## 6. API contract

- \`create(array $source): array\`: builds an archive from complete AL-186.60 revision packages.
- \`encode(array $archive): array\`: returns portable JSON text.
- \`decode(string $json): array\`: parses untrusted archive JSON without executing it.
- \`verify(array $archive): array\`: performs offline archive and per-revision verification.
- \`FullHistoryPortableKnowledgeArchiveExporter::export(string $modelId): array\`: exports all revisions from a consistent read-only database snapshot.

No import, restore, merge, deletion, repair, SQL mutation, or automatic knowledge activation is implemented.

## 7. Integrity, provenance and limits

- SHA-256 manifest, revision chain and archive fingerprint are unkeyed integrity structures, not signatures.
- An attacker who can rewrite the complete archive can recompute all hashes.
- The package producer field is a claim, not authenticated identity.
- No trusted timestamp, external transparency log, key registry or independent signature is included.
- A successful structural verification does not prove that the knowledge facts, sources, rules or conclusions are true.
- Export consistency is requested from MySQL through transaction characteristics; this class does not provide an external attestation that the database engine or administrator behaved honestly.
- Full history can be large. This first version holds the archive in memory and serializes it as one JSON document; streaming, chunking, compression, encryption and content-addressed deduplication are deferred.
- The archive contains potentially confidential/proprietary knowledge. Caller must authorize export, destination and disclosure.
- The current schema is a linear history. A future branching model requires a DAG-aware archive format.

## 8. EXP-118 scenarios T18661-01–T18661-40

01. Empty model ID rejected. 02. Empty revision package list rejected. 03. Non-array revision package rejected. 04. Revision package with different model ID rejected. 05. Revision zero rejected. 06. Complete two-revision archive created. 07. Complete multi-revision archive created. 08. All revision packages retained without payload truncation. 09. Duplicate revision detected. 10. Unordered revisions detected. 11. First revision with parent detected. 12. Broken parent link detected. 13. Missing historical package detected. 14. Extra revision package detected. 15. Lineage count mismatch detected. 16. Lineage snapshot ID mismatch detected. 17. Lineage snapshot fingerprint mismatch detected. 18. Different lineage metadata between packages detected. 19. Different model-head records detected. 20. Model head not pointing to last archived revision detected. 21. Missing manifest entry detected. 22. Reordered manifest detected. 23. Modified package fingerprint detected. 24. Modified revision chain link detected. 25. Modified archive fingerprint detected. 26. Corrupt first revision package detected. 27. Corrupt middle revision package detected. 28. Corrupt final revision package detected. 29. Revision warning propagates to archive report. 30. Any revision error fails archive verification. 31. Archive encode/decode round trip preserves verification result. 32. Malformed archive JSON rejected. 33. Foreign model package rejected. 34. Duplicate snapshot identity detected. 35. Event payload tampering in historical revision detected. 36. Historical model/index mismatch detected. 37. Historical operation journal mismatch detected. 38. Historical recovery journal mismatch detected. 39. Exporter uses one read-only repeatable-read transaction for all revisions. 40. Exporter contains SELECT-only statements and refuses an already active transaction.

All scenarios remain NOT_STARTED until manually executed.

## 9. Maturity

AL-186.61 is L1 implementation draft. Static source/documentation review only. PHP lint/runtime, MySQL integration, large-history memory tests, mutation/fault-injection, exporter integration, manual EXP-118 scenarios, GitHub Actions and CI have not run.
