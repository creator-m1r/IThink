# AL-AR04-381 — Emergent Property Attribution & Cross-Owner Composition Evidence Integrity Audit

**ID:** AL-AR04-381  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-380  
**Research:** 80  
**Validation plan:** EXP-294  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-381 is a **read-only, cross-owner assurance audit** of claims that a property, pattern, capability, constraint, function or causal organization emerges from the composition and interaction of multiple components or mechanisms.

It does not build composite models, discover emergent patterns, estimate causal emergence, generate interventions, simulate alternative worlds or discover new laws. Those capabilities already have canonical owners. AL-381 audits whether an **emergence claim and its attribution** remain semantically, causally and evidentially warranted when results from those owners are assembled into a single claim and handed to downstream consumers.

The central question is:

> Given an exact claim that a system-level property or behavior emerges from a specified composition of components/mechanisms, can IThink reconstruct the exact component versions, composition, interfaces, scale mappings, isolated baselines, interaction evidence, observation/model pipeline, causal tests and uncertainty that warrant the claim; distinguish a descriptive emergent pattern from a causal or mechanistic explanation; and prevent the claim from being strengthened as it crosses subsystem boundaries?

### 1.1 Why a separate audit is needed

The repository already has substantial capabilities for:
- multilevel causal emergence and cross-scale mechanism validation (AL-167);
- causal emergence, coarse-graining, multiscale intervention correspondence and macro-causal validation (AL-216);
- self-organization, emergent structures, collective dynamics and function discovery (AL-205);
- multiscale equation coupling, closure and cross-scale consistency (AL-203);
- hierarchical multiscale model composition and composite validation (AL-272-47);
- multilevel causal model assembly, mechanism interfaces, feedback and system dynamics (AL-135);
- compositional transfer and analogy validation (AL-168);
- systematic compositional generalization (AL-194);
- feature-level mechanism evidence quality (AL-380);
- cross-formalism causal-query and counterfactual semantic equivalence (AL-378).

These owners perform the substantive modeling, discovery, causal analysis, simulation and validation. Their existence does not itself guarantee that a downstream consumer preserves the exact identity, evidence class, causal strength, assumptions, baseline and scope of an emergent-property claim. AL-381 audits that inter-owner claim boundary. It must not recreate any of the listed engines or their registries.

### 1.2 What counts as an emergence claim

An emergence claim is any scoped proposition that a system-level property or behavior:
- is produced or enabled by the organization/interactions of multiple components;
- is absent, materially different or not identifiable in the relevant isolated-component baselines;
- depends on a specified composition, coupling, feedback, collective arrangement or cross-scale relation;
- is not adequately described as a simple sum or aggregation under the stated operational definition.

The claim may be descriptive, predictive, mechanistic, causal, functional, informational or interventionist. These claim classes are not interchangeable. AL-381 requires the exact class to be declared and checks that evidence does not silently promote one class into another.

An emergent pattern is not automatically a new mechanism, a new law, strong emergence, downward causation, irreducibility, agency or consciousness. Those are distinct claims requiring separate definitions and evidence.

## 2. Canonical ownership and non-duplication

| Canonical owner | Existing responsibility | AL-381 consumes / audits |
|---|---|---|
| AL-135 | Composition of causal mechanisms; interfaces; system dynamics; feedback; multilevel causal assembly | Exact composition model, mechanism links, interface and trajectory receipts |
| AL-165 | Mechanism decomposition, autonomy, modularity and environmental invariance | Versioned mechanism decomposition and autonomy/change reports |
| AL-167 | Multilevel causal emergence and cross-scale mechanism validation | Levels, mappings, coarse-graining, induced macro dynamics, closure, cross-level tests and dossier |
| AL-168 | Causal compositional transfer and analogy validation | Composition candidate, interface compatibility, order sensitivity and transfer scope |
| AL-194 | Systematic compositional generalization and unseen combinations | Composition grammar, holdout combinations and generalization evidence |
| AL-203 | Multiscale equation coupling, closure discovery and cross-scale consistency | Fine/reduced model mapping, closure, balance and discretization receipts |
| AL-205 | Self-organization, emergent structure, collective dynamics and function discovery | Pattern/structure/function candidates, dynamics, baseline and artifact-discrimination receipts |
| AL-216 | Causal emergence, coarse-graining, multiscale intervention and macro-causal validation | Causal-level records, intervention correspondence, causal metrics, scale comparison and lifecycle receipts |
| AL-272-43 | Scientific hypothesis and alternative explanation discovery | Rival mechanisms, explanatory hypotheses and predictions |
| AL-272-44 | Scientific model construction, simulation and mechanism-based reasoning | Model identity, assumptions, simulation and validation records |
| AL-272-47 | Hierarchical multiscale scientific modeling, coupled equations, ports, coupling, emergent behavior and composite validation | Composite manifest, component/port/coupling versions, solver, initialization, validation and applicability records |
| AL-272-60 | Counterfactual worlds and scenario simulation | Scenario, intervention, branch, outcome and comparison references |
| AL-327 / AL-272-38 | Causal query, SCM and causal identification | Exact causal estimands, model/assumption and identification receipts |
| AL-378 | Cross-formalism causal query and counterfactual semantic equivalence | Formal query/estimand/equivalence assurances |
| AL-380 | Feature-level mechanism evidence quality and confirmation integrity | Feature-level evidence warrants and method/implementation/stability assessments |
| AL-050/053/054/074 | Provenance, evidence validation/synthesis, dependence and persistence | Canonical evidence/source lineage, dependence and persistence receipts |
| AL-130 | Trace, replay and forensic provenance | Exact cross-owner event and transformation lineage |
| AL-131/330 | Epistemic diagnosis, revision governance, approval and commit | Governed proposal/revision lifecycle receipts |
| **AL-381** | **Emergent-property claim attribution and cross-owner composition evidence integrity audit** | **Read-only assurance that the emergent claim remains correctly identified, attributed, scoped and evidenced across owners and downstream use** |

