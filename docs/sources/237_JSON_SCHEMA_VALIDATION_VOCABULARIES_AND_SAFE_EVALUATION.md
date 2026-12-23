# Research 237 — JSON Schema Validation Vocabularies and Safe Evaluation

**Date:** 2026-12-23  
**Supports:** AL083-SW-VALIDATOR-001 and AL083-SW-DATA-001  
**Evidence type:** primary specifications  
**Purpose:** specify correct validator behavior for Draft 2020-12 vocabularies, format semantics, composition and unevaluated-property closure.  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Sources

### R237-01 — JSON Schema Specification Overview

- Publisher: JSON Schema project.
- URL: https://json-schema.org/specification
- Current published dialect shown by the project: Draft 2020-12.
- Relevance: the specification is divided into Core and Validation, with separate meta-schemas and vocabulary definitions.
- Design use: pin a dialect URI and validate schema documents against the corresponding meta-schema before validating instances.
- Limitation: dialect pinning alone does not ensure an implementation supports every required vocabulary or behaves consistently.

### R237-02 — JSON Schema Draft 2020-12 Core

- Publisher: JSON Schema project.
- URL: https://json-schema.org/draft/2020-12/json-schema-core
- Relevant section: Unevaluated Locations / unevaluatedProperties.
- Relevance: unevaluatedProperties depends on annotations from properties, patternProperties, additionalProperties and adjacent in-place applicators. It is not equivalent to a simplistic per-object additionalProperties check when schemas compose through allOf/anyOf/oneOf.
- Design use: the AL083-SW composed RecordHeader + record-specific schemas use unevaluatedProperties closure. A conforming validator must implement annotation collection and evaluation semantics correctly.
- Limitation: schema composition correctness does not establish semantic record relationships or authorization.

### R237-03 — JSON Schema Draft 2020-12 Validation

- Publisher: JSON Schema project.
- URL: https://json-schema.org/draft/2020-12/json-schema-validation
- Relevant sections: Validation vocabulary and format vocabularies.
- Relevance:
  - Format-Annotation is required by the default dialect and records format metadata.
  - Format-Assertion is an optional vocabulary for custom dialects.
  - Under Format-Annotation, implementations may optionally attempt assertion-like checks, but this behavior must be configurable and documented; it is not equivalent to declaring the assertion vocabulary.
  - An implementation claiming Format-Assertion support must implement the specified formats and refuse schemas it cannot fully support.
- Design use: AL083-SW validator receipts must state the actual format vocabulary and validator configuration. If only annotation is active, required syntax checks must be implemented as explicit semantic checks.
- Limitation: format validation is syntactic; it does not prove that a URI resolves, a timestamp is trusted, a principal exists or an external resource is authorized.

### R237-04 — JSON Schema 2020-12 Release Notes

- Publisher: JSON Schema project.
- URL: https://json-schema.org/draft/2020-12/release-notes
- Relevance: documents the separation of Format-Annotation and Format-Assertion vocabularies and the movement of unevaluated keywords into their own vocabulary.
- Design use: avoid treating format as universally asserting validity, and verify support for unevaluated vocabulary explicitly.
- Limitation: release notes explain dialect behavior; they do not certify a particular validator implementation.

## 2. Findings

1. A schema must identify its dialect explicitly; a validator must not guess based on keywords.
2. Schema meta-validation and instance validation are different operations and both need recorded outcomes.
3. Schema composition with allOf and unevaluatedProperties requires correct annotation propagation; simplistic local-property closure can reject valid shared header fields or accidentally accept undeclared fields.
4. Format behavior is vocabulary-dependent. An implementation cannot report date-time/URI assertion merely because it saw a format keyword.
5. The validator must record dialect URI, meta-schema digest, vocabulary support, implementation/version and configuration.
6. Unsupported required vocabulary is a processing failure, not a warning that may be ignored.
7. A valid format string does not prove external resource existence, trusted time, identity authentication or permission.
8. Structural validation must be followed by application-level semantic checks for record parentage, reference resolution, digests, ancestry, scope, authority, freshness and state transitions.
9. Network-based arbitrary schema reference resolution creates an unbounded trust and availability dependency; schemas and referenced resources must be pinned and locally verified.
10. Validation output must retain instance location, schema location, keyword and structured result so the explanation can be reproduced.

## 3. Consequences for AL083-SW

- Pin JSON Schema Draft 2020-12 in the schema and validator request.
- Meta-validate the schema artifact against the exact Draft 2020-12 meta-schema before instance validation.
- Pin meta-schema and all external schema resources by digest.
- Disable arbitrary network $ref resolution.
- Verify implementation support for Core, Applicator, Validation, Unevaluated and Format vocabularies used by the schema.
- Explicitly state whether format is annotation-only or assertion.
- If the schema retains default Format-Annotation, add semantic validators for the formats required by AL083-SW and report their results independently.
- Verify allOf/unevaluatedProperties behavior with fixtures that combine RecordHeader and record-specific properties.
- Treat validator uncertainty or unsupported vocabulary as BLOCKED/UNKNOWN.
- Do not claim schema conformance until meta-validation and official dialect test coverage have actually been executed and independently reviewed.

## 4. Research limitations

No validator library was selected. No schema meta-validation, official test suite, instance validation, runtime integration or performance measurement was executed. Research 237 specifies expected behavior only; it does not establish that the current AL083-SW schema or any implementation conforms.
