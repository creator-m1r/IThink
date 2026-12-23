# Research 103 — Explanatory sufficiency, completeness, depth and reconstructibility

**Purpose:** research basis for AL-AR04-515.  
**Evidence status:** literature synthesis only. These publications motivate distinctions and evaluation dimensions; they do not validate the IThink architecture or its implementation.

## 1. Craver & Kaplan (2020) — Are More Details Better? On the Norms of Completeness for Mechanistic Explanations

*The British Journal for the Philosophy of Science*, 71(1), 287–319. DOI: https://doi.org/10.1093/bjps/axy015  
Publisher page: https://academic.oup.com/bjps/article-abstract/71/1/287/4816342

The paper challenges the view that a mechanistic explanation is complete only when it describes every detail of a mechanism. It develops norms of completeness compatible with scientific abstraction and asks when details matter to the explanatory target. This directly motivates AL-515's obligation-based stopping rule: completeness is relative to the explanandum and explanatory norms, not an instruction to include every possible lower-level fact. It also cautions that omitting detail needs a principled rationale rather than an arbitrary brevity preference.

## 2. Baetu (2022) — The Completeness of Mechanistic Explanations

*Philosophy of Science*. https://www.cambridge.org/core/journals/philosophy-of-science/article/abs/completeness-of-mechanistic-explanations/DF2B149BEA7AEFA64A03CEAB2D523D5C

Baetu discusses methodological evaluation of mechanistic explanations and the problem of demonstrating mechanistic completeness. The paper argues that parameter-sufficiency inferences from mathematical model simulations can help determine whether a mechanism capable of producing a phenomenon can be constructed from the described components, activities, organization and properties. AL-515 uses this as one possible owner-mediated test for mechanistic continuity; it does not treat simulation as proof that the proposed mechanism is actual or uniquely identified.

## 3. Stanford Encyclopedia of Philosophy — Causal Approaches to Scientific Explanation

https://plato.stanford.edu/entries/causal-explanation-science/

The entry surveys causal approaches to explanation and discusses explanatory depth. It notes that causal explanations assemble information relevant to an explanandum, and that depth can involve lower-level realizing details. It also discusses the challenge of specifying a completeness norm that permits legitimate abstraction without requiring an endless descent into finer detail. AL-515 therefore keeps explanation depth, relevance, scope and completeness as separate declared dimensions and requires a task-specific stopping point.

## 4. Stanford Encyclopedia of Philosophy — Mechanisms in Science

https://plato.stanford.edu/entries/science-mechanisms/

The entry distinguishes how-possibly models from how-actually-enough mechanistic accounts. A possible arrangement of entities and activities may be a useful hypothesis without establishing that those entities and activities actually produce the phenomenon. It also discusses context-dependent standards of model correctness and idealization. AL-515 requires the epistemic status of a mechanism to remain explicit and prohibits fluent narration from promoting a plausible mechanism to an established one.

## 5. van Dongen et al. (2025) — Productive Explanation: A Framework for Evaluating Explanations in Psychological Science

*Psychological Review*, 132(2), 311–329. DOI: https://doi.org/10.1037/rev0000479  
PubMed: https://pubmed.ncbi.nlm.nih.gov/39023936/

The authors propose evaluating a theory by formalizing it, representing the phenomenon as a statistical pattern and testing whether the formal model produces that pattern. They identify precision, robustness and empirical relevance as criteria for explanation quality. AL-515 incorporates the general lesson that an explanation should connect claims and models to the phenomenon it purports to explain, while preserving the distinction between statistical pattern reproduction and causal/mechanistic identification.

## 6. Korman & Khemlani (2020) — Explanatory Completeness

*Acta Psychologica*, 209, 103139. DOI: https://doi.org/10.1016/j.actpsy.2020.103139  
Publisher page: https://www.sciencedirect.com/science/article/pii/S0001691819303531

