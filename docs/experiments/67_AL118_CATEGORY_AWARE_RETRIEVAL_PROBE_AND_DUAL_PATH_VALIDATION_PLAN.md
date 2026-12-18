# EXP-118-12 — Category-aware retrieval probes and dual-path candidate generation

**Date:** 2026-12-16  
**Repository:** creator-m1r/IThink  
**Architecture:** `docs/architecture/00AR-04_AL-AR04-118_PARTIAL_CUE_RETRIEVAL_PATTERN_COMPLETION_AND_MEMORY_CANDIDATE_VERIFICATION.md`  
**Status:** L1 — validation design only; no implementation or experiment execution is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

---

## 1. Purpose

This plan validates AL118-12, which constructs multiple retrieval probes from an immutable observed cue, active concept references, context hypotheses and typed relational descriptors. It evaluates whether independent retrieval paths improve candidate coverage without increasing false identity merges, false completion, evidence double counting or category-induced exclusion.

The experiment separates:
- retrieval candidate generation;
- candidate identity resolution;
- saved-memory verification;
- analogical mapping;
- causal transfer;
- concept revision.

A result in one stage cannot be used as evidence that another stage succeeded.

## 2. Research questions

- **RQ-01:** Does a category-conditioned probe retrieve relevant memory candidates missed by an observed-surface probe?
- **RQ-02:** Does the combination of observed-surface, category-conditioned, relational and contextual probes improve recall@K without unacceptable precision loss?
- **RQ-03:** Does second-stage typed verification reject category-consistent but structurally incompatible distractors?
- **RQ-04:** Does preserving multiple retrieval paths improve auditability and reduce false merges?
- **RQ-05:** Does category conditioning create systematic blind spots when the active category is incomplete, wrong or overly narrow?
- **RQ-06:** Does low-cost candidate generation followed by structural verification reduce compute cost compared with full structural matching over the entire memory corpus?
- **RQ-07:** How does retrieval performance change under cue degradation, noisy cues, multiple competing categories and context uncertainty?
- **RQ-08:** Can the system distinguish a unique retrieved memory item from an item that merely ranks first?
- **RQ-09:** Can retrieval request a discriminating observation without inventing missing cue features?
- **RQ-10:** Does the complete handoff preserve boundaries between AL-118 retrieval, AL-099 analogy, AL-163 causal transfer, AL-132 concept formation and AL-218 consolidation?

## 3. Hypotheses and falsification criteria

- **H1:** Category-conditioned probes increase recall for some structurally relevant candidates when the target has a usable category representation.
- **H2:** A multi-path candidate union increases candidate coverage compared with observed-surface-only retrieval, at the cost of increased candidate count.
- **H3:** Second-stage typed verification recovers precision by rejecting candidates that match category or surface cues but violate relation roles, type constraints or context requirements.
- **H4:** Candidate-origin traces make retrieval decisions more reproducible and expose category-induced omissions.
- **H5:** An incorrect or over-narrow category can reduce retrieval recall; the observed-cue path and alternative category branches should mitigate, but may not eliminate, this effect.
- **H6:** Cheap candidate generation followed by expensive structural verification can reduce total computation for sufficiently large memory stores, but this depends on candidate selectivity and index overhead.
- **H7:** Retrieval path multiplicity must not increase the count of independent evidence sources.
- **H8:** When the candidate set is genuinely ambiguous, abstention or an information request is preferable to forced unique selection.

The hypotheses may be rejected. Thresholds must be frozen before confirmatory holdout evaluation.

## 4. Benchmark construction

### 4.1 Synthetic episodic memory corpus

Generate a corpus of typed episodes containing:
- entities and types;
- attributes and observed features;
- relations and argument roles;
- context and time;
- task/goal descriptors;
- category memberships, including multiple and uncertain memberships;
- provenance lineage;
- positive matches, near misses and hard negatives;
- incomplete or degraded cues;
- distractor records sharing surface features but not relevant structure;
- distractor records sharing category labels but not the target relation;
- structurally relevant candidates with low surface similarity;
- duplicate copies with shared lineage;
- genuinely distinct episodes with overlapping content.

Every record receives a stable ID, version, generator version, seed and latent ground truth. Ground truth is not available to the retrieval procedure.

### 4.2 Category and encoding conditions

Generate examples under:
1. no category available;
2. one accurate active category;
3. multiple plausible categories;
4. an over-broad category;
5. an over-narrow category;
6. an incorrect category;
7. a category whose scope changed after encoding;
8. a category learned only after some episodes were encoded;
9. category membership with uncertain evidence;
10. conflicting category assignments.

These conditions test the ADAPTER-inspired hypothesis that category availability and encoding conditions can alter retrieval, without assuming that this model is universally correct.

