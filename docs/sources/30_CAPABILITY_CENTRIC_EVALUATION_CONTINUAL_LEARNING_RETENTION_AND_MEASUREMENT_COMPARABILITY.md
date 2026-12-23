# Research 30 — Capability-Centric Evaluation, Continual Learning Retention & Measurement Comparability

**Связь:** AL-AR04-331.  
**Статус:** обзор научных публикаций и открытых артефактов. Инженерные переносы явно отделены от эмпирических результатов.

## R30-001 — CapTrack: Multifaceted Evaluation of Forgetting in LLM Post-Training

**Thede, L., Winzeck, S., Akata, Z., & Schwarz, J. R. (2026).** NeurIPS 2026, Evaluations and Datasets Track. arXiv:2603.06610.  
Paper: https://arxiv.org/abs/2603.06610  
Code: https://github.com/thomsonreuters/captrack  
Dataset: https://huggingface.co/datasets/tri-fair-lab/captrack

**Finding:** CapTrack argues that LLM post-training forgetting is broader than loss of factual/parametric knowledge. It separates latent competence (CAN), default behavior/policy preferences (WILL) and protocol compliance/execution (HOW). The reported study evaluates multiple model families and post-training approaches and observes capability-specific drift, including robustness and default behavior changes.

**Supports:** capability-specific assessment; separation of competence, default behavior and protocol compliance; comparison against a pinned base model; drill-down beyond aggregate scores.

**Does not establish:** a universal cognitive taxonomy, universal benchmark validity, or that its exact item set transfers unchanged to symbolic reasoning, robotics, scientific workflows or all IThink modules.

**Engineering transfer:** AL-331 treats these as possible construct families only where relevant, and requires IThink-specific construct mapping and validity evidence.

## R30-002 — Continual Learning with Pre-Trained Models: A Survey

**Zhou, D.-W., Sun, H.-L., Ning, J., Ye, H.-J., & Zhan, D.-C. (2024).** IJCAI 2024, pp. 8363–8371.  
DOI: https://doi.org/10.24963/ijcai.2024/924  
Paper: https://www.ijcai.org/proceedings/2024/924

**Finding:** The survey reviews continual learning for pretrained models in evolving data streams and discusses catastrophic forgetting: acquiring new tasks can reduce performance on previously learned tasks. It describes evaluation across previously seen tasks as a central component of continual-learning assessment.

**Supports:** stage-by-task performance matrices, historical task retention, and evaluation after successive updates.

**Does not establish:** a single best metric or a guarantee that benchmark retention equals operational competence.

**Engineering transfer:** AL-331 requires evaluation manifests to preserve task order, stage, baseline and evaluation time.

## R30-003 — From MNIST to ImageNet and back: benchmarking continual curriculum learning

**Faber, K., Zurek, D., Pietron, M., Japkowicz, N., Vergari, A., et al. (2024).** Machine Learning 113, 8137–8164.  
DOI: https://doi.org/10.1007/s10994-024-06524-z  
Paper: https://link.springer.com/article/10.1007/s10994-024-06524-z

**Finding:** The authors identify fragmentation among continual-learning evaluation protocols and introduce heterogeneous benchmark curricula with task-order variation and reproducible protocols. Their experiments show that popular approaches can still exhibit forgetting and limited use of task ordering under the studied setting.

**Supports:** task-order recording, heterogeneous assessment sets, reproducible evaluation protocol and explicit curriculum metadata.

**Does not establish:** that the benchmark or results directly generalize to language, symbolic cognition or a general unified cognitive architecture.

**Engineering transfer:** AL-331 requires task-order manifests and separate order-effect evidence where sequence effects are plausible.

## 4. Cross-paper synthesis

| Evidence | AL-331 design implication | Limitation |
|---|---|---|
| Forgetting spans more than factual knowledge | Separate competence, default behavior and protocol constructs | Taxonomies are domain-dependent |
| Sequential learning can harm old tasks | Retain stage-by-task outcome matrices | Benchmarks are not complete operational coverage |
| Evaluation protocols are fragmented | Freeze protocol, task order and baseline | Reproducibility does not alone prove validity |
| Model family and update method affect drift differently | Scope every result to model/version/method | No universal mitigation or universal effect size |

## 5. Measurement risks

1. Construct underrepresentation: the test samples only a small portion of the intended capability.
2. Construct-irrelevant variance: prompt wording, evaluator style, runtime latency or formatting affects the score.
3. Contamination: training or tuning exposes the target to test items or answers.
4. Evaluator drift: rubric or judge model changes between runs.
5. Sampling variance: small sample size creates unstable conclusions.
6. Aggregation masking: average gain conceals a critical slice regression.
7. Panel aging: repeated exposure or memorization inflates stable-panel scores.
8. Task-order effects: prior tasks influence later evaluation.
9. Measurement non-invariance: identical score labels no longer measure the same construct.
10. Proxy substitution: a convenient metric is mistaken for the capability itself.
11. Self-grading bias: model-generated judgments are treated as independent evidence.
12. Resource confounding: different compute budgets or latency limits make results incomparable.

## 6. Non-duplication

- AL-272-56 owns self-model, capability inventory, capability evidence ladder, learning-outcome assessment and self-claim validation.
- AL-073/AL-272 own competency identity and algorithm ownership/routing.
- AL-250 owns transferability estimator meta-evaluation/calibration.
- AL-272-39 owns scientific validation methods.
- AL-329 owns forecast reliability surveillance.
- AL-330 owns governed change-case and revision lifecycle.
- AL-331 owns measurement instruments, task sampling, scoring contracts, evaluator calibration, coverage, comparability and longitudinal evaluation manifests.

## 7. Open questions

1. How to define capability constructs for a system combining symbolic algorithms, language models, SQL memory, tools and sensorimotor modules?
2. How to evaluate abilities with no reliable gold answer or deterministic oracle?
3. How to measure rare capabilities without excessive compute or privacy exposure?
4. How to preserve panel secrecy while ensuring reproducibility and external audit?
5. How to detect contamination when training data provenance is incomplete?
6. How to distinguish true skill improvement from prompt optimization or tool availability changes?
7. How to compare capability across different model families and heterogeneous compute budgets?
8. How to define meaningful minimum detectable change for high-risk competencies?
9. How to handle capability constructs whose valid observable behavior changes over time?
10. How to combine human and automated evaluators without hiding disagreement?
11. How to detect benchmark gaming and evaluator overfitting?
12. How to quantify capability coverage without collapsing it into a misleading percentage?

## 8. Implementation gates

- Every instrument has a construct, intended use and prohibited inference.
- Every run has an immutable manifest.
- Evaluator calibration and contamination risks are explicit.
- Coverage gaps and uncertainty remain visible.
- Longitudinal comparisons require measurement comparability.
- No capability status changes occur inside AL-331.
- No implementation or validation is claimed by this research document.
