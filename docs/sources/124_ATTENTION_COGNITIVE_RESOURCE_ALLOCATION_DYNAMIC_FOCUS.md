# Research 124 — Attention, Cognitive Resource Allocation and Dynamic Focus

## Назначение

Научная основа AL-AR04-536 охватывает selective attention, working memory, cognitive control, task switching, attentional capture, стратегическую приоритизацию и управление конкурирующими задачами. Биологические механизмы используются как функциональные ориентиры, а не как готовые программные модули.

## Источники

1. Egner, T. (2023). Principles of cognitive control over task focus and task switching. *Nature Reviews Psychology*, 2, 702–714. https://doi.org/10.1038/s44159-023-00234-4 — когнитивная устойчивость и гибкость, регулирование task focus и switch readiness.
2. Badre, D. (2025). Cognitive Control. *Annual Review of Psychology*, 76, 167–195. https://doi.org/10.1146/annurev-psych-020821-102514 — контроль поведения и мыслительных процессов, переключение по контексту и мониторинг.
3. Allen, R. J., Atkinson, A. L., & Hitch, G. J. (2025). Getting value out of working memory through strategic prioritisation: Implications for storage and control. *Quarterly Journal of Experimental Psychology*, 78(2), 405–424. https://doi.org/10.1177/17470218241258102 — ценностная приоритизация содержания рабочей памяти и её стоимость.
4. Unsworth, N., Miller, A. L., & Strayer, D. L. (2024). Individual differences in attention control: A meta-analysis and re-analysis of latent variable studies. *Psychonomic Bulletin & Review*, 31, 2487–2533. https://doi.org/10.3758/s13423-024-02516-1 — метаанализ внимания, сдерживания, ограничения и поддержания фокуса.
5. Egner, T. & Siqi-Liu, A. (2024). Insights into control over cognitive flexibility from studies of task-switching. *Current Opinion in Behavioral Sciences*, 55, 101342. https://doi.org/10.1016/j.cobeha.2023.101342 — контекстные факторы готовности к переключению и switch cost.
6. Theeuwes, J. (2025). Attentional Capture and Control. *Annual Review of Psychology*, 76, 251–273. https://doi.org/10.1146/annurev-psych-011624-025340 — взаимодействие top-down, bottom-up и selection-history механизмов.
7. Postle, B. R. & Oberauer, K. (2024). Controlled Attention and Working Memory. In *Oxford Handbook of Human Memory*. Oxford University Press. https://www.psychologie.uzh.ch/dam/jcr:cb3980c7-5575-488c-95cd-b89c75c92fb9/Postle.Oberauer.OxfordHandbookHumanMemory.2024.pdf — выборочное направление внимания к содержанию памяти и ограничения активного доступа.
8. Lavie, N. (2010). Attention, Distraction, and Cognitive Control Under Load. *Current Directions in Psychological Science*, 19(3), 143–148. https://doi.org/10.1177/0963721410370295 — когнитивная нагрузка и отвлечение.
9. Monsell, S. (2003). Task switching. *Trends in Cognitive Sciences*, 7(3), 134–140. https://doi.org/10.1016/S1364-6613(03)00028-7 — базовые понятия task switching и switch cost.
10. Cowan, N. (2001). The magical number 4 in short-term memory: A reconsideration of mental storage capacity. *Behavioral and Brain Sciences*, 24(1), 87–114. https://doi.org/10.1017/S0140525X01003922 — ограничения непосредственного фокуса; числовые оценки не переносятся как фиксированный предел для цифровой системы.
11. Oberauer, K. (2009). Design for a working memory. In *Psychology of Learning and Motivation*, 51, 45–100. https://doi.org/10.1016/S0079-7421(09)51002-X — embedded-processes view и селективная доступность представлений.
12. Norman, D. A. & Shallice, T. (1986). Attention to Action: Willed and Automatic Control of Behavior. In *Consciousness and Self-Regulation*, 4, 1–18. https://doi.org/10.1007/978-1-4757-0629-1_1 — конкуренция автоматических схем и контролируемое разрешение конфликтов.

## Архитектурный синтез

- Удержание фокуса и готовность переключаться следует рассматривать как различимые функции с согласованным управлением.
- Селективное внимание предполагает приоритет одних представлений и временное исключение других; это не доказывает существование универсального единого лимита внимания.
- Рабочая память — ограниченная и динамическая система активного доступа; цифровая реализация должна измерять реальные ограничения своей модели, памяти и оборудования.
- Ценность информации может влиять на приоритет, но само распределение приоритета имеет стоимость и зависит от отвлечения и исполнительной нагрузки.
- Захват внимания может происходить из-за bottom-up salience и истории выбора; поэтому яркость, новизна и частота должны быть отделены от связи с целью.
- Switch cost и цена восстановления контекста должны учитываться при прерывании.
- Устойчивость не должна превращаться в perseveration, а гибкость — в thrashing.
- Attention allocation должен сохранять причины, альтернативы, неопределённости и resource costs.

## Ограничения

Нейрокогнитивные теории не переносятся буквально на software architecture. Оценки объёма человеческой рабочей памяти не являются нормативными лимитами для цифровой системы. Метааналитические результаты зависят от операционализации attention control и характеристик задач. AL-536 не утверждает наличие runtime-внимания, сознания или AGI.
