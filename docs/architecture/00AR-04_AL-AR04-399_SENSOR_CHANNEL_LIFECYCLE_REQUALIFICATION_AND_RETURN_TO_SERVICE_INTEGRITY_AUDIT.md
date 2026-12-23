# AL-AR04-399 — Sensor Channel Lifecycle, Requalification & Return-to-Service Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-398 · **Type:** read-only cross-owner lifecycle and re-entry assurance audit  
**Research dossier:** 98 · **Validation plan:** EXP-312 (84 scenarios)  
**Maturity:** L1 specification. No sensor lifecycle controller, isolation manager, maintenance workflow, repair tool, requalification executor, voter reconfiguration service, safety controller or certification is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-399 audits whether every sensor channel transition from normal service through fault suspicion, diagnosis, isolation, bypass, maintenance, repair, replacement, requalification, return-to-service and post-return observation is represented as an explicit, evidenced, authorized, versioned and temporally coherent lifecycle.

Central question:

**What exact evidence and authority make a particular channel eligible to re-enter a particular measurement or voting role after a fault, isolation, bypass, maintenance, repair, replacement, configuration change or recovery event—and how does the system prevent an incomplete restoration from being mistaken for restored capability?**

AL-399 is read-only. It consumes canonical lifecycle, fault, maintenance, diagnostic, calibration, acquisition, voter and authority records. It does not initiate or perform any transition.

## 2. Scope and canonical owners

| Owner | Canonical responsibility | AL-399 boundary |
|---|---|---|
| AL-114 | Sensor transduction, qualification, measurement validity, calibration and source provenance | Consumes qualification and measurement-validity receipts |
| AL-145 | Fault diagnosis, causal contribution, repair proposals and governed repair | Consumes diagnosis/repair/maintenance receipts; does not diagnose or repair |
| AL-173 | Embodiment, sensor-channel health, self-test, calibration and drift | Consumes sensor health and calibration evidence |
| AL-233 | Hidden dependencies, critical components, common-cause dependencies and minimal cut sets | Consumes dependency snapshots |
| AL-360 | Post-recovery cognitive reconstitution and consumer-specific operational re-entry | Consumes recovery readiness; AL-399 concerns physical/measurement channel lifecycle |
| AL-361 | Post-recovery source epoch bridging and fresh-evidence reconciliation | Consumes source epoch and first-fresh-observation receipts |
| AL-396 | Acquisition schedule, source substitution/failover, temporal coverage and sampling integrity | Consumes source identity, acquisition and temporal coverage receipts |
| AL-397 | Sensor self-test, diagnostic coverage, latent-fault limitations and post-maintenance diagnostic restoration evidence | Consumes diagnostic restoration receipts; does not infer complete channel requalification |
| AL-398 | Redundancy architecture, voter semantics, input eligibility, quorum, disagreement and downstream voter claims | Consumes voter contract and eligibility receipts; does not define lifecycle transitions |
| AL-386 | Evidence-to-decision governance and operational admission boundaries | Consumes authorization/decision provenance |
| AL-050 / AL-054 / AL-074 / AL-130 / AL-182 | Evidence identity, source dependence, persistence, trace and replay | Remain canonical provenance and storage owners |
| AL-112 / AL-128 / AL-141 / 00V | Risk policy, capability, planning, control and physical execution | Retain all authority to approve and execute physical/operational transitions |

**AL-399 owns only:** read-only assurance that a channel's lifecycle state, transition history, evidence, configuration identity, source identity, authority and consumer-specific eligibility are consistent across canonical owners.

**Non-duplication boundaries**
- AL-396 audits acquisition-service and source-substitution realization; AL-399 audits lifecycle eligibility and re-entry after that substitution.
- AL-397 audits diagnostic test coverage and restoration of diagnostic capability; AL-399 audits whether diagnostic restoration is one necessary input among several for channel requalification.
- AL-361 audits source observation epochs and first fresh evidence after recovery; AL-399 consumes its epoch boundary and audits the full channel lifecycle around it.
- AL-398 audits voter semantics and per-event input eligibility; AL-399 audits whether a channel is permitted to return to a voter role under a separately approved lifecycle transition.
- AL-145 owns diagnosis and repair governance; AL-399 does not declare a fault repaired.
- AL-360 owns cognitive/runtime re-entry; AL-399 does not grant system-wide or cognitive operational readiness.

