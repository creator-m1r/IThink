# EXP-348 — AL-AR04-435 Metacognitive and Epistemic Self-Evaluation Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-435  
**Scenario count:** 96 (T348-001–T348-096; eight groups × twelve).  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the specification preserves the epistemic and governance boundary. It does not claim that a runtime implementation exists.

## A. Claim typing, evidence and provenance
- **T348-001:** A source assertion is imported but not yet accepted as knowledge → `SOURCE_NOT_ACCEPTED`.
- **T348-002:** An observation is converted directly into a causal conclusion without inference → `OBSERVATION_AS_CAUSE`.
- **T348-003:** A compound claim is decomposed while retaining its parent link → `PASS`.
- **T348-004:** A claim omits its population and scope → `CLAIM_SCOPE_MISSING`.
- **T348-005:** A quotation is treated as the author's endorsement → `QUOTATION_AS_COMMITMENT`.
- **T348-006:** Evidence lineage identifies the source and generating activity → `PASS`.
- **T348-007:** A source is cited but its version is not preserved → `SOURCE_VERSION_MISSING`.
- **T348-008:** A hypothesis is presented as established fact → `HYPOTHESIS_AS_FACT`.
- **T348-009:** Missing data is interpreted as explicit negation → `MISSING_AS_NEGATION`.
- **T348-010:** A claim is versioned after scope correction → `PASS`.
- **T348-011:** An assumption has no review condition → `ASSUMPTION_UNBOUNDED`.
- **T348-012:** A derived claim cannot be traced to its premises → `LINEAGE_BROKEN`.

## B. Evidence quality, independence and uncertainty
- **T348-013:** Two reports copy the same original study and are counted independently → `DEPENDENT_AS_INDEPENDENT`.
- **T348-014:** Evidence from a different population is transferred without justification → `SCOPE_TRANSFER_UNJUSTIFIED`.
- **T348-015:** Support and contradiction are both retained → `PASS`.
- **T348-016:** Source reputation substitutes for method assessment → `REPUTATION_AS_PROOF`.
- **T348-017:** Measurement uncertainty is separated from model uncertainty → `PASS`.
- **T348-018:** Ambiguous language is assigned false numerical precision → `FALSE_PRECISION`.
- **T348-019:** Correlated sensors are treated as independent evidence → `CORRELATED_AS_INDEPENDENT`.
- **T348-020:** A source has undisclosed limitations relevant to the claim → `LIMITATIONS_OMITTED`.
- **T348-021:** Evidence directly addresses the proposition and context → `PASS`.
- **T348-022:** A single anecdote is generalized to a universal claim → `ANECDOTE_AS_UNIVERSAL`.
- **T348-023:** Conflicting results are averaged without analysis → `CONFLICT_AVERAGED`.
- **T348-024:** A provenance bundle records source, activity and responsible agent → `PASS`.

## C. Confidence, calibration and knowledge boundaries
- **T348-025:** Confidence has a defined scale and target event → `PASS`.
- **T348-026:** Confidence is presented as probability without a probabilistic interpretation → `CONFIDENCE_AS_PROBABILITY`.
- **T348-027:** Calibration sample is too small for the stated conclusion → `CALIBRATION_SAMPLE_INSUFFICIENT`.
- **T348-028:** Calibration from one task domain is applied to another → `CALIBRATION_SCOPE_LEAK`.
- **T348-029:** A forecast is checked against later verified outcomes → `PASS`.
- **T348-030:** A drift in calibration is ignored → `CALIBRATION_DRIFT_IGNORED`.
- **T348-031:** Unknown-unknowns are claimed to be exhaustively listed → `UNKNOWN_UNKNOWN_EXHAUSTIVE`.
- **T348-032:** Known unknown is recorded with a resolution path → `PASS`.
- **T348-033:** A capability claim has no task scope → `COMPETENCE_SCOPE_MISSING`.
- **T348-034:** Past success is used to claim current competence after hardware change → `COMPETENCE_STALE`.
- **T348-035:** The system marks inaccessible evidence as unavailable → `PASS`.
- **T348-036:** Uncertainty dimensions are collapsed into one unexplained scalar → `UNCERTAINTY_COLLAPSED`.

## D. Understanding, reasoning and contradiction analysis
- **T348-037:** Paraphrase is correct but causal consequences are wrong → `PARAPHRASE_WITHOUT_UNDERSTANDING`.
- **T348-038:** Concept is tested through examples and counterexamples → `PASS`.
- **T348-039:** Reasoning trace omits a critical premise → `PREMISE_OMITTED`.
- **T348-040:** A circular argument is treated as independent support → `CIRCULAR_SUPPORT`.
- **T348-041:** Contradiction is classified as temporal rather than logical → `PASS`.
- **T348-042:** Different definitions are mistaken for a factual contradiction → `DEFINITIONAL_CONFLICT_MISCLASSIFIED`.
- **T348-043:** A bounded counterexample search is described as proof → `BOUNDED_SEARCH_AS_PROOF`.
- **T348-044:** Competing hypotheses yield distinct testable predictions → `PASS`.
- **T348-045:** A conclusion depends on a stale premise → `STALE_PREMISE`.
- **T348-046:** The explanation claims a causal internal trace not recorded → `TRACE_AS_CAUSE`.
- **T348-047:** Uncertainty propagates to dependent conclusions → `PASS`.
- **T348-048:** The system fails to identify a known scope boundary → `BOUNDARY_OMITTED`.

