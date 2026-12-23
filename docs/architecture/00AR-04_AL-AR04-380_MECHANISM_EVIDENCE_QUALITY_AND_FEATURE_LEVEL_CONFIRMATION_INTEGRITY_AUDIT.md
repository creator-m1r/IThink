# AL-AR04-380 — Mechanism Evidence Quality & Feature-Level Confirmation Integrity Audit

**ID:** AL-AR04-380  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-379  
**Research:** 79  
**Validation plan:** EXP-293  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-380 is a read-only cross-owner assurance audit of the evidence warrant for a specific, versioned mechanistic claim. It checks whether the claim has been decomposed into the mechanism features it actually asserts; whether each crucial feature is supported by evidence appropriate to that feature; whether methods, implementation and result stability have been evaluated separately; whether the evidence is direct, indirect, model-derived, simulated or merely assumed; and whether the general mechanistic claim is stronger than the supported component-level evidence.

The audit focuses on the **quality and completeness of feature-level mechanistic evidence**, not on discovering mechanisms, generating hypotheses, selecting experiments, executing interventions, evaluating causal models, or synthesizing all scientific evidence.

### Central question

For a precise claim that a mechanism exists or operates in a stated domain, can IThink trace the claim to its required entities, activities, organization, start/termination conditions and intermediate processes; show what each evidence item actually supports; assess the reliability of the method, its implementation and result stability; preserve missing or contradicted features; and justify the exact mechanism-level conclusion without treating a plausible mechanism sketch, endpoint association or successful simulation as confirmation?

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-380 relationship |
|---|---|---|
| AL-AR04-272-43 | Abductive hypothesis generation and alternative explanation discovery | Supplies candidate mechanisms, rival hypotheses and explanatory predictions |
| AL-AR04-272-38 | Causal reasoning, SCM, causal graph semantics, identification and intervention reasoning | Supplies causal model, causal query, identification and intervention receipts |
| AL-AR04-272-44 | Scientific model construction, simulation and mechanism-based reasoning | Supplies explicit model/mechanism representation, simulation and model-validation receipts |
| AL-AR04-272-39 | Scientific method, experiment design and governed hypothesis testing | Supplies scientific inquiry, protocol and experiment lifecycle |
| AL-AR04-248 | Causal active experiment design and hypothesis discrimination | Supplies candidate diagnostic experiments and expected-information/design receipts |
| AL-AR04-231 / AL-263 | Competing-hypothesis assessment and evidence adapter | Supplies versioned competing-hypothesis assessment and evidence references |
| AL-AR04-266 | Pairwise prediction mapping | Supplies typed, pairwise, condition-specific prediction correspondences |
| AL-AR04-165 | Mechanism decomposition, autonomy and environmental invariance | Supplies mechanism contracts, feature decomposition and environment comparisons |
| AL-AR04-135 | Multilevel causal reasoning and mechanism interaction | Supplies multilevel and interacting mechanism analysis |
| AL-AR04-249 | Causal mechanism transfer and transportability governance | Supplies transfer, mechanism similarity and target-domain applicability receipts |
| AL-AR04-378 | Cross-formalism causal-query and counterfactual semantic equivalence | Supplies exact query/formalism/equivalence assurances |
| AL-AR04-379 | Replication diagnosticity and independent evidence accumulation | Supplies replication identity, diagnosticity, study-dependence and claim-scope receipts |
| AL-AR04-366 | Invariant claim evidence coverage and counterexample disposition | Supplies claim-level evidence-coverage and counterexample-warrant audit |
| AL-AR04-369 | Inference path coverage and explanation verifiability | Supplies traceability of evidence-to-inference paths |
| AL-AR04-377 | Prediction-error attribution and world-model revision evidence integrity | Supplies discrepancy, diagnosis and independent revision-validation receipts |
| AL-AR04-050/053/054/074 | Evidence provenance, validation, synthesis, dependence and persistence | Supplies canonical evidence records, provenance, method/source dependence and synthesis |
| **AL-380** | **Mechanism evidence quality and feature-level confirmation integrity audit** | **Audits whether component-level mechanistic evidence warrants the exact general mechanism claim** |

### AL-380 owns

