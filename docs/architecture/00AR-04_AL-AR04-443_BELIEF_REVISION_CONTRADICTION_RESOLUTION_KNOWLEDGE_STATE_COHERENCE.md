# AL-AR04-443 — Belief Revision, Contradiction Resolution & Knowledge-State Coherence

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-442 Reasoning Engine, Multi-Step Inference & Logical Thought Construction.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-443 specifies how the single IThink Cognitive Identity detects, represents, diagnoses and manages changes in its accepted, provisional, disputed and hypothetical knowledge state when new information arrives, existing premises are challenged, rules change, sources are corrected, time/context changes or reasoning dependencies become invalid.

The core capability is **controlled knowledge-state change with complete historical and dependency traceability**. The system must know not only which proposition is currently accepted in a particular context, but also:
- which sources and observations support it;
- which assumptions and inference steps depend on it;
- which alternatives were considered;
- which contradictions or exceptions are unresolved;
- why one version was accepted, suspended, retracted, superseded or retained as disputed;
- which downstream conclusions must be invalidated or recomputed;
- what was believed under an earlier state and why;
- whether a change is local to one context, domain, time interval or hypothetical branch;
- what evidence would justify a future restoration or further revision.

AL-443 is not a command to force the entire knowledge base into one globally consistent set. It is a controlled revision and coherence capability that preserves disagreement when the evidence or semantics do not justify resolution.

## 2. Scope and non-goals

AL-443 owns the **revision process**: change requests, conflict diagnosis, revision candidate generation, dependency impact analysis, belief-state transition validation, selective invalidation, restoration eligibility, temporal/contextual reconciliation, revision audit and coherence reporting.

AL-443 does not own:
- canonical entity, proposition, source, rule or World Model storage;
- durable knowledge governance or approval of canonical promotion;
- primary inference-rule execution and proof construction;
- scientific study design or empirical evidence adjudication;
- semantic interpretation of ambiguous language;
- strategic importance or goal selection;
- executive scheduling, working-memory storage or attentional allocation;
- causal-model construction or physical-world truth.

It coordinates with those owners through versioned contracts. It must not create a duplicate knowledge graph, second World Model or shadow long-term memory.

## 3. Architectural ownership

| Owner | Canonical responsibility | AL-443 interaction |
|---|---|---|
| AL-073 | one unified Cognitive Identity/runtime | every revision is a state transition of the same mind, not a separate agent's opinion |
| AL-103 / AL-436 | language grounding, semantic integration and meaning | request semantic clarification; never resolve lexical ambiguity by belief ranking |
| AL-105/107 and source services | source identity, provenance and evidence records | consume immutable source lineage and source corrections |
| AL-113 / AL-423 | canonical cognitive/world state | request versioned state reads and submit governed state-change proposals |
| AL-118 | retrieval | retrieve affected facts, prior states, dependencies and historical revisions |
| AL-120 | typed bindings and constraints | validate type, unit, identity, scope and constraint compatibility |
| AL-179 / AL-437 | categories, abstraction and hierarchical generalization | request category/rule impact analysis; do not silently rewrite ontologies |
| AL-180 | structural analogy mapping | receive mapping revisions and invalidate dependent analogical conclusions |
| AL-247–250 / AL-095/100 | causal/internal models and experimentation/transfer | consume model-version changes and route causal disputes to owners |
| AL-413 | durable knowledge governance | authorize durable promotion, canonical correction, merge and retention policy |
| AL-417 | real-world observation/action lifecycle | consume verified observations and ensure revision never rewrites physical action history |
| AL-418 | episodic/temporal memory | preserve what was observed, inferred and believed at each episode/time |
| AL-420 | workflow orchestration | schedule revision workflows, external coordination and completion |
| AL-421 | claim quality, evidence and calibration | consume source/claim quality assessments; do not invent evidence grades |
| AL-427 | value evaluation and strategic choice | supply priorities for resource allocation; never determine truth by usefulness |
| AL-429 | scientific discovery, hypothesis testing and evidence synthesis | adjudicate scientific evidence and scientific theory change |
| AL-434 | homeostasis and hardware resource budgets | provide bounded compute/storage constraints; resource exhaustion cannot silently discard history |
| AL-435 | epistemic self-state/metacognition | consume revision outcomes for global self-state; AL-443 emits local revision diagnostics |
| AL-438 | curiosity and anomaly/opportunity discovery | receive unresolved contradictions/anomalies as possible research opportunities |
| AL-439 | attention | allocate attention to consequential conflicts and changed evidence |
| AL-440 | working memory/context continuity | maintain active revision task context and checkpoints |
| AL-441 | executive cognitive control | sequence revision operations and maintain revision goals |
| AL-442 | inference and argument construction | provide derivations, arguments, counterexamples and exact dependency graph |
| AL-443 | belief revision and knowledge-state coherence | own revision semantics, conflict diagnosis, dependency-aware change and coherence audit |

