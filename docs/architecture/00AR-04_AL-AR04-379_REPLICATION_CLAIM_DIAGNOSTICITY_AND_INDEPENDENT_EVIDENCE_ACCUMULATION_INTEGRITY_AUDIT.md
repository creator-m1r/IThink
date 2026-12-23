# AL-AR04-379 — Replication Claim Diagnosticity & Independent Evidence Accumulation Integrity Audit

**ID:** AL-AR04-379  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-378  
**Research:** 78  
**Validation plan:** EXP-292  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-379 is a read-only cross-owner assurance audit of whether a sequence or portfolio of research studies legitimately provides new, diagnostic, sufficiently independent evidence about a precisely stated scientific claim.

The audit is replication-specific. It checks whether a study called a replication actually confronts a prior claim with new evidence; whether possible outcomes were specified as diagnostic before outcome exposure; whether the evidence is new data rather than repeated analysis of the same observations; whether dependencies among samples, sites, laboratories, instruments, researchers, datasets, protocols and analysis pipelines are exposed; whether positive, null, contradictory and inconclusive outcomes are all retained; and whether a phenomenon-level replication is improperly promoted to confirmation of a proposed mechanism.

AL-379 does not conduct replications, run experiments, compute meta-analyses, estimate pooled effects, adjudicate causal mechanisms or update scientific beliefs. Existing owners retain those responsibilities. AL-379 audits the identity, diagnosticity, independence and claim-scope of the evidence handoffs.

### Central question

When IThink says that a scientific claim or mechanism has been independently replicated or confirmed, can it show (a) which exact claim was put at risk, (b) what new evidence was obtained, (c) what outcomes would have counted against the claim, (d) how the evidence sources are dependent or independent, and (e) which level of claim the accumulated evidence actually supports?

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-379 relationship |
|---|---|---|
| AL-AR04-054 | Evidence synthesis, evidence dependence and synthesis semantics | Supplies canonical dependence-aware evidence synthesis and source relations |
| AL-AR04-050/074 | Evidence provenance, source lineage, canonical persistence and integrity | Supplies source identity, data lineage and persistence receipts |
| AL-AR04-181 | Falsifiability, experiment protocol audit and sequential testing | Supplies falsifiability/protocol criteria and sequential-testing governance |
| AL-AR04-182 | Experimental data provenance, event sourcing and integrity | Supplies raw-data identity, event history and integrity receipts |
| AL-AR04-137 | Scientific discovery, hypothesis generation, experimental testing and theory revision | Supplies canonical hypothesis, experiment, result and theory-revision records |
| AL-AR04-363 | Research episode continuity, preregistration, amendments and belief maintenance | Supplies immutable protocol/analysis-plan history and outcome-exposure timeline |
| AL-AR04-347 | Evidence traceability, assurance arguments and operational skill contracts | Supplies claim-to-evidence traceability and assurance structure |
| AL-AR04-345 | Correlated model failure, fault attribution and triangulation | Supplies correlated-failure and multi-signal dependency diagnostics where relevant |
| AL-AR04-376 | Blind-spot discovery coverage and residual ignorance assurance | Supplies challenge diversity, evaluator independence and residual-ignorance receipts |
| AL-AR04-377 | Prediction-error attribution and world-model revision evidence integrity | Supplies independent validation and revision-lineage receipts |
| AL-AR04-378 | Cross-formalism causal-query and counterfactual semantic equivalence | Supplies exact causal query/estimand compatibility where replication concerns causal claims |
| AL-AR04-218 / 352 | Validated knowledge consolidation and consolidation-fidelity assurance | Supply canonical consolidation and fidelity receipts |
| **AL-379** | **Replication claim diagnosticity and independent evidence accumulation integrity audit** | **Audits whether research episodes constitute diagnostic new evidence, how they depend on one another, and whether claim-strength escalation is warranted** |

### AL-379 owns

