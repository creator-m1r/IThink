# Research 126 — Decision Making, Value Evaluation and Choice Intelligence

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-427.  
**Status:** research survey; architecture is proposed and has not been empirically validated.

## 1. NIST AI Risk Management Framework (AI RMF 1.0, 2023)
- Official publication: https://doi.org/10.6028/NIST.AI.100-1
- PDF: https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.100-1.pdf
- Playbook: https://airc.nist.gov/airmf-resources/airmf/1-sec-risk/
- Relevant material: contextual risk framing, trustworthiness trade-offs, governance, measurement, management, and human-AI configurations.
- **AL-427 implication:** the decision process must be context-sensitive; risks, benefits, impacts and trade-offs require transparent, justifiable treatment. Human oversight depends on decision context and consequence.
- **Limit:** NIST AI RMF is a voluntary risk-management framework, not a universal mathematical decision rule.

## 2. Olabanjo & Honenberger (2026)
**MCDA4AI: A framework for managing n>2 criteria problems in decisions about artificial intelligence.**
- Array, Article 100723, March 2026.
- DOI: https://doi.org/10.1016/j.array.2026.100723
- Publisher page: https://www.sciencedirect.com/science/article/pii/S2590005626000469
- Addresses complex decisions involving multiple desiderata such as accuracy, fairness, transparency, cost and environmental impact through multi-criteria decision analysis.
- **AL-427 implication:** criteria hierarchies, attribution, explicit preference models and transparent trade-offs are necessary when objectives exceed a simple pairwise comparison.
- **Limit:** a framework for AI-related decisions does not establish a universally correct value model for all IThink tasks.

## 3. Lempert (2019)
**Robust Decision Making.** In *Decision Making under Deep Uncertainty*, pp. 23–51.
- https://doi.org/10.1007/978-3-030-05252-2_2
- Uses exploratory modeling, scenarios and stress-testing to identify robust adaptive strategies across plausible futures rather than relying exclusively on a single forecast.
- **AL-427 implication:** under deep uncertainty, evaluate acceptability and robustness across scenarios; do not fabricate precise probabilities.
- **Limit:** robust strategies depend on the scenario set, objectives and decision context; no scenario set is guaranteed exhaustive.

## 4. Use and Misuse of MCDA to Support Decision Making Informed by Risk (2020)
- PubMed: https://pubmed.ncbi.nlm.nih.gov/33174246/
- Discusses multi-criteria decision analysis for risk-informed decisions, including the limits and pitfalls of simple linear additive models.
- **AL-427 implication:** additive scores require assumptions; risk criteria and dependencies may need non-linear or non-compensatory treatment.
- **Limit:** no single MCDA technique is appropriate for every decision context.

## 5. Modeling uncertainty in multi-criteria decision analysis (2012)
- https://www.sciencedirect.com/science/article/pii/S0377221712003591
- Reviews uncertainty formats in multi-criteria evaluation, including probabilities, decision weights and other preference/uncertainty representations.
- **AL-427 implication:** uncertainty should be typed and represented rather than collapsed into one unqualified score.
- **Limit:** method selection and elicitation remain domain-specific.

## 6. Research synthesis and design decisions

1. Decision-making is a structured comparison of alternatives and consequences in relation to objectives, not a direct mapping from a goal to one action.
2. Multiple criteria often conflict; their trade-offs depend on context and stakeholder values.
3. Linear additive scores can conceal dependence, double counting, non-compensable constraints and distributional harms.
4. Under deep uncertainty, scenario stress-testing and robust acceptability can be more defensible than a single expected-value forecast.
5. Risk, benefits, fairness, transparency, cost and reliability should not be assumed to collapse into a universal scalar.
6. Additional information has value only relative to the probability it changes a decision and the cost/delay of acquiring it.
7. A recommendation, an authorized decision and an executed action are distinct states.

## 7. Non-claims

- No claim that MCDA always produces an objectively optimal option.
- No claim that a weighted score represents universal human values or ethics.
- No claim that scenario analysis covers every possible future.
- No claim that estimated outcomes are observed outcomes.
- No claim that recommendation grants authorization.
- No claim that AL-427 is implemented or empirically validated.
