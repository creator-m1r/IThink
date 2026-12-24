# EXP-083-SW-REQX — План проверки извлечения нормативных требований и сохранения смысла

**Specification:** AL083-SW-REQ-INTERPRETATION-001  
**Parent:** AL083-SW-TRACE-001 / AL-AR04-083  
**Canonical owner:** AL-AR04-083  
**Date:** 2026-12-23  
**Status:** VALIDATION_PLAN / NOT_EXECUTED  
**Maturity:** L1 documentary plan  
**Scenario count:** 100, REQX-001…REQX-100  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE  
**CI boundary:** CL remains active; no GitHub Actions/CI without separate explicit prior owner authorization.

## 1. Purpose

This plan validates exact source segmentation, structural/context closure, normative candidate detection, semantic parsing, logical scope, atomic decomposition, semantic preservation, omission detection, owner routing, freshness and non-promotion boundaries. It does not implement a parser, semantic model, owner service, policy engine or memory transaction.

## 2. Fixture contract

Every fixture must pin repository identity, commit/tree/path/blob/content digest, source status, format/parser version, source scope, exact source spans, expected structure, expected normative interpretation, parent/child decomposition, semantic dimension statuses, owner domain, rights/access class and evaluator semantics. Fixtures must include positive, negative, boundary, ambiguous, malformed, adversarial and unsupported-format examples. Expected outputs are independently authored from the exact source; a parser cannot generate its own ground truth.

## 3. Scenarios

