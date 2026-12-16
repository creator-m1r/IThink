# EXP-218-41 — Relational-schema-triggered retrospective retrieval and replay

**Date:** 2026-12-16  
**Architecture:** `docs/architecture/00AR-04_AL-AR04-218_CAUSAL_MEMORY_EXPERIENCE_TRANSFER_AND_VALIDATED_REGULARITY_CONSOLIDATION.md`  
**Procedure:** AL-218-41  
**Status:** L1 — validation design only; no implementation or experiment execution is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

---

## 1. Purpose

This plan validates the governed feedback route by which a versioned relational schema or analogy representation triggers a retrospective memory search. The experiment asks whether a new relational retrieval cue can recover previously stored episodes that were not found by the original query, while preserving provenance, avoiding circular confirmation, and preventing retrieval from being mistaken for independent evidence.

The experiment does not validate AL-099's analogy engine, AL-132's concept formation, AL-163's causal transfer or AL-218's general consolidation as a whole. Each has separate acceptance criteria.

## 2. Research questions

- **RQ-01:** Does a relational schema cue recover relevant stored episodes missed by the original surface cue?
- **RQ-02:** Does retrospective retrieval improve verified recall, rather than merely increasing candidate count?
- **RQ-03:** What precision and compute costs accompany the recall gain?
- **RQ-04:** Can the procedure distinguish derivation episodes from independent validation episodes?
- **RQ-05:** Does replay preserve historical retrieval and index versions?
- **RQ-06:** Does candidate retrieval correctly route to AL-099 structural mapping without treating retrieval as analogy?
- **RQ-07:** Can the system preserve disanalogies and counterexamples retrieved through the new cue?
- **RQ-08:** Does bounded replay remain deterministic and resource-controlled?
- **RQ-09:** Under which schema quality, abstraction level and cue conditions does retrospective retrieval fail?
- **RQ-10:** Does repeated replay avoid inflating evidence independence or triggering automatic consolidation?

## 3. Hypotheses and falsification

- **H1:** For some tasks, relational-schema cues recover relevant older episodes missed by surface-only queries.
- **H2:** Verified recall may improve, but candidate-set size and verification cost may also increase.
- **H3:** Schema-conditioned retrieval is vulnerable to circular confirmation when derivation episodes are not separated from evaluation episodes.
- **H4:** Provenance and exact index snapshots permit historical replay results to be reproduced.
- **H5:** Counterexample-preserving structural review prevents retrieval gains from being misreported as schema validation.
- **H6:** Bounded cheap retrieval followed by AL-099 mapping can reduce total structural matching cost compared with full-corpus mapping, depending on candidate selectivity.
- **H7:** Repeated replay of the same memory item does not constitute independent evidence.
- **H8:** When the relational signature is under-specified or invalid, abstention is preferable to broad, uncontrolled retrieval.

Each hypothesis may be rejected. Confirmatory thresholds and holdout sets must be frozen before evaluation.

## 4. Benchmark design

### 4.1 Episode corpus

Create a typed memory corpus with:
- event and episode IDs, versions and timestamps;
- entity types and argument roles;
- relation graphs with direction, arity and temporal order;
- context and task metadata;
- surface attributes and incidental features;
- causal status (observed, candidate, identified in model, supported in scope, unknown);
- provenance lineage;
- schema-construction episode references;
- independent holdout episodes;
- positive relational matches;
- surface-similar structural mismatches;
- low-surface-similarity structural matches;
- contextually incompatible analogues;
- counterexamples and negative cases;
- duplicate copies with common source lineage.

The generator must preserve latent ground truth unavailable to retrieval.

### 4.2 Schema conditions

Generate:
1. accurate relational schema;
2. over-generalized schema;
3. under-specified schema;
4. wrong relation direction;
5. wrong argument-role assignment;
6. missing mediator;
7. schema with multiple valid branches;
8. schema valid only in one context;
9. schema derived from a narrow episode family;
10. withdrawn or superseded schema version.

