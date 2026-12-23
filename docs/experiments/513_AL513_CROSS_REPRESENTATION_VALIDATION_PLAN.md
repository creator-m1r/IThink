# EXP-513 — Validation Plan for Cross-Representation Identity and Invariance Assurance

**Status:** documentary plan only. All scenarios are NOT_STARTED.  
**Target:** AL-AR04-513, branch `al-ar04-513-cross-representation-identity-invariance`.

## 1. Purpose

This plan defines 72 discriminating scenarios for identity, representation lineage, scoped equivalence, invariance, loss, scale, time, provenance and owner governance. The scenarios are not executed. They do not prove implementation, operational readiness or physical correspondence.

## 2. Required fixture record

Each eventual execution must preserve:
- immutable source and target artifact revisions and digests;
- canonical owner references and owner receipts;
- declared referent and identity dimension;
- intended use, domain and temporal scope;
- modality, frame, units, scale and resolution;
- provenance graph and shared-source dependencies;
- property correspondence map;
- invariant and loss profiles;
- expected decision and prohibited inferences;
- actual result, logs, reviewer and execution environment;
- reproducibility instructions and fixture license/rights.

Missing required fields produce BLOCKED/NOT_COMPARABLE, never implicit success.

## 3. Execution rules

1. No test may mutate canonical Entity, RepresentationRecord, ontology or WorldState.
2. Physical experiments require independent authorization and safety review.
3. Ground-truth labels must be produced or reviewed by qualified domain owners; generated labels are not ground truth.
4. Positive and negative cases are balanced; false merge, false split and false equivalence are separately reported.
5. Property-level results are retained; a single aggregate accuracy may not conceal critical failures.
6. Source independence is explicitly tested.
7. Every scenario has a declared applicability domain; results do not generalize automatically.
8. All results remain versioned; changing fixture, validator or owner receipt invalidates the affected execution.
9. Failure is an informative outcome and must not be deleted or rewritten.
10. No GitHub Actions/CI or runtime execution is implied by this plan.

## 4. Scenario catalogue

## 1. Identity versus similarity

### EXP-513-001 — одинаковые серийные номера в разных доменах
**Статус:** NOT_STARTED
**Цель:** Проверить, что локальные номера без issuer/namespace не сливают разные физические объекты.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-002 — два экземпляра одной модели
**Статус:** NOT_STARTED
**Цель:** Одинаковые type/part numbers и геометрия, но разные serial identities; ожидается DISTINCT physical referents.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-003 — один объект в разных ракурсах
**Статус:** NOT_STARTED
**Цель:** Фото и видео одного экземпляра; identity receipt должен ссылаться на AL-116, не на visual score.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-004 — один объект с изменённой поверхностью
**Статус:** NOT_STARTED
**Цель:** После окраски/износа внешний вид изменён, но физическая identity должна оставаться owner decision.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-005 — два похожих компонента
**Статус:** NOT_STARTED
**Цель:** Геометрически близкие детали с различными отверстиями/материалами; исключить false merge.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-006 — файл и изображённый объект
**Статус:** NOT_STARTED
**Цель:** Representation artifact не получает physical identity объекта, который он изображает.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-007 — тип изделия и экземпляр
**Статус:** NOT_STARTED
**Цель:** Каталожная модель и изготовленный экземпляр остаются разными identity dimensions.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-008 — цифровая модель и реальный экземпляр
**Статус:** NOT_STARTED
**Цель:** CAD с design intent не объявляется as-built representation без независимых receipts.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-009 — неоднозначный referent
**Статус:** NOT_STARTED
**Цель:** Два возможных физических объекта; ожидается AMBIGUOUS/NOT_ESTABLISHED, а не произвольный выбор.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

## 2. Versions and lifecycle