This research examines how people judge whether explanations are complete. Its reported account connects completeness judgments with mental simulation of possibilities and the reconciliation of multiple explanatory models. AL-515 uses this as motivation to test whether an explanation leaves unresolved alternative models or incompatible possibilities. It does not assume that one coherent narrative proves that the underlying phenomenon has only one explanation.

## 7. Explanatory norms and interdisciplinary research (2024)

*Synthese*. https://link.springer.com/article/10.1007/s11229-024-04900-9

The article discusses explanatory norms as domain-specific expectations about what makes an answer to a why-question adequate. It describes dimensions of explanatory power including precision, factual accuracy, integration and sensitivity to background conditions. AL-515 therefore requires the explanation contract to declare domain norms and intended use rather than applying one universal quality score across engineering, biology, mathematics, history and normative reasoning.

## 8. Human-centered evaluation of explainable AI applications: a systematic review (2024)

*Frontiers in Artificial Intelligence*. https://www.frontiersin.org/journals/artificial-intelligence/articles/10.3389/frai.2024.1456486/full

The review distinguishes computational properties such as fidelity and consistency from human-centered properties such as perceived usefulness, satisfaction and contextual fit. It discusses correctness, completeness, compactness, coherence, confidence and user experience as distinct considerations. AL-515 separates factual soundness and source fidelity from communicative adequacy and user satisfaction; one cannot substitute for the other.

## 9. IEEE Std 2894-2024 — IEEE Guide for an Architectural Framework for Explainable Artificial Intelligence

https://standards.ieee.org/ieee/2894/10783/

The guide includes explanation properties such as comprehensiveness and representativeness and discusses explanation architecture. AL-515 uses the general need for explicit explanation quality dimensions and traceability. It does not claim IEEE 2894 conformance; a future conformance assessment would require authoritative standard text, clause-by-clause mapping and implementation evidence.

## 10. Guo, Ustun & Hullman — Explanations are a Means to an End: Decision Theoretic Explanation Evaluation

Author manuscript: https://ziyangguo.com/assets/pdf/explanation_definitions.pdf

This work frames explanations as information signals whose value depends on the decisions they enable, and distinguishes theoretical, human-complementary and behavioral value. AL-515 uses this to motivate the separation between a technically faithful explanation and an explanation that actually improves a human decision. Such behavioral benefit requires separate user studies and causal evaluation; it cannot be inferred from explanation length, readability or model fidelity alone.

## 11. SAGE Framework for Explaining Context in Explainable Artificial Intelligence (2024)

https://www.tandfonline.com/doi/full/10.1080/08839514.2024.2318670

The framework discusses context, explanation timing, soundness and completeness. It distinguishes “nothing but the truth” from coverage of the underlying system. AL-515 preserves this distinction: an explanation may contain only true statements yet omit required causal or decision-relevant information; alternatively, it may cover many factors while including unsupported claims. Both dimensions require separate checks.

## 12. Synthesis and architectural implications

The research supports the following carefully bounded conclusions:
- explanatory completeness is not the same as exhaustive description of every detail;
- the appropriate stopping point depends on the explanandum, domain norms, intended use and required explanatory depth;
- a plausible how-possibly mechanism must remain distinct from an evidence-supported how-actually account;
- explanations should connect formal models to the phenomenon or pattern they claim to explain;
- alternative possibilities, intermediate links, boundary conditions and uncertainty can be essential to judging adequacy;
- technical fidelity and human communicative usefulness are different dimensions;
- an explanation can be concise while retaining traceability, but brevity alone does not establish sufficiency.

The sources do **not** justify:
- a universal scalar explanation-quality score;
- treating a coherent story as proof of truth;
- equating predictive fit with causal identification;
- assuming that a finite test set proves universal completeness;
- removing source knowledge because it is not shown in a short answer;
- treating user satisfaction as evidence of factual correctness;
- claiming that a model is understood because it can produce a fluent explanation.

AL-515 is consequently an integration and assurance contract over existing IThink owners. It does not implement a new explanation generator, causal engine, abstraction system, information bottleneck, sufficiency estimator or completion authority.