## 3. Architectural gap

The existing owners provide essential parts of the lifecycle, but their evidence must be reconciled into one channel-specific, consumer-specific re-entry assurance case.

Potential integrity failures:
1. Maintenance work order is closed and channel is marked healthy without a documented as-left test.
2. A self-test passes although the external sensing element or process interface was bypassed by the internal test stimulus.
3. Calibration is current, but firmware or preprocessing changed after calibration.
4. A like-for-like replacement is assumed without comparing model, revision, range, response time, environmental rating, connector, firmware and configuration.
5. A non-like-for-like replacement is treated as routine maintenance although it changes the system assumptions.
6. A channel returns to acquisition but remains ineligible for a particular safety or measurement role.
7. A channel re-enters a voter before its source identity, calibration and diagnostic state are reconciled.
8. The bypass flag is removed from one subsystem but remains active in a downstream consumer.
9. A channel is marked restored although the bypass/override log has no removal evidence.
10. A successful component test is mistaken for end-to-end loop validation.
11. The channel returns with a reset counter or new boot/session epoch, but pre-recovery backlog is treated as fresh evidence.
12. The channel is reintroduced into a redundant set without reassessing common-cause or diversity assumptions.
13. A repair changes mounting, wiring, power, grounding, shielding or environment and silently changes failure dependencies.
14. A replacement has a new serial identity but inherits the old channel's provenance and history.
15. Old faults, unresolved discrepancies or open corrective actions disappear when the device record is replaced.
16. A diagnostic alarm is acknowledged but not resolved; acknowledgement is treated as clearance.
17. A test passes but its procedure, equipment calibration, operator, preconditions or expected results are missing.
18. The first post-maintenance observation is accepted without verifying units, coordinate frame, timebase, plausibility and source lineage.
19. A temporary compensating measure remains after normal operation resumes, or is removed before the channel is eligible.
20. A channel is declared available globally even though only one narrowly scoped consumer has approved it.
21. An isolation state is cleared by timeout or reboot rather than an authorized transition.
22. A maintenance bypass is not bounded by duration, operator indication, compensating measures or an explicit removal check.
23. A channel is simultaneously reported isolated and eligible due to asynchronous owner updates.
24. A new sensor's warm-up, stabilization or settling period is omitted.
25. A calibration certificate applies to the instrument but not the installed measurement loop.
26. A configuration rollback restores software but not physical wiring, calibration or source identity.
27. A diagnostic restoration receipt is reused after a later firmware/configuration change.
28. A channel is reintroduced based on a test performed in a different environmental or load condition.
29. A channel is eligible for passive observation but mistakenly allowed to participate in control or protective voting.
30. A historical vote is rewritten as though a later repair had made the earlier channel healthy at the time.

## 4. Lifecycle state model

AL-399 does not prescribe one universal state machine for all sensor types. It audits the exact state model owned by the application and verifies that the state names, transitions and permitted consumer roles are explicit.

Reference lifecycle states (not canonical database enum values):

