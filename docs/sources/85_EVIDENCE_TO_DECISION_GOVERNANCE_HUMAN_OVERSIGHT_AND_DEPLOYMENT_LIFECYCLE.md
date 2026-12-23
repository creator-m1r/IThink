# Research 85 — Evidence-to-Decision Governance, Human Oversight, Operational Controls and Deployment Lifecycle

**Purpose:** research grounding for AL-AR04-386.  
**Status:** curated sources and bounded architectural implications; not a legal opinion, safety certification or validated universal governance protocol.

## 1. OECD — Governing with Artificial Intelligence (2025)

OECD, *Governing with Artificial Intelligence: Enablers, Guardrails and Engagement for Unlocking Trustworthy AI* (2025).
- https://www.oecd.org/en/publications/2025/06/governing-with-artificial-intelligence_398fa287/full-report/enablers-guardrails-and-engagement-for-unlocking-trustworthy-ai_2f817983.html

The OECD discusses algorithmic audits as independent scrutiny of system inputs/outputs, process compliance and sociotechnical impacts, including after deployment. It emphasizes monitoring for expected and unexpected risks and continuing accountability.

**Architectural implication:** the decision-to-deployment chain needs post-transition auditability, not only pre-deployment paperwork. AL-386 verifies that monitoring and independent audit ownership are assigned; it does not perform those audits.

**Limit:** public-sector governance guidance does not establish a universal control design for every private, research, robotics or manufacturing deployment.

## 2. OECD — Due Diligence Guidance for Responsible AI

OECD, *OECD Due Diligence Guidance for Responsible AI* (2025).
- https://www.oecd.org/en/publications/oecd-due-diligence-guidance-for-responsible-ai_41671712-en/full-report/component-4.html

The guidance describes a pre-deployment response plan with risk scenarios, triggers, multidisciplinary response teams and explicit roles. It also discusses ongoing usage controls, stakeholder feedback/appeal routes, reassessment and stopping development/deployment when severe risks cannot be managed.

**Architectural implication:** a decision record should bind the accepted residual risks to named owners and escalation/response plans. A deployment transition needs an explicit stop path and accountable response team.

**Limit:** guidance examples are not a substitute for sector-specific safety engineering, legal requirements or validated emergency procedures.

## 3. OECD — Digital Government Outlook 2026

OECD, *Digital Government Outlook 2026*, section on adopting and governing AI in government.
- https://www.oecd.org/en/publications/digital-government-outlook_0496b2bc-en/full-report/adopting-and-governing-ai-in-government_7ef312a9.html

The report notes that formal principles do not guarantee enforceable guardrails; ex-ante assessments, review committees, post-deployment audits and continuous monitoring need operational authority and resources. It warns against "audit washing" and symbolic oversight.

**Architectural implication:** the presence of a review checklist or human reviewer is not sufficient. The record should establish who can actually intervene, stop or escalate and whether the controls are operationally connected.

**Limit:** findings describe government adoption patterns and should not be generalized into universal prevalence estimates outside the report's population.

## 4. National Academies — Strategies for Integrating AI into State and Local Government Decision Making

National Academies, *Strategies for Integrating AI into State and Local Government Decision Making: Rapid Expert Consultation*.
- https://www.nationalacademies.org/read/29152/chapter/3

The chapter recommends proportional and iterative governance, explicit adoption/rejection/pause decision processes, stakeholder involvement, human oversight for high-risk decisions, documentation, review and coordinated responsibilities.

**Architectural implication:** AL-386 treats reject, defer, pilot, adopt, continue, restrict, suspend and retire as distinct decisions, with scope-specific receipts rather than one generic approval flag.

**Limit:** the report is public-sector oriented; decision categories need adaptation to the operating domain.

## 5. Human oversight: control and oversight are not synonyms

Manheim & Homewood (2025), *Limits of Safe AI Deployment: Differentiating Oversight and Control*.
- https://arxiv.org/abs/2507.03525

The paper distinguishes operational control (ex-ante or real-time mechanisms that prevent or constrain actions) from oversight (governance and ex-post detection/remediation). It argues that vague claims of human supervision can obscure the practical limits of both.

**Architectural implication:** an ex-post reviewer, signed approval and real-time technical enforcement are separate mechanisms. A human approval record cannot replace a policy-enforcement point or executor-side authorization check.

**Limit:** this is a conceptual analysis, not a proof that any specific control architecture is safe.

## 6. EU context and legal caution

The EU AI Act establishes obligations that vary by system classification, role, intended purpose and applicable provisions. AL-386 must not infer legal classification or compliance from a generic checklist. It records which qualified legal/compliance owner reviewed the exact use, jurisdiction, system role and relevant version of the legal framework.

Official text:
- https://eur-lex.europa.eu/eli/reg/2024/1689/oj/eng

**Architectural implication:** legal applicability is a scoped owner-issued assessment, not an internally generated universal "compliant" bit. Requirements and transition conditions can differ by deployment context and actor role.

**Limit:** this dossier is not legal advice and does not determine the Act's application to any particular IThink deployment.

## 7. What the literature does not license

These sources do not establish that:
- a signed approval automatically grants technical execution permission;
- a completed risk assessment proves residual risk is acceptable;
- a human-in-the-loop label ensures meaningful oversight;
- a pilot is harmless because its scope is limited;
- a rollback plan proves rollback will succeed;
- post-deployment monitoring guarantees detection of all harmful behavior;
- passing an audit proves legal compliance, safety, fairness or public benefit.

## 8. Open questions for domain-specific review

1. Which decisions are non-delegable in each deployment domain and jurisdiction?
2. How should independent risk acceptance be evidenced where roles are distributed across organizations?
3. Which operational controls must be enforced outside the cognitive model and at which boundary?
4. What evidence demonstrates that stop/rollback procedures work under realistic failure conditions?
5. How should affected-party contestability work for physical systems, internal engineering tools and autonomous agents?
6. Which post-deployment indicators should trigger reassessment, suspension or retirement for each risk class?
7. How should approval expiry and material-change rules interact with long-lived systems and partially completed operations?

No universal risk threshold, approval hierarchy or legal interpretation is asserted.
