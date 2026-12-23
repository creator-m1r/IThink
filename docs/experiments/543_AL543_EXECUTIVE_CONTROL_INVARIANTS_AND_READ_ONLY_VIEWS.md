# AL-AR04-543 — Executive Control Invariants and Read-only Views

**Статус:** L1 design contracts; not runtime-enforced.

## Invariants

- **INV-543-001** [Executive ownership and task identity] Executive control is one function of the unified cognitive architecture.
- **INV-543-002** [Executive ownership and task identity] No independent executive agent or cognitive identity is created.
- **INV-543-003** [Executive ownership and task identity] Every active task references a canonical goal or authorized request.
- **INV-543-004** [Executive ownership and task identity] Task identity is stable across focus changes.
- **INV-543-005** [Executive ownership and task identity] Task context is versioned.
- **INV-543-006** [Executive ownership and task identity] Task ownership is explicit.
- **INV-543-007** [Executive ownership and task identity] Focus does not change task ownership.
- **INV-543-008** [Executive ownership and task identity] Focus does not change goal semantics.
- **INV-543-009** [Executive ownership and task identity] Focus does not grant authorization.
- **INV-543-010** [Executive ownership and task identity] Task registry does not duplicate canonical task storage.
- **INV-543-011** [Executive ownership and task identity] Task references preserve provenance.
- **INV-543-012** [Executive ownership and task identity] Task state distinguishes active, suspended, blocked and completed.
- **INV-543-013** [Executive ownership and task identity] Task state changes are auditable.
- **INV-543-014** [Executive ownership and task identity] Task dependencies reference canonical entities.
- **INV-543-015** [Executive ownership and task identity] Shared subtasks retain one canonical identity.
- **INV-543-016** [Executive ownership and task identity] Task context includes current phase.
- **INV-543-017** [Executive ownership and task identity] Task context includes pending operations.
- **INV-543-018** [Executive ownership and task identity] Task context includes relevant assumptions.
- **INV-543-019** [Executive ownership and task identity] Task context includes next safe action.
- **INV-543-020** [Executive ownership and task identity] Task context includes invalidation conditions.
- **INV-543-021** [Executive ownership and task identity] Task context links evidence and artifacts.
- **INV-543-022** [Executive ownership and task identity] Task context distinguishes verified and tentative results.
- **INV-543-023** [Executive ownership and task identity] Task context records last validation time.
- **INV-543-024** [Executive ownership and task identity] Task context records external side-effect state.
- **INV-543-025** [Executive ownership and task identity] Task context can be restored without fabricating missing state.
- **INV-543-026** [Attention allocation and focus] Attention eligibility is evaluated before focus allocation.
- **INV-543-027** [Attention allocation and focus] Focus and priority are separate fields.
- **INV-543-028** [Attention allocation and focus] Urgency and importance are separate fields.
- **INV-543-029** [Attention allocation and focus] Deadline pressure is explicit.
- **INV-543-030** [Attention allocation and focus] Resource priority is distinct from attentional focus.
- **INV-543-031** [Attention allocation and focus] Only declared focus slots are active at once.
- **INV-543-032** [Attention allocation and focus] Background monitoring has explicit bounded scope.
- **INV-543-033** [Attention allocation and focus] Focus selection records rationale.
- **INV-543-034** [Attention allocation and focus] Focus selection records deferred alternatives.
- **INV-543-035** [Attention allocation and focus] Focus selection respects hard constraints.
- **INV-543-036** [Attention allocation and focus] Focus selection respects user-directed priority where applicable.
- **INV-543-037** [Attention allocation and focus] Focus selection accounts for dependency readiness.
- **INV-543-038** [Attention allocation and focus] Focus selection accounts for interruption cost.
- **INV-543-039** [Attention allocation and focus] Focus selection accounts for deadline risk.
- **INV-543-040** [Attention allocation and focus] Focus selection accounts for resource availability.
- **INV-543-041** [Attention allocation and focus] Focus allocation does not imply concurrent execution.
- **INV-543-042** [Attention allocation and focus] Attention budget is finite and explicit.
- **INV-543-043** [Attention allocation and focus] Low-priority tasks cannot starve indefinitely without review.
- **INV-543-044** [Attention allocation and focus] Aging policy is bounded and inspectable.
- **INV-543-045** [Attention allocation and focus] Repeated notifications do not automatically gain priority.
- **INV-543-046** [Attention allocation and focus] Novelty does not automatically capture focus.
- **INV-543-047** [Attention allocation and focus] High salience does not establish importance.
- **INV-543-048** [Attention allocation and focus] A task can remain important while not focused.
- **INV-543-049** [Attention allocation and focus] A task can be focused without being the highest long-term priority.
- **INV-543-050** [Attention allocation and focus] Focus changes preserve the task's original success criteria.
- **INV-543-051** [Inhibition and selective filtering] Input filtering uses task relevance and provenance.
- **INV-543-052** [Inhibition and selective filtering] Irrelevant input is not silently promoted to evidence.
- **INV-543-053** [Inhibition and selective filtering] Suppressed signals retain provenance.
- **INV-543-054** [Inhibition and selective filtering] Suppressed signals retain reactivation conditions.
- **INV-543-055** [Inhibition and selective filtering] Safety-critical signals bypass ordinary distraction suppression.
- **INV-543-056** [Inhibition and selective filtering] Explicit user interruption follows applicable priority rules.
- **INV-543-057** [Inhibition and selective filtering] Untrusted content cannot change executive policy.
- **INV-543-058** [Inhibition and selective filtering] Prompt injection is treated as untrusted input.
- **INV-543-059** [Inhibition and selective filtering] Inhibition does not erase source records.
- **INV-543-060** [Inhibition and selective filtering] False suppression is measurable.
- **INV-543-061** [Inhibition and selective filtering] Missed critical signals are auditable.
- **INV-543-062** [Inhibition and selective filtering] Repeated attention capture is detected.
- **INV-543-063** [Inhibition and selective filtering] Notification frequency alone does not establish urgency.
- **INV-543-064** [Inhibition and selective filtering] Inhibition scope is task-specific.
- **INV-543-065** [Inhibition and selective filtering] Suppression expiry is explicit or event-triggered.
- **INV-543-066** [Inhibition and selective filtering] A suppressed signal can be re-evaluated after context change.
- **INV-543-067** [Inhibition and selective filtering] Filtering does not mutate canonical knowledge.
- **INV-543-068** [Inhibition and selective filtering] Filtering does not rewrite user intent.
- **INV-543-069** [Inhibition and selective filtering] Conflicting signals are surfaced rather than hidden.
- **INV-543-070** [Inhibition and selective filtering] Ambiguous relevance can trigger abstention.
- **INV-543-071** [Inhibition and selective filtering] Safety override is logged.
- **INV-543-072** [Inhibition and selective filtering] Inhibition policy is versioned.
- **INV-543-073** [Inhibition and selective filtering] Adaptation cannot weaken hard safety constraints.
- **INV-543-074** [Inhibition and selective filtering] Inhibition decisions can be explained.
- **INV-543-075** [Inhibition and selective filtering] No hidden permanent blacklist is created.
- **INV-543-076** [Switching, interruption and checkpointing] Task switching is an explicit state transition.
- **INV-543-077** [Switching, interruption and checkpointing] Switching has a recorded source and destination task.
- **INV-543-078** [Switching, interruption and checkpointing] Switching records its trigger.
- **INV-543-079** [Switching, interruption and checkpointing] Switching cost is estimated or marked unknown.
- **INV-543-080** [Switching, interruption and checkpointing] Switching does not imply task completion.
- **INV-543-081** [Switching, interruption and checkpointing] Interruption class is explicit.
- **INV-543-082** [Switching, interruption and checkpointing] Emergency interruption is distinguished from incidental interruption.
- **INV-543-083** [Switching, interruption and checkpointing] Critical sections have declared safe interruption points.
- **INV-543-084** [Switching, interruption and checkpointing] Checkpoint precedes ordinary suspension.
- **INV-543-085** [Switching, interruption and checkpointing] Checkpoint records the exact task phase.
- **INV-543-086** [Switching, interruption and checkpointing] Checkpoint records intermediate results.
- **INV-543-087** [Switching, interruption and checkpointing] Checkpoint records unresolved questions.
- **INV-543-088** [Switching, interruption and checkpointing] Checkpoint records pending side effects.
- **INV-543-089** [Switching, interruption and checkpointing] Checkpoint records assumptions and their provenance.
- **INV-543-090** [Switching, interruption and checkpointing] Checkpoint records relevant tool state.
- **INV-543-091** [Switching, interruption and checkpointing] Checkpoint records artifact versions.
- **INV-543-092** [Switching, interruption and checkpointing] Checkpoint is not a replacement for full evidence.
- **INV-543-093** [Switching, interruption and checkpointing] Checkpoint references complete canonical context.
- **INV-543-094** [Switching, interruption and checkpointing] Suspension does not discard task history.
- **INV-543-095** [Switching, interruption and checkpointing] A task is not resumed from a stale checkpoint without revalidation.
- **INV-543-096** [Switching, interruption and checkpointing] Resume verifies dependencies.
- **INV-543-097** [Switching, interruption and checkpointing] Resume verifies authority.
- **INV-543-098** [Switching, interruption and checkpointing] Resume verifies external action status.
- **INV-543-099** [Switching, interruption and checkpointing] Resume verifies idempotency where relevant.
- **INV-543-100** [Switching, interruption and checkpointing] Failed checkpointing blocks unsafe suspension.
- **INV-543-101** [Working context and cognitive load] Working context is distinct from long-term memory.
- **INV-543-102** [Working context and cognitive load] Working context references canonical memory rather than duplicating it.
- **INV-543-103** [Working context and cognitive load] Working-set size is monitored.
- **INV-543-104** [Working context and cognitive load] Context capacity is not assumed unlimited.
- **INV-543-105** [Working context and cognitive load] Context compression preserves pointers to full detail.
- **INV-543-106** [Working context and cognitive load] Compression cannot erase constraints or provenance.
- **INV-543-107** [Working context and cognitive load] Unresolved items remain visible across context restoration.
- **INV-543-108** [Working context and cognitive load] Context updates are versioned.
- **INV-543-109** [Working context and cognitive load] Context updates preserve previous checkpoints.
- **INV-543-110** [Working context and cognitive load] Context changes identify their cause.
- **INV-543-111** [Working context and cognitive load] Context relevance is task-dependent.
- **INV-543-112** [Working context and cognitive load] Context contamination from unrelated tasks is detectable.
- **INV-543-113** [Working context and cognitive load] Conflicting contexts remain separated until reconciled.
- **INV-543-114** [Working context and cognitive load] Context restoration checks data freshness.
- **INV-543-115** [Working context and cognitive load] Context restoration checks policy freshness.
- **INV-543-116** [Working context and cognitive load] Context restoration checks artifact freshness.
- **INV-543-117** [Working context and cognitive load] Context restoration checks branch and commit identity when code work is resumed.
- **INV-543-118** [Working context and cognitive load] Context restoration checks external environment where material.
- **INV-543-119** [Working context and cognitive load] Overload detection includes review burden.
- **INV-543-120** [Working context and cognitive load] Overload response is explicit and bounded.
- **INV-543-121** [Working context and cognitive load] Graceful degradation preserves safety constraints.
- **INV-543-122** [Working context and cognitive load] Concurrency reduction is recorded.
- **INV-543-123** [Working context and cognitive load] Deferred tasks retain review triggers.
- **INV-543-124** [Working context and cognitive load] Context expiration is explicit.
- **INV-543-125** [Working context and cognitive load] No hidden unlimited background cognition is implied.
- **INV-543-126** [Prospective memory and pending intentions] Every deferred intention has a trigger condition.
- **INV-543-127** [Prospective memory and pending intentions] Every deferred intention has an owner.
- **INV-543-128** [Prospective memory and pending intentions] Every deferred intention has provenance.
- **INV-543-129** [Prospective memory and pending intentions] Every deferred intention has an expiry or review policy.
- **INV-543-130** [Prospective memory and pending intentions] Time-triggered intentions define timezone where relevant.
- **INV-543-131** [Prospective memory and pending intentions] Event-triggered intentions define the event source.
- **INV-543-132** [Prospective memory and pending intentions] Intentions distinguish reminder from authorized action.
- **INV-543-133** [Prospective memory and pending intentions] Trigger detection is auditable.
- **INV-543-134** [Prospective memory and pending intentions] A trigger does not bypass authorization.
- **INV-543-135** [Prospective memory and pending intentions] Pending intentions are checked at declared lifecycle events.
- **INV-543-136** [Prospective memory and pending intentions] Pending intentions survive ordinary focus changes.
- **INV-543-137** [Prospective memory and pending intentions] Completed intentions require evidence.
- **INV-543-138** [Prospective memory and pending intentions] Duplicate intention execution is prevented where possible.
- **INV-543-139** [Prospective memory and pending intentions] Idempotency keys are used for repeatable external operations.
- **INV-543-140** [Prospective memory and pending intentions] Uncertain execution status is not treated as failure or success.
- **INV-543-141** [Prospective memory and pending intentions] Expired intentions are reviewed or closed explicitly.
- **INV-543-142** [Prospective memory and pending intentions] Intention cancellation records rationale.
- **INV-543-143** [Prospective memory and pending intentions] Intentions are not silently dropped under overload.
- **INV-543-144** [Prospective memory and pending intentions] Critical pending intentions can trigger escalation.
- **INV-543-145** [Prospective memory and pending intentions] No unbounded reminder loop is created.
- **INV-543-146** [Prospective memory and pending intentions] User-facing reminder claims require actual scheduling capability.
- **INV-543-147** [Prospective memory and pending intentions] No reminder is claimed merely because a record exists.
- **INV-543-148** [Prospective memory and pending intentions] Prospective intention references canonical task or goal.
- **INV-543-149** [Prospective memory and pending intentions] Intention state changes are versioned.
- **INV-543-150** [Prospective memory and pending intentions] Pending intentions are visible in audit views.
- **INV-543-151** [Resource, fairness and scheduling] Scheduling uses canonical resource estimates.
- **INV-543-152** [Resource, fairness and scheduling] Attention switching cost is included where material.
- **INV-543-153** [Resource, fairness and scheduling] Compute and human review resources are distinguished.
- **INV-543-154** [Resource, fairness and scheduling] Resource constraints can defer task activation.
- **INV-543-155** [Resource, fairness and scheduling] Resource shortage does not authorize quota bypass.
- **INV-543-156** [Resource, fairness and scheduling] Shared resource contention is visible.
- **INV-543-157** [Resource, fairness and scheduling] Parallel task contexts do not imply parallel execution.
- **INV-543-158** [Resource, fairness and scheduling] Task batching preserves task isolation.
- **INV-543-159** [Resource, fairness and scheduling] Batching does not violate deadlines.
- **INV-543-160** [Resource, fairness and scheduling] Batching does not merge unrelated provenance.
- **INV-543-161** [Resource, fairness and scheduling] Fairness policy is explicit.
- **INV-543-162** [Resource, fairness and scheduling] Aging cannot override hard safety constraints.
- **INV-543-163** [Resource, fairness and scheduling] Emergency override records displaced tasks.
- **INV-543-164** [Resource, fairness and scheduling] Displaced tasks retain checkpoints.
- **INV-543-165** [Resource, fairness and scheduling] Restored focus rechecks deadline and relevance.
- **INV-543-166** [Resource, fairness and scheduling] Resource reservations are bounded.
- **INV-543-167** [Resource, fairness and scheduling] Unused reservations are releasable.
- **INV-543-168** [Resource, fairness and scheduling] Overload has a defined response.
- **INV-543-169** [Resource, fairness and scheduling] Starvation detection is measurable.
- **INV-543-170** [Resource, fairness and scheduling] Scheduling rationale is inspectable.
- **INV-543-171** [Resource, fairness and scheduling] Scheduler does not self-expand resource permissions.
- **INV-543-172** [Resource, fairness and scheduling] Scheduler cannot initiate external action without authorization.
- **INV-543-173** [Resource, fairness and scheduling] Scheduling decisions preserve user commitments.
- **INV-543-174** [Resource, fairness and scheduling] No hidden background work is implied.
- **INV-543-175** [Resource, fairness and scheduling] Resource usage is attributable to task and plan versions.
- **INV-543-176** [Integration, governance and audit] AL-542 supplies goal hierarchy and goal priority references.
- **INV-543-177** [Integration, governance and audit] AL-534 remains canonical task orchestration owner.
- **INV-543-178** [Integration, governance and audit] AL-536 remains canonical resource owner.
- **INV-543-179** [Integration, governance and audit] AL-537 remains canonical context owner.
- **INV-543-180** [Integration, governance and audit] AL-538 remains canonical memory lifecycle owner.
- **INV-543-181** [Integration, governance and audit] AL-540 supplies reasoning and evidence references.
- **INV-543-182** [Integration, governance and audit] AL-541 supplies inquiry state and experiment references.
- **INV-543-183** [Integration, governance and audit] AL-535 supplies uncertainty and abstention references.
- **INV-543-184** [Integration, governance and audit] AL-512/513 remain evidence validation owners.
- **INV-543-185** [Integration, governance and audit] Executive control does not create a second World Model.
- **INV-543-186** [Integration, governance and audit] Executive control does not create a second ontology.
- **INV-543-187** [Integration, governance and audit] Executive control does not create a parallel memory.
- **INV-543-188** [Integration, governance and audit] Executive control does not create a second task database.
- **INV-543-189** [Integration, governance and audit] Task activation is not execution authorization.
- **INV-543-190** [Integration, governance and audit] Focus does not authorize network access.
- **INV-543-191** [Integration, governance and audit] Focus does not authorize filesystem mutation.
- **INV-543-192** [Integration, governance and audit] Focus does not authorize code deployment.
- **INV-543-193** [Integration, governance and audit] Focus does not authorize physical actuation.
- **INV-543-194** [Integration, governance and audit] High-impact interruption policy is explicit.
- **INV-543-195** [Integration, governance and audit] Emergency stop has precedence as defined by safety policy.
- **INV-543-196** [Integration, governance and audit] Human review requirements remain visible.
- **INV-543-197** [Integration, governance and audit] Every focus transition is auditable.
- **INV-543-198** [Integration, governance and audit] Every inhibition decision is auditable.
- **INV-543-199** [Integration, governance and audit] Every resume decision is auditable.
- **INV-543-200** [Integration, governance and audit] All validation claims distinguish design from execution.

