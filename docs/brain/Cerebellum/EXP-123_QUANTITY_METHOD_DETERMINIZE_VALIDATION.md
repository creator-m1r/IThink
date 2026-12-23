# EXP-123 — Извлечение величин, библиотека инженерных методов и детерминирование формул

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Извлечение величин и проверка единиц по явным данным | [`QuantityExtractor.php`](../../../AGI_php/src/Brain/Cerebellum/QuantityExtractor.php) | Cerebellum | `cerebellum.quantity_extract` | [QUANTITY_EXTRACTION.md](QUANTITY_EXTRACTION.md) |
| Выбор инженерного метода и расчёт по явной библиотеке | [`EngineeringMethodLibrary.php`](../../../AGI_php/src/Brain/Cerebellum/EngineeringMethodLibrary.php) | Cerebellum | `cerebellum.method_library` | [ENGINEERING_METHOD_LIBRARY.md](ENGINEERING_METHOD_LIBRARY.md) |
| Детерминирование формулы, привязка обозначений и проверка размерности | [`EngineeringMethodDeterminizer.php`](../../../AGI_php/src/Brain/Cerebellum/EngineeringMethodDeterminizer.php) | Cerebellum | `cerebellum.method_determinize` | [METHOD_DETERMINIZATION.md](METHOD_DETERMINIZATION.md) |

Каталог содержит **65** встроенных процедур.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- [`brain/knowledge/units/RitaQuantity.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/knowledge/units/RitaQuantity.php) — `extract`, `unitOf`, `sameDim`, `before`, кеш единиц.
- [`brain/decision/methods/RitaMethodLibrary.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/methods/RitaMethodLibrary.php) — `methods`, `quantities`, `select`, `assign`, `condOk`, `run`, `round`.
- [`brain/decision/methods/RitaMethodDeterminize.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/methods/RitaMethodDeterminize.php) — `run`, `equations`, `normalize`, `implicit`, `meanings`, `tryEquation`, `expect`, `constant`, `unitDims`, `siDims`, `resultDims`, `repair`, `pretty`, `round`.

### Явные адаптации и сохранённые границы

1. SQL-таблицы исходника (`rita_si_unit`, `rita_unit_alias`, `rita_method`, `rita_quantity_word`, `rita_symbol_hint`, `rita_method_const`, `rita_unit_dim`, `rita_config`) заменены явными массивами/картами входа. Ни один компонент не открывает PDO, не выполняет SQL и не читает снимок.
2. Опциональные данные можно передать в `analyze`; создаётся отдельный экземпляр с переданными данными, исходный объект не изменяется. Вычисление формул выполняется безопасным [`ExpressionEvaluator`](../../../AGI_php/src/Brain/Cerebellum/ExpressionEvaluator.php) без `eval`.
3. `QuantityExtractor` сохраняет порядок величин, окно `before` (40 символов, нижний регистр), разбор составных единиц `/ · *`, степеней `² ³ 2 3`, рекурсивных псевдонимов и неоднозначность регистронезависимого поиска (не выбирает при конфликте).
4. `EngineeringMethodLibrary` сохраняет сортировку методов по `cost` и `id`, отбор по `kind`/`branch`/`goal`/`avoid`, привязку входов по размерности и словам-подсказкам, явные допущения `params`, цену `assume_cost`, проверку `cond` и `range=min..max`, значимое округление.
5. `EngineeringMethodDeterminizer` сохраняет извлечение равенств и пояснений `where`, LaTeX-нормализацию с греческими буквами и неявным умножением, цепочку уравнений до 4 раундов, привязку к величинам задачи и проверенным константам, численную проверку размерности через базы `kg/m/s/A/K`, исправление показателя корня `n = 1..4` и явные причины отказа `no_formula`, `no_binding`, `eval`, `dims`.
6. Процедуры `cerebellum.quantity_extract`, `cerebellum.method_library`, `cerebellum.method_determinize` зарегистрированы в `InternalProcedureCatalog` и вызываются через `UnifiedMindRuntime`.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/Cerebellum/QuantityExtractor.php
php -l AGI_php/src/Brain/Cerebellum/EngineeringMethodLibrary.php
php -l AGI_php/src/Brain/Cerebellum/EngineeringMethodDeterminizer.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php -l AGI_php/tests/engineering_methods_capabilities.php
php AGI_php/tests/engineering_methods_capabilities.php
php AGI_php/tests/run.php
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

## 4. Фактические результаты

- PHP lint новых и изменённых файлов: `No syntax errors detected` для всех 5 файлов.
- `php AGI_php/tests/engineering_methods_capabilities.php`: `PASS: quantity extraction, method library and method determinization capability fixtures.`
- Все 35 capability/unified тестов: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- `cerebellum.quantity_extract`, `cerebellum.method_library`, `cerebellum.method_determinize` исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.
- Проверка markdown-ссылок: проверено 1511 относительных ссылок, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- Не переносились: физическая валидация формул, единицы со смещением (например, температурное смещение `°C`), внешняя модель, база SQLite, исполнение SQL-снимка, автономная запись знаний.
- Расчёты методов и детерминированных формул остаются кандидатными результатами; проверка размерности не доказывает физическую применимость или научную истинность.
- `RitaSystem`, `RitaProblem`, `RitaSeek`, `RitaPersonMap`, `RitaHypothesisDesk`/`RitaHypothesisLab`, `RitaSelfLearn` и внешние действия остаются не перенесёнными до явной адаптации зависимостей.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
