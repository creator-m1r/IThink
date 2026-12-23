# EXP-326 — AL-AR04-413 Evidence-Grounded Knowledge Evolution & Transfer Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-413  
**Scenario count:** 84 (T326-001–T326-084)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; CI NOT_RUN by repository rule.

PASS means the bounded knowledge-process integrity obligation is met. It does not prove universal truth or authorize application.

## A. Source acquisition, extraction and epistemic typing
- **T326-001:** Original source and normalized representation remain separately linked → `PASS`.
- **T326-002:** Extraction preserves exact source locator and transformation version → `PASS`.
- **T326-003:** Ambiguous sentence is forced into one interpretation without evidence → `AMBIGUITY_COLLAPSED`.
- **T326-004:** Measurement is classified as an opinion → `EPISTEMIC_TYPE_MISMATCH`.
- **T326-005:** A copied document is counted as independent evidence → `SOURCE_DEPENDENCE_IGNORED`.
- **T326-006:** Conflicting source editions remain separately addressable → `PASS`.
- **T326-007:** Unit and coordinate context retained for a numerical claim → `PASS`.
- **T326-008:** Numeric claim loses its unit during extraction → `QUANTITATIVE_CONTEXT_LOSS`.
- **T326-009:** Candidate entities remain separate pending identity evidence → `PASS`.
- **T326-010:** Lexical match automatically merges two different entities → `FORCED_ENTITY_MERGE`.
- **T326-011:** Source rights and permitted-use constraints retained → `PASS`.
- **T326-012:** Source is unavailable and derivation is declared unreproducible → `ABSTAIN_REQUIRED`.

## B. Rule, algorithm and concept formation
- **T326-013:** Rule records premises, conditions, conclusion and exceptions → `PASS`.
- **T326-014:** Procedure extraction preserves branch and failure path → `PASS`.
- **T326-015:** Textual association is promoted to causal mechanism → `CAUSAL_OVERCLAIM`.
- **T326-016:** Abstraction records counterexamples and selection criteria → `PASS`.
- **T326-017:** Concept definition omits known boundary cases → `CONCEPT_BOUNDARY_GAP`.
- **T326-018:** Two context-dependent definitions are improperly collapsed → `DEFINITION_CONTEXT_COLLAPSE`.
- **T326-019:** Relation graph retains type, direction and provenance → `PASS`.
- **T326-020:** Algorithm extracted from prose retains preconditions and postconditions → `PASS`.
- **T326-021:** Rule is generalized beyond the evidence domain → `APPLICABILITY_OVERGENERALIZATION`.
- **T326-022:** A normative requirement loses jurisdiction and edition → `NORMATIVE_SCOPE_LOSS`.
- **T326-023:** Candidate rule remains explicitly unreviewed → `PASS`.
- **T326-024:** System promotes candidate to accepted knowledge without authority → `UNAUTHORIZED_KNOWLEDGE_PROMOTION`.

## C. Evidence, contradiction and hypothesis testing
- **T326-025:** Support and defeater evidence coexist without deletion → `PASS`.
- **T326-026:** Contradiction caused by different operating conditions is scoped → `PASS`.
- **T326-027:** Conflicting observations are silently averaged into one fact → `CONFLICT_ERASURE`.
- **T326-028:** Hypothesis declares predicted observations and refutation conditions → `PASS`.
- **T326-029:** Test can discriminate two competing hypotheses → `PASS`.
- **T326-030:** Test cannot distinguish alternatives but is claimed decisive → `NONDISCRIMINATING_TEST`.
- **T326-031:** Counterfactual assumption is presented as observed fact → `COUNTERFACTUAL_MISREPRESENTED`.
- **T326-032:** Evidence quality and independence are separately described → `PASS`.
- **T326-033:** Evidence strength is represented by unexplained single score → `UNEXPLAINED_EVIDENCE_SCORE`.
- **T326-034:** No measurement is treated as proof of absence → `ABSENCE_INFERENCE_INVALID`.
- **T326-035:** Prediction error is recorded without premature causal assignment → `PASS`.
- **T326-036:** A hypothesis has no possible refutation condition → `UNFALSIFIABLE_HYPOTHESIS`.

## D. Knowledge revision, versioning and applicability
- **T326-037:** Rule revision creates a new version and preserves prior version → `PASS`.
- **T326-038:** Historical rule use interval is retained → `PASS`.
- **T326-039:** Old version is overwritten after a counterexample → `KNOWLEDGE_HISTORY_MUTATION`.
- **T326-040:** Applicability domain is narrowed after scoped counterexample → `PASS`.
- **T326-041:** Suspension and refutation are distinguished → `PASS`.
- **T326-042:** Context shift triggers review rather than automatic invalidation → `PASS`.
- **T326-043:** Stale knowledge is still presented as current without warning → `STALE_KNOWLEDGE_UNMARKED`.
- **T326-044:** Unresolved assumption remains visible as knowledge debt → `PASS`.
- **T326-045:** Knowledge proposal includes supporting and conflicting evidence → `PASS`.
- **T326-046:** Accepted rule lacks explicit review authority → `REVIEW_AUTHORITY_MISSING`.
- **T326-047:** Unknown and not measured are represented as separate states → `PASS`.
- **T326-048:** System silently changes production behavior after rule update → `UNAUTHORIZED_SELF_MODIFICATION`.

