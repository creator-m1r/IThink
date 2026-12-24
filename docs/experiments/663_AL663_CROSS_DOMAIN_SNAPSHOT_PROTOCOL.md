# EXP-663 — Cross-Domain Snapshot Protocol

**Status:** implementation and deterministic fake-participant tests published; runtime validation not executed.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

AL-663 introduces an opt-in participant contract and a coordinator with prepare-all, read-all, verify-all, release-all phases. The coordinator never reads a partial domain set if a required participant is absent or fails to acquire its fence. It releases every acquired token even after read/verification failures.

A domain-level version fence is not described as a global atomic snapshot. A global claim requires all six participants to declare `GLOBAL_ATOMIC_SNAPSHOT`, share the same non-empty global snapshot identifier, return complete valid receipts, and pass post-read verification.

Existing legacy providers are not silently upgraded: their current interface has no opaque snapshot token or fence verification. Twenty assertions are authored against deterministic fake participants. PHP lint/runtime tests and GitHub Actions were not run.
