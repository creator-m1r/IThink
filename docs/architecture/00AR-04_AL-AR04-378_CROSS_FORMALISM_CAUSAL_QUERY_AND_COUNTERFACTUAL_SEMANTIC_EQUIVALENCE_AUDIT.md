# AL-AR04-378 — Cross-Formalism Causal Query & Counterfactual Semantic Equivalence Audit

**ID:** AL-AR04-378  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-377  
**Research:** 77  
**Validation plan:** EXP-291  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-378 is a read-only cross-owner assurance audit for claims that causal queries, intervention semantics, estimands, counterfactual outcomes or model results produced under different causal formalisms are equivalent, comparable, convertible or safely composable.

IThink already has canonical owners for causal discovery, causal identifiability, potential outcomes, structural causal models, counterfactual simulation, multiscale interventions, causal transportability, mechanism transfer and scientific inquiry. AL-378 does not create another causal inference engine, counterfactual simulator, model converter or identifiability solver. It audits the semantic contract between existing owners.

The core risk is subtle: two components can use the same words—"intervention", "treatment", "counterfactual", "effect", "same model", "same outcome"—while denoting different mathematical objects. They can agree on observed data and still imply different individual counterfactuals, different joint counterfactual distributions, or different intervention semantics. A numerical output may be internally correct under its originating formalism but invalid when interpreted as the output of another formalism.

The audit asks whether a cross-owner handoff preserves:
- the exact causal question and target estimand;
- unit, population, context and factual-background identity;
- treatment/intervention definition and realization;
- outcome definition, measurement and time horizon;
- formalism and model semantics;
- identification assumptions and status;
- cross-world/exogenous-variable assumptions;
- uncertainty and partial-identification bounds;
- the level of equivalence actually established;
- provenance and the epistemic status of simulated versus observed outcomes.

### Central question

When two IThink owners provide results for what appears to be the same causal or counterfactual question, can IThink prove that the results refer to the same mathematical query and that any conversion or comparison is licensed by explicit assumptions and an adequate equivalence relation?

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-378 relationship |
|---|---|---|
| AL-AR04-327 | Causal world model, mechanism discovery, CausalQuestion, estimand, equivalence classes, identification and counterfactual governance | Supplies canonical causal-query and model-governance artifacts |
| AL-AR04-272-38 | Causal reasoning, SCM, causal graph semantics, identifiability, confounding, interventions and counterfactual query | Supplies causal query and SCM reasoning outputs |
| AL-AR04-272-60 | Counterfactual reasoning, alternative worlds and scenario simulation | Supplies scenario/world branches and simulation outputs |
| AL-AR04-214 | Parameterized-world counterfactual simulation and intervention validation | Supplies baseline, intervention and counterfactual simulation receipts |
| AL-AR04-213 | Causal-effect transportability, selection diagrams, target population and data fusion | Supplies source-target estimand and transportability receipts |
| AL-AR04-249 | Causal mechanism transfer and cross-domain governance | Supplies mechanism-transfer and applicability receipts |
| AL-AR04-216 | Causal emergence, multiscale interventions and macro/micro causal validation | Supplies cross-scale mapping and intervention correspondence |
| AL-AR04-202 | Governing-equation discovery, symbolic model synthesis and identifiability | Supplies equation/model semantics and identifiability diagnostics |
| AL-AR04-135 | Multilevel causal reasoning and mechanism interaction | Supplies composite mechanism and scale semantics |
| AL-AR04-144 | Causal model of internal computation and decision provenance | Supplies execution SCM, intervention and counterfactual provenance |
| AL-AR04-145 | Causal fault diagnosis, contribution analysis and governed repair | Supplies causal diagnostic and fault attribution claims |
| AL-AR04-137 | Scientific hypothesis testing, experimental design and theory revision | Supplies scientific estimands, protocol and evidence |
| AL-AR04-377 | Prediction-error attribution and world-model revision evidence integrity | Supplies discrepancy-to-revision causal warrant |
| AL-AR04-149/207 | Event identity, temporal ontology and temporal reasoning | Supplies canonical time/event semantics |
| AL-AR04-130 and AL-AR04-050/054/074 | Trace, provenance, evidence dependence and canonical persistence | Supply immutable evidence lineage and owner receipts |
| **AL-378** | **Cross-formalism causal-query and counterfactual semantic equivalence audit** | **Audits query identity, semantic mappings, equivalence level and safe cross-owner interpretation** |

