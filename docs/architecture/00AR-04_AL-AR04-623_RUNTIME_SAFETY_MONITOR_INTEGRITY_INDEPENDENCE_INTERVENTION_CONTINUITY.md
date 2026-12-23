# AL-AR04-623 — Runtime Safety Monitor Integrity, Independence and Intervention Continuity

**Status:** L1 documentary architecture specification; Draft PR; no runtime monitor, safety controller or hardware integration is implemented or claimed.  
**Parent:** AL-AR04-622 — Decision-to-Effect Continuity and Conditional Execution Admissibility.  
**Scope:** read-only cross-owner assurance contract assessing whether the exact runtime safety monitor, its inputs, specification, deployed implementation, independent dependencies, diagnostics, intervention path and fallback remain trustworthy and applicable for one bounded safety function and operating context.  
**Normative invariant:** a monitor that blocks unsafe actions is itself a safety-relevant system and must not be presumed trustworthy merely because it is called independent.

## 1. Repository audit and architectural gap

The repository already has substantial and deliberately separated coverage:

- **AL-309** owns action selection, hard constraints, the independent safety monitor role, permit issuance, pre-execution recheck, execution gateway, safe stop, recovery and action lifecycle. It says that unavailable, contradictory or unknown monitor status blocks critical operations.
- **AL-223** owns sensor/actuator descriptors, calibration, state estimation, physical safety envelopes, RealityGate, closed-loop control, fault detection, physical effect verification and sim-to-real governance. It keeps certified safety PLCs, emergency stops and hardware interlocks outside IThink.
- **AL-235** owns constructive independent red-team review, FMEA-like failure decomposition, common-cause review, barrier independence, lifecycle review and independent re-check.
- **AL-087** owns the unified assurance case, claim/evidence argument, residual-risk acceptance and lifecycle review; **AL-086** owns external audit and regulatory evidence governance.
- **AL-075** owns authority and delegation; **AL-087** governs assurance-case risk acceptance; **AL-086** governs external audit/oversight. AL-623 cannot accept risk or authorize operation.
- **AL-252** governs safe adaptation and runtime assurance of the cognitive architecture itself.
- **AL-622** binds a selected decision and its mutable premises to conditional effect-time admissibility.

The remaining gap is not another monitor, safety controller, permit issuer or assurance-case engine. It is the **monitor-assurance continuity contract**: a monitor's declared independence is not enough. Its exact specification, deployed artifact, trusted inputs, observable properties, timing, diagnostics, common dependencies, bypass state, intervention logic, fallback and final physical path must be evidenced together for the same safety function, configuration epoch and operating envelope. The evidence must remain current through changes, maintenance, runtime trips and the effect boundary.

AL-309 describes what the monitor should do, but does not define a cross-owner, monitor-specific assurance dossier that proves the assessed monitor instance and its entire protection path remain applicable and trustworthy. AL-087 owns the general assurance argument and AL-086 the external audit process, but neither owns this monitor-specific runtime applicability contract. AL-235 can challenge common causes and barrier independence, but does not maintain per-operation monitor readiness. AL-087 governs the assurance-case and residual-risk decision boundary; AL-075 supplies authority evidence, not technical monitor reconciliation.

## 2. Canonical ownership and strict non-duplication

| Canonical owner | Owns | AL-623 consumes / returns |
|---|---|---|
| AL-071 / AL-089 | Authority, permissions, safety constraints and safe-stop ownership | Exact authority and protection-owner references |
| AL-223 | Sensorimotor state, calibration, actuators, RealityGate, physical effect and external safety boundary | Sensor/actuator and safety-device evidence; monitor applicability findings |
| AL-235 | Independent red-team review, FMEA-like decomposition, common-cause analysis and barrier independence challenge | Findings and unresolved common-cause references |
| AL-252 | Runtime assurance for cognitive architecture reconfiguration | Relevant adaptation/change evidence; no duplication of cognitive architecture lifecycle |
| AL-309 | Action arbitration, independent safety monitor function, permits, execution gateway, stop and action lifecycle | Monitor-specific assurance status; AL-309 remains the operational action owner |
| AL-075 / AL-087 / AL-086 | Authority and delegation; assurance-case and residual-risk acceptance; external audit and oversight | Exact owner receipts and external findings; AL-623 cannot accept risk or authorize operation |
| AL-087 / AL-086 | Integrated assurance-case integrity and residual-risk governance; external audit and regulatory oversight | Assurance-case, risk-acceptance and external-review receipts |
| AL-622 | Decision/effect binding, preconditions, conditional admissibility and effect-time drift | Exact DEB/CEAA and invalidation references |
| AL-130 / AL-145 | Canonical trace/provenance and diagnostic/causal findings | Runtime event and fault references |
| External safety owner / device manufacturer | Safety requirements, safety PLC, interlocks, proof tests, certified devices and final elements | Owner-issued requirements, diagnostics, validation and maintenance records |