### Boundary rules

1. A proposition's canonical identity remains with the proposition/World Model owner; AL-443 references IDs and versions.
2. A source correction changes source metadata/version and triggers impact analysis; it does not erase the old source snapshot or observation.
3. An epistemic revision changes what the system accepts, supports or treats as unresolved. It does not change the historical fact that a prior belief or decision existed.
4. A contradiction is a diagnostic condition, not an instruction to delete one side.
5. The system may maintain locally inconsistent evidence sets while preventing invalid conclusions from propagating.
6. AL-443 proposes revision candidates; AL-413 or the relevant canonical owner authorizes durable canonical mutation.
7. Scientific theory revision and empirical adjudication remain AL-429-governed.
8. Semantic reinterpretation remains AL-103/436-governed.
9. Rule and proof recomputation remains AL-442-governed; AL-443 requests and tracks it.
10. Executive sequencing, attention, working-state storage and strategic priority remain AL-441/439/440/427-owned respectively.
11. Physical observations and actions are append-only historical events under AL-417/418 contracts; later interpretation may change, event history does not.
12. Multiple contexts/hypotheses are state branches within one Cognitive Identity, not autonomous minds.

## 4. Operational definitions

- **Belief state:** a versioned, context-indexed epistemic state describing accepted, provisional, disputed, rejected, suspended and unknown propositions under explicit policies.
- **Belief base:** finite explicit set of base propositions, assumptions, rules or commitments from which further consequences may be derived. It is not necessarily logically closed.
- **Belief set:** logically closed set of propositions under a declared consequence relation.
- **Expansion:** addition of information without deliberate removal of existing commitments; consistency is not guaranteed unless separately checked.
- **Contraction:** removal/withdrawal of a commitment while preserving as much of the remaining state as the chosen policy requires.
- **Revision:** incorporation of new information while managing conflicts with prior commitments under declared revision policy.
- **Consolidation:** repair/normalization of a state after a sequence of changes, potentially reconsidering prior withdrawals.
- **Epistemic entrenchment:** an explicit ordering/partial ordering of commitments by resistance to contraction under a declared policy; it is not truth, moral worth or a universal confidence score.
- **Revision policy:** named, versioned procedure determining admissible change, priority constraints, conflict handling and retention.
- **Revision input:** new or corrected proposition, source, rule, model, observation, scope, interpretation or explicit withdrawal request.
- **Revision candidate:** proposed successor state, including retained, added, withdrawn, suspended and unresolved commitments.
- **Conflict:** a detected incompatibility, evidential disagreement, semantic mismatch, temporal mismatch, source disagreement, rule conflict or constraint violation.
- **Logical contradiction:** incompatible propositions under the same formal interpretation, scope, time, modality and context.
- **Apparent contradiction:** conflict caused by different meanings, scopes, units, identities, times, modalities or source definitions.
- **Epistemic conflict:** incompatible support, provenance or claim status that need not be a strict logical contradiction.
- **Inconsistency set:** a minimal or otherwise characterized subset of commitments/assumptions that jointly violates a declared consistency condition.
- **Minimal inconsistent subset (MIS):** an inconsistent subset whose proper subsets are consistent under the same semantics.
- **Maximal consistent subset (MCS):** a consistent subset not properly contained in another consistent subset of the considered base.
- **Conflict diagnosis:** identification of the propositions, assumptions, rules, scopes and dependency paths responsible for a conflict.
- **Revision footprint:** all state elements and derived conclusions potentially affected by a revision input.
- **Dependency closure:** transitive set of conclusions, arguments, decisions or models depending on a changed item.
- **Retraction:** withdrawal of an epistemic commitment or inference result; it does not delete the historical record.
- **Suspension:** temporary withholding of acceptance while preserving the proposition and its evidence for later review.
- **Supersession:** designation of a newer version as current for a specified scope while retaining the prior version and history.
- **Restoration:** reconsideration and possible reinstatement of a previously withdrawn/suspended commitment when its defeat condition no longer holds.
- **Epistemic status:** typed status such as ACCEPTED, PROVISIONAL, DISPUTED, SUSPENDED, WITHDRAWN, SUPERSEDED, REJECTED, UNKNOWN or CONTEXTUAL.
- **Truth status:** a claim's status under declared semantics/evidence policy; not identical to acceptance or usefulness.
- **Source reliability:** a source-specific, context-sensitive quality assessment owned by evidence governance; not a fixed property transferable to every claim.
- **Revision trigger:** event that may require reconsideration: new evidence, correction, contradiction, rule change, temporal expiry, source retraction, type/schema change or dependency invalidation.
- **Revision transaction:** bounded, auditable state transition with preconditions, candidate, validation, authorization, commit or abort.
- **Atomicity:** either the governed revision transition is committed as a complete version or it is not committed; partial state must not masquerade as final.
- **Historical snapshot:** immutable record of a prior state and its supporting assumptions, sources, rules and revision policy.
- **Temporal validity:** interval during which a proposition is applicable in the modeled world.
- **Epistemic validity interval:** interval during which the system had a particular evidence/acceptance basis; distinct from world-time validity.
- **Context branch:** explicitly scoped alternative interpretation, hypothesis set, domain, jurisdiction, task or counterfactual state.
- **Coherence:** a set of declared compatibility, dependency, temporal, provenance and policy conditions satisfied by a state; not a guarantee of universal truth.
- **Local coherence:** coherence within a declared subset/context/domain.
- **Global coherence report:** summary of local coherence and unresolved cross-context links; not a demand that all propositions be globally consistent.
- **Revision debt:** accumulated unresolved conflicts, stale dependencies, pending owner decisions and unprocessed revision triggers.
- **Change impact:** expected and observed effect of a revision on dependent propositions, arguments, models, explanations and decisions.
- **Revision explanation:** human-readable account of what changed, why, under which policy, what remained unresolved and which dependents were affected.
- **Reversibility:** ability to reconstruct a prior epistemic state from retained snapshots and event history, subject to governance/retention policy.
- **Merge:** governed integration of compatible state branches with explicit handling of conflicts and duplicated dependencies.
- **Branch divergence:** difference between two scoped belief states or revision histories.
- **Revision certificate:** machine-readable and independently inspectable record of input, policy, diagnosis, candidate, dependencies, authorization and resulting state.
- **No-op revision:** a revision request that does not change the accepted state but is retained as a processed event with reason.
- **Resource-bounded revision:** incomplete analysis under explicit compute/time limits; cannot claim full coherence or final conflict resolution.