1. Read-only classification of a research episode's relationship to a prior claim: same-data reproducibility, same-data robustness, independent replication, conceptual/theory-guided replication, generalizability test, follow-up, extension, failed/invalid attempt or not classifiable.
2. Audit of pre-outcome diagnosticity: whether both claim-consistent and claim-inconsistent outcomes had declared evidential consequences.
3. Audit of whether a study contributes new observations, new units, new acquisition events or merely reuses/reprocesses existing data.
4. Audit of dependence across samples, participants, specimens, cohorts, sites, laboratories, investigators, instruments, data providers, preprocessing, code, model versions and analysis choices.
5. Audit of direct/close versus theory-guided/conceptual replication descriptions without treating either label as sufficient proof of diagnosticity.
6. Audit of protocol deviations, amendments, outcome exposure and confirmatory/exploratory reclassification by consuming AL-363 records.
7. Audit of positive, null, contradictory, imprecise, invalid and inconclusive outcomes, including whether failures were retrospectively dismissed as "not real replications".
8. Audit of whether a replicated empirical regularity is being over-promoted into confirmation of a causal or mechanistic explanation.
9. Audit of evidence portfolio scope: claim, units, settings, treatments, outcomes, measurements, mechanisms, temporal regime and boundary conditions.
10. Audit of evidence accumulation lineage and dependence declarations across study families, using AL-054/050/074 rather than a new evidence store.
11. Audit of the exact claim-strength transition asserted by downstream consumers.
12. Deterministic read-only receipt with limitations, unresolved dependence, diagnosticity and permitted interpretation.

### AL-379 explicitly does NOT own

- experiment design, preregistration, protocol amendment or experiment execution;
- sample recruitment, measurement, raw-data acquisition or provenance storage;
- replication scheduling, lab/site assignment or resource allocation;
- evidence synthesis, meta-analysis, pooled effect estimation, Bayes-factor calculation or dependence correction;
- causal discovery, causal identification, mediation analysis, mechanism inference or counterfactual simulation;
- hypothesis generation, belief revision, theory revision or knowledge consolidation;
- a second evidence graph, study registry, replication ledger, meta-analysis engine or source-dependence estimator;
- a universal replication-success threshold or scalar "scientific truth" score.

## 3. Architectural gap and boundary

The repository already separates:
- computational reproducibility from scientific replicability;
- preregistered protocol from post-outcome amendments;
- raw-data provenance from interpretation;
- evidence synthesis from claim-level provenance;
- independent validation from evidence used to create a revision;
- challenge diversity from blind-spot coverage.

Research 62 and AL-363 already preserve research-episode identity, preregistration, deviations and belief-maintenance history. AL-054 owns evidence synthesis and dependence. AL-181 owns falsifiability and protocol audit. AL-182 owns experimental data lineage. AL-137 owns scientific hypothesis testing and theory revision.

The remaining assurance seam is whether a *research study is genuinely diagnostic of a prior claim and contributes genuinely new, appropriately independent evidence*, and whether the claim being confirmed is no stronger than what the study actually tests.

A study can be described as a replication while:
- using the original dataset again;
- reanalyzing the same cohort with a different model;
- sharing participants, specimens, sensors, source data or acquisition events with the original;
- sharing a common pipeline or researcher decision that induces correlated errors;
- having no predeclared interpretation for an unfavorable outcome;
- changing the primary outcome or success criterion after seeing results;
- retaining favorable outcomes while reclassifying unfavorable attempts as irrelevant;
- reproducing a phenomenon without testing the proposed mechanism.

AL-379 audits those conditions. It does not decide the truth of the underlying scientific claim.

`ReplicationEvidenceWarranted = ClaimPinned AND DiagnosticOutcomesPredeclared AND NewEvidenceIdentityVerified AND StudyRelationshipClassified AND DependenceAssessed AND ProtocolHistoryPreserved AND AllOutcomeClassesRetained AND ClaimScopeMatched AND MechanismLevelNotOverstated AND CanonicalEvidenceLineageClosed`

A failed predicate does not erase the study. It changes what kind of evidence it can legitimately contribute.

## 4. Core distinctions

