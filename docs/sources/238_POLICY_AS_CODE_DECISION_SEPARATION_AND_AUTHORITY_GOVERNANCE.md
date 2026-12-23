# Research 238 — Policy-as-Code Decision Separation and Authority Governance

**Date:** 2026-12-23  
**Supports:** AL083-SW-POLICY-001, AL083-SW-DATA-001 and AL083-SW-VALIDATOR-001  
**Evidence type:** primary project documentation and NIST control publication  
**Status:** design research; no evaluator selected  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Primary sources

### R238-01 — Open Policy Agent: project overview

- Publisher: Open Policy Agent project.
- URL: https://www.openpolicyagent.org/docs
- Relevant concept: policy decision-making is decoupled from policy enforcement. A caller submits structured input; the policy system evaluates policy/data and returns a decision. Decisions may be structured output, not merely a boolean.
- AL083-SW use: preserve a strict separation between policy evaluation and the component that executes merge/build/release/deploy. A policy decision is evidence and eligibility, not the action itself.
- Limitation: OPA is an example of a policy architecture, not a selected or required IThink dependency.

### R238-02 — Open Policy Agent: Policy Language

- Publisher: Open Policy Agent project.
- URL: https://www.openpolicyagent.org/docs/policy-language
- Relevant concept: Rego is a declarative policy language for reasoning over structured data; modules organize policy rules and namespaces.
- AL083-SW use: supports the design choice to represent policy rules declaratively over structured, typed input rather than embedding arbitrary imperative side effects into policy conditions.
- Limitation: this source does not establish that Rego is the correct IThink policy language, nor that any policy implementation is secure or deterministic under IThink's requirements.

### R238-03 — Open Policy Agent: Decision Logs

- Publisher: Open Policy Agent project.
- URL: https://www.openpolicyagent.org/docs/management-decision-logs
- Relevant concept: decision logs can capture the queried policy, input, bundle metadata and other information for audit/offline debugging; sensitive input and decision fields may require masking.
- AL083-SW use: record exact policy version, context digest, decision ID, per-rule results and redaction metadata, while avoiding unnecessary sensitive input retention.
- Limitation: a decision log is not proof that the policy was authorized, that the input was authentic, or that the resulting action was correctly enforced.

### R238-04 — NIST SP 800-53 Rev. 5, AC-5 Separation of Duties

- Publisher: National Institute of Standards and Technology.
- URL: https://nvlpubs.nist.gov/NISTpubs/SpecialPublications/NIST.SP.800-53r5.pdf
- Control: AC-5.
- Relevant concept: identify and document duties requiring separation and define access authorizations to support that separation. Discussion emphasizes risks from abuse of authorized privileges and separation across roles/functions.
- AL083-SW use: policy authoring, approval, evaluator administration, execution and audit must not silently collapse into one principal where the applicable owner policy requires separation.
- Limitation: this is a control catalog, not an automatic assignment of IThink-specific roles or legal compliance claim.

### R238-05 — NIST SP 800-53 Rev. 5, AC-6 Least Privilege

- Publisher: National Institute of Standards and Technology.
- URL: https://nvlpubs.nist.gov/NISTpubs/SpecialPublications/NIST.SP.800-53r5.pdf
- Control: AC-6.
- Relevant concept: allow only access necessary for assigned tasks; apply least privilege to system processes as well as users.
- AL083-SW use: policy evaluator receives only read access to frozen inputs and policy artifacts; it must not receive approval, source-write, merge, build, release or deployment authority merely because it evaluates those transitions.
- Limitation: the control must be tailored by the system owner; this research does not configure permissions or certify enforcement.

## 2. Findings

1. Policy decision and action enforcement are separate responsibilities.
2. Policy input should be structured, explicit and tied to the exact context under evaluation.
3. Policy outputs can carry structured reasons and evidence rather than a bare allow/deny bit.
4. Policy evaluation audit records need the exact policy/bundle identity and the input context; sensitive fields require explicit masking/minimization.
5. Separation of duties is a governance design requirement, not merely a user-interface convention.
6. Least privilege applies to machine processes and evaluators, not only human accounts.
7. A policy engine's output is not proof that the engine was given authentic evidence or that the executor enforced the output.
8. Decision logs are audit evidence but do not replace policy approval, identity authentication, signature verification, or transition receipts.
9. Declarative policy languages can improve inspectability, but selecting a language/runtime requires separate security, determinism, portability, performance and maintenance review.
10. No source supports allowing a policy evaluator to grant itself authority, mutate its own policy or execute the operation it evaluates.

## 3. Consequences for AL083-SW-POLICY-001

- Keep policy bundle, policy decision, human approval and transition execution as separate evidence types.
- Require immutable policy version/digest and frozen input context digest.
- Preserve per-rule outcomes, precedence/conflict trace, reason codes and policy/evaluator version.
- Define explicit redaction and retention policy for policy input and decision logs.
- Separate policy author, policy approver, evaluator operator, transition executor and auditor when owner-defined risk requires it.
- Give the evaluator read-only access to the frozen candidate and policy context.
- Treat missing, ambiguous or unauthenticated input as UNKNOWN/BLOCKED, never as permission.
- Do not select OPA/Rego or any alternative evaluator in this research step.
- Do not infer NIST compliance or actual least-privilege enforcement from documentation alone.

## 4. Limitations and non-claims

No OPA instance, Rego module, policy compiler, policy bundle, decision log pipeline, identity integration, RBAC/ABAC service, permission boundary or evaluator was implemented or executed. No repository permissions were changed. No NIST assessment or certification was performed. Research 238 informs the architecture only.
