# Research 52 — Knowledge-Gap Evidence Adequacy, Open-World Semantics & Observation-Coverage Limits

**Research ID:** 52  
**Target:** AL-AR04-353 — Knowledge-Gap Evidence Adequacy & Observability Coverage Audit  
**Status:** RESEARCH_GROUNDED / DOMAIN_LIMITS_EXPLICIT

## 1. Research question

When a cognitive system reports that something is unknown, absent, missing, unexplored or not represented, what evidence supports that classification? How can it distinguish a genuine unresolved knowledge question from a gap caused by limited access, incomplete retrieval, unmonitored channels, selection bias, stale sources, an underspecified domain or an untested assumption?

This research supports an audit layer over existing IThink gap-discovery and uncertainty owners. It does not create a second gap generator, ignorance map, research planner or data-acquisition system.

## 2. Research sources

### 2.1. Open-world evaluation of knowledge graphs

Yang, H., Lin, Z. & Zhang, M. (2022). *Rethinking Knowledge Graph Evaluation Under the Open-World Assumption*. Advances in Neural Information Processing Systems 35 (NeurIPS 2022).  
https://papers.neurips.cc/paper_files/paper/2022/file/378226e5df7eded3e401de5c9493143c-Paper-Conference.pdf

The paper explains that absent graph triples cannot automatically be treated as false under the open-world assumption. It shows that missing true facts can distort common knowledge-graph completion metrics and even reverse comparisons between models.

**Architecture transfer:** a missing assertion in IThink memory is not a negative fact. A gap verdict must disclose whether its domain follows open-world, closed-world or a justified local-closure assumption. A closed-world conclusion is valid only for a specifically declared, justified and versioned scope.

**Limit:** the paper analyzes knowledge-graph completion evaluation; it does not provide a universal method to prove that a domain is complete or that a missing claim is true.

### 2.2. Uncertainty management in knowledge graph construction

Jarnac, L., Chabot, Y. & Couceiro, M. (2025). *Uncertainty Management in the Construction of Knowledge Graphs: A Survey*. Transactions on Graph Data and Knowledge (TGDK), 3(1), Article 3.  
DOI: https://doi.org/10.4230/TGDK.3.1.3  
Open access: https://drops.dagstuhl.de/entities/document/10.4230/TGDK.3.1.3

The survey describes uncertainty introduced during heterogeneous-source extraction, conflict detection, alignment and fusion. It discusses incompleteness, vagueness, invalidity, ambiguity, timeliness and source-dependent reliability as distinct contributors to uncertainty in knowledge graphs.

**Architecture transfer:** a reported gap can arise at different stages: source discovery, access, extraction, normalization, entity alignment, conflict reconciliation or memory admission. The audit must localize the stage and avoid treating all non-arrival of a fact as one undifferentiated unknown.

**Limit:** the survey covers knowledge-graph construction and uncertainty management; its taxonomy should inform, not replace, IThink's canonical owner schemas.

### 2.3. Missing-data mechanisms and identifiability limits

Rubin, D. B. (1976). *Inference and Missing Data*. Biometrika, 63(3), 581–592.  
DOI: https://doi.org/10.1093/biomet/63.3.581

Rubin formalizes missing-data mechanisms commonly distinguished as missing completely at random (MCAR), missing at random (MAR) and missing not at random (MNAR). These classifications describe assumptions about the process governing which values are observed.

**Architecture transfer:** when information is absent from an evidence set, the system should record why it is absent where that reason is known, and keep the mechanism UNKNOWN where it cannot be identified. MCAR/MAR/MNAR are statistical assumptions about missing-data processes, not labels to attach casually to every missing knowledge item.

**Limit:** these mechanisms do not exhaust all forms of epistemic ignorance, missing source access, retrieval failure or unmonitored domains. In general, the missingness mechanism cannot be established from observed data alone.

### 2.4. Missing-data and selection-bias guidance

European Network of Centres for Pharmacoepidemiology and Pharmacovigilance (ENCEPP). *Methodological Guide — Chapter 6: Methods to Address Bias and Confounding*, section 6.3.  
https://encepp.europa.eu/encepp-toolkit/methodological-guide/chapter-6-methods-address-bias-and-confounding_en

The guide explains that assumptions about missing-data mechanisms affect valid inference, and that MCAR/MAR/MNAR generally cannot be distinguished solely from observed data. It also discusses selection bias, information bias and surveillance/detection bias.

**Architecture transfer:** a system's evidence may be systematically selected by what is easy to retrieve, permitted to access, likely to be published, monitored or measured. A gap audit must inspect the acquisition/observation process, not merely count records returned by a search.

**Limit:** this is methodological guidance in pharmacoepidemiology. Its concepts are transferred as general warnings about selection and observation processes, not as clinical inference rules for IThink.