- Computational reproducibility ≠ scientific replicability.
- Reanalysis of the same data ≠ replication with new data.
- Independent analyst ≠ independent sample.
- New dataset label ≠ new observations.
- New acquisition timestamp ≠ new independent acquisition.
- New laboratory ≠ independent evidence if the same cohort/data/pipeline is reused.
- Multiple papers ≠ multiple independent studies.
- Multiple sites ≠ independent samples if participants, instruments, acquisition or processing are shared.
- Different statistical models on one dataset ≠ independent replication.
- Robustness analysis ≠ replication.
- Close procedural repetition ≠ diagnostic replication by itself.
- Conceptual novelty ≠ diagnosticity by itself.
- Any outcome is diagnostic only when its evidential implications were specified or can be transparently justified without outcome-dependent reclassification.
- A favorable outcome increases support only to the extent predicted by the prior claim and design.
- An unfavorable outcome cannot be discarded solely because it failed to match the original.
- Null result ≠ evidence of no effect unless precision and diagnostic design support that interpretation.
- Statistical significance in both studies ≠ sufficient replication criterion.
- Non-significance ≠ replication failure by itself.
- Similar point estimates ≠ same underlying mechanism.
- Replicated phenomenon ≠ confirmed causal mechanism.
- Replicated association ≠ causal explanation.
- Replicated average effect ≠ unit-level mechanism.
- Mechanistic plausibility ≠ mechanistic confirmation.
- Different methods ≠ independent methods if they share the same hidden assumptions, calibration, source data or failure modes.
- Independence is multidimensional and claim-relative, not a binary property of institutions.
- Preregistration ≠ guarantee against bias or error.
- Deviation ≠ misconduct; undisclosed or outcome-dependent deviation changes evidential classification.
- One failed replication ≠ automatic falsification of the claim.
- One successful replication ≠ proof that the original study was correct.
- Repeated successful replications under a narrow condition ≠ universal generalization.
- Heterogeneity may indicate boundary conditions, effect modification, measurement differences, or unresolved error; it is not automatically noise.
- Absence of detected dependence ≠ proof of independence.
- Missing dependency metadata ≠ independent.
- Evidence-count ≠ evidence-strength.
- A meta-analysis cannot restore information that the primary study records do not contain.
- The same underlying participants or specimens cannot be counted as independent new evidence merely because records were split.
- A study may be an informative generalizability test without satisfying a narrow replication classification.
- Failure to classify a study as a replication does not make it scientifically useless.

## 5. Formal model

A replication-evidence comparison is:

`R=(C,S_0,S_1,ho,D,P,O,X,G,M,L)`

where:
- (C) — exact prior claim, version and claim level;
- (S_0) — original study/episode and its evidence identity;
- (S_1) — candidate follow-up/replication study and its evidence identity;
- (ho) — declared relationship between studies;
- (D) — diagnosticity contract: possible outcomes and their evidential implications;
- (P) — protocol, preregistration, amendments, deviations and outcome-exposure timeline;
- (O) — observed outcome, uncertainty, quality and result class;
- (X) — dependency profile across data, units, sites, personnel, methods and pipelines;
- (G) — generalization scope: units, settings, treatments, outcomes, measurements and time;
- (M) — mechanism-level claim and discriminating predictions, if any;
- (L) — provenance, versions, owner receipts and downstream lineage.

### 5.1 Study relationship classes

- **SAME_DATA_REPRODUCIBILITY:** same input data and computational procedure are re-executed to assess computational consistency.
- **SAME_DATA_ROBUSTNESS:** same data are analyzed under alternative defensible analytic choices.
- **INDEPENDENT_DATA_REPLICATION:** new observations are collected to test the same claim under a sufficiently matched target question.
- **THEORY_GUIDED_REPLICATION:** a new study tests a prior claim through different methods/conditions with explicit diagnostic predictions.
- **GENERALIZABILITY_TEST:** tests whether the claim extends to a different population, setting, treatment, measurement or time regime; it may or may not be a replication.
- **FOLLOW_UP_OR_EXTENSION:** tests a related but materially different question.
- **REANALYSIS_OR_SECONDARY_ANALYSIS:** uses previously collected data, even if a different team or model performs the analysis.
- **INVALID_OR_NONDIAGNOSTIC_ATTEMPT:** design, measurement, implementation or outcome quality prevents the intended claim test.
- **UNCLASSIFIED_OR_INCOMPLETE:** necessary identity or design information is unavailable.

These classes describe a study's relationship to a specific prior claim; the same study can have different relationships to different claims.

### 5.2 Diagnosticity contract

`D=(C_v, P^+, P^-, P^0, P^?, 	au, delta, t_p)`

where:
- (C_v) — pinned claim version;
- (P^+) — predicted observations consistent with the claim;
- (P^-) — observations inconsistent with the claim;
- (P^0) — null/near-zero or boundary outcomes;
- (P^?) — outcomes that remain ambiguous/inconclusive;
- (	au) — declared interpretation and success criteria;
- (delta) — allowed protocol deviations and their diagnostic impact;
- (t_p) — time of commitment relative to outcome exposure.