### 2.1 AL-381 owns

1. Pinning the exact emergent-property claim, claim class, target phenomenon, system boundary, intended use and claim version.
2. Resolving the exact component, mechanism, subsystem, composition, interface, coupling and scale-mapping versions referenced by the claim.
3. Auditing the isolated-component and partial-composition baselines used to assert that a property is emergent.
4. Checking that the comparison baseline is comparable in system boundary, resources, operating conditions, time horizon, measurement, initialization, solver and external environment.
5. Auditing the distinction between simple aggregation, interaction-dependent organization, collective pattern, emergent behavior and causal emergence.
6. Checking that the claimed property is operationally defined at the system level and is not only a label assigned after observing the result.
7. Auditing the evidence that the property depends on the specified composition rather than a confounder, hidden common cause, external input, selection effect or measurement artifact.
8. Checking whether component ablation, interface perturbation, coupling changes, order changes or other causal tests actually bear on the claimed contribution, where the canonical owners supply such results.
9. Auditing whether cross-level and macro-level intervention claims are mapped to realizable lower-level interventions and vice versa.
10. Checking whether the property survives admissible changes in decomposition, coarse-graining, partition, resolution, scale, initialization, numerical method and measurement pipeline.
11. Preserving alternative explanations: finite-size effects, boundary artifacts, transient patterns, stochastic fluctuations, selection/composition shift, hidden common causes, numerical artifacts, closure error and unmodeled external forcing.
12. Auditing causal attribution across multiple mechanisms, including non-additive interaction, synergy, redundancy, antagonism, compensation and feedback.
13. Checking that evidence supports the exact emergence claim class and does not upgrade description to mechanism, mechanism to causal identification, or a metric to an ontological conclusion.
14. Auditing cross-owner claim identity, transformation lineage, evidence dependence, uncertainty and scope continuity.
15. Producing a deterministic, read-only assurance receipt with unresolved obligations and a bounded claim-strength ceiling.

### 2.2 AL-381 explicitly does NOT own

- emergent-pattern discovery, self-organization detection or collective-behavior simulation;
- composite-system construction, component registries, ports, coupling graphs, solvers or co-simulation orchestration;
- causal discovery, causal graph/SCM construction, causal estimand identification or intervention design;
- causal emergence metrics, effective-information calculations, coarse-graining optimization or scale selection;
- multilevel model fitting, equation coupling, closure discovery, reduced-order modeling or numerical integration;
- mechanism decomposition, mechanism feature confirmation or causal mechanism transfer;
- counterfactual simulation, agent-based modeling or alternative-world execution;
- hypothesis generation, experiment selection, physical intervention or control;
- evidence synthesis, meta-analysis, source-dependence estimation or provenance storage;
- law discovery, belief revision, world-model mutation, autonomous acceptance or scientific approval;
- a second emergence registry, composition graph, causal graph, component registry, evidence store, score database or global emergence-confidence scalar.

## 3. Architectural gap and assurance boundary

AL-167 and AL-216 can construct and assess multilevel causal accounts; AL-205 can identify self-organizing structures and collective dynamics; AL-203 and AL-272-47 can build and validate coupled multiscale models; AL-135 can assemble causal mechanisms. AL-381 does not replace these capabilities.

The remaining assurance problem is **claim attribution across their boundaries**. Consider a downstream statement: “The interaction of components A, B and C produces property P.” The supporting records may actually establish different things:
- a pattern detector identified P in a composite simulation;
- the isolated-component baseline used a different initialization or resource budget;
- a coupling solver introduced an unmeasured delay;
- the macro mapping changed between the causal and simulation models;
- a causal metric was computed under a particular intervention distribution;
- a component model was validated in a different context;
- the mechanism evidence only supports two of P's five crucial features;
- a downstream summary omitted that the result was transient or model-dependent.

Each local owner can be internally correct while the cross-owner claim becomes stronger or semantically different during integration. AL-381 audits the joined claim and its warrants without recalculating the underlying science.

### 3.1 Assurance contract

`E=(C,P,S,B,V,G,I,M,R,X,U,L,O)`