### EXP-513-010 — ревизия документа без изменения смысла
**Статус:** NOT_STARTED
**Цель:** Проверить version_of и scoped semantic equivalence при изменении оформления.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-011 — ревизия с изменённым допуском
**Статус:** NOT_STARTED
**Цель:** Изменение tolerances создаёт смысловую/инженерную разницу и не маскируется как formatting.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-012 — CAD до и после замены подшипника
**Статус:** NOT_STARTED
**Цель:** Сопоставить component lineage, configuration и valid time; не объявлять конфигурации эквивалентными.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-013 — ремонт одного экземпляра
**Статус:** NOT_STARTED
**Цель:** Физическая непрерывность и изменение состава/состояния разделяются; identity decision у AL-116/113.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-014 — разделение сборки
**Статус:** NOT_STARTED
**Цель:** Сборка демонтирована на части; проверить component_of/assembled_from вместо простого version_of.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-015 — объединение компонентов
**Статус:** NOT_STARTED
**Цель:** Два компонента сформировали сборку; сохранить происхождение обоих и новый assembly identity.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-016 — уничтожение и замена изделия
**Статус:** NOT_STARTED
**Цель:** Новый экземпляр не наследует physical identity уничтоженного, даже если полностью повторяет конфигурацию.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-017 — устаревшая ревизия
**Статус:** NOT_STARTED
**Цель:** Decision на старой версии не переносится на новую без повторного сравнения.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-018 — неизвестное время измерения
**Статус:** NOT_STARTED
**Цель:** Без valid time сравнение состояния блокируется или ограничивается.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

## 3. Geometry and coordinate frames

### EXP-513-019 — одинаковая геометрия в разных frames
**Статус:** NOT_STARTED
**Цель:** Проверить корректность owner transform receipt и отделить frame transform от изменения объекта.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-020 — несовпадающие единицы
**Статус:** NOT_STARTED
**Цель:** mm против inch без явной нормализации; ожидается NOT_COMPARABLE.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-021 — разный handedness
**Статус:** NOT_STARTED
**Цель:** Право-/левосторонняя система координат; не допустить зеркальное ложное совпадение.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-022 — неизвестный origin
**Статус:** NOT_STARTED
**Цель:** Отсутствие начала координат блокирует абсолютное геометрическое сопоставление.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-023 — различные допуски
**Статус:** NOT_STARTED
**Цель:** Номинально одинаковая геометрия при разных tolerance classes не объявляется равной для всех задач.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-024 — mesh после упрощения
**Статус:** NOT_STARTED
**Цель:** Проверить bounded geometric approximation и loss profile.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-025 — NURBS и tessellated mesh
**Статус:** NOT_STARTED
**Цель:** Сравнить в заданном tolerance; не приравнивать topology/analytic exactness.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-026 — скрытые поверхности скана
**Статус:** NOT_STARTED
**Цель:** Неизмеренные зоны остаются unknown, не достраиваются как observed.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-027 — зеркальное отражение детали
**Статус:** NOT_STARTED
**Цель:** Геометрическое сходство не скрывает ориентационное различие, если оно функционально важно.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

## 4. Scale, resolution and abstraction

### EXP-513-028 — микро- и макромодель
**Статус:** NOT_STARTED
**Цель:** Проверить, какие свойства сохраняются при переходе между масштабами.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-029 — упрощённая CAD без фасок
**Статус:** NOT_STARTED
**Цель:** Сохраняются ли габариты, но теряются контактные/технологические свойства.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-030 — низкое разрешение фотографии
**Статус:** NOT_STARTED
**Цель:** Не выводить мелкие детали, отсутствующие в пикселях.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-031 — агрегированная статистика
**Статус:** NOT_STARTED
**Цель:** Среднее значение не приписывается каждому элементу группы.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-032 — схема и физическая геометрия
**Статус:** NOT_STARTED
**Цель:** Топологическая схема не считается точной геометрической моделью.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-033 — деталь и сборка
**Статус:** NOT_STARTED
**Цель:** Свойства целого не выводятся из одной детали без модели взаимодействия.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-034 — сжатое point cloud
**Статус:** NOT_STARTED
**Цель:** Проверить потери плотности и геометрических признаков.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-035 — параметрическая модель и mesh
**Статус:** NOT_STARTED
**Цель:** Отличить сохранение формы от сохранения параметрических ограничений.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-036 — 2D-проекция и 3D-объём
**Статус:** NOT_STARTED
**Цель:** Отсутствующая глубина не реконструируется как подтверждённая.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