The audit does not require that every study use one rigid statistical threshold. It requires that the evidential meaning of plausible outcomes is not silently rewritten after observing them.

### 5.3 Dependence profile

`X=(X_data,X_units,X_sampling,X_sites,X_people,X_instruments,X_methods,X_code,X_models,X_decisions,X_publication)`

Each dimension is classified as:
- **SHARED_KNOWN** — known common input or process;
- **PARTIALLY_SHARED** — some units, stages or components overlap;
- **INDEPENDENT_EVIDENCE_SUPPORTED** — documented evidence supports independence for this dimension and scope;
- **DEPENDENCE_POSSIBLE** — plausible shared cause or lineage remains;
- **UNKNOWN** — metadata insufficient;
- **NOT_APPLICABLE** — dimension is irrelevant to the exact claim.

Do not collapse the vector to one binary independence flag. Independence is relative to the claim and failure mechanism.

## 6. Claim classes and claim-strength boundaries

1. **EMPIRICAL_PHENOMENON_CLAIM** — an observable regularity exists under specified conditions.
2. **ASSOCIATION_CLAIM** — two measured variables covary under declared conditions.
3. **CAUSAL_EFFECT_CLAIM** — an intervention/causal estimand is supported.
4. **MECHANISM_EXISTENCE_CLAIM** — a specified process or mechanism operates.
5. **MECHANISM_COMPONENT_CLAIM** — a particular component, mediator or stage contributes.
6. **MECHANISM_INTERACTION_CLAIM** — multiple components interact in a specified manner.
7. **MECHANISM_BOUNDARY_CLAIM** — mechanism validity is restricted by stated conditions.
8. **GENERALIZATION_CLAIM** — result extends to new units, populations, settings, methods or time.
9. **REPLICATION_CLAIM** — new evidence is diagnostic of a pinned prior claim.
10. **REPRODUCIBILITY_CLAIM** — computational result can be regenerated from pinned inputs and process.
11. **MECHANISM_CONFIRMATION_CLAIM** — evidence supports a mechanism and discriminates it from relevant alternatives.
12. **CUMULATIVE_EVIDENCE_CLAIM** — a portfolio of studies is asserted to provide convergent support.
13. **REPLICATION_FAILURE_INTERPRETATION_CLAIM** — an unsuccessful attempt is interpreted as counterevidence, boundary evidence or invalid attempt.
14. **INDEPENDENCE_CLAIM** — studies are asserted to provide independent evidence for a specified claim/failure mode.

A phenomenon-level replication may support an empirical regularity without confirming a proposed mechanism. Mechanism confirmation requires evidence diagnostic among mechanism alternatives, not merely repetition of the endpoint effect.

## 7. Algorithms AL379.01–AL379.36

