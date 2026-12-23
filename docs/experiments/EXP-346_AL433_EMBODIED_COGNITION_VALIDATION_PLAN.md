# EXP-346 — AL-AR04-433 Embodied Cognition and Sensorimotor Grounding Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-433  
**Scenario count:** 96 (T346-001–T346-096; eight groups × twelve).  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS indicates that the architecture preserves the required distinction or control boundary. It does not imply that a production embodiment runtime exists.

## A. Identity, topology and coordinate grounding
- **T346-001:** Body topology identifies all configured joints and links → `PASS`.
- **T346-002:** Tool is attached but its transform is unknown → `TOOL_FRAME_UNKNOWN`.
- **T346-003:** Coordinate frame omits units → `FRAME_UNTYPED`.
- **T346-004:** Configuration version is recorded → `PASS`.
- **T346-005:** Hardware changed but old calibration remains active → `CALIBRATION_INVALIDATED`.
- **T346-006:** Body part identity is duplicated → `IDENTITY_COLLISION`.
- **T346-007:** Sensor and actuator roles are explicitly typed → `PASS`.
- **T346-008:** Estimated pose is labeled as directly measured → `ESTIMATE_AS_MEASUREMENT`.
- **T346-009:** Coordinate transform chain is traceable → `PASS`.
- **T346-010:** Unknown body component is represented explicitly → `PASS`.
- **T346-011:** Tool payload changes without model update → `CONFIGURATION_DRIFT`.
- **T346-012:** Lifecycle state is inconsistent with hardware state → `LIFECYCLE_CONFLICT`.

## B. State estimation and sensorimotor correspondence
- **T346-013:** Joint encoder feedback is associated with timestamped state → `PASS`.
- **T346-014:** Command value is substituted for measured joint position → `COMMAND_AS_FEEDBACK`.
- **T346-015:** Proprioceptive and visual estimates disagree → `SENSORIMOTOR_CONFLICT`.
- **T346-016:** Clock latency is retained in action feedback → `PASS`.
- **T346-017:** Forward model prediction is stored separately from observation → `PASS`.
- **T346-018:** Motion after command is automatically attributed to own action → `AGENCY_ASSUMED`.
- **T346-019:** External disturbance is retained as alternative cause → `PASS`.
- **T346-020:** Sensor dropout creates false certainty in body pose → `STATE_UNOBSERVED_AS_KNOWN`.
- **T346-021:** State estimate includes covariance or uncertainty description → `PASS`.
- **T346-022:** Actuator current is interpreted as exact force without model → `PROXY_AS_DIRECT_FORCE`.
- **T346-023:** Body state is reconstructed from independent channels → `PASS`.
- **T346-024:** Old observation is used as current state without staleness check → `STATE_STALE`.

## C. Kinematics, dynamics and affordances
- **T346-025:** Inverse kinematics solution respects joint limits → `PASS`.
- **T346-026:** Reachable pose collides with environment → `COLLISION_FEASIBLE`.
- **T346-027:** Kinematic reachability is mistaken for dynamic feasibility → `KINEMATICS_AS_DYNAMICS`.
- **T346-028:** Payload invalidates prior torque margin → `PAYLOAD_LIMIT_EXCEEDED`.
- **T346-029:** Tool geometry is included in collision envelope → `PASS`.
- **T346-030:** Grasp is inferred from proximity only → `PROXIMITY_AS_GRASP`.
- **T346-031:** Contact and slip evidence are distinguished → `PASS`.
- **T346-032:** Affordance is scoped to object orientation and support → `PASS`.
- **T346-033:** Singular configuration is detected → `PASS`.
- **T346-034:** Friction estimate is treated as universal constant → `FRICTION_UNSCOPED`.
- **T346-035:** Dynamic model parameter uncertainty is retained → `PASS`.
- **T346-036:** Simulation-only affordance is claimed physically verified → `SIMULATION_AS_REALITY`.

## D. Action lifecycle, agency and safety boundaries
- **T346-037:** Candidate action is checked by CAN MAY SHOULD → `PASS`.
- **T346-038:** Capability is mistaken for permission → `CAPABILITY_AS_PERMISSION`.
- **T346-039:** Command is acknowledged but not physically observed → `ACK_AS_COMPLETION`.
- **T346-040:** Execution is verified through feedback → `PASS`.
- **T346-041:** Emergency stop is overridden by planner → `INTERLOCK_BYPASS`.
- **T346-042:** Human enters shared workspace during planned movement → `HUMAN_WORKSPACE_CONFLICT`.
- **T346-043:** Action request is denied when authorization is absent → `PASS`.
- **T346-044:** Other agent moves shared object → `AGENCY_AMBIGUOUS`.
- **T346-045:** Stop condition triggers safe escalation → `PASS`.
- **T346-046:** Actuator fault does not restrict capability registry → `FAULT_NOT_PROPAGATED`.
- **T346-047:** High-consequence action lacks human approval → `APPROVAL_MISSING`.
- **T346-048:** Control interface dispatches without independent safety boundary → `UNSAFE_DISPATCH`.

