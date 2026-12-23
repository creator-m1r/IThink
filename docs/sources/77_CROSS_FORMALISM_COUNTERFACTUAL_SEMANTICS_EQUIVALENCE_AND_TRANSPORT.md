# Research 77 — Cross-Formalism Counterfactual Semantics, Equivalence & Transport

**Research ID:** 77  
**Related architecture:** AL-AR04-378  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

When can causal results produced under different formalisms be treated as equivalent, and what must remain distinct when translating structural causal model (SCM) counterfactuals, potential-outcome quantities, simulation outputs and cross-domain counterfactuals?

The central finding is that compatibility with the same observational evidence does not, by itself, establish equivalence of all counterfactual quantities. Equivalence must be defined at the level of the exact query and the exact relation being claimed.

## 2. Structural causal models and potential outcomes

De Lara, L. (2025). **A clarification on the links between potential outcomes and do-interventions.** *Journal of Causal Inference*, 13(1), 20240033.  
https://doi.org/10.1515/jci-2024-0033

The paper formally compares a structural causal model and a Rubin causal model compatible with the same observations. It distinguishes several equivalence notions, including almost-sure and distributional forms, and studies conditions under which counterfactual outcomes from do-interventions and potential outcomes must, may or need not coincide. The analysis shows that shared observational compatibility does not automatically force equality of counterfactual outcomes.

**Engineering transfer:** IThink must not silently translate SCM counterfactuals into potential outcomes or vice versa. A mapping must identify the exact query, model assumptions and equivalence level; where the required relation is not established, retain both results as model-conditional alternatives.

**Boundary:** the paper analyzes formal conditions and examples; it does not imply that every SCM/PO pair is non-equivalent or that one framework is universally preferable.

## 3. Counterfactual transportability is a distinct problem

Correa, J. D., Lee, S., & Bareinboim, E. (2022). **Counterfactual Transportability: A Formal Approach.** *Proceedings of the 39th International Conference on Machine Learning*, PMLR 162, 4370–4390.  
https://proceedings.mlr.press/v162/correa22a.html

The authors study transport of counterfactual quantities across heterogeneous domains using observational and interventional distributions. They give a graphical condition and an algorithm for the studied nonparametric setting. The work makes explicit that transporting counterfactual distributions is not merely the same task as transporting observational or interventional distributions.

**Engineering transfer:** an AL-213 effect-transport receipt cannot be used as proof that an individual or joint counterfactual is transportable. AL-378 requires a counterfactual-specific transport claim, target query, source/target data, graph assumptions and scope.

**Boundary:** the paper's guarantees are tied to its formal problem, graph and available distributions. They do not establish transportability when the required graphical conditions/data are absent.

## 4. Counterfactuals and causal models

Pearl, J. (2010). **Causal Inference.** *Proceedings of the 3rd Annual ACM/IEEE Symposium on Logic in Computer Science (LICS)*, 2010, 3–12.  
https://proceedings.mlr.press/v6/pearl10a.html

This work summarizes structural causal models and the separation between observational, interventional and counterfactual questions. The formalism makes assumptions about structural equations and exogenous variables explicit.

**Engineering transfer:** query type, intervention semantics and background assignment must accompany every counterfactual output. Observational association cannot be silently reinterpreted as an intervention effect or individual counterfactual.

**Boundary:** the framework provides formal semantics conditional on a specified model; it does not infer a uniquely correct causal model from arbitrary data.

## 5. Counterfactuals in causal models

Stanford Encyclopedia of Philosophy (archived 2025). **Causal Models.**  
https://plato.stanford.edu/archives/sum2025/entries/causal-models/

The overview describes structural counterfactuals, their dependence on structural equations and the distinction between counterfactual antecedents and factual background. It also situates counterfactuals within interventionist causal modeling.

**Engineering transfer:** preserve the factual background assignment and the exact variable intervention. Do not allow counterfactual branches to rewrite unrelated factual history unless a separately justified model operation requires it.

**Boundary:** an encyclopedia synthesis is conceptual background, not a software validation protocol.

## 6. Potential outcomes and unit-level quantities

Barocas, S., Hardt, M., & Narayanan, A. (2023). **Causal Inference: The Mixtape.**  
https://fairmlbook.org/causal.html

The chapter introduces potential outcomes as unobserved outcome variables indexed by treatment assignment and emphasizes the distinction between population-level estimands and unobserved unit-level potential outcomes.

**Engineering transfer:** an identified average treatment effect does not establish an individual treatment effect for a particular unit. Marginal outcome distributions under different treatments do not automatically supply their joint cross-world distribution.

**Boundary:** introductory exposition; exact identification results depend on the design and assumptions of the causal question.

## 7. Equivalence is query- and relation-specific

For AL-378, "equivalent" must never be an untyped Boolean. At minimum, the audit distinguishes:
- same query/estimand;
- observational distribution equivalence;
- specified interventional distribution equivalence;
- marginal counterfactual distribution equivalence;
- joint/cross-outcome counterfactual equivalence;
- unit-level counterfactual equivalence;
- trajectory equivalence;
- transported-query equivalence;
- macro/micro scale-mapping equivalence.

A result that establishes one relation cannot be promoted to another without a separate proof or owner-issued warrant.

## 8. Mapping to IThink owner boundaries

- AL-327: canonical causal questions, estimands, causal-model candidates, equivalence classes and identification governance.
- AL-272-38: causal graph/SCM reasoning, confounding and identifiability.
- AL-272-60: alternative-world and counterfactual scenario semantics.
- AL-214: parameterized-world simulation and intervention validation.
- AL-213: source-target causal effect transportability.
- AL-249: causal mechanism transfer.
- AL-216: multiscale causal emergence and intervention correspondence.
- AL-202: governing-equation discovery and model identifiability.
- AL-135: multilevel causal mechanisms.
- AL-144: causal model of internal computation and counterfactual provenance.
- AL-145/137/377: causal diagnosis, scientific evidence and discrepancy-linked causal warrant.
- AL-378: read-only audit of cross-owner semantic identity, equivalence strength and safe interpretation.

## 9. Scientific and engineering limitations

- Observationally compatible models can differ on counterfactual quantities.
- The relation between SCM and potential-outcome counterfactuals depends on formal assumptions; do not assert universal equivalence or universal incompatibility.
- Counterfactual transportability is not implied by ordinary effect transportability.
- A population-level estimand does not identify every unit's counterfactual.
- Separate marginal distributions do not identify their joint coupling.
- A simulation may be correct conditional on a model and still not be an observed fact.
- A numerical match on finite data does not prove semantic equivalence.
- A failed identification algorithm is bounded by the algorithm's formal assumptions and inputs; it is not proof that no additional evidence could help.
- A positive cross-formalism audit cannot establish universal causal truth.

## 10. Primary references

1. De Lara (2025): https://doi.org/10.1515/jci-2024-0033
2. Correa, Lee & Bareinboim (2022): https://proceedings.mlr.press/v162/correa22a.html
3. Pearl (2010): https://proceedings.mlr.press/v6/pearl10a.html
4. Stanford Encyclopedia of Philosophy (2025 archive): https://plato.stanford.edu/archives/sum2025/entries/causal-models/
5. Barocas, Hardt & Narayanan (2023): https://fairmlbook.org/causal.html

These sources motivate explicit query identity, formalism-specific assumptions, equivalence levels and counterfactual transport boundaries. They do not validate AL-378 as an integrated architecture.
