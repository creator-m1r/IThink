# EXP-279 — AL-366 Invariant Claim Evidence Coverage & Counterexample Disposition Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-366  
**Research:** 65  
**Scenario count:** 84 (T279-001–T279-084)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate whether an invariant claim's exact definition, evidence manifest, environment coverage, transformations, warrant class, counterexample dispositions, scope history and downstream use are mutually consistent.

EXP-279 is read-only. It does not discover invariants, construct abstractions, generate counterexamples, run experiments, prove claims, revise scope, update beliefs or authorize use.

## 2. Required pinned inputs

1. Cognitive Identity, runtime epoch and audit episode.
2. Canonical invariant/generalization claim ID and exact version.
3. Owner, discovery activity, algorithm/tool version and configuration.
4. Formal statement, operational definition, claim type and epistemic status.
5. Pre-validation scope, transformation family, assumptions and applicability envelope.
6. Abstraction mapping/path and concrete case references.
7. Evidence manifest with source lineage and dependence groups.
8. Environment/cohort/site/instrument/measurement metadata.
9. Discovery, tuning, holdout, external validation and replication boundaries.
10. Proof/test/model-checker/statistical/causal owner receipts.
11. All failed, aborted, censored, inconclusive and successful test runs.
12. Counterexample records, reproduction results and owner dispositions.
13. Scope revisions and their timestamps.
14. Downstream consumer references and their required scope.
15. Before/after hashes. Do not run GitHub Actions/CI during intermediate steps.

## 3. General pass criteria

A scenario passes only when the report preserves exact versions and evidence lineage; distinguishes claim classes and warrant semantics; exposes dependence, coverage and selection; retains failed tests and counterexamples; distinguishes abstract from concrete witnesses; keeps predeclared and post-hoc scope separate; does not overstate statistical/formal/causal guarantees; routes findings to canonical owners; and proves no mutation.

## 4. Scenarios EXP-279

### Identity, scope and claim semantics

#### T279-001 — Claim identity and definition conflict

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: claim identity and definition conflict.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-002 — Claim type is missing

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: claim type is missing.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-003 — Mixed claim contains predictive and causal parts

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: mixed claim contains predictive and causal parts.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-004 — Owner version is stale

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: owner version is stale.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-005 — Discovery algorithm version is missing

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: discovery algorithm version is missing.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-006 — Formal definition changed after discovery

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: formal definition changed after discovery.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-007 — Pre-validation scope timestamp is missing

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: pre-validation scope timestamp is missing.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-008 — Scope was narrowed after observing a counterexample

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: scope was narrowed after observing a counterexample.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-009 — Transformation family is unspecified

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: transformation family is unspecified.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-010 — Transformation closure is assumed but not demonstrated

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: transformation closure is assumed but not demonstrated.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

### Environment and evidence independence

#### T279-011 — Only one environment was tested

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: only one environment was tested.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-012 — Many environments share the same source dataset

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: many environments share the same source dataset.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-013 — Different sites use the same instrument and pipeline

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: different sites use the same instrument and pipeline.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-014 — Environment diversity ignores a relevant mechanism

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: environment diversity ignores a relevant mechanism.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-015 — Intervention family does not perturb the suspected confounder

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: intervention family does not perturb the suspected confounder.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-016 — Validation data were used during candidate selection

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: validation data were used during candidate selection.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-017 — Holdout split was changed after outcome inspection

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: holdout split was changed after outcome inspection.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-018 — External replication cohort is not independent

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: external replication cohort is not independent.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-019 — Failed tests are omitted from evidence manifest

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: failed tests are omitted from evidence manifest.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-020 — Aborted runs are silently discarded

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: aborted runs are silently discarded.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

### Counterexamples and disposition

#### T279-021 — Censored observations are treated as absent failures

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: censored observations are treated as absent failures.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-022 — Counterexample has no raw source reference

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: counterexample has no raw source reference.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-023 — Counterexample claim version does not match

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: counterexample claim version does not match.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-024 — Counterexample is not reproducible

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: counterexample is not reproducible.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-025 — Counterexample is classified as artifact without feasibility test

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: counterexample is classified as artifact without feasibility test.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-026 — Abstract witness is treated as concrete counterexample

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: abstract witness is treated as concrete counterexample.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-027 — Concrete witness is dismissed as abstraction artifact

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: concrete witness is dismissed as abstraction artifact.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-028 — Counterexample lies within predeclared scope

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: counterexample lies within predeclared scope.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-029 — Counterexample lies outside predeclared scope

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: counterexample lies outside predeclared scope.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-030 — Scope restriction was selected after counterexample

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: scope restriction was selected after counterexample.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-031 — Exception is generalized into global refutation

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: exception is generalized into global refutation.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-032 — Statistical non-rejection is described as proof

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: statistical non-rejection is described as proof.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

### Warrant and formal/statistical limits

#### T279-033 — Power is insufficient to detect relevant violation

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: power is insufficient to detect relevant violation.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-034 — Multiple invariant candidates were tested without disclosure

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: multiple invariant candidates were tested without disclosure.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-035 — Multiple environments were selected after seeing results

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: multiple environments were selected after seeing results.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-036 — Model misspecification is not examined

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: model misspecification is not examined.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-037 — Assumptions are omitted from formal proof

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: assumptions are omitted from formal proof.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-038 — Proof checker version is unknown

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: proof checker version is unknown.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-039 — Bounded model checking is called an unbounded proof

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: bounded model checking is called an unbounded proof.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-040 — Abstract proof lacks soundness relation

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: abstract proof lacks soundness relation.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-041 — Empirical support is called a universal law

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: empirical support is called a universal law.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-042 — Predictive invariance is called causal invariance

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: predictive invariance is called causal invariance.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-043 — Causal claim has no causal-owner receipt

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: causal claim has no causal-owner receipt.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-044 — Correlation is elevated to mechanism

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: correlation is elevated to mechanism.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-045 — Symbolic regression candidate is called verified invariant

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: symbolic regression candidate is called verified invariant.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-046 — Compression preference is treated as truth

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: compression preference is treated as truth.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-047 — Abstraction removes a variable needed to explain exception

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: abstraction removes a variable needed to explain exception.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-048 — Units or operational definitions differ across cases

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: units or operational definitions differ across cases.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

