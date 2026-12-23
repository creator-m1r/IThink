# AL-AR04-642 — Cross-Hazard Interaction, Common-Cause and Cumulative Safety Assurance

**Identifier:** AL-AR04-642 / AL-642  
**Maturity:** L1 documentary, read-only cross-owner assurance specification  
**Parent:** AL-AR04-641 / PR #409  
**Architecture:** one Cognitive Identity, one shared cognitive memory, one canonical World Model, canonical safety and hazard owners  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Authority:** assessment and evidence routing only. AL-642 does not create hazards, select controls, accept risk, authorize deployment or execute protective actions.

## 1. Purpose and accepted gap

AL-642 assesses whether a system remains acceptably constrained when multiple individually analyzed hazards, controls, safeguards, operating modes, people, software components and external dependencies interact.

The repository already has detailed hazard, safety, security, ethics, verification and requirement-closure owners. AL-624 assesses atomic requirement-to-runtime safety evidence closure: a particular hazard/safety goal and requirement are traced through architecture, deployed configuration, runtime observation, monitor verdict, supervisory response, fallback/physical effect and reviewable evidence. AL-603 supplies argument construction and defeasible reasoning; AL-602 preserves verification semantics; 00AC/00AD govern security, rights and autonomy.

**Accepted gap:** a read-only system-level assurance layer that examines the composition *between* those atomic closures. Several requirements may each appear closed while their controls conflict, share an unexamined dependency, fail from a common cause, interact through timing or resource contention, or jointly create a hazard that is absent from each local analysis. Individually functioning elements can also interact unsafely without any component failure.

AL-642 does not repeat atomic requirement closure and does not create a new hazard-analysis method or safety-case store. It checks whether the existing owner-native evidence supports system-level conclusions across interactions, dependencies, concurrent/cumulative exposure and residual risk.

## 2. Repository audit and canonical ownership

| Existing owner | Canonical responsibility retained | AL-642 boundary |
|---|---|---|
| 00AC | Security threat model, trust boundaries, unauthorized interference, safe behavior under uncertainty | Consumes threat and dependency evidence; does not create a security engine. |
| 00AD | Human rights, stakeholder impact, autonomy, consent, accountability and ethics | Consumes rights/impact constraints and responsible-owner decisions; does not adjudicate values. |
| 00AE / 00AF | Collective interaction, distributed cognition, environment interaction and feedback | Supplies human/system interaction context; AL-642 assesses cross-hazard safety consequences. |
| AL-548 and canonical authority owners | Roles, permissions, authorization and accountability | Retain authority over control and risk-acceptance decisions. |
| AL-602 | Verification semantics, owner-native receipts, scope and verdict interoperability | Supplies typed verification evidence; AL-642 does not verify or certify. |
| AL-603 | Argument cases, premises, warrants, qualifiers, assumptions, defeaters and rebuttals | Supplies the argument representation; AL-642 does not create a second argument graph. |
| AL-620 | External witness, checkpoint and independence semantics | Supplies evidence-independence findings; AL-642 checks their applicability to combined barriers. |
| AL-624 | Atomic requirement-to-runtime safety evidence closure | Remains the atomic closure owner. AL-642 composes across multiple hazards, requirements, controls and barriers. |
| AL-631 | End-to-end cognitive process reconstruction and system-cycle integrity | Supplies cross-owner process traces; AL-642 assesses combined safety interactions. |
| AL-633 | Executive control, attention, interruption and metacognitive regulation assurance | Supplies control/attention evidence; does not assess whole-system hazard composition. |
| AL-636 | Temporal semantics, historical truth and point-in-time reconstruction | Supplies time and chronology evidence; AL-642 assesses temporal hazard overlap and accumulation. |
| AL-638 / AL-639 | Normative continuity and intent-to-action integrity | Supply rights, constraints and intent references; AL-642 checks cross-control conflicts without changing them. |
| AL-640 / AL-641 | Detection coverage and recovery strategy/reversibility integrity | Supply detection and recovery evidence; AL-642 checks whether local defenses and recovery paths remain safe in combination. |

## 3. Core distinctions