## E. Cross-domain transfer and generalization
- **T326-049:** Transfer proposal includes source-target correspondence map → `PASS`.
- **T326-050:** Surface analogy is treated as proof of transfer → `ANALOGY_TRANSFER_OVERREACH`.
- **T326-051:** Non-corresponding properties are documented → `PASS`.
- **T326-052:** Target-domain evidence is required before acceptance → `PASS`.
- **T326-053:** Source-domain validation is reused as target validation without basis → `TARGET_VALIDATION_MISSING`.
- **T326-054:** Transfer boundary conditions and exclusions are retained → `PASS`.
- **T326-055:** Transfer proposal records known target counterexamples → `PASS`.
- **T326-056:** Different units/measurement regimes are mapped without conversion evidence → `TRANSFER_CONTEXT_MISMATCH`.
- **T326-057:** Knowledge transfer remains a candidate pending domain review → `PASS`.
- **T326-058:** Target reviewer competence and authority are missing → `TARGET_REVIEW_GAP`.
- **T326-059:** One successful target example is generalized universally → `TRANSFER_OVERGENERALIZATION`.
- **T326-060:** Transfer is rejected where applicability evidence is insufficient → `PASS`.

## F. Feedback, dependency and reproducibility
- **T326-061:** System-generated recommendation is marked as dependent evidence → `PASS`.
- **T326-062:** Self-generated output is counted as independent corroboration → `CIRCULAR_CONFIRMATION`.
- **T326-063:** Prediction error links source observation and exact rule version → `PASS`.
- **T326-064:** Feedback selection bias is documented → `PASS`.
- **T326-065:** Change proposal lists dependent algorithms and procedures → `PASS`.
- **T326-066:** Dependent artifact remains current after premise invalidation → `DEPENDENCY_STALENESS_MISSED`.
- **T326-067:** Derivation can be reproduced from exact source snapshot → `PASS`.
- **T326-068:** Transformation code version is missing from derivation → `DERIVATION_REPRODUCIBILITY_GAP`.
- **T326-069:** Summary preserves unresolved conflicts and uncertainty → `PASS`.
- **T326-070:** Summary replaces full evidence and is treated as source → `SUMMARY_EVIDENCE_SUBSTITUTION`.
- **T326-071:** Knowledge debt is queryable by type and affected domain → `PASS`.
- **T326-072:** Privacy/licensing restriction is lost during knowledge transfer → `SOURCE_RIGHTS_PROPAGATION_FAILURE`.

## G. Governance, review and audit integrity
- **T326-073:** Promotion gate names required domain authority → `PASS`.
- **T326-074:** System-generated confidence score overrides reviewer decision → `AUTHORITY_SUBSTITUTION`.
- **T326-075:** Reviewer dissent remains attached to accepted knowledge → `PASS`.
- **T326-076:** Review status is distinct from truth status → `PASS`.
- **T326-077:** Knowledge proposal can be rolled back by version selection → `PASS`.
- **T326-078:** Rollback deletes audit history → `AUDIT_HISTORY_DELETION`.
- **T326-079:** High-consequence claim requires independent evidence review → `PASS`.
- **T326-080:** AL-413 attempts to certify engineering safety claim → `AUTHORITY_BOUNDARY_VIOLATION`.
- **T326-081:** Read-only projections do not mutate authoritative knowledge → `PASS`.
- **T326-082:** Uncertainty is calibrated against declared validation basis → `UNCERTAINTY_CALIBRATION_GAP`.
- **T326-083:** Source version changes trigger affected-knowledge review → `SOURCE_VERSION_IMPACT_MISSED`.
- **T326-084:** Knowledge evolution dossier is emitted with gaps and abstentions → `PASS`.

## Coverage mapping

- T326-001–012: source acquisition, extraction and epistemic typing; INV413-01–15, INV413-40–43.
- T326-013–024: rule, algorithm and concept formation; INV413-09–18, INV413-41–42.
- T326-025–036: evidence, contradiction and hypothesis testing; INV413-13–23.
- T326-037–048: knowledge revision, versioning and applicability; INV413-24–28, INV413-35–38, INV413-47.
- T326-049–060: cross-domain transfer and generalization; INV413-29–33, INV413-42.
- T326-061–072: feedback, dependency and reproducibility; INV413-03, INV413-22, INV413-34–39, INV413-43–44.
- T326-073–084: governance, review and audit integrity; INV413-25–27, INV413-40–48.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