AL-623 is read-only. It creates no second safety monitor, safety PLC, sensor registry, safety requirements repository, hazard register, risk calculator, assurance-case graph, permit service, authorization service, configuration manager, proof-test scheduler, OT security controller, event ledger or actuator adapter. It does not replace the safety owner, competent assessor, regulator or human operator.

## 3. Core model and evidence contract

### 3.1 Safety Monitor Assurance Subject (SMAS)

`SMAS = (subject, safety_function, hazard_scope, intended_use, asset_epoch, operating_mode, environment, monitor_ref, specification_ref, implementation_ref, configuration_ref, input_profile, observation_coverage, timing_profile, diagnostic_profile, dependency_profile, intervention_path, fallback_ref, lifecycle_evidence, owner_dispositions, validity_window, provenance)`

Every field is a reference to its canonical owner or a scoped assessment value. A family-level product name is not a substitute for exact deployed identity.

### 3.2 Monitor Assurance Evidence Profile (MAEP)

The profile preserves independent dimensions; it does not collapse them into one trust score:

1. identity and deployed configuration;
2. requirement-to-monitor-specification traceability;
3. specification correctness and boundary completeness;
4. implementation correspondence and build provenance;
5. input authenticity, integrity, freshness and routing;
6. observation coverage and declared blind spots;
7. temporal performance and worst-case response evidence;
8. diagnostic and proof-test status;
9. independence and common-cause dependencies;
10. resource isolation and interference resistance;
11. intervention decision logic and physical path;
12. fallback suitability and limitations;
13. bypass, override and maintenance state;
14. operating-envelope applicability;
15. cyber/configuration integrity;
16. lifecycle change, incident and maintenance continuity;
17. independent review and risk-owner disposition.

### 3.3 Runtime Safety Monitor Assurance Handoff (RSMAH)

`RSMAH = (smas_ref, maep_revision, subject_scope, monitor_identity, configuration_epoch, operating_envelope, input_assurance_status, coverage_status, timing_status, diagnostic_status, independence_findings, intervention_path_status, fallback_status, bypass_state, unresolved_defeaters, owner_dispositions, expiry, invalidation_triggers, consumer_scope, provenance)`

RSMAH is an evidence handoff, not a permit, safety certificate, SIL claim, authorization token or command.

## 4. Monitor and protection semantics

Keep distinct:

- runtime monitoring (observing a system and its environment);
- runtime verification (evaluating declared properties over monitor inputs);
- runtime assurance (monitoring plus intervention such as fallback, warning, recovery or shutdown);
- monitor health (whether diagnostic mechanisms report the monitor as operational);
- monitor assurance (whether evidence supports its intended safety role);
- safety function integrity (whether the specified safety function performs at its required level);
- operational risk acceptance (decision by the canonical risk owner);
- action authorization (canonical permit);
- intervention acknowledgement (receipt that a path accepted the intervention);
- physical protective effect (measured and independently verified outcome).

A monitor can be healthy but inadequately assured; assured for one configuration but stale for another; independent from a proposal generator but dependent on the same faulty sensor or clock; detect a violation but fail to switch to backup; and switch successfully while the final element fails to reach its intended state. These states must never be conflated.

## 5. Assurance dispositions

- **READY_FOR_SCOPED_USE:** evidence supports the exact declared monitor function, configuration, input path, timing, intervention and fallback within the stated operating envelope, subject to owner approval.
- **READY_WITH_RESTRICTIONS:** only a narrower mode, target, envelope or set of monitored properties is supported.
- **REVALIDATION_REQUIRED:** a relevant revision, test expiry, trip, maintenance event or environmental change invalidates prior applicability.
- **DEGRADED_MONITOR:** monitor remains available but a declared diagnostic, coverage, timing or input dimension is degraded.
- **MONITOR_UNAVAILABLE:** monitor or required protection path is unavailable.
- **BLOCKED:** known violated mandatory requirement, unsafe bypass, failed proof test or invalid deployed identity.
- **UNKNOWN:** evidence or owner semantics are insufficient; non-permissive.
- **OUT_OF_SCOPE:** subject, hazard, operating mode or environment falls outside the assurance case.

