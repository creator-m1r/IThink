# EXP-660 — Recovery Source Domain Coverage Auditor

**Status:** implementation and test fixture published; runtime validation not executed.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

AL-660 adds an inventory-domain to reader-route coverage audit. The caller must explicitly map domain names to exact AL-659 prefixes. The auditor distinguishes missing declarations from declarations whose routes are not installed, maps each observed node by longest prefix, and rejects duplicate IDs and ambiguous prefix ownership.

The test fixture contains fifteen assertions. Its reader throws if invoked, proving by construction that this coverage audit does not read source objects. Reports keep object availability, integrity, historical completeness, durability and recovery readiness explicitly unverified/not established.

PHP lint/tests and GitHub Actions were not run.
