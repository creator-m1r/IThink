# EXP-332 — AL-AR04-419 Working Memory and Attention Allocation Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-419  
**Scenario count:** 84 (T332-001–T332-084)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the specified context-integrity or attention-governance condition is met. It does not prove biological equivalence to human working memory.

## A. Workspace, goals and active context
- **T332-001:** Workspace has stable identity and task owner → `PASS`.
- **T332-002:** A task workspace lacks a declared goal → `GOAL_UNBOUND`.
- **T332-003:** Success conditions are explicit → `PASS`.
- **T332-004:** An old task's goal silently replaces current goal → `GOAL_CROSSOVER`.
- **T332-005:** Critical constraint remains pinned during focus changes → `PASS`.
- **T332-006:** Temporary state is confused with durable memory → `LIFECYCLE_COLLAPSED`.
- **T332-007:** Task context links to source records → `PASS`.
- **T332-008:** A task's scope is ambiguous and system requests clarification → `PASS`.
- **T332-009:** Active task has versioned context snapshot → `PASS`.
- **T332-010:** A child task inherits all parent context without filtering → `UNSCOPED_INHERITANCE`.
- **T332-011:** Working state is expired while durable episodes remain → `PASS`.
- **T332-012:** Task completion is inferred from workspace inactivity → `INACTIVITY_AS_COMPLETION`.

## B. Attention scoring, selection and capacity
- **T332-013:** Salience and urgency are separately represented → `PASS`.
- **T332-014:** One opaque score hides risk and confidence dimensions → `OPAQUE_PRIORITY`.
- **T332-015:** Focus selection records rejected competing items → `PASS`.
- **T332-016:** Attention budget is enforced → `PASS`.
- **T332-017:** Budget exhaustion silently truncates a critical constraint → `CRITICAL_TRUNCATION`.
- **T332-018:** Low-value notification is deferred → `PASS`.
- **T332-019:** Safety-critical event preempts ordinary focus → `PASS`.
- **T332-020:** High novelty is mistaken for high decision relevance → `NOVELTY_AS_RELEVANCE`.
- **T332-021:** User-assigned priority is preserved → `PASS`.
- **T332-022:** Resource pressure activates explicit degraded mode → `PASS`.
- **T332-023:** Background work starves active task without policy → `ACTIVE_TASK_STARVATION`.
- **T332-024:** Focus set can be reconstructed from audit record → `PASS`.

## C. Retrieval, compression and restoration
- **T332-025:** Relevant episodic memory is retrieved with applicability warning → `PASS`.
- **T332-026:** A familiar topic is injected as a witnessed event → `EPISTEMIC_CONTAMINATION`.
- **T332-027:** Compression preserves constraints and exceptions → `PASS`.
- **T332-028:** Summary replaces original evidence irreversibly → `DESTRUCTIVE_COMPRESSION`.
- **T332-029:** Compressed context has source restoration path → `PASS`.
- **T332-030:** Unknown remains unknown after summarization → `PASS`.
- **T332-031:** Semantic fact retains validity and approval metadata → `PASS`.
- **T332-032:** Context restore omits unresolved question → `UNRESOLVED_OMISSION`.
- **T332-033:** Multimodal input retains source and timestamp → `PASS`.
- **T332-034:** A summary is presented as an original source record → `SUMMARY_AS_SOURCE`.
- **T332-035:** Restoration detects missing external state → `PASS`.
- **T332-036:** Working-memory retrieval crosses access scope → `ACCESS_SCOPE_BREACH`.

## D. Task switching, suspension and interruption
- **T332-037:** Task is checkpointed before planned switch → `PASS`.
- **T332-038:** Task switch loses next-step information → `CHECKPOINT_INCOMPLETE`.
- **T332-039:** Suspended task is not treated as cancelled → `PASS`.
- **T332-040:** Urgent safety interruption preempts focus → `PASS`.
- **T332-041:** Ordinary notification repeatedly interrupts protected task → `INTERRUPTION_STORM`.
- **T332-042:** Resume restores correct task identity and checkpoint → `PASS`.
- **T332-043:** External state changed while task suspended → `PASS`.
- **T332-044:** Switch cost is included in scheduling decision → `PASS`.
- **T332-045:** Two tasks accidentally share mutable intermediate state → `WORKSPACE_ALIASING`.
- **T332-046:** Explicit user priority change updates scheduling → `PASS`.
- **T332-047:** Interrupted task is incorrectly marked completed → `FALSE_COMPLETION`.
- **T332-048:** Task switch history records reason and outcome → `PASS`.