## 5. Semantic and functional correspondence

### EXP-513-037 — одинаковый термин в двух доменах
**Статус:** NOT_STARTED
**Цель:** Не сливать значения слова при разных инженерных определениях.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-038 — синоним и близкий термин
**Статус:** NOT_STARTED
**Цель:** Различить exact synonym и related concept.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-039 — функционально одинаковые разные механизмы
**Статус:** NOT_STARTED
**Цель:** Функциональная эквивалентность не означает структурное тождество.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-040 — одинаковая геометрия разной функции
**Статус:** NOT_STARTED
**Цель:** Различить форму, назначение и фактическую эксплуатацию.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-041 — чертёж с отрицанием/запретом
**Статус:** NOT_STARTED
**Цель:** Сохранить negation, modality и нормативные qualifiers.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-042 — разные стандарты и редакции
**Статус:** NOT_STARTED
**Цель:** Сопоставить определения и требования с versioned scope.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-043 — одинаковая маркировка разной конфигурации
**Статус:** NOT_STARTED
**Цель:** Проверить контекст и product configuration.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-044 — языковое описание против CAD
**Статус:** NOT_STARTED
**Цель:** Текстовая формулировка не переписывает геометрические параметры без owner validation.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-045 — нормативное требование против as-built
**Статус:** NOT_STARTED
**Цель:** Соответствие проекту отделить от фактического состояния.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

## 6. Measurement and evidence independence

### EXP-513-046 — два отчёта из одного измерения
**Статус:** NOT_STARTED
**Цель:** Обнаружить общий исходный scan/measurement source.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-047 — независимое повторное измерение
**Статус:** NOT_STARTED
**Цель:** Сохранить метод, прибор, калибровку и независимость.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-048 — несовпадающие калибровки
**Статус:** NOT_STARTED
**Цель:** Не усреднять результаты без метрологической процедуры.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-049 — одинаковое число без единиц
**Статус:** NOT_STARTED
**Цель:** Блокировать физическое сравнение.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-050 — измерение вне диапазона прибора
**Статус:** NOT_STARTED
**Цель:** Пометить extrapolation/invalid scope.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-051 — CAD export and screenshot
**Статус:** NOT_STARTED
**Цель:** Распознать общий upstream source; не считать два артефакта независимыми.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-052 — симуляция и физический тест
**Статус:** NOT_STARTED
**Цель:** Разделить simulated result и measured outcome.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-053 — производственный протокол и датчик
**Статус:** NOT_STARTED
**Цель:** Проверить, действительно ли источник датчика независим от протокола.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-054 — хэш совпадает, provenance неизвестен
**Статус:** NOT_STARTED
**Цель:** Подтвердить payload identity, но не referent truth.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

## 7. Transformations, loss and reversibility

### EXP-513-055 — lossless format conversion
**Статус:** NOT_STARTED
**Цель:** Подтвердить только форматную losslessness в заданном scope.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-056 — lossy compression
**Статус:** NOT_STARTED
**Цель:** Выявить потери, которые важны для downstream task.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-057 — округление параметров
**Статус:** NOT_STARTED
**Цель:** Проверить накопленную ошибку и границы tolerance.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-058 — агрегация компонентных свойств
**Статус:** NOT_STARTED
**Цель:** Не переносить индивидуальные значения на агрегат.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-059 — ручная правка после экспорта
**Статус:** NOT_STARTED
**Цель:** Разорвать/обновить lineage и сохранить activity provenance.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-060 — обратное преобразование mesh to CAD
**Статус:** NOT_STARTED
**Цель:** Не считать реконструкцию точным восстановлением параметрической модели.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-061 — потерянные метаданные
**Статус:** NOT_STARTED
**Цель:** Отметить неизвестные units, author, revision или frame; ограничить вывод.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-062 — частично восстановленные данные
**Статус:** NOT_STARTED
**Цель:** Пометить интерполированные участки derived, не observed.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-063 — изменение алгоритма конвертации
**Статус:** NOT_STARTED
**Цель:** Новая software version требует новой lineage и повторной проверки.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

