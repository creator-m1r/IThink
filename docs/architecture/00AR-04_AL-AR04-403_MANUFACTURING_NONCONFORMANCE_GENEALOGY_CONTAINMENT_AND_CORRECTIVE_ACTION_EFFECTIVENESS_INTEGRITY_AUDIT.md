# AL-AR04-403 — Manufacturing Nonconformance Genealogy, Containment Scope & Corrective-Action Effectiveness Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-402 · **Type:** read-only cross-owner manufacturing quality-assurance audit  
**Research dossier:** 102 · **Validation plan:** EXP-316 (84 scenarios)  
**Maturity:** L1 specification. No MES/QMS, traceability graph, defect classifier, root-cause engine, CAPA workflow, quarantine actuator, product-release gate or regulatory authority is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-403 audits whether a manufacturing nonconformance has been correctly identified, linked to the affected product/material/process population, bounded by defensible containment evidence, assigned a traceable disposition authority, corrected and verified, and followed by a corrective-action effectiveness review whose conclusion is supported by post-action evidence.

**Primary question:** Given a nonconformance detected at a manufacturing operation or after delivery, can IThink reconstruct the exact affected and potentially affected objects, distinguish known scope from unknown scope, verify that containment/disposition decisions have documented authority, and establish whether correction and corrective action were completed and independently shown effective—without inventing genealogy, inferring quarantine from a status label, or confusing action completion with recurrence prevention?

AL-403 is read-only. It does not create or alter production genealogy, classify defects, select root causes, decide containment boundaries, quarantine or release material, issue concessions, execute rework, notify customers, close regulatory reports, or authorize CAPA closure.

## 2. Canonical ownership and non-duplication

| Existing owner | Canonical responsibility | AL-403 boundary |
|---|---|---|
| AL-145 | Causal fault diagnosis, contribution analysis and governed repair | Consumes causal diagnosis/repair evidence; does not rediscover root cause or design repair |
| AL-327 | Causal world model, mechanism discovery and counterfactual governance | Consumes versioned causal model/identification receipts |
| AL-380 | Mechanism evidence quality and feature-level confirmation | Consumes mechanism warrant; does not assess physical mechanism itself |
| AL-382 | Intervention realization, execution fidelity and effect attribution | Consumes authorized execution/fidelity/effect receipts; does not estimate intervention effect |
| AL-383 | Joint intervention identity, history and estimand continuity | Consumes joint-action history/estimand receipts |
| AL-385 | Causal policy evaluation and comparative evidence | Consumes policy-comparison receipts; does not evaluate policies |
| AL-340 / AL-343 | Claim lineage, representation and continuity | Consumes immutable evidence lineage |
| AL-366 | Invariant/claim/evidence coverage and counterexample disposition | Consumes general assurance-coverage receipts |
| AL-386 | Evidence-to-decision governance and risk acceptance authority | Consumes authority records; cannot grant disposition or closure authority |
| AL-400 / AL-401 / AL-402 | Measurement applicability, item conformity decision rules, process stability/capability claims | Consumes measurement, conformity and process-statistics evidence; does not repeat those assessments |
| AL-064 | Knowledge drift/revalidation | Does not duplicate cognitive knowledge drift |
| AL-048 | Cross-workflow recovery coordination and cascading failure containment | AL-403 does not operate system/workflow recovery or service containment |
| AL-347 / AL-359 | Evidence-to-skill traceability and portfolio/execution traceability | Does not replace their generic traceability/coverage abstractions |
| AL-380 | Mechanism evidence quality | Does not duplicate mechanism feature assessment |

**AL-403 owns only:** manufacturing-quality case assurance across (a) nonconformance identity, (b) product/material/process genealogy and traceability coverage, (c) containment-boundary evidence, (d) disposition and concession authority lineage, (e) correction verification, (f) corrective-action implementation evidence, and (g) post-action effectiveness/recurrence review.

