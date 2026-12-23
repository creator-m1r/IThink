# Research 115 — Goal-Directed Planning, Temporal Constraints and Decision Analysis

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-416.  
**Status:** public academic and official engineering sources reviewed; applicability and limitations recorded.

## 1. Fox, M. & Long, D. (2003) — PDDL2.1: An Extension to PDDL for Expressing Temporal Planning Domains
- Journal of Artificial Intelligence Research, 20, 61–124.
- DOI: https://doi.org/10.1613/jair.1129
- Open article: https://www.cs.cmu.edu/afs/cs/project/jair/pub/volume20/fox03a-html/JAIRpddl.html
- The work extends planning representation to temporal and numeric properties, durative actions and concurrent plans, and discusses plan validation.
- **AL-416 implication:** plans need explicit temporal semantics, numeric resource expressions, action duration and concurrency validation.
- **Limit:** PDDL2.1 is a formal planning language and research contribution, not a universal model of authorization, ethics, consent or real-world safety.

## 2. NASA Systems Engineering Handbook — 6.1 Technical Planning
- https://www.nasa.gov/reference/6-1-technical-planning/
- Describes technical planning as defining the technical effort, roles/responsibilities, technical product breakdown, schedule/workflow, resource requirements and constraints including funding, facilities and long-lead items; plans are synchronized with project plans.
- **AL-416 implication:** goal decomposition, role assignment, resource inventories, schedule dependencies and cross-plan synchronization must be explicit.

## 3. NASA Systems Engineering Handbook — 6.8 Decision Analysis
- https://www.nasa.gov/reference/6-8-decision-analysis/
- Describes analysis of alternatives against decision-maker priorities and state of knowledge, considering technical, cost, schedule and uncertainty factors. Analysis supports decision authorities; assumptions and limitations of methods/tools should be documented.
- **AL-416 implication:** alternative plans, criteria, uncertainty, limitations and the decision-authority boundary must be represented.
- **Limit:** the handbook is systems-engineering guidance, not a universal algorithm for all personal, medical, legal or organizational goals.

## 4. NASA Systems Engineering Handbook — Decision Analysis Process (PDF extract)
- https://science.nasa.gov/wp-content/uploads/2023/04/nasa_systems_engineering_handbook_0.pdf
- Discusses identification of alternatives, selection of evaluation methods, evaluation against established criteria and consideration of uncertainty.
- **AL-416 implication:** plan selection must preserve criteria, alternative comparison and uncertainty rather than output a bare action sequence.

## 5. Explicit research limits

1. Classical planning formalisms can represent states, actions, preconditions, effects and selected numeric/temporal constraints; they do not automatically provide trustworthy domain models.
2. Real-world action effects can be uncertain, context-dependent and incompletely observed.
3. Resource estimates depend on units, availability, reservations, replenishment and uncertainty.
4. A feasible mathematical plan is not necessarily safe, lawful, ethical, authorized or desirable.
5. Human preferences and mandatory constraints cannot be collapsed into one arbitrary scalar objective without losing important distinctions.
6. Plan validation under a model does not guarantee real-world execution success.
7. Authorization and consent require domain-specific identity, policy, revocation and accountability mechanisms not supplied by PDDL.
8. No cited source validates AL-416's exact algorithms, invariants or implementation.

## 6. Non-claims

- No claim that AL-416 can autonomously act in the physical world.
- No claim that a plan is safe merely because it is formally valid.
- No claim that action capability implies permission.
- No claim that optimization can override mandatory constraints or human authority.
- No claim of consciousness, sentience or universal planning competence.
