# EXP-323 — AL-AR04-410 Failure Modes, Damage Tolerance & Limit-State Evidence Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-410  
**Scenario count:** 84 (T323-001–T323-084)  
**Execution status:** authored test plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; CI NOT_RUN by repository rule.

PASS means the evidence-integrity contract is satisfied for the scenario, not that the physical structure is safe or acceptable. Specialized verdicts are bounded audit labels, not engineering dispositions.

## A. Ontology, identity and taxonomy
- **T323-001:** Asset and configuration epoch exactly pinned → PASS.
- **T323-002:** Family-level claim without target serial or configuration → FAILURE_CLAIM_SUBJECT_UNRESOLVED.
- **T323-003:** Owner-authorized taxonomy and revision recorded → PASS.
- **T323-004:** Failure mode and mechanism represented as same undifferentiated label → FAILURE_CONCEPTS_COLLAPSED.
- **T323-005:** Damage observation is linked without asserting mechanism → PASS.
- **T323-006:** A declared mode is omitted with no owner rationale → FAILURE_MODE_COVERAGE_INCOMPLETE.
- **T323-007:** Exclusion has approved applicability rationale → PASS.
- **T323-008:** Taxonomy mapping loses source-native category → FAILURE_TAXONOMY_MAPPING_LOSS.
- **T323-009:** Unknown and not-applicable states are distinct → PASS.
- **T323-010:** No record is interpreted as proof no control existed → EVIDENCE_ABSENCE_MISINTERPRETED.
- **T323-011:** Historical assessment retained under original epoch → PASS.
- **T323-012:** New configuration epoch supersedes claim without deleting history → PASS.

## B. Limit states and criteria
- **T323-013:** ULS criterion source and edition pinned → PASS.
- **T323-014:** Serviceability criterion substituted for ultimate resistance → LIMIT_STATE_FAMILY_MISMATCH.
- **T323-015:** Criterion clause applies to material and structure domain → PASS.
- **T323-016:** Out-of-scope criterion used without transfer basis → LIMIT_STATE_CRITERION_OUT_OF_SCOPE.
- **T323-017:** Stiffness and strength claims are separate → PASS.
- **T323-018:** Toughness used as synonym for strength → RESISTANCE_PROPERTY_CONFLATION.
- **T323-019:** Criterion acceptance authority is identified → PASS.
- **T323-020:** Audit verdict represented as design approval → FAIL_AUTHORITY_BOUNDARY.
- **T323-021:** Exceeded criterion and observed failure event distinguished → PASS.
- **T323-022:** Limit-state claim omits load combination basis → LIMIT_STATE_LOAD_BASIS_INCOMPLETE.
- **T323-023:** Multiple criteria conflicts retained for owner resolution → PASS.
- **T323-024:** Serviceability response is not substituted for ultimate-limit-state evidence → `LIMIT_STATE_FAMILY_MISMATCH`.

## C. Fatigue, fracture and instability
- **T323-025:** Fatigue evidence preserves spectrum, sequence and material/detail source → PASS.
- **T323-026:** Cycle count lacks counting method or chronology → FATIGUE_HISTORY_INCOMPLETE.
- **T323-027:** Fracture evidence pins flaw orientation and constraint → PASS.
- **T323-028:** Toughness value transferred across thickness without qualification → TOUGHNESS_TRANSFER_UNSUPPORTED.
- **T323-029:** Stable tearing and unstable fracture are distinct → PASS.
- **T323-030:** Plastic collapse evidence represented as fracture toughness → FRACTURE_CONCEPT_MISMATCH.
- **T323-031:** Brittle transition domain includes temperature and thickness → PASS.
- **T323-032:** Buckling claim consumes AL-409 mode and imperfection evidence → PASS.
- **T323-033:** Strength-only evidence used to close instability claim → STABILITY_COVERAGE_INCOMPLETE.
- **T323-034:** K/J/CTOD value lacks test method validity receipt → FRACTURE_PARAMETER_VALIDITY_UNRESOLVED.
- **T323-035:** Material property and specimen geometry are traceable → PASS.
- **T323-036:** Model parameter provenance missing for fracture claim → FRACTURE_INPUT_PROVENANCE_INCOMPLETE.

## D. Damage tolerance and inspection
- **T323-037:** Approved damage-tolerance strategy is explicitly identified → PASS.
- **T323-038:** Safe-life and damage-tolerance arguments silently conflated → DAMAGE_TOLERANCE_STRATEGY_CONFLATED.
- **T323-039:** Initial flaw basis tied to qualified screening/POD → PASS.
- **T323-040:** Assumed flaw size is arbitrary and ownerless → INITIAL_FLAW_BASIS_UNSUPPORTED.
- **T323-041:** POD and realized coverage consumed from AL-408 → PASS.
- **T323-042:** Inspection interval invented by AL-410 → FAIL_AUTHORITY_BOUNDARY.
- **T323-043:** Crack-growth output has source model, data and uncertainty → PASS.
- **T323-044:** AL-410 computes crack growth from two inspection sizes → FAIL_SCOPE_BOUNDARY.
- **T323-045:** Multiple interacting indications have explicit owner assessment → PASS.
- **T323-046:** Individually small flaws treated as proof no interaction → INTERACTING_DAMAGE_COVERAGE_INCOMPLETE.
- **T323-047:** Residual strength claim binds exact damage state and load → PASS.
- **T323-048:** Residual strength claim reuses pristine configuration model → RESIDUAL_STRENGTH_STATE_MISMATCH.

