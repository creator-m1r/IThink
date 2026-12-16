# EXP-132-19/20 — Progressive alignment and context-conditional rule gating

**Date:** 2026-12-16  
**Repository:** creator-m1r/IThink  
**Related architecture:** `docs/architecture/00AR-04_AL-AR04-132_CONCEPT_FORMATION_CATEGORY_DISCOVERY_AND_CONCEPTUAL_MODEL_EXPANSION.md`  
**Status:** L1 — preregistration/design specification; no experiment executed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

---

## 1. Purpose

This plan specifies independent validation of:
- AL-132-19 Progressive Alignment Scheduling and Relational Abstraction Stabilization;
- AL-132-20 Context-Conditional Rule Gating and Error-Predictive Modulation.

The two procedures must be evaluated separately and jointly. Their results must not be conflated: successful relational alignment does not prove that context gating is correct, and successful context gating does not prove that an abstraction transfers to a new domain.

No experiment result, benchmark score, implementation, or cognitive capability is claimed by this document.

## 2. Research questions

### RQ-19-A — Does structural alignability predict successful abstraction better than surface similarity alone?

Compare structural alignment criteria with surface-only similarity and random selection. Measure whether the resulting mappings preserve relation types, argument roles and task-relevant constraints.

### RQ-19-B — Does progressive alignment improve transfer to more distant examples?

Compare random, surface-similarity, structural-alignability and staged schedules. Measure whether early successful close alignments support later cross-feature and cross-domain relational transfer.

### RQ-19-C — Does adaptive scheduling reduce false abstraction?

Measure whether schedules that explicitly gate expansion on structural alignment reduce the rate of unsupported common structures compared with schedules that maximize diversity or similarity without relational checks.

### RQ-19-D — How does alignment scheduling behave under ambiguity and conflicting structures?

Measure branch preservation, unresolved mapping reporting, false merge rate and false rejection rate.

### RQ-20-A — Can a context gate reduce systematic rule-application errors?

Compare a rule without a gate against candidate context gates on independent examples.

### RQ-20-B — Can the gate avoid suppressing valid rule applications?

Measure false suppression separately from false application. A gate that reduces false applications by suppressing almost everything is not acceptable.

### RQ-20-C — Can the system distinguish rule revision from context-conditioned suppression?

Construct cases where the rule is globally incorrect, cases where its scope is too broad, and cases where it is valid but should be inhibited in a particular context.

### RQ-20-D — Does context gating remain calibrated under context drift?

Evaluate out-of-envelope contexts, missing context values, measurement changes and temporal distribution shifts.

### RQ-JOINT — Does the combined system improve abstraction and rule use without masking errors?

Test whether the two procedures compose without circular validation, leakage, hidden exclusions or excessive resource cost.

## 3. Hypotheses and falsification criteria

- **H19.1:** structural alignability is a better predictor of valid relational mapping than surface similarity alone on tasks where relational structure is the target.
- **H19.2:** a staged schedule beginning with alignable comparisons improves transfer to more distant but structurally compatible examples compared with random ordering in at least some benchmark regimes.
- **H19.3:** the benefit of staged scheduling is conditional; it should not be assumed for every task, domain or representation.
- **H19.4:** explicit branch preservation reduces false merges when the examples contain multiple incompatible but internally coherent relational structures.
- **H20.1:** a context gate can reduce false application in contexts with reproducible error patterns.
- **H20.2:** a useful gate must reduce false application without exceeding predeclared false-suppression limits.
- **H20.3:** separating rule revision, scope narrowing and context suppression improves error classification compared with one undifferentiated update operation.
- **H20.4:** under missing or out-of-envelope context, UNKNOWN/DEFER should prevent unjustified automatic application or suppression.
- **H-JOINT:** the combined system must not claim improvement if one procedure's gains are produced by hiding the other procedure's errors.

Each hypothesis may be rejected. No threshold may be selected after inspecting the final holdout results.

## 4. Benchmark and fixture design

### 4.1 Synthetic relational structure generator

Generate finite typed relational structures with:
- entity types;
- relation types and arities;
- argument roles;
- local and higher-order constraints;
- optional attributes;
- context labels;
- domain-specific surface encodings;
- noise and missing values;
- explicit ground-truth mappings;
- known incompatible structures;
- known partial mappings;
- boundary cases.

Generator parameters must be versioned. Every generated example receives a stable ID, seed, generator version and complete latent ground truth. Ground truth is available to the independent oracle, not to the candidate algorithm at inference time.

### 4.2 Progressive alignment curriculum fixtures