### AL-378 owns

1. A read-only audit contract for cross-owner causal-query and counterfactual-result handoffs.
2. Exact causal-query/estimand identity and semantic comparability.
3. Typed distinction between observational, interventional, potential-outcome, structural-counterfactual, profile-counterfactual, scenario-simulation and cross-domain transported queries.
4. Audit of intervention/treatment mapping, including versions, intensity, adherence, implementation and off-target effects.
5. Audit of outcome mapping, unit/population, time horizon, measurement, scale and aggregation.
6. Audit of formalism-specific assumptions and non-equivalence conditions.
7. Audit of the exact equivalence level claimed: query, estimand, intervention distribution, marginal outcome distribution, joint/cross-outcome distribution or unit-level counterfactual.
8. Audit of exogenous/background-context and cross-world coupling assumptions where individual or joint counterfactuals are compared.
9. Audit of identification status propagation, including point, set/partial, sensitivity-only, model-conditional and non-identification.
10. Audit of conversion receipts, proof references, uncertainty transformation and provenance continuity.
11. Audit of multi-scale and cross-domain causal result composition.
12. Deterministic read-only verdict that rejects unsupported semantic substitution while retaining compatible but non-equivalent results side by side.

### AL-378 explicitly does NOT own

- causal graph discovery, structural causal model construction or latent confounder discovery;
- causal estimand generation or identification solving;
- potential-outcome estimation, SCM evaluation or counterfactual simulation;
- transportability formula derivation or causal effect estimation;
- multiscale causal emergence or intervention correspondence computation;
- intervention design, authorization, dispatch or physical execution;
- causal model conversion, parameter fitting or model reconciliation;
- a new causal query registry, counterfactual store, equivalence engine, proof engine or causal ontology;
- an aggregate causal correctness score.

## 3. Architectural gap and boundary

AL-327 already requires exact causal questions and estimands, candidate graph/equivalence sets, explicit assumptions and identification status. AL-272-38 owns causal reasoning and identifiability. AL-272-60 explicitly warns that structural causal models and potential-outcome models must not be silently merged. AL-214 owns parameterized-world simulation and counterfactual evidence. AL-213 handles transportability of causal effects; AL-249 governs mechanism transfer; AL-216 checks micro/macro intervention correspondence; AL-202 handles equation-model identifiability.

The remaining seam is not another identification method. It is the assurance that when outputs cross owner or formalism boundaries, the receiver does not silently reinterpret one causal object as another. Examples include:
- an average treatment effect being treated as an individual counterfactual;
- a single-outcome marginal distribution being treated as a joint distribution across mutually exclusive interventions;
- a structural do-intervention being assumed equivalent to an assignment/treatment strategy without a valid mapping;
- the same treatment label hiding different treatment versions or adherence regimes;
- a macro-level intervention being treated as an executable micro-level intervention without a realizability correspondence;
- a source-domain counterfactual being transferred to a target domain using only ordinary effect transportability;
- a simulated alternative-world outcome being described as observed evidence;
- a numerical agreement between two model outputs being treated as proof of semantic equivalence.

AL-378 audits those handoffs and their equivalence claims. It does not derive the missing equivalence.

`SafeCrossFormalismUse = QueryIdentity AND EstimandIdentityOrExplicitMapping AND InterventionSemanticsCompatible AND OutcomeSemanticsCompatible AND ContextAndTimeCompatible AND AssumptionsDeclared AND IdentificationStatusPreserved AND EquivalenceLevelSufficient AND UncertaintyPreserved AND ProvenanceClosed`

If a predicate fails, the results may remain separately reportable, but their substitution, pooling or joint interpretation is blocked or qualified.

## 4. Core semantic distinctions