1. Read-only decomposition of a pinned general mechanistic claim into the specific mechanism hypotheses and crucial feature claims it entails.
2. Typed mapping of mechanism features: entities and properties; activities/processes; organization/relations; temporal/spatial order; start/set-up and termination conditions; intermediate states; boundary conditions.
3. Audit of the exact evidence-to-feature relation: directly supports, indirectly supports, is compatible with, challenges, contradicts, fails to measure, or is irrelevant to a feature.
4. Audit of evidence-generation method quality, implementation fidelity and result stability as separate dimensions.
5. Audit of whether the method can actually observe or manipulate the feature it is cited to support.
6. Audit of the difference between observing a component, observing its activity, showing its organization, and establishing its causal contribution.
7. Audit of whether simulation demonstrates only internal model sufficiency or is corroborated by empirical evidence for its assumptions and crucial features.
8. Audit of whether endpoint evidence and mechanism-feature evidence are combined without silently substituting one for the other.
9. Audit of counteracting mechanisms, compensatory pathways, feedback, and whether the proposed mechanism can account for the observed effect's direction, timing and magnitude.
10. Audit of missing, weak, contradictory and untested crucial features; preservation of incomplete mechanism sketches.
11. Audit of the exact scope of a mechanism-existence claim versus a mechanism-similarity/transfer claim.
12. Deterministic read-only receipt with feature-level warrants, quality dimensions, unresolved gaps and a bounded conclusion.

### AL-380 explicitly does NOT own

- mechanism discovery, decomposition or candidate generation;
- generation of scientific hypotheses or mechanistic predictions;
- pairwise prediction mapping or experiment selection;
- experiment design, preregistration, intervention authorization or execution;
- causal identification, mediation analysis, SCM construction, counterfactual simulation or model fitting;
- method-specific scientific quality scoring, clinical evidence grading or universal evidence ranking;
- evidence synthesis, meta-analysis, dependence estimation or provenance storage;
- causal mechanism transfer, invariance detection or cross-population similarity estimation;
- belief revision, theory revision, knowledge consolidation or acceptance authority;
- a second mechanism registry, evidence graph, causal graph, model registry or global mechanism-confidence score.

## 3. Architectural gap and boundary

The repository already owns mechanism discovery, decomposition, candidate predictions, causal intervention analysis, active experiment design, pairwise prediction mapping, scientific model construction, mechanism transfer and replication assurance. AL-380 must not duplicate those capabilities.

A distinct assurance gap remains between a plausible mechanistic representation and the evidence warrant for the **specific features** that the general claim requires. A mechanism can be represented as a coherent chain while evidence only supports its endpoint. A component may be observed without its proposed activity being established. An activity may be observed without showing the required organization or causal role. A simulation may show that a model can generate an outcome while its structural assumptions remain empirically unsupported. A strong endpoint association may coexist with a weak or incomplete account of how the effect is produced.

The mechanistic-evidence literature provides a useful bounded procedure: formulate the general mechanistic claim and specific mechanism hypotheses; evaluate the methods used; evaluate how methods were implemented; evaluate the stability of results; then integrate feature-level support into a general claim while preserving domain expertise and trade-offs. It explicitly does not provide a rigid universal algorithm or a one-size-fits-all score.

AL-380 operationalizes this as an auditable cross-owner contract, not as a scientific truth engine.

`MechanismClaimWarranted = ClaimPinned AND RequiredFeaturesExplicit AND FeatureEvidenceMapped AND MethodQualityAssessed AND ImplementationQualityAssessed AND ResultStabilityAssessed AND ContradictionsPreserved AND EndpointMechanismDistinctionMaintained AND CounteractingProcessesConsidered AND ScopeBounded AND OwnerLineageClosed`

A false or unknown predicate does not erase the candidate mechanism. It limits the warranted conclusion.

## 4. Core distinctions

