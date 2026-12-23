# Research 49 — Cross-Owner Transfer Claim Integrity, Evidence Reconciliation & Safe Domain Adaptation

**Research ID:** 49  
**Target:** AL-AR04-350 — Cross-Owner Transfer Claim Integrity & Evidence Reconciliation Audit  
**Status:** RESEARCH_GROUNDED / DOMAIN_TRANSFER_LIMITS_EXPLICIT

## 1. Research question

When a cognitive system assembles a claim that a method, skill, model, causal mechanism or abstract principle transfers from a source domain to a target domain, how can it ensure that the claim remains consistent with the separate evidence, assumptions, validation protocols, applicability limits, temporal records and owner-issued certificates on which it depends?

The purpose is not to invent another transfer estimator or certificate issuer. It is to audit the integrity of a cross-owner transfer claim and the consistency of its evidence chain.

## 2. Research sources

### 2.1. Negative transfer and safe transfer

Wu, D. (2022). *A Survey on Negative Transfer*. IEEE/CAA Journal of Automatica Sinica.  
DOI: https://doi.org/10.1109/JAS.2022.106004  
https://www.ieee-jas.net/en/article/doi/10.1109/JAS.2022.106004

The survey defines negative transfer as use of source-domain knowledge that undesirably reduces target-domain performance. It reviews more than fifty approaches, including domain similarity estimation, safe transfer and negative-transfer mitigation, and emphasizes that transfer effectiveness is not guaranteed. It recommends avoiding transfer between unrelated domains, using safe transfer when similarity is uncertain, and choosing transfer strategy according to what the source provides.

**Architecture transfer:** a certificate or similarity score alone cannot justify a blanket target-domain claim. The integrated audit must preserve target-local baseline comparisons, evidence of benefit/harm, uncertainty and no-transfer/abstention outcomes.

**Limit:** the survey concerns transfer-learning methods and does not define a general-purpose cross-owner audit protocol for symbolic knowledge or skill transfer.

### 2.2. Structural analogy and inference projection

Gentner, D. (2025). *Analogy*. Open Encyclopedia of Cognitive Science, MIT Press.  
DOI: https://doi.org/10.21428/e2759450.fed73a94  
https://oecs.knowledgefutures.org/pub/yjq05b3c/release/1/

The overview describes analogy as a match between systems of relations across different sets of entities, and outlines retrieval, structural mapping and evaluation. Analogical mapping can generate candidate inferences, but analogy is an inductive process and its projections must be evaluated against target knowledge and task goals.

**Architecture transfer:** a source-to-target mapping is a hypothesis-producing artifact, not proof that every projected relation is true in the target. AL-350 checks that projected claims remain marked as candidate until target evidence and owner-issued validation support them.

**Limit:** cognitive analogy theory does not prescribe engineering acceptance thresholds or domain-specific physical validation.

### 2.3. Structural consistency and systematicity

*Transfer Learning and Analogical Inference: A Critical Comparison of Algorithms, Methods, and Applications* (Algorithms, 2023).  
https://www.mdpi.com/1999-4893/16/3/146

The article compares transfer learning and analogical inference, highlighting relational correspondences, retrieval, mapping and evaluation. It emphasizes that analogy depends on relations and that the resulting inference must be assessed for structural consistency and target-domain contradictions.

**Architecture transfer:** claim lineage must retain the actual source-target mapping and unmatched/different relations. A summary similarity score cannot replace the mapping and its exceptions.

**Limit:** the review compares families of methods; it does not prove a specific IThink transfer implementation.

### 2.4. Domain adaptation evaluation and validation leakage

Ericsson, L., Li, D. & Hospedales, T. (2023). *Better Practices for Domain Adaptation*. Proceedings of the Second International Conference on Automated Machine Learning, PMLR 224.  
https://proceedings.mlr.press/v224/ericsson23a.html

The paper identifies problems in domain-adaptation evaluation when validation protocols are unclear, including inappropriate use of target test labels during hyperparameter optimization. It reports that realistic performance can be worse than optimistic estimates and advocates rigorous data, training, validation and optimization protocols.

**Architecture transfer:** cross-owner audit must check evidence cutoffs, target holdout independence, tuning/validation leakage, frozen predictions and separation of target validation data from development decisions.

**Limit:** the paper concerns machine-learning domain adaptation, not every kind of conceptual or causal transfer.

### 2.5. Domain generalization under distribution shift

Zhou, K. et al. (2023). *Domain Generalization: A Survey*. IEEE Transactions on Pattern Analysis and Machine Intelligence, 45(4), 4396–4415.  
DOI: https://doi.org/10.1109/TPAMI.2022.3195549  
https://pubmed.ncbi.nlm.nih.gov/35914036/

The survey reviews domain generalization under violations of the i.i.d. assumption and distinguishes it from related transfer-learning and domain-adaptation settings. It describes approaches such as domain alignment, meta-learning and augmentation, while treating out-of-distribution generalization as a distinct challenge.

