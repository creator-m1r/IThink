# AL-AR04-404 — Manufacturing Engineering Configuration Baseline & Release Concordance Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-403 · **Type:** read-only cross-owner engineering configuration assurance audit  
**Research dossier:** 103 · **Validation plan:** EXP-317 (84 scenarios)  
**Maturity:** L1 specification. No PLM/CAD/ERP/MES/QMS connector, configuration ledger, BOM reconciler, drawing parser, effectivity engine, change workflow, document release service, manufacturing authorization or production write path is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-404 audits whether a manufactured product's approved engineering configuration is unambiguously identified and remains concordant across the authoritative product definition and the lifecycle representations that plan, procure, manufacture, inspect, deliver, service and maintain it.

The audit is concerned with **configuration identity and release concordance**, not with running an engineering-change process. It answers:

> For this exact product, serial/lot, configuration baseline and lifecycle time, do the released product definition, engineering drawings/models, BOM, specifications, routing, work instructions, tooling/NC/software configuration, inspection plans, purchased-part requirements, as-built evidence and as-maintained records describe a mutually compatible and authorized configuration? If they differ, can IThink locate the exact mismatch, applicability boundary, unresolved object population and responsible owner without inventing equivalence or authorizing production?

The audit must distinguish the configuration that was designed, approved, planned, procured, built, inspected, delivered and subsequently modified. A current document revision cannot be projected backwards onto historical units without explicit effectivity and transition evidence.

AL-404 is read-only. It does not create or approve engineering changes, release drawings, modify CAD/BOM/routing, generate NC programs, select substitutes, authorize deviations, resolve engineering design questions, stop production, release product or declare regulatory compliance.

## 2. Canonical ownership and non-duplication

| Existing owner | Canonical responsibility | AL-404 contract |
|---|---|---|
| AL-330 | Governed change/revision lifecycle, impact orchestration, approval, commit and rollback coordination | Consumes change-case, baseline, impact and approval receipts; does not implement a second ECO/change workflow |
| AL-355 | Cross-process dependency graph integrity and incremental reassessment | Consumes dependency-closure and impact-completeness receipts; does not traverse/rebuild generic dependency graphs |
| AL-065 / AL-272-76 | Knowledge validity dependencies, impact propagation and governed revalidation routing | Consumes impact/revalidation receipts; does not implement general dependency propagation |
| AL-066 | Knowledge change transactions, consistency barriers, commit and recovery | Consumes transaction/consistency receipts; does not coordinate writes or commit |
| AL-367 | Downstream knowledge exposure and correction obligations | Consumes exposure/correction receipts for previously distributed information |
| AL-403 | Manufacturing nonconformance genealogy, containment, disposition, corrective-action effectiveness | Consumes nonconformance/corrective-action cases and verifies configuration evidence links; does not replace CAPA lifecycle |
| AL-400 / AL-401 / AL-402 | Measurement applicability, item conformity decision rules, process stability/capability | Consumes measurement, conformity and process evidence; does not recompute those assessments |
| AL-340 / AL-343 | Claim/evidence lineage and representation continuity | Consumes provenance and continuity receipts |
| AL-130 | Provenance, trace and deterministic replay | Consumes immutable source/change/execution receipts |
| AL-107 | Uncertainty and unknown semantics | Uses typed uncertainty; does not reinterpret missing configuration data as certainty |
| AL-386 | Evidence-to-decision governance and risk acceptance authority | Consumes approval/authority records; cannot grant engineering authority |
| CAD/PLM/PDM/ERP/MES/QMS/CMMS and engineering document owners | Canonical records, native data, revision semantics and lifecycle events | Remain authoritative systems; AL-404 does not replace their schemas or write paths |

**AL-404 owns only:** read-only reconciliation of configuration baselines and their released engineering representations; cross-artifact identity/revision/effectivity concordance; lifecycle-state correspondence among as-designed/as-planned/as-procured/as-built/as-inspected/as-delivered/as-maintained configurations; and exact mismatch/unknown/authority findings.

**Explicitly not owned:** generic change-request lifecycle, approval orchestration, dependency graph traversal, document editing, geometric CAD validation, design optimization, BOM authoring, process planning, product conformity calculations, manufacturing execution, quality disposition or regulatory certification.