- General mechanistic claim ≠ specific mechanism hypothesis.
- Mechanism sketch ≠ demonstrated mechanism.
- Mechanism plausibility ≠ evidence of mechanism.
- Entity existence ≠ activity occurrence.
- Activity occurrence ≠ organization of a mechanism.
- Co-occurrence of components ≠ productive interaction.
- Component feature evidence ≠ complete mechanism evidence.
- Endpoint association ≠ evidence for every intermediate feature.
- Correlation between two variables ≠ evidence that a proposed process links them.
- Temporal ordering ≠ proof of the proposed causal activity.
- Intervention effect ≠ complete description of the mechanism.
- Manipulating a component ≠ isolating its intended activity if off-target effects remain.
- Observation of an intermediate ≠ proof that it mediates the effect.
- Statistical mediation ≠ automatically identified causal mechanism.
- Simulation sufficiency under assumptions ≠ empirical confirmation of those assumptions.
- Code verification ≠ scientific model validation.
- Model fit ≠ unique mechanism identification.
- Parameter identifiability ≠ structural mechanism identification.
- High-quality evidence for one feature ≠ high-quality evidence for all crucial features.
- Missing evidence ≠ evidence of absence.
- No detected feature ≠ proof that feature does not exist when method sensitivity is inadequate.
- Contradictory feature evidence ≠ permission to erase the feature or average away the conflict.
- A failed assay ≠ a negative mechanistic result.
- A method that cannot observe a feature cannot directly confirm it.
- Repeated measurement with one shared failure mode ≠ independent triangulation.
- Different modalities ≠ independent evidence when they share upstream samples, calibration, assumptions or processing.
- Stability under repeated analysis ≠ stability under independent acquisition or changed conditions.
- Mechanism stability in one context ≠ cross-domain mechanism invariance.
- Mechanism existence in a study system ≠ same mechanism in a target population.
- A mechanism can exist but be insufficient to explain the entire endpoint effect.
- Counteracting mechanisms can reduce, mask or reverse the net effect.
- Dose-response absence is not universally disconfirming when feedback, saturation, thresholds or non-monotonic dynamics are plausible.
- Mechanism feature quality dimensions cannot be collapsed into an unexplained universal scalar.
- Domain expert judgment may qualify interpretation but cannot silently overwrite source records or evidence status.
- UNKNOWN, NOT_MEASURED, NOT_IDENTIFIED, CONTRADICTED and NOT_APPLICABLE remain distinct.

## 5. Formal model

A mechanism evidence audit is:

`A=(C,H,F,E,W,Q,I,S,K,B,L)`

where:
- (C) — exact general mechanistic claim, version, domain, target phenomenon and intended claim strength;
- (H) — specific mechanism hypothesis or set of rival mechanism hypotheses;
- (F) — required feature set;
- (E) — evidence items and source records;
- (W) — feature-level evidence-to-warrant mapping;
- (Q) — method-quality record for each evidence item;
- (I) — implementation-quality record: whether the method was correctly applied;
- (S) — stability record: repeatability, robustness, replication and context limits;
- (K) — counteracting, compensatory, feedback and alternative processes;
- (B) — boundary conditions, measurement scope, start/finish conditions and applicability envelope;
- (L) — provenance, versions, owner receipts and downstream lineage.

### 5.1 Mechanism feature ontology

Feature types are descriptive and must be tied to the source mechanism representation:

1. **ENTITY_FEATURE:** component, material, agent, structure or system part.
2. **ENTITY_PROPERTY_FEATURE:** property required for the proposed activity.
3. **ACTIVITY_FEATURE:** operation/process by which an entity produces change.
4. **ORGANIZATION_FEATURE:** spatial, temporal, topological, hierarchical or relational arrangement.
5. **INTERACTION_FEATURE:** productive relation among components or activities.
6. **INTERMEDIATE_STATE_FEATURE:** state or event connecting upstream and downstream stages.
7. **START_CONDITION_FEATURE:** triggering, setup or initial condition.
8. **TERMINATION_FEATURE:** endpoint, stopping condition or completion state.
9. **BOUNDARY_FEATURE:** environmental, population, temporal, spatial or operating condition required.
10. **REGULATION_FEATURE:** feedback, inhibition, compensation, saturation or control process.
11. **MEASUREMENT_FEATURE:** observation model and operationalization needed to detect a proposed feature.
12. **FUNCTIONAL_CONTRIBUTION_FEATURE:** the specified contribution of a component/activity to the mechanism's overall behavior.

AL-380 does not invent these features. It consumes feature identities and semantics from canonical mechanism/model owners and checks whether evidence supports them.

### 5.2 Feature evidence relation

For each feature (f_i) and evidence item (e_j), record exactly one or more typed relations with explicit rationale:
- **DIRECT_SUPPORT**
- **INDIRECT_SUPPORT**
- **COMPATIBLE_BUT_NONDIAGNOSTIC**
- **CHALLENGES**
- **CONTRADICTS**
- **NOT_MEASURED**
- **METHOD_CANNOT_RESOLVE**
- **IMPLEMENTATION_INVALID**
- **OUT_OF_SCOPE**
- **UNKNOWN**

A relation includes: source ID/version, target feature ID/version, method, implementation receipt, observed quantity, uncertainty, time/context, dependence receipt, inference rule and reviewer/owner identity. Evidence can support one feature while remaining irrelevant to another.