where:
- (C) — exact emergence claim, claim class, version and intended use;
- (P) — operationally defined system-level property or behavior;
- (S) — system boundary, context, population, spatial/temporal scale and horizon;
- (B) — isolated-component, partial-composition and null baselines;
- (V) — component, mechanism, subsystem and composition versions;
- (G) — coupling, interface, organization, feedback and composition structure;
- (I) — intervention, perturbation, ablation and cross-level correspondence records;
- (M) — measurement, model, solver, mapping and analysis pipeline;
- (R) — owner-issued results, predictions, evidence and counterevidence;
- (X) — alternative explanations, confounders, common causes and artifacts;
- (U) — uncertainty, dependence, identifiability and applicability limits;
- (L) — provenance, event/transform lineage, approvals and downstream consumers;
- (O) — canonical owner receipts and lifecycle states.

The assurance receipt is not a new scientific result. It is a read-only projection of whether the exact claim is supported by its owner-issued inputs.

### 3.2 Emergence-claim classes

The audit must distinguish at least:

1. **DESCRIPTIVE_PATTERN_EMERGENCE:** a system-level pattern is observed or generated in the composite system and is not present in the specified isolated baseline.
2. **PREDICTIVE_EMERGENCE:** a model predicts a system-level property from component interactions; this is a model-based prediction, not empirical confirmation.
3. **MECHANISTIC_EMERGENCE:** an organized set of entities and activities is proposed to produce the system-level property, with feature-level evidence.
4. **CAUSAL_EMERGENCE:** a specified formal causal measure or intervention-based criterion changes across a declared scale/coarse-graining comparison.
5. **FUNCTIONAL_EMERGENCE:** a system-level function or capability is attributed to organization/interactions and is assessed under explicit task/environment criteria.
6. **INFORMATIONAL_EMERGENCE:** a specified information-theoretic property is reported under an explicit state space, probability distribution, estimator and normalization.
7. **CROSS_SCALE_CAUSAL_CLAIM:** a causal relationship or effect is asserted between levels, with explicit intervention correspondence and identification assumptions.
8. **STRONG_OR_ONTOLOGICAL_EMERGENCE:** a metaphysical or irreducibility claim; AL-381 cannot certify it from ordinary model or metric evidence and must route it for explicit philosophical/disciplinary review.

A claim may reference more than one class, but each class has separate warrants. “Emergence” without a declared class is not a valid assurance target.

## 4. Core distinctions

- Composition ≠ concatenation.
- Component validity ≠ composite validity.
- A composite pattern ≠ a new physical mechanism.
- Emergent pattern detection ≠ causal explanation.
- Causal explanation ≠ causal identification.
- Causal emergence metric ≠ proof of strong or ontological emergence.
- Descriptive novelty ≠ causal novelty.
- System-level property ≠ sum of component properties, but non-additivity alone does not establish a mechanism.
- Simple aggregation ≠ interaction-dependent organization.
- A pattern absent from isolated components ≠ proof that composition caused it.
- A composite-vs-component comparison is invalid when baselines differ in boundary, resources, initialization, time, context or measurement.
- Component ablation ≠ clean causal attribution when ablation changes many other conditions.
- Interaction effect ≠ synergy unless the estimand and reference/additivity model are specified.
- Synergy ≠ emergence by definition.
- Redundancy ≠ absence of interaction.
- Antagonism and compensation can mask a component's contribution.
- A component's internal validity ≠ correctness of its interface or coupling.
- Compatible ports ≠ compatible dynamics.
- Interface correctness ≠ global system stability.
- Numerical convergence ≠ physical validity.
- Solver stability ≠ model validity.
- Closure adequacy ≠ mechanistic truth.
- A stable aggregate ≠ a Markov-sufficient macrostate.
- Macro-level predictive closure ≠ causal closure.
- Macro-level intervention label ≠ realizable micro-level operation.
- Micro-level intervention correspondence ≠ proof that all macro interventions are realizable.
- Upward influence ≠ downward influence.
- Top-down constraint ≠ a mysterious additional force.
- Part-of relation ≠ causal relation.
- Cross-level correlation ≠ cross-level causal influence.
- Causal influence at a macro level is relative to the chosen state space, intervention set and formalism.
- Effective information or other emergence metrics depend on declared transition model, intervention distribution, state space and normalization.
- A metric optimum ≠ universal optimal level.
- A coarse-graining that improves one metric may lose important mechanistic detail.
- Different admissible partitions can support different conclusions.
- A result that disappears under reasonable mapping alternatives is mapping-sensitive, not robustly established.
- Emergent behavior may be transient, stochastic, path-dependent, context-dependent or regime-specific.
- A stable pattern ≠ a stable causal mechanism.
- A simulation-generated property ≠ an observed real-world property.
- A validated composite model ≠ empirical proof of every predicted emergent property.
- An emergent function claim requires a specified task and performance criterion.
- A system-level label cannot be used to hide unmeasured lower-level processes.
- Shared source data, code, calibration, solver, model assumptions or preprocessing can make apparently separate owner results dependent.
- Different owners ≠ independent evidence.
- UNKNOWN ≠ absent; NOT_TESTED ≠ failed; NOT_IDENTIFIABLE ≠ false; NOT_APPLICABLE ≠ supported.
- Evidence strength cannot be upgraded by cross-owner composition or summary generation.
- No single scalar score may replace the feature-, level-, baseline- and claim-class-specific evidence profile.

