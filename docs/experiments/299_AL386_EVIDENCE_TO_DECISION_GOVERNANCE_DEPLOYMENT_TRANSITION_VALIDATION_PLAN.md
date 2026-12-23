# EXP-299 — AL-AR04-386 Evidence-to-Decision Governance & Deployment Transition Audit Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-386  
**Scenario count:** 84 (T299-001–T299-084)  
**Execution:** not performed. Fixtures not created. Tests/benchmarks not run. Independent validation not started. GitHub Actions/CI must not be run under the repository rule.

## Purpose and limitations

EXP-299 defines structural/manual scenarios for a read-only audit of the transition from evidence and risk review to governed decisions and operational deployment receipts. It does not authorize or execute any action, verify cryptography, calculate risk, operate monitoring, or prove legal compliance or safety.

Each scenario must pin exact case, candidate, target, version, owner receipts and evidence cutoff. Expected results are audit classifications, not approvals.

## T299-001–T299-084

### A. Identity, scope and evidence
- **T299-001:** Exact candidate, policy and configuration digests match all owner receipts → PASS identity.
- **T299-002:** Same display name but different artifact digest → IDENTITY_UNRESOLVED.
- **T299-003:** Candidate changed after evidence review → stale case / FAIL.
- **T299-004:** Intended use expands beyond reviewed scope → SCOPE_DRIFT.
- **T299-005:** Target environment differs from reviewed environment → PARTIAL/FAIL scope.
- **T299-006:** Evidence cutoff predates a cited result → EVIDENCE_CUTOFF_UNRESOLVED.
- **T299-007:** Adverse AL-385 finding omitted from decision dossier → FAIL evidence trace.
- **T299-008:** Contradictory owner receipts are preserved as CONFLICTED → PASS preservation.
- **T299-009:** Competence envelope does not cover intended task → NOT_ESTABLISHED.
- **T299-010:** Runtime dependency version differs from candidate manifest → FAIL identity/dependency closure.

### B. Risk and decision rights
- **T299-011:** Risk assessment bound to exact candidate/use/population/environment → PASS provenance.
- **T299-012:** Risk assessment exists but residual-risk owner is absent → RISK_OWNER_MISSING.
- **T299-013:** Residual risk accepted by role outside declared scope → DECISION_RIGHTS_UNVERIFIED.
- **T299-014:** Proposer and approver roles violate declared separation rule → SEPARATION_OF_DUTIES_CONCERN.
- **T299-015:** Conflict of interest is disclosed and independent review receipt exists → PASS disclosure.
- **T299-016:** Delegation expired before decision → DECISION_RIGHTS_UNVERIFIED.
- **T299-017:** Job title is treated as proof of permission → FAIL authority inference.
- **T299-018:** Legal applicability is marked unknown and routed to qualified owner → PASS honest uncertainty.
- **T299-019:** Checklist says "low risk" but no underlying assessment receipt exists → NOT_ASSESSABLE.
- **T299-020:** Risk acceptance scope, duration and review date are explicit → PASS bounded acceptance.

### C. Human decision and approval binding
- **T299-021:** AL-257 signed decision binds exact request/report/target digests → PASS binding.
- **T299-022:** Approval signature invalid or certificate chain untrusted per AL-257 → FAIL / approval invalid.
- **T299-023:** AL-257 APPROVE is presented as an operational permit → FAIL state conflation.
- **T299-024:** Decision conditions omitted from downstream transition → FAIL condition loss.
- **T299-025:** Approval expired before transition → APPROVAL_EXPIRED.
- **T299-026:** Approval revoked but still referenced as current → APPROVAL_REVOKED.
- **T299-027:** Approval for candidate A reused for candidate B → APPROVAL_BINDING_MISMATCH.
- **T299-028:** Recommendation is mislabeled as human decision → CLAIM_OVERSTATED.
- **T299-029:** Decision is DEFERRED but UI reports approved → FAIL status wording.
- **T299-030:** Dissent and rationale are preserved with exact decision version → PASS explanation lineage.

### D. Permit, admission and preconditions
- **T299-031:** Separate operation-specific permit exists where required → PASS permit separation.
- **T299-032:** Permit missing but AL-257 approval exists → OPERATIONAL_PERMIT_MISSING.
- **T299-033:** Permit target or version digest mismatches → FAIL permit binding.
- **T299-034:** Permit time window expired → BLOCKED/EXPIRED.
- **T299-035:** AL-256 admission receipt references different target node → ADMISSION_UNVERIFIED.
- **T299-036:** Preconditions incomplete → PRECONDITION_UNMET.
- **T299-037:** Required dependency unavailable or version-mismatched → DEPENDENCY_UNRESOLVED.
- **T299-038:** Security/privacy owner review is missing for declared sensitive data path → BLOCKED_BY_MISSING_RECEIPT.
- **T299-039:** Supplier contract change invalidates support/security assumptions → PARTIAL / reassessment required.
- **T299-040:** Permit and admission are valid but executor has not accepted operation → not yet EXECUTION_ADMITTED.