## 5. Revision operations and formal policy

AL-443 distinguishes the classical belief-change operations commonly called expansion, contraction and revision. The AGM framework provides rationality postulates for idealized belief sets; finite belief bases, non-prioritized policies, iterated revision, paraconsistent states and resource-bounded agents require additional choices. IThink must not assume that one textbook operator is universally correct.

### 5.1 Expansion
Input is appended to the scoped belief base with source, provenance, time and status. Existing commitments are not automatically removed. A consistency diagnostic follows; if a conflict appears, the result is a conflict-bearing state or a proposed revision, according to policy.

### 5.2 Contraction
A target commitment is withdrawn from the active base under a declared contraction policy. Its source evidence and historical acceptance are retained. The system records which dependent conclusions lose support and whether alternative independent support remains.

### 5.3 Revision
A new input is incorporated while selecting which prior commitments, assumptions or defeasible conclusions must be withdrawn, suspended, scoped or retained to satisfy the declared revision policy. Selection must expose its rationale and alternatives.

### 5.4 Consolidation and reconsideration
After a sequence of revisions, the system may revisit earlier withdrawals to determine whether their original defeat conditions still apply. It must not blindly restore every previously withdrawn proposition; it checks current support, scope, dependencies and conflict policy. Operation order effects are recorded and may trigger consolidation.

### 5.5 Policy dimensions
A revision policy must declare:
- logic and consistency semantics;
- whether the base or deductively closed belief set is being revised;
- source/evidence admission contract;
- scope and context;
- priorities or entrenchment relations, if any;
- protected commitments and why they are protected;
- treatment of incomparable priorities;
- minimal-change criterion and what is minimized;
- handling of multiple equally admissible successor states;
- treatment of inconsistent information and paraconsistency;
- treatment of defaults and defeaters;
- temporal update policy;
- authority/approval requirements;
- resource limits and incomplete status;
- retention, audit and reversibility constraints.

