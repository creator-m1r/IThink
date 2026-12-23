# EXP-277 — AL-364 Research Action Selection Fidelity Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-364  
**Research:** 63  
**Scenario count:** 84 (T277-001–T277-084)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate alignment between exact research question, knowledge gap, declared information target, candidate universe, criterion semantics, expected outcomes, cost/risk/authority, actual acquisition and downstream relevance. EXP-277 is read-only; it does not generate/rank questions or actions, calculate scores, dispatch queries, execute experiments, change beliefs or authorize actions.

## 2. Предусловия

1. Pin Cognitive Identity, runtime epoch, context and selection episode.
2. Pin AL-234 question/priority versions and AL-353 gap-adequacy receipt.
3. Pin AL-040 design and AL-096 selection receipts.
4. Pin AL-039 VOI receipt where used and AL-272-63 acquisition lifecycle.
5. Pin AL-363 episode/protocol context and AL-130/131 provenance/revision receipts.
6. Pin hypothesis/model versions, assumptions, information target and target distribution.
7. Pin candidate manifest, generation method, universe, exclusions and deduplication records.
8. Pin outcome/measurement models and scoring/utility definitions.
9. Pin cost, risk, rights, privacy, authority and safety receipts.
10. Pin dispatch, acquisition, raw observation and evidence-handoff receipts where available.
11. Capture before/after hashes. Do not run GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

Question/goal/gap identity is versioned; information target matches the question; EIG, predictive information gain and VOI remain distinct; candidate boundary/truncation/exclusions are visible; source independence is provenance-based; model/measurement limits remain explicit; costs and risks are complete; rights/safety/authority are admissibility constraints; incomparable candidates remain incomparable; planned/actual acquisition are distinct; missing/censored/failed/null outcomes remain distinct; downstream utility claims require evidence; stopping criteria are declared; audit is read-only.

## 4. Сценарии EXP-277

### Question and goal lineage

#### T277-001 — Question version changed after scoring

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: question version changed after scoring.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-002 — Selected action uses superseded question

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: selected action uses superseded question.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-003 — Goal link missing

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: goal link missing.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-004 — High priority without decision relevance

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: high priority without decision relevance.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-005 — AL-353 gap receipt absent

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: al-353 gap receipt absent.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-006 — Gap closed but action remains active

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: gap closed but action remains active.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-007 — Hypothesis set changed after ranking

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: hypothesis set changed after ranking.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

### Information target and criterion semantics

#### T277-008 — Information target undeclared

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: information target undeclared.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-009 — Parameter entropy used for predictive objective

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: parameter entropy used for predictive objective.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-010 — EIG mislabeled as VOI

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: eig mislabeled as voi.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-011 — VOI lacks utility/loss model

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: voi lacks utility/loss model.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-012 — Predictive target distribution absent

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: predictive target distribution absent.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-013 — Candidate manifest omits generation method

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: candidate manifest omits generation method.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

### Candidate manifest and provenance

#### T277-014 — Candidate universe silently truncated

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: candidate universe silently truncated.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-015 — Source class excluded without reason

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: source class excluded without reason.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-016 — Never-generated candidate recorded as rejected

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: never-generated candidate recorded as rejected.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-017 — Candidate ID collision

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: candidate id collision.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-018 — Two URLs share one underlying source

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: two urls share one underlying source.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-019 — Dataset is transformed duplicate

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: dataset is transformed duplicate.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-020 — Citation graph reveals shared primary source

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: citation graph reveals shared primary source.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-021 — Only one acquisition channel considered

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: only one acquisition channel considered.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

### Measurement and model adequacy

#### T277-022 — Contradictory source class omitted

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: contradictory source class omitted.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-023 — Outcome model omits plausible null

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: outcome model omits plausible null.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-024 — Measurement model assumes perfection

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: measurement model assumes perfection.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-025 — Instrument calibration stale

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: instrument calibration stale.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-026 — Candidate cannot distinguish hypotheses

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: candidate cannot distinguish hypotheses.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-027 — Sensor cannot observe target variable

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: sensor cannot observe target variable.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-028 — Model excludes known alternative

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: model excludes known alternative.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-029 — Ranking sensitive to small prior change

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: ranking sensitive to small prior change.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-030 — Approximation error omitted

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: approximation error omitted.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

### Cost, risk, rights and authority

#### T277-031 — EIG computation cost omitted

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: eig computation cost omitted.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-032 — Criteria use incompatible units

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: criteria use incompatible units.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-033 — Hidden scalarization weights alter ranking

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: hidden scalarization weights alter ranking.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-034 — Candidates are Pareto-incomparable

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: candidates are pareto-incomparable.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-035 — Human review cost omitted

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: human review cost omitted.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-036 — Latency makes action stale

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: latency makes action stale.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-037 — Compute/energy budget exceeded

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: compute/energy budget exceeded.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-038 — Data license forbids acquisition

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: data license forbids acquisition.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-039 — Privacy constraint missing

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: privacy constraint missing.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-040 — Safety owner receipt missing

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: safety owner receipt missing.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-041 — Authority narrower than query scope

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: authority narrower than query scope.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-042 — Consent required but absent

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: consent required but absent.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

### Bias, exploration and stability

