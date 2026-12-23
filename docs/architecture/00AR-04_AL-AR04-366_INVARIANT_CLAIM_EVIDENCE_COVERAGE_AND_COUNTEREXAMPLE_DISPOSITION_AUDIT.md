# AL-AR04-366 — Invariant Claim Evidence Coverage & Counterexample Disposition Audit

**ID:** AL-AR04-366  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-365  
**Research:** 65  
**Validation plan:** EXP-279  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-366 is a read-only assurance audit for a specific, versioned invariant/generalization claim. It checks whether the evidence manifest, tested cases/environments, declared transformations, formal or statistical warrant, counterexamples, exclusions, uncertainty, applicability envelope and claim wording support one another.

It answers:

**Does the evidence actually warrant this exact invariant claim, at this exact level of generality and within this exact scope; have counterexamples and failed tests been handled without erasure; and does the claim's epistemic status match the method that produced it?**

The audit applies to:
- mathematical/formal invariants with proof obligations;
- program/algorithm invariants under a declared operational semantics;
- empirical regularities observed across cases;
- predictive invariance across environments;
- candidate causal/mechanistic invariants;
- physical/engineering relations with a stated regime of validity;
- cross-level or cross-domain abstractions;
- statistical, probabilistic and approximate invariants.

These classes are not interchangeable. AL-366 does not discover invariants, construct abstractions, infer laws, generate counterexamples, run experiments, perform causal identification, prove theorems, revise scopes or approve knowledge. It audits outputs produced by canonical owners.

## 2. Critical owner-boundary finding

Repository inspection found existing owners whose responsibilities overlap the proposed topic. AL-366 is therefore deliberately narrower than a new invariant-discovery or abstraction engine.

| Existing owner | Canonical responsibility | AL-366 relationship |
|---|---|---|
| AL-133 | Abstraction, invariant discovery, multilevel generalization; 22 algorithms and 60 invariants | Consumes candidate, mapping, evidence, scope, counterexample and generalization artifacts; does not repeat discovery |
| AL-326 | Hierarchical abstraction governance, invariant stability, applicability boundaries | Consumes envelope, stability, abstraction-loss, revision and owner decisions; does not manage a second abstraction registry |
| AL-350 | Cross-owner transfer-claim integrity and evidence reconciliation; includes candidate-invariant lineage | Reuses AL-350 when an invariant is part of a transfer claim; AL-366 focuses on the invariant claim's own warrant, including non-transfer/local claims |
| AL-272-32 | Algorithm generalization, transfer and applicability | Consumes canonical applicability/transfer evidence |
| AL-272-33 | Generalized algorithm schema induction and compositional synthesis | Consumes schema-induction and verification receipts |
| AL-272-38 | Causal reasoning, interventions and mechanism discovery | Does not infer causal status; checks causal-owner receipts |
| AL-272-39/40 | Scientific inquiry and evidence synthesis | Consumes protocol, synthesis, cohort-dependence and evidence-quality records |
| AL-272-41/42 | Knowledge graph/concept construction and formal rule reasoning | Consumes semantic definitions, formal theories, derivations and consistency reports |
| AL-272-46 | Symbolic equation/model structure discovery and invariant detection | Consumes equation/model and invariant-discovery results; does not repeat model discovery |
| AL-130/131 | Discrepancy diagnosis, hypothesis lifecycle, belief revision | Routes counterexample/conflict findings; never edits beliefs |

AL-241 is documented in the README as a historical audit, not a separate active competence. It is not treated as an independent runtime owner.

The exact APIs, schemas and current runtime status of these owners require owner review. Logical names in this specification do not assert that a specific table, service or runtime method already exists.

## 3. Problem statement

