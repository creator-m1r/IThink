# Research 82 — Joint Intervention Strategies, Time-Varying Treatments, Interaction Scales & Interference

**Purpose:** scientific grounding for AL-AR04-383.  
**Status:** curated research dossier.  
**Transfer boundary:** sources mainly concern causal inference, epidemiology, psychology and complex interventions. They support semantic and methodological distinctions, not universal assumptions or direct transfer of clinical measurement tools to engineered systems.

## 1. Joint effects and longitudinal treatment strategies

### 1.1 Junker, Schoedel & Pargent (2025)

Junker, L., Schoedel, R., & Pargent, F. (2025). **Towards a Clearer Understanding of Causal Estimands: The Importance of Joint Effects in Longitudinal Designs With Time-Varying Treatments.** *Advances in Methods and Practices in Psychological Science*. First published online 10 December 2025. DOI: 10.1177/25152459251391174.
- https://doi.org/10.1177/25152459251391174
- https://journals.sagepub.com/doi/full/10.1177/25152459251391174

Clarifies total, direct and joint effects for longitudinal designs with time-varying treatments. Joint effects express consequences of repeated interventions or a strategy across time; a single aggregate effect may obscure the actual longitudinal intervention question. Supports AL-383's insistence on exact strategy identity, treatment history and estimand continuity.

**Limit:** the paper clarifies estimands and illustrates them; it does not make joint effects identifiable without design, data and assumptions.

### 1.2 Scoping review of causal methods for hypothetical interventions (2021)

**A scoping review of causal methods enabling predictions under hypothetical interventions.** (2021).
- https://pmc.ncbi.nlm.nih.gov/articles/PMC7860039/

Distinguishes multivariate treatments from interventions on several risk factors and notes that many methods assume independence between treatment options, while realistic settings may involve cross-effects and intervention-induced changes in other factors. Supports not assuming separability of joint intervention members.

**Limit:** a scoping review identifies methodological coverage and gaps; it does not establish a universally best joint-treatment estimator.

## 2. Interaction depends on scale and causal contrast

### 2.1 VanderWeele & Knol (2014)

VanderWeele, T. J., & Knol, M. J. (2014). **A Tutorial on Interaction.** *Epidemiologic Methods*, 3(1), 33–72. DOI: 10.1515/em-2013-0005.
- https://doi.org/10.1515/em-2013-0005
- https://www.degruyterbrill.com/document/doi/10.1515/em-2013-0005/html

Reviews additive and multiplicative interaction, effect modification, synergism, confounding and mechanistic forms. Supports recording the exact interaction scale and avoiding statements such as no interaction without naming the scale and contrast.

**Limit:** scale-specific interaction is not automatically a unique physical mechanism; epidemiologic effect measures are domain-specific.

### 2.2 Hernán & Robins (2024)

Hernán, M. A., & Robins, J. M. (2024). *Causal Inference: What If*, second edition materials.
- https://www.hsph.harvard.edu/miguel-hernan/causal-inference-book/

Chapter on interaction considers simultaneous interventions and treatment-effect heterogeneity. The potential-outcome contrast must specify the joint treatment conditions and assumptions.

**Limit:** formal examples do not eliminate confounding, positivity, consistency or measurement requirements in real data.

## 3. Time-varying treatment, confounding and feedback

### 3.1 Methods in causal inference, Part 2 (2024)

**Methods in causal inference. Part 2: Interaction, mediation, and time-varying treatments.** *Evolutionary Human Sciences* (2024).
- https://www.cambridge.org/core/journals/evolutionary-human-sciences/article/methods-in-causal-inference-part-2-interaction-mediation-and-timevarying-treatments/D7FD95D3ED64FE0FBBEC37AC6CEAFBC1
- https://pmc.ncbi.nlm.nih.gov/articles/PMC11588565/

Discusses interaction, mediation and longitudinal treatment processes. Causal interaction can depend on the selected scale; treatment variables can influence one another over time, requiring longitudinal information and stronger mediation assumptions where appropriate.

