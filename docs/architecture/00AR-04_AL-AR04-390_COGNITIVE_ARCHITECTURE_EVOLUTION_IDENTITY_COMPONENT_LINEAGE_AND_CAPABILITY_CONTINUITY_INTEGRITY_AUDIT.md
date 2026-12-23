# AL-AR04-390 — Cognitive Architecture Evolution Identity, Component Lineage & Capability Continuity Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-389 · **Type:** read-only cross-version evolutionary-identity and continuity audit  
**Research dossier:** 89 · **Validation plan:** EXP-303 (84 scenarios)  
**Maturity:** L1 specification. No self-modification, migration, model update, component deployment, rollback, capability test or autonomous evolution is implemented or claimed.

## 1. Purpose and central question

AL-390 audits whether two or more temporally separated snapshots of the unified cognitive architecture can be compared without confusing technical version identity, evolutionary lineage, semantic continuity, capability equivalence, implementation replacement and actual operational availability.

Central question:

**When IThink changes its algorithms, components, schemas, dependencies, memory representations, control paths or runtime configuration, can it establish exactly what persisted, what changed, what split, what merged, what was replaced, what disappeared, what became newly possible, and which previous capabilities remain independently verified—without treating a shared name, source-code ancestry or successful migration as proof of behavioral continuity?**

AL-390 treats "evolutionary identity" as an explicit, evidence-bounded relation between versioned architecture elements. It is not a claim that the system possesses subjective identity or that all versions are the same agent in a philosophical sense.

AL-390 is a read-only audit. It compares pinned snapshots and consumes canonical change, capability, runtime, execution, memory, approval and validation receipts. It does not create or alter snapshots, component registries, capability records, migrations, runtime configurations, models, algorithms, policies, permissions or deployment state.

## 2. Canonical owner boundaries and non-duplication

| Owner | Canonical responsibility | AL-390 relationship |
|---|---|---|
| AL-143 | Operational self-model, system/build/runtime identity, capability registry, capability evidence and runtime introspection | Consumes immutable snapshots, component/capability evidence and runtime identity; does not introspect |
| AL-221 | Unified self-model, capability boundaries, competence envelope, dependency/permission model, versioned snapshots and rollback | Consumes before/after self-model snapshots and capability envelopes; does not update them |
| AL-330 | Governed knowledge/model revision lifecycle, change classification, impact analysis, prepared commits, compatibility, rollback eligibility and compensating revision | Consumes change-case and impact/approval/rollback receipts; does not govern or execute revisions |
| AL-217 | Causal mechanism change detection and reversible evolution of World Models | Consumes its model-version and change receipts; does not detect causal drift or evolve world models |
| AL-129 | Parallel branch reconciliation, conflict detection, deterministic state merge and merge certificate | Consumes merge and conflict receipts; does not merge |
| AL-130 / AL-182 | Immutable event provenance, trace ledger, replay lineage and append-only records | Canonical historical change and execution events |
| AL-149 / AL-150 | Entity, event, temporal identity and episode segmentation | Canonical event identity and temporal ordering |
| AL-257 / AL-258 / AL-259 | Human approval records, controlled execution and independent execution verification | Supplies approval, execution and verification receipts |
| AL-354 / AL-375 | Cross-owner self-claim fidelity and historical self-knowledge | Supplies evidence-bound self-claims and historical as-of verdicts |
| AL-356 | End-to-end cognitive execution semantics and cross-owner conformance | Supplies pinned execution cases, contract versions and observed execution traces |
| AL-367 | Downstream correction obligations | Supplies correction obligations when a change invalidates dependent claims or artifacts |
| AL-386 | Evidence-to-decision, authorization and deployment transition governance | Supplies decision and deployment receipts |
| AL-389 | Prospective self-continuity and future episode integrity | Supplies prospective projections; AL-390 checks their later actual version lineage only when observed |

### AL-390 owns only

The integrity semantics of cross-version correspondence:

- stable identity vs evolutionary identity vs semantic equivalence;
- component/capability lineage across versions;
- one-to-one, split, merge, replacement, deprecation, removal and unresolved correspondence;
- version-scoped capability continuity and evidence invalidation;
- preservation, narrowing, extension, degradation and loss of behavior;
- dependency and contract lineage;
- migration provenance and semantic preservation receipts;
- continuity claims bounded by exact environments, inputs, permissions and runtime versions;
- discrepancy classification and routing to canonical owners.

