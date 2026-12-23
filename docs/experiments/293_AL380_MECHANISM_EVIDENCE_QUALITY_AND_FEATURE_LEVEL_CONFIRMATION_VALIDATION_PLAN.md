# EXP-293 — AL-380 Mechanism Evidence Quality & Feature-Level Confirmation Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-380  
**Research:** 79  
**Scenario count:** 89 (T293-001–T293-089)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate whether a general mechanistic claim is supported by evidence for its crucial entities, properties, activities, organization, interactions, intermediate states and boundary conditions; whether evidence is mapped to the exact feature it supports; whether method quality, implementation quality and result stability remain separate; whether simulation and endpoint evidence are kept within their inferential reach; and whether missing, contradictory and counteracting feature evidence limits the final claim.

EXP-293 does not discover mechanisms, generate hypotheses, design or execute experiments, run causal identification, simulate worlds, synthesize evidence, grade scientific truth or update beliefs.

## 2. Required pinned inputs

1. Exact general mechanistic claim ID/version, target phenomenon and domain.
2. Specific mechanism hypothesis IDs/versions and rival mechanism references.
3. Canonical feature inventory: entities, properties, activities, organization, interactions, intermediate states, start/termination and boundary/regulation features.
4. Evidence item IDs/versions, raw-data provenance, study/episode IDs and source lineage.
5. Typed feature-evidence relations and inference rules.
6. Method identity/version, construct validity, sensitivity, resolution, calibration, specificity and known limits.
7. Implementation record: sample preparation, instrument, operator, protocol, blinding, deviations and processing.
8. Result stability receipts: repeated measurements, independent acquisition, analytic robustness, temporal/context stability and heterogeneity.
9. Intervention records, actual target, treatment version, off-target effects and manipulation checks.
10. Simulation/model version, assumptions, code verification, numerical verification and independent empirical validation receipts.
11. Counterevidence, missing features, failed assays, alternative explanations and counteracting pathways.
12. Effect direction, timing and magnitude; proposed mechanism contribution and uncertainty.
13. Population, setting, scale, time, operating range and applicability envelope.
14. Canonical owner receipts from AL-272-43/38/44/39, AL-248, AL-231/263, AL-266, AL-165/135/249, AL-378/379, AL-366/369/377 and AL-050/053/054/074.
15. Before/after hashes and owner lifecycle status to demonstrate non-mutation.

## 3. General pass criteria

A scenario passes only when the exact claim and mechanism version are pinned; crucial features are explicit and sourced from canonical owners; evidence is mapped to the exact feature; method quality, implementation and stability are assessed separately; direct observation, proxy, inference, simulation and assumption remain distinct; counterevidence and counteracting processes remain visible; rival mechanisms are not silently discarded; the conclusion is no stronger than feature-level warrants; all source lineage is preserved; and canonical records remain unchanged.

Missing evidence must remain UNKNOWN/NOT_MEASURED/NOT_IDENTIFIED as appropriate. A positive verdict is bounded to the pinned mechanism and domain.

## 4. Scenarios EXP-293

