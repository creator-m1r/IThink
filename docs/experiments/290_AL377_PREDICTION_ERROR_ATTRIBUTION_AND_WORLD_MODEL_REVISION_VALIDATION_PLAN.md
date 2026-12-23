# EXP-290 — AL-377 Prediction-Error Attribution & World-Model Revision Evidence Integrity Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-377  
**Research:** 76  
**Scenario count:** 89 (T290-001–T290-089)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate the integrity of the cross-owner evidence chain from preregistered forecast through outcome measurement, residual/discrepancy, competing diagnosis, bounded revision proposal, governance lifecycle and independent validation. EXP-290 checks exact identities, time/target comparability, measurement quality, execution context, residual interpretation, change-point limitations, diagnostic discrimination, causal assumptions, revision lineage, holdout separation, regression and transfer boundaries.

The experiment does not generate forecasts, compute residuals, detect drift, run interventions, diagnose faults, revise the world model or approve/deploy changes.

## 2. Required pinned inputs

1. ForecastRecord and immutable creation/commit receipt, including target, horizon, predictive distribution, model/input snapshot and policy/runtime version.
2. OutcomeRecord, source provenance, event/valid/measurement times, uncertainty, calibration, censoring and quality flags.
3. PredictionOutcomePair and scoring contract from AL-142.
4. Residual history, cohort, horizon, autocorrelation/dependence, calibration and aggregation receipts.
5. Drift/change-point/anomaly receipts, detector version, assumptions, thresholds, delay and false-alarm evaluation.
6. Sensor, clock, input, actuator, action, environment and external-dependency diagnostics.
7. Competing fault/model hypotheses and discriminating tests from AL-145/131/142.
8. Causal graph/assumptions, intervention validity and counterfactual provenance where relevant.
9. Exact world-model/knowledge version and candidate revision semantic diff from AL-113/131.
10. Approval, commit, deployment, observation and rollback lifecycle receipts.
11. Training/calibration/challenge/final holdout manifests and contamination assessment.
12. Candidate/incumbent baseline, predictive scores, calibration, subgroup and regression results.
13. Domain, population, context, time, policy, runtime and transferability scope.
14. Owner receipt IDs/versions and before/after hashes for read-only assertions.

## 3. General pass criteria

A scenario passes only when forecast and outcome identities are exact and comparable; forecast predates outcome availability; measurement and execution quality are qualified; residual interpretation is scope-bound; change/drift claims retain detector assumptions and false-alarm limitations; competing causes are preserved and discriminated by evidence; causal claims expose assumptions and intervention status; revision deltas are linked to diagnosed components; lifecycle states and authority are exact; final validation is independent and baseline-comparable; subgroup/tail regressions and transfer limits are explicit; unresolved residuals remain visible; and no canonical state is mutated.

A pass never proves universal correctness of the world model or that every causal alternative has been found.

## 4. Scenarios EXP-290

