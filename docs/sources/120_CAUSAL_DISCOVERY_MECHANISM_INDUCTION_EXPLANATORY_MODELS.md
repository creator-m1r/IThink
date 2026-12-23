# Research 120 — Causal Discovery, Mechanism Induction and Explanatory Models

## Назначение

Научные основания для AL-AR04-532. Источники задают концептуальные и математические ограничения; они не доказывают корректность будущей реализации IThink.

## Источники

1. Pearl, J. (2010). The Foundations of Causal Inference. *Sociological Methodology*, 40(1), 75–149. https://doi.org/10.1111/j.1467-9531.2010.01228.x — структурные причинные модели, интервенции, контрфактуалы, прямые и косвенные эффекты.
2. Spirtes, P. & Zhang, K. (2016). Causal discovery and inference: concepts and recent methodological advances. *Applied Informatics*, 3, 3. https://doi.org/10.1186/s40535-016-0018-x — constraint-based discovery, observational и time-series данные, предпосылки методов.
3. Glymour, C., Zhang, K. & Spirtes, P. (2019). Review of Causal Discovery Methods Based on Graphical Models. *Frontiers in Genetics*, 10, 524. https://doi.org/10.3389/fgene.2019.00524 — методы поиска причинной структуры и ограничения наблюдательных данных.
4. Woodward, J. (2003). *Making Things Happen: A Theory of Causal Explanation*. Oxford University Press. — интервенционистская теория причинного объяснения и инвариантность зависимостей.
5. Pearl, J. (2009). *Causality: Models, Reasoning, and Inference*, 2nd ed. Cambridge University Press. — DAG, SCM, do-calculus, mediation и counterfactuals.
6. Peters, J., Janzing, D. & Schölkopf, B. (2017). *Elements of Causal Inference: Foundations and Learning Algorithms*. MIT Press. https://mitpress.mit.edu/9780262037310/elements-of-causal-inference/ — причинное обучение, инвариантность и алгоритмические основы.
7. Huber, M. (2024). An introduction to causal discovery. *Empirical Economics*, 67, 1751–1778. https://doi.org/10.1007/s00181-024-02550-9 — современное введение в data-driven causal discovery и причинные графы.
8. Bulbulia, J. A. (2024). Methods in causal inference. Part 1: causal diagrams and confounding. *Evolutionary Human Sciences*. https://doi.org/10.1017/ehs.2024.7 — причинные диаграммы, конфаундинг и требования к наблюдательным выводам.
9. Zanga, A., Ozkirimli, E. & Stella, F. (2022). A Survey on Causal Discovery: Theory and Practice. *International Journal of Approximate Reasoning*, 151, 101–129. https://doi.org/10.1016/j.ijar.2022.09.004 — обзор методов, задач и применений causal discovery.
10. Halpern, J. Y. (2016). *Actual Causality*. MIT Press. — формальные вопросы actual causation, причинных объяснений и контрфактуалов.
11. Illari, P. & Russo, F. (2014). *Causality: Philosophical Theory Meets Scientific Practice*. Oxford University Press. — причинность в научной практике, механизмы и доказательства.
12. Open Encyclopedia of Cognitive Science (2024). Causal reasoning. https://oecs.mit.edu/ — обзор когнитивного причинного рассуждения; использовать как дополнительный обзорный источник, не как формальный алгоритм.

## Синтез архитектурных требований

- Наблюдательная ассоциация, интервенционный эффект и контрфактуал являются разными типами запросов; вывод верхнего уровня не следует автоматически из данных нижнего уровня.
- Причинные графы и структурные уравнения кодируют допущения, а не являются нейтральной визуализацией корреляций.
- Идентифицируемость должна проверяться до оценки эффекта.
- Скрытые причины, selection bias, measurement error, positivity и предпосылки exchangeability могут менять допустимость вывода.
- Причинное обнаружение часто возвращает класс эквивалентных структур, а не единственный ориентированный граф.
- Интервенции в физических системах могут быть ограничены; идеальная операция do не всегда реализуема.
- Контрфактуал зависит от конкретной модели и фактического контекста.
- Механистическое объяснение требует компонентов, взаимодействий, граничных условий и проверяемых следствий.
- Отрицательные результаты, альтернативные модели, чувствительность и независимая репликация — обязательные части зрелой оценки.

## Ограничения

Причинный вывод зависит от предпосылок и дизайна. Алгоритмы discovery не гарантируют истинную причинную структуру при произвольных скрытых переменных, смещении измерений, нарушении стационарности или неверных структурных ограничениях. Ни одна библиографическая запись сама по себе не доказывает, что причинная компетентность реализована в IThink.
