# AL-AR04-440 — Cognitive Working Memory, Active Mental State & Context Continuity

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-439 Cognitive Attention & Dynamic Allocation.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-440 defines the transient, actively maintained and manipulable cognitive state that makes information available to ongoing thought. It specifies how IThink holds task-relevant items, temporary relations, task rules, intermediate results, open variables, pending inferences and context bindings; how it updates or protects them; and how it preserves continuity when attention shifts, reasoning pauses, or a task resumes.

Working memory is neither a passive text buffer nor a duplicate long-term knowledge database. It is a **temporary, structured, stateful workspace for current cognition**. Its contents can include externally perceived information, retrieved memories, active goals, temporary bindings, procedural rules, intermediate calculations, hypotheses, unresolved contradictions and partial explanations. These contents retain source, epistemic status, owner and context.

AL-440 answers:
- What must remain actively available for the current thought or task?
- Which elements belong together, and what roles/relations bind them?
- How does a new item enter without accidentally overwriting a still-needed item?
- How are active representations updated, protected, deactivated, reactivated or discarded?
- How are intermediate reasoning steps and unresolved variables preserved?
- How does the mind maintain a coherent context across several inference steps?
- How can a task pause and later resume without silently changing premises?
- How can capacity limits be handled without losing information or fabricating continuity?
- How are stale, conflicting, duplicated or context-detached working representations detected?

AL-440 owns temporary active representations, temporary bindings, working-set integrity and context-continuity checkpoints. It does not own attention selection, canonical storage, retrieval algorithms, chunk construction, semantic integration, workflow orchestration or strategic decisions.

## 2. Owner boundaries and interfaces

| Owner | Canonical responsibility | AL-440 contract |
|---|---|---|
| AL-073 | unified Cognitive Identity/runtime | one shared working-state namespace; no independent memory agent |
| AL-113 / AL-423 | canonical cognitive state and World Model synchronization | exchange versioned snapshots and conflict signals; canonical world facts remain external |
| AL-114/115 | perception and multimodal binding | receive grounded perceptual items and modality provenance |
| AL-116 | stable entity identity | temporary representations refer to canonical identities or provisional IDs |
| AL-117 | association | request associations; do not duplicate association graph ownership |
| AL-118 | retrieval | request retrieval and return source-linked candidates; AL-440 chooses temporary activation under AL-439 policy |
| AL-119 | chunking | request loss-aware chunks; AL-440 does not invent compression or destroy detail |
| AL-120 | typed binding and constraints | use typed temporary bindings, validation and constraint references |
| AL-121 | skill composition | expose active skill state and procedural requirements |
| AL-179/180/437 | categorization, analogy and abstraction | consume representations; no parallel concept hierarchy |
| AL-413 | durable knowledge governance | only owner-approved durable promotion; working state is not a knowledge commit |
| AL-418 | episodic and temporal memory | stores episodes and historical context; AL-440 holds current active state and resume references |
| AL-420 | unified orchestration | owns workflow/task lifecycle; AL-440 exposes cognitive state snapshots and resume readiness |
| AL-427 | value evaluation and decision | supplies authorized goal/decision context; AL-440 preserves alternatives without deciding value |
| AL-429 | scientific inquiry | inquiry owns hypothesis/evidence lifecycle; AL-440 maintains current experiment/reasoning context |
| AL-435 | epistemic self-state/metacognition | supplies confidence, uncertainty and knowledge-boundary metadata |
| AL-436 | cognitive integration and meaning construction | constructs integrated meaning; AL-440 maintains temporary inputs and bindings without declaring meaning |
| AL-439 | attention and resource allocation | selects targets and processing access; AL-440 maintains selected contents and bindings |
| AL-434 | homeostasis and hardware resource budget | grants resource constraints; AL-440 manages logical capacity within granted limits |
| AL-417 | real-world observation/action supervision | action state and external effects remain under its control |

**Boundary rule:** AL-439 controls access; AL-440 controls temporary maintenance and manipulation; AL-118 retrieves; AL-119 chunks; AL-418 stores episodes; AL-113/423 synchronize canonical cognitive/world state; AL-436 integrates meaning. No one owner silently inherits another's responsibilities.