- Same natural-language question ≠ same formal causal query.
- Same variable name ≠ same variable semantics.
- Same observed distribution ≠ same causal model.
- Observational equivalence ≠ interventional equivalence.
- Interventional equivalence ≠ individual counterfactual equivalence.
- Same marginal potential-outcome distribution ≠ same joint distribution of potential outcomes.
- Same single-outcome distribution ≠ same cross-world coupling.
- ATE ≠ CATE ≠ individual treatment effect.
- Population effect ≠ unit-level counterfactual.
- Treatment assignment ≠ treatment receipt ≠ treatment adherence.
- Intervention label ≠ intervention mechanism.
- Structural do-intervention ≠ randomized assignment unless mapping assumptions support it.
- A treatment version ≠ another version merely because both share a category label.
- Consistency assumption ≠ empirical proof that treatment versions are interchangeable.
- Positivity/overlap ≠ exchangeability.
- Exchangeability ≠ no measurement error.
- Identifiability ≠ estimator consistency.
- Estimator consistency ≠ finite-sample accuracy.
- Point identification ≠ narrow uncertainty interval.
- Partial identification ≠ point estimate with a wide confidence interval.
- Sensitivity analysis ≠ identification.
- Model-conditional counterfactual ≠ assumption-free fact.
- Counterfactual ≠ forecast.
- Simulated result ≠ observed outcome.
- A factual trajectory ≠ a counterfactual trajectory.
- Same baseline label ≠ same factual background assignment.
- Cross-world assumption ≠ observed joint evidence.
- Counterfactual transportability ≠ ordinary causal-effect transportability.
- Mechanism transfer ≠ estimand transportability.
- Macro intervention ≠ executable micro intervention without a validated mapping.
- Numerical equality for one dataset ≠ semantic equivalence.
- One equivalence relation does not imply a stronger equivalence relation.
- A conversion that preserves predictions on observed data may fail to preserve counterfactual claims.
- Failure to establish equivalence ≠ proof that the models are incompatible.
- UNKNOWN equivalence ≠ equivalent.
- A positive audit is limited to the exact query, models, assumptions, domains and equivalence level.

## 5. Formal model

A cross-owner causal comparison is:

`X=(Q_1,Q_2,M_1,M_2,I_1,I_2,Y_1,Y_2,B_1,B_2,A_1,A_2,E,T,L)`

where:
- (Q_i) — formal causal query and estimand;
- (M_i) — model and formalism, including version;
- (I_i) — intervention/treatment semantics and implementation;
- (Y_i) — outcome variable, measurement and aggregation semantics;
- (B_i) — factual/background assignment, unit/population and context;
- (A_i) — declared assumptions and identification conditions;
- (E) — claimed equivalence relation and its proof/evidence;
- (T) — time, horizon, event and domain scope;
- (L) — owner lineage, provenance, uncertainty and lifecycle.

### 5.1 Query identity

A normalized query identity is not a text hash. It includes:
- target population/system and unit of analysis;
- intervention/treatment strategy and comparator;
- outcome definition and measurement;
- contrast or functional of interest;
- time origin, horizon and event semantics;
- context/domain and selection regime;
- estimand class and aggregation;
- causal formalism and model scope;
- conditioning/factual evidence and background assignment;
- assumptions and identification target.

A semantic mapping may relate differently encoded queries, but must be explicit, versioned and reviewable. Missing fields remain UNKNOWN.

### 5.2 Equivalence levels

The audit must distinguish at least:
1. **QUERY_EQUIVALENCE** — same causal question and target estimand after an explicit semantic mapping.
2. **OBSERVATIONAL_DISTRIBUTION_EQUIVALENCE** — same observational distribution under the declared variable mapping.
3. **INTERVENTIONAL_DISTRIBUTION_EQUIVALENCE** — same distribution under the specified intervention family.
4. **SINGLE_OUTCOME_MARGINAL_EQUIVALENCE** — same marginal distribution for each separately queried outcome.
5. **JOINT_CROSS_OUTCOME_EQUIVALENCE** — same joint distribution across multiple potential outcomes/interventions.
6. **UNIT_LEVEL_COUNTERFACTUAL_EQUIVALENCE** — same unit-specific counterfactual outcome under matched factual background and assumptions.
7. **TRAJECTORY_EQUIVALENCE** — same time-indexed outcome trajectory under matched dynamics, initial state and intervention.
8. **TRANSPORTED_QUERY_EQUIVALENCE** — same target query after a valid source-to-target mapping under explicit transport assumptions.
9. **SCALE_MAPPING_EQUIVALENCE** — macro/micro query mapping preserves the declared intervention and outcome criterion.