- **AL379.01 Pin replication assessment:** bind immutable audit ID, prior claim ID/version, candidate study IDs and intended interpretation.
- **AL379.02 Resolve canonical research episodes:** retrieve owner-issued study, protocol, analysis-plan, outcome and provenance receipts.
- **AL379.03 Pin claim scope:** capture exact claim, units, population, setting, treatment, outcome, measurement, time and mechanism level.
- **AL379.04 Classify study relationship:** distinguish reproducibility, robustness, replication, generalizability, extension, reanalysis and invalid attempt.
- **AL379.05 Verify new-data identity:** inspect raw-data IDs, acquisition events, cohort/specimen/participant identity and provenance.
- **AL379.06 Detect reused observations:** identify repeated rows, participants, specimens, events, samples or source datasets across studies.
- **AL379.07 Audit acquisition independence:** inspect independent collection events, source systems, instruments and sampling frames.
- **AL379.08 Audit sample overlap:** consume owner-issued overlap evidence; preserve partial overlap and unresolved linkage.
- **AL379.09 Audit site/laboratory dependence:** inspect shared personnel, facilities, protocols, instruments, recruitment and central processing.
- **AL379.10 Audit investigator/decision dependence:** inspect shared analysts, hypothesis authors, outcome adjudicators and decision points.
- **AL379.11 Audit method dependence:** compare operationalization, measurement, calibration, assay, preprocessing and common assumptions.
- **AL379.12 Audit computational dependence:** compare code, packages, model weights, training/evaluation data, pipelines and environment.
- **AL379.13 Audit publication-family dependence:** detect multiple reports, interim analyses, overlapping cohorts and selective reporting from one study family.
- **AL379.14 Audit diagnosticity precommitment:** verify that outcomes consistent and inconsistent with the prior claim had declared evidential consequences before exposure.
- **AL379.15 Audit protocol/analysis-plan lineage:** consume AL-363/181 amendment and deviation history without rewriting the original plan.
- **AL379.16 Audit outcome exposure:** establish what data/results were seen by whom and when before protocol or analysis changes.
- **AL379.17 Audit outcome-class completeness:** retain positive, null, negative, contradictory, inconclusive, invalid and unreported outcomes.
- **AL379.18 Audit post-hoc reclassification:** detect unfavorable attempts excluded as non-replications without claim-independent justification.
- **AL379.19 Audit success-criterion semantics:** check whether replication is assessed by uncertainty/distributional compatibility and declared criteria rather than p-value-significance matching alone.
- **AL379.20 Audit statistical precision:** distinguish absence of evidence, evidence of absence, imprecision and design failure using owner-issued uncertainty.
- **AL379.21 Audit effect/phenomenon scope:** check whether replicated observable effect matches the exact prior claim and target contrast.
- **AL379.22 Audit method variation:** classify procedural differences and whether theory specifies which features are causally essential.
- **AL379.23 Audit generalizability boundary:** pin changed population, setting, treatment, outcome, measurement and temporal regime.
- **AL379.24 Audit mechanism-level diagnosticity:** verify whether the study tests mechanism-specific predictions or only repeats an endpoint phenomenon.
- **AL379.25 Audit competing mechanism discrimination:** consume causal/scientific owner receipts showing which alternatives the evidence can distinguish.
- **AL379.26 Audit intervention/mediator semantics:** verify that mechanism evidence refers to the same intervention, mediator and process stages where claimed.
- **AL379.27 Audit multimethod convergence:** inspect whether different methods provide genuinely distinct measurement and failure modes, not merely different instruments sharing one source.
- **AL379.28 Audit evidence dependence portfolio:** consume AL-054 dependence/synthesis receipts and verify that shared sources are not counted as independent corroboration.
- **AL379.29 Audit common-cause failure:** inspect shared calibration, selection, model, ontology, measurement or evaluator risks.
- **AL379.30 Audit counterevidence preservation:** ensure contradictory and failed replications remain linked to the claim and its boundary conditions.
- **AL379.31 Audit claim-strength transition:** compare source claim, study-level result and downstream cumulative/mechanism claim.
- **AL379.32 Audit temporal and context scope:** ensure study chronology, regime changes and context applicability are not erased.
- **AL379.33 Audit missingness/publication selection:** consume source/evidence-owner receipts on unavailable, unpublished, selectively reported or censored attempts.
- **AL379.34 Audit evidence portfolio coverage:** inspect study diversity, dependence, outcome completeness and residual unknowns without computing a pooled estimate.
- **AL379.35 Reconcile cross-owner lineage:** bind study IDs, raw-data hashes, protocol versions, claim versions, outcomes, dependency receipts and lifecycle states.
- **AL379.36 Produce deterministic read-only replication-evidence receipt:** report classification, diagnosticity, dependence profile, claim scope, limitations and non-mutation proof.

## 8. Invariants INV379-01–INV379-44