## 3. Core distinctions

1. **Configuration item vs document:** an item is a controlled product/system element; a drawing, model, BOM or instruction describes some aspects of it. One document may describe many items; one item may have many documents.
2. **Document revision vs configuration revision:** a drawing revision does not automatically identify the complete product configuration.
3. **Approved baseline vs latest available file:** newest timestamp or revision label does not prove approved/released status.
4. **As-designed vs as-planned vs as-built:** design intent, production plan and actual produced state are different claims.
5. **As-built vs as-inspected:** inspection evidence describes observed verification, not the complete build configuration by itself.
6. **As-delivered vs as-maintained:** delivery configuration may differ legitimately after service modifications, repairs, retrofits or approved substitutions.
7. **Current configuration vs historical configuration:** a current baseline cannot rewrite the configuration that existed at an earlier time.
8. **Revision sequence vs effectivity:** revision order alone does not determine which serials/lots or production dates a revision applies to.
9. **Effective date vs release date vs implementation date:** publication, applicability and actual deployment are distinct temporal events.
10. **Engineering BOM vs manufacturing BOM vs service BOM:** different structures may be valid views, but their mappings and intended use must be explicit.
11. **BOM quantity vs installed quantity:** planned quantities do not prove actual consumption or installation.
12. **Part-number equality vs interchangeability:** identical identifiers or similar geometry do not prove functional, material, safety or regulatory interchangeability.
13. **Approved substitute vs ad-hoc substitution:** substitution requires an explicit scoped authorization and applicable conditions.
14. **Deviation/waiver/concession vs baseline revision:** a scoped exception does not silently rewrite the approved baseline.
15. **Temporary deviation vs permanent design change:** expiry and serial/lot/time scope must remain visible.
16. **CAD model vs drawing:** model geometry, drawing views, annotations, PMI, tolerances and manufacturing definitions may have different release states.
17. **Geometric similarity vs semantic equivalence:** geometric overlap does not establish material, tolerance, heat treatment, surface finish, fit, function or inspection equivalence.
18. **Native CAD feature tree vs neutral exchange representation:** export/import can lose constraints, feature history, PMI, units, coordinate frames or metadata.
19. **BOM correctness vs process-plan correctness:** a correct parts list does not prove correct assembly sequence, tooling or operation conditions.
20. **Process-plan revision vs machine-executed program:** a released instruction may not match the program actually loaded on equipment.
21. **Inspection plan vs inspection execution:** a valid plan does not prove that the correct revision was used or the required checks were performed.
22. **Supplier drawing/specification vs internal design authority:** supplier documentation is not automatically an approved internal baseline.
23. **Configuration completeness vs configuration correctness:** every expected file may exist while one or more files are semantically inconsistent.
24. **Revision compatibility vs interface compatibility:** matching revision labels do not prove mating parts, electrical/software interfaces or functional envelope compatibility.
25. **Serial effectivity vs lot effectivity:** item-level and batch-level applicability are different scopes.
26. **Retrofit applicability vs new-production applicability:** a change applicable to new builds may require a separate retrofit kit/instruction for installed products.
27. **Software/firmware version vs hardware revision:** software compatibility must be tied to hardware, bootloader, parameter set and configuration constraints.
28. **Tooling/fixture revision vs product revision:** tooling configuration may constrain or alter the produced result and must be bound to exact operation/effectivity.
29. **Configuration audit vs product acceptance:** this audit checks configuration concordance, not whether the product passes all acceptance requirements.
30. **Mismatch detected vs mismatch dispositioned:** identifying a discrepancy does not authorize its resolution.
31. **Missing evidence vs evidence of no change:** absent records cannot establish that the released configuration remained unchanged.
32. **Configuration status accounting vs source-of-truth mutation:** a read-only audit report is not a new canonical configuration ledger.
33. **Approval record vs competent approval:** signature presence does not prove scope, delegation, competency, validity or authority.
34. **Released-for-manufacture vs released-for-service:** lifecycle release states must not be conflated.
35. **Part revision vs material/process revision:** identical part number may hide changes in material, process, supplier, software or critical characteristics.
36. **Engineering baseline vs legal/regulatory technical file:** their controlled scopes and obligations may overlap but are not interchangeable.