1. **Component reliability ≠ system safety.** Individually functioning components may interact unsafely.
2. **Atomic closure ≠ system-level closure.** One requirement's evidence does not establish that combined requirements and controls are compatible.
3. **Independent instances ≠ independent barriers.** Shared data, models, clocks, power, networks, identity, procedures or maintenance can defeat multiple layers.
4. **Common-cause failure ≠ explicit functional dependency.** Both matter, but they must remain separately represented.
5. **Correlation ≠ proven common cause.** A statistical association alone does not identify a causal mechanism.
6. **Concurrent events ≠ causal sequence.** Temporal order and causality require owner-native evidence.
7. **No component failure ≠ no hazard.** Unsafe interaction, timing, feedback or control coordination may create a hazardous state.
8. **Redundancy ≠ defense in depth.** Duplicated channels can share vulnerabilities or assumptions.
9. **Local mitigation ≠ global risk reduction.** A fallback for one hazard may increase exposure to another.
10. **Residual risk ≠ absence of known incidents.** Open scenarios, evidence gaps and unknown interactions remain visible.
11. **Risk acceptance ≠ technical evidence.** Only the designated owner with valid authority may accept risk within its scope.
12. **No scalar safety score.** Incomparable hazards, uncertainties and stakeholder impacts cannot be collapsed into a universal number.

## 4. Assessment object and disposition vocabulary

The assessment object is a read-only join of owner-native references, not a new hazard register, risk ledger or safety case. It may include system configuration, operating envelope, losses, hazards, safety goals, atomic requirements, unsafe control actions, control/feedback paths, shared dependencies, common-cause evidence, temporal scenarios, barriers, verification receipts, runtime observations, residual-risk claims, owner decisions and change history.

Permitted findings include INTERACTION_IDENTIFIED, INTERACTION_NOT_ASSESSED, INTERACTION_EVIDENCE_INSUFFICIENT, COMMON_CAUSE_EXPOSURE, DEPENDENCY_CONFIRMED, DEPENDENCY_UNKNOWN, BARRIER_INDEPENDENCE_UNSUPPORTED, CONTROL_CONFLICT, CONTROL_COVERAGE_GAP, CUMULATIVE_EXPOSURE, CASCADING_PATH_PLAUSIBLE, TEMPORAL_OVERLAP_UNRESOLVED, ATOMIC_CLOSURE_NOT_COMPOSABLE, RESIDUAL_RISK_UNSUPPORTED, OWNER_ACCEPTANCE_PENDING, CONFIGURATION_OUT_OF_SCOPE and SYSTEM_ASSESSMENT_INCOMPLETE.

These are assessment findings only. They do not replace canonical hazard records, AL-624 atomic closure, AL-602 verification receipts, AL-603 argument cases, safety functions, risk acceptance, permits or deployment authority.

## 5. Eight detailed read-only procedures

### AL642.01 — System boundary, losses and interaction scope

**Purpose:** Establish the exact system configuration and system-level loss/hazard scope whose interactions are being assessed, without replacing canonical hazard ownership.

**Inputs:** AL-624 atomic closure assessments; canonical hazard/safety-goal/requirement references; deployed architecture/configuration; operating context and environmental assumptions; AL-00AC threat model; AL-00AD stakeholder and rights impact; AL-638 normative constraints.

**Operations:**
1. Pin the system-of-interest, intended use, deployment configuration, operating modes, time horizon and external environment to exact revisions.
2. Resolve canonical loss, hazard, safety-goal and requirement records; distinguish missing records from an empty hazard set.
3. Enumerate interacting technical, software, human, organizational, environmental and external-service elements only where supported by source evidence.
4. Identify shared dependencies, control/feedback paths, common resources, authority boundaries and interfaces crossing the system boundary.
5. Declare exclusions, assumptions, unknown interactions, stakeholder exposure and configuration applicability limits.
6. Publish a read-only boundary dossier; route missing or conflicting hazard definitions to their canonical owners.

**Output:** Versioned assessment boundary and interaction-scope map linking losses, hazards, safety constraints, system configuration, operating modes and canonical owners.

**Failure and recovery:** Preserve the failed assessment and exact source references. If system boundary, configuration, hazard identity, interaction evidence, temporal ordering, barrier independence, risk-acceptance authority or residual-risk assumptions cannot be established, report UNKNOWN or SYSTEM_ASSESSMENT_INCOMPLETE. Never infer safety from missing hazards, missing incidents, nominal component operation or an empty interaction list. Route missing or conflicting evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the system boundary, interaction scope, common-cause analysis, temporal exposure, control compatibility, barrier claims, residual-risk basis and conclusion from exact owner-native revisions.

### AL642.02 — Cross-hazard interaction and unsafe composition

