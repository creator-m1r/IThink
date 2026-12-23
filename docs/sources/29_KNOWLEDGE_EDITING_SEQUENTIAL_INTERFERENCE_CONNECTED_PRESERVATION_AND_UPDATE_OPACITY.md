# Research 29 — Knowledge Editing, Sequential Update Interference, Connected-Knowledge Preservation & Update Opacity

**Связь:** AL-AR04-330.  
**Статус:** обзор опубликованных исследований и инженерных ограничений. Научные результаты не являются гарантией для IThink.

## R29-001 — Model Editing at Scale Leads to Gradual and Catastrophic Forgetting

**Gupta, A., Rao, A., & Anumanchipalli, G. (2024).** Findings of the Association for Computational Linguistics: ACL 2024, pp. 15202–15232.  
ACL Anthology: https://aclanthology.org/2024.findings-acl.902/  
arXiv: https://arxiv.org/abs/2401.07453

**Результат:** авторы изучают repeated knowledge edits на моделях GPT2-XL/GPT-J, в частности ROME и MEMIT, и показывают постепенное ухудшение editability, forgetting предыдущих edits и ухудшение downstream tasks при последовательных изменениях. В статье описываются gradual и catastrophic phases of forgetting для рассмотренных методов.

**Поддерживает:** оценку последовательностей edits, а не только одного изменения; сохранение baseline capabilities and cumulative edit history.

**Не доказывает:** одинаковую динамику для всех архитектур, параметров, внешних SQL memories или symbolic knowledge bases.

**Инженерный перенос:** AL-330 вводит cumulative edit interference assessment, per-edit and batch validation, longitudinal retention checks. Это проектное требование, не воспроизведённый эксперимент.

## R29-002 — ThinkEval: Practical Evaluation of Knowledge Preservation and Consistency in LLM Editing with Thought-based Knowledge Graphs

**Baser, M., Divakaran, D. M., & Gurusamy, M. (2025).** arXiv:2506.01386.  
https://arxiv.org/abs/2506.01386

**Результат:** authors introduce ThinkEval and KnowGIC to assess indirect recovery of edited facts and preservation of connected knowledge through implication chains. They report limitations among evaluated editing methods in suppressing outdated fact derivations while retaining surrounding knowledge.

**Поддерживает:** graph-aware impact analysis, multi-hop probes, connected-knowledge preservation and indirect fact recovery checks.

**Не доказывает:** that every relation graph is complete, that CoT-derived edges are ground truth, or that the benchmark generalizes to all knowledge systems. This is a preprint.

**Инженерный перенос:** AL-330 checks transitive dependents and alternate derivations; unresolved graph coverage remains explicit.

## R29-003 — A Survey on Knowledge Editing of Neural Networks

**Mazzia, V., Pedrani, A., Caciolai, A., Rottmann, K., & Bernardi, D. (2025).** IEEE Transactions on Neural Networks and Learning Systems, 36(7), 11759–11775.  
DOI: https://doi.org/10.1109/TNNLS.2024.3498935  
PubMed: https://pubmed.ncbi.nlm.nih.gov/40030360/

**Результат:** survey formalizes neural-network knowledge editing and distinguishes it from continual learning. It categorizes regularization, meta-learning, direct editing and architectural strategies, discussing data efficiency, edit reliability and preservation of prior behavior.

**Поддерживает:** change-type classification and separate risk/validation protocols for knowledge editing vs continual learning.

**Не доказывает:** a universally safe or optimal editing strategy.

**Инженерный перенос:** AL-330 must distinguish symbolic/external-memory revision, parameter editing, fine-tuning, continual learning and unlearning.

## R29-004 — A moving target in AI-assisted decision-making: dataset shift, model updating, and the problem of update opacity

**Hatherley, J. (2025).** Ethics and Information Technology, 27, article 20. Published 4 April 2025.  
DOI: https://doi.org/10.1007/s10676-025-09829-2  
Open access: https://link.springer.com/article/10.1007/s10676-025-09829-2

**Результат:** paper identifies update opacity: users may be unable to understand how/why model updating changed reasoning or behavior. It discusses dynamic model reporting, bi-factual explanations and update compatibility, while emphasizing their limitations.

