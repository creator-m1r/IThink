# Research 26 — Causal Discovery, Identifiability, Interventions & Counterfactual Semantics

**Пакет:** AL-AR04-327  
**Статус:** исследовательский обзор; научные результаты, ограничения и инженерные переносы разделены.

## R26-001 — An introduction to causal discovery

**Huber, M. (2024).** *An introduction to causal discovery*. Swiss Journal of Economics and Statistics, 160, 14.  
DOI: https://doi.org/10.1186/s41937-024-00131-4  
Open access: https://link.springer.com/article/10.1186/s41937-024-00131-4

**Результат:** обзор представляет causal discovery как поиск причинных отношений в системах переменных; рассматривает d-separation, faithfulness, Markov equivalence, алгоритмы обнаружения структуры и back-door/front-door criteria.

**Поддерживает:** причинное открытие требует явных предположений о структуре и идентифицируемости; наблюдательные данные не всегда задают единственный ориентированный граф.

**Не доказывает:** что алгоритм discovery всегда восстанавливает истинную структуру для произвольных данных.

**Инженерный перенос:** AL-327 сохраняет эквивалентные графы и assumption ledger, вместо произвольной ориентации рёбер.

## R26-002 — Causal Representation Learning Made Identifiable by Grouping of Observational Variables

**Morioka, H., Hyvärinen, A. (2024).** Proceedings of the 41st International Conference on Machine Learning, PMLR 235, 36249–36293.  
https://proceedings.mlr.press/v235/morioka24a.html

**Результат:** авторы изучают идентифицируемость латентных причинных переменных и показывают условия, при которых определённая структура группировки наблюдаемых переменных позволяет идентификацию без временной структуры, интервенций или weak supervision в их формальной постановке.

**Поддерживает:** идентифицируемость возможна при определённых предположениях; проблема causal representation learning в общем случае сложна и недоопределена.

**Не доказывает:** что любые latent variables IThink можно однозначно восстановить из наблюдений или что предложенные предположения применимы ко всем доменам.

**Инженерный перенос:** хранить latent-variable assumptions, observable grouping, alternative models and identifiability conditions.

## R26-003 — Causal Discovery under Off-Target Interventions

**Choo, D., Shiragur, K., Uhler, C. (2024).** Proceedings of AISTATS 2024, PMLR 238, 1621–1629.  
https://proceedings.mlr.press/v238/choo24a.html

**Результат:** рассматривается causal discovery, когда попытка интервенции может фактически воздействовать на случайное подмножество узлов; предлагаются методы поиска и проверки при stochastic/off-target interventions.

**Поддерживает:** фактическая интервенция может отличаться от задуманной; off-target воздействие должно быть частью модели.

**Не доказывает:** что предложенная постановка описывает все реальные типы неидеальных экспериментов.

**Инженерный перенос:** отделять intervention intent, actual target set, compliance, spillover and side effects.

## R26-004 — Adaptive Online Experimental Design for Causal Discovery

**Elahi, M. Q., Wei, L., Kocaoglu, M., Ghasemi, M. (2024).** Proceedings of ICML 2024, PMLR 235, 12385–12408.  
https://proceedings.mlr.press/v235/elahi24a.html

**Результат:** работа рассматривает адаптивный выбор интервенций для эффективного causal discovery, используя sampling history, graph-separating intervention sets и критерии остановки.

**Поддерживает:** экспериментальный план можно адаптировать к уже полученным данным и выбирать воздействия, которые различают причинные графы.

**Не доказывает:** что физические эксперименты всегда безопасны, допустимы или имеют идеальную точность.

**Инженерный перенос:** AL-327 выдаёт AL-248 различающие вопросы, ожидаемые результаты и критерии остановки; execution остаётся у experiment owner.

## R26-005 — A clarification on the links between potential outcomes and do-interventions

**De Lara, L. (2025).** *A clarification on the links between potential outcomes and do-interventions*. Journal of Causal Inference, 13(1), 20240033.  
DOI: https://doi.org/10.1515/jci-2024-0033  
https://www.degruyterbrill.com/document/doi/10.1515/jci-2024-0033/html

**Результат:** автор исследует условия, при которых counterfactual outcomes в structural causal models и potential-outcome models совпадают или расходятся, даже если модели совместимы с одними наблюдениями.

**Поддерживает:** разные формальные причинные модели могут не давать одинаковые контрфактические ответы без дополнительных условий.

**Не доказывает:** что один формализм универсально предпочтительнее другого.

**Инженерный перенос:** каждый counterfactual artifact несёт formalism type, model version, assumptions and compatibility statement.

