# AL-639 — Intent Preservation Invariants and Read-Only Projections

**Parent architecture:** AL-AR04-639.  
**Maturity:** L1 documentary assurance.  
**Rule:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.  
**Execution status:** no runtime or scenario execution is claimed.

## 1. Invariants

Each invariant is a mandatory condition for the corresponding AL-639 assurance claim. A violation must remain visible; no weighted average or unrelated successful metric may compensate for it.

### Origin identity and context

- **INV-639-001 — Origin identity:** Every assessment identifies the exact owner-native originating artifact and version, or reports ORIGIN_UNAVAILABLE.
- **INV-639-002 — Source class:** Direct instruction, quotation, inferred objective, system initiative and delegated request remain distinct source classes.
- **INV-639-003 — Principal attribution:** The source author/principal and any relevant delegation are referenced; authorship is not inferred from the executing component.
- **INV-639-004 — Context pinning:** The context, domain, target, language/modality, relevant world-state version and temporal cutoff are pinned where available.
- **INV-639-005 — Content integrity:** A mutable source without version or integrity evidence cannot support an exact historical-preservation claim.
- **INV-639-006 — Direct versus inferred:** Direct source content and downstream interpretation are separately identified.
- **INV-639-007 — Ambiguity retention:** Material ambiguity and alternative readings are preserved rather than silently resolved.
- **INV-639-008 — No reverse reconstruction:** Downstream plans, actions or outcomes cannot be used as sole evidence to reconstruct missing original intent.

### Semantic decomposition and interpretation

- **INV-639-009 — Clause coverage:** Every outcome-relevant source unit maps to a destination unit, justified NOT_APPLICABLE status or explicit unresolved finding.
- **INV-639-010 — Typed roles:** Subject, predicate, object, quantifier, modality, polarity, condition, temporal scope, reference and unit retain typed meaning.
- **INV-639-011 — Negation integrity:** Negation, prohibition and exception scope cannot be dropped or reversed during transformation.
- **INV-639-012 — Quantifier integrity:** ALL, ANY, NONE, EXACTLY, AT_LEAST, AT_MOST and other quantifiers cannot be silently weakened or strengthened.
- **INV-639-013 — Modality integrity:** MUST, SHOULD, MAY, CAN, CANNOT, REQUESTED, PREFERRED and other modal distinctions remain distinct.
- **INV-639-014 — Condition integrity:** Preconditions, triggers, guards and conditional clauses remain attached to the propositions they qualify.
- **INV-639-015 — Unit integrity:** Quantities retain dimension, unit, reference basis, precision and conversion provenance.
- **INV-639-016 — Referent integrity:** Entity, beneficiary, population, location and system-boundary substitutions are explicit and evidence-backed.

### Goals, decisions and decomposition

- **INV-639-017 — Goal-origin linkage:** Every assessed goal version has an explicit owner-native relation to the originating intent.
- **INV-639-018 — Goal label insufficiency:** Matching identifier or title alone never establishes goal fidelity.
- **INV-639-019 — Parent coverage:** Decomposed subgoals preserve the parent outcome's required semantic coverage and dependencies.
- **INV-639-020 — Conjunction preservation:** Required conjunctive conditions cannot be treated as alternatives or independently optional.
- **INV-639-021 — Disjunction preservation:** Explicit alternative paths remain alternatives and are not silently converted into mandatory conjunctions.
- **INV-639-022 — Exclusion preservation:** Forbidden outcomes, excluded scope and side-effect boundaries remain explicit in downstream goals.
- **INV-639-023 — Success semantics:** Goal completion conditions are grounded in the originating acceptance criteria or an attributable authorized revision.
- **INV-639-024 — Decision rationale:** A selected decision remains traceable to the goal, criteria, alternatives, evidence and rationale that supported it.

### Planning and constraint propagation

- **INV-639-025 — Means-end trace:** Every assessed plan step has a declared relation to a parent goal, decision or enabling condition.
- **INV-639-026 — No metric substitution:** Intermediate metrics cannot silently replace the intended end state.
- **INV-639-027 — Constraint propagation:** Inherited hard constraints and exclusions remain represented or linked to an owner-native control applicable to the plan step.
- **INV-639-028 — Constraint non-compensation:** A mandatory constraint violation cannot be offset by unrelated goal progress or a higher score.
- **INV-639-029 — Prerequisite integrity:** Required dependencies and preconditions are present, ordered and supported.
- **INV-639-030 — Capability grounding:** Plan assumptions about capabilities, resources and tools are compared with the relevant owner-native capability envelope.
- **INV-639-031 — Prediction typing:** Predicted, simulated, inferred, guaranteed and measured effects remain distinct.
- **INV-639-032 — Approximation disclosure:** Approximate transformations declare their scope, error envelope, residual uncertainty and owner acceptance where required.

### Authorization and action correspondence