Create controlled families:
1. same relation, same object types, low surface variation;
2. same relation, different object identities;
3. same relation, different surface feature dimensions;
4. same relation, different domain vocabulary;
5. same relation, different modality or encoding;
6. same relation with added irrelevant attributes;
7. similar surface features but incompatible relations;
8. similar relation words but different argument roles;
9. same local relations but inconsistent global graph structure;
10. two distinct relational abstractions sharing some lower-order features;
11. examples requiring a representation change before alignment;
12. examples that cannot be aligned under the available representation.

The generator must distinguish genuine relational correspondence from lexical overlap, shared colors/shapes, common object labels or accidental graph isomorphism.

### 4.3 Context-gating fixtures

Generate candidate rules with:
- correct application across all tested contexts;
- globally incorrect semantics;
- a valid rule with an overly broad declared scope;
- a rule that fails only in one known context;
- a rule that fails in multiple contexts for different reasons;
- context features predictive but not causally responsible for failure;
- missing context measurements;
- stale context measurements;
- features only available after the decision;
- adversarial contexts where the suppressing cue is present but the rule remains valid;
- contexts where the cue is absent but the rule fails for another reason;
- context drift and measurement-semantic drift.

The oracle must label rule validity, context-gate action, causal status of context features where known, and expected fallback status.

### 4.4 Independent domain fixtures

Where feasible, include separate domains with different surface encodings and relation vocabularies. Do not treat synthetic domains generated from one template as independent real-world replications. Report synthetic and external-domain results separately.

## 5. Experimental arms and baselines

### 5.1 AL-132-19 arms

- **B19-0 Random order:** random comparison order with fixed seed.
- **B19-1 Surface-nearest first:** sort by surface similarity; no structural alignability gate.
- **B19-2 Surface-farthest first:** maximize surface diversity from the beginning.
- **B19-3 Structural-alignability first:** prioritize valid structural correspondences.
- **B19-4 Progressive staged schedule:** begin with sufficiently alignable comparisons, then expand controlled surface/context differences after passing relational checks.
- **B19-5 Relation-only alignment:** emphasize relation structure while retaining object types and role constraints as validity checks.
- **B19-6 Object-feature baseline:** prioritize object attribute correspondence, with no privileged relation-first criterion.
- **B19-7 Oracle schedule:** use generator ground truth to choose an ideal sequence; this is an upper-bound diagnostic, not a deployable method.

### 5.2 AL-132-20 arms

- **B20-0 No gate:** apply the rule wherever its original declared scope allows.
- **B20-1 Static scope restriction:** fixed manually declared scope; no learned context gate.
- **B20-2 Single-feature context gate:** one predeclared context cue.
- **B20-3 Multi-feature interpretable gate:** bounded conjunction/disjunction of typed context features.
- **B20-4 Rule-revision baseline:** revise the rule itself without a separate gate.
- **B20-5 Scope-narrowing baseline:** narrow the rule's scope without a separately versioned gate.
- **B20-6 Oracle gate:** use ground-truth context validity; diagnostic upper bound only.
- **B20-7 Always defer:** safety/coverage baseline to reveal whether apparent accuracy gains come merely from refusing decisions.

### 5.3 Joint arms

Compare:
- AL-132-19 alone;
- AL-132-20 alone;
- both enabled;
- both enabled with each other's outputs hidden;
- both enabled with provenance and version handoff;
- ablation without holdout locking;
- ablation without branch preservation;
- ablation without separate false-suppression accounting.

Leakage ablations are negative controls, not acceptable deployment configurations.

## 6. Data partitioning and leakage prevention

1. Split data by underlying relational generator seed and structure family, not merely by shuffled rows.
2. Keep near-duplicate structures in the same partition.
3. Lock transfer holdouts before tuning schedules or gate thresholds.
4. Keep a domain-level holdout to test cross-domain transfer.
5. Keep context-regime holdouts to test unseen conditions.
6. Ensure that context features used by the gate are available at decision time.
7. Prevent outcome labels, future measurements or post-event variables from entering gate inputs.
8. Version every partition and record its hash.
9. If a holdout is exposed to tuning, invalidate it and create a new holdout version.
10. The oracle must be independent of the candidate implementation and must not reuse its alignment or gate logic.
11. Report every exclusion and missing value.
12. Never convert unlabeled cases into negative examples without an explicit labeling basis.

## 7. Metrics

### 7.1 Alignment metrics

- object correspondence precision/recall;
- relation correspondence precision/recall;
- argument-role consistency;
- graph consistency;
- exact mapping accuracy where ground truth exists;
- partial mapping quality;
- ambiguity detection rate;
- false alignment rate;
- false rejection rate;
- relation preservation rate;
- schedule order sensitivity;
- branch/merge correctness.