**Architecture transfer:** transfer claims must identify the actual problem regime (adaptation, generalization, few-shot, target-labelled, target-unlabelled, OOD, causal transportability), because evidence from one regime cannot silently certify another.

**Limit:** broad review findings do not establish that one method or representation generalizes across arbitrary target domains.

### 2.6. Domain adaptation without target labels

Kouw, W. M. & Loog, M. (2021). *A Review of Domain Adaptation without Target Labels*. IEEE Transactions on Pattern Analysis and Machine Intelligence, 43(3), 766–785.  
DOI: https://doi.org/10.1109/TPAMI.2019.2945942  
https://pubmed.ncbi.nlm.nih.gov/31603771/

The review categorizes adaptation approaches into sample-based, feature-based and inference-based methods, and discusses conditions for cross-domain generalization bounds.

**Architecture transfer:** target-label availability and evidence regime must be explicit in the claim; a result obtained under target labels cannot be presented as evidence for a no-target-label setting without qualification.

**Limit:** the survey focuses on classifier adaptation and does not supply a universal symbolic knowledge-transfer contract.

## 3. Synthesis into engineering constraints

1. A transfer claim is a versioned, scoped assertion, not a generic statement that a skill "works everywhere".
2. AL-350 consumes owner-issued records; it does not recalculate mapping, causal transportability, transfer probability or validity envelopes.
3. Structural mapping, causal assumptions, target validation, estimator calibration, memory lineage, replay integrity, longitudinal comparability and consumer-context compatibility must remain separately identifiable.
4. Evidence produced by tuning or selecting a transfer candidate must not be silently reused as independent target validation evidence.
5. The target-local baseline and the target outcome must be bound to the exact same estimand, task scope and conditions before comparison.
6. Source-target mapping differences and unmatched target relations must not disappear in aggregate summaries.
7. A transfer certificate's validity envelope and intended use must agree with the consumer request; certificate existence does not imply consumer eligibility.
8. The evidence cutoff and exact owner versions must be frozen for audit reproducibility.
9. Correlated evidence is not independent replication.
10. A deterministic replay establishes reproducibility of the recorded computation, not authenticity of measurements or truth of the scientific claim.
11. Longitudinal evidence must distinguish acquisition, immediate performance, delayed retention, transfer and post-revision regression.
12. If owner outputs disagree, the integrated audit reports the disagreement and routes it; it does not pick a preferred owner or rewrite their records.
13. Missing evidence, unknown scope and untested target regions remain unknown.
14. No transfer promotion, skill mutation, model update, experiment execution, runtime authorization or persistent certificate registry is created.

## 4. Canonical owner boundaries

- AL-240: structural analogy mapping, relation alignment, candidate inference and negative-transfer control.
- AL-249: causal mechanism transfer, transportability analysis, transfer certificate and governed acceptance/monitoring/revocation.
- AL-250: transferability estimator meta-evaluation and calibration.
- AL-251: memory/event/evidence traceability and governed integration of transfer evaluation.
- AL-252: deterministic replay of transfer evaluation.
- AL-253: independent replay/reproducibility audit.
- AL-254: portable replay package.
- AL-201-A44: claim/use-specific evidence-calibrated validity envelope and transfer-boundary certification.
- AL-272-32: algorithm generalization, applicability discovery, transfer and target adaptation.
- AL-335: cross-domain version/context compatibility and consumer eligibility.
- AL-338: longitudinal retention, interference and transfer verification.
- AL-349: validity of a capability-gap diagnosis, not transfer claims generally.
- AL-350: read-only cross-owner transfer-claim integrity reconciliation. No owner subsystem is replaced.

## 5. Open questions

- Which exact event/record IDs bind an AL-249 certificate to AL-250 estimator prediction and AL-252 replay report?
- How are AL-201-A44 validity envelopes linked to the precise target consumer context assessed by AL-335?
- Can the current schemas distinguish development/tuning evidence from independent holdout evidence across all transfer modes?
- How are conflicting AL-338 longitudinal findings surfaced alongside AL-249 certificate status without lifecycle confusion?
- Which owner accepts an integrated audit receipt, and how is the receipt linked without creating a duplicate transfer registry?
- How should partial or superseded owner records be represented when a transfer claim spans multiple target regimes?

## 6. References

1. Wu (2022): https://doi.org/10.1109/JAS.2022.106004
2. Gentner (2025): https://doi.org/10.21428/e2759450.fed73a94
3. Transfer Learning and Analogical Inference (2023): https://www.mdpi.com/1999-4893/16/3/146
4. Ericsson et al. (2023): https://proceedings.mlr.press/v224/ericsson23a.html
5. Zhou et al. (2023): https://doi.org/10.1109/TPAMI.2022.3195549
6. Kouw & Loog (2021): https://doi.org/10.1109/TPAMI.2019.2945942
