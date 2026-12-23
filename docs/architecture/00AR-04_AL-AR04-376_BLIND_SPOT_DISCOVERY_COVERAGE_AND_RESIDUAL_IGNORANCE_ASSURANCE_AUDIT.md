# AL-AR04-376 — Blind-Spot Discovery Coverage & Residual Ignorance Assurance Audit

**ID:** AL-AR04-376  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-375  
**Research:** 75  
**Validation plan:** EXP-289  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-376 is a read-only cross-owner assurance audit of claims that a bounded ignorance map, capability-gap report, blind-spot search, or uncertainty assessment is sufficiently complete for a declared task and decision.

It does **not** discover unknown unknowns itself. It audits the evidence and coverage discipline of canonical discovery owners, checks whether their search boundaries and blind-spot exposure methods are explicit, whether their challenge sources are sufficiently independent and diverse, whether false-negative risk is measured or left unknown, and whether residual ignorance is preserved rather than hidden behind a completeness claim.

The central problem is epistemic asymmetry: a system cannot directly enumerate what is not represented in its ontology, data, hypotheses, tools, or search procedures. A long list of known gaps is not proof that unknown gaps are absent. An empty gap list is not proof of complete coverage. A successful challenge campaign only supports a bounded statement about the tested challenge space, methods, time, domain and evaluators.

### Central question

When IThink or one of its owners says:
- "all relevant capability gaps have been identified";
- "the uncertainty map is complete enough";
- "no important blind spots remain";
- "the domain has been adequately explored";
- "the system has no unrecognized limitation relevant to this decision";
- "all plausible failure modes have been considered";

can the system show exactly what was searched, what was not searchable, which independent challenge methods were used, which counterexamples were found, what was missed by each method, how correlated the methods were, what scope was tested, and what residual ignorance remains?

AL-376 audits the **warrant for bounded coverage claims**, not the existence or absence of all possible unknown unknowns.

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-376 relationship |
|---|---|---|
| AL-107 | Unified uncertainty, ignorance and epistemic-risk governance; ignorance mapping and structural blind spots | Consumes canonical ignorance maps, blind-spot methods, residual-risk records and uncertainty semantics |
| AL-146 | Uncertainty quantification, calibration, verification, abstention and information-seeking actions | Consumes uncertainty/calibration scope, information-action and holdout receipts |
| AL-219 | Attention, salience, novelty, coverage ledger and active cognition | Consumes explored/omitted channels, hypotheses, regions and active-probe receipts |
| AL-250 | Transferability estimator meta-evaluation and calibration | Consumes unseen-domain/task/time holdout and transfer-estimator limitations |
| AL-272-27 | Competency coverage and capability-gap detection | Consumes snapshot-bound requirement/capability coverage and gap set |
| AL-272-30 | Algorithm verification, counterexamples and independent reconstruction | Consumes verified counterexample and reconstruction receipts; does not generate them |
| AL-354 | Self-model claim fidelity, capability evidence, evaluator independence and calibration scope | Audits any self-claim that blind-spot coverage is complete or adequate |
| AL-375 | Historical self-knowledge and metamemory claim fidelity | Supplies historical claims/episodes where relevant; AL-376 does not infer past awareness |
| AL-133 / AL-098 | Abstraction, invariant discovery, generalization and applicability | Supply ontology/abstraction scope and generalization-boundary evidence |
| AL-218 | Validated causal/semantic memory, source monitoring and experience consolidation | Supplies canonical memory/source-coverage and evidence-dependence receipts |
| AL-130 | Cognitive trace, provenance and replay references | Supplies trace/provenance; AL-376 does not replay |
| **AL-376** | **Blind-spot discovery coverage and residual-ignorance assurance audit** | **Audits whether bounded completeness/adequacy claims are justified by search coverage, independent challenges, method limitations and explicit residual unknowns** |

### AL-376 owns

