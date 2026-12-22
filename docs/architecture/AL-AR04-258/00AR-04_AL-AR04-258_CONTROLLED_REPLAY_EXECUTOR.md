# AL-AR04-258 — Controlled Replay Executor

**Identifier:** AL-AR04-258  
**Component:** `IThink\\AgiPhp\\ControlledReplayExecutor`  
**Implementation:** `AGI_php/src/ControlledReplayExecutor.php`  
**Maturity:** L1 implementation draft; deployment adapters and end-to-end execution are NOT VERIFIED.  
**Version:** AL-AR04-258-PHP-0.1.0  
**Rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose and strict boundary

AL-258 is the controlled execution boundary for one independent replay. It consumes one AL-257 human approval permit, bound to one AL-255 request, one AL-256 admission report, one exact target EnvironmentManifest, one experiment, one workflow and one authenticated target executor.

AL-258 does not create human identity, enroll keys, issue certificates, grant roles, create approval decisions, or implement a second authorization ledger. AL-257 remains responsible for recording the human decision. AL-182 remains the only append-only experiment event ledger and the source of event ordering and compare-and-swap (CAS).

The executor does not treat any of the following as equivalent:

- a prepared replay request and an executed workflow;
- a target admission report and an authenticated target host;
- a signed approval and a currently non-revoked approval;
- an approval and an execution permit;
- permit consumption and process creation;
- process creation and successful completion;
- process completion and sealed artifact collection;
- successful process exit and scientific reproduction;
- artifact integrity and scientific validity.

A successful AL-258 run is an execution record. It does not by itself establish that the replay reproduces the original scientific result. Comparison and reproduction assessment remain downstream work.

## 2. Inputs and provenance

The public `execute(array $input)` contract requires:

1. `replay_request`: exact AL-255 request.
2. `admission_report`: exact AL-256 report.
3. `target_manifest`: target EnvironmentManifest used by AL-256.
4. `source_bundle`: original record, original manifest, workflow, sealed replay plan, exported AL-182 history, original head hash and source artifact bytes.
5. `approval_record`: AL-257 record returned after human decision recording.
6. `expected_executor_id`: deployment-pinned expected executor identity.

The executor reruns AL-255 preparation and AL-256 admission. It does not accept caller-supplied booleans such as `source_verified=true`, `isolation_verified=true`, or `human_authorized=true` as evidence. It compares rebuilt canonical digests to the supplied immutable objects.

AL-255's actual success status is `AL255_REPLAY_REQUEST_READY`. The implementation checks this exact status. It then uses the rebuilt `request` object and the request digest. AL-256 must return `HUMAN_REVIEW_REQUIRED`; a HOLD, unknown, incompatible, invalid, or incomplete admission blocks execution.

The AL-257 approval record must be found in the AL-182 `REVIEW_DECISION_RECORDED` event history. The record's canonical digest and nonce are checked against the event payload. A free-standing approval JSON file is not accepted as a ledger-recorded approval.

## 3. Trust services required at deployment

The PHP component intentionally does not pretend that ordinary local system facilities provide trusted security evidence. The following deployment-owned interfaces are mandatory:

### 3.1 ReplayTrustedClock

`trustedNow()` must return `status=TRUSTED`, an offset-aware UTC timestamp and a non-empty attestation reference. A wall clock read from PHP `DateTimeImmutable('now')` is not sufficient. The provider must document synchronization, anti-rollback properties, failure modes, key custody and evidence retention.

The decision must be currently within `issued_at..expires_at`; its TTL must not exceed AL-257's maximum approval TTL. Expiry is checked immediately before permit consumption. If time trust is unavailable or ambiguous, execution is blocked.

### 3.2 ReplayApprovalTrustVerifier

`verifyRecordedApproval()` must independently verify the pinned trust chain, certificate signature, decision signature, signer identity, role, permission, scope, decision binding, and current certificate revocation status. It must return `VALID`, both signature checks true, `certificate_revocation_checked=true`, and `certificate_revocation_status=NOT_REVOKED`.

A missing CRL/OCSP response, stale revocation snapshot, unknown issuer, invalid chain, unavailable verifier, or untrusted revocation freshness is not a soft warning. It blocks execution. AL-257's `APPROVED_REVOCATION_UNCHECKED` is deliberately not sufficient by itself.

