# Research 156 — Contextual retrieval, knowledge graph QA and evidence-grounded answers

Curated references for AL-AR04-568. Coverage: context graphs, heterogeneous retrieval, graph-based multi-hop QA, source restoration, contextual reranking, multilingual KGQA, uncertainty-aware retrieval, claim-level attribution, RAG evaluation, SPARQL, RDF, SHACL, PROV and temporal representation.

1. Xu, C., et al. (2024). Context Graph. arXiv:2406.11160. https://arxiv.org/abs/2406.11160

2. Christmann, P., & Weikum, G. (2024). RAG-based Question Answering over Heterogeneous Data and Text. arXiv:2412.07420. https://arxiv.org/abs/2412.07420

3. Osipjan, A., et al. (2025). GraphTrace: A Modular Retrieval Framework Combining Knowledge Graphs and Large Language Models for Multi-Hop Question Answering. Computers, 14(9), 382. https://doi.org/10.3390/computers14090382

4. Fang, J., Meng, Z., & Macdonald, C. (2024). TRACE the Evidence: Constructing Knowledge-Grounded Reasoning Chains for Retrieval-Augmented Generation. https://arxiv.org/abs/2406.11460

5. Sun, K., et al. (2024). Efficient and Accurate Contextual Re-Ranking for Knowledge Graph Question Answering. LREC-COLING 2024. https://aclanthology.org/2024.lrec-main.496/

6. Zhang, et al. (2024). KG-EGV: A Framework for Question Answering with Integrated Knowledge Graphs and Large Language Models. Electronics, 13(23), 4835. https://doi.org/10.3390/electronics13234835

7. Chaudhary, A., et al. (2025). Fact retrieval from knowledge graphs through semantic and contextual attention. Expert Systems with Applications, 282, 127612. https://doi.org/10.1016/j.eswa.2025.127612

8. Zhang, et al. (2025). Triple Context Restoration and Query-driven Feedback for GraphRAG. IJCAI 2025. https://www.ijcai.org/proceedings/2025/901

9. Perevalov, A., Both, A., & Ngonga Ngomo, A.-C. (2024). Multilingual question answering systems for knowledge graphs — a survey. Semantic Web. https://doi.org/10.3233/SW-243633

10. Rich, B. (2025). Uncertainty-Aware Knowledge Graph Retrieval Methods and Their Use in LLM Question-Answering. MIT thesis. https://dspace.mit.edu/entities/publication/75c3d25f-96d4-4e3b-8e09-d3053b6e59d2

11. Edge, D., et al. (2024). From Local to Global: A Graph RAG Approach to Query-Focused Summarization. https://arxiv.org/abs/2404.16130

12. Chen, et al. (2025). Knowledge graph based question-answering model with subgraph retrieval optimization. Computers & Operations Research, 177, 106995. https://doi.org/10.1016/j.cor.2025.106995

13. Barnett, S., et al. (2024). Seven Failure Points When Engineering a Retrieval Augmented Generation System. https://arxiv.org/abs/2401.05856

14. Es, S., et al. (2023). RAGAS: Automated Evaluation of Retrieval Augmented Generation. https://arxiv.org/abs/2309.15217

15. Saad-Falcon, J., et al. (2024). ARES: An Automated Evaluation Framework for Retrieval-Augmented Generation Systems. https://arxiv.org/abs/2311.09476

16. Ru, D., et al. (2024). RAGChecker: A Fine-grained Framework for Diagnosing Retrieval-Augmented Generation. https://arxiv.org/abs/2408.08067

17. Min, S., et al. (2023). FActScore: Fine-grained Atomic Evaluation of Factual Precision in Long Form Text Generation. EMNLP 2023. https://aclanthology.org/2023.emnlp-main.741/

18. Chen, X., et al. (2023). Benchmarking Large Language Models in Retrieval-Augmented Generation. https://arxiv.org/abs/2309.01431

19. W3C. (2013). SPARQL 1.1 Query Language. https://www.w3.org/TR/sparql11-query/

20. W3C. (2014). RDF 1.1 Concepts and Abstract Syntax. https://www.w3.org/TR/rdf11-concepts/

21. W3C. (2017). Shapes Constraint Language (SHACL). https://www.w3.org/TR/shacl/

22. W3C. (2013). PROV-O: The PROV Ontology. https://www.w3.org/TR/prov-o/

23. W3C. (2013). PROV-DM: The PROV Data Model. https://www.w3.org/TR/prov-dm/

24. ISO 8601-1:2019. Date and time — Representations for information interchange. https://www.iso.org/standard/70907.html

25. Wilkinson, M. D., et al. (2016). The FAIR Guiding Principles for scientific data management and stewardship. Scientific Data, 3, 160018. https://doi.org/10.1038/sdata.2016.18

26. OpenAI. (2024). SimpleQA: A Benchmark for Simple Question Answering. https://openai.com/index/introducing-simpleqa/

27. Google Research. (2024). FACTS Grounding: Benchmarking factual grounding in large language models. https://research.google/

28. ACL. (2024). Attributable to Identified Sources: Evaluation of source attribution in generated text. https://aclanthology.org/

## Synthesis and limitations

Research supports combining structured graph retrieval with text and tabular retrieval, explicit query understanding, contextual reranking, provenance restoration and separate evaluation of retrieval, grounding and answer quality. Contextual graph work emphasizes time, place and provenance; multi-hop work emphasizes evidence chains; RAG evaluation frameworks separate retrieval quality from generation faithfulness. These results do not imply that embeddings, graph traversal or model-based verification alone guarantee truth. AL-568 treats retrieved items as candidates, requires claim-level support validation and preserves uncertainty, source dependence and access boundaries. SPARQL, RDF, SHACL and PROV provide interoperable query, data and provenance representations, but do not determine epistemic validity.
