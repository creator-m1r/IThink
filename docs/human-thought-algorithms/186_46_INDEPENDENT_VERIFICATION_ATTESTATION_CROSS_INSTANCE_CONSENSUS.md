# AL-186.46 — Independent Verification Attestation and Cross-Instance Consensus

**Status:** implementation draft; static review only.  
**Parent:** AL-186.45 / PR #36.  
**Component:** \`AGI_php/src/IndependentVerificationAttestationConsensus.php\`.  
**EXP-118:** T18646-01–T18646-40, global scenario numbers 1615–1654.

## 1. Purpose

AL-186.46 adds cryptographically signed statements about independent verification reports and a cautious mechanism for comparing conclusions from multiple IThink instances.

It separates:
- archive integrity;
- mathematical validity;
- signature validity under an externally trusted key registry;
- operator/instance identity;
- execution authenticity;
- implementation independence;
- scientific truth.

These properties are not interchangeable. A valid Ed25519 signature proves that the holder of the corresponding private key signed the exact statement bytes, assuming the public key was correctly trusted and the private key remained controlled. It does not prove that the named program ran or that its conclusion is correct.

## 2. Component

Class: \`IThink\\AgiPhp\\IndependentVerificationAttestationConsensus\`.

Public methods:
- \`generateKeyPair(): array\` — Ed25519 keypair generation using PHP ext-sodium.
- \`create(array $verificationReport, string $instanceId, string $secretKeyBase64, string $createdAt, string $softwareFingerprint): array\` — create a detached signature over a canonical statement.
- \`verifyAttestation(array $attestation, array $trustedKeys): array\` — verify signature against an explicitly supplied trust registry.
- \`compare(array $verifiedAttestations): array\` — compare only already verified attestations, grouping by archive digest and result tuple.

No network trust discovery or automatic trust-on-first-use is allowed. The trust registry must arrive through a separately trusted administrative channel.

## 3. Cryptographic format

- Algorithm: Ed25519 via PHP ext-sodium.
- Domain separation: \`IThink/AL-186.46/ATTESTATION/v1\`.
- Key ID: SHA-256 of raw Ed25519 public key bytes.
- Signature: detached Ed25519 signature over deterministic canonical JSON statement bytes.
- Attestation digest: SHA-256 of canonical statement bytes concatenated with raw signature bytes.
- Signature binds instance ID, key ID, asserted timestamp, verifier version, software fingerprint, archive ID and digest, verification report digest, verification status, mathematical status, and replay status.

Private key material is returned only at key generation and supplied by caller for signing. The caller is responsible for encrypted storage, access control, backups, rotation and revocation. Never log or commit private keys.

## 4. Trust registry and lifecycle

A trust registry entry maps key ID to public key, expected instance ID, and revocation state. The verifier rejects unknown keys, revoked keys, mismatched instance IDs, malformed key encodings, altered statements, invalid signatures and mismatched attestation digests.

Key rotation is represented by adding a new public key and revoking the old key in the externally governed registry. Historical validation requires a versioned registry snapshot or authenticated key-status evidence captured at the relevant time. This implementation accepts the caller's current registry and does not implement historical revocation proofs, certificates, PKI, or transparency logs.

## 5. Cross-instance comparison

Only attestations already returning \`SIGNATURE_VALID\` may enter comparison. Attestations are first partitioned by exact archive SHA-256. Different archive digests produce \`ARCHIVE_SCOPE_CONFLICT\`, never a merged vote.

For a common archive, the comparator groups exact tuples of verification status, mathematical witness status, and replay status. It reports:
- number of accepted attestations;
- distinct instance IDs;
- distinct signing keys;
- distinct software fingerprints;
- outcome groups and divergence;
- correlation warning;
- explicit statement that independence is not established.

No majority voting or weighted truth score is computed. Two instances with distinct IDs but identical software fingerprints may share the same defect. Distinct keys do not imply distinct operators or independent implementations. Software fingerprints are caller-supplied claims until backed by reproducible builds, signed build provenance, measured execution, or attestation.

## 6. Statuses

- \`ATTESTATION_CREATED\`: detached signature generated.
- \`SIGNATURE_VALID\`: signature and trust-registry binding valid.
- \`REJECTED\`: malformed, untrusted, revoked, mismatched, or tampered attestation.
- \`OUTCOMES_AGREE\`: all accepted reports for one archive have the same outcome tuple.
- \`OUTCOME_DIVERGENCE\`: accepted reports for one archive disagree.
- \`ARCHIVE_SCOPE_CONFLICT\`: accepted attestations concern different archive digests.
- \`NO_VERIFIED_ATTESTATIONS\`: no eligible attestation remains.

Agreement is not a truth claim. Divergence is a research signal requiring investigation, not automatic evidence that one signer is malicious.

## 7. Security invariants

1. Private keys never enter repository files or reports.
2. Every signed statement has a fixed domain separator.
3. Signature binds exact archive and report digests.
4. Unknown keys fail closed.
5. Revoked keys fail closed under the supplied registry.
6. Instance ID must match registry binding.
7. Key ID is recomputed from public key bytes.
8. Detached signature is verified over canonical statement.
9. Attestation digest is recomputed.
10. Timestamp is explicitly asserted, never called trusted.
11. Software fingerprint is explicitly a claim.
12. Different archive hashes are never compared as same-scope evidence.
13. Only signature-verified attestations are compared.
14. No majority vote establishes truth.
15. Correlated software is surfaced as a warning.
16. Independence is never inferred from different instance IDs alone.
17. Signature validity is not execution attestation.
18. Human review remains mandatory.
19. Analysis authorization remains false.
20. No network trust-on-first-use is performed.

## 8. Limitations

Requires PHP ext-sodium. No HSM, secure enclave, TPM, remote attestation, PKI certificate validation, timestamp authority, revocation transparency, reproducible-build verification, software supply-chain attestation, or network protocol is implemented. No claim is made that an instance actually executed the verifier. Key compromise and registry compromise remain external risks.

## 9. EXP-118 scenarios T18646-01–T18646-40

01. Generate Ed25519 keypair. 02. Reject malformed secret key. 03. Reject empty instance ID. 04. Reject empty asserted timestamp. 05. Reject empty software fingerprint. 06. Reject non-attestable verification status. 07. Reject missing archive digest. 08. Reject malformed archive digest. 09. Create detached signature for valid report. 10. Verify valid signature against trusted key. 11. Reject unknown key. 12. Reject revoked key. 13. Reject mismatched instance ID. 14. Reject malformed public key. 15. Reject altered statement. 16. Reject altered signature. 17. Reject altered attestation digest. 18. Reject altered archive digest. 19. Reject altered report digest. 20. Reject wrong domain separator. 21. Reject wrong signature algorithm. 22. Bind verifier version. 23. Bind software fingerprint. 24. Preserve asserted timestamp as untrusted. 25. Compare two attestations for same archive. 26. Detect different archive scope. 27. Detect different verification outcomes. 28. Report distinct instance count. 29. Report distinct key count. 30. Report distinct software fingerprint count. 31. Flag shared software fingerprint. 32. Flag single-key/single-instance correlation. 33. Never compute majority truth. 34. Never claim independence from IDs alone. 35. Return no-attestation state for empty input. 36. Exclude rejected signatures from comparison. 37. Preserve mathematical status separately from replay status. 38. Keep execution authenticity unproven. 39. Keep scientific truth unproven. 40. Require human review and deny analysis authorization.

All scenarios remain NOT_STARTED until manually executed.

## 10. Maturity

AL-186.46 is L1 implementation draft. Static review only. PHP lint, runtime tests, manual EXP-118 scenarios, GitHub Actions and CI have not run. Cryptographic implementation requires independent review and test vectors before production use.
