# EXP-134 — AL-258 Controlled Replay Executor validation plan

**Component:** AL-AR04-258 Controlled Replay Executor  
**Implementation:** `AGI_php/src/ControlledReplayExecutor.php`  
**Status:** NOT_STARTED  
**Execution status:** NOT RUN  
**CI status:** NOT RUN / GitHub Actions must not be started without explicit owner approval.  
**Rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## Objective

Validate the AL-258 execution boundary without treating interface existence, a mock response, a valid event hash chain, or a successful process exit as proof of secure isolation or scientific reproducibility.

The complete 40-scenario catalog is maintained in the AL-258 architecture specification. This plan groups required evidence and defines acceptance boundaries for test execution.

## Test layers

1. **Input contract:** required fields, types, identifiers and fail-closed behavior.
2. **Evidence reconstruction:** AL-255 request regenerated from the original record, EnvironmentManifest, workflow, ReplayPlan, AL-182 history and original artifact bytes.
3. **Admission reassessment:** AL-256 rerun against the exact target manifest; only HUMAN_REVIEW_REQUIRED may proceed.
4. **Approval binding:** AL-257 decision located in AL-182 and bound to exact request/report/manifest/workflow/experiment digests.
5. **Trust verification:** pinned certificate chain, decision signature, signer role/permission, current revocation evidence and authenticated time.
6. **Target identity:** independent host/node attestation bound to the exact EnvironmentManifest digest and expected executor ID.
7. **Isolation:** independently verified network, filesystem, process-tree and resource controls.
8. **Single-use concurrency:** concurrent attempts using one nonce/decision ID must produce at most one successful AL-182 AUTHORIZATION_RECORDED consumption event.
9. **Process lifecycle:** RUN_STARTED only after positive process creation evidence; known terminal outcomes recorded only after artifact sealing.
10. **Crash and ambiguity:** failures after permit consumption never cause automatic relaunch; ambiguous process state remains AMBIGUOUS.
11. **Evidence closure:** immutable artifact manifest, stdout/stderr, runtime telemetry, deviations, exit status, and exact source/target digests are retained.
12. **Scientific boundary:** successful process execution does not set reproduction_established or knowledge_promoted to true.

## Required test fixtures

- Synthetic AL-182 SQLite event history with valid and deliberately corrupted hash chains.
- Synthetic AL-255 source bundle with byte-exact artifact fixtures.
- Synthetic AL-256 target manifest and admission report, including HOLD and UNKNOWN cases.
- Root-certified synthetic AL-257 approval with controlled key material, nonce, expiry and scope.
- Deterministic fake trusted-time provider with stale, untrusted, future and expired responses.
- Deterministic fake revocation provider with NOT_REVOKED, REVOKED, UNKNOWN and stale evidence.
- Target attestation fixtures with correct, mismatched and replayed identity evidence.
- Isolation backend test double that can return confirmed-not-started, confirmed-started, unknown launch, successful completion, failure, timeout and lost response.
- Artifact store test double that can seal, corrupt, omit or lose an artifact manifest.
- Concurrency fixture capable of forcing two consumers to read the same AL-182 head before CAS.

Mocks can validate orchestration branches. They cannot establish production cryptographic trust, host identity, kernel-level isolation or physical independence. Those require separate deployment-level assessments and evidence.

## Acceptance criteria

- All 40 T258 scenarios have an explicit result, fixture reference and evidence pointer.
- Negative cases prove no backend launch call occurred when rejection preceded permit consumption.
- A single-use concurrency test proves only one CAS append succeeds for the same decision/nonce.
- No code path relaunches after a permit-consumption event.
- A crash at every boundary from permit consumption through terminal event append yields either a known durable state or AMBIGUOUS; never an inferred success.
- Event sequence and artifact references verify against AL-182 and independent artifact hashes.
- Test report explicitly distinguishes mock orchestration coverage from deployment security evidence.
- No reproduction or knowledge-promotion claim is made by executor tests.

## Execution protocol

Run manually in a controlled local environment after the PHP runtime and required extensions are identified. Do not invoke GitHub Actions or CI. Record PHP version, SAPI, loaded extensions, OS/kernel, SQLite version, exact commit SHA, command, stdout/stderr, exit status and test artifact hashes. A missing dependency is NOT RUN, not PASS.

Suggested focused command:

```bash
php AGI_php/tests/al258_controlled_replay_executor.php
```

The current focused harness covers only input-envelope fail-closed preflight behavior. It has 13 authored assertions and is NOT RUN. It does not exercise permit consumption, signatures, revocation, isolation, process creation, artifact sealing, concurrency or recovery. The full EXP-134 suite remains NOT_STARTED.