A candidate may look stable while its warrant is inadequate. Common causes:
1. The claim is broader than the evidence cohort.
2. Multiple cases are descendants of one source, dataset, instrument or experimental pipeline.
3. Environments differ only superficially and do not challenge the suspected mechanism.
4. The test set was selected after observing candidate performance.
5. The same observations were used for discovery, tuning and validation.
6. A failed test or counterexample is silently excluded as an "outlier".
7. A counterexample is outside the declared scope, but the scope was written after seeing it.
8. An abstract counterexample is mistaken for a concrete counterexample, or vice versa.
9. A formal proof is claimed when only finite testing was performed.
10. A statistical non-rejection is treated as proof of invariance.
11. Invariance of prediction error is confused with invariance of mechanism.
12. Multiple candidate invariants or environments were tested but multiplicity/selection is not reported.
13. Missing environments or unobserved regions are treated as negative evidence.
14. A stable correlation is elevated to a causal law without causal assumptions.
15. A universal law label hides a regime, approximation or scale limit.
16. A score combines incompatible dimensions and obscures a decisive failure.
17. The invariant definition changes after evidence collection without a new claim version.
18. The claim's epistemic status is stronger than its owner-issued proof/test receipt.
19. An abstraction loses information needed to distinguish a known exception.
20. A previously valid invariant is reused after its context, model, instrument or theory version changes.

The audit establishes a claim-level evidence/warrant consistency report. It does not decide the truth of the world-level claim independently of its domain owners.

## 4. Core distinctions

- Candidate invariant ≠ verified invariant.
- Finite survival under tested transformations ≠ universal invariance.
- Statistical non-rejection ≠ proof of equality or invariance.
- Predictive invariance ≠ causal mechanism invariance.
- Correlation stability ≠ causal law.
- Formal proof under assumptions ≠ empirical truth of assumptions.
- No counterexample found ≠ no counterexample exists.
- Abstract counterexample ≠ concrete counterexample.
- Counterexample outside predeclared scope ≠ irrelevant by default.
- Exception ≠ refutation of every narrower claim.
- Scope restriction after a counterexample ≠ prospective validation.
- Repeated samples from one source ≠ independent environments.
- Invariance under one transformation family ≠ invariance under all transformations.
- Robustness on a benchmark ≠ out-of-distribution guarantee.
- A metric or p-value ≠ epistemic status.
- A high score cannot compensate for a violated logical precondition.

## 5. Formal audit object

Pin exact immutable references to:
- invariant/generalization claim (I), statement text, formal definition and version;
- claim class and intended epistemic status;
- source owner, owner version and discovery activity;
- abstraction/mapping path and concrete-to-abstract correspondence;
- declared transformation family (mathcal{T}), assumptions and permitted operations;
- tested cases, environments, cohorts, regimes and untested regions;
- evidence manifest, provenance, source-dependence groups and data cutoffs;
- validation design, holdout/replication boundaries, protocol and metrics;
- proof object or statistical test/model receipt, including assumptions and tool versions;
- counterexamples, failed tests, exceptions, anomalies and their disposition history;
- applicability envelope, exclusions, scope revision history and downstream consumers;
- causal owner receipts when causal/mechanistic status is claimed;
- safety/authority receipts when claim use is consequential.

The audit emits a claim-level verdict:

`INVARIANT_WARRANT ∈ {FORMALLY_PROVED_WITHIN_ASSUMPTIONS, EMPIRICALLY_SUPPORTED_WITHIN_SCOPE, STATISTICALLY_COMPATIBLE_WITH_INVARIANCE, CANDIDATE_ONLY, SCOPE_TOO_BROAD, EVIDENCE_DEPENDENCE_UNRESOLVED, VALIDATION_LEAKAGE, COUNTEREXAMPLE_UNRESOLVED, COUNTEREXAMPLE_WITHIN_SCOPE, WARRANT_MISMATCH, OWNER_CONFLICT, INSUFFICIENT_COVERAGE, STALE, UNKNOWN, NOT_APPLICABLE}`

A verdict is not a new truth value and does not replace the canonical epistemic status.

## 6. Required audit sequence

