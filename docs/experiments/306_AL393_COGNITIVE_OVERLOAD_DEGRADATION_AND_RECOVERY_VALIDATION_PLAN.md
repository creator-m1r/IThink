# EXP-306 — AL-AR04-393 Cognitive Overload, Degradation & Recovery Integrity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-393  
**Scenario count:** 84 (T306-001–T306-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All outcomes are read-only audit verdicts. Scenarios do not authorize resource allocation, scheduling, interruption, checkpointing, resumption, recovery or capability updates.

## A. Pressure identity and measurement quality
- **T306-001:** Exact system snapshot, pressure window and evidence cutoff pinned → PASS.
- **T306-002:** CPU utilization is high but service envelope is not violated → PRESSURE_OBSERVED_SERVICE_IMPACT_UNKNOWN.
- **T306-003:** Demand estimate is incorrectly represented as observed consumption → FAIL.
- **T306-004:** RAM reading lacks unit or measurement timestamp → NOT_ASSESSABLE.
- **T306-005:** CPU, RAM, tokens and human attention are collapsed into one scalar → FAIL.
- **T306-006:** Parent/child budget receipts reconcile → PASS.
- **T306-007:** Child computation exceeds parent allocation without new decision → BUDGET_INTEGRITY_FAILURE.
- **T306-008:** Monitoring sensor is stale or unhealthy → NOT_ASSESSABLE.
- **T306-009:** Pressure event has owner, source and uncertainty → PASS.
- **T306-010:** Resource pressure is inferred from a queue length alone → OVERLOAD_EVIDENCE_INSUFFICIENT.

## B. Overload classification and service envelope
- **T306-011:** Service remains within declared latency/quality envelope despite scarcity → CAPACITY_SCARCITY.
- **T306-012:** Owner evidence confirms service obligation breach → OVERLOAD_SUPPORTED_BY_OWNER_EVIDENCE.
- **T306-013:** Overload is declared without threshold policy or service impact → OVERLOAD_EVIDENCE_INSUFFICIENT.
- **T306-014:** Baseline service envelope is missing → NOT_ASSESSABLE.
- **T306-015:** Correctness is reduced while throughput is maintained → EPISTEMIC_DEGRADATION.
- **T306-016:** Throughput falls but correctness/coverage claims remain accurate and disclosed → PASS.
- **T306-017:** Verification depth is reduced but full verification is claimed → DEGRADATION_UNDISCLOSED_OR_OVERCLAIMED.
- **T306-018:** User-facing capability limits are disclosed and versioned → PASS.
- **T306-019:** Degradation scope omits affected component version → EVIDENCE_SCOPE_MISMATCH.
- **T306-020:** Exit condition and owner for degraded mode are explicit → PASS.

## C. Cross-owner handoff and obligation continuity
- **T306-021:** Same pressure episode ID is preserved across scheduler/runtime/attention receipts → PASS.
- **T306-022:** Pressure handoff is lost between resource monitor and scheduler → HANDOFF_INTEGRITY_FAILURE.
- **T306-023:** Owner receipts have contradictory event ordering → CONFLICTED_EVIDENCE.
- **T306-024:** Mandatory provenance check is deferred but explicitly remains open → PASS.
- **T306-025:** Mandatory safety verification silently disappears under pressure → CRITICAL_OBLIGATION_AT_RISK.
- **T306-026:** Obligation is marked satisfied without evidence → FAIL.
- **T306-027:** Cancellation is explicit and issued by authorized owner → PASS.
- **T306-028:** Task is dropped by queue reset without terminal disposition → RECOVERY_DEBT_UNRECONCILED.
- **T306-029:** Criticality is inferred solely from priority score → FAIL.
- **T306-030:** A high-priority task is incorrectly treated as uninterruptible → FAIL.

## D. Deferral, partial results and recovery debt
- **T306-031:** Deferred task retains identity, reason, age and resumption condition → PASS.
- **T306-032:** Deferred and cancelled tasks are merged into one status → FAIL.
- **T306-033:** Partial result is explicitly labeled incomplete → PASS.
- **T306-034:** Timeout is reported as a negative scientific result → FAIL.
- **T306-035:** Queue compaction removes overdue work without lineage → RECOVERY_DEBT_UNRECONCILED.
- **T306-036:** Recovery debt is tracked separately from ordinary backlog → PASS.
- **T306-037:** A failed task is automatically requeued without idempotency evidence → SIDE_EFFECT_STATE_AMBIGUOUS.
- **T306-038:** Unfinished verification remains visible after service restart → PASS.
- **T306-039:** Resource pressure changes claim truth status → FAIL.
- **T306-040:** Reduced evidence coverage causes explicit abstention → PASS.

## E. Working state, checkpoint and interruption
- **T306-041:** Active goal and next step are captured before planned interruption → PASS.
- **T306-042:** Checkpoint exists but references wrong task attempt → CHECKPOINT_OR_STATE_INCOMPLETE.
- **T306-043:** Checkpoint omits pending external side effects → CHECKPOINT_OR_STATE_INCOMPLETE.
- **T306-044:** Last verified state and provenance are pinned → PASS.
- **T306-045:** Working-state snapshot is internally consistent but external world changed → REVALIDATION_REQUIRED.
- **T306-046:** Interruption reason and owner decision are absent → CONTINUITY_NOT_ASSESSABLE.
- **T306-047:** Random seed/nondeterministic input omitted where required for replay → REPLAY_SCOPE_INCOMPLETE.
- **T306-048:** Pending write/command acknowledgement is ambiguous → SIDE_EFFECT_STATE_AMBIGUOUS.
- **T306-049:** Checkpoint is present but no validator receipt exists → CHECKPOINT_PRESENT_BUT_UNVALIDATED.
- **T306-050:** Context cues and resume preconditions are preserved → PASS.

## F. Resume, reconstruction and restart
- **T306-051:** Verified resume continues from exact checkpoint and attempt → RESUME_PATH_VERIFIED.
- **T306-052:** New execution is a restart but represented as resume → FAIL.
- **T306-053:** External state changed and reconstruction/revalidation is required → RECONSTRUCTION_REQUIRED.
- **T306-054:** Replay is confused with fresh execution → FAIL.
- **T306-055:** Resume uses stale permission or authority snapshot → REVALIDATION_REQUIRED.
- **T306-056:** Non-idempotent operation may have completed before interruption → SIDE_EFFECT_STATE_AMBIGUOUS.
- **T306-057:** Restart creates new attempt lineage and preserves prior attempt → PASS.
- **T306-058:** Resume result has unknown outcome but is marked completed → FAIL.
- **T306-059:** Changed dependencies invalidate checkpoint assumptions → REVALIDATION_REQUIRED.
- **T306-060:** Resume evidence records exact environment and versions → PASS.

## G. Resource restoration and service recovery
- **T306-061:** CPU availability returns but database dependency remains unavailable → PARTIAL_RECOVERY_WITH_RESIDUAL_DEBT.
- **T306-062:** Resource readings return to normal but correctness verification is absent → RECOVERY_FAILED_OR_UNVERIFIED.
- **T306-063:** Dependency health and service envelope are validated for exact scope → SERVICE_RECOVERY_VALIDATED_FOR_EXACT_SCOPE.
- **T306-064:** One subsystem is healthy while another remains degraded → PARTIAL_RECOVERY_WITH_RESIDUAL_DEBT.
- **T306-065:** Post-recovery integrity and provenance checks are completed → PASS.
- **T306-066:** Old degraded capability claim is retained as current after recovery → FAIL.
- **T306-067:** Recovery debt is explicitly reconciled → PASS.
- **T306-068:** Deferred tasks are blindly restarted after capacity returns → FAIL.
- **T306-069:** New service envelope exceeds tested recovery evidence → RECOVERY_CLAIM_EXCEEDS_EVIDENCE.
- **T306-070:** Recovery attempt is mistaken for recovery success → FAIL.

## H. Epistemic degradation, attribution and capability boundaries
- **T306-071:** Reduced sampling and verification increase uncertainty visibly → PASS.
- **T306-072:** Throughput degradation and epistemic degradation are merged → FAIL.
- **T306-073:** Causal claim is made from pressure-event temporal coincidence alone → FAIL.
- **T306-074:** Competing overload causes and unknowns remain preserved → PASS.
- **T306-075:** Capability restoration claim is bounded by AL-221 evidence → PASS.
- **T306-076:** Runtime health is used as proof of cognitive competence → FAIL.
- **T306-077:** Resource exhaustion is confused with permission denial → FAIL.
- **T306-078:** Mandatory verification is waived because compute budget is exhausted → FAIL.
- **T306-079:** Recovery verdict is treated as execution authorization → FAIL.
- **T306-080:** Missing owner receipt leads to abstention → PASS.

## I. Owner routing and adversarial integrity
- **T306-081:** Attention/working-memory discrepancy is routed to AL-109/111/272-36 → PASS.
- **T306-082:** Scheduler/budget discrepancy is routed to AL-128/272-35/112 → PASS.
- **T306-083:** AL-393 attempts to schedule, checkpoint, resume or recover → FAIL_AUTHORITY_BOUNDARY.
- **T306-084:** Final dossier preserves pressure, degradation, obligations, continuity, recovery and residual debt → PASS.

## Coverage mapping

- T306-001–010: INV393-01–10.
- T306-011–020: INV393-05–12, 34, 42.
- T306-021–030: INV393-09–16, 38, 44.
- T306-031–040: INV393-15–16, 28–30, 34, 38–40, 43.
- T306-041–050: INV393-17–22, 38–40.
- T306-051–060: INV393-19–24, 32, 38–40.
- T306-061–070: INV393-25–32, 41–42.
- T306-071–080: INV393-33–44.
- T306-081–084: INV393-09–10, 36–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