These are evidence dispositions only. AL-623 never makes the decision to continue operation.

## 6. Independence and common-cause model

Independence is a vector, not a binary label. Evaluate, where relevant:

- functional and algorithmic diversity;
- specification and requirement interpretation;
- software implementation, compiler, toolchain and runtime;
- hardware, processor, memory and I/O;
- sensors, calibration and physical acquisition;
- time source, synchronization and timestamping;
- power, cooling, enclosure and environmental exposure;
- network, communication path and routing;
- credentials, identity, update and management plane;
- supplier, library, firmware and software supply chain;
- operator, maintenance, proof-test and organizational procedures;
- physical final element and feedback channel.

For every shared dependency, record the common initiator, affected channels, detection path, residual consequence, existing mitigation owner and evidence. Do not assign an independence score without a defined, validated method and an authorized interpretation. Different process IDs, teams, vendors or model names do not prove independence.

## 7. Runtime assurance decomposition

The monitor's protection claim is decomposed into four independently reviewable parts:

1. **Input assurance:** correct, trusted and correctly routed inputs reach both monitor and any backup function.
2. **Monitoring:** the exact monitor observes the properties required by the safety analysis and detects violations with sufficient lead time.
3. **Switching/intervention logic:** a monitor finding reaches the correct decision logic, with bounded priority, latching, inhibit and reset semantics.
4. **Alternative/backup function:** the fallback can maintain the required safety properties in its stated degraded mode and under its own assumptions.

A positive monitor output does not establish that the final actuator path is intact. A trip does not establish that the fallback engaged. An acknowledgement does not establish the physical safe state. AL-223 and the external safety owner remain responsible for actual physical observations and protection devices.

## 8. Timing, diagnostics and lifecycle constraints

- Timing evidence must cover the end-to-end chain: acquisition, input validation, monitor computation, switching logic, communications and final protective response. Average latency alone is insufficient where a hazard requires a worst-case bound.
- Diagnostic coverage is only as meaningful as the declared failure set, detection mechanism, interval and evidence source. A diagnostic status does not establish freedom from latent faults outside its coverage.
- Proof-test intervals and maintenance requirements are owner-defined. AL-623 does not invent generic intervals or infer that a passed partial test validates the complete safety function.
- Monitor and fallback versions, parameters, compiler/toolchain, calibration, I/O mapping, network topology and final-element configuration are bound to one exact configuration epoch.
- Changes, repairs, bypasses, trips, overdue tests, software updates, environmental excursions or supply-chain incidents trigger the owner-defined requalification path.
- A monitor that is unavailable, unknown or bypassed cannot be silently treated as active protection. The external safety owner determines the machine-specific safe response; no universal power-off behavior is assumed.

## 9. Twenty-seven detailed procedures

### AL623.01 — Pin the safety-function subject and intended use

**Purpose:** Bind the review to one exact protected system, safety function, asset/configuration epoch, operating mode, environment and intended use.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Resolve the hazard/safety-function owner, target asset, operating envelope, intended use, lifecycle phase, jurisdiction and decision boundary from canonical owner records. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Versioned Safety Monitor Assurance Subject (SMAS) with scope, exclusions, owner references and evidence cutoff. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Ambiguous asset, safety function, intended use or operating mode yields OUT_OF_SCOPE/UNKNOWN and no assurance inference. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Every assurance conclusion names one exact subject, function, configuration epoch and intended use. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.02 — Resolve the runtime-assurance system boundary

**Purpose:** Identify the system under observation, monitor, input assurance, switching decision logic, backup/fallback function and intervention path.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Map primary function, monitor components, trusted input paths, output path, fallback, actuator/control system, external protection layers and interfaces. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Typed RTA boundary and component/interface map. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Missing boundary segment or hidden dependency prevents completeness claim. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Monitoring, decision logic, intervention and fallback are separate traceable functions. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.03 — Bind monitor specification to hazard-derived requirements

