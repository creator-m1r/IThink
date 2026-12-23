# Research 229 — Causal Explanation Evaluation, Mechanism Alignment and Faithfulness of Natural-Language Accounts

**Scope:** scientific and causal explanation evaluation; alignment between explanatory clauses and canonical causal models/evidence; faithfulness of natural-language accounts; contrastive explanation; mechanism meaning; audience suitability; and the limitations of explanation-quality metrics.

**Architectural use:** AL-AR04-637. This research dossier supports a read-only assurance contract. It does not prescribe a new causal model, explanation generator, evaluator service or canonical score.

**Evidence discipline:** normative guidance, conceptual reviews, empirical benchmarks and model-internal probes are distinguished. A metric or benchmark result is not proof of general explanation faithfulness or of the truth of a represented-world causal claim.

## 1. Four Principles of Explainable Artificial Intelligence

**Source:** P. Jonathon Phillips, Carina A. Hahn, Peter C. Fontana, Amy N. Yates, Kristen Greene, David A. Broniatowski and Mark A. Przybocki (2021), NISTIR 8312. https://doi.org/10.6028/NIST.IR.8312

NIST formulates four principles: explanation, meaningfulness to the intended consumer, explanation accuracy (the explanation reflects the process/reason for the output), and knowledge limits (operation within designed conditions and sufficient confidence). It emphasizes that different audiences require different kinds of explanation and that purpose and style matter.

**AL-637 consequence:** explanation accuracy and audience meaningfulness are separate requirements. Adaptation for a user cannot silently change what the system actually did or what the evidence establishes. Knowledge limits and operating conditions must remain visible.

**Limitations:** NISTIR 8312 is a principles report, not a standardized metric or proof procedure. It does not establish that any particular explanation is faithful.

## 2. Towards Faithful Natural Language Explanations: A Study Using Activation Patching in Large Language Models

**Source:** Wei Jie Yeo, Ranjan Satapathy and Erik Cambria (2025), EMNLP 2025, pp. 10425–10447. https://doi.org/10.18653/v1/2025.emnlp-main.529 ; https://aclanthology.org/2025.emnlp-main.529/

The paper investigates faithfulness of natural-language explanations using activation patching and causal mediation. It argues that plausible generated explanations should not be accepted at face value and proposes comparing causal attributions in explanations with causal contributions to model outputs. The paper also discusses risks in perturbation-based tests, including out-of-distribution perturbations.

**AL-637 consequence:** a verbal rationale must be distinguished from evidence about the actual computation. Where process-faithfulness is claimed, it requires captured execution/internal evidence and an evaluation method appropriate to the model and input distribution.

**Limitations:** the reported experiments cover particular models and tasks. Activation patching is not a universal oracle for all cognitive or scientific explanations and does not establish that the model's represented-world causal theory is true.

## 3. A Causal Lens for Evaluating Faithfulness Metrics

**Source:** Kerem Zaman and Shashank Srivastava (2025), EMNLP 2025, pp. 29425–29449. https://doi.org/10.18653/v1/2025.emnlp-main.1496 ; https://aclanthology.org/2025.emnlp-main.1496/

The paper proposes Causal Diagnosticity, a testbed for comparing faithfulness metrics using model-edited faithful/unfaithful explanation pairs. It reports that diagnostic performance varies by task and model, and that continuous metrics may be more diagnostic than binary metrics while remaining sensitive to noise and model choice.

**AL-637 consequence:** explanation metrics require task- and model-specific validation, negative controls and known-faithful/known-unfaithful cases. No single score should be assumed universally valid or used to collapse all assurance dimensions.

**Limitations:** the benchmark covers selected tasks and model-editing procedures. Diagnosticity on a benchmark is not proof of general explanation correctness, scientific causal validity or user understanding.

## 4. The Probabilities Also Matter: A More Faithful Metric for Faithfulness of Free-Text Explanations in Large Language Models

**Source:** Noah Y. Siegel, Oana-Maria Camburu, Nicolas Heess and Maria Perez-Ortiz (2024), ACL 2024. https://deepmind.google/research/publications/78755/

The authors introduce the Correlational Counterfactual Test (CCT), comparing explanation factors with changes in the model's predicted label distribution under counterfactual input edits rather than considering only binary label changes. Experiments on selected Llama-2 models and NLP tasks found task-dependent associations between impactful factors and explanation mentions.

**AL-637 consequence:** faithfulness assessments should not equate a binary output flip with the full effect of a factor; distributional changes, perturbation validity and task context may matter.

**Limitations:** CCT is a proposed metric tested on particular prompted models and tasks. Correlational alignment does not expose every internal causal mechanism or validate external-world causal claims.

## 5. How do people evaluate causal explanations? A review of theoretical frameworks and computational prospects

**Source:** Yuki Tsukamura, Asaya Shimojo and Kazuhiro Ueda (2026), *Cognitive Studies: Bulletin of the Japanese Cognitive Science Society*, 33(3), 625–644. https://doi.org/10.11225/cs.2026.027

This review organizes causal-explanation evaluation using Marr's three-level framework and compares Inference to the Best Explanation, Bayesian approaches, psychological explanatory virtues and LLM-based evaluation. It highlights a mismatch between normative evaluation and the strategies used by humans and computational systems, including confusion between absolute and relative evaluation.