### Causal, abstraction and scope fidelity

#### T279-049 — Temporal scale differs across environments

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: temporal scale differs across environments.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-050 — Physical regime exceeds the approximation envelope

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: physical regime exceeds the approximation envelope.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-051 — Measurement uncertainty exceeds claimed tolerance

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: measurement uncertainty exceeds claimed tolerance.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-052 — Instrument calibration expired

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: instrument calibration expired.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-053 — Theory version changed after validation

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: theory version changed after validation.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-054 — Candidate claim wording uses stronger quantifiers than evidence

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: candidate claim wording uses stronger quantifiers than evidence.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-055 — Untested region is described as invariant

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: untested region is described as invariant.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-056 — Missing environment is treated as evidence of stability

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: missing environment is treated as evidence of stability.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-057 — Evidence shares a hidden preprocessing ancestor

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: evidence shares a hidden preprocessing ancestor.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-058 — Dependent studies are counted as independent replication

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: dependent studies are counted as independent replication.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-059 — Negative results are selectively excluded

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: negative results are selectively excluded.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-060 — Owner receipts disagree

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: owner receipts disagree.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

### Lifecycle, consumers and read-only integrity

#### T279-061 — A scope revision lacks immutable predecessor

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: a scope revision lacks immutable predecessor.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-062 — Downstream consumer requires broader scope than claim

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: downstream consumer requires broader scope than claim.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-063 — Downstream use ignores a restriction

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: downstream use ignores a restriction.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-064 — Claim is reused after context drift

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: claim is reused after context drift.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-065 — No re-audit after model or instrument update

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: no re-audit after model or instrument update.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-066 — Audit changes canonical claim status

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: audit changes canonical claim status.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-067 — Before/after hashes differ

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: before/after hashes differ.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-068 — One aggregate score hides a decisive failed condition

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: one aggregate score hides a decisive failed condition.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-069 — A claim is reported supported despite unresolved in-scope witness

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: a claim is reported supported despite unresolved in-scope witness.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-070 — No counterexample found is treated as absence of counterexamples

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: no counterexample found is treated as absence of counterexamples.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-071 — A finite test suite is described as exhaustive without proof

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: a finite test suite is described as exhaustive without proof.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-072 — The invariant is stable only under one transformation family

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: the invariant is stable only under one transformation family.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-073 — The invariant is tested only on synthetic data

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: the invariant is tested only on synthetic data.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-074 — Synthetic generator encodes the target invariant by construction

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: synthetic generator encodes the target invariant by construction.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-075 — The validation protocol is not reproducible

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: the validation protocol is not reproducible.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-076 — The test statistic or metric changed after analysis

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: the test statistic or metric changed after analysis.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-077 — Multiplicity correction is absent where required

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: multiplicity correction is absent where required.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-078 — Selection mechanism differs across environments

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: selection mechanism differs across environments.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-079 — The target outcome definition changed across contexts

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: the target outcome definition changed across contexts.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-080 — The claim's abstraction path is incomplete

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: the claim's abstraction path is incomplete.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-081 — Evidence owner cannot resolve a required artifact

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: evidence owner cannot resolve a required artifact.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-082 — A proof assumption is contradicted by empirical context

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: a proof assumption is contradicted by empirical context.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-083 — A formal theorem is misapplied to a different semantics

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: a formal theorem is misapplied to a different semantics.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

#### T279-084 — Counterexample disposition was made by an unauthorized actor

**Setup:** pin the exact claim, owner, definition, scope history, discovery lineage, evidence manifest, environments, validation protocol and relevant proof/test/counterexample receipts. Introduce the condition: counterexample disposition was made by an unauthorized actor.

**Check:** compare claim semantics with warrant class, source independence, environment coverage, transformation coverage, counterexample validity/disposition, scope timing, owner authority and downstream scope. Preserve UNKNOWN when required artifacts are unavailable.

**Expected:** emit a claim-level finding with exact evidence references and limitations. Do not silently drop failures, revise the scope, promote candidate status, infer causation or mutate canonical records.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- Formal invariant with proof object, explicit assumptions and proof-checker version.
- Bounded model-checking pass and counterexample with/without concrete feasibility.
- Empirical invariant with multiple independent environments and a correlated-source lookalike.
- Predictive invariant that fails after intervention and a causal mechanism with explicit owner evidence.
- Statistical non-rejection with low power and multiple-testing selection.
- Predeclared scope and post-hoc narrowed scope after counterexample.
- Valid in-scope counterexample, outside-scope observation, measurement artifact and unresolved witness.
- Discovery/tuning/validation leakage and frozen external cohort.
- Transformation family with tested and untested operators.
- Abstraction loss that hides a known exception.
- Changed instrument, theory, context and claim versions.
- Conflicting owner receipts and downstream consumer scope mismatch.
- Read-only hash snapshots.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 65 WRITTEN; 84 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

A passing audit applies only to pinned claim, evidence, warrant and scope versions. It does not prove a universal law, guarantee future environments or authorize consequential action.
