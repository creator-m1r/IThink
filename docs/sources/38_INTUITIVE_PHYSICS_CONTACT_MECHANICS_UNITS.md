# Research 38 — Intuitive Physics, Contact Mechanics, Physical Quantities & Mechanism Interaction

**Supports:** AL-AR04-450.  
**Evidence status:** selected design dossier, not a systematic review or meta-analysis.

## 1. Cognitive and computational models of physical reasoning

### 1.1 Smith, Kevin A.; Battaglia, Peter W.; Tenenbaum, Joshua B. (2023). “Integrating heuristic and simulation-based reasoning in intuitive physics.”
- Source: https://www.mit.edu/~k2smith/publication/balbeam/
- Contribution: reports five experiments on balance-beam stability and argues that human intuitive physical reasoning combines heuristic rules and approximate physical simulation; the strategy mixture adapts to task distributions and computational costs.
- Architectural implication: AL-450 should support multiple levels of physical reasoning—qualitative rules, analytical relations and model-based simulation—with explicit task, cost and uncertainty trade-offs.
- Limitation: a specific experimental paradigm and cognitive account; does not establish a universal architecture or license heuristics as physical proof.

### 1.2 Mitko, Alex; Navarro-Cebrián, Ana; Cormiea, Sarah; Fischer, Jason (2024). “A dedicated mental resource for intuitive physics.” *iScience*, 27(1), 108607.
- DOI: https://doi.org/10.1016/j.isci.2023.108607
- Contribution: reports correlated performance across physical-reasoning tasks and evidence for a flexible physical-inference resource distinguishable from spatial reasoning and working memory.
- Architectural implication: a unified mind can have a specialized physical-reasoning capability while sharing canonical identity, memory, world state and executive control with other cognitive capabilities.
- Limitation: behavioral evidence in human participants; not a proof of a specific machine architecture.

### 1.3 Wang, Haoliang; Jedoui, Khaled; Venkatesh, Rahul; Binder, Felix Jedidja; Tenenbaum, Josh; Fan, Judith E.; Yamins, Daniel; Smith, Kevin A. et al. (2024). “Probabilistic simulation supports generalizable intuitive physics.”
- Source: https://escholarship.org/uc/item/93j3f86q
- Contribution: studies physical prediction across seven scenarios and proposes noisy probabilistic simulation as an account of generalization to unseen stimuli and queries.
- Architectural implication: physical predictions should retain uncertainty and support transfer evaluation rather than produce a single deterministic answer.
- Limitation: bounded set of scenarios and a model proposal; does not validate all physical domains.

### 1.4 Özdemir, Salih C.; George, Nathan R.; Göksun, Tilbe (2023). “Combining forces for causal reasoning: Children’s predictions about physical interactions.” *Journal of Experimental Child Psychology*, 234, 105711.
- DOI: https://doi.org/10.1016/j.jecp.2023.105711
- Contribution: tests predictions for combinations of forces and reports that prediction accuracy changes with configuration complexity and dimensionality.
- Architectural implication: multi-force reasoning requires explicit vector configuration, uncertainty and complexity-aware validation; intuitive plausibility should not substitute for calculation.
- Limitation: developmental study in a bounded task, not a general engineering mechanics benchmark.

## 2. Contact mechanics and robotics

### 2.1 Le Lidec, Quentin; Jallet, Wilson; Montaut, Louis; Laptev, Ivan; Schmid, Cordelia; Carpentier, Justin (2024). “Contact Models in Robotics: A Comparative Analysis.”
- Source: https://simple-robotics.github.io/publications/contact-models/
- Preprint: arXiv:2304.06372.
- Contribution: compares contact models and numerical methods used in robotics, including unilateral contact, Coulomb friction and maximum dissipation; documents solver approximations and their impact on simulation fidelity and reality gap.
- Architectural implication: contact mode and solver choice are explicit model variables. A numerically converged contact simulation is not automatically physically accurate.
- Limitation: robotics contact simulation focus; conclusions depend on model and benchmark scope.

