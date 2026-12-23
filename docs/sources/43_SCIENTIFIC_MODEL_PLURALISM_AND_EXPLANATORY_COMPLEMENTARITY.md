# Research 43 — Scientific Model Pluralism, Explanatory Complementarity & Model Portfolio Coverage

**Research ID:** 43  
**Target:** AL-AR04-344 — Explanatory Model Portfolio Coverage & Complementarity Audit  
**Status:** RESEARCH_GROUNDED / ARCHITECTURE_MAPPING_REQUIRED  
**Transfer boundary:** findings motivate a model-portfolio audit; they do not prove that multiple models are always necessary or that a model portfolio is complete.

## 1. Research question

How can a reasoning system maintain a structured view of multiple models that address the same phenomenon without prematurely reducing them to one winner, while distinguishing complementary coverage from genuine competition, partial overlap, specialization, refinement, redundancy, and incompatibility?

## 2. Research sources and findings

### 2.1 Scientific pluralism and heterogeneous explanations

**Scientific Pluralism.** Stanford Encyclopedia of Philosophy. First published 2021; substantive revision 22 February 2026.  
https://plato.stanford.edu/entries/scientific-pluralism/

The entry documents coexistence of heterogeneous theories, models and explanations within and across disciplines. Models can differ in purpose, level, methods, assumptions and intended scope. It discusses vertical and horizontal pluralism, and the risk of treating a diversity of models as if one universal representation must subsume all others.

**Architecture transfer:** the model portfolio must represent distinct purposes and scopes explicitly. Coexistence is not automatically contradiction; difference is not automatically complementarity either. Classification must be scoped and justified.

**Limit:** philosophical pluralism does not establish that every candidate model is useful, valid or equally supported.

### 2.2 Model pluralism

**Veit, W. (2020).** *Model Pluralism*. Philosophy of the Social Sciences, 50(2), 91–114.  
DOI: https://doi.org/10.1177/0048393119894897  
https://philpapers.org/archive/VEIMP.pdf

The paper argues that analysis should target sets of models, their different functions, contexts and histories, rather than generalizing from a single model. It emphasizes that different models may serve different scientific goals.

**Architecture transfer:** portfolio coverage should be evaluated relative to a declared question/goal and model set, not by assuming one model must represent every aspect. Preserve model function, provenance, scope and version.

**Limit:** this is a philosophical thesis and does not provide a universal algorithm for choosing model sets.

### 2.3 Computationally represented mental models and local coherence

**Friedman, S., Forbus, K. & Sherin, B. (2018).** *Representing, Running, and Revising Mental Models: A Computational Model*. Cognitive Science, 42(4), 1110–1145.  
DOI: https://doi.org/10.1111/cogs.12574  
https://onlinelibrary.wiley.com/doi/full/10.1111/cogs.12574

The computational model represents knowledge as fragments that may be globally inconsistent while locally coherent explanations can be assembled for particular phenomena. Multiple explanations can coexist and be preferred differently; preferences may change with new information. The authors also note a reuse bias that can support coherence but may entrench assumptions.

**Architecture transfer:** preserve model-local assumptions and local coherence boundaries; do not require global consistency by deleting all conflicting fragments. Track reuse/dependency to avoid entrenchment and hidden circular reinforcement. This is an architectural analogy, not evidence that IThink reproduces human cognition.

**Limit:** the paper concerns a specific computational cognitive model and educational phenomena, not a general AGI architecture.

### 2.4 Argumentation-based explanation

**Borg, A. & Bex, F.** *A Basic Framework for Explanations in Argumentation*.  
https://www.uu.nl/sites/default/files/Borg_Bex-BasicFrameworkExplanations.pdf

The framework represents arguments and attack/defence relations, allowing explanations of why claims are accepted or not under specified argumentation semantics. It distinguishes global and local explanations and supports different explanation detail levels.

**Architecture transfer:** model-portfolio relations can be represented with explicit typed relations and evidence references, but AL-344 must not implement an argumentation engine or adjudicate acceptance. That remains with AL-272-59 and related owners.

**Limit:** argumentation semantics do not automatically describe every relation between scientific models.

### 2.5 Complementary perspectives and independent information

**Joint perceptual decision-making: a case study in explanatory pluralism (2014).** Frontiers in Psychology.  
https://www.frontiersin.org/journals/psychology/articles/10.3389/fpsyg.2014.00330/full

The paper discusses when multiple approaches should be treated as alternatives versus complementary perspectives. It emphasizes that adding another approach is most informative when it contributes distinct information, and it discusses conceptual analysis, statistical comparison and experimental manipulation as ways to compare approaches.

