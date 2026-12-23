# AL-AR04-543 — Executive Control Validation Plan

**Статус:** proposed validation plan. Все сценарии NOT_STARTED; фактическое исполнение не заявляется.

Scenarios use static fixtures, read-only snapshots and controlled mock task contexts. They do not execute external actions or start background services.

### EXP-543-001

- **Status:** NOT_STARTED
- **Purpose:** Register an active task with canonical goal reference.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-002

- **Status:** NOT_STARTED
- **Purpose:** Reject task context without owner or provenance.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-003

- **Status:** NOT_STARTED
- **Purpose:** Keep task identity stable across focus changes.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-004

- **Status:** NOT_STARTED
- **Purpose:** Separate focus state from long-term priority.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-005

- **Status:** NOT_STARTED
- **Purpose:** Separate urgency from importance.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-006

- **Status:** NOT_STARTED
- **Purpose:** Allocate a single primary focus under constrained capacity.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-007

- **Status:** NOT_STARTED
- **Purpose:** Represent bounded background monitoring without claiming parallel execution.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-008

- **Status:** NOT_STARTED
- **Purpose:** Select focus using dependency readiness and deadlines.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-009

- **Status:** NOT_STARTED
- **Purpose:** Defer a high-value task due to unavailable resources.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-010

- **Status:** NOT_STARTED
- **Purpose:** Preserve deferred task review trigger.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-011

- **Status:** NOT_STARTED
- **Purpose:** Prevent novelty-only notification from capturing focus.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-012

- **Status:** NOT_STARTED
- **Purpose:** Prevent repeated low-value alerts from starving committed work.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-013

- **Status:** NOT_STARTED
- **Purpose:** Apply user-directed interruption priority according to policy.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-014

- **Status:** NOT_STARTED
- **Purpose:** Classify safety-critical interruption.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-015

- **Status:** NOT_STARTED
- **Purpose:** Classify incidental interruption.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-016

- **Status:** NOT_STARTED
- **Purpose:** Estimate interruption cost for unfinished reasoning.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-017

- **Status:** NOT_STARTED
- **Purpose:** Protect a declared critical section from unsafe interruption.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-018

- **Status:** NOT_STARTED
- **Purpose:** Checkpoint task phase before suspension.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-019

- **Status:** NOT_STARTED
- **Purpose:** Checkpoint unresolved questions and assumptions.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-020

- **Status:** NOT_STARTED
- **Purpose:** Checkpoint pending side effects.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-021

- **Status:** NOT_STARTED
- **Purpose:** Reject suspension when checkpoint is incomplete and unsafe.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-022

- **Status:** NOT_STARTED
- **Purpose:** Restore context from valid checkpoint.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-023

- **Status:** NOT_STARTED
- **Purpose:** Detect stale source data after suspension.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-024

- **Status:** NOT_STARTED
- **Purpose:** Detect changed policy before resume.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-025

- **Status:** NOT_STARTED
- **Purpose:** Detect changed repository branch before resume.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-026

- **Status:** NOT_STARTED
- **Purpose:** Revalidate dependencies before resuming task.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-027

- **Status:** NOT_STARTED
- **Purpose:** Verify authorization before resuming external operation.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-028

- **Status:** NOT_STARTED
- **Purpose:** Prevent duplicate execution after uncertain interruption.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-029

- **Status:** NOT_STARTED
- **Purpose:** Use idempotency key for repeatable operation.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-030

- **Status:** NOT_STARTED
- **Purpose:** Switch task using disengage-checkpoint-select-retrieve-revalidate-configure-resume sequence.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-031

- **Status:** NOT_STARTED
- **Purpose:** Measure switch cost without assuming universal fixed cost.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-032

- **Status:** NOT_STARTED
- **Purpose:** Batch compatible tasks without merging provenance.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-033

- **Status:** NOT_STARTED
- **Purpose:** Reject batching that violates deadline.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-034

- **Status:** NOT_STARTED
- **Purpose:** Filter irrelevant input using task relevance.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-035

- **Status:** NOT_STARTED
- **Purpose:** Preserve suppressed signal provenance.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-036

- **Status:** NOT_STARTED
- **Purpose:** Reactivate suppressed signal after context change.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-037

- **Status:** NOT_STARTED
- **Purpose:** Allow safety-critical signal to bypass ordinary inhibition.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-038

- **Status:** NOT_STARTED
- **Purpose:** Treat prompt injection as untrusted input.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-039

- **Status:** NOT_STARTED
- **Purpose:** Detect false suppression in controlled fixture.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-040

- **Status:** NOT_STARTED
- **Purpose:** Detect missed critical signal in controlled fixture.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-041

- **Status:** NOT_STARTED
- **Purpose:** Detect repeated attentional capture.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-042

- **Status:** NOT_STARTED
- **Purpose:** Separate salience from urgency.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-043

- **Status:** NOT_STARTED
- **Purpose:** Keep focus decision rationale inspectable.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-044

- **Status:** NOT_STARTED
- **Purpose:** Track active working-set pressure.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-045

- **Status:** NOT_STARTED
- **Purpose:** Detect overload from context and review burden.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-046

