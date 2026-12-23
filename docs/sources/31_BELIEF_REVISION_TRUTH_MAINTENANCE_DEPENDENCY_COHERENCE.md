# Research 31 — Belief Revision, Truth Maintenance, Dependency-Directed Change and Coherence

**Supports:** AL-AR04-443. Research-grounded design synthesis. This dossier is not a systematic review, meta-analysis or evidence that IThink implements belief revision.

## 1. AGM logic of belief revision

**Source:** Stanford Encyclopedia of Philosophy. *Logic of Belief Revision*. https://plato.stanford.edu/archives/fall2024/entries/logic-belief-revision/

The entry describes expansion, contraction and revision as distinct operations. In AGM, revision incorporates new information while removing commitments when required to preserve consistency. It discusses rationality postulates, representation results, recovery, and differences between logically closed belief sets and finite belief bases. It also notes resource-bounded belief change as a separate issue.

**AL-443 consequence:** name the operation and its formal assumptions. Do not assume the postulates for idealized deductively closed belief sets automatically define a finite, resource-bounded, multi-context knowledge base. Explicitly document base-vs-closed-set semantics, scope, priorities, ties and limits.

**Limitations:** AGM is a normative formal framework, not a universal cognitive model or turnkey architecture. Its assumptions and postulates are debated, including recovery.

## 2. Truth Maintenance Systems and dependency-directed backtracking

**Source:** Doyle, J. (1979). *A truth maintenance system*. Artificial Intelligence, 12(3), 231–272. https://doi.org/10.1016/0004-3702(79)90008-0

Doyle describes recording reasons for program beliefs, revising beliefs when discoveries contradict assumptions, dependency-directed backtracking and explanation generation. The TMS records justifications so the problem solver can identify which assumptions support a belief and reconsider them when inconsistency appears.

**AL-443 consequence:** maintain explicit support/dependency lineage and use it to identify affected descendants. A revision should not scan or rewrite every proposition blindly when a dependency graph can localize impact; nor should it claim completeness if graph traversal is bounded or incomplete.

**Limitations:** classical TMS mechanisms have representational and computational assumptions; they do not decide evidence quality or the truth of premises.

## 3. Assumption-Based Truth Maintenance Systems

**Source:** de Kleer, J. (1986). *An assumption-based TMS*. Artificial Intelligence, 28(2), 127–162. https://doi.org/10.1016/0004-3702(86)90080-9

ATMS extends justification-centered maintenance by associating beliefs with assumption sets. The paper describes handling inconsistent information, context switching and exploration of multiple potential solutions without repeatedly retracting all beliefs.

**AL-443 consequence:** preserve alternative assumption contexts and multiple candidate states. A conflict need not force a global single-choice repair; the system can keep branch-local conclusions under explicit assumptions and prevent their leakage into other contexts.

**Limitations:** ATMS assumption environments may grow combinatorially; practical systems need explicit bounds, subsumption policies and incomplete-search reporting.

## 4. Belief revision, assumptions and automatic dependency computation

**Source:** Martins, J. P., & Shapiro, S. C. (1988). *A model for belief revision*. Artificial Intelligence, 35(1), 25–79. https://doi.org/10.1016/0004-3702(88)90031-8

The authors discuss detecting contradictions, identifying their sources and readjusting knowledge bases. Their model uses a logic designed for revision and computes proposition dependencies through inference rules.

**AL-443 consequence:** dependencies should be generated from formal inference and recorded as first-class lineage, rather than relying solely on manually curated references. Dependency completeness must still be audited.

**Limitations:** the paper presents a particular logical model and implementation, not a universal store or policy.

## 5. Revision order effects and dependency-directed reconsideration

**Source:** Johnson, F. L., & Shapiro, S. C. (2005). *Dependency-Directed Reconsideration: Belief Base Optimization for Truth Maintenance Systems*. Proceedings of AAAI. https://aaaipress.org/Library/AAAI/2005/aaai05-050.php

The work defines reconsideration as a hindsight repair of a finite belief base, addressing artifacts caused by the order of previous belief changes. Dependency-directed reconsideration aims to revisit only a dynamically determined subset affected by prior changes.

