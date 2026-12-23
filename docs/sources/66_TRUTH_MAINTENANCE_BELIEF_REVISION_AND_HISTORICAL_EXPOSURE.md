# Research 66 — Truth Maintenance, Belief Revision, Dependency-Directed Reconsideration and Historical Exposure

**Research ID:** 66  
**Related architecture:** AL-AR04-367  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

How can a reasoning system preserve the reasons and dependencies of its beliefs when new information invalidates earlier assumptions, and what follows when those beliefs have already influenced decisions or been communicated to consumers?

Research 66 supports the separation of (a) belief revision, (b) dependency impact, (c) historical provenance and (d) post-delivery correction obligations. It does not establish a universal correction policy or prove that every changed belief requires contacting every previous consumer.

## 2. Doyle (1979): A Truth Maintenance System

Jon Doyle. *A Truth Maintenance System*. Artificial Intelligence, 12(3), 231–272 (1979).  
https://doi.org/10.1016/0004-3702(79)90008-0

Doyle describes a subsystem that records reasons for program beliefs and revises the currently supported belief set when new discoveries conflict with earlier assumptions. Justifications also support explanation and dependency-directed backtracking.

**Engineering implication:** a revision cannot be interpreted safely from the final claim alone. The assumptions and justifications that supported the claim at the time must remain available so downstream reasoning can identify which conclusions depended on them.

**Boundary:** TMS maintenance of computational belief state does not by itself specify how to identify already delivered outputs, determine recipient exposure or issue external corrections.

## 3. Doyle (1978): Truth Maintenance Systems for Problem Solving

Jon Doyle. *Truth Maintenance Systems for Problem Solving*. MIT AI Technical Report 419 (1978).  
https://dspace.mit.edu/entities/publication/c76b7ef0-47a3-4afc-b12b-6c8a0c90898a

The report explains that recorded justifications allow incremental updates when assumptions are retracted or new information appears, and make it possible to pinpoint which assumptions support a belief.

**Engineering implication:** preserve exact support lineage and distinguish a base assumption from a derived claim. The output's provenance should identify the exact belief revision against which it was produced.

**Boundary:** incremental belief maintenance is not an external delivery or notification protocol.

## 4. de Kleer (1986): An Assumption-Based TMS

Johan de Kleer. *An Assumption-Based TMS*. Artificial Intelligence, 28(2), 127–162 (1986).  
https://doi.org/10.1016/0004-3702(86)90080-9

The paper develops assumption-set reasoning and supports multiple contexts, allowing several potential solutions to coexist and be reconsidered.

**Engineering implication:** historical and alternative contexts must not be collapsed into one current truth label. A prior output can be reconstructed under its historical assumption context while the current model uses a revised context.

**Boundary:** the paper's multiple-context semantics do not provide a recipient identity model or correction workflow.

## 5. Martins & Shapiro (1988): A Model for Belief Revision

João P. Martins and Stuart C. Shapiro. *A Model for Belief Revision*. Artificial Intelligence, 35(1), 25–79 (1988).  
https://doi.org/10.1016/0004-3702(88)90031-8

The work studies logic and implementation for belief revision, including automatically computed dependencies among propositions and assumption-set manipulation.

**Engineering implication:** when the system receives a changed premise, it should rely on canonical dependency semantics rather than infer consequences from text similarity or a manually guessed list. AL-367 therefore consumes impact closure from AL-065/AL-355 and focuses on the historical outputs that closure says may have been exposed.

**Boundary:** belief revision semantics alone do not decide whether a historical user-facing output needs a correction.

## 6. Johnson & Shapiro (2005): Dependency-Directed Reconsideration

Frances L. Johnson and Stuart C. Shapiro. *Dependency-Directed Reconsideration: Belief Base Optimization for Truth Maintenance Systems*. AAAI 2005.  
https://aaaipress.org/Library/AAAI/2005/aaai05-050.php

The paper defines reconsideration to reduce order effects in sequences of belief changes. Previously retracted beliefs may become eligible again when the reasons for their removal no longer hold; dependency-directed reconsideration can limit work to affected portions.

**Engineering implication:** correction and supersession chains must preserve exact predecessors and not assume that one later revision permanently settles every earlier branch. If a later revision reverses or qualifies an earlier one, the system must preserve the sequence and reassess affected exposure.

**Boundary:** reconsideration of a belief base is not the same as recalling or correcting already delivered artifacts.

## 7. Truth Maintenance and dependency network foundations

Doyle's IJCAI paper *A Glimpse of Truth Maintenance* (1979) describes recording reasons for beliefs and dependency-directed backtracking.  
https://ijcai.org/proceedings/1979/51

The paper distinguishes assumptions and justifications, and explains how contradictions can be traced to supporting assumptions. This is relevant to tracing which premise revisions may affect derived claims.

**Engineering implication:** the system must preserve the original support path and not overwrite it with a later explanation. The later correction is a new artifact linked to the earlier one.

## 8. Synthesis for IThink

1. Preserve exact historical claim, evidence and assumption versions.
2. Keep the historical truth context separate from present applicability.
3. Use canonical dependency owners for impact closure; do not build a parallel dependency graph.
4. Distinguish the fact that an output was generated from the fact that it was delivered or consumed.
5. Do not infer human reading or reliance from transport-level delivery receipts.
6. Preserve unknown exposure when telemetry is absent or partial.
7. Evaluate outputs, recipients, claims and actions separately.
8. A correction obligation is not authorization to contact a recipient.
9. A correction candidate must bind to exact original output and exact changed claim.
10. A correction proposal, approval, dispatch, delivery and acknowledgement are separate events.
11. Preserve the full correction chain and the original output.
12. An action already executed may require mitigation even when an output correction is impossible.
13. A new revision may change only the scope/status and not make a prior historical statement false.
14. A later reversal or reconsideration must not erase prior correction history.
15. No audit can prove universal non-exposure when owner telemetry is incomplete.

## 9. Mapping to AL-367

AL-367 consumes:
- AL-131 revision and epistemic status records;
- AL-065/AL-272-76/AL-355 impact closure;
- AL-130 provenance and trace;
- AL-149/238 event identity and ordering;
- AL-274 claim-to-text and response lifecycle;
- AL-335 consumer eligibility;
- AL-340 cross-owner claim/status continuity;
- AL-330 change and post-change lifecycle;
- canonical delivery, execution, action and outcome receipts.

It checks whether known prior outputs and actions are reconciled with the change, whether correction obligations remain visible, and whether owner-issued correction completion is accurately represented.

It does not issue corrections, notify users, alter prior outputs, change beliefs, traverse dependency graphs, reverse external actions or declare a claim true.

## 10. Evidence boundary

The cited work supports recorded justifications, dependency-aware belief revision, multiple contexts and reconsideration after sequences of changes. AL-367 is a proposed engineering assurance layer extending those ideas to already externalized outputs. The extension requires owner review, precise delivery/event contracts, fixtures, experiments and independent validation. No runtime tests, recipient integrations, correction delivery tests or external action mitigations were executed.
