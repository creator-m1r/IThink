# Research 227 — Learning Evidence Integrity, Lifelong-Agent Evaluation and Skill Transfer Assurance

**Scope:** evaluation validity for continual learning, path-dependent retention and transfer, skill specification versus actual use, online learning attribution, evaluation overfitting, and preservation of future learning capacity.

**Architectural use:** AL-AR04-635 procedures AL635.01–08. This dossier supplements the existing Research 176 for AL-588. Research 176 remains the broader literature base for continual learning, memory, knowledge acquisition and governed adaptation. Research 227 focuses on evaluation failures that can make a learning system appear more capable than the evidence supports.

**Evidence classification:** peer-reviewed papers, conference/preprint benchmark papers and empirical reports are identified separately. Benchmark findings are specific to their evaluated systems, task families, protocols and versions; they do not prove IThink behavior.

## 1. PATH-Bench: Path-Dependent Evaluation of Lifelong Agents

**Source:** Xidong Yang et al. (2026), arXiv:2608.01149. https://arxiv.org/abs/2608.01149

PATH-Bench constructs controlled histories with helpful and interfering experiences and repeatedly probes tasks to measure average performance, forward transfer, backward transfer and forgetting. The authors report that the path of accumulated experience can change agent rankings and that strong transfer does not guarantee retention; later experience can reshape earlier gains.

**AL-635 consequence:** an evaluation that tests only one task ordering or only the final aggregate score can miss path-dependent interference. Assurance should inspect task sequence, history composition, repeated probe performance, forward/backward transfer and forgetting separately.

**Limitations:** arXiv preprint and benchmark-specific results. It does not establish a universal task-order protocol or validate IThink's memory/skill architecture.

## 2. SkillLearnBench: Benchmarking Continual Learning Methods for Agent Skill Generation on Real-World Tasks

**Source:** Shanshan Zhong et al. (2026), arXiv:2604.20087; COLM'26 project materials. https://arxiv.org/abs/2604.20087 ; https://cxcscmu.github.io/SkillLearnBench/

SkillLearnBench evaluates 20 verified skill-dependent tasks across 15 subdomains at three distinct levels: skill quality, execution trajectory and task outcome. The authors report that generated skills do not yield consistent gains across all tasks and models; self-feedback alone can induce recursive drift, and a skill's existence does not guarantee its correct adoption or utility.

**AL-635 consequence:** skill quality, availability, retrieval, adoption, trajectory alignment and final task outcome must be separate evidence dimensions. A skill registry entry or high skill-use rate is not a substitute for verified task performance.

**Limitations:** findings are bounded to benchmark tasks, evaluated models and learning methods. They do not prove that all self-feedback loops drift or that external feedback always resolves the problem.

## 3. SkillFlow: Benchmarking Lifelong Skill Discovery and Evolution for Autonomous Agents

**Source:** Ziao Zhang et al. (2026), arXiv:2604.17308. https://arxiv.org/abs/2604.17308

SkillFlow evaluates lifelong skill discovery and evolution over 166 tasks in 20 task families, with skills carried forward and revised after sequential experience. Its reported results show substantial variation across models and tasks: skill use does not necessarily yield meaningful utility, and some systems regress relative to their no-skill baselines.

**AL-635 consequence:** promotion and deployment evidence must be connected to downstream task outcomes, task-family coverage and regression analysis. Skill invocation frequency is not a sufficient competence or improvement metric.

**Limitations:** preprint benchmark and specific tested models/task families. Its agent workflow is not adopted as an IThink architecture.

## 4. Continual Learning Bench (CL-Bench): Evaluating Frontier AI Systems in Real-World Stateful Environments

**Source:** Parth Asawa et al. (2026), arXiv:2606.05661. https://arxiv.org/abs/2606.05661

CL-Bench studies sequential experience across six domains with expert-validated tasks and shared latent structure. It introduces a gain-oriented evaluation intended to distinguish online learning from prior model capability. The authors report that systems can overfit to immediate observations or fail to reuse prior knowledge, and that dedicated memory systems do not automatically guarantee better learning.

**AL-635 consequence:** the baseline must isolate the contribution of accumulated experience from the model's pre-existing capability. Learning evaluation should include a defensible stateless or no-learning reference, repeated instances, task-specific headroom and checks that stored information is actually reused.

**Limitations:** preprint and benchmark-specific gain definition. The proposed metric should not be copied as a universal scalar across unrelated IThink tasks.

