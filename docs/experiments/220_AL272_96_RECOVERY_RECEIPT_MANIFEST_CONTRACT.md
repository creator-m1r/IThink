# EXP-220 — Recovery Receipt Manifest Contract

**Status:** TEST_MATRIX_AUTHORED  
**Runtime:** NOT_RUN  
**CI:** NOT_INVOKED

## Objective

Verify that a pre-execution intent manifest is strict, immutable by digest, tied to exact origin and human-approval references, and able to verify the exact participant/event evidence later observed by AL-272-95.

## Authored assertions

1. Newly sealed contract validates.
2. Contract ID is retained.
3. Operation ID is retained.
4. Canonical SHA-256 is generated.
5. Schema ID is fixed.
6. Schema version is explicit.
7. Reader projection has exact AL-272-95 top-level keys.
8. Reader projection preserves participant count.
9. Reader projection does not silently alter the existing participant schema.
10. Reader projection preserves expected event descriptors.
11. Receipt binding carries contract ID.
12. Receipt binding carries contract hash.
13. Receipt binding carries exact approval event hash.
14. Receipt binding carries exact origin hash.
15. Snapshot evidence validates against contract.
16. Participant hash verification is independent of observed ordering.
17. Expected event descriptor count is verified.
18. Post-seal mutation is rejected.
19. Human approval reference cannot claim execution authorization.
20. Receipt record cannot also be a participant.
21. Duplicate participant identity is rejected.
22. Duplicate expected event identity is rejected.
23. Noncanonical timestamp offset is rejected.
24. Stored participant hash must equal precommitted hash.
25. Snapshot event manifest must equal sealed event manifest.
26. Recomputed participant content hash must equal precommitted hash.
27. Oversized event manifest is rejected before sealing;\n28. Origin record cannot be the receipt record;\n29. Evidence verification rejects an unidentified or inconsistent snapshot.

## Execution

Command:
php AGI_php/tests/al272_96_recovery_receipt_manifest_contract.php

- Runtime: NOT_RUN
- CI: NOT_INVOKED
- No real AL-257 signer or approval event is consumed by this synthetic test.
- No production Memory Core records are read or changed.

## Pending

- Verify the approval event against the exact AL-182 event ledger.
- Resolve and verify the immutable origin record/version.
- Bind contract hash to pre-execution admission and operation events.
- Embed and reconcile receiptBinding() inside the actual Recovery Receipt content.
- Add full transaction-to-reconciliation integration and file-backed SQLite crash/concurrency tests.

An internally valid contract hash is not an authenticity proof.