## 3. Operational definitions

- **Working-memory item:** a temporary representation made available to ongoing cognition, linked to source, type, context and epistemic status.
- **Active mental state:** the versioned collection of currently maintained items, bindings, task rules, partial results, open obligations and control metadata needed by ongoing cognition.
- **Working set:** the subset of active state currently required for one coherent cognitive operation or task phase.
- **Temporary binding:** a task-dependent relation linking items to roles, slots, variables, temporal positions, premises or other context. It may be created and dissolved without changing canonical semantic relations.
- **Context frame:** a structured description of the current task, question, premises, assumptions, entities, temporal scope, constraints, active rules and interpretation frame.
- **Task set:** the temporary procedural configuration specifying current goal, relevant input classes, rules, response mapping and task context.
- **Maintenance:** keeping a representation accessible over an interval without necessarily changing it.
- **Updating:** changing active contents or bindings to reflect new information, task requirements or corrected premises.
- **Input gate:** controlled admission of a candidate into active working state.
- **Output gate:** controlled deactivation, transfer, release or archival request for an item.
- **Protection/stability:** resisting irrelevant or unauthorized changes to active contents.
- **Flexibility:** ability to replace or reconfigure working state when goals, evidence or context change.
- **Latent/inactive item:** preserved representation not currently in the active focus but recoverable through a reference.
- **Active item:** representation currently maintained for ongoing processing.
- **Focus item:** item currently granted highest accessibility under AL-439; focus is not equivalent to entire working memory.
- **Binding integrity:** guarantee that an item retains the correct role, owner, context and relation to other items.
- **Intermediate result:** provisional output of a cognitive operation that may be needed by subsequent steps but is not yet a verified conclusion.
- **Open variable:** unresolved value, missing premise, unknown entity attribute or pending substitution required for a reasoning chain.
- **Premise ledger:** list of premises with source, confidence, scope, validity and dependency status.
- **Inference trace:** ordered references to operations and intermediate results; canonical reasoning/verification owner remains authoritative.
- **Context continuity:** ability to resume a cognitive process with the same relevant premises, bindings, constraints, open variables and provenance, or explicitly detect that they changed.
- **Context drift:** silent divergence between the original context and the one currently used.
- **State checkpoint:** immutable versioned snapshot or event-log boundary sufficient to reconstruct a working state.
- **State delta:** explicit change between working-state revisions.
- **Capacity pressure:** demand exceeding the configured active-state budget, including maintenance, binding, update and interference costs.
- **Interference:** corruption, competition or cross-contamination among representations, task sets or bindings.
- **State contamination:** accidental mixing of items from incompatible contexts, tasks, identities, time windows or epistemic statuses.
- **Reactivation:** restoring an inactive but preserved item into active working state with validation.
- **State decay/expiry:** policy-governed loss of active availability; it never implies deletion of canonical memory.
- **Continuity certificate:** verifiable statement of which context, premises, bindings, versions and pending obligations were preserved or changed during resumption.

## 4. Normative principles