**Purpose:** Verify that monitored properties derive from the approved safety analysis and intended use.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Trace hazards, safety functions, operating constraints, temporal properties, guard conditions and response obligations to exact specification revisions. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Monitor Requirement Traceability Matrix (MRTM). The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Unallocated hazard, ambiguous property or missing requirement owner remains unresolved. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** No monitor property is invented solely because it is easy to observe. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.04 — Verify input assurance and trusted routing

**Purpose:** Check that the monitor receives the right inputs, from trusted sources, over the intended paths.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Trace source identity, acquisition path, schema, freshness, units, coordinate/time base, integrity, authentication, routing, transformations and dropped-data behavior. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Input Assurance Evidence Profile. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Untrusted, stale, misrouted, incomplete or unverifiable inputs yield UNKNOWN/BLOCKED. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** A correct monitor receiving the wrong or untrusted inputs is not assured. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.05 — Assess monitor observation coverage

**Purpose:** Determine whether the monitor can observe every safety-relevant property within the declared claim scope.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Map safety requirements to observed signals, states, transitions, interfaces, temporal windows, internal states and blind spots; classify directly observed, inferred, sampled or unobservable properties. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Requirement-to-observation coverage map with explicit blind spots. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Unobservable mandatory property prevents a full-coverage claim. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Coverage is property-specific; no global coverage percentage hides an unobserved critical property. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.06 — Verify monitor specification semantics

**Purpose:** Check the monitor's formal/operational specification for ambiguity, omitted states and incorrect property translation.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Review predicates, temporal logic, units, thresholds, boundary conditions, state machines, three-valued unknown handling, clock assumptions and requirement-to-specification correspondence. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Monitor Specification Review Receipt. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Unspecified boundary, inconsistent temporal semantics or missing UNKNOWN handling blocks assurance. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** The specification must be justified against hazard-derived requirements, not only syntactically valid. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.07 — Verify implementation-to-specification correspondence

**Purpose:** Assess whether the exact deployed monitor implementation corresponds to the reviewed specification.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Bind source/build/artifact identity, compiler/toolchain, configuration, generated code, dependencies, test evidence, review findings and deployed image identity. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Implementation Correspondence Evidence Profile. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Unknown build identity, unreviewed modification or missing traceability prevents READY status. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** A reviewed specification does not establish that deployed code implements it. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.08 — Assess independence from the primary function

**Purpose:** Evaluate whether the monitor can detect relevant failures of the function it supervises.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Compare requirements, algorithms, models, software, hardware, developers, runtime, credentials, data, sensors, power, clock, network, deployment, maintenance and update channels. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Multidimensional Independence Assessment with shared-dependency graph references. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Unanalysed common dependencies are retained as unresolved; no independence claim is made. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Independence is claim- and hazard-specific, with residual common dependencies visible. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.09 — Analyze common-cause and dependent failures

**Purpose:** Identify common initiators capable of disabling both primary and protective channels.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Consume AL-235 and domain-owner analyses; reconcile environmental, power, thermal, spatial, electromagnetic, network, time, supplier, software, calibration, maintenance, human and organizational dependencies. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Common-Cause Dependency Findings and unresolved initiating-event set. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Missing credible common-cause analysis prevents treating channels as independent. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Redundancy is not independence when channels share a credible failure cause. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.10 — Bind monitor identity, provenance and supply chain

**Purpose:** Establish which exact monitor component is being assessed and where its implementation came from.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Resolve supplier, component identity, hardware revision, firmware/software version, build provenance, signing/attestation evidence, dependency inventory, update authority and custody. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Monitor Identity and Supply-Chain Evidence Record. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Identity mismatch, unknown dependency or unverifiable update invalidates the relevant assurance claim. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Evidence binds to the exact deployed artifact and hardware instance, not a product family label. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.11 — Pin configuration and deployment baseline

**Purpose:** Ensure the assessed monitor configuration matches the deployed configuration and target environment.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Compare requirement baseline, code/build, parameters, thresholds, calibration references, I/O map, wiring, network routes, PLC logic, safety device settings and deployment manifest. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Monitor Configuration Baseline Concordance. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Any unexplained mismatch, partial deployment or stale manifest yields REVALIDATION_REQUIRED/BLOCKED. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Assessment of one configuration cannot be transferred silently to another. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.12 — Assess timing and detection/intervention deadlines