These are not a simple universal ranking. The relevant level depends on the claim. A proof of marginal equivalence cannot be promoted to joint or unit-level equivalence.

### 5.3 Identification and comparison status

Preserve owner-issued states, including:
- POINT_IDENTIFIED;
- SET_IDENTIFIED / PARTIALLY_IDENTIFIED;
- SENSITIVITY_ONLY;
- MODEL_CONDITIONAL;
- NOT_IDENTIFIED_FROM_MODEL;
- NOT_IDENTIFIED_FROM_AVAILABLE_DATA;
- NOT_TRANSPORTABLE_UNDER_ASSUMPTIONS;
- UNKNOWN / INCOMPLETE.

Do not normalize them to a scalar confidence or Boolean. Two outputs with different identification statuses cannot be silently averaged or pooled.

## 6. Cross-formalism claim classes

1. **CAUSAL_QUERY_SAME_CLAIM** — two owners claim to answer the same causal query.
2. **ESTIMAND_MAPPING_CLAIM** — a semantic mapping preserves the target estimand.
3. **INTERVENTION_MAPPING_CLAIM** — two intervention specifications denote the same causal operation.
4. **TREATMENT_VERSION_COMPATIBILITY_CLAIM** — treatment versions are interchangeable for the declared estimand.
5. **OUTCOME_MAPPING_CLAIM** — outcome variables and measurement scales correspond.
6. **OBSERVATIONAL_EQUIVALENCE_CLAIM** — models imply the same observational distribution.
7. **INTERVENTIONAL_EQUIVALENCE_CLAIM** — models imply the same interventional distribution for a declared intervention set.
8. **MARGINAL_COUNTERFACTUAL_EQUIVALENCE_CLAIM** — marginal counterfactual distributions agree.
9. **JOINT_COUNTERFACTUAL_EQUIVALENCE_CLAIM** — joint/cross-world counterfactual distributions agree.
10. **UNIT_COUNTERFACTUAL_EQUIVALENCE_CLAIM** — individual counterfactuals agree under matched factual context.
11. **FORMALISM_CONVERSION_CLAIM** — a result is converted between SCM, potential outcomes or another model formalism.
12. **CROSS_DOMAIN_COUNTERFACTUAL_CLAIM** — counterfactual result is transported across populations/environments.
13. **CROSS_SCALE_CAUSAL_CLAIM** — macro and micro causal queries are compared or composed.
14. **SIMULATION_INTERPRETATION_CLAIM** — simulated result is correctly labelled and interpreted.
15. **COMPOSITE_CAUSAL_RESULT_CLAIM** — outputs from multiple owners are pooled, chained or jointly interpreted.

## 7. Algorithms AL378.01–AL378.36

