# EXP-666 — External Anchor Trust Verification

**Status:** implementation and test fixture published; runtime not executed.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

AL-666 adds an adapter contract for independent anchor retention and an Ed25519 verifier. The detached signature binds the canonical anchor payload digest together with key ID, anchor sequence, and predecessor digest. The caller supplies both the trusted keyring and trusted current head; the verifier does not bootstrap trust from the submitted envelope.

Eighteen deterministic assertions exercise accepted and rejected paths. The test requires PHP sodium; it emits an explicit SKIP if unavailable. No GitHub Actions workflow was run. No concrete storage adapter, key-management service, timestamp authority, or legal identity registry is claimed.
