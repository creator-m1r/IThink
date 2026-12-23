# Research 147 — Unified Attention, Working Memory and Cognitive Resource Allocation

## Scope
Cognitive control, task focus and switching, working-memory resource sharing, strategic prioritization, computational metareasoning, anytime algorithms, scheduling fairness, and data provenance.

## Sources
1. Egner, T. (2023). Principles of cognitive control over task focus and task switching. Nature Reviews Psychology, 2, 702–714. https://doi.org/10.1038/s44159-023-00234-4
2. Baddeley, A. (2012). Working memory: Theories, models, and controversies. Annual Review of Psychology, 63, 1–29. https://doi.org/10.1146/annurev-psych-120710-100422
3. Cowan, N. (2001). The magical number 4 in short-term memory. Behavioral and Brain Sciences, 24(1), 87–114. https://doi.org/10.1017/S0140525X01003922
4. Oberauer, K. (2009). Design for a working memory. Psychology of Learning and Motivation, 51, 45–100. https://doi.org/10.1016/S0079-7421(09)51002-X
5. Barrouillet, P. & Camos, V. (2015). Working Memory: Loss and Reconstruction. Psychology Press.
6. Allen, R. J., Atkinson, A. L. & Hitch, G. J. (2024). Getting value out of working memory through strategic prioritisation. https://doi.org/10.1177/17470218241258102
7. Pougeon, J. et al. (2024). Quantifying resource sharing in working memory. Psychonomic Bulletin & Review, 31, 2305–2312. https://doi.org/10.3758/s13423-024-02494-4
8. Baddeley, A. (2000). The episodic buffer: A new component of working memory? Trends in Cognitive Sciences, 4(11), 417–423. https://doi.org/10.1016/S1364-6613(00)01538-2
9. Miller, E. K. & Cohen, J. D. (2001). An integrative theory of prefrontal cortex function. Annual Review of Neuroscience, 24, 167–202. https://doi.org/10.1146/annurev.neuro.24.1.167
10. Botvinick, M. M. et al. (2001). Conflict monitoring and cognitive control. Psychological Review, 108(3), 624–652. https://doi.org/10.1037/0033-295X.108.3.624
11. Monsell, S. (2003). Task switching. Trends in Cognitive Sciences, 7(3), 134–140. https://doi.org/10.1016/S1364-6613(03)00028-7
12. Kiesel, A. et al. (2010). Control and interference in task switching. Psychological Bulletin, 136(5), 849–874. https://doi.org/10.1037/a0019842
13. Posner, M. I. & Petersen, S. E. (1990). The attention system of the human brain. Annual Review of Neuroscience, 13, 25–42. https://doi.org/10.1146/annurev.ne.13.030190.000325
14. Desimone, R. & Duncan, J. (1995). Neural mechanisms of selective visual attention. Annual Review of Neuroscience, 18, 193–222. https://doi.org/10.1146/annurev.ne.18.030195.001205
15. Shenhav, A., Botvinick, M. M. & Cohen, J. D. (2013). The expected value of control. Neuron, 79(2), 217–240. https://doi.org/10.1016/j.neuron.2013.07.007
16. Lieder, F. & Griffiths, T. L. (2020). Resource-rational analysis. Behavioral and Brain Sciences, 43, e1. https://doi.org/10.1017/S0140525X1900061X
17. Russell, S. & Wefald, E. (1991). Do the Right Thing: Studies in Limited Rationality. MIT Press.
18. Horvitz, E. (1988). Reasoning under varying and uncertain resource constraints. AAAI.
19. Zilberstein, S. (1996). Using anytime algorithms in intelligent systems. AI Magazine, 17(3), 73–83. https://doi.org/10.1609/aimag.v17i3.1232
20. Dean, T. & Boddy, M. (1988). An analysis of time-dependent planning. AAAI.
21. Liu, C. L. & Layland, J. W. (1973). Scheduling algorithms for multiprogramming in a hard-real-time environment. Journal of the ACM, 20(1), 46–61. https://doi.org/10.1145/321738.321743
22. Kleinberg, J. & Tardos, E. (2005). Algorithm Design. Addison-Wesley.
23. W3C (2013). PROV-DM: The PROV Data Model. https://www.w3.org/TR/prov-dm/
24. W3C (2013). PROV Constraints. https://www.w3.org/TR/prov-constraints/

## Synthesis
- Cognitive-control research distinguishes stability (protecting a current task set) and flexibility (switching when demands change); AL-559 models focus maintenance and switch readiness separately, coordinated by one policy.
- Working-memory research treats temporary maintenance and processing as resource-limited; digital capacity must be measured on actual hardware and workload, not copied from a human span estimate.
- Strategic prioritization motivates explicit value, relevance and control dimensions rather than a single salience score.
- Metareasoning and anytime algorithms motivate comparing expected value of more computation with its time and resource cost, and returning honest intermediate results.
- Scheduling theory motivates explicit deadlines, quotas, fairness, preemption costs and starvation checks.
- W3C PROV provides a conceptual basis for provenance of temporary-context items, transformations and derived results.

## Limits
Neuroscience findings are not direct software implementation recipes. The sources do not prescribe IThink's scheduler weights, resource thresholds or working-context capacity. Those require workload-specific empirical measurement. This is an L1 documentary specification; no implementation or executed validation is implied.