### 2.2 Le Lidec, Quentin; Montaut, Louis; Carpentier, Justin (2024). “From Compliant to Rigid Contact Simulation: A Unified and Efficient Approach.”
- arXiv: https://arxiv.org/abs/2405.17020
- Contribution: discusses rigid/compliant contact as difficult complementarity problems and presents numerical approaches and benchmarks.
- Architectural implication: retain rigid versus compliant assumptions and numerical conditioning/solver limitations as first-class metadata.
- Limitation: specialized numerical methods; not a general model of all material or contact phenomena.

### 2.3 “Multibody dynamics in robotics with focus on contact events.” *Robotica*, 42 (2024), 4070–4102.
- DOI: https://doi.org/10.1017/S026357472400050X
- Contribution: connects contact geometry and kinematics with continuous normal/tangential contact-force models and dynamic response in multibody systems.
- Architectural implication: contact geometry, contact event, force model and multibody response must be linked, but separately represented and validated.
- Limitation: robotics multibody systems; not universal across fluid, granular, biological or microscale contact.

### 2.4 Gert-Jan Overbeek et al. (2025). “Identifying Physical Interactions in Contact-Based Robot Manipulation for Learning from Demonstration.”
- DOI: https://doi.org/10.1002/adrr.202500109
- Contribution: proposes interaction frames and associated interaction classes to identify physical interactions from robot demonstrations.
- Architectural implication: interaction frames can provide a useful interface abstraction between bodies, robot links and environment while retaining contact classes.
- Limitation: task and demonstration setting; should not be generalized without validation to arbitrary machinery or materials.

## 3. Quantities, dimensions and units

### 3.1 ISO 80000-1:2022, *Quantities and units — Part 1: General*.
- Official catalog: https://www.iso.org/standard/76921.html
- Preview: https://ecommerce.sist.si/catalog/standards/sist/a50c0a3c-015f-4133-87f8-6b9975762860/iso-80000-1-2022
- Contribution: defines general quantity and unit conventions, quantity equations, dimensions, coherent unit systems and uncertainty-related presentation.
- Architectural implication: physical values must be typed, dimensioned, unit-aware and traceable through conversion; semantic quantity kind must not be inferred from dimension alone.
- Limitation: general quantities-and-units standard; not a substitute for discipline-specific metrology or the complete text of relevant standards.

### 3.2 ISO 80000-4:2019, *Quantities and units — Part 4: Mechanics*.
- Catalog pointer: https://www.iso.org/obp/ui/
- Contribution: mechanics quantities and units, including mass and related mechanical quantities.
- Architectural implication: maintain a mechanics quantity dictionary and check quantity/unit conventions against the applicable edition.
- Limitation: standards are edition- and jurisdiction-sensitive; access and use must respect licensing.

## 4. Design synthesis

The selected sources motivate:
1. A dedicated but unified physical-reasoning capability.
2. Coexistence of qualitative heuristics, analytical equations and approximate simulation.
3. Explicit resource-aware model-fidelity selection.
4. Explicit contact modes, unilateral constraints, friction and impact assumptions.
5. Distinction between rigid and compliant contact.
6. Typed quantities, dimensions, units, measurement conditions and uncertainty.
7. Model/solver provenance and independent physical validation.
8. Applicability envelopes and negative-transfer testing across material, scale and regime.
9. Separation of physical constraint models from evidence-backed causal claims.
10. Human/domain review and authorization for real-world physical tests and actuation.

## 5. Evidence limits

This dossier is a curated design input, not a systematic search, formal evidence grading, meta-analysis or independent reproduction. Intuitive-physics studies cover selected behavioral tasks. Contact-mechanics surveys focus on particular robotics formulations and numerical solvers. ISO references require the applicable licensed editions and domain standards. AL-450 remains a proposed specification until implemented, benchmarked and independently validated.
