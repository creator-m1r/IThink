# EXP-653 — External Effect Evidence Ledger

**Status:** implementation and standalone test authored; runtime validation not executed.  
**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.

1. Added immutable effect evidence DTO.
2. Added append-only SQLite-backed ledger over Memory Core.
3. Stable record identity derived from idempotency key.
4. Identical idempotent replay returns existing receipt without mutation.
5. Changed payload under same key is rejected.
6. Dispatch status remains separate from observed outcome.
7. Verification status remains separate from source acknowledgement.
8. Independent verification requires evidence references and external receipt.
9. Observed outcomes require evidence references.
10. Compensation outcomes require explicit compensated-effect identity.
11. Append creates only version one; no revise/delete API exists.
12. Provider enumerates exact versions and verifies canonical content hashes.
13. Provider reports dispatch/outcome/verification status counts.
14. Provider coverage remains false because ledger completeness does not prove external-world capture completeness.
15. Inventory read does not dispatch, retry, replay or compensate.
16. Gateway injection is optional and backward-compatible.
17. Coordinator registers external_effect_ledger when explicitly injected.
18. 25 standalone assertions authored.
19. No GitHub Actions workflow invoked.

Local commands (not executed):
- php -l src/Memory/ExternalEffectRecord.php
- php -l src/Memory/ExternalEffectLedger.php
- php -l src/Memory/ExternalEffectLedgerInventoryProvider.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al653_external_effect_ledger.php
- php tests/al653_external_effect_ledger.php