### 4.3 Cue conditions

For each target episode, construct:
- complete cue;
- partial cue with controlled feature removal;
- noisy cue with corrupted feature values;
- cue with explicit contradictory feature;
- cue with missing context;
- cue with ambiguous entity identity;
- cue containing only surface features;
- cue containing relational structure;
- cue containing context and goal but few object attributes;
- cue with misleading lexical overlap.

Keep partial-cue and noisy-cue test sets separate.

### 4.4 Corpus scale

Use at least three corpus-size regimes (small exhaustive, medium indexed, large stress test). Select actual sizes only after memory and CPU constraints are measured on the target environment. Do not select sizes solely to make the candidate method look favorable.

## 5. Experimental arms and baselines

- **B0 Observed-surface only:** search using only immutable observed cue features.
- **B1 Category-only:** category-conditioned probe only; diagnostic arm, not an acceptable default.
- **B2 Context-only:** context hypotheses only, subject to valid hard constraints.
- **B3 Relational-only:** typed relation and role descriptors only.
- **B4 Parallel union:** run all valid probe families and union candidate identities.
- **B5 Parallel union + typed verification:** full AL118-12 path.
- **B6 Full structural scan:** expensive matching against every eligible memory record; diagnostic cost/coverage reference.
- **B7 Cheap filter + structural matcher:** two-stage retrieval baseline.
- **B8 Single opaque weighted score:** diagnostic ablation to test whether separate path scores improve failure diagnosis.
- **B9 Forced top-1:** negative-control baseline to quantify false uniqueness.
- **B10 Oracle candidate set:** ground-truth candidate generator; diagnostic upper bound only.
- **B11 Always abstain:** coverage floor and selective-risk baseline.

For multi-path arms, candidate origins must be preserved. Multiple paths to the same memory item are not independent supporting observations.

## 6. Leakage and provenance controls

1. Split by underlying episode family and generator seed.
2. Keep near-duplicate episodes in the same partition.
3. Do not expose latent ground-truth category or relation labels to the candidate generator.
4. Only use category references available at the time of the simulated retrieval request.
5. Reject features derived from future outcomes or post-event measurements.
6. Lock holdout partitions before tuning probe policies and candidate limits.
7. Keep memory-item identity separate from feature similarity.
8. Keep copied records under one provenance lineage.
9. Do not count repeated probes or duplicate records as independent evidence.
10. If a holdout leaks into tuning, invalidate and regenerate it.
11. Record every inaccessible memory partition and every candidate truncation.
12. The oracle implementation must be independent of AL118-12.

## 7. Metrics

### 7.1 Candidate generation

- recall@K;
- precision@K;
- candidate-set size;
- candidate union gain;
- unique-candidate rate;
- candidates found only by each path;
- path overlap;
- candidate truncation rate;
- search completeness;
- index partition coverage.

### 7.2 Verification

- verified precision;
- false identity merge rate;
- false completion rate;
- false rejection rate;
- ambiguous-case detection;
- correct abstention rate;
- relation-role violation detection;
- context-conflict detection;
- provenance completeness.

### 7.3 Category effects

- category-conditioned recall gain/loss;
- category-induced exclusion rate;
- retrieval under alternative category branches;
- false candidate rate from category-consistent distractors;
- retrieval sensitivity to category version changes;
- category profile review trigger precision.

### 7.4 Resource costs

- CPU time per probe family;
- total CPU time;
- peak RAM;
- index reads;
- candidate verification operations;
- number of structural matches;
- latency distribution;
- energy where measurable;
- checkpoint/resume cost;
- deterministic reproducibility.

Report quality and resource costs separately. Do not collapse them into one score without an explicit utility model.

## 8. Predeclared acceptance logic

The numerical thresholds must be selected and frozen before opening the final holdout. Minimum requirements:

1. B5 must preserve all hard type and provenance constraints.
2. Any retrieval recall gain must be reported with the corresponding candidate-set size and precision.
3. The full method must not increase false identity merges beyond a predeclared bound.
4. The full method must not increase false completion beyond a predeclared bound.
5. Category-only retrieval cannot be accepted as the general default.
6. The observed-cue path must remain available when category information is missing or uncertain.
7. Multiple category branches must not be collapsed without evidence.
8. Duplicate retrieval paths must not inflate independent evidence counts.
9. Incomplete index search must not be reported as NO_MATCH.
10. The two-stage method must be compared with full structural scan at equal candidate/quality constraints.
11. Forced top-1 must not be used when the best candidate remains ambiguous.
12. No concept or memory update is authorized by benchmark performance alone.

## 9. Scenario matrix