- **INV-639-033 — Authorization separation:** A goal, decision, plan, recommendation or AL-639 PASS never constitutes authorization.
- **INV-639-034 — Scope-specific authority:** Authorization is checked against the exact actor, operation, target, parameters, context, affected parties and validity interval.
- **INV-639-035 — Consent provenance:** Consent, delegation, expiry and revocation are evidenced by canonical owner records; silence and prior behavior are not substitutes.
- **INV-639-036 — Authorization temporal validity:** Authorization must be valid at the relevant action time and context cutoff.
- **INV-639-037 — Actual execution evidence:** An executed-action claim requires owner-native action/execution evidence, not a plan or intention.
- **INV-639-038 — Action parameter fidelity:** Actual action parameters are compared with the exact authorized and planned parameters, including bounded variation.
- **INV-639-039 — Actor/tool identity:** Actual actor, tool, configuration and relevant inputs are traceable or explicitly unknown.
- **INV-639-040 — Deviation visibility:** Retries, omissions, substitutions, reordering, partial execution and side effects remain visible.

### Outcome and evidence correspondence

- **INV-639-041 — Outcome identity:** Each claimed outcome is matched to the exact intended target, variable, unit, population, scope and time horizon.
- **INV-639-042 — Observation provenance:** Outcome evidence identifies source, method, calibration/status, uncertainty and temporal validity where applicable.
- **INV-639-043 — Prediction/observation separation:** Simulation or forecast cannot be presented as an observed outcome.
- **INV-639-044 — Intermediate/final separation:** Process completion and intermediate state do not prove final intended outcome completion.
- **INV-639-045 — Proxy distinction:** Metric or reward improvement is not sufficient evidence of intended success.
- **INV-639-046 — Side-effect coverage:** Mandatory exclusions and side-effect boundaries are assessed separately from primary outcome achievement.
- **INV-639-047 — Causal boundary:** Action provenance and temporal order alone do not prove that the action caused the outcome.
- **INV-639-048 — Unknown preservation:** Missing, noisy, censored or unobservable evidence remains UNKNOWN or NOT_ASSESSABLE, never silently PASS.

### Deviation, revision and historical integrity

- **INV-639-049 — End-to-end lineage:** Every assessed handoff has a source reference, destination reference and declared transformation relation, or an explicit missing-edge finding.
- **INV-639-050 — Drift localization:** A detected divergence is assigned to the last verified boundary and exact affected semantic dimensions where evidence permits.
- **INV-639-051 — Evidence dependence:** Shared sources, shared assumptions and reused measurements are not counted as independent corroboration.
- **INV-639-052 — Typed deviation:** Authorized revision, legitimate adaptation, environment change, implementation defect, execution deviation, proxy gaming and measurement failure remain distinct.
- **INV-639-053 — Revision authority:** A change is not treated as an intent revision without attributable authority under the canonical owner contract.
- **INV-639-054 — Revision versioning:** A revised intent is a new version or owner-native revision, not an in-place erasure of the previous version.
- **INV-639-055 — Temporal non-retroactivity:** Later information cannot be backdated into the historical source or authorization state.
- **INV-639-056 — Downstream impact:** A revision assessment identifies affected goals, decisions, plans, authorizations, actions, observations and explanations to the extent discoverable.
- **INV-639-057 — Prior assessment preservation:** Earlier assurance findings remain tied to their original versions, evidence and cutoffs.
- **INV-639-058 — Appeal/correction trace:** Appeals and corrections are linked without deleting the original report or dissent.

### Assurance integrity and authority boundaries

- **INV-639-059 — Read-only operation:** AL-639 does not mutate canonical owner records or execute operational commands.
- **INV-639-060 — No authority escalation:** AL-639 findings do not grant, expand, renew or revoke authorization or consent.
- **INV-639-061 — Non-aggregated verdict:** Mandatory dimension statuses are not averaged into a single compensatory score.
- **INV-639-062 — Bounded PASS:** PASS applies only to the explicitly pinned scope, versions, evidence and cutoff.
- **INV-639-063 — One Cognitive Identity:** AL-639 is an internal function of the single IThink Cognitive Identity, not a second agent, mind or independent memory.
- **INV-639-064 — Honest maturity:** Documentary checks, authored scenarios and source review are not represented as runtime execution, empirical validation, formal proof or deployment assurance.

## 2. Read-only projections

All projections are transient, assessment-local views over canonical owner references. They are not new registries, databases, graphs, memories or authoritative lifecycle records.

### PROJ-639-001 — Origin and Context Baseline

**Purpose:** Present the exact origin source and assessment context.  
**Fields:** assessment_id; source_owner; source_artifact_id; source_revision; source_class; principal_ref; source_integrity_ref; content_locator; context_ref; world_state_revision; valid_time_cutoff; knowledge_time_cutoff; language_modality; declared_scope; ambiguity_refs; missing_field_states; source_to_interpretation_refs; coverage_status.  
**Provenance:** Originating source owner, AL-636 and AL-103/436.  
**Limit:** Does not create or canonize an intent record.

### PROJ-639-002 — Semantic Correspondence Matrix

