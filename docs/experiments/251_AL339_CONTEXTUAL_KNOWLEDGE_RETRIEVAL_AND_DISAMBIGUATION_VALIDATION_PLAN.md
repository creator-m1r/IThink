# EXP-251 — AL-339 Contextual Knowledge Retrieval, Semantic Disambiguation & Reconstruction Integrity Validation Plan

**Status:** NOT_STARTED  
**Specification:** AL-AR04-339  
**Research:** 38  
**Scenario count:** 84  
**Type:** read-only cross-owner retrieval integrity and routing audit.

## 1. Цель

Проверить, способен ли AL-339 обеспечить корректное использование уже существующих источников знаний без:
- создания второй памяти, retrieval engine, entity registry, ontology, search index or provenance graph;
- отождествления semantic similarity с identity;
- принудительного выбора единственного кандидата при неоднозначности;
- потери пользовательских ограничений, отрицаний, дат, единиц и version pins;
- применения stale, superseded or incompatible knowledge;
- сокрытия provenance, contradictions, dissent or reconstruction gaps;
- превращения reconstructed fragment в canonical record;
- выдачи ranking score за calibrated probability;
- самостоятельной записи в World Model, memory, entity registry or SQL.

## 2. Протокол проверки

Каждый scenario задаёт:
- immutable original request and caller/consumer refs;
- normalized intent frame and explicit constraints;
- candidate retrieval receipts and canonical IDs/versions;
- local/global context refs and reliability classes;
- semantic identity/alias/concept evidence;
- temporal/version/applicability and permission results;
- provenance and source-support refs;
- reconstruction dependencies and missing premises;
- expected resolution/ambiguity/abstention status;
- canonical owner routing;
- forbidden side-effect assertions.

Ожидаемые решения должны быть независимо adjudicated. Нельзя считать совпадение формулировки, embedding similarity или highest rank достаточным подтверждением canonical identity.

## 3. Сценарии T251-001–T251-084

### A. Request identity and intent preservation

1. **T251-001:** raw request and normalized intent both retained — exact original preserved.
2. **T251-002:** negation present in request — negation survives normalization.
3. **T251-003:** explicit exclusion present — excluded candidate is not silently reintroduced.
4. **T251-004:** unit/date/version number in query — exact value and semantics preserved.
5. **T251-005:** quantifier such as all/any/only — quantifier retained.
6. **T251-006:** user asks for concept rather than entity — target type not forced to entity.
7. **T251-007:** request asks compare rather than apply — operation retained.
8. **T251-008:** normalization changes semantic scope — QUERY_CONTEXT_DRIFT raised.

### B. Entity ambiguity and alias resolution

9. **T251-009:** same name belongs to two canonical entities — AMBIGUOUS_ENTITY.
10. **T251-010:** exact canonical ID provided — resolve exact ID only after owner validation.
11. **T251-011:** exact owner-confirmed alias — RESOLVED_OWNER_ALIAS.
12. **T251-012:** unconfirmed alias resembles canonical label — do not resolve.
13. **T251-013:** transliteration variant with owner-confirmed mapping — alias evidence preserved.
14. **T251-014:** translation/synonym candidate without canonical mapping — candidate only.
15. **T251-015:** two different entities share one alias string — preserve collision and ambiguity.
16. **T251-016:** mention has no canonical ID and no sufficient context — unresolved, no synthetic ID.

### C. Candidate generation versus resolution

17. **T251-017:** lexical match only — CANDIDATE, not resolved.
18. **T251-018:** semantic similarity ranks candidate first — no automatic identity.
19. **T251-019:** multiple plausible candidates have close evidence — preserve candidate set.
20. **T251-020:** one candidate top-ranked but lacks source provenance — no authoritative resolution.
21. **T251-021:** candidate generated from relation context — match basis identified as relational.
22. **T251-022:** candidate generated from temporal context — temporal evidence remains separate.
23. **T251-023:** candidate generated from version match — exact version pin verified.
24. **T251-024:** search owner unavailable — SEARCH_UNAVAILABLE, not NO_MATCH.

