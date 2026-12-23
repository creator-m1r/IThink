# Research 160 — Multimodal perception, causal binding and situated world models

Curated references for AL-AR04-572. Topics: multisensory inference, causal binding, uncertainty, perceptual metacognition, predictive/situated cognition, robotics world models, probabilistic state estimation, tracking, SLAM, units, clock synchronization and provenance.

1. Noppeney, U. (2021). Perceptual Inference, Learning, and Attention in a Multisensory World. Annual Review of Neuroscience, 44, 449–473. https://doi.org/10.1146/annurev-neuro-100120-085519

2. Deroy, O., Spence, C., & Noppeney, U. (2016). Metacognition in Multisensory Perception. Trends in Cognitive Sciences, 20(10), 736–747. https://doi.org/10.1016/j.tics.2016.08.006

3. Cao, Y., et al. (2019). Causal Inference in the Multisensory Brain. Neuron, 102(5), 1076–1087.e8. https://doi.org/10.1016/j.neuron.2019.03.043

4. Rohe, T., & Noppeney, U. (2015). Cortical hierarchies perform Bayesian causal inference in multisensory perception. PLoS Biology, 13(2), e1002073. https://doi.org/10.1371/journal.pbio.1002073

5. Colonius, H., & Diederich, A. (2020). Formal models and quantitative measures of multisensory integration: a selective overview. European Journal of Neuroscience, 51(5), 1161–1178. https://doi.org/10.1111/ejn.13813

6. Ernst, M. O., & Bülthoff, H. H. (2004). Merging the senses into a robust percept. Trends in Cognitive Sciences, 8(4), 162–169. https://doi.org/10.1016/j.tics.2004.02.002

7. Fetsch, C. R., DeAngelis, G. C., & Angelaki, D. E. (2013). Bridging the gap between theories of sensory cue integration and the physiology of multisensory neurons. Nature Reviews Neuroscience, 14, 429–442. https://doi.org/10.1038/nrn3503

8. Angelaki, D. E., & Cullen, K. E. (2008). Vestibular system: the many facets of a multimodal sense. Annual Review of Neuroscience, 31, 125–150. https://doi.org/10.1146/annurev.neuro.31.060407.125555

9. Clark, A. (2013). Whatever next? Predictive brains, situated agents, and the future of cognitive science. Behavioral and Brain Sciences, 36(3), 181–204. https://doi.org/10.1017/S0140525X12000477

10. Friston, K. (2010). The free-energy principle: a unified brain theory? Nature Reviews Neuroscience, 11, 127–138. https://doi.org/10.1038/nrn2787

11. Barsalou, L. W. (2008). Grounded cognition. Annual Review of Psychology, 59, 617–645. https://doi.org/10.1146/annurev.psych.59.103006.093639

12. Newell, A. (1990). Unified Theories of Cognition. Harvard University Press.

13. Lake, B. M., Ullman, T. D., Tenenbaum, J. B., & Gershman, S. J. (2017). Building machines that learn and think like people. Behavioral and Brain Sciences, 40, e253. https://doi.org/10.1017/S0140525X16001837

14. Sakagami, R. S., Lay, F. S., Dömel, A., Schuster, M. J., Albu-Schäffer, A., & Stulp, F. (2023). Robotic world models—conceptualization, review, and engineering best practices. Frontiers in Robotics and AI, 10, 1253049. https://doi.org/10.3389/frobt.2023.1253049

15. Grieves, M. (2014). Digital Twin: Manufacturing Excellence through Virtual Factory Replication. White paper.

16. Thrun, S., Burgard, W., & Fox, D. (2005). Probabilistic Robotics. MIT Press.

17. Bar-Shalom, Y., Li, X. R., & Kirubarajan, T. (2001). Estimation with Applications to Tracking and Navigation. Wiley.

18. Kalman, R. E. (1960). A new approach to linear filtering and prediction problems. Journal of Basic Engineering, 82(1), 35–45. https://doi.org/10.1115/1.3662552

19. Julier, S. J., & Uhlmann, J. K. (2004). Unscented filtering and nonlinear estimation. Proceedings of the IEEE, 92(3), 401–422. https://doi.org/10.1109/JPROC.2003.823141

20. Mur-Artal, R., & Tardós, J. D. (2017). ORB-SLAM2: An Open-Source SLAM System for Monocular, Stereo, and RGB-D Cameras. IEEE Transactions on Robotics, 33(5), 1255–1262. https://doi.org/10.1109/TRO.2017.2705103

21. Cadena, C., et al. (2016). Past, Present, and Future of Simultaneous Localization and Mapping: Toward the Robust-Perception Age. IEEE Transactions on Robotics, 32(6), 1309–1332. https://doi.org/10.1109/TRO.2016.2624754

22. ISO 80000-1:2022. Quantities and units — Part 1: General.

23. ISO 8855:2011. Road vehicles — Vehicle dynamics and road-holding ability — Vocabulary.

24. IEEE Std 1588-2019. IEEE Standard for a Precision Clock Synchronization Protocol for Networked Measurement and Control Systems.

25. W3C. (2013). PROV-DM: The PROV Data Model. https://www.w3.org/TR/prov-dm/

26. W3C. (2013). PROV-O: The PROV Ontology. https://www.w3.org/TR/prov-o/

27. Russell, S., & Norvig, P. (2021). Artificial Intelligence: A Modern Approach (4th ed.). Pearson.

28. Bhatt, N. P., et al. (2024). Know Where You're Uncertain When Planning with Multimodal Foundation Models: A Formal Framework. arXiv:2411.01639. https://arxiv.org/abs/2411.01639

## Research synthesis and limitations

Multisensory integration is conditional: signals may share a source or arise from distinct causes. Reliability and uncertainty matter, but fusion requires source-binding assumptions and can be harmful when inputs are mismatched. World models in robotics require explicit state, temporal and spatial references, calibration, observability and uncertainty. Filtering, tracking and SLAM algorithms solve particular estimation problems under stated models; no one estimator is appropriate for every modality or scene. Predictive-processing and grounded-cognition accounts are useful theoretical perspectives but do not settle the nature of cognition or consciousness. AL-572 therefore records provenance, uncertainty, competing hypotheses and epistemic status at every transformation.
