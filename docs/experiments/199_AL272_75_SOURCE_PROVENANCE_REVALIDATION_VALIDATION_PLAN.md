# EXP-199 — AL-272-75 Source Provenance Revalidation Validation Plan

**Status:** NOT_STARTED. All scenarios require execution; authored scenario definitions are not PASS evidence.

## 1. Execution rules

- Run only after PHP lint and local runtime preflight.
- Do not invoke GitHub Actions/CI during intermediate development.
- Preserve exact repository commit, PHP version, PDO drivers, command and exit code.
- Every owner result is an explicit fixture or a registered adapter response.
- No scenario may treat an unavailable current-head field as current.
- No scenario may infer revocation from not-found alone.
- Record per-source result, aggregate result, persisted assessment ObjectRef and hash.

## 2. Scenario inventory

### Request, identity and manifest pinning

- **EXP199-001 — Valid exact manifest ObjectRef.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-002 — Wrong owner for manifest.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-003 — Wrong manifest object type.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-004 — Missing manifest stable ID.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-005 — Zero manifest revision.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-006 — String revision instead of integer.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-007 — Extra ObjectRef field.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-008 — Unknown request field.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-009 — Missing assessment ID.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-010 — Duplicate assessment ID.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-011 — Invalid UTF-8 actor ID.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-012 — Empty namespace.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-013 — Invalid timestamp shape.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-014 — Impossible calendar timestamp.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-015 — Manifest owner adapter unavailable.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-016 — Manifest exact revision absent.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-017 — Manifest record type mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-018 — Manifest stable ID mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-019 — Manifest revision mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-020 — Manifest canonical hash mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.

### Manifest and receipt integrity

- **EXP199-021 — Manifest schema version unsupported.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-022 — Unknown manifest field.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-023 — Missing dossier reference.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-024 — Malformed dossier reference.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-025 — Malformed batch reference.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-026 — Batch digest malformed.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-027 — Dossier hash malformed.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-028 — Consistency model mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-029 — Receipt service ID mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-030 — Receipt status not accepted.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-031 — Receipt digest mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-032 — Receipt batch digest mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-033 — Receipt bindings differ from manifest inputs.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-034 — Receipt diagnostics nonempty.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-035 — Receipt missing binding list.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-036 — Binding has unknown field.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-037 — Binding missing ObjectRef.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-038 — Binding owner ID empty.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-039 — Binding revision zero.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-040 — Binding object key mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.

### Binding uniqueness and budgets

- **EXP199-041 — Duplicate ObjectRef binding.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-042 — Duplicate request ID.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-043 — Duplicate node ID.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-044 — Duplicate input ID.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-045 — Duplicate source hash format.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-046 — Binding count exactly at limit.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-047 — Binding count above limit.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-048 — Manifest bytes exactly at limit.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-049 — Manifest bytes above limit.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-050 — Optional unresolved IDs preserved.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-051 — Optional unused IDs preserved.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-052 — Empty required input list rejected.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-053 — Invalid UTF-8 source identity.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-054 — Oversized owner identifier.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-055 — Canonical serialization failure.** Oracle: explicit deterministic status and no mutation outside the assessment record.

### Exact owner resolution

- **EXP199-056 — Exact pinned revision resolves.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-057 — Pinned revision not found.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-058 — Owner adapter not registered.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-059 — Owner unavailable.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-060 — Owner throws exception.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-061 — Adapter contract violation.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-062 — Returned owner mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-063 — Returned ObjectRef mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-064 — Returned revision mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-065 — Returned object type mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-066 — Owner stored content hash corrupt.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-067 — Owner returns different valid content hash.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-068 — Owner metadata missing.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-069 — Owner metadata malformed.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-070 — Owner resolution invoked once per unique ObjectRef.** Oracle: explicit deterministic status and no mutation outside the assessment record.

### Current-head and lifecycle semantics

