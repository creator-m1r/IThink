# AL-186.44 — Immutable Archive Integration and Witness Evidence Ledger

**Status:** implementation draft; static source review only.  
**Parent:** AL-186.43 / PR #34.  
**Archive foundation:** AL-186.26.  
**Validation plan:** EXP-118, scenarios T18644-01–T18644-40 (1535–1574).

## 1. Purpose

AL-186.44 integrates the exact rational witness reproducibility certificate from AL-186.43 into the append-only research archive from AL-186.26. It converts a loose archive pointer into a concrete set of separately addressable evidence artifacts and typed provenance relations.

The ledger preserves three independent assurance dimensions:

1. **Mathematical validity:** the exact rational witness is independently checked against the original matrix.
2. **Artifact and history integrity:** payload digests, archive envelope and hash-linked event history are checked.
3. **Execution/provenance authenticity:** remains unconfirmed unless a separate signature, trusted timestamp, attestation and storage-control system is introduced.

No dimension is inferred from another.

## 2. Component

`AGI_php/src/ExactRationalWitnessEvidenceLedger.php`

Public operations:

- `create(experiment, sourceInput, certificate, verificationReport, executionContext)`
- `appendReplay(archive, replayReport, eventId)`
- `verify(archive)`
- `restore(archive)`

The component composes `ImmutableResearchExperimentArchive` and `ExactRationalWitnessReproducibilityCertificate`; it does not duplicate their mathematical algorithms.

## 3. Initial evidence artifacts

The archive stores five distinct artifacts:

| Role | Contents |
|---|---|
| ORIGINAL_SOURCE_INPUT | Exact structured source input, canonical JSON payload |
| EXACT_SOURCE_MATRIX | Matrix payload separately addressable from the full source descriptor |
| EXACT_RATIONAL_WITNESS | Certified rational coordinates and exact quadratic value |
| INDEPENDENT_VERIFICATION_REPORT | Fresh verifier report bound by the AL-186.43 provenance digest |
| REPRODUCIBILITY_CERTIFICATE | Complete AL-186.43 certificate |

Each artifact retains artifact ID, role, media type, exact payload bytes, byte length and SHA-256 using the AL-186.26 archive contract.

The verification report is not accepted merely because its schema looks plausible: its canonical digest must equal the report digest embedded by AL-186.43. The certificate is independently verified by AL-186.43 before archive creation.

## 4. Typed provenance relations

Relations are directed and explicit:

- `DERIVED_FROM`: matrix → original source input; witness → matrix; certificate → source input; certificate → witness.
- `VERIFIED_BY`: certificate → independent verification report.
- `REPLAYED_FROM`: replay artifact → original certificate and original witness.

A relation records `subject_artifact_id`, `object_artifact_id`, and `type`. Relation endpoints must resolve to registered archive artifacts or previously registered replay artifacts. A relation is provenance metadata, not proof of causal dependence or authorship.

## 5. Append-only replay events

A replay does not replace the original certificate, witness, verification report, source matrix or earlier event.

`appendReplay` first verifies the existing ledger, then appends `WITNESS_REPLAY_RECORDED`. The replay result is represented as an event-embedded content-addressed artifact with exact JSON payload, byte length and SHA-256. Its relations point back to the original certificate and witness.

Allowed replay statuses are exactly:

- `EXACT_REPLAY_MATCH`
- `VALID_WITNESS_DIFFERENT`
- `REPLAY_NO_WITNESS`
- `REPLAY_UNKNOWN`
- `REJECTED`

A different but valid witness remains a valid mathematical outcome and a distinct reproducibility result. It is not rewritten as an exact match.

## 6. Verification and anomaly detection

The verifier composes AL-186.26 archive verification and checks:

- exactly one witness-registration event;
- all five registration artifact IDs exist;
- all relation types are supported;
- every relation endpoint exists;
- each embedded replay artifact has correct payload digest and byte length;
- replay payload status matches event status;
- replay artifact IDs are unique;
- original evidence mutation is explicitly false;
- archive event chain, archive head and archive digest pass AL-186.26.

Missing artifact, replacement, duplicate identifier, broken endpoint, altered replay bytes, unsupported relation and inconsistent event status produce explicit invalidity issues. A replaced artifact is detected only relative to the digest committed by the archive; an attacker able to replace the entire archive and all hashes may construct a new internally consistent archive.

## 7. Portable restoration

`restore` accepts only a valid ledger. It reconstructs a read-only evidence view containing:

- artifact payloads and roles;
- embedded replay artifacts;
- typed provenance relations;
- ordered event timeline;
- source archive digest.

Restoration does not execute PHP code, rerun mathematics, infer missing metadata or modify the source archive. Independent verification by another IThink instance must separately re-run AL-186.43 and compare the restored source, certificate and verifier results.

## 8. Failure semantics

