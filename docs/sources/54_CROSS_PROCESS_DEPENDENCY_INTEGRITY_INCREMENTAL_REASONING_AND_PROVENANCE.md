# Research 54 — Cross-Process Dependency Integrity, Incremental Reasoning Maintenance & Provenance-Aware Reassessment

**Research ID:** 54  
**Target:** AL-AR04-355 — Cross-Process Reasoning Dependency Integrity Audit  
**Status:** RESEARCH_GROUNDED / TRANSFER_LIMITS_EXPLICIT

## 1. Research question

How can a system determine which derived conclusions, intermediate representations, decisions and downstream cognitive operations are affected when an upstream fact, evidence item, assumption, algorithm, rule, context or version changes? How can it avoid both under-invalidation (stale conclusions survive) and over-invalidation (unrelated work is repeated), while preserving alternative derivations, recursive dependencies, historical snapshots and uncertainty?

This research informs a read-only audit across existing IThink dependency and reasoning owners. It does not create another dependency graph, provenance store, invalidation engine, scheduler or reasoning runtime.

## 2. Research sources and findings

### 2.1. Datalog materialisation maintenance: additions and deletions have different semantics

Motik, B., Nenov, Y., Piro, R. & Horrocks, I. (2019). *Maintenance of Datalog Materialisations Revisited*. Artificial Intelligence, 269, 76–136. DOI: 10.1016/j.artint.2018.12.004.  
https://doi.org/10.1016/j.artint.2018.12.004  
Open access record: https://ora.ox.ac.uk/objects/uuid:5b988e72-5128-4c40-b9a2-81d6597dc748

The paper studies maintaining materialised consequences after explicit fact changes. It compares counting-based and Delete/Rederive approaches and introduces approaches for recursive rules and facts with multiple derivations. The abstract emphasizes that full rematerialisation can be inefficient, while deletion requires careful identification of facts no longer derivable.

**Architecture transfer:** insertion, deletion and rule changes must not be treated as identical events. A conclusion with multiple independent derivations must not be retracted merely because one support path disappears. Recursive dependencies require explicit semantics and tests; a simple acyclic topological pass is not a universal solution.

**Limit:** Datalog materialisation algorithms do not directly define the semantics of IThink's scientific hypotheses, beliefs, decisions or cognitive operations. They inform algorithmic design only where formal rule semantics and supported derivation contracts exist.

### 2.2. Dependency DAG scheduling: execute a consumer only after changed inputs are ready

Moseley et al. *A Scheduling Approach to Incremental Maintenance of Datalog Programs*.  
https://www.andrew.cmu.edu/user/moseleyb/papers/datalog.pdf

The work models incremental computation as a directed acyclic task graph. Changed source nodes activate dependents; downstream tasks should run only after their inputs are up to date, and an activated task should not be needlessly executed multiple times in one update wave.

**Architecture transfer:** a cognitive dependency scheduler should distinguish affected, ready, blocked and already recomputed nodes. It should deduplicate work by exact task/version and wait until all required changed inputs have reached a consistent snapshot.

**Limit:** a DAG scheduler assumes a suitable task dependency model. It does not resolve semantic cycles or determine whether an epistemic claim is still true.

### 2.3. Incremental compiler dependency tracking: record actual reads, not guessed relationships

Rust Compiler Team (2016). *Incremental Compilation*.  
https://blog.rust-lang.org/2016/09/08/incremental.html

The compiler describes recording dependency relationships when a computation accesses input data, allowing changes to invalidate affected derived artifacts rather than rebuilding everything.

**Architecture transfer:** where a cognitive operation reads versioned inputs, the dependency should be captured at the access/operation boundary, with exact versions and a deterministic operation identity. Static declarations and observed runtime reads should remain distinguishable.

**Limit:** compiler query dependencies are more constrained than human-like reasoning, probabilistic inference or evolving knowledge. Read tracking alone does not capture every semantic dependency, hidden assumption or causal relation.

### 2.4. Information graphs: distinguish deductive, abductive, causal and evidential relations

Wieten, R., Bex, F., Prakken, H. & Renooij, S. (2021). *Information graphs and their use for Bayesian network graph construction*. International Journal of Approximate Reasoning. DOI: 10.1016/j.ijar.2021.06.007.  
https://doi.org/10.1016/j.ijar.2021.06.007

The paper formalizes interplay between deductive and abductive inference, and causal and evidential information. It imposes constraints on inference over information graphs and studies their use as an intermediate representation for Bayesian network construction.

**Architecture transfer:** dependency edge types must not be collapsed into one generic "depends on" relation. Evidence support, causal influence, logical derivation, abductive explanation and operational consumption have different meanings and different propagation rules.

**Limit:** an information graph is a formal representation with assumptions; its edge constraints cannot be copied into every IThink domain without owner-approved semantics.

### 2.5. Provenance-guided rollback: use derivation history to localize repairs

*Provenance Guided Rollback Suggestions*. Theory and Practice of Logic Programming.  
https://www.cambridge.org/core/journals/theory-and-practice-of-logic-programming/article/provenance-guided-rollback-suggestions/B95F33BD5A3D55E58F8B4A68F4437595

