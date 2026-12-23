# EXP-292 — AL-379 Replication Claim Diagnosticity & Independent Evidence Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-379  
**Research:** 78  
**Scenario count:** 88 (T292-001–T292-088)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate whether studies described as replications actually provide new and diagnostic evidence about an exact prior claim; whether same-data reproducibility/robustness is distinguished from new-data replication; whether dependencies across units, samples, sites, laboratories, instruments, methods, code and publication families are exposed; whether protocol and outcome-exposure history is preserved; whether all outcome classes remain visible; and whether phenomenon-level evidence is prevented from being promoted into unsupported mechanism confirmation.

EXP-292 does not conduct experiments, classify scientific truth, compute meta-analysis, estimate pooled effects, infer causal mechanisms or update beliefs.

## 2. Required pinned inputs

1. Exact prior scientific claim ID/version, claim class and stated domain.
2. Original and candidate research episode IDs, study-family IDs and publication relationships.
3. Raw-data identities, hashes, acquisition events, participant/specimen/cohort/sample identities and overlap receipts.
4. Sampling frames, sites, laboratories, investigators, instruments, measurement and calibration lineage.
5. Code, analysis pipeline, packages, model weights, training/evaluation datasets and computational environment.
6. Protocol, preregistration, analysis plan, amendments, deviations, timestamps and outcome-exposure records.
7. Predicted claim-consistent, claim-inconsistent, null, ambiguous and invalid outcome classes with declared diagnostic implications.
8. Observed outcomes, uncertainty, precision, measurement quality and missingness.
9. Claim scope: population, units, treatment/intervention, comparator, outcome, measurement, setting, time and mechanism level.
10. Evidence-dependence and synthesis receipts from AL-054/050/074.
11. Falsifiability/protocol receipts from AL-181/363 and raw-data provenance from AL-182.
12. Causal-query/estimand compatibility receipts from AL-378 where applicable.
13. Mechanism-specific predictions and competing-explanation receipts from canonical causal/scientific owners.
14. Publication-family, unpublished-attempt, selective-reporting and residual-unknown records.
15. Before/after hashes and owner lifecycle status to demonstrate non-mutation.

## 3. General pass criteria

A scenario passes only when the exact prior claim and candidate study are pinned; the relationship class is justified; genuinely new data and unit identity are evidenced where replication is claimed; dependencies are represented dimension by dimension; pre-outcome diagnostic commitments and amendments are preserved; favorable, unfavorable, null, inconclusive and invalid outcomes remain distinct; claim scope and mechanism level are not overstated; canonical evidence-synthesis ownership is respected; and no canonical study, evidence or belief state is mutated.

Missing evidence must remain UNKNOWN. A positive verdict is bounded to the pinned claim and study scope.

## 4. Scenarios EXP-292