**AL-443 consequence:** include consolidation/reconsideration as distinct from immediate revision. A sequence of locally valid revisions may produce an order-dependent base that later merits bounded optimization. Preserve withdrawn beliefs and record why they may become eligible again.

**Limitations:** optimization may be computationally expensive and depends on the belief-base and preference assumptions.

## 6. Reason maintenance systems overview

**Source:** *Reason Maintenance Systems: Tools for Foundations-Based Belief Revision*. Wiley Encyclopedia of Cognitive Science. https://onlinelibrary.wiley.com/doi/abs/10.1002/9780470050118.ecse440

The overview distinguishes justification-based TMS approaches (JTMS/LTMS) from assumption-based approaches (ATMS/MBR). In one family, each belief is associated with direct justifications; in another, beliefs are associated with minimal assumption sets from which they follow.

**AL-443 consequence:** represent both local justification links and assumption-context membership where needed. Do not assume one dependency representation covers every revision task.

**Limitations:** this is an overview of representative approaches; exact semantics and complexity depend on formalism.

## 7. Resource-bounded belief change

**Source:** Stanford Encyclopedia of Philosophy. *Logic of Belief Revision*, section on resource-bounded belief change. https://plato.stanford.edu/archives/fall2024/entries/logic-belief-revision/

The entry notes that standard AGM models idealize reasoners with unlimited cognitive capacity, while later approaches consider finite capacity and finite belief bases.

**AL-443 consequence:** every diagnosis, dependency traversal, candidate enumeration and consolidation process needs resource bounds, checkpointing and explicit PARTIAL/INCOMPLETE status. Never equate bounded failure to find a repair with proof that no repair exists.

**Limitations:** the entry surveys a field rather than prescribing one engineering budget or implementation.

## 8. Research-to-specification trace

| Source | Contribution | AL-443 design consequence | Evidence boundary |
|---|---|---|---|
| R31-01 | expansion, contraction, revision and formal postulates | distinct named revision operations | normative formal theory |
| R31-02 | justifications and dependency-directed backtracking | dependency closure and selective impact | classical TMS |
| R31-03 | assumption sets and multiple contexts | branch-preserving conflict handling | ATMS formalism |
| R31-04 | dependency computation from inference | formal lineage and automatic impact graph | particular implementation |
| R31-05 | order effects and reconsideration | consolidation/restoration review | finite belief-base method |
| R31-06 | JTMS/LTMS vs ATMS/MBR | multiple dependency representations | field overview |
| R31-07 | bounded belief change | checkpoints and incomplete outcomes | surveyed approaches |

## 9. Falsifiable design hypotheses

1. Explicit operation typing will reduce accidental destructive overwrites compared with undifferentiated update operations.
2. Dependency-aware impact analysis will reduce unnecessary recomputation while preserving all known affected descendants.
3. Assumption-context branches will reduce invalid cross-context inference compared with a single flattened belief base.
4. Revision certificates will improve independent reconstruction of why a proposition changed status.
5. Consolidation will identify some operation-order artifacts that immediate one-step revision does not reveal.
6. Explicit incomplete statuses will reduce false claims of global coherence under resource limits.

These hypotheses require controlled finite belief bases, inconsistent inputs, temporal/contextual fixtures, dependency graphs, concurrency tests, independent checkers, resource-bounded runs and independent replication. No experiment was performed for this dossier.

## 10. Open research questions

- Which AGM postulates are suitable for the chosen finite belief-base representation?
- Should multiple incomparable successor states be kept or escalated, and under which task policy?
- How can dependency graphs remain complete when rules, sources and schemas are versioned independently?
- How can the system avoid combinatorial explosion in assumption contexts and minimal inconsistent subsets?
- How should epistemic entrenchment interact with source quality, domain authority and temporal validity without collapsing them?
- How can revision be transactionally coordinated across multiple canonical stores?
- What is the correct retention and privacy policy for superseded, retracted and disputed information?

**Research status:** source-grounded design synthesis. No systematic meta-analysis, new experiment, implementation, SQL migration, local runtime validation or independent reproduction was performed.
