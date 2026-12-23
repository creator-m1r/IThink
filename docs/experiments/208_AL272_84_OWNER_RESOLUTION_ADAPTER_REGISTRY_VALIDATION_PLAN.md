# EXP-208 — AL-272-84 Owner Resolution Adapter Registry Validation

**Status:** NOT_STARTED  
**Runtime execution:** NOT_RUN  
**CI:** NOT_INVOKED  
**Planned scenarios:** 24  
**Rule:** authored scenarios are not execution evidence.

- EXP208-001 — A registered owner adapter receives the exact four-field ObjectRef.
- EXP208-002 — A successful response preserves the requested stable ID.
- EXP208-003 — A successful response preserves the requested object type.
- EXP208-004 — A successful response preserves the exact historical revision.
- EXP208-005 — The registry independently canonicalizes and hashes returned content.
- EXP208-006 — The registry explicitly forbids latest-revision fallback.
- EXP208-007 — The registry does not claim owner authenticity.
- EXP208-008 — The registry does not perform scientific validation.
- EXP208-009 — An unregistered owner does not trigger endpoint discovery or default fallback.
- EXP208-010 — ObjectRef rejects arbitrary endpoint and locator fields.
- EXP208-011 — Revision zero or a latest-like selector is rejected.
- EXP208-012 — A response for another revision is rejected.
- EXP208-013 — A response with a mismatching content hash is rejected.
- EXP208-014 — An unrecognized response field is rejected.
- EXP208-015 — An adapter exception becomes a bounded failure diagnostic.
- EXP208-016 — Exception messages are not leaked into the audit payload.
- EXP208-017 — A partial success envelope is rejected.
- EXP208-018 — Repeated pinned hash cannot hide substituted response content.
- EXP208-019 — Existing ExactDependentDossierResolver composes through the registry.
- EXP208-020 — Composition preserves the no-revision-substitution invariant.
- EXP208-021 — Composition does not validate scientific truth.
- EXP208-022 — Registry owner IDs must use bounded canonical identifiers.
- EXP208-023 — Recursive registry nesting is rejected.
- EXP208-024 — Arbitrary remote status strings are normalized to a safe failure code.

## Required network-adapter conformance tests before deployment

These are adapter-level obligations and are not implemented or claimed by the registry harness:
- deny redirects, including cross-origin and same-origin redirects;
- validate DNS A and AAAA answers and bind the actual connection to validated IPs;
- deny loopback/private/link-local/multicast/reserved/metadata IPs unless explicitly authorized by owner policy;
- preserve TLS hostname verification and SNI;
- enforce connect, handshake, first-byte and total deadlines;
- enforce response byte limits during streaming;
- ensure retries and fallback connections reapply destination policy;
- ensure only read-only requests are issued and no ambient credentials are forwarded.

## Execution record

No scenario has been executed by this plan. Record exact commit, PHP version, command, output, environment and reviewer approval only after a real run.
