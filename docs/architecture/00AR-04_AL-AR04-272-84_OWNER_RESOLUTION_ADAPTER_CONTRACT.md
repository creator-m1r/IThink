# AL-AR04-272-84 — Owner Resolution Adapter Contract

**Version:** 1.0.0  
**Status:** IMPLEMENTATION AUTHORED; PHP lint/tests NOT_RUN; CI NOT_INVOKED.  
**Depends on:** AL-272-76, AL-272-83.  
**Invariant:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Purpose

AL-272-84 formalizes the trust boundary between IThink's deterministic exact-revision resolver and owner-specific storage adapters.

Implementation:
- \`AGI_php/src/Analysis/ExactObjectRevisionReader.php\` — strengthened interface contract;
- \`AGI_php/src/Analysis/OwnerResolutionAdapterRegistry.php\` — allow-listed registry and response verifier;
- \`AGI_php/tests/al272_84_owner_resolution_adapter_registry.php\` — focused test harness.

The registry implements the existing \`ExactObjectRevisionReader\` interface, so it composes with the existing \`ExactDependentDossierResolver\`. No second resolver protocol, SQL table, migration or knowledge registry is introduced.

## 2. Research basis and design consequences

### W3C DID Core 1.1

DID Core distinguishes verification relationships and their purposes. A verification method suitable for one relationship cannot automatically be reused for another. Therefore IThink must not collapse transport authentication, owner identity, authorization to make a claim, and scientific validity into one status.

Source: https://www.w3.org/TR/did/

### OWASP SSRF Prevention Cheat Sheet

OWASP recommends strict destination allow-lists, exact host matching, validating resolved IPv4 and IPv6 destinations, defending against DNS rebinding, and binding the validated address to the actual connection. It also warns against accepting arbitrary complete URLs and carrying untrusted URL components across service boundaries.

Source: https://cheatsheetseries.owasp.org/cheatsheets/Server_Side_Request_Forgery_Prevention_Cheat_Sheet.html

### HTTP semantics and redirects

Redirect targets are new destinations, not harmless continuation of the original request. AL-272-84's network adapter contract therefore disables redirects by default. If a future protocol requires redirection, it must be a separately reviewed policy that revalidates every hop; the current contract does not permit it.

Source: https://www.rfc-editor.org/rfc/rfc9110.html

## 3. Exact ObjectRef is the only request locator

The reader receives exactly four fields:
- \`owner_id\`;
- \`object_type\`;
- \`stable_id\`;
- \`revision_id\`.

Validation requires:
- no extra or missing keys;
- owner ID in a bounded canonical identifier grammar;
- non-empty bounded object type and stable ID;
- integer revision greater than zero.

The request does not accept a URL, hostname, IP address, port, path, redirect target, credential, query string, or latest selector. Owner-to-adapter mapping is supplied by trusted application configuration. A knowledge payload cannot register or replace an adapter.

Unknown owners return \`OWNER_ADAPTER_NOT_REGISTERED\`; the registry does not discover endpoints, query DNS, or try a default adapter.

## 4. Adapter interface

The existing \`ExactObjectRevisionReader::readExact(array $objectRef): array\` remains the single adapter operation.

A successful adapter response must contain exactly:
- \`status = EXACT_REVISION_READ\`;
- \`record_id\`;
- \`record_type\`;
- \`version_no\`;
- \`content_hash\`;
- \`content\`.

No extra fields are accepted. In particular, adapters cannot smuggle an alternate URL, redirect target, owner assertion, arbitrary instruction, or transport payload into the trusted response envelope.

Failure responses are reduced to a fixed allow-list of status codes. Unknown remote status text is replaced by \`OWNER_ADAPTER_RESPONSE_INVALID\`. Exception messages and response bodies are not copied into diagnostics.

## 5. Registry verification algorithm

For each request:

1. Validate the exact four-field ObjectRef.
2. Select only the adapter registered under the exact \`owner_id\`.
3. Call that adapter's \`readExact\` with the unchanged ObjectRef.
4. Convert thrown exceptions to a bounded failure result without exposing exception messages.
5. Require the exact success status and exact six-field response envelope.
6. Compare returned record ID, type and revision to the requested stable ID, object type and revision.
7. Require object-shaped content and a lowercase 64-character SHA-256 digest.
8. Canonically encode the returned content using Memory Core's canonical encoder.
9. Reject canonical content exceeding 8 MiB.
10. Recompute SHA-256 and compare it to the adapter-reported digest.
11. Return the exact revision and an explicit adapter-boundary declaration.

The registry does not accept a response for a different revision even if the returned content hash happens to match. It does not call the resolver again with a newer revision.

The consuming \`ExactDependentDossierResolver\` independently checks the returned identity and compares the canonical content hash with the hash pinned in the DID manifest. This is intentional defense in depth, not duplicate knowledge storage.

## 6. Network adapter security requirements

The interface contract requires every network-backed implementation to:

- map owner IDs to endpoints from trusted configuration;
- never derive a destination URL from ObjectRef or fetched content;
- enforce exact host allow-lists (no substring or suffix matching);
- validate IPv4 and IPv6 DNS answers;
- reject loopback, private, link-local, multicast, reserved and metadata-service destinations unless an explicitly reviewed internal-owner policy requires a specific internal range;
- bind the validated destination IP to the actual connection to prevent DNS rebinding / time-of-check-to-time-of-use changes;
- preserve hostname verification, TLS SNI and certificate validation when connecting to a pinned IP;
- disable redirects and reject any 3xx response as a non-success outcome;
- enforce connect, TLS handshake, first-byte and total request deadlines;
- enforce streaming response byte limits before buffering;
- send only required read-only credentials, scoped to the configured owner, and never forward ambient cookies or credentials;
- use read-only methods and never mutate remote owner state;
- reapply destination policy on retries and fallback connections;
- return bounded status codes, not arbitrary remote body text.

The registry's 8 MiB limit is a post-return canonical-content check. It is not a substitute for an adapter's streaming limit: a network adapter must stop reading once its own configured byte limit is exceeded.

PHP cannot safely interrupt arbitrary synchronous adapter code. The registry therefore does not claim to enforce timeouts or cancellation. These controls belong inside the network transport adapter and must be tested there.

## 7. Security and epistemic statuses remain separate

The registry can establish only that:
- a configured adapter was selected;
- the adapter returned an envelope for the requested exact identity;
- the returned content is within the registry's post-return size limit;
- the reported digest matches canonical content.

It does not establish:
- that the endpoint is the genuine legal owner;
- that a TLS certificate or DID proof authorizes a particular scientific assertion;
- that a signature is valid or not revoked;
- that the owner is authorized to speak for another party;
- that the content is scientifically valid or true.

The output explicitly reports \`owner_authenticity = NOT_VERIFIED_BY_REGISTRY\` and \`scientific_validation = NOT_PERFORMED\`.

Cryptographic proof verification is a separate future stage. It must bind the proof to an explicit verification relationship and purpose; successful authentication must not be interpreted as scientific claim authorization.

## 8. Failure vocabulary

The registry emits bounded failure codes including:
- \`OWNER_ADAPTER_NOT_REGISTERED\`;
- \`OWNER_ADAPTER_EXCEPTION\`;
- \`OWNER_ADAPTER_RESPONSE_INVALID\`;
- \`OWNER_ADAPTER_RESPONSE_SCHEMA_INVALID\`;
- \`OWNER_ADAPTER_EXACT_IDENTITY_MISMATCH\`;
- \`OWNER_ADAPTER_CONTENT_ENVELOPE_INVALID\`;
- \`OWNER_ADAPTER_CONTENT_CANONICALIZATION_FAILED\`;
- \`OWNER_ADAPTER_RESPONSE_BUDGET_EXCEEDED\`;
- \`OWNER_ADAPTER_CONTENT_HASH_MISMATCH\`.

Known adapter failure statuses may be propagated from a fixed allow-list. Arbitrary remote text is never propagated as a trusted diagnostic code.

## 9. Explicit non-goals

AL-272-84 does not implement:
- HTTP clients, DNS resolution or socket operations;
- automatic retry scheduling or backoff;
- owner endpoint discovery;
- credential provisioning or storage;
- DID signature / proof verification;
- remote owner authorization;
- scientific assessment or evidence weighting;
- automatic persistence of fetched remote content;
- approval, dispatch, execution authorization or canonical promotion.

These are deliberately separate responsibilities. A future network transport implementation must be introduced as a separately reviewed adapter and must satisfy the contract above.

## 10. Validation status

- Focused harness: \`AGI_php/tests/al272_84_owner_resolution_adapter_registry.php\`.
- Authored assertions: 24 (NOT_RUN).
- EXP-208: 24 scenarios (NOT_STARTED).
- PHP lint/runtime tests: NOT_RUN.
- GitHub Actions / CI: NOT_INVOKED.

An authored test assertion is not evidence of runtime execution.