### 7.2 Abstraction and transfer metrics

- false abstraction rate;
- false universalization rate;
- transfer accuracy on locked holdout;
- transfer by domain distance;
- transfer by surface diversity;
- transfer by relational depth;
- boundary detection precision/recall;
- counterexample discovery rate;
- scope calibration;
- uncertainty calibration;
- number of unsupported claims.

### 7.3 Context-gate metrics

- false application rate;
- false suppression rate;
- correct APPLY rate;
- correct SUPPRESS rate;
- DEFER rate;
- UNKNOWN rate;
- selective risk among non-deferred decisions;
- coverage;
- calibration by context stratum;
- drift detection delay;
- gate stability;
- number of invalid context features;
- number of leakage violations.

### 7.4 Resource metrics

- CPU time;
- peak memory;
- number of candidate mappings;
- number of graph expansion operations;
- number of gate candidates evaluated;
- number of oracle calls;
- cache hit/miss rates;
- deterministic reproducibility;
- time to checkpoint and resume;
- incomplete-search rate under fixed budgets.

Resource measurements must not be combined with cognitive-quality metrics into one score without an explicit and justified utility model.

## 8. Predeclared acceptance logic

The numerical thresholds must be selected and frozen before the final holdout is opened. They must be task-specific because the cost of false abstraction, false application and false suppression varies by domain.

Minimum acceptance conditions:
1. The candidate must beat or match relevant baselines on its primary target metric.
2. It must not violate hard type, role or provenance constraints.
3. It must not increase false abstraction beyond the predeclared safety margin.
4. Context gates must report false suppression and false application separately.
5. A gate cannot pass solely by increasing DEFER/UNKNOWN to near 100%; coverage and selective risk are both required.
6. Out-of-envelope contexts must not be silently extrapolated.
7. Holdout results must be generated once under the frozen protocol.
8. Results must be reproducible with recorded seeds and versions.
9. All critical regressions must be reported even if aggregate performance improves.
10. A failed experiment must remain in the evidence record and cannot be overwritten by a later successful run.

## 9. Scenario matrix

### AL-132-19

- **EXP-132-19-01:** identical relation, identical object types — verify basic mapping.
- **EXP-132-19-02:** identical relation, changed object identities — verify object identity invariance.
- **EXP-132-19-03:** identical relation, changed surface dimensions — test progressive alignment.
- **EXP-132-19-04:** changed domain vocabulary, same typed roles — test cross-domain alignment.
- **EXP-132-19-05:** high surface similarity, incompatible relation — reject false match.
- **EXP-132-19-06:** same relation words, swapped argument roles — detect role mismatch.
- **EXP-132-19-07:** local correspondences conflict globally — detect graph inconsistency.
- **EXP-132-19-08:** two valid competing mappings — retain ambiguity.
- **EXP-132-19-09:** one counterexample invalidates an overbroad relation — narrow, branch or reject.
- **EXP-132-19-10:** expansion along multiple dimensions — detect uninterpretable schedule changes.
- **EXP-132-19-11:** holdout leakage — invalidate contaminated run.
- **EXP-132-19-12:** resource exhaustion — preserve frontier and mark incomplete.
- **EXP-132-19-13:** random schedule versus progressive schedule — compare transfer.
- **EXP-132-19-14:** relation-first versus object-feature-first — compare under shallow and deep relational structures.
- **EXP-132-19-15:** branch preservation versus forced merge — compare false merge rate.

### AL-132-20

- **EXP-132-20-01:** rule valid in all contexts — gate should not suppress valid applications.
- **EXP-132-20-02:** rule invalid globally — classify as rule revision, not context gating.
- **EXP-132-20-03:** rule valid only within narrower scope — distinguish scope narrowing from gate.
- **EXP-132-20-04:** rule fails in one reproducible context — learn candidate suppression condition.
- **EXP-132-20-05:** context cue correlates but is not causal — preserve predictive-only label.
- **EXP-132-20-06:** context value missing — return UNKNOWN/DEFER.
- **EXP-132-20-07:** context feature measured after outcome — reject leakage.
- **EXP-132-20-08:** gate suppresses valid adversarial case — count false suppression.
- **EXP-132-20-09:** rule fails outside the gate context — avoid false completeness claim.
- **EXP-132-20-10:** context distribution drift — detect out-of-envelope operation.
- **EXP-132-20-11:** context feature semantics change — suspend or revalidate.
- **EXP-132-20-12:** gate threshold improves average accuracy but harms critical stratum — reject under hard criteria.
- **EXP-132-20-13:** always-defer baseline — expose coverage collapse.
- **EXP-132-20-14:** rule revision vs gate vs scope narrowing — test correct diagnosis.
- **EXP-132-20-15:** approved gate regression — test suspension and rollback.