No scalar confidence or source ranking may silently substitute for these dimensions. Incomparable priorities must remain incomparable unless an explicit owner-approved policy supplies a tie-break.

## 6. Conflict taxonomy and diagnosis

A conflict record must classify at least the following:

1. **Direct logical conflict:** p and not-p under same semantics and scope.
2. **Temporal conflict:** claims apply at different times or one is stale.
3. **Context conflict:** claims belong to different jurisdictions, tasks, domains or scenarios.
4. **Semantic conflict:** terms, predicates or definitions differ.
5. **Identity conflict:** two entities were incorrectly merged or one entity was split incorrectly.
6. **Measurement conflict:** units, calibration, instrument, method or uncertainty differ.
7. **Source conflict:** sources disagree or one is corrected/retracted.
8. **Rule conflict:** applicable rules produce incompatible results or have unresolved priority.
9. **Assumption conflict:** incompatible assumptions coexist in a branch.
10. **Model conflict:** a model version or constraint contradicts another model/observation.
11. **Provenance conflict:** a claim's lineage is missing, circular, duplicated or misattributed.
12. **Status conflict:** a proposition is simultaneously marked accepted and withdrawn under the same state version/scope.
13. **Dependency conflict:** a derived conclusion remains active after an input is invalidated.
14. **Cross-branch conflict:** alternative contexts are accidentally merged or compared as if identical.
15. **Policy conflict:** two governance/revision rules prescribe incompatible transitions.

Diagnosis proceeds from proposition identity and scope, through semantics and provenance, to rule/assumption dependencies. The engine must not jump directly from “two strings disagree” to “one is false.”

## 7. Dependency-aware change propagation

Every revised node must be linked to all downstream objects that depend on it, including:
- direct and transitive derived propositions;
- AL-442 derivations and proof/support certificates;
- arguments and defeat relations;
- generalized rules/categories owned by AL-437/179;
- analogical transfers owned by AL-180;
- causal/internal models owned by their canonical owners;
- World Model projections and dependent predictions;
- explanations, plans and decisions that cite the affected proposition;
- durable records whose current status depends on the changed item.

For each dependent object, classify impact as:
- **UNCHANGED:** no semantic/dependency effect;
- **REVALIDATE:** inputs remain but validity must be checked;
- **INVALIDATED:** required support no longer holds;
- **SUSPENDED:** insufficient information to decide;
- **RECOMPUTE:** owner must produce a new result;
- **HISTORICAL_ONLY:** retain for explanation but do not use as current support;
- **OWNER_REVIEW:** canonical owner must decide.

Propagation must be bounded and resumable. A resource limit yields PARTIAL/INCOMPLETE and a checkpoint; it must never leave a false impression that all descendants were checked.

## 8. State-transition contract

A revision transaction has these ordered phases:

1. **Receive:** register a revision trigger and immutable input identity.
2. **Snapshot:** read canonical state versions and create a revision baseline.
3. **Scope:** determine domain, entity, context, temporal and epistemic scope.
4. **Classify:** identify change type and conflict candidates.
5. **Diagnose:** establish logical, semantic, temporal, provenance and dependency causes.
6. **Generate:** construct one or more successor-state candidates under declared policy.
7. **Compare:** evaluate each candidate against policy constraints, retained evidence, minimal-change dimensions and unresolved conflicts.
8. **Impact:** compute dependency closure and downstream invalidation/revalidation plan.
9. **Validate:** check types, invariants, consistency policy, provenance, history and atomicity.
10. **Authorize:** obtain required AL-413 or canonical-owner approval.
11. **Commit:** write one versioned transition through canonical owners; otherwise abort.
12. **Propagate:** notify AL-442 and dependent owners to revalidate/recompute.
13. **Audit:** produce revision certificate, explanation and coherence report.
14. **Close or suspend:** close only when all required steps complete; otherwise preserve pending obligations and checkpoint.

No phase silently mutates canonical stores outside its owner contract.

## 9. Thirty-six algorithms