## 5. Formal evidence relations

For each claim component (c_i), owner receipt (r_j), baseline (b_k), and alternative (x_m), record a typed relation:

- **DIRECTLY_SUPPORTS**
- **SUPPORTS_WITH_MODEL_ASSUMPTIONS**
- **SUPPORTS_WITH_SCOPE_LIMITS**
- **PREDICTS_ONLY**
- **DESCRIBES_ONLY**
- **COMPATIBLE_BUT_NONDIAGNOSTIC**
- **CHALLENGES**
- **CONTRADICTS**
- **BASELINE_NOT_COMPARABLE**
- **INTERVENTION_MAPPING_UNRESOLVED**
- **ALTERNATIVE_NOT_EXCLUDED**
- **ARTIFACT_NOT_EXCLUDED**
- **DEPENDENCE_UNRESOLVED**
- **NOT_TESTED**
- **NOT_IDENTIFIABLE**
- **UNKNOWN**
- **NOT_APPLICABLE**

Each relation binds exact source/owner, claim, property, system boundary, component/composition versions, evidence ID, method/model/solver version, baseline ID, intervention and distribution, measurement/analysis pipeline, uncertainty, temporal scope, provenance and downstream consumer. A single receipt may support the descriptive claim while remaining insufficient for a causal or mechanistic claim.

## 6. Baseline and comparison contract

An emergence claim cannot be audited without an explicit comparison contract.

### 6.1 Baseline classes

1. **ISOLATED_COMPONENT_BASELINE:** each component/mechanism evaluated separately.
2. **PARTIAL_COMPOSITION_BASELINE:** selected subsets of components or couplings.
3. **NO_INTERACTION_BASELINE:** components present but specified interactions disabled, where meaningful and physically/model-theoretically admissible.
4. **ADDITIVE_NULL_BASELINE:** a declared additive/reference model for a specified property and scale.
5. **SHUFFLED_OR_PERMUTED_BASELINE:** structure/order/assignment altered under a justified null.
6. **BOUNDARY_OR_CONTEXT_CONTROL:** system boundary/environment varied to test boundary-driven artifacts.
7. **INITIALIZATION_CONTROL:** alternate initial conditions and warm-up/transient handling.
8. **NUMERICAL_OR_MEASUREMENT_CONTROL:** alternate solver, resolution, sampling, instrument or pipeline.
9. **RIVAL_COMPOSITION_BASELINE:** an alternative composition or mechanism predicted to generate a similar property.
10. **EXTERNAL_FORCING_BASELINE:** control for exogenous input or shared external cause.

### 6.2 Baseline comparability

Each comparison must pin:
- same or explicitly mapped system boundary and component identities;
- component versions and parameters;
- resource/energy/material/information budgets where relevant;
- initial conditions and warm-up policy;
- external forcing, context, population and environment;
- time horizon, sampling, temporal resolution and stopping conditions;
- spatial scale, state space, units and measurement model;
- solver, integration method, numerical tolerances and coupling schedule;
- preprocessing, normalization, missingness and selection;
- intervention set and distribution where causal metrics are compared;
- uncertainty and excluded observations.

If a material dimension differs and no justified mapping exists, the comparison is **BASELINE_NOT_COMPARABLE**. The audit must not treat a difference in outputs as emergence attributable to composition.

### 6.3 Attribution ladder

The audit preserves a ladder of increasingly strong claims:

1. **PATTERN_PRESENT:** property is recorded in the composite.
2. **BASELINE_DIFFERENCE:** property differs from a comparable baseline.
3. **COMPOSITION_ASSOCIATION:** property co-occurs with the specified composition.
4. **INTERACTION_DEPENDENCE:** property changes when a specified interaction/coupling is altered under a valid design.
5. **CAUSAL_CONTRIBUTION:** an identified intervention/causal analysis supports a contribution from the specified interaction(s).
6. **MECHANISTIC_ATTRIBUTION:** organized component activities and their productive relations are supported as the process producing the property.
7. **CROSS_SCALE_CAUSAL_WARRANT:** the cross-level claim is supported under explicit mapping, intervention correspondence and identification assumptions.
8. **ROBUST_SCOPED_GENERALIZATION:** the claim survives the specified admissible holdouts and remains bounded to the tested applicability envelope.

No step is inferred merely from completion of the previous one. A claim may be valid at a lower level while stronger levels remain UNKNOWN or NOT_IDENTIFIED.

## 7. Algorithms AL381.01–AL381.36

