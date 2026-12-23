# Research 168 — Ontologies, knowledge graphs and dynamic world models

Curated references for AL-AR04-580. Topics: formal ontology, knowledge graph semantics, semantic web standards, provenance, dynamic relations, spatio-temporal graphs, graph world models, causal and relational reasoning.

1. Gruber, T. R. (1993). A translation approach to portable ontology specifications. Knowledge Acquisition, 5(2), 199–220. https://doi.org/10.1006/knac.1993.1008

2. Guarino, N. (1998). Formal Ontology in Information Systems. Proceedings of FOIS 1998, 3–15.

3. Smith, B. (2003). Ontology. In Blackwell Guide to the Philosophy of Computing and Information.

4. Arp, R., Smith, B., & Spear, A. D. (2015). Building Ontologies with Basic Formal Ontology. MIT Press.

5. Masolo, C., Borgo, S., Gangemi, A., Guarino, N., & Oltramari, A. (2003). WonderWeb Deliverable D18: Ontology Library.

6. RDF 1.1 Concepts and Abstract Syntax. W3C Recommendation, 25 February 2014. https://www.w3.org/TR/rdf11-concepts/

7. OWL 2 Web Ontology Language Document Overview (Second Edition). W3C Recommendation, 11 December 2012. https://www.w3.org/TR/owl2-overview/

8. Shapes Constraint Language (SHACL). W3C Recommendation, 20 July 2017. https://www.w3.org/TR/shacl/

9. PROV-O: The PROV Ontology. W3C Recommendation, 30 April 2013. https://www.w3.org/TR/prov-o/

10. SKOS Simple Knowledge Organization System Reference. W3C Recommendation, 18 August 2009. https://www.w3.org/TR/skos-reference/

11. RDF 1.2 Semantics. W3C Working Draft. https://www.w3.org/TR/rdf12-semantics/

12. Hogan, A., Blomqvist, E., Cochez, M., et al. (2021). Knowledge Graphs. ACM Computing Surveys, 54(4), 1–37. https://doi.org/10.1145/3447772

13. Paulheim, H. (2017). Knowledge graph refinement: A survey of approaches and evaluation methods. Semantic Web, 8(3), 489–508. https://doi.org/10.3233/SW-160218

14. Ehrlinger, L., & Wöß, W. (2016). Towards a definition of knowledge graphs. SEMANTiCS 2016.

15. Nickel, M., Murphy, K., Tresp, V., & Gabrilovich, E. (2016). A review of relational machine learning for knowledge graphs. Proceedings of the IEEE, 104(1), 11–33. https://doi.org/10.1109/JPROC.2015.2483592

16. Liu, X., Mao, T., Shi, Y., & Ren, Y. (2024). Overview of knowledge reasoning for knowledge graph. Neurocomputing, 585, 127571. https://doi.org/10.1016/j.neucom.2024.127571

17. Alam, M., Gesese, G. A., & Paris, P.-H. (2024). Neurosymbolic Methods for Dynamic Knowledge Graphs. arXiv:2409.04572.

18. Cai, L., Mao, X., Zhou, Y., Long, Z., & Wu, C. (2024). A Survey on Temporal Knowledge Graph: Representation Learning and Applications. arXiv:2403.04782.

19. Liao, L., Zheng, L., Chen, F., Shang, J., Li, X., & Li, W. (2025). ERD-Net: Modeling entity and relation dynamics for Temporal Knowledge Graph reasoning. Knowledge-Based Systems, 317, 113404. https://doi.org/10.1016/j.knosys.2025.113404

20. Plamper, P., Köpcke, H., & Groß, A. (2025). A Survey on Spatio-Temporal Knowledge Graph Models. arXiv:2512.16487.

21. Yuan, F., Zhang, P., Zhang, Q., Zhang, Y., & Wang, A. (2025). Representing the Spatiotemporal State Evolution of Geographic Entities as a Multi-Level Graph. ISPRS International Journal of Geo-Information, 14(7), 252. https://doi.org/10.3390/ijgi14070252

22. Liu, J., Yang, S., Wang, M., Wang, Y., & Yu, B. (2026). Graph World Models: Concepts, Taxonomy, and Future Directions. arXiv:2604.27895.

23. Allen, J. F. (1983). Maintaining knowledge about temporal intervals. Communications of the ACM, 26(11), 832–843. https://doi.org/10.1145/182.358434

24. ISO 19107:2019. Geographic information — Spatial schema.

25. ISO 19156:2023. Geographic information — Observations, measurements and samples.

26. GeoSPARQL 1.1. OGC Implementation Standard, 2024. https://www.ogc.org/standard/geosparql/

27. Semantic Sensor Network Ontology. W3C Recommendation, 2017. https://www.w3.org/TR/vocab-ssn/

28. Pearl, J. (2009). Causality: Models, Reasoning, and Inference (2nd ed.). Cambridge University Press.

## Research synthesis and limitations

Formal ontology provides explicit definitions and constraints; graph standards provide interoperable representation and validation mechanisms; provenance standards preserve the lineage of claims and transformations. These standards do not certify the truth of source assertions. Knowledge graph completion and learned representations can help discover candidate links, but candidate discovery must remain separate from canonical fact promotion.

Dynamic and spatio-temporal graphs show why stable entity identity must coexist with changing attributes, relations, contexts, positions and temporal validity. Graph world-model research motivates structured entity and interaction representations, including spatial, physical and logical structure. AL-580 adopts these ideas as explicit, auditable contracts, not as a claim that a graph is a complete copy of reality.

The architecture intentionally combines open-world epistemic semantics, immutable source evidence, versioned assertions, explicit ontologies, read-only projections and owner-governed updates. Empirical performance and runtime compliance remain untested until implementation and validation.
