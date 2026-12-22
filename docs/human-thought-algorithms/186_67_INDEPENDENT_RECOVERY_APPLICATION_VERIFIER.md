# AL-186.67 — Independent Recovery Application Verifier

**Status:** implementation draft; static source/documentation review only.  
**Parent:** AL-186.66 / PR #57.  
**PHP:** `AGI_php/src/IndependentRecoveryApplicationVerifier.php`.  
**Migration:** none; this component reads migrations 059–062 and writes nothing.  
**EXP-118:** T18667-01–T18667-42, global scenarios 2457–2498.

## 1. Purpose

AL-186.66 applies a narrowly guarded transition to an operation journal row. AL-186.67 independently verifies that a persisted application receipt, decision, attestations, event history, operation status and DAG evidence agree.

The verifier does not call the AL-186.66 executor, consume its in-memory return value, or trust a prior `APPLIED` response. It starts from persisted SQL records and independently reconstructs the current DAG from node, parent-edge, entity-change and branch tables.

The component is strictly read-only:
- no INSERT, UPDATE, DELETE, DDL, locks intended for mutation, retries or repairs;
- no operation-status transition;
- no branch-pointer movement;
- no node, edge, entity-change or branch-event creation;
- no automatic recovery.

## 2. Public API

```php
$verifier = new IndependentRecoveryApplicationVerifier($pdo, $graphEngine);

$byApplication = $verifier->verifyApplication($applicationId);
$byDecision = $verifier->verifyDecision($decisionId);
$byOperation = $verifier->verifyOperation($operationId);
```

All methods open one owned `REPEATABLE READ, READ ONLY` transaction. An already active caller transaction is rejected. The caller should use a dedicated PDO connection and a database principal with SELECT-only privileges over the relevant tables.

## 3. Verification pipeline

### 3.1 Resolve the durable identity

Read the application receipt, decision, operation, all decision attestations and the complete ordered decision-event stream. Require exact identity agreement across application, decision and operation:
- application ID;
- decision ID;
- operation ID;
- model ID;
- requested resolution and terminal status.

### 3.2 Verify the proposal and evidence fingerprint

Decode the immutable AL-186.65 proposal JSON. Extract its original inspection and evidence object. Canonicalize recursively by sorting associative keys while preserving list order, serialize using the same JSON flags as AL-186.65/66, and recompute SHA-256.

The recomputed value must match:
- decision.evidence_fingerprint;
- application.evidence_fingerprint;
- the proposal metadata and relevant event fingerprints.

The historical evidence object must describe an operation in STARTED state and its original failure_code must be null.

### 3.3 Verify approval provenance

Require exactly three attestations:
- INVESTIGATOR / SUPPORT;
- INDEPENDENT_VERIFIER / SUPPORT;
- APPROVER / SUPPORT.

All three actor IDs must be distinct. Every attestation must bind to the decision fingerprint. Any REJECT, duplicate role, unexpected role, missing role or fingerprint mismatch is a verification error. The application actor must equal the APPROVER actor.

This checks persisted actor identifiers and role labels; it does not authenticate a human or prove a credential reference. Authentication remains an external responsibility.

### 3.4 Verify the append-only decision event stream

Read events ordered by event_id and validate:
- exactly one PROPOSED event, first in the stream;
- every ATTESTED event has a one-to-one matching attestation row;
- a matching EVALUATED_READY event exists for the decision fingerprint, with same_evidence, same_classification and resolution_allowed all true;
- the READY payload records exactly the three roles, zero REJECTs, distinct actors and no duplicate SUPPORT role;
- the latest evaluation before application is EVALUATED_READY for that fingerprint;
- exactly one APPLIED event exists;
- APPLIED is the final event;
- APPLIED payload matches the receipt identity, actor, resolution, status transition and application fingerprint.

Unknown event types, malformed payloads, extra events after APPLIED and missing event/row counterparts are errors.

### 3.5 Verify the application receipt and operation transition

Recompute the application fingerprint using the exact AL-186.66 canonical input:
- decision, operation and model IDs;
- applying actor and rationale;
- resolution and classification;
- evidence fingerprint;
- STARTED and target status.

Require the live operation status to equal the receipt's to_status. FAILED requires `RECOVERED_NO_GRAPH_EFFECT`; COMMITTED requires a cleared failure_code. The resolution must correspond exactly to the terminal status.

### 3.6 Independently reconstruct the DAG

The verifier does not call `TransactionalDagKnowledgeRepository::loadGraph()`. It independently reads:
- node records and node metadata;
- ordered parent edges;
- entity changes and change metadata;
- branch pointers;
- canonical model root.

It reconstructs the graph structure and passes it to the pure AL-186.62 graph validator. It separately verifies that the registered root exists, is a ROOT node and is an ancestor of every node.

The current graph must validate. The original pre-application evidence must also state that graph validation was VERIFIED.

### 3.7 Cross-check historical immutable evidence

The verifier compares the proposal's historical evidence against live immutable records:
- operation identity and operation fingerprint;
- target node existence/state, kind and fingerprint;
- parent rows and entity-change rows;
- branch-event count and immutable event fields;
- event linkage to the now-terminal operation.

