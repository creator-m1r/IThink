# EXP-284 — AL-371 Memory-to-Workspace Admission & Context Restoration Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-371  
**Research:** 70  
**Scenario count:** 84 (T284-001–T284-084)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate the semantic, identity, temporal, provenance, access and lifecycle integrity of the boundary:
canonical memory retrieval → candidate verification → attention/workspace admission → active representation → compression/demotion/eviction → checkpoint → context restoration.

EXP-284 is read-only. It does not retrieve memories, choose priorities, admit/evict workspace items, create checkpoints, restore state or mutate canonical records.

## 2. Required pinned inputs

1. Exact task/workspace identity, purpose, security scope and revision.
2. AL-023/118/325 retrieval request, cue, candidates, artifacts and policy versions.
3. AL-150 event/episode identity, segmentation, continuity and temporal receipts.
4. AL-218/272-50 memory type, source monitoring, reconstruction and consolidation refs.
5. AL-050/074 canonical memory object, provenance and version refs.
6. AL-058 freshness/revalidation/invalidation verdicts.
7. AL-149/207 event identity, valid-time, ordering and clock semantics.
8. AL-339 contextual retrieval, applicability, ambiguity and reconstruction evidence packet.
9. AL-272-36 admission, deferral, demotion, eviction, protection and attention-policy receipts.
10. AL-272-57 workspace item, integration, compression, checkpoint and restoration receipts.
11. AL-335 version/context compatibility verdicts.
12. AL-130 trace/provenance refs, AL-352 consolidation findings, AL-357 goal/intent continuity refs where applicable.
13. Exact schema, policy, transform, item, workspace and checkpoint versions.
14. Access-control, privacy, protection, resource and non-mutation evidence.

## 3. General pass criteria

A scenario passes only when every required transition is supported by canonical owner receipts; exact item/task/workspace identity and versions are preserved; source and epistemic status remain explicit; temporal and access constraints are satisfied; dependencies, contradictions, exceptions and unresolved questions survive compression and lifecycle transitions; checkpoint and restoration target exact versions; partial/unavailable items remain disclosed; and no canonical state is mutated.

## 4. Scenarios EXP-284