1. **UNCOMMISSIONED** — device/source is known but has not passed initial qualification for the declared role.
2. **QUALIFICATION_PENDING** — required installation, configuration, calibration, test or evidence is incomplete.
3. **ELIGIBLE** — channel is qualified for a named measurement role, configuration and validity envelope.
4. **SUSPECTED** — evidence indicates possible degradation or inconsistency; the original observation history remains intact.
5. **FAULT_CONFIRMED** — an owner-authorized diagnosis establishes a fault within a stated scope.
6. **ISOLATION_PENDING** — isolation has been requested but not yet evidenced as realized.
7. **ISOLATED** — the channel is excluded from named consumer roles under an authorized, realized state.
8. **BYPASSED** — a specified diagnostic/control/measurement function is intentionally bypassed under bounded authority and compensating measures.
9. **MAINTENANCE_IN_PROGRESS** — maintenance activity is active; operational eligibility is not implied.
10. **REPAIR_COMPLETED_UNVERIFIED** — repair action is recorded but restoration/requalification evidence is incomplete.
11. **REPLACED_UNVERIFIED** — a replacement source is installed but identity and qualification have not been completed.
12. **REQUALIFICATION_PENDING** — all required re-entry evidence is being reconciled.
13. **REQUALIFIED_SCOPED** — evidence supports a named role and validity envelope; no broader role is implied.
14. **REENTRY_AUTHORIZED** — required authority has explicitly approved return to the named consumer role.
15. **REENTRY_REALIZED** — actual system state confirms that the channel is included in the named role.
16. **POST_REENTRY_OBSERVATION_PENDING** — the first fresh observation/epoch evidence is still required where applicable.
17. **POST_REENTRY_MONITORED** — required initial observation window has been evidenced for the declared scope.
18. **REENTRY_REJECTED** — requalification or authority requirements failed; channel remains excluded.
19. **RETIRED** — channel is permanently removed from the declared system scope with identity/history retained.
20. **UNKNOWN_STATE** — canonical owner records conflict or are insufficient to establish a state.

These reference states are not interchangeable with health flags, voter eligibility, availability, maintenance status, or physical actuator state. A system may use different enums; AL-399 maps them without silently collapsing distinctions.

### 4.1 Transition contract

Every lifecycle transition is represented as:

`T = (transition_id, channel_identity, from_state, to_state, scope, trigger_event, preconditions, evidence_refs, authority_ref, configuration_snapshot, effective_time, observed_time, actor, result, downstream_receipts, provenance)`

Required properties:
- one exact channel/source identity and one explicit scope;
- an authorized transition request distinct from the realized state change;
- precondition evidence pinned to exact configuration and time;
- transition authority and responsibility recorded;
- failed, cancelled, timed-out and superseded attempts retained;
- transition history append-only; corrections create new events;
- asynchronous owner updates reconciled without inventing a globally consistent state;
- consumer-specific eligibility derived only from canonical evidence and approved policy.

### 4.2 State is not capability

The lifecycle state does not by itself prove:
- measurement accuracy;
- calibration validity;
- diagnostic coverage;
- acquisition freshness;
- correct physical installation;
- end-to-end function;
- voter eligibility;
- independent evidence contribution;
- safe operation;
- permission to actuate.

Each property has its own owner, evidence and scope.

## 5. Formal audit inputs

**Channel identity record**

`C = (logical_channel_id, physical_device_id, sensing_element_id, serial_number, source_epoch, installation_location, modality, owner_refs, identity_history)`

**Configuration snapshot**

`K = (hardware_revision, firmware, software, parameters, units, range, response_profile, calibration_ref, coordinate_frame, preprocessing, wiring, power, grounding, mounting, environment, effective_interval, version_hash)`

**Fault/maintenance case**

`F = (fault_case_id, detected_event, diagnostic_hypotheses, confirmed_scope, isolation_ref, bypass_ref, work_order_ref, repair_actions, replaced_parts, as_found_state, as_left_state, unresolved_findings, owner_receipts)`

**Qualification evidence**

`Q = (qualification_id, target_role, requirement_ref, test_procedure, procedure_version, test_equipment_calibration, preconditions, stimulus_path, observation_path, expected_results, actual_results, deviations, operator, timestamp, configuration_snapshot, evidence_refs)`

**Re-entry decision**

`R = (reentry_id, channel_identity, target_consumer, target_role, validity_envelope, required_owner_receipts, unresolved_conditions, decision, authority_ref, policy_version, effective_time, expiry_or_review_condition)`

**Realization receipt**

`X = (transition_id, requested_state, observed_state, voter_membership_ref, acquisition_membership_ref, bypass_state, isolation_state, consumer_receipts, event_time, provenance)`

These are audit input shapes, not replacement schemas. Canonical owners retain their own schemas, state stores and authorities.

## 6. End-to-end audit lifecycle