1. **INV379-01:** Every replication assessment is bound to an immutable audit ID and exact prior claim version.
2. **INV379-02:** A study relationship is claim-relative; no study is globally a replication without a target claim.
3. **INV379-03:** Computational reproducibility and scientific replicability remain distinct.
4. **INV379-04:** Reanalysis of the same observations is never counted as new-data replication.
5. **INV379-05:** A new dataset name does not prove new observations.
6. **INV379-06:** Participant, specimen, event and cohort overlap remain explicit.
7. **INV379-07:** New acquisition is evidenced by canonical provenance, not inferred from publication date.
8. **INV379-08:** Independent investigator or laboratory does not alone establish independent evidence.
9. **INV379-09:** Dependence is assessed across data, units, sampling, sites, people, instruments, methods, code, models and publication families.
10. **INV379-10:** Missing dependence metadata is UNKNOWN, never silently independent.
11. **INV379-11:** Independence is claim- and failure-mode-relative, not a universal binary property.
12. **INV379-12:** Multiple papers from one cohort or study family are not counted as multiple independent replications.
13. **INV379-13:** A replication claim pins the exact prior empirical/theoretical claim and its scope.
14. **INV379-14:** Plausible claim-consistent and claim-inconsistent outcomes have declared evidential meaning.
15. **INV379-15:** Diagnosticity commitments are time-pinned relative to outcome exposure.
16. **INV379-16:** Post-outcome amendments never overwrite the original protocol or analysis plan.
17. **INV379-17:** Protocol deviations are recorded and classified, not automatically treated as misconduct or ignored.
18. **INV379-18:** Confirmatory and exploratory analyses remain distinct.
19. **INV379-19:** Unfavorable outcomes cannot be dismissed solely because they contradict the prior result.
20. **INV379-20:** Favorable outcomes cannot be selectively treated as diagnostic while unfavorable outcomes are excluded without an independently justified criterion.
21. **INV379-21:** Positive, null, negative, contradictory, inconclusive and invalid outcomes remain distinguishable.
22. **INV379-22:** Non-significance alone is not proof of no effect.
23. **INV379-23:** Statistical significance in both studies is not a sufficient universal replication criterion.
24. **INV379-24:** Uncertainty, precision, measurement quality and design adequacy accompany every replication interpretation.
25. **INV379-25:** A successful replication does not prove the original study or the universal truth of the claim.
26. **INV379-26:** One failed replication does not automatically falsify the original claim.
27. **INV379-27:** Failed attempts remain informative about possible boundaries unless the attempt is demonstrably invalid/non-diagnostic.
28. **INV379-28:** Direct/close and conceptual/theory-guided labels do not substitute for diagnosticity assessment.
29. **INV379-29:** Method differences are assessed against the theory's declared sufficient/essential conditions.
30. **INV379-30:** A generalizability test is not automatically classified as a replication.
31. **INV379-31:** A replicated phenomenon is not automatically a confirmed causal mechanism.
32. **INV379-32:** Mechanism confirmation requires mechanism-discriminating evidence, not endpoint repetition alone.
33. **INV379-33:** Association replication is not promoted to causal effect or mechanism confirmation without separate warrants.
34. **INV379-34:** Different methods are not assumed independent if they share data, assumptions, calibration or failure modes.
35. **INV379-35:** Evidence-dependence synthesis remains owned by AL-054; AL-379 consumes its canonical receipts.
36. **INV379-36:** Preregistration, protocol and amendment lifecycle remains owned by AL-363/181.
37. **INV379-37:** Raw-data identity and integrity remain owned by AL-182/050/074.
38. **INV379-38:** Causal and mechanism inference remain with canonical causal/scientific owners.
39. **INV379-39:** Study-level results are not silently pooled or reweighted by AL-379.
40. **INV379-40:** Downstream claim strength cannot exceed the study's diagnosticity, independence and scope warrants.
41. **INV379-41:** Missing, unpublished or inaccessible studies are not treated as negative results.
42. **INV379-42:** Same pinned inputs and owner receipts produce deterministic audit classification.
43. **INV379-43:** AL-379 is read-only and cannot create, amend, execute or adjudicate research studies.
44. **INV379-44:** A positive verdict is bounded to the exact claim, study family, dependency profile, outcome and tested domain; it is not proof of universal scientific truth.

## 9. Ten transient read-only projections

1. **PriorClaimScopeProjection** — exact prior claim/version, empirical/mechanistic level, target population, outcome, conditions and predictions.
2. **ResearchEpisodeIdentityProjection** — original/follow-up study IDs, run identity, publication family and canonical owner lineage.
3. **NewEvidenceIdentityProjection** — data hashes, acquisition events, units, samples, cohorts, specimens and overlap evidence.
4. **StudyRelationshipProjection** — reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt.
5. **DiagnosticityCommitmentProjection** — pre-outcome predictions, success/failure/ambiguous outcomes, commitment time and outcome exposure.
6. **ProtocolAmendmentHistoryProjection** — preregistration, analysis plan, deviations, amendments, rationale and confirmatory/exploratory status.
7. **EvidenceDependenceProfileProjection** — data, unit, site, people, instrument, method, code, model, decision and publication-family dependence.
8. **OutcomeAndUncertaintyProjection** — positive/null/negative/contradictory/inconclusive/invalid results, precision, measurement and quality.
9. **MechanismAndGeneralizationScopeProjection** — mechanism-specific predictions, competing explanations, changed conditions and boundary limits.
10. **ReplicationEvidenceIntegrityVerdictProjection** — classification, diagnosticity, dependence, claim-strength ceiling, residual unknowns and non-mutation proof.

