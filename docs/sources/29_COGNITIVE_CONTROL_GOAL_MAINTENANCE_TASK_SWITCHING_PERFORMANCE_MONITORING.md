# Research 29 — Cognitive Control, Goal Maintenance, Task Switching and Performance Monitoring

**Supports:** AL-AR04-441. Source-grounded design synthesis for computational executive control. It does not claim that IThink reproduces a human executive system.

## 1. Cognitive control as context-sensitive selection and monitoring

**Source:** Badre, D. (2025). *Cognitive Control*. Annual Review of Psychology, 76, 167–195. Published online 3 December 2024. https://doi.org/10.1146/annurev-psych-022024-103901. Open manuscript: https://pmc.ncbi.nlm.nih.gov/articles/PMC12203801/

The review frames cognitive control in terms of selecting behavior based on context and monitoring ongoing behavior to adjust it. It emphasizes that the content and structure of task representations affect both selection and monitoring. The review also discusses flexible behavior across novel tasks, multiple goals and timescales, interruption, errors and withholding actions.

**AL-441 consequence:** executive control needs both an operation-selection mechanism and a monitoring/correction mechanism. Goal/task representations must be explicit, structured and context-bound.

**Limitations:** this is a broad review of human/primate cognitive control, not a blueprint for software architecture or proof of a single executive controller.

## 2. Stability, flexibility and task switching

**Source:** Egner, T. (2023). *Principles of cognitive control over task focus and task switching*. Nature Reviews Psychology, 2, 702–714. https://doi.org/10.1038/s44159-023-00234-4

The perspective distinguishes cognitive stability—maintaining task focus and protecting it from distraction—from cognitive flexibility—switching when circumstances change. It argues that these functions may rely on partly independent mechanisms while their strategic regulation reflects recent task demands and retrieval of contextually relevant prior episodes.

**AL-441 consequence:** goal maintenance and readiness to switch should be separately represented. A control policy should not collapse persistence and flexibility into one setting; context recognition may inform, but not dictate, resumption.

**Limitations:** the proposed architecture is a theoretical synthesis and should not be treated as settled consensus or directly copied into software.

## 3. What task-switch costs measure

**Source:** *What are we measuring when we measure task switch costs?* Current Opinion in Behavioral Sciences, 56 (2024), 101352. https://doi.org/10.1016/j.cobeha.2024.101352

The review notes that task-switching procedures vary substantially and that this methodological diversity complicates claims about a single underlying switch process. Different task requirements and measurements can expose different contributors to switching cost.

**AL-441 consequence:** do not define one universal task-switch penalty. Record switch trigger, prior/current task sets, preparation, context change, interruption, recovery and performance dimensions separately.

**Limitations:** task-switch paradigms are controlled experimental proxies; software control transitions require their own operational measures.

## 4. Procedural working memory and task rules

**Source:** Garbi, D., & Meiran, N. (2024). *The structure of individual differences in procedural working memory: Comparing task switching and stimulus response rule information load*. Intelligence, 103, 101817. https://doi.org/10.1016/j.intell.2024.101817

The study distinguishes procedural working-memory content used to guide thought and action from declarative memory for facts. It examines rule information load and task switching as partly separable challenges.

**AL-441 consequence:** control of thought requires explicit task rules and operation mappings, while their temporary active storage remains AL-440-owned. The executive layer activates and checks these rules but does not duplicate their storage.

**Limitations:** specific experimental measures and populations do not establish a universal decomposition of procedural control.

## 5. Conflict, interference and control-resource recruitment

**Source:** Marton, K. (2024). *Cognitive Control*. In *Cognitive Control along the Language Continuum*, Cambridge University Press, pp. 22–39. https://doi.org/10.1017/9781108992299.003

The chapter reviews conflict monitoring, expected value of control, task-relevant process selection, interference prevention, flexibility, capacity limitations and common behavioral measures such as congruency effects, intrusion cost, switching cost and post-error adjustments.

**AL-441 consequence:** control recruitment and conflict signals should be explicit and multidimensional. The system should log the kind of interference and the corrective response rather than expose a single opaque executive score.

**Limitations:** theoretical accounts differ; no one conflict measure captures all forms of cognitive control.

## 6. Research-to-specification trace

| Source | Contribution | AL-441 design consequence | Evidence boundary |
|---|---|---|---|
| R29-01 | context-sensitive selection and performance monitoring | dual selection/monitoring loop | human/primate review |
| R29-02 | task stability and flexibility | separate goal shielding and switch readiness | theoretical synthesis |
| R29-03 | task-switch measurement diversity | multidimensional switch audit | task paradigm limitations |
| R29-04 | procedural task rules guide thought/action | explicit operation/task-set contracts | specific study |
| R29-05 | conflict and control recruitment | typed conflict signals and control explanations | multiple competing theories |

## 7. Falsifiable design hypotheses

1. Explicit operation contracts and eligibility checks will reduce invalid dispatches compared with unconstrained next-step generation.
2. Separating goal maintenance from switch readiness will reduce both unnecessary switching and persistence after material context change.
3. Evidence-based milestone monitoring will detect false progress claims more reliably than activity-count metrics.
4. Typed stall/dead-end classification will reduce repeated identical operations and distinguish missing capability from temporary resource denial.
5. Explicit control-debt tracking will reduce unresolved obligations at task closure.
6. Goal hierarchy and constraint propagation will reduce subgoal drift and loss of safety/scope constraints.
7. Distinct measures for selection, monitoring, recovery, task switching and resource cost will make control failures easier to diagnose than a single aggregate score.

These hypotheses require controlled fixtures, explicit baselines, varied task domains, interruption and context-change tests, false-positive/negative accounting, independent adjudication, resource measurement and replication. No experiment was performed for this dossier.

## 8. Open research questions

- How should operation candidates be generated when goals are open-ended and decomposition is incomplete?
- How should proactive goal maintenance be balanced against cost and flexibility?
- Which conflict signals require local correction and which require owner escalation?
- How can qualitative progress be measured without rewarding superficial activity?
- How can a controller detect when its own monitoring criteria are incomplete?
- How should multiple goals share finite resources while preserving authority and fairness?
- How should a cognitive controller learn from failures without modifying canonical policies unsafely?
- Which biological executive-control mechanisms are useful functional analogies and which are substrate-specific?

**Research status:** source-grounded design synthesis. No systematic meta-analysis, new experiment, implementation, local runtime validation or independent reproduction was performed.