- **AL378.01 Pin comparison request:** bind exact comparison ID, claim, purpose and requested semantic strength.
- **AL378.02 Resolve owner artifacts:** retrieve exact canonical IDs, versions, hashes and lifecycle states from each owner.
- **AL378.03 Normalize causal question:** read owner-issued query fields; do not infer missing semantics from prose.
- **AL378.04 Audit estimand identity:** compare population, intervention, comparator, outcome, contrast, horizon and aggregation.
- **AL378.05 Audit unit/population semantics:** distinguish individual, cluster, population, system and repeated-measures units.
- **AL378.06 Audit variable mapping:** compare construct, operationalization, type, units, measurement and missingness.
- **AL378.07 Audit intervention semantics:** compare do-operation, assignment, treatment receipt, treatment strategy and implementation.
- **AL378.08 Audit treatment versions:** inspect dose/intensity, timing, adherence, co-interventions, implementation and consistency assumptions.
- **AL378.09 Audit off-target effects:** consume intervention-fidelity and off-target receipts; do not infer perfect isolation.
- **AL378.10 Audit comparator and baseline:** bind exact factual assignment, control strategy, initial state and baseline model.
- **AL378.11 Audit temporal semantics:** compare time zero, event order, horizon, dynamic regime, censoring and trajectory sampling.
- **AL378.12 Audit context/background mapping:** compare exogenous context, unit facts, conditioning events and selection mechanism.
- **AL378.13 Audit formalism identity:** classify SCM, potential outcomes, structural equation/dynamical, simulation or hybrid formalism and version.
- **AL378.14 Audit model compatibility:** consume owner-issued graph/equation/structural mapping and declared compatibility proof.
- **AL378.15 Audit observational equivalence scope:** verify whether only observed distributions or stronger claims are supported.
- **AL378.16 Audit interventional equivalence scope:** verify the exact intervention family and distributional claims compared.
- **AL378.17 Audit potential-outcome semantics:** distinguish marginal potential-outcome distributions from cross-world joint distributions.
- **AL378.18 Audit structural counterfactual semantics:** inspect abduction, action and prediction stages, exogenous-variable model and factual evidence.
- **AL378.19 Audit cross-world coupling:** inspect assumptions linking potential outcomes under mutually exclusive interventions.
- **AL378.20 Audit unit-level counterfactual claim:** verify that population-level identification is not promoted to individual attribution.
- **AL378.21 Audit identification status:** preserve point/set/sensitivity/model-conditional/non-identification states from each owner.
- **AL378.22 Audit assumption compatibility:** compare consistency, exchangeability, positivity, causal sufficiency, faithfulness, measurement and temporal assumptions.
- **AL378.23 Audit confounding/selection scope:** inspect hidden confounder, collider, selection and conditioning assumptions without re-estimating them.
- **AL378.24 Audit uncertainty mapping:** verify that intervals, bounds, distributions and sensitivity parameters survive formalism conversion.
- **AL378.25 Audit cross-domain mapping:** consume AL-213/249 transportability receipts and reject effect transport as a substitute for counterfactual transport.
- **AL378.26 Audit cross-scale mapping:** consume AL-216 intervention correspondence and verify realizability, constraints and estimand alignment.
- **AL378.27 Audit simulation/fact distinction:** verify simulated, predicted, observed, intervened and reconstructed results remain distinct.
- **AL378.28 Audit trajectory equivalence:** compare dynamics, initial state, time grid, event semantics and numerical solver scope.
- **AL378.29 Audit numerical coincidence claims:** prevent one dataset/parameter setting from being used as proof of general semantic equivalence.
- **AL378.30 Audit conversion direction:** verify whether mapping is one-way, invertible, partial or undefined; preserve information loss.
- **AL378.31 Audit composition of owner outputs:** verify joint premises, dependency, duplicate evidence and incompatible assumptions.
- **AL378.32 Audit downstream interpretation:** check that consumers do not strengthen equivalence, identification or factual status.
- **AL378.33 Audit unresolved semantic conflicts:** preserve alternative mappings and non-equivalent outputs rather than silently selecting one.
- **AL378.34 Audit counterexample/negative evidence:** consume owner-issued counterexamples, boundary cases and failed mapping evidence.
- **AL378.35 Reconcile cross-owner lineage:** verify versions, assumptions, query IDs, intervention IDs, outcome definitions and lifecycle receipts.
- **AL378.36 Produce deterministic read-only audit receipt:** pin exact query mappings, equivalence level, limitations, owner receipts and non-mutation proof.

## 8. Invariants INV378-01–INV378-44