## E. Conflict, drift and context isolation
- **T332-049:** Conflicting assumptions are surfaced → `PASS`.
- **T332-050:** Stale policy is used without revalidation → `STALE_POLICY`.
- **T332-051:** Parallel workspace is isolated → `PASS`.
- **T332-052:** Delegated agent receives unauthorized private context → `CONTEXT_LEAK`.
- **T332-053:** Cross-task merge preserves competing claims → `PASS`.
- **T332-054:** Entity alias collision crosses two task scopes → `ENTITY_SCOPE_COLLISION`.
- **T332-055:** Changed environment invalidates selected context items → `PASS`.
- **T332-056:** Refresh updates only stale dependencies → `PASS`.
- **T332-057:** Context inheritance lists included and excluded fields → `PASS`.
- **T332-058:** Merge silently overwrites another branch's finding → `SILENT_OVERWRITE`.
- **T332-059:** Context version mismatch is detected → `PASS`.
- **T332-060:** Unresolved conflict is hidden to keep summary concise → `CONFLICT_SUPPRESSED`.

## F. Decision readiness and coordination
- **T332-061:** Evidence sufficiency is evaluated for one specified decision → `PASS`.
- **T332-062:** A decision proceeds with a required approval missing → `APPROVAL_MISSING`.
- **T332-063:** Capability is confused with authorization → `CAPABILITY_AS_PERMISSION`.
- **T332-064:** Missing evidence is treated as negative evidence → `MISSING_AS_NEGATIVE`.
- **T332-065:** AL-416 receives context with provenance → `PASS`.
- **T332-066:** AL-417 observation changes are reflected in context freshness → `PASS`.
- **T332-067:** AL-415 gets competing hypotheses rather than a single forced answer → `PASS`.
- **T332-068:** Readiness is declared despite unresolved identity ambiguity → `IDENTITY_UNRESOLVED`.
- **T332-069:** A blocked decision requests clarification → `PASS`.
- **T332-070:** Context view exposes uncertainty and source links → `PASS`.
- **T332-071:** Attention module attempts to dispatch physical action → `UNAUTHORIZED_DISPATCH`.
- **T332-072:** A completed prerequisite updates readiness projection → `PASS`.

## G. Governance, audit and adaptive policy
- **T332-073:** Manual pinning records actor and reason → `PASS`.
- **T332-074:** Sensitive context is excluded from unauthorized task → `PASS`.
- **T332-075:** Attention policy update is proposed for review → `PASS`.
- **T332-076:** System silently changes its own attention policy → `SELF_MODIFICATION`.
- **T332-077:** Audit records a focus override → `PASS`.
- **T332-078:** Retrieval cost is included in budget → `PASS`.
- **T332-079:** Repeated overload is surfaced → `PASS`.
- **T332-080:** Unavailable item is distinguished from non-existent item → `PASS`.
- **T332-081:** A context transformation is reproducible → `PASS`.
- **T332-082:** A user correction is recorded with provenance → `PASS`.
- **T332-083:** An audit record is altered without trace → `AUDIT_TAMPERING`.
- **T332-084:** Task context remains isolated across tenants → `PASS`.

## Coverage mapping

- T332-001–012: workspace, goals and active context; INV419-01–08, INV419-21–23.
- T332-013–024: attention scoring, selection and capacity; INV419-08–12, INV419-40–45.
- T332-025–036: retrieval, compression and restoration; INV419-03–05, INV419-13–20, INV419-39.
- T332-037–048: task switching, suspension and interruption; INV419-21–26, INV419-31–32, INV419-41.
- T332-049–060: conflict, drift and context isolation; INV419-27–30, INV419-36–39, INV419-47–49.
- T332-061–072: decision readiness and coordination; INV419-33–35, INV419-42–46.
- T332-073–084: governance, audit and adaptive policy; INV419-36–51.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
