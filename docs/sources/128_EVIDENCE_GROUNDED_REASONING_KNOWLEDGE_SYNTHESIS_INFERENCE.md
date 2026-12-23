# Research 128 — Evidence-Grounded Reasoning, Knowledge Synthesis and Inference

## Назначение

Подборка обосновывает архитектурные различия между дедукцией, индукцией, абдукцией, причинным выводом, оценкой объяснений, knowledge graph reasoning и проверкой гипотез. Источники используются для постановки требований, а не как доказательство существования готового цифрового «разума».

## Источники

1. Dellsén, F. (2024). *Abductive Reasoning in Science*. Cambridge University Press, Elements in the Philosophy of Science. https://doi.org/10.1017/9781009353199 — современный анализ абдукции, inference to the best explanation и ограничений вывода от evidence к теории.
2. Liu, X., Mao, T., Shi, Y. & Ren, Y. (2024). Overview of knowledge reasoning for knowledge graph. *Neurocomputing*, 585, 127571. https://doi.org/10.1016/j.neucom.2024.127571 — обзор symbolic/statistical reasoning, causal, temporal and commonsense knowledge graph reasoning; отмечает риск цифровых shortcuts и проблему интерпретируемости.
3. Coraci, D., Douven, I. & Cevolani, G. (2024). Inference to the best neuroscientific explanation. *Studies in History and Philosophy of Science*. https://doi.org/10.1016/j.shpsa.2024.06.009 — оценка объяснительного вывода как case-by-case warrant, а не автоматического правила.
4. Davey, K. (2024). On Inferring Explanations and Inference to the Best Explanation. *Episteme*, 21(4), 1120–1137. https://doi.org/10.1017/epi.2023.19 — анализ альтернативных форм объяснительного вывода и ограничений стандартной формулы IBE.
5. Weinberg, A. I., Premebida, C. & Faria, D. R. (2025). Causality from bottom to top: a survey. *Machine Learning*, 114, 234. https://doi.org/10.1007/s10994-025-06855-5 — предпосылки причинного вывода, causal AI, объяснимость и оценка причинных моделей.
6. Khemlani, S. S., Barbey, A. K. & Johnson-Laird, P. N. (2014). Causal reasoning with mental models. https://decisionneurosciencelab.org/wp-content/uploads/2013/08/Khemlani_et_al_2014.pdf — причинные mental models, временной порядок, enabling conditions и роль моделей в deduction/induction/abduction.
7. Bhagavatula, C. et al. (2019). Abductive Commonsense Reasoning. https://arxiv.org/abs/1908.05739 — benchmark ART для абдуктивного объяснения нарративных контекстов; результаты показывают, что сильные языковые модели испытывают трудности с abductive inference.
8. Peters, U. (2022). Generalization Bias in Science. *Cognitive Science*. https://doi.org/10.1111/cogs.13188 — риск автоматического чрезмерного обобщения эмпирических результатов.
9. Kahana, M. J. (2012). *Foundations of Human Memory*. Oxford University Press. https://global.oup.com/academic/product/foundations-of-human-memory-9780195333246 — контекст извлечения и ограничения человеческой памяти; вспомогательный когнитивный контекст для AL-539/540.
10. Pearl, J. (2009). *Causality: Models, Reasoning, and Inference* (2nd ed.). Cambridge University Press. https://doi.org/10.1017/CBO9780511803161 — структурные причинные модели, interventions, counterfactuals и assumptions.
11. Hernán, M. A. & Robins, J. M. (2020). *Causal Inference: What If*. Chapman & Hall/CRC. https://www.hsph.harvard.edu/miguel-hernan/causal-inference-book/ — target trials, causal estimands, confounding, selection and causal assumptions.
12. National Academies of Sciences, Engineering, and Medicine (2019). *Reproducibility and Replicability in Science*. National Academies Press. https://doi.org/10.17226/25303 — reproducibility, replicability, transparency, methods and scientific evidence quality.

## Архитектурный синтез

- Абдукция полезна для генерации объяснений, но её нормативная сила зависит от доступного evidence, альтернатив и исследовательской задачи.
- Knowledge graph reasoning может объединять relational, causal, temporal и commonsense background, но непрозрачные shortcuts не эквивалентны объяснимому выводу.
- Дедукция, индукция и абдукция требуют разных критериев оценки; нельзя свести их к единому score.
- Причинный вывод требует явных assumptions и проверки identifiability; корреляция и временное предшествование недостаточны.
- Научное обобщение подвержено overgeneralization bias; scope и sample constraints должны оставаться частью вывода.
- Воспроизводимость требует фиксировать данные, методы, версии, assumptions и результаты проверки.
- Объяснение должно давать проверяемое основание и ограничения, но не обязано раскрывать скрытые внутренние chain-of-thought.

## Ограничения

Когнитивные модели не являются готовыми алгоритмами цифрового мышления. Абдуктивный benchmark не доказывает общую способность рассуждать. Causal models зависят от предположений и доступных данных. AL-540 задаёт документальные контракты; он не реализует автоматическое научное открытие, theorem proving или автономного исследователя.
