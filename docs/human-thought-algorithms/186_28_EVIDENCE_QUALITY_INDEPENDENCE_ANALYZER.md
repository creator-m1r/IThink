# AL-186.28 — Evidence Quality and Independence Analyzer

**ID:** AL-186.28  
**Version:** 1.0.0  
**Component:** `AGI_php/src/EvidenceQualityIndependenceAnalyzer.php`  
**Parent:** AL-186.27 Research Evidence and Claim Provenance Engine  
**Validation:** EXP-118, T18628-01–T18628-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.28 inspects evidence provenance, groups records by explicitly declared primary origin, follows parent-evidence lineage, identifies exact content-digest duplicates, compares recorded method profiles, and attaches structured, qualitative methodological assessments. It separates evidence quality dimensions from source independence. It does not calculate an overall quality score, infer independence from different URLs/authors, or establish scientific truth.

## 2. Research basis and design constraints

Cochrane Handbook chapter 4 explains that a single study can have multiple reports and that reviews should link reports of the same study rather than count each report as a separate study. It also notes duplicate publication may be difficult to detect and reports may not cross-reference one another. Chapter 5 reiterates that studies, not reports, are the unit of interest and that multiple sources may describe one study. This supports explicit `primary_origin_id` and parent-lineage records rather than treating each document as an independent experiment.

Cochrane Handbook chapter 7 distinguishes risk of bias within individual studies from bias in synthesis and discusses funding/conflicts of interest. AL-186.28 therefore records separate qualitative domains instead of collapsing design, measurement, reporting, conflicts and reproducibility into one opaque score.

Sources:
- Cochrane Handbook, Chapter 4, Selecting studies: https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-04
- Cochrane Handbook, Chapter 5, Collecting data: https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-05
- Cochrane Handbook, Chapter 7, Considering bias and conflicts of interest: https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-07
- Cochrane Handbook, Chapter 13, Missing evidence and non-reporting bias: https://www.cochrane.org/authors/handbooks-and-manuals/handbook/current/chapter-13

These references are methodological inspiration, not a claim that clinical-review criteria transfer unchanged to every engineering or scientific domain.

## 3. Input model

The public API is:

```php
$analyzer = new EvidenceQualityIndependenceAnalyzer();
$report = $analyzer->analyze($evidence, $methods, $assessments);
```

All three collections must be lists.

### 3.1 Evidence record

Required fields:
- `evidence_id`: unique non-empty identifier.
- `source_kind`: caller-defined non-empty type label.

Optional fields:
- `primary_origin_id`: identifier of the underlying primary experiment, observation campaign, dataset generation, or other originating process. Null/absent means origin is unknown.
- `method_id`: reference to a recorded method profile.
- `parent_evidence_ids`: explicit upstream evidence references.
- `content_sha256`: SHA-256 of exact source payload when available.
- `limitations`: list of declared limitations.

A report identifier, URL, author, publisher, or institution is not a substitute for `primary_origin_id`. Distinct origin IDs are recorded as distinct declared origins, not proven independent sources.

### 3.2 Method profile

Required:
- `method_id`
- `method_name`
- `procedure`

Optional:
- `conditions`: structured conditions such as instrument configuration, calibration, environment, protocol revision, sampling frame, measurement units and processing settings.

The analyzer compares canonical recorded method profiles. A matching profile means only that the supplied method records match; it does not prove equivalent execution or measurement validity.

### 3.3 Quality assessment

Each assessment has:
- unique `assessment_id`;
- `evidence_id` target;
- `domain`;
- `judgement`;
- non-empty `rationale`;
- non-empty `assessed_by`;
- `basis_evidence_ids` list.

Domains: `STUDY_DESIGN`, `SAMPLING`, `MEASUREMENT`, `ANALYSIS`, `CONFOUNDING`, `SELECTIVE_REPORTING`, `FUNDING_CONFLICT`, `REPRODUCIBILITY`, `OTHER`.

Judgements: `LOW_CONCERN`, `SOME_CONCERNS`, `HIGH_CONCERN`, `NOT_ASSESSED`, `NOT_APPLICABLE`, `UNKNOWN`.

These are qualitative assessments supplied by an identified assessor. The engine validates their structure but does not independently endorse the judgement. A judgement must never be treated as a calibrated probability.

## 4. Primary-origin grouping

