# Research 207 — Computational accountability, answerability, provenance and responsibility boundaries

**Associated architecture:** AL-AR04-619 — Cognitive Accountability, Answerability and Account-Giving Semantics.  
**Scope:** These sources inform the account-giving protocol, evidence availability, role/authority mapping and the separation of accountability, causal contribution and blame. They do not validate AL-619 as an implemented system or establish legal liability.

## Sources

1. **Baldoni et al., “MOCA: An ORM model for computational accountability,” Intelligent Agents (2019).** Proposes an information model for investigating accountability in interactions, grounded in just expectation and control. https://doi.org/10.3233/IA-180014
2. **“Computational Accountability in MAS Organizations with ADOPT,” Applied Sciences (2018).** Describes accountability relations, organizational scope, interaction protocols and information needed to reconstruct who is accountable to whom and for what. https://www.mdpi.com/2076-3417/8/4/489
3. **Ujcich, Bates & Sanders, “Data Provenance for Accountability Mechanisms and Properties” (2018).** Reviews provenance as a basis for attributing events and data use, while distinguishing accountability mechanisms from responsibility and blame. https://www.perform.illinois.edu/Papers/USAN_papers/18UJC03.pdf
4. **W3C, PROV-O: The PROV Ontology (W3C Recommendation, 2013).** Interoperable concepts for entities, activities, agents, attribution, association, delegation and derivation; useful as a reference vocabulary, not a responsibility adjudicator. https://www.w3.org/TR/prov-o/
5. **NIST, Artificial Intelligence Risk Management Framework (AI RMF 1.0, 2023).** Governance, role/responsibility documentation, lifecycle risk management and accountable organizational processes. https://www.nist.gov/itl/ai-risk-management-framework
6. **NIST AI RMF Playbook — GOVERN and MEASURE.** Practical guidance for documenting roles, delegated authorities, escalation, accountability, complaints, adjudication and oversight outcomes. https://airc.nist.gov/airmf-resources/playbook/govern/ and https://airc.nist.gov/airmf-resources/playbook/measure/
7. **“Auditable Agents” (2026 preprint).** Separates accountability, auditability and auditing; proposes action recoverability, lifecycle coverage, policy checkability, responsibility attribution and evidence integrity as auditability dimensions. https://arxiv.org/abs/2604.05485
8. **“Accountability as a Software Engineering Tool for Multi-Agent Systems” (2025).** Discusses normative and structural dimensions of accountability, account-giver/account-taker relations, recursive accounts and the need to trace answers to responsible task owners. https://journals.sagepub.com/doi/10.3233/FAIA251596
9. **“Measuring Responsibility in Multi-Agent Systems” (2024).** Formalizes quantitative responsibility measures in multi-agent planning; supports keeping causal contribution analysis separate from a broad account-giving protocol. https://arxiv.org/abs/2411.00887
10. **“Arguing about Responsibility: Defeasible Responsibility Attribution in Probabilistic Multiagent Systems with Imperfect Information” (2026 preprint).** Distinguishes causal contribution from blameworthiness and accounts for information available to agents; contested evidence can yield contested rather than forced verdicts. https://arxiv.org/abs/2612.37674

## Synthesis and limitations

Computational accountability research distinguishes normative relations (who may ask, who is expected to answer and on what basis) from structural capacity (whether an actor has sufficient control, awareness and records to provide an account). Provenance standards describe attribution, association, delegation and derivation, but do not by themselves establish blame. Governance frameworks emphasize explicit roles, delegated authority, escalation, documentation and lifecycle review. Recent multi-agent responsibility research further reinforces that causal contribution and blameworthiness are different questions, especially under imperfect information.

AL-619 therefore defines an account-request, answerability, response-completeness and contestability protocol. It consumes AL-144/AL-145 causal receipts, AL-548 authority/role records, AL-600 case history, AL-602 assurance, AL-613 provenance and AL-618 commitment semantics. It does not compute guilt, legal liability, moral blame or a universal responsibility score. Research references are conceptual inputs; runtime instrumentation and independent validation remain future work.