The publication describes incremental provenance and provenance-guided localization/rollback suggestions for debugging Datalog computations, including succinct proof trees and empirical evaluation.

**Architecture transfer:** when a downstream result is suspect, preserve derivation provenance so an audit can localize candidate causes and suggest the smallest review boundary. A repair suggestion is not an authorized rollback or automatic belief revision.

**Limit:** program debugging and knowledge revision are not identical; provenance paths identify recorded derivations, not every semantic or causal influence.

## 3. Synthesis into engineering constraints

1. A dependency edge has a typed meaning, direction, exact endpoint identity/version, scope, conditions and provenance.
2. derived_from, supported_by, contradicted_by, causes, uses, constrained_by, assumes, transformed_by and consumed_by are not interchangeable.
3. Static declared dependencies and observed runtime reads are separate evidence classes.
4. Every operation records the exact input versions it consumed.
5. Dependency completeness is relative to a declared observation boundary; unobserved implicit assumptions remain a known limitation.
6. Addition, deletion, replacement, rule change, schema change, context change and policy change are distinct change classes.
7. Removal of one support path does not invalidate a conclusion with another valid independent derivation.
8. Alternative derivations and joint premises must be represented distinctly.
9. Recursive dependencies require strongly connected component or fixed-point-aware handling; a DAG-only scheduler must reject or delegate cyclic components.
10. A graph cycle is not automatically a logical contradiction, infinite loop or causal feedback loop.
11. Invalidation means "review/recompute required", not "false".
12. Recompute only after all required changed inputs are pinned to a consistent snapshot.
13. An operation is not recomputed twice for the same exact input/version/policy tuple in one update wave unless the contract explicitly allows iteration.
14. Historical conclusions retain their historical dependency snapshot; new evidence does not rewrite past reasoning.
15. Partial scans, limits and inaccessible owner stores must be explicit; incomplete closure cannot be called complete.
16. Propagation policies are relation- and owner-specific; not every dependency edge propagates truth invalidation.
17. Incremental output must be comparable to a full recomputation under the same semantics, where such a reference computation is defined.
18. Provenance paths support localization, but do not alone prove truth or causality.
19. Repair, rollback, belief revision and decision reversal remain separate governed owner operations.
20. The audit itself is read-only and does not execute cognitive operations or mutate canonical knowledge.

## 4. Canonical owner boundaries

- AL-065: knowledge validity dependency graph, impact propagation, decision reassessment and safe retirement.
- AL-272-65: scientific dependency and invalidation semantics.
- AL-272-76: exact ObjectRef dependency index, transitive impact analysis and governed revalidation routing.
- AL-130: cognitive trace provenance and deterministic replay.
- AL-334: cross-owner state-transition and invariant-dependency contract audit.
- ALG-LOGIC-005 / KnowledgeDependencyImpactAnalyzer: persisted knowledge dependency impact traversal.
- ALG-EXPR-DEP-001 / ExpressionDependencyAnalyzer: expression-level variable dependency extraction and SCC analysis.
- AL-129: parallel branch reconciliation and deterministic merge.
- AL-330: governed knowledge/model revision lifecycle.
- AL-355: read-only audit of cross-process dependency declarations, observed input use, propagation semantics, alternative support, snapshot consistency, invalidation completeness and incremental/full-recompute equivalence.

AL-355 must not create a second graph or replace any of these owners.

## 5. Open research questions

- Which cognitive operation boundaries can record actual versioned reads reliably?
- Which current dependency edges are static declarations versus runtime-observed dependencies?
- How are joint premises and alternative derivations represented in every owner schema?
- Which recursive dependencies have a canonical fixed-point contract?
- Can the existing impact analyzers expose scan completeness, truncation and exact snapshot tokens consistently?
- How can a full recomputation oracle be constructed for a representative subset of cognitive operations?
- Which owner has authority to approve relation-specific propagation rules?
- How are cross-process dependency cycles distinguished from domain feedback loops?

## 6. References

1. Motik et al. (2019), *Maintenance of Datalog Materialisations Revisited*: https://doi.org/10.1016/j.artint.2018.12.004
2. Moseley et al., *A Scheduling Approach to Incremental Maintenance of Datalog Programs*: https://www.andrew.cmu.edu/user/moseleyb/papers/datalog.pdf
3. Rust Compiler Team (2016), *Incremental Compilation*: https://blog.rust-lang.org/2016/09/08/incremental.html
4. Wieten et al. (2021), *Information graphs and their use for Bayesian network graph construction*: https://doi.org/10.1016/j.ijar.2021.06.007
5. *Provenance Guided Rollback Suggestions*, Theory and Practice of Logic Programming: https://www.cambridge.org/core/journals/theory-and-practice-of-logic-programming/article/provenance-guided-rollback-suggestions/B95F33BD5A3D55E58F8B4A68F4437595

These sources motivate typed dependency semantics, incremental maintenance, scheduling and provenance-aware localization. They do not prove that a single generic dependency algorithm can correctly govern all cognitive, causal, epistemic and operational relations.