Records with the same explicit `primary_origin_id` are grouped. This detects a common underlying origin even when reports have different identifiers, URLs or authors. Records with missing origin identifiers remain ungrouped and their independence is unknown.

The component does not guess primary origins using author-name similarity, title similarity, URL domains, publication dates or text embeddings. Such signals may be added later as candidate-link suggestions, but they must remain hypotheses until reviewed or supported by explicit provenance.

## 5. Parent-lineage analysis

`parent_evidence_ids` form a directed child-to-parent graph. Every parent must exist. Self-parenting and cycles are invalid. The analyzer computes transitive ancestors for each evidence item and compares ancestor sets pairwise.

Pairwise origin relationship:
- `SAME_PRIMARY_ORIGIN`: both records explicitly identify the same primary origin.
- `SHARED_UPSTREAM_ORIGIN`: distinct or missing direct origin labels, but a common upstream evidence ancestor is recorded.
- `DISTINCT_RECORDED_ORIGINS`: both direct origin IDs are present and differ, with no shared recorded ancestor.
- `INDEPENDENCE_UNKNOWN`: origin information is insufficient to classify the pair.

`DISTINCT_RECORDED_ORIGINS` is not proof of independence. An unrecorded common source, shared instrument, shared dataset, common research team, common funding, or hidden upstream process may still exist. The output always sets `independence_proven=false`.

## 6. Duplicate content detection

Evidence records with the same valid `content_sha256` are grouped as exact digest matches. This detects identical byte payloads only when the digest was computed correctly over the relevant canonical source payload.

Different hashes do not establish that sources are independent or substantively different. Different file formats, metadata, pagination, OCR, translations or revisions can represent the same underlying report. Semantic duplicate detection is deliberately outside this deterministic component.

## 7. Method and condition comparison

Each pair of evidence records is compared by method reference:
- `MATCHING_RECORDED_METHOD`: both refer to canonical-equivalent method profiles.
- `DIFFERENT_RECORDED_METHOD`: method profiles differ.
- `METHOD_COMPARISON_UNKNOWN`: at least one method reference is absent.

Method equality does not prove the same method was followed in practice. Method difference does not automatically mean a result is invalid; it signals that synthesis should preserve the methodological difference and avoid silently pooling incompatible contexts.

## 8. Quality profile

For every evidence record the analyzer returns:
- source kind;
- primary origin ID, if declared;
- method ID, if declared;
- declared limitations;
- all qualitative assessments targeting that evidence;
- `quality_score = null`.

The analyzer does not average domains, assign weights, rank sources, infer assessor competence, or turn missing assessments into positive or negative evidence. Conflicting assessments remain separate records.

## 9. Validation and output

Validation covers collection shape, record types, unique IDs, required fields, method references, parent references, content digest format, limitations shape, assessment target, domain, judgement, assessor, rationale and assessment basis references. Lineage cycles produce a cycle witness.

Successful status is `ANALYZED`; malformed top-level collections produce `INVALID_INPUT`; invalid records or lineage produce `INVALID_GRAPH`.

Output includes origin groups, exact digest duplicate groups, pairwise origin classifications, method comparisons, evidence profiles and explicit non-claims:
- `independence_proven = false`;
- `quality_scored = false`;
- `scientific_truth_established = false`.

## 10. Complexity and resource limits

Let (N) be evidence count, (M) method count, (A) assessment count, and (L) total parent-lineage edges.

- Input indexing and validation: expected (O(N+M+A+L)).
- Cycle detection: expected (O(N+L)).
- Pairwise comparison: (O(N^2)) pairs.
- Ancestor traversal per pair may cost (O(N+L)) in the worst case; caching ancestor sets is a future optimization.
- Pairwise result storage: (O(N^2)).
- Method comparison canonicalization depends on method profile size.

This first implementation is intended for bounded research collections, not unbounded corpus-wide all-pairs analysis. A future scale stage should introduce candidate blocking and indexed origin/lineage queries without silently dropping candidate pairs.

## 11. Procedures AL18628.01–AL18628.40

