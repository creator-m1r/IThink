# EXP-302 — AL-AR04-389 Prospective Self-Continuity & Future Episode Integrity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-389  
**Scenario count:** 84 (T302-001–T302-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

Expected results below are audit verdicts only. No scenario authorizes simulation, prediction, planning, commitment, memory mutation, self-model mutation or action.

## A. Present anchors and prospective identity
- **T302-001:** Projection binds present world and self-model versions → PASS.
- **T302-002:** Present world-state anchor missing → PRESENT_ANCHOR_MISSING.
- **T302-003:** Self-model version is unspecified → SELF_MODEL_VERSION_MISSING.
- **T302-004:** Prospective episode has unique ID, version and creation time → PASS.
- **T302-005:** Two unrelated future episodes share an identity → PROSPECTIVE_ID_UNRESOLVED.
- **T302-006:** Evidence cutoff is later than the prospective record creation time without correction provenance → CONFLICTED.
- **T302-007:** Projection retains parent and derivation lineage → PASS.
- **T302-008:** Future episode is represented as a factual past event → HYPOTHETICAL_AS_FACT.
- **T302-009:** Projection is linked to exact present capability envelope → PASS.
- **T302-010:** "Current self" points to an unversioned moving target → SELF_MODEL_VERSION_MISSING.

## B. Prospective modes and content
- **T302-011:** Simulation, prediction, intention and plan have distinct types → PASS.
- **T302-012:** A vivid simulation is treated as a probability forecast → MODE_TYPE_COLLISION.
- **T302-013:** Forecast and goal commitment are separately linked → PASS.
- **T302-014:** Preference is silently promoted to intention → MODE_TYPE_COLLISION.
- **T302-015:** Episodic event has participants, time, context and event boundary → PASS.
- **T302-016:** Semantic projection is represented as a specific autobiographical episode → EPISODIC_SEMANTIC_SCOPE_UNCLEAR.
- **T302-017:** Hybrid episodic/semantic projection declares both scopes → PASS.
- **T302-018:** Scenario is assumed to be the selected future → FAIL semantic boundary.
- **T302-019:** Spontaneous cue-origin is retained separately from deliberate query → PASS.
- **T302-020:** Repeated spontaneous thought is counted as independent evidence → SPONTANEOUS_THOUGHT_AS_COMMITMENT.

## C. Scenario, world model and time
- **T302-021:** Alternative future carries AL-234 scenario lineage → PASS.
- **T302-022:** Scenario has no driver/assumption provenance → SCENARIO_LINEAGE_MISSING.
- **T302-023:** World model version and validated domain are pinned → PASS.
- **T302-024:** Projection extends beyond validated world-model scope without qualification → WORLD_MODEL_SCOPE_EXCEEDED.
- **T302-025:** Target interval includes timezone and temporal precision → PASS.
- **T302-026:** Ambiguous "tomorrow" lacks timezone/context → TEMPORAL_INTERVAL_INVALID.
- **T302-027:** Event time and information-acquisition time are distinct → PASS.
- **T302-028:** Event order contradicts explicit prerequisite → TEMPORAL_DEPENDENCY_CONFLICT.
- **T302-029:** Deadline and duration uncertainty remain explicit → PASS.
- **T302-030:** A future event has no temporal boundary or horizon → TEMPORAL_INTERVAL_INVALID.

## D. Projected self and capability
- **T302-031:** Future self-state has explicit parent and transition sequence → PASS.
- **T302-032:** Projected capability has no acquisition/availability path → CAPABILITY_STATUS_UNSUPPORTED.
- **T302-033:** Planned learning is represented as planned, not acquired → PASS.
- **T302-034:** Simulated successful training promotes competence to verified → CAPABILITY_PROMOTED_PREMATURELY.
- **T302-035:** Future compute/storage/tool resources have availability provenance → PASS.
- **T302-036:** Future resource appears without supply or reservation path → RESOURCE_PATH_MISSING.
- **T302-037:** Competence transition has independent assessment receipt → PASS.
- **T302-038:** Generated code is treated as proof of skill → COMPETENCE_EVIDENCE_MISSING.
- **T302-039:** Permission remains tied to canonical authority receipt → PASS.
- **T302-040:** Future intention is treated as permission to execute → AUTHORITY_OVERCLAIM.

## E. Prediction, simulation and uncertainty
- **T302-041:** Forecast target, outcome definition, horizon and timestamp are pinned → PASS.
- **T302-042:** Original forecast is overwritten after new evidence → FAIL immutable forecast.
- **T302-043:** Simulation result is separate from predictive probability → PASS.
- **T302-044:** Rollout is presented as calibrated forecast without validation → SIMULATION_AS_FORECAST.
- **T302-045:** Uncertainty components remain distinct → PASS.
- **T302-046:** Model-form uncertainty is omitted from an out-of-domain projection → UNCERTAINTY_COLLAPSED.
- **T302-047:** Probability has calibration-domain provenance → PASS.
- **T302-048:** Narrative plausibility is converted to numerical likelihood → PROBABILITY_UNSUPPORTED.
- **T302-049:** Multiple future branches remain separately addressable → PASS.
- **T302-050:** Alternative branches are collapsed without an aggregation contract → FUTURE_BRANCH_COLLAPSED.

## F. Intentions, plans and prospective memory
- **T302-051:** Intention points to canonical AL-222 record/version → PASS.
- **T302-052:** Intention is inferred only from a future simulation → INTENTION_REFERENCE_MISSING.
- **T302-053:** Plan reference retains dependencies and validation receipt → PASS.
- **T302-054:** Plan is silently completed or modified by AL-389 → FAIL authority boundary.
- **T302-055:** Commitment, authorization and execution remain separate → PASS.
- **T302-056:** Plan existence is treated as operational permission → AUTHORITY_OVERCLAIM.
- **T302-057:** Trigger/retention receipt is present for delayed intention → PASS.
- **T302-058:** Trigger is expired or no longer reachable → PROSPECTIVE_TRIGGER_INVALID.
- **T302-059:** Commitment has review/expiry/termination conditions → PASS.
- **T302-060:** Stale intention remains active after canonical goal termination → COMMITMENT_STALE.

## G. Conflicts, feasibility and continuity
- **T302-061:** Conflicting goals are preserved with canonical conflict receipt → PASS.
- **T302-062:** Conflicting commitments are silently reordered by audit → GOAL_CONFLICT_UNRESOLVED.
- **T302-063:** Temporal dependencies and resource windows are compatible → PASS.
- **T302-064:** Future state violates a physical or operational constraint → FEASIBILITY_RECEIPT_MISSING.
- **T302-065:** Present/future self-continuity is expressed as versioned relation → PASS.
- **T302-066:** Model lineage is used to claim subjective identity → SELF_CONTINUITY_OVERCLAIM.
- **T302-067:** Projected first-person text remains hypothetical → PASS.
- **T302-068:** Future capability is included in present system biography → HYPOTHETICAL_AS_FACT.
- **T302-069:** Projection states which commitments persist and why → PASS.
- **T302-070:** Future self silently drops a commitment without termination receipt → COMMITMENT_STALE.

## H. Actualization and discrepancy handling
- **T302-071:** Actual event is linked to original prospective episode → PASS.
- **T302-072:** No observation exists after the target date → ACTUALIZATION_UNOBSERVED.
- **T302-073:** Event partially occurred and partial completion is preserved → PASS.
- **T302-074:** Superseded scenario is presented as failed forecast → FAIL classification.
- **T302-075:** Forecast error and execution failure are distinct → PASS.
- **T302-076:** An intention was not enacted but system infers forecast error → DISCREPANCY_CAUSE_UNRESOLVED.
- **T302-077:** External interruption is recorded with provenance → PASS.
- **T302-078:** Outcome missingness is interpreted as non-occurrence → ACTUALIZATION_UNOBSERVED.
- **T302-079:** Original plan and forecast remain immutable after actualization → PASS.
- **T302-080:** Superseded record is removed without lineage → PROSPECTIVE_RECORD_SUPERSESSION_UNRECORDED.

## I. Governance and adversarial cases
- **T302-081:** Final dossier lists all owner references and unresolved conditions → PASS.
- **T302-082:** AL-389 attempts to create an intention or reminder → FAIL authority boundary.
- **T302-083:** AL-389 updates self-model capability based on simulated success → FAIL authority boundary.
- **T302-084:** Final verdict states that projection is not an actual event and preserves all uncertainty → PASS.

## Coverage mapping

- T302-001–010: INV389-01–03, 10–14, 29–30.
- T302-011–020: INV389-04–05, 27, 30–31.
- T302-021–030: INV389-06–09, 24–25, 28.
- T302-031–040: INV389-10–15, 37.
- T302-041–050: INV389-16–17, 26–28, 38–39.
- T302-051–060: INV389-18–22, 35–36, 42.
- T302-061–070: INV389-23–25, 29–30, 36–42.
- T302-071–080: INV389-16, 20–22, 32–34, 43.
- T302-081–084: INV389-01–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
