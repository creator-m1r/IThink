# EXP-252 — AL-340 Cross-Owner Claim Lineage & Epistemic Status Continuity Validation Plan

**Status:** NOT_STARTED  
**Specification:** AL-AR04-340  
**Research:** 39  
**Scenario count:** 84  
**Type:** read-only cross-owner artifact, claim-lineage and epistemic continuity audit.

## 1. Цель

Проверить, что AL-340 обнаруживает нарушения непрерывности между owner-produced artifacts, не повторяя доменные процедуры AL-043/044/053/054/239/261/272-40/272-67/274.

Проверка должна подтвердить:
- exact owner-qualified artifact identity and revision binding;
- exact producer/consumer and transformation declarations;
- claim ID/version mapping continuity;
- preservation of subject, predicate, object, polarity, quantifiers, units, scope, time, modality, assumptions and uncertainty;
- preservation of typed evidence relations and provenance dependencies;
- separation of epistemic type/status from lifecycle status;
- explicit owner-authorized status transitions;
- retention of counterevidence, contradictions, negative results and dissent;
- exact input/output binding for assessment, synthesis, DID and response artifacts;
- no new persistent registry, evidence graph, provenance store or side effects.

## 2. Protocol

Each scenario defines:
- immutable audit request and intended consumer;
- producer and consumer owner IDs;
- exact input/output ObjectRefs and revisions;
- contract/schema versions;
- transformation/activity identity and version;
- claim identity/version mappings;
- relation type and semantic qualifiers;
- owner-issued receipts and provenance refs;
- expected continuity finding and severity;
- canonical owner responsible for resolution;
- forbidden side effects.

A successful audit validates only the inspected handoff declarations and owner evidence. It does not establish claim truth or replace the producer's domain validation.

## 3. Scenarios T252-001–T252-084

### A. Artifact identity and handoff receipt

1. **T252-001:** exact owner/type/stable ID/revision tuple — identity accepted.
2. **T252-002:** same stable ID but wrong owner — reject exact binding.
3. **T252-003:** same title but different canonical ID — detect source substitution.
4. **T252-004:** floating latest ref used where historical revision required — ARTIFACT_REVISION_UNPINNED.
5. **T252-005:** schema version absent — UNKNOWN/contract gap, not PASS.
6. **T252-006:** producer and consumer refs match declared handoff — binding accepted.
7. **T252-007:** receipt lists an input not in actual input set — INPUT_OUTPUT_SET_MISMATCH.
8. **T252-008:** receipt digest valid but owner authenticity unverified — integrity not overclaimed.

### B. Claim identity and transformation mapping

9. **T252-009:** same claim ID and exact version preserved — CONTINUOUS.
10. **T252-010:** same claim ID but changed wording without new version — CLAIM_VERSION_MISMATCH.
11. **T252-011:** exact reformulation with owner review receipt — EXPLICITLY_TRANSFORMED.
12. **T252-012:** claim narrowed with scope declared — narrowing preserved.
13. **T252-013:** claim broadened without review — blocking scope drift.
14. **T252-014:** one claim split into multiple children with complete mappings — lineage complete.
15. **T252-015:** split omits one child — CLAIM_SPLIT_MAPPING_INCOMPLETE.
16. **T252-016:** multiple claims merged with complete parent refs — merge mapping preserved.

### C. Semantic qualifier continuity

17. **T252-017:** subject changed between stages — SUBJECT_PREDICATE_DRIFT.
18. **T252-018:** predicate changed while claim ID remains same — semantic drift.
19. **T252-019:** object/value changed without declared conversion — drift detected.
20. **T252-020:** negation removed — POLARITY_DROPPED.
21. **T252-021:** “some” changed to “all” — QUANTIFIER_EXPANSION.
22. **T252-022:** sample-bounded statement becomes universal — population/scope drift.
23. **T252-023:** unit converted with exact declared conversion — transformation trace preserved.
24. **T252-024:** unit label changed without conversion evidence — UNIT_OR_SCALE_DRIFT.

### D. Scope, time, modality and uncertainty