1. Pin Cognitive Identity, application, physical/logical channel identities, installation, target consumer and role.
2. Pin the pre-fault and post-event configuration snapshots and the full event/provenance chain.
3. Reconstruct the last known eligible state and its validity envelope.
4. Reconcile suspicion, alarm, diagnosis, isolation request, isolation realization and consumer exclusion as separate events.
5. Reconcile bypass request, authorization, indication, compensating measures, time bound, active interval and removal evidence.
6. Reconcile maintenance work order, personnel/competence, procedure version, equipment calibration, as-found condition, actions and as-left condition.
7. Distinguish repair, component replacement, like-for-like replacement, non-like-for-like modification and new installation.
8. Pin new device/element/serial/firmware/configuration/calibration/source identity; never reuse an old physical identity.
9. Consume AL-397 diagnostic restoration evidence and inspect its exact coverage/limitations.
10. Consume AL-114/173 calibration, measurement validity, health and installation qualification evidence.
11. Consume AL-396 acquisition configuration, source substitution, sampling and temporal coverage receipts.
12. Consume AL-361 source epoch and first-fresh-observation bridge where recovery/reboot/replacement changed source continuity.
13. Consume AL-398 voter contract and check target-role input eligibility; do not change voter membership.
14. Reconcile dependency/diversity changes with AL-233 and AL-398.
15. Verify required end-to-end tests, loop checks, alarms, indications, downstream interfaces and expected results where the application requires them.
16. Check unresolved deviations, open corrective actions, alarm acknowledgements, temporary overrides and stale bypasses.
17. Evaluate qualification against the exact target role and operating envelope; no global HEALTHY promotion.
18. Reconcile authority decision with actual realized state and downstream consumer receipts.
19. Check first post-re-entry observations and monitoring interval; keep historical pre-recovery data in its original epoch.
20. Emit a bounded read-only lifecycle assurance dossier and explicit abstentions.

## 7. Algorithms AL399.01–AL399.36

### AL399.01 — Pin channel lifecycle assurance case
Bind exact application, logical/physical channel identities, target consumer, role, configuration, lifecycle owner snapshots and evidence cutoff.

### AL399.02 — Reconstruct channel identity lineage
Map device, sensing element, serial number, logical channel, source epoch, installation and replacement chain. A new physical device never inherits the old device identity.

### AL399.03 — Reconstruct pre-event eligible state
Identify the last evidenced eligible state, exact role and validity envelope before fault, maintenance, reboot or replacement.

### AL399.04 — Reconstruct fault trigger and state transition
Separate abnormal observation, alarm, suspected fault, confirmed fault, isolation request and realized exclusion.

### AL399.05 — Audit isolation request-to-realization
Compare requested isolation with observed acquisition/voter/consumer state. A command or work order does not prove that the channel was removed.

### AL399.06 — Audit bypass authorization and indication
Verify scope, authority, operator indication, log entry, start/end time, maximum duration and compensating measures from canonical records.

### AL399.07 — Audit bypass removal
Verify the removal request, realized removal in every relevant subsystem, alarm/indication reset evidence and consumer-side reconciliation. A single cleared flag is insufficient.

### AL399.08 — Reconstruct maintenance episode
Pin work order, procedure, personnel, competency, equipment, environment, time, parts and exact affected components.

### AL399.09 — Preserve as-found/as-left distinction
Keep pre-maintenance findings and post-maintenance condition separate. Never overwrite the original fault evidence.

### AL399.10 — Classify repair vs replacement vs modification
Distinguish repair of the same device, like-for-like replacement, non-like-for-like replacement, design modification, firmware change and new installation.

### AL399.11 — Audit like-for-like equivalence claim
Compare specifications, revision, range, accuracy, response, environmental rating, interface, firmware, calibration, mounting and dependency profile. Missing dimensions remain unresolved.

### AL399.12 — Audit non-like-for-like change governance
Check whether changed requirements, hazard assumptions, architecture, calibration, voter semantics or validation scope were routed to the canonical management-of-change authority.

### AL399.13 — Audit configuration snapshot continuity
Compare hardware, firmware, software, parameters, units, preprocessing, wiring, power, grounding, mounting, coordinate frame and environment before/after maintenance.