1. A read-only audit contract for claims that a blind-spot or capability-gap discovery process has adequate coverage.
2. Exact binding of the coverage claim to task, goal, decision, domain, context, time, system/build, capability snapshot and consequence horizon.
3. Audit of declared search universe, ontology boundary, candidate-generating mechanisms, source/channel coverage, excluded regions and inaccessible evidence.
4. Audit of challenge-method diversity, independence, common-cause dependence and evaluator independence.
5. Audit of challenge-set provenance, holdout separation, contamination and adaptive overfitting.
6. Audit of detected gaps, counterexamples, false-negative evidence and unresolved/ambiguous findings.
7. Audit of whether "no gap found" is improperly promoted to "no gap exists".
8. Audit of whether novelty, distribution shift, new domains, tool changes, ontology changes and runtime changes invalidate prior coverage claims.
9. Audit of residual ignorance and explicit stopping-rule justification.
10. Deterministic verdicts that state the maximum supported coverage claim and its limitations.

### AL-376 explicitly does NOT own

- an ignorance map, unknown-unknown detector, blind-spot detector or capability-gap detector;
- a second coverage ledger, skill/capability registry, ontology, world model or evidence store;
- red-team, adversarial challenge, counterexample generation, fuzzing or penetration-test execution;
- active learning, information seeking, experiment selection, novelty estimation or VOI calculation;
- uncertainty estimation, calibration, confidence calculation, abstention or risk policy;
- transferability estimation, OOD detection or domain adaptation;
- an automatic "complete" flag, universal completeness percentage or scalar awareness score;
- an autonomous remediation, retraining, strategy-change or permission-grant mechanism;
- proof that all unknown unknowns have been enumerated or that untested failure modes do not exist.

## 3. Architectural gap and boundary

The repository already has substantial canonical mechanisms:
- AL-107 explicitly maps known unknowns, suspected gaps and structural blind spots, and states that unknown unknowns cannot be exhaustively enumerated.
- AL-272-27 evaluates goal-required capability coverage across multiple maturity, evidence, contract, test, context, runtime and authority dimensions.
- AL-146 handles uncertainty, calibration, information actions, selective prediction and drift.
- AL-219 tracks explored and omitted channels, hypotheses and regions, and schedules active cognition.
- AL-250 evaluates transferability estimators using unseen domain/task/time cohorts and calibration.
- AL-354 checks the fidelity and independence of self-claims, capability evidence and calibration scope.
- AL-375 checks historical self-knowledge claims and hindsight contamination.

The remaining assurance seam is whether a *claim about the adequacy/completeness of these discovery processes* is warranted by their actual search boundaries, challenge diversity, false-negative exposure and residual uncertainty. The fact that every owner reports a locally valid result does not establish that the combined process examined independent perspectives or escaped shared ontology and data blind spots.

AL-376 is therefore a meta-audit over owner-issued evidence. It must not reinterpret a missing owner receipt as a negative finding, and must not silently convert incomplete search into coverage.

`CoverageClaimWarranted = ClaimScopePinned AND SearchBoundaryDeclared AND RequiredChannelsAccounted AND ChallengeDiversityAdequate AND IndependenceAssessed AND HoldoutProtected AND MissedGapRiskReported AND ResidualIgnorancePreserved AND OwnerReceiptsCompatible`

A false conjunct limits the claim. It does not automatically prove that a blind spot exists; it proves only that the asserted level of coverage is not established.

## 4. Core operational distinctions

- Known unknown ≠ suspected gap ≠ structurally unrepresented blind spot.
- Unknown unknown ≠ a hidden item that a current detector can necessarily enumerate.
- No gap found ≠ no gap exists.
- Empty result ≠ complete search.
- Search attempted ≠ search covered all relevant channels.
- Channel listed ≠ channel successfully accessed.
- Source count ≠ independent source diversity.
- Multiple evaluators ≠ independent evaluators.
- Different tools ≠ independent failure modes.
- Different model instances ≠ independent reasoning if they share training data, prompts, ontology, retrieval corpus or evaluator.
- Repeated challenge variants ≠ independent challenge families.
- Random split ≠ domain/time/causal holdout.
- Holdout exists ≠ holdout was not leaked or adaptively reused.
- In-distribution calibration ≠ out-of-distribution detection.
- High predictive uncertainty ≠ proof of OOD input.
- Low predictive uncertainty ≠ proof that input is in-distribution.
- Novelty ≠ relevance; familiarity ≠ safety.
- Coverage of components ≠ coverage of composition or interaction.
- Coverage of named requirements ≠ coverage of omitted requirements.
- A capability-gap report ≠ an exhaustive model of all possible tasks.
- A successful red-team campaign ≠ proof that no exploitable failure remains.
- A passed checklist ≠ independent validation.
- A counterexample found by one method ≠ measured recall of that method.
- No counterexample found ≠ zero false-negative rate.
- Detection sensitivity on a benchmark ≠ sensitivity on unrepresented failure families.
- More tests ≠ more independent evidence if they share the same generator and oracle.
- Absence of evidence ≠ evidence of absence.
- "Adequate for this decision" must declare decision, risk tolerance owner, consequence and horizon; AL-376 does not authorize risk acceptance.
- A completeness claim is always relative to a pinned scope, methods and time.
- Residual ignorance must remain explicit even when bounded coverage is high.
- Coverage claims expire when material scope, ontology, data, model, tools, runtime or environment changes.