The provider must return a stable `revocation_evidence_ref` that is preserved in the AL-182 permit-consumption event. The verifier must not accept a trust anchor supplied by the request or approval record.

### 3.3 ReplayTargetIdentityVerifier

The target verifier must attest the actual executor host/node identity and bind it to the exact canonical EnvironmentManifest SHA-256. Merely echoing `environment_id`, a hostname string, or a caller-provided manifest is not host authentication.

It must return `AUTHENTICATED`, the exact manifest digest, exact environment ID and the executor ID expected by deployment policy. Unknown, stale, replayed, or mismatched attestation blocks execution.

### 3.4 ReplayIsolationBackend

The isolation provider owns OS/hypervisor/container enforcement. Its pre-launch attestation must prove, for the exact workflow and target:

- network denial or a separately approved and technically enforced allowlist;
- host filesystem read-only behavior, with explicit writable scratch/output mounts only;
- process-tree containment and descendant cleanup;
- CPU, memory, process-count, disk, wall-time and output-size limits;
- no host credentials, inherited secrets, ambient authority or privileged sockets;
- controlled input/output mounts and immutable source artifacts;
- isolation identity, backend version, policy digest and attestation provenance.

The current PHP implementation requires `network_denied=true`, `host_filesystem_read_only=true`, `process_tree_contained=true`, `resource_limits_enforced=true`, and `attestation_verified=true`. A workflow requiring network access is therefore not executable through this initial policy. Do not silently relax the requirement; a future explicit allowlist profile must bind endpoint identities, DNS/IP behavior, proxy enforcement, egress logging and expiry.

The backend's `launch()` may return `PROCESS_STARTED` only after it has positively confirmed process creation and can provide a stable process ID. If the backend cannot distinguish not-started from unknown, it must return an unknown state and the executor must not retry.

### 3.5 ReplayArtifactStore

The artifact store seals stdout/stderr, structured logs, exit status, resource telemetry, declared outputs, deviation records, effective runtime parameters, isolation attestation and a manifest of byte lengths and SHA-256 digests. It returns immutable artifact references accepted by AL-182.

The artifact store must not rewrite source artifacts or overwrite prior run evidence. An artifact collection failure after process execution makes the execution record incomplete/ambiguous; it does not permit a second launch.

## 4. One-time permit consumption and state machine

The critical ordering is:

1. Reconstruct AL-255 request.
2. Reassess AL-256 target admission.
3. Verify exact request/report/manifest/approval bindings.
4. Verify AL-182 chain and locate the recorded AL-257 decision.
5. Obtain authenticated trusted time.
6. Reverify approval signatures and current certificate revocation.
7. Authenticate actual target identity.
8. Prepare and verify the isolation environment.
9. Refresh AL-182 history and check that decision ID and nonce are unused.
10. Atomically append `AUTHORIZATION_RECORDED` with `al258_permit_consumption` using AL-182 CAS.
11. Only after the consumption event commits, request process launch.
12. Append `RUN_STARTED` only after the backend confirms process creation.
13. Await a known terminal outcome.
14. Seal logs/results/artifacts.
15. Append `RUN_COMPLETED` or `RUN_ABORTED` with immutable artifact references.

The `AUTHORIZATION_RECORDED` event is used as the durable permit-consumption event because AL-182 already supports it. The payload is namespaced as `al258_permit_consumption`. This is not a new ledger or a new SQL migration. The existing CAS append is the serialization point: concurrent consumers that read the same old head cannot both append successfully.

The permit is consumed before launch. This deliberately prefers a lost opportunity to execute over an unauthorized duplicate execution. If the permit-consumption event commits but the process never starts, the permit remains burned. A human must issue a new approval after examining the evidence; AL-258 never restores a consumed nonce.

### 4.1 Execution states

| State | Meaning | Automatic relaunch |
|---|---|---|
| BLOCKED | A precondition failed before consumption | No |
| PERMIT_CONSUMED | AL-182 CAS event committed | No |
| LAUNCH_NOT_STARTED_CONFIRMED | Backend positively proves no process was created | No; permit is burned |
| LAUNCH_UNKNOWN | Backend response cannot prove whether process creation occurred | No |
| RUN_STARTED | Backend positively confirmed process creation and AL-182 recorded it | No |
| OUTCOME_UNKNOWN | Process may still be running or may have ended without durable confirmation | No |
| RUN_COMPLETED | Backend reported success and final event/artifacts were recorded | No |
| RUN_ABORTED | Backend reported failure/abort, or positively confirmed launch never occurred, and event was recorded | No |
| FINALIZATION_AMBIGUOUS | Process outcome/artifacts/event append could not be durably reconciled | No |

