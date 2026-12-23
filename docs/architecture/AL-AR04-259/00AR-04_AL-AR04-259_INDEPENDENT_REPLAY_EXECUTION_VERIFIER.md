# AL-AR04-259 — Independent Replay Execution Verifier

**Identifier:** AL-AR04-259  
**Component:** `IThink\\AgiPhp\\IndependentReplayExecutionVerifier`  
**Implementation:** `AGI_php/src/IndependentReplayExecutionVerifier.php`  
**Maturity:** L1 read-only verification implementation; deployment trust adapters and full evidence verification are NOT VERIFIED.  
**Version:** AL-AR04-259-PHP-0.1.0  
**Rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose and authority boundary

AL-259 independently evaluates whether the evidence package for one AL-258 replay execution is internally consistent, bound to the exact approval and target, externally checkpointed, and supported by independently verified target, isolation and artifact evidence.

AL-259 is read-only. It MUST NOT:
- start, stop, resume, retry, signal, or modify a process;
- consume, issue, renew, restore, or revoke a human approval;
- append or rewrite AL-182 events;
- change source records, workflow definitions, replay plans, manifests, or artifact bytes;
- infer missing evidence from executor claims;
- declare scientific reproduction or promote knowledge.

AL-258 reports what its backend claims happened. AL-259 independently checks the evidence that supports those claims. A valid AL-182 hash chain proves consistency of the supplied chain, not authenticity or completeness. Therefore AL-259 requires an independently published head checkpoint and independent evidence providers.

## 2. Input evidence package

The verifier accepts a complete detached package:
1. experiment ID;
2. ordered exported AL-182 event objects;
3. expected externally anchored AL-182 head hash;
4. expected decision/execution ID;
5. exact AL-255 request SHA-256;
6. exact AL-256 admission-report SHA-256;
7. exact target EnvironmentManifest SHA-256;
8. workflow ID and workflow-definition SHA-256;
9. target hardware/host attestation;
10. isolation backend attestation;
11. immutable artifact manifest.

The expected hashes and identifiers must come from an independently controlled evidence manifest or verification request, not be copied blindly from the executor's own result. If the caller obtains all expectations from the executor, the verifier only checks self-consistency and MUST label that limitation; it cannot claim independent provenance.

The exported AL-182 event chain is checked using the existing `ExperimentEventLedger::verifyExportedHistory`. No second event ledger is created.

## 3. Independent provider contracts

### 3.1 External checkpoint verifier

Must verify a separately published checkpoint that binds experiment ID, event count and head hash. Suitable deployment mechanisms may include signed checkpoints held by a separate administrative domain, WORM storage, independently timestamped transparency logs, or an external witness. The verifier must pin trust roots outside the submitted package.

A hash chain with no external checkpoint cannot prove that a privileged operator did not truncate and rewrite the entire database. Missing, stale, invalid or unverifiable checkpoint means REJECTED.

### 3.2 Approval evidence verifier

Must independently revalidate the AL-257 certificate chain, human decision signature, signer identity, role and permission, decision scope, and current certificate revocation status. It must return explicit positive evidence for certificate-chain verification, decision-signature verification, signer authorization and a fresh NOT_REVOKED result. Reusing the executor's earlier verification response is not independent verification. Missing or stale revocation evidence blocks.

### 3.3 Target evidence verifier

Must authenticate the actual target node/host attestation, verify freshness and anti-replay properties, and bind the attested identity to the exact EnvironmentManifest SHA-256, environment ID and executor identity. A hostname string or self-reported JSON field is insufficient.

### 3.4 Isolation evidence verifier

Must independently verify the isolation backend identity, policy digest, isolation ID, process ID, workflow digest and enforced controls. Evidence must address network egress, filesystem mounts, process-tree containment, privilege boundaries, resource limits and isolation lifetime. The AL-258 response itself is not a substitute for backend evidence.

### 3.5 Artifact evidence verifier

Must resolve each immutable artifact reference, read actual bytes, verify byte length and SHA-256, compare the complete manifest to the terminal AL-182 event and confirm that no artifact was silently replaced or omitted. A manifest's self-digest without access to the underlying bytes is insufficient.