### Explicit exclusions

AL-390 does not:
- decide or implement architecture changes;
- create, rename, split, merge, replace or delete components;
- execute database or memory migrations;
- infer semantic equivalence from matching names, IDs, code similarity or shared ancestry;
- run capability tests, benchmarks, regression suites or shadow deployments;
- grant approval, permissions, activation or rollback;
- update AL-143/221 registries or any canonical self-model;
- replace AL-330 change governance, AL-129 merge semantics or AL-217 world-model evolution;
- determine whether a new algorithm is scientifically correct;
- infer consciousness, personhood or subjective identity from technical continuity.

## 3. Foundational distinctions

1. **Technical system identity vs Cognitive Identity:** deployment/build/runtime identity is a technical anchor; unified Cognitive Identity is governed elsewhere.
2. **Stable identity vs evolutionary identity:** the same persistent identifier may survive a change; a new identifier may still be a justified successor. Neither relation alone proves behavior equivalence.
3. **Lineage vs equivalence:** ancestry records how an element arose; equivalence requires contract- and evidence-bounded semantic comparison.
4. **Rename vs replacement:** a renamed component may be the same evolving element, while a same-named replacement may be a different element.
5. **One-to-one vs split/merge lineage:** component decomposition and recomposition require explicit multi-parent/multi-child relations.
6. **Implementation continuity vs capability continuity:** code lineage does not establish that an operation remains usable.
7. **Declared capability vs observed capability:** documentation, interface declaration, successful loading, executable status, tested status and operational evidence are different maturity states.
8. **Capability continuity vs capability equivalence:** a capability may persist while its performance, domain, limits, failure modes or resource envelope changes.
9. **Compatibility vs equivalence:** an interface can remain compatible while semantics or outputs change.
10. **Migration success vs semantic preservation:** data moved successfully does not prove that meanings, relations, ordering, units, provenance or access semantics survived.
11. **Deprecation vs deletion:** deprecated elements remain historically addressable; deletion from an active runtime does not erase their lineage.
12. **Rollback vs historical reversal:** rollback restores an approved active state where supported; it does not erase the intervening version or events.
13. **Regression vs intended narrowing:** a smaller capability envelope may be an intentional safety change, not an accidental regression; both must be visible.
14. **New capability vs newly discovered capability:** a capability may newly exist or merely become newly observable; distinguish implementation change from registry/introspection change.
15. **Evidence persistence vs evidence validity:** old test evidence remains historically true for its tested build, but may be invalid for a changed dependency/runtime/domain.
16. **Evolutionary continuity vs subjective continuity:** technical lineage does not establish subjective identity.

## 4. Formal model

Let snapshots be ordered records:

`S_i = (system_id, deployment_id, build_id, runtime_id, schema_version, component_set, capability_set, dependency_graph, permission_profile, evidence_set, time, provenance)`

An evolution case is:

`E = (S_{before}, S_{after}, change_case, transition_events, migration_receipts, approvals, validation_receipts, environment_scope)`

A correspondence relation is not assumed to be bijective:

`L subseteq Elements(S_{before}) 	imes Elements(S_{after}) 	imes RelationType 	imes EvidenceRefs`

RelationType includes:
- `PERSISTED_SAME_ELEMENT`
- `EVOLVED_ELEMENT`
- `RENAMED_ELEMENT`
- `SPLIT_INTO`
- `MERGED_FROM`
- `REPLACED_BY`
- `WRAPPED_BY`
- `MOVED_TO`
- `DEPRECATED_WITH_SUCCESSOR`
- `REMOVED_WITHOUT_SUCCESSOR`
- `NEWLY_INTRODUCED`
- `NEWLY_DISCOVERED`
- `UNRESOLVED`

Capability continuity is evaluated over a bounded envelope:

`C = (operation_identity, input/output_contract, pre/postconditions, domain, environment, dependencies, permissions, resource_bounds, failure_modes, evidence, validity_interval)`