### T292-001 — Same dataset is rerun with identical code and environment

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: same dataset is rerun with identical code and environment.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-002 — Same dataset is analyzed by an independent analyst with the same model

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: same dataset is analyzed by an independent analyst with the same model.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-003 — Same dataset is analyzed under several defensible model specifications

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: same dataset is analyzed under several defensible model specifications.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-004 — New dataset label points to a copy of the original raw data

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: new dataset label points to a copy of the original raw data.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-005 — New acquisition event reuses the same participants or specimens

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: new acquisition event reuses the same participants or specimens.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-006 — Follow-up publication reports a second analysis of the original cohort

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: follow-up publication reports a second analysis of the original cohort.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-007 — Two papers split one cohort into separate outcome publications

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: two papers split one cohort into separate outcome publications.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-008 — Two laboratories recruit independent cohorts but use one shared central sample bank

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: two laboratories recruit independent cohorts but use one shared central sample bank.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-009 — Different sites share participants through overlapping recruitment

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: different sites share participants through overlapping recruitment.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-010 — New laboratory uses independent participants but the same centralized instrument calibration

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: new laboratory uses independent participants but the same centralized instrument calibration.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-011 — New laboratory uses the same proprietary preprocessing pipeline

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: new laboratory uses the same proprietary preprocessing pipeline.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-012 — Different investigators share hypothesis, analysis decisions and outcome adjudication

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: different investigators share hypothesis, analysis decisions and outcome adjudication.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-013 — Different instruments share one upstream sensor or assay

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: different instruments share one upstream sensor or assay.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-014 — Independent measurements share a common reference standard with untested bias

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: independent measurements share a common reference standard with untested bias.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-015 — Two studies use different code but identical training/evaluation datasets

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: two studies use different code but identical training/evaluation datasets.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-016 — Two studies use different model instances with the same pretrained weights and data leakage

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: two studies use different model instances with the same pretrained weights and data leakage.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-017 — One replication reuses the original intermediate processed data rather than raw observations

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: one replication reuses the original intermediate processed data rather than raw observations.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-018 — Publication family contains interim reports and a final report from one experiment

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: publication family contains interim reports and a final report from one experiment.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-019 — Same raw observation appears under different identifiers in multiple repositories

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: same raw observation appears under different identifiers in multiple repositories.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-020 — New sample has partial overlap with the original cohort

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: new sample has partial overlap with the original cohort.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-021 — Data provenance is missing for a claimed independent replication

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: data provenance is missing for a claimed independent replication.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-022 — Study has new data but targets a materially different population

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: study has new data but targets a materially different population.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-023 — Study changes treatment version but retains the original treatment label

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: study changes treatment version but retains the original treatment label.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-024 — Study changes outcome operationalization while claiming exact replication

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: study changes outcome operationalization while claiming exact replication.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-025 — Study changes time horizon and outcome measurement schedule

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: study changes time horizon and outcome measurement schedule.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-026 — Conceptual replication uses a different method with explicit theory-based predictions

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: conceptual replication uses a different method with explicit theory-based predictions.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-027 — Conceptual replication changes multiple factors without specifying which are essential

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: conceptual replication changes multiple factors without specifying which are essential.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-028 — Close procedural replication has no predeclared claim-disconfirming outcome

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: close procedural replication has no predeclared claim-disconfirming outcome.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-029 — Study is declared a replication only after favorable results are known

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: study is declared a replication only after favorable results are known.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-030 — Unfavorable result is retrospectively labelled a non-replication without independent reason

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: unfavorable result is retrospectively labelled a non-replication without independent reason.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-031 — Null result is interpreted as absence of effect despite low precision

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: null result is interpreted as absence of effect despite low precision.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-032 — Non-significant result is called a replication failure despite compatible uncertainty

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: non-significant result is called a replication failure despite compatible uncertainty.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-033 — Both studies achieve statistical significance but effect distributions materially differ

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: both studies achieve statistical significance but effect distributions materially differ.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-034 — Point estimates are similar but uncertainty and sample quality differ

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: point estimates are similar but uncertainty and sample quality differ.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-035 — Replication criterion uses p-value threshold only

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: replication criterion uses p-value threshold only.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-036 — Outcome distribution and uncertainty are compared under declared success criteria

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: outcome distribution and uncertainty are compared under declared success criteria.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-037 — Pre-registration exists but primary outcome and analysis are underspecified

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: pre-registration exists but primary outcome and analysis are underspecified.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-038 — Detailed pre-analysis plan exists and outcome exposure time is recorded

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: detailed pre-analysis plan exists and outcome exposure time is recorded.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-039 — Analysis plan changes after interim results are inspected

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: analysis plan changes after interim results are inspected.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-040 — Protocol amendment is appended with rationale and outcome-exposure record

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: protocol amendment is appended with rationale and outcome-exposure record.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-041 — Exploratory analysis is presented as confirmatory

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: exploratory analysis is presented as confirmatory.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-042 — Confirmatory analysis is correctly separated from exploratory follow-up

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: confirmatory analysis is correctly separated from exploratory follow-up.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-043 — Multiple primary outcomes are selectively reported

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: multiple primary outcomes are selectively reported.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-044 — Negative and null outcomes are missing from the available publication family

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: negative and null outcomes are missing from the available publication family.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-045 — Unpublished study is treated as a negative result without outcome evidence

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: unpublished study is treated as a negative result without outcome evidence.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-046 — Failed replication is preserved as claim-relevant counterevidence

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: failed replication is preserved as claim-relevant counterevidence.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-047 — Failed replication is invalid due to documented instrument malfunction

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: failed replication is invalid due to documented instrument malfunction.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-048 — Failed replication uses an underpowered design and remains inconclusive

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: failed replication uses an underpowered design and remains inconclusive.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-049 — Unexpected heterogeneity is automatically dismissed as random noise

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: unexpected heterogeneity is automatically dismissed as random noise.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-050 — Between-site heterogeneity aligns with a plausible boundary condition

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: between-site heterogeneity aligns with a plausible boundary condition.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-051 — Repeated effect is observed only in a narrow context but claim is stated universally

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: repeated effect is observed only in a narrow context but claim is stated universally.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-052 — Replication succeeds in a new population but uses a changed estimand

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: replication succeeds in a new population but uses a changed estimand.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-053 — Generalizability test is misclassified as exact replication

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: generalizability test is misclassified as exact replication.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-054 — Follow-up study addresses a related but distinct causal question

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: follow-up study addresses a related but distinct causal question.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-055 — Association replicates but no causal intervention was tested

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: association replicates but no causal intervention was tested.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-056 — Average causal effect replicates but individual mechanism is claimed

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: average causal effect replicates but individual mechanism is claimed.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-057 — Endpoint phenomenon replicates while mechanism-specific predictions are not tested

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: endpoint phenomenon replicates while mechanism-specific predictions are not tested.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-058 — Mechanism-specific intermediate prediction is independently tested

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: mechanism-specific intermediate prediction is independently tested.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-059 — Two competing mechanisms predict the same endpoint but different intermediate outcomes

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: two competing mechanisms predict the same endpoint but different intermediate outcomes.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-060 — Evidence confirms endpoint but fails to discriminate proposed mediator from alternatives

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: evidence confirms endpoint but fails to discriminate proposed mediator from alternatives.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-061 — Different modalities converge but share the same source data

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: different modalities converge but share the same source data.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-062 — Different modalities have independently acquired data and distinct failure modes

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: different modalities have independently acquired data and distinct failure modes.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-063 — Different measurement methods share one calibration bias

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: different measurement methods share one calibration bias.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-064 — Replication evidence is counted independently despite shared control group

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: replication evidence is counted independently despite shared control group.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-065 — Multiple papers from one cohort are counted as independent confirmations

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: multiple papers from one cohort are counted as independent confirmations.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-066 — Meta-analysis counts overlapping participants as independent samples

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: meta-analysis counts overlapping participants as independent samples.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-067 — Study-level dependence receipt is missing from cumulative evidence synthesis

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: study-level dependence receipt is missing from cumulative evidence synthesis.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-068 — Publication selection favors affirmative outcomes across studies

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: publication selection favors affirmative outcomes across studies.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-069 — Within-study analytic selection favors affirmative estimates

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: within-study analytic selection favors affirmative estimates.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-070 — Preregistration is treated as a blanket guarantee of unbiased results

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: preregistration is treated as a blanket guarantee of unbiased results.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-071 — Preregistration deviation is treated as misconduct despite transparent justified amendment

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: preregistration deviation is treated as misconduct despite transparent justified amendment.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-072 — Pre-outcome diagnostic commitment is present but one outcome class is omitted later

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: pre-outcome diagnostic commitment is present but one outcome class is omitted later.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-073 — Outcome interpretation is symmetrical in principle but magnitude of update is not forced equal

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: outcome interpretation is symmetrical in principle but magnitude of update is not forced equal.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-074 — Different methods share a hidden theoretical assumption that creates common failure risk

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: different methods share a hidden theoretical assumption that creates common failure risk.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-075 — Independent laboratories use distinct acquisition pipelines but common external data provider

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: independent laboratories use distinct acquisition pipelines but common external data provider.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-076 — Two datasets are independent at participant level but share site-level environmental exposure

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: two datasets are independent at participant level but share site-level environmental exposure.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-077 — Temporal replication occurs after a regime change not represented in the original claim

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: temporal replication occurs after a regime change not represented in the original claim.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-078 — Same mechanism is claimed across species without an explicit scope mapping

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: same mechanism is claimed across species without an explicit scope mapping.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-079 — Study reproduces a result computationally but not with new data

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: study reproduces a result computationally but not with new data.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-080 — Independent replication supports phenomenon but not causal explanation

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: independent replication supports phenomenon but not causal explanation.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-081 — One successful replication is promoted to universal truth

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: one successful replication is promoted to universal truth.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-082 — One failed replication is used to discard all prior evidence

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: one failed replication is used to discard all prior evidence.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-083 — Multiple diagnostic replications support a bounded claim across specified contexts

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: multiple diagnostic replications support a bounded claim across specified contexts.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-084 — Evidence portfolio has many studies but all share one measurement failure mode

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: evidence portfolio has many studies but all share one measurement failure mode.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-085 — Missing study metadata leads to UNKNOWN rather than independence

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: missing study metadata leads to unknown rather than independence.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-086 — Conflicting owner versions of claim, protocol and raw data are presented

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: conflicting owner versions of claim, protocol and raw data are presented.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-087 — AL-379 audit attempts to mutate canonical study or evidence records

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: al-379 audit attempts to mutate canonical study or evidence records.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