### Joint

- **EXP-132-J-01:** progressive alignment generates a concept; context gate evaluated on a separate validation partition.
- **EXP-132-J-02:** alignment candidate is wrong; gate must not hide the abstraction error.
- **EXP-132-J-03:** context gate is wrong; alignment score must not mask false suppression.
- **EXP-132-J-04:** both procedures share examples; provenance must prevent duplicate evidence inflation.
- **EXP-132-J-05:** one procedure updates; the other retains its prior version until compatible review.
- **EXP-132-J-06:** resource budget exhausted in alignment; downstream gate must receive INCOMPLETE status, not a fabricated complete concept.
- **EXP-132-J-07:** context drift after transfer; concept validity and gate validity reported separately.
- **EXP-132-J-08:** rollback of gate version must preserve concept version and historical decisions.

## 10. Statistical and reproducibility protocol

1. Determine sample sizes through power analysis or a justified finite-exhaustive design before running confirmatory tests.
2. Separate exploratory tuning from confirmatory evaluation.
3. Use multiple seeds for stochastic generators and report the full distribution, not only the best seed.
4. For finite synthetic spaces, perform exhaustive enumeration where feasible and report the exact domain size.
5. Use paired comparisons when the same generated cases are evaluated by multiple arms.
6. Report effect sizes and uncertainty intervals.
7. Correct for multiple comparisons where confirmatory claims require it.
8. Report per-stratum performance and worst-case behavior.
9. Preserve machine, operating system, runtime, compiler/interpreter and code commit versions.
10. Store raw results, derived summaries, test scripts and oracle versions.
11. A rerun that changes generator, oracle or threshold is a new experiment version.
12. Do not claim real-world cognitive validity from synthetic benchmark success.

## 11. Execution and status transitions

Required lifecycle:
- DRAFT;
- FIXTURE_DESIGN_REVIEW;
- PREREGISTERED;
- IMPLEMENTED;
- DRY_RUN;
- CONFIRMATORY_RUN;
- ANALYSIS_REVIEW;
- ACCEPTED_FOR_LIMITED_SCOPE / REJECTED / INCONCLUSIVE;
- SUPERSEDED.

No status transition may be inferred from the existence of this document. The current status is DRAFT/L1 specification only.

## 12. Implementation sequence

1. Build deterministic typed-graph fixture generator.
2. Build independent graph-alignment oracle for finite fixtures.
3. Implement baseline schedules.
4. Implement AL-132-19 candidate schedule and trace records.
5. Run dry tests on small exhaustive graphs.
6. Build context-rule fixture generator with leakage annotations.
7. Build independent gate oracle.
8. Implement no-gate, static-scope and simple-gate baselines.
9. Implement AL-132-20 four-way decision and audit records.
10. Add drift and rollback fixtures.
11. Run joint tests only after each procedure passes its own unit and integration checks.
12. Record CPU and memory use on low-resource hardware.
13. Submit results for independent review.
14. Do not integrate into active concept formation before governance approval.

## 13. Research sources

1. Gentner, D., & Hoyos, C. (2017). *Analogy and Abstraction*. Topics in Cognitive Science. https://doi.org/10.1111/tops.12278
2. Schlegelmilch, R., Wills, A. J., & von Helversen, B. (2022). *A cognitive category-learning model of rule abstraction, attention learning, and contextual modulation*. Psychological Review. https://doi.org/10.1037/rev0000321
3. Goldwater, M. B., & Schalk, L. (2016). *Relational categories as a bridge between cognitive and educational research*. Psychological Bulletin. https://doi.org/10.1037/bul0000043
4. Corral, D., Kurtz, K. J., & Jones, M. (2018). *Learning Relational Concepts From Within- Versus Between-Category Comparisons*. Journal of Experimental Psychology: General. https://doi.org/10.1037/xge0000517
5. Webb, T. W., et al. (2024). *The relational bottleneck as an inductive bias for efficient abstraction*. Trends in Cognitive Sciences. https://doi.org/10.1016/j.tics.2024.04.001
6. Mitchell, M. (2021). *Abstraction and analogy-making in artificial intelligence*. Annals of the New York Academy of Sciences. https://doi.org/10.1111/nyas.14619

## 14. Limitations and honest status

- This document is a test plan, not an experiment result.
- No fixtures or reference implementation are claimed to exist.
- No statistical test has been executed.
- No benchmark performance is claimed.
- No human cognitive equivalence is claimed.
- AL-132-19 and AL-132-20 remain L1.
- The active concept ontology must not be modified automatically.
- Human governance approval remains required for admission and activation.
