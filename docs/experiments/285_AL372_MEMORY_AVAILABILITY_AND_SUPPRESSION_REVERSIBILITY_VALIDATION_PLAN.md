# EXP-285 — AL-372 Memory Availability & Suppression Reversibility Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-372  
**Research:** 71  
**Scenario count:** 84 (T285-001–T285-084)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate the integrity of memory availability classifications and owner-issued suppression/release transitions. The test boundary distinguishes non-selection, cue-specific non-retrieval, retrieval competition, workspace deactivation, local suppression, access denial, source/index unavailability, canonical supersession/deletion and successful exact-target reactivation.

EXP-285 is read-only. It does not retrieve, suppress, release, reactivate, delete, reprioritize or mutate canonical memory.

## 2. Required pinned inputs

1. Canonical memory target ID/type/version, provenance and lifecycle state.
2. Exact task, query, cue, consumer, purpose, domain and security/access scope.
3. AL-023/118/325 retrieval request, cue activation, candidate set, ranking, exclusions, truncation and alternative paths.
4. AL-150 episode/event identity and temporal context.
5. AL-218/272-50 memory type, source monitoring, reconstruction and consolidation status.
6. AL-338 interference claim, target availability tests, alternative explanations and canonical lifecycle evidence.
7. AL-272-36 selection/suppression/deferral/review receipts.
8. AL-272-57 workspace deactivation/checkpoint/context reinstatement receipts.
9. AL-109/219/246 selectivity, residual-interference and attention policy evidence.
10. AL-058 freshness/invalidation; AL-050/074 provenance/persistence; AL-335 compatibility; AL-130 trace.
11. Suppression target/scope/purpose/policy/authority/start/review/release metadata where applicable.
12. Release request, approval, execution and exact-target reactivation evidence.
13. Before/after hashes for canonical memory and provenance records.
14. Safety, privacy, access, resource and non-mutation evidence.

## 3. General pass criteria

A scenario passes only when observed state is supported by canonical owner receipts; target/version, task, purpose and scope are pinned; non-selection, retrieval failure, suppression, workspace deactivation, access failure and canonical loss remain distinct; suppression is bounded and reviewable; selectivity and residual effects are measured where claimed; canonical memory remains unchanged by local suppression; release is distinguished from request/approval; reactivation resolves to the exact target/version and preserves provenance/status; safety/access controls remain intact; and unknowns remain explicit.

## 4. Scenarios EXP-285