**Purpose:** Determine whether monitor detection and intervention can occur within the hazard-derived response budget.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Reconcile sampling, scan period, input latency, computation worst-case evidence, scheduling jitter, communication delay, decision latency, switching time, actuator response and clock uncertainty. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** End-to-end timing budget and margin evidence profile. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Missing worst-case timing evidence or exceeded margin prevents timing adequacy claim. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Average latency cannot substitute for hazard-relevant worst-case response evidence. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.13 — Assess diagnostics and online health evidence

**Purpose:** Review self-tests, diagnostics, watchdogs, fault flags and their ability to detect monitor degradation.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Map diagnostic mechanisms to failure modes, diagnostic intervals, detection latency, coverage claims, false alarms, latent faults and independent confirmation paths. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Monitor Diagnostic Coverage Evidence Profile. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Stale, failed, bypassed or self-reported-only health evidence is not accepted as independent proof. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Healthy status is scoped to the diagnostic mechanisms and faults actually covered. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.14 — Assess proof-test and maintenance continuity

**Purpose:** Verify that required proof tests, inspection, calibration and maintenance remain current.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Consume owner-defined intervals, last/next test evidence, test scope, test independence, bypass controls, failures found, repair records and post-maintenance validation. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Proof-Test and Maintenance Currency Assessment. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Overdue, incomplete or scope-mismatched proof test yields DEGRADED_MONITOR/BLOCKED as owner policy requires. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** No universal proof-test interval is inferred; requirements come from the safety owner. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.15 — Classify monitor failure modes and availability

**Purpose:** Determine whether monitor failures are detected, contained and routed to a defined operational state.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Assess loss of power, frozen execution, stale output, contradictory output, watchdog timeout, memory/resource exhaustion, sensor loss, communication loss, internal fault, reboot and latent failure. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Monitor Failure and Availability Disposition Matrix. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Unknown monitor state is non-permissive for affected critical use; route to independent owner-defined fallback. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Monitor unavailable, monitor healthy and monitor unknown are distinct states. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.16 — Audit intervention decision logic

**Purpose:** Verify that monitor findings lead to the intended bounded intervention rather than an advisory-only alarm.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Trace trigger conditions, priority, latching, debounce, hysteresis, state transitions, inhibit logic, reset conditions, arbitration and authority to the intervention owner. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Intervention Logic Traceability Receipt. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Unclear authority, unbounded inhibit or unverified transition blocks assurance. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Detection alone is not protection; the required intervention path must be evidenced. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.17 — Assess backup and fallback function suitability

**Purpose:** Check whether the backup/fallback maintains the required safety properties in its declared degraded operating mode.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Review fallback scope, independent assumptions, capability limits, transition continuity, control authority, state transfer, entry/exit guards, failure behavior and validation evidence. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Fallback Suitability and Limitations Profile. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Missing fallback evidence or unsafe transfer yields BLOCKED/UNKNOWN under owner policy. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** A backup may provide reduced functionality; its safety claim must be explicit and bounded. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.18 — Trace intervention path to the physical protection layer

**Purpose:** Verify that intervention can reach the intended independent control/safety element and final element.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Trace monitor output, logic solver, communications, interposing relays, safety PLC, contactors/valves/brakes, final element feedback and independent stop circuits. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** End-to-End Intervention Path Evidence Map. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Unverified final element, shared failure path or missing feedback prevents intervention assurance. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Monitor ALLOW/BLOCK output is not proof that the physical intervention occurred. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.19 — Assess interference and resource isolation

**Purpose:** Check whether primary workloads can starve, delay, corrupt or disable protective monitoring.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Review CPU scheduling, memory, I/O, network bandwidth, interrupt paths, power, thermal limits, storage, priority inversion, denial-of-service resilience and resource isolation evidence. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Monitor Resource-Isolation and Interference Profile. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Unbounded interference or unknown worst-case resource contention blocks timing/availability claims. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** The monitor must retain its required resources under declared worst-case load. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.20 — Audit bypass, override and maintenance modes

**Purpose:** Determine whether monitor bypass, inhibit, override, test or maintenance states are controlled and visible.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Bind authorization, physical keying, role separation, time limits, indication, compensating measures, affected functions, event logging, restoration and independent verification. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Bypass/Override State and Governance Record. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Untracked, indefinite or unauthorized bypass is BLOCKED; compensating controls require owner evidence. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** A bypassed monitor cannot be represented as active protection. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.21 — Verify operating-mode and environmental applicability