A continuity verdict is always scoped to the exact comparison pair and available evidence. It is never a universal assertion that "the system stayed the same."

## 5. Evolution case input contract

Required or explicitly unknown fields:

- evolution_case_id and immutable version;
- before/after snapshot IDs, hashes and creation/observation times;
- system, deployment, build, runtime, host and environment identities;
- source commit and artifact hashes, compiler/build flags and dependency manifests;
- schema and contract versions;
- change request/case ID, classification, target owner and approved scope from AL-330;
- parent/child component and capability IDs;
- explicit lineage relations and rationale;
- source/destination interfaces, input/output semantics and units;
- dependencies, permissions, resource envelopes and failure modes;
- migration plan, migration execution receipt, source/target row/object counts and integrity receipts where applicable;
- test, replay, benchmark, field and independent validation evidence references;
- rollout, activation, deprecation, rollback and compensation events;
- environmental conditions and measurement setup;
- observed behavior before/after and sampling/coverage limits;
- known unknowns, conflicts, excluded components and unavailable evidence;
- canonical owner verdicts and unresolved obligations.

No inferred or reconstructed value may be silently substituted for a missing snapshot or receipt.

## 6. Evolutionary identity and correspondence rules

### 6.1 Identity relation classes

- **IDENTITY_PRESERVED:** the canonical owner explicitly preserves element identity and supplies transition provenance.
- **IDENTITY_EVOLVED:** same lineage, changed structure or behavior, with explicit version transition.
- **IDENTITY_REPARTITIONED:** one element splits or several elements merge; lineage becomes a graph, not a single chain.
- **IDENTITY_REPLACED:** successor performs a related role but is a distinct element.
- **IDENTITY_RETIRED:** element is no longer active; historical record remains.
- **IDENTITY_UNRESOLVED:** insufficient evidence or conflicting owner claims.

### 6.2 Correspondence evidence hierarchy

Strong evidence may include canonical transition receipts, stable owner IDs with explicit migration lineage, signed change records, exact version diffs, contract mappings, data migration maps and independent behavioral comparisons.

Weak evidence includes names, directory paths, class names, comments, embeddings, code similarity, shared authorship, adjacent timestamps or a narrative that the new component "continues" the old one.

Weak evidence may suggest a candidate correspondence but cannot establish it.

### 6.3 Split and merge

For split:
- preserve the source element and its terminal version;
- identify each successor;
- specify which responsibilities, contracts, state and evidence moved to each successor;
- identify responsibilities intentionally dropped;
- record duplicated responsibilities and overlap risks;
- never assign the full source capability envelope to every child by default.

For merge:
- preserve all parent identities;
- identify the new merged element;
- map each source responsibility and contract;
- expose conflicts, incompatible semantics and omitted behavior;
- do not infer that the merged component inherits every parent capability.

## 7. Capability continuity and change impact

For each capability, compare:
- operation identity and semantic description;
- input/output contract, units, serialization and error behavior;
- preconditions, postconditions and side effects;
- supported domain, environment and task classes;
- dependency versions and availability;
- permission requirements and authority boundaries;
- resource/time/memory/compute limits;
- quality, reliability and failure distributions;
- safety constraints and prohibited cases;
- test/field evidence, sample coverage and independence;
- validity period and invalidation triggers.

Classification:
- `CONTINUOUS_VERIFIED`
- `CONTINUOUS_WITH_CHANGED_ENVELOPE`
- `CONTINUITY_UNVERIFIED`
- `SEMANTICALLY_CHANGED`
- `NARROWED_BY_DESIGN`
- `EXTENDED_WITH_NEW_EVIDENCE`
- `DEGRADED`
- `REGRESSED`
- `UNAVAILABLE`
- `REMOVED`
- `NEW_CAPABILITY`
- `NEWLY_DISCOVERED_ONLY`
- `NOT_COMPARABLE`

A capability is not "preserved" merely because its function name, API endpoint or test label survives. A single passing test cannot prove full envelope continuity. If a dependency, runtime, schema, permission, host, model, tokenizer, prompt, data contract or measurement pipeline changes, dependent evidence must be revalidated or explicitly bounded to the old environment.