It does not own general causal inference, causal discovery, defect classification, statistical process control, product conformity calculations, production execution, QMS/MES storage or authority to make quality decisions.

## 3. Core distinctions

1. **Detection location vs occurrence location:** the station that detects a defect is not necessarily the operation that introduced it.
2. **Affected vs potentially affected:** evidence may prove a subset is affected while leaving a wider population unresolved.
3. **Known genealogy vs inferred genealogy:** missing links cannot be filled from typical route, adjacent serial number or expected process sequence.
4. **Containment proposed vs containment authorized vs containment executed vs containment verified:** these are separate events.
5. **Physical segregation vs digital status:** a database flag does not prove that material was physically identified, blocked or segregated.
6. **Containment vs correction:** containment limits exposure; correction addresses a detected nonconforming output.
7. **Correction vs corrective action:** correction removes a detected nonconformity; corrective action addresses its cause to prevent recurrence.
8. **Rework vs repair vs concession:** these are distinct dispositions with different requirements and authority.
9. **Disposition decision vs release authorization:** a proposed disposition does not authorize movement/use/delivery.
10. **Correction completed vs conformity reverified:** completion of work is not proof the output now conforms.
11. **Corrective action implemented vs effectiveness demonstrated:** an action record marked complete does not prove recurrence was prevented.
12. **No recurrence observed vs recurrence impossible:** absence of observed events is bounded by follow-up duration, exposure opportunity, detection sensitivity and sampling.
13. **Root cause candidate vs confirmed cause:** AL-403 consumes owner-issued causal status; it never upgrades a candidate to confirmed.
14. **CAPA closure vs case closure:** closing a workflow task does not prove all affected product, customer and systemic obligations are resolved.
15. **Customer notification vs customer concession:** notification does not imply acceptance or waiver.
16. **Historical product identity vs current status:** a later status does not rewrite the product's past location, route or exposure.
17. **Traceability completeness vs traceability accuracy:** a complete graph can still contain incorrect links; both dimensions require evidence.
18. **Lot-level vs serial-level scope:** a lot boundary cannot be assumed to identify every individual item when aggregation/splitting/rework occurred.
19. **Supplier batch vs internal production lot:** identifiers are not interchangeable without a validated mapping.
20. **Nonconformance risk vs product conformity verdict:** risk-based containment does not replace AL-401 conformity decision.
21. **Process capability vs specific defect disposition:** AL-402 process-level evidence does not settle the status of an individual unit.
22. **Temporary correction vs permanent systemic action:** interim measures do not automatically satisfy long-term corrective action.
23. **Action verification vs validation:** evidence that an action was performed is not necessarily evidence that intended outcomes were achieved.
24. **Containment completeness vs containment effectiveness:** scope coverage and actual prevention of unintended use/delivery must both be assessed.
25. **Traceability gap vs proof of absence:** missing record does not prove object was not processed or affected.

## 4. Formal audit records

These are read-only audit input shapes, not replacement canonical schemas. Existing MES/QMS/ERP/PLM/traceability systems and domain owners retain canonical records and write authority.

### 4.1 Nonconformance case
`N = (case_id, case_version, detection_event, detection_method, nonconformance_type, characteristic_or_requirement, affected_output_refs, severity_owner_assessment, discovery_time, source_system, source_epoch, evidence_refs, status_history)`

### 4.2 Product and process genealogy
`G = (object_id, object_type, serial_or_lot_id, parent_child_relations, material_batch_refs, supplier_refs, operation_events, machine_tool_program_refs, operator_or_shift_refs, timestamps, route_version, split_merge_rework_events, shipment_delivery_refs, provenance, coverage_status)`

### 4.3 Containment episode
`K = (containment_id, case_ref, target_population, boundary_basis, inclusion_exclusion_rules, unknown_population, proposed_actions, authorization_ref, execution_events, physical_identification_evidence, digital_block_evidence, location_and_custody, verification_evidence, expiry_or_review_time, exceptions)`

