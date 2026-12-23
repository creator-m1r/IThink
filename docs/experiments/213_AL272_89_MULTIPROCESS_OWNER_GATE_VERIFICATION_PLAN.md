# EXP-213 — AL-272-89 Multi-Process Owner Gate Verification

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned focused scenarios:** 56

## A. Topology and database identity

- EXP213-001 — Persistent file-backed SQLite database is used; `:memory:` is rejected.
- EXP213-002 — Two workers resolve to the same canonical absolute database path.
- EXP213-003 — Symlink aliases resolve to the same device/inode identity.
- EXP213-004 — Different database files invalidate a same-owner exclusion claim.
- EXP213-005 — WAL mode is accepted only on a supported same-host local filesystem.
- EXP213-006 — Network filesystem topology is classified unsupported for WAL coordination.
- EXP213-007 — SQLite/PHP/PDO runtime versions and journal settings are captured in the manifest.
- EXP213-008 — Every worker uses a distinct process identity and independent PDO connection.

## B. Simultaneous acquisition and owner isolation

- EXP213-009 — Two independent PHP workers race for one FREE owner gate; exactly one is admitted.
- EXP213-010 — Four workers race for one owner; exactly one is admitted.
- EXP213-011 — Eight workers race for one owner; exactly one is admitted.
- EXP213-012 — Sixteen workers race for one owner where host capacity permits.
- EXP213-013 — Thirty-two workers race for one owner where host capacity permits.
- EXP213-014 — Staggered starts do not permit overlap.
- EXP213-015 — Repeated identical request IDs cannot create duplicate successful acquisitions.
- EXP213-016 — Distinct owners may acquire independently subject to SQLite writer contention.
- EXP213-017 — HELD owner rejects every competing worker.
- EXP213-018 — QUARANTINED owner rejects every competing worker.
- EXP213-019 — Exactly one fencing generation is assigned per successful acquisition.
- EXP213-020 — No two workers report the same successful owner generation.

## C. SQLite contention and CAS

- EXP213-021 — SQLITE_BUSY is surfaced as fail-closed admission, never permission.
- EXP213-022 — SQLITE_LOCKED is classified separately and never grants admission.
- EXP213-023 — A stale CAS writer loses and must re-read current gate state.
- EXP213-024 — A CAS retry uses a newly observed version and revalidates owner/request/fence/phase.
- EXP213-025 — Commit-response loss is reconciled by exact read, not blind resubmission.
- EXP213-026 — Disk-full or I/O failure leaves the owner unavailable or quarantined.
- EXP213-027 — DELETE journal mode preserves single-flight safety under the tested process race.
- EXP213-028 — WAL mode preserves single-flight safety under the tested process race.
- EXP213-029 — Long reader/checkpoint delay affects liveness but never bypasses the gate.
- EXP213-030 — Busy timeout does not become an unbounded wait or external retry.

## D. Crash and recovery

- EXP213-031 — Worker termination before acquisition creates no owner claim.
- EXP213-032 — Worker termination after acquisition leaves a durable held/quarantined gate; SIGKILL test is authored in `AGI_php/tests/al272_89_crash_after_gate_acquire.php` (NOT_RUN).
- EXP213-033 — Process restart does not automatically release a held gate.
- EXP213-034 — Termination after attempt intent but before outcome preserves quarantine.
- EXP213-035 — Termination after dispatch-start but before remote response preserves unknown outcome.
- EXP213-036 — Failure to persist dispatch-start prevents adapter invocation.
- EXP213-037 — Reconciliation after a verified outcome never repeats network I/O.
- EXP213-038 — Parent exit with surviving child process does not qualify as worker termination.

## E. Supervisor evidence and fencing boundary

- EXP213-039 — PID-only evidence is rejected without process start identity.
- EXP213-040 — A ticket string without supervisor-native evidence is rejected.
- EXP213-041 — Stale supervisor evidence is rejected by freshness policy.
- EXP213-042 — Evidence for a different host boot ID or process instance is rejected.
- EXP213-043 — Missing child-process scope prevents pre-dispatch release.
- EXP213-044 — Dispatch-start event blocks pre-dispatch abandonment.
- EXP213-045 — Exact gate journal revision is bound into the evidence verification result.
- EXP213-046 — Untrusted or invalid supervisor authority is rejected.
- EXP213-047 — REMOTE_FENCING_ENFORCED requires downstream stale-token rejection evidence.
- EXP213-048 — IDEMPOTENCY_KEY_ONLY is not misclassified as remote fencing.
- EXP213-049 — UNKNOWN adapter capability fails closed for remote-coordination claims.
- EXP213-050 — Local fencing is never reported as remote fencing.

## F. Evidence integrity and reporting

- EXP213-051 — Gate journal hashes and exact revisions are verified after the process race.
- EXP213-052 — Worker result collection cannot serialize the production gate path.
- EXP213-053 — Safety violations and liveness delays are reported separately.
- EXP213-054 — Unsupported topology cannot be marked PASS.
- EXP213-055 — Test result is bound to source commit, runtime and topology manifest.
- EXP213-056 — Authored scenario count is never reported as executed test count.

## G. Initial implementation mapping

Implemented, but NOT_RUN:
- `AGI_php/tests/al272_89_owner_gate_multiprocess.php` — persistent file-backed SQLite DELETE and WAL selectable process race (`php ... [2,4,8,16,32] [DELETE|WAL]`); readiness barrier; worker counts 2, 4, 8 by default, configurable up to 32; canonical path and device/inode identity; each worker reports its observed journal mode; exactly-one-admission assertion; final journal verification.
- `AGI_php/tests/al272_89_owner_gate_worker.php` — one independent PHP process and PDO connection per worker; no adapter invocation; explicit SQLite contention result is fail-closed.
- `AGI_php/src/Analysis/SupervisorTerminationEvidenceVerifier.php` — HMAC evidence validation bound to supervisor trust key, host/boot/worker/process-start identity, termination scope, absent dispatch/intent and exact gate journal revision.
- `AGI_php/tests/al272_89_supervisor_evidence_verifier.php` — 10 authored assertions for valid evidence, tampering, signature, PID-only identity, child process, dispatch checkpoint, attempt intent, freshness, host mismatch and unknown supervisor.

Not yet implemented: forced crash injection at every lifecycle checkpoint beyond the post-acquisition SIGKILL case, real supervisor adapter, production key lifecycle, remote fencing capability negotiation, cross-host coordination.

## G. Execution note

The focused plan currently contains 56 named scenarios. The initial code covers the same-host/same-file acquisition race in selectable DELETE or WAL mode, a post-acquisition SIGKILL recovery test, and the supervisor-evidence verifier contract. WAL execution remains NOT_RUN and must be classified unsupported rather than passed if SQLite cannot activate WAL on the test filesystem. The remaining scenarios are planned, not implemented. No scenario has been executed by this plan. Record exact commit, command, PHP/SQLite versions, environment, stdout/stderr, database topology, worker count and reviewer approval only after a real run.