**Purpose:** Identify interactions through which individually acceptable components, controls or requirement paths can jointly create unsafe system states.

**Inputs:** Canonical hazard and loss records; control structure; AL-624 closure evidence; AL-00AC trust boundaries; AL-00AD stakeholder constraints; AL-631 end-to-end cognitive cycle maps; temporal and causal owner evidence.

**Operations:**
1. Enumerate pairwise and higher-order hazard combinations within the declared system boundary and context; preserve unexamined combinations explicitly.
2. Identify interactions caused by timing, ordering, concurrency, incompatible control objectives, missing/late feedback, stale state, mode transitions or shared assumptions.
3. Distinguish unsafe interaction among functioning elements from component failure or malfunction; do not require a failed component to posit an interaction hazard.
4. Trace each plausible interaction to source-supported unsafe system conditions and affected loss/constraint references.
5. Record counterevidence, excluded combinations, interaction assumptions and unresolved scenarios without inventing causal certainty.
6. Issue interaction findings and owner-routed analysis obligations; do not generate or modify hazard records.

**Output:** Interaction assessment matrix linking hazard pairs/sets, triggering conditions, control actions, feedback, shared context and possible system-level loss paths.

**Failure and recovery:** Preserve the failed assessment and exact source references. If system boundary, configuration, hazard identity, interaction evidence, temporal ordering, barrier independence, risk-acceptance authority or residual-risk assumptions cannot be established, report UNKNOWN or SYSTEM_ASSESSMENT_INCOMPLETE. Never infer safety from missing hazards, missing incidents, nominal component operation or an empty interaction list. Route missing or conflicting evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the system boundary, interaction scope, common-cause analysis, temporal exposure, control compatibility, barrier claims, residual-risk basis and conclusion from exact owner-native revisions.

### AL642.03 — Common-cause, dependent failure and shared dependency analysis

**Purpose:** Assess whether apparently separate safeguards, detectors, evidence paths or controls depend on a common cause that can defeat them together.

**Inputs:** AL-624 control and monitor references; AL-640 common-mode detector evidence; AL-620 independence semantics; architecture dependency references; power, network, clock, model, data, identity, configuration, operator and environment dependencies.

**Operations:**
1. Resolve each claimed independent control, monitor, channel, evidence source and fallback to its exact implementation/configuration and owner.
2. Trace common inputs, shared models, data, clocks, power, network, identity, credentials, update pipelines, human procedures and environmental assumptions.
3. Distinguish common-cause failure, explicit functional dependency, correlated evidence, shared vulnerability and coincident timing; do not collapse these categories.
4. Check whether redundancy is real for the assessed failure class, including independence of sensing, decision, actuation, power and maintenance paths.
5. Preserve unknown dependencies and unavailable independence evidence; prohibit independence claims based only on different names or instances.
6. Report common-cause exposure and exact evidence gaps; no reliability calculation or safety-integrity assignment.

**Output:** Common-cause and dependency map with evidenced shared causes, dependent failure paths, independence claims and unknown dependency regions.

**Failure and recovery:** Preserve the failed assessment and exact source references. If system boundary, configuration, hazard identity, interaction evidence, temporal ordering, barrier independence, risk-acceptance authority or residual-risk assumptions cannot be established, report UNKNOWN or SYSTEM_ASSESSMENT_INCOMPLETE. Never infer safety from missing hazards, missing incidents, nominal component operation or an empty interaction list. Route missing or conflicting evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the system boundary, interaction scope, common-cause analysis, temporal exposure, control compatibility, barrier claims, residual-risk basis and conclusion from exact owner-native revisions.

### AL642.04 — Cumulative, cascading and concurrent hazard exposure

**Purpose:** Assess how hazards accumulate, propagate or overlap over time and whether independent local closure claims conceal a system-level exposure.

**Inputs:** Hazard scenarios and temporal records; event/causal lineage; resource and capability constraints; AL-636 point-in-time chronology; AL-624 runtime closure; AL-641 recovery and residual-effect records.

**Operations:**
1. Pin the time horizon, event-time semantics, operating phase and configuration for every hazard scenario.
2. Reconstruct partial-order sequences and concurrent intervals from owner-native temporal evidence; do not infer causal order from timestamps alone.
3. Identify accumulation, escalation, propagation, delayed feedback, repeated exposure and interaction with already degraded safeguards.
4. Check whether local containment or recovery leaves another hazard active or increases exposure elsewhere.
5. Record unbounded duration, missing event intervals, unknown propagation and unsupported worst-case assumptions as unresolved.
6. Publish a bounded temporal interaction view; no event ledger, simulator or incident manager is created.