### 4.4 Disposition and concession
`D = (object_or_population_ref, disposition_type, requirement_scope, rationale, rework_or_repair_instruction_ref, concession_ref, customer_or_regulatory_condition, authority_ref, decision_time, execution_ref, verification_ref)`

### 4.5 Corrective-action record
`A = (action_id, case_ref, linked_cause_claim_ref, action_type, affected_system_scope, planned_change, owner, approval_ref, implementation_events, effective_time, configuration_epoch, verification_protocol_ref, validation_protocol_ref, rollback_ref, unintended_effect_review)`

### 4.6 Effectiveness review
`E = (review_id, action_ref, target_recurrence_definition, target_population, baseline_period, post_action_period, exposure_opportunity, detection_method, sampling_plan, sensitivity, recurrence_events, similar_nonconformance_search, confounders, followup_completeness, reviewer, conclusion, limitations)`

## 5. End-to-end audit procedure

1. Pin nonconformance case identity, version, discovery event, detection method and affected requirement/characteristic.
2. Preserve the difference between where the defect was detected and where it may have originated.
3. Resolve exact object identities: serial, lot, subassembly, component, material batch, supplier batch, work order and shipment.
4. Reconstruct only owner-issued genealogy edges, each with event identity, time, source, transformation and confidence/status.
5. Verify route version, operation order, split/merge, rework, scrap, substitution, replacement and repackaging transitions.
6. Identify missing, conflicting, stale, duplicated or non-unique identifiers; do not infer missing edges.
7. Establish the known affected set from evidence and separately establish the potentially affected/unknown set.
8. Verify that containment boundaries are derived from a declared mechanism/scope rationale and do not silently exclude untraceable objects.
9. Compare intended containment population with actual physically identified/segregated/blocked/custody-confirmed population.
10. Distinguish proposed, authorized, dispatched, executed and verified containment steps.
11. Verify that digital blocks are linked to actual ERP/MES/WMS controls and cannot be bypassed without a separately recorded override.
12. Check work-in-process, finished goods, warehouses, transit, customer sites, subcontractors and supplier inventory as applicable.
13. Check time-window boundaries, last known good/first known bad logic and any assumptions used to bound exposure.
14. Verify that the evidence supports the containment review interval and trigger for re-evaluation.
15. Pin each disposition to exact objects, requirements, authority, concession and customer/regulatory constraints.
16. Distinguish correction, rework, repair, scrap, return, concession and use-as-is; do not treat them as equivalent.
17. Verify that completed correction/rework is followed by applicable AL-400/401 measurement and conformity evidence.
18. Verify reworked/repaired object identity and genealogy; replacement components and reworked serials must not erase history.
19. Consume causal diagnosis and mechanism evidence from AL-145/327/380; preserve unresolved competing causes and confidence boundaries.
20. Check corrective action is linked to a versioned cause claim or clearly labeled provisional risk-control action.
21. Verify implementation evidence: actual configuration/process/document/training/supplier change, effective time and affected scope.
22. Verify action implementation did not silently change unrelated process/product requirements.
23. Check validation/verification protocol was declared before outcome inspection where applicable; retain deviations and failed trials.
24. Verify that effectiveness review has a predeclared recurrence definition, target population, baseline, follow-up window and detection method.
25. Check exposure opportunity and production volume/time after implementation; zero observed recurrence with no exposure is not evidence of effectiveness.
26. Check detection sensitivity, inspection changes, reporting changes, product mix and sampling changes that could mask recurrence.
27. Search for similar nonconformities across other lines, machines, shifts, sites, suppliers and product families within justified scope.
28. Preserve positive, negative, contradictory and unknown results; do not treat missing recurrence data as zero recurrence.
29. Check unintended consequences, new defects, safety/quality impacts and regressions introduced by the corrective action.
30. Verify containment remains active until owner-authorized release/closure conditions are met; AL-403 cannot release it.
31. Verify customer communication/notification and concession evidence where required by owner policy or applicable regulation.
32. Check downstream exposure after product delivery, including returned, installed, consumed or transformed product where relevant.
33. Preserve every status transition, authority, timestamp, version, source and override.
34. Assemble an assurance dossier with scope, affected/unknown population, genealogy coverage, containment evidence, dispositions, correction verification, corrective-action effectiveness and limitations.
35. Route unresolved causal questions to AL-145/327/380 and unresolved intervention/effect questions to AL-382/383/385.
36. Emit bounded verdicts; no physical action, QMS closure or production release is performed.