01. Require evidence list. 02. Require method list. 03. Require assessment list. 04. Validate evidence record shape. 05. Validate unique evidence ID. 06. Require source kind. 07. Validate optional primary origin. 08. Validate method reference. 09. Validate parent list. 10. Resolve every parent reference. 11. Reject self-parent relation. 12. Detect lineage cycles. 13. Return cycle witness. 14. Validate optional SHA-256. 15. Validate limitations list. 16. Validate unique method ID. 17. Require method name. 18. Require method procedure. 19. Validate method conditions. 20. Validate assessment ID uniqueness. 21. Resolve assessment evidence. 22. Validate quality domain. 23. Validate qualitative judgement. 24. Require rationale. 25. Require assessor. 26. Resolve assessment basis evidence. 27. Group common primary origins. 28. Group exact content digest matches. 29. Compute transitive ancestors. 30. Detect common upstream evidence. 31. Classify pairwise origin relationship. 32. Preserve unknown independence. 33. Compare recorded method profiles. 34. Preserve declared limitations. 35. Preserve all assessments. 36. Keep quality score null. 37. Keep independence proven false. 38. Keep scientific truth false. 39. Emit pairwise diagnostics. 40. Emit explicit epistemic boundaries.

## 12. Invariants INV18628-01–INV18628-40

01. Evidence records are distinct from method profiles. 02. Evidence IDs are unique. 03. Method IDs are unique. 04. Assessment IDs are unique. 05. Source kind is explicit. 06. Primary origin may remain unknown. 07. Missing origin is not inferred. 08. Different URLs do not imply independence. 09. Different authors do not imply independence. 10. Parent references must resolve. 11. Parent lineage is directed. 12. Self-parent links are invalid. 13. Parent lineage cycles are invalid. 14. Cycle witness is reported. 15. Exact digest groups are byte-identity signals only. 16. Different digests do not prove independent sources. 17. Method profiles are explicit. 18. Method comparison uses canonical records. 19. Matching method does not prove execution fidelity. 20. Different method does not imply invalidity. 21. Quality domains remain separate. 22. Judgements are qualitative. 23. Assessment rationale is retained. 24. Assessor identity is retained. 25. Assessment basis references resolve. 26. Conflicting assessments are not overwritten. 27. Missing assessment is not a positive judgement. 28. No numeric quality score is generated. 29. No confidence probability is generated. 30. Shared origin is not counted as independent replication. 31. Shared ancestors are exposed. 32. Distinct declared origins are not proof of independence. 33. Unknown origin remains unknown. 34. Method differences remain visible. 35. Limitations remain visible. 36. Pairwise classifications are structural. 37. No automatic evidence exclusion occurs. 38. No scientific truth is established. 39. Output carries explicit non-claims. 40. Analyzer does not mutate AL-186.27 provenance records.

## 13. Test scenarios T18628-01–T18628-40

01. Non-list evidence rejected. 02. Non-list methods rejected. 03. Non-list assessments rejected. 04. Invalid evidence record rejected. 05. Duplicate evidence ID rejected. 06. Missing source kind rejected. 07. Malformed primary origin rejected. 08. Unknown method reference rejected. 09. Invalid parent list rejected. 10. Unknown parent rejected. 11. Self-parent rejected. 12. Two-node lineage cycle rejected. 13. Multi-node lineage cycle returns witness. 14. Malformed content digest rejected. 15. Invalid limitations rejected. 16. Duplicate method ID rejected. 17. Missing method name rejected. 18. Missing method procedure rejected. 19. Invalid conditions rejected. 20. Duplicate assessment ID rejected. 21. Unknown assessment evidence rejected. 22. Unknown quality domain rejected. 23. Unknown qualitative judgement rejected. 24. Missing rationale rejected. 25. Missing assessor rejected. 26. Unknown assessment basis rejected. 27. Two reports with same origin grouped. 28. Same digest grouped. 29. Ancestor closure contains transitive parent. 30. Shared ancestor classification returned. 31. Same primary origin classification returned. 32. Different declared origins classified without claiming independence. 33. Missing origin classified unknown. 34. Equal method profiles match. 35. Different method profiles differ. 36. Missing method comparison remains unknown. 37. Multiple assessments remain separate. 38. Quality score remains null. 39. Independence proof remains false. 40. Scientific truth remains false.

## 14. Acceptance and maturity

Acceptance requires manual review of origin semantics, lineage direction, cycle rejection, digest scope, method comparison, assessment domains, preservation of uncertainty and non-claims. PHP lint, tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.28 remains L1.

**Conclusion:** AL-186.28 helps IThink distinguish multiple reports from multiple underlying origins, identify shared provenance, preserve methodological limitations and keep quality assessments multidimensional and inspectable. It does not turn document count into independent confirmation.
