# Research 121 — Self-Directed Learning, Error-Driven Skill Acquisition and Governed Adaptation

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-422.  
**Status:** peer-reviewed research, formal synthesis research and standards guidance reviewed; applicability and limitations recorded.

## 1. A Comprehensive Systematic Review of AI-Driven Approaches to Self-Directed Learning (IEEE Access, 2025)
- https://doi.org/10.1109/ACCESS.2025.3546319
- Reviews AI-supported self-directed learning, including identifying needs, setting objectives, searching/integrating resources, monitoring progress, selecting strategies and feedback.
- **AL-422 implication:** learning should be a complete lifecycle: need → objective → resource → practice → monitoring → reflection and revision.
- **Limit:** education-focused review; does not establish that an autonomous software agent can safely self-modify or achieve general competence.

## 2. Systematic review of generative AI and self-regulated learning (Computers & Education, 2025)
- https://www.sciencedirect.com/science/article/abs/pii/S0360131525002337
- Reviews 73 studies and organizes affordances across forethought, performance and self-reflection, including goal setting, resource integration, monitoring, strategy recommendations and feedback.
- **AL-422 implication:** separate planning, acquisition/practice and evaluation phases; record learner progress and strategy outcomes.
- **Limit:** educational evidence and interventions do not directly validate autonomous machine skill acquisition.

## 3. Li, Parsert & Polgreen (CAV 2024), Guiding Enumerative Program Synthesis with Large Language Models
- https://doi.org/10.1007/978-3-031-65630-9_15
- Combines language-model guidance with enumerative synthesis for precise logical specifications; search and formal methods provide structure beyond one-shot generation.
- **AL-422 implication:** source-to-algorithm conversion should produce explicit specifications and use bounded search/verification, rather than accept generated code by fluency.
- **Limit:** evaluated formal synthesis benchmarks and constrained tasks; not a general knowledge extraction solution.

## 4. Liu et al. (Information Sciences, 2025), Iterative Program Synthesis with Code Knowledge
- https://doi.org/10.1016/j.ins.2025.122156
- Describes iterative component-based synthesis guided by code knowledge, grammar and constrained search.
- **AL-422 implication:** candidate skills can be built incrementally from typed components and explicit grammar, with test-driven refinement.
- **Limit:** program synthesis setting; empirical findings do not establish safe autonomous deployment.

## 5. Kobayashi et al. (Formal Methods in System Design, 2025), Towards Neural-Network-Guided Program Synthesis and Verification
- https://doi.org/10.1007/s10703-024-00468-9
- Studies guidance for program/invariant synthesis with formal verification.
- **AL-422 implication:** heuristic proposal generation and correctness verification should be separate roles; generated candidates need independent proof or tests.
- **Limit:** formal program synthesis research, not a complete self-learning architecture.

## 6. NIST AI Risk Management Framework 1.0 (2023)
- https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.100-1.pdf
- Establishes GOVERN, MAP, MEASURE and MANAGE functions and emphasizes ongoing risk management, documentation, monitoring and continual improvement.
- **AL-422 implication:** learning and adaptation need explicit governance, measurement, risk allocation, change records and recovery procedures.
- **Limit:** framework, not an algorithm for autonomous skill learning.

## 7. NIST AI RMF Playbook — Manage
- https://airc.nist.gov/airmf-resources/playbook/manage/
- Discusses monitoring for drift, unexpected behavior and emerging risk; change management, response, recovery and continual improvement.
- **AL-422 implication:** skills require lifecycle monitoring, stale-state detection, suspension, rollback and documented changes.
- **Limit:** implementation guidance must be tailored to the system and use context.

## 8. NIST AI RMF Playbook — Measure
- https://airc.nist.gov/airmf-resources/playbook/measure/
- Emphasizes tracking risk and system behavior over time, including unanticipated and emerging risks.
- **AL-422 implication:** capability claims need measurable acceptance criteria, monitoring and post-promotion review.
- **Limit:** does not specify universal competency metrics or thresholds.

## 9. Architectural conclusions

1. Learning is a lifecycle, not ingestion or text summarization.
2. A learning need must be connected to an observable target behavior.
3. Knowledge extraction must preserve provenance, ambiguity, units, constraints and procedure structure.
4. Candidate generation and candidate verification are separate processes.
5. Formal specifications, bounded search, tests and independent oracles can constrain candidate skill generation.
6. Failures are evidence for diagnosis, not permission to erase history or weaken criteria.
7. Mastery is scoped; transfer and retention require their own evaluation.
8. New competencies must be checked for regression and interference.
9. Sandbox isolation and explicit authorization are necessary for experiments.
10. Durable promotion and policy changes remain governed and auditable.

## 10. Non-claims

- No claim that current AI systems can autonomously learn arbitrary skills safely.
- No claim that text extraction alone establishes understanding or mastery.
- No claim that generated tests prove correctness when their oracle is dependent or incomplete.
- No claim that simulated success proves real-world safety.
- No claim that a skill verified in one context transfers universally.
- No claim that AL-422 is implemented or empirically validated.