## 6. Algorithms AL403.01–AL403.36

### AL403.01 — Pin nonconformance case identity
Resolve immutable case ID/version, detection event, source system and current audit snapshot. Preserve prior case versions and status history.

### AL403.02 — Pin violated requirement and characteristic
Bind the reported nonconformance to exact requirement, characteristic, specification revision and evidence source. Consume AL-401 decision evidence where measurement-based conformity is involved.

### AL403.03 — Separate detection point from occurrence hypothesis
Record detection operation and candidate occurrence operations as separate typed references. Do not equate the detection station with defect origin.

### AL403.04 — Resolve affected-object identities
Resolve exact serials, lots, assemblies, components, materials, work orders and shipments from canonical owner records.

### AL403.05 — Reconstruct evidence-backed genealogy
Traverse only explicit owner-issued parent/child, consumption, transformation, assembly, split, merge, rework and shipment events. Preserve event-level lineage.

### AL403.06 — Verify genealogy edge semantics
For each edge, verify relation type, source/destination identity, event time, route step, quantity/unit, source authority and provenance. Do not infer adjacency.

### AL403.07 — Verify identifier uniqueness and mapping
Check duplicate serials, reused lot IDs, ambiguous supplier/internal batch mappings, identifier changes and identity collisions.

### AL403.08 — Verify route and process-version history
Pin route, operation, machine, tool, program, recipe and material revisions for the relevant exposure interval. Consume AL-402 process-epoch evidence.

### AL403.09 — Verify split/merge/rework/replacement continuity
Ensure split lots, merged lots, rework loops, repaired assemblies and replacement parts retain auditable identity relations and original history.

### AL403.10 — Classify genealogy coverage
Classify every relevant population segment as evidenced, partially evidenced, conflicting, missing or out of scope. Never equate missing with unaffected.

### AL403.11 — Establish known affected population
Construct a read-only set of objects directly linked to confirmed nonconformance evidence; preserve exact membership and source receipts.

### AL403.12 — Establish potentially affected and unknown population
Represent objects that may be affected because of shared process/material/time/route exposure, while preserving the rationale and unresolved boundary. Do not silently include them as confirmed defects.

### AL403.13 — Audit last-known-good/first-known-bad boundary
Check evidence, chronology, sampling and process-change assumptions used to bound the exposure interval. Mark unsupported boundaries as unresolved.

### AL403.14 — Verify containment-scope rationale
Consume causal/mechanism and process evidence from canonical owners; check whether containment scope covers all supported exposure paths and unknown genealogy branches.

### AL403.15 — Verify containment authorization
Check authority, approver, exact target population, action, location, time window, conditions and expiry. A request or recommendation is not authorization.

### AL403.16 — Verify containment execution
Consume owner-issued events for identification, segregation, stock block, dispatch hold, supplier/customer notification or other action. Do not infer execution from a status field.

### AL403.17 — Verify physical/digital containment correspondence
Compare physical identification, location/custody and segregation evidence with digital ERP/MES/WMS block records. Flag divergence and bypass paths.

### AL403.18 — Verify containment coverage across locations
Check work-in-process, finished goods, warehouse, transit, subcontractor, supplier and customer locations as applicable. Preserve inaccessible locations as unresolved.

### AL403.19 — Verify containment exceptions and overrides
Check exception identity, authority, scope, reason, time, affected objects and subsequent reconciliation. Never treat an override as proof of conformity.