**Limit:** this is methodological exposition, not a general license to decompose any dynamic system into direct/indirect effects.

### 3.2 Methods in causal inference, Part 4: confounding in experiments (2024)

**Methods in causal inference. Part 4: confounding in experiments.** (2024).
- https://pmc.ncbi.nlm.nih.gov/articles/PMC11658928/

Discusses baseline and time-varying confounding, sequential treatment, adherence measurement and the risk of selecting only protocol-adherent participants. Supports preserving treatment/covariate history at each decision time and preventing post-treatment selection from silently changing the estimand.

**Limit:** analysis must be tied to the actual experimental design and target estimand.

## 4. Interference and spillover

### 4.1 Causal inference on human behaviour (2024)

**Causal inference on human behaviour.** *Nature Human Behaviour* (2024).
- https://doi.org/10.1038/s41562-024-01939-z

Explains that the no-interference assumption can fail when units interact, communicate or otherwise affect each other's outcomes. Potential outcomes may depend on both own treatment and other units' treatment/exposure. Supports explicit unit boundaries and exposure mappings.

**Limit:** network/spillover methods require domain-specific assumptions about interference structure and relevant exposure mappings.

### 4.2 Spatial causal inference review (2023)

**A Review of Spatial Causal Inference Methods for Environmental and Epidemiological Applications.** (2023).
- https://pmc.ncbi.nlm.nih.gov/articles/PMC10187770/

Reviews potential outcomes under interference and notes that ordinary individual-treatment estimands can be insufficient when other units' treatments affect a unit's outcome.

**Limit:** spatial and epidemiological exposure mappings are not automatically valid for engineered networks or arbitrary multi-agent systems.

## 5. Existing IThink owner boundaries

- AL-135: multilevel mechanism interactions, accumulation, delay, feedback and system trajectories.
- AL-211: additivity baselines, pairwise and higher-order interaction candidates, synergy/redundancy decomposition and reducibility.
- AL-212: feedback-loop topology, polarity, delays, loop interaction and dynamic validation.
- AL-214: counterfactual world branches, joint interventions, interaction terms, cumulative contrasts and alternative intervention order.
- AL-327: estimand definition, identification, effect modification, bundled/partial/stochastic interventions and causal assumptions.
- AL-382: member-level execution fidelity and realized exposure.

AL-383 contributes only a cross-owner identity, history and estimand continuity audit.

## 6. Engineering requirements

1. Pin joint strategy as a versioned multiset of intervention instances, not a list of labels.
2. Preserve simultaneous, overlapping, sequential, recurrent and adaptive temporal semantics.
3. Preserve partial order and unknown event ordering; never fabricate a total sequence.
4. Bind exact comparator, target units, outcomes, contrast, scale and horizon.
5. Keep assigned strategy separate from actual member-level exposure and bundle fidelity.
6. Preserve cumulative-exposure definition, units, time window, carryover and washout assumptions without inventing a universal formula.
7. Preserve time-indexed covariate/treatment history and treatment-confounder feedback.
8. Audit joint positivity, consistency, interference and treatment-version assumptions for the actual joint strategy.
9. Consume AL-211 interaction evidence with scale, model class, search scope and epistemic status intact.
10. Preserve model-based, simulated, assigned, executed, exposed and identified causal claims as distinct.
11. Never assume joint effects are sums of single-member effects.
12. Never infer absence of interaction from an untested pair or incomplete higher-order search.

## 7. Limitations

A joint strategy may be poorly supported even when each member is individually common. Joint effects may be partially identified or not identified. Interaction is scale- and contrast-dependent. Pairwise evidence cannot establish all higher-order properties. Repeated exposures may have carryover, decay, saturation, thresholds or path dependence. Dynamic treatment regimes require decision-time histories; hindsight data leakage invalidates their reconstruction. Interference requires explicit unit and exposure mapping. Clinical/behavioral definitions of adherence, dose and fidelity cannot be imported unchanged into physical/software systems. AL-383 does not estimate effects, detect interactions, calculate cumulative exposure or authorize interventions.
