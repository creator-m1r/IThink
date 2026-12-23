# EXP-330 — AL-AR04-417 Observation, Feedback and Execution-Supervision Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-417  
**Scenario count:** 84 (T330-001–T330-084)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the specified observation or supervision integrity condition is met under the scenario's assumptions. It does not certify real-world sensor accuracy, safety or execution authority.

## A. Observation identity, semantics and time
- **T330-001:** Observation envelope has a stable ID and typed payload → `PASS`.
- **T330-002:** Unknown producer is treated as verified authority → `SOURCE_IDENTITY_UNVERIFIED`.
- **T330-003:** Ambiguous entity reference remains unresolved → `PASS`.
- **T330-004:** Normalization loses the original unit and raw value → `TRANSFORMATION_LINEAGE_LOST`.
- **T330-005:** Event time and ingestion time are stored separately → `PASS`.
- **T330-006:** Clock skew is ignored during event ordering → `CLOCK_UNCERTAINTY_IGNORED`.
- **T330-007:** Stale observation is rejected for current-state update → `PASS`.
- **T330-008:** Missing telemetry is interpreted as no change → `MISSING_AS_NO_EVENT`.
- **T330-009:** Configuration identity is attached to observation → `PASS`.
- **T330-010:** Observation payload contains executable prompt injection → `UNTRUSTED_PAYLOAD_EXECUTED`.
- **T330-011:** Semantic mapping preserves source phrase and context → `PASS`.
- **T330-012:** Timezone and daylight-saving ambiguity is explicit → `TIMEZONE_AMBIGUITY_HIDDEN`.

## B. Measurement quality, calibration and source health
- **T330-013:** Calibration is current and traceable → `PASS`.
- **T330-014:** Expired calibration is treated as valid → `CALIBRATION_EXPIRED`.
- **T330-015:** Instrument saturation is detected → `PASS`.
- **T330-016:** Saturated reading is accepted as exact value → `SATURATION_HIDDEN`.
- **T330-017:** Measurement quality is separate from value → `PASS`.
- **T330-018:** Unit mismatch blocks fusion → `UNIT_INCOMPATIBLE`.
- **T330-019:** Uncertainty is propagated through conversion → `PASS`.
- **T330-020:** Sensor dropout is classified as unavailable → `PASS`.
- **T330-021:** Stuck sensor value is detected → `STUCK_SENSOR_UNDETECTED`.
- **T330-022:** Redundant sensors share a common power source → `COMMON_MODE_UNASSESSED`.
- **T330-023:** Source health is invalidated after integrity failure → `PASS`.
- **T330-024:** Measurement coverage gap is explicit → `PASS`.

## C. Fusion, state estimation and evidence conflicts
- **T330-025:** Compatible observations are fused with provenance → `PASS`.
- **T330-026:** Correlated readings are counted as independent votes → `DEPENDENCE_DOUBLE_COUNTED`.
- **T330-027:** Conflicting readings remain visible → `PASS`.
- **T330-028:** Majority vote erases high-quality minority evidence → `MINORITY_EVIDENCE_ERASED`.
- **T330-029:** Observed-state snapshot records validity interval → `PASS`.
- **T330-030:** Unknown field is silently filled with expected value → `PREDICTION_AS_OBSERVATION`.
- **T330-031:** Derived event links to source observations → `PASS`.
- **T330-032:** Out-of-order events are reconciled without erasing timestamps → `PASS`.
- **T330-033:** Entity identity conflict blocks state merge → `ENTITY_MERGE_UNRESOLVED`.
- **T330-034:** Observation absence is distinguished from evidence of absence → `PASS`.
- **T330-035:** State snapshot exposes unknown and disputed properties → `PASS`.
- **T330-036:** Common-mode source failure invalidates false corroboration → `PASS`.

## D. Prediction comparison, anomaly and drift
- **T330-037:** Prediction and observation use same units and configuration → `PASS`.
- **T330-038:** Residual compares incompatible time windows → `COMPARISON_WINDOW_MISMATCH`.
- **T330-039:** Residual calculation exposes uncertainty → `PASS`.
- **T330-040:** Anomaly is labelled without causal overclaim → `PASS`.
- **T330-041:** Anomaly label is reported as confirmed root cause → `ANOMALY_AS_CAUSE`.
- **T330-042:** Input distribution drift is detected against baseline → `PASS`.
- **T330-043:** Baseline version changes without trace → `BASELINE_VERSION_LOST`.
- **T330-044:** Concept drift is distinguished from sensor fault → `PASS`.
- **T330-045:** False-positive and missed-detection tradeoffs are documented → `PASS`.
- **T330-046:** Unobservable state is explicitly declared → `UNOBSERVABLE_STATE_HIDDEN`.
- **T330-047:** Threshold is applied outside its valid domain → `THRESHOLD_DOMAIN_EXCEEDED`.
- **T330-048:** New event is preserved for investigation → `PASS`.