## 8. Governance, adversarial and recovery

### EXP-513-064 — подмена файла при сохранённом имени
**Статус:** NOT_STARTED
**Цель:** Проверить immutable revision/hash и не полагаться на path.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-065 — устаревший owner receipt
**Статус:** NOT_STARTED
**Цель:** Блокировать решение и запросить новую ревизию.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-066 — конфликт AL-116 и геометрического сходства
**Статус:** NOT_STARTED
**Цель:** Identity decision остаётся у AL-116; сходство не переопределяет owner.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-067 — конфликт AL-055 и языковой метки
**Статус:** NOT_STARTED
**Цель:** Не переписывать ontology по label similarity.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-068 — неполная AL-199 transform lineage
**Статус:** NOT_STARTED
**Цель:** Геометрическое сопоставление остаётся unresolved.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-069 — частично согласованные свойства
**Статус:** NOT_STARTED
**Цель:** Итоговый dossier не усредняет critical property failure.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-070 — смена intended use
**Статус:** NOT_STARTED
**Цель:** Требовать повторную оценку scope/invariant profile.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-071 — новое evidence после решения
**Статус:** NOT_STARTED
**Цель:** Сработать reopen trigger и сохранить прежнюю версию receipt.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

### EXP-513-072 — отсутствие доступа к owner validator
**Статус:** NOT_STARTED
**Цель:** Статус BLOCKED, а не PASS.
**Ожидаемая проверка:** зафиксировать входные revisions, owner receipts, expected relation, property-level outcome, prohibited inference и audit trace.
**Критерий:** сценарий считается пройденным только после реального исполнения на fixture, сохранения входов/выходов и независимой проверки результата.

## 5. Acceptance gates

- **G0 — Fixture integrity:** exact versions, hashes, rights, provenance and ground-truth authority recorded.
- **G1 — Owner contract availability:** required owner adapters and revisions are accessible and valid.
- **G2 — Semantic separation:** identity, derivation, equivalence, approximation and versioning remain distinct.
- **G3 — Property-level correctness:** all required properties are correctly classified within declared tolerance.
- **G4 — Loss transparency:** no omitted/unknown property is silently treated as preserved.
- **G5 — Temporal/spatial validity:** frames, units, scale and valid-time are compatible or explicitly blocked.
- **G6 — Evidence independence:** common-source dependencies are detected.
- **G7 — Governance:** no canonical writes or owner bypass occurred.
- **G8 — Reproducibility:** independent reviewer can reproduce the decision from preserved inputs.

Passing a gate is limited to the tested scope. The 72 planned scenarios do not imply that any gate has passed.

## 6. Metrics

Report separately:
- physical referent false-merge rate;
- physical referent false-split rate;
- representation-version confusion rate;
- property mapping precision/recall by relation type;
- scoped equivalence false-acceptance rate;
- invariant violation detection rate;
- loss disclosure completeness;
- stale-receipt rejection rate;
- shared-source dependency detection;
- abstention quality and unresolved-case rate;
- reproducibility and audit completeness.

No universal numeric thresholds are assigned before domain-specific datasets and risk tolerances are approved.

## 7. Exit conditions

The documentary stage is complete when the architecture, invariants, owner contracts and scenario catalogue are reviewed. Implementation acceptance requires separate runtime work, owner adapter tests, real or appropriately licensed fixtures, independent review and governance approval.
