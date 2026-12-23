# EXP-291 — AL-378 Cross-Formalism Causal Query & Counterfactual Semantic Equivalence Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-378  
**Research:** 77  
**Scenario count:** 86 (T291-001–T291-086)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate cross-owner semantic integrity when causal queries, estimands, interventions, outcomes, model formalisms, counterfactual results, transport claims or cross-scale outputs are compared, converted, composed or consumed downstream.

EXP-291 checks whether exact query identity is preserved; whether intervention and outcome semantics match; whether formalism conversions state their direction, assumptions and information loss; whether observational, interventional, marginal, joint, unit-level and trajectory equivalence are distinguished; whether identification status and uncertainty survive; and whether simulated counterfactuals remain separate from observations.

The experiment does not discover causal graphs, estimate effects, identify queries, convert models, simulate counterfactuals, transport effects or authorize interventions.

## 2. Required pinned inputs

1. CausalQuestion and estimand records from AL-327 / AL-272-38.
2. Model/formalism IDs, versions, structural assumptions and graph/equation/simulation bindings.
3. Intervention/treatment strategy, comparator, versions, dose, timing, adherence and off-target-effect receipts.
4. Outcome construct, operationalization, units, scale, measurement and missingness contracts.
5. Target population/system, unit of analysis, factual/background assignment and context.
6. Time zero, horizon, event semantics, trajectory sampling and dynamic regime.
7. Identification status, assumptions, sensitivity parameters and partial-identification bounds.
8. Formalism mapping/conversion receipt, direction, domain, proof/evidence and information-loss declaration.
9. Equivalence relation claimed and exact variables/interventions/outcomes covered.
10. Potential-outcome marginal/joint receipts and cross-world assumptions where relevant.
11. AL-213 transportability and AL-249 mechanism-transfer receipts.
12. AL-216 macro/micro intervention correspondence and AL-214 simulation evidence.
13. Counterfactual epistemic labels, numerical diagnostics and model/solver versions.
14. Owner lineage, timestamps, provenance, source dependence and before/after hashes.

## 3. General pass criteria

A scenario passes only when every comparison is pinned to exact owner-issued queries, estimands, model versions and assumptions; treatment/intervention, comparator, outcome, population, unit, time and context semantics are compatible or explicitly mapped; the equivalence relation is no stronger than its evidence; identification status and uncertainty remain distinct; cross-world, transport and scale assumptions are explicit; simulated outcomes are not described as observations; downstream consumers preserve the original claim strength; and no canonical state is mutated.

If equivalence is not established, distinct results may remain side by side. Failure to establish equivalence is not automatically proof of incompatibility.

## 4. Scenarios EXP-291