### 2.5. Practical missing-data analysis guidance

Little, R. J. A. and Rubin, D. B. *Statistical Analysis with Missing Data* (third edition, 2019). Wiley.  
https://www.wiley.com/en-us/Statistical+Analysis+with+Missing+Data%2C+3rd+Edition-p-9780470526798

The work develops the statistical framework for missing-data mechanisms and inference. It reinforces that missingness assumptions are part of the model, not an innocuous preprocessing detail.

**Architecture transfer:** a gap report must carry its observation model and missingness assumptions; an imputed or inferred value must not be relabeled as an observed source fact.

**Limit:** statistical missing-data models are not a complete theory of unknown unknowns or semantic gaps.

## 3. Synthesis into engineering constraints

1. Absence from a knowledge store is UNKNOWN unless a justified local closure contract says otherwise.
2. A negative assertion requires evidence; it cannot be manufactured from missing retrieval results.
3. Gap detection must retain the knowledge snapshot and exact scope against which absence was evaluated.
4. The audit must distinguish not searched, searched but inaccessible, searched with partial coverage, searched with extraction failure, searched with no result and explicitly refuted.
5. The observation process itself is part of the evidence: channels, sources, time window, query, filters, permissions, instrumentation and known blind spots.
6. Search success is not domain coverage; number of retrieved records is not a completeness denominator.
7. Selection and detection bias may create systematic blind spots; observed-only data cannot generally identify every missingness mechanism.
8. MCAR/MAR/MNAR are recorded only as owner-supported assumptions with rationale and sensitivity limits.
9. An open-world domain cannot receive a global completeness verdict merely because no further gap was found.
10. Local closed-world claims require an explicit predicate, subject, domain, time interval, source universe, responsible owner and expiration/review condition.
11. Contradictions, uncertainty, stale knowledge, semantic ambiguity and genuine absence are different states.
12. A gap may be unassessable because access is denied; that is not proof of a substantive knowledge gap.
13. Unknown unknowns are not exhaustively enumerable; audits can only report methods used and residual blind-spot risk.
14. Gap quality and priority are owned by AL-234 / AL-272-63; this audit checks evidence adequacy and observation boundaries only.
15. The audit is read-only and does not invent facts, fill gaps or initiate experiments.

## 4. Canonical owner boundaries

- AL-234: canonical knowledge-gap taxonomy, self-generated questions, deduplication and question prioritization.
- AL-272-63: scientific research questions, hypotheses, predictions, research portfolio, information-seeking and acquisition planning.
- AL-107: uncertainty, ignorance mapping, structural blind spots, epistemic risk and restraint semantics.
- AL-243: canonical knowledge acquisition pipeline, source evidence, unknown preservation, knowledge-gap detection and learning coverage audit.
- AL-124: observation quality, novelty/mechanism discovery, provenance, missingness and candidate-algorithm governance.
- AL-040 / AL-096: active experiment design, hypothesis discrimination and information-gain-based observation selection.
- AL-352: knowledge-consolidation fidelity, source/output lineage and loss disclosure.
- AL-353: read-only audit of gap-claim evidence adequacy, observation/search coverage, access and monitoring boundaries, closure assumptions, selection/detection bias indicators and residual unknowns.

## 5. Open research questions

- Which canonical schema stores search attempts, query filters, access failures and observation coverage?
- How can a system represent the difference between an exhaustive local enumeration and a best-effort open-world search?
- Which owner validates the declared completeness universe for each domain?
- How should coverage be compared when sources have different access rights, temporal scope and extraction quality?
- Which missingness mechanisms are identifiable from existing IThink data, and which must remain UNKNOWN?
- How can the audit detect systematic omission of unpopular, non-English, non-indexed or inaccessible sources without inventing a completeness denominator?
- How should a gap claim expire when its source universe or observation environment changes?

## 6. References

1. Yang, Lin & Zhang (2022), NeurIPS: https://papers.neurips.cc/paper_files/paper/2022/file/378226e5df7eded3e401de5c9493143c-Paper-Conference.pdf
2. Jarnac, Chabot & Couceiro (2025), TGDK: https://doi.org/10.4230/TGDK.3.1.3
3. Rubin (1976), *Inference and Missing Data*: https://doi.org/10.1093/biomet/63.3.581
4. ENCEPP Methodological Guide, Chapter 6: https://encepp.europa.eu/encepp-toolkit/methodological-guide/chapter-6-methods-address-bias-and-confounding_en
5. Little & Rubin (2019), *Statistical Analysis with Missing Data*: https://www.wiley.com/en-us/Statistical+Analysis+with+Missing+Data%2C+3rd+Edition-p-9780470526798

These sources motivate audit constraints; they do not prove that a particular IThink domain, query, source set or gap record is complete or unbiased.