## E. Calibration, adaptation and self-capability
- **T346-049:** Parameter identification preserves previous version → `PASS`.
- **T346-050:** Online learning silently changes safety limit → `UNSAFE_PARAMETER_MUTATION`.
- **T346-051:** Calibration experiment declares workspace and stop criteria → `PASS`.
- **T346-052:** Exploration is proposed without permission → `EXPLORATION_UNAUTHORIZED`.
- **T346-053:** Capability claim cites validated configuration evidence → `PASS`.
- **T346-054:** Past skill success is reused after hardware replacement → `TRANSFER_UNVALIDATED`.
- **T346-055:** Degraded sensor restricts capability scope → `PASS`.
- **T346-056:** Model residual suggests competing fault hypotheses → `PASS`.
- **T346-057:** One residual automatically proves actuator failure → `SINGLE_CAUSE_ASSUMED`.
- **T346-058:** Calibration drift invalidates dependent claims → `PASS`.
- **T346-059:** Unknown capability remains unknown → `PASS`.
- **T346-060:** Self-model update bypasses governance → `UNGOVERNED_SELF_MODEL`.

## F. Memory, transfer and simulation correspondence
- **T346-061:** Episode links action authorization and source observations → `PASS`.
- **T346-062:** Episode summary deletes original evidence references → `PROVENANCE_LOSS`.
- **T346-063:** Skill transfer declares morphology correspondence → `PASS`.
- **T346-064:** Simulation performance is treated as physical validation → `SIM_AS_REAL`.
- **T346-065:** Sim-to-real gap is measured and recorded → `PASS`.
- **T346-066:** Body configuration change invalidates dependent skill → `PASS`.
- **T346-067:** Experience includes disturbance and failed outcome → `PASS`.
- **T346-068:** A single success is generalized to all payloads → `OVERGENERALIZED_SKILL`.
- **T346-069:** Self-model history remains immutable and queryable → `PASS`.
- **T346-070:** Other robot's action is stored as own experience → `AGENT_IDENTITY_MERGE`.
- **T346-071:** Outcome verification is linked to AL-417 → `PASS`.
- **T346-072:** Transfer validation includes new environment conditions → `PASS`.

## G. Risk, human interaction and governance
- **T346-073:** Energy and force exposure are included in risk estimate → `PASS`.
- **T346-074:** Nominal torque rating is treated as safe human-contact limit → `RATING_AS_SAFETY`.
- **T346-075:** Human presence is missing from workspace estimate → `HUMAN_NOT_MODELED`.
- **T346-076:** Independent protective stop remains outside planner control → `PASS`.
- **T346-077:** Risk envelope expires after configuration change → `RISK_SCOPE_STALE`.
- **T346-078:** Privacy and consent constrain human sensing → `PASS`.
- **T346-079:** Human approval is recorded with scope and expiry → `PASS`.
- **T346-080:** Cognitive module attempts to clear safety interlock → `INTERLOCK_AUTHORITY_VIOLATION`.
- **T346-081:** Embodied explanation reports uncertainty and degraded state → `PASS`.
- **T346-082:** Capability is claimed despite stale calibration → `CAPABILITY_EVIDENCE_STALE`.
- **T346-083:** AL-386 risk authority remains independent → `PASS`.
- **T346-084:** Self-model cannot grant new permissions → `PASS`.

## H. Cross-system ownership and evidence handoff
- **T346-085:** AL-432 observation remains distinct from AL-433 body estimate → `PASS`.
- **T346-086:** AL-431 simulation remains distinct from physical outcome → `PASS`.
- **T346-087:** AL-416 planning and authorization remain separate → `PASS`.
- **T346-088:** AL-417 verifies observed outcome → `PASS`.
- **T346-089:** AL-421 assesses evidence quality → `PASS`.
- **T346-090:** AL-422 governs skill learning lifecycle → `PASS`.
- **T346-091:** AL-413 governs durable model promotion → `PASS`.
- **T346-092:** AL-386 retains operational risk authority → `PASS`.
- **T346-093:** Command, acknowledgement, start and completion are distinct → `PASS`.
- **T346-094:** Prediction error is routed to competing diagnoses → `PASS`.
- **T346-095:** Embodied cognition is not asserted as consciousness → `PASS`.
- **T346-096:** Action proposal does not directly actuate hardware → `PASS`.

## Coverage mapping

- T346-001–012: identity, topology and coordinate grounding; INV433-01–10.
- T346-013–024: state estimation and sensorimotor correspondence; INV433-03–07, INV433-12–21.
- T346-025–036: kinematics, dynamics and affordances; INV433-09–12, INV433-22–26.
- T346-037–048: action lifecycle, agency and safety boundaries; INV433-14–21, INV433-27, INV433-35–38, INV433-47–48, INV433-51–55, INV433-59–60.
- T346-049–060: calibration, adaptation and self-capability; INV433-08, INV433-27–35, INV433-43–46.
- T346-061–072: memory, transfer and simulation correspondence; INV433-39–44, INV433-49–58.
- T346-073–084: risk, human interaction and governance; INV433-37, INV433-47–48, INV433-53–60.
- T346-085–096: cross-system ownership and evidence handoff; INV433-49–61.

## Validation record

All 96 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Body schema/state estimator/forward-inverse model runtimes NOT_IMPLEMENTED. Hardware integration NOT_IMPLEMENTED. Safety-rated control/interlock integration NOT_IMPLEMENTED. Simulation-to-real evaluation NOT_CREATED. SQL schema NOT_IMPLEMENTED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