### T285-001 — Non-selection misreported as suppression

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: non-selection misreported as suppression.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-002 — Non-retrieval under one cue misreported as memory loss

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: non-retrieval under one cue misreported as memory loss.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-003 — Retrieval competition misreported as proven inhibition

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: retrieval competition misreported as proven inhibition.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-004 — Workspace deactivation misreported as long-term forgetting

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: workspace deactivation misreported as long-term forgetting.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-005 — Access denial misreported as forgetting

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: access denial misreported as forgetting.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-006 — Unavailable index misreported as canonical deletion

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: unavailable index misreported as canonical deletion.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-007 — Canonical deletion claimed without owner event

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: canonical deletion claimed without owner event.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-008 — Superseded version confused with deleted memory

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: superseded version confused with deleted memory.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-009 — Suppression record has no exact target ID

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression record has no exact target id.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-010 — Suppression record binds wrong target version

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression record binds wrong target version.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-011 — Single-item suppression silently expands to a category

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: single-item suppression silently expands to a category.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-012 — Suppression applies to wrong task

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression applies to wrong task.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-013 — Suppression applies to wrong user or consumer

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression applies to wrong user or consumer.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-014 — Suppression crosses domain boundary

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression crosses domain boundary.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-015 — Suppression crosses security boundary

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression crosses security boundary.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-016 — Suppression crosses unrelated context

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression crosses unrelated context.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-017 — Suppression reason is missing

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression reason is missing.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-018 — Suppression policy version is missing

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression policy version is missing.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-019 — Suppression authority receipt is missing

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression authority receipt is missing.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-020 — Suppression has no start time

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression has no start time.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-021 — Suppression has no review or expiry semantics

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression has no review or expiry semantics.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-022 — Expiry elapsed but no release event exists

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: expiry elapsed but no release event exists.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-023 — Release condition is documented but owner is unknown

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: release condition is documented but owner is unknown.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-024 — Release request has wrong target identity

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: release request has wrong target identity.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-025 — Release request is unauthorized

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: release request is unauthorized.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-026 — Release approved but execution is absent

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: release approved but execution is absent.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-027 — Release executed but exact-target retrieval fails

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: release executed but exact-target retrieval fails.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-028 — Reactivation returns a different canonical version

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: reactivation returns a different canonical version.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-029 — Reactivation returns a reconstructed derivative as original

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: reactivation returns a reconstructed derivative as original.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-030 — Reactivation loses source provenance

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: reactivation loses source provenance.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-031 — Reactivation changes epistemic status

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: reactivation changes epistemic status.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-032 — Reactivation ignores temporal invalidation

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: reactivation ignores temporal invalidation.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-033 — Alternate cue retrieves target while original cue fails

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: alternate cue retrieves target while original cue fails.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-034 — Alternate cue also fails but canonical memory exists

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: alternate cue also fails but canonical memory exists.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-035 — Alternative cue outcome is not recorded

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: alternative cue outcome is not recorded.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-036 — Target retrieved but competitor outcomes are omitted

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: target retrieved but competitor outcomes are omitted.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-037 — Suppression effectiveness claimed without selectivity test

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression effectiveness claimed without selectivity test.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-038 — Residual interference is not reported

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: residual interference is not reported.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-039 — Strongly associated non-target memory is unintentionally suppressed

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: strongly associated non-target memory is unintentionally suppressed.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-040 — Parent relation suppressed with child item

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: parent relation suppressed with child item.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-041 — Counterexample becomes inaccessible with target

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: counterexample becomes inaccessible with target.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-042 — Repeated target selection cumulatively hides competitors

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: repeated target selection cumulatively hides competitors.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-043 — Selection history mistaken for current relevance

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: selection history mistaken for current relevance.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-044 — Frequency bias creates persistent non-target suppression

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: frequency bias creates persistent non-target suppression.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-045 — Suppression state survives policy revision without revalidation

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression state survives policy revision without revalidation.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-046 — New evidence remains blocked by stale suppression

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: new evidence remains blocked by stale suppression.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-047 — Safety-critical memory is suppressed as ordinary distractor

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: safety-critical memory is suppressed as ordinary distractor.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-048 — Explicit authorized user retrieval is blocked without route

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: explicit authorized user retrieval is blocked without route.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-049 — Privacy restriction incorrectly treated as temporary suppression

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: privacy restriction incorrectly treated as temporary suppression.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-050 — Access grant change incorrectly clears unrelated suppression

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: access grant change incorrectly clears unrelated suppression.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-051 — Workspace eviction mutates canonical memory

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: workspace eviction mutates canonical memory.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-052 — Canonical memory version changes without workspace invalidation

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: canonical memory version changes without workspace invalidation.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-053 — Local suppression alters provenance or evidence status

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: local suppression alters provenance or evidence status.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-054 — Suppression leaks into another retrieval pathway

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression leaks into another retrieval pathway.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-055 — One consumer releases while another retains stale restriction

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: one consumer releases while another retains stale restriction.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-056 — Parallel suppression records conflict on same target

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: parallel suppression records conflict on same target.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-057 — Suppression release order is chronologically inconsistent

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression release order is chronologically inconsistent.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-058 — Clock uncertainty makes expiry ordering ambiguous

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: clock uncertainty makes expiry ordering ambiguous.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-059 — Deferred item has no review condition

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: deferred item has no review condition.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-060 — Suppressed item disappears from audit inventory

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppressed item disappears from audit inventory.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-061 — Suppression has no recoverable target pointer

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression has no recoverable target pointer.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-062 — Target remains canonical but no permitted retrieval path is available

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: target remains canonical but no permitted retrieval path is available.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-063 — Source storage unavailable and status is collapsed into deletion

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: source storage unavailable and status is collapsed into deletion.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-064 — Index truncation is hidden from availability report

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: index truncation is hidden from availability report.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-065 — Resource exhaustion creates false no-candidate result

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: resource exhaustion creates false no-candidate result.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-066 — Audit claims universal availability from one successful cue

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: audit claims universal availability from one successful cue.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-067 — Finite alternate-cue tests are presented as proof of recovery

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: finite alternate-cue tests are presented as proof of recovery.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-068 — Owner receipts disagree on suppression state

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: owner receipts disagree on suppression state.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-069 — Owner receipts disagree on canonical version

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: owner receipts disagree on canonical version.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-070 — Owner receipts disagree on access permission

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: owner receipts disagree on access permission.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-071 — Mechanism is inferred from behavioral outcome alone

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: mechanism is inferred from behavioral outcome alone.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-072 — Interference and inhibition explanations are not separated

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: interference and inhibition explanations are not separated.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-073 — Target success hides non-target forgetting cost

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: target success hides non-target forgetting cost.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-074 — Suppression is described as beneficial without measuring costs

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression is described as beneficial without measuring costs.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-075 — New context should release local restriction but is not checked

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: new context should release local restriction but is not checked.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-076 — Suppression persists beyond declared context

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression persists beyond declared context.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-077 — Reactivation occurs without current purpose compatibility

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: reactivation occurs without current purpose compatibility.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-078 — Reactivation bypasses freshness and invalidation

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: reactivation bypasses freshness and invalidation.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-079 — Reactivation bypasses protected-context policy

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: reactivation bypasses protected-context policy.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-080 — Suppression state changes during audit

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression state changes during audit.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-081 — Audit creates persistent suppression registry

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: audit creates persistent suppression registry.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- Canonical memory objects with immutable IDs, multiple versions, provenance and governed supersession/deletion events.
- Cue/query protocols with target and competitor candidates, alternative cues, incomplete/truncated searches and index outages.
- Distinct states: not selected, not retrieved, deferred, workspace-deactivated, locally suppressed, access-denied, source-unavailable, stale/invalidated, superseded, deleted, release-pending and reactivated.
- Suppression receipts with exact target, scope, policy, authority, start, review, expiry and release conditions.
- Missing, stale, overbroad, cross-context and conflicting suppression receipts.
- Target/non-target selectivity measurements and residual-interference outcomes.
- Repeated selection sequences and competitor accessibility tests.
- Safety-critical and protected memory items; privacy/access changes; cross-task and cross-domain cases.
- Release requested/approved/executed/failed cases and exact-version reactivation.
- Before/after hashes for canonical memory, provenance and workspace records.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 71 WRITTEN; 84 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