- **EXP199-071 — Current head equals pinned revision.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-072 — Current head greater than pinned revision.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-073 — Current head lower than pinned revision.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-074 — Current head omitted.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-075 — Current head zero.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-076 — Current head numeric string.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-077 — Lifecycle active.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-078 — Lifecycle candidate.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-079 — Lifecycle archived.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-080 — Lifecycle revoked.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-081 — Lifecycle withdrawn.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-082 — Lifecycle retracted.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-083 — Lifecycle deleted.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-084 — Lifecycle invalidated.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-085 — Lifecycle access revoked.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-086 — Lifecycle access withdrawn.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-087 — Lifecycle restricted access.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-088 — Unknown lifecycle preserved without inference.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-089 — Revocation takes precedence over current head.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-090 — Hash mismatch takes precedence over lifecycle.** Oracle: explicit deterministic status and no mutation outside the assessment record.

### Aggregate assessment

- **EXP199-091 — All sources current.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-092 — All sources intact with unknown head.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-093 — Mixed current and superseded.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-094 — One source revoked.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-095 — One source access revoked.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-096 — One source hash mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-097 — One owner unavailable.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-098 — One adapter missing.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-099 — One pinned revision unavailable.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-100 — Owner revision regression.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-101 — Integrity failure aggregate precedence.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-102 — Revocation aggregate precedence.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-103 — Access revocation aggregate precedence.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-104 — Incomplete aggregate precedence.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-105 — Per-source statuses retained.** Oracle: explicit deterministic status and no mutation outside the assessment record.

### Assessment persistence and history

- **EXP199-106 — New assessment record created.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-107 — Assessment record lifecycle candidate.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-108 — Assessment content has exact manifest ref.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-109 — Assessment pins manifest hash.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-110 — Assessment pins dossier hash.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-111 — Assessment pins batch digest.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-112 — Assessment pins receipt digest.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-113 — Assessment record has audit event.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-114 — Exact revision one read-back.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-115 — Assessment read-back hash mismatch.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-116 — Duplicate identical assessment is idempotent.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-117 — Duplicate ID with changed content conflicts.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-118 — Separate assessment uses a new ID.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-119 — Earlier assessment remains immutable.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-120 — DID content unchanged.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-121 — Manifest content unchanged.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-122 — No external source payload persisted.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-123 — No source record is created.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-124 — No new relation is required.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-125 — No new SQL table is created.** Oracle: explicit deterministic status and no mutation outside the assessment record.

### Failures, recovery and epistemic boundaries

- **EXP199-126 — Persistence rejection before commit.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-127 — Commit outcome uncertain.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-128 — Exact reread recovery instruction.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-129 — No automatic source retry.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-130 — No latest-revision substitution.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-131 — No automatic DID invalidation.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-132 — No scientific validation claim.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-133 — No canonical promotion.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-134 — No execution authorization.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-135 — No global cross-owner atomicity claim.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-136 — Hash match is not scientific truth.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-137 — Not-found is not automatically revocation.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-138 — Unknown current head is not current.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-139 — Owner metadata is an explicit adapter assertion.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-140 — Deterministic source ordering.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-141 — Deterministic status-count ordering.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-142 — Assessment timestamp supplied by caller.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-143 — No hidden current-time dependency.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-144 — No network outside adapter.** Oracle: explicit deterministic status and no mutation outside the assessment record.
- **EXP199-145 — No LLM or autonomous mutation.** Oracle: explicit deterministic status and no mutation outside the assessment record.

## 3. Execution report template

For each scenario capture scenario ID, fixture/adapter revision, commit SHA, PHP version, PDO driver, command, exit code, expected and actual per-source status, aggregate status, assessment record ID/version/hash, baseline and final Memory Core row counts, whether external payload was persisted (must be no), DID/manifest hashes before and after (must remain unchanged), and reviewer timestamp.

A scenario is PASS only after its oracle is observed from execution. Static inspection, authored assertions, or CI configuration are not execution evidence.