## E. Other degradation and special structures
- **T323-049:** Creep evidence retains temperature/time/stress history → PASS.
- **T323-050:** Creep life inferred without applicable material data → CREEP_EVIDENCE_OUT_OF_SCOPE.
- **T323-051:** Corrosion morphology and measured geometry are distinguished → PASS.
- **T323-052:** Pitting is collapsed into uniform thickness loss → CORROSION_MORPHOLOGY_LOSS.
- **T323-053:** Wear, erosion and fretting remain separate → PASS.
- **T323-054:** Composite delamination and fiber failure have separate records → PASS.
- **T323-055:** Metallic toughness evidence transferred to composite laminate → MATERIAL_DOMAIN_MISMATCH.
- **T323-056:** Leak-before-break includes leak detectability and path evidence → PASS.
- **T323-057:** Fracture-only evidence used to claim leak-before-break → LEAK_BEFORE_BREAK_EVIDENCE_INCOMPLETE.
- **T323-058:** Joint-specific failure modes use family-specific evidence → PASS.
- **T323-059:** Bondline repair history omitted from residual resistance claim → REPAIR_HISTORY_INCOMPLETE.
- **T323-060:** Service environment and exposure history are pinned → PASS.

## F. Tests, repairs, reliability and margins
- **T323-061:** Proof test identity, protocol and post-test inspection traceable → PASS.
- **T323-062:** Proof test success treated as absence of all flaws → PROOF_TEST_CLAIM_OVERREACH.
- **T323-063:** Repair qualification and post-repair configuration are linked → PASS.
- **T323-064:** Repair erases original flaw history → DAMAGE_HISTORY_ERASURE.
- **T323-065:** Specimen-to-component transfer has constraint/scale basis → PASS.
- **T323-066:** Coupon result transferred without similarity argument → SPECIMEN_TRANSFER_UNSUPPORTED.
- **T323-067:** Reliability claim preserves dependence and population → PASS.
- **T323-068:** Independent failure events assumed despite common cause → RELIABILITY_DEPENDENCE_UNRESOLVED.
- **T323-069:** Safety margin source and factor definitions pinned → PASS.
- **T323-070:** AL-410 calculates or endorses safety factor → FAIL_AUTHORITY_BOUNDARY.
- **T323-071:** Uncertainty sources are not silently double counted → PASS.
- **T323-072:** Conservatism claimed without explicit rationale → CONSERVATISM_BASIS_UNSUPPORTED.

## G. Lifecycle, conflicts and authority
- **T323-073:** Service-life claim includes actual exposure and maintenance → PASS.
- **T323-074:** Known overload omitted from fatigue/fracture history → SERVICE_EXPOSURE_HISTORY_INCOMPLETE.
- **T323-075:** Change trigger invalidates affected old claim → PASS.
- **T323-076:** New repair does not trigger reassessment → REASSESSMENT_TRIGGER_MISSED.
- **T323-077:** Supporting and contradicting evidence both retained → PASS.
- **T323-078:** Conflicting tests silently averaged → EVIDENCE_CONFLICT_SUPPRESSED.
- **T323-079:** Unknown and unassessed remain explicit → PASS.
- **T323-080:** Below-threshold claim lacks uncertainty basis → BELOW_CRITERION_CLAIM_UNSUPPORTED.
- **T323-081:** Criticality class consumed from authorized owner → PASS.
- **T323-082:** AL-410 authorizes continued operation → FAIL_AUTHORITY_BOUNDARY.
- **T323-083:** Complete per-claim evidence graph emitted → PASS.
- **T323-084:** Audit claims universal failure-mode exhaustiveness → FAIL_SCOPE_BOUNDARY.

## Coverage mapping

- T323-001–012: ontology, identity, taxonomy, INV410-01–04 and INV410-38–42.
- T323-013–024: limit-state criteria and property distinctions, INV410-05–11 and INV410-43–44.
- T323-025–036: fatigue/fracture/instability, INV410-12–18 and INV410-30–32.
- T323-037–048: damage tolerance, inspection, flaw basis and residual resistance, INV410-19–29.
- T323-049–060: degradation, composite, containment and joints, INV410-17–22 and INV410-37.
- T323-061–072: proof tests, repair, transfer, reliability, margins and uncertainty, INV410-28–36.
- T323-073–084: lifecycle, conflicts, authority and claim graph, INV410-37–45.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