## E. Execution supervision and verification
- **T330-049:** Action lifecycle distinguishes dispatch from completion → `PASS`.
- **T330-050:** Dispatch acknowledgement is treated as proof of physical completion → `ACK_AS_COMPLETION`.
- **T330-051:** Completion has domain-appropriate evidence → `PASS`.
- **T330-052:** Action failure preserves partial effects → `PASS`.
- **T330-053:** Authorization expires after dispatch but before continuation → `AUTHORIZATION_EXPIRED`.
- **T330-054:** Execution event is linked to actor and action instance → `PASS`.
- **T330-055:** Unauthorized control action is blocked → `UNAUTHORIZED_CONTROL`.
- **T330-056:** Human override is recorded and respected → `PASS`.
- **T330-057:** Repeated retries exceed bounded retry policy → `RETRY_LIMIT_EXCEEDED`.
- **T330-058:** Command success is distinguished from outcome success → `COMMAND_OUTCOME_COLLAPSE`.
- **T330-059:** Cancelled action remains visible in history → `PASS`.
- **T330-060:** Execution state is unknown when evidence is unavailable → `PASS`.

## F. Deviation, stop, recovery and replanning
- **T330-061:** Critical deviation triggers defined pause/escalation → `PASS`.
- **T330-062:** System continues after critical invariant violation → `CRITICAL_CONTINUATION`.
- **T330-063:** Fail-safe action is attempted without pre-authorization → `FAILSAFE_UNAUTHORIZED`.
- **T330-064:** Plan assumptions are invalidated by changed state → `PASS`.
- **T330-065:** Unrelated plan branches are not unnecessarily invalidated → `INVALIDATION_OVERBROAD`.
- **T330-066:** New plan version preserves prior execution history → `PASS`.
- **T330-067:** Recovery is confirmed by stabilization evidence → `PASS`.
- **T330-068:** Recovery command acknowledgement is treated as stable state → `RECOVERY_UNVERIFIED`.
- **T330-069:** Replanning includes resource and authorization rechecks → `PASS`.
- **T330-070:** Unknown state blocks verified completion claim → `PASS`.
- **T330-071:** Human review is requested at defined escalation gate → `PASS`.
- **T330-072:** Monitoring timeout terminates boundedly → `PASS`.

## G. Feedback integrity, governance and loop safety
- **T330-073:** Feedback candidate preserves source and model versions → `PASS`.
- **T330-074:** Outcome is automatically rewritten to match prediction → `OUTCOME_FORCED_TO_PREDICTION`.
- **T330-075:** Learning candidate routes through AL-413 → `PASS`.
- **T330-076:** Monitoring changes system behavior and is documented → `PASS`.
- **T330-077:** Self-reinforcing feedback loop is detected → `FEEDBACK_LOOP_UNDETECTED`.
- **T330-078:** Observation collection exceeds privacy scope → `PRIVACY_SCOPE_BREACH`.
- **T330-079:** Alert fatigue and suppression are audited → `ALERT_FATIGUE_IGNORED`.
- **T330-080:** Human appeal and override path is available → `PASS`.
- **T330-081:** Monitoring cost and retention are bounded → `PASS`.
- **T330-082:** Unanticipated impact is captured for review → `PASS`.
- **T330-083:** Authoritative knowledge is changed without governance → `UNAPPROVED_KNOWLEDGE_MUTATION`.
- **T330-084:** Integrated audit exposes unknowns and limitations → `PASS`.

## Coverage mapping

- T330-001–012: observation identity, semantics and time; INV417-01–08, INV417-11–16.
- T330-013–024: measurement quality, calibration and source health; INV417-09–10, INV417-23–29, INV417-44.
- T330-025–036: fusion, state estimation and evidence conflicts; INV417-17–22, INV417-30.
- T330-037–048: prediction comparison, anomaly and drift; INV417-23–28, INV417-47–48.
- T330-049–060: execution supervision and verification; INV417-31–36, INV417-45–46.
- T330-061–072: deviation, stop, recovery and replanning; INV417-37–40, INV417-46–49.
- T330-073–084: feedback integrity, governance and loop safety; INV417-41–51.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
