# Research 125 — Working Memory, Context Integration and Active Representations

## Назначение

Исследование поддерживает проектирование временно активных представлений, контекстного связывания, селективного доступа к рабочей и долговременной памяти, композиции, обновления и реконструкции. Биологические модели рассматриваются как эмпирические источники функциональных гипотез, а не готовые программные архитектуры.

## Источники

1. Awh, E. & Vogel, E. K. (2025). Working memory needs pointers. *Trends in Cognitive Sciences*, 29(3), 230–241. https://doi.org/10.1016/j.tics.2024.12.006 — контекстное связывание токенов, идентификация экземпляров и pointers.
2. Rugg, M. D. & Renoult, L. (2025). The cognitive neuroscience of memory representations. *Neuroscience & Biobehavioral Reviews*, 179, 106417. https://doi.org/10.1016/j.neubiorev.2025.106417 — активные и латентные представления, эпизодическая и семантическая информация, причинная связь памяти с событием.
3. Wyble, B., Tam, J., Deal, I. & Bowman, H. (2025). Understanding the flexibility of working memory: Compositionality, generative processing, anchors and holistic representations. *Neuroscience & Biobehavioral Reviews*, 179, 106387. https://doi.org/10.1016/j.neubiorev.2025.106387 — композиционные и генеративные операции, изменение уровня абстракции.
4. Gong, D., Draschkow, D. & Nobre, A. C. (2025). Focusing attention in working and long-term memory through dissociable mechanisms. *Nature Communications*, 16, 4126. https://doi.org/10.1038/s41467-025-59359-0 — различимые механизмы направления внимания в рабочей и долговременной памяти.
5. Kessler, Y. & Verschooren, S. (2025). Working memory updating for free items and for item-to-context bindings: When attention is enough and when gating is needed. *Memory & Cognition*, 53, 2621–2634. https://doi.org/10.3758/s13421-025-01728-7 — обновление элементов и связей элемент-контекст, роль gating.
6. Bays, P. M., Schneegans, S., Ma, W. J. & Brady, T. F. (2024). Representation and computation in visual working memory. *Nature Human Behaviour*, 8, 1016–1034. https://doi.org/10.1038/s41562-024-01871-2 — представления рабочей памяти, точность, неопределённость и вычисления.
7. Allen, R. J., Atkinson, A. L. & Hitch, G. J. (2025). Getting value out of working memory through strategic prioritisation: Implications for storage and control. *Quarterly Journal of Experimental Psychology*, 78(2), 405–424. https://doi.org/10.1177/17470218241258102 — селективная приоритизация и стоимость хранения/контроля.
8. Loaiza, V. M. & Souza, A. S. (2024). Active maintenance in working memory reinforces bindings for future retrieval from episodic long-term memory. *Memory & Cognition*, 52, 1999–2021. https://doi.org/10.3758/s13421-024-01596-7 — связь активного поддержания с последующим эпизодическим извлечением.
9. Oberauer, K. (2009). Design for a working memory. *Psychology of Learning and Motivation*, 51, 45–100. https://doi.org/10.1016/S0079-7421(09)51002-X — архитектура селективного доступа и фокусировки.
10. Cowan, N. (2001). The magical number 4 in short-term memory: A reconsideration of mental storage capacity. *Behavioral and Brain Sciences*, 24(1), 87–114. https://doi.org/10.1017/S0140525X01003922 — ограничения непосредственного фокуса и методологические вопросы измерения ёмкости.
11. Kiyonaga, A. & Egner, T. (2014). The working memory Stroop effect: When internal representations clash with external stimuli. *Psychological Science*, 25(8), 1619–1629. https://doi.org/10.1177/0956797614536739 — взаимодействие внутренних представлений и внешних входов, интерференция.
12. Lewis-Peacock, J. A., Kessler, Y. & Oberauer, K. (2018). The removal of information from working memory. *Annals of the New York Academy of Sciences*, 1424(1), 33–44. https://doi.org/10.1111/nyas.13714 — удаление, вытеснение и контроль содержания рабочей памяти.

## Архитектурный синтез

- Удержание информации должно включать не только содержание, но и идентификацию конкретного экземпляра и его контекста.
- Активность и латентность описывают доступность представления, а не его истинность или долговременное сохранение.
- Контекстное связывание элементов и обновление самих элементов могут требовать разных операций.
- Рабочая память способна использовать композиционные и генеративные представления; это обосновывает несколько уровней гранулярности и реконструкции.
- Внимание к представлениям рабочей и долговременной памяти не следует считать одним и тем же механизмом.
- Селективная приоритизация имеет цену; активный набор должен быть связан с бюджетом и задачей.
- Эпизодическая память должна сохранять причинную связь с источником/событием; реконструкция может включать семантические и ситуационные знания, поэтому lineage и epistemic status критичны.
- Цифровая система не должна переносить человеческие фиксированные оценки ёмкости как технические лимиты.

## Ограничения

Результаты зависят от задач, модальностей и экспериментальных парадигм. Теоретические модели рабочей памяти остаются предметом дискуссий. AL-537 не утверждает биологическую эквивалентность, сознание или AGI; runtime архитектура требует отдельной реализации и проверки.
