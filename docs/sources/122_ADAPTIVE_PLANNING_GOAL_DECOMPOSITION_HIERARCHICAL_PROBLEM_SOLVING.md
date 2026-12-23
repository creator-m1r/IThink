# Research 122 — Adaptive Planning, Goal Decomposition and Hierarchical Problem Solving

## Назначение

Научные основания AL-AR04-534: классическое и иерархическое AI planning, partial-order plans, планирование при неопределённости, repair/replanning и безопасная декомпозиция. Эти источники поддерживают архитектурные требования, но не доказывают корректность реализации IThink.

## Источники

1. Bercher, P., Alford, R., Höller, D. (2019). A Survey on Hierarchical Planning — One Abstract Idea, Many Concrete Realizations. *Proceedings of IJCAI 2019*, 6267–6275. https://doi.org/10.24963/ijcai.2019/875 — формализмы HTN, типы иерархий, выразительность и различия планировщиков.
2. Höller, D. et al. (2020). The PANDA Framework for Hierarchical Planning. *KI - Künstliche Intelligenz*. https://doi.org/10.1007/s13218-020-00699-y — иерархическое планирование, plan repair, goal recognition и verification.
3. Georgievski, I. & Aiello, M. (2015). An Overview of Hierarchical Task Network Planning. *The Knowledge Engineering Review*, 28(3), 305–318. https://doi.org/10.1017/S0269888913000279 — обзор HTN и методов декомпозиции.
4. Ghallab, M., Nau, D., Traverso, P. (2004). *Automated Planning: Theory and Practice*. Morgan Kaufmann. ISBN 978-1-55860-856-6 — формальные основы планирования, действий, состояний и иерархий задач.
5. Nau, D. et al. (2003). SHOP2: An HTN Planning System. *Journal of Artificial Intelligence Research*, 20, 379–404. https://doi.org/10.1613/jair.114 qw — практическая формализация HTN, частичный порядок и процедурные методы.
6. Bercher, P., Alford, R., Höller, D. (2022). Hierarchical planning and reasoning about partially ordered plans—From theory to practice. *AI Magazine*. https://doi.org/10.1002/aaai.12073 — partial-order task networks и отношения между декомпозицией и планом.
7. Kaelbling, L. P. & Lozano-Pérez, T. (2011). Hierarchical Task and Motion Planning in the Now. *Proceedings of ICRA 2011*. https://doi.org/10.1109/ICRA.2011.5980391 — иерархическое планирование при геометрических ограничениях и неопределённости исполнения.
8. Fox, M. & Long, D. (2003). PDDL2.1: An Extension to PDDL for Expressing Temporal Planning Domains. *Journal of Artificial Intelligence Research*, 20, 61–124. https://doi.org/10.1613/jair.1129 — временные и ресурсные ограничения планирования.
9. Russell, S. & Norvig, P. (2021). *Artificial Intelligence: A Modern Approach*, 4th ed. Pearson. ISBN 978-0-13-461099-3 — цели, поиск, планирование, неопределённость и рациональные агенты.
10. Sutton, R. S. & Barto, A. G. (2018). *Reinforcement Learning: An Introduction*, 2nd ed. MIT Press. http://incompleteideas.net/book/the-book-2nd.html — планирование и обучение на моделях, value functions, uncertainty and exploration.
11. Kaelbling, L. P., Littman, M. L., Cassandra, A. R. (1998). Planning and Acting in Partially Observable Stochastic Domains. *Artificial Intelligence*, 101(1–2), 99–134. https://doi.org/10.1016/S0004-3702(98)00023-X — belief states, POMDP и contingent planning.
12. IJCAI (2025). A Survey on Model Repair in AI Planning. *Proceedings of IJCAI 2025*, Survey Track. https://www.ijcai.org/proceedings/2025/1152.pdf — обнаружение и исправление ошибок моделей планирования, PDDL/HDDL.
13. Fox, M., Long, D., Magazzeni, D. (2017). Explainable Planning. https://arxiv.org/abs/1709.10256 — объяснения планов, причин выбора и взаимодействия с человеком.
14. Alford, R. et al. (2016). Hierarchical Planning: Relating Task and Goal Decomposition with Task Networks. *Proceedings of ICAPS* — связи между task decomposition и goal decomposition. https://www.aaai.org/ocs/index.php/ICAPS/ICAPS16/paper/view/13162

## Архитектурный синтез

- HTN задаёт абстрактные задачи и методы их разложения; это не единственный возможный формализм и не универсальная онтология мышления.
- Partial-order planning позволяет сохранять только необходимые отношения порядка, но требует анализа причинных угроз, ресурсов и допустимых линейных исполнений.
- Goal decomposition и task decomposition связаны, но не тождественны: цель описывает желаемое состояние/условие, задача — структуру работы.
- В частично наблюдаемых и стохастических средах план должен учитывать belief state, наблюдения, условные ветви и перепланирование.
- Локальное исправление плана полезно только при повторной проверке глобальной согласованности и сохранённых предпосылок.
- Планирование и исполнение необходимо разделять: модельная допустимость не предоставляет полномочий на реальное действие.
- Ограниченный поиск не даёт права заявлять глобальную оптимальность.
- Объяснение должно сохранять ограничения, компромиссы, неизвестные и причины отказа от альтернатив.

## Ограничения

Ни HTN, ни PDDL, ни POMDP, ни иные формализмы не являются исчерпывающей моделью человеческого или общего интеллекта. Их применимость зависит от представления домена, полноты операторов, предпосылок, вычислительной сложности и наблюдаемости. Спецификация AL-534 не доказывает runtime planning, автономность, AGI или сознание.