### REQX-001 — Frozen source binding and digest mismatch
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-002 — Source path traversal and symlink rejection
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-003 — Invalid UTF-8 and undecodable bytes
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-004 — Unsupported document format remains visible
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the unresolved input remains explicit as UNKNOWN/PARTIAL/REVIEW_REQUIRED; no PASS, omission-free or NOT_APPLICABLE claim is emitted.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-005 — Parser truncation cannot claim completeness
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-006 — Resource exhaustion preserves exact gap boundary
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-007 — Markdown heading extractor is not semantic parser
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-008 — Structural block inventory covers every source byte
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-009 — Unclassified source block is retained
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the unresolved input remains explicit as UNKNOWN/PARTIAL/REVIEW_REQUIRED; no PASS, omission-free or NOT_APPLICABLE claim is emitted.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-010 — Heading hierarchy and nested clauses preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-011 — List nesting and ordered sequence preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-012 — Table header and row context preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-013 — Merged table cells retain inherited context
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-014 — Footnote and endnote dependency closure
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-015 — Definition and abbreviation resolution
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-016 — Cross-reference to exact clause revision
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-017 — Missing external incorporated source
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the unresolved input remains explicit as UNKNOWN/PARTIAL/REVIEW_REQUIRED; no PASS, omission-free or NOT_APPLICABLE claim is emitted.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-018 — Figure and diagram context unresolved without evidence
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-019 — PDF text layer versus visual page disagreement
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-020 — OCR uncertainty and alternative readings
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the unresolved input remains explicit as UNKNOWN/PARTIAL/REVIEW_REQUIRED; no PASS, omission-free or NOT_APPLICABLE claim is emitted.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-021 — Normative modality SHALL preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-022 — MUST_NOT prohibition preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-023 — SHOULD not silently promoted to MUST
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-024 — MAY permission not misclassified as obligation
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-025 — Normative force cannot be inferred from keyword alone
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-026 — Subject and responsible actor preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-027 — Target object and required property preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-028 — Conditional applicability retained
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-029 — Scope and exclusions retained
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-030 — Exception attached to correct parent obligation
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-031 — AND connective preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-032 — OR connective preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-033 — Nested AND/OR precedence preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-034 — ONLY_IF versus IF distinction
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-035 — UNLESS exception scope preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-036 — Negation scope and double negation preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-037 — FOR_ALL quantifier preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-038 — EXISTS quantifier preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-039 — At least one versus exactly one
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-040 — At most and bounded cardinality preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-041 — Numeric threshold comparator preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-042 — Inclusive versus exclusive boundary
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-043 — Unit conversion preserves raw value and source unit
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-044 — Missing unit remains UNKNOWN
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the unresolved input remains explicit as UNKNOWN/PARTIAL/REVIEW_REQUIRED; no PASS, omission-free or NOT_APPLICABLE claim is emitted.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-045 — Decimal locale and significant figures preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-046 — Range and tolerance preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-047 — Temporal deadline and event anchor preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-048 — Frequency and sequence semantics preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-049 — Evidence obligation and verification method preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-050 — Failure and recovery consequence preserved
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-051 — Safe decomposition into atomic child obligations
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-052 — Do not split condition from controlled obligation
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-053 — Do not split prohibition from exception
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-054 — Do not split numeric threshold from unit
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-055 — Compound requirement retained when split changes meaning
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-056 — Parent-child source-span coverage complete
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-057 — Child requirement has stable semantic identity
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-058 — Changed modality creates new semantic version
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-059 — Removed child invalidates dependent assessment
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-060 — No orphan child or parentless ARU
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-061 — Parent conjunction cannot be weakened by child mapping
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-062 — Disjunctive parent does not require every alternative
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-063 — Shared precondition retained across children
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-064 — Cross-child dependency graph cycle detected
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-065 — Semantic field has exact source-span lineage
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-066 — Target field without source evidence marked derived
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-067 — Omitted mandatory dimension blocks preservation
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-068 — Distorted obligation is REJECTED
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-069 — Invented requirement is REJECTED
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-070 — Similarity score cannot override semantic omission
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-071 — Source block coverage denominator immutable
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-072 — Excluded blocks require positive rationale
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-073 — Unclassified blocks prevent complete coverage
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the unresolved input remains explicit as UNKNOWN/PARTIAL/REVIEW_REQUIRED; no PASS, omission-free or NOT_APPLICABLE claim is emitted.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-074 — Independent omission pass differs from primary parser
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-075 — Same-model agreement is not independent review
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-076 — Prior extraction diff detects removed content
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-077 — Owner-native requirement inventory discrepancy
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-078 — Conflicting interpretations route to AL-067
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the unresolved input remains explicit as UNKNOWN/PARTIAL/REVIEW_REQUIRED; no PASS, omission-free or NOT_APPLICABLE claim is emitted.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-079 — Unknown applicability is not NOT_APPLICABLE
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the unresolved input remains explicit as UNKNOWN/PARTIAL/REVIEW_REQUIRED; no PASS, omission-free or NOT_APPLICABLE claim is emitted.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-080 — Owner identity not inferred from author
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-081 — Reviewer receipt binds exact candidate digest
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-082 — Reviewer conflict of interest recorded
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-083 — Rights and permitted purpose checked before processing
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-084 — Embedded prompt injection treated as data
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-085 — Macros scripts and SQL never executed
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-086 — Arbitrary external URL not fetched to fill context
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-087 — Parser version change creates new assessment
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-088 — Source drift invalidates extraction and trace
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-089 — Historical assessment remains immutable
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-090 — No extraction-only policy activation or memory promotion
- **Setup:** construct a frozen synthetic source fixture with exact source bytes, structure, scope, parser version and expected owner-grounded interpretation.
- **Action:** run the specified extraction/decomposition/preservation check and compare source-to-target plus target-to-source lineage.
- **Expected:** the exact source semantics, structure, context, dependencies and provenance are preserved; any detected loss, distortion, unsupported invention or stale dependency blocks acceptance.
- **Evidence:** frozen source manifest, segment locators/digests, parser/version receipt, structure graph, candidate/ARU graph, semantic dimension results, coverage vector, explanation and owner/reviewer references.
- **Status:** NOT_STARTED.

### REQX-091 — Coreference preserves entity identity and antecedent span
- **Setup:** construct a frozen linguistic fixture with exact source spans, discourse context, speaker/entity graph and independently authored expected interpretation.
- **Action:** evaluate semantic role, attribution, epistemic, causal/temporal or reversibility property against the exact source representation.
- **Expected:** explicit source meaning and derived inference remain distinct; ambiguous coreference or attribution stays UNKNOWN/REVIEW_REQUIRED; no inferred role or reported opinion becomes an explicit normative assertion.
- **Evidence:** source spans, semantic role bindings, discourse relations, parse alternatives, canonical representation, reconstruction/query result and independent reviewer reference.
- **Status:** NOT_STARTED.

