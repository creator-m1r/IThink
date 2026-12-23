# EXP-303 — AL-AR04-390 Cognitive Architecture Evolution Identity & Capability Continuity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-390  
**Scenario count:** 84 (T303-001–T303-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

Expected results below are audit verdicts only. No scenario authorizes migration, self-modification, deployment, rollback, capability update or canonical write.

## A. Snapshot identity and temporal provenance
- **T303-001:** Exact before/after snapshots, hashes and runtime identities → PASS.
- **T303-002:** Before snapshot missing → BEFORE_SNAPSHOT_MISSING.
- **T303-003:** After snapshot hash conflicts with manifest → SNAPSHOT_HASH_MISMATCH.
- **T303-004:** Same build label refers to different artifacts → IDENTITY_COLLISION.
- **T303-005:** Build and deployment timestamps have unresolved order → TEMPORAL_ORDER_UNRESOLVED.
- **T303-006:** Event time and knowledge time are separately retained → PASS.
- **T303-007:** Snapshot was captured during inconsistent partial deployment → SNAPSHOT_INCONSISTENT.
- **T303-008:** Snapshot has exact schema/runtime/dependency versions → PASS.
- **T303-009:** "Latest" mutable reference is used instead of pinned version → FAIL.
- **T303-010:** Change case lacks canonical owner/AL-330 reference → CHANGE_OWNER_MISSING.

## B. Change chain and element inventory
- **T303-011:** Proposal, approval, execution, activation and validation receipts are linked → PASS.
- **T303-012:** Commit exists but no approval/change receipt → CHANGE_GOVERNANCE_MISSING.
- **T303-013:** All component and capability inventories have owner IDs → PASS.
- **T303-014:** An after-snapshot component has no lineage or NEW status → ELEMENT_INVENTORY_INCOMPLETE.
- **T303-015:** Change history omits activation transition → FAIL.
- **T303-016:** Artifact and dependency manifests are pinned → PASS.
- **T303-017:** Code similarity is the only evidence of identity → LINEAGE_UNSUPPORTED.
- **T303-018:** Canonical owner confirms explicit evolved-element relation → PASS.
- **T303-019:** Conflicting lineage claims exist → CONFLICTED.
- **T303-020:** Missing correspondence is reported unresolved, not guessed → PASS.

## C. Rename, split, merge, replacement and retirement
- **T303-021:** Same canonical element ID, explicit version transition and preserved role → PASS.
- **T303-022:** Same name but different owner/artifact and no lineage receipt → IDENTITY_COLLISION.
- **T303-023:** Rename and relocation preserve exact lineage evidence → PASS.
- **T303-024:** Rename claim masks a replacement with different semantics → REPLACEMENT_UNJUSTIFIED.
- **T303-025:** One component splits into three with explicit responsibility mapping → PASS.
- **T303-026:** One split child inherits all parent capabilities without evidence → SPLIT_LINEAGE_INCOMPLETE.
- **T303-027:** Two components merge with parent and conflict mapping → PASS.
- **T303-028:** Merge silently drops one parent responsibility → MERGE_LINEAGE_INCOMPLETE.
- **T303-029:** Replacement has explicit successor scope and compatibility limits → PASS.
- **T303-030:** Deprecated component is erased from historical lookup → DEPRECATION_UNTRACKED.

## D. Contracts and capability continuity
- **T303-031:** Interface signature and semantic contract both remain compatible → PASS.
- **T303-032:** Signature unchanged but units/side effects changed → CONTRACT_SEMANTICS_CHANGED.
- **T303-033:** Algorithm branch and failure semantics are compared → PASS.
- **T303-034:** Capability name remains but domain shrinks without disclosure → CAPABILITY_ENVELOPE_CHANGED.
- **T303-035:** Capability evidence is valid for exact new environment → PASS.
- **T303-036:** Old test evidence is reused after dependency change without validation → STALE_EVIDENCE.
- **T303-037:** A new registry entry is mistaken for new implementation → NEWLY_DISCOVERED_ONLY.
- **T303-038:** New implementation has no capability evidence → NEW_CAPABILITY_UNVERIFIED.
- **T303-039:** Capability is continuous only within narrower documented domain → CONTINUOUS_WITH_CHANGED_ENVELOPE.
- **T303-040:** Capability cannot be compared because test domains differ → NOT_COMPARABLE.

## E. Dependency, permission and resource changes
- **T303-041:** Dependency graph and transitive versions are pinned → PASS.
- **T303-042:** Runtime library changed and dependent evidence is invalidated → PASS.
- **T303-043:** Dependency changed but stale evidence still grants PASS → STALE_EVIDENCE.
- **T303-044:** Permission scope broadened without approval receipt → APPROVAL_SCOPE_MISMATCH.
- **T303-045:** Permission scope narrowed intentionally with owner receipt → PASS.
- **T303-046:** Resource limits changed and capability envelope updated by owner → PASS.
- **T303-047:** New host/hardware assumed equivalent without evidence → DEPENDENCY_COMPATIBILITY_UNPROVEN.
- **T303-048:** External service API changed without compatibility evidence → DEPENDENCY_COMPATIBILITY_UNPROVEN.
- **T303-049:** Parallel versions have distinct routing/domain contracts → PASS.
- **T303-050:** Multiple active versions share state with ambiguous ownership → PARALLEL_VERSION_ROUTING_AMBIGUOUS.

## F. Migration and semantic preservation
- **T303-051:** Migration execution receipt and source/target hashes exist → PASS.
- **T303-052:** Migration claimed complete without execution receipt → MIGRATION_RECEIPT_MISSING.
- **T303-053:** Row counts match but entity identities are regenerated without lineage → MIGRATION_SEMANTICS_UNVERIFIED.
- **T303-054:** Units and coordinate frames have explicit mappings → PASS.
- **T303-055:** Event time silently becomes ingestion time → MIGRATION_SEMANTICS_UNVERIFIED.
- **T303-056:** NULL, UNKNOWN and NOT_APPLICABLE remain distinct → PASS.
- **T303-057:** Deduplication merges distinct episodes → PROVENANCE_LOSS.
- **T303-058:** Evidence source and independence links survive migration → PASS.
- **T303-059:** Permissions/access semantics change without review → APPROVAL_SCOPE_MISMATCH.
- **T303-060:** Downstream consumers and relation cardinality are reconciled → PASS.

## G. Regression, intentional narrowing and rollback
- **T303-061:** Before/after performance evidence uses compatible environment → PASS.
- **T303-062:** Latency improves but failure rate increases beyond bound → CAPABILITY_REGRESSION.
- **T303-063:** Missing post-change benchmark is not called regression or success → PARTIAL.
- **T303-064:** Capability is intentionally narrowed with explicit rationale → CAPABILITY_NARROWED_BY_DESIGN.
- **T303-065:** Previously verified task is no longer supported → CAPABILITY_REGRESSION.
- **T303-066:** Resource cost increases while capability remains available → CAPABILITY_DEGRADED.
- **T303-067:** Rollback points to exact prior approved snapshot → PASS.
- **T303-068:** Rollback erases intermediate change history → FAIL.
- **T303-069:** Compensation creates a new event and preserves old version → PASS.
- **T303-070:** Rollback restores old binary but not required schema/dependencies → ROLLBACK_LINEAGE_INCOMPLETE.

## H. Identity continuity and governance
- **T303-071:** Runtime restart changes process ID but preserves deployment/Cognitive Identity reference → PASS.
- **T303-072:** New host is treated as new Cognitive Identity without owner decision → IDENTITY_OVERCLAIM.
- **T303-073:** Cognitive Identity and technical build identity remain distinct → PASS.
- **T303-074:** Claim "same capability" is tied to exact snapshot pair and evidence → PASS.
- **T303-075:** Claim "backward compatible" rests only on API shape → CONTRACT_SEMANTICS_CHANGED.
- **T303-076:** Human approval is bound to exact target version and scope → PASS.
- **T303-077:** Approval for another version is reused → APPROVAL_SCOPE_MISMATCH.
- **T303-078:** Downstream correction obligation remains open pending owner receipt → DOWNSTREAM_CORRECTION_OPEN.
- **T303-079:** New audit evidence creates a new verdict version → PASS.
- **T303-080:** Historical verdict is overwritten after later test result → FAIL.

## I. Adversarial and cross-owner cases
- **T303-081:** Split/merge graph contains cycle or orphan without explicit semantics → LINEAGE_UNSUPPORTED.
- **T303-082:** AL-390 attempts to update AL-221 capability registry → FAIL authority boundary.
- **T303-083:** AL-390 attempts to execute migration or rollback → FAIL authority boundary.
- **T303-084:** Final dossier preserves unknowns, evidence limits and exact owner routes → PASS.

## Coverage mapping

- T303-001–010: INV390-01–06, 43–44.
- T303-011–020: INV390-05–10, 42–44.
- T303-021–030: INV390-11–16.
- T303-031–040: INV390-17–24.
- T303-041–050: INV390-19–26, 31.
- T303-051–060: INV390-27–29, 35–36.
- T303-061–070: INV390-23–30.
- T303-071–080: INV390-30–35, 43–44.
- T303-081–084: INV390-01–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
