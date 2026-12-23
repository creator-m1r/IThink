# Research 116 — Perception-Action Feedback, Monitoring and Execution Supervision

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-417.  
**Status:** public official engineering and risk-management sources reviewed; applicability and limitations recorded.

## 1. NIST AI Risk Management Framework (AI RMF 1.0), NIST AI 100-1
- Official publication: https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.100-1.pdf
- NIST AI RMF resource: https://airc.nist.gov/airmf-resources/airmf/5-sec-core/
- The MEASURE function describes quantitative, qualitative and mixed methods to analyze, assess, benchmark and monitor AI risks and impacts. It calls for uncertainty-aware measurements, documented evaluation and continued monitoring as knowledge, methods, risks and impacts evolve.
- The MANAGE function includes response, recovery and communication planning. The framework describes post-deployment monitoring, user/actor feedback, appeal and override, decommissioning, incident response, recovery and change management.
- **AL-417 implication:** monitoring must be continuous where justified, documented, uncertainty-aware and connected to bounded response/recovery and human feedback.
- **Limit:** NIST AI RMF is a voluntary risk-management framework; it is not a sensor calibration standard, real-time control protocol or certification of IThink.

## 2. NASA Systems Engineering Handbook — Fundamentals: Verification and Validation
- https://www.nasa.gov/reference/2-0-fundamentals-of-systems-engineering/
- Verification demonstrates conformity to requirements; validation evaluates whether the product accomplishes its intended purpose in its intended environment.
- **AL-417 implication:** observation/measurement, verification of an action or product, and validation of intended outcome must be separate evidence claims.
- **Limit:** verification and validation methods are domain- and lifecycle-dependent; the distinction does not supply IThink's implementation.

## 3. NASA Systems Engineering Handbook — Crosscutting Technical Management / Technical Assessment
- https://www.nasa.gov/reference/6-0-crosscutting-technical-management/
- Technical assessment monitors progress through reviews and indicators such as measures of effectiveness, performance and key technical parameters to support technical-management decisions.
- **AL-417 implication:** expected-versus-observed comparisons need stable baselines, traceable indicators and explicit review context.
- **Limit:** project technical assessment guidance is not an autonomous operational-control authority.

## 4. NASA Systems Engineering Handbook — Verification, discrepancy handling and replanning
- https://science.nasa.gov/wp-content/uploads/2023/04/nasa_systems_engineering_handbook_0.pdf
- The handbook describes discrepancy reporting, analysis of the events and conditions leading to a discrepancy, correction of nonconforming products or procedures, and replanning validation as necessary.
- **AL-417 implication:** preserve discrepancy history, investigate alternative causes, correct the plan/procedure when justified and repeat verification with improved conditions.
- **Limit:** NASA lifecycle process examples should be adapted to the target domain; they are not universal fail-safe algorithms.

## 5. NIST AI RMF Playbook — monitoring deployed functionality and behavior
- https://airc.nist.gov/airmf-resources/playbook/measure/
- The Playbook recommends monitoring deployed functionality and behavior, comparing production metrics with pre-deployment measurements, and investigating drift, error propagation and feedback-loop risks.
- **AL-417 implication:** monitor not only direct outputs but also distribution drift, system components, downstream error propagation and feedback loops.
- **Limit:** suggested actions are implementation guidance, not mandatory controls or a substitute for empirical validation.

## 6. NIST AI RMF Playbook — post-deployment management
- https://airc.nist.gov/airmf-resources/playbook/manage/
- Describes monitoring, feedback, appeal/override, decommissioning, incident response, recovery and change management.
- **AL-417 implication:** human override, incident handling, recovery and lifecycle change must be first-class records.
- **Limit:** implementation is context-specific and must be assigned to responsible organizations and domain authorities.

## 7. Explicit research limits

1. A sensor reading is evidence about a measurement, not automatically a complete description of the world.
2. Redundant readings may share common-mode failure and are not necessarily independent.
3. Monitoring thresholds trade false positives against missed detections and require domain-specific validation.
4. Drift is a signal for investigation, not proof of model failure or causal mechanism.
5. A command acknowledgement does not prove execution or outcome completion.
6. Verification of requirements differs from validation of intended purpose and environment.
7. A detected discrepancy does not automatically identify root cause.
8. Replanning must not bypass authorization, consent, safety or privacy.
9. Monitoring can change the monitored system and create feedback effects.
10. No cited source validates AL-417's exact algorithms, invariants, projections or implementation.

## 8. Non-claims

- No claim of perfect perception or complete observability.
- No claim that anomalies prove faults, attacks or intent.
- No claim that monitoring automatically authorizes corrective control.
- No claim that prediction is observation or that command acknowledgement is verified outcome.
- No claim of consciousness, sentience or autonomous physical control.