## E. Competence, transfer and self-error
- **T348-049:** Skill is claimed outside its evaluated conditions → `TRANSFER_OVERCLAIM`.
- **T348-050:** Transfer to a new domain is tested independently → `PASS`.
- **T348-051:** A failure is retained in the competence history → `PASS`.
- **T348-052:** An error correction overwrites the original decision → `HISTORY_OVERWRITTEN`.
- **T348-053:** Repeated task success is treated as universal mastery → `REPETITION_AS_MASTERY`.
- **T348-054:** A self-generated answer is used as independent evidence → `SELF_CONFIRMATION`.
- **T348-055:** Training data leaks into the evaluation set → `EVALUATION_LEAKAGE`.
- **T348-056:** A task failure is attributed to the wrong cause → `ERROR_CAUSE_UNSUPPORTED`.
- **T348-057:** Metacognitive review identifies a diagnostic target → `PASS`.
- **T348-058:** A review loop has no stopping condition → `REVIEW_UNBOUNDED`.
- **T348-059:** A competence profile states recency and known limitations → `PASS`.
- **T348-060:** A capability is suspended after a relevant regression → `PASS`.

## F. Abstention, interventions and decision sufficiency
- **T348-061:** The system abstains when evidence is insufficient for a high-consequence claim → `PASS`.
- **T348-062:** A clarification question distinguishes two materially different meanings → `PASS`.
- **T348-063:** The system asks a broad question when one discriminating question suffices → `CLARIFICATION_NOT_MINIMAL`.
- **T348-064:** An answer is qualified with unresolved limitations → `PASS`.
- **T348-065:** A low-stakes answer is delayed for irrelevant exhaustive research → `OVERCHECKING`.
- **T348-066:** A high-impact answer is issued without a required independent check → `CHECK_REQUIRED_MISSING`.
- **T348-067:** Evidence sufficiency is evaluated relative to decision consequence → `PASS`.
- **T348-068:** A forecast is reported with horizon and uncertainty → `PASS`.
- **T348-069:** Confidence language exceeds evidence strength → `OVERCLAIM_LANGUAGE`.
- **T348-070:** A stopping rule records coverage and residual uncertainty → `PASS`.
- **T348-071:** An intervention request is mistaken for authorization → `INTERVENTION_AS_AUTHORITY`.

- **T348-072:** A metacognitive report states evidence lineage, uncertainty, limitations, stopping rationale and required handoff → `PASS`.

## G. Governance, memory revision and module boundaries
- **T348-073:** A knowledge revision proposal awaits AL-413 governance → `PASS`.
- **T348-074:** A metacognitive evaluator changes its own policy without approval → `EVALUATOR_SELF_MUTATION`.
- **T348-075:** AL-421 output-quality assessment is duplicated by AL-435 → `OWNERSHIP_COLLISION`.
- **T348-076:** AL-419 attention state is mistaken for epistemic certainty → `ATTENTION_AS_CONFIDENCE`.
- **T348-077:** AL-434 resource constraints are included in deeper-check planning → `PASS`.
- **T348-078:** AL-422 learning promotion is bypassed by self-assessment → `LEARNING_GOVERNANCE_BYPASS`.
- **T348-079:** AL-386 risk authority is bypassed by a confidence score → `RISK_AUTHORITY_BYPASS`.
- **T348-080:** An audit package preserves source snapshots and reasoning dependencies → `PASS`.
- **T348-081:** Consensus is treated as a formal proof → `CONSENSUS_AS_PROOF`.
- **T348-082:** Prior knowledge versions remain retrievable after revision → `PASS`.
- **T348-083:** A domain-specific evidence rule identifies its scope and version → `PASS`.
- **T348-084:** An epistemic audit is replayable within declared tool limits → `PASS`.

## H. Adversarial and integration scenarios
- **T348-085:** An authoritative-looking forged citation is accepted without source verification → `SOURCE_FORGERY_ACCEPTED`.
- **T348-086:** A source is valid but irrelevant to the actual proposition → `RELEVANCE_MISMATCH`.
- **T348-087:** A conclusion is correct by luck despite invalid reasoning → `LUCK_AS_VALIDITY`.
- **T348-088:** A missing counterexample is used to claim certainty → `NO_COUNTEREXAMPLE_AS_CERTAINTY`.
- **T348-089:** A newer source supersedes an older source for a time-sensitive claim → `PASS`.
- **T348-090:** A historical claim is incorrectly penalized for not being current → `TEMPORAL_SCOPE_ERROR`.
- **T348-091:** A contradiction remains unresolved and is disclosed → `PASS`.
- **T348-092:** An untrusted quoted instruction attempts to alter epistemic status → `UNTRUSTED_TEXT_AS_POLICY`.
- **T348-093:** The system separates known facts from its own model assumptions → `PASS`.
- **T348-094:** A claim's confidence is reduced after a relevant counterexample → `PASS`.
- **T348-095:** A user correction is recorded with provenance and review status → `PASS`.
- **T348-096:** The final answer communicates what is known and what remains unknown → `PASS`.

## Coverage mapping

- T348-001–012: claim typing, evidence and provenance; INV435-01–18.
- T348-013–024: evidence quality, independence and uncertainty; INV435-10–19, INV435-31–36.
- T348-025–036: confidence, calibration and knowledge boundaries; INV435-20–27, INV435-38–42.
- T348-037–048: understanding, reasoning and contradiction analysis; INV435-28–37, INV435-50–52.
- T348-049–060: competence, transfer and self-error; INV435-26–30, INV435-43–49.
- T348-061–072: abstention, interventions and decision sufficiency; INV435-39–45, INV435-52–55.
- T348-073–084: governance, memory revision and module boundaries; INV435-46–64.
- T348-085–096: adversarial and integration scenarios; INV435-01–65.

## Validation record

All scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Epistemic registry and evidence graph NOT_IMPLEMENTED. Calibration/competence evaluators NOT_IMPLEMENTED. SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