- **AL381.01 Pin emergence claim:** bind immutable audit ID, exact claim ID/version, claim class, target property, intended use and strength.
- **AL381.02 Resolve system boundary:** bind exact system, population, context, environment, spatial/temporal scope and exclusions.
- **AL381.03 Resolve canonical component identities:** consume exact component, mechanism, subsystem and model IDs/versions from owners.
- **AL381.04 Resolve composition manifest:** bind hierarchy, ports, interfaces, coupling links, feedback and component ordering.
- **AL381.05 Resolve cross-scale mapping lineage:** consume micro/meso/macro levels, partitions, coarse-graining functions and scale path.
- **AL381.06 Resolve property operationalization:** ensure the system-level property has an operational definition, unit/state space, measurement or computational rule and temporal scope.
- **AL381.07 Classify emergence claim:** assign one or more declared claim classes and reject untyped generic “emergence” assertions.
- **AL381.08 Resolve isolated and partial baselines:** bind exact baseline model, component subset, interaction state, initialization and evidence.
- **AL381.09 Audit baseline comparability:** compare boundary, resources, initial conditions, context, horizon, measurement, solver, sampling and intervention distribution.
- **AL381.10 Audit aggregation null:** verify the declared additive/aggregation reference is appropriate for the property and estimand; do not assume every system has a meaningful additive null.
- **AL381.11 Audit pattern-versus-mechanism boundary:** distinguish detected pattern, predicted property, proposed mechanism and causally identified explanation.
- **AL381.12 Audit composition dependence:** consume ablation, perturbation, coupling and interaction receipts; check exact target and collateral changes.
- **AL381.13 Audit interaction attribution:** inspect non-additive, synergistic, redundant, antagonistic and compensatory contributions without imposing a universal decomposition.
- **AL381.14 Audit alternative explanations:** consume rival composition, common-cause, external-forcing, selection and boundary hypotheses.
- **AL381.15 Audit artifact discrimination:** consume numerical, solver, discretization, sampling, aliasing, initialization, finite-size and measurement artifact receipts.
- **AL381.16 Audit cross-scale intervention correspondence:** verify macro intervention identity, micro realizability, intervention set, distribution and unresolved ambiguity.
- **AL381.17 Audit upward causal path:** consume bottom-up aggregation/mediation/interaction paths and their causal warrants.
- **AL381.18 Audit downward causal path:** consume top-down constraints/regulation and check that macro intervention labels are not mistaken for an additional causal force.
- **AL381.19 Audit scale-locality:** verify that levels are defined relative to the target phenomenon, mechanism and system boundary, not by a universal layer-cake assumption.
- **AL381.20 Audit coarse-graining sensitivity:** compare admissible partitions/mappings and preserve conclusions that change under alternative mappings.
- **AL381.21 Audit macro closure:** consume AL-167/203 closure and memory/dependence receipts; distinguish predictive closure from causal/mechanistic closure.
- **AL381.22 Audit dynamic and temporal organization:** check delays, feedback, transients, path dependence, stochasticity, regime changes and time-scale separation.
- **AL381.23 Audit composition-interface integrity:** consume AL-135/272-47 interface and coupling contracts; preserve type, unit, direction, time, state and conservation semantics.
- **AL381.24 Audit coupling and numerical integrity:** consume convergence, solver, initialization, stiffness, coupling-error and conservation receipts; do not recompute the solver.
- **AL381.25 Audit causal-emergence metric semantics:** bind formal metric, state space, transition model, intervention distribution, normalization and estimator version.
- **AL381.26 Audit metric sensitivity and interpretation:** verify that metric changes are not promoted to universal causal or ontological claims; preserve alternative metrics and sensitivity.
- **AL381.27 Audit self-organization evidence:** consume AL-205 pattern, collective dynamics and function receipts; distinguish spontaneous organization from externally imposed structure.
- **AL381.28 Audit functional emergence:** bind task, environment, success criterion, resource budget and component-level capability baseline.
- **AL381.29 Audit model-versus-world status:** separate simulated, analytically derived, laboratory-observed, field-observed and inferred properties.
- **AL381.30 Audit evidence quality by feature:** consume AL-380 feature-level warrants for component activities, organization and causal contribution.
- **AL381.31 Audit evidence dependence:** consume canonical source/sample/code/solver/calibration/assumption dependence records; do not create a second dependence graph.
- **AL381.32 Audit holdout and replication scope:** consume independent system realizations, interventions, compositions, contexts and scale holdouts; preserve exact tested scope.
- **AL381.33 Audit claim-strength monotonicity:** compare the original claim with every transformed summary, report and downstream assertion; detect unsupported strengthening.
- **AL381.34 Audit cross-owner conflict and missing receipt:** reconcile exact IDs, versions, definitions, status and timing; missing or incompatible receipts remain UNKNOWN.
- **AL381.35 Audit downstream consumer use:** verify that consumers retain claim class, scope, baseline, uncertainty, alternatives, evidence class and unresolved obligations.
- **AL381.36 Produce deterministic read-only assurance receipt:** report attribution level, claim-class warrants, baseline comparability, cross-owner conflicts, artifacts, scope ceiling and non-mutation proof.

## 8. Invariants INV381-01–INV381-44

