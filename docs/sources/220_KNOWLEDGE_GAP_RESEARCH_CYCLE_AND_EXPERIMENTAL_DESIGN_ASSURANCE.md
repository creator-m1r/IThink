# Research 220 — Knowledge-Gap, Active Information Acquisition and Research-Cycle Assurance

**Scope:** scientific and engineering foundations for assessing the transition from an identified knowledge gap to a research question, information-acquisition method, experiment/observation, prediction comparison, model revision proposal and bounded closure.

**Architectural use:** AL-AR04-631 procedures AL631.44–51. This research informs an assurance protocol only. It does not authorize an autonomous experiment controller, source retriever, uncertainty estimator, learning engine or knowledge-promotion mechanism.

## 1. Active Data Selection and Information Seeking

**Source:** Thomas Parr, Karl Friston and Peter Zeidman (2024), *Active Data Selection and Information Seeking*, Algorithms 17(3), 118. https://doi.org/10.3390/a17030118

The paper discusses active sampling and optimal experimental design through expected information gain, emphasizing the selection of observations that are expected to change beliefs under a model of how data are generated. It connects data selection with neurobiological exploration and experimental design, and discusses computational and energy costs.

**AL-631 consequence:** the objective and generative assumptions behind an acquisition choice must be explicit. Information gain is conditional on a model and is not interchangeable with novelty, uncertainty, diversity or practical decision value.

**Limitations:** the paper surveys model-based selection principles; it does not establish a universal acquisition policy or guarantee that the assumed generative model is adequate.

## 2. A Simple Yet Powerful Hybrid Machine Learning Approach to Aid Decision-Making in Laboratory Experiments

**Source:** Bernardo Campos Diocaretz, Ágota Tűzesi and Andrei Herdean (2025), *A Simple Yet Powerful Hybrid Machine Learning Approach to Aid Decision-Making in Laboratory Experiments*, Machine Learning and Knowledge Extraction 7(3), 60. https://doi.org/10.3390/make7030060

The work combines global surface estimation, uncertainty modeling, expected improvement and clustering-based diversity to guide experiment selection under constrained sample budgets.

**AL-631 consequence:** experiment-selection criteria may combine complementary objectives, but their estimators, candidate space, model assumptions and resource budget must be recorded. Diversity and uncertainty can address different failure modes.

**Limitations:** the demonstrated hybrid is one methodological design, not a general guarantee of scientific validity or a reason to require probabilistic models for every domain.

## 3. Active Learning Applied to Automated Physical Systems Increases the Rate of Discovery

**Source:** Michael D. Shields et al. (2023), *Active learning applied to automated physical systems increases the rate of discovery*, Scientific Reports 13, 8402. https://doi.org/10.1038/s41598-023-35257-7

The study demonstrates active-learning-guided physical experiments in a wind-tunnel system and describes the need to coordinate experiment parameterization, actuation, measurement, data processing, learning functions and human oversight.

**AL-631 consequence:** a physical experiment cycle must distinguish design, authorization, actuation, measurement, processing and learning feedback. Planned experiments cannot be represented as executed observations; measurement and control provenance are essential.

**Limitations:** the result is tied to a particular physical apparatus and research domain. It does not imply that every cognitive system may safely or autonomously actuate equipment.

## 4. Automating the Practice of Science: Opportunities, Challenges, and Implications

**Source:** *Automating the practice of science: Opportunities, challenges, and implications* (2025), review article. https://pmc.ncbi.nlm.nih.gov/articles/PMC11804648/

The review discusses automated scientific design and the relationship between experimental design and active learning. It notes that methods may fail when assumptions are violated or models are misspecified, and that random or uniform sampling can outperform model-guided approaches in some settings. It also distinguishes navigation within a predefined experimental space from proposing entirely new manipulations.

**AL-631 consequence:** the assessment must test model adequacy, search-space boundaries, nuisance variables and baseline comparisons. A successful optimizer inside a declared search space does not establish that the search space itself is complete.

**Limitations:** the review surveys a diverse field; individual findings and design recommendations remain domain-dependent.

## 5. Modern Bayesian Experimental Design

**Source:** Tom Rainforth, Adam Foster, Desi R. Ivanova and Freddie Bickford Smith (2023), *Modern Bayesian Experimental Design*, Statistical Science; preprint arXiv:2302.14545. https://arxiv.org/abs/2302.14545

The review presents Bayesian experimental design as choosing experiments by information-theoretic criteria and discusses computational bottlenecks and methods for practical deployment.

**AL-631 consequence:** any claimed optimal design must identify its utility, prior/model assumptions, estimator, computational approximation and optimization boundary. Approximation error and compute cost are part of the assurance record.