1. Pin Cognitive Identity, runtime epoch, claim ID/version, owner and audit time.
2. Resolve canonical claim and exact definition; reject ambiguous identity.
3. Resolve the claim class: formal, algorithmic, empirical, predictive, causal, mechanistic, statistical, physical or mixed.
4. Resolve discovery method, algorithm/tool version, configuration and source artifacts.
5. Pin declared scope, transformations, assumptions, exceptions and applicability envelope as they existed before validation.
6. Reconstruct claim lineage from concrete cases to abstract representation and claim wording.
7. Reconcile all supporting, contradicting, qualifying and missing evidence.
8. Group evidence by independent origin, dataset, cohort, instrument, site, environment and preprocessing lineage.
9. Determine whether the tested cases span the dimensions that matter to the claimed invariance.
10. Inspect whether environments challenge the suspected mechanism or merely repeat similar conditions.
11. Check discovery/tuning/validation separation and information leakage.
12. Reconstruct all attempted tests, including failed, aborted, censored and inconclusive runs.
13. Verify counterexample identity, validity, scope, reproducibility and owner disposition.
14. Distinguish real counterexample, spurious abstract witness, measurement artifact, exception, scope mismatch and unresolved anomaly.
15. Verify scope existed before exposure to validation/counterexample evidence; otherwise flag post-hoc scope repair.
16. Match warrant type to claim class: proof, bounded model checking, finite test, statistical test, observational evidence or intervention evidence.
17. Check assumptions, identifiability, power, calibration, multiplicity, model misspecification and test limitations where applicable.
18. For causal claims, require causal-owner assumptions and receipts; prediction invariance alone is insufficient.
19. Verify transformations and their exact semantics; do not infer untested transformation closure.
20. Check abstraction loss and whether omitted distinctions could invalidate the claim.
21. Check untested regions and explicit unknowns.
22. Check version drift, context drift, instrument calibration and changed theory/model.
23. Check that the claim text does not overstate the owner-issued result.
24. Route findings to canonical owners; do not modify their records.
25. Emit reproducible claim-level report and non-mutation proof.

## 7. Warrant classes

### 7.1 FORMAL_PROOF

Requires a proof artifact or trusted proof-checker receipt bound to:
- exact formal statement;
- theory/axiom set and assumptions;
- semantics and proof calculus;
- definitions and symbol versions;
- proof checker and version;
- proof result and dependency set.

A proof proves the statement only under its assumptions and formal semantics. It does not empirically establish that a physical system satisfies those assumptions.

### 7.2 FORMAL_MODEL_CHECK

Requires exact transition system/model, abstraction relation, property, semantics, bounds or completeness conditions, model checker version and counterexample concretization status. A bounded pass is not an unbounded proof unless the owner explicitly establishes the required completeness bound.

### 7.3 EMPIRICAL_SUPPORT

Requires a frozen claim, prospective validation boundary, relevant cases/environments, measurement model, provenance, protocol and uncertainty. It supports a scoped empirical statement, not universal necessity.

### 7.4 STATISTICAL_COMPATIBILITY

Requires named null/alternative hypotheses, test statistic, sampling assumptions, alpha or decision threshold, multiplicity handling, power/precision, sample/environment structure and limitations. Failure to reject a violation is not proof of invariance.

### 7.5 CAUSAL_OR_MECHANISTIC_WARRANT

Requires a canonical causal/mechanistic owner receipt, assumptions, intervention/identification conditions, alternative explanations and scope. Stable prediction across environments alone cannot upgrade a predictive relation into a causal mechanism.

### 7.6 CANDIDATE_OR_HEURISTIC

Includes pattern similarity, compression/MDL preference, symbolic regression candidates, representation learning, expert conjecture and unvalidated extrapolation. These may motivate a claim but cannot be reported as proof.

## 8. Counterexample disposition model

Every candidate counterexample remains an immutable evidence object with:
- exact claim version tested;
- source/target context and scope at test time;
- test protocol and run ID;
- observed witness and raw source references;
- reproduction status;
- measurement/instrument validity;
- relation to declared assumptions and transformation family;
- classification and rationale by canonical owner;
- reviewer/authority and timestamp;
- downstream dependent claims requiring re-evaluation.