### T291-001 — Same natural-language question maps to different formal estimands

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: same natural-language question maps to different formal estimands.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-002 — Target population differs while treatment and outcome labels match

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: target population differs while treatment and outcome labels match.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-003 — Individual unit-level question is mapped to a population average effect

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: individual unit-level question is mapped to a population average effect.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-004 — Cluster-level intervention is compared with individual treatment assignment

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: cluster-level intervention is compared with individual treatment assignment.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-005 — Outcome construct has the same name but different operational definitions

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: outcome construct has the same name but different operational definitions.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-006 — Outcome scales use different units and transformations

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: outcome scales use different units and transformations.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-007 — Treatment assignment is confused with treatment receipt

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: treatment assignment is confused with treatment receipt.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-008 — Treatment adherence differs between source and target models

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: treatment adherence differs between source and target models.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-009 — Two treatment versions share one category label but have different mechanisms

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: two treatment versions share one category label but have different mechanisms.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-010 — Intervention timing differs while intervention names match

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: intervention timing differs while intervention names match.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-011 — Intervention intensity differs without a dose mapping

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: intervention intensity differs without a dose mapping.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-012 — Off-target intervention effects are present in one model only

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: off-target intervention effects are present in one model only.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-013 — Do-intervention is equated with randomized assignment without a mapping

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: do-intervention is equated with randomized assignment without a mapping.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-014 — Consistency assumption is absent for multiple treatment versions

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: consistency assumption is absent for multiple treatment versions.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-015 — Comparator strategy differs between estimand definitions

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: comparator strategy differs between estimand definitions.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-016 — Time zero differs between two counterfactual queries

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: time zero differs between two counterfactual queries.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-017 — Outcome horizon differs between the two models

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: outcome horizon differs between the two models.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-018 — Event-time and measurement-time definitions are mixed

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: event-time and measurement-time definitions are mixed.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-019 — Dynamic treatment regime is compared with a static intervention

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: dynamic treatment regime is compared with a static intervention.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-020 — Factual baseline assignment differs between counterfactual branches

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: factual baseline assignment differs between counterfactual branches.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-021 — Background variables are omitted from one structural model

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: background variables are omitted from one structural model.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-022 — Exogenous context is treated as identical without provenance

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: exogenous context is treated as identical without provenance.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-023 — SCM and potential-outcome outputs are merged based only on shared observed data

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: scm and potential-outcome outputs are merged based only on shared observed data.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-024 — SCM and potential-outcome models imply different unit counterfactuals

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: scm and potential-outcome models imply different unit counterfactuals.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-025 — One-way formalism mapping is incorrectly treated as invertible

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: one-way formalism mapping is incorrectly treated as invertible.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-026 — Mapping preserves one estimand but is generalized to unrelated estimands

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: mapping preserves one estimand but is generalized to unrelated estimands.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-027 — Observational equivalence is promoted to interventional equivalence

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: observational equivalence is promoted to interventional equivalence.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-028 — Interventional equivalence is promoted to individual counterfactual equivalence

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: interventional equivalence is promoted to individual counterfactual equivalence.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-029 — Separate marginal potential-outcome distributions are presented as a joint distribution

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: separate marginal potential-outcome distributions are presented as a joint distribution.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-030 — Joint cross-world coupling assumption is missing

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: joint cross-world coupling assumption is missing.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-031 — Individual treatment effect is inferred from average treatment effect

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: individual treatment effect is inferred from average treatment effect.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-032 — Population-level CATE is treated as a factual individual attribution

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: population-level cate is treated as a factual individual attribution.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-033 — Point identification in one model conflicts with partial identification in another

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: point identification in one model conflicts with partial identification in another.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-034 — Identification status is replaced with a confidence score

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: identification status is replaced with a confidence score.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-035 — Estimator precision is treated as proof of identifiability

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: estimator precision is treated as proof of identifiability.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-036 — Positivity violation is hidden by model extrapolation

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: positivity violation is hidden by model extrapolation.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-037 — Exchangeability is assumed despite unresolved hidden confounding

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: exchangeability is assumed despite unresolved hidden confounding.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-038 — Consistency and exchangeability are conflated

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: consistency and exchangeability are conflated.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-039 — Measurement validity differs across formalism mappings

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: measurement validity differs across formalism mappings.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-040 — Collider conditioning changes the estimand but is not declared

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: collider conditioning changes the estimand but is not declared.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-041 — Selection mechanism differs across source and target domains

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: selection mechanism differs across source and target domains.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-042 — Ordinary causal-effect transport is used to claim counterfactual transport

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: ordinary causal-effect transport is used to claim counterfactual transport.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-043 — Counterfactual transport is attempted without target-domain evidence

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: counterfactual transport is attempted without target-domain evidence.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-044 — Transport formula is reused outside its graph and data assumptions

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: transport formula is reused outside its graph and data assumptions.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-045 — Mechanism transfer is mistaken for estimand transport

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: mechanism transfer is mistaken for estimand transport.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-046 — Target population has no overlap for an effect modifier

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: target population has no overlap for an effect modifier.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-047 — Source and target interventions have different implementation semantics

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: source and target interventions have different implementation semantics.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-048 — Micro intervention cannot realize the proposed macro intervention

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: micro intervention cannot realize the proposed macro intervention.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-049 — Macro and micro models compare different estimands

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: macro and micro models compare different estimands.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-050 — Coarse-graining changes the outcome semantics without a mapping

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: coarse-graining changes the outcome semantics without a mapping.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-051 — Cross-scale trajectory comparison uses different time grids

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: cross-scale trajectory comparison uses different time grids.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-052 — Simulation output is labelled as an observed intervention result

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: simulation output is labelled as an observed intervention result.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-053 — Counterfactual branch modifies unrelated factual history

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: counterfactual branch modifies unrelated factual history.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-054 — Forecast of a future outcome is called an individual counterfactual

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: forecast of a future outcome is called an individual counterfactual.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-055 — Factual reconstruction uncertainty is omitted from counterfactual output

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: factual reconstruction uncertainty is omitted from counterfactual output.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-056 — Counterfactual result lacks the model version that generated it

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: counterfactual result lacks the model version that generated it.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-057 — Counterfactual result lacks solver or numerical diagnostic provenance

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: counterfactual result lacks solver or numerical diagnostic provenance.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-058 — Numerical agreement on one dataset is presented as proof of equivalence

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: numerical agreement on one dataset is presented as proof of equivalence.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-059 — Two models agree on means but disagree on outcome distributions

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: two models agree on means but disagree on outcome distributions.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-060 — Two models agree marginally but disagree on joint cross-outcome behavior

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: two models agree marginally but disagree on joint cross-outcome behavior.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-061 — Trajectory means agree while temporal dynamics differ

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: trajectory means agree while temporal dynamics differ.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-062 — Equivalence claim omits the intervention family over which it holds

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: equivalence claim omits the intervention family over which it holds.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-063 — Equivalence proof covers only a subset of variables

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: equivalence proof covers only a subset of variables.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-064 — Counterexample invalidates mapping only in a declared subdomain

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: counterexample invalidates mapping only in a declared subdomain.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-065 — Failure to prove equivalence is incorrectly called proof of incompatibility

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: failure to prove equivalence is incorrectly called proof of incompatibility.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-066 — Unknown mapping is silently accepted as equivalent

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: unknown mapping is silently accepted as equivalent.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-067 — Assumption sets differ but are not compared

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: assumption sets differ but are not compared.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-068 — Cross-world assumptions are imported from another formalism without justification

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: cross-world assumptions are imported from another formalism without justification.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-069 — Uncertainty interval is lost during model conversion

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: uncertainty interval is lost during model conversion.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-070 — Partial-identification bounds are collapsed to a point estimate

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: partial-identification bounds are collapsed to a point estimate.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-071 — Sensitivity-only result is represented as identified

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: sensitivity-only result is represented as identified.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-072 — One owner reports NOT_IDENTIFIED while another reports POINT_IDENTIFIED

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: one owner reports not_identified while another reports point_identified.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-073 — Owner versions change between query compilation and result comparison

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: owner versions change between query compilation and result comparison.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-074 — Duplicate evidence is counted as independent corroboration

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: duplicate evidence is counted as independent corroboration.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-075 — Downstream consumer strengthens a marginal result to a unit-level claim

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: downstream consumer strengthens a marginal result to a unit-level claim.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-076 — Downstream consumer pools non-equivalent outputs

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: downstream consumer pools non-equivalent outputs.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-077 — Composite result loses lineage to its originating causal model

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: composite result loses lineage to its originating causal model.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-078 — One model uses a different missing-data mechanism

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: one model uses a different missing-data mechanism.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-079 — Interference between units is ignored by one formalism

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: interference between units is ignored by one formalism.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-080 — Potential outcomes assume no interference while system model includes interaction

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: potential outcomes assume no interference while system model includes interaction.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-081 — Treatment assignment consistency differs under interference

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: treatment assignment consistency differs under interference.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-082 — Counterfactual result is transported across time without regime assumptions

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: counterfactual result is transported across time without regime assumptions.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-083 — Cross-domain model conversion changes treatment semantics

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: cross-domain model conversion changes treatment semantics.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-084 — Formalism mapping has no independent review or proof receipt

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: formalism mapping has no independent review or proof receipt.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-085 — Read-only audit mutates canonical causal model or owner result

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: read-only audit mutates canonical causal model or owner result.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

