# AL-AR04-521 — Knowledge Contradiction Detection, Contextual Reconciliation and Coherence Assurance

**Identifier:** AL-AR04-521 · **Version:** 1.0 · **Date:** 2026-12-23  
**Maturity:** L1 — research-informed documentary architecture; no implementation or empirical validation is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Dependency:** AL-AR04-520 (PR #286, Draft, unmerged).

## 1. Purpose

AL-521 specifies how the unified IThink architecture detects, classifies, localizes, investigates and tracks apparent or genuine contradictions among knowledge records without destroying information or allowing inconsistent inputs to collapse reasoning into arbitrary conclusions.

A contradiction is initially an observed incompatibility between two or more claims under an explicitly stated interpretation, context, time, modality and inference rule. It is not automatically proof that one claim is false. Apparent incompatibility may disappear when definitions, units, populations, system boundaries, time intervals, operating conditions, levels of abstraction or modalities are aligned. Other conflicts remain genuine and unresolved even after careful comparison.

**Central rule:** preserve both sides, identify the exact scope of incompatibility, and restrict its consequences until qualified evidence and authorized owners resolve it.

## 2. Scope and authority boundaries

AL-521 owns contradiction episodes, comparison normalization, context compatibility analysis, inconsistency localization, consequence containment, reconciliation investigation and versioned resolution dossiers. It does NOT own truth, source authenticity, claim qualification, scientific model validity, hypothesis generation, evidence synthesis, domain safety, or canonical factual-state mutation.

| Owner | Retained authority | AL-521 interaction |
|---|---|---|
| AL-512 | Reality correspondence, claim/evidence qualification and provenance | Receives conflict dossier; decides evidence/claim qualification |
| AL-041 / AL-435 | Scientific interpretation, model adequacy and epistemic state | Decide epistemic consequences and accepted knowledge-state revision |
| AL-477 | Scientific/mechanistic model validity and theory change | Reviews model-level incompatibility and theory implications |
| AL-519 | Hypothesis generation, predictions and discriminating tests | Receives unresolved conflicts and candidate discriminating questions |
| AL-520 | Cumulative evidence synthesis, dependency and certainty | Supplies dependence-aware synthesis and evidence lineage |
| AL-113 | Canonical factual world/context state | Receives authorized, scope-bounded state proposals; AL-521 cannot mutate it |
| AL-437 | Abstraction/generalization authority | Reviews whether a conflict reveals overgeneralization or invalid transfer |
| AL-436 | Meaning and semantic understanding | Resolves concept/meaning identity under its authority |
| AL-209 | Representation correspondence | Validates mapping of representations, measures and units |
| AL-514 | Contextual property significance | Helps identify material conditions and context dimensions |
| AL-518 | Transfer/generalization/counterfactual evidence | Supplies boundary and transfer evidence |
| AL-144 | Execution provenance | Distinguishes actual execution from plans, simulations and reports |
| Domain owners | Domain semantics, safety and standards | Approve domain-specific interpretation and interventions |

AL-521 MUST NOT silently assume any of these authorities. Missing owner receipts remain unresolved.

## 3. Knowledge assertion model

A comparable assertion MUST be represented as more than a subject-predicate-object triple. The minimum normalized assertion envelope (NAE) is:

`assertion_id, subject_ref, predicate_ref, object_or_value, polarity, quantifier, modality, semantic_definition_ref, scope, context, valid_time, transaction_time, measurement, provenance_refs[], epistemic_status, derivation_ref, version`.

### 3.1 Scope and context tuple

Context MUST be represented with explicit dimensions where relevant:

- entity identity, type and instance;
- system boundary, component and configuration;
- population, cohort, sample or target group;
- spatial region, location and coordinate/reference frame;
- temporal interval, event, phase and ordering;
- operating conditions, environment, load, temperature, pressure, speed, duty cycle and state;
- scale, resolution, granularity and aggregation level;
- material, geometry, version, model, software and hardware configuration;
- measurement instrument, calibration, method, unit and uncertainty;
- definitions, ontology version, classification scheme and semantic interpretation;
- causal/experimental role, intervention, comparator and background assumptions;
- modality: actual, possible, necessary, expected, planned, simulated, counterfactual, normative or hypothetical;
- source and evidence-generation provenance.

Not every dimension applies to every assertion. Each dimension is represented as VALUE, UNKNOWN, NOT_APPLICABLE, UNBOUNDED, or INCOMPATIBLE with rationale. Missing context is not treated as proof that two assertions share the same context.

### 3.2 Time model

The system MUST distinguish:
- **valid time:** when the assertion is claimed to hold in the represented world;
- **transaction/record time:** when the knowledge system received or stored the assertion;
- **event time:** when the underlying observation or action occurred;
- **publication time:** when a report made the assertion available;
- **revision time:** when the claim or its interpretation changed.

An assertion can be historically correct and currently false, or newly recorded but describe an earlier interval. A temporal contradiction must not be manufactured by comparing claims whose valid intervals do not overlap.

### 3.3 Modality and quantification

The system MUST distinguish actual from possible, necessary, expected, planned, simulated, counterfactual, normative and hypothetical assertions. It MUST distinguish universal, existential, statistical, typical, approximate and individual claims. “Some units fail” does not contradict “the average failure rate is low” without a shared quantifier, population and interpretation.

## 4. Contradiction episode (CE)

A CE is a versioned investigation object:

`episode_id, candidate_assertions[], normalized_assertions[], comparison_rule_ref, shared_scope, differing_dimensions[], overlap_region, incompatibility_kind, evidence_refs[], dependency_refs[], candidate_explanations[], status, affected_inferences[], containment_actions[], owner_receipts[], resolution_dossier_ref, opened_at, updated_at, revision`.

The episode MUST preserve all original assertions and their provenance. Normalization is a derived view and MUST NOT overwrite the source-native representation. A candidate pair may be unresolved because identity, context or semantics are incomplete; such a case is not automatically a confirmed contradiction.

## 5. Contradiction taxonomy

At least the following classes MUST be distinguishable. More than one may apply to one episode.

1. **Formal logical contradiction:** proposition and its negation under the same interpretation, scope, time, modality and quantifier.
2. **Contextual mismatch:** assertions apply under different operating conditions, populations, environments, configurations or boundaries.
3. **Temporal change:** the same entity/property differs across non-overlapping valid-time intervals or state transitions.
4. **Definition/semantic mismatch:** terms, classifications, ontology versions or operational definitions differ.
5. **Unit/dimension mismatch:** values are compared across incompatible units, dimensions, reference frames or measurement conventions.
6. **Granularity/aggregation mismatch:** individual, subgroup, aggregate, average, distribution or system-level statements are confused.
7. **Scope/quantifier mismatch:** universal, existential, typical, statistical or bounded claims are incorrectly treated as equivalent.
8. **Modality mismatch:** actual observation is compared with prediction, plan, simulation, possibility, norm or counterfactual.
9. **Observation–prediction discrepancy:** an observed result differs from a model prediction under a declared prediction contract.
10. **Measurement/instrument conflict:** calibration, resolution, uncertainty, sampling or instrument artifacts may explain disagreement.
11. **Source/provenance conflict:** sources disagree or share a common source, dataset, transformation or reporting lineage.
12. **Model/assumption conflict:** explanations rely on incompatible assumptions, boundary conditions, mechanisms or model versions.
13. **Causal/associational confusion:** association, intervention, mechanism and causal effect are conflated.
14. **Representation conflict:** different encodings or mappings appear inconsistent; AL-209 and AL-436 review correspondence.
15. **Normative/descriptive conflict:** a statement about what should happen is compared with what does happen.
16. **Genuine unresolved incompatibility:** claims remain incompatible after justified semantic, contextual, temporal, measurement and modality alignment.
17. **Underdetermined comparison:** insufficient information exists to classify the relation.

## 6. Four-valued information state and inconsistency containment

A knowledge assertion in a particular comparison context may have one of four evidence states:

- **SUPPORTED:** qualified support for the proposition is present, and no qualified contrary support is present in the selected evidence scope.
- **REFUTED:** qualified support for its negation is present, and no qualified support for the proposition is present in the selected evidence scope.
- **BOTH:** qualified support exists for the proposition and its negation in the same declared comparison scope.
- **NEITHER / UNKNOWN:** neither side has adequate qualified support in the selected scope.

This is an information-state representation, not a declaration of metaphysical truth. “Both” means the evidence/claim store contains qualified support on both sides; it does not mean that classical reality simultaneously satisfies (P) and (
eg P). “Neither” means insufficient qualified information, not falsity.

The architecture MUST use inconsistency-tolerant reasoning for affected knowledge regions. A contradiction MUST NOT entail arbitrary unrelated conclusions. Any classical inference path that assumes global consistency must declare that precondition and fail closed, isolate the affected branch, or invoke a qualified inconsistency-tolerant rule.

The four-valued state MUST be scoped to a proposition identity, semantic interpretation, context and time interval. It MUST NOT be collapsed into one global confidence score.

## 7. Context reconciliation algorithm

For every candidate assertion pair or set:

1. Preserve original assertion IDs, source-native text, provenance and prior state.
2. Resolve subject identity and entity configuration; mark uncertain identity.
3. Resolve predicate/term meaning, ontology and operational definitions.
4. Normalize polarity, quantifier and modality without discarding source-native wording.
5. Compare valid-time intervals, event times and transaction times.
6. Compare system boundary, population, spatial region, operating conditions and state.
7. Compare granularity, aggregation and sampling frames.
8. Compare measurement dimensions, units, calibration, uncertainty and instrument lineage.
9. Identify the exact intersection of comparable scope and context.
10. Determine whether the claims are logically incompatible within that intersection.
11. If no comparable intersection exists, classify as contextual mismatch or underdetermined comparison, not as a factual contradiction.
12. If a valid mapping makes them compatible, record the mapping and its owner receipt.
13. If they remain incompatible, preserve both and open a contradiction episode.
14. Trace evidence dependence and source lineage through AL-520.
15. Evaluate candidate explanations and alternative interpretations without converting them into facts.
16. Identify affected inferences and contain unsafe propagation.
17. Route unresolved scientific, semantic, measurement or domain issues to the relevant owners.
18. Publish a resolution dossier with evidence, scope, status, limitations and revision history.

A context split is permitted only when supported by explicit evidence or a justified semantic mapping. The system MUST NOT invent a convenient hidden condition merely to make assertions agree.

## 8. Resolution outcomes

A CE may end in one of these states:

- **NOT_A_CONTRADICTION:** normalized assertions are compatible; reason and mapping recorded.
- **CONTEXTUALLY_SEPARATED:** claims are valid in distinct, evidenced contexts.
- **TEMPORALLY_SEPARATED:** claims apply to distinct valid-time intervals or state versions.
- **SEMANTICALLY_RECONCILED:** a validated definition or representation mapping resolves the apparent conflict.
- **MEASUREMENT_RECONCILED:** instrument, unit, calibration or uncertainty analysis explains the discrepancy within documented limits.
- **SCOPE_REFINED:** an overbroad claim is narrowed by an authorized owner; the original remains in history.
- **SOURCE_QUALIFICATION_CHANGED:** source or claim qualification changed under AL-512; historical record retained.
- **MODEL_REVISED:** an authorized model owner revises assumptions or mechanism; AL-477 retains authority.
- **UNRESOLVED_GENUINE_CONFLICT:** incompatible claims remain; both are preserved and consequences bounded.
- **UNDERDETERMINED:** available information cannot decide the relation.
- **WITHDRAWN_OR_SUPERSEDED:** an authorized owner withdraws or supersedes a claim with reason and replacement linkage.
- **REOPENED:** new evidence, context, correction, retraction or definition change invalidates a prior resolution.

No resolution status is equivalent to global truth. A resolution is always scope- and revision-specific.

## 9. Inference containment and safe query behavior

When a contradiction affects a reasoning path:
- mark affected assertions and dependent conclusions with the episode reference;
- prevent a contested premise from silently supporting a high-impact conclusion;
- allow unaffected branches to continue reasoning;
- distinguish conclusions robust across all admissible alternatives from conclusions conditional on one side;
- show both branches and their assumptions when the answer depends on the conflict;
- return “unknown”, “conflicting evidence” or a bounded conditional answer rather than inventing a winner;
- avoid explosion: (P) and (
eg P) do not license arbitrary (Q);
- record query-time context and the exact knowledge snapshot used.

High-impact medical, engineering, legal, safety and operational conclusions require their domain-specific authority and safety process. AL-521 only identifies and contains knowledge conflicts; it does not authorize actions.

## 10. Resolution and belief-revision discipline

Classical belief-revision methods such as AGM provide important postulates for expansion, contraction and revision, but their consistency assumptions cannot be blindly applied to a knowledge store that already contains inconsistent information. AL-521 therefore separates:
1. **evidence preservation** — append the new assertion and source record;
2. **conflict detection** — compare it with relevant assertions;
3. **local inconsistency handling** — restrict affected inference;
4. **candidate revision** — prepare one or more scope-bounded revision options;
5. **owner review** — obtain epistemic, scientific, semantic and domain receipts;
6. **authorized state transition** — canonical owner records acceptance, rejection or deferral;
7. **historical retention** — preserve prior versions and explain supersession.

Revision MUST minimize unjustified information loss, but “minimal change” is not a license to preserve an incorrect claim. Evidence strength, source dependence, scope, recency, directness, model validity and owner authority are evaluated by their respective owners. Recency alone does not determine truth.

## 11. Conflict Resolution Dossier (CRD)

A CRD MUST include:
- exact CE revision and all candidate assertion versions;
- original source text and normalized semantic representation;
- entity identity, definitions, quantifiers, modalities and scope;
- valid-time and transaction-time intervals;
- common context and differing dimensions;
- overlap region where claims are genuinely comparable;
- conflict taxonomy with reasons and uncertainty;
- provenance and AL-520 evidence-dependence graph references;
- itemized support/refutation evidence and limitations;
- candidate explanations and tests, explicitly labeled as hypotheses;
- affected inferences and containment decisions;
- reconciliation mapping, if any, plus semantic/domain owner receipt;
- canonical owner decisions and dissent;
- final resolution state, valid scope, residual uncertainty and reopening triggers;
- append-only history of every change.

## 12. Worked examples

### 12.1 Machine temperature

Assertion A: “The spindle temperature is 68 °C.”  
Assertion B: “The spindle temperature is 82 °C.”

Without context these are not yet a confirmed contradiction. A may refer to idle state after warm-up; B may refer to sustained cutting under a specified load. If the time, sensor, location and operating state differ, the assertions may both be valid. If they refer to the same spindle, same sensor location, same time interval and same calibrated measurement procedure with non-overlapping uncertainty, an unresolved measurement/observation conflict remains and requires investigation.

### 12.2 Material strength

“Material X has strength 500 MPa” and “Material X has strength 620 MPa” may differ by alloy grade, heat treatment, specimen orientation, test standard, temperature, yield-versus-ultimate definition or batch. A comparison must align all relevant dimensions before calling the values contradictory.

### 12.3 Software behavior

“Function returns null on invalid input” and “function throws an exception on invalid input” may refer to different versions, API layers, language bindings or error modes. The assertion must include repository commit, build configuration, function signature and input class.

### 12.4 Temporal fact

“Machine M is installed at site A” and “Machine M is installed at site B” can both be true if relocation occurred. Valid time and event provenance distinguish a state transition from a conflict.

### 12.5 Genuine scientific conflict

Two independent studies may test the same population, intervention, comparator and outcome under sufficiently aligned definitions yet report incompatible effects. AL-520 supplies dependence-aware synthesis; AL-521 opens a genuine conflict episode, checks assumptions and scope, and routes discriminating hypotheses to AL-519. It does not average away the conflict or pick the larger study automatically.

## 13. Acceptance criteria

A candidate conflict is admissible only when original assertions, provenance and comparison scope are retained.

A confirmed formal contradiction is admissible only when subject, predicate meaning, polarity, quantifier, modality, time and comparable context align and incompatibility follows under a declared rule.

A context-based reconciliation is admissible only when the context distinction or mapping has supporting evidence; invented conditions are prohibited.

A temporal reconciliation is admissible only when valid-time intervals or version histories support the separation; transaction time alone is insufficient.

A measurement reconciliation is admissible only when dimensions, calibration, instrument uncertainty and transformation lineage are documented.

A four-valued information state is admissible only when both support and refutation evidence are qualified for the same scope; unknown is not false and both is not a classical truth claim.

A contradiction containment action is admissible only when affected inference paths and query behavior are specified; unrelated knowledge must remain usable.

A resolution is admissible only with scope, rationale, evidence, residual uncertainty, owner receipts and reopening triggers. No AL-521 process may directly mutate canonical truth.

## 14. Explicit non-goals

AL-521 is not a universal theorem prover, global consistency optimizer, source truth detector, confidence-ranking engine, automatic claim deletion system, automatic scientific consensus engine, substitute for AL-512/041/435/477/520/519, universal temporal database, or domain action authority. It does not force all knowledge into one ontology or assume all apparent contradictions can be resolved. It does not treat disagreement as proof of fraud, incompetence or deception.

## 16. Operational procedures

**AL521.01 — Capture candidate assertions.** Preserve original assertion text, stable identity, source and current revision.

**AL521.02 — Normalize assertion envelope.** Represent subject, predicate, polarity, quantifier, modality, semantic definition and scope.

**AL521.03 — Resolve entity identity.** Compare entity references, instance identity, configuration and unresolved identity candidates.

**AL521.04 — Resolve predicate semantics.** Align definitions, ontology versions and operational meanings without rewriting source-native claims.

**AL521.05 — Normalize polarity and quantification.** Represent negation, universal, existential, typical, statistical and bounded quantifiers explicitly.

**AL521.06 — Normalize modality.** Separate actual, possible, necessary, expected, planned, simulated, counterfactual, normative and hypothetical.

**AL521.07 — Resolve valid-time intervals.** Determine the interval in which each assertion is claimed to hold.

**AL521.08 — Resolve transaction and event time.** Separate storage time and event occurrence from represented-world validity.

**AL521.09 — Compare system and population scope.** Align system boundary, population, cohort, sample and target group.

**AL521.10 — Compare spatial and operating context.** Align region, reference frame, environment, load, temperature, pressure and operating state.

**AL521.11 — Compare granularity and aggregation.** Distinguish individual, subgroup, aggregate, mean, distribution and system-level statements.

**AL521.12 — Compare measurement definitions.** Check dimensions, units, instrument, calibration, uncertainty and measurement procedure.

**AL521.13 — Build comparable intersection.** Compute the evidence-supported overlap of semantic, contextual and temporal scope.

**AL521.14 — Classify candidate conflict.** Assign one or more taxonomy classes with reasons and uncertainty.

**AL521.15 — Test formal incompatibility.** Apply declared inference rule only when subject, meaning, polarity, scope and modality align.

**AL521.16 — Distinguish mismatch from contradiction.** Mark contextual, semantic, temporal or underdetermined cases without declaring one side false.

**AL521.17 — Create contradiction episode.** Create versioned CE with candidate assertions, comparison rule and shared scope.

**AL521.18 — Trace evidence dependence.** Consume AL-520 study, dataset, source and dependency lineage.

**AL521.19 — Construct four-valued information state.** Represent support, refutation, both and neither for the exact comparison scope.

**AL521.20 — Localize inconsistency region.** Identify assertions, rules, graph neighborhood and inference paths affected by the conflict.

**AL521.21 — Contain affected inferences.** Prevent arbitrary propagation while leaving unrelated knowledge branches usable.

**AL521.22 — Generate candidate explanations.** Record context, measurement, source, model and semantic explanations as hypotheses.

**AL521.23 — Request discriminating research.** Return unresolved questions and candidate tests to AL-519 without owning hypothesis generation.

**AL521.24 — Request semantic and representation review.** Route definition and representation mappings to AL-436 and AL-209.

**AL521.25 — Request epistemic and claim review.** Route evidence qualification and state implications to AL-512 and AL-041/435.

**AL521.26 — Request scientific model review.** Route mechanistic and theory implications to AL-477.

**AL521.27 — Evaluate reconciliation mapping.** Require supporting evidence, mapping version and responsible owner receipt.

**AL521.28 — Prepare scope refinement proposal.** Propose narrowing or partitioning a claim while preserving the original assertion.

**AL521.29 — Prepare revision alternatives.** Generate explicit accept, reject, defer, split, supersede and unresolved options.

**AL521.30 — Collect owner decisions and dissent.** Preserve approvals, rejection rationales, conditions and unresolved disagreement.

**AL521.31 — Publish conflict resolution dossier.** Link assertions, evidence, context, taxonomy, containment, decisions and residual uncertainty.

**AL521.32 — Apply authorized state transition.** Only canonical owners may accept claim, epistemic or factual-state changes.

**AL521.33 — Monitor reopening triggers.** Reopen on new evidence, correction, retraction, context or ontology changes.

**AL521.34 — Preserve version and temporal history.** Maintain prior assertions, valid intervals, transaction history and supersession links.

**AL521.35 — Answer queries under conflict.** Return robust, conditional, unknown or conflicting answers with snapshot and episode references.

**AL521.36 — Audit resolution reconstructibility.** Verify every resolution can be reconstructed from source assertions, evidence and owner receipts.

## 17. Maturity and verification boundary

AL-521 is an L1 documentary architecture specification. Invariants and scenarios are proposed assurance obligations, not runtime evidence. No implementation, database migration, theorem prover, source verification, scientific experiment, model validation, runtime integration, CI or GitHub Actions validation is claimed or introduced.


## AL-522 interface — causal model conflicts

AL-521 retains contradiction episodes and contextual reconciliation. AL-522 submits conflicting causal graphs, assumptions, predictions and intervention effects with explicit scope and provenance. AL-521 classifies incompatibility; AL-522 does not resolve a contradiction by selecting a preferred causal model.


## AL-523 interface — temporal contradiction episodes

AL-523 supplies scope-rich temporal records to AL-521 when observations, event orderings, state estimates, forecasts or revisions conflict. Event time, valid time, observation time, transaction time, forecast issue time and target time must remain separately represented; reconciliation cannot erase original timestamps or mutate an issued forecast.


## AL-524 interface — information acquisition for contradiction resolution

AL-521 exposes unresolved contradiction episodes, missing context dimensions and candidate discriminating evidence needs. AL-524 compares permissible acquisition options and their expected value, source dependence and cost, then routes new material back to AL-521/512/520. Attention priority does not adjudicate which assertion is true.


## AL-525 interface — conflicting memories and revision history

AL-525 preserves conflicting memory traces, their contexts and version history and routes contradiction episodes to AL-521. Retrieval ranking or consolidation cannot resolve a contradiction by frequency, recency or fluency. AL-521 retains contextual reconciliation and four-valued contradiction semantics.


## AL-526 interface — planning under contradictory knowledge

AL-526 receives AL-521 contradiction states and preserves competing assumptions in candidate plans. It must not silently resolve contradictory preconditions by recency, confidence scalar or plan convenience. If a contradiction changes safety or feasibility, planning pauses, branches conditionally or requests evidence/authority review.


## AL-526 interface — planning under contradictory knowledge

AL-526 receives AL-521 contradiction states and preserves competing assumptions in candidate plans. It must not silently resolve contradictory preconditions by recency, confidence scalar or plan convenience. If a contradiction changes safety or feasibility, planning pauses, branches conditionally or requests evidence/authority review.


## AL-527 interface — contradiction-aware deliberation

AL-527 consumes AL-521 contradiction states and preserves competing premises in alternative comparisons. It must not silently average, discard or resolve material conflicts to force a winner. If a contradiction affects safety, rights or admissibility, escalate or return unresolved status.


## AL-527 interface — contradiction-aware deliberation

AL-527 consumes AL-521 contradiction states and preserves competing premises in alternative comparisons. It must not silently average, discard or resolve material conflicts to force a winner. If a contradiction affects safety, rights or admissibility, escalate or return unresolved status.


## AL-528 interface — contradiction-aware learning

AL-528 preserves conflicting error explanations, observations and candidate lessons through AL-521 contradiction governance. A new experience does not silently erase older claims. Contextual reconciliation must preserve both evidence lineages and may return an unresolved state.


## AL-529 interface — contradictory procedures and competence claims

AL-529 preserves competing procedures, demonstrations, standards and assessment results through AL-521 contradiction governance. A newer procedure does not automatically supersede an older one. Conflicts may be context-dependent or unresolved and must retain provenance.


## AL-530 interface — semantic conflicts and competing formalizations

AL-530 preserves competing parses, definitions, formalizations and mapping rules. AL-521 retains contradiction detection and contextual reconciliation. A conflict is not removed by choosing the most frequent symbol sense or silently normalizing different scopes.