## 4. Formal audit inputs

These are logical read-only input contracts, not new canonical PLM/PDM schemas.

### 4.1 Configuration item
`CI = (item_id, item_type, namespace, parent_refs, function, criticality_owner, lifecycle_state, identity_authority, source_epoch)`

### 4.2 Configuration baseline
`CB = (baseline_id, product_id, baseline_kind, revision, approval_ref, release_state, valid_from, valid_until, effectivity_rule_ref, configuration_item_manifest, supersedes_ref, source_snapshot, provenance)`

### 4.3 Configuration information artifact
`CA = (artifact_id, artifact_kind, title, revision, content_fingerprint, native_format, units, coordinate_frame, language, release_state, baseline_refs, item_refs, applicability, approval_ref, source_system, source_epoch, provenance)`

Artifact kinds may include requirements, specifications, CAD models, drawings, PMI, engineering BOM, manufacturing BOM, service BOM, routing, work instructions, NC/CAM programs, robot programs, PLC/firmware, parameter sets, tooling/fixture definitions, inspection plans, supplier documents, maintenance instructions and service bulletins.

### 4.4 Effectivity contract
`EF = (effectivity_id, item_or_baseline_ref, serial_ranges, lot_ranges, date_time_interval, site, line, route, customer, market, jurisdiction, software_hardware_constraints, transition_rule, authority_ref, exceptions)`

Every omitted dimension is explicitly NOT_SPECIFIED, NOT_APPLICABLE or UNKNOWN; it is never filled by inference from neighboring revisions.

### 4.5 Lifecycle configuration observation
`LO = (object_ref, lifecycle_stage, observed_configuration_manifest, event_time, location, operation_or_delivery_ref, source_receipts, completeness, verification_status)`

Stages: AS_DESIGNED, AS_APPROVED, AS_PLANNED, AS_PROCURED, AS_KITTED, AS_BUILT, AS_INSPECTED, AS_DELIVERED, AS_INSTALLED, AS_MAINTAINED, AS_MODIFIED, AS_RETIRED.

### 4.6 Deviation/substitution record
`DS = (record_id, affected_items, affected_characteristics, baseline_ref, substitute_or_deviation_ref, rationale, approval_ref, scope, conditions, expiry, implementation_events, closure_or_reversal)`

## 5. End-to-end audit procedure

1. Pin product/system identity, requested lifecycle stage, serial/lot/site/customer scope and audit time.
2. Resolve canonical configuration-item owners and source-system snapshot tokens.
3. Identify the exact approved baseline applicable to the requested product and time.
4. Verify baseline identity, revision, approval, release state, supersession and validity interval.
5. Enumerate configuration items included in that baseline; preserve hierarchy and interface relationships.
6. Resolve each artifact to exact item(s), baseline(s), revision, content fingerprint and native source.
7. Verify that every artifact's release state is compatible with its intended lifecycle use.
8. Distinguish current/latest artifacts from artifacts actually applicable to the historical unit or operation.
9. Resolve effectivity rules by serial, lot, date/time, site, line, customer, market and jurisdiction where required.
10. Detect overlapping, contradictory, missing or discontinuous effectivity ranges.
11. Reconcile engineering BOM, manufacturing BOM and service BOM as distinct views with explicit mappings.
12. Compare item identity, quantity, unit, reference designator, alternate, phantom/kit semantics and parent-child structure.
13. Verify substitutions and alternate parts against explicit approval, conditions and effectivity.
14. Reconcile drawing/model/PMI/specification identity, revision, units, coordinate frame and release status.
15. Check whether neutral exports and derivative files preserve required metadata and semantic content; missing metadata is not assumed preserved.
16. Reconcile requirements and critical characteristics to their controlled definition and verification artifacts.
17. Reconcile process routing and work instructions with the approved product/process baseline and relevant change receipts.
18. Reconcile NC/CAM/robot/PLC/firmware/parameter versions with machine, tooling, fixture, product and operation applicability.
19. Reconcile inspection plans and actual inspection execution against the exact product and process revision.
20. Reconstruct as-procured and as-kitted configurations from supplier/receiving/warehouse/kit events.
21. Reconstruct as-built configuration from actual consumption, installation, rework, replacement and operation records.
22. Reconstruct as-inspected configuration and link inspection evidence to the exact build state.
23. Reconstruct as-delivered/as-installed/as-maintained states from owner-issued delivery, installation and service events.
24. Compare lifecycle-stage manifests without assuming they must be identical; classify permitted and unexplained differences.
25. Verify deviation, waiver, concession and substitute records for exact item, characteristic, authority, conditions, time and expiry.
26. Verify change-control receipts from AL-330 and dependency-impact receipts from AL-355/AL-065/AL-272-76 without repeating their work.
27. Verify configuration transaction/consistency receipts from AL-066 where multiple stores or artifacts changed.
28. Verify historical exposure/correction receipts from AL-367 and nonconformance context from AL-403 where applicable.
29. Check that approvals belong to competent, delegated authorities and cover the exact revision/effectivity/scope.
30. Identify stale, withdrawn, superseded, duplicate, orphaned, conflicting or unapproved artifacts.
31. Check that all consumers use a consistent baseline snapshot at the point of production, inspection, delivery or service.
32. Preserve unknown or inaccessible systems and incomplete manifests; do not infer concordance from partial visibility.
33. Build exact mismatch paths: product → configuration item → artifact → revision/effectivity → lifecycle event → downstream consumer.
34. Produce bounded concordance findings and route each issue to its canonical owner; do not edit or release configuration.
35. Retain the exact source snapshot, hashes, timestamps, authority receipts, assumptions and audit limits for replay.

