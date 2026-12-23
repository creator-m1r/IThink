# Research 127 — Knowledge Retrieval, Associative Search and Contextual Recall

## Назначение

Подборка объединяет исследования retrieval cues, associative/spreading activation, контекстного и эпизодического извлечения, selective retrieval, knowledge graphs и современных hybrid retrieval pipelines. Нейрокогнитивные результаты используются как ограниченные функциональные аналогии; алгоритмы цифрового поиска требуют отдельной проверки.

## Источники

1. Roediger, H. L. III & Abel, M. (2022). The double-edged sword of memory retrieval. *Nature Reviews Psychology*, 1, 708–720. https://doi.org/10.1038/s44159-022-00115-2 — извлечение может улучшать последующий recall, но также усиливать ошибки и влиять на связанные воспоминания.
2. Gabbert, F. (2017). Using Self-Generated Cues to Facilitate Recall: A Narrative Review. *Frontiers in Psychology*, 8, 1830. https://doi.org/10.3389/fpsyg.2017.01830 — cue distinctiveness, encoding-retrieval specificity, spreading activation, cue overload.
3. Polyn, S. M., Norman, K. A. & Kahana, M. J. (2009). A context maintenance and retrieval model of organizational processes in free recall. *Psychological Review*, 116(1), 129–156. https://doi.org/10.1037/a0014420 — контекстные сигналы и последовательное извлечение эпизодов.
4. Howard, M. W. & Kahana, M. J. (2002). A distributed representation of temporal context. *Journal of Mathematical Psychology*, 46(3), 269–299. https://doi.org/10.1006/jmps.2001.1388 — временной контекст как распределённое представление, связанное с элементами опыта.
5. Healey, M. K. & Kahana, M. J. (2016). A four-component model of memory search. *Psychological Review*, 123(5), 501–527. https://doi.org/10.1037/rev0000033 — компоненты и динамика поиска в памяти, взаимодействие cues и retrieval competition.
6. Anderson, J. R. (1983). A spreading activation theory of memory. *Journal of Verbal Learning and Verbal Behavior*, 22(3), 261–295. https://doi.org/10.1016/S0022-5371(83)90201-3 — классическая модель распространения активации по ассоциативной сети.
7. Reinanda, R., Meij, E. & de Rijke, M. (2020). Knowledge Graphs: An Information Retrieval Perspective. *Foundations and Trends in Information Retrieval*, 14(4), 289–444. https://doi.org/10.1561/1500000063 — knowledge graphs для entity/document retrieval и интеграция IR с построением графов.
8. Oliveira, I. L., Fileto, R., Speck, R., Garcia, L. P. F., Moussallem, D. & Lehmann, J. (2021). Towards holistic Entity Linking: Survey and directions. *Information Systems*, 95, 101624. https://doi.org/10.1016/j.is.2020.101624 — entity linking и необходимость совместного анализа контекста.
9. Bäuml, K.-H. T. (2019). Context Retrieval as a Critical Component in Selective Memory Retrieval. *Current Directions in Psychological Science*, 28(2). https://doi.org/10.1177/0963721419827520 — контекст извлечения может менять доступность связанных воспоминаний.
10. Kahana, M. J. (2012). Foundations of Human Memory. Oxford University Press. https://global.oup.com/academic/product/foundations-of-human-memory-9780195333246 — обзор принципов ассоциативного и эпизодического поиска.
11. Hambarde, K. A. & Proença, H. (2023). Information Retrieval: Recent Advances and Beyond. https://arxiv.org/abs/2307.03654 — sparse, dense и hybrid retrieval approaches, retrieval pipeline and evaluation.
12. A Systematic Literature Review of Retrieval-Augmented Generation: Techniques, Metrics, and Challenges (2025). *Data*, 9(12), 320. https://www.mdpi.com/2504-2289/9/12/320 — hybrid retrieval, graph-aware retrieval, reranking, evaluation and grounding challenges.

## Архитектурный синтез

- Retrieval cues должны быть различимыми и согласованными с исходным контекстом; cue overload повышает конкуренцию и снижает точность.
- Ассоциативное расширение может обнаружить ранее неактивированные связи, но не делает связь доказательством факта.
- Контекст — не дополнительная метка: он помогает отличать одно событие/упоминание от другого и восстанавливать временную ситуацию.
- Извлечение может иметь побочные эффекты: selective retrieval способен помогать одним ассоциациям и мешать другим; цифровой поиск должен сохранять конкурирующие кандидаты.
- Knowledge graph retrieval дополняет лексический и семантический поиск типизированными сущностями и отношениями.
- Hybrid retrieval оправдан, потому что exact lexical cues, semantic similarity и graph structure решают разные подзадачи.
- Индексы и embeddings — производные поисковые структуры; они не заменяют канонические записи и evidence.
- Ранжирование релевантности должно быть отделено от оценки истинности, актуальности и права доступа.

## Ограничения

Нейрокогнитивные модели памяти не являются готовыми реализациями цифрового retrieval. Spreading activation не оправдывает неограниченный обход графа. Embedding similarity не доказывает entity identity, causal relation или truth. RAG survey описывает современные инженерные практики, но конкретные модели и метрики должны проверяться на доменных данных IThink. AL-539 не утверждает сознание или AGI.