### 4.3 Retrieval conditions

For each target:
- original surface cue;
- relational-schema cue;
- combined surface + relational cue;
- context-constrained relational cue;
- relational cue with counterexample-oriented probe;
- degraded or noisy relational cue;
- no baseline result available;
- historical index unavailable;
- bounded resource budget;
- full-corpus diagnostic reference.

## 5. Experimental arms and baselines

- **B0 Original query:** reproduce the original query under its original index and policy version.
- **B1 Surface-only replay:** run the original surface query against a fixed memory snapshot.
- **B2 Relational-only replay:** use only the versioned relational signature.
- **B3 Combined replay:** use both surface and relational probes.
- **B4 Combined replay + AL-118 verification:** full retrieval and provenance checks.
- **B5 Combined replay + AL-118 + AL-099 review:** full governed path.
- **B6 Full-corpus structural scan:** diagnostic upper-cost reference.
- **B7 Random candidate retrieval:** negative-control candidate generator.
- **B8 Forced top-1:** diagnostic negative control for false uniqueness.
- **B9 Oracle candidate set:** diagnostic upper bound, not an operational baseline.
- **B10 No replay:** baseline for retrieval cost and recall.

No candidate returned by more than one probe may be counted as multiple independent evidence sources.

## 6. Leakage and circularity controls

1. Partition by episode family and generator seed.
2. Keep schema-construction episodes out of confirmatory validation.
3. Keep near-duplicate episodes in the same partition.
4. Lock the confirmatory holdout before tuning.
5. Freeze schema version, retrieval policy and index version for each run.
6. Do not expose latent relation labels or ground-truth candidate IDs to retrieval.
7. Do not use future outcome variables in the retrieval cue.
8. Preserve source lineage for copies, derivative reports and replay results.
9. Exclude source episodes used to construct the schema from independent validation metrics.
10. If the holdout is contaminated, invalidate it and regenerate it.
11. Separate exploratory retrieval from confirmatory evaluation.
12. Reprocessing an old episode does not create a new observation.

## 7. Metrics

### 7.1 Retrieval quality

- verified recall@K;
- precision@K;
- newly recovered relevant episode count;
- candidate union gain;
- candidate-set expansion;
- false retrieval rate;
- ambiguous candidate rate;
- candidate identity error rate;
- provenance completeness;
- index/search completeness.

### 7.2 Schema dependence and circularity

- fraction of candidates used in schema derivation;
- derivation-dependent candidate count;
- holdout contamination rate;
- fraction of independent cases;
- false schema confirmation rate;
- counterexample retrieval recall;
- disanalogy detection precision/recall.

### 7.3 Compute and replay

- CPU time;
- peak RAM;
- index reads;
- candidate verification operations;
- structural mapping operations;
- total latency;
- cost per newly verified relevant episode;
- replay determinism;
- cache hit/miss and invalidation correctness;
- resource exhaustion rate.

### 7.4 Governance

- unauthorized consolidation count (must be zero);
- unauthorized concept revision count (must be zero);
- historical result mutation count (must be zero);
- provenance lineage preservation;
- percentage of replay runs with complete version trace.

## 8. Predeclared acceptance requirements

Before confirmatory runs, the project owner must set numeric thresholds based on task risk and measured baseline. Regardless of threshold:

1. Schema-derived cues remain labelled as query features, not observations.
2. Source episodes used to derive a schema are excluded from independent confirmation.
3. A retrieval match cannot promote a schema or mechanism.
4. Verified recall is reported with precision, candidate count and compute cost.
5. Candidate identity is verified by stable ID/version/provenance.
6. Counterexamples are retained and routed for structural review.
7. Historical retrieval and index versions remain immutable.
8. Missing historical index snapshots are reported as incomplete.
9. Repeated replay runs do not increase independent evidence counts.
10. No automatic concept revision, causal promotion or memory consolidation occurs.
11. Deterministic replay produces identical candidate identities and ordering under identical versions/configuration.
12. Budget exhaustion returns partial results with an explicit stop reason.

