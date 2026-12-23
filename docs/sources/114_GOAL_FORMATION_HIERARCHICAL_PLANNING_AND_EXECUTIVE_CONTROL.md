# Research 114 — Goal Formation, Hierarchical Planning and Executive Control

**Date:** 2026-12-23 · **Purpose:** research basis for AL-AR04-526. Cognitive science supplies functional hypotheses and constraints; it does not prove that this software architecture reproduces human executive function.

## Source register

1. **Badre, D. (2025). Cognitive Control. _Annual Review of Psychology_, 76, 167–195.** Control systems perspective on selecting behavior from context, monitoring ongoing behavior, task representations and flexible goal-directed behavior. https://doi.org/10.1146/annurev-psych-022024-103901
2. **Gollwitzer, P. M. & Sheeran, P. (2025). Psychology of Planning. _Annual Review of Psychology_, 76, 303–328.** Goal pursuit, implementation intentions, if-then plans, attention control, prospective memory, executive function and decision-making. https://doi.org/10.1146/annurev-psych-021524-110536
3. **Webb, T., Mondal, S. S. & Momennejad, I. (2025). A brain-inspired agentic architecture to improve planning with LLMs. _Nature Communications_, 16, 8633.** Component processes for planning including conflict monitoring, state prediction/evaluation, task decomposition and coordination; an experimental architecture, not proof of biological equivalence. https://doi.org/10.1038/s41467-025-63804-5
4. **Egner, T. (2023). Principles of cognitive control over task focus and task switching. _Nature Reviews Psychology_, 2, 702–714.** Functional distinction between cognitive stability/task focus and flexibility/task switching, with contextual and experience-dependent control. https://doi.org/10.1038/s44159-023-00234-4
5. **A Survey on Plan Optimization (2024). _Proceedings of IJCAI 2024_.** Automated planning models, action/state representations, time, resources, uncertainty, hierarchy, partial-order plans and plan optimization. https://www.ijcai.org/proceedings/2024/0879.pdf
6. **Bercher, P. et al. (2019). A Survey on Hierarchical Planning.** Hierarchical task planning, compound and primitive tasks, task methods and constraints. https://bercher.net/publications/2019/Bercher2019HierarchicalPlanningSurvey.pdf
7. **Reinforcement learning and meta-decision-making (2024). _Current Opinion in Behavioral Sciences_, 57, 101374.** Cognitive flexibility, hierarchical learning, modularity and meta-level decision challenges. https://doi.org/10.1016/j.cobeha.2024.101374
8. **PlanGenLLMs: A Modern Survey of LLM Planning Capabilities (2025).** Survey of LLM planning tasks and evaluation dimensions including completeness, executability, optimality, representation, generalization and efficiency. https://arxiv.org/abs/2502.11221
9. **Model-based AI planning and execution platforms for robotics (2025). _AI Magazine_.** Planning/execution integration, hierarchical task networks, stochastic models, state uncertainty and operational constraints. https://doi.org/10.1002/aaai.70034
10. **The Rise of Agentic AI: A Review of Definitions, Frameworks, Architectures, Applications, Evaluation Metrics, and Challenges (2025). _Future Internet_, 17(9), 404.** Planning, delegation, execution monitoring, replanning and coordination overhead in hierarchical agentic systems. https://doi.org/10.3390/fi17090404
11. **Towards safe and trustworthy agentic AI: foundations, taxonomy, technologies, applications, and future directions (2026). _Artificial Intelligence Review_.** Capability/risk taxonomy including planning horizon, explicit state models, execution-time revision and plan critique. https://doi.org/10.1007/s10462-026-11682-8
12. **Cognitive control and adaptive control strategy learning (2024). _Communications Psychology_, 2, 8.** Learning to regulate reliance on task information and adapt control under changing conflict and context. https://doi.org/10.1038/s44271-024-00055-y

## Methodological interpretation

- Sources 1, 4 and 12 motivate separate mechanisms for task representation, monitoring, stability and flexibility. AL-526 models these as auditable functions of one shared mind rather than independent agents.
- Sources 2 and 3 motivate explicit goal representations, conditional intentions, decomposition, state prediction and evaluation. Their findings do not establish that one planning architecture is universally optimal.
- Sources 5, 6 and 9 motivate typed task hierarchies, partial ordering, resource/time constraints, uncertainty and execution-aware planning. Classical deterministic planning assumptions must not be applied to partially observable or stochastic environments without qualification.
- Sources 7, 8 and 10 motivate meta-level resource allocation and multidimensional plan evaluation. Completeness, executability, optimality, generalization and efficiency are distinct properties; success on one does not imply the others.
- Source 11 motivates explicit capability tiers and safety-aware assessment, but taxonomy tiers are not a guarantee of reliability or safe autonomy.

No single cognitive-control or planning theory is universally accepted. AL-526 adopts a functional, testable architecture and preserves distinctions between goal authority, plan quality, authorization, execution evidence and outcome verification. Predictive accuracy or plan coherence does not authorize external action.

## Open research questions

1. How can goal priority be represented without collapsing authority, urgency, safety, deadlines and preferences into a misleading scalar?
2. How can long-horizon plans preserve useful hierarchy while allowing local replanning without losing parent-goal traceability?
3. What evidence is sufficient to stop decomposing a task and treat it as executable?
4. How should the system allocate compute between planning, information acquisition, simulation and monitoring under strict budgets?
5. How can stability and flexibility be calibrated without excessive task switching or harmful persistence?
6. How should a plan represent partial observability, uncertain action effects, changing resources and external dependencies?
7. How can the system detect a goal that is no longer legitimate, relevant or aligned with the user's intent?
8. How can it verify outcomes independently from its own plan-completion reports?
