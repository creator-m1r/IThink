# EXP-117 — Внутренний совет, сравнение отчётов, разрешение тупиков и ранжирование догадки

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Внутренний совет | [`InnerCouncilReviewer.php`](../../../AGI_php/src/Brain/FrontalLobe/InnerCouncilReviewer.php) | FrontalLobe | `frontal.inner_council_review` | [INNER_COUNCIL_REVIEW.md](INNER_COUNCIL_REVIEW.md) |
| Сравнение отчётов проверки | [`EvaluationRunComparator.php`](../../../AGI_php/src/Brain/Cerebellum/EvaluationRunComparator.php) | Cerebellum | `cerebellum.quality_compare` | [EVALUATION_RUN_COMPARISON.md](../Cerebellum/EVALUATION_RUN_COMPARISON.md) |
| Разрешение тупиков | [`ImpasseResolutionEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/ImpasseResolutionEngine.php) | FrontalLobe | `frontal.impasse_resolve` | [IMPASSE_RESOLUTION.md](IMPASSE_RESOLUTION.md) |
| Ранжирование догадки | [`QuestionHintRanker.php`](../../../AGI_php/src/Brain/FrontalLobe/QuestionHintRanker.php) | FrontalLobe | `frontal.intuition_rank` | [INTUITION_RANKING.md](INTUITION_RANKING.md) |

Каталог содержит **43** встроенные процедуры.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- [`brain/decision/choose/RitaInnerCouncil.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/choose/RitaInnerCouncil.php) — четыре роли, признаки досье, вето/исправления, вердикты и ранжирование кандидатов.
- [`brain/decision/evaluate/RitaQuality.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/evaluate/RitaQuality.php) — строгая нормализация отчёта, сравнение по случаям, регресс/улучшение/неполнота/несравнимость.
- [`brain/decision/choose/RitaImpasseResolver.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/choose/RitaImpasseResolver.php) — виды тупиков, подцели, попытки, лимит, chunking рецептов, повторное использование.
- [`brain/reasoning/RitaIntuition.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaIntuition.php) — приоритет оснований, ранжирование дробей, порядок видов, топ-5, подсказка и подготовленный ответ.

### Явные адаптации и сохранённые границы

1. Все SQL/мир-зависимости заменены явными входными данными: досье/правила, отчёты проверки, состояние подцелей/рецептов, наборы свидетельств/подписи.
2. `InnerCouncilReviewer`: правила и роли проверяются строго; пустой список правил сохраняет семантику источника (`accept`), что явно отмечено в спецификации как обязанность вызывающей стороны передать правила.
3. `EvaluationRunComparator`: `compare` принимает как исходные отчёты со списком случаев, так и сохранённые карты `id => status`; всегда возвращает `verified=false` и `activation_allowed=false`.
4. `ImpasseResolutionEngine`: состояние и время (`now`, по умолчанию 0) явные; `escalate`/`remember`/SQL-таблицы не переносились. При `trim` кандидаты удаляются раньше подтверждённых рецептов — сохранена заявленная в комментарии источника цель (в SQL-порядке источника был противоречащий ему `CASE`).
5. `QuestionHintRanker`: решение ветвления, наборы свидетельств, подписи и точные дроби передаются явно; лексикон, мир и БД не опрашиваются.
6. Ни одна возможность не исполняет действий, не подтверждает истину, не активирует изменения и не повышает факты.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/FrontalLobe/InnerCouncilReviewer.php
php -l AGI_php/src/Brain/Cerebellum/EvaluationRunComparator.php
php -l AGI_php/src/Brain/FrontalLobe/ImpasseResolutionEngine.php
php -l AGI_php/src/Brain/FrontalLobe/QuestionHintRanker.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php AGI_php/tests/council_quality_impasse_intuition_capabilities.php
php AGI_php/tests/run.php
```

## 4. Фактические результаты

- PHP lint новых и изменённых файлов: `No syntax errors detected`.
- `php AGI_php/tests/council_quality_impasse_intuition_capabilities.php`: `PASS: council, quality, impasse and intuition capability fixtures.`
- Все 33 capability/unified тестов: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- `frontal.inner_council_review`, `cerebellum.quality_compare`, `frontal.impasse_resolve`, `frontal.intuition_rank` исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- Проверка markdown-ссылок: 1240 проверено, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- Не переносились: SQL-журналы, кандидаты сеанса, `escalate`/`remember`, аутентификация проверяющих и активация изменений.
- Вердикты совета, сравнение отчётов, рецепты тупиков и догадки остаются кандидатами.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