**AL-637 consequence:** an explanation's plausibility or human preference cannot be used as a substitute for its evidential validity. Evaluation must state whether it assesses normative adequacy, human judgment, computational behavior or audience comprehension.

**Limitations:** the review describes a field with unresolved theoretical differences. It does not provide a universal causal-explanation metric or a settled model of human/LLM evaluation.

## 6. Causation in neuroscience: keeping mechanism meaningful

**Source:** Lauren N. Ross and Dani S. Bassett (2024), *Nature Reviews Neuroscience*, 25, 81–90. https://doi.org/10.1038/s41583-023-00778-7

The review discusses differing uses of "mechanism" in neuroscience and philosophy of science, distinguishing narrower and broader notions and warning that unclarified mechanism language can obscure what a causal explanation is claiming.

**AL-637 consequence:** an explanation must declare what kind of mechanism it invokes and preserve the entities, activities, organization, interactions and system boundary required by that meaning. A mechanism label alone is not evidence.

**Limitations:** the article focuses on neuroscience and conceptual analysis. Its distinctions are useful beyond that field but should not be mistaken for a universal ontology of mechanisms.

## 7. Forms of explanation and understanding for neuroscience and artificial intelligence

**Source:** Review article in *Journal of Neurophysiology* (2022). https://doi.org/10.1152/jn.00195.2021

The article discusses several forms of scientific explanation relevant to computational neuroscience, including causal, functional and minimal-model explanations. It describes mechanistic explanation in terms of physical entities, activities and organization that produce or realize a phenomenon.

**AL-637 consequence:** explanatory forms must not be conflated. A functional account, a minimal model and a mechanistic causal account can answer different questions and support different inferences.

**Limitations:** this is a conceptual review, not an operational test of a particular AI system. The choice of explanatory form remains dependent on the question and scientific domain.

## 8. Contrastive explanation: a structural-model approach

**Source:** Tim Miller (2021), *The Knowledge Engineering Review*, 36, e14. https://doi.org/10.1017/S0269888921000102

The paper develops contrastive explanations using structural causal models. It formalizes the idea that why-questions often ask why one fact occurred rather than a contrast case, and discusses how structural causal models can represent such contrasts for classification and planning.

**AL-637 consequence:** a contrastive explanation needs an explicit contrast class and a structural basis for comparing the factual and alternative cases. An answer must not invent a baseline or treat a contrastive hypothetical as observed history.

**Limitations:** the framework is a specific account of contrastive explanation. It does not establish that every natural-language why-question is contrastive or that a structural model is identified from available data.

## 9. Causality in Thought

**Source:** Steven A. Sloman and David Lagnado (2015), *Annual Review of Psychology*, 66, 223–247. https://doi.org/10.1146/annurev-psych-010814-015135

The review surveys causal reasoning in judgment, decision-making and attribution. It discusses the role of mechanisms, narratives and mental simulation, while noting that causal Bayesian networks provide a productive normative framework but are incomplete as a full account of human causal thought.

**AL-637 consequence:** explanations can combine causal structure, mechanism descriptions and temporal simulations, but each contribution needs its own epistemic label. Narrative coherence does not by itself establish the underlying mechanism.

**Limitations:** the review concerns human cognition and theoretical frameworks. It does not demonstrate that a computational system with similar representations has human-like understanding.

## 10. Not so simple! Causal mechanisms increase preference for complex explanations

**Source:** Jeffrey C. Zemla, Steven A. Sloman, Christos Bechlivanidis and David A. Lagnado (2023), *Cognition*, 239, 105551. https://doi.org/10.1016/j.cognition.2023.105551

Across five experiments, the authors report that the presence of causal mechanisms changes how people evaluate explanations and can increase preference for more complex explanations that contain more mechanistic information.

**AL-637 consequence:** simplicity and explanatory completeness are not interchangeable. An explanation should not remove material mechanism steps merely to become shorter or more persuasive; any abstraction must disclose what it omits and preserve the claim's validity conditions.

**Limitations:** the experiments concern human preferences in defined tasks. Preference for a complex mechanistic explanation is not proof that the explanation is true, complete or appropriately scoped.

## Synthesis for AL-637

The literature supports a multidimensional, owner-grounded assurance contract:

- **Question fit:** an explanation must answer the actual explanandum and declared contrast, not an easier adjacent question.
- **Claim fidelity:** every causal clause must align with the canonical causal claim, mechanism and evidence revision.
- **Design transparency:** identification assumptions and limitations constrain causal wording.
- **Plurality and falsification:** alternatives, dependent evidence, null results and non-identifiability must survive explanation.
- **Intervention semantics:** observed action, authorization, execution, simulation and counterfactual remain distinct.
- **Uncertainty and applicability:** calibration and domain limits cannot be erased by natural-language rendering.
- **Audience adaptation:** readability and translation must preserve evidential force, direction, modality and scope.
- **Process faithfulness:** a plausible explanation is not an execution trace; claims about internal computation require actual instrumentation.
- **Metric humility:** no single faithfulness score or human preference judgment certifies all explanation dimensions.

**Relationship to existing research:** Research 229 complements Research 120 (causal discovery and mechanism induction), Research 138 (predictive world modeling), Research 152 (unified causal discovery), Research 201 (claim-centric provenance/explanation) and Research 207 (accountability). AL-637 uses these sources to assess the fidelity of causal explanations across canonical owners, without adding a causal reasoner or explanation generator.