### 4.2 Exactly-once limitation

AL-258 does not claim exactly-once process execution. A database transaction cannot atomically commit with an unrelated operating-system process creation and arbitrary workflow side effects. There is an unavoidable crash window between durable permit consumption, process creation, process completion and durable result recording.

The achievable guarantee is narrower:

- at most one successful consumption of the same approval permit in the AL-182 event stream, assuming the ledger's CAS and storage integrity hold;
- no automatic second launch after permit consumption;
- explicit UNKNOWN/AMBIGUOUS status when the executor cannot prove what happened;
- independent backend reconciliation before any human considers a new approval.

Even an at-most-once launch attempt is not equivalent to exactly-once completion. A workflow with external side effects is prohibited by AL-255's restrictive plan contract and must remain disabled in this executor.

## 5. Event payload contract

### 5.1 AUTHORIZATION_RECORDED

The `al258_permit_consumption` payload records schema ID, decision ID, nonce, approval-record digest, AL-255 request digest, AL-256 report digest, target manifest digest and environment ID, workflow ID, isolation ID, executor ID, trusted-time attestation reference, revocation evidence reference, `permit_consumed=true`, `process_started=false`, and `automatic_retry_allowed=false`.

This event is a consumption fact, not a process-start fact.

### 5.2 RUN_STARTED

Appended only after the backend returns a confirmed process ID. It records decision ID, process ID, isolation ID, consumption event hash, `process_started=true`, and retry prohibition.

### 5.3 RUN_COMPLETED / RUN_ABORTED

The final event records backend outcome, process/isolation identity, sealed artifact manifest and digest, execution result, and explicit `reproduction_established=false` and `knowledge_promoted=false`. A successful exit code does not change those flags.

### 5.4 Ambiguous result

When execution outcome or event finalization is uncertain, the method returns `AL258_EXECUTION_OUTCOME_AMBIGUOUS`, identifies the known consumption event and decision ID, sets `automatic_retry_allowed=false`, and directs recovery to independent backend reconciliation. It does not fabricate a terminal event.

## 6. Failure handling and recovery

- Before permit consumption: return BLOCKED; no process can be launched.
- CAS failure: do not launch; reload and reconcile AL-182; never reuse stale head state.
- Confirmed not-started backend result after consumption: append RUN_ABORTED with `process_started=false`; permit remains consumed.
- Unknown launch response: return AMBIGUOUS; do not infer that the process did or did not start.
- Failure to append RUN_STARTED after confirmed launch: return AMBIGUOUS; do not launch again.
- Unknown await result: return AMBIGUOUS; do not kill/relaunch blindly.
- Artifact collection failure: return AMBIGUOUS; preserve backend process identity and reconcile.
- Failure to append final event: return AMBIGUOUS; artifact store and backend must be queried independently.
- Process failure/abort with sealed evidence: append RUN_ABORTED; no retry.
- A later recovery procedure may append a correction/reconciliation event, but must never rewrite the earlier event or mutate the consumed permit.

AL-258 does not implement a background watchdog, auto-resume, automatic retry, compensation, or a second ledger. These require explicit future specifications and independent authorization.

## 7. Data types

