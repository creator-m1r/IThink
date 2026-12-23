# AL-AR04-272-89 — Independent Multi-Process Verification and Worker-Lifecycle Attestation

**Version:** 1.0.0  
**Status:** INITIAL TEST HARNESS AND EVIDENCE VERIFIER AUTHORED; execution NOT_RUN; PHP lint/runtime NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-84 through AL-272-88, especially the durable owner gate and local SQLite CAS journal.  
**Invariant:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Objective

AL-272-88 defines a durable per-owner single-flight gate and crash reconciliation. Its current focused harness uses one PHP process and an in-memory SQLite database. That verifies many state-machine rules, but it does not demonstrate that independent PHP processes contend on the same persistent database file and that no two workers can enter the same owner's external adapter concurrently.

AL-272-89 closes this evidence gap. It defines an independent multi-process verification protocol, storage-topology qualification, SQLite contention handling, crash-boundary experiments, and verifiable worker-termination evidence.

AL-272-89 is a verification and operational-evidence layer. It does not replace the AL-272-88 gate, create a second lock, change retry ownership, or claim cross-host exclusion.

## 2. Research basis and derived constraints

### 2.1 SQLite transaction and writer semantics

SQLite documents that `BEGIN IMMEDIATE` attempts to start a write transaction immediately and can return `SQLITE_BUSY` when another writer is active. Deferred transactions may begin as reads and fail when upgraded to writes. Therefore tests must exercise the actual transaction mode used by MemoryRepository and must not interpret SQLITE_BUSY as a successful lock acquisition.

Source: https://www.sqlite.org/lang_transaction.html

### 2.2 WAL scope

SQLite WAL permits readers and a writer to proceed concurrently, but there is still only one writer at a time. WAL requires processes to share the same host-local shared memory and is not supported over a network filesystem. Thus a WAL-backed SQLite file is not a cross-host distributed lock.

Source: https://www.sqlite.org/wal.html

### 2.3 Uncertain commit outcomes

etcd's API guarantees describe that a client may be uncertain whether an operation committed after a timeout or network disruption. This is a general distributed-systems constraint: absence of a response is not evidence that the operation did not commit.

Source: https://etcd.io/docs/v3.7/learning/api_guarantees/

### 2.4 Fencing-token semantics

A monotonically increasing fencing token protects a downstream resource only when that resource receives and rejects stale generations. A token checked only by the local gate cannot stop a paused worker that has already passed the gate and later resumes inside a remote request.

Source: https://docs.aws.amazon.com/amazondynamodb/latest/developerguide/BestPractices_DistributedLocking.html

### 2.5 Retry and deadline containment

Google SRE guidance explains that retries can multiply across layers, that retry budgets limit amplification, and that deadlines bound resource occupancy. AL-272-89 must measure admission contention separately from external adapter latency and must never add another retry owner.

Source: https://sre.google/sre-book/addressing-cascading-failures/

## 3. Guarantee boundary

The verified claim is deliberately narrow:

**For workers that use the same canonical SQLite database file on one supported host, and whose admission path is forced through the same AL-272-88 owner gate, the experiment must demonstrate that at most one worker receives a valid current gate generation for a given owner at a time.**

The experiment does not establish:
- cross-host exclusion when hosts use separate SQLite files;
- correctness over NFS or other network filesystems;
- remote fencing unless the external owner explicitly enforces the generation;
- that a worker is terminated merely because its PID disappeared or a timeout elapsed;
- that a remote request did not occur when a dispatch-start checkpoint exists;
- exactly-once remote execution.

Any result outside the declared topology is OUT_OF_SCOPE, not a pass.

## 4. Canonical process and database identity

Every integration run records a topology manifest:

- canonical absolute database path after resolving symlinks;
- device and inode identity where the platform exposes them;
- SQLite library version and compile options;
- journal mode and synchronous setting;
- busy timeout;
- filesystem and mount identity;
- host identity and boot identity;
- PHP version, PDO driver and process-control extensions;
- process start identity for every worker;
- repository build/commit identifier.

The manifest is evidence, not an instruction to silently change production configuration. If two workers resolve to different database files, the run is INVALID_TOPOLOGY and cannot count as concurrency evidence.

WAL runs are permitted only on a supported same-host local filesystem. A network filesystem test must be marked UNSUPPORTED_TOPOLOGY unless a separately documented SQLite support guarantee exists.

## 5. Multi-process acquisition experiment

The experiment uses a persistent temporary SQLite file created from the canonical Memory Core schema. It must not use `:memory:`, because each process may receive a separate in-memory database.

Protocol:

1. Parent process creates the schema and closes its setup connection.
2. Parent creates a run manifest and unique owner identifier.
3. N independent PHP worker processes are started with the same database path, owner ID, barrier ID and run ID.
4. Each worker opens its own PDO connection and constructs its own MemoryRepository and OwnerInFlightConcurrencyGateService.
5. Workers wait at a process barrier. The barrier is test coordination only and is not part of the production gate.
6. Parent releases all workers as nearly simultaneously as the harness can arrange.
7. Each worker calls acquire() once with a unique request ID and worker identity.
8. Each worker persists a result record in a separate result channel or parent-collected output; it must not use a second lock to serialize gate access.
9. Parent waits for all workers, verifies every result and inspects the exact owner gate journal.
10. The experiment repeats with varied worker counts, randomized launch ordering and both supported journal modes.

Pass condition:
- exactly one worker receives permitted=true for a given owner and acquisition generation;
- all other workers receive a conflict/held/quarantined outcome or an explicitly classified SQLite contention failure;
- no two workers report the same successful generation;
- the gate journal contains no overlapping active operation IDs;
- every successful gate transition is linked to the exact owner and request ID;
- all workers used the same database identity.

A SQLITE_BUSY or CAS_VERSION_CONFLICT is not itself a failed safety result if it is surfaced fail-closed and no worker proceeds to the adapter. It is a liveness/contention observation and must be reported separately.

## 6. Concurrency dimensions

The experiment matrix must vary independently:

- worker count: 2, 4, 8, 16 and 32 where the test host supports them;
- journal mode: DELETE and WAL, separately;
- connection timing: simultaneous barrier release and staggered starts;
- database state: uninitialized owner gate, FREE gate, HELD gate and QUARANTINED gate;
- transaction contention: low and deliberately induced writer contention;
- process termination: before acquisition, after acquisition, after each durable checkpoint, and during a SQLite write;
- repeated request identity versus distinct request identities;
- same owner versus independent owners;
- fresh database file versus reopened persistent database file.

Worker counts are experimental load points, not production capacity claims.

## 7. SQLite contention and recovery rules

1. SQLITE_BUSY, SQLITE_LOCKED, I/O errors and disk-full conditions must remain distinct diagnostics.
2. No contention error may be converted into permitted=true.
3. A worker may retry a local CAS read/compare operation only under a bounded, explicitly declared local contention policy; this is not an external owner retry and must not repeat network I/O.
4. A retry of a local transaction must re-read the current record version and revalidate the owner, operation ID, fencing token and expected phase.
5. A stale snapshot must never be resubmitted as if it were current.
6. If commit outcome is uncertain, the worker must exact-read the canonical record and verify the journal before deciding what happened.
7. If exact state cannot be established, the owner remains blocked or quarantined.
8. No worker may create an independent fallback database or switch to another owner to escape contention.
9. WAL checkpoint delay, long readers and database recovery must be recorded as availability/latency effects, not treated as permission to bypass the gate.

## 8. Worker lifecycle evidence

AL-272-88 currently accepts boolean assertions and a non-empty termination reference in its pre-dispatch abandonment input. That is a contract boundary, not an independent verification of the supervisor's claim.

AL-272-89 defines a typed evidence contract for a future verifier. The contract must contain:

- evidence record ID and immutable content hash;
- supervisor system identifier and authority scope;
- host ID and boot ID;
- worker ID and process start identity, not PID alone;
- observed termination state and observation timestamp;
- supervisor-native exit/termination reference;
- process-tree or service-unit scope, including child workers where applicable;
- dispatch checkpoint inspection result tied to the exact gate journal revision;
- verifier identity, verification policy version and verification timestamp.

A PID without process start identity is insufficient because PIDs can be reused. A human-entered ticket string is a reference, not proof by itself. A process supervisor's report that a parent process exited is insufficient if a child process or detached transport worker may still perform the external call.

### 8.1 Pre-dispatch abandonment eligibility

The verifier may produce PRE_DISPATCH_ABANDONMENT_EVIDENCE_VERIFIED only when all conditions hold:

1. Exact gate journal is intact and belongs to the expected owner/request/fencing generation.
2. No ATTEMPT_INTENT_COMMITTED event exists for the operation.
3. No REMOTE_CALL_STARTED event exists for the operation.
4. The integration contract proves that every adapter invocation is unreachable before the durable REMOTE_CALL_STARTED checkpoint.
5. The supervisor evidence matches the exact worker process instance and its complete dispatch-capable process scope.
6. The evidence is current under a declared maximum observation age and policy.
7. No alternate process or child retains the same operation authority.
8. The verifier's signature/authority chain is valid under a separately governed trust registry.

If any condition is unknown, the result is INSUFFICIENT_EVIDENCE and the owner remains held/quarantined.

