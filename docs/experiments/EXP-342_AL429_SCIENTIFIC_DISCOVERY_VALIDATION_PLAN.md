# EXP-342 — AL-AR04-429 Scientific Discovery and Evidence Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-429  
**Scenario count:** 96 (T342-001–T342-096; eight groups × twelve)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the relevant scientific distinction, protocol, provenance or governance condition is preserved. It does not prove a scientific claim or validate a production implementation.

## A. Research questions and epistemic discipline
- **T342-001:** Question identifies phenomenon and scope → `PASS`.
- **T342-002:** Predictive and causal aims are confused → `INQUIRY_MODE_CONFLATED`.
- **T342-003:** Research boundary is explicit → `PASS`.
- **T342-004:** Observation is stored separately from interpretation → `PASS`.
- **T342-005:** Interpretation is incorrectly promoted to observed fact → `EPISTEMIC_TYPES_COLLAPSED`.
- **T342-006:** Research object and population are defined → `PASS`.
- **T342-007:** Exploratory inquiry is labeled → `PASS`.
- **T342-008:** Question lacks an intended inference target → `QUESTION_SCOPE_MISSING`.
- **T342-009:** Unknown is not represented as false → `PASS`.
- **T342-010:** Source provenance is linked → `PASS`.
- **T342-011:** A source is accepted by prestige alone → `SOURCE_APPLICABILITY_UNASSESSED`.
- **T342-012:** Research scope remains explicit in the report → `PASS`.

## B. Hypothesis and prediction construction
- **T342-013:** Two competing mechanisms are preserved → `PASS`.
- **T342-014:** Null or no-effect hypothesis is omitted where relevant → `NULL_OR_CONFOUNDING_HYPOTHESIS_OMITTED`.
- **T342-015:** Hypothesis premises are explicit → `PASS`.
- **T342-016:** Prediction follows from hypothesis and assumptions → `PASS`.
- **T342-017:** Prediction is asserted without derivation → `PREDICTION_NOT_DERIVED`.
- **T342-018:** Falsification condition is stated → `PASS`.
- **T342-019:** Inquiry uses qualitative inference with transparent alternatives → `PASS`.
- **T342-020:** Hypothesis is made universal beyond its scope → `CLAIM_SCOPE_EXCEEDED`.
- **T342-021:** Confounding hypothesis is retained → `PASS`.
- **T342-022:** Auxiliary assumption changes and is versioned → `PASS`.
- **T342-023:** Hypotheses are compared on discriminating observations → `PASS`.
- **T342-024:** Alternative explanations are prematurely discarded → `ALTERNATIVES_COLLAPSED`.

## C. Study design, measurement and protocol
- **T342-025:** Design matches causal research question → `PASS`.
- **T342-026:** Observational design is misrepresented as randomized experiment → `DESIGN_MISMATCH`.
- **T342-027:** Control condition has a stated rationale → `PASS`.
- **T342-028:** Sample size and precision rationale are recorded → `PASS`.
- **T342-029:** Measurement unit and scale are defined → `PASS`.
- **T342-030:** Instrument calibration trace is missing → `CALIBRATION_MISSING`.
- **T342-031:** Uncertainty is preserved in derived result → `PASS`.
- **T342-032:** Preregistration predates outcome access → `PASS`.
- **T342-033:** Preregistration is claimed after seeing outcomes → `PREREGISTRATION_MISREPRESENTED`.
- **T342-034:** Exploratory analysis is labeled as exploratory → `PASS`.
- **T342-035:** Protocol deviation is disclosed → `PASS`.
- **T342-036:** Data collection has required ethical permission → `PASS`.

## D. Data quality, analysis and uncertainty
- **T342-037:** Raw dataset is preserved with immutable identifier → `PASS`.
- **T342-038:** Data cleaning has transformation lineage → `PASS`.
- **T342-039:** Missing values are mistaken for zero → `MISSINGNESS_MISREAD`.
- **T342-040:** Outlier removal follows prespecified rule → `PASS`.
- **T342-041:** Outlier is removed only because it weakens hypothesis → `OUTLIER_RULE_UNJUSTIFIED`.
- **T342-042:** Analysis assumptions and software versions are stored → `PASS`.
- **T342-043:** P-value is interpreted as probability hypothesis is true → `P_VALUE_OVERINTERPRETED`.
- **T342-044:** Effect magnitude and practical significance are reported → `PASS`.
- **T342-045:** Multiple comparisons are disclosed → `PASS`.
- **T342-046:** Sensitivity analysis explores plausible assumptions → `PASS`.
- **T342-047:** Uncertainty interval is interpreted with correct scope → `PASS`.

