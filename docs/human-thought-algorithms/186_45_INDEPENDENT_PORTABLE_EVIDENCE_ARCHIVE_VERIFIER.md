# AL-186.45 — Independent Portable Evidence Archive Verifier

**Status:** implementation draft; static review only.  
**Parent:** AL-186.44 / PR #35.  
**Inputs:** AL-186.26 immutable archive, AL-186.44 evidence ledger, AL-186.43 certificate, AL-186.42 exact rational witness verifier/generator.  
**EXP-118:** T18645-01–T18645-40, global scenario numbers 1575–1614.

## 1. Purpose and trust boundary

AL-186.45 implements an independent verification path for a portable research evidence archive. The verifier treats every imported field as untrusted. It must not infer correctness from the producer's success status, archive identifier, claimed execution context, or self-reported verification summary.

The verifier independently checks archive integrity, ledger structure, artifact cross-bindings, certificate integrity, exact rational witness validity, and replay outcome. The imported archive is passed by value and is never rewritten by the verifier.

Three assurance dimensions remain separate:

1. **Integrity:** the imported bytes and hash-linked event history are internally consistent.
2. **Mathematical validity:** the rational witness is independently checked against the archived source matrix.
3. **Authenticity/execution:** producer identity, trusted time, original execution, and storage history remain unproven without external trust infrastructure.

A self-consistent archive can still be fabricated or wholly replaced before import. Hashes alone cannot establish provenance authenticity.

## 2. Component and interface

File: `AGI_php/src/PortableEvidenceArchiveIndependentVerifier.php`

Class: `IThink\AgiPhp\PortableEvidenceArchiveIndependentVerifier`

Public operation:

`verify(array $portableArchive, ?array $expectedSourceInput = null): array`

The optional external source input is an independently acquired copy. When supplied, it must match the archived source exactly after deterministic canonical serialization. It is not required for checking internal archive consistency.

The component composes:
- AL-186.26 `ImmutableResearchExperimentArchive::verify()`;
- AL-186.44 `ExactRationalWitnessEvidenceLedger::verify()` and `restore()`;
- AL-186.43 `ExactRationalWitnessReproducibilityCertificate::verify()` and `replay()`.

It does not trust a report from the producer as a substitute for these calls.

## 3. Verification pipeline

1. Preserve the imported archive digest as the initial observation.
2. Validate schema and all archive artifacts, lengths, SHA-256 digests, event sequence, previous-event links, event hashes, archive head and archive digest through AL-186.26.
3. Validate AL-186.44 registration, relation endpoints, replay event payloads, and registration cardinality.
4. Restore the evidence view without changing the source archive.
5. Require exactly one artifact for each required role: ORIGINAL_SOURCE_INPUT, EXACT_SOURCE_MATRIX, EXACT_RATIONAL_WITNESS, INDEPENDENT_VERIFICATION_REPORT, REPRODUCIBILITY_CERTIFICATE.
6. Parse each payload as JSON and reject malformed or missing payloads.
7. Compare the matrix artifact with the matrix embedded in the original source input.
8. Compare the witness artifact with the witness embedded in the certificate.
9. Compare certificate ID with the certificate artifact ID.
10. Recompute the independent verification report digest and compare it with the certificate provenance binding.
11. Independently verify the certificate and exact rational witness against the archived source input.
12. If external source input was supplied, compare it with the archived source and reject mismatch.
13. Replay the certificate using AL-186.43 and preserve the exact replay status.
14. Confirm the imported archive digest observed before and after verification is unchanged.
15. Emit a separately generated verification report and its deterministic digest.

## 4. Replay semantics

- `EXACT_REPLAY_MATCH`: replayed coordinates and exact quadratic value match.
- `VALID_WITNESS_DIFFERENT`: replay produced a different independently valid witness.
- `REPLAY_NO_WITNESS`: replay did not find a witness.
- `REPLAY_UNKNOWN`: replay could not establish a reliable outcome.
- `REPLAY_FAILED` / `REPLAY_VERIFICATION_FAILED`: operational or mathematical replay failure.
- `REJECTED`: certificate or source ledger did not pass prerequisite verification.

A valid different witness is not a mathematical failure. It is a reproducibility difference. A replay uncertainty does not invalidate an independently verified original certificate, but the overall report is downgraded to `VERIFIED_WITH_REPLAY_UNCERTAINTY`.

## 5. Output states

- `INDEPENDENTLY_VERIFIED`: archive, ledger, bindings, certificate and original witness passed; replay yielded a conclusive valid outcome (including no witness).
- `VERIFIED_WITH_REPLAY_UNCERTAINTY`: archive and original witness passed, but replay did not yield a conclusive result.
- `REJECTED`: any required integrity, binding, schema, or original mathematical verification failed.

No output state proves producer identity, trusted time, WORM storage, original execution authenticity or scientific truth. `analysis_authorized` is always false and human review is required.

## 6. Report fields

