# AL-AR04-272-98 — Recovery Manifest Immutable Registration

**Status:** APPEND_ONLY_REGISTRATION_AND_EXACT_RESOLUTION_IMPLEMENTED  
**Runtime:** NOT_RUN — local PHP has PDO and Sodium but no PDO SQLite extension  
**CI:** NOT_INVOKED  
**Depends on:** AL-272-96 manifest contract; AL-272-97 provenance verifier; AL-182 append-only event ledger.

## 1. Objective

Persist the complete sealed recovery manifest in the AL-182 event history before any operation execution. The registration event is a durable declaration of the operation's exact intent and evidence references. It is not an execution command, an authorization grant, or a release decision.

## 2. Event contract

AL-182 accepts the new event type RECOVERY_MANIFEST_REGISTERED.

The event payload contains:
- registration schema ID/version;
- contract ID, contract SHA-256, and operation ID;
- the complete AL-272-96 contract, not a mutable pointer or "latest" alias;
- a provenance summary returned by AL-272-97;
- explicit execution_authorized=false;
- explicit automatic_replay=FORBIDDEN;
- explicit release_authority=NONE.

The deterministic AL-182 event ID is RECOVERY-MANIFEST- followed by the 32-character contract ID. AL-182's global unique event ID constraint prevents a second registration event with the same contract ID in this database.

The full contract is embedded in the event JSON. Its canonical hash is independently recalculated when resolving it. The AL-182 event hash additionally commits to the complete payload and previous ledger head.

## 3. Registration API

RecoveryReceiptManifestRegistry::register(PDO $pdo, string $databaseIdentity, array $contract, string $pinnedTrustAnchorPublicKeyBase64, string $actorId, string $reason, string $registeredAt): array

Sequence:
1. Reject non-SQLite, active transaction, invalid actor/reason/timestamp, or a connection that is already query-only.
2. Validate the complete AL-272-96 contract.
3. Run AL-272-97 provenance verification against the exact origin revision and AL-257 decision event.
4. Require the exact expected provenance status and matching contract identity/hash; require execution authorization to remain false.
5. Restore the dedicated connection from query-only to writable only after AL-272-97 has committed its read transaction.
6. Verify the current AL-182 local hash chain and obtain its exact head hash.
7. Search all registration events in the SQLite database. A contract ID or operation ID already bound to another contract is rejected.
8. Append RECOVERY_MANIFEST_REGISTERED through AL-182's existing compare-and-swap append API.
9. Return the new event identity/hash and explicit non-authorization fields.

If two registrars race, AL-182 head compare-and-swap permits at most one append against a given head. The loser receives a fail-closed append error; retrying the same exact contract resolves to the already-registered event.

Idempotent registration is permitted only when contract ID, operation ID, deterministic event ID, full canonical contract content, and contract hash all match the existing registration. Reusing an operation ID with a different contract is rejected.

## 4. Executor resolution API

RecoveryReceiptManifestRegistry::assertRegistered(PDO $pdo, string $ledgerId, string $contractId, string $expectedContractHash, string $expectedOperationId): array

Before an executor may consume the manifest, it must resolve:
- the complete AL-182 chain integrity;
- exactly one registration event for the contract ID in the specified ledger;
- the deterministic event ID;
- registration schema/version;
- exact contract hash and operation ID;
- the embedded full contract;
- the embedded contract's own AL-272-96 canonical hash/schema;
- exact ledger binding between contract approval ledger and registration stream.

The resolver returns the embedded contract from the immutable registration event. It does not rebuild a contract from current database state, search for a latest contract, or accept a caller-substituted body.

## 5. Immutability and uniqueness boundaries

- AL-182 event rows already have database triggers forbidding UPDATE and DELETE.
- The full contract is stored in the event payload, not a separately mutable manifest row.
- Contract IDs become database-wide unique through deterministic event IDs and AL-182's unique event ID constraint.
- Operation IDs are checked across all RECOVERY_MANIFEST_REGISTERED events in the same SQLite database.
- The AL-182 head remains a mutable compare-and-swap index; the event history is append-only.
- This is local database immutability. It does not protect against a privileged administrator replacing the database, triggers, ledger history, and head together.
- Independent signed checkpoints, protected backups, access control, and external replication remain separate requirements.

## 6. Time and provenance limits

registeredAt is supplied by the caller and recorded as both occurred_at and recorded_at. Syntax is checked by AL-182; trusted-time authenticity is not established. The contract's original created_at remains inside the sealed contract and is not substituted with registration time.

AL-272-97 currently leaves certificate revocation UNKNOWN_NOT_CHECKED, trusted time unauthenticated, and full AL-255/AL-256 source-bundle re-execution pending. Registration persists these explicit provenance limitations. It does not promote them to verified facts.

## 7. Safety invariants

Registration and resolution always return:
- execution_authorized=false;
- automatic_replay=FORBIDDEN;
- release_authority=NONE.

Registration does not call a transaction writer, mutate Memory Core records, create a Receipt, or start an operation. The future executor must require the exact resolved contract ID/hash and separately enforce all approval, revocation, scope, environment, and human-authorization gates.

## 8. Test and files

- AGI_php/src/ExperimentEventLedger.php — allow RECOVERY_MANIFEST_REGISTERED in the canonical event type set.
- AGI_php/src/Memory/RecoveryReceiptManifestRegistry.php — provenance-gated append-only registration and exact resolution.
- AGI_php/tests/al272_98_recovery_manifest_immutable_registration.php — synthetic signed provenance fixture, registration, exact resolution, idempotency, duplicate operation rejection, wrong-hash rejection, and prior provenance tamper cases.
- docs/experiments/222_AL272_98_RECOVERY_MANIFEST_IMMUTABLE_REGISTRATION.md

The test is authored but not executed. Local PHP 8.4.24 has PDO and Sodium; pdo_sqlite is absent, so the SQLite-backed test cannot run here. CI was not invoked.

## 9. Next required stage

AL-272-99 must bind the operation transaction writer to the exact registered contract hash:
1. require assertRegistered() output, not raw caller-provided manifest;
2. validate the full provenance result and current authorization gates;
3. derive all participant writes and expected events from the registered contract;
4. reject any changed participant, version, event payload, Receipt identity, or hash;
5. embed contract ID/hash and registration event ID/hash in Receipt content before calculating Receipt content hash;
6. update AL-272-94 reconciliation to verify this Receipt binding;
7. add crash tests proving that the exact pre-registered intent survives failure and recovery.