## R26-006 — Methods in causal inference: Part 1, causal diagrams and confounding

**Bulbulia, J. A. (2024).** *Methods in causal inference. Part 1: causal diagrams and confounding*. Evolutionary Human Sciences, 6, e40.  
https://pmc.ncbi.nlm.nih.gov/articles/PMC11588567/

**Результат:** методологический обзор показывает роль causal diagrams для представления предположений, confounding paths и идентификации причинных контрастов; обсуждает ограничения повторных измерений и наблюдательных данных.

**Поддерживает:** causal claims требуют контрфактического контраста и явных предположений; повторные измерения сами по себе не устраняют все проблемы идентификации.

**Ограничение:** отдельные методы и выводы зависят от предметной области и assumptions.

**Инженерный перенос:** causal query contract и граф предположений обязательны; longitudinal evidence не получает автоматический causal upgrade.

## R26-007 — Causal Inference About the Effects of Interventions From Observational Studies in Medical Journals

**Hernán, M. A. et al. (2024).** JAMA, 331(21), 1845–1853.  
DOI: https://doi.org/10.1001/jama.2024.7741  
https://jamanetwork.com/journals/jama/fullarticle/2818746

**Результат:** статья обсуждает условия, при которых хорошо спроектированные наблюдательные исследования могут поддерживать причинные интерпретации, одновременно подчёркивая значение assumptions and study design.

**Поддерживает:** наблюдательные данные могут быть информативны для причинных вопросов, но причинная интерпретация не автоматична и зависит от дизайна и предпосылок.

**Инженерный перенос:** AL-327 не запрещает observational causal inference, но требует явных assumptions, sensitivity analysis and scope.

## R26-008 — Синтез научных результатов

| Научный результат | Архитектурное решение | Защита от ложного вывода |
|---|---|---|
| Causal discovery зависит от предположений и эквивалентности графов | Сохранять equivalence sets | Не выбирать направление ребра без основания |
| Латентные причины требуют условий идентифицируемости | Latent-variable hypothesis + assumption ledger | Не превращать удобный latent factor в факт |
| Интервенции бывают off-target/stochastic | Intended vs realized intervention | Не считать попытку вмешательства успешной |
| Эксперименты можно адаптивно выбирать | Distinguishing intervention requests | AL-327 не исполняет реальные воздействия |
| Контрфактические формализмы могут расходиться | Formalism-specific counterfactual artifacts | Не смешивать несовместимые ответы |
| Causal diagrams выявляют confounding | Explicit graph and query contract | Не корректировать все covariates подряд |
| Observational inference возможна при assumptions | Sensitivity and assumption ledger | Не объявлять observational result безусловным фактом |

## 4. Границы ответственности в IThink

- AL-243 — извлечение и верификация source claims, сущностей, отношений и admission в World Model.
- AL-326 — abstraction levels, invariants and applicability envelopes.
- AL-327 — причинные модели, идентифицируемость, механизмы, причинные запросы и контрфактическая семантика.
- AL-247 — исполнение симуляций.
- AL-248 — дизайн и управление экспериментами.
- AL-250 — оценка переноса.
- AL-129/130 — reconciliation and provenance.

## 5. Открытые исследовательские вопросы

1. Как выбирать causal formalism при частично наблюдаемой динамической системе?
2. Как хранить equivalence classes больших графов при ограниченной RAM?
3. Как обнаруживать изменения механизма, а не только сдвиги распределения?
4. Как моделировать spillovers и interference между единицами наблюдения?
5. Как отличать latent confounder от ошибочной measurement model?
6. Как оценивать causal query при нарушенной positivity?
7. Как согласовывать SCM и potential-outcome representations без ложного предположения об эквивалентности?
8. Как проектировать безопасные и минимально рискованные различающие эксперименты?
9. Как переносить причинную структуру на новые домены, сохраняя scope limitations?
10. Как количественно оценивать uncertainty при нескольких неразличимых механистических моделях?

## 6. Условия будущей реализации

- Каждый causal query формально специфицирован.
- Каждый causal model version имеет owner, provenance and assumptions.
- Equivalence class retained whenever identification is insufficient.
- Confounding, selection, measurement error and latent variables considered explicitly.
- Prediction, association and causal mechanism have distinct types.
- Intervention intent and realized intervention remain separate.
- Counterfactual formalism is explicit and versioned.
- Simulation is not proof; experiments require independent governance.
- Physical actions require human approval and safety checks.
- Canonical World Model admission remains AL-243-owned.
