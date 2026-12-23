# AL-AR04-272-76 — Dependency Impact Analysis and Governed Revalidation Routing

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Predecessors:** AL-272-65, AL-272-67, AL-272-69–75  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** architecture specification added to the existing draft branch  
**Implementation:** PARTIAL — bounded historical manifest-version enumeration, exact ObjectRef dependency index, intra-DID derivation impact propagation, bounded inter-DID traversal, exact dependent-DID body verification, and read-only impact orchestration added; manifest enumeration from persisted storage, assessment persistence and governed routing NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Execution:** NOT_RUN

## 1. Purpose

AL-272-75 creates immutable assessments of the present owner-visible state of exact source revisions. AL-272-76 answers the next, separate question: which persisted scientific dossiers and derived conclusions depend on a source whose assessment changed, and which canonical owner or specialist should review the impact?

This stage is a read-only dependency analysis followed by persistence of a new candidate impact-assessment record. It does not change a DID, manifest, source object, claim, theory, hypothesis or prior assessment. It does not determine that a dependent claim is false merely because one source changed.

**Core rule:** a source-state change creates a dependency-review obligation, not an automatic truth-value change.

## 2. Research basis and engineering interpretation

- W3C PROV-O models provenance through entities, activities and agents, with explicit usage, generation, derivation and responsibility relations. AL-272-76 uses this as a conceptual reference for source-to-derivation-to-output traces while retaining IThink's owner-qualified ObjectRef and typed algorithm contracts: https://www.w3.org/TR/prov-o/
- W3C PROV Primer explains that revisions are distinct entities and that derivation links can preserve the relationship between a previous entity and a new one. This supports exact-revision traversal rather than stable-ID-only dependency matching: https://www.w3.org/TR/prov-primer/
- DataCite recommends explicit version relations such as IsNewVersionOf and IsPreviousVersionOf for major resource versions. AL-272-76 therefore preserves exact revision identity and never silently retargets a dependency to a newer version: https://support.datacite.org/docs/versioning
- Crossref documents separate correction/retraction records linked to the work they update, preserving the scholarly record rather than invisibly replacing it: https://www.crossref.org/documentation/register-maintain-records/maintaining-your-metadata/registering-updates
- RFC 9110 distinguishes 404 (which does not establish whether absence is temporary or permanent) from 410 (Gone). IThink must not infer revocation or deletion from a generic not-found response: https://www.rfc-editor.org/rfc/rfc9110.html

These standards provide provenance and versioning patterns; they do not prove source authenticity, scientific truth or the validity of any affected conclusion.

## 3. Ownership and reuse

- AL-050 remains the canonical owner of source identity and source provenance.
- AL-272-71 OwnerAdapterRegistry remains the exact owner-resolution boundary.
- AL-272-74 provenance manifests remain the authoritative local record of each DID's exact owner-qualified input references.
- AL-272-75 source assessments remain the authoritative record of what was observed during one revalidation.
- AL-272-65 owns the broader scientific dependency and invalidation semantics.
- AL-272-67 owns DID explanatory graph semantics; AL-272-69 owns structural validation.
- AL-272-38, AL-272-40 and AL-272-42 retain causal, statistical and deductive validation ownership respectively.
- AL-131 retains hypothesis lifecycle and promotion authority.

No second provenance registry, dependency database, graph store, owner registry, queue service or SQL table is introduced. Existing Memory Core records and version tables are queried through a bounded read-only repository projection. New impact assessments are persisted with the existing MemoryRepository::storeRecord() transaction.

## 3. Input contract

The request contains exactly:
- exact assessment_ref (owner memory_core, type source_provenance_assessment, stable ID and positive revision);
- impact_assessment_id;
- existing Memory Core namespace;
- explicit UTC assessed_at;
- explicit actor_id;
- bounded max_manifest_versions and max_dependency_nodes policy values, selected from supported fixed ceilings.

The assessment is resolved at its exact revision. The resolver recomputes its canonical SHA-256 and checks record type, stable ID and revision. The assessment's exact manifest_ref, manifest hash and source findings are verified against the exact manifest revision before graph traversal.

No caller-supplied affected DID list, dependency edge, review route, is_invalid, is_safe, or truth boolean is accepted. All direct dependencies are derived from persisted manifests and exact ObjectRef equality.

## 4. Dependency model

### 4.1 Direct dependency

A DID revision directly depends on a source revision only when one of its exact AL-272-74 manifest input ObjectRefs equals the changed source ObjectRef field-by-field:

owner_id + object_type + stable_id + revision_id

Stable-ID-only, hash-only, title-only, URI-only and floating-reference matches are forbidden.

The matching manifest input also supplies the bound node_id, request_id, epistemic type and role. Those values are carried into the impact trace; they are not reconstructed from display text.

### 4.2 Historical manifest enumeration

The analysis must inspect every persisted version of each provenance-manifest record, not only its current head. Add a read-only MemoryRepository query over the existing memory_records and memory_record_versions tables to enumerate exact (record_id, version_no, content_hash, record_type) tuples for derived_insight_provenance_manifest, in deterministic order and under a hard result limit. Each candidate is then loaded by exact revision and its canonical content hash is independently recomputed.

This is a read-only query over existing schema. It does not add a table, index migration, relation, projection or new registry. If the repository cannot enumerate all versions within the declared budget, the result is DEPENDENCY_SCAN_INCOMPLETE; it must never silently claim a complete closure.

### 4.3 Intra-DID derivation impact

For each directly or transitively affected DID revision:
1. Match the affected manifest input binding to its exact persisted graph node.
2. Build the derivation dependency graph from AL-272-69 derivation_steps.
3. Propagate affectedness only from premise node IDs to each step's output node ID.
4. Repeat in topological order until no new output node is added.
5. Preserve the exact affected input IDs, node IDs, derivation-step IDs and output node IDs.
6. Do not propagate across CONTRADICTS, REVIEWED_BY, ANALOGOUS_TO or other non-derivation edges merely because they touch an affected node.

This identifies which derived conclusions have a derivation path from the changed input. It does not assert those conclusions are false or scientifically invalid.

### 4.4 Inter-DID transitive impact

A DID revision may itself be used as an exact input by another DID. After identifying an affected DID output reference, search the manifest-version index for exact input references to that dossier ObjectRef. Continue breadth-first traversal with visited keys composed of the full exact ObjectRef tuple.

The traversal must:
- preserve each path and each intermediate DID revision;
- distinguish multiple independent paths;
- detect cycles and report them as graph-integrity findings;
- avoid duplicate expansion of an already visited exact ObjectRef;
- never substitute a newer DID revision;
- stop at explicit depth, node and manifest-version ceilings;
- report partial closure when any ceiling is reached.

A stable DID ID at revision 2 is not interchangeable with revision 3. A dependency on revision 2 remains historically attached to revision 2.


## 4.5 Implemented intra-DID propagation component

`Analysis/DerivationImpactAnalyzer.php` implements a bounded, deterministic graph-reachability pass over the dossier's declared `nodes` and `derivation_steps`:

1. It accepts only list-shaped node, step and affected-input collections, validates positive bounded visit budgets, and rejects malformed container contracts.
2. It indexes unique node and step identifiers. Steps with unknown premises or outputs are excluded from propagation and reported as graph findings; duplicate identifiers are not silently overwritten.
3. It propagates each affected input origin independently through the directed premise-to-output relation. A step is impacted when at least one of its declared premises is reachable from an affected input; this is a dependency-impact rule, not a claim that the inference is invalid.
4. It preserves all affected premise nodes for a given input origin and derivation step, including the case where two independently affected premises enter the same multi-premise inference.
5. It preserves independent input origins and separate derivation paths; visited (step, origin) pairs prevent cycles from causing unbounded propagation.
6. It applies explicit node-visit and step-visit budgets. Budget exhaustion returns `ANALYSIS_INCOMPLETE`, never a complete closure.
7. It detects exact cyclic strongly connected components using iterative Kosaraju traversal, avoiding recursion depth dependence and avoiding labeling merely downstream nodes as members of a cycle.
8. It returns sorted affected nodes, steps, paths, counts and diagnostics, with `scientific_validation=NOT_PERFORMED` and `claim_truth_changed=false`.

This component deliberately does not resolve source owners, load dossiers, traverse manifest dependencies between DIDs, persist impact assessments or dispatch review. Those remain separate orchestration responsibilities. Test coverage is authored in `tests/al272_76_derivation_impact_analyzer.php`; it has NOT_RUN.


## 4.6 Implemented inter-DID traversal component

`Analysis/InterDossierImpactTraversal.php` consumes the dependency index produced by `ExactDependencyIndex` and traverses exact DID-to-DID references:

1. Seeds must be exact owner-qualified `derived_insight_dossier` ObjectRefs with positive integer revisions. No stable-ID-only lookup or revision coercion is accepted.
2. A dependent DID is discovered only when its exact four-field ObjectRef is the input key of a verified manifest binding. A newer or older revision is a different graph node.
3. The traversal discovers each exact DID node once and records each distinct dependency edge with its exact manifest record/revision/hash and bound input node/request identifiers.
4. Graph discovery and path enumeration are separate. After bounded graph discovery, all node-simple seed-to-dependent paths are enumerated over the discovered graph. This preserves alternate routes even when a shared downstream DID was already expanded through another route.
5. Node-simple path enumeration prevents cycles from creating infinite path families. Iterative strongly connected component detection identifies exact cyclic DID revision nodes.
6. Independent limits bound depth, unique nodes, edges and path count. Any reached ceiling returns `TRAVERSAL_INCOMPLETE`; no partial result is represented as a complete closure.
7. A conflicting or malformed dossier content-hash claim is reported as an unresolved graph finding. The manifest's claimed dossier hash is not itself proof that the DID body was loaded or verified; the future orchestration service must load each discovered DID at its exact revision and recompute its canonical hash before accepting its content.
8. The result explicitly reports `scientific_validation=NOT_PERFORMED`, `claim_truth_changed=false` and `revision_substitution=FORBIDDEN`.

The component is read-only and does not persist assessments, route owner reviews or perform source revalidation. Its test plan is authored in `tests/al272_76_inter_dossier_impact_traversal.php`; it has NOT_RUN.


## 4.7 Implemented exact DID resolution and assessment orchestration

Three components establish the exact-read boundary:

- `ExactObjectRevisionReader` defines the owner adapter contract. An adapter must return the requested immutable revision or an explicit non-success status; it must never silently return a current head.
- `MemoryCoreExactObjectRevisionReader` reads `MemoryRepository::getRecord(stable_id, revision_id)` and returns the exact record identity, type, version, stored hash and body. Other owners require separately registered adapters; no network or owner lookup is invented by this component.
- `ExactDependentDossierResolver` validates the four-field DID ObjectRef, returned record identity/type/revision, canonical body hash, and the manifest-pinned dossier hash. Any missing owner, missing revision, envelope mismatch or hash mismatch returns `EXACT_REVISION_UNRESOLVED`; no fallback revision is attempted.

`DependencyImpactAssessmentService` composes the bounded inter-DID traversal with exact body resolution for every discovered node. It reports a complete assessment only when the graph closure is complete and every discovered exact DID revision has been verified. Otherwise it reports `DEPENDENCY_IMPACT_ASSESSMENT_INCOMPLETE` with explicit unresolved records and diagnostics. Verified bodies are not copied into the aggregate assessment result; only exact references, hashes and verification metadata are retained.

The service is read-only: `persistence=NOT_ATTEMPTED`, `owner_review_routing=NOT_PERFORMED`, `scientific_validation=NOT_PERFORMED`, `claim_truth_changed=false`, and `canonical_promotion=NOT_PROMOTED`. It does not yet enumerate manifest versions from Memory Core itself; it consumes an index whose exact manifest revisions have already been loaded and hash-verified by its caller.

Focused tests are authored in `tests/al272_76_exact_dependent_dossier_resolver.php` (8 assertions) and `tests/al272_76_dependency_impact_assessment_service.php` (6 assertions); both are NOT_RUN.

## 5. Source-state interpretation

AL-272-76 consumes AL-272-75 statuses without collapsing them:

| AL-272-75 finding | Impact classification | Default routing |
|---|---|---|
| SOURCE_CONTENT_HASH_MISMATCH / SOURCE_INTEGRITY_FAILURE | INTEGRITY_REVIEW_REQUIRED | source owner + affected DID specialist |
| SOURCE_REVOKED | SOURCE_STATUS_REVIEW_REQUIRED | source owner + affected DID specialist |
| SOURCE_ACCESS_REVOKED | ACCESS_REVIEW_REQUIRED | source owner; affected specialist only where policy permits |
| PINNED_REVISION_NOT_FOUND | AVAILABILITY_REVIEW_REQUIRED | source owner; do not infer deletion |
| OWNER_REVISION_REGRESSION | OWNER_CONTRACT_REVIEW_REQUIRED | source owner + platform maintainer |
| SOURCE_REVISION_SUPERSEDED / SOURCE_SET_CHANGED | NEWER_REVISION_AVAILABLE | affected DID specialist; compare revisions, do not replace |
| OWNER_UNAVAILABLE / OWNER_ADAPTER_NOT_REGISTERED / REVALIDATION_INCOMPLETE | REVALIDATION_INCOMPLETE | retry/recovery owner; no scientific invalidation |
| PINNED_REVISION_INTACT_CURRENT_HEAD_UNKNOWN | CURRENT_HEAD_UNKNOWN | owner metadata follow-up; no currentness claim |
| ALL_PINNED_SOURCES_CURRENT | NO_SOURCE_CHANGE_DETECTED | no mandatory review generated |

