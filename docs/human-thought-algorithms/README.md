# Алгоритмы человеческого мышления

**Статус:** исследовательская практическая модель, версия 0.5  
**Назначение:** понятные, повторяемые, проверяемые операции мышления — от текста до обоснованного решения; функциональные алгоритмы единого мозга, переносимые на бумагу и на ЭВМ.

## Главная идея

Мышление как набор рецептов из **именованных примитивов**.  
Обязательны: альтернативы и контрпримеры, запись промежуточных результатов, ограничение нагрузки, для сильных гипотез — **цикл предсказания и ошибки**, явный **workspace / broadcast**.

Алгоритмы описывают мозг и познание **по внешним и системным признакам**, без копирования нейронной среды. Тот же контракт — путь к объяснимому AGI.

## С чего начать

1. [MVP-цикл](00_MVP_CYCLE.md) (v0.4)
2. [Примитивы](10_COGNITIVE_PRIMITIVES.md)
3. Короткий текст → леммы → MVP
4. Усиления единого мозга:
   - [Альтернативы и контрпримеры](07_ALTERNATIVE_MODELS_AND_COUNTEREXAMPLES.md)
   - [Рабочая память и нагрузка](09_WORKING_MEMORY_AND_COGNITIVE_LOAD.md)
   - [Predictive Loop](11_PREDICTIVE_LOOP.md)
   - [Workspace Broadcast](12_WORKSPACE_BROADCAST.md)
5. [Решение и выдача](04_DECISION_AND_OUTPUT.md)
6. [Антипаттерны](08_ANTIPATTERNS.md)

Теория слоя: [Функциональные алгоритмы единого мозга](../architecture/00BA_FUNCTIONAL_UNIFIED_BRAIN_ALGORITHMS.md)

## Состав

| Файл | Содержание |
|------|------------|
| [00_MVP_CYCLE](00_MVP_CYCLE.md) | MVP + правила + примитивы + predictive/workspace |
| [01_INPUT_AND_LEMMAS](01_INPUT_AND_LEMMAS.md) | Леммы и источники |
| [02_BRAIN_SYSTEMS](02_BRAIN_SYSTEMS.md) | Функциональные системы |
| [03_REASONING_PIPELINE](03_REASONING_PIPELINE.md) | Полный цикл |
| [04_DECISION_AND_OUTPUT](04_DECISION_AND_OUTPUT.md) | Решение и формат выдачи |
| [05_WORKBOOK](05_WORKBOOK.md) | Шаблоны |
| [06_GLOSSARY_AND_LIMITS](06_GLOSSARY_AND_LIMITS.md) | Глоссарий |
| [07_ALTERNATIVE_MODELS_AND_COUNTEREXAMPLES](07_ALTERNATIVE_MODELS_AND_COUNTEREXAMPLES.md) | Альтернативы / контрпримеры |
| [08_ANTIPATTERNS](08_ANTIPATTERNS.md) | Ошибки исполнения |
| [09_WORKING_MEMORY_AND_COGNITIVE_LOAD](09_WORKING_MEMORY_AND_COGNITIVE_LOAD.md) | Нагрузка |
| [10_COGNITIVE_PRIMITIVES](10_COGNITIVE_PRIMITIVES.md) | Примитивы |
| [11_PREDICTIVE_LOOP](11_PREDICTIVE_LOOP.md) | Предсказание → ошибка → патч/эскалация |
| [12_WORKSPACE_BROADCAST](12_WORKSPACE_BROADCAST.md) | Активное пространство и broadcast |

## Принципы

1. Факт ≠ интерпретация.
2. Альтернативы и контрпримеры обязательны.
3. Всё записывается; лимит активных элементов.
4. Сильная гипотеза проходит Predictive Loop.
5. Глобально доступно только объявленное (Broadcast).
6. Рецепты из примитивов; среда исполнения сменяема.
7. Человек отвечает за решение; алгоритм делает ход видимым.

## Наука

Опора: ментальные модели, working memory, predictive processing, global workspace, cognitive architectures, comparative cognition.  
Уровни уверенности: [docs/sources/](../sources/).