**AL443.01 — Register a revision trigger.** Accept new evidence, source correction/retraction, contradiction, rule/model update, temporal expiry, explicit withdrawal or schema change. Assign immutable event identity, origin, time and affected scope. Deduplicate transport retries without collapsing distinct observations. Verify trigger provenance and event type.

**AL443.02 — Snapshot the current epistemic state.** Read canonical owner versions for affected propositions, assumptions, rules, sources and dependencies. Record a consistent snapshot token or version vector. Preserve prior state as historical; do not copy the full World Model into a shadow store. Verify every read is versioned.

**AL443.03 — Determine revision scope.** Resolve entity, proposition, domain, time interval, jurisdiction, task, modality, interpretation and context branch. Distinguish world-time from epistemic-time. If scope is ambiguous, branch or suspend rather than broadening silently. Verify scope compatibility before conflict analysis.

**AL443.04 — Classify the requested change operation.** Distinguish expansion, contraction, revision, consolidation/reconsideration, source correction, rule update, temporal supersession and interpretation change. Record the operation semantics and policy version. Do not treat all updates as overwrite. Verify the operation has an explicit target and policy.

**AL443.05 — Revalidate proposition identity and semantic equivalence.** Request canonical identity and grounded meaning from AL-103/436/113/423. Compare predicate, entity identity, units, quantifier, modality, time and context. Detect apparent conflicts caused by different meanings. Verify no string-only equivalence or contradiction is assumed.

**AL443.06 — Build a conflict candidate set.** Retrieve propositions and constraints that may conflict with the input using AL-118 and canonical owners. Include accepted, provisional, disputed, withdrawn and branch-local records where policy requires. Preserve source distinctions. Verify retrieval scope and completeness metadata.

**AL443.07 — Classify conflict type.** Determine direct logical, temporal, contextual, semantic, identity, measurement, source, rule, assumption, model, provenance, status, dependency, cross-branch or policy conflict. Allow multiple simultaneous classifications. Verify each classification includes a witness and scope.

**AL443.08 — Diagnose minimal inconsistent subsets and alternatives.** Use AL-442 formal semantics to identify inconsistent subsets, maximal consistent alternatives or other policy-appropriate diagnoses. Record whether the diagnosis is complete or bounded. Do not assume one unique repair. Verify each reported set is actually inconsistent under declared semantics.

**AL443.09 — Trace assumptions and justifications.** Retrieve all supporting premises, assumptions, rules, sources and derivation paths. Identify independent versus shared support. Detect unsupported nodes, circular support and stale dependencies. Verify every active conclusion has a traceable foundation or explicit exception policy.

**AL443.10 — Construct dependency closure.** Traverse direct and transitive dependency edges from changed inputs to conclusions, arguments, models, explanations and decisions. Include cross-owner references without taking ownership of their data. Record traversal bounds and visited versions. Verify no known descendant is silently omitted.

**AL443.11 — Apply expansion without destructive overwrite.** Add a new scoped item with provenance and status, preserving previous commitments. Run conflict diagnostics and return either expanded state or conflict-bearing candidate. Verify expansion does not silently retract old information.

**AL443.12 — Apply contraction under declared policy.** Generate candidate withdrawal sets that remove the target commitment while retaining as much permitted information as policy specifies. Record affected consequences and alternative support. Preserve historical records and prior justifications. Verify target removal and policy postconditions.

**AL443.13 — Apply revision under explicit selection policy.** Incorporate new input and construct candidate successor states that satisfy declared consistency/acceptance conditions. Compare alternatives using explicit entrenchment, protected commitments, source policy and minimal-change criteria. Preserve incomparable candidates. Verify no hidden scalar or insertion-order tie-break.

**AL443.14 — Manage epistemic entrenchment and priority constraints.** Consume owner-authorized partial orders or priority rules. Distinguish entrenchment from truth, source quality and utility. Detect cycles or incomparable items. If policy does not resolve a tie, preserve multiple candidates or escalate. Verify priorities are versioned and justified.

**AL443.15 — Handle paraconsistent and conflict-tolerant states.** Preserve both sides of an unresolved contradiction while restricting which inference rules may use them. Prevent explosion and mark affected conclusions as conflicted, suspended or context-bound. Verify the conflict does not contaminate unrelated propositions.

**AL443.16 — Create context and hypothesis branches.** Separate incompatible assumptions, definitions, jurisdictions, temporal scenarios or alternative models into explicit branches. Maintain shared immutable evidence references and branch-specific assumptions. Prevent accidental cross-branch inference. Verify branch identity and merge restrictions.

