# AL-186.59 — Independent Knowledge Snapshot Verifier

**Status:** implementation draft; static source/documentation review only.  
**Parent:** AL-186.58 / PR #49.  
**Component:** AGI_php/src/IndependentKnowledgeSnapshotVerifier.php.  
**EXP-118:** T18659-01–T18659-40, global scenario numbers 2135–2174.

## 1. Purpose

Provide a separate read-only verifier for persisted knowledge. It does not call AL-186.56's index builder/verifier, AL-186.57's snapshot repository or AL-186.58's crash-recovery engine. It independently reconstructs the dependency index from the stored model and compares that reconstruction with the stored index, normalized SQL edges, event rows, operation journal and revision lineage.

## 2. Read-only boundary

The PHP component issues SELECT statements only. Deploy it with a database account granted SELECT-only access to the relevant tables. A PDO object with broader privileges weakens the operational guarantee; the class itself contains no INSERT, UPDATE, DELETE or DDL. Its transaction delimits a consistent read view under the configured InnoDB isolation level.

## 3. Independent index reconstruction

The verifier independently validates required model collections; normalizes proposition IDs, rule IDs, premises and contradiction pairs; rejects malformed declarations and duplicate rule IDs; constructs forward rule-to-premises, reverse premise-to-conclusion-to-rules and rule IDs by conclusion; computes canonical SHA-256 fingerprints; and compares reconstructed structures with the stored artifact.

The result is relative to the AL-186.56 schema contract. It does not prove that declared rules are scientifically sound or source evidence is true.

## 4. Cross-table verification

For each revision:
- raw stored snapshot bytes versus snapshot fingerprint;
- snapshot schema and revision contract;
- model and index fingerprints versus independent reconstruction;
- exact dependency edge tuples versus reconstructed reverse index;
- event payloads and contiguous zero-based event ordinals versus snapshot events;
- exactly one operation journal row for model/revision;
- operation parent metadata and operation fingerprint where known;
- operation terminal state and snapshot reference;
- full parent-revision chain and current model-head pointer.

Model-wide verification checks all selected revisions and the current head. A bounded scan reports truncated=true rather than claiming completeness.

## 5. Finding categories

- STORAGE: payload bytes, fingerprints, SQL edge rows, event rows or journal values differ.
- STRUCTURAL: schema contract, cardinality, parent links, event ordinals, operation state or head pointer is invalid.
- LOGICAL: independently rebuilt model/index semantics differ or the model cannot produce a valid expected index.

Findings carry severity ERROR/WARNING/INFO and bounded evidence. The verifier never repairs or rewrites stored knowledge.

## 6. Portable verification report

Reports include schema/version, model/revision identity, categorized findings, summary counts and deterministic SHA-256 report fingerprint. verifyReportEnvelope() rechecks the supplied report digest. This proves content consistency only; it does not authenticate the producer. Digital signatures, trusted timestamps and external trust registries remain separate concerns.

## 7. Storage compatibility

The verifier expects AL-186.57 tables and AL-186.58 migration 058, including byte-preserving LONGTEXT payload columns and expected-parent metadata. No additional migration is required. Legacy operation rows with unknown parent metadata are reported as a warning; no parent is guessed.

## 8. Limitations

- No database writes, automatic repair, deletion, conflict resolution or head promotion.
- No proof against a privileged actor who rewrites every table and recomputes unkeyed hashes.
- No digital signature, external timestamp or independent host attestation.
- No cross-replica consistency, backup validation or consensus protocol.
- Consistency is assessed within the transaction/read view and isolation guarantees of the configured database.
- Independent implementation still requires review and manual tests against the exact canonicalization contract.
- SQL permissions, InnoDB isolation and table constraints must be checked in deployment.

## 9. EXP-118 scenarios T18659-01–T18659-40

01. Empty model ID rejected. 02. Non-positive revision rejected. 03. Missing snapshot reported. 04. Read-only revision verification. 05. Model-wide verification bounded by limit. 06. Truncation explicitly reported. 07. Invalid JSON detected. 08. Raw snapshot fingerprint mismatch detected. 09. Snapshot schema mismatch detected. 10. Snapshot revision mismatch detected. 11. Missing model collection detected. 12. Duplicate rule IDs rejected. 13. Malformed premise rejected. 14. Malformed contradiction pair rejected. 15. Independent model fingerprint matches valid fixture. 16. Independent index fingerprint matches valid fixture. 17. Altered forward map detected. 18. Altered reverse map detected. 19. Altered rule-to-conclusion map detected. 20. Altered contradiction set detected. 21. Missing SQL edge detected. 22. Unexpected SQL edge detected. 23. Event payload mismatch detected. 24. Missing event row detected. 25. Extra event row detected. 26. Non-contiguous event ordinals detected. 27. Missing operation row detected. 28. Duplicate operation rows detected. 29. Operation parent mismatch detected. 30. Operation fingerprint mismatch detected. 31. Non-terminal operation state detected. 32. Snapshot reference mismatch detected. 33. Broken parent chain detected. 34. Missing model head detected. 35. Head revision mismatch detected. 36. Head snapshot ID mismatch detected. 37. Finding categories remain distinct. 38. Report fingerprint verifies unchanged report. 39. Modified report fails digest verification. 40. Verifier performs no data mutation.

All scenarios remain NOT_STARTED until manually executed.

## 10. Maturity

AL-186.59 is L1 implementation draft. Static source/documentation review only. PHP lint/runtime tests, MySQL integration tests, mutation/fault-injection tests, concurrent-read tests, manual EXP-118 scenarios, GitHub Actions and CI have not run.
