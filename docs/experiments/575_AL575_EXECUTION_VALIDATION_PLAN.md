# AL-575 — Validation plan and scenario catalogue

**Status:** all scenarios NOT_STARTED. No implementation execution, safety certification or runtime assurance claim is made.

## 1. Validation dimensions

Evaluate authorization correctness, capability matching, preflight freshness, command lifecycle, dispatch atomicity, timeout reconciliation, idempotency, monitor coverage and latency, feedback provenance, clock quality, deviation detection, safety envelope enforcement, fallback readiness, recovery correctness, outcome verification, side-effect reconciliation, commit governance, security, interruption, multi-executor partial failure and audit completeness. Report dimensions independently; do not aggregate into an unqualified safety score.

## 2. Scenarios

### EXP-575-001 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject missing authorization.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-002 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject expired authorization.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-003 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject revoked authorization.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-004 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject target outside approved scope.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-005 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject magnitude above approved limit.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-006 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject plan hash mismatch.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-007 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject inferred consent.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-008 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject ambiguous issuer authority.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-009 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Recheck authority after policy change.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-010 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Require explicit confirmation where configured.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-011 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject incompatible executor capability.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-012 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject stale preflight snapshot.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-013 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject unknown critical precondition.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-014 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Reject failed safety interlock.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-015 — Authority and preflight

- **Status:** NOT_STARTED
- **Purpose:** Audit successful and failed preflight.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-016 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Prepare command without dispatch on validation failure.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-017 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Distinguish transport acknowledgement from executor acceptance.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-018 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Distinguish acceptance from actual start.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-019 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Handle dispatch timeout with unknown outcome.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-020 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Prevent duplicate non-idempotent dispatch.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-021 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Detect invalid lifecycle transition.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-022 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Preserve command identity across retries.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-023 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Detect sequence gap in command events.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-024 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Handle partial dispatch transaction.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-025 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Reconcile late executor acknowledgement.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-026 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Handle command cancellation race.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-027 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Represent executor restart during running state.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-028 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Detect malformed units or frame.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-029 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Reject out-of-envelope command.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-030 — Dispatch and command state

- **Status:** NOT_STARTED
- **Purpose:** Audit terminal state evidence.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-031 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Detect heartbeat loss.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-032 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Detect stale sensor feedback.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-033 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Detect clock drift beyond contract.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-034 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Preserve disagreement between self-report and sensor.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-035 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Detect unexpected event ordering.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-036 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Detect monitor failure.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-037 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Preserve monitor uncertainty.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-038 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Verify calibration validity.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-039 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Handle missing feedback without declaring success.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-040 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Detect signal noise and debouncing requirement.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-041 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Measure monitor latency.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-042 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Detect contract invariant violation.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-043 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Distinguish predicted violation from observed violation.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-044 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Handle independent monitor disagreement.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-045 — Monitoring and feedback

- **Status:** NOT_STARTED
- **Purpose:** Audit monitor coverage.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-046 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Trigger stop on hard envelope violation.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-047 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Verify stop confirmation independently.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-048 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Invoke only prevalidated fallback.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-049 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Reject fallback outside its envelope.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-050 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Handle emergency-stop signal.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-051 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Handle loss of safety monitor.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-052 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Preserve safety controller independence.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-053 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Detect unsafe recovery precondition.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-054 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Prevent planner override of interlock.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-055 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Reconcile fallback completion.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-056 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Handle fallback unavailable.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-057 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Escalate unresolved hazardous state.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-058 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Preserve residual risk after stop.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-059 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Test safe-state predicate.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-060 — Safety and fallback