**Architecture transfer:** a complementarity claim requires an identified aspect/target coverage difference and evidence that the added model contributes non-duplicative information. Mere multiplicity or different terminology is insufficient.

**Limit:** the case study does not supply a universal threshold for independence or complementarity.

### 2.6 Integrative pluralism and unification tension

**Miłkowski, M. (2025).** *A Delicate Balancing Act: Integrative Pluralism and the Pursuit of Unified Theories*. Erkenntnis, 90, 905–924.  
DOI: https://doi.org/10.1007/s10699-024-09958-9  
https://link.springer.com/article/10.1007/s10699-024-09958-9

The paper examines tensions between integration and preserving partial, heterogeneous explanations. The pursuit of unity can conflict with preserving explanatory depth and local adequacy; the dynamics over time matter.

**Architecture transfer:** portfolio integration is not forced unification. The system should preserve partial models and record any proposed bridge/integration as a separate, versioned relation with its own assumptions and validation.

**Limit:** the article is philosophical analysis, not a benchmark for model portfolio systems.

## 3. Synthesis into engineering constraints

1. A model is always evaluated relative to a declared target phenomenon, question, purpose and scope.
2. Model differences must be typed before they are interpreted as contradiction or complementarity.
3. Two models can cover different aspects of the same phenomenon without competing.
4. Partial overlap is common: models may agree on one region and differ on another.
5. A specialized model may refine a broader model only within its narrower scope; refinement is not global replacement.
6. Model portfolios must preserve assumptions, idealizations, variables, scales, outputs, limitations and provenance.
7. Complementarity requires identifiable non-duplicative coverage, not simply two different model names.
8. Independence of models, sources, data and methods are separate dimensions.
9. Shared data or derivation lineage may make apparent multi-model support non-independent.
10. Global coherence must not erase locally coherent models or unresolved alternatives.
11. Integration requires explicit bridge assumptions and validation; it is not a silent merge.
12. A model-portfolio coverage audit is not model truth adjudication, evidence synthesis, hypothesis ranking or knowledge promotion.
13. Completeness can only be claimed relative to a declared question, aspect taxonomy, candidate universe and cutoff.
14. The system must permit INCOMPLETE, UNKNOWN and NOT_ASSESSED outcomes.
15. A portfolio map is a derived, versioned projection, not a second canonical model store.

## 4. Architecture mapping

| Finding | AL-344 mechanism | Validation |
|---|---|---|
| Model purpose/scope diversity | AL344.01–.06 | T256-001–012 |
| Aspect coverage and overlap | AL344.07–.12 | T256-013–024 |
| Relation classification | AL344.13–.20 | T256-025–048 |
| Dependency and independence | AL344.21–.25 | T256-049–060 |
| Integration boundary and audit verdict | AL344.26–.36 | T256-061–084 |

## 5. Existing-owner boundaries

- AL-193 owns causal model families, causal mechanisms, identification, discriminating predictions and causal evidence adjudication. AL-344 may consume its portfolio references and aspect coverage but does not redo causal analysis.
- AL-231 owns competing-hypothesis analysis and evidence matrix.
- AL-054 owns evidence synthesis, contradiction resolution, confidence calibration and knowledge-promotion gate.
- AL-272-59 owns cognitive conflict resolution, evidence arbitration, alternative explanation handling and coherence maintenance.
- AL-261 owns independent scientific claim assessment.
- AL-326 owns abstraction governance and applicability.
- AL-343 owns cross-level representation continuity.
- AL-344 only audits model-portfolio coverage and the typed relations among model references.

## 6. Open questions

- Which existing model owners expose stable aspect-coverage manifests?
- How should aspect taxonomies be versioned across domains?
- How can distinct information contribution be established when model outputs are qualitative?
- Which relation classifications can be inferred structurally, and which require owner attestation?
- How should model independence be represented separately from source/data independence?
- What minimum evidence is required to label two models complementary rather than merely different?
- How can portfolio completeness be bounded when the candidate model universe is open-ended?

## 7. References

1. Stanford Encyclopedia of Philosophy, Scientific Pluralism (2026 revision): https://plato.stanford.edu/entries/scientific-pluralism/
2. Veit (2020), Model Pluralism: https://doi.org/10.1177/0048393119894897
3. Friedman, Forbus & Sherin (2018): https://doi.org/10.1111/cogs.12574
4. Borg & Bex, A Basic Framework for Explanations in Argumentation: https://www.uu.nl/sites/default/files/Borg_Bex-BasicFrameworkExplanations.pdf
5. Joint perceptual decision-making (2014): https://doi.org/10.3389/fpsyg.2014.00330
6. Miłkowski (2025): https://doi.org/10.1007/s10699-024-09958-9
