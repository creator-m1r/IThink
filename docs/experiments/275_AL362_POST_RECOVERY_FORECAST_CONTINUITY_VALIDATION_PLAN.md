# EXP-275 — AL-362 Post-Recovery Forecast Continuity Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-362  
**Research:** 61  
**Scenario count:** 84 (T275-001–T275-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Validate whether pre-recovery forecasts remain historically evaluable and/or prospectively reusable after recovery, without changing immutable forecast records, issue-time assumptions, model lineage or evaluation contracts.

The test plan specifically verifies the separation of:
- historical evaluation eligibility;
- prospective reuse eligibility;
- outcome evidence availability;
- forecast applicability;
- observation quality;
- scoring validity;
- forecast-dependent hypothesis and intention impact.

EXP-275 is read-only. It must not issue forecasts, score outcomes, update beliefs, revise the World Model, change hypotheses, alter intentions/goals or authorize actions.

## 2. Предусловия

1. Pin AL-360 recovery receipt, Cognitive Identity, Runtime Epoch and restored World Model revision.
2. Pin AL-361 observation bridge for every forecast outcome source.
3. Pin immutable forecast IDs/versions, hashes, issue times and lifecycle receipts.
4. Pin issue-time knowledge cuts, historical model/method/parameter versions.
5. Pin target/outcome definitions, entity identity, units, ontology and polarity.
6. Pin forecast horizon, valid-time interval, temporal resolution and deadline.
7. Pin assumptions, context, operating mode, interventions and applicability domain.
8. Pin outcome observations, event time, arrival time, source quality and measurement uncertainty.
9. Pin scoring rule/version, reference baseline, evaluation population and protocol.
10. Pin AL-095/272-37 discrepancy, AL-176 regime and AL-217/145 causal evidence.
11. Pin dependent hypotheses/claims and intentions/goals.
12. Capture before/after canonical hashes.
13. No GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

- Forecast identity/version and issue-time knowledge cut are immutable.
- Historical and current World Model revisions are separate.
- Target, outcome semantics, horizon, resolution and assumptions remain pinned.
- Event time and arrival time are distinct.
- Expired-unobserved and censored are never treated as false.
- Late evidence is assessed against original horizon and source contract.
- Observation quality and measurement uncertainty are assessed before scoring.
- Scoring rule, baseline and evaluation population are pinned before outcome observation.
- Post-outcome forecast edits are detected.
- Prediction error, surprise, novelty and reward prediction error remain distinct.
- Forecast mismatch does not automatically imply causal mechanism failure.
- Statistical change-point evidence does not establish causal mechanism change.
- Alternative and null explanations remain visible.
- Historical evaluation and prospective reuse are separate verdicts.
- Revalidation is distinct from reissuance; new forecasts receive new IDs.
- Dependent hypotheses, intentions and goals are routed to canonical owners.
- Before/after hashes establish non-mutation.
- No forecast generation, scoring, belief/model/hypothesis/intention/goal update or action is performed.

## 4. Сценарии EXP-275

## Forecast identity and issue-time knowledge cut

### T275-001 — forecast ID is mutable after the runtime restart

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-002 — two forecast versions share an ambiguous identity

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-003 — post-outcome evidence is inserted into the issue-time knowledge cut

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-004 — historical World Model revision is replaced with the current revision

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-005 — forecast issue timestamp lacks a clock domain

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-006 — forecast target ontology changed after issue time

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-007 — forecast assumptions are missing from the immutable record

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-008 — forecast method version is unavailable

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-009 — forecast hash matches the original issue record

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-010 — two forecasts share a target but have different horizons and must remain distinct

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-011 — forecast was issued before interruption but persisted after it

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-012 — forecast lifecycle receipt conflicts with the forecast journal

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-013 — issue-time knowledge cut includes a fact first observed after forecast issue

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-014 — forecast identity and model lineage are fully pinned

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

## Target, horizon, outcome and temporal semantics

### T275-015 — forecast horizon elapsed during downtime with no outcome evidence

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-016 — outcome occurred during downtime and arrives after recovery

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-017 — event time is inside horizon but ingestion time is outside it

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-018 — forecast interval is still open after recovery

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-019 — forecast predicts a window but outcome is evaluated as an exact instant

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-020 — target entity has been merged or split in the ontology

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-021 — outcome units changed across sensor firmware epochs

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-022 — negative event evidence is interpreted as proof of non-occurrence

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-023 — outcome is partially observed due source outage

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-024 — outcome event identity is ambiguous across multiple candidates

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-025 — forecast target is a latent state but only a noisy proxy is measured

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-026 — forecast outcome is observed with a qualified source and exact temporal match

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-027 — forecast horizon expired but source retention makes outcome unavailable

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-028 — outcome is censored by the observation process

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

## Source and observation quality, late evidence

### T275-029 — AL-361 reports a source epoch change after forecast issue

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-030 — calibration changed while the forecast outcome was measured

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-031 — source cursor gap overlaps the forecast outcome interval

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-032 — late observation is within the original forecast horizon

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-033 — duplicate replay is mistaken for a second outcome event

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-034 — observation clock drift exceeds the declared uncertainty

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-035 — sensor replacement changes the measurement model

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-036 — source bridge is UNKNOWN but forecast is marked fully scored

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-037 — observation uncertainty is omitted from score interpretation

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-038 — late outcome correction arrives after a prior provisional score

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-039 — observation quality changes across the evaluation population

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-040 — event-time outcome and arrival-time record are preserved separately

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-041 — source bridge is continuous and calibration is unchanged

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-042 — observation model and quality metadata are unavailable

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

## Scoring and calibration integrity

### T275-043 — scoring rule is selected after outcome observation

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-044 — forecast probability is edited after outcome to improve score

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-045 — score direction is reversed between forecast versions

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-046 — two forecast horizons are aggregated into one score

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-047 — scores from different observation-quality regimes are compared directly

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-048 — reference baseline is missing

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-049 — evaluation population changes without a new comparison stratum

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-050 — probability forecast lacks a declared outcome event

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-051 — scoring rule is pinned and proper for the declared forecast class

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-052 — forecast score is treated as proof of causal mechanism truth

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-053 — calibration and sharpness are collapsed into one unexplained number

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-054 — measurement error changes while model forecast distribution remains constant

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-055 — null and baseline models are excluded from comparison

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-056 — historical score is recomputed with a changed scoring-rule version

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

## Discrepancy, alternative causes and model regime

### T275-057 — prediction mismatch is attributed to model failure before checking measurement quality

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-058 — single outlier is treated as a confirmed regime change

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-059 — AL-176 change-point posterior is misreported as causal mechanism proof

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-060 — AL-217 causal mechanism change is claimed without identification evidence

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-061 — changed intervention invalidates original forecast assumptions

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-062 — context changes outside applicability domain during downtime

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-063 — parameter drift is confused with structural causal change

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-064 — forecast failure is used to erase prior supporting evidence

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-065 — alternative and null hypotheses remain visible after mismatch

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-066 — prediction error and surprise are treated as identical

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-067 — forecast target matching error is mistaken for a world-model failure

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-068 — AL-095 discrepancy type and provenance are preserved without recalculation

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-069 — statistical regime evidence and causal mechanism evidence remain separate

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-070 — no discrepancy is observed but model correctness is overclaimed

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

## Hypotheses, intentions, reactivation and audit boundary

### T275-071 — hypothesis depends on a forecast whose outcome is censored

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-072 — goal rationale depends on an expired-unobserved forecast

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-073 — intention uses a forecast that is historically evaluable but contextually obsolete

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-074 — historical evaluation is eligible while prospective reuse is blocked

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-075 — prospective reuse is eligible while historical outcome remains pending

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-076 — new forecast is issued by mutating the old forecast ID

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-077 — reissued forecast receives a new ID and issue-time model revision

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-078 — AL-362 changes a canonical hypothesis while routing impact

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the forecast remains bound to its original target, horizon, assumptions and model revision; evaluation/reuse verdicts are independently and correctly scoped, with complete provenance and no unauthorized mutation.

**Status:** NOT_STARTED.

### T275-079 — AL-362 suspends an intention without owner authorization

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-080 — AL-362 updates World Model after forecast mismatch

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-081 — external-action consumer treats reuse eligibility as action authorization

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-082 — unknown outcome is converted to forecast success

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-083 — unknown context is converted to prospective reuse eligibility

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

### T275-084 — before/after canonical hashes differ after audit

**Setup:** pin one AL-360 recovery receipt, AL-361 observation bridge, immutable forecast ID/version, issue-time knowledge cut, historical/current World Model revisions, target/horizon, observation model, scoring contract, relevant AL-095/176/217 discrepancy evidence and one dependent hypothesis or intention where applicable.

**Check:** verify forecast immutability and issue-time provenance; target, horizon and outcome semantics; event-time vs arrival-time; source continuity and observation quality; censoring and late-data rules; scoring-rule and population comparability; alternative explanations; historical evaluation vs prospective reuse; owner routing and non-mutation.

**Expected:** the invalid mutation, ambiguity, censoring, observation-quality defect, context change, invalid inference or unauthorized state change is detected; historical forecast and evidence remain immutable, and unknowns are not converted into success/failure or reuse eligibility.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Immutable forecast versions and issue-time knowledge snapshots.
- Historical/current World Model and prediction method versions.
- Target entities, event definitions, units, ontology and horizon variations.
- Forecasts whose horizons elapsed during downtime, remain open, or are censored.
- Late observations, source gaps, duplicate replay, sensor replacement and calibration drift.
- Latent targets with noisy proxy measurements and explicit observation models.
- Pinned proper scoring rules, baseline models, populations and calibration evidence.
- Out-of-domain context, changed interventions and model revision cases.
- Statistical change-point and causal mechanism change evidence kept separate.
- Forecast-dependent hypotheses, claims, intentions and goals.
- Before/after hashes and owner lifecycle receipts.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 61: WRITTEN.
- EXP-275 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A passing audit applies only to the pinned forecast versions, issue-time knowledge cuts, targets/horizons, source observations, scoring contracts and consumer scope. It does not prove that the underlying predictive-processing theory is a complete biological explanation or that a historical forecast authorizes a current action.