### 5.3 Quality dimensions — do not collapse

Each evidence item receives three separate owner-grounded assessments:

- **METHOD_QUALITY:** construct validity, sensitivity/specificity where applicable, measurement validity, calibration, selectivity, confounding control, design adequacy, resolution, detection limits, known method limitations.
- **IMPLEMENTATION_QUALITY:** protocol adherence, sample preparation, instrument operation, operator competence, blinding/randomization where relevant, contamination, deviations, data processing and analysis fidelity.
- **RESULT_STABILITY:** repeated measurements, independent acquisition, sensitivity to justified analytic alternatives, robustness across admissible conditions, temporal stability, replication and unresolved heterogeneity.

Each dimension uses a domain-owner supplied rubric and evidence. AL-380 records the rubric/version and result; it does not define a universal numeric scale or average incompatible ordinal/quantitative ratings.

### 5.4 Mechanism-level integration

A general mechanism claim can be supported by:
- evidence directly bearing on the general claim;
- evidence supporting crucial specific features;
- evidence that links features in the required organization and productive sequence;
- evidence that rules against relevant alternatives or demonstrates why they do not defeat the claim;
- evidence about counteracting processes and net effect adequacy.

The audit reports feature-level support and unresolved integration obligations. It must not infer that every feature is confirmed because several other features are confirmed.

## 6. Mechanistic evidence source classes

1. **DIRECT_OBSERVATION:** method directly observes a feature under a declared observation model.
2. **EXPERIMENTAL_MANIPULATION:** a component or process is manipulated and predicted consequences are measured.
3. **PERTURBATION_OR_DISTURBANCE:** a perturbation tests organization, autonomy, feedback or component dependence.
4. **CLINICAL_OR_FIELD_ASSOCIATION:** outcome association that may contribute to a broader mechanism warrant but does not automatically identify intermediate processes.
5. **STRUCTURAL_OR_MOLECULAR_EVIDENCE:** imaging, assays, microscopy, anatomical or molecular observations.
6. **TEMPORAL_PROCESS_EVIDENCE:** measurements of ordering, rates, delays and intermediate states.
7. **COMPUTATIONAL_SIMULATION:** consequences derived from an explicit model; empirical support for model assumptions remains separate.
8. **ANALOGICAL_EVIDENCE:** evidence from a related system; requires explicit transfer/applicability warrants.
9. **REVIEW_OR_SYNTHESIS:** a synthesis of primary evidence, retaining its dependency and inclusion lineage.
10. **EXPERT_ASSERTION_OR_UNTESTED_ASSUMPTION:** useful as a declared premise or gap, never silently promoted to empirical support.

Different source classes have different inferential reach. The audit never treats them as interchangeable.

## 7. Algorithms AL380.01–AL380.36