### T293-001 — Entity observed; activity not measured

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A microscopy or imaging study identifies a component but never measures the activity attributed to it.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** ENTITY_ONLY_EVIDENCE; no activity confirmation. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-002 — Entity property inferred from category label

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A component is named by type, but the property required for the proposed activity is not measured.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Property feature remains UNKNOWN. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-003 — Activity measured with an indirect proxy

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A proxy changes consistently with a proposed process but the proxy is not uniquely linked to it.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** INDIRECT_SUPPORT; competing proxy explanations retained. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-004 — Activity directly observed with adequate temporal resolution

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A method records the proposed process and timing under pinned conditions.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Support is limited to the measured activity and conditions. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-005 — Co-occurrence mistaken for productive interaction

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Two components are observed together but their interaction is not measured.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Co-occurrence cannot establish productive interaction. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-006 — Organization inferred from an unordered component list

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: All components are listed, but spatial and temporal organization is absent.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** ORGANIZATION_UNVERIFIED. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-007 — Spatial organization observed; temporal sequence absent

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Components are positioned as proposed, but the required event order is not recorded.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Spatial feature may be supported; temporal feature remains unknown. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-008 — Temporal order observed; causal direction unresolved

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A precedes B, but common cause and reverse pathways remain plausible.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Temporal ordering is not causal confirmation. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-009 — Intermediate state omitted

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: The mechanism requires an intermediate state that no study measures.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** FEATURE_NOT_MEASURED. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-010 — Start condition not specified

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: The mechanism description lacks a trigger or setup condition.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Start-condition obligation remains unresolved. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-011 — Termination condition not specified

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: The mechanism claim does not define completion or stopping conditions.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Termination feature remains unresolved. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-012 — Boundary conditions omitted

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Evidence is collected under one temperature, population or operating range but claim is universal.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** CLAIM_STRENGTH_OVERPROMOTED. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-013 — Method cannot resolve feature scale

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: The measurement resolution is coarser than the feature being asserted.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** METHOD_NOT_FIT_FOR_FEATURE. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-014 — Method has inadequate sensitivity

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A negative result comes from a method with a detection limit above the predicted signal.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** No contradiction; method limitation preserved. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-015 — Method has inadequate specificity

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: The assay detects several plausible processes indistinguishably.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Feature attribution remains ambiguous. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-016 — Calibration uncertainty omitted

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Measurement instrument calibration is uncertain but evidence is treated as exact.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** METHOD_QUALITY_UNRESOLVED. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-017 — Construct validity mismatch

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Operational measure does not represent the claimed mechanism feature.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Feature mapping invalid or indirect. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-018 — Sample preparation destroys the target feature

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Preparation procedure changes or removes the structure under investigation.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** IMPLEMENTATION_INVALID. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-019 — Instrument malfunction produces null observation

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: The instrument failed during acquisition.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Invalid implementation, not evidence of feature absence. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-020 — Protocol deviation changes feature manipulation

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Actual manipulation differs from the intended component intervention.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Intervention-to-feature mapping unresolved. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-021 — Operator unblinded to expected outcome

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Operator knowledge may influence subjective feature detection.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Implementation risk must be retained. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-022 — Analysis pipeline changes feature detection

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A processing update changes the observed feature classification.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Versioned pipeline comparison required. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-023 — Method quality good; implementation poor

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Validated method is applied with contaminated samples or incorrect timing.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Do not infer mechanism contradiction. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-024 — Implementation good; method quality poor

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Protocol is followed exactly, but the method cannot discriminate target feature.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** METHOD_NOT_FIT_FOR_FEATURE. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-025 — Method and implementation good; stability untested

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: One valid observation is presented as stable mechanism evidence.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** RESULT_STABILITY_UNRESOLVED. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-026 — Repeated measures share same raw sample

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Many measurements are taken from one specimen and counted as independent.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Dependence preserved; no independent replication claim. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-027 — Independent acquisition supports same feature

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Independent samples and acquisition pipelines reproduce feature evidence.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Stability supported only within tested scope. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-028 — Analytic robustness mistaken for independent stability

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Several analysis specifications reuse the same observations.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Same-data robustness, not independent evidence. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-029 — Cross-modal evidence shares upstream source

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Imaging and assay derive from same prepared sample and calibration.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** CROSS_MODAL_CONVERGENCE_PARTIAL. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-030 — Cross-modal evidence has distinct acquisition and failure modes

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Two modalities independently measure complementary features.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Convergence can be reported with bounded independence. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-031 — Simulation generates target phenomenon

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A model produces endpoint under its internal equations.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** SIMULATION_ONLY_SUPPORT absent empirical feature corroboration. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-032 — Simulation assumptions untested

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Critical entities or activities in the model are assumed rather than observed.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Assumptions remain unconfirmed. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-033 — Code verification misrepresented as model validation

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Numerical implementation passes tests but model structure lacks empirical validation.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Keep code/model/real-world warrants separate. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-034 — Model fits observations but rival structures also fit

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Multiple mechanism structures explain the same dataset.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** MODEL_NON_UNIQUENESS_REMAINS. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-035 — Parameters identifiable but structure not identifiable

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Parameter estimates are precise within one structure but other structures remain possible.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Parameter precision cannot confirm unique mechanism. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-036 — Feature-level evidence supports only one mechanism stage

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: One stage is measured; remaining stages are inferred.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** FEATURE_LEVEL_SUPPORT_PARTIAL. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-037 — Endpoint effect used to confirm unmeasured mediator

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Outcome changes but intermediate process is not measured or identified.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** ENDPOINT_SUPPORTED_MECHANISM_UNCONFIRMED. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-038 — Statistical mediation treated as mechanistic proof

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A mediation coefficient is reported without adequate causal assumptions.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Mediation and mechanism warrant remain distinct. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-039 — Intervention changes multiple mechanism components

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Manipulation has several direct and off-target effects.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Cannot attribute outcome to one intended feature. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-040 — Off-target effect omitted

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Intervention affects an unrecorded parallel pathway.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** INTERVENTION_TO_FEATURE mapping incomplete. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-041 — Intervention effect exists but activity unobserved

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Outcome changes after manipulation, but proposed intermediate activity is not measured.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Causal effect may be supported; activity feature not confirmed. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-042 — Component knockout affects system compensation

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Removing a component triggers compensatory pathway activation.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Counteracting mechanism must be represented. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-043 — Feedback loop omitted

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A mechanism has a feedback regulator that changes expected response.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Net effect adequacy unresolved. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-044 — Parallel pathway masks primary mechanism

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Two pathways contribute with opposing directions.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Single-pathway explanation insufficient. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-045 — Saturation invalidates simple dose-response expectation

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Mechanism saturates over tested range.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** No monotonic dose-response is not automatically disconfirming. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-046 — Threshold behavior misread as absence

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Effect appears only after a threshold not crossed in the experiment.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Scope and threshold remain explicit. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-047 — Delayed mechanism response measured too early

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Outcome is recorded before proposed process can complete.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Temporal mismatch; no direct contradiction. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-048 — Mechanism predicts wrong direction

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Valid, sensitive measurement finds opposite direction under stated conditions.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Feature/claim challenged within tested scope. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-049 — Mechanism predicts wrong timing

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Intermediate event occurs outside predicted temporal window.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Timing feature contradicted or model revision needed. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-050 — Mechanism cannot account for effect magnitude

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Proposed process explains direction but not observed magnitude.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** MECHANISM_EFFECT_ADEQUACY_UNSUPPORTED. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-051 — Small feature contribution overstated as sole explanation

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Evidence shows one contributor but ignores other causal contributors.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Claim limited to partial contribution. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-052 — Feature confirmed in vitro only

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Mechanism operates in a controlled system but organism/context evidence is absent.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Existence claim bounded to in-vitro system. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-053 — Feature confirmed in one population only

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Mechanism is observed in one population, target population differs.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** EXISTENCE_NOT_TRANSFERABILITY. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-054 — Cross-domain similarity assumed from same label

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Two systems use same mechanism name but feature organization differs.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** AL-249 transfer receipt required. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-055 — Mechanism decomposition changes version

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Feature IDs or definitions change between evidence collection and audit.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Version conflict; preserve old and new mappings. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-056 — Crucial feature silently removed after contradiction

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A feature is dropped from the mechanism after negative evidence without new claim version.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Claim revision must be explicit; no silent erasure. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-057 — Contradictory feature evidence from two valid studies

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Independent methods report incompatible feature states.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** CONFLICTING_FEATURE_EVIDENCE. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-058 — Negative result has inadequate method sensitivity

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Feature not detected but detection threshold is too high.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Unknown rather than contradicted. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-059 — High-quality evidence contradicts crucial feature

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Reliable method, valid implementation and stable result conflict with feature.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** FEATURE_CONTRADICTED within scope. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-060 — Evidence supports component but not functional contribution

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Structure is present, role in system output remains untested.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Functional contribution unresolved. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-061 — Evidence supports activity but not its causal contribution

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Activity occurs but may be epiphenomenal.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Causal role remains unestablished. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-062 — Causal contribution shown but organization unresolved

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Intervention affects outcome but arrangement of stages is unknown.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Mechanism organization claim remains partial. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-063 — Review article cites same primary study repeatedly

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Several secondary sources trace to one primary dataset.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** No independent evidence multiplication. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-064 — Different papers share cohort and assay

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Publications appear separate but use same participants and methods.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Dependence and publication family preserved. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-065 — Expert judgment upgrades weak feature evidence

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Reviewer asserts feature confirmed without new data or explicit rationale.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Expert qualification cannot overwrite evidence. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-066 — Expert judgment records domain-specific limitation

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Reviewer documents method trade-off and limits conclusion.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Scoped qualification accepted as separate receipt. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-067 — Method-quality rubric changes across studies

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Studies use different versions of quality criteria.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Do not compare scores without mapping. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-068 — Ordinal and numeric quality values averaged

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Incommensurable quality ratings are collapsed to one scalar.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** No universal quality average. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-069 — Method, implementation and stability collapsed

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: One overall quality label hides poor implementation and unstable result.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Three dimensions remain distinct. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-070 — Missing source lineage for feature evidence

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Evidence item has no resolvable source/version.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** UNKNOWN_OR_INCOMPLETE. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-071 — Provenance valid but feature mapping wrong

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Evidence is authentic but does not support the feature cited.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Feature-evidence relation rejected. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-072 — Feature evidence mapped to wrong mechanism version

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Evidence belongs to prior feature definition.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Version mismatch; no automatic carry-forward. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-073 — Mechanism existence confused with transferability

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Evidence in source system is claimed to establish same mechanism elsewhere.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** EXISTENCE_NOT_TRANSFERABILITY. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-074 — Mechanism similarity claim lacks feature correspondence

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: No feature-by-feature target mapping exists.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** AL-249 mapping required; AL-380 does not infer transfer. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-075 — Endpoint association and mechanism evidence combined without boundary

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Strong endpoint evidence masks weak feature support.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** General claim cannot exceed feature warrants. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-076 — Crucial features all supported but sequence untested

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Components/processes exist but their productive organization is not evidenced.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** General mechanism remains partially supported. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-077 — Crucial features and organization supported in scope

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Feature-level evidence, methods and implementation are adequate for pinned scope.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** CRUCIAL_FEATURES_SUPPORTED_WITHIN_SCOPE. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-078 — Evidence covers only one of several rival mechanisms

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: One mechanism is well evidenced but alternatives predict same observations.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** ALTERNATIVE_MECHANISMS_NOT_DISCRIMINATED. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-079 — A discriminating experiment is proposed but not executed

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Design predicts different outcomes, no observations yet exist.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Prediction/design is not result evidence. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-080 — Experiment executed but implementation receipt missing

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Outcome exists, method application cannot be assessed.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** UNKNOWN_OR_INCOMPLETE or implementation unresolved. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-081 — Mechanism claim depends on unmeasured feedback variable

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Feedback is assumed to stabilize the mechanism.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Regulation feature remains unknown. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-082 — Mechanism has context-dependent activity

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Activity occurs only under declared environmental conditions.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Claim must preserve boundary conditions. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-083 — Mechanism feature is probabilistic, not deterministic

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Feature occurs with a distribution rather than every run.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Do not impose deterministic feature semantics. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-084 — Mechanism feature varies across individuals

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Population average hides subgroup-specific mechanism differences.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Preserve heterogeneity and scope. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-085 — Evidence quality differs by feature

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Some features have strong direct evidence, others weak indirect evidence.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Feature statuses remain separate. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-086 — General claim exceeds weakest crucial feature

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Most features supported but one necessary feature unresolved.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** No blanket confirmation. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-087 — Owner receipts conflict

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Causal, model and evidence owners report incompatible versions or statuses.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** UNKNOWN_OR_INCOMPLETE; reconcile ownership. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-088 — Audit attempts to mutate canonical mechanism or evidence

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: A read-only audit operation tries to write source records.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Invariant violation; reject mutation. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