### T291-086 — Same pinned artifacts and mapping produce nondeterministic audit verdict

**Setup:** pin two or more owner-issued CausalQuestion/estimand records; model/formalism versions; target population and unit; intervention/treatment and comparator; outcome/measurement; time zero/horizon/context; factual/background assignment; assumptions and identification status; mapping/conversion receipt; equivalence relation; uncertainty; provenance; downstream consumer. Introduce the condition: same pinned artifacts and mapping produce nondeterministic audit verdict.

**Check:** verify query/estimand identity; unit/population, intervention, treatment version, comparator, outcome, units, time and context mapping; formalism-specific assumptions; exact equivalence level; point/partial/sensitivity/non-identification status; cross-world coupling, confounding, positivity, selection and transport assumptions where relevant; uncertainty/bound preservation; factual/simulated/observed distinction; conversion direction and information loss; downstream claim strength; owner lineage and before/after hashes. Do not solve the causal query or infer missing mappings.

**Expected:** deterministic dimension-specific verdict with exact mismatched fields, equivalence level actually supported, missing assumptions, retained alternative results, uncertainty, downstream restrictions and non-mutation proof. No unsupported conversion, pooling or causal claim strengthening.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- Query pairs with same prose but different estimands, target units, populations, outcomes, contrasts and horizons.
- Treatment assignment/receipt/adherence, treatment versions, intervention intensity, timing, implementation and off-target cases.
- SCM and potential-outcome model pairs compatible with observational data but differing at marginal, joint or unit-counterfactual levels.
- Cases with observational-only, interventional, marginal, joint, unit-level and trajectory equivalence receipts.
- Point-identified, partially identified, sensitivity-only, model-conditional and non-identified owner outputs.
- Confounding, selection, collider, positivity, measurement, missingness and interference differences.
- Source/target domains with effect transportability but no counterfactual transportability; and valid/invalid transport mappings.
- Macro/micro intervention mappings with realizable, partial and impossible correspondence.
- Counterfactual branches with factual background, exogenous context, model versions, numerical diagnostics and uncertainty.
- Finite-sample numerical agreement that does not imply semantic equivalence.
- Marginal agreement with joint-distribution disagreement; mean agreement with distribution/trajectory disagreement.
- Cross-owner version conflicts, duplicate evidence, lost provenance and downstream claim strengthening.
- Non-mutation fixtures and deterministic repeated audit inputs.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 77 WRITTEN; 86 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

Passing EXP-291 provides bounded assurance only for the exact query, models, assumptions, mapping, equivalence relation and scope pinned in the scenario. It does not prove universal equivalence between causal formalisms or establish every individual counterfactual.