All five provider interfaces are deployment contracts only. This repository does not yet contain production checkpoint, approval-trust/revocation, hardware attestation, sandbox attestation or artifact-resolution services.

## 4. Event reconstruction

The verifier requires exactly one matching event for each relevant stage:
- `REVIEW_DECISION_RECORDED` containing the AL-257 decision;
- `AUTHORIZATION_RECORDED` containing `al258_permit_consumption`;
- `RUN_STARTED` containing the AL-258 process-start record;
- exactly one matching `RUN_COMPLETED` or `RUN_ABORTED` terminal event.

The decision ID is the stable join key. Before accepting its scope, AL-259 independently revalidates the signed AL-257 record and current revocation status through the approval evidence provider. The verifier checks the decision's experiment, workflow ID and digest, request digest, admission-report digest, target-manifest digest, APPROVE decision, INDEPENDENT_REPLAY_ONCE action and max_attempts=1.

The consumption event must precede RUN_STARTED, and RUN_STARTED must precede the terminal event. The start event must reference the consumption event hash. Consumption must bind the exact request, report, target manifest, workflow, decision, nonce, executor and isolation ID. The process ID and isolation ID must remain consistent through the terminal event and independent attestations.

Duplicate or conflicting matching events are not resolved by choosing the newest or most favorable event. They cause rejection pending a separately specified reconciliation process.

## 5. Result semantics

- `AL259_EXECUTION_EVIDENCE_VERIFIED`: the supplied evidence package passed all configured local and independent checks.
- `AL259_EXECUTION_EVIDENCE_REJECTED`: at least one required check failed, was ambiguous, or could not be completed.

The success result means only that the execution record and supporting evidence were verified under the declared trust assumptions. It does NOT mean:
- the replay scientifically reproduced the original result;
- the original result was correct;
- the workflow was scientifically appropriate;
- every physical instrument measurement was truthful;
- the machine, firmware, kernel or trust provider was uncompromised;
- the knowledge base may be updated.

The result permanently sets `scientific_reproduction_established=false`, `knowledge_promoted=false`, `authorization_granted=false` and `execution_performed=false`.

## 6. Forty procedures