- **EXP-118-12-01:** accurate category retrieves a relevant candidate missed by surface-only probe.
- **EXP-118-12-02:** category-consistent distractor has incompatible relation roles and is rejected.
- **EXP-118-12-03:** surface-only and category-only routes retrieve different candidates; union preserves both.
- **EXP-118-12-04:** multiple categories remain plausible; independent probe branches are retained.
- **EXP-118-12-05:** wrong category excludes the true candidate; observed-cue route still returns it.
- **EXP-118-12-06:** over-narrow category causes systematic recall loss; category review is requested.
- **EXP-118-12-07:** over-broad category causes candidate explosion; budget status and truncation are explicit.
- **EXP-118-12-08:** two probes retrieve the same item; candidate identity is merged but path evidence is not double-counted.
- **EXP-118-12-09:** two distinct episodes share category and entities; false identity merge is rejected.
- **EXP-118-12-10:** candidate has high lexical match but invalid type; hard constraint rejects it.
- **EXP-118-12-11:** candidate has low surface match but valid typed relations; relational path retrieves it.
- **EXP-118-12-12:** category was learned after encoding; time/version semantics are respected.
- **EXP-118-12-13:** cue contains a future-derived feature; probe is invalidated for leakage.
- **EXP-118-12-14:** context hypotheses conflict; candidate results are reported per branch.
- **EXP-118-12-15:** partial index unavailable; result is incomplete, not NO_MATCH.
- **EXP-118-12-16:** candidate limit truncates a path; omitted candidate count and policy are recorded.
- **EXP-118-12-17:** two candidates remain indistinguishable; retrieval returns ambiguity.
- **EXP-118-12-18:** a discriminating observation could separate candidates; AL-219 receives a request with value/cost/risk evidence.
- **EXP-118-12-19:** new cue resolves ambiguity; new cue version links to, but does not overwrite, old trace.
- **EXP-118-12-20:** retrieved candidate is passed to AL-099; analogy mapping is independently traced.
- **EXP-118-12-21:** causal candidate is passed to AL-163; no causal transfer is claimed by retrieval.
- **EXP-118-12-22:** repeated path hits are incorrectly counted as independent evidence; validator rejects the report.
- **EXP-118-12-23:** cheap filter + structural verification is compared with full scan.
- **EXP-118-12-24:** deterministic replay with same versions and inputs yields same candidate set.
- **EXP-118-12-25:** resource exhaustion preserves partial candidates and reports incomplete search.
- **EXP-118-12-26:** no active category is available; observed-cue retrieval still works.
- **EXP-118-12-27:** category profile changes; cache invalidation includes the concept version.
- **EXP-118-12-28:** false top-1 uniqueness is measured against ambiguity-aware output.
- **EXP-118-12-29:** duplicate records with common lineage do not inflate recall or evidence.
- **EXP-118-12-30:** negative retrieval is later contradicted by a newly indexed item; historical result remains reproducible under its old index version.

## 10. Statistical and reproducibility protocol

1. Determine sample sizes by power analysis or exhaustive enumeration before confirmatory runs.
2. Use paired target cues across arms.
3. Report all seeds and full result distributions.
4. Separate exploratory probe tuning from confirmatory evaluation.
5. Report confidence intervals or exact finite counts.
6. Report per-category, per-context, per-cue-degradation and per-corpus-size strata.
7. Report worst-case behavior and all critical regressions.
8. Preserve raw results, derived summaries, generator versions, oracle versions and code commits.
9. Record hardware, OS, runtime and index implementation.
10. Reruns that alter thresholds, generator or oracle are new experiment versions.
11. Do not infer human cognitive equivalence from synthetic retrieval results.
12. Do not infer AGI capability from a benchmark improvement.

## 11. Implementation sequence

1. Build typed synthetic memory corpus generator.
2. Build independent candidate identity and provenance oracle.
3. Implement observed-surface baseline.
4. Implement category-conditioned and context-conditioned probes.
5. Implement relational and contrastive probes.
6. Implement candidate union with origin traces.
7. Implement exact identity merge by stable IDs and version lineage.
8. Implement typed second-stage verification.
9. Add category-bias and candidate-exclusion reporting.
10. Add AL-219 information request interface.
11. Add deterministic replay and cache invalidation.
12. Run unit tests before any confirmatory benchmark.
13. Run small exhaustive fixtures.
14. Run medium and large resource tests.
15. Submit results for independent review.
16. Keep all active memory and concept updates behind governance.

## 12. Status and limitations

This plan is a validation design only. It does not claim that:
- AL118-12 is implemented;
- any synthetic fixtures exist;
- any benchmark has been run;
- retrieval quality improved;
- the method is cognitively equivalent to human memory;
- IThink has acquired general intelligence.

AL118-12 remains L1 until implementation, unit tests, integration tests, controlled experiments and independent review establish higher maturity.