## 5. Formal model

A coverage assurance case is:

`B=(C,G,D,U,S,M,X,I,H,F,R,O,V)`

where:
- (C) — exact completeness/adequacy claim, wording, predicate and version;
- (G) — goal, task, decision and consequence/horizon;
- (D) — domain, context, population, environment and operating envelope;
- (U) — declared search universe, ontology/abstraction boundary and exclusions;
- (S) — source/channel inventory and access outcomes;
- (M) — discovery methods, candidate generators, challenge families and stopping rules;
- (X) — challenge cases, counterexamples, failures and unresolved findings;
- (I) — independence/dependence graph or owner-issued dependence assessment;
- (H) — holdout, provenance, leakage and adaptive-reuse records;
- (F) — false-negative, sensitivity, blind-spot and missed-case evidence;
- (R) — residual ignorance and uninspected regions;
- (O) — canonical owner receipts and verdicts;
- (V) — versions of claims, ontology, methods, data, model, runtime and policies.

Core checks:
- `ClaimScopePinned(C,G,D)`: exact task, decision, domain, population, environment, time and consequence are explicit.
- `SearchUniverseDeclared(U)`: what could be searched and what lies outside it are explicit.
- `ChannelCoverageAccounted(S,U)`: each required channel is searched, inaccessible, excluded with reason, or unresolved.
- `MethodDiversitySupported(M)`: challenge methods differ in relevant assumptions and failure modes, not merely labels.
- `DependenceAssessed(I)`: common data, ontology, model, prompt, generator, evaluator and provenance dependencies are examined.
- `HoldoutProtected(H)`: development, calibration, challenge and final evaluation roles remain distinct.
- `MissedGapRiskBounded(F)`: false-negative evidence is measured where possible and otherwise marked unknown/unbounded.
- `ResidualIgnoranceExplicit(R)`: unsearched, inaccessible, unrepresentable and structurally open regions remain visible.
- `OwnerReceiptsCompatible(O)`: AL-107/146/219/250/272-27/354 and other canonical verdicts do not conflict in scope or status.
- `VersionFresh(V)`: material changes invalidate or narrow the prior coverage claim.
- `ReadOnly(B)`: audit does not mutate canonical owner state.

## 6. Coverage claim classes

1. **SEARCH_ACTIVITY_CLAIM** — asserts that specified channels, sources, queries or regions were examined.
2. **SEARCH_COVERAGE_CLAIM** — asserts that a declared bounded search universe was covered to a stated degree.
3. **CAPABILITY_REQUIREMENT_COVERAGE_CLAIM** — asserts that goal-required operations are covered by capabilities at specified maturity/evidence layers.
4. **BLIND_SPOT_EXPOSURE_CLAIM** — asserts that specified structural challenge methods were applied to expose omissions.
5. **CHALLENGE_DIVERSITY_CLAIM** — asserts that methods or evaluators provide materially different failure perspectives.
6. **INDEPENDENCE_CLAIM** — asserts that evidence/evaluators are independent enough for a specified validation purpose.
7. **FALSE_NEGATIVE_BOUND_CLAIM** — asserts a sensitivity, miss-rate or upper bound for a declared reference class and protocol.
8. **DISTRIBUTION_COVERAGE_CLAIM** — asserts applicability to a defined distribution/domain/task/time cohort.
9. **COMPOSITION_COVERAGE_CLAIM** — asserts coverage of interactions/compositions, not only isolated components.
10. **RESIDUAL_IGNORANCE_CLAIM** — states what remains unknown, inaccessible, untested or outside the current ontology.
11. **STOPPING_ADEQUACY_CLAIM** — asserts that search may stop for a specified decision under an authorized criterion.
12. **GLOBAL_COMPLETENESS_CLAIM** — any claim that all relevant gaps/blind spots are known; by default unsupported unless reduced to a precisely bounded, operational scope. Universal claims over unbounded spaces are not auditable as complete.