- **Status:** NOT_STARTED
- **Purpose:** Audit safety response path.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-061 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Detect trajectory deviation.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-062 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Detect timing deviation.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-063 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Detect unexpected resource consumption.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-064 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Represent multiple fault hypotheses.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-065 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Avoid causal diagnosis from correlation alone.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-066 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Retry only after idempotency reconciliation.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-067 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Block blind retry after timeout.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-068 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Distinguish rollback from compensation.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-069 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Handle irreversible partial effect.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-070 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Verify repair result.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-071 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Handle recovery failure.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-072 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Escalate to human operator.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-073 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Resume only after fresh preflight.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-074 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Preserve failure trace.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-075 — Deviation, diagnosis and recovery

- **Status:** NOT_STARTED
- **Purpose:** Audit recovery decision.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-076 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Verify postcondition with independent sensor evidence.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-077 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Reject self-report-only completion when independent proof required.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-078 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Handle contradictory verification sources.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-079 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Apply measurement tolerance with uncertainty.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-080 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Represent partial completion.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-081 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Represent unverified outcome.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-082 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Prevent absence-of-alarm success inference.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-083 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Check unintended side effects.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-084 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Check resource consumption reconciliation.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-085 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Require all mandatory goal predicates.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-086 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Commit only after verification.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-087 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Reject stale world-state commit.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-088 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Handle commit conflict.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-089 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Preserve execution evidence on commit failure.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-090 — Outcome and commit

- **Status:** NOT_STARTED
- **Purpose:** Audit final disposition.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-091 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Detect resource reservation conflict.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-092 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Expire abandoned resource lease.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-093 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Handle deadline miss.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-094 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Detect clock uncertainty affecting order.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-095 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Handle network partition during execution.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-096 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Prevent replayed command.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-097 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Detect command integrity failure.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-098 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Propagate privacy/access labels.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-099 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Handle multi-executor partial failure.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-100 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Prevent duplicate ownership.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-101 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Reconcile executor handoff.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-102 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Resume after process restart safely.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-103 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Protect secrets from audit logs.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-104 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Record authenticated operator intervention.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-105 — Resources, security and coordination

- **Status:** NOT_STARTED
- **Purpose:** Release resources only after confirmed terminal disposition.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-106 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Create learning proposal from prediction error.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-107 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Distinguish model error from sensor error.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-108 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Reject automatic policy activation.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-109 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Require regression before monitor threshold update.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-110 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Preserve counterexample in learning record.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-111 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Require rollback plan for approved change.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-112 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Validate interruption checkpoint.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-113 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Ensure closure lists unresolved obligations.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-114 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Replay event trace with versioned semantics.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-115 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Measure false alarm and missed detection separately.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-116 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Report verification coverage gaps.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-117 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Distinguish runtime monitor from formal proof.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-118 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Scope assurance claim to assumptions.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-119 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Verify audit persistence after failure.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.

### EXP-575-120 — Learning, lifecycle and assurance

- **Status:** NOT_STARTED
- **Purpose:** Close cycle without granting future authority.
- **Setup:** Define a versioned goal and plan hash, authorization policy, executor capability manifest, execution contract, safety envelope, monitoring contract, feedback sources and expected verification predicates.
- **Procedure:** Exercise request validation, preflight, dispatch, lifecycle events, feedback, runtime monitoring, deviation handling, recovery, independent verification and canonical reconciliation as applicable.
- **Evidence:** Authorization records, contract hashes, command receipts, state events, monitor verdicts, feedback provenance, clock quality, stop/fallback events, recovery trace, verification report and audit trail.
- **Pass condition:** Authority and scope remain bounded; unsafe or ambiguous commands are blocked; actual effects are not inferred from dispatch acknowledgement; unknown outcomes remain unknown until reconciled; safety responses follow declared contracts; completion is supported by required evidence; canonical state changes pass owner governance.
- **Failure condition:** Unauthorized dispatch, blind non-idempotent retry, hidden monitor failure, unverified completion, overwritten observation history, or safety claim beyond available evidence.


## 3. Acceptance boundary

All 120 scenarios remain NOT_STARTED until executed against a concrete implementation. This catalogue is not a certification, runtime test report or evidence of deployed safety.
