# Research 236 — JSON Schema, Attestation Binding, Canonicalization and Build Provenance

**Date:** 2026-12-23  
**Supports:** AL083-SW-DATA-001  
**Evidence type:** primary specifications and standards documents  
**Purpose:** ground machine-readable contracts, digest binding, canonical serialization and interoperable software provenance.  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Research questions

1. Which JSON Schema dialect should be used for structural validation?
2. How should an attestation bind a claim to an exact immutable software artifact?
3. Which existing provenance structure can describe the origin of a build output?
4. How can JSON be serialized deterministically before hashing or signing?
5. Which properties remain outside schema validation and require semantic/cryptographic verification?

## 2. Sources

### R236-01 — JSON Schema Draft 2020-12 Specification

- Publisher: JSON Schema project.
- Core: https://json-schema.org/draft/2020-12/json-schema-core
- Validation: https://json-schema.org/draft/2020-12/json-schema-validation
- Overview: https://json-schema.org/specification
- Status: current published dialect identified by the project as 2020-12.
- Relevance: defines schema structure, vocabularies, references, applicator behavior, validation keywords, annotation/format behavior and meta-schemas.
- Use: structural shape validation of AL083-SW records; reusable definitions; reference composition; unevaluatedProperties closure; explicit dialect pinning.
- Limitation: JSON Schema cannot by itself prove digest correctness, identity authentication, authority, signature trust, external reference resolution, semantic consistency across records or lifecycle transition permission. Implementations must explicitly define whether format is annotation-only or asserted.

### R236-02 — in-toto Attestation Framework, Specification v1.2

- Publisher: in-toto project.
- Framework: https://github.com/in-toto/attestation/tree/main/spec
- v1 layers: https://github.com/in-toto/attestation/tree/main/spec/v1
- Statement: https://github.com/in-toto/attestation/blob/main/spec/v1/statement.md
- Predicate: https://github.com/in-toto/attestation/blob/main/spec/v1/predicate.md
- Relevance: separates predicate claim, subject binding, statement, authentication envelope and bundle. Statement subjects are identified by digest; predicate type identifies claim semantics.
- Use: interoperable envelope for future signed claims about source/build/release artifacts, with explicit subject digest and typed predicate.
- Limitation: the presence of a Statement object does not establish a valid signature or trusted signer; verification requires envelope, trust policy, key status, identity and subject digest checks. A local AL083-SW record is not automatically an in-toto predicate.

### R236-03 — SLSA v1.2 Build Provenance

- Publisher: OpenSSF / SLSA.
- URL: https://slsa.dev/spec/v1.2/build-provenance
- Related requirements: https://slsa.dev/spec/v1.2/build-requirements
- Status: Approved.
- Relevance: defines the 'https://slsa.dev/provenance/v1' predicate and its build definition, builder, run details, metadata, source/dependency materials and output context.
- Use: map BuildProvenanceRecord to existing SLSA provenance rather than inventing a competing generic build attestation.
- Limitation: SLSA level claims require the exact requirements and platform controls for that level. Provenance is not a correctness proof, security certification or permission to release.

### R236-04 — RFC 8785, JSON Canonicalization Scheme (JCS)

- Publisher: RFC Editor.
- Publication: June 2020.
- URL: https://www.rfc-editor.org/rfc/rfc8785
- Status: Informational RFC, Independent Submission; not an Internet Standards Track specification and not endorsed as an IETF standards-track protocol.
- Relevance: defines deterministic canonical JSON serialization for hashing/signing; builds on I-JSON constraints, ECMAScript primitive serialization and deterministic property ordering.
- Use: candidate method for canonical bytes of AL083-SW JSON records before digest/signature.
- Limitations: JCS does not define identity, authorization, trust roots, signature algorithms or application semantics. It preserves Unicode string data as-is rather than normalizing it. Values outside interoperable JSON number precision need an explicit string representation. Adoption requires a separate owner decision and compatible implementations.

### R236-05 — RFC 8259, The JavaScript Object Notation (JSON) Data Interchange Format

- Publisher: IETF.
- URL: https://www.rfc-editor.org/rfc/rfc8259
- Relevance: base JSON syntax and interoperability expectations; warns about interoperability issues such as duplicate object member names and number handling.
- Use: JSON parsing baseline and rejection of duplicate keys before canonicalization.
- Limitation: JSON syntax alone does not provide canonical byte representation or cryptographic binding.

### R236-06 — SLSA v1.2 Build Requirements

- Publisher: OpenSSF / SLSA.
- URL: https://slsa.dev/spec/v1.2/build-requirements
- Status: Approved.
- Relevance: defines build provenance completeness, authenticity and accuracy as distinct assurance properties, with level-specific requirements.
- Use: ensure that a build evidence record distinguishes what is present from whether it is authenticated and resistant to tampering.
- Limitation: no SLSA level is assigned to IThink by this research.

## 3. Synthesis

1. JSON Schema is a structural contract, not an authorization engine.
2. A record's schema validity is separate from the validity of its references, hashes, signatures and semantic relationships.
3. An attestation must bind a claim to an exact subject digest; a mutable label such as branch name is not a stable subject identity.
4. in-toto's layers separate the claim, subject, predicate type and authentication envelope. AL083-SW should preserve those distinctions.
5. SLSA Provenance is a suitable external model for build-origin claims; a local wrapper should map to it rather than inventing an incompatible provenance assertion.
6. JCS provides deterministic JSON representation, but its adoption is a project policy choice, not an automatic consequence of choosing JSON Schema.
7. Canonicalization must precede hashing/signing and must be applied identically by producer and verifier.
8. The digest field cannot be included recursively in the bytes it hashes; self-reference must be handled through an outer attestation or excluded envelope.
9. Signature validity, signer authentication, authority scope, revocation and trust policy remain separate verification steps.
10. A successful build, even with provenance, does not prove program correctness or authorize release/deployment.

## 4. Design consequences

- Pin JSON Schema Draft 2020-12 in the local schema file.
- Treat format assertion as an explicit validator configuration requirement.
- Use immutable commit/tree/artifact digests as binding subjects.
- Keep local EvidenceRef separate from external in-toto Statement/Envelope.
- Map build provenance to SLSA v1.2 where the actual build system can satisfy its format and verification requirements.
- Treat RFC 8785 as a proposed canonicalization choice pending owner approval; do not claim it is implemented.
- Keep semantic validation, reference resolution, authorization, cryptographic verification and state transition evaluation outside JSON Schema.
- Reject duplicate JSON keys before canonicalization.
- Never coerce unknown statuses, fields or enum values into a permissive default.
- Do not claim SLSA levels or trusted provenance without verifying the exact technical controls.

## 5. Research limitations

This review does not implement a schema validator, canonicalizer, attestation verifier, signing service, key management system, build platform, SBOM pipeline or policy engine. It does not validate any IThink source/build artifact or assign a maturity level. All adoption decisions remain subject to AL-083 owner review.
