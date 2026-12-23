# AL-AR04-575 — Unified Cognitive Action Execution, Closed-Loop Control and Outcome Verification

**Status:** L1 documentary specification. **Dependency:** AL-574 → AL-573 → AL-572 → AL-571 → AL-570 and prior AL-AR04 stages. **Architecture:** one unified cognitive system with explicit functional domains. **Safety boundary:** no execution without separately scoped authority; no completion without evidence.

## 1. Purpose

AL-575 specifies the controlled transition from an approved plan to a bounded execution transaction, continuous monitoring of the executor and environment, acquisition of feedback, detection of deviations, safe stopping and recovery, independent outcome verification, and owner-governed reconciliation of resulting world-state changes.

This specification is not an actuator driver, robot controller, safety certification or grant of authority. It defines the cognitive and system contracts that an implementation must satisfy and the evidence it must retain.

## 2. Research basis and engineering interpretation

NASA runtime-assurance guidance distinguishes runtime monitoring, runtime verification and runtime assurance, where monitoring/verification can trigger separate interventions such as fallback or shutdown [1]. NASA's work on autonomous UAS describes assurance monitors and trusted reversionary control as a way to constrain advanced, less-assured controllers under explicit assumptions [2]. Formal toolchains for robotics show how a component specification can support both offline analysis and runtime checks [3]. Robotics execution-verification research emphasizes context-sensitive verification, recovery and audit trails rather than assuming a static task structure [5]. Recent safety-oriented control architectures also highlight concurrency, interruption and fault containment [6].

These patterns motivate AL-575's independent monitor, bounded command contracts, fallback readiness, and explicit verification stages. They do not automatically certify an implementation. Any safety claim must name the trusted computing base, assumptions, operating envelope, failure modes, proof or test evidence, and residual risks.

## 3. Fundamental distinctions

1. Request ≠ authorization.
2. Authorization ≠ capability.
3. Capability ≠ executor health.
4. Plan ≠ execution contract.
5. Prepared command ≠ dispatched command.
6. Transport acknowledgement ≠ executor acceptance.
7. Executor acceptance ≠ physical start.
8. Command sent ≠ action occurred.
9. Executor self-report ≠ independent observation.
10. Observation ≠ verified postcondition.
11. Verification ≠ canonical world-state commit.
12. Completion message ≠ goal completion.
13. Timeout ≠ proof that command did not execute.
14. Stop request ≠ confirmed stop.
15. Abort request ≠ absence of side effects.
16. Predicted hazard ≠ observed hazard.
17. Runtime monitor ≠ formal proof.
18. Safety monitor failure ≠ permission to continue.
19. Fallback availability ≠ fallback success.
20. Retry ≠ safe replay.
21. Idempotency ≠ guaranteed exactly-once physical effect.
22. Rollback ≠ physical restoration.
23. Compensation ≠ undo of irreversible effect.
24. Partial execution ≠ complete failure or success.
25. Unknown outcome ≠ no outcome.
26. Reported state ≠ independently verified state.
27. Learning proposal ≠ activated policy.
28. Audit completeness ≠ correctness of operation.

## 4. Architecture

### 4.1 Execution request and authority

An execution request references one approved plan hash and a bounded action, target, actor, scope, quantity, time window and expected effects. Authorization is checked independently of tool availability. Issuer, delegation, confirmation, expiry and revocation are explicit. Ambiguous authority fails closed.

### 4.2 Executor and capability contract

The selected executor has a versioned identity, capability manifest, operating envelope, health status, firmware/software version, interface schema and known limitations. Capability matching does not create authorization. A generic cognitive planner cannot assume physical or digital capabilities that are not declared and validated.

### 4.3 Preflight and execution contract

Before dispatch, refresh relevant state and validate preconditions, target identity, calibration, coordinate frames, units, resource reservations, interlocks, safety envelope, communication path and stop conditions. The execution contract binds the approved plan hash, exact command schemas, expected effects, tolerances, checkpoints, deadlines and verification obligations.

### 4.4 Command lifecycle

Keep preparation, admission, dispatch, transport acknowledgement, executor acceptance, actual start, running, pause, stop, terminal event and reconciliation separate. Every command has a durable unique identity. A timeout produces an unknown outcome until reconciled; it never justifies blind replay of a non-idempotent command.