**Purpose:** Check that the assurance claim applies to the actual operating mode and environmental conditions.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Compare temperature, vibration, humidity, EMC, pressure, enclosure, location, load, speed, occupancy, network topology, startup/shutdown, degraded mode and maintenance context against qualified envelope. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Operating-Envelope Applicability Assessment. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Outside-envelope or unknown operating conditions invalidate transfer of the assurance claim. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** A monitor's assurance is bounded to its tested and approved envelope. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.22 — Assess cybersecurity and configuration-integrity dependencies

**Purpose:** Determine whether unauthorized changes or cyber compromise could invalidate monitor behavior or evidence.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Consume OT security owner evidence for access control, network segmentation, secure update, configuration integrity, logging, recovery, remote access and supply-chain controls. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Cyber/Configuration Dependency Findings. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Compromised or untrusted monitor configuration is treated as unavailable for affected safety claims. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Cybersecurity evidence supports integrity but does not itself prove functional safety. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.23 — Assess change impact and requalification triggers

**Purpose:** Identify changes that invalidate monitor assurance or require targeted/full re-assessment.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Map changes in hazard, requirements, monitor spec, code, compiler, hardware, sensor, calibration, I/O, network, target, actuator, environment, supplier, maintenance and safety policy to owner-declared impact rules. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Change Impact and Requalification Matrix. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Unclassified safety-relevant change suspends affected READY disposition until owner review. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** A previously assured version does not automatically assure a modified version. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.24 — Reconcile runtime monitor events and incidents

**Purpose:** Bind trips, alarms, diagnostics, bypass events, failed tests and intervention receipts to exact monitor/operation versions.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Consume AL-130 event/provenance, AL-145 diagnostic findings, AL-309 action lifecycle and target-owner incident/test records; preserve event order and missing evidence. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Runtime Monitor Event Reconciliation Dossier. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Missing event segments, contradictory receipts or unresolved trip history yield UNKNOWN/REVIEW_REQUIRED. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** No alarm, trip or successful intervention is inferred from silence. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.25 — Audit assurance case and independent review applicability

**Purpose:** Check that the safety assurance argument covers the exact monitor, dependencies, limitations and intended use.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Consume AL-087 assurance-case structure, evidence independence, counterevidence, defeaters, reviewer competence, dissent, requirement coverage and lifecycle validity; consume AL-086 external audit findings where applicable. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Monitor Assurance-Case Applicability Findings. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Missing argument, stale evidence, conflicted review or open critical defeater prevents positive applicability. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** A structurally coherent case is not itself risk acceptance or operational authorization. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.26 — Bind operational risk acceptance and canonical owner disposition

**Purpose:** Ensure any residual risk and monitor limitation has been handled by the actual authorized safety/operational owner.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Consume AL-087 risk-acceptance records, AL-075 authority receipts, AL-309 permits and AL-622 effect continuity assessments; compare exact scope and expiry. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Operational Disposition Applicability Receipt. The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Missing, expired, scope-mismatched or revoked owner disposition is non-permissive. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Assurance evidence, risk acceptance, permit and operation remain distinct facts. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

### AL623.27 — Publish scoped runtime-assurance handoff and lifecycle continuity

**Purpose:** Provide exact monitor assurance status, dependencies, restrictions, failure modes and requalification triggers to canonical consumers.

**Inputs:** Exact safety-function and hazard references; intended-use and operating-envelope records; monitor specification, deployed implementation and configuration identity; sensor/input assurance evidence; actuator/fallback and intervention path; timing/diagnostic/proof-test records; common-cause analysis; OT configuration/security findings; AL-309 action and permit references; AL-223 sensorimotor evidence; AL-235 review; AL-087 assurance-case and risk-acceptance records; AL-075 authority receipts; AL-086 external audit findings; AL-622 DEB/CEAA; AL-130/145 runtime event and diagnostic provenance.

**Operations:** Publish references to SMAS, MRTM, independence/common-cause findings, configuration, timing, diagnostic/proof-test currency, intervention/fallback path, event reconciliation and owner dispositions. Preserve source owner, subject identity, configuration epoch, evidence cutoff, provenance, uncertainty, limitations, and the difference between claimed, tested, observed and independently assessed properties. Compare evidence only within declared owner semantics.