- **AL380.01 Pin mechanism claim:** bind immutable audit ID, exact general mechanism claim ID/version, target phenomenon and claim scope.
- **AL380.02 Resolve canonical mechanism representation:** retrieve the exact owner-issued mechanism/model and rival hypothesis versions.
- **AL380.03 Resolve required feature inventory:** consume entity, property, activity, organization, interaction, intermediate, start/finish and boundary feature IDs.
- **AL380.04 Validate feature semantics:** ensure each feature has an operational meaning and is not only a narrative label.
- **AL380.05 Decompose general claim obligations:** map the general mechanism claim to the specific feature claims it entails.
- **AL380.06 Bind evidence identities:** resolve exact evidence/source versions, method records, raw data lineage and owner receipts.
- **AL380.07 Map evidence to feature:** record typed support/challenge/contradiction/unknown relation for every relevant feature-evidence pair.
- **AL380.08 Audit entity evidence:** distinguish component observation from inference about its properties, function or causal role.
- **AL380.09 Audit activity evidence:** verify that the cited method can observe or manipulate the claimed process, rate and direction.
- **AL380.10 Audit organization evidence:** check spatial, temporal, topological, hierarchical and relational arrangement claims.
- **AL380.11 Audit interaction evidence:** distinguish co-occurrence from productive interaction and preserve required coupling conditions.
- **AL380.12 Audit intermediate-state evidence:** check whether proposed intermediate states are measured, temporally ordered and linked to adjacent stages.
- **AL380.13 Audit start/termination conditions:** verify that setup, trigger, completion and stopping conditions are evidenced or marked assumed.
- **AL380.14 Audit boundary-condition evidence:** bind population, context, time, scale, operating range and environmental scope.
- **AL380.15 Audit method quality:** consume method-specific validity, sensitivity, resolution, calibration and confounding assessments.
- **AL380.16 Audit implementation quality:** consume protocol adherence, preparation, instrument, operator, blinding and processing receipts.
- **AL380.17 Audit result stability:** consume repeated, independent, robustness and temporal-stability evidence without recomputing it.
- **AL380.18 Audit method-feature fit:** detect when a method cannot resolve the feature it is cited to establish.
- **AL380.19 Audit observation-versus-inference boundary:** separate raw observation, measured proxy, derived feature and mechanistic interpretation.
- **AL380.20 Audit intervention-to-feature mapping:** verify the actual manipulated component/process and distinguish intended from off-target changes.
- **AL380.21 Audit simulation warrant:** distinguish internal model sufficiency, numerical verification and empirical validation of assumptions/features.
- **AL380.22 Audit model non-uniqueness:** consume identifiability and rival-model receipts; prevent fit from being treated as unique mechanism evidence.
- **AL380.23 Audit feature-level counterevidence:** retain contradictory observations and failed feature predictions with their validity/quality status.
- **AL380.24 Audit missing-feature obligations:** identify crucial features that are unmeasured, unobservable, unidentifiable or absent from evidence.
- **AL380.25 Audit evidence dependence:** consume provenance and dependence receipts; identify shared samples, calibration, methods, assumptions and processing.
- **AL380.26 Audit cross-modal convergence:** determine whether modalities provide distinct feature access and failure modes or repeat the same upstream evidence.
- **AL380.27 Audit feature sequence and organization:** check whether evidence supports the proposed ordering and productive connection, not just individual components.
- **AL380.28 Audit alternative mechanism coverage:** consume rival hypothesis and pairwise prediction receipts; preserve alternatives not discriminated by evidence.
- **AL380.29 Audit counteracting mechanisms:** inspect feedback, compensation, inhibition, parallel pathways and antagonistic effects.
- **AL380.30 Audit effect-adequacy warrant:** check whether the mechanism can account for the observed direction, timing and magnitude within stated assumptions.
- **AL380.31 Audit endpoint/mechanism separation:** prevent replicated endpoint or association from confirming unmeasured intermediate features.
- **AL380.32 Audit existence/similarity distinction:** separate mechanism existence in a study system from similarity/transport to another population or domain.
- **AL380.33 Audit feature-to-claim aggregation:** ensure no crucial feature is silently omitted and no evidence status is upgraded during integration.
- **AL380.34 Audit domain-expert qualification:** record reviewer adjustments, rationale, scope and conflicts without rewriting source evidence.
- **AL380.35 Reconcile cross-owner lineage:** bind claim, mechanism, feature, evidence, method, implementation, stability, counterevidence, dependency and scope versions.
- **AL380.36 Produce deterministic read-only mechanism evidence receipt:** report feature-level warrants, quality dimensions, unresolved gaps, claim-strength ceiling and non-mutation proof.

## 8. Invariants INV380-01–INV380-44