1. ControlledReplayExecutionRequest — complete executor input envelope.
2. ReplayApprovalBinding — exact request/report/manifest/workflow/experiment scope.
3. RecordedApprovalEvidence — AL-182 event plus AL-257 record and digest.
4. TrustedTimeAttestation — authenticated UTC value and evidence reference.
5. CertificateRevocationEvidence — status, freshness, issuer and evidence reference.
6. TargetIdentityAttestation — actual node identity bound to manifest digest.
7. IsolationPreparationRequest — workflow, plan, target and policy binding.
8. IsolationAttestation — enforced controls, backend identity and policy digest.
9. PermitConsumptionRecord — durable one-time decision/nonce consumption.
10. ReplayLaunchReceipt — positive process creation evidence.
11. ReplayProcessHandle — backend-scoped process identity.
12. ReplayOutcome — SUCCEEDED, FAILED, ABORTED or UNKNOWN.
13. ReplayResourceTelemetry — measured CPU, memory, disk, process and time use.
14. ReplayArtifactManifest — immutable logs, outputs and telemetry references.
15. ReplayTerminalEvent — durable terminal event and artifact closure.
16. ReplayAmbiguityRecord — known facts, unknown facts and reconciliation obligations.
17. ReplayExecutorPolicy — deployment-pinned limits and provider identities.
18. ReplayRecoveryAssessment — independently reconciled process/ledger/artifact state.

These are conceptual contracts; only the PHP interfaces and returned arrays in the implementation are currently defined. No claim is made that production providers exist.

## 8. Forty procedures

1. **AL258.01 Input envelope validation:** require all six named inputs; reject wrong types and blank executor identity.
2. **AL258.02 Experiment namespace binding:** derive experiment ID from the sealed request; never accept an independent caller override.
3. **AL258.03 Source bundle validation:** pass the complete source bundle to AL-255; preserve the exact validation result.
4. **AL258.04 Request reconstruction:** regenerate the request from original record, manifest, workflow, replay plan, AL-182 history and source bytes.
5. **AL258.05 Request digest comparison:** compare canonical request digests; reject any field-level substitution.
6. **AL258.06 Target manifest validation:** validate the target manifest through AL-186's existing validator.
7. **AL258.07 Admission reassessment:** rerun AL-256 using the reconstructed request, original source bundle and exact target manifest.
8. **AL258.08 Admission status gate:** require HUMAN_REVIEW_REQUIRED; HOLD and all unknown states block.
9. **AL258.09 Report digest comparison:** compare the complete canonical AL-256 report; reject edited issue lists or claims.
10. **AL258.10 Target digest calculation:** calculate canonical manifest SHA-256 and bind it to request/report/approval.
11. **AL258.11 Approval envelope validation:** require AL-257 schema, APPROVE, one attempt, exact experiment/workflow/target and exact digests.
12. **AL258.12 Ledger integrity verification:** verify the complete AL-182 chain before interpreting any approval event.
13. **AL258.13 Approval event retrieval:** locate the exact REVIEW_DECISION_RECORDED event by decision ID and nonce.
14. **AL258.14 Approval record digest verification:** recompute the AL-257 record digest and compare the stored event payload.
15. **AL258.15 Trusted time acquisition:** obtain authenticated UTC time and stable attestation reference.
16. **AL258.16 Decision time-window check:** reject not-yet-valid, expired, malformed or overlong permits.
17. **AL258.17 Certificate chain revalidation:** delegate cryptographic chain verification to the pinned deployment trust service.
18. **AL258.18 Decision signature revalidation:** verify the signed human decision against the certified public key.
19. **AL258.19 Role and permission revalidation:** verify REPLAY_APPROVER and ithink.replay.approve at execution time.
20. **AL258.20 Revocation freshness check:** require an authoritative current NOT_REVOKED result; UNKNOWN blocks.
21. **AL258.21 Scope revalidation:** recheck experiment, workflow, workflow digest, target and exact action.
22. **AL258.22 Target host attestation:** authenticate actual executor host identity against deployment policy.
23. **AL258.23 Manifest-to-host binding:** compare exact target manifest digest and environment ID with the attestation.
24. **AL258.24 Isolation preparation:** request a sandbox bound to the exact workflow, plan, inputs, target and approval.
25. **AL258.25 Isolation policy verification:** require network denial, read-only host filesystem, process containment, resource limits and verified attestation.
26. **AL258.26 Permit reuse scan:** inspect all relevant AL-182 events for an earlier consumption of decision ID or nonce.
27. **AL258.27 Final pre-consumption refresh:** reverify ledger integrity and reload events immediately before CAS.
28. **AL258.28 Atomic permit consumption:** append AUTHORIZATION_RECORDED through AL-182 CAS; this is the one-time serialization point.
29. **AL258.29 Consumption durability check:** require AL182_EVENT_APPENDED before any backend launch call.
30. **AL258.30 Backend launch request:** call the isolated backend exactly once after consumption.
31. **AL258.31 Launch receipt classification:** distinguish confirmed PROCESS_STARTED, confirmed NOT_STARTED and UNKNOWN.
32. **AL258.32 Run-start event recording:** append RUN_STARTED only after positive process creation evidence.
33. **AL258.33 Process supervision:** await only the exact process ID within the exact isolation ID.
34. **AL258.34 Outcome classification:** preserve SUCCEEDED, FAILED, ABORTED and UNKNOWN without collapsing unknown into failure.
35. **AL258.35 Resource evidence capture:** collect actual runtime resource telemetry and compare it with declared limits.
36. **AL258.36 Artifact sealing:** collect immutable stdout/stderr, logs, outputs and manifest hashes.
37. **AL258.37 Terminal event append:** append RUN_COMPLETED or RUN_ABORTED with artifact references and CAS.
38. **AL258.38 Ambiguity containment:** return AMBIGUOUS for uncertain launch, outcome, artifact or final-event state; never retry.
39. **AL258.39 Recovery handoff:** require independent backend/ledger/artifact reconciliation before any further human decision.
40. **AL258.40 Scientific result separation:** leave reproduction assessment and knowledge promotion false; pass sealed evidence to a later independent comparator.