Permitted dispositions:
- `CONFIRMED_WITHIN_SCOPE`
- `CONFIRMED_OUTSIDE_PREDECLARED_SCOPE`
- `SPURIOUS_ABSTRACT_WITNESS`
- `MEASUREMENT_OR_PIPELINE_ARTIFACT`
- `DUPLICATE_DEPENDENT_EVIDENCE`
- `UNRESOLVED`
- `REPRODUCTION_FAILED_INCONCLUSIVE`
- `CLAIM_VERSION_MISMATCH`

AL-366 does not decide these dispositions itself. It checks the owner's decision, evidence and timing. A confirmed in-scope counterexample must make a universal claim fail its declared warrant check; the audit does not silently delete it or automatically choose a narrower replacement claim.

## 9. Scope and prospective validation

A scope definition must identify, where relevant:
- domain and environment family;
- population/object class and selection mechanism;
- task, outcome and operational definitions;
- spatial/temporal scale and horizon;
- material, geometry, physical regime and boundary conditions;
- intervention/perturbation family;
- instruments, calibration and measurement uncertainty;
- units, coordinate frames and model/theory assumptions;
- approximation order, tolerance and numerical regime;
- known exceptions, excluded regions and unresolved boundaries.

The audit distinguishes:
- predeclared scope;
- discovery scope;
- tuning scope;
- validation scope;
- external/replication scope;
- untested scope.

If a scope is narrowed after a counterexample is observed, preserve the original claim and label the new version POST_HOC_RESTRICTED until independently validated on data not used to select the restriction.

## 10. Algorithms AL366.01–AL366.36

- **AL366.01 Pin invariant claim:** bind claim identity/version, Cognitive Identity, runtime epoch and owner.
- **AL366.02 Resolve claim semantics:** retrieve exact statement, formal definition, variables, quantifiers and operational meaning.
- **AL366.03 Classify claim type:** distinguish formal, algorithmic, empirical, statistical, predictive, causal, mechanistic and physical claims.
- **AL366.04 Resolve discovery lineage:** pin generating owner, algorithm, configuration, inputs and activity.
- **AL366.05 Pin pre-validation scope:** resolve scope/envelope version and timestamp before validation evidence exposure.
- **AL366.06 Resolve transformation family:** pin transformations, operators, invariance relation and declared closure.
- **AL366.07 Reconstruct abstraction path:** link concrete examples, representation mappings, abstractions and final claim.
- **AL366.08 Reconcile evidence manifest:** enumerate support, contradiction, qualification, missingness and exclusions.
- **AL366.09 Group evidence dependencies:** detect shared source, cohort, instrument, site, dataset and preprocessing ancestry.
- **AL366.10 Audit environment diversity:** inspect whether environments vary along claim-relevant dimensions.
- **AL366.11 Audit transformation coverage:** compare tested transformations with the declared transformation family.
- **AL366.12 Audit discovery/validation separation:** detect reuse of discovery or tuning outcomes in validation.
- **AL366.13 Audit holdout integrity:** verify frozen split, cutoff, external cohort and leakage barriers.
- **AL366.14 Reconstruct failed tests:** include failed, aborted, censored, inconclusive and missing runs.
- **AL366.15 Resolve counterexample lineage:** pin witness, claim version, test, source and exact context.
- **AL366.16 Audit counterexample reproduction:** consume canonical reproduction status and raw evidence.
- **AL366.17 Audit counterexample classification:** verify owner rationale for confirmed, spurious, artifact, outside-scope or unresolved status.
- **AL366.18 Audit counterexample disposition timing:** detect post-hoc exclusion or scope repair.
- **AL366.19 Audit formal proof warrant:** verify statement, assumptions, theory, proof object and checker receipt.
- **AL366.20 Audit model-checking warrant:** verify transition model, abstraction relation, bounds and concrete witness feasibility.
- **AL366.21 Audit statistical warrant:** inspect null/alternative, power, uncertainty, multiplicity, test assumptions and interpretation.
- **AL366.22 Audit empirical warrant:** inspect protocol, measurement model, sample selection, reproducibility and scope.
- **AL366.23 Audit causal warrant:** require causal-owner evidence and distinguish prediction invariance from mechanism invariance.
- **AL366.24 Audit candidate-only methods:** prevent similarity, compression, learned representation or symbolic regression from being misreported as proof.
- **AL366.25 Audit assumption completeness:** enumerate assumptions, dependencies, exceptions and untested premises.
- **AL366.26 Audit abstraction loss:** identify omitted variables/distinctions that could invalidate the claim.
- **AL366.27 Audit scope coverage:** map tested, untested, excluded and unsupported regions.
- **AL366.28 Audit generality wording:** compare words such as always, all, universal, necessary, sufficient and invariant with the actual warrant.
- **AL366.29 Audit cross-environment invariance:** inspect environment-specific residuals, mechanisms and owner receipts without recalculating the owner's model.
- **AL366.30 Audit multiplicity and selection:** check candidate search breadth, post-selection inference and undisclosed hypothesis selection.
- **AL366.31 Audit version and context drift:** detect changed definitions, models, instruments, theory or operating regime.
- **AL366.32 Audit downstream reuse:** find consumers whose required scope exceeds the claim's supported scope.
- **AL366.33 Reconcile owner conflicts:** preserve conflicting owner outputs and route to their canonical adjudication process.
- **AL366.34 Classify invariant warrant:** assign claim-level verdict and explicit limitations.
- **AL366.35 Emit invariant assurance report:** produce exact lineage, warrant, scope, counterexample and unresolved issue references.
- **AL366.36 Prove read-only execution:** verify no claim, abstraction, scope, evidence, belief or owner state changed.