1. **INV380-01:** Every audit binds an immutable audit ID and exact general mechanistic claim version.
2. **INV380-02:** The general mechanism claim and every specific mechanism hypothesis remain separately identified.
3. **INV380-03:** Required mechanism features are sourced from canonical owner records, not invented by the audit.
4. **INV380-04:** Entity, activity and organization claims remain distinct feature types.
5. **INV380-05:** Entity existence does not establish its proposed activity or functional contribution.
6. **INV380-06:** Activity evidence does not establish the required organization or productive sequence.
7. **INV380-07:** Co-occurrence does not establish productive interaction.
8. **INV380-08:** Every feature-evidence relation is typed and tied to exact source and feature versions.
9. **INV380-09:** Direct observation, proxy measurement, derived feature and mechanistic interpretation remain distinct.
10. **INV380-10:** Evidence can support one feature and remain irrelevant to another.
11. **INV380-11:** A method unable to resolve a feature cannot directly confirm that feature.
12. **INV380-12:** Method quality, implementation quality and result stability remain separate dimensions.
13. **INV380-13:** Domain-specific quality rubrics are versioned and never silently replaced by a universal score.
14. **INV380-14:** An invalid implementation is not interpreted as evidence against the mechanism itself.
15. **INV380-15:** A failed or insensitive measurement is not a negative feature finding.
16. **INV380-16:** Missing feature evidence remains NOT_MEASURED or UNKNOWN, not absent.
17. **INV380-17:** Contradictory feature evidence remains visible with source quality and scope.
18. **INV380-18:** Strong endpoint association cannot substitute for missing intermediate feature evidence.
19. **INV380-19:** A replicated phenomenon does not automatically confirm its proposed mechanism.
20. **INV380-20:** A manipulation is bound to the actual manipulated feature, treatment version and off-target profile.
21. **INV380-21:** Observational conditioning is not silently interpreted as intervention.
22. **INV380-22:** Simulation sufficiency under assumptions is not empirical confirmation of those assumptions.
23. **INV380-23:** Numerical/code verification and scientific model validation remain distinct.
24. **INV380-24:** Model fit does not prove a unique mechanism when alternative structures remain observationally equivalent.
25. **INV380-25:** Parameter identifiability and mechanism-structure identifiability remain distinct.
26. **INV380-26:** Start/setup and termination conditions are explicit or marked unresolved.
27. **INV380-27:** Temporal order alone does not establish the proposed causal activity.
28. **INV380-28:** Organization claims preserve spatial, temporal, topological and hierarchical dimensions where relevant.
29. **INV380-29:** Evidence dependence is consumed from canonical provenance/synthesis owners, not recomputed as a second dependency graph.
30. **INV380-30:** Different modalities are not assumed independent when they share upstream data, calibration, assumptions or processing.
31. **INV380-31:** Repeated analyses of one dataset do not become independent feature evidence.
32. **INV380-32:** Alternative mechanisms remain explicit when the available evidence does not discriminate them.
33. **INV380-33:** Counteracting, compensatory and feedback mechanisms are not omitted when they affect net outcome.
34. **INV380-34:** Mechanism sufficiency for the observed effect is assessed separately from mere existence of a component.
35. **INV380-35:** Direction, timing and magnitude claims are bounded by the mechanism evidence and model assumptions.
36. **INV380-36:** Mechanism existence in one system does not establish similarity or transport to another domain.
37. **INV380-37:** Cross-domain mechanism similarity remains owned by AL-249 and is not inferred by AL-380.
38. **INV380-38:** Mechanism decomposition, candidate generation and experiment design remain with canonical owners.
39. **INV380-39:** Feature-level evidence statuses are never upgraded during claim aggregation.
40. **INV380-40:** Expert qualification is attributed, reasoned and scoped; it cannot erase or overwrite evidence records.
41. **INV380-41:** The general claim's strength cannot exceed the support for its crucial features and their organization.
42. **INV380-42:** Same pinned inputs and owner receipts produce deterministic audit output.
43. **INV380-43:** AL-380 is read-only and cannot modify mechanism models, evidence, experiment plans or beliefs.
44. **INV380-44:** A positive verdict is bounded to the exact mechanism version, features, evidence, methods, implementation, stability and domain; it is not universal proof.

## 9. Ten transient read-only projections

1. **MechanismClaimScopeProjection** — exact general claim, target phenomenon, domain, causal scope and intended strength.
2. **MechanismFeatureInventoryProjection** — entity/property/activity/organization/interaction/intermediate/start/termination/boundary/regulation feature identities.
3. **SpecificMechanismHypothesisProjection** — specific mechanism hypotheses, rival versions, assumptions and feature obligations.
4. **FeatureEvidenceRelationProjection** — feature-by-evidence typed support/challenge/contradiction/unknown mapping.
5. **MethodQualityProjection** — method validity, sensitivity, resolution, calibration, construct validity and limits.
6. **ImplementationFidelityProjection** — protocol, sample preparation, instrument, operator, deviations, blinding and processing receipts.
7. **ResultStabilityProjection** — repeatability, independent acquisition, analytic robustness, temporal/context stability and unresolved heterogeneity.
8. **MechanismOrganizationAndCounteractionProjection** — feature ordering, productive links, feedback, compensation and antagonistic pathways.
9. **MechanismEvidenceLineageProjection** — provenance, dependence, versions, owner receipts and cross-modal common causes.
10. **MechanismClaimWarrantVerdictProjection** — bounded conclusion, crucial-feature gaps, quality dimensions, rival explanations and non-mutation proof.

All projections are request-scoped, transient and read-only. They do not form a new mechanism registry, evidence graph or quality-score database.

## 10. Verdict vocabulary

