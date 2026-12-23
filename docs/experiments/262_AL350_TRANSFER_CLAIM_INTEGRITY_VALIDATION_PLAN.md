# EXP-262 — AL-350 Cross-Owner Transfer Claim Integrity Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-350  
**Research:** 49  
**Scenario count:** 84 (T262-001–T262-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Проверить, что AL-350 обнаруживает несогласованность между специализированными owner-issued transfer artifacts and does not inflate a transfer claim beyond its evidence.

EXP-262 covers claim identity, source-target mapping, causal assumptions, negative transfer, estimator calibration, target holdout leakage, target-local baseline alignment, validity envelopes, consumer compatibility, longitudinal evidence, replay, provenance, certificate lifecycle and non-mutation.

It does not implement transfer learning, analogical mapping, causal transportability, estimator calibration, validity certification or runtime authorization.

## 2. Предусловия

1. Pin exact transfer claim and intended use.
2. Pin AL-240 mapping, AL-249 certificate, AL-250 prediction/calibration, AL-251 lineage, AL-252 replay and AL-253/254 artifacts when applicable.
3. Pin AL-201-A44 validity envelope, AL-272-32 applicability, AL-335 consumer context and AL-338 longitudinal evidence.
4. Record source/target identity, regime, task, estimand, metric, time horizon and exclusions.
5. Freeze prediction timestamp and evidence cutoff before target outcomes.
6. Record cohort/split, independence groups, target-local baseline and all negative/null/censored outcomes.
7. Pre-register expected cross-owner verdict and discrepancy owner.
8. Capture before/after hashes for all canonical records.
9. No GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

- Owner-issued verdicts are consumed, not recalculated.
- Structural analogy does not prove target truth.
- Candidate inference remains a candidate until target evidence supports it.
- Evidence cutoff precedes target outcomes.
- Target holdout is not reused for tuning/selection without explicit invalidation.
- Target baseline and candidate share estimand, metric and conditions.
- Validity and consumer compatibility remain distinct.
- Negative, null, censored and contradictory evidence is preserved.
- Replay does not authenticate measurement.
- Unknown or owner-conflicting evidence forces abstention.
- AL-350 remains read-only and deterministic.

## 4. Сценарии EXP-262

## Claim identity, owner artifacts and regime consistency

### T262-001 — all mandatory owner artifacts resolve to pinned versions

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-002 — transfer claim references a missing AL-249 certificate

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-003 — source domain identity differs between mapping and certificate

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-004 — target domain version differs between validation and validity envelope

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-005 — analogy transfer is mislabeled as causal transportability

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-006 — domain adaptation evidence is presented as domain generalization

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-007 — few-shot target evidence is claimed as zero-shot transfer

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-008 — target operating regime is absent from the claim

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-009 — claim scope is broader than source-target mapping scope

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-010 — owner schema version is unknown or unsupported

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-011 — one owner artifact digest does not match the manifest

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-012 — mandatory owner record is missing and must remain UNKNOWN

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-013 — superseded certificate is referenced as current

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-014 — claim uses a consumer context not present in the pinned request

**Setup:** create an immutable fixture for Claim identity, owner artifacts and regime consistency with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

## Mapping, causal assumptions and negative transfer

### T262-015 — unmatched target relations are preserved in the mapping

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-016 — candidate analogy inference is treated as proven target fact

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-017 — structural mapping is one-to-many where owner contract requires one-to-one

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-018 — target causal support is outside declared transport assumptions

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-019 — confounder assumptions differ between AL-249 and target validation

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-020 — candidate invariant has no target evidence

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-021 — negative-transfer evidence is omitted from summary

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-022 — target-local baseline shows transfer candidate is worse

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-023 — source and target use different units without declared conversion

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-024 — boundary condition differs but certificate scope is unchanged

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-025 — multiple competing mappings remain unresolved

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-026 — mapping exceptions are lost in a compressed summary

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-027 — causal certificate and mapping refer to different source versions

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-028 — target mechanism contradicts transferred causal assumption

**Setup:** create an immutable fixture for Mapping, causal assumptions and negative transfer with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

## Estimator, evidence cutoff and target validation

### T262-029 — estimator prediction is frozen before target outcome

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-030 — target outcome is exposed before prediction cutoff

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-031 — target test labels are reused during hyperparameter tuning

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-032 — calibration profile does not cover target regime

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-033 — ranking score is presented as calibrated probability

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-034 — target-local baseline and candidate use different estimands

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-035 — target-local baseline uses different metric aggregation

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-036 — holdout split shares source-independence group with training data

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-037 — target validation is censored but reported as complete

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-038 — null target outcome is omitted from transfer report

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-039 — estimator version differs between forecast and replay

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-040 — evidence cutoff is missing from transfer envelope

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-041 — small target cohort is presented as decisive transfer evidence

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-042 — target holdout and development cohorts overlap

**Setup:** create an immutable fixture for Estimator, evidence cutoff and target validation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

## Validity envelope, consumer context and version compatibility

### T262-043 — target point lies inside supported validity region

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-044 — target point lies in boundary-uncertain region

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-045 — target point lies outside certified envelope

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-046 — unknown envelope region is treated as refuted region

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-047 — validity certificate intended use differs from consumer request

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-048 — consumer versions are incompatible under AL-335 declaration

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-049 — compatibility verdict is misrepresented as scientific truth

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-050 — certificate exists but consumer eligibility is denied

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-051 — validity envelope is stale after model revision

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-052 — target regime crosses a known validity boundary

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-053 — certificate tolerance is not aligned with requested metric

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-054 — consumer asks for safety-critical use absent from certificate

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-055 — version ordering is inferred from lexical version strings

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-056 — AL-201 evidence classes are collapsed into one score

**Setup:** create an immutable fixture for Validity envelope, consumer context and version compatibility with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

## Longitudinal, memory, replay and package integrity

### T262-057 — immediate acquisition is reported as delayed retention

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-058 — single successful target task is reported as far transfer

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-059 — AL-338 transfer dimensions differ from certificate scope

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-060 — post-revision regression contradicts active transfer claim

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-061 — memory evidence link points to a different hypothesis version

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-062 — AL-182 event order contradicts the frozen protocol chronology

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-063 — replay reproduces computation but not measurement authenticity

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-064 — independent reproducibility audit is missing where required

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-065 — portable package checksum mismatch is detected

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-066 — correlated evidence is presented as independent replication

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-067 — prior target exposure contaminates transfer test

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-068 — revoked certificate is retained as active

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-069 — superseding certificate fails to preserve prior decision history

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-070 — replay input digest differs from the original frozen evaluation

**Setup:** create an immutable fixture for Longitudinal, memory, replay and package integrity with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

## Conflict resolution, scope, routing and non-mutation

### T262-071 — AL-249 and AL-201 statuses conflict

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-072 — AL-250 calibration scope conflicts with target validation scope

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-073 — AL-335 incompatibility is reported without rewriting owner verdict

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-074 — AL-338 longitudinal conflict remains visible in audit

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-075 — claim scope inflation across task family is detected

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-076 — claim scope inflation across time horizon is detected

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-077 — claim scope inflation across modality is detected

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-078 — missing owner record forces abstention

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-079 — contradictory evidence is not silently averaged

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-080 — stale evidence is retained historically but excluded from current claim

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-081 — owner-specific discrepancy is routed to correct canonical owner

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

### T262-082 — AL-350 does not mutate transfer certificate or memory records

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-083 — AL-350 does not promote skill or grant runtime eligibility

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the inconsistency, limitation or missing evidence is detected, attributed to its canonical owner and preserved; AL-350 returns a bounded conflict/incomplete/stale/mismatch/unknown verdict rather than inventing agreement or broadening the claim.

**Status:** NOT_STARTED.

### T262-084 — identical pinned inputs yield deterministic integrity receipt

**Setup:** create an immutable fixture for Conflict resolution, scope, routing and non-mutation with exact transfer-claim ID/version, owner artifacts, source/target identities, evidence cutoffs, target consumer context, provenance and relevant lifecycle events. Pin all expected owner verdicts before audit.

**Check:** execute the AL-350 read-only reconciliation over owner-issued references. Compare regime, scope, versions, mapping, causal assumptions, estimator/holdout, target baseline, validity envelope, consumer compatibility, longitudinal evidence and replay lineage.

**Expected:** the integrated claim is consistent only within the exact pinned scope; all source lineage and limitations remain visible, and no canonical owner record is mutated.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Versioned transfer claims with source/target domain and intended-use scopes.
- AL-240 source-target mapping, unmatched elements, candidate inferences and negative-transfer findings.
- AL-249 causal assumptions, target validation, transfer certificates, revocation and supersession events.
- AL-250 frozen predictions, estimator versions, calibration profiles, cohort/split manifests and evidence cutoffs.
- AL-251 memory/evidence links, hypothesis versions and AL-182 event chronology.
- AL-252 replay reports and exact evaluation digests.
- AL-253 independent reproducibility findings and AL-254 package manifests/checksums.
- AL-201-A44 validity envelopes with supported/refuted/unknown regions and boundary uncertainty.
- AL-272-32 algorithm applicability and adaptation evidence.
- AL-335 consumer requests and compatibility/eligibility verdicts.
- AL-338 longitudinal acquisition, retention, interference and transfer evidence.
- AL-349 diagnostic warrant records where capability-gap claims are transfer premises.
- Target-local baselines, independent target holdouts, contaminated cohorts, censored/null outcomes and contradictory evidence.
- Immutable before/after hashes for transfer certificates, memory, skills, models, validity envelopes, policies and event ledgers.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 49: WRITTEN.
- EXP-262 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A passing AL-350 audit means only that the assembled transfer claim is internally consistent within its pinned scope and owner-issued evidence. It does not prove universal transferability, causal truth, safety or runtime authority.