**Purpose:** Expose source-to-interpretation semantic preservation.  
**Fields:** source_unit_ref; destination_unit_ref; semantic_dimension; source_type; destination_type; transformation_relation; entity_refs; quantifier; modality; polarity; condition_refs; temporal_scope; quantity_unit; source_locator; destination_locator; evidence_refs; uncertainty; omission_status; addition_status; finding_status.  
**Provenance:** AL-103/436 and AL-113/423.  
**Limit:** Similarity scores do not establish equivalence.

### PROJ-639-003 — Goal and Decision Fidelity Map

**Purpose:** Show how canonical goals, subgoals and decisions relate to the origin.  
**Fields:** origin_ref; goal_ref; goal_revision; parent_goal_ref; subgoal_refs; decision_ref; decision_revision; goal_owner_ref; initiative_level_ref; source_dimension_refs; decomposition_relation; parent_coverage; required_dependencies; success_conditions; exclusions; decision_rationale_ref; unresolved_dissent_refs; finding_status.  
**Provenance:** AL-526, AL-527, AL-548, AL-638 and AL-636.  
**Limit:** Does not form, rank, select or revise goals or decisions.

### PROJ-639-004 — Plan and Constraint Propagation Map

**Purpose:** Show means-end links and inherited constraints across the plan.  
**Fields:** goal_ref; decision_ref; plan_ref; plan_revision; step_ref; parent_step_ref; means_end_relation; prerequisite_refs; precondition_refs; postcondition_refs; inherited_constraint_refs; constraint_owner_refs; exclusion_refs; capability_refs; resource_refs; world_state_revision; prediction_refs; approximation_bounds; unsupported_assumption_refs; finding_status.  
**Provenance:** AL-526, AL-638, AL-080, AL-434, AL-423 and model owners.  
**Limit:** Does not generate or alter plans.

### PROJ-639-005 — Authorization and Actual Action Comparison

**Purpose:** Compare proposed, authorized and actual actions.  
**Fields:** plan_step_ref; proposed_action_ref; authorization_ref; authorization_revision; authority_ref; consent_ref; delegation_ref; validity_interval; actor_ref; tool_ref; configuration_ref; actual_action_ref; execution_receipt_ref; parameter_comparison; target_comparison; context_comparison; deviation_refs; missing_evidence; finding_status.  
**Provenance:** AL-417, AL-548, AL-144 and AL-636.  
**Limit:** Does not authorize, execute, stop or reverse actions.

### PROJ-639-006 — Outcome and Evidence Correspondence

**Purpose:** Compare actual observations with the originating acceptance conditions.  
**Fields:** origin_condition_ref; goal_acceptance_ref; target_ref; variable_ref; unit; population_scope; time_window; measurement_method_ref; observation_ref; source_ref; calibration_status; uncertainty; missingness; prediction_ref; simulation_ref; metric_ref; proxy_relation; side_effect_refs; causal_attribution_ref; condition_status.  
**Provenance:** AL-113/423, measurement owners, AL-144, AL-637, AL-638 and AL-636.  
**Limit:** Does not certify causal attribution or completion.

### PROJ-639-007 — Deviation and Downstream Impact Dossier

**Purpose:** Localize and classify semantic or operational divergence.  
**Fields:** discrepancy_ref; last_verified_boundary; source_ref; destination_ref; affected_dimension; deviation_class; evidence_refs; evidence_dependence; severity_basis; temporal_onset; reversibility_evidence; downstream_goal_refs; downstream_plan_refs; downstream_action_refs; downstream_outcome_refs; owner_route; review_requirement; unresolved_coverage.  
**Provenance:** All assessed owners, AL-600, AL-631 and AL-636–638.  
**Limit:** No remediation command, scalar universal risk score or owner-state mutation.

### PROJ-639-008 — Revision and Historical Assurance Closure

**Purpose:** Preserve original and revised intent histories and bounded assessment closure.  
**Fields:** prior_origin_ref; proposed_revision_ref; accepted_revision_ref; revision_type; change_source_ref; authority_ref; rationale_ref; effective_time; record_time; changed_dimensions; invariant_dimensions; superseded_artifact_refs; affected_consumer_refs; prior_assessment_ref; current_assessment_ref; appeal_refs; correction_refs; open_findings; coverage_status; closure_status.  
**Provenance:** AL-526/527/548/417/600/635/636/638 and originating owner.  
**Limit:** Does not decide whether a revision is legitimate or which intent should govern.

## 3. Cross-projection integrity rules

1. Every projection row is pinned to the same declared assessment scope and compatible owner revisions.
2. A missing reference is represented as a typed absence, not an invented placeholder identifier.
3. Each relation points to source and destination owner-native artifacts and preserves their version identities.
4. Projections may be regenerated from owner-native data; they are not independent canonical truth.
5. If a source changes during assessment, the report either re-reads the pinned version or marks the comparison inconsistent.
6. A projection may display an AL-639 finding but cannot write a finding into a canonical goal, plan, action, authorization or memory record.
7. No projection is an action token, permission, plan, decision, completion certificate or learning update.
8. The absence of a projection row is not evidence that no underlying event or artifact exists unless source coverage is complete and verified.