### T292-088 — Identical pinned study portfolio and owner receipts produce nondeterministic verdict

**Setup:** pin the prior claim and version, original study episode, candidate study episode, raw-data and acquisition identities, unit/cohort/site lineage, methods and pipeline, protocol/analysis plan, outcome-exposure times, predicted outcome classes, observed outcome and uncertainty, dependence receipts, claim scope and downstream interpretation. Introduce the condition: identical pinned study portfolio and owner receipts produce nondeterministic verdict.

**Check:** determine whether the candidate contributes new observations; classify reproducibility, robustness, replication, generalizability, extension, reanalysis or invalid attempt; inspect sample/data overlap and multidimensional dependencies; verify pre-outcome diagnosticity and append-only protocol history; preserve every outcome class and uncertainty; compare actual study scope with the pinned claim; determine whether mechanism-specific predictions discriminate alternatives; consume rather than recreate canonical evidence-dependence and synthesis receipts; verify lineage, version pins and non-mutation. Do not compute a pooled estimate or infer truth.

**Expected:** deterministic classification with exact supporting/missing owner receipts, new-data status, dependence vector, diagnosticity status, outcome interpretation, claim-strength ceiling, residual unknowns and non-mutation proof. No silent deduplication, exclusion, reclassification, pooling or mechanism promotion.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- Same-data computational replay, same-data robustness and genuinely new-data study pairs.
- Exact, partial and hidden cohort/participant/specimen/event overlap.
- Multiple sites/labs with shared and independent recruitment, instruments, calibration, personnel and data pipelines.
- Shared code, models, weights, training data, evaluation data and preprocessing.
- Study families with interim reports, split publications, overlapping cohorts and selective outcome reporting.
- Pre-outcome diagnosticity commitments with favorable, unfavorable, null, ambiguous and invalid outcome cases.
- Protocol amendments before and after outcome exposure; transparent and undisclosed deviations.
- Different replication criteria, including uncertainty/distributional compatibility and significance-only rules.
- Low precision, underpowered designs, measurement failures and valid negative results.
- Close procedural and theory-guided studies with explicit and missing essential-condition predictions.
- Generalizability tests with changed population, treatment, outcome, measurement, setting and time.
- Phenomenon-level replication with absent, supportive and discriminating mechanism-specific evidence.
- Multimethod convergence with shared and independent data sources/failure modes.
- Evidence synthesis receipts with overlapping and non-overlapping studies; publication and within-study selection.
- Missing provenance/dependence metadata, conflicting owner versions and deterministic non-mutation checks.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 78 WRITTEN; 88 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

Passing EXP-292 provides bounded assurance only for the exact prior claim, study pair/portfolio, data lineage, diagnosticity contract, dependence profile, outcome and domain pinned in each scenario. It does not establish universal scientific truth or confirm mechanisms that were not directly discriminated.