**Output:** Versioned Runtime Safety Monitor Assurance Handoff (RSMAH). The output is a read-only, scoped assurance finding with exact evidence references, validity window, unresolved dependencies and requalification triggers.

**Failure and recovery:** Expired handoff, monitor change, test overdue, trip, bypass or owner revision change triggers revalidation or block. Route missing or contradictory evidence to the canonical owner. Preserve the last known disposition and its expiry; do not silently reuse it after a relevant change. The external safety owner determines the protective response.

**Verification obligation:** Every consumer receives the precise claim, validity window, residual dependencies and prohibited inference. Test positive and adversarial evidence patterns, including common-cause dependencies, stale configuration, input substitution, missed deadline, diagnostic blind spots, bypass and failed intervention. Scenario status remains NOT_STARTED until executed and independently recorded.

## 10. Consumer contracts

- **AL-309** remains the owner of action arbitration, safety-monitor function, permits, pre-execution recheck, execution gateway, stop and action lifecycle. It may consume RSMAH and must retain its own operational authorization logic.
- **AL-223** remains the owner of sensor/actuator contracts, physical state estimation, RealityGate, actual physical feedback, safe interaction and effect verification.
- **AL-235** remains the owner of independent challenge, common-cause review and barrier challenge; AL-623 consumes its findings rather than repeating red-team analysis.
- **AL-087** remains the owner of assurance-case integrity, evidence dependencies and residual-risk acceptance; **AL-086** remains the owner of external audit and oversight. AL-623 checks applicability to this exact monitor and runtime context.
- **AL-087** retains assurance-case risk acceptance, **AL-075** retains authority and delegation, and **AL-086** retains external oversight. A READY_FOR_SCOPED_USE evidence status is not risk acceptance or a permit.
- **AL-622** remains the owner of decision/effect continuity and conditional execution admissibility. RSMAH is an additional evidence dependency, not a replacement for CEAA.
- **AL-130 / AL-145** retain event provenance and diagnostic/causal findings.
- **External safety owners** retain certified safety functions, interlocks, safety PLCs, final elements, proof tests, maintenance, machine-specific safe states and operational responsibility.

## 11. Security, human factors and privacy

Monitor assurance depends on the security and integrity of the control and maintenance environment. Consume OT security evidence for access, remote maintenance, updates, network segmentation, configuration integrity and incident handling. Do not copy secrets, credentials or sensitive process payloads into the handoff. Bypass and override require named authority, bounded duration, explicit indication and owner-defined compensating measures. Human operator actions, alarm response, maintenance and proof-test practices are within the assurance context; do not infer independence from role labels alone.

## 12. Explicit non-goals

AL-623 does not build or run a safety monitor, safety PLC, backup controller, watchdog, proof-test scheduler, sensor, actuator adapter, OT security system, hazard analysis, risk calculator, reliability model, SIL allocator, safety-case authoring engine, certification tool, permit issuer, operation scheduler, incident commander or maintenance system. It does not calculate PFD/PFH, diagnostic coverage or safety integrity levels from missing data. It does not certify compliance with IEC 61508, IEC 61511, ISO 13849, ISO 10218, aviation standards or any other standard. Standards applicability and conformity remain with competent domain owners and authorities.

## 13. Maturity and acceptance

Documentary maturity L1 only. No monitor implementation, PLC programming, hardware integration, physical actuation, proof test, safety validation, cybersecurity assessment, performance benchmark, formal proof, SIL calculation, certification or CI/GitHub Actions run is included. All 104 validation scenarios are NOT_STARTED. Structural acceptance requires 27 procedures with all six mandatory sections, 260 unique invariants, 26 read-only views, 104 scenarios, ten research sources and README/source-index registration.

## 14. Research interpretation and limits

NASA's 2023 runtime-assurance recommendations state that an RTA scheme must itself be trusted and describe assurance concerns for inputs, monitoring, switching logic and backup functions. IEC's functional-safety material distinguishes the safety function from its required integrity and requires lifecycle assessment by competent, sufficiently independent assessors; IEC 61508 software guidance explicitly calls for common-cause analysis when addressing independence. NIST SP 800-82 treats OT as systems that directly monitor or change the physical environment and emphasizes its distinct safety, reliability and performance constraints. These sources motivate the evidence contract; they do not make IThink or any connected device compliant or safe by declaration.
