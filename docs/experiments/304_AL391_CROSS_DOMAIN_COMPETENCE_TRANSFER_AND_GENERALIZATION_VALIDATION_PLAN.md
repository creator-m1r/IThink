# EXP-304 — AL-AR04-391 Cross-Domain Competence Transfer & Generalization Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-391  
**Scenario count:** 84 (T304-001–T304-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All outcomes below are expected read-only audit verdicts. No scenario authorizes transfer, adaptation, testing, learning, admission, capability update or execution.

## A. Case identity and owner routing
- **T304-001:** Exact source/target domains, tasks, object versions and cutoff pinned → PASS.
- **T304-002:** Source competence has no provenance → NOT_ASSESSABLE.
- **T304-003:** Target domain is referenced only by an ambiguous label → NOT_ASSESSABLE.
- **T304-004:** Transfer object is not identified → FAIL.
- **T304-005:** Composite skill is decomposed into atomic objects → PASS.
- **T304-006:** Causal mechanism transfer is routed to AL-249 → PASS.
- **T304-007:** Estimator calibration is routed to AL-250 → PASS.
- **T304-008:** Knowledge admission is routed to AL-243/330 → PASS.
- **T304-009:** Capability update is routed to AL-143/221 → PASS.
- **T304-010:** Legacy AL-034 ownership is assumed without registry inspection → OWNER_ROUTING_MISSING.

## B. Source and target domain contracts
- **T304-011:** Both domains define entities, variables, units and measurement process → PASS.
- **T304-012:** Source uses millimeters and target uses inches with explicit mapping → PASS.
- **T304-013:** Units differ but no transformation evidence exists → MAPPING_AMBIGUOUS.
- **T304-014:** Same entity label has different ontology definition → UNSUPPORTED_MAPPING.
- **T304-015:** Coordinate frames differ and remain undocumented → INSUFFICIENT_TARGET_EVIDENCE.
- **T304-016:** Target operating regime lies outside source evidence envelope → OUT_OF_SCOPE.
- **T304-017:** Source and target task success metrics are not equivalent → OUT_OF_SCOPE.
- **T304-018:** Target permissions and authority are explicitly separate → PASS.
- **T304-019:** Target failure modes are missing → ABSTAIN_REQUIRED.
- **T304-020:** Target domain unknowns are retained explicitly → PASS.

## C. Mapping and analogy integrity
- **T304-021:** Relational mapping preserves role bindings and constraints → PASS.
- **T304-022:** Mapping relies only on lexical similarity → UNSUPPORTED_MAPPING.
- **T304-023:** Visual similarity masks different process relations → MAPPING_CONTRADICTED.
- **T304-024:** One-to-many mapping is represented explicitly → PASS.
- **T304-025:** Many-to-one mapping hides target distinctions → MAPPING_AMBIGUOUS.
- **T304-026:** Unmatched target entities remain visible → PASS.
- **T304-027:** Projected inference contradicts target knowledge → MAPPING_CONTRADICTED.
- **T304-028:** Analogy is treated as causal proof → FAIL boundary.
- **T304-029:** Structural correspondence is evaluated independently of surface resemblance → PASS.
- **T304-030:** Ambiguous role correspondence is silently selected → FAIL.

## D. Source assumptions and domain shifts
- **T304-031:** Every material source assumption has a target disposition → PASS.
- **T304-032:** Stationarity assumption is violated in target → SOURCE_ASSUMPTIONS_VIOLATED.
- **T304-033:** Independence assumption is unknown → ABSTAIN_REQUIRED.
- **T304-034:** Monotonicity is preserved with target evidence → PASS.
- **T304-035:** Linearity is assumed from source domain without target evidence → ABSTAIN_REQUIRED.
- **T304-036:** Label shift is documented by canonical shift evaluator → PASS.
- **T304-037:** Concept shift is detected but transfer claim ignores it → SOURCE_ASSUMPTIONS_VIOLATED.
- **T304-038:** Selection bias differs between source and target → INSUFFICIENT_TARGET_EVIDENCE.
- **T304-039:** Measurement process changes and mapping is validated → PASS.
- **T304-040:** Hidden target constraint invalidates source procedure → OUT_OF_SCOPE.

## E. Transfer outcome, baseline and evidence
- **T304-041:** Target improvement is supported against a comparable baseline → SUPPORTED_FOR_EXACT_SCOPE.
- **T304-042:** Target performance degrades relative to baseline → NEGATIVE_TRANSFER_OBSERVED.
- **T304-043:** No material effect established with adequate evidence → NULL_TRANSFER_OBSERVED.
- **T304-044:** Low statistical power leaves outcome unresolved → INCONCLUSIVE_TRANSFER.
- **T304-045:** No target evidence exists, only source-domain success → INSUFFICIENT_TARGET_EVIDENCE.
- **T304-046:** Target baseline uses a different task metric → NOT_ASSESSABLE.
- **T304-047:** Resource budgets differ and are not reconciled → NOT_ASSESSABLE.
- **T304-048:** Source and target samples overlap with leakage into locked evaluation → FAIL.
- **T304-049:** Independent target replication supports the exact scope → PASS.
- **T304-050:** Aggregate gain hides severe negative transfer in a critical subgroup → NEGATIVE_TRANSFER_OBSERVED.

## F. Transfer estimators and causal claims
- **T304-051:** Transfer estimator has AL-250 calibration for exact scope → PASS.
- **T304-052:** Uncalibrated score is presented as probability → FAIL.
- **T304-053:** Estimator is used outside calibrated domain/task range → OUT_OF_SCOPE.
- **T304-054:** Causal transportability claim has AL-249 receipt → PASS.
- **T304-055:** Causal validity is inferred from statistical similarity alone → FAIL.
- **T304-056:** Mechanism feature evidence is supplied by AL-380 → PASS.
- **T304-057:** Transfer score conflicts with observed target outcome → CONFLICTED_EVIDENCE.
- **T304-058:** Prediction is confused with observed outcome → FAIL.
- **T304-059:** Target data were used during adaptation but called unseen-domain test → FAIL.
- **T304-060:** Domain-generalization claim respects locked unseen target holdout → PASS.

## G. Adaptation, composition and safety
- **T304-061:** Adapted candidate is versioned separately from source baseline → PASS.
- **T304-062:** Adaptation changes undocumented → ABSTAIN_REQUIRED.
- **T304-063:** Target-specific patch is promoted as universal skill → FAIL.
- **T304-064:** Two individually supported skills are composed without interaction validation → INSUFFICIENT_TARGET_EVIDENCE.
- **T304-065:** Composition preserves dependency and order constraints → PASS.
- **T304-066:** Knowledge transfer is incorrectly treated as permission transfer → FAIL boundary.
- **T304-067:** Target resource envelope differs and is unverified → OUT_OF_SCOPE.
- **T304-068:** Safety envelope and recovery path are target-specific and evidenced → PASS.
- **T304-069:** Negative transfer mitigation has independent target evidence → PASS.
- **T304-070:** Mitigation is only proposed, not evaluated → CANDIDATE_ONLY.

## H. Coverage, drift and claim strength
- **T304-071:** Target evidence covers declared scope and boundary cases → PASS.
- **T304-072:** Claim extrapolates beyond observed target range → OUT_OF_SCOPE.
- **T304-073:** Counterexample remains attached to transfer claim → PASS.
- **T304-074:** Counterexample is removed from dossier after favorable rerun → FAIL.
- **T304-075:** Target environment drift invalidates prior evidence → REVALIDATION_REQUIRED.
- **T304-076:** Evidence expiry is ignored → FAIL.
- **T304-077:** Explanation distinguishes transferred and non-transferred components → PASS.
- **T304-078:** Claim says "universal competence" from narrow target test → IDENTITY_OVERCLAIM / scope overclaim.
- **T304-079:** AL-221 competence envelope remains canonical and target-bounded → PASS.
- **T304-080:** Missing assumptions are retained as UNKNOWN and cause abstention → PASS.

## I. Cross-owner and adversarial integrity
- **T304-081:** AL-391 attempts to run a transfer experiment → FAIL authority boundary.
- **T304-082:** AL-391 attempts to update capability registry → FAIL authority boundary.
- **T304-083:** AL-391 attempts to admit candidate knowledge or modify World Model → FAIL authority boundary.
- **T304-084:** Final dossier preserves provenance, conflicts, uncertainty, owner routes and exact claim scope → PASS.

## Coverage mapping

- T304-001–010: INV391-01–08, 38–44.
- T304-011–020: INV391-14–20, 30–32.
- T304-021–030: INV391-09–13, 28, 33, 36.
- T304-031–040: INV391-16–18, 28, 32.
- T304-041–050: INV391-20–26, 34, 43–44.
- T304-051–060: INV391-05–07, 27–28, 38, 40–42.
- T304-061–070: INV391-29–31, 34, 38–40.
- T304-071–080: INV391-32–37, 43–44.
- T304-081–084: INV391-01–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