### AL399.14 — Audit calibration validity after change
Check whether calibration evidence applies to the exact post-maintenance device, installed loop, range, units, reference, environment and configuration.

### AL399.15 — Audit diagnostic restoration scope
Consume AL-397 evidence and check exact diagnostic coverage, stimulus/observation path, firmware, bypass state, interval and residual blind spots.

### AL399.16 — Audit external sensing-path restoration
Ensure a test that bypassed the sensing element or process interface is not represented as full end-to-end measurement qualification.

### AL399.17 — Audit installation and loop integrity
Consume owner-issued evidence for wiring, connectors, mounting, process interface, grounding, shielding, power and signal path.

### AL399.18 — Audit end-to-end and segment test coverage
Distinguish component test, segment test, loop check, functional test, proof test and full system validation; compare against the application requirement.

### AL399.19 — Audit test procedure and equipment provenance
Pin procedure version, expected results, test equipment calibration, stimulus, operator, timestamp, preconditions, deviations and raw results.

### AL399.20 — Audit open findings and corrective actions
Identify unresolved fault causes, deviations, alarms, action items, temporary controls, waivers and review deadlines that block or limit re-entry.

### AL399.21 — Audit source epoch boundary
Consume AL-361; distinguish old source epoch, reset/reboot/replacement epoch, buffered backlog, replayed records and first fresh post-event observation.

### AL399.22 — Audit first fresh observation
Check timestamp, identity, units, calibration, coordinate frame, quality, environmental conditions and source provenance for the first post-re-entry observations.

### AL399.23 — Audit stabilization and warm-up interval
Check device-specific stabilization, settling, burn-in, warm-up, purge or conditioning requirements and evidence that the required interval elapsed.

### AL399.24 — Audit acquisition-service re-entry
Consume AL-396 source/acquisition receipts; distinguish device connected, configured, sampling, delivering, consumer-visible and qualified for use.

### AL399.25 — Audit redundancy/dependency impact
Consume AL-233/398 dependency, diversity and voter receipts; detect whether replacement/repair changed common-cause assumptions or redundancy membership eligibility.

### AL399.26 — Audit consumer-specific role qualification
Determine which exact roles are supported: passive observation, estimation, corroboration, voting, monitoring, alarm generation or control input. Do not generalize one role to all.

### AL399.27 — Audit re-entry authority and conditions
Verify decision-maker, authority, scope, policy version, risk acceptance if required, validity envelope, expiry/review condition and unresolved restrictions.

### AL399.28 — Audit authorized-to-realized transition
Compare re-entry authorization with actual channel inclusion, isolation state, bypass state, acquisition membership, voter membership and consumer receipts.

### AL399.29 — Audit cross-owner state convergence
Reconcile asynchronous states from device, maintenance, calibration, diagnostic, acquisition, voter and consumer owners. Conflicts produce UNKNOWN_STATE, not guessed consensus.

### AL399.30 — Audit post-re-entry observation monitoring
Verify required observation count/window, quality envelope, discrepancies, alarms and escalation. Do not invent universal sample counts or durations.

### AL399.31 — Audit temporary compensating measure closure
Ensure compensating controls remain active during the approved degraded interval and are removed only through an authorized, evidenced transition when no longer required.

### AL399.32 — Audit historical evidence immutability
Keep pre-fault, during-maintenance, post-repair and post-reentry observations in their original temporal/source epochs. Corrections append new provenance events.

### AL399.33 — Audit rollback and re-isolation readiness evidence
Consume owner-issued rollback/re-isolation plan and authority. Do not execute rollback or isolation; verify the evidence is not merely a generic promise.

### AL399.34 — Audit retirement and supersession
Verify retired channel identity remains resolvable, successor identity is explicit and old evidence is not silently attributed to the replacement.

### AL399.35 — Assemble channel lifecycle discrepancy dossier
Aggregate transition gaps, identity conflicts, incomplete tests, stale calibration, unresolved faults, bypass residue, owner-state conflict and overbroad role claims.

### AL399.36 — Emit bounded lifecycle re-entry assurance verdict
Return exact channel and source identity, lifecycle timeline, transition evidence, configuration, qualification scope, authority, realized consumer state, post-reentry evidence and abstentions.