### 4.5 Independent runtime monitoring

A monitor observes the executing system and relevant environment. It checks contract invariants, timing, state, output, resource bounds, signal integrity and safety envelope. Its verdicts are typed: compliant, violated, unknown, stale, monitor-fault or insufficient-evidence. The monitor's own health and coverage are monitored. Where consequences warrant it, safety enforcement must not depend solely on the same planner/executor whose behavior it constrains.

### 4.6 Closed-loop feedback

Feedback comes from identified sources with calibration, units, coordinate frame, timestamp, clock uncertainty, quality, provenance and independence assessment. Executor self-report and independent physical measurement remain distinct. Disagreement is retained, not averaged away without a justified model.

### 4.7 Deviation, stop and recovery

Deviations are classified by severity, confidence, urgency, scope and evidence. Response may be continue-within-contract, pause, controlled stop, abort, fallback, minimum-risk behavior, recovery, operator escalation or safe abstention. Each response has explicit preconditions and authority. Emergency stop and safety interlocks remain independent where required by the deployment's safety architecture.

### 4.8 Outcome verification

Verification criteria are specified before dispatch. The verifier checks actual evidence against predeclared postconditions, tolerances, freshness, source quality, independence and goal predicates. It checks unintended effects, residual hazards and resource use. If evidence is insufficient or contradictory, the outcome remains unverified.

### 4.9 Commit and world-state governance

Execution events and observations are append-only evidence. Verified state changes are submitted to the relevant canonical owner. AL-575 does not directly rewrite observations, world-state history or AL-567 memory. Stale versions, conflicts and concurrent updates require reconciliation.

### 4.10 Learning and assurance governance

Execution episodes may produce proposals to improve action schemas, timing models, monitoring thresholds or recovery procedures. Proposals require provenance, counterexamples, impact analysis, regression evidence, owner approval and rollback. No automatic self-modification or safety-policy activation is permitted.

## 5. End-to-end execution lifecycle

1. Resolve exact task, goal revision, plan hash, target, executor and verification contract.
2. Authenticate issuer and verify authorization scope, expiry and revocation.
3. Match executor capability, identity, health and operating envelope.
4. Construct immutable execution contract.
5. Refresh world state and preconditions.
6. Check safety envelope, interlocks, resources and communication.
7. Prepare and validate the complete command transaction.
8. Dispatch once with durable command identity.
9. Record acknowledgement, acceptance and actual start separately.
10. Monitor runtime events and acquire independent feedback.
11. Reconcile predicted state and actual state continuously.
12. Detect deviation, anomaly, hazard or monitor failure.
13. Pause, stop, fallback, recover or escalate under configured authority.
14. Verify postconditions and the original goal predicates.
15. Reconcile unintended effects and resource consumption.
16. Submit verified state transition to canonical owner.
17. Report outcome, evidence, residual uncertainty and unresolved obligations.
18. Close only after audit persistence and terminal-state reconciliation.

## 6. Forty procedures AL575.01–AL575.40

### AL575.01 — Execution request normalization

Convert an approved recommendation into a typed request while preserving the original goal, plan hash, requested effect, target, scope and issuer.

### AL575.02 — Authorization verification

Verify issuer authority, subject, action, target, scope, limits, expiry, revocation status and required confirmation; fail closed on ambiguity.

### AL575.03 — Capability and executor matching

Resolve an executor whose versioned capability contract, operating envelope, identity and health satisfy the request.

### AL575.04 — Execution contract construction

Bind exact plan version/hash, preconditions, expected effects, tolerances, deadlines, checkpoints, stop conditions, rollback limits and verification obligations.

### AL575.05 — Preflight state refresh

Refresh relevant observations and compare them with the plan snapshot; reject stale, missing, contradictory or materially changed preconditions.

### AL575.06 — Safety envelope and interlock evaluation

Check hard constraints, operating envelope, environmental limits, collision/zone restrictions, access controls and independent safety interlocks.

### AL575.07 — Resource reservation and conflict arbitration

Reserve bounded resources atomically, detect conflicts and starvation, and release reservations only under explicit lifecycle rules.

### AL575.08 — Command preparation and canonicalization