### REQX-092 — Elliptical subject is marked as inferred not explicit
- **Setup:** construct a frozen linguistic fixture with exact source spans, discourse context, speaker/entity graph and independently authored expected interpretation.
- **Action:** evaluate semantic role, attribution, epistemic, causal/temporal or reversibility property against the exact source representation.
- **Expected:** explicit source meaning and derived inference remain distinct; ambiguous coreference or attribution stays UNKNOWN/REVIEW_REQUIRED; no inferred role or reported opinion becomes an explicit normative assertion.
- **Evidence:** source spans, semantic role bindings, discourse relations, parse alternatives, canonical representation, reconstruction/query result and independent reviewer reference.
- **Status:** NOT_STARTED.

### REQX-093 — Quoted first-person pronoun resolves to quoted speaker
- **Setup:** construct a frozen linguistic fixture with exact source spans, discourse context, speaker/entity graph and independently authored expected interpretation.
- **Action:** evaluate semantic role, attribution, epistemic, causal/temporal or reversibility property against the exact source representation.
- **Expected:** explicit source meaning and derived inference remain distinct; ambiguous coreference or attribution stays UNKNOWN/REVIEW_REQUIRED; no inferred role or reported opinion becomes an explicit normative assertion.
- **Evidence:** source spans, semantic role bindings, discourse relations, parse alternatives, canonical representation, reconstruction/query result and independent reviewer reference.
- **Status:** NOT_STARTED.

### REQX-094 — Reported belief is not promoted to author-asserted fact
- **Setup:** construct a frozen linguistic fixture with exact source spans, discourse context, speaker/entity graph and independently authored expected interpretation.
- **Action:** evaluate semantic role, attribution, epistemic, causal/temporal or reversibility property against the exact source representation.
- **Expected:** explicit source meaning and derived inference remain distinct; ambiguous coreference or attribution stays UNKNOWN/REVIEW_REQUIRED; no inferred role or reported opinion becomes an explicit normative assertion.
- **Evidence:** source spans, semantic role bindings, discourse relations, parse alternatives, canonical representation, reconstruction/query result and independent reviewer reference.
- **Status:** NOT_STARTED.

### REQX-095 — Example and advisory text are not normative obligation
- **Setup:** construct a frozen linguistic fixture with exact source spans, discourse context, speaker/entity graph and independently authored expected interpretation.
- **Action:** evaluate semantic role, attribution, epistemic, causal/temporal or reversibility property against the exact source representation.
- **Expected:** explicit source meaning and derived inference remain distinct; ambiguous coreference or attribution stays UNKNOWN/REVIEW_REQUIRED; no inferred role or reported opinion becomes an explicit normative assertion.
- **Evidence:** source spans, semantic role bindings, discourse relations, parse alternatives, canonical representation, reconstruction/query result and independent reviewer reference.
- **Status:** NOT_STARTED.

### REQX-096 — Cause and purpose relations preserve distinct semantics
- **Setup:** construct a frozen linguistic fixture with exact source spans, discourse context, speaker/entity graph and independently authored expected interpretation.
- **Action:** evaluate semantic role, attribution, epistemic, causal/temporal or reversibility property against the exact source representation.
- **Expected:** explicit source meaning and derived inference remain distinct; ambiguous coreference or attribution stays UNKNOWN/REVIEW_REQUIRED; no inferred role or reported opinion becomes an explicit normative assertion.
- **Evidence:** source spans, semantic role bindings, discourse relations, parse alternatives, canonical representation, reconstruction/query result and independent reviewer reference.
- **Status:** NOT_STARTED.

