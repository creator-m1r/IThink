# Research 79 — Feature-Level Mechanism Evidence, Method Quality & Mechanistic Claim Assessment

**Research ID:** 79  
**Related architecture:** AL-AR04-380  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

How should a scientific system evaluate whether evidence supports the individual features of a proposed mechanism and whether those feature-level warrants justify a general mechanistic claim? How should method quality, implementation quality, result stability, counteracting mechanisms and model assumptions be kept distinct?

## 2. Mechanisms as organized entities and activities

Machamer, P., Darden, L., & Craver, C. F. (2000). **Thinking about Mechanisms.** *Philosophy of Science*, 67(1), 1–25. DOI: 10.1086/392759.  
https://doi.org/10.1086/392759

The paper characterizes mechanisms through entities and activities organized so as to produce regular changes. Entities and activities are interdependent: entities have properties that enable activities, while activities specify what the entities do. Organization matters: components may need to be spatially arranged, temporally ordered, oriented and coordinated for the mechanism to produce its phenomenon.

**Engineering transfer:** a mechanism representation must not be reduced to a list of parts or a causal arrow diagram. A feature inventory must preserve component identity, properties, activities, organization, intermediate stages and boundary conditions. Evidence for the existence of an entity does not by itself establish the activity or organization that the mechanistic explanation requires.

**Boundary:** this is a philosophical and conceptual account grounded primarily in examples from molecular biology and neurobiology. It is not a universal ontology or a claim that every scientific explanation must be mechanistic.

## 3. Evaluating evidence of mechanisms: methods, implementation, stability

Parkkinen, V.-P., Wallmann, C., Wilde, M., et al. (2018). **Evaluating Evidence of Mechanisms in Medicine: Principles and Procedures.** SpringerBriefs in Philosophy. Chapter 6, *Evaluating Evidence of Mechanisms*. DOI: 10.1007/978-3-319-94610-8_6.  
https://www.ncbi.nlm.nih.gov/books/NBK543863/

The chapter starts from a clear formulation of the general mechanistic claim and specific mechanism hypotheses. A mechanistic study provides evidence for particular features of those hypotheses. The authors distinguish three assessment steps:
1. evaluate the methods used;
2. evaluate implementation of the methods;
3. evaluate stability of the results.

These assessments contribute to the quality of evidence for the general mechanistic claim. The chapter explicitly cautions that this is not a rigid algorithm: domain-specific expertise is required, and quality indicators may trade off. Evidence for a general claim may combine direct evidence of the broader effect with evidence for specific mechanism features.

**Engineering transfer:** IThink must preserve three distinct quality dimensions rather than collapse them into one confidence score. A method can be appropriate but implemented poorly; a method can be correctly implemented but lack sensitivity for the feature; a result can be stable under one measurement pipeline while remaining vulnerable to shared failure modes. Every feature claim needs its own evidence relation.

**Boundary:** the book concerns evaluating evidence of mechanisms in medicine. Its assessment structure is transferable as an assurance pattern, but clinical quality indicators and trade-offs must not be imposed as universal rubrics for engineering, physics, biology, cognition or social science.

## 4. Integrating mechanistic evidence and counteracting processes

Parkkinen et al. (2018). **How to Consider Evidence of Mechanisms: An Overview.** Chapter 7.  
https://www.ncbi.nlm.nih.gov/books/NBK543866/

The overview explains how evidence about specific mechanism features is integrated with evidence about the relevant correlation or causal effect. It asks which specific mechanisms are hypothesized, how well their features are confirmed, whether the mechanism can account for the full effect, and whether counteracting mechanisms are present. It distinguishes evidence that a mechanism exists from evidence that the mechanism is sufficient to explain the observed outcome.

The authors describe two broad routes for supporting a general mechanistic claim in the medical context: high-quality clinical evidence for a substantial association not explained by confounding/bias, or high-quality mechanistic studies confirming crucial component features. Evidence against crucial features can count against the hypothesized mechanism. The scope and assumptions remain domain-specific.

**Engineering transfer:** a system should not infer that a mechanism explains an entire effect merely because some components are present. It should inspect direction, timing, magnitude, counteracting pathways and missing feature evidence. The absence of one crucial feature can constrain or challenge a particular mechanism version without proving every alternative false.

**Boundary:** the chapter's efficacy framework is medical and should not be transformed into a universal numeric decision rule.

## 5. Gathering mechanistic evidence through explicit feature questions

Parkkinen et al. (2018). **Gathering Evidence of Mechanisms.** Chapter 5.  
https://link.springer.com/chapter/10.1007/978-3-319-94610-8_5

The chapter outlines a five-step strategy: identify specific mechanism hypotheses; formulate review questions for each; search for relevant evidence; refine the evidence set; present the evidence. It emphasizes that evidence gathering is difficult and that a structured approach helps avoid overlooking relevant evidence.

**Engineering transfer:** a mechanism should be decomposed into specific feature questions before evidence is mapped. Search/retrieval coverage, evidence relevance and feature-level interpretation are distinct. AL-380 does not conduct literature search; it audits the evidence and feature mappings supplied by canonical owners.

**Boundary:** the chapter's workflow is a practical review strategy, not an algorithm for discovering all mechanisms or proving completeness of all literature.

## 6. Experimental designs for identifying causal mechanisms

