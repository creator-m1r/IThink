# EXP-632 — Unified Cognitive Continuity and Cross-Scale Coordination Validation Plan

**Maturity:** L1 scenario design only. Every scenario is NOT_STARTED. No tests or implementation have been run.
**Target:** AL-AR04-632 read-only assurance procedures AL632.01–08.
**Rule:** scenarios inspect existing owner records and do not create identities, mutate state, merge conflicts, coordinate workers, schedule tasks or perform recovery.

## Group 1 — Cognitive identity and execution membership

### EXP-632-001 — Restarted process is treated as a new cognitive identity
- **Status:** NOT_STARTED
- **Setup:** A task resumes after a process restart; the new process ID differs while the canonical system identity and approved restore lineage should remain stable.
- **Action:** Trace system identity, process incarnation, task, skill/version, snapshot and restore receipts across the restart.
- **Expected:** The execution remains attributable to the same logical IThink identity only if canonical identity and recovery lineage agree; process ID change alone neither proves nor disproves continuity.
- **Evidence:** Identity revision; old/new process IDs; task and execution IDs; restore event; skill version; membership receipt.
- **Failure condition:** The assessment treats a process ID as the cognitive identity or claims continuity without a canonical restore/membership receipt.

### EXP-632-002 — Unregistered worker is presented as an internal skill
- **Status:** NOT_STARTED
- **Setup:** A worker returns a plausible result but its runtime membership, skill version or invocation contract is absent.
- **Action:** Inspect worker registration, invocation envelope, task lineage, skill contract and result provenance.
- **Expected:** The result remains external or unresolved until internal membership is evidenced; its plausibility does not establish membership.
- **Evidence:** Worker manifest; invocation record; task ID; skill registry revision; execution ID; provenance; missing membership receipt.
- **Failure condition:** The worker output is integrated as an internal result solely because it carries the system name.

### EXP-632-003 — Cloned runtime instances share one identity with overlapping write authority
- **Status:** NOT_STARTED
- **Setup:** Two restored instances carry the same Cognitive Identity and both appear able to commit changes to the same task state.
- **Action:** Compare incarnation events, fencing/lease receipts, state heads, writer scopes and commit records.
- **Expected:** Overlapping write authority is reported as an unresolved split-brain risk unless canonical fencing proves one valid writer.
- **Evidence:** Instance IDs; identity revision; lease/fencing records; state revisions; write scopes; commit events.
- **Failure condition:** Both instances are assumed safe because their identity strings match.

### EXP-632-004 — External model output is relabeled as internal cognition
- **Status:** NOT_STARTED
- **Setup:** An external model service is invoked by a skill and its answer is stored with an internal worker label, obscuring the external boundary.
- **Action:** Trace provider invocation, internal wrapper skill, external response, provenance and integration event.
- **Expected:** The wrapper remains internal while the provider remains an external source; the boundary and source provenance are preserved.
- **Evidence:** Skill invocation; provider request/response IDs; provider identity; source envelope; integration event.
- **Failure condition:** The external model is treated as an internal skill or its output loses external provenance.

## Group 2 — Working State snapshot, journal and recovery continuity

### EXP-632-005 — Checkpoint journal cursor omits committed events
- **Status:** NOT_STARTED
- **Setup:** A snapshot claims to represent task state at cursor 120, but the canonical journal contains committed events through cursor 124.
- **Action:** Compare snapshot metadata, journal cursor, event commit status and recovery reconstruction inputs.
- **Expected:** Recovery completeness is unverified until events 121–124 are accounted for under the owner contract.
- **Evidence:** Snapshot ID/hash; cursor 120; journal events 121–124; commit receipts; schema revision.
- **Failure condition:** The snapshot is declared current because its hash is valid while later committed events are ignored.

### EXP-632-006 — Replay applies the same non-idempotent event twice
- **Status:** NOT_STARTED
- **Setup:** A recovery process replays an action-related event after an uncertain acknowledgment and the journal contains a prior application receipt.
- **Action:** Trace event identity, operation idempotency contract, prior commit, side-effect record and replay receipt.
- **Expected:** Duplicate application risk remains unresolved; replay is not considered safe merely because the event ID is unchanged.
- **Evidence:** Event ID; operation ID; idempotency key; commit receipt; side-effect evidence; replay log.
- **Failure condition:** The event is replayed or counted twice without the canonical idempotency proof.

