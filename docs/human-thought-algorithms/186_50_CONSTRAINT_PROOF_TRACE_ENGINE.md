# AL-186.50 — Constraint Proof Trace Engine

**Status:** implementation draft; static review only.  
**Parent:** AL-186.49 / PR #40.  
**Component:** AGI_php/src/ConstraintProofTraceEngine.php.  
**EXP-118:** T18650-01–T18650-40, global scenario numbers 1775–1814.

## 1. Purpose

Create a portable audit record for a condition evaluation or bounded finite-domain search. Record expression-node evaluations, concrete assignments, results, sequence numbers and a SHA-256 hash chain. A verifier checks the chain and independently recomputes recorded assignment results.

The trace is not a digital signature, trusted timestamp, proof of producer identity, or general theorem-prover certificate.

## 2. Operations

- createTrace(expression, context): evaluates one context and records recursive node events.
- createSolveTrace(expression, domains, maxAssignments): enumerates declared finite domains and records node events plus one assignment-result event per tested assignment.
- verifyTrace(trace): checks structure, sequence, previous-hash links, event hashes, final hash and replays assignment results against the embedded expression.

## 3. Event model

Each event contains a monotonically increasing sequence, event type, operation-specific data, previous event hash and event hash. The first event references a fixed versioned genesis marker. Event hashes use SHA-256 over deterministic JSON serialization with recursively sorted object keys; list order remains significant. The final hash is the final event hash, or genesis for an empty trace.

Trace ID is a content fingerprint, not authenticated identity.

## 4. Replay

For finite-domain traces, verification selects assignment-result events, reevaluates the embedded expression for each assignment, checks tri-state outcomes, recomputes status, witness, count and proof scope, and compares the recomputed summary. For context traces it reevaluates the expression in the embedded context.

The verifier derives its result; it does not trust a caller-supplied verified flag.

## 5. Result semantics

- VERIFIED: hash chain and supported replay checks passed.
- REJECTED: malformed trace, hash mismatch, event-order mismatch, replay mismatch, or unsupported operation.

VERIFIED means internal consistency under the declared semantics. It does not prove that the producer actually executed the computation, that inputs describe reality, or that a proposition is scientifically true.

## 6. Integrity boundaries

- Original expression, context and domains are embedded as data.
- The trace is append-ordered and hash-linked.
- Verification does not mutate the input trace.
- Event tampering without recomputing the chain is detected.
- An attacker able to rewrite the entire trace can recompute an unkeyed hash chain. Authenticity requires a separately governed signature/trust mechanism.
- Hash chains do not provide trusted time or immutable storage by themselves.

## 7. Limitations

This stage records supported AST evaluation and finite-domain assignment outcomes. It does not include durable archive integration, Ed25519 signatures, remote attestation, a separately deployed verifier, canonical binary format, proof-term calculus, symbolic derivation rules, source-document provenance or a full causal explanation graph. Evaluator alignment with AL-186.49 and cross-version conformance remain future work.

## 8. EXP-118 scenarios T18650-01–T18650-40

01. Context trace for true expression. 02. Context trace for false expression. 03. Context trace preserves UNKNOWN. 04. Nested AND records node events. 05. Nested OR records node events. 06. NOT records child evaluation. 07. Comparison records result. 08. Exists records presence result. 09. Finite solve records each checked assignment. 10. Satisfying assignment is included in summary. 11. Closed-domain exhaustive failure yields bounded UNSATISFIABLE. 12. Open domains yield UNKNOWN. 13. Missing variable domain yields UNKNOWN. 14. Assignment budget exhaustion yields UNKNOWN. 15. Invalid AST yields REJECTED trace. 16. Invalid domain yields REJECTED trace. 17. Event sequence starts at one. 18. Event sequence is strictly increasing. 19. First event uses genesis hash. 20. Each event links to previous hash. 21. Event hash verifies against canonical serialization. 22. Final hash matches last event. 23. Modified event payload is rejected. 24. Modified previous hash is rejected. 25. Modified sequence is rejected. 26. Modified final hash is rejected. 27. Assignment result is independently replayed. 28. Assignment-result tampering is rejected. 29. Summary tampering is rejected. 30. Reordered events are rejected. 31. Empty-event trace uses genesis final hash. 32. Trace input is not mutated. 33. Trace does not claim producer identity. 34. Trace does not claim trusted time. 35. Trace does not claim scientific truth. 36. Trace ID is deterministic for identical package content. 37. Object key order is canonicalized. 38. List order remains significant. 39. Unsupported operation is rejected. 40. Human review remains required for scientific interpretation.

All scenarios remain NOT_STARTED until manually executed.

## 9. Maturity

AL-186.50 is L1 implementation draft. Static source/documentation review only. PHP lint, runtime tests, manual EXP-118 scenarios, GitHub Actions and CI have not run. The trace is not a cryptographic authenticity mechanism and not a general formal proof certificate.
