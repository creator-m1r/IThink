# Research 67 — Paraconsistent Reasoning, Truth Maintenance and Context-Bounded Inference

**Research ID:** 67  
**Related architecture:** AL-AR04-368  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

How can a reasoning system operate on information that may contain contradictions without allowing inconsistency to entail arbitrary conclusions, and how should such reasoning remain bounded when claims move between distinct contexts and downstream consumers?

Research 67 supports three design requirements:
1. inconsistency must be represented explicitly and must not cause triviality;
2. the reasoning semantics and assumptions must be explicit for each query;
3. context transitions and belief revision must preserve their own provenance and scope.

The research does not establish one universally correct paraconsistent logic for every IThink domain. A particular logic fragment must be selected and validated by its canonical owner.

## 2. Paraconsistent logic — Stanford Encyclopedia of Philosophy

*Paraconsistent Logic*. Stanford Encyclopedia of Philosophy, substantive revision 17 April 2026.  
https://plato.stanford.edu/entries/logic-paraconsistent/

The entry defines paraconsistency by non-explosiveness: from (A) and (
eg A), an arbitrary unrelated (B) does not follow as a general consequence. It also emphasizes that paraconsistency is a property shared by a diverse family of logics, not one unique formal system.

It discusses automated reasoning and databases, where inconsistent information can arise through data entry errors or multiple sources. Hidden contradictions can otherwise produce spurious answers.

**Engineering transfer:** IThink must not assume that one contradiction makes the entire knowledge base unusable, nor may it allow that contradiction to justify arbitrary unrelated conclusions. AL-368 checks whether a consumer respects the exact logic semantics supplied by AL-272-59.

**Boundary:** the encyclopedia entry is a survey, not a selection of one formal calculus for every domain. It does not prove that a particular IThink adapter is sound.

## 3. Doyle (1979): A Truth Maintenance System

Jon Doyle. *A Truth Maintenance System*. Artificial Intelligence, 12(3), 231–272 (1979).  
https://doi.org/10.1016/0004-3702(79)90008-0

Doyle describes recording reasons for program beliefs, revising assumptions after discoveries, dependency-directed backtracking and constructing explanations of actions.

**Engineering transfer:** query outputs need traceable premise/assumption lineage. A consumer must not detach a conclusion from the assumptions and justification that made it valid.

**Boundary:** truth maintenance does not itself specify every downstream query adapter, natural-language realization or action authorization protocol.

## 4. de Kleer (1986): An Assumption-Based TMS

Johan de Kleer. *An Assumption-Based TMS*. Artificial Intelligence, 28(2), 127–162 (1986).  
https://doi.org/10.1016/0004-3702(86)90080-9

The work develops reasoning with assumption sets and multiple potential contexts, enabling context switching and parallel consideration of alternatives without reducing every candidate to one current answer.

**Engineering transfer:** alternatives must remain associated with their assumption sets. A conclusion valid in one branch must not silently be reused in another branch after the assumptions are discarded.

**Boundary:** ATMS semantics do not directly prescribe IThink's runtime architecture or its owner-specific context identifiers.

## 5. Reason Maintenance Systems overview

*Reason Maintenance Systems: Tools for Foundations-Based Belief Revision*. Wiley Encyclopedia of Cognitive Science.  
https://doi.org/10.1002/9780470050118.ecse440

The overview distinguishes single-context JTMS/LTMS approaches, where beliefs retain direct justifications, from multiple-context ATMS/MBR approaches, where beliefs are associated with minimal assumption sets from which they can be inferred.

**Engineering transfer:** the audit must inspect the semantic interface between single-context and multi-context consumers. A context transition is not just a changed label; it changes the assumptions under which a derivation is supported.

**Boundary:** this classification does not establish that IThink should replace its existing AL-272-59 design with a new TMS.

## 6. Multiple-context planning within a truth-maintenance system

A. D. Bray, C. J. Hinde, P. J. Herbert, D. M. Temple and D. Round. *Multiple context planning within a truth-maintenance system*. Knowledge-Based Systems, 6(2), 95–102 (1993).  
https://doi.org/10.1016/0950-7051(93)90024-N