The report includes archive ID and digest, archive/ledger integrity states, artifact binding state, certificate verification, exact quadratic value, external source comparison state, replay status and full replay report, artifact/relation/event counts, overall independent result, source immutability assertion, and explicit non-claims for authenticity and truth.

The report digest is calculated over the result before the digest field is added. It is a content fingerprint, not a signature. A later AL-186 stage may archive this report as a new independent verification event; this verifier itself does not mutate or append to the imported archive.

## 7. Failure and anomaly handling

Explicit failures include invalid base archive, invalid ledger, restoration failure, missing/duplicate artifact role, malformed JSON, matrix mismatch, witness mismatch, certificate ID mismatch, verification-report digest mismatch, invalid certificate, external source mismatch, and detected source archive mutation.

The verifier must not repair, normalize in place, reorder, drop, or silently reconstruct the imported archive. Unknown and malformed states remain rejected or uncertain; they are never promoted to verified.

## 8. Limitations and future extension

This stage does not implement signatures, public-key identity, trust registries, trusted timestamps, remote transparency logs, authenticated builds, hardware attestation, WORM storage, network replication, or external witness consensus. It does not prove that the claimed producer actually ran the recorded program.

The current implementation is a deterministic in-process verifier. Independent deployment means the verification call can run in another IThink process/installation; proving that it is a distinct trusted operator or hardware instance requires a separate identity/attestation protocol.

The verifier consumes the portable archive as a PHP array. Byte-level transport/container parsing, archive size limits, decompression-bomb defenses, streaming import and format negotiation are separate future work.

## 9. EXP-118 scenarios T18645-01–T18645-40

01. Accept valid AL-186.26 archive. 02. Reject wrong archive schema. 03. Detect modified artifact bytes. 04. Detect wrong artifact length. 05. Detect missing event. 06. Detect reordered event sequence. 07. Detect broken previous-event link. 08. Detect altered event digest. 09. Detect altered archive head. 10. Detect altered archive digest. 11. Reject invalid AL-186.44 registration. 12. Reject missing registration artifact. 13. Reject duplicate required role. 14. Reject missing required role. 15. Reject malformed source JSON. 16. Reject malformed matrix JSON. 17. Reject malformed witness JSON. 18. Reject malformed verification report JSON. 19. Reject malformed certificate JSON. 20. Detect source/matrix artifact mismatch. 21. Detect witness/certificate mismatch. 22. Detect certificate ID/artifact ID mismatch. 23. Detect verification report digest mismatch. 24. Independently verify certificate hash. 25. Independently verify exact rational witness. 26. Reject mathematically invalid witness. 27. Match separately supplied external source. 28. Reject different external source. 29. Replay certificate. 30. Preserve EXACT_REPLAY_MATCH. 31. Preserve VALID_WITNESS_DIFFERENT. 32. Preserve REPLAY_NO_WITNESS. 33. Preserve REPLAY_UNKNOWN. 34. Downgrade uncertain replay outcome. 35. Preserve imported archive digest. 36. Never mutate source artifact payload. 37. Never append events to imported archive. 38. Produce deterministic report fingerprint. 39. Keep authenticity and truth claims false. 40. Require human review and deny analysis authorization.

All scenarios remain NOT_STARTED until manually executed.

## 10. Invariants INV18645-01–INV18645-40

01. Imported archive is untrusted. 02. Base archive verification is first. 03. Ledger verification is mandatory. 04. Restore follows successful verification only. 05. Required artifact roles are explicit. 06. Required roles are unique. 07. Payloads must be strings. 08. Payloads must parse as JSON objects/arrays. 09. Source input remains separate. 10. Matrix payload matches source matrix. 11. Witness payload matches certificate witness. 12. Certificate ID matches artifact ID. 13. Verification report digest matches certificate provenance. 14. Certificate hash is recomputed. 15. Source input hash is recomputed. 16. Semantic matrix hash is recomputed. 17. Witness is checked against archived source. 18. Exact rational arithmetic is delegated to AL-186.43 verifier. 19. Replay is independently invoked. 20. Replay status is preserved. 21. Different valid witness is not an exact match. 22. No-witness result is not hidden. 23. Unknown replay is not promoted. 24. External source comparison is optional. 25. Supplied external source must match exactly. 26. Source archive digest is observed before work. 27. Source archive digest is observed after work. 28. Imported archive is never updated. 29. No event is appended by this verifier. 30. No repair is performed. 31. No silent normalization is performed. 32. Missing artifact is rejected. 33. Duplicate artifact role is rejected. 34. Broken relation is rejected by ledger verifier. 35. Broken chain is rejected by archive verifier. 36. Report is generated by verifier. 37. Report digest is not a signature. 38. Producer authenticity remains unproven. 39. Execution authenticity and scientific truth remain unproven. 40. Human review remains mandatory.

## 11. Maturity

AL-186.45 is L1 implementation draft. Static review only. PHP lint, runtime tests, manual EXP-118 scenarios, GitHub Actions and CI have not been run. No completion or independent deployment claim is made until a second installation executes the verifier against a transferred archive and the resulting report is independently inspected.