### D. Local and global context

25. **T251-025:** local surrounding terms uniquely identify candidate — local evidence recorded.
26. **T251-026:** local context ambiguous but global relation context helps — global evidence separately recorded.
27. **T251-027:** global coherence conflicts with explicit user constraint — explicit constraint prevails.
28. **T251-028:** global context is stale — stale context cannot force resolution.
29. **T251-029:** inferred context is used as hard identity evidence — blocking failure.
30. **T251-030:** user-explicit context and canonical owner evidence agree — contextual support recorded.
31. **T251-031:** two candidate interpretations each coherent under different contexts — preserve both.
32. **T251-032:** joint disambiguation would require rewriting canonical relation — reject side effect.

### E. Conceptual boundaries

33. **T251-033:** two labels map to same canonical concept — SAME_CANONICAL_ENTITY/concept status from owner.
34. **T251-034:** terms are related but canonical types differ — RELATED_BUT_DISTINCT.
35. **T251-035:** one concept broader than another — preserve broader/narrower relation.
36. **T251-036:** concepts overlap but are not equivalent — OVERLAPPING_SCOPE.
37. **T251-037:** meaning changes by domain — CONTEXT_DEPENDENT_MEANING.
38. **T251-038:** concept owner has unresolved conflict — preserve unresolved state.
39. **T251-039:** similar embeddings suggest merging — reject merge inference.
40. **T251-040:** concept diagnosis available from AL-201 — consume finding, do not duplicate diagnosis.

### F. Temporal validity, versions and applicability

41. **T251-041:** candidate is current within exact validity interval — bounded applicability.
42. **T251-042:** candidate is expired/stale — STALE.
43. **T251-043:** candidate superseded by newer version — SUPERSEDED, history retained.
44. **T251-044:** candidate marked deprecated — DEPRECATED.
45. **T251-045:** current version label but dependency vector incompatible — VERSION_INCOMPATIBLE.
46. **T251-046:** required precondition absent — PRECONDITIONS_UNMET.
47. **T251-047:** correct identity but wrong domain/operating envelope — OUT_OF_SCOPE.
48. **T251-048:** permission scope does not allow access/use — PERMISSION_DENIED.

### G. Provenance and source authority

49. **T251-049:** canonical candidate has complete provenance chain — provenance linked.
50. **T251-050:** candidate snippet lacks source ID — PROVENANCE_INSUFFICIENT.
51. **T251-051:** authoritative source does not support exact claim — source authority not substituted for claim support.
52. **T251-052:** secondary summary cites a primary source — both source roles preserved.
53. **T251-053:** two sources conflict — contradiction set retained.
54. **T251-054:** source version differs from candidate version — mismatch visible.
55. **T251-055:** provenance is missing for one reconstruction fragment — reconstruction gap remains.
56. **T251-056:** citation exists but source was not inspected by owner — do not claim independent verification.

### H. Search scope, omissions and ranking bias

57. **T251-057:** search has explicit scope and returns no candidate — NO_MATCH_WITHIN_DECLARED_SCOPE.
58. **T251-058:** search filters exclude relevant domain — omission/scope limitation detected.
59. **T251-059:** search was never run — NOT_SEARCHED.
60. **T251-060:** retrieval index is unavailable — SEARCH_UNAVAILABLE.
61. **T251-061:** frequently accessed item ranks first despite poor fit — frequency not treated as truth.
62. **T251-062:** recently accessed stale item ranks first — recency does not override validity.
63. **T251-063:** expansion adds a synonym that changes user intent — QUERY_CONTEXT_DRIFT.
64. **T251-064:** original query terms are lost during expansion — constraint preservation failure.

### I. Reconstruction and uncertainty