All projections are request-scoped, transient and read-only. They do not form a new study registry, evidence graph, meta-analysis dataset or replication ledger.

## 10. Verdict vocabulary

- **INDEPENDENT_REPLICATION_DIAGNOSTIC** — new data and pre-outcome diagnosticity are supported for the pinned claim and scope.
- **REPLICATION_DIAGNOSTIC_WITH_DEPENDENCE** — new evidence is diagnostic, but specified dependencies limit independence.
- **SAME_DATA_REPRODUCIBILITY_ONLY** — computational result was regenerated using the same data.
- **SAME_DATA_ROBUSTNESS_ONLY** — alternative analyses use the same observations.
- **REANALYSIS_NOT_REPLICATION** — the candidate study reuses existing observations.
- **GENERALIZABILITY_TEST_NOT_REPLICATION** — a different scope is tested without sufficient claim-preserving replication mapping.
- **FOLLOW_UP_OR_EXTENSION** — related but materially different question.
- **NONDIAGNOSTIC_STUDY** — plausible outcomes do not distinguish or update the prior claim under the declared design.
- **DIAGNOSTICITY_COMMITMENT_MISSING** — no defensible pre-outcome outcome interpretation is available.
- **OUTCOME_EXPOSURE_CONTAMINATION** — analysis/protocol changes followed exposure without transparent amendment.
- **DEPENDENCE_UNKNOWN** — evidence independence cannot be established from available metadata.
- **SHARED_DATA_OR_UNITS** — source data, samples, participants, specimens or events overlap.
- **COMMON_METHOD_FAILURE_RISK** — shared measurement/pipeline/assumption may induce correlated results.
- **PUBLICATION_FAMILY_DUPLICATION** — multiple reports represent one study/cohort or overlapping analyses.
- **OUTCOME_SELECTIVE_RECLASSIFICATION** — unfavorable outcomes are retrospectively excluded or relabelled without independent justification.
- **INCONCLUSIVE_DUE_TO_IMPRECISION** — design/uncertainty cannot discriminate the claim.
- **INVALID_ATTEMPT** — execution, measurement or protocol failure prevents the intended test.
- **COUNTEREVIDENCE_RETAINED** — unfavorable result is preserved as claim-relevant evidence.
- **PHENOMENON_REPLICATED_MECHANISM_UNCONFIRMED** — endpoint regularity recurs but mechanism-specific evidence is insufficient.
- **MECHANISM_DISCRIMINATION_UNSUPPORTED** — competing mechanisms are not distinguished.
- **CLAIM_SCOPE_EXCEEDED** — downstream claim extends beyond studied conditions.
- **EVIDENCE_DEPENDENCE_UNDERSTATED** — shared evidence/failure modes are missing from the portfolio account.
- **CLAIM_STRENGTH_OVERPROMOTED** — accumulated results do not warrant the downstream claim level.
- **PARTIAL_INDEPENDENCE** — some dependency dimensions are supported as independent while others remain shared/unknown.
- **UNKNOWN_OR_INCOMPLETE** — required owner evidence is unavailable or incomplete.
- **NOT_APPLICABLE** — a predicate does not apply to the pinned study/claim pair.

No verdict is a pooled effect estimate or universal replication score.

## 11. Cross-owner protocol

1. AL-137 provides the canonical scientific claim, hypothesis, study question, experiment/result and theory-revision records.
2. AL-363 provides research episode identity, preregistration, analysis plan, amendments, deviations and outcome-exposure history.
3. AL-181 provides falsifiability and protocol diagnosticity requirements.
4. AL-182 and AL-050/074 provide raw-data identity, acquisition events, integrity and source lineage.
5. AL-054 provides evidence-dependence relations and any canonical synthesis receipts; AL-379 does not recalculate them.
6. AL-347 provides claim-to-evidence assurance traceability.
7. AL-345 provides correlated-failure and triangulation receipts where model or sensor failure is relevant.
8. AL-376 provides challenge diversity, evaluator independence and residual-ignorance receipts.
9. AL-377 provides independent validation lineage when a study validates a revision or diagnosis.
10. AL-378 provides causal query/estimand equivalence for causal replication claims.
11. AL-213/216/249 and other causal owners provide transport, cross-scale and mechanism-specific warrants where relevant.
12. AL-218/352 provide validated knowledge consolidation and fidelity receipts; AL-131/330 retain belief revision and governed commit authority.