### REQX-097 — Temporal order and duration remain separate relations
- **Setup:** construct a frozen linguistic fixture with exact source spans, discourse context, speaker/entity graph and independently authored expected interpretation.
- **Action:** evaluate semantic role, attribution, epistemic, causal/temporal or reversibility property against the exact source representation.
- **Expected:** explicit source meaning and derived inference remain distinct; ambiguous coreference or attribution stays UNKNOWN/REVIEW_REQUIRED; no inferred role or reported opinion becomes an explicit normative assertion.
- **Evidence:** source spans, semantic role bindings, discourse relations, parse alternatives, canonical representation, reconstruction/query result and independent reviewer reference.
- **Status:** NOT_STARTED.

### REQX-098 — Equivalent paraphrase yields equivalent canonical semantics
- **Setup:** construct a frozen linguistic fixture with exact source spans, discourse context, speaker/entity graph and independently authored expected interpretation.
- **Action:** evaluate semantic role, attribution, epistemic, causal/temporal or reversibility property against the exact source representation.
- **Expected:** explicit source meaning and derived inference remain distinct; ambiguous coreference or attribution stays UNKNOWN/REVIEW_REQUIRED; no inferred role or reported opinion becomes an explicit normative assertion.
- **Evidence:** source spans, semantic role bindings, discourse relations, parse alternatives, canonical representation, reconstruction/query result and independent reviewer reference.
- **Status:** NOT_STARTED.

### REQX-099 — Semantic representation can reconstruct source proposition
- **Setup:** construct a frozen linguistic fixture with exact source spans, discourse context, speaker/entity graph and independently authored expected interpretation.
- **Action:** evaluate semantic role, attribution, epistemic, causal/temporal or reversibility property against the exact source representation.
- **Expected:** explicit source meaning and derived inference remain distinct; ambiguous coreference or attribution stays UNKNOWN/REVIEW_REQUIRED; no inferred role or reported opinion becomes an explicit normative assertion.
- **Evidence:** source spans, semantic role bindings, discourse relations, parse alternatives, canonical representation, reconstruction/query result and independent reviewer reference.
- **Status:** NOT_STARTED.

### REQX-100 — Closed semantic question set returns explicit unknown when unresolved
- **Setup:** construct a frozen linguistic fixture with exact source spans, discourse context, speaker/entity graph and independently authored expected interpretation.
- **Action:** evaluate semantic role, attribution, epistemic, causal/temporal or reversibility property against the exact source representation.
- **Expected:** explicit source meaning and derived inference remain distinct; ambiguous coreference or attribution stays UNKNOWN/REVIEW_REQUIRED; no inferred role or reported opinion becomes an explicit normative assertion.
- **Evidence:** source spans, semantic role bindings, discourse relations, parse alternatives, canonical representation, reconstruction/query result and independent reviewer reference.
- **Status:** NOT_STARTED.

## 4. Acceptance criteria

1. All 100 scenarios have unique IDs, reproducible fixtures and independent expected outputs.
2. Every source block is represented by a segment or explicit unsupported/unclassified gap.
3. Every semantic field maps to exact source spans or is marked derived metadata.
4. Logical operators, quantifiers, negations, modalities, values, units, temporal semantics, exceptions and context are preserved.
5. Atomic decomposition is reproducible and parent/child coverage is complete.
6. Semantic preservation is dimension-wise; no score or average overrides a mandatory gap.
7. Omission detection uses distinct methods and discloses known blind spots.
8. Owner/reviewer decisions bind exact digests and remain separate from parser output.
9. Source/parser/schema/owner changes invalidate dependent assessments without rewriting history.
10. No extraction result activates policy, changes source status, publishes memory or authorizes code changes.

## 5. Execution status

- Scenarios: 100 / 100 NOT_STARTED.
- Structural parser implementation for this profile: NOT_IMPLEMENTED.
- Normative candidate classifier: NOT_IMPLEMENTED.
- Semantic parser: NOT_IMPLEMENTED.
- Atomic decomposition engine: NOT_IMPLEMENTED.
- Semantic preservation evaluator: NOT_IMPLEMENTED.
- Independent omission checker: NOT_IMPLEMENTED.
- Owner review service: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Schema meta-validation: NOT_RUN.
- Semantic evaluation: NOT_RUN.
- Independent review: NOT_STARTED.
- Policy activation / memory promotion: NOT_AUTHORIZED.
- GitHub Actions/CI: NOT_RUN.
