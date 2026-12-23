# EXP-116 — Восприятие силуэтов и сцен, точные дроби и творческий трансформ

**Дата:** 2026-12-20  
**Статус:** локальная проверка выполнена; GitHub Actions не использовались.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`; исходный снимок не изменялся.

## 1. Перенесённые возможности

| Возможность | Код | Отдел | Процедура runtime | Спецификация |
|---|---|---|---|---|
| Распознавание силуэта | [`SilhouetteRecognizer.php`](../../../AGI_php/src/Brain/OccipitalLobe/SilhouetteRecognizer.php) | OccipitalLobe | `occipital.silhouette_recognize` | [SILHOUETTE_RECOGNITION.md](../OccipitalLobe/SILHOUETTE_RECOGNITION.md) |
| Интерпретация сцены | [`VisualSceneInterpreter.php`](../../../AGI_php/src/Brain/OccipitalLobe/VisualSceneInterpreter.php) | OccipitalLobe | `occipital.interpret_scene` | [VISUAL_SCENE_INTERPRETATION.md](../OccipitalLobe/VISUAL_SCENE_INTERPRETATION.md) |
| Точные дроби | [`ExactFractionCalculator.php`](../../../AGI_php/src/Brain/Cerebellum/ExactFractionCalculator.php) | Cerebellum | `cerebellum.exact_fraction` | [EXACT_FRACTION_ARITHMETIC.md](../Cerebellum/EXACT_FRACTION_ARITHMETIC.md) |
| Творческий трансформ | [`CreativeTransformPlanner.php`](../../../AGI_php/src/Brain/FrontalLobe/CreativeTransformPlanner.php) | FrontalLobe | `frontal.creative_transform` | [CREATIVE_TRANSFORM.md](CREATIVE_TRANSFORM.md) |

Каталог содержит **39** встроенных процедур. `OccipitalLobe` больше не пустая граница: в нём две реализованные перцептивные процедуры.

## 2. Происхождение

Исходные файлы остаются неизменяемыми в `AGI_php/knowledge/source_snapshot/source/`:

- [`brain/perception/RitaRecognize.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/perception/RitaRecognize.php) — взвешенное расстояние признаков силуэта, ближайший шаблон/контур, исключение источника, выбор вида, порог похожести.
- [`brain/perception/RitaSee.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/perception/RitaSee.php) — выбор формы/цвета/размера по таблицам, подбор типового размера по мм и логарифмической ошибке, фильтрация связей.
- [`brain/perception/RitaPerceive.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/perception/RitaPerceive.php) (`RitaArith`) — точные дроби, `gcd/reduce/op`, вычисление выражений с приоритетами, форматирование.
- [`brain/imagination/RitaTransform.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/imagination/RitaTransform.php) — перенос собственных частей/назначений/умений донора, отклонение противоположного, `self_part`, `both`, сохранение `kept`.

### Явные адаптации и сохранённые границы

1. Все SQL/мир-зависимости заменены явными входными структурами: объект и шаблоны, правила сцены, типовые размеры, потоки единиц, отношения/сущность.
2. `SilhouetteRecognizer`: признаки шаблонов сохраняют процентную шкалу источника, признаки объекта — доли; кадры задаются явной картой `frames`; `like_limit` вынесен в параметр.
3. `VisualSceneInterpreter`: таблицы ветвлений источника заменены явным упорядоченным DSL условий (`==, !=, >, >=, <, <=, in, not_in`) и `defaults`; `share` передаётся как в источнике (без умножения на 100); `excluded_size_concepts`/`known_concepts` вынесены в данные.
4. `ExactFractionCalculator`: знак отрицательного десятичного числа выносится до разбора целой и дробной части, чтобы отрицательные значения не искажались; остальные формулы, границы степени и форматирование сохранены.
5. `CreativeTransformPlanner`: происхождение и проверка `isa` — по явным данным; ничего не записывается в рабочую/долговременную память.
6. Ни одна возможность не подтверждает истину, не заявляет тождество и не повышает факты.

## 3. Локальная проверка

```bash
php -l AGI_php/src/Brain/OccipitalLobe/SilhouetteRecognizer.php
php -l AGI_php/src/Brain/OccipitalLobe/VisualSceneInterpreter.php
php -l AGI_php/src/Brain/Cerebellum/ExactFractionCalculator.php
php -l AGI_php/src/Brain/FrontalLobe/CreativeTransformPlanner.php
php -l AGI_php/src/Brain/Thalamus/InternalProcedureCatalog.php
php AGI_php/tests/perception_fraction_transform_capabilities.php
php AGI_php/tests/run.php
```

## 4. Фактические результаты

- PHP lint новых и изменённых файлов: `No syntax errors detected`.
- `php AGI_php/tests/perception_fraction_transform_capabilities.php`: `PASS: perception, exact fraction and creative transform capability fixtures.`
- Все 33 capability/unified тестов: PASS.
- `php AGI_php/tests/run.php`: `=== Results: 402 passed, 0 failed ===`.
- `occipital.silhouette_recognize`, `occipital.interpret_scene`, `cerebellum.exact_fraction`, `frontal.creative_transform` исполнены через единый runtime: статусы `COMPLETED`, `automatic_fact_promotion=false`, `external_action_authorized=false`, memory proposals = 0.
- Упоминаний проектных имён/сокращений в исполняемом PHP-коде: 0.
- Проверка markdown-ссылок: 1200 проверено, `absolute_links=0`, `broken_links=0`.

## 5. Границы

- Не переносились: декодирование изображений/файлов, построение каркасов `RitaImagine`, SQL-таблицы контуров/типовых размеров, сохранение сцен и ядра форм.
- Таблицы ветвлений источника заменены явными правилами в данных, чтобы не зашивать предметные пороги в PHP.
- Все изменения не закоммичены и не отправлены в удалённый репозиторий.