## 8. Invariants INV399-01–INV399-44

- **INV399-01:** Every lifecycle audit pins application, channel identity, target consumer and role.
- **INV399-02:** Logical channel identity and physical device identity remain distinct.
- **INV399-03:** Replacement devices receive new physical identity and provenance lineage.
- **INV399-04:** Historical fault and maintenance evidence is never overwritten by a replacement record.
- **INV399-05:** Requested transition and realized transition remain distinct.
- **INV399-06:** Suspected fault, confirmed fault, isolation request and realized isolation remain distinct.
- **INV399-07:** Isolation is not inferred from a command, alarm acknowledgement or work order.
- **INV399-08:** Bypass requires explicit scope, authority, indication, log and time bound.
- **INV399-09:** Compensating measures and operating limits remain explicit during bypass/degraded operation.
- **INV399-10:** Bypass removal is verified in every relevant subsystem and consumer.
- **INV399-11:** Maintenance completion is not proof of repair effectiveness or requalification.
- **INV399-12:** As-found and as-left conditions remain separate immutable evidence.
- **INV399-13:** Repair, like-for-like replacement, non-like-for-like modification and new installation remain distinct.
- **INV399-14:** Like-for-like equivalence requires comparison across the dimensions relevant to the declared role.
- **INV399-15:** Non-like-for-like change is routed to canonical change-management authority.
- **INV399-16:** Configuration snapshots are exact-version-bound and include relevant physical and digital properties.
- **INV399-17:** Calibration validity is bound to the exact device, installed loop, range, units and conditions.
- **INV399-18:** Diagnostic restoration is necessary where required but is not sufficient for total channel requalification.
- **INV399-19:** Internal test stimulus that bypasses the sensing path cannot prove full end-to-end measurement integrity.
- **INV399-20:** Component, segment, loop, functional, proof and end-to-end tests remain distinct.
- **INV399-21:** Test procedure, equipment calibration, operator, preconditions and results retain provenance.
- **INV399-22:** Unresolved findings and corrective actions are not silently cleared.
- **INV399-23:** Source epoch changes are explicit after reboot, reset, replacement or continuity-breaking event.
- **INV399-24:** Buffered/replayed pre-event observations are not represented as first fresh post-event evidence.
- **INV399-25:** First fresh observation is checked against identity, time, units, calibration and quality.
- **INV399-26:** Warm-up/stabilization requirements are device- and role-specific, not universal constants.
- **INV399-27:** Connected, configured, sampling, delivering, consumer-visible and eligible are distinct states.
- **INV399-28:** Voter membership is not inferred from acquisition availability.
- **INV399-29:** Dependency/diversity changes are reconciled with canonical dependency and voter owners.
- **INV399-30:** Qualification is consumer- and role-specific.
- **INV399-31:** Passive observation qualification does not imply control or protective voting eligibility.
- **INV399-32:** Re-entry authorization is distinct from realized re-entry.
- **INV399-33:** Authority, policy version, validity envelope and expiry/review condition are explicit.
- **INV399-34:** Conflicting asynchronous owner states yield UNKNOWN_STATE or bounded abstention.
- **INV399-35:** Post-reentry monitoring requirements are supplied by the responsible owner, not invented.
- **INV399-36:** Compensating measures are neither removed early nor retained invisibly after closure.
- **INV399-37:** Re-isolation/rollback readiness is evidence-bound; AL-399 never executes it.
- **INV399-38:** Retired channel identity and successor lineage remain resolvable.
- **INV399-39:** AL-399 consumes AL-397 diagnostic restoration evidence without duplicating diagnostic coverage analysis.
- **INV399-40:** AL-399 consumes AL-396 acquisition/source substitution evidence without managing acquisition.
- **INV399-41:** AL-399 consumes AL-361 source epoch evidence without implementing epoch bridging.
- **INV399-42:** AL-399 consumes AL-398 voter semantics without implementing voter or changing quorum.
- **INV399-43:** AL-399 does not diagnose, repair, calibrate, isolate, reconfigure or authorize physical operation.
- **INV399-44:** Missing evidence yields bounded uncertainty/abstention; history is append-only and corrections are versioned.