Translate an abstract action into a typed executor command; validate units, coordinate frames, target identity, parameter ranges and schema version.

### AL575.09 — Two-phase dispatch preparation

Prepare and validate the complete command transaction before dispatch; ensure failure leaves no partially admitted command.

### AL575.10 — Dispatch and acknowledgement semantics

Record command submission, transport acknowledgement, executor acceptance and actual start as distinct events with deadlines.

### AL575.11 — Execution state machine

Maintain explicit queued, prepared, admitted, dispatched, accepted, running, paused, stopping, stopped, completed, failed and unknown states.

### AL575.12 — Runtime monitoring and contract checking

Continuously compare inputs, outputs, events, timing and state against execution invariants and the approved contract.

### AL575.13 — Closed-loop feedback acquisition

Acquire independent feedback from sensors, encoders, switches, logs or human confirmation with provenance, timestamps, quality and calibration.

### AL575.14 — Progress estimation and state reconciliation

Estimate actual progress from feedback while retaining disagreement between executor self-report, independent observation and expected trajectory.

### AL575.15 — Deviation and anomaly detection

Detect timing, trajectory, resource, identity, state, signal-integrity, sequence and contract deviations; classify severity and confidence.

### AL575.16 — Predictive risk monitoring

Estimate near-future contract violations using declared models and horizons; preserve prediction uncertainty and avoid treating forecasts as facts.

### AL575.17 — Pause, stop, abort and emergency escalation

Select bounded control responses under authority and safety contracts; emergency mechanisms remain independent of ordinary cognitive planning.

### AL575.18 — Fallback and minimum-risk behavior

Invoke only prevalidated fallback behavior whose trigger, executor, envelope, resource and authority are explicitly configured.

### AL575.19 — Fault isolation and diagnosis

Localize likely fault domains using event evidence while preserving multiple hypotheses and avoiding unsupported causal claims.

### AL575.20 — Recovery and compensation orchestration

Choose retry, resume, rollback, compensation, repair, reroute, safe-state transition or human escalation based on idempotency and actual state.

### AL575.21 — Idempotency and duplicate-command protection

Use durable command identities, deduplication windows and executor receipts; never infer that timeout means command did not occur.

### AL575.22 — Partial execution and uncertain outcome handling

Represent unknown, partially applied, interrupted and physically ambiguous effects without falsely declaring success or failure.

### AL575.23 — Independent outcome verification

Evaluate actual evidence against predeclared result predicates, tolerances, source independence, freshness and required measurement quality.

### AL575.24 — Goal completion certification

Determine whether the original goal's completion predicates are supported by sufficient evidence; preserve partial and unverified outcomes.

### AL575.25 — Commit and state transition governance

Commit verified state changes through authorized canonical owners only; execution controller cannot directly rewrite world truth or memory.

### AL575.26 — Postcondition and side-effect audit

Inspect intended and unintended effects, collateral changes, resource consumption, residual hazards and outstanding obligations.

### AL575.27 — Human handoff and intervention

Escalate with current state, evidence, uncertainty, attempted recovery, safe controls and decision requested; preserve operator identity and response.

### AL575.28 — Execution trace and event sourcing

Record append-only lifecycle events, timestamps, causal links, plan/contract hashes, executor versions, sensor provenance and access labels.

### AL575.29 — Interruption, suspension and resumption

Checkpoint command identity, physical state, authorization expiry, reservations, pending effects and verification obligations; revalidate before resuming.

### AL575.30 — Multi-executor coordination

Coordinate dependencies, leases, ownership, synchronization and partial failure without assuming distributed atomicity.

### AL575.31 — Communication and heartbeat supervision

Monitor channel health, sequence gaps, clock uncertainty, freshness, heartbeat loss and executor reachability.

### AL575.32 — Security and command integrity

Authenticate principals, authorize each command, protect integrity, prevent replay and preserve least privilege across control paths.

### AL575.33 — Learning from execution outcomes

Create evidence-linked proposals about action schemas, timing, failure modes and monitoring thresholds without automatic policy activation.

### AL575.34 — Cross-module cognitive feedback

Return actual observations and discrepancies to AL-572, AL-571, AL-570, AL-569, AL-574 and AL-567 through typed owner-governed interfaces.