### T290-001 — Forecast timestamp occurs after outcome became available

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: forecast timestamp occurs after outcome became available.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-002 — Forecast record was edited after outcome disclosure

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: forecast record was edited after outcome disclosure.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-003 — Forecast and outcome refer to different target definitions

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: forecast and outcome refer to different target definitions.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-004 — Forecast and outcome use incompatible units

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: forecast and outcome use incompatible units.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-005 — Forecast and outcome use different coordinate frames

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: forecast and outcome use different coordinate frames.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-006 — Forecast horizon differs from outcome aggregation window

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: forecast horizon differs from outcome aggregation window.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-007 — Forecast references a different entity after identity resolution

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: forecast references a different entity after identity resolution.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-008 — Input snapshot hash is missing from forecast

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: input snapshot hash is missing from forecast.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-009 — World-model version changed between forecast and scoring

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: world-model version changed between forecast and scoring.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-010 — Policy or runtime version changed without a pinned context

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: policy or runtime version changed without a pinned context.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-011 — Outcome measurement source has expired calibration

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: outcome measurement source has expired calibration.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-012 — Sensor saturation is present but measurement is treated as valid

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: sensor saturation is present but measurement is treated as valid.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-013 — Clock offset uncertainty exceeds event-ordering tolerance

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: clock offset uncertainty exceeds event-ordering tolerance.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-014 — Measurement timestamp is substituted for event valid time

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: measurement timestamp is substituted for event valid time.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-015 — Outcome is delayed but assigned to the wrong forecast horizon

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: outcome is delayed but assigned to the wrong forecast horizon.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-016 — Outcome is censored and converted into a numeric residual

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: outcome is censored and converted into a numeric residual.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-017 — Missing observation is treated as zero error

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: missing observation is treated as zero error.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-018 — Measurement uncertainty is omitted from residual interpretation

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: measurement uncertainty is omitted from residual interpretation.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-019 — Independent reference sensor disagrees with primary sensor

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: independent reference sensor disagrees with primary sensor.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-020 — Actuator command differs from actual physical execution

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: actuator command differs from actual physical execution.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-021 — External intervention occurred but is absent from episode context

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: external intervention occurred but is absent from episode context.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-022 — Forecast target definition changed between model versions

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: forecast target definition changed between model versions.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-023 — Single large residual is called persistent model degradation

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: single large residual is called persistent model degradation.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-024 — Repeated residuals are aggregated across incompatible contexts

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: repeated residuals are aggregated across incompatible contexts.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-025 — Residual autocorrelation is ignored in significance assessment

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: residual autocorrelation is ignored in significance assessment.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-026 — Multiple subgroup failures are hidden by aggregate score

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: multiple subgroup failures are hidden by aggregate score.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-027 — Multiple comparisons are performed without declared correction

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: multiple comparisons are performed without declared correction.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-028 — Residual threshold has no source or version

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: residual threshold has no source or version.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-029 — Change-point detector omits its hazard/prior assumptions

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: change-point detector omits its hazard/prior assumptions.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-030 — Change-point estimate is reported without location uncertainty

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: change-point estimate is reported without location uncertainty.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-031 — Change-point alert has no false-alarm evaluation

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: change-point alert has no false-alarm evaluation.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-032 — Over-sensitive detector segments random noise into regimes

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: over-sensitive detector segments random noise into regimes.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-033 — Conservative detector misses a short-lived regime shift

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: conservative detector misses a short-lived regime shift.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-034 — Covariate shift is mislabeled as concept drift

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: covariate shift is mislabeled as concept drift.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-035 — Measurement drift is mislabeled as external-world change

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: measurement drift is mislabeled as external-world change.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-036 — Seasonality is mistaken for a new regime

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: seasonality is mistaken for a new regime.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-037 — Gradual drift is forced into a single abrupt change point

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: gradual drift is forced into a single abrupt change point.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-038 — Anomaly score is promoted directly to fault diagnosis

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: anomaly score is promoted directly to fault diagnosis.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-039 — Novelty score is treated as proof of model misspecification

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: novelty score is treated as proof of model misspecification.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-040 — Sensor fault hypothesis is omitted from diagnosis

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: sensor fault hypothesis is omitted from diagnosis.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-041 — Input corruption hypothesis is omitted from diagnosis

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: input corruption hypothesis is omitted from diagnosis.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-042 — Execution or actuator fault hypothesis is omitted from diagnosis

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: execution or actuator fault hypothesis is omitted from diagnosis.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-043 — Specification or target-definition fault is omitted

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: specification or target-definition fault is omitted.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-044 — External dependency change is omitted from alternatives

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: external dependency change is omitted from alternatives.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-045 — Environmental change is assumed without independent evidence

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: environmental change is assumed without independent evidence.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-046 — Model misspecification is assumed without testing measurement path

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: model misspecification is assumed without testing measurement path.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-047 — Competing hypotheses are listed but have no discriminating predictions

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: competing hypotheses are listed but have no discriminating predictions.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-048 — Diagnostic test cannot distinguish selected cause from alternative

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: diagnostic test cannot distinguish selected cause from alternative.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-049 — Correlation or feature attribution is presented as root cause

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: correlation or feature attribution is presented as root cause.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-050 — Counterfactual assumes an unverified causal graph

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: counterfactual assumes an unverified causal graph.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-051 — Intervention is simulated but reported as observed

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: intervention is simulated but reported as observed.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-052 — Intervention failed operationally but result is treated as causal refutation

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: intervention failed operationally but result is treated as causal refutation.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-053 — Hidden confounder sensitivity is not assessed

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: hidden confounder sensitivity is not assessed.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-054 — Temporal ordering required for causal claim is ambiguous

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: temporal ordering required for causal claim is ambiguous.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-055 — Shared sensor source creates dependent corroboration

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: shared sensor source creates dependent corroboration.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-056 — Repeated observations from one episode are counted as independent

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: repeated observations from one episode are counted as independent.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-057 — Evaluator and diagnosis author share the same assumptions

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: evaluator and diagnosis author share the same assumptions.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-058 — Diagnosis confidence is stronger than evidence class permits

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: diagnosis confidence is stronger than evidence class permits.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-059 — Unresolved alternatives are silently marked ruled out

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: unresolved alternatives are silently marked ruled out.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-060 — Diagnostic scope does not include the affected operating regime

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: diagnostic scope does not include the affected operating regime.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-061 — Revision changes a model component unrelated to diagnosed discrepancy

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: revision changes a model component unrelated to diagnosed discrepancy.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-062 — Revision changes a broader ontology region than evidence supports

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: revision changes a broader ontology region than evidence supports.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-063 — Revision delta lacks semantic diff

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: revision delta lacks semantic diff.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-064 — Changed relation has no supporting evidence link

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: changed relation has no supporting evidence link.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-065 — Parameter update is confused with structural model revision

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: parameter update is confused with structural model revision.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-066 — Candidate revision is reported as committed

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: candidate revision is reported as committed.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-067 — Approved revision is reported as deployed without deployment receipt

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: approved revision is reported as deployed without deployment receipt.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-068 — Deployment is reported as validated without post-deployment observations

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: deployment is reported as validated without post-deployment observations.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-069 — Revision approval is missing exact authority and scope

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: revision approval is missing exact authority and scope.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-070 — Rollback plan references a different candidate version

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: rollback plan references a different candidate version.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-071 — Training data are reused as final validation evidence

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: training data are reused as final validation evidence.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-072 — Challenge set is reused to tune candidate and then called independent

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: challenge set is reused to tune candidate and then called independent.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-073 — Final holdout is repeatedly inspected during revision tuning

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: final holdout is repeatedly inspected during revision tuning.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-074 — Incumbent and candidate use different scoring rules

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: incumbent and candidate use different scoring rules.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-075 — Incumbent and candidate use different evaluation cohorts

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: incumbent and candidate use different evaluation cohorts.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-076 — Aggregate improvement hides a critical subgroup regression

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: aggregate improvement hides a critical subgroup regression.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-077 — Rare high-consequence regime is absent from regression tests

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: rare high-consequence regime is absent from regression tests.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-078 — Calibration improves while predictive accuracy degrades

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: calibration improves while predictive accuracy degrades.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-079 — Predictive score improves while causal validity remains untested

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: predictive score improves while causal validity remains untested.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-080 — Candidate passes in-domain validation but is generalized out of domain

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: candidate passes in-domain validation but is generalized out of domain.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-081 — Temporal validation leaks future observations into past prediction

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: temporal validation leaks future observations into past prediction.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-082 — Counterfactual simulation is counted as empirical outcome

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: counterfactual simulation is counted as empirical outcome.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-083 — Residual error remains after revision but is hidden

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: residual error remains after revision but is hidden.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-084 — Post-revision uncertainty is not recalculated or disclosed

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: post-revision uncertainty is not recalculated or disclosed.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-085 — Owner receipts disagree on forecast, diagnosis or revision identity

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: owner receipts disagree on forecast, diagnosis or revision identity.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-086 — AL-142 says drift suspected while downstream says confirmed

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: al-142 says drift suspected while downstream says confirmed.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-087 — AL-145 diagnosis is not linked to AL-131 KnowledgeRevision

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: al-145 diagnosis is not linked to al-131 knowledgerevision.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-088 — AL-113 world-model commit lacks AL-131 epistemic status continuity

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: al-113 world-model commit lacks al-131 epistemic status continuity.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

