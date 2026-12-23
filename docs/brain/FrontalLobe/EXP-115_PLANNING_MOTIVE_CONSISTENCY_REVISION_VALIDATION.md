# EXP-115 — Планирование задачи, мотивы, согласованность утверждений и пересмотр решений

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Разбор задачи в план-кандидат | [`TaskPlanParser.php`](../../../AGI_php/src/Brain/FrontalLobe/TaskPlanParser.php) | FrontalLobe | `frontal.task_plan` | [TASK_PLAN_PARSING.md](TASK_PLAN_PARSING.md) |
| Послойное разрешение мотива | [`MotiveResolver.php`](../../../AGI_php/src/Brain/LimbicSystem/MotiveResolver.php) | LimbicSystem | `limbic.motive_resolve` | [MOTIVE_RESOLUTION.md](../LimbicSystem/MOTIVE_RESOLUTION.md) |
| Сверка утверждений и совместность | [`ClaimConsistencyAnalyzer.php`](../../../AGI_php/src/Brain/TemporalLobe/ClaimConsistencyAnalyzer.php) | TemporalLobe | `temporal.claim_consistency` | [CLAIM_CONSISTENCY.md](../TemporalLobe/CLAIM_CONSISTENCY.md) |
| План пересмотра решений | [`DecisionRevisionPlanner.php`](../../../AGI_php/src/Brain/FrontalLobe/DecisionRevisionPlanner.php) | FrontalLobe | `frontal.decision_revision_plan` | [DECISION_REVISION_PLANNING.md](DECISION_REVISION_PLANNING.md) |

Каталог содержит **35** встроенных процедур.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- [`brain/reasoning/RitaPlanner.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaPlanner.php) — разбор цели, порядка, условий с ветвями, циклов, привязка действий/ядра, рендер, признак плана.
- [`brain/reasoning/RitaMotive.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaMotive.php) — слои `own → genus → class_rule → inert_rule → analogy`, пометка гипотез.
- [`brain/reasoning/RitaKnowInfer.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaKnowInfer.php) — `reconcile` (конфликты свойств и утверждений, согласия), `together` (совместность во времени), `century`/`centurySpan`.
- [`brain/decision/choose/RitaDecisionAuthority.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/choose/RitaDecisionAuthority.php) — `flatten`, `revisit`, `onSpecPatch`, каскад `decision:<seq>`, `mentions`.

### Явные адаптации и сохранённые границы

1. Все SQL/мир-зависимости заменены явными входными данными: словарь плана, записи мотивов/правил/аналогий, свойства/утверждения/конфликты, решения и условия.
2. `TaskPlanParser`: процедура `bind` использует явный `act_map` вместо callable; PHP-вызов `bind()` сохраняет callable-контракт. При пустом `conj` логика «и» не применяется (защита от пустого шаблона).
3. `MotiveResolver`: происхождение использует структурные метки `own/genus/class_rule/inert_rule/analogy`; классы `living_class` и `matter_class` передаются явно.
4. `ClaimConsistencyAnalyzer`: вычисление правил `infer` и запись в SQL не переносились; реализованы чистые `reconcile`, `together`, `century`, `century_span`; `exclude_sources` заменяет жёсткое исключение производного источника.
5. `DecisionRevisionPlanner`: журнал `rita_decision_revisit`, `supersede` и `pendingRevisits` не переносились; решения не изменяются.
6. Ни одна возможность не исполняет шаги, не выбирает победителя в конфликте, не подтверждает истину и не повышает факты.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/FrontalLobe/TaskPlanParser.php
php -l AGI_php/src/Brain/FrontalLobe/DecisionRevisionPlanner.php
php -l AGI_php/src/Brain/LimbicSystem/MotiveResolver.php
php -l AGI_php/src/Brain/TemporalLobe/ClaimConsistencyAnalyzer.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php AGI_php/tests/planning_motive_consistency_revision_capabilities.php
php AGI_php/tests/run.php
```

## 4. Фактические результаты

- PHP lint новых и изменённых файлов: `No syntax errors detected`.
- `php AGI_php/tests/planning_motive_consistency_revision_capabilities.php`: `PASS: planning, motive, consistency and revision capability fixtures.`
- Все 33 capability/unified тестов: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- `frontal.task_plan`, `limbic.motive_resolve`, `temporal.claim_consistency`, `frontal.decision_revision_plan` исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- Проверка markdown-ссылок: 1161 проверено, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- Не переносились: SQL-таблицы, журналы решений/мотивов, языковые шаблоны источника, вычисление `infer`-правил.
- Результаты всех четырёх компонентов — кандидаты; они не заменяют независимую проверку.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
