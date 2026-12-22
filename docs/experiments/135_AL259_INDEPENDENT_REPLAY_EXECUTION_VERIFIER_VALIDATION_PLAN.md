# EXP-135 — AL-259 Independent Replay Execution Verifier validation plan

**Component:** AL-AR04-259 Independent Replay Execution Verifier  
**Implementation:** `AGI_php/src/IndependentReplayExecutionVerifier.php`  
**Status:** NOT_STARTED  
**Execution status:** NOT RUN  
**CI status:** NOT RUN; GitHub Actions must not be started without explicit owner approval.  
**Rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## Objective

Validate AL-259 as a read-only independent evidence verifier. The suite must prove that incomplete, contradictory, stale, untrusted or tampered evidence never produces a verified result.

## Test layers

1. Input envelope, identifier, digest and evidence-shape validation.
2. Detached AL-182 chain verification including sequence, event hashes, previous hashes, experiment binding and expected head.
3. Independent checkpoint verification using a trust root external to the submitted evidence package.\n4. Independent AL-257 certificate chain, decision signature, signer authorization and current revocation verification.
5. AL-257 approval event uniqueness, scope and exact digest binding.
6. AL-258 permit consumption, nonce, process-start and terminal event ordering.
7. Stable process/isolation identity across event and provider evidence.
8. Independent target identity and manifest binding.
9. Independent isolation policy/backend verification.
10. Immutable artifact resolution, byte-length and SHA-256 verification.
11. Read-only behavior and explicit scientific/knowledge boundary.

## Required fixtures

- A complete synthetic AL-182 history with AL-257 review, AL-258 consumption, RUN_STARTED and RUN_COMPLETED events.
- Independently signed/checkpointed event-head fixtures with correct, stale, wrong-head and wrong-count cases.
- Approval fixtures with altered decision ID, nonce, scope, request/report/manifest/workflow digests and duplicate records.
- Lifecycle fixtures with missing, duplicated, reordered and conflicting events.
- Approval trust fixtures with valid/invalid certificate chains, signatures, signer permissions, revoked and stale revocation status.\n- Target attestation fixtures with valid, stale, replayed and mismatched manifest/node identities.
- Isolation attestation fixtures with policy mismatch, missing controls and wrong process/isolation IDs.
- Artifact fixtures with valid bytes, missing references, altered bytes, wrong lengths, duplicate references and manifest mismatch.
- Provider fault fixtures: unavailable, exception, malformed response, stale evidence and untrusted signer.
- Read-only observation fixture proving no call path writes to AL-182 or invokes a process backend.

Mocks validate orchestration only. Production cryptographic, hardware, hypervisor and artifact-store claims require independently controlled test infrastructure.

## Acceptance criteria

- All 40 T259 scenarios have a result, fixture ID and evidence pointer.
- Any invalid or unavailable evidence yields REJECTED, never PASS or UNKNOWN-as-success.
- A verified result binds one exact experiment, decision, workflow, request, report, manifest, process, isolation and artifact package.
- External checkpoint is verified independently of the supplied event chain.
- No write, launch, stop, retry, authorization or knowledge-promotion operation occurs.
- The final report explicitly states that execution-record verification is not scientific reproduction.
- The test report distinguishes mock coverage from deployment security evidence.

## Current harness

`AGI_php/tests/al259_independent_replay_execution_verifier.php` contains 17 authored preflight assertions for required fields, malformed identifiers/digests, input shape and provider non-invocation. It is NOT RUN. It does not exercise a valid full event chain or the external providers. The complete EXP-135 suite remains NOT_STARTED.

Suggested manual command after identifying a compatible PHP runtime:

```bash
php AGI_php/tests/al259_independent_replay_execution_verifier.php
```

Record PHP version, SAPI, extensions, OS/kernel, SQLite version if used by fixtures, exact commit SHA, command, stdout/stderr, exit status and test artifact hashes. A missing runtime or dependency is NOT RUN, not PASS.

No GitHub Actions or CI is invoked by this plan.


AL-259's current lifecycle acceptance path requires a recorded RUN_STARTED followed by a terminal event. A backend-confirmed NOT_STARTED abort is not a completed execution package and is intentionally outside the verified-success path; it must be handled by a separate reconciliation record.