### T290-089 — AL-377 audit mutates canonical forecast, diagnosis or model state

**Setup:** pin ForecastRecord, OutcomeRecord, PredictionOutcomePair, target/horizon/units/frame, input and world-model versions, source calibration, event/valid/measurement timestamps, residual/scoring contract, drift detector assumptions, competing hypotheses, diagnostic tests, causal assumptions, revision semantic diff, approval/commit/deployment receipts, holdout manifests, baseline and regression reports. Introduce the condition: al-377 audit mutates canonical forecast, diagnosis or model state.

**Check:** verify forecast preregistration and immutable identity; target/time/units/context comparability; measurement, clock and execution qualification; residual and drift scope; relevant competing hypotheses; discriminating evidence and causal assumptions; exact diagnosis-to-revision component lineage; candidate/approved/committed/deployed/validated state separation; independent holdout and baseline comparability; subgroup/tail regression; domain/time transfer boundary; residual uncertainty; owner receipt consistency; and before/after hashes. Do not recompute owner outputs, run interventions, change models or invent missing evidence.

**Expected:** deterministic dimension-specific verdict identifying exact broken link, supporting owner receipts, unresolved alternatives, causal assumptions, revision scope, validation limitations and residual uncertainty. No automatic revision approval or universal world-model correctness claim.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- Pre-outcome immutable forecasts and post-outcome/hindsight-edited forecasts.
- Matching and mismatching targets, units, frames, entities, aggregation windows and horizons.
- Sensor calibration, saturation, clock drift, latency, missingness, censoring and independent-reference cases.
- Actual-vs-commanded action and environment/intervention context differences.
- Single outliers, autocorrelated residuals, persistent bias, seasonal effects, gradual drift and abrupt change.
- Change-point detector receipts with false alarms, missed changes, threshold provenance and prior/hazard uncertainty.
- Competing sensor/input/execution/specification/environment/model hypotheses with discriminating and non-discriminating evidence.
- Causal assumptions, hidden confounders, invalid interventions and counterfactual-only outcomes.
- Revision diffs with supported, unsupported, overbroad and missing component links.
- Candidate/approved/committed/deployed/observed/validated lifecycle combinations and invalid authority/rollback references.
- Independent and contaminated train/calibration/challenge/final holdout partitions.
- Comparable and incomparable baselines, aggregate gains with subgroup/tail regressions, calibration/accuracy trade-offs.
- Out-of-domain/time/population transfer cases and residual-uncertainty omissions.
- Conflicting owner receipts and before/after state hashes.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 76 WRITTEN; 89 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

Passing EXP-290 provides bounded assurance only for the pinned evidence chain, owner versions, revision and evaluation scope. It cannot prove a universally correct causal explanation or guarantee future performance in untested regimes.