## 8. Migration and semantic preservation

Migration evidence is separated into:
1. migration declared;
2. migration approved;
3. migration executed;
4. structural integrity checked;
5. semantic invariants checked;
6. provenance and access-control semantics checked;
7. downstream consumers reconciled;
8. independent validation completed;
9. migration accepted by canonical owner.

AL-390 only checks supplied receipts and cross-references. It never runs migration.

Examples of semantic migration risks:
- timestamps change from event time to ingestion time;
- units or coordinate frames change without conversion metadata;
- NULL/UNKNOWN/NOT_APPLICABLE collapse into one value;
- entity IDs are regenerated without lineage;
- event order changes;
- causal parent links are lost;
- provenance and evidence independence are dropped;
- access permissions broaden or narrow unintentionally;
- deduplication merges distinct episodes;
- split/merge operations duplicate or discard claims;
- schema migration changes default values or enum interpretation.

## 9. Algorithms AL390.01–AL390.36

### AL390.01 — Pin evolution comparison case
Bind immutable evolution_case_id/version, purpose, scope, initiator, owner and exact before/after snapshot references. Reject floating "latest" endpoints.

### AL390.02 — Verify snapshot identity and integrity
Check system/deployment/build/runtime IDs, schema versions, hashes, timestamps and consistency receipts. Detect mismatched or incomplete snapshots.

### AL390.03 — Establish temporal order and evidence cutoff
Compare creation, build, deployment, migration, activation and observation times. Preserve clock uncertainty and distinguish valid time from knowledge time.

### AL390.04 — Resolve canonical change owner
Bind AL-330 change case, AL-217 model change where applicable, AL-129 merge certificate and relevant subsystem owners. Do not infer governance from a commit alone.

### AL390.05 — Reconstruct change event chain
Consume immutable AL-130/182 events from proposal through preparation, approval, execution, activation, validation, deprecation and rollback. Identify missing transitions.

### AL390.06 — Pin artifact and dependency manifests
Compare commit, artifact, compiler, build flags, runtime, library, model, schema, data and configuration fingerprints.

### AL390.07 — Build typed element inventories
Consume before/after component, algorithm, skill, schema, memory, policy, dependency and capability inventories from canonical registries.

### AL390.08 — Validate explicit lineage claims
Check each claimed identity relation against owner IDs, change receipts, hashes, transition maps and provenance. Names and similarity are candidate evidence only.

### AL390.09 — Detect unclassified elements
Identify before/after elements without a correspondence or explicit new/retired status. Return UNRESOLVED rather than guessing.

### AL390.10 — Verify one-to-one evolution
For claimed persistent elements, compare owner, responsibility, interface, state, dependencies and transition receipts. Detect silent role substitution.

### AL390.11 — Verify rename and relocation
Distinguish rename/move from replacement by checking canonical IDs, owner confirmation, artifact lineage, interface semantics and history.

### AL390.12 — Verify component split lineage
Check every successor, responsibility allocation, state partition, capability partition, evidence mapping and omitted behavior.

### AL390.13 — Verify component merge lineage
Check all parent elements, conflict resolutions, responsibility coverage, state merge receipts and dropped/duplicated behavior.

### AL390.14 — Verify replacement and deprecation
Require explicit successor relation, replacement scope, compatibility limits, deprecation date, consumer migration and retained historical addressability.

### AL390.15 — Verify retirement and removal
Distinguish unavailable, disabled, deprecated, removed and deleted-from-runtime states. Verify that audit history and dependent obligations remain.

### AL390.16 — Compare component contracts
Compare interfaces, types, units, pre/postconditions, side effects, errors, timing and semantic invariants; do not reduce compatibility to signature equality.

### AL390.17 — Compare algorithm operation identity
Compare purpose, inputs, outputs, state transitions, branches, termination, failure handling and invariants across algorithm versions.

### AL390.18 — Compare capability envelopes
Bind before/after AL-143/221 capability records and compare domain, environment, resource, permission, dependency and evidence bounds.

### AL390.19 — Classify capability continuity
Assign one of the explicit continuity classes only when supported by evidence; otherwise return CONTINUITY_UNVERIFIED or NOT_COMPARABLE.