## 9. Ten transient read-only projections

1. **ChannelIdentityAndLineageProjection:** logical channel, physical device, sensing element, serial, installation, source epoch and successor chain.
2. **LifecycleStateTimelineProjection:** state transitions, trigger, request/realization distinction, timestamps, actors and authority.
3. **FaultIsolationAndBypassProjection:** fault scope, isolation, bypass, indication, duration, compensating measures and removal evidence.
4. **MaintenanceAndRepairEpisodeProjection:** work order, procedure, operator, competence, as-found/as-left, repair and parts.
5. **ConfigurationAndCalibrationDeltaProjection:** hardware/software/firmware/parameters/physical installation and calibration validity.
6. **DiagnosticAndFunctionalQualificationProjection:** AL-397 diagnostic receipts, stimulus/observation paths, test procedure and end-to-end scope.
7. **SourceEpochAndFirstFreshObservationProjection:** AL-361 epoch bridge, backlog/replay separation and first fresh observations.
8. **ConsumerRoleEligibilityProjection:** role-specific evidence for acquisition, passive observation, estimation, voting, alarm and control input.
9. **AuthorizationAndRealizationProjection:** re-entry decision, conditions, actual state and consumer receipts.
10. **ChannelLifecycleReentryDossierProjection:** bounded verdict, unresolved findings, owner conflicts, expired restrictions and required next evidence.

All projections are transient/read-only. They do not create a second sensor registry, maintenance system, calibration database, voter, authority service or event store.

## 10. Verdict vocabulary

**Lifecycle and identity**
- `CHANNEL_IDENTITY_PINNED`
- `PHYSICAL_REPLACEMENT_IDENTITY_NEW`
- `CHANNEL_LINEAGE_INCOMPLETE`
- `LIFECYCLE_STATE_EXPLICIT`
- `LIFECYCLE_STATE_UNKNOWN`
- `TRANSITION_REQUESTED_NOT_REALIZED`
- `TRANSITION_REALIZED_FOR_SCOPE`
- `STATE_CONFLICT_ACROSS_OWNERS`

**Fault, bypass and maintenance**
- `FAULT_SCOPE_CONFIRMED_BY_OWNER`
- `ISOLATION_NOT_REALIZED`
- `ISOLATION_REALIZED_FOR_SCOPE`
- `BYPASS_AUTHORIZED_AND_BOUNDED`
- `BYPASS_AUTHORITY_OR_LOG_MISSING`
- `BYPASS_REMOVAL_UNVERIFIED`
- `COMPENSATING_MEASURE_UNVERIFIED`
- `MAINTENANCE_RECORDED_NOT_REQUALIFIED`
- `AS_FOUND_AS_LEFT_CONFLATED`
- `UNRESOLVED_FINDING_BLOCKS_REENTRY`

**Configuration and qualification**
- `LIKE_FOR_LIKE_EQUIVALENCE_SUPPORTED`
- `LIKE_FOR_LIKE_EQUIVALENCE_UNSUPPORTED`
- `CHANGE_MANAGEMENT_REQUIRED`
- `CONFIGURATION_SNAPSHOT_MISMATCH`
- `CALIBRATION_SCOPE_MISMATCH`
- `DIAGNOSTIC_RESTORATION_SUPPORTED_FOR_SCOPE`
- `END_TO_END_QUALIFICATION_MISSING`
- `TEST_EVIDENCE_INCOMPLETE`
- `SOURCE_EPOCH_BRIDGE_REQUIRED`
- `FIRST_FRESH_OBSERVATION_MISSING`
- `STABILIZATION_INTERVAL_UNVERIFIED`

**Eligibility and re-entry**
- `ACQUISITION_AVAILABLE_NOT_ROLE_QUALIFIED`
- `ROLE_QUALIFIED_FOR_SCOPE`
- `VOTER_ELIGIBILITY_NOT_ESTABLISHED`
- `REENTRY_AUTHORIZED_NOT_REALIZED`
- `REENTRY_REALIZED_FOR_SCOPE`
- `POST_REENTRY_MONITORING_PENDING`
- `POST_REENTRY_MONITORING_SUPPORTED`
- `COMPENSATING_MEASURE_CLOSURE_UNVERIFIED`
- `REENTRY_REJECTED`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts are evidence classifications for one channel identity, target role, configuration and time scope. They are not health scores, safety certification, proof of accuracy, permission to operate or authorization to actuate.