### AL403.20 — Verify containment review and release preconditions
Check review interval, expiry, trigger conditions and required evidence for release. AL-403 reports missing preconditions but cannot release containment.

### AL403.21 — Verify disposition type and object scope
Classify correction, rework, repair, scrap, return, concession/use-as-is or other owner-defined disposition; bind exact objects and requirements.

### AL403.22 — Verify concession and customer authority
Check concession identity, issuer, customer/supplier/regulatory scope, expiry, limitations and affected population. Notification alone is not concession.

### AL403.23 — Verify correction/rework execution lineage
Consume execution records and retain original item identity, replaced component identity, rework route, operator/equipment, time and resulting configuration.

### AL403.24 — Verify post-correction conformity evidence
Require applicable AL-400/401 evidence and exact acceptance criteria for corrected output. Action completion alone is insufficient.

### AL403.25 — Consume causal diagnosis without recomputing it
Resolve AL-145/327/380 cause/mechanism claims, versions, evidence classes, alternatives and unresolved status. Never upgrade possible cause to confirmed cause.

### AL403.26 — Verify corrective-action-to-cause linkage
Check whether the action addresses the cause claim or is explicitly labeled temporary/provisional containment. A generic task closure is not causal linkage.

### AL403.27 — Verify corrective-action implementation
Check implementation events, configuration/document/process versions, affected scope, effective time, responsible owner and approval.

### AL403.28 — Verify action change-control and rollback evidence
Check change authorization, validation requirements, affected dependencies, rollback plan and evidence that actual deployed state matches approved state.

### AL403.29 — Verify effectiveness-review contract
Pin recurrence definition, target population, baseline period, post-action period, detection method, sampling plan, exposure opportunity and reviewer.

### AL403.30 — Verify recurrence evidence and follow-up completeness
Check subsequent defects, similar cases, production volume/time, detection sensitivity, reporting changes, missing intervals and follow-up closure. Zero recorded cases is not automatically zero recurrence.

### AL403.31 — Verify systemic horizontal deployment scope
Check whether similar processes, lines, machines, sites, suppliers, shifts and product families were assessed; preserve rationale for exclusions and unassessed populations.

### AL403.32 — Verify unintended effects and regression
Consume AL-382 execution/fidelity and AL-385 comparative evidence where applicable; check new failure modes, collateral changes and adverse product/process outcomes.

### AL403.33 — Verify customer/downstream exposure obligations
Check delivered/installed/transformed objects, customer notification, returns, field evidence and owner-authorized obligations. Do not issue recall or notification.

### AL403.34 — Verify closure evidence completeness
Check containment, disposition, correction verification, causal/action linkage, implementation, effectiveness review, downstream obligations and authority records.

### AL403.35 — Assemble manufacturing nonconformance assurance dossier
Aggregate immutable case, genealogy, affected/unknown populations, containment, disposition, correction, cause/action, effectiveness, customer exposure, uncertainty and owner receipts.

### AL403.36 — Emit bounded nonconformance lifecycle verdict
Return exact scope, verified and unknown populations, missing/conflicting edges, containment status evidence, dispositions, correction/effectiveness evidence, authority and limitations. No QMS closure or operational action.

## 7. Invariants INV403-01–INV403-44

