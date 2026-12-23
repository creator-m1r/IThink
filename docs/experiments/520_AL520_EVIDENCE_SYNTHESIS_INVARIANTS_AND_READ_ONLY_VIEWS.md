# AL-520 — Invariants and Read-Only Views

**Version:** 1.0 · **Date:** 2026-12-23 · **Status:** normative specification; implementation not assessed.

## Normative invariant catalogue

- **INV-520-001 — Question and scope are explicit.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-002 — Protocol revision is immutable.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-003 — Search coverage is recorded.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-004 — Search timestamp is recorded.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-005 — Inaccessible sources remain visible.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-006 — Source artifact identity is distinct from report identity.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-007 — Duplicate artifact is not duplicate study.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-008 — Multiple reports can map to one study.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-009 — One report may describe multiple studies.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-010 — Study identity links have evidence.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-011 — Uncertain study links remain uncertain.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-012 — Dataset reuse is represented.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-013 — Cohort overlap is represented.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-014 — Shared controls are represented.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-015 — Repeated measures are represented.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-016 — Shared pipeline is represented.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-017 — Shared instrument is represented.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-018 — Common data source is represented.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-019 — Review overlap maps to primary studies.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-020 — Independence is never inferred from different authors alone.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-021 — Evidence-generating unit is defined.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-022 — Result is linked to analysis.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-023 — Analysis is linked to dataset.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-024 — Outcome definition is preserved.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-025 — Original units are retained.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-026 — Harmonization mapping is versioned.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-027 — Population mapping is explicit.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-028 — Context mapping is explicit.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-029 — Timepoint and subgroup are preserved.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-030 — Extraction provenance is traceable.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-031 — Eligibility criteria are prespecified.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-032 — Screening decisions are recorded.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-033 — Exclusion reasons are recorded.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-034 — Primary and secondary evidence types are distinguished.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-035 — Preprints and final versions are linked.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-036 — Corrections are linked.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-037 — Retractions are linked.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-038 — Protocols are linked to reports.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-039 — Registry records are retained.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-040 — Negative results are sought.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-041 — Risk of bias is design-specific.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-042 — Item-level appraisal is preserved.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-043 — Appraisal evidence excerpts are traceable.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-044 — Review quality differs from study quality.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-045 — Bias dimensions are not collapsed blindly.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-046 — Reviewer disagreement is recorded.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-047 — Domain criteria are explicit.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-048 — Appraisal tools have version.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-049 — High risk does not imply automatic deletion.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-050 — Quality assessment does not equal certainty.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-051 — Dependence graph has typed edges.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-052 — Dependence edge has provenance.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-053 — Dependence uncertainty is retained.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-054 — Dependent reports are not independent replications.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-055 — Shared controls are modeled.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-056 — Overlapping cohorts are modeled.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-057 — Multiple outcomes are not assumed independent.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-058 — Review overlap is not double counted.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-059 — Unresolved dependence triggers sensitivity.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-060 — Graph does not replace statistical modeling.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-061 — Pooling requires semantic comparability.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-062 — Pooling requires unit comparability.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-063 — Pooling requires population relevance.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-064 — Pooling requires dependence handling.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-065 — Heterogeneity is not erased.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-066 — Random effects are not automatic cure.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-067 — Meta-regression assumptions are declared.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-068 — Narrative synthesis remains valid option.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-069 — Qualitative context is retained.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-070 — Synthesis method is justified.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-071 — Contradictions are retained.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-072 — Majority vote cannot resolve scientific conflict.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-073 — Significance/non-significance contrast is not effect difference.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-074 — Measurement differences are checked.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-075 — Contextual effect modifiers are checked.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-076 — Bias and precision are checked.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-077 — Selective reporting is considered.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-078 — Missing evidence is considered.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-079 — Publication bias is body-level property.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-080 — Small-study tests are not definitive.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-081 — Certainty is outcome-specific.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-082 — Certainty is scope-specific.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-083 — No universal score is mandated.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-084 — Criteria and rationale are exposed.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-085 — Directness is assessed.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-086 — Precision is assessed.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-087 — Consistency is assessed.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-088 — Applicability is assessed.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-089 — Independent evidence is distinguished.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-090 — Confidence is not citation count.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-091 — Prior synthesis state is preserved.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-092 — New proposal is versioned.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-093 — No silent epistemic promotion.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-094 — AL-512 retains claim qualification.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-095 — AL-477 retains scientific model review.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-096 — AL-437 retains generalization authority.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-097 — AL-041/435 retain epistemic state.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-098 — AL-113 remains factual context owner.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-099 — Corrections and retractions trigger review.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-100 — Stale conclusions are marked.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-101 — Living update schedule is bounded.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-102 — Update triggers are explicit.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-103 — No update decision is recorded.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-104 — Evidence history is append-preserving.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-105 — Rejected/excluded sources remain auditable.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-106 — Every synthesis unit traces to source.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-107 — Owner receipts are required.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-108 — Read-only views do not mutate stores.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-109 — No runtime validation is claimed without execution.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-520-110 — Synthesis scope and limitations are explicit.** The implementation and every synthesis dossier MUST preserve this property; violation invalidates the affected scope.

## Read-only views

### V520.01 — Question, protocol and search coverage
Question contract, protocol revision, search runs, source coverage, inaccessible sources, eligibility and update policy.
**Access:** read-only projection over canonical records. No source mutation, claim qualification, evidence promotion or factual-world mutation is permitted.

### V520.02 — Source artifact and study identity graph
Artifacts, reports, studies, protocols, datasets, cohorts, samples, corrections, retractions and uncertain identity links.
**Access:** read-only projection over canonical records. No source mutation, claim qualification, evidence promotion or factual-world mutation is permitted.

### V520.03 — Results, extraction and semantic harmonization
Original outcome definitions, units, populations, timepoints, extraction provenance and validated mappings.
**Access:** read-only projection over canonical records. No source mutation, claim qualification, evidence promotion or factual-world mutation is permitted.

### V520.04 — Study appraisal and evidence dependence
Item-level risk-of-bias judgments, cohort overlap, shared controls, reused data, instruments, pipelines and review overlap.
**Access:** read-only projection over canonical records. No source mutation, claim qualification, evidence promotion or factual-world mutation is permitted.

### V520.05 — Synthesis method and heterogeneity
Eligible synthesis units, narrative/quantitative method, pooling assumptions, dependence handling and heterogeneity.
**Access:** read-only projection over canonical records. No source mutation, claim qualification, evidence promotion or factual-world mutation is permitted.

### V520.06 — Contradictions and missing evidence
Conflicting results, context modifiers, publication/non-reporting bias, unavailable data and unresolved alternatives.
**Access:** read-only projection over canonical records. No source mutation, claim qualification, evidence promotion or factual-world mutation is permitted.

### V520.07 — Certainty and consolidation proposals
Outcome- and scope-specific certainty rationale, limitations, prior states, proposals and canonical owner receipts.
**Access:** read-only projection over canonical records. No source mutation, claim qualification, evidence promotion or factual-world mutation is permitted.

### V520.08 — Living evidence and audit history
Update triggers, search dates, corrections, retractions, supersession, stale conclusions and reconstruction trail.
**Access:** read-only projection over canonical records. No source mutation, claim qualification, evidence promotion or factual-world mutation is permitted.

## View governance

All views MUST be revision-pinned, preserve uncertainty and show exclusions, unresolved identity/dependence links, contradictory results and owner receipts. They are projections, not new truth stores. A count of reports, citations, authors or reviews MUST NOT be displayed as a count of independent studies unless the study identity/dependence graph supports that interpretation.