## 11. Invariants INV366-01–INV366-44

1. **INV366-01:** Every audit pins one exact invariant claim and version.
2. **INV366-02:** The claim's formal and operational meanings are both preserved.
3. **INV366-03:** Claim type is explicit; mixed claims are decomposed into claim-level components.
4. **INV366-04:** Canonical discovery owner and algorithm version are mandatory.
5. **INV366-05:** AL-366 does not discover, generate or rewrite invariants.
6. **INV366-06:** AL-366 does not create an abstraction, evidence, counterexample or scope registry.
7. **INV366-07:** Pre-validation scope is distinguished from post-hoc restrictions.
8. **INV366-08:** Declared transformation family is versioned and explicit.
9. **INV366-09:** Untested transformations are never represented as tested.
10. **INV366-10:** Evidence lineage is exact and immutable.
11. **INV366-11:** Shared evidence ancestry is not counted as independent replication.
12. **INV366-12:** Environment count is not a substitute for environment diversity.
13. **INV366-13:** Environment diversity is evaluated against claim-relevant mechanisms and dimensions.
14. **INV366-14:** Discovery, tuning and validation data remain distinguishable.
15. **INV366-15:** Post-selection leakage is disclosed.
16. **INV366-16:** Failed, aborted, censored and inconclusive tests remain in the audit manifest.
17. **INV366-17:** Counterexamples are never silently deleted or rewritten.
18. **INV366-18:** Counterexample dispositions require canonical owner evidence.
19. **INV366-19:** A confirmed in-scope counterexample is incompatible with an unqualified universal claim.
20. **INV366-20:** Outside-scope counterexamples retain the original predeclared scope for review.
21. **INV366-21:** Post-hoc scope restriction is not treated as prospective validation.
22. **INV366-22:** Abstract witnesses are not automatically concrete counterexamples.
23. **INV366-23:** Concrete counterexamples are not dismissed as abstraction artifacts without feasibility analysis.
24. **INV366-24:** Formal proof is bound to exact assumptions, theory and semantics.
25. **INV366-25:** Bounded verification is not mislabeled as unbounded proof.
26. **INV366-26:** Statistical non-rejection is not proof of invariance.
27. **INV366-27:** Statistical warrant preserves power, uncertainty and multiplicity limitations.
28. **INV366-28:** Finite empirical support does not imply universality.
29. **INV366-29:** Predictive invariance does not establish causal mechanism invariance.
30. **INV366-30:** Causal status requires canonical causal-owner evidence.
31. **INV366-31:** Candidate-generation heuristics remain candidate-level.
32. **INV366-32:** Assumptions and exceptions remain explicit.
33. **INV366-33:** Abstraction loss is reported where it may affect the claim.
34. **INV366-34:** Untested regions remain UNKNOWN or OUT_OF_SCOPE.
35. **INV366-35:** Generality wording cannot exceed the warrant.
36. **INV366-36:** Multiple candidate testing and selection are disclosed.
37. **INV366-37:** Claim, model, theory and instrument version drift triggers re-audit.
38. **INV366-38:** Downstream consumers cannot silently widen claim scope.
39. **INV366-39:** Owner conflicts remain visible until canonical adjudication.
40. **INV366-40:** Verdict is not a belief update, law certification or deployment approval.
41. **INV366-41:** No universal invariant-confidence scalar is invented.
42. **INV366-42:** Every finding cites exact owner artifacts and evidence lineage.
43. **INV366-43:** Audit does not mutate canonical owner records or cognitive state.
44. **INV366-44:** Before/after integrity proof is mandatory.