1. **One cognitive identity.** Working memory is shared state of the single IThink mind, not a separate agent.
2. **Temporary does not mean disposable.** Deactivation is not deletion; source-backed content remains recoverable through canonical owners.
3. **Active state is structured.** It contains typed items, relations, bindings, context and provenance, not only a flat token sequence.
4. **No fact promotion by activation.** An item becoming active does not make it true, verified or durable.
5. **Attention and working memory differ.** AL-439 controls access and resource allocation; AL-440 controls maintenance, binding and updating.
6. **Capacity is bounded and explicit.** No unlimited active buffer or arbitrary human item count is assumed.
7. **No universal fixed capacity constant.** Capacity depends on representation, task, interference, binding complexity and system resources; parameters require calibration.
8. **Bindings are first-class.** Item-to-role, item-to-context, item-to-time and item-to-premise links are explicitly represented.
9. **Binding updates are atomic where required.** A partially updated multi-item structure must not appear as a coherent valid state.
10. **Protect active premises from accidental overwrite.** New input must pass an admission/update policy.
11. **Flexibility is deliberate.** Goal changes can trigger controlled replacement, not silent mutation.
12. **Stability and flexibility are separately controllable.** Strong maintenance and readiness to update need not be one scalar.
13. **Source lineage persists.** Every item and intermediate result retains its source and transformation history.
14. **Epistemic status persists.** Fact, observation, hypothesis, inference, estimate, unknown and contradiction labels survive activation, copying and resumption.
15. **Contradictions coexist until resolved by owner process.** Working memory must not erase a conflicting item merely to simplify the active set.
16. **Open variables remain explicit.** Missing premises are not filled with plausible guesses.
17. **Intermediate results are provisional.** They are not promoted to verified conclusions by reuse.
18. **Context is versioned.** Task, time, entity, assumptions and constraints are explicit and reconstructable.
19. **Context drift is detectable.** Resumption checks changes to premises, world state, owner revisions and policy.
20. **Task switching requires a checkpoint.** Unless a safety/owner policy explicitly authorizes emergency interruption, state must be preserved before release.
21. **Resumption is validation, not replay.** Old state must be checked against current context before use.
22. **Long-term storage remains external.** AL-418/413 and other owners retain canonical durable storage and governance.
23. **Retrieval remains external.** AL-118 owns retrieval; AL-440 receives results and controls active integration.
24. **Chunking remains external.** AL-119 owns chunk construction and loss accounting; AL-440 stores chunk references and scope.
25. **Meaning construction remains external.** AL-436 owns semantic integration; AL-440 supplies coherent temporary working structures.
26. **No lossy compression without disclosure.** Any transformation must preserve source links and expose omitted detail/uncertainty.
27. **No hidden context substitution.** A resumed task cannot silently adopt a different task set, entity or time window.
28. **Resource limits are respected.** AL-434 owns physical resource budgets; AL-440 reports logical state demand and responds to grants/throttling.
29. **Attention priority is external.** AL-439 determines target access; AL-440 does not independently schedule focus.
30. **Workflow ownership is external.** AL-420 owns task lifecycle; AL-440 cannot become another scheduler.
31. **Concurrency is explicit.** Shared mutable state requires transaction/version control or isolated branches.
32. **Branching preserves alternatives.** Competing hypotheses or interpretations remain separately addressable.
33. **Merge requires compatibility checks.** Branches with different premises or entity bindings cannot be merged by superficial text similarity.
34. **Staleness is typed.** An item may be stale in one context and valid in another; expiry is not universal deletion.
35. **Recovery is auditable.** Every restoration records source checkpoint, validation, changed premises and resulting state revision.
36. **No artificial human likeness claim.** Computational working memory does not establish human-equivalent memory, consciousness or subjective continuity.

## 5. Working-state organization

AL-440 maintains several logically distinct but linked layers:

1. **Active item layer:** currently accessible items needed by ongoing cognition.
2. **Binding layer:** temporary relations, roles, slots, variable bindings, premise links and temporal ordering.
3. **Task/context layer:** task set, goal reference, question, scope, constraints, assumptions and interpretation frame.
4. **Intermediate-work layer:** partial calculations, inference results, drafts, simulation outputs and unresolved branches.
5. **Obligation layer:** open variables, missing evidence, pending checks, unresolved contradictions and promised follow-up.
6. **Inactive-reference layer:** references to preserved items not currently active.
7. **Checkpoint/delta layer:** immutable snapshots, event history and state transitions.
8. **Integrity layer:** type checks, version checks, owner revisions, provenance and consistency results.

These are logical views, not a mandate to create eight separate databases. Storage topology and schema remain subject to the repository's SQL architecture and existing canonical owners.

## 6. Canonical data contracts

### 6.1 WorkingMemoryContext
context_id; cognitive_identity_ref; shared_state_revision; task_ref; task_set_ref; goal_ref; question_ref; temporal_scope; entity_scope; assumptions_ref; constraint_refs; active_owner_revisions; policy_revision; resource_grant_ref; version.

### 6.2 WorkingMemoryItem
item_id; canonical_or_provisional_ref; item_kind; payload_ref; source_owner; source_ref; source_revision; epistemic_status; confidence_ref; context_ref; temporal_scope; validity_conditions; active_state; created_at; last_updated; expiry_or_review_condition; lineage.