## 9. Forty architectural invariants

- **INV258-01** No executor operation can issue or sign a human approval.
- **INV258-02** AL-182 is the only experiment event ledger.
- **INV258-03** AL-255 is rerun from source evidence before execution.
- **INV258-04** AL-256 is rerun against the exact target manifest.
- **INV258-05** A caller-provided success boolean is never accepted as proof.
- **INV258-06** Request digest mismatch blocks execution.
- **INV258-07** Admission report digest mismatch blocks execution.
- **INV258-08** Target manifest digest mismatch blocks execution.
- **INV258-09** Approval scope is one experiment, one workflow and one target.
- **INV258-10** Approval is valid only for the exact workflow digest.
- **INV258-11** Approval action is INDEPENDENT_REPLAY_ONCE.
- **INV258-12** max_attempts must equal one.
- **INV258-13** A decision not found in AL-182 cannot be consumed.
- **INV258-14** AL-182 integrity failure blocks execution.
- **INV258-15** The AL-257 approval-record digest must match the event payload.
- **INV258-16** Trusted time is mandatory.
- **INV258-17** Local wall-clock time alone is insufficient.
- **INV258-18** Expired or not-yet-valid approval cannot be consumed.
- **INV258-19** Certificate chain is revalidated at execution time.
- **INV258-20** Decision signature is revalidated at execution time.
- **INV258-21** Role and permission are revalidated at execution time.
- **INV258-22** Unknown or stale revocation status blocks execution.
- **INV258-23** Actual target host identity must be authenticated.
- **INV258-24** Manifest identity and target attestation must match exactly.
- **INV258-25** Isolation must be prepared and attested before permit consumption.
- **INV258-26** Unverified network isolation blocks execution.
- **INV258-27** Unverified filesystem isolation blocks execution.
- **INV258-28** Unverified process containment blocks execution.
- **INV258-29** Unverified resource enforcement blocks execution.
- **INV258-30** The same decision ID cannot be consumed twice.
- **INV258-31** The same nonce cannot be consumed twice.
- **INV258-32** AL-182 CAS is the one-time consumption serialization point.
- **INV258-33** No process launch occurs before consumption commits.
- **INV258-34** RUN_STARTED is appended only after positive process creation evidence.
- **INV258-35** A consumed permit is never restored after launch failure.
- **INV258-36** Unknown launch or completion state forbids automatic retry.
- **INV258-37** Process completion does not prove scientific reproduction.
- **INV258-38** Artifact collection failure cannot trigger a second launch.
- **INV258-39** Final execution events and artifacts are append-only and digest-bound.
- **INV258-40** AL-258 cannot promote knowledge or modify the frozen workflow, plan, original record or source artifacts.

## 10. Forty planned test scenarios

All scenarios below are plans, not claims of executed tests.