**AL443.17 — Reconcile temporal claims.** Compare valid time, observation time, publication time and epistemic acceptance time. Supersede stale current claims only within correct intervals; preserve historical truth at prior times. Request World Model temporal reconciliation. Verify no temporal update rewrites event history.

**AL443.18 — Process source correction and retraction.** Record source status change, affected claims, cited passages and revision date. Determine whether correction changes content, scope, reliability assessment or merely metadata. Trigger dependent review. Never erase the original citation or prior interpretation. Verify source lineage remains reconstructible.

**AL443.19 — Process rule, ontology and schema changes.** Receive versioned rule/definition/type/ontology changes from canonical owners. Identify affected derivations and category assignments. Ask AL-442/437/179/120 to revalidate. Do not independently mutate canonical rules or ontology. Verify compatibility and migration obligations.

**AL443.20 — Evaluate restoration eligibility.** Reconsider withdrawn or suspended beliefs when their original defeat condition is removed, corrected or no longer in scope. Check current evidence, policy, dependencies and subsequent revisions. Restoration is a new revision event, not erasure of withdrawal. Verify restored status is supported by current policy.

**AL443.21 — Consolidate revision history and operation-order effects.** Inspect prior additions, contractions and revisions for order-dependent artifacts. Reconsider previously removed items whose exclusion rationale no longer applies. Bound the candidate set and record unexamined items. Verify consolidation preserves all original events and reports incomplete optimization.

**AL443.22 — Compare successor-state candidates.** Evaluate each candidate for policy compliance, retained support, unresolved conflicts, information loss, dependency impact, scope and reversibility. Expose dimensions separately and preserve ties. Do not claim global optimality when search is bounded. Verify comparison criteria are declared.

**AL443.23 — Compute downstream impact classifications.** Label dependents UNCHANGED, REVALIDATE, INVALIDATED, SUSPENDED, RECOMPUTE, HISTORICAL_ONLY or OWNER_REVIEW. Send typed change notifications to owners. Verify each classification is justified by dependency and rule semantics.

**AL443.24 — Coordinate recomputation with AL-442.** Request re-derivation of affected conclusions using current premise/rule versions. Preserve old proof certificates as historical and generate new certificates. Distinguish invalidated proof from proposition falsity. Verify new derivations use the committed revision snapshot.

**AL443.25 — Preserve independent support and prevent cascading over-retraction.** Before withdrawing a conclusion, check whether independent valid derivations remain and whether their premises are affected. Avoid retracting a proposition solely because one support path failed. Verify support alternatives and shared dependencies are accurately represented.

**AL443.26 — Validate candidate state coherence.** Check scoped consistency policy, proposition identity, temporal compatibility, provenance, dependency closure, status coherence, owner contracts and unresolved obligations. A globally inconsistent evidence universe may still have locally coherent contexts. Verify report scope is explicit.

**AL443.27 — Enforce revision transaction atomicity and concurrency control.** Check baseline versions before commit. If canonical state changed concurrently, abort or rebase and repeat affected diagnosis. Commit complete transition through owner APIs only. Prevent partial writes from appearing current. Verify transaction outcome and version vector.

**AL443.28 — Obtain governance and owner authorization.** Package proposed state change, evidence, policy, alternatives, impact and limitations for AL-413 and relevant canonical owners. Respect authority boundaries and approval requirements. A model-generated preference is not authorization. Verify approval identity, scope and version.

**AL443.29 — Commit or abort revision.** Commit only the approved successor state through canonical owners; otherwise retain proposal as pending, rejected or aborted with reason. Ensure idempotent retry behavior. Preserve baseline and event history. Verify exactly one resulting state version or an explicit no-commit outcome.

**AL443.30 — Propagate committed changes and invalidations.** Notify dependent owners and workflows of committed version, affected IDs, impact classifications and required actions. Track acknowledgements and recomputation results. Do not claim propagation complete until required owners respond. Verify notifications are version-bound and deduplicated.

**AL443.31 — Generate revision explanations.** Explain prior state, incoming information, conflict diagnosis, policy, selected candidate, alternatives, retained/withdrawn/suspended items, dependent impact and unresolved questions. Tie each explanation claim to event, source or decision record. Verify explanation is faithful and non-speculative.

