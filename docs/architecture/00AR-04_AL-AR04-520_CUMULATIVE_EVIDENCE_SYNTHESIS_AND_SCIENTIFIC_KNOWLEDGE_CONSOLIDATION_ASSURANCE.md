# AL-AR04-520 — Cumulative Evidence Synthesis and Scientific Knowledge Consolidation Assurance

**Identifier:** AL-AR04-520 · **Version:** 1.0 · **Date:** 2026-12-23  
**Maturity:** L1 — research-informed documentary architecture; no implementation or empirical validation is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Dependency:** AL-AR04-519 (PR #285, Draft, unmerged).

## 1. Purpose

AL-520 specifies how the unified IThink knowledge architecture consolidates evidence accumulated across observations, experiments, reports, datasets, publications, replications, reviews, models and domain repositories into a traceable, revisable synthesis.

The purpose is not to count documents, average every reported result or create a second truth engine. It is to preserve the chain from original evidence to derived claims; identify repeated reports of the same underlying study; map shared data, investigators, instruments, cohorts, models and analytic pipelines; evaluate differences in design and context; represent agreement, conflict and uncertainty; and update the current evidence picture without erasing prior states.

**Central rule:** the unit of evidence synthesis is the underlying evidence-generating unit and its qualified result, not the number of documents that mention it.

## 2. Scope and ownership

AL-520 owns the orchestration contract for cumulative, cross-source evidence synthesis and the versioned synthesis dossier. It does NOT own truth, claim qualification, scientific model validity, hypothesis generation, causal inference, abstraction, source authenticity, domain safety or external action authorization.

| Existing owner | Retained authority | AL-520 interaction |
|---|---|---|
| AL-041 / AL-435 | Epistemic self-state, claim status, uncertainty and model adequacy | Receives proposed synthesis updates; no independent truth promotion |
| AL-477 | Scientific/mechanistic model validity and theory review | Reviews scientific model compatibility, mechanisms and domain validity |
| AL-512 | Reality correspondence, claim/evidence qualification and provenance | Owns claim-to-evidence qualification; AL-520 submits evidence graph and synthesis dossier |
| AL-519 | Hypothesis generation, prediction, test design, revision | Supplies hypothesis revisions, preregistered predictions, test/evaluation records |
| AL-518 | Transfer, generalization and counterfactual assurance | Supplies transfer/boundary evidence and counterfactual qualification |
| AL-437 | Abstraction and generalization authority | Reviews synthesized regularities before generalization receipt |
| AL-436 | Unified meaning and understanding | Resolves semantic identity and contextual interpretation under its authority |
| AL-113 | Canonical factual world/context state | Supplies versioned factual context; synthesis candidates remain separate |
| AL-144 | Actual execution and action provenance | Supplies execution receipts; plans are not evidence of execution |
| AL-209 | Representation correspondence and semantic preservation | Validates mapping of concepts, units, measures and representations |
| AL-514 | Contextual property significance | Helps identify relevance, effect modifiers and scope conditions |
| AL-517 | Diagnosis and understanding-driven refinement | Supplies learning/interpretation diagnostic context when relevant |
| Domain and research owners | Methodological standards, safety, ethics, specialist review | Approve domain-specific quality criteria and regulated conclusions |

If an owner receipt is missing, AL-520 MUST preserve the unresolved state. It MUST NOT infer authority from a citation count, source prestige, model output or majority vote.

## 3. Typed evidence hierarchy

AL-520 MUST distinguish at least these levels:

1. **Source artifact:** article, report, dataset, registry record, lab notebook, code release, standard, patent, technical note or archived measurement.
2. **Report:** a document or record describing some portion of an underlying research activity.
3. **Study / evidence-generating unit:** the actual investigation, cohort, sample, experiment, simulation campaign or measurement series.
4. **Dataset / sample / cohort:** data generated, collected or reused by one or more studies.
5. **Analysis:** a transformation, model fit, statistical procedure or qualitative interpretation applied to data.
6. **Result:** a specific outcome from a defined analysis and measurement.
7. **Claim:** a proposition that the result is offered to support or challenge.
8. **Evidence link:** typed relation between result and claim, including direction, relevance, limitations and provenance.
9. **Synthesis unit:** a qualified contribution from an evidence-generating unit for a defined question and outcome.
10. **Evidence body:** the full eligible set of synthesis units, including unavailable, excluded, conflicting and unpublished evidence where known.
11. **Synthesis:** a method-bounded integration of evidence for a specified question, scope and date.
12. **Knowledge state proposal:** a candidate update submitted to the canonical epistemic owners.

A paper is not automatically one study; one study may generate many papers, reports, datasets and results. One dataset may be reused by many analyses and papers. One meta-analysis may include studies also represented in another review. The evidence graph MUST represent these overlaps explicitly.

## 4. Core records

### 4.1 Source Artifact Record (SAR)
`source_id, artifact_type, title, creators[], publication_or_release_date, version, persistent_identifier, canonical_url, repository_ref, license, language, access_status, fulltext_hash, retrieval_timestamp, source_authenticity_receipt, correction_retraction_status, provenance`.

### 4.2 Report-to-Study Link (RSL)
`report_link_id, source_ref, study_ref, relation_type, evidence_for_link[], confidence, reviewer, alternative_links[], status`.
Relation types include primary report, secondary analysis, protocol, registry entry, correction, retraction, follow-up, subgroup report, preprint, conference abstract, dataset descriptor and commentary.

### 4.3 Study Identity Record (SIR)
`study_id, protocol_ref, registration_refs[], investigators[], institution_refs[], cohort_refs[], sample_refs[], site_refs[], recruitment_window, intervention_or_exposure, comparator, outcomes[], instruments[], dataset_refs[], funding_refs[], declared_conflicts[], study_design, domain, identity_basis, unresolved_identity_links[]`.

Identity matching MUST be evidence-based. Similar titles, shared authors or same topic alone do not prove that two reports represent the same study. Exact dataset reuse, trial identifiers, protocol identifiers, cohort characteristics, recruitment dates and author confirmation may support linkage. Uncertain links remain candidate edges.

### 4.4 Result Record (RR)
`result_id, study_ref, dataset_ref, analysis_ref, outcome_definition, population_or_system, estimate_or_qualitative_finding, unit, uncertainty_interval, denominator, timepoint, subgroup, adjustment_set, missingness, deviations, report_refs[], extraction_provenance, qualification_status`.

### 4.5 Evidence Dependency Graph (EDG)
Nodes include artifacts, reports, studies, protocols, cohorts, datasets, samples, instruments, analysis pipelines, models, investigators, funding sources, results and claims. Edges are typed: reports_same_study, reuses_dataset, overlaps_cohort, derived_from, shares_control_group, same_instrument, same_model, same_pipeline, cites, corrects, retracts, replicates, reproduces, contradicts, supports, limits, supersedes and uncertain_match.

The graph MUST distinguish direct dependence from possible common-source dependence. It MUST support uncertain edges, time validity, evidence and reviewer provenance.

### 4.6 Synthesis Question Contract (SQC)
`question_id, target_claim_or_phenomenon, population_or_system, intervention_or_exposure, comparator, outcome, context, time_horizon, eligible_designs, eligible_evidence_types, exclusion_rules, synthesis_type, protocol_revision, search_scope, update_policy, domain_owner`.

Not every field applies to every research discipline. Inapplicable fields MUST be explicitly marked NOT_APPLICABLE with rationale, not silently omitted.

### 4.7 Study Appraisal Record (SAR2)
`appraisal_id, study_ref, design_specific_tool, domain_criteria, item_level_judgments[], supporting_excerpts[], reviewer, disagreement_resolution, appraisal_version, limitations`.
Do not collapse different bias dimensions into a single opaque score. Appraisal tools are selected by study design and domain; no one-size-fits-all quality score is assumed.

### 4.8 Synthesis Unit Record (SUR)
`synthesis_unit_id, study_ref, result_ref, question_ref, outcome_mapping_ref, population_mapping_ref, context_mapping_ref, dependence_cluster_ref, appraisal_ref, directness, precision, consistency_contribution, bias_concerns[], effect_modifiers[], eligibility_status, exclusion_reason, reviewer`.

### 4.9 Evidence Synthesis Dossier (ESD)
`dossier_id, question_ref, protocol_ref, search_runs[], source_artifacts[], report_study_links[], study_identity_graph_ref, screening_decisions[], extraction_records[], appraisals[], synthesis_units[], dependence_graph_ref, quantitative_synthesis_ref, qualitative_synthesis_ref, heterogeneity_assessment, missing_evidence_assessment, sensitivity_analyses[], subgroup_analyses[], contradiction_register[], certainty_assessment_ref, limitations[], reviewer_receipts[], as_of_timestamp, revision`.

### 4.10 Knowledge Consolidation Proposal (KCP)
`proposal_id, claim_ref, prior_epistemic_state_ref, dossier_ref, proposed_state, supporting_units[], conflicting_units[], unresolved_units[], scope, uncertainty, rationale, owner_receipts[], valid_from, supersession_ref, status`.
KCP is a proposal. Only the canonical owner may accept it into the relevant epistemic store.

## 5. Evidence synthesis lifecycle

1. **Question definition:** pin the exact proposition, target population/system, outcomes, context, and intended use.
2. **Protocol:** declare eligibility, search sources, methods, synthesis type, appraisal approach and update plan before screening where possible.
3. **Search:** preserve query, database, time, language, access and search coverage; record inaccessible sources.
4. **Deduplication:** identify duplicate artifacts without conflating distinct reports of the same study.
5. **Study linkage:** map reports to underlying studies, datasets, cohorts and protocols; retain uncertainty.
6. **Screening:** record inclusion/exclusion decisions and reason at artifact and study level.
7. **Extraction:** capture study design, result values, units, timepoints, denominators, adjustments, missingness and verbatim source locations.
8. **Appraisal:** assess risk of bias and methodological limitations with design-appropriate criteria and item-level evidence.
9. **Dependence mapping:** identify reused data, overlapping cohorts, shared controls, instruments, pipelines, models, investigators and review overlap.
10. **Harmonization:** align outcomes, units, populations and contexts only with documented semantic/measurement mappings; preserve original values.
11. **Synthesis method selection:** choose narrative, qualitative, quantitative, meta-analysis, meta-regression, evidence map or other appropriate method; justify why it fits.
12. **Quantitative synthesis:** pool only when assumptions and comparability justify it; model heterogeneity and dependence rather than pretending all estimates are exchangeable.
13. **Qualitative synthesis:** preserve context, mechanism, negative cases, contradictory accounts and source-level traceability.
14. **Missing evidence assessment:** examine publication, selective outcome reporting, inaccessible data and missing studies.
15. **Robustness:** test conclusions under justified alternative inclusion, measurement, dependence, bias and model assumptions.
16. **Contradiction analysis:** characterize whether conflicts reflect sampling uncertainty, context differences, effect modification, design bias, measurement, model misspecification or genuine unresolved disagreement.
17. **Certainty assessment:** produce outcome- and scope-specific judgments with explicit reasons; no global score replaces the reasoning.
18. **Consolidation proposal:** submit qualified, scoped update to canonical epistemic owners.
19. **Communication:** publish a reconstructible dossier, not just a pooled estimate or consensus sentence.
20. **Living update:** rerun searches and reassess when new evidence, corrections, retractions, changed context or model changes could alter conclusions.

## 6. Dependence-aware synthesis

### 6.1 Why document counting is invalid

A single trial may appear as a protocol, registry entry, conference abstract, primary paper, subgroup paper, follow-up, data repository and systematic review. Treating each as independent evidence multiplies one evidence-generating event. Conversely, one report may include several distinct experiments or cohorts. The system MUST identify the evidence-generating unit before aggregation.

### 6.2 Dependence dimensions

Record at least:
- identical or overlapping participant/sample cohorts;
- shared control groups or reference datasets;
- reused raw or processed data;
- shared measurement instruments and calibration;
- shared model, software, parameters or preprocessing pipeline;
- repeated measurements from the same unit;
- same site, recruitment stream or production batch;
- same investigators or institution (as a possible, not definitive, dependency);
- shared funding, sponsor or protocol;
- secondary analyses and review overlap;
- common external data source or benchmark;
- temporal or spatial dependence.

Dependence edges MUST include strength/type, supporting evidence, uncertainty, time scope and provenance. Do not infer independence merely because studies have different authors or publication venues.

### 6.3 Aggregation constraints

- Dependent reports MUST be linked to the underlying study and cannot be counted as independent replications.
- Shared controls and overlapping cohorts require appropriate statistical handling or a clear narrative limitation.
- Multiple outcomes from one study remain correlated unless justified otherwise.
- Repeated measures require within-unit dependence treatment.
- Review-of-reviews overlap must be mapped to primary studies to avoid double counting.
- When dependence cannot be resolved, report plausible bounds or sensitivity scenarios; do not silently assume independence.
- A dependence graph does not itself solve statistical dependence. A valid synthesis model and domain/statistical review remain required.

## 7. Heterogeneity and contradiction

Heterogeneity is not automatically error and is not automatically a reason to pool. The dossier MUST distinguish:
- clinical/engineering/biological/population heterogeneity;
- methodological/design heterogeneity;
- measurement and operational-definition heterogeneity;
- statistical heterogeneity;
- contextual or temporal heterogeneity;
- mechanistic heterogeneity;
- model and analytic heterogeneity.

For each conflict:
1. verify that claims address the same question and outcome;
2. verify units, operational definitions and measurement correspondence;
3. inspect study identity and dependence;
4. compare populations, environments, interventions, doses, machines, materials and timepoints;
5. assess design-specific bias and precision;
6. inspect analysis choices, missingness and selective reporting;
7. test prespecified moderators and plausible effect modification;
8. evaluate whether both results can be valid within different scopes;
9. retain unresolved contradictions when evidence does not discriminate;
10. request new AL-519 hypotheses and discriminating tests when appropriate.

A majority vote among papers MUST NOT resolve a scientific contradiction. Statistical significance in one study and non-significance in another does not by itself establish that their effects differ.

## 8. Certainty and confidence qualification

The synthesis MUST distinguish:
- quality/risk of bias of an individual study;
- methodological quality of a review;
- certainty of a body of evidence for a particular outcome and scope;
- confidence in a specific mechanistic model;
- relevance/directness to the target context;
- precision of an estimate;
- consistency across independent evidence;
- applicability to a decision.

No single universal numerical score is mandated. A GRADE-like approach may be appropriate for some questions and domains, but must not be blindly transferred to engineering, mathematics, ecology, software, or other disciplines without a domain-valid method. Any ordinal or numeric classification MUST expose criteria, item-level judgments, rationale and domain applicability.

Evidence certainty MUST be outcome-specific and scope-specific. A body of evidence can support one outcome strongly and another weakly. A conclusion may be robust in one population, machine class, material, operating range or environment and unknown elsewhere.

## 9. Missing evidence and publication bias

The system MUST consider:
- unpublished and unregistered studies;
- trial registry records and protocols without results;
- selective outcome reporting;
- inaccessible full texts and datasets;
- language and database coverage restrictions;
- sponsor or institutional reporting patterns;
- retracted, corrected and superseded publications;
- preprint/publication version relationships;
- negative and null results;
- missing subgroups and timepoints;
- selective availability of favorable estimates.

Publication bias is a property of the evidence body, not an individual study. Statistical tests for funnel asymmetry or small-study effects are not definitive proof of publication bias and may be inappropriate with few or heterogeneous studies. Report search limitations and sensitivity to missing evidence.

## 10. Knowledge consolidation and temporal validity

Consolidation is versioned, reversible and scope-bounded:
- preserve the prior accepted state and the new proposal;
- state exactly which evidence changed the synthesis;
- retain rejected, conflicting, excluded and inaccessible evidence;
- track source corrections, retractions, expressions of concern and dataset version changes;
- record when a conclusion becomes stale due to new data, changed definitions, changed instruments, new model assumptions or changed context;
- allow a later synthesis to supersede, narrow or reopen an earlier one without erasing it;
- distinguish historical truth-at-time from current best-supported assessment;
- never convert a model output, generated summary or consensus count directly into a fact.

The proposal is routed to AL-512 and AL-041/435 for epistemic qualification and to AL-477 for scientific model review where applicable. AL-437 reviews proposed generalizations. Domain owners review applicability and safety.

## 11. Living evidence and update triggers

A living synthesis requires a predefined update policy, not continuous unbounded searching. Triggers may include:
- new eligible primary study or dataset;
- new independent replication;
- correction, retraction or protocol discrepancy;
- newly identified cohort/data overlap;
- newly available negative result;
- material change in measurement standard or operational definition;
- changed target context or population;
- evidence that alters certainty or decision;
- model revision or newly discovered confounder.

Update frequency depends on evidence arrival rate, decision consequences and resource constraints. The system MUST record search date, search scope, update trigger and the reason no update was performed when a scheduled check finds no eligible evidence.

## 12. Worked engineering example: bearing lifetime

Suppose IThink collects twelve reports about bearing life under high load. Initial naive document count suggests twelve confirmations of one lifetime model.

The dependency graph reveals that four reports reuse one production test series; two are subgroup analyses of the same cohort; one conference abstract and one journal paper report the same experiment; two reviews overlap heavily in primary studies; only two reports describe independent test campaigns; and two papers use a different lubricant, temperature range and bearing geometry.

The system must therefore not report “twelve independent confirmations.” It identifies underlying campaigns, maps shared controls and samples, harmonizes units only after verifying measurement definitions, and separates the different operating regimes. It may conclude that evidence supports a model within one declared load/temperature/geometry domain, while other regimes remain heterogeneous or underdetermined. It records the overlapping review sources as secondary synthesis, not new primary experiments.

If independent campaigns disagree, it investigates calibration, preload, lubricant, installation, duty cycle and censoring before choosing a preferred explanation. A pooled estimate is allowed only if the question, outcome, population and statistical assumptions justify it. Otherwise a structured narrative synthesis is more honest.

## 13. Acceptance criteria

A synthesis is admissible only when its question, scope, protocol, search coverage, evidence eligibility, source provenance and synthesis method are explicit.

A study count is admissible only when report-to-study identity and known cohort/data overlap have been evaluated. Uncertain links remain visible.

A pooled result is admissible only when outcome definitions, units, target populations, dependence, heterogeneity, model assumptions and uncertainty are appropriately addressed and a qualified method supports pooling.

A contradiction resolution is admissible only when the compared claims are semantically aligned, contextual differences and bias have been examined, and unresolved alternatives remain visible.

A certainty judgment is admissible only when outcome-specific criteria, item-level appraisal, directness, precision, consistency, missing evidence and limitations are documented.

A consolidation proposal is admissible only when it links the exact dossier revision and routes to the relevant canonical owners. It cannot itself mutate canonical epistemic truth.

A dossier is reconstructible only if an independent reviewer can trace every synthesis unit back to source artifacts, underlying study, data, analysis and extraction decision.

## 14. Explicit non-goals

AL-520 does not create a second truth engine, universal evidence score, automatic meta-analysis of incompatible studies, majority-vote truth mechanism, replacement for domain-specific systematic review methods, independent causal inference engine, automatic paper credibility detector, automatic source authenticity oracle, autonomous medical/engineering approval, or self-updating factual memory without owner review. It does not treat citation count, journal prestige, author reputation, repeated abstracts, reviews or LLM-generated summaries as independent primary evidence.

## 16. Operational procedures

**AL520.01 — Register synthesis question.** Define claim, target system/population, outcomes, context, time horizon and intended use.

**AL520.02 — Create synthesis protocol.** Pin eligibility, search, appraisal, extraction, analysis and update methods before screening where possible.

**AL520.03 — Execute and record searches.** Preserve databases, queries, date, language, filters, coverage and inaccessible records.

**AL520.04 — Normalize source artifacts.** Assign stable artifact identity, version, type, license, language and content provenance.

**AL520.05 — Deduplicate artifacts.** Detect duplicate records without merging distinct reports of one study.

**AL520.06 — Resolve report-to-study identity.** Link reports to underlying evidence-generating units using explicit evidence and uncertainty.

**AL520.07 — Resolve study-to-dataset identity.** Map datasets, cohorts, samples, sites, protocols and registries to study identities.

**AL520.08 — Represent uncertain identity links.** Retain candidate matches, evidence, alternatives and reviewer status.

**AL520.09 — Screen evidence eligibility.** Apply protocol criteria at report, study, result and outcome levels.

**AL520.10 — Record exclusions and missing sources.** Preserve reason, stage, unavailable source and potential bias.

**AL520.11 — Extract study characteristics.** Capture design, setting, population, exposure, comparator, instrument, timepoint and funding.

**AL520.12 — Extract result records.** Capture outcome, estimate, unit, uncertainty, denominator, subgroup, adjustment and missingness.

**AL520.13 — Trace extraction provenance.** Link every extracted field to source location, transformation and reviewer.

**AL520.14 — Appraise individual study bias.** Use domain- and design-appropriate criteria with item-level evidence.

**AL520.15 — Appraise review methodology.** Evaluate secondary syntheses separately from primary study risk of bias.

**AL520.16 — Construct evidence dependence graph.** Represent shared data, cohorts, controls, instruments, pipelines, sites and review overlap.

**AL520.17 — Qualify dependence edges.** Attach edge type, supporting evidence, uncertainty, temporal scope and reviewer.

**AL520.18 — Harmonize outcome semantics.** Map outcomes only through validated definitions while retaining source-native values.

**AL520.19 — Harmonize units and measures.** Apply versioned conversions and measurement correspondence; preserve original units.

**AL520.20 — Map population and context.** Record directness, effect modifiers, setting and scope differences.

**AL520.21 — Select synthesis method.** Choose narrative, qualitative, quantitative, meta-analysis or other method with justification.

**AL520.22 — Assess pooling eligibility.** Check question, outcome, population, dependence, measurement and model assumptions.

**AL520.23 — Perform dependence-aware quantitative synthesis.** Use a justified model for shared controls, repeated measures and correlated estimates.

**AL520.24 — Perform qualitative and narrative synthesis.** Preserve context, mechanism, negative cases and contradictions without forced pooling.

**AL520.25 — Assess heterogeneity.** Separate design, context, measurement, statistical and mechanistic differences.

**AL520.26 — Investigate contradictory results.** Compare definitions, populations, bias, precision, context and alternative explanations.

**AL520.27 — Assess missing evidence.** Review publication, non-reporting, inaccessible data and selective outcome risks.

**AL520.28 — Run robustness and sensitivity analyses.** Vary justified assumptions, eligibility, dependence, measures and synthesis models.

**AL520.29 — Assess outcome-specific certainty.** Record directness, precision, consistency, bias and scope-specific rationale.

**AL520.30 — Construct synthesis dossier.** Connect protocol, search, sources, studies, results, appraisals, dependence and conclusions.

**AL520.31 — Prepare consolidation proposal.** Propose scoped epistemic update with supporting, conflicting and unresolved evidence.

**AL520.32 — Route to canonical owners.** Request AL-512/041/435 claim qualification, AL-477 model review and AL-437 generalization review.

**AL520.33 — Monitor living evidence triggers.** Apply bounded schedules and event triggers for new studies, corrections and retractions.

**AL520.34 — Supersede or reopen synthesis.** Create new version when evidence, context, standards or assumptions change.

**AL520.35 — Publish reconstructible audit view.** Expose search, extraction, dependence, exclusions, uncertainty, owner receipts and revision history.

**AL520.36 — Preserve unresolved states.** Keep unknown, underdetermined, inaccessible and conflicting evidence explicit.

## 17. Maturity and verification boundary

AL-520 is an L1 documentary architecture specification. Its invariants and scenarios are proposed assurance obligations, not runtime evidence. No database schema migration, extraction pipeline, meta-analysis, systematic review execution, source verification, empirical experiment, runtime integration, CI or GitHub Actions validation is claimed or introduced.


## AL-521 interface — cumulative evidence and contradiction episodes

AL-520 retains cumulative evidence synthesis, study identity and dependence mapping. AL-521 consumes AL-520 dossiers and dependency graphs to distinguish independent disagreement from duplicate reports, overlapping cohorts or shared datasets. AL-521 returns contradiction dossiers and unresolved research needs; it does not duplicate study appraisal or meta-analysis.


## AL-522 interface — causal evidence synthesis

AL-520 retains study identity, evidence dependence, cumulative synthesis and certainty. AL-522 supplies estimand, intervention, outcome, population, context and design metadata so studies are compared only when causal targets are sufficiently aligned. AL-522 does not duplicate meta-analysis or evidence grading.


## AL-523 interface — time-indexed evidence synthesis

AL-523 supplies frozen forecast records, target horizons, state/model revisions, temporal alignment and qualified outcomes to AL-520. Evidence synthesis must compare only sufficiently aligned outcomes, horizons, populations/systems, measurement definitions and model versions; repeated time points from one system are not automatically independent studies.


## AL-524 interface — evidence acquisition and source dependence

AL-524 supplies acquisition intent, candidate source diversity, source lineage and dependence warnings. AL-520 retains evidence synthesis, dependency analysis and consolidation. Distinct presentations or URLs are not treated as independent evidence when they share upstream data, authorship or measurement pipelines.


## AL-525 interface — memory consolidation versus evidence synthesis

AL-525 consolidates experience into traceable candidate semantic/procedural representations. AL-520 retains evidential synthesis, dependence and scientific knowledge consolidation. Repeated memories or duplicated source traces are not independent evidence; abstraction lineage must preserve the evidence graph and source dependence.


## AL-526 interface — evidence-backed plan assumptions

AL-526 records evidence lineage for critical plan assumptions and uses AL-520 evidence synthesis and source-dependence analysis. Plan selection cannot upgrade weak or dependent evidence. Outcome verification references qualified evidence; completion of steps is not a substitute for independent outcome assessment.


## AL-526 interface — evidence-backed plan assumptions

AL-526 records evidence lineage for critical plan assumptions and uses AL-520 evidence synthesis and source-dependence analysis. Plan selection cannot upgrade weak or dependent evidence. Outcome verification references qualified evidence; completion of steps is not a substitute for independent outcome assessment.


## AL-527 interface — evidence lineage for decision premises

AL-527 uses AL-520 evidence synthesis, independence and source-dependence analysis for material premises. Repeated citations or correlated sources cannot be counted as independent support. Decision review retains the evidence snapshot and its provenance.


## AL-527 interface — evidence lineage for decision premises

AL-527 uses AL-520 evidence synthesis, independence and source-dependence analysis for material premises. Repeated citations or correlated sources cannot be counted as independent support. Decision review retains the evidence snapshot and its provenance.


## AL-528 interface — evidence synthesis for lessons

AL-528 relies on AL-520 for cumulative evidence synthesis, source dependence and cross-study support. Repeated incidents sharing one source or failure mechanism are not independent replications. A lesson's evidence snapshot, contradictory cases and replication status remain linked to the proposal.


## AL-529 interface — evidence synthesis for competence

AL-529 relies on AL-520 for cumulative evidence, source dependence and replication analysis. Repeated trials from one narrow task family do not prove broad transfer. Competence evidence must retain denominator, selection frame, context, independence and contradictory results.


## AL-530 interface — evidence synthesis for compositional claims

AL-530 supplies benchmark, held-out composition, counterexample and replication records to AL-520. AL-520 retains cumulative evidence synthesis and source dependence. Multiple paraphrases derived from one source or duplicated test templates do not count as independent evidence.


## AL-152 interface — dependence-aware law evidence correspondence

AL-520 remains the canonical owner of cumulative evidence synthesis, study/source dependence, heterogeneity, contradiction and consolidation proposals. AL-152 consumes exact AL-520 source/study/result dependency receipts so multiple equations, papers or analyses derived from one dataset are not counted as independent confirmation. Law-specific formal proof, physical interpretation and scope remain owned elsewhere; AL-152 does not create a second evidence-dependence graph or synthesis engine.