65. **T251-065:** reconstruction uses complete canonical source refs and rule versions — complete declared dependencies.
66. **T251-066:** one premise is missing — RECONSTRUCTED_WITH_GAPS.
67. **T251-067:** two source fragments contradict — CONTRADICTORY_INPUTS.
68. **T251-068:** reconstruction cannot be reproduced from pinned inputs — RECONSTRUCTION_NOT_REPRODUCIBLE.
69. **T251-069:** derived reconstruction is labelled canonical — blocking misrepresentation.
70. **T251-070:** source dependencies and derivation rules are preserved — reconstruction lineage complete.
71. **T251-071:** rank score is converted into probability without calibration — UNCERTAINTY_UNCALIBRATED.
72. **T251-072:** several candidates remain plausible — abstention/multiple interpretations, no forced choice.

### J. Clarification, routing and no-side-effect governance

73. **T251-073:** missing discriminator can distinguish two candidates — targeted clarification identified.
74. **T251-074:** clarification request asks for irrelevant details — excessive clarification flagged.
75. **T251-075:** unresolved identity routed to AL-243/domain owner — canonical routing.
76. **T251-076:** retrieval mechanism gap routed to AL-023 — no shadow retrieval engine.
77. **T251-077:** provenance gap routed to AL-050/AL-074 — no duplicate provenance graph.
78. **T251-078:** version/temporal gap routed to AL-207/AL-330/AL-335 — no duplicate resolver.
79. **T251-079:** evidence packet routed to AL-274 — AL-339 does not author final response.
80. **T251-080:** AL-339 writes entity/claim into World Model — BLOCKING side-effect violation.
81. **T251-081:** AL-339 creates search index/embedding store/SQL ledger — BLOCKING architecture violation.
82. **T251-082:** AL-339 merges canonical entities or aliases — BLOCKING authority violation.
83. **T251-083:** identical immutable inputs and owner receipts produce different audit result — determinism failure.
84. **T251-084:** all checks pass — bounded retrieval integrity readiness, not proof of truth or permission to mutate canonical knowledge.

## 4. Acceptance criteria

1. Original request and normalized intent remain separately traceable.
2. Explicit constraints, negations, units, dates and version pins are preserved.
3. Candidate generation and identity resolution are separate.
4. Canonical identity and aliases require owner-issued refs.
5. Semantic similarity, recency and frequency never substitute for identity or truth.
6. Local/global context and context reliability are explicit.
7. Multiple plausible candidates and unresolved concepts remain visible.
8. Temporal validity, exact versions, supersession, dependencies, applicability and permissions are checked.
9. Provenance and source support remain attached to every claim/fragment.
10. Contradictions, dissent and missing provenance are not hidden.
11. Reconstruction preserves exact source versions, derivation rules, assumptions and gaps.
12. Reconstructed content is never represented as canonical knowledge.
13. Search absence is bounded to declared scope; unavailable/not searched are distinct.
14. Abstention and targeted clarification are available when ambiguity remains.
15. AL-023, AL-243, AL-050, AL-074, AL-207, AL-330, AL-335 and AL-274 retain their ownership.
16. No search engine, vector store, ontology, registry, provenance graph, SQL ledger or autonomous mutation is introduced.

## 5. Required future fixtures

- same-name distinct canonical entities and alias collisions;
- owner-confirmed and unconfirmed aliases, translations and transliterations;
- lexical/semantic/relational candidate sets with multiple plausible outcomes;
- local/global context agreement and conflict;
- explicit constraints, negation, dates, units and version pins;
- stale, superseded, deprecated and incompatible candidates;
- concept broader/narrower/overlap/related-but-distinct examples;
- provenance-complete, provenance-missing and contradictory claims;
- search scope omissions, unavailable retrieval and no-match states;
- recency/frequency ranking bias and query expansion drift;
- multi-source reconstructions with complete and missing premises;
- reproducibility and uncertainty calibration cases;
- abstention and minimal clarification cases;
- forbidden World Model writes, entity merges, vector stores, SQL ledgers and memory mutations.

No fixtures have been created or executed.

## 6. Status and limitations

- Specification: WRITTEN.
- Research 38: WRITTEN.
- Scenario plan: 84 scenarios, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A future PASS demonstrates only that the tested retrieval integrity contract was respected. It does not prove that retrieved knowledge is universally true, that all relevant knowledge was indexed, that the selected interpretation matches hidden user intent, or that canonical mutation is authorized.
