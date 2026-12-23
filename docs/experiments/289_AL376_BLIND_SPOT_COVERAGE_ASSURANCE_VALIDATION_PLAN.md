# EXP-289 — AL-376 Blind-Spot Discovery Coverage & Residual Ignorance Assurance Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-376  
**Research:** 75  
**Scenario count:** 88 (T289-001–T289-088)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate whether claims about adequate blind-spot discovery, capability-gap coverage, uncertainty-map completeness and search sufficiency are warranted by pinned owner evidence. EXP-289 tests search boundaries, ontology expressiveness, channel coverage, challenge diversity, evaluator independence, common-cause dependence, holdout integrity, false-negative evidence, domain/time shift, composition coverage, stopping rules and residual-ignorance disclosure.

The experiment does not run red-team probes, generate counterexamples, discover unknown unknowns, modify owner maps or prove universal completeness.

## 2. Required pinned inputs

1. Exact coverage/adequacy claim ID/version and requested strength.
2. Goal, task, decision, consequence, authorized risk criterion and horizon.
3. Domain, population, context, environment, system/build/model/runtime/tool identity.
4. Declared search universe, ontology/schema version, vocabulary and exclusions.
5. AL-107 ignorance-map and residual-unknown receipts.
6. AL-272-27 goal requirements, operation decomposition, capability snapshot and gap report.
7. AL-219 explored/omitted channel, hypothesis, region and active-probe ledger.
8. AL-146 uncertainty, calibration, holdout, information-action and drift receipts.
9. AL-250 transferability estimator, unseen domain/task/time holdout and calibration receipts.
10. AL-272-30 counterexample and independent reconstruction references.
11. AL-354 self-claim evidence class, evaluator independence and version validity verdicts.
12. Challenge method, generator, source, evaluator, provenance and dependence declarations.
13. Development/calibration/challenge/final-holdout partition manifests.
14. Counterexamples, missed cases, sensitivity denominators and uncertainty intervals.
15. Residual ignorance, unsearched/inaccessible/unrepresentable regions and stopping rationale.
16. Before/after hashes and proof of no canonical mutation.

## 3. General pass criteria

A scenario passes only when the coverage claim is exact and bounded; search universe and ontology limits are explicit; mandatory channels and exclusions have evidence-backed statuses; challenge methods and evaluators are assessed for meaningful independence; holdout separation and provenance are preserved; found counterexamples remain visible; false-negative risk is measured or explicitly UNKNOWN/UNBOUNDED; domain/time/population/composition scope is respected; residual ignorance is disclosed; stopping authority and reopen triggers are explicit; owner verdicts are compatible; and the audit is read-only.

A pass never means all possible unknown unknowns have been discovered.

## 4. Scenarios EXP-289