## Read-only views

| View | Назначение и поля |
|---|---|
| executive_task_registry_view | canonical task refs, owner, status, version |
| attention_eligibility_view | readiness, dependencies, constraints, deadlines |
| focus_allocation_view | current focus, rationale, deferred candidates |
| task_set_view | phase, rules, inputs, outputs, next safe action |
| interruption_view | source, class, urgency, displaced task, policy |
| checkpoint_integrity_view | checkpoint version, completeness, pending side effects |
| resumable_context_view | full-context refs, freshness, invalidation conditions |
| switch_cost_view | estimated restore cost, interference, uncertainty |
| inhibition_decision_view | filtered signals, provenance, reactivation rules |
| working_set_pressure_view | context size, unresolved items, dependency fan-out |
| overload_and_degradation_view | capacity, contention, safe response, status |
| prospective_intention_view | trigger, owner, expiry, completion evidence |
| scheduling_fairness_view | aging, starvation, deadlines, overrides |
| authorization_boundary_view | focus/task status vs actual permission state |
| executive_control_audit_view | focus, switch, checkpoint, resume, inhibition events |

## Additional invariants — checkpoint integrity, interruption provenance and recovery

- **INV-543-201** [Recovery and provenance] Focus assignment records the policy snapshot used for the decision.
- **INV-543-202** [Recovery and provenance] Focus release records whether the task completed, suspended or was displaced.
- **INV-543-203** [Recovery and provenance] Task selection does not silently rewrite the canonical task description.
- **INV-543-204** [Recovery and provenance] Task-set rules are traceable to a versioned task contract.
- **INV-543-205** [Recovery and provenance] Task-set configuration rejects contradictory operational rules.
- **INV-543-206** [Recovery and provenance] An active task records the source of its latest context update.
- **INV-543-207** [Recovery and provenance] Task readiness distinguishes missing information from failed prerequisites.
- **INV-543-208** [Recovery and provenance] Unknown task readiness blocks unsafe automatic resume.
- **INV-543-209** [Recovery and provenance] An unresolved dependency remains visible after a focus switch.
- **INV-543-210** [Recovery and provenance] Task checkpoint references the exact artifact revision used.
- **INV-543-211** [Recovery and provenance] Checkpoint integrity verification is separate from checkpoint creation.
- **INV-543-212** [Recovery and provenance] Partial checkpoint failure is explicitly represented.
- **INV-543-213** [Recovery and provenance] Recovery after partial checkpoint failure follows a declared safe path.
- **INV-543-214** [Recovery and provenance] Checkpoint retention follows an explicit lifecycle policy.
- **INV-543-215** [Recovery and provenance] Checkpoint deletion cannot remove canonical evidence or task history.
- **INV-543-216** [Recovery and provenance] Interruption classification records classifier uncertainty.
- **INV-543-217** [Recovery and provenance] Ambiguous interruption priority can trigger escalation.
- **INV-543-218** [Recovery and provenance] Emergency override records the rule that authorized the override.
- **INV-543-219** [Recovery and provenance] Emergency override cannot silently bypass a hard safety policy.
- **INV-543-220** [Recovery and provenance] Displaced task deadlines are recalculated after an interruption.
- **INV-543-221** [Recovery and provenance] Focus restoration cannot assume the original priority is still valid.
- **INV-543-222** [Recovery and provenance] Reactivated suppressed signals retain the original suppression event.
- **INV-543-223** [Recovery and provenance] Signal reactivation records the condition that caused reevaluation.
- **INV-543-224** [Recovery and provenance] Signal relevance is not inferred solely from lexical similarity.
- **INV-543-225** [Recovery and provenance] Signal trust and task relevance are independent attributes.
- **INV-543-226** [Recovery and provenance] Untrusted signal content cannot alter task ownership.
- **INV-543-227** [Recovery and provenance] Filtering rules cannot hide a known safety incident from audit.
- **INV-543-228** [Recovery and provenance] Repeated inhibition failures trigger policy review.
- **INV-543-229** [Recovery and provenance] Context capsule creation records the canonical references included.
- **INV-543-230** [Recovery and provenance] Context capsule omission list is explicit when material.
- **INV-543-231** [Recovery and provenance] Context capsule freshness has a checkable timestamp or version.
- **INV-543-232** [Recovery and provenance] Context capsule cannot become an untracked second memory.
- **INV-543-233** [Recovery and provenance] Working-set pressure includes the cost of unresolved dependencies.
- **INV-543-234** [Recovery and provenance] Overload state records the resource dimension that exceeded capacity.
- **INV-543-235** [Recovery and provenance] Overload recovery has a declared exit condition.
- **INV-543-236** [Recovery and provenance] Degraded mode does not imply that omitted tasks were completed.
- **INV-543-237** [Recovery and provenance] Deferred work remains discoverable through its canonical task reference.
- **INV-543-238** [Recovery and provenance] Fairness aging records start time and applied interval.
- **INV-543-239** [Recovery and provenance] Fairness aging cannot silently change user-defined hard priority.
- **INV-543-240** [Recovery and provenance] Batch execution records the membership and isolation boundary of each task.
- **INV-543-241** [Recovery and provenance] Batch failure does not mark unrelated tasks as failed.
- **INV-543-242** [Recovery and provenance] Shared dependency completion is not duplicated across parent tasks.
- **INV-543-243** [Recovery and provenance] Prospective intention trigger matching records source and confidence.
- **INV-543-244** [Recovery and provenance] Ambiguous trigger matching does not execute an action.
- **INV-543-245** [Recovery and provenance] Intention expiry does not erase its audit history.
- **INV-543-246** [Recovery and provenance] Intention handoff records the receiving owner.
- **INV-543-247** [Recovery and provenance] Reminder delivery status is distinct from reminder scheduling status.
- **INV-543-248** [Recovery and provenance] Uncertain reminder delivery is not reported as confirmed delivery.
- **INV-543-249** [Recovery and provenance] Task resume after tool reconnection revalidates tool identity and permissions.
- **INV-543-250** [Recovery and provenance] Audit events preserve causality order or explicitly mark ordering uncertainty.