1. **INV381-01:** Every audit binds an immutable audit ID and exact emergence claim version.
2. **INV381-02:** Every emergence claim declares its target system-level property and operational definition.
3. **INV381-03:** Every claim declares one or more emergence claim classes; generic untyped emergence is not certifiable.
4. **INV381-04:** System boundary, context, population, spatial/temporal scale and horizon are explicit.
5. **INV381-05:** Component, mechanism, subsystem and composite identities are bound to exact immutable versions.
6. **INV381-06:** Composition manifests preserve component order, interfaces, couplings, feedback and hierarchy where relevant.
7. **INV381-07:** Cross-scale mappings and coarse-graining functions are versioned and reversible where the owner contract requires reversibility.
8. **INV381-08:** A property absent from an isolated baseline is not by itself proof that composition caused it.
9. **INV381-09:** Every baseline comparison pins boundary, resources, initialization, context, horizon and measurement semantics.
10. **INV381-10:** A materially incomparable baseline cannot support an emergence attribution.
11. **INV381-11:** Additive/null baselines are declared and justified; additivity is not assumed universally.
12. **INV381-12:** Pattern detection, predictive emergence, mechanistic emergence and causal emergence remain distinct.
13. **INV381-13:** A simulated property is not silently represented as an observed real-world property.
14. **INV381-14:** A composite pattern is not automatically called a new mechanism or physical law.
15. **INV381-15:** Composition association does not establish interaction dependence.
16. **INV381-16:** Interaction dependence does not establish causal contribution without valid causal/intervention warrants.
17. **INV381-17:** Causal contribution does not establish a complete mechanism without feature-level mechanistic evidence.
18. **INV381-18:** Component ablation or perturbation is bound to the exact target and all material collateral changes.
19. **INV381-19:** Synergy, redundancy, antagonism and compensation require explicit reference models/estimands and are not interchangeable.
20. **INV381-20:** Common causes, external forcing, selection and boundary effects remain explicit alternatives.
21. **INV381-21:** Numerical, solver, initialization, discretization, sampling and measurement artifacts are not treated as physical emergence.
22. **INV381-22:** Cross-level causal claims require explicit mappings and intervention semantics.
23. **INV381-23:** Macro intervention claims require a declared micro-level realization or remain unresolved.
24. **INV381-24:** Upward and downward influence remain distinct, operationalized claims.
25. **INV381-25:** Part-of, aggregates-to, constrains and causal relations remain semantically distinct.
26. **INV381-26:** Levels are local to the target phenomenon and mechanism; no universal hierarchy is imposed.
27. **INV381-27:** Coarse-graining sensitivity and admissible alternative partitions remain visible.
28. **INV381-28:** Predictive closure does not imply causal or mechanistic closure.
29. **INV381-29:** Temporal delays, feedback, transients and path dependence are preserved.
30. **INV381-30:** Component validity does not imply interface, coupling or composite validity.
31. **INV381-31:** Numerical convergence does not establish empirical or physical validity.
32. **INV381-32:** Causal-emergence metrics bind exact state space, transition model, intervention distribution and normalization.
33. **INV381-33:** A metric optimum is not a universal optimal level or ontological proof.
34. **INV381-34:** Self-organization is distinguished from externally imposed organization and from mere pattern appearance.
35. **INV381-35:** Functional emergence binds an explicit task, environment, criterion and component baseline.
36. **INV381-36:** Model-based, simulated, derived, observed and inferred evidence classes remain distinct.
37. **INV381-37:** Feature-level evidence quality is consumed from AL-380 and cannot be upgraded by AL-381.
38. **INV381-38:** Evidence dependence across studies, components, code, solvers and owner receipts remains explicit.
39. **INV381-39:** Different owners or modalities do not imply independent evidence.
40. **INV381-40:** Holdout and replication claims bind exact compositions, interventions, contexts and system realizations.
41. **INV381-41:** Downstream summaries cannot strengthen claim class, causal strength or applicability scope.
42. **INV381-42:** Missing, incompatible or stale owner receipts remain UNKNOWN/INCOMPLETE, not positive evidence.
43. **INV381-43:** Same pinned inputs and owner receipts produce deterministic audit output; AL-381 is read-only.
44. **INV381-44:** A positive verdict is bounded to the exact claim, composition, baseline, mappings, evidence and applicability envelope; it is not universal proof of emergence.

## 9. Ten transient read-only projections

1. **EmergenceClaimIdentityProjection** — exact claim, claim class, property definition, target phenomenon, scope and intended use.
2. **CompositionManifestProjection** — component/mechanism identities, versions, hierarchy, interfaces, couplings and feedback.
3. **CrossScaleMappingProjection** — levels, partitions, mappings, coarse-graining path, state spaces and scale semantics.
4. **BaselineComparabilityProjection** — isolated/partial/null baselines and comparability dimensions.
5. **EmergenceAttributionLadderProjection** — pattern, baseline difference, composition association, interaction dependence, causal contribution and mechanistic attribution.
6. **InteractionAndAlternativeProjection** — synergy/redundancy/antagonism/compensation, common causes, external forcing and rival compositions.
7. **ArtifactAndNumericalIntegrityProjection** — solver, initialization, discretization, sampling, measurement, closure and finite-size artifact receipts.
8. **CrossLevelInterventionProjection** — upward/downward paths, macro/micro intervention correspondence and causal metric semantics.
9. **EvidenceLineageAndScopeProjection** — owner receipts, evidence quality, dependence, holdouts, versions, uncertainty and downstream consumers.
10. **EmergenceClaimAssuranceVerdictProjection** — bounded verdict, unresolved obligations, claim-strength ceiling and non-mutation proof.