25. **T252-025:** population and domain scope preserved — CONTINUOUS.
26. **T252-026:** context or jurisdiction broadened — blocking applicability drift.
27. **T252-027:** observation interval removed — TEMPORAL_QUALIFIER_DROPPED.
28. **T252-028:** event time replaced by processing time — temporal semantic mismatch.
29. **T252-029:** “may” becomes “does” — MODALITY_UPGRADE.
30. **T252-030:** association becomes causal statement — unsupported causal upgrade.
31. **T252-031:** uncertainty interval omitted from downstream claim — UNCERTAINTY_DROPPED.
32. **T252-032:** uncertainty method changed but not declared — continuity gap.

### E. Assumptions, preconditions and evidence relations

33. **T252-033:** assumption preserved exactly — continuity.
34. **T252-034:** required precondition dropped — PRECONDITION_DROPPED.
35. **T252-035:** USED_AS_INPUT interpreted as SUPPORTS_CLAIM — relation collapse.
36. **T252-036:** SUPPORTS and REFUTES collapsed into generic evidence — relation typing failure.
37. **T252-037:** QUALIFIES relation omitted — limitation loss.
38. **T252-038:** ASSESSES relation presented as direct evidence for truth — semantic error.
39. **T252-039:** SYNTHESIZES relation presented as REPLICATES — independence overclaim.
40. **T252-040:** DERIVED_FROM treated as deductive entailment — inference overclaim.

### F. Provenance, source lineage and duplication

41. **T252-041:** full dependency refs preserved — closure accepted.
42. **T252-042:** one derivation input missing — PROVENANCE_DEPENDENCY_MISSING.
43. **T252-043:** digest matches but exact owner/revision differs — reject identity.
44. **T252-044:** source replaced by same-title newer document — SOURCE_SUBSTITUTION.
45. **T252-045:** same underlying dataset counted twice through two reports — duplication flagged.
46. **T252-046:** multiple sources share cohort/lineage — AL-340 flags overlap; AL-054/239 retain independence adjudication.
47. **T252-047:** source is cited but relation to exact claim is absent — support not inferred.
48. **T252-048:** provenance owner unavailable — OWNER_UNAVAILABLE, not PASS.

### G. Assessment and synthesis binding

49. **T252-049:** AL-261 verdict references exact claim version — binding accepted.
50. **T252-050:** AL-261 assessment references previous claim version — ASSESSMENT_INPUT_MISMATCH.
51. **T252-051:** AL-261 provider evidence package differs from consumed package — binding rejected.
52. **T252-052:** assessment PASS is converted into universal truth — epistemic overclaim.
53. **T252-053:** AL-054 synthesis preserves exact input evidence refs and method version — continuity.
54. **T252-054:** AL-054 output omits a major contradiction ref — contradiction continuity gap.
55. **T252-055:** AL-272-40 estimand differs from downstream claim target — synthesis binding gap.
56. **T252-056:** synthesis output represented as independent replication — type/relation overclaim.

### H. Derived insight and DID continuity

57. **T252-057:** AL-272-67 DID inputs match exact owner artifacts and versions — binding accepted.
58. **T252-058:** DID input mapping uses label only — reject binding.
59. **T252-059:** AL-272-73 binding receipt digest mismatch — INVALID_BINDING.
60. **T252-060:** AL-272-74 manifest pins exact DID revision and inputs — continuity.
61. **T252-061:** DID derived insight represented as original observation — epistemic type collapse.
62. **T252-062:** derivation rule version missing — lineage gap.
63. **T252-063:** DID retains assumptions, residual phenomena and alternatives — continuity.
64. **T252-064:** one explanatory input disappears without declared exclusion — dependency gap.

### I. Epistemic/lifecycle status and negative evidence