## 5. Hyperparameters in Continual Learning: A Reality Check

**Source:** Sungmin Cha and Kyunghyun Cho (2025), *Transactions on Machine Learning Research*. https://openreview.net/forum?id=8FxELTdwJR

The paper argues that tuning and evaluating continual-learning algorithms on the same scenario can overestimate performance. It proposes a Generalizable Two-phase Evaluation Protocol (GTEP), separating a tuning phase from evaluation on a disjoint dataset under a related scenario configuration. The authors report that many methods failed to replicate their apparent performance under the proposed protocol.

**AL-635 consequence:** evaluation procedures must inspect whether model selection, prompt/parameter tuning, candidate construction or repeated feedback has leaked information from the evaluation set. A result on the same scenario used to tune the method is weaker evidence of generalization to unseen scenarios.

**Limitations:** the study's experiments focus on continual-learning algorithms and defined benchmark settings. GTEP is an evaluation principle, not a universal required implementation or a direct proof about LLM agents.

## 6. SkillCT: A Multidimensional Benchmark and Execution-Free Baseline for Agent Skill Assessment

**Source:** Mengyu Sun et al. (2026), arXiv:2610.38147. https://arxiv.org/abs/2610.38147

SkillCT argues that downstream task execution alone is insufficient to characterize a skill. It proposes complementary static, dynamic and human-assisted assessments, including specification quality, behavioral robustness, semantic alignment, behavior-chain consistency and responsibility boundaries.

**AL-635 consequence:** skill quality assurance should not collapse into one execution score. Pre-deployment specification review can identify incomplete or unsafe skill contracts, while runtime trajectory and task outcomes remain necessary for claims about actual competence.

**Limitations:** preprint benchmark and proposed assessment dimensions. Static assessment cannot prove that a skill will execute correctly in every environment.

## 7. Loss of plasticity in deep continual learning

**Source:** *Nature* (2024). https://doi.org/10.1038/s41586-024-07711-7

The study reports that standard deep-learning methods can progressively lose plasticity in continual-learning settings, becoming less able to learn new tasks over time under the evaluated conditions. It investigates mechanisms and methods for maintaining plasticity.

**AL-635 consequence:** preserving previously learned task performance is not enough to establish healthy lifelong adaptation. Where relevant to the substrate being evaluated, subsequent-task acquisition and learning efficiency should be measured separately from retention and forgetting.

**Limitations:** findings concern the studied deep-learning settings and mechanisms. They must not be generalized to all symbolic, retrieval-based, procedural-memory or tool-based learning architectures without evidence.

## 8. From MNIST to ImageNet and back: benchmarking continual curriculum learning

**Source:** *Machine Learning* (2024). https://doi.org/10.1007/s10994-024-06524-z

The paper examines continual curriculum learning and emphasizes evaluating performance across tasks and stages, rather than considering only the final result. It discusses acquisition of new tasks, retention of previously learned tasks and transfer, and highlights the information lost when evaluation collapses the sequence into one final score.

**AL-635 consequence:** learning assurance should preserve stage-by-stage and task-by-task trajectories, including the point at which a regression or gain appeared. Final averages alone cannot reconstruct the learning process or its sequence dependence.

**Limitations:** the study concerns its benchmark and curriculum-learning setup; metric selection must remain appropriate to each IThink task family.

## Synthesis for AL-635

The sources support the following bounded assurance requirements:

- Trace the full learning path; do not infer missing lifecycle stages from a final successful artifact.
- Separate source evidence, candidate quality, skill specification, retrieval/adoption, execution trajectory and task outcome.
- Compare learning against a pinned baseline that isolates prior model capability from accumulated experience.
- Use held-out or otherwise disjoint evaluation where tuning, feedback and candidate construction could contaminate test evidence.
- Preserve task-order effects, repeated probes, delayed retention, backward transfer, negative transfer and per-task regressions.
- Evaluate the usefulness of skills, not merely their presence or invocation frequency.
- Measure the ability to learn subsequent tasks separately from preservation of old-task performance.
- Keep claims bounded by task family, version, environment, tool dependencies, sample size and time horizon.
- Treat benchmark papers and preprints as design evidence, not proof of IThink implementation or universal learning laws.

**Relationship to Research 176:** Research 176 remains the broad source collection for AL-588. Research 227 is a focused supplement for cross-procedure assurance and evaluation integrity. It does not create a new learning method, metric service, benchmark runner or evaluator.
