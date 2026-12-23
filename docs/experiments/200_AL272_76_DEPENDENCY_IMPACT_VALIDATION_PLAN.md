# EXP-200 — AL-272-76 Dependency Impact Analysis and Governed Revalidation Routing

**Status:** NOT_STARTED. Scenario definitions are not execution evidence.  
**Target:** AL-AR04-272-76  
**Execution policy:** local deterministic fixtures only; do not invoke GitHub Actions/CI during intermediate development.

## Scenario inventory

### Assessment and manifest identity
- EXP200-001 — Valid exact AL-272-75 assessment reference.
- EXP200-002 — Wrong assessment owner.
- EXP200-003 — Wrong assessment record type.
- EXP200-004 — Missing assessment stable ID.
- EXP200-005 — Zero or string assessment revision.
- EXP200-006 — Assessment canonical hash mismatch.
- EXP200-007 — Assessment manifest reference differs from persisted manifest.
- EXP200-008 — Manifest exact revision missing.
- EXP200-009 — Manifest content hash mismatch.
- EXP200-010 — Manifest receipt digest mismatch.
- EXP200-011 — Manifest input list malformed.
- EXP200-012 — Duplicate exact input ObjectRef.

### Exact dependency discovery
- EXP200-013 — One direct dependency by exact four-field ObjectRef.
- EXP200-014 — Same stable ID but different owner does not match.
- EXP200-015 — Same owner and stable ID but different object type does not match.
- EXP200-016 — Same object identity but different revision does not match.
- EXP200-017 — Matching hash with different ObjectRef does not match.
- EXP200-018 — Floating ObjectRef is rejected.
- EXP200-019 — Multiple manifests depend on the same source revision.
- EXP200-020 — One DID contains multiple changed source inputs.
- EXP200-021 — Historical manifest revision is discovered.
- EXP200-022 — Current manifest head does not hide an older manifest revision.
- EXP200-023 — Duplicate manifest version key is an integrity failure.
- EXP200-024 — Manifest scan ordering is deterministic.
- EXP200-025 — Manifest scan bound is enforced.
- EXP200-026 — Manifest scan truncation reports INCOMPLETE.

### DID integrity and derivation reachability
- EXP200-027 — Exact DID revision is loaded.
- EXP200-028 — DID hash differs from manifest dossier hash.
- EXP200-029 — Changed input binds to exact persisted node ID.
- EXP200-030 — Missing node binding is reported.
- EXP200-031 — Ambiguous node binding is rejected.
- EXP200-032 — One derivation step propagates premise to output.
- EXP200-033 — Multi-step derivation propagates in topological order.
- EXP200-034 — Unaffected sibling branch remains unaffected.
- EXP200-035 — CONTRADICTS edge does not propagate derivation impact.
- EXP200-036 — REVIEWED_BY edge does not propagate derivation impact.
- EXP200-037 — ANALOGOUS_TO edge does not propagate derivation impact.
- EXP200-038 — Derivation cycle is reported.
- EXP200-039 — Multiple changed premises retain all trigger paths.
- EXP200-040 — Multiple paths to one output remain distinguishable.
- EXP200-041 — Step output not in DID node set is an integrity failure.
- EXP200-042 — Invalid topological ordering is detected.

### Transitive DID dependency
- EXP200-043 — Downstream DID references exact upstream DID revision.
- EXP200-044 — Same DID stable ID at another revision is not traversed.
- EXP200-045 — Two-hop DID dependency closure.
- EXP200-046 — Three-hop DID dependency closure.
- EXP200-047 — Inter-DID cycle is detected.
- EXP200-048 — Repeated frontier ObjectRef is expanded once.
- EXP200-049 — Multiple upstream paths remain separately represented.
- EXP200-050 — Downstream manifest revision is preserved.
- EXP200-051 — Missing downstream DID revision is reported.
- EXP200-052 — Downstream DID hash mismatch is reported.
- EXP200-053 — Depth bound yields INCOMPLETE.
- EXP200-054 — Dependency-node bound yields INCOMPLETE.
- EXP200-055 — Partial closure preserves resolved branches and unresolved frontier.

### Source-state classification
- EXP200-056 — SOURCE_CONTENT_HASH_MISMATCH routes integrity review.
- EXP200-057 — SOURCE_REVOKED routes source-status review.
- EXP200-058 — SOURCE_ACCESS_REVOKED preserves access boundary.
- EXP200-059 — PINNED_REVISION_NOT_FOUND does not infer deletion.
- EXP200-060 — OWNER_REVISION_REGRESSION routes owner-contract review.
- EXP200-061 — SOURCE_REVISION_SUPERSEDED routes newer-revision review only.
- EXP200-062 — OWNER_UNAVAILABLE does not invalidate dependent DID.
- EXP200-063 — OWNER_ADAPTER_NOT_REGISTERED remains incomplete.
- EXP200-064 — CURRENT_HEAD_UNKNOWN does not claim currentness.
- EXP200-065 — ALL_PINNED_SOURCES_CURRENT produces no mandatory impact route.
- EXP200-066 — Mixed source findings retain each per-source classification.
- EXP200-067 — Higher aggregate severity does not erase individual findings.

