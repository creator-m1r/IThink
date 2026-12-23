# Research 81 — Intervention Realization, Implementation Fidelity & Cross-Scale Causal Attribution

**Purpose:** scientific grounding for AL-AR04-382.  
**Status:** curated research dossier.  
**Scope warning:** implementation-fidelity evidence is often drawn from complex health and behavioral interventions. Its constructs and measurement tools must not be transferred unchanged to physical, computational or industrial systems.

## 1. Cross-scale causal consistency

### 1.1 Rubenstein et al. (2017)

Rubenstein, P. K., Weichwald, S., Bongers, S., Mooij, J. M., Janzing, D., Grosse-Wentrup, M., & Schölkopf, B. (2017). **Causal Consistency of Structural Equation Models.** UAI 2017. arXiv:1707.00819.  
- https://arxiv.org/abs/1707.00819
- https://proceedings.mlr.press/v72/rubenstein18a.html

Formalizes exact transformations between structural equation models at different resolutions. Causal predictions under interventions require well-specified mappings. This is the basis for consuming AL-216 correspondence as a versioned contract rather than assuming that similarly named macro/micro operations are equivalent.

**Limit:** formal consistency does not establish that a real actuator, operator or implementation actually performed the represented operation.

### 1.2 Eberhardt & Lee (2022)

Eberhardt, F. & Lee, L. L. (2022). **Causal Emergence: When Distortions in a Map Obscure the Territory.** *Philosophies*, 7(2), 30. DOI: 10.3390/philosophies7020030.  
- https://doi.org/10.3390/philosophies7020030

Critically analyzes macro-intervention ambiguity and non-commutativity of marginalization and abstraction. It reinforces preserving exact mapping and intervention semantics.

**Limit:** formal/philosophical analysis, not an operational execution-monitoring protocol.

## 2. Implementation fidelity, delivery and actual exposure

### 2.1 Carroll et al. (2007)

Carroll, C., Patterson, M., Wood, S., Booth, A., Rick, J., & Balain, S. (2007). **A conceptual framework for implementation fidelity.** *Implementation Science*, 2, 40. DOI: 10.1186/1748-5908-2-40.  
- https://doi.org/10.1186/1748-5908-2-40
- https://pmc.ncbi.nlm.nih.gov/articles/PMC2213686/

Defines implementation fidelity as the degree to which an intervention/program is delivered as intended. The framework distinguishes adherence to content, frequency, duration and coverage/dose, with moderators such as complexity, facilitation, delivery quality and participant responsiveness. This motivates AL-382's multidimensional fidelity vector and prohibition on collapsing fidelity into one unsupported score.

**Limit:** conceptual framework for intervention/program implementation; domains and measurement tools require adaptation and validation.

### 2.2 Strengthening causal inference from randomized trials of complex interventions (2022)

**Strengthening causal inference from randomised controlled trials of complex interventions.** *BMJ Global Health* (2022). DOI: 10.1136/bmjgh-2022-008597.  
- https://gh.bmj.com/content/7/6/e008597
- https://pmc.ncbi.nlm.nih.gov/articles/PMC9189821/

Discusses implementation fidelity, reach, delivery, receipt, dose and timing, and distinguishes intention-to-treat from per-protocol analysis. Assignment is not equivalent to participation or adherence. This supports separating assignment, offer, dispatch, delivery, exposure and adherence, and preserving estimand identity.

**Limit:** trial estimands and compliance analyses have domain-specific assumptions; AL-382 audits semantic continuity and estimates no effect.

### 2.3 NIHR/NCBI fidelity review (2016)

**Fidelity.** NIHR/NCBI Bookshelf chapter (2016).  
- https://www.ncbi.nlm.nih.gov/books/NBK385114/

Reviews fidelity as multidimensional and distinguishes study design, training, intervention delivery, recipient receipt and enactment; discusses adherence and competence as related but distinct.