Each receipt must retain stable study/claim IDs, versions, hashes, data identity, acquisition lineage, unit/cohort/site identity, protocol and analysis-plan versions, outcome-exposure times, results and uncertainty, dependence declarations, method/measurement semantics, claim scope, evaluator/source identity and lifecycle status. Missing fields remain UNKNOWN. AL-379 must not infer independence from different names or identifiers.

## 12. Failure handling and resource bounds

- Same raw data under a new filename → SAME_DATA_REPRODUCIBILITY_ONLY or REANALYSIS_NOT_REPLICATION.
- Partial cohort/specimen overlap → PARTIAL_INDEPENDENCE with explicit overlap.
- New lab but shared source cohort → SHARED_DATA_OR_UNITS.
- Independent analysts but shared code/data/model → COMMON_METHOD_FAILURE_RISK or dependence dimension labels.
- Missing pre-outcome diagnostic commitment → DIAGNOSTICITY_COMMITMENT_MISSING.
- Favorable result retained, unfavorable attempt excluded post hoc → OUTCOME_SELECTIVE_RECLASSIFICATION.
- Low precision / broad interval → INCONCLUSIVE_DUE_TO_IMPRECISION, not proof of absence.
- Invalid implementation or measurement → INVALID_ATTEMPT; retain the episode and its reason.
- Repeated endpoint effect without mechanism-specific prediction → PHENOMENON_REPLICATED_MECHANISM_UNCONFIRMED.
- Association replicated but causal assumptions untested → do not promote to causal/mechanism confirmation.
- Shared method assumptions across modalities → COMMON_METHOD_FAILURE_RISK.
- Unavailable publication or unreported result → UNKNOWN; do not impute a negative result.
- Conflicting owner versions → preserve each version and flag unresolved lineage.
- Bound number of studies, source artifacts, cohort links, dependency dimensions, protocol versions, outcomes, methods and claim mappings.
- Resource exhaustion or incomplete receipts → UNKNOWN_OR_INCOMPLETE; no positive independence verdict.
- No silent deduplication, exclusion, reclassification, pooling or belief update.

## 13. Research and evidence discipline

Research 78 synthesizes:
- National Academies (2019): computational reproducibility uses the same inputs and computational procedure; replicability compares studies addressing the same question with their own data. A successful replication does not prove the original study correct, and one failed attempt does not conclusively refute a claim.
- Nosek & Errington (2020): replication is defined by whether possible outcomes provide diagnostic evidence about a prior claim, not merely by procedural similarity. Both claim-consistent and claim-inconsistent outcomes should matter; the concept is theoretical and claim-relative.
- van den Akker et al. (2024): preregistration should not be treated as a magic guarantee against p-hacking or HARKing; observed benefits and limitations are empirical and context-dependent.
- Brodeur et al. (2024): preregistration without a sufficiently detailed pre-analysis plan may fail to constrain researcher degrees of freedom; this is evidence from the studied RCT/journal context, not a universal estimate for every discipline.
- P-hacking in meta-analyses (2024): selective reporting can occur both across studies and within studies, so a synthesis that only models publication selection can remain biased when primary-study estimates have been selected.
- Multiverse-analysis guidance (2021/2024): analytic alternatives must be justified; systematic variation can reveal sensitivity but cannot replace theory or make arbitrary specifications equally meaningful.

Engineering transfer:
- preserve the claim and the evidential meaning of both favorable and unfavorable outcomes;
- separate new-data replication from same-data reproducibility and robustness;
- record multidimensional dependence and uncertainty rather than counting studies;
- distinguish phenomenon-level replication from mechanism confirmation;
- preserve protocol amendments and outcome exposure as append-only history;
- classify failed, inconclusive and invalid attempts separately;
- bound every conclusion to the claim, study family, domain and conditions actually tested.

The sources motivate these requirements; they do not prove AL-379 correct or establish a universal method for all scientific disciplines.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 78: WRITTEN.
- EXP-292: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact owner receipt schemas and dependency evidence interfaces require confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-379 verdict supports only the exact prior claim, study pair/portfolio, data lineage, diagnosticity contract, dependence profile and domain tested. It does not prove universal truth, confirm an untested mechanism, or establish that all relevant evidence has been found.