For a COMMITTED application, the current branch head must remain a descendant of the historical post-state head. For a FAILED application with an existing pre-state pointer, the current head must remain a descendant of that pre-state head. A branch absent in the original evidence may have been created by later independent work; this is reported, not misclassified as a mutation by the recovery executor.

### 3.8 Verify resolution-specific historical evidence

FAILED requires the original inspection to have:
- classification `NO_GRAPH_EFFECT_OBSERVED`;
- status `EVIDENCE_CONSISTENT`;
- no findings;
- absent node or pre-existing source node;
- absent branch pointer or exact pre-state pointer;
- no branch events.

COMMITTED requires:
- classification `ATOMIC_COMMIT_EVIDENCE_WITH_STALE_OPERATION_STATUS`;
- status `EVIDENCE_REQUIRES_REVIEW`;
- exactly one expected stale-operation-status finding;
- operation node PRESENT;
- one branch event linked to STARTED in the historical evidence;
- branch pointer `AT_EXPECTED_POST_STATE`.

## 4. Portable verification report

The result contains:
- schema and verifier version;
- VERIFIED or VERIFICATION_ERRORS status;
- application, decision and operation IDs;
- machine-readable findings;
- verification checks and recomputed fingerprints;
- `writes_performed=false`, `automatic_recovery=false`, `graph_mutated=false`;
- canonical `report_json`;
- SHA-256 `report_fingerprint`.

The report can be retained as a verification artifact. Its fingerprint detects later changes to the report bytes, but does not authenticate its producer. A signature and external trust anchor are deliberately outside this stage.

## 5. Historical snapshot and trust boundaries

The decision proposal preserves the original AL-186.64 evidence object, not a complete historical SQL/MVCC snapshot of every DAG table. Therefore the verifier can:
1. prove that the proposal evidence hashes to the decision and application fingerprints;
2. cross-check immutable facts against current SQL records;
3. validate the current DAG independently;
4. check that mutable branch pointers evolved forward from the recorded pointer when an earlier head exists.

It cannot recreate a historical database snapshot after later graph commits, prove that the SQL producer was authentic, or detect a coordinated rewrite by an administrator who can alter all source tables and receipts. Production integrity depends on append-only grants, restricted operation-journal privileges, audit retention and an external trust anchor if producer authenticity is required.

The verifier must never label a hash match as proof of scientific truth or external authenticity.

## 6. Failure behavior

Any missing record, malformed JSON, fingerprint mismatch, event inconsistency, role/quorum violation, operation mismatch, immutable-record mismatch or invalid current DAG produces `VERIFICATION_ERRORS` with structured findings. SQL/runtime failures return a safe structured failure. No failure path performs a write.

## 7. EXP-118 T18667-01–T18667-42

01. Empty application ID is rejected.  
02. Empty decision ID is rejected.  
03. Empty operation ID is rejected.  
04. An already active caller transaction is rejected.  
05. Unknown application ID returns NOT_FOUND.  
06. A decision without an application receipt is NOT_APPLIED.  
07. Missing decision record is reported.  
08. Missing operation record is reported.  
09. Malformed proposal JSON is reported.  
10. Missing proposal evidence is reported.  
11. Proposal evidence SHA-256 is recomputed.  
12. Decision and application evidence fingerprints must match.  
13. Proposal identity metadata must match decision columns.  
14. Exactly one PROPOSED event is required and it must be first.  
15. PROPOSED payload must match operation, classification and resolution.  
16. Every ATTESTED event must match one attestation row.  
17. Missing ATTESTED event is detected.  
18. Unknown decision event type is rejected.  
19. Exactly one APPLIED event is required.  
20. APPLIED must be the final decision event.  
21. APPLIED payload must match the application receipt.  
22. A matching EVALUATED_READY event is required.  
23. The latest evaluation must be READY for the stored fingerprint.  
24. Exactly three role attestations are required.  
25. All three required roles must be present.  
26. All actor IDs must be distinct.  
27. Every attestation fingerprint must match.  
28. Any REJECT or non-SUPPORT attestation is an error.  
29. Applying actor must equal APPROVER actor.  
30. Application fingerprint is independently recomputed.  
31. Operation status must equal receipt target status.  
32. FAILED must carry RECOVERED_NO_GRAPH_EFFECT.  
33. COMMITTED must have a cleared failure_code.  
34. Historical operation identity and fingerprint must match live SQL.  
35. Historical node fingerprint, parent rows and change rows must match immutable SQL.  
36. Historical branch-event fields and cardinality must match SQL.  
37. FAILED historical evidence must prove no graph effect.  
38. COMMITTED historical evidence must prove the expected atomic graph effect.  
39. Independently reconstructed current DAG and canonical root lineage must validate.  
40. Report is canonical, fingerprinted and strictly read-only.  
41. AL-186.65 rejects a new evaluation event after APPLIED while holding the decision row lock.  
42. Duplicate SUPPORT attestations for one role prevent quorum and guarded application.

All scenarios remain NOT_STARTED until manually executed.

## 8. Maturity and limitations

AL-186.67 is L1 implementation draft. Static source/documentation review only. PHP lint/runtime, MySQL integration, read-only privilege tests, mutation fixtures, malformed-ledger fixtures, later-branch-advance scenarios, concurrency snapshots, report portability, manual EXP-118 scenarios, GitHub Actions and CI have not run. No migration is required or executed.
