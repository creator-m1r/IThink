# Research 36 — Predictive Processing, World Models, Counterfactual Simulation & Model Validation

**Supports:** AL-AR04-448.  
**Evidence status:** selected research dossier for architecture design; not a systematic review, meta-analysis or independent reproduction.  
**Selection rule:** retain the distinction between empirical findings, theoretical proposals, benchmark methods and engineering designs. No source establishes that a single computational architecture is a complete model of human cognition.

## 1. Predictive processing and empirical status

### 1.1 Sprevak, Mark; Smith, Ryan (2023). “An Introduction to Predictive Processing Models of Perception and Decision-Making.” *Topics in Cognitive Science*.
- DOI: https://doi.org/10.1111/tops.12704
- Contribution: introduces predictive processing, predictive coding and active inference as related but distinguishable frameworks.
- Architectural implication: prediction can be integrated with perception and decision-making, but model claims must state which predictive mechanism is actually specified.
- Limitation: an introductory/theoretical synthesis; it does not establish predictive processing as a settled, universal brain theory.
- Source: https://pubmed.ncbi.nlm.nih.gov/37899002/

### 1.2 Hodson, Rowan; Mehta, Marishka; Smith, Ryan (2024). “The empirical status of predictive coding and active inference.” *Neuroscience & Biobehavioral Reviews*, 157, 105473.
- DOI: https://doi.org/10.1016/j.neubiorev.2023.105473
- Contribution: reviews empirical evidence for predictive coding and active inference; reports modest support for predictive coding and notes that further empirical validation is needed for active inference's explanatory scope.
- Architectural implication: use predictive-model ideas as design hypotheses and evaluate them independently; do not present them as settled biological fact.
- Limitation: conclusions are tied to the reviewed operationalizations and evidence available at publication.
- Source: https://www.sciencedirect.com/science/article/pii/S0149763423004426

## 2. Counterfactual simulation and causal cognition

### 2.1 Gerstenberg, Tobias (2024). “Counterfactual simulation in causal cognition.” *Trends in Cognitive Sciences*, 28(10), 924–936.
- DOI: https://doi.org/10.1016/j.tics.2024.04.012
- Contribution: review proposes that counterfactual causal judgments depend on generative mental models, interventions on those models and simulation of consequences.
- Architectural implication: counterfactual reasoning requires explicit reference models, intervention semantics and consequence simulation; a changed narrative alone is not a counterfactual model.
- Limitation: a review of human causal cognition, not validation of a general-purpose machine simulator.
- Sources: https://pubmed.ncbi.nlm.nih.gov/38777661/ ; https://www.sciencedirect.com/science/article/abs/pii/S1364661324001074

### 2.2 Dohrn, Daniel (2023). “Modals model models: scientific modeling and counterfactual reasoning.” *Synthese*, 201, article 161.
- DOI: https://doi.org/10.1007/s11229-023-04135-0
- Contribution: analyzes scientific modeling through counterfactual suppositions and reasoning within model scenarios, followed by inference back to target phenomena.
- Architectural implication: preserve the distinction between truths inside a model scenario and conclusions warranted about the real target system.
- Limitation: philosophical analysis; it does not prescribe a computational implementation.
- Source: https://link.springer.com/article/10.1007/s11229-023-04135-0

## 3. Predictive world models from observations

### 3.1 “Open-Vocabulary Predictive World Models from Sensor Observations” (2024).
- Source: https://pmc.ncbi.nlm.nih.gov/articles/PMC11281213/
- Contribution: proposes a predictive world-modeling framework that learns from sensor observations and evaluates generated environment predictions in the CARLA simulator.
- Architectural implication: model construction must account for partial observations, sensor-derived evidence, compositional semantics and evaluation against held-out environment data.
- Limitation: a particular machine-learning architecture and simulator evaluation; it does not establish general reasoning, causal understanding or human-equivalent world knowledge.

### 3.2 Vafa, Keyon; Chen, Justin Y.; Rambachan, Ashesh; Kleinberg, Jon; Mullainathan, Sendhil (2024). “Evaluating the World Model Implicit in a Generative Model.” NeurIPS 2024.
- URL: https://arxiv.org/abs/2406.03689
- Contribution: proposes formal tests for recovery of finite-state world structure and finds that models can appear successful on existing diagnostics while exhibiting incoherent internal world models that fail on related tasks.
- Architectural implication: evaluate multi-step structural coherence and transfer to subtly changed tasks, not only isolated answer accuracy.
- Limitation: formalized evaluation in selected deterministic finite-state settings; generalization to arbitrary domains requires further work.
- Conference paper: https://sendhil.org/wp-content/uploads/2025/07/NeurIPS-2024-evaluating-the-world-model-implicit-in-a-generative-model-Paper-Conference.pdf

## 4. Hierarchical and counterfactual processing

### 4.1 Ramadan, Mahdi; Tang, Cheng; Watters, Nicholas; Jazayeri, Mehrdad et al. (2025). “Computational basis of hierarchical and counterfactual information processing.” *Nature Human Behaviour*, 9, 1913–1927.
- DOI: https://doi.org/10.1038/s41562-025-02232-3
- Contribution: experimental and computational study identifies constraints affecting hierarchical and counterfactual strategies, including limited parallel processing and working-memory noise.
- Architectural implication: counterfactual simulation needs bounded search, hierarchical decomposition and explicit fidelity/resource constraints; AL-440 and AL-434 remain separate owners of working-memory and resource limits.
- Limitation: findings are bounded by the studied tasks and human participants.
- Source: https://www.nature.com/articles/s41562-025-02232-3

## 5. Synthesis for AL-448

The selected literature motivates the following commitments:
1. Represent model state, transition dynamics and observation/measurement processes separately.
2. Declare the target, model purpose, scope, assumptions and applicability envelope.
3. Distinguish observations, predictions, simulations, assumptions and counterfactuals in storage, interfaces and explanations.
4. Use counterfactual scenarios only with explicit reference conditions and intervention semantics.
5. Test structural coherence across sequences and related tasks; one-step predictive accuracy is insufficient.
6. Preserve uncertainty by source and type; avoid false precision.
7. Compare predictions with aligned observations and diagnose residuals without premature model rewriting.
8. Evaluate model adequacy relative to its intended purpose; predictive, causal, explanatory and planning adequacy are distinct.
9. Bound simulation depth and counterfactual branching by consequence, uncertainty and resource cost.
10. Route canonical model changes through AL-423, AL-443, AL-421 and AL-413; preserve existing owner boundaries.

## 6. Evidence limits

This dossier is a curated design input, not a systematic literature search, formal evidence grading, meta-analysis or independent reproduction. Predictive-processing frameworks have uneven empirical support. Counterfactual simulation studies concern specific human judgment tasks. Predictive world-model papers test bounded machine-learning systems and environments. Benchmark performance does not by itself establish coherent internal models, causal understanding or general intelligence. AL-448 remains a proposed architecture until implemented and independently tested.