1. **INV378-01:** Every comparison is bound to an immutable comparison ID and exact claim wording.
2. **INV378-02:** Every causal result has an exact owner-issued query ID and version.
3. **INV378-03:** Natural-language similarity is not accepted as proof of query identity.
4. **INV378-04:** Target population/system and unit of analysis are explicit.
5. **INV378-05:** Intervention, comparator, outcome, contrast and horizon define the estimand and cannot be omitted silently.
6. **INV378-06:** Variable names do not establish semantic or measurement equivalence.
7. **INV378-07:** Units, operationalization, scale and measurement process are explicit.
8. **INV378-08:** Treatment assignment, receipt, adherence and intervention mechanism remain distinct.
9. **INV378-09:** Treatment versions are not merged without an explicit consistency/versions argument.
10. **INV378-10:** Off-target intervention effects and imperfect fidelity remain visible.
11. **INV378-11:** Factual baseline, initial state and background assignment are version-pinned.
12. **INV378-12:** Time zero, horizon, event time and trajectory semantics are comparable or explicitly mapped.
13. **INV378-13:** Formalism and model version accompany every counterfactual output.
14. **INV378-14:** Observational equivalence does not imply interventional equivalence.
15. **INV378-15:** Interventional equivalence does not automatically imply unit-level counterfactual equivalence.
16. **INV378-16:** Marginal potential-outcome equivalence does not imply joint cross-outcome equivalence.
17. **INV378-17:** Joint cross-outcome equivalence is never inferred from separate marginal distributions alone.
18. **INV378-18:** A population estimand is not promoted to an individual counterfactual claim.
19. **INV378-19:** Cross-world coupling assumptions are explicit where joint/unit counterfactuals require them.
20. **INV378-20:** SCM and potential-outcome outputs are not silently converted or equated.
21. **INV378-21:** Any formalism mapping identifies direction, domain, assumptions and information loss.
22. **INV378-22:** A mapping valid for one estimand is not generalized to all estimands.
23. **INV378-23:** Identification status remains distinct from estimator precision or model fit.
24. **INV378-24:** Point identification, partial identification, sensitivity-only and non-identification are preserved as separate statuses.
25. **INV378-25:** Unknown assumptions remain UNKNOWN and cannot be filled by default.
26. **INV378-26:** Consistency, exchangeability, positivity and measurement validity are separate assumptions.
27. **INV378-27:** Absence of detected confounding is not proof of no unmeasured confounding.
28. **INV378-28:** A counterfactual result remains model/assumption-conditional unless its warrant supports a stronger claim.
29. **INV378-29:** Simulated counterfactual outcomes are never labelled observed facts.
30. **INV378-30:** A forecast of a future factual outcome is not automatically a counterfactual.
31. **INV378-31:** Ordinary causal-effect transportability does not imply counterfactual transportability.
32. **INV378-32:** Mechanism transfer does not by itself establish target-estimand transport.
33. **INV378-33:** Macro intervention is not treated as a realizable micro intervention without an owner-issued correspondence.
34. **INV378-34:** Cross-scale comparisons use matched estimands, horizons and intervention semantics.
35. **INV378-35:** Numerical agreement on a finite sample does not prove semantic equivalence.
36. **INV378-36:** A positive result is limited to the exact equivalence relation and scope tested.
37. **INV378-37:** A failed equivalence proof does not automatically prove model incompatibility.
38. **INV378-38:** Non-equivalent outputs may coexist and must not be silently averaged or pooled.
39. **INV378-39:** Uncertainty, partial-identification bounds and sensitivity parameters survive mappings.
40. **INV378-40:** Downstream consumers cannot strengthen the source owner's claim or epistemic status.
41. **INV378-41:** Conflicting owner receipts remain visible and version-pinned.
42. **INV378-42:** Identical pinned inputs and rules yield deterministic audit classification.
43. **INV378-43:** AL-378 is read-only and does not infer, estimate, convert, simulate or authorize causal results.
44. **INV378-44:** A positive AL-378 verdict warrants only the exact bounded semantic comparison; it does not prove universal causal truth.

## 9. Ten transient read-only projections

1. **CausalQueryIdentityProjection** — exact query IDs, estimands, target units/populations, context and horizons.
2. **InterventionSemanticProjection** — intervention/treatment definitions, versions, adherence, implementation and off-target effects.
3. **OutcomeMeasurementEquivalenceProjection** — variable mapping, units, scales, measurement and missingness semantics.
4. **FormalismAndModelBindingProjection** — formalism, model versions, graph/equation/simulation semantics and mapping direction.
5. **EquivalenceLevelProjection** — exact equivalence relation claimed and evidence supporting only that level.
6. **IdentificationAssumptionProjection** — owner-issued identification status, assumptions, confounding, positivity and selection.
7. **CounterfactualBackgroundAndCouplingProjection** — factual assignment, exogenous context, cross-world assumptions and unit-level scope.
8. **TransportAndScaleMappingProjection** — source-target and micro-macro mappings, intervention correspondence and domain limits.
9. **UncertaintyAndProvenanceProjection** — bounds, sensitivity, uncertainty, lineage, source/evaluator and version pins.
10. **CrossFormalismSemanticVerdictProjection** — compatibility, non-equivalence, unresolved mapping, downstream restrictions and non-mutation proof.