## 9. Scenario matrix

- **EXP-218-41-01:** relational schema cue recovers a relevant old episode missed by surface retrieval.
- **EXP-218-41-02:** newly retrieved episode belongs to the schema-construction family and is excluded from independent confirmation.
- **EXP-218-41-03:** schema cue retrieves a surface-similar but structurally incompatible distractor.
- **EXP-218-41-04:** wrong relation direction prevents a false match.
- **EXP-218-41-05:** argument-role reversal is detected by AL-099 review.
- **EXP-218-41-06:** multiple schema branches produce separate replay branches.
- **EXP-218-41-07:** schema under-specification creates excessive candidates and triggers abstention/qualification.
- **EXP-218-41-08:** candidate identity is duplicated across probes but retained as one memory item with multiple path traces.
- **EXP-218-41-09:** two distinct episodes share entities and relations but differ in context; they are not merged.
- **EXP-218-41-10:** source episode provenance is incomplete; candidate is excluded from confirmatory review.
- **EXP-218-41-11:** original retrieval baseline is unavailable; comparative claims are blocked.
- **EXP-218-41-12:** historical index snapshot is unavailable; replay is marked incomplete.
- **EXP-218-41-13:** a counterexample is retrieved and retained despite lowering precision.
- **EXP-218-41-14:** a relation match is mistaken for a causal match; AL-163/AL-218 causal review blocks promotion.
- **EXP-218-41-15:** replay returns a candidate already seen through multiple probes; evidence is not double-counted.
- **EXP-218-41-16:** a schema is withdrawn; historical replay remains traceable but cannot support current policy.
- **EXP-218-41-17:** a replay run increases candidate count without improving verified recall; no improvement claim is accepted.
- **EXP-218-41-18:** recall improves while precision declines; both effects and cost are reported.
- **EXP-218-41-19:** replay budget is exhausted; partial results and omitted search scope are explicit.
- **EXP-218-41-20:** identical trigger, schema, index, policy and seed reproduce the same candidate set and ordering.

## 10. Statistical protocol

1. Determine sample sizes by power analysis or exhaustive enumeration before confirmatory runs.
2. Use paired target episodes across experimental arms.
3. Report all seeds and full result distributions.
4. Separate tuning from confirmatory evaluation.
5. Report confidence intervals or exact finite counts.
6. Stratify by schema quality, relation complexity, cue degradation, context and corpus size.
7. Report worst-case behavior and all critical regressions.
8. Preserve raw results, derived summaries, generator versions, schema versions and code commits.
9. Record hardware, OS, runtime and index implementation.
10. Do not infer human cognitive equivalence from synthetic replay.
11. Do not infer AGI capability from retrieval improvement.
12. Treat missing ground truth as unknown, not as a negative result.

## 11. Implementation sequence

1. Build typed episode corpus and provenance lineage generator.
2. Build independent schema-construction/holdout partitioner.
3. Implement immutable original-query snapshots.
4. Implement schema trigger contract validation.
5. Implement relational cue adapter to AL-118.
6. Implement bounded retrospective replay runner.
7. Implement candidate set comparison and identity resolution.
8. Implement AL-099 review handoff.
9. Implement circularity/holdout contamination detector.
10. Implement deterministic replay and cache invalidation.
11. Run unit tests and small exhaustive fixtures.
12. Run medium and large resource tests.
13. Run confirmatory evaluation only after thresholds are frozen.
14. Submit results for independent review.
15. Keep persistent memory and concept updates behind governance.

## 12. Status and limitations

This is a validation plan, not a result. It does not claim that AL-218-41 is implemented, that any benchmark has been run, that recall has improved, or that IThink reproduces human memory. AL-218-41 remains L1 until implementation, unit tests, integration tests, controlled experiments and independent review are complete.
