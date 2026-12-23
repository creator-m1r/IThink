# Research 145 — Unified Memory, Experience and Lifelong Learning

## Scope
Episodic and semantic memory, consolidation, retrieval, continual/lifelong learning, catastrophic forgetting, memory systems, provenance, source monitoring, metacognition, prediction error and privacy-aware data governance.

## Sources
1. Tulving, E. (1972). Episodic and semantic memory. In *Organization of Memory*. Academic Press. https://psycnet.apa.org/record/1973-03289-001 — foundational distinction between episodic and semantic memory.
2. Squire, L. R. (2004). Memory systems of the brain: A brief history and current perspective. *Neurobiology of Learning and Memory*, 82(3), 171–177. https://doi.org/10.1016/j.nlm.2004.06.005 — multiple interacting memory systems and their biological grounding.
3. McClelland, J. L., McNaughton, B. L. & O'Reilly, R. C. (1995). Why there are complementary learning systems in the hippocampus and neocortex. *Psychological Review*, 102(3), 419–457. https://doi.org/10.1037/0033-295X.102.3.419 — complementary learning and consolidation; informs separation of rapid episodic acquisition and slower integration.
4. Kumaran, D., Hassabis, D. & McClelland, J. L. (2016). What Learning Systems do Intelligent Agents Need? Complementary Learning Systems Theory Updated. *Trends in Cognitive Sciences*, 20(7), 512–534. https://doi.org/10.1016/j.tics.2016.05.004 — updated complementary learning systems.
5. Moscovitch, M. et al. (2016). Episodic Memory and Beyond: The Hippocampus and Neocortex in Transformation. *Annual Review of Psychology*, 67, 105–134. https://doi.org/10.1146/annurev-psych-113011-143733 — episodic recollection and transformation across systems.
6. Conway, M. A. (2005). Memory and the self. *Journal of Memory and Language*, 53(4), 594–628. https://doi.org/10.1016/j.jml.2005.08.005 — autobiographical memory, self and goals.
7. Ranganath, C. & Ritchey, M. (2012). Two cortical systems for memory-guided behaviour. *Nature Reviews Neuroscience*, 13, 713–726. https://doi.org/10.1038/nrn3338 — complementary cortical systems supporting memory-guided behavior.
8. Schacter, D. L., Addis, D. R. & Buckner, R. L. (2007). Remembering the past to imagine the future: The prospective brain. *Nature Reviews Neuroscience*, 8, 657–661. https://doi.org/10.1038/nrn2213 — episodic construction and future simulation.
9. Sutton, R. S. & Barto, A. G. (2018). *Reinforcement Learning: An Introduction*, 2nd ed. MIT Press. http://incompleteideas.net/book/the-book-2nd.html — prediction error, learning signals and policy evaluation.
10. Hinton, G. E. & Plaut, D. C. (1987). Using fast weights to deblur old memories. *Proceedings of CogSci* — memory retrieval and reconstruction dynamics.
11. French, R. M. (1999). Catastrophic forgetting in connectionist networks. *Trends in Cognitive Sciences*, 3(4), 128–135. https://doi.org/10.1016/S1364-6613(99)01294-2 — catastrophic interference in sequential learning.
12. Parisi, G. I. et al. (2019). Continual lifelong learning with neural networks: A review. *Neural Networks*, 113, 54–71. https://doi.org/10.1016/j.neunet.2019.01.012 — continual learning problem settings and mitigation strategies.
13. De Lange, M. et al. (2021). A continual learning survey: Defying forgetting in classification tasks. *IEEE TPAMI*, 44(7), 3366–3385. https://doi.org/10.1109/TPAMI.2021.3057446 — continual learning evaluation and forgetting.
14. Bender, E. M. & Koller, A. (2020). Climbing towards NLU: On Meaning, Form, and Understanding in the Age of Data. ACL. https://doi.org/10.18653/v1/2020.acl-main.463 — limits of inferring meaning from form alone; relevant to memory interpretation.
15. Johnson, M. K., Hashtroudi, S. & Lindsay, D. S. (1993). Source monitoring. *Psychological Bulletin*, 114(1), 3–28. https://doi.org/10.1037/0033-2909.114.1.3 — source attribution and memory errors.
16. Schacter, D. L. (1999). The seven sins of memory: Insights from psychology and cognitive neuroscience. *American Psychologist*, 54(3), 182–203. https://doi.org/10.1037/0003-066X.54.3.182 — transience, misattribution, suggestibility and other memory failure modes.
17. Roediger, H. L. & Karpicke, J. D. (2006). Test-enhanced learning: Taking memory tests improves long-term retention. *Psychological Science*, 17(3), 249–255. https://doi.org/10.1111/j.1467-9280.2006.01693.x — retrieval practice and durable learning.
18. Bjork, R. A. & Bjork, E. L. (2011). Making things hard on yourself, but in a good way: Creating desirable difficulties to enhance learning. In *Psychology and the Real World*. Worth — spacing, retrieval and learning conditions.
19. Sutton, R. S. (1988). Learning to predict by the methods of temporal differences. *Machine Learning*, 3, 9–44. https://doi.org/10.1007/BF00115009 — temporal-difference prediction error.
20. Lake, B. M. et al. (2017). Building machines that learn and think like people. *Behavioral and Brain Sciences*, 40, e253. https://doi.org/10.1017/S0140525X16001837 — compositional, causal and model-based learning.
21. W3C (2013). PROV-O: The PROV Ontology. https://www.w3.org/TR/prov-o/ — provenance entities, activities, agents and derivation.
22. W3C (2013). PROV-DM: The PROV Data Model. https://www.w3.org/TR/prov-dm/ — interoperable provenance model and derivation traces.
23. NIST (2023). Artificial Intelligence Risk Management Framework (AI RMF 1.0). https://doi.org/10.6028/NIST.AI.100-1 — governance, validity, privacy and lifecycle risk management.
24. NIST (2024). Generative AI Profile (NIST AI 600-1). https://doi.org/10.6028/NIST.AI.600-1 — generative AI risks including confabulation, privacy and information integrity.

## Synthesis
- Episodic, semantic and procedural memory are distinguishable functional forms; biological and computational evidence supports interaction rather than collapsing them into an undifferentiated store.
- Consolidation should preserve source lineage and distinguish rapid acquisition from slower integration; this is an architectural analogy, not a claim that the software reproduces hippocampal biology.
- Continual learning faces interference and forgetting; evaluation must include retained prior capabilities, new tasks, regression and transfer.
- Human memory is reconstructive and vulnerable to source-monitoring errors; systems should distinguish observation, recollection, inference and reconstruction.
- Prediction errors can guide learning only when target, horizon, conditions and outcome provenance align.
- Provenance standards and risk-management frameworks support auditable derivation, access controls and lifecycle governance.

## Limits
Neuroscience does not prescribe a single software architecture. Continual-learning methods do not guarantee general intelligence or safe autonomous learning. Memory retrieval frequency, narrative coherence and confidence are not truth criteria. AL-557 remains a documentary specification; sources do not validate its implementation.