All projections are request-scoped, transient and read-only. They do not form a second causal model, query registry, equivalence store, proof engine or counterfactual database.

## 10. Verdict vocabulary

- **QUERY_EQUIVALENCE_SUPPORTED** — exact causal query/estimand identity is supported under the declared mapping.
- **QUERY_SEMANTICS_MISMATCH** — query or estimand differs in a material field.
- **INTERVENTION_SEMANTICS_MISMATCH** — treatment/intervention operations are not equivalent.
- **TREATMENT_VERSION_UNRESOLVED** — treatment versions or adherence differ without a sufficient mapping.
- **OUTCOME_SEMANTICS_MISMATCH** — outcome/measurement variables do not correspond.
- **TEMPORAL_SCOPE_MISMATCH** — time zero, horizon or trajectory semantics differ.
- **FORMALISM_MAPPING_MISSING** — no explicit conversion/mapping receipt exists.
- **OBSERVATIONAL_ONLY_EQUIVALENCE** — evidence supports only observational distribution equivalence.
- **INTERVENTIONAL_EQUIVALENCE_SUPPORTED** — specified interventional distributions agree within declared scope.
- **MARGINAL_ONLY_EQUIVALENCE** — only separate marginal counterfactual distributions are supported.
- **JOINT_COUNTERFACTUAL_EQUIVALENCE_UNSUPPORTED** — joint/cross-world equivalence lacks a warrant.
- **UNIT_COUNTERFACTUAL_NOT_IDENTIFIED** — individual counterfactual claim exceeds identification evidence.
- **IDENTIFICATION_STATUS_CONFLICT** — owners supply incompatible identification statuses.
- **ASSUMPTION_SET_INCOMPATIBLE** — assumptions differ in a way that blocks comparison.
- **CROSS_WORLD_ASSUMPTION_UNSUPPORTED** — required coupling/background assumptions are absent or unverified.
- **COUNTERFACTUAL_TRANSPORT_NOT_ESTABLISHED** — ordinary effect transport evidence is insufficient for counterfactual transport.
- **CROSS_SCALE_MAPPING_UNVERIFIED** — macro/micro intervention correspondence is missing or incomplete.
- **SIMULATION_MISREPRESENTED_AS_OBSERVATION** — simulated output is presented as an observed fact.
- **UNCERTAINTY_MAPPING_LOSS** — bounds, uncertainty or sensitivity information was lost.
- **NUMERICAL_COINCIDENCE_OVERCLAIMED** — finite-sample agreement is promoted to semantic equivalence.
- **DOWNSTREAM_CLAIM_STRENGTHENED** — consumer claim exceeds source warrant.
- **NON_EQUIVALENCE_PRESERVED** — results are distinct and must remain separately represented.
- **PARTIAL_MAPPING** — only a subset of query/model semantics is mapped.
- **UNKNOWN_NOT_ASSESSED** — available evidence cannot support classification.
- **NOT_APPLICABLE** — predicate does not apply to the pinned comparison.

No scalar score may conceal a failed mandatory semantic predicate.

## 11. Cross-owner protocol