- **INV403-01:** Every audit is pinned to immutable nonconformance case ID/version and source epoch.
- **INV403-02:** Detection point and occurrence hypothesis are separate identities.
- **INV403-03:** Every affected product/material object has a canonical identity or remains explicitly unresolved.
- **INV403-04:** Genealogy edges require owner-issued source events and provenance.
- **INV403-05:** Missing genealogy is never interpreted as proof of no exposure.
- **INV403-06:** Split, merge, rework, repair, replacement and repackaging preserve historical identity lineage.
- **INV403-07:** Serial, lot, supplier batch and internal work-order identifiers are not interchangeable without a validated mapping.
- **INV403-08:** Genealogy completeness and genealogy accuracy are separate assurance dimensions.
- **INV403-09:** Known affected and potentially affected populations remain distinct.
- **INV403-10:** Unknown population is explicit and cannot be silently excluded from containment reasoning.
- **INV403-11:** Last-known-good/first-known-bad boundaries require evidence and declared assumptions.
- **INV403-12:** Containment scope binds exact objects/population, locations, time and rationale.
- **INV403-13:** Proposed, authorized, executed and verified containment are distinct states.
- **INV403-14:** Digital block status does not prove physical segregation or custody.
- **INV403-15:** Physical segregation does not prove every digital dispatch/use path is blocked.
- **INV403-16:** Containment coverage includes all relevant inventory/location stages or records unresolved gaps.
- **INV403-17:** Exceptions and overrides retain identity, authority, scope, reason and time.
- **INV403-18:** AL-403 cannot authorize, execute, lift or release containment.
- **INV403-19:** Correction, rework, repair, scrap, return and concession remain distinct disposition types.
- **INV403-20:** Disposition authority is explicit and bound to affected objects and requirements.
- **INV403-21:** Customer notification is not customer concession or acceptance.
- **INV403-22:** Correction completion is not conformity verification.
- **INV403-23:** Post-correction conformity uses applicable AL-400/401 evidence.
- **INV403-24:** Original object and replaced/reworked component histories remain linked.
- **INV403-25:** AL-403 does not perform defect classification or causal inference.
- **INV403-26:** Causal claim status is consumed from canonical owners without upgrading certainty.
- **INV403-27:** Corrective action is linked to a cause claim or explicitly marked provisional.
- **INV403-28:** Action implementation evidence is distinct from planned action text.
- **INV403-29:** Approved configuration and actually implemented configuration are compared.
- **INV403-30:** Corrective action does not become effective solely because its task is complete.
- **INV403-31:** Effectiveness review defines recurrence, target population, baseline and post-action window.
- **INV403-32:** Follow-up includes exposure opportunity and detection sensitivity.
- **INV403-33:** Zero observed recurrence with inadequate exposure or follow-up is inconclusive.
- **INV403-34:** Sampling, inspection, reporting or product-mix changes that mask recurrence are disclosed.
- **INV403-35:** Similar nonconformities are assessed across justified horizontal scope.
- **INV403-36:** Excluded/unassessed lines, sites, suppliers and product families remain explicit.
- **INV403-37:** Unintended effects and regression are reviewed before effectiveness claim.
- **INV403-38:** Customer/downstream exposure obligations remain separately tracked.
- **INV403-39:** Case closure, CAPA closure and product release are separate authority decisions.
- **INV403-40:** Every status transition preserves actor/authority, timestamp, source and version.
- **INV403-41:** Historical records are immutable; later findings append rather than rewrite past exposure.
- **INV403-42:** Missing, stale, conflicting or unverified evidence produces bounded findings/abstention.
- **INV403-43:** Every verdict is scoped to case, population, genealogy coverage, containment, disposition, action and follow-up window.
- **INV403-44:** AL-403 is read-only and cannot operate MES/QMS/ERP, issue recall, release product or close regulatory obligations.

## 8. Ten transient read-only projections

1. **NonconformanceIdentityAndRequirementProjection:** case/version, discovery, detection point, requirement and characteristic.
2. **ProductMaterialGenealogyProjection:** serial/lot/component/material/supplier/work-order/route transformation graph with source events.
3. **AffectedAndUnknownPopulationProjection:** confirmed affected set, potentially affected set, unknown branches, inclusion/exclusion rationale.
4. **ContainmentBoundaryAndAuthorizationProjection:** proposed/authorized target population, rationale, locations, time and authority.
5. **ContainmentExecutionAndCoverageProjection:** physical segregation, digital blocks, custody, location coverage, exceptions and overrides.
6. **DispositionAndConcessionProjection:** correction/rework/repair/scrap/return/concession with exact authority and object scope.
7. **CorrectionAndConformityVerificationProjection:** execution lineage and applicable AL-400/401 post-correction evidence.
8. **CauseAndCorrectiveActionLineageProjection:** consumed causal claims, action linkage, implementation/configuration and change control.
9. **EffectivenessAndRecurrenceProjection:** baseline, follow-up, exposure opportunity, detection sensitivity, recurrence and unintended effects.
10. **NonconformanceLifecycleAssuranceDossierProjection:** bounded verdicts, unknowns, obligations, owner dependencies and authority boundaries.

