# AL-186.56 — Persistent Knowledge Dependency Index and Snapshot Fingerprinting

**Status:** implementation draft; static review only.  
**Parent:** AL-186.55 / PR #46.  
**Component:** `AGI_php/src/PersistentKnowledgeDependencyIndex.php`.  
**EXP-118:** T18656-01–T18656-40, global scenario numbers 2015–2054.

## 1. Purpose

Make the dependency index a versioned, serializable artifact that can be stored outside the PHP process, restored after restart, checked against the current declared model, and incrementally compared with a newly built candidate index.

## 2. Artifact contract

The artifact contains:
- schema and schema version;
- engine version and caller-supplied positive revision;
- canonical model fingerprint;
- canonical dependency-index fingerprint;
- forward mapping rule ID → premise IDs;
- reverse mapping premise ID → dependent proposition ID → supporting rule IDs;
- rule IDs grouped by conclusion;
- normalized proposition IDs, rule IDs and explicit contradiction pairs;
- integrity claims that distinguish in-memory verification from durable commit.

The component is adapter-neutral. It returns JSON-compatible PHP arrays. A SQL repository, transaction manager, and immutable history policy are separate responsibilities.

## 3. Canonicalization and fingerprints

Model normalization treats proposition IDs, premise IDs, rule IDs and contradiction pairs as sets where the domain semantics require set behavior. Rules are ordered by rule ID; premise IDs and proposition IDs are sorted; contradiction sides are normalized lexically and duplicate pairs collapse.

SHA-256 is calculated over canonical JSON using UTF-8, unescaped Unicode and slashes. The model fingerprint represents normalized structural declarations. The index fingerprint represents the complete normalized index payload.

These hashes detect accidental mismatch and tampering when the expected digest is trusted separately. They do not authenticate the producer, prove provenance, provide trusted time, or prevent an attacker from replacing both artifact and digest. Use a signature or protected external digest for authenticity.

## 4. Restore protocol

1. Load a stored artifact and its separately retained expected fingerprints.
2. Validate schema envelope and required fields.
3. Rebuild the expected index from the current model.
4. Recompute the digest of the stored index payload.
5. Compare model fingerprint, stored-payload digest and rebuilt-index fingerprint.
6. Restore only if all comparisons match.
7. Otherwise reject restoration and require a safe rebuild/full reconciliation.

A stored fingerprint copied from the same untrusted artifact is not an independent trust anchor. SQL access controls and transaction guarantees belong to the persistence adapter.

## 5. Rebuild and partial index updates

`rebuildWithDiff` creates a new candidate index and returns added/removed dependency edges. It does not mutate the previous artifact. The first implementation rebuilds the complete normalized index before computing the diff; true incremental edge mutation is deferred until differential verification and benchmarks exist.

## 6. SQL persistence contract

The specification proposes two MySQL-compatible tables:
- `ithink_dependency_index_snapshots`: one immutable versioned artifact per index revision;
- `ithink_dependency_index_edges`: normalized premise-to-conclusion/rule edges keyed by snapshot ID.

Persist snapshot metadata and canonical JSON payload in the same transaction as normalized edge rows. Use a unique key on (model_id, revision), and never update an already committed revision; write a new revision. Store the expected fingerprints in a separately access-controlled column or audit record if tamper detection beyond self-consistency is required.

Illustrative DDL (adapt types/collation to the deployed MySQL version and existing naming conventions):

```sql
CREATE TABLE ithink_dependency_index_snapshots (
    snapshot_id VARCHAR(128) NOT NULL,
    model_id VARCHAR(128) NOT NULL,
    revision BIGINT UNSIGNED NOT NULL,
    schema_version VARCHAR(32) NOT NULL,
    engine_version VARCHAR(64) NOT NULL,
    model_fingerprint CHAR(64) NOT NULL,
    index_fingerprint CHAR(64) NOT NULL,
    payload_json JSON NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (snapshot_id),
    UNIQUE KEY uq_model_revision (model_id, revision),
    KEY ix_model_fingerprint (model_id, model_fingerprint)
);

CREATE TABLE ithink_dependency_index_edges (
    snapshot_id VARCHAR(128) NOT NULL,
    premise_id VARCHAR(255) NOT NULL,
    conclusion_id VARCHAR(255) NOT NULL,
    rule_id VARCHAR(255) NOT NULL,
    PRIMARY KEY (snapshot_id, premise_id, conclusion_id, rule_id),
    KEY ix_reverse_lookup (snapshot_id, premise_id),
    KEY ix_rule_lookup (snapshot_id, rule_id),
    CONSTRAINT fk_dependency_edge_snapshot
      FOREIGN KEY (snapshot_id)
      REFERENCES ithink_dependency_index_snapshots(snapshot_id)
);
```

This DDL is a proposed storage contract, not an applied migration. No SQL connection or database schema was changed.

## 7. Integrity and safety boundaries

- SHA-256 fingerprints are deterministic checksums, not digital signatures.
- The component does not write SQL, begin transactions, enforce access control or guarantee append-only storage.
- The revision number is caller-supplied; monotonicity and parent-revision checks belong to the repository layer.
- The index reflects declared rules, not their soundness or real-world truth.
- A valid fingerprint does not prove that the source model was correct.
- A failed verification must not be silently treated as a valid restore.
- A changed rule model requires rebuilding and verifying a new index.

## 8. EXP-118 scenarios T18656-01–T18656-40

01. Build empty index. 02. Build one-rule index. 03. Forward rule-premise mapping is complete. 04. Reverse premise-dependent mapping is complete. 05. Multiple rules per conclusion are retained. 06. Duplicate premise IDs normalize as a set. 07. Rule order does not change fingerprints. 08. Premise order does not change fingerprints. 09. Proposition order does not change fingerprints. 10. Contradiction side order does not change fingerprints. 11. Duplicate contradiction pairs collapse. 12. Duplicate rule IDs are rejected. 13. Malformed rules are rejected. 14. Malformed contradiction pairs are rejected. 15. Empty identifiers are rejected. 16. Revision zero is rejected. 17. Model fingerprint is deterministic. 18. Index fingerprint is deterministic. 19. Untampered artifact verifies. 20. Modified reverse edge is detected. 21. Modified forward mapping is detected. 22. Modified model declaration is detected. 23. Stale artifact is rejected. 24. Schema mismatch is rejected. 25. Missing index payload is rejected. 26. Missing fingerprints are rejected. 27. Restore returns artifact only after successful verification. 28. Restore failure requires rebuild. 29. Rebuild creates a new artifact. 30. Previous artifact remains unchanged. 31. Added dependency edge is reported. 32. Removed dependency edge is reported. 33. Identical rebuild has empty edge diff. 34. Rule change changes model fingerprint. 35. Contradiction change changes model fingerprint. 36. Known proposition change changes model fingerprint. 37. SQL DDL declares immutable revision uniqueness. 38. SQL edge rows are scoped by snapshot ID. 39. No database write is claimed by the PHP component. 40. No authenticity or trusted timestamp is claimed by SHA-256.

All scenarios remain NOT_STARTED until manually executed.

## 9. Maturity

AL-186.56 is L1 implementation draft. Static source/documentation review only. PHP lint, runtime tests, SQL migration execution, manual EXP-118 scenarios, GitHub Actions and CI have not run.