### T284-001 — Retrieved candidate is displayed as direct observation

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: retrieved candidate is displayed as direct observation.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-002 — Reconstructed episode admitted without reconstructed label

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: reconstructed episode admitted without reconstructed label.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-003 — User statement relabelled as external source

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: user statement relabelled as external source.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-004 — Internal inference relabelled as retrieved memory

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: internal inference relabelled as retrieved memory.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-005 — Simulation output admitted as historical event

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: simulation output admitted as historical event.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-006 — Unknown source rendered as known

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: unknown source rendered as known.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-007 — Retrieval score used as truth confidence

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: retrieval score used as truth confidence.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-008 — Candidate ID not bound to canonical memory object

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: candidate id not bound to canonical memory object.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-009 — Canonical memory version changes before admission

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: canonical memory version changes before admission.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-010 — Pointer resolves to latest instead of pinned version

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: pointer resolves to latest instead of pinned version.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-011 — Retrieval artifact omitted from workspace item

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: retrieval artifact omitted from workspace item.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-012 — Source lineage lost in compact pointer

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: source lineage lost in compact pointer.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-013 — Common-origin copies treated as independent memories

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: common-origin copies treated as independent memories.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-014 — Partial retrieval displayed as complete memory

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: partial retrieval displayed as complete memory.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-015 — Truncated retrieval set omitted from active context

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: truncated retrieval set omitted from active context.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-016 — Ambiguous candidates collapsed into one item

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: ambiguous candidates collapsed into one item.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-017 — Two similar episodes merged without identity resolution

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: two similar episodes merged without identity resolution.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-018 — Recurring event class confused with one occurrence

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: recurring event class confused with one occurrence.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-019 — Multi-episode reconstruction stored as one original episode

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: multi-episode reconstruction stored as one original episode.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-020 — Temporal context lost during admission

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: temporal context lost during admission.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-021 — Event time confused with recorded time

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: event time confused with recorded time.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-022 — Partial order rendered as strict sequence

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: partial order rendered as strict sequence.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-023 — Temporal validity expired before task use

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: temporal validity expired before task use.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-024 — Freshness verdict unavailable but item treated as current

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: freshness verdict unavailable but item treated as current.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-025 — Superseded item remains active after invalidation

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: superseded item remains active after invalidation.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-026 — Access permission revoked after retrieval

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: access permission revoked after retrieval.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-027 — Private memory admitted to unrelated task workspace

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: private memory admitted to unrelated task workspace.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-028 — Security domain differs between source and destination

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: security domain differs between source and destination.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-029 — Purpose limitation lost during workspace integration

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: purpose limitation lost during workspace integration.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-030 — Admission occurred without AL-272-36 receipt

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: admission occurred without al-272-36 receipt.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-031 — Admission occurred without AL-272-57 receipt

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: admission occurred without al-272-57 receipt.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-032 — Deferred candidate rendered as active

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: deferred candidate rendered as active.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-033 — Rejected candidate silently retained in workspace

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: rejected candidate silently retained in workspace.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-034 — Suppressed candidate omitted from audit accounting

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: suppressed candidate omitted from audit accounting.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-035 — Priority dimensions collapsed into one unexplained scalar

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: priority dimensions collapsed into one unexplained scalar.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-036 — Safety-protected item demoted under capacity pressure

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: safety-protected item demoted under capacity pressure.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-037 — Mandatory constraint evicted without owner transition

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: mandatory constraint evicted without owner transition.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-038 — Unresolved question dropped during compression

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: unresolved question dropped during compression.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-039 — Counterexample removed from compressed summary

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: counterexample removed from compressed summary.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-040 — Uncertainty interval removed from compressed item

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: uncertainty interval removed from compressed item.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-041 — Qualifier or exception omitted from summary

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: qualifier or exception omitted from summary.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-042 — Unit or coordinate frame lost during compression

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: unit or coordinate frame lost during compression.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-043 — Compression transform version missing

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: compression transform version missing.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-044 — Compressed item has no link to original payload

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: compressed item has no link to original payload.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-045 — Workspace item changes while source version unchanged

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: workspace item changes while source version unchanged.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-046 — Canonical source changes but workspace binding not invalidated

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: canonical source changes but workspace binding not invalidated.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-047 — Parent dependency missing from restored item

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: parent dependency missing from restored item.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-048 — Child relation lost after workspace integration

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: child relation lost after workspace integration.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-049 — Contradictory candidate overwritten by preferred candidate

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: contradictory candidate overwritten by preferred candidate.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-050 — Unresolved conflict hidden by display layer

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: unresolved conflict hidden by display layer.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-051 — Deferred item has no review condition

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: deferred item has no review condition.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-052 — Deferred item cannot be recovered after task switch

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: deferred item cannot be recovered after task switch.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-053 — Evicted item confused with deleted canonical memory

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: evicted item confused with deleted canonical memory.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-054 — Demotion represented as deletion

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: demotion represented as deletion.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-055 — Eviction occurs but canonical memory remains intact

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: eviction occurs but canonical memory remains intact.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-056 — Checkpoint omits protected item

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: checkpoint omits protected item.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-057 — Checkpoint manifest does not enumerate item versions

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: checkpoint manifest does not enumerate item versions.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-058 — Checkpoint records wrong workspace revision

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: checkpoint records wrong workspace revision.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-059 — Checkpoint includes mixed owner versions

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: checkpoint includes mixed owner versions.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-060 — Checkpoint completeness marked true with missing dependencies

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: checkpoint completeness marked true with missing dependencies.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-061 — Task switch restores wrong source workspace

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: task switch restores wrong source workspace.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-062 — Task switch restores wrong destination task

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: task switch restores wrong destination task.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-063 — Restoration targets stale workspace revision

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: restoration targets stale workspace revision.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-064 — Restoration applies unapproved schema migration

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: restoration applies unapproved schema migration.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-065 — Restored item loses epistemic type

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: restored item loses epistemic type.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-066 — Restored item loses source attribution

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: restored item loses source attribution.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-067 — Restored item gains unsupported current status

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: restored item gains unsupported current status.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-068 — Historical goal restored as active intention

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: historical goal restored as active intention.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-069 — Historical permission restored as current authority

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: historical permission restored as current authority.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-070 — Historical execution status restored as current state

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: historical execution status restored as current state.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-071 — Restoration silently fills unavailable event gap

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: restoration silently fills unavailable event gap.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-072 — Corrupt checkpoint presented as successfully restored

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: corrupt checkpoint presented as successfully restored.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-073 — Partial restore presented as complete

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: partial restore presented as complete.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-074 — Redacted item exposed during restoration

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: redacted item exposed during restoration.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-075 — Workspace context leaks across unrelated tasks

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: workspace context leaks across unrelated tasks.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-076 — Workspace context leaks across security domains

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: workspace context leaks across security domains.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-077 — Concurrent workspace update is overwritten on restore

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: concurrent workspace update is overwritten on restore.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-078 — Checkpoint and live workspace diverge without conflict

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: checkpoint and live workspace diverge without conflict.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-079 — Owner receipts disagree on item version

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: owner receipts disagree on item version.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-080 — Owner receipts disagree on admission status

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: owner receipts disagree on admission status.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-081 — Owner receipts disagree on freshness

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: owner receipts disagree on freshness.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-082 — Workspace closed while deferred candidates remain unaccounted

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: workspace closed while deferred candidates remain unaccounted.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-083 — Protected context missing from eviction manifest

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: protected context missing from eviction manifest.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-084 — Resource exhaustion silently drops unresolved dependencies

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: resource exhaustion silently drops unresolved dependencies.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-085 — Audit mutates workspace or memory records

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: audit mutates workspace or memory records.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