1. **AL259.01 Envelope validation:** require every evidence-package field.
2. **AL259.02 Identifier validation:** reject blank or malformed experiment, decision and workflow identifiers.
3. **AL259.03 Digest validation:** require lowercase SHA-256 values for all expected digest bindings.
4. **AL259.04 Event collection validation:** require an ordered list of event objects.
5. **AL259.05 Exported-chain verification:** call AL-182 detached history verification.
6. **AL259.06 Experiment binding:** require every event to belong to the requested experiment.
7. **AL259.07 Sequence verification:** require contiguous event sequence and correct previous hashes.
8. **AL259.08 Head verification:** compare computed head to independently expected head.
9. **AL259.09 External checkpoint verification:** verify a separate witness of the head and event count.
10. **AL259.10 Checkpoint freshness:** reject stale, expired or replayed checkpoint evidence.
11. **AL259.11 Approval event retrieval:** locate the AL-257 review event by decision ID.
12. **AL259.12 Approval uniqueness:** reject zero or multiple matching approval events.
13. **AL259.13 Approval scope verification:** bind experiment, workflow, target and action.
14. **AL259.14 Request digest verification:** compare AL-255 request digest.
15. **AL259.15 Admission digest verification:** compare AL-256 report digest.
16. **AL259.16 Manifest digest verification:** compare exact target manifest digest.
17. **AL259.17 Workflow digest verification:** compare immutable workflow definition digest.
18. **AL259.18 Decision policy verification:** require APPROVE, INDEPENDENT_REPLAY_ONCE and one attempt.
19. **AL259.19 Permit event retrieval:** locate AUTHORIZATION_RECORDED by decision ID.
20. **AL259.20 Permit uniqueness:** reject duplicate or missing consumption records.
21. **AL259.21 Consumption binding:** verify nonce, decision, request, report, target, workflow and executor.
22. **AL259.22 Start event retrieval:** locate RUN_STARTED by decision ID.
23. **AL259.23 Start uniqueness:** reject multiple process-start claims.
24. **AL259.24 Start ordering:** prove consumption precedes process start.
25. **AL259.25 Start-to-consumption binding:** verify the recorded consumption event hash.
26. **AL259.26 Terminal event retrieval:** locate RUN_COMPLETED or RUN_ABORTED for the decision.
27. **AL259.27 Terminal uniqueness:** reject missing or conflicting terminal events.
28. **AL259.28 Lifecycle ordering:** prove start precedes terminal event.
29. **AL259.29 Process identity binding:** compare process ID across start and terminal evidence.
30. **AL259.30 Isolation identity binding:** compare isolation ID across consumption, start and backend attestation.
31. **AL259.31 Target attestation verification:** independently authenticate target node and manifest binding.
32. **AL259.32 Target freshness verification:** reject stale or replayed target attestation.
33. **AL259.33 Isolation attestation verification:** independently validate backend and enforced policy.
34. **AL259.34 Isolation scope verification:** bind isolation to exact workflow, process and target.
35. **AL259.35 Artifact manifest verification:** compare supplied and terminal-event manifest.
36. **AL259.36 Artifact byte verification:** independently resolve and rehash every referenced artifact.
37. **AL259.37 Artifact closure verification:** detect missing, duplicate, extra or conflicting output references.
38. **AL259.38 Evidence conflict handling:** reject contradictory timestamps, IDs, hashes, statuses or event relationships.
39. **AL259.39 Read-only guarantee:** prove verifier performs no ledger writes or process actions.
40. **AL259.40 Scientific boundary:** preserve reproduction and knowledge-promotion claims as false.

## 7. Forty invariants

- **INV259-01** AL-259 is read-only.
- **INV259-02** AL-182 remains the only experiment event ledger.
- **INV259-03** The verifier never launches or resumes a process.
- **INV259-04** The verifier never issues or consumes approval.
- **INV259-05** The verifier never rewrites historical evidence.
- **INV259-06** Every required input is explicit.
- **INV259-07** Every expected digest is syntactically valid SHA-256.
- **INV259-08** Every event belongs to one exact experiment.
- **INV259-09** Event sequence is contiguous.
- **INV259-10** Event hashes and previous-hash links verify.
- **INV259-11** The calculated head matches the supplied expected head.
- **INV259-12** A separate external checkpoint is mandatory.
- **INV259-13** Checkpoint trust roots are not supplied by the evidence package.
- **INV259-14** Stale or missing checkpoint evidence blocks.
- **INV259-15** Approval event must be unique.
- **INV259-16** Approval must be APPROVE.
- **INV259-17** Approval scope is one experiment, workflow and target.
- **INV259-18** Approval action is INDEPENDENT_REPLAY_ONCE.
- **INV259-19** max_attempts equals one.
- **INV259-20** Request digest matches exactly.
- **INV259-21** Admission report digest matches exactly.
- **INV259-22** Target manifest digest matches exactly.
- **INV259-23** Workflow definition digest matches exactly.
- **INV259-24** Permit-consumption event is unique.
- **INV259-25** Permit nonce and decision ID match approval.
- **INV259-26** Permit binds the exact executor and isolation identity.
- **INV259-27** Process-start event is unique.
- **INV259-28** Permit consumption precedes process start.
- **INV259-29** RUN_STARTED references the exact consumption event hash.
- **INV259-30** Terminal event is unique.
- **INV259-31** Process start precedes terminal event.
- **INV259-32** Process ID is stable across lifecycle evidence.
- **INV259-33** Target attestation is independently verified.
- **INV259-34** Target attestation binds the exact manifest digest.
- **INV259-35** Isolation attestation is independently verified.
- **INV259-36** Isolation attestation binds exact process and workflow.
- **INV259-37** Every artifact reference resolves to immutable bytes.
- **INV259-38** Artifact byte lengths and SHA-256 values are independently checked.
- **INV259-39** Any ambiguity or conflict yields REJECTED, never inferred PASS.
- **INV259-40** Scientific reproduction and knowledge promotion remain false.