**AL443.32 — Maintain revision debt and coherence reports.** Aggregate unresolved conflicts, stale dependencies, pending approvals, incomplete traversals and owner-review obligations by scope and severity dimensions. Preserve individual dimensions; avoid a universal scalar that hides critical debt. Verify report freshness and coverage.

**AL443.33 — Recover from interrupted or resource-bounded revision.** Resume from immutable checkpoints, revalidate baseline versions and continue unprocessed dependency partitions. If resources are exhausted, mark PARTIAL/INCOMPLETE and retain pending work. Never silently drop history or report full coherence. Verify resume idempotence.

**AL443.34 — Merge divergent context branches.** Compare branch assumptions, shared evidence, conflicting commitments and downstream dependencies. Generate merge candidates under explicit merge policy; preserve branches if no admissible merge exists. Do not flatten counterfactual or jurisdiction-specific states. Verify branch lineage and merge provenance.

**AL443.35 — Audit revision integrity and reversibility.** Check event ordering, snapshots, policy versions, authorizations, state transitions, dependency notifications, retained history, restoration records and certificate integrity. Verify reconstruction of prior epistemic state where retention policy permits. Report gaps rather than fabricating history.

**AL443.36 — Close, suspend or escalate a revision episode.** Close only after required owner decisions, commits, dependency notifications and audit obligations are complete. Suspend with checkpoint if evidence or resources are missing. Escalate unresolved authority, semantic or scientific questions. Verify terminal status and remaining revision debt.



## 9A. Diagnostic localization and correction assurance

The supplementary [AL443-DLCA-001 profile](00AR-04_AL-AR04-443_DIAGNOSTIC_LOCALIZATION_AND_CORRECTION_ASSURANCE.md) defines a read-only cross-owner evidence contract for fault localization. It composes AL-435 error taxonomy/first divergence, AL-443 conflict diagnosis, AL-640 detection coverage, AL-144 causal/dependency evidence, AL-130 trace, AL-615 operation-use receipts, AL-600 impact closure, AL631-CRCA clause-level attribution and AL-641 recovery boundaries.

The profile distinguishes anomaly, symptom, error, fault candidate, first observed divergence, supported causal factor, confirmed root cause and verified correction. It preserves competing diagnoses and explicit identifiability limits. It creates no detector, diagnosis engine, repair engine, revision operator, dependency graph or recovery controller. The companion [EXP-443-DLCA](../experiments/443_AL443_DIAGNOSTIC_LOCALIZATION_VALIDATION_PLAN.md) defines 64 prospective scenarios DLCA-001…DLCA-064, all NOT_STARTED.

## 10. State model and canonical data contracts

These are interface contracts, not a mandate to create duplicate databases. Reuse canonical proposition, source, rule, World Model, memory and governance stores.

### 10.1 BeliefStateVersion
belief_state_version_id; cognitive_identity_ref; context_ref; canonical_owner_refs; base_manifest; active_policy_ref; parent_version_refs; snapshot_vector; created_at; revision_episode_ref; coherence_scope; status.

### 10.2 RevisionEvent
revision_event_id; event_kind; input_ref; source_or_owner_ref; observed_at; received_at; valid_time; context_ref; idempotency_key; provenance_ref; prior_state_version_ref; event_status.

### 10.3 EpistemicCommitment
commitment_ref; proposition_ref; epistemic_status; context_ref; valid_time; epistemic_validity_interval; support_refs; defeat_refs; entrenchment_relation_refs; owner_ref; version.

### 10.4 RevisionPolicy
policy_id; operation_kind; logic_semantics_ref; base_or_closed_set; admission_policy_ref; scope_policy; priority_relation_ref; protected_commitments; minimal_change_dimensions; tie_policy; inconsistency_policy; authorization_policy; resource_bounds; retention_policy; version.

### 10.5 ConflictRecord
conflict_id; conflict_kind; proposition_refs; witness_ref; scope; semantics_ref; source_refs; dependency_refs; diagnosis_status; unresolved_dimensions; version.

### 10.6 InconsistencyDiagnosis
diagnosis_id; conflict_ref; inconsistent_subsets; maximal_consistent_candidates; minimal_repairs; search_method; completeness_status; resource_bounds; checker_ref; version.

### 10.7 RevisionCandidate
candidate_id; baseline_state_ref; proposed_additions; proposed_withdrawals; proposed_suspensions; retained_commitments; branch_changes; unresolved_conflicts; policy_ref; impact_manifest; comparison_report; candidate_status.