1. T258-01 missing replay_request is rejected.
2. T258-02 missing admission_report is rejected.
3. T258-03 missing target_manifest is rejected.
4. T258-04 missing source_bundle is rejected.
5. T258-05 missing approval_record is rejected.
6. T258-06 blank executor identity is rejected.
7. T258-07 malformed source bundle fails AL-255 reconstruction.
8. T258-08 request digest tampering is rejected.
9. T258-09 request rebuilt from different original artifacts is rejected.
10. T258-10 target manifest schema failure blocks.
11. T258-11 AL-256 HOLD blocks.
12. T258-12 AL-256 report digest tampering blocks.
13. T258-13 target manifest digest mismatch blocks.
14. T258-14 approval decision REJECT blocks.
15. T258-15 REQUEST_MORE_EVIDENCE blocks.
16. T258-16 max_attempts greater than one blocks.
17. T258-17 workflow digest mismatch blocks.
18. T258-18 experiment scope mismatch blocks.
19. T258-19 workflow scope mismatch blocks.
20. T258-20 target scope mismatch blocks.
21. T258-21 approval event absent from AL-182 blocks.
22. T258-22 AL-182 hash-chain corruption blocks.
23. T258-23 approval record digest mismatch blocks.
24. T258-24 untrusted time provider blocks.
25. T258-25 expired approval blocks.
26. T258-26 future-issued approval blocks.
27. T258-27 invalid certificate chain blocks.
28. T258-28 invalid human decision signature blocks.
29. T258-29 missing role or permission blocks.
30. T258-30 revoked certificate blocks.
31. T258-31 unavailable or stale revocation evidence blocks.
32. T258-32 target host identity mismatch blocks.
33. T258-33 target manifest attestation mismatch blocks.
34. T258-34 isolation attestation missing network denial blocks.
35. T258-35 isolation attestation missing filesystem protection blocks.
36. T258-36 isolation attestation missing process/resource controls blocks.
37. T258-37 previously consumed nonce blocks without backend launch.
38. T258-38 concurrent CAS consumers yield at most one consumption event and at most one launch request.
39. T258-39 crash after consumption or uncertain launch returns AMBIGUOUS and never retries.
40. T258-40 successful run seals artifacts and records terminal event while reproduction and knowledge promotion remain false.

## 11. Implementation status and open work

Implemented in this change:
- orchestration boundary and explicit fail-closed interfaces;
- AL-255 reconstruction and AL-256 reassessment;
- exact AL-257 binding and lookup in AL-182;
- trusted-time, revocation, target identity and isolation gates;
- AL-182 CAS permit consumption using AUTHORIZATION_RECORDED;
- launch/start/outcome/artifact/final-event ordering;
- explicit ambiguous outcomes and no automatic retry.

Not implemented by this PHP file:
- production trusted-time provider;
- production certificate/revocation verifier;
- target hardware identity attestation provider;
- OS/hypervisor isolation backend;
- immutable artifact store;
- independent reconciliation service;
- actual end-to-end replay of a real workflow.

No SQL migration is introduced. No GitHub Actions/CI workflow is invoked. Runtime PHP lint, the existing suite and the planned T258 scenarios remain NOT RUN until a compatible local test environment and concrete deployment adapters are available. The existence of interfaces is not evidence that the underlying host isolation or trust services are operational.

## 12. Scientific and engineering foundations

The design uses established distributed-systems and security concepts as engineering analogies, not as proof that IThink is secure:

- compare-and-swap and optimistic concurrency control for a single-winner permit-consumption event;
- event sourcing and append-only histories for reconstructable execution provenance;
- fail-closed authorization and certificate revocation checking;
- trusted timestamping and freshness-bounded evidence;
- OS-level sandboxing and least privilege;
- durable execution patterns that explicitly model uncertain outcomes and avoid blind retries;
- content-addressed artifacts and cryptographic integrity manifests.

The guarantee is conditional on the correctness and independent trustworthiness of deployment providers and the integrity assumptions of AL-182 storage. A hash chain alone does not exclude privileged database rewrite, missing external checkpoints, malicious host administrators, compromised kernels, or false backend attestations.

## 13. Handoff

AL-259 should independently verify the completed replay package: AL-182 event closure, AL-258 permit-consumption and run events, backend identity, isolation attestation, artifact manifest, process/resource telemetry, and source/target binding. It must classify missing or conflicting evidence as UNKNOWN/AMBIGUOUS rather than infer successful reproduction. Only after that may a separate comparator evaluate preregistered AL-186 acceptance criteria.
