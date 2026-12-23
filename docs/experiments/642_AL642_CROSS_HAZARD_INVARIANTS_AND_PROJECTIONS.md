# AL-642 — Cross-Hazard Interaction Invariants and Read-Only Projections

## 1. Invariants

- **INV-642-001 — System boundary identity:** Each assessment is bound to an exact system-of-interest and boundary revision.
- **INV-642-002 — Deployment configuration pinning:** Every closure and interaction claim identifies the deployed configuration to which it applies.
- **INV-642-003 — Operating envelope pinning:** Every claim states the operating modes, environmental assumptions and intended-use envelope.
- **INV-642-004 — Canonical loss ownership:** Loss definitions and stakeholder impact records remain owned by their canonical source.
- **INV-642-005 — Canonical hazard ownership:** Hazard identity, semantics and revision are resolved from the canonical hazard owner.
- **INV-642-006 — Atomic closure distinction:** An AL-624 atomic closure receipt is not silently interpreted as system-wide safety.
- **INV-642-007 — System-level composition requirement:** Cross-hazard composition is explicitly assessed rather than inferred from local results.
- **INV-642-008 — Higher-order interaction coverage:** Pairwise review does not imply complete coverage of three-way or higher-order interactions.
- **INV-642-009 — Non-failing component interaction:** Unsafe interactions among correctly functioning elements remain within scope.
- **INV-642-010 — Unsafe control action context:** Unsafe control action findings retain the specific context and worst-case assumptions that make them unsafe.
- **INV-642-011 — Control action timing:** Missing, mistimed, out-of-order, prematurely stopped and excessively prolonged controls remain distinguishable.
- **INV-642-012 — Feedback adequacy:** Feedback absence, delay, corruption and incorrect interpretation remain distinct evidence states.
- **INV-642-013 — Shared dependency inventory:** Relevant shared resources, assumptions and dependencies are inventoried or explicitly unknown.
- **INV-642-014 — Common-cause distinction:** Common-cause failure is not conflated with a modeled functional dependency.
- **INV-642-015 — Functional dependency distinction:** Functional dependency is not conflated with statistical correlation or coincidence.
- **INV-642-016 — Correlation versus causation:** Correlation is not asserted as a proven causal mechanism without causal evidence.
- **INV-642-017 — Independence is scope-specific:** Independence is evaluated for the specific barrier, scenario and failure class.
- **INV-642-018 — Different names do not prove independence:** Different names, vendors or instances do not establish independence.
- **INV-642-019 — Shared data dependency:** Shared input data and upstream sources are examined for common-mode effects.
- **INV-642-020 — Shared model dependency:** Shared models, prompts, algorithms and model updates are examined as potential common causes.
- **INV-642-021 — Shared clock dependency:** Clock synchronization and shared time sources are examined where timing affects safety.
- **INV-642-022 — Shared infrastructure dependency:** Power, network, cooling, storage and other infrastructure dependencies are examined where applicable.
- **INV-642-023 — Shared identity and credential dependency:** Shared identities, credentials, permissions and trust roots are examined where relevant.
- **INV-642-024 — Common update pipeline dependency:** Common build, deployment, update and configuration pipelines are considered as shared dependencies.
- **INV-642-025 — Human procedure common cause:** Human procedures, training, workload and operator assumptions may create common-cause exposure.
- **INV-642-026 — Environmental common cause:** Environmental conditions affecting multiple safeguards are retained as common-cause candidates.
- **INV-642-027 — Redundancy failure-class scope:** Redundancy is claimed only against named failure classes and declared configurations.
- **INV-642-028 — Barrier category distinction:** Preventive, detective, protective, mitigative, recovery and supervisory barriers remain distinct.
- **INV-642-029 — Barrier existence versus availability:** Barrier existence is not treated as proof that the barrier is available in the assessed mode.
- **INV-642-030 — Barrier activation evidence:** Correct activation and response require owner-native evidence, not design intent alone.
- **INV-642-031 — Barrier effectiveness evidence:** Effectiveness requires evidence of the claimed protective outcome within scope.
- **INV-642-032 — Fallback cross-hazard impact:** A fallback for one hazard is checked for adverse effects on other hazards.
- **INV-642-033 — Control objective compatibility:** Simultaneous control objectives and required states are checked for incompatibility.
- **INV-642-034 — Simultaneous control demand:** Concurrent control demands preserve timing, resource and authority constraints.
- **INV-642-035 — Control authority preservation:** AL-642 does not choose between conflicting controls or change control authority.
- **INV-642-036 — Temporal partial-order preservation:** Temporal order is reconstructed from valid event and partial-order semantics.
- **INV-642-037 — Event time versus observation time:** Event occurrence time is not conflated with observation, receipt or processing time.
- **INV-642-038 — Concurrent hazard overlap:** Concurrent hazards and overlapping exposure intervals remain visible.
- **INV-642-039 — Cumulative exposure duration:** Repeated and prolonged exposure is not hidden by a single incident count.
- **INV-642-040 — Repeated exposure accounting:** Potential cascading paths preserve each supported propagation step and uncertainty.
- **INV-642-041 — Cascading propagation trace:** Periods when barriers are degraded, bypassed, unavailable or under maintenance remain explicit.
- **INV-642-042 — Degraded barrier interval:** Local mitigation is not assumed to reduce total system exposure without cross-hazard evidence.
- **INV-642-043 — Local mitigation versus global exposure:** Every residual-risk claim is bound to a scenario, configuration, context and time horizon.
- **INV-642-044 — Residual risk scope:** Uncertainty in residual-risk evidence remains visible and is not converted into certainty.
- **INV-642-045 — Residual risk uncertainty:** Assumptions, exclusions and boundary conditions supporting residual-risk claims are explicit.
- **INV-642-046 — Residual risk assumptions:** Risk acceptance is valid only from the canonical authorized owner and within its declared scope.
- **INV-642-047 — Risk acceptance authority:** Stakeholder, rights, consent and normative constraints remain applicable to system-level conclusions.
- **INV-642-048 — Stakeholder and rights constraints:** Incomparable risks are not collapsed into a universal scalar safety score.
- **INV-642-049 — No universal risk scalar:** No failure probability or common-cause factor is invented without an owner-approved method and data.
- **INV-642-050 — No invented failure probability:** No safety-integrity level is assigned by this assurance specification.
- **INV-642-051 — No unsupported SIL assignment:** Configuration changes trigger review of affected interaction and closure dependencies.
- **INV-642-052 — Configuration change invalidation:** Operating mode changes trigger review when they alter control or hazard conditions.
- **INV-642-053 — Operating mode change invalidation:** External service or supplier changes trigger owner-directed dependency reassessment.
- **INV-642-054 — External service change invalidation:** Changes to procedures, roles or training trigger review of human-system interaction assumptions.
- **INV-642-055 — Procedure and role change invalidation:** Unknown interaction findings remain UNKNOWN until discriminating evidence is available.
- **INV-642-056 — Unknown interaction remains unknown:** Unexamined combinations remain NOT_ASSESSED rather than implicitly acceptable.
- **INV-642-057 — Unassessed combination remains unassessed:** Absence of incident reports, sensors or records is not evidence that a hazard is absent.
- **INV-642-058 — Missing evidence is not safety evidence:** Defeaters, contradictory evidence and rejected scenarios remain linked to the conclusion.
- **INV-642-059 — Counterevidence and defeaters retained:** Verification receipts retain native meaning, scope and issuing owner.
- **INV-642-060 — Owner-native verification receipts:** AL-642 does not mutate canonical hazards, requirements, controls or safety functions.
- **INV-642-061 — Read-only assessment boundary:** Every assessment version is immutable; new evidence creates a new version.
- **INV-642-062 — No hazard/control mutation:** An independent reviewer can reconstruct each system-level finding from exact owner-native references.
- **INV-642-063 — Historical assessment immutability:** The assessment is conditional on its declared operational envelope; behavior outside it remains explicitly unassessed.
- **INV-642-064 — Independent reconstruction:** Reassessment triggers are linked to the exact owner and dependency path whose revision invalidates prior evidence.

### PROJ-642-001 — System boundary and hazard scope

Losses, hazards, operating modes, deployment configuration, stakeholders and explicit exclusions.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-642-002 — Cross-hazard interaction matrix

Pairwise and higher-order interactions, unsafe control actions, temporal conditions and system-level consequences.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-642-003 — Common-cause and shared dependency map

Shared data, models, clocks, infrastructure, identities, procedures, update pipelines and unknown dependencies.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-642-004 — Cumulative and cascading exposure timeline

Overlapping intervals, repeated exposure, propagation paths, delayed feedback and degraded-barrier periods.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-642-005 — Cross-control compatibility matrix

Control objectives, timing, feedback, authority, fallback behavior and unresolved conflicts.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-642-006 — Defense-in-depth independence view

Barrier function, applicability, availability, independence scope, common causes and outcome evidence.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-642-007 — Residual-risk evidence dossier

Scenario-specific residual claims, uncertainty, assumptions, counterevidence and authorized acceptance.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.

### PROJ-642-008 — Integrated cross-hazard assurance dossier

Atomic closures composed across system interactions, configuration changes, open gaps and reassessment routing.

**Access:** Read-only, disposable projection over canonical owner records. **Authority:** None.
