# Research 119 — Conceptual Abstraction, Analogy and Relational Generalization

## Назначение

Подборка источников для AL-AR04-531. Научные результаты используются как основания для проверяемых требований, а не как доказательство реализации или достижения общего интеллекта.

## Источники

1. **Gentner, D. (1983).** Structure-mapping: A theoretical framework for analogy. *Cognitive Science*, 7(2), 155–170. https://doi.org/10.1016/S0364-0213(83)80009-3 — структурное сопоставление отношений и различение аналогии от поверхностного сходства.
2. **Holyoak, K. J. (2012).** Analogy and relational reasoning. In *The Oxford Handbook of Thinking and Reasoning*, 234–259. https://reasoninglab.psych.ucla.edu/wp-content/uploads/sites/273/2021/04/Holyoak_2012.pdf — извлечение примеров, выравнивание, выводы, оценка и абстрагирование схем.
3. **Gentner, D. & Loewenstein, J. (2002).** Relational language and relational thought. In *The Analogical Mind*. https://groups.psych.northwestern.edu/gentner/papers/GentnerLoewenstein02a.pdf — роль реляционной структуры, системности, различий и обучения через сравнение.
4. **Gentner, D. & Markman, A. B. (1997).** Structure mapping in analogy and similarity. *American Psychologist*, 52(1), 45–56. https://doi.org/10.1037/0003-066X.52.1.45 — структурное отображение в аналогии и сходстве.
5. **Gick, M. L. & Holyoak, K. J. (1983).** Schema induction and analogical transfer. *Cognitive Psychology*, 15(1), 1–38. https://doi.org/10.1016/0010-0285(83)90002-6 — формирование схем и перенос при решении задач.
6. **Forbus, K. D., Gentner, D. & Law, K. (1995).** MAC/FAC: A model of similarity-based retrieval. *Cognitive Science*, 19(2), 141–205. https://doi.org/10.1207/s15516709cog1902_1 — двухэтапное извлечение кандидатов аналогии из памяти.
7. **Holyoak, K. J. & Thagard, P. (1989).** Analogical mapping by constraint satisfaction. *Cognitive Science*, 13(3), 295–355. https://doi.org/10.1207/s15516709cog1303_1 — ограничения на согласованное отображение.
8. **Krawczyk, D. C. (2014).** The cognition and neuroscience of relational reasoning. *Brain Research*, 1428, 13–23. https://doi.org/10.1016/j.brainres.2011.11.080 — когнитивные и нейронаучные аспекты реляционного рассуждения.
9. **Sagi, E., Gentner, D. & Lovett, A. (2012).** What difference reveals about similarity. *Cognitive Science*, 36(6), 1019–1050. https://doi.org/10.1111/j.1551-6709.2012.012差 — сопоставимые различия и их роль в сравнении. DOI should be verified before formal citation.
10. **Doumas, L. A. A., Hummel, J. E. & Sandhofer, C. M. (2008).** A theory of the discovery and predication of relational concepts. *Psychological Review*, 115(1), 1–43. https://doi.org/10.1037/0033-295X.115.1.1 — приобретение реляционных понятий.
11. **Open Encyclopedia of Cognitive Science (2024).** Analogy. https://oecs.mit.edu/pub/yjq05b3c/release/1/ — современный обзор структуры аналогии, candidate inferences, abstraction и transfer; выводы аналогии требуют оценки.
12. **Gentner, D. & Smith, L. (2012).** Analogical reasoning. In *Encyclopedia of Human Behavior*, 2nd ed. — обзор retrieval, mapping, evaluation и реляционного сходства.

## Синтез для архитектуры

- Аналогия требует выравнивания реляционных структур; совпадение признаков может помочь retrieval, но не является достаточным основанием переноса.
- Структурная согласованность, параллельная связность аргументов и системность ограничивают допустимые отображения.
- Сопоставление помогает выявлять не только сходства, но и различия, занимающие соответствующие роли.
- Абстрагирование общей схемы и проекция выводов — разные операции: кандидатная схема не подтверждает каждый вывод.
- Перенос является индуктивным и должен оцениваться по совместимости с целевым доменом, доказательствам и цели.
- Нужны контрпримеры, OOD проверки, negative transfer tests и явные области применимости.

## Ограничения

Теории аналогии не дают единого исчерпывающего алгоритма для всех доменов. Психологические модели не являются готовыми инженерными спецификациями. Нейронаучные корреляты не доказывают, что предложенная программная архитектура воспроизводит мозг. Абстракция зависит от задачи: несущественная деталь в одном контексте может быть критической в другом.

## Библиографическая осторожность

Запись 9 содержит DOI с подозрительным символом и требует проверки по издателю до использования в формальной библиографии; не считать её подтверждённой ссылкой. Остальные ссылки следует перепроверить при формировании окончательного research index.