**Output:** Cumulative exposure assessment with sequence, overlap, duration, propagation paths, shared constraints and residual exposure references.

**Failure and recovery:** Preserve the failed assessment and exact source references. If system boundary, configuration, hazard identity, interaction evidence, temporal ordering, barrier independence, risk-acceptance authority or residual-risk assumptions cannot be established, report UNKNOWN or SYSTEM_ASSESSMENT_INCOMPLETE. Never infer safety from missing hazards, missing incidents, nominal component operation or an empty interaction list. Route missing or conflicting evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the system boundary, interaction scope, common-cause analysis, temporal exposure, control compatibility, barrier claims, residual-risk basis and conclusion from exact owner-native revisions.

### AL642.05 — Cross-control compatibility and constraint conflict

**Purpose:** Assess whether safety controls, supervisory actions, human procedures and system objectives remain mutually compatible under combined operating conditions.

**Inputs:** AL-624 requirement/control/fallback references; AL-548 authority; AL-638 rights and normative constraints; AL-639 intent continuity; AL-633 executive regulation; canonical control and operational procedures.

**Operations:**
1. Resolve the control action, required feedback, controller, controlled process, preconditions and operating context for each control path.
2. Check simultaneous demands, priority assumptions, timing windows, incompatible setpoints, shared resources and contradictory safe-state definitions.
3. Assess missing, incorrect, too-early, too-late, out-of-order, prematurely terminated and excessively prolonged control actions.
4. Check that fallback or minimum-risk behavior for one hazard does not create another hazard or violate rights/consent constraints.
5. Preserve unresolved arbitration, authority and design conflicts; AL-642 does not decide which control wins.
6. Route each conflict to the safety/control/authority owner with the evidence needed for resolution.

**Output:** Control compatibility matrix showing compatible, conflicting, mutually inhibiting, uncovered and context-dependent controls with exact owners.

**Failure and recovery:** Preserve the failed assessment and exact source references. If system boundary, configuration, hazard identity, interaction evidence, temporal ordering, barrier independence, risk-acceptance authority or residual-risk assumptions cannot be established, report UNKNOWN or SYSTEM_ASSESSMENT_INCOMPLETE. Never infer safety from missing hazards, missing incidents, nominal component operation or an empty interaction list. Route missing or conflicting evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the system boundary, interaction scope, common-cause analysis, temporal exposure, control compatibility, barrier claims, residual-risk basis and conclusion from exact owner-native revisions.

### AL642.06 — Defense-in-depth and barrier independence integrity

**Purpose:** Assess whether multiple claimed protective layers provide distinct, applicable and adequately evidenced barriers for the relevant combined hazard scenarios.

**Inputs:** Canonical safety functions, barrier claims, AL-624 closure receipts, AL-620 witness/independence evidence, AL-640 detection coverage, AL-641 recovery strategy evidence, maintenance and configuration records.

**Operations:**
1. Enumerate claimed preventive, protective, detective, mitigative, recovery and human-supervisory barriers for each scoped scenario.
2. Verify each barrier's declared function, operating envelope, trigger, response time, owner, configuration and evidence validity.
3. Determine whether barriers are independent for the specific failure modes and common causes under assessment; avoid universal independence labels.
4. Identify common bypasses, shared failure modes, unavailable barriers, maintenance states and conditions where multiple layers degrade together.
5. Distinguish a barrier's existence from its availability, correct activation, effectiveness and verified protective outcome.
6. Report barrier coverage and dependence gaps without assigning SIL, certification or a global safety score.

**Output:** Barrier applicability and independence assessment, including shared dependencies, common-cause exposure, bypass paths and unverified layers.

**Failure and recovery:** Preserve the failed assessment and exact source references. If system boundary, configuration, hazard identity, interaction evidence, temporal ordering, barrier independence, risk-acceptance authority or residual-risk assumptions cannot be established, report UNKNOWN or SYSTEM_ASSESSMENT_INCOMPLETE. Never infer safety from missing hazards, missing incidents, nominal component operation or an empty interaction list. Route missing or conflicting evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the system boundary, interaction scope, common-cause analysis, temporal exposure, control compatibility, barrier claims, residual-risk basis and conclusion from exact owner-native revisions.

### AL642.07 — System-level residual risk and evidence sufficiency

