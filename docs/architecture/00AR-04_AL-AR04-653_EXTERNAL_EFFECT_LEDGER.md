# AL-AR04-653 — Append-only External Effect Evidence Ledger

**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.  
**Domain:** `external_effect_ledger`.  
**Purpose:** record evidence about attempted, acknowledged, observed, disputed or compensated external effects. This subsystem never dispatches external actions.

## Record semantics

`ExternalEffectRecord` preserves:
- stable effect ID and idempotency key;
- action name, target reference and request digest;
- initiating actor;
- dispatch status, observed outcome status and verification status as separate fields;
- verification evidence references and external receipt reference;
- uncertainty, occurrence time and optional compensated-effect identity.

Dispatch status does not establish outcome. An acknowledgement is not independent verification. A reported effect is not the same as an observed effect. Independent verification requires at least one evidence reference and a receipt reference. An observed outcome requires evidence. A compensation outcome must identify the effect it compensates.

## Persistence and append algorithm

`ExternalEffectLedger` uses the existing SQLite-backed `MemoryRepository` and stores each entry as record type `external_effect_record` in `unified_memory`. Memory Core's immutable version history and content hashes are reused.

The record ID is deterministically derived from SHA-256(idempotency_key). Therefore the same idempotency key maps to one record identity:
1. Validate all required identifiers and status vocabularies.
2. Validate evidence reference list shape and status-dependent evidence requirements.
3. Derive deterministic record ID from the idempotency key.
4. If the record exists, compare canonical content hashes. Identical content returns ALREADY_RECORDED without a write; changed content is rejected as an idempotency conflict.
5. Otherwise append exactly version 1 using MemoryRepository.storeRecord. The ledger exposes no revise or delete operation.

The deterministic identity makes duplicate attempts converge on the same Memory Core record ID. A simultaneous race can still produce a repository duplicate-ID exception; the caller must read back and compare the existing record rather than treating an exception as success.

## Inventory provider

The provider enumerates exact immutable versions by record type and namespace, loads each exact version and verifies its canonical content hash. It reports per-status counts and a digest-bound receipt. A bounded or non-atomic read is not presented as an atomic distributed snapshot.

`coverage_complete` is always false: a ledger can enumerate its recorded entries but cannot prove that every external side effect in the world was captured. Historical gaps, uninstrumented actions and records outside this ledger remain possible.

## Safety boundary

- No HTTP, shell, browser, device, filesystem or other external action is dispatched.
- No retry, replay, compensation or rollback is executed.
- Compensation is an evidence record linked to a prior effect, not an inverse action.
- Evidence is stored as references/digests, not as proof inferred from fluent text.
- The provider is read-only.
- External action authorization remains outside this ledger and must be enforced by the responsible executor.

## Gateway integration

`UnifiedMemoryGateway` accepts an optional seventh constructor dependency `?ExternalEffectLedger`. Existing constructor calls remain compatible. The provider is registered only when the ledger is explicitly injected.

## Validation

The standalone test contains 25 assertions for append, deterministic idempotency, conflict rejection, hash-preserving enumeration, evidence requirements, status separation, read-only provider behavior and coordinator registration.

Local commands (not executed):
- php -l src/Memory/ExternalEffectRecord.php
- php -l src/Memory/ExternalEffectLedger.php
- php -l src/Memory/ExternalEffectLedgerInventoryProvider.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al653_external_effect_ledger.php
- php tests/al653_external_effect_ledger.php

No GitHub Actions workflow is invoked.