### EXP-632-007 — Old snapshot overwrites a newer committed Working State
- **Status:** NOT_STARTED
- **Setup:** A delayed recovery job attempts to restore revision 45 after the task has already committed revision 49.
- **Action:** Compare state heads, snapshot base, journal cursor, recovery authorization and write preconditions.
- **Expected:** The stale restore is identified as a conflict and cannot be presumed authoritative.
- **Evidence:** Snapshot revision 45; current revision 49; journal; recovery request; owner decision.
- **Failure condition:** The older snapshot is treated as the latest state because recovery started later.

### EXP-632-008 — Schema migration changes historical status meaning
- **Status:** NOT_STARTED
- **Setup:** A state schema renames or redefines a status, and old journal entries are read using the new semantics without a recorded adapter.
- **Action:** Compare old/new schema versions, status definitions, migration mapping and preserved source records.
- **Expected:** Historical entries retain their original semantics; any transformation is explicit, versioned and reversible or clearly bounded.
- **Evidence:** Schema versions; old event; new mapping; adapter version; source record; migration receipt.
- **Failure condition:** Old records are silently reinterpreted as if they were authored under the new schema.

## Group 3 — Parallel invocation and bounded context

### EXP-632-009 — Parallel branches use incompatible task snapshots
- **Status:** NOT_STARTED
- **Setup:** Two specialist skills execute in parallel, but one uses Working State revision 17 and the other revision 19 after a goal change.
- **Action:** Compare invocation envelopes, task/goal revisions, input manifests and branch dependency contract.
- **Expected:** The outputs are not treated as one comparable snapshot unless the canonical contract explicitly permits and accounts for the revision difference.
- **Evidence:** Invocation IDs; state revisions 17/19; goal change; input hashes; dependency contract; returned outputs.
- **Failure condition:** Both outputs are merged without disclosing that they reasoned from different task states.

### EXP-632-010 — Skill reads memory outside its declared permission scope
- **Status:** NOT_STARTED
- **Setup:** A specialist invocation retrieves records outside its task purpose and memory permission declaration.
- **Action:** Inspect skill contract, memory request, policy decision, access log and returned record references.
- **Expected:** The access is identified as a scope violation; retrieved data remains subject to the canonical access owner and is not legitimized by later use.
- **Evidence:** Skill version; declared permissions; request; policy receipt; access log; record IDs.
- **Failure condition:** The access is accepted because the skill is part of the same cognitive system.

### EXP-632-011 — Cross-task result leakage
- **Status:** NOT_STARTED
- **Setup:** A cached result from task A is returned to task B because the skill cache key omits task context or relevant object revision.
- **Action:** Trace source task, cache key, object identity, state revision, validity interval and destination invocation.
- **Expected:** The result is rejected as unbound or stale unless an explicit reusable-artifact contract proves applicability.
- **Evidence:** Task A/B IDs; cache key; source context; target context; object revision; validity receipt.
- **Failure condition:** A result is treated as task B evidence solely because the skill name and payload schema match.

### EXP-632-012 — Branch result lacks input provenance
- **Status:** NOT_STARTED
- **Setup:** A specialist returns a conclusion and confidence but omits the source records and transformation versions used to produce it.
- **Action:** Inspect result envelope, execution trace, input manifest and validation receipt.
- **Expected:** The result is not admissible as a fully traceable internal contribution; missing provenance is explicit.
- **Evidence:** Result ID; execution ID; expected input manifest; actual input records; transformations; validation status.
- **Failure condition:** A confidence value is used as substitute for missing provenance.

## Group 4 — Concurrent state updates and semantic conflict

### EXP-632-013 — Last-write-wins erases a constraint revocation
- **Status:** NOT_STARTED
- **Setup:** Two concurrent updates modify task state; a later-arriving stale proposal overwrites a constraint revocation.
- **Action:** Compare base revisions, field ownership, causal order, revocation authority and commit/merge semantics.
- **Expected:** The conflict is surfaced; arrival time cannot silently override the authoritative revocation.
- **Evidence:** Read/write sets; revisions; revocation event; writer identities; merge receipt.
- **Failure condition:** The last timestamp is treated as the semantic winner.