## 6. Algorithms AL404.01–AL404.36

### AL404.01 — Pin product configuration audit scope
Resolve product/system, serial/lot, site, line, lifecycle stage, customer/market and as-of time. Reject unbounded requests where the missing scope changes applicability.

### AL404.02 — Resolve canonical configuration-item identity
Resolve exact item identity, namespace, owner, item kind and parent-child structure. Similar names or CAD geometry do not merge identities.

### AL404.03 — Pin approved configuration baseline
Resolve baseline ID, revision, approval, release state, validity and supersession. Latest file timestamp is not an approval signal.

### AL404.04 — Verify baseline manifest completeness
Compare declared baseline manifest with the owner-issued item/artifact inventory. Missing manifest segments remain unknown, not empty.

### AL404.05 — Verify configuration-item hierarchy and interfaces
Consume owner-defined structure and interface records; verify endpoints and exact revisions without inventing missing dependencies.

### AL404.06 — Bind artifacts to configuration items
Resolve drawing/model/BOM/specification/routing/instruction/program/inspection artifact to exact item, baseline and source revision.

### AL404.07 — Verify artifact identity and content fingerprint
Check stable artifact identity, native source, fingerprint, format and version. Same filename or revision label with different content is a conflict.

### AL404.08 — Verify release-state compatibility
Check draft, review, approved, released, superseded, withdrawn and obsolete states against intended lifecycle use.

### AL404.09 — Resolve temporal and serial/lot effectivity
Evaluate owner-declared effectivity over serial/lot/date/site/line/customer/market/jurisdiction and hardware/software constraints.

### AL404.10 — Detect effectivity gaps and overlaps
Find uncovered intervals, contradictory ranges, ambiguous boundaries, time-zone errors and conflicting parallel applicability.

### AL404.11 — Reconcile engineering/manufacturing/service BOM views
Compare distinct BOM purposes and mappings; never assume one BOM is a universal replacement for the others.

### AL404.12 — Verify BOM structure and quantity semantics
Check item identity, units, quantities, reference designators, alternates, phantom/kit treatment, parent-child relation and revision binding.

### AL404.13 — Verify substitute and interchangeability evidence
Require owner-issued equivalence/approval evidence scoped to exact characteristics, item, conditions and effectivity. Geometric similarity is insufficient.

### AL404.14 — Reconcile drawing, CAD model and PMI identity
Check revision, model/drawing association, units, coordinate frame, critical dimensions, annotations and release receipts; do not perform geometric design approval.