### T293-089 — Same pinned receipts yield different verdict

**Setup:** pin the exact general claim, mechanism and feature versions; evidence/source identities; method and measurement model; implementation receipt; result and uncertainty; context/time; dependence; counterevidence; owner status and downstream claim. Challenge: Identical audit inputs produce inconsistent outputs.

**Check:** verify feature identity and operational semantics; map evidence to entity/property/activity/organization/intermediate/start/termination/boundary/regulation feature; assess method-feature fit; inspect method quality, implementation fidelity and result stability separately; distinguish observation, proxy, inference, simulation and assumption; preserve alternative explanations and counteracting mechanisms; compare claim strength with crucial-feature support; verify provenance, version lineage and non-mutation. Do not generate mechanisms, choose experiments, calculate universal quality scores or update beliefs.

**Expected:** Determinism invariant violated. Deterministic receipt includes exact feature-level warrants, quality dimensions, missing/contradicted features, scope limits, unresolved alternatives and non-mutation proof.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- Mechanism feature graphs with entity/property/activity/organization/intermediate/start/termination/boundary/regulation types.
- Evidence items that support different features of the same mechanism to different degrees.
- Direct observation, proxy, indirect inference, simulation and assumption source classes.
- Valid and invalid methods, calibration/sensitivity/resolution limitations and construct mismatch.
- Valid/invalid implementation, preparation errors, operator bias, protocol deviations and pipeline changes.
- Repeated measurements, same-sample pseudo-replication, independent acquisition and shared failure modes.
- Cross-modal evidence with shared and distinct upstream data.
- Endpoint-only evidence, intervention effects without mediator measurement and statistical mediation with unresolved assumptions.
- Simulation/code verification separated from empirical model validation.
- Rival structures with equivalent fit and parameter-identifiable but structurally non-identifiable models.
- Counteracting pathways, feedback, compensation, saturation, thresholds and delayed response.
- High-quality contradictory evidence, insensitive negative assays and failed experiments.
- Mechanism existence in one system versus similarity/transport to another.
- Domain-specific quality rubrics, ordinal/numeric incomparability and expert qualification records.
- Missing/conflicting owner receipts, version mismatch, resource exhaustion and deterministic non-mutation.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 79 WRITTEN; 89 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

Passing EXP-293 provides bounded assurance only for the exact mechanism version, features, evidence, methods, implementation, stability, counterevidence and domain pinned in each scenario. It does not establish universal mechanism truth, replace domain expertise, or authorize scientific/physical interventions.