1. AL-327 supplies CausalQuestion, target estimand, candidate models, equivalence sets, assumptions and identification status.
2. AL-272-38 supplies causal graph/SCM semantics, query, intervention and identifiability receipts.
3. AL-272-60 supplies alternative-world branches, model bindings, scenario outputs and simulation epistemic labels.
4. AL-214 supplies parameterized-world baseline, intervention and counterfactual simulation receipts.
5. AL-213 supplies source/target populations, target estimand, selection diagrams and transportability status.
6. AL-249 supplies causal mechanism mapping and domain-transfer limits.
7. AL-216 supplies micro/macro mapping, coarse-graining and intervention correspondence.
8. AL-202 supplies equation-model semantics, structural/parametric identifiability and equivalence diagnostics.
9. AL-135 supplies multilevel mechanism and dynamic-system context.
10. AL-144 supplies internal-computation SCM, factual execution, intervention and counterfactual provenance.
11. AL-145/137/377 supply diagnosis, scientific evidence and discrepancy-linked causal warrants when relevant.
12. AL-149/207, AL-130 and AL-050/054/074 supply temporal identity, trace, provenance, dependence and persistence.

Each owner receipt must preserve stable ID/version/hash, formalism, query/estimand, population/unit, intervention/treatment, comparator, outcome, time/horizon, context, assumptions, identification status, uncertainty, equivalence relation, evidence class, source/evaluator and lifecycle. Missing fields remain UNKNOWN. AL-378 does not infer mappings from matching field names.

## 12. Failure handling and resource bounds

- Missing or ambiguous estimand → QUERY_SEMANTICS_MISMATCH or PARTIAL_MAPPING.
- Treatment label same but dose/adherence/mechanism differs → TREATMENT_VERSION_UNRESOLVED.
- Outcome names match but units/construct/measurement differ → OUTCOME_SEMANTICS_MISMATCH.
- Formalism differs without conversion contract → FORMALISM_MAPPING_MISSING.
- Only observational equivalence demonstrated → OBSERVATIONAL_ONLY_EQUIVALENCE.
- Separate marginals presented as joint potential outcomes → JOINT_COUNTERFACTUAL_EQUIVALENCE_UNSUPPORTED.
- Population effect presented as individual counterfactual → UNIT_COUNTERFACTUAL_NOT_IDENTIFIED.
- Unknown cross-world coupling → CROSS_WORLD_ASSUMPTION_UNSUPPORTED.
- Effect transport used as counterfactual transport → COUNTERFACTUAL_TRANSPORT_NOT_ESTABLISHED.
- Macro intervention lacks realizable micro mapping → CROSS_SCALE_MAPPING_UNVERIFIED.
- Simulated output described as observation → SIMULATION_MISREPRESENTED_AS_OBSERVATION.
- Mapping discards uncertainty/bounds → UNCERTAINTY_MAPPING_LOSS.
- Numeric equality on one fixture used as universal proof → NUMERICAL_COINCIDENCE_OVERCLAIMED.
- Conflicting owner versions/assumptions → IDENTIFICATION_STATUS_CONFLICT or ASSUMPTION_SET_INCOMPATIBLE.
- Resource exhaustion or missing receipts → PARTIAL_MAPPING; no positive complete verdict.
- Bound number of owners, queries, mappings, model versions, interventions, outcome dimensions, assumptions and proof references.
- Never silently coerce a result to fit the receiving formalism.

## 13. Research and evidence discipline

Research 77 focuses on formal relationships between structural causal models and potential-outcome models, counterfactual equivalence, and cross-domain transport of counterfactual quantities.

Engineering transfers:
- formalism compatibility must be established for the exact query, not inferred from shared observational fit;
- equivalence has multiple strengths; marginal, joint and unit-level claims must not be conflated;
- counterfactual transport is a distinct problem from transport of observational or interventional distributions;
- counterfactual claims depend on background/factual context and model assumptions;
- a failed identification or transport procedure may establish that the query cannot be recovered from the specified inputs under the specified assumptions, not that no richer data or alternative assumptions could ever identify it;
- simulation outputs retain model-conditional and not-observed status;
- cross-formalism mappings are typed, directional and scope-bound.

The cited papers motivate these boundaries; they do not prove AL-378 correct or provide a universal conversion between causal formalisms.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 77: WRITTEN.
- EXP-291: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact owner receipt schemas and equivalence proof interfaces require confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-378 verdict supports only the exact query mapping, formalism versions, assumptions, equivalence relation and scope assessed. It does not establish universal equivalence between SCM and potential-outcome frameworks, prove every individual counterfactual, or guarantee transport to untested domains.