Projections are transient/read-only. They do not create a new product genealogy database, QMS, CAPA ledger, quarantine list or MES command interface.

## 9. Verdict vocabulary

**Case and genealogy**
- `NONCONFORMANCE_CASE_PINNED`
- `CASE_VERSION_STALE`
- `REQUIREMENT_BINDING_INCOMPLETE`
- `DETECTION_OCCURRENCE_CONFLATED`
- `OBJECT_IDENTITY_UNRESOLVED`
- `GENEALOGY_EDGE_PROVENANCE_MISSING`
- `GENEALOGY_CONFLICT`
- `IDENTIFIER_MAPPING_AMBIGUOUS`
- `GENEALOGY_COVERAGE_PARTIAL`
- `AFFECTED_POPULATION_SUPPORTED`
- `POTENTIALLY_AFFECTED_POPULATION_UNRESOLVED`
- `EXPOSURE_BOUNDARY_UNSUPPORTED`

**Containment and disposition**
- `CONTAINMENT_SCOPE_SUPPORTED`
- `CONTAINMENT_SCOPE_INCOMPLETE`
- `CONTAINMENT_AUTHORIZATION_MISSING`
- `CONTAINMENT_EXECUTION_UNVERIFIED`
- `PHYSICAL_DIGITAL_CONTAINMENT_DIVERGENCE`
- `LOCATION_COVERAGE_INCOMPLETE`
- `CONTAINMENT_OVERRIDE_UNRESOLVED`
- `DISPOSITION_TYPE_PINNED`
- `DISPOSITION_AUTHORITY_MISSING`
- `CONCESSION_SCOPE_MISMATCH`
- `CORRECTION_EXECUTION_VERIFIED`
- `POST_CORRECTION_CONFORMITY_MISSING`

**Corrective action and effectiveness**
- `CAUSE_OWNER_EVIDENCE_MISSING`
- `CAUSE_STATUS_OVERSTATED`
- `CORRECTIVE_ACTION_CAUSE_LINK_MISSING`
- `ACTION_IMPLEMENTATION_UNVERIFIED`
- `APPROVED_IMPLEMENTED_CONFIGURATION_MISMATCH`
- `EFFECTIVENESS_REVIEW_CONTRACT_MISSING`
- `FOLLOWUP_EXPOSURE_INADEQUATE`
- `RECURRENCE_DETECTED`
- `RECURRENCE_NOT_OBSERVED_WITHIN_SCOPE`
- `RECURRENCE_STATUS_INCONCLUSIVE`
- `DETECTION_SENSITIVITY_CHANGED`
- `HORIZONTAL_SCOPE_INCOMPLETE`
- `UNINTENDED_EFFECT_UNRESOLVED`
- `DOWNSTREAM_OBLIGATION_UNRESOLVED`

**Authority and terminal status**
- `NONCONFORMANCE_DOSSIER_COMPLETE_WITHIN_SCOPE`
- `CASE_CLOSURE_AUTHORITY_MISSING`
- `CAPA_CLOSURE_NOT_ESTABLISHED`
- `PRODUCT_RELEASE_AUTHORITY_OUT_OF_SCOPE`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts are audit findings, not physical product status, quarantine commands, release approvals, regulatory determinations or proof that a defect cannot recur.