- **CRUCIAL_FEATURES_SUPPORTED_WITHIN_SCOPE** — required features and organization have adequate owner-issued evidence for the pinned scope.
- **FEATURE_LEVEL_SUPPORT_PARTIAL** — some features supported; one or more crucial features unresolved.
- **ENTITY_ONLY_EVIDENCE** — component existence supported; activity/organization not established.
- **ACTIVITY_WITHOUT_ORGANIZATION** — process evidence exists but productive arrangement is not established.
- **ORGANIZATION_UNVERIFIED** — arrangement or sequence claim lacks adequate evidence.
- **FEATURE_EVIDENCE_INDIRECT** — evidence supports a feature only through a declared indirect inference.
- **METHOD_NOT_FIT_FOR_FEATURE** — method cannot resolve the feature it is cited to establish.
- **METHOD_QUALITY_UNRESOLVED** — method quality receipt missing or incomplete.
- **IMPLEMENTATION_INVALID** — execution/preparation/protocol failure prevents interpretation.
- **RESULT_STABILITY_UNRESOLVED** — stability evidence insufficient for asserted claim.
- **FEATURE_NOT_MEASURED** — crucial feature has not been measured.
- **FEATURE_NOT_IDENTIFIED** — feature cannot be identified under current data/model assumptions.
- **FEATURE_CONTRADICTED** — valid evidence contradicts the feature within the stated scope.
- **CONFLICTING_FEATURE_EVIDENCE** — evidence items materially disagree and cannot be reconciled.
- **SIMULATION_ONLY_SUPPORT** — mechanism behavior is generated by a model but empirical feature assumptions are not sufficiently supported.
- **MODEL_NON_UNIQUENESS_REMAINS** — alternative mechanism structures remain compatible with evidence.
- **ENDPOINT_SUPPORTED_MECHANISM_UNCONFIRMED** — endpoint association/effect is supported but mechanism features remain unresolved.
- **COUNTERACTING_MECHANISM_OMITTED** — relevant compensation/feedback/antagonism not represented in claim warrant.
- **MECHANISM_EFFECT_ADEQUACY_UNSUPPORTED** — proposed mechanism does not yet account for direction/timing/magnitude.
- **DEPENDENCE_UNDERSTATED** — feature evidence shares a common source/method/failure mode not reflected in the warrant.
- **CROSS_MODAL_CONVERGENCE_PARTIAL** — modalities overlap or do not provide distinct access to crucial features.
- **ALTERNATIVE_MECHANISMS_NOT_DISCRIMINATED** — rival mechanisms remain viable.
- **EXISTENCE_NOT_TRANSFERABILITY** — evidence supports a mechanism in one system only; target-domain similarity is unestablished.
- **CLAIM_STRENGTH_OVERPROMOTED** — general claim exceeds feature-level evidence.
- **UNKNOWN_OR_INCOMPLETE** — required owner evidence is unavailable.
- **NOT_APPLICABLE** — predicate does not apply to the pinned claim.

No verdict is a universal mechanism truth score or automated scientific acceptance decision.

## 11. Cross-owner protocol

1. AL-272-43 supplies candidate mechanism hypotheses, alternative explanations and their declared predictions.
2. AL-231/263 supplies canonical competing-hypothesis assessment and evidence references.
3. AL-266 supplies pairwise typed prediction mappings; AL-248 supplies active experiment design receipts. AL-380 does not choose or design tests.
4. AL-272-38 supplies causal model, intervention and identification receipts; AL-378 checks query/formalism equivalence where needed.
5. AL-272-44 supplies mechanism/model representation, simulation, verification and validation receipts.
6. AL-165 supplies typed mechanism decomposition and environment-specific contracts.
7. AL-135 supplies multilevel and interaction analysis where mechanisms are composed across levels.
8. AL-249 supplies transfer/similarity and target-domain applicability receipts.
9. AL-379 supplies replication identity, diagnosticity, study dependence and scope receipts.
10. AL-366 and AL-369 supply claim-evidence coverage and inference-path verifiability.
11. AL-377 supplies prediction discrepancy, competing diagnosis and independent revision-validation receipts.
12. AL-050/053/054/074 supply provenance, method/source validation, dependence and persistence receipts.

Every receipt retains stable claim, hypothesis, mechanism and feature IDs/versions; evidence and raw-data identity; method and measurement model; protocol/implementation record; quality rubric and assessment; result and uncertainty; context/time; dependence; counterevidence; owner and reviewer; lifecycle status. Missing fields remain UNKNOWN. AL-380 cannot infer feature support from a prose summary if the underlying owner record is unavailable.