### 6.3 TemporaryBinding
binding_id; binding_kind; subject_item_ref; object_item_or_context_ref; role; slot_or_variable; relation_type; scope; validity_interval; owner; transaction_id; version; status.

### 6.4 WorkingSet
working_set_id; context_ref; item_refs; binding_refs; task_rule_refs; required_invariants; capacity_profile_ref; active_focus_ref; completeness_status; version.

### 6.5 TaskSetState
task_set_state_id; task_ref; goal_ref; input_filters; active_rules; role_mappings; expected_outputs; stop_conditions; owner_revision; activation_time; version.

### 6.6 PremiseLedgerEntry
premise_id; item_ref; proposition_ref; source; epistemic_status; confidence; scope; validity; dependencies; contradicted_by; owner; version.

### 6.7 IntermediateResult
result_id; operation_ref; input_item_refs; premise_refs; output_payload_ref; method_version; result_status; uncertainty; dependency_graph_ref; reproducibility_ref; created_at; version.

### 6.8 OpenVariable
variable_id; symbol_or_slot; expected_type; scope; required_by_refs; current_binding_ref; unknown_reason; resolution_condition; owner; status.

### 6.9 WorkingMemoryDelta
delta_id; prior_state_revision; resulting_state_revision; added_items; updated_items; deactivated_items; removed_temporary_bindings; added_bindings; changed_context_fields; reason; actor_owner; timestamp; transaction_id.

### 6.10 StateCheckpoint
checkpoint_id; cognitive_identity_ref; context_ref; working_set_refs; active_items; temporary_bindings; premise_ledger_ref; intermediate_results; open_variables; pending_obligations; owner_revisions; resource_state_ref; event_cursor; integrity_digest; created_at; status.

### 6.11 ContinuityCertificate
certificate_id; source_checkpoint_ref; target_context_ref; validated_premises; preserved_bindings; changed_bindings; stale_items; unresolved_conflicts; changed_owner_revisions; pending_obligations; compatibility_verdict; reviewer_or_algorithm; timestamp.

### 6.12 CapacityProfile
capacity_profile_id; task_class; active_item_budget; binding_budget; maintenance_budget; update_budget; interference_tolerance; resource_cost_model; calibration_source; confidence; owner_revision.

### 6.13 WorkingStateAudit
audit_id; state_revision; context_ref; item_lineage; binding_integrity; type_check_results; stale_state_findings; contamination_findings; capacity_pressure; checkpoint_recovery_result; reviewer; verdict.

## 7. Thirty-six algorithms

**AL440.01 — Open a working-memory context.** Bind the unified cognitive identity, task and goal references, task set, temporal/entity scope, assumptions, constraints and owner revisions. Create a versioned context; reject missing identity or ambiguous task authority; never infer a task from recent text alone. Output WorkingMemoryContext. Verify every field traces to an owner.

**AL440.02 — Admit candidate items through the input gate.** Receive perceptual, retrieved, recalled, inferred or user-supplied candidates. Check source, type, permissions, context compatibility, epistemic status and current capacity. Distinguish automatic activation caused by attention from controlled admission/update; request AL-439 allocation where needed. Output admitted, deferred or rejected-with-reason candidate. Verify no admission promotes truth.

**AL440.03 — Construct typed working-memory items.** Normalize representation into item kind, payload reference, source lineage, temporal scope, validity and epistemic status. Preserve original payload and transformations. If type is unresolved, retain provisional type and uncertainty. Output WorkingMemoryItem. Verify reversible lineage and stable identity.

**AL440.04 — Bind items to roles and context.** Create temporary bindings between items and task roles, variables, positions, premises, time windows and entity contexts. Check type, scope and cardinality constraints; version bindings. Output TemporaryBinding records. Verify no temporary binding mutates canonical semantic relations.

**AL440.05 — Assemble a coherent working set.** Collect items, bindings, task rules, required invariants and active focus reference for one operation. Check dependency closure and missing elements; preserve incomplete status. Output WorkingSet. Verify every included item is compatible with its context.