**Purpose:** Assess whether residual risk claims remain justified after cross-hazard interactions, common causes and cumulative exposure are considered.

**Inputs:** Hazard interaction findings; barrier assessments; AL-602 verification receipts; AL-603 argument cases; AL-624 atomic closure; AL-00AD impact and stakeholder records; AL-638 normative constraints; owner risk acceptance records.

**Operations:**
1. Bind every residual-risk claim to the exact system configuration, operating context, affected parties, hazard scenarios and intended use.
2. Trace each claim to canonical hazards, requirements, controls, runtime evidence, verification receipts and relevant owner decisions.
3. Check whether interaction findings invalidate local assumptions or closure claims and whether new scenarios remain outside assessed scope.
4. Assess consequence severity, exposure, likelihood evidence and uncertainty only under owner-defined methods; do not aggregate incomparable quantities into one score.
5. Verify risk acceptance authority, stakeholder/rights constraints, expiry, assumptions and conditions requiring reassessment.
6. Issue a bounded sufficiency finding; absence of evidence or an unexamined interaction never becomes acceptable residual risk.

**Output:** System-level residual-risk evidence dossier preserving scenario-specific consequences, uncertainty, control gaps, owner acceptance and scope limits.

**Failure and recovery:** Preserve the failed assessment and exact source references. If system boundary, configuration, hazard identity, interaction evidence, temporal ordering, barrier independence, risk-acceptance authority or residual-risk assumptions cannot be established, report UNKNOWN or SYSTEM_ASSESSMENT_INCOMPLETE. Never infer safety from missing hazards, missing incidents, nominal component operation or an empty interaction list. Route missing or conflicting evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the system boundary, interaction scope, common-cause analysis, temporal exposure, control compatibility, barrier claims, residual-risk basis and conclusion from exact owner-native revisions.

### AL642.08 — Integrated system safety interaction assurance and change invalidation

**Purpose:** Reconstruct the cross-hazard argument from system losses through interacting hazards, controls, runtime evidence, barriers and residual-risk acceptance, then identify what changes invalidate it.

**Inputs:** AL-624 atomic closure references; AL-602 native verification receipts; AL-603 argument cases; AL-620 independence evidence; AL-631 system reconstruction; AL-636 chronology; AL-638–641 continuity, intent, detection and recovery findings; all relevant owner revisions.

**Operations:**
1. Reconstruct the exact assessment configuration and bind all owner evidence to compatible revisions and time scopes.
2. Join atomic closure findings without treating local closure as proof of system-level safety.
3. Verify interaction scenarios, common causes, cumulative exposure, control compatibility and barrier independence are all represented or explicitly excluded.
4. Trace system-level conclusions to owner-native evidence, assumptions, defeaters, counterevidence, stakeholder impact and residual-risk acceptance authority.
5. Evaluate changes to architecture, models, software, data, procedures, environment, human roles, external services and operating envelope for invalidation scope.
6. Publish a read-only assurance result and reassessment routing; no safety case authoring, approval, permit, deployment decision or protective control is created.

**Output:** Versioned read-only Cross-Hazard Interaction Assurance dossier with explicit closure limits, open interactions, shared causes, barrier dependencies and reassessment triggers.

**Failure and recovery:** Preserve the failed assessment and exact source references. If system boundary, configuration, hazard identity, interaction evidence, temporal ordering, barrier independence, risk-acceptance authority or residual-risk assumptions cannot be established, report UNKNOWN or SYSTEM_ASSESSMENT_INCOMPLETE. Never infer safety from missing hazards, missing incidents, nominal component operation or an empty interaction list. Route missing or conflicting evidence to the canonical owner; do not mutate owner state.

**Verification obligation:** An independent reviewer can reconstruct the system boundary, interaction scope, common-cause analysis, temporal exposure, control compatibility, barrier claims, residual-risk basis and conclusion from exact owner-native revisions.

## 6. Global invariants