### 10.8 DependencyImpact
impact_id; changed_node_ref; dependent_node_ref; dependency_path; impact_class; owner_ref; required_action; acknowledgement; version.

### 10.9 RevisionTransaction
transaction_id; baseline_snapshot_vector; candidate_ref; authorization_refs; precondition_results; commit_ref; abort_reason; atomicity_result; concurrency_result; version.

### 10.10 RevisionCertificate
certificate_id; revision_event_ref; prior_state_ref; successor_state_ref; policy_ref; diagnosis_refs; candidate_comparison_ref; approvals; dependency_impact_ref; propagation_status; audit_report_ref; reproducibility_digest.

### 10.11 RevisionHistoryEntry
history_entry_id; prior_status; new_status; reason; event_ref; policy_ref; support_before; support_after; valid_time; epistemic_time; actor_or_owner_ref; immutable_sequence.

### 10.12 CoherenceReport
report_id; scope; state_version_ref; logic_semantics_ref; consistency_findings; temporal_findings; provenance_findings; dependency_findings; unresolved_conflicts; revision_debt_dimensions; coverage; completeness_status; generated_at.

### 10.13 RestorationRecord
restoration_id; withdrawn_commitment_ref; original_defeat_condition; condition_change_ref; current_support_refs; policy_ref; resulting_status; authorization_ref; revision_event_ref.

### 10.14 BranchMergeRecord
merge_id; source_branch_refs; common_ancestor_ref; shared_evidence_refs; conflict_manifest; merge_policy_ref; candidate_ref; approvals; resulting_branch_ref; unresolved_conflicts.

## 11. Acceptance criteria

- 36 sequential detailed algorithms AL443.01–AL443.36.
- Explicit distinction among expansion, contraction, revision, consolidation and restoration.
- Conflict taxonomy distinguishes semantic, temporal, identity, source, rule, assumption, model, provenance and logical contradictions.
- Revision policies explicitly define logic, scope, priorities, minimal-change criteria, tie handling, authorization, resource bounds and retention.
- Dependency closure covers derived conclusions, arguments, models, explanations and decisions.
- Prior belief history is preserved and reconstructable subject to governance.
- Independent support is distinguished from shared/correlated support.
- No silent global consistency enforcement or hidden scalar priority.
- Context branches and multiple successor candidates remain possible.
- Canonical state mutation remains with canonical owners and AL-413 governance.
- 63 invariants, 10 read-only projections, 96 unique scenarios in 8 groups of 12.
- Source dossier and indexes updated; structural read-back performed.
- No runtime, implementation, SQL, empirical or human-cognition claim without evidence.

## 12. Maturity and limitations

Maturity scale: L0 conceptual; L1 specified; L2 structurally audited; L3 locally implemented; L4 independently reproduced; L5 operationally validated. This document proposes L1 only.

The AGM framework is a normative formal model for particular belief sets and revision operations; it is not a complete implementation recipe for every finite, multi-context, resource-bounded knowledge system. Truth-maintenance systems offer dependency and assumption-management mechanisms but do not settle which evidence should be believed. Epistemic entrenchment and source priorities require explicit policy and may be partial/incomparable. A consistent state is not necessarily true; an inconsistent evidence collection is not necessarily useless. A revision can be incomplete because of resource limits. A historical belief may be false now while remaining a true record of what the system previously accepted. A source may be corrected without making every claim based on it false. Multiple branches may be rationally retained. No revision mechanism establishes consciousness or human-equivalent understanding.

## 13. Open research questions

1. Which revision postulates should apply to finite belief bases rather than deductively closed belief sets?
2. How should IThink represent and revise partially ordered, context-dependent epistemic entrenchment?
3. When should a contradiction be retained paraconsistently versus resolved by contraction or scope separation?
4. How can the system diagnose minimal inconsistent subsets at scale without claiming completeness under bounded search?
5. How should source correction propagate when a source contains both correct and incorrect claims?
6. How should independent support be distinguished from multiple derivations sharing one observation or model?
7. How should iterated revision and consolidation reduce operation-order artifacts without erasing justified historical decisions?
8. How can revision preserve local coherence across different jurisdictions, temporal intervals and scientific theories?
9. What transaction protocol best coordinates atomic revision across multiple canonical owners?
10. How should revision debt be measured without collapsing qualitatively different risks into one score?
