# AL-AR04-386 — Evidence-to-Decision Governance & Deployment Transition Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-385 · **Type:** read-only cross-owner governance and handoff audit  
**Research dossier:** 85 · **Validation plan:** EXP-299 (84 scenarios)  
**Maturity:** L1 specification only. No authorization engine, deployment controller, executor, rollback service or policy activation is implemented or claimed.

## 1. Purpose and central question

AL-386 audits whether a governed decision to adopt, pilot, continue, restrict, suspend or retire a cognitive capability/policy is traceably derived from the exact evidence and risk assessment considered by the responsible decision-makers, and whether any subsequent operational transition is separately authorized and performed by the canonical execution owners.

It addresses a boundary often hidden by the phrase "approved for deployment": a scientific finding, a favorable evaluation, a risk assessment, a human decision, an execution permit, a deployment event and successful operation are different facts with different owners.

**Primary question:** Can an independent reviewer reconstruct which exact candidate and scope were considered, which evidence and limitations were visible at decision time, who had authority for which decision, what was actually approved, which independent operational gates remained, what was deployed, and whether monitoring/stop/rollback duties were accepted by named owners?

AL-386 is an audit and reconciliation layer. It does not decide whether deployment is desirable, create approvals, grant authority, authorize external effects, activate systems, or perform rollback.

## 2. Existing owners and strict non-duplication

| Existing owner | Canonical responsibility | AL-386 consumes; does not replace |
|---|---|---|
| AL-385 | Comparative causal/adaptive policy evidence and bounded claim strength | Comparative evidence dossier and limitations |
| AL-327 / AL-214 | Causal estimands/identification and counterfactual simulation | Causal and simulation evidence receipts |
| AL-221 | Self-model, capability map, competence envelopes and maturity | Capability identity, scope and maturity snapshot |
| AL-222 | Goals, intentions, planning, action contracts and execution control | Goal/action contract and execution preconditions |
| AL-071 / AL-089 | Authority, permissions, safety constraints and safe-stop ownership (as indexed by adjacent architecture) | Canonical authority/safety findings; no duplicate permission logic |
| AL-257 | Cryptographically verified human approval record | Exact signed decision record and its limitations; APPROVE is not an execution permit |
| AL-256 | Target-node admission and human-review readiness | Admission report and target-node scope |
| AL-258 | Controlled replay executor and one-time permit consumption | Execution receipt only; AL-386 never calls it |
| AL-259 | Independent replay-execution verification | Verification result and residual limitations |
| AL-330 | Governed knowledge/model revision lifecycle, approval binding, commit preparation and compensation | Change-case/approval/commit lineage where a cognitive artifact is revised |
| AL-028 / AL-356 | Orchestration and end-to-end execution lifecycle/conformance | Dispatch and execution receipts |
| AL-382 | Intervention realization, execution fidelity and effect attribution | Actual exposure/realization findings |
| AL-329 / AL-370 | Outcome reliability/monitoring and monitoring-control-feedback handoff | Monitoring, escalation and feedback receipts |
| AL-130 / AL-182 | Trace/provenance/replay and append-only event ledger | Immutable evidence and event references |
| AL-360 | Recovery-state reconstruction and re-entry readiness | Recovery status before any resumption |

The previous PR/specification AL-385 remains open and is not modified here.

### Explicit exclusions

AL-386 is not a policy selector, risk-scoring engine, ethics engine, legal opinion generator, authority registry, signer registry, approval-record writer, permit issuer, admission gate, execution orchestrator, deployment controller, canary manager, monitoring engine, incident commander, rollback executor, change-management engine, evidence store or second event ledger.

It must not duplicate AL-257's cryptographic decision verification, AL-330's candidate revision lifecycle, AL-258's controlled execution, AL-356's lifecycle conformance, or AL-071/089's authority and safety rules.

## 3. Decision taxonomy: do not collapse unlike states

The following states are semantically distinct and cannot be inferred from one another:

1. **EVIDENCE_SUFFICIENT_FOR_REVIEW:** a dossier is complete enough for a human/organizational review; this is not a positive recommendation.
2. **RECOMMENDATION_RECORDED:** an advisory conclusion exists; it carries no authority.
3. **RISK_ACCEPTANCE_RECORDED:** a specifically authorized risk owner accepted specified residual risks for a bounded scope; it is not permission to execute.
4. **HUMAN_DECISION_RECORDED:** AL-257 has recorded an authenticated decision with signer, role, scope, target and limitations; the meaning of APPROVE remains bounded by AL-257.
5. **OPERATIONAL_PERMIT_VALID:** a distinct canonical execution owner has issued/validated a permit for one exact operation, target, version, time window and precondition set.
6. **EXECUTION_ADMITTED:** the canonical executor has passed its own admission checks.
7. **DEPLOYMENT_DISPATCHED / DEPLOYMENT_OBSERVED:** distinct orchestration and observation facts.
8. **POST_DEPLOYMENT_ACCEPTANCE:** a separately defined period/outcome review has met its criteria.
9. **SUSPENDED / ROLLED_BACK / RETIRED:** operational facts requiring their own owner-issued receipts.

No status is inferred by string matching, UI labels, approval wording or a single Boolean.

## 4. Decision and transition contract

Each audited transition must resolve an immutable contract containing:
- case ID/version and exact candidate artifact, policy, model, configuration and dependency digests;
- intended use, objective, affected system/users/assets, environment and deployment tier;
- target population/domain, operating envelope, exclusions and prohibited uses;
- AL-385 evidence dossier and AL-221 capability/competence snapshot;
- risk/impact assessment references, uncertainty, limitations, open hazards and dissenting opinions;
- applicable legal/compliance assessment owner and jurisdiction (AL-386 does not interpret law);
- named decision roles, role scope, delegation chain, separation-of-duties requirements and conflict declarations;
- exact decision requested: reject, defer, limited pilot, adopt, continue, restrict, suspend or retire;
- decision scope, duration, conditions, expiry, review date and revocation path;
- human-readable rationale and evidence cutoff;
- operational permit/admission/execution owner references, when applicable;
- monitoring owner, observable indicators, alert/escalation route, stop conditions, rollback/compensation owner and tested recovery plan;
- affected-party notice, contestability and appeal obligations where applicable;
- signed immutable receipts, timestamps/time-source quality, sequence and content digests.

If a required field is unknown or not applicable, that status and rationale are explicit. The audit never fills missing authority, risk acceptance or operational conditions by inference.

## 5. Lifecycle and separation of duties

`CASE_OPENED → SCOPE_PINNED → EVIDENCE_RECONCILED → RISK_AND_IMPACT_REVIEWED → DECISION_RIGHTS_VERIFIED → DECISION_RECORDED → OPERATIONAL_GATES_VERIFIED → TRANSITION_OBSERVED → MONITORING_OWNERSHIP_CONFIRMED → POST_TRANSITION_REVIEW`.

Possible terminal or interrupt states: `REJECTED`, `DEFERRED`, `EXPIRED`, `REVOKED`, `BLOCKED`, `SUSPENDED`, `ROLLED_BACK`, `RETIRED`, `UNKNOWN_OUTCOME`.

A transition is not considered complete merely because a previous stage succeeded. In particular:
- evidence review is not risk acceptance;
- recommendation is not a human decision;
- human decision is not operational permission;
- operational permission is not execution;
- dispatch is not verified deployment;
- deployment is not successful operation;
- rollback requested is not rollback completed.

## 6. Algorithms AL386.01–AL386.36

All algorithms are read-only audits over canonical owner receipts. Findings may recommend correction or escalation, but never perform the action.

### AL386.01 — Case and decision identity pinning
Resolve the exact decision case, candidate, artifact digests, policy/model/configuration versions and target. Detect alias substitution, mutable tags, stale snapshots and mixed candidate versions. Output a pinned identity map or IDENTITY_UNRESOLVED.

