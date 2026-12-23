# EXP-118 — Контракты данных, согласие на память, ядро форм и цепочка алгоритмов

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Проверка контракта данных | [`ContractShapeValidator.php`](../../../AGI_php/src/Brain/Cerebellum/ContractShapeValidator.php) | Cerebellum | `cerebellum.contract_validate` | [CONTRACT_SHAPE_VALIDATION.md](../Cerebellum/CONTRACT_SHAPE_VALIDATION.md) |
| Политика согласия на память | [`MemoryConsentPolicy.php`](../../../AGI_php/src/Brain/Hippocampus/MemoryConsentPolicy.php) | Hippocampus | `memory.consent_policy` | [MEMORY_CONSENT_POLICY.md](../Hippocampus/MEMORY_CONSENT_POLICY.md) |
| Ядро форм и скользящее среднее | [`ShapeCoreAverager.php`](../../../AGI_php/src/Brain/OccipitalLobe/ShapeCoreAverager.php) | OccipitalLobe | `occipital.shape_core` | [SHAPE_CORE_AVERAGING.md](../OccipitalLobe/SHAPE_CORE_AVERAGING.md) |
| Цепочка алгоритмов | [`AlgorithmChainEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/AlgorithmChainEngine.php) | FrontalLobe | `frontal.algorithm_chain` | [ALGORITHM_CHAIN_ENGINE.md](ALGORITHM_CHAIN_ENGINE.md) |

Каталог содержит **59** встроенных процедур.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- [`brain/infra/RitaContract.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/infra/RitaContract.php) — дерево форм, проверка путей, `nullable`, `optional`, `list`, `fraction`, `enum`.
- [`brain/infra/RitaConsent.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/infra/RitaConsent.php) — уровни `full/medium/minimal/none`, `allows`, `reduce`, разбор фраз и ожидающих ответов.
- [`brain/imagination/RitaShapeCore.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/imagination/RitaShapeCore.php) — расстояние форм со сдвигом начала, кластеризация поз, скользящее среднее, палитра/текстура.
- [`brain/reasoning/RitaChain.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/reasoning/RitaChain.php) — DAG-валидация, топологический порядок, пределы, отпечаток, ссылки `$step/path`, возобновление и отмена.

### Явные адаптации и сохранённые границы

1. Все SQL/мир-зависимости заменены явными входными данными и состоянием; ни один компонент не пишет в БД.
2. `ContractShapeValidator` не загружает файлы контрактов и не читает переменные окружения строгого режима — форма передаётся явно.
3. `MemoryConsentPolicy` не выполняет удаление/сжатие хранилища; реализованы только чистые `allows`, `reduce`, `parse`.
4. `ShapeCoreAverager`: выбор вида передаётся явно (например, из `occipital.silhouette_recognize`), т.к. исходный класс зависел от `RitaRecognize` и таблиц каркасов; состояние ядер передаётся явно.
5. `AlgorithmChainEngine`: реестр строится по явному каталогу алгоритмов; процедура runtime выполняет только `validate`/`registry`, а исполнение с callables доступно прямому PHP-вызову `run()`.
6. Ни одна возможность не исполняет произвольный код из входных данных, не подтверждает истину и не повышает факты.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/Cerebellum/ContractShapeValidator.php
php -l AGI_php/src/Brain/Hippocampus/MemoryConsentPolicy.php
php -l AGI_php/src/Brain/OccipitalLobe/ShapeCoreAverager.php
php -l AGI_php/src/Brain/FrontalLobe/AlgorithmChainEngine.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php AGI_php/tests/contract_consent_shapecore_chain_capabilities.php
php AGI_php/tests/run.php
```

## 4. Фактические результаты

- PHP lint новых и изменённых файлов: `No syntax errors detected`.
- `php AGI_php/tests/contract_consent_shapecore_chain_capabilities.php`: `PASS: contract, consent, shape core and algorithm chain capability fixtures.`
- Все 33 capability/unified тестов: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- `cerebellum.contract_validate`, `memory.consent_policy`, `occipital.shape_core`, `frontal.algorithm_chain` исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- Проверка markdown-ссылок: 1282 проверено, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- Не переносились: SQL-таблицы контуров/ядер/согласия, удаление данных, строгий env-режим, загрузка файлов контрактов, каталог обработчиков алгоритмов.
- Результаты остаются кандидатами; снимок возобновления цепочки не подписан и не доказывает истинность восстановленных результатов.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