### 8.2 Dispatch-started cases

If REMOTE_CALL_STARTED exists, worker termination does not establish whether the external source received or completed the request. The state remains REMOTE_OUTCOME_UNKNOWN_OWNER_QUARANTINED until an exact outcome is obtained through an authorized, non-duplicating evidence path or a human-governed resolution. No automated redispatch is allowed.

### 8.3 Authority separation

The evidence verifier may attest only to process lifecycle and dispatch-boundary facts. It cannot:
- declare the retrieved scientific content true;
- authorize scientific validation;
- change ObjectRef or expected content hash;
- promote a dossier or hypothesis;
- close a circuit breaker without its own rules;
- create a new external attempt;
- grant general execution permission.

## 9. External fencing capability negotiation

The adapter contract must explicitly declare one of:

- REMOTE_FENCING_ENFORCED — the remote owner validates a monotonic fencing generation and rejects stale generations;
- IDEMPOTENCY_KEY_ONLY — the remote owner recognizes a stable request identity but does not enforce order between generations;
- NO_REMOTE_COORDINATION — no remote deduplication or fencing capability exists;
- UNKNOWN — capability has not been verified.

The declaration must be backed by owner-specific documentation or an integration test. A local configuration flag alone is not evidence.

When REMOTE_FENCING_ENFORCED is absent, local fencing protects only Memory Core transitions. AL-272-88's single-flight gate and quarantine remain mandatory. No TTL takeover is enabled by AL-272-89.

## 10. Required outputs

Each experiment produces an immutable verification package containing:

- topology manifest and host/process identity;
- exact source revision and PHP/SQLite runtime versions;
- test command and full stdout/stderr;
- worker launch schedule and per-worker result;
- gate journal exact revision references and content hashes;
- SQLite journal mode and contention diagnostics;
- crash injection point and observed recovery path;
- safety assertions and liveness measurements kept separate;
- invalid/unsupported run reasons;
- verifier identity and review status.

The package is evidence about the tested configuration only. It is not a universal concurrency proof.

## 11. Procedures

### P01 — Freeze the tested source revision
Record exact commit, tree state, PHP version, SQLite version and schema hash. Reject a dirty or ambiguous source snapshot.

### P02 — Establish database topology
Resolve the canonical database path, symlink target, device/inode and filesystem. Reject per-process or network-filesystem divergence.

### P03 — Create persistent test database
Create a file-backed database using the canonical schema. Verify all worker processes open the same file identity.

### P04 — Verify journal configuration
Record DELETE or WAL mode, synchronous setting and busy timeout. Do not silently modify production settings.

### P05 — Spawn independent workers
Launch separate PHP processes with distinct process identities and independent PDO connections.

### P06 — Synchronize contention
Use a test-only barrier to align acquisition attempts. The barrier must not serialize or replace the production gate.

### P07 — Execute one acquisition per worker
Each worker performs one acquire() call with a unique request ID. No worker performs an adapter call in this experiment.

### P08 — Collect admission outcomes
Collect worker outputs without using the gate database as a hidden arbitration mechanism.

### P09 — Verify single-flight invariant
Require exactly one successful acquisition for the owner/generation and no overlapping active operations.

### P10 — Verify journal lineage
Re-read every exact gate revision and recompute the journal chain using the existing AL-272-88 verifier.

### P11 — Exercise SQLITE_BUSY
Hold a controlled write transaction in one process while another attempts acquisition. Confirm fail-closed behavior and exact diagnostic classification.

### P12 — Exercise stale CAS
Make two workers observe the same version; permit one CAS to win and require the other to re-read and re-evaluate.

### P13 — Exercise crash boundaries
Terminate workers at each durable checkpoint. Do not simulate a crash only by throwing an exception in the same process.

### P14 — Reopen after process death
Start a new process against the same file, exact-read the gate and reconcile only from durable evidence.

### P15 — Verify quarantine persistence
Confirm that elapsed time, process restart and new worker identity do not release an ambiguous gate.

### P16 — Verify independent-owner isolation
Run simultaneous operations for different owners and confirm that one owner's gate does not serialize another owner's gate except for ordinary SQLite writer contention.

### P17 — Verify process identity
Test PID reuse and child-process scenarios. PID-only evidence must be rejected.

### P18 — Verify dispatch-boundary proof
Confirm that every adapter call is preceded by a durable dispatch-start event. Fault-inject failure to persist that event and prove that the adapter is not invoked.

### P19 — Validate supervisor evidence
Verify immutable evidence identity, authority, process start identity, process-tree scope, timestamp freshness and dispatch-journal binding.

### P20 — Verify external fencing declaration
For each adapter, test the declared capability. If remote enforcement cannot be demonstrated, classify it as NO_REMOTE_COORDINATION or UNKNOWN.