### AL386.02 — Intended-use and scope reconstruction
Reconcile stated purpose, operational task, affected parties, environment, exclusions and prohibited uses across the proposal, evidence dossier and decision. Flag purpose drift or scope expansion.

### AL386.03 — Evidence dossier completeness audit
Consume AL-385 and relevant owner dossiers; verify exact references, evidence cutoff, negative findings, unresolved assumptions, uncertainty and claim limits. Do not re-evaluate evidence quality engines.

### AL386.04 — Evidence-to-decision trace audit
For every material decision rationale, resolve which evidence/limitation supports or contradicts it and whether that item existed before the decision. Flag unsupported rationale and omitted adverse evidence.

### AL386.05 — Capability and maturity alignment
Compare intended use with AL-221 competence envelope, implementation maturity, validation scope, dependencies and runtime availability. A capability outside the established envelope remains NOT_ESTABLISHED.

### AL386.06 — Risk and impact assessment provenance
Verify that the risk assessment is tied to exact artifact, use, environment, population and version; preserve assessor identity, methods, assumptions and unresolved hazards. Do not calculate risk scores.

### AL386.07 — Residual-risk ownership audit
Resolve each accepted residual risk to a named, authorized risk owner, scope, rationale, mitigation, expiry and review trigger. A technical team's acknowledgement is not automatically risk-owner acceptance.

### AL386.08 — Decision-rights and role-scope reconciliation
Consume canonical authority records; verify role, delegation, jurisdiction, scope and validity for the exact decision type. Do not create or infer roles or permissions.

### AL386.09 — Separation-of-duties and conflict audit
Check required separation among proposer, evaluator, risk acceptor, approver, operator and verifier. Preserve disclosed conflicts and compensating independent review; do not assume one person is disqualified absent governing policy.

### AL386.10 — Human decision record binding
Resolve AL-257 approval record, signatures, signer certificate, nonce, target digest, request/report binding and status. Preserve AL-257's stated revocation/time/provenance limitations. Never create or verify signatures itself.

### AL386.11 — Decision semantics and condition extraction
Reconcile exact decision class, conditions, scope, duration, expiry, restrictions and rationale. Distinguish APPROVE, APPROVE_WITH_CONDITIONS, REJECT, DEFER and other canonical values without inventing unsupported statuses.

### AL386.12 — Evidence cutoff and as-of decision audit
Check that decision-makers were presented with evidence available by the declared cutoff and that later evidence was not retroactively attributed to the earlier decision. Route temporal provenance to AL-384/374/130 owners.

### AL386.13 — Decision freshness and expiry audit
Compare approval/assessment validity windows with current candidate, target, environment, dependencies and intended transition. Expired or superseded decisions remain historical and cannot be treated as current.

### AL386.14 — Material-change and re-review trigger audit
Verify whether changes in model, policy, data, purpose, population, operating conditions, dependencies, risk, law or incident history trigger the correct canonical reassessment path. Do not decide materiality where owner rules are absent.

### AL386.15 — Operational permit separation audit
Verify that a separate canonical operational permit exists when required, is bound to the exact operation/target/version/time window, and is not inferred from AL-257 APPROVE, recommendation or risk acceptance.

### AL386.16 — Admission and target-node continuity audit
Consume AL-256 admission and AL-258 preflight receipts where relevant. Check target identity, environment, isolation, resource limits and candidate digest continuity. Do not admit nodes or execute replay.

### AL386.17 — Preconditions and dependency closure audit
Check required preconditions, dependency versions, data access, security controls, fallback resources and owner acknowledgements against AL-222/028/258 contracts. Missing dependencies block the claim of readiness.

### AL386.18 — Deployment-plan and blast-radius consistency
Verify that the proposed transition plan matches approved scope, target set, rollout stages, resource bounds, exposure limits and prohibited actions. Do not generate or dispatch a plan.

### AL386.19 — Pilot and staged-rollout boundary audit
Check that pilot scope, participant/asset cohort, duration, sampling, feature flags, expansion criteria and stop criteria are explicit and within approved authority. A pilot is not assumed low-risk by label.