## 12. Failure handling and resource bounds

- Component observed, activity not measured → ENTITY_ONLY_EVIDENCE.
- Activity observed, organization not measured → ACTIVITY_WITHOUT_ORGANIZATION.
- Method has insufficient spatial/temporal resolution → METHOD_NOT_FIT_FOR_FEATURE.
- Assay failure or invalid sample preparation → IMPLEMENTATION_INVALID, not FEATURE_CONTRADICTED.
- Reliable method finds feature absent within a defined scope → FEATURE_CONTRADICTED, scoped to detection limit and method.
- Simulation generates endpoint but feature assumptions unverified → SIMULATION_ONLY_SUPPORT.
- Multiple models fit the same observations → MODEL_NON_UNIQUENESS_REMAINS.
- Endpoint effect supported but intermediate mechanism missing → ENDPOINT_SUPPORTED_MECHANISM_UNCONFIRMED.
- Contradictory feature results across valid contexts → CONFLICTING_FEATURE_EVIDENCE or context-bounded feature states.
- Shared sample/calibration/pipeline across modalities → DEPENDENCE_UNDERSTATED or CROSS_MODAL_CONVERGENCE_PARTIAL.
- Compensation/feedback omitted → COUNTERACTING_MECHANISM_OMITTED.
- Mechanism predicts wrong direction/timing/magnitude under stated conditions → MECHANISM_EFFECT_ADEQUACY_UNSUPPORTED, while retaining possible boundary/measurement alternatives.
- Mechanism evidence from one population used for another → EXISTENCE_NOT_TRANSFERABILITY.
- Feature identity or owner version conflict → UNKNOWN_OR_INCOMPLETE.
- Bounded resource exhaustion → UNKNOWN_OR_INCOMPLETE; no positive verdict.
- No silent feature deletion, evidence upgrading, source rewriting, rival suppression, quality averaging or belief update.

## 13. Research and evidence discipline

Research 79 synthesizes:
- Machamer, Darden & Craver (2000): mechanisms are organized entities and activities productive of regular change; an adequate description requires more than listing components.
- Parkkinen et al. (2018), *Evaluating Evidence of Mechanisms in Medicine*, Chapter 6: evaluate the method, its implementation and result stability; assess specific mechanism hypotheses and their crucial features before integrating support into a general mechanistic claim.
- Parkkinen et al. (2018), Chapter 7: combine mechanistic evidence with evidence for the relevant correlation/causal claim; evaluate counteracting mechanisms and whether the proposed mechanism can account for the effect.
- Parkkinen et al. (2018), Chapter 5: identify specific mechanism hypotheses, formulate review questions, search, refine and present relevant evidence.
- Imai, Tingley & Yamamoto (2013): experimental designs for identifying causal mechanisms require explicit assumptions; treatment randomization alone does not automatically identify every mediator/mechanism quantity.
- Keuschnigg & Wolbring (2015): field experiments can estimate effects while leaving proposed social mechanisms unidentified; interventions that manipulate costs/information can help identify pathways, within the studied designs.
- Existing IThink Research 19 and 45: model discrimination, practical identifiability, candidate-set dependence, experiment objective preservation and diagnostic-to-inquiry handoff.

Engineering transfer:
1. Mechanism claims must expose their required component features and their organization.
2. Evidence is mapped to the exact feature it supports, not to an undifferentiated mechanism label.
3. Method quality, implementation fidelity and result stability are separate.
4. A mechanism feature may be directly observed, indirectly inferred, compatible, contradicted or unmeasured.
5. Simulation demonstrates consequences under model assumptions; it does not independently validate those assumptions.
6. Endpoint evidence and feature-level mechanism evidence remain distinct.
7. Counteracting mechanisms and effect adequacy must be represented.
8. Rival mechanisms and unresolved features remain visible.
9. General mechanism claims are bounded by the feature evidence and tested domain.
10. Expert review can qualify the interpretation but cannot silently rewrite evidence records.

The sources motivate these requirements; they do not establish a universal evidence-grading rubric or validate AL-380 implementation.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 79: WRITTEN.
- EXP-293: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact feature-evidence and method-quality receipt schemas require confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-380 verdict supports only the exact mechanism version, required features, evidence, methods, implementation, stability, counterevidence and domain pinned in the audit. It does not establish universal mechanism truth, causal identification beyond the source owner, or transportability to another system.
