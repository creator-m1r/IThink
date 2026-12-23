# Research 86 — Temporal Credit Assignment, Causal Learning from Experience, Selective Outcomes & Performative Feedback

**Purpose:** scientific grounding for AL-AR04-387.  
**Status:** curated research dossier; sources support specific methods and limitations, not a universal cognitive architecture.

## 1. Temporal credit assignment in sequential choice

Daw, Niv & Dayan (2005/2011 literature review context), *The Neural Basis of Reinforcement Learning and Decision Making*.
- https://pmc.ncbi.nlm.nih.gov/articles/PMC3490621/

The review describes temporal credit assignment: rewards may arrive after several intervening actions, making it difficult to link the outcome to the correct choice. Eligibility traces are one computational account of maintaining traces of earlier states/actions until feedback arrives.

**AL-387 implication:** preserve full action trajectory, temporal order and uncertainty about which earlier action contributed. AL-387 audits attribution provenance; it does not calculate eligibility traces or update action values.

## 2. Temporal credit assignment survey

Pignatelli et al. (2024), *A Survey of Temporal Credit Assignment in Deep Reinforcement Learning*, Transactions on Machine Learning Research.
- https://mlanthology.org/tmlr/2024/pignatelli2024tmlr-survey/
- https://openreview.net/forum?id=bNtr6SLgZf

The survey characterizes credit assignment as learning the influence of actions on long-term outcomes under noisy, delayed and weakly informative feedback. It discusses delayed effects, dilution and lack of action influence, and stresses evaluation protocols for credit-assignment methods.

**AL-387 implication:** a single favorable trajectory cannot be treated as proof that the selected action caused the outcome. Delayed/noisy feedback and competing actions must remain explicit.

## 3. Human causal learning from intervention and continuous-time dynamics

Bramley, Mayrhofer, Gerstenberg & Lagnado, *Causal Learning from Interventions and Dynamics in Continuous Time*.
- https://cicl.stanford.edu/papers/bramley2017continuous.pdf

The work studies how people learn causal structure by intervening in dynamically unfolding systems. It highlights timing, variable delays, carryover and the possibility that earlier interventions remain influential when later events occur.

Bramley et al., *Intervening in Time*.
- https://cicl.stanford.edu/papers/bramley2019intervening.pdf

**AL-387 implication:** temporal event order, intervention time, delay distribution and concurrent influence are first-class fields. The temporal succession of an event after an action is not sufficient causal evidence.

## 4. Causal inference and target definition

*Methods in causal inference. Part 1: causal diagrams and confounding* (2024).
- https://pmc.ncbi.nlm.nih.gov/articles/PMC11588567/

The paper emphasizes defining a causal question and target population before drawing causal diagrams or estimating effects, and discusses confounding and unobserved counterfactual outcomes.

**AL-387 implication:** causal learning candidates must link to the canonical estimand, target and identification owner receipts. Descriptive observations remain distinct from causal effect claims.

## 5. Experience replay and non-local learning

*Experience replay is associated with efficient non-local learning* (Nature, 2021).
- https://pmc.ncbi.nlm.nih.gov/articles/PMC7610948/

The study reports an association between neural replay of non-local experience and efficient learning of action values in a human task. It offers evidence relevant to how outcomes can influence learning about temporally separated events.

**AL-387 implication:** replay is a plausible mechanism for revisiting prior episodes, but replaying the same episode does not create independent empirical observations. The audit preserves ancestry and independence groups.

## 6. Hindsight credit assignment

Harutyunyan et al., *Hindsight Credit Assignment* (NeurIPS).
- https://papers.neurips.cc/paper/9413-hindsight-credit-assignment.pdf

The paper studies assigning credit to past decisions using later-observed outcomes and formalizes a family of hindsight credit-assignment methods.

**AL-387 implication:** hindsight can be useful for retrospective analysis, but the original contemporaneous prediction, knowledge state and decision record must remain immutable. A hindsight explanation cannot be rewritten as what the agent knew at decision time.

## 7. Selective labels and missing outcomes

Kleinberg et al. (2017), *The Selective Labels Problem: Evaluating Algorithmic Predictions in the Presence of Unobservables*.
- https://pmc.ncbi.nlm.nih.gov/articles/PMC5958915/

The paper shows that outcomes can be observed only for cases selected by a decision-maker, creating a non-randomly observed evaluation sample.

**AL-387 implication:** outcomes absent because an action was not taken, a subject was not observed, follow-up failed or a decision selected the sample cannot be silently interpreted as negative outcomes or ignored cases.

## 8. Model-induced feedback and performative prediction

Shumailov et al., *Fairness Feedback Loops: Training on Synthetic Data Amplifies Bias*.
- https://openreview.net/pdf/4a5d56dc11f3e9fb1d3425cb78f30321333b6020.pdf

The paper studies model-induced distribution shifts in which model outputs affect subsequent training data and can amplify errors or disparities over generations.

**AL-387 implication:** when IThink's actions, recommendations or outputs alter the environment, labels, sample selection or data-generating process, that feedback must be declared. The system cannot treat its own influence as an independent external observation.

## 9. Interpretable causal reward redistribution

Zhang et al. (2023), *Interpretable Reward Redistribution in Reinforcement Learning: A Causal Approach*, NeurIPS 36.
- https://papers.neurips.cc/paper_files/paper/2023/hash/402e12102d6ec3ea3df40ce1b23d423a-Abstract-Conference.html
- DOI: 10.52202/075280-0887

The work proposes a causal generative perspective for redistributing delayed rewards across trajectories and presents theoretical and empirical results under its stated assumptions.

**AL-387 implication:** interpretable causal attribution is an active research direction. The existence of such methods does not justify AL-387 inventing an attribution score or treating reward redistribution as established causal truth.

## 10. Research synthesis and non-claims

The sources support the need to preserve:
- delayed outcome timing and multi-step action trajectories;
- multiple possible contributors and uncertain credit;
- causal question, target population and identification assumptions;
- missingness and selective observation;
- independent episode/source ancestry;
- original predictions and hindsight separation;
- model-induced changes in the future data distribution.

They do **not** establish that:
- temporal precedence proves causality;
- a reward signal is a factual truth label;
- a replayed trajectory is an independent sample;
- neural replay directly specifies a software architecture;
- one credit-assignment method solves all delayed consequences;
- a single successful episode warrants universal generalization;
- AL-387 can determine which knowledge should be admitted.

## 11. Open research questions

1. How should an experience representation encode delayed, distributed and interacting consequences without collapsing them into a single reward?
2. Which provenance structures best preserve shared ancestry across replay, summary, simulation and human annotation?
3. How can causal credit uncertainty be represented when multiple actions and environmental changes overlap?
4. How should the system detect that its own interventions changed the observation process or population?
5. What minimum independent replication is meaningful across domains with non-identical contexts?
6. How should candidate knowledge preserve both a useful local regularity and a prohibition against unsupported generalization?