### AL386.20 — Monitoring ownership and observability readiness
Verify named monitoring owner, metrics/signals, telemetry provenance, review cadence, access, alert thresholds, incident channel and evidence retention. Do not run monitors or select thresholds.

### AL386.21 — Stop, suspend and rollback readiness audit
Resolve exact stop triggers, authorized stop actor, response time, rollback target, state/data compatibility, compensation plan and verification owner. A written rollback plan is not evidence that rollback was tested.

### AL386.22 — Human oversight capacity audit
Check that assigned reviewers have relevant competence, access to context, time, authority to intervene, override/stop route and independence appropriate to risk. A nominal human-in-the-loop checkbox is insufficient.

### AL386.23 — Affected-party transparency and contestability audit
Where applicable, verify owner-issued notices, explanation route, human reconsideration, complaint/appeal channel and accessibility arrangements. Do not determine legal applicability or disclose protected information.

### AL386.24 — Security, privacy and data-governance handoff audit
Verify that responsible owners have assessed access control, data minimization, retention, confidentiality, threat model, incident notification and supplier dependencies for the exact use. Do not perform security certification.

### AL386.25 — Supplier and external-dependency accountability audit
Resolve provider/service versions, contractual duties, audit access, change notifications, incident cooperation, data handling, support/termination and fallback. Missing supplier evidence remains unresolved.

### AL386.26 — Dispatch-to-observation transition reconciliation
Join approved scope and permit to AL-028/356 dispatch, deployment and observation receipts. Detect unauthorized target expansion, wrong digest, duplicate dispatch and ambiguous completion. Do not dispatch.

### AL386.27 — Actual exposure and execution fidelity handoff
Consume AL-382 receipts to distinguish intended scope from actual realized exposure, deviations, affected units and partial execution. Do not calculate effects or alter runtime.

### AL386.28 — Post-deployment acceptance criteria audit
Verify predeclared success, harm, reliability, fairness/impact, resource and operational criteria; data maturity; observation period; and independent reviewer. Deployment completion is not acceptance.

### AL386.29 — Incident and adverse-signal escalation audit
Check that incident reports, near misses, complaints, override patterns, safety signals and monitoring alerts are routed to named owners under required response times. Do not triage or close incidents.

### AL386.30 — Suspension and revocation continuity audit
Reconcile a decision's revocation/expiry with permit invalidation, dispatch blocking, active instance status and downstream consumers. AL-386 only verifies owner receipts; it cannot revoke.

### AL386.31 — Rollback and compensation evidence audit
Verify requested vs executed rollback, exact restored version, data/state compatibility, external side effects, compensation receipts and independent post-rollback checks. Reuse AL-028/356/360 owners; do not execute rollback.

### AL386.32 — Change-control and reauthorization routing audit
Route model/knowledge/configuration revisions to AL-330 and operational changes to their canonical owners. Ensure a prior approval is not silently reused for a materially changed candidate.

### AL386.33 — Decision explanation and dissent preservation
Verify rationale, alternatives, dissent, uncertainty, conditions and minority reports remain linked to the exact decision. Do not rewrite or suppress disagreement.

### AL386.34 — Lifecycle status and claim calibration
Compare public/internal status language with actual receipts. Prevent "approved", "deployed", "safe", "validated" or "successful" from being used when only a narrower milestone is evidenced.

### AL386.35 — Cross-owner transition consistency
Reconcile AL-221/222/257/256/258/259/028/356/382/329/370/330/130/182 receipts by immutable IDs, versions, digests and time. Preserve conflicts and owner-specific limitations; do not create a second source of truth.

### AL386.36 — Final governance transition dossier
Produce a read-only dossier containing case/scope, evidence cutoff, risk ownership, decision rights, signed decision reference, separate permit/admission status, observed transition, monitoring/stop/rollback ownership, post-deployment findings, dissent, unresolved issues and permissible wording. No authorization, deployment or recommendation is emitted.

