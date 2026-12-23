# Research 25 — Abstraction, Hierarchical Concepts, Invariance & Applicability Scope

**Пакет:** AL-AR04-326.  
**Статус:** обзор эмпирических, теоретических и вычислительных работ; инженерные переносы явно отделены от научных выводов.

## R25-001 — Learning abstractions from discrete sequences

**Wu, S., Thalmann, M., Schulz, E. (2024).** *Learning abstractions from discrete sequences*. Proceedings of the 46th Annual Conference of the Cognitive Science Society.  
Open access: https://escholarship.org/uc/item/9hx9g7n0

**Результат:** авторы предлагают Hierarchical Variable Learning Model (HVM), в котором переменные, chunks и абстрактные понятия постепенно обнаруживаются в последовательностях, когда объекты с похожими свойствами взаимодействия появляются в сходных контекстах. Абстракция позволяет выявлять отношения более высокого порядка и переносить структуру на новые последовательности.

**Поддерживает:** абстрактные представления могут строиться из повторяющихся структур взаимодействий, а не только из поверхностного сходства объектов.

**Не доказывает:** что один механизм подходит для всех видов концептов; что последовательное сходство само по себе устанавливает причинность; что IThink должен копировать HVM.

**Инженерный перенос:** сохранять путь от повторяющихся конкретных случаев к абстрактному кандидату; отдельно проверять перенос и scope.

## R25-002 — Single and multiple systems in categorization and category learning

**Minda, J. P., Roark, C. L., Kalra, P. et al. (2024).** *Single and multiple systems in categorization and category learning*. Nature Reviews Psychology, 3, 536–551.  
https://www.nature.com/articles/s44159-024-00336-7

**Результат:** обзор сравнивает теории, в которых категоризация описывается несколькими системами (например, явные правила и неявное/процедурное обучение), и подходы с единым механизмом, опирающимся на сходство и селективное внимание.

**Поддерживает:** природа категоризации остаётся теоретически неоднородной; разные задачи могут требовать разных объяснительных моделей.

**Не доказывает:** что у искусственной системы обязательно должны быть отдельные агенты или подсистемы с самостоятельной идентичностью.

**Инженерный перенос:** AL-326 не закрепляет один универсальный abstraction algorithm; он управляет сравнением кандидатов и областью применимости.

## R25-003 — Flexible Conceptual Representations

**Truman, A., Kutas, M. (2024).** *Flexible Conceptual Representations*. Cognitive Science, 48(6), e13475.  
DOI: https://doi.org/10.1111/cogs.13475  
PubMed: https://pubmed.ncbi.nlm.nih.gov/38923016/

**Результат:** обзор рассматривает концептуальные представления как динамичные, контекстно- и task-dependent; актуальное использование понятия может конструировать специфическую для ситуации конфигурацию признаков.

**Поддерживает:** понятия не обязательно активируются как один неизменный набор признаков во всех ситуациях.

**Не доказывает:** что любое ситуативное значение допустимо или что базовые определения не нужны.

**Инженерный перенос:** task-conditioned projection должна ссылаться на базовое понятие, сохранять контекст и не переписывать глобальную дефиницию.

## R25-004 — Disentangled representations for causal cognition

**Torresan, F., Baltieri, M. (2024).** *Disentangled representations for causal cognition*. Physics of Life Reviews, 51, 343–381.  
DOI: https://doi.org/10.1016/j.plrev.2024.10.003  
https://www.sciencedirect.com/science/article/pii/S1571064524001295

**Результат:** обзор обсуждает явность/факторизацию представлений, источники причинной информации (egocentric, social, natural) и способы интеграции нескольких источников.

**Поддерживает:** факторизация признаков и явное отслеживание происхождения информации могут быть важны для причинного рассуждения.

**Не доказывает:** что факторизованное представление автоматически является причинным или что causal variables всегда идентифицируемы из наблюдений.

**Инженерный перенос:** отдельно хранить переменные, контекст, source lineage и causal status; не делать causal upgrade без отдельного основания.

## R25-005 — Generalization in neural networks: A broad survey

**Rohlfs, C. (2025).** *Generalization in neural networks: A broad survey*. Neurocomputing, 611, 128701.  
DOI: https://doi.org/10.1016/j.neucom.2024.128701  
https://www.sciencedirect.com/science/article/pii/S0925231224014723

**Результат:** обзор систематизирует уровни обобщения: sample, distribution, domain, task, modality и scope. Обсуждаются роль причинных отношений и контрфактических сценариев для обобщения на изменённых распределениях.

**Поддерживает:** успех на новых примерах того же распределения не тождественен переносу на новый домен или задачу.

**Не доказывает:** что causal representation всегда даёт OOD generalization или что все уровни можно оценить одной метрикой.

**Инженерный перенос:** AL-326 задаёт transfer level до тестирования и хранит отдельные результаты для разных уровней переноса.

## R25-006 — Invariance & Causal Representation Learning: Prospects and Limitations