### AL404.15 — Verify derivative/export semantic preservation
Check native-to-neutral transformation receipts and required metadata: units, PMI, tolerances, coordinate frames, material, finish, revision and references.

### AL404.16 — Reconcile requirements and controlled specifications
Bind product requirements, material specs, process specs and critical characteristics to the correct configuration item and released revision.

### AL404.17 — Reconcile routing and work instructions
Check operation sequence, work-center, instruction revision, tooling/fixture references and applicability against approved manufacturing baseline.

### AL404.18 — Reconcile NC/CAM/robot/PLC/firmware configuration
Bind program/software/parameter versions to exact machine, hardware, tooling, product, operation and effectivity constraints.

### AL404.19 — Reconcile tooling, fixture and gauge configuration
Verify identity, revision, calibration/status receipts, compatible product family and process operation. Consume metrology evidence from canonical owners.

### AL404.20 — Reconcile inspection plan and execution revision
Verify inspection plan revision, characteristic mapping, method, acceptance-rule reference and actual execution record for the exact build state.

### AL404.21 — Reconstruct as-procured/as-kitted configuration
Consume purchase, supplier, receiving and kitting events to identify actual component/material revisions and authorized substitutes.

### AL404.22 — Reconstruct as-built configuration
Consume actual material consumption, installation, operation, rework, repair and replacement records; distinguish planned BOM from actual installed state.

### AL404.23 — Reconstruct as-inspected configuration
Bind inspection results and nonconformance records to exact as-built object, characteristics, method and revision. Inspection does not retroactively change build identity.

### AL404.24 — Reconstruct as-delivered/as-installed configuration
Consume delivery, shipment, installation and commissioning events; preserve delivered versus subsequently installed/modified state.

### AL404.25 — Reconstruct as-maintained/as-modified configuration
Consume service, repair, retrofit, firmware update and replacement events with exact before/after state and authority receipts.

### AL404.26 — Audit lifecycle-stage configuration concordance
Compare stage manifests and classify each difference as authorized transformation, permitted option, deviation, unexplained mismatch or unknown.

### AL404.27 — Verify deviation/waiver/concession scope
Check authority, item, characteristic, baseline, serial/lot, location, conditions, expiry and implementation evidence; exceptions do not silently revise baseline.

### AL404.28 — Consume governed engineering-change receipts
Verify AL-330 change-case, approval, baseline and post-change verification receipts. Do not duplicate change approval or commit workflow.

### AL404.29 — Consume dependency and revalidation receipts
Verify AL-355/AL-065/AL-272-76 dependency impact and revalidation receipts. Missing coverage remains incomplete; AL-404 does not recompute graph closure.

### AL404.30 — Verify cross-store transaction consistency
Consume AL-066 consistency/commit receipts; detect mismatched snapshots or partial releases without coordinating writes or recovery.

### AL404.31 — Verify downstream exposure and correction lineage
Consume AL-367 and AL-403 records to identify superseded configuration information already used in manufacturing, delivery or maintenance.

### AL404.32 — Verify approval competence and lifecycle authority
Check signer identity, role, delegation, scope, validity and separation of duties against owner-issued authority evidence. Signature presence alone is insufficient.

### AL404.33 — Detect stale, orphaned, duplicate and conflicting artifacts
Identify artifacts not referenced by a baseline, released artifacts no longer applicable, duplicate identities, conflicting fingerprints and obsolete consumer references.

### AL404.34 — Build exact configuration mismatch path
Trace each discrepancy through product, item, artifact, revision, effectivity, lifecycle event, consumer and source receipt; preserve shortest and alternate provenance paths.

### AL404.35 — Assemble configuration concordance dossier
Aggregate baseline identity, manifests, artifact bindings, effectivity, BOM mappings, lifecycle configurations, exceptions, owner receipts, unknowns and audit coverage.

### AL404.36 — Emit bounded configuration integrity verdict
Return exact scope, verified baseline, lifecycle-stage concordance, mismatches, missing evidence, authority limits and owner routing. No artifact mutation, production release or compliance claim.

## 7. Invariants INV404-01–INV404-44