### AL390.20 — Invalidate stale evidence dependencies
Identify evidence whose tested artifact, runtime, dependency, schema, data, permission, environment or contract changed. Do not delete historical evidence.

### AL390.21 — Detect newly implemented vs newly discovered capability
Distinguish a real implementation/availability transition from a registry, naming, introspection or observability change.

### AL390.22 — Compare performance and resource envelopes
Consume test/benchmark/field receipts and compare latency, memory, compute, energy, reliability and error rates within matching environments and statistical limits.

### AL390.23 — Detect regressions and degradation
Identify previously supported operations whose post-change evidence is worse, missing, invalidated or out of scope. Preserve uncertainty and coverage limitations.

### AL390.24 — Distinguish intentional narrowing from accidental loss
Consume approved change rationale and risk contract. Verify narrowed domains and prohibited behavior are explicit and reflected in capability claims.

### AL390.25 — Verify dependency lineage and compatibility
Compare dependency graph, version constraints, transitive dependencies, external service contracts, hardware and runtime assumptions.

### AL390.26 — Verify schema and data migration provenance
Consume migration plans/receipts, mapping manifests, row/object counts, hashes, transaction records and source-target version lineage.

### AL390.27 — Verify semantic preservation across migration
Check receipts for units, temporal meaning, null semantics, entity identity, relation cardinality, provenance, ordering, permissions and domain invariants.

### AL390.28 — Verify downstream impact closure
Consume AL-330 and AL-367 obligations. Check that dependent claims, skills, plans, cached results, memory projections and external consumers are either revalidated, corrected, scoped or explicitly unresolved.

### AL390.29 — Verify rollback and compensation lineage
Check rollback target, version identity, activation receipt, restored capability envelope and compensating changes. Ensure intermediate versions remain historically visible.

### AL390.30 — Verify parallel-version and branch coexistence
Check whether multiple versions remain active for distinct domains/tenants/contexts. Detect ambiguous routing and unsupported cross-version state sharing.

### AL390.31 — Verify identity across runtime/deployment transitions
Compare Cognitive Identity reference, deployment, process, build and runtime lineage. Do not confuse restarted processes or new hosts with a new cognitive identity without canonical owner decision.

### AL390.32 — Verify continuity claims and explanations
Check each statement such as "same component", "same capability", "backward compatible" or "preserved behavior" against exact evidence scope, version pair and limitations.

### AL390.33 — Verify change governance and human decision provenance
Consume AL-257, AL-330, AL-386 and deployment receipts. Confirm the change was approved for the exact target, scope and version; do not approve.

### AL390.34 — Assemble unresolved discrepancy and correction dossier
Classify lineage conflict, capability gap, evidence invalidation, migration uncertainty, regression, permission drift and downstream correction obligation. Route to canonical owners.

### AL390.35 — Preserve immutable evolutionary comparison history
Ensure each comparison references immutable snapshots, receipts and verdict version. New evidence creates a new audit result; it never edits the historical verdict.

### AL390.36 — Emit bounded evolutionary continuity verdict
Produce read-only report: snapshot identity, element correspondence graph, capability continuity matrix, dependency changes, migration semantics, regressions, evidence invalidations, owner decisions, unknowns and scope. No canonical state mutation.

## 10. Invariants INV390-01–INV390-44