### AL575.35 — Execution quality and assurance evaluation

Evaluate reliability, verification coverage, false alarms, missed deviations, recovery latency, residual risk and evidence sufficiency separately.

### AL575.36 — Lifecycle closure and archival

Close only after terminal-state reconciliation, verification disposition, resource release, audit persistence and unresolved-risk disclosure.

### AL575.37 — Failure containment and safe abstention

When authority, state, feedback, executor integrity or safety cannot be established, do not dispatch or continue; enter configured safe handling.

### AL575.38 — Authorization revocation and dynamic policy change

Detect revocation and policy changes during operation; apply defined safe stop semantics without silently expanding authority.

### AL575.39 — Recovery rehearsal and readiness validation

Verify fallback availability, emergency paths, monitoring coverage and recovery assumptions before high-consequence execution.

### AL575.40 — End-to-end transaction reconciliation

Reconcile request, authorization, command, actual events, independent observations, verification, canonical commit and user-facing report.

## 7. Required data artifacts

ExecutionRequest, AuthorizationGrant, RevocationEvent, ExecutorIdentity, CapabilityManifest, ExecutorHealthSnapshot, ExecutionContract, PreflightReport, SafetyEnvelope, InterlockStatus, ResourceReservation, CommandEnvelope, CommandReceipt, ExecutionStateEvent, RuntimeMonitorContract, MonitorVerdict, FeedbackObservation, SensorCalibrationReference, ClockQualityRecord, DeviationRecord, AnomalyHypothesis, StopRequest, StopConfirmation, FallbackContract, RecoveryPlan, IdempotencyRecord, PartialEffectRecord, VerificationContract, VerificationReport, GoalPredicateResult, SideEffectReport, WorldStateCommitRequest, CommitReceipt, HumanInterventionRecord, ExecutionCheckpoint, ExecutorHandoff, LearningProposal, AssuranceCase and ExecutionClosure.

Every artifact carries stable identity, schema version, source provenance, event time and clock quality, actor/principal, plan and contract hashes, lifecycle state, access labels and retention metadata.

## 8. Interface contracts

- **AL-574:** supplies an approved candidate plan, plan hash, assumptions, expected outcomes, risks and resource envelope; receives actual execution evidence and discrepancies.
- **AL-570:** retains executive authority, goal ownership, scheduling and interruption policy; receives progress, exceptions and closure status.
- **AL-572:** receives sensor/telemetry evidence as immutable observations and provides updated world-state estimates.
- **AL-571:** carries typed execution events and evidence to the shared cognitive workspace with access controls.
- **AL-573:** may reprioritize attention to critical feedback; attention priority never authorizes actuation.
- **AL-569:** receives discrepancies and competing fault hypotheses for reasoning.
- **AL-567:** receives candidate episodes only through owner-governed memory consolidation.
- **Safety domain:** independently enforces deployment-specific interlocks, emergency stop and minimum-risk behavior; AL-575 does not replace certified safety controllers.

## 9. Assurance claims and limits

A conforming implementation must state:
- the system under observation and operational design domain;
- the trusted computing base and independence assumptions;
- which properties are design-time proved, statically checked, simulated, tested or monitored at runtime;
- monitor input coverage, latency, failure modes and response authority;
- fallback assumptions and reachable safe states;
- sensor/executor trust assumptions and clock bounds;
- the exact evidence supporting each claim;
- residual risks and excluded conditions.

A runtime monitor can detect only properties observable from its inputs and specification. No generic monitor guarantees safety in an unbounded environment. A test pass is not a formal proof; a proof of a model is not proof that the deployed implementation matches that model.

## 10. Acceptance criteria

An implementation must demonstrate authority binding; executor identity and capability validation; fresh preflight; immutable command identity; correct lifecycle semantics; safe timeout reconciliation; independent monitoring; provenance-preserving feedback; deviation detection; stop/fallback behavior; idempotency controls; recovery; independent postcondition verification; side-effect reconciliation; owner-gated commit; interruption recovery; security/audit integrity; and learning governance.

## 11. Implementation boundary

L1 documentary specification only. No executable actuator driver, command bus, robot controller, runtime monitor, safety interlock, verifier, SQL migration, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