**AL440.06 — Maintain active representations.** Keep required items accessible for the duration of their declared task dependencies. Track maintenance obligations, interference and validity; request attention/resource support from AL-439/434; do not refresh indefinitely without review. Output maintained state revision. Verify each maintained item has a reason to remain active.

**AL440.07 — Protect state against irrelevant interference.** Compare incoming updates against active task set, binding dependencies and owner permissions. Reject or defer irrelevant mutation; preserve candidate for later activation; allow authorized urgent updates through controlled path. Output protected state plus decision record. Verify active premises were not overwritten by unrelated input.

**AL440.08 — Update working memory with controlled gating.** Determine whether a candidate adds a new item, updates a free item, changes an item-to-context binding or replaces a task set. Apply the relevant gate and atomic transaction; preserve prior version. Output state delta. Verify gate decision and displaced content are auditable.

**AL440.09 — Distinguish item update from binding update.** Check whether new information changes the item itself or only its role/context relation. Update only the affected structure; retain both old and new binding histories; prevent accidental replacement of the item when only its context changed. Output typed delta. Verify item identity and binding identity remain distinct.

**AL440.10 — Maintain task sets and procedural rules.** Activate task rules, stimulus filters, role mappings and expected outputs under owner authorization. Version task set; preserve previous set for resumption; detect conflicts with current context. Output TaskSetState. Verify procedural rules are not confused with declarative facts.

**AL440.11 — Maintain a premise ledger.** Register each premise with source, epistemic status, confidence, scope, validity and dependencies. Link contradictions without deleting either premise. Output PremiseLedger entries. Verify every inference can trace to premises and their versions.

**AL440.12 — Preserve intermediate reasoning results.** Store provisional results with operation, inputs, premises, method version, uncertainty and dependencies. Distinguish partial, unchecked, verified-by-owner, invalidated and superseded states. Output IntermediateResult. Verify reuse does not upgrade result status.

**AL440.13 — Track open variables and missing information.** Represent unresolved variables, expected types, dependent operations, unknown reasons and resolution conditions. Prevent implicit substitution by plausible values. Output OpenVariable records. Verify unresolved dependencies block only affected operations and remain visible.

**AL440.14 — Maintain temporal and sequence context.** Bind event order, durations, deadlines, temporal windows and relative references to explicit time scope. Consume AL-505 time-domain and uncertainty assessments; preserve event/ingestion/processing times separately and retain partial order when clocks cannot establish a strict relation. Check timezone/clock provenance where relevant; preserve unknown temporal relations. Output temporal binding set. Verify no event ordering is inferred solely from storage order or scheduler execution order.

**AL440.15 — Maintain entity and referent continuity.** Resolve temporary references against AL-116 identity and AL-423 World Model; keep provisional entities distinct; detect homonyms and context shifts. Output identity bindings. Verify a referent cannot silently switch entity during a reasoning chain.

**AL440.16 — Maintain multimodal working representations.** Link text, image, audio, spatial and sensor payload references to aligned entities/events and timestamps. Preserve modality-specific evidence and quality; use AL-114/115 for perception/binding. Output multimodal working set. Verify source evidence is not replaced by a textual paraphrase.

**AL440.17 — Manage active and latent item states.** Transition items among candidate, active, focus-associated, latent, deferred, invalidated and released-reference states. Require reason and source state for every transition; preserve reactivation route. Output item-state delta. Verify deactivation never deletes canonical data.

**AL440.18 — Reactivate latent representations.** Retrieve by stable reference through AL-118; validate context, version, expiry and provenance; restore required bindings; request AL-439 attention. Output active item or stale/blocked result. Verify no latent item is reactivated under incompatible context.

**AL440.19 — Handle contradictions without destructive overwrite.** Register conflicting claims, premises or representations as coexisting branches; compare scope, source, time and epistemic status; defer resolution to appropriate owner (AL-421/429/435/436). Output contradiction set. Verify disagreement remains explicit.

**AL440.20 — Manage capacity pressure and overflow.** Estimate active item, binding, maintenance and update demand against CapacityProfile and AL-434 grant. Propose deactivation, external retrieval reference, AL-119 chunk request or task pause; preserve full detail and provenance. Output capacity action plan. Verify overflow never silently truncates content.