- **INV404-01:** Every audit pins product/system identity, lifecycle stage and as-of time.
- **INV404-02:** Configuration-item identity is namespace- and owner-scoped.
- **INV404-03:** Configuration item and describing document are distinct entities.
- **INV404-04:** Baseline identity, revision, approval and release state are explicit.
- **INV404-05:** Latest timestamp or highest revision label does not imply approved applicability.
- **INV404-06:** Baseline manifest completeness is assessed independently from artifact correctness.
- **INV404-07:** Every artifact is bound to exact item, baseline, revision and source fingerprint.
- **INV404-08:** Same name/revision with different content is a conflict.
- **INV404-09:** Draft/review/released/superseded/withdrawn states remain distinct.
- **INV404-10:** Historical units are evaluated against historical effectivity, not today's latest baseline.
- **INV404-11:** Revision sequence does not substitute for serial/lot/time effectivity.
- **INV404-12:** Release date, effective date and actual implementation date remain distinct.
- **INV404-13:** Effectivity gaps, overlaps and ambiguous boundaries remain explicit.
- **INV404-14:** Unknown applicability is never silently filled by neighboring revision.
- **INV404-15:** Engineering, manufacturing and service BOMs remain distinct views.
- **INV404-16:** BOM quantity and unit semantics are preserved.
- **INV404-17:** Part-number equality does not prove interchangeability.
- **INV404-18:** Substitute requires scoped owner-issued approval and conditions.
- **INV404-19:** Deviation/concession does not rewrite approved baseline.
- **INV404-20:** CAD model, drawing, PMI and neutral export are distinct representations.
- **INV404-21:** Geometric similarity does not establish semantic or functional equivalence.
- **INV404-22:** Unit, coordinate frame, tolerance, material and finish metadata cannot be silently dropped.
- **INV404-23:** Routing and work-instruction revisions are bound to product/process effectivity.
- **INV404-24:** Released process instruction does not prove actual machine program revision.
- **INV404-25:** Machine program/software is bound to hardware, tooling, product and operation applicability.
- **INV404-26:** Tooling/fixture/gauge identity and status are part of relevant manufacturing configuration.
- **INV404-27:** Inspection plan revision and inspection execution revision are separately verified.
- **INV404-28:** As-designed, as-planned, as-procured, as-kitted, as-built and as-inspected are distinct lifecycle claims.
- **INV404-29:** As-delivered, as-installed and as-maintained configurations preserve subsequent change history.
- **INV404-30:** Planned BOM is not proof of actual installed components.
- **INV404-31:** Lifecycle-stage differences require authorized transformation or remain unexplained.
- **INV404-32:** Serial/lot effectivity and retrofit/new-production applicability are not conflated.
- **INV404-33:** Software/firmware and hardware revisions require explicit compatibility evidence.
- **INV404-34:** Approval identity, competency, delegation, scope and validity are verified.
- **INV404-35:** AL-330 owns change lifecycle; AL-404 consumes its receipts and does not approve or commit changes.
- **INV404-36:** AL-355/065/272-76 own generic dependency impact; AL-404 does not rebuild dependency closure.
- **INV404-37:** AL-066 owns change transaction consistency; AL-404 does not coordinate writes or recovery.
- **INV404-38:** AL-367/403 downstream exposure and nonconformance records are consumed, not duplicated.
- **INV404-39:** Missing source-system coverage yields incomplete/unknown, never presumed concordance.
- **INV404-40:** Every mismatch preserves exact source, revision, fingerprint, time and provenance.
- **INV404-41:** Historical baselines and lifecycle states are immutable audit references.
- **INV404-42:** Configuration concordance is not product acceptance or regulatory compliance.
- **INV404-43:** AL-404 is read-only and cannot edit, release, authorize production, stop production or close quality actions.
- **INV404-44:** Every verdict is scoped to product, item, baseline, lifecycle stage, effectivity and observation boundary.

## 8. Ten transient read-only projections