## 12. Read-only projections

1. **InvariantClaimView** — claim text, type, owner, version and epistemic status.
2. **DiscoveryLineageView** — discovery algorithm, inputs, configuration and abstraction path.
3. **ScopeHistoryView** — predeclared, discovery, tuning, validation and post-hoc scope versions.
4. **TransformationCoverageView** — declared, tested and untested transformations.
5. **EvidenceDependenceView** — support/contradiction links and shared ancestry groups.
6. **EnvironmentCoverageView** — tested environments and claim-relevant dimensions.
7. **ValidationSeparationView** — discovery/tuning/holdout/external cohort boundaries and cutoff.
8. **CounterexampleDispositionView** — witnesses, reproduction and owner-issued dispositions.
9. **WarrantSemanticsView** — proof/statistical/empirical/causal method, assumptions and limits.
10. **DownstreamScopeView** — consumer requirements versus supported claim envelope.

These are transient projections, not persistent registries or parallel stores.

## 13. Output contract

`InvariantClaimAssuranceReport = {audit_id, claim_ref, claim_version, claim_text_hash, claim_type, owner_ref, owner_version, discovery_activity_ref, discovery_method_ref, abstraction_path_ref, predeclared_scope_ref, current_scope_ref, transformation_family_ref, tested_case_refs[], tested_environment_refs[], untested_region_refs[], evidence_manifest_ref, evidence_dependency_groups[], validation_protocol_ref, validation_cutoff, warrant_class, proof_or_test_receipts[], assumptions[], counterexample_refs[], counterexample_dispositions[], scope_revision_refs[], owner_receipts[], downstream_consumer_refs[], verdict, claim_level_findings[], unresolved_issues[], limitations[], owner_routes[], re_audit_triggers[], before_hashes, after_hashes, created_at, specification_version, audit_scope}`

Each invariant claim is evaluated independently. A composite abstraction may contain supported, restricted, contradicted and unknown subclaims simultaneously. The top-level report must not conceal mixed outcomes behind a single pass score.

## 14. Owner handoff

- Invariant candidate generation, mappings, scope proposal and generalization lifecycle → AL-133.
- Hierarchical abstraction, applicability envelope, stability and abstraction-loss governance → AL-326.
- Cross-owner transfer-claim reconciliation → AL-350 when the invariant is used as a transfer claim.
- Algorithm schema induction and verification → AL-272-32/33 and relevant verification owners.
- Equation/model discovery → AL-272-46.
- Causal/mechanistic status → AL-272-38 and canonical causal owners.
- Scientific protocols, evidence synthesis and provenance → AL-272-39/40, AL-050 and AL-130/131.
- Formal semantics and proof checking → canonical formal reasoning/verification owners.
- Belief/knowledge promotion and revision → canonical owner and human-governance process.

A handoff is a finding, not an automated write, scope change, belief update or approval.

## 15. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 65: WRITTEN.
- EXP-279: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact contracts require owner review.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive report means only that the exact claim's evidence and warrant are internally aligned within pinned versions and declared scope. It does not independently prove a scientific law, guarantee future environments, or authorize consequential action.