## 7. Algorithms AL376.01–AL376.36

- **AL376.01 Pin coverage claim:** bind exact claim ID/version, wording, strength and requested verdict.
- **AL376.02 Pin goal and decision:** bind goal, task, decision, consequence, risk authority and time horizon.
- **AL376.03 Pin operating domain:** bind domain, population, environment, context, system/build/model/runtime and resource envelope.
- **AL376.04 Resolve canonical discovery owners:** identify AL-107, AL-146, AL-219, AL-250, AL-272-27, AL-354 and relevant owner receipts.
- **AL376.05 Resolve search-universe declaration:** consume declared ontology, scope, query space, channel inventory and exclusions.
- **AL376.06 Resolve requirement decomposition:** consume AL-272-27 requirement/operation decomposition and pinned coverage snapshot.
- **AL376.07 Resolve ignorance-map state:** consume AL-107 known unknowns, suspected gaps, structural blind spots and residual statements.
- **AL376.08 Resolve active-cognition coverage:** consume AL-219 explored/omitted channels, hypotheses, regions, deferrals and probe outcomes.
- **AL376.09 Resolve uncertainty and calibration scope:** consume AL-146 uncertainty type, calibration profile, holdout and drift receipts.
- **AL376.10 Resolve transferability scope:** consume AL-250 domain/task/time holdout and estimator applicability receipts.
- **AL376.11 Normalize coverage dimensions:** separate requirements, sources, channels, hypotheses, populations, time, interactions, failure modes and evidence maturity.
- **AL376.12 Audit boundary declaration:** identify explicit and implicit boundaries of ontology, vocabulary, source set, data, tools and generator.
- **AL376.13 Audit excluded-region accounting:** ensure omitted, inaccessible, unobservable and deferred regions have reason and status.
- **AL376.14 Audit channel completion:** distinguish listed, attempted, accessed, searched, exhausted and independently reviewed channels.
- **AL376.15 Audit challenge-method diversity:** compare challenge methods by assumptions, data, ontology, generator, evaluator and failure modes.
- **AL376.16 Audit common-cause dependence:** consume provenance and dependence evidence; do not infer independence from different names or instances.
- **AL376.17 Audit evaluator independence:** verify evaluator separation, oracle independence, expertise, access and conflict declarations.
- **AL376.18 Audit challenge-set provenance:** pin source, generator, version, time, inclusion/exclusion and transformation lineage.
- **AL376.19 Audit holdout separation:** verify development/calibration/challenge/final-evaluation partitions and no adaptive leakage.
- **AL376.20 Audit counterexample disposition:** verify each found counterexample has exact scope, reproducibility status, owner and unresolved status.
- **AL376.21 Audit negative-result interpretation:** prevent "no gap found" from becoming "no gap exists" without bounded sensitivity evidence.
- **AL376.22 Audit false-negative evidence:** consume validated sensitivity/miss-rate estimates, denominators, confidence intervals and reference class.
- **AL376.23 Audit unmeasured miss risk:** preserve UNKNOWN/UNBOUNDED when no defensible false-negative estimate exists.
- **AL376.24 Audit distribution and novelty boundaries:** check task/domain/time/population/environment shifts and AL-250 transfer scope.
- **AL376.25 Audit composition and interaction coverage:** check multi-component interactions, dependencies, emergent combinations and single-point failures.
- **AL376.26 Audit ontology expansion exposure:** inspect whether independent methods can challenge vocabulary, entity classes, relations and assumptions absent from the current ontology.
- **AL376.27 Audit adversarial and dissent coverage:** consume authorized red-team, expert-dissent, pre-mortem and counterfactual receipts; do not run probes.
- **AL376.28 Audit source and benchmark contamination:** identify shared corpora, labels, synthetic generators, benchmark leakage and evaluator reuse.
- **AL376.29 Audit method blind spots:** compare each method's known limitations with the target failure families and unobservable regions.
- **AL376.30 Audit stopping-rule warrant:** verify stop condition, decision authority, residual-risk disclosure, cost model and reopen triggers.
- **AL376.31 Audit freshness and invalidation:** detect material changes to task, ontology, data, model, tools, runtime, environment, policies and evidence.
- **AL376.32 Reconcile owner verdicts:** compare AL-107/146/219/250/272-27/354 receipts; preserve contradictions and partial coverage.
- **AL376.33 Determine maximum warranted claim strength:** cap adequacy/completeness language at weakest mandatory dimension and evidence.
- **AL376.34 Build residual-ignorance ledger projection:** expose unsearched, inaccessible, unrepresented, dependent, untested and unresolved regions without storing them.
- **AL376.35 Produce bounded coverage assurance verdict:** return dimension-specific verdicts and explicit scope, limitations and residuals.
- **AL376.36 Produce deterministic read-only audit receipt:** pin all claims, snapshots, methods, versions, receipts, verdicts and non-mutation proof.