## 8. Forty planned scenarios

1. T259-01 missing experiment ID is rejected.
2. T259-02 missing event list is rejected.
3. T259-03 missing expected head is rejected.
4. T259-04 missing execution ID is rejected.
5. T259-05 missing request digest is rejected.
6. T259-06 missing report digest is rejected.
7. T259-07 missing target digest is rejected.
8. T259-08 missing workflow binding is rejected.
9. T259-09 missing target attestation is rejected.
10. T259-10 missing isolation attestation is rejected.
11. T259-11 missing artifact manifest is rejected.
12. T259-12 malformed SHA-256 is rejected.
13. T259-13 wrong experiment event is rejected.
14. T259-14 event sequence gap is rejected.
15. T259-15 event hash tampering is rejected.
16. T259-16 previous hash mismatch is rejected.
17. T259-17 expected head mismatch is rejected.
18. T259-18 missing external checkpoint is rejected.
19. T259-19 checkpoint for another head is rejected.
20. T259-20 stale checkpoint is rejected.
21. T259-21 missing approval event is rejected.
22. T259-22 duplicate approval event is rejected.
23. T259-23 REJECT decision is rejected.
24. T259-24 workflow scope mismatch is rejected.
25. T259-25 request/report/manifest digest mismatch is rejected.
26. T259-26 missing permit consumption is rejected.
27. T259-27 duplicate permit consumption is rejected.
28. T259-28 nonce or decision mismatch is rejected.
29. T259-29 RUN_STARTED before consumption is rejected.
30. T259-30 missing or duplicate RUN_STARTED is rejected.
31. T259-31 start event references wrong consumption hash.
32. T259-32 missing or duplicate terminal event is rejected.
33. T259-33 terminal event before RUN_STARTED is rejected.
34. T259-34 process ID mismatch is rejected.
35. T259-35 target attestation mismatch or replay is rejected.
36. T259-36 isolation backend/policy mismatch is rejected.
37. T259-37 artifact manifest digest mismatch is rejected.
38. T259-38 missing or altered artifact bytes are rejected.
39. T259-39 provider exception or unavailable evidence yields REJECTED.
40. T259-40 verified execution package still reports reproduction=false and knowledge_promoted=false.

## 9. Implementation status

Implemented in this change:
- read-only verification orchestration;
- detached AL-182 chain verification;
- external checkpoint interface;
- exact AL-257 / AL-255 / AL-256 / EnvironmentManifest / workflow binding;
- unique consumption, start and terminal event reconstruction;
- process and isolation ID continuity checks;
- independent target, isolation and artifact provider interfaces;
- explicit rejection on missing, duplicate, mismatched or unavailable evidence;
- 16 authored preflight assertions (NOT RUN).

Not implemented:
- production external checkpoint witness;
- production target hardware/host attestation verifier;
- production isolation backend evidence verifier;
- production immutable artifact resolver and byte rehasher;
- full lifecycle fixture generator and all 40 integration scenarios;
- cryptographic signature and trust-root configuration for provider outputs.

No SQL migration is introduced. No CI or GitHub Actions run is started. PHP lint, focused harness and full suite remain NOT RUN. The component is not production-ready until independent providers and integration evidence exist.

## 10. Handoff

AL-260 should compare verified replay outputs against the original frozen AL-186 ReplayPlan. It must use preregistered comparator profiles and acceptance criteria, preserve nondeterminism and allowed-difference rules, and report criterion-level evidence. AL-260 must not reinterpret a successful AL-259 execution verification as scientific reproduction.


**Lifecycle boundary:** AL-259 currently verifies only packages containing a positively recorded RUN_STARTED event and a subsequent terminal event. A backend-confirmed NOT_STARTED abort has no process-start event and is intentionally not accepted as a completed execution package; it remains a consumed-permit/no-execution record for a separate recovery/reconciliation workflow.