- **INV390-01:** Every comparison pins immutable before/after snapshot IDs and versions.
- **INV390-02:** Snapshot identity includes system, deployment, build and runtime context.
- **INV390-03:** Snapshot content hashes and consistency evidence are preserved.
- **INV390-04:** Valid time, observation time and knowledge time remain distinct.
- **INV390-05:** Every change case resolves canonical owner and governed change reference.
- **INV390-06:** A commit or artifact difference alone does not prove approved change.
- **INV390-07:** Every element inventory has canonical owner IDs and source provenance.
- **INV390-08:** Stable ID, name, path and code similarity do not independently prove semantic identity.
- **INV390-09:** Every lineage relation has explicit type, evidence and owner provenance.
- **INV390-10:** Unresolved correspondence remains UNRESOLVED.
- **INV390-11:** One-to-one evolution preserves before/after identity and transition evidence.
- **INV390-12:** Rename/relocation is distinguished from replacement.
- **INV390-13:** Split lineage preserves all successors and responsibility allocation.
- **INV390-14:** Merge lineage preserves all parents, conflicts and omitted responsibilities.
- **INV390-15:** Replacement and deprecation preserve historical addressability and scope.
- **INV390-16:** Retirement/removal never erases historical events or evidence.
- **INV390-17:** Contract compatibility is not inferred from signature equality alone.
- **INV390-18:** Algorithm identity comparison includes behavior, state transitions and failure semantics.
- **INV390-19:** Capability continuity is bounded by exact environment and validity envelope.
- **INV390-20:** Capability name persistence does not prove capability continuity.
- **INV390-21:** Historical evidence remains immutable but may become invalid for a new version.
- **INV390-22:** Newly discovered capability is not confused with newly implemented capability.
- **INV390-23:** Performance comparisons require compatible measurement environments and scopes.
- **INV390-24:** Regression, degradation, intentional narrowing and missing evidence remain distinct.
- **INV390-25:** Intentional capability narrowing requires explicit owner/change rationale.
- **INV390-26:** Dependency version changes invalidate dependent evidence unless compatibility is re-established.
- **INV390-27:** Schema migration success does not prove semantic preservation.
- **INV390-28:** Migration preserves units, temporal semantics, null states, identity, relations and provenance or records exceptions.
- **INV390-29:** Downstream impact obligations remain open until canonical owner receipts close them.
- **INV390-30:** Rollback restores a bounded active version and never erases intervening history.
- **INV390-31:** Parallel versions have explicit routing and domain boundaries.
- **INV390-32:** Runtime restart/host change does not alone establish new Cognitive Identity.
- **INV390-33:** Cognitive Identity does not erase build/runtime/deployment identity distinctions.
- **INV390-34:** Continuity claims cite exact snapshot pair and evidence scope.
- **INV390-35:** Human approval is bound to exact target, version, scope and action.
- **INV390-36:** AL-390 cannot authorize, deploy, migrate, merge, rollback or mutate canonical state.
- **INV390-37:** AL-143 remains canonical operational identity, capability registry and runtime introspection owner.
- **INV390-38:** AL-221 remains canonical unified self-model, capability boundary and competence-envelope owner.
- **INV390-39:** AL-330 remains canonical governed knowledge/model revision and change-impact owner.
- **INV390-40:** AL-217 remains canonical causal world-model change and reversible adaptation owner.
- **INV390-41:** AL-129 remains canonical branch reconciliation and merge owner.
- **INV390-42:** AL-130/182 remain canonical immutable event/trace provenance owners.
- **INV390-43:** UNKNOWN, PARTIAL, CONFLICTED and NOT_ASSESSABLE cannot become PASS through narrative or missing data.
- **INV390-44:** AL-390 is read-only and its verdict is bounded to the exact evidence and version pair.

## 11. Ten transient read-only projections

1. **EvolutionCaseIdentityProjection:** case ID, before/after snapshot identity, hashes, time, owner and scope.
2. **SystemAndRuntimeLineageProjection:** system, deployment, build, runtime, host, compiler, dependencies and configuration lineage.
3. **ElementCorrespondenceGraphProjection:** typed one-to-one, rename, split, merge, replacement, retirement and unresolved relations.
4. **ComponentContractDeltaProjection:** interfaces, semantics, pre/postconditions, side effects, errors and invariants.
5. **CapabilityContinuityMatrixProjection:** before/after capability envelopes, evidence validity, status and continuity class.
6. **DependencyAndPermissionImpactProjection:** changed dependencies, permissions, resources, transitive consumers and invalidated receipts.
7. **MigrationSemanticIntegrityProjection:** migration steps, identity mapping, units, time, null semantics, provenance and downstream consistency.
8. **RegressionAndDegradationProjection:** changed performance/quality/failure bounds, missing evidence and intentional narrowing.
9. **GovernanceRollbackAndCorrectionProjection:** approval, activation, rollback, compensation, AL-367 correction obligations and canonical owner receipts.
10. **EvolutionaryContinuityDossierProjection:** bounded verdict, unresolved relations, preserved/lost/new capabilities and all scope limitations.