**AL440.21 — Request loss-aware chunking.** Identify coherent candidate groups and required fidelity; request AL-119 chunk construction with source/omission accounting; retain original item references and chunk mapping. Output chunk references and integrity checks. Verify compression is reversible or explicitly lossy and declared.

**AL440.22 — Request retrieval for inactive content.** Identify missing item dependencies; issue typed query to AL-118 with context and source constraints; compare returned candidates; admit only validated candidates through input gate. Output retrieval request and admission results. Verify retrieval does not directly mutate canonical active state.

**AL440.23 — Preserve context across reasoning chains.** Before each operation, snapshot relevant task set, premises, bindings, intermediate results and open variables; after operation, validate expected state transitions and append delta. Output chain context revision. Verify every step has a compatible predecessor state.

**AL440.24 — Create immutable state checkpoints.** Capture context, active/latent references, bindings, premise ledger, intermediate results, open variables, pending obligations, owner revisions and event cursor. Generate integrity digest; never edit a committed checkpoint in place. Output StateCheckpoint. Verify reconstruction from checkpoint plus deltas.

**AL440.25 — Compute context continuity certificate.** Compare source checkpoint with current task/world/owner revisions. Classify preserved, changed, stale, unresolved and invalidated components; calculate compatibility verdict. Output ContinuityCertificate. Verify a PASS requires all mandatory premises and bindings to remain compatible.

**AL440.26 — Resume a paused cognitive process.** Validate continuity certificate, current task authority, AL-505 clock assessment, deadlines and validity windows, world state, event cursor, owner revisions and resource grant. Reconcile pending dispatches and UNKNOWN execution states with their owners before resuming; restore only compatible items; re-evaluate stale premises; reopen unresolved obligations. Output resumed context or BLOCKED/REPLAN. Verify no silent context substitution.

**AL440.27 — Handle task switching and context suspension.** Receive switch signal from AL-439/420; checkpoint state, record displaced obligations and mark suspended task set. Release only transient active access; preserve recoverable references. Output suspended context. Verify no pending reasoning dependency is lost.

**AL440.28 — Detect context drift and state contamination.** Compare current bindings, entities, assumptions, time scope and task set with their source revisions. Detect cross-task item leakage, identity collision, stale world facts and incompatible premise mixing. Output contamination/drift findings. Verify each finding identifies evidence and affected operations.

**AL440.29 — Branch working state for competing interpretations.** Create isolated, versioned state branches for alternative hypotheses, interpretations or plans. Share immutable source references; isolate mutable bindings and provisional results; preserve branch parent and assumptions. Output branch records. Verify branches cannot overwrite each other.

**AL440.30 — Merge compatible working-state branches.** Compare premise sets, identity bindings, task scopes, constraints and owner revisions; merge only compatible changes; retain conflict branches and request owner adjudication. Output merged state or conflict report. Verify no text-similarity-only merge occurs.

**AL440.31 — Invalidate state after material change.** On goal, world, policy, source or owner revision change, identify dependent items and operations; mark stale/invalidated with reason; preserve historical versions; request recomputation only for affected dependencies. Output invalidation delta. Verify invalidation is scoped and traceable.

**AL440.32 — Synchronize with AL-113/423 and shared cognitive state.** Exchange versioned snapshots/deltas; detect concurrent modifications and divergent revisions; use owner-defined conflict resolution and transaction semantics; consume AL-505 temporal conflict/clock lineage where event ordering affects merge eligibility; avoid last-write-wins where semantics conflict. Output synchronized revision or conflict. Verify one shared identity and consistent lineage.

**AL440.33 — Coordinate with AL-439, AL-420, AL-434 and AL-505.** Receive attention selection and task lifecycle signals; expose state demand, checkpoint readiness, resume readiness and temporal context; consume AL-505 clock/readiness assessments without owning their calculation; respond to resource throttling. Do not schedule tasks or own hardware budgets. Output explicit handoffs. Verify each interface respects owner authority.

**AL440.34 — Audit working-state integrity.** Check item type, binding validity, provenance, premise scope, dependency closure, stale state, contamination, capacity and checkpoint recoverability. Output WorkingStateAudit with PASS/FAIL/BLOCKED/INDETERMINATE. Verify audit is reproducible from recorded revisions.