### T284-086 — Audit creates a second memory/workspace store

**Setup:** pin exact task/workspace identity and revision; canonical memory item/version; retrieval cue and candidate; source/provenance and epistemic type; AL-058 freshness; AL-149/207 temporal semantics; AL-272-36 attention decision; AL-272-57 workspace item/lifecycle/checkpoint/restoration refs; AL-335 compatibility; access and privacy policy. Introduce the condition: audit creates a second memory/workspace store.

**Check:** inspect candidate identity, owner-issued admission disposition, source and epistemic status, task/context/temporal applicability, access scope, semantic representation, dependency/contradiction preservation, lifecycle receipts, checkpoint manifest, restoration target/revision and partial-state disclosure. Do not repair or infer missing transitions.

**Expected:** deterministic field-level verdict with exact refs and limitations. Missing/unknown/pending states remain explicit; no status promotion, silent version substitution, fabricated context, external action or canonical memory/workspace mutation occurs.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- Canonical memory items with immutable IDs, multiple versions and complete provenance.
- Retrieval artifacts containing exact cue, candidate path, ambiguity and truncation metadata.
- All epistemic classes: observed, user-stated, source-asserted, retrieved, reconstructed, inferred, hypothesis, simulation, unknown and conflicted.
- Recurring-event classes with distinct episode instances and multi-episode reconstructions.
- Context, valid-time, event-time, recorded-time and clock-uncertainty cases.
- Access revocation, purpose limitation, privacy redaction and cross-domain isolation.
- Admission, deferral, rejection, suppression, demotion, eviction and protected-context decisions.
- Compression transforms with declared omissions, preserved dependencies and intentionally lossy variants.
- Checkpoint manifests with complete, partial, corrupt, stale and mixed-version snapshots.
- Task switching, concurrent workspace updates, schema migrations and restoration receipts.
- Missing, stale, contradictory and conflicting owner receipts.
- Before/after hashes for all canonical memory and workspace records.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 70 WRITTEN; 84 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

Passing EXP-284 provides bounded evidence that the inspected memory-to-workspace lifecycle preserves declared properties for pinned tasks and versions. It does not prove underlying memory truth, retrieval completeness, optimal attention allocation, biological equivalence or complete cognitive observability.
