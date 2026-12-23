# Research 104 — Explanatory Ordering, Prerequisite Graphs and Progressive Disclosure

**Date:** 2026-12-23 · **Purpose:** research basis for AL-AR04-516. This bibliography identifies conceptual foundations; it does not claim that any source validates the IThink architecture as a whole.

## Source register

1. **Woodward, J. (2003). _Making Things Happen: A Theory of Causal Explanation_. Oxford University Press.** Interventionist account of causal explanation; supports strict separation of causal relations from narrative order. https://doi.org/10.1093/0195155270.001.0001
2. **Machamer, P., Darden, L., & Craver, C. F. (2000). Thinking about mechanisms. _Philosophy of Science, 67_(1), 1–25.** Mechanisms as entities and activities organized to produce phenomena. https://doi.org/10.1086/392759
3. **Craver, C. F. (2007). _Explaining the Brain: Mechanisms and the Mosaic Unity of Neuroscience_. Oxford University Press.** Mechanistic explanation, levels and organization. https://doi.org/10.1093/acprof:oso/9780199299317.001.0001
4. **Pearl, J. (2009). _Causality: Models, Reasoning, and Inference_ (2nd ed.). Cambridge University Press.** Formal causal graphs, interventions and limits of observational ordering. https://doi.org/10.1017/CBO9780511803161
5. **W3C (2013). PROV-O: The PROV Ontology.** Provenance vocabulary for entities, activities, agents and derivation. https://www.w3.org/TR/prov-o/
6. **W3C (2013). PROV-DM: The PROV Data Model.** Provenance model and relations for tracing generated artifacts. https://www.w3.org/TR/prov-dm/
7. **Sweller, J. (1988). Cognitive load during problem solving: Effects on learning. _Cognitive Science, 12_(2), 257–285.** Foundational cognitive-load account; informs careful sequencing without treating a single ordering as universal. https://doi.org/10.1207/s15516709cog1202_4
8. **Mayer, R. E. (2009). _Multimedia Learning_ (2nd ed.). Cambridge University Press.** Coherence, signaling, segmenting and learner-controlled pacing in multimedia explanations. https://doi.org/10.1017/CBO9780511811678
9. **Kalyuga, S. (2007). Expertise reversal effect and its implications for learner-tailored instruction. _Educational Psychology Review, 19_, 509–539.** Instructional support can change usefulness with prior knowledge; motivates explicit audience profile and alternate presentation plans. https://doi.org/10.1007/s10648-007-9054-3
10. **Nielsen, J. (1994). _Usability Engineering_. Morgan Kaufmann.** Progressive disclosure as an interface design principle; not a warrant to hide safety-critical information. https://www.nngroup.com/books/usability-engineering/
11. **ISO 9241-110:2020. Ergonomics of human-system interaction — Interaction principles.** Interaction principles relevant to user control, conformity to expectations and error tolerance. https://www.iso.org/standard/75258.html
12. **ISO 9001:2015. Quality management systems — Requirements.** Documented information, controlled changes and traceability principles relevant to governed explanation artifacts. https://www.iso.org/standard/62085.html

## Evidence interpretation

- Sources 1–4 ground distinctions among causal, mechanistic and structural explanation; they do not prescribe IThink's data contracts.
- Sources 5–6 ground provenance representation; they do not guarantee semantic correctness or completeness.
- Sources 7–9 motivate audience- and knowledge-sensitive sequencing; effects depend on domain, task and learner characteristics.
- Sources 10–12 inform interface and documentation governance; progressive disclosure must be constrained by domain-specific risk and mandatory disclosure obligations.

## Open research questions

1. How should the system represent multiple valid partial orders without forcing a single narrative?
2. How can dependency graphs preserve feedback mechanisms and mutually defining concepts without hiding cycles?
3. What evidence is sufficient to claim that a particular layer ordering improves operational understanding for a given task?
4. How should cognitive-load findings be transferred across expert, novice, multilingual and accessibility contexts without universalizing local effects?
5. How can a reader's path through layers be logged without confusing navigation history with comprehension?
6. What is the correct invalidation granularity when one source node changes but most of the presentation remains valid?

No numerical effectiveness claim is made. Research translation requires domain review and empirical testing.