All projections are request-scoped, transient and read-only. They do not form a new emergence registry, evidence graph, model registry or persistent score store.

## 10. Verdict vocabulary

- **DESCRIPTIVE_PATTERN_SUPPORTED** — pattern is recorded in the pinned composite system; no stronger attribution implied.
- **PREDICTIVE_EMERGENCE_SUPPORTED_WITH_ASSUMPTIONS** — model predicts the property under declared assumptions.
- **BASELINE_DIFFERENCE_SUPPORTED** — property differs from a comparable isolated/partial/null baseline.
- **COMPOSITION_ASSOCIATION_ONLY** — property co-occurs with the composition; causal dependence not established.
- **INTERACTION_DEPENDENCE_SUPPORTED** — owner-issued tests support dependence on specified interaction(s) within scope.
- **CAUSAL_CONTRIBUTION_SUPPORTED_WITHIN_SCOPE** — identified causal evidence supports a contribution under declared assumptions.
- **MECHANISTIC_ATTRIBUTION_PARTIAL** — some required mechanism features supported; full organization or contribution unresolved.
- **MECHANISTIC_ATTRIBUTION_SUPPORTED_WITHIN_SCOPE** — crucial features and productive organization are supported for the pinned claim/domain.
- **CROSS_SCALE_CAUSAL_WARRANT_SUPPORTED** — cross-level mapping and intervention semantics support the specified causal claim.
- **FUNCTIONAL_EMERGENCE_SUPPORTED_WITHIN_TASK** — system-level function meets its declared task/environment criterion.
- **INFORMATIONAL_METRIC_SUPPORTED_WITH_DECLARED_SEMANTICS** — specified information metric is correctly bound; no ontological implication.
- **BASELINE_NOT_COMPARABLE** — comparison conditions differ materially or mapping is unsupported.
- **PROPERTY_OPERATIONALIZATION_UNRESOLVED** — target property lacks a stable operational definition.
- **CLAIM_CLASS_UNDECLARED** — generic emergence wording cannot be evaluated.
- **PATTERN_NOT_CAUSAL** — pattern is present, causal attribution is not established.
- **COMPOSITION_DEPENDENCE_UNTESTED** — no valid interaction/coupling test is available.
- **CAUSAL_ATTRIBUTION_UNIDENTIFIED** — causal contribution cannot be identified under current assumptions/data.
- **MECHANISM_FEATURES_INCOMPLETE** — crucial features lack evidence.
- **ALTERNATIVE_EXPLANATION_REMAINS** — one or more rival explanations remain viable.
- **BASELINE_OR_BOUNDARY_ARTIFACT_POSSIBLE** — boundary, resource or initialization differences may explain the result.
- **NUMERICAL_OR_MEASUREMENT_ARTIFACT_POSSIBLE** — solver, discretization, sampling or measurement artifacts remain.
- **COARSE_GRAINING_SENSITIVE** — conclusion changes under admissible mappings/partitions.
- **CROSS_LEVEL_INTERVENTION_UNMAPPED** — macro/micro intervention correspondence is missing or ambiguous.
- **PREDICTIVE_CLOSURE_ONLY** — predictive sufficiency does not establish causal/mechanistic closure.
- **METRIC_SEMANTICS_INCOMPLETE** — state space, intervention distribution, normalization or estimator is missing.
- **MODEL_ONLY_EMERGENCE** — result exists in simulation/model only.
- **DEPENDENCE_UNDERSTATED** — owner evidence shares sources, code, solver or assumptions.
- **DOWNSTREAM_CLAIM_STRENGTHENED** — downstream consumer overstates source warrant.
- **OWNER_VERSION_CONFLICT** — exact claim, model, mapping or evidence versions disagree.
- **UNKNOWN_OR_INCOMPLETE** — critical receipt or field is missing.
- **NOT_APPLICABLE** — predicate does not apply to the pinned claim.

No verdict is a universal emergence score, scientific acceptance decision or permission to act on a physical system.

## 11. Cross-owner protocol

1. AL-135 supplies composed causal models, mechanism interfaces, feedback and system-dynamics records.
2. AL-165 supplies mechanism decomposition, autonomy and environment-specific change/invariance records.
3. AL-167 supplies level definitions, cross-scale mappings, coarse-graining, induced macro dynamics, closure and multilevel causal dossier.
4. AL-168 supplies causal composition/analogy mappings and transfer limitations; AL-194 supplies unseen-combination and compositional-holdout evidence.
5. AL-203 supplies fine/reduced-scale equations, closure, conservation and cross-scale consistency receipts.
6. AL-205 supplies self-organization, emergent structure, collective dynamics and function candidates, plus artifact-discrimination evidence.
7. AL-216 supplies causal-emergence claim lifecycle, intervention correspondence, causal metrics and macro-causal validation.
8. AL-272-44/47 supply model, simulation, composite manifest, port/coupling, solver, initialization, validation and applicability records.
9. AL-272-60 supplies exact scenario/world/intervention branches and simulation/factual outcome distinctions.
10. AL-272-43, AL-327 and AL-272-38 supply rival hypotheses, causal query, SCM, estimand and identification receipts.
11. AL-378 supplies cross-formalism semantic equivalence where claims or counterfactuals are compared.
12. AL-380 supplies feature-level mechanism evidence and method/implementation/stability warrants.
13. AL-050/053/054/074 and AL-130 supply provenance, evidence dependence, persistence and deterministic trace/replay.
14. AL-131/330 govern epistemic revision and approval; AL-381 only reports assurance and does not change claim status.