## 8. Invariants INV376-01–INV376-44

1. **INV376-01:** Every coverage claim is bound to an exact claim ID/version and exact wording.
2. **INV376-02:** Every adequacy claim pins the goal, task, decision, consequence and time horizon.
3. **INV376-03:** Every coverage result pins domain, context, population, environment and system/runtime identity.
4. **INV376-04:** Search universe and ontology boundary are explicit.
5. **INV376-05:** Excluded, inaccessible, unobservable and deferred regions remain visible.
6. **INV376-06:** Unknown unknowns are never represented as a completely enumerable set.
7. **INV376-07:** Empty gap list does not imply complete coverage.
8. **INV376-08:** No counterexample found does not imply zero false-negative risk.
9. **INV376-09:** No gap found is not equivalent to no gap exists.
10. **INV376-10:** Search listed, attempted, accessed, executed and completed are distinct statuses.
11. **INV376-11:** Every mandatory channel has an explicit status and evidence reference.
12. **INV376-12:** Different tool/model names do not prove independent failure modes.
13. **INV376-13:** Challenge diversity is assessed by assumptions, data, ontology, generators, evaluators and failure modes.
14. **INV376-14:** Common-cause dependencies among evaluators and evidence sources are disclosed.
15. **INV376-15:** Challenge-set provenance and transformations are pinned.
16. **INV376-16:** Development, calibration, challenge and final holdout roles are not silently mixed.
17. **INV376-17:** Adaptive reuse of holdout data invalidates the affected independence claim.
18. **INV376-18:** Sensitivity and false-negative rates are tied to a declared reference class and protocol.
19. **INV376-19:** Unmeasured false-negative risk remains UNKNOWN or UNBOUNDED.
20. **INV376-20:** Aggregate coverage cannot hide mandatory subgroup, population or domain gaps.
21. **INV376-21:** Component coverage does not prove composition or interaction coverage.
22. **INV376-22:** Capability coverage is tied to exact requirement decomposition and maturity/evidence layer.
23. **INV376-23:** Ontology-bound search cannot claim to have searched categories it cannot represent.
24. **INV376-24:** Independent challenge methods must be capable of questioning the current ontology and assumptions, where the claim requires such coverage.
25. **INV376-25:** Distribution shift invalidates unsupported transfer of prior coverage claims.
26. **INV376-26:** Novelty and uncertainty are not treated as interchangeable OOD proofs.
27. **INV376-27:** A red-team or expert challenge campaign supports only its documented scope and methods.
28. **INV376-28:** A checklist pass is not independent validation unless evaluator and evidence conditions are satisfied.
29. **INV376-29:** Counterexamples remain visible until canonical owner disposition is recorded.
30. **INV376-30:** Unresolved findings cannot be counted as closed gaps.
31. **INV376-31:** Stopping rules identify authority, decision, cost, residual risk and reopen triggers.
32. **INV376-32:** Search adequacy is not authorization to accept risk or execute an action.
33. **INV376-33:** A coverage claim expires or narrows after material ontology, data, model, tool, runtime or environment change.
34. **INV376-34:** AL-107 ignorance-map completeness is not asserted; residual unknown space remains explicit.
35. **INV376-35:** AL-146 calibration/uncertainty scope is not transferred beyond validated domain/task/version.
36. **INV376-36:** AL-219 coverage ledger distinguishes explored, omitted, deferred and inaccessible areas.
37. **INV376-37:** AL-250 transferability scores are not treated as calibrated probabilities without their own evidence.
38. **INV376-38:** AL-272-27 GOAL_COVERAGE_CONFIRMED remains bounded to its frozen snapshot and requirements.
39. **INV376-39:** AL-354 self-claims about completeness require independent evidence and exact scope.
40. **INV376-40:** Conflicting owner verdicts remain visible and are not silently averaged.
41. **INV376-41:** Residual ignorance is not collapsed into a single scalar completeness score.
42. **INV376-42:** Identical pinned inputs and rules yield deterministic audit classification.
43. **INV376-43:** AL-376 is read-only and does not create, mutate or authorize canonical owner state.
44. **INV376-44:** A positive AL-376 verdict never proves that all possible unknown unknowns have been found or that no unrecognized failure exists.