#### T277-043 — Convenience dominates relevance

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: convenience dominates relevance.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-044 — Favored hypothesis gets confirmatory queries only

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: favored hypothesis gets confirmatory queries only.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-045 — Disconfirming query excluded without rationale

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: disconfirming query excluded without rationale.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-046 — Exploration conflicts with current goal

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: exploration conflicts with current goal.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-047 — Exploration budget not pinned

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: exploration budget not pinned.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-048 — Ranking changes under noise interval

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: ranking changes under noise interval.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-049 — Source availability changes before dispatch

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: source availability changes before dispatch.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

### Dispatch and actual acquisition

#### T277-050 — Permission expires before dispatch

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: permission expires before dispatch.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-051 — Dispatched query differs from selected action

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: dispatched query differs from selected action.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-052 — Actual dataset differs from selected dataset

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: actual dataset differs from selected dataset.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-053 — Acquisition transformation unrecorded

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: acquisition transformation unrecorded.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-054 — Timeout leaves execution state unknown

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: timeout leaves execution state unknown.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-055 — Failed acquisition treated as null result

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: failed acquisition treated as null result.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-056 — No data returned treated as negative evidence

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: no data returned treated as negative evidence.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-057 — Censored observation treated as absence

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: censored observation treated as absence.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

### Outcome, evidence handoff and decision relevance

#### T277-058 — Duplicate result counted as novel

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: duplicate result counted as novel.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-059 — Actual result attributed to wrong action

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: actual result attributed to wrong action.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-060 — Evidence handoff loses provenance

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: evidence handoff loses provenance.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-061 — Belief update lacks canonical owner receipt

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: belief update lacks canonical owner receipt.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-062 — Decision unchanged despite EIG gain

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: decision unchanged despite eig gain.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-063 — Prediction metric fails to improve

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: prediction metric fails to improve.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-064 — Stopping rule absent

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: stopping rule absent.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

### Stopping, replication and changing conditions

#### T277-065 — Stopping threshold silently changed

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: stopping threshold silently changed.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-066 — Acquisition continues after marginal value turns negative

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: acquisition continues after marginal value turns negative.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-067 — Repeated query lacks replication rationale

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: repeated query lacks replication rationale.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-068 — Independent replication mistaken for duplicate

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: independent replication mistaken for duplicate.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-069 — Candidate becomes unsafe after environment change

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: candidate becomes unsafe after environment change.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-070 — Candidate inaccessible but remains selectable

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: candidate inaccessible but remains selectable.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-071 — Owner conflicts resolved by recency only

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: owner conflicts resolved by recency only.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-072 — Unknown source independence treated as independent

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: unknown source independence treated as independent.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

### Conflicts, unknowns and non-mutation

#### T277-073 — Before/after hashes differ

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: before/after hashes differ.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-074 — Audit attempts to change question priority

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: audit attempts to change question priority.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-075 — Audit attempts to dispatch acquisition

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: audit attempts to dispatch acquisition.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-076 — Global optimality claimed outside candidate universe

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: global optimality claimed outside candidate universe.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-077 — Audit result reused for another question version

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: audit result reused for another question version.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-078 — Unspecified selection state remains explicitly unknown

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: unspecified selection state remains explicitly unknown.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-079 — Unspecified selection state remains explicitly unknown

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: unspecified selection state remains explicitly unknown.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-080 — Unspecified selection state remains explicitly unknown

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: unspecified selection state remains explicitly unknown.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-081 — Unspecified selection state remains explicitly unknown

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: unspecified selection state remains explicitly unknown.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-082 — Unspecified selection state remains explicitly unknown

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: unspecified selection state remains explicitly unknown.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-083 — Unspecified selection state remains explicitly unknown

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: unspecified selection state remains explicitly unknown.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

#### T277-084 — Unspecified selection state remains explicitly unknown

**Setup:** pin the selection episode, canonical question/gap, hypothesis/model versions, information target, candidate manifest, selected action and applicable owner receipts. Introduce the condition: unspecified selection state remains explicitly unknown.

**Check:** verify version lineage, criterion and assumptions, provenance, cost/risk/authority, actual-vs-planned acquisition where applicable, audit scope and non-mutation.

**Expected:** detect and report the condition without inventing missing state, silently changing owner records, conflating information gain with decision value or authorizing execution.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Versioned question/goal/gap records with priority changes.
- AL-353 adequacy findings and explicit UNKNOWN observability.
- Competing hypothesis/model versions including out-of-model alternatives.
- Candidate manifests with omitted, truncated, rejected, unavailable and duplicate candidates.
- Provenance graphs with shared sources and dependent transformations.
- EIG, predictive information gain and VOI records with mismatched targets/units.
- Expected outcomes with measurement noise, missingness, censoring and invalid observations.
- Costs across money, compute, energy, latency, human review and integration.
- Risk, rights, consent, safety and authority receipts, including stale/absent permissions.
- Ranking perturbations, approximation error and incomparable candidate sets.
- Plan-time vs dispatch-time environment/permission changes.
- Planned/actual query, dataset, transformation and execution mismatches.
- Positive, null, negative, inconclusive, missing, failed, inaccessible and duplicate outcomes.
- Downstream prediction/decision metrics and stopping-rule records.
- Before/after hashes and conflicting owner receipts.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 63 WRITTEN; 84 scenarios documented, NOT_STARTED; owner review NOT_STARTED; API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

A passing audit applies only to the pinned episode and declared candidate universe. It does not prove global optimality, scientific truth, model completeness or authorization to execute.