## 10. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- case, requirement or object identity cannot be pinned;
- genealogy gaps prevent a defensible affected-population boundary;
- containment scope omits unresolved objects without justification;
- digital and physical containment evidence disagree;
- authorization, execution or custody records are missing;
- disposition/concession authority cannot be verified;
- correction lacks applicable post-correction conformity evidence;
- causal owner evidence is missing or cause certainty is overstated;
- action implementation cannot be distinguished from planned work;
- effectiveness follow-up has inadequate exposure opportunity, sensitivity or duration;
- recurrence search is incomplete or product/process scope changed;
- downstream/customer obligations are unresolved;
- a request would require AL-403 to perform an operational or regulatory action.

## 11. Research-grounded principles and limitations

### 11.1 ISO 9001 Auditing Practices Group — Nonconformity: review and closing
The ISO/IAF APG guidance distinguishes correction, cause analysis and corrective action; emphasizes objective evidence of implementation and effectiveness; and warns against accepting the first plausible failure factor as the root cause. It notes that recurrence prevention and the possibility of systemic causes must be examined.

**AL-403 implication:** AL-403 consumes causal owner outputs and audits the traceable lifecycle from correction through effectiveness; it does not run root-cause analysis.

### 11.2 ISO 9001 control of nonconforming outputs and corrective action
ISO 9001 requirements address identification/control of nonconforming outputs to prevent unintended use/delivery, appropriate disposition, verification after correction, and documented evidence of actions and authority. Exact edition, sector and jurisdiction must be confirmed by the adopting organization; this specification is not a substitute for a licensed standard or compliance assessment.

**AL-403 implication:** containment, disposition, correction verification, customer concession and authority must remain explicit and separately evidenced.

### 11.3 GS1 EPCIS and Global Traceability Standard
GS1 describes EPCIS as event-based visibility data for objects moving through business processes. Events record what happened, when and where, with business context; the Global Traceability Standard is designed for end-to-end lifecycle events across organizations.

**AL-403 implication:** product genealogy should be reconstructed from event-level identity and transformation records, not from static current-state labels alone. EPCIS is a useful event model, not an automatic proof that a particular manufacturer has complete or accurate genealogy.

### 11.4 FDA CAPA inspection guidance
FDA's quality-system inspection guide discusses investigation, corrective/preventive action, verification/validation and checking that actions are effective and do not adversely affect finished devices. FDA's 2025 guidance on responding to Form 483 observations emphasizes effectiveness assessment beyond routine sampling and the need to revisit the investigation if action is ineffective.

**AL-403 implication:** effectiveness evidence must include recurrence opportunity, detection sensitivity, adverse effects and possible need to reopen investigation; the exact FDA requirements apply only within their regulatory scope.

### 11.5 Limits
AL-403 does not establish:
- a universal containment radius, sample size, recurrence-free duration or CAPA effectiveness threshold;
- that every nonconformance requires a full root-cause investigation or identical CAPA;
- that GS1 EPCIS or any single data standard guarantees genealogy accuracy;
- that a digital block proves physical segregation;
- that no observed recurrence proves recurrence is impossible;
- that this specification confers ISO, FDA, customer or sector-specific compliance.

## 12. Acceptance criteria

1. Case, requirement and detection identity are version-pinned.
2. Product/material genealogy is event-backed and preserves split/merge/rework/replacement history.
3. Confirmed affected, potentially affected and unknown populations remain distinct.
4. Containment boundary, authority, physical execution, digital blocks and location coverage are independently auditable.
5. Disposition types, concessions and authorities remain distinct and scoped.
6. Correction is followed by applicable conformity verification.
7. Cause claims are consumed from canonical owners without certainty inflation.
8. Corrective-action implementation is distinguished from plans and task status.
9. Effectiveness review has explicit recurrence definition, baseline, follow-up, exposure and detection sensitivity.
10. Unintended effects, horizontal scope and downstream obligations are included.
11. All conclusions remain read-only and cannot trigger product/QMS/MES action.

## 13. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