Imai, K., Tingley, D., & Yamamoto, T. (2013). **Experimental Designs for Identifying Causal Mechanisms.** *Journal of the Royal Statistical Society: Series A*, 176(1), 5–51. DOI: 10.1111/j.1467-985X.2012.01032.x.  
https://doi.org/10.1111/j.1467-985X.2012.01032.x

The authors discuss why experiments that identify average causal effects do not automatically reveal the process through which the effects arise. They analyze designs for identifying mediation quantities and state assumptions required by different designs, including cases with perfect or imperfect manipulation of intermediate variables.

**Engineering transfer:** randomized treatment assignment alone does not establish all mediator or mechanism claims. A proposed intermediate feature requires its own measurement/intervention semantics, identification assumptions and evidence. Statistical mediation labels must not automatically be promoted to mechanistic confirmation.

**Boundary:** the paper focuses on causal mediation estimands and social-science experimental designs. Its assumptions and estimands are not a universal mechanism-identification solution.

## 7. Field experiments and mechanism identification limits

Keuschnigg, M., & Wolbring, T. (2015). **The Use of Field Experiments to Study Mechanisms of Discrimination.**  
https://keuschnigg.org/wp-content/uploads/2017/10/discrimination-mechanisms.pdf

The paper reviews field-experimental approaches to identifying social mechanisms and argues that established experimental designs can identify differential treatment effects without necessarily identifying the underlying mechanisms. It discusses interventions that vary costs and information to examine causal pathways, while noting design-specific challenges.

**Engineering transfer:** a field intervention may establish an effect while leaving the mechanism underdetermined. To support a process claim, evidence must bear on the proposed intermediate operations and distinguish relevant alternatives.

**Boundary:** the paper's substantive domain is discrimination research; its conclusions are not a universal statement about all field experiments.

## 8. Mechanism evidence and method limitations

The NCBI chapter on evaluating mechanism evidence notes that mechanistic studies may use experimental manipulation, observation or simulation. Simulations can test whether a proposed organization is sufficient to generate a phenomenon, but model assumptions require empirical corroboration before simulation output is treated as evidence for real-world causal claims.

Source: Parkkinen et al. (2018), Chapter 6.  
https://www.ncbi.nlm.nih.gov/books/NBK543863/

**Engineering transfer:** distinguish:
- simulation shows that model structure can generate outcome;
- software correctly implements model equations;
- numerical solution is verified;
- model assumptions/features have empirical support;
- real-world mechanism is validated within a scope.

These are separate warrants and must not be collapsed.

## 9. Existing IThink research and architectural owners

- Research 19 / AL-248: causal active experiment design, hypothesis discrimination, intervention time series and value-of-information considerations.
- Research 20 / AL-249: causal mechanism transfer, invariance, domain shifts and target predictions.
- Research 45 / AL-346: practical identifiability, robust model discrimination and preservation of inquiry objectives.
- Research 26 / AL-327: causal discovery, identifiability, intervention and counterfactual semantics.
- AL-272-43: abductive hypothesis generation and alternative explanations.
- AL-272-44: scientific model construction, simulation and mechanism-based reasoning.
- AL-165: mechanism decomposition, autonomy and environmental invariance.
- AL-135: multilevel mechanism interactions and complex-system dynamics.
- AL-378: cross-formalism causal and counterfactual semantic equivalence.
- AL-379: replication diagnosticity and independent evidence accumulation.

AL-380 is not a second mechanism discovery, prediction, experiment-design, causal-model, simulation, transfer or evidence-synthesis system. Its narrow contribution is a read-only audit of feature-level evidence quality and the integrity of the general mechanism claim assembled from those features.

## 10. Engineering synthesis for IThink

1. A general mechanism claim must identify its specific mechanism hypotheses and crucial features.
2. Features must preserve entities, properties, activities, organization, intermediate states and boundary conditions.
3. Evidence must map to exact features, not only to a mechanism name or endpoint.
4. Method quality, implementation quality and result stability are separate.
5. Direct observation, proxy, inference, simulation and assumption remain typed.
6. A method must be capable of resolving the feature it is cited to support.
7. Invalid implementation is not negative evidence against the mechanism.
8. Simulation sufficiency does not validate the assumptions that generated the simulation.
9. Endpoint evidence does not substitute for intermediate mechanism evidence.
10. Counteracting processes and effect adequacy are part of a complete mechanism assessment.
11. Competing mechanisms remain unresolved when feature evidence cannot distinguish them.
12. A mechanism claim is bounded by the crucial features and conditions actually supported.
13. Expert judgment is recorded and scoped; it cannot overwrite canonical evidence or turn unknown into confirmed.

## 11. Primary references

1. Machamer, Darden & Craver (2000): https://doi.org/10.1086/392759
2. Parkkinen et al. (2018), Chapter 6: https://doi.org/10.1007/978-3-319-94610-8_6
3. Parkkinen et al. (2018), Chapter 7: https://www.ncbi.nlm.nih.gov/books/NBK543866/
4. Parkkinen et al. (2018), Chapter 5: https://link.springer.com/chapter/10.1007/978-3-319-94610-8_5
5. Imai, Tingley & Yamamoto (2013): https://doi.org/10.1111/j.1467-985X.2012.01032.x
6. Keuschnigg & Wolbring (2015): https://keuschnigg.org/wp-content/uploads/2017/10/discrimination-mechanisms.pdf

These sources motivate the engineering requirements. They do not validate AL-380 or establish a universal mechanism evidence grading scale.