- Every assessment is bound to an exact system-of-interest, deployed configuration, intended use, operating envelope, environmental assumptions and time horizon.
- Canonical owners retain authority over losses, hazards, requirements, safety functions, security threats, rights, controls, verification and risk acceptance.
- Atomic requirement closure is necessary evidence but is not sufficient proof of system-level safety.
- Individually closed requirements are not presumed mutually compatible.
- Interaction analysis includes functioning components and unsafe interactions that do not require a component failure.
- Pairwise analysis does not prove completeness of higher-order combinations.
- Unexamined combinations remain explicitly unassessed; they are not treated as safe.
- Common-cause failure, explicit functional dependency, correlated evidence, shared vulnerability and coincident timing remain distinct.
- Independence is scenario- and failure-class-specific, not a permanent global property.
- Different component names, vendors, instances, channels or teams do not by themselves prove independence.
- Shared models, data, clocks, networks, power, identity, credentials, update pipelines, procedures and environments are checked where relevant.
- Redundancy claims identify the exact failure modes against which redundancy is asserted.
- Temporal ordering uses owner-native event-time and partial-order semantics; timestamps alone do not prove causation.
- Cumulative exposure preserves duration, repetition, overlap, delayed feedback and degraded-barrier intervals.
- Local containment, fallback or recovery is checked for adverse effects on other hazards and system constraints.
- Control conflicts preserve their authority and are never arbitrated by AL-642.
- Preventive, detective, protective, mitigative, recovery and supervisory barriers remain separate categories.
- Barrier existence does not prove availability, correct activation, effectiveness or a verified protective outcome.
- Residual-risk claims retain assumptions, exclusions, uncertainty, open interactions and owner acceptance evidence.
- Risk acceptance is valid only when issued by the canonical authorized owner for the exact scope and configuration.
- No universal scalar safety score is created from incomparable risks or evidence.
- A change to configuration, model, data, software, procedures, roles, external services or operating envelope triggers owner-directed impact review where dependencies apply.
- Missing evidence, unknown interactions and unexamined scenarios never become evidence of safety.
- Every system-level conclusion preserves provenance, defeaters, counterevidence and scope limitations.
- The assessment is conditional on its declared operational envelope; behavior outside that envelope remains explicitly unassessed.
- Reassessment triggers are linked to the exact owner and dependency path whose revision invalidates prior evidence.

## 7. Required owner interfaces and evidence

AL-642 consumes exact references from canonical owners. Minimum evidence includes: system boundary and configuration; intended use and operating modes; loss/hazard/safety-goal/requirement identifiers; control structure and feedback paths; atomic AL-624 closure receipts; shared dependency and independence claims; temporal and causal event references; barrier declarations and availability evidence; verification receipts; runtime observations; residual-risk claims; authorized acceptance records; stakeholder and rights constraints; and configuration-change history.

Every evidence item identifies its canonical owner, source revision, configuration applicability, time semantics, scope, integrity status, assumptions, exclusions and known omissions. If owner-native evidence is unavailable, the assessment remains incomplete. No global risk probability, universal failure rate, common-cause factor or safety-integrity level is invented.

## 8. Failure handling and reassessment

Failure classes include incomplete system boundary, missing hazard owner, inconsistent configuration, unknown operating mode, unexamined higher-order interaction, shared dependency omitted, false independence claim, common-cause evidence unavailable, control conflict, incompatible fallback behavior, concurrent hazard overlap, cascading exposure, incomplete barrier availability evidence, stale atomic closure, invalid risk acceptance, unmodeled external actor, rights/consent conflict, missing runtime observation and change-impact uncertainty.

Reassessment consumes new owner-native evidence and creates a new assessment version. It does not revise prior findings, rewrite incident history, authorize a control, accept risk or certify deployment. Previously unassessed interactions remain unassessed until their scope and evidence are supplied.

## 9. Explicit non-goals

AL-642 creates no hazard register, risk database, safety case repository, system model, control structure editor, STPA engine, FMEA engine, fault-tree engine, Bayesian risk engine, simulator, runtime monitor, safety controller, interlock, fallback controller, permit system, risk-acceptance authority, certification process, assurance graph, evidence store or second mind. It does not assign SIL, certify compliance, calculate a universal residual-risk score, replace domain-specific standards or guarantee absence of unknown hazards.

## 10. Maturity and acceptance gate

**Maturity: L1 documentary assurance specification only.** All EXP-642 scenarios are NOT_STARTED. Structural document checks do not prove semantic correctness, hazard completeness, runtime conformance, empirical risk reduction, safety certification, regulatory compliance or AGI. No tests, benchmarks, runtime integrations, database migrations, CI workflows or GitHub Actions are included or run.

Acceptance requires eight complete read-only procedures with six operations each; 64 unique sequential invariants; eight unique projections; 32 complete validation scenarios explicitly NOT_STARTED; Research 234 indexed; exact canonical owner boundaries reviewed; and every claim bounded by owner-native evidence.