**Limit:** these constructs are not interchangeable with engineering reliability or software execution conformance.

### 2.4 SPIRIT 2025

**SPIRIT 2025 explanation and elaboration: updated guideline for protocols of randomised trials.** (2025).  
- https://pmc.ncbi.nlm.nih.gov/articles/PMC12128891/

Distinguishes fidelity to the intervention/comparator protocol (implementation by providers as planned) from participant adherence (behavior corresponding to assigned intervention).

**Limit:** guideline is written for randomized trial protocols, not a universal control-system standard.

## 3. Treatment versions and causal consistency

### 3.1 Causal Inference Under Multiple Versions of Treatment (2013)

- https://pmc.ncbi.nlm.nih.gov/articles/PMC4219328/

Explains that potential-outcome notation for treatment (a) presupposes that distinct versions of the nominal treatment do not produce materially different outcomes, unless versions are explicitly modeled. Supports keeping materially different implementations separate absent an equivalence warrant.

**Limit:** no-multiple-versions is a causal assumption, not a fact guaranteed by assigning a common label.

### 3.2 VanderWeele (2015)

VanderWeele, T. J. (2015). *Explanation in Causal Inference: Methods for Mediation and Interaction.* Oxford University Press.  
- https://global.oup.com/academic/product/explanation-in-causal-inference-9780199325870

Background on mediation, interaction and causal interpretation. Relevant to distinguishing total effects, mediated pathways and post-treatment variables.

**Limit:** AL-382 does not perform mediation analysis or prescribe an identification strategy.

## 4. Context, interference and complex intervention pathways

### 4.1 CICI framework (2017)

Pfadenhauer et al. (2017). **Making sense of complexity in context and implementation: the Context and Implementation of Complex Interventions (CICI) framework.** *Implementation Science*, 12, 21. DOI: 10.1186/s13012-017-0552-5.  
- https://pmc.ncbi.nlm.nih.gov/articles/PMC5312531/

Shows that intervention, implementation and context interact; interventions may operate at macro, meso and micro levels and can be facilitated or compromised by other independent interventions. Supports recording context adaptation and co-interventions.

**Limit:** level labels are context-relative; AL-382 imposes no universal macro/meso/micro ontology.

### 4.2 Consistency and interference assumptions

Oxford APTS, **Causal assumptions**, section on consistency and no interference.  
- https://www.stats.ox.ac.uk/~evans/APTS/causassmp.html

Explains that treatment consistency includes assumptions about treatment versions and that no-interference assumptions can fail when one unit's treatment affects another unit's outcome.

**Limit:** assumptions must be justified for the actual unit, network and estimand; they are not automatically true.

## 5. Bounded engineering requirements

1. Preserve exact intervention identity/version across abstraction and implementation.
2. Distinguish planned, authorized, assigned, dispatched, delivered, executed and actually received operations.
3. Assess fidelity across content, dose, frequency, duration, coverage/reach, delivery quality, receipt/adherence and context.
4. Retain deviations, co-interventions, alternative versions, spillovers and collateral changes.
5. Preserve telemetry/outcome measurement validity and timing.
6. Keep assignment-based and received-treatment estimands distinct.
7. Do not interpret observed outcome as proof of execution or causal effect.
8. Do not translate clinical fidelity measures into physical/software metrics without domain-specific operational definitions and validation.

## 6. Explicit limitations

- Implementation fidelity is not a universal scalar; no single decomposition applies to every domain.
- High fidelity does not by itself prove causal efficacy.
- Low/unknown fidelity does not prove intervention ineffectiveness.
- Observed delivery does not prove recipient uptake or actual exposure.
- Treatment-version consistency and no-interference require context-specific justification.
- Exact cross-scale model consistency does not prove physical implementation.
- Temporal precedence and telemetry correlation do not establish causal attribution.
- AL-382 is an audit specification, not an execution system, experiment runner, safety authority or causal effect estimator.