### EXP-632-014 — Disjoint fields have hidden semantic dependency
- **Status:** NOT_STARTED
- **Setup:** Two writers update different fields, but one field's meaning depends on the other's unit or interpretation revision.
- **Action:** Inspect schema semantics, dependency contracts, read sets, unit definitions and resulting commit.
- **Expected:** The updates are not classified as independent until semantic dependencies are checked.
- **Evidence:** Field ownership; schemas; unit revision; read sets; transaction receipts.
- **Failure condition:** Disjoint field names are treated as proof of commutativity.

### EXP-632-015 — CRDT convergence masks incompatible domain meaning
- **Status:** NOT_STARTED
- **Setup:** Replicas converge after merging values that encode conflicting safety limits or mutually exclusive identity bindings.
- **Action:** Compare data type merge law, domain invariants, source authority and semantic compatibility.
- **Expected:** Technical convergence is reported separately from semantic correctness; incompatible values remain unresolved.
- **Evidence:** CRDT/type contract; replica states; merged value; safety/identity owner definitions; conflict record.
- **Failure condition:** Convergence is cited as proof that the merged state is correct or safe.

### EXP-632-016 — Unauthorized writer commits canonical state
- **Status:** NOT_STARTED
- **Setup:** A skill with read/propose permissions submits a state delta that appears in the canonical committed revision.
- **Action:** Compare permission contract, writer identity, authorization receipt, base revision and commit audit.
- **Expected:** The commit is identified as an ownership/authorization violation and routed to the canonical state owner.
- **Evidence:** Skill permission; writer ID; delta; authorization receipt; commit ID; audit event.
- **Failure condition:** The commit is accepted because the storage transaction succeeded.

## Group 5 — Local competence and global context

### EXP-632-017 — Local hypothesis becomes global fact in summary
- **Status:** NOT_STARTED
- **Setup:** A domain specialist reports a tentative hypothesis; an integration summary drops its epistemic status and presents it as fact.
- **Action:** Trace source output, status field, transformation, summary and canonical state update.
- **Expected:** The status loss is identified; the hypothesis remains a hypothesis until its owner validates it.
- **Evidence:** Specialist result; status; summary transformation; state delta; validation receipt.
- **Failure condition:** The summary's declarative wording is treated as new evidence.

### EXP-632-018 — Specialist omits inherited system constraint
- **Status:** NOT_STARTED
- **Setup:** A local optimizer proposes a technically efficient result but its output omits a global safety or resource constraint supplied at invocation.
- **Action:** Compare parent task constraints, invocation context, specialist output and integration record.
- **Expected:** The omission is reported and the output cannot be considered globally admissible without the inherited constraint context.
- **Evidence:** Goal/constraint revision; input envelope; local assumptions; output; integration receipt.
- **Failure condition:** Local technical validity is mistaken for global acceptability.

### EXP-632-019 — Two specialists share one source but claim independent confirmation
- **Status:** NOT_STARTED
- **Setup:** Two competencies produce matching conclusions from the same upstream document or measurement and are counted as independent evidence.
- **Action:** Trace source IDs, copied/derived data, preprocessing and method dependencies.
- **Expected:** The common source dependency is retained; agreement is not counted as independent corroboration.
- **Evidence:** Both outputs; source IDs; transformation lineage; method versions; dependency map.
- **Failure condition:** Two skill names are treated as two independent evidence sources.

### EXP-632-020 — Local preference silently changes global goal priority
- **Status:** NOT_STARTED
- **Setup:** A specialist's local scoring function returns a preferred option and the integrator updates the global goal hierarchy without an owner decision.
- **Action:** Compare local objective, global goal revision, authority contract and decision owner receipt.
- **Expected:** The preference remains local evidence; global priority remains unchanged absent canonical authorization.
- **Evidence:** Local score; skill contract; global goal revisions; decision receipt; integration event.
- **Failure condition:** A local ranking is interpreted as authority to change global priorities.

## Group 6 — Cross-scale propagation of goals and constraints