## 7. Invariants INV386-01–INV386-44

- **INV386-01:** Every audited decision has a stable case ID and immutable version.
- **INV386-02:** Candidate, policy, model, configuration and dependency identities are digest-pinned.
- **INV386-03:** Intended use and operating scope are explicit and versioned.
- **INV386-04:** Evidence cutoff is recorded; later evidence is never backdated.
- **INV386-05:** Evidence sufficiency for review is not a positive recommendation.
- **INV386-06:** Recommendation is not risk acceptance or human authorization.
- **INV386-07:** Risk acceptance is bound to named risk, owner, scope and duration.
- **INV386-08:** Human decision is bound to exact candidate, target, request and conditions.
- **INV386-09:** AL-257 remains canonical for cryptographic human-decision verification.
- **INV386-10:** AL-257 APPROVE alone is never treated as an operational execution permit.
- **INV386-11:** Authority is checked against canonical role, delegation, scope and validity.
- **INV386-12:** No permission is inferred from job title, UI role label or prior unrelated approval.
- **INV386-13:** Required separation of duties and disclosed conflicts remain visible.
- **INV386-14:** Unknown authority or missing signature evidence blocks a PASS finding.
- **INV386-15:** Approval expiry, revocation and supersession are respected.
- **INV386-16:** Material candidate/use/environment changes require owner-defined reassessment.
- **INV386-17:** Operational permit, admission, dispatch and execution remain separate states.
- **INV386-18:** Permit is bound to exact operation, target, version and time window.
- **INV386-19:** Target-node admission is not inferred from a prior unrelated admission.
- **INV386-20:** Preconditions and dependencies are checked before readiness is claimed.
- **INV386-21:** Approved scope cannot silently expand during staged rollout.
- **INV386-22:** Pilot label does not reduce required risk controls by itself.
- **INV386-23:** Monitoring ownership, signals and escalation routes are explicit before transition.
- **INV386-24:** Human oversight requires actual competence, access, time and intervention authority.
- **INV386-25:** A nominal human approval step does not prove meaningful oversight.
- **INV386-26:** Stop and rollback authority is explicit and distinct from monitoring responsibility.
- **INV386-27:** A rollback plan is not proof of tested rollback capability.
- **INV386-28:** A dispatch receipt is not proof of observed deployment.
- **INV386-29:** Intended exposure is not actual realized exposure.
- **INV386-30:** Deployment is not post-deployment acceptance or proof of benefit.
- **INV386-31:** Success and harm criteria are predeclared or labeled exploratory.
- **INV386-32:** Adverse signals, near misses, complaints and dissent are preserved.
- **INV386-33:** Suspension/revocation must be reconciled with downstream permits and active instances.
- **INV386-34:** Rollback completion requires exact restoration and post-rollback verification receipts.
- **INV386-35:** Cognitive knowledge/model revisions route through AL-330's canonical lifecycle.
- **INV386-36:** Orchestration and execution remain with AL-028/356 and their canonical owners.
- **INV386-37:** Monitoring and feedback remain with AL-329/370 and their canonical owners.
- **INV386-38:** Security, privacy and legal applicability remain with competent domain owners.
- **INV386-39:** Public/internal wording cannot exceed the milestone actually evidenced.
- **INV386-40:** Dissent and conflicting owner receipts are not silently discarded.
- **INV386-41:** Every cross-owner receipt is version- and digest-bound.
- **INV386-42:** AL-386 is read-only and cannot create approval, permit, dispatch, suspension or rollback.
- **INV386-43:** UNKNOWN, PARTIAL, EXPIRED, REVOKED, CONFLICTED and NOT_ASSESSABLE are not promoted to PASS.
- **INV386-44:** A governance dossier is an audit artifact, not a deployment authorization or safety certificate.

## 8. Read-only projections