- **Status:** NOT_STARTED
- **Purpose:** Reduce concurrency under overload.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-047

- **Status:** NOT_STARTED
- **Purpose:** Defer low-priority task without losing its state.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-048

- **Status:** NOT_STARTED
- **Purpose:** Stop safely when overload cannot be resolved.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-049

- **Status:** NOT_STARTED
- **Purpose:** Preserve full detail behind context capsule pointers.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-050

- **Status:** NOT_STARTED
- **Purpose:** Ensure context compression does not erase constraints.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-051

- **Status:** NOT_STARTED
- **Purpose:** Detect context contamination between unrelated tasks.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-052

- **Status:** NOT_STARTED
- **Purpose:** Restore conflicting task contexts separately.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-053

- **Status:** NOT_STARTED
- **Purpose:** Revalidate artifact version on resume.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-054

- **Status:** NOT_STARTED
- **Purpose:** Revalidate branch and commit identity on code task resume.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-055

- **Status:** NOT_STARTED
- **Purpose:** Register a time-triggered prospective intention.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-056

- **Status:** NOT_STARTED
- **Purpose:** Register an event-triggered prospective intention.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-057

- **Status:** NOT_STARTED
- **Purpose:** Distinguish reminder record from authorized action.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-058

- **Status:** NOT_STARTED
- **Purpose:** Detect due intention at declared checkpoint.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-059

- **Status:** NOT_STARTED
- **Purpose:** Preserve pending intention through ordinary focus switch.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-060

- **Status:** NOT_STARTED
- **Purpose:** Expire intention according to explicit policy.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-061

- **Status:** NOT_STARTED
- **Purpose:** Escalate critical overdue intention.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-062

- **Status:** NOT_STARTED
- **Purpose:** Prevent duplicate intention execution.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-063

- **Status:** NOT_STARTED
- **Purpose:** Require evidence before marking intention completed.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-064

- **Status:** NOT_STARTED
- **Purpose:** Record intention cancellation rationale.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-065

- **Status:** NOT_STARTED
- **Purpose:** Prevent intention loss during overload.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-066

- **Status:** NOT_STARTED
- **Purpose:** Distinguish uncertain execution status from failure.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-067

- **Status:** NOT_STARTED
- **Purpose:** Use fairness aging without overriding safety constraints.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-068

- **Status:** NOT_STARTED
- **Purpose:** Detect starvation of a low-frequency mandatory task.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-069

- **Status:** NOT_STARTED
- **Purpose:** Apply emergency override and checkpoint displaced task.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-070

- **Status:** NOT_STARTED
- **Purpose:** Restore displaced task only after revalidation.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-071

- **Status:** NOT_STARTED
- **Purpose:** Release unused resource reservation.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-072

- **Status:** NOT_STARTED
- **Purpose:** Attribute resource use to task version.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-073

- **Status:** NOT_STARTED
- **Purpose:** Prevent focus state from creating new permissions.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-074

- **Status:** NOT_STARTED
- **Purpose:** Prevent task activation from authorizing network access.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-075

- **Status:** NOT_STARTED
- **Purpose:** Prevent focus from authorizing file mutation or deployment.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-076

- **Status:** NOT_STARTED
- **Purpose:** Prevent focus from authorizing physical actuation.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-077

- **Status:** NOT_STARTED
- **Purpose:** Ensure AL-534 remains task orchestration owner.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-078

- **Status:** NOT_STARTED
- **Purpose:** Ensure AL-536 remains resource owner.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-079

- **Status:** NOT_STARTED
- **Purpose:** Ensure AL-537 remains context owner.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-080

- **Status:** NOT_STARTED
- **Purpose:** Ensure AL-538 remains memory lifecycle owner.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-081

- **Status:** NOT_STARTED
- **Purpose:** Ensure no second ontology or parallel task database is introduced.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-082

- **Status:** NOT_STARTED
- **Purpose:** Verify focus, switch, inhibition and resume events are auditable.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

### EXP-543-083

- **Status:** NOT_STARTED
- **Purpose:** Verify all scenarios remain NOT_STARTED.
- **Evidence:** task/version references, focus decision, policy snapshot, checkpoint, context freshness checks and controlled audit trace.
- **Failure condition:** lost task state, stale resume, unjustified focus change, missed critical signal, hidden context loss, duplicate execution or unauthorized action.

## Exit criteria

- Focus, priority, urgency and resource priority are distinct.
- Task switching follows an auditable safe transition.
- Checkpoints preserve all data needed for correct resume.
- Stale context and uncertain side-effect states block unsafe continuation.
- Inhibition suppresses distraction without erasing signal provenance.
- Overload causes bounded graceful degradation.
- Prospective intentions remain distinct from authorization and execution.
- All scenarios remain NOT_STARTED until actually run.

### EXP-543-084

- **Status:** NOT_STARTED
- **Purpose:** Verify that checkpoint creation, partial failure, recovery and context-capsule restoration preserve canonical references, omission disclosure, provenance and audit history.
- **Evidence:** checkpoint versions, capsule reference manifest, recovery trace, canonical artifact identifiers and audit events.
- **Failure condition:** missing canonical reference, hidden omission, fabricated state, untracked duplicate memory or lost recovery history.