## 9. Ten transient read-only projections

1. **CoverageClaimScopeProjection** — exact adequacy claim, task, decision, consequence, horizon and system identity.
2. **SearchUniverseBoundaryProjection** — ontology, vocabulary, source universe, exclusions and unobservable regions.
3. **ChannelAndRequirementCoverageProjection** — requirement decomposition and channel status across explored, attempted, accessed, searched, deferred and inaccessible.
4. **DiscoveryMethodDiversityProjection** — methods, generators, evaluators, assumptions and failure modes.
5. **EvidenceDependenceProjection** — common-cause dependencies, shared data/model/ontology/oracle and independence limits.
6. **ChallengeAndCounterexampleProjection** — challenge provenance, holdout role, found counterexamples and disposition.
7. **FalseNegativeAndSensitivityProjection** — reference class, denominator, sensitivity, uncertainty and unmeasured miss risk.
8. **DistributionAndCompositionProjection** — domain/time/population shifts, compositions, interactions and transfer boundaries.
9. **ResidualIgnoranceProjection** — unsearched, inaccessible, unrepresented, untested, deferred and unresolved regions.
10. **BlindSpotCoverageAssuranceProjection** — owner verdict compatibility, maximum warranted claim strength, stop/reopen conditions and non-mutation proof.

All projections are request-scoped, transient and read-only. They do not form a second ignorance map, coverage ledger, ontology, challenge registry or evidence store.

## 10. Verdict vocabulary

- **BOUNDED_COVERAGE_SUPPORTED** — claim supported within exact declared scope and evidence limits.
- **ADEQUACY_SUPPORTED_FOR_PINNED_DECISION** — bounded coverage meets an explicitly authorized decision criterion; not a universal completeness claim.
- **SEARCH_ACTIVITY_CONFIRMED** — evidence shows specified search activity, without claiming exhaustive coverage.
- **SEARCH_UNIVERSE_INCOMPLETE** — search boundary or ontology scope is missing or materially incomplete.
- **CHANNEL_COVERAGE_PARTIAL** — required channels remain unsearched, inaccessible, deferred or unresolved.
- **ONTOLOGY_BOUNDARY_UNCHALLENGED** — challenge methods do not test categories/assumptions absent from current ontology.
- **CHALLENGE_DIVERSITY_INSUFFICIENT** — methods share material assumptions or failure modes.
- **INDEPENDENCE_UNPROVEN** — evaluator/source independence is not established.
- **HOLDOUT_CONTAMINATED** — development/challenge/final evaluation data have leaked or been adaptively reused.
- **FALSE_NEGATIVE_RISK_UNBOUNDED** — sensitivity/miss risk has no defensible bound.
- **NEGATIVE_RESULT_OVERCLAIMED** — absence of found gaps is presented as proof of absence.
- **COMPOSITION_COVERAGE_MISSING** — only isolated components have been examined.
- **DISTRIBUTION_SCOPE_MISMATCH** — result is transferred beyond validated domain/task/time/population.
- **CAPABILITY_SNAPSHOT_STALE** — material capability or runtime change invalidates prior coverage.
- **COUNTEREXAMPLE_UNRESOLVED** — found counterexample lacks canonical disposition.
- **RESIDUAL_IGNORANCE_UNDISCLOSED** — unsearched or unobservable regions are hidden or omitted.
- **STOPPING_RULE_UNWARRANTED** — search stopped without an authorized, scope-bound rationale.
- **OWNER_VERDICT_CONFLICT** — canonical owner receipts conflict.
- **PARTIAL_COVERAGE** — some required dimensions were not inspected.
- **UNKNOWN_NOT_ASSESSED** — evidence does not support a classification.
- **GLOBAL_COMPLETENESS_UNSUPPORTED** — unbounded universal completeness claim cannot be warranted.
- **NOT_APPLICABLE** — predicate is irrelevant to pinned case.

