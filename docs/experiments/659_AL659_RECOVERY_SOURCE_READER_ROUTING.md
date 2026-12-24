# EXP-659 — Deterministic Recovery Source Reader Router

**Status:** implementation and standalone test fixture published; runtime validation not executed.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

AL-659 adds a deterministic prefix router implementing the AL-657 read-only reader contract. The router has no default adapter. It selects the longest configured matching prefix and delegates the original node descriptor unchanged to exactly one reader. Unknown namespaces produce `SOURCE_DOMAIN_ADAPTER_NOT_CONFIGURED`.

The test fixture contains thirteen assertions. It exercises overlapping prefixes and verifies that the broader reader is not called when a more specific route matches.

The AL-657 verifier now preserves the new typed unsupported-domain status. It is counted as unverified rather than available. No additional storage domain is claimed as implemented.

PHP lint/tests and GitHub Actions were not run.