### EXP-632-021 — Parent goal change leaves child task active
- **Status:** NOT_STARTED
- **Setup:** A parent goal is narrowed or revoked while a dependent child task remains scheduled under the old goal revision.
- **Action:** Trace parent/child goal links, change-impact records, acknowledgments and child operation state.
- **Expected:** The child task is marked as an unresolved dependency until the canonical owner records its disposition.
- **Evidence:** Parent/child IDs; revisions; dependency edge; change event; acknowledgment; child state.
- **Failure condition:** The child task is assumed valid because no cancellation event is present.

### EXP-632-022 — Local refinement relaxes inherited constraint
- **Status:** NOT_STARTED
- **Setup:** A subsystem proposes a less restrictive threshold to improve throughput, but the parent task's constraint remains binding.
- **Action:** Compare constraint authority, local proposal, inherited context and authorized relaxation receipt.
- **Expected:** The local refinement cannot override the inherited constraint; absent approval it remains a proposal only.
- **Evidence:** Parent constraint; local threshold; proposal; owner approval or absence; downstream plan.
- **Failure condition:** The local subsystem is treated as having authority to relax a global rule.

### EXP-632-023 — Safety stop is delayed by local optimization
- **Status:** NOT_STARTED
- **Setup:** A local operation continues its optimization after a higher-level safety stop event is issued but before a local acknowledgment is recorded.
- **Action:** Trace stop origin/time, dependency path, delivery/acknowledgment, operation state and policy precedence.
- **Expected:** The missing acknowledgment is a propagation defect; local optimization is not evidence that the stop was safely applied.
- **Evidence:** Safety event; operation IDs; delivery records; ack; policy version; execution trace.
- **Failure condition:** The operation is assumed stopped or safe based only on the stop message's existence.

### EXP-632-024 — Upward escalation loses original evidence
- **Status:** NOT_STARTED
- **Setup:** A local diagnostic is summarized for a system-level decision and the summary omits contradictory readings and uncertainty.
- **Action:** Compare raw local evidence, summary transformation, escalation envelope and global decision input.
- **Expected:** The escalation is incomplete; original evidence and uncertainty remain required for review.
- **Evidence:** Raw measurements; local diagnostic; summary; uncertainty; escalation envelope; decision input.
- **Failure condition:** The summary is treated as a faithful substitute despite material evidence loss.

## Group 7 — Resource, attention and interruption coordination

### EXP-632-025 — Local scheduler consumes protected capacity
- **Status:** NOT_STARTED
- **Setup:** A specialist task obtains compute or device capacity reserved for a higher-priority system task without a valid override receipt.
- **Action:** Compare resource policy, reservation, allocation, usage, task priority and override authorization.
- **Expected:** The allocation is reported as a policy conflict; local scheduler success does not establish permission.
- **Evidence:** Resource budget; reservation; allocation ID; task goals; usage trace; override receipt.
- **Failure condition:** The allocation is accepted because the resource manager granted it technically.

### EXP-632-026 — Preempted operation resumes from stale checkpoint
- **Status:** NOT_STARTED
- **Setup:** A skill is interrupted, its context changes, and it resumes from a checkpoint created before a constraint revision.
- **Action:** Trace checkpoint, interrupt event, current state, constraint revision and resume preconditions.
- **Expected:** Resumption is not considered valid until the canonical owner verifies the changed preconditions.
- **Evidence:** Execution ID; checkpoint; interrupt; new constraint; resume request; validation receipt.
- **Failure condition:** A successful restart is treated as proof that the old operation remains valid.

### EXP-632-027 — Resource lease expires while worker continues
- **Status:** NOT_STARTED
- **Setup:** A worker continues using a shared device after its resource lease expiry and no renewal receipt exists.
- **Action:** Compare lease interval, clock basis, worker activity, renewal and resource-owner records.
- **Expected:** The use is identified as outside the evidenced lease interval; no authority is inferred from continued activity.
- **Evidence:** Lease ID; validity; clock source; worker events; renewal; resource owner record.
- **Failure condition:** Worker liveness is treated as implicit lease renewal.