**Bing, S., Wahl, J., Ninad, U., Runge, J. (2023).** *Invariance & Causal Representation Learning: Prospects and Limitations*. arXiv:2312.03580.  
https://arxiv.org/abs/2312.03580

**Результат:** авторы анализируют ограничения использования инвариантности для восстановления латентных причинных переменных и показывают, что одной инвариантности в общем случае недостаточно для идентификации без дополнительных предпосылок.

**Поддерживает:** invariant feature discovery не следует автоматически трактовать как causal discovery.

**Ограничение:** препринт; статус и выводы следует оценивать в контексте последующей литературы.

**Инженерный перенос:** каждое invariant candidate сопровождается assumptions, alternative explanations и coverage manifest.

## R25-007 — A causal representation learning based model for time series prediction under external interference

**Feng, X. et al. (2024).** *A causal representation learning based model for time series prediction under external interference*. Information Sciences, 663, 120270.  
DOI: https://doi.org/10.1016/j.ins.2024.120270  
https://www.sciencedirect.com/science/article/pii/S002002552400183X

**Результат:** работа предлагает causal-representation-based модель для временных рядов с внешними воздействиями; авторы анализируют устойчивость предсказания и структурные условия, необходимые для интерпретации условных зависимостей как механизмов.

**Поддерживает:** внешние воздействия и контекст должны учитываться при проверке устойчивости представлений и прогнозов.

**Не доказывает:** универсальную причинную идентификацию из произвольных временных рядов.

**Инженерный перенос:** тестировать абстракции при вмешивающихся факторах и изменениях среды, а не только на стационарных данных.

## R25-008 — Consensus Paper: Current Perspectives on Abstract Concepts and Future Research Directions

**Consensus paper (2023).** *Current Perspectives on Abstract Concepts and Future Research Directions*.  
Open access: https://pmc.ncbi.nlm.nih.gov/articles/PMC10573588/

**Результат:** междисциплинарный консенсусный обзор подчёркивает многомерность абстрактных понятий и роль сенсомоторного опыта, социального взаимодействия, метафоры, языка и культурного контекста.

**Поддерживает:** противопоставление «конкретное/абстрактное» недостаточно для описания всех измерений понятий.

**Инженерный перенос:** abstraction level — не единственная ось; контекст, modality, interaction and task должны сохраняться как независимые qualifiers.

## 3. Синтез для архитектуры

| Исследовательский результат | Архитектурное решение | Защита от ложного вывода |
|---|---|---|
| Повторяющиеся последовательности могут поддерживать abstraction | Сохранять путь от конкретных эпизодов к кандидату | Структурное повторение не доказывает причинность |
| Категоризация имеет конкурирующие теории | Сравнивать альтернативные модели | Не закреплять один универсальный алгоритм |
| Понятия гибки и контекстны | Task-conditioned projection | Не переопределять глобальный concept |
| Факторизация помогает явности причинных представлений | Хранить признаки/источники раздельно | Factorization не равна causal proof |
| Generalization имеет разные уровни | Отдельный transfer level | Sample transfer ≠ domain transfer |
| Invariance ограничена assumptions | Applicability envelope + alternatives | Stability ≠ identifiability |
| Внешние воздействия меняют структуру данных | Проверять nuisance/intervention contexts | Не экстраполировать из одной среды |
| Абстрактность многомерна | Хранить context/modality/task qualifiers | Не сводить понятие к одному scalar level |

## 4. Границы ответственности

- AL-179: обучение категорий, понятий и реляционных структур.
- AL-180: структурная аналогия и mapping между областями.
- AL-243: извлечение и допуск source claims, сущностей, отношений и обновлений модели мира.
- AL-245: долговременная иерархия и консолидация.
- AL-326: applicability envelope, invariant assessment, abstraction loss, task-level selection, transfer scope governance и revision proposals.

## 5. Открытые вопросы

1. Как оценивать инвариантность, если среда меняется одновременно с измерительным процессом?
2. Как отличать устойчивый механизм от стабильной корреляции при недостатке интервенционных данных?
3. Как выбрать abstraction level для задач, где последствия ошибки асимметричны?
4. Как учитывать абстракции, зависящие от нескольких независимых контекстных измерений?
5. Как измерять abstraction loss для процедур, причинных моделей и пространственных представлений?
6. Как обнаруживать скрытый leakage между доменами через производные источники?
7. Как управлять несколькими конкурирующими иерархиями, не создавая семантической путаницы?
8. Как проверять полезность абстракции в новых задачах, не переобучая её на целевой задаче?

## 6. Обязательные условия будущей реализации

- Каждый candidate имеет owner, version и evidence manifest.
- Любое обобщение раскрывается до конкретных оснований.
- Applicability envelope содержит tested и untested regions.
- Counterexamples не стираются и не превращаются в шум.
- Correlation, invariant association и causal mechanism различаются.
- Transfer levels оцениваются раздельно.
- Task projections сохраняют base concept identity.
- Abstraction loss измеряется и имеет concretization path.
- Train/test separation учитывает source lineage.
- Negative results и границы применимости публикуются.
