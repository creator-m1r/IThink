# Research 63 — Active Data Selection, Bayesian Experimental Design & Decision-Relevant Information

**Research ID:** 63  
**Related architecture:** AL-AR04-364  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

How can a cognitive system audit whether an information-acquisition choice is aligned with the actual question, uncertainty target and downstream decision—without confusing expected information gain, predictive improvement, decision value, novelty, source diversity or convenience?

This synthesis supports an audit layer. It does not establish one universally optimal curiosity or active-learning algorithm, nor demonstrate that biological brains explicitly compute these mathematical quantities.

## 2. Parr, Friston & Zeidman (2024) — Active Data Selection and Information Seeking

Thomas Parr, Karl Friston and Peter Zeidman. *Algorithms*, 17(3), 118 (2024). DOI: 10.3390/a17030118.  
https://doi.org/10.3390/a17030118

The paper connects Bayesian inference with active selection of observations and experimental design. Expected information gain is the anticipated change in beliefs under candidate data-selection strategies; the paper discusses biological exploration and active sampling.

**Transfer:** name the variable/model state about which information is expected; inspect the generative and measurement assumptions and relevance of selected data.

**Limit:** theoretical/computational frameworks and examples do not prove a universal neural implementation or that maximizing EIG is always correct.

## 3. Rainforth et al. (2024) — Modern Bayesian Experimental Design

Tom Rainforth, Adam Foster, Desi R. Ivanova and Freddie Bickford Smith. *Statistical Science*, 39(1), 100–114 (2024). DOI: 10.1214/23-STS915.  
https://doi.org/10.1214/23-STS915

This review surveys Bayesian optimal experimental design and recent computational methods, emphasizing practical computational challenges.

**Transfer:** preserve estimator, approximation, sampling method, computational budget and uncertainty of every expected-information estimate.

**Limit:** Bayesian experimental design is a family of methods; no one estimator fits every model, target or resource envelope.

## 4. MacKay (1992) — Information-Based Objective Functions for Active Data Selection

David J. C. MacKay. *Neural Computation*, 4, 590–604 (1992).  
https://doi.org/10.1162/neco.1992.4.4.590

MacKay discusses objective functions for selecting informative measurements in Bayesian learning and distinguishes different possible targets of information acquisition. Criteria depend on assumptions about the hypothesis/model space.

**Transfer:** record what the acquisition is intended to teach the system about. Parameter uncertainty and prediction uncertainty are not interchangeable; model-class dependence must be visible.

**Limit:** an incomplete or misspecified hypothesis space can yield internally coherent but misleading information rankings.

## 5. Bickford Smith et al. (2023) — Prediction-Oriented Bayesian Active Learning

Freddie Bickford Smith, Andreas Kirsch, Sebastian Farquhar, Yarin Gal, Adam Foster and Tom Rainforth. AISTATS 2023, PMLR 206.  
https://proceedings.mlr.press/v206/bickford-smith23a.html

The paper distinguishes information about model parameters from information that improves predictions on a target distribution. It introduces expected predictive information gain (EPIG) and explains why parameter-focused criteria can prioritize data irrelevant to downstream predictive performance.

**Transfer:** when predictive performance is the objective, inspect target-distribution alignment; parameter entropy reduction is not a substitute for predictive relevance.

**Limit:** task/model-dependent criterion; it does not replace decision-theoretic value for consequential choices.

## 6. Bayesian Optimal Experimental Design for Inferring Causal Structure

*Bayesian Analysis* (advance publication). DOI: 10.1214/22-BA1335.  
https://doi.org/10.1214/22-BA1335

The work studies selection of interventions to learn causal structure and discusses the computational burden of evaluating candidate experiments through posterior predictive outcomes and expected information gain.

**Transfer:** causal acquisition identifies which structural distinctions an intervention can resolve, preserves intervention assumptions and separates passive observational evidence from interventional evidence.

**Limit:** causal conclusions depend on assumptions about intervention semantics, confounding, model structure and the data-generating process.

## 7. Grass & Zilberstein (1997) — Value-Driven Information Gathering

Joshua Grass and Shlomo Zilberstein. AAAI Technical Report WS-97-06 (1997).  
https://cdn.aaai.org/Workshops/1997/WS-97-06/WS97-06-010.pdf

The paper describes decision-theoretic information gathering with an explicit decision model and computational/monetary acquisition costs. It evaluates marginal information value and stopping.

**Transfer:** evaluate information relative to the decision it may improve and the cost of acquisition. A high-information query may be poor if it cannot change the decision or expected utility.

**Limit:** the utility model must be supplied and justified for each application.

## 8. Active learning strategy review

*A Review and Experimental Analysis of Active Learning over Crowdsourced Data.* *Artificial Intelligence Review* (2022). DOI: 10.1007/s10462-021-10021-3.  
https://doi.org/10.1007/s10462-021-10021-3

The review describes uncertainty sampling, query-by-committee, error-reduction sampling and other strategies, each with different proxies and assumptions about label cost and usefulness.

**Transfer:** candidate-generation and ranking methods must be recorded. A familiar heuristic is not universally optimal; uncertainty sampling is not expected utility.

**Limit:** labeling/classification results do not automatically transfer to open-ended scientific inquiry or embodied action.

## 9. Synthesis: essential distinctions

1. EIG is conditional on a declared information target and measurement model.
2. EIG and EVI/VOI differ; uncertainty reduction need not improve a decision.
3. Parameter information can be irrelevant to target predictions.
4. Candidate universe is bounded by the generation process; optimality claims must be scoped.
5. Source count does not establish independent evidence.
6. New documents can derive from already counted sources.
7. Candidate omission and candidate rejection are different epistemic events.
8. Uncertainty sampling can prioritize irrelevant, unrepresentative or unobservable data.
9. A model can be internally coherent and misspecified.
10. Expected outcomes depend on noise, missingness and selection mechanisms.
11. Cost includes latency, compute, energy, human work, rights, storage and integration.
12. Risk/authority constraints are admissibility constraints, not mere score penalties.
13. Candidates may be incomparable under multi-objective criteria.
14. Approximation error and computational cost belong to estimator provenance.
15. A null result is informative only with sufficient sensitivity and protocol validity.
16. Repeated acquisition may be replication, quality control or waste; purpose must be explicit.
17. Dispatch-time conditions can invalidate plan-time feasibility.
18. Stopping requires a declared criterion, not merely lack of new candidates.

## 10. Engineering transfer to AL-364

AL-364 audits interfaces among AL-234 question identity/priority; AL-353 gap adequacy; AL-040 hypothesis discrimination/design; AL-096 active selection/safe exploration; AL-039 VOI/context acquisition; AL-272-63 scientific discovery/acquisition; AL-363 research/protocol continuity; AL-130 provenance and AL-131 epistemic audit.

It checks question/action alignment, target semantics, candidate manifest, source independence, model-class dependence, cost/risk/authority, actual-vs-planned acquisition and downstream relevance.

It does not generate questions or candidate actions, compute EIG/VOI, execute acquisitions, score evidence, revise beliefs or authorize actions.

## 11. Evidence boundary

The cited work supports distinctions among active data selection, Bayesian experimental design, parameter vs predictive information, decision value and computational/candidate-set limitations. AL-364 is an engineering audit proposal. It requires owner review, pinned schemas, fixtures and independent validation. No IThink runtime tests, experiments, benchmark runs or independent validation were performed.