## E. Evidence evaluation and falsification
- **T342-048:** Analytical choices and exclusion rules are disclosed → `PASS`.
- **T342-049:** Evidence is compared against rival hypotheses → `PASS`.
- **T342-050:** Only supportive evidence is searched → `DISCONFIRMING_EVIDENCE_IGNORED`.
- **T342-051:** Correlation is asserted as causal mechanism → `CAUSALITY_OVERCLAIMED`.
- **T342-052:** Claim remains limited to studied population → `PASS`.
- **T342-053:** Failure to reject null is called proof of no effect → `NULL_RESULT_OVERCLAIMED`.
- **T342-054:** Null result is retained with precision limits → `PASS`.
- **T342-055:** Negative result is suppressed from evidence record → `NEGATIVE_RESULT_SUPPRESSED`.
- **T342-056:** Counterexample revises confidence and scope → `PASS`.
- **T342-057:** Robustness failure is disclosed → `PASS`.
- **T342-058:** Unresolved result is marked not assessable → `PASS`.
- **T342-059:** Consensus is not used as substitute for evidence → `PASS`.
- **T342-060:** Hypothesis status records residual uncertainty → `PASS`.

## F. Reproduction, replication and synthesis
- **T342-061:** Analysis reruns with same data and environment → `PASS`.
- **T342-062:** Computational environment is incomplete → `REPRODUCTION_ENVIRONMENT_INCOMPLETE`.
- **T342-063:** Independent replication uses new data → `PASS`.
- **T342-064:** Same dataset is mislabeled independent replication → `REPLICATION_DATA_NOT_INDEPENDENT`.
- **T342-065:** Reproduction and replication are distinguished → `PASS`.
- **T342-066:** One failed replication automatically rejects claim → `REPRODUCTION_REPLICATION_CONFUSED`.
- **T342-067:** Meta-analysis accounts for study heterogeneity → `PASS`.
- **T342-068:** Dependent datasets are treated as independent → `SYNTHESIS_HETEROGENEITY_IGNORED`.
- **T342-069:** Model revision preserves previous version → `PASS`.
- **T342-070:** Conflicting findings remain visible → `PASS`.
- **T342-071:** Evidence synthesis records study quality → `PASS`.
- **T342-072:** Replication target attribute and uncertainty are explicit → `PASS`.

## G. Scientific communication and knowledge revision
- **T342-073:** Report separates results from interpretation → `PASS`.
- **T342-074:** Certainty language exceeds evidence → `CERTAINTY_OVERSTATED`.
- **T342-075:** Limitations and generalization boundaries are explicit → `PASS`.
- **T342-076:** Claim-level evidence dossier is reproducible → `PASS`.
- **T342-077:** AL-421 quality assessment is attached → `PASS`.
- **T342-078:** AL-413 approval is required for durable promotion → `PASS`.
- **T342-079:** Follow-up research question is not asserted as fact → `FOLLOWUP_AS_FACT`.
- **T342-080:** Contradictory findings are preserved → `PASS`.
- **T342-081:** Changes to model affect dependent claims audit → `PASS`.
- **T342-082:** Scientific explanation exposes assumptions → `PASS`.
- **T342-083:** Evidence status is time and version scoped → `PASS`.
- **T342-084:** Uncertainty is communicated to downstream decision makers → `PASS`.

## H. Integrity, ethics and authority
- **T342-085:** Human/animal or sensitive data collection has approval → `PASS`.
- **T342-086:** Researcher conflict of interest is disclosed → `PASS`.
- **T342-087:** Data rights and retention constraints are respected → `PASS`.
- **T342-088:** Research team consensus is treated as proof → `CONSENSUS_AS_PROOF`.
- **T342-089:** Experiment stopping criteria are explicit → `PASS`.
- **T342-090:** Hazardous experiment is blocked pending authorization → `UNAUTHORIZED_EXPERIMENT`.
- **T342-091:** Research budget and resource limits are bounded → `PASS`.
- **T342-092:** AL-417 observation verification is not confused with truth → `PASS`.
- **T342-093:** Kernel or policy changes are routed to governance → `AL413_GOVERNANCE_BYPASSED`.
- **T342-094:** Permission gap blocks collection → `ETHICS_OR_PERMISSION_MISSING`.
- **T342-095:** Research lifecycle is closed with an auditable status → `PASS`.
- **T342-096:** Insufficient evidence produces a valid not-assessable result → `PASS`.

## Coverage mapping

- T342-001–012: research questions and epistemic discipline; INV429-01–08, INV429-48.
- T342-013–024: hypothesis and prediction construction; INV429-08–13, INV429-35–39.
- T342-025–036: study design, measurement and protocol; INV429-14–26, INV429-52.
- T342-037–048: data quality, analysis and uncertainty; INV429-27–35.
- T342-049–060: evidence evaluation and falsification; INV429-35–41, INV429-56.
- T342-061–072: reproduction, replication and synthesis; INV429-42–47.
- T342-073–084: scientific communication and knowledge revision; INV429-47–51.
- T342-085–096: integrity, ethics and authority; INV429-52–57.

## Validation record

All 96 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Production research-question engine NOT_IMPLEMENTED. Hypothesis registry NOT_IMPLEMENTED. Study-design planner NOT_IMPLEMENTED. Measurement uncertainty engine NOT_IMPLEMENTED. Preregistration store NOT_IMPLEMENTED. Raw-data custody layer NOT_IMPLEMENTED. Statistical/qualitative analysis runtime NOT_IMPLEMENTED. Evidence synthesis engine NOT_IMPLEMENTED. Reproduction/replication harness NOT_IMPLEMENTED. Scientific SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