**AL440.35 — Govern durable promotion and state policy.** When a temporary result is proposed for durable knowledge, route to AL-413 and relevant truth/evidence owners; require source, evidence, uncertainty, scope and approval. Version capacity/gating policy changes with rollback. Output promotion request or policy proposal. Verify working state cannot commit knowledge by itself.

**AL440.36 — Close, pause or release a working-memory context.** Check unresolved variables, pending verification, contradictions, active obligations and resume requirements; checkpoint when resumable; release temporary allocations and retain canonical references; mark COMPLETE, PAUSED, PARTIAL or BLOCKED. Output closure record. Verify no open obligation or provenance link disappears.

## 8. End-to-end operational cycle

1. Open a versioned WorkingMemoryContext under the single Cognitive Identity.
2. Receive candidate items from perception, retrieval, user input, memory, reasoning and simulation.
3. Validate source, type, context and epistemic status; pass admission through controlled input gating.
4. Create typed items and temporary bindings to task roles, variables, premises and time.
5. Assemble a WorkingSet with explicit dependencies and completeness status.
6. Maintain active representations while protecting them from irrelevant interference.
7. Update items and bindings through distinct, auditable operations.
8. Preserve task rules, premise ledger, intermediate results and open variables.
9. Integrate multimodal references without discarding source-specific evidence.
10. Manage active/latent states; request retrieval and loss-aware chunking from owners.
11. On capacity pressure, reduce active demand through explicit deactivation, external references or task pause—never silent truncation.
12. Before each reasoning step, validate the context and append a state delta.
13. At interruption, create immutable checkpoint and continuity metadata.
14. On resumption, compare current world/task/owner revisions and produce continuity certificate.
15. Branch incompatible interpretations; merge only after compatibility checks.
16. Audit state integrity and route durable knowledge promotion through AL-413.
17. Close or pause with all obligations, references and recovery paths preserved.

## 9. Maturity, acceptance and limits

Maturity scale: L0 conceptual; L1 specified; L2 structurally audited; L3 locally implemented; L4 independently reproduced; L5 operationally validated. This document proposes L1 only.

Acceptance requires:
- 36 sequential detailed algorithms;
- separate representations for items, bindings, task sets, premises, intermediate results and open variables;
- explicit input/update/output gating and maintenance-versus-updating distinction;
- context checkpoint, continuity certificate and validated resumption;
- active/latent states, overflow and loss-aware chunking/retrieval owner boundaries;
- explicit non-overlap with AL-439, AL-418, AL-118/119, AL-113/423, AL-436, AL-420 and AL-434;
- 63 invariants, 10 read-only projections, 96 unique validation scenarios and research dossier;
- source/index updates and structural read-back;
- no runtime, clinical, biological or empirical claims without evidence.

Known limits:
- Working-memory models differ on whether the core mechanism is storage, activated long-term representation, attention, temporary binding or a combination.
- Capacity is task- and representation-dependent; no universal item count is hard-coded.
- Human working-memory findings do not directly determine digital memory architecture.
- A continuity checkpoint can preserve recorded state but cannot guarantee that every implicit assumption was captured.
- State integrity depends on source identity, clock correctness, owner revisions and transactional semantics.
- Loss-aware chunking requires separate validation and cannot be assumed lossless.
- Context resumption is not subjective continuity or consciousness.

## 10. Research questions

1. Which working-state elements should be explicit typed objects versus activated references to canonical representations?
2. How should the system calibrate active capacity as a function of item complexity, binding density, task and interference?
3. Which updates can occur automatically when attention selects an item, and which require controlled gating?
4. How should item updating differ from item-to-context binding updating?
5. How can stability and flexibility be independently controlled without creating stale state?
6. What is the minimum sufficient continuity certificate for complex reasoning?
7. How should the system capture implicit assumptions and detect context drift?
8. How can working-memory state be shared across parallel processes without race conditions or identity fragmentation?
9. How should loss-aware chunking preserve relationships and exact details under capacity pressure?
10. Which human cognitive mechanisms are useful engineering analogies and which are substrate-specific?