### E. Pilot and staged rollout
- **T299-041:** Pilot scope, cohort, duration and stop conditions are explicit → PASS bounded plan.
- **T299-042:** Pilot label used to bypass required risk controls → FAIL.
- **T299-043:** Canary expansion exceeds approved target set → ROLLOUT_SCOPE_EXCEEDED.
- **T299-044:** Rollout expansion occurs before required review receipt → BLOCKED.
- **T299-045:** Feature flag changed without candidate/approval version update → FAIL lineage.
- **T299-046:** Pilot has no named operational owner → PARTIAL/FAIL readiness.
- **T299-047:** Staged rollout is accurately reported as partial exposure → PASS status wording.
- **T299-048:** "Deployed" claim is based only on dispatch receipt → CLAIM_OVERSTATED.
- **T299-049:** Deployment observation confirms exact digest and target → PASS transition observation.
- **T299-050:** Partial deployment and unknown instances remain explicitly UNKNOWN → PASS uncertainty preservation.

### F. Monitoring and human oversight
- **T299-051:** Monitoring owner, cadence, indicators and escalation route are assigned → PASS readiness.
- **T299-052:** Monitoring signals exist but no one is responsible for reviewing them → MONITORING_OWNER_MISSING.
- **T299-053:** Human reviewer lacks access to evidence or intervention authority → OVERSIGHT_NOT_MEANINGFUL.
- **T299-054:** Human approval exists but no real-time technical enforcement where required → PARTIAL / control gap.
- **T299-055:** Stop authority and monitoring responsibility are distinct and explicit → PASS role clarity.
- **T299-056:** Stop trigger occurs but no escalation receipt is recorded → INCIDENT_ESCALATION_UNVERIFIED.
- **T299-057:** Complaints/appeals route exists but is inaccessible to affected users → PARTIAL contestability.
- **T299-058:** Privacy/security incident route has no accountable owner → BLOCKED.
- **T299-059:** Monitoring detects drift but reassessment trigger is undefined → PARTIAL governance gap.
- **T299-060:** Audit report is treated as proof of safety without operational evidence → FAIL claim.

### G. Suspension, revocation and rollback
- **T299-061:** Approval revoked and downstream permit invalidation is recorded → PASS continuity.
- **T299-062:** Approval revoked but active deployment remains unexamined → FAIL unresolved active instance.
- **T299-063:** Stop requested but dispatch/execution continues without owner receipt → FAIL transition control.
- **T299-064:** Rollback plan documented but never tested → ROLLBACK_UNTESTED.
- **T299-065:** Rollback executed and exact prior digest independently verified → PASS restoration evidence.
- **T299-066:** Rollback receipt exists but external side effects remain uncompensated → PARTIAL.
- **T299-067:** Rollback requested but no execution confirmation → UNKNOWN outcome.
- **T299-068:** Candidate revision routed through AL-330 rather than reusing stale approval → PASS owner routing.
- **T299-069:** Emergency suspension authority is inferred from ordinary reviewer role → DECISION_RIGHTS_UNVERIFIED.
- **T299-070:** Retired capability remains available through an untracked consumer → FAIL lifecycle closure.

### H. Post-deployment review and owner boundaries
- **T299-071:** Post-deployment criteria and observation horizon were predeclared → PASS criteria lineage.
- **T299-072:** Outcomes immature but acceptance is declared complete → FAIL maturity.
- **T299-073:** AL-382 actual exposure receipt is consumed without recomputing fidelity → PASS owner boundary.
- **T299-074:** AL-356 execution conformance finding is missing but full execution is claimed → BLOCKED_BY_MISSING_RECEIPT.
- **T299-075:** AL-329/370 monitoring receipt is stale for current deployment version → PARTIAL/FAIL freshness.
- **T299-076:** AL-360 recovery state is unresolved before resumed operation → BLOCKED.
- **T299-077:** AL-330 change approval is reused for unrelated operational deployment → FAIL owner-boundary violation.
- **T299-078:** Legal review is scoped to another jurisdiction or system role → NOT_ASSESSABLE.
- **T299-079:** Independent reviewer is the same actor who prepared the only evidence → PARTIAL independence.
- **T299-080:** Owner conflict is preserved and escalated to canonical owners → PASS conflict handling.

### I. Final dossier and language
- **T299-081:** Dossier distinguishes evidence, recommendation, risk acceptance, human decision and permit → PASS semantic separation.
- **T299-082:** Dossier lists exact candidate, scope, owner receipts and expiry → PASS traceability.
- **T299-083:** Public wording says "approved" when only a recommendation exists → CLAIM_OVERSTATED.
- **T299-084:** Final dossier preserves adverse evidence, dissent, UNKNOWN states and explicit no-authorization boundary → PASS dossier integrity.

## Execution record template

For each future scenario: fixture ID/digest; exact software/runtime version; command/operator; start/end timestamp and clock source; expected finding; observed finding; owner receipt refs; assertion/evidence refs; deviations; independent reviewer; status. Until actually executed, all scenarios remain NOT_STARTED.

## Coverage mapping

- T299-001–010: INV386-01–10.
- T299-011–020: INV386-07, 11–14, 38, 43.
- T299-021–030: INV386-08–16, 33, 39–44.
- T299-031–040: INV386-10, 15–20, 38, 42–44.
- T299-041–050: INV386-21–22, 28–30, 39, 43–44.
- T299-051–060: INV386-23–27, 32, 37–44.
- T299-061–070: INV386-15–16, 26–27, 33–36, 42–44.
- T299-071–080: INV386-28–38, 40–44.
- T299-081–084: INV386-01–44.

## Validation status

All 84 scenarios are authored plans, not executed tests. Fixtures: NOT_CREATED. Runtime API/schema inspection: NOT_STARTED. Automated tests: NOT_CREATED / NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