### Canonical owner and review routing
- EXP200-068 — CAUSAL derivation routes to AL-272-38.
- EXP200-069 — STATISTICAL derivation routes to AL-272-40.
- EXP200-070 — DEDUCTIVE derivation routes to AL-272-42.
- EXP200-071 — Other derivation uses its declared validation owner.
- EXP200-072 — Source lifecycle review routes to exact source owner.
- EXP200-073 — Hypothesis lifecycle remains owned by AL-131.
- EXP200-074 — Missing validation owner produces unresolved route.
- EXP200-075 — Conflicting canonical owner declarations fail closed.
- EXP200-076 — Route binds exact affected DID revision.
- EXP200-077 — Route binds exact affected node and derivation step IDs.
- EXP200-078 — Route binds exact triggering assessment and source ObjectRef.
- EXP200-079 — No route is automatically dispatched.
- EXP200-080 — No route implies approval or execution authority.

### Persistence, immutability and idempotency
- EXP200-081 — New candidate impact assessment is persisted.
- EXP200-082 — Existing Memory Core record type is used without migration.
- EXP200-083 — Exact read-back hash is verified.
- EXP200-084 — Identical assessment ID/content is idempotent.
- EXP200-085 — Reused assessment ID with changed content is rejected.
- EXP200-086 — Failed persistence does not mutate DID or manifest.
- EXP200-087 — Assessment stores references and hashes, not source payload.
- EXP200-088 — Assessment stores no copied DID body.
- EXP200-089 — Historical source assessment remains unchanged.
- EXP200-090 — Historical provenance manifest remains unchanged.
- EXP200-091 — Historical DID revision remains unchanged.
- EXP200-092 — No SQL relation side effect is created.
- EXP200-093 — Namespace and actor fields are validated.
- EXP200-094 — Invalid timestamp is rejected.
- EXP200-095 — Unknown request fields are rejected.

### Determinism, resource safety and governance
- EXP200-096 — Same inputs produce identical canonical output.
- EXP200-097 — ObjectRef index ordering is deterministic.
- EXP200-098 — Affected DID ordering is deterministic.
- EXP200-099 — Impact path ordering is deterministic.
- EXP200-100 — Review route ordering is deterministic.
- EXP200-101 — Status counts are sorted.
- EXP200-102 — No hidden wall-clock dependency exists.
- EXP200-103 — No random identifier is generated.
- EXP200-104 — Traversal is iterative and bounded.
- EXP200-105 — Canonical payload byte ceiling is enforced.
- EXP200-106 — Nesting/collection ceiling is enforced.
- EXP200-107 — Invalid UTF-8 is rejected.
- EXP200-108 — Malformed ObjectRef is rejected.
- EXP200-109 — Owner unavailability is preserved as uncertainty.
- EXP200-110 — Partial dependency closure cannot be labelled COMPLETE.
- EXP200-111 — Scientific validation remains NOT_PERFORMED.
- EXP200-112 — Canonical promotion remains NOT_PROMOTED.
- EXP200-113 — Dossier mutation remains NOT_ATTEMPTED.
- EXP200-114 — Execution authorization remains NOT_AUTHORIZED.
- EXP200-115 — No new SQL table or migration is introduced.
- EXP200-116 — No parallel provenance or dependency registry is introduced.
- EXP200-117 — No source content is fetched outside registered owner adapters.
- EXP200-118 — No current/latest revision substitution occurs.
- EXP200-119 — No automatic claim invalidation occurs.
- EXP200-120 — No human/owner approval is fabricated.


### Exact dependent-DID resolution and orchestration addendum
- EXP200-121 — Registered owner reader returns the exact requested DID revision and canonical body hash.
- EXP200-122 — Owner reader returns a different revision; resolver rejects the envelope without fallback.
- EXP200-123 — Exact pinned revision is absent; resolver preserves NOT_FOUND as unresolved.
- EXP200-124 — Owner-reported content hash differs from recomputed canonical body hash.
- EXP200-125 — Manifest-pinned DID hash differs from the exact body's canonical hash.
- EXP200-126 — Owner adapter is not registered; assessment remains incomplete.
- EXP200-127 — Graph closure is complete but one exact DID body cannot be verified; aggregate assessment remains incomplete.
- EXP200-128 — Verified dossier bodies are excluded from aggregate assessment payload; only ObjectRefs, hashes and verification metadata remain.

The addendum extends the planned scenario set from 120 to 128. These scenarios are NOT_STARTED and do not imply that the corresponding PHP tests have executed.

## Execution record template

For each executed scenario preserve:
- repository commit SHA;
- PHP version and enabled PDO drivers;
- exact command and exit code;
- fixture identity and canonical hash;
- expected and actual status;
- persisted assessment ObjectRef and hash, if any;
- diagnostics and unresolved dependency frontier.

All scenarios remain NOT_STARTED until actually executed. PHP lint/tests remain NOT_RUN; GitHub Actions/CI remain NOT_INVOKED.