A receipt must bind stable owner, claim, component, composition, mapping, evidence, baseline, model, method, version, time, context, assumptions, uncertainty, dependency and lifecycle identifiers. Missing fields are not reconstructed from prose. If owners use incompatible definitions or scopes, the audit reports the conflict instead of choosing one silently.

## 12. Failure handling and resource bounds

- Pattern detected in a simulation only → MODEL_ONLY_EMERGENCE.
- Composite property differs from component baseline but resource budgets differ → BASELINE_NOT_COMPARABLE.
- Property appears only after coupling, but no perturbation/ablation test exists → COMPOSITION_ASSOCIATION_ONLY or COMPOSITION_DEPENDENCE_UNTESTED.
- Ablation changes multiple components or operating conditions → causal attribution unresolved.
- Macro variable predicts outcome but no macro intervention correspondence exists → CROSS_LEVEL_INTERVENTION_UNMAPPED.
- Causal emergence metric computed under an undocumented intervention distribution → METRIC_SEMANTICS_INCOMPLETE.
- A macro-level metric improves but the micro/macro state spaces differ incompatibly → comparison blocked.
- A result changes under plausible coarse-graining alternatives → COARSE_GRAINING_SENSITIVE.
- A pattern disappears with improved solver tolerance or finer discretization → NUMERICAL_OR_MEASUREMENT_ARTIFACT_POSSIBLE.
- A collective pattern is externally imposed by boundary forcing → alternative explanation remains; self-organization not established.
- An apparent property follows population composition change → selection/composition alternative remains.
- A mechanism explains only part of the system-level property → partial mechanistic attribution.
- Different owners report different composition or mapping versions → OWNER_VERSION_CONFLICT.
- Shared code/data/solver or assumptions are counted as independent confirmation → DEPENDENCE_UNDERSTATED.
- A summary converts “model predicts” into “system exhibits” → DOWNSTREAM_CLAIM_STRENGTHENED.
- Resource exhaustion or missing owner data → UNKNOWN_OR_INCOMPLETE; no positive verdict.
- AL-381 never repairs source records, invents missing mappings, runs interventions, re-simulates models, changes world-model beliefs or authorizes physical actions.

## 13. Research basis and evidence limits

Research 80 draws on:
- Craver/Bechtel and the mechanistic-level literature: levels are defined by component activity and constitutive relevance within a specified mechanism, not by a universal hierarchy of nature.
- Wimsatt's organizational account: organization distinguishes mechanism-like wholes from simple aggregates; the whole's behavior can depend on arrangement, interaction and context.
- Glennan (2023): emergent phenomena can require mechanistic explanations; dependence, autonomy, novelty and holism are to be explained through mechanisms rather than treated as self-explanatory labels.
- Hoel, Albantakis & Tononi (2013) and later causal-emergence literature: causal-emergence measures are formal, model-relative and dependent on the state space, transition model and intervention distribution.
- Yuan et al. (2024): survey of quantitative causal-emergence theories, metrics and identification challenges.
- Rischel & Weichwald (2021): compositional abstraction error; locally valid abstraction transformations can accumulate errors under composition.
- AL-167 and AL-216's existing source bases: cross-scale causal mappings, coarse-graining sensitivity, macro intervention correspondence, causal metrics and holdout validation.
- AL-203/272-47: scale coupling, closure, numerical coupling, conservation and composite model validation.

Engineering transfer:
1. Every emergence claim is typed and operationalized.
2. A baseline comparison is part of the claim, not an informal supporting illustration.
3. Attribution proceeds in explicit steps from pattern to baseline difference to composition dependence to causal/mechanistic warrant.
4. Cross-owner composition cannot strengthen evidence or erase assumptions.
5. Model, simulation, numerical, measurement and world-observation claims remain separate.
6. Cross-scale causal claims preserve mapping and intervention semantics.
7. Metric outputs are interpreted only under their declared formal semantics.
8. Alternative explanations and artifact hypotheses remain visible.
9. Claim identity and exact versions survive all downstream transformations.
10. The audit is read-only; substantive validation remains with canonical owners.

The literature motivates the assurance requirements; it does not prove that AL-381 is implemented, that any particular IThink emergence claim is true, or that one theory of emergence is universally accepted.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 80: WRITTEN.
- EXP-294: 84 scenarios documented, NOT_STARTED.
- Canonical owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact cross-owner receipt fields and schemas require verification.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-381 verdict is limited to the exact claim class, property, system boundary, component/composition versions, baselines, mappings, owner receipts, evidence and applicability envelope pinned in the audit. It does not prove universal emergence, ontological irreducibility, consciousness, new physical laws or permission for physical intervention.
