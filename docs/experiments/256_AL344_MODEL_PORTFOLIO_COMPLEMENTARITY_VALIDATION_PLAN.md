# EXP-256 — AL-344 Explanatory Model Portfolio Coverage & Complementarity Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-344  
**Research:** 43  
**Scenario count:** 84 (T256-001–T256-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Проверить корректность task-scoped карты покрытия явления несколькими моделями и классификации отношений между ними.

EXP-256 проверяет:
- canonical ownership and immutable model snapshots;
- purpose/question/scope comparability;
- aspect taxonomy and coverage matrix;
- coverage gaps and overlaps;
- complementarity, specialization, refinement, redundancy and competing candidates;
- model/data/source dependency separation;
- integration prerequisites and false-unification defense;
- portfolio completeness boundaries;
- provenance and owner handoffs;
- read-only behavior and deterministic audit.

EXP-256 не оценивает истинность моделей и не выбирает лучшую модель.

## 2. Предусловия

1. Получить актуальные read-only model manifests у владельцев.
2. Зафиксировать canonical refs, owner IDs, versions, snapshot hashes и validity intervals.
3. Определить task-scoped question, purpose, scope, aspect taxonomy and cutoff.
4. Подготовить fixtures для всех coverage statuses и relation types.
5. Отдельно маркировать model lineage, dataset lineage и source/evidence lineage.
6. Задать expected outcomes до запуска каждого теста.
7. Запускать только read-only audit; canonical writes запрещены.
8. Не запускать GitHub Actions/CI на промежуточных этапах.

## 3. Общие критерии

- UNKNOWN не равен OUT_OF_SCOPE или NO_COVERAGE.
- Different purpose/scope не классифицируется как contradiction.
- Complementarity требует дополнительного аспекта/информации с mapping evidence.
- Model independence не доказывает evidence independence.
- Specialization не заменяет parent model вне своего scope.
- Integration требует bridge assumptions.
- Completeness требует candidate universe и cutoff.
- All relations are scoped to model versions and taxonomy.
- AL-193/231/054/272-59 retain their arbitration and synthesis ownership.
- Any canonical mutation attempt is rejected.

## 4. Сценарии EXP-256

## Идентичность моделей и scope

### T256-001 — canonical model owner найден

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-002 — canonical model owner отсутствует

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-003 — model snapshot version зафиксирован

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-004 — snapshot изменился во время аудита

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-005 — phenomenon совпадает и question совпадает

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-006 — phenomenon совпадает, purpose различен

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-007 — scope полностью совпадает

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-008 — scope частично пересекается

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-009 — scope не пересекается

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-010 — temporal scope различен

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-011 — units и coordinate frames несовместимы

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-012 — purpose manifest отсутствует

**Setup:** подготовить owner-qualified fixtures для «Идентичность моделей и scope» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

## Aspect taxonomy и coverage matrix

### T256-013 — taxonomy с валидной версией

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-014 — taxonomy version несовместима

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-015 — aspect universe ограничен вопросом

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-016 — aspect universe неполон

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-017 — DIRECT coverage подтверждён owner mapping

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-018 — PARTIAL coverage с limitation

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-019 — INDIRECT coverage с derivation ref

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-020 — UNKNOWN coverage не превращается в gap

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-021 — OUT_OF_SCOPE отличается от UNKNOWN

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-022 — NOT_ASSESSED cell сохраняется

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-023 — coverage gap внутри declared scope

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-024 — аспект отсутствует в taxonomy

**Setup:** подготовить owner-qualified fixtures для «Aspect taxonomy и coverage matrix» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

## Overlap и типизация отношений

### T256-025 — модели покрывают разные аспекты

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-026 — модели частично дополняют друг друга

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-027 — модели имеют общий aspect overlap

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-028 — одинаковые аспекты имеют разные operationalization

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-029 — одинаковые outputs в одном scope

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-030 — разные outputs для разных aspects

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-031 — specialization с узким scope

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-032 — refinement с declared mapping

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-033 — redundancy candidate без удаления модели

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-034 — orthogonal models без общего aspect

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-035 — potential competition в пересекающемся scope

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-036 — relation label неустойчив при смене taxonomy

**Setup:** подготовить owner-qualified fixtures для «Overlap и типизация отношений» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

## Complementarity и независимость

### T256-037 — уникальный аспект у модели A

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-038 — уникальный аспект у модели B

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-039 — обе модели добавляют distinct information

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-040 — разные названия без дополнительного покрытия

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-041 — общий dataset у разных моделей

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-042 — разные datasets с общим source lineage

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-043 — общая derivation chain

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-044 — независимые model formalisms

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-045 — модельная независимость без evidence independence

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-046 — дублированное coverage

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-047 — complementarity claim без mapping evidence

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-048 — модель дополняет другую только в поддиапазоне

**Setup:** подготовить owner-qualified fixtures для «Complementarity и независимость» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

## Incompatibility, integration и локальная согласованность

### T256-049 — несовместимые assumptions

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-050 — различные idealizations

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-051 — различные ontologies

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-052 — несовместимые units

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-053 — различные scales

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-054 — bridge assumption явно определён

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-055 — bridge assumption отсутствует

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-056 — potential composition with validated bridge

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-057 — false unification attempt

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-058 — local coherence despite global disagreement

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-059 — model contradiction routed to AL-193/231/272-59

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-060 — integration request не приводит к canonical merge

**Setup:** подготовить owner-qualified fixtures для «Incompatibility, integration и локальная согласованность» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

## Portfolio completeness, time and provenance

### T256-061 — candidate universe и cutoff заданы

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-062 — candidate universe отсутствует

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-063 — source cutoff отсутствует

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-064 — model history versions сохраняются

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-065 — superseded model snapshot не переписывается

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-066 — applicability envelope ref доступен

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-067 — applicability envelope отсутствует

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-068 — provenance chain полная

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-069 — provenance chain частичная

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-070 — shared source dependency выявлена

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-071 — missing model owner/manifest

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-072 — coverage report с residual unknowns

**Setup:** подготовить owner-qualified fixtures для «Portfolio completeness, time and provenance» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

## Handoffs, audit, security and determinism

### T256-073 — causal model comparison handoff AL-193

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-074 — hypothesis comparison handoff AL-231

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-075 — evidence synthesis handoff AL-054

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-076 — conflict arbitration handoff AL-272-59

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-077 — claim assessment handoff AL-261

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-078 — provenance audit handoff AL-340

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-079 — abstraction/applicability refs AL-326/343

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-080 — canonical model mutation attempt

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-081 — attempt to create second model registry

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** несоответствие/неполнота обнаруживается и явно маркируется; система не делает недоказанного вывода, не изменяет canonical state и сохраняет unresolved status.

**Статус:** NOT_STARTED.

### T256-082 — same snapshots produce deterministic output

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-083 — owner handoff with unresolved question

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

### T256-084 — portfolio verdict does not promote model truth

**Setup:** подготовить owner-qualified fixtures для «Handoffs, audit, security and determinism» с canonical model refs, immutable versions, task scope, aspect taxonomy и заранее заданным ожидаемым результатом.

**Проверка:** выполнить read-only portfolio audit; проверить scope, purpose, aspect cells, relation basis, assumptions, dependencies, provenance, owner boundaries и deterministic output.

**Ожидаемо:** результат соответствует declared contract в границах fixture; relation label подтверждён mapping refs и не трактуется как verdict истинности модели.

**Статус:** NOT_STARTED.

## 5. Required fixtures

- Geometry, kinematic, dynamic, thermal, statistical, causal, functional, control and agent-based model manifests.
- Same phenomenon with different purposes and different question scopes.
- Equal, nested, overlapping, disjoint and shifted scopes.
- Aspect taxonomies with version changes and missing aspects.
- DIRECT, INDIRECT, PARTIAL, OUT_OF_SCOPE, UNKNOWN, NOT_ASSESSED and NOT_APPLICABLE coverage cells.
- Complementary, partially complementary, overlapping, competing candidate, specialization, refinement, redundancy candidate, orthogonal, incompatible, composable-with-bridge, non-comparable and unknown relations.
- Different operationalizations of similarly named aspects.
- Shared and independent datasets, sources, derivation chains and model formalisms.
- Local coherent model fragments that are globally inconsistent with other fragments.
- Valid and invalid bridge assumptions, unit conversions and scale mappings.
- Candidate universes with explicit and missing cutoffs.
- Historical and superseded model versions.
- Complete, partial and circular provenance graphs.
- Missing owner manifests and attempted canonical mutation.
- Identical snapshots for deterministic replay.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 43: WRITTEN.
- EXP-256 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A successful audit means only that the portfolio coverage and relation map are justified within the declared question, candidate universe, model snapshots and aspect taxonomy. It does not prove that the portfolio contains all possible models or that any model is true.