The paper explores planning with properties of available operations and decomposition into specialist subproblems within a multiple-context truth-maintenance framework.

**Engineering transfer:** planning consumers can depend on context-specific assumptions produced by specialist reasoning. Cross-context planning handoffs therefore need explicit context and assumption receipts.

**Boundary:** a manufacturing planning demonstration is not evidence that the same representation is sufficient for all cognitive domains.

## 7. Giordano & Martelli (1995): dependency-directed backtracking

Laura Giordano and Alberto Martelli. *A Logical Characterization for Truth Maintenance Systems with Dependency-Directed Backtracking*. Journal of Logic and Computation, 11(1), 11–46 (1995).  
https://doi.org/10.1111/j.1467-8640.1995.tb00022.x

The work gives logical characterizations of justification-based TMS and dependency-directed backtracking, relating justifications, three-valued labeling and abductive frameworks.

**Engineering transfer:** when a downstream result fails, its derivation and assumptions should allow the responsible conflict/defeater boundary to be localized. The audit should preserve exact proof/derivation trace references rather than invent a new backtracking engine.

**Boundary:** logical characterization is not an empirical guarantee that a runtime trace is complete.

## 8. Belief revision under inconsistent information

The SEP entry discusses the limits of standard classical belief-revision approaches for inconsistent belief sets and surveys paraconsistent approaches. This is important because rational systems may retain unresolved disagreement when available evidence supports both a proposition and its negation.

**Engineering transfer:** do not force every cognitive context into one globally consistent Boolean database. Preserve conflicting support and refutation states and require query semantics that prevent unrelated inference.

**Boundary:** tolerating inconsistency is not the same as accepting contradictions without scrutiny. Evidence arbitration, scope checks, provenance and abstention remain necessary.

## 9. Synthesis for IThink

1. Every query pins its consumer, context, snapshot, logic semantics and version.
2. Every inference premise retains the context and assumptions under which it is applicable.
3. Contradiction does not license arbitrary unrelated conclusions.
4. Four-valued states must not be collapsed into Boolean truth without an explicit semantics-preserving contract.
5. BOTH is not an unconditional truth verdict; NEITHER is not falsity.
6. Unknown, missing, inaccessible, not queried and false remain distinct.
7. A context-specific result does not become globally applicable when passed to another consumer.
8. A context transition requires an explicit compatibility/transfer receipt.
9. Defeaters, exceptions, qualifiers, modality, polarity and quantifier scope must survive each handoff.
10. An inference trace must identify its premises, rules, transformations and exclusions.
11. Resource exhaustion or incomplete trace coverage cannot be labelled complete.
12. Query caches must be bound to exact query, consumer, context, snapshot, logic and policy versions.
13. Open-world and closed-world assumptions must not be silently interchanged.
14. Retrieval, response construction and planning consumers require separate conformance checks.
15. A positive finite audit is not a proof of universal logical soundness.

## 10. Mapping to AL-368

AL-368 consumes:
- AL-237 conflict/anomaly findings;
- AL-272-59 conflict/arbitration/four-valued query semantics and abstention;
- AL-335 consumer-context compatibility;
- AL-339 contextual retrieval and reconstruction;
- AL-098 abstraction and transfer applicability;
- AL-054 evidence synthesis/dependence;
- AL-340 claim lineage/status;
- AL-352 consolidation-fidelity receipts;
- AL-274 response construction and claim binding;
- AL-129 branch/merge outcomes;
- AL-130 provenance and replay;
- AL-131 belief/hypothesis lifecycle;
- AL-356 execution conformance.

It checks whether runtime consumers respect those receipts and preserve the declared logic/context boundary. It does not perform contradiction detection, arbitration, belief revision, context merge, retrieval, response generation or planning.

## 11. Research limitations

The cited work supports non-explosive reasoning, recorded justifications, assumption-set contexts and dependency-directed reconsideration. It does not prove that a finite negative-test suite establishes global soundness. AL-368 therefore reports only bounded assurance within pinned query and logic fragments, and requires owner review before any runtime contract is considered authoritative.