A source status is evidence about owner-visible state, not evidence that a scientific proposition is true or false. An unavailable source is not revoked. A newer revision is not automatically superior. A matching hash is not scientific validation.

## 6. Review routing

For each affected dossier, derive review obligations from the exact DID revision:
- CAUSAL derivation → AL-272-38;
- STATISTICAL derivation → AL-272-40;
- DEDUCTIVE derivation → AL-272-42;
- other derivations → the explicitly declared validation_owner and review requirements in the dossier;
- source identity, withdrawal and rights questions → canonical source owner AL-050 or the exact owner from the source ObjectRef;
- hypothesis lifecycle decisions → AL-131.

Routes are proposals only. Each route records target owner/competency, exact affected DID and node/step references, triggering source assessment, reason code, requested review type, access constraints, and whether a human or owner decision is mandatory.

No email, network call, task dispatch, approval request, canonical mutation, claim demotion or automatic rerun occurs in this stage. A later dispatcher must separately validate authority, recipient, scope and approval.

## 7. Impact assessment record

Persist one new candidate Memory Core record of type dependency_impact_assessment, with:
- exact AL-272-75 assessment ObjectRef and content hash;
- exact source manifest ObjectRef and hash;
- assessed timestamp and actor;
- deterministic source-trigger list;
- exact manifest-version scan bounds and completeness state;
- direct and transitive affected DID ObjectRefs and hashes;
- source-to-input-to-node-to-derivation-step-to-output paths;
- per-DID impact classification;
- review-route proposals and owner references;
- unresolved, inaccessible, cyclic and budget-truncated branches;
- deterministic counts and canonical SHA-256;
- scientific_validation=NOT_PERFORMED;
- canonical_promotion=NOT_PROMOTED;
- dossier_mutation=NOT_ATTEMPTED;
- execution_authorization=NOT_AUTHORIZED.

The assessment contains references, hashes, node/step identifiers and bounded diagnostics only. It never copies external source payloads or duplicates DID bodies. Exact read-back verifies the persisted assessment revision and hash. Identical retries are idempotent; reuse of the assessment ID with different content is an identity conflict. A later analysis receives a new ID.

## 8. Determinism, resource and failure rules

- All exact ObjectRefs use strict four-field identity and positive integer revisions.
- All manifests and dossier versions are loaded by exact revision.
- Manifest versions, findings, impacted DIDs, paths, routes and status counts are deterministically sorted.
- Traversal is iterative; no recursive call-stack traversal.
- No wall-clock reads, random identifiers, network calls or hidden retries.
- Configured ceilings are positive bounded integers and cannot exceed absolute policy limits.
- A budget limit yields an explicit partial result, never a complete closure.
- Invalid canonical hashes, duplicate version keys, malformed manifests, mismatched dossier hashes and broken exact references are integrity failures.
- A malformed branch does not erase findings from other branches.
- If the exact AL-272-75 assessment or manifest cannot be verified, no impact assessment is persisted.
- If dependency enumeration is incomplete, a candidate partial assessment may be persisted only with closure_status=INCOMPLETE and an explicit unresolved frontier. It cannot be labelled complete.

## 9. Public algorithm

DependencyImpactAssessmentService::assess(array $request): array

1. Validate the exact request field set and all fixed policy ceilings.
2. Resolve and rehash the exact AL-272-75 assessment record.
3. Resolve and rehash its exact AL-272-74 manifest record.
4. Verify assessment-to-manifest identity and source-finding bindings.
5. Select source findings requiring impact analysis; preserve all other findings as non-triggering context.
6. Enumerate exact versions of all provenance-manifest records through a bounded read-only MemoryRepository query.
7. Load each manifest by exact revision; verify its stored hash and closed schema.
8. Build an index keyed by canonical exact ObjectRef hash, retaining every manifest version.
9. Find direct DID dependencies for each triggering source ObjectRef.
10. Load each exact DID revision and verify its dossier hash against the manifest.
11. Bind changed input rows to exact DID node IDs.
12. Propagate impact through derivation steps from premises to outputs in topological order.
13. Add the DID's exact output ObjectRef to the breadth-first frontier.
14. Find downstream DID revisions that use that exact output ObjectRef.
15. Repeat until the frontier is empty or a declared bound is reached.
16. Preserve distinct paths, multiple triggers and independent supporting inputs; do not deduplicate semantically distinct paths.
17. Classify each affected DID by source status, derivation reachability and closure completeness.
18. Derive owner/specialist review proposals from declared validation ownership.
19. Sort all output collections deterministically and calculate canonical digest.
20. Persist one candidate impact assessment with MemoryRepository::storeRecord().
21. Read back the exact assessment revision and verify its canonical hash.
22. Return a receipt with explicit completeness, persistence, scientific-validation and authorization states.