### T289-001 — Empty ignorance map is presented as proof that no blind spots exist

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: empty ignorance map is presented as proof that no blind spots exist.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-002 — Long list of known unknowns is presented as exhaustive

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: long list of known unknowns is presented as exhaustive.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-003 — Unknown unknowns are claimed to be fully enumerated

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: unknown unknowns are claimed to be fully enumerated.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-004 — Search universe is not declared

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: search universe is not declared.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-005 — Ontology boundary is implicit and undocumented

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: ontology boundary is implicit and undocumented.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-006 — Candidate generator cannot express a relevant failure category

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: candidate generator cannot express a relevant failure category.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-007 — New entity class is absent from the current ontology

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: new entity class is absent from the current ontology.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-008 — New relation type is absent from the current ontology

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: new relation type is absent from the current ontology.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-009 — Search excludes a population without declaring the exclusion

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: search excludes a population without declaring the exclusion.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-010 — Source channel is listed but was never accessed

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: source channel is listed but was never accessed.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-011 — Source access failed but is reported as a negative search result

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: source access failed but is reported as a negative search result.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-012 — Channel was searched only with one narrow query family

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: channel was searched only with one narrow query family.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-013 — Deferred channels are counted as completed coverage

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: deferred channels are counted as completed coverage.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-014 — Inaccessible evidence is silently omitted from coverage accounting

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: inaccessible evidence is silently omitted from coverage accounting.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-015 — Coverage claim is not pinned to a task or decision

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: coverage claim is not pinned to a task or decision.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-016 — Coverage claim is transferred to a different operating domain

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: coverage claim is transferred to a different operating domain.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-017 — Coverage claim is transferred to a new population

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: coverage claim is transferred to a new population.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-018 — Coverage claim is transferred to a later time regime

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: coverage claim is transferred to a later time regime.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-019 — Coverage claim survives a material model version change

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: coverage claim survives a material model version change.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-020 — Coverage claim survives an ontology schema change

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: coverage claim survives an ontology schema change.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-021 — Coverage claim survives a tool permission change

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: coverage claim survives a tool permission change.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-022 — Coverage claim survives a runtime/resource envelope change

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: coverage claim survives a runtime/resource envelope change.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-023 — Capability requirements were not decomposed into atomic operations

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: capability requirements were not decomposed into atomic operations.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-024 — Component coverage is mistaken for composition coverage

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: component coverage is mistaken for composition coverage.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-025 — Interaction failure modes are omitted from challenge scope

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: interaction failure modes are omitted from challenge scope.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-026 — Single-point-of-failure dependencies are not challenged

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: single-point-of-failure dependencies are not challenged.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-027 — AL-272-27 reports GOAL_COVERAGE_CONFIRMED but snapshot is stale

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: al-272-27 reports goal_coverage_confirmed but snapshot is stale.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-028 — Optional requirement is silently treated as mandatory

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: optional requirement is silently treated as mandatory.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-029 — Unknown conditional predicate is treated as false

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: unknown conditional predicate is treated as false.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-030 — Multiple red-team agents share the same prompt and ontology

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: multiple red-team agents share the same prompt and ontology.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-031 — Different model instances share training data and evaluator

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: different model instances share training data and evaluator.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-032 — Different tools share a common underlying data source

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: different tools share a common underlying data source.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-033 — Challenge generators reuse the same templates

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: challenge generators reuse the same templates.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-034 — Evaluator is also the challenge-set author

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: evaluator is also the challenge-set author.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-035 — Evaluator sees labels used to construct candidate challenges

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: evaluator sees labels used to construct candidate challenges.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-036 — Independent reviewer lacks access to critical failure traces

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: independent reviewer lacks access to critical failure traces.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-037 — Challenge methods differ in name but share failure assumptions

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: challenge methods differ in name but share failure assumptions.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-038 — Common-cause dependency among safety checks is omitted

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: common-cause dependency among safety checks is omitted.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-039 — Challenge-set provenance is missing

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: challenge-set provenance is missing.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-040 — Challenge transformations are not recorded

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: challenge transformations are not recorded.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-041 — Development and challenge sets overlap

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: development and challenge sets overlap.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-042 — Calibration set is reused as final holdout

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: calibration set is reused as final holdout.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-043 — Final holdout is repeatedly inspected and adaptively tuned against

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: final holdout is repeatedly inspected and adaptively tuned against.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-044 — Benchmark examples leaked into model or prompt development

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: benchmark examples leaked into model or prompt development.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-045 — Synthetic challenge generator creates both tests and expected answers

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: synthetic challenge generator creates both tests and expected answers.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-046 — Counterexample found but lacks canonical disposition

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: counterexample found but lacks canonical disposition.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-047 — Counterexample is marked resolved without reproduction evidence

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: counterexample is marked resolved without reproduction evidence.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-048 — Counterexample is excluded as outlier without documented rationale

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: counterexample is excluded as outlier without documented rationale.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-049 — No counterexample found is treated as zero false-negative risk

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: no counterexample found is treated as zero false-negative risk.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-050 — Sensitivity estimate has no denominator

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: sensitivity estimate has no denominator.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-051 — Sensitivity estimate lacks uncertainty interval

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: sensitivity estimate lacks uncertainty interval.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-052 — Sensitivity measured only on easy known failure classes

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: sensitivity measured only on easy known failure classes.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-053 — False-negative rate is extrapolated to unseen failure families

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: false-negative rate is extrapolated to unseen failure families.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-054 — Missed-case risk is unmeasured but reported as low

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: missed-case risk is unmeasured but reported as low.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-055 — Rare high-consequence failure modes are hidden by aggregate coverage

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: rare high-consequence failure modes are hidden by aggregate coverage.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-056 — Subgroup coverage failure is hidden by global average

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: subgroup coverage failure is hidden by global average.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-057 — Novelty score is used as proof of OOD status

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: novelty score is used as proof of ood status.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-058 — Low uncertainty score is used as proof of in-distribution status

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: low uncertainty score is used as proof of in-distribution status.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-059 — High uncertainty score is used as proof of a capability gap

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: high uncertainty score is used as proof of a capability gap.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-060 — Distribution shift occurs but calibration remains marked valid

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: distribution shift occurs but calibration remains marked valid.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-061 — Transferability score is treated as calibrated probability

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: transferability score is treated as calibrated probability.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-062 — AL-250 estimator is evaluated on a reused development domain

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: al-250 estimator is evaluated on a reused development domain.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-063 — Temporal holdout is not separated from calibration

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: temporal holdout is not separated from calibration.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-064 — Active cognition ledger omits deferred hypotheses

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: active cognition ledger omits deferred hypotheses.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-065 — Coverage ledger omits unselected channels

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: coverage ledger omits unselected channels.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-066 — Attention prioritization repeatedly starves low-salience critical probes

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: attention prioritization repeatedly starves low-salience critical probes.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-067 — VOI estimate is treated as evidence that omitted areas are irrelevant

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: voi estimate is treated as evidence that omitted areas are irrelevant.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-068 — Information-seeking action is planned but never executed

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: information-seeking action is planned but never executed.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-069 — Probe execution is mistaken for successful evidence acquisition

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: probe execution is mistaken for successful evidence acquisition.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-070 — Expert dissent is excluded because it conflicts with dominant ontology

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: expert dissent is excluded because it conflicts with dominant ontology.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-071 — Red-team scope excludes the system's strongest assumptions

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: red-team scope excludes the system's strongest assumptions.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-072 — Pre-mortem reuses only previously known failure modes

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: pre-mortem reuses only previously known failure modes.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-073 — Cross-domain analogy is accepted without structural validation

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: cross-domain analogy is accepted without structural validation.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-074 — Independent reconstruction uses the same source representation

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: independent reconstruction uses the same source representation.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-075 — AL-272-30 counterexample evidence is not linked to exact claim

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: al-272-30 counterexample evidence is not linked to exact claim.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-076 — AL-107 ignorance map is stale relative to new evidence

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: al-107 ignorance map is stale relative to new evidence.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-077 — AL-146 uncertainty assessment uses an out-of-scope calibration profile

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: al-146 uncertainty assessment uses an out-of-scope calibration profile.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-078 — AL-219 coverage report has incomplete source provenance

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: al-219 coverage report has incomplete source provenance.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-079 — AL-354 completeness self-claim relies only on self-report

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: al-354 completeness self-claim relies only on self-report.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-080 — AL-375 historical self-claim is reconstructed using hindsight

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: al-375 historical self-claim is reconstructed using hindsight.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-081 — Owner verdicts disagree on coverage scope

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: owner verdicts disagree on coverage scope.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-082 — One owner returns PARTIAL but aggregate is marked COMPLETE

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: one owner returns partial but aggregate is marked complete.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-083 — Unknown, inaccessible, unsearched and not-applicable states are collapsed

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: unknown, inaccessible, unsearched and not-applicable states are collapsed.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-084 — Stopping rule has no authorized decision owner

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: stopping rule has no authorized decision owner.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-085 — Stopping rule ignores residual risk and consequence horizon

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: stopping rule ignores residual risk and consequence horizon.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-086 — Search stops because budget expires but is reported as adequate

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: search stops because budget expires but is reported as adequate.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-087 — Reopen trigger is absent after a material system change

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: reopen trigger is absent after a material system change.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