1. **DecisionCaseIdentityProjection:** case, candidate, policy/configuration digests and scope.
2. **EvidenceCutoffAndRationaleProjection:** evidence manifest, cutoff, rationale links, contradictions and omissions.
3. **RiskOwnershipProjection:** hazards, residual risks, owners, mitigations, acceptance and expiry.
4. **DecisionRightsProjection:** roles, delegations, scopes, separation-of-duties and conflicts.
5. **HumanDecisionBindingProjection:** AL-257 record, signer scope, target binding, decision and limitations.
6. **OperationalGateProjection:** separate permit, admission, preconditions, target and dependency receipts.
7. **TransitionObservationProjection:** dispatch, observed deployment, actual exposure and deviations.
8. **OversightAndResponseProjection:** monitoring owner, human oversight, stop, incident and rollback readiness.
9. **PostDeploymentOutcomeProjection:** acceptance criteria, outcome maturity, incidents and independent review.
10. **GovernanceTransitionDossierProjection:** consolidated lifecycle, evidence, owner receipts, contradictions and bounded status wording.

Projections are transient, read-only views. Canonical records remain with their existing owners.

## 9. Finding vocabulary

PASS, FAIL, PARTIAL, UNKNOWN, NOT_ASSESSABLE, CONFLICTED, BLOCKED_BY_MISSING_RECEIPT, IDENTITY_UNRESOLVED, SCOPE_DRIFT, EVIDENCE_CUTOFF_UNRESOLVED, RISK_OWNER_MISSING, DECISION_RIGHTS_UNVERIFIED, SEPARATION_OF_DUTIES_CONCERN, APPROVAL_BINDING_MISMATCH, APPROVAL_EXPIRED, APPROVAL_REVOKED, OPERATIONAL_PERMIT_MISSING, ADMISSION_UNVERIFIED, PRECONDITION_UNMET, DEPENDENCY_UNRESOLVED, ROLLOUT_SCOPE_EXCEEDED, MONITORING_OWNER_MISSING, OVERSIGHT_NOT_MEANINGFUL, STOP_PATH_UNVERIFIED, ROLLBACK_UNTESTED, DISPATCH_NOT_OBSERVED, EXPOSURE_UNVERIFIED, POST_DEPLOYMENT_ACCEPTANCE_PENDING, INCIDENT_ESCALATION_UNVERIFIED, CLAIM_OVERSTATED, OWNER_REVIEW_REQUIRED.

## 10. Safety and epistemic limits

- No approval or permission is produced by AL-386.
- No operational action, tool call, deployment, suspension, revocation or rollback is executed.
- A signed human decision is not a substitute for technical enforcement at the operation boundary.
- A risk assessment is conditional on its scope, assumptions, evidence and time.
- A pilot can cause real harm; "limited" does not mean harmless.
- A rollback may fail, be incomplete or create additional external effects.
- Monitoring cannot guarantee detection of every failure or prevent all harm.
- Human oversight can be ineffective when reviewers lack competence, context, time or authority.
- Legal applicability and compliance conclusions must come from qualified, jurisdiction-specific owners.
- Audit completeness is not proof of safety, legitimacy, fairness or beneficial impact.
- Conflicts among owners remain CONFLICTED until resolved by the canonical owners.

## 11. Acceptance criteria for specification review

1. All 36 algorithms have explicit inputs, checks, outputs and failure/unknown paths.
2. All 44 invariants map to algorithms and EXP-299 scenarios.
3. Evidence, recommendation, risk acceptance, human decision, permit, admission, dispatch, deployment and acceptance are distinct.
4. AL-257 is reused exactly; its APPROVE status is never elevated into operational authorization.
5. Authority, orchestration, execution, monitoring, revision and rollback remain with canonical owners.
6. Candidate and scope changes invalidate stale transition receipts where owner rules require it.
7. Staged rollout, human oversight, incident escalation, suspension and rollback have negative cases.
8. Dissent, adverse evidence and unresolved owner conflicts remain visible.
9. No action, permit, deployment or risk score is created by AL-386.
10. Specification remains L1 until owner review and structural inspection are complete.

## 12. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule. No real-world deployment, policy or external action was performed.