- `LEDGER_CREATED`: certificate verified, artifacts archived and registration event appended.
- `REPLAY_APPENDED`: valid replay result appended without modifying original evidence.
- `LEDGER_VALID`: base archive and ledger-specific references passed.
- `LEDGER_INVALID`: one or more structural, digest, chain or reference checks failed.
- `RESTORED`: valid archive reconstructed into a read-only evidence view.
- `REJECTED`: source certificate/archive or required binding failed.
- `INVALID_INPUT`: caller data or event identifier is invalid.
- `UNKNOWN`: an operation could not complete reliably.

No incomplete or unknown state is promoted to valid.

## 9. Explicit limitations

This component does not implement digital signatures, public-key identity, trusted timestamps, WORM storage, remote transparency logs, build/source attestation, authenticated execution, external replication, access-control policy, encryption-at-rest or scientific truth evaluation. The archive is an in-memory value until an external persistence layer stores it with appropriate transactional and access controls.

Replay result is recorded, not independently recomputed by this ledger. The caller must obtain it from AL-186.43 replay and supply the resulting report. The verification report digest binding checks identity of the supplied report, not who produced it.

The event-embedded replay artifact is content-addressed within the event chain; it is not inserted into AL-186.26's top-level artifact list. This preserves the existing archive API and makes the storage location explicit.

## 10. Procedures AL18644.01–AL18644.40

01. Require source input. 02. Verify AL-186.43 certificate. 03. Reject invalid certificate. 04. Canonicalize source payload. 05. Canonicalize matrix payload separately. 06. Canonicalize witness payload. 07. Canonicalize verification report. 08. Recompute verification report digest. 09. Compare report digest with certificate provenance. 10. Preserve execution context as caller-declared. 11. Create unique source artifact ID. 12. Create matrix artifact ID. 13. Create witness artifact ID. 14. Create verification artifact ID. 15. Preserve certificate ID. 16. Archive exact payload bytes. 17. Preserve byte lengths. 18. Preserve SHA-256 digests. 19. Create archive through AL-186.26. 20. Append witness registration event. 21. Record DERIVED_FROM relations. 22. Record VERIFIED_BY relation. 23. Reject missing relation endpoints. 24. Verify archive before replay append. 25. Validate replay status enum. 26. Serialize replay report canonically. 27. Hash replay payload. 28. Record replay byte length. 29. Append replay event. 30. Link replay to original certificate. 31. Link replay to original witness. 32. Preserve original evidence. 33. Verify base archive chain. 34. Verify exactly one registration event. 35. Verify registered artifact references. 36. Verify replay artifact digest and length. 37. Detect duplicate replay artifact IDs. 38. Restore read-only evidence objects. 39. Reconstruct typed relations and event timeline. 40. Keep integrity, authenticity, execution and truth claims separate.

## 11. Invariants INV18644-01–INV18644-40

01. Certificate verification precedes archive creation. 02. Source input remains byte-semantically bound. 03. Source matrix is a distinct artifact. 04. Witness is a distinct artifact. 05. Verification report is a distinct artifact. 06. Certificate is a distinct artifact. 07. Artifact payloads are not reconstructed from display text. 08. Artifact byte length is exact. 09. Artifact digest covers exact payload bytes. 10. Verification report digest matches AL-186.43. 11. Archive creation uses AL-186.26. 12. Registration is a new event. 13. Existing genesis event is preserved. 14. Registration event is hash-linked. 15. DERIVED_FROM is explicit. 16. VERIFIED_BY is explicit. 17. REPLAYED_FROM is explicit. 18. Relation direction is preserved. 19. Relation endpoints must exist. 20. Exactly one registration event exists. 21. Replay requires a valid source ledger. 22. Replay status is allowlisted. 23. Replay bytes are content-addressed. 24. Replay length is checked. 25. Replay digest is checked. 26. Replay event links to prior head. 27. Replay IDs are unique. 28. Replay cannot replace original witness. 29. Replay cannot replace original certificate. 30. Failed replay remains a recorded outcome. 31. Different valid witness is not exact match. 32. Base archive verification is mandatory. 33. Event-chain verification is mandatory. 34. Missing artifacts are detected. 35. Altered replay bytes are detected. 36. Restore requires a valid ledger. 37. Restore is read-only. 38. Restore preserves event order. 39. Integrity is not authenticity. 40. Scientific truth and execution authenticity remain unclaimed.

## 12. EXP-118 scenarios

T18644-01–T18644-40 are appended as global scenarios 1535–1574. All remain NOT_STARTED until manually executed. No PHP lint, runtime test, GitHub Actions or CI run is claimed.

## 13. Maturity

AL-186.44 is L1 implementation draft. Static review is not runtime validation. Human review remains mandatory; analysis authorization is always false.

**Conclusion:** AL-186.44 converts the AL-186.43 certificate and its supporting evidence into a linked, portable archive history while preserving original artifacts and recording every replay as a new event.