1. **ProductConfigurationScopeProjection:** product, serial/lot, lifecycle stage, site, customer, market and audit time.
2. **ConfigurationBaselineProjection:** approved baseline, revision, approval, release state, supersession, validity and manifest.
3. **ConfigurationItemHierarchyProjection:** configuration items, parent-child structure, interfaces and canonical owners.
4. **ArtifactRevisionAndReleaseProjection:** drawings, CAD, PMI, BOM, specs, routing, programs, inspection and service documents with fingerprints.
5. **EffectivityAndApplicabilityProjection:** serial/lot/date/site/line/customer/market/jurisdiction and software/hardware constraints.
6. **BOMAndSubstitutionConcordanceProjection:** engineering/manufacturing/service BOM mapping, quantities, alternates, deviations and approvals.
7. **ManufacturingDigitalThreadProjection:** routing, work instructions, NC/CAM/robot/PLC/firmware, tooling, fixtures and inspection plan.
8. **LifecycleConfigurationStateProjection:** as-designed through as-maintained manifests and event-backed transitions.
9. **MismatchAndAuthorityProjection:** exact mismatch paths, unknowns, owner receipts, approvals, exceptions and unresolved obligations.
10. **EngineeringConfigurationConcordanceDossierProjection:** deterministic read-only summary, coverage limits, findings and canonical owner routing.

Projections are transient and read-only. They do not create a PLM/PDM, BOM, configuration ledger or manufacturing digital-thread database.

## 9. Verdict vocabulary

**Baseline and artifact**
- `PRODUCT_CONFIGURATION_SCOPE_PINNED`
- `CONFIGURATION_ITEM_IDENTITY_AMBIGUOUS`
- `BASELINE_NOT_FOUND`
- `BASELINE_APPROVAL_MISSING`
- `BASELINE_RELEASE_STATE_INCOMPATIBLE`
- `BASELINE_MANIFEST_INCOMPLETE`
- `ARTIFACT_BINDING_MISSING`
- `ARTIFACT_FINGERPRINT_CONFLICT`
- `ARTIFACT_REVISION_STALE`
- `ARTIFACT_NOT_RELEASED_FOR_USE`
- `ARTIFACT_SUPERSEDED_OR_WITHDRAWN`

**Effectivity and product structure**
- `EFFECTIVITY_SUPPORTED`
- `EFFECTIVITY_GAP`
- `EFFECTIVITY_OVERLAP_CONFLICT`
- `EFFECTIVITY_BOUNDARY_AMBIGUOUS`
- `HISTORICAL_BASELINE_MISMATCH`
- `BOM_VIEW_MAPPING_INCOMPLETE`
- `BOM_QUANTITY_OR_UNIT_MISMATCH`
- `SUBSTITUTION_AUTHORIZATION_MISSING`
- `INTERCHANGEABILITY_NOT_ESTABLISHED`
- `DEVIATION_SCOPE_OR_EXPIRY_MISMATCH`

**Engineering and manufacturing representations**
- `CAD_DRAWING_PMI_REVISION_MISMATCH`
- `DERIVATIVE_METADATA_LOSS`
- `REQUIREMENT_SPECIFICATION_BINDING_MISMATCH`
- `ROUTING_INSTRUCTION_REVISION_MISMATCH`
- `MACHINE_PROGRAM_CONFIGURATION_MISMATCH`
- `TOOLING_CONFIGURATION_MISMATCH`
- `INSPECTION_PLAN_EXECUTION_REVISION_MISMATCH`

**Lifecycle and governance**
- `AS_BUILT_CONFIGURATION_SUPPORTED`
- `AS_BUILT_CONFIGURATION_INCOMPLETE`
- `LIFECYCLE_CONFIGURATION_DIVERGENCE`
- `AUTHORIZED_CONFIGURATION_TRANSITION`
- `UNAUTHORIZED_CONFIGURATION_TRANSITION`
- `CHANGE_OWNER_RECEIPT_MISSING`
- `DEPENDENCY_IMPACT_RECEIPT_INCOMPLETE`
- `CROSS_STORE_SNAPSHOT_INCONSISTENT`
- `APPROVAL_AUTHORITY_UNVERIFIED`
- `DOWNSTREAM_STALE_CONFIGURATION_EXPOSURE`
- `CONFIGURATION_CONCORDANCE_SUPPORTED_WITHIN_SCOPE`
- `CONFIGURATION_CONCORDANCE_INCOMPLETE`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts are audit findings, not approval, engineering release, product acceptance, machine authorization or compliance certification.

