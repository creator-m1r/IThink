# AL-AR04-611 — Unified Cognitive Scientific Disagreement Investigation and Explanation Continuity

**Identifier:** AL-AR04-611 / AL-611.  
**Parent:** AL-AR04-610 (stacked Draft PR #377).  
**Maturity:** L1 documentary architecture and cross-owner handoff contract.  
**Normative project rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.

## 1. Purpose and exact integration gap

The repository already contains the core scientific disagreement mechanisms. AL-520 owns evidence synthesis, heterogeneity analysis, dependence-aware aggregation, negative/missing evidence and synthesis dossiers. AL-521 owns contradiction episodes, comparison normalization, context compatibility, contradiction taxonomy, inconsistency containment and resolution dossiers. AL-566 owns scientific evidence evaluation, independence, replication/reproducibility, synthesis, contradiction analysis, sensitivity analysis and certification. AL-601 owns uncertainty-semantic preservation across representations.

AL-611 MUST NOT create a second contradiction detector, heterogeneity analyzer, meta-analysis engine, uncertainty calculus, sensitivity-analysis engine, scientific consensus/voting mechanism or truth evaluator.

The integration gap is narrower: **cross-owner scientific-disagreement investigation continuity**. Explanatory evidence is often distributed across AL-520's result and heterogeneity records, AL-566's appraisals and sensitivity analyses, AL-521's contradiction episode, AL-601's uncertainty envelopes and AL-610's dependence mappings. AL-611 specifies how the exact observations, candidate explanations, tested perturbations, uncertainty semantics, dissent and unresolved dimensions travel together between those owners without being flattened, detached from their provenance or misrepresented as an adjudicated conclusion.

## 2. Canonical ownership boundaries

| Owner | Retained authority | AL-611 interaction |
|---|---|---|
| AL-520 | Evidence body, synthesis question, Result Records, heterogeneity, synthesis, pooling decision, certainty and KCP | Supplies source results and receives explanation-coverage attachment |
| AL-521 | Contradiction episodes, comparison normalization, taxonomy, inconsistency containment and resolution dossier | Receives evidence/explanation attachment; alone classifies and resolves contradiction |
| AL-566 | Evidence appraisal, replication, independence assessment, sensitivity analysis, synthesis and certification | Supplies appraisal/sensitivity results and accepts investigation references under its case |
| AL-601 | Uncertainty semantic preservation and handoff | Supplies exact uncertainty envelopes and transformation-loss disclosures |
| AL-610 | EDG/EIG interoperability and dependence lineage | Supplies exact graph pins and dependence disclosures |
| AL-600 | Revision coordination and dependency impact | Coordinates material-change notification and affected-consumer discovery |
| AL-519 | Hypothesis generation and discriminating test proposals | Receives candidate explanations/test requests; retains hypothesis ownership |
| AL-512 | Claim/evidence qualification | Retains qualification and reality-correspondence authority |
| AL-041 / AL-435 | Epistemic state and claim lifecycle | Retain accepted knowledge-state transition |
| Domain/method owners | Domain-specific interpretation, statistical methods, safety and specialist review | Decide methods and domain meaning |

Missing owner schemas, receipts or authority mappings remain explicit open integration requirements. AL-611 must not invent a substitute schema or assume an owner accepted a packet.

## 3. Scientific disagreement is structured information, not a scalar defect

The handoff distinguishes at least:

- disagreement in direction, magnitude, precision or outcome;
- clinical/engineering/biological/population/contextual diversity;
- methodological and design diversity;
- measurement and operational-definition differences;
- statistical heterogeneity;
- temporal or regime change;
- model-form and analytic-choice differences;
- dependence/shared-data explanations;
- sampling variation and imprecision;
- selective reporting and missing evidence;
- plausible effect modification;
- unresolved incompatibility and underdetermined comparison.

These are not mutually exclusive and must not be collapsed into a single disagreement score. Heterogeneity may reveal genuine scope-dependent effects rather than merely noise. Conversely, an apparent subgroup explanation can be post-hoc, underpowered or confounded. AL-611 preserves the evidence and its methodological status; canonical owners assess validity.

## 4. Scientific Disagreement Investigation Envelope (SDIE)

SDIE is a versioned cross-owner handoff envelope, not a canonical contradiction, synthesis, claim, graph or uncertainty store. Its semantic fields are:

1. **IdentityHeader:** envelope ID/revision; Cognitive Identity; Task ID; Working State version; sender/receiver owners; owner-native IDs and revisions; schema versions; idempotency key; package hash.
2. **QuestionScope:** claim/question revision; estimand; outcome; population/system; comparator; intervention/exposure; context; time horizon; valid-time interval; evidence cutoff; intended use.
3. **ObservationSet:** exact AL-520 Result Record / AL-566 evidence references; original values and directions; units; denominator; sample/event count; native interval/distribution/qualitative finding; subgroup; timepoint; extraction provenance.
4. **CorrespondenceMatrix:** exact/conditional/partial/incompatible/unknown mappings for estimand, outcome, units, population, measurement and time.
5. **DiversityProfile:** population, intervention, setting, device/material, protocol, design, measurement, analytic and temporal differences, each evidence-linked.
6. **ScopeIntersection:** comparable overlap region, non-overlap region, excluded/conditional scope and rationale. No invented context split.
7. **ModifierRegister:** candidate effect modifiers, evidence, prespecified/exploratory status, interaction method, uncertainty and reviewer status.
8. **PrecisionAndSamplingBundle:** native uncertainty, denominators, event counts, missingness, power/design limits, multiplicity, practical threshold and equivalence margin where applicable.
9. **MeasurementBundle:** measurand, units, calibration, instrument, resolution, outcome coding, operational definition, reference standard and uncertainty lineage.
10. **BiasAndDesignBundle:** item-level appraisal, protocol deviations, selection, attrition, blinding, measurement bias, analysis flexibility and reviewer dissent.
11. **DependencePins:** exact AL-610 EDG/EIG graph snapshots and relevant dependency edges, including unknown and disputed dimensions.
12. **AnalysisSpecificationSet:** estimators, models, priors, covariates, transformations, exclusions, missing-data assumptions, software and execution identities.
13. **SensitivityLineage:** baseline analysis, each changed assumption, perturbation domain, code/data/model revision, output, conclusion impact and untested frontier.
14. **NegativeEvidenceManifest:** null, adverse, negative-control, failed-prediction, unpublished, unavailable, retracted and unreported evidence with distinct statuses.
15. **ReportingCompleteness:** search coverage, registry/protocol comparison, selective outcome availability, publication-bias limitations and source acquisition receipts.
16. **CandidateExplanationSet:** hypotheses, evidence for/against, predicted observations, discriminating tests, test owner and status; never factualized by transport.
17. **ContradictionAttachment:** exact AL-521 CE revision, taxonomy/status, overlap region, candidate explanations and requested review; AL-611 cannot create or resolve the CE.
18. **SynthesisAttachment:** exact AL-520 ESD revision, heterogeneity interpretation and unresolved dimensions; AL-520 decides all synthesis changes.
19. **UncertaintyAttachments:** AL-601 envelope IDs/revisions, native semantics, conditioning, assumptions and transformation-loss report.
20. **DissentRecord:** reviewer identity/role, item-level rationale, disagreement and adjudication status.
21. **CompletenessFrontier:** examined, partially examined, not assessed, inaccessible, unknown, disputed and blocked dimensions.
22. **OwnerReceiptSet:** delivered, acknowledged, accepted, partially accepted, rejected, quarantined and superseded are distinct.
23. **RevisionImpact:** AL-600 change receipt, affected consumers and re-open requirements.
24. **ReplayDossier:** exact source/graph/analysis/uncertainty pins, event order, package hashes and owner receipts.

No runtime schema is asserted. Field vocabulary must be reconciled with each receiving owner before implementation.

## 5. Explanation and evidence semantics

### 5.1 A disagreement is not a single statistical test

The handoff preserves effect direction and magnitude, interval meaning, within-study uncertainty and between-study variability separately. Statistical significance in one study and non-significance in another does not alone establish a difference between effects. A non-significant estimate does not establish zero or equivalence. Equivalence requires a declared margin and suitable design/power.

### 5.2 Heterogeneity is not automatically noise

Contextual, methodological and statistical diversity are separately represented. A pooled estimate may be inappropriate or may hide important subgroup differences. If a synthesis uses quantitative pooling, its method, assumptions, uncertainty, heterogeneity assessment and sensitivity to protocol/model/study selection remain attached. AL-520 and AL-566 make the methodological decisions.

### 5.3 Candidate explanations remain hypotheses

Potential effect modifiers, measurement artifacts, bias mechanisms, model misspecification, selective reporting and temporal drift are labeled by evidential status. Prespecified analyses, exploratory analyses and post-hoc explanations remain distinct. AL-519 owns hypothesis generation and discriminating tests; domain/statistical owners assess their validity.

### 5.4 Robustness is bounded

A conclusion stable across a declared set of perturbations is robust only relative to that tested set, scope and outcome. The untested assumption space remains visible. AL-611 neither computes sensitivity analyses nor chooses a preferred estimator.

### 5.5 Uncertainty and negative evidence are never erased

The source-native uncertainty representation remains intact. Unknown, unreported, inaccessible, not measured, null, refuted and absent are different states. A later source correction or analysis revision cannot rewrite the historical knowledge snapshot.

## 6. Cross-owner lifecycle

1. Receive an exact AL-520, AL-566 or AL-521 trigger and establish the requested scope.
2. Pin owner-native revisions, evidence cutoff, claim/question, estimand and outcome.
3. Retrieve AL-520 result/synthesis records, AL-566 appraisal/sensitivity records, AL-610 dependence pins and AL-601 uncertainty envelopes.
4. Validate correspondence and identify the comparable-scope intersection. Keep incompatible and unknown mappings visible.
5. Assemble the disagreement observations without pooling or overwriting them.
6. Attach diversity, precision, measurement, design, bias, analysis and reporting dimensions.
7. Attach sensitivity lineage and candidate explanations, with prespecified/exploratory status.
8. Attach negative evidence, reviewer dissent and unassessed frontiers.
9. Route the evidence/explanation attachment to AL-521's existing CE when present; request owner review, do not classify or resolve.
10. Return explanation coverage to AL-520 and AL-566; each owner decides whether to revise its dossier, assessment or certificate.
11. Route hypotheses and discriminating-test proposals to AL-519; retain test ownership and status.
12. Use AL-600 for material revision impact and reopen affected envelopes without mutating canonical records.
13. Preserve all receipts, rejected/partial handoffs and historical replay material.

Delivery, acknowledgement, acceptance, assessment, contradiction resolution, synthesis revision, certification and knowledge-state promotion remain distinct lifecycle states.

## 7. Explicit non-inference safeguards

- No majority vote among papers, reviewers or models resolves disagreement.
- No result is discarded merely because it conflicts with a pooled estimate.
- No statistical significance label substitutes for effect comparison.
- No post-hoc subgroup difference is promoted to a causal moderator without valid domain evidence.
- No heterogeneity statistic identifies its cause by itself.
- No robustness claim extends beyond the declared tested perturbation set.
- No null, absent, unreported, inaccessible, censored and not-assessed result are conflated.
- No sensitivity analysis is described as exhaustive without a bounded, justified domain.
- No source count, graph topology or certificate status is converted into truth.
- No AL-611 operation mutates the canonical evidence body, contradiction episode, uncertainty envelope, claim, World Model, memory, synthesis, certificate or action authority.

## 8. Twenty-six detailed procedures

### AL611.01 — Open a scientific-disagreement investigation envelope

**Purpose:** Create a version-pinned handoff envelope when AL-520, AL-566 or AL-521 reports material disagreement requiring cross-owner explanation continuity.

**Inputs:** Exact AL-520 dossier and question revision; AL-566 assessment case and outcome; AL-521 contradiction episode where present; AL-601 uncertainty envelopes; evidence cutoff; owner receipts.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Investigation envelope with Cognitive Identity, Task ID, Working State, scope, owners, immutable references and declared purpose.

**Failure and recovery:** Missing owner, scope, outcome, revision or source snapshot produces BLOCKED/INCOMPLETE, not inferred defaults.

**Verification obligation:** Verify no new contradiction or synthesis object is created and all owner references resolve exactly.

### AL611.02 — Preserve question, estimand and outcome correspondence

**Purpose:** Ensure compared results concern compatible questions, estimands, outcomes and target populations before any explanation is transferred.

**Inputs:** Synthesis Question Contract, claim revision, estimand definitions, outcome mappings, population/context mappings, protocol revisions.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Comparison correspondence matrix with exact, conditional, partial, incompatible and unknown states.

**Failure and recovery:** Different estimands or outcome definitions cannot be silently treated as equivalent; request canonical mapping owner.

**Verification obligation:** Test same label/different estimand, same estimand/different outcome, and partial target overlap.

### AL611.03 — Preserve the observed disagreement without aggregation loss

**Purpose:** Carry study-level estimates, intervals, qualitative findings and original direction/magnitude without replacing them with a pooled value.

**Inputs:** AL-520 Result Records, AL-566 evidence objects, extraction provenance, units, denominators, timepoints, subgroup labels and native uncertainty.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Immutable disagreement observation set linked to source revisions.

**Failure and recovery:** No aggregate estimate replaces source results; incompatible metrics remain uncombined.

**Verification obligation:** Test opposite directions, differing magnitudes, null/non-null results and qualitative-only evidence.

### AL611.04 — Separate clinical or engineering diversity from statistical heterogeneity

**Purpose:** Preserve differences in population, intervention, equipment, material, environment, protocol, outcome ascertainment and design separately from statistical dispersion.

**Inputs:** Study designs, target populations, machines/materials, interventions, operating ranges, settings, outcome methods, statistical summaries.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Typed diversity profile with evidence and unresolved dimensions.

**Failure and recovery:** A statistical heterogeneity statistic cannot substitute for contextual explanation; contextual diversity does not prove effect modification.

**Verification obligation:** Test similar statistics with different contexts and high heterogeneity under nominally similar protocols.

### AL611.05 — Preserve the exact comparable-scope intersection

**Purpose:** Record the region in which claims and results can legitimately be compared, and keep outside-scope observations visible but unpooled.

**Inputs:** AL-521 shared scope and overlap region; AL-520 question and synthesis unit scope; semantic mappings; valid-time intervals; population/context boundaries.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Scope intersection map and excluded/conditional frontier.

**Failure and recovery:** No convenient context split is invented to remove disagreement; no extrapolation outside supported intersection.

**Verification obligation:** Test disjoint populations, partial overlap, temporal drift and scope too vague to resolve.

### AL611.06 — Carry candidate effect modifiers and moderator evidence

**Purpose:** Transport candidate modifiers as hypotheses with source evidence, prespecification status and support limitations.

**Inputs:** AL-520 effect modifiers, protocol preregistration, subgroup estimates, interaction analyses, causal assumptions and external mechanistic evidence.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Modifier register distinguishing prespecified, exploratory, externally supported and speculative candidates.

**Failure and recovery:** Subgroup difference or post-hoc association is not promoted to causal effect modification without design-valid evidence.

**Verification obligation:** Test prespecified modifier, exploratory subgroup, multiple testing and unsupported mechanism.

### AL611.07 — Preserve sampling and precision explanations

**Purpose:** Expose sample sizes, denominators, uncertainty intervals, event counts, missingness and statistical power without equating significance labels with effect differences.

**Inputs:** AL-566 result appraisals, uncertainty envelopes, standard errors/intervals, sample and event counts, missing-data reports, analysis plan.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Precision and sampling explanation bundle with native statistical semantics.

**Failure and recovery:** A significant result versus non-significant result is not by itself a statistically significant difference; non-significance is not evidence of zero.

**Verification obligation:** Test overlapping intervals, low power, equivalence margins and missing denominators.

### AL611.08 — Preserve measurement and operational-definition differences

**Purpose:** Carry measurement chain, calibration, units, thresholds, instrument resolution, outcome coding and operational definitions as possible explanations.

**Inputs:** AL-520 Result Records, AL-521 measurement conflict refs, AL-601 uncertainty envelopes, AL-610 dependence graph pins, calibration and instrument provenance.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Measurement correspondence and discrepancy packet.

**Failure and recovery:** A measurement difference is not declared explanatory until domain owner validates the mapping or error mechanism.

**Verification obligation:** Test unit conversion, changed calibration, threshold drift and different outcome coding.

### AL611.09 — Preserve design quality and risk-of-bias contributions

**Purpose:** Link study-level risk-of-bias judgments to the specific result and disagreement without allowing a global quality score to erase dimensions.

**Inputs:** AL-566 item-level appraisal, protocol deviations, blinding/allocation, selection, attrition, measurement bias, analysis flexibility, reviewer dissent.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Result-specific bias contribution map.

**Failure and recovery:** Study quality labels cannot be transferred across outcomes or designs without owner-approved criteria.

**Verification obligation:** Test different bias domains, outcome-specific risk, reviewer disagreement and missing appraisal.

### AL611.10 — Preserve data dependence and evidence independence context

**Purpose:** Attach AL-610 EDG/EIG snapshot and dependency disclosures to each explanation so dependent results are not misrepresented as independent convergence.

**Inputs:** AL-610 interop package, AL-520 EDG, AL-566 EIG, source/dataset/cohort/control overlap and lineage evidence.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Dependency-aware disagreement context with unknown edges explicit.

**Failure and recovery:** No source-count or study-count majority is inferred from dependent reports; AL-611 does not calculate independence.

**Verification obligation:** Test duplicated datasets, shared controls, partial cohorts and unknown provenance.

### AL611.11 — Preserve model and analytic specification differences

**Purpose:** Carry estimator, model form, covariate set, priors, transformations, exclusions, missing-data assumptions and computational environment as distinct analytic choices.

**Inputs:** AL-566 analysis artifacts, code/data revisions, statistical model, parameterization, priors, adjustment sets, diagnostics and execution receipts.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Analysis-choice comparison table and sensitivity links.

**Failure and recovery:** Different model output is not automatically a factual contradiction; AL-611 does not choose the preferred model.

**Verification obligation:** Test alternative estimators, priors, covariate sets and missing-data models.

### AL611.12 — Preserve sensitivity-analysis design and result lineage

**Purpose:** Ensure each sensitivity result points to the exact baseline, changed assumption, range, data subset, method and conclusion impact.

**Inputs:** AL-566 sensitivity analysis records, baseline analysis, scenario/parameter changes, code, output, preregistration and reviewer receipt.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Versioned sensitivity lineage bundle.

**Failure and recovery:** A sensitivity analysis cannot be called exhaustive; tested alternatives and untested regions must be explicit.

**Verification obligation:** Test leave-one-out, alternative model, changed inclusion criteria and selective sensitivity reporting.

### AL611.13 — Distinguish robustness from universal invariance

**Purpose:** Carry the precise family of perturbations under which a conclusion remained stable or changed.

**Inputs:** Sensitivity results, admissible alternative set, target scope, robustness criterion, decision threshold and uncertainty envelope.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Bounded robustness statement with tested perturbation domain.

**Failure and recovery:** Robustness within tested alternatives is not robustness under all possible assumptions or contexts.

**Verification obligation:** Test robust only to estimator changes, fragile to population change, and untested assumptions.

### AL611.14 — Preserve negative, null and disconfirming evidence

**Purpose:** Ensure null results, adverse outcomes, failed predictions, negative controls and contrary replications remain represented in the evidence body.

**Inputs:** AL-520 search/screening records, AL-566 result objects, registries, unpublished data status, AL-610 lineage and publication-bias audit.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Negative/disconfirming evidence completeness manifest.

**Failure and recovery:** Null, absent, unreported, unavailable and refuted are distinct states; no omission is treated as null result.

**Verification obligation:** Test unpublished null result, missing outcome, retracted negative report and failed prediction.

### AL611.15 — Preserve publication and selective-reporting uncertainty

**Purpose:** Carry search coverage, protocol/result mismatch, missing studies, unavailable datasets and publication-bias limitations into disagreement interpretation.

**Inputs:** AL-520 search runs, registry records, AL-566 reporting-bias assessment, protocol outcome sets, source acquisition receipts.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Evidence-body completeness and reporting-bias limitation packet.

**Failure and recovery:** Funnel asymmetry or small-study patterns are not alone proof of publication bias; absence of retrieved studies is not proof none exist.

**Verification obligation:** Test incomplete registry search, selective outcome availability and language/database restrictions.

### AL611.16 — Route contextual explanations to AL-521 without duplicate adjudication

**Purpose:** Provide comparison-ready evidence and candidate explanations to the existing contradiction episode so AL-521 can classify context, scope, measurement and unresolved incompatibility.

**Inputs:** AL-521 CE revision, candidate assertions, overlap region, conflict taxonomy, AL-520/566 evidence packets and AL-601 uncertainty refs.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Owner-addressed explanation attachment and receipt request.

**Failure and recovery:** AL-611 cannot open, classify, resolve or close a CE; only AL-521 owns contradiction episode lifecycle.

**Verification obligation:** Test no CE yet, existing CE with new evidence, CE owner rejection and partial explanation.

### AL611.17 — Return synthesis interpretation to AL-520 without changing synthesis

**Purpose:** Provide structured explanation coverage and unresolved dimensions for AL-520's synthesis dossier and KCP owner decisions.

**Inputs:** AL-520 ESD revision, synthesis units, heterogeneity section, evidence cutoff, owner receipt and AL-566 assessment.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Versioned synthesis explanation attachment.

**Failure and recovery:** AL-520 alone revises synthesis, quantitative pooling, certainty and KCP; AL-611 does not average or promote claims.

**Verification obligation:** Test complete explanation, residual heterogeneity and incompatible outcome metrics.

### AL611.18 — Preserve uncertainty semantics across all disagreement packets

**Purpose:** Retain the source-native uncertainty types, distributions, intervals, bounds, qualitative assessments, missingness and conditioning assumptions.

**Inputs:** AL-601 uncertainty envelope IDs/revisions, AL-566 native statistical outputs, AL-520 Result Records, measurement provenance.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Uncertainty-preserving cross-owner attachment and transformation-loss report.

**Failure and recovery:** No interval type, confidence label or qualitative category is converted to another without a validated owner contract.

**Verification obligation:** Test confidence versus prediction interval, unquantified uncertainty and unknown variance.

### AL611.19 — Maintain temporal and versioned disagreement history

**Purpose:** Distinguish evidence available at the time from later corrections, retractions, new results and changed analysis choices.

**Inputs:** Source valid time, publication/retrieval time, dataset and code revisions, AL-600 revision receipt, prior ESD/CE/case snapshots.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Temporal disagreement timeline with immutable historical snapshots.

**Failure and recovery:** Later evidence cannot rewrite the prior information state or imply earlier owners knew it.

**Verification obligation:** Test late correction, delayed publication, changed instrument and retrospective subgroup analysis.

### AL611.20 — Represent competing explanations and discriminating tests

**Purpose:** Preserve alternative explanations as hypotheses, each with supporting/contrary evidence, predictions, discriminating tests and owner assignment.

**Inputs:** AL-519 hypothesis/test refs, AL-520 moderator candidates, AL-521 candidate explanations, AL-566 appraisal and uncertainty.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Competing-explanation matrix with predicted observations and test ownership.

**Failure and recovery:** Plausibility is not evidence; a proposed test is not a completed result; AL-611 cannot select a winner.

**Verification obligation:** Test competing mechanisms with distinct predictions, non-discriminating test and infeasible experiment.

### AL611.21 — Record explanation completeness and unresolved frontier

**Purpose:** Show which dimensions have been examined, which were not assessable and which lack evidence or owner review.

**Inputs:** All source packets, owner receipts, mapping gaps, uncertainty states, reviewer dissent and scope.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Completeness matrix and explicit unresolved frontier.

**Failure and recovery:** Completion percentage cannot hide critical unassessed dimensions; unknown is not complete.

**Verification obligation:** Test missing design data, inaccessible raw data and unresolved owner disagreement.

### AL611.22 — Preserve reviewer disagreement and methodological dissent

**Purpose:** Keep independent reviewer assessments, rationales, minority opinions and adjudication status as distinct records.

**Inputs:** Reviewer identities/roles, appraisal item judgments, methodological notes, conflicts declarations and review decisions.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Dissent-preserving review record.

**Failure and recovery:** Majority vote does not erase reasoned dissent; reviewer agreement does not prove correctness.

**Verification obligation:** Test split appraisal, conflict of interest and revised reviewer rationale.

### AL611.23 — Create query-time disagreement explanation view

**Purpose:** Provide a read-only, scope-aware explanation of why the evidence body disagrees, what remains stable and what is unresolved.

**Inputs:** Exact ESD, CE, EIG, uncertainty and sensitivity revisions; query context and evidence cutoff.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Read-only disagreement explanation view with conditional branches and caveats.

**Failure and recovery:** The view cannot collapse alternatives into one narrative or state an unowned conclusion as fact.

**Verification obligation:** Test query within scope, outside scope and after material revision.

### AL611.24 — Propagate material changes and reopen explanation continuity

**Purpose:** Identify affected explanation packets when a source, result, protocol, model, uncertainty envelope, dependency edge or owner decision changes.

**Inputs:** AL-600 revision-impact receipt, owner snapshots, dependency links, prior packets and update triggers.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Affected-consumer manifest and new investigation revision request.

**Failure and recovery:** Notification is not automatic CE resolution, synthesis revision, certainty change or certificate revocation.

**Verification obligation:** Test source retraction, revised estimand, newly discovered cohort overlap and changed calibration.

### AL611.25 — Replay historical disagreement investigation

**Purpose:** Reconstruct the exact evidence, assumptions, sensitivity analyses, scope and owner receipts available at a prior cutoff.

**Inputs:** Immutable source and graph pins, analysis hashes, uncertainty envelopes, owner receipts, event ordering and package hashes.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Replay dossier and historical explanation rendering.

**Failure and recovery:** Replay must not substitute current source content for historical snapshots; missing artifacts remain missing.

**Verification obligation:** Test replay after source removal, code repository update and schema evolution.

### AL611.26 — Close, defer or reopen investigation handoff

**Purpose:** Close the cross-owner handoff only when the requested explanation scope, owner receipts, limitations and unresolved frontier are preserved.

**Inputs:** Investigation revision, AL-520/566/521/601 receipts, AL-600 impact status, reviewer dissent and replay package.

**Operations:**
1. Resolve the exact owner-native object, schema revision, source identity and canonical authority. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Pin the claim/question, estimand, outcome, population, context, valid-time interval, evidence cutoff and every source/analysis revision. Do not resolve mutable aliases after pinning.
3. Preserve the source-native observations, units, uncertainty and provenance. Create derived correspondence only as an explicitly versioned view; never overwrite source records.
4. Identify comparable and non-comparable scope. Preserve partial, incompatible, unknown and inaccessible dimensions with explicit reasons.
5. Attach candidate explanations, sensitivity results, negative evidence and dissent with their evidence and methodological status. Do not turn hypotheses into facts or recompute owner analyses.
6. Produce a completeness frontier and field-level loss report. Unknown or unmapped fields block full acceptance; do not silently substitute defaults.
7. Route the attachment to the canonical receiving owner and validate the receipt against package hash, source revisions, schema, accepted scope and limitations.
8. Preserve delivery, acknowledgement, partial acceptance, rejection, dissent and recovery as distinct historical events. Material corrections create a new revision and invoke AL-600.

**Output:** Closure/defer/reopen receipt with exact scope and residual uncertainty.

**Failure and recovery:** Closure is not scientific consensus, truth, certification, contradiction resolution or knowledge promotion.

**Verification obligation:** Test complete handoff, unresolved critical dimension and late-arriving evidence.

## 9. Maturity and explicit non-claims

L1 documentary architecture and cross-owner handoff contract only. The 26 procedures, 260 invariants, 26 read-only views and 104 validation scenarios are specification artifacts; every scenario is NOT_STARTED. No contradiction detector, heterogeneity analyzer, meta-analysis engine, sensitivity-analysis engine, uncertainty calculus, statistical computation, runtime, database migration, production integration or empirical validation is implemented or claimed. No GitHub Actions workflow is added or invoked.