**Limitations:** Bayesian optimality is conditional on the specified model, prior, utility and design space; it does not establish that those assumptions reflect the real system.

## 6. Reproducibility and Replicability in Science

**Source:** National Academies of Sciences, Engineering, and Medicine (2019), *Reproducibility and Replicability in Science*. https://doi.org/10.17226/25303

The report distinguishes reproducibility and replicability, discusses uncertainty and the sources of non-replicability, and recommends communicating uncertainties and describing methods, data decisions and analysis choices.

**AL-631 consequence:** raw/derived data lineage, exclusions, uncertainty, measurement limits, analysis decisions and replication conditions must remain visible. A failed replication is not automatically proof that the original claim is false; differences in context and method require examination.

**Limitations:** recommendations must be adapted to the research domain and the type of inquiry; some phenomena cannot be directly replicated.

## 7. When Does an AI Chemist Discover? From Closed-Loop Optimization to Out-of-Distribution Science

**Source:** *When Does an AI Chemist Discover? From Closed-Loop Optimization to Out-of-Distribution Science* (2026). https://www.mdpi.com/3042-6723/1/4/24

The article proposes a discovery-assessment framework that distinguishes documented evidence, partial documentation, unreported information and not-yet-assessed criteria. It emphasizes prior-knowledge baselines, explicit domain boundaries, prospective separation of candidate selection and observation, and attribution of human and machine contributions.

**AL-631 consequence:** claims of discovery or autonomy require evidence proportional to the claim. Candidate generation, experimental execution, independent confirmation and generalization must remain distinct. Missing documentation is not equivalent to a failed test.

**Limitations:** the proposed assessment framework is not a universal legal or scientific certification standard; its criteria require claim-specific interpretation.

## 8. Information-Based Objective Functions for Active Data Selection

**Source:** David J. C. MacKay (1992), *Information-Based Objective Functions for Active Data Selection*, Neural Computation 4(4), 590–604. https://doi.org/10.1162/neco.1992.4.4.590

MacKay develops information-based criteria for choosing data points in active learning, linking selection to expected reduction in uncertainty about model parameters.

**AL-631 consequence:** a candidate-selection record should state which uncertainty or model quantity is expected to change and under what model. Parameter uncertainty reduction is not automatically equivalent to improved real-world decisions or mechanistic understanding.

**Limitations:** the formulation is model- and objective-dependent and does not remove misspecification, calibration or data-quality problems.

## 9. Bayesian Experimental Design: A Review

**Source:** Kathryn Chaloner and Isabella Verdinelli (1995), *Bayesian Experimental Design: A Review*, Statistical Science 10(3), 273–304. https://doi.org/10.1214/ss/1177009939

The review organizes Bayesian experimental design around prior information, sampling models and utility functions, and discusses the relationship between design choices and inferential goals.

**AL-631 consequence:** the research-cycle assessment must inspect the alignment between the prior/model, likelihood or observation model, utility and actual experiment. A design cannot be judged optimal independently of its stated inferential objective.

**Limitations:** Bayesian design assumptions and utility choices remain contestable and may be difficult to specify in open-ended discovery problems.

## 10. A Survey of Active Learning Literature

**Source:** Burr Settles (2009), *Active Learning Literature Survey*, Computer Sciences Technical Report 1648, University of Wisconsin–Madison. https://minds.wisconsin.edu/handle/1793/60660

The survey classifies active-learning settings, query strategies, membership/query assumptions, evaluation and practical considerations.

**AL-631 consequence:** active acquisition methods have different assumptions about what can be queried, what labels or observations cost, and what feedback is available. The assessment must check whether the actual acquisition environment satisfies the chosen strategy's assumptions.

**Limitations:** the survey is an overview of active learning methods and predates many current approaches; it is not a current performance ranking.

## Synthesis for AL-631

The sources support a disciplined separation of:
- task-relative knowledge gaps from unassessed or inaccessible regions;
- research questions from preferred answers;
- acquisition objectives from their estimators;
- uncertainty, novelty, information gain, diversity, model change and decision value;
- planned experiments from authorized, executed and observed work;
- raw observations from derived data and analysis decisions;
- predictions fixed before observation from post-hoc criteria;
- consistency with a hypothesis from discrimination among alternatives;
- candidate model changes from independent confirmation and owner-authorized promotion;
- research-cycle closure from unresolved obligations and accepted knowledge.

No source supports a universal autonomous discovery engine or a single scalar measure of scientific progress. AL-631 therefore remains a read-only assurance layer over canonical AL-435, AL-588 and other owner records.