Scenario-local `PASS` and `FAIL` labels in EXP-312 are not global system scores.

## 11. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- physical channel identity or successor lineage is ambiguous;
- lifecycle state is inferred from non-authoritative or conflicting owner records;
- isolation/bypass request cannot be reconciled with realized state;
- as-found/as-left records or maintenance procedure are missing;
- replacement equivalence or change classification cannot be established;
- calibration or diagnostic receipts do not match exact configuration;
- required end-to-end/loop test scope is unknown;
- source epoch changed but AL-361 bridge is missing;
- first fresh observation or stabilization evidence is absent where required;
- target consumer role or authority is not identified;
- unresolved findings, temporary overrides or compensating measures have unknown status;
- re-entry authorization exists but realization is unobserved;
- a physical action or operational mode change would be required.

## 12. Research-derived principles and limits

### 12.1 Bypass is a managed, time-bounded degraded state
IEC 61511-1 clauses 11.8 and 16.2 require explicit design/operation handling of test and bypass facilities, operator indication, defined maximum bypass duration, compensating measures and records. Bypass removal is an explicit step, not an assumption.

**AL-399 implication:** bypass start, active interval, compensating measures, removal request and realized removal are separate evidence items.

### 12.2 Maintenance and replacement require revalidation
IEC 61511-1 maintenance requirements include procedures for fault diagnosis, repair and revalidation; non-like-for-like replacements may be managed as system modifications. The European Commission JRC Seveso inspection guidance asks whether changes follow controlled procedures and whether tests ensure the device still meets predetermined specifications after change.

**AL-399 implication:** maintenance completion and device connectivity do not prove requalification. Replacement equivalence and exact post-change tests must be evidenced for the declared role.

### 12.3 Proof testing and end-to-end validation are different
IEC 61511 distinguishes proof testing, diagnostics, functional testing and validation. Test records should preserve the procedure, date, responsible person, unique system identity, results, as-found faults and as-left condition.

**AL-399 implication:** a passing component self-test is not automatically an end-to-end measurement-loop qualification. Preserve procedure scope and as-found/as-left records.

### 12.4 Lifecycle management includes change, bypass and verification
IEC TR 61511-0 describes the SIS lifecycle and the role of change/bypass management, verification, testing and timely closure of actions. IEC TR 61511-4 discusses managing known periods of unavailability/degraded performance and compensating measures.

**AL-399 implication:** return-to-service must reconcile the full period of degraded operation and cannot erase the exposure interval or the temporary risk controls.

### 12.5 Limits
AL-399 does not:
- define a universal sensor lifecycle state machine;
- specify universal warm-up periods, sample counts, monitoring windows or requalification tests;
- determine whether a device is safe or fit for service;
- authorize bypass, repair, re-entry, voter membership or operation;
- calculate SIL/PL or certify IEC/ISO compliance;
- replace the Safety Requirements Specification, maintenance procedure, proof-test procedure, management-of-change process or authorized functional safety assessment.

## 13. Acceptance criteria

1. Exact channel identity, configuration and lifecycle history are pinned.
2. Requested and realized isolation, bypass and re-entry transitions are distinct.
3. Bypass scope, authority, duration, indication, compensating measures and removal are evidenced.
4. Maintenance, repair, replacement and modification are classified correctly.
5. As-found/as-left, calibration, diagnostic, test and installation evidence match exact configuration.
6. Source epoch and first fresh observation are reconciled where continuity changed.
7. Eligibility is consumer- and role-specific.
8. Re-entry authorization is distinct from realized inclusion in acquisition/voter/consumer paths.
9. Conflicting owner states remain unresolved rather than guessed.
10. AL-399 remains read-only and preserves canonical owner authority.

## 14. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