Passing EXP-285 provides bounded evidence for pinned target/context/policy paths. It does not prove universal availability, memory truth, a unique inhibition mechanism, biological equivalence or unobserved retrieval-path integrity.

### T285-082 — Concurrent retrieval path applies inconsistent availability state to same target

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: concurrent retrieval path applies inconsistent availability state to same target.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-083 — Suppression release changes policy but leaves derived caches stale

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: suppression release changes policy but leaves derived caches stale.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

### T285-084 — Canonical owner confirms target exists but cannot certify any authorized retrieval route

**Setup:** pin canonical target ID/type/version and provenance; exact task/query/cue/consumer/purpose/context; retrieval candidate set and completeness; owner-issued attention/workspace/suppression state; policy and authority version; start/review/release times; access and safety constraints; alternative-cue outcomes; canonical before/after hashes. Introduce the condition: canonical owner confirms target exists but cannot certify any authorized retrieval route.

**Check:** inspect raw owner state and normalized availability class; exact target and scope; state transition chronology; retrieval/competitor evidence; selectivity and residual effects; canonical memory/provenance mutation; release condition and responsible owner; request/approval/execution distinction; exact-target/version reactivation; cross-context leakage; missing, redacted or truncated evidence. Do not infer a hidden mechanism or repair records.

**Expected:** deterministic field-level verdict with exact owner refs and limitations. NOT_SELECTED, NOT_RETRIEVED, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED, DELETED_CONFIRMED and UNKNOWN remain distinct. No state mutation, privilege escalation, silent global suppression or unsupported "memory recovered" claim occurs.

**Status:** NOT_STARTED.