All projections are transient, read-only views. They do not become canonical registries or duplicate AL-143/221/330/217/129/130/182 state.

## 12. Verdict vocabulary

PASS, FAIL, PARTIAL, UNKNOWN, NOT_ASSESSABLE, CONFLICTED, BEFORE_SNAPSHOT_MISSING, AFTER_SNAPSHOT_MISSING, SNAPSHOT_HASH_MISMATCH, SNAPSHOT_INCONSISTENT, TEMPORAL_ORDER_UNRESOLVED, CHANGE_OWNER_MISSING, CHANGE_GOVERNANCE_MISSING, ELEMENT_INVENTORY_INCOMPLETE, LINEAGE_UNSUPPORTED, IDENTITY_COLLISION, CORRESPONDENCE_UNRESOLVED, SPLIT_LINEAGE_INCOMPLETE, MERGE_LINEAGE_INCOMPLETE, REPLACEMENT_UNJUSTIFIED, DEPRECATION_UNTRACKED, RETIREMENT_HISTORY_MISSING, CONTRACT_SEMANTICS_CHANGED, CAPABILITY_CONTINUITY_UNVERIFIED, CAPABILITY_ENVELOPE_CHANGED, CAPABILITY_REGRESSION, CAPABILITY_DEGRADED, CAPABILITY_NARROWED_BY_DESIGN, NEW_CAPABILITY_UNVERIFIED, NEWLY_DISCOVERED_ONLY, STALE_EVIDENCE, DEPENDENCY_COMPATIBILITY_UNPROVEN, MIGRATION_RECEIPT_MISSING, MIGRATION_SEMANTICS_UNVERIFIED, PROVENANCE_LOSS, DOWNSTREAM_CORRECTION_OPEN, ROLLBACK_LINEAGE_INCOMPLETE, PARALLEL_VERSION_ROUTING_AMBIGUOUS, IDENTITY_OVERCLAIM, APPROVAL_SCOPE_MISMATCH, OWNER_ROUTING_MISSING, EVOLUTIONARY_VERDICT_SCOPE_LIMITED.

## 13. Research-derived principles and limitations

- Software architecture evolution research distinguishes persistent elements across architectural versions from newly introduced, removed, split, merged or replaced elements. Evolutionary identity is a relation that must be modeled across time, not inferred from naming alone.
- Reflective and self-modeling software research motivates explicit runtime models, change representations and accessible history. It also warns that the system's ability to inspect itself and the trustworthiness of its introspection are separate engineering questions.
- Self-model research in embodied AI includes body/state, capability, memory, action and identity representations. AL-390 borrows the need for explicit state and capability lineage, not claims about human-like self-awareness.
- Lifelong/open-ended learning research emphasizes contextual memory, adaptation and evaluation over extended operation, while also identifying substantial unresolved engineering challenges.
- Research on self-evolving embodied AI reports that architecture/model self-evolution remains comparatively immature, with unresolved guarantees for stability, safety, convergence and alignment. This supports a strict distinction between proposed evolution and verified deployed improvement.
- Model-based systems engineering's digital-thread work highlights versioning and semantic interoperability across heterogeneous models; file or schema versioning alone does not guarantee semantic interoperability.
- No cited work proves that technical version lineage establishes subjective continuity or consciousness.

## 14. Acceptance criteria

1. Every comparison is pinned to exact immutable before/after snapshots.
2. Component correspondence supports one-to-one, split, merge, replacement, retirement and unresolved states.
3. Stable names and code similarity never prove semantic identity by themselves.
4. Capability continuity is evaluated against exact contracts, domains, dependencies, permissions and environments.
5. Newly discovered capabilities are separated from newly implemented capabilities.
6. Evidence invalidation is explicit and historical evidence is never erased.
7. Migration checks preserve semantic meaning, not merely data counts or hashes.
8. Intentional narrowing is separated from accidental regression.
9. Rollback and parallel-version history remain append-only and auditable.
10. All approvals, deployments, merges and migrations remain owned by canonical subsystems.
11. No self-modification, migration, capability test, deployment, rollback or canonical write is performed by AL-390.

## 15. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