**Поддерживает:** before/after behavior reports, semantic diff, changed assumptions, compatibility checks and explicit user-facing explanation.

**Не доказывает:** explanations alone establish correctness or remove opacity in all systems.

**Инженерный перенос:** AL-330 treats update transparency as a required gate and records limitations.

## R29-005 — Digital forgetting in large language models: a survey of unlearning methods

**Blanco-Justicia, A., Jebreel, N., Manzanares-Salor, B., Sánchez, D., Domingo-Ferrer, J., Collell, G., et al. (2025).** Artificial Intelligence Review, 58, article 90. Published 13 January 2025.  
DOI: https://doi.org/10.1007/s10462-024-11078-6  
Open access: https://link.springer.com/article/10.1007/s10462-024-11078-6

**Результат:** survey organizes digital forgetting and machine unlearning methods for LLMs. It highlights effectiveness of forgetting, retention of desired performance, and computational cost/scalability as potentially competing requirements.

**Поддерживает:** explicit unlearning change class and separate residual influence, retention and cost evaluation.

**Не доказывает:** that a given unlearning method provides formal deletion or legal compliance for all storage/model pathways.

**Инженерный перенос:** AL-330 prohibits declaring deletion complete based only on removing one visible record or blocking one retrieval path.

## 6. Синтез научных результатов

| Результат | Перенос в AL-330 | Ограничение |
|---|---|---|
| Repeated edits can cause cumulative forgetting | Sequential and batch-level evaluation | Evidence is method/model-specific |
| Knowledge edits can affect connected facts | Multi-hop impact closure and consistency probes | Knowledge graph may be incomplete |
| Editing and continual learning are distinct | Explicit change type and validation contract | No universal method |
| Updates can make behavior opaque | Before/after explanation and compatibility report | Explanation is not proof |
| Unlearning has efficacy/retention/cost trade-offs | Dedicated erasure workflow and residual checks | Empirical absence is not formal erasure |

## 7. Non-duplication map

- AL-131 owns epistemic self-audit and KnowledgeRevision.
- AL-243 owns source extraction, candidate formation, admission and World Model projection.
- AL-129 owns deterministic branch reconciliation and canonical merge transaction.
- AL-130 owns provenance, trace and replay.
- AL-050/182 own evidence lifecycle and event ledger.
- AL-329 owns forecast reliability incidents and post-change monitoring input.
- AL-330 owns cross-system change-control orchestration, impact/compatibility evidence aggregation, approval binding, commit preparation and post-change verification.

## 8. Open research questions

1. How to compute transitive impact closure in incomplete, evolving knowledge graphs?
2. How to distinguish harmful collateral change from a legitimate necessary consequence?
3. How to measure retention when the original behavior was unreliable or only contextually valid?
4. How to detect gradual loss of editability across hundreds or thousands of sequential changes?
5. How to separate knowledge erasure from retrieval failure, prompt sensitivity and interference?
6. How to evaluate update transparency without reducing explanations to persuasive narratives?
7. How to select representative and rare capability probes without leaking validation data?
8. How to handle conflicting human approvals from different canonical owners?
9. How to validate reversible updates when external world state cannot be rolled back?
10. How to ensure candidate workspaces cannot leak into canonical reads through cache, search index or derived views?
11. How to preserve privacy/legal deletion requirements while retaining the minimum lawful audit evidence?
12. How to compare memory-only revisions, parameter edits and full retraining under equal resource budgets?

## 9. Conditions for future implementation

- No change without exact target, owner and immutable baseline.
- Candidate revisions remain isolated from canonical memory.
- Impact analysis includes connected and derived knowledge.
- Sequential edit interference and capability retention are measured.
- Safety, privacy, licensing and legal requirements are hard gates.
- Independent validation and explicit human approval are bound to exact candidate hashes.
- Canonical commit is performed only by authorized owners.
- Post-change monitoring is mandatory for high-risk changes.
- Rollback/compensation preserves the original event and audit trail.
- No autonomous modification of model weights, source code, safety policies or canonical memory.