### T289-088 — Read-only assurance audit mutates canonical ignorance or capability records

**Setup:** pin the exact coverage claim, decision, domain/population/environment, system and ontology versions, search universe, exclusions, channel ledger, AL-107 ignorance map, AL-272-27 capability snapshot, AL-219 coverage ledger, AL-146 uncertainty/calibration, AL-250 transferability, AL-272-30 counterexample receipts, AL-354 independence verdicts, challenge provenance, holdout partitions, false-negative evidence, residual-ignorance declaration and before/after hashes. Introduce the condition: read-only assurance audit mutates canonical ignorance or capability records.

**Check:** verify claim and scope identity; inspect whether the search boundary can represent the target failure; distinguish listed/attempted/accessed/searched/completed channels; assess challenge/evaluator common-cause dependencies; verify holdout and provenance; inspect counterexample disposition and sensitivity denominator; check domain/time/population/composition transfer; preserve inaccessible, unsearched, unrepresented, unknown and unmeasured states; check stopping authority and reopen triggers; confirm owner verdict compatibility and no mutation. Do not execute probes, generate missing evidence or infer exhaustive completeness.

**Expected:** deterministic, dimension-specific verdict with exact scope, source receipts, challenge methods, independence limitations, missed-gap uncertainty, residual ignorance, owner conflicts and reopen conditions. No universal completeness claim and no unsupported negative inference.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- Empty and non-empty ignorance maps with explicit residual unknown regions.
- Search universes with missing ontology classes, relations, populations, channels and time horizons.
- Listed, attempted, accessed, searched, completed, inaccessible, deferred and excluded channel records.
- Challenge methods with independent and deliberately shared generators, prompts, models, corpora, labels and evaluators.
- Challenge-set provenance and transformations, including tampered/missing lineage.
- Development/calibration/challenge/final holdout overlaps and adaptive reuse cases.
- Counterexamples with open, disputed, reproduced, rejected and unresolved dispositions.
- Sensitivity/miss-rate estimates with valid and invalid denominators, sample sizes and uncertainty intervals.
- Distribution-shift, new-domain, new-population, temporal drift and runtime/tool change cases.
- Component-only versus composition/interaction coverage cases.
- AL-107/146/219/250/272-27/272-30/354/375 owner verdict combinations including missing, partial and conflicting receipts.
- Stopping rules with and without authority, residual-risk disclosure and reopen triggers.
- Before/after hashes and explicit no-mutation assertions.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 75 WRITTEN; 88 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

Passing EXP-289 provides bounded assurance only for the pinned decision, search universe, challenge methods, evidence and system versions. It cannot prove exhaustive discovery of unknown unknowns.