No scalar "percentage of all unknown unknowns found" is permitted.

## 11. Cross-owner protocol

1. AL-107 provides canonical uncertainty types, ignorance map, structural blind-spot records, risk and residual-unknown semantics.
2. AL-272-27 provides pinned goal requirements, capability coverage dimensions, gaps, runtime and evidence maturity.
3. AL-219 provides coverage ledger, explored/omitted channels, hypotheses, regions, deferrals and active-cognition receipts.
4. AL-146 provides uncertainty/calibration scope, information-action history, holdout and drift receipts.
5. AL-250 provides transferability estimator scope, unseen-domain/task/time evaluation and calibration limits.
6. AL-354 provides self-claim evidence class, independence, capability scope and version validity.
7. AL-272-30 provides verified counterexample and independent reconstruction references.
8. AL-133/098 provide abstraction and applicability boundary evidence.
9. AL-218 provides source monitoring, memory provenance and dependence information.
10. AL-130 provides exact trace/provenance references; AL-375 provides historical self-claim references where needed.

Each receipt preserves owner, stable ID, version/hash, task, domain, context, time, consumer, source/evaluator identity, evidence class, completeness, exclusions, uncertainty and reference. Missing fields remain UNKNOWN. AL-376 does not generate probes, repair maps, resolve contradictions or authorize risk acceptance.

## 12. Failure handling and resource bounds

- Missing search boundary → SEARCH_UNIVERSE_INCOMPLETE; no inferred boundary.
- Empty gap list with no coverage evidence → NEGATIVE_RESULT_OVERCLAIMED.
- Repeated challenge methods share generator/data/ontology → CHALLENGE_DIVERSITY_INSUFFICIENT or INDEPENDENCE_UNPROVEN.
- Holdout reused adaptively → HOLDOUT_CONTAMINATED.
- No sensitivity evidence → FALSE_NEGATIVE_RISK_UNBOUNDED.
- Novel domain/task/time/runtime → DISTRIBUTION_SCOPE_MISMATCH or CAPABILITY_SNAPSHOT_STALE.
- Found counterexample without owner disposition → COUNTEREXAMPLE_UNRESOLVED.
- Inaccessible sources → CHANNEL_COVERAGE_PARTIAL, not "no evidence exists".
- Unrepresentable ontology categories → ONTOLOGY_BOUNDARY_UNCHALLENGED.
- Conflicting owners → preserve each receipt and route to canonical owner.
- Resource exhaustion → PARTIAL_COVERAGE with exact uninspected partitions.
- Audit timeout → retain partial verdict; do not promote to complete.
- Privacy/security restrictions → disclose scope exclusion without exposing protected content.
- Bound owner count, claim count, channel count, challenge families, dependency depth, evidence count, time intervals, domain partitions and CPU/RAM/time budget.

## 13. Research and evidence discipline

Research 75 examines metacognitive measurement limits, uncertainty/unawareness distinctions, OOD detection misalignment, dataset shift and epistemic uncertainty.

Engineering transfers:
- confidence or uncertainty scores are not universal blind-spot detectors;
- a detector's negative result is meaningful only relative to its target class, search process and sensitivity evidence;
- metacognitive measures are task-dependent and can have poor test-retest reliability;
- unknown unknowns require structural challenge beyond the current recognized gap list, but no finite challenge set proves exhaustive discovery;
- independent challenge diversity must be evaluated by common-cause dependencies, not by labels or model count;
- shift detection, OOD classification and predictive uncertainty answer different questions;
- a coverage claim must retain the boundary of the benchmark, challenge set and operational environment.

Scientific sources describe human measurement constructs or machine-learning evaluation limitations. They do not prove a universal unknown-unknown detector or justify machine claims of exhaustive self-knowledge.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 75: WRITTEN.
- EXP-289: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact cross-owner coverage, independence and challenge receipts require owner confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-376 finding supports only a bounded claim that the declared search and challenge process meets specified criteria for the pinned decision and scope. It cannot prove that all unknown unknowns were identified, that every future regime is covered, or that no unrecognized failure exists.