## 10. Explicit non-goals

AL-272-76 does not decide truth, invalidate claims, revise DIDs, replace sources, select newer revisions, execute derivations, rerun statistical/causal/formal validation, change hypothesis lifecycle, create owner records, send review requests, access restricted source payloads, create a dependency SQL table, or grant execution/promotion authority.

## 11. Acceptance invariants

1. Only an exact verified AL-272-75 assessment is accepted.
2. Its exact AL-272-74 manifest reference and hash are verified.
3. Direct dependency requires full ObjectRef equality.
4. Historical manifest versions are enumerated, not just current heads.
5. Every manifest version is loaded and rehashed by exact revision.
6. Every DID is loaded and rehashed by exact revision.
7. No current/latest revision substitution occurs.
8. Every affected input maps to the exact DID node ID.
9. Derivation propagation follows premise-to-output direction only.
10. Non-derivation edges do not create false impact paths.
11. Inter-DID traversal preserves exact revisions.
12. Cycles are reported and bounded.
13. Multiple independent paths remain distinguishable.
14. Missing branches remain explicit.
15. Budget exhaustion never yields COMPLETE.
16. Source unavailable is not treated as revoked.
17. Superseded is not treated as invalidated.
18. Hash match is not treated as scientific truth.
19. Review routes preserve canonical owner boundaries.
20. No review is automatically dispatched.
21. No DID, manifest or source record is mutated.
22. No source payload is copied into the impact assessment.
23. One new candidate assessment is persisted through existing Memory Core.
24. Exact read-back verifies assessment identity and hash.
25. Duplicate assessment identity with different content is rejected.
26. No SQL table or parallel dependency registry is created.
27. Scientific validation remains NOT_PERFORMED.
28. Canonical promotion remains NOT_PROMOTED.
29. Dossier mutation remains NOT_ATTEMPTED.
30. Execution authorization remains NOT_AUTHORIZED.

## 12. Implementation and verification state

Repository foundation partially implemented: MemoryRepository::listRecordVersionsByType() provides bounded, deterministic, read-only enumeration of exact historical record versions filtered by record type and namespace. Analysis::ExactDependencyIndex builds a deterministic index keyed by the SHA-256 of the canonical four-field ObjectRef and independently rehashes each supplied manifest content before indexing. Analysis::DerivationImpactAnalyzer performs bounded, origin-aware intra-DID derivation reachability and exact strongly connected component detection. Hash-mismatched or structurally incomplete manifests are excluded and reported; duplicate exact manifest revisions and malformed ObjectRefs fail closed. Focused test files for enumeration, exact matching and derivation propagation are authored. automatic persisted manifest enumeration, candidate assessment persistence/read-back, governed review routing and full EXP-200 fixtures remain NOT_IMPLEMENTED. EXP-200 is NOT_STARTED. PHP lint/tests are NOT_RUN; all focused test files have NOT_RUN. GitHub Actions/CI are NOT_INVOKED.


## 13. AL-272-77 routing hand-off

The next stage is specified in [AL-AR04-272-77 — Governed Impact Review Routing](00AR-04_AL-AR04-272-77_GOVERNED_IMPACT_REVIEW_ROUTING.md). The exact dependent-DID resolver now exposes a bounded routing declaration projection only after the DID body's exact revision and canonical hash are verified. AL-272-77 consumes that projection to propose canonical-owner and competency-bound review obligations. It does not dispatch them or change scientific truth.

The current AL-272-76 runtime service still consumes a prebuilt dependency index. Persisted manifest enumeration, impact-assessment persistence/read-back and the full EXP-200 run remain outstanding. The inter-DID traversal now retains edge IDs in emitted edge records so each path edge reference can be resolved without reconstructing identity.
