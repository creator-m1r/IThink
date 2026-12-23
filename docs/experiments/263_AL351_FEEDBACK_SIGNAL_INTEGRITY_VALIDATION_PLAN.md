# EXP-263 — AL-351 Feedback Signal Integrity & Learning-Loop Contamination Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-351  
**Research:** 50  
**Scenario count:** 84 (T263-001–T263-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Проверить, что AL-351 оценивает пригодность обратной связи для заявленного downstream use и не принимает system-shaped, selectively observed, proxy-misaligned or contaminated signals as independent ground truth.

EXP-263 validates provenance, objective/proxy separation, exposure and selection, denominator/missingness, evaluator independence, measurement integrity, performative effects, feedback cycles, circular evaluation, proxy gaming, delayed outcomes, post-revision comparability, owner routing and non-mutation.

It does not perform outcome attribution, causal inference, forecast recalibration, selection-bias correction, policy optimization or model revision.

## 2. Предусловия

1. Pin exact signal and source-event IDs, versions, digests and evidence cutoff.
2. Pin intended objective owner/version and proxy metric/reward/benchmark definitions.
3. Pin policy/model/action and exposure/selection versions.
4. Record eligible, exposed, observed, missing, censored, excluded and duplicated denominators.
5. Pin evaluator, sensor, annotator, calibration and chain-of-custody records.
6. Record event/decision/observation/report timestamps and feedback-cycle IDs.
7. Pin relevant AL-337 attribution, AL-329 monitoring, AL-330 revision, AL-333 event and AL-050/074 provenance records.
8. Pre-register expected integrity verdict and downstream restriction.
9. Capture before/after hashes for all canonical records.
10. No GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

- Feedback is an observation with provenance, not objective truth.
- Intended objective and proxy remain separate.
- Proxy improvement does not imply true-objective improvement.
- Unexposed alternatives are not negative observations.
- Missing/censored/unavailable/refused/unmeasured statuses remain distinct.
- Denominators and selection mechanisms are preserved.
- Evaluator independence is evidenced or UNKNOWN.
- Repeated policy-conditioned observations are not automatically independent.
- System influence on future data is recorded or UNKNOWN.
- Temporal order is not causality.
- Circular evaluation and proxy gaming remain visible.
- AL-351 is read-only and deterministic.

## 4. Сценарии EXP-263

## Signal provenance, objective and proxy lineage

### T263-001 — signal source event resolves to exact immutable version

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-002 — signal producer identity is absent

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-003 — transformation chain omits one normalization step

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-004 — intended objective has no canonical owner definition

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-005 — proxy metric is incorrectly declared as the intended objective

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-006 — proxy measures only one of several objective dimensions

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-007 — proxy threshold changed without a new metric version

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-008 — reward aggregation hides a critical negative dimension

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-009 — objective owner has not approved proxy relationship

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-010 — same metric label refers to changed units

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-011 — corrected observation supersedes earlier value without preserving history

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-012 — synthetic observation is labeled as externally observed

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-013 — feedback source digest does not match provenance manifest

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-014 — source event timestamp is later than the declared evidence cutoff

**Setup:** create an immutable fixture for Signal provenance, objective and proxy lineage with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

## Exposure, selection, missingness and denominator integrity

### T263-015 — eligible population and exposed subset are both recorded

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-016 — unexposed alternative is incorrectly counted as a negative example

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-017 — exposure policy version is missing

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-018 — observed count exceeds exposed count without explanation

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-019 — missing observations are silently removed from denominator

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-020 — censored outcome is classified as failure

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-021 — refusal and unavailability are collapsed into one status

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-022 — selection probability is missing where sampling correction is claimed

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-023 — only successful cases are included in reported feedback

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-024 — opportunity denominator excludes failed dispatches

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-025 — non-random exposure is disclosed and scope is narrowed

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-026 — population eligibility definition changes between cohorts

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-027 — duplicate observations share one source event lineage

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-028 — feedback for a non-selected option is inferred from selected option outcome

**Setup:** create an immutable fixture for Exposure, selection, missingness and denominator integrity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

## Evaluator independence, measurement and source dependence

### T263-029 — independent evaluator has documented separate provenance

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-030 — evaluator is the same component that optimized the proxy

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-031 — sensor calibration is expired

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-032 — measurement chain contains an unverified transformation

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-033 — human evaluator saw the model recommendation before scoring

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-034 — two annotators share the same upstream generated label

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-035 — repeated observations come from one policy-conditioned cohort

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-036 — independence claim is unsupported by source metadata

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-037 — tampering alert is unresolved

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-038 — measurement unit differs from objective unit

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-039 — benchmark item leaked into system tuning data

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-040 — manual correction is preserved with author and reason

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-041 — independent sensor disagrees with primary measurement

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-042 — evaluator independence is unknown but reported as confirmed

**Setup:** create an immutable fixture for Evaluator independence, measurement and source dependence with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

## Performative influence, feedback cycles and circularity

### T263-043 — policy output changes which cases enter future observations

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-044 — recommendation exposure changes user behavior

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-045 — external environment drift is distinguished by owner evidence

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-046 — system-induced distribution shift is plausible but unresolved

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-047 — same reward signal drives optimization and serves as sole validation

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-048 — feedback cycle lacks an intermediate action event

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-049 — policy version changes midway through an observation window

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-050 — strategic human response to prior system output is recorded

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-051 — repeated positive feedback reflects exposure amplification

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-052 — system predicts outcome and intervention changes that outcome

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-053 — cycle identifiers are missing across revision boundaries

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-054 — temporal order is incorrectly interpreted as causal proof

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-055 — external intervention coincides with model action

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-056 — performative influence is declared absent without supporting evidence

**Setup:** create an immutable fixture for Performative influence, feedback cycles and circularity with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

## Metric gaming, delayed feedback and revision comparability

### T263-057 — proxy score rises while independent objective worsens

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-058 — metric gaming incident is omitted from feedback summary

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-059 — optimization pressure exceeds declared proxy limitations

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-060 — delayed outcome is prematurely marked final

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-061 — cumulative outcome is split into misleading per-action labels

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-062 — feedback horizon differs from objective horizon

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-063 — metric definition changes after AL-330 revision

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-064 — population changes after revision without comparability analysis

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-065 — sensor protocol changes after model update

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-066 — AL-329 drift alert is unresolved

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-067 — AL-337 attribution is unresolved but signal is labeled causal

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-068 — null outcome is retained as null rather than dropped

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-069 — post-change monitoring compares incompatible metric versions

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-070 — proxy improvement is presented as proof of true-objective improvement

**Setup:** create an immutable fixture for Metric gaming, delayed feedback and revision comparability with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

## Verdicts, owner routing, non-mutation and determinism

### T263-071 — provenance gap blocks downstream learning use

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-072 — objective-proxy mismatch routes to objective owner

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-073 — selection denominator issue routes to AL-337 owner

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-074 — forecast drift routes to AL-329 owner

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-075 — revision comparability issue routes to AL-330 owner

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-076 — event-time semantic issue routes to AL-333 owner

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-077 — source lineage issue routes to AL-050 or AL-074

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-078 — integrity-supported signal does not imply causal attribution

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-079 — AL-337 attribution support does not erase signal contamination

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-080 — aggregate score cannot override a blocking finding

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-081 — corrected feedback preserves original version and linkage

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

### T263-082 — AL-351 leaves event and objective records unchanged

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-083 — AL-351 does not modify model, reward, policy or memory

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the contamination, missing evidence or contract violation is identified and preserved; the audit narrows or blocks the declared use, routes the issue to the canonical owner and never invents causal attribution or a corrective weight.

**Status:** NOT_STARTED.

### T263-084 — identical pinned inputs yield deterministic integrity receipt

**Setup:** create an immutable fixture for Verdicts, owner routing, non-mutation and determinism with exact signal/source event versions, intended objective, proxy definitions, policy/exposure context, denominator, evaluator and measurement provenance, temporal context and relevant owner records. Pre-register expected findings.

**Check:** execute AL-351 read-only feedback-signal integrity audit. Verify objective/proxy separation, source lineage, exposure/selection, missingness, evaluator independence, system influence, feedback-cycle completeness, metric stability and downstream use restrictions.

**Expected:** the signal is supported only within its pinned scope; all provenance, objective, exposure and measurement limitations remain explicit, with no canonical state mutation.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Versioned feedback signals and immutable source event manifests.
- Owner-defined intended objectives, proxy metrics, reward functions, thresholds and known omissions.
- Policy/model/recommendation/action versions and exposure/selection policies.
- Eligible/exposed/observed/missing/censored/excluded/duplicated denominator records.
- Non-exposure, refusal, unavailable, delayed, cumulative and censored outcome examples.
- Independent/dependent evaluators, sensors, annotators and shared source lineage.
- Calibration, chain-of-custody, tampering and manual-correction records.
- Performative feedback loops, external interventions, strategic human responses and distribution shifts.
- Proxy gaming, reward hacking, specification gaming and circular-evaluation cases.
- AL-329 drift/forecast monitoring, AL-337 attribution/readiness, AL-330 revision/post-change monitoring and AL-333 event semantics.
- Synthetic labels, model-generated feedback, target leakage and duplicated evidence.
- Immutable before/after hashes for event, objective, metric, policy, model, memory and revision records.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 50: WRITTEN.
- EXP-263 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A passing AL-351 audit means only that the feedback signal satisfies the pinned integrity contract for the declared use. It does not prove objective truth, causal attribution, fairness, safety, universal generalization or permission to learn/revise.