## 10. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- product, serial/lot, baseline or audit time cannot be pinned;
- the source snapshot is inconsistent across relevant systems;
- artifact identity or content fingerprint is ambiguous;
- effectivity is missing, overlapping or contradictory;
- required BOM mappings or actual consumption records are unavailable;
- substitute/deviation approval scope cannot be verified;
- CAD/neutral export may have lost safety- or function-critical metadata;
- actual machine program or tooling configuration cannot be established;
- as-built state cannot be reconstructed from event evidence;
- lifecycle-stage divergence lacks an authorized transition;
- approval authority or delegation is unresolved;
- dependency/impact/change receipts are incomplete;
- a request requires AL-404 to edit, approve, release, stop production or decide conformity.

## 11. Research-grounded principles and limitations

### 11.1 ISO 10007:2017 — Configuration management
ISO 10007 describes configuration identification, configuration baselines, change control, configuration status accounting and configuration audit. A baseline is approved configuration information representing the product/service definition at a point in time; the baseline plus approved changes forms the current approved configuration. Change evaluation considers interfaces, interchangeability, manufacturing/test/inspection methods, inventory, delivery and support. Implementation is followed by verification, and status accounting preserves revision/effectivity/change history.

**AL-404 implication:** reconcile exact approved baselines and lifecycle-specific configurations, not merely the latest revision string. AL-330 remains the owner of the change lifecycle.

### 11.2 ASME Y14.35-2025 — Revision of Engineering Product Definition Datasets and Associated Documents
ASME identifies Y14.35-2025 as the current standard on practices for revising product-definition datasets and associated documents and methods for identifying/recording revisions. Its applicability includes engineering product definition documents/data files; it should be used with related Y14 standards as applicable.

**AL-404 implication:** revision identity and history are first-class data; document revision must be reconciled with product configuration and applicable companion artifacts. Full normative interpretation requires licensed standard access and domain review.

### 11.3 ISO 9001 design and development change controls
ISO 9001:2015 clause 8.3.6 addresses identifying, reviewing and controlling design/development changes to prevent adverse impact on conformity, retaining information on changes, review results, authorization and actions taken to prevent adverse impacts. The precise applicable edition, sector and jurisdiction must be confirmed by the adopting organization.

**AL-404 implication:** a change record alone is insufficient; downstream artifacts and lifecycle implementation must be reconciled with authorized change evidence.

### 11.4 Configuration management is not geometric CAD validation
Configuration identity and revision control can establish which model/drawing/data set was released, but do not prove geometry is manufacturable, structurally safe, dimensionally correct or functionally adequate. Those require dedicated CAD/CAE, design-authority, metrology and verification owners.

### 11.5 Limits
AL-404 does not establish:
- a universal configuration-item decomposition or required BOM granularity;
- universal effectivity conventions or revision letter semantics;
- universal interchangeability rules;
- that every manufacturer uses the same PLM/CAD/ERP/MES data model;
- that ISO 10007 or ASME Y14.35 grants authority to release or manufacture;
- that complete document revision concordance proves product conformity;
- that a finite source-system scan proves all lifecycle records were observed.

## 12. Acceptance criteria

1. Product, item, baseline, lifecycle stage and as-of time are exactly pinned.
2. Baseline approval/release/validity and manifest coverage are explicit.
3. Every controlled artifact is bound to exact item, revision, fingerprint and effectivity.
4. Effectivity gaps/overlaps and historical applicability are checked.
5. Engineering/manufacturing/service BOMs remain distinct and mapped explicitly.
6. CAD/drawing/PMI/specification, routing/instruction, programs/tooling and inspection records are reconciled.
7. As-procured, as-built, as-inspected, as-delivered and as-maintained states are evidence-backed.
8. Deviations, substitutes and approvals are scoped, versioned and time-bounded.
9. Existing AL-330/355/066/367/403 ownership is consumed without duplication.
10. Unknown source coverage and incomplete evidence prevent false concordance.
11. All outputs remain read-only and do not authorize any engineering or manufacturing action.

## 13. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