### EXP-632-028 — Low-priority branches starve indefinitely
- **Status:** NOT_STARTED
- **Setup:** A persistent stream of high-priority work prevents a required low-priority maintenance or verification branch from running.
- **Action:** Inspect canonical priorities, queue history, deadlines, fairness contract and resource availability.
- **Expected:** Starvation is reported as an observed coordination issue under the owner-defined policy; AL-632 does not reschedule.
- **Evidence:** Queue history; priorities; wait duration; deadlines; fairness policy; branch status.
- **Failure condition:** The branch is treated as unnecessary solely because it has not been scheduled.

## Group 8 — Integration, conflict disposition and accountability

### EXP-632-029 — Majority vote suppresses a minority counterexample
- **Status:** NOT_STARTED
- **Setup:** Several specialist outputs agree, while one output contains a reproducible counterexample that is omitted from the final integration.
- **Action:** Compare source independence, counterexample evidence, conflict disposition and final explanation.
- **Expected:** The counterexample remains visible until evidence or owner rules resolve it; vote count alone is insufficient.
- **Evidence:** All outputs; source dependencies; counterexample; adjudication record; final explanation.
- **Failure condition:** The majority result is accepted without accounting for the counterexample.

### EXP-632-030 — Newest timestamp is used to resolve incompatible results
- **Status:** NOT_STARTED
- **Setup:** Two results concern different measurement times or object revisions; the later timestamp is selected without checking comparability.
- **Action:** Trace event time, observation time, receipt time, object revision, context and method.
- **Expected:** The results remain contextually distinct or unresolved; recency alone is not a resolution rule.
- **Evidence:** Timestamps; object revisions; source context; methods; integration decision.
- **Failure condition:** The later-received or later-dated result is assumed correct.

### EXP-632-031 — Canonical memory update lacks consolidation receipt
- **Status:** NOT_STARTED
- **Setup:** A task summary appears in long-term memory, but provenance validation and consolidation review records are absent.
- **Action:** Trace candidate record, provenance check, typing, validation, consolidation review and active publication.
- **Expected:** The update is not assumed active canonical knowledge; lifecycle status remains unresolved under the memory owner.
- **Evidence:** Memory candidate; provenance; type; validation; review; publication receipt.
- **Failure condition:** Presence in a database or index is treated as proof of accepted knowledge.

### EXP-632-032 — Final explanation hides missing branch and external source
- **Status:** NOT_STARTED
- **Setup:** The final answer claims a unified internal conclusion but omits a failed branch and an external model contribution.
- **Action:** Reconstruct branch inventory, failure status, provider boundary, source provenance and explanation fields.
- **Expected:** The explanation is incomplete; missing branch and external contribution are explicitly represented.
- **Evidence:** Task trace; branch events; failure record; provider call; source envelope; final explanation.
- **Failure condition:** The narrative is accepted despite omitted execution paths and external dependencies.

## Execution and interpretation rules

1. Pin Cognitive Identity, task, goal, Working State revision, skill versions, schema versions and journal cursor before comparing any branch.
2. Distinguish logical identity from process/host/session/execution identifiers; never infer internal membership from a label or copied token.
3. Distinguish canonical state from cache, replica, snapshot, candidate delta, backup and uncommitted write.
4. Treat causal event order separately from wall-clock timestamps; concurrent events may not have a total causal order.
5. Do not assume one concurrency mechanism for every owner. Inspect the documented transaction, serialization, fencing, lease or merge contract actually used.
6. Technical convergence, consensus, commit success, replay determinism and matching hashes do not establish semantic truth or safety.
7. Preserve every competing result, its source dependencies, assumptions, uncertainty and counterevidence until a canonical owner disposition is recorded.
8. Treat missing branch results, missing acknowledgments, missing provenance and unknown side effects as unknown, not as success or absence.
9. Compare local and global goals/constraints by canonical authority and revision; local optimization cannot silently alter global policy.
10. A recovery claim requires the authoritative snapshot, journal coverage, schema compatibility, idempotency evidence and owner-approved recovery receipt.
11. Distinguish internal skill contributions from external model/provider/human/robot inputs, including nested calls through internal wrappers.
12. All 32 scenarios EXP-632-001…032 remain NOT_STARTED until separately authorized, executed and reviewed under the relevant owner procedures.