### P21 — Separate safety from liveness
Report overlap violations separately from contention latency, blocked acquisitions and recovery time.

### P22 — Package and review evidence
Create a portable, hash-bound experiment dossier; record reviewer and unresolved limitations. Do not promote the gate implementation based on authored test counts.

## 12. Invariants

1. One owner has at most one active gate generation.
2. Every successful acquisition increments the owner fencing generation exactly once.
3. Every worker uses an independent process and PDO connection.
4. Every worker resolves to the same canonical database identity for a same-host exclusion claim.
5. A different database identity invalidates the run.
6. A second worker never receives permission while the gate is HELD or QUARANTINED.
7. SQLITE_BUSY never implies permission.
8. SQLITE_LOCKED never implies permission.
9. CAS conflict never implies permission.
10. Every retry of a local transaction re-reads current state.
11. No local contention retry repeats an external call.
12. The test barrier does not become a production lock.
13. A process-local mutex is not accepted as concurrency evidence.
14. An in-memory SQLite database is not accepted as multi-process evidence.
15. WAL is not claimed to coordinate hosts over a network filesystem.
16. A host restart does not silently clear an unresolved gate.
17. Wall-clock expiry does not prove worker termination.
18. PID alone does not identify a process instance.
19. Parent-process termination does not prove child-process termination.
20. A ticket string is not supervisor evidence by itself.
21. Pre-dispatch abandonment requires no attempt intent and no dispatch-start checkpoint.
22. Every adapter call is preceded by the durable dispatch-start checkpoint.
23. A dispatch-start checkpoint makes external outcome ambiguity non-replayable.
24. A missing outcome after dispatch start preserves quarantine.
25. A remote fencing claim requires downstream enforcement.
26. Local fencing does not imply remote fencing.
27. An idempotency key does not imply stale-generation rejection.
28. Unknown adapter capability is treated as no verified remote coordination.
29. Exact ObjectRef and expected content hash remain unchanged.
30. AL-272-85 remains the sole external retry owner.
31. No automatic owner fallback is introduced.
32. No additional SQL table or external coordination service is required by this specification.
33. Safety and liveness metrics remain separate.
34. A passing test run is scoped to its exact source, topology and runtime manifest.
35. Authored scenarios are not executed evidence.
36. Experiment evidence does not authorize scientific validation or canonical promotion.
37. No code self-modification, deployment or physical actuation is authorized.
38. CI is not invoked by this work.

## 13. Implementation boundary

The initial implementation now adds:
- `AGI_php/tests/al272_89_owner_gate_multiprocess.php` — independent PHP worker orchestration against a persistent SQLite file, readiness barrier, device/inode identity check and one-winner assertion;
- `AGI_php/tests/al272_89_owner_gate_worker.php` — isolated worker process with its own PDO connection and fail-closed SQLite contention classification;
- `AGI_php/src/Analysis/SupervisorTerminationEvidenceVerifier.php` — typed, HMAC-authenticated evidence verifier bound to process, host, boot and exact gate journal identity;
- `AGI_php/tests/al272_89_supervisor_evidence_verifier.php` — ten authored evidence-verifier assertions.
- `AGI_php/tests/al272_89_crash_after_gate_acquire.php` — POSIX SIGKILL immediately after durable acquisition, followed by a fresh-process inspection asserting the gate remains HELD; authored but NOT_RUN.

The multi-process harness supports selectable DELETE and WAL journal modes and configurable worker counts 2/4/8 by default (up to 32). It asserts that the requested mode was actually activated and independently observed by every worker. WAL execution remains NOT_RUN; additional injected crash boundaries beyond post-acquisition SIGKILL, production supervisor integration and adapter capability declarations remain unimplemented.

Do not implement automatic lease expiry, cross-host locking, a new database, a new retry loop, or a remote-fencing claim without an owner-specific contract.

## 14. Validation status

- Architecture procedures: 22.
- Invariants: 38.
- EXP-213: 56 planned scenarios, NOT_STARTED.
- Multi-process harness: IMPLEMENTED, NOT_RUN (DELETE/WAL selectable; no runtime claim).
- Supervisor evidence verifier: IMPLEMENTED, NOT_RUN (HMAC test trust registry; no production key management).
- Supervisor integration: NOT_IMPLEMENTED.
- WAL / crash injection / adapter capability declarations: NOT_IMPLEMENTED.
- PHP lint/runtime: NOT_RUN.
- Multi-process race execution: NOT_RUN.
- GitHub Actions / CI: NOT_INVOKED.
- No cross-host guarantee, remote fencing, production activation or deployment is claimed.