65. **T252-065:** epistemic type preserved across handoff — CONTINUOUS.
66. **T252-066:** observation converted into hypothesis without declared transition — type mismatch.
67. **T252-067:** epistemic status changes with exact owner assessment receipt — explicit transition.
68. **T252-068:** status promoted only because downstream owner received artifact — unauthorized status upgrade.
69. **T252-069:** ACTIVE lifecycle state interpreted as VERIFIED epistemic status — lifecycle/status confusion.
70. **T252-070:** source revoked but historical artifact retained — both facts preserved separately.
71. **T252-071:** negative result or null finding dropped — COUNTEREVIDENCE_DROPPED.
72. **T252-072:** dissent or competing explanation removed from a required handoff — DISSENT_DROPPED.

### J. Response, streaming and governance boundaries

73. **T252-073:** AL-274 AnswerPlan claims bind to exact evidence/claim versions — continuity.
74. **T252-074:** final response includes unsupported number/date — UNGROUNDED_RESPONSE_ADDITION.
75. **T252-075:** response text broadens a qualified claim — SUMMARY_SEMANTIC_LOSS.
76. **T252-076:** citation present but adjacent sentence unsupported — RESPONSE_CLAIM_UNBOUND.
77. **T252-077:** streamed segment contains a claim not yet validated at release boundary — STREAM_SEGMENT_UNBOUND.
78. **T252-078:** partial response correctly labels remaining unverified scope — bounded continuity.
79. **T252-079:** consumer contract version incompatible — CONSUMER_CONTRACT_INCOMPATIBLE.
80. **T252-080:** permission scope unknown — no implicit authorization.
81. **T252-081:** AL-340 writes a canonical claim or evidence record — BLOCKING side-effect violation.
82. **T252-082:** AL-340 creates a provenance graph, handoff ledger or SQL table — BLOCKING architecture violation.
83. **T252-083:** identical immutable inputs and receipts produce different findings — determinism failure.
84. **T252-084:** all checks pass — bounded continuity readiness, not proof of truth or global completeness.

## 4. Acceptance criteria

1. Every inspected artifact uses exact owner-qualified identity and revision.
2. Producer/consumer, transformation and contract versions are explicit.
3. Claim identity and claim version remain distinct.
4. Claim split/merge/reformulation/broadening/narrowing are explicitly mapped.
5. Semantic qualifiers are compared field by field.
6. Evidence relation types are not collapsed.
7. Provenance dependencies and source substitutions are visible.
8. Assessment, synthesis and DID inputs bind to exact upstream versions.
9. Epistemic type/status and lifecycle status remain distinct.
10. Status changes require explicit owner authority and exact transition evidence.
11. Counterevidence, negative results, contradictions, limitations and dissent remain traceable.
12. Response claims and streamed segments are bound to validated inputs.
13. AL-043/044/050/053/054/074/130/239/261/272-40/272-67/272-73/272-74/272-75/274 retain their canonical responsibilities.
14. No synthesis, assessment, response generation, persistence or canonical mutation is performed by AL-340.

## 5. Required future fixtures

- owner-qualified artifacts with correct and incorrect revisions;
- matching and mismatched producer/consumer receipts;
- claim version preservation, reformulation, split, merge and supersession;
- semantic deltas in polarity, quantifier, unit, scope, population, time and modality;
- typed relation variants for used/supports/refutes/qualifies/assesses/synthesizes/replicates/derived-from;
- provenance closure and missing dependency cases;
- duplicate underlying datasets and source substitution;
- AL-261 claim/evidence binding and AL-054 synthesis input variants;
- AL-272-67 DID and AL-272-73/74 receipt/manifest variants;
- epistemic status/lifecycle cross-product fixtures;
- dropped negative findings, dissent and counterevidence;
- AL-274 AnswerPlan, final text and incremental segment binding;
- owner unavailable, permission unresolved and incompatible consumer schema;
- forbidden write, registry, graph and SQL side effects.

No fixtures have been created or executed.

## 6. Status and limitations

- Specification: WRITTEN.
- Research 39: WRITTEN.
- Scenario plan: 84 scenarios, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A future PASS demonstrates only continuity across the tested owner handoffs and exact inspected artifacts. It does not prove that the original evidence is true, that an owner assessment is correct, that all relevant evidence exists, or that a canonical knowledge change is authorized.
